<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Items;
use App\Models\ItemHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ItemController extends Controller
{
    public function createItems(Request $request)
    {
        $image = $request->file('image');
        $extention = $image->getClientOriginalExtension();
        $filename = time() . "." . $extention;
        $image->move(public_path('profile/items'), $filename);


        $item = Items::create([
            'item_name' => $request->item_name,
            'rental_price' => $request->rental_price,
            'group_id'=>$request->group_id,
            'image' => 'profile/items/' . $filename,
            'available_quantity' => $request->available_quantity,
           'capital_price' => $request->rental_price * $request->available_quantity,
        ]);
        ItemHistory::create([
            'item_id' => $item->item_id,
            'type' => 'in',
            'balance' => $request->available_quantity,
            'quantity' => $request->available_quantity,
            'new_balance' => $request->available_quantity,
        ]);
        return response()->json([
            'message' => 'Item Created Successfully.',
        ], 200);
    }

    public function displayItems()
    {
        $items = Items::with('history','itemGroup')->orderBy('item_name', 'DESC')->get();

        if ($items) {
            return response()->json([
                'message' => $items,
            ], 200);
        } else {
            return response()->json([
                'message' => 'No Data Available',
            ], 400);
        }
    }

    public function updateItem (Request $request,$id){
        $findItem = Items::find($id);
        if (!$findItem) {
            return response()->json('cant find item',404);
        }
        $findItem->item_name = $request->item_name;
        $findItem->rental_price = $request->rental_price;

        $capital = $request->rental_price * $findItem->available_quantity;
        $findItem->update(['capital_price' => $capital]);
 
        if ($request->hasFile('image')) {
            $oldImage = $findItem->image;
            if (File::exists($oldImage)) {
                File::delete($oldImage);
            };

            $image = $request->file('image');
            $extension = $image->getClientOriginalExtension();
            $filename = time().".". $extension;
            $image->move('profile/items', $filename);
            $findItem->image = 'profile/items/'. $filename;
        }

        // $findItem->available_quantity = $request->available_quantity;
        $findItem->save();
        
        return response()->json(
           "item Updated Successfully"
        , 200);
    }







    public function getInventory(Request $request)
    {
        $startDate = $request->from;
        $endDate = $request->to;
        $itemId = $request->input('item_id');
    
        $query = ItemHistory::query();
    
        if ($startDate && $endDate) {
            $query->whereBetween('item_history.created_at', [$startDate, $endDate]);
        }
    
        if ($itemId) {
            $query->where('item_history.item_id', $itemId);
        }
    
        $latestHistory = DB::table('item_history as ih')
            ->select('ih.item_id', DB::raw('MAX(ih.id) as latest_id'))
            ->whereBetween('ih.created_at', [$startDate, $endDate])
            ->groupBy('ih.item_id');
    
        $itemHistories = $query->join('items', 'item_history.item_id', '=', 'items.item_id')
        ->join('item_groups', 'items.group_id', '=', 'item_groups.group_id')

        ->joinSub($latestHistory, 'latest_history', function ($join) {
                $join->on('item_history.item_id', '=', 'latest_history.item_id')
                    ->on('item_history.id', '=', 'latest_history.latest_id');
            })
            ->select(
                'item_history.*',
                'items.item_name',
                'item_groups.group_name'

            )
            ->groupBy('item_history.item_id')
            ->orderByDesc('item_history.created_at')
            ->get();
    
        foreach ($itemHistories as $i => $k) {
            $itemHistories[$i]->total_in = ItemHistory::where('type', 'in')
                ->where('item_id', $k->item_id)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('quantity');
    
            $itemHistories[$i]->total_out = ItemHistory::where('type', 'out')
                ->where('item_id', $k->item_id)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('quantity');
    
            // Calculate total damaged quantity based on the relationship with RentalDetails and Maintenance
            $itemHistories[$i]->total_damaged = DB::table('maintenances')
                ->join('rental_details', 'maintenances.id', '=', 'rental_details.id')
                ->where('rental_details.item_id', $k->item_id)
                ->where('maintenances.mstatus', 'damage')
                ->whereBetween('maintenances.created_at', [$startDate, $endDate])
                ->sum('maintenances.mquantity');
    
            // Calculate total lost quantity based on the relationship with RentalDetails and Maintenance
            $itemHistories[$i]->total_lost = DB::table('maintenances')
                ->join('rental_details', 'maintenances.id', '=', 'rental_details.id')
                ->where('rental_details.item_id', $k->item_id)
                ->where('maintenances.mstatus', 'loss')
                ->whereBetween('maintenances.created_at', [$startDate, $endDate])
                ->sum('maintenances.mquantity');
        }
    
        return response()->json($itemHistories);
    }
    
    
    


  

    public function addStock(Request $request, $id)
    {
        $item = Items::find($id);
    
        if (!$item) {
            return response()->json([
                'error' => 'Item not found',
            ], 404);
        }

        $currentBalance = $item->available_quantity;
        $newBalance = $currentBalance + $request->available_quantity;
        
        $updateCapital = $item->rental_price * $request->available_quantity;
         
        $item->capital_price += $updateCapital;
        $item->available_quantity = $newBalance;
        
        $item->save();
        
        ItemHistory::create([
            'item_id' => $item->item_id ,
            'type' => 'in',
            'balance' => $currentBalance, 
            'quantity' => $request->available_quantity, 
            'new_balance' => $item->available_quantity, 
        ]);
    
      
        return response()->json([
            'message' => 'Stock Added Successfully',
        ], 200);
    }
    

    public function getInventoryWithStatus() {
        $inveStatus = Items::with([
                'history', 
                'item' => function($query) {
                    $query->select( 'rstatus'); 
                }
            ])
            ->get();
    
        return response()->json($inveStatus, 200);
    }
}