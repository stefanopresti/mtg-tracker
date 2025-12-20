<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class WishlistController extends Controller
{
    /**
     * Display user's wishlist
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        $wishlists = $user->wishlists()
            ->with(['items.card', 'items.deck'])
            ->get()
            ->map(function ($wishlist) {
                return [
                    'id' => $wishlist->id,
                    'name' => $wishlist->name,
                    'description' => $wishlist->description,
                    'items' => $wishlist->items->map(fn($item) => [
                        'id' => $item->id,
                        'card' => [
                            'id' => $item->card->id,
                            'scryfall_id' => $item->card->scryfall_id,
                            'name' => $item->card->name,
                            'image_url' => $item->card->getImageUrl(),
                            'price_usd' => $item->card->getPriceUsd(),
                            'type_line' => $item->card->type_line,
                        ],
                        'quantity' => $item->quantity,
                        'priority' => $item->priority,
                        'max_price' => $item->max_price,
                        'within_budget' => $item->isWithinBudget(),
                        'deck' => $item->deck ? [
                            'id' => $item->deck->id,
                            'name' => $item->deck->name,
                        ] : null,
                    ]),
                    'total_value' => $wishlist->getTotalValue(),
                ];
            });

        return Inertia::render('Wishlist/Index', [
            'wishlists' => $wishlists,
        ]);
    }
}
