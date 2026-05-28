<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="format-detection" content="telephone=no, date=no, address=no, email=no">
    <title>{{ $subject ?? 'Purchase Information' }}</title>
    <style>
        /* ── Reset ── */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; border-collapse: collapse; }
        img { border: 0; outline: none; text-decoration: none; -ms-interpolation-mode: bicubic; }

        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 14px;
            color: #333;
            margin: 0;
            padding: 0;
        }

        /* ── Wrapper ── */
        .email-wrapper {
            width: 100%;
            background-color: #f0f2f5;
            padding: 24px 12px;
        }

        .email-container {
            max-width: 700px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0,0,0,0.10);
        }

        /* ── Header ── */
        .email-header {
            background: linear-gradient(135deg, #1a237e 0%, #283593 60%, #3949ab 100%);
            padding: 28px 32px 22px;
            text-align: center;
        }
        .email-header .company {
            font-size: 13px;
            color: rgba(255,255,255,0.75);
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        .email-header h1 {
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 0.3px;
            margin-bottom: 4px;
        }
        .email-header .subtitle {
            font-size: 12px;
            color: rgba(255,255,255,0.60);
        }

        /* ── Meta info ── */
        .meta-section {
            background: #f8f9fc;
            border-bottom: 1px solid #e8eaf0;
            padding: 16px 28px;
        }
        .meta-grid {
            display: table;
            width: 100%;
            border-spacing: 0;
        }
        .meta-row { display: table-row; }
        .meta-label {
            display: table-cell;
            width: 130px;
            padding: 4px 12px 4px 0;
            font-size: 11px;
            font-weight: 700;
            color: #7986cb;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            vertical-align: top;
            white-space: nowrap;
        }
        .meta-value {
            display: table-cell;
            padding: 4px 0;
            font-size: 13px;
            color: #37474f;
            vertical-align: top;
        }

        /* ── Remarks ── */
        .remarks-section {
            padding: 12px 28px;
            border-bottom: 1px solid #e8eaf0;
        }
        .remarks-label {
            font-size: 11px;
            font-weight: 700;
            color: #7986cb;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 4px;
        }
        .remarks-text {
            font-size: 13px;
            color: #37474f;
            background: #f8f9fc;
            border-left: 3px solid #3949ab;
            padding: 8px 12px;
            border-radius: 0 4px 4px 0;
        }

        /* ── Section title ── */
        .section-title {
            padding: 18px 28px 10px;
            font-size: 13px;
            font-weight: 700;
            color: #1a237e;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid #e8eaf0;
        }

        /* ── Desktop Table ── */
        .desktop-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        .desktop-table thead tr {
            background: #283593;
            color: #fff;
        }
        .desktop-table thead th {
            padding: 10px 8px;
            text-align: center;
            font-weight: 600;
            font-size: 11px;
            letter-spacing: 0.5px;
            border: 1px solid #1a237e;
            white-space: nowrap;
        }
        .desktop-table thead th small {
            display: block;
            font-weight: 400;
            font-size: 9px;
            color: rgba(255,255,255,0.65);
            margin-top: 2px;
        }
        .desktop-table tbody tr {
            border-bottom: 1px solid #e8eaf0;
        }
        .desktop-table tbody tr:nth-child(even) {
            background: #f5f7ff;
        }
        .desktop-table tbody tr:hover {
            background: #e8eaf6;
        }
        .desktop-table tbody td {
            padding: 8px 7px;
            text-align: center;
            vertical-align: middle;
            border: 1px solid #e8eaf0;
            color: #37474f;
            font-size: 12px;
        }
        .desktop-table tbody td.td-left {
            text-align: left;
        }
        .desktop-table img.thumb {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #dee2e6;
            display: block;
            margin: 0 auto;
        }
        .no-photo {
            width: 60px;
            height: 60px;
            background: #f0f0f0;
            border-radius: 4px;
            border: 1px dashed #ccc;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            font-size: 9px;
            color: #aaa;
        }
        .badge-currency {
            display: inline-block;
            background: #e8eaf6;
            color: #283593;
            border-radius: 4px;
            padding: 2px 7px;
            font-size: 11px;
            font-weight: 700;
        }
        .price-val {
            font-weight: 700;
            color: #1a237e;
        }
        .attach-link {
            display: inline-block;
            background: #e3f2fd;
            color: #1565c0;
            border-radius: 4px;
            padding: 3px 8px;
            font-size: 11px;
            text-decoration: none;
            margin: 2px 1px;
            border: 1px solid #90caf9;
        }
        .attach-link:hover { background: #bbdefb; }
        .no-data {
            color: #bbb;
            font-size: 11px;
            font-style: italic;
        }
        .rowspan-group td {
            border-top: 2px solid #7986cb !important;
        }

        /* ── Mobile Cards ── */
        .mobile-cards {
            display: none;
            padding: 16px;
        }
        .item-card {
            background: #fff;
            border: 1px solid #e0e3ef;
            border-radius: 8px;
            margin-bottom: 16px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(40,53,147,0.07);
        }
        .item-card-header {
            background: linear-gradient(90deg, #283593, #3949ab);
            color: #fff;
            padding: 9px 14px;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .item-card-body {
            padding: 12px 14px;
        }
        .card-photo-row {
            display: flex;
            gap: 10px;
            margin-bottom: 12px;
        }
        .card-photo-box {
            text-align: center;
        }
        .card-photo-box span {
            display: block;
            font-size: 9px;
            color: #7986cb;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        .card-photo-box img {
            width: 72px;
            height: 72px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #dee2e6;
        }
        .card-field {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px solid #f0f2f5;
            font-size: 12px;
            align-items: flex-start;
        }
        .card-field:last-child { border-bottom: none; }
        .card-field-label {
            color: #7986cb;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            min-width: 100px;
        }
        .card-field-value {
            color: #37474f;
            text-align: right;
            flex: 1;
        }
        .detail-divider {
            border: none;
            border-top: 1px dashed #c5cae9;
            margin: 10px 0;
        }
        .detail-label {
            font-size: 10px;
            color: #9fa8da;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            margin-bottom: 6px;
        }

        /* ── Footer ── */
        .email-footer {
            background: #f8f9fc;
            border-top: 1px solid #e8eaf0;
            padding: 18px 28px;
            text-align: center;
            font-size: 11px;
            color: #9e9e9e;
            line-height: 1.8;
        }
        .email-footer strong { color: #5c6bc0; }

        /* ── Attachments summary ── */
        .attachments-section {
            padding: 14px 28px;
            border-top: 1px solid #e8eaf0;
        }
        .attachments-section .section-label {
            font-size: 11px;
            font-weight: 700;
            color: #7986cb;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 8px;
        }
        .attach-chip {
            display: inline-block;
            background: #e8eaf6;
            border: 1px solid #c5cae9;
            border-radius: 20px;
            padding: 4px 12px;
            font-size: 11px;
            color: #283593;
            text-decoration: none;
            margin: 3px 3px;
        }
        /* .attach-chip:hover { background: #c5cae9; } */

        /* ── Responsive ── */
        @media only screen and (max-width: 600px) {
            .email-wrapper { padding: 12px 6px; }
            .email-header { padding: 20px 16px 16px; }
            .email-header h1 { font-size: 18px; }
            .meta-section, .remarks-section, .attachments-section { padding: 12px 16px; }
            .section-title { padding: 14px 16px 8px; }
            .email-footer { padding: 14px 16px; }

            /* Hide desktop table, show mobile cards */
            .desktop-table-wrap { display: none !important; }
            .mobile-cards { display: block !important; }
        }
    </style>
</head>
<body>
<div class="email-wrapper">
<div class="email-container">

    {{-- ── HEADER ── --}}
    <div class="email-header">
        {{-- <div class="company">PT. Lestari Mulia Sentosa</div> --}}
        <div class="company">Purchase Information Portal</div>
        <h1>{{ $subject ?? 'Purchase Information' }}</h1>
        <div class="subtitle">Purchase Information · 购买信息</div>
    </div>

    {{-- ── META INFO ── --}}
    <div class="meta-section">
        <table class="meta-grid" role="presentation" width="100%">
            <tr class="meta-row">
                <td class="meta-label">ID</td>
                <td class="meta-value">{{ $data['id_supplier_offer'] ?? '-' }}</td>
                <td class="meta-label">Trans Date</td>
                <td class="meta-value">{{ isset($data['tanggal']) ? \Carbon\Carbon::parse($data['tanggal'])->format('d M Y') : '-' }}</td>
            </tr>
            <tr class="meta-row">
                <td class="meta-label">Ref. No</td>
                <td class="meta-value">{{ $data['refno'] ?? '-' }}</td>
                <td class="meta-label">Status</td>
                <td class="meta-value">
                    <span style="background:#e8f5e9;color:#2e7d32;border-radius:4px;padding:2px 8px;font-size:11px;font-weight:700;">
                        {{ $data['status'] ?? '-' }}
                    </span>
                </td>
            </tr>
        </table>
    </div>

    {{-- ── REMARKS ── --}}
    @if(!empty($data['catatan']))
    <div class="remarks-section">
        <div class="remarks-label">Remarks · 评论</div>
        <div class="remarks-text">{{ $data['catatan'] }}</div>
    </div>
    @endif

    {{-- ── ITEMS TITLE ── --}}
    <div class="section-title">📋 Item Details · 商品明细</div>

    {{-- ══════════════════════════════════════
         DESKTOP TABLE
    ══════════════════════════════════════ --}}
    <div class="desktop-table-wrap" style="overflow-x:auto; padding: 0 0 4px;">
        <table class="desktop-table" role="presentation">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Photo PI<small>请购图片</small></th>
                    <th>Photo Supplier<small>供应商图片</small></th>
                    <th>Product Name<small>英文名称</small></th>
                    <th>Chinese Name<small>中文名称</small></th>
                    <th>Qty<small>数量</small></th>
                    <th>UOM<small>单位</small></th>
                    <th>Currency<small>货币</small></th>
                    <th>Price<small>单价</small></th>
                    <th>Supplier<small>供应商</small></th>
                    <th>Note<small>说明</small></th>
                    <th>Attachment PI<small>附件文件</small></th>
                    <th>Attachment Supplier<small>供应商附件</small></th>
                </tr>
            </thead>
            <tbody>
                @php $no = 0; @endphp
                @foreach($data['items'] as $item)
                    @php
                        $details = $item['details'] ?? [[]];
                        $detailCount = count($details);
                        $no++;
                        $piFiles = $item['pi_files'] ?? [];
                    @endphp
                    @foreach($details as $di => $detail)
                    <tr class="{{ $di === 0 ? 'rowspan-group' : '' }}">

                        {{-- NO --}}
                        @if($di === 0)
                        <td rowspan="{{ $detailCount }}" style="font-weight:700; color:#913030;">{{ $no }}</td>
                        @endif

                        {{-- Photo PI --}}
                        {{-- @if($di === 0)
                        <td rowspan="{{ $detailCount }}">
                            @if(!empty($item['photo']))
                                <img class="thumb" src="{{ $item['photo_url'] }}" alt="Photo PI">
                            @else
                                <div class="no-photo">No Photo</div>
                            @endif
                        </td>
                        @endif --}}

                        @if($di === 0)
                        <td rowspan="{{ $detailCount }}">
                            @php $photoPaths = $item['photo_path'] ?? []; @endphp
                            @if(!empty($item['photo']) && isset($photoPaths[$item['photo']]))
                                <img class="thumb"
                                    src="{{ $message->embed($photoPaths[$item['photo']]) }}"
                                    alt="Photo PI">
                            @else
                                <div class="no-photo">No Photo</div>
                            @endif
                        </td>
                        @endif                        

                        {{-- Photo Supplier (per detail) --}}
                        {{-- <td>
                            @php $chinesePhotos = $detail['chinese_photos'] ?? []; @endphp
                            @if(count($chinesePhotos) > 0)
                                <div style="display:flex;flex-wrap:wrap;gap:3px;justify-content:center;">
                                    @foreach($chinesePhotos as $cp)
                                        <img class="thumb" src="{{ $cp }}" alt="Supplier Photo" style="width:48px;height:48px;">
                                    @endforeach
                                </div>
                            @else
                                <div class="no-photo">No Photo</div>
                            @endif
                        </td> --}}

                        {{-- Photo Supplier (per detail) --}}
                        <td>
                            @php $chineseImages = $detail['chinese_images'] ?? []; @endphp
                            @if(count($chineseImages) > 0)
                                <div style="display:flex;flex-wrap:wrap;gap:3px;justify-content:center;">
                                    @foreach($chineseImages as $filename => $path)
                                        <img class="thumb"
                                            src="{{ $message->embed($path) }}"
                                            alt="Supplier Photo"
                                            style="width:48px;height:48px;">
                                    @endforeach
                                </div>
                            @else
                                <div class="no-photo">No Photo</div>
                            @endif
                        </td>                        

                        {{-- Product Name --}}
                        @if($di === 0)
                        <td rowspan="{{ $detailCount }}" class="td-left" style="min-width:110px;">{{ $item['product_name'] ?? '-' }}</td>
                        @endif

                        {{-- Chinese Name --}}
                        @if($di === 0)
                        <td rowspan="{{ $detailCount }}" class="td-left" style="min-width:100px;">{{ $item['prod_chinese'] ?? '-' }}</td>
                        @endif

                        {{-- Qty --}}
                        @if($di === 0)
                        <td rowspan="{{ $detailCount }}">{{ $item['qty'] ?? '-' }}</td>
                        @endif

                        {{-- UOM --}}
                        @if($di === 0)
                        <td rowspan="{{ $detailCount }}">{{ $item['unit_label'] ?? '-' }}</td>
                        @endif

                        {{-- Currency --}}
                        <td><span class="badge-currency">{{ $detail['currency_label'] ?? '-' }}</span></td>

                        {{-- Price --}}
                        <td><span class="price-val">{{ isset($detail['price']) ? number_format($detail['price'], 2) : '-' }}</span></td>

                        {{-- Supplier --}}
                        <td style="min-width:90px;">{{ $detail['supplier'] ?? '-' }}</td>

                        {{-- Note --}}
                        <td class="td-left" style="min-width:80px;">{{ $detail['note'] ?? '-' }}</td>

                        {{-- @if($di === 0)
                        <td rowspan="{{ $detailCount }}">
                            @if(count($piFiles) > 0)
                                @foreach($piFiles as $f)
                                    <a class="attach-link" href="{{ $f['url'] }}" target="_blank">📎 {{ $f['name'] }}</a>
                                @endforeach
                            @else
                                <span class="no-data">No file</span>
                            @endif
                        </td>
                        @endif

                        <td>
                            @php $supFiles = $detail['supplier_files'] ?? []; @endphp
                            @if(count($supFiles) > 0)
                                @foreach($supFiles as $f)
                                    <a class="attach-link" href="{{ $f['url'] }}" target="_blank">📎 {{ $f['name'] }}</a>
                                @endforeach
                            @else
                                <span class="no-data">No file</span>
                            @endif
                        </td> --}}

                            {{-- Attachment PI --}}
                        {{-- @if($di === 0)
                        <td rowspan="{{ $detailCount }}">
                            @if(count($piFiles) > 0)
                                @foreach($piFiles as $f)
                                    <span style="display:inline-block;background:#e3f2fd;color:#1565c0;border-radius:4px;
                                                padding:3px 8px;font-size:11px;margin:2px 1px;border:1px solid #90caf9;">
                                        📎 {{ $f['name'] }}
                                    </span>
                                @endforeach
                                <div style="font-size:10px;color:#aaa;margin-top:4px;">See email attachments</div>
                            @else
                                <span class="no-data">No file</span>
                            @endif
                        </td>
                        @endif --}}

                        @if($di === 0)
                        <td rowspan="{{ $detailCount }}">
                            @if(count($piFiles) > 0)
                                @foreach($piFiles as $f)
                                    @if(isset($f['path']) && file_exists($f['path']))
                                        <a href="{{ $message->embed($f['path']) }}"
                                        style="display:inline-block;background:#e3f2fd;color:#1565c0;border-radius:4px;
                                                padding:3px 8px;font-size:11px;margin:2px 1px;border:1px solid #90caf9;
                                                text-decoration:none;">
                                            📎 {{ $f['name'] }}
                                        </a>
                                    @else
                                        <span style="display:inline-block;background:#f5f5f5;color:#aaa;border-radius:4px;
                                                    padding:3px 8px;font-size:11px;margin:2px 1px;border:1px solid #eee;">
                                            📎 {{ $f['name'] }}
                                        </span>
                                    @endif
                                @endforeach
                            @else
                                <span class="no-data">No file</span>
                            @endif
                        </td>
                        @endif                        

                        {{-- Attachment Supplier --}}
                        {{-- <td>
                            @php $supFiles = $detail['supplier_files'] ?? []; @endphp
                            @if(count($supFiles) > 0)
                                @foreach($supFiles as $f)
                                    <span style="display:inline-block;background:#e3f2fd;color:#1565c0;border-radius:4px;
                                                padding:3px 8px;font-size:11px;margin:2px 1px;border:1px solid #90caf9;">
                                        📎 {{ $f['name'] }}
                                    </span>
                                @endforeach
                                <div style="font-size:10px;color:#aaa;margin-top:4px;">See email attachments</div>
                            @else
                                <span class="no-data">No file</span>
                            @endif
                        </td> --}}

                        {{-- Attachment Supplier — embed CID supaya klik = download --}}
                        <td>
                            @php $supFiles = $detail['supplier_files'] ?? []; @endphp
                            @if(count($supFiles) > 0)
                                @foreach($supFiles as $f)
                                    @if(file_exists($f['path']))
                                        {{-- <a href="{{ $message->embed($f['path']) }}"
                                        style="display:inline-block;background:#e3f2fd;color:#1565c0;border-radius:4px;
                                                padding:3px 8px;font-size:11px;margin:2px 1px;border:1px solid #90caf9;
                                                text-decoration:none;">
                                            📎 {{ $f['name'] }}
                                        </a> --}}
                                        <span style="display:inline-block;background:#e3f2fd;color:#1565c0;border-radius:4px;
                                                padding:3px 8px;font-size:11px;margin:2px 1px;border:1px solid #90caf9;
                                                text-decoration:none;">
                                            📎 {{ $f['name'] }}
                                        </span>
                                    @else
                                        <span style="display:inline-block;background:#f5f5f5;color:#aaa;border-radius:4px;
                                                    padding:3px 8px;font-size:11px;margin:2px 1px;border:1px solid #eee;">
                                            📎 {{ $f['name'] }}
                                        </span>
                                    @endif
                                @endforeach
                            @else
                                <span class="no-data">No file</span>
                            @endif
                        </td>                            

                    </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- ══════════════════════════════════════
         MOBILE CARDS
    ══════════════════════════════════════ --}}
    <div class="mobile-cards">
        @php $no = 0; @endphp
        @foreach($data['items'] as $item)
            @php
                $details = $item['details'] ?? [[]];
                $no++;
                $piFiles = $item['pi_files'] ?? [];
            @endphp
            <div class="item-card">
                {{-- Card Header --}}
                <div class="item-card-header">
                    <span>#{{ $no }} — {{ $item['product_name'] ?? 'Item' }}</span>
                    <span style="font-size:11px;font-weight:400;opacity:0.8;">Qty: {{ $item['qty'] ?? '-' }} {{ $item['unit_label'] ?? '' }}</span>
                </div>

                <div class="item-card-body">
                    {{-- Photos --}}
                    <div class="card-photo-row">
                        <div class="card-photo-box">
                            <span>Photo PI</span>
                            @php $photoPaths = $item['photo_path'] ?? []; @endphp
                            @if(!empty($item['photo']) && isset($photoPaths[$item['photo']]))
                                <img src="{{ $message->embed($photoPaths[$item['photo']]) }}"
                                    alt="Photo PI"
                                    style="width:72px;height:72px;object-fit:cover;border-radius:6px;border:1px solid #dee2e6;">
                            @else
                                <div class="no-photo" style="width:72px;height:72px;">No Photo</div>
                            @endif
                        </div>
                        {{-- Chinese Photos --}}
                        @php $chineseImages = $details[0]['chinese_images'] ?? []; @endphp
                        @if(count($chineseImages) > 0)
                        <div class="card-photo-box">
                            <span>Supplier Photos</span>
                            <div style="display:flex;flex-wrap:wrap;gap:4px;">
                                @foreach($chineseImages as $filename => $path)
                                    <img src="{{ $message->embed($path) }}"
                                        alt="Supplier"
                                        style="width:72px;height:72px;object-fit:cover;border-radius:6px;border:1px solid #dee2e6;">
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>

                    {{-- Base Info --}}
                    <div class="card-field">
                        <span class="card-field-label">Chinese Name</span>
                        <span class="card-field-value">{{ $item['prod_chinese'] ?? '-' }}</span>
                    </div>

                    {{-- Per Detail --}}
                    @foreach($details as $di => $detail)
                        @if($di > 0)<hr class="detail-divider">@endif
                        @if(count($details) > 1)
                        <div class="detail-label">Purchase Information #{{ $di + 1 }}</div>
                        @endif

                        <div class="card-field">
                            <span class="card-field-label">Currency</span>
                            <span class="card-field-value"><span class="badge-currency">{{ $detail['currency_label'] ?? '-' }}</span></span>
                        </div>
                        <div class="card-field">
                            <span class="card-field-label">Price</span>
                            <span class="card-field-value price-val">{{ isset($detail['price']) ? number_format($detail['price'], 2) : '-' }}</span>
                        </div>
                        <div class="card-field">
                            <span class="card-field-label">Supplier</span>
                            <span class="card-field-value">{{ $detail['supplier'] ?? '-' }}</span>
                        </div>
                        @if(!empty($detail['note']))
                        <div class="card-field">
                            <span class="card-field-label">Note</span>
                            <span class="card-field-value">{{ $detail['note'] }}</span>
                        </div>
                        @endif

                        {{-- Supplier Attachments --}}
                        @php $supFiles = $detail['supplier_files'] ?? []; @endphp
                        @if(count($supFiles) > 0)
                        <div class="card-field" style="flex-direction:column;gap:4px;">
                            <span class="card-field-label">Supplier Attachment</span>
                            <div>
                                @foreach($supFiles as $f)
                                    @if(isset($f['path']) && file_exists($f['path']))
                                        {{-- <a href="{{ $message->embed($f['path']) }}"
                                        style="display:inline-block;background:#e3f2fd;color:#1565c0;border-radius:4px;
                                                padding:3px 8px;font-size:11px;margin:2px 1px;border:1px solid #90caf9;
                                                text-decoration:none;">
                                            📎 {{ $f['name'] }}
                                        </a> --}}
                                        <span style="display:inline-block;background:#e3f2fd;color:#1565c0;border-radius:4px;
                                                padding:3px 8px;font-size:11px;margin:2px 1px;border:1px solid #90caf9;
                                                text-decoration:none;">
                                            📎 {{ $f['name'] }}
                                        </span>
                                    @else
                                        <span style="display:inline-block;background:#f5f5f5;color:#aaa;border-radius:4px;
                                                    padding:3px 8px;font-size:11px;margin:2px 1px;border:1px solid #eee;">
                                            📎 {{ $f['name'] }}
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        @endif
                    @endforeach

                    {{-- PI Attachments --}}
                    @if(count($piFiles) > 0)
                    <hr class="detail-divider">
                    <div class="card-field" style="flex-direction:column;gap:4px;">
                        <span class="card-field-label">Attachment PI</span>
                        <div>
                            @foreach($piFiles as $f)
                                @if(isset($f['path']) && file_exists($f['path']))
                                    {{-- <a href="{{ $message->embed($f['path']) }}"
                                    style="display:inline-block;background:#e3f2fd;color:#1565c0;border-radius:4px;
                                            padding:3px 8px;font-size:11px;margin:2px 1px;border:1px solid #90caf9;
                                            text-decoration:none;">
                                        📎 {{ $f['name'] }}
                                    </a> --}}
                                    <span style="display:inline-block;background:#e3f2fd;color:#1565c0;border-radius:4px;
                                            padding:3px 8px;font-size:11px;margin:2px 1px;border:1px solid #90caf9;
                                            text-decoration:none;">
                                        📎 {{ $f['name'] }}
                                    </span>
                                @else
                                    <span style="display:inline-block;background:#f5f5f5;color:#aaa;border-radius:4px;
                                                padding:3px 8px;font-size:11px;margin:2px 1px;border:1px solid #eee;">
                                        📎 {{ $f['name'] }}
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        @endforeach
    </div>

    {{-- ── ALL ATTACHMENTS SUMMARY ── --}}
    {{-- @php
        $allFiles = [];
        foreach(($data['items'] ?? []) as $item) {
            foreach(($item['pi_files'] ?? []) as $f) $allFiles[] = $f;
            foreach(($item['details'] ?? []) as $detail) {
                foreach(($detail['supplier_files'] ?? []) as $f) $allFiles[] = $f;
            }
        }
    @endphp
    @if(count($allFiles) > 0)
    <div class="attachments-section">
        <div class="section-label">📎 All Attachments · 所有附件</div>
        <div>
            @foreach($allFiles as $f)
                <a class="attach-chip" href="{{ $f['url'] }}" target="_blank">{{ $f['name'] }}</a>
            @endforeach
        </div>
        <p style="font-size:11px;color:#9e9e9e;margin-top:8px;">
            Files are also attached directly to this email · 文件也已直接附在此邮件中
        </p>
    </div>
    @endif --}}

    @php
        $allFiles = [];
        foreach(($data['items'] ?? []) as $item) {
            foreach(($item['pi_files'] ?? []) as $f) $allFiles[] = $f;
            foreach(($item['details'] ?? []) as $detail) {
                foreach(($detail['supplier_files'] ?? []) as $f) $allFiles[] = $f;
            }
        }
    @endphp
    @if(count($allFiles) > 0)
    <div class="attachments-section">
        <div class="section-label">📎 All Attachments · 所有附件</div>
        <div>
            @foreach($allFiles as $f)
                <span class="attach-chip">📎 {{ $f['name'] }}</span>
            @endforeach
        </div>
        <p style="font-size:11px;color:#9e9e9e;margin-top:8px;">
            Files are attached directly to this email · 文件已直接附在此邮件中
        </p>
    </div>
    @endif    

    {{-- ── FOOTER ── --}}
    <div class="email-footer">
        <p>This email was generated automatically by the ERP system.</p>
        <p>邮件由ERP系统自动生成，请勿直接回复。</p>
        <br>
        <p><strong>PT. Lestari Mulia Sentosa</strong> &nbsp;·&nbsp; Purchasing Department</p>
        <p style="margin-top:4px;">{{ now()->format('d F Y, H:i') }} WIB</p>
    </div>

</div>
</div>
</body>
</html>