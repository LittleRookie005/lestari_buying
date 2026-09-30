<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('labels.technician_request') }} - {{ $Header->SW ?? '' }}</title>
    <style>
        * { box-sizing:border-box; margin:0; padding:0; }

        @page { size:A4 portrait; margin:8mm 10mm; }

        body {
            font-family:'Segoe UI',Tahoma,Arial,sans-serif;
            font-size:8pt; color:#222; background:#fff; line-height:1.4;
        }

        /* ══ KOP SURAT ══ */
        .kop-surat { display:flex; align-items:center; gap:12px; padding-bottom:8px; border-bottom:3px double #222; margin-bottom:10px; }
        .kop-logo { width:55px; height:55px; flex-shrink:0; }
        .kop-logo img { width:100%; height:100%; object-fit:contain; }
        .kop-text { flex:1; }
        .kop-company { font-size:14pt; font-weight:800; color:#111; letter-spacing:.8px; text-transform:uppercase; }
        .kop-company-cn { font-size:9pt; color:#555; margin-top:1px; }

        /* ══ JUDUL ══ */
        .surat-title { text-align:center; margin-bottom:12px; }
        .surat-title h1 { font-size:11pt; font-weight:700; color:#111; text-transform:uppercase; letter-spacing:2px; text-decoration:underline; text-underline-offset:3px; }
        .surat-title .title-cn { font-size:8pt; color:#777; margin-top:2px; }

        /* ══ META ══ */
        .meta-grid { display:grid; grid-template-columns:1fr 1fr; border:1px solid #ccc; border-radius:3px; margin-bottom:12px; font-size:7.5pt; }
        .meta-row { display:flex; border-bottom:1px solid #eee; min-height:22px; }
        .meta-row.full { grid-column:span 2; }
        .meta-label { width:110px; flex-shrink:0; padding:4px 8px; font-weight:600; color:#333; background:#f9f9f9; border-right:1px solid #eee; font-size:7pt; }
        .meta-value { flex:1; padding:4px 8px; color:#222; font-size:7.5pt; word-break:break-word; }
        .meta-grid > .meta-row:nth-child(odd):not(.full) { border-right:1px solid #ccc; }

        /* ══ ITEMS — dipadatkan agar muat A4 portrait ══ */
        .items-table { width:100%; border-collapse:collapse; font-size:7pt; margin-bottom:12px; table-layout:fixed; }
        .items-table thead th { background:#f2f2f2; border:1px solid #ccc; padding:4px 4px; font-size:6.5pt; font-weight:700; text-transform:uppercase; letter-spacing:.2px; text-align:center; }
        .items-table tbody td { border:1px solid #ddd; padding:4px 4px; vertical-align:top; word-break:break-word; }
        .items-table tbody tr:nth-child(even) { background:#fbfbfb; }
        .items-table tbody tr { page-break-inside:avoid; }
        .td-c { text-align:center; }
        .machine-cn { font-size:6pt; color:#777; }
        .lang-chip { display:inline-block; font-size:6pt; font-weight:700; padding:1px 4px; border-radius:3px; border:1px solid #ccc; white-space:nowrap; }

        /* ══ TANDA TANGAN ══ */
        .signature-section { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; margin-top:24px; page-break-inside:avoid; }
        .sign-box { text-align:center; font-size:7.5pt; }
        .sign-title { font-weight:600; margin-bottom:46px; }
        .sign-line { border-top:1px solid #333; padding-top:3px; color:#555; }

        /* ══ FOOTER ══ */
        .doc-footer { margin-top:12px; border-top:1px solid #ddd; padding-top:5px; display:flex; justify-content:space-between; align-items:center; }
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
@include('components._print_actions')
@include('components._print_orientation')
<div class="paper">

    {{-- ══ KOP SURAT ══
         Ikut tipe PO induknya: Internal (Type='Y') dicetak TANPA kop perusahaan. --}}
    @unless($isInternal ?? false)
    <div class="kop-surat">
        <div class="kop-logo"><img src="{!! asset('assets/images/' . session('Logo')) !!}" alt="Logo"></div>
        <div class="kop-text">
            <div class="kop-company">PT. Lestari Mulia Sentosa</div>
            <div class="kop-company-cn">乐达利有限公司</div>
        </div>
    </div>
    @endunless

    {{-- ══ JUDUL ══ --}}
    <div class="surat-title">
        <h1>{{ __('labels.technician_request') }}</h1>
        <div class="title-cn">技术员申请</div>
    </div>

    {{-- ══ META ══ --}}
    <div class="meta-grid">
        <div class="meta-row">
            <div class="meta-label">{{ __('labels.technician_request_code') }}</div>
            <div class="meta-value"><strong>{{ $Header->SW ?? '-' }}</strong></div>
        </div>
        <div class="meta-row">
            <div class="meta-label">{{ __('labels.code_po') }}</div>
            <div class="meta-value"><strong>{{ $Header->CodePO ?? '-' }}</strong></div>
        </div>

        <div class="meta-row">
            <div class="meta-label">{{ __('labels.transdate') }}</div>
            <div class="meta-value">{{ $Header->TransDate ? \Carbon\Carbon::parse($Header->TransDate)->format('d M Y') : '-' }}</div>
        </div>
        <div class="meta-row">
            <div class="meta-label">{{ __('labels.supplier') }}</div>
            <div class="meta-value">{{ $Header->Supplier ?? '-' }}</div>
        </div>

        <div class="meta-row">
            <div class="meta-label">{{ __('labels.po_date') }}</div>
            <div class="meta-value">{{ $Header->PODate ? \Carbon\Carbon::parse($Header->PODate)->format('d M Y') : '-' }}</div>
        </div>
        <div class="meta-row">
            <div class="meta-label">{{ __('labels.delivery_date') }}</div>
            <div class="meta-value">{{ $Header->DeliveryDate ? \Carbon\Carbon::parse($Header->DeliveryDate)->format('d M Y') : '-' }}</div>
        </div>

        @if(!empty($Header->Remarks))
        <div class="meta-row full">
            <div class="meta-label">{{ __('labels.remarks') }}</div>
            <div class="meta-value">{{ $Header->Remarks }}</div>
        </div>
        @endif
    </div>

    {{-- ══ TABEL TEKNISI ══ --}}
    <table class="items-table">
        <colgroup>
            <col style="width:4%">
            <col style="width:16%">
            <col style="width:14%">
            <col style="width:20%">
            <col style="width:8%">
            <col style="width:10%">
            <col style="width:11%">
            <col style="width:7%">
            <col style="width:10%">
        </colgroup>
        <thead>
            <tr>
                <th>{{ __('labels.no') }}</th>
                <th>{{ __('labels.technician_name') }}</th>
                <th>{{ __('labels.technician_type') }}</th>
                <th>{{ __('labels.machine') }}</th>
                <th>{{ __('labels.experience_years') }}</th>
                <th>{{ __('labels.language') }}</th>
                <th>{{ __('labels.est_arrival') }}</th>
                <th>{{ __('labels.est_duration') }}</th>
                <th>{{ __('labels.note') }}</th>
            </tr>
        </thead>
        <tbody>
            @php
                $langMap = [
                    'EN'   => __('labels.lang_english'),
                    'ZH'   => __('labels.lang_mandarin'),
                    'BOTH' => __('labels.lang_both'),
                ];
            @endphp
            @forelse($items as $idx => $t)
            <tr>
                <td class="td-c">{{ $idx + 1 }}</td>
                <td><strong>{{ $t->TechnicianName ?: '-' }}</strong></td>
                <td>{{ $t->TechnicianType ?: '-' }}</td>
                <td>
                    {{ $t->Machine ?: '-' }}
                    @if(!empty($t->MachineChinese))
                        <div class="machine-cn">{{ $t->MachineChinese }}</div>
                    @endif
                </td>
                <td class="td-c">{{ $t->Experience !== null ? $t->Experience . ' ' . __('labels.years') : '-' }}</td>
                <td class="td-c"><span class="lang-chip">{{ $langMap[$t->Language] ?? $t->Language }}</span></td>
                <td class="td-c">{{ $t->EstArrival ? \Carbon\Carbon::parse($t->EstArrival)->format('d M Y') : '-' }}</td>
                <td class="td-c">{{ $t->EstDuration !== null ? $t->EstDuration . ' ' . __('labels.days') : '-' }}</td>
                <td>{{ $t->Note ?: '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="9" class="td-c" style="padding:14px;color:#999;">{{ __('messages.trq_no_technician') }}</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- ══ TANDA TANGAN ══ --}}
    <div class="signature-section">
        <div class="sign-box">
            <div class="sign-title">{{ __('labels.prepared_by') }}</div>
            <div class="sign-line">{{ $Header->UserName ?? '' }}</div>
        </div>
        <div class="sign-box">
            <div class="sign-title">{{ __('labels.supplier') }}</div>
            <div class="sign-line">{{ $Header->Supplier ?? '' }}</div>
        </div>
        <div class="sign-box">
            <div class="sign-title">{{ __('labels.approved_by') }}</div>
            <div class="sign-line">&nbsp;</div>
        </div>
    </div>

    {{-- ══ FOOTER ══ --}}
    <div class="doc-footer">
        <div class="footer-note"></div>
        <div class="footer-print">
            Printed: {{ now()->format('d M Y, H:i') }} WIB · {{ $Header->SW ?? '' }}
        </div>
    </div>

</div>
</body>
</html>
