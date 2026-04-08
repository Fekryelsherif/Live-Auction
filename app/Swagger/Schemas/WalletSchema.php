<?php

namespace App\Swagger\Schemas;

/**
 * @OA\Schema(
 *     schema="Wallet",
 *     type="object",
 *     title="Wallet",
 *     description="User Wallet model"
 * )
 */
class WalletSchema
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
     * @OA\Property(property="balance", type="number", format="double", example=150.50)
     */
    public $balance;

    /**
     * @OA\Property(property="status", type="string", example="active", enum={"active", "frozen"})
     */
    public $status;

    /**
     * @OA\Property(property="created_at", type="string", format="date-time", example="2024-01-01 12:00:00")
     */
    public $created_at;

    /**
     * @OA\Property(property="updated_at", type="string", format="date-time", example="2024-01-01 12:00:00")
     */
    public $updated_at;
}
