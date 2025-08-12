<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\UserVerification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;


class LoginController extends Controller
{
    public function loginUser(Request $request)
    {
        $validateUserLogin = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);
    
        if ($validateUserLogin->fails()) {
            return response()->json([
                'errors' => $validateUserLogin->errors(),
            ], 400);
        }
    
        $user = User::where('email', $request->email)->first();
    
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'invalidUser' => 'Invalid Credentials',
            ], 401);
        }
    
        if (!$user->hasVerifiedEmail()) {
            Mail::mailer('smtp')->to($user->email)->send(new UserVerification($user));
            return response()->json([
                'error' => 'Please verify your email first',
            ], 403);    
        }
        $token = $user->createToken('UserAccess')->plainTextToken;
    
        return response()->json([
            'token' => $token,
            'type' => $user->type,
            'message' => 'Login Successfully',
        ], 200);
    }
    

    public function logout(Request $request){
        $request->user()->tokens()->delete();
        
        return response()->json([
            "message"=>"Logout Successfully",
        ],200);
    }
}