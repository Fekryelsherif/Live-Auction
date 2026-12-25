<?php

namespace Tests\Feature;

use App\Events\BidPlacedEvent;
use App\Models\Auction;
use App\Models\Payment;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Broadcasting\Channel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PaymobPusherDemoTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = User::factory()->create(['role' => 'customer']);
        Wallet::factory()->create(['user_id' => $this->customer->id, 'balance' => 1000]);

        config([
            'services.paymob.api_key' => 'test-api-key',
            'services.paymob.card_integration_id' => 111,
            'services.paymob.wallet_integration_id' => 222,
            'services.paymob.card_iframe_id' => 333,
            'services.paymob.hmac_secret' => 'test-hmac-secret',
            'services.paymob.currency' => 'EGP',
        ]);
    }

    private function fakePaymob(): void
    {
        Http::fake([
            'accept.paymob.com/api/auth/tokens' => Http::response(['token' => 'auth-token']),
            'accept.paymob.com/api/ecommerce/orders' => Http::response(['id' => 98765]),
            'accept.paymob.com/api/acceptance/payment_keys' => Http::response(['token' => 'payment-key']),
        ]);
    }

    public function test_wallet_deposit_returns_mobile_wallet_redirect_not_iframe(): void
    {
        $this->fakePaymob();
        Sanctum::actingAs($this->customer);

        $response = $this->postJson('/api/payments/deposit', [
            'amount' => 50,
            'payment_method' => 'wallet',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.type', 'redirect')
            ->assertJsonPath('data.url', 'https://accept.paymob.com/api/acceptance/payments/pay?payment_token=payment-key');

        $this->assertDatabaseHas('payments', [
            'user_id' => $this->customer->id,
            'payment_method' => 'wallet',
            'payment_type' => 'deposit',
            'status' => 'pending',
        ]);
    }

    public function test_card_deposit_returns_iframe(): void
    {
        $this->fakePaymob();
        Sanctum::actingAs($this->customer);

        $this->postJson('/api/payments/deposit', [
            'amount' => 50,
            'payment_method' => 'card',
        ])->assertOk()
            ->assertJsonPath('data.type', 'iframe')
            ->assertJsonPath('data.url', 'https://accept.paymob.com/api/acceptance/iframes/333?payment_token=payment-key');
    }

    public function test_deposit_without_paymob_configuration_returns_setup_required(): void
    {
        config([
            'services.paymob.api_key' => null,
            'services.paymob.wallet_integration_id' => null,
        ]);
        Sanctum::actingAs($this->customer);

        $this->postJson('/api/payments/deposit', [
            'amount' => 50,
            'payment_method' => 'wallet',
        ])->assertStatus(503)
            ->assertJsonPath('setup_required', true)
            ->assertSee('PAYMOB_API_KEY', false)
            ->assertSee('PAYMOB_WALLET_INTEGRATION_ID', false);
    }

    public function test_payment_status_is_visible_to_owner_only(): void
    {
        $payment = Payment::create([
            'user_id' => $this->customer->id,
            'amount' => 50,
            'gateway' => 'paymob',
            'gateway_order_id' => '98765',
            'payment_method' => 'wallet',
            'payment_type' => 'deposit',
            'status' => 'pending',
        ]);

        Sanctum::actingAs($this->customer);
        $this->getJson("/api/payments/{$payment->id}")
            ->assertOk()
            ->assertJsonPath('data.status', 'pending');

        $other = User::factory()->create(['role' => 'customer']);
        Sanctum::actingAs($other);
        $this->getJson("/api/payments/{$payment->id}")->assertNotFound();
    }

    public function test_demo_page_shows_setup_required_without_credentials(): void
    {
        config([
            'broadcasting.default' => 'log',
            'broadcasting.connections.pusher.app_id' => null,
            'broadcasting.connections.pusher.key' => null,
            'broadcasting.connections.pusher.secret' => null,
            'services.paymob.api_key' => null,
        ]);

        $this->get('/demo/auction')
            ->assertOk()
            ->assertSee('Pusher setup required')
            ->assertSee('PUSHER_APP_KEY')
            ->assertSee('Paymob setup required')
            ->assertSee('PAYMOB_API_KEY');

        $this->get('/demo/payment-return')->assertOk();
    }

    public function test_demo_page_exposes_only_public_pusher_values(): void
    {
        config([
            'broadcasting.default' => 'pusher',
            'broadcasting.connections.pusher.app_id' => '123456',
            'broadcasting.connections.pusher.key' => 'public-key',
            'broadcasting.connections.pusher.secret' => 'super-secret-value',
            'broadcasting.connections.pusher.options.cluster' => 'eu',
        ]);

        $this->get('/demo/auction')
            ->assertOk()
            ->assertSee('public-key')
            ->assertDontSee('super-secret-value')
            ->assertDontSee('Pusher setup required');
    }

    public function test_bid_placed_event_broadcasts_on_public_auction_channel(): void
    {
        $auction = Auction::factory()->create();
        $event = new BidPlacedEvent($auction, (object) ['amount' => 150], $this->customer->id);

        $channel = $event->broadcastOn();

        $this->assertInstanceOf(Channel::class, $channel);
        $this->assertSame('auction.' . $auction->id, $channel->name);
    }

    public function test_placing_a_bid_dispatches_broadcast_event(): void
    {
        Event::fake([BidPlacedEvent::class]);
        $admin = User::factory()->create(['role' => 'admin']);
        Wallet::factory()->create(['user_id' => $admin->id, 'balance' => 1000]);
        config(['app.admin_id' => $admin->id]);

        $auction = Auction::factory()->create([
            'status' => 'active',
            'start_price' => 100,
            'current_price' => 100,
            'entry_fee' => 25,
            'start_time' => now()->subHour(),
            'end_time' => now()->addHour(),
        ]);
        \App\Models\AuctionParticipant::create([
            'user_id' => $this->customer->id,
            'auction_id' => $auction->id,
            'paid_entry_fee' => 25,
        ]);

        Sanctum::actingAs($this->customer);
        $this->postJson('/api/bids', ['auction_id' => $auction->id, 'amount' => 150])->assertOk();

        Event::assertDispatched(BidPlacedEvent::class);
    }
}
