


<div class="po-ph">
    <div class="po-ph-left">
        <button class="btn-vx-out" id="btnBack" onclick="klikBack()">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            
            <span class="d-none d-sm-inline"><?php echo e(__('labels.back')); ?></span>
        </button>

        <button class="btn-vx-out d-none" id="btnCetak" onclick="klikCetak()">
            
            <i class="fa-solid fa-print fa-sm"></i> <?php echo e(__('labels.print')); ?>

        </button>

        <button class="btn-vx btn-vx-save d-none" id="btnSimpan" onclick="klikSimpan()">
            
            <i class="fa-solid fa-floppy-disk fa-sm"></i> <?php echo e(__('labels.save')); ?>

        </button>

        <button class="btn-vx-out d-none" id="btnUbah" onclick="klikUbah()">
            
            <i class="fa-solid fa-pen fa-sm"></i>  <?php echo e(__('labels.edit')); ?>

        </button>

        <input type="hidden" id="action" value="">
        <input type="hidden" id="id_purchaseinquiry" value="">
        
    </div>

    <div>
        <button class="btn-vx btn-vx-submit d-none" id="btnPosting" onclick="klikPosting()">
            <i class="fa-solid fa-paper-plane fa-sm"></i>
            <span class="d-none d-sm-inline"><?php echo e(__('labels.submit')); ?> &amp; <?php echo e(__('labels.send')); ?></span>
            <span class="d-sm-none"><?php echo e(__('labels.submit')); ?></span>
            
        </button>
    </div>
</div>


<div class="form-fields-wrap">
    <div class="field-group">
        <div>
            <span class="field-label"><?php echo e(__('labels.doc_no')); ?></span>
            <input class="field-input" type="text" id="refno" readonly placeholder="-">
        </div>
        <div>
            <span class="field-label"><?php echo e(__('labels.trans_date')); ?></span>
            <input class="field-input" type="date" id="tanggal" value="<?php echo e($tanggal); ?>">
        </div>
        <div>
            <span class="field-label"><?php echo e(__('labels.status')); ?></span>
            <input class="field-input" type="text" id="status" disabled placeholder="-">
        </div>
        <div>
            <span class="field-label"><?php echo e(__('labels.id')); ?></span>
            <input class="field-input" type="text" id="id_supplier_offer" disabled>
        </div>
    </div>
    <div>
        <span class="field-label"><?php echo e(__('labels.remarks')); ?></span>
        <textarea class="field-input field-textarea" id="catatan" rows="2"></textarea>
    </div>
    
</div>


<div class="table-section">
    <div class="table-section-header">
        
        <span class="table-section-title"><i class="fa-solid fa-list fa-xs" style="color:#92400e;margin-right:.4rem;"></i><?php echo e(__('labels.items')); ?></span>
    </div>
    <div id="tampil">
        
        <div class="empty-state">
            <div class="empty-icon"><i class="fa-solid fa-hand-pointer"></i></div>
            <p>Please select a Purchase Information record from the list.</p>
        </div>
    </div>
</div><?php /**PATH /var/www/lestari_buying/resources/views/Buying/SupplierOffer/data.blade.php ENDPATH**/ ?>