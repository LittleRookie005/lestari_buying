<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="format-detection" content="telephone=no, date=no, address=no, email=no">
    <title>{{ $subject ?? 'Request for Purchase Information' }}</title>
    <!--[if mso]>
    <noscript>
        <xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml>
    </noscript>
    <![endif]-->
    <style>
        /* Kartu mobile disembunyikan secara default (tampilan desktop) */
        .mb-only { display:none; font-size:0; max-height:0; overflow:hidden; }

        @media only screen and (max-width: 600px) {
            .email-container { width: 100% !important; }
            .mobile-pad { padding: 12px 14px !important; }
            .mobile-text { font-size: 13px !important; }
            .mobile-hide { display: none !important; }

            /* Tukar tampilan: sembunyikan tabel desktop, tampilkan kartu mobile */
            .dt-only { display:none !important; max-height:0 !important; overflow:hidden !important; mso-hide:all; }
            .mb-only { display:block !important; font-size:14px !important; max-height:none !important; overflow:visible !important; }
        }
    </style>
</head>
<body style="margin:0; padding:0; background-color:#f0f2f5; font-family:'Segoe UI',Arial,sans-serif; font-size:14px; color:#333333;">

{{-- Outer wrapper --}}
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
       style="background-color:#f0f2f5; margin:0; padding:0;">
    <tr>
        <td align="center" style="padding:24px 12px;">

            {{-- ── EMAIL CONTAINER ── --}}
            <table class="email-container" role="presentation" width="600" cellpadding="0" cellspacing="0" border="0"
                   style="max-width:600px; width:100%; background:#ffffff; border-radius:10px; overflow:hidden;
                          box-shadow:0 2px 12px rgba(0,0,0,0.10);">

                {{-- ── HEADER ── --}}
                <tr>
                    <td style="background:linear-gradient(135deg,#1a3c5e 0%,#1e4d78 60%,#2563a8 100%);
                                padding:28px 32px 22px; text-align:center;">
                        <p style="margin:0 0 6px 0; font-size:11px; color:rgba(255,255,255,0.70);
                                  letter-spacing:1.5px; text-transform:uppercase;">
                            PT. Lestari Mulia Sentosa &nbsp;&middot;&nbsp; Purchasing Division
                        </p>
                        <h1 style="margin:0 0 4px 0; font-size:20px; font-weight:700; color:#ffffff; letter-spacing:0.3px;">
                            Request for Purchase Information
                        </h1>
                        <p style="margin:0; font-size:11px; color:rgba(255,255,255,0.55);">
                            采购信息询价函 &nbsp;&middot;&nbsp; Bilingual EN / 中文
                        </p>
                    </td>
                </tr>

                {{-- ── META INFO ── --}}
                <tr>
                    <td style="background:#f8f9fc; border-bottom:1px solid #e8eaf0; padding:14px 28px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td style="font-size:10px; font-weight:700; color:#5b84b1; text-transform:uppercase;
                                           letter-spacing:0.8px; padding:3px 10px 3px 0; white-space:nowrap; width:110px;">
                                    Ref. No &middot; 参考号
                                </td>
                                <td style="font-size:13px; font-weight:700; color:#1a3c5e; padding:3px 16px 3px 0;">
                                    {{ $data['header']->Code ?? '-' }}
                                </td>
                                <td style="font-size:10px; font-weight:700; color:#5b84b1; text-transform:uppercase;
                                           letter-spacing:0.8px; padding:3px 10px 3px 0; white-space:nowrap; width:90px;">
                                    Date &middot; 日期
                                </td>
                                <td style="font-size:13px; color:#37474f; padding:3px 0;">
                                    {{ isset($data['header']->TransDate) ? \Carbon\Carbon::parse($data['header']->TransDate)->format('d M Y') : '-' }}
                                </td>
                            </tr>
                            <tr>
                                <td style="font-size:10px; font-weight:700; color:#5b84b1; text-transform:uppercase;
                                           letter-spacing:0.8px; padding:3px 10px 3px 0; white-space:nowrap;">
                                    From &middot; 发件方
                                </td>
                                <td style="font-size:13px; color:#37474f; padding:3px 16px 3px 0;">
                                    PT. Lestari Mulia Sentosa
                                </td>
                                <td style="font-size:10px; font-weight:700; color:#5b84b1; text-transform:uppercase;
                                           letter-spacing:0.8px; padding:3px 10px 3px 0; white-space:nowrap;">
                                    Status &middot; 状态
                                </td>
                                <td style="font-size:13px; color:#37474f; padding:3px 0;">
                                    <span style="background:#e3f2fd; color:#1565c0; border-radius:4px;
                                                 padding:2px 8px; font-size:11px; font-weight:700;">
                                        {{ $data['header']->Status ?? '-' }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- ── GREETING ── --}}
                <tr>
                    <td class="mobile-pad" style="padding:20px 28px 16px; border-bottom:1px solid #e8eaf0;">
                        <p class="mobile-text" style="margin:0 0 12px 0; font-size:13px; color:#37474f; line-height:1.8;">
                            Dear Sir / Madam,<br><br>
                            We hope this message finds you well. We are writing to request purchase information
                            from your esteemed company. Kindly provide your best quotation &mdash; including
                            unit price, total price, and estimated delivery time &mdash; for the items listed below.
                        </p>
                        <p class="mobile-text" style="margin:0; font-size:12px; color:#7986cb; line-height:1.8;
                                  padding-top:10px; border-top:1px dashed #e0e3ef;">
                            尊敬的供应商，您好！<br>
                            感谢您一直以来对我们的支持与合作。我们现向贵公司询价，烦请提供以下商品的最优报价，
                            包括单价、总价及预计交货时间，以便我们进一步跟进。
                        </p>
                    </td>
                </tr>

                {{-- ── REMARKS (conditional) ── --}}
                @if(!empty($data['header']->Remarks))
                <tr>
                    <td class="mobile-pad" style="padding:12px 28px; border-bottom:1px solid #e8eaf0;">
                        <p style="margin:0 0 4px 0; font-size:10px; font-weight:700; color:#5b84b1;
                                  text-transform:uppercase; letter-spacing:0.8px;">
                            Remarks &middot; 备注
                        </p>
                        <p style="margin:0; font-size:13px; color:#37474f; background:#f0f4ff;
                                  border-left:3px solid #2563a8; padding:8px 12px; border-radius:0 4px 4px 0;">
                            {{ $data['header']->Remarks }}
                        </p>
                    </td>
                </tr>
                @endif

                {{-- ── SECTION TITLE ── --}}
                <tr>
                    <td style="padding:14px 28px 10px; font-size:11px; font-weight:700; color:#1a3c5e;
                               text-transform:uppercase; letter-spacing:1px; border-bottom:2px solid #e8eaf0;">
                        &#128203; Item List &middot; 商品清单
                    </td>
                </tr>

                {{-- ── PRE-COMPUTE embed cache ── --}}
                @php
                    $embedCache = [];
                    $itemSrcs   = [];
                    foreach ($data['items'] as $i => $item) {
                        $src = null;
                        if ($item->Photo && isset($data['images'][$item->Photo])) {
                            $p = $data['images'][$item->Photo];
                            if (!isset($embedCache[$p])) $embedCache[$p] = $message->embed($p);
                            $src = $embedCache[$p];
                        }
                        $itemSrcs[$i] = $src;
                    }
                @endphp

                {{-- ── ITEMS ── --}}
                <tr>
                    <td style="padding:0;">

                        {{-- ══════════ DESKTOP: TABEL (≥601px) ══════════ --}}
                        <table class="dt-only" role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                               style="border-collapse:collapse; font-size:12px;">

                            {{-- Table Header --}}
                            <tr style="background:#1a3c5e; color:#ffffff;">
                                <th style="padding:9px 6px; text-align:center; font-weight:600; font-size:10px;
                                           border:1px solid #15324f; white-space:nowrap; width:32px;">
                                    No.
                                </th>
                                <th style="padding:9px 6px; text-align:center; font-weight:600; font-size:10px;
                                           border:1px solid #15324f; width:80px;">
                                    Photo<br>
                                    <span style="font-weight:400; font-size:9px; color:rgba(255,255,255,0.60);">图片</span>
                                </th>
                                <th style="padding:9px 6px; text-align:left; font-weight:600; font-size:10px;
                                           border:1px solid #15324f;">
                                    Product Name<br>
                                    <span style="font-weight:400; font-size:9px; color:rgba(255,255,255,0.60);">英文名称</span>
                                </th>
                                <th style="padding:9px 6px; text-align:center; font-weight:600; font-size:10px;
                                           border:1px solid #15324f; width:48px;">
                                    Qty<br>
                                    <span style="font-weight:400; font-size:9px; color:rgba(255,255,255,0.60);">数量</span>
                                </th>
                                <th style="padding:9px 6px; text-align:center; font-weight:600; font-size:10px;
                                           border:1px solid #15324f; width:50px;">
                                    UOM<br>
                                    <span style="font-weight:400; font-size:9px; color:rgba(255,255,255,0.60);">单位</span>
                                </th>
                                <th style="padding:9px 6px; text-align:left; font-weight:600; font-size:10px;
                                           border:1px solid #15324f;">
                                    Note<br>
                                    <span style="font-weight:400; font-size:9px; color:rgba(255,255,255,0.60);">说明</span>
                                </th>
                            </tr>

                            {{-- Table Rows --}}
                            @foreach($data['items'] as $i => $item)
                            <tr style="background:{{ $i % 2 === 0 ? '#ffffff' : '#f5f8ff' }};">
                                <td style="padding:8px 6px; text-align:center; border:1px solid #e8eaf0;
                                           font-weight:700; color:#1a3c5e; font-size:13px; vertical-align:middle;">
                                    {{ $item->Ordinal }}
                                </td>
                                <td style="padding:6px; text-align:center; border:1px solid #e8eaf0; vertical-align:middle;">
                                    @if($itemSrcs[$i])
                                        <img src="{{ $itemSrcs[$i] }}" alt="{{ $item->Product }}"
                                             width="70" height="70"
                                             style="width:70px; height:70px; object-fit:cover; border-radius:4px;
                                                    border:1px solid #dee2e6; display:block; margin:0 auto;">
                                    @else
                                        <div style="width:70px; height:70px; background:#f0f0f0; border-radius:4px;
                                                    border:1px dashed #ccc; display:table-cell; vertical-align:middle;
                                                    text-align:center; font-size:9px; color:#aaa; margin:0 auto;">
                                            No Image
                                        </div>
                                    @endif
                                </td>
                                <td style="padding:8px 8px; border:1px solid #e8eaf0; color:#37474f;
                                           font-size:13px; vertical-align:middle; min-width:100px;">
                                    {{ $item->Product ?? '-' }}
                                </td>
                                <td style="padding:8px 6px; text-align:center; border:1px solid #e8eaf0;
                                           color:#37474f; font-size:13px; font-weight:600; vertical-align:middle;">
                                    {{ \App\Helpers\NumberParser::fmt($item->Qty ?? null) }}
                                </td>
                                <td style="padding:8px 6px; text-align:center; border:1px solid #e8eaf0;
                                           color:#37474f; font-size:13px; vertical-align:middle;">
                                    {{ $item->UOM ?? '-' }}
                                </td>
                                <td style="padding:8px 8px; border:1px solid #e8eaf0; color:#37474f;
                                           font-size:12px; vertical-align:middle;">
                                    {{ $item->Note ?? '-' }}
                                </td>
                            </tr>
                            @endforeach

                        </table>

                        {{-- ══════════ MOBILE: KARTU BERTUMPUK (≤600px) ══════════ --}}
                        <div class="mb-only" style="display:none; padding:12px 14px;">
                            @foreach($data['items'] as $i => $item)
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
                                   style="border:1px solid #e3e8f0; border-radius:8px; margin-bottom:10px;
                                          background:{{ $i % 2 === 0 ? '#ffffff' : '#f5f8ff' }};">
                                <tr>
                                    {{-- Foto --}}
                                    <td width="86" valign="top" style="padding:12px 8px 12px 12px;">
                                        @if($itemSrcs[$i])
                                            <img src="{{ $itemSrcs[$i] }}" alt="{{ $item->Product }}"
                                                 width="74" height="74"
                                                 style="width:74px; height:74px; object-fit:cover; border-radius:6px;
                                                        border:1px solid #dee2e6; display:block;">
                                        @else
                                            <table role="presentation" cellpadding="0" cellspacing="0" border="0"
                                                   width="74" style="width:74px;">
                                                <tr>
                                                    <td align="center" valign="middle"
                                                        style="width:74px; height:74px; background:#f0f0f0;
                                                               border:1px dashed #ccc; border-radius:6px;
                                                               font-size:9px; color:#aaa;">
                                                        No Image
                                                    </td>
                                                </tr>
                                            </table>
                                        @endif
                                    </td>
                                    {{-- Detail --}}
                                    <td valign="top" style="padding:12px 12px 12px 2px;">
                                        <p style="margin:0 0 7px 0; font-size:14px; font-weight:700;
                                                  color:#1a3c5e; line-height:1.4;">
                                            <span style="display:inline-block; background:#1a3c5e; color:#ffffff;
                                                         border-radius:4px; padding:1px 7px; font-size:11px;
                                                         margin-right:6px;">{{ $item->Ordinal }}</span>
                                            {{ $item->Product ?? '-' }}
                                        </p>
                                        <p style="margin:0 0 5px 0; font-size:12px; color:#37474f; line-height:1.6;">
                                            <span style="color:#8a97b1; font-weight:600;">Qty &middot; 数量:</span>
                                            <strong>{{ \App\Helpers\NumberParser::fmt($item->Qty ?? null) }}</strong>
                                            @if(!empty($item->UOM)) {{ $item->UOM }} @endif
                                        </p>
                                        @if(!empty($item->Note) && $item->Note !== '-')
                                        <p style="margin:0; font-size:12px; color:#37474f; line-height:1.6;">
                                            <span style="color:#8a97b1; font-weight:600;">Note &middot; 说明:</span>
                                            {{ $item->Note }}
                                        </p>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                            @endforeach
                        </div>

                    </td>
                </tr>

                {{-- ── ATTACHMENTS (conditional) ── --}}
                @if(!empty($data['_attach_files']))
                <tr>
                    <td class="mobile-pad" style="padding:14px 28px; border-top:1px solid #e8eaf0;">
                        <p style="margin:0 0 8px 0; font-size:10px; font-weight:700; color:#5b84b1;
                                  text-transform:uppercase; letter-spacing:0.8px;">
                            &#128206; Attachments &middot; 附件文件
                        </p>
                        <p style="margin:0;">
                            @foreach($data['_attach_files'] as $f)
                                <span style="display:inline-block; background:#e3f2fd; border:1px solid #90caf9;
                                             border-radius:4px; padding:3px 10px; font-size:11px; color:#1565c0;
                                             margin:3px 3px;">
                                    &#128206; {{ $f['name'] }}
                                </span>
                            @endforeach
                        </p>
                        <p style="margin:6px 0 0 0; font-size:10px; color:#aaa;">
                            Files are attached directly to this email &middot; 文件已直接附在此邮件中
                        </p>
                    </td>
                </tr>
                @endif

                {{-- ── FOOTER ── --}}
                <tr>
                    <td class="mobile-pad" style="background:#f8f9fc; border-top:1px solid #e8eaf0;
                               padding:18px 28px; text-align:center;">
                        <p style="margin:0 0 4px 0; font-size:13px; color:#555; line-height:1.8;">
                            We look forward to your prompt response. Thank you for your continued support.
                        </p>
                        <p style="margin:0 0 14px 0; font-size:11px; color:#7986cb;">
                            期待您的及时回复，感谢您一直以来的支持与合作。
                        </p>
                        <p style="margin:0; font-size:13px; color:#555; line-height:1.8;">
                            Yours sincerely &middot; 此致敬礼,<br>
                            <strong style="color:#1a3c5e;">Purchasing Division &middot; 采购部</strong><br>
                            <strong style="color:#1a3c5e;">PT. Lestari Mulia Sentosa</strong>
                        </p>
                        <p style="margin:14px 0 0 0; padding-top:12px; border-top:1px solid #e8eaf0;
                                  font-size:10px; color:#bbb; line-height:1.7;">
                            This email was generated automatically by the ERP system. Please do not reply directly.<br>
                            <span style="color:#c5cae9;">此邮件由ERP系统自动生成，请勿直接回复。</span><br>
                            {{ now()->format('d F Y, H:i') }} WIB
                        </p>
                    </td>
                </tr>

            </table>
            {{-- end email-container --}}

        </td>
    </tr>
</table>
{{-- end outer wrapper --}}

</body>
</html>