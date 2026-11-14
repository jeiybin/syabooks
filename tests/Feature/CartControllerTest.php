<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Concerns\CreatesCatalogSchema;
use Tests\TestCase;

class CartControllerTest extends TestCase
{
    use RefreshDatabase;
    use CreatesCatalogSchema;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createCatalogTables();
        $this->createBookInteractionTables();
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
