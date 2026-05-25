<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Packing List - <?php echo e($Header->SW ?? ''); ?></title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Courier New',Courier,monospace;font-size:12px;color:#000;background:#fff;}
        .page{width:210mm;margin:0 auto;padding:10mm 12mm;position:relative;}

        /* header */
        .hdr{border-bottom:2px solid #000;padding-bottom:6px;margin-bottom:4px;}
        .hdr-row{display:flex;justify-content:space-between;align-items:flex-start;gap:8px;}
        .hdr-company{font-size:16px;font-weight:700;text-transform:uppercase;letter-spacing:1px;}
        .hdr-addr{font-size:9px;color:#444;margin-top:2px;line-height:1.4;}

        /* qr code */
        .hdr-qr{flex-shrink:0;text-align:center;}
        .hdr-qr canvas, .hdr-qr img{display:block;}
        .hdr-qr-label{font-size:7.5px;color:#666;margin-top:2px;letter-spacing:0.5px;}

        .title-row{text-align:center;padding:6px 0;border-bottom:1px solid #000;margin-bottom:8px;}
        .title-row h1{font-size:16px;font-weight:700;text-transform:uppercase;letter-spacing:3px;margin:0;}
        .title-row .cn{font-size:11px;font-weight:400;color:#444;}

        /* info */
        .info-tbl{width:100%;border-collapse:collapse;margin-bottom:8px;font-size:11px;}
        .info-tbl td{padding:2px 4px;vertical-align:top;}
        .info-tbl .lbl{font-weight:700;width:110px;white-space:nowrap;}
        .info-tbl .sep{width:10px;text-align:center;}
        .info-tbl .val{font-weight:400;}

        /* items */
        .itbl{width:100%;border-collapse:collapse;margin-bottom:6px;font-size:10.5px;}
        .itbl th,.itbl td{border:1px solid #000;padding:4px 6px;}
        .itbl th{background:#e0e0e0;font-weight:700;font-size:9px;text-transform:uppercase;text-align:center;white-space:nowrap;}
        .itbl td{vertical-align:top;}
        .itbl td.c{text-align:center;}
        .itbl td.r{text-align:right;}
        .itbl tfoot td{font-weight:700;background:#f0f0f0;}
        .pname{font-weight:700;}
        .pcn{font-size:9.5px;color:#555;}

        /* remarks */
        .rmk{border:1px solid #000;padding:6px 8px;margin-bottom:14px;min-height:32px;font-size:10.5px;}
        .rmk-lbl{font-weight:700;font-size:9px;text-transform:uppercase;margin-bottom:2px;}

        /* signature */
        .sig-tbl{width:100%;border-collapse:collapse;margin-top:10px;}
        .sig-tbl td{border:1px solid #000;text-align:center;padding:6px 8px;height:70px;vertical-align:top;width:33.33%;font-size:10px;}
        .sig-lbl{font-weight:700;font-size:9px;text-transform:uppercase;}
        .sig-lbl-cn{font-size:8px;color:#666;font-weight:400;}
        .sig-line{border-bottom:1px solid #999;margin:30px 20px 4px;height:1px;}
        .sig-name{font-size:9px;color:#888;}

        /* footer */
        .ftr{margin-top:8px;font-size:8px;color:#888;display:flex;justify-content:space-between;border-top:1px solid #ccc;padding-top:4px;}

        /* notice */
        .no-price{text-align:center;border:1px dashed #999;padding:4px;margin-bottom:8px;font-size:9px;color:#666;}

        @media print{
            .page{margin:0;padding:8mm 10mm;width:100%;}
            .no-print{display:none!important;}
            @page{size:A4 portrait;margin:0;}
        }
        /* .pbar{position:fixed;top:0;left:0;right:0;background:#333;padding:6px;text-align:center;z-index:9999;}
        .pbar button{padding:5px 16px;border:none;border-radius:4px;font-size:11px;font-weight:600;cursor:pointer;margin:0 4px;font-family:inherit;}
        .pbar .bp{background:#fff;color:#333;}
        .pbar .bc{background:#666;color:#fff;} */
    </style>
</head>
<body>



<div class="page" style="margin-top:40px;">

    
    <div class="hdr">
        <div class="hdr-row">
            <div style="flex:1;">
                <div class="hdr-company"><?php echo e(config('app.company_name', 'PT. Cinyie Jewellry Equipment Indonesia')); ?></div>
                
            </div>
            
            <div class="hdr-qr">
                <div id="qrcode"></div>
                <div class="hdr-qr-label"><?php echo e($Header->SW ?? ''); ?></div>
            </div>
        </div>
    </div>

    
    <div class="title-row">
        <h1>Packing List</h1>
        <div class="cn">装箱单</div>
    </div>

    <div class="no-price">※ This document contains no pricing information / 本文件不含价格信息 ※</div>

    
    <table class="info-tbl">
        <tr>
            <td class="lbl">No. Document</td>
            <td class="sep">:</td>
            <td class="val"><?php echo e($Header->SW ?? '-'); ?></td>
            <td class="lbl">Date / 日期</td>
            <td class="sep">:</td>
            <td class="val"><?php echo e($Header->TransDate ? \Carbon\Carbon::parse($Header->TransDate)->format('d-M-Y') : '-'); ?></td>
        </tr>
        <tr>
            <td class="lbl">Supplier / 供应商</td>
            <td class="sep">:</td>
            <td class="val" colspan="4" style="font-weight:700;"><?php echo e($Header->Supplier ?? '-'); ?></td>
        </tr>
    </table>

    
    <table class="itbl">
        <thead>
            <tr>
                <th style="width:24px;">No</th>
                <th style="min-width:140px;text-align:left;">Product / 产品</th>
                <th style="width:55px;">Qty<br>数量</th>
                <th style="width:36px;">UOM</th>
                
            </tr>
        </thead>
        <tbody>
            <?php $tQ=0;$tC=0;$tGW=0;$tNW=0;$tCBM=0; ?>
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $tQ   += $item->Qty;
                // $tC   += $item->CartonQty ?? 0;
                // $tGW  += $item->GrossWeight ?? 0;
                // $tNW  += $item->NetWeight ?? 0;
                // $tCBM += $item->CBM ?? 0;
            ?>
            <tr>
                <td class="c"><?php echo e($loop->iteration); ?></td>
                <td>
                    <div class="pname"><?php echo e($item->Product); ?></div>
                    <?php if($item->ProductChinese): ?><div class="pcn"><?php echo e($item->ProductChinese); ?></div><?php endif; ?>
                </td>
                <td class="r"><?php echo e(number_format($item->Qty, 0)); ?></td>
                <td class="c"><?php echo e($item->UnitSW ?? '-'); ?></td>
                
                
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
        <tfoot>
            <tr>
                <td class="c" colspan="2" style="text-align:right;">TOTAL :</td>
                <td class="r"><?php echo e(number_format($tQ, 0)); ?></td>
                
            </tr>
        </tfoot>
    </table>

    
    <div class="rmk">
        <div class="rmk-lbl">Remarks / 备注 :</div>
        <?php echo e($Header->Remarks ?: '-'); ?>

    </div>

    
    <table class="sig-tbl">
        <tr>
            <td>
                <div class="sig-lbl">Prepared By <span class="sig-lbl-cn">制单人</span></div>
                <div class="sig-line"></div>
                <div class="sig-name"><?php echo e($Header->UserName ?? session('UserEntry') ?? ''); ?></div>
            </td>
            <td>
                <div class="sig-lbl">Checked By <span class="sig-lbl-cn">审核人</span></div>
                <div class="sig-line"></div>
                <div class="sig-name"></div>
            </td>
            <td>
                <div class="sig-lbl">Received By <span class="sig-lbl-cn">收货人</span></div>
                <div class="sig-line"></div>
                <div class="sig-name"></div>
            </td>
        </tr>
    </table>

    
    <div class="ftr">
        <div>Printed: <?php echo e(now()->format('d-M-Y H:i')); ?> | <?php echo e($Header->SW ?? ''); ?></div>
        <div>Page 1 of 1</div>
    </div>

</div>


<script src="<?php echo e(asset('assets/vendor/libs/qrcode/qrcode.min.js')); ?>"></script>
<script>
    window.onload = function () {
        window.print();
        window.onafterprint = function () {
            window.close();
        };
    };

    (function() {
        // new QRCode(document.getElementById("qrcode"), {
        //     text: <?php echo json_encode($Header->SW ?? 'PL-00000'); ?>,
        //     width: 70,
        //     height: 70,
        //     colorDark: "#000000",
        //     colorLight: "#ffffff",
        //     correctLevel: QRCode.CorrectLevel.M
        // });

        var url = <?php echo json_encode($verifyUrl ?? url('/scan/find/' . ($Header->SW ?? ''))); ?>;
        
        var qr = qrcode(0, 'M');
        qr.addData(url);
        qr.make();
        document.getElementById('qrcode').innerHTML = qr.createSvgTag({
            cellSize: 2.5,
            margin: 0,
            scalable: true
        });
        // Size the SVG
        var svg = document.querySelector('#qrCode svg');
        if (svg) {
            svg.setAttribute('width', '68');
            svg.setAttribute('height', '68');
        }
    })();
</script>

</body>
</html><?php /**PATH /var/www/lestari_buying/resources/views/Buying/DeliveryNote/packing.blade.php ENDPATH**/ ?>