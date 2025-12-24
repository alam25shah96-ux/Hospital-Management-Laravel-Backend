<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'photo' => $request->photo ?? null,
            'role_id' => $request->role_id ?? 2,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
        ]);

        return response()->json(['message' => 'User created'], 201);
    }


    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'error' => true,
                'message' => 'Email or Password is incorrect'
            ], 401);
        }

        // Custom token expiry (2 hours)
        $customExp = time() + (2 * 60 * 60);

        $token = JWTAuth::claims([
            'exp'      => $customExp,
            'username' => $user->name,
        ])->fromUser($user);

        return response()->json([
            'success' => true,
            'token' => $token,
            'user' => $user
        ], 200);
    }


    public function user()
    {
        return response()->json(auth()->user());
    }
}
