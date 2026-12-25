<?php

namespace App\Services;

use App\Contracts\Payment\PaymentGatewayInterface;
use App\Contracts\Services\PayAuctionServiceInterface;
use App\Contracts\Services\PaymentServiceInterface;
use App\Models\Auction;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;


class PayAuctionService implements PayAuctionServiceInterface
{

    public $paymentService;
    public $gateway;

    public function __construct( PaymentServiceInterface $paymentService,PaymentGatewayInterface $gateway){

        $this->paymentService=$paymentService;
        $this->gateway=$gateway;

    }
   public function payAuction($auctionId, $userId, $payment_method)
{
    \App\Services\Payments\PaymobConfiguration::ensureConfigured($payment_method);

    return DB::transaction(function() use ($auctionId, $userId, $payment_method) {

        $auction = Auction::lockForUpdate()->findOrFail($auctionId);

        if ($auction->winner_id != $userId) {
            throw new \Exception('لا يمكنك الدفع لانك ليس الفائز');
        }

        if ($auction->payment_status === 'paid') {
            throw new \Exception('المزاد تم دفعه بالفعل');
        }

        if (now() > $auction->payment_deadline) {
            throw new \Exception('الوقت المحدد للدفع منتهي');
        }

        $remaining = $auction->current_price - $auction->entry_fee;

        $integrationId = $payment_method === 'card'
            ? config('services.paymob.card_integration_id')
            : config('services.paymob.wallet_integration_id');

        $user = User::findOrFail($userId);

        $order = $this->gateway->createOrder($remaining, $user);

        $payment = Payment::create([
           'user_id' => $userId,
           'amount' => $remaining,
           'gateway' => 'paymob',
           'gateway_order_id' => $order['id'],
           'payment_method' => $payment_method,
           'payment_type' => 'auction',
           'status' => 'pending', // يبقى pending قبل الدفع
           'auction_id' => $auctionId
        ]);

        $key = $this->gateway->createPaymentKey($order['id'], $remaining, $user, $integrationId);

        if (!isset($key['token'])) {
            throw new \Exception('Paymob error: ' . json_encode($key));
        }

        // نوع الدفع iframe أو redirect
        if ($payment_method === 'card') {
            return [
                'type' => 'iframe',
                'url' => $this->gateway->iframeUrl($key['token']),
                'payment_id' => $payment->id
            ];
        }

        return [
            'type' => 'redirect',
            'url' => $this->gateway->walletUrl($key['token']),
            'payment_id' => $payment->id
        ];
    });
}
}
