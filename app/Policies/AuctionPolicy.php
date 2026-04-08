<?php

namespace App\Policies;

use App\Models\Auction;
use App\Models\User;

class AuctionPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

   public function create(User $user)
    {
        return $user->role === 'admin';
    }

    public function update(User $user,Auction $auction)
    {
        return $user->role === 'admin';
    }

    public function delete(User $user,Auction $auction)
    {
       return $user->role === 'admin';
    }

    public function pay(User $user,Auction $auction)
    {
       return  $auction->winner_id
        && $auction->winner_id === $user->id;
    }

    // عايز اعمل سياسة ان اجيب اجيب حاجة اللى يعملها الادمن و المشاركين فى المزاد اللى هما عاملين joint فى المزاد ده بس
    public function view(User $user,Auction $auction)
    {
        if ($user->role === 'admin') {
            return true;

        } elseif ($user->role === 'customer') {
            return $auction->participants()->where('user_id', $user->id)->exists();
        }

    }
}
