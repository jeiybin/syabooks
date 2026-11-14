<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookController extends Controller
{
    public function show(Book $book): View
    {
        $book->loadMissing('category');
        $user = auth()->user();
        $isInWishlist = $user?->role === 'customer'
            && DB::table('wishlists')
                ->where('id_users', $user->getKey())
                ->where('id_books', $book->getKey())
                ->exists();

        return view('books.show', [
            'book' => $book,
            'isInWishlist' => $isInWishlist,
        ]);
    }
}
