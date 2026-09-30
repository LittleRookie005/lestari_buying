<?php
    // ── Pilihan orientasi: portrait (default) atau landscape ──
    $orientation = request('orientation', 'portrait');
    $isLandscape = $orientation === 'landscape';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Purchase Information - <?php echo e($Header->SW ?? ''); ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        /* Ukuran halaman ikut orientasi yang dipilih */
        @page {
            size: A4 <?php echo e($isLandscape ? 'landscape' : 'portrait'); ?>;
            margin: 8mm 10mm;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            font-size: 8pt;
            color: #222;
            background: #fff;
            line-height: 1.4;
        }

        /* ══ TOGGLE ORIENTASI (tidak ikut tercetak) ══ */
        .orientation-toggle {
            display: flex; align-items: center; gap: 8px;
            margin-bottom: 12px; font-size: 9pt; color: #555;
        }
        .orientation-toggle .ot-label { font-weight: 600; }
        .orientation-toggle a {
            text-decoration: none; padding: 4px 14px;
            border: 1px solid #ccc; border-radius: 5px;
            color: #333; background: #f7f7f7; transition: .15s;
        }
        .orientation-toggle a:hover { background: #eee; }
        .orientation-toggle a.active {
            background: #222; color: #fff; border-color: #222;
        }

        /* ══ KOP SURAT ══ */
        .kop-surat {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 6px;
            border-bottom: 3px double #222;
            margin-bottom: 8px;
        }
        .kop-logo { width: 48px; height: 48px; flex-shrink: 0; }
        .kop-logo img { width: 100%; height: 100%; object-fit: contain; }
        .kop-logo-placeholder {
            width: 48px; height: 48px;
            border: 1.5px solid #999;
            border-radius: 4px;
            display: flex; align-items: center; justify-content: center;
            font-size: 6.5pt; color: #999; text-align: center; flex-shrink: 0;
        }
        .kop-text { flex: 1; }
        .kop-company {
            font-size: 14pt; font-weight: 800; color: #111;
            letter-spacing: 0.8px; text-transform: uppercase;
        }
        .kop-company-cn { font-size: 9pt; color: #555; margin-top: 1px; }
        .kop-address { font-size: 6.5pt; color: #666; margin-top: 3px; line-height: 1.3; }

        /* ══ JUDUL SURAT ══ */
        .surat-title { text-align: center; margin-bottom: 8px; }
        .surat-title h1 {
            font-size: 11pt; font-weight: 700; color: #111;
            text-transform: uppercase; letter-spacing: 2px;
            text-decoration: underline; text-underline-offset: 3px;
        }
        .surat-title .title-cn { font-size: 8pt; color: #777; margin-top: 2px; }

        /* ══ META SURAT ══ */
        .surat-meta { margin-bottom: 8px; font-size: 8pt; }
        .surat-meta table { border-collapse: collapse; }
        .surat-meta td { padding: 1.5px 0; vertical-align: top; }
        .surat-meta .meta-label { font-weight: 600; color: #333; width: 130px; font-size: 7.5pt; }
        .surat-meta .meta-sep { width: 12px; text-align: center; color: #999; }
        .surat-meta .meta-value { color: #222; }

        .status-badge {
            display: inline-block; padding: 1px 8px; border-radius: 3px;
            font-size: 7pt; font-weight: 700;
            background: #f5f5f5; color: #333; border: 1px solid #ccc;
        }

        /* ══ TABLE ══ */
        /* border-collapse: separate => tiap sel gambar border sendiri; sel rowspan jadi kotak utuh
           tanpa garis grid menembus di tengah (fix artefak collapse+rowspan di html2canvas/PDF). */
        .items-table { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 6.5pt; margin-bottom: 8px;
            border-top: 1px solid #ddd; border-left: 1px solid #ddd;
            table-layout: fixed; }                          /* lebar kolom tetap → sama persis di semua halaman */
        .items-table thead { display: table-header-group; } /* header berulang otomatis tiap halaman */
        .items-table th, .items-table td { border-right: 1px solid #ddd; border-bottom: 1px solid #ddd; }
        /* .items-table thead tr { background: #222; color: #fff; } */
        .items-table thead th {
            padding: 4px 3px; text-align: center; font-weight: 600;
            font-size: 6.5pt;
            white-space: nowrap; vertical-align: middle;
        }
        .items-table thead th .th-cn {
            display: block; font-size: 5.5pt; font-weight: 400;
            color: rgba(255,255,255,0.55); margin-top: 1px;
        }
        /* Satu produk = satu <tbody>; rowspan untuk kolom info produk. Grup tak dipotong antar-halaman. */
        .items-table tbody.po-group { page-break-inside: avoid; break-inside: avoid; }
        /* Paksa pindah halaman SEBELUM item ke-4 → halaman 1 berisi tepat 3 item (hanya mode landscape >3 item) */
        .items-table tbody.break-before { page-break-before: always; break-before: page; }
        .items-table tbody tr.group-start td { border-top: 1.5px solid #888; }
        .items-table tbody td {
            padding: 3px 3px; text-align: center; vertical-align: middle;
            color: #333; font-size: 6.5pt; word-break: break-word;
        }
        .items-table tbody td.td-left { text-align: left; }
        .items-table tbody td.td-no { font-weight: 700; color: #111; font-size: 7.5pt; }

        /* Lebar kolom tetap (dipakai <colgroup>) — identik di semua halaman */
        .col-no   { width: 3%;  }
        .col-photo{ width: 14%; }
        .col-name { width: 13%; }
        .col-qty  { width: 4%;  }
        .col-uom  { width: 4%;  }
        .col-curr { width: 5%;  }
        .col-price{ width: 6%;  }
        .col-supplier { width: 11%; }
        .col-note { width: 15%; }

        /* Photo */
        .photo-cell img {
            width: 40px; height: 40px; object-fit: cover;
            border-radius: 2px; border: 1px solid #ccc;
            display: block; margin: 0 auto;
        }
        .no-photo-box {
            width: 40px; height: 40px; background: #f5f5f5;
            border-radius: 2px; border: 1px dashed #ccc;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto; font-size: 5pt; color: #bbb;
            text-align: center; line-height: 1.2;
        }
        .chinese-photos { display: flex; flex-wrap: wrap; gap: 2px; justify-content: center; }
        .chinese-photos img {
            width: 30px; height: 30px; object-fit: cover;
            border-radius: 2px; border: 1px solid #ccc;
        }

        .badge-currency {
            display: inline-block; background: #f0f0f0; color: #333;
            border-radius: 2px; padding: 0px 4px;
            font-size: 6pt; font-weight: 700; border: 1px solid #ccc;
        }
        .price-val { font-weight: 700; color: #111; font-size: 6.5pt; }

        /* ══════════════════════════════════════════════════════════
           MODE LANDSCAPE
           - items-table-ls      : dokumen ≤3 item → semua + ttd di 1 halaman.
                                   Gambar 105px (dibatasi karena harus muat bareng kop + ttd).
           - items-table-ls-big  : dokumen >3 item → halaman 1 dipaksa tepat 3 item,
                                   halaman selanjutnya mengalir se-cukupnya kertas.
                                   Karena hal.1 tak perlu ttd & hal.2+ tak ada kop,
                                   gambar bisa jauh lebih besar (130px).
           ══════════════════════════════════════════════════════════ */
        .items-table-ls { font-size: 8pt; }
        .items-table-ls thead th { font-size: 8pt; padding: 6px 4px; }
        .items-table-ls tbody td { font-size: 8pt; padding: 5px 4px; }
        .items-table-ls tbody td.td-no { font-size: 10pt; }
        .items-table-ls .badge-currency { font-size: 7.5pt; padding: 1px 6px; }
        .items-table-ls .price-val { font-size: 8pt; }
        .items-table-ls .chinese-photos { gap: 3px; }

        /* ── Gambar landscape STANDAR (≤3 item) : 105px ── */
        .items-table-ls .photo-cell img { width: 105px; height: 105px; }
        .items-table-ls .no-photo-box   { width: 105px; height: 105px; font-size: 8pt; }
        .items-table-ls .chinese-photos img { width: 54px; height: 54px; }

        /* ── Gambar landscape BESAR (>3 item) : 130px — override rule di atas ── */
        .items-table-ls-big .photo-cell img { width: 130px; height: 130px; }
        .items-table-ls-big .no-photo-box   { width: 130px; height: 130px; font-size: 8pt; }
        .items-table-ls-big .chinese-photos img { width: 64px; height: 64px; }

        /* ══ TANDA TANGAN ══ */
        .signature-section {
            margin-top: 8px; display: flex;
            justify-content: space-between; align-items: flex-start;
            /* section TIDAK di-avoid → mengalir menempel di bawah item terakhir */
        }
        .signature-block { text-align: center; min-width: 140px; page-break-inside: avoid; break-inside: avoid; }
        .signature-role { font-size: 7.5pt; font-weight: 600; color: #333; margin-bottom: 1px; }
        .signature-role-cn { font-size: 6pt; color: #999; }
        .signature-space { height: 34px; }
        .signature-line { border-bottom: 1px solid #333; margin-bottom: 3px; }
        .signature-name { font-size: 7pt; color: #555; font-style: italic; }

        /* ══ FOOTER ══ */
        .doc-footer {
            margin-top: 6px; border-top: 1px solid #ddd; padding-top: 4px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .footer-note { font-size: 6pt; color: #999; font-style: italic; }
        .footer-print { font-size: 6pt; color: #bbb; text-align: right; }

        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .page-break { page-break-before: always; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
<?php echo $__env->make('components._print_actions', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<?php echo $__env->make('components._print_orientation', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<div class="paper">

    

    <div class="surat-title">
        <h1>Request Purchase Information</h1>
        <div class="title-cn">购买信息申请</div>
    </div>

    <div class="surat-meta">
        <table>
            <tr>
                <td class="meta-label">Doc No · 单据号</td>
                <td class="meta-sep">:</td>
                <td class="meta-value"><strong><?php echo e($Header->SW ?? '-'); ?></strong></td>
            </tr>
            <tr>
                <td class="meta-label">TransDate · 日期</td>
                <td class="meta-sep">:</td>
                <td class="meta-value"><?php echo e(isset($Header->TransDate) ? \Carbon\Carbon::parse($Header->TransDate)->format('d M Y') : '-'); ?></td>
            </tr>
            <tr>
                <td class="meta-label">Ref. No (RPI) · 参考号</td>
                <td class="meta-sep">:</td>
                <td class="meta-value"><?php echo e($Header->RefNo ?? $Header->Code ?? '-'); ?></td>
            </tr>
            
            <?php if(!empty($Header->Remarks)): ?>
            <tr>
                <td class="meta-label">Remarks · 备注</td>
                <td class="meta-sep">:</td>
                <td class="meta-value"><?php echo e($Header->Remarks); ?></td>
            </tr>
            <?php endif; ?>
        </table>
    </div>

    
    <?php
        $isSuper   = session('LevelUser') == "Superuser";
        $totalItem = count($items);
        $manyItems = $isLandscape && $totalItem > 3;   // aktifkan mode "hal.1 = 3 item + gambar besar"
        $no = 0;
    ?>
    <table class="items-table <?php echo e($isLandscape ? 'items-table-ls' : ''); ?> <?php echo e($manyItems ? 'items-table-ls-big' : ''); ?>">
        <colgroup>
            <col class="col-no">
            <col class="col-photo">
            <col class="col-photo">
            <col class="col-name">
            <col class="col-name">
            <col class="col-qty">
            <col class="col-uom">
            <col class="col-curr">
            <col class="col-price">
            <?php if($isSuper): ?><col class="col-supplier"><?php endif; ?>
            <col class="col-note">
        </colgroup>
        <thead>
            <tr>
                <th>No.</th>
                <th>Photo RPI<span class="th-cn">请购图片</span></th>
                <th>Photo Supplier<span class="th-cn">供应商图片</span></th>
                <th>Product Name<span class="th-cn">英文名称</span></th>
                <th>Chinese Name<span class="th-cn">中文名称</span></th>
                <th>Qty<span class="th-cn">数量</span></th>
                <th>UOM<span class="th-cn">单位</span></th>
                <th>Curr<span class="th-cn">货币</span></th>
                <th>Price<span class="th-cn">单价</span></th>
                <?php if($isSuper): ?><th>Supplier<span class="th-cn">供应商</span></th><?php endif; ?>
                <th>Note<span class="th-cn">说明</span></th>
            </tr>
        </thead>
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $details     = $item->Detail ?? [];
                $detailCount = count($details);
                $span        = $detailCount > 0 ? $detailCount : 1;
                $no++;
                // Item ke-4 memicu pindah halaman → halaman 1 berisi tepat 3 item
                $breakClass  = ($manyItems && $no === 4) ? 'break-before' : '';
            ?>
            
            <tbody class="po-group <?php echo e($breakClass); ?>">
            <?php if($detailCount > 0): ?>
                <?php $__currentLoopData = $details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $di => $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="<?php echo e($di === 0 ? 'group-start' : ''); ?>">
                    <?php if($di === 0): ?>
                    <td class="td-no" rowspan="<?php echo e($span); ?>"><?php echo e($no); ?></td>
                    <td class="photo-cell" rowspan="<?php echo e($span); ?>">
                        <?php if($item->Photo): ?>
                            <img src="<?php echo e(asset('/upload/PurchaseInquiry/Photo/' . $item->Photo)); ?>" onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                        <?php else: ?>
                            <div class="no-photo-box">No<br>Photo</div>
                        <?php endif; ?>
                    </td>
                    <?php endif; ?>
                    <td class="photo-cell">
                        <?php
                            $chinesePhotos = json_decode($detail->PhotoChinese ?? '[]', true);
                            if (!is_array($chinesePhotos)) { $chinesePhotos = $detail->PhotoChinese ? [$detail->PhotoChinese] : []; }
                        ?>
                        <?php if(count($chinesePhotos) > 0): ?>
                            <div class="chinese-photos">
                                <?php $__currentLoopData = $chinesePhotos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <img src="<?php echo e(asset('/upload/SupplierOffer/Photo/' . $photo)); ?>" onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php else: ?>
                            <div class="no-photo-box">No<br>Photo</div>
                        <?php endif; ?>
                    </td>
                    <?php if($di === 0): ?>
                    <td class="td-left" rowspan="<?php echo e($span); ?>"><?php echo e($item->Product ?? '-'); ?></td>
                    <td class="td-left" rowspan="<?php echo e($span); ?>"><?php echo e($item->ProdChinese ?? '-'); ?></td>
                    <td rowspan="<?php echo e($span); ?>"><?php echo e(\App\Helpers\NumberParser::fmt($item->Qty ?? null)); ?></td>
                    <td rowspan="<?php echo e($span); ?>"><?php echo e($item->UOM ?? '-'); ?></td>
                    <?php endif; ?>
                    <td><span class="badge-currency"><?php echo e($detail->Kurs ?? '-'); ?></span></td>
                    <td><span class="price-val"><?php echo e(isset($detail->Price) ? \App\Helpers\NumberParser::fmt($detail->Price) : '-'); ?></span></td>
                    <?php if($isSuper): ?>
                        <td class="td-left"><?php echo e($detail->Supplier ?? '-'); ?></td>
                    <?php endif; ?>
                    <td class="td-left"><?php echo e($detail->Note ?? '-'); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
                <tr class="group-start">
                    <td class="td-no"><?php echo e($no); ?></td>
                    <td class="photo-cell">
                        <?php if($item->Photo): ?>
                            <img src="<?php echo e(asset('/upload/PurchaseInquiry/Photo/' . $item->Photo)); ?>" onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                        <?php else: ?>
                            <div class="no-photo-box">No<br>Photo</div>
                        <?php endif; ?>
                    </td>
                    <td class="photo-cell"><div class="no-photo-box">No<br>Photo</div></td>
                    <td class="td-left"><?php echo e($item->Product ?? '-'); ?></td>
                    <td class="td-left"><?php echo e($item->ProdChinese ?? '-'); ?></td>
                    <td><?php echo e(\App\Helpers\NumberParser::fmt($item->Qty ?? null)); ?></td>
                    <td><?php echo e($item->UOM ?? '-'); ?></td>
                    <td>-</td><td>-</td>
                    <?php if($isSuper): ?><td>-</td><?php endif; ?>
                    <td><?php echo e($item->NotePI); ?></td>
                </tr>
            <?php endif; ?>
            </tbody>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>

    <div class="signature-section">
        <div class="signature-block">
            <div class="signature-role">Approved By</div>
            <div class="signature-role-cn">批准人</div>
            <div class="signature-space"></div>
            <div class="signature-line"></div>
            
        </div>
        <div class="signature-block">
            <div class="signature-role">Prepared By</div>
            <div class="signature-role-cn">制单人</div>
            <div class="signature-space"></div>
            <div class="signature-line"></div>
            
        </div>
    </div>

    <div class="doc-footer">
        
        <div class="footer-print">Printed: <?php echo e(now()->format('d M Y, H:i')); ?> WIB · <?php echo e($Header->SW ?? ''); ?></div>
    </div>

</div>
</body>
</html><?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseInquiry/print.blade.php ENDPATH**/ ?>