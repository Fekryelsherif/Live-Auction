<?php

namespace App\Listeners;

use App\Events\HandleUnpaidAuctionEvent;
use App\Models\AuctionParticipant;
use App\Models\Notification;

class SendHandleUnpaidAuctioNotification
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
    public function handle(HandleUnpaidAuctionEvent $event)
    {
         $auction = $event->auction;

        $users = AuctionParticipant::where('auction_id', $auction->id)->pluck('user_id');
        foreach($users as $userId){

            Notification::create([
                'user_id'=>$userId,
                'type'=>'unpaid',
                'message'=>'تم فشل الدفع للمزاد',
                'data'=>json_encode([
                    'auction_id'=>$event->auction->id
                ])
            ]);

    }

    }
}
