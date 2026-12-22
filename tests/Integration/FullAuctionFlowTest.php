<?php

namespace Tests\Integration;

use App\Models\Auction;
use App\Models\Payment;
use App\Models\User;
use App\Models\Wallet;
use App\Services\AuctionService;
use App\Services\BidService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class FullAuctionFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_join_bid_close_refund_and_winner_payment_flow(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $userOne = User::factory()->create();
        $userTwo = User::factory()->create();
        config(['app.admin_id' => $admin->id]);

        Wallet::factory()->create(['user_id' => $admin->id, 'balance' => 1000]);
        Wallet::factory()->create(['user_id' => $userOne->id, 'balance' => 1000]);
        Wallet::factory()->create(['user_id' => $userTwo->id, 'balance' => 1000]);

        $auction = Auction::factory()->create([
            'created_by' => $admin->id,
            'status' => 'active',
            'start_price' => 100,
            'current_price' => 100,
            'entry_fee' => 25,
            'start_time' => now()->subHour(),
            'end_time' => now()->addHour(),
            'payment_status' => 'pending',
            'payment_deadline' => now()->addDays(7),
        ]);

        app(AuctionService::class)->joinAuction($auction->id, $userOne);
        app(AuctionService::class)->joinAuction($auction->id, $userTwo);
        app(BidService::class)->placeBid($userOne->id, $auction->id, 200);
        app(BidService::class)->placeBid($userTwo->id, $auction->id, 300);

        $auction->update(['end_time' => now()->subMinute()]);
        Artisan::call('auctions:close');

        $auction->refresh();
        $this->assertSame('closed', $auction->status);
        $this->assertSame($userTwo->id, $auction->winner_id);
        $this->assertEquals(1000, (float) $userOne->wallet()->value('balance'));
        $this->assertEquals(975, (float) $userTwo->wallet()->value('balance'));
        $this->assertEquals(1025, (float) $admin->wallet()->value('balance'));

        config([
            'services.paymob.hmac_secret' => 'integration-hmac-secret',
            'services.paymob.card_integration_id' => 12345,
            'services.paymob.currency' => 'EGP',
        ]);

        Payment::create([
            'user_id' => $userTwo->id,
            'amount' => 275,
            'gateway' => 'paymob',
            'gateway_order_id' => '9100',
            'status' => 'pending',
            'payment_method' => 'card',
            'payment_type' => 'auction',
            'auction_id' => $auction->id,
        ]);

        $obj = [
            'amount_cents' => 27500,
            'created_at' => '2026-12-22T11:00:00.000000',
            'currency' => 'EGP',
            'error_occured' => false,
            'has_parent_transaction' => false,
            'id' => 7100,
            'integration_id' => 12345,
            'is_3d_secure' => true,
            'is_auth' => false,
            'is_capture' => false,
            'is_refunded' => false,
            'is_standalone_payment' => true,
            'is_voided' => false,
            'order' => ['id' => 9100],
            'owner' => 555,
            'pending' => false,
            'source_data' => ['pan' => '2346', 'sub_type' => 'MasterCard', 'type' => 'card'],
            'success' => true,
        ];
        $values = [
            $obj['amount_cents'], $obj['created_at'], $obj['currency'], $obj['error_occured'],
            $obj['has_parent_transaction'], $obj['id'], $obj['integration_id'], $obj['is_3d_secure'],
            $obj['is_auth'], $obj['is_capture'], $obj['is_refunded'], $obj['is_standalone_payment'],
            $obj['is_voided'], $obj['order']['id'], $obj['owner'], $obj['pending'],
            $obj['source_data']['pan'], $obj['source_data']['sub_type'], $obj['source_data']['type'],
            $obj['success'],
        ];
        $hmac = hash_hmac('sha512', implode('', array_map(
            fn ($value) => is_bool($value) ? ($value ? 'true' : 'false') : (string) $value,
            $values
        )), 'integration-hmac-secret');

        $this->postJson('/api/payments/webhook?hmac='.$hmac, [
            'type' => 'TRANSACTION',
            'obj' => $obj,
        ])->assertOk();

        $this->assertSame('paid', $auction->fresh()->payment_status);
        $this->assertEquals(975, (float) $userTwo->wallet()->value('balance'));
    }
}
