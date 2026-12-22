<?php

namespace Tests\Feature\Auction;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuctionCrudTest extends TestCase
{
 use RefreshDatabase;

 public function test_admin_can_create_auction()
 {
  $admin = User::factory()->create(['role'=>'admin']);

  $this->actingAs($admin,'sanctum');

  $response = $this->postJson('/api/auctions',[
   'title'=>'car',
   'start_price'=>100,
   'start_time'=>now()->toDateTimeString(),
   'end_time'=>now()->addDays(2)->toDateTimeString(),
  ]);

  $response->assertCreated();
 }
}