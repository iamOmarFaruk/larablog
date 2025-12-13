<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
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
     * Any authenticated user can view categories list
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Any authenticated user can view a category
     */
    public function view(User $user, Category $category): bool
    {
        return true;
    }

    /**
     * Any authenticated user can create categories
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Users can only update their own categories
     */
    public function update(User $user, Category $category): bool
    {
        return $user->id === $category->user_id;
    }

    /**
     * Users can only delete their own categories
     */
    public function delete(User $user, Category $category): bool
    {
        return $user->id === $category->user_id;
    }
}
