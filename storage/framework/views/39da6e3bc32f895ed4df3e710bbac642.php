<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Surat Jalan · <?php echo e($Header->code_sj); ?></title>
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
            TOOLBAR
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
            }

            .btn-back {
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
                border: none;
                border-radius: 20px;
                font-family: 'DM Sans', sans-serif;
                font-size: 12px;
                font-weight: 600;
                cursor: pointer;
                background: #059669;
                color: #fff; */
            }

            /* ══════════════════════════════════════════
            ERP DOCUMENT — A4
            Surat Jalan accent: EMERALD green theme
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

            /* green side bar for Surat Jalan */
            .erp::after {
                content: '';
                position: absolute;
                top: 0;
                right: 0;
                width: 5px;
                height: 100%;
                background: linear-gradient(180deg, #10b981 0%, #059669 50%, #064e3b 100%);
            }

            .top-stripe {
                height: 5px;
                background: #064e3b;
            }

            .watermark {
                position: absolute;
                top: 46%;
                left: 50%;
                transform: translate(-50%, -50%) rotate(-32deg);
                font-family: 'Playfair Display', serif;
                font-size: 72pt;
                font-weight: 900;
                color: rgba(167, 243, 208, 0.12);
                letter-spacing: 0.06em;
                pointer-events: none;
                user-select: none;
                white-space: nowrap;
            }

            .page {
                padding: 13mm 15mm 11mm 15mm;
            }

            /* ─── BILINGUAL LABEL ─── */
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
                color: #064e3b;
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
                font-size: 26pt;
                font-weight: 900;
                color: #064e3b;
                line-height: 1;
                margin-top: 1px;
            }

            .doc-code {
                font-family: 'IBM Plex Mono', monospace;
                font-size: 10pt;
                color: #059669;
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
                background: #f0fdf4;
                border-color: #86efac;
                color: #14532d;
            }

            .status-badge.sent {
                background: #eff6ff;
                border-color: #3b82f6;
                color: #1e3a8a;
            }

            .status-badge.received {
                background: #f0fdf4;
                border-color: #22c55e;
                color: #14532d;
            }

            .status-badge.partial {
                background: #fffbeb;
                border-color: #f59e0b;
                color: #92400e;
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
                border: 1.5px solid #d1fae5;
                border-radius: 8px;
                overflow: hidden;
                margin-bottom: 7mm;
            }

            .meta-cell {
                padding: 8px 12px;
                border-right: 1.5px solid #d1fae5;
            }

            .meta-cell:last-child {
                border-right: none;
            }

            .meta-cell:nth-child(n+5) {
                border-top: 1.5px solid #d1fae5;
            }

            .meta-cell .val {
                margin-top: 4px;
                font-size: 9.5pt;
                font-weight: 600;
                color: #064e3b;
            }

            .meta-cell .val.mono {
                font-family: 'IBM Plex Mono', monospace;
                font-size: 9pt;
            }

            .meta-cell .val.green {
                color: #059669;
            }

            .meta-cell .val.muted {
                color: #94a3b8;
                font-style: italic;
                font-size: 8.5pt;
                font-weight: 400;
            }

            /* ─── ADDRESS BLOCK — 2 columns: shipper / consignee ─── */
            .address-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 8px;
                margin-bottom: 7mm;
            }

            .address-card {
                border: 1.5px solid #d1fae5;
                border-radius: 8px;
                padding: 10px 14px;
            }

            .address-card.highlight {
                background: #f0fdf4;
            }

            .address-icon {
                width: 30px;
                height: 30px;
                border-radius: 6px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 14pt;
                margin-bottom: 6px;
            }

            .address-icon.from {
                background: #064e3b;
            }

            .address-icon.to {
                background: #059669;
            }

            .address-name {
                font-size: 9.5pt;
                font-weight: 700;
                color: #064e3b;
                margin-top: 3px;
                line-height: 1.3;
            }

            .address-detail {
                font-size: 8pt;
                color: #64748b;
                margin-top: 3px;
                line-height: 1.5;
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
                background: #d1fae5;
            }

            .sec-count {
                font-family: 'IBM Plex Mono', monospace;
                font-size: 7pt;
                color: #059669;
                background: #f0fdf4;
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
                color: #6ee7b7;
                line-height: 1;
            }

            .th-lbl .zh {
                font-size: 6pt;
                color: #4b9e7a;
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
                background: #064e3b;
            }

            .items-table thead th {
                padding: 7px 8px;
                text-align: left;
                vertical-align: bottom;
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
                border-bottom: 1px solid #f0fdf4;
            }

            .items-table tbody tr:last-child {
                border-bottom: none;
            }

            .items-table tbody tr:nth-child(even) {
                background: #f9fffe;
            }

            .items-table tbody td {
                padding: 8px;
                vertical-align: middle;
                color: #1e2e28;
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

            .items-table tbody td.center {
                text-align: center;
            }

            .product-main {
                font-weight: 700;
                font-size: 9pt;
                color: #064e3b;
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
                color: #059669;
                background: #dcfce7;
                padding: 2px 6px;
                border-radius: 3px;
                display: inline-block;
                margin-top: 2px;
            }

            /* ─── RECEIVED QTY BADGE ─── */
            .qty-badge {
                display: inline-flex;
                align-items: center;
                gap: 3px;
                font-family: 'IBM Plex Mono', monospace;
                font-size: 8pt;
                font-weight: 700;
                padding: 2px 7px;
                border-radius: 10px;
            }

            .qty-badge.full {
                background: #dcfce7;
                color: #14532d;
            }

            .qty-badge.partial {
                background: #fef9c3;
                color: #713f12;
            }

            .qty-badge.pending {
                background: #f1f5f9;
                color: #475569;
            }

            /* ─── SUMMARY STRIP ─── */
            .summary-strip {
                display: flex;
                gap: 8px;
                margin-bottom: 10mm;
            }

            .sum-card {
                flex: 1;
                border: 1.5px solid #d1fae5;
                border-radius: 8px;
                padding: 10px 14px;
                text-align: center;
            }

            .sum-card .sum-lbl {
                display: flex;
                flex-direction: column;
                gap: 1px;
                align-items: center;
            }

            .sum-card .sum-lbl .en {
                font-size: 6.5pt;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.1em;
                color: #94a3b8;
            }

            .sum-card .sum-lbl .zh {
                font-size: 6.5pt;
                color: #cbd5e1;
            }

            .sum-card .sum-val {
                font-family: 'IBM Plex Mono', monospace;
                font-size: 16pt;
                font-weight: 700;
                color: #064e3b;
                margin-top: 4px;
            }

            .sum-card.highlight-card {
                background: #064e3b;
                border-color: #064e3b;
            }

            .sum-card.highlight-card .sum-lbl .en {
                color: #6ee7b7;
            }

            .sum-card.highlight-card .sum-lbl .zh {
                color: #4b9e7a;
            }

            .sum-card.highlight-card .sum-val {
                color: #a7f3d0;
                font-size: 18pt;
            }

            /* ─── SIGNATURE ROW ─── */
            .sign-row {
                display: grid;
                grid-template-columns: 1fr 1fr 1fr;
                gap: 12px;
                margin-bottom: 8mm;
            }

            .sign-block {
                text-align: center;
            }

            .sign-space {
                height: 32px;
            }

            .sign-line {
                border-top: 1.5px solid #064e3b;
                margin-top: 0;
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

            .sign-date {
                font-size: 7pt;
                color: #94a3b8;
                margin-top: 2px;
                font-style: italic;
            }

            /* ─── FOOTER ─── */
            .erp-footer {
                border-top: 1.5px solid #d1fae5;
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

            /* ─── NOTES BOX ─── */
            .notes-box {
                background: #f0fdf4;
                border: 1.5px solid #86efac;
                border-radius: 8px;
                padding: 8px 14px;
                margin-bottom: 6mm;
                font-size: 8.5pt;
                color: #166534;
            }

            .notes-box .notes-title {
                font-size: 7pt;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.1em;
                color: #059669;
                margin-bottom: 3px;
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
                            <div class="doc-eyebrow">Delivery Order <span class="zh">送货单 / 发货通知</span>
                            </div>
                            <div class="doc-title">SURAT JALAN</div>
                            <div class="doc-code"><?php echo e($Header->code_sj); ?></div>
                            <div> <?php $statusMap = [ 'draft' => ['class'=>'draft', 'zh'=>'草稿'], 'sent' => ['class'=>'sent', 'zh'=>'已发出'], 'received' => ['class'=>'received', 'zh'=>'已收货'], 'partial' => ['class'=>'partial', 'zh'=>'部分收货'], 'void' => ['class'=>'void', 'zh'=>'已作废'], ]; $s = $statusMap[strtolower($Header->Status)] ?? ['class'=>'draft','zh'=>'']; ?> <span class="status-badge <?php echo e($s['class']); ?>">
                                    <span class="status-dot"></span>
                                    <?php echo e(ucfirst($Header->Status)); ?> · <?php echo e($s['zh']); ?>

                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="meta-grid">
                        <div class="meta-cell">
                            <div class="lbl">
                                <span class="en">SJ ID</span>
                                <span class="zh">送货单编号</span>
                            </div>
                            <div class="val mono">#<?php echo e($Header->ID); ?></div>
                        </div>
                        <div class="meta-cell">
                            <div class="lbl">
                                <span class="en">SJ Date</span>
                                <span class="zh">发货日期</span>
                            </div>
                            <div class="val"><?php echo e(\Carbon\Carbon::parse($Header->TransDate)->format('d M Y')); ?></div>
                        </div>
                        <div class="meta-cell">
                            <div class="lbl">
                                <span class="en">SJ Code</span>
                                <span class="zh">送货单号</span>
                            </div>
                            <div class="val mono green"><?php echo e($Header->code_sj); ?></div>
                        </div>
                        <div class="meta-cell">
                            <div class="lbl">
                                <span class="en">Ref Invoice</span>
                                <span class="zh">关联发票</span>
                            </div>
                            <div class="val mono <?php echo e(isset($Header->ref_invoice) && $Header->ref_invoice ? 'green' : 'muted'); ?>">
                                <?php echo e($Header->ref_invoice ?? '—'); ?>

                            </div>
                        </div>
                        <div class="meta-cell">
                            <div class="lbl">
                                <span class="en">Transporter</span>
                                <span class="zh">运输公司</span>
                            </div>
                            <div class="val"><?php echo e($Header->Transporter ?? '—'); ?></div>
                        </div>
                        <div class="meta-cell">
                            <div class="lbl">
                                <span class="en">Driver</span>
                                <span class="zh">司机</span>
                            </div>
                            <div class="val"><?php echo e($Header->Driver ?? '—'); ?></div>
                        </div>
                        <div class="meta-cell">
                            <div class="lbl">
                                <span class="en">Vehicle No.</span>
                                <span class="zh">车牌号</span>
                            </div>
                            <div class="val mono"><?php echo e($Header->VehicleNo ?? '—'); ?></div>
                        </div>
                        <div class="meta-cell">
                            <div class="lbl">
                                <span class="en">Entry By</span>
                                <span class="zh">录入人员</span>
                            </div>
                            <div class="val"><?php echo e($Header->UserName); ?></div>
                        </div>
                    </div>
                    
                    <div class="address-row">
                        
                        <div class="address-card">
                            <div class="address-icon from">📦</div>
                            <div class="lbl">
                                <span class="en">From · Shipper</span>
                                <span class="zh">发货方 / 供应商</span>
                            </div>
                            <div class="address-name"><?php echo e($Header->Supplier); ?></div> <?php if(isset($Header->SupplierAddress) && $Header->SupplierAddress): ?> <div class="address-detail"><?php echo e($Header->SupplierAddress); ?></div> <?php endif; ?>
                        </div>
                        
                        <div class="address-card highlight">
                            <div class="address-icon to">🏪</div>
                            <div class="lbl">
                                <span class="en">To · Consignee</span>
                                <span class="zh">收货方 / 目的地</span>
                            </div>
                            <div class="address-name"><?php echo e($Header->Consignee ?? 'PT. Lestari Mulia Sentosa'); ?></div> <?php if(isset($Header->DeliveryAddress) && $Header->DeliveryAddress): ?> <div class="address-detail"><?php echo e($Header->DeliveryAddress); ?></div> <?php else: ?> <div class="address-detail">Sidoarjo, East Java, Indonesia</div> <?php endif; ?>
                        </div>
                    </div>
                     <?php if(isset($Header->Remarks) && $Header->Remarks): ?> <div class="notes-box">
                        <div class="notes-title">Notes · 备注</div>
                        <?php echo e($Header->Remarks); ?>

                    </div> <?php endif; ?> 
                    <div class="section-head">
                        <div class="sec-label">
                            <span class="en">Goods Detail</span>
                            <span class="zh">货物明细</span>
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
                                        <span class="zh">采购单</span>
                                    </div>
                                </th>
                                <th style="min-width:110px;">
                                    <div class="th-lbl">
                                        <span class="en">Product</span>
                                        <span class="zh">产品名称</span>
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
                                        <span class="en">Qty Order</span>
                                        <span class="zh">订购数量</span>
                                    </div>
                                </th>
                                <th class="r">
                                    <div class="th-lbl" style="align-items:flex-end;">
                                        <span class="en">Qty Send</span>
                                        <span class="zh">发货数量</span>
                                    </div>
                                </th>
                                <th class="r">
                                    <div class="th-lbl" style="align-items:flex-end;">
                                        <span class="en">Qty Recv</span>
                                        <span class="zh">收货数量</span>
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
                                        <span class="en">Status</span>
                                        <span class="zh">状态</span>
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
                        <tbody> <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php $qtyOrder = $item->QtyPO ?? $item->Qty; $qtySend = $item->QtySend ?? $item->Qty; $qtyRecv = $item->Qty ?? 0; if ($qtyRecv >= $qtySend) { $statusClass = 'full'; $statusEn = 'Complete'; $statusZh = '完整'; } elseif ($qtyRecv > 0) { $statusClass = 'partial'; $statusEn = 'Partial'; $statusZh = '部分'; } else { $statusClass = 'pending'; $statusEn = 'Pending'; $statusZh = '待收'; } ?> <tr>
                                <td><?php echo e(str_pad($item->Ordinal, 2, '0', STR_PAD_LEFT)); ?></td>
                                <td> <?php if(isset($item->RefPO) && $item->RefPO): ?> <span class="ref-tag"><?php echo e($item->RefPO); ?></span> <?php else: ?> <span style="color:#cbd5e1;">—</span> <?php endif; ?> </td>
                                <td>
                                    <div class="product-main"><?php echo e($item->Product); ?></div>
                                </td>
                                <td>
                                    <div class="product-zh"><?php echo e($item->ProductChinese); ?></div>
                                </td>
                                <td class="r"><?php echo e($qtyOrder); ?></td>
                                <td class="r" style="font-weight:700;"><?php echo e($qtySend); ?></td>
                                <td class="r">
                                    <span class="qty-badge <?php echo e($statusClass); ?>"><?php echo e($qtyRecv); ?></span>
                                </td>
                                <td style="font-size:8pt;"><?php echo e($item->UnitSW); ?></td>
                                <td>
                                    <span class="qty-badge <?php echo e($statusClass); ?>">
                                        <?php echo e($statusEn); ?>

                                        <br>
                                        <span style="font-size:6pt;"><?php echo e($statusZh); ?></span>
                                    </span>
                                </td>
                                <td style="font-size:8pt;color:#94a3b8;"><?php echo e($item->Note ?? '—'); ?></td>
                            </tr> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?> </tbody>
                    </table>
                    
                    <div class="summary-strip">
                        <div class="sum-card">
                            <div class="sum-lbl">
                                <span class="en">Total Items</span>
                                <span class="zh">总品种数</span>
                            </div>
                            <div class="sum-val"><?php echo e(count($items)); ?></div>
                        </div>
                        <div class="sum-card">
                            <div class="sum-lbl">
                                <span class="en">Total Qty Sent</span>
                                <span class="zh">总发货数</span>
                            </div>
                            <div class="sum-val">0</div>
                        </div>
                        <div class="sum-card">
                            <div class="sum-lbl">
                                <span class="en">Total Qty Received</span>
                                <span class="zh">总收货数</span>
                            </div>
                            <div class="sum-val">0</div>
                        </div>
                        <div class="sum-card highlight-card">
                            <div class="sum-lbl">
                                <span class="en">Overall Status</span>
                                <span class="zh">整体状态</span>
                            </div>
                            <div class="sum-val" style="font-size:13pt;"><?php echo e(ucfirst($Header->Status)); ?></div>
                        </div>
                    </div>
                    
                    <div class="sign-row">
                        <div class="sign-block">
                            <div class="sign-space"></div>
                            <div class="sign-line"></div>
                            <div class="sign-label">
                                <span class="en">Prepared By</span>
                                <span class="zh">制单人 · 经办</span>
                            </div>
                            <div class="sign-date"><?php echo e($Header->UserName); ?></div>
                        </div>
                        <div class="sign-block">
                            <div class="sign-space"></div>
                            <div class="sign-line"></div>
                            <div class="sign-label">
                                <span class="en">Delivered By</span>
                                <span class="zh">发货人 · 司机</span>
                            </div>
                            <div class="sign-date"><?php echo e($Header->Driver ?? '________________'); ?></div>
                        </div>
                        <div class="sign-block">
                            <div class="sign-space"></div>
                            <div class="sign-line"></div>
                            <div class="sign-label">
                                <span class="en">Received By</span>
                                <span class="zh">收货人 · 签收</span>
                            </div>
                            <div class="sign-date">Date · 日期: ________________</div>
                        </div>
                    </div>
                    
                    <div class="erp-footer">
                        <div class="footer-info">
                            <span class="company-bold">Cinyie Jewellry Equipment Indonesia PT · 印尼精逸珠宝设备公司</span> Surabaya, East Java, Indonesia <br> Printed · 打印时间: <?php echo e(now()->format('d/m/Y H:i')); ?> &nbsp;·&nbsp; Status · 状态: <strong><?php echo e(ucfirst($Header->Status)); ?></strong>
                            <br>
                            <span class="footer-code"><?php echo e($Header->code_sj); ?> · ID#<?php echo e($Header->ID); ?> · Entry: <?php echo e($Header->UserName); ?></span>
                        </div>
                        <div style="text-align:right;font-size:7pt;color:#94a3b8;line-height:1.8;">
                            
                            <span style="font-family:'IBM Plex Mono',monospace;font-size:6.5pt;color:#cbd5e1;"> Delivery Order · 送货单 </span>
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
</html><?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseInvoice/suratjalan.blade.php ENDPATH**/ ?>