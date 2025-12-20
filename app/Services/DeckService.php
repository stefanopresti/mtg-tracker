<?php

namespace App\Services;

use App\Models\Deck;
use App\Models\DeckCard;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DeckService
{
    public function __construct(
        private ScryfallService $scryfallService
    ) {}

    /**
     * Get user's decks with statistics
     */
    public function getUserDecks(User $user): Collection
    {
        return $user->decks()
            ->withCount('deckCards')
            ->with(['tags'])
            ->latest()
            ->get()
            ->map(fn($deck) => $this->formatDeckSummary($deck));
    }

    /**
     * Get single deck with full details
     */
    public function getDeckDetails(Deck $deck): array
    {
        return [
            'id' => $deck->id,
            'name' => $deck->name,
            'format' => $deck->format,
            'description' => $deck->description,
            'color_identity' => $deck->color_identity,
            'is_public' => $deck->is_public,
            'cover_image_url' => $deck->cover_image_url,
            'mainboard' => $this->formatCardsByType($deck->mainboard()->with('card')->get()),
            'sideboard' => $this->formatCardList($deck->sideboard()->with('card')->get()),
            'commander' => $this->formatCardList($deck->commander()->with('card')->get()),
            'maybeboard' => $this->formatCardList($deck->deckCards()->where('category', 'maybeboard')->with('card')->get()),
            'stats' => $this->getDeckStats($deck),
            'tags' => $deck->tags->pluck('tag'),
            'ai_analysis' => $deck->ai_analysis,
            'ai_analyzed_at' => $deck->ai_analyzed_at,
        ];
    }

    /**
     * Create new deck
     */
    public function createDeck(User $user, array $data): Deck
    {
        $deck = DB::transaction(function () use ($user, $data) {
            $deck = $user->decks()->create([
                'name' => $data['name'],
                'format' => $data['format'] ?? null,
                'description' => $data['description'] ?? null,
                'is_public' => $data['is_public'] ?? false,
            ]);

            // Add tags if provided
            if (isset($data['tags']) && is_array($data['tags'])) {
                foreach ($data['tags'] as $tag) {
                    $deck->tags()->create(['tag' => $tag]);
                }
            }

            Log::info('Deck created', [
                'deck_id' => $deck->id,
                'user_id' => $user->id,
                'name' => $deck->name
            ]);

            return $deck;
        });

        return $deck;
    }

    /**
     * Update deck
     */
    public function updateDeck(Deck $deck, array $data): Deck
    {
        DB::transaction(function () use ($deck, $data) {
            $deck->update([
                'name' => $data['name'] ?? $deck->name,
                'format' => $data['format'] ?? $deck->format,
                'description' => $data['description'] ?? $deck->description,
                'is_public' => $data['is_public'] ?? $deck->is_public,
                'cover_image_url' => $data['cover_image_url'] ?? $deck->cover_image_url,
            ]);

            // Update tags
            if (isset($data['tags']) && is_array($data['tags'])) {
                $deck->tags()->delete();
                foreach ($data['tags'] as $tag) {
                    $deck->tags()->create(['tag' => $tag]);
                }
            }
        });

        return $deck->fresh();
    }

    /**
     * Delete deck
     */
    public function deleteDeck(Deck $deck): bool
    {
        Log::info('Deleting deck', [
            'deck_id' => $deck->id,
            'name' => $deck->name
        ]);

        return $deck->delete();
    }

    /**
     * Add card to deck
     */
    public function addCard(Deck $deck, int $cardId, array $data = []): DeckCard
    {
        $deckCard = $deck->deckCards()->create([
            'card_id' => $cardId,
            'quantity' => $data['quantity'] ?? 1,
            'category' => $data['category'] ?? 'mainboard',
            'notes' => $data['notes'] ?? null,
        ]);

        // Check if user owns this card
        $deckCard->checkOwnership();

        // Update deck color identity
        $deck->updateColorIdentity();

        Log::info('Card added to deck', [
            'deck_id' => $deck->id,
            'card_id' => $cardId,
            'quantity' => $deckCard->quantity
        ]);

        return $deckCard;
    }

    /**
     * Update card in deck
     */
    public function updateCard(DeckCard $deckCard, array $data): DeckCard
    {
        $deckCard->update([
            'quantity' => $data['quantity'] ?? $deckCard->quantity,
            'category' => $data['category'] ?? $deckCard->category,
            'notes' => $data['notes'] ?? $deckCard->notes,
        ]);

        // Recheck ownership
        $deckCard->checkOwnership();

        // Update deck color identity
        $deckCard->deck->updateColorIdentity();

        return $deckCard;
    }

    /**
     * Remove card from deck
     */
    public function removeCard(DeckCard $deckCard): bool
    {
        $deck = $deckCard->deck;
        $deleted = $deckCard->delete();

        // Update deck color identity
        $deck->updateColorIdentity();

        return $deleted;
    }

    /**
     * Import deck from text list
     */
    public function importDeckList(Deck $deck, string $deckList, string $category = 'mainboard'): Collection
    {
        $parsedCards = $this->scryfallService->parseDeckList($deckList);
        $imported = collect();

        DB::transaction(function () use ($deck, $parsedCards, $category, &$imported) {
            foreach ($parsedCards as $item) {
                $deckCard = $this->addCard($deck, $item['card']->id, [
                    'quantity' => $item['quantity'],
                    'category' => $category,
                ]);

                $imported->push($deckCard);
            }
        });

        Log::info('Deck list imported', [
            'deck_id' => $deck->id,
            'cards_imported' => $imported->count()
        ]);

        return $imported;
    }

    /**
     * Export deck to text format
     */
    public function exportDeckList(Deck $deck): string
    {
        $output = "// {$deck->name}\n";
        $output .= "// Format: {$deck->format}\n\n";

        // Commander
        $commander = $deck->commander()->with('card')->get();
        if ($commander->isNotEmpty()) {
            $output .= "// Commander\n";
            foreach ($commander as $deckCard) {
                $output .= "1 {$deckCard->card->name}\n";
            }
            $output .= "\n";
        }

        // Mainboard
        $mainboard = $deck->mainboard()->with('card')->get()->sortBy('card.name');
        if ($mainboard->isNotEmpty()) {
            $output .= "// Mainboard ({$mainboard->sum('quantity')} cards)\n";
            foreach ($mainboard as $deckCard) {
                $output .= "{$deckCard->quantity} {$deckCard->card->name}\n";
            }
            $output .= "\n";
        }

        // Sideboard
        $sideboard = $deck->sideboard()->with('card')->get()->sortBy('card.name');
        if ($sideboard->isNotEmpty()) {
            $output .= "// Sideboard ({$sideboard->sum('quantity')} cards)\n";
            foreach ($sideboard as $deckCard) {
                $output .= "{$deckCard->quantity} {$deckCard->card->name}\n";
            }
        }

        return $output;
    }

    /**
     * Suggest cards based on deck composition
     */
    public function getSuggestions(Deck $deck, int $limit = 10): Collection
    {
        // Get deck's color identity
        $colors = $deck->color_identity;

        // Get cards that match the deck's colors and format
        $suggestions = Card::query()
            ->when(!empty($colors), function ($query) use ($colors) {
                $query->where(function ($q) use ($colors) {
                    foreach ($colors as $color) {
                        $q->orWhereJsonContains('color_identity', $color);
                    }
                });
            })
            ->when($deck->format, function ($query) use ($deck) {
                $query->legalIn($deck->format);
            })
            ->whereNotIn('id', $deck->deckCards()->pluck('card_id'))
            ->orderBy('edhrec_rank', 'asc')
            ->limit($limit)
            ->get();

        return $suggestions;
    }

    /**
     * Calculate deck statistics
     */
    private function getDeckStats(Deck $deck): array
    {
        $deckCards = $deck->deckCards()->with('card')->get();

        // Mana curve
        $manaCurve = $deckCards->groupBy(function ($dc) {
            $cmc = $dc->card->cmc;
            return $cmc >= 7 ? '7+' : (string) $cmc;
        })->map->sum('quantity');

        // Card types
        $cardTypes = $deckCards->groupBy(function ($dc) {
            $type = $dc->card->type_line;
            if (str_contains($type, 'Creature')) return 'Creature';
            if (str_contains($type, 'Instant')) return 'Instant';
            if (str_contains($type, 'Sorcery')) return 'Sorcery';
            if (str_contains($type, 'Enchantment')) return 'Enchantment';
            if (str_contains($type, 'Artifact')) return 'Artifact';
            if (str_contains($type, 'Planeswalker')) return 'Planeswalker';
            if (str_contains($type, 'Land')) return 'Land';
            return 'Other';
        })->map->sum('quantity');

        return [
            'total_cards' => $deck->getTotalCards(),
            'unique_cards' => $deckCards->count(),
            'value_usd' => $deck->getValueUsd(),
            'completion' => $deck->getCompletionPercentage(),
            'missing_cards' => $deck->getMissingCards()->count(),
            'mana_curve' => $manaCurve,
            'card_types' => $cardTypes,
            'average_cmc' => round($deckCards->avg('card.cmc'), 2),
        ];
    }

    /**
     * Format deck summary
     */
    private function formatDeckSummary(Deck $deck): array
    {
        return [
            'id' => $deck->id,
            'name' => $deck->name,
            'format' => $deck->format,
            'color_identity' => $deck->color_identity,
            'card_count' => $deck->deck_cards_count ?? $deck->getTotalCards(),
            'value_usd' => $deck->getValueUsd(),
            'completion' => $deck->getCompletionPercentage(),
            'tags' => $deck->tags->pluck('tag'),
            'is_public' => $deck->is_public,
            'created_at' => $deck->created_at,
            'updated_at' => $deck->updated_at,
        ];
    }

    /**
     * Format card list
     */
    private function formatCardList(Collection $deckCards): array
    {
        return $deckCards->map(fn($dc) => [
            'id' => $dc->id,
            'card' => [
                'id' => $dc->card->id,
                'scryfall_id' => $dc->card->scryfall_id,
                'name' => $dc->card->name,
                'mana_cost' => $dc->card->mana_cost,
                'cmc' => $dc->card->cmc,
                'type_line' => $dc->card->type_line,
                'oracle_text' => $dc->card->oracle_text,
                'image_url' => $dc->card->getImageUrl(),
                'price_usd' => $dc->card->getPriceUsd(),
                'colors' => $dc->card->colors,
            ],
            'quantity' => $dc->quantity,
            'owned' => $dc->owned,
            'notes' => $dc->notes,
        ])->toArray();
    }

    /**
     * Format cards grouped by type
     */
    private function formatCardsByType(Collection $deckCards): array
    {
        return $deckCards->groupBy(function ($dc) {
            $type = $dc->card->type_line;
            if (str_contains($type, 'Creature')) return 'Creatures';
            if (str_contains($type, 'Instant')) return 'Instants';
            if (str_contains($type, 'Sorcery')) return 'Sorceries';
            if (str_contains($type, 'Enchantment')) return 'Enchantments';
            if (str_contains($type, 'Artifact')) return 'Artifacts';
            if (str_contains($type, 'Planeswalker')) return 'Planeswalkers';
            if (str_contains($type, 'Land')) return 'Lands';
            return 'Other';
        })->map(fn($cards) => $this->formatCardList($cards))->toArray();
    }
}
