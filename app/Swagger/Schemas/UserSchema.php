<?php

namespace App\Swagger\Schemas;

/**
 * @OA\Schema(
 *     schema="User",
 *     type="object",
 *     title="User",
 *     description="User model",
 *     required={"fname", "email", "phone"}
 * )
 */
class UserSchema
{
    /**
     * @OA\Property(property="id", type="integer", example=1)
     */
    public $id;

    /**
     * @OA\Property(property="fname", type="string", example="John")
     */
    public $fname;

    /**
     * @OA\Property(property="lname", type="string", example="Doe", nullable=true)
     */
    public $lname;

    /**
     * @OA\Property(property="phone", type="string", example="+1234567890")
     */
    public $phone;

    /**
     * @OA\Property(property="email", type="string", format="email", example="demo1@example.test")
     */
    public $email;

    /**
     * @OA\Property(property="address", type="string", example="123 Main St", nullable=true)
     */
    public $address;

    /**
     * @OA\Property(property="profile_image", type="string", example="https://example.com/profile.jpg", nullable=true)
     */
    public $profile_image;

    /**
     * @OA\Property(property="role", type="string", example="customer", enum={"admin", "customer"})
     */
    public $role;

    /**
     * @OA\Property(property="created_at", type="string", format="date-time", example="2026-12-22 12:00:00")
     */
    public $created_at;

    /**
     * @OA\Property(property="updated_at", type="string", format="date-time", example="2026-12-22 12:00:00")
     */
    public $updated_at;
}
