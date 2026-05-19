<head>
    <style>
        :root {
            --vx-primary:       #7367f0;
            --vx-primary-l:     #ebe9fd;
            --vx-primary-d:     #5e50ee;
            --vx-success:       #28c76f;
            --vx-success-l:     #d4f4e2;
            --vx-warning:       #ff9f43;
            --vx-warning-l:     #fff0e0;
            --vx-danger:        #ea5455;
            --vx-danger-l:      #fce4e4;
            --vx-info:          #00cfe8;
            --vx-info-l:        #d9f8fc;
            --vx-body-bg:       #f8f7fa;
            --vx-card:          #ffffff;
            --vx-border:        #dbdade;
            --vx-text:          #444050;
            --vx-muted:         #a8aaae;
            --vx-heading:       #2c2738;
            --vx-shadow-sm:     0 2px 8px rgba(34,41,47,.08);
            --vx-radius:        6px;
            --vx-radius-lg:     10px;
        }

        * { box-sizing: border-box; }

        /* body {
            background: var(--vx-body-bg);
            font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: var(--vx-text);
            font-size: 0.875rem;
            padding-bottom: 80px;
        } */

        /* ── Page Header ── */
        .page-header {
            background: var(--vx-card);
            border-bottom: 1px solid var(--vx-border);
            /* padding: 0.75rem 1.25rem; */
            padding-right: 1.25rem;
            padding-left: 1.25rem;
            padding-bottom: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        /* ── Stepper — Desktop ── */
        .stepper-desktop {
            background: var(--vx-card);
            border-bottom: 1px solid var(--vx-border);
            padding: 0 1.25rem;
            display: flex;
            overflow-x: auto;
        }
        .step-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1rem 0.625rem 0.75rem;
            font-size: 0.8rem;
            color: var(--vx-muted);
            white-space: nowrap;
            border-bottom: 2px solid transparent;
            flex-shrink: 0;
        }
        .step-num {
            width: 22px; height: 22px;
            border-radius: 50%;
            background: var(--vx-border);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .step-item.done .step-num  { background: var(--vx-success); }
        .step-item.active .step-num { background: var(--vx-primary); }
        .step-item.active { color: var(--vx-primary); font-weight: 600; border-bottom-color: var(--vx-primary); }
        .step-divider { width: 28px; height: 1px; background: var(--vx-border); margin-left: 0.5rem; }

        /* ── Stepper — Mobile dots ── */
        .stepper-mobile {
            display: none;
            background: var(--vx-card);
            border-bottom: 1px solid var(--vx-border);
            padding: 0.625rem 1.25rem;
            align-items: center;
            gap: 0.75rem;
        }
        .step-dots { display: flex; align-items: center; gap: 4px; }
        .step-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--vx-border);
            transition: all .2s;
        }
        .step-dot.done  { background: var(--vx-success); width: 10px; height: 10px; }
        .step-dot.active { background: var(--vx-primary); width: 28px; border-radius: 4px; }
        .step-label { font-size: 0.8rem; font-weight: 600; color: var(--vx-primary); }

        /* ── Doc Info ── */
        .doc-info {
            background: var(--vx-card);
            border-bottom: 1px solid var(--vx-border);
            padding: 0.875rem 1.25rem;
        }
        .doc-field label {
            font-size: 0.675rem;
            font-weight: 700;
            color: var(--vx-muted);
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 2px;
            display: block;
        }
        .doc-val {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--vx-heading);
        }
        .badge-status {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 600;
        }
        .bs-offer   { background: var(--vx-primary-l); color: var(--vx-primary-d); }
        .bs-sent    { background: var(--vx-info-l);    color: var(--vx-info); }
        .bs-draft   { background: var(--vx-warning-l); color: var(--vx-warning); }

        /* ── Summary Bar ── */
        .summary-bar {
            margin: 0.875rem 1.25rem 0;
            background: var(--vx-primary-l);
            border: 1px solid #d0cbfb;
            border-radius: var(--vx-radius);
            padding: 0.5rem 0.875rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.4rem;
            font-size: 0.8rem;
            color: var(--vx-primary-d);
        }
        .summary-bar .sum-hint {
            font-size: 0.72rem;
            color: var(--vx-primary);
            font-style: italic;
        }

        /* ── Items ── */
        .items-wrap {
            margin: 0.875rem 1.25rem 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        /* ── Item Group ── */
        .item-group {
            background: var(--vx-card);
            border: 1px solid var(--vx-border);
            border-radius: var(--vx-radius-lg);
            overflow: hidden;
            box-shadow: var(--vx-shadow-sm);
        }
        .item-group-header {
            background: linear-gradient(90deg,#f3f1ff,#faf9ff);
            border-bottom: 1px solid #e5e1fd;
            padding: 0.625rem 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .item-no {
            width: 28px; height: 28px;
            background: var(--vx-primary);
            color: #fff;
            border-radius: 50%;
            font-size: 12px;
            font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .item-title { font-size: 0.875rem; font-weight: 700; color: var(--vx-heading); }
        .item-subtitle { font-size: 0.72rem; color: var(--vx-muted); }
        .item-qty { margin-left: auto; font-size: 0.75rem; color: var(--vx-muted); white-space: nowrap; }
        .item-qty strong { color: var(--vx-primary); }

        /* ── Desktop Table ── */
        .offer-table-wrap { overflow-x: auto; }
        .offer-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.8125rem;
            min-width: 640px;
        }
        .offer-table thead tr { background: #fafafa; border-bottom: 1px solid var(--vx-border); }
        .offer-table thead th {
            padding: 0.45rem 0.75rem;
            font-size: 0.675rem;
            font-weight: 700;
            color: var(--vx-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
            text-align: center;
        }
        .offer-table thead th.th-l { text-align: left; }
        .offer-table tbody tr {
            border-bottom: 1px solid var(--vx-border);
            transition: background .12s;
            cursor: pointer;
        }
        .offer-table tbody tr:last-child { border-bottom: none; }
        .offer-table tbody tr:hover { background: #faf9ff; }
        .offer-table tbody tr.sel-row {
            background: var(--vx-primary-l);
            border-left: 3px solid var(--vx-primary);
        }
        .offer-table tbody td {
            padding: 0.55rem 0.75rem;
            vertical-align: middle;
            text-align: center;
            color: var(--vx-text);
        }
        .offer-table tbody td.td-l { text-align: left; }

        /* ── Mobile Offer Cards ── */
        .offer-cards { display: none; padding: 0.75rem; gap: 0.625rem; flex-direction: column; }
        .offer-card {
            border: 1.5px solid var(--vx-border);
            border-radius: var(--vx-radius);
            overflow: hidden;
            transition: border-color .15s, background .15s;
            cursor: pointer;
        }
        .offer-card.sel-card { border-color: var(--vx-primary); background: var(--vx-primary-l); }
        .offer-card-top {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.625rem 0.875rem;
            border-bottom: 1px solid var(--vx-border);
        }
        .offer-card.sel-card .offer-card-top { border-bottom-color: #d0cbfb; }
        .offer-card-body { padding: 0.5rem 0.875rem 0.625rem; display: grid; grid-template-columns: 1fr 1fr; gap: 0.375rem 0.75rem; }
        .oc-field label { font-size: 0.65rem; font-weight: 700; color: var(--vx-muted); text-transform: uppercase; letter-spacing: 0.4px; display: block; margin-bottom: 1px; }
        .oc-field .oc-val { font-size: 0.8rem; color: var(--vx-heading); font-weight: 500; }
        .oc-field.full { grid-column: span 2; }
        .offer-card-photos { display: flex; gap: 4px; align-items: center; }

        /* ── Photo ── */
        .photo-thumb {
            width: 48px; height: 48px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid var(--vx-border);
            cursor: pointer;
            transition: transform .15s, box-shadow .15s;
            flex-shrink: 0;
        }
        .photo-thumb:hover { transform: scale(1.08); box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .photo-thumb.lg { width: 56px; height: 56px; }
        .no-photo {
            width: 48px; height: 48px;
            background: #f0f0f0;
            border-radius: 4px;
            border: 1px dashed var(--vx-border);
            display: flex; align-items: center; justify-content: center;
            font-size: 9px;
            color: var(--vx-muted);
            flex-shrink: 0;
            text-align: center;
            line-height: 1.3;
        }
        .no-photo.lg { width: 56px; height: 56px; }
        .multi-photo { display: flex; gap: 3px; justify-content: center; flex-wrap: wrap; }

        /* ── Badges ── */
        .badge-cur {
            display: inline-block;
            background: var(--vx-primary-l);
            color: var(--vx-primary-d);
            border-radius: 4px;
            padding: 2px 8px;
            font-size: 0.72rem;
            font-weight: 700;
        }
        .badge-cur.rmb { background: #fff0f0; color: #c62828; }
        .badge-cur.usd { background: #e8f5e9; color: #2e7d32; }
        .badge-cur.sgd { background: #e3f2fd; color: #1565c0; }

        /* ── Price ── */
        .price-val { font-weight: 700; font-size: 0.9375rem; color: var(--vx-heading); }
        .price-val.cheap { color: var(--vx-success); }
        .tag-cheap {
            display: inline-block;
            background: var(--vx-success-l);
            color: var(--vx-success);
            border-radius: 10px;
            padding: 1px 6px;
            font-size: 0.63rem;
            font-weight: 700;
            margin-left: 3px;
            vertical-align: middle;
        }

        /* ── Radio ── */
        .radio-offer { width: 18px; height: 18px; accent-color: var(--vx-primary); cursor: pointer; flex-shrink: 0; }

        /* ── Supplier name pill ── */
        .supplier-pill {
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--vx-heading);
        }

        /* ── Action Bar ── */
        .action-bar {
            /* position: fixed; */
            bottom: 0; left: 0; right: 0;
            background: var(--vx-card);
            border-top: 1px solid var(--vx-border);
            padding: 0.75rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            box-shadow: 0 -4px 16px rgba(0,0,0,0.06);
            z-index: 100;
            margin: 0.875rem 1.25rem 1.25rem;    /* Matikan jika position fixed nyala  */
        }
        .progress-info { font-size: 0.8rem; color: var(--vx-muted); flex: 1; min-width: 0; }
        .progress-info strong { color: var(--vx-primary); }

        /* ── Buttons ── */
        .btn-vx {
            background: var(--vx-primary);
            color: #fff;
            border: none;
            border-radius: var(--vx-radius);
            padding: 0.5rem 1.125rem;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s, box-shadow .2s;
            display: inline-flex; align-items: center; gap: 0.375rem;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .btn-vx:hover { background: var(--vx-primary-d); box-shadow: 0 4px 12px rgba(115,103,240,.35); }
        .btn-vx:disabled { background: #c5c3eb; cursor: not-allowed; box-shadow: none; }
        .btn-vx-out {
            background: transparent;
            color: var(--vx-muted);
            border: 1px solid var(--vx-border);
            border-radius: var(--vx-radius);
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all .2s;
            display: inline-flex; align-items: center; gap: 0.375rem;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .btn-vx-out:hover { border-color: var(--vx-primary); color: var(--vx-primary); }

        /* ── Lightbox ── */
        .lb-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.88);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }
        .lb-overlay.show { display: flex; }
        .lb-overlay img { max-width: 92vw; max-height: 88vh; border-radius: 8px; object-fit: contain; }
        .lb-close { position: absolute; top: 16px; right: 20px; color: #fff; font-size: 30px; cursor: pointer; opacity: 0.8; line-height: 1; }
        .lb-close:hover { opacity: 1; }

        /* ── RFQ Modal ── */
        .rfq-table th { background: #fafafa; font-size: 0.72rem; color: var(--vx-muted); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 700; }
        .rfq-table td { font-size: 0.8125rem; vertical-align: middle; }

        .item-group-mobile {
            display: none;
            background: var(--vx-card);
            border: 1px solid var(--vx-border);
            border-radius: var(--vx-radius-lg);
            overflow: hidden;
            box-shadow: var(--vx-shadow-sm);
        }        

        /* ════════════════════════════
           RESPONSIVE
        ════════════════════════════ */
        @media (max-width: 767px) {
            /* Stepper */
            .stepper-desktop { display: none; }
            .stepper-mobile  { display: flex; }

            /* Doc info — 2 col grid */
            .doc-info-grid { grid-template-columns: 1fr 1fr !important; }

            /* Summary bar — stack */
            .summary-bar { flex-direction: column; align-items: flex-start; gap: 2px; }
            .sum-hint { display: none; }

            /* Desktop table → sembunyikan, mobile item-group → tampilkan */
            .offer-table-wrap { display: none !important; }
            .item-group-mobile { display: block !important; }
            .offer-cards { display: flex !important; }

            /* Action bar — compact */
            .progress-info { display: none; }
            .action-bar { justify-content: flex-end; padding: 0.625rem 1rem; }
            .action-bar .btn-vx { padding: 0.5rem 1.25rem; font-size: 0.875rem; }
        }

        @media (min-width: 768px) {
            /* Desktop: sembunyikan mobile item-group */
            .item-group-mobile { display: none !important; }

            /* Desktop table — tampilkan */
            .offer-table-wrap { display: block; }
        }

        @media (max-width: 420px) {
            .items-wrap { margin: 0.75rem 0.75rem 1rem; }
            .summary-bar { margin: 0.75rem 0.75rem 0; }
            .doc-info { padding: 0.75rem 0.875rem; }
            .page-header { padding: 0.625rem 0.875rem; }
            .offer-card-body { grid-template-columns: 1fr; }
            .oc-field.full { grid-column: span 1; }
        }

        /* ── Editable Input ── */
        .input-edit {
            width: 100%;
            border: 1px solid var(--vx-border);
            border-radius: var(--vx-radius);
            padding: 3px 6px;
            font-size: 0.8rem;
            color: var(--vx-heading);
            font-weight: 600;
            text-align: center;
            background: #fff;
            transition: border-color .15s, box-shadow .15s;
            min-width: 60px;
        }
        .input-edit:focus {
            outline: none;
            border-color: var(--vx-primary);
            box-shadow: 0 0 0 2px rgba(115,103,240,.15);
        }
        .input-edit:disabled {
            background: #f5f5f5;
            color: var(--vx-muted);
            cursor: not-allowed;
        }      
        
        /* Di bagian <style> show.blade.php */
        .offer-table tbody tr.row-locked {
            cursor: default !important;
        }
        .offer-table tbody tr.row-locked:hover {
            background: inherit !important;
        }
        .offer-card.card-locked {
            cursor: default !important;
            pointer-events: none;   /* matikan klik seluruh card */
        }
        /* Radio khusus tetap bisa dilihat tapi tidak bisa diklik */
        .radio-offer:disabled {
            pointer-events: none;
        }        
    </style>
</head>

<!-- ── PAGE HEADER ── -->
<div class="page-header">
    <nav aria-label="breadcrumb">
        {{-- <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item d-none d-sm-block"><a href="#">Buying</a></li>
            <li class="breadcrumb-item d-none d-sm-block"><a href="#">Supplier Offer</a></li>
            <li class="breadcrumb-item active">Pilih Penawaran</li>
        </ol> --}}
    </nav>
    <div class="d-flex gap-2">
        <button class="btn-vx-out" onclick="klikBack()">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            <span class="d-none d-sm-inline">Back</span>
        </button>
        <button class="btn-vx-out" onclick="resetAll()">
            <i class="fa-solid fa-rotate-left fa-sm"></i>
            <span class="d-none d-sm-inline">Reset</span>
        </button>
    </div>
</div>

<!-- ── STEPPER DESKTOP ── -->
<div class="stepper-desktop d-none">
    <div class="step-item done">
        <div class="step-num"><i class="fa-solid fa-check fa-xs"></i></div>
        1. PI dibuat
        <div class="step-divider"></div>
    </div>
    <div class="step-item done">
        <div class="step-num"><i class="fa-solid fa-check fa-xs"></i></div>
        2. Supplier menawar
        <div class="step-divider"></div>
    </div>
    <div class="step-item active">
        <div class="step-num">3</div>
        3. Pilih penawaran
        <div class="step-divider"></div>
    </div>
    <div class="step-item">
        <div class="step-num">4</div>
        4. Buat RFQ
    </div>
</div>

<!-- ── STEPPER MOBILE ── -->
<div class="stepper-mobile d-none">
    <div class="step-dots">
        <div class="step-dot done"></div>
        <div class="step-dot done"></div>
        <div class="step-dot active"></div>
        <div class="step-dot"></div>
    </div>
    <div class="step-label">Langkah 3: Pilih Penawaran</div>
</div>

<!-- ── DOC INFO ── -->
<div class="doc-info">
    <div class="row g-2 doc-info-grid" style="grid-template-columns: repeat(5,1fr);">
        {{-- <div class="col-6 col-md doc-field">
            <label>Doc No.</label>
            <div class="doc-val">SO/26/05/007</div>
        </div> --}}
        <div class="col-6 col-md doc-field">
            <label>Tanggal</label>
            <div class="doc-val">{{ $Header->TransDate }}</div>
        </div>
        <div class="col-6 col-md doc-field">
            <label>Ref. No</label>
            <div class="doc-val" style="color:var(--vx-primary);">{{ $Header->Code }}</div>
        </div>
        <div class="col-6 col-md doc-field">
            <label>Status</label>
            <div class="doc-val"><span class="badge-status bs-offer">{{ $Header->Status }}</span></div>
        </div>
        <div class="col-12 col-md doc-field">
            <label>Remarks</label>
            <div class="doc-val text-muted fst-italic" style="font-weight:400;">{{ $Header->Remarks }}</div>
        </div>
    </div>
</div>

<!-- ── SUMMARY BAR ── -->
<div class="summary-bar">
    <div class="d-flex gap-3 flex-wrap">
        <span>Total Item: <strong>{{ $countItems }}</strong></span>
        <span>Dipilih: <strong id="selCount">0</strong> / <strong>{{ $countItems }}</strong></span>
        <span>Penawaran masuk: <strong style="color:var(--vx-primary);">{{ $countDetails }}</strong></span>
    </div>
    <div class="sum-hint"><i class="fa-solid fa-circle-info fa-xs"></i> Pilih 1 penawaran per item, lalu klik "Buat RFQ"</div>
</div>

<!-- ── ITEMS ── -->
<div class="items-wrap" id="itemsWrap" style="margin:0.875rem 1.25rem 1.25rem;">

    {{-- ══ DESKTOP: satu tabel besar ══ --}}
    <div class="offer-table-wrap" style="border:1px solid var(--vx-border);border-radius:var(--vx-radius-lg);overflow:hidden;">
        <table class="offer-table" style="min-width:700px;">
            <thead>
                <tr>
                    <th style="width:36px;">Pilih</th>
                    <th style="width:36px;">No</th>
                    <th style="width:60px;">Foto PI</th>
                    <th style="width:80px;">Foto Supplier</th>
                    <th class="th-l" style="min-width:100px;">Produk</th>
                    <th class="th-l" style="min-width:90px;">Chinese</th>
                    <th style="width:50px;">Qty</th>
                    <th style="width:50px;">UOM</th>
                    <th style="width:60px;">Cur.</th>
                    <th style="width:90px;">Harga</th>
                    <th class="th-l" style="min-width:100px;">Supplier</th>
                    <th class="th-l" style="min-width:80px;">Catatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)

                {{-- ── Group Header Row ── --}}
                <tr style="background:linear-gradient(90deg,#f3f1ff,#faf9ff);border-top:2px solid #e5e1fd;">
                    <td colspan="12" style="padding:0.5rem 1rem;">
                        <div style="display:flex;align-items:center;gap:0.625rem;">
                            <div class="item-no" style="flex-shrink:0;">{{ $item->Ordinal }}</div>
                            <div>
                                <div class="item-title">{{ $item->Product }}</div>
                                <div class="item-subtitle">{{ $item->ProdChinese }} &nbsp;·&nbsp; {{ $item->CountOffers }} penawaran</div>
                            </div>
                            <div class="item-qty" style="margin-left:auto;">
                                Qty: <strong>{{ $item->Qty }}</strong> {{ $item->UOM }}
                            </div>
                        </div>
                    </td>
                </tr>

                {{-- ── Detail Rows ── --}}
                @foreach ($item->Detail as $detail)
                    @php
                        $chinesePhotos = json_decode($detail->PhotoChinese ?? '[]', true);
                        if (!is_array($chinesePhotos)) {
                            $chinesePhotos = $detail->PhotoChinese ? [$detail->PhotoChinese] : [];
                        }
                        $kursCls = match(strtolower($detail->Kurs)) {
                            'usd' => 'usd', 'rmb','cny' => 'rmb', 'sgd' => 'sgd', default => ''
                        };
                    @endphp
                    <tr data-row="{{ $item->Ordinal }}-{{ $detail->Ordinal }}"
                        onclick="selectRow('item_{{ $item->Ordinal }}','{{ $item->Ordinal }}-{{ $detail->Ordinal }}',this)">

                        <td>
                            <input type="radio" class="radio-offer"
                                   name="item_{{ $item->Ordinal }}"
                                   value="{{ $item->Ordinal }}-{{ $detail->Ordinal }}">
                        </td>
                        <td class="text-muted" style="font-size:0.75rem;">
                            {{ $item->Ordinal }}.{{ $detail->Ordinal }}
                        </td>

                        {{-- Foto PI --}}
                        <td>
                            @if($item->Photo)
                                <img class="photo-thumb"
                                     src="{{ asset('upload/PurchaseInquiry/Photo/' . $item->Photo) }}"
                                     onclick="event.stopPropagation();openLb(this.src)"
                                     onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                            @else
                                <div class="no-photo">No<br>Photo</div>
                            @endif
                        </td>

                        {{-- Foto Supplier --}}
                        <td>
                            <div class="multi-photo">
                                @forelse($chinesePhotos as $photo)
                                    <img class="photo-thumb"
                                         src="{{ asset('upload/SupplierOffer/Photo/' . $photo) }}"
                                         onclick="event.stopPropagation();openLb(this.src)"
                                         onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                                @empty
                                    <div class="no-photo">No<br>Photo</div>
                                @endforelse
                            </div>
                        </td>

                        {{-- Produk & Chinese (rowspan tidak perlu, tiap row tampil) --}}
                        <td class="td-l">{{ $item->Product }}</td>
                        <td class="td-l">{{ $item->ProdChinese }}</td>
                        {{-- Qty — editable --}}
                        <td>
                            <input type="number"
                                class="input-edit qty-input"
                                data-row="{{ $item->Ordinal }}-{{ $detail->Ordinal }}"
                                value="{{ $item->Qty }}"
                                min="0.01" step="0.01"
                                onclick="event.stopPropagation()"
                                oninput="updateSel('{{ $item->Ordinal }}-{{ $detail->Ordinal }}','qty',this.value)">
                        </td>
                        <td>{{ $item->UOM }}</td>

                        <td><span class="badge-cur {{ $kursCls }}">{{ $detail->Kurs }}</span></td>
                        {{-- Price — editable --}}
                        <td>
                            <div style="display:flex;align-items:center;gap:4px;justify-content:center;">
                                <input type="number"
                                    class="input-edit price-input"
                                    data-row="{{ $item->Ordinal }}-{{ $detail->Ordinal }}"
                                    value="{{ $detail->Price }}"
                                    min="0" step="0.01"
                                    style="width:80px;flex-shrink:0;"
                                    onclick="event.stopPropagation()"
                                    oninput="updateSel('{{ $item->Ordinal }}-{{ $detail->Ordinal }}','price',this.value)">
                                <span style="width:52px;flex-shrink:0;">
                                    @if($detail->IsCheapest)
                                        <span class="tag-cheap">Termurah</span>
                                    @endif
                                </span>
                            </div>
                        </td>
                        <td class="td-l">{{ $detail->Supplier }}</td>
                        <td class="td-l text-muted" style="font-size:0.75rem;">{{ $detail->Note ?? '-' }}</td>
                    </tr>
                @endforeach

                @endforeach
            </tbody>
        </table>
    </div>

    {{-- ══ MOBILE: cards per item (tetap per item-group) ══ --}}
    @foreach ($items as $item)
    {{-- <div class="item-group d-block d-md-none" data-item="{{ $item->Ordinal }}" style="border:1px solid var(--vx-border);border-radius:var(--vx-radius-lg);overflow:hidden;box-shadow:var(--vx-shadow-sm);"> --}}
    <div class="item-group-mobile" data-item="{{ $item->Ordinal }}" style="display:none; border:1px solid var(--vx-border); border-radius:var(--vx-radius-lg); overflow:hidden; box-shadow:var(--vx-shadow-sm); margin-bottom:1rem;">
        <div class="item-group-header">
            <div class="item-no">{{ $item->Ordinal }}</div>
            <div>
                <div class="item-title">{{ $item->Product }}</div>
                <div class="item-subtitle">{{ $item->ProdChinese }} &nbsp;·&nbsp; {{ $item->CountOffers }} penawaran</div>
            </div>
            <div class="item-qty">Qty: <strong>{{ $item->Qty }}</strong> {{ $item->UOM }}</div>
        </div>
        <div class="offer-cards" id="mob-item-{{ $item->Ordinal }}" style="display:flex;">
            @foreach($item->Detail as $detail)
            @php
                $kursCls = match(strtolower($detail->Kurs)) {
                    'usd' => 'usd', 'rmb','cny' => 'rmb', 'sgd' => 'sgd', default => ''
                };
                $chinesePhotos = json_decode($detail->PhotoChinese ?? '[]', true);
                if (!is_array($chinesePhotos)) $chinesePhotos = $detail->PhotoChinese ? [$detail->PhotoChinese] : [];
            @endphp
            <div class="offer-card"
                 data-row="{{ $item->Ordinal }}-{{ $detail->Ordinal }}"
                 onclick="selectCard('item_{{ $item->Ordinal }}','{{ $item->Ordinal }}-{{ $detail->Ordinal }}',this)">
                <div class="offer-card-top">
                    <input type="radio" class="radio-offer"
                           name="mob_item_{{ $item->Ordinal }}"
                           value="{{ $item->Ordinal }}-{{ $detail->Ordinal }}"
                           onclick="event.stopPropagation()">
                    <div class="offer-card-photos">
                        @if($item->Photo)
                            <img class="photo-thumb lg"
                                 src="{{ asset('upload/PurchaseInquiry/Photo/' . $item->Photo) }}"
                                 onclick="event.stopPropagation();openLb(this.src)"
                                 onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                        @else
                            <div class="no-photo lg">No<br>Photo</div>
                        @endif
                        @forelse($chinesePhotos as $photo)
                            <img class="photo-thumb lg"
                                 src="{{ asset('upload/SupplierOffer/Photo/' . $photo) }}"
                                 onclick="event.stopPropagation();openLb(this.src)"
                                 onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                        @empty
                            <div class="no-photo lg">No<br>Photo</div>
                        @endforelse
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div class="supplier-pill">{{ $detail->Supplier }}</div>
                        <div style="margin-top:3px;">
                            <span class="badge-cur {{ $kursCls }}">{{ $detail->Kurs }}</span>
                        </div>
                    </div>
                    <div style="text-align:right;">
                        <div class="price-val {{ $detail->IsCheapest ? 'cheap' : '' }}">
                            {{ number_format($detail->Price, 2) }}
                        </div>
                        @if($detail->IsCheapest)
                            <div><span class="tag-cheap">Termurah</span></div>
                        @endif
                    </div>
                </div>
                <div class="offer-card-body">
                    <div class="oc-field">
                        <label>No</label>
                        <div class="oc-val text-muted">{{ $item->Ordinal }}.{{ $detail->Ordinal }}</div>
                    </div>
                    <div class="oc-field">
                        <label>Produk</label>
                        <div class="oc-val">{{ $item->ProdChinese }}</div>
                    </div>

                    {{-- Qty editable --}}
                    <div class="oc-field">
                        <label>Qty</label>
                        <input type="number"
                            class="input-edit qty-input"
                            data-row="{{ $item->Ordinal }}-{{ $detail->Ordinal }}"
                            value="{{ $item->Qty }}"
                            min="0.01" step="0.01"
                            onclick="event.stopPropagation()"
                            oninput="updateSel('{{ $item->Ordinal }}-{{ $detail->Ordinal }}','qty',this.value)">
                    </div>

                    {{-- Price editable --}}
                    <div class="oc-field">
                        <label>Harga ({{ $detail->Kurs }})</label>
                        <input type="number"
                            class="input-edit price-input"
                            data-row="{{ $item->Ordinal }}-{{ $detail->Ordinal }}"
                            value="{{ $detail->Price }}"
                            min="0" step="0.01"
                            onclick="event.stopPropagation()"
                            oninput="updateSel('{{ $item->Ordinal }}-{{ $detail->Ordinal }}','price',this.value)">
                    </div>

                    @if($detail->Note)
                    <div class="oc-field full">
                        <label>Catatan</label>
                        <div class="oc-val text-muted">{{ $detail->Note }}</div>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endforeach

</div>

<!-- ── ACTION BAR ── -->
{{-- <div class="action-bar">
    <div class="progress-info">
        @if($mode === 'sent')
            <span style="color:var(--vx-success);">
                <i class="fa-solid fa-circle-check fa-sm"></i> RFQ sudah dikirim
            </span>
        @elseif($mode === 'view')
            <span class="badge-status bs-draft">Draft</span>
            &nbsp; Pencet <strong>Edit</strong> untuk mengubah pilihan
        @else
            Dipilih: <strong id="selCountBar">0</strong> / <strong>{{ $countItems }}</strong>
            &nbsp;·&nbsp; <span id="progressMsg" class="text-muted">Pilih semua item</span>
        @endif
    </div>

    <div class="d-flex gap-2 align-items-center">
        <button class="btn-vx-out" onclick="klikBack()">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            <span class="d-none d-sm-inline">Back</span>
        </button>

        @if($mode === 'create')
            <button class="btn-vx-out" onclick="doReset()">
                <i class="fa-solid fa-rotate-left fa-sm"></i>
                <span class="d-none d-sm-inline">Reset</span>
            </button>
            <button class="btn-vx" id="btnSave" disabled onclick="openConfirmModal('save')">
                <i class="fa-solid fa-floppy-disk fa-sm"></i> Simpan Draft
            </button>

        @elseif($mode === 'view')

            <button class="btn-vx-out" id="btnEdit" onclick="enterEditMode()">
                <i class="fa-solid fa-pen fa-sm"></i> Edit
            </button>
            <button class="btn-vx" id="btnSubmit" onclick="openConfirmModal('submit')">
                <i class="fa-solid fa-paper-plane fa-sm"></i> Submit &amp; Kirim
            </button>

        @elseif($mode === 'edit')
        @endif
        <button class="btn-vx-out d-none" id="btnCancelEdit" onclick="cancelEditMode()">
            <i class="fa-solid fa-xmark fa-sm"></i> Batal Edit
        </button>
        <button class="btn-vx d-none" id="btnUpdate" disabled onclick="openConfirmModal('update')">
            <i class="fa-solid fa-floppy-disk fa-sm"></i> Update RFQ
        </button>

    </div>
</div> --}}
<!-- ── ACTION BAR ── -->
<div class="action-bar">
    <div class="progress-info">
        @if($mode === 'sent')
            <span style="color:var(--vx-success);">
                <i class="fa-solid fa-circle-check fa-sm"></i> RFQ sudah dikirim
            </span>
        @elseif($mode === 'view')
            <span class="badge-status bs-draft">Draft</span>
            &nbsp; Pencet <strong>Edit</strong> untuk mengubah pilihan
        @else
            Dipilih: <strong id="selCountBar">0</strong> / <strong>{{ $countItems }}</strong>
            &nbsp;·&nbsp; <span id="progressMsg" class="text-muted">Pilih semua item</span>
        @endif
    </div>

    <div class="d-flex gap-2 align-items-center">
        <button class="btn-vx-out" onclick="klikBack()">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            <span class="d-none d-sm-inline">Back</span>
        </button>

        @if($mode === 'create')
            <button class="btn-vx-out" onclick="doReset()">
                <i class="fa-solid fa-rotate-left fa-sm"></i>
                <span class="d-none d-sm-inline">Reset</span>
            </button>
            <button class="btn-vx" id="btnSave" disabled onclick="openConfirmModal('save')">
                <i class="fa-solid fa-floppy-disk fa-sm"></i> Simpan Draft
            </button>

        @elseif($mode === 'view')
            {{-- ── PRINT — muncul karena ID_RFQ sudah ada ── --}}
            <button class="btn-vx-out" onclick="doPrint()">
                <i class="fa-solid fa-print fa-sm"></i>
                <span class="d-none d-sm-inline">Print</span>
            </button>

            <button class="btn-vx-out" id="btnEdit" onclick="enterEditMode()">
                <i class="fa-solid fa-pen fa-sm"></i> Edit
            </button>
            <button class="btn-vx" id="btnSubmit" onclick="openConfirmModal('submit')">
                <i class="fa-solid fa-paper-plane fa-sm"></i> Submit &amp; Kirim
            </button>

        @elseif($mode === 'sent')
            {{-- ── PRINT — tetap ada di mode sent ── --}}
            <button class="btn-vx-out" onclick="doPrint()">
                <i class="fa-solid fa-print fa-sm"></i>
                <span class="d-none d-sm-inline">Print</span>
            </button>
        @endif

        {{-- Tombol Update & Batal Edit (dikontrol JS) --}}
        <button class="btn-vx-out d-none" id="btnCancelEdit" onclick="cancelEditMode()">
            <i class="fa-solid fa-xmark fa-sm"></i> Batal Edit
        </button>
        <button class="btn-vx d-none" id="btnUpdate" disabled onclick="openConfirmModal('update')">
            <i class="fa-solid fa-floppy-disk fa-sm"></i> Update RFQ
        </button>
    </div>
</div>

<!-- ── LIGHTBOX ── -->
<div class="lb-overlay" id="lbOverlay" onclick="closeLb()">
    <span class="lb-close">&times;</span>
    <img id="lbImg" src="" alt="Preview">
</div>

<!-- ── RFQ MODAL ── -->
{{-- <div class="modal fade" id="rfqModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:10px;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-6" id="rfqModalTitle">Konfirmasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3" style="font-size:0.8rem;" id="rfqModalDesc"></p>
                <div class="table-responsive">
                    <table class="table table-bordered rfq-table">
                        <thead>
                            <tr>
                                <th>No</th><th>Produk</th><th>Supplier</th>
                                <th>Currency</th><th>Qty</th><th>Harga</th>
                            </tr>
                        </thead>
                        <tbody id="rfqBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-vx-out" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark fa-sm"></i> Batal
                </button>
                <button class="btn-vx" id="rfqModalAction">Konfirmasi</button>
            </div>
        </div>
    </div>
</div> --}}

<div class="modal fade" id="rfqModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:10px;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-6" id="rfqModalTitle">Konfirmasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3" style="font-size:0.8rem;" id="rfqModalDesc"></p>
                <div class="table-responsive">
                    <table class="table table-bordered rfq-table">
                        <thead>
                            <tr>
                                <th>No</th><th>Produk</th><th>Supplier</th>
                                <th>Currency</th><th>Qty</th><th>Harga</th>
                            </tr>
                        </thead>
                        <tbody id="rfqBody"></tbody>
                    </table>
                </div>
                {{-- Input email supplier, muncul hanya saat mode submit --}}
                <div id="emailSection" style="display:none;"></div>
            </div>
            <div class="modal-footer">
                <button class="btn-vx-out" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark fa-sm"></i> Batal
                </button>
                <button class="btn-vx" id="rfqModalAction">Konfirmasi</button>
            </div>
        </div>
    </div>
</div>
<script>
// ── Konstanta dari Blade ───────────────────────────────────────────
const TOTAL      = {{ $countItems }};
const ID_RFQ     = {{ $Header->idRFQ ?? 'null' }};
const ID_PI      = '{{ $Header->SW }}';
// const ID_SO      = {{ $Header->idSO }};
const INIT_MODE  = '{{ $mode }}';   // 'create' | 'view' | 'sent'

const sel  = {};
const data = @json($jsData);
const saved = @json($savedSelections ?? []);   // { "1-2": {ItemOrdinal,DetailOrdinal,Qty,Price,...} }

// State aktif saat ini (bisa berubah saat enterEditMode / cancelEditMode)
let currentMode = INIT_MODE;

// ══════════════════════════════════════════════════════════
// INIT: saat halaman dimuat
// ══════════════════════════════════════════════════════════
(function init() {
    if (currentMode === 'view' || currentMode === 'sent') {
        // Restore centangan dari data tersimpan
        restoreSaved();
        // Kunci semua input
        // setInputsDisabled(true);
        setAllDisabled(true);
    }
    // Mode create: semua input aktif, tidak perlu restore
    updateUI();
})();

// ══════════════════════════════════════════════════════════
// RESTORE pilihan tersimpan dari rfqitem
// ══════════════════════════════════════════════════════════
function restoreSaved() {
    Object.keys(saved).forEach(rowKey => {
        const s = saved[rowKey];

        // rowKey langsung cocok dengan jsData key, tidak perlu cari
        if (!data[rowKey]) {
            console.warn('rowKey tidak ada di jsData:', rowKey);
            return;
        }

        const d = data[rowKey];

        // Terapkan qty & harga dari rfqitem ke input
        document.querySelectorAll(`.qty-input[data-row="${rowKey}"]`)
            .forEach(el => el.value = s.Qty);
        document.querySelectorAll(`.price-input[data-row="${rowKey}"]`)
            .forEach(el => el.value = s.Price);

        data[rowKey].qty       = parseFloat(s.Qty);
        data[rowKey].harga_raw = parseFloat(s.Price);

        // Tandai terpilih di sel
        sel[d.item] = { ...data[rowKey], key: rowKey };

        // Visual highlight baris & card
        highlightRow(rowKey, true);
    });
}

// ══════════════════════════════════════════════════════════
// HIGHLIGHT baris / card
// ══════════════════════════════════════════════════════════
function highlightRow(rowKey, checked) {
    const tr = document.querySelector(`tr[data-row="${rowKey}"]`);
    if (tr) {
        tr.classList.toggle('sel-row', checked);
        const r = tr.querySelector('input[type=radio]');
        if (r) r.checked = checked;
    }
    const card = document.querySelector(`.offer-card[data-row="${rowKey}"]`);
    if (card) {
        card.classList.toggle('sel-card', checked);
        const r = card.querySelector('input[type=radio]');
        if (r) r.checked = checked;
    }
}

// ══════════════════════════════════════════════════════════
// KUNCI / BUKA semua input qty & harga
// ══════════════════════════════════════════════════════════
function setInputsDisabled(disabled) {
    document.querySelectorAll('.qty-input, .price-input')
        .forEach(el => el.disabled = disabled);
}

function setRadiosDisabled(disabled) {
    document.querySelectorAll('.radio-offer')
        .forEach(el => {
            el.disabled = disabled;
            el.style.cursor = disabled ? 'not-allowed' : 'pointer';
            el.style.opacity = disabled ? '0.4' : '1';
        });
}

// Panggil keduanya sekaligus
function setAllDisabled(disabled) {
    setRadiosDisabled(disabled);
    setInputsDisabled(disabled);

    // Tambah/hapus class locked pada row & card
    document.querySelectorAll('tr[data-row]')
        .forEach(r => r.classList.toggle('row-locked', disabled));
    document.querySelectorAll('.offer-card')
        .forEach(c => {
            c.classList.toggle('card-locked', disabled);
            // pointer-events via style karena toggle class tidak selalu cukup di iOS
            c.style.pointerEvents = disabled ? 'none' : '';
            c.style.cursor        = disabled ? 'default' : 'pointer';
        });    
}

// Kunci klik baris di mode view/sent
function canSelect() {
    return currentMode === 'create' || currentMode === 'edit';
}

// ══════════════════════════════════════════════════════════
// SELECT baris (desktop)
// ══════════════════════════════════════════════════════════
function selectRow(name, val, tr) {
    console.log(canSelect());
    
    if (!canSelect()) return;
    const d = data[val];
    sel[d.item] = { ...d, key: val };

    document.querySelectorAll(`tr[data-row]`).forEach(r => {
        if (data[r.dataset.row]?.item === d.item) r.classList.remove('sel-row');
    });
    tr.classList.add('sel-row');
    tr.querySelector('input[type=radio]').checked = true;
    updateUI();
}

// SELECT card (mobile)
function selectCard(name, val, card) {
    if (!canSelect()) return;
    const d = data[val];
    sel[d.item] = { ...d, key: val };
    card.closest('.offer-cards').querySelectorAll('.offer-card')
        .forEach(c => c.classList.remove('sel-card'));
    card.classList.add('sel-card');
    card.querySelector('input[type=radio]').checked = true;
    updateUI();
}

// ══════════════════════════════════════════════════════════
// ENTER EDIT MODE (dari mode 'view')
// ══════════════════════════════════════════════════════════
// function enterEditMode() {
//     currentMode = 'edit';

//     // Buka input
//     setInputsDisabled(false);
//     setAllDisabled(false);

//     // Sembunyikan tombol Edit & Submit, tampilkan Batal Edit & Update
//     document.getElementById('btnEdit')?.classList.add('d-none');
//     document.getElementById('btnSubmit')?.classList.add('d-none');
//     document.getElementById('btnCancelEdit')?.classList.remove('d-none');
//     document.getElementById('btnUpdate')?.classList.remove('d-none');

//     // Update progress info
//     document.querySelector('.progress-info').innerHTML =
//         `Dipilih: <strong id="selCountBar">${Object.keys(sel).length}</strong> / <strong>${TOTAL}</strong>
//          &nbsp;·&nbsp; <span id="progressMsg">Pilih ulang jika perlu</span>`;

//     updateUI();
// }
function enterEditMode() {
    currentMode = 'edit';
    setInputsDisabled(false);
    setAllDisabled(false);

    document.getElementById('btnEdit')?.classList.add('d-none');
    document.getElementById('btnSubmit')?.classList.add('d-none');
    document.getElementById('btnCancelEdit')?.classList.remove('d-none');
    document.getElementById('btnUpdate')?.classList.remove('d-none');

    // Sembunyikan print saat mode edit
    document.getElementById('btnPrint')?.classList.add('d-none');

    document.querySelector('.progress-info').innerHTML =
        `Dipilih: <strong id="selCountBar">${Object.keys(sel).length}</strong> / <strong>${TOTAL}</strong>
         &nbsp;·&nbsp; <span id="progressMsg">Pilih ulang jika perlu</span>`;

    updateUI();
}

// ══════════════════════════════════════════════════════════
// CANCEL EDIT MODE — kembali ke view, restore saved
// ══════════════════════════════════════════════════════════
// function cancelEditMode() {
//     currentMode = 'view';

//     // Reset semua ke original, lalu restore saved
//     hardReset();
//     restoreSaved();
//     // setInputsDisabled(true);
//     setAllDisabled(true);

//     // Balik tombol
//     document.getElementById('btnEdit')?.classList.remove('d-none');
//     document.getElementById('btnSubmit')?.classList.remove('d-none');
//     document.getElementById('btnCancelEdit')?.classList.add('d-none');
//     document.getElementById('btnUpdate')?.classList.add('d-none');

//     document.querySelector('.progress-info').innerHTML =
//         `<span class="badge-status bs-draft">Draft</span>
//          &nbsp; Pencet <strong>Edit</strong> untuk mengubah pilihan`;
// }
function cancelEditMode() {
    currentMode = 'view';
    hardReset();
    restoreSaved();
    setAllDisabled(true);

    document.getElementById('btnEdit')?.classList.remove('d-none');
    document.getElementById('btnSubmit')?.classList.remove('d-none');
    document.getElementById('btnCancelEdit')?.classList.add('d-none');
    document.getElementById('btnUpdate')?.classList.add('d-none');

    // Tampilkan kembali print saat batal edit
    document.getElementById('btnPrint')?.classList.remove('d-none');

    document.querySelector('.progress-info').innerHTML =
        `<span class="badge-status bs-draft">Draft</span>
         &nbsp; Pencet <strong>Edit</strong> untuk mengubah pilihan`;
}

// ══════════════════════════════════════════════════════════
// RESET — bersihkan semua pilihan & kembalikan ke original SO
// ══════════════════════════════════════════════════════════
function doReset() {
    if (!canSelect()) return;
    hardReset();
    updateUI();
}

function hardReset() {
    document.querySelectorAll('.radio-offer').forEach(r => r.checked = false);
    document.querySelectorAll('tr[data-row]').forEach(r => r.classList.remove('sel-row'));
    document.querySelectorAll('.offer-card').forEach(c => c.classList.remove('sel-card'));
    Object.keys(data).forEach(rowKey => {
        const d = data[rowKey];
        document.querySelectorAll(`.qty-input[data-row="${rowKey}"]`)
            .forEach(el => el.value = d.qty_original);
        document.querySelectorAll(`.price-input[data-row="${rowKey}"]`)
            .forEach(el => el.value = d.price_original);
        data[rowKey].qty       = d.qty_original;
        data[rowKey].harga_raw = d.price_original;
    });
    for (const k in sel) delete sel[k];
}

// ══════════════════════════════════════════════════════════
// UPDATE UI (counter & enable/disable tombol)
// ══════════════════════════════════════════════════════════
function updateUI() {
    const cnt = Object.keys(sel).length;

    const elCount    = document.getElementById('selCount');
    const elCountBar = document.getElementById('selCountBar');
    const elMsg      = document.getElementById('progressMsg');
    if (elCount)    elCount.textContent    = cnt;
    if (elCountBar) elCountBar.textContent = cnt;

    const allSelected = cnt === TOTAL;
    if (elMsg) {
        elMsg.textContent = allSelected
            ? '✓ Semua item sudah dipilih'
            : `${TOTAL - cnt} item belum dipilih`;
        elMsg.style.color = allSelected ? 'var(--vx-success)' : '';
    }

    // Aktifkan tombol yang relevan
    const btnSave   = document.getElementById('btnSave');
    const btnUpdate = document.getElementById('btnUpdate');
    if (btnSave)   btnSave.disabled   = !allSelected;
    if (btnUpdate) btnUpdate.disabled = !allSelected;
}

// ══════════════════════════════════════════════════════════
// SYNC input qty/harga → sel & data
// ══════════════════════════════════════════════════════════
function updateSel(rowKey, field, value) {
    const d = data[rowKey];
    if (!d) return;
    if (field === 'qty')   data[rowKey].qty       = parseFloat(value) || 0;
    if (field === 'price') data[rowKey].harga_raw  = parseFloat(value) || 0;
    if (sel[d.item]?.key === rowKey) {
        if (field === 'qty')   sel[d.item].qty       = parseFloat(value) || 0;
        if (field === 'price') sel[d.item].harga_raw  = parseFloat(value) || 0;
    }
}

// ══════════════════════════════════════════════════════════
// BUILD PAYLOAD dari sel terkini
// ══════════════════════════════════════════════════════════
function buildPayload() {
    return {
        id_purchaseinquiry: ID_PI,
        // id_so             : ID_SO,
        selections        : Object.keys(sel).sort((a, b) => a - b).map((itemNo, i) => {
            const d     = sel[itemNo];
            const qtyEl = document.querySelector(`.qty-input[data-row="${d.key}"]`);
            const prEl  = document.querySelector(`.price-input[data-row="${d.key}"]`);
            return {
                item_ordinal    : d.item,
                link_id         : d.linkID,
                link_ord        : d.linkOrd,
                detail_ordinal  : d.detailOrd,
                supplier        : d.supplier,
                currency        : d.cur,
                qty             : qtyEl ? parseFloat(qtyEl.value)  : d.qty,
                price           : prEl  ? parseFloat(prEl.value)   : d.harga_raw,
                product         : d.produk,
                product_chinese : d.chinese,
                uom             : d.uom,
            };
        })
    };
}

// ══════════════════════════════════════════════════════════
// MODAL KONFIRMASI
// ══════════════════════════════════════════════════════════
// function openConfirmModal(mode) {
//     const cfg = {
//         save   : { title:'Simpan Draft RFQ',    desc:'Pilihan berikut akan disimpan:',                   btnLabel:'Simpan Draft',    icon:'fa-floppy-disk', fn: doSave   },
//         update : { title:'Update RFQ',          desc:'Data RFQ akan diperbarui dengan pilihan berikut:', btnLabel:'Update RFQ',      icon:'fa-floppy-disk', fn: doSave   },
//         submit : { title:'Submit & Kirim RFQ',  desc:'RFQ dikirim ke supplier. Pastikan sudah benar:',   btnLabel:'Kirim ke Supplier',icon:'fa-paper-plane', fn: doSubmit },
//     };
//     const c = cfg[mode];
//     document.getElementById('rfqModalTitle').textContent = c.title;
//     document.getElementById('rfqModalDesc').textContent  = c.desc;
//     const btn = document.getElementById('rfqModalAction');
//     btn.innerHTML = `<i class="fa-solid ${c.icon} fa-sm"></i> ${c.btnLabel}`;
//     btn.onclick   = c.fn;

//     // Isi preview tabel
//     const tbody = document.getElementById('rfqBody');
//     tbody.innerHTML = '';

//     // Untuk submit dari mode view, ambil dari saved bukan dari sel kosong
//     const rows = (mode === 'submit' && currentMode === 'view')
//         ? Object.values(saved)
//         : Object.keys(sel).sort((a,b)=>a-b).map(k => sel[k]);

//     rows.forEach((d, i) => {
//         // Normalkan property (bisa dari sel atau dari saved DB)
//         const rowKey = d.key ?? null;
//         const produk  = d.produk   ?? d.Product         ?? '';
//         const chinese = d.chinese  ?? d.ProductChinese  ?? '';
//         const sup     = d.supplier ?? d.Supplier        ?? '';
//         const cur     = d.cur      ?? d.Currency        ?? '';
//         const uom     = d.uom      ?? d.UOM             ?? '';
//         const qty     = rowKey
//             ? parseFloat(document.querySelector(`.qty-input[data-row="${rowKey}"]`)?.value  ?? d.qty   ?? d.Qty)
//             : parseFloat(d.Qty   ?? d.qty   ?? 0);
//         const price   = rowKey
//             ? parseFloat(document.querySelector(`.price-input[data-row="${rowKey}"]`)?.value ?? d.harga_raw ?? d.Price)
//             : parseFloat(d.Price ?? d.harga_raw ?? 0);

//         tbody.innerHTML += `<tr>
//             <td>${i + 1}</td>
//             <td>
//                 <div style="font-weight:500;">${produk}</div>
//                 <div style="font-size:0.75rem;color:var(--vx-muted);">${chinese}</div>
//             </td>
//             <td>${sup}</td>
//             <td><span class="badge-cur ${cur.toLowerCase()}">${cur}</span></td>
//             <td style="text-align:right;">${qty.toLocaleString('id-ID',{minimumFractionDigits:2})} ${uom}</td>
//             <td style="text-align:right;font-weight:700;">
//                 ${price.toLocaleString('en-US',{minimumFractionDigits:2})}
//             </td>
//         </tr>`;
//     });

//     new bootstrap.Modal(document.getElementById('rfqModal')).show();
// }

function openConfirmModal(mode) {
    const cfg = {
        save   : { title:'Simpan Draft RFQ',    desc:'Pilihan berikut akan disimpan:',                   btnLabel:'Simpan Draft',     icon:'fa-floppy-disk', fn: doSave   },
        update : { title:'Update RFQ',          desc:'Data RFQ akan diperbarui dengan pilihan berikut:', btnLabel:'Update RFQ',       icon:'fa-floppy-disk', fn: doSave   },
        submit : { title:'Submit & Kirim RFQ',  desc:'RFQ akan dikirim ke supplier berikut:',            btnLabel:'Kirim ke Supplier', icon:'fa-paper-plane', fn: doSubmit },
    };
    const c = cfg[mode];
    document.getElementById('rfqModalTitle').textContent = c.title;
    document.getElementById('rfqModalDesc').textContent  = c.desc;
    const btn = document.getElementById('rfqModalAction');
    btn.innerHTML = `<i class="fa-solid ${c.icon} fa-sm"></i> ${c.btnLabel}`;
    btn.onclick   = c.fn;

    // Isi preview tabel
    const tbody = document.getElementById('rfqBody');
    tbody.innerHTML = '';

    const rows = (mode === 'submit' && currentMode === 'view')
        ? Object.values(saved)
        : Object.keys(sel).sort((a,b)=>a-b).map(k => sel[k]);

    rows.forEach((d, i) => {
        const rowKey = d.key ?? null;
        const produk  = d.produk   ?? d.Product         ?? '';
        const chinese = d.chinese  ?? d.ProductChinese  ?? '';
        const sup     = d.supplier ?? d.Supplier        ?? '';
        const cur     = d.cur      ?? d.Currency        ?? '';
        const uom     = d.uom      ?? d.UOM             ?? '';
        const qty     = rowKey
            ? parseFloat(document.querySelector(`.qty-input[data-row="${rowKey}"]`)?.value  ?? d.qty   ?? d.Qty)
            : parseFloat(d.Qty   ?? d.qty   ?? 0);
        const price   = rowKey
            ? parseFloat(document.querySelector(`.price-input[data-row="${rowKey}"]`)?.value ?? d.harga_raw ?? d.Price)
            : parseFloat(d.Price ?? d.harga_raw ?? 0);

        tbody.innerHTML += `<tr>
            <td>${i + 1}</td>
            <td>
                <div style="font-weight:500;">${produk}</div>
                <div style="font-size:0.75rem;color:var(--vx-muted);">${chinese}</div>
            </td>
            <td>${sup}</td>
            <td><span class="badge-cur ${cur.toLowerCase()}">${cur}</span></td>
            <td style="text-align:right;">${qty.toLocaleString('id-ID',{minimumFractionDigits:2})} ${uom}</td>
            <td style="text-align:right;font-weight:700;">
                ${price.toLocaleString('en-US',{minimumFractionDigits:2})}
            </td>
        </tr>`;
    });

    // ── Bangun input email (satu input, bisa multiple) ──
    const emailSection = document.getElementById('emailSection');
    if (mode === 'submit') {
        emailSection.innerHTML = `
            <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid #dbdade;">
                <label style="font-size:0.72rem;font-weight:700;color:#a8aaae;
                            text-transform:uppercase;letter-spacing:0.5px;
                            display:block;margin-bottom:6px;">
                    <i class="fa-solid fa-envelope fa-xs" style="color:#7367f0;margin-right:4px;"></i>
                    Kirim Email Ke
                </label>
                <input type="text"
                    id="rfqEmailTo"
                    class="form-control form-control-sm"
                    placeholder="email1@supplier.com, email2@supplier.com"
                    style="font-size:0.8125rem;">
                <div style="font-size:0.72rem;color:#a8aaae;margin-top:4px;">
                    <i class="fa-solid fa-circle-info fa-xs"></i>
                    Pisahkan dengan koma jika lebih dari 1 email. Kosongkan untuk tidak kirim email.
                </div>
            </div>`;
        emailSection.style.display = 'block';
    } else {
        emailSection.style.display = 'none';
        emailSection.innerHTML = '';
    }

    new bootstrap.Modal(document.getElementById('rfqModal')).show();
}

// ══════════════════════════════════════════════════════════
// AJAX: Simpan / Update Draft
// ══════════════════════════════════════════════════════════
function doSave() {
    $.ajax({
        type       : 'POST',
        url        : '/Buying/RequestQuotation/save',
        contentType: 'application/json',
        data       : JSON.stringify(buildPayload()),
        headers    : { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        beforeSend : () => showBlockUI(),
        success(res) {
            hideBlockUI();
            bootstrap.Modal.getInstance(document.getElementById('rfqModal'))?.hide();
            Swal.fire({
                icon : res.success ? 'success' : 'error',
                title: res.success ? 'Berhasil!' : 'Gagal',
                text : res.message
            }).then(() => { if (res.success) location.reload(); });
        },
        error(xhr) {
            hideBlockUI();
            Swal.fire({ icon:'error', title:'Error', text: xhr?.responseJSON?.message ?? 'Server error' });
        }
    });
}

// ══════════════════════════════════════════════════════════
// AJAX: Submit RFQ
// ══════════════════════════════════════════════════════════
// function doSubmit() {
//     $.ajax({
//         type       : 'POST',
//         url        : '/Buying/RequestQuotation/submit',
//         contentType: 'application/json',
//         data       : JSON.stringify({ id_rfq: ID_RFQ }),
//         headers    : { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
//         beforeSend : () => showBlockUI(),
//         success(res) {
//             hideBlockUI();
//             bootstrap.Modal.getInstance(document.getElementById('rfqModal'))?.hide();
//             Swal.fire({
//                 icon : res.success ? 'success' : 'error',
//                 title: res.success ? 'RFQ Dikirim!' : 'Gagal',
//                 text : res.message
//             }).then(() => { if (res.success) location.reload(); });
//         },
//         error(xhr) {
//             hideBlockUI();
//             Swal.fire({ icon:'error', title:'Error', text: xhr?.responseJSON?.message ?? 'Server error' });
//         }
//     });
// }

function doPrint() {
    let id_rfq = ID_RFQ;
    let printURL = `/Buying/RequestQuotation/print?id_rfq=${id_rfq}`;
    window.open(printURL, '_blank');
    return   
}

function doSubmit() {
    const emailRaw = document.getElementById('rfqEmailTo')?.value?.trim() ?? '';

    $.ajax({
        type       : 'POST',
        url        : '/Buying/RequestQuotation/submit',
        contentType: 'application/json',
        data       : JSON.stringify({
            id_rfq  : ID_RFQ,
            emails  : emailRaw    // string: "a@b.com, c@d.com" atau kosong
        }),
        headers    : { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        beforeSend : () => showBlockUI(),
        success(res) {
            hideBlockUI();
            bootstrap.Modal.getInstance(document.getElementById('rfqModal'))?.hide();
            Swal.fire({
                icon : res.success ? 'success' : 'error',
                title: res.success ? 'RFQ Dikirim!' : 'Gagal',
                text : res.message
            }).then(() => { if (res.success) location.reload(); });
        },
        error(xhr) {
            hideBlockUI();
            Swal.fire({ icon:'error', title:'Error', text: xhr?.responseJSON?.message ?? 'Server error' });
        }
    });
}

// ── Lightbox ──────────────────────────────────────────────
function openLb(src) {
    document.getElementById('lbImg').src = src;
    document.getElementById('lbOverlay').classList.add('show');
}
function closeLb() { document.getElementById('lbOverlay').classList.remove('show'); }
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLb(); });
</script>