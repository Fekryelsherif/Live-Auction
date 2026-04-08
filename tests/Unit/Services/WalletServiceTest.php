<?php

namespace Tests\Unit\Services;

use App\Models\User;
use App\Models\Wallet;
use App\Services\WalletService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WalletServiceTest extends TestCase
{
 use RefreshDatabase;

 public function test_transfer_balance()
 {
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();

    Wallet::factory()->create([
    'user_id'=>$user1->id,
    'balance'=>1000
    ]);

    Wallet::factory()->create([
    'user_id'=>$user2->id,
    'balance'=>0
    ]);

    $service = app(WalletService::class);

    $service->transfer($user1->id,$user2->id,200);

    $this->assertDatabaseHas('wallets',[
    'user_id'=>$user1->id,
    'balance'=>800
    ]);
 }
}
