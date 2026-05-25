
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="x-apple-disable-message-reformatting">
    <title>Invoice <?php echo e($data['code_inv'] ?? ''); ?></title>
    <!--[if mso]>
    <noscript><xml>
        <o:OfficeDocumentSettings>
            <o:PixelsPerInch>96</o:PixelsPerInch>
        </o:OfficeDocumentSettings>
    </xml></noscript>
    <![endif]-->
    <style>
        /* Reset */
        body, table, td, a { -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; }
        table, td { mso-table-lspace:0pt; mso-table-rspace:0pt; }
        img { -ms-interpolation-mode:bicubic; border:0; height:auto; line-height:100%; outline:none; text-decoration:none; }
        body { margin:0; padding:0; width:100% !important; height:100% !important; background-color:#f4f4f7; }

        /* Responsive */
        @media only screen and (max-width: 620px) {
            .email-container { width:100% !important; }
            .fluid { max-width:100% !important; height:auto !important; }
            .stack-col { display:block !important; width:100% !important; max-width:100% !important; }
            .stack-col-padding { padding-left:20px !important; padding-right:20px !important; }
            .mob-center { text-align:center !important; }
            .mob-pad { padding:12px 16px !important; }
            .mob-hide { display:none !important; }
            .mob-font-lg { font-size:20px !important; }
            .mob-font-sm { font-size:11px !important; }
            td.item-td { display:block !important; width:100% !important; text-align:left !important; padding:3px 16px !important; }
            tr.item-row td { border-bottom:none !important; }
            tr.item-row td:last-child { border-bottom:1px solid #e5e7eb !important; padding-bottom:10px !important; }
            tr.item-row td:first-child { padding-top:10px !important; }
        }
    </style>
</head>

<body style="margin:0;padding:0;background-color:#f4f4f7;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;">

<!-- Preheader (hidden text for inbox preview) -->
<div style="display:none;font-size:1px;color:#f4f4f7;line-height:1px;max-height:0;max-width:0;opacity:0;overflow:hidden;">
    Invoice <?php echo e($data['code_inv'] ?? ''); ?> — <?php echo e($data['supplier'] ?? ''); ?> — Total: <?php echo e(number_format($data['grand_total'] ?? 0, 2)); ?>

</div>

<!-- Full-width wrapper -->
<table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color:#f4f4f7;">
<tr>
<td align="center" style="padding:24px 12px;">

    <!-- Email container 580px -->
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="580" class="email-container" style="max-width:580px;width:100%;background-color:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,0.08);">

        <!-- ═══ Top accent bar ═══ -->
        <tr>
            <td style="height:4px;background:linear-gradient(90deg,#4338ca,#7c3aed,#a855f7);font-size:0;line-height:0;">&nbsp;</td>
        </tr>

        <!-- ═══ Header ═══ -->
        <tr>
            <td style="padding:28px 32px 20px;" class="mob-pad">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                    <tr>
                        <td style="vertical-align:top;">
                            <div style="font-size:22px;font-weight:800;color:#4338ca;letter-spacing:-0.5px;line-height:1.1;" class="mob-font-lg">
                                PURCHASE INVOICE
                            </div>
                            <div style="font-size:11px;color:#94a3b8;margin-top:3px;">采购发票 · Purchase Invoice</div>
                        </td>
                        <td style="vertical-align:top;text-align:right;">
                            <div style="font-size:16px;font-weight:700;color:#1e293b;">
                                <span style="color:#4338ca;">#</span> <?php echo e($data['code_inv'] ?? ''); ?>

                            </div>
                            <div style="margin-top:4px;">
                                <span style="display:inline-block;padding:2px 10px;border-radius:20px;font-size:9px;font-weight:700;letter-spacing:0.5px;text-transform:uppercase;
                                    <?php echo e(($data['status'] ?? '') === 'Sent' ? 'background-color:#d1fae5;color:#065f46;' : 'background-color:#fef3c7;color:#92400e;'); ?>">
                                    ● <?php echo e($data['status'] ?? 'Draft'); ?>

                                </span>
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- ═══ Info cards ═══ -->
        <tr>
            <td style="padding:0 32px 20px;" class="mob-pad">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="border:1px solid #e5e7eb;border-radius:6px;overflow:hidden;">
                    <!-- Row 1 -->
                    <tr>
                        <td class="stack-col" width="50%" style="padding:10px 14px;border-bottom:1px solid #e5e7eb;border-right:1px solid #e5e7eb;vertical-align:top;">
                            <div style="font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#94a3b8;margin-bottom:2px;">Supplier 供应商</div>
                            <div style="font-size:12px;font-weight:700;color:#4338ca;"><?php echo e($data['supplier'] ?? '-'); ?></div>
                        </td>
                        <td class="stack-col" width="50%" style="padding:10px 14px;border-bottom:1px solid #e5e7eb;vertical-align:top;">
                            <div style="font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#94a3b8;margin-bottom:2px;">Invoice Date 发票日期</div>
                            <div style="font-size:11px;font-weight:600;color:#1e293b;">
                                <?php echo e($data['inv_date'] ? \Carbon\Carbon::parse($data['inv_date'])->format('d M Y') : '-'); ?>

                            </div>
                        </td>
                    </tr>
                    <!-- Row 2 -->
                    <tr>
                        <td class="stack-col" width="50%" style="padding:10px 14px;border-bottom:1px solid #e5e7eb;border-right:1px solid #e5e7eb;vertical-align:top;">
                            <div style="font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#94a3b8;margin-bottom:2px;">Payment Terms 付款方式</div>
                            <div style="font-size:11px;font-weight:600;color:#1e293b;"><?php echo e($data['payment_terms'] ?? '-'); ?></div>
                        </td>
                        <td class="stack-col" width="50%" style="padding:10px 14px;border-bottom:1px solid #e5e7eb;vertical-align:top;">
                            <div style="font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#94a3b8;margin-bottom:2px;">Due Date 到期日</div>
                            <div style="font-size:11px;font-weight:600;color:#1e293b;">
                                <?php echo e($data['due_date'] ? \Carbon\Carbon::parse($data['due_date'])->format('d M Y') : '-'); ?>

                            </div>
                        </td>
                    </tr>
                    <!-- Row 3 -->
                    <tr>
                        <td class="stack-col" width="50%" style="padding:10px 14px;border-right:1px solid #e5e7eb;vertical-align:top;">
                            <div style="font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#94a3b8;margin-bottom:2px;">Created By 创建者</div>
                            <div style="font-size:11px;font-weight:600;color:#1e293b;"><?php echo e($data['entry_by'] ?? '-'); ?></div>
                        </td>
                        <td class="stack-col" width="50%" style="padding:10px 14px;vertical-align:top;">
                            <div style="font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:#94a3b8;margin-bottom:2px;">Entry Date 录入日期</div>
                            <div style="font-size:11px;font-weight:600;color:#1e293b;"><?php echo e($data['entry_date'] ?? '-'); ?></div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- ═══ Items section title ═══ -->
        <tr>
            <td style="padding:0 32px 8px;" class="mob-pad">
                <div style="font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:#4338ca;padding-bottom:6px;border-bottom:2px solid #4338ca;">
                    Items 项目明细 (<?php echo e(count($data['items'] ?? [])); ?>)
                </div>
            </td>
        </tr>

        <!-- ═══ Items table ═══ -->
        <tr>
            <td style="padding:0 32px 16px;" class="mob-pad">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="border:1px solid #e5e7eb;border-radius:6px;overflow:hidden;">
                    <!-- Table header -->
                    <tr style="background-color:#f8fafc;">
                        <td style="padding:6px 8px;font-size:8px;font-weight:700;text-transform:uppercase;letter-spacing:0.4px;color:#475569;border-bottom:2px solid #e5e7eb;width:24px;" class="mob-hide">No</td>
                        <td style="padding:6px 8px;font-size:8px;font-weight:700;text-transform:uppercase;letter-spacing:0.4px;color:#475569;border-bottom:2px solid #e5e7eb;">Product 产品</td>
                        <td style="padding:6px 8px;font-size:8px;font-weight:700;text-transform:uppercase;letter-spacing:0.4px;color:#475569;border-bottom:2px solid #e5e7eb;text-align:center;width:52px;" class="mob-hide">Qty</td>
                        <td style="padding:6px 8px;font-size:8px;font-weight:700;text-transform:uppercase;letter-spacing:0.4px;color:#475569;border-bottom:2px solid #e5e7eb;text-align:right;width:68px;" class="mob-hide">Price</td>
                        <td style="padding:6px 8px;font-size:8px;font-weight:700;text-transform:uppercase;letter-spacing:0.4px;color:#475569;border-bottom:2px solid #e5e7eb;text-align:right;width:72px;">Total</td>
                    </tr>

                    <?php $__currentLoopData = ($data['items'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="item-row" style="border-bottom:1px solid #f1f5f9;">
                        <!-- No -->
                        <td class="item-td mob-hide" style="padding:8px 8px;vertical-align:top;border-bottom:1px solid #f1f5f9;">
                            <div style="display:inline-block;width:18px;height:18px;background-color:#4338ca;color:#fff;border-radius:50%;font-size:9px;font-weight:700;text-align:center;line-height:18px;"><?php echo e($i + 1); ?></div>
                        </td>
                        <!-- Product -->
                        <td class="item-td" style="padding:8px 8px;vertical-align:top;border-bottom:1px solid #f1f5f9;">
                            <div style="font-size:11px;font-weight:600;color:#1e293b;"><?php echo e($item['product'] ?? ''); ?></div>
                            <?php if(!empty($item['product_chinese'])): ?>
                                <div style="font-size:9px;color:#64748b;margin-top:1px;"><?php echo e($item['product_chinese']); ?></div>
                            <?php endif; ?>
                            <?php if(!empty($item['note'])): ?>
                                <div style="font-size:8px;color:#94a3b8;margin-top:2px;">📝 <?php echo e($item['note']); ?></div>
                            <?php endif; ?>
                            
                            <div style="display:none;font-size:9px;color:#64748b;margin-top:3px;" class="mob-show">
                                <?php echo e(number_format($item['qty'] ?? 0)); ?> <?php echo e($item['uom'] ?? ''); ?> × <?php echo e($item['currency'] ?? ''); ?> <?php echo e(number_format($item['price'] ?? 0, 2)); ?>

                                <?php if(($item['discount'] ?? 0) > 0): ?>
                                    <span style="color:#dc2626;">disc -<?php echo e(number_format($item['discount'], 2)); ?></span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <!-- Qty -->
                        <td class="item-td mob-hide" style="padding:8px 8px;vertical-align:top;text-align:center;border-bottom:1px solid #f1f5f9;font-size:10px;">
                            <?php echo e(number_format($item['qty'] ?? 0)); ?> <?php echo e($item['uom'] ?? ''); ?>

                        </td>
                        <!-- Price -->
                        <td class="item-td mob-hide" style="padding:8px 8px;vertical-align:top;text-align:right;border-bottom:1px solid #f1f5f9;font-size:10px;">
                            <?php echo e(number_format($item['price'] ?? 0, 2)); ?>

                            <?php if(($item['discount'] ?? 0) > 0): ?>
                                <div style="font-size:8px;color:#dc2626;">disc -<?php echo e(number_format($item['discount'], 2)); ?></div>
                            <?php endif; ?>
                        </td>
                        <!-- Total -->
                        <td class="item-td" style="padding:8px 8px;vertical-align:top;text-align:right;border-bottom:1px solid #f1f5f9;font-size:11px;font-weight:700;color:#4338ca;">
                            <?php echo e(number_format($item['total_price'] ?? 0, 2)); ?>

                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </table>
            </td>
        </tr>

        <!-- ═══ Charges ═══ -->
        <?php if(!empty($data['charges']) && count($data['charges']) > 0): ?>
        <tr>
            <td style="padding:0 32px 4px;" class="mob-pad">
                <div style="font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;color:#ea580c;padding-bottom:6px;border-bottom:2px solid #ea580c;">
                    Additional Charges 附加费用
                </div>
            </td>
        </tr>
        <tr>
            <td style="padding:0 32px 16px;" class="mob-pad">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="border:1px solid #fed7aa;border-radius:6px;overflow:hidden;">
                    <tr style="background-color:#fff7ed;">
                        <td style="padding:5px 8px;font-size:8px;font-weight:700;text-transform:uppercase;letter-spacing:0.4px;color:#9a3412;border-bottom:2px solid #fed7aa;">Description 描述</td>
                        <td style="padding:5px 8px;font-size:8px;font-weight:700;text-transform:uppercase;letter-spacing:0.4px;color:#9a3412;border-bottom:2px solid #fed7aa;text-align:right;width:100px;">Amount 金额</td>
                    </tr>
                    <?php $__currentLoopData = $data['charges']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $charge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td style="padding:7px 8px;font-size:10px;font-weight:600;color:#1e293b;border-bottom:1px solid #fef3c7;">
                            <?php echo e($charge['description'] ?? ''); ?>

                            <?php if(!empty($charge['note'])): ?>
                                <span style="font-size:8px;color:#94a3b8;font-weight:400;"> — <?php echo e($charge['note']); ?></span>
                            <?php endif; ?>
                        </td>
                        <td style="padding:7px 8px;font-size:10px;font-weight:700;color:#ea580c;text-align:right;border-bottom:1px solid #fef3c7;">
                            +<?php echo e(number_format($charge['amount'] ?? 0, 2)); ?>

                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </table>
            </td>
        </tr>
        <?php endif; ?>

        <!-- ═══ Summary ═══ -->
        <tr>
            <td style="padding:0 32px 24px;" class="mob-pad">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                    <tr>
                        <td width="50%">&nbsp;</td>
                        <td width="50%">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="border:1px solid #e5e7eb;border-radius:6px;overflow:hidden;">
                                <!-- SubTotal -->
                                <tr>
                                    <td style="padding:7px 12px;font-size:10px;color:#64748b;border-bottom:1px solid #f1f5f9;">Subtotal 小计</td>
                                    <td style="padding:7px 12px;font-size:10px;font-weight:600;color:#1e293b;text-align:right;border-bottom:1px solid #f1f5f9;">
                                        <?php echo e(number_format($data['sub_total'] ?? 0, 2)); ?>

                                    </td>
                                </tr>
                                <!-- Discount -->
                                <?php if(($data['discount'] ?? 0) > 0): ?>
                                <tr>
                                    <td style="padding:7px 12px;font-size:10px;color:#64748b;border-bottom:1px solid #f1f5f9;">Discount 折扣</td>
                                    <td style="padding:7px 12px;font-size:10px;font-weight:600;color:#dc2626;text-align:right;border-bottom:1px solid #f1f5f9;">
                                        -<?php echo e(number_format($data['discount'], 2)); ?>

                                    </td>
                                </tr>
                                <?php endif; ?>
                                <!-- Charges -->
                                <?php if(($data['charges_total'] ?? 0) > 0): ?>
                                <tr>
                                    <td style="padding:7px 12px;font-size:10px;color:#64748b;border-bottom:1px solid #f1f5f9;">Charges 附加费</td>
                                    <td style="padding:7px 12px;font-size:10px;font-weight:600;color:#ea580c;text-align:right;border-bottom:1px solid #f1f5f9;">
                                        +<?php echo e(number_format($data['charges_total'], 2)); ?>

                                    </td>
                                </tr>
                                <?php endif; ?>
                                <!-- Grand Total -->
                                <tr>
                                    <td style="padding:10px 12px;font-size:10px;font-weight:700;color:#e0e7ff;background-color:#4338ca;">GRAND TOTAL 总计</td>
                                    <td style="padding:10px 12px;font-size:14px;font-weight:800;color:#ffffff;text-align:right;background-color:#4338ca;">
                                        <?php echo e(number_format($data['grand_total'] ?? 0, 2)); ?>

                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- ═══ Remarks ═══ -->
        <?php if(!empty($data['remarks'])): ?>
        <tr>
            <td style="padding:0 32px 24px;" class="mob-pad">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color:#f8fafc;border:1px solid #e5e7eb;border-radius:6px;">
                    <tr>
                        <td style="padding:10px 14px;">
                            <div style="font-size:8px;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;color:#94a3b8;margin-bottom:3px;">Remarks 备注</div>
                            <div style="font-size:10px;color:#475569;"><?php echo e($data['remarks']); ?></div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <?php endif; ?>

        <!-- ═══ Footer ═══ -->
        <tr>
            <td style="padding:16px 32px;background-color:#f8fafc;border-top:1px solid #e5e7eb;" class="mob-pad">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                    <tr>
                        <td style="font-size:9px;color:#94a3b8;line-height:1.5;">
                            <div>This is an automated email from ERP System.</div>
                            <div>此邮件由ERP系统自动发送。</div>
                            <div style="margin-top:4px;color:#cbd5e1;"><?php echo e($data['code_inv'] ?? ''); ?> · <?php echo e(now()->format('d M Y H:i')); ?></div>
                        </td>
                        <td style="text-align:right;vertical-align:top;">
                            <div style="font-size:8px;color:#cbd5e1;">Do not reply to this email</div>
                            <div style="font-size:8px;color:#cbd5e1;">请勿回复此邮件</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

    </table>
    <!-- /Email container -->

</td>
</tr>
</table>
<!-- /Full-width wrapper -->

</body>
</html><?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseInvoice/mail.blade.php ENDPATH**/ ?>