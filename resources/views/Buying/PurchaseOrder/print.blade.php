<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PO - {{ $Header->code_po ?? '' }}</title>
    <style>
        * { box-sizing:border-box; margin:0; padding:0; }

        @page { size:A4 portrait; margin:8mm 10mm; }

        body {
            font-family:'Segoe UI',Tahoma,Arial,sans-serif;
            font-size:8pt; color:#222;
            background:#fff; line-height:1.4;
        }

        /* ══ KOP SURAT ══ */
        .kop-surat {
            display:flex; align-items:center; gap:12px;
            padding-bottom:8px; border-bottom:3px double #222;
            margin-bottom:10px;
        }
        .kop-logo { width:55px; height:55px; flex-shrink:0; }
        .kop-logo img { width:100%; height:100%; object-fit:contain; }
        .kop-logo-placeholder {
            width:55px; height:55px; border:1.5px solid #999; border-radius:4px;
            display:flex; align-items:center; justify-content:center;
            font-size:6.5pt; color:#999; text-align:center; flex-shrink:0;
        }
        .kop-text { flex:1; }
        .kop-company {
            font-size:14pt; font-weight:800; color:#111;
            letter-spacing:0.8px; text-transform:uppercase;
        }
        .kop-company-cn { font-size:9pt; color:#555; margin-top:1px; }
        .kop-address { font-size:6.5pt; color:#666; margin-top:3px; line-height:1.3; }

        /* ══ JUDUL SURAT ══ */
        .surat-title { text-align:center; margin-bottom:12px; }
        .surat-title h1 {
            font-size:11pt; font-weight:700; color:#111;
            text-transform:uppercase; letter-spacing:2px;
            text-decoration:underline; text-underline-offset:3px;
        }
        .surat-title .title-cn { font-size:8pt; color:#777; margin-top:2px; }

        /* ══ META SURAT — 2 kolom ══ */
        .meta-grid {
            display:grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            border:1px solid #ccc;
            border-radius:3px;
            margin-bottom:12px;
            font-size:7.5pt;
        }
        .meta-row {
            display:flex;
            border-bottom:1px solid #eee;
            min-height:22px;
        }
        .meta-row:last-child { border-bottom:none; }
        .meta-row.full { grid-column: span 2; }
        .meta-label {
            width:130px; flex-shrink:0;
            padding:4px 8px;
            font-weight:600; color:#333;
            background:#f9f9f9;
            border-right:1px solid #eee;
            font-size:7pt;
        }
        .meta-value {
            flex:1;
            padding:4px 8px;
            color:#222;
            font-size:7.5pt;
        }
        /* Garis pemisah kiri-kanan */
        .meta-grid > .meta-row:nth-child(odd):not(.full) {
            border-right:1px solid #ddd;
        }

        .badge-status {
            display:inline-block; padding:1px 8px; border-radius:3px;
            font-size:6.5pt; font-weight:700;
            background:#f5f5f5; color:#333; border:1px solid #ccc;
        }

        /* ══ TABLE ══ */
        .items-table { width:100%; border-collapse:collapse; font-size:6pt; margin-bottom:10px; }
        /* .items-table thead tr { background:#222; color:#fff; } */
        .items-table thead th {
            padding:3px 2px; text-align:center; font-weight:600;
            font-size:6pt; border:1px solid #ddd;
            white-space:nowrap; vertical-align:middle;
        }
        .items-table thead th .cn {
            display:block; font-size:5pt; font-weight:400;
            color:rgba(255,255,255,0.55); margin-top:1px;
        }
        .items-table tbody tr { border-bottom:1px solid #ddd; }
        .items-table tbody tr:nth-child(even) { background:#fafafa; }
        .items-table tbody td {
            padding:3px 2px; text-align:center; vertical-align:middle;
            border:1px solid #ddd; color:#333; font-size:6pt; word-break:break-word;
        }
        .items-table tbody td.tdl { text-align:left; }
        .items-table tbody td.no-col { font-weight:700; color:#111; font-size:7pt; }
        .items-table tfoot tr { background:#f5f5f5; }
        .items-table tfoot td {
            padding:4px 4px; font-size:7pt; font-weight:700;
            border:1px solid #ddd;
        }

        .photo-cell { width:42px; min-width:42px; }
        .photo-cell img {
            width:34px; height:34px; object-fit:cover;
            border-radius:2px; border:1px solid #ccc;
            display:block; margin:0 auto;
        }
        .no-photo-box {
            width:34px; height:34px; background:#f5f5f5;
            border-radius:2px; border:1px dashed #ccc;
            display:flex; align-items:center; justify-content:center;
            margin:0 auto; font-size:4.5pt; color:#bbb; text-align:center; line-height:1.2;
        }
        .multi-photo { display:flex; flex-wrap:wrap; gap:1px; justify-content:center; }
        .multi-photo img {
            width:26px; height:26px; object-fit:cover;
            border-radius:2px; border:1px solid #ccc;
        }

        .bc {
            display:inline-block; border-radius:2px; padding:0 3px;
            font-size:5.5pt; font-weight:700;
            background:#f0f0f0; color:#333; border:1px solid #ccc;
        }
        .price-val { font-weight:700; color:#111; }
        .total-val { font-weight:700; color:#111; }

        /* ══ TANDA TANGAN ══ */
        .signature-section {
            margin-top:18px; display:flex;
            justify-content:space-between; align-items:flex-start;
        }
        .signature-block { text-align:center; min-width:120px; }
        .signature-role { font-size:7.5pt; font-weight:600; color:#333; margin-bottom:1px; }
        .signature-role-cn { font-size:6pt; color:#999; }
        .signature-space { height:50px; }
        .signature-line { border-bottom:1px solid #333; margin-bottom:3px; }
        .signature-name { font-size:7pt; color:#555; font-style:italic; }

        .doc-footer {
            margin-top:12px; border-top:1px solid #ddd; padding-top:5px;
            display:flex; justify-content:space-between; align-items:center;
        }
        .footer-note { font-size:6pt; color:#999; font-style:italic; }
        .footer-print { font-size:6pt; color:#bbb; text-align:right; }

        @media print {
            body { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
            .page-break { page-break-before:always; }
        }
        @media screen {
            body { background:#f0f0f0; padding:20px; }
            .paper {
                background:#fff; max-width:210mm; margin:0 auto;
                padding:8mm 10mm; box-shadow:0 4px 24px rgba(0,0,0,0.12);
                border-radius:6px;
            }
        }
    </style>
</head>
<body>
<div class="paper">

    {{-- ══ KOP SURAT ══ --}}
    <div class="kop-surat">
        <div class="kop-logo"><img src="{!! asset('assets/images/' . session('Logo')) !!}" alt="Logo"></div>
        <div class="kop-text">
            <div class="kop-company">PT. Lestari Mulia Sentosa</div>
            <div class="kop-company-cn">乐达利有限公司</div>
        </div>
    </div>

    {{-- ══ JUDUL SURAT ══ --}}
    <div class="surat-title">
        <h1>Purchase Order</h1>
        <div class="title-cn">采购订单</div>
    </div>

    {{-- ══ META SURAT — 2 KOLOM GRID ══ --}}
    @php $st = $Header->StatusPO ?? 'Draft'; @endphp
    <div class="meta-grid">
        {{-- Baris 1 --}}
        <div class="meta-row">
            <div class="meta-label">No. PO · 订单号</div>
            <div class="meta-value"><strong>{{ $Header->code_po ?? '-' }}</strong></div>
        </div>
        <div class="meta-row">
            <div class="meta-label">Supplier · 供应商</div>
            <div class="meta-value">{{ $Header->Supplier ?? '-' }}</div>
        </div>

        {{-- Baris 2 --}}
        <div class="meta-row">
            <div class="meta-label">Tanggal PO · 日期</div>
            <div class="meta-value">{{ isset($Header->TransDate) ? \Carbon\Carbon::parse($Header->TransDate)->format('d M Y') : '-' }}</div>
        </div>
        <div class="meta-row">
            <div class="meta-label">Currency · 货币</div>
            <div class="meta-value">{{ $Header->Currency ?? '-' }}</div>
        </div>

        {{-- Baris 3 --}}
        <div class="meta-row">
            <div class="meta-label">Delivery Date · 交货</div>
            <div class="meta-value">{{ isset($Header->DeliveryDate) ? \Carbon\Carbon::parse($Header->DeliveryDate)->format('d M Y') : '-' }}</div>
        </div>
        <div class="meta-row">
            <div class="meta-label">Kurs · 汇率</div>
            <div class="meta-value">{{ $Header->ExchangeRate ?? '-' }}</div>
        </div>

        {{-- Baris 4 --}}
        <div class="meta-row">
            <div class="meta-label">Payment · 付款</div>
            <div class="meta-value">{{ $Header->PaymentTerm ?? '-' }}</div>
        </div>
        <div class="meta-row">
            <div class="meta-label">Entry By · 制单人</div>
            <div class="meta-value">{{ $Header->UserName ?? '-' }}</div>
        </div>

        {{-- Baris 5 — Remarks full width --}}
        @if(!empty($Header->Remarks))
        <div class="meta-row full">
            <div class="meta-label">Remarks · 备注</div>
            <div class="meta-value">{{ $Header->Remarks }}</div>
        </div>
        @endif
    </div>

    {{-- ══ ITEMS TABLE ══ --}}
    <table class="items-table">
        <thead>
            <tr>
                <th style="width:3%">No.</th>
                <th class="photo-cell">Photo PI<span class="cn">请购图片</span></th>
                <th class="photo-cell">Photo Sup.<span class="cn">供应商图片</span></th>
                <th>Product<span class="cn">英文名称</span></th>
                <th>Chinese<span class="cn">中文名称</span></th>
                <th style="width:6%">Qty<span class="cn">数量</span></th>
                <th style="width:4%">UOM<span class="cn">单位</span></th>
                <th style="width:6%">Cur.<span class="cn">货币</span></th>
                <th style="width:7%">Price<span class="cn">单价</span></th>
                <th style="width:8%">Total<span class="cn">小计</span></th>
                @if (in_array(session('LevelUser'), ['Superuser', 'Supplier']))
                    <th>Supplier<span class="cn">供应商</span></th>
                @endif
                {{-- <th style="width:7%">Delivery<span class="cn">交货期</span></th> --}}
                <th>Note<span class="cn">备注</span></th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = []; @endphp
            @foreach($items as $idx => $item)
            @php
                $curKey = strtoupper($item->CurrencySW ?? 'N/A');
                $total  = ($item->Qty ?? 0) * ($item->Price ?? 0);
                $grandTotal[$curKey] = ($grandTotal[$curKey] ?? 0) + $total;

                $chinesePhotos = json_decode($item->PhotoSupplier ?? '[]', true);
                if (!is_array($chinesePhotos)) {
                    $chinesePhotos = $item->PhotoSupplier ? [$item->PhotoSupplier] : [];
                }
            @endphp
            <tr>
                <td class="no-col">{{ $idx + 1 }}</td>

                <td class="photo-cell">
                    @if(!empty($item->PhotoPI))
                        <img src="{{ asset('upload/PurchaseInquiry/Photo/' . $item->PhotoPI) }}" onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                    @else
                        <div class="no-photo-box">No<br>Photo</div>
                    @endif
                </td>

                <td class="photo-cell">
                    @if(count($chinesePhotos) > 0)
                        <div class="multi-photo">
                            @foreach($chinesePhotos as $photo)
                                <img src="{{ asset('upload/SupplierOffer/Photo/' . $photo) }}" onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                            @endforeach
                        </div>
                    @else
                        <div class="no-photo-box">No<br>Photo</div>
                    @endif
                </td>

                <td class="tdl">{{ $item->Product ?? '-' }}</td>
                <td class="tdl">{{ $item->ProductChinese ?? '-' }}</td>
                <td>{{ $item->Qty ?? '-' }}</td>
                <td>{{ $item->UnitSW ?? '-' }}</td>
                <td><span class="bc">{{ strtoupper($item->CurrencySW ?? '-') }}</span></td>
                <td><span class="price-val">{{ number_format($item->Price ?? 0, 2) }}</span></td>
                <td><span class="total-val">{{ number_format($total, 2) }}</span></td>
                @if (in_array(session('LevelUser'), ['Superuser', 'Supplier']))
                    <td class="tdl" style="font-size:5.5pt;">{{ $item->Supplier ?? '-' }}</td>
                @endif
                {{-- <td style="font-size:5.5pt;white-space:nowrap;">
                    {{ !empty($item->DeliveryDate) ? \Carbon\Carbon::parse($item->DeliveryDate)->format('d M Y') : '-' }}
                </td> --}}
                <td class="tdl" style="font-size:5.5pt;color:#666;">{{ $item->Note ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="9" style="text-align:right;color:#333;font-size:7pt;">Grand Total · 合计</td>
                <td colspan="4" style="color:#111;font-size:7pt;">
                    @foreach($grandTotal as $cur => $amt)
                        <div>{{ $cur }} {{ number_format($amt, 2) }}</div>
                    @endforeach
                </td>
            </tr>
        </tfoot>
    </table>

    {{-- ══ TANDA TANGAN ══ --}}
    <div class="signature-section">
        <div class="signature-block">
            <div class="signature-role">Approved By</div>
            <div class="signature-role-cn">批准人</div>
            <div class="signature-space"></div>
            <div class="signature-line"></div>
        </div>

        <div class="signature-block">
            <div class="signature-role">Prepared By</div>
            <div class="signature-role-cn">制单人</div>
            <div class="signature-space"></div>
            <div class="signature-line"></div>
        </div>
    </div>

    {{-- ══ FOOTER ══ --}}
    <div class="doc-footer">
        <div class="footer-note"></div>
        <div class="footer-print">
            Printed: {{ now()->format('d M Y, H:i') }} WIB · {{ $Header->code_po ?? '' }}
        </div>
    </div>

</div>
<script>
    window.onload = function () {
        window.print();
        window.onafterprint = function () { window.close(); };
    };
</script>
</body>
</html>