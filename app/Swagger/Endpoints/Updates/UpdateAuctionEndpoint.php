<?php

namespace App\Swagger\Endpoints\Updates;

use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Auctions (Updates)",
 *     description="Auction API Update Operations"
 * )
 */
class UpdateAuctionEndpoint
{
    /**
     * @OA\Post(
     *     path="/api/auctions/{id}",
     *     operationId="updateAuction",
     *     summary="Update auction details",
     *     tags={"Auctions (Updates)"},
     *     security={{"sanctumAuth":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *
     *     @OA\RequestBody(
     *         required=false,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 type="object",
     *                 @OA\Property(property="title",        type="string", example="Car Auction"),
     *                 @OA\Property(property="description",  type="string", example="Luxury car auction"),
     *                 @OA\Property(property="start_price",  type="number", example=1000),
     *                 @OA\Property(property="start_time",   type="string", format="date-time", example="2026-04-01 10:00:00"),
     *                 @OA\Property(property="end_time",     type="string", format="date-time", example="2026-04-02 10:00:00"),
     *                 @OA\Property(property="image",        type="string", format="binary", nullable=true)
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(response=200, description="Auction updated successfully"),
     *     @OA\Response(response=404, description="Auction not found"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function updateAuction() {}
}
