<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(__('labels.invoice')); ?> <?php echo e($Header->code_inv); ?></title>
    <style>
        @page {
            size: A4;
            margin: 12mm 14mm 14mm 14mm;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Segoe UI', -apple-system, sans-serif;
            font-size: 11px;
            color: #1a1a2e;
            line-height: 1.45;
            background: #fff;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .page { max-width: 210mm; margin: 0 auto; padding: 10mm 0; }

        /* ── Top accent bar ── */
        .accent-bar {
            height: 4px;
            background: linear-gradient(90deg, #4338ca, #7c3aed, #a855f7);
            border-radius: 2px;
            margin-bottom: 20px;
        }

        /* ── Header ── */
        .inv-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 18px;
            gap: 16px;
        }
        .inv-brand { flex: 1; }
        .inv-brand h1 {
            font-size: 22px;
            font-weight: 800;
            color: #4338ca;
            letter-spacing: -0.5px;
            line-height: 1.1;
        }
        .inv-brand .sub {
            font-size: 10px;
            color: #64748b;
            margin-top: 2px;
            letter-spacing: 0.3px;
        }

        .inv-meta { text-align: right; }
        .inv-code {
            font-size: 16px;
            font-weight: 700;
            color: #1a1a2e;
            letter-spacing: -0.3px;
        }
        .inv-code span { color: #4338ca; }
        .inv-status {
            display: inline-block;
            margin-top: 4px;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-draft { background: #fef3c7; color: #92400e; }
        .status-sent  { background: #d1fae5; color: #065f46; }

        /* ── Info grid ── */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 20px;
        }
        .info-block {
            padding: 10px 14px;
            border-bottom: 1px solid #e2e8f0;
        }
        .info-block:nth-child(odd) { border-right: 1px solid #e2e8f0; }
        .info-block:nth-last-child(-n+2) { border-bottom: none; }
        .info-label {
            font-size: 8.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #94a3b8;
            margin-bottom: 2px;
        }
        .info-val {
            font-size: 11px;
            font-weight: 600;
            color: #1e293b;
        }
        .info-val.supplier {
            font-size: 12px;
            color: #4338ca;
        }

        /* ── Section title ── */
        .sec-title {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #4338ca;
            padding-bottom: 6px;
            border-bottom: 2px solid #4338ca;
            margin-bottom: 0;
        }

        /* ── Items table ── */
        .items-tbl {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
            font-size: 10px;
        }
        .items-tbl thead th {
            padding: 7px 8px;
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #475569;
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            text-align: left;
            white-space: nowrap;
        }
        .items-tbl thead th.r { text-align: right; }
        .items-tbl thead th.c { text-align: center; }
        .items-tbl tbody td {
            padding: 7px 8px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }
        .items-tbl tbody tr:last-child td { border-bottom: 1px solid #e2e8f0; }
        .items-tbl .r { text-align: right; }
        .items-tbl .c { text-align: center; }
        .items-tbl .prod-name { font-weight: 600; color: #1e293b; }
        .items-tbl .prod-cn { font-size: 9px; color: #64748b; margin-top: 1px; }
        .items-tbl .ref-tag {
            display: inline-block;
            font-size: 8px;
            font-weight: 700;
            color: #4338ca;
            background: #eef2ff;
            padding: 1px 5px;
            border-radius: 3px;
            white-space: nowrap;
        }
        .items-tbl .ordinal {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 18px;
            height: 18px;
            background: #4338ca;
            color: #fff;
            border-radius: 50%;
            font-size: 9px;
            font-weight: 700;
        }

        /* ── Charges table ── */
        .charges-section { margin-top: 14px; }
        .charges-tbl {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            margin-bottom: 6px;
        }
        .charges-tbl thead th {
            padding: 6px 8px;
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #9a3412;
            background: #fff7ed;
            border-bottom: 2px solid #fed7aa;
            text-align: left;
            white-space: nowrap;
        }
        .charges-tbl thead th.r { text-align: right; }
        .charges-tbl tbody td {
            padding: 6px 8px;
            border-bottom: 1px solid #fef3c7;
            vertical-align: top;
        }
        .charges-tbl .r { text-align: right; }
        .charges-tbl .ch-ord {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 18px;
            height: 18px;
            background: #ea580c;
            color: #fff;
            border-radius: 50%;
            font-size: 9px;
            font-weight: 700;
        }

        /* ── Summary ── */
        .summary-wrap {
            display: flex;
            justify-content: flex-end;
            margin-top: 14px;
        }
        .summary-box {
            width: 260px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            overflow: hidden;
        }
        .sum-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 12px;
            font-size: 10px;
            border-bottom: 1px solid #f1f5f9;
        }
        .sum-row:last-child { border-bottom: none; }
        .sum-row .lbl { color: #64748b; font-weight: 500; }
        .sum-row .val { font-weight: 600; color: #1e293b; }
        .sum-row.discount .val { color: #dc2626; }
        .sum-row.charges .val { color: #ea580c; }
        .sum-row.grand {
            background: #4338ca;
            padding: 8px 12px;
        }
        .sum-row.grand .lbl { color: #c7d2fe; font-weight: 700; font-size: 10px; }
        .sum-row.grand .val { color: #fff; font-weight: 800; font-size: 13px; }

        /* ── Remarks ── */
        .remarks-box {
            margin-top: 18px;
            padding: 10px 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
        }
        .remarks-box .rlbl {
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #94a3b8;
            margin-bottom: 3px;
        }
        .remarks-box .rtxt { font-size: 10px; color: #475569; }

        /* ── Footer ── */
        .inv-footer {
            margin-top: 28px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        .sig-block { text-align: center; width: 160px; }
        .sig-line {
            border-bottom: 1px solid #cbd5e1;
            height: 44px;
            margin-bottom: 4px;
        }
        .sig-label { font-size: 8.5px; color: #94a3b8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.4px; }
        .sig-name { font-size: 9px; color: #1e293b; font-weight: 600; margin-top: 2px; }

        .footer-note {
            font-size: 8px;
            color: #94a3b8;
            text-align: center;
            margin-top: 16px;
            letter-spacing: 0.3px;
        }

        /* ── Print controls ── */
        /* .print-controls {
            text-align: center;
            padding: 14px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        .print-controls button {
            padding: 8px 24px;
            background: #4338ca;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            margin: 0 4px;
        }
        .print-controls button:hover { background: #3730a3; }
        .print-controls .btn-back {
            background: #fff;
            color: #475569;
            border: 1px solid #e2e8f0;
        }
        .print-controls .btn-back:hover { background: #f1f5f9; } */

        @media print {
            /* .print-controls { display: none !important; } */
            body { background: #fff; }
            .page { padding: 0; max-width: none; }
        }
    </style>
</head>
<body>



<div class="page">
    <div class="accent-bar"></div>

    
    <div class="inv-header">
        <div class="inv-brand">
            <h1><?php echo e(__('labels.purchase_invoice')); ?></h1>
        </div>
        <div class="inv-meta">
            <div class="inv-code"><span>#</span> <?php echo e($Header->code_inv); ?></div>
            <div>
                <?php if($Header->Status === 'Sent'): ?>
                    <span class="inv-status status-sent">● <?php echo e(__('labels.badge_sent')); ?></span>
                <?php else: ?>
                    <span class="inv-status status-draft">● <?php echo e(__('labels.badge_draft')); ?></span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <div class="info-grid">
        <div class="info-block">
            <div class="info-label"><?php echo e(__('labels.supplier')); ?></div>
            <div class="info-val supplier"><?php echo e($Header->Supplier); ?></div>
        </div>
        <div class="info-block">
            <div class="info-label"><?php echo e(__('labels.invoice_date')); ?></div>
            <div class="info-val"><?php echo e(\Carbon\Carbon::parse($Header->TransDate)->format('d M Y')); ?></div>
        </div>
        <div class="info-block">
            <div class="info-label"><?php echo e(__('labels.currency')); ?></div>
            <div class="info-val"><?php echo e($Header->Currency); ?> @ <?php echo e(number_format($Header->ExchangeRate, 2)); ?></div>
        </div>
        <div class="info-block">
            <div class="info-label"><?php echo e(__('labels.due_date')); ?></div>
            <div class="info-val"><?php echo e(\Carbon\Carbon::parse($Header->DueDate)->format('d M Y')); ?></div>
        </div>
        <div class="info-block">
            <div class="info-label"><?php echo e(__('labels.payment_terms')); ?></div>
            <div class="info-val"><?php echo e($Header->PaymentTerm ?? '-'); ?></div>
        </div>
        <div class="info-block">
            <div class="info-label"><?php echo e(__('labels.created_by')); ?></div>
            <div class="info-val"><?php echo e($Header->UserName); ?></div>
        </div>
    </div>

    
    <div class="sec-title"><?php echo e(__('labels.items')); ?></div>
    <table class="items-tbl">
        <thead>
            <tr>
                <th style="width:28px"><?php echo e(__('labels.no')); ?></th>
                <th style="width:64px"><?php echo e(__('labels.ref')); ?></th>
                <th><?php echo e(__('labels.photo')); ?></th>
                <th><?php echo e(__('labels.product')); ?></th>
                <th class="c" style="width:48px"><?php echo e(__('labels.qty')); ?></th>
                <th class="c" style="width:38px"><?php echo e(__('labels.uom')); ?></th>
                <th class="r" style="width:70px"><?php echo e(__('labels.price')); ?></th>
                <th class="r" style="width:64px"><?php echo e(__('labels.disc')); ?></th>
                <th class="r" style="width:80px"><?php echo e(__('labels.total')); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $chinesePhotos = json_decode($item->ImageSupplier ?? '[]', true);
                if (!is_array($chinesePhotos)) {
                    $chinesePhotos = $item->ImageSupplier ? [$item->ImageSupplier] : [];
                }                
            ?>
            <tr>
                <td class="c"><span class="ordinal"><?php echo e($item->Ordinal); ?></span></td>
                
                <td><span class="ref-tag"><?php echo e($item->RefPO ?? '-'); ?></span></td>
                
                <td class="c">
                    <?php if(!empty($chinesePhotos)): ?>
                        <?php $__currentLoopData = $chinesePhotos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <img src="<?php echo e(asset('upload/SupplierOffer/Photo/' . $photo)); ?>" onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'"
                                alt="photo"
                                style="width:50px;height:50px;object-fit:cover;border-radius:4px;border:1px solid #e2e8f0;margin:1px;">
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <span style="font-size:9px;color:#cbd5e1;"><?php echo e(__('labels.no_photo')); ?></span>
                    <?php endif; ?>
                </td>
                <td>
                    <div class="prod-name"><?php echo e($item->Product); ?></div>
                    <?php if($item->ProductChinese): ?>
                        <div class="prod-cn"><?php echo e($item->ProductChinese); ?></div>
                    <?php endif; ?>
                    <?php if($item->Note): ?>
                        <div style="font-size:8px;color:#94a3b8;margin-top:1px;">📝 <?php echo e($item->Note); ?></div>
                    <?php endif; ?>
                </td>
                <td class="c"><?php echo e(number_format($item->Qty, 0)); ?> <?php echo e($item->UnitSW); ?></td>
                <td class="c"><?php echo e($item->UnitSW); ?></td>
                <td class="r"><?php echo e(number_format($item->Price, 2)); ?></td>
                <td class="r" style="color:#dc2626;"><?php echo e($item->Discount > 0 ? '-' . number_format($item->Discount, 2) : '-'); ?></td>
                <td class="r" style="font-weight:700;color:#4338ca;"><?php echo e(number_format($item->Total, 2)); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    
    <?php if(count($charges) > 0): ?>
    <div class="charges-section">
        <div class="sec-title" style="color:#ea580c;border-color:#ea580c;"><?php echo e(__('labels.additional_charges')); ?></div>
        <table class="charges-tbl">
            <thead>
                <tr>
                    <th style="width:28px"><?php echo e(__('labels.no')); ?></th>
                    <th><?php echo e(__('labels.description')); ?></th>
                    <th class="r" style="width:100px"><?php echo e(__('labels.amount')); ?></th>
                    <th style="width:120px"><?php echo e(__('labels.note')); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $charges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $charge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="c"><span class="ch-ord"><?php echo e($charge->Ordinal); ?></span></td>
                    <td style="font-weight:600;"><?php echo e($charge->Description); ?></td>
                    <td class="r" style="font-weight:600;color:#ea580c;">+<?php echo e(number_format($charge->Amount, 2)); ?></td>
                    <td style="font-size:9px;color:#64748b;"><?php echo e($charge->Note ?? '-'); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    
    

    
    <?php
        $netTotal = ($Header->SubTotal ?? 0) - ($Header->DiscountAmount ?? 0);
    ?>
    <div class="summary-wrap">
        <div class="summary-box">
            <div class="sum-row">
                <span class="lbl"><?php echo e(__('labels.subtotal')); ?></span>
                <span class="val"><?php echo e($Header->Currency); ?> <?php echo e(number_format($Header->SubTotal, 2)); ?></span>
            </div>
            <?php if($Header->DiscountAmount > 0): ?>
            <div class="sum-row discount">
                <span class="lbl"><?php echo e(__('labels.item_discount')); ?></span>
                <span class="val">- <?php echo e(number_format($Header->DiscountAmount, 2)); ?></span>
            </div>
            <div class="sum-row">
                <span class="lbl"><?php echo e(__('labels.net_total')); ?></span>
                <span class="val"><?php echo e($Header->Currency); ?> <?php echo e(number_format($netTotal, 2)); ?></span>
            </div>
            <?php endif; ?>
            <?php if(($Header->DiscountGlobal ?? 0) > 0): ?>
            <div class="sum-row discount">
                <span class="lbl"><?php echo e(__('labels.addtl_discount')); ?></span>
                <span class="val">- <?php echo e(number_format($Header->DiscountGlobal, 2)); ?></span>
            </div>
            <?php endif; ?>
            <?php if($Header->ChargesTotal > 0): ?>
            <div class="sum-row charges">
                <span class="lbl"><?php echo e(__('labels.charges')); ?></span>
                <span class="val">+ <?php echo e(number_format($Header->ChargesTotal, 2)); ?></span>
            </div>
            <?php endif; ?>
            <div class="sum-row grand">
                <span class="lbl"><?php echo e(__('labels.grand_total')); ?></span>
                <span class="val"><?php echo e($Header->Currency); ?> <?php echo e(number_format($Header->GrandTotal, 2)); ?></span>
            </div>
        </div>
    </div>

    
    <?php if($Header->Remarks): ?>
    <div class="remarks-box">
        <div class="rlbl"><?php echo e(__('labels.remarks')); ?></div>
        <div class="rtxt"><?php echo e($Header->Remarks); ?></div>
    </div>
    <?php endif; ?>

    
    <div class="inv-footer">
        <div class="sig-block">
            <div class="sig-line"></div>
            <div class="sig-label"><?php echo e(__('labels.prepared_by')); ?></div>
            
            <div class="sig-name">&nbsp;</div>
        </div>
        <div class="sig-block">
            <div class="sig-line"></div>
            <div class="sig-label"><?php echo e(__('labels.approved_by')); ?></div>
            <div class="sig-name">&nbsp;</div>
        </div>
        <div class="sig-block">
            <div class="sig-line"></div>
            <div class="sig-label"><?php echo e(__('labels.received_by')); ?></div>
            <div class="sig-name">&nbsp;</div>
        </div>
    </div>

    <div class="footer-note">
        <?php echo e(__('labels.computer_generated')); ?> · <?php echo e($Header->code_inv); ?> · <?php echo e(__('labels.printed')); ?> <?php echo e(now()->format('d M Y H:i')); ?>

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
</html><?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseInvoice/print.blade.php ENDPATH**/ ?>