<?php


namespace App\Services;

use App\Contracts\Services\UserStatsServiceInterface;
use App\Models\Auction;
use App\Models\AuctionParticipant;
use App\Models\Bid;

class UserStatsService implements UserStatsServiceInterface
{

 public function stats($userId)
 {

    return [

        'total_bids'=>Bid::where('user_id',$userId)->count(),

        'total_wins'=>Auction::where('winner_id',$userId)->count(),

        'total_spent'=>Auction::where('winner_id',$userId)
             ->where('payment_status','paid')
             ->sum('current_price'),
             'joined_auctions_count'=>AuctionParticipant::where('user_id',$userId)->count(),
        'participated_auctions' => AuctionParticipant::where('user_id',$userId)
             ->with('auction')
             ->get()
             ->pluck('auction'),
        // 'joined_auctions'=>AuctionParticipant::where('user_id',$userId)->with('auction')->count()

    ];

 }

}
