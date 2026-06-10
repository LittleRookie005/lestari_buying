<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Purchase Information - {{ $Header->SW ?? '' }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        @page {
            size: A4 portrait;
            margin: 8mm 10mm;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            font-size: 8pt;
            color: #1a1a2e;
            background: #fff;
            line-height: 1.4;
        }

        /* ══════════════════════════════════════
           KOP SURAT / LETTERHEAD
           ══════════════════════════════════════ */
        .kop-surat {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 8px;
            border-bottom: 3px double #1a237e;
            margin-bottom: 10px;
        }
        .kop-logo {
            width: 55px;
            height: 55px;
            flex-shrink: 0;
        }
        .kop-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .kop-logo-placeholder {
            width: 55px;
            height: 55px;
            border: 2px solid #c5cae9;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 6.5pt;
            color: #9fa8da;
            text-align: center;
            flex-shrink: 0;
        }
        .kop-text { flex: 1; }
        .kop-company {
            font-size: 14pt;
            font-weight: 800;
            color: #1a237e;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }
        .kop-company-cn {
            font-size: 9pt;
            color: #5c6bc0;
            margin-top: 1px;
        }
        .kop-address {
            font-size: 6.5pt;
            color: #666;
            margin-top: 3px;
            line-height: 1.3;
        }

        /* ══════════════════════════════════════
           JUDUL SURAT
           ══════════════════════════════════════ */
        .surat-title {
            text-align: center;
            margin-bottom: 10px;
        }
        .surat-title h1 {
            font-size: 11pt;
            font-weight: 700;
            color: #1a237e;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-decoration: underline;
            text-underline-offset: 3px;
        }
        .surat-title .title-cn {
            font-size: 8pt;
            color: #7986cb;
            margin-top: 2px;
            font-weight: 400;
        }

        /* ══════════════════════════════════════
           META SURAT
           ══════════════════════════════════════ */
        .surat-meta {
            margin-bottom: 10px;
            font-size: 8pt;
        }
        .surat-meta table { border-collapse: collapse; }
        .surat-meta td {
            padding: 1.5px 0;
            vertical-align: top;
        }
        .surat-meta .meta-label {
            font-weight: 600;
            color: #37474f;
            width: 130px;
            font-size: 7.5pt;
        }
        .surat-meta .meta-sep {
            width: 12px;
            text-align: center;
            color: #999;
        }
        .surat-meta .meta-value { color: #1a1a2e; }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 1px 8px;
            border-radius: 3px;
            font-size: 7pt;
            font-weight: 700;
        }
        .status-sent    { background: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7; }
        .status-draft   { background: #fff8e1; color: #f57f17; border: 1px solid #ffe082; }
        .status-default { background: #e8eaf6; color: #283593; border: 1px solid #c5cae9; }

        /* ══════════════════════════════════════
           ITEMS TABLE (compact for portrait)
           ══════════════════════════════════════ */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 6.5pt;
            margin-bottom: 10px;
        }
        .items-table thead tr {
            background: #283593;
            color: #fff;
        }
        .items-table thead th {
            padding: 4px 3px;
            text-align: center;
            font-weight: 600;
            font-size: 6.5pt;
            border: 1px solid #1a237e;
            white-space: nowrap;
            vertical-align: middle;
        }
        .items-table thead th .th-cn {
            display: block;
            font-size: 5.5pt;
            font-weight: 400;
            color: rgba(255,255,255,0.6);
            margin-top: 1px;
        }
        .items-table tbody tr { border-bottom: 1px solid #e8eaf0; }
        .items-table tbody tr.group-start td { border-top: 2px solid #7986cb; }
        .items-table tbody tr:nth-child(even) { background: #f8f9ff; }
        .items-table tbody td {
            padding: 3px 3px;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #e0e3ef;
            color: #37474f;
            font-size: 6.5pt;
            word-break: break-word;
        }
        .items-table tbody td.td-left { text-align: left; }
        .items-table tbody td.td-no {
            font-weight: 700;
            color: #283593;
            font-size: 7.5pt;
        }

        /* Photo — diperkecil untuk portrait */
        .photo-cell { width: 48px; min-width: 48px; }
        .photo-cell img {
            width: 40px; height: 40px;
            object-fit: cover;
            border-radius: 2px;
            border: 1px solid #dee2e6;
            display: block;
            margin: 0 auto;
        }
        .no-photo-box {
            width: 40px; height: 40px;
            background: #f0f0f0;
            border-radius: 2px;
            border: 1px dashed #ccc;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            font-size: 5pt;
            color: #bbb;
            text-align: center;
            line-height: 1.2;
        }
        .chinese-photos {
            display: flex;
            flex-wrap: wrap;
            gap: 2px;
            justify-content: center;
        }
        .chinese-photos img {
            width: 30px; height: 30px;
            object-fit: cover;
            border-radius: 2px;
            border: 1px solid #dee2e6;
        }

        /* Badge Currency */
        .badge-currency {
            display: inline-block;
            background: #e8eaf6;
            color: #283593;
            border-radius: 2px;
            padding: 0px 4px;
            font-size: 6pt;
            font-weight: 700;
            border: 1px solid #c5cae9;
        }

        /* Price */
        .price-val { font-weight: 700; color: #1a237e; font-size: 6.5pt; }

        /* ══════════════════════════════════════
           TANDA TANGAN
           ══════════════════════════════════════ */
        .signature-section {
            margin-top: 18px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .signature-block {
            text-align: center;
            min-width: 140px;
        }
        .signature-role {
            font-size: 7.5pt;
            font-weight: 600;
            color: #37474f;
            margin-bottom: 1px;
        }
        .signature-role-cn {
            font-size: 6pt;
            color: #9e9e9e;
        }
        .signature-space { height: 50px; }
        .signature-line {
            border-bottom: 1px solid #333;
            margin-bottom: 3px;
        }
        .signature-name {
            font-size: 7pt;
            color: #555;
            font-style: italic;
        }

        /* ══════════════════════════════════════
           FOOTER
           ══════════════════════════════════════ */
        .doc-footer {
            margin-top: 12px;
            border-top: 1px solid #e0e3ef;
            padding-top: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .footer-note {
            font-size: 6pt;
            color: #999;
            font-style: italic;
        }
        .footer-print {
            font-size: 6pt;
            color: #bbb;
            text-align: right;
        }

        /* Print */
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .page-break { page-break-before: always; }
        }
    </style>
</head>
<body onload="window.print()">

<div class="paper">

    {{-- ══ KOP SURAT ══ --}}
    <div class="kop-surat">
        {{-- Ganti dengan logo asli jika ada --}}
        <div class="kop-logo"><img src="{!! asset('assets/images/' . session('Logo')) !!}" alt="Logo"></div>
        {{-- <div class="kop-logo-placeholder">LOGO</div> --}}

        <div class="kop-text">
            <div class="kop-company">PT. Lestari Mulia Sentosa</div>
            <div class="kop-company-cn">乐达利有限公司</div>
            {{-- <div class="kop-address">
                Jl. Contoh Alamat No. 123, Kawasan Industri, Kota, Provinsi, Indonesia<br>
                Telp: (021) 1234-5678 &nbsp;·&nbsp; Fax: (021) 1234-5679 &nbsp;·&nbsp; Email: purchasing@lestarimulia.co.id
            </div> --}}
        </div>
    </div>

    {{-- ══ JUDUL SURAT ══ --}}
    <div class="surat-title">
        <h1>Request Purchase Information</h1>
        <div class="title-cn">购买信息申请</div>
    </div>

    {{-- ══ META SURAT ══ --}}
    <div class="surat-meta">
        <table>
            <tr>
                <td class="meta-label">Doc No · 单据号</td>
                <td class="meta-sep">:</td>
                <td class="meta-value"><strong>{{ $Header->SW ?? '-' }}</strong></td>
            </tr>
            <tr>
                <td class="meta-label">TransDate · 日期</td>
                <td class="meta-sep">:</td>
                <td class="meta-value">
                    {{ isset($Header->TransDate) ? \Carbon\Carbon::parse($Header->TransDate)->format('d M Y') : '-' }}
                </td>
            </tr>
            <tr>
                <td class="meta-label">Ref. No (RPI) · 参考号</td>
                <td class="meta-sep">:</td>
                <td class="meta-value">{{ $Header->RefNo ?? $Header->Code ?? '-' }}</td>
            </tr>
            {{-- <tr>
                <td class="meta-label">Status · 状态</td>
                <td class="meta-sep">:</td>
                <td class="meta-value">
                    @php
                        $status    = $Header->Status ?? '-';
                        $statusCls = match(strtolower($status)) {
                            'sent'  => 'status-sent',
                            'draft' => 'status-draft',
                            default => 'status-default',
                        };
                    @endphp
                    <span class="status-badge {{ $statusCls }}">{{ $status }}</span>
                </td>
            </tr> --}}
            @if(!empty($Header->Remarks))
            <tr>
                <td class="meta-label">Remarks · 备注</td>
                <td class="meta-sep">:</td>
                <td class="meta-value">{{ $Header->Remarks }}</td>
            </tr>
            @endif
        </table>
    </div>

    {{-- ══ ITEMS TABLE ══ --}}
    <table class="items-table">
        <thead>
            <tr>
                <th style="width:3%">No.</th>
                <th class="photo-cell">Photo RPI<span class="th-cn">请购图片</span></th>
                <th class="photo-cell">Photo Supplier<span class="th-cn">供应商图片</span></th>
                <th>Product Name<span class="th-cn">英文名称</span></th>
                <th>Chinese Name<span class="th-cn">中文名称</span></th>
                <th style="width:4%">Qty<span class="th-cn">数量</span></th>
                <th style="width:4%">UOM<span class="th-cn">单位</span></th>
                <th style="width:5%">Curr<span class="th-cn">货币</span></th>
                <th style="width:8%">Price<span class="th-cn">单价</span></th>
                <th>Supplier<span class="th-cn">供应商</span></th>
                <th>Note<span class="th-cn">说明</span></th>
            </tr>
        </thead>
        <tbody>
            @php $no = 0; @endphp
            @foreach ($items as $item)
                @php
                    $details     = $item->Detail ?? [];
                    $detailCount = count($details) > 0 ? count($details) : 1;
                    $no++;
                @endphp

                @if(count($details) > 0)
                    @foreach ($details as $di => $detail)
                    <tr class="{{ $di === 0 ? 'group-start' : '' }}">

                        @if($di === 0)
                        <td class="td-no" rowspan="{{ $detailCount }}">{{ $no }}</td>
                        @endif

                        @if($di === 0)
                        <td class="photo-cell" rowspan="{{ $detailCount }}">
                            @if($item->Photo)
                                <img src="{{ asset('/upload/PurchaseInquiry/Photo/' . $item->Photo) }}"
                                     onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                            @else
                                <div class="no-photo-box">No<br>Photo</div>
                            @endif
                        </td>
                        @endif

                        <td class="photo-cell">
                            @php
                                $chinesePhotos = json_decode($detail->PhotoChinese ?? '[]', true);
                                if (!is_array($chinesePhotos)) {
                                    $chinesePhotos = $detail->PhotoChinese ? [$detail->PhotoChinese] : [];
                                }
                            @endphp
                            @if(count($chinesePhotos) > 0)
                                <div class="chinese-photos">
                                    @foreach($chinesePhotos as $photo)
                                        <img src="{{ asset('/upload/SupplierOffer/Photo/' . $photo) }}"
                                             onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                                    @endforeach
                                </div>
                            @else
                                <div class="no-photo-box">No<br>Photo</div>
                            @endif
                        </td>

                        @if($di === 0)
                        <td class="td-left" rowspan="{{ $detailCount }}">{{ $item->Product ?? '-' }}</td>
                        @endif

                        @if($di === 0)
                        <td class="td-left" rowspan="{{ $detailCount }}">{{ $item->ProdChinese ?? '-' }}</td>
                        @endif

                        @if($di === 0)
                        <td rowspan="{{ $detailCount }}">{{ $item->Qty ?? '-' }}</td>
                        @endif

                        @if($di === 0)
                        <td rowspan="{{ $detailCount }}">{{ $item->UOM ?? '-' }}</td>
                        @endif

                        <td><span class="badge-currency">{{ $detail->Kurs ?? '-' }}</span></td>
                        <td><span class="price-val">{{ isset($detail->Price) ? number_format($detail->Price, 2) : '-' }}</span></td>
                        <td class="td-left">{{ $detail->Supplier ?? '-' }}</td>
                        <td class="td-left">{{ $detail->Note ?? '-' }}</td>

                    </tr>
                    @endforeach

                @else
                <tr class="group-start">
                    <td class="td-no">{{ $no }}</td>
                    <td class="photo-cell">
                        @if($item->Photo)
                            <img src="{{ asset('/upload/PurchaseInquiry/Photo/' . $item->Photo) }}"
                                 onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                        @else
                            <div class="no-photo-box">No<br>Photo</div>
                        @endif
                    </td>
                    <td class="photo-cell"><div class="no-photo-box">No<br>Photo</div></td>
                    <td class="td-left">{{ $item->Product ?? '-' }}</td>
                    <td class="td-left">{{ $item->ProdChinese ?? '-' }}</td>
                    <td>{{ $item->Qty ?? '-' }}</td>
                    <td>{{ $item->UOM ?? '-' }}</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                </tr>
                @endif

            @endforeach
        </tbody>
    </table>

    {{-- ══ TANDA TANGAN ══ --}}
    <div class="signature-section">
        <div class="signature-block">
            <div class="signature-role">Approved By</div>
            <div class="signature-role-cn">批准人</div>
            {{-- <div class="signature-role">Disetujui Oleh</div>
            <div class="signature-role-cn">批准人 · Approved By</div> --}}
            <div class="signature-space"></div>
            <div class="signature-line"></div>
            {{-- <div class="signature-name">( ________________________ )</div> --}}
            {{-- <div style="font-size:6pt; color:#999; margin-top:2px;">Direktur / 总监</div> --}}
        </div>

        <div class="signature-block">
            {{-- <div class="signature-role">Dibuat Oleh</div> --}}
            <div class="signature-role">Prepared By</div>
            {{-- <div class="signature-role-cn">制单人 · Prepared By</div> --}}
            <div class="signature-role-cn">制单人</div>
            <div class="signature-space"></div>
            <div class="signature-line"></div>
            {{-- <div class="signature-name">( ________________________ )</div> --}}
            {{-- <div style="font-size:6pt; color:#999; margin-top:2px;">Admin Pembelian / 采购员</div> --}}
        </div>
    </div>

    {{-- ══ FOOTER ══ --}}
    <div class="doc-footer">
        {{-- <div class="footer-note">Dokumen ini dicetak secara otomatis oleh sistem dan sah tanpa tanda tangan basah.</div> --}}
        <div class="footer-print">
            Printed: {{ now()->format('d M Y, H:i') }} WIB &nbsp;·&nbsp; {{ $Header->SW ?? '' }}
        </div>
    </div>

</div>
</body>
</html>