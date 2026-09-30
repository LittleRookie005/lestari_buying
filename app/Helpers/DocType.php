<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

/**
 * DocType — tipe dokumen Internal / Eksternal.
 *
 * Alokasi akunting memecah tiap item Quotation menjadi porsi Internal (Type='Y')
 * dan Eksternal (Type='N') SEBELUM PO dibuat, lalu tipe itu menurun ke dokumen
 * hilir: purchaseorder.Type -> purchaseinvoice.Type -> (surat jalan mengikuti
 * PO/INV yang ditariknya), dan technicianrequest mengikuti PO induknya.
 *
 * Dokumen Internal dicetak TANPA kop surat perusahaan (langsung ke judul),
 * dokumen Eksternal tetap memakai kop. Lihat @see self::isInternal().
 *
 * Dokumen hulu (Purchase Inquiry, RFQ, Supplier Offer, Quotation, RPI Final)
 * belum punya tipe — pemecahannya baru terjadi di Alokasi Akunting — dan
 * cetakannya dibuat TANPA kop sama sekali (dokumen kerja internal purchasing);
 * pengecekan Internal/Eksternal baru mulai berlaku di PO.
 */
class DocType
{
    public const INTERNAL = 'Y';
    public const EXTERNAL = 'N';

    /** Dokumen bertipe Internal? (Type kosong/null = dokumen lama -> dianggap Eksternal) */
    public static function isInternal($type): bool
    {
        return $type !== null && $type !== '' && (string) $type === self::INTERNAL;
    }

    /**
     * Surat jalan tidak menyimpan Type sendiri — tipenya diturunkan dari PO/INV
     * yang ditarik itemnya. Dianggap Internal hanya bila SEMUA sumber yang
     * diketahui tipenya bertipe Internal (campuran / tidak diketahui -> Eksternal,
     * artinya kop tetap dicetak).
     */
    public static function isInternalDeliveryNote($idSuratJalan): bool
    {
        if (!$idSuratJalan) {
            return false;
        }

        $r = DB::selectOne("
            SELECT
                SUM(CASE WHEN COALESCE(PO.Type, INV.Type) = ? THEN 1 ELSE 0 END) Internals,
                SUM(CASE WHEN COALESCE(PO.Type, INV.Type) IS NOT NULL
                          AND COALESCE(PO.Type, INV.Type) <> ''        THEN 1 ELSE 0 END) Known
            FROM surat_jalan_item SJI
            LEFT JOIN purchaseorder   PO  ON PO.ID  = SJI.RefPO_ID
            LEFT JOIN purchaseinvoice INV ON INV.ID = SJI.LinkID AND SJI.SourceType = 'PI'
            WHERE SJI.IDM = ?
        ", [self::INTERNAL, $idSuratJalan]);

        if (!$r || !$r->Known) {
            return false;
        }

        return (int) $r->Known === (int) $r->Internals;
    }
}
