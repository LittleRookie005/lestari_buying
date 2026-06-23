-- ============================================================
--  Email Log + Assign To (gaya ERPNext)  -- jalankan di Navicat
--  DB: erp
-- ============================================================

-- ── 1) Riwayat email yang dikirim saat submit dokumen ──
CREATE TABLE IF NOT EXISTS `email_logs` (
    `ID`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `Module`     VARCHAR(10)  NOT NULL,                 -- PI, SO, RFQ, dst
    `DocID`      BIGINT UNSIGNED NOT NULL,              -- ID header dokumen (purchaseinquiry.ID)
    `DocCode`    VARCHAR(60)  NULL,                     -- mis. RPI 22/06/26/001
    `Recipient`  VARCHAR(255) NOT NULL,                 -- satu baris per email tujuan
    `Subject`    VARCHAR(255) NULL,
    `Status`     ENUM('Sent','Failed') NOT NULL DEFAULT 'Sent',
    `Error`      TEXT NULL,
    `SentBy`     VARCHAR(50)  NULL,                     -- users.name (session UserEntry)
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`ID`),
    KEY `idx_emaillog_doc` (`Module`, `DocID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── 2) Assign To (assignee = alamat email, bisa beberapa email per dokumen) ──
CREATE TABLE IF NOT EXISTS `document_assignments` (
    `ID`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `Module`         VARCHAR(10)  NOT NULL,
    `DocID`          BIGINT UNSIGNED NOT NULL,
    `DocCode`        VARCHAR(60)  NULL,
    `AssignedEmail`  VARCHAR(255) NOT NULL,             -- email yang di-assign
    `AssignedBy`     VARCHAR(50)  NULL,                 -- users.name pembuat tugas (session UserEntry)
    `Description`    TEXT NULL,
    `Status`         ENUM('Open','Closed') NOT NULL DEFAULT 'Open',
    `created_at`     TIMESTAMP NULL,
    `ClosedAt`       TIMESTAMP NULL,
    PRIMARY KEY (`ID`),
    UNIQUE KEY `uq_assignment_doc_email` (`Module`, `DocID`, `AssignedEmail`),
    KEY `idx_assignment_doc` (`Module`, `DocID`),
    KEY `idx_assignment_email` (`AssignedEmail`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
