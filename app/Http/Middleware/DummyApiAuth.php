<?php

namespace App\Http\Middleware;

use App\Support\DummyApiToken;
use Closure;
use Illuminate\Http\Request;

/**
 * DummyApiAuth — cek `Authorization: Bearer <access_token>` untuk dummy API.
 * Token expired -> 401 dengan code `token_expired` supaya client tahu harus refresh.
 */
class DummyApiAuth
{
    public function handle(Request $request, Closure $next)
    {
        $payload = DummyApiToken::verify($request->bearerToken(), 'access', $error);

        if (!$payload) {
            $message = match ($error) {
                'expired'    => 'Token expired',
                'wrong_type' => 'Access token required (refresh token given)',
                default      => 'Unauthenticated',
            };
            return response()->json([
                'success' => false,
                'code'    => $error === 'expired' ? 'token_expired' : 'unauthenticated',
                'message' => $message,
            ], 401);
        }

        $request->attributes->set('api_user', $payload['sub']);

        return $next($request);
    }
}
