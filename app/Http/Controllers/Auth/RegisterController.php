<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function registerUser(Request $request){
      
            $image = $request->file('image');
            $extension = $image->getClientOriginalExtension();
            $filename = time() . "." . $extension;
            $image->move(public_path('profile/uploads'), $filename);

                $registerUsers = User::create([
                    'name'=>$request->name,
                    'email'=>$request->email,
                    'type'=>'staff',
                    'number'=>$request->number,
                    'address'=>$request->address,
                    'image' => 'profile/uploads/' . $filename,
                    'password'=> Hash::make( $request->password),
                ]);
           
                $token = $registerUsers->createToken('UserAccess')->plainTextToken;
    
                return response()->json([
                    "token"=>$token,
                    "message"=> " Register Successfully",
                    
                 ],200);
    }
    public function updateStaff(Request $request, $id){
        $staff = User::find($id);
        if (!$staff) {
            return response()->json([
                'staffNotFound' => "Staff Not Found",
            ], 404);
        }
        $staff->name = $request->name;
        $staff->email = $request->email;
        $staff->number = $request->number;
        $staff->address = $request->address;
    
        if ($request->has('password') && $request->password) {
            $staff->password = Hash::make($request->password);
        }
    
        if ($request->hasFile('image')) {
            $oldImagePath = $staff->image;
            if (File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }
    
            $image = $request->file('image');
            $extension = $image->getClientOriginalExtension();
            $filename = time().".". $extension;
            $image->move('profile/uploads', $filename);
            $staff->image = 'profile/uploads/'. $filename;

        }
        $staff->save();
        
        return response()->json([
            "message" => "Staff Updated Successfully",
        ], 200);
    }
    


    public function deleteStaff($id){
         
            $staff = User::find($id);
            
            if (!$staff) {
                return response()->json(['message' => 'Staff not found'], 404);
            }
            
            $staff->delete();
            
            return response()->json(['message' => 'Staff archive successfully'], 200);
        
    }

    public function trashUser(){
         $getUser = User::onlyTrashed()->get();

         
    return response()->json($getUser, 200);
    }

    public function restoreStaff($id){
      $restore = User::onlyTrashed()->find($id);

      if (!$restore) {
        return response()->json('cant restore staff', 404);
      }

      $restore->restore();
      return response()->json(['message' => 'Staff restored successfully'], 200);

    }
}