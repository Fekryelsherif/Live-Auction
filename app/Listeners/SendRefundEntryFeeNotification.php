<?php

namespace App\Listeners;

use App\Events\RefundEntryFeeEvent;
use App\Models\AuctionParticipant;
use App\Models\Notification;


class SendRefundEntryFeeNotification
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
    public function handle(RefundEntryFeeEvent $event): void
    {
        // get the auction
        $auction = $event->auction;
        // get the winner
        $winner = AuctionParticipant::where('auction_id',$auction->id)->where('is_winner',true)->first();

        // notify all customers about refund entry fee except the winner
        $participants = AuctionParticipant::where('auction_id',$auction->id)
        ->where('user_id','!=',$winner->id)
        ->get();

        foreach($participants as $participant){
        Notification::create([
            'user_id'=>$participant->user_id,
            'type'=>'refund_entry_fee',
            'message'=>'تم استرجاع رسوم المزاد',
            'data'=>json_encode([
                'auction_id'=>$event->auction->id
            ])
        ]);
  }
    }
}
