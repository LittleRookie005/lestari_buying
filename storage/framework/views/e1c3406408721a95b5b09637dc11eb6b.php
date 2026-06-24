

<style>
    .quo-wrap { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }

    /* Page header */
    .quo-ph { display:flex;align-items:center;justify-content:space-between;padding:.625rem 1.25rem;background:#fff;border-bottom:1px solid #dbdade;flex-wrap:wrap;gap:.5rem; }
    .quo-ph-left { display:flex;align-items:center;gap:.5rem;flex-wrap:wrap; }

    /* Buttons */
    .btn-vx { display:inline-flex;align-items:center;gap:.375rem;padding:.4rem .875rem;border-radius:6px;font-size:.8125rem;font-weight:600;cursor:pointer;border:none;white-space:nowrap;transition:background .15s; }
    .btn-vx-out { background:transparent;color:black;border:1px solid #dbdade;border-radius:6px;padding:.4rem .875rem;font-size:.8125rem;font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;white-space:nowrap;transition:all .15s; }
    .btn-vx-out:hover { border-color:#7367f0;color:#7367f0; }
    .btn-vx-save   { background:#28c76f;color:#fff; }
    .btn-vx-save:hover { background:#22a85f; }
    .btn-vx-update { background:#ff9f43;color:#fff; }
    .btn-vx-update:hover { background:#e08930; }
    .btn-vx-submit { background:#7367f0;color:#fff; }
    .btn-vx-submit:hover { background:#5e50ee;box-shadow:0 4px 12px rgba(115,103,240,.35); }
    .badge-sent-ph { background:#d4f4e2;color:#1a6b3c;padding:4px 12px;border-radius:20px;font-size:.75rem;font-weight:600; }

    /* Doc info */
    .quo-doc { background:#fff;border-bottom:1px solid #dbdade;padding:.875rem 1.25rem; }
    .quo-field-grid { display:grid;grid-template-columns:repeat(6,1fr);gap:.625rem; }
    .quo-fld label { display:block;font-size:.67rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px; }
    .quo-fld input,.quo-fld select,.quo-fld textarea { width:100%;padding:.3rem .6rem;font-size:.8rem;border:1px solid #dbdade;border-radius:6px;color:#2c2738;background:#fff;transition:border-color .15s; }
    .quo-fld input:focus,.quo-fld select:focus,.quo-fld textarea:focus { outline:none;border-color:#7367f0;box-shadow:0 0 0 2px rgba(115,103,240,.12); }
    .quo-fld input[readonly],.quo-fld textarea[readonly] { background:#f8f7fa;color:black; }
    .quo-fld textarea[disabled] { background:#f8f7fa;color:#9ca3af;cursor:not-allowed; }
    .quo-fld textarea { resize:vertical;min-height:44px;max-height:120px; }

    /* Table */
    .quo-tbl-outer { margin:.875rem 1.25rem;border:1px solid #dbdade;border-radius:10px;overflow:hidden; }
    .quo-tbl-scroll { overflow-x:auto; }
    .quo-tbl { width:100%;border-collapse:collapse;font-size:.8rem;min-width:960px; }
    .quo-tbl thead tr { background:linear-gradient(90deg,#f3f1ff,#faf9ff);border-bottom:2px solid #e5e1fd; }
    .quo-tbl thead th { padding:.5rem .75rem;font-size:.67rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap;text-align:center; }
    .quo-tbl thead th.th-l { text-align:left; }
    .quo-tbl tbody tr { border-bottom:1px solid #dbdade;transition:background .1s; }
    .quo-tbl tbody tr:last-child { border-bottom:none; }
    .quo-tbl tbody tr:hover { background:#faf9ff; }
    .quo-tbl tbody td { padding:.45rem .6rem;vertical-align:middle;text-align:center; }
    .quo-tbl tbody td.td-l { text-align:left; }

    /* Table inputs */
    .tbl-inp { width:100%;padding:.3rem .5rem;font-size:.8rem;border:1px solid #dbdade;border-radius:6px;color:#2c2738;background:#fff; }
    .tbl-inp:focus { outline:none;border-color:#7367f0;box-shadow:0 0 0 2px rgba(115,103,240,.12); }
    .tbl-inp[readonly],.tbl-inp:disabled { background:#f8f7fa;color:black;cursor:not-allowed; }
    .tbl-sel { width:100%;padding:.3rem .4rem;font-size:.8rem;border:1px solid #dbdade;border-radius:6px;color:#2c2738;background:#fff; }
    .tbl-sel:disabled { background:#f8f7fa;color:black;cursor:not-allowed; }

    .item-no-badge { width:24px;height:24px;background:#7367f0;color:#fff;border-radius:50%;font-size:11px;font-weight:700;display:inline-flex;align-items:center;justify-content:center; }
    .photo-thumb { width:44px;height:44px;object-fit:cover;border-radius:6px;border:1px solid #dbdade;cursor:pointer;transition:transform .15s; }
    .photo-thumb:hover { transform:scale(1.08); }
    .no-photo { width:44px;height:44px;background:#f5f5f5;border-radius:6px;border:1px dashed #dbdade;display:flex;align-items:center;justify-content:center;font-size:9px;color:black;text-align:center;line-height:1.3;margin:0 auto; }

    /* Action bar */
    .quo-action-bar { margin:.5rem 1.25rem 1.25rem;padding:.75rem 1.25rem;background:#fff;border:1px solid #dbdade;border-radius:10px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem; }
    .badge-draft { background:#fff0e0;color:#854F0B;padding:2px 10px;border-radius:20px;font-size:.72rem;font-weight:600; }
    .badge-sent  { background:#d4f4e2;color:#1a6b3c;padding:2px 10px;border-radius:20px;font-size:.72rem;font-weight:600; }

    @media (max-width:640px) {
        .quo-field-grid { grid-template-columns:1fr 1fr; }
        .quo-tbl-outer { margin:.75rem .875rem; }
        .quo-action-bar { margin:.5rem .875rem .875rem; }
        .quo-ph,.quo-doc { padding-left:.875rem;padding-right:.875rem; }
    }

    input::-webkit-outer-spin-button, input::-webkit-inner-spin-button { display:none; }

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

<div class="quo-wrap">


<div class="quo-ph">
    <div class="quo-ph-left">
        <button class="btn-vx-out" onclick="<?php echo e(($viewOnly ?? false) ? "window.location='/'" : 'klikBack()'); ?>">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            <span class="d-none d-sm-inline"><?php echo e(__('labels.back')); ?></span>
        </button>

        <?php if($Header->idQuotation): ?>
        <a href="/Buying/Quotation/print?id_quotation=<?php echo e($Header->idQuotation); ?>"
           target="_blank" class="btn-vx-out" id="btnPrint" style="text-decoration:none;">
            <i class="fa-solid fa-print fa-sm"></i>
            <span class="d-none d-sm-inline"><?php echo e(__('labels.print')); ?></span>
        </a>
        <?php endif; ?>

        <?php if(!($viewOnly ?? false)): ?>
            
            <?php if($mode === 'submitted'): ?>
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
                <span class="d-none d-sm-inline"><?php echo e(__('labels.submit')); ?> &amp; <?php echo e(__('labels.send')); ?></span>
                <span class="d-sm-none"><?php echo e(__('labels.submit')); ?></span>
            </button>
        <?php elseif($mode === 'submitted'): ?>
            <span class="badge-sent-ph">
                <i class="fa-solid fa-circle-check fa-xs"></i> <?php echo e(\App\Helpers\StatusTracker::statusLabel($Header->StatusQuotation)); ?>

            </span>
        <?php endif; ?>
    </div>
</div>


<div class="quo-doc">
    <div class="quo-field-grid">
        <div class="quo-fld">
            <label><?php echo e(__('labels.id')); ?></label>
            <input readonly value="<?php echo e($Header->idQuotation ?? ''); ?>">
        </div>
        <div class="quo-fld">
            <label><?php echo e(__('labels.transdate')); ?></label>
            <input type="date" id="transDate" value="<?php echo e($Header->TransDate); ?>"
                   <?php echo e($mode !== 'create' && $mode !== 'edit' ? 'readonly' : ''); ?>>
        </div>
        <div class="quo-fld">
             
            <label><?php echo e(__('labels.doc_no')); ?></label>
            <input readonly value="<?php echo e($Header->CodeQuo); ?>">
        </div>
        <div class="quo-fld">
            <label><?php echo e(__('labels.ref_no')); ?></label>
            <input readonly value="<?php echo e($Header->CodeRFQ); ?>">
        </div>
        <div class="quo-fld">
            <label><?php echo e(__('labels.status')); ?></label>
            <input readonly value="<?php echo e($Header->StatusQuotation ? \App\Helpers\StatusTracker::statusLabel($Header->StatusQuotation) : __('labels.badge_new')); ?>">
        </div>
        <div class="quo-fld">
            <label><?php echo e(__('labels.entry_by')); ?></label>
            <input readonly value="<?php echo e($Header->UserName ?? session('UserEntry')); ?>">
        </div>
    </div>
    <div style="margin-top:.625rem">
        <div class="quo-fld">
            <label><?php echo e(__('labels.remarks')); ?></label>
            <textarea id="remarksInput"
                      <?php echo e($mode === 'submitted' ? 'disabled' : ($mode !== 'create' && $mode !== 'edit' ? 'readonly' : '')); ?>

                      placeholder="<?php echo e(__('labels.ph_remarks')); ?>"><?php echo e($Header->Remarks); ?></textarea>
        </div>
    </div>
</div>


<div class="quo-tbl-outer">
    <div class="quo-tbl-scroll">
        <table class="quo-tbl">
            <thead>
                <tr>
                    <th style="width:36px"><?php echo e(__('labels.no')); ?></th>
                    <th style="width:54px"><?php echo e(__('labels.photo_rpi')); ?></th>
                    <th style="width:64px"><?php echo e(__('labels.photo_supplier')); ?></th>
                    <th class="th-l" style="min-width:120px"><?php echo e(__('labels.product')); ?></th>
                    <th class="th-l" style="min-width:120px"><?php echo e(__('labels.product_chinese_name')); ?></th>
                    <th style="min-width:68px"><?php echo e(__('labels.qty')); ?></th>
                    <th style="min-width:68px"><?php echo e(__('labels.uom')); ?></th>
                    <th style="min-width:78px"><?php echo e(__('labels.currency')); ?></th>
                    <th style="min-width:90px"><?php echo e(__('labels.price')); ?></th>
                    <th class="th-l" style="min-width:130px"><?php echo e(__('labels.supplier')); ?></th>
                    <th class="th-l" style="min-width:110px"><?php echo e(__('labels.note')); ?></th>
                </tr>
                
            </thead>
            <tbody>
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $chinesePhotos = json_decode($item->PhotoSupplier ?? '[]', true);
                    if (!is_array($chinesePhotos)) $chinesePhotos = $item->PhotoSupplier ? [$item->PhotoSupplier] : [];
                ?>
                <tr data-ordinal="<?php echo e($loop->iteration); ?>"
                    data-link-id="<?php echo e($item->idRFQ); ?>"
                    data-link-ord="<?php echo e($item->OrdRFQ); ?>">

                    <td><span class="item-no-badge"><?php echo e($loop->iteration); ?></span></td>

                    <td>
                        <?php if($item->PhotoPI): ?>
                            <img class="photo-thumb" src="<?php echo e(asset('upload/PurchaseInquiry/Photo/' . $item->PhotoPI)); ?>" onclick="openLb(this.src)" onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                        <?php else: ?>
                            <div class="no-photo">No<br>Photo</div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php $__empty_1 = true; $__currentLoopData = $chinesePhotos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <img class="photo-thumb" src="<?php echo e(asset('upload/SupplierOffer/Photo/' . $photo)); ?>" onclick="openLb(this.src)" onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="no-photo">No<br>Photo</div>
                        <?php endif; ?>
                    </td>

                    <td class="td-l"><input class="tbl-inp item-product" readonly value="<?php echo e($item->Product); ?>"></td>
                    <td class="td-l"><input class="tbl-inp item-chinese" readonly value="<?php echo e($item->ProductChinese); ?>"></td>
                    <td><input type="number" style="text-align:center" class="tbl-inp item-qty" data-ord="<?php echo e($loop->iteration); ?>" value="<?php echo e($item->Qty); ?>" readonly></td>
                    <td><select class="tbl-sel item-uom" data-ord="<?php echo e($loop->iteration); ?>" disabled>
                        <?php $__currentLoopData = $listuom; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($uom->SW); ?>" <?php echo e($uom->SW === $item->UnitSW ? 'selected' : ''); ?>><?php echo e($uom->SW); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select></td>
                    <td><select class="tbl-sel item-currency" data-ord="<?php echo e($loop->iteration); ?>" disabled>
                        <?php $__currentLoopData = $listcurrency; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cur): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cur->SW); ?>" <?php echo e($cur->SW === $item->CurrencySW ? 'selected' : ''); ?>><?php echo e($cur->SW); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select></td>
                    <td><input type="number" style="text-align:right" class="tbl-inp item-price" data-ord="<?php echo e($loop->iteration); ?>" value="<?php echo e($item->Price); ?>" readonly></td>
                    <td class="td-l"><input class="tbl-inp item-supplier" data-ord="<?php echo e($loop->iteration); ?>" value="<?php echo e($item->Supplier); ?>" readonly></td>
                    <td class="td-l"><input class="tbl-inp item-note" data-ord="<?php echo e($loop->iteration); ?>" value="<?php echo e($item->Note ?? ''); ?>" placeholder="<?php echo e(__('labels.ph_optional')); ?>"></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>


<div class="quo-action-bar">
    <div style="font-size:.8rem;color:black;">
        <?php if($mode === 'submitted'): ?>
            <span style="color:#28c76f;"><i class="fa-solid fa-circle-check fa-sm"></i><?php echo e(__('labels.quotation_has_been_sent')); ?></span>
        <?php elseif($mode === 'view'): ?>
            <span class="badge-draft"><?php echo e(__('labels.badge_draft')); ?></span> &nbsp; <?php echo e(__('labels.press')); ?> <strong><?php echo e(__('labels.edit')); ?></strong> <?php echo e(__('labels.to_modify_the_data')); ?>

        <?php else: ?>
            <span style="color:#7367f0;"><i class="fa-solid fa-circle-info fa-xs"></i> <?php echo e($countItems); ?> <?php echo e(__('labels.items')); ?> · <?php echo e(__('messages.fill_data_save')); ?></span>
        <?php endif; ?>
    </div>
    <div style="font-size:.75rem;color:black;">
        <?php echo e(__('labels.ref_no')); ?>: <strong style="color:#2c2738;"><?php echo e($Header->CodeRFQ); ?></strong> · <?php echo e($countItems); ?> <?php echo e(__('labels.items')); ?>

    </div>
</div>


</div>


<div id="lbOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.88);z-index:9999;align-items:center;justify-content:center;" onclick="closeLb()">
    <span style="position:absolute;top:16px;right:20px;color:#fff;font-size:30px;cursor:pointer;">&times;</span>
    <img id="lbImg" src="" style="max-width:92vw;max-height:88vh;border-radius:8px;object-fit:contain;">
</div>


<div class="modal fade" id="quoModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:10px;">
            <div class="modal-header">
                
                <h5 class="modal-title fw-bold fs-6" id="quoModalTitle"><?php echo e(__('messages.confirmation')); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-2" style="font-size:.8rem;" id="quoModalDesc"></p>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                            
                            <tr><th><?php echo e(__('labels.no')); ?></th><th><?php echo e(__('labels.product')); ?></th><th><?php echo e(__('labels.supplier')); ?></th><th><?php echo e(__('labels.cur')); ?></th><th class="text-end"><?php echo e(__('labels.qty')); ?></th><th class="text-end"><?php echo e(__('labels.price')); ?></th></tr>
                        </thead>
                        <tbody id="quoModalBody"></tbody>
                    </table>
                </div>
                <div id="emailSection" style="display:none;"></div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark fa-sm"></i>&nbsp; <?php echo e(__('labels.cancel')); ?>

                </button>
                <button class="btn btn-primary btn-sm" id="quoModalAction">&nbsp; <?php echo e(__('labels.confirm')); ?></button>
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
                <input type="email" id="assignEmailInput" class="assign-input" placeholder="email1@example.com, email2@example.com" onkeydown="if(event.key==='Enter'){event.preventDefault();submitAssign();}">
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
(function() {
'use strict';

var ID_RFQ       = <?php echo e($Header->idRFQ); ?>;
var ID_QUOTATION = <?php echo e($Header->idQuotation ?? 'null'); ?>;
var ID_PI        = '<?php echo e($Header->PISW ?? ''); ?>';
var INIT_MODE    = '<?php echo e($mode); ?>';
var currentMode  = INIT_MODE;

// ── Collect items dari DOM ──
function collectItems() {
    var rows = [];
    document.querySelectorAll('tbody tr[data-ordinal]').forEach(function(tr) {
        rows.push({
            ordinal         : parseInt(tr.dataset.ordinal),
            product         : (tr.querySelector('.item-product') || {}).value || '',
            product_chinese : (tr.querySelector('.item-chinese') || {}).value || '',
            qty             : parseFloat((tr.querySelector('.item-qty') || {}).value || 0),
            uom             : (tr.querySelector('.item-uom') || {}).value || '',
            currency        : (tr.querySelector('.item-currency') || {}).value || '',
            price           : parseFloat((tr.querySelector('.item-price') || {}).value || 0),
            supplier        : (tr.querySelector('.item-supplier') || {}).value || '',
            note            : (tr.querySelector('.item-note') || {}).value || '',
            link_id         : parseInt(tr.dataset.linkId || 0),
            link_ord        : parseInt(tr.dataset.linkOrd || 0),
        });
    });
    return rows;
}

function buildPayload() {
    return {
        id_rfq    : ID_RFQ,
        trans_date: (document.getElementById('transDate') || {}).value || '',
        remarks   : (document.getElementById('remarksInput') || {}).value || '',
        items     : collectItems(),
    };
}

// ── Mode management ──
function setFormDisabled(disabled) {
    document.querySelectorAll('.item-price, .item-supplier').forEach(function(el) {
        el.disabled = disabled; el.readOnly = disabled;
    });
    var td = document.getElementById('transDate');
    var rm = document.getElementById('remarksInput');
    if (td) td.readOnly = disabled;
    if (rm) { rm.readOnly = disabled; rm.disabled = disabled; }
}

function setNoteEditable(editable) {
    document.querySelectorAll('.item-note').forEach(function(el) {
        el.disabled = !editable;
        el.readOnly = !editable;
    });

    var td = document.getElementById('transDate');
    
    if (td) td.readOnly = !editable;
}

function hide(id) { var el = document.getElementById(id); if (el) el.classList.add('d-none'); }
function show(id) { var el = document.getElementById(id); if (el) el.classList.remove('d-none'); }

function enterEditMode() {
    currentMode = 'edit';
    // setFormDisabled(false);
    setNoteEditable(true);
    hide('btnEdit'); hide('btnSubmit'); hide('btnPrint');
    show('btnCancelEdit'); show('btnUpdate');
}

function cancelEditMode() {
    // Reload data dari server untuk buang perubahan
    if (ID_PI) { klikProses(ID_PI); return; }
    currentMode = 'view';
    setFormDisabled(true);
    setNoteEditable(false);
    show('btnEdit'); show('btnSubmit'); show('btnPrint');
    hide('btnCancelEdit'); hide('btnUpdate');
}

// Init
if (currentMode === 'view' || currentMode === 'submitted') {
    setFormDisabled(true);
    setNoteEditable(false);
}else{
    setNoteEditable(true); 
}

// ── Modal konfirmasi ──
function openConfirmModal(mode) {
    var cfg = {
        save:     { title:lang.save_draft, desc:lang.selection_save_draft, btn:lang.save_draft,  icon:'fa-floppy-disk', fn:doSave },
        update:   { title:lang.update,     desc:lang.data_will_update,            btn:lang.update,       icon:'fa-floppy-disk', fn:doSave },
        submit: { title:lang.submit_send,         desc:lang.data_will_submit, btn:lang.submit, icon:'fa-paper-plane', fn:doSubmit }
    };    
    // var cfg = {
    //     save  : { title:'Save Quotation Draft', desc:'The following data will be saved:',   btn:'Save Draft', icon:'fa-floppy-disk', fn:doSave },
    //     update: { title:'Update Quotation',       desc:'The data will be updated:',          btn:'Update',       icon:'fa-floppy-disk', fn:doSave },
    //     submit: { title:'Submit & Send',          desc:'The quotation will be sent to the buyer:',   btn:'Send',        icon:'fa-paper-plane', fn:doSubmit },
    // };
    var c = cfg[mode];
    document.getElementById('quoModalTitle').textContent = c.title;
    document.getElementById('quoModalDesc').textContent = c.desc;
    var btn = document.getElementById('quoModalAction');
    btn.innerHTML = '<i class="fa-solid ' + c.icon + ' fa-sm"></i>&nbsp; ' + c.btn;
    btn.onclick = c.fn;

    var tbody = document.getElementById('quoModalBody');
    tbody.innerHTML = '';
    collectItems().forEach(function(item, i) {
        tbody.innerHTML += '<tr><td>' + (i+1) + '</td><td><div style="font-weight:500;">' + item.product + '</div><div style="font-size:.75rem;color:#aaa;">' + item.product_chinese + '</div></td><td>' + item.supplier + '</td><td>' + item.currency + '</td><td class="text-end">' + parseFloat(item.qty).toLocaleString('id-ID',{minimumFractionDigits:2}) + '<br>' + item.uom + '</td><td class="text-end fw-bold">' + parseFloat(item.price).toLocaleString('en-US',{minimumFractionDigits:2}) + '</td></tr>';
    });

    var emailSec = document.getElementById('emailSection');
    if (mode === 'submit') {
        emailSec.style.display = 'block';
        emailSec.innerHTML = `<div style="margin-top:1rem;padding-top:1rem;border-top:1px solid #dbdade;"><label style="font-size:.72rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px;"><i class="fa-solid fa-envelope fa-xs" style="color:#7367f0;margin-right:4px;"></i>${lang.email_notif_msg}</label><input type="text" id="quoEmailTo" class="form-control form-control-sm" placeholder="email1@buyer.com, email2@buyer.com" style="font-size:.8125rem;"><div style="font-size:.72rem;color:black;margin-top:4px;"><i class="fa-solid fa-circle-info fa-xs"></i> ${lang.multiple_email_msg}</div></div>`;
    } else {
        emailSec.style.display = 'none';
        emailSec.innerHTML = '';
    }

    new bootstrap.Modal(document.getElementById('quoModal')).show();
}

// ── AJAX: Save / Update ──
function doSave() {
    $.ajax({
        type:'POST', url:'/Buying/Quotation/save',
        contentType:'application/json',
        data:JSON.stringify(buildPayload()),
        headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')},
        beforeSend:function(){ showBlockUI(); },
        success:function(res) {
            hideBlockUI();
            bootstrap.Modal.getInstance(document.getElementById('quoModal'))?.hide();
            Swal.fire({ icon:res.success?'success':'error', title:res.success?lang.success:lang.failed, text:res.message })
                .then(function(){ if (res.success) klikProses(ID_PI); });
        },
        error:function(xhr) {
            hideBlockUI();
            Swal.fire({ icon:'error', title:lang.error, text:xhr?.responseJSON?.message ?? lang.server_error });
        }
    });
}

// ── AJAX: Submit ──
function doSubmit() {
    var emailRaw = (document.getElementById('quoEmailTo') || {}).value || '';
    $.ajax({
        type:'POST', url:'/Buying/Quotation/submit',
        contentType:'application/json',
        data:JSON.stringify({ id_quotation:ID_QUOTATION, emails:emailRaw.trim() }),
        headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')},
        beforeSend:function(){ showBlockUI(); },
        success:function(res) {
            hideBlockUI();
            bootstrap.Modal.getInstance(document.getElementById('quoModal'))?.hide();
            Swal.fire({ icon:res.success?'success':'error', title:res.success?lang.quotation_sent:lang.failed, text:res.message })
                .then(function(){ if (res.success) klikProses(ID_PI); });
        },
        error:function(xhr) {
            hideBlockUI();
            Swal.fire({ icon:'error', title:lang.error, text:xhr?.responseJSON?.message ?? lang.server_error });
        }
    });
}

// ── Lightbox ──
function openLb(src) { document.getElementById('lbImg').src=src; document.getElementById('lbOverlay').style.display='flex'; }
function closeLb() { document.getElementById('lbOverlay').style.display='none'; }
document.addEventListener('keydown', function(e) { if(e.key==='Escape') closeLb(); });

// Expose
window.openLb = openLb;
window.closeLb = closeLb;
window.enterEditMode = enterEditMode;
window.cancelEditMode = cancelEditMode;
window.openConfirmModal = openConfirmModal;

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
    $.ajax({ type:'GET', url:'/Buying/Quotation/activity', data:{ id_quotation:id }, dataType:'JSON',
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
    var id = ID_QUOTATION;
    var emails=($('#assignEmailInput').val()||'').trim();
    if(!emails) return $('#assignEmailInput').trigger('focus');
    var openSet=_assignList.filter(function(a){ return a.Status!=='Closed'; }).map(function(a){ return (a.AssignedEmail||'').toLowerCase(); });
    var fresh=emails.split(',').map(function(s){ return s.trim(); }).filter(Boolean).filter(function(e){ return openSet.indexOf(e.toLowerCase())===-1; });
    if(fresh.length===0){ return Swal.fire({icon:'warning', title:<?php echo json_encode(__('messages.title_warning'), 15, 512) ?>, text:<?php echo json_encode(__('messages.email_already_assigned'), 15, 512) ?>}); }
    emails=fresh.join(', ');
    var $btn=$('#assignSubmitBtn').prop('disabled',true);
    $('#assignModal .assign-modal').block({ baseZ:25000, message:'<div class="spinner-border text-primary" role="status"></div>', css:{backgroundColor:'transparent',border:'0'}, overlayCSS:{backgroundColor:'#fff',opacity:.6} });
    $.ajax({ type:'POST', url:'/Buying/Quotation/assignment-add',
        data:{ id_quotation:id, emails:emails, _token:$('meta[name="csrf-token"]').attr('content') },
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

// Muat assignment HANYA saat dokumen sudah Submitted (Draft belum boleh assign)
if (INIT_MODE === 'submitted') { loadAssignments(ID_QUOTATION); }

})();
</script><?php /**PATH /var/www/lestari_buying/resources/views/Buying/Quotation/show.blade.php ENDPATH**/ ?>