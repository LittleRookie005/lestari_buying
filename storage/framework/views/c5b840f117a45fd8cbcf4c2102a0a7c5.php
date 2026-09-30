


<div class="po-ph js-sticky-toolbar">
    <div class="po-ph-left">
        <button class="btn-vx-out" id="btnBack" onclick="klikBack()">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            
            <span class="d-none d-sm-inline"><?php echo e(__('labels.back')); ?></span>
        </button>

        <button class="btn-vx-out d-none" id="btnCetak" onclick="klikCetak()">
            
            <i class="fa-solid fa-print fa-sm"></i> <?php echo e(__('labels.print')); ?>

        </button>

        
        <div class="assign-bar d-none" id="assignSection">
            <i class="fa-solid fa-user-group assign-inline-icon" title="<?php echo e(__('labels.assigned_to')); ?>"></i>
            <div class="assign-avatars" id="assignAvatars" onclick="openAssignModal()"></div>
            <button type="button" class="assign-add-btn" id="assignAddBtn" onclick="openAssignModal()" title="<?php echo e(__('labels.assign_a_user')); ?>">
                <i class="fa-solid fa-plus"></i>
            </button>
        </div>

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
</div>


<div class="assign-modal-overlay d-none" id="assignModal" onclick="if(event.target===this) closeAssignModal()">
    <div class="assign-modal">
        <div class="assign-modal-head">
            <span><?php echo e(__('labels.assignments')); ?></span>
            <button type="button" class="assign-modal-close" onclick="closeAssignModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="assign-modal-body">
            <label class="assign-modal-label"><?php echo e(__('labels.assign_a_user')); ?></label>
            <div class="assign-input-row">
                <input type="email" id="assignEmailInput" class="assign-input" placeholder="email1@example.com, email2@example.com" onkeydown="if(event.key==='Enter'){event.preventDefault();submitAssign();}">
                <button type="button" class="assign-input-add" id="assignSubmitBtn" onclick="submitAssign()"><?php echo e(__('labels.add')); ?></button>
            </div>
            <div class="assign-modal-note">
                <i class="fa-solid fa-circle-info"></i> <?php echo e(__('labels.email_auto_sent_note')); ?>

            </div>
            <div class="assign-list" id="assignList"></div>
        </div>
    </div>
</div><?php /**PATH /var/www/lestari_buying/resources/views/Buying/SupplierOffer/data.blade.php ENDPATH**/ ?>