<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Register
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role'     => 'sometimes|in:admin,customer',
        ]);


        $user  = User::create($validated);
        $token = $user->createToken('auth_token')->plainTextToken;


        return response()->json([
            'user'         => new UserResource($user),
            'access_token' => $token,
            'token_type'   => 'Bearer',
        ], 201);
    }


    // Login
    public function login(Request $request)
    {
        $request->validate([
            'credential' => 'required|string',
            'password'   => 'required',
        ]);

        $credential = $request->input('credential');
        $password   = $request->input('password');
        
        // Try to find user by email or name
        $user = User::where('email', $credential)
                    ->orWhere('name', $credential)
                    ->first();
        
        // User not found
        if (!$user) {
            return response()->json([
                'message' => 'Akun tidak ditemukan dengan email atau nama tersebut.'
            ], 401);
        }
        
        // Password incorrect
        if (!Auth::attempt(['email' => $user->email, 'password' => $password])) {
            return response()->json([
                'message' => 'Password yang Anda masukkan salah.'
            ], 401);
        }

        $user  = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user'         => new UserResource($user),
            'access_token' => $token,
            'token_type'   => 'Bearer',
        ]);
    }


    // Logout
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out']);
    }


    // Me
    public function me(Request $request)
    {
        return new UserResource($request->user());
    }
}
