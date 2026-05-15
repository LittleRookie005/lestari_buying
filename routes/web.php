<?php
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SettingController;

// BUYING
use App\Http\Controllers\Buying\PurchaseInquiryController;
use App\Http\Controllers\Buying\SupplierOfferController;

// SETTING
use App\Http\Controllers\Admin\Setting\UsersController;


//!!  ------------------------ Tanpa middleware ------------------------ !!
// login
Route::get('/login', 'LoginController@index')->name('login')->middleware('guest');
Route::post('/login', 'LoginController@check_login')->name('login.check_login');
Route::get('/logout', 'DashboardController@logout')->name('dashboard.logout');
Route::get('/welcome', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/', 'DashboardController@index')->name('dashboard.index');

    Route::get('gantipswd', [SettingController::class, 'gantipswd'])->name('setting.gantipswd');
    Route::put('/gantipswd/{id?}', [SettingController::class, 'gantipswdspn'])->name('user.gantipswdspn');    
});

// BUYING
Route::middleware(['auth'])->group(function () {

    // ================== Request For Information RFI ==================
    Route::get('/Buying/PurchaseInquiry', [PurchaseInquiryController::class, 'index']);
    Route::get('/Buying/PurchaseInquiry/show', [PurchaseInquiryController::class, 'show']);
    Route::get('/Buying/PurchaseInquiry/print', [PurchaseInquiryController::class, 'print']);
    Route::post('/Buying/PurchaseInquiry/save', [PurchaseInquiryController::class, 'store']);
    Route::post('/Buying/PurchaseInquiry/update', [PurchaseInquiryController::class, 'update']);
    Route::post('/Buying/PurchaseInquiry/submit', [PurchaseInquiryController::class, 'submit']);


    // ================== Supplier Offer / Supplier Response ==================
    Route::get('/Buying/SupplierOffer', [SupplierOfferController::class, 'index']);
    Route::get('/Buying/SupplierOffer/show', [SupplierOfferController::class, 'show']);
    Route::get('/Buying/SupplierOffer/print', [SupplierOfferController::class, 'print']);
    Route::post('/Buying/SupplierOffer/save', [SupplierOfferController::class, 'store']);
    Route::post('/Buying/SupplierOffer/update', [SupplierOfferController::class, 'update']);
    Route::post('/Buying/SupplierOffer/submit', [SupplierOfferController::class, 'submit']);

});

Route::group(['middleware' => ['auth', 'ceklevel:1']], function () {
    Route::get('Setting', [SettingController::class, 'index'])->name('setting');

    Route::get('user', [SettingController::class, 'user'])->name('setting.user');
    Route::post('/user', [SettingController::class, 'userCreat'])->name('user.creat');
    Route::get('/user/{link_user?}', [SettingController::class, 'UserEdit'])->name('user.edit');
    Route::put('/user/{link_user?}', [SettingController::class, 'UserUpdate'])->name('user.update');
    Route::post('/UserUpdatePSW', [SettingController::class, 'UserUpdatePSW'])->name('user.Userpsw');


    Route::get('autousererp', [SettingController::class, 'autousererp'])->name('autousererp');

});

// SETTING
Route::middleware(['auth'])->group(function () {
        // ================== Data Users ==================
    Route::get('/Admin/Setting/Users', [UsersController::class, 'index']);
    Route::get('/Admin/Setting/Users/show', [UsersController::class, 'getData']);
    Route::get('/Admin/Setting/Users/detail', [UsersController::class, 'detail']);
    Route::post('/Admin/Setting/Users/store', [UsersController::class, 'store']);
    Route::post('/Admin/Setting/Users/update', [UsersController::class, 'update']);
    Route::delete('/Admin/Setting/Users/delete', [UsersController::class, 'delete']);
});