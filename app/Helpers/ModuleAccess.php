<?php

namespace App\Helpers;

/**
 * ModuleAccess — sumber kebenaran kepemilikan modul per role.
 *
 * Modul (key pendek): PI, SO, RPIF, RFQ, QTN, PO, INV, SJ
 * Level (lowercase session('LevelUser')): 'admin pembelian', 'supplier', 'superuser'
 *
 * Owner  = bisa create/submit + lihat list penuh + semua status (termasuk Draft).
 * ViewOnly = hanya lihat 1 record dari dashboard, hanya Active='P', tanpa create/submit.
 */
class ModuleAccess
{
    private static array $owned = [
        'admin pembelian' => ['PI', 'RFQ', 'PO'],
        'supplier'        => ['SO', 'RPIF', 'QTN', 'SJ', 'INV'],
        // superuser = owner semua (ditangani di isViewOnly)
    ];

    /** Semua modul yang menjadi milik (editable) role tersebut. */
    public static function ownedModules(string $level): array
    {
        $level = strtolower(trim($level));
        if ($level === 'superuser') {
            return ['PI', 'SO', 'RPIF', 'RFQ', 'QTN', 'PO', 'INV', 'SJ'];
        }
        return self::$owned[$level] ?? [];
    }

    /**
     * true jika modul ini hanya boleh dilihat (read-only) oleh role tsb.
     * Superuser tidak pernah view-only.
     */
    public static function isViewOnly(string $level, string $module): bool
    {
        $level = strtolower(trim($level));
        if ($level === 'superuser') {
            return false;
        }
        return !in_array(strtoupper(trim($module)), self::ownedModules($level), true);
    }
}
