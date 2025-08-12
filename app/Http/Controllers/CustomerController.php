<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    public function createCustomer(Request $request){
            $customer = Customer::create([
                'fullname'=>$request->fullname,
                'email'=>$request->email,
                'phone'=>$request->phone,
                'address'=>$request->address,
            ]);
             $customer->save();

             return response()->json([
                'message'=>'customer created',
             ],200);
            
        
    }
    public function displayCustomer(){
        $displayCustomer = Customer::where('status', 'active')->orderBy('fullname','desc')->get();
        return response()->json([
            'message'=>$displayCustomer,
        ],200);
    }


    public function updateCustomer (Request $request, $id){
         $customer = Customer::find($id);
         if(!$customer){
            return response()->json([
                'message'=>'customer not fount',
            ],401);
         }else{
            $customer->fullname = $request->fullname;
            $customer->email = $request->email;
            $customer->phone = $request->phone;
            $customer->address = $request->address;
            $customer->save();
            
            return response()->json([
                'message' => 'successfully update',
            ],200);
         }
    }

    public function archiveCustomer($id){
        $customer = Customer::find($id);
        if (!$customer) {
         return response()->json(['message' => 'cant find customer'],404);
        }

        $customer->update(['status' => 'inactive']);

        return response()->json(['message' => 'archive successfully'],200);

    }

    public function getInactiveCustomer(){
        $customer = Customer::where('status' , 'inactive')->orderBy('fullname','desc')->get();
        return response()->json($customer,200);

    }

    public function restoreCustomer($id){
    $customer = Customer::find($id);
    if (!$customer) {
        return response()->json(['message'=>'cant find customer'],404);

    }
    $customer->update(['status' => 'active']);

    return response()->json(['message' => 'customer restore successfully'],200);

    }
}