<?php

namespace App\Policies;

use App\Models\Like;
use App\Models\User;

class LikePolicy
{
    /**
     * Only authenticated users can like
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * User can unlike ONLY their own like
     */
    public function delete(User $user, Like $like): bool
    {
        
        return $user->role === 'admin'
            || $user->id === $like->user_id;
    }
}
