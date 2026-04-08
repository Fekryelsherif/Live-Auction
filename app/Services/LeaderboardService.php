<?php

namespace App\Services;

use App\Contracts\Services\LeaderboardServiceInterface;
use App\Models\Auction;
use App\Models\Bid;

class LeaderboardService implements LeaderboardServiceInterface
{

   // عايز ازود انى اقدر اجيب user وبياناته مع كل دالة من دول
    public function topWinners()
    {
        return Auction::selectRaw('winner_id, COUNT(*) as wins_count')
        ->whereNotNull('winner_id')
        ->groupBy('winner_id')
        ->with('winner')
        ->orderByDesc('wins_count')
        ->limit(10)
        ->get();
    }

    public function topBidders()
    {
        return Bid::selectRaw('user_id, COUNT(DISTINCT auction_id) as auctions_participated')
        ->groupBy('user_id')
        ->with('user:id,fname,lname,email,address,phone,profile_image')
        ->orderByDesc('auctions_participated')
        ->limit(10)
        ->get();
    }

    public function topSpenders()
    {
        return Auction::selectRaw('winner_id, SUM(current_price) as total_spent')
        ->where('payment_status','paid')
        ->groupBy('winner_id')
        ->with('winner')
        ->orderByDesc('total_spent')
        ->limit(10)
        ->get();
    }

}
