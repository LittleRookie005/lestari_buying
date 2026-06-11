<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request for Quotation - {{ $Header->RefNo ?? '' }}</title>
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
            border-bottom: 3px double #7367f0;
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
            border: 2px solid #d0cbfb;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 6.5pt;
            color: #a8a0f8;
            text-align: center;
            flex-shrink: 0;
        }
        .kop-text { flex: 1; }
        .kop-company {
            font-size: 14pt;
            font-weight: 800;
            color: #7367f0;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }
        .kop-company-cn {
            font-size: 9pt;
            color: #9c94f6;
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
            color: #5e50ee;
            text-transform: uppercase;
            letter-spacing: 2px;
            text-decoration: underline;
            text-underline-offset: 3px;
        }
        .surat-title .title-cn {
            font-size: 8pt;
            color: #a8a0f8;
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
        .badge-status {
            display: inline-block;
            padding: 1px 8px;
            border-radius: 20px;
            font-size: 7pt;
            font-weight: 700;
        }
        .bs-sent    { background: #e6f4ea; color: #1e6b3c; border: 1px solid #a8d5b5; }
        .bs-draft   { background: #fff0e0; color: #8a4f00; border: 1px solid #ffcc80; }
        .bs-default { background: #ebe9fd; color: #5e50ee; border: 1px solid #d0cbfb; }

        /* ══════════════════════════════════════
           ITEMS TABLE (compact portrait)
           ══════════════════════════════════════ */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 6.5pt;
            margin-bottom: 10px;
        }
        .items-table thead tr {
            background: #7367f0;
            color: #fff;
        }
        .items-table thead th {
            padding: 4px 3px;
            text-align: center;
            font-weight: 600;
            font-size: 6.5pt;
            border: 1px solid #5e50ee;
            white-space: nowrap;
            vertical-align: middle;
        }
        .items-table thead th .th-sub {
            display: block;
            font-size: 5.5pt;
            font-weight: 400;
            color: rgba(255,255,255,0.6);
            margin-top: 1px;
        }
        .items-table thead th.th-l { text-align: left; }

        .items-table tbody tr { border-bottom: 1px solid #eef0f9; }
        .items-table tbody tr:nth-child(even) { background: #fafafe; }
        .items-table tbody td {
            padding: 3px 3px;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #e4e2fb;
            color: #37474f;
            font-size: 6.5pt;
            word-break: break-word;
        }
        .items-table tbody td.td-left { text-align: left; }

        /* Item number badge */
        .item-no-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 16px; height: 16px;
            background: #7367f0;
            color: #fff;
            border-radius: 50%;
            font-size: 6.5pt;
            font-weight: 700;
        }

        /* Photo — compact */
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
            background: #f5f5f5;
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
        .multi-photo {
            display: flex;
            flex-wrap: wrap;
            gap: 2px;
            justify-content: center;
        }
        .multi-photo img {
            width: 30px; height: 30px;
            object-fit: cover;
            border-radius: 2px;
            border: 1px solid #dee2e6;
        }

        /* Currency badge */
        .badge-cur {
            display: inline-block;
            border-radius: 2px;
            padding: 0px 4px;
            font-size: 6pt;
            font-weight: 700;
        }
        .badge-cur.rmb { background: #fff0f0; color: #c62828; border: 1px solid #ffcdd2; }
        .badge-cur.usd { background: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7; }
        .badge-cur.sgd { background: #e3f2fd; color: #1565c0; border: 1px solid #90caf9; }
        .badge-cur.def { background: #ebe9fd; color: #5e50ee; border: 1px solid #d0cbfb; }

        /* Price */
        .price-val { font-weight: 700; color: #5e50ee; font-size: 6.5pt; }

        /* Fill line */
        .fill-line {
            display: block;
            width: 90%;
            border-bottom: 1px dashed #b0b8e0;
            height: 12px;
            margin: 2px auto 0;
        }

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
            border-top: 1px solid #e4e2fb;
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

        /* Screen preview */
        @media screen {
            body { background: #f0f0f0; padding: 20px; }
            .paper {
                background: #fff;
                max-width: 210mm;
                margin: 0 auto;
                padding: 8mm 10mm;
                box-shadow: 0 4px 24px rgba(0,0,0,0.12);
                border-radius: 6px;
            }
        }
    </style>
</head>
<body>

<div class="paper">

    {{-- ══ KOP SURAT ══ --}}
    <div class="kop-surat">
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
        <h1>Request for Quotation</h1>
        <div class="title-cn">询价单</div>
    </div>

    {{-- ══ META SURAT ══ --}}
    @php
        $status  = $Header->STATUS ?? '-';
        $bsCls   = match(strtolower($status)) {
            'sent'  => 'bs-sent',
            'draft' => 'bs-draft',
            default => 'bs-default',
        };
    @endphp
    <div class="surat-meta">
        <table>
            <tr>
                <td class="meta-label">Ref. No (PI) · 参考号</td>
                <td class="meta-sep">:</td>
                <td class="meta-value"><strong style="color:#7367f0;">{{ $Header->CODE ?? '-' }}</strong></td>
            </tr>
            <tr>
                <td class="meta-label">Tanggal · 日期</td>
                <td class="meta-sep">:</td>
                <td class="meta-value">
                    {{ isset($Header->TransDate) ? \Carbon\Carbon::parse($Header->TransDate)->format('d M Y') : '-' }}
                </td>
            </tr>
            <tr>
                <td class="meta-label">RFQ ID · 单据号</td>
                <td class="meta-sep">:</td>
                <td class="meta-value">{{ $Header->idRFQ ?? '-' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Status · 状态</td>
                <td class="meta-sep">:</td>
                <td class="meta-value">
                    <span class="badge-status {{ $bsCls }}">{{ $status }}</span>
                </td>
            </tr>
            @if(!empty($Header->Remarks))
            <tr>
                <td class="meta-label">Keterangan · 备注</td>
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
                <th class="photo-cell">Photo PI<span class="th-sub">请购图片</span></th>
                <th class="photo-cell">Photo Sup.<span class="th-sub">供应商图片</span></th>
                <th class="th-l">Product<span class="th-sub">产品名称</span></th>
                <th class="th-l">Chinese<span class="th-sub">中文名称</span></th>
                <th style="width:4%">Qty<span class="th-sub">数量</span></th>
                <th style="width:4%">UOM<span class="th-sub">单位</span></th>
                <th style="width:5%">Cur.<span class="th-sub">货币</span></th>
                <th style="width:8%">Price<span class="th-sub">单价</span></th>
                <th class="th-l">Supplier<span class="th-sub">供应商</span></th>
                <th class="th-l">Note<span class="th-sub">说明</span></th>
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
                <td><span class="item-no-badge">{{ $item->Ordinal }}</span></td>

                <td class="photo-cell">
                    @if(!empty($item->PhotoPI))
                        <img src="{{ asset('upload/PurchaseInquiry/Photo/' . $item->PhotoPI) }}"
                             onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                    @else
                        <div class="no-photo-box">No<br>Photo</div>
                    @endif
                </td>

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

                <td class="td-left">{{ $item->Product ?? '-' }}</td>
                <td class="td-left">{{ $item->ProductChinese ?? '-' }}</td>
                <td>{{ number_format($item->Qty, 2) }}</td>
                <td>{{ $item->Unit ?? '-' }}</td>

                <td><span class="badge-cur {{ $kursCls }}">{{ $item->Currency ?? '-' }}</span></td>

                <td>
                    @if(!empty($item->Price))
                        <span class="price-val">{{ number_format($item->Price, 2) }}</span>
                    @else
                        <span class="fill-line"></span>
                    @endif
                </td>

                <td class="td-left" style="font-size:6pt;color:#555;">{{ $item->Supplier ?? '-' }}</td>
                <td class="td-left" style="font-size:6pt;color:#888;">{{ $item->Note ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- ══ TANDA TANGAN ══ --}}
    <div class="signature-section">
        <div class="signature-block">
            <div class="signature-role">Approved By</div>
            <div class="signature-role-cn">批准人</div>
            <div class="signature-space"></div>
            <div class="signature-line"></div>
            {{-- <div class="signature-name">( ________________________ )</div>
            <div style="font-size:6pt; color:#999; margin-top:2px;">Direktur / 总监</div> --}}
        </div>

        <div class="signature-block">
            <div class="signature-role">Prepared By</div>
            <div class="signature-role-cn">制单人</div>
            <div class="signature-space"></div>
            <div class="signature-line"></div>
            {{-- <div class="signature-name">( ________________________ )</div>
            <div style="font-size:6pt; color:#999; margin-top:2px;">Admin Pembelian / 采购员</div> --}}
        </div>
    </div>

    {{-- ══ FOOTER ══ --}}
    <div class="doc-footer">
        {{-- <div class="footer-note">Dokumen ini dicetak secara otomatis oleh sistem dan sah tanpa tanda tangan basah.</div> --}}
        <div class="footer-print">
            Printed: {{ now()->format('d M Y, H:i') }} WIB &nbsp;·&nbsp;
            {{ $Header->CODE ?? '' }} &nbsp;·&nbsp; RFQ-{{ $Header->idRFQ ?? '' }}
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