<?php

namespace App\Console\Commands;

use App\Contracts\Services\PaymentServiceInterface;
use App\Events\AuctionClosedEvent;
use App\Events\RefundEntryFeeEvent;
use App\Models\Auction;
use App\Models\AuctionParticipant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CloseAuctions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auctions:close';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function __construct(private PaymentServiceInterface $paymentService)
    {
        parent::__construct();
    }

    public function handle()
    {

    $auctions = Auction::where('status','active')
    ->where('end_time','<=',now())
    ->get();

    foreach($auctions as $auction){

    DB::transaction(function() use ($auction){

        $auction->lockForUpdate();

        // تحديد الفائز
        $winnerId = $auction->highest_bidder_id;

        $auction->update([
        'status'=>'closed',
        'winner_id'=>$winnerId,
        'closed_at'=>now(),
        'payment_deadline'=>now()->addDays(7)
        ]);

        // mark winner
        AuctionParticipant::where([
        'user_id'=>$winnerId,
        'auction_id'=>$auction->id
        ])->update(['is_winner'=>true]);

        event(new AuctionClosedEvent($auction));

        $adminId = config('app.admin_id');


        // refund entry fee for all participants (except the winner) sender admin receiver customers except the winner
        $participants = AuctionParticipant::where('auction_id',$auction->id)
         ->whereNotIn('user_id', [$winnerId, $adminId])
         ->get();

        foreach($participants as $participant){
            $this->paymentService->transfer(
                config('app.admin_id'),
                $participant->user_id,
                $participant->paid_entry_fee
            );

            event (new RefundEntryFeeEvent($participant->user_id,$participant->paid_entry_fee,$auction));
        }

    });

    }

    }
}
