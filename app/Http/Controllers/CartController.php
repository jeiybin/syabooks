<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CartController extends Controller
{
    private function getCartItems(int $userId): array
    {
        $cart = DB::table('carts')->where('id_users', $userId)->first();

        $cartItems = $cart === null
            ? collect()
            : DB::table('cart_details')
                ->join('books', 'books.id_books', '=', 'cart_details.id_books')
                ->where('cart_details.id_carts', $cart->id_carts)
                ->orderBy('cart_details.id_cart_details')
                ->get([
                    'books.id_books',
                    'books.title',
                    'books.author',
                    'books.price',
                    'books.stock',
                    'books.cover_image',
                    'cart_details.quantity',
                ]);

        return [
            'cart' => $cart,
            'cartItems' => $cartItems,
            'cartTotal' => $cartItems->sum(fn (object $item): float => (float) $item->price * (int) $item->quantity),
            'cartCount' => $cartItems->sum(fn (object $item): int => (int) $item->quantity),
        ];
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $cartData = $this->getCartItems($user->getKey());

        return view('cart.index', [
            'user' => $user,
            'cartItems' => $cartData['cartItems'],
            'cartTotal' => $cartData['cartTotal'],
            'cartCount' => $cartData['cartCount'],
        ]);
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $cartData = $this->getCartItems($user->getKey());

        if ($cartData['cartItems']->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang kamu masih kosong.');
        }

        $addresses = Schema::hasTable('addresses')
            ? Address::query()->where('id_users', $user->getKey())->orderByDesc('is_default')->orderByDesc('id_addresses')->get()
            : collect();
        $selectedAddress = $addresses->firstWhere('id_addresses', (int) request('address_id'))
            ?? $addresses->firstWhere('is_default', true)
            ?? $addresses->first();

        return view('checkout.index', [
            'user' => $user,
            'cartItems' => $cartData['cartItems'],
            'cartTotal' => $cartData['cartTotal'],
            'cartCount' => $cartData['cartCount'],
            'addresses' => $addresses,
            'selectedAddress' => $selectedAddress,
        ]);
    }

    public function processCheckout(Request $request): RedirectResponse
    {
        $userId = (int) $request->user()->getKey();
        $addressesExist = Schema::hasTable('addresses')
            && Address::query()->where('id_users', $userId)->exists();
        $manualAddressRules = $addressesExist ? ['nullable'] : ['required'];

        $validated = $request->validate([
            'address_id' => [
                $addressesExist ? 'required' : 'nullable',
                'integer',
                Rule::exists('addresses', 'id_addresses')->where(fn ($query) => $query->where('id_users', $userId)),
            ],
            'recipient_name' => [...$manualAddressRules, 'string', 'max:255'],
            'phone' => [...$manualAddressRules, 'string', 'max:30'],
            'address' => [...$manualAddressRules, 'string', 'max:1000'],
            'payment_method' => ['required', 'in:transfer,qris'],
        ]);

        $error = DB::transaction(function () use ($request, $validated, $addressesExist): ?string {
            $cart = DB::table('carts')
                ->where('id_users', $request->user()->getKey())
                ->lockForUpdate()
                ->first();

            if ($cart === null) {
                return 'Keranjang kamu masih kosong.';
            }

            $cartItems = DB::table('cart_details')
                ->join('books', 'books.id_books', '=', 'cart_details.id_books')
                ->where('cart_details.id_carts', $cart->id_carts)
                ->lockForUpdate()
                ->get(['cart_details.id_books', 'cart_details.quantity', 'books.stock', 'books.price']);

            if ($cartItems->isEmpty()) {
                return 'Keranjang kamu masih kosong.';
            }

            foreach ($cartItems as $item) {
                if ((int) $item->quantity > (int) $item->stock) {
                    return 'Stok salah satu buku tidak cukup untuk menyelesaikan pembayaran.';
                }
            }

            $address = null;
            if (Schema::hasTable('addresses')) {
                if (! empty($validated['address_id'])) {
                    $address = Address::query()
                        ->where('id_users', $request->user()->getKey())
                        ->whereKey($validated['address_id'])
                        ->firstOrFail();
                } elseif (! $addressesExist) {
                    $address = Address::query()->create([
                        'id_users' => $request->user()->getKey(),
                        'recipient_name' => $validated['recipient_name'],
                        'phone' => $validated['phone'],
                        'full_address' => $validated['address'],
                        'is_default' => ! Address::query()->where('id_users', $request->user()->getKey())->exists(),
                    ]);
                }
            }

            if ($address) {
                abort_unless(
                    Schema::hasTable('orders') && Schema::hasTable('order_details') && Schema::hasTable('payments'),
                    500,
                    'Tabel pesanan belum tersedia untuk menyimpan checkout.',
                );

                $totalPrice = $cartItems->sum(
                    fn (object $item): float => (float) $item->quantity * (float) $item->price,
                );
                $orderId = DB::table('orders')->insertGetId([
                    'id_users' => $request->user()->getKey(),
                    'id_addresses' => $address->getKey(),
                    'order_number' => 'SB-'.now()->format('YmdHis').'-'.Str::upper(Str::random(6)),
                    'order_date' => now(),
                    'total_price' => $totalPrice,
                    'discount' => 0,
                    'shipping_address' => $address->full_address.($address->note ? ', Patokan: '.$address->note : ''),
                    'order_status' => 'pending',
                ], 'id_orders');

                foreach ($cartItems as $item) {
                    $price = (float) $item->price;
                    DB::table('order_details')->insert([
                        'id_orders' => $orderId,
                        'id_books' => $item->id_books,
                        'quantity' => $item->quantity,
                        'price' => $price,
                        'subtotal' => $price * (int) $item->quantity,
                    ]);
                }

                DB::table('payments')->insert([
                    'id_orders' => $orderId,
                    'payment_method' => $validated['payment_method'],
                    'amount' => $totalPrice,
                    'payment_status' => 'pending',
                ]);
            }

            foreach ($cartItems as $item) {
                DB::table('books')
                    ->where('id_books', $item->id_books)
                    ->decrement('stock', (int) $item->quantity);
            }

            DB::table('cart_details')
                ->where('id_carts', $cart->id_carts)
                ->delete();

            return null;
        });

        if ($error !== null) {
            return redirect()->route('cart.index')->with('error', $error);
        }

        return redirect()->route('cart.index')
            ->with('status', 'Pesanan berhasil dibuat dengan metode '.($validated['payment_method'] === 'transfer' ? 'Transfer Bank' : 'QRIS').'.');
    }

    public function store(Request $request, Book $book): RedirectResponse
    {
        $error = DB::transaction(function () use ($request, $book): ?string {
            $currentBook = Book::query()
                ->lockForUpdate()
                ->findOrFail($book->getKey());

            if ((int) $currentBook->stock < 1) {
                return 'Stok buku habis dan tidak dapat ditambahkan ke keranjang.';
            }

            $userId = $request->user()->getKey();
            User::query()->whereKey($userId)->lockForUpdate()->firstOrFail();

            $cart = DB::table('carts')
                ->where('id_users', $userId)
                ->orderBy('id_carts')
                ->lockForUpdate()
                ->first();

            $cartId = $cart === null
                ? DB::table('carts')->insertGetId(['id_users' => $userId])
                : $cart->id_carts;

            $cartItem = DB::table('cart_details')
                ->where('id_carts', $cartId)
                ->where('id_books', $currentBook->getKey())
                ->lockForUpdate()
                ->first();

            if ($cartItem !== null) {
                if ((int) $cartItem->quantity >= (int) $currentBook->stock) {
                    return 'Jumlah buku di keranjang sudah mencapai stok yang tersedia.';
                }

                DB::table('cart_details')
                    ->where('id_cart_details', $cartItem->id_cart_details)
                    ->increment('quantity');

                return null;
            }

            DB::table('cart_details')->insert([
                'id_carts' => $cartId,
                'id_books' => $currentBook->getKey(),
                'quantity' => 1,
            ]);

            return null;
        });

        if ($error !== null) {
            return back()->with('error', $error);
        }

        return back()->with('status', 'Buku "'.$book->title.'" berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, Book $book): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        $quantity = (int) $validated['quantity'];

        $error = DB::transaction(function () use ($request, $book, $quantity): ?string {
            $currentBook = Book::query()
                ->lockForUpdate()
                ->findOrFail($book->getKey());

            if ($quantity > (int) $currentBook->stock) {
                return 'Jumlah buku tidak boleh melebihi stok yang tersedia.';
            }

            $cart = DB::table('carts')
                ->where('id_users', $request->user()->getKey())
                ->lockForUpdate()
                ->first();

            if ($cart === null) {
                return 'Keranjang tidak ditemukan.';
            }

            $updated = DB::table('cart_details')
                ->where('id_carts', $cart->id_carts)
                ->where('id_books', $currentBook->getKey())
                ->update(['quantity' => $quantity]);

            if ($updated === 0) {
                $exists = DB::table('cart_details')
                    ->where('id_carts', $cart->id_carts)
                    ->where('id_books', $currentBook->getKey())
                    ->exists();

                if (! $exists) {
                    return 'Buku tidak ada di keranjang.';
                }
            }

            return null;
        });

        if ($error !== null) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $error], 422);
            }

            return back()->with('error', $error);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Jumlah buku di keranjang berhasil diperbarui.',
                'quantity' => $quantity,
            ]);
        }

        return back()->with('status', 'Jumlah buku di keranjang berhasil diperbarui.');
    }

    public function destroy(Request $request, Book $book): RedirectResponse|JsonResponse
    {
        $cart = DB::table('carts')
            ->where('id_users', $request->user()->getKey())
            ->first();

        if ($cart === null) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Keranjang tidak ditemukan.'], 404);
            }

            return back()->with('error', 'Keranjang tidak ditemukan.');
        }

        DB::table('cart_details')
            ->where('id_carts', $cart->id_carts)
            ->where('id_books', $book->getKey())
            ->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Buku "'.$book->title.'" berhasil dihapus dari keranjang.',
            ]);
        }

        return back()->with('status', 'Buku "'.$book->title.'" berhasil dihapus dari keranjang.');
    }
}
