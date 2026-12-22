<?php

namespace Tests\Unit\Services;

use App\Models\User;
use App\Services\Payments\PaymobService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymobServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_paymob_create_order(): void
    {
        Http::fake([
            'accept.paymob.com/api/auth/tokens' => Http::response(['token' => 'fake-token'], 200),
            'accept.paymob.com/api/ecommerce/orders' => Http::response(['id' => 123], 201),
        ]);

        $order = app(PaymobService::class)->createOrder(100, User::factory()->create());

        $this->assertSame(123, $order['id']);
    }
}
