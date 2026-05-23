<div class="pi-index-wrap">

    
    <div class="pi-toolbar">
        <div class="pi-toolbar-left">
            <div class="pi-search-box">
                <i class="fa-solid fa-magnifying-glass pi-search-icon"></i>
                <input type="text" class="pi-search" id="searchInput"
                       placeholder="Search surat jalan / supplier..."
                       oninput="filterTable()">
            </div>
        </div>
        <div class="pi-toolbar-right">
            <button class="btn-pi btn-pi-primary" onclick="klikAddSJ()" title="新建送货单">
                <i class="fa-solid fa-plus fa-sm"></i>
                <span>New Surat Jalan</span>
            </button>
        </div>
    </div>

    
    <div class="filter-tabs">
        <div class="filter-tab active" onclick="setFilter('all', this)">
            <span class="ft-en">All</span>
            <span class="ft-cn">全部</span>
        </div>
        <div class="filter-tab" onclick="setFilter('draft', this)">
            <span class="ft-en">Draft</span>
            <span class="ft-cn">草稿</span>
        </div>
        <div class="filter-tab" onclick="setFilter('submitted', this)">
            <span class="ft-en">Submitted</span>
            <span class="ft-cn">已提交</span>
        </div>
        <div class="filter-tab" onclick="setFilter('received', this)">
            <span class="ft-en">Received</span>
            <span class="ft-cn">已收货</span>
        </div>
    </div>

    
    <div class="pi-table-card">
        <div class="table-responsive">
            <table id="sjTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th style="text-align:center;">
                            <span class="th-en">Surat Jalan</span>
                            <span class="th-cn">送货单号</span>
                        </th>
                        <th>
                            <span class="th-en">Date</span>
                            <span class="th-cn">日期</span>
                        </th>
                        <th>
                            <span class="th-en">Supplier</span>
                            <span class="th-cn">供应商</span>
                        </th>
                        <th>
                            <span class="th-en">Warehouse</span>
                            <span class="th-cn">收货仓库</span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en">Items</span>
                            <span class="th-cn">项目</span>
                        </th>
                        <th style="text-align:right;">
                            <span class="th-en">Total Qty</span>
                            <span class="th-cn">总数量</span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en">Status</span>
                            <span class="th-cn">状态</span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en">Action</span>
                            <span class="th-cn">操作</span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $dataSJ; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr data-id="<?php echo e($q->ID); ?>"
                        data-status="<?php echo e(strtolower($q->StatusSJ ?? 'draft')); ?>"
                        data-search="<?php echo e(strtolower(($q->Supplier ?? '') . ' ' . ($q->CodeSJ ?? ''))); ?>"
                        id="row-<?php echo e($q->ID); ?>">

                        <td class="td-num" data-label="No."><?php echo e($loop->iteration); ?></td>

                        <td style="text-align:center;" data-label="Surat Jalan">
                            <span class="sj-chip"><?php echo e($q->CodeSJ ?? '-'); ?></span>
                        </td>

                        <td class="td-date" data-label="Date">
                            <?php echo e($q->TransDate ? \Carbon\Carbon::parse($q->TransDate)->format('d M Y') : '-'); ?>

                        </td>

                        <td data-label="Supplier">
                            <div class="sup-pill"><?php echo e($q->Supplier ?: '-'); ?></div>
                        </td>

                        <td data-label="Warehouse">
                            <div style="font-size:.78rem;color:#555;"><?php echo e($q->WarehouseReceiver ?: '-'); ?></div>
                        </td>

                        <td style="text-align:center;" data-label="Items">
                            <span class="item-count"><?php echo e($q->TotalItem ?? 0); ?></span>
                        </td>

                        <td style="text-align:right;" data-label="Total Qty">
                            <span class="qty-val"><?php echo e(number_format($q->TotalQty ?? 0, 0, '.', ',')); ?></span>
                        </td>

                        <td style="text-align:center;" data-label="Status">
                            <?php $sts = strtolower($q->StatusSJ ?? 'draft'); ?>
                            <?php if($sts === 'received'): ?>
                                <span class="badge-pi badge-pi-received" title="已收货">
                                    <i class="fa-solid fa-circle-check fa-2xs"></i> Received
                                </span>
                            <?php elseif($sts === 'submitted'): ?>
                                <span class="badge-pi badge-pi-submitted" title="已提交">
                                    <i class="fa-solid fa-truck fa-2xs"></i> Submitted
                                </span>
                            <?php else: ?>
                                <span class="badge-pi badge-pi-draft" title="草稿">
                                    <i class="fa-regular fa-file fa-2xs"></i> Draft
                                </span>
                            <?php endif; ?>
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
                                <div class="empty-title">No delivery notes yet</div>
                                <div class="empty-sub">还没有创建送货单</div>
                                <button class="btn-pi btn-pi-primary" onclick="klikAddSJ()" style="margin-top:1rem;">
                                    <i class="fa-solid fa-plus fa-sm"></i>
                                    <span>Create First Surat Jalan</span>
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