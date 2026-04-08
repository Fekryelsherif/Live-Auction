<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AuctionJoined
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public $auction;
    public $user;
    public function __construct($auction,$user)
    {

        $this->auction = $auction;
        $this->user = $user;

    }

    public function broadcastOn()
    {
        return new Channel ('auction.'.$this->auction->id);
    }


}
