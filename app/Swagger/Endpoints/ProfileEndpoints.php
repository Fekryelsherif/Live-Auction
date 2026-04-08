<?php

namespace App\Swagger\Endpoints;

/**
 * @OA\Tag(
 *     name="Profile & Settings",
 *     description="User Profile Management (Details, Update, Password)"
 * )
 */
class ProfileEndpoints
{
    /**
     * @OA\Get(
     *     path="/api/profile",
     *     summary="Get the authenticated user's profile details",
     *     tags={"Profile & Settings"},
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

}