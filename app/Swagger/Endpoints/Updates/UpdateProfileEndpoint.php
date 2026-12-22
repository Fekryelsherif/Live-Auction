<?php

namespace App\Swagger\Endpoints\Updates;

use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Profile & Settings (Updates)",
 *     description="User Profile Management (Update Operations)"
 * )
 */
class UpdateProfileEndpoint
{
    /**
     * @OA\Post(
     *     path="/api/profile",
     *     operationId="updateProfile",
     *     summary="Update user profile (NO ID in body)",
     *     tags={"Profile & Settings (Updates)"},
     *     security={{"sanctumAuth":{}}},
     *
     *     @OA\RequestBody(
     *         required=false,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 type="object",
     *                 @OA\Property(property="fname",         type="string", example="Ahmed"),
     *                 @OA\Property(property="lname",         type="string", example="Fekry"),
     *                 @OA\Property(property="phone",         type="string", example="+20123456789"),
     *                 @OA\Property(property="address",       type="string", example="Cairo"),
     *                 @OA\Property(property="password",      type="string", format="password", example="ChangeMe@456"),
     *                 @OA\Property(property="password_confirmation", type="string", format="password", example="ChangeMe@456"),
     *                 @OA\Property(property="profile_image", type="string", format="binary", nullable=true),
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(response=200, description="Profile updated successfully"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function updateProfile() {}


}
