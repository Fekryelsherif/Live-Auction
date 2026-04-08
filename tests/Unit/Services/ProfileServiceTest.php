<?php

namespace Tests\Unit\Services;

use App\Models\User;
use App\Services\ProfileService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileServiceTest extends TestCase
{
 use RefreshDatabase;

 public function test_user_can_update_profile()
 {
  $user = User::factory()->create();

  $service = app(ProfileService::class);

  $service->update($user->id,[
   'fname'=>'Ahmed'
  ]);

  $this->assertDatabaseHas('users',[
   'fname'=>'Ahmed'
  ]);
 }
}
