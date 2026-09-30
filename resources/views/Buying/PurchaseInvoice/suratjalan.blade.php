<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Jalan {{ $Header->code_cn ?? '' }}</title>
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

        /* ── Accent bar — teal for delivery ── */
        .accent-bar {
            height: 4px;
            background: linear-gradient(90deg, #0d9488, #14b8a6, #2dd4bf);
            border-radius: 2px;
            margin-bottom: 20px;
        }

        /* ── Header ── */
        .dn-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 18px;
            gap: 16px;
        }
        .dn-brand { flex: 1; }
        .dn-brand h1 {
            font-size: 22px;
            font-weight: 800;
            color: #0d9488;
            letter-spacing: -0.5px;
            line-height: 1.1;
        }
        .dn-brand .sub {
            font-size: 10px;
            color: #64748b;
            margin-top: 2px;
            letter-spacing: 0.3px;
        }

        .dn-meta { text-align: right; }
        .dn-code {
            font-size: 16px;
            font-weight: 700;
            color: #1a1a2e;
            letter-spacing: -0.3px;
        }
        .dn-code span { color: #0d9488; }
        .dn-status {
            display: inline-block;
            margin-top: 4px;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-draft    { background: #fef3c7; color: #92400e; }
        .status-shipped  { background: #dbeafe; color: #1e40af; }
        .status-received { background: #d1fae5; color: #065f46; }

        /* ── Copy label (asli / salinan) ── */
        .copy-label {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 14px;
        }
        .copy-tag {
            padding: 3px 12px;
            border: 1.5px solid #e2e8f0;
            border-radius: 4px;
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #94a3b8;
        }
        .copy-tag.active {
            border-color: #0d9488;
            color: #0d9488;
            background: #f0fdfa;
        }

        /* ── Info grid ── */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 16px;
        }
        .info-block {
            padding: 9px 14px;
            border-bottom: 1px solid #e2e8f0;
        }
        .info-block:nth-child(odd) { border-right: 1px solid #e2e8f0; }
        .info-block:nth-last-child(-n+2) { border-bottom: none; }
        .info-block.full {
            grid-column: 1 / -1;
            border-right: none;
        }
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
        .info-val.highlight {
            font-size: 12px;
            color: #0d9488;
        }

        /* ── Shipping info ── */
        .ship-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 0;
            border: 1px solid #ccfbf1;
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 18px;
            background: #f0fdfa;
        }
        .ship-block {
            padding: 9px 14px;
            border-right: 1px solid #ccfbf1;
        }
        .ship-block:last-child { border-right: none; }
        .ship-label {
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0d9488;
            margin-bottom: 2px;
        }
        .ship-val {
            font-size: 10px;
            font-weight: 600;
            color: #1e293b;
        }

        /* ── Section title ── */
        .sec-title {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #0d9488;
            padding-bottom: 6px;
            border-bottom: 2px solid #0d9488;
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
            background: #f0fdfa;
            border-bottom: 2px solid #ccfbf1;
            text-align: left;
            white-space: nowrap;
        }
        .items-tbl thead th.r { text-align: right; }
        .items-tbl thead th.c { text-align: center; }
        .items-tbl tbody td {
            padding: 8px 8px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }
        .items-tbl tbody tr:last-child td { border-bottom: 1px solid #e2e8f0; }
        .items-tbl .r { text-align: right; }
        .items-tbl .c { text-align: center; }

        .prod-name { font-weight: 600; color: #1e293b; }
        .prod-cn { font-size: 9px; color: #64748b; margin-top: 1px; }

        .ordinal {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            background: #0d9488;
            color: #fff;
            border-radius: 50%;
            font-size: 9px;
            font-weight: 700;
        }
        .ref-tag {
            display: inline-block;
            font-size: 8px;
            font-weight: 700;
            color: #4338ca;
            background: #eef2ff;
            padding: 1px 5px;
            border-radius: 3px;
            white-space: nowrap;
        }

        /* ── Qty columns ── */
        .qty-col {
            font-size: 11px;
            font-weight: 700;
            text-align: center;
        }
        .qty-ordered { color: #64748b; }
        .qty-shipped { color: #0d9488; }
        .qty-received { color: #1e293b; }

        /* ── Checkbox for manual tick ── */
        .chk-box {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 1.5px solid #cbd5e1;
            border-radius: 3px;
            vertical-align: middle;
        }

        /* ── Condition check area ── */
        .condition-section { margin-top: 16px; }
        .condition-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            overflow: hidden;
        }
        .cond-block {
            padding: 8px 14px;
            border-bottom: 1px solid #e2e8f0;
        }
        .cond-block:nth-child(odd) { border-right: 1px solid #e2e8f0; }
        .cond-block:nth-last-child(-n+2) { border-bottom: none; }
        .cond-label {
            font-size: 9px;
            font-weight: 600;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .cond-opt {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 9px;
            color: #64748b;
            margin-left: 8px;
        }

        /* ── Notes area ── */
        .notes-area {
            margin-top: 14px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            overflow: hidden;
        }
        .notes-header {
            padding: 6px 14px;
            background: #f8fafc;
            font-size: 8.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #94a3b8;
            border-bottom: 1px solid #e2e8f0;
        }
        .notes-body {
            padding: 10px 14px;
            min-height: 40px;
            font-size: 10px;
            color: #475569;
        }

        /* ── Remarks ── */
        .remarks-box {
            margin-top: 14px;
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

        /* ── Summary strip ── */
        .summary-strip {
            margin-top: 14px;
            display: flex;
            gap: 0;
            border: 1px solid #ccfbf1;
            border-radius: 6px;
            overflow: hidden;
        }
        .sum-cell {
            flex: 1;
            padding: 10px 14px;
            text-align: center;
            border-right: 1px solid #ccfbf1;
        }
        .sum-cell:last-child { border-right: none; }
        .sum-cell .s-label {
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #94a3b8;
            margin-bottom: 2px;
        }
        .sum-cell .s-val {
            font-size: 15px;
            font-weight: 800;
            color: #1e293b;
        }
        .sum-cell.primary {
            background: #0d9488;
        }
        .sum-cell.primary .s-label { color: #99f6e4; }
        .sum-cell.primary .s-val { color: #fff; }

        /* ── Signatures ── */
        .sig-footer {
            margin-top: 28px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        .sig-block { text-align: center; width: 140px; }
        .sig-line {
            border-bottom: 1px solid #cbd5e1;
            height: 44px;
            margin-bottom: 4px;
        }
        .sig-label {
            font-size: 8.5px;
            color: #94a3b8;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .sig-name {
            font-size: 9px;
            color: #1e293b;
            font-weight: 600;
            margin-top: 2px;
        }
        .sig-date {
            font-size: 8px;
            color: #cbd5e1;
            margin-top: 1px;
        }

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
            background: #f0fdfa;
            border-bottom: 1px solid #ccfbf1;
        }
        .print-controls button {
            padding: 8px 24px;
            background: #0d9488;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            margin: 0 4px;
        }
        .print-controls button:hover { background: #0f766e; }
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

{{-- <div class="print-controls">
    <button class="btn-back" onclick="window.close()">← Back</button>
    <button onclick="window.print()">🖨 Print Delivery Note</button>
</div> --}}

<div class="page">
    <div class="accent-bar"></div>

    {{-- ── Copy labels ── --}}
    {{-- <div class="copy-label">
        <span class="copy-tag active">Original 正本</span>
        <span class="copy-tag">Supplier Copy 供应商副本</span>
        <span class="copy-tag">Warehouse Copy 仓库副本</span>
    </div> --}}

    {{-- ── Header ── --}}
    <div class="dn-header">
        <div class="dn-brand">
            <h1>DELIVERY NOTE</h1>
            <div class="sub">送货单 · Surat Jalan</div>
        </div>
        <div class="dn-meta">
            <div class="dn-code"><span>#</span> {{ $Header->code_cn }}</div>
            <div>
                @if(($Header->Status ?? '') === 'Received')
                    <span class="dn-status status-received">● Received 已收货</span>
                @elseif(($Header->Status ?? '') === 'Shipped')
                    <span class="dn-status status-shipped">● Shipped 已发货</span>
                @else
                    <span class="dn-status status-draft">● Draft 草稿</span>
                @endif
            </div>
        </div>
    </div>

    {{-- ── Document Info Grid ── --}}
    <div class="info-grid">
        <div class="info-block">
            <div class="info-label">Supplier 供应商</div>
            <div class="info-val highlight">{{ $Header->Supplier }}</div>
        </div>
        <div class="info-block">
            <div class="info-label">Delivery Date 发货日期</div>
            {{-- <div class="info-val">{{ \Carbon\Carbon::parse($Header->DeliveryDate)->format('d M Y') }}</div> --}}
            <div class="info-val">________________</div>
        </div>
        <div class="info-block">
            <div class="info-label">Invoice Ref 发票参考</div>
            <div class="info-val">{{ $Header->InvoiceRef ?? '-' }}</div>
        </div>
        <div class="info-block">
            <div class="info-label">Received Date 收货日期</div>
            {{-- <div class="info-val">{{ $Header->ReceivedDate ? \Carbon\Carbon::parse($Header->ReceivedDate)->format('d M Y') : '________________' }}</div> --}}
            <div class="info-val">________________</div>
        </div>
        @if($Header->ShippingAddress ?? false)
        <div class="info-block full">
            <div class="info-label">Shipping Address 收货地址</div>
            <div class="info-val">{{ $Header->ShippingAddress }}</div>
        </div>
        @endif
    </div>

    {{-- ── Shipping Details ── --}}
    <div class="ship-grid">
        <div class="ship-block">
            <div class="ship-label">Vehicle No. 车牌号</div>
            <div class="ship-val">{{ $Header->VehicleNo ?? '________________' }}</div>
        </div>
        <div class="ship-block">
            <div class="ship-label">Driver 司机</div>
            <div class="ship-val">{{ $Header->DriverName ?? '________________' }}</div>
        </div>
        <div class="ship-block">
            <div class="ship-label">Created By 创建者</div>
            <div class="ship-val">{{ $Header->UserName }}</div>
        </div>
    </div>

    {{-- ── Items Table ── --}}
    <div class="sec-title">Delivery Items 送货项目明细</div>
    <table class="items-tbl">
        <thead>
            <tr>
                <th style="width:28px" class="c">No</th>
                <th style="width:58px">Ref</th>
                <th>Product 产品</th>
                <th class="c" style="width:40px">UOM<br>单位</th>
                <th class="c" style="width:62px">Qty Ordered<br>订购数量</th>
                <th class="c" style="width:62px">Qty Shipped<br>发货数量</th>
                <th class="c" style="width:62px">Qty Received<br>收货数量</th>
                <th class="c" style="width:30px">✓</th>
                <th style="min-width:80px">Note 备注</th>
            </tr>
        </thead>
        <tbody>
            @php $totalOrdered = 0; $totalShipped = 0; $totalReceived = 0; @endphp
            @foreach($items as $item)
            @php
                $totalOrdered  += $item->QtyOrdered ?? $item->QtyPO ?? 0;
                $totalShipped  += $item->QtyShipped ?? $item->Qty ?? 0;
                $totalReceived += $item->QtyReceived ?? 0;
            @endphp
            <tr>
                <td class="c"><span class="ordinal">{{ $item->Ordinal }}</span></td>
                <td>
                    @if($item->LinkID ?? false)
                        <span class="ref-tag">INV #{{ $item->LinkID }}-{{ $item->LinkOrd }}</span>
                    @else
                        <span style="color:#cbd5e1;">—</span>
                    @endif
                </td>
                <td>
                    <div class="prod-name">{{ $item->Product }}</div>
                    @if($item->ProductChinese ?? false)
                        <div class="prod-cn">{{ $item->ProductChinese }}</div>
                    @endif
                </td>
                <td class="c" style="font-size:9px;">{{ $item->UnitSW ?? '' }}</td>
                <td class="c qty-col qty-ordered">{{ \App\Helpers\NumberParser::fmt($item->QtyOrdered ?? $item->QtyPO ?? 0) }}</td>
                <td class="c qty-col qty-shipped">{{ \App\Helpers\NumberParser::fmt($item->QtyShipped ?? $item->Qty ?? 0) }}</td>
                <td class="c qty-col qty-received">
                    @if(($item->QtyReceived ?? 0) > 0)
                        {{ \App\Helpers\NumberParser::fmt($item->QtyReceived) }}
                    @else
                        <span style="color:#cbd5e1;">______</span>
                    @endif
                </td>
                <td class="c"><span class="chk-box"></span></td>
                <td style="font-size:9px;color:#64748b;">{{ $item->Note ?? '' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ── Summary strip ── --}}
    <div class="summary-strip">
        <div class="sum-cell">
            <div class="s-label">Total Items 总项目</div>
            <div class="s-val">{{ count($items) }}</div>
        </div>
        <div class="sum-cell">
            <div class="s-label">Qty Ordered 订购总量</div>
            <div class="s-val" style="color:#64748b;">{{ \App\Helpers\NumberParser::fmt($totalOrdered) }}</div>
        </div>
        <div class="sum-cell primary">
            <div class="s-label">Qty Shipped 发货总量</div>
            <div class="s-val">{{ \App\Helpers\NumberParser::fmt($totalShipped) }}</div>
        </div>
        <div class="sum-cell">
            <div class="s-label">Qty Received 收货总量</div>
            <div class="s-val">{{ $totalReceived > 0 ? \App\Helpers\NumberParser::fmt($totalReceived) : '—' }}</div>
        </div>
    </div>

    {{-- ── Goods Condition Check ── --}}
    <div class="condition-section">
        <div class="sec-title" style="margin-bottom:0;">Goods Condition 货物状况检查</div>
        <div class="condition-grid">
            <div class="cond-block">
                <div class="cond-label">
                    Packaging Condition 包装状况
                    <span class="cond-opt"><span class="chk-box"></span> Good 良好</span>
                    <span class="cond-opt"><span class="chk-box"></span> Damaged 损坏</span>
                </div>
            </div>
            <div class="cond-block">
                <div class="cond-label">
                    Quantity Match 数量一致
                    <span class="cond-opt"><span class="chk-box"></span> Yes 是</span>
                    <span class="cond-opt"><span class="chk-box"></span> No 否</span>
                </div>
            </div>
            <div class="cond-block">
                <div class="cond-label">
                    Product Quality 产品质量
                    <span class="cond-opt"><span class="chk-box"></span> Good 良好</span>
                    <span class="cond-opt"><span class="chk-box"></span> Defect 缺陷</span>
                </div>
            </div>
            <div class="cond-block">
                <div class="cond-label">
                    Documents Complete 文件齐全
                    <span class="cond-opt"><span class="chk-box"></span> Yes 是</span>
                    <span class="cond-opt"><span class="chk-box"></span> No 否</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Notes ── --}}
    <div class="notes-area">
        <div class="notes-header">Receiving Notes 收货备注</div>
        <div class="notes-body">
            @if($Header->ReceivingNotes ?? false)
                {{ $Header->ReceivingNotes }}
            @else
                &nbsp;
            @endif
        </div>
    </div>

    {{-- ── Remarks ── --}}
    @if($Header->Remarks ?? false)
    <div class="remarks-box">
        <div class="rlbl">Remarks 备注</div>
        <div class="rtxt">{{ $Header->Remarks }}</div>
    </div>
    @endif

    {{-- ── Signatures — 4 blocks for surat jalan ── --}}
    <div class="sig-footer">
        <div class="sig-block">
            <div class="sig-line"></div>
            <div class="sig-label">Prepared By<br>编制人</div>
            {{-- <div class="sig-name">{{ $Header->UserName }}</div> --}}
            <div class="sig-name">&nbsp;</div>
            <div class="sig-date">Date 日期: ____/____/____</div>
        </div>
        <div class="sig-block">
            <div class="sig-line"></div>
            <div class="sig-label">Approved By<br>审批人</div>
            <div class="sig-name">&nbsp;</div>
            <div class="sig-date">Date 日期: ____/____/____</div>
        </div>
        <div class="sig-block">
            <div class="sig-line"></div>
            <div class="sig-label">Delivered By<br>送货人</div>
            <div class="sig-name">&nbsp;</div>
            <div class="sig-date">Date 日期: ____/____/____</div>
        </div>
        <div class="sig-block">
            <div class="sig-line"></div>
            <div class="sig-label">Received By<br>接收人</div>
            <div class="sig-name">&nbsp;</div>
            <div class="sig-date">Date 日期: ____/____/____</div>
        </div>
    </div>

    <div class="footer-note">
        This document is generated by ERP System · {{ $Header->code_cn }} · Printed {{ now()->format('d M Y H:i') }}<br>
        此文件由ERP系统生成 · 请在收货后签字确认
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
</html>