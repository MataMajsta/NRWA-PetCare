<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistrationRequest;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Index
    public function index() {
        if(Auth::user()->uloga != 'admin')return 'Nemate pristup!';
        $podaci = User::get();
        return response()->json($podaci, 200);
    }

    // Login
    public function login(LoginRequest $request) 
    {
        $token = auth()->attempt($request->validated());
        if($token) {
            $user = Auth::user();
            return $this->responseWithToken($token, $user);
        } else {
            return response()->json([
                'status' => 'failed',
                'message' => 'Invalid credentials' 
            ], 401);
        }
    }

    //Register
    public function register(Request $request) 
    {
        $user = User::create([
            'ime' => $request->ime,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'uloga' => 'korisnik'
        ]);
        if ($user) {
            $token = auth()->login($user);
            return $this->responseWithToken($token, $user);
        } else { 
            return response()->json([
                'status' => 'failed',
                'message' => 'An error occured while trying to create user' 
            ], 500);
        }
    }

    // Return JWT token
    public function responseWithToken($token, $user)
    {
        return response()->json([
            'status' => 'success',
            'user' => $user,
            'access_token' => $token,
            'type' => 'bearer'
        ])->withCookie(cookie('jwt', $token, minutes:60*24));
    }

    public function logout() 
    {
        Auth::logout();
        return response()->json([
            'status' => 'success',
            'message' => 'User has been logged out successfully'
        ]);
    }

    //getuserr
    public function getuser(Request $request){
        return Auth::user();
    }
}
