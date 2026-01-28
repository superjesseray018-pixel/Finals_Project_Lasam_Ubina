<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // If using Laravel Sanctum, create an API token
        if (method_exists($user, 'createToken')) {
            $token = $user->createToken('api-token')->plainTextToken;
            return response()->json(['user' => $user, 'token' => $token], 201);
        }

        return response()->json(['user' => $user], 201);
    }

    public function login(Request $request)
    {
        $creds = $request->validate(['email' => 'required|email','password'=>'required']);

        if (!Auth::attempt($creds)) {
            return response()->json(['message'=>'Invalid credentials'], 401);
        }

        $user = Auth::user();
        // Create token if available (Sanctum)
        if (method_exists($user, 'createToken')) {
            $token = $user->createToken('api-token')->plainTextToken;
            return response()->json(['user' => $user, 'token' => $token]);
        }

        return response()->json(['user' => $user]);
    }
}
