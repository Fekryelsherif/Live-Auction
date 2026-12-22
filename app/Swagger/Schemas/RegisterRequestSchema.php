<?php

namespace App\Swagger\Schemas;

/**
 * @OA\Schema(
 *     schema="RegisterRequest",
 *     type="object",
 *     title="Register Request",
 *     required={"fname", "email", "phone", "password", "password_confirmation"}
 * )
 */
class RegisterRequestSchema
{
    /**
     * @OA\Property(property="fname", type="string", example="ahmed")
     */
    public $fname;

    /**
     * @OA\Property(property="lname", type="string", example="bakry", nullable=true)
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
     * @OA\Property(property="password", type="password", format="password", example="ChangeMe@123")
     */
    public $password;

    /**
     * @OA\Property(property="password_confirmation", type="password", format="password", example="ChangeMe@123")
     */
    public $password_confirmation;

    /**
     * @OA\Property(property="profile_image", type="string", format="image", example="http//example.com")
     */
    public $profile_image;


}