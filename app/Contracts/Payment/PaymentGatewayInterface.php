<?php

namespace App\Contracts\Payment;

interface PaymentGatewayInterface
{

   public function authToken();
   public function createOrder($amount, $user);
   public function createPaymentKey($orderId, $amount, $user, $integrationId);
   public function iframeUrl($token);

}