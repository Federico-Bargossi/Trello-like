<?php

namespace App\Policies;

use App\Models\Board;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BoardPolicy
{
    public function view(User $user, Board $board): bool
    {
        return $board->owner_id === $user->id
            || $board->members()->where('users.id', $user->id)->exists();
    }

    public function update(User $user, Board $board): bool
    {
        return $board->owner_id === $user->id;
    }

    public function delete(User $user, Board $board): bool
    {
        return $board->owner_id === $user->id;
    }
}

