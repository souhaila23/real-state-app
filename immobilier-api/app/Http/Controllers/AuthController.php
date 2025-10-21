<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:admin,agent,client',
        ]);

        try {
            $user = User::create([
                'name' => $request->name,
                'email'=> $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
            ]);
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json(['status'=>true,'user'=>$user,'token'=>$token], 201);
        } catch (\Throwable $e) {
            return response()->json(['status'=>false,'message'=>'Registration failed','error'=>$e->getMessage()], 500);
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'=>'required|email',
            'password'=>'required|string'
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages(['email'=>['Invalid credentials']]);
        }
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json(['status'=>true,'user'=>$user,'token'=>$token]);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['status'=>true,'message'=>'Logged out']);
    }
}