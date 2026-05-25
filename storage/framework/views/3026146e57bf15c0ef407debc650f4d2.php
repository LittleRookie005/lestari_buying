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
    .role-badge {
        font-size: .6rem; font-weight: 700; padding: 2px 8px;
        border-radius: 10px; text-transform: uppercase; letter-spacing: .5px;
    }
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
        box-shadow: var(--bd-shadow);
        position: relative;
    }
    .pipe-stage {
        flex: 1; padding: .875rem .75rem;
        text-align: center; position: relative;
        border-right: 1px solid var(--bd-border);
        cursor: pointer;
        transition: background .2s, transform .1s;
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        min-height: 110px;
    }
    .pipe-stage:last-child { border-right: none; }
    .pipe-stage:hover { background: #faf9ff; }
    .pipe-stage::after {
        content: '';
        position: absolute; right: -10px; top: 50%; transform: translateY(-50%);
        width: 0; height: 0;
        border-top: 14px solid transparent;
        border-bottom: 14px solid transparent;
        border-left: 10px solid var(--bd-border);
        z-index: 2;
    }
    .pipe-stage:last-child::after { display: none; }
    .pipe-stage::before {
        content: '';
        position: absolute; right: -9px; top: 50%; transform: translateY(-50%);
        width: 0; height: 0;
        border-top: 14px solid transparent;
        border-bottom: 14px solid transparent;
        border-left: 10px solid #fff;
        z-index: 3;
    }
    .pipe-stage:last-child::before { display: none; }
    .pipe-stage:hover::before { border-left-color: #faf9ff; }

    .pipe-icon {
        width: 36px; height: 36px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px; margin-bottom: 6px;
        transition: transform .2s;
    }
    .pipe-stage:hover .pipe-icon { transform: scale(1.1); }
    .pipe-num { font-size: 1.25rem; font-weight: 800; color: var(--bd-text); line-height: 1; }
    .pipe-label { font-size: .65rem; font-weight: 700; color: var(--bd-muted); text-transform: uppercase; letter-spacing: .4px; margin-top: 3px; }
    .pipe-label-cn { font-size: .55rem; color: #c8c8c8; }
    .pipe-sub {
        display: flex; gap: 6px; justify-content: center; margin-top: 5px;
        flex-wrap: wrap;
    }
    .pipe-badge {
        font-size: .58rem; font-weight: 600; padding: 1px 6px;
        border-radius: 10px; white-space: nowrap;
    }

    /* Stage colors */
    .stage-offer .pipe-icon  { background: #fef3c7; color: #92400e; }
    .stage-rfq .pipe-icon    { background: #dbeafe; color: #1e40af; }
    .stage-quo .pipe-icon    { background: #e0e7ff; color: #3730a3; }
    .stage-po .pipe-icon     { background: var(--bd-purple-l); color: var(--bd-purple); }
    .stage-inv .pipe-icon    { background: #fce7f3; color: #be185d; }
    .stage-sj .pipe-icon     { background: #d1fae5; color: #065f46; }

    /* ── Stat Cards ── */
    .stat-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: .875rem; margin-bottom: 1.25rem; }
    .stat-card {
        background: #fff; border: 1px solid var(--bd-border);
        border-radius: var(--bd-radius); padding: 1rem 1.125rem;
        box-shadow: var(--bd-shadow);
        display: flex; align-items: flex-start; gap: .875rem;
        transition: transform .15s, box-shadow .15s;
    }
    .stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,.08); }
    .stat-icon {
        width: 44px; height: 44px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px; flex-shrink: 0;
    }
    .stat-info { flex: 1; }
    .stat-label { font-size: .67rem; font-weight: 600; color: var(--bd-muted); text-transform: uppercase; letter-spacing: .3px; }
    .stat-label-cn { font-size: .58rem; color: #ccc; margin-left: 4px; }
    .stat-val { font-size: 1.35rem; font-weight: 800; color: var(--bd-text); line-height: 1.2; margin-top: 2px; }
    .stat-val small { font-size: .7rem; font-weight: 600; color: var(--bd-muted); }

    /* ── Tables ── */
    .dash-section { margin-bottom: 1.25rem; }
    .dash-card {
        background: #fff; border: 1px solid var(--bd-border);
        border-radius: var(--bd-radius); overflow: hidden;
        box-shadow: var(--bd-shadow);
    }
    .dash-card-header {
        padding: .625rem 1rem;
        background: linear-gradient(135deg, #f8f7fa, #f0eef9);
        border-bottom: 1px solid var(--bd-border);
        display: flex; align-items: center; justify-content: space-between;
    }
    .dash-card-title {
        font-size: .78rem; font-weight: 700; color: var(--bd-text);
        display: flex; align-items: center; gap: .5rem;
    }
    .dash-card-title i { color: var(--bd-purple); }
    .dash-card-title .cn { font-size: .62rem; font-weight: 400; color: var(--bd-muted); margin-left: 4px; }

    .dtbl { width: 100%; border-collapse: collapse; font-size: .8rem; }
    .dtbl thead th {
        padding: .45rem .75rem; font-size: .64rem; font-weight: 700;
        color: var(--bd-muted); text-transform: uppercase; letter-spacing: .4px;
        border-bottom: 1px solid var(--bd-border); white-space: nowrap;
    }
    .dtbl tbody tr { border-bottom: 1px solid #f3f3f3; transition: background .1s; }
    .dtbl tbody tr:last-child { border-bottom: none; }
    .dtbl tbody tr:hover { background: #faf9ff; }
    .dtbl tbody td { padding: .5rem .75rem; vertical-align: middle; }
    .dtbl .td-r { text-align: right; }
    .dtbl .td-c { text-align: center; }

    .code-chip {
        font-family: 'Courier New', monospace; font-size: .72rem; font-weight: 700;
        background: #dbeafe; color: #1e40af; padding: 2px 8px; border-radius: 4px;
    }
    .code-chip-green { background: #d1fae5; color: #065f46; }
    .code-chip-purple { background: var(--bd-purple-l); color: var(--bd-purple); }
    .amount-val {
        font-family: 'Courier New', monospace; font-weight: 700;
        color: var(--bd-purple); font-size: .82rem;
    }
    .badge-sm {
        font-size: .62rem; font-weight: 600; padding: 2px 8px;
        border-radius: 12px; white-space: nowrap;
        display: inline-flex; align-items: center; gap: 3px;
    }
    .badge-draft    { background: #fff0e0; color: #854f0b; }
    .badge-sent     { background: #dbeafe; color: #1e40af; }
    .badge-submitted { background: #dbeafe; color: #1e40af; }
    .badge-received { background: #d1fae5; color: #065f46; }
    .badge-approved { background: #d1fae5; color: #065f46; }

    .sup-text { font-weight: 600; color: var(--bd-text); max-width: 160px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .date-text { font-size: .76rem; color: #777; }

    /* ── Top Suppliers ── */
    .sup-rank {
        display: flex; align-items: center; gap: .625rem;
        padding: .5rem .75rem; border-bottom: 1px solid #f3f3f3;
        transition: background .1s;
    }
    .sup-rank:last-child { border-bottom: none; }
    .sup-rank:hover { background: #faf9ff; }
    .sup-rank-no {
        width: 24px; height: 24px; border-radius: 50%;
        background: var(--bd-purple-l); color: var(--bd-purple);
        font-size: .7rem; font-weight: 800;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .sup-rank-no.gold { background: #fef3c7; color: #92400e; }
    .sup-rank-no.silver { background: #e5e7eb; color: #374151; }
    .sup-rank-no.bronze { background: #fed7aa; color: #9a3412; }
    .sup-rank-info { flex: 1; min-width: 0; }
    .sup-rank-name { font-size: .8rem; font-weight: 700; color: var(--bd-text); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .sup-rank-meta { font-size: .68rem; color: var(--bd-muted); }
    .sup-rank-val { font-family: 'Courier New', monospace; font-weight: 700; color: var(--bd-purple); font-size: .82rem; text-align: right; white-space: nowrap; }

    /* ── Grid layouts ── */
    .dash-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: .875rem; }
    .dash-grid-3 { display: grid; grid-template-columns: 2fr 1fr; gap: .875rem; }

    /* ── SJ Confirm Card ── */
    .sj-confirm-card {
        background: linear-gradient(135deg, #eff6ff, #f0fdf4);
        border: 2px solid #60a5fa;
        border-radius: var(--bd-radius);
        overflow: hidden;
        box-shadow: var(--bd-shadow);
        margin-bottom: 1.25rem;
    }
    .sj-confirm-header {
        padding: .75rem 1rem;
        background: linear-gradient(135deg, #1e40af, #166534);
        display: flex; align-items: center; justify-content: space-between;
    }
    .sj-confirm-header-title {
        font-size: .82rem; font-weight: 700; color: #fff;
        display: flex; align-items: center; gap: .5rem;
    }
    .sj-confirm-header-title .cn { font-size: .62rem; font-weight: 400; color: #d1fae5; margin-left: 4px; }
    .sj-confirm-count {
        background: #fbbf24; color: #78350f;
        font-size: .7rem; font-weight: 800;
        padding: 2px 10px; border-radius: 12px;
    }
    .sj-confirm-body { padding: 0; }
    .sj-confirm-item {
        display: flex; align-items: center; gap: .75rem;
        padding: .625rem 1rem;
        border-bottom: 1px solid #e0f2fe;
        transition: background .15s;
    }
    .sj-confirm-item:last-child { border-bottom: none; }
    .sj-confirm-item:hover { background: rgba(255,255,255,.6); }
    .sj-confirm-info { flex: 1; min-width: 0; }
    .sj-confirm-code { font-family: 'Courier New', monospace; font-size: .75rem; font-weight: 700; color: #065f46; }
    .sj-confirm-meta { font-size: .68rem; color: #6b7280; margin-top: 2px; }
    .sj-confirm-meta span { margin-right: .75rem; }
    .btn-confirm-sj {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 5px 14px; border-radius: 8px;
        font-size: .7rem; font-weight: 700;
        background: #166534; color: #fff;
        border: none; cursor: pointer;
        transition: background .2s, transform .1s;
        text-decoration: none;
        white-space: nowrap;
    }
    .btn-confirm-sj:hover { background: #14532d; transform: scale(1.03); }
    .btn-confirm-sj i { font-size: .65rem; }
    .sj-confirm-footer {
        padding: .5rem 1rem;
        background: rgba(255,255,255,.5);
        border-top: 1px solid #e0f2fe;
        text-align: center;
    }
    .btn-confirm-all {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 8px 24px; border-radius: 8px;
        font-size: .78rem; font-weight: 700;
        background: linear-gradient(135deg, #1e40af, #166534);
        color: #fff; border: none; cursor: pointer;
        transition: opacity .2s, transform .1s;
        text-decoration: none;
    }
    .btn-confirm-all:hover { opacity: .9; transform: scale(1.02); }

    .view-all-link {
        font-size: .72rem; font-weight: 600; color: var(--bd-purple);
        text-decoration: none; display: inline-flex; align-items: center; gap: 4px;
    }
    .view-all-link:hover { color: #5e50ee; }

    /* ── Empty ── */
    .dash-empty { text-align: center; padding: 1.5rem; color: var(--bd-muted); font-size: .8rem; }

    /* ── Responsive ── */
    @media (max-width: 1024px) {
        .stat-row { grid-template-columns: repeat(2, 1fr); }
        .dash-grid-2, .dash-grid-3 { grid-template-columns: 1fr; }
        .pipeline-track { flex-wrap: wrap; }
        .pipe-stage { flex: 1 1 calc(33.33% - 1px); min-width: 100px; border-bottom: 1px solid var(--bd-border); }
        .pipe-stage::after, .pipe-stage::before { display: none; }
    }
    @media (max-width: 640px) {
        .bd-wrap { padding: .75rem; }
        .stat-row { grid-template-columns: 1fr; }
        .pipe-stage { flex: 1 1 50%; }
    }
</style>

<div class="bd-wrap">

    
    <?php if($level === 'buyer'): ?>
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
    <?php elseif($level === 'superuser'): ?>
    <div class="role-banner role-banner-superuser">
        <i class="fa-solid fa-shield-halved"></i>
        <span>Full Overview Dashboard</span>
        <span class="role-badge role-badge-superuser">Superuser</span>
    </div>
    <?php endif; ?>

    
    <?php if(in_array($level, ['buyer', 'superuser']) && $pendingConfirmSJ->count() > 0): ?>
    <div class="sj-confirm-card">
        <div class="sj-confirm-header">
            <div class="sj-confirm-header-title">
                <i class="fa-solid fa-clipboard-check"></i>
                Delivery Note — Waiting Confirmation
                <span class="cn">待确认送货单</span>
            </div>
            <span class="sj-confirm-count"><?php echo e($pendingConfirmSJ->count()); ?> pending</span>
        </div>
        <div class="sj-confirm-body">
            <?php $__currentLoopData = $pendingConfirmSJ; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $csj): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="sj-confirm-item">
                <div class="sj-confirm-info">
                    <div class="sj-confirm-code"><?php echo e($csj->SW ?? '-'); ?></div>
                    <div class="sj-confirm-meta">
                        <span><i class="fa-regular fa-calendar fa-xs"></i> <?php echo e($csj->TransDate ? \Carbon\Carbon::parse($csj->TransDate)->format('d M Y') : '-'); ?></span>
                        <span><i class="fa-regular fa-building fa-xs"></i> <?php echo e($csj->Supplier ?? '-'); ?></span>
                        <span><i class="fa-solid fa-boxes-stacked fa-xs"></i> <?php echo e($csj->TotalItem ?? 0); ?> items</span>
                    </div>
                </div>
                <button type="button" class="btn-confirm-sj" onclick="klikKonfirmasiSJ(<?php echo e($csj->ID); ?>)">
                    <i class="fa-solid fa-circle-check"></i> Confirm
                </button>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="sj-confirm-footer">
            <a href="/Buying/DeliveryNote/Confirmation" class="btn-confirm-all">
                <i class="fa-solid fa-list-check"></i>
                Open Confirmation Page
                <i class="fa-solid fa-arrow-right fa-xs"></i>
            </a>
        </div>
    </div>
    <?php endif; ?>

    
    <div class="pipeline-section">
        <div class="pipeline-section-title">
            <i class="fa-solid fa-diagram-project"></i>
            <?php if($level === 'supplier'): ?>
                My Supply Pipeline
            <?php else: ?>
                Buying Pipeline Tracker
            <?php endif; ?>
            <span style="font-size:.6rem;color:var(--bd-muted);font-weight:400;text-transform:none;letter-spacing:0;">采购流程追踪</span>
        </div>

        <div class="pipeline-track">
            
            <div class="pipe-stage stage-offer" onclick="window.location='/Buying/SupplierOffer'">
                <div class="pipe-icon"><i class="fa-solid fa-handshake"></i></div>
                <div class="pipe-num"><?php echo e($pipeline->offer_total); ?></div>
                <div class="pipe-label">Supplier Offer</div>
                <div class="pipe-label-cn">供应商报价</div>
                <div class="pipe-sub">
                    <span class="pipe-badge" style="background:#fef3c7;color:#92400e;"><?php echo e($pipeline->offer_active); ?> active</span>
                </div>
            </div>

            
            <div class="pipe-stage stage-rfq" onclick="window.location='/Buying/RequestQuotation'">
                <div class="pipe-icon"><i class="fa-solid fa-paper-plane"></i></div>
                <div class="pipe-num"><?php echo e($pipeline->rfq_total); ?></div>
                <div class="pipe-label">RFQ</div>
                <div class="pipe-label-cn">询价单</div>
                <div class="pipe-sub">
                    <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;"><?php echo e($pipeline->rfq_pending); ?> pending</span>
                    <span class="pipe-badge" style="background:#d1fae5;color:#065f46;"><?php echo e($pipeline->rfq_replied); ?> replied</span>
                </div>
            </div>

            
            <div class="pipe-stage stage-quo" onclick="window.location='/Buying/Quotation'">
                <div class="pipe-icon"><i class="fa-solid fa-file-lines"></i></div>
                <div class="pipe-num"><?php echo e($pipeline->quo_total); ?></div>
                <div class="pipe-label">Quotation</div>
                <div class="pipe-label-cn">报价单</div>
                <div class="pipe-sub">
                    <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;"><?php echo e($pipeline->quo_draft); ?> draft</span>
                    <span class="pipe-badge" style="background:#d1fae5;color:#065f46;"><?php echo e($pipeline->quo_approved); ?> approved</span>
                </div>
            </div>

            
            <div class="pipe-stage stage-po" onclick="window.location='/Buying/PurchaseOrder'">
                <div class="pipe-icon"><i class="fa-solid fa-cart-shopping"></i></div>
                <div class="pipe-num"><?php echo e($pipeline->po_total); ?></div>
                <div class="pipe-label">Purchase Order</div>
                <div class="pipe-label-cn">采购订单</div>
                <div class="pipe-sub">
                    <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;"><?php echo e($pipeline->po_draft); ?> draft</span>
                    <span class="pipe-badge" style="background:#dbeafe;color:#1e40af;"><?php echo e($pipeline->po_sent); ?> sent</span>
                </div>
            </div>

            
            <div class="pipe-stage stage-inv" onclick="window.location='/Buying/PurchaseInvoice'">
                <div class="pipe-icon"><i class="fa-solid fa-file-invoice-dollar"></i></div>
                <div class="pipe-num"><?php echo e($pipeline->inv_total); ?></div>
                <div class="pipe-label">Invoice</div>
                <div class="pipe-label-cn">采购发票</div>
                <div class="pipe-sub">
                    <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;"><?php echo e($pipeline->inv_draft); ?> draft</span>
                    <span class="pipe-badge" style="background:#dbeafe;color:#1e40af;"><?php echo e($pipeline->inv_sent); ?> sent</span>
                </div>
            </div>

            
            <div class="pipe-stage stage-sj" onclick="window.location='/Buying/DeliveryNote'">
                <div class="pipe-icon"><i class="fa-solid fa-truck-ramp-box"></i></div>
                <div class="pipe-num"><?php echo e($pipeline->sj_total); ?></div>
                <div class="pipe-label">Delivery Note</div>
                <div class="pipe-label-cn">送货单</div>
                <div class="pipe-sub">
                    <span class="pipe-badge" style="background:#fff0e0;color:#854f0b;"><?php echo e($pipeline->sj_draft); ?> draft</span>
                    <span class="pipe-badge" style="background:#dbeafe;color:#1e40af;"><?php echo e($pipeline->sj_submitted); ?> transit</span>
                    <span class="pipe-badge" style="background:#d1fae5;color:#065f46;"><?php echo e($pipeline->sj_received); ?> done</span>
                </div>
            </div>
        </div>
    </div>

    
    <?php if($level === 'buyer' || $level === 'superuser'): ?>
    
    <div class="stat-row">
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--bd-purple-l);color:var(--bd-purple);">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">PO Sent Value <span class="stat-label-cn">已发PO金额</span></div>
                <div class="stat-val"><?php echo e(number_format($finance->po_sent_total ?? 0, 0, '.', ',')); ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fce7f3;color:#be185d;">
                <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Invoice Sent <span class="stat-label-cn">已发发票</span></div>
                <div class="stat-val"><?php echo e(number_format($invoiceFinance->inv_sent_total ?? 0, 0, '.', ',')); ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#d1fae5;color:#065f46;">
                <i class="fa-solid fa-truck-ramp-box"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">SJ Received <span class="stat-label-cn">已收货</span></div>
                <div class="stat-val"><?php echo e($pipeline->sj_received); ?> <small>/ <?php echo e($pipeline->sj_total); ?></small></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fef3c7;color:#92400e;">
                <i class="fa-solid fa-clipboard-check"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">Awaiting Confirm <span class="stat-label-cn">待确认</span></div>
                <div class="stat-val"><?php echo e($pipeline->sj_submitted); ?></div>
            </div>
        </div>
    </div>
    <?php else: ?>
    
    <div class="stat-row">
        <div class="stat-card">
            <div class="stat-icon" style="background:var(--bd-purple-l);color:var(--bd-purple);">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">PO Received <span class="stat-label-cn">已收PO</span></div>
                <div class="stat-val"><?php echo e($pipeline->po_sent); ?> <small>/ <?php echo e($pipeline->po_total); ?></small></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#fce7f3;color:#be185d;">
                <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">My Invoices <span class="stat-label-cn">我的发票</span></div>
                <div class="stat-val"><?php echo e(number_format($invoiceFinance->inv_sent_total ?? 0, 0, '.', ',')); ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background:#d1fae5;color:#065f46;">
                <i class="fa-solid fa-truck-ramp-box"></i>
            </div>
            <div class="stat-info">
                <div class="stat-label">SJ Delivered <span class="stat-label-cn">已送货</span></div>
                <div class="stat-val"><?php echo e($pipeline->sj_received); ?> <small>/ <?php echo e($pipeline->sj_total); ?></small></div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    
    <div class="dash-grid-3">
        <div>
            
            <div class="dash-section">
                <div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title">
                            <i class="fa-solid fa-cart-shopping"></i>
                            Recent Purchase Orders <span class="cn">最近采购订单</span>
                        </div>
                        <a href="/Buying/PurchaseOrder" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                    </div>
                    <div style="overflow-x:auto;">
                        <table class="dtbl">
                            <thead>
                                <tr>
                                    <th>PO Code</th>
                                    <th>Date</th>
                                    <th>Supplier</th>
                                    <th class="td-r">Amount</th>
                                    <th class="td-c">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $recentPO; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $po): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><span class="code-chip-purple"><?php echo e($po->SW ?? '-'); ?></span></td>
                                    <td><span class="date-text"><?php echo e($po->TransDate ? \Carbon\Carbon::parse($po->TransDate)->format('d M Y') : '-'); ?></span></td>
                                    <td><span class="sup-text"><?php echo e($po->Supplier ?? '-'); ?></span></td>
                                    <td class="td-r"><span class="amount-val"><?php echo e(number_format($po->GrandTotal ?? 0, 2)); ?></span></td>
                                    <td class="td-c">
                                        <?php if(strtolower($po->Status ?? '') === 'sent'): ?>
                                            <span class="badge-sm badge-sent"><i class="fa-solid fa-paper-plane fa-2xs"></i> Sent</span>
                                        <?php else: ?>
                                            <span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="5" class="dash-empty">No data</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            
            <div class="dash-section">
                <div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                            Recent Invoices <span class="cn">最近发票</span>
                        </div>
                        <a href="/Buying/PurchaseInvoice" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                    </div>
                    <div style="overflow-x:auto;">
                        <table class="dtbl">
                            <thead>
                                <tr>
                                    <th>Invoice</th>
                                    <th>Date</th>
                                    <th>Supplier</th>
                                    <th class="td-r">Amount</th>
                                    <th class="td-c">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $recentInv; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><span class="code-chip"><?php echo e($inv->SW ?? '-'); ?></span></td>
                                    <td><span class="date-text"><?php echo e($inv->TransDate ? \Carbon\Carbon::parse($inv->TransDate)->format('d M Y') : '-'); ?></span></td>
                                    <td><span class="sup-text"><?php echo e($inv->Supplier ?? '-'); ?></span></td>
                                    <td class="td-r"><span class="amount-val"><?php echo e(number_format($inv->GrandTotal ?? 0, 2)); ?></span></td>
                                    <td class="td-c">
                                        <?php if(strtolower($inv->Status ?? '') === 'sent'): ?>
                                            <span class="badge-sm badge-sent"><i class="fa-solid fa-paper-plane fa-2xs"></i> Sent</span>
                                        <?php else: ?>
                                            <span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="5" class="dash-empty">No data</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            
            <div class="dash-section">
                <div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title">
                            <i class="fa-solid fa-truck-ramp-box"></i>
                            Recent Delivery Notes <span class="cn">最近送货单</span>
                        </div>
                        <a href="/Buying/DeliveryNote" class="view-all-link">View All <i class="fa-solid fa-arrow-right fa-xs"></i></a>
                    </div>
                    <div style="overflow-x:auto;">
                        <table class="dtbl">
                            <thead>
                                <tr>
                                    <th>SJ Code</th>
                                    <th>Date</th>
                                    <th>Supplier</th>
                                    <th class="td-c">Items</th>
                                    <th class="td-c">Status</th>
                                    <?php if(in_array($level, ['buyer', 'superuser'])): ?>
                                    <th class="td-c">Action</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $recentSJ; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sj): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><span class="code-chip-green"><?php echo e($sj->SW ?? '-'); ?></span></td>
                                    <td><span class="date-text"><?php echo e($sj->TransDate ? \Carbon\Carbon::parse($sj->TransDate)->format('d M Y') : '-'); ?></span></td>
                                    <td><span class="sup-text"><?php echo e($sj->Supplier ?? '-'); ?></span></td>
                                    <td class="td-c"><?php echo e($sj->TotalItem ?? 0); ?></td>
                                    <td class="td-c">
                                        <?php $sjSts = strtolower($sj->Status ?? 'draft'); ?>
                                        <?php if($sjSts === 'received'): ?>
                                            <span class="badge-sm badge-received"><i class="fa-solid fa-circle-check fa-2xs"></i> Received</span>
                                        <?php elseif($sjSts === 'submitted'): ?>
                                            <span class="badge-sm badge-submitted"><i class="fa-solid fa-truck fa-2xs"></i> Transit</span>
                                        <?php else: ?>
                                            <span class="badge-sm badge-draft"><i class="fa-regular fa-file fa-2xs"></i> Draft</span>
                                        <?php endif; ?>
                                    </td>
                                    <?php if(in_array($level, ['buyer', 'superuser'])): ?>
                                    <td class="td-c">
                                        <?php if($sjSts === 'submitted'): ?>
                                        <button type="button" class="btn-confirm-sj" onclick="klikKonfirmasiSJ(<?php echo e($sj->ID); ?>)" style="font-size:.62rem;padding:3px 10px;">
                                            <i class="fa-solid fa-circle-check"></i> Confirm
                                        </button>
                                        <?php else: ?>
                                        <span style="color:#ccc;font-size:.7rem;">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="<?php echo e(in_array($level, ['buyer', 'superuser']) ? 6 : 5); ?>" class="dash-empty">No data</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        
        <div>
            
            <?php if($level === 'buyer' || $level === 'superuser'): ?>
            <div class="dash-section">
                <div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title">
                            <i class="fa-solid fa-ranking-star"></i>
                            Top Suppliers <span class="cn">主要供应商</span>
                        </div>
                    </div>
                    <div>
                        <?php $__empty_1 = true; $__currentLoopData = $topSuppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ts): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="sup-rank">
                            <span class="sup-rank-no <?php echo e($loop->iteration === 1 ? 'gold' : ($loop->iteration === 2 ? 'silver' : ($loop->iteration === 3 ? 'bronze' : ''))); ?>">
                                <?php echo e($loop->iteration); ?>

                            </span>
                            <div class="sup-rank-info">
                                <div class="sup-rank-name"><?php echo e($ts->Supplier); ?></div>
                                <div class="sup-rank-meta"><?php echo e($ts->po_count); ?> PO(s)</div>
                            </div>
                            <div class="sup-rank-val"><?php echo e(number_format($ts->total_amount, 0, '.', ',')); ?></div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="dash-empty">No supplier data</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            
            <?php if($level === 'supplier'): ?>
            <div class="dash-section">
                <div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title">
                            <i class="fa-solid fa-chart-pie"></i>
                            My Summary <span class="cn">我的摘要</span>
                        </div>
                    </div>
                    <div style="padding: .75rem;">
                        <div style="display:flex;flex-direction:column;gap:.625rem;">
                            <div style="display:flex;justify-content:space-between;align-items:center;padding:.5rem .625rem;background:#f8f7fa;border-radius:8px;">
                                <span style="font-size:.75rem;color:#6b7280;font-weight:600;">
                                    <i class="fa-solid fa-paper-plane fa-xs" style="color:#1e40af;margin-right:4px;"></i> RFQ Pending
                                </span>
                                <span style="font-size:.9rem;font-weight:800;color:var(--bd-text);"><?php echo e($pipeline->rfq_pending); ?></span>
                            </div>
                            <div style="display:flex;justify-content:space-between;align-items:center;padding:.5rem .625rem;background:#f8f7fa;border-radius:8px;">
                                <span style="font-size:.75rem;color:#6b7280;font-weight:600;">
                                    <i class="fa-solid fa-file-lines fa-xs" style="color:#3730a3;margin-right:4px;"></i> Quotation Draft
                                </span>
                                <span style="font-size:.9rem;font-weight:800;color:var(--bd-text);"><?php echo e($pipeline->quo_draft); ?></span>
                            </div>
                            <div style="display:flex;justify-content:space-between;align-items:center;padding:.5rem .625rem;background:#f8f7fa;border-radius:8px;">
                                <span style="font-size:.75rem;color:#6b7280;font-weight:600;">
                                    <i class="fa-solid fa-cart-shopping fa-xs" style="color:var(--bd-purple);margin-right:4px;"></i> PO Sent to Me
                                </span>
                                <span style="font-size:.9rem;font-weight:800;color:var(--bd-text);"><?php echo e($pipeline->po_sent); ?></span>
                            </div>
                            <div style="display:flex;justify-content:space-between;align-items:center;padding:.5rem .625rem;background:#f8f7fa;border-radius:8px;">
                                <span style="font-size:.75rem;color:#6b7280;font-weight:600;">
                                    <i class="fa-solid fa-truck fa-xs" style="color:#065f46;margin-right:4px;"></i> SJ In Transit
                                </span>
                                <span style="font-size:.9rem;font-weight:800;color:var(--bd-text);"><?php echo e($pipeline->sj_submitted); ?></span>
                            </div>
                            <div style="display:flex;justify-content:space-between;align-items:center;padding:.5rem .625rem;background:#f0fdf4;border-radius:8px;border:1px solid #bbf7d0;">
                                <span style="font-size:.75rem;color:#065f46;font-weight:600;">
                                    <i class="fa-solid fa-circle-check fa-xs" style="margin-right:4px;"></i> SJ Confirmed
                                </span>
                                <span style="font-size:.9rem;font-weight:800;color:#065f46;"><?php echo e($pipeline->sj_received); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            
            <?php if($level === 'superuser'): ?>
            <div class="dash-section">
                <div class="dash-card">
                    <div class="dash-card-header">
                        <div class="dash-card-title">
                            <i class="fa-solid fa-bolt"></i>
                            Quick Actions <span class="cn">快捷操作</span>
                        </div>
                    </div>
                    <div style="padding:.75rem;display:flex;flex-direction:column;gap:.5rem;">
                        <a href="/Buying/DeliveryNote/Confirmation" style="text-decoration:none;display:flex;align-items:center;gap:.625rem;padding:.5rem .75rem;border:2px solid #bbf7d0;border-radius:8px;transition:all .15s;color:var(--bd-text);background:#f0fdf4;"
                           onmouseover="this.style.borderColor='#166534';this.style.background='#dcfce7';"
                           onmouseout="this.style.borderColor='#bbf7d0';this.style.background='#f0fdf4';">
                            <i class="fa-solid fa-clipboard-check" style="color:#166534;font-size:.8rem;"></i>
                            <span style="font-size:.78rem;font-weight:700;color:#166534;">Confirm Delivery Notes</span>
                            <?php if($pipeline->sj_submitted > 0): ?>
                            <span style="margin-left:auto;background:#166534;color:#fff;font-size:.6rem;font-weight:700;padding:2px 8px;border-radius:10px;"><?php echo e($pipeline->sj_submitted); ?></span>
                            <?php endif; ?>
                        </a>
                        <a href="/Buying/PurchaseOrder" style="text-decoration:none;display:flex;align-items:center;gap:.625rem;padding:.5rem .75rem;border:1px solid var(--bd-border);border-radius:8px;transition:all .15s;color:var(--bd-text);"
                           onmouseover="this.style.borderColor='var(--bd-purple)';this.style.background='#faf9ff';"
                           onmouseout="this.style.borderColor='var(--bd-border)';this.style.background='#fff';">
                            <i class="fa-solid fa-plus" style="color:var(--bd-purple);font-size:.8rem;"></i>
                            <span style="font-size:.78rem;font-weight:600;">New Purchase Order</span>
                        </a>
                        <a href="/Buying/PurchaseInvoice" style="text-decoration:none;display:flex;align-items:center;gap:.625rem;padding:.5rem .75rem;border:1px solid var(--bd-border);border-radius:8px;transition:all .15s;color:var(--bd-text);"
                           onmouseover="this.style.borderColor='#be185d';this.style.background='#fdf2f8';"
                           onmouseout="this.style.borderColor='var(--bd-border)';this.style.background='#fff';">
                            <i class="fa-solid fa-plus" style="color:#be185d;font-size:.8rem;"></i>
                            <span style="font-size:.78rem;font-weight:600;">New Invoice</span>
                        </a>
                        <a href="/Buying/DeliveryNote" style="text-decoration:none;display:flex;align-items:center;gap:.625rem;padding:.5rem .75rem;border:1px solid var(--bd-border);border-radius:8px;transition:all .15s;color:var(--bd-text);"
                           onmouseover="this.style.borderColor='var(--bd-green)';this.style.background='#f5fdf8';"
                           onmouseout="this.style.borderColor='var(--bd-border)';this.style.background='#fff';">
                            <i class="fa-solid fa-plus" style="color:var(--bd-green);font-size:.8rem;"></i>
                            <span style="font-size:.78rem;font-weight:600;">New Delivery Note</span>
                        </a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div><?php /**PATH /var/www/lestari_buying/resources/views/layouts/InformasiPurchaseInformation/infopurchase.blade.php ENDPATH**/ ?>