<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request for Purchase Information</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #333;
            background: #f4f4f4;
            -webkit-text-size-adjust: 100%;
        }
        .wrapper {
            width: 100%;
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e0e0e0;
        }
        .header {
            background: #1a3c5e;
            color: #ffffff;
            padding: 20px 24px;
        }
        .header h1 {
            font-size: 18px;
            font-weight: 700;
        }
        .header p {
            font-size: 12px;
            margin-top: 4px;
            opacity: 0.8;
        }
        .meta {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 1px solid #e0e0e0;
        }
        .meta td {
            padding: 12px 16px;
            border-right: 1px solid #e0e0e0;
            width: 33.33%;
        }
        .meta td:last-child { border-right: none; }
        .meta .label {
            font-size: 10px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 4px;
        }
        .meta .value {
            font-size: 13px;
            font-weight: 600;
            color: #1a3c5e;
        }
        .body {
            padding: 20px 24px;
        }
        .greeting {
            font-size: 13px;
            color: #555;
            margin-bottom: 16px;
            line-height: 1.7;
        }
        .remarks {
            background: #f8f9fb;
            border-left: 3px solid #1a3c5e;
            padding: 10px 14px;
            border-radius: 0 4px 4px 0;
            font-size: 12px;
            color: #444;
            margin-bottom: 20px;
        }
        /* tabel pakai table biasa agar kompatibel email client */
        .item-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        .item-table thead tr {
            background: #1a3c5e;
            color: #ffffff;
        }
        .item-table thead th {
            padding: 8px 10px;
            text-align: left;
            font-weight: 600;
            font-size: 11px;
        }
        .item-table tbody tr:nth-child(even) { background: #f8f9fb; }
        .item-table tbody tr:nth-child(odd)  { background: #ffffff; }
        .item-table tbody td {
            padding: 8px 10px;
            border-bottom: 1px solid #eee;
            color: #444;
            vertical-align: middle;
        }
        .item-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #e0e0e0;
            display: block;
        }
        .no-img {
            width: 60px;
            height: 60px;
            background: #f0f0f0;
            border-radius: 4px;
            border: 1px solid #e0e0e0;
            font-size: 10px;
            color: #aaa;
            text-align: center;
            line-height: 60px;
        }
        .footer {
            background: #f8f9fb;
            padding: 20px 24px;
            border-top: 1px solid #e0e0e0;
            font-size: 12px;
            color: #666;
            line-height: 1.7;
        }
        .footer strong { color: #1a3c5e; }
        .footer-note {
            margin-top: 12px;
            font-size: 10px;
            color: #aaa;
            border-top: 1px solid #e0e0e0;
            padding-top: 10px;
        }

        /* mobile */
        @media only screen and (max-width: 480px) {
            .wrapper { margin: 0; border-radius: 0; border: none; }
            .header { padding: 16px; }
            .header h1 { font-size: 16px; }
            .meta td { padding: 8px 10px; font-size: 11px; }
            .meta .value { font-size: 12px; }
            .body { padding: 16px; }
            .item-table thead th { font-size: 10px; padding: 6px 6px; }
            .item-table tbody td { font-size: 11px; padding: 6px 6px; }
            .item-img, .no-img { width: 48px; height: 48px; line-height: 48px; }
            .footer { padding: 16px; }
        }
    </style>
</head>
<body>
    <div class="wrapper">

        {{-- HEADER --}}
        <div class="header">
            <h1>Request for Purchase Information</h1>
            <p>PT. Lestari &mdash; Purchasing Division</p>
        </div>

        {{-- META pakai table agar kompatibel semua email client --}}
        <table class="meta">
            <tr>
                <td>
                    <div class="label">Reference No.</div>
                    <div class="value">{{ $header->Code }}</div>
                </td>
                <td>
                    <div class="label">Date</div>
                    <div class="value">{{ \Carbon\Carbon::parse($header->TransDate)->format('d M Y') }}</div>
                </td>
                <td>
                    <div class="label">Status</div>
                    <div class="value">{{ $header->Status }}</div>
                </td>
            </tr>
        </table>

        {{-- BODY --}}
        <div class="body">
            <p class="greeting">
                Dear Sir/Madam,<br><br>
                We hope this message finds you well. We are writing to request
                purchase information from your company on behalf of PT. Lestari.
                Kindly provide your best quotation, including unit price, total price,
                and estimated delivery time for the following items:
            </p>

            @if($header->Remarks)
            <div class="remarks">
                <strong>Remarks:</strong> {{ $header->Remarks }}
            </div>
            @endif

            <table class="item-table">
                <thead>
                    <tr>
                        <th style="width:28px;">No.</th>
                        <th style="width:70px;">Image</th>
                        <th>Product</th>
                        <th style="width:40px; text-align:center;">Qty</th>
                        <th style="width:50px;">UOM</th>
                        <th>Note</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                    <tr>
                        <td>{{ $item->Ordinal }}</td>
                        <td>
                            @if($item->Photo && isset($images[$item->Photo]))
                                <img src="{{ $message->embed($images[$item->Photo]) }}" class="item-img">
                            @else
                                <div class="no-img">No Image</div>
                            @endif
                        </td>
                        <td>{{ $item->Product }}</td>
                        <td style="text-align:center;">{{ $item->Qty }}</td>
                        <td>{{ $item->UOM }}</td>
                        <td>{{ $item->Note ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- FOOTER --}}
        <div class="footer">
            <p>
                We would appreciate your prompt response at your earliest convenience.
                Should you require any further clarification regarding the items listed above,
                please do not hesitate to contact us.
            </p>
            <p style="margin-top: 12px;">
                Yours sincerely,<br>
                <strong>Purchasing Division</strong><br>
                PT. Lestari
            </p>
            <div class="footer-note">
                This email was generated automatically by the system. Please do not reply directly to this email.
            </div>
        </div>

    </div>
</body>
</html>