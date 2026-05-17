<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="format-detection" content="telephone=no, date=no, address=no, email=no">
    <title><?php echo e($subject ?? 'Request for Purchase Information'); ?></title>
    <!--[if mso]>
    <noscript>
        <xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml>
    </noscript>
    <![endif]-->
    <style>
        /* Fallback for clients that support <style> */
        @media only screen and (max-width: 600px) {
            .email-container { width: 100% !important; }
            .mobile-pad { padding: 12px 14px !important; }
            .mobile-text { font-size: 13px !important; }
            .mobile-hide { display: none !important; }
            .item-img { width: 50px !important; height: 50px !important; }
        }
    </style>
</head>
<body style="margin:0; padding:0; background-color:#f0f2f5; font-family:'Segoe UI',Arial,sans-serif; font-size:14px; color:#333333;">


<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
       style="background-color:#f0f2f5; margin:0; padding:0;">
    <tr>
        <td align="center" style="padding:24px 12px;">

            
            <table class="email-container" role="presentation" width="600" cellpadding="0" cellspacing="0" border="0"
                   style="max-width:600px; width:100%; background:#ffffff; border-radius:10px; overflow:hidden;
                          box-shadow:0 2px 12px rgba(0,0,0,0.10);">

                
                <tr>
                    <td style="background:linear-gradient(135deg,#1a3c5e 0%,#1e4d78 60%,#2563a8 100%);
                                padding:28px 32px 22px; text-align:center;">
                        <p style="margin:0 0 6px 0; font-size:11px; color:rgba(255,255,255,0.70);
                                  letter-spacing:1.5px; text-transform:uppercase;">
                            PT. Lestari Mulia Sentosa &nbsp;&middot;&nbsp; Purchasing Division
                        </p>
                        <h1 style="margin:0 0 4px 0; font-size:20px; font-weight:700; color:#ffffff; letter-spacing:0.3px;">
                            Request for Purchase Information
                        </h1>
                        <p style="margin:0; font-size:11px; color:rgba(255,255,255,0.55);">
                            采购信息询价函 &nbsp;&middot;&nbsp; Bilingual EN / 中文
                        </p>
                    </td>
                </tr>

                
                <tr>
                    <td style="background:#f8f9fc; border-bottom:1px solid #e8eaf0; padding:14px 28px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td style="font-size:10px; font-weight:700; color:#5b84b1; text-transform:uppercase;
                                           letter-spacing:0.8px; padding:3px 10px 3px 0; white-space:nowrap; width:110px;">
                                    Ref. No &middot; 参考号
                                </td>
                                <td style="font-size:13px; font-weight:700; color:#1a3c5e; padding:3px 16px 3px 0;">
                                    <?php echo e($data['header']->Code ?? '-'); ?>

                                </td>
                                <td style="font-size:10px; font-weight:700; color:#5b84b1; text-transform:uppercase;
                                           letter-spacing:0.8px; padding:3px 10px 3px 0; white-space:nowrap; width:90px;">
                                    Date &middot; 日期
                                </td>
                                <td style="font-size:13px; color:#37474f; padding:3px 0;">
                                    <?php echo e(isset($data['header']->TransDate) ? \Carbon\Carbon::parse($data['header']->TransDate)->format('d M Y') : '-'); ?>

                                </td>
                            </tr>
                            <tr>
                                <td style="font-size:10px; font-weight:700; color:#5b84b1; text-transform:uppercase;
                                           letter-spacing:0.8px; padding:3px 10px 3px 0; white-space:nowrap;">
                                    From &middot; 发件方
                                </td>
                                <td style="font-size:13px; color:#37474f; padding:3px 16px 3px 0;">
                                    PT. Lestari Mulia Sentosa
                                </td>
                                <td style="font-size:10px; font-weight:700; color:#5b84b1; text-transform:uppercase;
                                           letter-spacing:0.8px; padding:3px 10px 3px 0; white-space:nowrap;">
                                    Status &middot; 状态
                                </td>
                                <td style="font-size:13px; color:#37474f; padding:3px 0;">
                                    <span style="background:#e3f2fd; color:#1565c0; border-radius:4px;
                                                 padding:2px 8px; font-size:11px; font-weight:700;">
                                        <?php echo e($data['header']->Status ?? '-'); ?>

                                    </span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                
                <tr>
                    <td class="mobile-pad" style="padding:20px 28px 16px; border-bottom:1px solid #e8eaf0;">
                        <p class="mobile-text" style="margin:0 0 12px 0; font-size:13px; color:#37474f; line-height:1.8;">
                            Dear Sir / Madam,<br><br>
                            We hope this message finds you well. We are writing to request purchase information
                            from your esteemed company. Kindly provide your best quotation &mdash; including
                            unit price, total price, and estimated delivery time &mdash; for the items listed below.
                        </p>
                        <p class="mobile-text" style="margin:0; font-size:12px; color:#7986cb; line-height:1.8;
                                  padding-top:10px; border-top:1px dashed #e0e3ef;">
                            尊敬的供应商，您好！<br>
                            感谢您一直以来对我们的支持与合作。我们现向贵公司询价，烦请提供以下商品的最优报价，
                            包括单价、总价及预计交货时间，以便我们进一步跟进。
                        </p>
                    </td>
                </tr>

                
                <?php if(!empty($data['header']->Remarks)): ?>
                <tr>
                    <td class="mobile-pad" style="padding:12px 28px; border-bottom:1px solid #e8eaf0;">
                        <p style="margin:0 0 4px 0; font-size:10px; font-weight:700; color:#5b84b1;
                                  text-transform:uppercase; letter-spacing:0.8px;">
                            Remarks &middot; 备注
                        </p>
                        <p style="margin:0; font-size:13px; color:#37474f; background:#f0f4ff;
                                  border-left:3px solid #2563a8; padding:8px 12px; border-radius:0 4px 4px 0;">
                            <?php echo e($data['header']->Remarks); ?>

                        </p>
                    </td>
                </tr>
                <?php endif; ?>

                
                <tr>
                    <td style="padding:14px 28px 10px; font-size:11px; font-weight:700; color:#1a3c5e;
                               text-transform:uppercase; letter-spacing:1px; border-bottom:2px solid #e8eaf0;">
                        &#128203; Item List &middot; 商品清单
                    </td>
                </tr>

                
                <?php
                    $embedCache = [];
                    $itemSrcs   = [];
                    foreach ($data['items'] as $i => $item) {
                        $src = null;
                        if ($item->Photo && isset($data['images'][$item->Photo])) {
                            $p = $data['images'][$item->Photo];
                            if (!isset($embedCache[$p])) $embedCache[$p] = $message->embed($p);
                            $src = $embedCache[$p];
                        }
                        $itemSrcs[$i] = $src;
                    }
                ?>

                
                <tr>
                    <td style="padding:0;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                               style="border-collapse:collapse; font-size:12px;">

                            
                            <tr style="background:#1a3c5e; color:#ffffff;">
                                <th style="padding:9px 6px; text-align:center; font-weight:600; font-size:10px;
                                           border:1px solid #15324f; white-space:nowrap; width:32px;">
                                    No.
                                </th>
                                <th style="padding:9px 6px; text-align:center; font-weight:600; font-size:10px;
                                           border:1px solid #15324f; width:80px;">
                                    Photo<br>
                                    <span style="font-weight:400; font-size:9px; color:rgba(255,255,255,0.60);">图片</span>
                                </th>
                                <th style="padding:9px 6px; text-align:left; font-weight:600; font-size:10px;
                                           border:1px solid #15324f;">
                                    Product Name<br>
                                    <span style="font-weight:400; font-size:9px; color:rgba(255,255,255,0.60);">英文名称</span>
                                </th>
                                <th style="padding:9px 6px; text-align:center; font-weight:600; font-size:10px;
                                           border:1px solid #15324f; width:48px;">
                                    Qty<br>
                                    <span style="font-weight:400; font-size:9px; color:rgba(255,255,255,0.60);">数量</span>
                                </th>
                                <th style="padding:9px 6px; text-align:center; font-weight:600; font-size:10px;
                                           border:1px solid #15324f; width:50px;">
                                    UOM<br>
                                    <span style="font-weight:400; font-size:9px; color:rgba(255,255,255,0.60);">单位</span>
                                </th>
                                <th style="padding:9px 6px; text-align:left; font-weight:600; font-size:10px;
                                           border:1px solid #15324f;">
                                    Note<br>
                                    <span style="font-weight:400; font-size:9px; color:rgba(255,255,255,0.60);">说明</span>
                                </th>
                            </tr>

                            
                            <?php $__currentLoopData = $data['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr style="background:<?php echo e($i % 2 === 0 ? '#ffffff' : '#f5f8ff'); ?>;">
                                <td style="padding:8px 6px; text-align:center; border:1px solid #e8eaf0;
                                           font-weight:700; color:#1a3c5e; font-size:13px; vertical-align:middle;">
                                    <?php echo e($item->Ordinal); ?>

                                </td>
                                <td style="padding:6px; text-align:center; border:1px solid #e8eaf0; vertical-align:middle;">
                                    <?php if($itemSrcs[$i]): ?>
                                        <img class="item-img" src="<?php echo e($itemSrcs[$i]); ?>" alt="<?php echo e($item->Product); ?>"
                                             width="70" height="70"
                                             style="width:70px; height:70px; object-fit:cover; border-radius:4px;
                                                    border:1px solid #dee2e6; display:block; margin:0 auto;">
                                    <?php else: ?>
                                        <div style="width:70px; height:70px; background:#f0f0f0; border-radius:4px;
                                                    border:1px dashed #ccc; display:table-cell; vertical-align:middle;
                                                    text-align:center; font-size:9px; color:#aaa; margin:0 auto;">
                                            No Image
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td style="padding:8px 8px; border:1px solid #e8eaf0; color:#37474f;
                                           font-size:13px; vertical-align:middle; min-width:100px;">
                                    <?php echo e($item->Product ?? '-'); ?>

                                </td>
                                <td style="padding:8px 6px; text-align:center; border:1px solid #e8eaf0;
                                           color:#37474f; font-size:13px; font-weight:600; vertical-align:middle;">
                                    <?php echo e($item->Qty ?? '-'); ?>

                                </td>
                                <td style="padding:8px 6px; text-align:center; border:1px solid #e8eaf0;
                                           color:#37474f; font-size:13px; vertical-align:middle;">
                                    <?php echo e($item->UOM ?? '-'); ?>

                                </td>
                                <td style="padding:8px 8px; border:1px solid #e8eaf0; color:#37474f;
                                           font-size:12px; vertical-align:middle;">
                                    <?php echo e($item->Note ?? '-'); ?>

                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        </table>
                    </td>
                </tr>

                
                <?php if(!empty($data['_attach_files'])): ?>
                <tr>
                    <td class="mobile-pad" style="padding:14px 28px; border-top:1px solid #e8eaf0;">
                        <p style="margin:0 0 8px 0; font-size:10px; font-weight:700; color:#5b84b1;
                                  text-transform:uppercase; letter-spacing:0.8px;">
                            &#128206; Attachments &middot; 附件文件
                        </p>
                        <p style="margin:0;">
                            <?php $__currentLoopData = $data['_attach_files']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <span style="display:inline-block; background:#e3f2fd; border:1px solid #90caf9;
                                             border-radius:4px; padding:3px 10px; font-size:11px; color:#1565c0;
                                             margin:3px 3px;">
                                    &#128206; <?php echo e($f['name']); ?>

                                </span>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </p>
                        <p style="margin:6px 0 0 0; font-size:10px; color:#aaa;">
                            Files are attached directly to this email &middot; 文件已直接附在此邮件中
                        </p>
                    </td>
                </tr>
                <?php endif; ?>

                
                <tr>
                    <td class="mobile-pad" style="background:#f8f9fc; border-top:1px solid #e8eaf0;
                               padding:18px 28px; text-align:center;">
                        <p style="margin:0 0 4px 0; font-size:13px; color:#555; line-height:1.8;">
                            We look forward to your prompt response. Thank you for your continued support.
                        </p>
                        <p style="margin:0 0 14px 0; font-size:11px; color:#7986cb;">
                            期待您的及时回复，感谢您一直以来的支持与合作。
                        </p>
                        <p style="margin:0; font-size:13px; color:#555; line-height:1.8;">
                            Yours sincerely &middot; 此致敬礼,<br>
                            <strong style="color:#1a3c5e;">Purchasing Division &middot; 采购部</strong><br>
                            <strong style="color:#1a3c5e;">PT. Lestari Mulia Sentosa</strong>
                        </p>
                        <p style="margin:14px 0 0 0; padding-top:12px; border-top:1px solid #e8eaf0;
                                  font-size:10px; color:#bbb; line-height:1.7;">
                            This email was generated automatically by the ERP system. Please do not reply directly.<br>
                            <span style="color:#c5cae9;">此邮件由ERP系统自动生成，请勿直接回复。</span><br>
                            <?php echo e(now()->format('d F Y, H:i')); ?> WIB
                        </p>
                    </td>
                </tr>

            </table>
            

        </td>
    </tr>
</table>


</body>
</html><?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseInquiry/mail.blade.php ENDPATH**/ ?>