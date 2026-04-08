<?php

namespace App\Listeners;

use App\Events\AuctionJoined;
use App\Models\AuctionParticipant;
use App\Models\Notification;


class SendAuctionJoinedNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(AuctionJoined $event): void
    {
      $auction = $event->auction;

      $users = AuctionParticipant::where('auction_id', $auction->id)->pluck('user_id');
      foreach($users as $userId){

        Notification::create([
            'user_id'=>$userId,
            'type'=>'bid',
            'message'=>'تم الانضمام للمزاد',
            'data'=>json_encode([
                'auction_id'=>$event->auction->id
            ])
        ]);
  }

    }
}
