<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * OrderApiClient — client ke API order eksternal dengan login + refresh token otomatis.
 *
 * Alur:
 *   1. Ambil token dari cache. Bila belum ada / akan expired (< 60 dtk) -> refresh.
 *   2. Refresh gagal (refresh token expired/invalid) -> login ulang.
 *   3. Request pakai Bearer token. Kalau server tetap balas 401 (mis. token dicabut),
 *      paksa refresh/login sekali lalu ulangi request.
 *
 * Config: config/services.php -> 'order_api' (base_url, username, password, timeout).
 * Bentuk respons login/refresh yang diasumsikan (sesuaikan di parseTokenResponse()):
 *   { access_token, refresh_token, expires_in }
 */
class OrderApiClient
{
    private const CACHE_KEY = 'order_api.token';
    private const SKEW      = 60; // detik; refresh sebelum benar-benar expired

    private string $baseUrl;
    private string $username;
    private string $password;
    private int    $timeout;
    private string $hostHeader;

    public function __construct()
    {
        $cfg = config('services.order_api');

        $this->baseUrl    = rtrim((string) ($cfg['base_url'] ?? ''), '/');
        $this->username   = (string) ($cfg['username'] ?? '');
        $this->password   = (string) ($cfg['password'] ?? '');
        $this->timeout    = (int) ($cfg['timeout'] ?? 30);
        // Opsional: header Host kustom, dipakai saat base_url menunjuk ke IP
        // (mis. http://172.17.0.1 dari dalam Docker) tapi nginx butuh nama vhost.
        $this->hostHeader = (string) ($cfg['host_header'] ?? '');

        if ($this->baseUrl === '') {
            throw new RuntimeException('ORDER_API_BASE_URL belum diisi di .env');
        }
    }

    // ── Public API ─────────────────────────────────────────────
    public function orders(array $query = []): array
    {
        return $this->get('/orders', $query);
    }

    public function order($id): array
    {
        return $this->get('/orders/' . $id);
    }

    /** Info token saat ini (untuk debug di halaman /documentation). */
    public function tokenInfo(): array
    {
        $t = Cache::get(self::CACHE_KEY);
        if (!$t) {
            return ['has_token' => false];
        }
        return [
            'has_token'   => true,
            'expires_at'  => date('Y-m-d H:i:s', $t['expires_at']),
            'expires_in'  => max(0, $t['expires_at'] - time()),
            'obtained_by' => $t['obtained_by'] ?? null,
        ];
    }

    public function forgetToken(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    // ── Request dengan retry sekali saat 401 ──────────────────
    public function get(string $path, array $query = []): array
    {
        $response = $this->request('get', $path, $query, $this->accessToken());

        if ($response->status() === 401) {
            // Log::info('OrderApiClient: 401 dari server, refresh token lalu ulangi', ['path' => $path]);
            $response = $this->request('get', $path, $query, $this->accessToken(true));
        }

        if ($response->failed()) {
            throw new RuntimeException(sprintf(
                'API %s gagal (HTTP %d): %s',
                $path,
                $response->status(),
                $response->json('message') ?? $response->body()
            ));
        }

        return $response->json() ?? [];
    }

    private function request(string $method, string $path, array $query, string $token): Response
    {
        return $this->http()
            ->withToken($token)
            ->{$method}($this->baseUrl . $path, $query);
    }

    /** Pending request dasar: Accept JSON, timeout, dan header Host bila diset. */
    private function http(): PendingRequest
    {
        $req = Http::acceptJson()->timeout($this->timeout);

        if ($this->hostHeader !== '') {
            $req = $req->withHeaders(['Host' => $this->hostHeader]);
        }

        return $req;
    }

    // ── Token management ───────────────────────────────────────
    /**
     * Kembalikan access token yang valid. $force = true -> abaikan cache,
     * coba refresh dulu, bila gagal login ulang.
     */
    private function accessToken(bool $force = false): string
    {
        $cached = Cache::get(self::CACHE_KEY);

        if (!$force && $cached && ($cached['expires_at'] - self::SKEW) > time()) {
            return $cached['access_token'];
        }

        if ($cached && !empty($cached['refresh_token'])) {
            try {
                return $this->refresh($cached['refresh_token'])['access_token'];
            } catch (RuntimeException $e) {
                Log::warning('OrderApiClient: refresh gagal, login ulang', ['error' => $e->getMessage()]);
            }
        }

        return $this->login()['access_token'];
    }

    private function login(): array
    {
        $response = $this->http()
            ->post($this->baseUrl . '/login', [
                'username' => $this->username,
                'password' => $this->password,
            ]);

        if ($response->failed()) {
            $this->forgetToken();
            throw new RuntimeException('Login API gagal (HTTP ' . $response->status() . '): ' . ($response->json('message') ?? $response->body()));
        }

        return $this->storeToken($this->parseTokenResponse($response->json() ?? []), 'login');
    }

    private function refresh(string $refreshToken): array
    {
        $response = $this->http()
            ->post($this->baseUrl . '/refresh', [
                'refresh_token' => $refreshToken,
            ]);

        if ($response->failed()) {
            throw new RuntimeException('Refresh token gagal (HTTP ' . $response->status() . '): ' . ($response->json('message') ?? $response->body()));
        }

        $parsed = $this->parseTokenResponse($response->json() ?? []);

        // Sebagian API tidak mengembalikan refresh token baru saat refresh -> pakai yang lama.
        if (empty($parsed['refresh_token'])) {
            $parsed['refresh_token'] = $refreshToken;
        }

        return $this->storeToken($parsed, 'refresh');
    }

    /**
     * Satu-satunya tempat yang tahu bentuk JSON login/refresh dari server.
     * Kalau API real berbeda (mis. data.token, expires_at), sesuaikan di sini.
     */
    private function parseTokenResponse(array $json): array
    {
        $data = $json['data'] ?? $json;

        $access = $data['access_token'] ?? $data['token'] ?? null;
        if (!$access) {
            throw new RuntimeException('Respons token tidak berisi access_token: ' . json_encode($json));
        }

        return [
            'access_token'  => $access,
            'refresh_token' => $data['refresh_token'] ?? null,
            'expires_in'    => (int) ($data['expires_in'] ?? 3600),
        ];
    }

    private function storeToken(array $t, string $obtainedBy): array
    {
        $t['expires_at']  = time() + $t['expires_in'];
        $t['obtained_by'] = $obtainedBy;

        // Simpan lebih lama dari access token supaya refresh_token masih ada
        // di cache setelah access token expired.
        Cache::put(self::CACHE_KEY, $t, now()->addDays(30));

        return $t;
    }
}