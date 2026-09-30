<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="format-detection" content="telephone=no,date=no,address=no,email=no">
    <title>Purchase Order - {{ $data['code_po'] ?? '' }}</title>
    <style>
        * { box-sizing:border-box; margin:0; padding:0; }
        body,table,td,a { -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; }
        table,td { mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse; }
        img { border:0; outline:none; text-decoration:none; -ms-interpolation-mode:bicubic; display:block; }

        body { background:#f0f2f5; font-family:'Segoe UI',Arial,sans-serif; font-size:13px; color:#333; margin:0; padding:0; }

        /* Wrapper */
        .ew { width:100%; background:#f0f2f5; padding:24px 12px; }
        .ec { max-width:640px; margin:0 auto; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 2px 16px rgba(0,0,0,0.10); }

        /* Header */
        .eh { background:linear-gradient(135deg,#7c3aed 0%,#6d28d9 60%,#5b21b6 100%); padding:24px 28px 20px; }
        .eh .company { font-size:10px; color:rgba(255,255,255,0.6); letter-spacing:1.2px; text-transform:uppercase; margin-bottom:4px; }
        .eh h1 { font-size:20px; font-weight:700; color:#fff; margin-bottom:2px; }
        .eh .doc-no { font-size:11px; color:rgba(255,255,255,0.55); }
        .badge-po { display:inline-block; background:rgba(255,255,255,0.2); color:#fff; border:1px solid rgba(255,255,255,0.4); border-radius:20px; padding:3px 12px; font-size:10px; font-weight:700; letter-spacing:0.5px; float:right; margin-top:4px; }

        /* Meta */
        .em { background:#faf9ff; border-bottom:1px solid #ede9fe; padding:14px 24px; }
        .em-lbl { font-size:9px; font-weight:700; color:#a78bfa; text-transform:uppercase; letter-spacing:0.8px; padding-bottom:2px; display:block; }
        .em-val { font-size:12px; color:#1f2937; font-weight:600; }
        .em-val.muted { font-weight:400; color:#6b7280; font-size:11px; }
        .em-val.accent { color:#7c3aed; }
        .em-td { padding:5px 12px 5px 0; vertical-align:top; width:50%; }

        /* Section */
        .sec { padding:12px 24px 8px; font-size:9.5px; font-weight:700; color:#7c3aed; text-transform:uppercase; letter-spacing:1px; border-bottom:1px solid #ede9fe; }

        /* Item card */
        .item-card { padding:14px 24px; border-bottom:1px solid #f3f0ff; }
        .item-card:last-child { border-bottom:none; }
        .item-num { width:24px; height:24px; background:#7c3aed; color:#fff; border-radius:50%; text-align:center; line-height:24px; font-size:11px; font-weight:700; display:inline-block; margin-right:8px; vertical-align:middle; }
        .item-name { font-size:14px; font-weight:700; color:#1f2937; vertical-align:middle; }
        .item-chinese { font-size:11px; color:#9ca3af; margin:2px 0 0 32px; }

        /* Photo label */
        .photo-lbl { font-size:8px; font-weight:700; color:#a78bfa; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:4px; display:block; }

        /* Detail labels */
        .det-lbl { font-size:9px; color:#a78bfa; font-weight:700; text-transform:uppercase; letter-spacing:0.4px; display:block; margin-bottom:2px; }
        .det-val { font-size:11.5px; color:#1f2937; font-weight:500; }
        .det-val.price { color:#5b21b6; font-weight:700; font-size:13px; }
        .det-val.total { font-weight:700; font-size:13px; }
        .det-td { padding:4px 8px 4px 0; vertical-align:top; width:25%; }

        /* Currency badges */
        .bc { display:inline-block; border-radius:4px; padding:2px 8px; font-size:10px; font-weight:700; }
        .bc-rmb { background:#fee2e2; color:#991b1b; }
        .bc-usd { background:#dcfce7; color:#166534; }
        .bc-sgd { background:#dbeafe; color:#1e40af; }
        .bc-eur { background:#fef3c7; color:#92400e; }
        .bc-def { background:#ede9fe; color:#5b21b6; }

        /* Note box — kuning */
        .note-box { margin-top:8px; background:#fefce8; border:1px solid #fef08a; border-left:3px solid #eab308; border-radius:0 4px 4px 0; padding:7px 11px; font-size:11px; color:#713f12; }
        .note-lbl { font-size:9px; font-weight:700; color:#ca8a04; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:2px; }

        /* Grand total */
        .grand-total { background:#f3f0ff; padding:14px 24px; border-top:2px solid #ede9fe; }
        .gt-label { font-size:10px; font-weight:700; color:#a78bfa; text-transform:uppercase; letter-spacing:0.8px; margin-bottom:6px; }
        .gt-row { display:table; width:100%; }
        .gt-cur { display:table-cell; font-size:11px; color:#6d28d9; vertical-align:middle; }
        .gt-amt { display:table-cell; text-align:right; font-size:17px; font-weight:700; color:#5b21b6; vertical-align:middle; }

        /* Remarks */
        .rmk { margin:10px 24px; background:#faf9ff; border-left:3px solid #7c3aed; padding:8px 12px; border-radius:0 6px 6px 0; font-size:11px; color:#374151; }
        .rmk-lbl { font-size:9px; font-weight:700; color:#a78bfa; text-transform:uppercase; letter-spacing:0.8px; margin-bottom:3px; }

        /* Footer */
        .ef { background:#faf9ff; border-top:1px solid #ede9fe; padding:16px 24px; text-align:center; font-size:10px; color:#9ca3af; line-height:1.8; }
        .ef strong { color:#7c3aed; }

        /* Responsive */
        @media only screen and (max-width:520px) {
            .ew { padding:0 !important; }
            .ec { border-radius:0 !important; box-shadow:none !important; }
            .eh { padding:18px 16px 16px !important; }
            .em { padding:12px 16px !important; }
            .em-td { display:block !important; width:100% !important; padding-bottom:4px !important; }
            .sec { padding:10px 16px 7px !important; }
            .item-card { padding:12px 16px !important; }
            .det-td { display:block !important; width:100% !important; padding-bottom:6px !important; }
            .grand-total { padding:12px 16px !important; }
            .rmk { margin:8px 16px 2px !important; }
            .ef { padding:12px 16px !important; }
        }
    </style>
</head>
<body>
<div class="ew">
<div class="ec">

{{-- ══ HEADER ══ --}}
<div class="eh">
    <span class="badge-po">{{ strtoupper($data['status'] ?? 'DRAFT') }}</span>
    <div class="company">PT. Lestari Mulia Sentosa &nbsp;·&nbsp; Purchasing Dept.</div>
    <h1>Purchase Order</h1>
    <div class="doc-no">{{ $data['code_po'] ?? '-' }}</div>
</div>

{{-- META --}}
<div class="em">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td class="em-td">
                <span class="em-lbl">PO Date 日期</span>
                <span class="em-val">{{ isset($data['po_date']) ? \Carbon\Carbon::parse($data['po_date'])->format('d M Y') : '-' }}</span>
            </td>
            <td class="em-td">
                <span class="em-lbl">Delivery 交货</span>
                <span class="em-val accent">{{ isset($data['delivery_date']) ? \Carbon\Carbon::parse($data['delivery_date'])->format('d M Y') : '-' }}</span>
            </td>
        </tr>
        {{-- <tr>
            <td class="em-td">
                <span class="em-lbl">Ref. Quotation</span>
                <span class="em-val accent">{{ $data['code_quo'] ?? '-' }}</span>
            </td>
            <td class="em-td">
                <span class="em-lbl">Ref. PI</span>
                <span class="em-val accent">{{ $data['code_pi'] ?? '-' }}</span>
            </td>
        </tr> --}}
        <tr>
            <td class="em-td" colspan="2" style="width:100%;">
                <span class="em-lbl">Supplier 供应商</span>
                <span class="em-val">{{ $data['supplier'] ?? '-' }}</span>
            </td>
        </tr>
        <tr>
            <td class="em-td">
                <span class="em-lbl">Payment Terms 付款</span>
                <span class="em-val">{{ $data['payment_terms'] ?? '-' }}</span>
            </td>
            {{-- <td class="em-td">
                <span class="em-lbl">Shipping 运输</span>
                <span class="em-val">{{ $data['shipping_method'] ?? '-' }}</span>
            </td> --}}
        </tr>
        {{-- @if(!empty($data['shipping_address']))
        <tr>
            <td class="em-td" colspan="2" style="width:100%;">
                <span class="em-lbl">Ship To 收货地址</span>
                <span class="em-val muted">{{ $data['shipping_address'] }}</span>
            </td>
        </tr>
        @endif --}}
        <tr>
            <td class="em-td">
                <span class="em-lbl">Entry By</span>
                <span class="em-val" style="font-weight:400;">{{ $data['entry_by'] ?? '-' }}</span>
            </td>
            <td class="em-td">
                <span class="em-lbl">Entry Date</span>
                <span class="em-val" style="font-weight:400;">{{ $data['entry_date'] ?? '-' }}</span>
            </td>
        </tr>
    </table>
</div>

{{-- ══ REMARKS ══ --}}
@if(!empty($data['remarks']))
<div style="padding:10px 0 0;">
    <div class="rmk">
        <div class="rmk-lbl">Remarks 备注</div>
        {{ $data['remarks'] }}
    </div>
</div>
@endif

{{-- SECTION TITLE --}}
<div class="sec">
    &#128230; Item Details &nbsp;·&nbsp; 商品明细
    <span style="font-weight:400;color:#a78bfa;margin-left:6px;">{{ count($data['items'] ?? []) }} items</span>
</div>

{{-- ITEMS --}}
@php $grandTotal = []; @endphp

@foreach($data['items'] as $idx => $item)
@php
    $cur    = strtolower($item['currency'] ?? '');
    $curCls = match($cur) { 'rmb','cny'=>'bc-rmb','usd'=>'bc-usd','sgd'=>'bc-sgd','eur'=>'bc-eur',default=>'bc-def' };
    $curKey = strtoupper($item['currency'] ?? 'N/A');
    $total  = (float)($item['qty'] ?? 0) * (float)($item['price'] ?? 0);
    $grandTotal[$curKey] = ($grandTotal[$curKey] ?? 0) + $total;

    $supPhotos = json_decode($item['photo_supplier'] ?? '[]', true);
    if (!is_array($supPhotos)) {
        $supPhotos = !empty($item['photo_supplier']) ? [$item['photo_supplier']] : [];
    }
    $firstSup    = $supPhotos[0] ?? null;
    $hasPhotoPI  = !empty($item['photo_pi']);
    $hasPhotoSup = !empty($firstSup);

    $piPath  = $hasPhotoPI  ? public_path('upload/PurchaseInquiry/Photo/' . $item['photo_pi']) : null;
    $supPath = $hasPhotoSup ? public_path('upload/SupplierOffer/Photo/' . $firstSup)          : null;

    $piExists  = $piPath  && file_exists($piPath);
    $supExists = $supPath && file_exists($supPath);
@endphp
<div class="item-card">

    <div style="margin-bottom:3px;">
        <span class="item-num">{{ $idx + 1 }}</span>
        <span class="item-name">{{ $item['product'] ?? '-' }}</span>
    </div>
    <div class="item-chinese">{{ $item['product_chinese'] ?? '' }}</div>

    {{-- Photos --}}
    <table role="presentation" cellpadding="0" cellspacing="0" style="margin:10px 0 4px;">
        <tr>
            <td style="padding-right:12px;vertical-align:top;text-align:left;">
                <span class="photo-lbl">Photo PI</span>
                @if($piExists)
                    <img src="{{ $message->embed($piPath) }}"
                         width="64" height="64" alt="PI"
                         style="width:64px;height:64px;object-fit:cover;border-radius:6px;border:1px solid #e5e7eb;display:block;">
                @else
                    <table role="presentation" width="64" height="64">
                        <tr><td style="width:64px;height:64px;background:#f3f4f6;border-radius:6px;border:1px dashed #d1d5db;text-align:center;vertical-align:middle;font-size:8px;color:#9ca3af;line-height:1.4;">No<br>Photo</td></tr>
                    </table>
                @endif
            </td>
            <td style="vertical-align:top;text-align:left;">
                <span class="photo-lbl">Photo Supplier</span>
                @if($supExists)
                    <img src="{{ $message->embed($supPath) }}"
                         width="64" height="64" alt="Supplier"
                         style="width:64px;height:64px;object-fit:cover;border-radius:6px;border:1px solid #e5e7eb;display:block;">
                @else
                    <table role="presentation" width="64" height="64">
                        <tr><td style="width:64px;height:64px;background:#f3f4f6;border-radius:6px;border:1px dashed #d1d5db;text-align:center;vertical-align:middle;font-size:8px;color:#9ca3af;line-height:1.4;">No<br>Photo</td></tr>
                    </table>
                @endif
            </td>
        </tr>
    </table>

    {{-- Detail grid --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:10px;">
        <tr>
            <td class="det-td">
                <span class="det-lbl">Qty</span>
                <span class="det-val">{{ \App\Helpers\NumberParser::fmt($item['qty'] ?? 0) }} <span style="color:#9ca3af;font-size:10px;">{{ $item['uom']??'' }}</span></span>
            </td>
            <td class="det-td">
                <span class="det-lbl">Currency</span>
                <span class="det-val"><span class="bc {{ $curCls }}">{{ strtoupper($item['currency']??'-') }}</span></span>
            </td>
            <td class="det-td">
                <span class="det-lbl">Price 单价</span>
                <span class="det-val price">{{ \App\Helpers\NumberParser::fmt($item['price'] ?? 0) }}</span>
            </td>
            <td class="det-td" style="padding-right:0;">
                <span class="det-lbl">Total 小计</span>
                <span class="det-val total">{{ \App\Helpers\NumberParser::fmt($total) }}</span>
            </td>
        </tr>
        <tr>
            <td class="det-td" colspan="2">
                <span class="det-lbl">Supplier 供应商</span>
                <span class="det-val" style="font-size:11px;">{{ $item['supplier']??'-' }}</span>
            </td>
            <td class="det-td" colspan="2" style="padding-right:0;">
                <span class="det-lbl">Delivery Date 交货</span>
                <span class="det-val" style="font-size:11px;">
                    {{ !empty($item['delivery_date']) ? \Carbon\Carbon::parse($item['delivery_date'])->format('d M Y') : '-' }}
                </span>
            </td>
        </tr>
    </table>

    {{-- Note box kuning --}}
    @if(!empty($item['note']))
    <div class="note-box">
        <div class="note-lbl">Note 备注</div>
        {{ $item['note'] }}
    </div>
    @endif

</div>
@endforeach

{{-- ══ GRAND TOTAL ══ --}}
<div class="grand-total">
    <div class="gt-label">Grand Total</div>
    @foreach($grandTotal as $cur => $amt)
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:4px;">
        <tr>
            <td style="font-size:11px;color:#6d28d9;vertical-align:middle;">{{ $cur }}</td>
            <td style="text-align:right;font-size:18px;font-weight:700;color:#5b21b6;vertical-align:middle;">
                {{ \App\Helpers\NumberParser::fmt($amt) }}
            </td>
        </tr>
    </table>
    @endforeach
</div>

{{-- ══ FOOTER ══ --}}
<div class="ef">
    <p>This Purchase Order was generated automatically by the ERP system.</p>
    <p>此采购订单由ERP系统自动生成，请勿直接回复。</p>
    <br>
    <p><strong>PT. Lestari Mulia Sentosa</strong> &nbsp;·&nbsp; Purchasing Department</p>
    <p style="margin-top:4px;">{{ now()->format('d F Y, H:i') }} WIB</p>
</div>

</div>
</div>
</body>
</html>