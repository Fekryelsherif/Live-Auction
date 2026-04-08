<?php

namespace Tests\Unit\Services;

use App\Models\Auction;
use App\Models\User;
use App\Services\AnalyticsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnalyticsServiceTest extends TestCase
{
 use RefreshDatabase;

 public function test_dashboard_data()
 {

  User::factory()->count(5)->create();

  Auction::factory()->count(3)->create([
   'status'=>'active'
  ]);

  $service = app(AnalyticsService::class);

  $data = $service->dashboard();

  $this->assertArrayHasKey('total_users',$data);
  $this->assertArrayHasKey('total_auctions',$data);

 }
}
