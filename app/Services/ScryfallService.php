<?php

namespace App\Services;

use App\Models\Card;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;

class ScryfallService
{
    private const BASE_URL = 'https://api.scryfall.com';
    private const CACHE_TTL = 86400; // 24 hours
    private const RATE_LIMIT_DELAY = 100000; // 100ms (Scryfall allows 10 req/sec)

    /**
     * Search cards by name or query
     * Checks local DB first, then queries Scryfall if needed
     */
    public function searchCards(string $query, int $limit = 20): Collection
    {
        // First, try local database (full-text search)
        $localResults = Card::search($query)
            ->limit($limit)
            ->get();

        // If we have enough local results, return them
        if ($localResults->count() >= $limit) {
            Log::info("Card search: found {$localResults->count()} results locally", [
                'query' => $query
            ]);

            return $localResults;
        }

        // Not enough local results, query Scryfall
        Log::info('Card search: querying Scryfall API', [
            'query' => $query,
            'local_results' => $localResults->count()
        ]);

        return $this->fetchFromScryfall($query, $limit);
    }

    /**
     * Get specific card by Scryfall ID
     * Returns from cache if available, otherwise fetches from API
     */
    public function getCardById(string $scryfallId): ?Card
    {
        // Check local cache first
        $card = Card::where('scryfall_id', $scryfallId)->first();

        if ($card) {
            Log::info('Card found in local cache', ['scryfall_id' => $scryfallId]);
            return $card;
        }

        // Fetch from Scryfall and cache
        Log::info('Card not in cache, fetching from Scryfall', ['scryfall_id' => $scryfallId]);

        return $this->fetchAndCacheCard($scryfallId);
    }

    /**
     * Get all printings of a card by oracle_id
     */
    public function getCardPrintings(string $oracleId): Collection
    {
        $cacheKey = "card_printings:{$oracleId}";

        return Cache::remember($cacheKey, self::CACHE_TTL, function () use ($oracleId) {
            $response = Http::get(self::BASE_URL . '/cards/search', [
                'q' => "oracleid:{$oracleId}",
                'order' => 'released',
                'dir' => 'desc',
                'unique' => 'prints',
            ]);

            if (!$response->successful()) {
                Log::warning('Failed to fetch card printings from Scryfall', [
                    'oracle_id' => $oracleId,
                    'status' => $response->status()
                ]);
                return collect();
            }

            $cards = collect();
            foreach ($response->json()['data'] ?? [] as $cardData) {
                $cards->push($this->cacheCard($cardData));
            }

            return $cards;
        });
    }

    /**
     * Search cards with advanced filters
     */
    public function advancedSearch(array $filters): Collection
    {
        $queryParts = [];

        // Build Scryfall query syntax
        if (isset($filters['name'])) {
            $queryParts[] = $filters['name'];
        }

        if (isset($filters['colors']) && !empty($filters['colors'])) {
            $colorString = implode('', $filters['colors']);
            $queryParts[] = "color={$colorString}";
        }

        if (isset($filters['type'])) {
            $queryParts[] = "type:{$filters['type']}";
        }

        if (isset($filters['format'])) {
            $queryParts[] = "format:{$filters['format']}";
        }

        if (isset($filters['rarity'])) {
            $queryParts[] = "rarity:{$filters['rarity']}";
        }

        $query = implode(' ', $queryParts);

        return $this->fetchFromScryfall($query, $filters['limit'] ?? 20);
    }

    /**
     * Get random card (useful for discovery features)
     */
    public function getRandomCard(): ?Card
    {
        $response = Http::get(self::BASE_URL . '/cards/random');

        if (!$response->successful()) {
            return null;
        }

        return $this->cacheCard($response->json());
    }

    /**
     * Fetch cards from Scryfall API and cache them
     */
    private function fetchFromScryfall(string $query, int $limit = 20): Collection
    {
        $response = Http::get(self::BASE_URL . '/cards/search', [
            'q' => $query,
            'unique' => 'cards', // Only unique cards, not all printings
            'order' => 'edhrec', // Order by popularity
        ]);

        if (!$response->successful()) {
            Log::warning('Scryfall API request failed', [
                'query' => $query,
                'status' => $response->status(),
                'error' => $response->json()['details'] ?? 'Unknown error'
            ]);

            return collect();
        }

        $data = $response->json();
        $cards = collect();

        foreach (array_slice($data['data'] ?? [], 0, $limit) as $cardData) {
            $cards->push($this->cacheCard($cardData));

            // Respect Scryfall rate limit
            usleep(self::RATE_LIMIT_DELAY);
        }

        Log::info('Fetched and cached cards from Scryfall', [
            'query' => $query,
            'count' => $cards->count()
        ]);

        return $cards;
    }

