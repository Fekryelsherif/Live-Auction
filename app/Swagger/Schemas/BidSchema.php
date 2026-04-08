<?php

namespace App\Swagger\Schemas;

/**
 * @OA\Schema(
 *     schema="Bid",
 *     type="object",
 *     title="Bid",
 *     description="Auction Bid model"
 * )
 */
class BidSchema
{
    /**
     * @OA\Property(property="id", type="integer", example=1)
     */
    public $id;

    /**
     * @OA\Property(property="auction_id", type="integer", example=1)
     */
    public $auction_id;

    /**
     * @OA\Property(property="user_id", type="integer", example=1)
     */
    public $user_id;

    /**
     * @OA\Property(property="amount", type="number", format="double", example=200.50)
     */
    public $amount;

    /**
     * @OA\Property(property="created_at", type="string", format="date-time", example="2024-01-01 12:00:00")
     */
    public $created_at;

    /**
     * @OA\Property(property="updated_at", type="string", format="date-time", example="2024-01-01 12:00:00")
     */
    public $updated_at;
}
