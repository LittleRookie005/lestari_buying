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
    .btn-po-out { background: transparent; color: var(--po-muted); border: 1px solid var(--po-border); border-radius: 6px; padding: .4rem .875rem; font-size: .8125rem; font-weight: 500; cursor: pointer; display: inline-flex; align-items: center; gap: .375rem; }
    .btn-po-out:hover { border-color: var(--po-purple); color: var(--po-purple); }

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

<div class="po-index-wrap">

    
    <div class="po-toolbar">
        <div class="po-toolbar-left">
            <input type="text" class="po-search" id="searchInput"
                   placeholder="Find code PO / supplier..."
                   oninput="filterTable()">
        </div>
        <div class="po-toolbar-right">
            <button class="btn-po btn-po-primary" id="btnAddPO" onclick="klikAddPO()">
                <i class="fa-solid fa-plus fa-sm"></i>
                Add Purchase Order
            </button>
        </div>
    </div>

    
    <div class="filter-tabs">
        <div class="filter-tab active" onclick="setFilter('all', this)">All</div>
        <div class="filter-tab" onclick="setFilter('draft', this)">Draft</div>
        <div class="filter-tab" onclick="setFilter('sent', this)">Sent</div>
    </div>

    
    <div class="po-table-card">
        <div class="table-responsive">
            <table id="poTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th style="text-align:center;">Code PO</th>
                        <th>TransDate</th>
                        <th>Supplier</th>
                        <th style="text-align:center;">Items</th>
                        <th style="text-align:right;">Total Value</th>
                        <th style="text-align:center;">Status</th>
                        <th style="text-align:center;">Action</th>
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
                            <span class="po-chip"><?php echo e($q->CodePO); ?></span>
                        </td>
                        <td style="font-size:.78rem;"><?php echo e($q->TransDate); ?></td>
                        <td>
                            <div class="sup-pill"><?php echo e($q->Supplier ?: '-'); ?></div>
                        </td>
                        <td style="text-align:center;">
                            <span class="item-count"><?php echo e($q->TotalItem); ?> item</span>
                        </td>
                        <td style="text-align:right;">
                            <span class="total-val"><?php echo e(number_format($q->GrandTotal, 2, '.', ',')); ?></span>
                        </td>
                        <td style="text-align:center;">
                            <?php if($q->StatusPO === 'Sent'): ?>
                                <span class="badge-po-sent">Sent</span>
                            <?php elseif($q->StatusPO === 'Draft'): ?>
                                <span class="badge-po-draft">Draft</span>
                            <?php else: ?>
                                <span class="badge-po-sent"><?php echo e($q->StatusPO); ?></span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align:center;">
                            <button class="btn-po btn-po-out"
                                    style="padding:.25rem .625rem;font-size:.75rem;"
                                    onclick="klikProses(<?php echo e($q->ID); ?>)">
                                <i class="fa-solid fa-arrow-right fa-xs"></i>
                                Process
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <i class="fa-solid fa-inbox"></i>
                                No Purchase Order has been created.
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