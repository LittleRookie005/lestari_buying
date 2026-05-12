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
});

//!  ------------------------     Settings     ------------------------ !!
Route::group(['middleware' => ['auth', 'ceklevel:1']], function () {
    Route::get('Setting', [SettingController::class, 'index'])->name('setting');

    Route::get('user', [SettingController::class, 'user'])->name('setting.user');
    Route::post('/user', [SettingController::class, 'userCreat'])->name('user.creat');
    Route::get('/user/{link_user?}', [SettingController::class, 'UserEdit'])->name('user.edit');
    Route::put('/user/{link_user?}', [SettingController::class, 'UserUpdate'])->name('user.update');
    Route::post('/UserUpdatePSW', [SettingController::class, 'UserUpdatePSW'])->name('user.Userpsw');

    Route::get('menuLevel', [SettingController::class, 'menuLevel'])->name('setting.menuLevel');
    Route::post('/menuLevel', [SettingController::class, 'menuLevelCreat'])->name('menuLevel.creat');
    Route::get('/menuLevel/{link_user?}', [SettingController::class, 'menuLevelEdit'])->name('menuLevel.edit');
    Route::put('/menuLevel/{link_user?}', [SettingController::class, 'menuLevelUpdate'])->name('menuLevel.update');

    Route::get('ListMenu', [SettingController::class, 'ListMenu'])->name('setting.ListMenu');
    Route::get('/ListMenu/tambah', [SettingController::class, 'ListMenuTambah'])->name('ListMenu.Tambah');
    Route::post('/links', [SettingController::class, 'ListMenuCreat'])->name('ListMenu.creat');
    Route::get('/links/{link_id?}', [SettingController::class, 'ListMenuEdit'])->name('ListMenu.edit');
    Route::put('/links/{link_id?}', [SettingController::class, 'ListMenuUpdate'])->name('ListMenu.update');
    Route::delete('/links/{link_id?}', [SettingController::class, 'ListMenuDelet'])->name('ListMenu.delet');
    Route::get('/ListMenu/ordinal/{id?}', [SettingController::class, 'ListMenuordinal']);
    Route::get('/ListMenu/Akses/{id?}', [SettingController::class, 'ListMenuAkses']);
    Route::post('/ListMenu/Akses', [SettingController::class, 'ListMenuAksesCreat']);
    Route::put('/ListMenu/Akses/{id?}', [SettingController::class, 'ListMenuAksesUpdate']);

    Route::get('MenuQA', [SettingController::class, 'MenuQA'])->name('setting.MenuQA');
    Route::post('/MenuQA', [SettingController::class, 'MenuQACreat'])->name('MenuQA.creat');
    Route::get('/MenuQA/{link_MenuQA?}', [SettingController::class, 'MenuQAEdit'])->name('MenuQA.edit');
    Route::put('/MenuQA/{link_MenuQA?}', [SettingController::class, 'MenuQUpdate'])->name('MenuQA.update');
    Route::delete('/MenuQA/{id?}', [SettingController::class, 'MenuQADelet']);
    Route::get('/MenuQA/ordinal/{id?}', [SettingController::class, 'MenuQAordinal']);

    //searching data
    Route::get('autouser', [SettingController::class, 'autouser'])->name('autouser');
    Route::get('automodul', [SettingController::class, 'automodul'])->name('automodul');
    Route::get('autousererp', [SettingController::class, 'autousererp'])->name('autousererp');
    Route::get('autoparent', [SettingController::class, 'autoparent'])->name('autoparent');
    Route::get('/searchSKU', [SettingController::class, 'searchSKU'])->name('searchSKU');

    Route::get('/tabel', [SettingController::class, 'demotabel']);
    Route::get('/forms_basic', [SettingController::class, 'forms_basic']);
    Route::get('/forms_basic/isi/{no?}/{id?}', [SettingController::class, 'forms_basicLihat']);
    Route::put('/forms_basic/{id?}', [SettingController::class, 'forms_basicupdate']);
    Route::get('sampel', function () {
        return view('Setting.sampel');
    })->name('sampel');
    Route::get('/forms_layouts', function () {
        return view('Setting.forms_layouts');
    });
    Route::get('/Input_Group', function () {
        return view('Setting.Input_Group');
    });
    Route::get('/buttons', function () {
        return view('Setting.buttons');
    });
    Route::get('/modals', function () {
        return view('Setting.modals');
    });
    Route::get('/Publick_Function', function () {
        return view('Setting.Publick_Function');
    });
    Route::get('/tes', [tesfungsi::class, 'tes']);
    Route::post('/tes', [tesfungsi::class, 'proses1']);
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