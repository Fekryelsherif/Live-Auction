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
    protected $signature = 'auctions:close';
    protected $description = 'Close expired auctions and refund losing participants';

    public function __construct(private PaymentServiceInterface $paymentService)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $auctionIds = Auction::whereIn('status', ['active', 'reposted'])
            ->where('end_time', '<=', now())
            ->pluck('id');

        foreach ($auctionIds as $auctionId) {
            DB::transaction(function () use ($auctionId) {
                $auction = Auction::whereKey($auctionId)
                    ->lockForUpdate()
                    ->first();

                if (!$auction
                    || !in_array($auction->status, ['active', 'reposted'], true)
                    || $auction->end_time->gt(now())) {
                    return;
                }

                $winnerId = $auction->highest_bidder_id;
                $adminId = (int) config('app.admin_id');

                $auction->update([
                    'status' => 'closed',
                    'winner_id' => $winnerId,
                    'closed_at' => now(),
                    'payment_status' => $winnerId ? 'pending' : 'failed',
                    'payment_deadline' => $winnerId ? now()->addDays(7) : now(),
                ]);

                AuctionParticipant::where('auction_id', $auction->id)
                    ->update(['is_winner' => false]);

                if ($winnerId) {
                    AuctionParticipant::where([
                        'user_id' => $winnerId,
                        'auction_id' => $auction->id,
                    ])->update(['is_winner' => true]);
                }

                $participants = AuctionParticipant::where('auction_id', $auction->id)
                    ->where('paid_entry_fee', '>', 0)
                    ->lockForUpdate()
                    ->get();

                foreach ($participants as $participant) {
                    if ((int) $participant->user_id === $adminId
                        || ($winnerId && (int) $participant->user_id === (int) $winnerId)) {
                        continue;
                    }

                    $refundAmount = $participant->paid_entry_fee;
                    $this->paymentService->transfer(
                        $adminId,
                        $participant->user_id,
                        $refundAmount
                    );
                    $participant->update(['paid_entry_fee' => 0]);

                    DB::afterCommit(function () use ($participant, $refundAmount, $auction) {
                        event(new RefundEntryFeeEvent(
                            $participant->user_id,
                            $refundAmount,
                            $auction
                        ));
                    });
                }

                DB::afterCommit(function () use ($auction) {
                    event(new AuctionClosedEvent($auction));
                });
            }, 5);
        }

        return self::SUCCESS;
    }
}
