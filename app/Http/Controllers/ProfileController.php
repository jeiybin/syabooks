<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        $wishlistCount = $user->role === 'customer'
            ? DB::table('wishlists')->where('id_users', $user->getKey())->count()
            : 0;
        $cartCount = $user->role === 'customer'
            ? DB::table('cart_details')
                ->join('carts', 'carts.id_carts', '=', 'cart_details.id_carts')
                ->where('carts.id_users', $user->getKey())
                ->sum('cart_details.quantity')
            : 0;

        return view('profile.show', [
            'user' => $user,
            'wishlistCount' => $wishlistCount,
            'cartCount' => (int) $cartCount,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash:ascii',
                Rule::unique('users', 'username')->ignore($user->getKey(), 'id_users'),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($user->getKey(), 'id_users'),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'date_of_birth' => ['nullable', 'date', 'before_or_equal:today'],
        ]);

        $user->update([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?: null,
            'date_of_birth' => $validated['date_of_birth'] ?: null,
        ]);

        return redirect()
            ->route('profile')
            ->with('status', 'Profil berhasil diperbarui.');
    }
}
