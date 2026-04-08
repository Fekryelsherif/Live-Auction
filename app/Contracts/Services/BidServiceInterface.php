<?php

namespace App\Contracts\Services;

interface BidServiceInterface
{
    public function placeBid($userId,$auctionId,$amount);
    public function getBids($auctionId);

    public function getUserBids($userId, $auctionId);

    public function getUserParticipatedAuctions($userId);
}
