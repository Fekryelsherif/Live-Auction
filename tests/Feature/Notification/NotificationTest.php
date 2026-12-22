<?php

namespace Tests\Feature\Notification;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
      use RefreshDatabase;
      public function test_get_notifications()
    {
        $user = User::factory()->create();

        Notification::factory()->create([
        'user_id'=>$user->id
        ]);

        $this->actingAs($user,'sanctum');

        $response = $this->get('/api/notifications');

        $response->assertStatus(200);
    }

}
