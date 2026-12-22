<?php

namespace App\Swagger\Endpoints\Updates;

use OpenApi\Annotations as OA;

/**
 * @OA\Tag(
 *     name="Admin & Customer Management (Updates)",
 *     description="Admin User Management Update Operations"
 * )
 */
class UpdateAdminUserEndpoint
{
    /**
     * @OA\Post(
     *     path="/api/admin/users/{id}",
     *     operationId="updateAdminUser",
     *     summary="Update user details (Admin)",
     *     tags={"Admin & Customer Management (Updates)"},
     *     security={{"sanctumAuth":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="User ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *
     *     @OA\RequestBody(
     *         required=false,
     *         @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(
     *                 type="object",
     *                 @OA\Property(property="fname",               type="string", example="Ahmed"),
     *                 @OA\Property(property="lname",               type="string", example="Fekry"),
     *                 @OA\Property(property="email",               type="string", format="email", example="demo1@example.test"),
     *                 @OA\Property(property="password",            type="string", format="password", example="ChangeMe@123"),
     *                 @OA\Property(property="password_confirmation", type="string", format="password", example="ChangeMe@123"),
     *                 @OA\Property(property="phone",               type="string", example="+20123456789"),
     *                 @OA\Property(property="address",             type="string", example="Cairo"),
     *                 @OA\Property(property="profile_image",       type="string", format="binary", nullable=true)
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(response=200, description="User updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="تم تحديث المستخدم بنجاح"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=404, description="User not found"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function updateAdminUser() {}
}
