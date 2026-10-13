<style>
    .al-wrap { font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif; }
    .al-ph { display:flex;align-items:center;justify-content:space-between;padding:.625rem 1.25rem;background:#fff;border-bottom:1px solid #dbdade;flex-wrap:wrap;gap:.5rem; }
    .al-ph-left { display:flex;align-items:center;gap:.5rem;flex-wrap:wrap; }
    .btn-vx { display:inline-flex;align-items:center;gap:.375rem;padding:.4rem .875rem;border-radius:6px;font-size:.8125rem;font-weight:600;cursor:pointer;border:none;white-space:nowrap;transition:background .15s; }
    .btn-vx-out { background:transparent;color:#000;border:1px solid #dbdade;border-radius:6px;padding:.4rem .875rem;font-size:.8125rem;font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;white-space:nowrap; }
    .btn-vx-out:hover { border-color:#7367f0;color:#7367f0; }
    .btn-vx-save { background:#28c76f;color:#fff; }
    .btn-vx-save:hover { background:#22a85f; }
    .btn-vx-submit { background:#7367f0;color:#fff; }
    .btn-vx-submit:hover { background:#5e50ee; }
    .btn-vx-submit:disabled { opacity:.5;cursor:not-allowed; }
    .btn-vx-update { background:#ff9f43;color:#fff; }
    .btn-vx-update:hover { background:#f08c2e; }
    .al-doc { background:#fff;border-bottom:1px solid #dbdade;padding:.875rem 1.25rem; }
    .al-field-grid { display:grid;grid-template-columns:repeat(3,1fr);gap:.625rem; }
    .al-fld label { display:block;font-size:.67rem;font-weight:700;color:#000;text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px; }
    .al-fld input { width:100%;padding:.3rem .6rem;font-size:.8rem;border:1px solid #dbdade;border-radius:6px;color:#2c2738;background:#f8f7fa; }
    .al-section-title { font-size:.7rem;font-weight:700;color:#000;text-transform:uppercase;letter-spacing:.5px;padding:.75rem 1.25rem .375rem;border-top:1px solid #dbdade;display:flex;align-items:center;justify-content:space-between;gap:.5rem;flex-wrap:wrap; }
    .al-summary { font-size:.75rem;font-weight:600; }
    .al-summary .ok { color:#1f9254; }
    .al-summary .warn { color:#e08600; }
    .al-tbl-outer { margin:.875rem 1.25rem;border:1px solid #dbdade;border-radius:10px;overflow:hidden; }
    .al-tbl-scroll { overflow-x:auto; }
    .al-tbl { width:100%;border-collapse:collapse;font-size:.8rem;min-width:900px; }
    .al-tbl thead tr { background:linear-gradient(90deg,#f3f1ff,#faf9ff);border-bottom:2px solid #e5e1fd; }
    .al-tbl thead th { padding:.5rem .75rem;font-size:.67rem;font-weight:700;color:#000;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap;text-align:center; }
    .al-tbl thead th.th-l { text-align:left; }
    .al-tbl tbody tr { border-bottom:1px solid #dbdade; }
    .al-tbl tbody tr:last-child { border-bottom:none; }
    .al-tbl tbody td { padding:.45rem .6rem;vertical-align:middle;text-align:center; }
    .al-tbl tbody td.td-l { text-align:left; }
    .al-inp { width:90px;padding:.3rem .5rem;font-size:.85rem;border:1px solid #dbdade;border-radius:6px;color:#2c2738;background:#fff;text-align:center; }
    .al-inp:focus { outline:none;border-color:#7367f0;box-shadow:0 0 0 2px rgba(115,103,240,.12); }
    .al-inp[readonly] { background:#f8f7fa;cursor:not-allowed; }
    .al-inp.internal { border-color:#b7c7f5; }
    .al-inp.external { border-color:#ffd8a8; }
    .al-take { margin-left:4px;font-size:.62rem;font-weight:700;color:#5e50ee;background:#ebe9fd;border:none;border-radius:4px;padding:2px 5px;cursor:pointer; }
    .al-take:hover { background:#d9d5fb; }
    .al-qty { font-weight:700;color:#2c2738; }
    .badge-full { display:inline-flex;align-items:center;gap:.25rem;background:#e6f7ee;color:#1f9254;border:1px solid #b7e4c7;border-radius:20px;padding:2px 9px;font-size:.68rem;font-weight:700; }
    .badge-rem  { display:inline-flex;align-items:center;gap:.25rem;background:#fff4e5;color:#e08600;border:1px solid #ffd8a8;border-radius:20px;padding:2px 9px;font-size:.68rem;font-weight:700; }
    .item-no-badge { width:24px;height:24px;background:#7367f0;color:#fff;border-radius:50%;font-size:11px;font-weight:700;display:inline-flex;align-items:center;justify-content:center; }
    .al-info-bar { margin:.5rem 1.25rem 1.25rem;padding:.75rem 1.25rem;background:#fff;border:1px solid #dbdade;border-radius:10px;font-size:.8rem;color:#555; }
    @media (max-width:640px){ .al-field-grid{ grid-template-columns:1fr 1fr; } .al-tbl-outer,.al-info-bar{ margin-left:.875rem;margin-right:.875rem; } .al-ph,.al-doc{ padding-left:.875rem;padding-right:.875rem; } }
</style>

<div class="al-wrap">
<?php
    $locked = $mode === 'view';          // view: benar-benar terkunci
    $roInit = ($mode !== 'create');      // draft & view: readonly saat load (draft dibuka via Edit)
?>


<div class="al-ph js-sticky-toolbar">
    <div class="al-ph-left">
        <button class="btn-vx-out" onclick="klikBack()">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            <span class="d-none d-sm-inline"><?php echo e(__('labels.back')); ?></span>
        </button>
    </div>
    <div class="al-ph-left">
        <?php if($mode !== 'create'): ?>
            <a href="/Buying/AccountingAllocation/print?id_quotation=<?php echo e($Header->idQuotation); ?>"
               target="_blank" class="btn-vx-out" id="btnAllocPrint" style="text-decoration:none;">
                <i class="fa-solid fa-print fa-sm"></i>
                <span class="d-none d-sm-inline"><?php echo e(__('labels.print')); ?></span>
            </a>
        <?php endif; ?>
        <?php if($mode === 'view'): ?>
            <span class="badge-full"><i class="fa-solid fa-lock fa-xs"></i> <?php echo e(__('labels.badge_submitted')); ?></span>
        <?php elseif($mode === 'create'): ?>
            
            <button class="btn-vx btn-vx-save" id="btnAllocSave" onclick="doAllocSave()">
                <i class="fa-solid fa-floppy-disk fa-sm"></i> <?php echo e(__('labels.save_draft')); ?>

            </button>
        <?php else: ?>
            
            <button class="btn-vx-out" id="btnAllocEdit" onclick="enterAllocEdit()">
                <i class="fa-solid fa-pen fa-sm"></i> <?php echo e(__('labels.edit')); ?>

            </button>
            <button class="btn-vx btn-vx-submit" id="btnAllocSubmit" onclick="doAllocSubmit()">
                <i class="fa-solid fa-paper-plane fa-sm"></i> <?php echo e(__('labels.submit')); ?>

            </button>
            <button class="btn-vx-out d-none" id="btnAllocCancel" onclick="klikProses(ALLOC_QUO_ID)">
                <i class="fa-solid fa-xmark fa-sm"></i> <?php echo e(__('labels.cancel')); ?>

            </button>
            <button class="btn-vx btn-vx-update d-none" id="btnAllocUpdate" onclick="doAllocSave()">
                <i class="fa-solid fa-floppy-disk fa-sm"></i> <?php echo e(__('labels.update')); ?>

            </button>
        <?php endif; ?>
    </div>
</div>


<div class="al-doc">
    <div class="al-field-grid">
        <div class="al-fld"><label><?php echo e(__('labels.ref_quo')); ?></label><input readonly value="<?php echo e($Header->Code); ?>"></div>
        <div class="al-fld"><label><?php echo e(__('labels.transdate_quot')); ?></label><input readonly value="<?php echo e($Header->TransDate); ?>"></div>
        <div class="al-fld"><label><?php echo e(__('labels.remarks')); ?></label><input readonly value="<?php echo e($Header->Remarks); ?>"></div>
    </div>
</div>


<div class="al-section-title">
    <span><?php echo e(__('labels.items')); ?> · <?php echo e(count($items)); ?> <?php echo e(__('labels.rows')); ?></span>
    <span class="al-summary" id="allocSummary"></span>
</div>
<div class="al-tbl-outer">
    <div class="al-tbl-scroll">
        <table class="al-tbl">
            <thead>
                <tr>
                    <th style="width:36px"><?php echo e(__('labels.no')); ?></th>
                    <th class="th-l" style="min-width:140px"><?php echo e(__('labels.product')); ?></th>
                    <th class="th-l" style="min-width:120px"><?php echo e(__('labels.chinese')); ?></th>
                    <th style="width:80px"><?php echo e(__('labels.qty')); ?></th>
                    <th style="width:60px"><?php echo e(__('labels.uom')); ?></th>
                    <th style="width:60px"><?php echo e(__('labels.price')); ?></th>
                    <th style="width:150px"><?php echo e(__('labels.internal')); ?></th>
                    <th style="width:150px"><?php echo e(__('labels.external')); ?></th>
                    <th style="width:120px"><?php echo e(__('labels.remaining')); ?></th>
                </tr>
            </thead>
            <tbody id="allocBody">
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr data-ordinal="<?php echo e($item->Ordinal); ?>" data-qty="<?php echo e($item->Qty); ?>">
                    <td><span class="item-no-badge"><?php echo e($loop->iteration); ?></span></td>
                    <td class="td-l"><?php echo e($item->Product); ?></td>
                    <td class="td-l"><?php echo e($item->ProductChinese); ?></td>
                    <td><span class="al-qty"><?php echo e($item->Qty); ?></span></td>
                    <td><?php echo e($item->UnitSW); ?></td>
                    <td><?php echo e($item->Price); ?></td>
                    <td>
                        <input type="number" min="0" max="<?php echo e($item->Qty); ?>" class="al-inp internal alloc-int"
                               value="<?php echo e((int) $item->QtyInternal); ?>" oninput="onAllocInput(this,'int')" <?php echo e($roInit ? 'readonly' : ''); ?>>
                        <?php if(!$locked): ?><button type="button" class="al-take" onclick="takeRemaining(this,'int')" style="<?php echo e($roInit ? 'display:none;' : ''); ?>" title="<?php echo e(__('labels.take_remaining')); ?>"><?php echo e(__('labels.rest')); ?></button><?php endif; ?>
                    </td>
                    <td>
                        <input type="number" min="0" max="<?php echo e($item->Qty); ?>" class="al-inp external alloc-ext"
                               value="<?php echo e((int) $item->QtyExternal); ?>" oninput="onAllocInput(this,'ext')" <?php echo e($roInit ? 'readonly' : ''); ?>>
                        <?php if(!$locked): ?><button type="button" class="al-take" onclick="takeRemaining(this,'ext')" style="<?php echo e($roInit ? 'display:none;' : ''); ?>" title="<?php echo e(__('labels.take_remaining')); ?>"><?php echo e(__('labels.rest')); ?></button><?php endif; ?>
                    </td>
                    <td class="alloc-remcell"></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>

<div class="al-info-bar">
    <i class="fa-solid fa-circle-info fa-xs" style="color:#7367f0;"></i>
    <?php echo e(__('labels.alloc_hint')); ?>

</div>

</div>

<script>
    var ALLOC_QUO_ID = <?php echo e($Header->idQuotation); ?>;
    var ALLOC_LOCKED = <?php echo e($locked ? 'true' : 'false'); ?>;

    // Clamp int ke [0, max]
    function clampInt(v, max){
        v = parseInt(v); if (isNaN(v) || v < 0) v = 0;
        if (v > max) v = max;
        return v;
    }

    // Input salah satu tipe -> otomatis isi tipe lain = qty - nilai ini (Model A: total = qty)
    function onAllocInput(el, which){
        const tr  = el.closest('tr');
        const qty = parseInt(tr.dataset.qty) || 0;
        const intEl = tr.querySelector('.alloc-int');
        const extEl = tr.querySelector('.alloc-ext');

        let val = clampInt(el.value, qty);
        el.value = val;

        // pasangan = sisa
        if (which === 'int') extEl.value = qty - val;
        else                 intEl.value = qty - val;

        renderRemaining(tr);
        renderSummary();
    }

    // Tombol "sisa" -> taruh seluruh sisa (qty - tipe lawan) ke tipe ini
    function takeRemaining(btn, which){
        const tr  = btn.closest('tr');
        const qty = parseInt(tr.dataset.qty) || 0;
        const intEl = tr.querySelector('.alloc-int');
        const extEl = tr.querySelector('.alloc-ext');
        if (which === 'int'){ intEl.value = qty; extEl.value = 0; }
        else                { extEl.value = qty; intEl.value = 0; }
        renderRemaining(tr);
        renderSummary();
    }

    // Indikator sisa/full per baris
    function renderRemaining(tr){
        const qty = parseInt(tr.dataset.qty) || 0;
        const a = parseInt(tr.querySelector('.alloc-int').value) || 0;
        const b = parseInt(tr.querySelector('.alloc-ext').value) || 0;
        const rem = qty - a - b;
        const cell = tr.querySelector('.alloc-remcell');
        if (rem === 0) {
            cell.innerHTML = `<span class="badge-full"><i class="fa-solid fa-check fa-xs"></i> <?php echo e(__('labels.full')); ?></span>`;
        } else {
            cell.innerHTML = `<span class="badge-rem"><i class="fa-solid fa-triangle-exclamation fa-xs"></i> ${rem}</span>`;
        }
        return rem;
    }

    // Ringkasan header + gating tombol Submit
    function renderSummary(){
        const rows = document.querySelectorAll('#allocBody tr');
        let full = 0;
        rows.forEach(tr => { if (renderRemaining(tr) === 0) full++; });
        const total = rows.length;
        const el = document.getElementById('allocSummary');
        if (el) {
            const allDone = full === total;
            el.innerHTML = allDone
                ? `<span class="ok"><i class="fa-solid fa-circle-check"></i> ${full}/${total} <?php echo e(__('labels.full')); ?></span>`
                : `<span class="warn"><i class="fa-solid fa-hourglass-half"></i> ${full}/${total} <?php echo e(__('labels.full')); ?></span>`;
        }
        const submitBtn = document.getElementById('btnAllocSubmit');
        if (submitBtn) submitBtn.disabled = (full !== total);
    }

    // Masuk mode edit (draft): buka input, tampilkan Update, sembunyikan Edit & Submit.
    function enterAllocEdit(){
        document.querySelectorAll('#allocBody .al-inp').forEach(el => el.readOnly = false);
        document.querySelectorAll('#allocBody .al-take').forEach(el => el.style.display = '');
        document.getElementById('btnAllocEdit')?.classList.add('d-none');
        document.getElementById('btnAllocSubmit')?.classList.add('d-none');
        document.getElementById('btnAllocPrint')?.classList.add('d-none');
        document.getElementById('btnAllocUpdate')?.classList.remove('d-none');
        document.getElementById('btnAllocCancel')?.classList.remove('d-none');
    }

    // Kumpulkan payload
    function collectAlloc(){
        const items = [];
        document.querySelectorAll('#allocBody tr').forEach(tr => {
            items.push({
                ordinal      : parseInt(tr.dataset.ordinal),
                qty_internal : parseInt(tr.querySelector('.alloc-int').value) || 0,
                qty_external : parseInt(tr.querySelector('.alloc-ext').value) || 0,
            });
        });
        return items;
    }

    function postAlloc(url, okTitle){
        $.ajax({
            type:'POST', url, contentType:'application/json',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            data: JSON.stringify({ id_quotation: ALLOC_QUO_ID, items: collectAlloc() }),
            beforeSend:() => showBlockUI(), complete:() => hideBlockUI(),
            success:function(res){
                if (res.success){
                    Swal.fire({ icon:'success', title:okTitle, text:res.message, timer:1400, showConfirmButton:false });
                    // Muat ulang form di tempat: create -> draft (muncul Submit), draft -> view (terkunci).
                    setTimeout(() => { if (typeof klikProses === 'function') klikProses(ALLOC_QUO_ID); }, 700);
                } else {
                    Swal.fire({ icon:'warning', title:lang.oops, text:res.message });
                }
            },
            error:function(xhr){ Swal.fire({ icon:'error', title:lang.oops, text:xhr?.responseJSON?.message ?? lang.server_error }); }
        });
    }

    function doAllocSave(){ postAlloc('/Buying/AccountingAllocation/save', lang.saved ?? 'Saved'); }
    function doAllocSubmit(){
        Swal.fire({
            icon:'question', title:lang.confirmation ?? 'Confirm',
            text:<?php echo json_encode(__('messages.confirm_submit_allocation'), 15, 512) ?>,
            showCancelButton:true, confirmButtonText:lang.yes ?? 'Yes', cancelButtonText:lang.cancel ?? 'Cancel'
        }).then(r => { if (r.isConfirmed) postAlloc('/Buying/AccountingAllocation/submit', lang.submitted ?? 'Submitted'); });
    }

    // init
    renderSummary();
</script>
<?php /**PATH /var/www/lestari_buying/resources/views/Buying/AccountingAllocation/show.blade.php ENDPATH**/ ?>