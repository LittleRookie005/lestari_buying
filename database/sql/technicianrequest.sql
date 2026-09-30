-- ============================================================
--  Request Teknisi (Technician Request)
--  -- jalankan di Navicat
--  DB: erp
-- ============================================================
--  Alur:
--    1. Buyer centang "Request Teknisi" saat membuat PO
--       -> purchaseorder.ReqTechnician = 'Y'
--    2. PO di-Submit (Sent) -> supplier dapat notifikasi + tampil di dashboard
--    3. Supplier membuat dokumen Request Teknisi dari PO tsb, isi tiap baris
--       teknisi (nama, jenis, mesin dari item PO, pengalaman, bahasa,
--       estimasi datang, estimasi lama tinggal)
--    4. Supplier Submit -> buyer dapat notifikasi
-- ============================================================

-- ── 1. Flag "minta teknisi" di PO ───────────────────────────
ALTER TABLE `purchaseorder`
    ADD COLUMN `ReqTechnician` CHAR(1) NULL AFTER `Type`;   -- 'Y' = minta teknisi, NULL = tidak

-- ── 2. Header dokumen Request Teknisi ───────────────────────
CREATE TABLE IF NOT EXISTS `technicianrequest` (
    `ID`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `SW`         VARCHAR(50)     NULL,                      -- kode dokumen, mis. TRQ-2026/07/001
    `SWOrdinal`  INT UNSIGNED    NULL,                      -- nomor urut per bulan
    `LinkPO`     BIGINT UNSIGNED NOT NULL,                  -- = purchaseorder.ID (PO asal)
    `CodePO`     VARCHAR(50)     NULL,                      -- snapshot purchaseorder.SW
    `TransDate`  DATE            NULL,
    `Supplier`   VARCHAR(255)    NULL,
    `Remarks`    TEXT            NULL,
    `Status`     ENUM('Draft','Submitted') NOT NULL DEFAULT 'Draft',
    `Active`     CHAR(1)         NOT NULL DEFAULT 'A',      -- 'A' draft, 'P' submitted, 'C' cancel
    `UserName`   VARCHAR(100)    NULL,
    `EntryDate`  DATETIME        NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`ID`),
    KEY `idx_trq_po`       (`LinkPO`),
    KEY `idx_trq_supplier` (`Supplier`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── 3. Item = 1 baris per TEKNISI ───────────────────────────
--     Mesin diambil dari item PO (LinkID = purchaseorder.ID, LinkOrd = purchaseorderitem.Ordinal)
CREATE TABLE IF NOT EXISTS `technicianrequestitem` (
    `ID`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `IDM`            BIGINT UNSIGNED NOT NULL,              -- = technicianrequest.ID
    `Ordinal`        INT UNSIGNED    NOT NULL,
    `TechnicianName` VARCHAR(150)    NULL,                  -- nama teknisi
    `TechnicianType` VARCHAR(150)    NULL,                  -- teknisi apa (mis. Mekanik / Elektrik / Software)
    `Machine`        VARCHAR(255)    NULL,                  -- nama mesin (snapshot purchaseorderitem.Product)
    `MachineChinese` VARCHAR(255)    NULL,                  -- snapshot purchaseorderitem.ProductChinese
    `LinkID`         BIGINT UNSIGNED NULL,                  -- = purchaseorderitem.IDM (purchaseorder.ID)
    `LinkOrd`        INT UNSIGNED    NULL,                  -- = purchaseorderitem.Ordinal
    `Experience`     INT             NULL,                  -- pengalaman kerja (tahun)
    `Language`       ENUM('EN','ZH','BOTH') NOT NULL DEFAULT 'EN',  -- EN=Inggris, ZH=Mandarin, BOTH=keduanya
    `EstArrival`     DATE            NULL,                  -- estimasi tanggal datang
    `EstDuration`    INT             NULL,                  -- estimasi lama tinggal (hari)
    `Note`           VARCHAR(255)    NULL,
    PRIMARY KEY (`ID`),
    UNIQUE KEY `uq_trqi_line` (`IDM`, `Ordinal`),
    KEY `idx_trqi_link` (`LinkID`, `LinkOrd`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
