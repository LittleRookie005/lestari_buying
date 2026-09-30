
<?php 
// $title = 'Purchase Information'; 
    $title = __('labels.purchase_information');
?>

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

    /* :root {
        --p: #f59e0b;
        --p-d: #d97706;
        --p-l: #fffbeb;
        --p-xl: #fef3c7;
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
    } */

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
    .so-wrap { padding: 1.5rem; }

    .so-toolbar {
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: .75rem; margin-bottom: 1rem;
    }
    .so-left, .so-right { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }

    .so-search-wrap {
        display: flex; align-items: center; gap: .5rem;
        background: var(--card); border: 1px solid var(--border);
        border-radius: 8px; padding: .3rem .75rem; box-shadow: var(--shadow);
    }
    .so-search-wrap i { color: var(--muted); font-size: .85rem; }
    .so-search {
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

    .so-table-wrap {
        background: var(--card); border: 1px solid var(--border);
        border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow);
    }
    .so-table-wrap table { width: 100%; border-collapse: collapse; font-size: .8125rem; }
    .so-table-wrap thead tr { background: var(--bg); border-bottom: 1px solid var(--border); }
    .so-table-wrap thead th {
        padding: .625rem 1rem; font-size: .65rem; font-weight: 700;
        color: var(--muted); text-transform: uppercase; letter-spacing: .6px; white-space: nowrap;
    }
    .so-table-wrap tbody tr {
        border-bottom: 1px solid var(--border); transition: background .1s; cursor: pointer;
    }
    .so-table-wrap tbody tr:last-child { border-bottom: none; }
    .so-table-wrap tbody tr:hover { background: var(--p-l); }
    .so-table-wrap tbody td { padding: .75rem 1rem; vertical-align: middle; color: var(--text); }

    .badge-null     { background: #f3f4f6; color: #6b7280; padding: 3px 10px; border-radius: 20px; font-size: .7rem; font-weight: 700; }
    .badge-draft    { background: #fef3c7; color: #92400e; padding: 3px 10px; border-radius: 20px; font-size: .7rem; font-weight: 700; }
    .badge-sent     { background: #dbeafe; color: #1e40af; padding: 3px 10px; border-radius: 20px; font-size: .7rem; font-weight: 700; }
    .badge-rejected { background: #fee2e2; color: #991b1b; padding: 3px 10px; border-radius: 20px; font-size: .7rem; font-weight: 700; }

    .so-code { font-size: .72rem; color: var(--p-d); background: var(--p-xl); padding: 2px 9px; border-radius: 5px; font-weight: 700; }
    .so-remarks-text { font-size: .78rem; color: var(--muted); max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .so-date { font-size: .78rem; color: var(--muted); }

    .btn-proses {
        display: inline-flex; align-items: center; gap: .3rem;
        background: var(--p); border: 1.5px solid var(--border);
        border-radius: 7px; padding: .25rem .65rem;
        font-size: .73rem; font-weight: 600; 
        color: white;
        /* color: var(--muted); */
        cursor: pointer; transition: all .15s;
    }
    .btn-proses:hover { border-color: var(--p); color: var(--p); background: var(--p-l); }

    .empty-state { text-align: center; padding: 4rem 1rem; color: var(--muted); }
    .empty-state .empty-icon { font-size: 3rem; margin-bottom: 1rem; opacity: .4; }
    .empty-state p { font-size: .875rem; }

    #cardForm { border: none; border-radius: var(--radius); box-shadow: var(--shadow); }

    .po-ph { display:flex;align-items:center;justify-content:space-between;padding:.625rem 1.25rem;background:#fff;border-bottom:1px solid #dbdade;flex-wrap:wrap;gap:.5rem;border-radius:var(--radius) var(--radius) 0 0; }
    .po-ph-left { display:flex;align-items:center;gap:.5rem;flex-wrap:wrap; }
    .btn-vx { display:inline-flex;align-items:center;gap:.375rem;padding:.4rem .875rem;border-radius:6px;font-size:.8125rem;font-weight:600;cursor:pointer;border:none;white-space:nowrap;transition:background .15s; }
    .btn-vx-out { background:transparent;color:black;border:1px solid #dbdade;border-radius:6px;padding:.4rem .875rem;font-size:.8125rem;font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;white-space:nowrap;transition:all .15s; }
    .btn-vx-out:hover { border-color:#7367f0;color:#7367f0; }
    .btn-vx-save   { background:#28c76f;color:#fff; }
    .btn-vx-save:hover   { background:#22a85f; }
    .btn-vx-submit { background:#7367f0;color:#fff; }
    .btn-vx-submit:hover { background:#5e50ee;box-shadow:0 4px 12px rgba(146,64,14,.35); }

    .form-fields-wrap { padding: 1.25rem 1.5rem; }
    .field-group { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1rem; }
    @media (max-width: 768px) { .field-group { grid-template-columns: 1fr 1fr; } }
    @media (max-width: 480px) { .field-group { grid-template-columns: 1fr; } }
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

    .btn-addrow, .btn-delrow {
        width: 28px; height: 28px; padding: 0; line-height: 1;
        border-radius: 50%; font-size: 12px;
    }

    .photo-cell img { margin: 4px; }
    .photo-cell { padding: 4px !important; }

    /* Detail row group separator */
    #tabel1 tbody tr.baris + tr.baris:not([data-group]) {
        border-top: 3px solid var(--border);
    }
    /* Visual separator between different item groups */
    #tabel1 tbody tr.baris[data-group] + tr.baris[data-group] {
        border-top: 1px solid #e9ecef;
    }
    /* Thicker border between different groups */
    /* Thicker border between different item groups - handled via JS */

    /* File input cells - consistent padding */
    .photo-cell-chinese { padding: 6px !important; }
    .data-cell-chinese { padding: 6px !important; }

    /* File input consistent sizing */
    #tabel1 input[type="file"].gambarchinese,
    #tabel1 input[type="file"].data_chinese {
        font-size: .75rem !important;
        padding: .2rem .4rem !important;
        min-width: 140px;
    }

    /* Spacing between multiple detail rows in same group */
    #tabel1 .photo-cell-chinese .preview-container,
    #tabel1 .photo-cell-chinese .d-flex {
        margin-top: 4px;
    }

    /* Row group visual gap */
    #tabel1 tbody {
        border-collapse: separate;
    }

    /* ── Partial offer: toggle "Ikut / Lewati" per item & baris yang tidak ikut ── */
    #tabel1 td[data-col="no"] { padding: .35rem .4rem !important; min-width: 64px; }
    #tabel1 td[data-col="no"] .no { margin-bottom: .35rem; }
    .offer-toggle {
        display: inline-flex; flex-direction: column; align-items: center; gap: .2rem;
        cursor: pointer; user-select: none; margin: 0;
    }
    .offer-toggle input { position: absolute; opacity: 0; width: 0; height: 0; pointer-events: none; }
    .offer-toggle-track {
        position: relative; width: 34px; height: 18px; border-radius: 999px;
        background: #d1d5db; transition: background .15s;
        box-shadow: inset 0 1px 2px rgba(0,0,0,.08);
    }
    .offer-toggle-thumb {
        position: absolute; top: 2px; left: 2px; width: 14px; height: 14px; border-radius: 50%;
        background: #fff; box-shadow: 0 1px 2px rgba(0,0,0,.25); transition: transform .15s;
    }
    .offer-toggle input:checked ~ .offer-toggle-track { background: var(--success); }
    .offer-toggle input:checked ~ .offer-toggle-track .offer-toggle-thumb { transform: translateX(16px); }
    .offer-toggle input:focus-visible ~ .offer-toggle-track { outline: 2px solid var(--p); outline-offset: 2px; }
    .offer-toggle-text {
        font-size: .62rem; font-weight: 700; letter-spacing: .3px; text-transform: uppercase;
        color: var(--muted); line-height: 1;
    }
    .offer-toggle-text::after { content: attr(data-off); }
    .offer-toggle input:checked ~ .offer-toggle-text { color: var(--success); }
    .offer-toggle input:checked ~ .offer-toggle-text::after { content: attr(data-on); }

    /* Baris item yang dilewati: pudar + abu-abu, sel No. tetap jelas supaya toggle mudah dibaca */
    #tabel1 tbody tr.row-excluded td { opacity: .45; filter: grayscale(.6); }
    #tabel1 tbody tr.row-excluded td[data-col="no"] { opacity: 1; filter: none; }
    #tabel1 tbody tr.row-excluded td[data-col="no"] .no { text-decoration: line-through; color: var(--muted); }
    .badge-partial  { background: #ffedd5; color: #9a3412; padding: 3px 10px; border-radius: 20px; font-size: .7rem; font-weight: 700; }
    .so-seq { font-size: .65rem; color: var(--muted); margin-left: .35rem; }
    .so-items-info { font-size: .75rem; color: var(--muted); }
    .so-items-info strong { color: var(--text); }

    @media (max-width:640px) {
        .so-wrap { padding: 1rem; }
        .po-ph { padding-left:.875rem;padding-right:.875rem; }
        .table-section { padding-left:.875rem;padding-right:.875rem; }
        .form-fields-wrap { padding: 1rem .875rem; }
    }

    /* ── Assign To (gaya ERPNext) — sama persis Purchase Inquiry ── */
    .assign-bar { display: flex; align-items: center; gap: .4rem; padding: 0 .25rem; }
    .assign-inline-icon { color: #9ca3af; font-size: .85rem; }
    .assign-avatars { display: inline-flex; align-items: center; cursor: pointer; }
    .assign-avatars:empty::after { content: attr(data-empty); font-size: .78rem; color: #9ca3af; font-style: italic; }
    .assign-avatar {
        width: 30px; height: 30px; border-radius: 50%; margin-left: -8px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: .7rem; font-weight: 700; color: #fff; text-transform: uppercase;
        border: 2px solid #fff; box-shadow: 0 0 0 1px rgba(0,0,0,.06);
    }
    .assign-avatar:first-child { margin-left: 0; }
    .assign-add-btn {
        width: 30px; height: 30px; border-radius: 50%;
        border: 1.5px dashed #e5e7eb; background: #fff; color: #9ca3af;
        display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: .75rem; transition: all .15s;
    }
    .assign-add-btn:hover { border-color: #6366f1; color: #6366f1; background: #eef2ff; }

    .assign-modal-overlay {
        position: fixed; inset: 0; z-index: 20000;
        background: rgba(17,24,39,.55); display: flex; align-items: center; justify-content: center; padding: 1rem;
    }
    /* Pastikan SweetAlert tampil DI DEPAN modal assignment */
    .swal2-container { z-index: 30000 !important; }
    .assign-modal { background: #fff; width: 100%; max-width: 420px; border-radius: 12px; box-shadow: 0 20px 50px rgba(0,0,0,.3); overflow: hidden; animation: assignPop .15s ease; }
    @keyframes assignPop { from { transform: scale(.96); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    .assign-modal-head { display: flex; align-items: center; justify-content: space-between; padding: .85rem 1.1rem; border-bottom: 1px solid #e5e7eb; font-size: .95rem; font-weight: 700; color: #111827; }
    .assign-modal-close { border: none; background: transparent; color: #9ca3af; cursor: pointer; font-size: 1rem; }
    .assign-modal-close:hover { color: #111827; }
    .assign-modal-body { padding: 1.1rem; }
    .assign-modal-label { font-size: .72rem; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: .5px; margin-bottom: .35rem; display: block; }
    .assign-input-row { display: flex; gap: .5rem; }
    .assign-input { flex: 1; padding: .5rem .75rem; border: 1.5px solid #e5e7eb; border-radius: 8px; font-size: .85rem; color: #111827; }
    .assign-input:focus { outline: none; border-color: #6366f1; }
    .assign-input-add { padding: .5rem 1rem; border: none; border-radius: 8px; background: #6366f1; color: #fff; font-weight: 600; font-size: .82rem; cursor: pointer; }
    .assign-input-add:hover { background: #4f46e5; }
    .assign-input-add:disabled { opacity: .6; cursor: progress; }
    .assign-modal-note { display: flex; align-items: center; gap: .4rem; font-size: .73rem; color: #9ca3af; margin: .55rem 0 .25rem; }
    .assign-modal-note i { color: #6366f1; }
    .assign-list { margin-top: .5rem; max-height: 260px; overflow-y: auto; }
    .assign-row { display: flex; align-items: center; gap: .6rem; padding: .5rem .25rem; border-top: 1px solid #e5e7eb; }
    .assign-row:first-child { border-top: none; }
    .assign-row .assign-avatar { margin-left: 0; width: 32px; height: 32px; }
    .assign-row-info { flex: 1; min-width: 0; }
    .assign-row-email { font-size: .82rem; font-weight: 600; color: #111827; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .assign-row-meta { font-size: .68rem; color: #9ca3af; }
    .assign-row-remove { border: none; background: transparent; color: #9ca3af; cursor: pointer; font-size: .9rem; padding: .2rem .35rem; border-radius: 6px; }
    .assign-row-remove:hover { color: #ef4444; background: #fee2e2; }
    .assign-row.is-closed .assign-row-email { text-decoration: line-through; color: #9ca3af; }
    .assign-empty { text-align: center; color: #9ca3af; font-size: .8rem; padding: 1rem 0; font-style: italic; }
    .assign-mail-badge { font-size: .85rem; margin-right: .2rem; }
    .assign-mail-badge.sent   { color: #10b981; }
    .assign-mail-badge.failed { color: #ef4444; }
    .assign-mail-badge.none   { color: #9ca3af; }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('container'); ?>
<div class="row">
    <div class="col-md-12">

        
        <div class="card" id="cardIndex">
            <div class="so-wrap">
                <div class="so-toolbar">
                    <div class="so-left">
                        <div class="so-search-wrap">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            
                            <input type="text" class="so-search" id="searchInput" placeholder="<?php echo e(__('labels.ph_find_ref')); ?>" oninput="filterTable()">
                        </div>
                    </div>
                </div>

                <div class="filter-tabs">
                    <div class="filter-tab active" onclick="setFilter('all',this)"><?php echo e(__('labels.all')); ?></div>
                    <div class="filter-tab" onclick="setFilter('new',this)"><?php echo e(__('labels.badge_not_created')); ?></div>
                    <div class="filter-tab" onclick="setFilter('draft',this)"><?php echo e(__('labels.badge_draft')); ?></div>
                    <div class="filter-tab" onclick="setFilter('submitted',this)"><?php echo e(__('labels.badge_submitted')); ?></div>
                    <div class="filter-tab" onclick="setFilter('rejected',this)"><?php echo e(__('labels.badge_rejected')); ?></div>
                </div>
                

                <div class="so-table-wrap">
                    <div class="table-responsive">
                        <table id="soTable">
                            <thead>
                                <tr>
                                    <th><?php echo e(__('labels.no')); ?></th>
                                    <th><?php echo e(__('labels.ref_no')); ?></th>
                                    <th><?php echo e(__('labels.transdate_rpi')); ?></th>
                                    <th><?php echo e(__('labels.remarks')); ?></th>
                                    <th style="text-align:center;"><?php echo e(__('labels.item_count')); ?></th>
                                    <th style="text-align:center;"><?php echo e(__('labels.status_offer')); ?></th>
                                    <th style="text-align:center;"><?php echo e(__('labels.action')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $dataRFI; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $sts    = strtolower($item->Status ?? 'new');
                                    $isNew  = ($sts === '' || $sts === 'null' || $sts === 'new');
                                    // Baris SO yang sudah ada → buka by ID; baris "baru" → form SO baru untuk PI ini
                                    $onclick = $item->idSO ? "klikProses({$item->idSO}, null)" : "klikProses(null, '{$item->SW}')";
                                ?>
                                <tr data-sw="<?php echo e($item->SW); ?>"
                                    data-status="<?php echo e($isNew ? 'new' : $sts); ?>"
                                    data-search="<?php echo e(strtolower($item->Code.' '.($item->Remarks??'').' '.($item->SW??''))); ?>" onclick="<?php echo e($onclick); ?>">
                                    <td style="color:var(--muted);font-size:.75rem;font-weight:600;"><?php echo e($loop->iteration); ?></td>
                                    <td>
                                        <span class="so-code"><?php echo e($item->Code); ?></span>
                                        <?php if($isNew && (int)$item->Seq > 1): ?><span class="so-seq"><?php echo e(__('labels.offer_no')); ?><?php echo e($item->Seq); ?></span><?php endif; ?>
                                    </td>
                                    <td><span class="so-date"><?php echo e($item->TransDate ? date('d M Y', strtotime($item->TransDate)) : '-'); ?></span></td>
                                    <td><div class="so-remarks-text" title="<?php echo e($item->Remarks); ?>"><?php echo e($item->Remarks ?: '-'); ?></div></td>
                                    <td style="text-align:center;">
                                        <?php if($isNew): ?>
                                            <span class="so-items-info"><strong><?php echo e($item->RemainingCount); ?></strong> / <?php echo e($item->ItemCount); ?> <?php echo e(__('labels.items_not_offered')); ?></span>
                                        <?php else: ?>
                                            <span class="so-items-info"><strong><?php echo e($item->ItemCount); ?></strong></span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align:center;">
                                        <?php if($sts === 'submitted'): ?><span class="badge-sent"><?php echo e(__('labels.badge_submitted')); ?></span>
                                        <?php elseif($sts === 'draft'): ?><span class="badge-draft"><?php echo e(__('labels.badge_draft')); ?></span>
                                        <?php elseif($isNew): ?><span class="badge-null"><?php echo e(__('labels.badge_not_created')); ?></span>
                                        <?php elseif($sts === 'rejected'): ?><span class="badge-rejected"><?php echo e(__('labels.badge_rejected')); ?></span>
                                        <?php elseif($sts === 'closed'): ?><span class="badge-sent"><?php echo e(__('labels.badge_closed')); ?></span>
                                        <?php else: ?><span class="badge-sent"><?php echo e(\App\Helpers\StatusTracker::statusLabel($item->Status)); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align:center;">
                                        <button class="btn-proses" onclick="event.stopPropagation(); <?php echo e($onclick); ?>">
                                            <i class="fa-solid fa-arrow-right fa-xs"></i> <?php echo e(__('labels.detail')); ?>

                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="7">
                                    <div class="empty-state">
                                        <div class="empty-icon"><i class="fa-solid fa-handshake"></i></div>
                                        <p>No Purchase Information has been submitted.</p>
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
            <?php echo $__env->make('Buying.SupplierOffer.data', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
Dropzone.autoDiscover = false;

let currentFilter = 'all';

function setFilter(f, tab) {
    currentFilter = f;
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    filterTable();
}

function filterTable() {
    const q = (document.getElementById('searchInput')?.value ?? '').toLowerCase();
    document.querySelectorAll('#soTable tbody tr[data-sw]').forEach(row => {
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

function showForm() {
    $('#cardIndex').addClass('d-none');
    $('#cardForm').removeClass('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function showIndex() {
    $('#cardForm').addClass('d-none');
    $('#cardIndex').removeClass('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function klikBack() {
    // Reset all form buttons to hidden
    ['btnSimpan','btnUbah','btnPosting','btnCetak'].forEach(id => {
        document.getElementById(id)?.classList.add('d-none');
    });
    // Reset fields
    $('#refno').val('');
    $('#tanggal').val('');
    $('#catatan').val('');
    $('#status').val('');
    $('#id_purchaseinquiry').val('');
    $('#id_supplier_offer').val('');
    $('#tampil').html('');
    $('#action').val('');

    showIndex();
}

/* ── Partial offer: checkbox "Ikut" per item ──
   Item yang tidak dicentang tidak dikirim ke server (tetap tersisa untuk SO berikutnya). */
function setOfferChecksVisible(visible) {
    $('#tabel1 .offer-toggle').toggleClass('d-none', !visible);
}
function toggleOfferItem(cb) {
    const linkid = String($(cb).data('linkid'));
    const on = cb.checked;
    const $rows = $('#tabel1 tbody tr.baris').filter(function() {
        return String($(this).find('input[name="linkid[]"]').val()) === linkid;
    });
    $rows.toggleClass('row-excluded', !on);

    // Kunci field baris yang dilewati: isiannya TIDAK dikirim saat simpan, jadi dikunci
    // supaya jelas secara visual. Nilai tidak dihapus — kalau toggle dinyalakan lagi, isian kembali aktif.
    $rows.find("input[name='prodchinesename[]'], input[name='price[]'], input[name='supplier[]'], input[name='note[]'], input[name='gambarchinese[]'], input[name='data_chinese[]'], .btn-addrow, .btn-delrow")
         .prop('disabled', !on);
    // Currency memakai bootstrap-select: kunci <select> asli + tombol dropdown-nya tanpa refresh
    // (refresh dengan data-container="body" bisa membuat menu dobel — lihat catatan di klikProses).
    $rows.find('select.currency').each(function() {
        $(this).prop('disabled', !on);
        $(this).closest('.bootstrap-select').toggleClass('disabled', !on)
               .find('.dropdown-toggle').prop('disabled', !on);
    });

    if (on) updateGroupButtons(linkid);   // pulihkan aturan min 1 / maks 3 baris detail
}
function isOfferIncluded(linkid) {
    const $cb = $('#tabel1 .offer-check[data-linkid="' + linkid + '"]');
    return $cb.length ? $cb.prop('checked') : true;
}

/* Lebar kolom Product Chinese Name / Note / Qty / Price ikut isian terpanjang dan seragam
   untuk semua baris — ditangani helper global AutoWidth (lihat layouts/javascript.blade.php). */

/* ── klikProses: idSO = buka SO yang sudah ada; sw = form SO baru (item sisa) untuk PI ── */
function klikProses(idSO, sw) {
    showForm();

    // Reset all buttons to hidden first
    ['btnSimpan','btnUbah','btnPosting','btnCetak'].forEach(id => {
        document.getElementById(id)?.classList.add('d-none');
    });
    document.getElementById('assignSection')?.classList.add('d-none');

    $.ajax({
        type: 'GET',
        url: "/Buying/SupplierOffer/show",
        data: idSO ? { id_supplier_offer: idSO } : { id_purchaseinquiry: sw },
        dataType: 'JSON',
        beforeSend: () => showBlockUI(),
        complete: () => hideBlockUI(),
        success: function(data) {
            // Cegah dropdown currency/unit DOBEL: selectpicker dengan data-container="body"
            // menaruh menu di <body>. Saat #tampil diganti, menu lama tidak ikut terhapus dan
            // bisa menumpuk. Hancurkan instance lama + buang menu yatim sebelum render baru.
            try { $('#tampil .selectpicker').selectpicker('destroy'); } catch (e) {}
            $('body > .bs-container').remove();

            $('#tampil').html(data.data.html);
            NumFmt.apply('#tampil');   // qty/price mentah dari server -> 1,000.50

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

            let today = new Date();
            let tanggal = `${today.getFullYear()}-${String(today.getMonth()+1).padStart(2,'0')}-${String(today.getDate()).padStart(2,'0')}`;

            $('#refno').val(data.data.header.Code);
            $("#id_purchaseinquiry").val(data.data.header.SW);
            $('#id_supplier_offer').val(data.data.header.ID ?? '');

            let status = data.data.header.StatusOffer;

            const $rows = $('#tabel1 tbody tr').filter(function() {
                return String($(this).find('input[name="linkid[]"]').val());
            });

            // ── PI fields always disabled (buyer's data, read-only) ──
            $("input[name='product_name[]']").prop('disabled', true);
            $("input[name='qty[]']").prop('disabled', true);
            $('.unit').attr("disabled", true).selectpicker();

            if (status === null || status === '' || status === undefined) {
                // ══════════════════════════════════════════════
                //  NEW — belum ada offer, supplier bisa isi
                // ══════════════════════════════════════════════
                $('#action').val('simpan');
                $('#tanggal').val(tanggal);
                $('#tanggal').prop('disabled', false);
                $('#catatan').prop('disabled', false);
                $('#catatan').val('');
                $('#status').val('');

                // Show Save button + checkbox "Ikut" (partial offer)
                document.getElementById('btnSimpan')?.classList.remove('d-none');
                setOfferChecksVisible(true);

                // Enable supplier fields — set nilai default (RMB) ke <select> native SEBELUM init,
                // supaya tidak perlu selectpicker('refresh') (refresh+data-container=body bikin menu dobel).
                $('.currency').removeAttr("disabled").each(function() {
                    this.value = 26; // default RMB (native)
                });
                $('.currency').selectpicker();

                $("input[name='price[]']").prop('disabled', false);
                $("input[name='supplier[]']").prop('disabled', false);
                $("input[name='note[]']").prop('disabled', false);
                $("input[name='prodchinesename[]']").prop('disabled', false);
                $("input[name='gambarchinese[]']").prop('disabled', false);
                $("input[name='data_chinese[]']").prop('disabled', false);

                // Enable add/del row buttons
                $rows.each(function() {
                    $(this).find('.btn-delrow').prop('disabled', false);
                    $(this).find('.btn-addrow').prop('disabled', false);
                });

            } else if (status === 'Draft') {
                // ══════════════════════════════════════════════
                //  DRAFT — sudah disimpan, bisa edit/submit
                // ══════════════════════════════════════════════
                $('#status').val(status);
                $('#catatan').val(data.data.header.Remarks);
                $('#tanggal').val(data.data.header.TransDate);
                $('#tanggal').prop('disabled', true);
                $('#catatan').prop('disabled', true);

                // Show Edit + Submit buttons
                document.getElementById('btnUbah')?.classList.remove('d-none');
                document.getElementById('btnPosting')?.classList.remove('d-none');

                // Disable supplier fields (view mode, until Edit clicked)
                $('.currency').attr("disabled", true).selectpicker();
                $("input[name='price[]']").prop('disabled', true);
                $("input[name='supplier[]']").prop('disabled', true);
                $("input[name='note[]']").prop('disabled', true);
                $("input[name='prodchinesename[]']").prop('disabled', true);
                $("input[name='gambarchinese[]']").prop('disabled', true);
                $("input[name='data_chinese[]']").prop('disabled', true);

                $rows.each(function() {
                    $(this).find('.btn-delrow').prop('disabled', true);
                    $(this).find('.btn-addrow').prop('disabled', true);
                });

            } else {
                // ══════════════════════════════════════════════
                //  SENT / other final — read-only, only print
                // ══════════════════════════════════════════════
                $('#status').val(status);
                $('#catatan').val(data.data.header.Remarks);
                $('#tanggal').val(data.data.header.TransDate);
                $('#tanggal').prop('disabled', true);
                $('#catatan').prop('disabled', true);

                // Show Print button only
                document.getElementById('btnCetak')?.classList.remove('d-none');

                // Assign To: tampil saat dokumen sudah submit (Sent/final)
                document.getElementById('assignSection')?.classList.remove('d-none');
                loadAssignments(assignDocId());

                // Disable everything
                $('.currency').attr("disabled", true).selectpicker();
                $("input[name='price[]']").prop('disabled', true);
                $("input[name='supplier[]']").prop('disabled', true);
                $("input[name='note[]']").prop('disabled', true);
                $("input[name='prodchinesename[]']").prop('disabled', true);
                $("input[name='gambarchinese[]']").prop('disabled', true);
                $("input[name='data_chinese[]']").prop('disabled', true);

                $rows.each(function() {
                    $(this).find('.btn-delrow').prop('disabled', true);
                    $(this).find('.btn-addrow').prop('disabled', true);
                });
            }

            // Style fix for selectpicker
            $('.unit, .currency').each(function() {
                $(this).closest('.bootstrap-select').find('.dropdown-toggle').css({
                    'color': 'black', 'opacity': '1', 'background-color': 'white', '-webkit-text-fill-color': 'black'
                });
            });

            // Samakan lebar kolom (chinese name / note / qty / price) mengikuti isian terpanjang
            AutoWidth.apply('#tabel1');
        },
        error: function(xhr) {
            
            // Swal.fire({ icon: 'error', title: 'Oops...', text: xhr?.responseJSON?.message ?? 'Server Error' });
            Swal.fire({ icon: 'error', title: lang.oops, text: xhr?.responseJSON?.message ?? lang.server_error }).then(() => klikBack());;
        }
    });
}

/* ── Foto Chinese preview ── */
$(document).on('change', '.gambarchinese', function() {
    let files = this.files;
    let inputId = $(this).attr('id');                         // e.g. "gambarchinese_1_2"
    let $newPreview = $('#preview_' + inputId);
    // parse "gambarchinese_BARISTD_ROWIDX" → ambil bagian setelah prefix
    let suffix = inputId.replace('gambarchinese_', '');       // "1_2"
    let $oldPreview = $('#preview_old_chinese_' + suffix);

    $newPreview.html('').addClass('d-none');

    if (!files.length) {
        $oldPreview.show();
        return;
    }

    // Tandai gambar lama akan diganti
    if ($oldPreview.find('> div:first-child').length) {
        $oldPreview.find('> div:first-child').html(`
            <i class="fa-solid fa-image"></i> Current Photos
            <span style="font-size:.65rem;color:var(--danger);margin-left:4px;">
                <i class="fa-solid fa-arrow-right"></i> will be replaced
            </span>`);
    }

    $newPreview.removeClass('d-none');
    $newPreview.append(`
        <div class="w-100 mb-1" style="font-size:.68rem;color:var(--muted);">
            <i class="fa-solid fa-arrow-up" style="color:var(--success);"></i> New Photos
        </div>`);

    Array.from(files).forEach(file => {
        if (!file.type.startsWith('image/')) return;
        let reader = new FileReader();
        reader.onload = e => {
            $newPreview.append(`
                <a href="${e.target.result}" data-lightbox="new-chinese-${suffix}">
                    <img src="${e.target.result}"
                        style="max-width:100px;max-height:100px;border-radius:8px;
                               border:2px solid var(--success);">
                </a>`);
        };
        reader.readAsDataURL(file);
    });
});

/* ── Data Chinese preview ── */
$(document).on('change', '.data_chinese', function() {
    let files = this.files;
    let inputId  = $(this).attr('id');                        // e.g. "data_chinese_1_2"
    let $newPreview = $('#preview_' + inputId);
    let suffix = inputId.replace('data_chinese_', '');        // "1_2"
    let $oldPreview = $('#preview_old_data_chinese_' + suffix);

    $newPreview.html('').addClass('d-none');

    if (!files.length) {
        $oldPreview.show();
        return;
    }

    // Tandai attachment lama akan diganti
    if ($oldPreview.find('> div:first-child').length) {
        $oldPreview.find('> div:first-child').html(`
            <i class="fa-solid fa-paperclip"></i> Current Attachments
            <span style="font-size:.65rem;color:var(--danger);margin-left:4px;">
                <i class="fa-solid fa-arrow-right"></i> will be replaced
            </span>`);
    }

    let iconMap  = { pdf:'fa-file-pdf', doc:'fa-file-word', docx:'fa-file-word', xls:'fa-file-excel', xlsx:'fa-file-excel', zip:'fa-file-zipper', rar:'fa-file-zipper' };
    let colorMap = { pdf:'#ef4444', doc:'#3b82f6', docx:'#3b82f6', xls:'#10b981', xlsx:'#10b981' };

    $newPreview.removeClass('d-none');
    $newPreview.append(`
        <div class="w-100 mb-1" style="font-size:.68rem;color:var(--muted);">
            <i class="fa-solid fa-arrow-up" style="color:var(--success);"></i> New Attachments
        </div>`);

    Array.from(files).forEach(file => {
        let ext = file.name.split('.').pop().toLowerCase();
        if (file.type.startsWith('image/')) {
            let reader = new FileReader();
            reader.onload = e => {
                $newPreview.append(`
                    <a href="${e.target.result}" data-lightbox="new-data-chinese-${suffix}">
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

/* ── klikSimpan ── */
function klikSimpan() {
    const action = $('#action').val();
    const url = action === 'update' ? '/Buying/SupplierOffer/update' : '/Buying/SupplierOffer/save';

    // Partial offer: hanya baris (grup item) yang dicentang "Ikut" yang dikirim.
    // Field per-item (product/qty/unit/prodchinesename) ada di baris pertama grup (rowspan),
    // field per-detail (currency/price/supplier/note/file) ada di tiap baris.
    const $rows = $('#tabel1 tbody tr.baris').filter(function() {
        return isOfferIncluded(String($(this).find('input[name="linkid[]"]').val()));
    });

    if ($rows.length === 0) {
        return Swal.fire({ icon: 'error', title: lang.oops, text: <?php echo json_encode(__('messages.select_at_least_one_item'), 15, 512) ?> });
    }

    const errors = [];
    $rows.find("input[name='prodchinesename[]']").each(function() { if (!$(this).val()?.trim()) errors.push(lang.chinese_name_req); });
    $rows.find("select[name='currency[]']").each(function() { if (!$(this).val()) errors.push(lang.currency_req); });
    $rows.find("input[name='price[]']").each(function() { if (!$(this).val()?.trim()) errors.push(lang.price_req); });
    $rows.find("input[name='supplier[]']").each(function() { if (!$(this).val()?.trim()) errors.push(lang.supplier_req); });

    if (errors.length > 0) {
        const unique = [...new Set(errors)];
        return Swal.fire({ icon: 'error', title: lang.incomplete_data, html: '<ul style="text-align:left;margin:0;padding-left:20px;">' + unique.map(e => `<li>${e}</li>`).join('') + '</ul>' });
    }

    // Validate tanggal
    if (!$('#tanggal').val()) {
        return Swal.fire({ icon: 'error', title: lang.oops, text: lang.trans_date_empty });
    }

    let formData = new FormData();
    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));
    formData.append('tanggal', $('#tanggal').val());
    formData.append('catatan', $('#catatan').val());
    formData.append('id_purchaseinquiry', $('#id_purchaseinquiry').val());
    formData.append('id_supplier_offer', $('#id_supplier_offer').val());

    // Read values even from disabled fields; index file = urutan baris yang DIKIRIM
    let rowIdx = 0;
    $rows.each(function() {
        const $r = $(this);
        $r.find("input[name='no[]']").each(function()             { formData.append('no[]', $(this).val()); });
        $r.find("input[name='product_name[]']").each(function()   { formData.append('product_name[]', $(this).val()); });
        $r.find("input[name='qty[]']").each(function()            { formData.append('qty[]', String(NumFmt.parse($(this).val()))); });
        $r.find("select[name='unit[]']").each(function()          { formData.append('unit[]', $(this).val()); });
        $r.find("input[name='prodchinesename[]']").each(function(){ formData.append('prodchinesename[]', $(this).val()); });

        formData.append('linkid[]',   $r.find("input[name='linkid[]']").val());
        formData.append('currency[]', $r.find("select[name='currency[]']").val() ?? '');
        formData.append('price[]',    String(NumFmt.parse($r.find("input[name='price[]']").val() ?? '')));
        formData.append('supplier[]', $r.find("input[name='supplier[]']").val() ?? '');
        formData.append('note[]',     $r.find("input[name='note[]']").val() ?? '');
        formData.append('existing_photo_chinese[]',     $r.find("input[name='existing_photo_chinese[]']").val() ?? '');
        formData.append('existing_data_chinese_json[]', $r.find("input[name='existing_data_chinese_json[]']").val() ?? '');

        const photoEl = $r.find("input[name='gambarchinese[]']")[0];
        if (photoEl && photoEl.files && photoEl.files.length > 0) {
            for (let j = 0; j < photoEl.files.length; j++) formData.append('gambarchinese[' + rowIdx + '][]', photoEl.files[j]);
        }
        const dataEl = $r.find("input[name='data_chinese[]']")[0];
        if (dataEl && dataEl.files && dataEl.files.length > 0) {
            for (let j = 0; j < dataEl.files.length; j++) formData.append('data_chinese_files[' + rowIdx + '][]', dataEl.files[j]);
        }
        rowIdx++;
    });

    $.ajax({
        type: 'POST', url: url, data: formData, processData: false, contentType: false,
        beforeSend: () => showBlockUI(),
        complete: () => hideBlockUI(),
        success: function(res) {
            let idSO = res.id_supplier_offer || $('#id_supplier_offer').val();
            Swal.fire({ icon: 'success', title: lang.success, text: res.message }).then(() => klikProses(idSO, null));
        },
        error: function(xhr) {
            Swal.fire({ icon: 'error', title: lang.oops, text: xhr.responseJSON?.message ?? lang.server_error });
        }
    });
}

/* ── klikUbah ── */
function klikUbah() {
    $('#action').val('update');
    document.getElementById('btnSimpan')?.classList.remove('d-none');
    document.getElementById('btnUbah')?.classList.add('d-none');
    document.getElementById('btnPosting')?.classList.add('d-none');
    document.getElementById('btnCetak')?.classList.add('d-none');

    $('#tanggal,#catatan').prop('disabled', false);

    // Partial offer: saat edit draft boleh mengeluarkan item (kembali ke pool item sisa)
    setOfferChecksVisible(true);

    // let rowIndex = 1;
    // $('#tabel1 tbody tr').each(function() {
    //     let linkid = $(this).find('input[name="linkid[]"]').val();
    //     if (!linkid) return;
    //     let baris_td = linkid.split("-")[1];
    //     let rowIdx = $(this).index() + 1;

    //     let td = $(this).find('.photo-cell-chinese');
    //     if (td.length) {
    //         let existingPhoto = td.find('input[name="existing_photo_chinese[]"]').val() ?? '';
    //         td.html(`<input class="form-control form-control-sm gambarchinese" name="gambarchinese[]" type="file" accept="image/*" id="gambarchinese_${baris_td}_${rowIdx}" multiple>
    //             <div class="d-flex flex-wrap gap-2 mt-2 justify-content-center" id="preview_gambarchinese_${baris_td}_${rowIdx}"></div>
    //             <input type="hidden" name="existing_photo_chinese[]" value='${existingPhoto}'>`);
    //     }

    //     let tdData = $(this).find('.data-cell-chinese');
    //     if (tdData.length) {
    //         let existingDataJson = tdData.find('input[name="existing_data_chinese_json[]"]').val() ?? '';
    //         tdData.html(`<input type="hidden" name="existing_data_chinese_json[]" value='${existingDataJson}'>
    //             <input class="form-control form-control-sm data_chinese" name="data_chinese[]" type="file" id="data_chinese_${baris_td}_${rowIdx}" multiple>
    //             <div id="preview_data_chinese_${baris_td}_${rowIdx}" class="d-flex flex-wrap gap-1 p-1 justify-content-center"></div>`);
    //     }
    //     rowIndex++;
    // });

    // Make photo chinese cells editable
    let rowIndex = 1;
    $('#tabel1 tbody tr').each(function() {
        let linkid = $(this).find('input[name="linkid[]"]').val();
        if (!linkid) return;
        let baris_td = linkid.split("-")[1];
        let rowIdx = $(this).index() + 1;

        // ── Photo Chinese ──
        let $tdPhoto = $(this).find('.photo-cell-chinese');
        if ($tdPhoto.length) {
            let existingPhoto = $tdPhoto.find('input[name="existing_photo_chinese[]"]').val() ?? '';

            // Build existing photos preview (bisa multiple karena JSON array)
            let existingPhotos = [];
            try { existingPhotos = JSON.parse(existingPhoto) || []; } catch(e) {
                existingPhotos = existingPhoto ? [existingPhoto] : [];
            }

            let oldPhotosHtml = '';
            if (existingPhotos.length > 0) {
                let imgs = existingPhotos.map((photo, i) => {
                    let url = `/upload/SupplierOffer/Photo/${photo}`;
                    return `<a href="${url}?v=${Date.now()}" data-lightbox="old-chinese-${baris_td}-${rowIdx}">
                        <img src="${url}?v=${Date.now()}"
                            style="width:60px;height:60px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;"
                            onerror="this.src='/assets/images/no-photos.jpg'">
                    </a>`;
                }).join('');

                oldPhotosHtml = `
                    <div id="preview_old_chinese_${baris_td}_${rowIdx}" class="mb-1">
                        <div style="font-size:.68rem;color:var(--muted);margin-bottom:3px;">
                            <i class="fa-solid fa-image"></i> Current Photos
                        </div>
                        <div class="d-flex flex-wrap gap-1 justify-content-center">${imgs}</div>
                    </div>`;
            } else {
                oldPhotosHtml = `<div id="preview_old_chinese_${baris_td}_${rowIdx}"></div>`;
            }

            $tdPhoto.html(`
                ${oldPhotosHtml}
                <div style="font-size:.68rem;color:var(--muted);margin:.25rem 0 .2rem;text-align:center;">
                    Upload new photos (optional, replaces all above)
                </div>
                <input class="form-control form-control-sm gambarchinese" name="gambarchinese[]" type="file"
                    accept="image/*" id="gambarchinese_${baris_td}_${rowIdx}" multiple>
                <div class="d-flex flex-wrap gap-2 mt-2 justify-content-center d-none"
                    id="preview_gambarchinese_${baris_td}_${rowIdx}"></div>
                <input type="hidden" name="existing_photo_chinese[]" value='${existingPhoto}'>`);
        }

        // ── Data Chinese ──
        let $tdData = $(this).find('.data-cell-chinese');
        if ($tdData.length) {
            let existingDataJson = $tdData.find('input[name="existing_data_chinese_json[]"]').val() ?? '';
            let existingFiles = [];
            try { existingFiles = JSON.parse(existingDataJson) || []; } catch(e) { existingFiles = []; }

            let iconMap  = { pdf:'fa-file-pdf', doc:'fa-file-word', docx:'fa-file-word', xls:'fa-file-excel', xlsx:'fa-file-excel', zip:'fa-file-zipper', rar:'fa-file-zipper' };
            let colorMap = { pdf:'#ef4444', doc:'#3b82f6', docx:'#3b82f6', xls:'#10b981', xlsx:'#10b981' };
            let imageExts = ['jpg','jpeg','png','gif','webp'];

            let oldFilesHtml = '';
            if (existingFiles.length > 0) {
                let filesHtml = existingFiles.map(file => {
                    let ext = file.split('.').pop().toLowerCase();
                    let url = `/upload/SupplierOffer/Data/${file}`;
                    if (imageExts.includes(ext)) {
                        return `<a href="${url}?v=${Date.now()}" data-lightbox="old-data-chinese-${baris_td}-${rowIdx}">
                            <img src="${url}?v=${Date.now()}"
                                style="width:50px;height:50px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;"
                                onerror="this.src='/assets/images/no-photos.jpg'">
                        </a>`;
                    } else {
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
                    <div id="preview_old_data_chinese_${baris_td}_${rowIdx}" class="mb-1">
                        <div style="font-size:.68rem;color:var(--muted);margin-bottom:3px;">
                            <i class="fa-solid fa-paperclip"></i> Current Attachments
                        </div>
                        <div class="d-flex flex-wrap gap-1 justify-content-center">${filesHtml}</div>
                    </div>`;
            } else {
                oldFilesHtml = `<div id="preview_old_data_chinese_${baris_td}_${rowIdx}"></div>`;
            }

            $tdData.html(`
                ${oldFilesHtml}
                <div style="font-size:.68rem;color:var(--muted);margin:.25rem 0 .2rem;">
                    Upload new attachments (optional, replaces all above)
                </div>
                <input type="hidden" name="existing_data_chinese_json[]" value='${existingDataJson}'>
                <input class="form-control form-control-sm data_chinese" name="data_chinese[]" type="file"
                    id="data_chinese_${baris_td}_${rowIdx}" multiple>
                <div id="preview_data_chinese_${baris_td}_${rowIdx}"
                    class="d-flex flex-wrap gap-1 p-1 justify-content-center d-none"></div>`);
        }

        rowIndex++;
    });    

    $('.currency').removeAttr("disabled").selectpicker('destroy').selectpicker();
    const $rows = $('#tabel1 tbody tr').filter(function() { return String($(this).find('input[name="linkid[]"]').val()); });
    $rows.each(function() {
        $(this).find('.btn-delrow').prop('disabled', false);
        $(this).find('.btn-addrow').prop('disabled', false);
    });
    $("input[name='note[]'],input[name='prodchinesename[]'],input[name='price[]'],input[name='supplier[]']").prop('disabled', false);

    $('.unit, .currency').each(function() {
        $(this).closest('.bootstrap-select').find('.dropdown-toggle').css({
            'color': 'black', 'opacity': '1', 'background-color': 'white', '-webkit-text-fill-color': 'black'
        });
    });
}

/* ── addDetailRow ── */
function addDetailRow(btn) {
    const $btn = $(btn);
    const linkid = String($btn.data('linkid'));
    const baris_td = linkid.split("-")[1];

    const $allSameRows = $('#tabel1 tbody tr').filter(function() {
        return String($(this).find('input[name="linkid[]"]').val()) === linkid;
    });

    if ($allSameRows.length >= 3) {
        return Swal.fire({ icon: 'warning', title: lang.max_3_pi_per_product, timer: 1500, showConfirmButton: false });
    }

    let currencyOptions = '<option value=""></option>';
    $('#tabel1 tbody tr').first().find('select[name="currency[]"] option').each(function() {
        if ($(this).val() !== '') currencyOptions += `<option value="${$(this).val()}">${$(this).text()}</option>`;
    });

    const $lastOfGroup = $allSameRows.last();
    const $firstOfGroup = $allSameRows.first();
    const newCount = $allSameRows.length + 1;

    const newRow = `<tr class="baris" data-group="${linkid}">
        <td class="m-0 p-1 align-middle photo-cell-chinese text-center" data-col="photo-chinese">
            <input class="form-control form-control-sm gambarchinese" name="gambarchinese[]" id="gambarchinese_${baris_td}_${newCount}" type="file" accept="image/*" multiple>
            <div class="d-flex flex-wrap gap-2 mt-1 justify-content-center" id="preview_gambarchinese_${baris_td}_${newCount}"></div>
            <input type="hidden" name="existing_photo_chinese[]" value=''>
        </td>
        <td class="m-0 p-1 text-center align-middle"><select class="selectpicker w-100 currency" name="currency[]" data-container="body" data-style="btn-default">${currencyOptions}</select></td>
        <td class="m-0 p-1 text-center align-middle"><input type="text" inputmode="decimal" class="form-control form-control-sm text-center price js-num" name="price[]" value=""></td>
        <td class="m-0 p-1 text-center align-middle"><input type="text" class="form-control form-control-sm text-center supplier" name="supplier[]" value=""></td>
        <td class="m-0 p-1 align-middle"><input type="text" class="form-control form-control-sm text-center note" name="note[]" value=""></td>
        <td class="m-0 p-1 align-middle data-cell-chinese" style="text-align:center;">
            <input class="form-control form-control-sm data_chinese" name="data_chinese[]" type="file" id="data_chinese_${baris_td}_${newCount}" multiple>
            <div id="preview_data_chinese_${baris_td}_${newCount}" class="d-flex flex-wrap gap-1 mt-1 justify-content-center"></div>
            <input type="hidden" name="existing_data_chinese_json[]" value="">
        </td>
        <td class="m-0 p-1 text-center align-middle">
            <input type="hidden" name="linkid[]" value="${linkid}">
            <div class="d-flex gap-1 justify-content-center">
                <button type="button" class="btn btn-sm btn-danger btn-delrow" onclick="deleteDetailRow(this)"><i class="fa-solid fa-minus"></i></button>
                <button type="button" class="btn btn-sm btn-success btn-addrow" onclick="addDetailRow(this)" data-linkid="${linkid}"><i class="fa-solid fa-plus"></i></button>
            </div>
        </td>
    </tr>`;

    $lastOfGroup.after(newRow);
    const hasRowspan = $firstOfGroup.find('td[rowspan]').length > 0;
    if (hasRowspan) {
        $firstOfGroup.find('td[rowspan]').each(function() { $(this).attr('rowspan', newCount); });
    } else {
        const rowspanIdx = [0, 1, 3, 4, 5, 6, 11];
        $firstOfGroup.find('td').each(function(i) { if (rowspanIdx.includes(i)) $(this).attr('rowspan', newCount); });
    }

    // Init selectpicker
    const $newRow = $lastOfGroup.next('tr');
    // $newRow.find('.currency').selectpicker();
    const $currencySelect = $newRow.find('.currency');
    $currencySelect[0].value = 26;          // set native value SEBELUM init (hindari refresh -> menu dobel)
    $currencySelect.selectpicker();

    updateGroupButtons(linkid);
}

function updateGroupButtons(linkid) {
    const $rows = $('#tabel1 tbody tr').filter(function() {
        return String($(this).find('input[name="linkid[]"]').val()) === linkid;
    });
    const count = $rows.length;
    const excluded = !isOfferIncluded(linkid);   // item yang dilewati: semua tombol tetap terkunci
    $rows.each(function() {
        $(this).find('.btn-delrow').prop('disabled', excluded || count <= 1);
        $(this).find('.btn-addrow').prop('disabled', excluded || count >= 3);
    });
}

function deleteDetailRow(btn) {
    const $row = $(btn).closest('tr');
    const linkid = String($row.find('input[name="linkid[]"]').val());
    const $allSameRows = $('#tabel1 tbody tr').filter(function() {
        return String($(this).find('input[name="linkid[]"]').val()) === linkid;
    });

    if ($allSameRows.length <= 1) {
        return Swal.fire({ icon: 'warning', title: lang.at_least_one_offer, timer: 1500, showConfirmButton: false });
    }

    const isFirstRow = $row.is($allSameRows.first());
    const remainCount = $allSameRows.length - 1;

    if (isFirstRow) {
        const $nextRow = $allSameRows.eq(1);
        const nextRowEl = $nextRow[0];
        const photoChinese = nextRowEl.querySelector('[data-col="photo-chinese"]');

        ['no', 'photo'].forEach(function(col) {
            const cell = Array.from($row[0].children).find(td => td.dataset.col === col);
            if (cell) {
                remainCount <= 1 ? cell.removeAttribute('rowspan') : cell.setAttribute('rowspan', remainCount);
                nextRowEl.insertBefore(cell, photoChinese);
            }
        });

        let insertPoint = photoChinese.nextSibling;
        ['product-name', 'product-chinese-name', 'qty', 'uom'].forEach(function(col) {
            const cell = Array.from($row[0].children).find(td => td.dataset.col === col);
            if (cell) {
                remainCount <= 1 ? cell.removeAttribute('rowspan') : cell.setAttribute('rowspan', remainCount);
                insertPoint ? nextRowEl.insertBefore(cell, insertPoint) : nextRowEl.appendChild(cell);
                insertPoint = cell.nextSibling;
            }
        });

        const attPI = Array.from($row[0].children).find(td => td.classList.contains('data-cell'));
        if (attPI) {
            remainCount <= 1 ? attPI.removeAttribute('rowspan') : attPI.setAttribute('rowspan', remainCount);
            const attSupplier = nextRowEl.querySelector('.data-cell-chinese');
            attSupplier ? nextRowEl.insertBefore(attPI, attSupplier) : nextRowEl.appendChild(attPI);
        }
    } else {
        const $firstOfGroup = $allSameRows.first();
        $firstOfGroup.find('td[rowspan]').each(function() {
            remainCount <= 1 ? $(this).removeAttr('rowspan') : $(this).attr('rowspan', remainCount);
        });
    }

    $row.remove();
    updateGroupButtons(linkid);
}

/* ── klikPosting ── */
function klikPosting() {
    let id = $('#id_supplier_offer').val();
    if (!id) return Swal.fire({ icon: 'error', title: lang.oops, text: lang.data_not_found });

    Swal.fire({
        // title: 'Submit Purchase Information',
        title: lang.confirm_submit_pi,
        // html: '<input id="swal_email" class="swal2-input" type="email" placeholder="Email Buyer">',
        html: '<input id="swal_email" class="form-control form-control-sm" type="email" placeholder="email1@example.com, email2@example.com">',
        showCancelButton: true,
        confirmButtonText: lang.submit_send_email,
        cancelButtonText: lang.cancel,
        confirmButtonColor: '#92400e',
        cancelButtonColor: '#6b7280',
        buttonsStyling: false,

        customClass: {
            confirmButton: 'btn btn-success',
            cancelButton: 'btn btn-outline-secondary me-2'
        },
        preConfirm: () => {
            // let email = document.getElementById('swal_email').value;
            let email = (document.getElementById('swal_email') || {}).value || '';
            // if (!email) { Swal.showValidationMessage(lang.email_cannot_be_null); return false; }
            return { email };
        }
    }).then(result => {
        if (!result.isConfirmed) return;
        $.ajax({
            type: 'POST', url: '/Buying/SupplierOffer/submit',
            data: { id_supplier_offer: id, email_tujuan: result.value.email.trim(), _token: $('meta[name="csrf-token"]').attr('content') },
            beforeSend: () => showBlockUI(),
            complete: () => hideBlockUI(),
            success(res) { Swal.fire({ icon: 'success', title: lang.success, text: res.message }).then(() => klikProses(id, null)); },
            error(xhr) { Swal.fire({ icon: 'error', title: lang.oops, text: xhr.responseJSON?.message }); }
        });
    });
}

/* ── klikCetak ── */
function klikCetak() {
    let id = $('#id_supplier_offer').val();
    window.open(`/Buying/SupplierOffer/print?id_supplier_offer=${id}`, '_blank');
}

document.addEventListener('DOMContentLoaded', function() {
    // ?open_id=<SO ID> (baru) atau ?open=<PI SW> (legacy) — server sudah me-resolve ke SO terakhir PI itu
    const openId = <?php echo json_encode($openId ?? null, 15, 512) ?>;
    const openSW = <?php echo json_encode($openSW ?? null, 15, 512) ?>;
    if (openId) klikProses(openId, null);
    else if (openSW) klikProses(null, openSW);
});

<?php if($viewOnly ?? false): ?>
/* ── View-only (role bukan pemilik modul): hanya lihat + print, kembali ke dashboard ── */
(function () {
    var WRITE_BTNS = ['btnSimpan','btnUbah','btnPosting'];
    function hideWrite() { WRITE_BTNS.forEach(function (id) { var el = document.getElementById(id); if (el) el.classList.add('d-none'); }); }
    if (typeof window.setButtons === 'function') {
        var _sb = window.setButtons;
        window.setButtons = function (cfg) { _sb(cfg); hideWrite(); };
    }
    if (typeof window.showIndex === 'function') { window.showIndex = function () { window.location = '/'; }; }
    document.addEventListener('DOMContentLoaded', hideWrite);
})();
<?php endif; ?>

/* ══════════════════════════════════════════
   Assign To (gaya ERPNext) — sama persis Purchase Inquiry
══════════════════════════════════════════ */
let currentAssignments = [];
let currentEmailLogs   = [];
const ASSIGN_COLORS = ['#f59e0b','#10b981','#6366f1','#ef4444','#0ea5e9','#8b5cf6','#ec4899','#14b8a6'];
function assignColor(s){ let h=0; for(let i=0;i<(s||'').length;i++) h=(h*31+s.charCodeAt(i))>>>0; return ASSIGN_COLORS[h % ASSIGN_COLORS.length]; }
function assignInitials(email){
    let name=(email||'').split('@')[0].replace(/[._\-]+/g,' ').trim();
    let parts=name.split(' ').filter(Boolean);
    if(parts.length>=2) return (parts[0][0]+parts[1][0]);
    return (name.substring(0,2) || '?');
}
function emailStatusFor(email){
    let lc=(email||'').toLowerCase();
    let log=currentEmailLogs.find(e => (e.Recipient||'').toLowerCase() === lc);
    return log ? log.Status : null;
}
function assignDocId(){ return $('#id_supplier_offer').val(); }

function loadAssignments(id){
    if(!id) return;
    $.ajax({
        type:'GET', url:'/Buying/SupplierOffer/activity', data:{ id_supplier_offer:id }, dataType:'JSON',
        success(res){
            currentAssignments = (res.data && res.data.assignments) || [];
            currentEmailLogs   = (res.data && res.data.emails) || [];
            renderAssignWidget();
            if(!$('#assignModal').hasClass('d-none')) renderAssignList();
        }
    });
}
function renderAssignWidget(){
    let open = currentAssignments.filter(a => a.Status !== 'Closed');
    let $box = $('#assignAvatars').empty().attr('data-empty', <?php echo json_encode(__('labels.no_assignee'), 15, 512) ?>);
    let tip=[];
    open.forEach(a => {
        tip.push(a.AssignedEmail);
        $box.append($('<div class="assign-avatar"></div>').css('background', assignColor(a.AssignedEmail)).text(assignInitials(a.AssignedEmail)).attr('title', a.AssignedEmail));
    });
    $box.attr('title', tip.join('\n'));
}
function openAssignModal(){ renderAssignList(); $('#assignEmailInput').val(''); $('#assignModal').removeClass('d-none'); setTimeout(()=>$('#assignEmailInput').trigger('focus'),50); }
function closeAssignModal(){ $('#assignModal').addClass('d-none'); }
function renderAssignList(){
    let $list=$('#assignList').empty();
    if(!currentAssignments.length){ $list.html('<div class="assign-empty">'+<?php echo json_encode(__('labels.no_assignee'), 15, 512) ?>+'</div>'); return; }
    let esc=s=>$('<div>').text(s==null?'':s).html();
    // tanpa remove/reopen & tanpa assign-by: hanya avatar + email + status email
    currentAssignments.filter(a => a.Status !== 'Closed').forEach(a => {
        let $row=$('<div class="assign-row"></div>');
        $row.append($('<div class="assign-avatar"></div>').css('background',assignColor(a.AssignedEmail)).text(assignInitials(a.AssignedEmail)));
        $row.append('<div class="assign-row-info"><div class="assign-row-email">'+esc(a.AssignedEmail)+'</div></div>');
        let st=emailStatusFor(a.AssignedEmail);
        let mailBadge = st==='Sent'
            ? '<span class="assign-mail-badge sent" title="'+<?php echo json_encode(__('labels.email_sent_label'), 15, 512) ?>+'"><i class="fa-solid fa-circle-check"></i></span>'
            : (st==='Failed'
                ? '<span class="assign-mail-badge failed" title="'+<?php echo json_encode(__('labels.email_failed_label'), 15, 512) ?>+'"><i class="fa-solid fa-circle-xmark"></i></span>'
                : '<span class="assign-mail-badge none" title="'+<?php echo json_encode(__('labels.email_not_sent_label'), 15, 512) ?>+'"><i class="fa-regular fa-circle"></i></span>');
        $row.append(mailBadge);
        $list.append($row);
    });
}
function submitAssign(){
    let id=assignDocId();
    let emails=($('#assignEmailInput').val()||'').trim();
    if(!emails) return $('#assignEmailInput').trigger('focus');
    // Cegah dobel: buang email yang sudah di-assign (Open) — kirim hanya yang baru
    let openSet=currentAssignments.filter(a=>a.Status!=='Closed').map(a=>(a.AssignedEmail||'').toLowerCase());
    let fresh=emails.split(',').map(s=>s.trim()).filter(Boolean).filter(e=>!openSet.includes(e.toLowerCase()));
    if(fresh.length===0){ return Swal.fire({icon:'warning', title:<?php echo json_encode(__('messages.title_warning'), 15, 512) ?>, text:<?php echo json_encode(__('messages.email_already_assigned'), 15, 512) ?>}); }
    emails=fresh.join(', ');
    let $btn=$('#assignSubmitBtn').prop('disabled',true);
    $('#assignModal .assign-modal').block({ baseZ:25000, message:'<div class="spinner-border text-primary" role="status"></div>', css:{backgroundColor:'transparent',border:'0'}, overlayCSS:{backgroundColor:'#fff',opacity:.6} });
    $.ajax({
        type:'POST', url:'/Buying/SupplierOffer/assignment-add',
        data:{ id_supplier_offer:id, emails, _token:$('meta[name="csrf-token"]').attr('content') },
        success(res){
            let d=res.data||{};
            currentAssignments=d.assignments||currentAssignments;
            currentEmailLogs=d.emails||currentEmailLogs;
            $('#assignEmailInput').val('');
            renderAssignWidget(); renderAssignList();
            let esc=s=>$('<div>').text(s==null?'':s).html();
            let failed=d.failed||[];
            if(failed.length){
                Swal.fire({ icon:'warning', title:<?php echo json_encode(__('messages.title_warning'), 15, 512) ?>, html: esc(res.message) + ((d.errors&&d.errors.length)?'<hr class="my-2"><small class="text-danger" style="white-space:pre-line;text-align:left;display:block">'+esc(d.errors.join('\n'))+'</small>':'') });
            } else {
                Swal.fire({ icon:'success', title:<?php echo json_encode(__('messages.title_success'), 15, 512) ?>, text:res.message });
            }
        },
        error(xhr){ Swal.fire({ icon:'error', title:<?php echo json_encode(__('messages.title_oops'), 15, 512) ?>, text:xhr.responseJSON?.message ?? <?php echo json_encode(__('messages.server_error'), 15, 512) ?> }); },
        complete(){ $btn.prop('disabled',false); $('#assignModal .assign-modal').unblock(); }
    });
}
function removeAssign(assignId){ $.ajax({ type:'POST', url:'/Buying/SupplierOffer/assignment-status', data:{ assignment_id:assignId, status:'Closed', _token:$('meta[name="csrf-token"]').attr('content') }, success(){ loadAssignments(assignDocId()); } }); }
function reopenAssign(assignId){ $.ajax({ type:'POST', url:'/Buying/SupplierOffer/assignment-status', data:{ assignment_id:assignId, status:'Open', _token:$('meta[name="csrf-token"]').attr('content') }, success(){ loadAssignments(assignDocId()); } }); }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/lestari_buying/resources/views/Buying/SupplierOffer/index.blade.php ENDPATH**/ ?>