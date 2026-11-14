<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('welcome', [
            'books' => Book::query()
                ->with('category')
                ->latest('created_at')
                ->take(4)
                ->get(),
        ]);
    }
}
