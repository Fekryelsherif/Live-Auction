<?php

namespace App\Swagger\Schemas;

/**
 * @OA\Schema(
 *     schema="WalletTransaction",
 *     type="object",
 *     title="Wallet Transaction",
 *     description="Wallet Transaction model"
 * )
 */
class WalletTransactionSchema
{
    /**
     * @OA\Property(property="id", type="integer", example=1)
     */
    public $id;

    /**
     * @OA\Property(property="wallet_id", type="integer", example=1)
     */
    public $wallet_id;

    /**
     * @OA\Property(property="user_id", type="integer", example=1)
     */
    public $user_id;

    /**
     * @OA\Property(property="amount", type="number", format="double", example=50.00)
     */
    public $amount;

    /**
     * @OA\Property(property="type", type="string", example="deposit", enum={"deposit", "withdrawal", "transfer", "refund"})
     */
    public $type;

    /**
     * @OA\Property(property="description", type="string", example="Deposit to wallet", nullable=true)
     */
    public $description;

    /**
     * @OA\Property(property="created_at", type="string", format="date-time", example="2024-01-01 12:00:00")
     */
    public $created_at;

    /**
     * @OA\Property(property="updated_at", type="string", format="date-time", example="2024-01-01 12:00:00")
     */
    public $updated_at;
}
