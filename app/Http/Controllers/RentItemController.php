<?php

namespace App\Http\Controllers;

use App\Models\Rentals;
use App\Models\RentalDetails;
use App\Models\ItemHistory;
use App\Models\Items;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RentItemController extends Controller
{


    public function saveTransaction(Request $request)
    {      
  
        $items = json_decode($request->items);
        $packages = json_decode($request->packages);
        
        $rental = Rentals::create([
            'return_date' => $request->return_date,
            'total' => $request->total,
            'deposit' => $request->deposit,
            'customer_id' => $request->customer_id,
            'user_id' =>$request->user_id,
            'penalty' => 0,
            'discount'=>$request->discount,
        ]);
        foreach ($items as $k) {
            $item = Items::where('item_id', $k->id)->first();
            $balance = $item->available_quantity;
            $new_balance =  $balance - $k->quantity;
            Items::where('item_id', $k->id)->update(['available_quantity' => $new_balance]);
            ItemHistory::create([
                'item_id' => $k->id,
                'type' => 'out',
                'balance' => $balance,
                'quantity' => $k->quantity,
                'new_balance' => $new_balance,
            ]);
            RentalDetails::create([
                'rental_id' => $rental->rental_id,
                'item_id' => $k->id,
                'rqty' => $k->quantity
            ]);
        }
        
        foreach ($packages as $k) {
            $package_items = $k->item->items;
    
            foreach ($package_items as $pkgItem) {
                $item = Items::where('item_id', $pkgItem->item_id)->first();
                $balance = $item->available_quantity;
                $new_balance = $balance - $pkgItem->total_quantity; 
                Items::where('item_id', $pkgItem->item_id)->update(['available_quantity' => $new_balance]);
    
                ItemHistory::create([
                    'item_id' => $pkgItem->item_id,
                    'type' => 'out',
                    'balance' => $balance,
                    'quantity' => $pkgItem->total_quantity,
                    'new_balance' => $new_balance,
                ]);
    
                RentalDetails::create([
                    'rental_id' => $rental->rental_id,
                    'item_id' => $pkgItem->item_id,
                    'rqty' => $pkgItem->total_quantity,
                    'rtype' => 'package',
                    'package_id' => $k->item->package_id
                ]);
            }
        }
        return response()->json([
            'message' => 'transaction rent Item',
        ], 200);
    }

    public function ongoingRentals()
    {
        $displayRent = Rentals::where('rentstatus', 'active')
            ->with([
                'details.main' => function ($query) {
                    $query->select('main_id', 'mstatus', 'id'); // Select columns from Maintenance
                },
                'customer' // Load customer data
            ])
            ->orderBy('updated_at', 'desc')
            ->get();
    
        return response()->json([
            'message' => $displayRent
        ], 200);
    }
    
    
    

    public function getReturnRentals()
    {
        $displayRent = Rentals::where('rentstatus','archive')->with('customer','details.rentedItem.itemGroup','details.rentedPackage')->orderBy("updated_at",'desc')->get();
        return response()->json([
            'message' => $displayRent
        ], 200);
    }
    public function rentalStatusUpdate($id)
    {
        $rentalDetails = RentalDetails::where('rental_id', $id)
                                      ->with('rentedItem')
                                      ->get();
    
        if ($rentalDetails->isEmpty()) {
            return response()->json(['message' => 'Rental not found'], 404);
        }
    
        $allReturned = $rentalDetails->every(function ($detail) {
            return $detail->rstatus === 'return';
        });
    
        if ($allReturned) {
            Rentals::where('rental_id', $id)->update(['status' => 'returned']);
            return response()->json(['message' => 'Rental returned successfully'], 200);
        }
    
        return response()->json(['message' => 'Not all rented items are returned'], 400);
    }
    


  
public function addPenalty( Request $request ,$id){
    $rentalPenalty = Rentals::where('rental_id',$id)->first();
    if (!$rentalPenalty) {
        return response()->json(['message'=>'Rent not found'],404);
    }
    $subDeposit = $rentalPenalty->deposit;

   if ($request->penalty > $subDeposit) {
    return response()->json('penalty must not greater than deposit',400);
   }

   $total = $subDeposit - $request->penalty;

    $rentalPenalty->update(['deposit' => $total]);
    $rentalPenalty->update(['penalty' => $request->penalty]);

    return response()->json(['message','successfully added penalty'],200);
}

    public function displayRentItems($id)
    {
            $rentalDetails= RentalDetails::where('rental_id', $id)->with('rentedItem.itemGroup','rentedPackage','main')->get();
            
            return response()->json([
                'message'=>$rentalDetails,
            ],200);
            
        
    }
    public function getMonthlySalesData($timeframe)
    {
        $salesQuery = Rentals::where('paystatus', '=', 'paid');
    
        switch ($timeframe) {
            case 'week':
                // Get sales data for the current week (Monday to Sunday), grouped by day of the week
                $salesQuery->selectRaw('SUM(total) as total_sales, DAYOFWEEK(created_at) as day_of_week')
                    ->whereRaw('YEARWEEK(created_at, 1) = YEARWEEK(CURDATE(), 1)'); 
                
                // Fetch the data and group by day of the week
                $salesData = $salesQuery->groupBy('day_of_week')->orderBy('day_of_week', 'ASC')->get();
    
                // Map days of the week from numbers to names
                $salesData = $salesData->map(function ($data) {
                    $daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                    $data->day_of_week = $daysOfWeek[$data->day_of_week - 1]; // Adjust for array indexing
                    return $data;
                });
                break;
    
            case 'month':
                // Get sales data for each month of the current year, grouped by month
                $salesQuery->selectRaw('SUM(total) as total_sales, MONTH(created_at) as month')
                    ->whereRaw('YEAR(created_at) = YEAR(CURDATE())');
                break;
    
            case 'year':
                $salesQuery->selectRaw('SUM(total) as total_sales, YEAR(created_at) as year')
                    ->groupBy('year');
                break;
    
            default:
                return response()->json(['error' => 'Invalid timeframe'], 400);
        }
    
        if ($timeframe === 'day') {
            $salesData = $salesQuery->groupBy('day_of_week')->orderBy('day_of_week', 'ASC')->get();
    
            $salesData = $salesData->map(function ($data) {
                $daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                $data->day_of_week = $daysOfWeek[$data->day_of_week - 1]; 
                return $data;
            });
        } elseif ($timeframe === 'month') {
            // For monthly sales, group by month (1=January, 12=December)
            $salesData = $salesQuery->groupBy('month')->orderBy('month', 'ASC')->get();
    
            // Map month numbers to month names
            $salesData = $salesData->map(function ($data) {
                $months = [
                    'January', 'February', 'March', 'April', 'May', 'June',
                    'July', 'August', 'September', 'October', 'November', 'December'
                ];
                $data->month = $months[$data->month - 1]; 
                return $data;
            });
        } elseif ($timeframe === 'year') {
            // For yearly sales, simply return grouped by year
            $salesData = $salesQuery->get(); // No need for additional mapping
        }
    
        // Return the result as JSON
        return response()->json($salesData, 200);
    }
    
    

    
    
    
    



    public function getSalesByDateRange(Request $request)
    {
        $startDate = $request->input('from');
        $endDate = $request->input('to');
    
        // Fetch sales data within the date range with paid status
        $sales = Rentals::whereBetween('created_at', [
            $startDate . ' 00:00:00',
            $endDate . ' 23:59:59'
        ])
        ->where('paystatus', 'paid')
        ->with(['customer', 'details.rentedItem.itemGroup', 'details.rentedPackage'])
        ->get();
    
        // Calculate total sales
        $totalSales = $sales->sum('total');
    
        // Initialize sales tracking arrays
        $salesPerItem = [];
        $salesPerPackage = [];
    
        foreach ($sales as $rental) {
            foreach ($rental->details as $detail) {
                if ($detail->rtype === 'item' && $detail->item_id) {
                    // Get item data
                    $itemName = $detail->rentedItem ? $detail->rentedItem->item_name : 'Unknown Item';
                    $itemPrice = $detail->rentedItem ? $detail->rentedItem->rental_price : 0;
                    $capital = $detail->rentedItem ? $detail->rentedItem->capital_price : 'No capital price';
                    $groupName = $detail->rentedItem && $detail->rentedItem->itemGroup ? $detail->rentedItem->itemGroup->group_name : 'No Group';
    
                    // Prepare or update the sales data for the item
                    if (!isset($salesPerItem[$detail->item_id])) {
                        $salesPerItem[$detail->item_id] = [
                            'item_name' => $itemName,
                            'item_price' => $itemPrice,
                            'group_name' => $groupName,
                            'capital' => $capital,
                            'total_sales' => 0
                        ];
                    }
                    $salesPerItem[$detail->item_id]['total_sales'] += $itemPrice;
                }
    
                if ($detail->rtype === 'package' && $detail->package_id) {
                    // Get the package name
                    $packageName = $detail->rentedPackage ? $detail->rentedPackage->package_name : 'Unknown Package';
    
                    // Track rental IDs to avoid double-counting
                    $rentalId = $rental->rental_id; // Assuming rental_id is available in $rental
    
                    // Prepare data with package name if not already set
                    if (!isset($salesPerPackage[$detail->package_id])) {
                        $salesPerPackage[$detail->package_id] = [
                            'package_name' => $packageName,
                            'package_price' => $detail->rentedPackage->package_price,
                            'total_sales' => 0,
                            'rental_ids' => [] // Track rental IDs for this package
                        ];
                    }
    
                    // Only add the total once per rental_id for this package
                    if (!in_array($rentalId, $salesPerPackage[$detail->package_id]['rental_ids'])) {
                        $salesPerPackage[$detail->package_id]['total_sales'] += $detail->rentedPackage->package_price;
                        $salesPerPackage[$detail->package_id]['rental_ids'][] = $rentalId;
                    }
                }
            }
        }
    
        return response()->json([
            'sales' => $sales,
            'total_sales' => $totalSales,
            'sales_per_item' => $salesPerItem,
            'sales_per_package' => $salesPerPackage,
        ], 200);
    }
    
    
    


public function returnPerItem($id, Request $request){
     $rentalDetail = RentalDetails::where('id',$id)->first();

       if (!$rentalDetail) {
        return response()->json('not found', 404);
       }

         $item = Items::where('item_id',$rentalDetail->item_id)->first();
         if(!$item){
            return response()->json('item not found', 404);

         }

         if ($request->rentQty > $rentalDetail->rqty) {
            return response()->json('error Please adjust the quantity',400);
         }
         if($rentalDetail->rqty === 0){
            $rentalDetail->update(['rstatus' => 'return']);
            return response()->json(['message' => 'No quantity to return, status updated to return'], 200);

         }else{

            $rentQty = $rentalDetail->rqty - $request->rentQty;
            $rentalDetail->update(['rqty' => $rentQty]);
            $balance = $item->available_quantity;
            $total = $balance + $request->rentQty;
            ItemHistory::create([
                'item_id' => $item->item_id,
                'type' => 'in',
                'quantity' => $request->rentQty,
                'balance' => $balance,
                'new_balance' => $total,
            ]);
            
            $item->update(['available_quantity' => $total]);
    
            if ($rentalDetail->rqty === 0) {
                $rentalDetail->update(['rstatus' => 'return']);
            }
            return response()->json(['message' => 'Return successfully'], 200);
         }
        
    
}




public function paidRentDetails($id){

    $payStatus = Rentals::where('rental_id',$id)->first();

    if (!$payStatus) {
           return response()->json('rent details not found',404);
    }

    $payStatus->update(['paystatus'=> 'paid']);

    return response()->json('paid successfully',200);
    
}


public function getMostRentedItem()
{
    $mostRentedItem = RentalDetails::select('item_id', DB::raw('COUNT(item_id) as total_rentals'))
    ->groupBy('item_id')
    ->orderBy('total_rentals', 'DESC')
    ->first();

    if ($mostRentedItem) {
        $item = Items::select('item_name')->where('item_id', $mostRentedItem->item_id)->first();
        
        if ($item) {
            $chartData = [
                'name' => $item->item_name,
                'total' => $mostRentedItem->total_rentals
            ];
        } else {
            $chartData = [
                'name' => 'Item not found',
                'total' => 0
            ];
        }
            return response()->json($chartData, 200);
    } 
       
    

}



public function archiveRentals($id)
{
    $rental = Rentals::find($id);

    if (!$rental) {
        return response()->json(['message' => 'Rental ID not found'], 404);
    }

    if ($rental->status !== 'returned') {
        return response()->json(['message' => 'Rental is not returned and cannot be archived'], 400);
    }

    $rental->update(['rentstatus' => 'archive']);

    return response()->json(['message' => 'Archived successfully'], 200);
}


public function restoreRentals($id)
{
    $rental = Rentals::find($id);

    if (!$rental) {
        return response()->json(['message' => 'Rental ID not found'], 404);
    }

    
    $rental->update(['rentstatus' => 'active']);

    return response()->json(['message' => 'Archived successfully'], 200);
}


public function staffActivities($id){
    $user = User::with('userRent.customer')->where('id', $id)->first();

    return response()->json($user->userRent,200);
}

}