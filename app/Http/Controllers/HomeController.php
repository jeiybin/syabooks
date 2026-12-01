<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();
        $cartCount = $user?->role === 'customer'
            ? DB::table('cart_details')
                ->join('carts', 'carts.id_carts', '=', 'cart_details.id_carts')
                ->where('carts.id_users', $user->getKey())
                ->sum('cart_details.quantity')
            : 0;

        return view('welcome', [
            'books' => Book::query()
                ->with('category')
                ->latest('created_at')
                ->take(6)
                ->get(),
            'cartCount' => (int) $cartCount,
        ]);
    }
}
