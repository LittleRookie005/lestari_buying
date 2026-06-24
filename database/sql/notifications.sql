-- ============================================================
--  Notifications (realtime status handoff Buyer <-> Supplier)
--  Jalankan di Navicat.  DB: erp
-- ============================================================
--
--  Dibuat oleh StatusTracker saat sebuah dokumen di-SUBMIT.
--  Penerima ditentukan dari ROLE pemilik modul (lawannya):
--    - modul milik Buyer  (PI, RFQ, PO)            -> notify Supplier
--    - modul milik Supplier (SO, PIF, QTN, SJ, INV) -> notify Admin Pembelian
--
--  Teks notifikasi TIDAK disimpan jadi (di-render lintas bahasa saat
--  ditampilkan dari resources/lang/*/notif.php memakai Module + Event).
-- ============================================================

CREATE TABLE IF NOT EXISTS `notifications` (
    `ID`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `RecipientLevel` VARCHAR(50)  NOT NULL,                  -- 'supplier' | 'admin pembelian'
    `RecipientSupplier` VARCHAR(255) NULL,                   -- opsional: batasi ke 1 supplier (NULL = semua)
    `Module`         VARCHAR(10)  NOT NULL,                  -- PI, SO, PIF, RFQ, QTN, PO, INV, SJ
    `Event`          VARCHAR(30)  NOT NULL DEFAULT 'submitted', -- submitted | received
    `DocID`          BIGINT UNSIGNED NOT NULL,               -- ID header dokumen
    `DocCode`        VARCHAR(80)  NULL,                      -- SW / RefNo untuk ditampilkan
    `OpenKey`        VARCHAR(80)  NULL,                      -- nilai parameter ?open= (SW/RefNo/ID)
    `Url`            VARCHAR(255) NULL,                      -- deep-link view-only
    `ActorName`      VARCHAR(80)  NULL,                      -- siapa yang melakukan aksi (UserEntry)
    `IsRead`         TINYINT(1)   NOT NULL DEFAULT 0,
    `created_at`     TIMESTAMP    NULL,
    `ReadAt`         TIMESTAMP    NULL,
    PRIMARY KEY (`ID`),
    KEY `idx_notif_recipient` (`RecipientLevel`, `IsRead`),
    KEY `idx_notif_doc` (`Module`, `DocID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
