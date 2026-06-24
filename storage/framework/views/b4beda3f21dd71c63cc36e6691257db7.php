
<?php $title = __('labels.purchase_information'); ?>

<?php $__env->startSection('title', $title); ?>

<?php $__env->startSection('Dashboard'); ?>
    <h2 class="m-0"><?php echo e($title); ?></h2>
    <ol class="breadcrumb sm-2">
        <li class="breadcrumb-item"><a href="/"><?php echo e(__('labels.home')); ?></a></li>
        <li class="breadcrumb-item"><?php echo e(__('labels.buying')); ?></li>
        <li class="breadcrumb-item active"><?php echo e($title); ?></li>
    </ol>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
<style>
    .bootstrap-select .dropdown-menu { z-index: 2055 !important; min-width: 0 !important; }
    .bootstrap-select.show .dropdown-menu { width: 100% !important; max-width: 100% !important; }
    .bootstrap-select .dropdown-toggle {
        height: calc(1.5em + 0.5rem + 2px) !important;
        padding: 0.25rem 0.5rem !important;
        font-size: 0.875rem !important;
        line-height: 1.5 !important;
        border-radius: 0.2rem !important;
    }
    .bootstrap-select .bs-searchbox input { pointer-events: auto !important; }
    .table-responsive { overflow-x: auto !important; }
    #tabel1 th, #tabel1 td { white-space: nowrap; color: #2c2738; }
    #tabel1 th:nth-child(1),  #tabel1 td:nth-child(1)  { min-width: 40px; }
    #tabel1 th:nth-child(2),  #tabel1 td:nth-child(2)  { min-width: 220px; }
    #tabel1 th:nth-child(3),  #tabel1 td:nth-child(3)  { min-width: 160px; }
    #tabel1 th:nth-child(4),  #tabel1 td:nth-child(4)  { min-width: 200px; }
    #tabel1 th:nth-child(5),  #tabel1 td:nth-child(5)  { min-width: 180px; }
    #tabel1 th:nth-child(6),  #tabel1 td:nth-child(6)  { min-width: 90px; }
    #tabel1 th:nth-child(7),  #tabel1 td:nth-child(7)  { min-width: 90px; }
    #tabel1 th:nth-child(8),  #tabel1 td:nth-child(8)  { min-width: 100px; }
    #tabel1 th:nth-child(9),  #tabel1 td:nth-child(9)  { min-width: 120px; }
    #tabel1 th:nth-child(10), #tabel1 td:nth-child(10) { min-width: 180px; }
    #tabel1 th:nth-child(11), #tabel1 td:nth-child(11) { min-width: 180px; }
    #tabel1 th:nth-child(12), #tabel1 td:nth-child(12) { min-width: 160px; }
    #tabel1 th:nth-child(13), #tabel1 td:nth-child(13) { min-width: 160px; }
    #tabel1 th:nth-child(14), #tabel1 td:nth-child(14) { min-width: 70px; }
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button { display: none; }

    /* Delete button consistent sizing */
    #tabel1 .delete {
        padding: .35rem .6rem;
        font-size: .75rem;
        border-radius: 6px;
        line-height: 1;
        min-width: 34px;
        min-height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    :root {
        --p: #6366f1;
        --p-d: #4f46e5;
        --p-l: #eef2ff;
        --p-xl: #e0e7ff;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --border: #e5e7eb;
        --text: #111827;
        --muted: #9ca3af;
        --bg: #f9fafb;
        --card: #ffffff;
        --radius: 12px;
        --shadow: 0 1px 3px rgba(0,0,0,.08), 0 1px 2px rgba(0,0,0,.04);
        --shadow-md: 0 4px 6px -1px rgba(0,0,0,.1), 0 2px 4px -1px rgba(0,0,0,.06);
    }

    #cardIndex { border: none; border-radius: var(--radius); box-shadow: var(--shadow); }
    .pi-wrap { padding: 1.5rem; }

    .pi-toolbar {
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: .75rem; margin-bottom: 1rem;
    }
    .pi-left, .pi-right { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }

    .pi-search-wrap {
        display: flex; align-items: center; gap: .5rem;
        background: var(--card); border: 1px solid var(--border);
        border-radius: 8px; padding: .3rem .75rem; box-shadow: var(--shadow);
    }
    .pi-search-wrap i { color: var(--muted); font-size: .85rem; }
    .pi-search {
        border: none; outline: none; font-size: .8125rem;
        color: var(--text); background: transparent; width: 220px;
    }

    .filter-tabs { display: flex; gap: 4px; margin-bottom: 1.25rem; }
    .filter-tab {
        padding: .28rem .875rem; border-radius: 20px; font-size: .75rem;
        font-weight: 600; cursor: pointer; border: 1.5px solid var(--border);
        background: var(--card); color: var(--muted); transition: all .15s;
    }
    .filter-tab.active { background: var(--p); color: #fff; border-color: var(--p); }
    .filter-tab:hover:not(.active) { border-color: var(--p); color: var(--p); }

    .pi-table-wrap {
        background: var(--card); border: 1px solid var(--border);
        border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow);
    }
    .pi-table-wrap table { width: 100%; border-collapse: collapse; font-size: .8125rem; }
    .pi-table-wrap thead tr { background: var(--bg); border-bottom: 1px solid var(--border); }
    .pi-table-wrap thead th {
        padding: .625rem 1rem; font-size: .65rem; font-weight: 700;
        color: var(--muted); text-transform: uppercase; letter-spacing: .6px; white-space: nowrap;
    }
    .pi-table-wrap tbody tr {
        border-bottom: 1px solid var(--border); transition: background .1s; cursor: pointer;
    }
    .pi-table-wrap tbody tr:last-child { border-bottom: none; }
    .pi-table-wrap tbody tr:hover { background: var(--p-l); }
    .pi-table-wrap tbody td { padding: .75rem 1rem; vertical-align: middle; color: var(--text); }

    .badge-draft    { background: #fef3c7; color: #92400e; padding: 3px 10px; border-radius: 20px; font-size: .7rem; font-weight: 700; }
    .badge-sent     { background: #dbeafe; color: #1e40af; padding: 3px 10px; border-radius: 20px; font-size: .7rem; font-weight: 700; }
    .badge-rejected { background: #fee2e2; color: #991b1b; padding: 3px 10px; border-radius: 20px; font-size: .7rem; font-weight: 700; }

    .pi-code { font-size: .72rem; color: var(--p-d); background: var(--p-xl); padding: 2px 9px; border-radius: 5px; font-weight: 700; }
    .pi-items-pill { font-size: .7rem; color: #065f46; background: #d1fae5; padding: 2px 9px; border-radius: 20px; font-weight: 700; }
    .pi-remarks-text { font-size: .78rem; color: var(--muted); max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .pi-user { font-size: .78rem; font-weight: 600; color: var(--text); }
    .pi-date { font-size: .78rem; color: var(--muted); }

    .btn-add-pi {
        display: inline-flex; align-items: center; gap: .4rem;
        padding: .45rem 1rem; border-radius: 8px; font-size: .8125rem;
        font-weight: 600; cursor: pointer; border: none;
        background: var(--p); color: #fff;
        transition: background .15s, box-shadow .15s, transform .1s;
        box-shadow: 0 2px 8px rgba(99,102,241,.35);
    }
    .btn-add-pi:hover { background: var(--p-d); transform: translateY(-1px); box-shadow: 0 4px 16px rgba(99,102,241,.45); }
    .btn-proses {
        display: inline-flex; align-items: center; gap: .3rem;
        background: var(--p); border: 1.5px solid var(--border);
        border-radius: 7px; padding: .25rem .65rem;
        font-size: .73rem; font-weight: 600; color: white;
        cursor: pointer; transition: all .15s;
    }
    .btn-proses:hover { border-color: var(--p); color: var(--p); background: var(--p-l); }

    .empty-state { text-align: center; padding: 4rem 1rem; color: var(--muted); }
    .empty-state .empty-icon { font-size: 3rem; margin-bottom: 1rem; opacity: .4; }
    .empty-state p { font-size: .875rem; }

    #cardForm { border: none; border-radius: var(--radius); box-shadow: var(--shadow); }

    .po-wrap { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }
    .po-ph { display:flex;align-items:center;justify-content:space-between;padding:.625rem 1.25rem;background:#fff;border-bottom:1px solid #dbdade;flex-wrap:wrap;gap:.5rem; }
    .po-ph-left { display:flex;align-items:center;gap:.5rem;flex-wrap:wrap; }
    .btn-vx { display:inline-flex;align-items:center;gap:.375rem;padding:.4rem .875rem;border-radius:6px;font-size:.8125rem;font-weight:600;cursor:pointer;border:none;white-space:nowrap;transition:background .15s; }
    .btn-vx-out { background:transparent;color:black;border:1px solid #dbdade;border-radius:6px;padding:.4rem .875rem;font-size:.8125rem;font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;white-space:nowrap;transition:all .15s; }
    .btn-vx-out:hover { border-color:#7367f0;color:#7367f0; }
    .btn-vx-save   { background:#28c76f;color:#fff; }
    .btn-vx-save:hover   { background:#22a85f; }
    .btn-vx-submit { background:#7367f0;color:#fff; }
    .btn-vx-submit:hover { background:#5e50ee;box-shadow:0 4px 12px rgba(115,103,240,.35); }

    .form-fields-wrap { padding: 1.25rem 1.5rem; }
    .field-group { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 1rem; }
    @media (max-width: 768px) { .field-group { grid-template-columns: 1fr; } }
    .field-label { font-size: .72rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .5px; margin-bottom: .3rem; display: block; }
    .field-input { width: 100%; padding: .45rem .75rem; border: 1.5px solid var(--border); border-radius: 8px; font-size: .825rem; color: var(--text); background: var(--card); transition: border-color .15s; }
    .field-input:focus { outline: none; border-color: var(--p); }
    .field-input:disabled { background: var(--bg); color: var(--muted); }
    .field-textarea { resize: none; }

    .table-section { padding: 0 1.5rem 1.5rem; }
    .table-section-header {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: .75rem; padding-top: .75rem; border-top: 1px solid var(--border);
    }
    .table-section-title { font-size: .8rem; font-weight: 700; color: var(--text); letter-spacing: .3px; }

    #tabel1 { border-radius: 8px; overflow: hidden; }
    #tabel1 thead th {
        background: var(--bg); color: var(--muted);
        font-size: .65rem; font-weight: 700; text-transform: uppercase;
        letter-spacing: .5px; padding: .5rem .625rem; border-bottom: 1px solid var(--border);
    }
    #tabel1 tbody tr { border-bottom: 1px solid var(--border); }
    #tabel1 tbody tr:last-child { border-bottom: none; }
    #tabel1 tbody td { padding: .25rem .25rem; }

    .btn-add-row {
        display: inline-flex; align-items: center; gap: .35rem;
        margin-top: .625rem; padding: .35rem .875rem;
        border: 1.5px dashed var(--border); border-radius: 7px;
        font-size: .78rem; font-weight: 600; color: var(--muted);
        background: var(--bg); cursor: pointer; transition: all .15s;
    }
    .btn-add-row:hover { border-color: var(--p); color: var(--p); background: var(--p-l); }
    .btn-add-row:disabled { opacity: .4; cursor: not-allowed; pointer-events: none; }

    @media (max-width:640px) {
        .po-ph { padding-left:.875rem;padding-right:.875rem; }
        .table-section { padding-left:.875rem;padding-right:.875rem; }
        .form-fields-wrap { padding: 1rem .875rem; }
        .pi-wrap { padding: 1rem; }
    }

    /* ── Assign To (gaya ERPNext) ── */
    .assign-section { margin-bottom: 1rem; }
    .assign-bar { display: flex; align-items: center; gap: .4rem; }
    .assign-avatars { display: inline-flex; align-items: center; cursor: pointer; }
    .assign-avatars:empty::after {
        content: attr(data-empty); font-size: .78rem; color: var(--muted); font-style: italic;
    }
    .assign-avatar {
        width: 30px; height: 30px; border-radius: 50%; margin-left: -8px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: .7rem; font-weight: 700; color: #fff; text-transform: uppercase;
        border: 2px solid var(--card); box-shadow: 0 0 0 1px rgba(0,0,0,.06);
        transition: transform .12s;
    }
    .assign-avatar:first-child { margin-left: 0; }
    .assign-avatars:hover .assign-avatar { transform: translateY(-1px); }
    .assign-avatar.is-closed { opacity: .4; filter: grayscale(.6); }
    .assign-add-btn {
        width: 30px; height: 30px; border-radius: 50%;
        border: 1.5px dashed var(--border); background: var(--card); color: var(--muted);
        display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: .75rem; transition: all .15s;
    }
    .assign-add-btn:hover { border-color: var(--p); color: var(--p); background: var(--p-l); }
    .assign-inline-icon { color: var(--muted); font-size: .85rem; }
    .assign-bar { padding: 0 .25rem; }

    /* ── Modal Assignments ── */
    .assign-modal-overlay {
        position: fixed; inset: 0; z-index: 20000;
        background: rgba(17,24,39,.55); display: flex; align-items: center; justify-content: center;
        padding: 1rem;
    }
    /* Pastikan SweetAlert tampil DI DEPAN modal assignment (modal z-index 20000) */
    .swal2-container { z-index: 30000 !important; }
    .assign-modal {
        background: var(--card); width: 100%; max-width: 420px; border-radius: 12px;
        box-shadow: 0 20px 50px rgba(0,0,0,.3); overflow: hidden; animation: assignPop .15s ease;
    }
    @keyframes assignPop { from { transform: scale(.96); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    .assign-modal-head {
        display: flex; align-items: center; justify-content: space-between;
        padding: .85rem 1.1rem; border-bottom: 1px solid var(--border);
        font-size: .95rem; font-weight: 700; color: var(--text);
    }
    .assign-modal-close { border: none; background: transparent; color: var(--muted); cursor: pointer; font-size: 1rem; }
    .assign-modal-close:hover { color: var(--text); }
    .assign-modal-body { padding: 1.1rem; }
    .assign-modal-label { font-size: .72rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .5px; margin-bottom: .35rem; display: block; }
    .assign-input-row { display: flex; gap: .5rem; }
    .assign-input { flex: 1; padding: .5rem .75rem; border: 1.5px solid var(--border); border-radius: 8px; font-size: .85rem; color: var(--text); }
    .assign-input:focus { outline: none; border-color: var(--p); }
    .assign-input-add { padding: .5rem 1rem; border: none; border-radius: 8px; background: var(--p); color: #fff; font-weight: 600; font-size: .82rem; cursor: pointer; }
    .assign-input-add:hover { background: var(--p-d); }
    .assign-input-add:disabled { opacity: .6; cursor: progress; }
    .assign-modal-check { display: flex; align-items: center; gap: .4rem; font-size: .78rem; color: var(--muted); margin: .6rem 0 .25rem; cursor: pointer; }
    .assign-modal-note { display: flex; align-items: center; gap: .4rem; font-size: .73rem; color: var(--muted); margin: .55rem 0 .25rem; }
    .assign-modal-note i { color: var(--p); }
    .assign-list { margin-top: .5rem; max-height: 260px; overflow-y: auto; }
    .assign-row { display: flex; align-items: center; gap: .6rem; padding: .5rem .25rem; border-top: 1px solid var(--border); }
    .assign-row:first-child { border-top: none; }
    .assign-row .assign-avatar { margin-left: 0; width: 32px; height: 32px; }
    .assign-row-info { flex: 1; min-width: 0; }
    .assign-row-email { font-size: .82rem; font-weight: 600; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .assign-row-meta { font-size: .68rem; color: var(--muted); }
    .assign-row-remove { border: none; background: transparent; color: var(--muted); cursor: pointer; font-size: .9rem; padding: .2rem .35rem; border-radius: 6px; }
    .assign-row-remove:hover { color: var(--danger); background: #fee2e2; }
    .assign-mail-badge { font-size: .85rem; margin-right: .2rem; }
    .assign-mail-badge.sent   { color: var(--success); }
    .assign-mail-badge.failed { color: var(--danger); }
    .assign-mail-badge.none   { color: var(--muted); }
    .assign-row.is-closed .assign-row-email { text-decoration: line-through; color: var(--muted); }
    .assign-empty { text-align: center; color: var(--muted); font-size: .8rem; padding: 1rem 0; font-style: italic; }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('container'); ?>
<div class="row">
    <div class="col-md-12">

        
        <div class="card" id="cardIndex">
            <div class="pi-wrap">
                <div class="pi-toolbar">
                    <div class="pi-left">
                        <div class="pi-search-wrap">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" class="pi-search" id="searchInput" placeholder="<?php echo e(__('labels.ph_find_pi')); ?>" oninput="filterTable()">
                        </div>
                    </div>
                    <div class="pi-right">
                        <?php if(strtolower(session('LevelUser') ?? '') !== 'supplier'): ?>
                        <button class="btn-add-pi" onclick="klikAddPI()">
                            <i class="fa-solid fa-plus"></i> <?php echo e(__('labels.add_purchase_inquiry')); ?>

                        </button>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="filter-tabs">
                    <div class="filter-tab active" onclick="setFilter('all',this)"><?php echo e(__('labels.all')); ?></div>
                    <div class="filter-tab" onclick="setFilter('draft',this)"><?php echo e(__('labels.badge_draft')); ?></div>
                    <div class="filter-tab" onclick="setFilter('submitted',this)"><?php echo e(__('labels.badge_submitted')); ?></div>
                    <div class="filter-tab" onclick="setFilter('rejected',this)"><?php echo e(__('labels.badge_rejected')); ?></div>
                </div>

                <div class="pi-table-wrap">
                    <div class="table-responsive">
                        <table id="piTable">
                            <thead>
                                <tr>
                                    <th><?php echo e(__('labels.no')); ?></th>
                                    <th><?php echo e(__('labels.code_rpi')); ?></th>
                                    <th><?php echo e(__('labels.transdate')); ?></th>
                                    <th><?php echo e(__('labels.created_by')); ?></th>
                                    <th><?php echo e(__('labels.remarks')); ?></th>
                                    <th style="text-align:center;"><?php echo e(__('labels.items')); ?></th>
                                    <th style="text-align:center;"><?php echo e(__('labels.status')); ?></th>
                                    <th style="text-align:center;"><?php echo e(__('labels.action')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $listPI; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr data-sw="<?php echo e($pi->SW); ?>" data-status="<?php echo e(strtolower($pi->Status)); ?>" data-search="<?php echo e(strtolower($pi->SW.' '.($pi->Remarks??'').' '.($pi->UserName??''))); ?>" onclick="klikProses('<?php echo e($pi->SW); ?>')">
                                    <td style="color:var(--muted);font-size:.75rem;font-weight:600;"><?php echo e($loop->iteration); ?></td>
                                    <td><span class="pi-code"><?php echo e($pi->Code); ?></span></td>
                                    <td><span class="pi-date"><?php echo e(date('d M Y', strtotime($pi->TransDate))); ?></span></td>
                                    <td><span class="pi-user"><?php echo e($pi->UserName ?? '-'); ?></span></td>
                                    <td><div class="pi-remarks-text" title="<?php echo e($pi->Remarks); ?>"><?php echo e($pi->Remarks ?: '-'); ?></div></td>
                                    <td style="text-align:center;"><span class="pi-items-pill"><?php echo e($pi->TotalItem ?? 0); ?> <?php echo e(__('labels.item')); ?></span></td>
                                    <td style="text-align:center;">
                                        <?php
                                            // Mapping status -> tampilan lintas bahasa (value DB tidak diubah)
                                            $stMap = [
                                                'draft'     => ['badge-draft',    __('labels.badge_draft')],
                                                'submitted' => ['badge-sent',     __('labels.badge_submitted')],
                                                'rejected'  => ['badge-rejected', __('labels.badge_rejected')],
                                                'sent'      => ['badge-sent',     __('labels.badge_sent')],
                                                'new'       => ['badge-draft',    __('labels.badge_new')],
                                                'closed'    => ['badge-sent',     __('labels.badge_closed')],
                                            ];
                                            [$stClass, $stText] = $stMap[strtolower($pi->Status ?? '')] ?? ['badge-sent', $pi->Status];
                                        ?>
                                        <span class="<?php echo e($stClass); ?>"><?php echo e($stText); ?></span>
                                        
                                    </td>
                                    <td style="text-align:center;">
                                        <button class="btn-proses" onclick="klikProses('<?php echo e($pi->SW); ?>')">
                                            <i class="fa-solid fa-arrow-right fa-xs"></i> <?php echo e(__('labels.detail')); ?>

                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="8">
                                    <div class="empty-state">
                                        <div class="empty-icon"><i class="fa-solid fa-file-circle-plus"></i></div>
                                        
                                        <p><?php echo e(__('labels.no_pi_available')); ?></p>
                                    </div>
                                </td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="card d-none" id="cardForm">
            <?php echo $__env->make('Buying.PurchaseInquiry.data', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
window.userLevel = <?php echo json_encode(session('LevelUser'), 15, 512) ?>;

/* Mapping status -> teks tampilan lintas bahasa (value DB tidak diubah). */
const STATUS_LABELS = {
    'draft':     <?php echo json_encode(__('labels.badge_draft'), 15, 512) ?>,
    'submitted': <?php echo json_encode(__('labels.badge_submitted'), 15, 512) ?>,
    'rejected':  <?php echo json_encode(__('labels.badge_rejected'), 15, 512) ?>,
    'sent':      <?php echo json_encode(__('labels.badge_sent'), 15, 512) ?>,
    'new':       <?php echo json_encode(__('labels.badge_new'), 15, 512) ?>,
    'closed':    <?php echo json_encode(__('labels.badge_closed'), 15, 512) ?>,
};
function statusLabel(s) {
    if (s === null || s === undefined || s === '') return '-';
    return STATUS_LABELS[String(s).toLowerCase()] ?? s;
}


let currentFilter = 'all';
let currentMode = 'index'; // 'index' | 'add' | 'view' | 'edit'
var dataFinalId = null;

function setFilter(f, tab) {
    currentFilter = f;
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    filterTable();
}

document.addEventListener('DOMContentLoaded', function() {
    const openSW = new URLSearchParams(window.location.search).get('open');
    if (openSW) klikProses(openSW);  // atau nama fungsi detail-nya
});

<?php if($viewOnly ?? false): ?>
/* ── View-only (role bukan pemilik modul): hanya lihat + print, kembali ke dashboard ── */
(function () {
    var WRITE_BTNS = ['btnSimpan','btnUbah','btnPosting','btnAddRow'];
    function hideWrite() { WRITE_BTNS.forEach(function (id) { var el = document.getElementById(id); if (el) el.classList.add('d-none'); }); }
    if (typeof window.setButtons === 'function') {
        var _sb = window.setButtons;
        window.setButtons = function (cfg) { _sb(cfg); hideWrite(); };
    }
    if (typeof window.showIndex === 'function') { window.showIndex = function () { window.location = '/'; }; }
    document.addEventListener('DOMContentLoaded', hideWrite);
})();
<?php endif; ?>


function filterTable() {
    const q = (document.getElementById('searchInput')?.value ?? '').toLowerCase();
    document.querySelectorAll('#piTable tbody tr[data-sw]').forEach(row => {
        const matchSearch = !q || row.dataset.search.includes(q);
        // const matchFilter = currentFilter === 'all' || row.dataset.status === currentFilter;
        const status = row.dataset.status;
 
        let matchFilter = false;
        if (currentFilter === 'all') {
            matchFilter = true;
        } else if (currentFilter === 'new') {
            matchFilter = (status === 'new' || status === '' || status === 'null');
        } else if (currentFilter === 'draft') {
            matchFilter = (status === 'draft');
        } else if (currentFilter === 'rejected') {
            matchFilter = (status === 'rejected');
        } else if (currentFilter === 'submitted') {
            // Sent = everything except new, draft, rejected
            matchFilter = (status !== 'new' && status !== '' && status !== 'null' && status !== 'draft' && status !== 'rejected');
        }

        row.style.display = (matchSearch && matchFilter) ? '' : 'none';
    });
}

/* ── Layer switching ── */
function showForm() {
    $('#cardIndex').addClass('d-none');
    $('#cardForm').removeClass('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function showIndex() {
    $('#cardForm').addClass('d-none');
    $('#cardIndex').removeClass('d-none');
    currentMode = 'index';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

/* ── Button visibility helper ── */
function setButtons(cfg) {
    ['btnBatal','btnSimpan','btnUbah','btnPosting','btnCetak','btnCetakFinal','btnAddRow'].forEach(id => {
        let el = document.getElementById(id);
        if (!el) return;
        if (cfg[id] === true) el.classList.remove('d-none');
        else if (cfg[id] === false) el.classList.add('d-none');
    });
}

/* ── Navigasi ── */
function klikAddPI() {
    showForm();
    klikBaru();
}

function klikProses(sw) {
    $('#idcari').val(sw);
    showForm();
    klikLihat();
}

/* ── Auto-resize inputs ── */
$(document).on('input', '#tabel1 input.product_name, #tabel1 input.product_chinese_name', function() {
    autoResizeInput(this);
});
function autoResizeInput(el) {
    let tmp = document.createElement('span');
    tmp.style.cssText = 'visibility:hidden;position:absolute;white-space:nowrap;font-size:'
        + getComputedStyle(el).fontSize + ';font-family:' + getComputedStyle(el).fontFamily;
    tmp.innerText = el.value || ' ';
    document.body.appendChild(tmp);
    el.style.minWidth = (tmp.offsetWidth + 24) + 'px';
    document.body.removeChild(tmp);
}
function autoResizeAllInputs() {
    document.querySelectorAll('#tabel1 input.product_name, #tabel1 input.product_chinese_name')
        .forEach(el => autoResizeInput(el));
}

// $(document).on('change', '.gambar', function() {
//     let files = this.files;
//     let inputId = $(this).attr('id');                    // e.g. "gambar_1"
//     let rowIdx  = inputId.replace('gambar_', '');
//     let $newPreview = $('#preview_' + inputId);          // preview gambar baru
//     let $oldPreview = $('#preview_old_' + rowIdx);       // preview gambar lama

//     $newPreview.html('').addClass('d-none');

//     if (!files.length) {
//         // Kalau file dibatalkan, tampilkan lagi gambar lama
//         $oldPreview.show();
//         return;
//     }

//     Array.from(files).forEach(file => {
//         if (!file.type.startsWith('image/')) return;
//         let reader = new FileReader();
//         reader.onload = e => {
//             $newPreview.removeClass('d-none').append(`
//                 <div>
//                     <div style="font-size:.68rem;color:var(--muted);margin-bottom:2px;text-align:center;">
//                         <i class="fa-solid fa-arrow-down" style="color:var(--success);"></i> New Photo
//                     </div>
//                     <a href="${e.target.result}" data-lightbox="img-new-${rowIdx}">
//                         <img src="${e.target.result}" 
//                             style="max-width:90px;max-height:90px;border-radius:6px;
//                                    border:2px solid var(--success);margin:2px;">
//                     </a>
//                 </div>`);
//         };
//         reader.readAsDataURL(file);
//     });
// });

// $(document).on('change', '.data', function() {
//     let files = this.files;
//     let inputId  = $(this).attr('id');               // e.g. "data_1"
//     let rowIdx   = inputId.replace('data_', '');
//     let $newPreview = $('#preview_' + inputId);      // preview attachment baru
//     let $oldPreview = $('#preview_old_data_' + rowIdx); // preview attachment lama

//     $newPreview.html('').addClass('d-none');

//     if (!files.length) {
//         // File dibatalkan → tampilkan lagi attachment lama
//         $oldPreview.show();
//         return;
//     }

//     // Ada file baru → kasih tanda bahwa attachment lama akan diganti
//     if ($oldPreview.length && $oldPreview.children().length) {
//         $oldPreview.find('> div:first-child').html(`
//             <i class="fa-solid fa-paperclip"></i> Current Attachments
//             <span style="font-size:.65rem;color:var(--danger);margin-left:4px;">
//                 <i class="fa-solid fa-arrow-right"></i> will be replaced
//             </span>`);
//     }

//     let iconMap  = { pdf:'fa-file-pdf', doc:'fa-file-word', docx:'fa-file-word', xls:'fa-file-excel', xlsx:'fa-file-excel', zip:'fa-file-zipper', rar:'fa-file-zipper' };
//     let colorMap = { pdf:'#ef4444', doc:'#3b82f6', docx:'#3b82f6', xls:'#10b981', xlsx:'#10b981' };

//     $newPreview.removeClass('d-none');
//     $newPreview.append(`
//         <div class="w-100" style="font-size:.68rem;color:var(--muted);margin-bottom:3px;">
//             <i class="fa-solid fa-arrow-up" style="color:var(--success);"></i> New Attachments
//         </div>`);

//     Array.from(files).forEach(file => {
//         let ext = file.name.split('.').pop().toLowerCase();
//         if (file.type.startsWith('image/')) {
//             let reader = new FileReader();
//             reader.onload = e => {
//                 $newPreview.append(`
//                     <a href="${e.target.result}" data-lightbox="new-data-${rowIdx}">
//                         <img src="${e.target.result}" 
//                             style="width:50px;height:50px;object-fit:cover;border-radius:4px;
//                                    border:2px solid var(--success);">
//                     </a>`);
//             };
//             reader.readAsDataURL(file);
//         } else {
//             let icon  = iconMap[ext]  ?? 'fa-file';
//             let color = colorMap[ext] ?? '#9ca3af';
//             $newPreview.append(`
//                 <div style="width:50px;height:50px;border:2px solid var(--success);border-radius:4px;
//                             background:#f9fafb;display:flex;flex-direction:column;
//                             align-items:center;justify-content:center;gap:2px;">
//                     <i class="fa-solid ${icon}" style="font-size:18px;color:${color};"></i>
//                     <span style="font-size:8px;color:#9ca3af;">${ext.toUpperCase()}</span>
//                 </div>`);
//         }
//     });
// });

// ── Image preview ── (GANTI SELURUH HANDLER INI)
$(document).on('change', '.gambar', function() {
    let files = this.files;
    let inputId = $(this).attr('id');
    let rowIdx  = inputId.replace('gambar_', '');
    
    // Cari preview relatif ke input, bukan global ID
    let $newPreview = $(this).siblings('[id^="preview_gambar_"]').first();
    if (!$newPreview.length) $newPreview = $(this).next('[id^="preview_"]');
    // Fallback: cari di parent td
    if (!$newPreview.length) $newPreview = $(this).closest('td').find('[id^="preview_gambar_"]');

    let $oldPreview = $(this).closest('td').find('[id^="preview_old_"]').first();

    $newPreview.html('').addClass('d-none');

    if (!files.length) {
        $oldPreview.show();
        return;
    }

    Array.from(files).forEach(file => {
        if (!file.type.startsWith('image/')) return;
        let reader = new FileReader();
        reader.onload = e => {
            $newPreview.removeClass('d-none').append(`
                <div>
                    <div style="font-size:.68rem;color:var(--muted);margin-bottom:2px;text-align:center;">
                        <i class="fa-solid fa-arrow-down" style="color:var(--success);"></i> <?php echo e(__('labels.new_photo')); ?>

                    </div>
                    <a href="${e.target.result}" data-lightbox="img-new-${rowIdx}">
                        <img src="${e.target.result}" 
                            style="max-width:90px;max-height:90px;border-radius:6px;
                                   border:2px solid var(--success);margin:2px;">
                    </a>
                </div>`);
        };
        reader.readAsDataURL(file);
    });
});

// ── File/attachment preview ── (GANTI SELURUH HANDLER INI)
$(document).on('change', '.data', function() {
    let files = this.files;
    let inputId  = $(this).attr('id');
    let rowIdx   = inputId.replace('data_', '');

    // Cari relatif ke input
    let $newPreview = $(this).closest('td').find('[id^="preview_data_"]').filter(function() {
        return !$(this).attr('id').includes('old');
    }).first();
    let $oldPreview = $(this).closest('td').find('[id^="preview_old_data_"]').first();

    $newPreview.html('').addClass('d-none');

    if (!files.length) {
        $oldPreview.show();
        return;
    }

    if ($oldPreview.length && $oldPreview.children().length) {
        $oldPreview.find('> div:first-child').html(`
            <i class="fa-solid fa-paperclip"></i> <?php echo e(__('labels.current_attachments')); ?>

            <span style="font-size:.65rem;color:var(--danger);margin-left:4px;">
                <i class="fa-solid fa-arrow-right"></i> <?php echo e(__('labels.will_be_replaced')); ?>

            </span>`);
    }

    let iconMap  = { pdf:'fa-file-pdf', doc:'fa-file-word', docx:'fa-file-word', xls:'fa-file-excel', xlsx:'fa-file-excel', zip:'fa-file-zipper', rar:'fa-file-zipper' };
    let colorMap = { pdf:'#ef4444', doc:'#3b82f6', docx:'#3b82f6', xls:'#10b981', xlsx:'#10b981' };

    $newPreview.removeClass('d-none');
    $newPreview.append(`
        <div class="w-100" style="font-size:.68rem;color:var(--muted);margin-bottom:3px;">
            <i class="fa-solid fa-arrow-up" style="color:var(--success);"></i> <?php echo e(__('labels.new_attachments')); ?>

        </div>`);

    Array.from(files).forEach(file => {
        let ext = file.name.split('.').pop().toLowerCase();
        if (file.type.startsWith('image/')) {
            let reader = new FileReader();
            reader.onload = e => {
                $newPreview.append(`
                    <a href="${e.target.result}" data-lightbox="new-data-${rowIdx}">
                        <img src="${e.target.result}" 
                            style="width:50px;height:50px;object-fit:cover;border-radius:4px;
                                   border:2px solid var(--success);">
                    </a>`);
            };
            reader.readAsDataURL(file);
        } else {
            let icon  = iconMap[ext]  ?? 'fa-file';
            let color = colorMap[ext] ?? '#9ca3af';
            $newPreview.append(`
                <div style="width:50px;height:50px;border:2px solid var(--success);border-radius:4px;
                            background:#f9fafb;display:flex;flex-direction:column;
                            align-items:center;justify-content:center;gap:2px;">
                    <i class="fa-solid ${icon}" style="font-size:18px;color:${color};"></i>
                    <span style="font-size:8px;color:#9ca3af;">${ext.toUpperCase()}</span>
                </div>`);
        }
    });
});

let dataUom      = <?php echo json_encode($listuom, 15, 512) ?>;
let dataCurrency = <?php echo json_encode($listcurrency, 15, 512) ?>;

/* ── newRow ── */
function newRow() {
    let $targetTbody;
    if (currentMode === 'edit') {
        $targetTbody = $('#tampilSection #tabel1 > tbody');
    } else {
        $targetTbody = $('#tableInputSection #tabel1 > tbody');
    }

    // let rowCount = $('#tabel1 tbody tr').length + 1;
    let rowCount = $targetTbody.find('tr').length + 1;
    let opts = '', opts2 = '';
    dataUom.forEach(v      => opts  += `<option value="${v.ID}">${v.SW}</option>`);
    dataCurrency.forEach(v => opts2 += `<option value="${v.ID}">${v.SW}</option>`);
    let supplierColumn = '';

    if (window.userLevel == "Superuser") {
        supplierColumn = `
            <td class="m-0 p-1 align-middle">
                <input type="text" class="form-control form-control-sm text-center supplier" name="supplier[]" id="supplier_${rowCount}" value="" disabled>
            </td>
        `;
    }

    let row = `
    <tr class="baris" id="baris_${rowCount}">
        <td class="m-0 p-1 text-center align-middle">
            <input type="text" class="form-control form-control-sm text-center no" name="no[]" readonly value="${rowCount}" style="width:40px;">
        </td>
        <td class="m-0 p-1 align-middle">
            <input class="form-control form-control-sm gambar" name="gambar[]" type="file" id="gambar_${rowCount}" accept="image/*">
            <div class="d-flex flex-wrap gap-1 mt-1 justify-content-center d-none" id="preview_gambar_${rowCount}"></div>
        </td>
        <td class="m-0 p-1 align-middle">
            <input class="form-control form-control-sm gambar_chinese" name="gambar_chinese[]" type="file" id="gambar_chinese_${rowCount}" accept="image/*" disabled>
        </td>
        <td class="m-0 p-1 align-middle">
            <input type="text" class="form-control form-control-sm text-center product_name" name="product_name[]" id="product_name_${rowCount}" value="">
        </td>
        <td class="m-0 p-1 align-middle">
            <input type="text" class="form-control form-control-sm text-center product_chinese_name" name="product_chinese_name[]" id="product_chinese_name_${rowCount}" value="" disabled>
        </td>
        <td class="m-0 p-1 align-middle">
            <input type="number" class="form-control form-control-sm text-center qty" name="qty[]" id="qty_${rowCount}" value="">
        </td>
        <td class="m-0 p-1 align-middle">
            <select id="unit_${rowCount}" class="selectpicker w-100 unit" name="unit[]" data-container="body" data-style="btn-default" data-live-search="true">
                <option value=""></option>${opts}
            </select>
        </td>
        <td class="m-0 p-1 align-middle">
            <select id="currency_${rowCount}" class="selectpicker w-100 currency" name="currency[]" data-container="body" data-style="btn-default" data-live-search="true" disabled>
                <option value=""></option>${opts2}
            </select>
        </td>
        <td class="m-0 p-1 align-middle">
            <input type="text" class="form-control form-control-sm text-center price" name="price[]" id="price_${rowCount}" value="" disabled>
        </td>

        ${supplierColumn}

        <td class="m-0 p-1 align-middle">
            <input type="text" class="form-control form-control-sm text-center note" name="note[]" id="note_${rowCount}" value="">
        </td>
        <td class="m-0 p-1 align-middle">
            <input class="form-control form-control-sm data" name="data[]" type="file" id="data_${rowCount}" multiple>
            <div class="d-flex flex-wrap gap-1 mt-1 justify-content-center d-none" id="preview_data_${rowCount}"></div>
        </td>
        <td class="m-0 p-1 align-middle">
            <input class="form-control form-control-sm data_chinese" name="data_chinese[]" type="file" id="data_chinese_${rowCount}" multiple disabled>
        </td>
        <td class="m-0 p-1 text-center align-middle" style="min-width:60px;">
            <button type="button" class="btn btn-danger delete" style="border-radius:6px;padding:.35rem .6rem;font-size:.75rem;">
                <i class="fa-solid fa-trash"></i>
            </button>
        </td>
    </tr>`;

    // $("#tabel1 > tbody").append(row);
    $targetTbody.append(row);
    $(`#unit_${rowCount}`).selectpicker();
    $(`#currency_${rowCount}`).selectpicker();
}

/* ══════════════════════════════════════════
   MODE: ADD (Baru)
══════════════════════════════════════════ */
function klikBaru() {
    currentMode = 'add';

    // Show input table, hide show table
    $('#tableInputSection').removeClass('d-none');
    $('#tampilSection').addClass('d-none');
    $('#assignSection').addClass('d-none');

    // Buttons
    setButtons({ btnBatal: true, btnSimpan: true, btnUbah: false, btnPosting: false, btnCetak: false, btnAddRow: true });

    // Enable fields
    $('#tanggal').prop('disabled', false);
    $('#catatan').prop('disabled', false);
    $('#btnAddRow').prop('disabled', false);

    // Reset fields
    let today = new Date();
    $('#id_purchaseinquiry').val('');
    $('#status').val('');
    $('#tanggal').val(`${today.getFullYear()}-${String(today.getMonth()+1).padStart(2,'0')}-${String(today.getDate()).padStart(2,'0')}`);
    $('#catatan').val('');
    $('#action').val('simpan');

    // Clear table and add one row
    $("#tabel1 tbody").empty();
    newRow();
}

/* ══════════════════════════════════════════
   MODE: VIEW (Lihat)
══════════════════════════════════════════ */
function klikLihat() {
    let idcari = $('#idcari').val();
    if (!idcari) return Swal.fire({ icon:'error', title:<?php echo json_encode(__('messages.title_oops'), 15, 512) ?>, text:<?php echo json_encode(__('messages.id_cannot_be_null'), 15, 512) ?> });

    $.ajax({
        type:'GET', url:'/Buying/PurchaseInquiry/show', data:{ idcari }, dataType:'JSON',
        beforeSend: () => showBlockUI(),
        complete:   () => hideBlockUI(),
        success(res) {
            currentMode = 'view';

            // Show show-table, hide input-table
            $('#tableInputSection').addClass('d-none');
            $('#tampilSection').removeClass('d-none');

            let h = res.data.header;

            // Fill header
            $('#id_purchaseinquiry').val(h.SW);
            $('#tanggal').val(h.TransDate);
            $('#catatan').val(h.Remarks ?? '');
            $('#status').val(statusLabel(h.Status));

            // Render items from show.blade
            $('#tampil').html(res.data.html);

            // Cache bust: update src DAN href lightbox
            $('#tampil').find('img').each(function() {
                let src = $(this).attr('src');
                if (src) {
                    let busted = src.split('?')[0] + '?v=' + Date.now();
                    $(this).attr('src', busted);

                    // Update href parent <a> jika ada (untuk lightbox)
                    let $a = $(this).closest('a[data-lightbox]');
                    if ($a.length) {
                        let href = ($a.attr('href') ?? '').split('?')[0];
                        $a.attr('href', href + '?v=' + Date.now());
                    }
                }
            });

            $('.unit').selectpicker();
            $('.currency').selectpicker();

            // Buttons based on status
            // let isFinal = (h.Status === 'Sent' || h.Status === 'Rejected');
            let isFinal = (h.Status != 'Draft');
            let hasDataFinal = !!res.data.dataFinal;
            setButtons({
                btnBatal: true,
                btnSimpan: false,
                btnUbah: !isFinal,
                btnPosting: !isFinal,
                btnCetak: true,
                btnCetakFinal: hasDataFinal,
                btnAddRow: false
            });

            // Assign To: tampil saat dokumen sudah submit; muat assignment (avatar + tooltip)
            if (isFinal) {
                $('#assignSection').removeClass('d-none');
                loadAssignments($('#idcari').val());
            } else {
                $('#assignSection').addClass('d-none');
            }

            if (res.data.dataFinal) {
                dataFinalId = res.data.dataFinal.idRPIFinal;  // atau field ID yang sesuai
            }

            // Read-only everything
            $("input[name='product_name[]'],input[name='product_chinese_name[]'],input[name='qty[]'],input[name='note[]']").prop('readonly', true);
            $('.delete').attr('disabled', true);
            $('.unit,.currency').attr('disabled', true).selectpicker('destroy').selectpicker();
            $('#tanggal,#catatan').prop('disabled', true);

            autoResizeAllInputs();
        },
        error(xhr) { Swal.fire({ icon:'error', title:<?php echo json_encode(__('messages.title_oops'), 15, 512) ?>, text: xhr?.responseJSON?.message ?? <?php echo json_encode(__('messages.server_error'), 15, 512) ?> }); }
    });
}

/* ══════════════════════════════════════════
   MODE: EDIT (Ubah)
══════════════════════════════════════════ */
function klikUbah() {
    currentMode = 'edit';
    $('#action').val('update');

    // Switch back to input table, hide show table
    // But we need to keep the show data — so we copy from tampil to tabel1
    // Actually the show.blade already renders into #tampil with the same #tabel1 and #form1
    // So we just show tampilSection (which has the data) and enable editing
    $('#tampilSection').removeClass('d-none');
    $('#tableInputSection').addClass('d-none');

    // Buttons
    setButtons({ btnBatal: true, btnSimpan: true, btnUbah: false, btnPosting: false, btnCetak: false, btnAddRow: true });

    // Enable fields
    $('#tanggal,#catatan').prop('disabled', false);
    $('#btnAddRow').prop('disabled', false);
    $('#newrow').prop('disabled', false);

    // Make photo cells editable
    // let rowIndex = 1;
    // $('#tampilSection #tabel1 tbody tr').each(function() {
    //     let $td = $(this).find('.photo-cell');
    //     if ($td.length === 0) return;
    //     let existingPhoto = $td.find('input[name="existing_photo[]"]').val() ?? '';
    //     $td.html(`
    //         <input class="form-control form-control-sm gambar" name="gambar[]" type="file" id="gambar_${rowIndex}" accept="image/*">
    //         <div class="d-flex flex-wrap gap-1 mt-1 justify-content-center d-none" id="preview_gambar_${rowIndex}"></div>
    //         <input type="hidden" name="existing_photo[]" value="${existingPhoto}">`);
    //     rowIndex++;
    // });

    // Make photo cells editable
    let rowIndex = 1;
    $('#tampilSection #tabel1 tbody tr').each(function() {
        let $td = $(this).find('.photo-cell');
        if ($td.length === 0) return;

        let existingPhoto = $td.find('input[name="existing_photo[]"]').val() ?? '';
        let existingImgSrc = ($td.find('img').attr('src') ?? '').split('?')[0];

        // Build preview gambar lama
        let oldPreviewHtml = '';
        if (existingPhoto) {
            oldPreviewHtml = `
                <div id="preview_old_${rowIndex}" class="text-center mb-1">
                    <div style="font-size:.68rem;color:var(--muted);margin-bottom:2px;">
                        <i class="fa-solid fa-image" style="color:var(--muted);"></i> <?php echo e(__('labels.current_photo')); ?>

                    </div>
                    <a href="${existingImgSrc}?v=${Date.now()}" data-lightbox="img-old-${rowIndex}">
                        <img src="${existingImgSrc}?v=${Date.now()}" 
                            style="max-width:90px;max-height:90px;border-radius:6px;
                                border:1px solid var(--border);"
                            onerror="this.src='/assets/images/no-photos.jpg'">
                    </a>
                </div>`;
        } else {
            oldPreviewHtml = `<div id="preview_old_${rowIndex}"></div>`;
        }

        $td.html(`
            ${oldPreviewHtml}
            <div style="font-size:.68rem;color:var(--muted);margin:.25rem 0 .2rem;text-align:center;">
                <?php echo e(__('labels.upload_new_photo')); ?>

            </div>
            <input class="form-control form-control-sm gambar" name="gambar[]" type="file" 
                id="gambar_${rowIndex}" accept="image/*">
            <div class="d-flex flex-wrap gap-1 mt-1 justify-content-center d-none" 
                id="preview_gambar_${rowIndex}"></div>
            <input type="hidden" name="existing_photo[]" value="${existingPhoto}">`);

        rowIndex++;
    });  

    // Make data cells editable
    // $('#tampilSection #tabel1 tbody tr').each(function() {
    //     let $td = $(this).find('.data-cell');
    //     if ($td.length === 0) return;
    //     let existingJson = $td.find('input[name="existing_data_json[]"]').val() ?? '';
    //     let rowIdx = $(this).index();
    //     $td.html(`
    //         <input class="form-control form-control-sm data" name="data[]" type="file" id="data_${rowIdx}" multiple>
    //         <input type="hidden" name="existing_data_json[]" value='${existingJson}'>
    //         <div class="d-flex flex-wrap gap-1 mt-1 justify-content-center d-none" id="preview_data_${rowIdx}"></div>`);
    // });

    // Make data cells editable
    let dataRowIndex = 1;
    $('#tampilSection #tabel1 tbody tr').each(function() {
        let $td = $(this).find('.data-cell');
        if ($td.length === 0) return;

        let existingJson = $td.find('input[name="existing_data_json[]"]').val() ?? '';
        let existingFiles = [];
        try { existingFiles = JSON.parse(existingJson) || []; } catch(e) { existingFiles = []; }

        // Build preview attachment lama
        let iconMap  = { pdf:'fa-file-pdf', doc:'fa-file-word', docx:'fa-file-word', xls:'fa-file-excel', xlsx:'fa-file-excel', zip:'fa-file-zipper', rar:'fa-file-zipper' };
        let colorMap = { pdf:'#ef4444', doc:'#3b82f6', docx:'#3b82f6', xls:'#10b981', xlsx:'#10b981' };
        let imageExts = ['jpg','jpeg','png','gif','webp'];

        let oldFilesHtml = '';
        if (existingFiles.length > 0) {
            let filesHtml = existingFiles.map(file => {
                let ext = file.split('.').pop().toLowerCase();
                if (imageExts.includes(ext)) {
                    let url = `/upload/PurchaseInquiry/Data/${file}`;
                    return `<a href="${url}" data-lightbox="old-data-${dataRowIndex}">
                        <img src="${url}?v=${Date.now()}" 
                            style="width:50px;height:50px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;"
                            onerror="this.src='/assets/images/no-photos.jpg'">
                    </a>`;
                } else {
                    let url = `/upload/PurchaseInquiry/Data/${file}`;
                    let icon  = iconMap[ext]  ?? 'fa-file';
                    let color = colorMap[ext] ?? '#9ca3af';
                    return `<a href="${url}" target="_blank" download style="text-decoration:none;">
                        <div style="width:50px;height:50px;border:1px solid #dee2e6;border-radius:4px;
                                    background:#f8f9fa;display:flex;flex-direction:column;
                                    align-items:center;justify-content:center;gap:2px;">
                            <i class="fa-solid ${icon}" style="font-size:18px;color:${color};"></i>
                            <span style="font-size:8px;color:#6c757d;">${ext.toUpperCase()}</span>
                        </div>
                    </a>`;
                }
            }).join('');

            oldFilesHtml = `
                <div id="preview_old_data_${dataRowIndex}" class="mb-1">
                    <div style="font-size:.68rem;color:var(--muted);margin-bottom:3px;">
                        <i class="fa-solid fa-paperclip"></i> <?php echo e(__('labels.current_attachments')); ?>

                    </div>
                    <div class="d-flex flex-wrap gap-1 mt-1 justify-content-center">${filesHtml}</div>
                </div>`;
        } else {
            oldFilesHtml = `<div id="preview_old_data_${dataRowIndex}"></div>`;
        }

        $td.html(`
            ${oldFilesHtml}
            <div style="font-size:.68rem;color:var(--muted);margin:.25rem 0 .2rem;">
                <?php echo e(__('labels.upload_new_attachments')); ?>

            </div>
            <input class="form-control form-control-sm data" name="data[]" type="file" 
                id="data_${dataRowIndex}" multiple>
            <input type="hidden" name="existing_data_json[]" value='${existingJson}'>
            <div class="d-flex flex-wrap gap-1 mt-1 justify-content-center d-none" id="preview_data_${dataRowIndex}"></div>`);

        dataRowIndex++;
    });

    // Enable editable fields
    $('.delete').removeAttr('disabled');
    $('.unit').removeAttr('disabled').selectpicker('destroy').selectpicker();
    $("input[name='product_name[]'],input[name='qty[]'],input[name='note[]']").prop('readonly', false);
}

/* ══════════════════════════════════════════
   klikBatal — back to index
══════════════════════════════════════════ */
function klikBatal() {
    showIndex();
}

/* ── Delete row ── */
$(document).on('click', '.delete', function() {
    if ($(this).attr('disabled')) return;
    $(this).closest('tr').remove();
    $("#tabel1 tbody tr").each((i, el) => {
        let n = i + 1;
        el.id = `baris_${n}`;
        $(el).find('.no').val(n);
    });
});

/* ── Keyboard navigation ── */
// $(document).on('keydown', '#tabel1 input, #tabel1 select', function(e) {
//     if (![9,13,37,38,39,40].includes(e.which)) return;
//     if (currentMode === 'view') return; // no navigation in view mode

//     let row     = $(this).closest('tr').index();
//     let col     = $(this).closest('td').index();
//     let lastRow = $('#tabel1 tbody tr:last-child').index();
//     let lastCol = $(this).closest('tr').find('td').length - 2;

//     if ([9,13,39].includes(e.which)) {
//         e.preventDefault();
//         if (col >= lastCol) {
//             if (row === lastRow) newRow();
//             $('#tabel1 tbody tr').eq(row+1).find('td').eq(1).find('input,select').focus();
//         } else {
//             $('#tabel1 tbody tr').eq(row).find('td').eq(col+1).find('input,select').focus();
//         }
//     } else if (e.which === 37) {
//         e.preventDefault();
//         if (col <= 1) { row--; col = lastCol+1; }
//         $('#tabel1 tbody tr').eq(row).find('td').eq(col-1).find('input,select').focus();
//     } else if (e.which === 38) {
//         e.preventDefault();
//         if (row > 0) $('#tabel1 tbody tr').eq(row-1).find('td').eq(col).find('input,select').focus();
//     } else if (e.which === 40) {
//         e.preventDefault();
//         if (row === lastRow) {
//             newRow();
//         }
//         $('#tabel1 tbody tr').eq(row+1).find('td').eq(col).find('input,select').focus();
//     }
// });

/* ══════════════════════════════════════════
   klikSimpan
══════════════════════════════════════════ */
function klikSimpan() {
    let action = $('#action').val();
    let reqUrl = action === 'update' ? '/Buying/PurchaseInquiry/update' : '/Buying/PurchaseInquiry/save';

    if (!$('#tanggal').val()) {
        return Swal.fire({ icon:'error', title:<?php echo json_encode(__('messages.title_oops'), 15, 512) ?>, text:<?php echo json_encode(__('messages.date_cannot_be_empty'), 15, 512) ?> });
    }

    // Validate: find the correct form (could be in tableInputSection or tampilSection)
    let $activeForm = currentMode === 'edit' ? $('#tampilSection form#form1') : $('#tableInputSection form#form1');
    if (!$activeForm.length) {
        $activeForm = $('form#form1').first();
    }

    let emptyName = $activeForm.find('[name="product_name[]"]').filter(function() { return !$(this).val(); }).length;
    let emptyQty  = $activeForm.find('[name="qty[]"]').filter(function() { return !$(this).val() || $(this).val()==0; }).length;
    let emptyUnit = $activeForm.find('[name="unit[]"]').filter(function() { return !$(this).val(); }).length;

    if (emptyName || emptyQty || emptyUnit) {
        return Swal.fire({ icon:'error', title:<?php echo json_encode(__('messages.title_oops'), 15, 512) ?>, text:<?php echo json_encode(__('messages.items_incomplete'), 15, 512) ?> });
    }

    let formData = new FormData($activeForm[0]);
    formData.delete('gambar[]');
    formData.delete('data[]');
    formData.append('tanggal', $('#tanggal').val());
    formData.append('catatan', $('#catatan').val());
    formData.append('id_purchaseinquiry', $('#id_purchaseinquiry').val());

    $activeForm.find("input[name='gambar[]']").each(function(i) {
        if (this.files.length && this.files[0].size) formData.append(`gambar[${i}]`, this.files[0]);
    });
    $activeForm.find("input[name='data[]']").each(function(i) {
        Array.from(this.files).forEach((f,j) => formData.append(`data_files[${i}][]`, f));
    });

    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
    $.ajax({
        type: 'POST', url: reqUrl, data: formData,
        processData: false, contentType: false,
        beforeSend: () => showBlockUI(),
        complete:   () => hideBlockUI(),
        success(res) {
            $('#idcari').val(res.data.id_purchaseinquiry);
            Swal.fire({ icon:'success', title:<?php echo json_encode(__('messages.title_success'), 15, 512) ?>, text: res.message })
            .then(r => { if (r.isConfirmed) klikLihat(); });
        },
        error(xhr) { Swal.fire({ icon:'error', title:<?php echo json_encode(__('messages.title_oops'), 15, 512) ?>, text: xhr.responseJSON?.message ?? <?php echo json_encode(__('messages.title_error'), 15, 512) ?> }); }
    });
}

/* ── klikCetak ── */
function klikCetak() {
    window.open(`/Buying/PurchaseInquiry/print?id=${$('#id_purchaseinquiry').val()}`, '_blank');
}

/* ── klikPosting ── */
function klikPosting() {
    let id = $('#id_purchaseinquiry').val();
    if (!id) return Swal.fire({ icon:'error', title:<?php echo json_encode(__('messages.title_oops'), 15, 512) ?>, text:<?php echo json_encode(__('messages.data_not_found'), 15, 512) ?> });

    Swal.fire({
        title: <?php echo json_encode(__('messages.confirm_submit_pi'), 15, 512) ?>,
        html:
            '<input id="swal_email" class="form-control form-control-sm mb-2" type="text" placeholder="email1@example.com, email2@example.com">' +
            '<textarea id="swal_note" class="form-control form-control-sm" rows="2" placeholder="' + <?php echo json_encode(__('labels.assign_note_ph'), 15, 512) ?> + '"></textarea>',
        showCancelButton: true,
        confirmButtonText: <?php echo json_encode(__('messages.confirm_submit_send_email'), 15, 512) ?>,
        cancelButtonText: <?php echo json_encode(__('labels.cancel'), 15, 512) ?>,
        confirmButtonColor: '#6366f1',
        cancelButtonColor: '#6b7280',
        buttonsStyling: false,

        customClass: {
            confirmButton: 'btn btn-success',
            cancelButton: 'btn btn-outline-secondary me-2'
        },
        preConfirm: () => {
            let email = (document.getElementById('swal_email') || {}).value || '';
            let note  = (document.getElementById('swal_note')  || {}).value || '';
            return { email, note };
        }
    }).then(result => {
        if (!result.isConfirmed) return;
        $.ajax({
            type:'POST', url:'/Buying/PurchaseInquiry/submit',
            data: {
                id_purchaseinquiry:id,
                email_tujuan:result.value.email.trim(),
                assign_note:result.value.note.trim(),
                _token:$('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: () => showBlockUI(),
            complete:   () => hideBlockUI(),
            success(res) { Swal.fire({ icon:'success', title:<?php echo json_encode(__('messages.title_success'), 15, 512) ?>, text:res.message }).then(() => klikLihat()); },
            error(xhr)   { Swal.fire({ icon:'error', title:<?php echo json_encode(__('messages.title_oops'), 15, 512) ?>, text:xhr.responseJSON?.message }); }
        });
    });
}

/* ── klikActivity: tampilkan riwayat email + assignment (email yang ditugaskan) ── */
function klikActivity() {
    let id = $('#idcari').val();
    if (!id) return Swal.fire({ icon:'error', title:<?php echo json_encode(__('messages.title_oops'), 15, 512) ?>, text:<?php echo json_encode(__('messages.data_not_found'), 15, 512) ?> });

    $.ajax({
        type:'GET', url:'/Buying/PurchaseInquiry/activity', data:{ id_purchaseinquiry:id }, dataType:'JSON',
        beforeSend: () => showBlockUI(),
        complete:   () => hideBlockUI(),
        success(res) {
            let emails      = (res.data && res.data.emails)      || [];
            let assignments = (res.data && res.data.assignments) || [];

            let esc = s => $('<div>').text(s == null ? '' : s).html();

            let assignRows = assignments.length
                ? assignments.map(a => {
                    let badge = a.Status === 'Closed'
                        ? '<span class="badge bg-secondary">Closed</span>'
                        : '<span class="badge bg-warning text-dark">Open</span>';
                    let btn = a.Status === 'Closed'
                        ? '<button class="btn btn-sm btn-outline-success py-0" onclick="toggleAssignment('+a.ID+',\'Open\')">'+<?php echo json_encode(__('labels.reopen'), 15, 512) ?>+'</button>'
                        : '<button class="btn btn-sm btn-outline-secondary py-0" onclick="toggleAssignment('+a.ID+',\'Closed\')">'+<?php echo json_encode(__('labels.close'), 15, 512) ?>+'</button>';
                    return '<tr><td>'+esc(a.AssignedEmail)+'</td><td>'+esc(a.AssignedBy)+'</td><td>'+esc(a.Description)+'</td><td class="text-center">'+badge+'</td><td class="text-center">'+btn+'</td></tr>';
                }).join('')
                : '<tr><td colspan="5" class="text-center text-muted">-</td></tr>';

            let emailRows = emails.length
                ? emails.map(e => {
                    let badge = e.Status === 'Failed'
                        ? '<span class="badge bg-danger">Failed</span>'
                        : '<span class="badge bg-success">Sent</span>';
                    return '<tr><td>'+esc(e.Recipient)+'</td><td class="text-center">'+badge+'</td><td>'+esc(e.SentBy)+'</td><td>'+esc(e.created_at)+'</td></tr>';
                }).join('')
                : '<tr><td colspan="4" class="text-center text-muted">-</td></tr>';

            Swal.fire({
                title: <?php echo json_encode(__('labels.email_activity'), 15, 512) ?>,
                width: 760,
                html:
                    '<div class="text-start">' +
                        '<h6 class="mt-1 mb-1">'+<?php echo json_encode(__('labels.assigned_emails'), 15, 512) ?>+'</h6>' +
                        '<div class="table-responsive"><table class="table table-sm table-bordered mb-3"><thead><tr>' +
                            '<th>Email</th><th>'+<?php echo json_encode(__('labels.assigned_by'), 15, 512) ?>+'</th><th>'+<?php echo json_encode(__('labels.note'), 15, 512) ?>+'</th><th class="text-center">Status</th><th class="text-center">'+<?php echo json_encode(__('labels.action'), 15, 512) ?>+'</th>' +
                        '</tr></thead><tbody>'+assignRows+'</tbody></table></div>' +
                        '<h6 class="mb-1">'+<?php echo json_encode(__('labels.email_history'), 15, 512) ?>+'</h6>' +
                        '<div class="table-responsive"><table class="table table-sm table-bordered mb-0"><thead><tr>' +
                            '<th>Email</th><th class="text-center">Status</th><th>'+<?php echo json_encode(__('labels.sent_by'), 15, 512) ?>+'</th><th>'+<?php echo json_encode(__('labels.date'), 15, 512) ?>+'</th>' +
                        '</tr></thead><tbody>'+emailRows+'</tbody></table></div>' +
                    '</div>',
                confirmButtonText: <?php echo json_encode(__('labels.close'), 15, 512) ?>,
                buttonsStyling: false,
                customClass: { confirmButton: 'btn btn-outline-secondary' }
            });
        },
        error(xhr) { Swal.fire({ icon:'error', title:<?php echo json_encode(__('messages.title_oops'), 15, 512) ?>, text:xhr.responseJSON?.message }); }
    });
}

/* ── Tutup / buka kembali assignment, lalu refresh modal aktivitas ── */
function toggleAssignment(assignId, status) {
    $.ajax({
        type:'POST', url:'/Buying/PurchaseInquiry/assignment-status',
        data: { assignment_id:assignId, status, _token:$('meta[name="csrf-token"]').attr('content') },
        success() { klikActivity(); },
        error(xhr) { Swal.fire({ icon:'error', title:<?php echo json_encode(__('messages.title_oops'), 15, 512) ?>, text:xhr.responseJSON?.message }); }
    });
}

/* ══════════════════════════════════════════
   Assign To (gaya ERPNext): widget avatar + modal tambah email realtime
══════════════════════════════════════════ */
let currentAssignments = [];
let currentEmailLogs   = [];

const ASSIGN_COLORS = ['#f59e0b','#10b981','#6366f1','#ef4444','#0ea5e9','#8b5cf6','#ec4899','#14b8a6'];

/* Status email terakhir untuk sebuah alamat (dari email_logs). */
function emailStatusFor(email){
    let lc = (email||'').toLowerCase();
    let log = currentEmailLogs.find(e => (e.Recipient||'').toLowerCase() === lc);
    return log ? log.Status : null; // 'Sent' | 'Failed' | null
}
function assignColor(s){ let h=0; for(let i=0;i<(s||'').length;i++) h=(h*31+s.charCodeAt(i))>>>0; return ASSIGN_COLORS[h % ASSIGN_COLORS.length]; }
function assignInitials(email){
    let name=(email||'').split('@')[0].replace(/[._\-]+/g,' ').trim();
    let parts=name.split(' ').filter(Boolean);
    if(parts.length>=2) return (parts[0][0]+parts[1][0]);
    return (name.substring(0,2) || '?');
}

/* Muat daftar assignment lalu render widget (dan modal kalau terbuka). */
function loadAssignments(id){
    if(!id) return;
    $.ajax({
        type:'GET', url:'/Buying/PurchaseInquiry/activity', data:{ id_purchaseinquiry:id }, dataType:'JSON',
        success(res){
            currentAssignments = (res.data && res.data.assignments) || [];
            currentEmailLogs   = (res.data && res.data.emails) || [];
            renderAssignWidget();
            if(!$('#assignModal').hasClass('d-none')) renderAssignList();
        }
    });
}

/* Render avatar di widget + tooltip hover (daftar email tanpa harus klik). */
function renderAssignWidget(){
    let open = currentAssignments.filter(a => a.Status !== 'Closed');
    let $box = $('#assignAvatars').empty().attr('data-empty', <?php echo json_encode(__('labels.no_assignee'), 15, 512) ?>);
    let tip = [];
    open.forEach(a => {
        tip.push(a.AssignedEmail);
        $box.append(
            $('<div class="assign-avatar"></div>')
                .css('background', assignColor(a.AssignedEmail))
                .text(assignInitials(a.AssignedEmail))
                .attr('title', a.AssignedEmail)
        );
    });
    $box.attr('title', tip.join('\n'));
}

function openAssignModal(){
    renderAssignList();
    $('#assignEmailInput').val('');
    $('#assignModal').removeClass('d-none');
    setTimeout(() => $('#assignEmailInput').trigger('focus'), 50);
}
function closeAssignModal(){ $('#assignModal').addClass('d-none'); }

function renderAssignList(){
    let $list = $('#assignList').empty();
    if(!currentAssignments.length){
        $list.html('<div class="assign-empty">'+<?php echo json_encode(__('labels.no_assignee'), 15, 512) ?>+'</div>');
        return;
    }
    let esc = s => $('<div>').text(s==null?'':s).html();
    currentAssignments.forEach(a => {
        let closed = a.Status === 'Closed';
        let $row = $('<div class="assign-row"></div>').toggleClass('is-closed', closed);
        $row.append($('<div class="assign-avatar"></div>').css('background', assignColor(a.AssignedEmail)).text(assignInitials(a.AssignedEmail)));
        $row.append(`<div class="assign-row-info">
                <div class="assign-row-email">`+esc(a.AssignedEmail)+`</div>
            </div>`);
        // $row.append('<div class="assign-row-info"><div class="assign-row-email">'+esc(a.AssignedEmail)+'</div><div class="assign-row-meta">'+esc(a.AssignedBy||'')+'</div></div>');
        // Penanda status email (Sent / Failed / belum dikirim)
        let st = emailStatusFor(a.AssignedEmail);
        let mailBadge = st === 'Sent'
            ? '<span class="assign-mail-badge sent" title="'+<?php echo json_encode(__('labels.email_sent_label'), 15, 512) ?>+'"><i class="fa-solid fa-circle-check"></i></span>'
            : (st === 'Failed'
                ? '<span class="assign-mail-badge failed" title="'+<?php echo json_encode(__('labels.email_failed_label'), 15, 512) ?>+'"><i class="fa-solid fa-circle-xmark"></i></span>'
                : '<span class="assign-mail-badge none" title="'+<?php echo json_encode(__('labels.email_not_sent_label'), 15, 512) ?>+'"><i class="fa-regular fa-circle"></i></span>');
        $row.append(mailBadge);
        // let btn = closed
        //     ? '<button class="assign-row-remove" title="'+<?php echo json_encode(__('labels.reopen'), 15, 512) ?>+'" onclick="reopenAssign('+a.ID+')"><i class="fa-solid fa-rotate-left"></i></button>'
        //     : '<button class="assign-row-remove" title="'+<?php echo json_encode(__('labels.remove'), 15, 512) ?>+'" onclick="removeAssign('+a.ID+')"><i class="fa-solid fa-xmark"></i></button>';
        // $row.append(btn);
        $list.append($row);
    });
}

/* Tambah email + opsional kirim email — update badge realtime tanpa refresh. */
function submitAssign(){
    let id = $('#idcari').val();
    let emails = ($('#assignEmailInput').val()||'').trim();
    if(!emails) return $('#assignEmailInput').trigger('focus');

    // Cegah dobel: buang email yang sudah di-assign (status Open) — kirim hanya yang baru.
    let openSet = currentAssignments.filter(a => a.Status !== 'Closed')
                                    .map(a => (a.AssignedEmail||'').toLowerCase());
    let fresh = emails.split(',').map(s => s.trim()).filter(Boolean)
                      .filter(e => !openSet.includes(e.toLowerCase()));
    if (fresh.length === 0) {
        return Swal.fire({ icon:'warning', title:<?php echo json_encode(__('messages.title_warning'), 15, 512) ?>, text:<?php echo json_encode(__('messages.email_already_assigned'), 15, 512) ?> });
    }
    emails = fresh.join(', ');

    let $btn = $('#assignSubmitBtn').prop('disabled', true);
    // Loading block di atas modal (baseZ > z-index modal) selama proses kirim email
    $('#assignModal .assign-modal').block({
        baseZ: 25000,
        message: '<div class="spinner-border text-primary" role="status"></div>',
        css: { backgroundColor: 'transparent', border: '0' },
        overlayCSS: { backgroundColor: '#fff', opacity: .6 }
    });
    $.ajax({
        type:'POST', url:'/Buying/PurchaseInquiry/assignment-add',
        data:{ id_purchaseinquiry:id, emails, _token:$('meta[name="csrf-token"]').attr('content') },
        success(res){
            let d = res.data || {};
            currentAssignments = d.assignments || currentAssignments;
            currentEmailLogs   = d.emails || currentEmailLogs;
            $('#assignEmailInput').val('');
            renderAssignWidget();
            renderAssignList();

            let esc = s => $('<div>').text(s==null?'':s).html();
            let failed = d.failed || [];
            if (failed.length) {
                // Sebagian / semua email GAGAL terkirim — tampilkan alasannya
                Swal.fire({
                    icon: 'warning',
                    title: <?php echo json_encode(__('messages.title_warning'), 15, 512) ?>,
                    html: esc(res.message)
                        + ((d.errors && d.errors.length)
                            ? '<hr class="my-2"><small class="text-danger" style="white-space:pre-line;text-align:left;display:block">'+esc(d.errors.join('\n'))+'</small>'
                            : '')
                });
            } else {
                Swal.fire({ icon:'success', title:<?php echo json_encode(__('messages.title_success'), 15, 512) ?>, text: res.message });
            }
        },
        error(xhr){ Swal.fire({ icon:'error', title:<?php echo json_encode(__('messages.title_oops'), 15, 512) ?>, text:xhr.responseJSON?.message ?? <?php echo json_encode(__('messages.server_error'), 15, 512) ?> }); },
        complete(){ $btn.prop('disabled', false); $('#assignModal .assign-modal').unblock(); }
    });
}

// function removeAssign(assignId){
//     $.ajax({
//         type:'POST', url:'/Buying/PurchaseInquiry/assignment-status',
//         data:{ assignment_id:assignId, status:'Closed', _token:$('meta[name="csrf-token"]').attr('content') },
//         success(){ loadAssignments($('#idcari').val()); }
//     });
// }
// function reopenAssign(assignId){
//     $.ajax({
//         type:'POST', url:'/Buying/PurchaseInquiry/assignment-status',
//         data:{ assignment_id:assignId, status:'Open', _token:$('meta[name="csrf-token"]').attr('content') },
//         success(){ loadAssignments($('#idcari').val()); }
//     });
// }

function klikPrintFinal() {
    window.open(`/Buying/RPIFinal/print?id_rpif=${dataFinalId}`, '_blank');
}

</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseInquiry/index.blade.php ENDPATH**/ ?>