<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\DummyApiToken;
use Illuminate\Http\Request;

/**
 * DummyOrderApiController — API dummy untuk testing client /documentation
 * sebelum API real tersedia.
 *
 * Routes (routes/api.php):
 *   POST /api/login          {username, password}  -> access_token (60 mnt) + refresh_token
 *   POST /api/refresh        {refresh_token}       -> access_token baru + refresh_token baru
 *   GET  /api/orders         (Bearer access_token) -> list order
 *   GET  /api/orders/{id}    (Bearer access_token) -> header + items
 *
 * Kredensial login: DUMMY_API_USERNAME / DUMMY_API_PASSWORD di .env
 * (default admin / secret).
 */
class DummyOrderApiController extends Controller
{
    // ── Auth ───────────────────────────────────────────────────
    public function login(Request $request)
    {
        $username = (string) $request->input('username', '');
        $password = (string) $request->input('password', '');

        $validUser = (string) config('services.dummy_api.username');
        $validPass = (string) config('services.dummy_api.password');

        if ($username === '' || !hash_equals($validUser, $username) || !hash_equals($validPass, $password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid username or password',
            ], 401);
        }

        return response()->json($this->tokenResponse($username));
    }

    public function refresh(Request $request)
    {
        $payload = DummyApiToken::verify($request->input('refresh_token'), 'refresh', $error);

        if (!$payload) {
            return response()->json([
                'success' => false,
                'code'    => $error === 'expired' ? 'refresh_token_expired' : 'invalid_refresh_token',
                'message' => $error === 'expired' ? 'Refresh token expired, please login again' : 'Invalid refresh token',
            ], 401);
        }

        return response()->json($this->tokenResponse($payload['sub']));
    }

    private function tokenResponse(string $sub): array
    {
        return [
            'success'       => true,
            'token_type'    => 'Bearer',
            'access_token'  => DummyApiToken::issue($sub, 'access', DummyApiToken::ACCESS_TTL),
            'expires_in'    => DummyApiToken::ACCESS_TTL,
            'refresh_token' => DummyApiToken::issue($sub, 'refresh', DummyApiToken::REFRESH_TTL),
        ];
    }

    // ── Orders ─────────────────────────────────────────────────
    public function orders(Request $request)
    {
        $list = array_map(function ($o) {
            $items = $o['items'];
            unset($o['items']);
            $o['total_item']  = count($items);
            $o['grand_total'] = array_sum(array_column($items, 'total'));
            return $o;
        }, self::dummyOrders());

        return response()->json([
            'success' => true,
            'data'    => array_values($list),
            'meta'    => ['total' => count($list)],
        ]);
    }

    public function order($id)
    {
        $order = self::dummyOrders()[(int) $id] ?? null;

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ], 404);
        }

        $order['total_item']  = count($order['items']);
        $order['grand_total'] = array_sum(array_column($order['items'], 'total'));

        return response()->json([
            'success' => true,
            'data'    => $order,
        ]);
    }

    // ── Data dummy ─────────────────────────────────────────────
    private static function dummyOrders(): array
    {
        $mk = function (int $ordinal, string $product, float $qty, string $uom, float $price, string $note = '') {
            return [
                'ordinal' => $ordinal,
                'product' => $product,
                'qty'     => $qty,
                'uom'     => $uom,
                'price'   => $price,
                'total'   => round($qty * $price, 2),
                'note'    => $note,
            ];
        };

        return [
            1 => [
                'id'            => 1,
                'code'          => 'ORD-2026-0001',
                'trans_date'    => '2026-09-01',
                'delivery_date' => '2026-10-01',
                'supplier'      => 'LG',
                'currency'      => 'USD',
                'exchange_rate' => 16250,
                'payment_term'  => '30 Days',
                'status'        => 'Sent',
                'remarks'       => 'Kirim via laut, packing kayu.',
                'items'         => [
                    $mk(1, 'Polishing Machine 2HP',      2,  'UNIT', 1250.00, 'Termasuk motor'),
                    $mk(2, 'Ultrasonic Cleaner 10L',     1,  'UNIT',  480.00),
                    $mk(3, 'Casting Flask 4x6 inch',     20, 'PCS',    12.50),
                ],
            ],
            2 => [
                'id'            => 2,
                'code'          => 'ORD-2026-0002',
                'trans_date'    => '2026-09-05',
                'delivery_date' => '2026-09-25',
                'supplier'      => 'LG',
                'currency'      => 'CNY',
                'exchange_rate' => 2280,
                'payment_term'  => 'Cash In Advance',
                'status'        => 'Sent',
                'remarks'       => '',
                'items'         => [
                    $mk(1, 'Diamond Burr Set 30pcs',    5,  'SET',   85.00),
                    $mk(2, 'Ring Sizer Aluminium',      10, 'PCS',    6.00,  'Ukuran US 1-15'),
                ],
            ],
            3 => [
                'id'            => 3,
                'code'          => 'ORD-2026-0003',
                'trans_date'    => '2026-09-12',
                'delivery_date' => '2026-11-01',
                'supplier'      => 'LG',
                'currency'      => 'IDR',
                'exchange_rate' => 1,
                'payment_term'  => '14 Days',
                'status'        => 'Draft',
                'remarks'       => 'Menunggu konfirmasi stok.',
                'items'         => [
                    $mk(1, 'Silver Grain 999',          500, 'GRAM',  14500),
                    $mk(2, 'Borax Powder 1kg',          3,   'PACK',  45000),
                    $mk(3, 'Crucible Graphite #6',      4,   'PCS',  120000),
                    $mk(4, 'Flux Casting 500gr',        2,   'PACK',  95000, 'Merk bebas'),
                ],
            ],
        ];
    }
}
