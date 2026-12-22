<?php

namespace App\Swagger\Schemas;

/**
 * @OA\Schema(
 *     schema="Payment",
 *     type="object",
 *     title="Payment",
 *     description="Payment and transactions model"
 * )
 */
class PaymentSchema
{
    /**
     * @OA\Property(property="id", type="integer", example=1)
     */
    public $id;

    /**
     * @OA\Property(property="user_id", type="integer", example=1)
     */
    public $user_id;

    /**
     * @OA\Property(property="amount", type="number", format="double", example=100.00)
     */
    public $amount;

    /**
     * @OA\Property(property="currency", type="string", example="USD")
     */
    public $currency;

    /**
     * @OA\Property(property="payment_method", type="string", format="enum", example="credit")
     */
    public $payment_method;

    /**
     * @OA\Property(property="status", type="string", example="completed", enum={"pending", "completed", "failed", "refunded"})
     */
    public $status;

    /**
     * @OA\Property(property="transaction_id", type="string", example="txn_123456789", nullable=true)
     */
    public $transaction_id;

    /**
     * @OA\Property(property="created_at", type="string", format="date-time", example="2026-12-22 12:00:00")
     */
    public $created_at;

    /**
     * @OA\Property(property="updated_at", type="string", format="date-time", example="2026-12-22 12:00:00")
     */
    public $updated_at;
}
