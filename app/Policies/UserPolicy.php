<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function adminDashboard(User $user)
    {
       if ($user->role === 'admin')

        return  true;
    }

    public function customerDashboard(User $user)
    {
       if ($user->role === 'customer')

          return  true;
    }
}