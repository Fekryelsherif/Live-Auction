<?php

namespace App\Http\Controllers\Api;

use App\Contracts\Services\ProfileServiceInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{

    protected $service;

    public function __construct(ProfileServiceInterface $service)
    {
    $this->service=$service;
    }

    public function me(Request $request)
    {
       $profile = $this->service->profile($request->user()->id);
       return response()->json(['message' => 'Profile retrieved successfully', 'data' => $profile], 200);
    }

    public function update(Request $request)
    {
         $validated = $request->validate([
            'fname' => 'sometimes|string|max:255',
            'lname' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $request->user()->id,
            'password' => 'sometimes|string|min:6|confirmed',
            'password_confirmation' => 'sometimes|string|min:6',
            'phone' => 'sometimes|string|max:20',
            'address' => 'sometimes|string|max:255',
            'profile_image' => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        $profile = $this->service->update(
            $request->user()->id,
            $validated
        );
        return response()->json(['message' => 'Profile updated successfully', 'data' => $profile], 200);
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $Password = $this->service->changePassword(
            $request->user()->id,
            [
                'old_password' => $request->current_password,
                'new_password' => $request->password,
            ]

        );
        return response()->json(
            ['message' => 'Password changed successfully', 'data' => $Password],
            200
        );
    }

}