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
     * @OA\Property(property="email", type="string", format="email", example="user@example.com")
     */
    public $email;

    /**
     * @OA\Property(property="password", type="string", format="password", example="password123")
     */
    public $password;
}
