<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AuctionDeleted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
        public $user;
        public $auction;
    public function __construct($user,$auction)
     {
        $this->user=$user;
        $this->auction=$auction;
     }



   public function broadcastOn()
 {
     return new Channel ('auction.'.$this->auction->id);
 }

}
