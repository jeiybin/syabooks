<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Concerns\CreatesCatalogSchema;
use Tests\TestCase;

class WishlistControllerTest extends TestCase
{
    use CreatesCatalogSchema;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createCatalogTables();
        $this->createBookInteractionTables();
    }

    public function test_customer_can_add_and_remove_a_book_from_their_wishlist(): void
    {
        $customer = $this->createCustomer();
        $book = $this->createBook();

        $this->actingAs($customer)
            ->from(route('books.show', $book))
            ->post(route('wishlist.items.store', $book))
            ->assertRedirect(route('books.show', $book))
            ->assertSessionHas('status', 'Buku "'.$book->title.'" berhasil ditambahkan ke wishlist.');

        $this->assertDatabaseHas('wishlists', [
            'id_users' => $customer->getKey(),
            'id_books' => $book->getKey(),
        ]);

        $this->actingAs($customer)
            ->get(route('books.show', $book))
            ->assertOk()
            ->assertSee('book-action-toast is-success')
            ->assertSee('Buku "'.$book->title.'" berhasil ditambahkan ke wishlist.');

        $this->actingAs($customer)
            ->from(route('books.show', $book))
            ->delete(route('wishlist.items.destroy', $book))
            ->assertRedirect(route('books.show', $book))
            ->assertSessionHas('status', 'Buku "'.$book->title.'" dihapus dari wishlist.');

        $this->assertDatabaseMissing('wishlists', [
            'id_users' => $customer->getKey(),
            'id_books' => $book->getKey(),
        ]);
    }

    public function test_adding_a_book_again_does_not_duplicate_the_wishlist_entry(): void
    {
        $customer = $this->createCustomer();
        $book = $this->createBook();

        $this->actingAs($customer)->post(route('wishlist.items.store', $book));
        $this->actingAs($customer)->post(route('wishlist.items.store', $book));

        $this->assertDatabaseCount('wishlists', 1);
        $this->assertDatabaseHas('wishlists', [
            'id_users' => $customer->getKey(),
            'id_books' => $book->getKey(),
        ]);
    }

    public function test_admin_cannot_add_or_remove_books_from_a_wishlist(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $book = $this->createBook();
        DB::table('wishlists')->insert([
            'id_users' => $admin->getKey(),
            'id_books' => $book->getKey(),
        ]);

        $this->actingAs($admin)
            ->post(route('wishlist.items.store', $book))
            ->assertForbidden();

        $this->actingAs($admin)
            ->delete(route('wishlist.items.destroy', $book))
            ->assertForbidden();

        $this->assertDatabaseCount('wishlists', 1);
        $this->assertDatabaseHas('wishlists', [
            'id_users' => $admin->getKey(),
            'id_books' => $book->getKey(),
        ]);
    }

    public function test_guest_is_redirected_to_login_before_changing_a_wishlist(): void
    {
        $book = $this->createBook();

        $this->post(route('wishlist.items.store', $book))
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('wishlists', 0);
    }

    public function test_guest_is_redirected_to_login_from_the_wishlist_page(): void
    {
        $this->get(route('wishlist.index'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_cannot_view_the_customer_wishlist_page(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)
            ->get(route('wishlist.index'))
            ->assertForbidden();
    }

    private function createBook(): Book
    {
        $category = Category::query()->create(['category_name' => 'Fiksi']);

        return Book::query()->create([
            'id_categories' => $category->id_categories,
            'title' => 'Buku Wishlist',
            'author' => 'Penulis',
            'price' => 50000,
            'stock' => 5,
        ]);
    }

    private function createCustomer(): User
    {
        $customer = User::factory()->create();
        $customer->forceFill(['role' => 'customer'])->save();

        return $customer;
    }
}
