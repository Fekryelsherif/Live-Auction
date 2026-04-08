<?php

namespace App\Listeners;

use App\Events\AuctionClosedEvent;
use App\Models\Notification;

class SendWinnerNotification
{
 public function handle(AuctionClosedEvent $event)
 {

    if(!$event->auction->winner_id){
    return;
    }

    Notification::create([
    'user_id'=>$event->auction->winner_id,
    'type'=>'winner',
    'message'=>'لقد فزت المزاد, الرجاء الدفع قبل الموعد المحدد للمزاد ونهايته بعد 7 ايام حتى لا يتم خصم رسوم المزاد',
    ]);

 }
}
