<?php $title = __('labels.technician_request'); ?>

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
    :root {
        --p:#7367f0; --p-d:#5e50ee; --p-l:#f5f3ff; --p-xl:#ebe9fd;
        --border:#e5e7eb; --text:#111827; --muted:#9ca3af; --bg:#f9fafb; --card:#fff;
        --radius:12px; --shadow:0 1px 3px rgba(0,0,0,.08),0 1px 2px rgba(0,0,0,.04);
    }
    #cardIndex { border:none; border-radius:var(--radius); box-shadow:var(--shadow); }
    .trq-wrap { padding:1.5rem; }
    .trq-toolbar { display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.75rem;margin-bottom:1rem; }
    .trq-search-wrap { display:flex;align-items:center;gap:.5rem;background:var(--card);border:1px solid var(--border);border-radius:8px;padding:.3rem .75rem;box-shadow:var(--shadow); }
    .trq-search-wrap i { color:var(--muted);font-size:.85rem; }
    .trq-search { border:none;outline:none;font-size:.8125rem;color:var(--text);background:transparent;width:220px; }

    /* ── Banner PO menunggu dibuatkan Request Teknisi ── */
    .trq-pending { border:1px solid #fcd34d;background:linear-gradient(135deg,#fffbeb,#fef3c7);border-radius:var(--radius);padding:1rem 1.1rem;margin-bottom:1.25rem; }
    .trq-pending-head { display:flex;align-items:center;gap:.55rem;font-size:.85rem;font-weight:700;color:#92400e;margin-bottom:.65rem; }
    .trq-pending-count { background:#f59e0b;color:#fff;border-radius:20px;padding:1px 9px;font-size:.72rem; }
    .trq-pending-list { display:flex;flex-direction:column;gap:.4rem; }
    .trq-pending-row { display:flex;align-items:center;justify-content:space-between;gap:.75rem;flex-wrap:wrap;background:#fff;border:1px solid #fde68a;border-radius:8px;padding:.5rem .75rem; }
    .trq-pending-info { display:flex;align-items:center;gap:.6rem;flex-wrap:wrap;font-size:.78rem;color:var(--text); }
    .btn-make { display:inline-flex;align-items:center;gap:.35rem;background:#f59e0b;color:#fff;border:none;border-radius:7px;padding:.32rem .75rem;font-size:.75rem;font-weight:700;cursor:pointer; }
    .btn-make:hover { background:#d97706; }

    .filter-tabs { display:flex;gap:4px;margin-bottom:1.25rem; }
    .filter-tab { padding:.28rem .875rem;border-radius:20px;font-size:.75rem;font-weight:600;cursor:pointer;border:1.5px solid var(--border);background:var(--card);color:var(--muted);transition:all .15s; }
    .filter-tab.active { background:var(--p);color:#fff;border-color:var(--p); }
    .filter-tab:hover:not(.active) { border-color:var(--p);color:var(--p); }

    .trq-table-wrap { background:var(--card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;box-shadow:var(--shadow); }
    .trq-table-wrap table { width:100%;border-collapse:collapse;font-size:.8125rem; }
    .trq-table-wrap thead tr { background:var(--bg);border-bottom:1px solid var(--border); }
    .trq-table-wrap thead th { padding:.625rem 1rem;font-size:.65rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.6px;white-space:nowrap; }
    .trq-table-wrap tbody tr { border-bottom:1px solid var(--border);transition:background .1s;cursor:pointer; }
    .trq-table-wrap tbody tr:last-child { border-bottom:none; }
    .trq-table-wrap tbody tr:hover { background:var(--p-l); }
    .trq-table-wrap tbody td { padding:.75rem 1rem;vertical-align:middle;color:var(--text); }

    .badge-draft { background:#fef3c7;color:#92400e;padding:3px 10px;border-radius:20px;font-size:.7rem;font-weight:700; }
    .badge-sent { background:#d4f4e2;color:#1a6b3c;padding:3px 10px;border-radius:20px;font-size:.7rem;font-weight:700; }
    .trq-code { font-size:.72rem;color:var(--p-d);background:var(--p-xl);padding:2px 9px;border-radius:5px;font-weight:700; }
    .po-code { font-size:.72rem;color:#1e40af;background:#dbeafe;padding:2px 9px;border-radius:5px;font-weight:700; }
    .trq-date { font-size:.78rem;color:var(--muted); }
    .tech-count { background:var(--p-xl);color:var(--p-d);padding:2px 8px;border-radius:20px;font-size:.72rem;font-weight:700; }
    .btn-proses { display:inline-flex;align-items:center;gap:.3rem;background:var(--p);border:1.5px solid var(--border);border-radius:7px;padding:.25rem .65rem;font-size:.73rem;font-weight:600;color:#fff;cursor:pointer;transition:all .15s; }
    .btn-proses:hover { border-color:var(--p);color:var(--p);background:var(--p-l); }
    .empty-state { text-align:center;padding:4rem 1rem;color:var(--muted); }
    .empty-state .empty-icon { font-size:3rem;margin-bottom:1rem;opacity:.4; }
    @media (max-width:640px){ .trq-wrap{ padding:1rem; } .trq-search{ width:140px; } }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('container'); ?>
<div class="row">
    <div class="col-md-12">

        
        <div class="card" id="cardIndex">
            <div class="trq-wrap">

                
                <?php if(!($viewOnly ?? false) && count($pendingPO) > 0): ?>
                <div class="trq-pending">
                    <div class="trq-pending-head">
                        <i class="fa-solid fa-user-gear"></i>
                        <?php echo e(__('labels.po_awaiting_technician')); ?>

                        <span class="trq-pending-count"><?php echo e(count($pendingPO)); ?></span>
                    </div>
                    <div class="trq-pending-list">
                        <?php $__currentLoopData = $pendingPO; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $po): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="trq-pending-row">
                            <div class="trq-pending-info">
                                <span class="po-code"><?php echo e($po->CodePO); ?></span>
                                <span><?php echo e($po->Supplier); ?></span>
                                <span class="trq-date"><i class="fa-regular fa-calendar fa-xs"></i> <?php echo e($po->TransDate); ?></span>
                                <span class="tech-count"><?php echo e($po->TotalItem); ?> <?php echo e(__('labels.item')); ?></span>
                            </div>
                            <button class="btn-make" onclick="klikCreate(<?php echo e($po->ID); ?>)">
                                <i class="fa-solid fa-plus fa-xs"></i> <?php echo e(__('labels.make_technician_request')); ?>

                            </button>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="trq-toolbar">
                    <div class="trq-search-wrap">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" class="trq-search" id="searchInput"
                               placeholder="<?php echo e(__('labels.ph_find_technician_request')); ?>" oninput="filterTable()">
                    </div>
                </div>

                <div class="filter-tabs">
                    <div class="filter-tab active" onclick="setFilter('all',this)"><?php echo e(__('labels.all')); ?></div>
                    <div class="filter-tab" onclick="setFilter('draft',this)"><?php echo e(__('labels.badge_draft')); ?></div>
                    <div class="filter-tab" onclick="setFilter('submitted',this)"><?php echo e(__('labels.badge_submitted')); ?></div>
                </div>

                <div class="trq-table-wrap">
                    <div class="table-responsive">
                        <table id="trqTable">
                            <thead>
                                <tr>
                                    <th><?php echo e(__('labels.no')); ?></th>
                                    <th><?php echo e(__('labels.technician_request_code')); ?></th>
                                    <th><?php echo e(__('labels.code_po')); ?></th>
                                    <th><?php echo e(__('labels.transdate')); ?></th>
                                    <th><?php echo e(__('labels.supplier')); ?></th>
                                    <th style="text-align:center;"><?php echo e(__('labels.total_technician')); ?></th>
                                    <th style="text-align:center;"><?php echo e(__('labels.status')); ?></th>
                                    <th style="text-align:center;"><?php echo e(__('labels.action')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $st      = $item->Status ?: 'Draft';
                                    $stClass = $st === 'Submitted' ? 'badge-sent' : 'badge-draft';
                                    $stText  = $st === 'Submitted' ? __('labels.badge_submitted') : __('labels.badge_draft');
                                ?>
                                <tr data-status="<?php echo e(strtolower($st)); ?>"
                                    data-search="<?php echo e(strtolower($item->Code.' '.$item->CodePO.' '.$item->Supplier.' '.$item->Remarks)); ?>"
                                    onclick="klikProses('<?php echo e($item->ID); ?>')">
                                    <td style="color:var(--muted);font-size:.75rem;font-weight:600;"><?php echo e($loop->iteration); ?></td>
                                    <td><span class="trq-code"><?php echo e($item->Code); ?></span></td>
                                    <td><span class="po-code"><?php echo e($item->CodePO ?: '-'); ?></span></td>
                                    <td><span class="trq-date"><?php echo e($item->TransDate); ?></span></td>
                                    <td><?php echo e($item->Supplier); ?></td>
                                    <td style="text-align:center;"><span class="tech-count"><?php echo e($item->TotalTech); ?></span></td>
                                    <td style="text-align:center;"><span class="<?php echo e($stClass); ?>"><?php echo e($stText); ?></span></td>
                                    <td style="text-align:center;">
                                        <button class="btn-proses" onclick="klikProses('<?php echo e($item->ID); ?>')">
                                            <i class="fa-solid fa-arrow-right fa-xs"></i> <?php echo e(__('labels.detail')); ?>

                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="8">
                                    <div class="empty-state">
                                        <div class="empty-icon"><i class="fa-solid fa-user-gear"></i></div>
                                        <p><?php echo e(__('messages.no_data')); ?></p>
                                    </div>
                                </td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        
        <div id="tampil"></div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
let currentFilter = 'all';

function setFilter(f, tab){
    currentFilter = f;
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    filterTable();
}

function filterTable(){
    const q = (document.getElementById('searchInput')?.value ?? '').toLowerCase();
    document.querySelectorAll('#trqTable tbody tr[data-status]').forEach(row => {
        const matchSearch = !q || row.dataset.search.includes(q);
        const st = row.dataset.status;
        const matchFilter = currentFilter === 'all' || st === currentFilter;
        row.style.display = (matchSearch && matchFilter) ? '' : 'none';
    });
}

function showForm(){ $('#cardIndex').addClass('d-none'); window.scrollTo({top:0,behavior:'smooth'}); }
function klikBack(){ $('#tampil').html(''); $('#cardIndex').removeClass('d-none'); window.scrollTo({top:0,behavior:'smooth'}); }

// Buka dokumen Request Teknisi yang sudah ada
function klikProses(id_trq){
    $.ajax({
        type:'GET', url:'/Buying/TechnicianRequest/show',
        data:{ id_trq }, dataType:'JSON',
        beforeSend:() => showBlockUI(), complete:() => hideBlockUI(),
        success:function(res){
            if (res.success) { $('#tampil').html(res.data.html); showForm(); }
            else { Swal.fire({ icon:'error', title:lang.failed, text:res.message }); }
        },
        error:function(xhr){ Swal.fire({ icon:'error', title:lang.oops, text:xhr?.responseJSON?.message ?? lang.server_error }); }
    });
}

// Buat dokumen baru dari sebuah PO
function klikCreate(id_po){
    $.ajax({
        type:'GET', url:'/Buying/TechnicianRequest/create',
        data:{ id_po }, dataType:'JSON',
        beforeSend:() => showBlockUI(), complete:() => hideBlockUI(),
        success:function(res){
            if (res.success) { $('#tampil').html(res.data.html); showForm(); }
            else { Swal.fire({ icon:'error', title:lang.failed, text:res.message }); }
        },
        error:function(xhr){ Swal.fire({ icon:'error', title:lang.oops, text:xhr?.responseJSON?.message ?? lang.server_error }); }
    });
}

document.addEventListener('DOMContentLoaded', function(){
    const params = new URLSearchParams(window.location.search);
    const openId = params.get('open');
    const fromPO = params.get('po');
    if (openId)      klikProses(openId);
    else if (fromPO) klikCreate(fromPO);
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/lestari_buying/resources/views/Buying/TechnicianRequest/index.blade.php ENDPATH**/ ?>