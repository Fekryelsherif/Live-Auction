<?php

namespace App\Contracts\Repositories;

interface WalletTransactionRepositoryInterface
{

    public function createTransaction(array $data);

    public function getWalletTransactions($walletId);

}
