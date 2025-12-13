<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    /**
     * Admins can do anything
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        return null;
    }

    /**
     * Any authenticated user can view posts list
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Any authenticated user can view a post
     */
    public function view(User $user, Post $post): bool
    {
        return true;
    }

    /**
     * Any authenticated user can create posts
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Users can only update their own posts
     */
    public function update(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;
    }

    /**
     * Users can only delete their own posts
     */
    public function delete(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;
    }
}
