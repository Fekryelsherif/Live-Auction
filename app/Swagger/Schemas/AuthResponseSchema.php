<?php

namespace App\Swagger\Schemas;

/**
 * @OA\Schema(
 *     schema="AuthResponse",
 *     type="object",
 *     title="Auth Response"
 * )
 */
class AuthResponseSchema
{
    /**
     * @OA\Property(property="token", type="string", example="1|asdfghjklqwertyuiop")
     */
    public $token;

    /**
     * @OA\Property(property="user", ref="#/components/schemas/User")
     */
    public $user;
}
