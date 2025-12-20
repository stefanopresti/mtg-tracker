<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiConversation extends Model
{
    protected $fillable = [
        'user_id',
        'deck_id',
        'conversation_type',
        'messages',
    ];

    protected $casts = [
        'messages' => 'array',
    ];

    public const TYPES = [
        'deck_analysis',
        'card_suggestion',
        'strategy_help',
        'budget_optimization',
        'meta_advice',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function deck(): BelongsTo
    {
        return $this->belongsTo(Deck::class);
    }

    /**
     * Add message to conversation
     */
    public function addMessage(string $role, string $content): void
    {
        $messages = $this->messages ?? [];
        $messages[] = [
            'role' => $role,
            'content' => $content,
            'timestamp' => now()->toIso8601String(),
        ];

        $this->update(['messages' => $messages]);
    }
}
