<?php

namespace App\Listeners;

use App\Events\AuctionExtendedEvent;

use App\Models\AuctionParticipant;
use App\Models\Notification;


class SendAuctionExtendedNotification
{
 public function handle(AuctionExtendedEvent $event): void
 {
 $auction = $event->auction;

    $users = AuctionParticipant::where('auction_id', $auction->id)->pluck('user_id');
    foreach($users as $userId){

        Notification::create([
            'user_id'=>$userId,
            'type'=>'extended',
            'message'=>'تم تمديد المزاد',
            'data'=>json_encode([
            'auction_id'=>$auction->id
            ])
        ]);

  }

 }
}
