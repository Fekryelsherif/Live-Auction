<?php

namespace App\Repositories;

use App\Contracts\Repositories\WalletRepositoryInterface;
use App\Models\Wallet;

class WalletRepository implements WalletRepositoryInterface
{
    public function display()
    {
        return Wallet::all();
    }

    public function find($id)
    {
        return Wallet::findOrFail($id);
    }

    public function create($data)
    {
        return Wallet::create($data);
    }

    public function update($id, $data)
    {
        return Wallet::where('id', $id)->update($data);
    }

    public function destroy($id)
    {
        return Wallet::where('id', $id)->delete();
    }

    public function getUserWalletForUpdate($userId)
    {
        return Wallet::where('user_id', $userId)
            ->lockForUpdate()
            ->first();
    }

    public function increaseBalance($walletId, $amount)
    {
        $wallet = Wallet::findOrFail($walletId);

        $wallet->balance += $amount;

        $wallet->save();

        return $wallet;
    }

    public function decreaseBalance($walletId, $amount)
    {
        $wallet = Wallet::findOrFail($walletId);

        $wallet->balance -= $amount;

        $wallet->save();

        return $wallet;
    }
    public function findByUserId($userId)
    {
        return Wallet::where('user_id', $userId)->first();
    }


}
