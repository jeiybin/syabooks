<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\CreatesCatalogSchema;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use CreatesCatalogSchema;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createCatalogTables();
        $this->createBookInteractionTables();
    }

    public function test_home_page_displays_books_from_the_database_instead_of_sample_books(): void
    {
        $category = Category::query()->create(['category_name' => 'Fiksi']);
        $book = Book::query()->create([
            'id_categories' => $category->id_categories,
            'title' => 'Buku dari database',
            'author' => 'Penulis Syabooks',
            'price' => 82000,
            'stock' => 20,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee($book->title)
            ->assertSee($book->author)
            ->assertSee($category->category_name)
            ->assertSee('Rp 82.000')
            ->assertSee(route('books.show', $book))
            ->assertDontSee('Sapiens')
            ->assertDontSee('Before the Coffee Gets Cold');
    }

    public function test_home_page_hides_the_cart_link_for_guests(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('aria-label="Keranjang, 2 buku"', false);
    }

    public function test_home_page_displays_the_cart_link_for_authenticated_users(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('home'))
            ->assertOk()
            ->assertSee('aria-label="Keranjang, 2 buku"', false);
    }

    public function test_book_detail_displays_book_attributes_for_guests(): void
    {
        $category = Category::query()->create(['category_name' => 'Self Improvement']);
        $book = Book::query()->create([
            'id_categories' => $category->id_categories,
            'title' => 'Detail Buku',
            'author' => 'Penulis Syabooks',
            'publisher' => 'Penerbit Contoh',
            'isbn' => '9786021234567',
            'price' => 82000,
            'stock' => 4,
            'description' => 'Deskripsi lengkap untuk buku ini.',
            'cover_image' => base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC'),
        ]);

        $response = $this->get(route('books.show', $book));

        $response->assertOk()
            ->assertSee($book->title)
            ->assertSee($book->author)
            ->assertSee($book->publisher)
            ->assertSee($book->isbn)
            ->assertSee($book->description)
            ->assertSee(route('books.cover', $book, false))
            ->assertSee($category->category_name)
            ->assertSee('Rp 82.000')
            ->assertSee('Tersedia · 4 buku')
            ->assertSee('Tambahkan '.$book->title.' ke keranjang')
            ->assertSee('Tambahkan '.$book->title.' ke wishlist');
    }

    public function test_book_detail_shows_fallbacks_when_optional_fields_are_empty_and_stock_is_zero(): void
    {
        $book = Book::query()->create([
            'id_categories' => Category::query()->create(['category_name' => 'Fiksi'])->id_categories,
            'title' => 'Buku Tanpa Stok',
            'author' => 'Penulis',
            'price' => 50000,
            'stock' => 0,
        ]);

        $this->get(route('books.show', $book))
            ->assertOk()
            ->assertSee('Deskripsi buku belum tersedia.')
            ->assertSee('Belum dicantumkan')
            ->assertSee('Stok habis')
            ->assertSee('0 buku');
    }

    public function test_book_detail_is_accessible_to_customers_and_admins(): void
    {
        $book = Book::query()->create([
            'id_categories' => Category::query()->create(['category_name' => 'Fiksi'])->id_categories,
            'title' => 'Buku Semua Role',
            'author' => 'Penulis',
            'price' => 50000,
            'stock' => 1,
        ]);
        $customer = User::factory()->create();
        $customer->forceFill(['role' => 'customer'])->save();
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $customerResponse = $this->actingAs($customer)->get(route('books.show', $book));
        $customerResponse->assertOk()
            ->assertSee($book->title)
            ->assertSee('Tambahkan '.$book->title.' ke keranjang')
            ->assertSee('Tambahkan '.$book->title.' ke wishlist');

        $adminResponse = $this->actingAs($admin)->get(route('books.show', $book));
        $adminResponse->assertOk()
            ->assertSee($book->title)
            ->assertDontSee('Tambahkan '.$book->title.' ke keranjang')
            ->assertDontSee('Tambahkan '.$book->title.' ke wishlist');
    }

    public function test_book_detail_returns_not_found_for_an_unknown_book(): void
    {
        $this->get('/books/999')->assertNotFound();
    }

    public function test_home_page_shows_an_empty_state_when_the_database_has_no_books(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Belum ada buku di katalog')
            ->assertDontSee('Sapiens')
            ->assertDontSee('Before the Coffee Gets Cold');
    }
}
