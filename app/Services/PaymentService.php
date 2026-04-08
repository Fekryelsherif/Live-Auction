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
            'type' => 'deposit'
        ]);

        $key = $this->gateway->createPaymentKey(
            $order['id'],
            $amount,
            $user,
            $integrationId
        );

        return [
            'type' => 'iframe',
            'url' => $this->gateway->iframeUrl($key['token']),
            'payment_id' => $payment->id
        ];
    });
}
public function webhook(array $data)
{
    Log::info('Paymob webhook payload', $data);

    $obj = $data['obj'] ?? null;
    $success = $obj['success'] ?? false;

    $paymentData = $obj['payment'] ?? null;

    $paymentId = $paymentData['id'] ?? null;
    $orderId   = $paymentData['order_id'] ?? null;

    if (!$success || (!$paymentId && !$orderId)) {
        return response()->json(['status' => 'تجاهل - بيانات غير كاملة أو فشل الدفع']);
    }

    $payment = null;

    if ($orderId) {
        $payment = $this->paymentRepo->findByOrder($orderId);
    }

    if (!$payment && $paymentId) {
        $payment = Payment::find($paymentId);
    }

    if (!$payment) {
        Log::warning('Payment not found', [
            'order_id' => $orderId,
            'payment_id' => $paymentId
        ]);
        return response()->json(['status' => 'تجاهل - الدفع غير مسجل في النظام']);
    }

    if ($payment->status === 'completed') {
        return response()->json(['status' => 'تم الدفع بالفعل']);
    }

    DB::transaction(function () use ($payment, $obj, $paymentId) {

        // 🔥 استخراج نوع الدفع
        $type = $obj['source_data']['type'] ?? null;

        // 🔥 fallback ذكي (مفيش unknown)
        if ($type === 'card') {
            $method = 'card';
        } elseif ($type === 'wallet') {
            $method = 'wallet';
        } else {
            // fallback حسب اللي انت خزّنته قبل كده
            $method = $payment->payment_method ?? 'card';
        }

        $payment->update([
            'status' => 'completed',
            'gateway_payment_id' => $paymentId,
            'payment_method' => $method,
        ]);

        $wallet = Wallet::lockForUpdate()->firstOrCreate([
            'user_id' => $payment->user_id
        ]);

        if ($payment->payment_type === 'deposit') {

            $wallet->increment('balance', $payment->amount);

            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'amount' => $payment->amount,
                'type' => 'deposit',
                'status' => 'completed',
                'meta' => ['payment_id' => $payment->id],
                'reference' => $payment->gateway_order_id
            ]);

        } elseif ($payment->payment_type === 'auction') {

            if ($wallet->balance < $payment->amount) {
                throw new \Exception('Insufficient balance');
            }

            $wallet->decrement('balance', $payment->amount);

            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'amount' => $payment->amount,
                'type' => 'withdraw',
                'status' => 'completed',
                'meta' => [
                    'payment_id' => $payment->id,
                    'auction_id' => $payment->auction_id
                ],
                'reference' => $payment->gateway_order_id
            ]);

            $auction = Auction::lockForUpdate()->find($payment->auction_id);

            if ($auction) {
                $auction->update([
                    'payment_status' => 'paid'
                ]);

                event(new AuctionPaidEvent($auction, $payment->user_id));
            }
        }
    });

    return response()->json(['status' => 'ok']);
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
