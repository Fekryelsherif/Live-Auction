<?php

namespace App\Swagger\Endpoints;

/**
 * @OA\Tag(
 *     name="Payments",
 *     description="Payments processing, Deposits, Withdrawals, Transfers"
 * )
 */
class PaymentEndpoints
{
    /**
     * @OA\Post(
     *     path="/api/payments/deposit",
     *     summary="Deposit funds into user wallet",
     *     tags={"Payments"},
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
     *             required={"amount", "payment_method"},
     *             @OA\Property(property="amount", type="number", example=100.00),
     *             @OA\Property(property="payment_method", type="string", format="enum", example="card")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Deposit successful",
     *         @OA\JsonContent(ref="#/components/schemas/Payment")
     *     )
     * )
     */
    public function deposit() {}

    /**
     * @OA\Get(
     *     path="/api/payments/{payment}",
     *     summary="Get own payment status (webhook is the source of truth)",
     *     tags={"Payments"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(name="payment", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Payment status"),
     *     @OA\Response(response=404, description="Payment not found or not owned by the caller")
     * )
     */
    public function show() {}

    // /**
    //  * @OA\Post(
    //  *     path="/api/payments/withdraw",
    //  *     summary="Withdraw funds from user wallet",
    //  *     tags={"Payments"},
    //  *     security={{"sanctumAuth":{}}},
    //  *     @OA\Parameter(
    //  *         name="Accept",
    //  *         in="header",
    //  *         required=true,
    //  *         @OA\Schema(type="string", default="application/json")
    //  *     ),
    //  *     @OA\RequestBody(
    //  *         required=true,
    //  *         @OA\JsonContent(
    //  *             type="object",
    //  *             required={"amount"},
    //  *             @OA\Property(property="amount", type="number", example=50.00)
    //  *         )
    //  *     ),
    //  *     @OA\Response(
    //  *         response=200,
    //  *         description="Withdrawal requested successfully",
    //  *         @OA\JsonContent(ref="#/components/schemas/Payment")
    //  *     ),
    //  *     @OA\Response(response=400, description="Insufficient balance")
    //  * )
    //  */
    // public function withdraw() {}

    /**
     * @OA\Post(
     *     path="/api/payments/transfer",
     *     summary="Transfer funds to another user",
     *     tags={"Payments"},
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
     *             required={"amount", "recipient_id"},
     *             @OA\Property(property="amount", type="number", example=50.00),
     *             @OA\Property(property="receiver_id", type="integer", example=2)
     *         )
     *     ),
     *     @OA\Response(response=200, description="Transfer successful"),
     *     @OA\Response(response=400, description="Insufficient balance or invalid recipient")
     * )
     */
    public function transfer() {}

    // /**
    //  * @OA\Post(
    //  *     path="/api/payments/refund",
    //  *     summary="Refund a payment or transaction",
    //  *     tags={"Payments"},
    //  *     security={{"sanctumAuth":{}}},
    //  *     @OA\Parameter(
    //  *         name="Accept",
    //  *         in="header",
    //  *         required=true,
    //  *         @OA\Schema(type="string", default="application/json")
    //  *     ),
    //  *     @OA\RequestBody(
    //  *         required=true,
    //  *         @OA\JsonContent(
    //  *             type="object",
    //  *             required={"transaction_id"},
    //  *             @OA\Property(property="transaction_id", type="string", example="txn_123")
    //  *         )
    //  *     ),
    //  *     @OA\Response(response=200, description="Refund processed successfully")
    //  * )
    //  */
    // public function refund() {}

   /**
 * @OA\Post(
 *     path="/api/auctions/{id}/pay",
 *     summary="Pay for an auction you won",
 *     tags={"Payments"},
 *     security={{"sanctumAuth":{}}},
 *
 *     @OA\Parameter(
 *         name="id",
 *         in="path",
 *         required=true,
 *         description="Auction ID",
 *         @OA\Schema(type="integer", example=1)
 *     ),
 *
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"payment_method"},
 *             @OA\Property(
 *                 property="payment_method",
 *                 type="string",
 *                 enum={"card","wallet"},
 *                 example="card"
 *             )
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=200,
 *         description="Payment session created",
 *         @OA\JsonContent(
 *             @OA\Property(property="type", type="string", example="iframe"),
 *             @OA\Property(property="url", type="string", example="https://accept.paymob.com/..."),
 *             @OA\Property(property="payment_id", type="integer", example=10)
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=400,
 *         description="Business logic error"
 *     )
 * )
 */
    public function payAuction() {}
}
