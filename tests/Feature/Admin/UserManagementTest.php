<?php

namespace Tests\Feature\Services;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_delete_user()
    {
        $admin = User::factory()->create(['role'=>'admin']);
        $user = User::factory()->create();

        $this->actingAs($admin,'sanctum');

        $response = $this->delete("/api/admin/users/{$user->id}");

        $response->assertStatus(200);
    }
}
