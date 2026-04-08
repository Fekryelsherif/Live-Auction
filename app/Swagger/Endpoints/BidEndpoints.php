<?php

namespace App\Swagger\Endpoints;

/**
 * @OA\Tag(
 *     name="Bidding",
 *     description="Auction Bidding System"
 * )
 */
class BidEndpoints
{
    /**
     * @OA\Post(
     *     path="/api/bids",
     *     summary="Place a bid on an auction",
     *     tags={"Bidding"},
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
     *             required={"auction_id", "amount"},
     *             @OA\Property(property="auction_id", type="integer", example=1),
     *             @OA\Property(property="amount", type="number", example=250.00)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Bid placed successfully",
     *         @OA\JsonContent(ref="#/components/schemas/Bid")
     *     ),
     *     @OA\Response(response=400, description="Invalid bid amount or auction is closed")
     * )
     */
    public function addBid() {}

    /**
     * @OA\Get(
     *     path="/api/auctions/{id}/bids",
     *     summary="Get all bids for a specific auction",
     *     tags={"Bidding"},
     *     security={{"sanctumAuth":{}}},

     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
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
     *             @OA\Items(ref="#/components/schemas/Bid")
     *         )
     *     )
     * )
     */
    public function displayBids() {}
    // عايز اجيب swaggger documentation الهاص بال endpoint     Route::get('/auctions/{auctionId}/user-bids', [BidController::class, 'userBids']);

    /**
     * @OA\Get(
     *     path="/api/auctions/{auctionId}/user-bids",
     *     summary="Get the authenticated user's bids for a specific auction",
     *     tags={"Bidding"},
     *     security={{"sanctumAuth":{}}},
     *
     *     @OA\Parameter(
     *         name="auctionId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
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
     *             @OA\Items(ref="#/components/schemas/Bid")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     * )
     */
    public function userBids() {}

    /**
     * @OA\Get(
     *     path="/api/user/participated-auctions",
     *     summary="Get auctions the authenticated user has participated in",
     *     tags={"Bidding"},
     *     security={{"sanctumAuth":{}}},
     *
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
     *             @OA\Items(ref="#/components/schemas/Auction")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     * )
     *
     * /
        */
    public function userParticipatedAuctions() {}


}
