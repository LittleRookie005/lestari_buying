<?php

use App\Http\Controllers\Api\DummyOrderApiController;
use App\Http\Controllers\Api\ErpNextPurchaseOrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

// ── Dummy Order API (testing client /documentation) ───────────
// POST /api/login, POST /api/refresh -> token; GET /api/orders* butuh Bearer access token.
Route::post('/login',   [DummyOrderApiController::class, 'login']);
Route::post('/refresh', [DummyOrderApiController::class, 'refresh']);
Route::middleware('dummy.token')->group(function () {
    Route::get('/orders',      [DummyOrderApiController::class, 'orders']);
    Route::get('/orders/{id}', [DummyOrderApiController::class, 'order'])->whereNumber('id');
});

// ── ERPNext sync: PO read-only (header X-API-Key) ─────────────
Route::middleware('api.key')->prefix('erpnext')->group(function () {
    Route::get('/purchase-orders',      [ErpNextPurchaseOrderController::class, 'index']);
    Route::get('/purchase-orders/{id}', [ErpNextPurchaseOrderController::class, 'show'])->whereNumber('id');
});
