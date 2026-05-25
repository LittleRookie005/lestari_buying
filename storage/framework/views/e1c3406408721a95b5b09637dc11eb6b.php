<style>
    /* ── VX Design tokens (konsisten dengan RequestQuotation) ── */
    .quo-wrap { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }

    /* Page header */
    .quo-ph {
        display: flex; align-items: center; justify-content: space-between;
        padding: .625rem 1.25rem;
        background: #fff;
        border-bottom: 1px solid #dbdade;
        flex-wrap: wrap; gap: .5rem;
    }
    .quo-ph-left { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }

    /* Buttons */
    .btn-vx {
        display: inline-flex; align-items: center; gap: .375rem;
        padding: .4rem .875rem;
        border-radius: 6px; font-size: .8125rem; font-weight: 600;
        cursor: pointer; border: none; white-space: nowrap; transition: background .15s;
    }
    .btn-vx-out {
        background: transparent; color: black;
        border: 1px solid #dbdade; border-radius: 6px;
        padding: .4rem .875rem; font-size: .8125rem; font-weight: 500;
        cursor: pointer; display: inline-flex; align-items: center; gap: .375rem;
        white-space: nowrap; transition: all .15s;
    }
    .btn-vx-out:hover { border-color: #7367f0; color: #7367f0; }
    .btn-vx-save   { background: #28c76f; color: #fff; }
    .btn-vx-save:hover { background: #22a85f; }
    .btn-vx-update { background: #ff9f43; color: #fff; }
    .btn-vx-update:hover { background: #e08930; }
    .btn-vx-submit { background: #7367f0; color: #fff; }
    .btn-vx-submit:hover { background: #5e50ee; box-shadow: 0 4px 12px rgba(115,103,240,.35); }

    /* Doc info */
    .quo-doc {
        background: #fff; border-bottom: 1px solid #dbdade;
        padding: .875rem 1.25rem;
    }
    .quo-field-grid {
        display: grid; grid-template-columns: repeat(6, 1fr); gap: .625rem;
    }
    .quo-fld label {
        display: block; font-size: .67rem; font-weight: 700;
        color: black; text-transform: uppercase; letter-spacing: .5px;
        margin-bottom: 3px;
    }
    .quo-fld input, .quo-fld textarea {
        width: 100%; padding: .3rem .6rem; font-size: .8rem;
        border: 1px solid #dbdade; border-radius: 6px;
        color: #2c2738; background: #fff; transition: border-color .15s;
    }
    .quo-fld input:focus, .quo-fld textarea:focus {
        outline: none; border-color: #7367f0;
        box-shadow: 0 0 0 2px rgba(115,103,240,.12);
    }
    .quo-fld input[readonly], .quo-fld textarea[readonly] {
        background: #f8f7fa; color: black;
    }
    .quo-fld textarea { resize: vertical; min-height: 52px; }

    /* Table */
    .quo-tbl-outer {
        margin: .875rem 1.25rem;
        border: 1px solid #dbdade; border-radius: 10px; overflow: hidden;
    }
    .quo-tbl-scroll { overflow-x: auto; }
    .quo-tbl {
        width: 100%; border-collapse: collapse;
        font-size: .8rem; min-width: 960px;
    }
    .quo-tbl thead tr {
        background: linear-gradient(90deg, #f3f1ff, #faf9ff);
        border-bottom: 2px solid #e5e1fd;
    }
    .quo-tbl thead th {
        padding: .5rem .75rem;
        font-size: .67rem; font-weight: 700;
        color: black; text-transform: uppercase;
        letter-spacing: .4px; white-space: nowrap; text-align: center;
    }
    .quo-tbl thead th.th-l { text-align: left; }
    .quo-tbl tbody tr { border-bottom: 1px solid #dbdade; transition: background .1s; }
    .quo-tbl tbody tr:last-child { border-bottom: none; }
    .quo-tbl tbody tr:hover { background: #faf9ff; }
    .quo-tbl tbody td { padding: .45rem .6rem; vertical-align: middle; text-align: center; }
    .quo-tbl tbody td.td-l { text-align: left; }

    /* Inputs dalam table */
    .tbl-inp {
        width: 100%; padding: .3rem .5rem; font-size: .8rem;
        border: 1px solid #dbdade; border-radius: 6px;
        color: #2c2738; background: #fff;
    }
    .tbl-inp:focus { outline: none; border-color: #7367f0; box-shadow: 0 0 0 2px rgba(115,103,240,.12); }
    .tbl-inp[readonly], .tbl-inp:disabled { background: #f8f7fa; color: black; cursor: not-allowed; }
    .tbl-sel {
        width: 100%; padding: .3rem .4rem; font-size: .8rem;
        border: 1px solid #dbdade; border-radius: 6px;
        color: #2c2738; background: #fff;
    }
    .tbl-sel:disabled { background: #f8f7fa; color: black; cursor: not-allowed; }

    /* Item number badge */
    .item-no-badge {
        width: 24px; height: 24px;
        background: #7367f0; color: #fff;
        border-radius: 50%; font-size: 11px; font-weight: 700;
        display: inline-flex; align-items: center; justify-content: center;
    }

    /* Photo */
    .photo-thumb {
        width: 44px; height: 44px; object-fit: cover;
        border-radius: 6px; border: 1px solid #dbdade;
        cursor: pointer; transition: transform .15s;
    }
    .photo-thumb:hover { transform: scale(1.08); }
    .no-photo {
        width: 44px; height: 44px; background: #f5f5f5;
        border-radius: 6px; border: 1px dashed #dbdade;
        display: flex; align-items: center; justify-content: center;
        font-size: 9px; color: black; text-align: center;
        line-height: 1.3; margin: 0 auto;
    }

    /* Action bar */
    .quo-action-bar {
        margin: .5rem 1.25rem 1.25rem;
        padding: .75rem 1.25rem;
        background: #fff; border: 1px solid #dbdade;
        border-radius: 10px;
        display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap; gap: .5rem;
    }
    .badge-draft { background: #fff0e0; color: #854F0B; padding: 2px 10px; border-radius: 20px; font-size: .72rem; font-weight: 600; }
    .badge-sent  { background: #d4f4e2; color: #1a6b3c; padding: 2px 10px; border-radius: 20px; font-size: .72rem; font-weight: 600; }

    @media (max-width: 640px) {
        .quo-field-grid { grid-template-columns: 1fr 1fr; }
        .quo-tbl-outer  { margin: .75rem .875rem; }
        .quo-action-bar { margin: .5rem .875rem .875rem; }
        .quo-ph, .quo-doc { padding-left: .875rem; padding-right: .875rem; }
    }
</style>

<div class="quo-wrap">


<div class="quo-ph">
    <div class="quo-ph-left">
        <button class="btn-vx-out" onclick="klikBack()">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            <span class="d-none d-sm-inline">Back</span>
        </button>

        <?php if($Header->idQuotation): ?>
        <a href="/Buying/Quotation/print?id_quotation=<?php echo e($Header->idQuotation); ?>"
           target="_blank"
           class="btn-vx-out"
           id="btnPrint"
           style="text-decoration:none;">
            <i class="fa-solid fa-print fa-sm"></i>
            <span class="d-none d-sm-inline">Print</span>
        </a>
        <?php endif; ?>        

        <?php if($mode === 'create'): ?>
            <button class="btn-vx btn-vx-save" id="btnSave" onclick="openConfirmModal('save')">
                <i class="fa-solid fa-floppy-disk fa-sm"></i> Simpan Draft
            </button>
        <?php endif; ?>

        <?php if($mode === 'view'): ?>
            <button class="btn-vx-out" id="btnEdit" onclick="enterEditMode()">
                <i class="fa-solid fa-pen fa-sm"></i> Edit
            </button>
        <?php endif; ?>

        
        <button class="btn-vx-out d-none" id="btnCancelEdit" onclick="cancelEditMode()">
            <i class="fa-solid fa-xmark fa-sm"></i> Batal
        </button>
        <button class="btn-vx btn-vx-update d-none" id="btnUpdate" onclick="openConfirmModal('update')">
            <i class="fa-solid fa-floppy-disk fa-sm"></i> Update
        </button>
    </div>

    <div>
        <?php if($mode === 'view'): ?>
            <button class="btn-vx btn-vx-submit" id="btnSubmit" onclick="openConfirmModal('submit')">
                <i class="fa-solid fa-paper-plane fa-sm"></i>
                <span class="d-none d-sm-inline">Submit &amp; Kirim Email</span>
                <span class="d-sm-none">Submit</span>
            </button>
        <?php elseif($mode === 'sent'): ?>
            <span class="badge-sent">
                <i class="fa-solid fa-circle-check fa-xs"></i> Quotation Sent
            </span>
        <?php endif; ?>
    </div>
</div>


<div class="quo-doc">
    <div class="quo-field-grid">
        <div class="quo-fld">
            <label>ID 编号</label>
            
            <input readonly value="<?php echo e($Header->idQuotation ?? ''); ?>">
        </div>
        <div class="quo-fld">
            <label>Trans date 日期</label>
            <input type="date" id="transDate"
                   value="<?php echo e($Header->TransDate); ?>"
                   <?php echo e($mode !== 'create' && $mode !== 'edit' ? 'readonly' : ''); ?>>
        </div>
        <div class="quo-fld">
            <label>Ref. no (RFQ)</label>
            <input readonly value="<?php echo e($Header->CodeRFQ); ?>">
        </div>
        <div class="quo-fld">
            <label>Ref. no (PI)</label>
            <input readonly value="<?php echo e($Header->CodePI); ?>">
        </div>
        <div class="quo-fld">
            <label>Status 状态</label>
            <input readonly value="<?php echo e($Header->StatusQuotation ?? 'New'); ?>">
        </div>
        <div class="quo-fld">
            <label>Entry by</label>
            <input readonly value="<?php echo e($Header->UserName ?? session('UserEntry')); ?>">
        </div>
    </div>
    <div style="margin-top:.625rem">
        <div class="quo-fld">
            <label>Remarks 备注</label>
            <textarea id="remarksInput"
                      <?php echo e($mode !== 'create' && $mode !== 'edit' ? 'readonly' : ''); ?>

                      placeholder="Optional remarks..."><?php echo e($Header->Remarks); ?></textarea>
        </div>
    </div>
</div>


<div class="quo-tbl-outer">
    <div class="quo-tbl-scroll">
        <table class="quo-tbl">
            <thead>
                <tr>
                    <th style="width:36px">No.</th>
                    <th style="width:54px">Photo PI<br><span style="font-size:9px;opacity:.7">购买图片</span></th>
                    <th style="width:64px">Photo supplier<br><span style="font-size:9px;opacity:.7">供应商图片</span></th>
                    <th class="th-l" style="min-width:120px">Product name<br><span style="font-size:9px;opacity:.7">英文名称</span></th>
                    <th class="th-l" style="min-width:120px">Chinese name<br><span style="font-size:9px;opacity:.7">中文名称</span></th>
                    <th style="min-width:68px">Qty<br><span style="font-size:9px;opacity:.7">数量</span></th>
                    <th style="min-width:68px">UOM<br><span style="font-size:9px;opacity:.7">单位</span></th>
                    <th style="min-width:78px">Currency<br><span style="font-size:9px;opacity:.7">货币</span></th>
                    <th style="min-width:90px">Price<br><span style="font-size:9px;opacity:.7">单价</span></th>
                    <th class="th-l" style="min-width:130px">Supplier<br><span style="font-size:9px;opacity:.7">供应商</span></th>
                    <th class="th-l" style="min-width:110px">Note<br><span style="font-size:9px;opacity:.7">备注</span></th>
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
                    data-link-ord="<?php echo e($item->OrdRFQ); ?>"
                    
                    >

                    
                    <td><span class="item-no-badge"><?php echo e($loop->iteration); ?></span></td>

                    
                    <td>
                        <?php if($item->PhotoPI): ?>
                            <img class="photo-thumb"
                                 src="<?php echo e(asset('upload/PurchaseInquiry/Photo/' . $item->PhotoPI)); ?>"
                                 onclick="openLb(this.src)"
                                 onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                        <?php else: ?>
                            <div class="no-photo">No<br>Photo</div>
                        <?php endif; ?>
                    </td>

                    
                    <td>
                        <?php $__empty_1 = true; $__currentLoopData = $chinesePhotos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <img class="photo-thumb"
                                 src="<?php echo e(asset('upload/SupplierOffer/Photo/' . $photo)); ?>"
                                 onclick="openLb(this.src)"
                                 onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="no-photo">No<br>Photo</div>
                        <?php endif; ?>
                    </td>

                    <td class="td-l">
                        <input class="tbl-inp item-product" readonly
                               value="<?php echo e($item->Product); ?>">
                    </td>
                    <td class="td-l">
                        <input class="tbl-inp item-chinese" readonly
                               value="<?php echo e($item->ProductChinese); ?>">
                    </td>
                    <td>
                        
                        <input type="number" style="text-align:center" class="tbl-inp item-qty" data-ord="<?php echo e($loop->iteration); ?>" value="<?php echo e($item->Qty); ?>" readonly>
                    </td>
                    <td>
                        
                        <select class="tbl-sel item-uom" data-ord="<?php echo e($loop->iteration); ?>" disabled>
                            <?php $__currentLoopData = $listuom; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($uom->SW); ?>"
                                <?php echo e($uom->SW === $item->UnitSW ? 'selected' : ''); ?>>
                                <?php echo e($uom->SW); ?>

                            </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </td>
                    <td>
                        
                        <select class="tbl-sel item-currency" data-ord="<?php echo e($loop->iteration); ?>" disabled>
                            <?php $__currentLoopData = $listcurrency; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cur): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cur->SW); ?>"
                                <?php echo e($cur->SW === $item->CurrencySW ? 'selected' : ''); ?>>
                                <?php echo e($cur->SW); ?>

                            </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </td>
                    <td>
                        <input type="number" style="text-align:right"
                               class="tbl-inp item-price"
                               data-ord="<?php echo e($loop->iteration); ?>"
                               value="<?php echo e($item->Price); ?>"
                               <?php echo e($mode === 'sent' ? 'readonly' : ''); ?>>
                    </td>
                    <td class="td-l">
                        <input class="tbl-inp item-supplier"
                               data-ord="<?php echo e($loop->iteration); ?>"
                               value="<?php echo e($item->Supplier); ?>"
                               <?php echo e($mode === 'sent' ? 'readonly' : ''); ?>>
                    </td>
                    <td class="td-l">
                        <input class="tbl-inp item-note"
                               data-ord="<?php echo e($loop->iteration); ?>"
                               value="<?php echo e($item->Note ?? ''); ?>"
                               <?php echo e($mode === 'sent' ? 'readonly' : ''); ?>

                               placeholder="Optional...">
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>


<div class="quo-action-bar">
    <div style="font-size:.8rem;color:black;">
        <?php if($mode === 'sent'): ?>
            <span style="color:#28c76f;">
                <i class="fa-solid fa-circle-check fa-sm"></i> Quotation sudah dikirim
            </span>
        <?php elseif($mode === 'view'): ?>
            <span class="badge-draft">Draft</span>
            &nbsp; Pencet <strong>Edit</strong> untuk mengubah data
        <?php else: ?>
            <span style="color:#7367f0;">
                <i class="fa-solid fa-circle-info fa-xs"></i>
                <?php echo e($countItems); ?> item · isi data lalu simpan
            </span>
        <?php endif; ?>
    </div>
    <div style="font-size:.75rem;color:black;">
        Ref RFQ: <strong style="color:#2c2738;"><?php echo e($Header->CodeRFQ); ?></strong>
        &nbsp;·&nbsp; <?php echo e($countItems); ?> items
    </div>
</div>

</div>


<div id="lbOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.88);
     z-index:9999;align-items:center;justify-content:center;" onclick="closeLb()">
    <span style="position:absolute;top:16px;right:20px;color:#fff;font-size:30px;cursor:pointer;">&times;</span>
    <img id="lbImg" src="" style="max-width:92vw;max-height:88vh;border-radius:8px;object-fit:contain;">
</div>


<div class="modal fade" id="quoModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:10px;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-6" id="quoModalTitle">Konfirmasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-2" style="font-size:.8rem;" id="quoModalDesc"></p>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                            <tr><th>No</th><th>Product</th><th>Supplier</th>
                                <th>Cur</th><th class="text-end">Qty</th>
                                <th class="text-end">Price</th></tr>
                        </thead>
                        <tbody id="quoModalBody"></tbody>
                    </table>
                </div>
                <div id="emailSection" style="display:none;"></div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark fa-sm"></i>&nbsp; Batal
                </button>
                <button class="btn btn-primary btn-sm" id="quoModalAction">&nbsp; Konfirmasi</button>
            </div>
        </div>
    </div>
</div>

<script>
const ID_RFQ       = <?php echo e($Header->idRFQ); ?>;
const ID_QUOTATION = <?php echo e($Header->idQuotation ?? 'null'); ?>;
const INIT_MODE    = '<?php echo e($mode); ?>';
let   currentMode  = INIT_MODE;


// ── Kumpulkan data items dari DOM ──────────────────────────────
function collectItems() {
    const rows = [];
    document.querySelectorAll('tbody tr[data-ordinal]').forEach(tr => {
        const ord = tr.dataset.ordinal;

        rows.push({
            ordinal         : parseInt(ord),
            product         : tr.querySelector('.item-product')?.value  ?? '',
            product_chinese : tr.querySelector('.item-chinese')?.value  ?? '',
            qty             : parseFloat(tr.querySelector('.item-qty')?.value   ?? 0),
            uom             : tr.querySelector('.item-uom')?.value      ?? '',
            currency        : tr.querySelector('.item-currency')?.value ?? '',
            price           : parseFloat(tr.querySelector('.item-price')?.value  ?? 0),
            supplier        : tr.querySelector('.item-supplier')?.value ?? '',
            note            : tr.querySelector('.item-note')?.value     ?? '',
            // link fields disimpan di data attribute
            link_id         : parseInt(tr.dataset.linkId   ?? 0),
            link_ord        : parseInt(tr.dataset.linkOrd  ?? 0),
            // link_detail     : parseInt(tr.dataset.linkDetail ?? 0),
        });
    });
    return rows;
}

// ── Build payload ──────────────────────────────────────────────
function buildPayload() {
    return {
        id_rfq    : ID_RFQ,
        trans_date: document.getElementById('transDate')?.value ?? '',
        remarks   : document.getElementById('remarksInput')?.value ?? '',
        items     : collectItems(),
    };
}

// ── Mode management ───────────────────────────────────────────
function setFormDisabled(disabled) {
    // document.querySelectorAll('.item-qty, .item-price, .item-supplier, .item-note')
    document.querySelectorAll('.item-price, .item-supplier, .item-note')
        .forEach(el => {
            el.disabled = disabled;
            el.readOnly = disabled;
        });
    // document.querySelectorAll('.item-uom, .item-currency')
    //     .forEach(el => el.disabled = disabled);
    const td = document.getElementById('transDate');
    const rm = document.getElementById('remarksInput');
    if (td) td.readOnly = disabled;
    if (rm) rm.readOnly = disabled;
}

function enterEditMode() {
    currentMode = 'edit';
    
    setFormDisabled(false);
    document.getElementById('btnEdit')?.classList.add('d-none');
    document.getElementById('btnSubmit')?.classList.add('d-none');
    document.getElementById('btnPrint')?.classList.add('d-none');
    document.getElementById('btnCancelEdit')?.classList.remove('d-none');
    document.getElementById('btnUpdate')?.classList.remove('d-none');
}

function cancelEditMode() {
    currentMode = 'view';
    setFormDisabled(true);
    document.getElementById('btnEdit')?.classList.remove('d-none');
    document.getElementById('btnSubmit')?.classList.remove('d-none');
    document.getElementById('btnPrint')?.classList.remove('d-none');
    document.getElementById('btnCancelEdit')?.classList.add('d-none');
    document.getElementById('btnUpdate')?.classList.add('d-none');
}

// Init
if (currentMode === 'view' || currentMode === 'sent') {
    setFormDisabled(true);
}

// ── Modal konfirmasi ──────────────────────────────────────────
function openConfirmModal(mode) {
    const cfg = {
        save  : { title:'Simpan Draft Quotation', desc:'Data berikut akan disimpan:', btn:' Simpan Draft', icon:'fa-floppy-disk', fn: doSave },
        update: { title:'Update Quotation',       desc:'Data akan diperbarui:',       btn:'Update',       icon:'fa-floppy-disk', fn: doSave },
        submit: { title:'Submit & Kirim Quotation',desc:'Quotation dikirim ke buyer:',btn:'Kirim',        icon:'fa-paper-plane', fn: doSubmit },
    };
    const c = cfg[mode];
    document.getElementById('quoModalTitle').textContent = c.title;
    document.getElementById('quoModalDesc').textContent  = c.desc;
    const btn = document.getElementById('quoModalAction');
    btn.innerHTML = `<i class="fa-solid ${c.icon} fa-sm"></i>&nbsp; ${c.btn}`;
    btn.onclick   = c.fn;

    const tbody = document.getElementById('quoModalBody');
    tbody.innerHTML = '';
    collectItems().forEach((item, i) => {
        tbody.innerHTML += `<tr>
            <td>${i+1}</td>
            <td><div style="font-weight:500;">${item.product}</div>
                <div style="font-size:.75rem;color:#aaa;">${item.product_chinese}</div></td>
            <td>${item.supplier}</td>
            <td>${item.currency}</td>
            <td class="text-end">${parseFloat(item.qty).toLocaleString('id-ID',{minimumFractionDigits:2})}<br>${item.uom}</td>
            <td class="text-end fw-bold">${parseFloat(item.price).toLocaleString('en-US',{minimumFractionDigits:2})}</td>
        </tr>`;
    });

    const emailSec = document.getElementById('emailSection');
    if (mode === 'submit') {
        emailSec.style.display = 'block';
        emailSec.innerHTML = `
            <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid #dbdade;">
                <label style="font-size:.72rem;font-weight:700;color:black;
                       text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px;">
                    <i class="fa-solid fa-envelope fa-xs" style="color:#7367f0;margin-right:4px;"></i>
                    Kirim email ke buyer
                </label>
                <input type="text" id="quoEmailTo" class="form-control form-control-sm"
                    placeholder="email1@buyer.com, email2@buyer.com"
                    style="font-size:.8125rem;">
                <div style="font-size:.72rem;color:black;margin-top:4px;">
                    <i class="fa-solid fa-circle-info fa-xs"></i>
                    Pisah koma untuk beberapa email. Kosongkan untuk tidak kirim email.
                </div>
            </div>`;
    } else {
        emailSec.style.display = 'none';
        emailSec.innerHTML = '';
    }

    new bootstrap.Modal(document.getElementById('quoModal')).show();
}

// ── AJAX: Simpan / Update ─────────────────────────────────────
function doSave() {
    
    $.ajax({
        type       : 'POST',
        url        : '/Buying/Quotation/save',
        contentType: 'application/json',
        data       : JSON.stringify(buildPayload()),
        headers    : { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        beforeSend : () => showBlockUI(),
        success(res) {
            hideBlockUI();
            bootstrap.Modal.getInstance(document.getElementById('quoModal'))?.hide();
            Swal.fire({
                icon : res.success ? 'success' : 'error',
                title: res.success ? 'Berhasil!' : 'Gagal',
                text : res.message
            }).then(() => { if (res.success) location.reload(); });
        },
        error(xhr) {
            hideBlockUI();
            Swal.fire({ icon:'error', title:'Error', text: xhr?.responseJSON?.message ?? 'Server error' });
        }
    });
}

// ── AJAX: Submit ──────────────────────────────────────────────
function doSubmit() {
    const emailRaw = document.getElementById('quoEmailTo')?.value?.trim() ?? '';
    $.ajax({
        type       : 'POST',
        url        : '/Buying/Quotation/submit',
        contentType: 'application/json',
        data       : JSON.stringify({ id_quotation: ID_QUOTATION, emails: emailRaw }),
        headers    : { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        beforeSend : () => showBlockUI(),
        success(res) {
            hideBlockUI();
            bootstrap.Modal.getInstance(document.getElementById('quoModal'))?.hide();
            Swal.fire({
                icon : res.success ? 'success' : 'error',
                title: res.success ? 'Quotation Dikirim!' : 'Gagal',
                text : res.message
            }).then(() => { if (res.success) location.reload(); });
        },
        error(xhr) {
            hideBlockUI();
            Swal.fire({ icon:'error', title:'Error', text: xhr?.responseJSON?.message ?? 'Server error' });
        }
    });
}

// ── Lightbox ──────────────────────────────────────────────────
function openLb(src) {
    document.getElementById('lbImg').src = src;
    document.getElementById('lbOverlay').style.display = 'flex';
}
function closeLb() { document.getElementById('lbOverlay').style.display = 'none'; }
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLb(); });
</script><?php /**PATH /var/www/lestari_buying/resources/views/Buying/Quotation/show.blade.php ENDPATH**/ ?>