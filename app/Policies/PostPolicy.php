<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    /**
     * Guests + users can view posts
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Post $post): bool
    {
        return true;
    }

    /**
     * Only admins can create posts
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Admin or post owner
     */
    public function update(User $user, Post $post): bool
    {
        return $user->role === 'admin'
            || $user->id === $post->user_id;
    }

    /**
     * Admin or post owner
     */
    public function delete(User $user, Post $post): bool
    {
        return $user->role === 'admin'
            || $user->id === $post->user_id;
    }
}
