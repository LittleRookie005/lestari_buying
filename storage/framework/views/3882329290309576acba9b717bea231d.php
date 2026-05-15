<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Offer Summary - <?php echo e($Header->SW ?? ''); ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        @page {
            size: A4 landscape;
            margin: 10mm 12mm;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            font-size: 9pt;
            color: #1a1a2e;
            background: #fff;
            line-height: 1.4;
        }

        /* ── Document Header ── */
        .doc-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #1a237e;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }
        .company-name {
            font-size: 13pt;
            font-weight: 700;
            color: #1a237e;
            letter-spacing: 0.3px;
        }
        .company-sub {
            font-size: 7.5pt;
            color: #666;
            margin-top: 3px;
        }
        .doc-title {
            font-size: 15pt;
            font-weight: 700;
            color: #283593;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-align: right;
        }
        .doc-title-cn {
            font-size: 9pt;
            color: #7986cb;
            margin-top: 2px;
            text-align: right;
        }

        /* ── Info Grid ── */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 6px;
            background: #f5f7ff;
            border: 1px solid #c5cae9;
            border-radius: 4px;
            padding: 8px 10px;
            margin-bottom: 10px;
        }
        .info-label {
            font-size: 6.5pt;
            font-weight: 700;
            color: #7986cb;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 2px;
        }
        .info-value {
            font-size: 9pt;
            font-weight: 600;
            color: #1a1a2e;
        }
        .info-item.full { grid-column: span 4; }

        /* ── Status Badge ── */
        .status-badge {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 3px;
            font-size: 8pt;
            font-weight: 700;
        }
        .status-sent    { background: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7; }
        .status-draft   { background: #fff8e1; color: #f57f17; border: 1px solid #ffe082; }
        .status-default { background: #e8eaf6; color: #283593; border: 1px solid #c5cae9; }

        /* ── Table ── */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8pt;
            margin-bottom: 12px;
        }
        .items-table thead tr {
            background: #283593;
            color: #fff;
        }
        .items-table thead th {
            padding: 6px 5px;
            text-align: center;
            font-weight: 600;
            font-size: 7.5pt;
            border: 1px solid #1a237e;
            white-space: nowrap;
            vertical-align: middle;
        }
        .items-table thead th .th-cn {
            display: block;
            font-size: 6.5pt;
            font-weight: 400;
            color: rgba(255,255,255,0.65);
            margin-top: 1px;
        }
        .items-table tbody tr { border-bottom: 1px solid #e8eaf0; }
        .items-table tbody tr.group-start td { border-top: 2px solid #7986cb; }
        .items-table tbody tr:nth-child(even) { background: #f8f9ff; }
        .items-table tbody td {
            padding: 5px 5px;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #e0e3ef;
            color: #37474f;
        }
        .items-table tbody td.td-left { text-align: left; }
        .items-table tbody td.td-no {
            font-weight: 700;
            color: #283593;
            font-size: 9pt;
        }

        /* ── Photo ── */
        .photo-cell { width: 72px; min-width: 72px; }
        .photo-cell img {
            width: 62px; height: 62px;
            object-fit: cover;
            border-radius: 3px;
            border: 1px solid #dee2e6;
            display: block;
            margin: 0 auto;
        }
        .no-photo-box {
            width: 62px; height: 62px;
            background: #f0f0f0;
            border-radius: 3px;
            border: 1px dashed #ccc;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            font-size: 6pt;
            color: #bbb;
            text-align: center;
            line-height: 1.3;
        }
        .chinese-photos {
            display: flex;
            flex-wrap: wrap;
            gap: 2px;
            justify-content: center;
        }
        .chinese-photos img {
            width: 42px; height: 42px;
            object-fit: cover;
            border-radius: 3px;
            border: 1px solid #dee2e6;
        }

        /* ── Badge Currency ── */
        .badge-currency {
            display: inline-block;
            background: #e8eaf6;
            color: #283593;
            border-radius: 3px;
            padding: 1px 6px;
            font-size: 7.5pt;
            font-weight: 700;
            border: 1px solid #c5cae9;
        }

        /* ── Price ── */
        .price-val { font-weight: 700; color: #1a237e; }

        /* ── Footer ── */
        .doc-footer {
            border-top: 1px solid #c5cae9;
            padding-top: 8px;
            margin-top: 4px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .signature-block { text-align: center; width: 150px; }
        .signature-line {
            border-bottom: 1px solid #555;
            margin-bottom: 4px;
            height: 44px;
        }
        .signature-label { font-size: 7pt; color: #666; }
        .print-info { font-size: 7pt; color: #999; text-align: right; }

        /* ── Print ── */
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .page-break { page-break-before: always; }
        }
    </style>
</head>
<body onload="window.print()">

<div class="paper">

    
    <div class="doc-header">
        <div>
            <div class="company-name">PT. Cinyie Jewellry Equipment Indonesia</div>
            <div class="company-sub">Purchasing Department &nbsp;·&nbsp; Buying Division</div>
        </div>
        <div>
            <div class="doc-title">Supplier Offer Summary</div>
            <div class="doc-title-cn">供应商报价汇总</div>
        </div>
    </div>

    
    <div class="info-grid">
        <div class="info-item">
            <div class="info-label">Document No. · 单据号</div>
            <div class="info-value"><?php echo e($Header->SW ?? '-'); ?></div>
        </div>
        <div class="info-item">
            <div class="info-label">Trans Date · 交易日期</div>
            <div class="info-value">
                <?php echo e(isset($Header->TransDate) ? \Carbon\Carbon::parse($Header->TransDate)->format('d M Y') : '-'); ?>

            </div>
        </div>
        <div class="info-item">
            <div class="info-label">Ref. No (PI) · 参考号</div>
            <div class="info-value"><?php echo e($Header->RefNo ?? $Header->Code ?? '-'); ?></div>
        </div>
        <div class="info-item">
            <div class="info-label">Status · 状态</div>
            <div class="info-value">
                <?php
                    $status    = $Header->Status ?? '-';
                    $statusCls = match(strtolower($status)) {
                        'sent'  => 'status-sent',
                        'draft' => 'status-draft',
                        default => 'status-default',
                    };
                ?>
                <span class="status-badge <?php echo e($statusCls); ?>"><?php echo e($status); ?></span>
            </div>
        </div>
        <?php if(!empty($Header->Remarks)): ?>
        <div class="info-item full">
            <div class="info-label">Remarks · 备注</div>
            <div class="info-value" style="font-weight:400;"><?php echo e($Header->Remarks); ?></div>
        </div>
        <?php endif; ?>
    </div>

    
    <table class="items-table">
        <thead>
            <tr>
                <th style="width:3%">No.</th>
                <th class="photo-cell">Photo PI<span class="th-cn">请购图片</span></th>
                <th class="photo-cell">Photo Supplier<span class="th-cn">供应商图片</span></th>
                <th style="min-width:90px;">Product Name<span class="th-cn">英文名称</span></th>
                <th style="min-width:80px;">Chinese Name<span class="th-cn">中文名称</span></th>
                <th style="width:5%">Qty<span class="th-cn">数量</span></th>
                <th style="width:5%">UOM<span class="th-cn">单位</span></th>
                <th style="width:6%">Currency<span class="th-cn">货币</span></th>
                <th style="width:9%">Price<span class="th-cn">单价</span></th>
                <th style="min-width:80px;">Supplier<span class="th-cn">供应商</span></th>
                <th style="min-width:80px;">Note<span class="th-cn">说明</span></th>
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
                                <img src="<?php echo e(asset('/upload/PurchaseInquiry/Photo/' . $item->Photo)); ?>"
                                     onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                            <?php else: ?>
                                <div class="no-photo-box">No<br>Photo</div>
                            <?php endif; ?>
                        </td>
                        <?php endif; ?>

                        
                        <td class="photo-cell">
                            <?php
                                $chinesePhotos = json_decode($detail->PhotoChinese ?? '[]', true);
                                if (!is_array($chinesePhotos)) {
                                    $chinesePhotos = $detail->PhotoChinese ? [$detail->PhotoChinese] : [];
                                }
                            ?>
                            <?php if(count($chinesePhotos) > 0): ?>
                                <div class="chinese-photos">
                                    <?php $__currentLoopData = $chinesePhotos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <img src="<?php echo e(asset('/upload/SupplierOffer/Photo/' . $photo)); ?>"
                                             onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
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

                        
                        <td class="td-left"><?php echo e($detail->Supplier ?? '-'); ?></td>

                        
                        <td class="td-left"><?php echo e($detail->Note ?? '-'); ?></td>

                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php else: ?>
                <tr class="group-start">
                    <td class="td-no"><?php echo e($no); ?></td>
                    <td class="photo-cell">
                        <?php if($item->Photo): ?>
                            <img src="<?php echo e(asset('/upload/PurchaseInquiry/Photo/' . $item->Photo)); ?>"
                                 onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                        <?php else: ?>
                            <div class="no-photo-box">No<br>Photo</div>
                        <?php endif; ?>
                    </td>
                    <td class="photo-cell"><div class="no-photo-box">No<br>Photo</div></td>
                    <td class="td-left"><?php echo e($item->Product ?? '-'); ?></td>
                    <td class="td-left"><?php echo e($item->ProdChinese ?? '-'); ?></td>
                    <td><?php echo e($item->Qty ?? '-'); ?></td>
                    <td><?php echo e($item->UOM ?? '-'); ?></td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                </tr>
                <?php endif; ?>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    
    <div class="doc-footer">
        <div style="display:flex; gap:50px;">
            <div class="signature-block">
                <div class="signature-line"></div>
                <div class="signature-label">Prepared By · 制单人</div>
            </div>
            <div class="signature-block">
                <div class="signature-line"></div>
                <div class="signature-label">Approved By · 批准人</div>
            </div>
        </div>
        <div class="print-info">
            <div>Printed: <?php echo e(now()->format('d M Y, H:i')); ?> WIB</div>
            <div style="margin-top:3px;">PT. Cinyie Jewellry Equipment Indonesia</div>
            <div style="margin-top:2px;color:#c5cae9;font-size:6.5pt;"><?php echo e($Header->SW ?? ''); ?></div>
        </div>
    </div>

</div>
</body>
</html><?php /**PATH /var/www/lestari_buying/resources/views/Buying/SupplierOffer/print.blade.php ENDPATH**/ ?>