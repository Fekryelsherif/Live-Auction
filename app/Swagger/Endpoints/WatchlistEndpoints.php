<?php

namespace App\Swagger\Endpoints;

/**
 * @OA\Tag(
 *     name="Watchlist",
 *     description="User Watchlist Operations"
 * )
 */
class WatchlistEndpoints
{
    /**
     * @OA\Get(
     *     path="/api/watchlist",
     *     summary="Get the user's watchlist",
     *     tags={"Watchlist"},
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
     *             @OA\Items(ref="#/components/schemas/Watchlist")
     *         )
     *     )
     * )
     */
    public function index() {}

    /**
     * @OA\Post(
     *     path="/api/watchlist",
     *     summary="Add an auction to watchlist",
     *     tags={"Watchlist"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(
     *         name="Accept",
     *         in="header",
     *         required=true,
     *         @OA\Schema(type="string", default="application/json")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             required={"auction_id"},
     *             @OA\Property(property="auction_id", type="integer", example=1)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Added to watchlist",
     *         @OA\JsonContent(ref="#/components/schemas/Watchlist")
     *     ),
     *     @OA\Response(response=400, description="Already in watchlist")
     * )
     */
    public function store() {}

    /**
     * @OA\Delete(
     *     path="/api/watchlist",
     *     summary="Remove an auction from watchlist",
     *     tags={"Watchlist"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(
     *         name="Accept",
     *         in="header",
     *         required=true,
     *         @OA\Schema(type="string", default="application/json")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             required={"auction_id"},
     *             @OA\Property(property="auction_id", type="integer", example=1)
     *         )
     *     ),
     *     @OA\Response(response=200, description="Removed from watchlist"),
     *     @OA\Response(response=404, description="Not found in watchlist")
     * )
     */
    public function destroy() {}
}
