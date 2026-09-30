

<?php if(in_array($level, ['supplier', 'superuser'])): ?>
<style>
    /* ── Modal Overlay ── */
    .po-modal-overlay {
        display: none; position: fixed; inset: 0; z-index: 9999;
        background: rgba(0,0,0,.45); backdrop-filter: blur(4px);
        align-items: center; justify-content: center;
        padding: 1rem; opacity: 0; transition: opacity .25s;
    }
    .po-modal-overlay.show { display: flex; opacity: 1; }

    /* ── Modal Container ── */
    .po-modal {
        background: #fff; border-radius: 16px; width: 100%; max-width: 720px;
        max-height: 85vh; display: flex; flex-direction: column;
        box-shadow: 0 25px 60px rgba(0,0,0,.18); transform: translateY(20px) scale(.97);
        transition: transform .25s; overflow: hidden;
    }
    .po-modal-overlay.show .po-modal { transform: translateY(0) scale(1); }

    /* ── Header ── */
    .po-modal-head {
        padding: 1.25rem 1.5rem; display: flex; align-items: flex-start;
        justify-content: space-between; gap: 1rem;
        border-bottom: 1px solid #e5e7eb;
        background: linear-gradient(135deg, #f8f7fa, #f0eef9);
    }
    .po-modal-head-info { flex: 1; }
    .po-modal-code {
        font-family: 'Courier New', monospace; font-size: 1rem; font-weight: 800;
        color: var(--bd-purple); background: var(--bd-purple-l);
        padding: 4px 14px; border-radius: 8px; display: inline-block;
    }
    .po-modal-meta { display: flex; gap: 1.5rem; margin-top: .625rem; flex-wrap: wrap; }
    .po-modal-meta-item { font-size: .75rem; color: #6b7280; display: flex; align-items: center; gap: .35rem; }
    .po-modal-meta-item i { color: var(--bd-muted); font-size: .7rem; }
    .po-modal-meta-item strong { color: var(--bd-text); font-weight: 700; }
    .po-modal-close {
        width: 36px; height: 36px; border-radius: 10px; border: 1px solid #e5e7eb;
        background: #fff; display: flex; align-items: center; justify-content: center;
        cursor: pointer; color: #6b7280; font-size: .85rem; flex-shrink: 0;
        transition: all .15s;
    }
    .po-modal-close:hover { background: #fee2e2; color: #dc2626; border-color: #fca5a5; }

    /* ── Body ── */
    .po-modal-body { flex: 1; overflow-y: auto; padding: 1.25rem 1.5rem; }

    /* ── Section label ── */
    .po-section-label {
        font-size: .68rem; font-weight: 700; color: var(--bd-muted);
        text-transform: uppercase; letter-spacing: .6px; margin-bottom: .625rem;
        display: flex; align-items: center; gap: .375rem;
    }
    .po-section-label i { font-size: .65rem; }

    /* ── Items table ── */
    .po-items-wrap {
        border: 1px solid #e5e7eb; border-radius: 10px; overflow: hidden;
        margin-bottom: 1rem;
    }
    .po-items-tbl { width: 100%; border-collapse: collapse; font-size: .8rem; }
    .po-items-tbl thead { background: #f9fafb; }
    .po-items-tbl thead th {
        padding: .5rem .75rem; font-size: .62rem; font-weight: 700;
        color: var(--bd-muted); text-transform: uppercase; letter-spacing: .5px;
        border-bottom: 1px solid #e5e7eb; white-space: nowrap;
    }
    .po-items-tbl tbody tr { border-bottom: 1px solid #f3f4f6; transition: background .1s; }
    .po-items-tbl tbody tr:last-child { border-bottom: none; }
    .po-items-tbl tbody tr:hover { background: #faf9ff; }
    .po-items-tbl tbody td { padding: .625rem .75rem; vertical-align: middle; }
    .po-items-tbl .td-r { text-align: right; }
    .po-items-tbl .td-c { text-align: center; }
    .po-item-no { color: var(--bd-muted); font-size: .72rem; font-weight: 600; }
    .po-item-name { font-weight: 600; color: var(--bd-text); font-size: .82rem; }
    .po-item-desc { font-size: .72rem; color: #9ca3af; margin-top: 1px; }
    .po-item-qty { font-weight: 700; color: var(--bd-text); }
    .po-item-price { font-family: 'Courier New', monospace; color: #6b7280; font-size: .78rem; }
    .po-item-total { font-family: 'Courier New', monospace; font-weight: 700; color: var(--bd-purple); font-size: .82rem; }

    /* ── Remarks ── */
    .po-remarks-box {
        background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px;
        padding: .625rem .875rem; font-size: .78rem; color: #6b7280;
        margin-bottom: 1rem; line-height: 1.5;
    }
    .po-remarks-box:empty { display: none; }

    /* ── Summary ── */
    .po-summary {
        border: 1px solid #e5e7eb; border-radius: 10px; overflow: hidden;
        margin-bottom: .5rem;
    }
    .po-summary-row {
        display: flex; justify-content: space-between; align-items: center;
        padding: .5rem 1rem; font-size: .8rem;
    }
    .po-summary-row + .po-summary-row { border-top: 1px solid #f3f4f6; }
    .po-summary-label { color: #6b7280; font-weight: 600; }
    .po-summary-val { font-family: 'Courier New', monospace; font-weight: 700; color: var(--bd-text); }
    .po-summary-grand {
        background: linear-gradient(135deg, var(--bd-purple), #5e50ee);
        color: #fff; padding: .75rem 1rem;
    }
    .po-summary-grand .po-summary-label { color: rgba(255,255,255,.8); }
    .po-summary-grand .po-summary-val { color: #fff; font-size: 1.1rem; }

    /* ── Footer ── */
    .po-modal-foot {
        padding: 1rem 1.5rem; border-top: 1px solid #e5e7eb;
        display: flex; align-items: center; justify-content: space-between;
        gap: .75rem; background: #f9fafb; flex-wrap: wrap;
    }
    .po-modal-foot-left { display: flex; gap: .5rem; }
    .po-btn {
        display: inline-flex; align-items: center; gap: .4rem;
        padding: .5rem 1rem; border-radius: 8px; font-size: .75rem;
        font-weight: 700; border: 1.5px solid #e5e7eb; cursor: pointer;
        transition: all .15s; background: #fff; color: var(--bd-text);
    }
    .po-btn:hover { border-color: var(--bd-purple); color: var(--bd-purple); background: var(--bd-purple-l); }
    .po-btn-primary {
        background: var(--bd-purple); color: #fff; border-color: var(--bd-purple);
    }
    .po-btn-primary:hover { background: #5e50ee; border-color: #5e50ee; color: #fff; }
    .po-btn i { font-size: .7rem; }

    /* ── Invoice status chip ── */
    .po-inv-status {
        display: inline-flex; align-items: center; gap: .3rem;
        padding: 3px 10px; border-radius: 20px; font-size: .68rem; font-weight: 700;
    }
    .po-inv-none { background: #fef3c7; color: #92400e; }
    .po-inv-done { background: #d1fae5; color: #065f46; }

    /* ── Loading state ── */
    .po-modal-loading {
        display: flex; flex-direction: column; align-items: center;
        justify-content: center; padding: 3rem; color: var(--bd-muted);
    }
    .po-modal-loading i { font-size: 2rem; margin-bottom: .75rem; opacity: .4; }
    .po-modal-loading span { font-size: .82rem; }

    /* ── Responsive ── */
    @media (max-width: 640px) {
        .po-modal { max-height: 92vh; border-radius: 14px 14px 0 0; }
        .po-modal-overlay { align-items: flex-end; padding: 0; }
        .po-modal-head { padding: 1rem; }
        .po-modal-body { padding: 1rem; }
        .po-modal-foot { padding: .75rem 1rem; }
        .po-modal-code { font-size: .85rem; }
        .po-modal-meta { gap: .75rem; }
        .po-items-tbl { font-size: .72rem; }
        .po-items-tbl thead th { padding: .4rem .5rem; font-size: .56rem; }
        .po-items-tbl tbody td { padding: .5rem; }
        .po-btn { padding: .4rem .75rem; font-size: .7rem; }
    }
</style>


<div class="po-modal-overlay" id="poModalOverlay" onclick="closePOModal(event)">
    <div class="po-modal" onclick="event.stopPropagation()">
        <div class="po-modal-head">
            <div class="po-modal-head-info">
                <span class="po-modal-code" id="poModalCode">-</span>
                <div class="po-modal-meta">
                    <div class="po-modal-meta-item">
                        <i class="fa-regular fa-calendar"></i>
                        <span id="poModalDate">-</span>
                    </div>
                    <div class="po-modal-meta-item">
                        <i class="fa-solid fa-building"></i>
                        <strong id="poModalSupplier">-</strong>
                    </div>
                    <div class="po-modal-meta-item" id="poModalInvWrap">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                        <?php echo e(__('labels.invoice')); ?>: <span id="poModalInvStatus"></span>
                    </div>
                </div>
            </div>
            <button class="po-modal-close" onclick="closePOModal()">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="po-modal-body" id="poModalBody">
            <div class="po-modal-loading">
                <i class="fa-solid fa-spinner fa-spin"></i>
                <span><?php echo e(__('labels.loading_po_details')); ?></span>
            </div>
        </div>

        <div class="po-modal-foot" id="poModalFoot" style="display:none;">
            <div class="po-modal-foot-left">
                <button class="po-btn" onclick="printPOFromModal()">
                    <i class="fa-solid fa-print"></i> <?php echo e(__('labels.print')); ?>

                </button>
            </div>
            <?php if($level === 'supplier'): ?>
            <button class="po-btn po-btn-primary" id="poModalCreateInv" onclick="createInvoiceFromPO()" style="display:none;">
                <i class="fa-solid fa-file-invoice-dollar"></i> <?php echo e(__('labels.create_invoice')); ?>

            </button>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
var currentPOModalId = null;

function openPOModal(poId) {
    currentPOModalId = poId;
    var overlay = document.getElementById('poModalOverlay');
    var body    = document.getElementById('poModalBody');
    var foot    = document.getElementById('poModalFoot');

    // Reset & show loading
    body.innerHTML = '<div class="po-modal-loading"><i class="fa-solid fa-spinner fa-spin"></i><span><?php echo e(__('labels.loading_po_details')); ?></span></div>';
    foot.style.display = 'none';
    overlay.classList.add('show');
    document.body.style.overflow = 'hidden';

    $.ajax({
        type: 'GET',
        url: '/infodetailPO',
        data: { id: poId },
        dataType: 'JSON',
        success: function(res) {
            if (!res.success) {
                body.innerHTML = '<div class="po-modal-loading"><i class="fa-solid fa-circle-exclamation"></i><span><?php echo e(__('labels.failed_to_load')); ?></span></div>';
                return;
            }

            var po    = res.data.po;
            var items = res.data.items;

            // Header
            document.getElementById('poModalCode').textContent     = po.SW || '-';
            document.getElementById('poModalDate').textContent      = po.TransDate || '-';
            document.getElementById('poModalSupplier').textContent  = po.Supplier || '-';

            // Invoice status — now supports none/partial/full
            var invStatus = document.getElementById('poModalInvStatus');
            var createBtn = document.getElementById('poModalCreateInv');

            if (po.invoice_status === 'full') {
                invStatus.innerHTML = '<span class="po-inv-status po-inv-done"><i class="fa-solid fa-circle-check fa-2xs"></i> <?php echo e(__('labels.all_invoiced')); ?> (' + po.invoiced_items + '/' + po.total_items + ')</span>';
                if (createBtn) createBtn.style.display = 'none';
            } else if (po.invoice_status === 'partial') {
                invStatus.innerHTML = '<span class="po-inv-status" style="background:#dbeafe;color:#1e40af;"><i class="fa-solid fa-circle-half-stroke fa-2xs"></i> <?php echo e(__('labels.partial')); ?> (' + po.invoiced_items + '/' + po.total_items + ')</span>';
                if (createBtn) createBtn.style.display = '';
            } else {
                invStatus.innerHTML = '<span class="po-inv-status po-inv-none"><i class="fa-solid fa-clock fa-2xs"></i> <?php echo e(__('labels.not_yet')); ?></span>';
                if (createBtn) createBtn.style.display = '';
            }

            // Build body
            var html = '';

            // Remarks
            if (po.Remarks) {
                html += '<div class="po-section-label"><i class="fa-solid fa-message"></i> <?php echo e(__('labels.remarks')); ?></div>';
                html += '<div class="po-remarks-box">' + escHtml(po.Remarks) + '</div>';
            }

            // Items table
            // Items table — dengan kolom invoice status per item
            html += '<div class="po-items-wrap"><table class="po-items-tbl">';
            html += '<thead><tr><th>#</th><th><?php echo e(__('labels.item')); ?></th><th class="td-c"><?php echo e(__('labels.qty')); ?></th><th class="td-r"><?php echo e(__('labels.price')); ?></th><th class="td-r"><?php echo e(__('labels.total')); ?></th><th class="td-c"><?php echo e(__('labels.invoice')); ?></th></tr></thead>';
            html += '<tbody>';

            var grandTotal = 0;
            for (var i = 0; i < items.length; i++) {
                var it = items[i];
                var total = parseFloat(it.Total) || 0;
                grandTotal += total;

                var rowStyle = it.is_invoiced ? ' style="background:#f0fdf4;"' : '';
                html += '<tr' + rowStyle + '>';
                html += '<td class="po-item-no">' + (i + 1) + '</td>';
                html += '<td><div class="po-item-name">' + escHtml(it.ItemName || it.Description || '-') + '</div>';
                if (it.Description && it.ItemName && it.Description !== it.ItemName) {
                    html += '<div class="po-item-desc">' + escHtml(it.Description) + '</div>';
                }
                html += '</td>';
                html += '<td class="td-c"><span class="po-item-qty">' + formatNum(it.Qty, 0) + '</span>';
                if (it.Unit) html += ' <small style="color:#9ca3af;">' + escHtml(it.Unit) + '</small>';
                html += '</td>';
                html += '<td class="td-r"><span class="po-item-price">' + formatNum(it.UnitPrice, 2) + '</span></td>';
                html += '<td class="td-r"><span class="po-item-total">' + formatNum(total, 2) + '</span></td>';

                // Invoice status per item
                if (it.is_invoiced) {
                    html += '<td class="td-c"><span style="font-size:.6rem;font-weight:700;padding:2px 8px;border-radius:12px;background:#d1fae5;color:#065f46;"><i class="fa-solid fa-check fa-2xs"></i> <?php echo e(__('labels.done')); ?></span></td>';
                } else {
                    html += '<td class="td-c"><span style="font-size:.6rem;font-weight:700;padding:2px 8px;border-radius:12px;background:#fff0e0;color:#854f0b;"><i class="fa-solid fa-clock fa-2xs"></i> <?php echo e(__('labels.pending')); ?></span></td>';
                }
                html += '</tr>';
            }
            html += '</tbody></table></div>';

            // Summary
            html += '<div class="po-summary">';
            html += '<div class="po-summary-row"><span class="po-summary-label"><?php echo e(__('labels.total_items')); ?></span><span class="po-summary-val">' + items.length + '</span></div>';
            html += '<div class="po-summary-row po-summary-grand"><span class="po-summary-label"><?php echo e(__('labels.grand_total')); ?></span><span class="po-summary-val">' + formatNum(grandTotal, 2) + '</span></div>';
            html += '</div>';

            body.innerHTML = html;
            foot.style.display = '';
        },
        error: function(xhr) {
            body.innerHTML = '<div class="po-modal-loading"><i class="fa-solid fa-circle-exclamation" style="color:#ef4444;"></i><span><?php echo e(__('labels.error_loading_data')); ?></span></div>';
        }
    });
}

function closePOModal(event) {
    if (event && event.target !== event.currentTarget) return;
    document.getElementById('poModalOverlay').classList.remove('show');
    document.body.style.overflow = '';
    currentPOModalId = null;
}

function printPOFromModal() {
    if (currentPOModalId) {
        window.open('/Buying/PurchaseOrder/print?id=' + currentPOModalId, '_blank');
    }
}

function createInvoiceFromPO() {
    if (currentPOModalId) {
        closePOModal();
        window.location = '/Buying/PurchaseInvoice?from_po=' + currentPOModalId;
    }
}

// Keyboard ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closePOModal();
});

// Helpers
function escHtml(str) {
    var div = document.createElement('div');
    div.appendChild(document.createTextNode(str));
    return div.innerHTML;
}
// Format angka standar internasional: koma ribuan, titik desimal; bulat tanpa desimal, ada desimal min 2 maks 4 digit
// (sama dengan NumFmt.format / NumberParser::fmt; ditulis mandiri karena halaman ini tanpa layouts.javascript).
function formatNum(n, dec) {
    const v = parseFloat(n || 0);
    if (isNaN(v)) return '0';
    let [i, d] = v.toFixed(4).split('.');
    d = d.replace(/0+$/, '');
    if (d) d = d.padEnd(2, '0');
    i = i.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
    return i + (d ? '.' + d : '');
}
</script>
<?php endif; ?><?php /**PATH /var/www/lestari_buying/resources/views/layouts/InformasiPurchaseInformation/po_detail_modal.blade.php ENDPATH**/ ?>