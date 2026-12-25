<?php

namespace App\Services;

use App\Contracts\Payment\PaymentGatewayInterface;
use App\Contracts\Repositories\PaymentRepositoryInterface;
use App\Contracts\Repositories\WalletRepositoryInterface;
use App\Contracts\Repositories\WalletTransactionRepositoryInterface;
use App\Contracts\Services\PaymentServiceInterface;
use App\Contracts\Services\WalletServiceInterface;
use App\Events\AuctionPaidEvent;
use App\Models\Auction;
use App\Models\Payment;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentService implements PaymentServiceInterface
{
    public function __construct(
        private PaymentGatewayInterface $gateway,
        private PaymentRepositoryInterface $paymentRepo,
        private WalletServiceInterface $walletService,
        private WalletRepositoryInterface $walletRepo,
        private WalletTransactionRepositoryInterface $transactionRepo
    ) {}

public function createDeposit($user, array $data)
{
    \App\Services\Payments\PaymobConfiguration::ensureConfigured($data['payment_method'] ?? 'card');

    return DB::transaction(function () use ($user, $data) {

        $amount = $data['amount'];
        $payment_method = $data['payment_method']; // card / wallet

        $integrationId = $payment_method === 'card'
            ? config('services.paymob.card_integration_id')
            : config('services.paymob.wallet_integration_id');

        $order = $this->gateway->createOrder($amount, $user);

        $payment = $this->paymentRepo->create([
            'user_id' => $user->id,
            'amount' => $amount,
            'gateway' => 'paymob',
            'gateway_order_id' => $order['id'],
            'payment_method' => $payment_method,
            'status' => 'pending',
            'payment_type' => 'deposit'
        ]);

        $key = $this->gateway->createPaymentKey(
            $order['id'],
            $amount,
            $user,
            $integrationId
        );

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
public function webhook(array $data, ?string $receivedHmac = null): array
{
    $obj = $data['obj'] ?? null;
    if (!is_array($obj)) {
        return ['status' => 'invalid_payload', 'http_status' => 422];
    }

    if (!$this->verifyPaymobHmac($obj, $receivedHmac)) {
        Log::warning('Rejected Paymob webhook with invalid HMAC', [
            'transaction_id' => $obj['id'] ?? null,
            'order_id' => $obj['order']['id'] ?? null,
        ]);
        return ['status' => 'invalid_hmac', 'http_status' => 401];
    }

    $transactionId = isset($obj['id']) ? (string) $obj['id'] : null;
    $orderId = isset($obj['order']['id']) ? (string) $obj['order']['id'] : null;
    if (!$transactionId || !$orderId) {
        return ['status' => 'invalid_payload', 'http_status' => 422];
    }

    return DB::transaction(function () use ($obj, $transactionId, $orderId) {
        $payment = Payment::where('gateway', 'paymob')
            ->where('gateway_order_id', $orderId)
            ->lockForUpdate()
            ->first();

        if (!$payment) {
            return ['status' => 'payment_not_found', 'http_status' => 404];
        }

        $expectedAmountCents = (int) round(((float) $payment->amount) * 100);
        $receivedAmountCents = isset($obj['amount_cents']) ? (int) $obj['amount_cents'] : null;
        $expectedCurrency = strtoupper((string) config('services.paymob.currency', 'EGP'));
        $receivedCurrency = strtoupper((string) ($obj['currency'] ?? ''));

        if ($receivedAmountCents !== $expectedAmountCents || $receivedCurrency !== $expectedCurrency) {
            Log::warning('Rejected Paymob webhook with amount/currency mismatch', [
                'payment_id' => $payment->id,
                'transaction_id' => $transactionId,
                'order_id' => $orderId,
            ]);
            return ['status' => 'amount_or_currency_mismatch', 'http_status' => 422];
        }

        $expectedIntegrationId = $payment->payment_method === 'wallet'
            ? config('services.paymob.wallet_integration_id')
            : config('services.paymob.card_integration_id');
        if ($expectedIntegrationId && isset($obj['integration_id'])
            && (string) $obj['integration_id'] !== (string) $expectedIntegrationId) {
            return ['status' => 'integration_mismatch', 'http_status' => 422];
        }

        if ($payment->status === 'completed') {
            return (string) $payment->gateway_payment_id === $transactionId
                ? ['status' => 'already_processed', 'http_status' => 200]
                : ['status' => 'already_completed_with_another_transaction', 'http_status' => 409];
        }

        if (!empty($obj['pending'])) {
            return ['status' => 'pending', 'http_status' => 200];
        }

        if (empty($obj['success'])) {
            $payment->update([
                'status' => 'failed',
                'gateway_payment_id' => $transactionId,
            ]);
            return ['status' => 'failed', 'http_status' => 200];
        }

        $sourceType = $obj['source_data']['type'] ?? null;
        $method = in_array($sourceType, ['card', 'wallet'], true)
            ? $sourceType
            : ($payment->payment_method ?? 'card');

        $payment->update([
            'status' => 'completed',
            'gateway_payment_id' => $transactionId,
            'payment_method' => $method,
        ]);

        if ($payment->payment_type === 'deposit') {
            $wallet = Wallet::firstOrCreate(
                ['user_id' => $payment->user_id],
                ['balance' => 0]
            );
            $wallet = Wallet::whereKey($wallet->id)->lockForUpdate()->firstOrFail();
            $wallet->increment('balance', $payment->amount);

            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'amount' => $payment->amount,
                'type' => 'deposit',
                'status' => 'completed',
                'meta' => [
                    'payment_id' => $payment->id,
                    'paymob_transaction_id' => $transactionId,
                ],
                'reference' => $orderId,
            ]);
        } elseif ($payment->payment_type === 'auction') {
            $auction = Auction::whereKey($payment->auction_id)
                ->lockForUpdate()
                ->first();

            if (!$auction || (int) $auction->winner_id !== (int) $payment->user_id) {
                throw new Exception('Auction payment does not belong to the winner');
            }

            if ($auction->payment_status !== 'paid') {
                $auction->update(['payment_status' => 'paid']);
                DB::afterCommit(function () use ($auction, $payment) {
                    event(new AuctionPaidEvent($auction, $payment->user_id));
                });
            }
        }

        return ['status' => 'ok', 'http_status' => 200];
    }, 5);
}

private function verifyPaymobHmac(array $obj, ?string $receivedHmac): bool
{
    $secret = config('services.paymob.hmac_secret');
    if (!$secret || !$receivedHmac) {
        return false;
    }

    $values = [
        $obj['amount_cents'] ?? '',
        $obj['created_at'] ?? '',
        $obj['currency'] ?? '',
        $obj['error_occured'] ?? '',
        $obj['has_parent_transaction'] ?? '',
        $obj['id'] ?? '',
        $obj['integration_id'] ?? '',
        $obj['is_3d_secure'] ?? '',
        $obj['is_auth'] ?? '',
        $obj['is_capture'] ?? '',
        $obj['is_refunded'] ?? '',
        $obj['is_standalone_payment'] ?? '',
        $obj['is_voided'] ?? '',
        $obj['order']['id'] ?? '',
        $obj['owner'] ?? '',
        $obj['pending'] ?? '',
        $obj['source_data']['pan'] ?? '',
        $obj['source_data']['sub_type'] ?? '',
        $obj['source_data']['type'] ?? '',
        $obj['success'] ?? '',
    ];

    $concatenated = implode('', array_map(function ($value) {
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }
        return $value === null ? '' : (string) $value;
    }, $values));

    $calculated = hash_hmac('sha512', $concatenated, (string) $secret);

    return hash_equals($calculated, strtolower($receivedHmac));
}

    public function holdBid($userId, $amount)
    {
        return DB::transaction(function () use ($userId, $amount) {

            $wallet = $this->walletRepo->getUserWalletForUpdate($userId);

            if ($wallet->balance < $amount) {
                throw new Exception('الرصيد غير كافي');
            }

            $this->walletRepo->decreaseBalance($wallet->id, $amount);

            $this->transactionRepo->createTransaction([
                'wallet_id' => $wallet->id,
                'amount' => $amount,
                'type' => 'bid_hold',
                'status' => 'completed'
            ]);
        });
    }

    public function refund($userId, $amount)
    {
        return DB::transaction(function () use ($userId, $amount) {

            if ($amount <= 0) {
                throw new Exception('قيمة غير صالحة');
            }

            $wallet = $this->walletRepo->getUserWalletForUpdate($userId);

            $this->walletRepo->increaseBalance($wallet->id, $amount);

            $this->transactionRepo->createTransaction([
                'wallet_id' => $wallet->id,
                'amount' => $amount,
                'type' => 'refund',
                'status' => 'completed'
            ]);
        });
    }

    public function transfer($senderId, $receiverId, $amount)
{
    return DB::transaction(function () use ($senderId, $receiverId, $amount) {

        if ($amount <= 0) {
            throw new Exception('قيمة غير صالحة');
        }

        if ($senderId === $receiverId) {
            throw new Exception('لا يمكنك التحويل لنفس المحفظة');
        }

        // lock wallets
        $firstId = min($senderId, $receiverId);
        $secondId = max($senderId, $receiverId);

        $firstWallet = $this->walletRepo->getUserWalletForUpdate($firstId);
        $secondWallet = $this->walletRepo->getUserWalletForUpdate($secondId);

        $senderWallet = $senderId === $firstId ? $firstWallet : $secondWallet;
        $receiverWallet = $receiverId === $firstId ? $firstWallet : $secondWallet;

        if (!$senderWallet || !$receiverWallet) {
            throw new Exception('المحفظة غير موجودة');
        }

        if ($senderWallet->balance < $amount) {
            throw new Exception('الرصيد غير كافي');
        }

        // update balances
        $senderWallet->decrement('balance', $amount);
        $receiverWallet->increment('balance', $amount);

        // transactions log
        $this->transactionRepo->createTransaction([
            'wallet_id' => $senderWallet->id,
            'amount' => $amount,
            'type' => 'transfer_out',
            'status' => 'completed'
        ]);

        $this->transactionRepo->createTransaction([
            'wallet_id' => $receiverWallet->id,
            'amount' => $amount,
            'type' => 'transfer_in',
            'status' => 'completed'
        ]);

        return true;
    });
}
}
