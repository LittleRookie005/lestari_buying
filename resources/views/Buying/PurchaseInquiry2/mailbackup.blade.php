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
        }
        .wrapper {
            max-width: 700px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e0e0e0;
        }
        .header {
            background: #1a3c5e;
            color: #ffffff;
            padding: 30px 40px;
        }
        .header h1 {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .header p {
            font-size: 13px;
            margin-top: 4px;
            opacity: 0.8;
        }
        .meta {
            display: flex;
            gap: 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .meta-item {
            flex: 1;
            padding: 16px 40px;
            border-right: 1px solid #e0e0e0;
        }
        .meta-item:last-child { border-right: none; }
        .meta-item .label {
            font-size: 11px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 4px;
        }
        .meta-item .value {
            font-size: 14px;
            font-weight: 600;
            color: #1a3c5e;
        }
        .body {
            padding: 30px 40px;
        }
        .greeting {
            font-size: 14px;
            color: #555;
            margin-bottom: 20px;
            line-height: 1.7;
        }
        .remarks {
            background: #f8f9fb;
            border-left: 3px solid #1a3c5e;
            padding: 12px 16px;
            border-radius: 0 4px 4px 0;
            font-size: 13px;
            color: #444;
            margin-bottom: 24px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        thead tr {
            background: #1a3c5e;
            color: #ffffff;
        }
        thead th {
            padding: 10px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        tbody tr:nth-child(even) { background: #f8f9fb; }
        tbody tr:nth-child(odd)  { background: #ffffff; }
        tbody td {
            padding: 10px 12px;
            border-bottom: 1px solid #eee;
            color: #444;
            vertical-align: middle;
        }
        .item-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #e0e0e0;
            display: block;
        }
        .no-img {
            width: 80px;
            height: 80px;
            background: #f0f0f0;
            border-radius: 4px;
            border: 1px solid #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            color: #aaa;
            text-align: center;
        }
        .footer {
            background: #f8f9fb;
            padding: 24px 40px;
            border-top: 1px solid #e0e0e0;
            font-size: 13px;
            color: #666;
            line-height: 1.7;
        }
        .footer strong { color: #1a3c5e; }
        .footer-note {
            margin-top: 16px;
            font-size: 11px;
            color: #aaa;
            border-top: 1px solid #e0e0e0;
            padding-top: 12px;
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

        {{-- META --}}
        <div class="meta">
            <div class="meta-item">
                <div class="label">Reference No.</div>
                <div class="value">{{ $data['header']->Code }}</div>
            </div>
            <div class="meta-item">
                <div class="label">Date</div>
                <div class="value">{{ \Carbon\Carbon::parse($data['header']->TransDate)->format('d M Y') }}</div>
            </div>
            <div class="meta-item">
                <div class="label">Status</div>
                <div class="value">{{ $data['header']->Status }}</div>
            </div>
        </div>

        {{-- BODY --}}
        <div class="body">
            <p class="greeting">
                Dear Sir/Madam,<br><br>
                We hope this message finds you well. We are writing to request
                purchase information from your company on behalf of PT. Lestari.
                Kindly provide your best quotation, including unit price, total price,
                and estimated delivery time for the following items:
            </p>

            @if($data['header']->Remarks)
            <div class="remarks">
                <strong>Remarks:</strong> {{ $data['header']->Remarks }}
            </div>
            @endif

            <table>
                <thead>
                    <tr>
                        <th style="width:36px;">No.</th>
                        <th style="width:90px;">Image</th>
                        <th>Product Description</th>
                        <th style="width:50px; text-align:center;">Qty</th>
                        <th style="width:60px;">UOM</th>
                        <th>Note</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data['items'] as $item)
                    <tr>
                        <td>{{ $item->Ordinal }}</td>
                        <td>
                            @if($item->Photo && isset($data['images'][$item->Photo]))
                                <img src="{{ $message->embed($data['images'][$item->Photo]) }}"
                                    style="width:80px; height:80px; object-fit:cover; border-radius:4px; border:1px solid #e0e0e0; display:block;">
                            @else
                                <div style="width:80px; height:80px; background:#f0f0f0; border-radius:4px; border:1px solid #e0e0e0; display:flex; align-items:center; justify-content:center; font-size:11px; color:#aaa; text-align:center;">No Image</div>
                            @endif                            
                            {{-- @if($item->Photo)
                                @php
                                    $imgPath = public_path('upload/PurchaseInquiry/' . $item->Photo);
                                    $imgData = file_exists($imgPath) ? base64_encode(file_get_contents($imgPath)) : null;
                                @endphp
                                @if($imgData)
                                    <img 
                                        src="data:image/jpeg;base64,{{ $imgData }}"
                                        class="item-img"
                                        alt="{{ $item->Product }}"
                                    >
                                @else
                                    <div class="no-img">No Image</div>
                                @endif
                            @else
                                <div class="no-img">No Image</div>
                            @endif --}}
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