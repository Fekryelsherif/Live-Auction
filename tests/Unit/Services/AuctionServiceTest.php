<?php

namespace Tests\Unit\Services;
use App\Models\User;
use App\Services\AuctionService;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuctionServiceTest extends TestCase
{
 use RefreshDatabase;

 public function test_admin_can_create_auction()
 {
  $admin = User::factory()->create(['role'=>'admin']);

  $this->actingAs($admin);

  $service = app(AuctionService::class);

  $auction = $service->store([
   'title'=>'test',
   'start_price'=>100,
   'start_time'=>now()->toDateTimeString(),
   'end_time'=>now()->addDays(2)->toDateTimeString(),
  ]);

  $this->assertNotNull($auction);
 }
}