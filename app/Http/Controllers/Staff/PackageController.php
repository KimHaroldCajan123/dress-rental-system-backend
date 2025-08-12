<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Packages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PackageController extends Controller
{
    public function createPackage (Request $request){
        $validator = Validator::make($request->all(),[
            'package_name'=>'required|string',
            'description' => 'required|max:200',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'message'=>$validator->errors(),
            ],400);
        }else{
            $package = packages::create([
                'package_name' =>$request->package_name,
                'description'=>$request->description,
                
            ]);
            $package->save();

            return response()->json([
                'message'=>'Package Created Successfully',
            ],200);
        }
    }

    public function displayPackage(){
        
    } 
    
    public function editPackageItem (Request $request,$id){
        $validatePackage = Validator::make($request->all(),[
            'package_name'=>'required|string',
            'description' => 'required|max:200',
        ],[
            'package_name.required'=>'field is required',
            'description.required'=>'field is required',

        ]);
        
        if ($validatePackage->fails()) {
        return response()->json([
            'error'=>$validatePackage->errors(),
        ],400);
        }else{
            $package = Packages::find($id);
            if (!$package) {
                return response()->json([
                    'error'=>'cant find package',
                ],404);
            }else{
                $package->package_name = $request->package_name;
                $package->description = $request->description;
                $package->save();

                return response()->json([
                    'message'=>'Edit package successfully',
                ],200);
            }
        }
        
    }
    
}