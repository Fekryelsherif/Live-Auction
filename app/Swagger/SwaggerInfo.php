<?php

namespace App\Swagger;

/**
 * @OA\OpenApi(
 *     @OA\Info(
 *         title="Live Auction API",
 *         version="1.0.0",
 *         description="Timed auctions with wallet entry fees, bidding, Paymob payments, and scheduled closing/refunds.",
 *         @OA\Contact(
 *             name="Ahmed Fekry",
 *             url="https://github.com/Fekryelsherif"
 *         )
 *     ),
 *     @OA\Server(
 *         url=L5_SWAGGER_CONST_HOST,
 *         description="Configured API server"
 *     )
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="sanctumAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="Sanctum"
 * )
 */
class SwaggerInfo {}
