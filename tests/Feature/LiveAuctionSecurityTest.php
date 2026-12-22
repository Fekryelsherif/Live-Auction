<?php

namespace Tests\Feature;

use App\Models\Auction;
use App\Models\AuctionParticipant;
use App\Models\Payment;
use App\Models\User;
use App\Models\Wallet;
use App\Services\AuctionService;
use App\Services\BidService;
use Exception;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LiveAuctionSecurityTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $customer;
    private User $otherCustomer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->customer = User::factory()->create(['role' => 'customer']);
        $this->otherCustomer = User::factory()->create(['role' => 'customer']);

        config(['app.admin_id' => $this->admin->id]);
        Wallet::factory()->create(['user_id' => $this->admin->id, 'balance' => 1000]);
        Wallet::factory()->create(['user_id' => $this->customer->id, 'balance' => 1000]);
        Wallet::factory()->create(['user_id' => $this->otherCustomer->id, 'balance' => 1000]);
    }

    public function test_bid_succeeds_and_anti_sniping_extends_only_before_end(): void
    {
        $auction = $this->auction([
            'end_time' => now()->addSeconds(20),
        ]);
        $this->joinRecord($this->customer, $auction);

        $bid = app(BidService::class)->placeBid($this->customer->id, $auction->id, 150);

        $this->assertEquals(150, (float) $bid->amount);
        $this->assertTrue($auction->fresh()->end_time->gt(now()->addSeconds(40)));
        $this->assertSame($this->customer->id, $auction->fresh()->highest_bidder_id);
    }

    public function test_bid_is_rejected_before_start_and_after_end(): void
    {
        $upcoming = $this->auction([
            'status' => 'pending',
            'start_time' => now()->addDay(),
            'end_time' => now()->addDays(2),
        ]);
        $this->joinRecord($this->customer, $upcoming);

        try {
            app(BidService::class)->placeBid($this->customer->id, $upcoming->id, 150);
            $this->fail('Expected upcoming auction bid to be rejected.');
        } catch (Exception $exception) {
            $this->assertNotEmpty($exception->getMessage());
        }

        $ended = $this->auction([
            'start_time' => now()->subDays(2),
            'end_time' => now()->subMinute(),
        ]);
        $this->joinRecord($this->customer, $ended);

        $this->expectException(Exception::class);
        app(BidService::class)->placeBid($this->customer->id, $ended->id, 150);
    }

    public function test_join_checks_window_before_charging_entry_fee(): void
    {
        $ended = $this->auction([
            'start_time' => now()->subDays(2),
            'end_time' => now()->subMinute(),
            'entry_fee' => 25,
        ]);

        try {
            app(AuctionService::class)->joinAuction($ended->id, $this->customer);
            $this->fail('Expected ended auction join to be rejected.');
        } catch (Exception $exception) {
            $this->assertNotEmpty($exception->getMessage());
        }

        $this->assertEquals(1000, (float) $this->customer->wallet()->value('balance'));
        $this->assertDatabaseMissing('auction_participants', [
            'user_id' => $this->customer->id,
            'auction_id' => $ended->id,
        ]);

        $active = $this->auction(['entry_fee' => 25]);
        $this->assertTrue(app(AuctionService::class)->joinAuction($active->id, $this->customer));
        $this->assertEquals(975, (float) $this->customer->wallet()->value('balance'));
        $this->assertEquals(1025, (float) $this->admin->wallet()->value('balance'));
    }

    public function test_only_admin_can_manage_users(): void
    {
        $this->actingAs($this->customer, 'sanctum');
        $this->getJson('/api/admin/users')->assertForbidden();
        $this->getJson("/api/admin/users/{$this->otherCustomer->id}")->assertForbidden();
        $this->postJson('/api/admin/users', [])->assertForbidden();
        $this->postJson("/api/admin/users/{$this->otherCustomer->id}", ['fname' => 'Changed'])->assertForbidden();
        $this->deleteJson("/api/admin/users/{$this->otherCustomer->id}")->assertForbidden();

        $this->actingAs($this->admin, 'sanctum');
        $this->getJson('/api/admin/users')->assertOk();
        $this->getJson('/api/admin/dashboard')->assertOk();
    }

    public function test_wallet_balance_cannot_be_changed_or_deleted_directly(): void
    {
        $this->actingAs($this->customer, 'sanctum');

        $this->putJson('/api/wallet', ['balance' => 999999])->assertStatus(405);
        $this->deleteJson('/api/wallet')->assertStatus(405);
        $this->assertEquals(1000, (float) $this->customer->wallet()->value('balance'));
    }

    public function test_paymob_webhook_requires_hmac_and_is_idempotent(): void
    {
        config([
            'services.paymob.hmac_secret' => 'test-hmac-secret',
            'services.paymob.card_integration_id' => 12345,
            'services.paymob.currency' => 'EGP',
        ]);

        $payment = Payment::create([
            'user_id' => $this->customer->id,
            'amount' => 200,
            'gateway' => 'paymob',
            'gateway_order_id' => '9001',
            'status' => 'pending',
            'payment_method' => 'card',
            'payment_type' => 'deposit',
        ]);

        $payload = $this->paymobPayload();
        $hmac = $this->paymobHmac($payload['obj'], 'test-hmac-secret');

        $this->postJson('/api/payments/webhook?hmac=invalid', $payload)->assertUnauthorized();
        $this->assertSame('pending', $payment->fresh()->status);
        $this->assertEquals(1000, (float) $this->customer->wallet()->value('balance'));

        $this->postJson('/api/payments/webhook?hmac='.$hmac, $payload)
            ->assertOk()
            ->assertJsonPath('status', 'ok');
        $this->assertSame('completed', $payment->fresh()->status);
        $this->assertEquals(1200, (float) $this->customer->wallet()->value('balance'));

        $this->postJson('/api/payments/webhook?hmac='.$hmac, $payload)
            ->assertOk()
            ->assertJsonPath('status', 'already_processed');
        $this->assertEquals(1200, (float) $this->customer->wallet()->value('balance'));
        $this->assertDatabaseCount('wallet_transactions', 1);
    }

    public function test_paymob_webhook_rejects_amount_mismatch(): void
    {
        config([
            'services.paymob.hmac_secret' => 'test-hmac-secret',
            'services.paymob.card_integration_id' => 12345,
            'services.paymob.currency' => 'EGP',
        ]);

        Payment::create([
            'user_id' => $this->customer->id,
            'amount' => 200,
            'gateway' => 'paymob',
            'gateway_order_id' => '9001',
            'status' => 'pending',
            'payment_method' => 'card',
            'payment_type' => 'deposit',
        ]);

        $payload = $this->paymobPayload(['amount_cents' => 10000]);
        $hmac = $this->paymobHmac($payload['obj'], 'test-hmac-secret');

        $this->postJson('/api/payments/webhook?hmac='.$hmac, $payload)
            ->assertUnprocessable()
            ->assertJsonPath('status', 'amount_or_currency_mismatch');
        $this->assertEquals(1000, (float) $this->customer->wallet()->value('balance'));
    }

    private function auction(array $overrides = []): Auction
    {
        return Auction::factory()->create(array_merge([
            'created_by' => $this->admin->id,
            'status' => 'active',
            'start_price' => 100,
            'current_price' => 100,
            'entry_fee' => 25,
            'start_time' => now()->subHour(),
            'end_time' => now()->addDay(),
            'payment_status' => 'pending',
            'payment_deadline' => now()->addDays(8),
        ], $overrides));
    }

    private function joinRecord(User $user, Auction $auction): void
    {
        AuctionParticipant::factory()->create([
            'user_id' => $user->id,
            'auction_id' => $auction->id,
            'paid_entry_fee' => $auction->entry_fee,
        ]);
    }

    private function paymobPayload(array $overrides = []): array
    {
        return [
            'type' => 'TRANSACTION',
            'obj' => array_merge([
                'amount_cents' => 20000,
                'created_at' => '2026-12-22T10:00:00.000000',
                'currency' => 'EGP',
                'error_occured' => false,
                'has_parent_transaction' => false,
                'id' => 7001,
                'integration_id' => 12345,
                'is_3d_secure' => true,
                'is_auth' => false,
                'is_capture' => false,
                'is_refunded' => false,
                'is_standalone_payment' => true,
                'is_voided' => false,
                'order' => ['id' => 9001],
                'owner' => 555,
                'pending' => false,
                'source_data' => [
                    'pan' => '2346',
                    'sub_type' => 'MasterCard',
                    'type' => 'card',
                ],
                'success' => true,
            ], $overrides),
        ];
    }

    private function paymobHmac(array $obj, string $secret): string
    {
        $values = [
            $obj['amount_cents'],
            $obj['created_at'],
            $obj['currency'],
            $obj['error_occured'],
            $obj['has_parent_transaction'],
            $obj['id'],
            $obj['integration_id'],
            $obj['is_3d_secure'],
            $obj['is_auth'],
            $obj['is_capture'],
            $obj['is_refunded'],
            $obj['is_standalone_payment'],
            $obj['is_voided'],
            $obj['order']['id'],
            $obj['owner'],
            $obj['pending'],
            $obj['source_data']['pan'],
            $obj['source_data']['sub_type'],
            $obj['source_data']['type'],
            $obj['success'],
        ];

        $concatenated = implode('', array_map(
            fn ($value) => is_bool($value) ? ($value ? 'true' : 'false') : (string) $value,
            $values
        ));

        return hash_hmac('sha512', $concatenated, $secret);
    }
}
