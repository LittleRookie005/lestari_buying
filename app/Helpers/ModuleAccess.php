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
        'supplier'        => ['SO', 'RPIF', 'QTN', 'SJ', 'INV', 'TRQ'],
        // superuser = owner semua (ditangani di isViewOnly)
    ];

    /**
     * Approver = boleh melihat list modul + meng-approve dokumen,
     * TAPI tidak boleh create/edit/submit. Aksi approve digating di controller/view.
     * Semua level akunting hanya menangani modul PO.
     */
    private static array $approvers = [
        'admin akunting 1' => ['PO', 'ALLOC'],
        'admin akunting 2' => ['PO', 'ALLOC'],
        'admin akunting 3' => ['PO', 'ALLOC'],
        'manager akunting' => ['PO', 'ALLOC'],
    ];

    /**
     * true jika level tsb approver MURNI (akunting) untuk modul tsb —
     * hanya boleh approve, tidak boleh create/edit/submit. Superuser TIDAK termasuk
     * di sini agar tetap punya aksi buyer penuh.
     */
    public static function isApprover(string $level, string $module): bool
    {
        $level  = strtolower(trim($level));
        $module = strtoupper(trim($module));
        return in_array($module, self::$approvers[$level] ?? [], true);
    }

    /**
     * true jika level tsb BOLEH meng-approve dokumen modul tsb.
     * = approver akunting ATAU superuser (superuser bisa segalanya).
     */
    public static function canApprove(string $level, string $module): bool
    {
        $level = strtolower(trim($level));
        return $level === 'superuser' || self::isApprover($level, $module);
    }

    /** Semua modul yang menjadi milik (editable) role tersebut. */
    public static function ownedModules(string $level): array
    {
        $level = strtolower(trim($level));
        if ($level === 'superuser') {
            return ['PI', 'SO', 'RPIF', 'RFQ', 'QTN', 'PO', 'INV', 'SJ', 'ALLOC', 'TRQ'];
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
        // Approver (akunting) boleh lihat list penuh modulnya; aksi dibatasi terpisah.
        if (self::isApprover($level, $module)) {
            return false;
        }
        return !in_array(strtoupper(trim($module)), self::ownedModules($level), true);
    }
}
