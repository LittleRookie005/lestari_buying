
<?php 
    // $title = 'Quotation';
    $title = __('labels.quotation');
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
    input::-webkit-outer-spin-button, input::-webkit-inner-spin-button { display: none; }

    :root {
        --p: #7367f0;
        --p-d: #5e50ee;
        --p-l: #f5f3ff;
        --p-xl: #ebe9fd;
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
    }

    #cardIndex { border: none; border-radius: var(--radius); box-shadow: var(--shadow); }
    .so-wrap { padding: 1.5rem; }
    .so-toolbar { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: .75rem; margin-bottom: 1rem; }
    .so-left, .so-right { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }
    .so-search-wrap { display: flex; align-items: center; gap: .5rem; background: var(--card); border: 1px solid var(--border); border-radius: 8px; padding: .3rem .75rem; box-shadow: var(--shadow); }
    .so-search-wrap i { color: var(--muted); font-size: .85rem; }
    .so-search { border: none; outline: none; font-size: .8125rem; color: var(--text); background: transparent; width: 220px; }

    .filter-tabs { display: flex; gap: 4px; margin-bottom: 1.25rem; }
    .filter-tab { padding: .28rem .875rem; border-radius: 20px; font-size: .75rem; font-weight: 600; cursor: pointer; border: 1.5px solid var(--border); background: var(--card); color: var(--muted); transition: all .15s; }
    .filter-tab.active { background: var(--p); color: #fff; border-color: var(--p); }
    .filter-tab:hover:not(.active) { border-color: var(--p); color: var(--p); }

    .so-table-wrap { background: var(--card); border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow); }
    .so-table-wrap table { width: 100%; border-collapse: collapse; font-size: .8125rem; }
    .so-table-wrap thead tr { background: var(--bg); border-bottom: 1px solid var(--border); }
    .so-table-wrap thead th { padding: .625rem 1rem; font-size: .65rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .6px; white-space: nowrap; }
    .so-table-wrap tbody tr { border-bottom: 1px solid var(--border); transition: background .1s; cursor: pointer; }
    .so-table-wrap tbody tr:last-child { border-bottom: none; }
    .so-table-wrap tbody tr:hover { background: var(--p-l); }
    .so-table-wrap tbody td { padding: .75rem 1rem; vertical-align: middle; color: var(--text); }

    .badge-null     { background: #f3f4f6; color: #6b7280; padding: 3px 10px; border-radius: 20px; font-size: .7rem; font-weight: 700; }
    .badge-draft    { background: #fef3c7; color: #92400e; padding: 3px 10px; border-radius: 20px; font-size: .7rem; font-weight: 700; }
    .badge-sent     { background: #d4f4e2; color: #1a6b3c; padding: 3px 10px; border-radius: 20px; font-size: .7rem; font-weight: 700; }

    .so-code { font-size: .72rem; color: var(--p-d); background: var(--p-xl); padding: 2px 9px; border-radius: 5px; font-weight: 700; }
    .so-remarks-text { font-size: .78rem; color: var(--muted); max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .so-date { font-size: .78rem; color: var(--muted); }

    .btn-proses { display: inline-flex; align-items: center; gap: .3rem; background: var(--p); border: 1.5px solid var(--border); border-radius: 7px; padding: .25rem .65rem; font-size: .73rem; font-weight: 600; color: white; cursor: pointer; transition: all .15s; }
    .btn-proses:hover { border-color: var(--p); color: var(--p); background: var(--p-l); }

    .empty-state { text-align: center; padding: 4rem 1rem; color: var(--muted); }
    .empty-state .empty-icon { font-size: 3rem; margin-bottom: 1rem; opacity: .4; }
    .empty-state p { font-size: .875rem; }

    #cardForm { border: none; border-radius: var(--radius); box-shadow: var(--shadow); }

    @media (max-width:640px) { .so-wrap { padding: 1rem; } }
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
                </div>
                

                <div class="so-table-wrap">
                    <div class="table-responsive">
                        <table id="soTable">
                            <thead>
                                <tr>
                                    <th><?php echo e(__('labels.no')); ?></th>
                                    <th><?php echo e(__('labels.ref_no')); ?></th>
                                    <th><?php echo e(__('labels.transdate_quot')); ?></th>
                                    <th><?php echo e(__('labels.transdate_rfq')); ?></th>
                                    <th><?php echo e(__('labels.remarks')); ?></th>
                                    <th style="text-align:center;"><?php echo e(__('labels.status')); ?></th>
                                    <th style="text-align:center;"><?php echo e(__('labels.action')); ?></th>
                                </tr>
                                
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $dataRFI; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php $sts = strtolower($item->Status ?? 'new'); ?>
                                <tr data-sw="<?php echo e($item->SW); ?>"
                                    data-status="<?php echo e($sts === '' || $sts === 'null' ? 'new' : $sts); ?>"
                                    data-search="<?php echo e(strtolower($item->Code.' '.($item->Remarks??'').' '.($item->SW??''))); ?>" onclick="klikProses('<?php echo e($item->SW); ?>')">
                                    <td style="color:var(--muted);font-size:.75rem;font-weight:600;"><?php echo e($loop->iteration); ?></td>
                                    <td><span class="so-code"><?php echo e($item->Code); ?></span></td>
                                    <td><span class="so-date"><?php echo e($item->DateQuo ? date('d M Y', strtotime($item->DateQuo)) : '-'); ?></span></td>
                                    <td><span class="so-date"><?php echo e($item->TransDate ? date('d M Y', strtotime($item->TransDate)) : '-'); ?></span></td>
                                    <td><div class="so-remarks-text" title="<?php echo e($item->Remarks); ?>"><?php echo e($item->Remarks ?: '-'); ?></div></td>
                                    <td style="text-align:center;">
                                        <?php
                                            // Mapping status -> tampilan lintas bahasa (value DB tidak diubah).
                                            // Teks status di-resolve via StatusTracker::statusLabel() agar konsisten
                                            // di semua bahasa (mis. Fully Ordered / Partial Order / Closed, dll).
                                            $isNew   = ($sts === '' || $sts === 'null' || $sts === 'new');
                                            $stClass = $sts === 'draft' ? 'badge-draft' : ($isNew ? 'badge-null' : 'badge-sent');
                                            $stText  = $isNew
                                                ? __('labels.badge_not_created')
                                                : \App\Helpers\StatusTracker::statusLabel($item->Status);
                                        ?>
                                        <span class="<?php echo e($stClass); ?>"><?php echo e($stText); ?></span>
                                    </td>
                                    <td style="text-align:center;">
                                        <button class="btn-proses" onclick="klikProses('<?php echo e($item->SW); ?>')">
                                            <i class="fa-solid fa-arrow-right fa-xs"></i> <?php echo e(__('labels.detail')); ?>

                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="7">
                                    <div class="empty-state">
                                        <div class="empty-icon"><i class="fa-solid fa-file-invoice"></i></div>
                                        <p>No RFQ available to create a quotation.</p>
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
            <?php echo $__env->make('Buying.Quotation.data', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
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
        const status = row.dataset.status;
        let matchFilter = false;
        if (currentFilter === 'all') matchFilter = true;
        else if (currentFilter === 'new') matchFilter = (status === 'new' || status === '' || status === 'null');
        else if (currentFilter === 'draft') matchFilter = (status === 'draft');
        else if (currentFilter === 'submitted') matchFilter = (status !== 'new' && status !== '' && status !== 'null' && status !== 'draft');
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
    $('#tampil').html('');
    showIndex();
}

function klikProses(id_purchaseinquiry) {
    showForm();
    $.ajax({
        type: 'GET',
        url: "/Buying/Quotation/show",
        data: { id_purchaseinquiry },
        dataType: 'JSON',
        beforeSend: () => showBlockUI(),
        complete: () => hideBlockUI(),
        success: function(data) {
            $('#tampil').html(data.data.html);
        },
        error: function(xhr) {
            Swal.fire({ icon: 'error', title: lang.oops, text: xhr?.responseJSON?.message ?? lang.server_error });
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const openSW = new URLSearchParams(window.location.search).get('open');
    if (openSW) klikProses(openSW);
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/lestari_buying/resources/views/Buying/Quotation/index.blade.php ENDPATH**/ ?>