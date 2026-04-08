<?php

namespace App\Console\Commands;

use App\Contracts\Services\PaymentServiceInterface;
use App\Events\HandleUnpaidAuctionEvent;
use App\Models\Auction;
use Illuminate\Console\Command;

class HandleUnpaidAuctions extends Command
{

    public function __construct(private PaymentServiceInterface $paymentService)
    {
        parent::__construct();

    }
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auctions:unpaid';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $auctions = Auction::where('payment_status','pending')
        ->where('payment_deadline','<=',now())
        ->get();

        foreach($auctions as $auction){

            $auction->update([
            'payment_status'=>'failed'
            ]);

            // يخصم entry fee للفائز في حالة فشل الدفع
            // $this->paymentService->transfer(
            //     $auction->highest_bidder_id,
            //     config('app.admin_id'),
            //     $auction->entry_fee
            // );

            // recreated auction and change status=reposted
            $newAuction = $auction->replicate();
            $newAuction->status = 'reposted';
            // reset winner and highest bidder
            $newAuction->winner_id = null;
            $newAuction->highest_bidder_id = null;
            $newAuction->save();


            // event
           event(new HandleUnpaidAuctionEvent($auction));

        }

    }
}