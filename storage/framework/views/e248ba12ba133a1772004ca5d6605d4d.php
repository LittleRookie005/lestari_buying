
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation - <?php echo e($Header->CodeQuo ?? ''); ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        @page { size: A4 portrait; margin: 8mm 10mm; }
        body { font-family: 'Segoe UI', Tahoma, Arial, sans-serif; font-size: 8pt; color: #222; background: #fff; line-height: 1.4; }

        /* ══ LETTERHEAD ══ */
        .letterhead {
            display: flex; align-items: center; gap: 14px;
            padding-bottom: 10px; border-bottom: 2.5px solid #222; margin-bottom: 12px;
        }
        .lh-logo { width: 58px; height: 58px; flex-shrink: 0; }
        .lh-logo img { width: 100%; height: 100%; object-fit: contain; }
        .lh-info { flex: 1; }
        .lh-company { font-size: 15pt; font-weight: 800; color: #111; letter-spacing: 1px; text-transform: uppercase; }
        .lh-company-cn { font-size: 9pt; color: #666; margin-top: 1px; }

        /* ══ TITLE ══ */
        .doc-title { text-align: center; margin-bottom: 12px; }
        .doc-title h1 {
            font-size: 12pt; font-weight: 700; color: #111;
            text-transform: uppercase; letter-spacing: 2.5px;
            border-bottom: 2px solid #333; display: inline-block; padding-bottom: 3px;
        }
        .doc-title .title-sub { font-size: 8pt; color: #888; margin-top: 3px; }

        /* ══ META — two-column grid ══ */
        .doc-meta { margin-bottom: 12px; }
        .meta-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 0 24px;
            border: 1px solid #ddd; border-radius: 4px; overflow: hidden;
        }
        .meta-row {
            display: flex; align-items: baseline; padding: 4px 10px;
            border-bottom: 1px solid #eee;
        }
        .meta-row:nth-child(odd) { background: #fff; }
        .meta-row:nth-child(even) { background: #fff; }
        .meta-label {
            font-weight: 600; color: #555; width: 120px; flex-shrink: 0;
            font-size: 7pt; text-transform: uppercase; letter-spacing: .3px;
        }
        .meta-sep { width: 10px; text-align: center; color: #ccc; flex-shrink: 0; }
        .meta-val { color: #222; font-size: 7.5pt; flex: 1; }
        .meta-val strong { color: #111; font-weight: 700; }

        /* Remarks full-width row */
        .meta-remarks {
            grid-column: span 2; display: flex; align-items: baseline;
            padding: 4px 10px; border-bottom: none; background: #fff;
        }

        /* ══ ITEMS TABLE ══ */
        .items-table { width: 100%; border-collapse: collapse; font-size: 6.5pt; margin-bottom: 14px; }
        .items-table thead th {
            padding: 5px 4px; text-align: center; font-weight: 700;
            font-size: 6.5pt; border: 1px solid #bbb;
            white-space: nowrap; vertical-align: middle;
            /* background: #333; color: #fff; */
        }
        .items-table thead th .th-sub {
            display: block; font-size: 5.5pt; font-weight: 400;
            color: rgba(255,255,255,0.5); margin-top: 1px;
        }
        .items-table thead th.th-l { text-align: left; }
        .items-table tbody tr { border-bottom: 1px solid #ddd; }
        .items-table tbody tr:nth-child(even) { background: #fafafa; }
        .items-table tbody td {
            padding: 4px 4px; text-align: center; vertical-align: middle;
            border: 1px solid #ddd; color: #333; font-size: 6.5pt;
        }
        .items-table tbody td.td-l { text-align: left; }
        .items-table tbody td.td-r { text-align: right; }

        .item-no {
            display: inline-flex; align-items: center; justify-content: center;
            width: 17px; height: 17px; background: #444; color: #fff;
            border-radius: 50%; font-size: 6.5pt; font-weight: 700;
        }
        .photo-cell { width: 46px; min-width: 46px; }
        .photo-cell img {
            width: 38px; height: 38px; object-fit: cover;
            border-radius: 3px; border: 1px solid #ccc; display: block; margin: 0 auto;
        }
        .no-photo-box {
            width: 38px; height: 38px; background: #f5f5f5;
            border-radius: 3px; border: 1px dashed #ccc;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto; font-size: 5pt; color: #bbb; text-align: center; line-height: 1.2;
        }
        .multi-photo { display: flex; flex-wrap: wrap; gap: 2px; justify-content: center; }
        .multi-photo img { width: 30px; height: 30px; object-fit: cover; border-radius: 2px; border: 1px solid #ccc; }
        .cur-badge {
            display: inline-block; border-radius: 2px; padding: 1px 5px;
            font-size: 6pt; font-weight: 700; background: #f0f0f0; color: #333; border: 1px solid #ccc;
        }
        .price { font-weight: 700; color: #111; }

        /* ══ SIGNATURE ══ */
        .sig-section { margin-top: 20px; display: flex; justify-content: space-between; align-items: flex-start; }
        .sig-block { text-align: center; min-width: 140px; }
        .sig-role { font-size: 7.5pt; font-weight: 700; color: #333; }
        .sig-role-sub { font-size: 6pt; color: #aaa; margin-top: 1px; }
        .sig-space { height: 55px; }
        .sig-line { border-bottom: 1px solid #333; margin-bottom: 3px; }
        .sig-name { font-size: 6.5pt; color: #888; }

        /* ══ FOOTER ══ */
        .doc-footer {
            margin-top: 14px; border-top: 1px solid #ddd; padding-top: 6px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .footer-left { font-size: 6pt; color: #bbb; font-style: italic; }
        .footer-right { font-size: 6pt; color: #bbb; text-align: right; }

        @media print { body { -webkit-print-color-adjust: exact; print-color-adjust: exact; } }
        @media screen {
            body { background: #e8e8e8; padding: 24px; }
            .paper { background: #fff; max-width: 210mm; margin: 0 auto; padding: 10mm 12mm; box-shadow: 0 6px 32px rgba(0,0,0,.15); border-radius: 4px; }
        }
    </style>
</head>
<body>
<?php echo $__env->make('components._print_actions', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="paper">

    
    <div class="letterhead">
        
        <div class="lh-logo"><img src="<?php echo asset('assets/images/favicon_supplier.png'); ?>" alt="Logo"></div>
        <div class="lh-info">
            <div class="lh-company">PT. Cinyie Jewellry Equipment Indonesia</div>
            
        </div>
    </div>

    
    <div class="doc-title">
        
        <h1><?php echo e(__('labels.quotation')); ?></h1>
        
    </div>

    
    <div class="doc-meta">
        <div class="meta-grid">
            <div class="meta-row">
                <span class="meta-label"><?php echo e(__('labels.quotation_no')); ?></span>
                <span class="meta-sep">:</span>
                <span class="meta-val"><strong><?php echo e($Header->CodeQuo ?? '-'); ?></strong></span>
            </div>
            <div class="meta-row">
                <span class="meta-label"><?php echo e(__('labels.transdate')); ?></span>
                <span class="meta-sep">:</span>
                <span class="meta-val"><?php echo e(isset($Header->TransDate) ? \Carbon\Carbon::parse($Header->TransDate)->format('d M Y') : '-'); ?></span>
            </div>
            <div class="meta-row">
                <span class="meta-label"><?php echo e(__('labels.ref_no_rfq')); ?></span>
                <span class="meta-sep">:</span>
                <span class="meta-val"><?php echo e($Header->CodeRFQ ?? '-'); ?></span>
            </div>
            <div class="meta-row">
                <span class="meta-label"><?php echo e(__('labels.ref_no_pi')); ?></span>
                <span class="meta-sep">:</span>
                <span class="meta-val"><?php echo e($Header->CodePI ?? '-'); ?></span>
            </div>
            <div class="meta-row meta-remarks">
                <span class="meta-label"><?php echo e(__('labels.remarks')); ?></span>
                <span class="meta-sep">:</span>
                <span class="meta-val"><?php echo e($Header->Remarks ?? '-'); ?></span>
            </div>
        </div>
        
    </div>

    
    <table class="items-table">
        <thead>
            <tr>
                <th style="width:3%"><?php echo e(__('labels.no')); ?></th>
                <th class="photo-cell"><?php echo e(__('labels.photo')); ?></span></th>
                <th class="photo-cell"><?php echo e(__('labels.photo_supplier')); ?></th>
                <th class="th-l" style="min-width:80px;"><?php echo e(__('labels.product')); ?></th>
                <th class="th-l" style="min-width:70px;"><?php echo e(__('labels.product_chinese_name')); ?></th>
                <th style="width:5%"><?php echo e(__('labels.qty')); ?></th>
                <th style="width:4%"><?php echo e(__('labels.uom')); ?></th>
                <th style="width:5%"><?php echo e(__('labels.cur')); ?></th>
                <th style="width:8%"><?php echo e(__('labels.price')); ?></th>
                <th class="th-l" style="min-width:60px;"><?php echo e(__('labels.supplier')); ?></th>
                <th class="th-l" style="min-width:50px;"><?php echo e(__('labels.note')); ?></th>
            </tr>
            
        </thead>
        <tbody>
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $chinesePhotos = json_decode($item->PhotoSupplier ?? '[]', true);
                if (!is_array($chinesePhotos)) $chinesePhotos = $item->PhotoSupplier ? [$item->PhotoSupplier] : [];
            ?>
            <tr>
                <td><span class="item-no"><?php echo e($item->Ordinal); ?></span></td>
                <td class="photo-cell">
                    <?php if(!empty($item->PhotoPI)): ?>
                        <img src="<?php echo e(asset('upload/PurchaseInquiry/Photo/' . $item->PhotoPI)); ?>" onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                    <?php else: ?>
                        <div class="no-photo-box">No Photo</div>
                    <?php endif; ?>
                </td>
                <td class="photo-cell">
                    <?php if(count($chinesePhotos) > 0): ?>
                        <div class="multi-photo">
                            <?php $__currentLoopData = $chinesePhotos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <img src="<?php echo e(asset('upload/SupplierOffer/Photo/' . $photo)); ?>" onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="no-photo-box">No Photo</div>
                    <?php endif; ?>
                </td>
                <td class="td-l" style="font-weight:600;"><?php echo e($item->Product ?? '-'); ?></td>
                <td class="td-l" style="color:#666;"><?php echo e($item->ProductChinese ?? '-'); ?></td>
                <td><?php echo e(number_format($item->Qty, 2)); ?></td>
                <td><?php echo e($item->UnitSW ?? '-'); ?></td>
                <td><span class="cur-badge"><?php echo e($item->CurrencySW ?? '-'); ?></span></td>
                <td class="td-r"><span class="price"><?php echo e(number_format($item->Price, 2)); ?></span></td>
                <td class="td-l" style="font-size:6pt;color:#555;"><?php echo e($item->Supplier ?? '-'); ?></td>
                <td class="td-l" style="font-size:6pt;color:#888;"><?php echo e($item->Note ?? '-'); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    
    <div class="sig-section">
        <div class="sig-block">
            <div class="sig-role"><?php echo e(__('labels.approved_by')); ?></div>
            
            <div class="sig-space"></div>
            <div class="sig-line"></div>
            
        </div>
        <div class="sig-block">
            <div class="sig-role"><?php echo e(__('labels.prepared_by')); ?></div>
            
            <div class="sig-space"></div>
            <div class="sig-line"></div>
            
        </div>
    </div>

    
    <div class="doc-footer">
        <div class="footer-left">This document is system-generated · 本单据由系统自动生成</div>
        <div class="footer-right">
            Printed: <?php echo e(now()->format('d M Y, H:i')); ?> WIB ·
            <?php echo e($Header->CodeQuo ?? ''); ?> · Ref: <?php echo e($Header->CodeRFQ ?? ''); ?>

        </div>
    </div>

</div>
</body>
</html><?php /**PATH /var/www/lestari_buying/resources/views/Buying/Quotation/print.blade.php ENDPATH**/ ?>