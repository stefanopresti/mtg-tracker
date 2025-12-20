<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Card extends Model
{
    protected $fillable = [
        'scryfall_id',
        'oracle_id',
        'name',
        'mana_cost',
        'cmc',
        'type_line',
        'oracle_text',
        'colors',
        'color_identity',
        'keywords',
        'power',
        'toughness',
        'loyalty',
        'set_code',
        'set_name',
        'collector_number',
        'rarity',
        'image_uris',
        'prices',
        'legalities',
        'edhrec_rank',
        'released_at',
        'metadata',
    ];

    protected $casts = [
        'colors' => 'array',
        'color_identity' => 'array',
        'keywords' => 'array',
        'image_uris' => 'array',
        'prices' => 'array',
        'legalities' => 'array',
        'metadata' => 'array',
        'cmc' => 'decimal:2',
        'edhrec_rank' => 'integer',
        'released_at' => 'date',
    ];

    /**
     * Users who own this card
     */
    public function userCards(): HasMany
    {
        return $this->hasMany(UserCard::class);
    }

    /**
     * Decks that include this card
     */
    public function deckCards(): HasMany
    {
        return $this->hasMany(DeckCard::class);
    }

    /**
     * Wishlists that include this card
     */
    public function wishlistItems(): HasMany
    {
        return $this->hasMany(WishlistItem::class);
    }

    /**
     * Get card image URL by size
     */
    public function getImageUrl(string $size = 'normal'): ?string
    {
        return $this->image_uris[$size] ?? $this->image_uris['normal'] ?? null;
    }

    /**
     * Get card price in USD
     */
    public function getPriceUsd(): ?float
    {
        return isset($this->prices['usd']) ? (float) $this->prices['usd'] : null;
    }

    /**
     * Get card price in EUR
     */
    public function getPriceEur(): ?float
    {
        return isset($this->prices['eur']) ? (float) $this->prices['eur'] : null;
    }

    /**
     * Check if card is legal in format
     */
    public function isLegalIn(string $format): bool
    {
        return ($this->legalities[$format] ?? 'not_legal') === 'legal';
    }

    /**
     * Check if card is orphaned (not used anywhere)
     */
    public function isOrphaned(): bool
    {
        return $this->userCards()->count() === 0
            && $this->deckCards()->count() === 0
            && $this->wishlistItems()->count() === 0;
    }

    /**
     * Scope: Search cards by name
     */
    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where('name', 'ILIKE', "%{$search}%")
            ->orWhereRaw(
                "to_tsvector('english', name) @@ plainto_tsquery('english', ?)",
                [$search]
            );
    }

    /**
     * Scope: Filter by colors
     */
    public function scopeWithColors(Builder $query, array $colors): Builder
    {
        foreach ($colors as $color) {
            $query->whereJsonContains('colors', $color);
        }
        return $query;
    }

    /**
     * Scope: Filter by format legality
     */
    public function scopeLegalIn(Builder $query, string $format): Builder
    {
        return $query->whereRaw("legalities->>'$format' = 'legal'");
    }

    /**
     * Scope: Orphaned cards for cleanup
     */
    public function scopeOrphaned(Builder $query): Builder
    {
        return $query->whereDoesntHave('userCards')
            ->whereDoesntHave('deckCards')
            ->whereDoesntHave('wishlistItems')
            ->where('created_at', '<', now()->subMonths(3));
    }
}
