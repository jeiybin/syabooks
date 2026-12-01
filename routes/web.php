<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BookController as PublicBookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/koleksi', [CollectionController::class, 'index'])->name('collection.index');
Route::get('/books/{book}/cover', [PublicBookController::class, 'cover'])->name('books.cover');
Route::get('/books/{book}', [PublicBookController::class, 'show'])->name('books.show');

Route::middleware(['auth', 'customer'])->group(function (): void {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/books/{book}', [CartController::class, 'store'])->name('cart.items.store');
    Route::patch('/cart/books/{book}', [CartController::class, 'update'])->name('cart.items.update');
    Route::delete('/cart/books/{book}', [CartController::class, 'destroy'])->name('cart.items.destroy');
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [CartController::class, 'processCheckout'])->name('checkout.process');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/books/{book}', [WishlistController::class, 'store'])->name('wishlist.items.store');
    Route::delete('/wishlist/books/{book}', [WishlistController::class, 'destroy'])->name('wishlist.items.destroy');

    Route::get('/addresses', [AddressController::class, 'index'])->name('addresses.index');
    Route::post('/addresses', [AddressController::class, 'store'])->name('addresses.store');
    Route::patch('/addresses/{address}', [AddressController::class, 'update'])->name('addresses.update');
    Route::delete('/addresses/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');
    Route::patch('/addresses/{address}/default', [AddressController::class, 'setDefault'])->name('addresses.default');

    Route::get('/addresses/regions/provinces', [AddressController::class, 'provinces'])->name('addresses.regions.provinces');
    Route::get('/addresses/regions/provinces/{provinceId}/cities', [AddressController::class, 'cities'])->name('addresses.regions.cities');
    Route::get('/addresses/regions/cities/{cityId}/districts', [AddressController::class, 'districts'])->name('addresses.regions.districts');
    Route::get('/addresses/regions/districts/{districtId}/villages', [AddressController::class, 'villages'])->name('addresses.regions.villages');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('books', BookController::class)->except(['show']);
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');

    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])
        ->middleware('throttle:registration')
        ->name('register.store');
});
