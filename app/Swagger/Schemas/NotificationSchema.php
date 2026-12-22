<?php

namespace App\Swagger\Schemas;

/**
 * @OA\Schema(
 *     schema="Notification",
 *     type="object",
 *     title="Notification",
 *     description="User Notification model"
 * )
 */
class NotificationSchema
{
    /**
     * @OA\Property(property="id", type="string", format="uuid", example="9c3db7...-...")
     */
    public $id;

    /**
     * @OA\Property(property="type", type="string", example="App\Notifications\AuctionWon")
     */
    public $type;

    /**
     * @OA\Property(property="notifiable_type", type="string", example="App\Models\User")
     */
    public $notifiable_type;

    /**
     * @OA\Property(property="notifiable_id", type="integer", example=1)
     */
    public $notifiable_id;

    /**
     * @OA\Property(property="data", type="object", example={"message":"You won the auction!"})
     */
    public $data;

    /**
     * @OA\Property(property="read_at", type="string", format="date-time", example="2026-12-22 12:00:00", nullable=true)
     */
    public $read_at;

    /**
     * @OA\Property(property="created_at", type="string", format="date-time", example="2026-12-22 12:00:00")
     */
    public $created_at;

    /**
     * @OA\Property(property="updated_at", type="string", format="date-time", example="2026-12-22 12:00:00")
     */
    public $updated_at;
}
