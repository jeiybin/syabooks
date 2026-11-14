<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'id_categories' => ['nullable', 'integer', Rule::exists('categories', 'id_categories')],
        ]);

        $books = Book::query()
            ->with('category')
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('title', 'like', '%'.$search.'%')
                        ->orWhere('author', 'like', '%'.$search.'%')
                        ->orWhere('publisher', 'like', '%'.$search.'%')
                        ->orWhere('isbn', 'like', '%'.$search.'%');
                });
            })
            ->when($filters['id_categories'] ?? null, function (Builder $query, int|string $categoryId): void {
                $query->where('id_categories', $categoryId);
            })
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.books.index', [
            'books' => $books,
            'categories' => Category::query()->orderBy('category_name')->get(),
            'totalBooks' => Book::query()->count(),
            'totalStock' => Book::query()->sum('stock'),
            'lowStockBooks' => Book::query()->where('stock', '<=', 5)->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.books.form', [
            'book' => new Book(),
            'categories' => Category::query()->orderBy('category_name')->get(),
            'isEditing' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $book = Book::query()->create($this->validatedBookData($request));

        return redirect()
            ->route('admin.books.index')
            ->with('status', 'Buku "'.$book->title.'" berhasil ditambahkan.');
    }

    public function edit(Book $book): View
    {
        return view('admin.books.form', [
            'book' => $book,
            'categories' => Category::query()->orderBy('category_name')->get(),
            'isEditing' => true,
        ]);
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $validated = $this->validatedBookData($request, $book);
        $newCoverImage = $validated['cover_image'] ?? null;
        $oldCoverImage = $book->cover_image;

        $book->update($validated);

        if ($newCoverImage !== null && $oldCoverImage !== $newCoverImage) {
            Storage::disk('public')->delete($oldCoverImage);
        }

        return redirect()
            ->route('admin.books.index')
            ->with('status', 'Buku "'.$book->title.'" berhasil diperbarui.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        $hasReferences = collect(['cart_details', 'order_details', 'reviews', 'wishlists'])
            ->contains(fn (string $table): bool => DB::table($table)
                ->where('id_books', $book->getKey())
                ->exists());

        if ($hasReferences) {
            return back()->with('error', 'Buku tidak dapat dihapus karena sudah digunakan pada keranjang, pesanan, ulasan, atau wishlist.');
        }

        $coverImage = $book->cover_image;
        $book->delete();

        if ($coverImage !== null) {
            Storage::disk('public')->delete($coverImage);
        }

        return redirect()
            ->route('admin.books.index')
            ->with('status', 'Buku berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedBookData(Request $request, ?Book $book = null): array
    {
        $isbnRule = Rule::unique('books', 'isbn');

        if ($book !== null) {
            $isbnRule->ignore($book->getKey(), 'id_books');
        }

        $validated = $request->validate([
            'id_categories' => ['required', 'integer', Rule::exists('categories', 'id_categories')],
            'title' => ['required', 'string', 'max:200'],
            'author' => ['required', 'string', 'max:150'],
            'publisher' => ['nullable', 'string', 'max:150'],
            'isbn' => ['nullable', 'string', 'max:30', $isbnRule],
            'price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $coverImage = $request->file('cover_image');
        unset($validated['cover_image']);

        if ($coverImage !== null) {
            $coverPath = $coverImage->storePublicly('book-covers', 'public');

            if (! is_string($coverPath)) {
                throw new RuntimeException('Sampul buku gagal disimpan.');
            }

            $validated['cover_image'] = $coverPath;
        }

        return $validated;
    }
}
