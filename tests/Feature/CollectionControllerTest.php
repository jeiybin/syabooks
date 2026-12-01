<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\CreatesCatalogSchema;
use Tests\TestCase;

class CollectionControllerTest extends TestCase
{
    use CreatesCatalogSchema;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createCatalogTables();
        $this->createBookInteractionTables();
    }

    public function test_collection_page_lists_books_from_the_database_and_is_reachable_from_home(): void
    {
        $book = $this->createBook($this->createCategory(), 'Buku Koleksi');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('collection.index').'"', false);

        $this->get(route('collection.index'))
            ->assertOk()
            ->assertViewIs('katalog')
            ->assertSee($book->title)
            ->assertSee($book->author)
            ->assertSee('Rp 50.000')
            ->assertSee(route('books.show', $book))
            ->assertSee(route('cart.items.store', $book))
            ->assertSee('collection-pagination')
            ->assertSee('aria-current="page">1', false);
    }

    public function test_collection_searches_titles_or_authors_and_filters_by_category(): void
    {
        $fiction = $this->createCategory('Fiksi');
        $history = $this->createCategory('Sejarah');
        $titleMatch = $this->createBook($fiction, 'Laut Bercerita');
        $authorMatch = $this->createBook($fiction, 'Novel Pilihan', ['author' => 'Leila Laut']);
        $this->createBook($history, 'Sejarah Laut Indonesia');

        $response = $this->get(route('collection.index', [
            'search' => 'Laut',
            'id_categories' => $fiction->id_categories,
        ]));

        $response->assertOk()
            ->assertSee($titleMatch->title)
            ->assertSee($authorMatch->title)
            ->assertSee('Semua Kategori')
            ->assertSee('Sejarah')
            ->assertDontSee('Sejarah Laut Indonesia');
    }

    public function test_collection_limits_results_to_twenty_and_preserves_filters_in_pagination(): void
    {
        $category = $this->createCategory('Fiksi');
        for ($number = 1; $number <= 21; $number++) {
            $this->createBook($category, sprintf('Novel koleksi %02d', $number));
        }

        $filters = [
            'search' => 'Novel koleksi',
            'id_categories' => $category->id_categories,
        ];
        $firstPage = $this->get(route('collection.index', $filters));

        $firstPage->assertOk()
            ->assertViewHas('books', fn ($books): bool => $books->perPage() === 20 && $books->count() === 20)
            ->assertSee('Novel koleksi 21')
            ->assertDontSee('Novel koleksi 01')
            ->assertSee('page=2')
            ->assertSee('id_categories='.$category->id_categories);

        $this->get(route('collection.index', $filters + ['page' => 2]))
            ->assertOk()
            ->assertSee('Novel koleksi 01')
            ->assertDontSee('Novel koleksi 21');
    }

    public function test_collection_displays_an_empty_message_when_no_books_match(): void
    {
        $this->get(route('collection.index', ['search' => 'Tidak ditemukan']))
            ->assertOk()
            ->assertSee('Buku tidak ditemukan');
    }

    private function createCategory(string $name = 'Fiksi'): Category
    {
        return Category::query()->create(['category_name' => $name]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createBook(Category $category, string $title, array $attributes = []): Book
    {
        return Book::query()->create(array_merge([
            'id_categories' => $category->id_categories,
            'title' => $title,
            'author' => 'Penulis Syabooks',
            'price' => 50000,
            'stock' => 5,
        ], $attributes));
    }
}
