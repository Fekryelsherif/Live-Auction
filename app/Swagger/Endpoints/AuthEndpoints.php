<?php

namespace App\Swagger\Endpoints;

/**
 * @OA\Tag(
 *     name="Authentication",
 *     description="Authentication Endpoints (Log in, Register, Token Management)"
 * )
 */
class AuthEndpoints
{
   /**
 * @OA\Post(
 *     path="/api/auth/register",
 *     summary="Register a new user",
 *     tags={"Authentication"},
 *
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\MediaType(
 *             mediaType="multipart/form-data",
 *             @OA\Schema(
 *                 type="object",
 *                 required={"fname","lname","email","password","password_confirmation","address","phone"},
 *
 *                 @OA\Property(property="fname", type="string", example="Ahmed"),
 *                 @OA\Property(property="lname", type="string", example="fekry"),
 *                 @OA\Property(property="email", type="email", example="demo1@example.test"),
 *                 @OA\Property(property="password", type="string", format="password", example="ChangeMe@123"),
 *                 @OA\Property(property="password_confirmation", type="string", format="password", example="ChangeMe@123"),
 *                 @OA\Property(property="phone", type="string", example="+201000000001"),
 *                 @OA\Property(property="address", type="string", example="cairo"),
 *                 @OA\Property(property="profile_image", type="string", format="binary")
 *             )
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=201,
 *         description="Successfully registered",
 *         @OA\JsonContent(ref="#/components/schemas/AuthResponse")
 *     ),
 *
 *     @OA\Response(response=422, description="Validation Errors")
 * )
 */
public function register(){}
    /**
     * @OA\Post(
     *     path="/api/auth/login",
     *     summary="Authenticate user and get token",
     *     tags={"Authentication"},
     *     @OA\Parameter(
     *         name="Accept",
     *         in="header",
     *         required=true,
     *         @OA\Schema(type="string", default="application/json")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/LoginRequest")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successfully logged in",
     *         @OA\JsonContent(ref="#/components/schemas/AuthResponse")
     *     ),
     *     @OA\Response(response=401, description="Unauthorized or Invalid Credentials")
     * )
     */
    public function login() {}

    /**
     * @OA\Get(
     *     path="/api/auth/me",
     *     summary="Get the authenticated user details",
     *     tags={"Authentication"},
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
     *         @OA\JsonContent(ref="#/components/schemas/User")
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function me() {}

    /**
     * @OA\Post(
     *     path="/api/auth/logout",
     *     summary="Log out the current user and revoke their token",
     *     tags={"Authentication"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(
     *         name="Accept",
     *         in="header",
     *         required=true,
     *         @OA\Schema(type="string", default="application/json")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successfully logged out"
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function logout() {}

    /**
     * @OA\Post(
     *     path="/api/auth/refresh-token",
     *     summary="Refresh user's access token",
     *     tags={"Authentication"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(
     *         name="Accept",
     *         in="header",
     *         required=true,
     *         @OA\Schema(type="string", default="application/json")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Token refreshed successfully",
     *         @OA\JsonContent(ref="#/components/schemas/AuthResponse")
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function refresh_token() {}
}