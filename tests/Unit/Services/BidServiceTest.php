<?php

namespace Tests\Unit\Services;

use App\Models\Auction;
use App\Models\AuctionParticipant;
use App\Models\User;
use App\Services\BidService;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BidServiceTest extends TestCase
{
 use RefreshDatabase;

    public function test_bid_must_be_higher()
    {
        $user = User::factory()->create();

        $auction = Auction::factory()->create([
        'status'=>'active',
        'start_time'=>now()->subHour(),
        'end_time'=>now()->addDay(),
        'current_price'=>100
        ]);

        AuctionParticipant::factory()->create([
        'user_id'=>$user->id,
        'auction_id'=>$auction->id
        ]);

        $service = app(BidService::class);

        $this->expectException(Exception::class);

        $service->placeBid($user->id,$auction->id,50);
    }
}