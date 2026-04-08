<?php

namespace Tests\Unit\Services;

use App\Models\Auction;
use App\Models\User;
use App\Services\WatchlistService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WatchlistServiceTest extends TestCase
{
 use RefreshDatabase;

 public function test_user_can_add_watchlist()
 {
    $user = User::factory()->create();

    $auction = Auction::factory()->create();

    $service = app(WatchlistService::class);

    $service->add($user->id,$auction->id);

    $this->assertDatabaseHas('watchlists',[
    'user_id'=>$user->id
    ]);
 }
}
