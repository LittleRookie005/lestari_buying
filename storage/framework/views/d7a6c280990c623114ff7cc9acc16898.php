<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PO - <?php echo e($Header->code_po ?? ''); ?></title>
    <style>
        * { box-sizing:border-box; margin:0; padding:0; }

        @page { size:A4 portrait; margin:8mm 10mm; }

        body {
            font-family:'Segoe UI',Tahoma,Arial,sans-serif;
            font-size:8pt; color:#222;
            background:#fff; line-height:1.4;
        }

        /* ══ KOP SURAT ══ */
        .kop-surat {
            display:flex; align-items:center; gap:12px;
            padding-bottom:8px; border-bottom:3px double #222;
            margin-bottom:10px;
        }
        .kop-logo { width:55px; height:55px; flex-shrink:0; }
        .kop-logo img { width:100%; height:100%; object-fit:contain; }
        .kop-logo-placeholder {
            width:55px; height:55px; border:1.5px solid #999; border-radius:4px;
            display:flex; align-items:center; justify-content:center;
            font-size:6.5pt; color:#999; text-align:center; flex-shrink:0;
        }
        .kop-text { flex:1; }
        .kop-company {
            font-size:14pt; font-weight:800; color:#111;
            letter-spacing:0.8px; text-transform:uppercase;
        }
        .kop-company-cn { font-size:9pt; color:#555; margin-top:1px; }
        .kop-address { font-size:6.5pt; color:#666; margin-top:3px; line-height:1.3; }

        /* ══ JUDUL SURAT ══ */
        .surat-title { text-align:center; margin-bottom:12px; }
        .surat-title h1 {
            font-size:11pt; font-weight:700; color:#111;
            text-transform:uppercase; letter-spacing:2px;
            text-decoration:underline; text-underline-offset:3px;
        }
        .surat-title .title-cn { font-size:8pt; color:#777; margin-top:2px; }

        /* ══ META SURAT — 2 kolom ══ */
        .meta-grid {
            display:grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            border:1px solid #ccc;
            border-radius:3px;
            margin-bottom:12px;
            font-size:7.5pt;
        }
        .meta-row {
            display:flex;
            border-bottom:1px solid #eee;
            min-height:22px;
        }
        .meta-row:last-child { border-bottom:none; }
        .meta-row.full { grid-column: span 2; }
        .meta-label {
            width:130px; flex-shrink:0;
            padding:4px 8px;
            font-weight:600; color:#333;
            background:#f9f9f9;
            border-right:1px solid #eee;
            font-size:7pt;
        }
        .meta-value {
            flex:1;
            padding:4px 8px;
            color:#222;
            font-size:7.5pt;
        }
        /* Garis pemisah kiri-kanan */
        .meta-grid > .meta-row:nth-child(odd):not(.full) {
            border-right:1px solid #ddd;
        }

        .badge-status {
            display:inline-block; padding:1px 8px; border-radius:3px;
            font-size:6.5pt; font-weight:700;
            background:#f5f5f5; color:#333; border:1px solid #ccc;
        }

        /* ══ TABLE ══ */
        .items-table { width:100%; border-collapse:collapse; font-size:6pt; margin-bottom:10px; }
        /* .items-table thead tr { background:#222; color:#fff; } */
        .items-table thead th {
            padding:3px 2px; text-align:center; font-weight:600;
            font-size:6pt; border:1px solid #ddd;
            white-space:nowrap; vertical-align:middle;
        }
        .items-table thead th .cn {
            display:block; font-size:5pt; font-weight:400;
            color:rgba(255,255,255,0.55); margin-top:1px;
        }
        .items-table tbody tr { border-bottom:1px solid #ddd; }
        .items-table tbody tr:nth-child(even) { background:#fafafa; }
        .items-table tbody td {
            padding:3px 2px; text-align:center; vertical-align:middle;
            border:1px solid #ddd; color:#333; font-size:6pt; word-break:break-word;
        }
        .items-table tbody td.tdl { text-align:left; }
        .items-table tbody td.no-col { font-weight:700; color:#111; font-size:7pt; }
        .items-table tfoot tr { background:#f5f5f5; }
        .items-table tfoot td {
            padding:4px 4px; font-size:7pt; font-weight:700;
            border:1px solid #ddd;
        }

        .photo-cell { width:42px; min-width:42px; }
        .photo-cell img {
            width:34px; height:34px; object-fit:cover;
            border-radius:2px; border:1px solid #ccc;
            display:block; margin:0 auto;
        }
        .no-photo-box {
            width:34px; height:34px; background:#f5f5f5;
            border-radius:2px; border:1px dashed #ccc;
            display:flex; align-items:center; justify-content:center;
            margin:0 auto; font-size:4.5pt; color:#bbb; text-align:center; line-height:1.2;
        }
        .multi-photo { display:flex; flex-wrap:wrap; gap:1px; justify-content:center; }
        .multi-photo img {
            width:26px; height:26px; object-fit:cover;
            border-radius:2px; border:1px solid #ccc;
        }

        .bc {
            display:inline-block; border-radius:2px; padding:0 3px;
            font-size:5.5pt; font-weight:700;
            background:#f0f0f0; color:#333; border:1px solid #ccc;
        }
        .price-val { font-weight:700; color:#111; }
        .total-val { font-weight:700; color:#111; }

        /* ══ TANDA TANGAN ══ */
        .signature-section {
            margin-top:18px; display:flex;
            justify-content:space-between; align-items:flex-start;
        }
        .signature-block { text-align:center; min-width:120px; }
        .signature-role { font-size:7.5pt; font-weight:600; color:#333; margin-bottom:1px; }
        .signature-role-cn { font-size:6pt; color:#999; }
        .signature-space { height:50px; }
        .signature-line { border-bottom:1px solid #333; margin-bottom:3px; }
        .signature-name { font-size:7pt; color:#555; font-style:italic; }

        .doc-footer {
            margin-top:12px; border-top:1px solid #ddd; padding-top:5px;
            display:flex; justify-content:space-between; align-items:center;
        }
        .footer-note { font-size:6pt; color:#999; font-style:italic; }
        .footer-print { font-size:6pt; color:#bbb; text-align:right; }

        @media print {
            body { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
            .page-break { page-break-before:always; }
        }
        @media screen {
            body { background:#f0f0f0; padding:20px; }
            .paper {
                background:#fff; max-width:210mm; margin:0 auto;
                padding:8mm 10mm; box-shadow:0 4px 24px rgba(0,0,0,0.12);
                border-radius:6px;
            }
        }
    </style>
</head>
<body>
<?php echo $__env->make('components._print_actions', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('components._print_orientation', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="paper">

    
    <?php if (! ($isInternal ?? false)): ?>
    <div class="kop-surat">
        <div class="kop-logo"><img src="<?php echo asset('assets/images/' . session('Logo')); ?>" alt="Logo"></div>
        <div class="kop-text">
            <div class="kop-company">PT. Lestari Mulia Sentosa</div>
            <div class="kop-company-cn">乐达利有限公司</div>
        </div>
    </div>
    <?php endif; ?>

    
    <div class="surat-title">
        <h1><?php echo e(__('labels.purchase_order')); ?></h1>
    </div>

    
    <?php $st = $Header->StatusPO ?? 'Draft'; ?>
    <div class="meta-grid">
        
        <div class="meta-row">
            <div class="meta-label"><?php echo e(__('labels.code_po')); ?></div>
            <div class="meta-value"><strong><?php echo e($Header->code_po ?? '-'); ?></strong></div>
        </div>
        <div class="meta-row">
            <div class="meta-label"><?php echo e(__('labels.supplier')); ?></div>
            <div class="meta-value"><?php echo e($Header->Supplier ?? '-'); ?></div>
        </div>

        
        <div class="meta-row">
            <div class="meta-label"><?php echo e(__('labels.po_date')); ?></div>
            <div class="meta-value"><?php echo e(isset($Header->TransDate) ? \Carbon\Carbon::parse($Header->TransDate)->format('d M Y') : '-'); ?></div>
        </div>
        <div class="meta-row">
            <div class="meta-label"><?php echo e(__('labels.currency')); ?></div>
            <div class="meta-value"><?php echo e($Header->Currency ?? '-'); ?></div>
        </div>

        
        <div class="meta-row">
            <div class="meta-label"><?php echo e(__('labels.delivery_date')); ?></div>
            <div class="meta-value"><?php echo e(isset($Header->DeliveryDate) ? \Carbon\Carbon::parse($Header->DeliveryDate)->format('d M Y') : '-'); ?></div>
        </div>
        <div class="meta-row">
            <div class="meta-label"><?php echo e(__('labels.exchange_rate')); ?></div>
            <div class="meta-value"><?php echo e($Header->ExchangeRate ?? '-'); ?></div>
        </div>

        
        <div class="meta-row">
            <div class="meta-label"><?php echo e(__('labels.payment_terms')); ?></div>
            <div class="meta-value"><?php echo e($Header->PaymentTerm ?? '-'); ?></div>
        </div>
        <div class="meta-row">
            <div class="meta-label"><?php echo e(__('labels.entry_by')); ?></div>
            <div class="meta-value"><?php echo e($Header->UserName ?? '-'); ?></div>
        </div>

        
        <?php if(!empty($Header->Remarks)): ?>
        <div class="meta-row full">
            <div class="meta-label"><?php echo e(__('labels.remarks')); ?></div>
            <div class="meta-value"><?php echo e($Header->Remarks); ?></div>
        </div>
        <?php endif; ?>
    </div>

    
    <table class="items-table">
        <thead>
            <tr>
                <th style="width:3%"><?php echo e(__('labels.no')); ?></th>
                <th class="photo-cell"><?php echo e(__('labels.photo_pi')); ?></th>
                <th class="photo-cell"><?php echo e(__('labels.photo_supplier')); ?></th>
                <th><?php echo e(__('labels.product_name')); ?></th>
                <th><?php echo e(__('labels.product_chinese_name')); ?></th>
                <th style="width:6%"><?php echo e(__('labels.qty')); ?></th>
                <th style="width:4%"><?php echo e(__('labels.uom')); ?></th>
                <th style="width:6%"><?php echo e(__('labels.cur')); ?></th>
                <th style="width:7%"><?php echo e(__('labels.price')); ?></th>
                <th style="width:8%"><?php echo e(__('labels.total')); ?></th>
                <?php if(in_array(session('LevelUser'), ['Superuser', 'Supplier'])): ?>
                    <th><?php echo e(__('labels.supplier')); ?></th>
                <?php endif; ?>
                <th><?php echo e(__('labels.note')); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php $grandTotal = []; ?>
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $curKey = strtoupper($item->CurrencySW ?? 'N/A');
                $total  = ($item->Qty ?? 0) * ($item->Price ?? 0);
                $grandTotal[$curKey] = ($grandTotal[$curKey] ?? 0) + $total;

                $chinesePhotos = json_decode($item->PhotoSupplier ?? '[]', true);
                if (!is_array($chinesePhotos)) {
                    $chinesePhotos = $item->PhotoSupplier ? [$item->PhotoSupplier] : [];
                }
            ?>
            <tr>
                <td class="no-col"><?php echo e($idx + 1); ?></td>

                <td class="photo-cell">
                    <?php if(!empty($item->PhotoPI)): ?>
                        <img src="<?php echo e(asset('upload/PurchaseInquiry/Photo/' . $item->PhotoPI)); ?>" onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                    <?php else: ?>
                        <div class="no-photo-box"><?php echo e(__('labels.no_photo')); ?></div>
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
                        <div class="no-photo-box"><?php echo e(__('labels.no_photo')); ?></div>
                    <?php endif; ?>
                </td>

                <td class="tdl"><?php echo e($item->Product ?? '-'); ?></td>
                <td class="tdl"><?php echo e($item->ProductChinese ?? '-'); ?></td>
                <td><?php echo e(\App\Helpers\NumberParser::fmt($item->Qty ?? null)); ?></td>
                <td><?php echo e($item->UnitSW ?? '-'); ?></td>
                <td><span class="bc"><?php echo e(strtoupper($item->CurrencySW ?? '-')); ?></span></td>
                <td><span class="price-val"><?php echo e(\App\Helpers\NumberParser::fmt($item->Price ?? 0)); ?></span></td>
                <td><span class="total-val"><?php echo e(\App\Helpers\NumberParser::fmt($total)); ?></span></td>
                <?php if(in_array(session('LevelUser'), ['Superuser', 'Supplier'])): ?>
                    <td class="tdl" style="font-size:5.5pt;"><?php echo e($item->Supplier ?? '-'); ?></td>
                <?php endif; ?>
                
                <td class="tdl" style="font-size:5.5pt;color:#666;"><?php echo e($item->Note ?? '-'); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="9" style="text-align:right;color:#333;font-size:7pt;"><?php echo e(__('labels.grand_total')); ?></td>
                <td colspan="4" style="color:#111;font-size:7pt;">
                    <?php $__currentLoopData = $grandTotal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cur => $amt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div><?php echo e($cur); ?> <?php echo e(\App\Helpers\NumberParser::fmt($amt)); ?></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </td>
            </tr>
        </tfoot>
    </table>

    
    <div class="signature-section">
        <div class="signature-block">
            <div class="signature-role"><?php echo e(__('labels.approved_by')); ?></div>
            <div class="signature-space"></div>
            <div class="signature-line"></div>
        </div>

        <div class="signature-block">
            <div class="signature-role"><?php echo e(__('labels.prepared_by')); ?></div>
            <div class="signature-space"></div>
            <div class="signature-line"></div>
        </div>
    </div>

    
    <div class="doc-footer">
        <div class="footer-note"></div>
        <div class="footer-print">
            Printed: <?php echo e(now()->format('d M Y, H:i')); ?> WIB · <?php echo e($Header->code_po ?? ''); ?>

        </div>
    </div>

</div>
</body>
</html><?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseOrder/print.blade.php ENDPATH**/ ?>