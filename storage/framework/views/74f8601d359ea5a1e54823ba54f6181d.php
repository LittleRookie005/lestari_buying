<?php $title = 'Request Quotation'; ?>

<?php $__env->startSection('title', '$title'); ?>

<?php $__env->startSection('Dashboard'); ?>
    <h2 class="m-0"><?php echo e($title); ?></h2>
    <ol class="breadcrumb sm-2">
        <li class="breadcrumb-item"><a href="/">Home </a></li>
        <li class="breadcrumb-item">Buying </li>
        <li class="breadcrumb-item active"><?php echo e($title); ?> </li>
    </ol>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
<style>

    .bootstrap-select .dropdown-menu {
        z-index: 2055 !important;
        min-width: 0 !important;
    }

    /* biar tidak terlalu lebar */
    .bootstrap-select.show .dropdown-menu {
        width: 100% !important;
        max-width: 100% !important;
    }   
    
    /* samakan tinggi dengan input form-control-sm */
    .bootstrap-select .dropdown-toggle {
        height: calc(1.5em + 0.5rem + 2px) !important;
        padding: 0.25rem 0.5rem !important;
        font-size: 0.875rem !important;
        line-height: 1.5 !important;
        border-radius: 0.2rem !important;
    }    

    .bootstrap-select .bs-searchbox input {
        pointer-events: auto !important;
    }

    #addRowContainer button {
        border-style: dashed;
        color: #6c757d;
        background: #f8f9fa;
    }

    #addRowContainer button:hover {
        background: #e9ecef;
    }   

    .dropzone-row td {
        background: #f8f9fb !important;
        border-top: none !important;
        border-bottom: 2px solid #e0e0e0 !important;
    }

    .attachment-label {
        font-size: 11px;
        color: #6c757d;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 5px;
        font-weight: 500;
    }

    .attachment-label span {
        background: #e9ecef;
        color: #495057;
        padding: 1px 8px;
        border-radius: 20px;
        font-size: 10px;
    }    

    .photo-cell img {
        margin: 4px;
    }

    .photo-cell {
        padding: 4px !important;
    }

    .table-responsive {
        overflow-x: auto !important;
    }

    .dz-button {
        font-size: 12px !important;
        color: #adb5bd !important;
        font-weight: 400 !important;
        border: none !important;
        background: transparent !important;
        padding: 0 !important;
        width: 100% !important;
    }

    .dz-item {
        min-height: unset !important;
    }

    .dz-item .dz-default.dz-message {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
    }

    .dz-item .dz-message svg,
    .dz-item .dz-message > svg {
        display: none !important;
    }    

    .dz-item ~ .dz-message svg,
    .dz-item .dz-message > svg,
    .dz-item > svg,
    .dropzone > svg {
        display: none !important;
    }    

    .dz-item .dz-default.dz-message::before {
        display: none !important;
        content: none !important;
        background-image: none !important;
    }    

    #tabel1 th, #tabel1 td {
        white-space: nowrap;
        /* border: 1px solid black; */
    }

    #tabel2 th, #tabel2 td {
        white-space: nowrap;
        /* border: 1px solid black; */
    }

    .btn-addrow, .btn-delrow {
        width: 28px;
        height: 28px;
        padding: 0;
        line-height: 1;
        border-radius: 50%;
        font-size: 12px;
    }    

    #tabel1 th:nth-child(1), #tabel1 td:nth-child(1) { min-width: 10px; }
    #tabel1 th:nth-child(2), #tabel1 td:nth-child(2) { min-width: 30px; }
    #tabel1 th:nth-child(3), #tabel1 td:nth-child(3) { min-width: 300px; }
    #tabel1 th:nth-child(4), #tabel1 td:nth-child(4) { min-width: 300px; }
    #tabel1 th:nth-child(5), #tabel1 td:nth-child(5) { min-width: 300px; }
    #tabel1 th:nth-child(6), #tabel1 td:nth-child(6) { min-width: 100px; }
    #tabel1 th:nth-child(7), #tabel1 td:nth-child(7) { min-width: 10px; }
    #tabel1 th:nth-child(8), #tabel1 td:nth-child(8) { min-width: 10px; }
    #tabel1 th:nth-child(9), #tabel1 td:nth-child(9) { min-width: 200px; }
    #tabel1 th:nth-child(10), #tabel1 td:nth-child(10) { min-width: 300px; }
    #tabel1 th:nth-child(10), #tabel1 td:nth-child(11) { min-width: 300px; }
    #tabel1 th:nth-child(11), #tabel1 td:nth-child(12) { min-width: 300px; }

    #tabel2 th:nth-child(1), #tabel2 td:nth-child(1) { max-width: 5px; }
    #tabel2 th:nth-child(2), #tabel2 td:nth-child(2) { min-width: 200px; }
    #tabel2 th:nth-child(3), #tabel2 td:nth-child(3) { min-width: 200px; }
    #tabel2 th:nth-child(4), #tabel2 td:nth-child(4) { min-width: 200px; }
    #tabel2 th:nth-child(5), #tabel2 td:nth-child(5) { min-width: 200px; }
    #tabel2 th:nth-child(6), #tabel2 td:nth-child(6) { min-width: 20px; }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('container'); ?>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <?php echo $__env->make('Buying.RequestQuotation.data', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    function klikProses(id_purchaseinquiry){

        data = {
            id_purchaseinquiry: id_purchaseinquiry
        }

        $.ajax({
            type: 'GET',
            url: "/Buying/RequestQuotation/show",
            data: data,
            dataType: 'JSON',
            beforeSend: function() {
                showBlockUI();
            },
            complete: function() {
                hideBlockUI();
            },
            success: function(data) {
                $('#tampil').html(data.data.html);
            },
            error: function(xhr) {
                let message = xhr?.responseJSON?.message == undefined ? "Server Error" : xhr?.responseJSON?.message
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: message,
                })
                return;
            }
        });
    }

    function klikBack(){
        location.reload()
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/lestari_buying/resources/views/Buying/RequestQuotation/index.blade.php ENDPATH**/ ?>