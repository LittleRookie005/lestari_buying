<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>PI · <?php echo e($Header->code_inv); ?></title>
        <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600;700&family=Playfair+Display:wght@700;900&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
        <style>
            /* ══════════════════════════════════════════
            RESET & BASE
            ══════════════════════════════════════════ */
            *,
            *::before,
            *::after {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
            }

            body {
                background: #dde1e7;
                font-family: 'DM Sans', 'PingFang SC', 'Microsoft YaHei', sans-serif;
                min-height: 100vh;
                padding: 28px 24px;
            }

            /* ══════════════════════════════════════════
            TOOLBAR  (hidden on print)
            ══════════════════════════════════════════ */
            /* .toolbar {
                display: flex;
                align-items: center;
                gap: 10px;
                margin-bottom: 28px;
                flex-wrap: wrap;
            }

            .toolbar h2 {
                font-size: 11px;
                font-weight: 600;
                color: #6b7280;
                text-transform: uppercase;
                letter-spacing: 0.12em;
                margin-right: auto;
            } */

            /* .btn-back {
                padding: 7px 16px;
                border: 1.5px solid #6b7280;
                border-radius: 20px;
                font-family: 'DM Sans', sans-serif;
                font-size: 12px;
                font-weight: 600;
                cursor: pointer;
                background: transparent;
                color: #374151;
                text-decoration: none;
            }

            .btn-print {
                padding: 7px 18px;
                border: 1.5px solid #2563eb;
                border-radius: 20px;
                font-family: 'DM Sans', sans-serif;
                font-size: 12px;
                font-weight: 600;
                cursor: pointer;
                background: #2563eb;
                color: #fff;
                border: none;
            } */

            /* ══════════════════════════════════════════
            ERP DOCUMENT  — A4
            ══════════════════════════════════════════ */
            .doc-wrap {
                display: flex;
                justify-content: center;
            }

            .erp {
                width: 210mm;
                min-height: 297mm;
                background: #fff;
                position: relative;
                overflow: hidden;
                box-shadow: 0 12px 48px rgba(0, 0, 0, 0.14);
            }

            /* decorative bars */
            .erp::after {
                content: '';
                position: absolute;
                top: 0;
                right: 0;
                width: 5px;
                height: 100%;
                background: linear-gradient(180deg, #3b82f6 0%, #1e40af 60%, #0f172a 100%);
            }

            .top-stripe {
                height: 5px;
                background: #0f172a;
            }

            /* watermark — shows status text */
            .watermark {
                position: absolute;
                top: 46%;
                left: 50%;
                transform: translate(-50%, -50%) rotate(-32deg);
                font-family: 'Playfair Display', serif;
                font-size: 80pt;
                font-weight: 900;
                color: rgba(203, 213, 225, 0.09);
                letter-spacing: 0.06em;
                pointer-events: none;
                user-select: none;
                white-space: nowrap;
            }

            .page {
                padding: 13mm 15mm 11mm 15mm;
            }

            /* ─── BILINGUAL MICRO-LABEL ─── */
            .lbl {
                display: flex;
                flex-direction: column;
                gap: 1px;
            }

            .lbl .en {
                font-size: 6.5pt;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.1em;
                color: #94a3b8;
                line-height: 1;
            }

            .lbl .zh {
                font-size: 6.5pt;
                color: #cbd5e1;
                line-height: 1;
            }

            /* ─── HEADER ─── */
            .erp-header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                margin-bottom: 9mm;
            }

            .company-name {
                font-family: 'Playfair Display', serif;
                font-size: 28pt;
                font-weight: 900;
                color: #0f172a;
                letter-spacing: -0.02em;
                line-height: 1;
            }

            .company-sub {
                font-size: 7.5pt;
                color: #94a3b8;
                letter-spacing: 0.1em;
                text-transform: uppercase;
                margin-top: 4px;
                font-weight: 500;
            }

            .doc-block {
                text-align: right;
            }

            .doc-eyebrow {
                font-size: 7pt;
                text-transform: uppercase;
                letter-spacing: 0.14em;
                color: #94a3b8;
                font-weight: 600;
            }

            .doc-eyebrow .zh {
                font-size: 7pt;
                color: #cbd5e1;
                margin-left: 3px;
            }

            .doc-title {
                font-family: 'Playfair Display', serif;
                font-size: 30pt;
                font-weight: 900;
                color: #0f172a;
                line-height: 1;
                margin-top: 1px;
            }

            .doc-code {
                font-family: 'IBM Plex Mono', monospace;
                font-size: 10pt;
                color: #3b82f6;
                font-weight: 600;
                margin-top: 5px;
            }

            .status-badge {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                font-size: 7.5pt;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.1em;
                padding: 3px 10px;
                border-radius: 20px;
                margin-top: 7px;
                border: 1.5px solid;
            }

            .status-badge.draft {
                background: #fffbeb;
                border-color: #f59e0b;
                color: #92400e;
            }

            .status-badge.posted {
                background: #f0fdf4;
                border-color: #22c55e;
                color: #14532d;
            }

            .status-badge.paid {
                background: #eff6ff;
                border-color: #3b82f6;
                color: #1e3a8a;
            }

            .status-badge.void {
                background: #fef2f2;
                border-color: #ef4444;
                color: #7f1d1d;
            }

            .status-dot {
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: currentColor;
            }

            /* ─── META GRID ─── */
            .meta-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                border: 1.5px solid #e2e8f0;
                border-radius: 8px;
                overflow: hidden;
                margin-bottom: 7mm;
            }

            .meta-cell {
                padding: 8px 12px;
                border-right: 1.5px solid #e2e8f0;
            }

            .meta-cell:last-child {
                border-right: none;
            }

            .meta-cell:nth-child(n+5) {
                border-top: 1.5px solid #e2e8f0;
            }

            .meta-cell .val {
                margin-top: 4px;
                font-size: 9.5pt;
                font-weight: 600;
                color: #0f172a;
            }

            .meta-cell .val.mono {
                font-family: 'IBM Plex Mono', monospace;
                font-size: 9pt;
            }

            .meta-cell .val.blue {
                color: #2563eb;
            }

            .meta-cell .val.muted {
                color: #94a3b8;
                font-style: italic;
                font-size: 8.5pt;
                font-weight: 400;
            }

            /* ─── SUPPLIER STRIP ─── */
            .supplier-strip {
                background: #f8fafc;
                border: 1.5px solid #e2e8f0;
                border-radius: 8px;
                padding: 9px 14px;
                margin-bottom: 7mm;
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .supplier-icon {
                width: 34px;
                height: 34px;
                background: #0f172a;
                border-radius: 7px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 16pt;
                flex-shrink: 0;
            }

            .supplier-name {
                font-size: 11pt;
                font-weight: 700;
                color: #0f172a;
                margin-top: 3px;
            }

            /* ─── SECTION HEAD ─── */
            .section-head {
                display: flex;
                align-items: center;
                gap: 8px;
                margin-bottom: 3mm;
            }

            .sec-label {
                white-space: nowrap;
                display: flex;
                flex-direction: column;
                gap: 1px;
            }

            .sec-label .en {
                font-size: 7pt;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.12em;
                color: #64748b;
            }

            .sec-label .zh {
                font-size: 6.5pt;
                color: #cbd5e1;
            }

            .sec-line {
                flex: 1;
                height: 1px;
                background: #e2e8f0;
            }

            .sec-count {
                font-family: 'IBM Plex Mono', monospace;
                font-size: 7pt;
                color: #94a3b8;
                background: #f1f5f9;
                padding: 2px 7px;
                border-radius: 10px;
            }

            /* ─── TH BILINGUAL ─── */
            .th-lbl {
                display: flex;
                flex-direction: column;
                gap: 1px;
            }

            .th-lbl .en {
                font-size: 6.5pt;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.08em;
                color: #64748b;
                line-height: 1;
            }

            .th-lbl .zh {
                font-size: 6pt;
                color: #475569;
                line-height: 1;
            }

            /* ─── ITEMS TABLE ─── */
            .items-table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 6mm;
                font-size: 8.5pt;
            }

            .items-table thead tr {
                background: #0f172a;
            }

            .items-table thead th {
                padding: 7px 8px;
                text-align: left;
                vertical-align: bottom;
                color: #64748b;
            }

            .items-table thead th:first-child {
                padding-left: 12px;
                border-radius: 6px 0 0 6px;
                width: 22px;
            }

            .items-table thead th:last-child {
                padding-right: 12px;
                border-radius: 0 6px 6px 0;
                text-align: right;
            }

            .items-table thead th.r {
                text-align: right;
            }

            .items-table tbody tr {
                border-bottom: 1px solid #f1f5f9;
            }

            .items-table tbody tr:last-child {
                border-bottom: none;
            }

            .items-table tbody td {
                padding: 8px;
                vertical-align: middle;
                color: #1e1e2e;
            }

            .items-table tbody td:first-child {
                padding-left: 12px;
                font-family: 'IBM Plex Mono', monospace;
                font-size: 7.5pt;
                color: #94a3b8;
            }

            .items-table tbody td:last-child {
                padding-right: 12px;
                text-align: right;
                font-family: 'IBM Plex Mono', monospace;
                font-weight: 700;
                font-size: 9pt;
            }

            .items-table tbody td.r {
                text-align: right;
                font-family: 'IBM Plex Mono', monospace;
            }

            .product-main {
                font-weight: 700;
                font-size: 9pt;
                color: #0f172a;
            }

            .product-zh {
                font-size: 8pt;
                color: #94a3b8;
                margin-top: 1px;
            }

            .ref-tag {
                font-family: 'IBM Plex Mono', monospace;
                font-size: 7pt;
                font-weight: 600;
                color: #3b82f6;
                background: #eff6ff;
                padding: 2px 6px;
                border-radius: 3px;
                display: inline-block;
                margin-top: 2px;
            }

            /* ─── CHARGES TABLE ─── */
            .charges-table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 7mm;
                font-size: 8.5pt;
            }

            .charges-table thead tr {
                background: #f1f5f9;
            }

            .charges-table thead th {
                padding: 6px 8px;
                text-align: left;
                color: #64748b;
                font-weight: 600;
            }

            .charges-table thead th:first-child {
                padding-left: 12px;
                width: 22px;
                border-radius: 6px 0 0 6px;
            }

            .charges-table thead th:last-child {
                text-align: right;
                padding-right: 12px;
                border-radius: 0 6px 6px 0;
            }

            .charges-table tbody td {
                padding: 7px 8px;
                border-bottom: 1px solid #f1f5f9;
                color: #1e1e2e;
            }

            .charges-table tbody td:first-child {
                padding-left: 12px;
                font-family: 'IBM Plex Mono', monospace;
                font-size: 7.5pt;
                color: #94a3b8;
            }

            .charges-table tbody td:last-child {
                text-align: right;
                padding-right: 12px;
                font-family: 'IBM Plex Mono', monospace;
                font-weight: 600;
                color: #e85d04;
            }

            /* ─── SUMMARY BOX ─── */
            .summary-block {
                display: flex;
                justify-content: flex-end;
                margin-bottom: 10mm;
            }

            .summary-box {
                width: 230px;
                border: 1.5px solid #e2e8f0;
                border-radius: 10px;
                overflow: hidden;
            }

            .sum-row {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 7px 14px;
                border-bottom: 1px solid #f1f5f9;
            }

            .sum-row:last-child {
                border-bottom: none;
            }

            .sum-lbl {
                display: flex;
                flex-direction: column;
                gap: 1px;
            }

            .sum-lbl .en {
                font-size: 7pt;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.08em;
                color: #64748b;
            }

            .sum-lbl .zh {
                font-size: 6.5pt;
                color: #cbd5e1;
            }

            .sum-val {
                font-family: 'IBM Plex Mono', monospace;
                font-size: 9pt;
                font-weight: 600;
                color: #0f172a;
            }

            .sum-val.red {
                color: #dc2626;
            }

            .sum-val.orange {
                color: #e85d04;
            }

            .sum-row.grand {
                background: #0f172a;
            }

            .sum-row.grand .sum-lbl .en {
                color: #94a3b8;
                font-size: 7.5pt;
            }

            .sum-row.grand .sum-lbl .zh {
                color: #475569;
            }

            .sum-row.grand .sum-val {
                color: #60a5fa;
                font-size: 11pt;
                font-weight: 700;
            }

            /* ─── FOOTER ─── */
            .erp-footer {
                border-top: 1.5px solid #e2e8f0;
                padding-top: 8px;
                display: flex;
                justify-content: space-between;
                align-items: flex-end;
            }

            .footer-info {
                font-size: 7.5pt;
                color: #94a3b8;
                line-height: 1.8;
            }

            .footer-info .company-bold {
                font-size: 8.5pt;
                font-weight: 700;
                color: #475569;
                display: block;
                margin-bottom: 2px;
            }

            .footer-code {
                font-family: 'IBM Plex Mono', monospace;
                font-size: 6.5pt;
                color: #cbd5e1;
                margin-top: 3px;
                display: block;
            }

            .sign-block {
                text-align: center;
            }

            .sign-line {
                border-top: 1.5px solid #1e1e2e;
                width: 120px;
                margin-top: 26px;
            }

            .sign-label {
                margin-top: 4px;
                display: flex;
                flex-direction: column;
                gap: 1px;
                align-items: center;
            }

            .sign-label .en {
                font-size: 7pt;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.1em;
                color: #64748b;
            }

            .sign-label .zh {
                font-size: 6.5pt;
                color: #94a3b8;
            }

            /* ══════════════════════════════════════════
            PRINT
            ══════════════════════════════════════════ */
            @media print {
                body {
                    background: #fff;
                    padding: 0;
                }

                /* .toolbar {
                    display: none;
                } */

                .doc-wrap {
                    justify-content: flex-start;
                }

                .erp {
                    box-shadow: none;
                    width: 100%;
                    min-height: auto;
                }
            }
        </style>
    </head>
    <body>
        
        <div class="doc-wrap">
            <div class="erp">
                <div class="top-stripe"></div>
                <div class="watermark"><?php echo e(strtoupper($Header->Status)); ?></div>
                <div class="page">
                    
                    <div class="erp-header">
                        <div>
                            <div class="company-name">CINYIE</div>
                            <div class="company-sub">Jewellry Equipment Indonesia PT · 印尼精逸珠宝设备公司</div>
                        </div>
                        <div class="doc-block">
                            <div class="doc-eyebrow">Purchase Invoice <span class="zh">采购发票</span>
                            </div>
                            <div class="doc-title">INVOICE</div>
                            <div class="doc-code"><?php echo e($Header->code_inv); ?></div>
                            <div> <?php $statusMap = [ 'draft' => ['class'=>'draft', 'zh'=>'草稿'], 'posted' => ['class'=>'posted', 'zh'=>'已过账'], 'paid' => ['class'=>'paid', 'zh'=>'已付款'], 'void' => ['class'=>'void', 'zh'=>'已作废'], ]; $s = $statusMap[strtolower($Header->Status)] ?? ['class'=>'draft','zh'=>'']; ?> <span class="status-badge <?php echo e($s['class']); ?>">
                                    <span class="status-dot"></span>
                                    <?php echo e(ucfirst($Header->Status)); ?> · <?php echo e($s['zh']); ?>

                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="meta-grid">
                        <div class="meta-cell">
                            <div class="lbl">
                                <span class="en">Invoice ID</span>
                                <span class="zh">发票编号</span>
                            </div>
                            <div class="val mono">#<?php echo e($Header->ID); ?></div>
                        </div>
                        <div class="meta-cell">
                            <div class="lbl">
                                <span class="en">Invoice Date</span>
                                <span class="zh">发票日期</span>
                            </div>
                            <div class="val"><?php echo e(\Carbon\Carbon::parse($Header->TransDate)->format('d M Y')); ?></div>
                        </div>
                        <div class="meta-cell">
                            <div class="lbl">
                                <span class="en">Due Date</span>
                                <span class="zh">到期日</span>
                            </div>
                            <div class="val"><?php echo e(\Carbon\Carbon::parse($Header->DueDate)->format('d M Y')); ?></div>
                        </div>
                        <div class="meta-cell">
                            <div class="lbl">
                                <span class="en">Invoice Code</span>
                                <span class="zh">发票代码</span>
                            </div>
                            <div class="val mono blue"><?php echo e($Header->code_inv); ?></div>
                        </div>
                        <div class="meta-cell">
                            <div class="lbl">
                                <span class="en">Currency</span>
                                <span class="zh">货币</span>
                            </div>
                            <div class="val mono blue"><?php echo e($Header->Currency); ?></div>
                        </div>
                        <div class="meta-cell">
                            <div class="lbl">
                                <span class="en">Exchange Rate</span>
                                <span class="zh">汇率</span>
                            </div>
                            <div class="val mono"><?php echo e(number_format($Header->ExchangeRate, 2)); ?></div>
                        </div>
                        <div class="meta-cell">
                            <div class="lbl">
                                <span class="en">Payment Terms</span>
                                <span class="zh">付款方式</span>
                            </div>
                            <div class="val"><?php echo e($Header->PaymentTerm ?? '—'); ?></div>
                        </div>
                        <div class="meta-cell">
                            <div class="lbl">
                                <span class="en">Entry By</span>
                                <span class="zh">录入人员</span>
                            </div>
                            <div class="val"><?php echo e($Header->UserName); ?></div>
                        </div>
                    </div>
                    
                    <div class="supplier-strip">
                        <div class="supplier-icon">🏭</div>
                        <div>
                            <div class="lbl">
                                <span class="en">Supplier</span>
                                <span class="zh">供应商</span>
                            </div>
                            <div class="supplier-name"><?php echo e($Header->Supplier); ?></div>
                        </div>
                    </div>
                     <?php if($Header->Remarks): ?> <div style="background:#fffbeb;border:1.5px solid #fde68a;border-radius:8px;padding:8px 14px;margin-bottom:7mm;font-size:8.5pt;color:#78350f;">
                        <span style="font-weight:700;font-size:7pt;text-transform:uppercase;letter-spacing:0.1em;color:#92400e;"> Remarks · 备注 </span>
                        <br>
                        <?php echo e($Header->Remarks); ?>

                    </div> <?php endif; ?> 
                    <div class="section-head">
                        <div class="sec-label">
                            <span class="en">Items</span>
                            <span class="zh">商品明细</span>
                        </div>
                        <div class="sec-line"></div>
                        <div class="sec-count"><?php echo e(count($items)); ?> row · <?php echo e(count($items)); ?> 行</div>
                    </div>
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>
                                    <div class="th-lbl">
                                        <span class="en">No</span>
                                        <span class="zh">序号</span>
                                    </div>
                                </th>
                                <th>
                                    <div class="th-lbl">
                                        <span class="en">Ref PO</span>
                                        <span class="zh">采购单号</span>
                                    </div>
                                </th>
                                <th style="min-width:110px;">
                                    <div class="th-lbl">
                                        <span class="en">Product</span>
                                        <span class="zh">产品</span>
                                    </div>
                                </th>
                                <th>
                                    <div class="th-lbl">
                                        <span class="en">Chinese</span>
                                        <span class="zh">中文名称</span>
                                    </div>
                                </th>
                                <th class="r">
                                    <div class="th-lbl" style="align-items:flex-end;">
                                        <span class="en">Qty</span>
                                        <span class="zh">数量</span>
                                    </div>
                                </th>
                                <th>
                                    <div class="th-lbl">
                                        <span class="en">UOM</span>
                                        <span class="zh">单位</span>
                                    </div>
                                </th>
                                <th>
                                    <div class="th-lbl">
                                        <span class="en">Curr</span>
                                        <span class="zh">货币</span>
                                    </div>
                                </th>
                                <th class="r">
                                    <div class="th-lbl" style="align-items:flex-end;">
                                        <span class="en">Price</span>
                                        <span class="zh">单价</span>
                                    </div>
                                </th>
                                <th class="r">
                                    <div class="th-lbl" style="align-items:flex-end;">
                                        <span class="en">Disc</span>
                                        <span class="zh">折扣</span>
                                    </div>
                                </th>
                                <th>
                                    <div class="th-lbl" style="align-items:flex-end;">
                                        <span class="en">Total</span>
                                        <span class="zh">金额</span>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody> <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <tr>
                                <td><?php echo e(str_pad($item->Ordinal, 2, '0', STR_PAD_LEFT)); ?></td>
                                <td> <?php if(isset($item->RefPO) && $item->RefPO): ?> <span class="ref-tag"><?php echo e($item->RefPO); ?></span> <?php else: ?> <span style="color:#cbd5e1;">—</span> <?php endif; ?> </td>
                                <td>
                                    <div class="product-main"><?php echo e($item->Product); ?></div>
                                </td>
                                <td>
                                    <div class="product-zh"><?php echo e($item->ProductChinese); ?></div>
                                </td>
                                <td class="r"><?php echo e($item->Qty); ?></td>
                                <td style="font-size:8pt;"><?php echo e($item->UnitSW); ?></td>
                                <td style="font-size:8pt;"><?php echo e($item->CurrencySW); ?></td>
                                <td class="r"><?php echo e(number_format($item->Price, 2)); ?></td>
                                <td class="r" style="<?php echo e($item->Discount > 0 ? 'color:#dc2626;' : 'color:#94a3b8;'); ?>">
                                    <?php echo e(number_format($item->Discount, 2)); ?>

                                </td>
                                <td><?php echo e(number_format($item->Total, 2)); ?></td>
                            </tr> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> </tbody>
                    </table>
                     <?php if(count($charges) > 0): ?> <div class="section-head">
                        <div class="sec-label">
                            <span class="en">Additional Charges</span>
                            <span class="zh">附加费用</span>
                        </div>
                        <div class="sec-line"></div>
                        <div class="sec-count"><?php echo e(count($charges)); ?> row · <?php echo e(count($charges)); ?> 行</div>
                    </div>
                    <table class="charges-table">
                        <thead>
                            <tr>
                                <th>
                                    <div class="th-lbl">
                                        <span class="en">No</span>
                                        <span class="zh">序号</span>
                                    </div>
                                </th>
                                <th style="min-width:200px;">
                                    <div class="th-lbl">
                                        <span class="en">Description</span>
                                        <span class="zh">描述</span>
                                    </div>
                                </th>
                                <th style="text-align:right;">
                                    <div class="th-lbl" style="align-items:flex-end;">
                                        <span class="en">Amount</span>
                                        <span class="zh">金额</span>
                                    </div>
                                </th>
                                <th>
                                    <div class="th-lbl">
                                        <span class="en">Note</span>
                                        <span class="zh">备注</span>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody> <?php $__currentLoopData = $charges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $charge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <tr>
                                <td><?php echo e(str_pad($charge->Ordinal, 2, '0', STR_PAD_LEFT)); ?></td>
                                <td><?php echo e($charge->Description); ?></td>
                                <td><?php echo e(number_format($charge->Amount, 2)); ?></td>
                                <td style="font-size:8pt;color:#94a3b8;"><?php echo e($charge->Note ?? '—'); ?></td>
                            </tr> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> </tbody>
                    </table> <?php endif; ?> 
                    <div class="summary-block">
                        <div class="summary-box">
                            <div class="sum-row">
                                <div class="sum-lbl">
                                    <span class="en">Subtotal</span>
                                    <span class="zh">小计</span>
                                </div>
                                <div class="sum-val"><?php echo e($Header->Currency); ?> <?php echo e(number_format($Header->SubTotal, 2)); ?></div>
                            </div>
                            <div class="sum-row">
                                <div class="sum-lbl">
                                    <span class="en">Discount</span>
                                    <span class="zh">折扣</span>
                                </div>
                                <div class="sum-val red">− <?php echo e(number_format($Header->DiscountAmount, 2)); ?></div>
                            </div>
                            <div class="sum-row">
                                <div class="sum-lbl">
                                    <span class="en">Charges</span>
                                    <span class="zh">附加费</span>
                                </div>
                                <div class="sum-val orange">+ <?php echo e(number_format($Header->ChargesTotal, 2)); ?></div>
                            </div>
                            <div class="sum-row grand">
                                <div class="sum-lbl">
                                    <span class="en">Grand Total</span>
                                    <span class="zh">总计</span>
                                </div>
                                <div class="sum-val"><?php echo e($Header->Currency); ?> <?php echo e(number_format($Header->GrandTotal, 2)); ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="erp-footer">
                        <div class="footer-info">
                            <span class="company-bold">Cinyie Jewellry Equipment Indonesia PT · 印尼精逸珠宝设备公司</span> Surabaya, East Java, Indonesia <br> Printed · 打印时间: <?php echo e(now()->format('d/m/Y H:i')); ?> &nbsp;·&nbsp; Status · 状态: <strong><?php echo e(ucfirst($Header->Status)); ?></strong>
                            <br>
                            <span class="footer-code"><?php echo e($Header->code_inv); ?> · ID#<?php echo e($Header->ID); ?> · Entry: <?php echo e($Header->UserName); ?></span>
                        </div>
                        <div class="sign-block">
                            <div class="sign-line"></div>
                            <div class="sign-label">
                                <span class="en">Authorized Signature</span>
                                <span class="zh">授权签字</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
    <script>
        window.onload = function() {
            window.print();
            window.onafterprint = function() {
                window.close();
            };
        };
    </script>
</html><?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseInvoice/print.blade.php ENDPATH**/ ?>