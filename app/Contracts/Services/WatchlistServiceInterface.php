<?php

namespace App\Contracts\Services;


interface WatchlistServiceInterface
{
 public function add($userId,$auctionId);
 public function remove($userId,$auctionId);
 public function list($userId);
}
