<?php

namespace App\Swagger\Schemas;

/**
 * @OA\Schema(
 *     schema="Auction",
 *     type="object",
 *     title="Auction",
 *     description="Auction model",
 *     required={"title","start_price","start_time","end_time"},
 * )
 */
class AuctionSchema
{
   

    /**
     * @OA\Property(property="title", type="string", example="Car Auction")
     */
    public $title;

    /**
     * @OA\Property(property="description", type="string", example="Auction description", nullable=true)
     */
    public $description;

   
    /**
     * @OA\Property(property="start_price", type="number", example=100, nullable=true)
     */
    public $start_price;

   

    /**
     * @OA\Property(property="start_time", type="string", format="date-time", example="2021-01-01 00:00:00", nullable=true)
     */
    public $start_time;

    /**
     * @OA\Property(property="end_time", type="string", format="date-time", example="2021-01-01 00:00:00", nullable=true)
     */
    public $end_time;

    /**
     * @OA\Property(property="image", type="string", format="binary", nullable=true)
     */
    public $image;


   
}