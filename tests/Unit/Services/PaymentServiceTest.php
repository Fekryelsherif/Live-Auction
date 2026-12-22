<?php

namespace Tests\Unit\Services;

use App\Models\User;
use App\Models\Wallet;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_transfer_moves_balance_and_records_ledger_entries(): void
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();
        Wallet::factory()->create(['user_id' => $sender->id, 'balance' => 1000]);
        Wallet::factory()->create(['user_id' => $receiver->id, 'balance' => 100]);

        app(PaymentService::class)->transfer($sender->id, $receiver->id, 250);

        $this->assertDatabaseHas('wallets', ['user_id' => $sender->id, 'balance' => 750]);
        $this->assertDatabaseHas('wallets', ['user_id' => $receiver->id, 'balance' => 350]);
        $this->assertDatabaseHas('wallet_transactions', ['type' => 'transfer_out', 'amount' => 250]);
        $this->assertDatabaseHas('wallet_transactions', ['type' => 'transfer_in', 'amount' => 250]);
    }
}
