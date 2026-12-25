<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Live Auction API',
    description: 'Timed auctions with wallet entry fees, bidding, Paymob payments, and scheduled closing/refunds.',
    contact: new OA\Contact(name: 'Ahmed Fekry', url: 'https://github.com/Fekryelsherif')
)]
#[OA\Server(url: '/', description: 'Configured API server')]
#[OA\SecurityScheme(securityScheme: 'sanctumAuth', type: 'http', scheme: 'bearer', bearerFormat: 'Sanctum')]
class SwaggerInfo {}
