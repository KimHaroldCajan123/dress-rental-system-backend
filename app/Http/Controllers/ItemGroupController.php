<?php

namespace App\Http\Controllers;

use App\Models\ItemGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ItemGroupController extends Controller
{
    public function create(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'group_name' => 'required|unique:item_groups,group_name',
        ]);
    
        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()], 400);
        }
    
        $itemGroup = ItemGroup::create([
            'group_name' => $request->group_name,
        ]);
    
        return response()->json(['success' => true, 'data' => $itemGroup], 201);
    }
    

    public function read (){
        $category = ItemGroup::all();
        return response()->json($category,200);
    }

    public function getCategoryWithItems(){
        $category = ItemGroup::with('item.history')->get();

        return response()->json($category,200);
    }


    public function updateCategory( Request $request,$id ){
        $category = ItemGroup::find($id);

        if (!$category) {
            return response()->json('error fount cant find Category',404);
        }

        $category->update(['group_name' => $request->group_name]);

        return response()->json('update category successfully',200);
    }
}