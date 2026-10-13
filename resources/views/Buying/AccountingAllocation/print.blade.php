{{-- print.blade.php — Accounting Allocation --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('labels.accounting_allocation') }} - {{ $Header->Code ?? '' }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        @page { size: A4 portrait; margin: 8mm 10mm; }
        body { font-family: 'Segoe UI', Tahoma, Arial, sans-serif; font-size: 8pt; color: #222; background: #fff; line-height: 1.4; }

        /* ══ TITLE ══ */
        .doc-title { text-align: center; margin-bottom: 12px; }
        .doc-title h1 {
            font-size: 12pt; font-weight: 700; color: #111;
            text-transform: uppercase; letter-spacing: 2.5px;
            border-bottom: 2px solid #333; display: inline-block; padding-bottom: 3px;
        }

        /* ══ META — two-column grid ══ */
        .doc-meta { margin-bottom: 12px; }
        .meta-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 0 24px;
            border: 1px solid #ddd; border-radius: 4px; overflow: hidden;
        }
        .meta-row {
            display: flex; align-items: baseline; padding: 4px 10px;
            border-bottom: 1px solid #eee; background: #fff;
        }
        .meta-label {
            font-weight: 600; color: #555; width: 120px; flex-shrink: 0;
            font-size: 7pt; text-transform: uppercase; letter-spacing: .3px;
        }
        .meta-sep { width: 10px; text-align: center; color: #ccc; flex-shrink: 0; }
        .meta-val { color: #222; font-size: 7.5pt; flex: 1; }
        .meta-val strong { color: #111; font-weight: 700; }
        .meta-remarks {
            grid-column: span 2; display: flex; align-items: baseline;
            padding: 4px 10px; border-bottom: none; background: #fff;
        }

        /* ══ ITEMS TABLE ══ */
        .items-table { width: 100%; border-collapse: collapse; font-size: 6.5pt; margin-bottom: 14px; }
        .items-table thead th {
            padding: 5px 4px; text-align: center; font-weight: 700;
            font-size: 6.5pt; border: 1px solid #bbb;
            white-space: nowrap; vertical-align: middle;
        }
        .items-table thead th.th-l { text-align: left; }
        .items-table tbody tr { border-bottom: 1px solid #ddd; }
        .items-table tbody tr:nth-child(even) { background: #fafafa; }
        .items-table tbody td {
            padding: 4px 4px; text-align: center; vertical-align: middle;
            border: 1px solid #ddd; color: #333; font-size: 6.5pt;
        }
        .items-table tbody td.td-l { text-align: left; }
        .items-table tbody td.td-r { text-align: right; }
        .items-table tfoot td {
            padding: 4px 4px; text-align: center; font-weight: 700;
            border: 1px solid #bbb; font-size: 6.5pt; color: #111;
        }
        .items-table tfoot td.td-r { text-align: right; }

        .item-no {
            display: inline-flex; align-items: center; justify-content: center;
            width: 17px; height: 17px; background: #444; color: #fff;
            border-radius: 50%; font-size: 6.5pt; font-weight: 700;
        }
        .qty { font-weight: 700; color: #111; }
        .price { font-weight: 700; color: #111; }
        .rem-ok   { font-weight: 700; color: #1f9254; }
        .rem-warn { font-weight: 700; color: #e08600; }

        /* ══ SIGNATURE ══ */
        .sig-section { margin-top: 20px; display: flex; justify-content: space-between; align-items: flex-start; }
        .sig-block { text-align: center; min-width: 140px; }
        .sig-role { font-size: 7.5pt; font-weight: 700; color: #333; }
        .sig-space { height: 55px; }
        .sig-line { border-bottom: 1px solid #333; margin-bottom: 3px; }

        /* ══ FOOTER ══ */
        .doc-footer {
            margin-top: 14px; border-top: 1px solid #ddd; padding-top: 6px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .footer-left { font-size: 6pt; color: #bbb; font-style: italic; }
        .footer-right { font-size: 6pt; color: #bbb; text-align: right; }

        @media print { body { -webkit-print-color-adjust: exact; print-color-adjust: exact; } }
        @media screen {
            body { background: #e8e8e8; padding: 24px; }
            .paper { background: #fff; max-width: 210mm; margin: 0 auto; padding: 10mm 12mm; box-shadow: 0 6px 32px rgba(0,0,0,.15); border-radius: 4px; }
        }
    </style>
</head>
<body>
@include('components._print_actions')
@include('components._print_orientation')
<div class="paper">

    {{-- ── LETTERHEAD sengaja TIDAK dicetak: dokumen internal sebelum PO (lihat App\Helpers\DocType). ── --}}

    {{-- ── TITLE ── --}}
    <div class="doc-title">
        <h1>{{ __('labels.accounting_allocation') }}</h1>
    </div>

    @php
        $statusLabel = [
            'Submitted' => __('labels.badge_submitted'),
            'Draft'     => __('labels.badge_draft'),
            'Belum'     => __('labels.alloc_not_yet'),
        ][$Header->AllocStatus] ?? '-';

        $totQty = $totInt = $totExt = 0;
    @endphp

    {{-- ── META (two-column grid) ── --}}
    <div class="doc-meta">
        <div class="meta-grid">
            <div class="meta-row">
                <span class="meta-label">{{ __('labels.ref_quo') }}</span>
                <span class="meta-sep">:</span>
                <span class="meta-val"><strong>{{ $Header->Code ?? '-' }}</strong></span>
            </div>
            <div class="meta-row">
                <span class="meta-label">{{ __('labels.transdate_quot') }}</span>
                <span class="meta-sep">:</span>
                <span class="meta-val">{{ isset($Header->TransDate) ? \Carbon\Carbon::parse($Header->TransDate)->format('d M Y') : '-' }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">{{ __('labels.status') }}</span>
                <span class="meta-sep">:</span>
                <span class="meta-val"><strong>{{ $statusLabel }}</strong></span>
            </div>
            <div class="meta-row">
                <span class="meta-label">{{ __('labels.remarks') }}</span>
                <span class="meta-sep">:</span>
                <span class="meta-val">{{ $Header->Remarks !== '' ? $Header->Remarks : '-' }}</span>
            </div>
        </div>
    </div>

    {{-- ── ITEMS TABLE ── --}}
    <table class="items-table">
        <thead>
            <tr>
                <th style="width:3%">{{ __('labels.no') }}</th>
                <th class="th-l" style="min-width:90px;">{{ __('labels.product') }}</th>
                <th class="th-l" style="min-width:80px;">{{ __('labels.chinese') }}</th>
                <th style="width:7%">{{ __('labels.qty') }}</th>
                <th style="width:5%">{{ __('labels.uom') }}</th>
                <th style="width:9%">{{ __('labels.price') }}</th>
                <th style="width:9%">{{ __('labels.internal') }}</th>
                <th style="width:9%">{{ __('labels.external') }}</th>
                <th style="width:8%">{{ __('labels.remaining') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
            @php
                $rem = (int) $item->Qty - (int) $item->QtyInternal - (int) $item->QtyExternal;
                $totQty += (int) $item->Qty;
                $totInt += (int) $item->QtyInternal;
                $totExt += (int) $item->QtyExternal;
            @endphp
            <tr>
                <td><span class="item-no">{{ $loop->iteration }}</span></td>
                <td class="td-l" style="font-weight:600;">{{ $item->Product ?? '-' }}</td>
                <td class="td-l" style="color:#666;">{{ $item->ProductChinese ?? '-' }}</td>
                <td><span class="qty">{{ \App\Helpers\NumberParser::fmt($item->Qty) }}</span></td>
                <td>{{ $item->UnitSW ?? '-' }}</td>
                <td class="td-r"><span class="price">{{ \App\Helpers\NumberParser::fmt($item->Price) }}</span></td>
                <td>{{ \App\Helpers\NumberParser::fmt($item->QtyInternal) }}</td>
                <td>{{ \App\Helpers\NumberParser::fmt($item->QtyExternal) }}</td>
                <td>
                    @if($rem === 0)
                        <span class="rem-ok">{{ __('labels.full') }}</span>
                    @else
                        <span class="rem-warn">{{ \App\Helpers\NumberParser::fmt($rem) }}</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="td-r">{{ __('labels.total') }}</td>
                <td>{{ \App\Helpers\NumberParser::fmt($totQty) }}</td>
                <td></td>
                <td></td>
                <td>{{ \App\Helpers\NumberParser::fmt($totInt) }}</td>
                <td>{{ \App\Helpers\NumberParser::fmt($totExt) }}</td>
                <td>{{ \App\Helpers\NumberParser::fmt($totQty - $totInt - $totExt) }}</td>
            </tr>
        </tfoot>
    </table>

    {{-- ── SIGNATURE ── --}}
    <div class="sig-section">
        <div class="sig-block">
            <div class="sig-role">{{ __('labels.approved_by') }}</div>
            <div class="sig-space"></div>
            <div class="sig-line"></div>
        </div>
        <div class="sig-block">
            <div class="sig-role">{{ __('labels.prepared_by') }}</div>
            <div class="sig-space"></div>
            <div class="sig-line"></div>
        </div>
    </div>

    {{-- ── FOOTER ── --}}
    <div class="doc-footer">
        <div class="footer-left">This document is system-generated · 本单据由系统自动生成</div>
        <div class="footer-right">
            Printed: {{ now()->format('d M Y, H:i') }} WIB ·
            {{ $Header->Code ?? '' }}
        </div>
    </div>

</div>
</body>
</html>
