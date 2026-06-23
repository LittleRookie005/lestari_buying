<?php $title = __('labels.purchase_order'); ?>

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
    #tabel1 th, #tabel1 td {
        white-space: nowrap;
        color: black;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('container'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <?php echo $__env->make('Buying.PurchaseOrder.data', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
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
    document.querySelectorAll('#poTable tbody tr[data-id]').forEach(row => {
        // const matchSearch = !q || row.dataset.search.includes(q);
        // const statusPO    = row.dataset.statusPo;
        // const matchFilter = currentFilter === 'all'
        //     || (currentFilter === 'draft' && statusPO === 'draft')
        //     || (currentFilter === 'sent'  && statusPO === 'sent');
        // row.style.display = matchSearch && matchFilter ? '' : 'none';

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
        } else if (currentFilter === 'sent') {
            // Sent = everything except new, draft, rejected
            matchFilter = (status !== 'new' && status !== '' && status !== 'null' && status !== 'draft' && status !== 'rejected');
        }

        row.style.display = (matchSearch && matchFilter) ? '' : 'none';
    });
}

// ── Tombol Add: buka form PO kosong ───────────────────────────
function klikAddPO() {
    $.ajax({
        type: 'GET', url: '/Buying/PurchaseOrder/create',
        dataType: 'JSON',
        beforeSend: () => showBlockUI(),
        complete  : () => hideBlockUI(),
        success(res) {
            if (res.success) {
                $('#tampil').html(res.data.html);
                $('.po-index-wrap').addClass('d-none');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                Swal.fire({ icon:'error', title:<?php echo json_encode(__('messages.title_error'), 15, 512) ?>, text: res.message });
            }
        },
        error(xhr) {
            Swal.fire({ icon:'error', title:<?php echo json_encode(__('messages.title_oops'), 15, 512) ?>, text: xhr?.responseJSON?.message ?? <?php echo json_encode(__('messages.server_error'), 15, 512) ?> });
        }
    });
}

// ── Tombol Proses: buka form PO yang sudah ada ────────────────
function klikProses(id_po) {
    $.ajax({
        type: 'GET', url: '/Buying/PurchaseOrder/show',
        data: { id_po: id_po },
        dataType: 'JSON',
        beforeSend: () => showBlockUI(),
        complete  : () => hideBlockUI(),
        success(res) {
            if (res.success) {
                $('#tampil').html(res.data.html);
                $('.po-index-wrap').addClass('d-none');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                Swal.fire({ icon:'error', title:<?php echo json_encode(__('messages.title_error'), 15, 512) ?>, text: res.message });
            }
        },
        error(xhr) {
            Swal.fire({ icon:'error', title:<?php echo json_encode(__('messages.title_oops'), 15, 512) ?>, text: xhr?.responseJSON?.message ?? <?php echo json_encode(__('messages.server_error'), 15, 512) ?> });
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const openSW = new URLSearchParams(window.location.search).get('open');
    if (openSW) klikProses(openSW);
});

function klikBack() {
    document.getElementById('tampil').innerHTML = '';
    $('.po-index-wrap').removeClass('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseOrder/index.blade.php ENDPATH**/ ?>