<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CollectionController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'id_categories' => ['nullable', 'integer', Rule::exists('categories', 'id_categories')],
        ]);
        $user = $request->user();
        $cartCount = $user?->role === 'customer'
            ? DB::table('cart_details')
                ->join('carts', 'carts.id_carts', '=', 'cart_details.id_carts')
                ->where('carts.id_users', $user->getKey())
                ->sum('cart_details.quantity')
            : 0;

        $books = Book::query()
            ->with('category')
            ->when($filters['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('title', 'like', '%'.$search.'%')
                        ->orWhere('author', 'like', '%'.$search.'%');
                });
            })
            ->when($filters['id_categories'] ?? null, function (Builder $query, int|string $categoryId): void {
                $query->where('id_categories', $categoryId);
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id_books')
            ->paginate(20)
            ->withQueryString();

        return view('katalog', [
            'books' => $books,
            'categories' => Category::query()->orderBy('category_name')->get(),
            'cartCount' => (int) $cartCount,
        ]);
    }
}
