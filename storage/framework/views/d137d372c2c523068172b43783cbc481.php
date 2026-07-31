<div class="pi-index-wrap" <?php if($viewOnly ?? false): ?> style="display:none;" <?php endif; ?>>

    
    <div class="pi-toolbar">
        <div class="pi-toolbar-left">
            <div class="pi-search-box">
                <i class="fa-solid fa-magnifying-glass pi-search-icon"></i>
                <input type="text" class="pi-search" id="searchInput"
                       placeholder="<?php echo e(__('labels.ph_search_invoice')); ?>"
                       oninput="filterTable()">
            </div>
        </div>
        <div class="pi-toolbar-right">
            <button class="btn-pi btn-pi-primary" onclick="klikAddPI()" title="<?php echo e(__('labels.new_invoice')); ?>">
                <i class="fa-solid fa-plus fa-sm"></i>
                <span><?php echo e(__('labels.new_invoice')); ?></span>
            </button>
        </div>
    </div>

    
    <div class="filter-tabs">
        <div class="filter-tab active" onclick="setFilter('all', this)">
            <span class="ft-en"><?php echo e(__('labels.all')); ?></span>
        </div>
        <div class="filter-tab" onclick="setFilter('draft', this)">
            <span class="ft-en"><?php echo e(__('labels.badge_draft')); ?></span>
        </div>
        <div class="filter-tab" onclick="setFilter('sent', this)">
            <span class="ft-en"><?php echo e(__('labels.badge_sent')); ?></span>
        </div>
        
    </div>

    
    <div class="pi-table-card">
        <div class="table-responsive">
            <table id="piTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th style="text-align:center;">
                            <span class="th-en"><?php echo e(__('labels.invoice')); ?></span>
                        </th>
                        <th>
                            <span class="th-en"><?php echo e(__('labels.date')); ?></span>
                        </th>
                        <th>
                            <span class="th-en"><?php echo e(__('labels.due_date')); ?></span>
                        </th>
                        <th>
                            <span class="th-en"><?php echo e(__('labels.supplier')); ?></span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en"><?php echo e(__('labels.items')); ?></span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en"><?php echo e(__('labels.currency')); ?></span>
                        </th>
                        <th style="text-align:right;">
                            <span class="th-en"><?php echo e(__('labels.total')); ?></span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en"><?php echo e(__('labels.status')); ?></span>
                        </th>
                        
                        <th style="text-align:center;">
                            <span class="th-en"><?php echo e(__('labels.action')); ?></span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $dataINV; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr data-id="<?php echo e($q->ID); ?>"
                        data-status="<?php echo e(strtolower($q->StatusPI ?? 'draft')); ?>"
                        data-payment="<?php echo e(strtolower($q->PaymentStatus ?? 'unpaid')); ?>"
                        data-search="<?php echo e(strtolower(($q->Supplier ?? '') . ' ' . ($q->CodePI ?? ''))); ?>"
                        id="row-<?php echo e($q->ID); ?>" onclick="klikProses(<?php echo e($q->ID); ?>)">

                        <td class="td-num" data-label="<?php echo e(__('labels.no')); ?>"><?php echo e($loop->iteration); ?></td>

                        <td style="text-align:center;" data-label="<?php echo e(__('labels.invoice')); ?>">
                            <span class="pi-chip"><?php echo e($q->CodePI ?? '-'); ?></span>
                            <?php if(!empty($q->Type)): ?>
                                <span class="badge <?php echo e($q->Type === 'Y' ? 'bg-label-success' : 'bg-label-primary'); ?>" style="font-size:.62rem;">
                                    <?php echo e($q->Type === 'Y' ? __('labels.internal') : __('labels.external')); ?>

                                </span>
                            <?php endif; ?>
                        </td>

                        <td class="td-date" data-label="<?php echo e(__('labels.date')); ?>">
                            <?php echo e($q->TransDate ? \Carbon\Carbon::parse($q->TransDate)->format('d M Y') : '-'); ?>

                        </td>

                        <td class="td-date" data-label="<?php echo e(__('labels.due_date')); ?>">
                            <?php echo e($q->DueDate ? \Carbon\Carbon::parse($q->DueDate)->format('d M Y') : '-'); ?>

                        </td>

                        <td data-label="<?php echo e(__('labels.supplier')); ?>">
                            <div class="sup-pill"><?php echo e($q->Supplier ?: '-'); ?></div>
                        </td>

                        <td style="text-align:center;" data-label="<?php echo e(__('labels.items')); ?>">
                            <span class="item-count"><?php echo e($q->TotalItem ?? 0); ?></span>
                        </td>

                        <td style="text-align:center;" class="td-currency" data-label="<?php echo e(__('labels.currency')); ?>">
                            <?php echo e($q->Currency ?? '-'); ?>

                        </td>

                        <td style="text-align:right;" data-label="<?php echo e(__('labels.total')); ?>">
                            <span class="total-val"><?php echo e(number_format($q->GrandTotal ?? 0, 2, '.', ',')); ?></span>
                        </td>

                        <td style="text-align:center;" data-label="<?php echo e(__('labels.status')); ?>">
                            <?php
                                // Mapping status -> tampilan lintas bahasa (value DB tidak diubah).
                                // Teks status di-resolve via StatusTracker::statusLabel() agar status apa pun
                                // (Fully Delivered/Partial Delivery/Closed/dll) ikut terjemah.
                                $piSts   = strtolower($q->StatusPI ?? '');
                                $piIsNew = ($piSts === '' || $piSts === 'draft');
                                if ($piSts === 'sent')      { $piClass = 'badge-pi-sent';  $piIcon = 'fa-solid fa-paper-plane'; }
                                elseif ($piIsNew)           { $piClass = 'badge-pi-draft'; $piIcon = 'fa-regular fa-file'; }
                                else                        { $piClass = 'badge-pi-sent';  $piIcon = 'fa-solid fa-circle-check'; }
                                $piText = $piIsNew ? __('labels.badge_draft') : \App\Helpers\StatusTracker::statusLabel($q->StatusPI);
                            ?>
                            <span class="badge-pi <?php echo e($piClass); ?>" title="<?php echo e($piText); ?>">
                                <i class="<?php echo e($piIcon); ?> fa-2xs"></i> <?php echo e($piText); ?>

                            </span>
                        </td>

                        

                        <td style="text-align:center;" data-label="">
                            <button class="btn-pi-action"
                                    onclick="klikProses(<?php echo e($q->ID); ?>)"
                                    title="<?php echo e(__('labels.process')); ?>">
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="11">
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <i class="fa-solid fa-file-invoice"></i>
                                </div>
                                <div class="empty-title"><?php echo e(__('labels.no_invoices_yet')); ?></div>
                                <button class="btn-pi btn-pi-primary" onclick="klikAddPI()" style="margin-top:1rem;">
                                    <i class="fa-solid fa-plus fa-sm"></i>
                                    <span><?php echo e(__('labels.create_first_invoice')); ?></span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<div id="tampil"></div><?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseInvoice/data.blade.php ENDPATH**/ ?>