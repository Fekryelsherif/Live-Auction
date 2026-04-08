<?php

namespace App\Contracts\Services;

interface PayAuctionServiceInterface
{
    public function payAuction($auctionId, $userId,$payment_method);
}