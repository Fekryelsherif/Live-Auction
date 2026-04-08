<?php
namespace App\Repositories;

use App\Contracts\Repositories\PaymentRepositoryInterface;
use App\Models\Payment;

class PaymentRepository implements PaymentRepositoryInterface
{

 public function create(array $data)
 {
    return Payment::create($data);
 }

 public function updateStatus($id,$status)
 {
    $payment=Payment::findOrFail($id);
    $payment->update(['status'=>$status]);
    return $payment;
 }

 public function findByOrder($orderId)
 {
    return Payment::where(
    'gateway_order_id',$orderId)->first();
 }

}