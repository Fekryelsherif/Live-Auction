<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;



class BidPlacedEvent implements ShouldBroadcast
{
 public $auction;
 public $bid;
 public $bidder;

 public function __construct($auction,$bid,$bidder)
 {
    $this->auction=$auction;
    $this->bid=$bid;
    $this->bidder=$bidder;
 }

 public function broadcastOn()
 {
     return new Channel ('auction.'.$this->auction->id);
 }
}
