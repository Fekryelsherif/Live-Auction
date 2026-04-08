<?php

namespace App\Repositories;

use App\Contracts\Repositories\BidRepositoryInterface;
use App\Models\Auction;
use App\Models\Bid;

class BidRepository implements BidRepositoryInterface
{

   public function createOrUpdate($userId,$auctionId,$amount)
    {
        return Bid::updateOrCreate(
            [
              'user_id'=>$userId,
               'auction_id'=>$auctionId
            ],
            [
               'amount'=>$amount
            ]
        );
    }

    public function highestBid($auctionId)
    {
        return Bid::where('auction_id',$auctionId)
        ->orderByDesc('amount')
        ->first();
    }

    public function getAuctionBids($auctionId)
    {
        return Bid::with('user')
        ->where('auction_id', $auctionId)
        ->latest()
        ->get();
    }

    public function getUserBids($userId, $auctionId)
    {
        return Bid::where('auction_id', $auctionId)
        ->latest()
        ->get();
    }


    // عايز اعمل دالة تجيبلى المزادات اللى انا مشارك فيها علشان اقدر اتابعها

    public function getUserParticipatedAuctions($userId)
{
    $auctionIds = Bid::where('user_id', $userId)
        ->pluck('auction_id')
        ->unique();

    return Auction::whereIn('id', $auctionIds)->get();
}







}
