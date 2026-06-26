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
     * tiap penerima berdiri sendiri. Selalu kirim juga salinan ke 'superuser'
     * agar superuser punya baris sendiri — kalau superuser tandai dibaca,
     * penerima asli TIDAK ikut terbaca.
     */
    private static function dispatch(string $recipient, string $module, string $event, $id, array $doc): void
    {
        $base = [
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

        $rows = [];

        // Baris untuk penerima asli (admin pembelian / supplier).
        $rows[] = $base + [
            'RecipientLevel'    => $recipient,
            'RecipientSupplier' => $recipient === 'supplier' ? ($doc['supplier'] ?? null) : null,
        ];

        // Baris terpisah untuk superuser (status baca independen).
        if ($recipient !== 'superuser') {
            $rows[] = $base + [
                'RecipientLevel'    => 'superuser',
                'RecipientSupplier' => null,
            ];
        }

        DB::table('notifications')->insert($rows);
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

            case 'SO':
                $r = DB::selectOne("SELECT RefNo, Supplier FROM supplieroffer WHERE ID = ?", [$id]);
                if (!$r) return null;
                return ['code' => $r->RefNo, 'open' => $r->RefNo, 'supplier' => $r->Supplier ?? null,
                        'url' => '/Buying/SupplierOffer?open=' . urlencode($r->RefNo)];

            case 'PIF':
                $r = DB::selectOne("SELECT RefNo, Supplier FROM rpifinal WHERE ID = ?", [$id]);
                if (!$r) return null;
                return ['code' => $r->RefNo, 'open' => $r->RefNo, 'supplier' => $r->Supplier ?? null,
                        'url' => '/Buying/RPIFinal?open=' . urlencode($r->RefNo)];

            case 'RFQ':
                $r = DB::selectOne("SELECT RefNo FROM requestquotation WHERE ID = ?", [$id]);
                if (!$r) return null;
                return ['code' => $r->RefNo, 'open' => $r->RefNo, 'supplier' => null,
                        'url' => '/Buying/RequestQuotation?open=' . urlencode($r->RefNo)];

            case 'QTN':
                $r = DB::selectOne("SELECT RefNo FROM quotation WHERE ID = ?", [$id]);
                if (!$r) return null;
                return ['code' => $r->RefNo, 'open' => $r->RefNo, 'supplier' => null,
                        'url' => '/Buying/Quotation?open=' . urlencode($r->RefNo)];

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
        }
        return null;
    }
}
