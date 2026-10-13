<?php
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SettingController;

use Illuminate\Support\Facades\Session;

// BUYING
use App\Http\Controllers\Buying\PurchaseInquiryController;
use App\Http\Controllers\Buying\SupplierOfferController;
use App\Http\Controllers\Buying\RequestQuotationController;
use App\Http\Controllers\Buying\QuotationController;
use App\Http\Controllers\Buying\PurchaseOrderController;
use App\Http\Controllers\Buying\AccountingAllocationController;
use App\Http\Controllers\Buying\TechnicianRequestController;
use App\Http\Controllers\Buying\PurchaseInvoiceController;
use App\Http\Controllers\Buying\DeliveryNoteController;
use App\Http\Controllers\Buying\RPIFinalController;

// GeneralAffair
use App\Http\Controllers\GeneralAffair\AssetManagementController;

// SETTING
use App\Http\Controllers\Admin\Setting\UsersController;

use App\Http\Controllers\Api\TimelineController;
use App\Http\Controllers\DocumentationController;

use App\Http\Controllers\NotificationController;


//!!  ------------------------ Tanpa middleware ------------------------ !!
// login
Route::get('/login', 'LoginController@index')->name('login')->middleware('guest');
Route::post('/login', 'LoginController@check_login')->name('login.check_login');
Route::get('/logout', 'DashboardController@logout')->name('dashboard.logout');

//  INFO DASHBOARD PURCHASE INFORMATION
Route::get('/infopurchaseinformation', 'DashboardController@infopurchaseinformation')->name('dashboard.infopurchaseinformation');
Route::get('/infodetailPI', 'DashboardController@infodetailPI')->name('dashboard.infodetailPI');
Route::get('/printPI', 'DashboardController@printPI')->name('dashboard.printPI');
Route::get('/infodetailPO', 'DashboardController@infodetailPO')->name('dashboard.infodetailPO');

Route::get('/api/timeline/{module}/{id}', [TimelineController::class, 'show']);

