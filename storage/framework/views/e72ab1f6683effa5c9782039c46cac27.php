<?php $title = 'Asset Management 资产管理'; ?>

<?php $__env->startSection('title', $title); ?>

<?php $__env->startSection('Dashboard'); ?>
    <h2 class="m-0"><?php echo e($title); ?></h2>
    <ol class="breadcrumb sm-2">
        <li class="breadcrumb-item"><a href="/">Home</a></li>
        <li class="breadcrumb-item">General Affair</li>
        <li class="breadcrumb-item active"><?php echo e($title); ?></li>
    </ol>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
<style>
    :root {
        --as-purple: #7367f0; --as-purple-l: #ebe9fd; --as-purple-d: #5e50ee;
        --as-success: #28c76f; --as-warning: #ff9f43;
        --as-danger: #ea5455; --as-info: #00cfe8;
        --as-border: #e4e6ea; --as-text: #2c2738; --as-muted: #a8aaae;
        --as-radius: 10px;
        --as-shadow: 0 2px 12px rgba(115,103,240,.08);
    }

    .as-index-wrap { padding: 1.25rem; }

    /* ── Stats ── */
    .as-stats { display:grid; grid-template-columns:repeat(5,1fr); gap:.75rem; margin-bottom:1.125rem; }
    .as-stat-card {
        background:#fff; border:1px solid var(--as-border);
        border-radius:var(--as-radius); padding:.875rem;
        display:flex; align-items:center; gap:.625rem;
        transition:all .2s; cursor:pointer;
    }
    .as-stat-card:hover { box-shadow:var(--as-shadow); transform:translateY(-2px); }
    .as-stat-icon {
        width:40px; height:40px; border-radius:10px;
        display:inline-flex; align-items:center; justify-content:center;
        font-size:1.05rem; flex-shrink:0;
    }
    .as-stat-icon.primary  { background:var(--as-purple-l); color:var(--as-purple); }
    .as-stat-icon.success  { background:#d4f4e2; color:var(--as-success); }
    .as-stat-icon.info     { background:#cffafe; color:var(--as-info); }
    .as-stat-icon.warning  { background:#fff0e0; color:var(--as-warning); }
    .as-stat-icon.danger   { background:#fee2e2; color:var(--as-danger); }
    .as-stat-val { font-size:1.15rem; font-weight:700; color:var(--as-text); line-height:1.1; }
    .as-stat-lbl { font-size:.68rem; color:var(--as-muted); text-transform:uppercase; letter-spacing:.3px; }

    /* ── Pending SJ box ── */
    .pending-box {
        background:linear-gradient(135deg,#fff7ed 0%,#fef3c7 100%);
        border:1px solid #fed7aa; border-radius:var(--as-radius);
        padding:.75rem 1rem; margin-bottom:1.125rem;
        display:flex; align-items:center; gap:.75rem;
    }
    .pending-icon {
        width:36px; height:36px; border-radius:50%;
        background:#fff; color:var(--as-warning);
        display:inline-flex; align-items:center; justify-content:center;
        font-size:.95rem; flex-shrink:0;
    }
    .pending-text { flex:1; }
    .pending-title { font-weight:700; color:#92400e; font-size:.85rem; }
    .pending-sub { font-size:.72rem; color:#b45309; }
    .pending-list { display:flex; gap:.375rem; flex-wrap:wrap; margin-top:.25rem; }
    .pending-chip {
        font-size:.7rem; padding:3px 8px; border-radius:5px;
        background:#fff; color:#b45309; font-weight:600;
        font-family:'Courier New',monospace; cursor:pointer; border:1px solid #fed7aa;
        transition:all .15s;
    }
    .pending-chip:hover { background:var(--as-warning); color:#fff; border-color:var(--as-warning); }

    /* ── Toolbar ── */
    .as-toolbar {
        display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:.75rem; margin-bottom:1.125rem;
    }
    .as-toolbar-left, .as-toolbar-right {
        display:flex; align-items:center; gap:.5rem; flex-wrap:wrap;
    }
    .as-search-box { position:relative; display:inline-flex; align-items:center; }
    .as-search-icon {
        position:absolute; left:10px; font-size:.75rem; color:var(--as-muted);
        pointer-events:none;
    }
    .as-search {
        padding:.45rem .75rem .45rem 2rem;
        border:1px solid var(--as-border); border-radius:var(--as-radius);
        font-size:.8rem; color:var(--as-text); width:260px; background:#fff;
        transition:border-color .2s, box-shadow .2s;
    }
    .as-search:focus {
        outline:none; border-color:var(--as-purple);
        box-shadow:0 0 0 3px rgba(115,103,240,.12);
    }

    /* ── Filter tabs ── */
    .filter-tabs { display:flex; gap:6px; margin-bottom:1.125rem; flex-wrap:wrap; }
    .filter-tab {
        display:flex; flex-direction:column; align-items:center;
        padding:.35rem 1rem; border-radius:20px; cursor:pointer;
        border:1px solid var(--as-border); background:#fff;
        transition:all .2s; user-select:none; line-height:1.2;
    }
    .filter-tab .ft-en { font-size:.78rem; font-weight:600; color:var(--as-text); }
    .filter-tab .ft-cn { font-size:.6rem; color:var(--as-muted); margin-top:1px; }
    .filter-tab.active {
        background:var(--as-purple); border-color:var(--as-purple);
        box-shadow:0 2px 8px rgba(115,103,240,.3);
    }
    .filter-tab.active .ft-en, .filter-tab.active .ft-cn { color:#fff; }
    .filter-tab:hover:not(.active) { border-color:var(--as-purple); transform:translateY(-1px); }
    .filter-tab:hover:not(.active) .ft-en { color:var(--as-purple); }

    /* ── Table ── */
    .as-table-card {
        background:#fff; border:1px solid var(--as-border);
        border-radius:var(--as-radius); overflow:hidden; box-shadow:var(--as-shadow);
    }
    .as-table-card table { width:100%; border-collapse:collapse; font-size:.8125rem; }
    .as-table-card thead tr {
        background:linear-gradient(135deg,#f8f7fa 0%,#f0eef9 100%);
        border-bottom:2px solid var(--as-border);
    }
    .as-table-card thead th { padding:.625rem .875rem; white-space:nowrap; }
    .as-table-card thead th .th-en {
        display:block; font-size:.7rem; font-weight:700;
        color:var(--as-text); text-transform:uppercase; letter-spacing:.5px;
    }
    .as-table-card thead th .th-cn {
        display:block; font-size:.58rem; font-weight:400;
        color:var(--as-muted); margin-top:1px;
    }
    .as-table-card tbody tr {
        border-bottom:1px solid var(--as-border); transition:background .15s;
    }
    .as-table-card tbody tr:last-child { border-bottom:none; }
    .as-table-card tbody tr:hover { background:#f5f3ff; }
    .as-table-card tbody td {
        padding:.625rem .875rem; vertical-align:middle; color:var(--as-text);
    }
    .td-num { color:var(--as-muted); font-size:.75rem; font-weight:500; }

    /* ── Chips & Badges ── */
    .as-chip {
        font-size:.72rem; color:#5e50ee; background:var(--as-purple-l);
        padding:3px 10px; border-radius:6px; font-weight:700;
        font-family:'Courier New',Courier,monospace; letter-spacing:.3px;
    }
    .sj-chip-sm {
        font-size:.68rem; color:#065f46; background:#d1fae5;
        padding:2px 7px; border-radius:4px; font-weight:600;
        font-family:'Courier New',monospace;
    }
    .badge-as {
        display:inline-flex; align-items:center; gap:4px;
        padding:3px 10px; border-radius:20px; font-size:.7rem; font-weight:600;
        white-space:nowrap; letter-spacing:.2px;
    }
    .badge-as-active      { background:#d4f4e2; color:#1a6b3c; }
    .badge-as-inuse       { background:#cffafe; color:#075985; }
    .badge-as-maintenance { background:#fff0e0; color:#854f0b; }
    .badge-as-disposed    { background:#fee2e2; color:#991b1b; }
    .badge-as-lost        { background:#f3f4f6; color:#4b5563; }
    .cond-new  { background:var(--as-purple-l); color:var(--as-purple-d); padding:2px 8px; border-radius:4px; font-size:.68rem; font-weight:600; }
    .cond-good { background:#d4f4e2; color:#1a6b3c; padding:2px 8px; border-radius:4px; font-size:.68rem; font-weight:600; }
    .cond-fair { background:#fff0e0; color:#854f0b; padding:2px 8px; border-radius:4px; font-size:.68rem; font-weight:600; }
    .cond-poor { background:#fee2e2; color:#991b1b; padding:2px 8px; border-radius:4px; font-size:.68rem; font-weight:600; }

    /* ── Buttons ── */
    .btn-as {
        display:inline-flex; align-items:center; gap:.375rem;
        padding:.45rem 1rem; border-radius:8px; font-size:.8125rem;
        font-weight:600; cursor:pointer; border:none; white-space:nowrap; transition:all .2s;
    }
    .btn-as-primary {
        background:linear-gradient(135deg,var(--as-purple),var(--as-purple-d));
        color:#fff; box-shadow:0 2px 8px rgba(115,103,240,.25);
    }
    .btn-as-primary:hover {
        background:linear-gradient(135deg,var(--as-purple-d),#4a3de8);
        box-shadow:0 4px 16px rgba(115,103,240,.4); transform:translateY(-1px);
    }
    .btn-as-out {
        background:transparent; color:var(--as-text); border:1px solid var(--as-border);
        border-radius:8px; padding:.45rem 1rem; font-size:.8125rem; font-weight:500;
        cursor:pointer; display:inline-flex; align-items:center; gap:.375rem; transition:all .15s;
    }
    .btn-as-out:hover { border-color:var(--as-purple); color:var(--as-purple); }
    .btn-as-action {
        width:32px; height:32px; border-radius:50%;
        display:inline-flex; align-items:center; justify-content:center;
        border:1px solid var(--as-border); background:#fff;
        color:var(--as-muted); cursor:pointer; transition:all .2s; font-size:.75rem;
    }
    .btn-as-action:hover {
        background:var(--as-purple); color:#fff; border-color:var(--as-purple);
        box-shadow:0 2px 8px rgba(115,103,240,.3); transform:scale(1.1);
    }

    /* ── Empty ── */
    .empty-state { text-align:center; padding:3.5rem 1rem; color:var(--as-muted); }
    .empty-icon {
        width:64px; height:64px; border-radius:50%;
        background:var(--as-purple-l); color:var(--as-purple);
        display:inline-flex; align-items:center; justify-content:center; margin-bottom:1rem;
    }
    .empty-icon i { font-size:1.5rem; }
    .empty-title { font-size:1rem; font-weight:700; color:var(--as-text); margin-bottom:.25rem; }
    .empty-sub { font-size:.8rem; color:var(--as-muted); }

    /* ── Responsive ── */
    @media (max-width:1024px) {
        .as-stats { grid-template-columns:repeat(3,1fr); }
        .as-table-card thead th .th-cn { display:none; }
        .filter-tab .ft-cn { display:none; }
    }
    @media (max-width:768px) {
        .as-index-wrap { padding:.75rem; }
        .as-stats { grid-template-columns:repeat(2,1fr); gap:.5rem; }
        .as-toolbar { flex-direction:column; align-items:stretch; gap:.5rem; }
        .as-toolbar-left, .as-toolbar-right { width:100%; }
        .as-search-box, .as-search { width:100%; }
        .btn-as-primary, .btn-as-out { width:100%; justify-content:center; }

        .filter-tabs {
            flex-wrap:nowrap; overflow-x:auto; -webkit-overflow-scrolling:touch;
            padding-bottom:4px; scrollbar-width:none;
        }
        .filter-tabs::-webkit-scrollbar { display:none; }
        .filter-tab { flex-shrink:0; padding:.3rem .75rem; }

        .as-table-card { border:none; box-shadow:none; background:transparent; }
        .as-table-card .table-responsive { overflow:visible; }
        .as-table-card table, .as-table-card thead, .as-table-card tbody,
        .as-table-card th, .as-table-card td, .as-table-card tr { display:block; }
        .as-table-card thead { display:none; }
        .as-table-card tbody tr[data-id] {
            background:#fff; border:1px solid var(--as-border);
            border-radius:var(--as-radius); margin-bottom:.75rem;
            padding:.75rem; box-shadow:var(--as-shadow);
        }
        .as-table-card tbody td {
            display:flex; align-items:center; justify-content:space-between;
            padding:.35rem 0; border-bottom:1px solid #f0f0f3;
            text-align:right !important; font-size:.8rem;
        }
        .as-table-card tbody td:last-child { border-bottom:none; }
        .as-table-card tbody td::before {
            content:attr(data-label);
            font-weight:600; font-size:.72rem; color:var(--as-muted);
            text-transform:uppercase; letter-spacing:.3px;
            text-align:left; flex-shrink:0; margin-right:.75rem;
        }
        .as-table-card tbody td.td-num { display:none; }
        .as-table-card tbody td:last-child { padding-top:.625rem; justify-content:center; }
        .btn-as-action { width:100%; border-radius:8px; height:36px; }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('container'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <?php echo $__env->make('GeneralAffair.AssetManagement.data', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
var activeFilter = 'all';

function setFilter(filter, el) {
    activeFilter = filter;
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
    filterTable();
}

function filterTable() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('#assetTable tbody tr[data-id]').forEach(tr => {
        const matchSearch = !q || tr.dataset.search.includes(q);
        const matchFilter = activeFilter === 'all' || tr.dataset.status === activeFilter;
        tr.style.display = (matchSearch && matchFilter) ? '' : 'none';
    });
}

function klikAddAsset() {
    $.ajax({
        type: 'GET', url: '/GeneralAffair/AssetManagement/create',
        dataType: 'JSON',
        beforeSend: () => showBlockUI(),
        complete  : () => hideBlockUI(),
        success(res) {
            if (res.success) {
                $('#tampil').html(res.data.html);
                $('.as-index-wrap').addClass('d-none');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                Swal.fire({ icon:'error', title:'Error 错误', text: res.message });
            }
        },
        error(xhr) {
            Swal.fire({ icon:'error', title:'Error 错误', text: xhr?.responseJSON?.message ?? 'Server Error 服务器错误' });
        }
    });
}

function klikProses(id_asset) {
    $.ajax({
        type: 'GET', url: '/GeneralAffair/AssetManagement/show',
        data: { id_asset: id_asset },
        dataType: 'JSON',
        beforeSend: () => showBlockUI(),
        complete  : () => hideBlockUI(),
        success(res) {
            if (res.success) {
                $('#tampil').html(res.data.html);
                $('.as-index-wrap').addClass('d-none');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                Swal.fire({ icon:'error', title:'Error 错误', text: res.message });
            }
        },
        error(xhr) {
            Swal.fire({ icon:'error', title:'Error 错误', text: xhr?.responseJSON?.message ?? 'Server Error 服务器错误' });
        }
    });
}

function klikShowSJ(id_sj) {
    $.ajax({
        type: 'GET', url: '/GeneralAffair/AssetManagement/showSJ',
        data: { id_sj: id_sj },
        dataType: 'JSON',
        beforeSend: () => showBlockUI(),
        complete  : () => hideBlockUI(),
        success(res) {
            if (res.success) {
                $('#tampil').html(res.data.html);
                $('.as-index-wrap').addClass('d-none');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                Swal.fire({ icon:'error', title:'Error 错误', text: res.message });
            }
        },
        error(xhr) {
            Swal.fire({ icon:'error', title:'Error 错误', text: xhr?.responseJSON?.message ?? 'Server Error 服务器错误' });
        }
    });
}

function klikBack() {
    document.getElementById('tampil').innerHTML = '';
    $('.as-index-wrap').removeClass('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function klikExportCSV() {
    window.location.href = '/GeneralAffair/AssetManagement/exportCSV';
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/lestari_buying/resources/views/GeneralAffair/AssetManagement/index.blade.php ENDPATH**/ ?>