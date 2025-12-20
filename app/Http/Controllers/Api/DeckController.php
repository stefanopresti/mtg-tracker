<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Deck;
use App\Models\DeckCard;
use App\Services\DeckService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

class DeckController extends Controller
{
    use AuthorizesRequests, ValidatesRequests;

    public function __construct(
        private DeckService $deckService
    ) {}

    /**
     * Create new deck
     * POST /api/decks
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'format' => 'nullable|in:' . implode(',', Deck::FORMATS),
            'description' => 'nullable|string',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
            'is_public' => 'boolean',
        ]);

        $deck = $this->deckService->createDeck($request->user(), $validated);
        $deckDetails = $this->deckService->getDeckDetails($deck);

        return response()->json([
            'message' => 'Deck created',
            'data' => $deckDetails,
        ], 201);
    }

    /**
     * Add card to deck
     * POST /api/decks/{deck}/cards
     */
    public function addCard(Request $request, Deck $deck): JsonResponse
    {
        $this->authorize('update', $deck);

        $validated = $request->validate([
            'card_id' => 'required|exists:cards,id',
            'quantity' => 'nullable|integer|min:1|max:99',
            'category' => 'nullable|in:' . implode(',', DeckCard::CATEGORIES),
            'notes' => 'nullable|string|max:500',
        ]);

        $deckCard = $this->deckService->addCard($deck, $validated['card_id'], $validated);

        return response()->json([
            'message' => 'Card added to deck',
            'data' => $deckCard->load('card'),
        ], 201);
    }

    /**
     * Update card in deck
     * PATCH /api/decks/{deck}/cards/{deckCard}
     */
    public function updateCard(Request $request, Deck $deck, DeckCard $deckCard): JsonResponse
    {
        $this->authorize('update', $deck);

        if ($deckCard->deck_id !== $deck->id) {
            return response()->json([
                'message' => 'Card does not belong to this deck',
            ], 403);
        }

        $validated = $request->validate([
            'quantity' => 'nullable|integer|min:1|max:99',
            'category' => 'nullable|in:' . implode(',', DeckCard::CATEGORIES),
            'notes' => 'nullable|string|max:500',
        ]);

        $deckCard = $this->deckService->updateCard($deckCard, $validated);

        return response()->json([
            'message' => 'Card updated',
            'data' => $deckCard->load('card'),
        ]);
    }

    /**
     * Remove card from deck
     * DELETE /api/decks/{deck}/cards/{deckCard}
     */
    public function removeCard(Deck $deck, DeckCard $deckCard): JsonResponse
    {
        $this->authorize('update', $deck);

        if ($deckCard->deck_id !== $deck->id) {
            return response()->json([
                'message' => 'Card does not belong to this deck',
            ], 403);
        }

        $this->deckService->removeCard($deckCard);

        return response()->json([
            'message' => 'Card removed from deck',
        ]);
    }

    /**
     * Import deck list
     * POST /api/decks/{deck}/import
     */
    public function import(Request $request, Deck $deck): JsonResponse
    {
        $this->authorize('update', $deck);

        $validated = $request->validate([
            'deck_list' => 'required|string',
            'category' => 'nullable|in:' . implode(',', DeckCard::CATEGORIES),
        ]);

        $imported = $this->deckService->importDeckList(
            $deck,
            $validated['deck_list'],
            $validated['category'] ?? 'mainboard'
        );

        return response()->json([
            'message' => 'Deck list imported',
            'data' => [
                'imported_count' => $imported->count(),
                'cards' => $imported->load('card'),
            ],
        ]);
    }

    /**
     * Export deck list
     * GET /api/decks/{deck}/export
     */
    public function export(Deck $deck): JsonResponse
    {
        $this->authorize('view', $deck);

        $deckList = $this->deckService->exportDeckList($deck);

        return response()->json([
            'data' => [
                'deck_list' => $deckList,
            ],
        ]);
    }
}
