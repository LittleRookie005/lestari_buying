<div class="col-lg-12 p-2 order-0">
    <div class="card">
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table class="table table-sm" id="tabel1" width="100%">
                    <thead class="table-secondary">
                        <tr style="text-align: center">
                            <th width="5%">NO.</th>
                            <th>Ref. No</th>
                            <th>Date Purchase Information</th>
                            <th>Remarks Purchase Information</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $getData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="text-center baris" id="baris_<?php echo e($loop->iteration); ?>">
                            <td class="m-0 p-0">
                                <input type="text" class="form-control form-control-sm fs-6 w-100 text-center no" style="color: black;" data-style="border" name="no[]" readonly="" value="<?php echo e($loop->iteration); ?>">
                            </td>
                            <td class="m-0 p-0 text-center">
                                <input type="text" class="form-control form-control-sm fs-6 w-100 refno" style="color: black;" data-style="border" name="refno[]" id="refno_<?php echo e($loop->iteration); ?>" value="<?php echo e($item->Code); ?>" readonly>
                                <input type="hidden" name="id_purcahseinquiry[]" id="id_purcahseinquiry_<?php echo e($loop->iteration); ?>" value="<?php echo e($item->SW); ?>">
                            </td>
                            <td class="m-0 p-0">
                                <input type="text" class="form-control form-control-sm fs-6 w-100 text-center tanggal" style="color: black;" data-style="border" name="tanggal[]" value="<?php echo e($item->TransDate); ?>" id="tanggal_<?php echo e($loop->iteration); ?>" readonly>
                            </td>                  
                            <td class="m-0 p-0">
                                <input type="text" class="form-control form-control-sm fs-6 w-100 text-center remarks" style="color: black;" data-style="border" name="remarks[]" value="<?php echo e($item->Remarks); ?>" id="remarks_<?php echo e($loop->iteration); ?>" readonly>
                            </td>                  
                            <td class="m-0 p-0">
                                <input type="text" class="form-control form-control-sm fs-6 w-100 text-center status" style="color: black;" data-style="border" name="status[]" value="<?php echo e($item->Status); ?>" id="status_<?php echo e($loop->iteration); ?>" readonly>
                            </td>                  
                            <td class="m-0 p-0">
                                <button type="button" class="btn btn-info me-3 btn-sm cetak" onclick="klikCetakInfo(<?php echo e($item->SW); ?>)">
                                    <i class="fa-solid fa-print"></i>
                                </button>
                                <button type="button" class="btn btn-success btn-sm proses" onclick="klikDetailInfo(<?php echo e($item->SW); ?>)">
                                    <i class="fa-solid fa-right-long"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                                
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div><?php /**PATH /var/www/lestari_buying/resources/views/layouts/InformasiPurchaseInformation/infopurchaseinformation.blade.php ENDPATH**/ ?>