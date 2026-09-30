<?php

namespace App\Support;

/**
 * DummyApiToken — token stateless (mirip JWT sederhana) untuk dummy API.
 *
 * Format: base64url(payload_json) . "." . base64url(hmac_sha256(payload, APP_KEY))
 * Payload: { sub, typ: access|refresh, iat, exp }
 *
 * Tidak butuh tabel/cache: validitas dicek dari signature + exp.
 */
class DummyApiToken
{
    public const ACCESS_TTL  = 3600;          // 60 menit
    public const REFRESH_TTL = 7 * 24 * 3600; // 7 hari

    public static function issue(string $sub, string $typ, int $ttl): string
    {
        $now     = time();
        $payload = json_encode([
            'sub' => $sub,
            'typ' => $typ,
            'iat' => $now,
            'exp' => $now + $ttl,
            'jti' => bin2hex(random_bytes(8)),
        ]);

        $p = self::b64($payload);
        return $p . '.' . self::b64(self::sign($p));
    }

    /**
     * @return array|null payload bila valid & belum expired, null bila tidak.
     *                    $error terisi 'invalid' | 'expired' | 'wrong_type'.
     */
    public static function verify(?string $token, string $expectedTyp, ?string &$error = null): ?array
    {
        $error = null;
        if (!$token || substr_count($token, '.') !== 1) {
            $error = 'invalid';
            return null;
        }

        [$p, $sig] = explode('.', $token, 2);

        if (!hash_equals(self::b64(self::sign($p)), $sig)) {
            $error = 'invalid';
            return null;
        }

        $payload = json_decode(self::unb64($p), true);
        if (!is_array($payload) || empty($payload['exp'])) {
            $error = 'invalid';
            return null;
        }
        if (($payload['typ'] ?? '') !== $expectedTyp) {
            $error = 'wrong_type';
            return null;
        }
        if (time() >= (int) $payload['exp']) {
            $error = 'expired';
            return null;
        }

        return $payload;
    }

    private static function sign(string $data): string
    {
        $key = (string) config('app.key');
        if (str_starts_with($key, 'base64:')) {
            $key = base64_decode(substr($key, 7));
        }
        return hash_hmac('sha256', $data, $key, true);
    }

    private static function b64(string $s): string
    {
        return rtrim(strtr(base64_encode($s), '+/', '-_'), '=');
    }

    private static function unb64(string $s): string
    {
        return base64_decode(strtr($s, '-_', '+/')) ?: '';
    }
}
