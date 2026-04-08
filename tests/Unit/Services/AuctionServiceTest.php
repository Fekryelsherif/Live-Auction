<?php

namespace App\Contracts\Repositories;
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
   'start_price'=>100
  ]);

  $this->assertNotNull($auction);
 }
}