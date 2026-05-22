<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PO - <?php echo e($Header->code_po ?? ''); ?></title>
    <style>
        * { box-sizing:border-box; margin:0; padding:0; }

        @page { size:A4 landscape; margin:10mm 12mm; }

        body {
            font-family:'Segoe UI',Tahoma,Arial,sans-serif;
            font-size:9pt; color:#1a1a2e;
            background:#fff; line-height:1.4;
        }

        /* ── Header ── */
        .doc-header {
            display:flex; justify-content:space-between; align-items:flex-start;
            border-bottom:3px solid #7c3aed;
            padding-bottom:8px; margin-bottom:10px;
        }
        .company-name { font-size:13pt; font-weight:700; color:#7c3aed; letter-spacing:0.3px; }
        .company-sub  { font-size:7.5pt; color:#888; margin-top:3px; }
        .doc-title    { font-size:15pt; font-weight:700; color:#6d28d9; letter-spacing:1px; text-transform:uppercase; text-align:right; }
        .doc-no       { font-size:8pt; color:#a8aaae; margin-top:3px; text-align:right; }

        /* ── Info grid ── */
        .info-grid {
            display:grid; grid-template-columns:repeat(4,1fr); gap:6px;
            background:#faf9ff; border:1px solid #ddd8fe;
            border-radius:4px; padding:8px 10px; margin-bottom:10px;
        }
        .info-grid.wide { grid-template-columns:repeat(6,1fr); }
        .ig-item.full   { grid-column:span 4; }
        .ig-item.full2  { grid-column:span 2; }
        .ig-label {
            font-size:6.5pt; font-weight:700; color:#a78bfa;
            text-transform:uppercase; letter-spacing:0.8px; margin-bottom:2px;
        }
        .ig-val { font-size:9pt; font-weight:600; color:#1a1a2e; }
        .ig-val.muted { font-weight:400; font-size:8.5pt; color:#555; }

        /* ── Status badge ── */
        .badge-st {
            display:inline-block; padding:1px 8px; border-radius:20px;
            font-size:7.5pt; font-weight:700;
        }
        .bs-draft     { background:#fef3c7; color:#78350f; border:1px solid #fde68a; }
        .bs-confirmed { background:#d1fae5; color:#064e3b; border:1px solid #6ee7b7; }
        .bs-cancelled { background:#fee2e2; color:#7f1d1d; border:1px solid #fca5a5; }
        .bs-default   { background:#ede9fe; color:#4c1d95; border:1px solid #ddd6fe; }

        /* ── Table ── */
        .items-table { width:100%; border-collapse:collapse; font-size:8pt; margin-bottom:12px; }
        .items-table thead tr { background:#7c3aed; color:#fff; }
        .items-table thead th {
            padding:6px 5px; text-align:center; font-weight:600;
            font-size:7.5pt; border:1px solid #6d28d9;
            white-space:nowrap; vertical-align:middle;
        }
        .items-table thead th .cn {
            display:block; font-size:6pt; font-weight:400;
            color:rgba(255,255,255,0.6); margin-top:1px;
        }
        .items-table tbody tr { border-bottom:1px solid #ede9fe; }
        .items-table tbody tr:nth-child(even) { background:#faf9ff; }
        .items-table tbody td {
            padding:5px 5px; text-align:center;
            vertical-align:middle; border:1px solid #e4e0fb;
            color:#37474f;
        }
        .items-table tbody td.tdl { text-align:left; }
        .items-table tbody td.no-col { font-weight:700; color:#7c3aed; font-size:9pt; }
        .items-table tfoot tr { background:#f3f0ff; }
        .items-table tfoot td {
            padding:6px 8px; font-size:8.5pt; font-weight:700;
            border:1px solid #ddd8fe;
        }

        /* ── Photo ── */
        .photo-cell { width:64px; min-width:64px; }
        .photo-cell img {
            width:54px; height:54px; object-fit:cover;
            border-radius:3px; border:1px solid #ddd;
            display:block; margin:0 auto;
        }
        .no-photo-box {
            width:54px; height:54px; background:#f5f5f5;
            border-radius:3px; border:1px dashed #ccc;
            display:flex; align-items:center; justify-content:center;
            margin:0 auto; font-size:6pt; color:#bbb; text-align:center; line-height:1.3;
        }

        .multi-photo { display: flex; flex-wrap: wrap; gap: 2px; justify-content: center; }
        .multi-photo img {
            width: 36px; height: 36px; object-fit: cover;
            border-radius: 3px; border: 1px solid #dee2e6;
        }        

        /* ── Currency ── */
        .bc { display:inline-block; border-radius:3px; padding:1px 6px; font-size:7.5pt; font-weight:700; }
        .bc-rmb { background:#fee2e2; color:#991b1b; }
        .bc-usd { background:#dcfce7; color:#166534; }
        .bc-sgd { background:#dbeafe; color:#1e40af; }
        .bc-eur { background:#fef3c7; color:#92400e; }
        .bc-def { background:#ede9fe; color:#5b21b6; }

        .price-val { font-weight:700; color:#6d28d9; }
        .total-val { font-weight:700; color:#1f2937; }

        /* ── Footer ── */
        .doc-footer {
            border-top:1px solid #ddd8fe; padding-top:8px; margin-top:6px;
            display:flex; justify-content:space-between; align-items:flex-start;
        }
        .sig-block { text-align:center; width:130px; }
        .sig-line  { border-bottom:1px solid #777; margin-bottom:4px; height:38px; }
        .sig-label { font-size:7pt; color:#777; }
        .print-info { font-size:7pt; color:#aaa; text-align:right; line-height:1.7; }

        /* ── Screen ── */
        @media screen {
            body { background:#f0f0f0; padding:20px; }
            .paper {
                background:#fff; max-width:297mm; margin:0 auto;
                padding:12mm 14mm;
                box-shadow:0 4px 24px rgba(0,0,0,0.12); border-radius:6px;
            }
            /* .no-print {
                position:fixed; top:16px; right:16px;
                display:flex; gap:8px; z-index:999;
            } */
            /* .btn-print, .btn-close-print {
                padding:8px 18px; border:none; border-radius:6px;
                font-size:13px; font-weight:600; cursor:pointer;
            }
            .btn-print       { background:#7c3aed; color:#fff; }
            .btn-print:hover { background:#6d28d9; }
            .btn-close-print { background:#f5f5f5; color:#555; } */
        }

        @media print {
            body { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
            .no-print { display:none !important; }
        }
    </style>
</head>
<body>



<div class="paper">

    
    <div class="doc-header">
        <div>
            <div class="company-name">PT. Lestari Mulia Sentosa</div>
            <div class="company-sub">Purchasing Department &nbsp;·&nbsp; Buying Division</div>
        </div>
        <div>
            <div class="doc-title">Purchase Order</div>
            <div class="doc-no">采购订单 &nbsp;·&nbsp; <?php echo e($Header->code_po ?? ''); ?></div>
        </div>
    </div>

    
    <div class="info-grid">
        <div class="ig-item">
            <div class="ig-label">PO Date 日期</div>
            <div class="ig-val"><?php echo e(isset($Header->TransDate) ? \Carbon\Carbon::parse($Header->TransDate)->format('d M Y') : '-'); ?></div>
        </div>
        <div class="ig-item">
            <div class="ig-label">Delivery Date 交货</div>
            <div class="ig-val"><?php echo e(isset($Header->DeliveryDate) ? \Carbon\Carbon::parse($Header->DeliveryDate)->format('d M Y') : '-'); ?></div>
        </div>
        
        <div class="ig-item">
            <div class="ig-label">Status</div>
            <div class="ig-val">
                <?php
                    $st    = $Header->StatusPO ?? 'Draft';
                    $stCls = match(strtolower($st)) {
                        'confirmed','sent' => 'bs-confirmed',
                        'cancelled'        => 'bs-cancelled',
                        'draft'            => 'bs-draft',
                        default            => 'bs-default',
                    };
                ?>
                <span class="badge-st <?php echo e($stCls); ?>"><?php echo e($st); ?></span>
            </div>
        </div>
        <div class="ig-item">
            <div class="ig-label">Entry By</div>
            <div class="ig-val"><?php echo e($Header->UserName ?? '-'); ?></div>
        </div>
        <div class="ig-item full">
            <div class="ig-label">Supplier 供应商</div>
            <div class="ig-val"><?php echo e($Header->Supplier ?? '-'); ?></div>
        </div>
        <div class="ig-item">
            <div class="ig-label">Currency 货币</div>
            <div class="ig-val"><?php echo e($Header->Currency ?? '-'); ?></div>
        </div>
        <div class="ig-item">
            <div class="ig-label">Exchange Rate 汇率</div>
            <div class="ig-val"><?php echo e($Header->ExchangeRate ?? '-'); ?></div>
        </div>
        <div class="ig-item">
            <div class="ig-label">Payment Terms 付款</div>
            <div class="ig-val"><?php echo e($Header->PaymentTerm ?? '-'); ?></div>
        </div>
        <?php if(!empty($Header->Remarks)): ?>
        <div class="ig-item full">
            <div class="ig-label">Remarks 备注</div>
            <div class="ig-val muted"><?php echo e($Header->Remarks); ?></div>
        </div>
        <?php endif; ?>
    </div>

    
    <table class="items-table">
        <thead>
            <tr>
                <th style="width:3%">No.</th>
                <th class="photo-cell">Photo PI<span class="cn">请购图片</span></th>
                <th class="photo-cell">Photo Sup.<span class="cn">供应商图片</span></th>
                <th style="min-width:80px;">Product<span class="cn">英文名称</span></th>
                <th style="min-width:70px;">Chinese<span class="cn">中文名称</span></th>
                <th style="width:5%">Qty<span class="cn">数量</span></th>
                <th style="width:5%">UOM<span class="cn">单位</span></th>
                <th style="width:6%">Cur.<span class="cn">货币</span></th>
                <th style="width:8%">Price<span class="cn">单价</span></th>
                <th style="width:9%">Total<span class="cn">小计</span></th>
                <th style="min-width:80px;">Supplier<span class="cn">供应商</span></th>
                <th style="width:9%">Delivery<span class="cn">交货期</span></th>
                <th style="min-width:60px;">Note<span class="cn">备注</span></th>
            </tr>
        </thead>
        <tbody>
            <?php $grandTotal = []; ?>
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $cur    = strtolower($item->CurrencySW ?? '');
                $curCls = match($cur) { 'rmb','cny'=>'bc-rmb','usd'=>'bc-usd','sgd'=>'bc-sgd','eur'=>'bc-eur',default=>'bc-def' };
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
                        <img src="<?php echo e(asset('upload/PurchaseInquiry/Photo/' . $item->PhotoPI)); ?>"
                             onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                    <?php else: ?>
                        <div class="no-photo-box">No<br>Photo</div>
                    <?php endif; ?>
                </td>

                
                <td class="photo-cell">
                    <?php if(count($chinesePhotos) > 0): ?>
                        <div class="multi-photo">
                            <?php $__currentLoopData = $chinesePhotos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <img src="<?php echo e(asset('upload/SupplierOffer/Photo/' . $photo)); ?>"
                                     onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="no-photo-box">No<br>Photo</div>
                    <?php endif; ?>
                </td>

                <td class="tdl"><?php echo e($item->Product ?? '-'); ?></td>
                <td class="tdl"><?php echo e($item->ProductChinese ?? '-'); ?></td>
                <td><?php echo e($item->Qty ?? '-'); ?></td>
                <td><?php echo e($item->UnitSW ?? '-'); ?></td>
                <td><span class="bc <?php echo e($curCls); ?>"><?php echo e(strtoupper($item->CurrencySW ?? '-')); ?></span></td>
                <td><span class="price-val"><?php echo e(number_format($item->Price ?? 0, 2)); ?></span></td>
                <td><span class="total-val"><?php echo e(number_format($total, 2)); ?></span></td>
                <td class="tdl" style="font-size:7.5pt;"><?php echo e($item->Supplier ?? '-'); ?></td>
                <td style="font-size:7.5pt;white-space:nowrap;">
                    <?php echo e(!empty($item->DeliveryDate) ? \Carbon\Carbon::parse($item->DeliveryDate)->format('d M Y') : '-'); ?>

                </td>
                <td class="tdl" style="font-size:7.5pt;color:#6b7280;"><?php echo e($item->Note ?? '-'); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="9" style="text-align:right;color:#7c3aed;">Grand Total</td>
                <td colspan="4" style="color:#5b21b6;">
                    <?php $__currentLoopData = $grandTotal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cur => $amt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div><?php echo e($cur); ?> <?php echo e(number_format($amt, 2)); ?></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </td>
            </tr>
        </tfoot>
    </table>

    
    <div class="doc-footer">
        <div style="display:flex;gap:36px;">
            <div class="sig-block">
                <div class="sig-line"></div>
                <div class="sig-label">Prepared By · 制单人</div>
            </div>
            <div class="sig-block">
                <div class="sig-line"></div>
                <div class="sig-label">Approved By · 批准人</div>
            </div>
            <div class="sig-block">
                <div class="sig-line"></div>
                <div class="sig-label">Received By · 收货人</div>
            </div>
        </div>
        <div class="print-info">
            <div>Printed: <?php echo e(now()->format('d M Y, H:i')); ?> WIB</div>
            <div>PT. Lestari Mulia Sentosa</div>
            <div style="color:#ddd8fe;font-size:6.5pt;margin-top:2px;"><?php echo e($Header->code_po ?? ''); ?></div>
        </div>
    </div>

</div>
</body>
<script>
    window.onload = function () {
        window.print();
        window.onafterprint = function () {
            window.close();
        };
    };
</script>
</html><?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseOrder/print.blade.php ENDPATH**/ ?>