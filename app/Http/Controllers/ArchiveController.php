<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\ItemHistory;
use App\Models\Items;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ArchiveController extends Controller
{
    public function archiveItem(Request $request)
    {
        $item = Items::where('item_id', $request->item_id)->first();
        if (!$item) {
            return response()->json('Item not found', 404);
        }
    
        if ($request->arstatus === 'return') {
            $existingArchive = Archive::where('item_id', $request->item_id)->where('arstatus', 'return')->first();
            
            if ($existingArchive) {
                Archive::create([
                    'item_id' => $request->item_id,
                    'arqty' => $request->arqty,
                    'arstatus' => 'return',
                ]);
            } else {
                Archive::create([
                    'item_id' => $request->item_id,
                    'arqty' => $request->arqty,
                    'arstatus' => 'return',
                ]);
            }
    
            return response()->json('Item returned', 200);
        }
    
        if ($request->arqty > $item->available_quantity) {
            return response()->json('Please reduce the quantity of archived items', 400);
        }
    
        Archive::updateOrCreate(
            ['item_id' => $request->item_id, 'arstatus' => 'archive'],
            ['arqty' => DB::raw("arqty + {$request->arqty}")],
        );
    
        $availQty = $item->available_quantity;
        $balance = $availQty - $request->arqty;
    
        // Create item history for archiving
        ItemHistory::create([
            'item_id' => $request->item_id,
            'type' => 'out',
            'quantity' => $request->arqty,
            'balance' => $availQty,
            'new_balance' => $balance,
        ]);
    
        // Update the available quantity of the item
        $item->update(['available_quantity' => $balance]);
    
        return response()->json('Item archived', 200);
    }
    
    public function getArchiveItem(){
        $archiveItem = Archive::with('items')->get();

        return response()->json($archiveItem,200);
    }

    public function restoreItem ($id){
    $archive = Archive::where('archive_id', $id)->first();
    if (!$archive) {
        return response()->json('item not found',404);
    }
     $item = Items::where('item_id' ,  $archive->item_id)->first();

     if ($item) {
        $qty = $archive->arqty; 
        $balance = $item->available_quantity + $qty;
         
        ItemHistory::create([
           'item_id' => $archive->item_id,
           'type'=> 'in',
           'quantity' => $qty,
           'balance' =>$item->available_quantity,
           'new_balance'=>$balance,
        ]);

        $item->update(['available_quantity' => $balance]);
     }
    
       $archive->update(['arstatus' => 'return']);
       $archive->delete();

       return response()->json('restore item',200);
    }
}