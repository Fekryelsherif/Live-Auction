<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function adminDashboard(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function customerDashboard(User $user): bool
    {
        return $user->role === 'customer';
    }

    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function view(User $user, User $model): bool
    {
        return $user->role === 'admin';
    }

    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    public function update(User $user, User $model): bool
    {
        return $user->role === 'admin';
    }

    public function delete(User $user, User $model): bool
    {
        return $user->role === 'admin';
    }
}
