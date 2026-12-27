<?php

namespace App\Services;

use App\Models\Auction;

/**
 * Keeps the public demo usable without manual reseeding: when no auction is
 * currently biddable, the seeded demo auctions are revived with fresh dates.
 * Only auctions created by DemoSeeder (titles below) are ever touched, and
 * the refresh is a no-op while any active auction exists.
 */
class DemoAuctionRefresher
{
    /** DemoSeeder title => status it should be revived with. */
    private const DEMO_AUCTIONS = [
        'Demo Camera Auction' => 'active',
        'Demo Phone Auction' => 'reposted',
    ];

    public function refreshIfNeeded(): int
    {
        if (Auction::active()->exists()) {
            return 0;
        }

        $revived = 0;

        foreach (self::DEMO_AUCTIONS as $title => $status) {
            $revived += Auction::where('title', $title)->update([
                'status' => $status,
                'start_time' => now()->subDay(),
                'end_time' => now()->addDays(14),
                'winner_id' => null,
                'closed_at' => null,
                'payment_status' => 'pending',
                'payment_deadline' => now()->addDays(21),
            ]);
        }

        return $revived;
    }
}
