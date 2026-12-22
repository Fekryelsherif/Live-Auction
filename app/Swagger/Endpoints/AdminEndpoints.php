<?php

namespace App\Swagger\Endpoints;

/**
 * @OA\Tag(
 *     name="Admin & Customer Management",
 *     description="Admin Dashboard and User Management Operations"
 * )
 */
class AdminEndpoints
{
    /**
     * @OA\Get(
     *     path="/api/admin/dashboard",
     *     summary="Get admin dashboard statistics",
     *     tags={"Admin & Customer Management"},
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
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="total_users", type="integer", example=100),
     *             @OA\Property(property="total_revenue", type="number", example=50000.00),
     *             @OA\Property(property="active_auctions", type="integer", example=10)
     *         )
     *     ),
     *     @OA\Response(response=403, description="Forbidden - Admins only")
     * )
     */
    public function dashboard() {}

    /**
     * @OA\Get(
     *     path="/api/admin/users",
     *     summary="Get list of users",
     *     tags={"Admin & Customer Management"},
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
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/AdminUser")
     *         )
     *     )
     * )
     */
    public function index() {}

   /**
 * @OA\Post(
 *     path="/api/admin/users",
 *     summary="Create a new user (Admin)",
 *     tags={"Admin & Customer Management"},
 *     security={{"sanctumAuth":{}}},
 *
 *     @OA\Parameter(
 *         name="Accept",
 *         in="header",
 *         required=true,
 *         @OA\Schema(type="string", default="application/json")
 *     ),
 *
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\MediaType(
 *             mediaType="multipart/form-data",
 *             @OA\Schema(
 *                 type="object",
 *                 required={"fname","lname","email","password","password_confirmation"},
 *
 *                 @OA\Property(property="fname", type="string", example="Ahmed"),
 *                 @OA\Property(property="lname", type="string", example="fekry"),
 *                 @OA\Property(property="email", type="string", format="email", example="demo1@example.test"),
 *
 *                 @OA\Property(property="password", type="string", format="password", example="ChangeMe@123"),
 *                 @OA\Property(property="password_confirmation", type="string", format="password", example="ChangeMe@123"),
 *
 *                 @OA\Property(property="phone", type="string", example="+201000000001"),
 *                 @OA\Property(property="address", type="string", example="cairo"),
 *
 *                 @OA\Property(property="profile_image", type="string", format="binary")
 *             )
 *         )
 *     ),
 *
 *     @OA\Response(response=201, description="User created"),
 *     @OA\Response(response=422, description="Validation Errors")
 * )
 */
public function store() {}
    /**
     * @OA\Get(
     *     path="/api/admin/users/{id}",
     *     summary="Show user details",
     *     tags={"Admin & Customer Management"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="Accept",
     *         in="header",
     *         required=true,
     *         @OA\Schema(type="string", default="application/json")
     *     ),
     *     @OA\Response(response=200, description="Success", @OA\JsonContent(ref="#/components/schemas/AdminUser")),
     *     @OA\Response(response=404, description="User not found")
     * )
     */
    public function show() {}


    /**
     * @OA\Delete(
     *     path="/api/admin/users/{id}",
     *     summary="Delete a user",
     *     tags={"Admin & Customer Management"},
     *     security={{"sanctumAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="Accept",
     *         in="header",
     *         required=true,
     *         @OA\Schema(type="string", default="application/json")
     *     ),
     *     @OA\Response(response=204, description="User deleted"),
     *     @OA\Response(response=404, description="User not found")
     * )
     */
    public function destroy() {}
}