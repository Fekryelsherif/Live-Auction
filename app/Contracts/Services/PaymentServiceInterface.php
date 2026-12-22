<?php

namespace App\Contracts\Services;

interface PaymentServiceInterface
{

    public function createDeposit($user,array $data);

    //public function withdraw($user, $amount);

    public function holdBid($user, $amount);

    public function refund($user, $amount);

    public function transfer($senderId, $receiverId, $amount);

    public function webhook(array $data, ?string $receivedHmac = null): array;

}
