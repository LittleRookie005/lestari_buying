<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * ApiKeyAuth — proteksi endpoint server-to-server (ERPNext -> Laravel).
 *
 * Client mengirim header `X-API-Key: <key>` (atau `Authorization: Bearer <key>`).
 * Key dibandingkan dengan ERPNEXT_API_KEY di .env (config services.erpnext.api_key).
 */
class ApiKeyAuth
{
    public function handle(Request $request, Closure $next)
    {
        $expected = (string) config('services.erpnext.api_key');
        $given    = (string) ($request->header('X-API-Key') ?: $request->bearerToken());

        if ($expected === '' || $given === '' || !hash_equals($expected, $given)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: invalid API key',
            ], 401);
        }

        return $next($request);
    }
}
