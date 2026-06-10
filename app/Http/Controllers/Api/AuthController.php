<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // Register
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6'
        ]);

        if($validator->fails()){
            return response()->json([
                'status'=>false,
                'errors'=>$validator->errors()
            ],422);
        }

        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password)
        ]);

        $token = $user->createToken('API TOKEN')->plainTextToken;

        return response()->json([
            'status'=>true,
            'message'=>'Register Successfully',
            'token'=>$token,
            'user'=>$user
        ]);
    }

    // Login
    public function login(Request $request)
    {
        $user = User::where('email',$request->email)->first();

        if(!$user || !Hash::check($request->password,$user->password))
        {
            return response()->json([
                'status'=>false,
                'message'=>'Invalid Credentials'
            ],401);
        }

        $token = $user->createToken('API TOKEN')->plainTextToken;

        return response()->json([
            'status'=>true,
            'message'=>'Login Successfully',
            'token'=>$token,
            'user'=>$user
        ]);
    }

    // Profile
    public function profile(Request $request)
    {
        return response()->json([
            'status'=>true,
            'user'=>$request->user()
        ]);
    }

    // Logout
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status'=>true,
            'message'=>'Logout Successfully'
        ]);
    }
}