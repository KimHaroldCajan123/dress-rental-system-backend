<?php

use App\Http\Controllers\Admin\DisplayStaffController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerifyController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ItemGroupController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\RentItemController;
use App\Http\Controllers\Staff\CategoryController;
use App\Http\Controllers\Staff\ItemController;
use App\Http\Controllers\Staff\PackageController;
use App\Http\Controllers\Staff\PackageItemsController;
use App\Http\Controllers\Staff\StaffProfileController;
use App\Models\Maintenance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
    
});
Route::middleware('auth:sanctum')->post('logout', [LoginController::class, 'logout']);
Route::post('resetPassword',[ForgotPasswordController::class,'resetPassword']);
Route::post('loginUser',[LoginController::class,'loginUser']);
Route::get('verifyUser/{id}',[VerifyController::class,'verify'])->name('verification.verify');

//! ADMIN ROUTES
Route::middleware(['auth:sanctum','admin'])->group(function () {
    Route::post('registerUser', [RegisterController::class, 'registerUser']);
    Route::post('updateStaff/{id}', [RegisterController::class, 'updateStaff']);
    Route::delete('deleteStaff/{id}',[RegisterController::class,'deleteStaff']);
    Route::get('getTrashedUser',[RegisterController::class,'trashUser']);
    Route::post('restoreUser/{id}',[RegisterController::class,'restoreStaff']);

    Route::post('editImage', [ProfileController::class, 'editImage']);
    Route::post('updateAdmin', [ProfileController::class, 'editAdminInfo']);
    Route::post('updatePassword', [ProfileController::class, 'changeAdminPassword']);
    Route::get('displayStaff', [DisplayStaffController::class, 'display']);

    Route::post('admincreateItems',[ItemController::class, 'createItems']);
    Route::get('admindisplayItems',[ItemController::class, 'displayItems']);
    Route::post('addstock/{id}',[ItemController::class,'addstock']);
    Route::post('getInventory',[ItemController::class,'getInventory']);
    Route::get('inventorywithstatus',[ItemController::class, 'getInventoryWithStatus']);
    Route::post('updateitem/{id}',[ItemController::class,'updateItem']);
    Route::post('archiveItems',[ArchiveController::class,'archiveItem']);
    Route::get('getArchiveItem',[ArchiveController::class, 'getArchiveItem']);
    Route::post('restoreItem/{id}',[ArchiveController::class, 'restoreItem']);


    
    // Route::post('admincreatePackageItems',[PackageItemsController::class, 'createPackageItems']);
    Route::post('admincreatePacakageItems',[PackageItemsController::class, 'createPacakageItems']);

    Route::get('admindisplayPackageItemList',[PackageItemsController::class, 'displayPackageItemLists']);
    Route::delete('admindeletePackageItem/{id}',[PackageItemsController::class, 'deletePackageItem']);
    Route::get('adminpackageContent/{id}',[PackageItemsController::class,'displayPackageContent']);
    Route::delete('deleteItemPackage/{id}',[PackageItemsController::class,'deleteItemFromPackage']);
    Route::get('packagewithitem',[PackageItemsController::class,'getPackageWithItem']);
    Route::post('addItem/{id}',[PackageItemsController::class, 'addItems']);
    Route::post('updatePackage/{id}',[PackageItemsController::class, 'updatePackage']);
    Route::post('archivePackage/{id}',[PackageItemsController::class, 'archivePackage']);
    Route::get('getArchivePackage',[PackageItemsController::class, 'getArchivePackage']);
    Route::post('restorePackage/{id}',[PackageItemsController::class, 'restorePackage']);

    Route::post('createCustomer',[CustomerController::class,'createCustomer']);
    Route::get('displayCustomer',[CustomerController::class,'displayCustomer']);
    Route::post('updateCustomer/{id}',[CustomerController::class,'updateCustomer']);
    Route::post('archiveCustomer/{id}',[CustomerController::class,'archiveCustomer']);
    Route::get('getInactiveCustomer',[CustomerController::class,'getInactiveCustomer']);
    Route::post('restoreCustomer/{id}',[CustomerController::class,'restoreCustomer']);


    Route::post('saveTransaction',[RentItemController::class,'saveTransaction']);
    Route::get('ongoingRentals',[RentItemController::class,'ongoingRentals']);
    Route::get('displayRentItem/{id}',[RentItemController::class,'displayRentItems']);
    Route::post('rentalStatusUpdate/{id}',[RentItemController::class,'rentalStatusUpdate']);
    Route::post('dateRangesalesreport',[RentItemController::class,'getSalesByDateRange']);
    Route::post('rentaddPenalty/{id}',[RentItemController::class,'addpenalty']);
    Route::post('paidRentDetailsStatus/{id}',[RentItemController::class,'paidRentDetails']);
    Route::post('returnperitem/{id}',[RentItemController::class,'returnPerItem']);
    Route::get('mostrenteditem',[RentItemController::class,'getMostRentedItem']);
    Route::get('salesreport/{timeframe}',[RentItemController::class,'getMonthlySalesData']);
    Route::get('getReturnRentals',[RentItemController::class,'getReturnRentals']);
    Route::post('archiveRentals/{id}',[RentItemController::class,'archiveRentals']);

    Route::post('restoreRentals/{id}',[RentItemController::class,'restoreRentals']);

   
   
    Route::get('countMstatus',[MaintenanceController::class,'countMstatus']);
    Route::post('lossItemMaintenance',[MaintenanceController::class,'createLossItem']);
    Route::post('damageItemMaintenance',[MaintenanceController::class,'createDamageItem']);
    Route::get('getmaintenanceitem',[MaintenanceController::class,'getMaintenance']);
    Route::post('fixdamageItem/{id}',[MaintenanceController::class,'fixItemMain']);
    Route::post('returnlossItem/{id}',[MaintenanceController::class,'returnItemMain']);
 

    Route::post('createItemGroup',[ItemGroupController::class,'create']);
    Route::get('getItemGroup',[ItemGroupController::class,'read']);
    Route::get('getItemGroupWithItem',[ItemGroupController::class,'getCategoryWithItems']);
    Route::post('updateCategory/{id}',[ItemGroupController::class,'updateCategory']);
    Route::post('staffActivities/{id}',[RentItemController::class,'staffActivities']);

});

