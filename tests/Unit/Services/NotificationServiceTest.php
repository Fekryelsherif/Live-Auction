<?php

namespace Tests\Unit\Services;

use App\Models\Notification;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationServiceTest extends TestCase
{
 use RefreshDatabase;

 public function test_unread_count()
 {

  $user = User::factory()->create();

  Notification::factory()->count(3)->create([
   'user_id'=>$user->id,
   'read_at'=>null
  ]);

  $service = app(NotificationService::class);

  $count = $service->unreadCount($user->id);

  $this->assertEquals(3,$count);
 }
}
