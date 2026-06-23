
<?php 
    $title =  __('labels.purchase_invoice');
?>
<?php $__env->startSection('title', $title); ?>

<?php $__env->startSection('Dashboard'); ?>
    <h2 class="m-0"><?php echo e(__('labels.purchase_invoice')); ?></h2>
    <ol class="breadcrumb sm-2">
        <li class="breadcrumb-item"><a href="/"><?php echo e(__('labels.home')); ?></a></li>
        <li class="breadcrumb-item"><?php echo e(__('labels.buying')); ?></li>
        <li class="breadcrumb-item active"><?php echo e(__('labels.purchase_invoice')); ?></li>
    </ol>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
<style>
    /* ── Variables ── */
    :root {
        --pi-purple: #7367f0; --pi-purple-l: #ebe9fd; --pi-purple-d: #5e50ee;
        --pi-success: #28c76f; --pi-warning: #ff9f43;
        --pi-danger: #ea5455; --pi-info: #00cfe8;
        --pi-border: #e4e6ea; --pi-text: #2c2738; --pi-muted: #a8aaae;
        --pi-bg: #f8f7fa; --pi-radius: 10px;
        --pi-shadow: 0 2px 12px rgba(115,103,240,.08);
    }

    /* ── Page ── */
    .pi-index-wrap { padding: 1.25rem; }

    /* ── Toolbar ── */
    .pi-toolbar {
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: .75rem; margin-bottom: 1.125rem;
    }
    .pi-toolbar-left  { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }
    .pi-toolbar-right { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }

    /* ── Search box with icon ── */
    .pi-search-box {
        position: relative; display: inline-flex; align-items: center;
    }
    .pi-search-icon {
        position: absolute; left: 10px; font-size: .75rem; color: var(--pi-muted);
        pointer-events: none;
    }
    .pi-search {
        padding: .45rem .75rem .45rem 2rem;
        border: 1px solid var(--pi-border); border-radius: var(--pi-radius);
        font-size: .8rem; color: var(--pi-text); width: 260px;
        background: #fff; transition: border-color .2s, box-shadow .2s;
    }
    .pi-search:focus {
        outline: none; border-color: var(--pi-purple);
        box-shadow: 0 0 0 3px rgba(115,103,240,.12);
    }

    /* ── Filter tabs (bilingual stacked) ── */
    .filter-tabs {
        display: flex; gap: 6px; margin-bottom: 1.125rem; flex-wrap: wrap;
    }
    .filter-tab {
        display: flex; flex-direction: column; align-items: center;
        padding: .35rem 1rem; border-radius: 20px; cursor: pointer;
        border: 1px solid var(--pi-border); background: #fff;
        transition: all .2s; user-select: none; line-height: 1.2;
    }
    .filter-tab .ft-en {
        font-size: .78rem; font-weight: 600; color: var(--pi-text);
    }
    .filter-tab .ft-cn {
        font-size: .6rem; color: var(--pi-muted); font-weight: 400;
        margin-top: 1px;
    }
    .filter-tab.active {
        background: var(--pi-purple); border-color: var(--pi-purple);
        box-shadow: 0 2px 8px rgba(115,103,240,.3);
    }
    .filter-tab.active .ft-en,
    .filter-tab.active .ft-cn { color: #fff; }
    .filter-tab:hover:not(.active) {
        border-color: var(--pi-purple); transform: translateY(-1px);
    }
    .filter-tab:hover:not(.active) .ft-en { color: var(--pi-purple); }

    /* ── Table card ── */
    .pi-table-card {
        background: #fff; border: 1px solid var(--pi-border);
        border-radius: var(--pi-radius); overflow: hidden;
        box-shadow: var(--pi-shadow);
    }
    .pi-table-card table { width: 100%; border-collapse: collapse; font-size: .8125rem; }
    .pi-table-card thead tr {
        background: linear-gradient(135deg, #f8f7fa 0%, #f0eef9 100%);
        border-bottom: 2px solid var(--pi-border);
    }
    .pi-table-card thead th {
        padding: .625rem .875rem; white-space: nowrap;
    }
    /* ── Bilingual header: EN primary, CN subtitle ── */
    .pi-table-card thead th .th-en {
        display: block; font-size: .7rem; font-weight: 700;
        color: var(--pi-text); text-transform: uppercase; letter-spacing: .5px;
    }
    .pi-table-card thead th .th-cn {
        display: block; font-size: .58rem; font-weight: 400;
        color: var(--pi-muted); margin-top: 1px;
    }

    .pi-table-card tbody tr {
        border-bottom: 1px solid var(--pi-border);
        transition: background .15s, transform .1s;
    }
    .pi-table-card tbody tr:last-child { border-bottom: none; }
    .pi-table-card tbody tr:hover { background: #f5f3ff; }
    .pi-table-card tbody td {
        padding: .625rem .875rem; vertical-align: middle; color: var(--pi-text);
    }
    .td-num { color: var(--pi-muted); font-size: .75rem; font-weight: 500; }
    .td-date { font-size: .78rem; color: #555; }
    .td-currency { font-size: .78rem; font-weight: 600; color: var(--pi-muted); }

    /* ── Badges (icon + EN only, CN as tooltip) ── */
    .badge-pi {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 3px 10px; border-radius: 20px;
        font-size: .7rem; font-weight: 600; white-space: nowrap;
        letter-spacing: .2px;
    }
    .badge-pi-draft   { background: #fff0e0; color: #854f0b; }
    .badge-pi-sent    { background: #dbeafe; color: #1e40af; }
    .badge-pi-paid    { background: #d1fae5; color: #065f46; }
    .badge-pi-partial { background: #fef3c7; color: #92400e; }
    .badge-pi-unpaid  { background: #fee2e2; color: #991b1b; }

    /* ── Pills & Chips ── */
    .sup-pill {
        font-size: .8rem; font-weight: 600; color: var(--pi-text);
        max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    }
    .item-count {
        background: var(--pi-purple-l); color: var(--pi-purple-d);
        padding: 2px 10px; border-radius: 20px; font-size: .72rem;
        font-weight: 700; min-width: 28px; display: inline-block; text-align: center;
    }
    .pi-chip {
        font-size: .72rem; color: #1e40af; background: #dbeafe;
        padding: 3px 10px; border-radius: 6px; font-weight: 700;
        font-family: 'Courier New', Courier, monospace; letter-spacing: .3px;
    }
    .total-val {
        font-weight: 700; color: var(--pi-purple-d); font-size: .82rem;
        font-family: 'Courier New', Courier, monospace;
    }

    /* ── Buttons ── */
    .btn-pi {
        display: inline-flex; align-items: center; gap: .375rem;
        padding: .45rem 1rem; border-radius: 8px; font-size: .8125rem;
        font-weight: 600; cursor: pointer; border: none; white-space: nowrap;
        transition: all .2s;
    }
    .btn-pi-primary {
        background: linear-gradient(135deg, var(--pi-purple), var(--pi-purple-d));
        color: #fff; box-shadow: 0 2px 8px rgba(115,103,240,.25);
    }
    .btn-pi-primary:hover {
        background: linear-gradient(135deg, var(--pi-purple-d), #4a3de8);
        box-shadow: 0 4px 16px rgba(115,103,240,.4);
        transform: translateY(-1px);
    }

    /* ── Action button (icon-only circle) ── */
    .btn-pi-action {
        width: 32px; height: 32px; border-radius: 50%;
        display: inline-flex; align-items: center; justify-content: center;
        border: 1px solid var(--pi-border); background: var(--pi-purple);
        color: #fff; cursor: pointer;
        transition: all .2s; font-size: .75rem;
    }
    .btn-pi-action:hover {
        background: #fff; color: var(--pi-purple);
        border-color: var(--pi-purple);
        box-shadow: 0 2px 8px rgba(115,103,240,.3);
        transform: scale(1.1);
    }

    /* ── Empty state ── */
    .empty-state {
        text-align: center; padding: 3.5rem 1rem; color: var(--pi-muted);
    }
    .empty-icon {
        width: 64px; height: 64px; border-radius: 50%;
        background: var(--pi-purple-l); color: var(--pi-purple);
        display: inline-flex; align-items: center; justify-content: center;
        margin-bottom: 1rem;
    }
    .empty-icon i { font-size: 1.5rem; }
    .empty-title {
        font-size: 1rem; font-weight: 700; color: var(--pi-text);
        margin-bottom: .25rem;
    }
    .empty-sub { font-size: .8rem; color: var(--pi-muted); }

    /* ── Responsive: Tablet (≤1024px) ── */
    @media (max-width: 1024px) {
        .pi-table-card thead th .th-cn { display: none; }
        .filter-tab .ft-cn { display: none; }
    }

    /* ── Responsive: Mobile (≤768px) ── */
    @media (max-width: 768px) {
        .pi-index-wrap { padding: .75rem; }

        /* Toolbar stacks vertically, search full width */
        .pi-toolbar { flex-direction: column; align-items: stretch; gap: .5rem; }
        .pi-toolbar-left, .pi-toolbar-right { width: 100%; }
        .pi-search-box { width: 100%; }
        .pi-search { width: 100%; }
        .btn-pi-primary { width: 100%; justify-content: center; }

        /* Filter tabs: horizontal scroll */
        .filter-tabs {
            flex-wrap: nowrap; overflow-x: auto; -webkit-overflow-scrolling: touch;
            padding-bottom: 4px; gap: 6px; scrollbar-width: none;
        }
        .filter-tabs::-webkit-scrollbar { display: none; }
        .filter-tab { flex-shrink: 0; padding: .3rem .75rem; }
        .filter-tab .ft-cn { display: none; }

        /* Card-based table layout */
        .pi-table-card { border: none; box-shadow: none; background: transparent; }
        .pi-table-card .table-responsive { overflow: visible; }

        .pi-table-card table,
        .pi-table-card thead,
        .pi-table-card tbody,
        .pi-table-card th,
        .pi-table-card td,
        .pi-table-card tr { display: block; }

        /* Hide table header */
        .pi-table-card thead { display: none; }

        /* Each row = a card */
        .pi-table-card tbody tr[data-id] {
            background: #fff; border: 1px solid var(--pi-border);
            border-radius: var(--pi-radius); margin-bottom: .75rem;
            padding: .75rem; box-shadow: var(--pi-shadow);
            position: relative;
        }
        .pi-table-card tbody tr[data-id]:hover {
            box-shadow: 0 4px 16px rgba(115,103,240,.12);
        }

        /* Each cell = a flex row with label */
        .pi-table-card tbody td {
            display: flex; align-items: center; justify-content: space-between;
            padding: .35rem 0; border-bottom: 1px solid #f0f0f3;
            text-align: right !important; font-size: .8rem;
        }
        .pi-table-card tbody td:last-child { border-bottom: none; }

        /* Labels via ::before */
        .pi-table-card tbody td::before {
            content: attr(data-label);
            font-weight: 600; font-size: .72rem; color: var(--pi-muted);
            text-transform: uppercase; letter-spacing: .3px;
            text-align: left; flex-shrink: 0; margin-right: .75rem;
        }

        /* Hide the No. column on mobile */
        .pi-table-card tbody td.td-num { display: none; }

        /* Adjust specific elements for card layout */
        .sup-pill { max-width: none; text-align: right; }
        .total-val { font-size: .9rem; }
        .pi-chip { font-size: .75rem; }

        /* Action button: full width at bottom of card */
        .pi-table-card tbody td:last-child {
            padding-top: .625rem; justify-content: center;
        }
        .btn-pi-action { width: 100%; border-radius: 8px; height: 36px; }

        /* Empty state */
        .empty-state { padding: 2rem .75rem; }
    }

    /* ── Responsive: Small phone (≤400px) ── */
    @media (max-width: 400px) {
        .pi-index-wrap { padding: .5rem; }
        .filter-tab { padding: .25rem .625rem; }
        .filter-tab .ft-en { font-size: .72rem; }
        .pi-table-card tbody td { font-size: .75rem; }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('container'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <?php echo $__env->make('Buying.PurchaseInvoice.data', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const openSW = new URLSearchParams(window.location.search).get('open');
    if (openSW) klikProses(openSW);
});

// ── State ────────────────────────────────────────────────────
let currentFilter = 'all';

// ── Filter tabs ───────────────────────────────────────────────
function setFilter(f, tab) {
    currentFilter = f;
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    filterTable();
}

// ── Search + filter ───────────────────────────────────────────
function filterTable() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('#piTable tbody tr[data-id]').forEach(row => {
        const matchSearch = !q || row.dataset.search.includes(q);
        const status      = row.dataset.status;
        const payment     = row.dataset.payment;
        const matchFilter = currentFilter === 'all'
            || (currentFilter === 'draft'   && status  === 'draft')
            || (currentFilter === 'sent'    && status  === 'sent')
            || (currentFilter === 'paid'    && payment === 'paid')
            || (currentFilter === 'unpaid'  && payment === 'unpaid')
            || (currentFilter === 'partial' && payment === 'partial');
        row.style.display = matchSearch && matchFilter ? '' : 'none';
    });
}

// ── Add: open empty PI form 新建采购发票 ──────────────────────
function klikAddPI() {
    $.ajax({
        type: 'GET', url: '/Buying/PurchaseInvoice/create',
        dataType: 'JSON',
        beforeSend: () => showBlockUI(),
        complete  : () => hideBlockUI(),
        success(res) {
            if (res.success) {
                $('#tampil').html(res.data.html);
                $('.pi-index-wrap').addClass('d-none');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                Swal.fire({ icon:'error', title:'<?php echo e(__('messages.title_error')); ?>', text: res.message });
            }
        },
        error(xhr) {
            Swal.fire({ icon:'error', title:'<?php echo e(__('messages.title_error')); ?>', text: xhr?.responseJSON?.message ?? '<?php echo e(__('messages.server_error')); ?>' });
        }
    });
}

// ── Process: open existing PI form 处理发票 ───────────────────
function klikProses(id_inv) {
    $.ajax({
        type: 'GET', url: '/Buying/PurchaseInvoice/show',
        data: { id_inv: id_inv },
        dataType: 'JSON',
        beforeSend: () => showBlockUI(),
        complete  : () => hideBlockUI(),
        success(res) {
            if (res.success) {
                $('#tampil').html(res.data.html);
                $('.pi-index-wrap').addClass('d-none');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                Swal.fire({ icon:'error', title:'<?php echo e(__('messages.title_error')); ?>', text: res.message });
            }
        },
        error(xhr) {
            Swal.fire({ icon:'error', title:'<?php echo e(__('messages.title_error')); ?>', text: xhr?.responseJSON?.message ?? '<?php echo e(__('messages.server_error')); ?>' });
        }
    });
}

function klikBack() {
    document.getElementById('tampil').innerHTML = '';
    $('.pi-index-wrap').removeClass('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseInvoice/index.blade.php ENDPATH**/ ?>