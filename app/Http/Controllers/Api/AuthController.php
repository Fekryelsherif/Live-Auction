<?php

namespace App\Http\Controllers\Api;

use App\Events\NewUserRegistered;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'phone' => $request->phone,
            'address' => $request->address,
            'profile_image' => $request->profile_image ? $request->file('profile_image')->store('public/profile_images') : 'public/profile_images/default.jfif',
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'customer'
        ]);

       // $token = $user->createToken('api-token')->plainTextToken;

        event(new NewUserRegistered($user));

        return response()->json([
            'status' => true,
            'message' => 'تم التسجيل بنجاح',
            'data' => [
                'user' => $user,
            ]
        ], 201);
    }

    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {

            return response()->json([
                'status' => false,
                'message' => 'بيانات الدخول غير صحيحة'
            ], 401);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'تم تسجيل الدخول بنجاح',
            'data' => [
                'user' => $user,
                'token' => $token
            ]
        ], 200);
    }

    public function me(Request $request)
    {
        return response()->json([
            'message' => 'بيانات المستخدم',
            'data' => $request->user()
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'تم تسجيل الخروج بنجاح'
        ], 200);
    }

    public function refresh_token(Request $request)
    {
        $user = $request->user();
        $user->tokens()->delete();

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'تم تحديث التوكن بنجاح',
            'data' => [
                'user' => $user,
                'token' => $token
            ]
        ], 200);
    }
}