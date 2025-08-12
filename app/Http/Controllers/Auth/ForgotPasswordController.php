<?php

namespace App\Http\Controllers\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\ForgotPassword;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;


class ForgotPasswordController extends Controller
{
  public function resetPassword(Request $request)
  {
      $forgotValidator = Validator::make($request->all(), [
          'email' => "required|email",
      ]);
  
      if ($forgotValidator->fails()) {
          return response()->json([
              "error" => $forgotValidator->errors(),
          ], 400);
      }
  
      $forgotUser = User::where('email', $request->email)->first();
  
      if (!$forgotUser) {
          return response()->json([
              'error' => 'User not found',
          ], 404);
      }
  
      // Generate a new password
      $newPassword = Str::random(8);
      $forgotUser->password = Hash::make($newPassword);
      $forgotUser->save();
  
      // Send email with new password
      Mail::to($request->email)->send(new ForgotPassword($request->email, $newPassword));
  
      return response()->json([
          'message' => 'Password reset successfully. Check your email for the new password.',
      ], 200);
  }
}