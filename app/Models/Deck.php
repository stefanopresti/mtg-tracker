<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Deck extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'format',
        'description',
        'color_identity',
        'is_public',
        'cover_image_url',
        'ai_analysis',
        'ai_analyzed_at',
    ];

    protected $casts = [
        'color_identity' => 'array',
        'is_public' => 'boolean',
        'ai_analysis' => 'array',
        'ai_analyzed_at' => 'datetime',
    ];

    /**
     * Supported MTG formats
     */
    public const FORMATS = [
        'standard',
        'modern',
        'commander',
        'legacy',
        'vintage',
        'pauper',
        'pioneer',
        'historic',
        'alchemy',
        'brawl',
    ];

    /**
     * The user who owns this deck
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Cards in this deck
     */
    public function deckCards(): HasMany
    {
        return $this->hasMany(DeckCard::class);
    }

    /**
     * Get all unique cards through deck_cards
     */
    public function cards(): HasManyThrough
    {
        return $this->hasManyThrough(Card::class, DeckCard::class, 'deck_id', 'id', 'id', 'card_id');
    }

    /**
     * Tags for this deck
     */
    public function tags(): HasMany
    {
        return $this->hasMany(DeckTag::class);
    }

    /**
     * Wishlist items linked to this deck
     */
    public function wishlistItems(): HasMany
    {
        return $this->hasMany(WishlistItem::class);
    }

    /**
     * AI conversations about this deck
     */
    public function aiConversations(): HasMany
    {
        return $this->hasMany(AiConversation::class);
    }

    /**
     * Get mainboard cards
     */
    public function mainboard(): HasMany
    {
        return $this->deckCards()->where('category', 'mainboard');
    }

    /**
     * Get sideboard cards
     */
    public function sideboard(): HasMany
    {
        return $this->deckCards()->where('category', 'sideboard');
    }

    /**
     * Get commander (for Commander format)
     */
    public function commander(): HasMany
    {
        return $this->deckCards()->where('category', 'commander');
    }

    /**
     * Get total card count
     */
    public function getTotalCards(): int
    {
        return $this->deckCards()->sum('quantity');
    }

    /**
     * Get deck value in USD
     */
    public function getValueUsd(): float
    {
        return $this->deckCards()
            ->with('card')
            ->get()
            ->sum(function ($deckCard) {
                $price = $deckCard->card->getPriceUsd() ?? 0;
                return $price * $deckCard->quantity;
            });
    }

    /**
     * Get missing cards (not owned)
     */
    public function getMissingCards()
    {
        return $this->deckCards()
            ->where('owned', false)
            ->with('card')
            ->get();
    }

    /**
     * Calculate deck completion percentage
     */
    public function getCompletionPercentage(): float
    {
        $totalCards = $this->deckCards()->sum('quantity');

        if ($totalCards === 0) {
            return 0;
        }

        $ownedCards = $this->deckCards()
            ->where('owned', true)
            ->sum('quantity');

        return ($ownedCards / $totalCards) * 100;
    }

    /**
     * Auto-calculate color identity from cards
     */
    public function updateColorIdentity(): void
    {
        $colors = $this->deckCards()
            ->with('card')
            ->get()
            ->pluck('card.color_identity')
            ->flatten()
            ->unique()
            ->values()
            ->toArray();

        $this->update(['color_identity' => $colors]);
    }
}
