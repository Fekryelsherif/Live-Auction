<?php

namespace App\Swagger\Endpoints;

/**
 * @OA\Tag(
 *     name="Payments",
 *     description="Handling deposits and auction payments via Paymob Webhook"
 * )
 */
class WebhookEndpoints {
/**
 * @OA\Post(
 *     path="/api/payments/webhook",
 *     summary="Handle Paymob webhook (deposit & auction)",
 *     tags={"Payments"},
 *
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             type="object",
 *             @OA\Property(
 *                 property="obj",
 *                 type="object",
 *                 @OA\Property(property="success", type="boolean", example=true),
 *                 @OA\Property(
 *                     property="payment",
 *                     type="object",
 *                     required={"order_id"},
 *                     @OA\Property(property="id", type="integer", example=9),
 *                     @OA\Property(property="order_id", type="integer", example=499497812)
 *                 )
 *             )
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=200,
 *         description="Webhook handled (success or ignored)",
 *         @OA\JsonContent(
 *             oneOf={
 *                 @OA\Schema(
 *                     @OA\Property(property="status", type="string", example="ok")
 *                 ),
 *                 @OA\Schema(
 *                     @OA\Property(property="status", type="string", example="تم الدفع بالفعل")
 *                 ),
 *                 @OA\Schema(
 *                     @OA\Property(property="status", type="string", example="تجاهل - بيانات غير كاملة أو فشل الدفع")
 *                 ),
 *                 @OA\Schema(
 *                     @OA\Property(property="status", type="string", example="تجاهل - الدفع غير مسجل في النظام")
 *                 )
 *             }
 *         )
 *     )
 * )
 */


  public function webhook(){}
}
