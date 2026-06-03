<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Print Label Asset</title>
    <style>
        @page {
            size: 70mm 30mm;
            margin: 0;
        }

        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Arial', sans-serif;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .label {
            width: 70mm;
            height: 30mm;
            padding: 1.5mm 2mm;
            display: flex;
            align-items: center;
            gap: 2mm;
            page-break-after: always;
            overflow: hidden;
            border: 0.3mm dashed #ccc;
        }

        .label:last-child {
            page-break-after: auto;
        }

        .label-qr {
            width: 22mm;
            height: 22mm;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 0.3mm solid #333;
            border-radius: 1mm;
            padding: 0.8mm;
            background: #fff;
        }

        .label-qr svg {
            width: 20mm !important;
            height: 20mm !important;
        }

        .label-info {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 0.6mm;
            overflow: hidden;
        }

        .label-code {
            font-size: 2.8mm;
            font-weight: 900;
            font-family: 'Courier New', monospace;
            letter-spacing: 0.2mm;
            white-space: nowrap;
            background: #000;
            color: #fff;
            padding: 0.4mm 1.2mm;
            border-radius: 0.6mm;
            display: inline-block;
            width: fit-content;
            max-width: 100%;
        }

        .label-name {
            font-size: 2.2mm;
            font-weight: 700;
            color: #111;
            line-height: 1.25;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .label-meta {
            display: flex;
            flex-direction: column;
            gap: 0.2mm;
        }

        .label-meta-row {
            font-size: 1.8mm;
            color: #444;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .label-meta-row .meta-icon {
            font-size: 1.6mm;
            margin-right: 0.3mm;
        }

        .label-divider {
            border: none;
            border-top: 0.15mm solid #ccc;
            margin: 0.2mm 0;
        }

        .label-company {
            font-size: 1.5mm;
            color: #999;
        }

        @media screen {
            body {
                background: #e5e5e5;
                padding: 15mm;
            }

            .labels-container {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 5mm;
            }

            .label {
                background: #fff;
                box-shadow: 0 1px 6px rgba(0,0,0,.12);
                border-radius: 1mm;
            }
        }

        @media print {
            body { padding: 0; }
            .labels-container { gap: 0; }
            .label { border: none; }
        }
    </style>
</head>
<body>

    <div class="labels-container">
        @foreach($assets as $asset)
        <div class="label">
            <div class="label-qr" id="qr-{{ $asset->ID }}"></div>
            <div class="label-info">
                <div class="label-code">{{ $asset->SW }}</div>
                <div class="label-name">{{ $asset->AssetName }}@if($asset->ProductChinese) · {{ $asset->ProductChinese }}@endif</div>
                <div class="label-meta">
                    <div class="label-meta-row">
                        <span class="meta-icon">📍</span> {{ $asset->Location ?: '-' }}
                    </div>
                    <div class="label-meta-row">
                        <span class="meta-icon">📅</span> {{ $asset->created_at ? \Carbon\Carbon::parse($asset->created_at)->format('d M Y') : '-' }}
                    </div>
                </div>
                <hr class="label-divider">
                <div class="label-company">PT. Lestari Mulia Sentosa</div>
            </div>
        </div>
        @endforeach
    </div>

    <script src="{{ asset('assets/vendor/libs/qrcode/qrcode.min.js') }}"></script>
    <script>
        (function() {
            var assets = {!! json_encode($assets->map(function($a) {
                return ['id' => $a->ID, 'sw' => $a->SW];
            })->values()) !!};

            assets.forEach(function(item) {
                var qr = qrcode(0, 'M');
                qr.addData(item.sw);
                qr.make();

                var el = document.getElementById('qr-' + item.id);
                if (el) {
                    el.innerHTML = qr.createSvgTag({ cellSize: 2, margin: 0, scalable: true });
                    var svg = el.querySelector('svg');
                    if (svg) {
                        svg.style.width = '20mm';
                        svg.style.height = '20mm';
                    }
                }
            });

            // Auto print
            window.print();
            window.onafterprint = function() { window.close(); };
        })();
    </script>
</body>
</html>