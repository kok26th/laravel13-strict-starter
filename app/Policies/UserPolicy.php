<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;

final readonly class UserPolicy
{
    /**
     * Determine whether the authenticated user can view any users.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the authenticated user can view the target user.
     */
    public function view(User $user, User $target): bool
    {
        return $user->isAdmin() || $user->is($target);
    }

    /**
     * Determine whether the authenticated user can update the target user.
     */
    public function update(User $user, User $target): bool
    {
        return $user->isAdmin() || $user->is($target);
    }

    /**
     * Determine whether the authenticated user can delete the target user.
     */
    public function delete(User $user, User $target): bool
    {
        if ($user->is($target)) {
            return true;
        }

        return $user->isAdmin() && ! $target->isAdmin();
    }
}
