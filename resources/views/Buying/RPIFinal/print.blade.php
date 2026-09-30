@php
    // ── Pilihan orientasi: portrait (default) atau landscape ──
    $orientation = request('orientation', 'portrait');
    $isLandscape = $orientation === 'landscape';
@endphp
{{-- print.blade.php — RPI Final --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RPI Final - {{ $Header->RefNo ?? '' }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        @page { size: A4 {{ $isLandscape ? 'landscape' : 'portrait' }}; margin: 8mm 10mm; }
        body { font-family: 'Segoe UI', Tahoma, Arial, sans-serif; font-size: 8pt; color: #222; background: #fff; line-height: 1.4; }

        /* ══ TOGGLE ORIENTASI (tidak ikut tercetak) ══ */
        .orientation-toggle { display: flex; align-items: center; gap: 8px; margin-bottom: 12px; font-size: 9pt; color: #555; }
        .orientation-toggle .ot-label { font-weight: 600; }
        .orientation-toggle a { text-decoration: none; padding: 4px 14px; border: 1px solid #ccc; border-radius: 5px; color: #333; background: #f7f7f7; transition: .15s; }
        .orientation-toggle a:hover { background: #eee; }
        .orientation-toggle a.active { background: #222; color: #fff; border-color: #222; }

        .letterhead { display: flex; align-items: center; gap: 14px; padding-bottom: 10px; border-bottom: 2.5px solid #222; margin-bottom: 12px; }
        .lh-logo { width: 58px; height: 58px; flex-shrink: 0; }
        .lh-logo img { width: 100%; height: 100%; object-fit: contain; }
        .lh-info { flex: 1; }
        .lh-company { font-size: 15pt; font-weight: 800; color: #111; letter-spacing: 1px; text-transform: uppercase; }
        .lh-company-cn { font-size: 9pt; color: #666; margin-top: 1px; }
        .lh-address { font-size: 6.5pt; color: #888; margin-top: 3px; line-height: 1.4; }

        .doc-title { text-align: center; margin-bottom: 12px; }
        .doc-title h1 { font-size: 12pt; font-weight: 700; color: #111; text-transform: uppercase; letter-spacing: 2.5px; border-bottom: 2px solid #333; display: inline-block; padding-bottom: 3px; }
        .doc-title .title-sub { font-size: 8pt; color: #888; margin-top: 3px; }

        .doc-meta { margin-bottom: 12px; }
        .doc-meta table { border-collapse: collapse; }
        .doc-meta td { padding: 2px 0; vertical-align: top; font-size: 7.5pt; }
        .meta-label { font-weight: 600; color: #444; width: 140px; }
        .meta-sep { width: 14px; text-align: center; color: #999; }
        .meta-val { color: #222; }

        .badge { display: inline-block; padding: 1px 10px; border-radius: 3px; font-size: 7pt; font-weight: 700; }
        .badge-final { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .badge-draft { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }

        /* Header tabel berulang tiap halaman + baris tak terpotong antar-halaman */
        .items-table { width: 100%; border-collapse: collapse; font-size: 6.5pt; margin-bottom: 14px; }
        .items-table thead { display: table-header-group; }
        .items-table thead th { padding: 5px 4px; text-align: center; font-weight: 700; font-size: 6.5pt; border: 1px solid #bbb; white-space: nowrap; vertical-align: middle; }
        .items-table thead th .th-sub { display: block; font-size: 5.5pt; font-weight: 400; color: rgba(255,255,255,0.5); margin-top: 1px; }
        .items-table thead th.th-l { text-align: left; }
        .items-table tbody tr { border-bottom: 1px solid #ddd; page-break-inside: avoid; break-inside: avoid; }
        .items-table tbody tr:nth-child(even) { background: #fafafa; }
        /* Paksa pindah halaman SEBELUM item ke-4 → halaman 1 berisi tepat 3 item (mode landscape >3 item) */
        .items-table tbody tr.break-before { page-break-before: always; break-before: page; }
        .items-table tbody td { padding: 4px 4px; text-align: center; vertical-align: middle; border: 1px solid #ddd; color: #333; font-size: 6.5pt; word-break: break-word; }
        .items-table tbody td.td-l { text-align: left; }
        .items-table tbody td.td-r { text-align: right; }

        /* Lebar kolom tetap (dipakai <colgroup>) — identik di semua halaman saat landscape */
        .col-no{ width:3%; } .col-photo{ width:14%; } .col-name{ width:13%; }
        .col-qty{ width:4%; } .col-uom{ width:4%; } .col-curr{ width:5%; }
        .col-price{ width:6%; } .col-supplier{ width:11%; } .col-note{ width:15%; }

        .item-no { display: inline-flex; align-items: center; justify-content: center; width: 17px; height: 17px; background: #444; color: #fff; border-radius: 50%; font-size: 6.5pt; font-weight: 700; }
        .photo-cell { text-align: center; }
        .photo-cell img { width: 38px; height: 38px; object-fit: cover; border-radius: 3px; border: 1px solid #ccc; display: block; margin: 0 auto; }
        .no-photo-box { width: 38px; height: 38px; background: #f5f5f5; border-radius: 3px; border: 1px dashed #ccc; display: flex; align-items: center; justify-content: center; margin: 0 auto; font-size: 5pt; color: #bbb; text-align: center; line-height: 1.2; }
        .multi-photo { display: flex; flex-wrap: wrap; gap: 2px; justify-content: center; }
        .multi-photo img { width: 30px; height: 30px; object-fit: cover; border-radius: 2px; border: 1px solid #ccc; }
        .cur-badge { display: inline-block; border-radius: 2px; padding: 1px 5px; font-size: 6pt; font-weight: 700; background: #f0f0f0; color: #333; border: 1px solid #ccc; }
        .price { font-weight: 700; color: #111; }

        /* ══════════════════════════════════════════════════════════
           MODE LANDSCAPE
           - .ls          : dokumen ≤3 item → semua + ttd di 1 halaman. Gambar 105px.
           - .ls-big      : dokumen >3 item → halaman 1 dipaksa tepat 3 item, sisanya
                            mengalir se-cukupnya kertas. Gambar 130px (lebih besar,
                            karena hal.1 tak perlu ttd & hal.2+ tak ada kop).
           ══════════════════════════════════════════════════════════ */
        body.ls .items-table { table-layout: fixed; }         /* kolom konsisten antar-halaman */
        /* Rapatkan elemen di landscape agar item + ttd + footer muat */
        body.ls .letterhead { padding-bottom: 6px; margin-bottom: 8px; }
        body.ls .lh-logo { width: 48px; height: 48px; }
        body.ls .doc-title { margin-bottom: 8px; }
        body.ls .doc-meta { margin-bottom: 8px; }
        body.ls .items-table { margin-bottom: 8px; }
        body.ls .sig-section { margin-top: 8px; }
        body.ls .sig-space { height: 34px; }
        body.ls .doc-footer { margin-top: 6px; }

        .items-table-ls thead th { font-size: 8pt; padding: 6px 4px; }
        .items-table-ls tbody td { font-size: 8pt; padding: 5px 4px; }
        .items-table-ls .item-no { width: 22px; height: 22px; font-size: 8.5pt; }
        .items-table-ls .cur-badge { font-size: 7.5pt; padding: 1px 6px; }
        .items-table-ls .price { font-size: 8pt; }

        /* ── Gambar landscape STANDAR (≤3 item) : 105px ── */
        .items-table-ls .photo-cell img { width: 105px; height: 105px; }
        .items-table-ls .no-photo-box   { width: 105px; height: 105px; font-size: 8pt; }
        .items-table-ls .multi-photo img { width: 54px; height: 54px; }

        /* ── Gambar landscape BESAR (>3 item) : 130px — override rule di atas ── */
        .items-table-ls-big .photo-cell img { width: 130px; height: 130px; }
        .items-table-ls-big .no-photo-box   { width: 130px; height: 130px; }
        .items-table-ls-big .multi-photo img { width: 64px; height: 64px; }

        .sig-section { margin-top: 20px; display: flex; justify-content: space-between; align-items: flex-start; }
        .sig-block { text-align: center; min-width: 140px; page-break-inside: avoid; break-inside: avoid; }
        .sig-role { font-size: 7.5pt; font-weight: 700; color: #333; }
        .sig-role-sub { font-size: 6pt; color: #aaa; margin-top: 1px; }
        .sig-space { height: 55px; }
        .sig-line { border-bottom: 1px solid #333; margin-bottom: 3px; }
        .sig-name { font-size: 6.5pt; color: #888; }

        .doc-footer { margin-top: 14px; border-top: 1px solid #ddd; padding-top: 6px; display: flex; justify-content: space-between; align-items: center; }
        .footer-left { font-size: 6pt; color: #bbb; font-style: italic; }
        .footer-right { font-size: 6pt; color: #bbb; text-align: right; }

        @media print { body { -webkit-print-color-adjust: exact; print-color-adjust: exact; } .no-print { display: none !important; } }
        @media screen { body { background: #e8e8e8; padding: 24px; } .paper { background: #fff; max-width: {{ $isLandscape ? '297mm' : '210mm' }}; margin: 0 auto; padding: 10mm 12mm; box-shadow: 0 6px 32px rgba(0,0,0,.15); border-radius: 4px; } }
    </style>
</head>
<body class="{{ $isLandscape ? 'ls' : '' }}">
@include('components._print_actions')

@include('components._print_orientation')

<div class="paper">

    {{-- LETTERHEAD sengaja TIDAK dicetak: dokumen rantai PI → sebelum PO dipakai internal
         purchasing, jadi langsung ke judul. Kop hanya muncul di PO Eksternal dan turunannya
         (lihat App\Helpers\DocType). --}}

    <div class="doc-title">
        {{-- <h1>Purchase Information Final</h1> --}}
        <h1>{{ __('labels.purchase_information_final') }}</h1>
    </div>

    @php $status = $Header->STATUS ?? '-'; @endphp
    <div class="doc-meta">
        <table>
            <tr><td class="meta-label">{{ __('labels.doc_no') }}</td><td class="meta-sep">:</td><td class="meta-val"><strong>{{ $Header->CODE ?? '-' }}</strong></td></tr>
            <tr><td class="meta-label">{{ __('labels.transdate_rpi_final') }}</td><td class="meta-sep">:</td><td class="meta-val">{{ isset($Header->TransDate) ? \Carbon\Carbon::parse($Header->TransDate)->format('d M Y') : '-' }}</td></tr>
            <tr><td class="meta-label">{{ __('labels.id') }}</td><td class="meta-sep">:</td><td class="meta-val">{{ $Header->idRPIF ?? '-' }}</td></tr>
            <tr><td class="meta-label">{{ __('labels.remarks') }}</td><td class="meta-sep">:</td><td class="meta-val">{{ $Header->Remarks ?? '-' }}</td></tr>
        </table>
        {{-- <table>
            <tr><td class="meta-label">Ref. No · 参考号</td><td class="meta-sep">:</td><td class="meta-val"><strong>{{ $Header->CODE ?? '-' }}</strong></td></tr>
            <tr><td class="meta-label">Date · 日期</td><td class="meta-sep">:</td><td class="meta-val">{{ isset($Header->TransDate) ? \Carbon\Carbon::parse($Header->TransDate)->format('d M Y') : '-' }}</td></tr>
            <tr><td class="meta-label">Document ID · 单据号</td><td class="meta-sep">:</td><td class="meta-val">{{ $Header->idRPIF ?? '-' }}</td></tr>
            <tr><td class="meta-label">Remarks · 备注</td><td class="meta-sep">:</td><td class="meta-val">{{ $Header->Remarks ?? '-' }}</td></tr>
        </table> --}}
    </div>

    @php
        $isPriv    = in_array(session('LevelUser'), ['Superuser', 'Supplier']);
        $totalItem = count($items);
        $manyItems = $isLandscape && $totalItem > 3;   // aktifkan mode "hal.1 = 3 item + gambar besar"
    @endphp
    <table class="items-table {{ $isLandscape ? 'items-table-ls' : '' }} {{ $manyItems ? 'items-table-ls-big' : '' }}">
        <colgroup>
            <col class="col-no">
            <col class="col-photo">
            <col class="col-photo">
            <col class="col-name">
            <col class="col-name">
            <col class="col-qty">
            <col class="col-uom">
            <col class="col-curr">
            <col class="col-price">
            @if($isPriv)<col class="col-supplier">@endif
            <col class="col-note">
        </colgroup>
        <thead>
            <tr>
                <th>{{ __('labels.no') }}</th>
                <th class="photo-cell">{{ __('labels.photo_rpi') }}</th>
                <th class="photo-cell">{{ __('labels.photo_supplier') }}</th>
                <th class="th-l">{{ __('labels.product') }}</th>
                <th class="th-l">{{ __('labels.product_chinese_name') }}</th>
                <th>{{ __('labels.qty') }}</th>
                <th>{{ __('labels.uom') }}</th>
                <th>{{ __('labels.cur') }}</th>
                <th>{{ __('labels.price') }}</th>
                @if ($isPriv)
                    <th class="th-l">{{ __('labels.supplier') }}</th>
                @endif
                <th class="th-l">{{ __('labels.note') }}</th>
            </tr>
            {{-- <tr>
                <th>No.</th>
                <th class="photo-cell">Photo PI<span class="th-sub">采购图片</span></th>
                <th class="photo-cell">Photo Sup.<span class="th-sub">供应商图片</span></th>
                <th class="th-l">Product<span class="th-sub">产品名称</span></th>
                <th class="th-l">Chinese Name<span class="th-sub">中文名称</span></th>
                <th>Qty<span class="th-sub">数量</span></th>
                <th>UOM<span class="th-sub">单位</span></th>
                <th>Cur.<span class="th-sub">货币</span></th>
                <th>Unit Price<span class="th-sub">单价</span></th>
                @if ($isPriv)
                    <th class="th-l">Supplier<span class="th-sub">供应商</span></th>
                @endif
                <th class="th-l">Note<span class="th-sub">说明</span></th>
            </tr> --}}
        </thead>
        <tbody>
            @foreach($items as $item)
            @php
                $chinesePhotos = json_decode($item->PhotoChinese ?? '[]', true);
                if (!is_array($chinesePhotos)) $chinesePhotos = $item->PhotoChinese ? [$item->PhotoChinese] : [];
                // Item ke-4 memicu pindah halaman → halaman 1 berisi tepat 3 item
                $breakClass = ($manyItems && $loop->iteration === 4) ? 'break-before' : '';
            @endphp
            <tr class="{{ $breakClass }}">
                <td><span class="item-no">{{ $item->Ordinal }}</span></td>
                <td class="photo-cell">
                    @if(!empty($item->PhotoPI))
                        <img src="{{ asset('upload/PurchaseInquiry/Photo/' . $item->PhotoPI) }}" onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                    @else
                        <div class="no-photo-box">No Photo</div>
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
                        <div class="no-photo-box">No Photo</div>
                    @endif
                </td>
                <td class="td-l" style="font-weight:600;">{{ $item->Product ?? '-' }}</td>
                <td class="td-l" style="color:#666;">{{ $item->ProductChinese ?? '-' }}</td>
                <td>{{ \App\Helpers\NumberParser::fmt($item->Qty) }}</td>
                <td>{{ $item->Unit ?? '-' }}</td>
                <td><span class="cur-badge">{{ $item->Currency ?? '-' }}</span></td>
                <td class="td-r"><span class="price">{{ \App\Helpers\NumberParser::fmt($item->Price) }}</span></td>
                @if ($isPriv)
                    <td class="td-l" style="font-size:6pt;color:#555;">{{ $item->Supplier ?? '-' }}</td>
                @endif
                <td class="td-l" style="font-size:6pt;color:#888;">{{ $item->Note ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="sig-section">
        <div class="sig-block">
            <div class="sig-role">{{ __('labels.approved_by') }}</div>
            {{-- <div class="sig-role">Approved By</div>
            <div class="sig-role-sub">批准人</div> --}}
            <div class="sig-space"></div>
            <div class="sig-line"></div>
            {{-- <div class="sig-name">( ________________________ )</div> --}}
        </div>
        {{-- <div class="sig-block"><div class="sig-role">Reviewed By</div><div class="sig-role-sub">审核人</div><div class="sig-space"></div><div class="sig-line"></div><div class="sig-name">( ________________________ )</div></div> --}}
        <div class="sig-block">
            <div class="sig-role">{{ __('labels.prepared_by') }}</div>
            {{-- <div class="sig-role">Prepared By</div>
            <div class="sig-role-sub">制单人</div> --}}
            <div class="sig-space"></div>
            <div class="sig-line"></div>
            {{-- <div class="sig-name">( ________________________ )</div> --}}
        </div>
    </div>

    <div class="doc-footer">
        {{-- <div class="footer-left">This document is system-generated · 本单据由系统自动生成</div> --}}
        <div class="footer-right">Printed: {{ now()->format('d M Y, H:i') }} WIB · {{ $Header->CODE ?? '' }}</div>
    </div>

</div>
</body>
</html>