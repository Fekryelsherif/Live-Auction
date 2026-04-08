<?php

namespace App\Repositories;

use App\Contracts\Repositories\WalletTransactionRepositoryInterface;
use App\Models\WalletTransaction;

class WalletTransactionRepository implements WalletTransactionRepositoryInterface
{

    public function createTransaction(array $data)
    {
        return WalletTransaction::create($data);
    }

    public function getWalletTransactions($walletId)
    {
        return WalletTransaction::where('wallet_id', $walletId)
            ->latest()
            ->get();
    }

}