<style>
    .po-wrap { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }
    .po-ph { display:flex;align-items:center;justify-content:space-between;padding:.625rem 1.25rem;background:#fff;border-bottom:1px solid #dbdade;flex-wrap:wrap;gap:.5rem; }
    .po-ph-left { display:flex;align-items:center;gap:.5rem;flex-wrap:wrap; }
    .btn-vx { display:inline-flex;align-items:center;gap:.375rem;padding:.4rem .875rem;border-radius:6px;font-size:.8125rem;font-weight:600;cursor:pointer;border:none;white-space:nowrap;transition:background .15s; }
    .btn-vx-out { background:transparent;color:black;border:1px solid #dbdade;border-radius:6px;padding:.4rem .875rem;font-size:.8125rem;font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;white-space:nowrap;transition:all .15s; }
    .btn-vx-out:hover { border-color:#7367f0;color:#7367f0; }
    .btn-vx-save   { background:#28c76f;color:#fff; }
    .btn-vx-save:hover   { background:#22a85f; }
    .btn-vx-update { background:#ff9f43;color:#fff; }
    .btn-vx-submit { background:#7367f0;color:#fff; }
    .btn-vx-submit:hover { background:#5e50ee;box-shadow:0 4px 12px rgba(115,103,240,.35); }
    .btn-vx-getitems { background:#7367f0;color:#fff; }
    .btn-vx-getitems:hover { background:#5e50ee; }
    .approve-bar { display:inline-flex;align-items:center;gap:.5rem; }
    .badge-waiting { display:inline-flex;align-items:center;gap:.375rem;background:#fff4e5;color:#e08600;border:1px solid #ffd8a8;border-radius:6px;padding:.35rem .75rem;font-size:.8125rem;font-weight:600; }
    .badge-approved { display:inline-flex;align-items:center;gap:.375rem;background:#e6f7ee;color:#1f9254;border:1px solid #b7e4c7;border-radius:6px;padding:.35rem .75rem;font-size:.8125rem;font-weight:600; }
    .po-doc { background:#fff;border-bottom:1px solid #dbdade;padding:.875rem 1.25rem; }
    .po-field-grid { display:grid;grid-template-columns:repeat(6,1fr);gap:.625rem; }
    .po-field-grid-4 { display:grid;grid-template-columns:repeat(4,1fr);gap:.625rem; }
    .po-fld label { display:block;font-size:.67rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px; }
    .po-fld input,.po-fld select,.po-fld textarea { width:100%;padding:.3rem .6rem;font-size:.8rem;border:1px solid #dbdade;border-radius:6px;color:#2c2738;background:#fff;transition:border-color .15s; }
    .po-fld select:disabled { background:#f8f7fa;color:black;cursor:not-allowed; }
    .po-fld textarea[readonly] { background:#f8f7fa;color:black;cursor:not-allowed; }
    .po-fld input:focus,.po-fld select:focus,.po-fld textarea:focus { outline:none;border-color:#7367f0;box-shadow:0 0 0 2px rgba(115,103,240,.12); }
    .po-fld input[readonly] { background:#f8f7fa;color:black; }
    .po-fld textarea { resize:vertical;min-height:52px; }
    .po-section-title { font-size:.7rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;padding:.75rem 1.25rem .375rem;border-top:1px solid #dbdade;display:flex;align-items:center;justify-content:space-between;gap:.5rem;flex-wrap:wrap; }
    .po-tbl-outer { margin:.875rem 1.25rem;border:1px solid #dbdade;border-radius:10px;overflow:hidden; }
    .po-tbl-scroll { overflow-x:auto; }
    .po-tbl { width:100%;border-collapse:collapse;font-size:.8rem;min-width:1100px; }
    .po-tbl thead tr { background:linear-gradient(90deg,#f3f1ff,#faf9ff);border-bottom:2px solid #e5e1fd; }
    .po-tbl thead th { padding:.5rem .75rem;font-size:.67rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap;text-align:center; }
    .po-tbl thead th.th-l { text-align:left; }
    .po-tbl tbody tr { border-bottom:1px solid #dbdade;transition:background .1s; }
    .po-tbl tbody tr:last-child { border-bottom:none; }
    .po-tbl tbody tr:hover { background:#faf9ff; }
    .po-tbl tbody td { padding:.45rem .6rem;vertical-align:middle;text-align:center; }
    .po-tbl tbody td.td-l { text-align:left; }
    .tbl-inp { width:100%;padding:.3rem .5rem;font-size:.8rem;border:1px solid #dbdade;border-radius:6px;color:#2c2738;background:#fff; }
    .tbl-inp:focus { outline:none;border-color:#7367f0;box-shadow:0 0 0 2px rgba(115,103,240,.12); }
    .tbl-inp[readonly],.tbl-inp:disabled { background:#f8f7fa;color:black;cursor:not-allowed; }
    .tbl-sel { width:100%;padding:.3rem .4rem;font-size:.8rem;border:1px solid #dbdade;border-radius:6px;color:#2c2738;background:#fff; }
    .tbl-sel:disabled { background:#f8f7fa;color:black;cursor:not-allowed; }
    .item-no-badge { width:24px;height:24px;background:#7367f0;color:#fff;border-radius:50%;font-size:11px;font-weight:700;display:inline-flex;align-items:center;justify-content:center; }
    .photo-thumb { width:44px;height:44px;object-fit:cover;border-radius:6px;border:1px solid #dbdade;cursor:pointer;transition:transform .15s; }
    .photo-thumb:hover { transform:scale(1.08); }
    .no-photo { width:44px;height:44px;background:#f5f5f5;border-radius:6px;border:1px dashed #dbdade;display:flex;align-items:center;justify-content:center;font-size:9px;color:black;text-align:center;line-height:1.3;margin:0 auto; }
    .total-cell { font-weight:700;color:#7367f0; }
    .btn-del-row { background:#fef2f2;color:#dc2626;border:1px solid #fecaca;border-radius:6px;width:28px;height:28px;cursor:pointer;font-size:12px;display:inline-flex;align-items:center;justify-content:center; }
    .btn-del-row:hover { background:#dc2626;color:#fff; }
    .quo-tag { font-size:.66rem;font-weight:700;color:#1e40af;background:#dbeafe;padding:1px 6px;border-radius:4px;white-space:nowrap; }
    .po-action-bar { margin:.5rem 1.25rem 1.25rem;padding:.75rem 1.25rem;background:#fff;border:1px solid #dbdade;border-radius:10px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem; }
    .badge-draft { background:#fff0e0;color:#854F0B;padding:2px 10px;border-radius:20px;font-size:.72rem;font-weight:600; }
    .badge-sent  { background:#d4f4e2;color:#1a6b3c;padding:2px 10px;border-radius:20px;font-size:.72rem;font-weight:600; }
    .po-empty-items { text-align:center;padding:2.25rem 1rem;color:#a8aaae;font-size:.82rem; }
    .po-empty-items i { font-size:2rem;display:block;margin-bottom:.5rem; }

    /* Modal Get Items */
    .gi-toolbar { display:flex;gap:.5rem;align-items:center;margin-bottom:.75rem;flex-wrap:wrap; }
    .gi-search { flex:1;min-width:160px;padding:.35rem .7rem;font-size:.8rem;border:1px solid #dbdade;border-radius:6px; }
    .gi-search:focus { outline:none;border-color:#7367f0; }
    .gi-tbl { width:100%;border-collapse:collapse;font-size:.78rem; }
    .gi-tbl thead th { position:sticky;top:0;background:#f3f1ff;padding:.4rem .55rem;font-size:.66rem;font-weight:700;text-transform:uppercase;color:#5e50ee;text-align:left;border-bottom:2px solid #e5e1fd;z-index:1; }
    .gi-tbl tbody td { padding:.4rem .55rem;border-bottom:1px solid #ededed;vertical-align:middle; }
    .gi-tbl tbody tr:hover { background:#faf9ff; }
    .gi-scroll { max-height:46vh;overflow:auto;border:1px solid #dbdade;border-radius:8px; }
    .gi-chk { width:15px;height:15px;accent-color:#7367f0;cursor:pointer; }

    @media (max-width:640px) {
        .po-field-grid { grid-template-columns:1fr 1fr; }
        .po-field-grid-4 { grid-template-columns:1fr; }
        .po-tbl-outer,.po-action-bar { margin-left:.875rem;margin-right:.875rem; }
        .po-ph,.po-doc { padding-left:.875rem;padding-right:.875rem; }
    }

    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button { display: none; }

    /* ── Request Teknisi (checkbox di doc-info) ── */
    .po-reqtech { display:flex;align-items:center;gap:.55rem;margin-top:.625rem;padding:.5rem .75rem;border:1px dashed #dbdade;border-radius:8px;background:#fbfaff;flex-wrap:wrap; }
    .po-reqtech input[type=checkbox] { width:16px;height:16px;accent-color:#7367f0;cursor:pointer;flex-shrink:0; }
    .po-reqtech label { font-size:.8rem;font-weight:700;color:#2c2738;cursor:pointer;margin:0; }
    .po-reqtech .rt-hint { font-size:.72rem;color:#a8aaae; }
    .po-reqtech input[type=checkbox]:disabled { cursor:not-allowed; }
    .rt-badge { display:inline-flex;align-items:center;gap:.35rem;background:#fff4e5;color:#c76e00;border:1px solid #ffd8a8;border-radius:20px;padding:2px 10px;font-size:.72rem;font-weight:700; }
    .rt-link { font-size:.75rem;font-weight:600;color:#7367f0;text-decoration:none; }
    .rt-link:hover { text-decoration:underline; }

    /* ── Assign To (gaya ERPNext) — tanpa remove/reopen & tanpa assign-by ── */
    .assign-bar { display: flex; align-items: center; gap: .4rem; padding: 0 .25rem; }
    .assign-inline-icon { color: #9ca3af; font-size: .85rem; }
    .assign-avatars { display: inline-flex; align-items: center; cursor: pointer; }
    .assign-avatars:empty::after { content: attr(data-empty); font-size: .78rem; color: #9ca3af; font-style: italic; }
    .assign-avatar {
        width: 30px; height: 30px; border-radius: 50%; margin-left: -8px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: .7rem; font-weight: 700; color: #fff; text-transform: uppercase;
        border: 2px solid #fff; box-shadow: 0 0 0 1px rgba(0,0,0,.06);
    }
    .assign-avatar:first-child { margin-left: 0; }
    .assign-add-btn {
        width: 30px; height: 30px; border-radius: 50%;
        border: 1.5px dashed #e5e7eb; background: #fff; color: #9ca3af;
        display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: .75rem; transition: all .15s;
    }
    .assign-add-btn:hover { border-color: #6366f1; color: #6366f1; background: #eef2ff; }

    .assign-modal-overlay { position: fixed; inset: 0; z-index: 20000; background: rgba(17,24,39,.55); display: flex; align-items: center; justify-content: center; padding: 1rem; }
    .swal2-container { z-index: 30000 !important; }
    .assign-modal { background: #fff; width: 100%; max-width: 420px; border-radius: 12px; box-shadow: 0 20px 50px rgba(0,0,0,.3); overflow: hidden; animation: assignPop .15s ease; }
    @keyframes assignPop { from { transform: scale(.96); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    .assign-modal-head { display: flex; align-items: center; justify-content: space-between; padding: .85rem 1.1rem; border-bottom: 1px solid #e5e7eb; font-size: .95rem; font-weight: 700; color: #111827; }
    .assign-modal-close { border: none; background: transparent; color: #9ca3af; cursor: pointer; font-size: 1rem; }
    .assign-modal-close:hover { color: #111827; }
    .assign-modal-body { padding: 1.1rem; }
    .assign-modal-label { font-size: .72rem; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: .5px; margin-bottom: .35rem; display: block; }
    .assign-input-row { display: flex; gap: .5rem; }
    .assign-input { flex: 1; padding: .5rem .75rem; border: 1.5px solid #e5e7eb; border-radius: 8px; font-size: .85rem; color: #111827; }
    .assign-input:focus { outline: none; border-color: #6366f1; }
    .assign-input-add { padding: .5rem 1rem; border: none; border-radius: 8px; background: #6366f1; color: #fff; font-weight: 600; font-size: .82rem; cursor: pointer; }
    .assign-input-add:hover { background: #4f46e5; }
    .assign-input-add:disabled { opacity: .6; cursor: progress; }
    .assign-modal-note { display: flex; align-items: center; gap: .4rem; font-size: .73rem; color: #9ca3af; margin: .55rem 0 .25rem; }
    .assign-modal-note i { color: #6366f1; }
    .assign-list { margin-top: .5rem; max-height: 260px; overflow-y: auto; }
    .assign-row { display: flex; align-items: center; gap: .6rem; padding: .55rem .25rem; border-top: 1px solid #e5e7eb; }
    .assign-row:first-child { border-top: none; }
    .assign-row .assign-avatar { margin-left: 0; width: 32px; height: 32px; }
    .assign-row-info { flex: 1; min-width: 0; }
    .assign-row-email { font-size: .82rem; font-weight: 600; color: #111827; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .assign-empty { text-align: center; color: #9ca3af; font-size: .8rem; padding: 1rem 0; font-style: italic; }
    .assign-mail-badge { font-size: .85rem; }
    .assign-mail-badge.sent   { color: #10b981; }
    .assign-mail-badge.failed { color: #ef4444; }
    .assign-mail-badge.none   { color: #9ca3af; }
</style>

<div class="po-wrap">

<?php
    // Mapping status -> tampilan lintas bahasa (value DB tidak diubah).
    // Teks status di-resolve via StatusTracker::statusLabel() agar konsisten di semua
    // bahasa (mis. Fully Invoiced / Partial Invoice / Fully Delivered / Closed, dll).
    $poStText = empty($Header->StatusPO)
        ? __('labels.badge_new')
        : \App\Helpers\StatusTracker::statusLabel($Header->StatusPO);
?>


<div class="po-ph js-sticky-toolbar">
    <div class="po-ph-left">
        <button class="btn-vx-out" onclick="<?php echo e(($viewOnly ?? false) ? "window.location='/'" : 'klikBack()'); ?>">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            <span class="d-none d-sm-inline"><?php echo e(__('labels.back')); ?></span>
        </button>

        <?php if($Header->idPO): ?>
        <a href="/Buying/PurchaseOrder/print?id_po=<?php echo e($Header->idPO); ?>"
           target="_blank" class="btn-vx-out" id="btnPrint" style="text-decoration:none;">
            <i class="fa-solid fa-print fa-sm"></i>
            <span class="d-none d-sm-inline"><?php echo e(__('labels.print')); ?></span>
        </a>
        <?php endif; ?>

        
        <?php if(!($viewOnly ?? false) && !($isApprover ?? false)): ?>
            
            <?php if($mode === 'sent'): ?>
                <div class="assign-bar" id="assignSection">
                    <i class="fa-solid fa-user-group assign-inline-icon" title="<?php echo e(__('labels.assigned_to')); ?>"></i>
                    <div class="assign-avatars" id="assignAvatars" onclick="openAssignModal()"></div>
                    <button type="button" class="assign-add-btn" id="assignAddBtn" onclick="openAssignModal()" title="<?php echo e(__('labels.assign_a_user')); ?>">
                        <i class="fa-solid fa-plus"></i>
                    </button>
                </div>
            <?php endif; ?>

            <?php if($mode === 'create'): ?>
                <button class="btn-vx btn-vx-save" id="btnSave" onclick="openConfirmModal('save')">
                    <i class="fa-solid fa-floppy-disk fa-sm"></i> <?php echo e(__('labels.save_draft')); ?>

                </button>
            <?php endif; ?>

            
            <?php if($mode === 'view' || $mode === 'waiting'): ?>
                <button class="btn-vx-out" id="btnEdit" onclick="enterEditMode()">
                    <i class="fa-solid fa-pen fa-sm"></i> <?php echo e(__('labels.edit')); ?>

                </button>
            <?php endif; ?>

            <button class="btn-vx-out d-none" id="btnCancelEdit" onclick="cancelEditMode()">
                <i class="fa-solid fa-xmark fa-sm"></i> <?php echo e(__('labels.cancel')); ?>

            </button>
            <button class="btn-vx btn-vx-update d-none" id="btnUpdate" onclick="openConfirmModal('update')">
                <i class="fa-solid fa-floppy-disk fa-sm"></i> <?php echo e(__('labels.update')); ?>

            </button>
        <?php endif; ?>
    </div>

    <div>
        
        <?php if($mode === 'view' && !($viewOnly ?? false) && !($isApprover ?? false)): ?>
            <button class="btn-vx btn-vx-submit" id="btnSubmit" onclick="openConfirmModal('submit')">
                <i class="fa-solid fa-paper-plane fa-sm"></i>
                <span class="d-none d-sm-inline"><?php echo e(__('messages.confirm_submit_send')); ?></span>
                <span class="d-sm-none"><?php echo e(__('labels.submit')); ?></span>
            </button>
        <?php endif; ?>

        
        <?php if($mode === 'sent'): ?>
            <span class="badge-sent">
                <i class="fa-solid fa-circle-check fa-xs"></i> <?php echo e(__('labels.po_sent')); ?>

            </span>
        <?php endif; ?>
    </div>
</div>


<div class="po-doc">
    <div class="po-field-grid">
        <div class="po-fld">
            <label><?php echo e(__('labels.po_id')); ?></label>
            <input readonly value="<?php echo e($Header->idPO ?? ''); ?>">
        </div>
        <div class="po-fld">
            <label><?php echo e(__('labels.code_po')); ?></label>
            <input readonly value="<?php echo e($Header->SW ?? ''); ?>">
        </div>
        <div class="po-fld">
            <label><?php echo e(__('labels.po_date')); ?></label>
            <input type="date" id="transDate" value="<?php echo e($Header->TransDate); ?>"
                   <?php echo e($mode !== 'create' && $mode !== 'edit' ? 'readonly' : ''); ?>>
        </div>
        <div class="po-fld">
            <label><?php echo e(__('labels.delivery_date')); ?></label>
            <input type="date" id="deliveryDate" value="<?php echo e($Header->DeliveryDate); ?>"
                   <?php echo e($mode !== 'create' && $mode !== 'edit' ? 'readonly' : ''); ?>>
        </div>
        <div class="po-fld">
            <label><?php echo e(__('labels.status')); ?></label>
            <input readonly value="<?php echo e($poStText); ?>">
        </div>
        <div class="po-fld">
            <label><?php echo e(__('labels.entry_by')); ?></label>
            <input readonly value="<?php echo e($Header->UserName ?? session('UserEntry')); ?>">
        </div>
        <?php if(!empty($Header->Type)): ?>
        <div class="po-fld">
            <label><?php echo e(__('labels.approval_type')); ?></label>
            <input readonly value="<?php echo e($Header->Type === 'Y' ? __('labels.internal') : __('labels.external')); ?>">
        </div>
        <?php if(!empty($Header->ApprovedBy)): ?>
        <div class="po-fld">
            <label><?php echo e(__('labels.approved_by')); ?></label>
            <input readonly value="<?php echo e($Header->ApprovedBy); ?>">
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>

    <div class="po-field-grid-4" style="margin-top:.625rem">
        <div class="po-fld">
            <label><?php echo e(__('labels.supplier')); ?></label>
            <input type="text" id="supplier" value="<?php echo e($Header->Supplier); ?>"
                   <?php echo e($mode !== 'create' && $mode !== 'edit' ? 'readonly' : ''); ?>

                   placeholder="<?php echo e(__('labels.ph_supplier_name')); ?>">
        </div>
        <div class="po-fld">
            <label><?php echo e(__('labels.currency')); ?></label>
            <select id="currency" <?php echo e($mode !== 'create' && $mode !== 'edit' ? 'disabled' : ''); ?>>
                <option value="">— <?php echo e(__('labels.select')); ?> —</option>
                <?php $__currentLoopData = $listcurrency; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cu->ID); ?>" <?php echo e($Header->Currency == $cu->ID ? 'selected' : ''); ?>><?php echo e($cu->SW); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="po-fld">
            <label><?php echo e(__('labels.exchange_rate')); ?></label>
            <input type="number" id="exchangerate" value="<?php echo e($Header->ExchangeRate); ?>"
                   <?php echo e($mode !== 'create' && $mode !== 'edit' ? 'readonly' : ''); ?>

                   placeholder="<?php echo e(__('labels.exchange_rate')); ?>">
        </div>
        <div class="po-fld">
            <label><?php echo e(__('labels.payment_terms')); ?></label>
            <select id="paymentTerms" <?php echo e($mode !== 'create' && $mode !== 'edit' ? 'disabled' : ''); ?>>
                <option value="">— <?php echo e(__('labels.select')); ?> —</option>
                <?php $__currentLoopData = $listpaymentterm; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($pt->ID); ?>" <?php echo e($Header->PaymentTerm == $pt->ID ? 'selected' : ''); ?>><?php echo e($pt->DescriptionEN); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    </div>

    <div class="po-field" style="margin-top:.625rem">
        <div class="po-fld">
            <label><?php echo e(__('labels.remarks')); ?></label>
            <textarea id="remarksInput"
                      <?php echo e($mode !== 'create' && $mode !== 'edit' ? 'readonly' : ''); ?>

                      placeholder="<?php echo e(__('labels.ph_optional')); ?>"><?php echo e($Header->Remarks); ?></textarea>
        </div>
    </div>

    
    <?php $trqDoc = $Header->TechnicianRequest ?? null; ?>
    <div class="po-reqtech">
        <input type="checkbox" id="reqTechnician"
               <?php echo e(($Header->ReqTechnician ?? '') === 'Y' ? 'checked' : ''); ?>

               <?php echo e($mode !== 'create' && $mode !== 'edit' ? 'disabled' : ''); ?>>
        <label for="reqTechnician">
            <i class="fa-solid fa-user-gear fa-sm" style="color:#7367f0;"></i>
            <?php echo e(__('labels.request_technician')); ?>

        </label>
        <span class="rt-hint"><?php echo e(__('labels.request_technician_hint')); ?></span>

        <?php if(($Header->ReqTechnician ?? '') === 'Y'): ?>
            <?php if($trqDoc): ?>
                <a class="rt-link" href="/Buying/TechnicianRequest?open=<?php echo e($trqDoc->ID); ?>">
                    <i class="fa-solid fa-arrow-up-right-from-square fa-xs"></i>
                    <?php echo e($trqDoc->SW); ?>

                    (<?php echo e($trqDoc->Status === 'Submitted' ? __('labels.badge_submitted') : __('labels.badge_draft')); ?>)
                </a>
            <?php elseif($mode === 'sent'): ?>
                <span class="rt-badge">
                    <i class="fa-solid fa-hourglass-half fa-xs"></i> <?php echo e(__('labels.po_awaiting_technician')); ?>

                </span>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>


<style>
    .po-type-section { margin-top:.25rem; }
    .po-type-head { display:inline-flex;align-items:center;gap:.4rem;margin:.5rem 1.25rem 0;padding:.3rem .75rem;border-radius:6px 6px 0 0;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.5px; }
    .po-type-int { background:#eaf0ff;color:#2c4bd6;border:1px solid #c7d6f8;border-bottom:none; }
    .po-type-ext { background:#fff4e5;color:#c76e00;border:1px solid #ffd8a8;border-bottom:none; }
    .po-type-count { background:rgba(0,0,0,.08);border-radius:20px;padding:0 8px;font-size:.7rem; }
    .po-type-section .po-tbl-outer { margin-top:0;border-top-left-radius:0; }
    @media (max-width:640px){ .po-type-head { margin-left:.875rem;margin-right:.875rem; } }
</style>
<?php $poType = $Header->Type ?? ''; ?>
<div class="po-section-title">
    <span><?php echo e(__('labels.items')); ?> · <span id="itemCountLabel"><?php echo e($countItems); ?></span> <?php echo e(__('labels.rows')); ?></span>
    <button class="btn-vx btn-vx-getitems" id="btnGetItems" type="button"
            onclick="openGetItemsModal()">
        <i class="fa-solid fa-list-check fa-sm"></i> <?php echo e(__('labels.get_items_from_quotation')); ?>

    </button>
</div>

<?php $__currentLoopData = ['Y' => __('labels.internal'), 'N' => __('labels.external')]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tk => $tlabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<?php
    $rowsForType = ($poType === $tk) ? $items : [];
    $hasRows     = count($rowsForType) > 0;
?>
<div class="po-type-section" id="poSection<?php echo e($tk); ?>" data-type="<?php echo e($tk); ?>" style="<?php echo e($hasRows ? '' : 'display:none;'); ?>">
    <div class="po-type-head po-type-<?php echo e($tk === 'Y' ? 'int' : 'ext'); ?>">
        <i class="fa-solid <?php echo e($tk === 'Y' ? 'fa-building' : 'fa-truck'); ?> fa-xs"></i> <?php echo e($tlabel); ?>

        <span class="po-type-count" id="poCount<?php echo e($tk); ?>"><?php echo e(count($rowsForType)); ?></span>
    </div>
    <div class="po-tbl-outer">
        <div class="po-tbl-scroll">
            <table class="po-tbl">
                <thead>
                    <tr>
                        <th style="width:36px"><?php echo e(__('labels.no')); ?></th>
                        <th style="width:88px"><?php echo e(__('labels.ref_quo')); ?></th>
                        <th style="width:54px"><?php echo e(__('labels.photo_pi')); ?></th>
                        <th style="width:64px"><?php echo e(__('labels.photo_supplier')); ?></th>
                        <th class="th-l" style="min-width:120px"><?php echo e(__('labels.product')); ?></th>
                        <th class="th-l" style="min-width:110px"><?php echo e(__('labels.chinese')); ?></th>
                        <th style="min-width:65px"><?php echo e(__('labels.qty')); ?></th>
                        <th style="min-width:65px"><?php echo e(__('labels.uom')); ?></th>
                        <th style="min-width:72px"><?php echo e(__('labels.currency')); ?></th>
                        <th style="min-width:85px"><?php echo e(__('labels.price')); ?></th>
                        <th style="min-width:85px"><?php echo e(__('labels.total')); ?></th>
                        <?php if(in_array(session('LevelUser'), ['Superuser', 'Supplier'])): ?>
                            <th class="th-l" style="min-width:220px"><?php echo e(__('labels.supplier')); ?></th>
                        <?php endif; ?>
                        <th class="th-l" style="min-width:100px"><?php echo e(__('labels.note')); ?></th>
                        <th style="width:44px"></th>
                    </tr>
                </thead>
                <tbody id="poItemsBody<?php echo e($tk); ?>">
                    <?php $__currentLoopData = $rowsForType; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php echo $__env->make('Buying.PurchaseOrder._item_row', ['item' => $item, 'i' => $loop->iteration, 'poType' => $tk], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<div class="po-empty-items" id="poEmptyItems" style="<?php echo e($countItems > 0 ? 'display:none;' : ''); ?>">
    <i class="fa-solid fa-box-open"></i>
    <?php echo e(__('messages.no_items_found')); ?> <strong><?php echo e(__('labels.click_get_items_to_add')); ?></strong>
</div>


<div class="po-action-bar">
    <div style="font-size:.8rem;color:black;">
        <?php if($mode === 'sent'): ?>
            <span style="color:#28c76f;"><i class="fa-solid fa-circle-check fa-sm"></i> <?php echo e(__('labels.po_has_been_sent')); ?></span>
        <?php elseif($mode === 'view'): ?>
            <span class="badge-draft"><?php echo e(__('labels.badge_draft')); ?></span>
            &nbsp; <?php echo e(__('labels.press')); ?> <strong><?php echo e(__('labels.edit')); ?></strong> <?php echo e(__('labels.to_modify_the_data')); ?>

        <?php else: ?>
            <span style="color:#7367f0;"><i class="fa-solid fa-circle-info fa-xs"></i>
            <?php echo e(__('labels.select_items_quo_fill_save')); ?></span>
        <?php endif; ?>
    </div>
    <div style="font-size:.75rem;color:black;">
        <?php echo e(__('labels.total_item')); ?>: <strong id="itemCountFooter" style="color:#2c2738;"><?php echo e($countItems); ?></strong>
    </div>
</div>

</div>


<div id="lbOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.88);z-index:9999;align-items:center;justify-content:center;" onclick="closeLb()">
    <span style="position:absolute;top:16px;right:20px;color:#fff;font-size:30px;cursor:pointer;">&times;</span>
    <img id="lbImg" src="" style="max-width:92vw;max-height:88vh;border-radius:8px;object-fit:contain;">
</div>


<div class="modal fade" id="getItemsModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:10px;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-6">
                    <i class="fa-solid fa-list-check me-2" style="color:#7367f0;"></i>
                    <?php echo e(__('labels.select_items_from_quotation')); ?>

                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p style="font-size:.78rem;color:#a8aaae;margin-bottom:.625rem;">
                    <?php echo e(__('labels.select_items_combine_po_desc')); ?>

                </p>
                <div class="gi-toolbar">
                    <input type="text" class="gi-search" id="giSearch"
                           placeholder="<?php echo e(__('labels.ph_find_product_quo')); ?>"
                           oninput="renderGiList()">
                    <button class="btn-vx-out" type="button" onclick="loadGiItems()">
                        <i class="fa-solid fa-rotate fa-sm"></i> <?php echo e(__('labels.refresh')); ?>

                    </button>
                </div>
                <div class="gi-scroll">
                    <table class="gi-tbl">
                        <thead>
                            <tr>
                                <th style="width:34px;text-align:center;">
                                    <input type="checkbox" class="gi-chk" id="giCheckAll"
                                           onchange="giToggleAll(this)">
                                </th>
                                <th style="width:96px;"><?php echo e(__('labels.ref_quo')); ?></th>
                                <th><?php echo e(__('labels.product')); ?></th>
                                <th><?php echo e(__('labels.chinese')); ?></th>
                                <th style="width:60px;text-align:right;"><?php echo e(__('labels.qty')); ?></th>
                                <th style="width:50px;"><?php echo e(__('labels.uom')); ?></th>
                                <th style="width:90px;text-align:right;"><?php echo e(__('labels.price')); ?></th>
                                <?php if(in_array(session('LevelUser'), ['Superuser', 'Supplier'])): ?>
                                    <th><?php echo e(__('labels.supplier')); ?></th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody id="giBody">
                            <tr><td colspan="8" style="text-align:center;padding:1.5rem;color:#a8aaae;">
                                <?php echo e(__('labels.loading')); ?>

                            </td></tr>
                        </tbody>
                    </table>
                </div>
                <div style="font-size:.75rem;color:#7367f0;margin-top:.5rem;">
                    <i class="fa-solid fa-circle-check fa-xs"></i>
                    <span id="giSelCount">0</span> <?php echo e(__('labels.item_selected')); ?>

                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal"><?php echo e(__('labels.cancel')); ?></button>
                <button class="btn btn-primary btn-sm" id="btnGiConfirm" onclick="confirmGetItems()">
                    <i class="fa-solid fa-plus fa-sm me-1"></i> <?php echo e(__('labels.add_to_po')); ?>

                </button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="poModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:10px;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-6" id="poModalTitle"><?php echo e(__('messages.confirmation')); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-2" style="font-size:.8rem;" id="poModalDesc"></p>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                            <tr>
                                <th><?php echo e(__('labels.no')); ?></th>
                                <th><?php echo e(__('labels.product')); ?></th>
                                <?php if(in_array(session('LevelUser'), ['Superuser', 'Supplier'])): ?>
                                    <th><?php echo e(__('labels.supplier')); ?></th>
                                <?php endif; ?>
                                <th><?php echo e(__('labels.cur')); ?></th>
                                <th class="text-end"><?php echo e(__('labels.qty')); ?></th><th class="text-end"><?php echo e(__('labels.price')); ?></th>
                                <th class="text-end"><?php echo e(__('labels.total')); ?></th></tr>
                        </thead>
                        <tbody id="poModalBody"></tbody>
                    </table>
                </div>
                <div id="emailSection" style="display:none;"></div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark fa-sm"></i>&nbsp; <?php echo e(__('labels.cancel')); ?>

                </button>
                <button class="btn btn-primary btn-sm" id="poModalAction">&nbsp; <?php echo e(__('labels.confirm')); ?></button>
            </div>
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
                <input type="email" id="assignEmailInput" class="assign-input" placeholder="email1@supplier.com, email2@supplier.com" onkeydown="if(event.key==='Enter'){event.preventDefault();submitAssign();}">
                <button type="button" class="assign-input-add" id="assignSubmitBtn" onclick="submitAssign()"><?php echo e(__('labels.add')); ?></button>
            </div>
            <div class="assign-modal-note">
                <i class="fa-solid fa-circle-info"></i> <?php echo e(__('labels.email_auto_sent_note')); ?>

            </div>
            <div class="assign-list" id="assignList"></div>
        </div>
    </div>
</div>

<script>
    window.userLevel = <?php echo json_encode(session('LevelUser'), 15, 512) ?>;
    // pakai 'var' (bukan const/let): script ini di-inject ulang tiap kali
    // form di-load via AJAX, dan const/let akan error "already declared".
    var ID_PO     = <?php echo e($Header->idPO ?? 'null'); ?>;
    var INIT_MODE = '<?php echo e($mode); ?>';
    var PO_TYPE   = '<?php echo e($Header->Type ?? ''); ?>';   // 'Y'/'N' untuk PO existing (bertipe tunggal)
    var currentMode = INIT_MODE;

    // master data untuk render baris item baru
    var UOM_LIST = <?php echo json_encode(collect($listuom)->pluck('SW')); ?>;
    var CUR_LIST = <?php echo json_encode(collect($listcurrency)->pluck('SW')); ?>;

    // path asset foto
    var PHOTO_PI_BASE  = '<?php echo e(asset('upload/PurchaseInquiry/Photo')); ?>/';
    var PHOTO_SUP_BASE = '<?php echo e(asset('upload/SupplierOffer/Photo')); ?>/';
    var PHOTO_FALLBACK = '<?php echo e(asset('assets/images/no-photos.jpg')); ?>';

    // cache item available dari modal Get Items
    var giItems = [];

    // ── Hitung ulang total ────────────────────────────────────────
    function recalcTotal(el) {
        const tr    = el.closest('tr');
        const qty   = NumFmt.parse(tr.querySelector('.item-qty')?.value   || 0);
        const price = NumFmt.parse(tr.querySelector('.item-price')?.value || 0);
        const tot   = tr.querySelector('.item-total');
        if (tot) { tot.value = NumFmt.format(qty * price); tot.dataset.numfmt = '1'; }
    }

    // ── Renumber baris + update counter ───────────────────────────
    function renumberRows() {
        let total = 0;
        ['Y','N'].forEach(tk => {
            const body = document.getElementById('poItemsBody' + tk);
            if (!body) return;
            const rows = body.querySelectorAll('tr');
            rows.forEach((tr, i) => {
                tr.dataset.ordinal = i + 1;
                const badge = tr.querySelector('.item-no-badge');
                if (badge) badge.textContent = i + 1;
            });
            const cnt = rows.length;
            total += cnt;
            const countEl = document.getElementById('poCount' + tk);
            if (countEl) countEl.textContent = cnt;
            const section = document.getElementById('poSection' + tk);
            if (section) section.style.display = cnt > 0 ? '' : 'none';
        });
        document.getElementById('itemCountLabel').textContent  = total;
        document.getElementById('itemCountFooter').textContent = total;
        document.getElementById('poEmptyItems').style.display  = total > 0 ? 'none' : '';
    }

    // ── Hapus baris item ──────────────────────────────────────────
    function removeItemRow(btn) {
        btn.closest('tr')?.remove();
        renumberRows();
    }

    // ── Set kunci pasangan link untuk dedup ───────────────────────
    function linkKey(id, ord) {
        const a = (id  === null || id  === undefined || id  === '') ? '' : String(id).trim();
        const b = (ord === null || ord === undefined || ord === '') ? '' : String(ord).trim();
        return a + '-' + b;
    }
    function existingLinkKeys() {
        const keys = new Set();
        document.querySelectorAll('#poItemsBodyY tr, #poItemsBodyN tr').forEach(tr => {
            keys.add(linkKey(tr.dataset.linkId, tr.dataset.linkOrd));
        });
        return keys;
    }

    // ── Build <option> string ─────────────────────────────────────
    function optionsHtml(list, selected) {
        return list.map(v =>
            `<option value="${v}" ${v === selected ? 'selected' : ''}>${v}</option>`
        ).join('');
    }

    // ── Bangun sel foto ───────────────────────────────────────────
    function photoCellPI(photo) {
        if (!photo) return `<div class="no-photo"><?php echo e(__('labels.no_photo')); ?></div>`;
        return `<img class="photo-thumb" src="${PHOTO_PI_BASE}${escAttr(photo)}"
                     onclick="openLb(this.src)" onerror="this.src='${PHOTO_FALLBACK}'">`;
    }
    function photoCellSupplier(raw) {
        let list = [];
        if (raw) {
            try {
                const parsed = JSON.parse(raw);
                list = Array.isArray(parsed) ? parsed : [raw];
            } catch (e) {
                list = [raw];
            }
        }
        list = list.filter(Boolean);
        if (list.length === 0) return `<div class="no-photo"><?php echo e(__('labels.no_photo')); ?></div>`;
        return list.map(p =>
            `<img class="photo-thumb" src="${PHOTO_SUP_BASE}${escAttr(p)}"
                  onclick="openLb(this.src)" onerror="this.src='${PHOTO_FALLBACK}'">`
        ).join('');
    }

    // ── Tambah baris item ke tabel PO ─────────────────────────────
    // type: 'Y' (Internal) / 'N' (Eksternal); qty: porsi sisa tipe tsb.
    function appendItemRow(it, type, qty) {
        const disabled = 'disabled';                                       // uom & currency: ikut quotation
        const ro       = 'readonly';                                       // price & supplier: kunci
        const roQty    = 'readonly';                                       // qty: TIDAK boleh diubah (ikut pecahan alokasi)
        const total    = (NumFmt.parse(qty || 0) * NumFmt.parse(it.Price || 0)).toFixed(2);
        const tr = document.createElement('tr');
        tr.dataset.linkId  = it.IDQuot;
        tr.dataset.linkOrd = it.OrdQuot;
        tr.dataset.type    = type;
        let supplierRow = '';

        if (["Superuser", "Supplier"].includes(window.userLevel)) {
            supplierRow = `
                <td class="td-l"><input class="tbl-inp item-supplier" value="${escAttr(it.Supplier)}" ${ro}></td>
            `;
        }

        tr.innerHTML = `
            <td><span class="item-no-badge">0</span></td>
            <td><span class="quo-tag">QUO #${it.IDQuot}-${it.OrdQuot}</span></td>
            <td>${photoCellPI(it.PhotoPI)}</td>
            <td>${photoCellSupplier(it.PhotoSupplier)}</td>
            <td class="td-l"><input class="tbl-inp item-product" readonly value="${escAttr(it.Product)}"></td>
            <td class="td-l"><input class="tbl-inp item-chinese" readonly value="${escAttr(it.ProductChinese)}"></td>
            <td><input type="text" inputmode="decimal" style="text-align:center" class="tbl-inp item-qty js-num"
                       value="${qty}" oninput="recalcTotal(this)" ${roQty}></td>
            <td><select class="tbl-sel item-uom" ${disabled}>${optionsHtml(UOM_LIST, it.UnitSW)}</select></td>
            <td><select class="tbl-sel item-currency" ${disabled}>${optionsHtml(CUR_LIST, it.CurrencySW)}</select></td>
            <td><input type="text" inputmode="decimal" style="text-align:right" class="tbl-inp item-price js-num"
                       value="${it.Price}" oninput="recalcTotal(this)" ${ro}></td>
            <td><input type="text" style="text-align:right" class="tbl-inp item-total total-cell js-num"
                       readonly value="${total}"></td>
            ${supplierRow}
            <td class="td-l"><input class="tbl-inp item-note" value="${escAttr(it.Note || '')}"
                       placeholder="<?php echo e(__('labels.ph_optional')); ?>"></td>
            <td><button type="button" class="btn-del-row" onclick="removeItemRow(this)">
                    <i class="fa-solid fa-trash"></i></button></td>
        `;
        const body = document.getElementById('poItemsBody' + type);
        if (body) body.appendChild(tr);
    }

    function escAttr(s) {
        return String(s ?? '').replace(/"/g, '&quot;').replace(/</g, '&lt;');
    }

    // ── Modal Get Items ───────────────────────────────────────────
    function openGetItemsModal() {
        new bootstrap.Modal(document.getElementById('getItemsModal')).show();
        loadGiItems();
    }

    function loadGiItems() {
        document.getElementById('giBody').innerHTML =
            `<tr><td colspan="8" style="text-align:center;padding:1.5rem;color:#a8aaae;"><?php echo e(__('labels.loading')); ?></td></tr>`;
        $.ajax({
            type: 'GET', url: '/Buying/PurchaseOrder/availableItems',
            data: { current_po: ID_PO ?? '' },
            dataType: 'JSON',
            success(res) {
                giItems = res.success ? (res.data.items || []) : [];
                renderGiList();
            },
            error() {
                document.getElementById('giBody').innerHTML =
                    `<tr><td colspan="8" style="text-align:center;padding:1.5rem;color:#dc2626;"><?php echo e(__('labels.failed_load_data')); ?></td></tr>`;
            }
        });
    }

    function renderGiList() {
        const q       = document.getElementById('giSearch').value.toLowerCase();
        const already = existingLinkKeys();
        const body    = document.getElementById('giBody');
        body.innerHTML = '';

        const filtered = giItems.filter(it => {
            // item yang sudah ada di tabel PO sesi ini -> jangan tampilkan
            if (already.has(linkKey(it.IDQuot, it.OrdQuot))) return false;
            if (!q) return true;
            const hay = (it.Product + ' ' + it.ProductChinese + ' ' + it.CodeQuo + ' ' + it.RefNo).toLowerCase();
            return hay.includes(q);
        });

        if (filtered.length === 0) {
            body.innerHTML =
                `<tr><td colspan="8" style="text-align:center;padding:1.5rem;color:#a8aaae;"><?php echo e(__('messages.no_items_available')); ?></td></tr>`;
            updateGiCount();
            return;
        }

        filtered.forEach(it => {
            const key = linkKey(it.IDQuot, it.OrdQuot);
            const tr = document.createElement('tr');
            tr.setAttribute('style', 'cursor:pointer;');
            tr.addEventListener('click', function(e) {
                // Kalau yang diklik memang checkbox-nya sendiri, biarkan default
                if (e.target.type === 'checkbox') return;
                
                const chk = this.querySelector('.gi-row-chk');
                if (chk) {
                    chk.checked = !chk.checked;
                    updateGiCount();
                }
            });

            let supplierRowModal = '';

            if (["Superuser", "Supplier"].includes(window.userLevel)) {
                supplierRowModal = `
                    <td>${escAttr(it.Supplier)}</td>
                `;
            }

            // Rincian alokasi Internal/Eksternal (sisa yang bisa ditarik).
            const qi = parseFloat(it.QtyInternal || 0);
            const qe = parseFloat(it.QtyExternal || 0);
            let splitHtml = '<div style="font-size:.62rem;margin-top:2px;white-space:nowrap;">';
            if (qi > 0) splitHtml += `<span style="color:#2c4bd6;"><?php echo e(__('labels.internal')); ?>: ${qi}</span>`;
            if (qi > 0 && qe > 0) splitHtml += ' · ';
            if (qe > 0) splitHtml += `<span style="color:#c76e00;"><?php echo e(__('labels.external')); ?>: ${qe}</span>`;
            splitHtml += '</div>';

            tr.innerHTML = `
                <td style="text-align:center;">
                    <input type="checkbox" class="gi-chk gi-row-chk"
                           value="${key}" onchange="updateGiCount()">
                </td>
                <td><span class="quo-tag">${it.CodeQuo ?? ('#' + it.IDQuot)}</span><br>
                    <span style="font-size:.66rem;color:#a8aaae;"><?php echo e(__('labels.item')); ?> ${it.OrdQuot}</span></td>
                <td>${escAttr(it.Product)}</td>
                <td>${escAttr(it.ProductChinese)}</td>
                <td style="text-align:right;">${NumFmt.format(it.Qty)}${splitHtml}</td>
                <td>${escAttr(it.UnitSW)}</td>
                <td style="text-align:right;">${NumFmt.format(it.Price)}</td>
                ${supplierRowModal}
            `;
            body.appendChild(tr);
        });
        document.getElementById('giCheckAll').checked = false;
        updateGiCount();
    }

    function giToggleAll(master) {
        document.querySelectorAll('.gi-row-chk').forEach(cb => {
            cb.checked = master.checked;
        });
        updateGiCount();
    }

    function updateGiCount() {
        const n = document.querySelectorAll('.gi-row-chk:checked').length;
        document.getElementById('giSelCount').textContent = n;
    }

    function confirmGetItems() {
        const picked = [...document.querySelectorAll('.gi-row-chk:checked')].map(cb => cb.value);
        if (picked.length === 0) {
            Swal.fire({ icon:'info', title:lang.no_items_found, text:lang.select_at_least_1_item });
            return;
        }
        const already = existingLinkKeys();
        let added = 0;
        picked.forEach(key => {
            if (already.has(key)) return;
            const it = giItems.find(x => linkKey(x.IDQuot, x.OrdQuot) === key);
            if (!it) return;
            // Pecah jadi baris Internal &/atau Eksternal sesuai sisa alokasi.
            // Saat mengedit PO existing (bertipe tunggal), hanya tarik tipe yang sama.
            const qi = parseFloat(it.QtyInternal || 0);
            const qe = parseFloat(it.QtyExternal || 0);
            if ((!ID_PO || PO_TYPE === 'Y') && qi > 0) { appendItemRow(it, 'Y', qi); added++; }
            if ((!ID_PO || PO_TYPE === 'N') && qe > 0) { appendItemRow(it, 'N', qe); added++; }
        });
        renumberRows();

        // auto-isi header dari item pertama jika header masih kosong (mode create/edit)
        if ((currentMode === 'create' || currentMode === 'edit') && added > 0) {
            const first = giItems.find(x => linkKey(x.IDQuot, x.OrdQuot) === picked[0]);
            if (first) autofillHeader(first);
        }

        bootstrap.Modal.getInstance(document.getElementById('getItemsModal'))?.hide();
        if (added > 0) {
            Swal.fire({ icon:'success', title:lang.added, text:<?php echo json_encode(__('labels.items_added_to_po'), 15, 512) ?>.replace(':count', added),
                        timer:1400, showConfirmButton:false });
        }
    }

    // ── Auto-isi header dari item pertama (hanya bila masih kosong) ─
    function autofillHeader(it) {
        const sup = document.getElementById('supplier');
        if (sup && !sup.value.trim()) sup.value = it.Supplier ?? '';

        const cur = document.getElementById('currency');
        if (cur && !cur.value) {
            [...cur.options].forEach(o => { if (o.text === it.CurrencySW) cur.value = o.value; });
        }
    }

    // ── Kumpulkan items dari DOM ──────────────────────────────────
    function collectItems() {
        const rows = [];
        document.querySelectorAll('#poItemsBodyY tr, #poItemsBodyN tr').forEach(tr => {
            rows.push({
                ordinal         : parseInt(tr.dataset.ordinal),
                type            : tr.dataset.type ?? 'Y',
                product         : tr.querySelector('.item-product')?.value  ?? '',
                product_chinese : tr.querySelector('.item-chinese')?.value  ?? '',
                qty             : NumFmt.parse(tr.querySelector('.item-qty')?.value    ?? 0),
                uom             : tr.querySelector('.item-uom')?.value       ?? '',
                currency        : tr.querySelector('.item-currency')?.value  ?? '',
                price           : NumFmt.parse(tr.querySelector('.item-price')?.value  ?? 0),
                supplier        : tr.querySelector('.item-supplier')?.value  ?? '',
                note            : tr.querySelector('.item-note')?.value      ?? '',
                link_id         : parseInt(tr.dataset.linkId  ?? 0),
                link_ord        : parseInt(tr.dataset.linkOrd ?? 0),
            });
        });
        return rows;
    }

    // ── Currency header -> sinkron ke semua baris ─────────────────
    $('#currency').on('change', function () {
        const currency = $(this).find('option:selected').text();
        document.querySelectorAll('#poItemsBodyY tr, #poItemsBodyN tr').forEach(tr => {
            const sel = tr.querySelector('.item-currency');
            if (sel) $(sel).val(currency);
        });
    });

    // ── Build payload ─────────────────────────────────────────────
    function buildPayload() {
        return {
            id_po         : ID_PO,
            trans_date    : document.getElementById('transDate')?.value    ?? '',
            delivery_date : document.getElementById('deliveryDate')?.value ?? '',
            supplier      : document.getElementById('supplier')?.value     ?? '',
            currency      : document.getElementById('currency')?.value     ?? '',
            exchangerate  : document.getElementById('exchangerate')?.value ?? '',
            payment_terms : document.getElementById('paymentTerms')?.value ?? '',
            remarks       : document.getElementById('remarksInput')?.value ?? '',
            req_technician: document.getElementById('reqTechnician')?.checked ? 1 : 0,
            items         : collectItems(),
        };
    }

    // ── Disable/enable form ───────────────────────────────────────
    function setFormDisabled(disabled) {
        ['supplier','paymentTerms','currency','exchangerate','remarksInput','transDate','deliveryDate']
            .forEach(id => {
                const el = document.getElementById(id);
                if (!el) return;
                if (el.tagName === 'SELECT') el.disabled = disabled;
                else el.readOnly = disabled;
            });
        const rt = document.getElementById('reqTechnician');
        if (rt) rt.disabled = disabled;
        // Hanya note yang editable. Qty terkunci (ikut pecahan alokasi Internal/Eksternal);
        // price, uom, currency, supplier juga terkunci (ikut quotation).
        document.querySelectorAll('.item-note')
            .forEach(el => { el.disabled = disabled; el.readOnly = disabled; });
        document.querySelectorAll('.btn-del-row')
            .forEach(el => el.style.display = disabled ? 'none' : '');
    }
    console.log(currentMode);
    
    function enterEditMode() {
        currentMode = 'edit';
        setFormDisabled(false);
        document.getElementById('btnEdit')?.classList.add('d-none');
        document.getElementById('btnSendAcc')?.classList.add('d-none');
        document.getElementById('btnSubmit')?.classList.add('d-none');
        document.getElementById('btnCancelEdit')?.classList.remove('d-none');
        document.getElementById('btnUpdate')?.classList.remove('d-none');
        document.getElementById('btnPrint')?.classList.add('d-none');
        document.getElementById('btnGetItems')?.classList.remove('d-none');
    }

    function cancelEditMode() {
        // reload form PO dari server agar perubahan dibuang
        if (ID_PO) { klikProses(ID_PO); return; }
        currentMode = 'view';
        setFormDisabled(true);
    }

    // initial disable + sembunyikan tombol Get Items kalau bukan create/edit
    if (['view','sent'].includes(currentMode)) {
        setFormDisabled(true);
        document.getElementById('btnGetItems')?.classList.add('d-none');
    }

    // ── Modal konfirmasi ──────────────────────────────────────────
    function openConfirmModal(mode) {
        
        const items = collectItems();
        if ((mode === 'save' || mode === 'update') && items.length === 0) {
            Swal.fire({ icon:'warning', title:lang.no_items, text:lang.add_at_least_1_item });
            return;
        }
        const cfg = {
            save  : { title:lang.confirm_save_po_draft, desc:lang.selection_save_draft, btn:lang.save_draft, icon:'fa-floppy-disk', fn: doSave },
            update: { title:lang.confirm_update_po,     desc:lang.data_will_update,     btn:lang.update,     icon:'fa-floppy-disk', fn: doSave },
            submit: { title:lang.confirm_submit_send_po,desc:<?php echo json_encode(__('labels.po_will_be_sent'), 15, 512) ?>, btn:<?php echo json_encode(__('labels.send_po'), 15, 512) ?>, icon:'fa-paper-plane', fn: doSubmit },
        };
        // const cfg = {
        //     save  : { title:'Save PO Draft', desc:'The following data will be saved:', btn:'Save Draft', icon:'fa-floppy-disk', fn: doSave },
        //     update: { title:'Update PO',       desc:'The PO data will be updated:',    btn:'Update',       icon:'fa-floppy-disk', fn: doSave },
        //     submit: { title:'Submit & Send PO',desc:'The PO will be sent to the supplier:',    btn:'Send PO',     icon:'fa-paper-plane', fn: doSubmit },
        // };
        const c = cfg[mode];
        document.getElementById('poModalTitle').textContent = c.title;
        document.getElementById('poModalDesc').textContent  = c.desc;
        const btn = document.getElementById('poModalAction');
        btn.innerHTML = `<i class="fa-solid ${c.icon} fa-sm"></i>&nbsp; ${c.btn}`;
        btn.onclick   = c.fn;

        const tbody = document.getElementById('poModalBody');
        tbody.innerHTML = '';
        let supplierRowModalConfrim = '';

        items.forEach((item, i) => {

            if (["Superuser", "Supplier"].includes(window.userLevel)) {
                supplierRowModalConfrim = `
                    <td>${item.supplier}</td>
                `;
            }
                        
            const total = (item.qty * item.price).toFixed(2);
            tbody.innerHTML += `<tr>
                <td>${i+1}</td>
                <td><div style="font-weight:500;">${item.product}</div>
                    <div style="font-size:.75rem;color:#aaa;">${item.product_chinese}</div></td>
                ${supplierRowModalConfrim}
                <td>${item.currency}</td>
                <td class="text-end">${NumFmt.format(item.qty)} ${item.uom}</td>
                <td class="text-end">${NumFmt.format(item.price)}</td>
                <td class="text-end fw-bold" style="color:#7367f0">${NumFmt.format(total)}</td>
            </tr>`;
        });

        const emailSec = document.getElementById('emailSection');
        if (mode === 'submit') {
            emailSec.style.display = 'block';
            emailSec.innerHTML = `
                <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid #dbdade;">
                    <label style="font-size:.72rem;font-weight:700;color:black;text-transform:uppercase;
                        letter-spacing:.5px;display:block;margin-bottom:6px;">
                        <i class="fa-solid fa-envelope fa-xs" style="color:#7367f0;margin-right:4px;"></i>
                        <?php echo e(__('labels.send_email_to_supplier')); ?>

                    </label>
                    <input type="text" id="poEmailTo" class="form-control form-control-sm"
                        placeholder="email1@supplier.com, email2@supplier.com">
                    <div style="font-size:.72rem;color:black;margin-top:4px;">
                        <i class="fa-solid fa-circle-info fa-xs"></i>
                        <?php echo e(__('messages.multiple_email_msg')); ?>

                    </div>
                </div>`;
        } else {
            emailSec.style.display = 'none';
            emailSec.innerHTML = '';
        }

        new bootstrap.Modal(document.getElementById('poModal')).show();
    }

    // ── AJAX: Save / Update ───────────────────────────────────────
    function doSave() {
        $.ajax({
            type: 'POST', url: '/Buying/PurchaseOrder/save',
            contentType: 'application/json',
            data: JSON.stringify(buildPayload()),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            beforeSend: () => showBlockUI(),
            success(res) {
                hideBlockUI();
                bootstrap.Modal.getInstance(document.getElementById('poModal'))?.hide();
                if (res.success) {
                    Swal.fire({ icon:'success', title:lang.success, text: res.message })
                        .then(() => {
                            // Fan-out: bila terbentuk >1 PO (Internal & Eksternal), muat ulang
                            // daftar agar keduanya terlihat. Selain itu buka PO-nya.
                            if (res.data.idPOs && res.data.idPOs.length > 1) {
                                location.reload();
                            } else {
                                klikProses(res.data.idPO);
                            }
                        });
                } else {
                    Swal.fire({ icon:'error', title:lang.failed, text: res.message });
                }
            },
            error(xhr) {
                hideBlockUI();
                Swal.fire({ icon:'error', title:lang.error, text: xhr?.responseJSON?.message ?? lang.server_error });
            }
        });
    }

    // ── AJAX: Submit ──────────────────────────────────────────────
    function doSubmit() {
        const emailRaw = document.getElementById('poEmailTo')?.value?.trim() ?? '';
        $.ajax({
            type: 'POST', url: '/Buying/PurchaseOrder/submit',
            contentType: 'application/json',
            data: JSON.stringify({ id_po: ID_PO, emails: emailRaw }),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            beforeSend: () => showBlockUI(),
            success(res) {
                hideBlockUI();
                bootstrap.Modal.getInstance(document.getElementById('poModal'))?.hide();
                if (res.success) {
                    Swal.fire({ icon:'success', title:lang.po_sent, text: res.message })
                        .then(() => { klikProses(ID_PO); });
                } else {
                    Swal.fire({ icon:'error', title:lang.failed, text: res.message });
                }
            },
            error(xhr) {
                hideBlockUI();
                Swal.fire({ icon:'error', title:lang.error, text: xhr?.responseJSON?.message ?? lang.server_error });
            }
        });
    }

    function openLb(src) { document.getElementById('lbImg').src=src; document.getElementById('lbOverlay').style.display='flex'; }
    function closeLb() { document.getElementById('lbOverlay').style.display='none'; }
    document.addEventListener('keydown', e => { if(e.key==='Escape') closeLb(); });

    /* ══════════════════════════════════════════
       Assign To (gaya ERPNext) — TANPA remove/reopen & TANPA assign-by
    ══════════════════════════════════════════ */
    var _assignList = [];
    var _emailLogs  = [];
    var _ASSIGN_COLORS = ['#f59e0b','#10b981','#6366f1','#ef4444','#0ea5e9','#8b5cf6','#ec4899','#14b8a6'];
    function _assignColor(s){ var h=0; for(var i=0;i<(s||'').length;i++) h=(h*31+s.charCodeAt(i))>>>0; return _ASSIGN_COLORS[h % _ASSIGN_COLORS.length]; }
    function _assignInitials(email){ var name=(email||'').split('@')[0].replace(/[._\-]+/g,' ').trim(); var p=name.split(' ').filter(Boolean); return (p.length>=2?(p[0][0]+p[1][0]):(name.substring(0,2)||'?')); }
    function _emailStatusFor(email){ var lc=(email||'').toLowerCase(); var log=_emailLogs.find(function(e){ return (e.Recipient||'').toLowerCase()===lc; }); return log?log.Status:null; }

    function loadAssignments(id){
        if(!id) return;
        $.ajax({ type:'GET', url:'/Buying/PurchaseOrder/activity', data:{ id_po:id }, dataType:'JSON',
            success:function(res){ _assignList=(res.data&&res.data.assignments)||[]; _emailLogs=(res.data&&res.data.emails)||[]; renderAssignWidget(); if(!$('#assignModal').hasClass('d-none')) renderAssignList(); }
        });
    }
    function renderAssignWidget(){
        var open=_assignList.filter(function(a){ return a.Status!=='Closed'; });
        var $box=$('#assignAvatars').empty().attr('data-empty', <?php echo json_encode(__('labels.no_assignee'), 15, 512) ?>);
        var tip=[];
        open.forEach(function(a){ tip.push(a.AssignedEmail); $box.append($('<div class="assign-avatar"></div>').css('background',_assignColor(a.AssignedEmail)).text(_assignInitials(a.AssignedEmail)).attr('title',a.AssignedEmail)); });
        $box.attr('title', tip.join('\n'));
    }
    function openAssignModal(){ renderAssignList(); $('#assignEmailInput').val(''); $('#assignModal').removeClass('d-none'); setTimeout(function(){ $('#assignEmailInput').trigger('focus'); },50); }
    function closeAssignModal(){ $('#assignModal').addClass('d-none'); }
    function renderAssignList(){
        var $list=$('#assignList').empty();
        var open=_assignList.filter(function(a){ return a.Status!=='Closed'; });
        if(!open.length){ $list.html('<div class="assign-empty">'+<?php echo json_encode(__('labels.no_assignee'), 15, 512) ?>+'</div>'); return; }
        var esc=function(s){ return $('<div>').text(s==null?'':s).html(); };
        open.forEach(function(a){
            var $row=$('<div class="assign-row"></div>');
            $row.append($('<div class="assign-avatar"></div>').css('background',_assignColor(a.AssignedEmail)).text(_assignInitials(a.AssignedEmail)));
            $row.append('<div class="assign-row-info"><div class="assign-row-email">'+esc(a.AssignedEmail)+'</div></div>');
            var st=_emailStatusFor(a.AssignedEmail);
            var badge = st==='Sent' ? '<span class="assign-mail-badge sent" title="'+<?php echo json_encode(__('labels.email_sent_label'), 15, 512) ?>+'"><i class="fa-solid fa-circle-check"></i></span>'
                      : (st==='Failed' ? '<span class="assign-mail-badge failed" title="'+<?php echo json_encode(__('labels.email_failed_label'), 15, 512) ?>+'"><i class="fa-solid fa-circle-xmark"></i></span>'
                      : '<span class="assign-mail-badge none" title="'+<?php echo json_encode(__('labels.email_not_sent_label'), 15, 512) ?>+'"><i class="fa-regular fa-circle"></i></span>');
            $row.append(badge);
            $list.append($row);
        });
    }
    function submitAssign(){
        var id = ID_PO;
        var emails=($('#assignEmailInput').val()||'').trim();
        if(!emails) return $('#assignEmailInput').trigger('focus');
        var openSet=_assignList.filter(function(a){ return a.Status!=='Closed'; }).map(function(a){ return (a.AssignedEmail||'').toLowerCase(); });
        var fresh=emails.split(',').map(function(s){ return s.trim(); }).filter(Boolean).filter(function(e){ return openSet.indexOf(e.toLowerCase())===-1; });
        if(fresh.length===0){ return Swal.fire({icon:'warning', title:<?php echo json_encode(__('messages.title_warning'), 15, 512) ?>, text:<?php echo json_encode(__('messages.email_already_assigned'), 15, 512) ?>}); }
        emails=fresh.join(', ');
        var $btn=$('#assignSubmitBtn').prop('disabled',true);
        $('#assignModal .assign-modal').block({ baseZ:25000, message:'<div class="spinner-border text-primary" role="status"></div>', css:{backgroundColor:'transparent',border:'0'}, overlayCSS:{backgroundColor:'#fff',opacity:.6} });
        $.ajax({ type:'POST', url:'/Buying/PurchaseOrder/assignment-add',
            data:{ id_po:id, emails:emails, _token:$('meta[name="csrf-token"]').attr('content') },
            success:function(res){
                var d=res.data||{};
                _assignList=d.assignments||_assignList; _emailLogs=d.emails||_emailLogs;
                $('#assignEmailInput').val(''); renderAssignWidget(); renderAssignList();
                var esc=function(s){ return $('<div>').text(s==null?'':s).html(); };
                var failed=d.failed||[];
                if(failed.length){ Swal.fire({icon:'warning', title:<?php echo json_encode(__('messages.title_warning'), 15, 512) ?>, html: esc(res.message)+((d.errors&&d.errors.length)?'<hr class="my-2"><small class="text-danger" style="white-space:pre-line;text-align:left;display:block">'+esc(d.errors.join('\n'))+'</small>':'')}); }
                else { Swal.fire({icon:'success', title:<?php echo json_encode(__('messages.title_success'), 15, 512) ?>, text:res.message}); }
            },
            error:function(xhr){ Swal.fire({icon:'error', title:<?php echo json_encode(__('messages.title_oops'), 15, 512) ?>, text:(xhr.responseJSON&&xhr.responseJSON.message) || <?php echo json_encode(__('messages.server_error'), 15, 512) ?>}); },
            complete:function(){ $btn.prop('disabled',false); $('#assignModal .assign-modal').unblock(); }
        });
    }
    window.openAssignModal  = openAssignModal;
    window.closeAssignModal = closeAssignModal;
    window.submitAssign     = submitAssign;

    // Muat assignment HANYA saat dokumen sudah Sent (Draft belum boleh assign)
    if (INIT_MODE === 'sent') { loadAssignments(ID_PO); }
</script><?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseOrder/show.blade.php ENDPATH**/ ?>