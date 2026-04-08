<?php

namespace App\Swagger\Endpoints;

/**
 * @OA\Tag(
 *     name="Wallet & Finance",
 *     description="User Wallet Management and Operations"
 * )
 */
class WalletEndpoints
{
    /**
     * @OA\Get(
     *     path="/api/wallet-get",
     *     summary="Get the user's current wallet details and balance",
     *     tags={"Wallet & Finance"},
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
     *         @OA\JsonContent(ref="#/components/schemas/Wallet")
     *     ),
     *     @OA\Response(response=404, description="Wallet not found")
     * )
     */
    public function getWallet() {}

    /**
     * @OA\Post(
     *     path="/api/wallet",
     *     summary="Create a wallet for the authenticated user",
     *     tags={"Wallet & Finance"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(
     *         name="Accept",
     *         in="header",
     *         required=true,
     *         @OA\Schema(type="string", default="application/json")
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Wallet created successfully",
     *         @OA\JsonContent(ref="#/components/schemas/Wallet")
     *     ),
     *     @OA\Response(response=400, description="Wallet already exists")
     * )
     */
    public function create() {}



    /**
     * @OA\Delete(
     *     path="/api/wallet",
     *     summary="Delete user's wallet",
     *     tags={"Wallet & Finance"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(
     *         name="Accept",
     *         in="header",
     *         required=true,
     *         @OA\Schema(type="string", default="application/json")
     *     ),
     *     @OA\Response(
     *         response=204,
     *         description="Wallet deleted"
     *     ),
     *     @OA\Response(response=404, description="Wallet not found")
     * )
     */
    public function delete() {}

    /**
     * @OA\Get(
     *     path="/api/wallet/transactions",
     *     summary="Get the user's wallet transactions history",
     *     tags={"Wallet & Finance"},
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
     *             @OA\Items(ref="#/components/schemas/WalletTransaction")
     *         )
     *     )
     * )
     */
    public function transactions() {}
}
