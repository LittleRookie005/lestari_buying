<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Jalan {{ $Header->code_cn ?? '' }}</title>
    <style>
        /* ══════════════════════════════════════════════════════════
           DOT MATRIX / CONTINUOUS FORM COMPATIBLE
           Kertas: 9.5" x 11" (241mm x 280mm) — rangkap 3
           Font: monospace agar alignment konsisten
           Tidak ada: gradient, border-radius, shadow, background-color
           Semua border pakai solid line (dot matrix friendly)
        ══════════════════════════════════════════════════════════ */

        @page {
            size: 241mm 280mm;     /* 9.5" x 11" continuous form */
            margin: 8mm 10mm 8mm 10mm;
        }

        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 11px;
            color: #000;
            line-height: 1.4;
            background: #fff;
        }

        .page {
            max-width: 241mm;
            margin: 0 auto;
            padding: 6mm 0;
        }

        /* ── Top line ── */
        .top-line {
            border-top: 2px solid #000;
            border-bottom: 1px solid #000;
            padding: 3px 0;
            margin-bottom: 8px;
            text-align: center;
            font-size: 8px;
            letter-spacing: 1px;
            color: #555;
        }

        /* ── Header ── */
        .sj-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }
        .sj-title {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 2px;
            line-height: 1.1;
        }
        .sj-title-cn {
            font-size: 12px;
            font-weight: 400;
            letter-spacing: 1px;
            color: #333;
        }
        .sj-meta { text-align: right; }
        .sj-code {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .sj-status {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-top: 2px;
        }

        /* ── Copy strip ── */
        .copy-strip {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-bottom: 8px;
        }
        .copy-tag {
            padding: 1px 8px;
            border: 1px solid #999;
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #999;
        }
        .copy-tag.active {
            border-color: #000;
            color: #000;
        }

        /* ── Info table (dot matrix friendly — real table) ── */
        .info-tbl {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 10px;
        }
        .info-tbl td {
            border: 1px solid #000;
            padding: 4px 8px;
            vertical-align: top;
        }
        .info-tbl .lbl {
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #555;
        }
        .info-tbl .val {
            font-size: 11px;
            font-weight: 700;
        }

        /* ── Section separator ── */
        .sec-sep {
            border-top: 2px solid #000;
            padding-top: 4px;
            margin-top: 6px;
            margin-bottom: 2px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* ── Items table ── */
        .items-tbl {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            margin-bottom: 4px;
        }
        .items-tbl th,
        .items-tbl td {
            border: 1px solid #000;
            padding: 3px 5px;
            vertical-align: top;
        }
        .items-tbl thead th {
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            text-align: center;
            background: none;
        }
        .items-tbl .c { text-align: center; }
        .items-tbl .r { text-align: right; }
        .items-tbl .l { text-align: left; }

        /* ── Qty highlight ── */
        .qty-box {
            font-size: 12px;
            font-weight: 700;
            text-align: center;
        }
        .qty-blank {
            text-align: center;
            color: #999;
        }

        /* ── Checkbox ── */
        .chk { font-size: 12px; text-align: center; }

        /* ── Summary row ── */
        .sum-tbl {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            margin-bottom: 8px;
        }
        .sum-tbl td {
            border: 1px solid #000;
            padding: 4px 8px;
            text-align: center;
        }
        .sum-tbl .s-lbl {
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .sum-tbl .s-val {
            font-size: 14px;
            font-weight: 700;
        }

        /* ── Condition check ── */
        .cond-tbl {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
            margin-bottom: 8px;
        }
        .cond-tbl td {
            border: 1px solid #000;
            padding: 3px 6px;
        }

        /* ── Notes ── */
        .notes-tbl {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        .notes-tbl td {
            border: 1px solid #000;
            padding: 4px 8px;
            font-size: 10px;
            vertical-align: top;
        }
        .notes-tbl .n-lbl {
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            color: #555;
            width: 120px;
        }
        .notes-tbl .n-val {
            min-height: 28px;
        }

        /* ── Signatures ── */
        .sig-tbl {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        .sig-tbl td {
            border: 1px solid #000;
            padding: 4px 8px;
            text-align: center;
            vertical-align: top;
            width: 25%;
        }
        .sig-tbl .sig-title {
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            border-bottom: 1px solid #000;
            padding-bottom: 3px;
            margin-bottom: 2px;
        }
        .sig-tbl .sig-space {
            height: 36px;
        }
        .sig-tbl .sig-name {
            font-size: 9px;
            font-weight: 700;
            border-top: 1px dotted #000;
            padding-top: 2px;
        }
        .sig-tbl .sig-date {
            font-size: 8px;
            color: #555;
            margin-top: 1px;
        }

        /* ── Footer ── */
        .footer-line {
            margin-top: 8px;
            border-top: 1px solid #000;
            padding-top: 3px;
            font-size: 7px;
            color: #999;
            text-align: center;
            letter-spacing: 0.5px;
        }

        /* ══ Print controls (hidden when printing) ══ */
        /* .print-controls {
            text-align: center;
            padding: 14px;
            background: #f0fdfa;
            border-bottom: 1px solid #ccc;
            font-family: -apple-system, sans-serif;
        }
        .print-controls button {
            padding: 8px 20px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            margin: 0 4px;
            border-radius: 6px;
            border: 1px solid #ccc;
            background: #fff;
            color: #333;
        }
        .print-controls button.primary {
            background: #0d9488;
            color: #fff;
            border-color: #0d9488;
        }
        .print-controls button:hover { opacity: 0.85; }
        .print-controls .hint {
            font-size: 11px;
            color: #999;
            margin-top: 6px;
        } */

        @media print {
            /* .print-controls { display: none !important; } */
            body { background: #fff; }
            .page { padding: 0; max-width: none; }
        }
    </style>
</head>
<body>

{{-- <div class="print-controls">
    <button onclick="window.close()">← Back</button>
    <button class="primary" onclick="window.print()">🖨 Print Surat Jalan</button>
    <div class="hint">
        Dot matrix: pilih printer → ukuran kertas 9.5" x 11" (Continuous) → margin 8mm<br>
        点阵打印机：选择打印机 → 纸张尺寸 9.5" x 11"（连续纸）→ 边距 8mm
    </div>
</div> --}}

<div class="page">

    {{-- ── Top line ── --}}
    <div class="top-line">DELIVERY NOTE / 送货单 / SURAT JALAN</div>

    {{-- ── Copy strip ── --}}
    {{-- <div class="copy-strip">
        <span class="copy-tag active">1 ORIGINAL 正本</span>
        <span class="copy-tag">2 SUPPLIER 供应商</span>
        <span class="copy-tag">3 WAREHOUSE 仓库</span>
    </div> --}}

    {{-- ── Header ── --}}
    <div class="sj-header">
        <div>
            <div class="sj-title">SURAT JALAN</div>
            <div class="sj-title-cn">送货单 · Delivery Note</div>
        </div>
        <div class="sj-meta">
            <div class="sj-code">No: {{ $Header->code_cn }}</div>
            <div class="sj-status">
                @if(($Header->Status ?? '') === 'Sent')
                    [SENT 已发送]
                @else
                    [DRAFT 草稿]
                @endif
            </div>
        </div>
    </div>

    {{-- ── Doc Info ── --}}
    <table class="info-tbl">
        <tr>
            <td width="50%">
                <div class="lbl">Supplier 供应商</div>
                <div class="val">{{ $Header->Supplier }}</div>
            </td>
            <td width="25%">
                <div class="lbl">Tanggal 日期</div>
                <div class="val">{{ \Carbon\Carbon::parse($Header->TransDate)->format('d/m/Y') }}</div>
            </td>
            <td width="25%">
                <div class="lbl">Invoice Ref 发票参考</div>
                <div class="val">{{ $Header->code_cn }}</div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="lbl">Currency 货币 / Rate 汇率</div>
                <div class="val">{{ $Header->Currency }} @ {{ \App\Helpers\NumberParser::fmt($Header->ExchangeRate) }}</div>
            </td>
            <td>
                <div class="lbl">Due Date 到期日</div>
                <div class="val">{{ \Carbon\Carbon::parse($Header->DueDate)->format('d/m/Y') }}</div>
            </td>
            <td>
                <div class="lbl">Dibuat Oleh 创建者</div>
                <div class="val">{{ $Header->UserName }}</div>
            </td>
        </tr>
        <tr>
            {{-- <td>
                <div class="lbl">Vehicle No. 车牌号</div>
                <div class="val">{{ $Header->VehicleNo ?? '..........................' }}</div>
            </td>
            <td>
                <div class="lbl">Driver 司机</div>
                <div class="val">{{ $Header->DriverName ?? '..........................' }}</div>
            </td> --}}
            <td colspan="3">
                <div class="lbl">Tgl Terima 收货日期</div>
                <div class="val">....../....../......</div>
            </td>
        </tr>
    </table>

    {{-- ── Items ── --}}
    <div class="sec-sep">DAFTAR BARANG 货物清单 · ITEM LIST</div>
    <table class="items-tbl">
        <thead>
            <tr>
                <th style="width:24px">NO</th>
                <th class="l" style="min-width:140px">PRODUCT 产品</th>
                <th style="width:40px">UOM<br>单位</th>
                <th style="width:56px">QTY<br>ORDER<br>订购</th>
                <th style="width:56px">QTY<br>KIRIM<br>发货</th>
                <th style="width:56px">QTY<br>TERIMA<br>收货</th>
                <th style="width:26px">OK</th>
                <th class="l" style="min-width:80px">KET / NOTE 备注</th>
            </tr>
        </thead>
        <tbody>
            @php $sumOrdered = 0; $sumShipped = 0; @endphp
            @foreach($items as $item)
            @php
                $qtyOrdered = $item->QtyPO ?? $item->Qty ?? 0;
                $qtyShipped = $item->Qty ?? 0;
                $sumOrdered += $qtyOrdered;
                $sumShipped += $qtyShipped;
            @endphp
            <tr>
                <td class="c">{{ $item->Ordinal }}</td>
                <td class="l">
                    {{ $item->Product }}
                    @if($item->ProductChinese)
                        <br><span style="font-size:9px;color:#555;">{{ $item->ProductChinese }}</span>
                    @endif
                </td>
                <td class="c">{{ $item->UnitSW }}</td>
                <td class="qty-box">{{ \App\Helpers\NumberParser::fmt($qtyOrdered) }}</td>
                <td class="qty-box" style="font-weight:900;">{{ \App\Helpers\NumberParser::fmt($qtyShipped) }}</td>
                <td class="qty-blank">........</td>
                <td class="chk">☐</td>
                <td class="l" style="font-size:9px;">{{ $item->Note ?? '' }}</td>
            </tr>
            @endforeach

            {{-- Empty rows for manual additions --}}
            @for($e = 0; $e < 3; $e++)
            <tr>
                <td class="c">&nbsp;</td>
                <td class="l">&nbsp;</td>
                <td class="c">&nbsp;</td>
                <td class="c">&nbsp;</td>
                <td class="c">&nbsp;</td>
                <td class="qty-blank">........</td>
                <td class="chk">☐</td>
                <td class="l">&nbsp;</td>
            </tr>
            @endfor
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" style="text-align:right;font-weight:700;font-size:9px;">
                    TOTAL ({{ count($items) }} item)
                </td>
                <td class="qty-box">{{ \App\Helpers\NumberParser::fmt($sumOrdered) }}</td>
                <td class="qty-box" style="font-weight:900;">{{ \App\Helpers\NumberParser::fmt($sumShipped) }}</td>
                <td class="qty-blank">........</td>
                <td colspan="2">&nbsp;</td>
            </tr>
        </tfoot>
    </table>

    {{-- ── Charges (jika ada) ── --}}
    @if(count($charges) > 0)
    <div class="sec-sep" style="margin-top:4px;">BIAYA TAMBAHAN 附加费用 · ADDITIONAL CHARGES</div>
    <table class="items-tbl" style="margin-bottom:4px;">
        <thead>
            <tr>
                <th style="width:24px">NO</th>
                <th class="l">DESKRIPSI 描述</th>
                <th class="r" style="width:90px">JUMLAH 金额</th>
                <th class="l" style="width:100px">KET 备注</th>
            </tr>
        </thead>
        <tbody>
            @foreach($charges as $ch)
            <tr>
                <td class="c">{{ $ch->Ordinal }}</td>
                <td class="l" style="font-weight:700;">{{ $ch->Description }}</td>
                <td class="r" style="font-weight:700;">{{ \App\Helpers\NumberParser::fmt($ch->Amount) }}</td>
                <td class="l" style="font-size:9px;">{{ $ch->Note ?? '' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    {{-- ── Summary ── --}}
    <table class="sum-tbl">
        <tr>
            <td width="25%">
                <div class="s-lbl">Total Item 总项目</div>
                <div class="s-val">{{ count($items) }}</div>
            </td>
            <td width="25%">
                <div class="s-lbl">Qty Order 订购</div>
                <div class="s-val">{{ \App\Helpers\NumberParser::fmt($sumOrdered) }}</div>
            </td>
            <td width="25%">
                <div class="s-lbl">Qty Kirim 发货</div>
                <div class="s-val" style="font-size:16px;">{{ \App\Helpers\NumberParser::fmt($sumShipped) }}</div>
            </td>
            <td width="25%">
                <div class="s-lbl">Grand Total 总计</div>
                <div class="s-val">{{ $Header->Currency }} {{ \App\Helpers\NumberParser::fmt($Header->GrandTotal) }}</div>
            </td>
        </tr>
    </table>

    {{-- ── Condition check ── --}}
    <div class="sec-sep" style="margin-top:2px;">PEMERIKSAAN BARANG 货物检查 · GOODS CHECK</div>
    <table class="cond-tbl">
        <tr>
            <td width="50%">Kondisi Kemasan 包装状况 &nbsp; ☐ Baik 良好 &nbsp; ☐ Rusak 损坏</td>
            <td width="50%">Jumlah Sesuai 数量一致 &nbsp; ☐ Ya 是 &nbsp; ☐ Tidak 否</td>
        </tr>
        <tr>
            <td>Kualitas Produk 产品质量 &nbsp; ☐ Baik 良好 &nbsp; ☐ Cacat 缺陷</td>
            <td>Dokumen Lengkap 文件齐全 &nbsp; ☐ Ya 是 &nbsp; ☐ Tidak 否</td>
        </tr>
    </table>

    {{-- ── Notes / Remarks ── --}}
    <table class="notes-tbl">
        <tr>
            <td class="n-lbl">Catatan 备注<br>Remarks</td>
            <td class="n-val">{{ $Header->Remarks ?? '' }}</td>
        </tr>
        <tr>
            <td class="n-lbl">Catatan Terima<br>收货备注</td>
            <td class="n-val">&nbsp;</td>
        </tr>
    </table>

    {{-- ── Signatures ── --}}
    <table class="sig-tbl">
        <tr>
            <td>
                <div class="sig-title">Dibuat Oleh<br>Prepared By 编制人</div>
                <div class="sig-space"></div>
                <div class="sig-name">{{ $Header->UserName }}</div>
                <div class="sig-date">Tgl/Date: ____/____/____</div>
            </td>
            <td>
                <div class="sig-title">Disetujui<br>Approved By 审批人</div>
                <div class="sig-space"></div>
                <div class="sig-name">(..........................)</div>
                <div class="sig-date">Tgl/Date: ____/____/____</div>
            </td>
            <td>
                <div class="sig-title">Pengirim<br>Delivered By 送货人</div>
                <div class="sig-space"></div>
                <div class="sig-name">(..........................)</div>
                <div class="sig-date">Tgl/Date: ____/____/____</div>
            </td>
            <td>
                <div class="sig-title">Penerima<br>Received By 接收人</div>
                <div class="sig-space"></div>
                <div class="sig-name">(..........................)</div>
                <div class="sig-date">Tgl/Date: ____/____/____</div>
            </td>
        </tr>
    </table>

    <div class="footer-line">
        ERP System · {{ $Header->code_cn }} · Printed {{ now()->format('d/m/Y H:i') }} ·
        Dokumen ini sah tanpa tanda tangan basah / 本文件无需签字即有效 ·
        Rangkap 1: Asli &middot; Rangkap 2: Supplier &middot; Rangkap 3: Gudang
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