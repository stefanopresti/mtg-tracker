<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WishlistItem extends Model
{
    protected $fillable = [
        'wishlist_id',
        'card_id',
        'deck_id',
        'quantity',
        'priority',
        'max_price',
        'foil_preference',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'max_price' => 'decimal:2',
    ];

    public const PRIORITIES = ['low', 'medium', 'high', 'urgent'];
    public const FOIL_PREFERENCES = ['any', 'foil_only', 'non_foil_only'];

    public function wishlist(): BelongsTo
    {
        return $this->belongsTo(Wishlist::class);
    }

    public function card(): BelongsTo
    {
        return $this->belongsTo(Card::class);
    }

    public function deck(): BelongsTo
    {
        return $this->belongsTo(Deck::class);
    }

    /**
     * Check if card is within budget
     */
    public function isWithinBudget(): bool
    {
        if (!$this->max_price) {
            return true;
        }

        $currentPrice = $this->card->getPriceUsd() ?? 0;
        return $currentPrice <= $this->max_price;
    }
}