    /**
     * Fetch single card from Scryfall and cache it
     */
    private function fetchAndCacheCard(string $scryfallId): ?Card
    {
        $response = Http::get(self::BASE_URL . "/cards/{$scryfallId}");

        if (!$response->successful()) {
            Log::warning('Failed to fetch card from Scryfall', [
                'scryfall_id' => $scryfallId,
                'status' => $response->status()
            ]);

            return null;
        }

        return $this->cacheCard($response->json());
    }

    /**
     * Cache card data in local database
     * Uses updateOrCreate to handle both new cards and updates
     */
    private function cacheCard(array $cardData): Card
    {
        // Handle double-faced cards and split cards
        $imageUris = $cardData['image_uris'] ?? null;

        if (!$imageUris && isset($cardData['card_faces'][0]['image_uris'])) {
            $imageUris = $cardData['card_faces'][0]['image_uris'];
        }

        $card = Card::updateOrCreate(
            ['scryfall_id' => $cardData['id']],
            [
                'oracle_id' => $cardData['oracle_id'] ?? null,
                'name' => $cardData['name'],
                'mana_cost' => $cardData['mana_cost'] ?? null,
                'cmc' => $cardData['cmc'] ?? 0,
                'type_line' => $cardData['type_line'] ?? null,
                'oracle_text' => $cardData['oracle_text'] ?? null,
                'colors' => $cardData['colors'] ?? [],
                'color_identity' => $cardData['color_identity'] ?? [],
                'keywords' => $cardData['keywords'] ?? [],
                'power' => $cardData['power'] ?? null,
                'toughness' => $cardData['toughness'] ?? null,
                'loyalty' => $cardData['loyalty'] ?? null,
                'set_code' => $cardData['set'] ?? null,
                'set_name' => $cardData['set_name'] ?? null,
                'collector_number' => $cardData['collector_number'] ?? null,
                'rarity' => $cardData['rarity'] ?? null,
                'image_uris' => $imageUris,
                'prices' => $cardData['prices'] ?? [],
                'legalities' => $cardData['legalities'] ?? [],
                'edhrec_rank' => $cardData['edhrec_rank'] ?? null,
                'released_at' => $cardData['released_at'] ?? null,
                'metadata' => $cardData, // Store full response for future use
            ]
        );

        Log::debug('Card cached in database', [
            'id' => $card->id,
            'name' => $card->name,
            'scryfall_id' => $card->scryfall_id
        ]);

        return $card;
    }

    /**
     * Update prices for cards in user collections
     * Useful for background jobs
     */
    public function updatePrices(Collection $cards): int
    {
        $updated = 0;

        foreach ($cards as $card) {
            try {
                $response = Http::get(self::BASE_URL . "/cards/{$card->scryfall_id}");

                if ($response->successful()) {
                    $card->update([
                        'prices' => $response->json()['prices'] ?? []
                    ]);
                    $updated++;
                }

                // Respect rate limit
                usleep(self::RATE_LIMIT_DELAY);
            } catch (\Exception $e) {
                Log::error('Failed to update card price', [
                    'card_id' => $card->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        Log::info('Updated card prices', ['count' => $updated]);

        return $updated;
    }

    /**
     * Parse deck list from text (e.g., from TappedOut, MTGGoldfish)
     * Format: "4 Lightning Bolt\n2 Sol Ring\n..."
     */
    public function parseDeckList(string $deckList): Collection
    {
        $cards = collect();
        $lines = explode("\n", trim($deckList));

        foreach ($lines as $line) {
            $line = trim($line);

            // Skip empty lines and comments
            if (empty($line) || str_starts_with($line, '//') || str_starts_with($line, '#')) {
                continue;
            }

            // Parse "4 Lightning Bolt" format
            if (preg_match('/^(\d+)x?\s+(.+)$/i', $line, $matches)) {
                $quantity = (int) $matches[1];
                $cardName = trim($matches[2]);

                // Remove set codes like (MH3)
                $cardName = preg_replace('/\([A-Z0-9]+\)/', '', $cardName);
                $cardName = trim($cardName);

                // Search for card
                $searchResults = $this->searchCards($cardName, 1);

                if ($searchResults->isNotEmpty()) {
                    $cards->push([
                        'card' => $searchResults->first(),
                        'quantity' => $quantity,
                        'original_line' => $line,
                    ]);
                } else {
                    Log::warning('Card not found when parsing deck list', [
                        'card_name' => $cardName,
                        'line' => $line
                    ]);
                }
            }
        }

        return $cards;
    }
}
