<?php

namespace App\Contracts\Repositories;

interface PaymentRepositoryInterface
{

 public function create(array $data);

 public function updateStatus($id,$status);

 public function findByOrder($orderId);

}
