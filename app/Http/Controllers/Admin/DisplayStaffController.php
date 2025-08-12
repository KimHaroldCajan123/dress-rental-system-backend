<?php

namespace App\Http\Controllers\Admin;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DisplayStaffController extends Controller
{
    public function display(){
        $staff = User::where('type','=', 'staff')->orderByDesc('created_at')->get();
     
        return response()->json([
            'message'=>$staff,
        ],200);
    }
  
}