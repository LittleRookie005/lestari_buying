<style>
    /* ── Variables ── */
    :root {
        --po-purple: #7367f0; --po-purple-l: #ebe9fd; --po-purple-d: #5e50ee;
        --po-success: #28c76f; --po-warning: #ff9f43;
        --po-border: #dbdade; --po-text: #2c2738; --po-muted: #a8aaae;
        --po-bg: #f8f7fa; --po-radius: 8px;
    }

    /* ── Page ── */
    .po-index-wrap { padding: 1.25rem; }

    /* ── Toolbar ── */
    .po-toolbar {
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: .75rem; margin-bottom: 1rem;
    }
    .po-toolbar-left  { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }
    .po-toolbar-right { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }

    /* ── Filter tabs ── */
    .filter-tabs { display: flex; gap: 4px; margin-bottom: 1rem; flex-wrap: wrap; }
    .filter-tab {
        padding: .3rem .875rem; border-radius: 20px; font-size: .78rem;
        font-weight: 500; cursor: pointer; border: 1px solid var(--po-border);
        background: #fff; color: var(--po-muted); transition: all .15s;
    }
    .filter-tab.active { background: var(--po-purple); color: #fff; border-color: var(--po-purple); }
    .filter-tab:hover:not(.active) { border-color: var(--po-purple); color: var(--po-purple); }

    /* ── Table card ── */
    .po-table-card {
        background: #fff; border: 1px solid var(--po-border);
        border-radius: 10px; overflow: hidden;
    }
    .po-table-card table { width: 100%; border-collapse: collapse; font-size: .8125rem; }
    .po-table-card thead tr { background: var(--po-bg); border-bottom: 2px solid var(--po-border); }
    .po-table-card thead th {
        padding: .5rem .875rem; font-size: .675rem; font-weight: 700;
        color: var(--po-muted); text-transform: uppercase; letter-spacing: .5px;
        white-space: nowrap;
    }
    .po-table-card tbody tr { border-bottom: 1px solid var(--po-border); transition: background .1s; }
    .po-table-card tbody tr:last-child { border-bottom: none; }
    .po-table-card tbody tr:hover { background: #faf9ff; }
    .po-table-card tbody td { padding: .625rem .875rem; vertical-align: middle; color: var(--po-text); }

    /* ── Badges ── */
    .badge-po-draft { background: #fff0e0; color: #854f0b; padding: 2px 10px; border-radius: 20px; font-size: .72rem; font-weight: 600; }
    .badge-po-sent  { background: #dbeafe; color: #1e40af; padding: 2px 10px; border-radius: 20px; font-size: .72rem; font-weight: 600; }

    /* ── Pills ── */
    .sup-pill { font-size: .8rem; font-weight: 600; color: var(--po-text); }
    .item-count { background: var(--po-purple-l); color: var(--po-purple-d); padding: 2px 8px; border-radius: 20px; font-size: .72rem; font-weight: 600; }
    .po-chip { font-size: .72rem; color: #1e40af; background: #dbeafe; padding: 2px 8px; border-radius: 4px; font-weight: 600; }
    .tech-chip { display: inline-flex; align-items: center; gap: .25rem; font-size: .66rem; color: #c76e00; background: #fff4e5; border: 1px solid #ffd8a8; padding: 1px 7px; border-radius: 4px; font-weight: 700; margin-left: 4px; white-space: nowrap; }
    .total-val { font-weight: 700; color: var(--po-purple-d); font-size: .82rem; }

    /* ── Buttons ── */
    .btn-po {
        display: inline-flex; align-items: center; gap: .375rem;
        padding: .4rem .875rem; border-radius: 6px; font-size: .8125rem;
        font-weight: 600; cursor: pointer; border: none; white-space: nowrap;
        transition: background .15s, box-shadow .15s;
    }
    .btn-po-primary { background: var(--po-purple); color: #fff; }
    .btn-po-primary:hover { background: var(--po-purple-d); box-shadow: 0 4px 12px rgba(115,103,240,.35); }
    .btn-po-out { background: #7367f0; color: white; border: 1px solid var(--po-border); border-radius: 6px; padding: .4rem .875rem; font-size: .8125rem; font-weight: 500; cursor: pointer; display: inline-flex; align-items: center; gap: .375rem; }
    /* .btn-po-out:hover { border-color: var(--po-purple); color: var(--po-purple); } */
    .btn-po-out:hover { border-color: #7367f0; color: #7367f0; background: #f5f3ff; }

    /* ── Search ── */
    .po-search {
        padding: .3rem .75rem; border: 1px solid var(--po-border); border-radius: 6px;
        font-size: .8rem; color: var(--po-text); width: 200px;
    }
    .po-search:focus { outline: none; border-color: var(--po-purple); }

    /* ── Empty state ── */
    .empty-state { text-align: center; padding: 3rem 1rem; color: var(--po-muted); }
    .empty-state i { font-size: 2.5rem; display: block; margin-bottom: .75rem; }

    @media (max-width: 640px) {
        .po-index-wrap { padding: .875rem; }
        .po-search { width: 140px; }
        .po-toolbar { flex-direction: column; align-items: flex-start; }
    }
</style>

<div class="po-index-wrap" <?php if($viewOnly ?? false): ?> style="display:none;" <?php endif; ?>>

    
    <div class="po-toolbar">
        <div class="po-toolbar-left">
            <input type="text" class="po-search" id="searchInput"
                   placeholder="<?php echo e(__('labels.ph_find_code_po')); ?>"
                   oninput="filterTable()">
        </div>
        <div class="po-toolbar-right">
            
            <?php if(!($isApprover ?? false)): ?>
            <button class="btn-po btn-po-primary" id="btnAddPO" onclick="klikAddPO()">
                <i class="fa-solid fa-plus fa-sm"></i>
                <?php echo e(__('labels.add_purchase_order')); ?>

            </button>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="filter-tabs">
        <div class="filter-tab active" onclick="setFilter('all', this)"><?php echo e(__('labels.all')); ?></div>
        <div class="filter-tab" onclick="setFilter('draft', this)"><?php echo e(__('labels.badge_draft')); ?></div>
        <div class="filter-tab" onclick="setFilter('sent', this)"><?php echo e(__('labels.badge_sent')); ?></div>
    </div>

    
    <div class="po-table-card">
        <div class="table-responsive">
            <table id="poTable">
                <thead>
                    <tr>
                        <th><?php echo e(__('labels.no')); ?></th>
                        <th style="text-align:center;"><?php echo e(__('labels.code_po')); ?></th>
                        <th><?php echo e(__('labels.transdate')); ?></th>
                        <th><?php echo e(__('labels.supplier')); ?></th>
                        <th style="text-align:center;"><?php echo e(__('labels.items')); ?></th>
                        <th style="text-align:right;"><?php echo e(__('labels.total_value')); ?></th>
                        <th style="text-align:center;"><?php echo e(__('labels.status')); ?></th>
                        <th style="text-align:center;"><?php echo e(__('labels.action')); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $dataPO; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr data-id="<?php echo e($q->ID); ?>"
                        data-status-po="<?php echo e(strtolower($q->StatusPO ?? 'draft')); ?>"
                        data-search="<?php echo e(strtolower($q->Supplier . ' ' . $q->CodePO)); ?>"
                        id="row-<?php echo e($q->ID); ?>" onclick="klikProses(<?php echo e($q->ID); ?>)">

                        <td style="color:var(--po-muted);font-size:.78rem;"><?php echo e($loop->iteration); ?></td>
                        <td style="text-align:center;">
                            <span class="po-chip"><?php echo e($q->CodePO ?: __('labels.badge_draft')); ?></span>
                            <?php if(($q->ReqTechnician ?? '') === 'Y'): ?>
                                <span class="tech-chip" title="<?php echo e(__('labels.request_technician')); ?>">
                                    <i class="fa-solid fa-user-gear fa-2xs"></i> <?php echo e(__('labels.request_technician')); ?>

                                </span>
                            <?php endif; ?>
                        </td>
                        <td style="font-size:.78rem;"><?php echo e($q->TransDate); ?></td>
                        <td>
                            <div class="sup-pill"><?php echo e($q->Supplier ?: '-'); ?></div>
                        </td>
                        <td style="text-align:center;">
                            <span class="item-count"><?php echo e($q->TotalItem); ?> <?php echo e(__('labels.item')); ?></span>
                        </td>
                        <td style="text-align:right;">
                            <span class="total-val"><?php echo e(\App\Helpers\NumberParser::fmt($q->GrandTotal)); ?></span>
                        </td>
                        <td style="text-align:center;">
                            <?php
                                // Mapping status -> tampilan lintas bahasa (value DB tidak diubah).
                                // Kelas badge ditentukan lokal; teks di-resolve via StatusTracker::statusLabel()
                                // agar status apa pun (Fully Invoiced/Partial Invoice/Fully Delivered/dll) ikut terjemah.
                                $poStClassMap = [
                                    'sent'   => 'badge-po-sent',
                                    'draft'  => 'badge-po-draft',
                                    'closed' => 'badge-po-sent',
                                ];
                                $poStClass = $poStClassMap[strtolower($q->StatusPO ?? '')] ?? 'badge-po-sent';
                                $poStText  = $q->StatusPO ? \App\Helpers\StatusTracker::statusLabel($q->StatusPO) : __('labels.badge_draft');
                            ?>
                            <span class="<?php echo e($poStClass); ?>"><?php echo e($poStText); ?></span>
                        </td>
                        <td style="text-align:center;">
                            <button class="btn-po btn-po-out"
                                    style="padding:.25rem .625rem;font-size:.75rem;"
                                    onclick="klikProses(<?php echo e($q->ID); ?>)">
                                <i class="fa-solid fa-arrow-right fa-xs"></i>
                                <?php echo e(__('labels.process')); ?>

                            </button>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <i class="fa-solid fa-inbox"></i>
                                <?php echo e(__('labels.no_po_created')); ?>

                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<div id="tampil"></div><?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseOrder/data.blade.php ENDPATH**/ ?>