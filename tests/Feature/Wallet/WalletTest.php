<?php

namespace Tests\Feature\Services;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WalletTest extends TestCase
{
    use RefreshDatabase;

    public function test_transfer()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        Wallet::factory()->create([
        'user_id'=>$user1->id,
        'balance'=>1000
        ]);

        $this->actingAs($user1,'sanctum');

        $response = $this->post('/api/payments/transfer',[
        'from_user_id'=>$user1->id,
        'to_user_id'=>$user2->id,
        'amount'=>200
        ]);

        $response->assertStatus(200);
    }

}