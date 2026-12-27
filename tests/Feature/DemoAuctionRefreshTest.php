<?php

namespace Tests\Feature;

use App\Models\Auction;
use App\Models\User;
use App\Services\DemoAuctionRefresher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoAuctionRefreshTest extends TestCase
{
    use RefreshDatabase;

    private function expiredDemoAuction(string $title): Auction
    {
        $admin = User::factory()->create(['role' => 'admin']);

        return Auction::factory()->create([
            'title' => $title,
            'created_by' => $admin->id,
            'status' => 'closed',
            'start_time' => now()->subDays(10),
            'end_time' => now()->subDays(2),
            'closed_at' => now()->subDays(2),
            'winner_id' => $admin->id,
        ]);
    }

    public function test_revives_expired_demo_auctions_when_none_active(): void
    {
        $camera = $this->expiredDemoAuction('Demo Camera Auction');
        $phone = $this->expiredDemoAuction('Demo Phone Auction');

        $revived = app(DemoAuctionRefresher::class)->refreshIfNeeded();

        $this->assertSame(2, $revived);
        $this->assertSame('active', $camera->fresh()->status);
        $this->assertSame('reposted', $phone->fresh()->status);
        $this->assertTrue($camera->fresh()->end_time->isFuture());
        $this->assertNull($camera->fresh()->winner_id);
        $this->assertSame(2, Auction::active()->count());
    }

    public function test_noop_while_an_active_auction_exists(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Auction::factory()->create([
            'title' => 'Real Active Auction',
            'created_by' => $admin->id,
            'status' => 'active',
            'start_time' => now()->subDay(),
            'end_time' => now()->addDays(3),
        ]);
        $camera = $this->expiredDemoAuction('Demo Camera Auction');

        $revived = app(DemoAuctionRefresher::class)->refreshIfNeeded();

        $this->assertSame(0, $revived);
        $this->assertSame('closed', $camera->fresh()->status);
    }

    public function test_demo_page_load_revives_expired_demo_auctions(): void
    {
        $this->expiredDemoAuction('Demo Camera Auction');

        $this->get('/demo/auction')->assertOk();

        $this->assertSame(1, Auction::active()->count());
    }
}
