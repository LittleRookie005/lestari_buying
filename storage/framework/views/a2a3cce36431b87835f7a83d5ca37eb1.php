<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Purchase Information - <?php echo e($Header->SW ?? ''); ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        @page {
            size: A4 portrait;
            margin: 8mm 10mm;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            font-size: 8pt;
            color: #222;
            background: #fff;
            line-height: 1.4;
        }

        /* ══ KOP SURAT ══ */
        .kop-surat {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 8px;
            border-bottom: 3px double #222;
            margin-bottom: 10px;
        }
        .kop-logo { width: 55px; height: 55px; flex-shrink: 0; }
        .kop-logo img { width: 100%; height: 100%; object-fit: contain; }
        .kop-logo-placeholder {
            width: 55px; height: 55px;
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
        .surat-title { text-align: center; margin-bottom: 10px; }
        .surat-title h1 {
            font-size: 11pt; font-weight: 700; color: #111;
            text-transform: uppercase; letter-spacing: 2px;
            text-decoration: underline; text-underline-offset: 3px;
        }
        .surat-title .title-cn { font-size: 8pt; color: #777; margin-top: 2px; }

        /* ══ META SURAT ══ */
        .surat-meta { margin-bottom: 10px; font-size: 8pt; }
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
        .items-table { width: 100%; border-collapse: collapse; font-size: 6.5pt; margin-bottom: 10px; }
        /* .items-table thead tr { background: #222; color: #fff; } */
        .items-table thead th {
            padding: 4px 3px; text-align: center; font-weight: 600;
            font-size: 6.5pt; border: 1px solid #ddd;
            white-space: nowrap; vertical-align: middle;
        }
        .items-table thead th .th-cn {
            display: block; font-size: 5.5pt; font-weight: 400;
            color: rgba(255,255,255,0.55); margin-top: 1px;
        }
        .items-table tbody tr { border-bottom: 1px solid #ddd; }
        .items-table tbody tr.group-start td { border-top: 1.5px solid #888; }
        .items-table tbody tr:nth-child(even) { background: #fafafa; }
        .items-table tbody td {
            padding: 3px 3px; text-align: center; vertical-align: middle;
            border: 1px solid #ddd; color: #333; font-size: 6.5pt; word-break: break-word;
        }
        .items-table tbody td.td-left { text-align: left; }
        .items-table tbody td.td-no { font-weight: 700; color: #111; font-size: 7.5pt; }

        /* Photo */
        .photo-cell { width: 48px; min-width: 48px; }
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

        /* ══ TANDA TANGAN ══ */
        .signature-section {
            margin-top: 18px; display: flex;
            justify-content: space-between; align-items: flex-start;
        }
        .signature-block { text-align: center; min-width: 140px; }
        .signature-role { font-size: 7.5pt; font-weight: 600; color: #333; margin-bottom: 1px; }
        .signature-role-cn { font-size: 6pt; color: #999; }
        .signature-space { height: 50px; }
        .signature-line { border-bottom: 1px solid #333; margin-bottom: 3px; }
        .signature-name { font-size: 7pt; color: #555; font-style: italic; }

        /* ══ FOOTER ══ */
        .doc-footer {
            margin-top: 12px; border-top: 1px solid #ddd; padding-top: 5px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .footer-note { font-size: 6pt; color: #999; font-style: italic; }
        .footer-print { font-size: 6pt; color: #bbb; text-align: right; }

        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .page-break { page-break-before: always; }
        }
    </style>
</head>
<body onload="window.print()">
<div class="paper">

    <div class="kop-surat">
        <div class="kop-logo"><img src="<?php echo asset('assets/images/' . session('Logo')); ?>" alt="Logo"></div>
        <div class="kop-text">
            <div class="kop-company">PT. Lestari Mulia Sentosa</div>
            <div class="kop-company-cn">乐达利有限公司</div>
            
        </div>
    </div>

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

    <table class="items-table">
        <thead>
            <tr>
                <th style="width:3%">No.</th>
                <th class="photo-cell">Photo RPI<span class="th-cn">请购图片</span></th>
                <th class="photo-cell">Photo Supplier<span class="th-cn">供应商图片</span></th>
                <th>Product Name<span class="th-cn">英文名称</span></th>
                <th>Chinese Name<span class="th-cn">中文名称</span></th>
                <th style="width:4%">Qty<span class="th-cn">数量</span></th>
                <th style="width:4%">UOM<span class="th-cn">单位</span></th>
                <th style="width:5%">Curr<span class="th-cn">货币</span></th>
                <th style="width:8%">Price<span class="th-cn">单价</span></th>
                <?php if(session('LevelUser') == "Superuser"): ?>
                    <th>Supplier<span class="th-cn">供应商</span></th>
                <?php endif; ?>
                <th>Note<span class="th-cn">说明</span></th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 0; ?>
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $details     = $item->Detail ?? [];
                    $detailCount = count($details) > 0 ? count($details) : 1;
                    $no++;
                ?>
                <?php if(count($details) > 0): ?>
                    <?php $__currentLoopData = $details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $di => $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="<?php echo e($di === 0 ? 'group-start' : ''); ?>">
                        <?php if($di === 0): ?>
                        <td class="td-no" rowspan="<?php echo e($detailCount); ?>"><?php echo e($no); ?></td>
                        <?php endif; ?>
                        <?php if($di === 0): ?>
                        <td class="photo-cell" rowspan="<?php echo e($detailCount); ?>">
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
                        <td class="td-left" rowspan="<?php echo e($detailCount); ?>"><?php echo e($item->Product ?? '-'); ?></td>
                        <?php endif; ?>
                        <?php if($di === 0): ?>
                        <td class="td-left" rowspan="<?php echo e($detailCount); ?>"><?php echo e($item->ProdChinese ?? '-'); ?></td>
                        <?php endif; ?>
                        <?php if($di === 0): ?>
                        <td rowspan="<?php echo e($detailCount); ?>"><?php echo e($item->Qty ?? '-'); ?></td>
                        <?php endif; ?>
                        <?php if($di === 0): ?>
                        <td rowspan="<?php echo e($detailCount); ?>"><?php echo e($item->UOM ?? '-'); ?></td>
                        <?php endif; ?>
                        <td><span class="badge-currency"><?php echo e($detail->Kurs ?? '-'); ?></span></td>
                        <td><span class="price-val"><?php echo e(isset($detail->Price) ? number_format($detail->Price, 2) : '-'); ?></span></td>
                        <?php if(session('LevelUser') == "Superuser"): ?>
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
                    <td><?php echo e($item->Qty ?? '-'); ?></td>
                    <td><?php echo e($item->UOM ?? '-'); ?></td>
                    <td>-</td><td>-</td><td>-</td><td>-</td>
                </tr>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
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