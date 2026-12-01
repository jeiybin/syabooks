<?php

namespace Tests\Feature\Admin;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\Feature\Concerns\CreatesCatalogSchema;
use Tests\TestCase;

class BookCatalogTest extends TestCase
{
    use CreatesCatalogSchema;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createCatalogTables();
        $this->createBookReferenceTables();
    }

    public function test_guest_is_redirected_to_login_from_the_book_catalog(): void
    {
        $response = $this->get(route('admin.books.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_customer_is_forbidden_from_the_book_catalog(): void
    {
        $customer = User::factory()->create();

        $response = $this->actingAs($customer)->get(route('admin.books.index'));

        $response->assertForbidden();
    }

    public function test_admin_can_search_and_filter_books_by_category(): void
    {
        $admin = $this->createAdmin();
        $fiction = $this->createCategory('Fiksi');
        $history = $this->createCategory('Sejarah');
        $matchingBook = $this->createBook($fiction, [
            'title' => 'Laut Bercerita',
            'author' => 'Leila S. Chudori',
        ]);
        $this->createBook($history, [
            'title' => 'Sejarah Indonesia',
            'author' => 'Penulis Lain',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.books.index', [
            'search' => 'Laut',
            'id_categories' => $fiction->id_categories,
        ]));

        $response->assertOk()
            ->assertViewIs('admin.books.katalog')
            ->assertSee($matchingBook->title)
            ->assertDontSee('Sejarah Indonesia');
    }

    public function test_search_text_is_treated_as_a_literal_value(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory();
        $this->createBook($category, ['title' => 'Buku pertama']);
        $this->createBook($category, ['title' => 'Buku kedua']);

        $response = $this->actingAs($admin)->get(route('admin.books.index', [
            'search' => "' OR 1=1 --",
        ]));

        $response->assertOk()
            ->assertDontSee('Buku pertama')
            ->assertDontSee('Buku kedua');
    }

    public function test_catalog_escapes_book_titles_from_the_database(): void
    {
        $admin = $this->createAdmin();
        $book = $this->createBook($this->createCategory(), [
            'title' => '<script>alert(1)</script>',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.books.index'));

        $response->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee($book->title, false);
    }

    public function test_admin_can_add_a_category_and_create_a_book(): void
    {
        $admin = $this->createAdmin();

        $categoryResponse = $this->actingAs($admin)->post(route('admin.categories.store'), [
            'category_name' => 'Fiksi',
            'description' => 'Novel dan cerita pendek',
        ]);

        $categoryResponse->assertRedirect(route('admin.books.index'));
        $this->assertDatabaseHas('categories', ['category_name' => 'Fiksi']);

        $category = Category::query()->where('category_name', 'Fiksi')->firstOrFail();
        $bookResponse = $this->post(route('admin.books.store'), [
            'id_categories' => $category->id_categories,
            'title' => 'Laut Bercerita',
            'author' => 'Leila S. Chudori',
            'publisher' => 'Kepustakaan Populer Gramedia',
            'isbn' => '9786024246945',
            'price' => '125000.00',
            'stock' => 8,
            'description' => 'Sebuah novel.',
        ]);

        $bookResponse->assertRedirect(route('admin.books.index'));
        $this->assertModelExists(Book::query()->where('isbn', '9786024246945')->firstOrFail());
    }

    public function test_admin_can_save_a_book_cover_as_binary_data_and_serve_it(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory();
        $coverContents = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC');
        $cover = UploadedFile::fake()->createWithContent(
            'cover.png',
            $coverContents,
        );

        $response = $this->actingAs($admin)->post(route('admin.books.store'), [
            'id_categories' => $category->id_categories,
            'title' => 'Buku Dengan Sampul',
            'author' => 'Penulis Contoh',
            'price' => 50000,
            'cover_image' => $cover,
        ]);

        $response->assertRedirect(route('admin.books.index'));
        $book = Book::query()->where('title', 'Buku Dengan Sampul')->firstOrFail();
        $this->assertSame($coverContents, $book->cover_image);

        $this->get(route('books.cover', $book))
            ->assertOk()
            ->assertHeader('content-type', 'image/png')
            ->assertContent($coverContents);
    }

    public function test_cover_endpoint_returns_not_found_when_database_content_is_not_an_image(): void
    {
        $book = $this->createBook($this->createCategory(), [
            'cover_image' => 'not an image',
        ]);

        $this->get(route('books.cover', $book))
            ->assertNotFound();
    }

    public function test_admin_cannot_create_a_book_with_an_unknown_category(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->post(route('admin.books.store'), [
            'id_categories' => 999,
            'title' => 'Buku Tanpa Kategori',
            'author' => 'Penulis',
            'price' => 50000,
        ]);

        $response->assertSessionHasErrors('id_categories');
        $this->assertDatabaseMissing('books', ['title' => 'Buku Tanpa Kategori']);
    }

    public function test_admin_can_update_a_book_without_reentering_a_unique_isbn(): void
    {
        $admin = $this->createAdmin();
        $category = $this->createCategory();
        $book = $this->createBook($category, [
            'title' => 'Judul Lama',
            'isbn' => '9786024246945',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.books.update', $book), [
            'id_categories' => $category->id_categories,
            'title' => 'Judul Baru',
            'author' => 'Penulis Baru',
            'publisher' => 'Penerbit Baru',
            'isbn' => '9786024246945',
            'price' => 75000,
            'stock' => 12,
            'description' => 'Deskripsi baru.',
        ]);

        $response->assertRedirect(route('admin.books.index'));
        $this->assertDatabaseHas('books', [
            'id_books' => $book->id_books,
            'title' => 'Judul Baru',
            'isbn' => '9786024246945',
            'stock' => 12,
        ]);
    }

    public function test_admin_cannot_delete_a_book_used_by_a_cart(): void
    {
        $admin = $this->createAdmin();
        $book = $this->createBook($this->createCategory());
        DB::table('cart_details')->insert(['id_books' => $book->id_books]);

        $response = $this->actingAs($admin)->delete(route('admin.books.destroy', $book));

        $response->assertSessionHas('error', 'Buku tidak dapat dihapus karena sudah digunakan pada keranjang, pesanan, ulasan, atau wishlist.');
        $this->assertModelExists($book);
    }

    public function test_admin_can_delete_a_book_without_references(): void
    {
        $admin = $this->createAdmin();
        $book = $this->createBook($this->createCategory());

        $response = $this->actingAs($admin)->delete(route('admin.books.destroy', $book));

        $response->assertRedirect(route('admin.books.index'));
        $this->assertDatabaseMissing('books', ['id_books' => $book->id_books]);
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        return $admin;
    }

    private function createCategory(string $name = 'Fiksi'): Category
    {
        return Category::query()->create(['category_name' => $name]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createBook(Category $category, array $attributes = []): Book
    {
        return Book::query()->create(array_merge([
            'id_categories' => $category->id_categories,
            'title' => 'Contoh Buku',
            'author' => 'Penulis Contoh',
            'publisher' => 'Penerbit Contoh',
            'isbn' => null,
            'price' => 50000,
            'stock' => 10,
            'description' => 'Deskripsi buku contoh.',
        ], $attributes));
    }
}
