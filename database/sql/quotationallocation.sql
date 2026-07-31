-- ============================================================
--  Alokasi Akunting (pecah Internal/Eksternal per item Quotation)
--  -- jalankan di Navicat
--  DB: erp
-- ============================================================
--  1 baris per (item quotation x tipe).
--  Contoh: quotationitem Qty 10 -> 2 baris: (Type=Y, Qty=6) + (Type=N, Qty=4).
--  Jika 1 tipe saja -> cukup 1 baris.
--  Aturan (dijaga di aplikasi): SUM(Qty semua tipe per item) = quotationitem.Qty (wajib habis).
-- ============================================================

CREATE TABLE IF NOT EXISTS `quotationallocation` (
    `ID`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `QuotID`     BIGINT UNSIGNED NOT NULL,                   -- = quotationitem.IDM (header quotation.ID)
    `QuotOrd`    INT UNSIGNED    NOT NULL,                   -- = quotationitem.Ordinal (item ke-berapa)
    `Type`       CHAR(1)         NOT NULL,                   -- 'Y' = Internal, 'N' = Eksternal
    `Qty`        INT             NOT NULL DEFAULT 0,         -- porsi qty untuk tipe ini
    `Status`     ENUM('Draft','Submitted') NOT NULL DEFAULT 'Draft',
    `EntryDate`  DATETIME        NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`ID`),
    UNIQUE KEY `uq_alloc_item_type` (`QuotID`, `QuotOrd`, `Type`),
    KEY `idx_alloc_quot` (`QuotID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
