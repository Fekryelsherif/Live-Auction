<?php

namespace Tests\Unit\Services;

use App\Services\Payments\PaymobService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymobServiceTest extends TestCase
{

 public function test_paymob_create_order()
 {

  Http::fake([
    'accept.paymob.com/api/auth/tokens' => Http::response([
        'token' => 'fake_token'
    ], 200)
]);

  $service = app(PaymobService::class);

  $order = $service->createOrder(100,null);

  $this->assertEquals(123,$order['id']);
 }
}
