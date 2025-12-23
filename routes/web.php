<?php

use App\Http\Controllers\{
    DashboardController,
    CollectionController,
    DeckController,
    WishlistController,
    ProfileController,
};
use Illuminate\Support\Facades\Route;

// Guest routes
Route::get('/', function () {
    return redirect()->route('login');
});

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Collection (full page view)
    Route::get('/collection', [CollectionController::class, 'index'])
        ->name('collection.index');
    Route::post('/collection/cards', [CollectionController::class, 'store'])
        ->name('collection.store');

    // Decks (full CRUD pages)
    Route::resource('decks', DeckController::class);

    // Wishlist (full page view)
    Route::get('/wishlist', [WishlistController::class, 'index'])
        ->name('wishlist.index');

    // Profile (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__ . '/auth.php';
