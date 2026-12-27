<?php

namespace App\Console\Commands;

use App\Services\DemoAuctionRefresher;
use Illuminate\Console\Command;

class RefreshDemoAuctions extends Command
{
    protected $signature = 'auctions:refresh-demo';

    protected $description = 'Revive seeded demo auctions when none is currently active';

    public function handle(DemoAuctionRefresher $refresher): int
    {
        $revived = $refresher->refreshIfNeeded();

        $this->info($revived > 0
            ? "Revived {$revived} demo auction(s)."
            : 'An active auction already exists; nothing to do.');

        return self::SUCCESS;
    }
}
