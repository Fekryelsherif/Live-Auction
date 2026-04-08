<?php

namespace Tests\Feature\Services;

use App\Models\Auction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuctionCrudTest extends TestCase
{
    use RefreshDatabase;
    public function test_user_join_auction()
    {
        $user = User::factory()->create();

        $auction = Auction::factory()->create([
        'entry_fee'=>50
        ]);

        Wallet::factory()->create([
        'user_id'=>$user->id,
        'balance'=>100
        ]);

        $this->actingAs($user,'sanctum');

        $response = $this->post("/api/auctions/join/{$auction->id}");

        $response->assertStatus(200);
    }
}
