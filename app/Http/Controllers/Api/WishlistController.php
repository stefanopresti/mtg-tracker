<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Wishlist, WishlistItem};
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

class WishlistController extends Controller
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Add item to wishlist
     * POST /api/wishlist/items
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'wishlist_id' => 'required|exists:wishlists,id',
            'card_id' => 'required|exists:cards,id',
            'deck_id' => 'nullable|exists:decks,id',
            'quantity' => 'nullable|integer|min:1|max:99',
            'priority' => 'nullable|in:' . implode(',', WishlistItem::PRIORITIES),
            'max_price' => 'nullable|numeric|min:0',
            'foil_preference' => 'nullable|in:' . implode(',', WishlistItem::FOIL_PREFERENCES),
            'notes' => 'nullable|string|max:500',
        ]);

        // Verify wishlist belongs to user
        $wishlist = Wishlist::findOrFail($validated['wishlist_id']);
        $this->authorize('update', $wishlist);

        $item = $wishlist->items()->create($validated);

        return response()->json([
            'message' => 'Item added to wishlist',
            'data' => $item->load('card'),
        ], 201);
    }

    /**
     * Remove item from wishlist
     * DELETE /api/wishlist/items/{item}
     */
    public function destroy(WishlistItem $item): JsonResponse
    {
        $this->authorize('delete', $item);

        $item->delete();

        return response()->json([
            'message' => 'Item removed from wishlist',
        ]);
    }
}
