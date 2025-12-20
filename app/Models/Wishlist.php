<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wishlist extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'description',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(WishlistItem::class);
    }

    /**
     * Get total wishlist value
     */
    public function getTotalValue(): float
    {
        return $this->items()
            ->with('card')
            ->get()
            ->sum(function ($item) {
                $price = $item->card->getPriceUsd() ?? 0;
                return $price * $item->quantity;
            });
    }
}
