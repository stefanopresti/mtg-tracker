<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Deck;

class DeckPolicy
{
    public function view(User $user, Deck $deck): bool
    {
        return $deck->is_public || $user->id === $deck->user_id;
    }

    public function update(User $user, Deck $deck): bool
    {
        return $user->id === $deck->user_id;
    }

    public function delete(User $user, Deck $deck): bool
    {
        return $user->id === $deck->user_id;
    }
}
