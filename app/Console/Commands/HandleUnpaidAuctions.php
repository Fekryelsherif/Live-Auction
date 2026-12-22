<?php

namespace App\Console\Commands;

use App\Events\HandleUnpaidAuctionEvent;
use App\Models\Auction;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class HandleUnpaidAuctions extends Command
{
    protected $signature = 'auctions:unpaid';
    protected $description = 'Repost closed auctions whose winner missed the payment deadline';

    public function handle(): int
    {
        $auctionIds = Auction::where('status', 'closed')
            ->where('payment_status', 'pending')
            ->whereNotNull('winner_id')
            ->where('payment_deadline', '<=', now())
            ->pluck('id');

        foreach ($auctionIds as $auctionId) {
            DB::transaction(function () use ($auctionId) {
                $auction = Auction::whereKey($auctionId)
                    ->lockForUpdate()
                    ->first();

                if (!$auction
                    || $auction->status !== 'closed'
                    || $auction->payment_status !== 'pending'
                    || !$auction->winner_id
                    || $auction->payment_deadline->gt(now())) {
                    return;
                }

                $auction->update(['payment_status' => 'failed']);

                $startTime = now();
                $endTime = now()->addDays(3);

                $reposted = $auction->replicate([
                    'winner_id',
                    'highest_bidder_id',
                    'closed_at',
                ]);
                $reposted->forceFill([
                    'status' => 'reposted',
                    'current_price' => $auction->start_price,
                    'entry_fee' => round(((float) $auction->start_price) * 0.25, 2),
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'payment_status' => 'pending',
                    'payment_deadline' => $endTime->copy()->addDays(7),
                    'winner_id' => null,
                    'highest_bidder_id' => null,
                    'closed_at' => null,
                ])->save();

                DB::afterCommit(function () use ($auction) {
                    event(new HandleUnpaidAuctionEvent($auction));
                });
            }, 5);
        }

        return self::SUCCESS;
    }
}
