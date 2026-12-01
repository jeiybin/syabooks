<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $wishlistBooks = Book::query()
            ->join('wishlists', 'wishlists.id_books', '=', 'books.id_books')
            ->where('wishlists.id_users', $user->getKey())
            ->with('category')
            ->orderByDesc('wishlists.created_at')
            ->get(['books.*']);

        return view('wishlist.index', [
            'user' => $user,
            'wishlistBooks' => $wishlistBooks,
        ]);
    }

    public function store(Request $request, Book $book): RedirectResponse
    {
        DB::table('wishlists')->upsert(
            [[
                'id_users' => $request->user()->getKey(),
                'id_books' => $book->getKey(),
                'created_at' => now(),
            ]],
            ['id_users', 'id_books'],
            ['created_at'],
        );

        return back()->with('status', 'Buku "'.$book->title.'" berhasil ditambahkan ke wishlist.');
    }

    public function destroy(Request $request, Book $book): RedirectResponse
    {
        $deleted = DB::table('wishlists')
            ->where('id_users', $request->user()->getKey())
            ->where('id_books', $book->getKey())
            ->delete();

        $message = $deleted > 0
            ? 'Buku "'.$book->title.'" dihapus dari wishlist.'
            : 'Buku tersebut tidak ada di wishlist.';

        return back()->with('status', $message);
    }
}
