
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request for Quotation - <?php echo e($Header->RefNo ?? ''); ?></title>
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

        .badge-status {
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
        .items-table thead th .th-sub {
            display: block; font-size: 5.5pt; font-weight: 400;
            color: rgba(255,255,255,0.55); margin-top: 1px;
        }
        .items-table thead th.th-l { text-align: left; }

        .items-table tbody tr { border-bottom: 1px solid #ddd; }
        .items-table tbody tr:nth-child(even) { background: #fafafa; }
        .items-table tbody td {
            padding: 3px 3px; text-align: center; vertical-align: middle;
            border: 1px solid #ddd; color: #333; font-size: 6.5pt; word-break: break-word;
        }
        .items-table tbody td.td-left { text-align: left; }

        .item-no-badge {
            display: inline-flex; align-items: center; justify-content: center;
            width: 16px; height: 16px; background: #333; color: #fff;
            border-radius: 50%; font-size: 6.5pt; font-weight: 700;
        }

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
        .multi-photo { display: flex; flex-wrap: wrap; gap: 2px; justify-content: center; }
        .multi-photo img {
            width: 30px; height: 30px; object-fit: cover;
            border-radius: 2px; border: 1px solid #ccc;
        }

        .badge-cur {
            display: inline-block; border-radius: 2px; padding: 0px 4px;
            font-size: 6pt; font-weight: 700;
            background: #f0f0f0; color: #333; border: 1px solid #ccc;
        }
        .price-val { font-weight: 700; color: #111; font-size: 6.5pt; }

        .fill-line {
            display: block; width: 90%;
            border-bottom: 1px dashed #aaa;
            height: 12px; margin: 2px auto 0;
        }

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
        @media screen {
            body { background: #f0f0f0; padding: 20px; }
            .paper {
                background: #fff; max-width: 210mm; margin: 0 auto;
                padding: 8mm 10mm; box-shadow: 0 4px 24px rgba(0,0,0,0.12);
                border-radius: 6px;
            }
        }
    </style>
</head>
<body>
<?php echo $__env->make('components._print_actions', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<div class="paper">

    <div class="kop-surat">
        
        <div class="kop-logo"><img src="<?php echo asset('assets/images/' . session('Logo')); ?>" alt="Logo"></div>
        <div class="kop-text">
            <div class="kop-company">PT. Lestari Mulia Sentosa</div>
            <div class="kop-company-cn">乐达利有限公司</div>
            
        </div>
    </div>

    <div class="surat-title">
        <h1><?php echo e(__('labels.request_quotation')); ?></h1>
    </div>

    <?php
        $status  = $Header->STATUS ?? '-';
    ?>
    <div class="surat-meta">
        <table>
            <tr>
                <td class="meta-label"><?php echo e(__('labels.to')); ?></td>
                <td class="meta-sep">:</td>
                <td class="meta-value">PT. Cinyie Jewellry Equipment Indonesia</td>
            </tr>
            <tr>
                <td class="meta-label"><?php echo e(__('labels.rfq_id')); ?></td>
                <td class="meta-sep">:</td>
                <td class="meta-value"><?php echo e($Header->CodeRFQ ?? '-'); ?></td>
            </tr>
            <tr>
                <td class="meta-label"><?php echo e(__('labels.ref_no_rpi')); ?></td>
                <td class="meta-sep">:</td>
                <td class="meta-value"><strong><?php echo e($Header->CodeRPI ?? '-'); ?></strong></td>
            </tr>
            <tr>
                <td class="meta-label"><?php echo e(__('labels.transdate')); ?></td>
                <td class="meta-sep">:</td>
                <td class="meta-value"><?php echo e(isset($Header->TransDate) ? \Carbon\Carbon::parse($Header->TransDate)->format('d M Y') : '-'); ?></td>
            </tr>
            
            <?php if(!empty($Header->Remarks)): ?>
            <tr>
                <td class="meta-label"><?php echo e(__('labels.remarks')); ?></td>
                <td class="meta-sep">:</td>
                <td class="meta-value"><?php echo e($Header->Remarks); ?></td>
            </tr>
            <?php endif; ?>
        </table>
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width:3%"><?php echo e(__('labels.no')); ?></th>
                <th class="photo-cell"><?php echo e(__('labels.photo_pi')); ?></th>
                <th class="photo-cell"><?php echo e(__('labels.photo_supplier')); ?></th>
                <th class="th-l"><?php echo e(__('labels.product_name')); ?></th>
                <th class="th-l"><?php echo e(__('labels.product_chinese_name')); ?></th>
                <th style="width:4%"><?php echo e(__('labels.qty')); ?></th>
                <th style="width:4%"><?php echo e(__('labels.uom')); ?></th>
                <th style="width:5%"><?php echo e(__('labels.cur')); ?></th>
                <th style="width:8%"><?php echo e(__('labels.price')); ?></th>
                <?php if(in_array(session('LevelUser'), ['Superuser', 'Supplier'])): ?>
                <th class="th-l"><?php echo e(__('labels.supplier')); ?></th>
                <?php endif; ?>
                <th class="th-l"><?php echo e(__('labels.note')); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $chinesePhotos = json_decode($item->PhotoChinese ?? '[]', true);
                if (!is_array($chinesePhotos)) {
                    $chinesePhotos = $item->PhotoChinese ? [$item->PhotoChinese] : [];
                }
            ?>
            <tr>
                <td><span class="item-no-badge"><?php echo e($item->Ordinal); ?></span></td>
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
                <td class="td-left"><?php echo e($item->Product ?? '-'); ?></td>
                <td class="td-left"><?php echo e($item->ProductChinese ?? '-'); ?></td>
                <td><?php echo e(\App\Helpers\NumberParser::fmt($item->Qty)); ?></td>
                <td><?php echo e($item->Unit ?? '-'); ?></td>
                <td><span class="badge-cur"><?php echo e($item->Currency ?? '-'); ?></span></td>
                <td>
                    <?php if(!empty($item->Price)): ?>
                        <span class="price-val"><?php echo e(\App\Helpers\NumberParser::fmt($item->Price)); ?></span>
                    <?php else: ?>
                        <span class="fill-line"></span>
                    <?php endif; ?>
                </td>
                <?php if(in_array(session('LevelUser'), ['Superuser', 'Supplier'])): ?>
                    <td class="td-left" style="font-size:6pt;color:#555;"><?php echo e($item->Supplier ?? '-'); ?></td>
                <?php endif; ?>
                <td class="td-left" style="font-size:6pt;color:#888;"><?php echo e($item->Note ?? '-'); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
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
        
        <div class="footer-print">
            Printed: <?php echo e(now()->format('d M Y, H:i')); ?> WIB ·
            RFQ-<?php echo e($Header->CodeRFQ ?? ''); ?>

        </div>
    </div>

</div>
</body>
</html><?php /**PATH /var/www/lestari_buying/resources/views/Buying/RequestQuotation/print.blade.php ENDPATH**/ ?>