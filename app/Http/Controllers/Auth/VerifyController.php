<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class VerifyController extends Controller
{
    public function verify($user_id, Request $request)
    {
        if (!$request->hasValidSignature()) {
            return response()->json('Invalid URL', 401);
        }
    
        $user = User::find($user_id);
    
        if (!$user) {
            return response()->json('User not found', 404);
        }
    
        if ($user->hasVerifiedEmail()) {
            return response()->json('Email already verified', 400);
        }
    
        $user->markEmailAsVerified();
            
        return response()->json('Email successfully verified', 200);
    }
    
}