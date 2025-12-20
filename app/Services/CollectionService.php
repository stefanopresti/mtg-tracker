<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserCard;
use App\Models\Card;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CollectionService
{
    /**
     * Get user's collection with statistics
     */
    public function getUserCollection(User $user, array $filters = []): Collection
    {
        $query = $user->userCards()->with('card');

        // Apply filters
        if (isset($filters['search'])) {
            $query->whereHas('card', function ($q) use ($filters) {
                $q->search($filters['search']);
            });
        }

        if (isset($filters['colors']) && !empty($filters['colors'])) {
            $query->whereHas('card', function ($q) use ($filters) {
                $q->withColors($filters['colors']);
            });
        }

        if (isset($filters['rarity'])) {
            $query->whereHas('card', function ($q) use ($filters) {
                $q->where('rarity', $filters['rarity']);
            });
        }

        if (isset($filters['foil'])) {
            $query->where('foil', $filters['foil']);
        }

        return $query->latest()->get()->map(fn($uc) => $this->formatUserCard($uc));
    }

    /**
     * Add card to user's collection
     */
    public function addCard(User $user, int $cardId, array $data = []): UserCard
    {
        // Check if user already has this exact card (same foil, language)
        $existing = $user->userCards()
            ->where('card_id', $cardId)
            ->where('foil', $data['foil'] ?? false)
            ->where('language', $data['language'] ?? 'en')
            ->first();

        if ($existing) {
            // Update quantity
            $existing->increment('quantity', $data['quantity'] ?? 1);

            Log::info('Card quantity updated in collection', [
                'user_id' => $user->id,
                'card_id' => $cardId,
                'new_quantity' => $existing->quantity
            ]);

            return $existing;
        }

        // Create new entry
        $userCard = $user->userCards()->create([
            'card_id' => $cardId,
            'quantity' => $data['quantity'] ?? 1,
            'condition' => $data['condition'] ?? 'near_mint',
            'foil' => $data['foil'] ?? false,
            'language' => $data['language'] ?? 'en',
            'purchase_price' => $data['purchase_price'] ?? null,
            'purchase_date' => $data['purchase_date'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);

        Log::info('Card added to collection', [
            'user_id' => $user->id,
            'card_id' => $cardId,
            'quantity' => $userCard->quantity
        ]);

        // Update ownership status in user's decks
        $this->updateDeckOwnership($user, $cardId);

        return $userCard;
    }

    /**
     * Update card in collection
     */
    public function updateCard(UserCard $userCard, array $data): UserCard
    {
        $userCard->update([
            'quantity' => $data['quantity'] ?? $userCard->quantity,
            'condition' => $data['condition'] ?? $userCard->condition,
            'purchase_price' => $data['purchase_price'] ?? $userCard->purchase_price,
            'purchase_date' => $data['purchase_date'] ?? $userCard->purchase_date,
            'notes' => $data['notes'] ?? $userCard->notes,
        ]);

        // Update deck ownership
        $this->updateDeckOwnership($userCard->user, $userCard->card_id);

        return $userCard;
    }

    /**
     * Remove card from collection
     */
    public function removeCard(UserCard $userCard): bool
    {
        $userId = $userCard->user_id;
        $cardId = $userCard->card_id;

        $deleted = $userCard->delete();

        Log::info('Card removed from collection', [
            'user_id' => $userId,
            'card_id' => $cardId
        ]);

        // Update deck ownership
        $this->updateDeckOwnership(User::find($userId), $cardId);

        return $deleted;
    }

    /**
     * Get collection statistics
     */
    public function getStats(User $user): array
    {
        $collection = $user->userCards()->with('card')->get();

        return [
            'total_cards' => $collection->sum('quantity'),
            'unique_cards' => $collection->count(),
            'total_value_usd' => $collection->sum(fn($uc) => $uc->getCurrentValue()),
            'foil_cards' => $collection->where('foil', true)->sum('quantity'),
            'by_rarity' => $collection->groupBy('card.rarity')->map->sum('quantity'),
            'by_color' => $this->getColorDistribution($collection),
            'most_valuable' => $collection->sortByDesc(fn($uc) => $uc->getCurrentValue())->take(10)->values(),
        ];
    }

    /**
     * Update deck ownership status when collection changes
     */
    private function updateDeckOwnership(User $user, int $cardId): void
    {
        $deckCards = DB::table('deck_cards')
            ->join('decks', 'decks.id', '=', 'deck_cards.deck_id')
            ->where('decks.user_id', $user->id)
            ->where('deck_cards.card_id', $cardId)
            ->select('deck_cards.id')
            ->get();

        foreach ($deckCards as $deckCard) {
            $dc = \App\Models\DeckCard::find($deckCard->id);
            if ($dc) {
                $dc->checkOwnership();
            }
        }
    }

    /**
     * Get color distribution
     */
    private function getColorDistribution(Collection $collection): array
    {
        $colors = ['W' => 0, 'U' => 0, 'B' => 0, 'R' => 0, 'G' => 0, 'C' => 0];

        foreach ($collection as $userCard) {
            $cardColors = $userCard->card->colors ?? [];

            if (empty($cardColors)) {
                $colors['C'] += $userCard->quantity; // Colorless
            } else {
                foreach ($cardColors as $color) {
                    if (isset($colors[$color])) {
                        $colors[$color] += $userCard->quantity;
                    }
                }
            }
        }

        return $colors;
    }

    /**
     * Format user card for API response
     */
    private function formatUserCard(UserCard $userCard): array
    {
        return [
            'id' => $userCard->id,
            'card' => [
                'id' => $userCard->card->id,
                'scryfall_id' => $userCard->card->scryfall_id,
                'name' => $userCard->card->name,
                'mana_cost' => $userCard->card->mana_cost,
                'type_line' => $userCard->card->type_line,
                'image_url' => $userCard->card->getImageUrl(),
                'price_usd' => $userCard->card->getPriceUsd(),
                'set_name' => $userCard->card->set_name,
                'rarity' => $userCard->card->rarity,
            ],
            'quantity' => $userCard->quantity,
            'condition' => $userCard->condition,
            'foil' => $userCard->foil,
            'language' => $userCard->language,
            'purchase_price' => $userCard->purchase_price,
            'purchase_date' => $userCard->purchase_date,
            'current_value' => $userCard->getCurrentValue(),
            'profit_loss' => $userCard->getProfitLoss(),
            'notes' => $userCard->notes,
        ];
    }
}
