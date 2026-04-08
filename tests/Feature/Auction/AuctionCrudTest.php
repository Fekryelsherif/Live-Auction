<?php

namespace Tests\Feature\Services;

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

  $response = $this->post('/api/auctions',[
   'name'=>'car',
   'start_price'=>100,

  ]);

  $response->assertStatus(200);
 }
}