<?php

namespace App\Repositories;

use App\Contracts\Repositories\WatchlistRepositoryInterface;
use App\Models\Watchlist;

class WatchlistRepository implements WatchlistRepositoryInterface
{

 public function add($userId,$auctionId)
 {
    return Watchlist::firstOrCreate([
        'user_id'=>$userId,
        'auction_id'=>$auctionId
    ]);
 }

 public function remove($userId,$auctionId)
 {
  return Watchlist::where([
    'user_id'=>$userId,
    'auction_id'=>$auctionId
    ])->delete();
 }

 public function getUserWatchlist($userId)
 {
  return Watchlist::where('user_id',$userId)
   ->with('auction')
   ->paginate(6);
 }

}
