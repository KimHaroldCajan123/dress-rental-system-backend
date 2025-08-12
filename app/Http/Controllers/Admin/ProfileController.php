<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function editImage(Request $request){

      
        $validateImage = Validator::make($request->all(),[
            "image"=>"required|image|mimes:jpeg,png,jpg,gif|max:2048",

        ]);
        if($validateImage->fails()){
            return response()->json([
                "imageError" =>$validateImage->errors(),
            ],400);
        }else{
            
              /** @var User $user */
            $user = Auth::user();
                if ($request->hasFile('image')) {
                    $image = $request->file('image');
                    $extention = $image->getClientOriginalExtension();
                    $filename = time().".".$extention;
                    $image->move("profile/uploads/", $filename);
                    $user->image = "profile/uploads/".$filename;
                    $user->save();
                   
                }
                return response()->json([
                    "imageUser" =>"image updated Successfully",
                ],200);
        }
    }

    public function editAdminInfo(Request $request){
            /** @var User $adminEdit */
            $adminEdit = Auth::user();
            $adminEdit->name = $request->name;
            $adminEdit->email = $request->email;
            $adminEdit->number = $request->number;
            $adminEdit->address = $request->address;
            $adminEdit->save();
                       
            return response()->json([
                "message"=>'Updated Successfullty'
            ],200);
            
    }

    public function changeAdminPassword(Request $request){
        
           /** @var User $adminPassword*/ 
            $adminPassword = Auth::user();
            if (!Hash::check($request->current_password, $adminPassword->password)) {
                return response()->json([
                    'message' => 'Current Password Is Incorrect.'
                ], 401);
            }
            $adminPassword->password = Hash::make($request->password);
            $adminPassword->save();
            
            return response()->json([
                'message'=>"Password Updated Successfully",
            ],200);
         }
         
    
}