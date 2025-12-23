<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    CardController,
    CollectionController,
    DeckController,
    WishlistController,
};

/*
|--------------------------------------------------------------------------
| API Routes - Public
|--------------------------------------------------------------------------
*/

// Card Search - Public (no authentication required)
Route::prefix('cards')->group(function () {
    Route::get('/search', [CardController::class, 'search'])
        ->name('api.cards.search');
    Route::get('/{scryfall_id}', [CardController::class, 'show'])
        ->name('api.cards.show');
    Route::get('/{scryfall_id}/printings', [CardController::class, 'printings'])
        ->name('api.cards.printings');
});

/*
|--------------------------------------------------------------------------
| API Routes - Authenticated
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Collection Management
    Route::prefix('collection')->group(function () {
        Route::post('/cards', [CollectionController::class, 'store'])
            ->name('api.collection.store');
        Route::patch('/cards/{userCard}', [CollectionController::class, 'update'])
            ->name('api.collection.update');
        Route::delete('/cards/{userCard}', [CollectionController::class, 'destroy'])
            ->name('api.collection.destroy');
    });

    // Deck Management
    Route::prefix('decks')->group(function () {
        Route::post('/', [DeckController::class, 'store'])
            ->name('api.decks.store');

        // Deck Cards
        Route::post('/{deck}/cards', [DeckController::class, 'addCard'])
            ->name('api.decks.addCard');
        Route::patch('/{deck}/cards/{deckCard}', [DeckController::class, 'updateCard'])
            ->name('api.decks.updateCard');
        Route::delete('/{deck}/cards/{deckCard}', [DeckController::class, 'removeCard'])
            ->name('api.decks.removeCard');

        // Import/Export
        Route::post('/{deck}/import', [DeckController::class, 'import'])
            ->name('api.decks.import');
        Route::get('/{deck}/export', [DeckController::class, 'export'])
            ->name('api.decks.export');
    });

    // Wishlist Management
    Route::prefix('wishlist')->group(function () {
        Route::post('/items', [WishlistController::class, 'store'])
            ->name('api.wishlist.store');
        Route::delete('/items/{item}', [WishlistController::class, 'destroy'])
            ->name('api.wishlist.destroy');
    });
});
