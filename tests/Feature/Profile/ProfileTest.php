<?php

namespace Tests\Feature\Profile;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_update_profile()
    {
        $user = User::factory()->create();

        $this->actingAs($user,'sanctum');

        $response = $this->postJson('/api/profile',[
        'fname'=>'New Name'
        ]);

        $response->assertStatus(200);
    }

}
