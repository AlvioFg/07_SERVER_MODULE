<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
           'full_name' => 'required',
            'bio' => 'required|max:100',
            'username' => 'required|min:3|unique:users|regex:/^[a-zA-Z0-9_.]*$/',
            'password' => 'required|min:6',
            'is_private' => 'nullable|boolean'
        ]);

        $user = User::create($request->only(
           'full_name',
           'bio',
           'username',
           'password',
           'is_private'
        ));

        $token = $user->createToken('register')->plainTextToken;

        return response()->json([
           'message' => 'Register success',
           'token' => $token,
            'user' => $user
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
           'username' => 'required',
           'password' => 'required'
        ]);

        if(!Auth::attempt(['username' => $request->username, 'password' => $request->password])){
            return response()->json([
                'message' => 'Wrong password or username'
            ]);
        }


        $user = Auth::user();
        $token = $user->createToken('login')->plainTextToken;

        return response()->json([
           'message' => 'Login success',
           'token' => $token,
            'user' => $user
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();

    }
}
