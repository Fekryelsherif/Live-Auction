<?php

namespace App\Events;


use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;


class AuctionExtendedEvent implements ShouldBroadcast
{

 public $auction;

 public function __construct($auction)
 {
    $this->auction=$auction;
 }

 public function broadcastOn()
 {
    return new Channel ('auction.'.$this->auction->id);
 }

}
