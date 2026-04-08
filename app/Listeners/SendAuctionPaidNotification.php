<?php

namespace App\Listeners;

use App\Events\AuctionPaidEvent;
use App\Models\Auction;
use App\Models\AuctionParticipant;
use App\Models\Notification;


class SendAuctionPaidNotification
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
    public function handle(AuctionPaidEvent $event): void
    {
       $auction = $event->auction;
       $users = AuctionParticipant::where('auction_id',$auction->id)->where('is_winner',1)->pluck('user_id');

       foreach($users as $userId){

        Notification::create([
            'user_id'=>$userId,
            'type'=>'paid',
            'message'=>'تم الدفع للمزاد بنجاح',
            'data'=>json_encode([
                'auction_id'=>$event->auction->id
            ])
        ]);
  }
    }
}