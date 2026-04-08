<?php

namespace App\Listeners;

use App\Events\AuctionDeleted;
use App\Models\AuctionParticipant;
use App\Models\Notification;


class SendAuctionDeletedNotification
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
    public function handle(AuctionDeleted $event): void
    {
        $auction = $event->auction;

        $users = AuctionParticipant::where('auction_id', $auction->id)->pluck('user_id');
        foreach($users as $userId){

            Notification::create([
                'user_id'=>$userId,
                'type'=>'auction_deleted',
                'message'=>'تم حذف المزاد',
                'data'=>json_encode([
                    'auction_id'=>$event->auction->id
                ])
            ]);
       }
    }
}
