<?php

namespace App\Swagger\Endpoints;

/**
 * @OA\Tag(
 *     name="Statistics & Leaderboard",
 *     description="User statistics and system leaderboard"
 * )
 */
class StatisticsEndpoints
{
    /**
     * @OA\Get(
     *     path="/api/leaderboard",
     *     summary="Get the system leaderboard",
     *     tags={"Statistics & Leaderboard"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(
     *         name="Accept",
     *         in="header",
     *         required=true,
     *         @OA\Schema(type="string", default="application/json")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/User")
     *         )
     *     )
     * )
     */
    public function leaderboard() {}

    /**
     * @OA\Get(
     *     path="/api/user-stats",
     *     summary="Get the authenticated user's statistics",
     *     tags={"Statistics & Leaderboard"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(
     *         name="Accept",
     *         in="header",
     *         required=true,
     *         @OA\Schema(type="string", default="application/json")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="total_bids", type="integer", example=15),
     *             @OA\Property(property="auctions_won", type="integer", example=3),
     *             @OA\Property(property="total_spent", type="number", example=1500.00),
     *             @OA\Property(property="joined_auctions_count", type="integer", example=20),
     *             @OA\Property(property="participated_auctions", type="array", @OA\Items(ref="#/components/schemas/Auction")),
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function userStats() {}
}
