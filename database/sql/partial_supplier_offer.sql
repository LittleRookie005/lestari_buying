-- ============================================================
--  PARTIAL SUPPLIER OFFER — 1 PI bisa punya banyak Supplier Offer
--  Jalankan SEKALI di Navicat. DB: erp
-- ============================================================
--  Konsep baru:
--    PI (10 baris) -> SO #1 (6 baris) -> RPI Final #1 -> RFQ #1 -> QTN #1
--                  -> SO #2 (4 baris) -> RPI Final #2 -> RFQ #2 -> QTN #2
--
--  Rantai lama hanya lewat RefNo (= PI.SW) sehingga 1:1. Sekarang tiap
--  dokumen hilir menyimpan ID dokumen hulunya:
--    supplieroffer.Seq        : urutan SO di dalam satu PI (1, 2, 3 ...)
--    rpifinal.LinkSO          : FK -> supplieroffer.ID
--    requestquotation.LinkPIF : FK -> rpifinal.ID
--    quotation.LinkID         : FK -> requestquotation.ID (sudah ada)
-- ============================================================

-- 1) Kolom baru
ALTER TABLE supplieroffer
    ADD COLUMN Seq INT NOT NULL DEFAULT 1 COMMENT 'Urutan SO dalam 1 PI' AFTER RefNo,
    ADD INDEX idx_supplieroffer_refno (RefNo);

ALTER TABLE rpifinal
    ADD COLUMN LinkSO INT NULL COMMENT 'FK ke supplieroffer.ID' AFTER RefNo,
    ADD INDEX idx_rpifinal_linkso (LinkSO);

ALTER TABLE requestquotation
    ADD COLUMN LinkPIF BIGINT NULL COMMENT 'FK ke rpifinal.ID' AFTER RefNo,
    ADD INDEX idx_requestquotation_linkpif (LinkPIF);

-- 2) Backfill data lama (semua 1:1, jadi Seq = urutan ID per RefNo)
UPDATE supplieroffer S
JOIN (
    SELECT ID, ROW_NUMBER() OVER (PARTITION BY RefNo ORDER BY ID) AS rn
    FROM supplieroffer
) T ON T.ID = S.ID
SET S.Seq = T.rn;

UPDATE rpifinal R
JOIN (
    SELECT RefNo, MIN(ID) AS ID FROM supplieroffer GROUP BY RefNo
) S ON S.RefNo = R.RefNo
SET R.LinkSO = S.ID
WHERE R.LinkSO IS NULL;

UPDATE requestquotation Q
JOIN (
    SELECT RefNo, MIN(ID) AS ID FROM rpifinal GROUP BY RefNo
) F ON F.RefNo = Q.RefNo
SET Q.LinkPIF = F.ID
WHERE Q.LinkPIF IS NULL;

-- ── Verifikasi (opsional) ──
-- SELECT ID, RefNo, Seq, Status FROM supplieroffer ORDER BY RefNo, Seq;
-- SELECT ID, RefNo, LinkSO, Status FROM rpifinal WHERE LinkSO IS NULL;
-- SELECT ID, RefNo, LinkPIF, Status FROM requestquotation WHERE LinkPIF IS NULL;
