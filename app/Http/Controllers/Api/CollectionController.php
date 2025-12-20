<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserCard;
use App\Services\CollectionService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

class CollectionController extends Controller
{

    use AuthorizesRequests, ValidatesRequests;

    public function __construct(
        private CollectionService $collectionService
    ) {}

    /**
     * Add card to collection
     * POST /api/collection/cards
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'card_id' => 'required|exists:cards,id',
            'quantity' => 'nullable|integer|min:1|max:999',
            'condition' => 'nullable|in:' . implode(',', UserCard::CONDITIONS),
            'foil' => 'boolean',
            'language' => 'nullable|string|max:10',
            'purchase_price' => 'nullable|numeric|min:0',
            'purchase_date' => 'nullable|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        $userCard = $this->collectionService->addCard(
            $request->user(),
            $validated['card_id'],
            $validated
        );

        return response()->json([
            'message' => 'Card added to collection',
            'data' => $userCard->load('card'),
        ], 201);
    }

    /**
     * Update card in collection
     * PATCH /api/collection/cards/{userCard}
     */
    public function update(Request $request, UserCard $userCard): JsonResponse
    {
        $this->authorize('update', $userCard);

        $validated = $request->validate([
            'quantity' => 'nullable|integer|min:1|max:999',
            'condition' => 'nullable|in:' . implode(',', UserCard::CONDITIONS),
            'purchase_price' => 'nullable|numeric|min:0',
            'purchase_date' => 'nullable|date',
            'notes' => 'nullable|string|max:1000',
        ]);

        $userCard = $this->collectionService->updateCard($userCard, $validated);

        return response()->json([
            'message' => 'Card updated',
            'data' => $userCard->load('card'),
        ]);
    }

    /**
     * Remove card from collection
     * DELETE /api/collection/cards/{userCard}
     */
    public function destroy(UserCard $userCard): JsonResponse
    {
        $this->authorize('delete', $userCard);

        $this->collectionService->removeCard($userCard);

        return response()->json([
            'message' => 'Card removed from collection',
        ]);
    }
}
