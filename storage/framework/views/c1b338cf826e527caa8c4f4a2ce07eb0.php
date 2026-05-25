<div class="card-body pt-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-2 demo-inline-spacing">
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-primary btn-sm" id="btnBaru" onclick="klikBaru()">
                <span class="fas fa-plus me-md-1"></span> &nbsp;Add
            </button>

            <button class="btn btn-danger btn-sm" id="btnBatal" onclick="klikBatal()" disabled>
                <span class="fas fa-times-circle"></span>&nbsp; Cancel
            </button>

            <button class="btn btn-primary btn-sm" id="btnUbah" disabled onclick="klikUbah()">
                <span class="fas fa-edit"></span>&nbsp; Edit
            </button>

            <button class="btn btn-warning btn-sm" id="btnSimpan" onclick="klikSimpan()" disabled>
                <span class="fas fa-save"></span>&nbsp; Save
            </button>

            <button class="btn btn-dark btn-sm" id="btnPosting" onclick="klikPosting()" disabled>
                <span class="fa-regular fa-paper-plane"></span>&nbsp;Submit
            </button>

            <button class="btn btn-info btn-sm" id="btnCetak" onclick="klikCetak()" disabled>
                <span class="fa-solid fa-print"></span>&nbsp;Cetak
            </button>
            <input type="hidden" name="action" id="action" value="">
        </div>
        <div class="ms-md-auto mt-2" style="min-width:200px;">
            <div class="input-group input-group-merge">
                <span class="input-group-text">
                    <i class="bx bx-search"></i>
                </span>
                <input type="number" class="form-control" name="idcari" id="idcari" onchange="klikLihat()" placeholder="Cari" autocomplete="off" list="listPurchaseInqury">
            </div>
            <datalist class="text-warning" id="listPurchaseInqury">
                <?php if($rowCount > 0): ?>
                    <?php $__currentLoopData = $getData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dataOK): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value=<?php echo e($dataOK->SW); ?>><?php echo e($dataOK->SW); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </datalist>
        </div>
    </div>    

    <hr class="my-2 mx-2" style="height:5px;">

    <div class="row g-2 mb-2">
        <div class="col-12 col-md-4">
            <label class="form-label fw-bold">ID</label>
            <input class="form-control form-control-sm" type="text" id="id_purchaseinquiry" readonly>
        </div>
        <div class="col-12 col-md-4">
            <label class="form-label fw-bold">TransDate</label>
            <input class="form-control form-control-sm" type="date" id="tanggal" value="<?php echo e($tanggal); ?>" disabled>
        </div>
        <div class="col-12 col-md-4">
            <label class="form-label fw-bold">Status</label>
            <input class="form-control form-control-sm" type="text" id="status" disabled>
        </div>
    </div>
    <div class="mb-2">
        <label class="form-label fw-bold">Remarks</label>
        <textarea class="form-control form-control-sm" id="catatan" rows="1" disabled></textarea>
    </div>    

    <hr class="my-2 mx-2" style="height:1px;">
    
    <div class="row">
        <div class="col-md-12">
            <div id="tampil">
                <form id="form1" autocomplete="off" enctype="multipart/form-data">
                    <div class="table-responsive text-nowrap">
                        <table class="table table-sm" id="tabel1" width="100%" disabled>
                            <thead class="table-secondary">
                                <tr style="text-align: center">
                                    <th width="3%">NO.</th>
                                    <th>Photo</th>
                                    <th>Photo Chinese</th>
                                    <th>Product Name</th>
                                    <th>Product Chinese Name</th>
                                    <th>Qty</th>
                                    <th>UOM</th>
                                    <th>Currency</th>
                                    <th>Price</th>
                                    <th>Supplier</th>
                                    <th>Remarks</th>
                                    <th>Attachment</th>
                                    <th>Attachment Supplier</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                            </tbody>
                        </table>
                        <div id="addRowContainer" class="text-left mt-2">
                            <button type="button" class="btn btn-light btn-sm border" onclick="newRow()" disabled id="newrow">
                                <i class="fas fa-plus"></i> Add Row
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div> 
</div>
<head>
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
          display: none;
        }
    </style>
</head><?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseInquiry/data.blade.php ENDPATH**/ ?>