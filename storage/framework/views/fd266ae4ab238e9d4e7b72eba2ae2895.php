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
    .total-cell { font-weight:700;color:#7367f0; }
    .btn-del-row { background:#fef2f2;color:#dc2626;border:1px solid #fecaca;border-radius:6px;width:28px;height:28px;cursor:pointer;font-size:12px;display:inline-flex;align-items:center;justify-content:center; }
    .btn-del-row:hover { background:#dc2626;color:#fff; }
    .quo-tag { font-size:.66rem;font-weight:700;color:#1e40af;background:#dbeafe;padding:1px 6px;border-radius:4px;white-space:nowrap; }
    .po-action-bar { margin:.5rem 1.25rem 1.25rem;padding:.75rem 1.25rem;background:#fff;border:1px solid #dbdade;border-radius:10px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem; }
    .badge-draft { background:#fff0e0;color:#854F0B;padding:2px 10px;border-radius:20px;font-size:.72rem;font-weight:600; }
    .badge-sent  { background:#d4f4e2;color:#1a6b3c;padding:2px 10px;border-radius:20px;font-size:.72rem;font-weight:600; }
    .gi-type { display:inline-block;padding:1px 7px;border-radius:10px;font-size:.62rem;font-weight:700;vertical-align:middle; }
    .gi-type-int { background:#e6f7ee;color:#1f9254; }
    .gi-type-ext { background:#eef2ff;color:#4f46e5; }
    .po-empty-items { text-align:center;padding:2.25rem 1rem;color:#a8aaae;font-size:.82rem; }
    .po-empty-items i { font-size:2rem;display:block;margin-bottom:.5rem; }

    /* Summary box */
    .po-summary { margin:.875rem 1.25rem;border:1px solid #dbdade;border-radius:10px;padding:1rem 1.25rem;background:#faf9ff; }
    .po-summary-grid { display:flex;justify-content:flex-end;gap:1.5rem;flex-wrap:wrap; }
    .po-summary-item { text-align:right; }
    .po-summary-item label { font-size:.67rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:2px; }
    .po-summary-item .val { font-size:1rem;font-weight:700;color:#2c2738; }
    .po-summary-item .val.grand { color:#7367f0;font-size:1.15rem; }

    /* Charges table */
    .ch-tbl { width:100%;border-collapse:collapse;font-size:.8rem; }
    .ch-tbl thead tr { background:linear-gradient(90deg,#fff7ed,#fffbf5);border-bottom:2px solid #fed7aa; }
    .ch-tbl thead th { padding:.5rem .75rem;font-size:.67rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap;text-align:center; }
    .ch-tbl thead th.th-l { text-align:left; }
    .ch-tbl tbody tr { border-bottom:1px solid #dbdade;transition:background .1s; }
    .ch-tbl tbody tr:last-child { border-bottom:none; }
    .ch-tbl tbody tr:hover { background:#fffbf5; }
    .ch-tbl tbody td { padding:.45rem .6rem;vertical-align:middle;text-align:center; }
    .ch-tbl tbody td.td-l { text-align:left; }
    .ch-no-badge { width:24px;height:24px;background:#f97316;color:#fff;border-radius:50%;font-size:11px;font-weight:700;display:inline-flex;align-items:center;justify-content:center; }
    .btn-add-charge { background:#f97316;color:#fff;border:none;border-radius:6px;padding:.35rem .75rem;font-size:.78rem;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;transition:background .15s; }
    .btn-add-charge:hover { background:#ea580c; }
    .ch-empty { text-align:center;padding:1.5rem 1rem;color:#a8aaae;font-size:.82rem; }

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
        .po-tbl-outer,.po-action-bar,.po-summary { margin-left:.875rem;margin-right:.875rem; }
        .po-ph,.po-doc { padding-left:.875rem;padding-right:.875rem; }
    }

    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button { display: none; }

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


<div class="po-ph">
    <div class="po-ph-left">
        <button class="btn-vx-out" onclick="<?php echo e(($viewOnly ?? false) ? "window.location='/'" : 'klikBack()'); ?>">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            <span class="d-none d-sm-inline"><?php echo e(__('labels.back')); ?></span>
        </button>

        <?php if($Header->ID): ?>
        <a href="/Buying/PurchaseInvoice/print?id_inv=<?php echo e($Header->ID); ?>"
           target="_blank" class="btn-vx-out js-print-btn" id="btnPrint" style="text-decoration:none;">
            <i class="fa-solid fa-print fa-sm"></i>
            <span class="d-none d-sm-inline"><?php echo e(__('labels.print')); ?></span>
        </a>

        <?php endif; ?>
        <?php if($Header->idSJ): ?>
            <a href="/Buying/DeliveryNote/print?id_sj=<?php echo e($Header->idSJ); ?>"
            target="_blank" class="btn-vx-out js-print-btn" style="text-decoration:none;">
                <i class="fa-solid fa-print fa-sm"></i>
                <span class="d-none d-sm-inline"><?php echo e(__('labels.delivery_note')); ?></span>
            </a>
            <a href="/Buying/DeliveryNote/packing?id_sj=<?php echo e($Header->idSJ); ?>"
            target="_blank" class="btn-vx-out js-print-btn" style="text-decoration:none;">
                <i class="fa-solid fa-print fa-sm"></i>
                <span class="d-none d-sm-inline"><?php echo e(__('labels.packing_list')); ?></span>
            </a>
        <?php endif; ?>
        
        <?php if(!($viewOnly ?? false)): ?>
            
            <?php if($mode === 'sent'): ?>
                <div class="assign-bar" id="assignSection">
                    <i class="fa-solid fa-user-group assign-inline-icon" title="<?php echo e(__('labels.assigned_to')); ?>"></i>
                    <div class="assign-avatars" id="assignAvatars" onclick="openAssignModal()"></div>
                    <button type="button" class="assign-add-btn" id="assignAddBtn" onclick="openAssignModal()" title="<?php echo e(__('labels.assign_a_user')); ?>">
                        <i class="fa-solid fa-plus"></i>
                    </button>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if(!($viewOnly ?? false)): ?>
        <?php if($mode === 'create'): ?>
            <button class="btn-vx btn-vx-save" id="btnSave" onclick="openConfirmModal('save')">
                <i class="fa-solid fa-floppy-disk fa-sm"></i> <?php echo e(__('labels.save_draft')); ?>

            </button>
        <?php endif; ?>

        <?php if($mode === 'view'): ?>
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
        <?php if($mode === 'view' && !($viewOnly ?? false)): ?>
            <button class="btn-vx btn-vx-submit" id="btnSubmit" onclick="openConfirmModal('submit')">
                <i class="fa-solid fa-paper-plane fa-sm"></i>
                <span class="d-none d-sm-inline"><?php echo e(__('labels.submit_send')); ?></span>
                <span class="d-sm-none"><?php echo e(__('labels.submit')); ?></span>
            </button>
        <?php elseif($mode === 'sent'): ?>
            <span class="badge-sent">
                <i class="fa-solid fa-circle-check fa-xs"></i> <?php echo e(__('labels.invoice')); ?> <?php echo e(__('labels.badge_sent')); ?>

            </span>
        <?php endif; ?>
    </div>
</div>


<div class="po-doc">
    <div class="po-field-grid">
        <div class="po-fld">
            <label><?php echo e(__('labels.invoice_id')); ?></label>
            <input readonly value="<?php echo e($Header->ID ?? ''); ?>">
        </div>
        <div class="po-fld">
            <label><?php echo e(__('labels.invoice_code')); ?></label>
            <input readonly value="<?php echo e($Header->SW ?? ''); ?>">
        </div>
        <div class="po-fld">
            <label><?php echo e(__('labels.invoice_date')); ?></label>
            <input type="date" id="transDate" value="<?php echo e($Header->TransDate); ?>"
                   <?php echo e($mode !== 'create' && $mode !== 'edit' ? 'readonly' : ''); ?>>
        </div>
        <div class="po-fld">
            <label><?php echo e(__('labels.due_date')); ?></label>
            <input type="date" id="duedate" value="<?php echo e($Header->DueDate); ?>"
                   <?php echo e($mode !== 'create' && $mode !== 'edit' ? 'readonly' : ''); ?>>
        </div>
        <div class="po-fld">
            <label><?php echo e(__('labels.status')); ?></label>
            <input readonly value="<?php echo e($Header->Status ? \App\Helpers\StatusTracker::statusLabel($Header->Status) : __('labels.badge_new')); ?>">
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

                   placeholder="<?php echo e(__('labels.ph_exchange_rate')); ?>">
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

                      placeholder="<?php echo e(__('labels.ph_optional_remarks')); ?>"><?php echo e($Header->Remarks); ?></textarea>
        </div>
    </div>
</div>


<div class="po-section-title">
    <span><?php echo e(__('labels.items')); ?> · <span id="itemCountLabel"><?php echo e($countItems); ?></span> <?php echo e(__('labels.rows')); ?></span>
    <button class="btn-vx btn-vx-getitems" id="btnGetItems" type="button"
            onclick="openGetItemsModal()">
        <i class="fa-solid fa-list-check fa-sm"></i> <?php echo e(__('labels.get_items_from_po')); ?>

    </button>
</div>
<div class="po-tbl-outer">
    <div class="po-tbl-scroll">
        <table class="po-tbl">
            <thead>
                <tr>
                    <th style="width:36px"><?php echo e(__('labels.no')); ?></th>
                    <th style="width:88px"><?php echo e(__('labels.ref_po')); ?></th>
                    <th class="th-l" style="min-width:150px"><?php echo e(__('labels.product')); ?></th>
                    <th class="th-l" style="min-width:130px"><?php echo e(__('labels.chinese')); ?></th>
                    <th style="min-width:70px"><?php echo e(__('labels.qty')); ?></th>
                    <th style="min-width:60px"><?php echo e(__('labels.uom')); ?></th>
                    <th style="min-width:72px"><?php echo e(__('labels.currency')); ?></th>
                    <th style="min-width:90px"><?php echo e(__('labels.price')); ?></th>
                    <th style="min-width:85px"><?php echo e(__('labels.discount')); ?></th>
                    <th style="min-width:95px"><?php echo e(__('labels.total')); ?></th>
                    <th class="th-l" style="min-width:110px"><?php echo e(__('labels.note')); ?></th>
                    <th style="width:44px"></th>
                </tr>
            </thead>
            <tbody id="poItemsBody">
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr data-ordinal="<?php echo e($loop->iteration); ?>"
                    data-link-id="<?php echo e($item->LinkID); ?>"
                    data-link-ord="<?php echo e($item->LinkOrd); ?>">

                    <td><span class="item-no-badge"><?php echo e($loop->iteration); ?></span></td>
                    <td><span class="quo-tag"><?php echo e(__('labels.po')); ?> #<?php echo e($item->LinkID); ?>-<?php echo e($item->LinkOrd); ?></span></td>

                    <td class="td-l"><input class="tbl-inp item-product" readonly value="<?php echo e($item->Product); ?>"></td>
                    <td class="td-l"><input class="tbl-inp item-chinese" readonly value="<?php echo e($item->ProductChinese); ?>"></td>

                    <td>
                        <input type="number" style="text-align:center" class="tbl-inp item-qty"
                               value="<?php echo e($item->Qty); ?>" oninput="recalcTotal(this)" readonly>
                    </td>
                    <td>
                        <select class="tbl-sel item-uom" disabled>
                            <?php $__currentLoopData = $listuom; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($uom->SW); ?>" <?php echo e($uom->SW === ($item->UnitSW ?? $item->Unit) ? 'selected' : ''); ?>><?php echo e($uom->SW); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </td>
                    <td>
                        <select class="tbl-sel item-currency" disabled>
                            <?php $__currentLoopData = $listcurrency; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cur): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cur->SW); ?>" <?php echo e($cur->SW === ($item->CurrencySW ?? $item->Currency) ? 'selected' : ''); ?>><?php echo e($cur->SW); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </td>
                    <td>
                        <input type="number" style="text-align:right" class="tbl-inp item-price"
                               value="<?php echo e($item->Price); ?>" oninput="recalcTotal(this)" readonly>
                    </td>
                        
                    <td>
                        <input type="number" style="text-align:right" class="tbl-inp item-discount"
                               value="<?php echo e($item->Discount ?? 0); ?>" oninput="recalcTotal(this)"
                               <?php echo e($mode === 'sent' ? 'readonly' : ''); ?> placeholder="0">
                    </td>
                    <td>
                        <input type="number" style="text-align:right" class="tbl-inp item-total total-cell"
                               readonly value="<?php echo e(number_format($item->Total, 2, '.', '')); ?>">
                    </td>
                    <td class="td-l">
                        <input class="tbl-inp item-note" value="<?php echo e($item->Note ?? ''); ?>"
                               <?php echo e($mode === 'sent' ? 'readonly' : ''); ?> placeholder="<?php echo e(__('labels.ph_optional')); ?>">
                    </td>
                    <td>
                        <?php if($mode !== 'sent'): ?>
                        <button type="button" class="btn-del-row" onclick="removeItemRow(this)">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    <div class="po-empty-items" id="poEmptyItems" style="<?php echo e($countItems > 0 ? 'display:none;' : ''); ?>">
        <i class="fa-solid fa-box-open"></i>
        <?php echo e(__('messages.no_items')); ?>. <?php echo e(__('labels.press')); ?> <strong><?php echo e(__('labels.get_items_from_po')); ?></strong>
    </div>
</div>


<div class="po-section-title">
    <span><?php echo e(__('labels.additional_charges')); ?> · <span id="chargeCountLabel"><?php echo e(count($charges ?? [])); ?></span> <?php echo e(__('labels.rows')); ?></span>
    <?php if($mode !== 'sent'): ?>
    <button class="btn-add-charge" id="btnAddCharge" type="button" onclick="addChargeRow()">
        <i class="fa-solid fa-plus fa-sm"></i> <?php echo e(__('labels.add_charges')); ?>

    </button>
    <?php endif; ?>
</div>
<div class="po-tbl-outer">
    <div class="po-tbl-scroll">
        <table class="ch-tbl">
            <thead>
                <tr>
                    <th style="width:36px"><?php echo e(__('labels.no')); ?></th>
                    <th class="th-l" style="min-width:200px"><?php echo e(__('labels.description')); ?></th>
                    <th style="min-width:90px"><?php echo e(__('labels.amount')); ?></th>
                    <th class="th-l" style="min-width:120px"><?php echo e(__('labels.note')); ?></th>
                    <th style="width:44px"></th>
                </tr>
            </thead>
            <tbody id="chargesBody">
                <?php $__currentLoopData = ($charges ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $charge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr data-ordinal="<?php echo e($loop->iteration); ?>">
                    <td><span class="ch-no-badge"><?php echo e($loop->iteration); ?></span></td>
                    <td class="td-l">
                        <input class="tbl-inp ch-desc" value="<?php echo e($charge->Description); ?>"
                               <?php echo e($mode === 'sent' ? 'readonly' : ''); ?>

                               placeholder="<?php echo e(__('labels.ph_eg_shipping')); ?>">
                    </td>
                    <td>
                        <input type="number" style="text-align:right" class="tbl-inp ch-amount"
                               value="<?php echo e($charge->Amount); ?>" oninput="recalcSummary()"
                               <?php echo e($mode === 'sent' ? 'readonly' : ''); ?> placeholder="0">
                    </td>
                    <td class="td-l">
                        <input class="tbl-inp ch-note" value="<?php echo e($charge->Note ?? ''); ?>"
                               <?php echo e($mode === 'sent' ? 'readonly' : ''); ?> placeholder="<?php echo e(__('labels.ph_optional')); ?>">
                    </td>
                    <td>
                        <?php if($mode !== 'sent'): ?>
                        <button type="button" class="btn-del-row" onclick="removeChargeRow(this)">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    <div class="ch-empty" id="chargesEmpty" style="<?php echo e(count($charges ?? []) > 0 ? 'display:none;' : ''); ?>">
        <i class="fa-solid fa-receipt" style="font-size:1.5rem;display:block;margin-bottom:.4rem;"></i>
        <?php echo e(__('messages.no_additional_charges')); ?>

    </div>
</div>





<div class="po-summary">
    <div class="po-summary-grid">
        <div class="po-summary-item">
            <label><?php echo e(__('labels.subtotal')); ?></label>
            <div class="val" id="summarySubTotal"><?php echo e(number_format($Header->SubTotal ?? 0, 2)); ?></div>
        </div>
        <div class="po-summary-item">
            <label><?php echo e(__('labels.item_discount')); ?></label>
            <div class="val" id="summaryDiscount" style="color:#dc2626;">-<?php echo e(number_format($Header->DiscountAmount ?? 0, 2)); ?></div>
        </div>
        <div class="po-summary-item">
            <label><?php echo e(__('labels.net_total')); ?></label>
            <div class="val" id="summaryNetTotal" style="color:#2c2738;"><?php echo e(number_format(($Header->SubTotal ?? 0) - ($Header->DiscountAmount ?? 0), 2)); ?></div>
        </div>
        <div class="po-summary-item">
            <label><?php echo e(__('labels.addtl_discount')); ?></label>
            <div style="display:flex;align-items:center;gap:6px;justify-content:flex-end;">
                <input type="number" id="discountGlobal"
                       value="<?php echo e($Header->DiscountGlobal ?? 0); ?>"
                       oninput="recalcSummary()"
                       <?php echo e($mode === 'sent' ? 'readonly' : ''); ?>

                       placeholder="0"
                       style="width:130px;padding:.3rem .5rem;font-size:.85rem;font-weight:700;
                              border:1px solid #fecaca;border-radius:6px;color:#dc2626;
                              text-align:right;background:#fff;">
            </div>
        </div>
        <div class="po-summary-item">
            <label><?php echo e(__('labels.charges')); ?></label>
            <div class="val" id="summaryCharges" style="color:#f97316;">+<?php echo e(number_format($Header->ChargesTotal ?? 0, 2)); ?></div>
        </div>
        <div class="po-summary-item">
            <label><?php echo e(__('labels.grand_total')); ?></label>
            <div class="val grand" id="summaryGrandTotal"><?php echo e(number_format($Header->GrandTotal ?? 0, 2)); ?></div>
        </div>
    </div>
</div>


<div class="po-action-bar">
    <div style="font-size:.8rem;color:black;">
        <?php if($mode === 'sent'): ?>
            <span style="color:#28c76f;"><i class="fa-solid fa-circle-check fa-sm"></i> <?php echo e(__('labels.invoice_has_been_sent')); ?></span>
        <?php elseif($mode === 'view'): ?>
            <span class="badge-draft"><?php echo e(__('labels.badge_draft')); ?></span>
            &nbsp; <?php echo e(__('labels.press')); ?> <strong><?php echo e(__('labels.edit')); ?></strong> <?php echo e(__('labels.to_modify_the_data')); ?>

        <?php else: ?>
            <span style="color:#7367f0;"><i class="fa-solid fa-circle-info fa-xs"></i>
            <?php echo e(__('messages.select_items_po_fill_save')); ?></span>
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
                    <?php echo e(__('messages.select_po_items')); ?>

                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p style="font-size:.78rem;color:#a8aaae;margin-bottom:.625rem;">
                    <?php echo e(__('messages.modal_inv_from_po')); ?>

                </p>
                <div class="gi-toolbar">
                    <input type="text" class="gi-search" id="giSearch"
                           placeholder="<?php echo e(__('labels.ph_find_product_supplier_po')); ?>"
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
                                <th style="width:96px;"><?php echo e(__('labels.ref_po')); ?></th>
                                <th><?php echo e(__('labels.product')); ?></th>
                                <th><?php echo e(__('labels.chinese')); ?></th>
                                <th style="width:80px;text-align:right;"><?php echo e(__('labels.qty_available')); ?></th>
                                <th style="width:50px;"><?php echo e(__('labels.uom')); ?></th>
                                <th style="width:90px;text-align:right;"><?php echo e(__('labels.price')); ?></th>
                                <th><?php echo e(__('labels.supplier')); ?></th>
                            </tr>
                        </thead>
                        <tbody id="giBody">
                            <tr><td colspan="8" style="text-align:center;padding:1.5rem;color:#a8aaae;">
                                <?php echo e(__('labels.loading_data')); ?>

                            </td></tr>
                        </tbody>
                    </table>
                </div>
                <div style="font-size:.75rem;color:#7367f0;margin-top:.5rem;">
                    <i class="fa-solid fa-circle-check fa-xs"></i>
                    <span id="giSelCount">0</span> <?php echo e(__('labels.items_selected')); ?>

                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal"><?php echo e(__('labels.cancel')); ?></button>
                <button class="btn btn-primary btn-sm" id="btnGiConfirm" onclick="confirmGetItems()">
                    <i class="fa-solid fa-plus fa-sm me-1"></i> <?php echo e(__('labels.add_to_invoice')); ?>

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
                            <tr><th><?php echo e(__('labels.no')); ?></th><th><?php echo e(__('labels.product')); ?></th><th><?php echo e(__('labels.cur')); ?></th>
                                <th class="text-end"><?php echo e(__('labels.qty')); ?></th>
                                <th class="text-end"><?php echo e(__('labels.price')); ?></th>
                                <th class="text-end"><?php echo e(__('labels.disc')); ?></th>
                                <th class="text-end"><?php echo e(__('labels.total')); ?></th></tr>
                        </thead>
                        <tbody id="poModalBody"></tbody>
                        <tfoot id="poModalFoot"></tfoot>
                    </table>
                </div>
                <div id="poModalCharges"></div>
                <div id="poModalGrandTotal"></div>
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
    var ID_INV    = <?php echo e($Header->ID ?? 'null'); ?>;
    var INIT_MODE = '<?php echo e($mode); ?>';
    var currentMode = INIT_MODE;
    var HAS_SJ    = <?php echo e($Header->idSJ ? 'true' : 'false'); ?>;

    var UOM_LIST = <?php echo json_encode(collect($listuom)->pluck('SW')); ?>;
    var CUR_LIST = <?php echo json_encode(collect($listcurrency)->pluck('SW')); ?>;

    var giItems = [];

    // ── Hitung ulang total per baris + summary ───────────────────
    function recalcTotal(el) {
        const tr       = el.closest('tr');
        const qty      = parseFloat(tr.querySelector('.item-qty')?.value      || 0);
        const price    = parseFloat(tr.querySelector('.item-price')?.value    || 0);
        const discount = parseFloat(tr.querySelector('.item-discount')?.value || 0);
        const total    = Math.max((qty * price) - discount, 0);
        const tot      = tr.querySelector('.item-total');
        if (tot) tot.value = total.toFixed(2);
        recalcSummary();
    }

    // ── Recalc summary totals (items + charges) ────────────────
    // function recalcSummary() {
    //     let subTotal = 0, totalDiscount = 0;
    //     document.querySelectorAll('#poItemsBody tr').forEach(tr => {
    //         const qty      = parseFloat(tr.querySelector('.item-qty')?.value      || 0);
    //         const price    = parseFloat(tr.querySelector('.item-price')?.value    || 0);
    //         const discount = parseFloat(tr.querySelector('.item-discount')?.value || 0);
    //         subTotal      += qty * price;
    //         totalDiscount += discount;
    //     });

    //     let totalCharges = 0;
    //     document.querySelectorAll('#chargesBody tr').forEach(tr => {
    //         totalCharges += parseFloat(tr.querySelector('.ch-amount')?.value || 0);
    //     });

    //     const grand = Math.max(subTotal - totalDiscount + totalCharges, 0);
    //     document.getElementById('summarySubTotal').textContent   = subTotal.toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2});
    //     document.getElementById('summaryDiscount').textContent   = '-' + totalDiscount.toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2});
    //     document.getElementById('summaryCharges').textContent    = '+' + totalCharges.toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2});
    //     document.getElementById('summaryGrandTotal').textContent = grand.toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2});
    // }

    function recalcSummary() {
        var subTotal = 0, totalDiscount = 0;
        document.querySelectorAll('#poItemsBody tr').forEach(function(tr) {
            var qty      = parseFloat(tr.querySelector('.item-qty')?.value      || 0);
            var price    = parseFloat(tr.querySelector('.item-price')?.value    || 0);
            var discount = parseFloat(tr.querySelector('.item-discount')?.value || 0);
            subTotal      += qty * price;
            totalDiscount += discount;
        });

        var totalCharges = 0;
        document.querySelectorAll('#chargesBody tr').forEach(function(tr) {
            totalCharges += parseFloat(tr.querySelector('.ch-amount')?.value || 0);
        });

        var netTotal     = subTotal - totalDiscount;
        var discGlobal   = parseFloat(document.getElementById('discountGlobal')?.value || 0);
        var grand        = Math.max(netTotal - discGlobal + totalCharges, 0);

        var fmt = {minimumFractionDigits:2, maximumFractionDigits:2};
        document.getElementById('summarySubTotal').textContent    = subTotal.toLocaleString('en-US', fmt);
        document.getElementById('summaryDiscount').textContent    = '-' + totalDiscount.toLocaleString('en-US', fmt);
        document.getElementById('summaryNetTotal').textContent    = netTotal.toLocaleString('en-US', fmt);
        document.getElementById('summaryCharges').textContent     = '+' + totalCharges.toLocaleString('en-US', fmt);
        document.getElementById('summaryGrandTotal').textContent  = grand.toLocaleString('en-US', fmt);
    }

    // ── Renumber baris + update counter ───────────────────────────
    function renumberRows() {
        const rows = document.querySelectorAll('#poItemsBody tr');
        rows.forEach((tr, i) => {
            tr.dataset.ordinal = i + 1;
            const badge = tr.querySelector('.item-no-badge');
            if (badge) badge.textContent = i + 1;
        });
        const cnt = rows.length;
        document.getElementById('itemCountLabel').textContent  = cnt;
        document.getElementById('itemCountFooter').textContent = cnt;
        document.getElementById('poEmptyItems').style.display  = cnt > 0 ? 'none' : '';
        recalcSummary();
    }

    // ── Hapus baris item ──────────────────────────────────────────
    function removeItemRow(btn) {
        btn.closest('tr')?.remove();
        renumberRows();
    }

    // ── Charges: add / remove / collect / renumber ────────────────
    function addChargeRow() {
        const ro = currentMode === 'sent' ? 'readonly' : '';
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><span class="ch-no-badge">0</span></td>
            <td class="td-l"><input class="tbl-inp ch-desc" value="" ${ro}
                       placeholder="<?php echo e(__('labels.ph_eg_shipping')); ?>"></td>
            <td><input type="number" style="text-align:right" class="tbl-inp ch-amount"
                       value="0" oninput="recalcSummary()" ${ro} placeholder="0"></td>
            <td class="td-l"><input class="tbl-inp ch-note" value="" ${ro}
                       placeholder="<?php echo e(__('labels.ph_optional')); ?>"></td>
            <td><button type="button" class="btn-del-row" onclick="removeChargeRow(this)">
                    <i class="fa-solid fa-trash"></i></button></td>
        `;
        document.getElementById('chargesBody').appendChild(tr);
        renumberCharges();
    }

    function removeChargeRow(btn) {
        btn.closest('tr')?.remove();
        renumberCharges();
        recalcSummary();
    }

    function renumberCharges() {
        const rows = document.querySelectorAll('#chargesBody tr');
        rows.forEach((tr, i) => {
            tr.dataset.ordinal = i + 1;
            const badge = tr.querySelector('.ch-no-badge');
            if (badge) badge.textContent = i + 1;
        });
        document.getElementById('chargeCountLabel').textContent = rows.length;
        document.getElementById('chargesEmpty').style.display   = rows.length > 0 ? 'none' : '';
    }

    function collectCharges() {
        const rows = [];
        document.querySelectorAll('#chargesBody tr').forEach((tr, i) => {
            rows.push({
                ordinal     : i + 1,
                description : tr.querySelector('.ch-desc')?.value   ?? '',
                amount      : parseFloat(tr.querySelector('.ch-amount')?.value ?? 0),
                note        : tr.querySelector('.ch-note')?.value   ?? '',
            });
        });
        return rows;
    }

    // ── Link key helpers ─────────────────────────────────────────
    function linkKey(id, ord) {
        const a = (id  === null || id  === undefined || id  === '') ? '' : String(id).trim();
        const b = (ord === null || ord === undefined || ord === '') ? '' : String(ord).trim();
        return a + '-' + b;
    }
    function existingLinkKeys() {
        const keys = new Set();
        document.querySelectorAll('#poItemsBody tr').forEach(tr => {
            keys.add(linkKey(tr.dataset.linkId, tr.dataset.linkOrd));
        });
        return keys;
    }

    // Tipe (Y/N) yang sudah "terkunci" dari item yang sudah ada di invoice.
    // null = belum ada item bertipe -> masih bebas pilih Internal atau Eksternal.
    function establishedInvType() {
        let t = null;
        document.querySelectorAll('#poItemsBody tr').forEach(tr => {
            if (t === null && (tr.dataset.type === 'Y' || tr.dataset.type === 'N')) t = tr.dataset.type;
        });
        // Fallback: invoice yang sedang diedit (baris lama dari server tanpa dataset.type)
        // pakai Type yang sudah tersimpan di header.
        if (t === null) {
            const stored = <?php echo json_encode($Header->Type ?? '', 15, 512) ?>;
            if (stored === 'Y' || stored === 'N') t = stored;
        }
        return t;
    }

    function optionsHtml(list, selected) {
        return list.map(v =>
            `<option value="${v}" ${v === selected ? 'selected' : ''}>${v}</option>`
        ).join('');
    }

    function escAttr(s) {
        return String(s ?? '').replace(/"/g, '&quot;').replace(/</g, '&lt;');
    }

    // ── Tambah baris item ke tabel Invoice ────────────────────────
    function appendItemRow(it) {
        // const disabled ='disabled';
        // const ro       = 'readonly';
        const disabled = currentMode === 'sent' ? 'disabled' : '';
        const ro       = currentMode === 'sent' ? 'readonly' : '';
        const qty      = it.Qty ?? 0;
        const price    = it.Price ?? 0;
        const discount = it.Discount ?? 0;
        const total    = Math.max((parseFloat(qty) * parseFloat(price)) - parseFloat(discount), 0).toFixed(2);

        const tr = document.createElement('tr');
        tr.dataset.linkId  = it.IDQuot ?? it.LinkID ?? '';
        tr.dataset.linkOrd = it.OrdQuot ?? it.LinkOrd ?? '';
        tr.dataset.type    = it.Type ?? '';   // Y=Internal / N=Eksternal (untuk cegah campur)
        // tr.innerHTML = `
        //     <td><span class="item-no-badge">0</span></td>
        //     <td><span class="quo-tag"><?php echo e(__('labels.po')); ?> #${tr.dataset.linkId}-${tr.dataset.linkOrd}</span></td>
        //     <td class="td-l"><input class="tbl-inp item-product" readonly value="${escAttr(it.Product)}"></td>
        //     <td class="td-l"><input class="tbl-inp item-chinese" readonly value="${escAttr(it.ProductChinese)}"></td>
        //     <td><input type="number" style="text-align:center" class="tbl-inp item-qty"
        //                value="${qty}" oninput="recalcTotal(this)" ${ro}></td>
        //     <td><select class="tbl-sel item-uom" ${disabled}>${optionsHtml(UOM_LIST, it.UnitSW ?? it.Unit)}</select></td>
        //     <td><select class="tbl-sel item-currency" ${disabled}>${optionsHtml(CUR_LIST, it.CurrencySW ?? it.Currency)}</select></td>
        //     <td><input type="number" style="text-align:right" class="tbl-inp item-price"
        //                value="${price}" oninput="recalcTotal(this)" ${ro}></td>
        //     <td><input type="number" style="text-align:right" class="tbl-inp item-discount"
        //                value="${discount}" oninput="recalcTotal(this)" ${ro} placeholder="0"></td>
        //     <td><input type="number" style="text-align:right" class="tbl-inp item-total total-cell"
        //                readonly value="${total}"></td>
        //     <td class="td-l"><input class="tbl-inp item-note" value="${escAttr(it.Note || '')}"
        //                placeholder="Optional..."></td>
        //     <td><button type="button" class="btn-del-row" onclick="removeItemRow(this)">
        //             <i class="fa-solid fa-trash"></i></button></td>
        // `;
        tr.innerHTML = `
            <td><span class="item-no-badge">0</span></td>
            <td><span class="quo-tag"><?php echo e(__('labels.po')); ?> #${tr.dataset.linkId}-${tr.dataset.linkOrd}</span></td>
            <td class="td-l"><input class="tbl-inp item-product" readonly value="${escAttr(it.Product)}"></td>
            <td class="td-l"><input class="tbl-inp item-chinese" readonly value="${escAttr(it.ProductChinese)}"></td>
            <td><input type="number" style="text-align:center" class="tbl-inp item-qty"
                       value="${qty}" oninput="recalcTotal(this)" ${ro}></td>
            <td><select class="tbl-sel item-uom" ${disabled}>${optionsHtml(UOM_LIST, it.UnitSW ?? it.Unit)}</select></td>
            <td><select class="tbl-sel item-currency" ${disabled}>${optionsHtml(CUR_LIST, it.CurrencySW ?? it.Currency)}</select></td>
            <td><input type="number" style="text-align:right" class="tbl-inp item-price"
                       value="${price}" oninput="recalcTotal(this)" ${ro}></td>
            <td><input type="number" style="text-align:right" class="tbl-inp item-discount"
                       value="${discount}" oninput="recalcTotal(this)" ${ro} placeholder="0"></td>
            <td><input type="number" style="text-align:right" class="tbl-inp item-total total-cell"
                       readonly value="${total}"></td>
            <td class="td-l"><input class="tbl-inp item-note" value="${escAttr(it.Note || '')}" ${ro}
                       placeholder="<?php echo e(__('labels.ph_optional')); ?>"></td>
            <td><button type="button" class="btn-del-row" onclick="removeItemRow(this)">
                    <i class="fa-solid fa-trash"></i></button></td>
        `;
        document.getElementById('poItemsBody').appendChild(tr);
    }

    // ── Modal Get Items ───────────────────────────────────────────
    function openGetItemsModal() {
        new bootstrap.Modal(document.getElementById('getItemsModal')).show();
        loadGiItems();
    }

    function loadGiItems() {
        document.getElementById('giBody').innerHTML =
            `<tr><td colspan="8" style="text-align:center;padding:1.5rem;color:#a8aaae;"><?php echo e(__('labels.loading_data')); ?></td></tr>`;
        $.ajax({
            type: 'GET', url: '/Buying/PurchaseInvoice/availableItems',
            data: { current_inv: ID_INV ?? '' },
            dataType: 'JSON',
            success(res) {
                giItems = res.success ? (res.data.items || []) : [];
                renderGiList();
            },
            error() {
                document.getElementById('giBody').innerHTML =
                    `<tr><td colspan="8" style="text-align:center;padding:1.5rem;color:#dc2626;"><?php echo e(__('labels.failed_to_load')); ?></td></tr>`;
            }
        });
    }

    // function renderGiList() {
    //     const q       = document.getElementById('giSearch').value.toLowerCase();
    //     const already = existingLinkKeys();
    //     const body    = document.getElementById('giBody');
    //     body.innerHTML = '';

    //     const filtered = giItems.filter(it => {
    //         if (already.has(linkKey(it.IDQuot, it.OrdQuot))) return false;
    //         if (!q) return true;
    //         const hay = (it.Product + ' ' + it.ProductChinese + ' ' +
    //                      it.Supplier + ' ' + it.CodePO + ' ' + it.RefNo).toLowerCase();
    //         return hay.includes(q);
    //     });

    //     if (filtered.length === 0) {
    //         body.innerHTML =
    //             `<tr><td colspan="8" style="text-align:center;padding:1.5rem;color:#a8aaae;"><?php echo e(__('messages.no_items_available')); ?></td></tr>`;
    //         updateGiCount();
    //         return;
    //     }

    //     filtered.forEach(it => {
    //         const key = linkKey(it.IDQuot, it.OrdQuot);
    //         const tr = document.createElement('tr');
    //         tr.innerHTML = `
    //             <td style="text-align:center;">
    //                 <input type="checkbox" class="gi-chk gi-row-chk"
    //                        value="${key}" onchange="updateGiCount()">
    //             </td>
    //             <td><span class="quo-tag">${it.CodePO ?? ('<?php echo e(__('labels.po')); ?> #' + it.IDQuot)}</span><br>
    //                 <span style="font-size:.66rem;color:#a8aaae;">item ${it.OrdQuot}</span></td>
    //             <td>${escAttr(it.Product)}</td>
    //             <td>${escAttr(it.ProductChinese)}</td>
    //             <td style="text-align:right;">${Number(it.Qty).toLocaleString('id-ID')}</td>
    //             <td>${escAttr(it.UnitSW)}</td>
    //             <td style="text-align:right;">${Number(it.Price).toLocaleString('en-US',{minimumFractionDigits:2})}</td>
    //             <td>${escAttr(it.Supplier)}</td>
    //         `;
    //         body.appendChild(tr);
    //     });
    //     document.getElementById('giCheckAll').checked = false;
    //     updateGiCount();
    // }

    function renderGiList() {
        const q       = document.getElementById('giSearch').value.toLowerCase();
        const already = existingLinkKeys();
        const body    = document.getElementById('giBody');
        body.innerHTML = '';

        const filtered = giItems.filter(it => {
            // Sembunyikan item yang sudah ada di tabel invoice
            if (already.has(linkKey(it.IDQuot, it.OrdQuot))) return false;
            if (!q) return true;
            const hay = (it.Product + ' ' + it.ProductChinese + ' ' +
                        it.Supplier + ' ' + it.CodePO + ' ' + it.RefNo).toLowerCase();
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
            const typeBadge = it.Type === 'Y'
                ? '<span class="gi-type gi-type-int"><?php echo e(__('labels.internal')); ?></span>'
                : it.Type === 'N'
                    ? '<span class="gi-type gi-type-ext"><?php echo e(__('labels.external')); ?></span>'
                    : '';
            const tr = document.createElement('tr');
            tr.dataset.giType = it.Type ?? '';
            tr.innerHTML = `
                <td style="text-align:center;">
                    <input type="checkbox" class="gi-chk gi-row-chk"
                        value="${key}" onchange="updateGiCount()">
                </td>
                <td>
                    <span style="display:inline-flex;align-items:center;gap:5px;white-space:nowrap;">
                        <span class="quo-tag">${it.CodePO ?? ('<?php echo e(__('labels.po')); ?> #' + it.IDQuot)}</span>${typeBadge}
                    </span><br>
                    <span style="font-size:.66rem;color:#a8aaae;"><?php echo e(__('labels.item')); ?> ${it.OrdQuot}</span></td>
                <td>${escAttr(it.Product)}</td>
                <td>${escAttr(it.ProductChinese)}</td>
                <td style="text-align:right;">
                    ${Number(it.Qty).toLocaleString('id-ID')}
                    <br><span style="font-size:.64rem;color:#a8aaae;">
                        <?php echo e(__('labels.po')); ?>: ${Number(it.QtyPO).toLocaleString('id-ID')}
                        ${it.QtyPending != it.QtyPO
                            ? ' · <?php echo e(__('labels.remaining')); ?>: ' + Number(it.QtyPending).toLocaleString('id-ID')
                            : ''}
                    </span>
                </td>
                <td>${escAttr(it.UnitSW)}</td>
                <td style="text-align:right;">${Number(it.Price).toLocaleString('en-US',{minimumFractionDigits:2})}</td>
                <td>${escAttr(it.Supplier)}</td>
            `;
            // Klik di mana saja pada baris = toggle checkbox (tanpa harus centang kotaknya)
            tr.style.cursor = 'pointer';
            tr.addEventListener('click', function(e) {
                if (e.target.type === 'checkbox') return; // biarkan default kalau klik kotaknya langsung
                const chk = this.querySelector('.gi-row-chk');
                if (chk) { chk.checked = !chk.checked; updateGiCount(); }
            });
            body.appendChild(tr);
        });
        document.getElementById('giCheckAll').checked = false;
        updateGiCount();
    }

    function giToggleAll(master) {
        if (master.checked) {
            // Saat "pilih semua", batasi hanya satu tipe (yang sudah terkunci, atau tipe
            // baris pertama yang tersedia) agar tidak mencampur Internal & Eksternal.
            let active = establishedInvType();
            const rows = [...document.querySelectorAll('#giBody tr')];
            if (!active) {
                for (const tr of rows) {
                    if (tr.dataset.giType === 'Y' || tr.dataset.giType === 'N') { active = tr.dataset.giType; break; }
                }
            }
            rows.forEach(tr => {
                const cb = tr.querySelector('.gi-row-chk');
                if (!cb) return;
                const t = tr.dataset.giType;
                cb.checked = !active || !(t === 'Y' || t === 'N') || t === active;
            });
        } else {
            document.querySelectorAll('.gi-row-chk').forEach(cb => { cb.checked = false; });
        }
        updateGiCount();
    }

    // Kunci tipe: kalau invoice/pilihan sudah punya tipe (Y/N), baris tipe lain di-disable.
    function applyTypeLock() {
        let active = establishedInvType();
        if (!active) {
            document.querySelectorAll('.gi-row-chk:checked').forEach(cb => {
                if (active) return;
                const tr = cb.closest('tr');
                if (tr && (tr.dataset.giType === 'Y' || tr.dataset.giType === 'N')) active = tr.dataset.giType;
            });
        }
        document.querySelectorAll('#giBody tr').forEach(tr => {
            const cb = tr.querySelector('.gi-row-chk');
            if (!cb) return;
            const t = tr.dataset.giType;
            const block = active && (t === 'Y' || t === 'N') && t !== active;
            cb.disabled = block;
            tr.style.opacity = block ? '0.45' : '';
            tr.style.pointerEvents = block ? 'none' : '';
        });
    }

    function updateGiCount() {
        applyTypeLock();
        const n = document.querySelectorAll('.gi-row-chk:checked').length;
        document.getElementById('giSelCount').textContent = n;
    }

    function confirmGetItems() {
        const picked = [...document.querySelectorAll('.gi-row-chk:checked')].map(cb => cb.value);
        if (picked.length === 0) {
            Swal.fire({ icon:'info', title:'<?php echo e(__('messages.no_items')); ?>', text:'<?php echo e(__('messages.select_at_least_1_item')); ?>' });
            return;
        }

        // ── Cegah campur Internal & Eksternal dalam 1 invoice ──
        const typeSet = new Set();
        const est = establishedInvType();
        if (est) typeSet.add(est);
        picked.forEach(key => {
            const it = giItems.find(x => linkKey(x.IDQuot, x.OrdQuot) === key);
            if (it && (it.Type === 'Y' || it.Type === 'N')) typeSet.add(it.Type);
        });
        if (typeSet.size > 1) {
            Swal.fire({ icon:'warning', title:<?php echo json_encode(__('messages.title_warning'), 15, 512) ?>, text:<?php echo json_encode(__('messages.inv_cannot_mix_type'), 15, 512) ?> });
            return;
        }

        const already = existingLinkKeys();
        let added = 0;
        picked.forEach(key => {
            if (already.has(key)) return;
            const it = giItems.find(x => linkKey(x.IDQuot, x.OrdQuot) === key);
            if (it) { appendItemRow(it); added++; }
        });
        renumberRows();

        if ((currentMode === 'create' || currentMode === 'edit') && added > 0) {
            const first = giItems.find(x => linkKey(x.IDQuot, x.OrdQuot) === picked[0]);
            if (first) autofillHeader(first);
        }

        bootstrap.Modal.getInstance(document.getElementById('getItemsModal'))?.hide();
        if (added > 0) {
            Swal.fire({ icon:'success', title:'<?php echo e(__('messages.title_success')); ?>',
                text:`${added}<?php echo e(__('labels.items_added')); ?>`,
                timer:1400, showConfirmButton:false });
        }
    }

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
        document.querySelectorAll('#poItemsBody tr').forEach(tr => {
            rows.push({
                ordinal         : parseInt(tr.dataset.ordinal),
                product         : tr.querySelector('.item-product')?.value  ?? '',
                product_chinese : tr.querySelector('.item-chinese')?.value  ?? '',
                qty             : parseFloat(tr.querySelector('.item-qty')?.value       ?? 0),
                uom             : tr.querySelector('.item-uom')?.value      ?? '',
                currency        : tr.querySelector('.item-currency')?.value ?? '',
                price           : parseFloat(tr.querySelector('.item-price')?.value     ?? 0),
                discount        : parseFloat(tr.querySelector('.item-discount')?.value  ?? 0),
                note            : tr.querySelector('.item-note')?.value     ?? '',
                link_id         : parseInt(tr.dataset.linkId  ?? 0),
                link_ord        : parseInt(tr.dataset.linkOrd ?? 0),
            });
        });
        return rows;
    }

    // ── Currency header -> sinkron ke semua baris ─────────────────
    $('#currency').on('change', function () {
        const currency = $(this).find('option:selected').text();
        document.querySelectorAll('#poItemsBody tr').forEach(tr => {
            const sel = tr.querySelector('.item-currency');
            if (sel) $(sel).val(currency);
        });
    });

    // ── Build payload ─────────────────────────────────────────────
    function buildPayload() {
        return {
            id_inv         : ID_INV,
            trans_date     : document.getElementById('transDate')?.value       ?? '',
            due_date       : document.getElementById('duedate')?.value         ?? '',
            supplier       : document.getElementById('supplier')?.value        ?? '',
            currency       : document.getElementById('currency')?.value        ?? '',
            exchangerate   : document.getElementById('exchangerate')?.value    ?? '',
            payment_terms  : document.getElementById('paymentTerms')?.value    ?? '',
            remarks        : document.getElementById('remarksInput')?.value    ?? '',
            discount_global : parseFloat(document.getElementById('discountGlobal')?.value || 0),
            items          : collectItems(),
            charges        : collectCharges(),
        };
    }

    // ── Disable/enable form ───────────────────────────────────────
    function setFormDisabled(disabled) {
        // ['supplier','paymentTerms','currency','exchangerate','remarksInput','transDate','duedate']
        ['supplier','paymentTerms','currency','exchangerate','remarksInput','transDate','duedate','discountGlobal']
            .forEach(id => {
                const el = document.getElementById(id);
                if (!el) return;
                if (el.tagName === 'SELECT') el.disabled = disabled;
                else el.readOnly = disabled;
            });
        document.querySelectorAll('.item-qty,.item-price,.item-discount,.item-note')
            .forEach(el => { el.disabled = disabled; el.readOnly = disabled; });
        document.querySelectorAll('.item-uom,.item-currency')
            .forEach(el => el.disabled = disabled);
        // charges
        document.querySelectorAll('.ch-desc,.ch-amount,.ch-note')
            .forEach(el => { el.disabled = disabled; el.readOnly = disabled; });
        document.querySelectorAll('.btn-del-row')
            .forEach(el => el.style.display = disabled ? 'none' : '');
        // hide add charge button
        const btnCharge = document.getElementById('btnAddCharge');
        if (btnCharge) btnCharge.style.display = disabled ? 'none' : '';
    }

    function enterEditMode() {
        currentMode = 'edit';
        setFormDisabled(false);
        document.getElementById('btnEdit')?.classList.add('d-none');
        document.getElementById('btnSubmit')?.classList.add('d-none');
        document.getElementById('btnCancelEdit')?.classList.remove('d-none');
        document.getElementById('btnUpdate')?.classList.remove('d-none');
        document.querySelectorAll('.js-print-btn').forEach(el => el.classList.add('d-none'));
        document.getElementById('btnGetItems')?.classList.remove('d-none');
    }

    function cancelEditMode() {
        if (ID_INV) { klikProses(ID_INV); return; }
        currentMode = 'view';
        setFormDisabled(true);
    }

    if (currentMode === 'view' || currentMode === 'sent') {
        setFormDisabled(true);
        document.getElementById('btnGetItems')?.classList.add('d-none');
    }

    // ── Init: recalc summary on load ─────────────────────────────
    recalcSummary();

    // ── Modal konfirmasi ──────────────────────────────────────────
    function openConfirmModal(mode) {
        const items = collectItems();
        if ((mode === 'save' || mode === 'update') && items.length === 0) {
            Swal.fire({ icon:'warning', title:'<?php echo e(__('messages.no_items')); ?>', text:'<?php echo e(__('messages.add_at_least_1_item')); ?>' });
            return;
        }
        const cfg = {
            save  : { title:'<?php echo e(__('messages.confirm_save_inv_draft')); ?>', desc:'<?php echo e(__('messages.data_will_save')); ?>',      btn:'<?php echo e(__('labels.save_draft')); ?>', icon:'fa-floppy-disk', fn: doSave },
            update: { title:'<?php echo e(__('messages.confirm_update_inv')); ?>',       desc:'<?php echo e(__('messages.data_will_update')); ?>',     btn:'<?php echo e(__('labels.update')); ?>',       icon:'fa-floppy-disk', fn: doSave },
            submit: { title:'<?php echo e(__('messages.confirm_submit_send_inv')); ?>',desc:'<?php echo e(__('messages.inv_will_be_sent')); ?>',     btn:'<?php echo e(__('labels.send_invoice')); ?>',icon:'fa-paper-plane', fn: doSubmit },
        };
        const c = cfg[mode];
        document.getElementById('poModalTitle').textContent = c.title;
        document.getElementById('poModalDesc').textContent  = c.desc;
        const btn = document.getElementById('poModalAction');
        btn.innerHTML = `<i class="fa-solid ${c.icon} fa-sm"></i>&nbsp; ${c.btn}`;
        btn.onclick   = c.fn;

        const tbody = document.getElementById('poModalBody');
        tbody.innerHTML = '';
        let sumSub = 0, sumDisc = 0, sumTotal = 0;

        items.forEach((item, i) => {
            const lineTotal = Math.max((item.qty * item.price) - item.discount, 0);
            sumSub   += item.qty * item.price;
            sumDisc  += item.discount;
            sumTotal += lineTotal;
            tbody.innerHTML += `<tr>
                <td>${i+1}</td>
                <td><div style="font-weight:500;">${item.product}</div>
                    <div style="font-size:.75rem;color:#aaa;">${item.product_chinese}</div></td>
                <td>${item.currency}</td>
                <td class="text-end">${parseFloat(item.qty).toLocaleString('id-ID',{minimumFractionDigits:2})} ${item.uom}</td>
                <td class="text-end">${parseFloat(item.price).toLocaleString('en-US',{minimumFractionDigits:2})}</td>
                <td class="text-end">${parseFloat(item.discount).toLocaleString('en-US',{minimumFractionDigits:2})}</td>
                <td class="text-end fw-bold" style="color:#7367f0">${lineTotal.toLocaleString('en-US',{minimumFractionDigits:2})}</td>
            </tr>`;
        });

        document.getElementById('poModalFoot').innerHTML = `
            <tr class="table-light">
                <td colspan="3"></td>
                <td class="text-end fw-bold" style="font-size:.75rem;"><?php echo e(__('labels.subtotal')); ?></td>
                <td class="text-end">${sumSub.toLocaleString('en-US',{minimumFractionDigits:2})}</td>
                <td class="text-end" style="color:#dc2626;">-${sumDisc.toLocaleString('en-US',{minimumFractionDigits:2})}</td>
                <td class="text-end fw-bold" style="color:#7367f0">${sumTotal.toLocaleString('en-US',{minimumFractionDigits:2})}</td>
            </tr>`;

        // Charges in modal
        const charges = collectCharges();
        let chargesTotal = 0;
        charges.forEach(ch => { chargesTotal += ch.amount; });

        const chDiv = document.getElementById('poModalCharges');
        chDiv.innerHTML = '';
        if (charges.length > 0) {
            let chargesHtml = `<div style="margin-top:.75rem;"><strong style="font-size:.75rem;color:#f97316;">
                <i class="fa-solid fa-receipt fa-xs"></i> <?php echo e(__('labels.additional_charges')); ?></strong>
                <table class="table table-bordered table-sm mt-1" style="font-size:.8rem;">
                <thead class="table-light"><tr><th><?php echo e(__('labels.no')); ?></th><th><?php echo e(__('labels.description')); ?></th><th class="text-end"><?php echo e(__('labels.amount')); ?></th><th><?php echo e(__('labels.note')); ?></th></tr></thead><tbody>`;
            charges.forEach((ch, ci) => {
                chargesHtml += `<tr><td>${ci+1}</td><td>${ch.description}</td>
                    <td class="text-end">${ch.amount.toLocaleString('en-US',{minimumFractionDigits:2})}</td>
                    <td>${ch.note}</td></tr>`;
            });
            chargesHtml += `</tbody><tfoot><tr class="table-light">
                <td colspan="2" class="text-end fw-bold" style="font-size:.75rem;"><?php echo e(__('labels.charges')); ?> <?php echo e(__('labels.total')); ?></td>
                <td class="text-end fw-bold" style="color:#f97316;">+${chargesTotal.toLocaleString('en-US',{minimumFractionDigits:2})}</td>
                <td></td></tr></tfoot></table></div>`;
            chDiv.innerHTML = chargesHtml;
        }

        // Grand total with charges
        // const modalGrand = Math.max(sumTotal + chargesTotal, 0);
        // document.getElementById('poModalGrandTotal').innerHTML = `
        //     <div style="margin-top:.75rem;text-align:right;font-size:1rem;font-weight:700;color:#7367f0;">
        //     Grand Total: ${modalGrand.toLocaleString('en-US',{minimumFractionDigits:2})}</div>`;

        var discGlobal = parseFloat(document.getElementById('discountGlobal')?.value || 0);
        var netTotal   = sumTotal;
        var modalGrand = Math.max(netTotal - discGlobal + chargesTotal, 0);
        var fmt        = {minimumFractionDigits:2};

        var grandHtml = `<div style="margin-top:.75rem;text-align:right;font-size:.82rem;color:#555;">
            <?php echo e(__('labels.net_total')); ?>: ${netTotal.toLocaleString('en-US', fmt)}</div>`;

        if (discGlobal > 0) {
            grandHtml += `<div style="text-align:right;font-size:.82rem;color:#dc2626;">
                <i class="fa-solid fa-tag fa-xs"></i>
                <?php echo e(__('labels.addtl_discount')); ?>: -${discGlobal.toLocaleString('en-US', fmt)}</div>`;
        }
        if (chargesTotal > 0) {
            grandHtml += `<div style="text-align:right;font-size:.82rem;color:#f97316;">
                <?php echo e(__('labels.charges')); ?>: +${chargesTotal.toLocaleString('en-US', fmt)}</div>`;
        }
        grandHtml += `<div style="text-align:right;font-size:1.1rem;font-weight:700;color:#7367f0;margin-top:4px;
            padding-top:6px;border-top:2px solid #e5e1fd;">
            <?php echo e(__('labels.grand_total')); ?>: ${modalGrand.toLocaleString('en-US', fmt)}</div>`;

        document.getElementById('poModalGrandTotal').innerHTML = grandHtml;        

        const emailSec = document.getElementById('emailSection');
        if (mode === 'submit') {
            // emailSec.style.display = 'block';
            // emailSec.innerHTML = `
            //     <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid #dbdade;">
            //         <label style="font-size:.72rem;font-weight:700;color:black;text-transform:uppercase;
            //             letter-spacing:.5px;display:block;margin-bottom:6px;">
            //             <i class="fa-solid fa-envelope fa-xs" style="color:#7367f0;margin-right:4px;"></i>
            //             Kirim email ke supplier
            //         </label>
            //         <input type="text" id="poEmailTo" class="form-control form-control-sm"
            //             placeholder="email1@supplier.com, email2@supplier.com">
            //         <div style="font-size:.72rem;color:black;margin-top:4px;">
            //             <i class="fa-solid fa-circle-info fa-xs"></i>
            //             Pisah koma untuk beberapa email.
            //         </div>
            //     </div>`;
            emailSec.style.display = 'block';

            
            var autoSjBlock = HAS_SJ ? '' : `
                    
                    <div style="background:#f5fdf8;border:1px solid #a3e4c1;border-radius:8px;padding:10px 14px;">
                        <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;margin:0;">
                            <input type="checkbox" id="chkAutoSJ"
                                   style="width:18px;height:18px;accent-color:#28c76f;margin-top:2px;cursor:pointer;flex-shrink:0;">
                            <div>
                                <div style="font-size:.8rem;font-weight:700;color:#065f46;">
                                    <i class="fa-solid fa-truck-ramp-box fa-sm"></i> &nbsp;
                                    <?php echo e(__('labels.auto_generate_dn_pl')); ?>

                                </div>
                                <div style="font-size:.68rem;color:#888;margin-top:2px;line-height:1.4;">
                                    <?php echo e(__('messages.auto_gen_dn_pl_desc')); ?>

                                </div>
                            </div>
                        </label>
                    </div>`;

            emailSec.innerHTML = `
                <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid #dbdade;">

                    
                    <label style="font-size:.72rem;font-weight:700;color:black;text-transform:uppercase;
                        letter-spacing:.5px;display:block;margin-bottom:6px;">
                        <i class="fa-solid fa-envelope fa-xs" style="color:#7367f0;margin-right:4px;"></i>
                        <?php echo e(__('labels.send_email_to_supplier')); ?>

                    </label>
                    <input type="text" id="poEmailTo" class="form-control form-control-sm"
                        placeholder="email1@supplier.com, email2@supplier.com">
                    <div style="font-size:.72rem;color:black;margin-top:4px;margin-bottom:12px;">
                        <i class="fa-solid fa-circle-info fa-xs"></i>
                        <?php echo e(__('messages.multiple_email_msg')); ?>

                    </div>
 ${autoSjBlock}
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
            type: 'POST', url: '/Buying/PurchaseInvoice/save',
            contentType: 'application/json',
            data: JSON.stringify(buildPayload()),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            beforeSend: () => showBlockUI(),
            success(res) {
                hideBlockUI();
                bootstrap.Modal.getInstance(document.getElementById('poModal'))?.hide();
                if (res.success) {
                    Swal.fire({ icon:'success', title:'<?php echo e(__('messages.title_success')); ?>', text: res.message })
                        .then(() => { klikProses(res.data.idInv); });
                } else {
                    Swal.fire({ icon:'error', title:'<?php echo e(__('messages.title_failed')); ?>', text: res.message });
                }
            },
            error(xhr) {
                hideBlockUI();
                Swal.fire({ icon:'error', title:'<?php echo e(__('messages.title_error')); ?>', text: xhr?.responseJSON?.message ?? '<?php echo e(__('messages.server_error')); ?>' });
            }
        });
    }

    // ── AJAX: Submit ──────────────────────────────────────────────
    function doSubmit() {
        const emailRaw = document.getElementById('poEmailTo')?.value?.trim() ?? '';
        const autoSJ     = document.getElementById('chkAutoSJ')?.checked ?? false;
        $.ajax({
            type: 'POST', url: '/Buying/PurchaseInvoice/submit',
            contentType: 'application/json',
            data: JSON.stringify({ id_inv: ID_INV, emails: emailRaw, auto_sj  : autoSJ }),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            beforeSend: () => showBlockUI(),
            success(res) {
                hideBlockUI();
                bootstrap.Modal.getInstance(document.getElementById('poModal'))?.hide();
                if (res.success) {
                    let msg = res.message;
                    // if (res.data?.sjCreated) {
                    //     msg += '\n\nSurat Jalan & Packing List Success dibuat.';
                    // }

                    // Swal.fire({ icon:'success', title:'Invoice Dikirim!', text: res.message })
                    Swal.fire({ icon:'success', title:'<?php echo e(__('messages.title_invoice_sent')); ?>', text: msg })
                        .then(() => { klikProses(ID_INV); });
                } else {
                    Swal.fire({ icon:'error', title:'<?php echo e(__('messages.title_failed')); ?>', text: res.message });
                }
            },
            error(xhr) {
                hideBlockUI();
                Swal.fire({ icon:'error', title:'<?php echo e(__('messages.title_error')); ?>', text: xhr?.responseJSON?.message ?? '<?php echo e(__('messages.server_error')); ?>' });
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
        $.ajax({ type:'GET', url:'/Buying/PurchaseInvoice/activity', data:{ id_inv:id }, dataType:'JSON',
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
        var id = ID_INV;
        var emails=($('#assignEmailInput').val()||'').trim();
        if(!emails) return $('#assignEmailInput').trigger('focus');
        var openSet=_assignList.filter(function(a){ return a.Status!=='Closed'; }).map(function(a){ return (a.AssignedEmail||'').toLowerCase(); });
        var fresh=emails.split(',').map(function(s){ return s.trim(); }).filter(Boolean).filter(function(e){ return openSet.indexOf(e.toLowerCase())===-1; });
        if(fresh.length===0){ return Swal.fire({icon:'warning', title:<?php echo json_encode(__('messages.title_warning'), 15, 512) ?>, text:<?php echo json_encode(__('messages.email_already_assigned'), 15, 512) ?>}); }
        emails=fresh.join(', ');
        var $btn=$('#assignSubmitBtn').prop('disabled',true);
        $('#assignModal .assign-modal').block({ baseZ:25000, message:'<div class="spinner-border text-primary" role="status"></div>', css:{backgroundColor:'transparent',border:'0'}, overlayCSS:{backgroundColor:'#fff',opacity:.6} });
        $.ajax({ type:'POST', url:'/Buying/PurchaseInvoice/assignment-add',
            data:{ id_inv:id, emails:emails, _token:$('meta[name="csrf-token"]').attr('content') },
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
    if (INIT_MODE === 'sent') { loadAssignments(ID_INV); }
</script><?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseInvoice/show.blade.php ENDPATH**/ ?>