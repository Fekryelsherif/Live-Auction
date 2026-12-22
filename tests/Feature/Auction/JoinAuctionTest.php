<?php

namespace Tests\Feature\Auction;

use App\Models\Auction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JoinAuctionTest extends TestCase
{
    use RefreshDatabase;
    public function test_user_join_auction()
    {
        $admin = User::factory()->create(['role'=>'admin']);
        config(['app.admin_id' => $admin->id]);
        Wallet::factory()->create(['user_id'=>$admin->id,'balance'=>0]);
        $user = User::factory()->create();

        $auction = Auction::factory()->create([
        'created_by'=>$admin->id,
        'status'=>'active',
        'start_time'=>now()->subHour(),
        'end_time'=>now()->addDay(),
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
