<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

/**
 * Notifier — buat notifikasi saat status dokumen procurement berubah (submit).
 *
 * Alur handoff Buyer <-> Supplier:
 *   PI (Buyer) -> SO (Supplier) -> PIF (Supplier) -> RFQ (Buyer)
 *   -> QTN (Supplier) -> PO (Buyer) -> SJ (Supplier) -> INV (Supplier)
 *
 * Penerima = ROLE LAWAN dari pemilik modul. Teks tidak disimpan jadi;
 * di-render lintas bahasa saat ditampilkan (lihat NotificationController).
 *
 * Dipanggil dari StatusTracker. Dibungkus try/catch supaya kegagalan
 * notifikasi tidak pernah merusak transaksi utama.
 */
class Notifier
{
    // Pemilik (editable owner) tiap modul.
    private static array $ownerRole = [
        'PI'  => 'admin pembelian',
        'RFQ' => 'admin pembelian',
        'PO'  => 'admin pembelian',
        'SO'  => 'supplier',
        'PIF' => 'supplier',
        'QTN' => 'supplier',
        'SJ'  => 'supplier',
        'INV' => 'supplier',
        'TRQ' => 'supplier',   // Request Teknisi diisi supplier -> submit memberi tahu buyer
    ];

    // Level akunting yang menerima notifikasi approval PO (Waiting Approval).
    private static array $accountingLevels = [
        'admin akunting 1',
        'admin akunting 2',
        'admin akunting 3',
        'manager akunting',
    ];

    /**
     * Panggil setelah sebuah dokumen di-SUBMIT.
     */
    public static function onSubmit(string $module, $id): void
    {
        $module = strtoupper($module);
        try {
            if (!isset(self::$ownerRole[$module])) return;

            $recipient = self::$ownerRole[$module] === 'supplier'
                ? 'admin pembelian'   // modul milik supplier -> beri tahu buyer
                : 'supplier';         // modul milik buyer -> beri tahu supplier

            $doc = self::resolveDoc($module, $id);
            if (!$doc) return;

            self::dispatch($recipient, $module, 'submitted', $id, $doc);
        } catch (\Throwable $e) {
            // jangan pernah ganggu flow utama
            \Log::warning('Notifier.onSubmit failed', ['module' => $module, 'id' => $id, 'err' => $e->getMessage()]);
        }
    }

    /**
     * Panggil saat Buyer mengirim PO ke Akunting (Draft -> Waiting Approval).
     * Memberi tahu SEMUA level akunting agar bisa review / revisi.
     * Superuser TIDAK diberi tahu (lihat catatan di dispatch()).
     */
    public static function onSendToAccounting($poId): void
    {
        try {
            $doc = self::resolveDoc('PO', $poId);
            if (!$doc) return;

            self::dispatchToAccounting('PO', 'approval', $poId, $doc);
        } catch (\Throwable $e) {
            \Log::warning('Notifier.onSendToAccounting failed', ['id' => $poId, 'err' => $e->getMessage()]);
        }
    }

    /**
     * Panggil saat PO yang mencentang "Request Teknisi" dikirim ke supplier.
     * Memberi tahu supplier bahwa selain barang, buyer juga meminta teknisi —
     * supplier lalu mengisi dokumen Request Teknisi dari PO tersebut.
     */
    public static function onTechnicianRequested($poId): void
    {
        try {
            $doc = self::resolveDoc('PO', $poId);
            if (!$doc) return;

            // Arahkan langsung ke form pembuatan Request Teknisi dari PO ini.
            $doc['url'] = '/Buying/TechnicianRequest?po=' . $poId;

            self::dispatch('supplier', 'PO', 'technician', $poId, $doc);
        } catch (\Throwable $e) {
            \Log::warning('Notifier.onTechnicianRequested failed', ['id' => $poId, 'err' => $e->getMessage()]);
        }
    }

    /**
     * Panggil saat Buyer mengonfirmasi penerimaan Surat Jalan (Received).
     * Memberi tahu supplier bahwa barang sudah diterima.
     */
    public static function onConfirmSJ($sjId): void
    {
        try {
            $doc = self::resolveDoc('SJ', $sjId);
            if (!$doc) return;

            self::dispatch('supplier', 'SJ', 'received', $sjId, $doc);
        } catch (\Throwable $e) {
            \Log::warning('Notifier.onConfirmSJ failed', ['id' => $sjId, 'err' => $e->getMessage()]);
        }
    }

    /**
     * Insert satu baris notifikasi PER penerima, supaya status baca (IsRead)
     * tiap penerima berdiri sendiri.
     *
     * CATATAN: Superuser sengaja TIDAK lagi diberi salinan notifikasi. Blok
     * pembuatan baris 'superuser' di-comment (bukan dihapus) — jika suatu saat
     * superuser perlu ikut menerima notifikasi, tinggal uncomment blok tersebut.
     */
    private static function dispatch(string $recipient, string $module, string $event, $id, array $doc): void
    {
        $base = self::buildBase($module, $event, $id, $doc);

        $rows = [];

        // Baris untuk penerima asli (admin pembelian / supplier).
        $rows[] = $base + [
            'RecipientLevel'    => $recipient,
            'RecipientSupplier' => $recipient === 'supplier' ? ($doc['supplier'] ?? null) : null,
        ];

        // ── Salinan untuk superuser (di-nonaktifkan) ──────────────────────
        // Baris terpisah untuk superuser (status baca independen).
        // Uncomment blok ini bila superuser perlu ikut menerima notifikasi.
        // if ($recipient !== 'superuser') {
        //     $rows[] = $base + [
        //         'RecipientLevel'    => 'superuser',
        //         'RecipientSupplier' => null,
        //     ];
        // }

        DB::table('notifications')->insert($rows);
    }

