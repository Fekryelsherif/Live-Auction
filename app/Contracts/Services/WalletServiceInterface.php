<?php

namespace App\Contracts\Services;
interface WalletServiceInterface
{

    // public function withdraw($userId, $amount);

    public function balance($userId);

    public function transfer($senderId, $receiverId, $amount);

    public function transactions($userId);

    public function getWallet($userId);

    public function create(array $data);

    public function update($id, array $data);

    public function destroy($id);

   public function createDeposit($user, array $data);
}
