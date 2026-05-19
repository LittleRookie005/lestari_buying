<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>Request for Quotation</title>
<style type="text/css">
    /* ── Client resets ── */
    body, table, td, p, a { -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; }
    table, td { mso-table-lspace:0pt; mso-table-rspace:0pt; }
    img { -ms-interpolation-mode:bicubic; border:0; outline:none; text-decoration:none; }
    body { margin:0 !important; padding:0 !important; background-color:#f4f4f7; }

    /* ── Responsive: hanya untuk Gmail mobile & Apple Mail ── */
    @media only screen and (max-width: 600px) {
        .email-container { width:100% !important; }
        .mobile-pad      { padding:16px !important; }
        .mobile-hide     { display:none !important; }
        .mobile-full     { width:100% !important; display:block !important; }
        .mobile-center   { text-align:center !important; }
        .mobile-badge    { display:block !important; margin-top:6px !important; }
        .tbl-item td     { padding:8px !important; font-size:12px !important; }
        .doc-banner td   { display:block !important; width:100% !important; }
    }
</style>
</head>
<body style="margin:0;padding:0;background-color:#f4f4f7;">


<table role="presentation" cellpadding="0" cellspacing="0" width="100%"
       style="background-color:#f4f4f7;margin:0;padding:0;">
<tr><td align="center" style="padding:24px 12px;">


<table class="email-container" role="presentation" cellpadding="0" cellspacing="0"
       width="600" style="background-color:#ffffff;border-radius:10px;overflow:hidden;
       border:1px solid #e0e0e0;">

    
    <tr>
        <td style="background-color:#7367f0;padding:28px 32px;text-align:center;">
            <p style="margin:0;font-family:Arial,Helvetica,sans-serif;
                      font-size:22px;font-weight:700;color:#ffffff;
                      letter-spacing:1px;">
                ERP System
            </p>
            <p style="margin:6px 0 0;font-family:Arial,Helvetica,sans-serif;
                      font-size:12px;color:rgba(255,255,255,0.75);">
                Buying / Procurement Department
            </p>
        </td>
    </tr>

    
    <tr>
        <td class="doc-banner mobile-pad"
            style="background-color:#faf9ff;border-bottom:2px solid #ebe9fd;
                   padding:14px 32px;">
            <table role="presentation" cellpadding="0" cellspacing="0" width="100%">
                <tr>
                    <td style="font-family:Arial,Helvetica,sans-serif;">
                        <p style="margin:0;font-size:18px;font-weight:700;
                                  color:#7367f0;">
                            <?php echo e($data['refno']); ?>

                        </p>
                        <p style="margin:3px 0 0;font-size:12px;color:#999999;">
                            Date: <?php echo e(\Carbon\Carbon::parse($data['tanggal'])->format('d F Y')); ?>

                        </p>
                    </td>
                    <td align="right" style="vertical-align:middle;">
                        <span class="mobile-badge"
                              style="display:inline-block;background-color:#7367f0;
                                     color:#ffffff;border-radius:20px;
                                     padding:4px 14px;font-family:Arial,Helvetica,sans-serif;
                                     font-size:10px;font-weight:700;letter-spacing:0.5px;
                                     white-space:nowrap;">
                            REQUEST FOR QUOTATION &nbsp;&#183;&nbsp; 询价单
                        </span>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    
    <tr>
        <td class="mobile-pad" style="padding:24px 32px;">

            
            <p style="margin:0 0 6px;font-family:Arial,Helvetica,sans-serif;
                    font-size:15px;font-weight:700;color:#2c2738;">
                Dear Sir / Madam,
            </p>
            <p style="margin:0 0 4px;font-family:Arial,Helvetica,sans-serif;
                    font-size:13px;line-height:1.7;color:#555555;">
                Thank you for your previous offer. Based on our evaluation, we would like to
                proceed and kindly request your <strong>official quotation</strong>
                for the items listed below.
            </p>
            <p style="margin:0 0 16px;font-family:Arial,Helvetica,sans-serif;
                    font-size:12px;color:#999999;">
                感谢您之前的报价。经过评估，我们希望继续推进，请提供以下产品的正式报价单。
            </p>

            
            <?php if(!empty($data['catatan']) && $data['catatan'] !== '-'): ?>
            <table role="presentation" cellpadding="0" cellspacing="0" width="100%"
                   style="margin-bottom:16px;">
                <tr>
                    <td style="background-color:#fff8f0;border-left:3px solid #ff9f43;
                               border-radius:0 4px 4px 0;padding:10px 14px;
                               font-family:Arial,Helvetica,sans-serif;
                               font-size:12px;color:#7a5c00;">
                        <strong>Remarks / 备注:</strong> <?php echo e($data['catatan']); ?>

                    </td>
                </tr>
            </table>
            <?php endif; ?>

            
            <table class="tbl-item" role="presentation" cellpadding="0" cellspacing="0"
                   width="100%"
                   style="border-collapse:collapse;border:1px solid #ebe9fd;
                          border-radius:8px;overflow:hidden;margin-bottom:16px;">

                
                <thead>
                    <tr style="background-color:#7367f0;">
                        <td style="padding:10px 10px;font-family:Arial,Helvetica,sans-serif;
                                   font-size:10px;font-weight:700;color:#ffffff;
                                   text-transform:uppercase;letter-spacing:0.5px;
                                   text-align:center;width:32px;">
                            #
                        </td>
                        <td style="padding:10px 10px;font-family:Arial,Helvetica,sans-serif;
                                   font-size:10px;font-weight:700;color:#ffffff;
                                   text-transform:uppercase;letter-spacing:0.5px;">
                            Product / 产品
                        </td>
                        <td style="padding:10px 10px;font-family:Arial,Helvetica,sans-serif;
                                   font-size:10px;font-weight:700;color:#ffffff;
                                   text-transform:uppercase;letter-spacing:0.5px;
                                   text-align:right;width:60px;">
                            Qty
                        </td>
                        <td class="mobile-hide"
                            style="padding:10px 10px;font-family:Arial,Helvetica,sans-serif;
                                   font-size:10px;font-weight:700;color:#ffffff;
                                   text-transform:uppercase;letter-spacing:0.5px;
                                   text-align:center;width:45px;">
                            Unit
                        </td>
                        <td style="padding:10px 10px;font-family:Arial,Helvetica,sans-serif;
                                   font-size:10px;font-weight:700;color:#ffffff;
                                   text-transform:uppercase;letter-spacing:0.5px;
                                   text-align:right;width:80px;">
                            Price / 单价
                        </td>
                        <td style="padding:10px 10px;font-family:Arial,Helvetica,sans-serif;
                                   font-size:10px;font-weight:700;color:#ffffff;
                                   text-transform:uppercase;letter-spacing:0.5px;
                                   text-align:center;width:50px;">
                            Cur.
                        </td>
                        <td class="mobile-hide"
                            style="padding:10px 10px;font-family:Arial,Helvetica,sans-serif;
                                   font-size:10px;font-weight:700;color:#ffffff;
                                   text-transform:uppercase;letter-spacing:0.5px;
                                   width:70px;">
                            Supplier
                        </td>
                    </tr>
                </thead>

                
                <tbody>
                    <?php $__currentLoopData = $data['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $bgRow  = ($i % 2 === 0) ? '#ffffff' : '#faf9ff';
                        $curKey = strtolower($item['currency_label'] ?? '');
                        [$curBg, $curTxt] = match($curKey) {
                            'usd'        => ['#e8f5e9', '#2e7d32'],
                            'rmb','cny'  => ['#fff0f0', '#c62828'],
                            'sgd'        => ['#e3f2fd', '#1565c0'],
                            default      => ['#ebe9fd', '#5e50ee'],
                        };
                    ?>
                    <tr style="background-color:<?php echo e($bgRow); ?>;
                               border-bottom:1px solid #f0effe;">
                        
                        <td style="padding:10px;text-align:center;vertical-align:middle;">
                            <span style="display:inline-block;width:22px;height:22px;
                                         background-color:#7367f0;color:#ffffff;
                                         border-radius:50%;font-family:Arial,Helvetica,sans-serif;
                                         font-size:11px;font-weight:700;
                                         line-height:22px;text-align:center;">
                                <?php echo e($i + 1); ?>

                            </span>
                        </td>
                        
                        <td style="padding:10px;vertical-align:middle;">
                            <p style="margin:0;font-family:Arial,Helvetica,sans-serif;
                                      font-size:13px;font-weight:700;color:#2c2738;">
                                <?php echo e($item['product_name']); ?>

                            </p>
                            <p style="margin:2px 0 0;font-family:Arial,Helvetica,sans-serif;
                                      font-size:11px;color:#999999;">
                                <?php echo e($item['prod_chinese']); ?>

                            </p>
                        </td>
                        
                        <td style="padding:10px;text-align:right;vertical-align:middle;
                                   font-family:Arial,Helvetica,sans-serif;
                                   font-size:13px;color:#555555;">
                            <?php echo e(number_format($item['qty'], 2)); ?>

                        </td>
                        
                        <td class="mobile-hide"
                            style="padding:10px;text-align:center;vertical-align:middle;
                                   font-family:Arial,Helvetica,sans-serif;
                                   font-size:12px;color:#888888;">
                            <?php echo e($item['unit_label']); ?>

                        </td>
                        
                        <td style="padding:10px;text-align:right;vertical-align:middle;
                                   font-family:Arial,Helvetica,sans-serif;
                                   font-size:13px;font-weight:700;color:#2c2738;">
                            <?php echo e(number_format($item['price'], 2)); ?>

                        </td>
                        
                        <td style="padding:10px;text-align:center;vertical-align:middle;">
                            <span style="display:inline-block;background-color:<?php echo e($curBg); ?>;
                                         color:<?php echo e($curTxt); ?>;border-radius:4px;
                                         padding:2px 7px;font-family:Arial,Helvetica,sans-serif;
                                         font-size:11px;font-weight:700;">
                                <?php echo e($item['currency_label']); ?>

                            </span>
                        </td>
                        
                        <td class="mobile-hide"
                            style="padding:10px;vertical-align:middle;
                                   font-family:Arial,Helvetica,sans-serif;
                                   font-size:12px;color:#666666;">
                            <?php echo e($item['supplier'] ?? '-'); ?>

                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>

            
            <table role="presentation" cellpadding="0" cellspacing="0" width="100%">
                <tr>
                    <td style="background-color:#faf9ff;border:1px solid #ebe9fd;
                            border-radius:8px;padding:14px 18px;">
                        <p style="margin:0 0 4px;font-family:Arial,Helvetica,sans-serif;
                                font-size:12px;color:#555555;line-height:1.7;">
                            &#128203; Please provide your <strong>official quotation</strong>
                            including unit price, valid period, lead time, and payment terms
                            for each item above.
                        </p>
                        <p style="margin:0 0 10px;font-family:Arial,Helvetica,sans-serif;
                                font-size:11px;color:#aaaaaa;">
                            请提供正式报价单，包含单价、报价有效期、交货期及付款方式。
                        </p>
                        <p style="margin:0 0 4px;font-family:Arial,Helvetica,sans-serif;
                                font-size:12px;color:#555555;line-height:1.7;">
                            &#128231; Please reply to this email with your quotation attached
                            or contact our purchasing team directly.
                        </p>
                        <p style="margin:0;font-family:Arial,Helvetica,sans-serif;
                                font-size:11px;color:#aaaaaa;">
                            请回复此邮件并附上报价单，或直接联系我们的采购团队。
                        </p>
                    </td>
                </tr>
            </table>

        </td>
    </tr>

    
    <tr>
        <td style="background-color:#f8f7fa;border-top:1px solid #ebe9fd;
                   padding:18px 32px;text-align:center;">
            <p style="margin:0 0 4px;font-family:Arial,Helvetica,sans-serif;
                      font-size:13px;font-weight:700;color:#7367f0;">
                ERP System
            </p>
            <p style="margin:0 0 2px;font-family:Arial,Helvetica,sans-serif;
                      font-size:11px;color:#aaaaaa;">
                Buying / Procurement Department
            </p>
            <p style="margin:0;font-family:Arial,Helvetica,sans-serif;
                      font-size:11px;color:#aaaaaa;line-height:1.7;">
                This email was automatically generated &nbsp;&#183;&nbsp;
                此邮件由系统自动发送<br>
                Ref: <?php echo e($data['refno']); ?> &nbsp;&#183;&nbsp;
                <?php echo e(now()->format('d M Y H:i')); ?>

            </p>
        </td>
    </tr>

</table>


</td></tr>
</table>


</body>
</html><?php /**PATH /var/www/lestari_buying/resources/views/Buying/RequestQuotation/mail.blade.php ENDPATH**/ ?>