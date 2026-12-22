<?php
namespace App\Services\Payments;

use Illuminate\Support\Facades\Http;
use App\Contracts\Payment\PaymentGatewayInterface;

class PaymobService implements PaymentGatewayInterface
{
    protected $apiKey;
    protected $cardIntegrationId;
    protected $walletIntegrationId;
    protected $iframeId;

    public function __construct()
    {
        $this->apiKey = config('services.paymob.api_key');
        $this->cardIntegrationId = config('services.paymob.card_integration_id');
        $this->walletIntegrationId = config('services.paymob.wallet_integration_id');
        $this->iframeId = config('services.paymob.card_iframe_id'); // واحد للـ Card + Wallet
    }

    public function authToken()
    {
        $response = Http::post('https://accept.paymob.com/api/auth/tokens', [
            'api_key' => $this->apiKey
        ]);

        return $response->json()['token'];
    }

    public function createOrder($amount, $user)
    {
        $token = $this->authToken();

        $response = Http::post('https://accept.paymob.com/api/ecommerce/orders', [
            'auth_token' => $token,
            'delivery_needed' => false,
            'amount_cents' => (int) round($amount * 100),
            'currency' => 'EGP',
            'items' => []
        ]);

        return $response->json();
    }

    public function createPaymentKey($orderId, $amount, $user, $integrationId)
    {
        $token = $this->authToken();

        $response = Http::post('https://accept.paymob.com/api/acceptance/payment_keys', [
            'auth_token' => $token,
            'amount_cents' => (int) round($amount * 100),
            'expiration' => 3600,
            'order_id' => $orderId,
            'billing_data' => [
                "first_name"   => $user->fname ?? "NA",
                "last_name"    => $user->lname ?? "NA",
                "email"        => $user->email ?? "test@test.com",
                "phone_number" => $user->phone ?? "01000000000",
                "street"       => $user->address ?? "NA",
                "building"     => "NA",
                "floor"        => "NA",
                "apartment"    => "NA",
                "city"         => "Cairo",
                "country"      => "EG",
                "state"        => "Cairo",
                "postal_code"  => "12345"
            ],
            'currency' => 'EGP',
            'integration_id' => $integrationId,
        ]);

        $json = $response->json();

        if (!isset($json['token'])) {
            throw new \Exception('Paymob error: ' . json_encode($json));
        }

        return $json;
    }

public function iframeUrl($token)
{
    $iframeId = config('services.paymob.card_iframe_id'); 

    return "https://accept.paymob.com/api/acceptance/iframes/{$iframeId}?payment_token={$token}";
}

    public function walletUrl($token)
    {
        return "https://accept.paymob.com/api/acceptance/payments/pay?payment_token={$token}";
    }

}