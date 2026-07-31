-- ============================================================
--  PATCH DATA LAMA — anggap semua PO lama = EKSTERNAL (Type='N')
--  Jalankan SEKALI di Navicat. DB: erp
-- ============================================================
--  Tujuan: item quotation yang SUDAH dibuatkan PO tidak muncul lagi
--  di Get Items PO (biar tidak dibuat dobel). Yang belum di-PO & belum
--  dialokasi TIDAK muncul (harus lewat menu Alokasi Akunting dulu).
--
--  Cara kerja: availableItems menghitung sisa per tipe =
--      alokasi(tipe) - qty yang sudah dipesan PO tipe sama.
--  Maka kita: (1) set semua PO lama -> Eksternal, (2) buat alokasi
--  Eksternal Submitted sebesar qty quotation utk item yg sudah punya PO.
--  Hasil: sisa Eksternal = qty - ordered  (0 kalau sudah full -> hilang;
--  kalau baru sebagian -> sisanya tetap bisa dilanjut sebagai Eksternal).
-- ============================================================

-- Amankan dengan transaksi manual (opsional): START TRANSACTION; ... COMMIT;

-- 1) Semua PO lama dianggap Eksternal.
--    (Sesuai instruksi "anggap masuk eksternal semua" — termasuk PO yang
--     dulu bertipe Internal. Ini hanya mengubah kolom Type, bukan nomor SW.)
UPDATE purchaseorder
SET Type = 'N'
WHERE Type IS NULL OR Type = '' OR Type = 'Y';

-- 2) Backfill alokasi Eksternal (Submitted) utk tiap item quotation yang
--    SUDAH punya PO aktif (bukan dibatalkan). Sebesar qty quotation.
--    NOT EXISTS menjaga idempoten (tidak dobel bila sudah pernah dialokasi).
INSERT INTO quotationallocation (QuotID, QuotOrd, Type, Qty, Status, EntryDate)
SELECT QI.IDM, QI.Ordinal, 'N', QI.Qty, 'Submitted', NOW()
FROM quotationitem QI
WHERE EXISTS (
        SELECT 1
        FROM purchaseorderitem POI
        JOIN purchaseorder PO ON POI.IDM = PO.ID
        WHERE POI.LinkID = QI.IDM
          AND POI.LinkOrd = QI.Ordinal
          AND (PO.Active IS NULL OR PO.Active <> 'X')
      )
  AND NOT EXISTS (
        SELECT 1
        FROM quotationallocation A
        WHERE A.QuotID = QI.IDM
          AND A.QuotOrd = QI.Ordinal
      );

-- ── Verifikasi (opsional) ──
-- Item yang MASIH bersisa (akan muncul di Get Items sebagai Eksternal):
-- SELECT QI.IDM, QI.Ordinal, QI.Product, QI.Qty,
--        IFNULL(SUM(POX.Qty),0) Ordered,
--        QI.Qty - IFNULL(SUM(POX.Qty),0) SisaEksternal
-- FROM quotationallocation A
-- JOIN quotationitem QI ON QI.IDM=A.QuotID AND QI.Ordinal=A.QuotOrd
-- LEFT JOIN purchaseorderitem POX ON POX.LinkID=QI.IDM AND POX.LinkOrd=QI.Ordinal
-- LEFT JOIN purchaseorder POH ON POX.IDM=POH.ID AND POH.Type='N' AND (POH.Active IS NULL OR POH.Active<>'X')
-- WHERE A.Type='N' AND A.Status='Submitted'
-- GROUP BY QI.IDM, QI.Ordinal
-- HAVING SisaEksternal > 0;
