<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookController extends Controller
{
    public function cover(Book $book): Response
    {
        $image = $book->cover_image;

        if (! is_string($image) || $image === '') {
            abort(404);
        }

        $mimeType = (new \finfo(FILEINFO_MIME_TYPE))->buffer($image);

        if (! is_string($mimeType) || ! in_array($mimeType, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            abort(404);
        }

        return response($image, 200, ['Content-Type' => $mimeType]);
    }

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
