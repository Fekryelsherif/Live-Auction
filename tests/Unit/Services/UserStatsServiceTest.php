<?php
namespace Tests\Unit\Services;

use App\Models\Auction;
use App\Models\User;
use App\Services\UserStatsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserStatsServiceTest extends TestCase
{
 use RefreshDatabase;

 public function test_user_stats()
 {

  $user = User::factory()->create();

  Auction::factory()->count(2)->create([
   'winner_id'=>$user->id,
   'payment_status'=>'paid',
   'current_price'=>100
  ]);

  $service = app(UserStatsService::class);

  $stats = $service->stats($user->id);

  $this->assertArrayHasKey('total_wins',$stats);
 }
}
