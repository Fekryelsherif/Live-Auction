<?php

namespace App\Services;

use App\Contracts\Services\AnalyticsServiceInterface;
use App\Models\Auction;
use App\Models\AuctionParticipant;
use App\Models\Bid;
use App\Models\User;

class AnalyticsService implements AnalyticsServiceInterface
{

 public function dashboard()
 {

    return [

    'total_auctions'=>Auction::count(),

    'active_auctions'=>Auction::where('status','active')->count(),

    'closed_auctions'=>Auction::where('status','closed')->count(),

    'reposted_auctions'=>Auction::where('status','reposted')->count(),

    'total_users'=>User::where('role','customer')->count(),

    'total_participants'=>AuctionParticipant::count(),

    'total_bids'=>Bid::count(),

    //'revenue'=>AuctionParticipant::sum('paid_entry_fee'),

    'refund revenue' => AuctionParticipant::whereHas('auction', function ($q) {
        $q->where('status', 'closed');
    })->sum('paid_entry_fee'),

    // 'paid_revenue'=>Auction::where('payment_status','paid')
    //     ->sum('current_price'),

    ];

 }

}