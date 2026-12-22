<?php

namespace App\Swagger\Schemas;

/**
 * @OA\Schema(
 *     schema="LoginRequest",
 *     type="object",
 *     title="Login Request",
 *     required={"email", "password"}
 * )
 */
class LoginRequestSchema
{
    /**
     * @OA\Property(property="email", type="string", format="email", example="demo1@auction.test")
     */
    public $email;

    /**
     * @OA\Property(property="password", type="string", format="password", example="Demo@Auction2026!")
     */
    public $password;
}
