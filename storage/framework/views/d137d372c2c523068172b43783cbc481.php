<div class="pi-index-wrap">

    
    <div class="pi-toolbar">
        <div class="pi-toolbar-left">
            <div class="pi-search-box">
                <i class="fa-solid fa-magnifying-glass pi-search-icon"></i>
                <input type="text" class="pi-search" id="searchInput"
                       placeholder="Search invoice / supplier..."
                       oninput="filterTable()">
            </div>
        </div>
        <div class="pi-toolbar-right">
            <button class="btn-pi btn-pi-primary" onclick="klikAddPI()" title="新建采购发票">
                <i class="fa-solid fa-plus fa-sm"></i>
                <span>New Invoice</span>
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
        <div class="filter-tab" onclick="setFilter('sent', this)">
            <span class="ft-en">Sent</span>
            <span class="ft-cn">已发送</span>
        </div>
        
    </div>

    
    <div class="pi-table-card">
        <div class="table-responsive">
            <table id="piTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th style="text-align:center;">
                            <span class="th-en">Invoice</span>
                            <span class="th-cn">发票编号</span>
                        </th>
                        <th>
                            <span class="th-en">Date</span>
                            <span class="th-cn">日期</span>
                        </th>
                        <th>
                            <span class="th-en">Due Date</span>
                            <span class="th-cn">到期日</span>
                        </th>
                        <th>
                            <span class="th-en">Supplier</span>
                            <span class="th-cn">供应商</span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en">Items</span>
                            <span class="th-cn">项目</span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en">Currency</span>
                            <span class="th-cn">币种</span>
                        </th>
                        <th style="text-align:right;">
                            <span class="th-en">Total</span>
                            <span class="th-cn">总计</span>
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
                    <?php $__empty_1 = true; $__currentLoopData = $dataINV; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr data-id="<?php echo e($q->ID); ?>"
                        data-status="<?php echo e(strtolower($q->StatusPI ?? 'draft')); ?>"
                        data-payment="<?php echo e(strtolower($q->PaymentStatus ?? 'unpaid')); ?>"
                        data-search="<?php echo e(strtolower(($q->Supplier ?? '') . ' ' . ($q->CodePI ?? ''))); ?>"
                        id="row-<?php echo e($q->ID); ?>" onclick="klikProses(<?php echo e($q->ID); ?>)">

                        <td class="td-num" data-label="No."><?php echo e($loop->iteration); ?></td>

                        <td style="text-align:center;" data-label="Invoice">
                            <span class="pi-chip"><?php echo e($q->CodePI ?? '-'); ?></span>
                        </td>

                        <td class="td-date" data-label="Date">
                            <?php echo e($q->TransDate ? \Carbon\Carbon::parse($q->TransDate)->format('d M Y') : '-'); ?>

                        </td>

                        <td class="td-date" data-label="Due Date">
                            <?php echo e($q->DueDate ? \Carbon\Carbon::parse($q->DueDate)->format('d M Y') : '-'); ?>

                        </td>

                        <td data-label="Supplier">
                            <div class="sup-pill"><?php echo e($q->Supplier ?: '-'); ?></div>
                        </td>

                        <td style="text-align:center;" data-label="Items">
                            <span class="item-count"><?php echo e($q->TotalItem ?? 0); ?></span>
                        </td>

                        <td style="text-align:center;" class="td-currency" data-label="Currency">
                            <?php echo e($q->Currency ?? '-'); ?>

                        </td>

                        <td style="text-align:right;" data-label="Total">
                            <span class="total-val"><?php echo e(number_format($q->GrandTotal ?? 0, 2, '.', ',')); ?></span>
                        </td>

                        <td style="text-align:center;" data-label="Status">
                            <?php if(strtolower($q->StatusPI ?? '') === 'sent'): ?>
                                <span class="badge-pi badge-pi-sent" title="已发送">
                                    <i class="fa-solid fa-paper-plane fa-2xs"></i> Sent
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
                        <td colspan="11">
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <i class="fa-solid fa-file-invoice"></i>
                                </div>
                                <div class="empty-title">No invoices yet</div>
                                <div class="empty-sub">还没有创建采购发票</div>
                                <button class="btn-pi btn-pi-primary" onclick="klikAddPI()" style="margin-top:1rem;">
                                    <i class="fa-solid fa-plus fa-sm"></i>
                                    <span>Create First Invoice</span>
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