<?php

namespace Tests\Unit\Services;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BidTest extends TestCase
{
    use RefreshDatabase;

    public function test_update_profile()
    {
        $user = User::factory()->create();

        $this->actingAs($user,'sanctum');

        $response = $this->put('/api/profile',[
        'name'=>'New Name'
        ]);

        $response->assertStatus(200);
    }

}
