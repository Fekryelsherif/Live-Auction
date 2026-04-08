<?php

namespace App\Contracts\Repositories;

interface BidRepositoryInterface
{
 public function createOrUpdate($userId,$auctionId,$amount);

 public function highestBid($auctionId);

 public function getAuctionBids($auctionId);

 public function getUserBids($userId,$auctionId);

 public function getUserParticipatedAuctions($userId);
}
