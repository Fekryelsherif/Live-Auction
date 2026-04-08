<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;



class OutbidEvent
{
 public $userId;
 public $auction;

 public function __construct($userId,$auction)
 {
  $this->userId=$userId;
  $this->auction=$auction;
 }

 public function broadcastOn()
 {
    return new Channel ('auction.'.$this->auction->id);
 }
}
