<?php

namespace App\Services;

use App\Contracts\Payment\PaymentGatewayInterface;
use App\Contracts\Repositories\PaymentRepositoryInterface;
use App\Contracts\Repositories\WalletRepositoryInterface;
use App\Contracts\Repositories\WalletTransactionRepositoryInterface;
use App\Contracts\Services\WalletServiceInterface;
use Illuminate\Support\Facades\DB;

class WalletService implements WalletServiceInterface
{

    protected $walletRepo;
    protected $transactionRepo;
    protected $gateway;
    protected $paymentRepo;
    public function __construct(
        WalletRepositoryInterface $walletRepo,
        WalletTransactionRepositoryInterface $transactionRepo,
        PaymentGatewayInterface $gateway,
        PaymentRepositoryInterface $paymentRepo,

    ){
        $this->gateway = $gateway;
        $this->walletRepo = $walletRepo;
        $this->transactionRepo = $transactionRepo;
        $this->paymentRepo = $paymentRepo;
    }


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
            'payment_type' => 'deposit'
        ]);

        $key = $this->gateway->createPaymentKey($order['id'], $amount, $user, $integrationId);

        if (!isset($key['token'])) {
            throw new \Exception('Paymob error: ' . json_encode($key));
        }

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

    public function balance($userId)
    {
        return $this->walletRepo->getUserWalletForUpdate($userId)->balance;
    }

    public function withdraw($userId, $amount)
    {
        return DB::transaction(function () use ($userId, $amount){
            if ($amount <= 0) {
                throw new \Exception('قيمة سحب غير صالحة');
            }
            $wallet = $this->walletRepo->getUserWalletForUpdate($userId);
            if (!$wallet || $wallet->balance < $amount) {
                throw new \Exception('الرصيد غير كافي');
            }

            $this->walletRepo->decreaseBalance($wallet->id, $amount);

            $this->transactionRepo->createTransaction([
                'wallet_id' => $wallet->id,
                'amount' => $amount,
                'type' => 'withdraw',
                'status' => 'completed'
            ]);

            return $wallet;
        });
    }

    public function transfer($senderId, $receiverId, $amount)
    {
        return DB::transaction(function () use ($senderId, $receiverId, $amount){
            if ($amount <= 0 || $senderId === $receiverId) {
                throw new \Exception('قيمة تحويل غير صالحة');
            }
            $firstId = min($senderId, $receiverId);
            $secondId = max($senderId, $receiverId);
            $firstWallet = $this->walletRepo->getUserWalletForUpdate($firstId);
            $secondWallet = $this->walletRepo->getUserWalletForUpdate($secondId);
            $senderWallet = $senderId === $firstId ? $firstWallet : $secondWallet;
            $receiverWallet = $receiverId === $firstId ? $firstWallet : $secondWallet;
            if (!$senderWallet || !$receiverWallet) {
                throw new \Exception('المحفظة غير موجودة');
            }
            if ($senderWallet->balance < $amount) {
                throw new \Exception('الرصيد غير كافي');
            }

            $this->walletRepo->decreaseBalance($senderWallet->id, $amount);
            $this->walletRepo->increaseBalance($receiverWallet->id, $amount);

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

            return [
                'sender' => $senderWallet,
                'receiver' => $receiverWallet
            ];
        });
    }

    public function getWallet($userId)
    {
        return $this->walletRepo->getUserWalletForUpdate($userId);
    }


    public function transactions($userId)
    {

        $wallet = $this->walletRepo->getUserWalletForUpdate($userId);

        return $this->transactionRepo
            ->getWalletTransactions($wallet->id);

    }

    public function create(array $data)
    {
        $existingWallet = $this->walletRepo->findByUserId($data['user_id']);

        if ($existingWallet) {
            throw new \Exception('المستخدم لديه محفظة بالفعل');
        }

        return $this->walletRepo->create($data);
    }

    public function update($id, array $data)
    {
        throw new \LogicException('Wallet balances can only change through recorded wallet transactions.');
    }

    public function destroy($id)
    {
        throw new \LogicException('Wallet deletion is not supported through the API.');
    }

}