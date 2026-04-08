<?php

namespace Tests\Unit\Services;

use App\Models\Auction;
use App\Models\User;
use App\Services\LeaderboardService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaderboardServiceTest extends TestCase
{
 use RefreshDatabase;

 public function test_top_winners()
 {

  $user = User::factory()->create();

  Auction::factory()->count(3)->create([
   'winner_id'=>$user->id
  ]);

  $service = app(LeaderboardService::class);

  $data = $service->topWinners();

  $this->assertNotEmpty($data);
 }
}
