<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Packing List - {{ $Header->SW ?? '' }}</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Courier New', Courier, monospace;
                font-size: 12px;
                color: #000;
                background: #fff;
            }

            .page {
                width: 210mm;
                margin: 0 auto;
                padding: 10mm 12mm;
                position: relative;
            }

            /* header */
            .hdr {
                border-bottom: 2px solid #000;
                padding-bottom: 6px;
                margin-bottom: 4px;
            }

            .hdr-row {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 8px;
            }

            .hdr-company {
                font-size: 16px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 1px;
            }

            .hdr-addr {
                font-size: 9px;
                color: #444;
                margin-top: 2px;
                line-height: 1.4;
            }

            /* qr code */
            .hdr-qr {
                flex-shrink: 0;
                text-align: center;
            }

            .hdr-qr canvas,
            .hdr-qr img {
                display: block;
            }

            .hdr-qr-label {
                font-size: 7.5px;
                color: #666;
                margin-top: 2px;
                letter-spacing: 0.5px;
            }

            .title-row {
                text-align: center;
                padding: 6px 0;
                border-bottom: 1px solid #000;
                margin-bottom: 8px;
            }

            .title-row h1 {
                font-size: 16px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 3px;
                margin: 0;
            }

            .title-row .cn {
                font-size: 11px;
                font-weight: 400;
                color: #444;
            }

            /* info */
            .info-tbl {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 8px;
                font-size: 11px;
            }

            .info-tbl td {
                padding: 2px 4px;
                vertical-align: top;
            }

            .info-tbl .lbl {
                font-weight: 700;
                width: 110px;
                white-space: nowrap;
            }

            .info-tbl .sep {
                width: 10px;
                text-align: center;
            }

            .info-tbl .val {
                font-weight: 400;
            }

            /* items */
            .itbl {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 6px;
                font-size: 10.5px;
            }

            .itbl th,
            .itbl td {
                border: 1px solid #000;
                padding: 4px 6px;
            }

            .itbl th {
                background: #e0e0e0;
                font-weight: 700;
                font-size: 9px;
                text-transform: uppercase;
                text-align: center;
                white-space: nowrap;
            }

            .itbl td {
                vertical-align: top;
            }

            .itbl td.c {
                text-align: center;
            }

            .itbl td.r {
                text-align: right;
            }

            .itbl tfoot td {
                font-weight: 700;
                background: #f0f0f0;
            }

            .pname {
                font-weight: 700;
            }

            .pcn {
                font-size: 9.5px;
                color: #555;
            }

            /* remarks */
            .rmk {
                border: 1px solid #000;
                padding: 6px 8px;
                margin-bottom: 14px;
                min-height: 32px;
                font-size: 10.5px;
            }

            .rmk-lbl {
                font-weight: 700;
                font-size: 9px;
                text-transform: uppercase;
                margin-bottom: 2px;
            }

            /* signature */
            .sig-tbl {
                width: 100%;
                border-collapse: collapse;
                margin-top: 10px;
            }

            .sig-tbl td {
                border: 1px solid #000;
                text-align: center;
                padding: 6px 8px;
                height: 70px;
                vertical-align: top;
                width: 33.33%;
                font-size: 10px;
            }

            .sig-lbl {
                font-weight: 700;
                font-size: 9px;
                text-transform: uppercase;
            }

            .sig-lbl-cn {
                font-size: 8px;
                color: #666;
                font-weight: 400;
            }

            .sig-line {
                border-bottom: 1px solid #999;
                margin: 30px 20px 4px;
                height: 1px;
            }

            .sig-name {
                font-size: 9px;
                color: #888;
            }

            /* footer */
            .ftr {
                margin-top: 8px;
                font-size: 8px;
                color: #888;
                display: flex;
                justify-content: space-between;
                border-top: 1px solid #ccc;
                padding-top: 4px;
            }

            /* notice */
            .no-price {
                text-align: center;
                border: 1px dashed #999;
                padding: 4px;
                margin-bottom: 8px;
                font-size: 9px;
                color: #666;
            }

            @media print {
                .page {
                    margin: 0;
                    padding: 8mm 10mm;
                    width: 100%;
                }

                .no-print {
                    display: none !important;
                }

                @page {
                    size: A4 portrait;
                    margin: 0;
                }
            }

            .pbar {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                background: #333;
                padding: 6px;
                text-align: center;
                z-index: 9999;
            }

            .pbar button {
                padding: 5px 16px;
                border: none;
                border-radius: 4px;
                font-size: 11px;
                font-weight: 600;
                cursor: pointer;
                margin: 0 4px;
                font-family: inherit;
            }

            .pbar .bp {
                background: #fff;
                color: #333;
            }

            .pbar .bc {
                background: #666;
                color: #fff;
            }
        </style>
    </head>
    <body>
        <div class="pbar no-print">
            <button class="bp" onclick="window.print()">⎙ Print</button>
            <button class="bc" onclick="window.close()">✕ Close</button>
        </div>
        <div class="page" style="margin-top:40px;">
            {{-- Header --}}
            <div class="hdr">
                <div class="hdr-row">
                    <div style="flex:1;">
                        <div class="hdr-company">{{ config('app.company_name', 'YOUR COMPANY NAME') }}</div>
                        <div class="hdr-addr">
                            {{ config('app.company_address', 'Company Address') }}
                            <br> Tel: {{ config('app.company_phone', '+62-XXX') }} | {{ config('app.company_email', 'info@co.com') }}
                        </div>
                    </div>
                    {{-- QR Code pojok kanan atas --}}
                    <div class="hdr-qr">
                        <div id="qrcode"></div>
                        <div class="hdr-qr-label">{{ $Header->SW ?? '' }}</div>
                    </div>
                </div>
            </div>
            {{-- Title --}}
            <div class="title-row">
                <h1>Packing List</h1>
                <div class="cn">装箱单</div>
            </div>
            <div class="no-price">※ This document contains no pricing information / 本文件不含价格信息 ※</div>
            {{-- Doc Info --}}
            <table class="info-tbl">
                <tr>
                    <td class="lbl">No. Document</td>
                    <td class="sep">:</td>
                    <td class="val">{{ $Header->SW ?? '-' }}</td>
                    <td class="lbl">Date / 日期</td>
                    <td class="sep">:</td>
                    <td class="val">{{ $Header->TransDate ? \Carbon\Carbon::parse($Header->TransDate)->format('d-M-Y') : '-' }}</td>
                </tr>
                <tr>
                    <td class="lbl">Supplier / 供应商</td>
                    <td class="sep">:</td>
                    <td class="val" colspan="4" style="font-weight:700;">{{ $Header->Supplier ?? '-' }}</td>
                </tr>
            </table>
            {{-- Items --}}
            <table class="itbl">
                <thead>
                    <tr>
                        <th style="width:24px;">No</th>
                        <th style="min-width:140px;text-align:left;">Product / 产品</th>
                        <th style="width:55px;">Qty <br>数量 </th>
                        <th style="width:36px;">UOM</th>
                        <th style="width:45px;">Ctn <br>箱数 </th>
                        <th style="width:80px;">Ctn Size (cm) <br>箱尺寸 </th>
                        <th style="width:55px;">G.W (kg) <br>毛重 </th>
                        <th style="width:55px;">N.W (kg) <br>净重 </th>
                        <th style="width:55px;">CBM (m³) <br>体积 </th>
                    </tr>
                </thead>
                <tbody> @php $tQ=0;$tC=0;$tGW=0;$tNW=0;$tCBM=0; @endphp @foreach($items as $item) @php $tQ += $item->Qty; $tC += $item->CartonQty ?? 0; $tGW += $item->GrossWeight ?? 0; $tNW += $item->NetWeight ?? 0; $tCBM += $item->CBM ?? 0; @endphp <tr>
                        <td class="c">{{ $loop->iteration }}</td>
                        <td>
                            <div class="pname">{{ $item->Product }}</div> @if($item->ProductChinese) <div class="pcn">{{ $item->ProductChinese }}</div>@endif
                        </td>
                        <td class="r">{{ number_format($item->Qty, 0) }}</td>
                        <td class="c">{{ $item->UnitSW ?? '-' }}</td>
                        <td class="c">{{ $item->CartonQty ?? '-' }}</td>
                        <td class="c" style="font-size:9.5px;">{{ $item->CartonSize ?? '-' }}</td>
                        <td class="r">{{ $item->GrossWeight ? number_format($item->GrossWeight, 2) : '-' }}</td>
                        <td class="r">{{ $item->NetWeight ? number_format($item->NetWeight, 2) : '-' }}</td>
                        <td class="r">{{ $item->CBM ? number_format($item->CBM, 4) : '-' }}</td>
                    </tr> @endforeach </tbody>
                <tfoot>
                    <tr>
                        <td class="c" colspan="2" style="text-align:right;">TOTAL :</td>
                        <td class="r">{{ number_format($tQ, 0) }}</td>
                        <td></td>
                        <td class="c">{{ $tC ?: '-' }}</td>
                        <td></td>
                        <td class="r">{{ $tGW ? number_format($tGW, 2) : '-' }}</td>
                        <td class="r">{{ $tNW ? number_format($tNW, 2) : '-' }}</td>
                        <td class="r">{{ $tCBM ? number_format($tCBM, 4) : '-' }}</td>
                    </tr>
                </tfoot>
            </table>
            {{-- Remarks --}}
            <div class="rmk">
                <div class="rmk-lbl">Remarks / 备注 :</div>
                {{ $Header->Remarks ?: '-' }}
            </div>
            {{-- Signature --}}
            <table class="sig-tbl">
                <tr>
                    <td>
                        <div class="sig-lbl">Prepared By <span class="sig-lbl-cn">制单人</span>
                        </div>
                        <div class="sig-line"></div>
                        <div class="sig-name">{{ $Header->UserName ?? session('UserEntry') ?? '' }}</div>
                    </td>
                    <td>
                        <div class="sig-lbl">Checked By <span class="sig-lbl-cn">审核人</span>
                        </div>
                        <div class="sig-line"></div>
                        <div class="sig-name"></div>
                    </td>
                    <td>
                        <div class="sig-lbl">Received By <span class="sig-lbl-cn">收货人</span>
                        </div>
                        <div class="sig-line"></div>
                        <div class="sig-name"></div>
                    </td>
                </tr>
            </table>
            {{-- Footer --}}
            <div class="ftr">
                <div>Printed: {{ now()->format('d-M-Y H:i') }} | {{ $Header->SW ?? '' }}</div>
                <div>Page 1 of 1</div>
            </div>
        </div>
        {{-- QR Code Library (pure JS, no server needed) --}}
        <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
        <script>
            new QRCode(document.getElementById("qrcode"), {
                text: {
                    !!json_encode($Header - > SW ?? 'PL-00000') !!
                },
                width: 70,
                height: 70,
                colorDark: "#000000",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.M
            });
        </script>
    </body>
</html>