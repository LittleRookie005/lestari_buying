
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

    :root {
        /* --p: #6366f1;
        --p-d: #2563eb; */
        --p: #6366f1;
        --p-d: #4f46e5;
        --p-l: #eff6ff;
        --p-xl: #dbeafe;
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

    .so-code { font-size: .72rem; color: var(--p-d); background: var(--p-xl); padding: 2px 9px; border-radius: 5px; font-weight: 700; }
    .so-remarks-text { font-size: .78rem; color: var(--muted); max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .so-date { font-size: .78rem; color: var(--muted); }

    .btn-proses {
        display: inline-flex; align-items: center; gap: .3rem;
        background: transparent; border: 1.5px solid var(--border);
        border-radius: 7px; padding: .25rem .65rem;
        font-size: .73rem; font-weight: 600; color: var(--muted);
        cursor: pointer; transition: all .15s;
    }
    .btn-proses:hover { border-color: var(--p); color: var(--p); background: var(--p-l); }

    .empty-state { text-align: center; padding: 4rem 1rem; color: var(--muted); }
    .empty-state .empty-icon { font-size: 3rem; margin-bottom: 1rem; opacity: .4; }
    .empty-state p { font-size: .875rem; }

    #cardForm { border: none; border-radius: var(--radius); box-shadow: var(--shadow); }

    .po-ph { display:flex;align-items:center;justify-content:space-between;padding:.625rem 1.25rem;background:#fff;border-bottom:1px solid #dbdade;flex-wrap:wrap;gap:.5rem; }
    .po-ph-left { display:flex;align-items:center;gap:.5rem;flex-wrap:wrap; }
    .btn-vx { display:inline-flex;align-items:center;gap:.375rem;padding:.4rem .875rem;border-radius:6px;font-size:.8125rem;font-weight:600;cursor:pointer;border:none;white-space:nowrap;transition:background .15s; }
    .btn-vx-out { background:transparent;color:black;border:1px solid #dbdade;border-radius:6px;padding:.4rem .875rem;font-size:.8125rem;font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;white-space:nowrap;transition:all .15s; }
    .btn-vx-out:hover { border-color:var(--p);color:var(--p); }
    .btn-vx-save   { background:#28c76f;color:#fff; }
    .btn-vx-save:hover   { background:#22a85f; }
    .btn-vx-submit { background:var(--p);color:#fff; }
    .btn-vx-submit:hover { background:var(--p-d);box-shadow:0 4px 12px rgba(59,130,246,.35); }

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

    .photo-cell img { margin: 4px; }
    .photo-cell { padding: 4px !important; }

    @media (max-width:640px) {
        .so-wrap { padding: 1rem; }
        .po-ph { padding-left:.875rem;padding-right:.875rem; }
        .table-section { padding-left:.875rem;padding-right:.875rem; }
        .form-fields-wrap { padding: 1rem .875rem; }
    }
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
                    <div class="filter-tab" onclick="setFilter('sent',this)">Sent</div>
                </div>

                <div class="so-table-wrap">
                    <div class="table-responsive">
                        <table id="soTable">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Ref. No</th>
                                    <th>TransDate RPI</th>
                                    <th>Remarks</th>
                                    <th style="text-align:center;">Status RFQ</th>
                                    <th style="text-align:center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $dataRFI; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php $sts = strtolower($item->Status ?? 'new'); ?>
                                <tr data-sw="<?php echo e($item->SW); ?>"
                                    data-status="<?php echo e($sts === '' || $sts === 'null' ? 'new' : $sts); ?>"
                                    data-search="<?php echo e(strtolower($item->Code.' '.($item->Remarks??'').' '.($item->SW??''))); ?>">
                                    <td style="color:var(--muted);font-size:.75rem;font-weight:600;"><?php echo e($loop->iteration); ?></td>
                                    <td><span class="so-code"><?php echo e($item->Code); ?></span></td>
                                    <td><span class="so-date"><?php echo e($item->TransDate ? date('d M Y', strtotime($item->TransDate)) : '-'); ?></span></td>
                                    <td><div class="so-remarks-text" title="<?php echo e($item->Remarks); ?>"><?php echo e($item->Remarks ?: '-'); ?></div></td>
                                    <td style="text-align:center;">
                                        
                                        <?php if($sts === 'sent'): ?><span class="badge-sent">Sent</span>
                                        <?php elseif($sts === 'draft'): ?><span class="badge-draft">Draft</span>
                                        <?php elseif($sts === 'new'): ?><span class="badge-null">Not Created</span>
                                        <?php elseif($sts === 'rejected'): ?><span class="badge-rejected">Rejected</span>
                                        <?php else: ?><span class="badge-sent"><?php echo e($item->Status); ?></span>
                                        <?php endif; ?>                                        
                                    </td>
                                    <td style="text-align:center;">
                                        <button class="btn-proses" onclick="klikProses('<?php echo e($item->SW); ?>')">
                                            <i class="fa-solid fa-arrow-right fa-xs"></i> Detail
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="6">
                                    <div class="empty-state">
                                        <div class="empty-icon"><i class="fa-solid fa-paper-plane"></i></div>
                                        <p>No Purchase Request Information is available for RFQ.</p>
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

        // let matchFilter = false;
        // if (currentFilter === 'all') {
        //     matchFilter = true;
        // } else if (currentFilter === 'new') {
        //     matchFilter = (status === 'new' || status === '' || status === 'null');
        // } else if (currentFilter === 'sent') {
        //     matchFilter = (status !== 'new' && status !== '' && status !== 'null');
        // }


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
    ['btnSimpan','btnUbah','btnPosting','btnCetak'].forEach(id => {
        document.getElementById(id)?.classList.add('d-none');
    });
    $('#refno').val('');
    $('#tanggal').val('');
    $('#catatan').val('');
    $('#status').val('');
    $('#id_purchaseinquiry').val('');
    $('#tampil').html('');
    $('#action').val('');
    showIndex();
}

function klikProses(id_purchaseinquiry) {
    showForm();

    ['btnSimpan','btnUbah','btnPosting','btnCetak'].forEach(id => {
        document.getElementById(id)?.classList.add('d-none');
    });

    $.ajax({
        type: 'GET',
        url: "/Buying/RequestQuotation/show",
        data: { id_purchaseinquiry },
        dataType: 'JSON',
        beforeSend: () => showBlockUI(),
        complete: () => hideBlockUI(),
        success: function(data) {
            $('#tampil').html(data.data.html);
            $('#refno').val(data.data.header.Code ?? '');
            $('#id_purchaseinquiry').val(data.data.header.SW ?? '');
            console.log(data.data);
            
            // let status = data.data.header.StatusRFQ;
            let status = data.data.header.Status;

            if (status === null || status === '' || status === undefined) {
                $('#action').val('simpan');
                let today = new Date();
                $('#tanggal').val(`${today.getFullYear()}-${String(today.getMonth()+1).padStart(2,'0')}-${String(today.getDate()).padStart(2,'0')}`);
                $('#tanggal').prop('disabled', false);
                $('#catatan').prop('disabled', false);
                $('#catatan').val('');
                $('#status').val('');

                document.getElementById('btnPosting')?.classList.remove('d-none');
            } else {
                $('#status').val(status);
                $('#catatan').val(data.data.header.Remarks ?? '');
                $('#tanggal').val(data.data.header.TransDate ?? '');
                $('#tanggal').prop('disabled', true);
                $('#catatan').prop('disabled', true);

                document.getElementById('btnCetak')?.classList.remove('d-none');
            }

            // Style fix for selectpicker
            $('.unit, .currency').each(function() {
                $(this).closest('.bootstrap-select').find('.dropdown-toggle').css({
                    'color': 'black', 'opacity': '1', 'background-color': 'white', '-webkit-text-fill-color': 'black'
                });
            });
        },
        error: function(xhr) {
            Swal.fire({ icon: 'error', title: 'Oops...', text: xhr?.responseJSON?.message ?? 'Server Error' });
        }
    });
}

function klikPosting() {
    let id = $('#id_purchaseinquiry').val();
    if (!id) return Swal.fire({ icon: 'error', title: 'Oops...', text: 'Data not found.' });

    Swal.fire({
        title: 'Submit RFQ',
        html: '<input id="swal_email" class="swal2-input" type="email" placeholder="Email Supplier">',
        showCancelButton: true,
        confirmButtonText: 'Submit & Send Email',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#6366f1',
        cancelButtonColor: '#6b7280',
        preConfirm: () => {
            let email = document.getElementById('swal_email').value;
            if (!email) { Swal.showValidationMessage('Email cannot be null'); return false; }
            return { email };
        }
    }).then(result => {
        if (!result.isConfirmed) return;
        $.ajax({
            type: 'POST', url: '/Buying/RequestQuotation/submit',
            data: {
                id_purchaseinquiry: id,
                tanggal: $('#tanggal').val(),
                catatan: $('#catatan').val(),
                email_tujuan: result.value.email,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: () => showBlockUI(),
            complete: () => hideBlockUI(),
            success(res) { Swal.fire({ icon: 'success', title: 'Success', text: res.message }).then(() => klikProses(id)); },
            error(xhr) { Swal.fire({ icon: 'error', title: 'Oops...', text: xhr.responseJSON?.message }); }
        });
    });
}

function klikCetak() {
    let id = $('#id_purchaseinquiry').val();
    window.open(`/Buying/RequestQuotation/print?id_purchaseinquiry=${id}`, '_blank');
}

</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/lestari_buying/resources/views/Buying/RequestQuotation/index.blade.php ENDPATH**/ ?>