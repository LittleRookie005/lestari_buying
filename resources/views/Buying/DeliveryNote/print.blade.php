<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('labels.delivery_note') }} - {{ $Header->SW ?? '' }}</title>

    <style>
        /* ── Reset & Base ── */
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 11px;
            color: #1a1a1a;
            background: #f0f0f0;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* ── Page container ── */
        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #fff;
            padding: 12mm 14mm 14mm 14mm;
            position: relative;
        }

        /* ── Header area ── */
        .doc-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #2c2738;
            padding-bottom: 10px;
            margin-bottom: 6px;
        }
        .doc-header-left { flex: 1; }
        .doc-header-right {
            text-align: right;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
        }
        .company-name {
            font-size: 18px;
            font-weight: 800;
            color: #2c2738;
            letter-spacing: .5px;
        }
        .company-info {
            font-size: 9px;
            color: #666;
            line-height: 1.5;
            margin-top: 2px;
        }

        /* ── Document title bar ── */
        .doc-title-bar {
            background: linear-gradient(135deg, #2c2738 0%, #3d3554 100%);
            color: #fff;
            padding: 8px 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        .doc-title {
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }
        .doc-title-cn {
            font-size: 11px;
            font-weight: 400;
            opacity: .8;
            margin-left: 8px;
        }
        .doc-code {
            font-size: 13px;
            font-weight: 700;
            font-family: 'Courier New', monospace;
            letter-spacing: 1px;
        }

        /* ── Info grid ── */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            margin-bottom: 14px;
            border: 1px solid #d0d0d0;
        }
        .info-block {
            padding: 6px 10px;
            border-bottom: 1px solid #e8e8e8;
        }
        .info-block:nth-child(odd) { border-right: 1px solid #e8e8e8; }
        .info-block:nth-last-child(-n+2) { border-bottom: none; }
        .info-label {
            font-size: 8px;
            font-weight: 700;
            color: #888;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 1px;
        }
        .info-label .cn { font-weight: 400; color: #aaa; margin-left: 4px; }
        .info-value {
            font-size: 11px;
            font-weight: 600;
            color: #2c2738;
        }
        .info-value.supplier {
            font-size: 12px;
            font-weight: 700;
        }

        /* ── Barcode & QR area ── */
        .barcode-area {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 2px;
        }
        .barcode-area canvas { display: block; }
        .barcode-area svg { display: block; }
        .scan-hint {
            font-size: 7px;
            color: #999;
            text-align: center;
            margin-top: 1px;
        }

        /* ── Items table ── */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            font-size: 10px;
        }
        .items-table thead tr {
            background: #2c2738;
            color: #fff;
        }
        .items-table thead th {
            padding: 6px 8px;
            font-size: 8.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            white-space: nowrap;
        }
        .items-table thead th.th-l { text-align: left; }
        .items-table thead th.th-c { text-align: center; }
        .items-table thead th.th-r { text-align: right; }
        .items-table tbody tr { border-bottom: 1px solid #e8e8e8; }
        .items-table tbody tr:nth-child(even) { background: #fafafa; }
        .items-table tbody td { padding: 5px 8px; vertical-align: top; }
        .items-table tbody td.td-c { text-align: center; }
        .items-table tbody td.td-r { text-align: right; }
        .item-no {
            width: 20px; height: 20px;
            background: #2c2738; color: #fff;
            border-radius: 50%; font-size: 9px; font-weight: 700;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .product-name { font-weight: 600; color: #2c2738; font-size: 10.5px; }
        .product-cn { font-size: 9px; color: #888; margin-top: 1px; }
        .ref-tag {
            font-size: 7.5px; font-weight: 700; padding: 1px 5px;
            border-radius: 3px; white-space: nowrap; display: inline-block;
        }
        .ref-pi { background: #d1fae5; color: #065f46; }
        .ref-po { background: #dbeafe; color: #1e40af; }
        .qty-val { font-weight: 700; font-size: 11px; color: #2c2738; }

        /* ── Summary row ── */
        .items-table tfoot tr {
            background: #f3f1ff;
            border-top: 2px solid #2c2738;
        }
        .items-table tfoot td {
            padding: 6px 8px;
            font-weight: 700;
            font-size: 10.5px;
        }

        /* ── Remarks ── */
        .remarks-box {
            border: 1px solid #d0d0d0;
            padding: 8px 10px;
            margin-bottom: 16px;
            min-height: 40px;
        }
        .remarks-label {
            font-size: 8px;
            font-weight: 700;
            color: #888;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-bottom: 3px;
        }
        .remarks-text { font-size: 10px; color: #333; line-height: 1.5; }

        /* ── Signature area ── */
        .sig-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 0;
            border: 1px solid #d0d0d0;
            margin-top: 20px;
        }
        .sig-box {
            padding: 10px 12px;
            text-align: center;
            border-right: 1px solid #d0d0d0;
            min-height: 90px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .sig-box:last-child { border-right: none; }
        .sig-title {
            font-size: 8.5px;
            font-weight: 700;
            color: #888;
            text-transform: uppercase;
            letter-spacing: .5px;
        }
        .sig-title .cn { font-weight: 400; color: #aaa; display: block; font-size: 8px; }
        .sig-line {
            border-bottom: 1px solid #ccc;
            margin: 0 16px;
            height: 1px;
        }
        .sig-name {
            font-size: 9px;
            color: #aaa;
            margin-top: 3px;
        }

        /* ── Footer ── */
        .doc-footer {
            position: absolute;
            bottom: 10mm;
            left: 14mm;
            right: 14mm;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            font-size: 8px;
            color: #aaa;
            border-top: 1px solid #e8e8e8;
            padding-top: 5px;
        }
        .footer-left { }
        .footer-right { text-align: right; }

        /* ── Print styles ── */
        @media print {
            body { background: #fff; }
            .page {
                margin: 0;
                padding: 10mm 12mm 12mm 12mm;
                width: 100%;
                min-height: auto;
                box-shadow: none;
            }
            .no-print { display: none !important; }
            @page {
                size: A4 portrait;
                margin: 0;
            }
        }

        /* ── Screen-only print button ── */
        /* .print-bar {
            position: fixed;
            top: 0; left: 0; right: 0;
            background: #2c2738;
            padding: 8px 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
            z-index: 9999;
            box-shadow: 0 2px 8px rgba(0,0,0,.2);
        }
        .print-bar button {
            padding: 6px 20px;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all .15s;
        }
        .btn-print { background: #7367f0; color: #fff; }
        .btn-print:hover { background: #5e50ee; }
        .btn-close-print { background: #fff; color: #2c2738; }
        .btn-close-print:hover { background: #f0f0f0; } */
    </style>
</head>
<body>

@include('components._print_actions')
@include('components._print_orientation')

<div class="page">

    {{-- ── Document Header ── --}}
    <div class="doc-header">
        <div class="doc-header-left">
            {{-- Surat jalan Internal dicetak tanpa nama perusahaan (QR tetap ditampilkan). --}}
            @unless($isInternal ?? false)
            <div class="company-name">{{ config('app.company_name', 'PT. Cinyie Jewellry Equipment Indonesia') }}</div>
            @endunless
            {{-- <div class="company-info">
                {{ config('app.company_address', 'Jl. Company Address No. 123, City, Country') }}<br>
                Tel: {{ config('app.company_phone', '+62-XXX-XXXX-XXXX') }}
                &nbsp;|&nbsp; Email: {{ config('app.company_email', 'info@company.com') }}
            </div> --}}
        </div>
        <div class="doc-header-right">
            <div class="barcode-area">
                {{-- QR Code (rendered by JS) --}}
                <div id="qrCode"></div>
                {{-- <div class="scan-hint">Scan to verify / 扫码验证</div> --}}
                {{-- Barcode --}}
                {{-- <svg id="barcode"></svg> --}}
            </div>
        </div>
    </div>

    {{-- ── Title Bar ── --}}
    <div class="doc-title-bar">
        <div>
            <span class="doc-title">{{ __('labels.delivery_note') }}</span>
        </div>
        <div class="doc-code">{{ $Header->SW ?? '-' }}</div>
    </div>

    {{-- ── Info Grid ── --}}
    <div class="info-grid">
        <div class="info-block">
            <div class="info-label">{{ __('labels.delivery_note_no') }}</div>
            <div class="info-value" style="font-family:'Courier New',monospace;letter-spacing:.5px;">{{ $Header->SW ?? '-' }}</div>
        </div>
        <div class="info-block">
            <div class="info-label">{{ __('labels.date') }}</div>
            <div class="info-value">{{ $Header->TransDate ? \Carbon\Carbon::parse($Header->TransDate)->format('d M Y') : '-' }}</div>
        </div>
        <div class="info-block">
            <div class="info-label">{{ __('labels.supplier') }}</div>
            <div class="info-value supplier">{{ $Header->Supplier ?? '-' }}</div>
        </div>
        {{-- <div class="info-block">
            <div class="info-label">{{ __('labels.status') }}</div>
            <div class="info-value">{{ $Header->Status ?? 'Draft' }}</div>
        </div> --}}
        <div class="info-block">
            <div class="info-label">{{ __('labels.delivery_address') }}</div>
            <div class="info-value">{{ $Header->DeliveryAddress ?: '-' }}</div>
        </div>
        {{-- <div class="info-block">
            <div class="info-label">{{ __('labels.received_by') }}</div>
            <div class="info-value">{{ $Header->ReceivedBy ?: '-' }}</div>
        </div> --}}
    </div>

    {{-- ── Items Table ── --}}
    <table class="items-table">
        <thead>
            <tr>
                <th class="th-c" style="width:30px;">{{ __('labels.no') }}</th>
                <th class="th-c" style="width:70px;">{{ __('labels.ref_pi') }}</th>
                <th class="th-c" style="width:65px;">{{ __('labels.ref_po') }}</th>
                <th class="th-l" style="min-width:140px;">{{ __('labels.product') }}</th>
                <th class="th-r" style="width:65px;">{{ __('labels.qty') }}</th>
                <th class="th-c" style="width:45px;">{{ __('labels.uom') }}</th>
                <th class="th-l" style="min-width:100px;">{{ __('labels.note') }}</th>
            </tr>
        </thead>
        <tbody>
            @php $totalQty = 0; @endphp
            @foreach($items as $item)
            @php $totalQty += $item->Qty; @endphp
            <tr>
                <td class="td-c"><span class="item-no">{{ $loop->iteration }}</span></td>
                <td class="td-c">
                    @if($item->SourceType === 'PI' && $item->PI_SW)
                        <span class="ref-tag ref-pi">{{ $item->PI_SW }}</span>
                        <div class="product-cn">{{ __('labels.ord') }} {{ $item->LinkOrd }}</div>
                    @else
                        <span style="color:#ccc;">-</span>
                    @endif
                </td>
                <td class="td-c">
                    @if($item->PO_SW)
                    <span class="ref-tag ref-po">{{ $item->PO_SW }}</span>
                    <div class="product-cn">{{ __('labels.ord') }} {{ $item->RefPO_Ord }}</div>
                    @else
                    <span style="color:#ccc;">-</span>
                    @endif
                </td>
                <td>
                    <div class="product-name">{{ $item->Product }}</div>
                    @if($item->ProductChinese)
                    <div class="product-cn">{{ $item->ProductChinese }}</div>
                    @endif
                </td>
                <td class="td-r">
                    <span class="qty-val">{{ \App\Helpers\NumberParser::fmt($item->Qty) }}</span>
                </td>
                <td class="td-c">{{ $item->UnitSW ?? '-' }}</td>
                <td>{{ $item->Note ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" style="text-align:right;">
                    {{ __('labels.total') }}
                </td>
                <td class="td-r" style="font-size:12px; color:#2c2738;">
                    {{ \App\Helpers\NumberParser::fmt($totalQty) }}
                </td>
                <td colspan="2">
                    <span style="font-size:9px;color:#888;">{{ count($items) }} {{ __('labels.items') }}</span>
                </td>
            </tr>
        </tfoot>
    </table>

    {{-- ── Remarks ── --}}
    <div class="remarks-box">
        <div class="remarks-label">{{ __('labels.remarks') }}</div>
        <div class="remarks-text">{{ $Header->Remarks ?: '-' }}</div>
    </div>

    {{-- ── Signature ── --}}
    <div class="sig-grid">
        <div class="sig-box">
            <div class="sig-title">
                {{ __('labels.created_by') }}
            </div>
            <div>
                <div class="sig-line"></div>
                <div class="sig-name">{{ $Header->UserName ?? session('UserEntry') ?? '_______________' }}</div>
            </div>
        </div>
        <div class="sig-box">
            <div class="sig-title">
                {{ __('labels.driver') }}
            </div>
            <div>
                <div class="sig-line"></div>
                <div class="sig-name">_______________</div>
            </div>
        </div>
        <div class="sig-box">
            <div class="sig-title">
                {{ __('labels.goods_recipient') }}
            </div>
            <div>
                <div class="sig-line"></div>
                <div class="sig-name">{{ $Header->ReceivedBy ?: '_______________' }}</div>
            </div>
        </div>
    </div>
    <br>
    {{-- ── Footer ── --}}
    <div class="doc-footer">
        <div class="footer-left">
            {{ __('labels.printed') }}: {{ now()->format('d M Y H:i') }}
            &nbsp;|&nbsp; {{ $Header->SW ?? '' }}
        </div>
        <div class="footer-right">
            {{ __('labels.page_x_of_y', ['current' => 1, 'total' => 1]) }} &nbsp;|&nbsp; {{ __('labels.computer_generated') }}
        </div>
    </div>

</div>

{{-- Barcode library --}}
<script src="{{ asset('assets/vendor/libs/qrcode/JsBarcode.all.min.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/qrcode/qrcode.min.js') }}"></script>
<script>    
    // ── Generate QR Code ──
    (function() {
        var url = {!! json_encode($verifyUrl ?? url('/Buying/DeliveryNote/verify/' . ($Header->SW ?? ''))) !!};
        
        var qr = qrcode(0, 'M');
        qr.addData(url);
        qr.make();

        var holder = document.getElementById('qrCode');
        holder.innerHTML = '';
        // Render QR sebagai gambar raster (data URL), BUKAN SVG:
        // html2canvas (Export PDF) tidak merender inline SVG -> QR jadi kosong di PDF.
        if (typeof qr.createDataURL === 'function') {
            var img = new Image();
            img.src = qr.createDataURL(4, 0);   // cellSize 4px, margin 0 -> tajam saat diperkecil
            img.width = 68;
            img.height = 68;
            img.alt = 'QR ' + url;
            img.style.display = 'block';
            holder.appendChild(img);
        } else {
            // Fallback (jika library tak punya createDataURL): tetap pakai SVG untuk print biasa.
            holder.innerHTML = qr.createSvgTag({ cellSize: 2.5, margin: 0, scalable: true });
            var svg = holder.querySelector('svg');
            if (svg) { svg.setAttribute('width', '68'); svg.setAttribute('height', '68'); }
        }
    })();

    // ── Generate Barcode ──
    // (function() {
    //     var code = {!! json_encode($Header->SW ?? 'SJ-00000') !!};
    //     JsBarcode("#barcode", code, {
    //         format: "CODE128",
    //         width: 1.3,
    //         height: 28,
    //         displayValue: true,
    //         fontSize: 9,
    //         font: "Courier New",
    //         textMargin: 2,
    //         margin: 0
    //     });
    // })();
</script>

</body>
</html>