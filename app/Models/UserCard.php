<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserCard extends Model
{
    protected $fillable = [
        'user_id',
        'card_id',
        'quantity',
        'condition',
        'foil',
        'language',
        'purchase_price',
        'purchase_date',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'foil' => 'boolean',
        'purchase_price' => 'decimal:2',
        'purchase_date' => 'date',
    ];

    /**
     * Available card conditions
     */
    public const CONDITIONS = [
        'near_mint',
        'lightly_played',
        'moderately_played',
        'heavily_played',
        'damaged',
    ];

    /**
     * The user who owns this card
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The card details
     */
    public function card(): BelongsTo
    {
        return $this->belongsTo(Card::class);
    }

    /**
     * Get current market value
     */
    public function getCurrentValue(): float
    {
        $price = $this->card->getPriceUsd() ?? 0;
        return $price * $this->quantity;
    }

    /**
     * Get profit/loss if purchased
     */
    public function getProfitLoss(): ?float
    {
        if (!$this->purchase_price) {
            return null;
        }

        $currentValue = $this->getCurrentValue();
        $purchaseValue = $this->purchase_price * $this->quantity;

        return $currentValue - $purchaseValue;
    }
}
