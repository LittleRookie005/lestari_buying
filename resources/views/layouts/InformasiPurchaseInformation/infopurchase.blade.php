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
    /* ── Status badges ── (kelas dibuat dari status: badge-<status> tanpa spasi) */
    /* Neutral / draft */
    .badge-draft       { background: #fff0e0; color: #854f0b; }
    .badge-standby     { background: #f3f4f6; color: #6b7280; }
    .badge-closed      { background: #e5e7eb; color: #374151; }
    .badge-notcreated  { background: #f3f4f6; color: #9ca3af; }
    .badge-viewonly    { background: #f3f4f6; color: #6b7280; font-size: .55rem; }
    /* Blue — in progress / sent */
    .badge-sent        { background: #dbeafe; color: #1e40af; }
    .badge-submitted   { background: #dbeafe; color: #1e40af; }
    .badge-new         { background: #dbeafe; color: #1e40af; }
    .badge-offered     { background: #dbeafe; color: #1e40af; }
    .badge-onrfq       { background: #dbeafe; color: #1e40af; }
    .badge-transit     { background: #dbeafe; color: #1e40af; }
    .badge-intransit   { background: #dbeafe; color: #1e40af; }
    /* Green — done / positive */
    .badge-received       { background: #d1fae5; color: #065f46; }
    .badge-approved       { background: #d1fae5; color: #065f46; }
    .badge-confirmed      { background: #d1fae5; color: #065f46; }
    .badge-completed      { background: #d1fae5; color: #065f46; }
    .badge-replied        { background: #d1fae5; color: #065f46; }
    .badge-fullyordered   { background: #d1fae5; color: #065f46; }
    .badge-fullyinvoiced  { background: #d1fae5; color: #065f46; }
    .badge-fullydelivered { background: #d1fae5; color: #065f46; }
    .badge-paid           { background: #d1fae5; color: #065f46; }
    /* Amber — partial / waiting */
    .badge-active          { background: #fef3c7; color: #92400e; }
    .badge-pending         { background: #fef3c7; color: #92400e; }
    .badge-onprocess       { background: #fef3c7; color: #92400e; }
    .badge-partial         { background: #fef3c7; color: #92400e; }
    .badge-partialorder    { background: #fef3c7; color: #92400e; }
    .badge-partialinvoice  { background: #fef3c7; color: #92400e; }
    .badge-partialdelivery { background: #fef3c7; color: #92400e; }
    /* Red — negative */
    .badge-rejected    { background: #fee2e2; color: #991b1b; }
    .badge-unpaid      { background: #fee2e2; color: #991b1b; }
    .sup-text { font-weight: 600; color: var(--bd-text); max-width: 400px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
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

{{-- 
    FULL DASHBOARD BLADE
    Taruh di: resources/views/dashboard.blade.php (replace yang lama)

    Komponen yang di-include:
    - components._progress_dots   (03_progress_dots.blade.php)
    - components._delivery_alerts (08_delivery_alerts.blade.php)  
    - components._timeline_modal  (04_timeline_modal.blade.php)

    Di layout utama (sebelum </body>):
    @include('components._timeline_modal')
--}}

{{-- Pakai CSS yang sudah ada dari dashboard lama + tambahan baru --}}

<div class="bd-wrap">

    {{-- ══════════ ROLE BANNER ══════════ --}}
    @if($level === 'admin pembelian')
    <div class="role-banner role-banner-buyer">
        <i class="fa-solid fa-bag-shopping"></i>
        <span>{{ __('labels.buying_dashboard') }}</span>
        <span class="role-badge role-badge-buyer">{{ __('labels.badge_buyer') }}</span>
    </div>
    @elseif($level === 'supplier')
    <div class="role-banner role-banner-supplier">
        <i class="fa-solid fa-industry"></i>
        <span>{{ __('labels.supplier_dashboard') }}</span>
        <span class="role-badge role-badge-supplier">{{ __('labels.badge_supplier') }}</span>
    </div>
    @else
    <div class="role-banner role-banner-superuser">
        <i class="fa-solid fa-shield-halved"></i>
        <span>{{ __('labels.full_overview_dashboard') }}</span>
        <span class="role-badge role-badge-superuser">{{ __('labels.badge_superuser') }}</span>
    </div>
    @endif

    {{-- ══════════ CTA BANNERS ══════════ --}}
    @if(in_array($level, ['admin pembelian', 'superuser']) && $pipeline->sj_submitted > 0)
    <div class="sj-confirm-banner">
        <div class="sj-confirm-banner-icon"><i class="fa-solid fa-clipboard-check"></i></div>
        <div class="sj-confirm-banner-info">
            <div class="sj-confirm-banner-title">{{ __('labels.sj_awaiting_confirmation') }}</div>
        </div>
        <div class="sj-confirm-banner-count">{{ $pipeline->sj_submitted }}</div>
        <a href="/scan" class="btn-goto-scan"><i class="fa-solid fa-qrcode"></i> {{ __('labels.scan') }}</a>
    </div>
    @endif

    @if($level === 'supplier' && ($pendingPOtoInvoice ?? 0) > 0)
    <div class="sj-confirm-banner" style="background:linear-gradient(135deg, #7c3aed, #4f46e5);">
        <div class="sj-confirm-banner-icon"><i class="fa-solid fa-cart-shopping"></i></div>
        <div class="sj-confirm-banner-info">
            <div class="sj-confirm-banner-title">{{ __('labels.new_po_received') }}</div>
        </div>
        <div class="sj-confirm-banner-count">{{ $pendingPOtoInvoice }}</div>
        <a href="/Buying/PurchaseInvoice" class="btn-goto-scan" style="color:#4f46e5;">
            <i class="fa-solid fa-file-invoice-dollar"></i> {{ __('labels.invoice') }}
        </a>
    </div>
    @endif

    {{-- PO yang minta teknisi & belum dikirim data teknisinya --}}
    @if(($pendingTechnicianPO ?? collect())->count() > 0)
    <div class="sj-confirm-banner" style="background:linear-gradient(135deg, #f59e0b, #d97706);">
        <div class="sj-confirm-banner-icon"><i class="fa-solid fa-user-gear"></i></div>
        <div class="sj-confirm-banner-info">
            <div class="sj-confirm-banner-title">{{ __('labels.po_awaiting_technician') }}</div>
        </div>
        <div class="sj-confirm-banner-count">{{ $pendingTechnicianPO->count() }}</div>
        <a href="/Buying/TechnicianRequest" class="btn-goto-scan" style="color:#b45309;">
            <i class="fa-solid fa-user-plus"></i> {{ __('labels.technician_request') }}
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
            @if($level === 'supplier') {{ __('labels.supply_flow') }}
            @elseif($level === 'admin pembelian') {{ __('labels.buying_flow') }}
            @else {{ __('labels.full_pipeline') }}
            @endif
        </div>

        <div class="pipeline-track">

            @if($level === 'admin pembelian')
            {{-- ═══ BUYER PIPELINE ═══ --}}

                {{-- 1. Purchase Info --}}
                <div class="pipe-stage stage-pi" onclick="window.location='/Buying/PurchaseInquiry'">
                    <div class="pipe-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                    <div class="pipe-num">{{ $pipeline->pi_total }}</div>
                    <div class="pipe-label">{{ __('labels.purchase_info') }}</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->pi_has_offer }} {{ __('labels.offered') }}</span>
                    </div>
                </div>

                {{-- 2. Supplier Offer (view only) --}}
                {{-- <div class="pipe-stage stage-so view-only">
                    <div class="pipe-icon"><i class="fa-solid fa-handshake"></i></div>
                    <div class="pipe-num">{{ $pipeline->so_total }}</div>
                    <div class="pipe-label">Supplier Offer</div>
                    <div class="pipe-viewonly-tag">{{ __('labels.view_only') }}</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->so_submitted }} {{ __('labels.badge_submitted') }}</span>
                    </div>
                </div> --}}

                {{-- 3. RFQ --}}
                <div class="pipe-stage stage-rfq" onclick="window.location='/Buying/RequestQuotation'">
                    <div class="pipe-icon"><i class="fa-solid fa-paper-plane"></i></div>
                    <div class="pipe-num">{{ $pipeline->rfq_total }}</div>
                    <div class="pipe-label">{{ __('labels.rfq') }}</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->rfq_pending }} {{ __('labels.pending') }}</span>
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->rfq_replied }} {{ __('labels.replied') }}</span>
                    </div>
                </div>

                {{-- 4. Quotation (view only) --}}
                <div class="pipe-stage stage-quo view-only">
                    <div class="pipe-icon"><i class="fa-solid fa-file-lines"></i></div>
                    <div class="pipe-num">{{ $pipeline->quo_total }}</div>
                    <div class="pipe-label">{{ __('labels.quotation') }}</div>
                    <div class="pipe-viewonly-tag">{{ __('labels.view_only') }}</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->quo_approved }} {{ __('labels.approved') }}</span>
                    </div>
                </div>

                {{-- 5. Purchase Order --}}
                <div class="pipe-stage stage-po" onclick="window.location='/Buying/PurchaseOrder'">
                    <div class="pipe-icon"><i class="fa-solid fa-cart-shopping"></i></div>
                    <div class="pipe-num">{{ $pipeline->po_total }}</div>
                    <div class="pipe-label">{{ __('labels.purchase_order') }}</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->po_draft }} {{ __('labels.badge_draft') }}</span>
                        <span class="pipe-badge" style="background:#dbeafe;color:#1e40af;">{{ $pipeline->po_sent }} {{ __('labels.badge_sent') }}</span>
                    </div>
                </div>

                {{-- 6. Invoice (view only) --}}
                <div class="pipe-stage stage-inv view-only">
                    <div class="pipe-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                    <div class="pipe-num">{{ $pipeline->inv_total }}</div>
                    <div class="pipe-label">{{ __('labels.invoice') }}</div>
                    <div class="pipe-viewonly-tag">{{ __('labels.view_only') }}</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#dbeafe;color:#1e40af;">{{ $pipeline->inv_sent }} {{ __('labels.badge_sent') }}</span>
                    </div>
                </div>

                {{-- 7. Confirm SJ --}}
                <div class="pipe-stage stage-scan" onclick="window.location='/scan'">
                    <div class="pipe-icon"><i class="fa-solid fa-qrcode"></i></div>
                    <div class="pipe-num">{{ $pipeline->sj_submitted }}</div>
                    <div class="pipe-label">{{ __('labels.confirm_sj') }}</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->sj_received }} {{ __('labels.done') }}</span>
                    </div>
                </div>

            @elseif($level === 'supplier')
            {{-- ═══ SUPPLIER PIPELINE ═══ --}}

                {{-- 1. Purchase Info --}}
                <div class="pipe-stage stage-pi" onclick="window.location='/Buying/SupplierOffer'">
                    <div class="pipe-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                    <div class="pipe-num">{{ $pipeline->pi_total }}</div>
                    <div class="pipe-label">{{ __('labels.purchase_info') }}</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->pi_has_offer }} {{ __('labels.offered') }}</span>
                    </div>
                </div>

                {{-- 2. Supplier Offer --}}
                {{-- <div class="pipe-stage stage-so" onclick="window.location='/Buying/SupplierOffer'">
                    <div class="pipe-icon"><i class="fa-solid fa-handshake"></i></div>
                    <div class="pipe-num">{{ $pipeline->so_total }}</div>
                    <div class="pipe-label">My Offer</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->so_draft }} {{ __('labels.badge_draft') }}</span>
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->so_submitted }} {{ __('labels.badge_submitted') }}</span>
                    </div>
                </div> --}}

                {{-- 3. RPI Final --}}
                <div class="pipe-stage stage-rpif" onclick="window.location='/Buying/RPIFinal'">
                    <div class="pipe-icon"><i class="fa-solid fa-file-circle-check"></i></div>
                    <div class="pipe-num">{{ $pipeline->rpif_total }}</div>
                    <div class="pipe-label">{{ __('labels.rpi_final') }}</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->rpif_draft }} {{ __('labels.badge_draft') }}</span>
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->rpif_submitted }} {{ __('labels.badge_submitted') }}</span>
                    </div>
                </div>

                {{-- 4. RFQ (view only) --}}
                <div class="pipe-stage stage-rfq view-only">
                    <div class="pipe-icon"><i class="fa-solid fa-paper-plane"></i></div>
                    <div class="pipe-num">{{ $pipeline->rfq_total }}</div>
                    <div class="pipe-label">{{ __('labels.rfq_received') }}</div>
                    <div class="pipe-viewonly-tag">{{ __('labels.view_only') }}</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->rfq_pending }} {{ __('labels.pending') }}</span>
                    </div>
                </div>

                {{-- 5. Quotation --}}
                <div class="pipe-stage stage-quo" onclick="window.location='/Buying/Quotation'">
                    <div class="pipe-icon"><i class="fa-solid fa-file-lines"></i></div>
                    <div class="pipe-num">{{ $pipeline->quo_total }}</div>
                    <div class="pipe-label">{{ __('labels.my_quotation') }}</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->quo_draft }} {{ __('labels.badge_draft') }}</span>
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->quo_approved }} {{ __('labels.approved') }}</span>
                    </div>
                </div>

                {{-- 6. PO (view only) --}}
                <div class="pipe-stage stage-po view-only">
                    <div class="pipe-icon"><i class="fa-solid fa-cart-shopping"></i></div>
                    <div class="pipe-num">{{ $pipeline->po_sent }}</div>
                    <div class="pipe-label">{{ __('labels.po_received') }}</div>
                    <div class="pipe-viewonly-tag">{{ __('labels.view_only') }}</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#dbeafe;color:#1e40af;">{{ $pipeline->po_sent }} {{ __('labels.active') }}</span>
                    </div>
                </div>

                {{-- 7. Invoice --}}
                <div class="pipe-stage stage-inv" onclick="window.location='/Buying/PurchaseInvoice'">
                    <div class="pipe-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                    <div class="pipe-num">{{ $pipeline->inv_total }}</div>
                    <div class="pipe-label">{{ __('labels.my_invoice') }}</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->inv_draft }} {{ __('labels.badge_draft') }}</span>
                        <span class="pipe-badge" style="background:#dbeafe;color:#1e40af;">{{ $pipeline->inv_sent }} {{ __('labels.badge_sent') }}</span>
                    </div>
                </div>

                {{-- 8. Delivery Note --}}
                <div class="pipe-stage stage-sj" onclick="window.location='/Buying/DeliveryNote'">
                    <div class="pipe-icon"><i class="fa-solid fa-truck-ramp-box"></i></div>
                    <div class="pipe-num">{{ $pipeline->sj_total }}</div>
                    <div class="pipe-label">{{ __('labels.delivery_note') }}</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->sj_draft }} {{ __('labels.badge_draft') }}</span>
                        <span class="pipe-badge" style="background:#dbeafe;color:#1e40af;">{{ $pipeline->sj_submitted }} {{ __('labels.transit') }}</span>
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->sj_received }} {{ __('labels.done') }}</span>
                    </div>
                </div>

            @else
            {{-- ═══ SUPERUSER PIPELINE ═══ --}}

                <div class="pipe-stage stage-pi" onclick="window.location='/Buying/PurchaseInquiry'">
                    <div class="pipe-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                    <div class="pipe-num">{{ $pipeline->pi_total }}</div>
                    <div class="pipe-label">{{ __('labels.purchase_info') }}</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->pi_has_offer }} {{ __('labels.offered') }}</span></div>
                </div>
                <div class="pipe-stage stage-so" onclick="window.location='/Buying/SupplierOffer'">
                    <div class="pipe-icon"><i class="fa-solid fa-handshake"></i></div>
                    <div class="pipe-num">{{ $pipeline->so_total }}</div>
                    <div class="pipe-label">{{ __('labels.purchase_info_supplier') }}</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->so_draft }} {{ __('labels.badge_draft') }}</span><span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->so_submitted }} {{ __('labels.badge_submitted') }}</span></div>
                </div>
                <div class="pipe-stage stage-rpif" onclick="window.location='/Buying/RPIFinal'">
                    <div class="pipe-icon"><i class="fa-solid fa-file-circle-check"></i></div>
                    <div class="pipe-num">{{ $pipeline->rpif_total }}</div>
                    <div class="pipe-label">{{ __('labels.rpi_final') }}</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->rpif_draft }} {{ __('labels.badge_draft') }}</span><span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->rpif_submitted }} {{ __('labels.badge_submitted') }}</span></div>
                </div>
                <div class="pipe-stage stage-rfq" onclick="window.location='/Buying/RequestQuotation'">
                    <div class="pipe-icon"><i class="fa-solid fa-paper-plane"></i></div>
                    <div class="pipe-num">{{ $pipeline->rfq_total }}</div>
                    <div class="pipe-label">{{ __('labels.rfq') }}</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->rfq_pending }} {{ __('labels.pending') }}</span><span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->rfq_replied }} {{ __('labels.replied') }}</span></div>
                </div>
                <div class="pipe-stage stage-quo" onclick="window.location='/Buying/Quotation'">
                    <div class="pipe-icon"><i class="fa-solid fa-file-lines"></i></div>
                    <div class="pipe-num">{{ $pipeline->quo_total }}</div>
                    <div class="pipe-label">{{ __('labels.quotation') }}</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->quo_draft }} {{ __('labels.badge_draft') }}</span><span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->quo_approved }} {{ __('labels.approved') }}</span></div>
                </div>
                <div class="pipe-stage stage-po" onclick="window.location='/Buying/PurchaseOrder'">
                    <div class="pipe-icon"><i class="fa-solid fa-cart-shopping"></i></div>
                    <div class="pipe-num">{{ $pipeline->po_total }}</div>
                    <div class="pipe-label">{{ __('labels.purchase_order') }}</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->po_draft }} {{ __('labels.badge_draft') }}</span><span class="pipe-badge" style="background:#dbeafe;color:#1e40af;">{{ $pipeline->po_sent }} {{ __('labels.badge_sent') }}</span></div>
                </div>
                <div class="pipe-stage stage-inv" onclick="window.location='/Buying/PurchaseInvoice'">
                    <div class="pipe-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                    <div class="pipe-num">{{ $pipeline->inv_total }}</div>
                    <div class="pipe-label">{{ __('labels.invoice') }}</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->inv_draft }} {{ __('labels.badge_draft') }}</span><span class="pipe-badge" style="background:#dbeafe;color:#1e40af;">{{ $pipeline->inv_sent }} {{ __('labels.badge_sent') }}</span></div>
                </div>
                <div class="pipe-stage stage-sj" onclick="window.location='/Buying/DeliveryNote'">
                    <div class="pipe-icon"><i class="fa-solid fa-truck-ramp-box"></i></div>
                    <div class="pipe-num">{{ $pipeline->sj_total }}</div>
                    <div class="pipe-label">{{ __('labels.delivery_note') }}</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#fff0e0;color:#854f0b;">{{ $pipeline->sj_draft }} {{ __('labels.badge_draft') }}</span><span class="pipe-badge" style="background:#dbeafe;color:#1e40af;">{{ $pipeline->sj_submitted }} {{ __('labels.transit') }}</span><span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->sj_received }} {{ __('labels.done') }}</span></div>
                </div>
                <div class="pipe-stage stage-scan" onclick="window.location='/scan'">
                    <div class="pipe-icon"><i class="fa-solid fa-qrcode"></i></div>
                    <div class="pipe-num">{{ $pipeline->sj_submitted }}</div>
                    <div class="pipe-label">{{ __('labels.confirm_sj') }}</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#d1fae5;color:#065f46;">{{ $pipeline->sj_received }} {{ __('labels.done') }}</span></div>
                </div>

            @endif
        </div>
    </div>

    {{-- ══════════ STAT CARDS ══════════ --}}
    @if($level === 'admin pembelian')
    <div class="stat-row" style="grid-template-columns: repeat(3, 1fr);">
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--bd-purple-l);color:var(--bd-purple);"><i class="fa-solid fa-cart-shopping"></i></div>
            <div class="stat-info"><div class="stat-label">{{ __('labels.po_sent_value') }}</div><div class="stat-val">{{ \App\Helpers\NumberParser::fmt($finance->po_sent_total ?? 0) }}</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fce7f3;color:#be185d;"><i class="fa-solid fa-file-invoice-dollar"></i></div>
            <div class="stat-info"><div class="stat-label">{{ __('labels.invoice_received') }}</div><div class="stat-val">{{ \App\Helpers\NumberParser::fmt($invoiceFinance->inv_sent_total ?? 0) }}</div></div>
        </div>
        <div class="stat-card stat-clickable" onclick="window.location='/scan'">
            <div class="stat-icon" style="background:#dbeafe;color:#1e40af;"><i class="fa-solid fa-qrcode"></i></div>
            <div class="stat-info"><div class="stat-label">{{ __('labels.awaiting_confirm') }}</div><div class="stat-val">{{ $pipeline->sj_submitted }} <small>{{ __('labels.to_scan') }}</small></div></div>
        </div>
    </div>
    @elseif($level === 'supplier')
    <div class="stat-row" style="grid-template-columns: repeat(3, 1fr);">
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--bd-purple-l);color:var(--bd-purple);"><i class="fa-solid fa-cart-shopping"></i></div>
            <div class="stat-info"><div class="stat-label">{{ __('labels.po_received') }}</div><div class="stat-val">{{ $pipeline->po_sent }} <small>/ {{ $pipeline->po_total }}</small></div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fce7f3;color:#be185d;"><i class="fa-solid fa-file-invoice-dollar"></i></div>
            <div class="stat-info"><div class="stat-label">{{ __('labels.invoice_sent') }}</div><div class="stat-val">{{ \App\Helpers\NumberParser::fmt($invoiceFinance->inv_sent_total ?? 0) }}</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#d1fae5;color:#065f46;"><i class="fa-solid fa-truck-ramp-box"></i></div>
            <div class="stat-info"><div class="stat-label">{{ __('labels.sj_delivered') }}</div><div class="stat-val">{{ $pipeline->sj_received }} <small>/ {{ $pipeline->sj_total }}</small></div></div>
        </div>
    </div>
    @else
    <div class="stat-row">
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--bd-purple-l);color:var(--bd-purple);"><i class="fa-solid fa-cart-shopping"></i></div>
            <div class="stat-info"><div class="stat-label">{{ __('labels.po_sent_value') }}</div><div class="stat-val">{{ \App\Helpers\NumberParser::fmt($finance->po_sent_total ?? 0) }}</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fce7f3;color:#be185d;"><i class="fa-solid fa-file-invoice-dollar"></i></div>
            <div class="stat-info"><div class="stat-label">{{ __('labels.invoice_sent') }}</div><div class="stat-val">{{ \App\Helpers\NumberParser::fmt($invoiceFinance->inv_sent_total ?? 0) }}</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#d1fae5;color:#065f46;"><i class="fa-solid fa-truck-ramp-box"></i></div>
            <div class="stat-info"><div class="stat-label">{{ __('labels.sj_received') }}</div><div class="stat-val">{{ $pipeline->sj_received }} <small>/ {{ $pipeline->sj_total }}</small></div></div>
        </div>
        <div class="stat-card stat-clickable" onclick="window.location='/scan'">
            <div class="stat-icon" style="background:#dbeafe;color:#1e40af;"><i class="fa-solid fa-qrcode"></i></div>
            <div class="stat-info"><div class="stat-label">{{ __('labels.awaiting_confirm') }}</div><div class="stat-val">{{ $pipeline->sj_submitted }} <small>{{ __('labels.to_scan') }}</small></div></div>
        </div>
    </div>
    @endif    

    {{-- ══════════ PIPELINE TRACKER ══════════ --}}
    {{-- @include('layouts.dashboard._pipeline', ['level' => $level, 'pipeline' => $pipeline]) --}}

    {{-- ══════════ DELIVERY ALERTS ══════════ --}}
    {{-- @include('components._delivery_alerts', ['deliveryAlerts' => $deliveryData]) --}}
    @include('components._delivery_alerts')


    {{-- ══════════════════════════════════════════════════════════════════
         TABLES — semua tabel sudah include kolom Progress + Detail
    ══════════════════════════════════════════════════════════════════ --}}
{{-- ══════════════════════════════════════════════════════════════════
         TABLES — urutan sesuai flow per role
         Buyer:     PI → RFQ(vo) → QTN(vo) → PO → INV(vo)
         Supplier:  PI(→SO) → RPIF → RFQ(vo) → QTN → PO(vo) → INV → SJ
         Superuser: PI → SO → RPIF → RFQ → QTN → PO → INV → SJ
    ══════════════════════════════════════════════════════════════════ --}}
    <div class="dash-grid-main">

        {{-- ═══════════════════════════════════════
             1. PURCHASE INFORMATION
             Buyer & Superuser: data PI, link ke PurchaseInquiry
             Supplier: data SO (supplieroffer), link ke SupplierOffer, nama tetap "Purchase Information"
        ═══════════════════════════════════════ --}}
        <div class="dash-section"><div class="dash-card">
            <div class="dash-card-header">
                <div class="dash-card-title"><i class="fa-solid fa-clipboard-list"></i> {{ __('labels.purchase_information') }}</div>
                <a href="{{ $level === 'supplier' ? '/Buying/SupplierOffer' : '/Buying/PurchaseInquiry' }}" class="view-all-link">{{ __('labels.view_all') }} <i class="fa-solid fa-arrow-right fa-xs"></i></a>
            </div>
            <div class="tbl-scroll"><table class="dtbl"><thead><tr>
                <th>{{ __('labels.code') }}</th><th>{{ __('labels.date') }}</th><th class="hide-mobile">{{ __('labels.remarks') }}</th><th class="td-c">{{ __('labels.status') }}</th><th>{{ __('labels.progress') }}</th><th class="td-c" style="width:40px"></th>
            </tr></thead><tbody>
                @if($level === 'supplier')
                    @forelse($recentSO as $so)
                    <tr class="row-click" onclick="window.location='/Buying/SupplierOffer?open_id={{ $so->ID }}'">
                        <td><span class="code-chip chip-amber">{{ $so->Code ?? '-' }}</span></td>
                        <td><span class="date-text">{{ $so->TransDate ? \Carbon\Carbon::parse($so->TransDate)->format('d M Y') : '-' }}</span></td>
                        <td class="hide-mobile"><span class="sup-text">{{ $so->Remarks ?? '-' }}</span></td>
                        <td class="td-c"><span class="badge-sm badge-{{ strtolower($so->Status ?? 'draft') }}">{{ \App\Helpers\StatusTracker::statusLabel($so->Status ?? 'Draft') }}</span></td>
                        <td>@include('components._progress_dots', ['lastStep' => $so->last_step ?? 'SO', 'module' => 'SO'])</td>
                        <td class="td-c"><button class="btn-timeline" onclick="event.stopPropagation(); openTimeline('SO', '{{ $so->ID }}')"><i class="fa-solid fa-route"></i></button></td>
                    </tr>
                    @empty<tr><td colspan="6" class="dash-empty">{{ __('labels.no_data') }}</td></tr>@endforelse
                @else
                    @forelse($recentPI as $pi)
                    <tr class="row-click" onclick="window.location='/Buying/PurchaseInquiry?open={{ $pi->SW }}'">
                        <td><span class="code-chip chip-amber">{{ $pi->Code ?? '-' }}</span></td>
                        <td><span class="date-text">{{ $pi->TransDate ? \Carbon\Carbon::parse($pi->TransDate)->format('d M Y') : '-' }}</span></td>
                        <td class="hide-mobile"><span class="sup-text">{{ $pi->Remarks ?? '-' }}</span></td>
                        <td class="td-c"><span class="badge-sm badge-{{ strtolower($pi->Status ?? 'draft') }}">{{ \App\Helpers\StatusTracker::statusLabel($pi->Status ?? 'Draft') }}</span></td>
                        <td>@include('components._progress_dots', ['lastStep' => $pi->last_step ?? 'PI', 'module' => 'PI'])</td>
                        <td class="td-c"><button class="btn-timeline" onclick="event.stopPropagation(); openTimeline('PI', '{{ $pi->ID }}')"><i class="fa-solid fa-route"></i></button></td>
                    </tr>
                    @empty<tr><td colspan="6" class="dash-empty">{{ __('labels.no_data') }}</td></tr>@endforelse
                @endif
            </tbody></table></div>
        </div></div>

        {{-- ═══════════════════════════════════════
             2. SUPPLIER OFFER — Superuser only
        ═══════════════════════════════════════ --}}
        @if(in_array($level, ['superuser']))
        @php $soVO = \App\Helpers\ModuleAccess::isViewOnly($level, 'SO'); @endphp
        <div class="dash-section"><div class="dash-card">
            <div class="dash-card-header">
                <div class="dash-card-title"><i class="fa-solid fa-handshake" style="color:#c2410c;"></i> {{ __('labels.rpi_supplier') }}
                    @if($soVO)<span class="badge-sm badge-viewonly">{{ __('labels.view_only') }}</span>@endif
                </div>
                @if(!$soVO)<a href="/Buying/SupplierOffer" class="view-all-link">{{ __('labels.view_all') }} <i class="fa-solid fa-arrow-right fa-xs"></i></a>@endif
            </div>
            <div class="tbl-scroll"><table class="dtbl"><thead><tr>
                <th>{{ __('labels.code') }}</th><th>{{ __('labels.date') }}</th><th class="hide-mobile">{{ __('labels.remarks') }}</th><th class="td-c">{{ __('labels.status') }}</th><th>{{ __('labels.progress') }}</th><th class="td-c" style="width:40px"></th>
            </tr></thead><tbody>
                @forelse($recentSO as $so)
                <tr class="row-click" onclick="window.location='/Buying/SupplierOffer?open_id={{ $so->ID }}'">
                    <td><span class="code-chip chip-orange">{{ $so->Code ?? '-' }}</span></td>
                    <td><span class="date-text">{{ $so->TransDate ? \Carbon\Carbon::parse($so->TransDate)->format('d M Y') : '-' }}</span></td>
                    <td class="hide-mobile"><span class="sup-text">{{ $so->Remarks ?? '-' }}</span></td>
                    <td class="td-c"><span class="badge-sm badge-{{ strtolower($so->Status ?? 'draft') }}">{{ \App\Helpers\StatusTracker::statusLabel($so->Status ?? 'Draft') }}</span></td>
                    <td>@include('components._progress_dots', ['lastStep' => $so->last_step ?? 'SO', 'module' => 'SO'])</td>
                    <td class="td-c"><button class="btn-timeline" onclick="event.stopPropagation(); openTimeline('SO', '{{ $so->ID }}')"><i class="fa-solid fa-route"></i></button></td>
                </tr>
                @empty<tr><td colspan="6" class="dash-empty">{{ __('labels.no_data') }}</td></tr>@endforelse
            </tbody></table></div>
        </div></div>
        @endif

        {{-- ═══════════════════════════════════════
             3. RPI FINAL — Supplier & Superuser
        ═══════════════════════════════════════ --}}
        @php $rpifVO = \App\Helpers\ModuleAccess::isViewOnly($level, 'RPIF'); @endphp
        <div class="dash-section"><div class="dash-card">
            <div class="dash-card-header">
                <div class="dash-card-title"><i class="fa-solid fa-file-circle-check" style="color:#0f766e;"></i> {{ __('labels.rpi_final') }}
                    @if($rpifVO)<span class="badge-sm badge-viewonly">{{ __('labels.view_only') }}</span>@endif
                </div>
                @if(!$rpifVO)<a href="/Buying/RPIFinal" class="view-all-link">{{ __('labels.view_all') }} <i class="fa-solid fa-arrow-right fa-xs"></i></a>@endif
            </div>
            <div class="tbl-scroll"><table class="dtbl"><thead><tr>
                <th>{{ __('labels.code') }}</th><th>{{ __('labels.date') }}</th><th class="hide-mobile">{{ __('labels.remarks') }}</th><th class="td-c">{{ __('labels.status') }}</th><th>{{ __('labels.progress') }}</th><th class="td-c" style="width:40px"></th>
            </tr></thead><tbody>
                @forelse($recentRPIF as $rpif)
                <tr class="row-click" onclick="window.location='/Buying/RPIFinal?open_id={{ $rpif->LinkSO }}'">
                    <td><span class="code-chip chip-teal">{{ $rpif->Code ?? '-' }}</span></td>
                    <td><span class="date-text">{{ $rpif->TransDate ? \Carbon\Carbon::parse($rpif->TransDate)->format('d M Y') : '-' }}</span></td>
                    <td class="hide-mobile"><span class="sup-text">{{ $rpif->Remarks ?? '-' }}</span></td>
                    <td class="td-c"><span class="badge-sm badge-{{ strtolower($rpif->Status ?? 'draft') }}">{{ \App\Helpers\StatusTracker::statusLabel($rpif->Status ?? 'Draft') }}</span></td>
                    <td>@include('components._progress_dots', ['lastStep' => $rpif->last_step ?? 'PIF', 'module' => 'PIF'])</td>
                    <td class="td-c"><button class="btn-timeline" onclick="event.stopPropagation(); openTimeline('PIF', '{{ $rpif->ID }}')"><i class="fa-solid fa-route"></i></button></td>
                </tr>
                @empty<tr><td colspan="6" class="dash-empty">{{ __('labels.no_data') }}</td></tr>@endforelse
            </tbody></table></div>
        </div></div>

        {{-- ═══════════════════════════════════════
             4. RFQ — Buyer(full), Supplier(VIEW ONLY), Superuser(full)
        ═══════════════════════════════════════ --}}
        @php $rfqVO = \App\Helpers\ModuleAccess::isViewOnly($level, 'RFQ'); @endphp
        <div class="dash-section"><div class="dash-card">
            <div class="dash-card-header">
                <div class="dash-card-title">
                    <i class="fa-solid fa-paper-plane"></i> {{ __('labels.request_for_quotation') }}
                    @if($rfqVO)<span class="badge-sm badge-viewonly">{{ __('labels.view_only') }}</span>@endif
                </div>
                @if(!$rfqVO)<a href="/Buying/RequestQuotation" class="view-all-link">{{ __('labels.view_all') }} <i class="fa-solid fa-arrow-right fa-xs"></i></a>@endif
            </div>
            <div class="tbl-scroll"><table class="dtbl"><thead><tr>
                <th>{{ __('labels.code') }}</th><th>{{ __('labels.date') }}</th><th class="hide-mobile">{{ __('labels.remarks') }}</th><th class="td-c">{{ __('labels.status') }}</th><th>{{ __('labels.progress') }}</th><th class="td-c" style="width:40px"></th>
            </tr></thead><tbody>
                @forelse($recentRFQ as $rfq)
                <tr class="row-click" onclick="window.location='/Buying/RequestQuotation?open_id={{ $rfq->LinkPIF }}'">
                    <td><span class="code-chip chip-blue">{{ $rfq->Code ?? '-' }}</span></td>
                    <td><span class="date-text">{{ $rfq->TransDate ? \Carbon\Carbon::parse($rfq->TransDate)->format('d M Y') : '-' }}</span></td>
                    <td class="hide-mobile"><span class="sup-text">{{ $rfq->Remarks ?? '-' }}</span></td>
                    <td class="td-c">
                        @if(strtolower($rfq->Status ?? '') === 'replied')<span class="badge-sm badge-approved"><i class="fa-solid fa-circle-check fa-2xs"></i> {{ __('labels.replied') }}</span>
                        @else<span class="badge-sm badge-draft"><i class="fa-solid fa-clock fa-2xs"></i> {{ __('labels.pending') }}</span>@endif
                    </td>
                    <td>@include('components._progress_dots', ['lastStep' => $rfq->last_step ?? 'RFQ', 'module' => 'RFQ'])</td>
                    <td class="td-c"><button class="btn-timeline" onclick="event.stopPropagation(); openTimeline('RFQ', '{{ $rfq->ID }}')"><i class="fa-solid fa-route"></i></button></td>
                </tr>
                @empty<tr><td colspan="6" class="dash-empty">{{ __('labels.no_data') }}</td></tr>@endforelse
            </tbody></table></div>
        </div></div>

        {{-- ═══════════════════════════════════════
             5. QUOTATION — Buyer(VIEW ONLY), Supplier(full), Superuser(full)
        ═══════════════════════════════════════ --}}
        @php $qtnVO = \App\Helpers\ModuleAccess::isViewOnly($level, 'QTN'); @endphp
        <div class="dash-section"><div class="dash-card">
            <div class="dash-card-header">
                <div class="dash-card-title">
                    <i class="fa-solid fa-file-lines"></i> {{ __('labels.quotation') }}
                    @if($qtnVO)<span class="badge-sm badge-viewonly">{{ __('labels.view_only') }}</span>@endif
                </div>
                @if(!$qtnVO)<a href="/Buying/Quotation" class="view-all-link">{{ __('labels.view_all') }} <i class="fa-solid fa-arrow-right fa-xs"></i></a>@endif
            </div>
            <div class="tbl-scroll"><table class="dtbl"><thead><tr>
                <th>{{ __('labels.code') }}</th><th>{{ __('labels.date') }}</th><th class="hide-mobile">{{ __('labels.remarks') }}</th><th class="td-c">{{ __('labels.status') }}</th><th>{{ __('labels.progress') }}</th><th class="td-c" style="width:40px"></th>
            </tr></thead><tbody>
                @forelse($recentQuo as $q)
                <tr class="row-click" onclick="window.location='/Buying/Quotation?open_id={{ $q->LinkID }}'">
                    <td><span class="code-chip chip-indigo">{{ $q->Code ?? '-' }}</span></td>
                    <td><span class="date-text">{{ $q->TransDate ? \Carbon\Carbon::parse($q->TransDate)->format('d M Y') : '-' }}</span></td>
                    <td class="hide-mobile"><span class="sup-text">{{ $q->Remarks ?? '-' }}</span></td>
                    <td class="td-c"><span class="badge-sm badge-{{ strtolower($q->Status ?? 'draft') }}">{{ \App\Helpers\StatusTracker::statusLabel($q->Status ?? 'Draft') }}</span></td>
                    <td>@include('components._progress_dots', ['lastStep' => $q->last_step ?? 'QTN', 'module' => 'QTN'])</td>
                    <td class="td-c"><button class="btn-timeline" onclick="event.stopPropagation(); openTimeline('QTN', '{{ $q->ID }}')"><i class="fa-solid fa-route"></i></button></td>
                </tr>
                @empty<tr><td colspan="6" class="dash-empty">{{ __('labels.no_data') }}</td></tr>@endforelse
            </tbody></table></div>
        </div></div>

        {{-- ═══════════════════════════════════════
             6. PURCHASE ORDER — Buyer(full), Supplier(VIEW ONLY→modal), Superuser(full)
        ═══════════════════════════════════════ --}}
        @php $poVO = \App\Helpers\ModuleAccess::isViewOnly($level, 'PO'); @endphp
        <div class="dash-section"><div class="dash-card">
            <div class="dash-card-header">
                <div class="dash-card-title">
                    <i class="fa-solid fa-cart-shopping"></i>
                    {{ $poVO ? __('labels.po_received') : __('labels.purchase_orders') }}
                    @if($poVO)<span class="badge-sm badge-viewonly">{{ __('labels.view_only') }}</span>@endif
                    @if($poVO && ($pendingPOtoInvoice ?? 0) > 0)
                        <span class="badge-sm" style="background:#ef4444;color:#fff;">{{ $pendingPOtoInvoice }} {{ __('labels.badge_new') }}</span>
                    @endif
                </div>
                @if(!$poVO)<a href="/Buying/PurchaseOrder" class="view-all-link">{{ __('labels.view_all') }} <i class="fa-solid fa-arrow-right fa-xs"></i></a>@endif
            </div>
            <div class="tbl-scroll"><table class="dtbl"><thead><tr>
                <th>{{ __('labels.po_code') }}</th><th>{{ __('labels.date') }}</th>
                @if(!$poVO)<th class="hide-mobile">{{ __('labels.supplier') }}</th>@endif
                <th class="td-r">{{ __('labels.amount') }}</th><th class="td-c">{{ __('labels.status') }}</th><th>{{ __('labels.progress') }}</th><th class="td-c" style="width:40px"></th>
            </tr></thead><tbody>
                {{-- @php $poList = $poVO ? $recentPOReceived : $recentPO; @endphp --}}
                @php $poList = $recentPO; @endphp
                @forelse($poList as $po)
                <tr class="{{ $poVO ? 'row-click' : 'row-click' }}" onclick="window.location='/Buying/PurchaseOrder?open={{ $po->ID }}'">
                {{-- <tr class="{{ $poVO ? 'row-click' : 'row-click' }}" onclick="{{ $poVO ? 'openPOModal('.$po->ID.')' : "window.location='/Buying/PurchaseOrder?open=".$po->ID."'" }}"> --}}
                    <td><span class="code-chip chip-purple">{{ $po->SW ?? '-' }}</span></td>
                    <td><span class="date-text">{{ $po->TransDate ? \Carbon\Carbon::parse($po->TransDate)->format('d M Y') : '-' }}</span></td>
                    @if(!$poVO)<td class="hide-mobile"><span class="sup-text">{{ $po->Supplier ?? '-' }}</span></td>@endif
                    <td class="td-r"><span class="amount-val">{{ \App\Helpers\NumberParser::fmt($po->GrandTotal ?? 0) }}</span></td>
                    <td class="td-c"><span class="badge-sm badge-{{ strtolower(str_replace(' ', '', $po->Status ?? 'draft')) }}">{{ \App\Helpers\StatusTracker::statusLabel($po->Status ?? 'Draft') }}</span></td>
                    <td>@include('components._progress_dots', ['lastStep' => $po->last_step ?? 'PO', 'module' => 'PO'])</td>
                    <td class="td-c"><button class="btn-timeline" onclick="event.stopPropagation(); openTimeline('PO', '{{ $po->ID }}')"><i class="fa-solid fa-route"></i></button></td>
                </tr>
                @empty<tr><td colspan="{{ $poVO ? 6 : 7 }}" class="dash-empty">{{ __('labels.no_data') }}</td></tr>@endforelse
            </tbody></table></div>
        </div></div>

        {{-- ═══════════════════════════════════════
             7. INVOICE — Buyer(VIEW ONLY), Supplier(full), Superuser(full)
        ═══════════════════════════════════════ --}}
        @php $invVO = \App\Helpers\ModuleAccess::isViewOnly($level, 'INV'); @endphp
        <div class="dash-section"><div class="dash-card">
            <div class="dash-card-header">
                <div class="dash-card-title">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                    {{ $level === 'supplier' ? __('labels.my_invoices') : __('labels.invoices') }}
                    @if($invVO)<span class="badge-sm badge-viewonly">{{ __('labels.view_only') }}</span>@endif
                </div>
                @if(!$invVO)<a href="/Buying/PurchaseInvoice" class="view-all-link">{{ __('labels.view_all') }} <i class="fa-solid fa-arrow-right fa-xs"></i></a>@endif
            </div>
            <div class="tbl-scroll"><table class="dtbl"><thead><tr>
                <th>{{ __('labels.invoice') }}</th><th>{{ __('labels.date') }}</th><th class="hide-mobile">{{ __('labels.supplier') }}</th><th class="td-r">{{ __('labels.amount') }}</th><th class="td-c">{{ __('labels.status') }}</th><th>{{ __('labels.progress') }}</th><th class="td-c" style="width:40px"></th>
            </tr></thead><tbody>
                @forelse($recentInv as $inv)
                <tr class="row-click" onclick="window.location='/Buying/PurchaseInvoice?open={{ $inv->ID }}'">
                    <td><span class="code-chip chip-pink">{{ $inv->SW ?? '-' }}</span></td>
                    <td><span class="date-text">{{ $inv->TransDate ? \Carbon\Carbon::parse($inv->TransDate)->format('d M Y') : '-' }}</span></td>
                    <td class="hide-mobile"><span class="sup-text">{{ $inv->Supplier ?? '-' }}</span></td>
                    <td class="td-r"><span class="amount-val">{{ \App\Helpers\NumberParser::fmt($inv->GrandTotal ?? 0) }}</span></td>
                    <td class="td-c"><span class="badge-sm badge-{{ strtolower($inv->Status ?? 'draft') }}">{{ \App\Helpers\StatusTracker::statusLabel($inv->Status ?? 'Draft') }}</span></td>
                    <td>@include('components._progress_dots', ['lastStep' => $inv->last_step ?? 'INV', 'module' => 'INV'])</td>
                    <td class="td-c"><button class="btn-timeline" onclick="event.stopPropagation(); openTimeline('INV', '{{ $inv->ID }}')"><i class="fa-solid fa-route"></i></button></td>
                </tr>
                @empty<tr><td colspan="7" class="dash-empty">{{ __('labels.no_data') }}</td></tr>@endforelse
            </tbody></table></div>
        </div></div>

        {{-- ═══════════════════════════════════════
             8. SURAT JALAN — Supplier(full) & Superuser(full)
             Buyer tidak lihat tabel ini (confirm via scan banner)
        ═══════════════════════════════════════ --}}
        @php $sjVO = \App\Helpers\ModuleAccess::isViewOnly($level, 'SJ'); $sjShowSup = ($level !== 'supplier'); @endphp
        <div class="dash-section"><div class="dash-card">
            <div class="dash-card-header">
                <div class="dash-card-title"><i class="fa-solid fa-truck-ramp-box"></i> {{ $level === 'supplier' ? __('labels.my_delivery_notes') : __('labels.delivery_notes') }}
                    @if($sjVO)<span class="badge-sm badge-viewonly">{{ __('labels.view_only') }}</span>@endif
                </div>
                @if(!$sjVO)<a href="/Buying/DeliveryNote" class="view-all-link">{{ __('labels.view_all') }} <i class="fa-solid fa-arrow-right fa-xs"></i></a>@endif
            </div>
            <div class="tbl-scroll"><table class="dtbl"><thead><tr>
                <th>{{ __('labels.sj_code') }}</th><th>{{ __('labels.date') }}</th>@if($sjShowSup)<th class="hide-mobile">{{ __('labels.supplier') }}</th>@endif<th class="td-c">{{ __('labels.items') }}</th><th class="td-c">{{ __('labels.status') }}</th><th>{{ __('labels.progress') }}</th><th class="td-c" style="width:40px"></th>
            </tr></thead><tbody>
                @forelse($recentSJ as $sj)
                <tr class="row-click" onclick="window.location='/Buying/DeliveryNote?open={{ $sj->ID }}'">
                    <td><span class="code-chip chip-green">{{ $sj->SW ?? '-' }}</span></td>
                    <td><span class="date-text">{{ $sj->TransDate ? \Carbon\Carbon::parse($sj->TransDate)->format('d M Y') : '-' }}</span></td>
                    @if($sjShowSup)<td class="hide-mobile"><span class="sup-text">{{ $sj->Supplier ?? '-' }}</span></td>@endif
                    <td class="td-c">{{ $sj->TotalItem ?? 0 }}</td>
                    <td class="td-c">
                        @php $sjSts = strtolower($sj->Status ?? 'draft'); @endphp
                        @if($sjSts === 'received')<span class="badge-sm badge-received"><i class="fa-solid fa-circle-check fa-2xs"></i> {{ __('labels.confirmed') }}</span>
                        @elseif($sjSts === 'submitted')<span class="badge-sm badge-submitted"><i class="fa-solid fa-truck fa-2xs"></i> {{ __('labels.transit') }}</span>
                        @else<span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> {{ __('labels.badge_draft') }}</span>@endif
                    </td>
                    <td>@include('components._progress_dots', ['lastStep' => $sj->last_step ?? 'SJ', 'module' => 'SJ'])</td>
                    <td class="td-c"><button class="btn-timeline" onclick="event.stopPropagation(); openTimeline('SJ', '{{ $sj->ID }}')"><i class="fa-solid fa-route"></i></button></td>
                </tr>
                @empty<tr><td colspan="{{ $sjShowSup ? 7 : 6 }}" class="dash-empty">{{ __('labels.no_data') }}</td></tr>@endforelse
            </tbody></table></div>
        </div></div>

        {{-- ═══════════════════════════════════════
             9. REQUEST TEKNISI — Supplier(full), Buyer & Superuser(pantau)
             Tampil hanya bila ada dokumen / ada PO yang menunggu data teknisi.
        ═══════════════════════════════════════ --}}
        @php
            $trqVO      = \App\Helpers\ModuleAccess::isViewOnly($level, 'TRQ');
            $trqPending = $pendingTechnicianPO ?? collect();
            $trqRows    = $recentTRQ ?? collect();
        @endphp
        @if($trqRows->count() > 0 || $trqPending->count() > 0)
        <div class="dash-section"><div class="dash-card">
            <div class="dash-card-header">
                <div class="dash-card-title"><i class="fa-solid fa-user-gear" style="color:#d97706;"></i> {{ __('labels.technician_request') }}
                    @if($trqVO)<span class="badge-sm badge-viewonly">{{ __('labels.view_only') }}</span>@endif
                    @if($trqPending->count() > 0)
                        <span class="badge-sm" style="background:#f59e0b;color:#fff;">{{ $trqPending->count() }} {{ __('labels.pending') }}</span>
                    @endif
                </div>
                <a href="/Buying/TechnicianRequest" class="view-all-link">{{ __('labels.view_all') }} <i class="fa-solid fa-arrow-right fa-xs"></i></a>
            </div>
            <div class="tbl-scroll"><table class="dtbl"><thead><tr>
                <th>{{ __('labels.technician_request_code') }}</th><th>{{ __('labels.code_po') }}</th><th>{{ __('labels.date') }}</th><th class="hide-mobile">{{ __('labels.supplier') }}</th><th class="td-c">{{ __('labels.total_technician') }}</th><th class="td-c">{{ __('labels.status') }}</th>
            </tr></thead><tbody>
                {{-- PO yang masih menunggu data teknisi --}}
                @foreach($trqPending as $ptp)
                <tr class="row-click" onclick="window.location='/Buying/TechnicianRequest?po={{ $ptp->ID }}'">
                    <td><span class="code-chip" style="background:#fff4e5;color:#c76e00;">{{ __('labels.badge_new') }}</span></td>
                    <td><span class="code-chip chip-blue">{{ $ptp->SW ?? '-' }}</span></td>
                    <td><span class="date-text">{{ $ptp->TransDate ? \Carbon\Carbon::parse($ptp->TransDate)->format('d M Y') : '-' }}</span></td>
                    <td class="hide-mobile"><span class="sup-text">{{ $ptp->Supplier ?? '-' }}</span></td>
                    <td class="td-c">-</td>
                    <td class="td-c"><span class="badge-sm badge-draft"><i class="fa-solid fa-hourglass-half fa-2xs"></i> {{ __('labels.pending') }}</span></td>
                </tr>
                @endforeach

                {{-- Dokumen Request Teknisi yang sudah dibuat --}}
                @forelse($trqRows as $trq)
                <tr class="row-click" onclick="window.location='/Buying/TechnicianRequest?open={{ $trq->ID }}'">
                    <td><span class="code-chip chip-purple">{{ $trq->SW ?? '-' }}</span></td>
                    <td><span class="code-chip chip-blue">{{ $trq->CodePO ?? '-' }}</span></td>
                    <td><span class="date-text">{{ $trq->TransDate ? \Carbon\Carbon::parse($trq->TransDate)->format('d M Y') : '-' }}</span></td>
                    <td class="hide-mobile"><span class="sup-text">{{ $trq->Supplier ?? '-' }}</span></td>
                    <td class="td-c">{{ $trq->TotalTech ?? 0 }}</td>
                    <td class="td-c">
                        @if(($trq->Status ?? '') === 'Submitted')
                            <span class="badge-sm badge-submitted"><i class="fa-solid fa-circle-check fa-2xs"></i> {{ __('labels.badge_submitted') }}</span>
                        @else
                            <span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> {{ __('labels.badge_draft') }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                    @if($trqPending->count() === 0)
                    <tr><td colspan="6" class="dash-empty">{{ __('labels.no_data') }}</td></tr>
                    @endif
                @endforelse
            </tbody></table></div>
        </div></div>
        @endif

    </div>

    @include('layouts.InformasiPurchaseInformation.po_detail_modal')
</div>