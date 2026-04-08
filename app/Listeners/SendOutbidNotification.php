<?php

namespace App\Listeners;

use App\Events\OutbidEvent;
use App\Models\Notification;


class SendOutbidNotification
{
 public function handle(OutbidEvent $event)
 {
  Notification::create([
   'user_id'=>$event->userId,
   'type'=>'outbid',
   'message'=>'تم كسر مزايدك ',
   'data'=>json_encode([
      'auction_id'=>$event->auction->id
    ])
  ]);
 }
}
