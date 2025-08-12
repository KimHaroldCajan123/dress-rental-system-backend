<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StaffProfileController extends Controller
{
    public function editStaffInfo( Request $request){
        $validateRequest = Validator::make($request->all(),[
            'name'=> "string|required",
            "email" => "required|email|unique:users",
        ]);
        if ($validateRequest->fails()) {
            return response()->json([
                "message" => $validateRequest->errors(),
            ],400);
        }else{
                 /** @var User $staffEdit */
                 $staffEdit = Auth::user();
                 $staffEdit->name = $request->name;
                 $staffEdit->email = $request->email;
                 $staffEdit->save();
                            
                 return response()->json([
                     "message"=>'Updated Successfullty'
                 ],200);

        }
    }
    public function changePassword(Request $request){
        $validator = Validator::make($request->all(),[
            'current_password' =>"required",
            "password"=>"required",
            "confirm_password"=>"required|same:password",
        ]);
        if($validator->fails()){
            return response()->json([
                    'message'=> $validator->errors()
                ],400 );
        };
        
        /** @var User $staffPassword */
        $staffPassword = Auth::user();
        if (!Hash::check($request->current_password , $staffPassword->password)) {
            return response()->json([
                'message' => 'Current Password Is Incorrect.'
            ], 401);
        }else{
            $staffPassword->password = Hash::make($request->password);
            $staffPassword->save();
            return response()->json([
                'message'=>"Password Updated Successfully",
            ],200);
        }
    }
}