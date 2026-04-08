<?php

namespace App\Contracts\Repositories;

interface WatchlistRepositoryInterface
{
 public function add($userId,$auctionId);
 public function remove($userId,$auctionId);
 public function getUserWatchlist($userId);
}