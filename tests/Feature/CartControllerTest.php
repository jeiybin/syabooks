<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\Feature\Concerns\CreatesCatalogSchema;
use Tests\TestCase;

class CartControllerTest extends TestCase
{
    use CreatesCatalogSchema;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createCatalogTables();
        $this->createBookInteractionTables();
        Schema::create('addresses', function (Blueprint $table): void {
            $table->bigIncrements('id_addresses');
            $table->unsignedBigInteger('id_users');
            $table->string('recipient_name', 100);
            $table->string('phone', 20);
            $table->string('province', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('district', 100)->nullable();
            $table->string('village', 100)->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('street_name')->nullable();
            $table->string('building_name')->nullable();
            $table->string('house_number', 20)->nullable();
            $table->string('rt', 10)->nullable();
            $table->string('rw', 10)->nullable();
            $table->text('note')->nullable();
            $table->text('full_address');
            $table->boolean('is_default')->default(false);
            $table->foreign('id_users')->references('id_users')->on('users');
        });
        Schema::create('orders', function (Blueprint $table): void {
            $table->bigIncrements('id_orders');
            $table->unsignedBigInteger('id_users');
            $table->unsignedBigInteger('id_addresses');
            $table->string('order_number')->unique();
            $table->dateTime('order_date');
            $table->decimal('total_price', 12, 2);
            $table->decimal('discount', 12, 2)->default(0);
            $table->text('shipping_address');
            $table->string('order_status');
            $table->foreign('id_users')->references('id_users')->on('users');
            $table->foreign('id_addresses')->references('id_addresses')->on('addresses');
        });
        Schema::create('order_details', function (Blueprint $table): void {
            $table->bigIncrements('id_order_details');
            $table->unsignedBigInteger('id_orders');
            $table->unsignedBigInteger('id_books');
            $table->integer('quantity');
            $table->decimal('price', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->foreign('id_orders')->references('id_orders')->on('orders');
            $table->foreign('id_books')->references('id_books')->on('books');
        });
        Schema::create('payments', function (Blueprint $table): void {
            $table->bigIncrements('id_payments');
            $table->unsignedBigInteger('id_orders')->unique();
            $table->string('payment_method');
            $table->decimal('amount', 12, 2);
            $table->string('payment_status');
            $table->foreign('id_orders')->references('id_orders')->on('orders');
        });
    }

    public function test_customer_can_view_their_cart(): void
    {
        $customer = $this->createCustomer();
        $book = $this->createBook();

        $this->actingAs($customer)->post(route('cart.items.store', $book));

        $this->actingAs($customer)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Keranjang')
            ->assertSee($book->title)
            ->assertSee('Rp 50.000');
    }

    public function test_customer_can_open_checkout_with_items_in_cart(): void
    {
        $customer = $this->createCustomer();
        $book = $this->createBook();

        $this->actingAs($customer)->post(route('cart.items.store', $book));

        $this->actingAs($customer)
            ->get(route('checkout'))
            ->assertOk()
            ->assertSee('Pembayaran')
            ->assertSee('Informasi pengiriman')
            ->assertSee('Metode pembayaran')
            ->assertSee('Transfer Bank')
            ->assertSee('QRIS')
            ->assertSee('value="qris"', false)
            ->assertSee('Rp 50.000');
    }

    public function test_customer_can_process_checkout_and_cart_is_cleared(): void
    {
        $customer = $this->createCustomer();
        $book = $this->createBook(stock: 5);

        $this->actingAs($customer)->post(route('cart.items.store', $book));
        $this->actingAs($customer)->patch(route('cart.items.update', $book), ['quantity' => 3]);

        $this->actingAs($customer)
            ->post(route('checkout.process'), [
                'recipient_name' => 'Penerima Buku',
                'phone' => '081234567890',
                'address' => 'Jl. Contoh No. 10',
                'payment_method' => 'transfer',
            ])
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('books', [
            'id_books' => $book->getKey(),
            'stock' => 2,
        ]);
        $this->assertDatabaseCount('cart_details', 0);
        $this->assertDatabaseHas('orders', [
            'id_users' => $customer->getKey(),
            'shipping_address' => 'Jl. Contoh No. 10',
        ]);
        $this->assertDatabaseHas('payments', [
            'payment_method' => 'transfer',
            'payment_status' => 'pending',
        ]);
    }

    public function test_checkout_preselects_the_customers_default_address(): void
    {
        $customer = $this->createCustomer();
        $book = $this->createBook();
        $this->actingAs($customer)->post(route('cart.items.store', $book));
        $address = Address::query()->create([
            'id_users' => $customer->getKey(),
            'recipient_name' => 'Penerima Default',
            'phone' => '081234567890',
            'full_address' => 'Jl. Utama No. 1',
            'is_default' => true,
        ]);

        $this->actingAs($customer)->get(route('checkout'))
            ->assertOk()
            ->assertSee('value="'.$address->getKey().'"', false)
            ->assertSee('Penerima Default')
            ->assertSee('Jl. Utama No. 1');
    }

    public function test_customer_can_checkout_using_a_saved_address(): void
    {
        $customer = $this->createCustomer();
        $book = $this->createBook(stock: 5);
        $this->actingAs($customer)->post(route('cart.items.store', $book));
        $address = Address::query()->create([
            'id_users' => $customer->getKey(),
            'recipient_name' => 'Penerima Terpilih',
            'phone' => '081234567890',
            'full_address' => 'Jl. Pilihan No. 2',
            'is_default' => true,
        ]);

        $this->actingAs($customer)->post(route('checkout.process'), [
            'address_id' => $address->getKey(),
            'payment_method' => 'transfer',
        ])->assertRedirect(route('cart.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('orders', [
            'id_users' => $customer->getKey(),
            'id_addresses' => $address->getKey(),
            'shipping_address' => 'Jl. Pilihan No. 2',
        ]);
    }

    public function test_customer_can_choose_qris_as_the_payment_method(): void
    {
        $customer = $this->createCustomer();
        $book = $this->createBook(stock: 5);
        $this->actingAs($customer)->post(route('cart.items.store', $book));
        $address = Address::query()->create([
            'id_users' => $customer->getKey(),
            'recipient_name' => 'Penerima QR',
            'phone' => '081234567890',
            'full_address' => 'Jl. QR No. 3',
            'is_default' => true,
        ]);

        $this->actingAs($customer)->post(route('checkout.process'), [
            'address_id' => $address->getKey(),
            'payment_method' => 'qris',
        ])->assertRedirect(route('cart.index'))
            ->assertSessionHas('status', 'Pesanan berhasil dibuat dengan metode QRIS.');

        $this->assertDatabaseHas('payments', [
            'payment_method' => 'qris',
            'payment_status' => 'pending',
        ]);
    }

    public function test_customer_cannot_checkout_using_another_users_address(): void
    {
        $customer = $this->createCustomer();
        $otherCustomer = $this->createCustomer();
        $book = $this->createBook();
        $this->actingAs($customer)->post(route('cart.items.store', $book));
        $address = Address::query()->create([
            'id_users' => $otherCustomer->getKey(),
            'recipient_name' => 'Milik Orang Lain',
            'phone' => '081234567890',
            'full_address' => 'Alamat rahasia',
            'is_default' => true,
        ]);

        $this->actingAs($customer)->post(route('checkout.process'), [
            'address_id' => $address->getKey(),
            'payment_method' => 'transfer',
        ])->assertSessionHasErrors('address_id');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_customer_cannot_view_cart_as_guest_or_admin(): void
    {
        $book = $this->createBook();

        $this->get(route('cart.index'))
            ->assertRedirect(route('login'));

        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)
            ->get(route('cart.index'))
            ->assertForbidden();
    }

    public function test_customer_can_update_and_remove_cart_items(): void
    {
        $customer = $this->createCustomer();
        $book = $this->createBook(stock: 5);

        $this->actingAs($customer)->post(route('cart.items.store', $book));

        $this->actingAs($customer)
            ->patch(route('cart.items.update', $book), ['quantity' => 3])
            ->assertRedirect()
            ->assertSessionHas('status', 'Jumlah buku di keranjang berhasil diperbarui.');

        $this->assertDatabaseHas('cart_details', [
            'id_books' => $book->getKey(),
            'quantity' => 3,
        ]);

        $this->actingAs($customer)
            ->delete(route('cart.items.destroy', $book))
            ->assertRedirect()
            ->assertSessionHas('status', 'Buku "'.$book->title.'" berhasil dihapus dari keranjang.');

        $this->assertDatabaseMissing('cart_details', [
            'id_books' => $book->getKey(),
        ]);
    }

    public function test_customer_can_add_a_book_to_their_cart(): void
    {
        $customer = $this->createCustomer();
        $book = $this->createBook();

        $response = $this->actingAs($customer)
            ->from(route('books.show', $book))
            ->post(route('cart.items.store', $book));

        $response->assertRedirect(route('books.show', $book))
            ->assertSessionHas('status', 'Buku "'.$book->title.'" berhasil ditambahkan ke keranjang.');

        $cart = DB::table('carts')->where('id_users', $customer->getKey())->first();
        $this->assertNotNull($cart);
        $this->assertDatabaseHas('cart_details', [
            'id_carts' => $cart->id_carts,
            'id_books' => $book->getKey(),
            'quantity' => 1,
        ]);
    }

    public function test_adding_a_book_again_increments_its_cart_quantity(): void
    {
        $customer = $this->createCustomer();
        $book = $this->createBook();

        $this->actingAs($customer)->post(route('cart.items.store', $book));
        $this->actingAs($customer)->post(route('cart.items.store', $book));

        $this->assertDatabaseCount('cart_details', 1);
        $this->assertDatabaseHas('cart_details', [
            'id_books' => $book->getKey(),
            'quantity' => 2,
        ]);
    }

    public function test_customer_cannot_add_more_than_the_available_stock(): void
    {
        $customer = $this->createCustomer();
        $book = $this->createBook(stock: 1);

        $this->actingAs($customer)->post(route('cart.items.store', $book));
        $response = $this->actingAs($customer)
            ->from(route('books.show', $book))
            ->post(route('cart.items.store', $book));

        $response->assertRedirect(route('books.show', $book))
            ->assertSessionHas('error', 'Jumlah buku di keranjang sudah mencapai stok yang tersedia.');
        $this->assertDatabaseCount('cart_details', 1);
        $this->assertDatabaseHas('cart_details', [
            'id_books' => $book->getKey(),
            'quantity' => 1,
        ]);
    }

    public function test_customer_cannot_add_a_book_that_is_out_of_stock(): void
    {
        $customer = $this->createCustomer();
        $book = $this->createBook(stock: 0);

        $response = $this->actingAs($customer)
            ->from(route('books.show', $book))
            ->post(route('cart.items.store', $book));

        $response->assertRedirect(route('books.show', $book))
            ->assertSessionHas('error', 'Stok buku habis dan tidak dapat ditambahkan ke keranjang.');
        $this->assertDatabaseCount('carts', 0);
        $this->assertDatabaseCount('cart_details', 0);

        $this->actingAs($customer)
            ->get(route('books.show', $book))
            ->assertOk()
            ->assertSee('book-action-toast is-error')
            ->assertSee('Stok buku habis dan tidak dapat ditambahkan ke keranjang.');
    }

    public function test_admin_cannot_add_books_to_a_cart(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $book = $this->createBook();

        $this->actingAs($admin)
            ->post(route('cart.items.store', $book))
            ->assertForbidden();

        $this->assertDatabaseCount('carts', 0);
        $this->assertDatabaseCount('cart_details', 0);
    }

    public function test_guest_is_redirected_to_login_before_adding_a_book_to_a_cart(): void
    {
        $book = $this->createBook();

        $this->post(route('cart.items.store', $book))
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('carts', 0);
        $this->assertDatabaseCount('cart_details', 0);
    }

    private function createBook(int $stock = 10): Book
    {
        $category = Category::query()->create(['category_name' => 'Fiksi']);

        return Book::query()->create([
            'id_categories' => $category->id_categories,
            'title' => 'Buku Keranjang',
            'author' => 'Penulis',
            'price' => 50000,
            'stock' => $stock,
        ]);
    }

    private function createCustomer(): User
    {
        $customer = User::factory()->create();
        $customer->forceFill(['role' => 'customer'])->save();

        return $customer;
    }
}
