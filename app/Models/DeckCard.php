<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeckCard extends Model
{
    protected $fillable = [
        'deck_id',
        'card_id',
        'quantity',
        'category',
        'owned',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'owned' => 'boolean',
    ];

    /**
     * Card categories in a deck
     */
    public const CATEGORIES = [
        'mainboard',
        'sideboard',
        'commander',
        'maybeboard',
    ];

    /**
     * The deck this card belongs to
     */
    public function deck(): BelongsTo
    {
        return $this->belongsTo(Deck::class);
    }

    /**
     * The card details
     */
    public function card(): BelongsTo
    {
        return $this->belongsTo(Card::class);
    }

    /**
     * Check if user owns this card in their collection
     */
    public function checkOwnership(): bool
    {
        $userCard = UserCard::where('user_id', $this->deck->user_id)
            ->where('card_id', $this->card_id)
            ->first();

        if ($userCard && $userCard->quantity >= $this->quantity) {
            $this->update(['owned' => true]);
            return true;
        }

        $this->update(['owned' => false]);
        return false;
    }
}
