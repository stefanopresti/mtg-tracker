<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * User's card collection
     */
    public function userCards(): HasMany
    {
        return $this->hasMany(UserCard::class);
    }

    /**
     * User's decks
     */
    public function decks(): HasMany
    {
        return $this->hasMany(Deck::class);
    }

    /**
     * User's wishlists
     */
    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * AI conversations history
     */
    public function aiConversations(): HasMany
    {
        return $this->hasMany(AiConversation::class);
    }

    /**
     * Get all unique cards in collection through user_cards
     */
    public function cards(): HasManyThrough
    {
        return $this->hasManyThrough(
            Card::class,
            UserCard::class,
            'user_id',
            'id',
            'id',
            'card_id'
        );
    }

    /**
     * Get total collection value in USD
     */
    public function getCollectionValueUsd(): float
    {
        return $this->userCards()
            ->with('card')
            ->get()
            ->sum(function ($userCard) {
                $price = $userCard->card->getPriceUsd() ?? 0;
                return $price * $userCard->quantity;
            });
    }

    /**
     * Get collection statistics
     */
    public function getCollectionStats(): array
    {
        return [
            'total_cards' => $this->userCards()->sum('quantity'),
            'unique_cards' => $this->userCards()->count(),
            'total_value_usd' => $this->getCollectionValueUsd(),
            'total_decks' => $this->decks()->count(),
        ];
    }
}