    /**
     * Insert notifikasi approval PO untuk SEMUA level akunting (satu baris
     * per level, status baca independen). Superuser tidak diikutkan.
     */
    private static function dispatchToAccounting(string $module, string $event, $id, array $doc): void
    {
        $base = self::buildBase($module, $event, $id, $doc);

        $rows = [];
        foreach (self::$accountingLevels as $level) {
            $rows[] = $base + [
                'RecipientLevel'    => $level,
                'RecipientSupplier' => null,
            ];
        }

        // ── Salinan untuk superuser (di-nonaktifkan) ──────────────────────
        // Uncomment blok ini bila superuser perlu ikut menerima notifikasi.
        // $rows[] = $base + [
        //     'RecipientLevel'    => 'superuser',
        //     'RecipientSupplier' => null,
        // ];

        if (!empty($rows)) {
            DB::table('notifications')->insert($rows);
        }
    }

    /** Field dasar sebuah baris notifikasi (dipakai bersama semua dispatcher). */
    private static function buildBase(string $module, string $event, $id, array $doc): array
    {
        return [
            'Module'     => $module,
            'Event'      => $event,
            'DocID'      => $id,
            'DocCode'    => $doc['code'] ?? null,
            'OpenKey'    => $doc['open'] ?? null,
            'Url'        => $doc['url'] ?? null,
            'ActorName'  => session('UserEntry') ?? session('fullname') ?? null,
            'IsRead'     => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'ReadAt'     => null,
        ];
    }

    /**
     * Resolusi dokumen -> [code, open, url, supplier].
     *   open = nilai parameter ?open= (deep-link view-only, sama spt recents dashboard)
     */
    private static function resolveDoc(string $module, $id): ?array
    {
        switch ($module) {
            case 'PI':
                $r = DB::selectOne("SELECT SW, Supplier FROM purchaseinquiry WHERE ID = ?", [$id]);
                if (!$r) return null;
                return ['code' => $r->SW, 'open' => $r->SW, 'supplier' => $r->Supplier ?? null,
                        'url' => '/Buying/PurchaseInquiry?open=' . urlencode($r->SW)];

            // Partial offer: 1 PI bisa punya banyak SO/PIF/RFQ/QTN, jadi deep-link
            // memakai ?open_id=<ID dokumen pembuka form> bukan RefNo.
            case 'SO':
                $r = DB::selectOne("SELECT RefNo, Seq, Supplier FROM supplieroffer WHERE ID = ?", [$id]);
                if (!$r) return null;
                return ['code' => $r->RefNo . ' - ' . $r->Seq, 'open' => (string) $id, 'supplier' => $r->Supplier ?? null,
                        'url' => '/Buying/SupplierOffer?open_id=' . $id];

            case 'PIF':
                $r = DB::selectOne("SELECT R.RefNo, R.LinkSO, R.Supplier, S.Seq FROM rpifinal R LEFT JOIN supplieroffer S ON S.ID = R.LinkSO WHERE R.ID = ?", [$id]);
                if (!$r) return null;
                return ['code' => $r->RefNo . ' - F' . ($r->Seq ?? 1), 'open' => (string) $r->LinkSO, 'supplier' => $r->Supplier ?? null,
                        'url' => '/Buying/RPIFinal?open_id=' . $r->LinkSO];

            case 'RFQ':
                $r = DB::selectOne("SELECT RefNo, LinkPIF FROM requestquotation WHERE ID = ?", [$id]);
                if (!$r) return null;
                return ['code' => $r->RefNo, 'open' => (string) $r->LinkPIF, 'supplier' => null,
                        'url' => '/Buying/RequestQuotation?open_id=' . $r->LinkPIF];

            case 'QTN':
                $r = DB::selectOne("SELECT RefNo, LinkID FROM quotation WHERE ID = ?", [$id]);
                if (!$r) return null;
                return ['code' => $r->RefNo, 'open' => (string) $r->LinkID, 'supplier' => null,
                        'url' => '/Buying/Quotation?open_id=' . $r->LinkID];

            case 'PO':
                $r = DB::selectOne("SELECT SW, Supplier FROM purchaseorder WHERE ID = ?", [$id]);
                if (!$r) return null;
                return ['code' => $r->SW, 'open' => (string) $id, 'supplier' => $r->Supplier ?? null,
                        'url' => '/Buying/PurchaseOrder?open=' . $id];

            case 'INV':
                $r = DB::selectOne("SELECT SW, Supplier FROM purchaseinvoice WHERE ID = ?", [$id]);
                if (!$r) return null;
                return ['code' => $r->SW, 'open' => (string) $id, 'supplier' => $r->Supplier ?? null,
                        'url' => '/Buying/PurchaseInvoice?open=' . $id];

            case 'SJ':
                $r = DB::selectOne("SELECT SW, Supplier FROM surat_jalan WHERE ID = ?", [$id]);
                if (!$r) return null;
                return ['code' => $r->SW, 'open' => (string) $id, 'supplier' => $r->Supplier ?? null,
                        'url' => '/Buying/DeliveryNote?open=' . $id];

            case 'TRQ':
                $r = DB::selectOne("SELECT SW, Supplier FROM technicianrequest WHERE ID = ?", [$id]);
                if (!$r) return null;
                return ['code' => $r->SW, 'open' => (string) $id, 'supplier' => $r->Supplier ?? null,
                        'url' => '/Buying/TechnicianRequest?open=' . $id];
        }
        return null;
    }
}
