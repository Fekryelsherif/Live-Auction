<?php

namespace App\Swagger\Schemas;

/**
 * @OA\Schema(
 *     schema="AdminUser",
 *     type="object",
 *     title="Admin User",
 *     description="User model tailored for Admin response"
 * )
 */
class AdminUserSchema
{
   

    /**
     * @OA\Property(property="fname", type="string", example="John")
     */
    public $fname;

    /**
     * @OA\Property(property="lname", type="string", example="John")
     */
    public $lname;

    /**
     * @OA\Property(property="email", type="string", format="email", example="demo1@example.test")
     */
    public $email;


    


}