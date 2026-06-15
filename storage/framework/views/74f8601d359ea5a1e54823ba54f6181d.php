
<?php $title = 'Request Quotation'; ?>

<?php $__env->startSection('title', $title); ?>

<?php $__env->startSection('Dashboard'); ?>
    <h2 class="m-0"><?php echo e($title); ?></h2>
    <ol class="breadcrumb sm-2">
        <li class="breadcrumb-item"><a href="/">Home</a></li>
        <li class="breadcrumb-item">Buying</li>
        <li class="breadcrumb-item active"><?php echo e($title); ?></li>
    </ol>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
<style>
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button { display: none; }

    :root {
        --p: #6366f1; --p-d: #4f46e5; --p-l: #eff6ff; --p-xl: #dbeafe;
        --success: #10b981; --warning: #f59e0b; --danger: #ef4444;
        --border: #e5e7eb; --text: #111827; --muted: #9ca3af;
        --bg: #f9fafb; --card: #ffffff; --radius: 12px;
        --shadow: 0 1px 3px rgba(0,0,0,.08), 0 1px 2px rgba(0,0,0,.04);
    }

    #cardIndex { border: none; border-radius: var(--radius); box-shadow: var(--shadow); }
    .so-wrap { padding: 1.5rem; }
    .so-toolbar { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: .75rem; margin-bottom: 1rem; }
    .so-left { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }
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

    .badge-null  { background: #f3f4f6; color: #6b7280; padding: 3px 10px; border-radius: 20px; font-size: .7rem; font-weight: 700; }
    .badge-draft { background: #fef3c7; color: #92400e; padding: 3px 10px; border-radius: 20px; font-size: .7rem; font-weight: 700; }
    .badge-sent  { background: #dbeafe; color: #1e40af; padding: 3px 10px; border-radius: 20px; font-size: .7rem; font-weight: 700; }

    .so-code { font-size: .72rem; color: var(--p-d); background: var(--p-xl); padding: 2px 9px; border-radius: 5px; font-weight: 700; }
    .so-remarks-text { font-size: .78rem; color: var(--muted); max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .so-date { font-size: .78rem; color: var(--muted); }

    .btn-proses { display: inline-flex; align-items: center; gap: .3rem; background: transparent; border: 1.5px solid var(--border); border-radius: 7px; padding: .25rem .65rem; font-size: .73rem; font-weight: 600; color: var(--muted); cursor: pointer; transition: all .15s; }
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
                            <input type="text" class="so-search" id="searchInput" placeholder="Find ref no, remarks..." oninput="filterTable()">
                        </div>
                    </div>
                </div>

                <div class="filter-tabs">
                    <div class="filter-tab active" onclick="setFilter('all',this)">All</div>
                    <div class="filter-tab" onclick="setFilter('new',this)">Not Created</div>
                    <div class="filter-tab" onclick="setFilter('draft',this)">Draft</div>
                    <div class="filter-tab" onclick="setFilter('submitted',this)">Submitted</div>
                </div>

                <div class="so-table-wrap">
                    <div class="table-responsive">
                        <table id="soTable">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Ref. No</th>
                                    <th>Date RFQ</th>
                                    <th>Date RPI Final</th>
                                    <th>Remarks</th>
                                    <th style="text-align:center;">Status</th>
                                    <th style="text-align:center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $dataRFQ; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php $sts = strtolower($item->RFQStatus ?? 'new'); ?>
                                <tr data-sw="<?php echo e($item->SW); ?>"
                                    data-status="<?php echo e($sts === '' || $sts === 'null' ? 'new' : $sts); ?>"
                                    data-search="<?php echo e(strtolower($item->Code.' '.($item->RFQRemarks ?? $item->RPIFRemarks ?? '').' '.($item->SW??''))); ?>" onclick="klikProses('<?php echo e($item->SW); ?>')">
                                    <td style="color:var(--muted);font-size:.75rem;font-weight:600;"><?php echo e($loop->iteration); ?></td>
                                    <td><span class="so-code"><?php echo e($item->Code); ?></span></td>
                                    <td><span class="so-date"><?php echo e($item->TransDate ? date('d M Y', strtotime($item->TransDate)) : '-'); ?></span></td>
                                    <td><span class="so-date"><?php echo e($item->DateRPIF ? date('d M Y', strtotime($item->DateRPIF)) : '-'); ?></span></td>
                                    <td><div class="so-remarks-text" title="<?php echo e($item->RFQRemarks ?? $item->RPIFRemarks); ?>"><?php echo e($item->RFQRemarks ?? $item->RPIFRemarks ?? '-'); ?></div></td>
                                    <td style="text-align:center;">
                                        
                                        <?php if($sts==='Submitted'): ?><span class="badge-sent">Submitted</span>
                                        <?php elseif($sts==='Rejected'): ?><span class="badge-rejected">Rejected</span>
                                        <?php elseif($sts==='Draft'): ?><span class="badge-draft">Draft</span>
                                        <?php elseif($sts === 'new'): ?><span class="badge-null">Not Created</span>
                                        <?php else: ?><span class="badge-sent"><?php echo e($item->RFQStatus); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="text-align:center;">
                                        <button class="btn-proses" onclick="klikProses('<?php echo e($item->SW); ?>')">
                                            <i class="fa-solid fa-arrow-right fa-xs"></i> Detail
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="7">
                                    <div class="empty-state">
                                        <div class="empty-icon"><i class="fa-solid fa-paper-plane"></i></div>
                                        <p>No finalized RPI available for Request Quotation.</p>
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
            <?php echo $__env->make('Buying.RequestQuotation.data', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>

var currentFilter = 'all';

function setFilter(f, tab) {
    currentFilter = f;
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    filterTable();
}

// function filterTable() {
//     var q = (document.getElementById('searchInput')?.value ?? '').toLowerCase();
//     document.querySelectorAll('#soTable tbody tr[data-sw]').forEach(function(row) {
        
//         var matchSearch = !q || row.dataset.search.includes(q);
//         var status = row.dataset.status;
//         var matchFilter = currentFilter === 'all' ||
//             (currentFilter === 'new' && (status === 'new' || status === '' || status === 'null')) ||
//             (currentFilter === 'draft' && status === 'draft') ||
//             (currentFilter === 'sent' && status === 'sent');
//         row.style.display = (matchSearch && matchFilter) ? '' : 'none';
//     });
// }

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
    $('#tampil').html('');
    showIndex();
}

function klikProses(id_purchaseinquiry) {
    showForm();
    $.ajax({
        type: 'GET',
        url: "/Buying/RequestQuotation/show",
        data: { id_purchaseinquiry: id_purchaseinquiry },
        dataType: 'JSON',
        beforeSend: function() { showBlockUI(); },
        complete: function() { hideBlockUI(); },
        success: function(res) {
            $('#tampil').html(res.data.html);
        },
        error: function(xhr) {
            Swal.fire({ icon: 'error', title: 'Oops...', text: xhr?.responseJSON?.message ?? 'Server Error' });
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const openSW = new URLSearchParams(window.location.search).get('open');
    if (openSW) klikProses(openSW);
});

</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/lestari_buying/resources/views/Buying/RequestQuotation/index.blade.php ENDPATH**/ ?>