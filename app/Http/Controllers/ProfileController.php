<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        $wishlistBooks = collect();

        if ($user->role === 'customer') {
            $wishlistBooks = Book::query()
                ->join('wishlists', 'wishlists.id_books', '=', 'books.id_books')
                ->where('wishlists.id_users', $user->getKey())
                ->with('category')
                ->orderByDesc('wishlists.created_at')
                ->get(['books.*']);
        }

        return view('profile.show', [
            'user' => $user,
            'wishlistBooks' => $wishlistBooks,
        ]);
    }
}