// Documentation: tampilkan data dari API order eksternal (tanpa login)
Route::get('/documentation',              [DocumentationController::class, 'index'])->name('documentation.index');
Route::get('/documentation/orders',       [DocumentationController::class, 'orders']);
Route::get('/documentation/orders/{id}',  [DocumentationController::class, 'order']);
Route::get('/documentation/token',        [DocumentationController::class, 'token']);
Route::post('/documentation/token/forget',[DocumentationController::class, 'forgetToken']);

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'zh', 'id'])) {
        Session::put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');

Route::middleware(['auth'])->group(function () {
    Route::get('/', 'DashboardController@index')->name('dashboard.index');

    Route::get('gantipswd', [SettingController::class, 'gantipswd'])->name('setting.gantipswd');
    Route::put('/gantipswd/{id?}', [SettingController::class, 'gantipswdspn'])->name('user.gantipswdspn');

    // ================== Notifications ==================
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/{id}/toggle', [NotificationController::class, 'toggleRead'])->name('notifications.toggle');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');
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
    Route::get('/Buying/PurchaseInquiry/activity', [PurchaseInquiryController::class, 'activity']);
    Route::post('/Buying/PurchaseInquiry/assignment-status', [PurchaseInquiryController::class, 'assignmentStatus']);
    Route::post('/Buying/PurchaseInquiry/assignment-add', [PurchaseInquiryController::class, 'assignmentAdd']);


    // ================== Supplier Offer / Supplier Response ==================
    Route::get('/Buying/SupplierOffer', [SupplierOfferController::class, 'index']);
    Route::get('/Buying/SupplierOffer/show', [SupplierOfferController::class, 'show']);
    Route::get('/Buying/SupplierOffer/print', [SupplierOfferController::class, 'print']);
    Route::post('/Buying/SupplierOffer/save', [SupplierOfferController::class, 'store']);
    Route::post('/Buying/SupplierOffer/update', [SupplierOfferController::class, 'update']);
    Route::post('/Buying/SupplierOffer/submit', [SupplierOfferController::class, 'submit']);
    Route::get('/Buying/SupplierOffer/activity', [SupplierOfferController::class, 'activity']);
    Route::post('/Buying/SupplierOffer/assignment-status', [SupplierOfferController::class, 'assignmentStatus']);
    Route::post('/Buying/SupplierOffer/assignment-add', [SupplierOfferController::class, 'assignmentAdd']);

    Route::prefix('Buying/RPIFinal')->group(function () {
        Route::get('/',       [RPIFinalController::class, 'index']);
        Route::get('/show',   [RPIFinalController::class, 'show']);
        Route::post('/save',  [RPIFinalController::class, 'store']);
        Route::post('/submit',[RPIFinalController::class, 'submit']);
        Route::get('/print',  [RPIFinalController::class, 'print']);
        Route::get('/activity', [RPIFinalController::class, 'activity']);
        Route::post('/assignment-add', [RPIFinalController::class, 'assignmentAdd']);
    });    

    // ================== Request for Quotation RFQ ==================
    Route::get('/Buying/RequestQuotation', [RequestQuotationController::class, 'index']);
    Route::get('/Buying/RequestQuotation/show', [RequestQuotationController::class, 'show']);
    Route::get('/Buying/RequestQuotation/print', [RequestQuotationController::class, 'print']);
    Route::post('/Buying/RequestQuotation/save', [RequestQuotationController::class, 'store']);
    Route::post('/Buying/RequestQuotation/update', [RequestQuotationController::class, 'update']);
    Route::post('/Buying/RequestQuotation/submit', [RequestQuotationController::class, 'submit']);
    Route::get('/Buying/RequestQuotation/activity', [RequestQuotationController::class, 'activity']);
    Route::post('/Buying/RequestQuotation/assignment-add', [RequestQuotationController::class, 'assignmentAdd']);


    // ================== Quotation  ==================
    Route::get('/Buying/Quotation', [QuotationController::class, 'index']);
    Route::get('/Buying/Quotation/show', [QuotationController::class, 'show']);
    Route::get('/Buying/Quotation/print', [QuotationController::class, 'print']);
    Route::post('/Buying/Quotation/save', [QuotationController::class, 'store']);
    Route::post('/Buying/Quotation/update', [QuotationController::class, 'update']);
    Route::post('/Buying/Quotation/submit', [QuotationController::class, 'submit']);
    Route::get('/Buying/Quotation/activity', [QuotationController::class, 'activity']);
    Route::post('/Buying/Quotation/assignment-add', [QuotationController::class, 'assignmentAdd']);


    // ================== Alokasi Akunting (Internal/Eksternal) ==================
    Route::get('/Buying/AccountingAllocation', [AccountingAllocationController::class, 'index']);
    Route::get('/Buying/AccountingAllocation/show', [AccountingAllocationController::class, 'show']);
    Route::get('/Buying/AccountingAllocation/print', [AccountingAllocationController::class, 'print']);
    Route::post('/Buying/AccountingAllocation/save', [AccountingAllocationController::class, 'store']);
    Route::post('/Buying/AccountingAllocation/submit', [AccountingAllocationController::class, 'submit']);

    // ================== PurchaseOrder  ==================
    Route::get('/Buying/PurchaseOrder', [PurchaseOrderController::class, 'index']);
    Route::get('/Buying/PurchaseOrder/create', [PurchaseOrderController::class, 'create']);
    Route::get('/Buying/PurchaseOrder/show', [PurchaseOrderController::class, 'show']);
    Route::get('/Buying/PurchaseOrder/availableItems', [PurchaseOrderController::class, 'availableItems']);
    Route::get('/Buying/PurchaseOrder/print', [PurchaseOrderController::class, 'print']);
    Route::post('/Buying/PurchaseOrder/save', [PurchaseOrderController::class, 'store']);
    Route::post('/Buying/PurchaseOrder/submit', [PurchaseOrderController::class, 'submit']);
    Route::get('/Buying/PurchaseOrder/activity', [PurchaseOrderController::class, 'activity']);
    Route::post('/Buying/PurchaseOrder/assignment-add', [PurchaseOrderController::class, 'assignmentAdd']);


    // ================== Request Teknisi (Technician Request) ==================
    Route::prefix('Buying/TechnicianRequest')->controller(TechnicianRequestController::class)->group(function () {
        Route::get('/',        'index');
        Route::get('/create',  'create');
        Route::get('/show',    'show');
        Route::get('/print',   'print');
        Route::post('/save',   'store');
        Route::post('/submit', 'submit');
    });

    // ================== Purchase Invoice  ==================
    Route::get('/Buying/PurchaseInvoice', [PurchaseInvoiceController::class, 'index']);
    Route::get('/Buying/PurchaseInvoice/create', [PurchaseInvoiceController::class, 'create']);
    Route::get('/Buying/PurchaseInvoice/show', [PurchaseInvoiceController::class, 'show']);
    Route::get('/Buying/PurchaseInvoice/availableItems', [PurchaseInvoiceController::class, 'availableItems']);
    Route::get('/Buying/PurchaseInvoice/print', [PurchaseInvoiceController::class, 'print']);
    Route::post('/Buying/PurchaseInvoice/save', [PurchaseInvoiceController::class, 'store']);
    Route::post('/Buying/PurchaseInvoice/submit', [PurchaseInvoiceController::class, 'submit']);
    Route::get('/Buying/PurchaseInvoice/activity', [PurchaseInvoiceController::class, 'activity']);
    Route::post('/Buying/PurchaseInvoice/assignment-add', [PurchaseInvoiceController::class, 'assignmentAdd']);


    // ================== Delivery Note  ==================
    Route::get('/Buying/DeliveryNote', [DeliveryNoteController::class, 'index']);
    Route::get('/Buying/DeliveryNote/create', [DeliveryNoteController::class, 'create']);
    Route::get('/Buying/DeliveryNote/show', [DeliveryNoteController::class, 'show']);
    Route::get('/Buying/DeliveryNote/availableItems', [DeliveryNoteController::class, 'availableItems']);
    Route::get('/Buying/DeliveryNote/print', [DeliveryNoteController::class, 'print']);
    Route::get('/Buying/DeliveryNote/packing', [DeliveryNoteController::class, 'packing']);
    Route::post('/Buying/DeliveryNote/save', [DeliveryNoteController::class, 'store']);
    Route::post('/Buying/DeliveryNote/submit', [DeliveryNoteController::class, 'submit']);
    Route::get('/Buying/DeliveryNote/availableItemsPO', [DeliveryNoteController::class, 'availableItemsPO']);

    Route::get('/scan',[DeliveryNoteController::class, 'scanIndex']);
    Route::get('/scan/find',    [DeliveryNoteController::class, 'scanFind']);
    // Kompatibilitas QR lama (/scan/find/{code}) → arahkan ke halaman /scan
    Route::get('/scan/find/{code}', [DeliveryNoteController::class, 'scanRedirect'])->where('code', '.*');
    Route::post('/scan/receive',[DeliveryNoteController::class, 'scanReceive']);

});

// INVENTORY
Route::middleware(['auth'])->group(function () {
    // ================== Asset  ==================
    Route::prefix('GeneralAffair/AssetManagement')->controller(AssetManagementController::class)->group(function () {
        Route::get('/',                'index')->name('asset.index');
        Route::get('/create',          'create');
        Route::get('/show',            'show');
        Route::get('/showSJ',          'showSJ');
        Route::post('/save',           'store');
        Route::post('/generateFromSJ', 'generateFromSJ');
        Route::get('/exportCSV',       'exportCSV');
        Route::get('/printLabel',       'printLabel');
    });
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