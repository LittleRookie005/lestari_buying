

<style>
    :root {
        --vx-primary:    #7367f0; --vx-primary-l: #ebe9fd; --vx-primary-d: #5e50ee;
        --vx-success:    #28c76f; --vx-success-l: #d4f4e2;
        --vx-warning:    #ff9f43; --vx-warning-l: #fff0e0;
        --vx-danger:     #ea5455; --vx-danger-l:  #fce4e4;
        --vx-info:       #00cfe8; --vx-info-l:    #d9f8fc;
        --vx-card:       #ffffff; --vx-border: #dbdade;
        --vx-text:       #444050; --vx-muted:  black; --vx-heading: #2c2738;
        --vx-shadow-sm:  0 2px 8px rgba(34,41,47,.08);
        --vx-radius: 6px; --vx-radius-lg: 10px;
    }
    * { box-sizing: border-box; }

    .rfq-ph { display:flex;align-items:center;justify-content:space-between;padding:.625rem 1.25rem;background:var(--vx-card);border-bottom:1px solid var(--vx-border);flex-wrap:wrap;gap:.5rem; }
    .rfq-ph-left { display:flex;align-items:center;gap:.5rem;flex-wrap:wrap; }
    .rfq-ph .btn-vx { display:inline-flex;align-items:center;gap:.375rem;padding:.4rem .875rem;border-radius:6px;font-size:.8125rem;font-weight:600;cursor:pointer;border:none;white-space:nowrap;transition:background .15s; }
    .rfq-ph .btn-vx-out { background:transparent;color:var(--vx-muted);border:1px solid var(--vx-border);border-radius:6px;padding:.4rem .875rem;font-size:.8125rem;font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;white-space:nowrap;transition:all .15s; }
    .rfq-ph .btn-vx-out:hover { border-color:var(--vx-primary);color:var(--vx-primary); }
    .rfq-ph .btn-vx-save { background:var(--vx-success);color:#fff; }
    .rfq-ph .btn-vx-save:hover { background:#22a85f; }
    .rfq-ph .btn-vx-update { background:var(--vx-warning);color:#fff; }
    .rfq-ph .btn-vx-update:hover { background:#e68a2e; }
    .rfq-ph .btn-vx-submit { background:var(--vx-primary);color:#fff; }
    .rfq-ph .btn-vx-submit:hover { background:var(--vx-primary-d);box-shadow:0 4px 12px rgba(115,103,240,.35); }
    .rfq-ph .badge-sent-ph { background:var(--vx-info-l);color:#0e7490;padding:4px 12px;border-radius:20px;font-size:.75rem;font-weight:600; }

    .doc-info { background:var(--vx-card);border-bottom:1px solid var(--vx-border);padding:.875rem 1.25rem; }
    .doc-field label { font-size:.675rem;font-weight:700;color:var(--vx-muted);text-transform:uppercase;letter-spacing:.6px;margin-bottom:2px;display:block; }
    .doc-val { font-size:.875rem;font-weight:600;color:var(--vx-heading); }

    .rfq-remarks-input { width:100%;padding:.4rem .7rem;font-size:.825rem;border:1px solid var(--vx-border);border-radius:6px;color:var(--vx-heading);background:#fff;resize:vertical;min-height:44px;max-height:120px;transition:border-color .15s,box-shadow .15s; }
    .rfq-remarks-input:focus { outline:none;border-color:var(--vx-primary);box-shadow:0 0 0 2px rgba(115,103,240,.12); }
    .rfq-remarks-input:disabled { background:#f8f7fa;color:var(--vx-muted);cursor:not-allowed; }

    .badge-status { display:inline-block;padding:2px 10px;border-radius:20px;font-size:.72rem;font-weight:600; }
    .bs-new { background:var(--vx-primary-l);color:var(--vx-primary-d); }
    .bs-draft { background:var(--vx-warning-l);color:var(--vx-warning); }
    .bs-sent { background:var(--vx-info-l);color:var(--vx-info); }

    .summary-bar { margin:.875rem 1.25rem 0;background:var(--vx-primary-l);border:1px solid #d0cbfb;border-radius:var(--vx-radius);padding:.5rem .875rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.4rem;font-size:.8rem;color:var(--vx-primary-d); }

    .items-wrap { margin:.875rem 1.25rem 1.25rem; }

    .rfq-table-wrap { border:1px solid var(--vx-border);border-radius:var(--vx-radius-lg);overflow:hidden; }
    .rfq-table { width:100%;border-collapse:collapse;font-size:.8125rem;min-width:640px; }
    .rfq-table thead tr { background:#fafafa;border-bottom:1px solid var(--vx-border); }
    .rfq-table thead th { padding:.55rem .75rem;font-size:.675rem;font-weight:700;color:var(--vx-muted);text-transform:uppercase;letter-spacing:.5px;white-space:nowrap;text-align:center; }
    .rfq-table thead th.th-l { text-align:left; }
    .rfq-table tbody tr { border-bottom:1px solid var(--vx-border); }
    .rfq-table tbody tr:last-child { border-bottom:none; }
    .rfq-table tbody tr:hover { background:#faf9ff; }
    .rfq-table tbody td { padding:.6rem .75rem;vertical-align:middle;text-align:center;color:var(--vx-text); }
    .rfq-table tbody td.td-l { text-align:left; }

    .badge-cur { display:inline-block;background:var(--vx-primary-l);color:var(--vx-primary-d);border-radius:4px;padding:2px 8px;font-size:.72rem;font-weight:700; }
    .badge-cur.rmb { background:#fff0f0;color:#c62828; }
    .badge-cur.usd { background:#e8f5e9;color:#2e7d32; }
    .badge-cur.sgd { background:#e3f2fd;color:#1565c0; }

    .photo-thumb { width:44px;height:44px;object-fit:cover;border-radius:4px;border:1px solid var(--vx-border);cursor:pointer;transition:transform .15s; }
    .photo-thumb:hover { transform:scale(1.08);box-shadow:0 4px 12px rgba(0,0,0,.15); }
    .no-photo { width:44px;height:44px;background:#f0f0f0;border-radius:4px;border:1px dashed var(--vx-border);display:flex;align-items:center;justify-content:center;font-size:8px;color:var(--vx-muted);text-align:center;line-height:1.3; }
    .multi-photo { display:flex;gap:3px;justify-content:center;flex-wrap:wrap; }

    .item-no-badge { width:24px;height:24px;background:var(--vx-primary);color:#fff;border-radius:50%;font-size:11px;font-weight:700;display:inline-flex;align-items:center;justify-content:center; }
    .price-val { font-weight:700;color:var(--vx-heading); }

    /* Mobile Cards */
    .rfq-cards { display:none;padding:.75rem 1.25rem;gap:.625rem;flex-direction:column; }
    .rfq-card { border:1.5px solid var(--vx-border);border-radius:var(--vx-radius);overflow:hidden;background:var(--vx-card); }
    .rfq-card-top { display:flex;align-items:center;gap:.75rem;padding:.625rem .875rem;border-bottom:1px solid var(--vx-border); }
    .rfq-card-body { padding:.5rem .875rem .625rem;display:grid;grid-template-columns:1fr 1fr;gap:.375rem .75rem; }
    .oc-field label { font-size:.65rem;font-weight:700;color:var(--vx-muted);text-transform:uppercase;letter-spacing:.4px;display:block;margin-bottom:1px; }
    .oc-field .oc-val { font-size:.8rem;color:var(--vx-heading);font-weight:500; }

    .lb-overlay { display:none;position:fixed;inset:0;background:rgba(0,0,0,.88);z-index:9999;align-items:center;justify-content:center; }
    .lb-overlay.show { display:flex; }
    .lb-overlay img { max-width:92vw;max-height:88vh;border-radius:8px;object-fit:contain; }
    .lb-close { position:absolute;top:16px;right:20px;color:#fff;font-size:30px;cursor:pointer;opacity:.8;line-height:1; }
    .lb-close:hover { opacity:1; }

    .confirm-table th { background:#fafafa;font-size:.72rem;color:var(--vx-muted);text-transform:uppercase;letter-spacing:.5px;font-weight:700; }
    .confirm-table td { font-size:.8125rem;vertical-align:middle; }

    @media (max-width:767px) {
        .rfq-table-wrap { display:none !important; }
        .rfq-cards { display:flex !important; }
        .summary-bar { flex-direction:column;align-items:flex-start;gap:2px; }
    }
    @media (max-width:420px) {
        .items-wrap { margin:.75rem .75rem 1rem; }
        .summary-bar { margin:.75rem .75rem 0; }
        .doc-info { padding:.75rem .875rem; }
        .rfq-ph { padding-left:.875rem;padding-right:.875rem; }
        .rfq-card-body { grid-template-columns:1fr; }
    }
</style>

<?php
    // Mapping status -> tampilan lintas bahasa (value DB tidak diubah)
    $rfqStMap = [
        'draft'     => __('labels.badge_draft'),
        'submitted' => __('labels.badge_submitted'),
        'replied'   => __('labels.badge_replied'),
        'closed'    => __('labels.badge_closed'),
        'rejected'  => __('labels.badge_rejected'),
    ];
    $rfqStText = $rfqStMap[strtolower($Header->Status ?? '')] ?? $Header->Status;
?>


<div class="rfq-ph js-sticky-toolbar">
    <div class="rfq-ph-left">
        
        <button class="btn-vx-out" onclick="<?php echo e(($viewOnly ?? false) ? "window.location='/'" : 'klikBack()'); ?>">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            <span class="d-none d-sm-inline"><?php echo e(__('labels.back')); ?></span>
        </button>

        
        <?php if($mode === 'view' || $mode === 'submitted'): ?>
            <button class="btn-vx-out" id="btnPrint" onclick="doPrint()">
                <i class="fa-solid fa-print fa-sm"></i>
                <span class="d-none d-sm-inline"><?php echo e(__('labels.print')); ?></span>
            </button>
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
            <button class="btn-vx btn-vx-save" onclick="doSave()">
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
        <button class="btn-vx btn-vx-update d-none" id="btnUpdate" onclick="doUpdate()">
            <i class="fa-solid fa-floppy-disk fa-sm"></i> <?php echo e(__('labels.update')); ?>

        </button>
        <?php endif; ?>
    </div>

    <div>
        
        <?php if($mode === 'view' && !($viewOnly ?? false)): ?>
            <button class="btn-vx btn-vx-submit" id="btnSubmit" onclick="openSubmitModal()">
                <i class="fa-solid fa-paper-plane fa-sm"></i>
                <span class="d-none d-sm-inline"><?php echo e(__('labels.submit_send_email')); ?></span>
                <span class="d-sm-none"><?php echo e(__('labels.submit')); ?></span>
            </button>

        
        <?php elseif($mode === 'submitted'): ?>
            <span class="badge-sent-ph">
                <i class="fa-solid fa-circle-check fa-xs"></i> <?php echo e($rfqStText); ?>

            </span>
        <?php endif; ?>
    </div>
</div>


<div class="doc-info">
    <div class="row g-2">
        <div class="col-6 col-md doc-field">
            <label><?php echo e(__('labels.date')); ?></label>
            <div class="doc-val"><?php echo e($Header->TransDate); ?></div>
        </div>
        <div class="col-6 col-md doc-field">
            <label><?php echo e(__('labels.ref_no')); ?></label>
            <div class="doc-val" style="color:var(--vx-primary);"><?php echo e($Header->Code); ?></div>
        </div>
        <div class="col-6 col-md doc-field">
            <label><?php echo e(__('labels.status')); ?></label>
            
            <div class="doc-val">
                <?php if(empty($Header->Status)): ?>
                    <span class="badge-status bs-offer"><?php echo e(__('labels.badge_new')); ?></span>
                <?php elseif($Header->Status === 'Draft'): ?>
                    <span class="badge-status bs-draft"><?php echo e(__('labels.badge_draft')); ?></span>
                <?php else: ?>
                    <span class="badge-status bs-final"><?php echo e($rfqStText); ?></span>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-6 col-md doc-field">
            <label><?php echo e(__('labels.entry')); ?></label>
            <div class="doc-val" style="font-size:.78rem;color:var(--vx-muted);font-weight:400;"><?php echo e(session('UserEntry')); ?></div>
        </div>
    </div>
    <div style="margin-top:.625rem;">
        <div class="doc-field">
            <label><?php echo e(__('labels.remarks')); ?></label>
            <textarea id="rfqRemarks" class="rfq-remarks-input"
                <?php echo e(($mode === 'submitted' || $mode === 'view') ? 'disabled' : ''); ?>><?php echo e($Header->Remarks ?? ''); ?></textarea>
        </div>
    </div>
</div>


<div class="summary-bar">
    <div class="d-flex gap-3 flex-wrap">
        <span><?php echo e(__('labels.total_items')); ?>: <strong><?php echo e($countItems); ?></strong></span>
        <span style="font-size:.72rem;color:var(--vx-primary);"><i class="fa-solid fa-lock fa-xs"></i> <?php echo e(__('labels.items_from_rpi_final')); ?></span>
    </div>
</div>


<div class="items-wrap">
    <div class="rfq-table-wrap" style="overflow-x:auto;">
        <table class="rfq-table">
            <thead>
                <tr>
                    <th style="width:36px;"><?php echo e(__('labels.no')); ?></th>
                    <th style="width:56px;"><?php echo e(__('labels.photo_pi')); ?></th>
                    <th style="width:72px;"><?php echo e(__('labels.photo_supplier')); ?></th>
                    <th class="th-l" style="min-width:120px;"><?php echo e(__('labels.product')); ?></th>
                    <th class="th-l" style="min-width:100px;"><?php echo e(__('labels.chinese')); ?></th>
                    <th style="width:70px;"><?php echo e(__('labels.qty')); ?></th>
                    <th style="width:50px;"><?php echo e(__('labels.uom')); ?></th>
                    <th style="width:60px;"><?php echo e(__('labels.cur')); ?></th>
                    <th style="width:90px;"><?php echo e(__('labels.price')); ?></th>
                    <?php if(in_array(session('LevelUser'), ['Superuser', 'Supplier'])): ?>
                        <th class="th-l" style="min-width:100px;"><?php echo e(__('labels.supplier')); ?></th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $chinesePhotos = json_decode($item->PhotoChinese ?? '[]', true);
                    if (!is_array($chinesePhotos)) $chinesePhotos = $item->PhotoChinese ? [$item->PhotoChinese] : [];
                    $kursCls = match(strtolower($item->CurrencySW ?? '')) { 'usd'=>'usd', 'rmb','cny'=>'rmb', 'sgd'=>'sgd', default=>'' };
                ?>
                <tr>
                    <td><span class="item-no-badge"><?php echo e($item->Ordinal); ?></span></td>
                    <td>
                        <?php if(!empty($item->PhotoPI)): ?>
                            <img class="photo-thumb" src="<?php echo e(asset('upload/PurchaseInquiry/Photo/' . $item->PhotoPI)); ?>" onclick="openLb(this.src)" onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                        <?php else: ?>
                            <div class="no-photo"><?php echo e(__('labels.no_photo')); ?></div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="multi-photo">
                            <?php $__empty_1 = true; $__currentLoopData = $chinesePhotos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <img class="photo-thumb" src="<?php echo e(asset('upload/SupplierOffer/Photo/' . $photo)); ?>" onclick="openLb(this.src)" onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="no-photo"><?php echo e(__('labels.no_photo')); ?></div>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td class="td-l" style="font-weight:600;"><?php echo e($item->Product); ?></td>
                    <td class="td-l" style="color:#888;"><?php echo e($item->ProductChinese); ?></td>
                    <td><?php echo e(\App\Helpers\NumberParser::fmt($item->Qty)); ?></td>
                    <td><?php echo e($item->UnitSW); ?></td>
                    <td><span class="badge-cur <?php echo e($kursCls); ?>"><?php echo e($item->CurrencySW); ?></span></td>
                    <td><span class="price-val"><?php echo e(\App\Helpers\NumberParser::fmt($item->Price)); ?></span></td>
                    <?php if(in_array(session('LevelUser'), ['Superuser', 'Supplier'])): ?>
                        <td class="td-l"><?php echo e($item->Supplier); ?></td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    
    <div class="rfq-cards">
        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $chinesePhotos = json_decode($item->PhotoChinese ?? '[]', true);
            if (!is_array($chinesePhotos)) $chinesePhotos = $item->PhotoChinese ? [$item->PhotoChinese] : [];
            $kursCls = match(strtolower($item->CurrencySW ?? '')) { 'usd'=>'usd', 'rmb','cny'=>'rmb', 'sgd'=>'sgd', default=>'' };
        ?>
        <div class="rfq-card">
            <div class="rfq-card-top">
                <span class="item-no-badge"><?php echo e($item->Ordinal); ?></span>
                <?php if(!empty($item->PhotoPI)): ?>
                    <img class="photo-thumb" src="<?php echo e(asset('upload/PurchaseInquiry/Photo/' . $item->PhotoPI)); ?>" onclick="openLb(this.src)" onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                <?php endif; ?>
                <div style="flex:1;min-width:0;">
                    <div style="font-weight:600;font-size:.8rem;color:var(--vx-heading);"><?php echo e($item->Product); ?></div>
                    <div style="font-size:.72rem;color:#999;"><?php echo e($item->ProductChinese); ?></div>
                </div>
                <div style="text-align:right;">
                    <div class="price-val" style="font-size:.9rem;"><?php echo e(\App\Helpers\NumberParser::fmt($item->Price)); ?></div>
                    <span class="badge-cur <?php echo e($kursCls); ?>"><?php echo e($item->CurrencySW); ?></span>
                </div>
            </div>
            <div class="rfq-card-body">
                <div class="oc-field"><label><?php echo e(__('labels.qty')); ?></label><div class="oc-val"><?php echo e(\App\Helpers\NumberParser::fmt($item->Qty)); ?> <?php echo e($item->UnitSW); ?></div></div>
                <?php if(in_array(session('LevelUser'), ['Superuser', 'Supplier'])): ?>
                <div class="oc-field">
                    <label><?php echo e(__('labels.supplier')); ?></label>
                    <div class="oc-val"><?php echo e($item->Supplier); ?></div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>


<div class="lb-overlay" id="lbOverlay" onclick="closeLb()">
    <span class="lb-close">&times;</span>
    <img id="lbImg" src="" alt="Preview">
</div>


<div class="modal fade" id="rfqModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:10px;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-6"><?php echo e(__('labels.submit_send_rfq')); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3" style="font-size:.8rem;"><?php echo e(__('labels.rfq_official_intro')); ?></p>
                <div class="table-responsive">
                    <table class="table table-bordered confirm-table">
                        <thead>
                            <tr>
                                <th><?php echo e(__('labels.no')); ?></th>
                                <th><?php echo e(__('labels.product')); ?></th>
                                <?php if(in_array(session('LevelUser'), ['Superuser', 'Supplier'])): ?>
                                    <th><?php echo e(__('labels.supplier')); ?></th>
                                <?php endif; ?>
                                <th><?php echo e(__('labels.currency')); ?></th>
                                <th><?php echo e(__('labels.qty')); ?></th>
                                <th><?php echo e(__('labels.price')); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $kursCls = match(strtolower($item->CurrencySW ?? '')) { 'usd'=>'usd', 'rmb','cny'=>'rmb', 'sgd'=>'sgd', default=>'' }; ?>
                            <tr>
                                <td><?php echo e($item->Ordinal); ?></td>
                                <td><div style="font-weight:500;"><?php echo e($item->Product); ?></div><div style="font-size:.75rem;color:#999;"><?php echo e($item->ProductChinese); ?></div></td>
                                <?php if(in_array(session('LevelUser'), ['Superuser', 'Supplier'])): ?>
                                    <td><?php echo e($item->Supplier); ?></td>
                                <?php endif; ?>
                                <td><span class="badge-cur <?php echo e($kursCls); ?>"><?php echo e($item->CurrencySW); ?></span></td>
                                <td style="text-align:right;"><?php echo e(\App\Helpers\NumberParser::fmt($item->Qty)); ?> <?php echo e($item->UnitSW); ?></td>
                                <td style="text-align:right;font-weight:700;"><?php echo e(\App\Helpers\NumberParser::fmt($item->Price)); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid #dbdade;">
                    <label style="font-size:.72rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px;">
                        <i class="fa-solid fa-envelope fa-xs" style="color:#7367f0;margin-right:4px;"></i> <?php echo e(__('labels.send_email_to')); ?>

                    </label>
                    <input type="text" id="rfqEmailTo" class="form-control form-control-sm" placeholder="email1@supplier.com, email2@supplier.com" style="font-size:.8125rem;">
                    <div style="font-size:.72rem;color:black;margin-top:4px;">
                        <i class="fa-solid fa-circle-info fa-xs"></i> <?php echo e(__('messages.multiple_email_msg')); ?>

                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-vx-out" data-bs-dismiss="modal" style="background:transparent;color:var(--vx-muted);border:1px solid var(--vx-border);border-radius:6px;padding:.4rem .875rem;font-size:.8125rem;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;">
                    <i class="fa-solid fa-xmark fa-sm"></i> <?php echo e(__('labels.cancel')); ?>

                </button>
                <button onclick="doSubmit()" style="background:var(--vx-primary);color:#fff;border:none;border-radius:6px;padding:.4rem .875rem;font-size:.8125rem;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;">
                    <i class="fa-solid fa-paper-plane fa-sm"></i> <?php echo e(__('messages.confirm_submit_send')); ?>

                </button>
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
(function () {
'use strict';

var ID_RFQ  = <?php echo e($Header->idRFQ ?? 'null'); ?>;
var ID_PI   = '<?php echo e($Header->SW); ?>';
var ID_RPIF = <?php echo e($Header->idRPIF); ?>;   // partial offer: form dibuka per RPI Final
var MODE   = '<?php echo e($mode); ?>';
var savedRemarks = (document.getElementById('rfqRemarks')||{}).value||'';

function hide(id) { var el = document.getElementById(id); if (el) el.classList.add('d-none'); }
function show(id) { var el = document.getElementById(id); if (el) el.classList.remove('d-none'); }

function openLb(src) { document.getElementById('lbImg').src=src; document.getElementById('lbOverlay').classList.add('show'); }
function closeLb() { document.getElementById('lbOverlay').classList.remove('show'); }
document.addEventListener('keydown', function(e) { if(e.key==='Escape') closeLb(); });

// ── Edit Mode ──
function enterEditMode() {
    savedRemarks = (document.getElementById('rfqRemarks')||{}).value||'';
    document.getElementById('rfqRemarks').disabled = false;
    hide('btnEdit'); hide('btnSubmit'); hide('btnPrint');
    show('btnCancelEdit'); show('btnUpdate');
}

function cancelEditMode() {
    var el = document.getElementById('rfqRemarks');
    if (el) { el.value = savedRemarks; el.disabled = true; }
    show('btnEdit'); show('btnSubmit'); show('btnPrint');
    hide('btnCancelEdit'); hide('btnUpdate');
}

// Save Draft — hanya di mode create
function doSave() {
    $.ajax({
        type:'POST', url:'/Buying/RequestQuotation/save',
        contentType:'application/json',
        data:JSON.stringify({
            id_purchaseinquiry: ID_PI,
            id_rpif: ID_RPIF,
            remarks: (document.getElementById('rfqRemarks')||{}).value||''
        }),
        headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')},
        beforeSend:function(){ showBlockUI(); },
        success:function(res){
            hideBlockUI();
            Swal.fire({icon:res.success?'success':'error', title:res.success?<?php echo json_encode(__('messages.title_saved'), 15, 512) ?>:<?php echo json_encode(__('messages.title_failed'), 15, 512) ?>, text:res.message})
                .then(function(){ if(res.success) klikProses(ID_RPIF); });
        },
        error:function(xhr){ hideBlockUI(); Swal.fire({icon:'error',title:<?php echo json_encode(__('messages.title_error'), 15, 512) ?>,text:xhr?.responseJSON?.message??<?php echo json_encode(__('messages.server_error'), 15, 512) ?>}); }
    });
}

// Update — simpan perubahan remarks
function doUpdate() {
    $.ajax({
        type:'POST', url:'/Buying/RequestQuotation/save',
        contentType:'application/json',
        data:JSON.stringify({
            id_purchaseinquiry: ID_PI,
            id_rpif: ID_RPIF,
            remarks: (document.getElementById('rfqRemarks')||{}).value||''
        }),
        headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')},
        beforeSend:function(){ showBlockUI(); },
        success:function(res){
            hideBlockUI();
            Swal.fire({icon:res.success?'success':'error', title:res.success?<?php echo json_encode(__('messages.title_updated'), 15, 512) ?>:<?php echo json_encode(__('messages.title_failed'), 15, 512) ?>, text:res.message})
                .then(function(){ if(res.success) klikProses(ID_RPIF); });
        },
        error:function(xhr){ hideBlockUI(); Swal.fire({icon:'error',title:<?php echo json_encode(__('messages.title_error'), 15, 512) ?>,text:xhr?.responseJSON?.message??<?php echo json_encode(__('messages.server_error'), 15, 512) ?>}); }
    });
}

// Open submit modal
function openSubmitModal() {
    new bootstrap.Modal(document.getElementById('rfqModal')).show();
}

// Submit & Send Email
function doSubmit() {
    var emailRaw = (document.getElementById('rfqEmailTo')||{}).value||'';
    $.ajax({
        type:'POST', url:'/Buying/RequestQuotation/submit',
        contentType:'application/json',
        data:JSON.stringify({ id_rfq: ID_RFQ, emails: emailRaw.trim() }),
        headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')},
        beforeSend:function(){ showBlockUI(); },
        success:function(res){
            hideBlockUI();
            bootstrap.Modal.getInstance(document.getElementById('rfqModal'))?.hide();
            Swal.fire({icon:res.success?'success':'error', title:res.success?<?php echo json_encode(__('messages.title_rfq_sent'), 15, 512) ?>:<?php echo json_encode(__('messages.title_failed'), 15, 512) ?>, text:res.message})
                .then(function(){ if(res.success) klikProses(ID_RPIF); });
        },
        error:function(xhr){ hideBlockUI(); Swal.fire({icon:'error',title:<?php echo json_encode(__('messages.title_error'), 15, 512) ?>,text:xhr?.responseJSON?.message??<?php echo json_encode(__('messages.server_error'), 15, 512) ?>}); }
    });
}

function doPrint() {
    window.open('/Buying/RequestQuotation/print?id_rfq='+ID_RFQ, '_blank');
}

// Expose
window.openLb = openLb;
window.closeLb = closeLb;
window.doSave = doSave;
window.doUpdate = doUpdate;
window.enterEditMode = enterEditMode;
window.cancelEditMode = cancelEditMode;
window.openSubmitModal = openSubmitModal;
window.doSubmit = doSubmit;
window.doPrint = doPrint;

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
    $.ajax({ type:'GET', url:'/Buying/RequestQuotation/activity', data:{ id_rfq:id }, dataType:'JSON',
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
    var id = ID_RFQ;
    var emails=($('#assignEmailInput').val()||'').trim();
    if(!emails) return $('#assignEmailInput').trigger('focus');
    var openSet=_assignList.filter(function(a){ return a.Status!=='Closed'; }).map(function(a){ return (a.AssignedEmail||'').toLowerCase(); });
    var fresh=emails.split(',').map(function(s){ return s.trim(); }).filter(Boolean).filter(function(e){ return openSet.indexOf(e.toLowerCase())===-1; });
    if(fresh.length===0){ return Swal.fire({icon:'warning', title:<?php echo json_encode(__('messages.title_warning'), 15, 512) ?>, text:<?php echo json_encode(__('messages.email_already_assigned'), 15, 512) ?>}); }
    emails=fresh.join(', ');
    var $btn=$('#assignSubmitBtn').prop('disabled',true);
    $('#assignModal .assign-modal').block({ baseZ:25000, message:'<div class="spinner-border text-primary" role="status"></div>', css:{backgroundColor:'transparent',border:'0'}, overlayCSS:{backgroundColor:'#fff',opacity:.6} });
    $.ajax({ type:'POST', url:'/Buying/RequestQuotation/assignment-add',
        data:{ id_rfq:id, emails:emails, _token:$('meta[name="csrf-token"]').attr('content') },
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
if (MODE === 'submitted') { loadAssignments(ID_RFQ); }

})();
</script><?php /**PATH /var/www/lestari_buying/resources/views/Buying/RequestQuotation/show.blade.php ENDPATH**/ ?>