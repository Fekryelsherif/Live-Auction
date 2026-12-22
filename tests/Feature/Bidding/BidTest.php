<?php

namespace Tests\Feature\Bidding;

use App\Models\Auction;
use App\Models\AuctionParticipant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BidTest extends TestCase
{
    use RefreshDatabase;

    public function test_place_bid()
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

    $this->actingAs($user,'sanctum');

    $response = $this->post('/api/bids',[
    'auction_id'=>$auction->id,
    'amount'=>200
    ]);

    $response->assertStatus(200);
    }

}
