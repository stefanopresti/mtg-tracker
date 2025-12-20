<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ScryfallService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CardController extends Controller
{
    public function __construct(
        private ScryfallService $scryfallService
    ) {}

    /**
     * Search for cards
     * GET /api/cards/search?q=lightning+bolt
     */
    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'q' => 'required|string|min:2',
            'limit' => 'nullable|integer|min:1|max:50',
        ]);

        $cards = $this->scryfallService->searchCards(
            $request->input('q'),
            $request->input('limit', 20)
        );

        return response()->json([
            'data' => $cards->map(fn($card) => [
                'id' => $card->id,
                'scryfall_id' => $card->scryfall_id,
                'name' => $card->name,
                'mana_cost' => $card->mana_cost,
                'cmc' => $card->cmc,
                'type_line' => $card->type_line,
                'oracle_text' => $card->oracle_text,
                'colors' => $card->colors,
                'image_url' => $card->getImageUrl(),
                'price_usd' => $card->getPriceUsd(),
                'price_eur' => $card->getPriceEur(),
                'set_name' => $card->set_name,
                'rarity' => $card->rarity,
            ]),
        ]);
    }

    /**
     * Get specific card details
     * GET /api/cards/{scryfallId}
     */
    public function show(string $scryfallId): JsonResponse
    {
        $card = $this->scryfallService->getCardById($scryfallId);

        if (!$card) {
            return response()->json([
                'message' => 'Card not found',
            ], 404);
        }

        return response()->json([
            'data' => [
                'id' => $card->id,
                'scryfall_id' => $card->scryfall_id,
                'oracle_id' => $card->oracle_id,
                'name' => $card->name,
                'mana_cost' => $card->mana_cost,
                'cmc' => $card->cmc,
                'type_line' => $card->type_line,
                'oracle_text' => $card->oracle_text,
                'colors' => $card->colors,
                'color_identity' => $card->color_identity,
                'keywords' => $card->keywords,
                'power' => $card->power,
                'toughness' => $card->toughness,
                'image_url' => $card->getImageUrl(),
                'image_uris' => $card->image_uris,
                'price_usd' => $card->getPriceUsd(),
                'price_eur' => $card->getPriceEur(),
                'prices' => $card->prices,
                'set_code' => $card->set_code,
                'set_name' => $card->set_name,
                'rarity' => $card->rarity,
                'legalities' => $card->legalities,
                'edhrec_rank' => $card->edhrec_rank,
            ],
        ]);
    }

    /**
     * Get card printings
     * GET /api/cards/{scryfallId}/printings
     */
    public function printings(string $scryfallId): JsonResponse
    {
        $card = $this->scryfallService->getCardById($scryfallId);

        if (!$card) {
            return response()->json([
                'message' => 'Card not found',
            ], 404);
        }

        $printings = $this->scryfallService->getCardPrintings($card->oracle_id);

        return response()->json([
            'data' => $printings->map(fn($c) => [
                'id' => $c->id,
                'scryfall_id' => $c->scryfall_id,
                'name' => $c->name,
                'set_code' => $c->set_code,
                'set_name' => $c->set_name,
                'collector_number' => $c->collector_number,
                'image_url' => $c->getImageUrl(),
                'price_usd' => $c->getPriceUsd(),
                'rarity' => $c->rarity,
                'released_at' => $c->released_at,
            ]),
        ]);
    }
}
