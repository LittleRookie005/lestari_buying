<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request for Quotation - {{ $Header->RefNo ?? '' }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        @page {
            size: A4 landscape;
            margin: 10mm 12mm;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            font-size: 9pt;
            color: #1a1a2e;
            background: #fff;
            line-height: 1.4;
        }

        /* ══ HEADER ══ */
        .doc-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #7367f0;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }
        .company-name {
            font-size: 13pt;
            font-weight: 700;
            color: #7367f0;
            letter-spacing: 0.3px;
        }
        .company-sub {
            font-size: 7.5pt;
            color: #888;
            margin-top: 3px;
        }
        .doc-title {
            font-size: 15pt;
            font-weight: 700;
            color: #5e50ee;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-align: right;
        }
        .doc-title-sub {
            font-size: 8pt;
            color: #a8aaae;
            margin-top: 3px;
            text-align: right;
        }

        /* ══ INFO GRID ══ */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 6px;
            background: #f5f4ff;
            border: 1px solid #d0cbfb;
            border-radius: 4px;
            padding: 8px 10px;
            margin-bottom: 10px;
        }
        .info-item.full { grid-column: span 4; }
        .info-label {
            font-size: 6.5pt;
            font-weight: 700;
            color: #a8a0f8;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 2px;
        }
        .info-value {
            font-size: 9pt;
            font-weight: 600;
            color: #1a1a2e;
        }
        .info-value.muted { font-weight: 400; font-size: 8.5pt; color: #555; }

        /* ── Status badge ── */
        .badge-status {
            display: inline-block;
            padding: 1px 8px;
            border-radius: 20px;
            font-size: 7.5pt;
            font-weight: 700;
        }
        .bs-sent    { background: #e6f4ea; color: #1e6b3c; border: 1px solid #a8d5b5; }
        .bs-draft   { background: #fff0e0; color: #8a4f00; border: 1px solid #ffcc80; }
        .bs-default { background: #ebe9fd; color: #5e50ee; border: 1px solid #d0cbfb; }

        /* ══ NOTE BOX ══ */
        .note-box {
            background: #fffbea;
            border: 1px solid #ffe082;
            border-left: 3px solid #ff9f43;
            border-radius: 4px;
            padding: 6px 10px;
            margin-bottom: 10px;
            font-size: 8pt;
            color: #633806;
        }
        .note-box strong {
            display: block;
            margin-bottom: 2px;
            font-size: 7pt;
            text-transform: uppercase;
            letter-spacing: .6px;
        }

        /* ══ TABLE ══ */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 8pt;
            margin-bottom: 12px;
        }
        .items-table thead tr {
            background: #7367f0;
            color: #fff;
        }
        .items-table thead th {
            padding: 6px 5px;
            text-align: center;
            font-weight: 600;
            font-size: 7.5pt;
            border: 1px solid #5e50ee;
            white-space: nowrap;
            vertical-align: middle;
        }
        .items-table thead th .th-sub {
            display: block;
            font-size: 6pt;
            font-weight: 400;
            color: rgba(255,255,255,.6);
            margin-top: 1px;
        }
        .items-table thead th.th-l { text-align: left; }

        /* Body rows */
        .items-table tbody tr { border-bottom: 1px solid #eef0f9; }
        .items-table tbody tr:nth-child(even) { background: #fafafe; }
        .items-table tbody td {
            padding: 5px 5px;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #e4e2fb;
            color: #37474f;
        }
        .items-table tbody td.td-left { text-align: left; }
        .items-table tbody td.td-no {
            font-weight: 700;
            color: #7367f0;
            font-size: 9pt;
        }

        /* ── Item number badge ── */
        .item-no-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px; height: 20px;
            background: #7367f0;
            color: #fff;
            border-radius: 50%;
            font-size: 8pt;
            font-weight: 700;
        }

        /* ── Photo ── */
        .photo-cell { width: 64px; min-width: 64px; }
        .photo-cell img {
            width: 54px; height: 54px;
            object-fit: cover;
            border-radius: 3px;
            border: 1px solid #dee2e6;
            display: block;
            margin: 0 auto;
        }
        .no-photo-box {
            width: 54px; height: 54px;
            background: #f5f5f5;
            border-radius: 3px;
            border: 1px dashed #ccc;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            font-size: 6pt;
            color: #bbb;
            text-align: center;
            line-height: 1.3;
        }
        .multi-photo {
            display: flex;
            flex-wrap: wrap;
            gap: 2px;
            justify-content: center;
        }
        .multi-photo img {
            width: 38px; height: 38px;
            object-fit: cover;
            border-radius: 3px;
            border: 1px solid #dee2e6;
        }

        /* ── Currency badge ── */
        .badge-cur {
            display: inline-block;
            border-radius: 3px;
            padding: 1px 6px;
            font-size: 7.5pt;
            font-weight: 700;
        }
        .badge-cur.rmb { background: #fff0f0; color: #c62828; border: 1px solid #ffcdd2; }
        .badge-cur.usd { background: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7; }
        .badge-cur.sgd { background: #e3f2fd; color: #1565c0; border: 1px solid #90caf9; }
        .badge-cur.def { background: #ebe9fd; color: #5e50ee; border: 1px solid #d0cbfb; }

        /* ── Price ── */
        .price-val { font-weight: 700; color: #5e50ee; font-size: 9pt; }

        /* ── Fill line (kosong untuk diisi supplier) ── */
        .fill-line {
            display: block;
            width: 90%;
            border-bottom: 1px dashed #b0b8e0;
            height: 14px;
            margin: 4px auto 0;
        }

        /* ══ FOOTER ══ */
        .doc-footer {
            border-top: 1px solid #d0cbfb;
            padding-top: 8px;
            margin-top: 6px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        .signature-wrap { display: flex; gap: 40px; }
        .signature-block { text-align: center; width: 130px; }
        .signature-line {
            border-bottom: 1px solid #777;
            margin-bottom: 4px;
            height: 38px;
        }
        .signature-label { font-size: 7pt; color: #777; }
        .print-info { font-size: 7pt; color: #aaa; text-align: right; line-height: 1.7; }

        /* ══ PRINT ══ */
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            /* .no-print { display: none !important; } */
        }

        /* ══ SCREEN ONLY ══ */
        @media screen {
            body { background: #f0f0f0; padding: 20px; }
            .paper {
                background: #fff;
                max-width: 297mm;
                margin: 0 auto;
                padding: 12mm 14mm;
                box-shadow: 0 4px 24px rgba(0,0,0,0.12);
                border-radius: 6px;
            }
        }
    </style>
</head>
<body>

{{-- ── SCREEN BUTTONS ── --}}
{{-- <div class="no-print">
    <button class="btn-close-print" onclick="window.close()">✕ Tutup</button>
    <button class="btn-print" onclick="window.print()">🖨 Print</button>
</div> --}}

<div class="paper">

    {{-- ══ DOCUMENT HEADER ══ --}}
    <div class="doc-header">
        <div>
            <div class="company-name">PT. Lestari Mulia Sentosa</div>
            <div class="company-sub">Purchasing Department &nbsp;·&nbsp; Buying Division</div>
        </div>
        <div>
            <div class="doc-title">Request for Quotation</div>
            <div class="doc-title-sub">
                询价单 &nbsp;·&nbsp; {{ $Header->CODE ?? $Header->RefNo ?? '' }}
            </div>
        </div>
    </div>

    {{-- ══ INFO GRID ══ --}}
    @php
        $status  = $Header->STATUS ?? '-';
        $bsCls   = match(strtolower($status)) {
            'sent'  => 'bs-sent',
            'draft' => 'bs-draft',
            default => 'bs-default',
        };
    @endphp
    <div class="info-grid">
        <div class="info-item">
            <div class="info-label">Ref. No (PI) · 参考号</div>
            <div class="info-value" style="color:#7367f0;">
                {{ $Header->CODE ?? '-' }}
            </div>
        </div>
        <div class="info-item">
            <div class="info-label">Trans Date · 日期</div>
            <div class="info-value">
                {{ isset($Header->TransDate)
                    ? \Carbon\Carbon::parse($Header->TransDate)->format('d M Y')
                    : '-' }}
            </div>
        </div>
        <div class="info-item">
            <div class="info-label">RFQ ID · 单据号</div>
            <div class="info-value">{{ $Header->idRFQ ?? '-' }}</div>
        </div>
        <div class="info-item">
            <div class="info-label">Status · 状态</div>
            <div class="info-value">
                <span class="badge-status {{ $bsCls }}">{{ $status }}</span>
            </div>
        </div>

        @if(!empty($Header->Remarks))
        <div class="info-item full">
            <div class="info-label">Remarks · 备注</div>
            <div class="info-value muted">{{ $Header->Remarks }}</div>
        </div>
        @endif
    </div>

    {{-- ══ NOTE BOX ══ --}}
    {{-- <div class="note-box">
        <strong>📋 Petunjuk Pengisian &nbsp;·&nbsp; 填写说明</strong>
        Mohon isi kolom <strong>Price</strong>, <strong>Lead Time</strong>,
        <strong>Payment Terms</strong>, dan <strong>Validity Date</strong>
        untuk setiap item di bawah ini, kemudian kirimkan kembali kepada tim Purchasing kami.
        &nbsp;·&nbsp;
        请填写以下每项产品的单价、交货期、付款方式及报价有效期后回传采购团队，谢谢。
    </div> --}}

    {{-- ══ ITEMS TABLE ══ --}}
    <table class="items-table">
        <thead>
            <tr>
                <th style="width:3%">
                    No.
                </th>
                <th class="photo-cell">
                    Photo PI
                    <span class="th-sub">请购图片</span>
                </th>
                <th class="photo-cell">
                    Photo Sup.
                    <span class="th-sub">供应商图片</span>
                </th>
                <th class="th-l" style="min-width:80px;">
                    Product
                    <span class="th-sub">产品名称</span>
                </th>
                <th class="th-l" style="min-width:70px;">
                    Chinese
                    <span class="th-sub">中文名称</span>
                </th>
                <th style="width:5%">
                    Qty
                    <span class="th-sub">数量</span>
                </th>
                <th style="width:5%">
                    UOM
                    <span class="th-sub">单位</span>
                </th>
                <th style="width:6%">
                    Cur.
                    <span class="th-sub">货币</span>
                </th>
                <th style="width:9%">
                    Price
                    <span class="th-sub">单价</span>
                </th>
                {{-- <th style="width:8%">
                    Lead Time
                    <span class="th-sub">交货期(天)</span>
                </th>
                <th style="width:10%">
                    Payment Terms
                    <span class="th-sub">付款方式</span>
                </th>
                <th style="width:9%">
                    Validity
                    <span class="th-sub">报价有效期</span>
                </th> --}}
                <th class="th-l" style="min-width:60px;">
                    Supplier
                    <span class="th-sub">供应商</span>
                </th>
                <th class="th-l" style="min-width:60px;">
                    Note
                    <span class="th-sub">说明</span>
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
            @php
                $chinesePhotos = json_decode($item->PhotoChinese ?? '[]', true);
                if (!is_array($chinesePhotos)) {
                    $chinesePhotos = $item->PhotoChinese ? [$item->PhotoChinese] : [];
                }

                $kursLower = strtolower($item->Currency ?? '');
                $kursCls   = match($kursLower) {
                    'usd'        => 'usd',
                    'rmb', 'cny' => 'rmb',
                    'sgd'        => 'sgd',
                    default      => 'def',
                };
            @endphp
            <tr>
                {{-- No --}}
                <td>
                    <span class="item-no-badge">{{ $item->Ordinal }}</span>
                </td>

                {{-- Photo PI --}}
                <td class="photo-cell">
                    @if(!empty($item->PhotoPI))
                        <img src="{{ asset('upload/PurchaseInquiry/Photo/' . $item->PhotoPI) }}"
                             onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                    @else
                        <div class="no-photo-box">No<br>Photo</div>
                    @endif
                </td>

                {{-- Photo Supplier --}}
                <td class="photo-cell">
                    @if(count($chinesePhotos) > 0)
                        <div class="multi-photo">
                            @foreach($chinesePhotos as $photo)
                                <img src="{{ asset('upload/SupplierOffer/Photo/' . $photo) }}"
                                     onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                            @endforeach
                        </div>
                    @else
                        <div class="no-photo-box">No<br>Photo</div>
                    @endif
                </td>

                {{-- Product --}}
                <td class="td-left">{{ $item->Product ?? '-' }}</td>

                {{-- Chinese Name --}}
                <td class="td-left">{{ $item->ProductChinese ?? '-' }}</td>

                {{-- Qty --}}
                <td>{{ number_format($item->Qty, 2) }}</td>

                {{-- UOM --}}
                <td>{{ $item->Unit ?? '-' }}</td>

                {{-- Currency --}}
                <td>
                    <span class="badge-cur {{ $kursCls }}">
                        {{ $item->Currency ?? '-' }}
                    </span>
                </td>

                {{-- Price (dari rfqitem, bisa diedit supplier) --}}
                <td>
                    @if(!empty($item->Price))
                        <span class="price-val">
                            {{ number_format($item->Price, 2) }}
                        </span>
                    @else
                        <span class="fill-line"></span>
                    @endif
                </td>

                {{-- Lead Time — kosong untuk diisi supplier --}}
                {{-- <td><span class="fill-line"></span></td> --}}

                {{-- Payment Terms — kosong untuk diisi supplier --}}
                {{-- <td><span class="fill-line"></span></td> --}}

                {{-- Validity Date — kosong untuk diisi supplier --}}
                {{-- <td><span class="fill-line"></span></td> --}}

                {{-- Supplier --}}
                <td class="td-left" style="font-size:7.5pt;color:#555;">
                    {{ $item->Supplier ?? '-' }}
                </td>

                {{-- Note --}}
                <td class="td-left" style="font-size:7.5pt;color:#888;">
                    {{ $item->Note ?? '-' }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ══ FOOTER ══ --}}
    <div class="doc-footer">
        <div class="signature-wrap">
            <div class="signature-block">
                <div class="signature-line"></div>
                <div class="signature-label">Prepared By · 制单人</div>
            </div>
            <div class="signature-block">
                <div class="signature-line"></div>
                <div class="signature-label">Approved By · 批准人</div>
            </div>
            {{-- <div class="signature-block">
                <div class="signature-line"></div>
                <div class="signature-label">Supplier Signature · 供应商签名</div>
            </div> --}}
        </div>
        <div class="print-info">
            <div>Printed: {{ now()->format('d M Y, H:i') }} WIB</div>
            <div>PT. Lestari Mulia Sentosa</div>
            <div style="color:#d0cbfb;font-size:6.5pt;margin-top:2px;">
                {{ $Header->CODE ?? '' }} &nbsp;·&nbsp; RFQ-{{ $Header->idRFQ ?? '' }}
            </div>
        </div>
    </div>

</div>
<script>
    window.onload = function () {
        window.print();
    };
</script>
</body>
</html>