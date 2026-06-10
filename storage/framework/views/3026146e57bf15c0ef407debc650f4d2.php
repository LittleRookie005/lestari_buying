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

    .code-chip { font-family: 'Courier New', monospace; font-size: .72rem; font-weight: 700; padding: 2px 8px; border-radius: 4px; }
    .chip-blue { background: #dbeafe; color: #1e40af; }
    .chip-green { background: #d1fae5; color: #065f46; }
    .chip-purple { background: var(--bd-purple-l); color: var(--bd-purple); }
    .chip-amber { background: #fef3c7; color: #92400e; }
    .chip-indigo { background: #e0e7ff; color: #3730a3; }
    .chip-pink { background: #fce7f3; color: #be185d; }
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

    /* ── Sidebar ── */
    .sup-rank { display: flex; align-items: center; gap: .625rem; padding: .5rem .75rem; border-bottom: 1px solid #f3f3f3; }
    .sup-rank:last-child { border-bottom: none; }
    .sup-rank:hover { background: #faf9ff; }
    .sup-rank-no { width: 24px; height: 24px; border-radius: 50%; background: var(--bd-purple-l); color: var(--bd-purple); font-size: .7rem; font-weight: 800; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .sup-rank-no.gold { background: #fef3c7; color: #92400e; }
    .sup-rank-no.silver { background: #e5e7eb; color: #374151; }
    .sup-rank-no.bronze { background: #fed7aa; color: #9a3412; }
    .sup-rank-info { flex: 1; min-width: 0; }
    .sup-rank-name { font-size: .8rem; font-weight: 700; color: var(--bd-text); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .sup-rank-meta { font-size: .68rem; color: var(--bd-muted); }
    .sup-rank-val { font-family: 'Courier New', monospace; font-weight: 700; color: var(--bd-purple); font-size: .82rem; text-align: right; white-space: nowrap; }

    .summary-row { display: flex; justify-content: space-between; align-items: center; padding: .5rem .625rem; background: #f8f7fa; border-radius: 8px; }
    .summary-row + .summary-row { margin-top: .5rem; }
    .summary-row-label { font-size: .75rem; color: #6b7280; font-weight: 600; }
    .summary-row-label i { margin-right: 4px; }
    .summary-row-val { font-size: .9rem; font-weight: 800; color: var(--bd-text); }
    .summary-row-highlight { background: #f0fdf4; border: 1px solid #bbf7d0; }
    .summary-row-highlight .summary-row-val { color: #065f46; }

    .qa-link { text-decoration: none; display: flex; align-items: center; gap: .625rem; padding: .5rem .75rem; border: 1px solid var(--bd-border); border-radius: 8px; transition: all .15s; color: var(--bd-text); background: #fff; }
    .qa-link:hover { border-color: var(--bd-purple); background: #faf9ff; }
    .qa-link-label { font-size: .78rem; font-weight: 600; }
    .qa-link-badge { margin-left: auto; background: var(--bd-red); color: #fff; font-size: .6rem; font-weight: 700; padding: 2px 8px; border-radius: 10px; }

    .dash-grid-3 { display: grid; grid-template-columns: 2fr 1fr; gap: .875rem; }
    .view-all-link { font-size: .72rem; font-weight: 600; color: var(--bd-purple); text-decoration: none; display: inline-flex; align-items: center; gap: 4px; }
    .view-all-link:hover { color: #5e50ee; }
    .dash-empty { text-align: center; padding: 1.5rem; color: var(--bd-muted); font-size: .8rem; }
    .hide-mobile { }

    /* ══ Responsive ══ */
    @media (max-width: 1024px) {
        .stat-row { grid-template-columns: repeat(2, 1fr) !important; }
        .dash-grid-3 { grid-template-columns: 1fr; }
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
        .sup-rank { padding: .4rem .625rem; gap: .5rem; }
        .sup-rank-name { font-size: .72rem; }
        .sup-rank-val { font-size: .72rem; }
        .sup-rank-no { width: 22px; height: 22px; font-size: .62rem; }
        .summary-row-label { font-size: .68rem; }
        .summary-row-val { font-size: .8rem; }
        .qa-link { padding: .4rem .625rem; gap: .5rem; }
        .qa-link-label { font-size: .72rem; }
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

    
    <?php if($level === 'admin pembelian'): ?>
    <div class="role-banner role-banner-buyer">
        <i class="fa-solid fa-bag-shopping"></i>
        <span>Buying Dashboard</span>
        <span class="role-badge role-badge-buyer">Buyer</span>
    </div>
    <?php elseif($level === 'supplier'): ?>
    <div class="role-banner role-banner-supplier">
        <i class="fa-solid fa-industry"></i>
        <span>Supplier Dashboard</span>
        <span class="role-badge role-badge-supplier">Supplier</span>
    </div>
    <?php else: ?>
    <div class="role-banner role-banner-superuser">
        <i class="fa-solid fa-shield-halved"></i>
        <span>Full Overview Dashboard</span>
        <span class="role-badge role-badge-superuser">Superuser</span>
    </div>
    <?php endif; ?>

    
    <?php if(in_array($level, ['admin pembelian', 'superuser']) && $pipeline->sj_submitted > 0): ?>
    <div class="sj-confirm-banner">
        <div class="sj-confirm-banner-icon"><i class="fa-solid fa-clipboard-check"></i></div>
        <div class="sj-confirm-banner-info">
            <div class="sj-confirm-banner-title">Delivery Notes Awaiting Confirmation</div>
            <div class="sj-confirm-banner-sub">有送货单等待确认 — Scan to confirm received goods</div>
        </div>
        <div class="sj-confirm-banner-count"><?php echo e($pipeline->sj_submitted); ?></div>
        <a href="/scan" class="btn-goto-scan"><i class="fa-solid fa-qrcode"></i> Open Scan</a>
    </div>
    <?php endif; ?>

    
    <div class="pipeline-section">
        <div class="pipeline-section-title">
            <i class="fa-solid fa-diagram-project"></i>
            <?php if($level === 'supplier'): ?> Supply Flow
            <?php elseif($level === 'admin pembelian'): ?> Buying Flow
            <?php else: ?> Full Pipeline
            <?php endif; ?>
        </div>

        <div class="pipeline-track">

            <?php if($level === 'admin pembelian'): ?>
            

                
                <div class="pipe-stage stage-pi" onclick="window.location='/Buying/PurchaseInquiry'">>
                    <div class="pipe-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                    <div class="pipe-num"><?php echo e($pipeline->pi_total); ?></div>
                    <div class="pipe-label">Purchase Info</div>
                    <div class="pipe-viewonly-tag">View Only</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;"><?php echo e($pipeline->pi_has_offer); ?> offered</span>
                    </div>
                </div>

                <div class="pipe-stage stage-rfq" onclick="window.location='/Buying/RequestQuotation'">
                    <div class="pipe-icon"><i class="fa-solid fa-paper-plane"></i></div>
                    <div class="pipe-num"><?php echo e($pipeline->rfq_total); ?></div>
                    <div class="pipe-label">RFQ</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;"><?php echo e($pipeline->rfq_pending); ?> pending</span>
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;"><?php echo e($pipeline->rfq_replied); ?> replied</span>
                    </div>
                </div>

                <div class="pipe-stage stage-quo view-only">
                    <div class="pipe-icon"><i class="fa-solid fa-file-lines"></i></div>
                    <div class="pipe-num"><?php echo e($pipeline->quo_total); ?></div>
                    <div class="pipe-label">Quotation</div>
                    <div class="pipe-viewonly-tag">View Only</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;"><?php echo e($pipeline->quo_approved); ?> approved</span>
                    </div>
                </div>

                <div class="pipe-stage stage-po" onclick="window.location='/Buying/PurchaseOrder'">
                    <div class="pipe-icon"><i class="fa-solid fa-cart-shopping"></i></div>
                    <div class="pipe-num"><?php echo e($pipeline->po_total); ?></div>
                    <div class="pipe-label">Purchase Order</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;"><?php echo e($pipeline->po_draft); ?> draft</span>
                        <span class="pipe-badge" style="background:#dbeafe;color:#1e40af;"><?php echo e($pipeline->po_sent); ?> sent</span>
                    </div>
                </div>

                <div class="pipe-stage stage-inv view-only">
                    <div class="pipe-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                    <div class="pipe-num"><?php echo e($pipeline->inv_total); ?></div>
                    <div class="pipe-label">Invoice</div>
                    <div class="pipe-viewonly-tag">View Only</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#dbeafe;color:#1e40af;"><?php echo e($pipeline->inv_sent); ?> sent</span>
                    </div>
                </div>

                <div class="pipe-stage stage-scan" onclick="window.location='/scan'">
                    <div class="pipe-icon"><i class="fa-solid fa-qrcode"></i></div>
                    <div class="pipe-num"><?php echo e($pipeline->sj_submitted); ?></div>
                    <div class="pipe-label">Confirm SJ</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;"><?php echo e($pipeline->sj_received); ?> done</span>
                    </div>
                </div>

            <?php elseif($level === 'supplier'): ?>
            

                <div class="pipe-stage stage-pi" onclick="window.location='/Buying/SupplierOffer'">
                    <div class="pipe-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                    <div class="pipe-num"><?php echo e($pipeline->pi_total); ?></div>
                    <div class="pipe-label">Purchase Info</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;"><?php echo e($pipeline->pi_has_offer); ?> offered</span>
                    </div>
                </div>

                <div class="pipe-stage stage-rfq view-only">
                    <div class="pipe-icon"><i class="fa-solid fa-paper-plane"></i></div>
                    <div class="pipe-num"><?php echo e($pipeline->rfq_total); ?></div>
                    <div class="pipe-label">RFQ Received</div>
                    <div class="pipe-viewonly-tag">View Only</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;"><?php echo e($pipeline->rfq_pending); ?> pending</span>
                    </div>
                </div>

                <div class="pipe-stage stage-quo" onclick="window.location='/Buying/Quotation'">
                    <div class="pipe-icon"><i class="fa-solid fa-file-lines"></i></div>
                    <div class="pipe-num"><?php echo e($pipeline->quo_total); ?></div>
                    <div class="pipe-label">My Quotation</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;"><?php echo e($pipeline->quo_draft); ?> draft</span>
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;"><?php echo e($pipeline->quo_approved); ?> approved</span>
                    </div>
                </div>

                <div class="pipe-stage stage-po view-only">
                    <div class="pipe-icon"><i class="fa-solid fa-cart-shopping"></i></div>
                    <div class="pipe-num"><?php echo e($pipeline->po_sent); ?></div>
                    <div class="pipe-label">PO Received</div>
                    <div class="pipe-viewonly-tag">View Only</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#dbeafe;color:#1e40af;"><?php echo e($pipeline->po_sent); ?> active</span>
                    </div>
                </div>

                <div class="pipe-stage stage-inv" onclick="window.location='/Buying/PurchaseInvoice'">
                    <div class="pipe-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                    <div class="pipe-num"><?php echo e($pipeline->inv_total); ?></div>
                    <div class="pipe-label">My Invoice</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;"><?php echo e($pipeline->inv_draft); ?> draft</span>
                        <span class="pipe-badge" style="background:#dbeafe;color:#1e40af;"><?php echo e($pipeline->inv_sent); ?> sent</span>
                    </div>
                </div>

                <div class="pipe-stage stage-sj" onclick="window.location='/Buying/DeliveryNote'">
                    <div class="pipe-icon"><i class="fa-solid fa-truck-ramp-box"></i></div>
                    <div class="pipe-num"><?php echo e($pipeline->sj_total); ?></div>
                    <div class="pipe-label">Delivery Note</div>
                    <div class="pipe-sub">
                        <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;"><?php echo e($pipeline->sj_draft); ?> draft</span>
                        <span class="pipe-badge" style="background:#dbeafe;color:#1e40af;"><?php echo e($pipeline->sj_submitted); ?> transit</span>
                        <span class="pipe-badge" style="background:#d1fae5;color:#065f46;"><?php echo e($pipeline->sj_received); ?> done</span>
                    </div>
                </div>

            <?php else: ?>
            

                <div class="pipe-stage stage-pi" onclick="window.location='/Buying/PurchaseInquiry'">
                    <div class="pipe-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                    <div class="pipe-num"><?php echo e($pipeline->pi_total); ?></div>
                    <div class="pipe-label">Purchase Info</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#d1fae5;color:#065f46;"><?php echo e($pipeline->pi_has_offer); ?> offered</span></div>
                </div>
                <div class="pipe-stage stage-rfq" onclick="window.location='/Buying/RequestQuotation'">
                    <div class="pipe-icon"><i class="fa-solid fa-paper-plane"></i></div>
                    <div class="pipe-num"><?php echo e($pipeline->rfq_total); ?></div>
                    <div class="pipe-label">RFQ</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#fff0e0;color:#854f0b;"><?php echo e($pipeline->rfq_pending); ?> pending</span><span class="pipe-badge" style="background:#d1fae5;color:#065f46;"><?php echo e($pipeline->rfq_replied); ?> replied</span></div>
                </div>
                <div class="pipe-stage stage-quo" onclick="window.location='/Buying/Quotation'">
                    <div class="pipe-icon"><i class="fa-solid fa-file-lines"></i></div>
                    <div class="pipe-num"><?php echo e($pipeline->quo_total); ?></div>
                    <div class="pipe-label">Quotation</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#fff0e0;color:#854f0b;"><?php echo e($pipeline->quo_draft); ?> draft</span><span class="pipe-badge" style="background:#d1fae5;color:#065f46;"><?php echo e($pipeline->quo_approved); ?> approved</span></div>
                </div>
                <div class="pipe-stage stage-po" onclick="window.location='/Buying/PurchaseOrder'">
                    <div class="pipe-icon"><i class="fa-solid fa-cart-shopping"></i></div>
                    <div class="pipe-num"><?php echo e($pipeline->po_total); ?></div>
                    <div class="pipe-label">Purchase Order</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#fff0e0;color:#854f0b;"><?php echo e($pipeline->po_draft); ?> draft</span><span class="pipe-badge" style="background:#dbeafe;color:#1e40af;"><?php echo e($pipeline->po_sent); ?> sent</span></div>
                </div>
                <div class="pipe-stage stage-inv" onclick="window.location='/Buying/PurchaseInvoice'">
                    <div class="pipe-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                    <div class="pipe-num"><?php echo e($pipeline->inv_total); ?></div>
                    <div class="pipe-label">Invoice</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#fff0e0;color:#854f0b;"><?php echo e($pipeline->inv_draft); ?> draft</span><span class="pipe-badge" style="background:#dbeafe;color:#1e40af;"><?php echo e($pipeline->inv_sent); ?> sent</span></div>
                </div>
                <div class="pipe-stage stage-sj" onclick="window.location='/Buying/DeliveryNote'">
                    <div class="pipe-icon"><i class="fa-solid fa-truck-ramp-box"></i></div>
                    <div class="pipe-num"><?php echo e($pipeline->sj_total); ?></div>
                    <div class="pipe-label">Delivery Note</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#fff0e0;color:#854f0b;"><?php echo e($pipeline->sj_draft); ?> draft</span><span class="pipe-badge" style="background:#dbeafe;color:#1e40af;"><?php echo e($pipeline->sj_submitted); ?> transit</span><span class="pipe-badge" style="background:#d1fae5;color:#065f46;"><?php echo e($pipeline->sj_received); ?> done</span></div>
                </div>
                <div class="pipe-stage stage-scan" onclick="window.location='/scan'">
                    <div class="pipe-icon"><i class="fa-solid fa-qrcode"></i></div>
                    <div class="pipe-num"><?php echo e($pipeline->sj_submitted); ?></div>
                    <div class="pipe-label">Confirm SJ</div>
                    <div class="pipe-sub"><span class="pipe-badge" style="background:#d1fae5;color:#065f46;"><?php echo e($pipeline->sj_received); ?> done</span></div>
                </div>

            <?php endif; ?>
        </div>
    </div>

    
    <?php if($level === 'admin pembelian'): ?>
    <div class="stat-row" style="grid-template-columns: repeat(3, 1fr);">
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--bd-purple-l);color:var(--bd-purple);"><i class="fa-solid fa-cart-shopping"></i></div>
            <div class="stat-info"><div class="stat-label">PO Sent Value <span class="stat-label-cn">已发PO金额</span></div><div class="stat-val"><?php echo e(number_format($finance->po_sent_total ?? 0, 0, '.', ',')); ?></div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fce7f3;color:#be185d;"><i class="fa-solid fa-file-invoice-dollar"></i></div>
            <div class="stat-info"><div class="stat-label">Invoice Received <span class="stat-label-cn">已收发票</span></div><div class="stat-val"><?php echo e(number_format($invoiceFinance->inv_sent_total ?? 0, 0, '.', ',')); ?></div></div>
        </div>
        <div class="stat-card stat-clickable" onclick="window.location='/scan'">
            <div class="stat-icon" style="background:#dbeafe;color:#1e40af;"><i class="fa-solid fa-qrcode"></i></div>
            <div class="stat-info"><div class="stat-label">Awaiting Confirm <span class="stat-label-cn">待确认收货</span></div><div class="stat-val"><?php echo e($pipeline->sj_submitted); ?> <small>to scan</small></div></div>
        </div>
    </div>
    <?php elseif($level === 'supplier'): ?>
    <div class="stat-row" style="grid-template-columns: repeat(3, 1fr);">
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--bd-purple-l);color:var(--bd-purple);"><i class="fa-solid fa-cart-shopping"></i></div>
            <div class="stat-info"><div class="stat-label">PO Received <span class="stat-label-cn">已收PO</span></div><div class="stat-val"><?php echo e($pipeline->po_sent); ?> <small>/ <?php echo e($pipeline->po_total); ?></small></div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fce7f3;color:#be185d;"><i class="fa-solid fa-file-invoice-dollar"></i></div>
            <div class="stat-info"><div class="stat-label">Invoice Sent <span class="stat-label-cn">已发发票</span></div><div class="stat-val"><?php echo e(number_format($invoiceFinance->inv_sent_total ?? 0, 0, '.', ',')); ?></div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#d1fae5;color:#065f46;"><i class="fa-solid fa-truck-ramp-box"></i></div>
            <div class="stat-info"><div class="stat-label">SJ Delivered <span class="stat-label-cn">已送货</span></div><div class="stat-val"><?php echo e($pipeline->sj_received); ?> <small>/ <?php echo e($pipeline->sj_total); ?></small></div></div>
        </div>
    </div>
    <?php else: ?>
    <div class="stat-row">
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--bd-purple-l);color:var(--bd-purple);"><i class="fa-solid fa-cart-shopping"></i></div>
            <div class="stat-info"><div class="stat-label">PO Sent Value</div><div class="stat-val"><?php echo e(number_format($finance->po_sent_total ?? 0, 0, '.', ',')); ?></div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fce7f3;color:#be185d;"><i class="fa-solid fa-file-invoice-dollar"></i></div>
            <div class="stat-info"><div class="stat-label">Invoice Sent</div><div class="stat-val"><?php echo e(number_format($invoiceFinance->inv_sent_total ?? 0, 0, '.', ',')); ?></div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#d1fae5;color:#065f46;"><i class="fa-solid fa-truck-ramp-box"></i></div>
            <div class="stat-info"><div class="stat-label">SJ Received</div><div class="stat-val"><?php echo e($pipeline->sj_received); ?> <small>/ <?php echo e($pipeline->sj_total); ?></small></div></div>
        </div>
        <div class="stat-card stat-clickable" onclick="window.location='/scan'">
            <div class="stat-icon" style="background:#dbeafe;color:#1e40af;"><i class="fa-solid fa-qrcode"></i></div>
            <div class="stat-info"><div class="stat-label">Awaiting Confirm</div><div class="stat-val"><?php echo e($pipeline->sj_submitted); ?> <small>to scan</small></div></div>
        </div>
    </div>
    <?php endif; ?>

    
    <div class="dash-grid-3">
        <div>
            <?php if($level === 'admin pembelian'): ?>
            

                
                <div class="dash-section"><div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title"><i class="fa-solid fa-cart-shopping"></i> My Purchase Orders <span class="cn">我的采购订单</span></div>
                        <a href="/Buying/PurchaseOrder" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                    </div>
                    <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>PO Code</th><th>Date</th><th class="hide-mobile">Supplier</th><th class="td-r">Amount</th><th class="td-c">Status</th></tr></thead><tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentPO; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $po): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><span class="code-chip chip-purple"><?php echo e($po->SW ?? '-'); ?></span></td>
                            <td><span class="date-text"><?php echo e($po->TransDate ? \Carbon\Carbon::parse($po->TransDate)->format('d M Y') : '-'); ?></span></td>
                            <td class="hide-mobile"><span class="sup-text"><?php echo e($po->Supplier ?? '-'); ?></span></td>
                            <td class="td-r"><span class="amount-val"><?php echo e(number_format($po->GrandTotal ?? 0, 2)); ?></span></td>
                            <td class="td-c"><?php if(strtolower($po->Status ?? '') === 'sent'): ?><span class="badge-sm badge-sent"><i class="fa-solid fa-paper-plane fa-2xs"></i> Sent</span><?php else: ?><span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span><?php endif; ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="5" class="dash-empty">No data</td></tr><?php endif; ?>
                    </tbody></table></div>
                </div></div>

                
                <div class="dash-section"><div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title"><i class="fa-solid fa-clipboard-list"></i> Purchase Information <span class="cn">采购信息</span> <span class="badge-sm badge-viewonly">VIEW ONLY</span></div>
                    </div>
                    <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Code</th><th>Date</th><th class="hide-mobile">Remarks</th><th class="td-c">Offer</th><th class="td-c">Status</th></tr></thead><tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentPI; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><span class="code-chip chip-amber"><?php echo e($pi->Code ?? '-'); ?></span></td>
                            <td><span class="date-text"><?php echo e($pi->TransDate ? \Carbon\Carbon::parse($pi->TransDate)->format('d M Y') : '-'); ?></span></td>
                            <td class="hide-mobile"><span class="sup-text"><?php echo e($pi->Remarks ?? '-'); ?></span></td>
                            <td class="td-c"><?php if($pi->OfferID): ?><span class="badge-sm badge-approved"><i class="fa-solid fa-circle-check fa-2xs"></i> Yes</span><?php else: ?><span class="badge-sm badge-draft"><i class="fa-regular fa-circle fa-2xs"></i> No</span><?php endif; ?></td>
                            <td class="td-c"><span class="badge-sm badge-<?php echo e(strtolower($pi->Status ?? 'draft')); ?>"><?php echo e($pi->Status ?? 'Draft'); ?></span></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="5" class="dash-empty">No data</td></tr><?php endif; ?>
                    </tbody></table></div>
                </div></div>

                
                <div class="dash-section"><div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title"><i class="fa-solid fa-file-invoice-dollar"></i> Invoices <span class="cn">发票</span> <span class="badge-sm badge-viewonly">VIEW ONLY</span></div>
                    </div>
                    <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Invoice</th><th>Date</th><th class="hide-mobile">Supplier</th><th class="td-r">Amount</th><th class="td-c">Status</th></tr></thead><tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentInv; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><span class="code-chip chip-pink"><?php echo e($inv->SW ?? '-'); ?></span></td>
                            <td><span class="date-text"><?php echo e($inv->TransDate ? \Carbon\Carbon::parse($inv->TransDate)->format('d M Y') : '-'); ?></span></td>
                            <td class="hide-mobile"><span class="sup-text"><?php echo e($inv->Supplier ?? '-'); ?></span></td>
                            <td class="td-r"><span class="amount-val"><?php echo e(number_format($inv->GrandTotal ?? 0, 2)); ?></span></td>
                            <td class="td-c"><?php if(strtolower($inv->Status ?? '') === 'sent'): ?><span class="badge-sm badge-sent"><i class="fa-solid fa-paper-plane fa-2xs"></i> Sent</span><?php else: ?><span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span><?php endif; ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="5" class="dash-empty">No data</td></tr><?php endif; ?>
                    </tbody></table></div>
                </div></div>

            <?php elseif($level === 'supplier'): ?>
            

                
                <div class="dash-section"><div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title"><i class="fa-solid fa-clipboard-list"></i> Purchase Information <span class="cn">采购信息</span></div>
                        <a href="/Buying/SupplierOffer" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                    </div>
                    <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Code</th><th>Date</th><th class="hide-mobile">Remarks</th><th class="td-c">Offer</th><th class="td-c">Status</th></tr></thead><tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentPI; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><span class="code-chip chip-amber"><?php echo e($pi->Code ?? '-'); ?></span></td>
                            <td><span class="date-text"><?php echo e($pi->TransDate ? \Carbon\Carbon::parse($pi->TransDate)->format('d M Y') : '-'); ?></span></td>
                            <td class="hide-mobile"><span class="sup-text"><?php echo e($pi->Remarks ?? '-'); ?></span></td>
                            <td class="td-c"><?php if($pi->OfferID): ?><span class="badge-sm badge-approved"><i class="fa-solid fa-circle-check fa-2xs"></i> Yes</span><?php else: ?><span class="badge-sm badge-draft"><i class="fa-regular fa-circle fa-2xs"></i> No</span><?php endif; ?></td>
                            <td class="td-c"><span class="badge-sm badge-<?php echo e(strtolower($pi->OfferStatus ?? 'draft')); ?>"><?php echo e($pi->OfferStatus ?? '-'); ?></span></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="5" class="dash-empty">No data</td></tr><?php endif; ?>
                    </tbody></table></div>
                </div></div>

                
                <div class="dash-section"><div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title"><i class="fa-solid fa-file-lines"></i> My Quotations <span class="cn">我的报价单</span></div>
                        <a href="/Buying/Quotation" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                    </div>
                    <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Code</th><th>Date</th><th class="hide-mobile">Remarks</th><th class="td-c">Status</th></tr></thead><tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentQuo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><span class="code-chip chip-indigo"><?php echo e($q->SW ?? '-'); ?></span></td>
                            <td><span class="date-text"><?php echo e($q->TransDate ? \Carbon\Carbon::parse($q->TransDate)->format('d M Y') : '-'); ?></span></td>
                            <td class="hide-mobile"><span class="sup-text"><?php echo e($q->Remarks ?? '-'); ?></span></td>
                            <td class="td-c"><?php if(strtolower($q->Status ?? '') === 'approved'): ?><span class="badge-sm badge-approved"><i class="fa-solid fa-circle-check fa-2xs"></i> Approved</span><?php else: ?><span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span><?php endif; ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="4" class="dash-empty">No data</td></tr><?php endif; ?>
                    </tbody></table></div>
                </div></div>

                
                <div class="dash-section"><div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title"><i class="fa-solid fa-file-invoice-dollar"></i> My Invoices <span class="cn">我的发票</span></div>
                        <a href="/Buying/PurchaseInvoice" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                    </div>
                    <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Invoice</th><th>Date</th><th class="td-r">Amount</th><th class="td-c">Status</th></tr></thead><tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentInv; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><span class="code-chip chip-pink"><?php echo e($inv->SW ?? '-'); ?></span></td>
                            <td><span class="date-text"><?php echo e($inv->TransDate ? \Carbon\Carbon::parse($inv->TransDate)->format('d M Y') : '-'); ?></span></td>
                            <td class="td-r"><span class="amount-val"><?php echo e(number_format($inv->GrandTotal ?? 0, 2)); ?></span></td>
                            <td class="td-c"><?php if(strtolower($inv->Status ?? '') === 'sent'): ?><span class="badge-sm badge-sent"><i class="fa-solid fa-paper-plane fa-2xs"></i> Sent</span><?php else: ?><span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span><?php endif; ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="4" class="dash-empty">No data</td></tr><?php endif; ?>
                    </tbody></table></div>
                </div></div>

                
                <div class="dash-section"><div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title"><i class="fa-solid fa-truck-ramp-box"></i> My Delivery Notes <span class="cn">我的送货单</span></div>
                        <a href="/Buying/DeliveryNote" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                    </div>
                    <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>SJ Code</th><th>Date</th><th class="td-c">Items</th><th class="td-c">Status</th></tr></thead><tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentSJ; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sj): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><span class="code-chip chip-green"><?php echo e($sj->SW ?? '-'); ?></span></td>
                            <td><span class="date-text"><?php echo e($sj->TransDate ? \Carbon\Carbon::parse($sj->TransDate)->format('d M Y') : '-'); ?></span></td>
                            <td class="td-c"><?php echo e($sj->TotalItem ?? 0); ?></td>
                            <td class="td-c"><?php $sjSts = strtolower($sj->Status ?? 'draft'); ?>
                                <?php if($sjSts === 'received'): ?><span class="badge-sm badge-received"><i class="fa-solid fa-circle-check fa-2xs"></i> Confirmed</span>
                                <?php elseif($sjSts === 'submitted'): ?><span class="badge-sm badge-submitted"><i class="fa-solid fa-truck fa-2xs"></i> Transit</span>
                                <?php else: ?><span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span><?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="4" class="dash-empty">No data</td></tr><?php endif; ?>
                    </tbody></table></div>
                </div></div>

            <?php else: ?>
            

                
                <div class="dash-section"><div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title"><i class="fa-solid fa-clipboard-list"></i> Recent Purchase Information</div>
                        <a href="/Buying/PurchaseInquiry" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                    </div>
                    <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Code</th><th>Date</th><th class="hide-mobile">Remarks</th><th class="td-c">Offer</th><th class="td-c">Status</th></tr></thead><tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentPI; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><span class="code-chip chip-amber"><?php echo e($pi->Code ?? '-'); ?></span></td>
                            <td><span class="date-text"><?php echo e($pi->TransDate ? \Carbon\Carbon::parse($pi->TransDate)->format('d M Y') : '-'); ?></span></td>
                            <td class="hide-mobile"><span class="sup-text"><?php echo e($pi->Remarks ?? '-'); ?></span></td>
                            <td class="td-c"><?php if($pi->OfferID): ?><span class="badge-sm badge-approved"><i class="fa-solid fa-circle-check fa-2xs"></i> Yes</span><?php else: ?><span class="badge-sm badge-draft"><i class="fa-regular fa-circle fa-2xs"></i> No</span><?php endif; ?></td>
                            <td class="td-c"><span class="badge-sm badge-<?php echo e(strtolower($pi->Status ?? 'draft')); ?>"><?php echo e($pi->Status ?? 'Draft'); ?></span></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="5" class="dash-empty">No data</td></tr><?php endif; ?>
                    </tbody></table></div>
                </div></div>

                
                <div class="dash-section"><div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title"><i class="fa-solid fa-paper-plane"></i> Recent RFQ</div>
                        <a href="/Buying/RequestQuotation" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                    </div>
                    <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Ref No</th><th>Date</th><th class="hide-mobile">Remarks</th><th class="td-c">Status</th></tr></thead><tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentRFQ; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rfq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><span class="code-chip chip-blue"><?php echo e($rfq->RefNo ?? '-'); ?></span></td>
                            <td><span class="date-text"><?php echo e($rfq->TransDate ? \Carbon\Carbon::parse($rfq->TransDate)->format('d M Y') : '-'); ?></span></td>
                            <td class="hide-mobile"><span class="sup-text"><?php echo e($rfq->Remarks ?? '-'); ?></span></td>
                            <td class="td-c">
                                <?php $rfqSts = strtolower($rfq->Status ?? 'pending'); ?>
                                <?php if($rfqSts === 'replied'): ?><span class="badge-sm badge-approved"><i class="fa-solid fa-circle-check fa-2xs"></i> Replied</span>
                                <?php else: ?><span class="badge-sm badge-draft"><i class="fa-solid fa-clock fa-2xs"></i> Pending</span><?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="4" class="dash-empty">No data</td></tr><?php endif; ?>
                    </tbody></table></div>
                </div></div>

                
                <div class="dash-section"><div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title"><i class="fa-solid fa-file-lines"></i> Recent Quotations</div>
                        <a href="/Buying/Quotation" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                    </div>
                    <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Ref No</th><th>Date</th><th class="hide-mobile">Remarks</th><th class="td-c">Status</th></tr></thead><tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentQuo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><span class="code-chip chip-indigo"><?php echo e($q->RefNo ?? '-'); ?></span></td>
                            <td><span class="date-text"><?php echo e($q->TransDate ? \Carbon\Carbon::parse($q->TransDate)->format('d M Y') : '-'); ?></span></td>
                            <td class="hide-mobile"><span class="sup-text"><?php echo e($q->Remarks ?? '-'); ?></span></td>
                            <td class="td-c"><?php if(strtolower($q->Status ?? '') === 'approved'): ?><span class="badge-sm badge-approved"><i class="fa-solid fa-circle-check fa-2xs"></i> Approved</span><?php else: ?><span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span><?php endif; ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="4" class="dash-empty">No data</td></tr><?php endif; ?>
                    </tbody></table></div>
                </div></div>

                
                <div class="dash-section"><div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title"><i class="fa-solid fa-cart-shopping"></i> Recent Purchase Orders</div>
                        <a href="/Buying/PurchaseOrder" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                    </div>
                    <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>PO Code</th><th>Date</th><th class="hide-mobile">Supplier</th><th class="td-r">Amount</th><th class="td-c">Status</th></tr></thead><tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentPO; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $po): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><span class="code-chip chip-purple"><?php echo e($po->SW ?? '-'); ?></span></td>
                            <td><span class="date-text"><?php echo e($po->TransDate ? \Carbon\Carbon::parse($po->TransDate)->format('d M Y') : '-'); ?></span></td>
                            <td class="hide-mobile"><span class="sup-text"><?php echo e($po->Supplier ?? '-'); ?></span></td>
                            <td class="td-r"><span class="amount-val"><?php echo e(number_format($po->GrandTotal ?? 0, 2)); ?></span></td>
                            <td class="td-c"><?php if(strtolower($po->Status ?? '') === 'sent'): ?><span class="badge-sm badge-sent"><i class="fa-solid fa-paper-plane fa-2xs"></i> Sent</span><?php else: ?><span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span><?php endif; ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="5" class="dash-empty">No data</td></tr><?php endif; ?>
                    </tbody></table></div>
                </div></div>

                <div class="dash-section"><div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title"><i class="fa-solid fa-file-invoice-dollar"></i> Recent Invoices</div>
                        <a href="/Buying/PurchaseInvoice" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                    </div>
                    <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>Invoice</th><th>Date</th><th class="hide-mobile">Supplier</th><th class="td-r">Amount</th><th class="td-c">Status</th></tr></thead><tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentInv; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><span class="code-chip chip-blue"><?php echo e($inv->SW ?? '-'); ?></span></td>
                            <td><span class="date-text"><?php echo e($inv->TransDate ? \Carbon\Carbon::parse($inv->TransDate)->format('d M Y') : '-'); ?></span></td>
                            <td class="hide-mobile"><span class="sup-text"><?php echo e($inv->Supplier ?? '-'); ?></span></td>
                            <td class="td-r"><span class="amount-val"><?php echo e(number_format($inv->GrandTotal ?? 0, 2)); ?></span></td>
                            <td class="td-c"><?php if(strtolower($inv->Status ?? '') === 'sent'): ?><span class="badge-sm badge-sent"><i class="fa-solid fa-paper-plane fa-2xs"></i> Sent</span><?php else: ?><span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span><?php endif; ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="5" class="dash-empty">No data</td></tr><?php endif; ?>
                    </tbody></table></div>
                </div></div>

                <div class="dash-section"><div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title"><i class="fa-solid fa-truck-ramp-box"></i> Recent Delivery Notes</div>
                        <a href="/Buying/DeliveryNote" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                    </div>
                    <div class="tbl-scroll"><table class="dtbl"><thead><tr><th>SJ Code</th><th>Date</th><th class="hide-mobile">Supplier</th><th class="td-c">Items</th><th class="td-c">Status</th></tr></thead><tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentSJ; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sj): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><span class="code-chip chip-green"><?php echo e($sj->SW ?? '-'); ?></span></td>
                            <td><span class="date-text"><?php echo e($sj->TransDate ? \Carbon\Carbon::parse($sj->TransDate)->format('d M Y') : '-'); ?></span></td>
                            <td class="hide-mobile"><span class="sup-text"><?php echo e($sj->Supplier ?? '-'); ?></span></td>
                            <td class="td-c"><?php echo e($sj->TotalItem ?? 0); ?></td>
                            <td class="td-c"><?php $sjSts = strtolower($sj->Status ?? 'draft'); ?>
                                <?php if($sjSts === 'received'): ?><span class="badge-sm badge-received"><i class="fa-solid fa-circle-check fa-2xs"></i> Received</span>
                                <?php elseif($sjSts === 'submitted'): ?><span class="badge-sm badge-submitted"><i class="fa-solid fa-truck fa-2xs"></i> Transit</span>
                                <?php else: ?><span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span><?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><tr><td colspan="5" class="dash-empty">No data</td></tr><?php endif; ?>
                    </tbody></table></div>
                </div></div>

            <?php endif; ?>
        </div>

        
        <div>
            <?php if($level === 'admin pembelian'): ?>
                <div class="dash-section"><div class="dash-card">
                    <div class="dash-card-header"><div class="dash-card-title"><i class="fa-solid fa-ranking-star"></i> Top Suppliers</div></div>
                    <div>
                        <?php $__empty_1 = true; $__currentLoopData = $topSuppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ts): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="sup-rank">
                            <span class="sup-rank-no <?php echo e($loop->iteration === 1 ? 'gold' : ($loop->iteration === 2 ? 'silver' : ($loop->iteration === 3 ? 'bronze' : ''))); ?>"><?php echo e($loop->iteration); ?></span>
                            <div class="sup-rank-info"><div class="sup-rank-name"><?php echo e($ts->Supplier); ?></div><div class="sup-rank-meta"><?php echo e($ts->po_count); ?> PO(s)</div></div>
                            <div class="sup-rank-val"><?php echo e(number_format($ts->total_amount, 0, '.', ',')); ?></div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="dash-empty">No supplier data</div><?php endif; ?>
                    </div>
                </div></div>

            <?php elseif($level === 'supplier'): ?>
                <div class="dash-section"><div class="dash-card">
                    <div class="dash-card-header"><div class="dash-card-title"><i class="fa-solid fa-chart-pie"></i> My Summary</div></div>
                    <div style="padding:.75rem;">
                        <div class="summary-row"><span class="summary-row-label"><i class="fa-solid fa-paper-plane fa-xs" style="color:#1e40af;"></i> RFQ Pending</span><span class="summary-row-val"><?php echo e($pipeline->rfq_pending); ?></span></div>
                        <div class="summary-row"><span class="summary-row-label"><i class="fa-solid fa-file-lines fa-xs" style="color:#3730a3;"></i> Quotation Draft</span><span class="summary-row-val"><?php echo e($pipeline->quo_draft); ?></span></div>
                        <div class="summary-row"><span class="summary-row-label"><i class="fa-solid fa-cart-shopping fa-xs" style="color:var(--bd-purple);"></i> PO Received</span><span class="summary-row-val"><?php echo e($pipeline->po_sent); ?></span></div>
                        <div class="summary-row"><span class="summary-row-label"><i class="fa-solid fa-truck fa-xs" style="color:#1e40af;"></i> SJ In Transit</span><span class="summary-row-val"><?php echo e($pipeline->sj_submitted); ?></span></div>
                        <div class="summary-row summary-row-highlight"><span class="summary-row-label"><i class="fa-solid fa-circle-check fa-xs"></i> SJ Confirmed</span><span class="summary-row-val"><?php echo e($pipeline->sj_received); ?></span></div>
                    </div>
                </div></div>

            <?php else: ?>
                <div class="dash-section"><div class="dash-card">
                    <div class="dash-card-header"><div class="dash-card-title"><i class="fa-solid fa-ranking-star"></i> Top Suppliers</div></div>
                    <div>
                        <?php $__empty_1 = true; $__currentLoopData = $topSuppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ts): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="sup-rank">
                            <span class="sup-rank-no <?php echo e($loop->iteration === 1 ? 'gold' : ($loop->iteration === 2 ? 'silver' : ($loop->iteration === 3 ? 'bronze' : ''))); ?>"><?php echo e($loop->iteration); ?></span>
                            <div class="sup-rank-info"><div class="sup-rank-name"><?php echo e($ts->Supplier); ?></div><div class="sup-rank-meta"><?php echo e($ts->po_count); ?> PO(s)</div></div>
                            <div class="sup-rank-val"><?php echo e(number_format($ts->total_amount, 0, '.', ',')); ?></div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><div class="dash-empty">No supplier data</div><?php endif; ?>
                    </div>
                </div></div>

                <div class="dash-section"><div class="dash-card">
                    <div class="dash-card-header"><div class="dash-card-title"><i class="fa-solid fa-bolt"></i> Quick Actions</div></div>
                    <div style="padding:.75rem;display:flex;flex-direction:column;gap:.5rem;">
                        <a href="/scan" class="qa-link" style="border-color:#bbf7d0;background:#f0fdf4;">
                            <i class="fa-solid fa-qrcode" style="color:#166534;font-size:.8rem;"></i>
                            <span class="qa-link-label" style="color:#166534;">Scan Confirm SJ</span>
                            <?php if($pipeline->sj_submitted > 0): ?><span class="qa-link-badge"><?php echo e($pipeline->sj_submitted); ?></span><?php endif; ?>
                        </a>
                        <a href="/Buying/PurchaseOrder" class="qa-link"><i class="fa-solid fa-plus" style="color:var(--bd-purple);font-size:.8rem;"></i><span class="qa-link-label">New Purchase Order</span></a>
                        <a href="/Buying/PurchaseInvoice" class="qa-link"><i class="fa-solid fa-plus" style="color:#be185d;font-size:.8rem;"></i><span class="qa-link-label">New Invoice</span></a>
                        <a href="/Buying/DeliveryNote" class="qa-link"><i class="fa-solid fa-plus" style="color:var(--bd-green);font-size:.8rem;"></i><span class="qa-link-label">New Delivery Note</span></a>
                    </div>
                </div></div>
            <?php endif; ?>
        </div>
    </div>
</div><?php /**PATH /var/www/lestari_buying/resources/views/layouts/InformasiPurchaseInformation/infopurchase.blade.php ENDPATH**/ ?>