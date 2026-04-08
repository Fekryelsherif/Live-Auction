<?php

namespace Tests\Unit\Services;

use App\Models\User;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentServiceTest extends TestCase
{
 use RefreshDatabase;

 public function test_create_payment_record()
 {
    $user = User::factory()->create();

    $service = app(PaymentService::class);
    // transfere test using sender , receiver and amount
    $service->transfer($user->id, null, 500);

    $this->assertDatabaseHas('payments',[
        'sender_id' => $user->id,
        'receiver_id' => null,
        'amount' => 500,
    ]);
 }
}
