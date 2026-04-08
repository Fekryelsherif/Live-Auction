<?php

namespace App\Swagger;

/**
 * @OA\OpenApi(
 *     @OA\Info(
 *         title="Auction System API",
 *         version="1.0.0"
 *     ),
 *
 *     @OA\Server(
 *         url=L5_SWAGGER_CONST_HOST,
 *         description="Dynamic Server (from APP_URL)"
 *     )
 * )
 *
 *  @OA\SecurityScheme(
*    securityScheme="sanctumAuth",
*     type="http",
*     scheme="bearer",
*     bearerFormat="sanctum"
*  )
 */
class SwaggerInfo {}
