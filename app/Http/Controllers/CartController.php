<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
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
}
