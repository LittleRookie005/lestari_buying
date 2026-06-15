{{-- TAMPILAN DEPAN DASHBOARD --}}
{{-- Flow: PI → Supplier Offer → RPI Final → RFQ → Quotation → PO → Invoice → SJ → Confirm --}}

<style>
    :root {
        --bd-dark: #2c2738;
        --bd-purple: #7367f0;
        --bd-purple-l: #ebe9fd;
        --bd-green: #28c76f;
        --bd-orange: #ff9f43;
        --bd-cyan: #00cfe8;
        --bd-red: #ea5455;
        --bd-blue: #1e40af;
        --bd-border: #e4e6ea;
        --bd-muted: #a8aaae;
        --bd-text: #2c2738;
        --bd-bg: #f8f7fa;
        --bd-radius: 10px;
        --bd-shadow: 0 2px 12px rgba(0,0,0,.06);
    }

    .bd-wrap { padding: 1.25rem; }

    /* ── Role Banner ── */
    .role-banner {
        display: flex; align-items: center; gap: .75rem;
        padding: .625rem 1rem; border-radius: var(--bd-radius);
        margin-bottom: 1.25rem; font-size: .78rem; font-weight: 600;
        border: 1px solid var(--bd-border);
    }
    .role-banner i { font-size: 1rem; }
    .role-banner-buyer { background: #eff6ff; color: #1e40af; border-color: #bfdbfe; }
    .role-banner-supplier { background: #fef3c7; color: #92400e; border-color: #fde68a; }
    .role-banner-superuser { background: #f0fdf4; color: #166534; border-color: #bbf7d0; }
    .role-badge { font-size: .6rem; font-weight: 700; padding: 2px 8px; border-radius: 10px; text-transform: uppercase; letter-spacing: .5px; }
    .role-badge-buyer { background: #1e40af; color: #fff; }
    .role-badge-supplier { background: #92400e; color: #fff; }
    .role-badge-superuser { background: #166534; color: #fff; }

    /* ── Pipeline Tracker ── */
    .pipeline-section { margin-bottom: 1.5rem; }
    .pipeline-section-title {
        font-size: .8rem; font-weight: 700; color: var(--bd-text);
        text-transform: uppercase; letter-spacing: .8px; margin-bottom: .75rem;
        display: flex; align-items: center; gap: .5rem;
    }
    .pipeline-section-title i { color: var(--bd-purple); }
    .pipeline-track {
        display: flex; align-items: stretch; gap: 0;
        background: #fff; border: 1px solid var(--bd-border);
        border-radius: var(--bd-radius); overflow: hidden;
        box-shadow: var(--bd-shadow); position: relative;
    }
    .pipe-stage {
        flex: 1; padding: .875rem .75rem; text-align: center; position: relative;
        border-right: 1px solid var(--bd-border); cursor: pointer;
        transition: background .2s; display: flex; flex-direction: column;
        align-items: center; justify-content: center; min-height: 110px;
    }
    .pipe-stage:last-child { border-right: none; }
    .pipe-stage:hover { background: #faf9ff; }
    .pipe-stage::after {
        content: ''; position: absolute; right: -10px; top: 50%; transform: translateY(-50%);
        width: 0; height: 0; border-top: 14px solid transparent; border-bottom: 14px solid transparent;
        border-left: 10px solid var(--bd-border); z-index: 2;
    }
    .pipe-stage:last-child::after { display: none; }
    .pipe-stage::before {
        content: ''; position: absolute; right: -9px; top: 50%; transform: translateY(-50%);
        width: 0; height: 0; border-top: 14px solid transparent; border-bottom: 14px solid transparent;
        border-left: 10px solid #fff; z-index: 3;
    }
    .pipe-stage:last-child::before { display: none; }
    .pipe-stage:hover::before { border-left-color: #faf9ff; }

    .pipe-stage.view-only { cursor: default; opacity: .75; }
    .pipe-stage.view-only:hover { background: #fff; }
    .pipe-stage.view-only::before { border-left-color: #fff !important; }
    .pipe-viewonly-tag {
        font-size: .5rem; font-weight: 700; color: #fff; background: var(--bd-muted);
        padding: 1px 5px; border-radius: 6px; margin-top: 3px; text-transform: uppercase; letter-spacing: .3px;
    }
    .pipe-icon {
        width: 36px; height: 36px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px; margin-bottom: 6px; transition: transform .2s;
    }
    .pipe-stage:hover .pipe-icon { transform: scale(1.1); }
    .pipe-stage.view-only:hover .pipe-icon { transform: none; }
    .pipe-num { font-size: 1.25rem; font-weight: 800; color: var(--bd-text); line-height: 1; }
    .pipe-label { font-size: .65rem; font-weight: 700; color: var(--bd-muted); text-transform: uppercase; letter-spacing: .4px; margin-top: 3px; }
    .pipe-label-cn { font-size: .55rem; color: #c8c8c8; }
    .pipe-sub { display: flex; gap: 6px; justify-content: center; margin-top: 5px; flex-wrap: wrap; }
    .pipe-badge { font-size: .58rem; font-weight: 600; padding: 1px 6px; border-radius: 10px; white-space: nowrap; }

    .stage-pi .pipe-icon    { background: #fef3c7; color: #92400e; }
    .stage-so .pipe-icon    { background: #fff7ed; color: #c2410c; }
    .stage-rpif .pipe-icon  { background: #ccfbf1; color: #0f766e; }
    .stage-rfq .pipe-icon   { background: #dbeafe; color: #1e40af; }
    .stage-quo .pipe-icon   { background: #e0e7ff; color: #3730a3; }
    .stage-po .pipe-icon    { background: var(--bd-purple-l); color: var(--bd-purple); }
    .stage-inv .pipe-icon   { background: #fce7f3; color: #be185d; }
    .stage-sj .pipe-icon    { background: #d1fae5; color: #065f46; }
    .stage-scan .pipe-icon  { background: #dbeafe; color: #1e40af; }

    /* ── Stat Cards ── */
    .stat-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: .875rem; margin-bottom: 1.25rem; }
    .stat-card {
        background: #fff; border: 1px solid var(--bd-border); border-radius: var(--bd-radius);
        padding: 1rem 1.125rem; box-shadow: var(--bd-shadow);
        display: flex; align-items: flex-start; gap: .875rem;
        transition: transform .15s, box-shadow .15s;
    }
    .stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,.08); }
    .stat-card.stat-clickable { cursor: pointer; }
    .stat-icon { width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
    .stat-info { flex: 1; }
    .stat-label { font-size: .67rem; font-weight: 600; color: var(--bd-muted); text-transform: uppercase; letter-spacing: .3px; }
    .stat-label-cn { font-size: .58rem; color: #ccc; margin-left: 4px; }
    .stat-val { font-size: 1.35rem; font-weight: 800; color: var(--bd-text); line-height: 1.2; margin-top: 2px; }
    .stat-val small { font-size: .7rem; font-weight: 600; color: var(--bd-muted); }

    /* ── SJ Confirm Banner ── */
    .sj-confirm-banner {
        display: flex; align-items: center; gap: 1rem;
        padding: .875rem 1.25rem; border-radius: var(--bd-radius); margin-bottom: 1.25rem;
        background: linear-gradient(135deg, #1e40af, #166534);
        color: #fff; box-shadow: 0 4px 16px rgba(30,64,175,.25);
    }
    .sj-confirm-banner:hover { transform: translateY(-1px); }
    .sj-confirm-banner-icon { width: 48px; height: 48px; border-radius: 12px; background: rgba(255,255,255,.2); display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
    .sj-confirm-banner-info { flex: 1; }
    .sj-confirm-banner-title { font-size: .85rem; font-weight: 700; }
    .sj-confirm-banner-sub { font-size: .7rem; opacity: .8; margin-top: 2px; }
    .sj-confirm-banner-count { background: #fbbf24; color: #78350f; font-size: .85rem; font-weight: 800; padding: 4px 14px; border-radius: 12px; min-width: 32px; text-align: center; }
    .btn-goto-scan {
        display: inline-flex; align-items: center; gap: 6px; padding: 8px 20px; border-radius: 8px;
        font-size: .75rem; font-weight: 700; background: #fff; color: #1e40af;
        border: none; cursor: pointer; text-decoration: none; white-space: nowrap;
    }
    .btn-goto-scan:hover { background: #e0e7ff; transform: scale(1.03); }

    /* ── Tables ── */
    .dash-section { margin-bottom: 1.25rem; }
    .dash-card {
        background: #fff; border: 1px solid var(--bd-border); border-radius: var(--bd-radius);
        overflow: hidden; box-shadow: var(--bd-shadow);
    }
    .dash-card-header {
        padding: .625rem 1rem; background: linear-gradient(135deg, #f8f7fa, #f0eef9);
        border-bottom: 1px solid var(--bd-border);
        display: flex; align-items: center; justify-content: space-between;
    }
    .dash-card-title { font-size: .78rem; font-weight: 700; color: var(--bd-text); display: flex; align-items: center; gap: .5rem; }
    .dash-card-title i { color: var(--bd-purple); }
    .dash-card-title .cn { font-size: .62rem; font-weight: 400; color: var(--bd-muted); margin-left: 4px; }

    .tbl-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .dtbl { width: 100%; border-collapse: collapse; font-size: .8rem; }
    .dtbl thead th { padding: .45rem .75rem; font-size: .64rem; font-weight: 700; color: var(--bd-muted); text-transform: uppercase; letter-spacing: .4px; border-bottom: 1px solid var(--bd-border); white-space: nowrap; }
    .dtbl tbody tr { border-bottom: 1px solid #f3f3f3; transition: background .1s; }
    .dtbl tbody tr:last-child { border-bottom: none; }
    .dtbl tbody tr:hover { background: #faf9ff; }
    .dtbl tbody td { padding: .5rem .75rem; vertical-align: middle; }
    .dtbl .td-r { text-align: right; }
    .dtbl .td-c { text-align: center; }
    .dtbl tbody tr.row-click { cursor: pointer; }

    .code-chip { font-family: 'Courier New', monospace; font-size: .72rem; font-weight: 700; padding: 2px 8px; border-radius: 4px; }
    .chip-blue { background: #dbeafe; color: #1e40af; }
    .chip-green { background: #d1fae5; color: #065f46; }
    .chip-purple { background: var(--bd-purple-l); color: var(--bd-purple); }
    .chip-amber { background: #fef3c7; color: #92400e; }
    .chip-indigo { background: #e0e7ff; color: #3730a3; }
    .chip-pink { background: #fce7f3; color: #be185d; }
    .chip-orange { background: #fff7ed; color: #c2410c; }
    .chip-teal { background: #ccfbf1; color: #0f766e; }
    .amount-val { font-family: 'Courier New', monospace; font-weight: 700; color: var(--bd-purple); font-size: .82rem; }
    .badge-sm { font-size: .62rem; font-weight: 600; padding: 2px 8px; border-radius: 12px; white-space: nowrap; display: inline-flex; align-items: center; gap: 3px; }
    .badge-draft    { background: #fff0e0; color: #854f0b; }
    .badge-sent     { background: #dbeafe; color: #1e40af; }
    .badge-submitted { background: #dbeafe; color: #1e40af; }
    .badge-received { background: #d1fae5; color: #065f46; }
    .badge-approved { background: #d1fae5; color: #065f46; }
    .badge-active   { background: #fef3c7; color: #92400e; }
    .badge-viewonly { background: #f3f4f6; color: #6b7280; font-size: .55rem; }
    .sup-text { font-weight: 600; color: var(--bd-text); max-width: 160px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .date-text { font-size: .76rem; color: #777; }

    .dash-grid-main { display: grid; grid-template-columns: 1fr; gap: .875rem; }
    .view-all-link { font-size: .72rem; font-weight: 600; color: var(--bd-purple); text-decoration: none; display: inline-flex; align-items: center; gap: 4px; }
    .view-all-link:hover { color: #5e50ee; }
    .dash-empty { text-align: center; padding: 1.5rem; color: var(--bd-muted); font-size: .8rem; }
    .hide-mobile { }

    /* ══ Responsive ══ */
    @media (max-width: 1024px) {
        .stat-row { grid-template-columns: repeat(2, 1fr) !important; }
        .pipeline-track { flex-wrap: wrap; }
        .pipe-stage { flex: 1 1 calc(33.33% - 1px); min-width: 100px; border-right: none; border-bottom: 1px solid var(--bd-border); }
        .pipe-stage:last-child { border-bottom: none; }
        .pipe-stage::after, .pipe-stage::before { display: none; }
        .sj-confirm-banner { flex-wrap: wrap; }
    }
    @media (max-width: 640px) {
        .bd-wrap { padding: .625rem; }
        .pipe-stage { flex: 1 1 calc(50% - 1px); min-height: 90px; padding: .625rem .5rem; }
        .pipe-num { font-size: 1.1rem; }
        .pipe-label { font-size: .58rem; }
        .pipe-label-cn { display: none; }
        .pipe-sub { gap: 3px; }
        .pipe-badge { font-size: .52rem; padding: 1px 4px; }
        .pipe-icon { width: 30px; height: 30px; font-size: 12px; margin-bottom: 4px; }
        .pipe-viewonly-tag { font-size: .45rem; }
        .stat-row { grid-template-columns: 1fr 1fr !important; gap: .5rem !important; }
        .stat-card { padding: .75rem .625rem; gap: .5rem; }
        .stat-icon { width: 36px; height: 36px; font-size: 14px; }
        .stat-val { font-size: 1.1rem; }
        .stat-label { font-size: .6rem; }
        .stat-label-cn { display: none; }
        .role-banner { padding: .5rem .75rem; font-size: .72rem; gap: .5rem; }
        .sj-confirm-banner { gap: .625rem; padding: .625rem .75rem; }
        .sj-confirm-banner-icon { width: 36px; height: 36px; font-size: 16px; }
        .sj-confirm-banner-title { font-size: .75rem; }
        .sj-confirm-banner-sub { font-size: .62rem; }
        .btn-goto-scan { padding: 6px 14px; font-size: .68rem; }
        .dtbl { font-size: .72rem; }
        .dtbl thead th { padding: .35rem .5rem; font-size: .58rem; }
        .dtbl tbody td { padding: .4rem .5rem; }
        .code-chip { font-size: .64rem; padding: 1px 5px; }
        .amount-val { font-size: .72rem; }
        .sup-text { max-width: 100px; font-size: .72rem; }
        .date-text { font-size: .66rem; }
        .badge-sm { font-size: .56rem; padding: 1px 6px; }
        .hide-mobile { display: none !important; }
        .dash-card-header { padding: .5rem .75rem; }
        .dash-card-title { font-size: .72rem; gap: .375rem; }
        .dash-card-title .cn { display: none; }
        .view-all-link { font-size: .66rem; }
        .pipeline-section-title { font-size: .72rem; margin-bottom: .5rem; }
    }
    @media (max-width: 400px) {
        .bd-wrap { padding: .5rem; }
        .stat-row { grid-template-columns: 1fr !important; }
        .pipe-stage { min-height: 80px; padding: .5rem .375rem; }
        .pipe-num { font-size: 1rem; }
        .sj-confirm-banner-info { min-width: 0; }
    }
</style>

<div class="bd-wrap">

    {{-- ══════════ ROLE BANNER ══════════ --}}
    @if($level === 'admin pembelian')
    <div class="role-banner role-banner-buyer">
        <i class="fa-solid fa-bag-shopping"></i>
        <span>Buying Dashboard</span>
        <span class="role-badge role-badge-buyer">Buyer</span>
    </div>
    @elseif($level === 'supplier')
    <div class="role-banner role-banner-supplier">
        <i class="fa-solid fa-industry"></i>
        <span>Supplier Dashboard</span>
        <span class="role-badge role-badge-supplier">Supplier</span>
    </div>
    @else
    <div class="role-banner role-banner-superuser">
        <i class="fa-solid fa-shield-halved"></i>
        <span>Full Overview Dashboard</span>
        <span class="role-badge role-badge-superuser">Superuser</span>
    </div>
    @endif

    {{-- ══════════ SJ CONFIRM BANNER — Buyer & Superuser ══════════ --}}
    @if(in_array($level, ['admin pembelian', 'superuser']) && $pipeline->sj_submitted > 0)
    <div class="sj-confirm-banner">
        <div class="sj-confirm-banner-icon"><i class="fa-solid fa-clipboard-check"></i></div>
        <div class="sj-confirm-banner-info">
            <div class="sj-confirm-banner-title">Delivery Notes Awaiting Confirmation</div>
            <div class="sj-confirm-banner-sub">有送货单等待确认 — Scan to confirm received goods</div>
        </div>
        <div class="sj-confirm-banner-count">{{ $pipeline->sj_submitted }}</div>
        <a href="/scan" class="btn-goto-scan"><i class="fa-solid fa-qrcode"></i> Open Scan</a>
    </div>
    @endif

    {{-- ══════════ PO RECEIVED BANNER — Supplier only ══════════ --}}
    @if($level === 'supplier' && ($pendingPOtoInvoice ?? 0) > 0)
    <div class="sj-confirm-banner" style="background:linear-gradient(135deg, #7c3aed, #4f46e5);">
        <div class="sj-confirm-banner-icon"><i class="fa-solid fa-cart-shopping"></i></div>
        <div class="sj-confirm-banner-info">
            <div class="sj-confirm-banner-title">New Purchase Orders Received</div>
            <div class="sj-confirm-banner-sub">您收到新的采购订单 — Click row below to view details</div>
        </div>
        <div class="sj-confirm-banner-count">{{ $pendingPOtoInvoice }}</div>
        <a href="/Buying/PurchaseInvoice" class="btn-goto-scan" style="color:#4f46e5;">
            <i class="fa-solid fa-file-invoice-dollar"></i> Create Invoice
        </a>
    </div>
    @endif    

    {{-- ══════════════════════════════════════════════════════════════════
         PIPELINE TRACKER
         Buyer:     PI → SO(view) → RFQ → Quo(view) → PO → Inv(view) → Confirm
         Supplier:  PI → SO → RPIF → RFQ(view) → Quo → PO(view) → Inv → SJ
         Superuser: PI → SO → RPIF → RFQ → Quo → PO → Inv → SJ → Confirm
    ══════════════════════════════════════════════════════════════════ --}}
    <div class="pipeline-section">
        <div class="pipeline-section-title">
            <i class="fa-solid fa-diagram-project"></i>
            @if($level === 'supplier') Supply Flow
            @elseif($level === 'admin pembelian') Buying Flow
            @else Full Pipeline
            @endif
        </div>

        <div class="pipeline-track">

            @if($level === 'admin pembelian')
            {{-- ═══ BUYER PIPELINE ═══ --}}

                {{-- 1. Purchase Info --}}
                <div class="pipe-stage stage-pi" onclick="window.location='/Buying/PurchaseInquiry'">
                    <div class="pipe-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                    <div class="pipe-num">{{ $pipeline->pi_total }}</div>
                    <div class="pipe-label">Purchase Info</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->pi_has_offer }} offered</span>
                    </div>
                </div>

                {{-- 2. Supplier Offer (view only) --}}
                {{-- <div class="pipe-stage stage-so view-only">
                    <div class="pipe-icon"><i class="fa-solid fa-handshake"></i></div>
                    <div class="pipe-num">{{ $pipeline->so_total }}</div>
                    <div class="pipe-label">Supplier Offer</div>
                    <div class="pipe-viewonly-tag">View Only</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->so_submitted }} submitted</span>
                    </div>
                </div> --}}

                {{-- 3. RFQ --}}
                <div class="pipe-stage stage-rfq" onclick="window.location='/Buying/RequestQuotation'">
                    <div class="pipe-icon"><i class="fa-solid fa-paper-plane"></i></div>
                    <div class="pipe-num">{{ $pipeline->rfq_total }}</div>
                    <div class="pipe-label">RFQ</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->rfq_pending }} pending</span>
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->rfq_replied }} replied</span>
                    </div>
                </div>

                {{-- 4. Quotation (view only) --}}
                <div class="pipe-stage stage-quo view-only">
                    <div class="pipe-icon"><i class="fa-solid fa-file-lines"></i></div>
                    <div class="pipe-num">{{ $pipeline->quo_total }}</div>
                    <div class="pipe-label">Quotation</div>
                    <div class="pipe-viewonly-tag">View Only</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->quo_approved }} approved</span>
                    </div>
                </div>

                {{-- 5. Purchase Order --}}
                <div class="pipe-stage stage-po" onclick="window.location='/Buying/PurchaseOrder'">
                    <div class="pipe-icon"><i class="fa-solid fa-cart-shopping"></i></div>
                    <div class="pipe-num">{{ $pipeline->po_total }}</div>
                    <div class="pipe-label">Purchase Order</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->po_draft }} draft</span>
                        <span class="pipe-badge" style="background:#dbeafe;color:#1e40af;">{{ $pipeline->po_sent }} sent</span>
                    </div>
                </div>

                {{-- 6. Invoice (view only) --}}
                <div class="pipe-stage stage-inv view-only">
                    <div class="pipe-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                    <div class="pipe-num">{{ $pipeline->inv_total }}</div>
                    <div class="pipe-label">Invoice</div>
                    <div class="pipe-viewonly-tag">View Only</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#dbeafe;color:#1e40af;">{{ $pipeline->inv_sent }} sent</span>
                    </div>
                </div>

                {{-- 7. Confirm SJ --}}
                <div class="pipe-stage stage-scan" onclick="window.location='/scan'">
                    <div class="pipe-icon"><i class="fa-solid fa-qrcode"></i></div>
                    <div class="pipe-num">{{ $pipeline->sj_submitted }}</div>
                    <div class="pipe-label">Confirm SJ</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->sj_received }} done</span>
                    </div>
                </div>

            @elseif($level === 'supplier')
            {{-- ═══ SUPPLIER PIPELINE ═══ --}}

                {{-- 1. Purchase Info --}}
                <div class="pipe-stage stage-pi" onclick="window.location='/Buying/SupplierOffer'">
                    <div class="pipe-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                    <div class="pipe-num">{{ $pipeline->pi_total }}</div>
                    <div class="pipe-label">Purchase Info</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->pi_has_offer }} offered</span>
                    </div>
                </div>

                {{-- 2. Supplier Offer --}}
                {{-- <div class="pipe-stage stage-so" onclick="window.location='/Buying/SupplierOffer'">
                    <div class="pipe-icon"><i class="fa-solid fa-handshake"></i></div>
                    <div class="pipe-num">{{ $pipeline->so_total }}</div>
                    <div class="pipe-label">My Offer</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->so_draft }} draft</span>
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->so_submitted }} submitted</span>
                    </div>
                </div> --}}

                {{-- 3. RPI Final --}}
                <div class="pipe-stage stage-rpif" onclick="window.location='/Buying/RPIFinal'">
                    <div class="pipe-icon"><i class="fa-solid fa-file-circle-check"></i></div>
                    <div class="pipe-num">{{ $pipeline->rpif_total }}</div>
                    <div class="pipe-label">RPI Final</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->rpif_draft }} draft</span>
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->rpif_submitted }} submitted</span>
                    </div>
                </div>

                {{-- 4. RFQ (view only) --}}
                <div class="pipe-stage stage-rfq view-only">
                    <div class="pipe-icon"><i class="fa-solid fa-paper-plane"></i></div>
                    <div class="pipe-num">{{ $pipeline->rfq_total }}</div>
                    <div class="pipe-label">RFQ Received</div>
                    <div class="pipe-viewonly-tag">View Only</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->rfq_pending }} pending</span>
                    </div>
                </div>

                {{-- 5. Quotation --}}
                <div class="pipe-stage stage-quo" onclick="window.location='/Buying/Quotation'">
                    <div class="pipe-icon"><i class="fa-solid fa-file-lines"></i></div>
                    <div class="pipe-num">{{ $pipeline->quo_total }}</div>
                    <div class="pipe-label">My Quotation</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->quo_draft }} draft</span>
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->quo_approved }} approved</span>
                    </div>
                </div>

                {{-- 6. PO (view only) --}}
                <div class="pipe-stage stage-po view-only">
                    <div class="pipe-icon"><i class="fa-solid fa-cart-shopping"></i></div>
                    <div class="pipe-num">{{ $pipeline->po_sent }}</div>
                    <div class="pipe-label">PO Received</div>
                    <div class="pipe-viewonly-tag">View Only</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#dbeafe;color:#1e40af;">{{ $pipeline->po_sent }} active</span>
                    </div>
                </div>

                {{-- 7. Invoice --}}
                <div class="pipe-stage stage-inv" onclick="window.location='/Buying/PurchaseInvoice'">
                    <div class="pipe-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                    <div class="pipe-num">{{ $pipeline->inv_total }}</div>
                    <div class="pipe-label">My Invoice</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->inv_draft }} draft</span>
                        <span class="pipe-badge" style="background:#dbeafe;color:#1e40af;">{{ $pipeline->inv_sent }} sent</span>
                    </div>
                </div>

                {{-- 8. Delivery Note --}}
                <div class="pipe-stage stage-sj" onclick="window.location='/Buying/DeliveryNote'">
                    <div class="pipe-icon"><i class="fa-solid fa-truck-ramp-box"></i></div>
                    <div class="pipe-num">{{ $pipeline->sj_total }}</div>
                    <div class="pipe-label">Delivery Note</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->sj_draft }} draft</span>
                        <span class="pipe-badge" style="background:#dbeafe;color:#1e40af;">{{ $pipeline->sj_submitted }} transit</span>
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->sj_received }} done</span>
                    </div>
                </div>

            @else
            {{-- ═══ SUPERUSER PIPELINE ═══ --}}

                <div class="pipe-stage stage-pi" onclick="window.location='/Buying/PurchaseInquiry'">
                    <div class="pipe-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                    <div class="pipe-num">{{ $pipeline->pi_total }}</div>
                    <div class="pipe-label">Purchase Info</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->pi_has_offer }} offered</span></div>
                </div>
                <div class="pipe-stage stage-so" onclick="window.location='/Buying/SupplierOffer'">
                    <div class="pipe-icon"><i class="fa-solid fa-handshake"></i></div>
                    <div class="pipe-num">{{ $pipeline->so_total }}</div>
                    <div class="pipe-label">Purchase Info Supplier</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->so_draft }} draft</span><span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->so_submitted }} submitted</span></div>
                </div>
                <div class="pipe-stage stage-rpif" onclick="window.location='/Buying/RPIFinal'">
                    <div class="pipe-icon"><i class="fa-solid fa-file-circle-check"></i></div>
                    <div class="pipe-num">{{ $pipeline->rpif_total }}</div>
                    <div class="pipe-label">RPI Final</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->rpif_draft }} draft</span><span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->rpif_submitted }} submitted</span></div>
                </div>
                <div class="pipe-stage stage-rfq" onclick="window.location='/Buying/RequestQuotation'">
                    <div class="pipe-icon"><i class="fa-solid fa-paper-plane"></i></div>
                    <div class="pipe-num">{{ $pipeline->rfq_total }}</div>
                    <div class="pipe-label">RFQ</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->rfq_pending }} pending</span><span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->rfq_replied }} replied</span></div>
                </div>
                <div class="pipe-stage stage-quo" onclick="window.location='/Buying/Quotation'">
                    <div class="pipe-icon"><i class="fa-solid fa-file-lines"></i></div>
                    <div class="pipe-num">{{ $pipeline->quo_total }}</div>
                    <div class="pipe-label">Quotation</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->quo_draft }} draft</span><span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->quo_approved }} approved</span></div>
                </div>
                <div class="pipe-stage stage-po" onclick="window.location='/Buying/PurchaseOrder'">
                    <div class="pipe-icon"><i class="fa-solid fa-cart-shopping"></i></div>
                    <div class="pipe-num">{{ $pipeline->po_total }}</div>
                    <div class="pipe-label">Purchase Order</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->po_draft }} draft</span><span class="pipe-badge" style="background:#dbeafe;color:#1e40af;">{{ $pipeline->po_sent }} sent</span></div>
                </div>
                <div class="pipe-stage stage-inv" onclick="window.location='/Buying/PurchaseInvoice'">
                    <div class="pipe-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                    <div class="pipe-num">{{ $pipeline->inv_total }}</div>
                    <div class="pipe-label">Invoice</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->inv_draft }} draft</span><span class="pipe-badge" style="background:#dbeafe;color:#1e40af;">{{ $pipeline->inv_sent }} sent</span></div>
                </div>
                <div class="pipe-stage stage-sj" onclick="window.location='/Buying/DeliveryNote'">
                    <div class="pipe-icon"><i class="fa-solid fa-truck-ramp-box"></i></div>
                    <div class="pipe-num">{{ $pipeline->sj_total }}</div>
                    <div class="pipe-label">Delivery Note</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->sj_draft }} draft</span><span class="pipe-badge" style="background:#dbeafe;color:#1e40af;">{{ $pipeline->sj_submitted }} transit</span><span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->sj_received }} done</span></div>
                </div>
                <div class="pipe-stage stage-scan" onclick="window.location='/scan'">
                    <div class="pipe-icon"><i class="fa-solid fa-qrcode"></i></div>
                    <div class="pipe-num">{{ $pipeline->sj_submitted }}</div>
                    <div class="pipe-label">Confirm SJ</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->sj_received }} done</span></div>
                </div>

            @endif
        </div>
    </div>

    {{-- ══════════ STAT CARDS ══════════ --}}
    @if($level === 'admin pembelian')
    <div class="stat-row" style="grid-template-columns: repeat(3, 1fr);">
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--bd-purple-l);color:var(--bd-purple);"><i class="fa-solid fa-cart-shopping"></i></div>
            <div class="stat-info"><div class="stat-label">PO Sent Value <span class="stat-label-cn">已发PO金额</span></div><div class="stat-val">{{ number_format($finance->po_sent_total ?? 0, 0, '.', ',') }}</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fce7f3;color:#be185d;"><i class="fa-solid fa-file-invoice-dollar"></i></div>
            <div class="stat-info"><div class="stat-label">Invoice Received <span class="stat-label-cn">已收发票</span></div><div class="stat-val">{{ number_format($invoiceFinance->inv_sent_total ?? 0, 0, '.', ',') }}</div></div>
        </div>
        <div class="stat-card stat-clickable" onclick="window.location='/scan'">
            <div class="stat-icon" style="background:#dbeafe;color:#1e40af;"><i class="fa-solid fa-qrcode"></i></div>
            <div class="stat-info"><div class="stat-label">Awaiting Confirm <span class="stat-label-cn">待确认收货</span></div><div class="stat-val">{{ $pipeline->sj_submitted }} <small>to scan</small></div></div>
        </div>
    </div>
    @elseif($level === 'supplier')
    <div class="stat-row" style="grid-template-columns: repeat(3, 1fr);">
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--bd-purple-l);color:var(--bd-purple);"><i class="fa-solid fa-cart-shopping"></i></div>
            <div class="stat-info"><div class="stat-label">PO Received <span class="stat-label-cn">已收PO</span></div><div class="stat-val">{{ $pipeline->po_sent }} <small>/ {{ $pipeline->po_total }}</small></div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fce7f3;color:#be185d;"><i class="fa-solid fa-file-invoice-dollar"></i></div>
            <div class="stat-info"><div class="stat-label">Invoice Sent <span class="stat-label-cn">已发发票</span></div><div class="stat-val">{{ number_format($invoiceFinance->inv_sent_total ?? 0, 0, '.', ',') }}</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#d1fae5;color:#065f46;"><i class="fa-solid fa-truck-ramp-box"></i></div>
            <div class="stat-info"><div class="stat-label">SJ Delivered <span class="stat-label-cn">已送货</span></div><div class="stat-val">{{ $pipeline->sj_received }} <small>/ {{ $pipeline->sj_total }}</small></div></div>
        </div>
    </div>
    @else
    <div class="stat-row">
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--bd-purple-l);color:var(--bd-purple);"><i class="fa-solid fa-cart-shopping"></i></div>
            <div class="stat-info"><div class="stat-label">PO Sent Value</div><div class="stat-val">{{ number_format($finance->po_sent_total ?? 0, 0, '.', ',') }}</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fce7f3;color:#be185d;"><i class="fa-solid fa-file-invoice-dollar"></i></div>
            <div class="stat-info"><div class="stat-label">Invoice Sent</div><div class="stat-val">{{ number_format($invoiceFinance->inv_sent_total ?? 0, 0, '.', ',') }}</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#d1fae5;color:#065f46;"><i class="fa-solid fa-truck-ramp-box"></i></div>
            <div class="stat-info"><div class="stat-label">SJ Received</div><div class="stat-val">{{ $pipeline->sj_received }} <small>/ {{ $pipeline->sj_total }}</small></div></div>
        </div>
        <div class="stat-card stat-clickable" onclick="window.location='/scan'">
            <div class="stat-icon" style="background:#dbeafe;color:#1e40af;"><i class="fa-solid fa-qrcode"></i></div>
            <div class="stat-info"><div class="stat-label">Awaiting Confirm</div><div class="stat-val">{{ $pipeline->sj_submitted }} <small>to scan</small></div></div>
        </div>
    </div>
    @endif

    {{-- ══════════════════════════════════════════════════════════════════
         MAIN CONTENT — TABLES (no sidebar)
    ══════════════════════════════════════════════════════════════════ --}}
    <div class="dash-grid-main">

        @if($level === 'admin pembelian')
        {{-- ════════ BUYER TABLES ════════ --}}

            {{-- Purchase Information --}}
            <div class="dash-section"><div class="dash-card">
                <div class="dash-card-header">
                    <div class="dash-card-title"><i class="fa-solid fa-clipboard-list"></i> Purchase Information <span class="cn">采购信息</span></div>
                    <a href="/Buying/PurchaseInquiry" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                </div>
                <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Code</th><th>Date</th><th class="hide-mobile">Remarks</th><th class="td-c">Offer</th><th class="td-c">Status</th></tr></thead><tbody>
                    @forelse($recentPI as $pi)
                    <tr class="row-click" onclick="window.location='/Buying/PurchaseInquiry?open={{ $pi->SW }}'">
                        <td><span class="code-chip chip-amber">{{ $pi->Code ?? '-' }}</span></td>
                        <td><span class="date-text">{{ $pi->TransDate ? \Carbon\Carbon::parse($pi->TransDate)->format('d M Y') : '-' }}</span></td>
                        <td class="hide-mobile"><span class="sup-text">{{ $pi->Remarks ?? '-' }}</span></td>
                        <td class="td-c">@if($pi->OfferID)<span class="badge-sm badge-approved"><i class="fa-solid fa-circle-check fa-2xs"></i> Yes</span>@else<span class="badge-sm badge-draft"><i class="fa-regular fa-circle fa-2xs"></i> No</span>@endif</td>
                        <td class="td-c"><span class="badge-sm badge-{{ strtolower($pi->Status ?? 'draft') }}">{{ $pi->Status ?? 'Draft' }}</span></td>
                    </tr>
                    @empty<tr><td colspan="5" class="dash-empty">No data</td></tr>@endforelse
                </tbody></table></div>
            </div></div>

            {{-- Recent RFQ --}}
            <div class="dash-section"><div class="dash-card">
                <div class="dash-card-header">
                    <div class="dash-card-title"><i class="fa-solid fa-paper-plane"></i> Recent RFQ <span class="cn">询价单</span></div>
                    <a href="/Buying/RequestQuotation" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                </div>
                <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Ref No</th><th>Date</th><th class="hide-mobile">Remarks</th><th class="td-c">Status</th></tr></thead><tbody>
                    @forelse($recentRFQ as $rfq)
                    <tr class="row-click" onclick="window.location='/Buying/RequestQuotation?open={{ $rfq->RefNo }}'">
                        <td><span class="code-chip chip-blue">{{ $rfq->Code ?? '-' }}</span></td>
                        <td><span class="date-text">{{ $rfq->TransDate ? \Carbon\Carbon::parse($rfq->TransDate)->format('d M Y') : '-' }}</span></td>
                        <td class="hide-mobile"><span class="sup-text">{{ $rfq->Remarks ?? '-' }}</span></td>
                        <td class="td-c">
                            @php $rfqSts = strtolower($rfq->Status ?? 'pending'); @endphp
                            @if($rfqSts === 'replied')<span class="badge-sm badge-approved"><i class="fa-solid fa-circle-check fa-2xs"></i> Replied</span>
                            @else<span class="badge-sm badge-draft"><i class="fa-solid fa-clock fa-2xs"></i> Pending</span>@endif
                        </td>
                    </tr>
                    @empty<tr><td colspan="4" class="dash-empty">No data</td></tr>@endforelse
                </tbody></table></div>
            </div></div>

            {{-- My Purchase Orders --}}
            <div class="dash-section"><div class="dash-card">
                <div class="dash-card-header">
                    <div class="dash-card-title"><i class="fa-solid fa-cart-shopping"></i> My Purchase Orders <span class="cn">我的采购订单</span></div>
                    <a href="/Buying/PurchaseOrder" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                </div>
                <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>PO Code</th><th>Date</th><th class="hide-mobile">Supplier</th><th class="td-r">Amount</th><th class="td-c">Status</th></tr></thead><tbody>
                    @forelse($recentPO as $po)
                    <tr class="row-click" onclick="window.location='/Buying/PurchaseOrder?open={{ $po->ID }}'">
                        <td><span class="code-chip chip-purple">{{ $po->SW ?? '-' }}</span></td>
                        <td><span class="date-text">{{ $po->TransDate ? \Carbon\Carbon::parse($po->TransDate)->format('d M Y') : '-' }}</span></td>
                        <td class="hide-mobile"><span class="sup-text">{{ $po->Supplier ?? '-' }}</span></td>
                        <td class="td-r"><span class="amount-val">{{ number_format($po->GrandTotal ?? 0, 2) }}</span></td>
                        <td class="td-c">@if(strtolower($po->Status ?? '') === 'sent')<span class="badge-sm badge-sent"><i class="fa-solid fa-paper-plane fa-2xs"></i> Sent</span>@else<span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span>@endif</td>
                    </tr>
                    @empty<tr><td colspan="5" class="dash-empty">No data</td></tr>@endforelse
                </tbody></table></div>
            </div></div>

            {{-- Invoices (view only) --}}
            <div class="dash-section"><div class="dash-card">
                <div class="dash-card-header">
                    <div class="dash-card-title"><i class="fa-solid fa-file-invoice-dollar"></i> Invoices <span class="cn">发票</span> <span class="badge-sm badge-viewonly">VIEW ONLY</span></div>
                </div>
                <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Invoice</th><th>Date</th><th class="hide-mobile">Supplier</th><th class="td-r">Amount</th><th class="td-c">Status</th></tr></thead><tbody>
                    @forelse($recentInv as $inv)
                    <tr>
                        <td><span class="code-chip chip-pink">{{ $inv->SW ?? '-' }}</span></td>
                        <td><span class="date-text">{{ $inv->TransDate ? \Carbon\Carbon::parse($inv->TransDate)->format('d M Y') : '-' }}</span></td>
                        <td class="hide-mobile"><span class="sup-text">{{ $inv->Supplier ?? '-' }}</span></td>
                        <td class="td-r"><span class="amount-val">{{ number_format($inv->GrandTotal ?? 0, 2) }}</span></td>
                        <td class="td-c">@if(strtolower($inv->Status ?? '') === 'sent')<span class="badge-sm badge-sent"><i class="fa-solid fa-paper-plane fa-2xs"></i> Sent</span>@else<span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span>@endif</td>
                    </tr>
                    @empty<tr><td colspan="5" class="dash-empty">No data</td></tr>@endforelse
                </tbody></table></div>
            </div></div>

        @elseif($level === 'supplier')
        {{-- ════════ SUPPLIER TABLES ════════ --}}

            {{-- Purchase Info / My Offers --}}
            <div class="dash-section"><div class="dash-card">
                <div class="dash-card-header">
                    <div class="dash-card-title"><i class="fa-solid fa-clipboard-list"></i> Purchase Information <span class="cn">采购信息</span></div>
                    <a href="/Buying/SupplierOffer" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                </div>
                <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Code</th><th>Date</th><th class="hide-mobile">Remarks</th><th class="td-c">Offer</th><th class="td-c">Status</th></tr></thead><tbody>
                    @forelse($recentSO as $pi)
                    <tr class="row-click" onclick="window.location='/Buying/SupplierOffer?open={{ $pi->RefNo }}'">
                        <td><span class="code-chip chip-amber">{{ $pi->Code ?? '-' }}</span></td>
                        <td><span class="date-text">{{ $pi->TransDate ? \Carbon\Carbon::parse($pi->TransDate)->format('d M Y') : '-' }}</span></td>
                        <td class="hide-mobile"><span class="sup-text">{{ $pi->Remarks ?? '-' }}</span></td>
                        <td class="td-c">@if($pi->ID)<span class="badge-sm badge-approved"><i class="fa-solid fa-circle-check fa-2xs"></i> Yes</span>@else<span class="badge-sm badge-draft"><i class="fa-regular fa-circle fa-2xs"></i> No</span>@endif</td>
                        <td class="td-c"><span class="badge-sm badge-{{ strtolower($pi->OfferStatus ?? 'draft') }}">{{ $pi->OfferStatus ?? '-' }}</span></td>
                    </tr>
                    @empty<tr><td colspan="5" class="dash-empty">No data</td></tr>@endforelse
                </tbody></table></div>
            </div></div>

            {{-- RPI Final --}}
            <div class="dash-section"><div class="dash-card">
                <div class="dash-card-header">
                    <div class="dash-card-title"><i class="fa-solid fa-file-circle-check" style="color:#0f766e;"></i> RPI Final <span class="cn">最终采购信息</span></div>
                    <a href="/Buying/RPIFinal" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                </div>
                <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Code</th><th>Date</th><th class="hide-mobile">Remarks</th><th class="td-c">Status</th></tr></thead><tbody>
                    @forelse($recentRPIF as $rpif)
                    <tr class="row-click" onclick="window.location='/Buying/RPIFinal?open={{ $rpif->RefNo }}'">
                        <td><span class="code-chip chip-teal">{{ $rpif->Code ?? '-' }}</span></td>
                        <td><span class="date-text">{{ $rpif->TransDate ? \Carbon\Carbon::parse($rpif->TransDate)->format('d M Y') : '-' }}</span></td>
                        <td class="hide-mobile"><span class="sup-text">{{ $rpif->Remarks ?? '-' }}</span></td>
                        <td class="td-c">
                            @php $rpifSts = strtolower($rpif->Status ?? 'draft'); @endphp
                            @if($rpifSts === 'submitted')<span class="badge-sm badge-sent"><i class="fa-solid fa-circle-check fa-2xs"></i> Submitted</span>
                            @else<span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span>@endif
                        </td>
                    </tr>
                    @empty<tr><td colspan="4" class="dash-empty">No data</td></tr>@endforelse
                </tbody></table></div>
            </div></div>

            {{-- My Quotations --}}
            <div class="dash-section"><div class="dash-card">
                <div class="dash-card-header">
                    <div class="dash-card-title"><i class="fa-solid fa-file-lines"></i> My Quotations <span class="cn">我的报价单</span></div>
                    <a href="/Buying/Quotation" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                </div>
                <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Code</th><th>Date</th><th class="hide-mobile">Remarks</th><th class="td-c">Status</th></tr></thead><tbody>
                    @forelse($recentQuo as $q)
                    <tr class="row-click" onclick="window.location='/Buying/Quotation?open={{ $q->RefNo }}'">
                        <td><span class="code-chip chip-indigo">{{ $q->Code ?? '-' }}</span></td>
                        <td><span class="date-text">{{ $q->TransDate ? \Carbon\Carbon::parse($q->TransDate)->format('d M Y') : '-' }}</span></td>
                        <td class="hide-mobile"><span class="sup-text">{{ $q->Remarks ?? '-' }}</span></td>
                        <td class="td-c">@if(strtolower($q->Status ?? '') === 'approved')<span class="badge-sm badge-approved"><i class="fa-solid fa-circle-check fa-2xs"></i> Approved</span>@else<span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span>@endif</td>
                    </tr>
                    @empty<tr><td colspan="4" class="dash-empty">No data</td></tr>@endforelse
                </tbody></table></div>
            </div></div>

            {{-- PO Received --}}
            <div class="dash-section"><div class="dash-card">
                <div class="dash-card-header">
                    <div class="dash-card-title">
                        <i class="fa-solid fa-cart-shopping"></i> PO Received <span class="cn">已收采购订单</span>
                        @if(($pendingPOtoInvoice ?? 0) > 0)
                            <span class="badge-sm" style="background:#ef4444;color:#fff;">{{ $pendingPOtoInvoice }} new</span>
                        @endif
                    </div>
                </div>
                <div class="tbl-scroll"><table class="dtbl"><thead><tr>
                    <th>PO Code</th><th>Date</th><th class="td-r">Amount</th><th class="td-c">Invoice</th>
                </tr></thead><tbody>
                    @forelse($recentPOReceived as $po)
                    <tr class="row-click" onclick="openPOModal({{ $po->ID }})">
                        <td><span class="code-chip chip-purple">{{ $po->SW ?? '-' }}</span></td>
                        <td><span class="date-text">{{ $po->TransDate ? \Carbon\Carbon::parse($po->TransDate)->format('d M Y') : '-' }}</span></td>
                        <td class="td-r"><span class="amount-val">{{ number_format($po->GrandTotal ?? 0, 2) }}</span></td>
                        <td class="td-c">
                            @if(($po->invoiced_items ?? 0) >= ($po->total_items ?? 1) && ($po->total_items ?? 0) > 0)
                                <span class="badge-sm badge-approved"><i class="fa-solid fa-circle-check fa-2xs"></i> Done</span>
                            @elseif(($po->invoiced_items ?? 0) > 0)
                                <span class="badge-sm badge-sent"><i class="fa-solid fa-circle-half-stroke fa-2xs"></i> {{ $po->invoiced_items }}/{{ $po->total_items }}</span>
                            @else
                                <span class="badge-sm badge-draft"><i class="fa-solid fa-clock fa-2xs"></i> Pending</span>
                            @endif
                        </td>
                    </tr>
                    @empty<tr><td colspan="4" class="dash-empty">No PO received</td></tr>@endforelse
                </tbody></table></div>
            </div></div>           

            {{-- My Invoices --}}
            <div class="dash-section"><div class="dash-card">
                <div class="dash-card-header">
                    <div class="dash-card-title"><i class="fa-solid fa-file-invoice-dollar"></i> My Invoices <span class="cn">我的发票</span></div>
                    <a href="/Buying/PurchaseInvoice" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                </div>
                <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Invoice</th><th>Date</th><th class="td-r">Amount</th><th class="td-c">Status</th></tr></thead><tbody>
                    @forelse($recentInv as $inv)
                    <tr class="row-click" onclick="window.location='/Buying/PurchaseInvoice?open={{ $inv->ID }}'">
                        <td><span class="code-chip chip-pink">{{ $inv->SW ?? '-' }}</span></td>
                        <td><span class="date-text">{{ $inv->TransDate ? \Carbon\Carbon::parse($inv->TransDate)->format('d M Y') : '-' }}</span></td>
                        <td class="td-r"><span class="amount-val">{{ number_format($inv->GrandTotal ?? 0, 2) }}</span></td>
                        <td class="td-c">@if(strtolower($inv->Status ?? '') === 'sent')<span class="badge-sm badge-sent"><i class="fa-solid fa-paper-plane fa-2xs"></i> Sent</span>@else<span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span>@endif</td>
                    </tr>
                    @empty<tr><td colspan="4" class="dash-empty">No data</td></tr>@endforelse
                </tbody></table></div>
            </div></div>

            {{-- My Delivery Notes --}}
            <div class="dash-section"><div class="dash-card">
                <div class="dash-card-header">
                    <div class="dash-card-title"><i class="fa-solid fa-truck-ramp-box"></i> My Delivery Notes <span class="cn">我的送货单</span></div>
                    <a href="/Buying/DeliveryNote" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                </div>
                <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>SJ Code</th><th>Date</th><th class="td-c">Items</th><th class="td-c">Status</th></tr></thead><tbody>
                    @forelse($recentSJ as $sj)
                    <tr class="row-click" onclick="window.location='/Buying/DeliveryNote?open={{ $sj->ID }}'">
                        <td><span class="code-chip chip-green">{{ $sj->SW ?? '-' }}</span></td>
                        <td><span class="date-text">{{ $sj->TransDate ? \Carbon\Carbon::parse($sj->TransDate)->format('d M Y') : '-' }}</span></td>
                        <td class="td-c">{{ $sj->TotalItem ?? 0 }}</td>
                        <td class="td-c">@php $sjSts = strtolower($sj->Status ?? 'draft'); @endphp
                            @if($sjSts === 'received')<span class="badge-sm badge-received"><i class="fa-solid fa-circle-check fa-2xs"></i> Confirmed</span>
                            @elseif($sjSts === 'submitted')<span class="badge-sm badge-submitted"><i class="fa-solid fa-truck fa-2xs"></i> Transit</span>
                            @else<span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span>@endif
                        </td>
                    </tr>
                    @empty<tr><td colspan="4" class="dash-empty">No data</td></tr>@endforelse
                </tbody></table></div>
            </div></div>

        @else
        {{-- ════════ SUPERUSER TABLES ════════ --}}

            {{-- Purchase Information --}}
            <div class="dash-section"><div class="dash-card">
                <div class="dash-card-header">
                    <div class="dash-card-title"><i class="fa-solid fa-clipboard-list"></i> Recent Purchase Information</div>
                    <a href="/Buying/PurchaseInquiry" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                </div>
                <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Code</th><th>Date</th><th class="hide-mobile">Remarks</th><th class="td-c">Offer</th><th class="td-c">Status</th></tr></thead><tbody>
                    @forelse($recentPI as $pi)
                    <tr class="row-click" onclick="window.location='/Buying/PurchaseInquiry?open={{ $pi->SW }}'">
                        <td><span class="code-chip chip-amber">{{ $pi->Code ?? '-' }}</span></td>
                        <td><span class="date-text">{{ $pi->TransDate ? \Carbon\Carbon::parse($pi->TransDate)->format('d M Y') : '-' }}</span></td>
                        <td class="hide-mobile"><span class="sup-text">{{ $pi->Remarks ?? '-' }}</span></td>
                        <td class="td-c">@if($pi->OfferID)<span class="badge-sm badge-approved"><i class="fa-solid fa-circle-check fa-2xs"></i> Yes</span>@else<span class="badge-sm badge-draft"><i class="fa-regular fa-circle fa-2xs"></i> No</span>@endif</td>
                        <td class="td-c"><span class="badge-sm badge-{{ strtolower($pi->Status ?? 'draft') }}">{{ $pi->Status ?? 'Draft' }}</span></td>
                    </tr>
                    @empty<tr><td colspan="5" class="dash-empty">No data</td></tr>@endforelse
                </tbody></table></div>
            </div></div>

            {{-- Supplier Offers --}}
            <div class="dash-section"><div class="dash-card">
                <div class="dash-card-header">
                    <div class="dash-card-title"><i class="fa-solid fa-handshake" style="color:#c2410c;"></i> Recent Purchase Information Supplier</div>
                    <a href="/Buying/SupplierOffer" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                </div>
                <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Code</th><th>PI Ref</th><th>Date</th><th class="hide-mobile">Remarks</th><th class="td-c">Status</th></tr></thead><tbody>
                    @forelse($recentSO as $so)
                    <tr class="row-click" onclick="window.location='/Buying/SupplierOffer?open={{ $so->RefNo }}'">
                        <td><span class="code-chip chip-orange">{{ $so->Code ?? '-' }}</span></td>
                        <td><span class="code-chip chip-amber" style="font-size:.64rem;">{{ $so->RefNo ?? '-' }}</span></td>
                        <td><span class="date-text">{{ $so->TransDate ? \Carbon\Carbon::parse($so->TransDate)->format('d M Y') : '-' }}</span></td>
                        <td class="hide-mobile"><span class="sup-text">{{ $so->Remarks ?? '-' }}</span></td>
                        <td class="td-c">
                            @php $soSts = strtolower($so->Status ?? 'draft'); @endphp
                            @if(in_array($soSts, ['active','submitted']))<span class="badge-sm badge-approved"><i class="fa-solid fa-circle-check fa-2xs"></i> {{ ucfirst($soSts) }}</span>
                            @else<span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span>@endif
                        </td>
                    </tr>
                    @empty<tr><td colspan="5" class="dash-empty">No data</td></tr>@endforelse
                </tbody></table></div>
            </div></div>

            {{-- RPI Final --}}
            <div class="dash-section"><div class="dash-card">
                <div class="dash-card-header">
                    <div class="dash-card-title"><i class="fa-solid fa-file-circle-check" style="color:#0f766e;"></i> Recent RPI Final</div>
                    <a href="/Buying/RPIFinal" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                </div>
                <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Code</th><th>Date</th><th class="hide-mobile">Remarks</th><th class="td-c">Status</th></tr></thead><tbody>
                    @forelse($recentRPIF as $rpif)
                    <tr class="row-click" onclick="window.location='/Buying/RPIFinal?open={{ $rpif->RefNo }}'">
                        <td><span class="code-chip chip-teal">{{ $rpif->Code ?? '-' }}</span></td>
                        <td><span class="date-text">{{ $rpif->TransDate ? \Carbon\Carbon::parse($rpif->TransDate)->format('d M Y') : '-' }}</span></td>
                        <td class="hide-mobile"><span class="sup-text">{{ $rpif->Remarks ?? '-' }}</span></td>
                        <td class="td-c">
                            @php $rpifSts = strtolower($rpif->Status ?? 'draft'); @endphp
                            @if($rpifSts === 'submitted')<span class="badge-sm badge-sent"><i class="fa-solid fa-circle-check fa-2xs"></i> Submitted</span>
                            @else<span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span>@endif
                        </td>
                    </tr>
                    @empty<tr><td colspan="4" class="dash-empty">No data</td></tr>@endforelse
                </tbody></table></div>
            </div></div>

            {{-- Recent RFQ --}}
            <div class="dash-section"><div class="dash-card">
                <div class="dash-card-header">
                    <div class="dash-card-title"><i class="fa-solid fa-paper-plane"></i> Recent RFQ</div>
                    <a href="/Buying/RequestQuotation" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                </div>
                <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Ref No</th><th>Date</th><th class="hide-mobile">Remarks</th><th class="td-c">Status</th></tr></thead><tbody>
                    @forelse($recentRFQ as $rfq)
                    <tr class="row-click" onclick="window.location='/Buying/RequestQuotation?open={{ $rfq->RefNo }}'">
                        <td><span class="code-chip chip-blue">{{ $rfq->Code ?? '-' }}</span></td>
                        <td><span class="date-text">{{ $rfq->TransDate ? \Carbon\Carbon::parse($rfq->TransDate)->format('d M Y') : '-' }}</span></td>
                        <td class="hide-mobile"><span class="sup-text">{{ $rfq->Remarks ?? '-' }}</span></td>
                        <td class="td-c">
                            @php $rfqSts = strtolower($rfq->Status ?? 'pending'); @endphp
                            @if($rfqSts === 'replied')<span class="badge-sm badge-approved"><i class="fa-solid fa-circle-check fa-2xs"></i> Replied</span>
                            @else<span class="badge-sm badge-draft"><i class="fa-solid fa-clock fa-2xs"></i> Pending</span>@endif
                        </td>
                    </tr>
                    @empty<tr><td colspan="4" class="dash-empty">No data</td></tr>@endforelse
                </tbody></table></div>
            </div></div>

            {{-- Recent Quotations --}}
            <div class="dash-section"><div class="dash-card">
                <div class="dash-card-header">
                    <div class="dash-card-title"><i class="fa-solid fa-file-lines"></i> Recent Quotations</div>
                    <a href="/Buying/Quotation" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                </div>
                <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Ref No</th><th>Date</th><th class="hide-mobile">Remarks</th><th class="td-c">Status</th></tr></thead><tbody>
                    @forelse($recentQuo as $q)
                    <tr class="row-click" onclick="window.location='/Buying/Quotation?open={{ $q->RefNo }}'">
                        <td><span class="code-chip chip-indigo">{{ $q->Code ?? '-' }}</span></td>
                        <td><span class="date-text">{{ $q->TransDate ? \Carbon\Carbon::parse($q->TransDate)->format('d M Y') : '-' }}</span></td>
                        <td class="hide-mobile"><span class="sup-text">{{ $q->Remarks ?? '-' }}</span></td>
                        <td class="td-c">@if(strtolower($q->Status ?? '') === 'approved')<span class="badge-sm badge-approved"><i class="fa-solid fa-circle-check fa-2xs"></i> Approved</span>@else<span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span>@endif</td>
                    </tr>
                    @empty<tr><td colspan="4" class="dash-empty">No data</td></tr>@endforelse
                </tbody></table></div>
            </div></div>

            {{-- Recent Purchase Orders --}}
            <div class="dash-section"><div class="dash-card">
                <div class="dash-card-header">
                    <div class="dash-card-title"><i class="fa-solid fa-cart-shopping"></i> Recent Purchase Orders</div>
                    <a href="/Buying/PurchaseOrder" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                </div>
                <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>PO Code</th><th>Date</th><th class="hide-mobile">Supplier</th><th class="td-r">Amount</th><th class="td-c">Status</th></tr></thead><tbody>
                    @forelse($recentPO as $po)
                    <tr class="row-click" onclick="window.location='/Buying/PurchaseOrder?open={{ $po->ID }}'">
                        <td><span class="code-chip chip-purple">{{ $po->SW ?? '-' }}</span></td>
                        <td><span class="date-text">{{ $po->TransDate ? \Carbon\Carbon::parse($po->TransDate)->format('d M Y') : '-' }}</span></td>
                        <td class="hide-mobile"><span class="sup-text">{{ $po->Supplier ?? '-' }}</span></td>
                        <td class="td-r"><span class="amount-val">{{ number_format($po->GrandTotal ?? 0, 2) }}</span></td>
                        <td class="td-c">@if(strtolower($po->Status ?? '') === 'sent')<span class="badge-sm badge-sent"><i class="fa-solid fa-paper-plane fa-2xs"></i> Sent</span>@else<span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span>@endif</td>
                    </tr>
                    @empty<tr><td colspan="5" class="dash-empty">No data</td></tr>@endforelse
                </tbody></table></div>
            </div></div>

            {{-- Recent Invoices --}}
            <div class="dash-section"><div class="dash-card">
                <div class="dash-card-header">
                    <div class="dash-card-title"><i class="fa-solid fa-file-invoice-dollar"></i> Recent Invoices</div>
                    <a href="/Buying/PurchaseInvoice" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                </div>
                <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Invoice</th><th>Date</th><th class="hide-mobile">Supplier</th><th class="td-r">Amount</th><th class="td-c">Status</th></tr></thead><tbody>
                    @forelse($recentInv as $inv)
                    <tr class="row-click" onclick="window.location='/Buying/PurchaseInvoice?open={{ $inv->ID }}'">
                        <td><span class="code-chip chip-blue">{{ $inv->SW ?? '-' }}</span></td>
                        <td><span class="date-text">{{ $inv->TransDate ? \Carbon\Carbon::parse($inv->TransDate)->format('d M Y') : '-' }}</span></td>
                        <td class="hide-mobile"><span class="sup-text">{{ $inv->Supplier ?? '-' }}</span></td>
                        <td class="td-r"><span class="amount-val">{{ number_format($inv->GrandTotal ?? 0, 2) }}</span></td>
                        <td class="td-c">@if(strtolower($inv->Status ?? '') === 'sent')<span class="badge-sm badge-sent"><i class="fa-solid fa-paper-plane fa-2xs"></i> Sent</span>@else<span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span>@endif</td>
                    </tr>
                    @empty<tr><td colspan="5" class="dash-empty">No data</td></tr>@endforelse
                </tbody></table></div>
            </div></div>

            {{-- Recent Delivery Notes --}}
            <div class="dash-section"><div class="dash-card">
                <div class="dash-card-header">
                    <div class="dash-card-title"><i class="fa-solid fa-truck-ramp-box"></i> Recent Delivery Notes</div>
                    <a href="/Buying/DeliveryNote" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                </div>
                <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>SJ Code</th><th>Date</th><th class="hide-mobile">Supplier</th><th class="td-c">Items</th><th class="td-c">Status</th></tr></thead><tbody>
                    @forelse($recentSJ as $sj)
                    <tr class="row-click" onclick="window.location='/Buying/DeliveryNote?open={{ $sj->ID }}'">
                        <td><span class="code-chip chip-green">{{ $sj->SW ?? '-' }}</span></td>
                        <td><span class="date-text">{{ $sj->TransDate ? \Carbon\Carbon::parse($sj->TransDate)->format('d M Y') : '-' }}</span></td>
                        <td class="hide-mobile"><span class="sup-text">{{ $sj->Supplier ?? '-' }}</span></td>
                        <td class="td-c">{{ $sj->TotalItem ?? 0 }}</td>
                        <td class="td-c">@php $sjSts = strtolower($sj->Status ?? 'draft'); @endphp
                            @if($sjSts === 'received')<span class="badge-sm badge-received"><i class="fa-solid fa-circle-check fa-2xs"></i> Received</span>
                            @elseif($sjSts === 'submitted')<span class="badge-sm badge-submitted"><i class="fa-solid fa-truck fa-2xs"></i> Transit</span>
                            @else<span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span>@endif
                        </td>
                    </tr>
                    @empty<tr><td colspan="5" class="dash-empty">No data</td></tr>@endforelse
                </tbody></table></div>
            </div></div>

        @endif

    </div>
    @include('layouts.InformasiPurchaseInformation.po_detail_modal')
</div>