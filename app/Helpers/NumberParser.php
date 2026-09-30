<?php

namespace App\Helpers;

/**
 * NumberParser — ubah input angka dari form (yang mungkin masih berformat
 * pemisah ribuan) menjadi float untuk disimpan ke kolom DOUBLE.
 *
 * Diterima: "1000.5", "1,000.5", "1,000,000", "1.000,5" (gaya lama), "1000,5" (gaya lama), 1000
 * Frontend (NumFmt.unformat) normalnya sudah mengirim angka polos;
 * ini pengaman bila string berformat tetap terkirim.
 */
class NumberParser
{
    public static function toFloat($value): float
    {
        if ($value === null || $value === '') {
            return 0.0;
        }
        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }

        $s = preg_replace('/\s+/', '', (string) $value);
        $hasDot   = str_contains($s, '.');
        $hasComma = str_contains($s, ',');

        if ($hasDot && $hasComma) {
            // pemisah yang muncul terakhir dianggap desimal
            if (strrpos($s, ',') > strrpos($s, '.')) {
                $s = str_replace(',', '.', str_replace('.', '', $s));   // 1.000,5 -> 1000.5 (gaya lama)
            } else {
                $s = str_replace(',', '', $s);                          // 1,000.5 -> 1000.5
            }
        } elseif ($hasComma) {
            $s = preg_match('/^-?\d{1,3}(,\d{3})+$/', $s)
                ? str_replace(',', '', $s)                              // 1,000 / 1,000,000 -> ribuan
                : str_replace(',', '.', $s);                            // 1000,5 -> 1000.5 (gaya lama)
        }
        // hanya titik -> desimal (1000.5, 1.234); tidak ada tebakan ribuan-bertitik lagi

        return is_numeric($s) ? (float) $s : 0.0;
    }

    /**
     * Format angka untuk tampilan (print, email, list) — standar internasional:
     * koma ribuan, titik desimal. Bilangan bulat tanpa desimal; bila ada desimal
     * minimal 2 digit, maksimal 4. Sama dengan NumFmt.format() di JS.
     *   60        -> "60"
     *   60.5      -> "60.50"
     *   1000      -> "1,000"
     *   1000000.25-> "1,000,000.25"
     *   0.125     -> "0.125"
     *   null / '' -> $empty (default '-')
     */
    public static function fmt($value, int $maxDecimals = 4, int $minDecimals = 2, string $empty = '-'): string
    {
        if ($value === null || $value === '') {
            return $empty;
        }

        $n = round(self::toFloat($value), $maxDecimals);

        if (floor($n) == $n) {
            return number_format($n, 0, '.', ',');
        }

        [$int, $dec] = explode('.', number_format($n, $maxDecimals, '.', ','));
        $dec = str_pad(rtrim($dec, '0'), $minDecimals, '0');

        return $int . '.' . $dec;
    }
}
