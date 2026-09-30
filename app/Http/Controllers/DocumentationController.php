<?php

namespace App\Http\Controllers;

use App\Services\OrderApiClient;
use Illuminate\Http\Request;
use Throwable;

/**
 * DocumentationController — halaman /documentation (tanpa login).
 *
 * Halaman ini hanya menampilkan data dari API order eksternal lewat OrderApiClient
 * (login + refresh token ditangani otomatis di server, browser tidak memegang token).
 *
 * Routes (routes/web.php):
 *   GET /documentation                 halaman
 *   GET /documentation/orders          proxy -> list order (JSON)
 *   GET /documentation/orders/{id}     proxy -> detail order (JSON)
 *   GET /documentation/token           info token saat ini (debug)
 *   POST /documentation/token/forget   hapus token dari cache (paksa login ulang)
 */
class DocumentationController extends Controller
{
    public function index()
    {
        return view('documentation.index');
    }

    public function orders(Request $request, OrderApiClient $api)
    {
        return $this->proxy(fn () => $api->orders($request->query()), $api);
    }

    public function order($id, OrderApiClient $api)
    {
        return $this->proxy(fn () => $api->order($id), $api);
    }

    public function token(OrderApiClient $api)
    {
        return response()->json(['success' => true, 'token' => $api->tokenInfo()]);
    }

    public function forgetToken(OrderApiClient $api)
    {
        $api->forgetToken();
        return response()->json(['success' => true, 'message' => 'Token dihapus dari cache']);
    }

    private function proxy(callable $call, OrderApiClient $api)
    {
        try {
            $result = $call();
            $result['token'] = $api->tokenInfo();
            return response()->json($result);
        } catch (Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'token'   => $api->tokenInfo(),
            ], 502);
        }
    }
}
