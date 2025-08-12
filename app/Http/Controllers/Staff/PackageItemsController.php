<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Items;
use App\Models\Packages;
use App\Models\PackagesItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class PackageItemsController extends Controller
{

    public function createPacakageItems(Request $request)
    {
        $cart = json_decode($request->cart);
        $image = $request->file('image');
        $extention = $image->getClientOriginalExtension();
        $filename = time().".".$extention;
        $image->move(public_path('profile/package'), $filename);
        $packages = Packages::create([
            'package_name' => $request->package_name,
            'package_price' => $request->package_price,
            'package_image'=> 'profile/package/'.$filename,
        ]);
        foreach ($cart as $k) {
            PackagesItem::create([
                'item_id' => $k->id,
                'package_id' => $packages->package_id,
                'item_qty' => $k->quantity
            ]);
        }
        return response()->json([
            'message' => 'Item Created Successfully.',
        ], 200);
    }

    
    public function displayPackageItemLists()
    {
        $packageItemLists = Packages::where('status', 'active')->get();

        if (!$packageItemLists) {
            return response()->json([
                'error' => 'Cannot display packages',
            ], 404);
        } else {
            
            return response()->json([
                'packages' => $packageItemLists,
            ], 200);
        }
    }

    public function getPackageWithItem()
    {
        $packagesWithItems = Packages::where('status', 'active')
            ->with('PackageItem.item.itemGroup')
            ->get();
    
        if (!$packagesWithItems) {
            return response()->json([
                'message' => 'No packages found',
            ], 404);
        }
    
        $result = $packagesWithItems->map(function ($package) {
            return [
                'package_id' => $package->package_id,
                'package_name' => $package->package_name,
                'package_image' => $package->package_image,
                'package_price' => $package->package_price,
                'created_at' => $package->created_at,
                'items' => $package->PackageItem->map(function ($packageItem) {
                    $item = $packageItem->item;
                    $itemGroup = $item->itemGroup;
    
                    return [
                        'item_id' => $item->item_id,
                        'packages_item_id' => $packageItem->packages_item_id,
                        'item_name' => $item->item_name,
                        'image' => $item->image,
                        'rental_price' => $item->rental_price,
                        'available_quantity' => $item->available_quantity,
                        'item_qty' => $packageItem->item_qty,
                        'created_at' => $packageItem->created_at,
                        'updated_at' => $packageItem->updated_at,
                        'item_group' => $itemGroup ? $itemGroup->group_name : 'No Group',
                    ];
                })
            ];
        });
    
        return response()->json($result, 200);
    }
    
    public function getArchivePackage()
    {
        $packagesWithItems = Packages::where('status','archive')->with('PackageItem.item.itemGroup')->get();
    
        if (!$packagesWithItems) {
            return response()->json([
                'message' => 'No packages found',
            ], 404);
        }

        $result = $packagesWithItems->map(function ($package) {
            return [
                'package_id' => $package->package_id,
                'package_name' => $package->package_name,
                'package_image' => $package->package_image,
                'package_price' => $package->package_price,
                'created_at' => $package->created_at, 
                'items' => $package->PackageItem->map(function ($packageItem) {
                    $item = $packageItem->item;
                    $itemGroup = $item->itemGroup;
                    return [
                        'item_id' => $packageItem->item->item_id, 
                        'packages_item_id' => $packageItem->packages_item_id,
                        'item_name' => $packageItem->item->item_name,
                        'image' => $packageItem->item->image,
                        'rental_price' => $packageItem->item->rental_price, 
                        'available_quantity' => $packageItem->item->available_quantity,
                        'item_group' => $itemGroup ? $itemGroup->group_name : 'No Group',
                        'item_qty' => $packageItem->item_qty,
                        'created_at' => $packageItem->created_at, 
                        'updated_at' => $packageItem->updated_at, 
                    ];
                })
            ];
        });
    
        return response()->json($result, 200);
    }
    
    public function restorePackage($id){
        $package = PackagesItem::where('package_id', $id)->first();

     if (!$package) {
        return response()->json('cant find package',404);
     }
     $pack = Packages::where('package_id',$package->package_id)->first();
     $pack->update(['status' =>'active']);

     return response()->json('restore successfully',200);

    }

    public function addItems(Request $request, $id)
    {
        $packItem = Packages::find($id);
        if (!$packItem) {
            return response()->json('Package not found', 404);
        }
    
        $existingPackageItem = PackagesItem::where('package_id', $id)
            ->where('item_id', $request->item_id)
            ->first();
    
        if ($existingPackageItem) {
            return response()->json(['message' => 'Item already added to the package'], 400);
        }
    
        PackagesItem::create([
            'package_id' => $id,
            'item_id' => $request->item_id,
            'item_qty' => $request->quantity,
        ]);
    
        $totalRentalPrice = 0;
    
        $packageItems = PackagesItem::where('package_id', $id)->get();
        foreach ($packageItems as $packageItem) {
            $item = Items::find($packageItem->item_id);
            if ($item) {
                $totalRentalPrice += $item->rental_price * $packageItem->item_qty;
            }
        }
    
        $packItem->package_price = $totalRentalPrice;
        $packItem->save();
    
        return response()->json(['message' => 'Item added to package successfully'], 200);
    }
    
    
    
    public function deletePackageItem($packagesItemId)
    {
        $packageItem = PackagesItem::find($packagesItemId);
        if (!$packageItem) {
            return response()->json(['message' => 'Package item not found'], 404);
        }
    
        $packageId = $packageItem->package_id;
    
        $packageItem->delete();
    
        $totalRentalPrice = 0;
    
        // Fetch all remaining items in the package and calculate the new total rental price
        $remainingPackageItems = PackagesItem::where('package_id', $packageId)->get();
        foreach ($remainingPackageItems as $item) {
            $relatedItem = Items::find($item->item_id);
            if ($relatedItem) {
                $totalRentalPrice += $relatedItem->rental_price * $item->item_qty;
            }
        }
    
        // Update the package's rental price in the Packages table
        $package = Packages::find($packageId);
        if ($package) {
            $package->package_price = $totalRentalPrice;
            $package->save();
        }
    
        return response()->json(['message' => 'Package item deleted successfully and package price updated'], 200);
    }
    


    public function displayPackageContent($id)
    {
        $package = DB::table('packages_items')
            ->join('items', 'packages_items.item_id', '=', 'items.item_id')
            ->join('packages', 'packages_items.package_id', '=', 'packages.package_id')
            ->select('items.*')
            ->where('packages.package_id', '=', $id)
            ->get();
        return response()->json([
            'message' => $package,
        ], 200);
    }

    public function archivePackage($id)
{
    $packageItem = PackagesItem::where('package_id', $id)->first();

    if (!$packageItem) {
        return response()->json([
            'message' => 'Package not found',
        ], 404);
    }

    // Check if the update was successful
    $package = Packages::where('package_id', $packageItem->package_id)->first();
    $updated = $package->update(['status' => 'archive']);

    if (!$updated) {
        return response()->json([
            'message' => 'Failed to archive the package',
        ], 500);
    }

    return response()->json([
        'message' => 'Archived successfully',
    ], 200);
}


    public function updatePackage (Request $request,$id){
        $findPackage = Packages::find($id);
        if (!$findPackage) {
            return response()->json('cant find item',404);
        }
        $findPackage->package_name = $request->package_name;

        if ($request->hasFile('image')) {
            $oldImage = $findPackage->package_image;
            if (File::exists($oldImage)) {
                File::delete($oldImage);
            };

            $image = $request->file('image');
            $extension = $image->getClientOriginalExtension();
            $filename = time().".". $extension;
            $image->move('profile/package', $filename);
            $findPackage->package_image = 'profile/package/'. $filename;
        }    
        $findPackage->save();
        
        return response()->json(
           "package Updated Successfully"
        , 200);
    }

}