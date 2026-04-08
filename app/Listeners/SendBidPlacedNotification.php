<?php

namespace App\Listeners;

use App\Events\BidPlacedEvent;
use App\Models\AuctionParticipant;
use App\Models\Notification;



class SendBidPlacedNotification
{
 public function handle(BidPlacedEvent $event): void
 {

  $auction = $event->auction;

$users = AuctionParticipant::where('auction_id', $auction->id)->pluck('user_id');
  foreach($users as $userId){
        Notification::create([
            'user_id'=>$userId,
            'type'=>'bid',
            'message'=>'تم تحدث المزايدة',
            'data'=>json_encode([
                'auction_id'=>$event->auction->id
            ])
        ]);
  }
 }
}