//! STAFF ROUTES 
Route::middleware(['auth:sanctum','staff'])->group(function(){
    Route::post('editStaffInfo',[StaffProfileController::class,'editStaffInfo']);
    Route::post('staffupdatePassword', [ProfileController::class, 'changeAdminPassword']);
    Route::post('staffeditImage', [ProfileController::class, 'editImage']);
    Route::post('staffupdatestaff', [ProfileController::class, 'editAdminInfo']);
   
   
    Route::post('createItems',[ItemController::class, 'createItems']);
    Route::get('staffdisplayItems',[ItemController::class, 'displayItems']);
    Route::post('editedItems/{id}',[ItemController::class, 'editedItems']);
    Route::delete('deleteItem/{id}',[ItemController::class, 'deleteItem']);
    Route::post('staffaddstock/{id}',[ItemController::class,'addstock']);

    Route::post('createPackage',[PackageController::class,'createPackage']);
    Route::get('displayPackage',[PackageController::class, 'displayPackage']);
    Route::post('editPackage/{id}',[PackageController::class, 'editPackageItem']);
    
    Route::post('staffcreatePacakageItems',[PackageItemsController::class, 'createPacakageItems']);
    Route::get('staffdisplayPackageItemList',[PackageItemsController::class, 'displayPackageItemLists']);
    Route::delete('deletePackageItem/{id}',[PackageItemsController::class, 'deletePackageItem']);
    Route::get('staffgetArchivePackage',[PackageItemsController::class, 'getArchivePackage']);
    Route::delete('staffdeletePackageItem/{id}',[PackageItemsController::class, 'deletePackageItem']);
    Route::post('staffarchivePackage/{id}',[PackageItemsController::class, 'archivePackage']);
    Route::post('staffaddItem/{id}',[PackageItemsController::class, 'addItems']);

    // Route::post('archivePackage/{id}',[PackageItemsController::class, 'archivePackage']);

    Route::get('packageContent/{id}',[PackageItemsController::class,'displayPackageContent']);

    Route::post('staffsaveTransaction',[RentItemController::class,'saveTransaction']);
    Route::get('staffongoingRentals',[RentItemController::class,'ongoingRentals']);
    Route::get('staffdisplayRentItem/{id}',[RentItemController::class,'displayRentItems']);
    Route::get('staffsalesreport/{timeframe}',[RentItemController::class,'getMonthlySalesData']);
    Route::get('staffmostrenteditem',[RentItemController::class,'getMostRentedItem']);
    Route::post('staffreturnperitem/{id}',[RentItemController::class,'returnPerItem']);
    Route::post('staffrentalStatusUpdate/{id}',[RentItemController::class,'rentalStatusUpdate']);
    Route::post('staffrentaddPenalty/{id}',[RentItemController::class,'addpenalty']);
    Route::post('staffpaidRentDetailsStatus/{id}',[RentItemController::class,'paidRentDetails']);
    Route::get('staffgetReturnRentals',[RentItemController::class,'getReturnRentals']);
    Route::post('staffrestoreRentals/{id}',[RentItemController::class,'restoreRentals']);

    Route::post('staffarchiveRentals/{id}',[RentItemController::class,'archiveRentals']);

    Route::get('staffdisplayItems',[ItemController::class, 'displayItems']);
    Route::get('staffpackagewithitem',[PackageItemsController::class,'getPackageWithItem']);

    Route::get('staffdisplayCustomer',[CustomerController::class,'displayCustomer']);
    Route::post('staffcreateCustomer',[CustomerController::class,'createCustomer']);
    Route::post('staffupdateCustomer/{id}',[CustomerController::class,'updateCustomer']);
    Route::post('staffarchiveCustomer/{id}',[CustomerController::class,'archiveCustomer']);
    Route::post('staffrestoreCustomer/{id}',[CustomerController::class,'restoreCustomer']);
    Route::get('staffgetInactiveCustomer',[CustomerController::class,'getInactiveCustomer']);

    Route::get('staffcountMstatus',[MaintenanceController::class,'countMstatus']);
    Route::post('stafflossItemMaintenance',[MaintenanceController::class,'createLossItem']);
    Route::post('staffdamageItemMaintenance',[MaintenanceController::class,'createDamageItem']);
    Route::get('staffgetmaintenanceitem',[MaintenanceController::class,'getMaintenance']);


    Route::get('staffgetItemGroupWithItem',[ItemGroupController::class,'getCategoryWithItems']);


    Route::get('staffgetArchiveItem',[ArchiveController::class, 'getArchiveItem']);

    Route::post('staffarchiveItems',[ArchiveController::class,'archiveItem']);

    Route::post('staffcreateItemGroup',[ItemGroupController::class,'create']);

    Route::post('stafffixdamageItem/{id}',[MaintenanceController::class,'fixItemMain']);
    Route::post('staffreturnlossItem/{id}',[MaintenanceController::class,'returnItemMain']);
});