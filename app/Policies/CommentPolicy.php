<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    /**
     * Only authenticated users can comment
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Owner OR admin
     */
    public function update(User $user, Comment $comment): bool
    {
        return $user->role === 'admin'
            || $user->id === $comment->user_id;
    }

    /**
     * Owner OR admin
     */
    public function delete(User $user, Comment $comment): bool
    {
        return $user->role === 'admin'
            || $user->id === $comment->user_id;
    }
}
