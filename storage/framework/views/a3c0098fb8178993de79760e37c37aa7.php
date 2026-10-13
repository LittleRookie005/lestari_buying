

<div class="pi-index-wrap" <?php if($viewOnly ?? false): ?> style="display:none;" <?php endif; ?>>

    
    <div class="pi-toolbar">
        <div class="pi-toolbar-left">
            <div class="pi-search-box">
                <i class="fa-solid fa-magnifying-glass pi-search-icon"></i>
                <input type="text" class="pi-search" id="searchInput"
                       
                       placeholder="<?php echo e(__('labels.ph_find_dn')); ?>"
                       oninput="filterTable()">
            </div>
        </div>
        <div class="pi-toolbar-right">
            <button class="btn-pi btn-pi-primary" onclick="klikAddSJ()" 
            
            title="<?php echo e(__('labels.add_delivery_note')); ?>"
            >
                <i class="fa-solid fa-plus fa-sm"></i>
                
                <span><?php echo e(__('labels.add_delivery_note')); ?></span>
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
        <div class="filter-tab" onclick="setFilter('submitted', this)">
            <span class="ft-en"><?php echo e(__('labels.badge_submitted')); ?></span>
            
        </div>
        <div class="filter-tab" onclick="setFilter('received', this)">
            <span class="ft-en"><?php echo e(__('labels.received')); ?></span>
            
        </div>
        
    </div>

    
    <div class="pi-table-card">
        <div class="table-responsive">
            <table id="sjTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th style="text-align:center;">
                            <span class="th-en"><?php echo e(__('labels.delivery_note')); ?></span>
                        </th>
                        <th>
                            <span class="th-en"><?php echo e(__('labels.transdate')); ?></span>
                        </th>
                        <th>
                            <span class="th-en"><?php echo e(__('labels.supplier')); ?></span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en"><?php echo e(__('labels.items')); ?></span>
                        </th>
                        <th style="text-align:right;">
                            <span class="th-en"><?php echo e(__('labels.total_qty')); ?></span>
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
                    <?php $__empty_1 = true; $__currentLoopData = $dataSJ; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr data-id="<?php echo e($q->ID); ?>"
                        data-status="<?php echo e(strtolower($q->StatusSJ ?? 'draft')); ?>"
                        data-search="<?php echo e(strtolower(($q->Supplier ?? '') . ' ' . ($q->CodeSJ ?? ''))); ?>"
                        id="row-<?php echo e($q->ID); ?>" onclick="klikProses(<?php echo e($q->ID); ?>)">

                        <td class="td-num" data-label="No."><?php echo e($loop->iteration); ?></td>

                        <td style="text-align:center;" data-label="Delivery Note">
                            <span class="sj-chip"><?php echo e($q->CodeSJ ?? '-'); ?></span>
                        </td>

                        <td class="td-date" data-label="Date">
                            <?php echo e($q->TransDate ? \Carbon\Carbon::parse($q->TransDate)->format('d M Y') : '-'); ?>

                        </td>

                        <td data-label="Supplier">
                            <div class="sup-pill"><?php echo e($q->Supplier ?: '-'); ?></div>
                        </td>

                        <td style="text-align:center;" data-label="Items">
                            <span class="item-count"><?php echo e($q->TotalItem ?? 0); ?></span>
                        </td>

                        <td style="text-align:right;" data-label="Total Qty">
                            <span class="qty-val"><?php echo e(\App\Helpers\NumberParser::fmt($q->TotalQty ?? 0)); ?></span>
                        </td>

                        <td style="text-align:center;" data-label="Status">
                            <?php
                                // Mapping status -> tampilan lintas bahasa (value DB tidak diubah).
                                // Teks status di-resolve via StatusTracker::statusLabel() agar status apa pun
                                // (Received/Submitted/Transit/Closed/dll) ikut terjemah.
                                $sts   = strtolower($q->StatusSJ ?? 'draft');
                                $isNew = ($sts === '' || $sts === 'draft');
                                if ($sts === 'received')      { $dnClass = 'badge-pi-received';  $dnIcon = 'fa-solid fa-circle-check'; }
                                elseif ($sts === 'submitted') { $dnClass = 'badge-pi-submitted'; $dnIcon = 'fa-solid fa-truck'; }
                                elseif ($isNew)               { $dnClass = 'badge-pi-draft';     $dnIcon = 'fa-regular fa-file'; }
                                else                          { $dnClass = 'badge-pi-submitted'; $dnIcon = 'fa-solid fa-circle-info'; }
                                $dnText = $isNew ? __('labels.badge_draft') : \App\Helpers\StatusTracker::statusLabel($q->StatusSJ);
                            ?>
                            <span class="badge-pi <?php echo e($dnClass); ?>" title="<?php echo e($dnText); ?>">
                                <i class="<?php echo e($dnIcon); ?> fa-2xs"></i> <?php echo e($dnText); ?>

                            </span>
                                                      
                        </td>

                        <td style="text-align:center;" data-label="">
                            <button class="btn-pi-action"
                                    onclick="klikProses(<?php echo e($q->ID); ?>)"
                                    title="处理 Process">
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9">
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <i class="fa-solid fa-truck-ramp-box"></i>
                                </div>
                                
                                <div class="empty-title"><?php echo e(__('labels.no_delivery_notes_yet')); ?></div>
                                
                                <button class="btn-pi btn-pi-primary" onclick="klikAddSJ()" style="margin-top:1rem;">
                                    <i class="fa-solid fa-plus fa-sm"></i>
                                    <span><?php echo e(__('labels.create_first_delivery_note')); ?></span>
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

<div id="tampil"></div><?php /**PATH /var/www/lestari_buying/resources/views/Buying/DeliveryNote/data.blade.php ENDPATH**/ ?>