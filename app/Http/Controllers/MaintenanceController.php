<?php

namespace App\Http\Controllers;

use App\Models\ItemHistory;
use App\Models\Items;
use App\Models\Maintenance;
use App\Models\RentalDetails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MaintenanceController extends Controller
{
    public function createLossItem(Request $request)
    {
        $details = RentalDetails::find($request->id);
    
        if (!$details) {
            return response()->json(['message' => 'Rental details not found'], 404);
        }
    
        if ($request->mquantity > $details->rqty) {
            return response()->json(['message' => 'Please adjust the quantity'], 400);
        }
    
        Maintenance::create([
            'id' => $request->id,  
            'mquantity' => $request->mquantity,
            'mstatus' => 'loss',
        ]);
    
        $newQty = $details->rqty - $request->mquantity;
        $details->update(['rqty' => $newQty]);
    
        return response()->json(['message' => 'Added to maintenance'], 200);
    }
    
    public function createDamageItem(Request $request)
    {
        $details = RentalDetails::find($request->id);
    
        if (!$details) {
            return response()->json(['message' => 'Rental details not found'], 404);
        }
    
        if ($request->mquantity > $details->rqty) {
            return response()->json(['message' => 'Please adjust the quantity'], 400);
        }
    
        Maintenance::create([
            'id' => $request->id,  
            'mquantity' => $request->mquantity,
            'mstatus' => 'damage',
        ]);
    
        $newQty = $details->rqty - $request->mquantity;
        $details->update(['rqty' => $newQty]);
    
        return response()->json(['message' => 'Added to maintenance'], 200);
    }
    

    public function getMaintenance (){
        $main = Maintenance::with(['Rent.rentedItem','Rent.Rental.customer'])->orderBy('created_at', 'desc')->get();

        return response()->json($main,200);
    }

    public function fixItemMain($id){
     
        $damageItem = Maintenance::find($id);
        if (!$damageItem) {
          return response()->json('maintenance item not found',404);
        }
        
        $rentalDetails = RentalDetails::where('id', $damageItem->id)->first();

        if (!$rentalDetails) {
            return response()->json('rental details not found',404);

        }

        $item = Items::where( 'item_id', $rentalDetails->item_id)->first();

        $balance = $item->available_quantity;
        $damageQty= $damageItem->mquantity;
        $totalBalance = $balance + $damageQty;

        ItemHistory::create([
          'item_id' =>$item->item_id,
           'type' =>'in',
          'quantity' =>$damageQty,
           'balance' =>$balance,
           'new_balance'=>$totalBalance,
        ]);

        $item->update(['available_quantity'=>$totalBalance]);

        $damageItem->update(['mstatus'=>'return']);

        return response()->json('successfully added to inventory',200);
    }
    public function returnItemMain($id){
     
        $damageItem = Maintenance::find($id);
        if (!$damageItem) {
          return response()->json('maintenance item not found',404);
        }
        
        $rentalDetails = RentalDetails::where('id', $damageItem->id)->first();

        if (!$rentalDetails) {
            return response()->json('rental details not found',404);

        }

        $item = Items::where( 'item_id', $rentalDetails->item_id)->first();

        $balance = $item->available_quantity;
        $damageQty= $damageItem->mquantity;
        $totalBalance = $balance + $damageQty;

        ItemHistory::create([
          'item_id' =>$item->item_id,
           'type' =>'in',
          'quantity' =>$damageQty,
           'balance' =>$balance,
           'new_balance'=>$totalBalance,
        ]);

        $item->update(['available_quantity'=>$totalBalance]);

        $damageItem->update(['mstatus'=>'return']);

        return response()->json('successfully added to inventory',200);
    }


    public function countMstatus() {
        $counts = Maintenance::select(
            DB::raw('COUNT(CASE WHEN mstatus = "damage" THEN 1 END) as total_damage'),
            DB::raw('COUNT(CASE WHEN mstatus = "loss" THEN 1 END) as total_loss')
        )->first();
    
        return response()->json($counts, 200);
    }
    

    
}