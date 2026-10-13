<style>
    .trqf-wrap { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }
    .trqf-ph { display:flex;align-items:center;justify-content:space-between;padding:.625rem 1.25rem;background:#fff;border-bottom:1px solid #dbdade;flex-wrap:wrap;gap:.5rem; }
    .trqf-ph-left { display:flex;align-items:center;gap:.5rem;flex-wrap:wrap; }
    .btn-vx { display:inline-flex;align-items:center;gap:.375rem;padding:.4rem .875rem;border-radius:6px;font-size:.8125rem;font-weight:600;cursor:pointer;border:none;white-space:nowrap;transition:background .15s; }
    .btn-vx-out { background:transparent;color:black;border:1px solid #dbdade;border-radius:6px;padding:.4rem .875rem;font-size:.8125rem;font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;white-space:nowrap;transition:all .15s;text-decoration:none; }
    .btn-vx-out:hover { border-color:#7367f0;color:#7367f0; }
    .btn-vx-save   { background:#28c76f;color:#fff; }
    .btn-vx-save:hover { background:#22a85f; }
    .btn-vx-update { background:#ff9f43;color:#fff; }
    .btn-vx-submit { background:#7367f0;color:#fff; }
    .btn-vx-submit:hover { background:#5e50ee;box-shadow:0 4px 12px rgba(115,103,240,.35); }
    .btn-vx-add { background:#7367f0;color:#fff; }
    .btn-vx-add:hover { background:#5e50ee; }

    .trqf-doc { background:#fff;border-bottom:1px solid #dbdade;padding:.875rem 1.25rem; }
    .trqf-grid { display:grid;grid-template-columns:repeat(6,1fr);gap:.625rem; }
    .trqf-fld label { display:block;font-size:.67rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px; }
    .trqf-fld input,.trqf-fld select,.trqf-fld textarea { width:100%;padding:.3rem .6rem;font-size:.8rem;border:1px solid #dbdade;border-radius:6px;color:#2c2738;background:#fff; }
    .trqf-fld input[readonly],.trqf-fld textarea[readonly] { background:#f8f7fa;color:black; }
    .trqf-fld input:focus,.trqf-fld select:focus,.trqf-fld textarea:focus { outline:none;border-color:#7367f0;box-shadow:0 0 0 2px rgba(115,103,240,.12); }
    .trqf-fld textarea { resize:vertical;min-height:52px; }

    .trqf-section-title { font-size:.7rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;padding:.75rem 1.25rem .375rem;border-top:1px solid #dbdade;display:flex;align-items:center;justify-content:space-between;gap:.5rem;flex-wrap:wrap; }
    .trqf-tbl-outer { margin:.875rem 1.25rem;border:1px solid #dbdade;border-radius:10px;overflow:hidden; }
    .trqf-tbl-scroll { overflow-x:auto; }
    .trqf-tbl { width:100%;border-collapse:collapse;font-size:.8rem;min-width:1150px; }
    .trqf-tbl thead tr { background:linear-gradient(90deg,#f3f1ff,#faf9ff);border-bottom:2px solid #e5e1fd; }
    .trqf-tbl thead th { padding:.5rem .75rem;font-size:.67rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap;text-align:center; }
    .trqf-tbl thead th.th-l { text-align:left; }
    .trqf-tbl tbody tr { border-bottom:1px solid #dbdade; }
    .trqf-tbl tbody tr:last-child { border-bottom:none; }
    .trqf-tbl tbody tr:hover { background:#faf9ff; }
    .trqf-tbl tbody td { padding:.45rem .6rem;vertical-align:middle;text-align:center; }
    .tbl-inp { width:100%;padding:.3rem .5rem;font-size:.8rem;border:1px solid #dbdade;border-radius:6px;color:#2c2738;background:#fff; }
    .tbl-inp:focus,.tbl-sel:focus { outline:none;border-color:#7367f0;box-shadow:0 0 0 2px rgba(115,103,240,.12); }
    .tbl-inp[readonly],.tbl-inp:disabled,.tbl-sel:disabled { background:#f8f7fa;color:black;cursor:not-allowed; }
    .tbl-sel { width:100%;padding:.3rem .4rem;font-size:.8rem;border:1px solid #dbdade;border-radius:6px;color:#2c2738;background:#fff; }
    .item-no-badge { width:24px;height:24px;background:#7367f0;color:#fff;border-radius:50%;font-size:11px;font-weight:700;display:inline-flex;align-items:center;justify-content:center; }
    .btn-del-row { background:#fef2f2;color:#dc2626;border:1px solid #fecaca;border-radius:6px;width:28px;height:28px;cursor:pointer;font-size:12px;display:inline-flex;align-items:center;justify-content:center; }
    .btn-del-row:hover { background:#dc2626;color:#fff; }

    .lang-chip { display:inline-block;font-size:.66rem;font-weight:700;padding:1px 7px;border-radius:4px;white-space:nowrap; }
    .lang-en { background:#dbeafe;color:#1e40af; }
    .lang-zh { background:#fee2e2;color:#b91c1c; }
    .lang-both { background:#e6f7ee;color:#1f9254; }

    .trqf-action-bar { margin:.5rem 1.25rem 1.25rem;padding:.75rem 1.25rem;background:#fff;border:1px solid #dbdade;border-radius:10px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem; }
    .badge-draft { background:#fff0e0;color:#854F0B;padding:2px 10px;border-radius:20px;font-size:.72rem;font-weight:600; }
    .badge-sent  { background:#d4f4e2;color:#1a6b3c;padding:2px 10px;border-radius:20px;font-size:.72rem;font-weight:600; }
    .trqf-empty { text-align:center;padding:2.25rem 1rem;color:#a8aaae;font-size:.82rem; }
    .trqf-empty i { font-size:2rem;display:block;margin-bottom:.5rem; }
    .trqf-add-bar { margin:-.375rem 1.25rem .5rem;display:flex; }

    @media (max-width:640px) {
        .trqf-grid { grid-template-columns:1fr 1fr; }
        .trqf-tbl-outer,.trqf-action-bar,.trqf-add-bar { margin-left:.875rem;margin-right:.875rem; }
        .trqf-ph,.trqf-doc { padding-left:.875rem;padding-right:.875rem; }
    }
</style>

<div class="card trqf-wrap">


<div class="trqf-ph">
    <div class="trqf-ph-left">
        <button class="btn-vx-out" onclick="klikBack()">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            <span class="d-none d-sm-inline"><?php echo e(__('labels.back')); ?></span>
        </button>

        <?php if($Header->idTRQ): ?>
        <a href="/Buying/TechnicianRequest/print?id_trq=<?php echo e($Header->idTRQ); ?>"
           target="_blank" class="btn-vx-out" id="btnTrqPrint">
            <i class="fa-solid fa-print fa-sm"></i>
            <span class="d-none d-sm-inline"><?php echo e(__('labels.print')); ?></span>
        </a>
        <?php endif; ?>

        <a href="/Buying/PurchaseOrder?open=<?php echo e($Header->LinkPO); ?>" class="btn-vx-out">
            <i class="fa-solid fa-file-lines fa-sm"></i>
            <span class="d-none d-sm-inline"><?php echo e(__('labels.open_source_po')); ?></span>
        </a>

        
        <?php if($mode === 'create'): ?>
            <button class="btn-vx btn-vx-save" id="btnTrqSave" onclick="openTrqConfirm('save')">
                <i class="fa-solid fa-floppy-disk fa-sm"></i> <?php echo e(__('labels.save_draft')); ?>

            </button>
        <?php endif; ?>

        
        <?php if($mode === 'draft'): ?>
            <button class="btn-vx-out" id="btnTrqEdit" onclick="enterTrqEdit()">
                <i class="fa-solid fa-pen fa-sm"></i> <?php echo e(__('labels.edit')); ?>

            </button>
            <button class="btn-vx-out d-none" id="btnTrqCancel" onclick="cancelTrqEdit()">
                <i class="fa-solid fa-xmark fa-sm"></i> <?php echo e(__('labels.cancel')); ?>

            </button>
            <button class="btn-vx btn-vx-update d-none" id="btnTrqUpdate" onclick="openTrqConfirm('save')">
                <i class="fa-solid fa-floppy-disk fa-sm"></i> <?php echo e(__('labels.update')); ?>

            </button>
        <?php endif; ?>
    </div>

    <div>
        
        <?php if($mode === 'draft'): ?>
            <button class="btn-vx btn-vx-submit" id="btnTrqSubmit" onclick="openTrqConfirm('submit')">
                <i class="fa-solid fa-paper-plane fa-sm"></i>
                <span class="d-none d-sm-inline"><?php echo e(__('labels.submit_technician_request')); ?></span>
                <span class="d-sm-none"><?php echo e(__('labels.submit')); ?></span>
            </button>
        <?php elseif(($Header->Status ?? '') === 'Submitted'): ?>
            <span class="badge-sent">
                <i class="fa-solid fa-circle-check fa-xs"></i> <?php echo e(__('labels.badge_submitted')); ?>

            </span>
        <?php endif; ?>
    </div>
</div>


<div class="trqf-doc">
    <div class="trqf-grid">
        <div class="trqf-fld">
            <label><?php echo e(__('labels.technician_request_code')); ?></label>
            <input readonly value="<?php echo e($Header->SW ?? __('labels.badge_new')); ?>">
        </div>
        <div class="trqf-fld">
            <label><?php echo e(__('labels.code_po')); ?></label>
            <input readonly value="<?php echo e($Header->CodePO ?? ''); ?>">
        </div>
        <div class="trqf-fld">
            <label><?php echo e(__('labels.transdate')); ?></label>
            <input type="date" id="trqTransDate" value="<?php echo e($Header->TransDate); ?>"
                   <?php echo e($mode === 'view' ? 'readonly' : ''); ?>>
        </div>
        <div class="trqf-fld">
            <label><?php echo e(__('labels.supplier')); ?></label>
            <input readonly value="<?php echo e($Header->Supplier); ?>">
        </div>
        <div class="trqf-fld">
            <label><?php echo e(__('labels.status')); ?></label>
            <input readonly value="<?php echo e(($Header->Status ?? '') === 'Submitted' ? __('labels.badge_submitted') : (($Header->Status ?? '') === 'Draft' ? __('labels.badge_draft') : __('labels.badge_new'))); ?>">
        </div>
        <div class="trqf-fld">
            <label><?php echo e(__('labels.entry_by')); ?></label>
            <input readonly value="<?php echo e($Header->UserName ?? session('UserEntry')); ?>">
        </div>
    </div>

    <div style="margin-top:.625rem">
        <div class="trqf-fld">
            <label><?php echo e(__('labels.remarks')); ?></label>
            <textarea id="trqRemarks" <?php echo e($mode === 'view' ? 'readonly' : ''); ?>

                      placeholder="<?php echo e(__('labels.ph_optional')); ?>"><?php echo e($Header->Remarks); ?></textarea>
        </div>
    </div>
</div>


<div class="trqf-section-title">
    <span><?php echo e(__('labels.technician_list')); ?> · <span id="trqCountLabel"><?php echo e($countItems); ?></span> <?php echo e(__('labels.rows')); ?></span>
    <span style="font-weight:500;text-transform:none;letter-spacing:0;color:#a8aaae;font-size:.72rem;">
        <i class="fa-solid fa-circle-info fa-xs"></i> <?php echo e(__('labels.technician_machine_from_po')); ?>

    </span>
</div>

<div class="trqf-tbl-outer">
    <div class="trqf-tbl-scroll">
        <table class="trqf-tbl">
            <thead>
                <tr>
                    <th style="width:36px"><?php echo e(__('labels.no')); ?></th>
                    <th class="th-l" style="min-width:150px"><?php echo e(__('labels.technician_name')); ?></th>
                    <th class="th-l" style="min-width:130px"><?php echo e(__('labels.technician_type')); ?></th>
                    <th class="th-l" style="min-width:190px"><?php echo e(__('labels.machine')); ?></th>
                    <th style="min-width:95px"><?php echo e(__('labels.experience_years')); ?></th>
                    <th style="min-width:110px"><?php echo e(__('labels.language')); ?></th>
                    <th style="min-width:130px"><?php echo e(__('labels.est_arrival')); ?></th>
                    <th style="min-width:105px"><?php echo e(__('labels.est_duration')); ?></th>
                    <th class="th-l" style="min-width:120px"><?php echo e(__('labels.note')); ?></th>
                    <th style="width:44px"></th>
                </tr>
            </thead>
            <tbody id="trqBody"></tbody>
        </table>
    </div>
</div>

<div class="trqf-empty" id="trqEmpty" style="<?php echo e($countItems > 0 ? 'display:none;' : ''); ?>">
    <i class="fa-solid fa-user-gear"></i>
    <?php echo e(__('messages.trq_no_technician')); ?>

    <?php if($mode !== 'view'): ?><strong><?php echo e(__('labels.click_add_technician')); ?></strong><?php endif; ?>
</div>


<?php if($mode !== 'view'): ?>
<div class="trqf-add-bar" id="trqAddBar">
    <button class="btn-vx btn-vx-add" id="btnAddTech" type="button" onclick="addTechRow()">
        <i class="fa-solid fa-user-plus fa-sm"></i> <?php echo e(__('labels.add_technician')); ?>

    </button>
</div>
<?php endif; ?>


<div class="trqf-action-bar">
    <div style="font-size:.8rem;color:black;">
        <?php if($mode === 'view' && ($Header->Status ?? '') === 'Submitted'): ?>
            <span style="color:#28c76f;"><i class="fa-solid fa-circle-check fa-sm"></i> <?php echo e(__('labels.trq_has_been_sent')); ?></span>
        <?php elseif($mode === 'view'): ?>
            <span style="color:#a8aaae;"><i class="fa-solid fa-eye fa-xs"></i> <?php echo e(__('labels.view_only')); ?></span>
        <?php elseif($mode === 'draft'): ?>
            <span class="badge-draft"><?php echo e(__('labels.badge_draft')); ?></span>
            &nbsp; <?php echo e(__('labels.trq_draft_hint')); ?>

        <?php else: ?>
            <span style="color:#7367f0;"><i class="fa-solid fa-circle-info fa-xs"></i> <?php echo e(__('labels.trq_create_hint')); ?></span>
        <?php endif; ?>
    </div>
    <div style="font-size:.75rem;color:black;">
        <?php echo e(__('labels.total_technician')); ?>: <strong id="trqCountFooter" style="color:#2c2738;"><?php echo e($countItems); ?></strong>
    </div>
</div>

</div>


<div class="modal fade" id="trqModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:10px;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-6" id="trqModalTitle"><?php echo e(__('messages.confirmation')); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-2" style="font-size:.8rem;" id="trqModalDesc"></p>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                            <tr>
                                <th><?php echo e(__('labels.no')); ?></th>
                                <th><?php echo e(__('labels.technician_name')); ?></th>
                                <th><?php echo e(__('labels.technician_type')); ?></th>
                                <th><?php echo e(__('labels.machine')); ?></th>
                                <th class="text-end"><?php echo e(__('labels.experience_years')); ?></th>
                                <th><?php echo e(__('labels.language')); ?></th>
                                <th><?php echo e(__('labels.est_arrival')); ?></th>
                                <th class="text-end"><?php echo e(__('labels.est_duration')); ?></th>
                            </tr>
                        </thead>
                        <tbody id="trqModalBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark fa-sm"></i>&nbsp; <?php echo e(__('labels.cancel')); ?>

                </button>
                <button class="btn btn-primary btn-sm" id="trqModalAction">&nbsp; <?php echo e(__('labels.confirm')); ?></button>
            </div>
        </div>
    </div>
</div>

<script>
    // pakai 'var': script ini di-inject ulang tiap kali form dimuat via AJAX.
    var ID_TRQ    = <?php echo e($Header->idTRQ ?? 'null'); ?>;
    var LINK_PO   = <?php echo e($Header->LinkPO ?? 'null'); ?>;
    var TRQ_MODE  = '<?php echo e($mode); ?>';
    // TRQ_LOCKED dipakai saat MERENDER baris (view = tanpa tombol hapus & selalu readonly).
    // Draft dirender editable lalu dikunci lewat setTrqFormDisabled(true) sampai tekan Edit.
    var TRQ_LOCKED = (TRQ_MODE === 'view');
    var currentTrqMode = TRQ_MODE;

    // Mesin dari item PO (dropdown "untuk mesin apa")
    var MACHINES = <?php echo json_encode($machines, 15, 512) ?>;
    // Baris teknisi yang sudah tersimpan
    var TECH_ROWS = <?php echo json_encode($items, 15, 512) ?>;

    var LANG_OPTS = [
        { v:'EN',   t:<?php echo json_encode(__('labels.lang_english'), 15, 512) ?> },
        { v:'ZH',   t:<?php echo json_encode(__('labels.lang_mandarin'), 15, 512) ?> },
        { v:'BOTH', t:<?php echo json_encode(__('labels.lang_both'), 15, 512) ?> },
    ];

    function trqEsc(s) {
        return String(s ?? '').replace(/"/g, '&quot;').replace(/</g, '&lt;');
    }

    function machineOptions(selectedOrd) {
        var html = '<option value="">— ' + <?php echo json_encode(__('labels.select'), 15, 512) ?> + ' —</option>';
        MACHINES.forEach(function (m) {
            var label = m.Product + (m.ProductChinese ? ' / ' + m.ProductChinese : '');
            html += '<option value="' + m.Ordinal + '" ' +
                    (String(m.Ordinal) === String(selectedOrd) ? 'selected' : '') + '>' +
                    trqEsc(label) + '</option>';
        });
        return html;
    }

    function langOptions(selected) {
        return LANG_OPTS.map(function (o) {
            return '<option value="' + o.v + '" ' + (o.v === (selected || 'EN') ? 'selected' : '') + '>' + o.t + '</option>';
        }).join('');
    }

    // ── Tambah satu baris teknisi ─────────────────────────────────
    function addTechRow(data) {
        var d  = data || {};
        var ro = TRQ_LOCKED ? 'readonly' : '';
        var ds = TRQ_LOCKED ? 'disabled' : '';

        var tr = document.createElement('tr');
        tr.innerHTML = `
            <td><span class="item-no-badge">0</span></td>
            <td class="td-l"><input class="tbl-inp tech-name" ${ro}
                     value="${trqEsc(d.TechnicianName)}" placeholder="${<?php echo json_encode(__('labels.ph_technician_name'), 15, 512) ?>}"></td>
            <td class="td-l"><input class="tbl-inp tech-type" ${ro}
                     value="${trqEsc(d.TechnicianType)}" placeholder="${<?php echo json_encode(__('labels.ph_technician_type'), 15, 512) ?>}"></td>
            <td class="td-l"><select class="tbl-sel tech-machine" ${ds}>${machineOptions(d.LinkOrd)}</select></td>
            <td><input type="number" min="0" style="text-align:center" class="tbl-inp tech-exp" ${ro}
                     value="${d.Experience ?? ''}" placeholder="0"></td>
            <td><select class="tbl-sel tech-lang" ${ds}>${langOptions(d.Language)}</select></td>
            <td><input type="date" class="tbl-inp tech-eta" ${ro} value="${d.EstArrival ?? ''}"></td>
            <td><input type="number" min="1" style="text-align:center" class="tbl-inp tech-dur" ${ro}
                     value="${d.EstDuration ?? ''}" placeholder="0"></td>
            <td class="td-l"><input class="tbl-inp tech-note" ${ro}
                     value="${trqEsc(d.Note)}" placeholder="${<?php echo json_encode(__('labels.ph_optional'), 15, 512) ?>}"></td>
            <td>${TRQ_LOCKED ? '' : '<button type="button" class="btn-del-row" onclick="removeTechRow(this)"><i class="fa-solid fa-trash"></i></button>'}</td>
        `;
        document.getElementById('trqBody').appendChild(tr);
        renumberTechRows();
    }

    function removeTechRow(btn) {
        btn.closest('tr')?.remove();
        renumberTechRows();
    }

    function renumberTechRows() {
        var rows = document.querySelectorAll('#trqBody tr');
        rows.forEach(function (tr, i) {
            var badge = tr.querySelector('.item-no-badge');
            if (badge) badge.textContent = i + 1;
        });
        document.getElementById('trqCountLabel').textContent  = rows.length;
        document.getElementById('trqCountFooter').textContent = rows.length;
        document.getElementById('trqEmpty').style.display     = rows.length > 0 ? 'none' : '';
    }

    // ── Kumpulkan baris dari DOM ──────────────────────────────────
    function collectTechRows() {
        var rows = [];
        document.querySelectorAll('#trqBody tr').forEach(function (tr) {
            var machineSel = tr.querySelector('.tech-machine');
            rows.push({
                technician_name : tr.querySelector('.tech-name')?.value.trim()  ?? '',
                technician_type : tr.querySelector('.tech-type')?.value.trim()  ?? '',
                machine_ord     : machineSel?.value ?? '',
                machine_label   : machineSel?.selectedOptions[0]?.text ?? '',
                experience      : tr.querySelector('.tech-exp')?.value  ?? '',
                language        : tr.querySelector('.tech-lang')?.value ?? 'EN',
                est_arrival     : tr.querySelector('.tech-eta')?.value  ?? '',
                est_duration    : tr.querySelector('.tech-dur')?.value  ?? '',
                note            : tr.querySelector('.tech-note')?.value ?? '',
            });
        });
        return rows;
    }

    function buildTrqPayload() {
        return {
            id_trq     : ID_TRQ,
            link_po    : LINK_PO,
            trans_date : document.getElementById('trqTransDate')?.value ?? '',
            remarks    : document.getElementById('trqRemarks')?.value   ?? '',
            items      : collectTechRows(),
        };
    }

    // ── Modal konfirmasi ──────────────────────────────────────────
    function openTrqConfirm(mode) {
        var items = collectTechRows();
        if (items.length === 0) {
            Swal.fire({ icon:'warning', title:<?php echo json_encode(__('messages.title_warning'), 15, 512) ?>, text:<?php echo json_encode(__('messages.trq_no_technician'), 15, 512) ?> });
            return;
        }

        var cfg = {
            save  : { title:<?php echo json_encode(__('labels.save_technician_request'), 15, 512) ?>,   desc:<?php echo json_encode(__('messages.trq_confirm_save'), 15, 512) ?>,   btn:(ID_TRQ ? <?php echo json_encode(__('labels.update'), 15, 512) ?> : <?php echo json_encode(__('labels.save_draft'), 15, 512) ?>), icon:'fa-floppy-disk', fn:doTrqSave },
            submit: { title:<?php echo json_encode(__('labels.submit_technician_request'), 15, 512) ?>, desc:<?php echo json_encode(__('messages.trq_confirm_submit'), 15, 512) ?>, btn:<?php echo json_encode(__('labels.submit'), 15, 512) ?>,     icon:'fa-paper-plane', fn:doTrqSubmit },
        }[mode];

        document.getElementById('trqModalTitle').textContent = cfg.title;
        document.getElementById('trqModalDesc').textContent  = cfg.desc;
        var btn = document.getElementById('trqModalAction');
        btn.innerHTML = `<i class="fa-solid ${cfg.icon} fa-sm"></i>&nbsp; ${cfg.btn}`;
        btn.onclick   = cfg.fn;

        var langText = { EN:<?php echo json_encode(__('labels.lang_english'), 15, 512) ?>, ZH:<?php echo json_encode(__('labels.lang_mandarin'), 15, 512) ?>, BOTH:<?php echo json_encode(__('labels.lang_both'), 15, 512) ?> };
        var tbody = document.getElementById('trqModalBody');
        tbody.innerHTML = '';
        items.forEach(function (it, i) {
            tbody.innerHTML += `<tr>
                <td>${i + 1}</td>
                <td>${trqEsc(it.technician_name) || '-'}</td>
                <td>${trqEsc(it.technician_type) || '-'}</td>
                <td>${trqEsc(it.machine_label) || '-'}</td>
                <td class="text-end">${it.experience === '' ? '-' : it.experience}</td>
                <td>${langText[it.language] ?? it.language}</td>
                <td>${it.est_arrival || '-'}</td>
                <td class="text-end">${it.est_duration === '' ? '-' : it.est_duration}</td>
            </tr>`;
        });

        new bootstrap.Modal(document.getElementById('trqModal')).show();
    }

    // ── AJAX ──────────────────────────────────────────────────────
    function trqSend(url, okTitle) {
        $.ajax({
            type: 'POST', url: url,
            contentType: 'application/json',
            data: JSON.stringify(buildTrqPayload()),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            beforeSend: () => showBlockUI(),
            success(res) {
                hideBlockUI();
                bootstrap.Modal.getInstance(document.getElementById('trqModal'))?.hide();
                if (res.success) {
                    Swal.fire({ icon:'success', title:okTitle, text:res.message })
                        .then(() => { klikProses(res.data.idTRQ); });
                } else {
                    Swal.fire({ icon:'error', title:lang.failed, text:res.message });
                }
            },
            error(xhr) {
                hideBlockUI();
                Swal.fire({ icon:'error', title:lang.error, text: xhr?.responseJSON?.message ?? lang.server_error });
            }
        });
    }

    function doTrqSave()   { trqSend('/Buying/TechnicianRequest/save',   lang.success); }
    function doTrqSubmit() { trqSend('/Buying/TechnicianRequest/submit', lang.success); }

    // ── Kunci / buka form (header + baris teknisi) ────────────────
    function setTrqFormDisabled(disabled) {
        ['trqTransDate', 'trqRemarks'].forEach(function (id) {
            var el = document.getElementById(id);
            if (el) el.readOnly = disabled;
        });
        document.querySelectorAll('#trqBody .tbl-inp')
            .forEach(function (el) { el.readOnly = disabled; });
        document.querySelectorAll('#trqBody .tbl-sel')
            .forEach(function (el) { el.disabled = disabled; });
        document.querySelectorAll('#trqBody .btn-del-row')
            .forEach(function (el) { el.style.display = disabled ? 'none' : ''; });

        var bar = document.getElementById('trqAddBar');
        if (bar) bar.style.display = disabled ? 'none' : '';
    }

    // ── Mode edit (dari Draft) ────────────────────────────────────
    function enterTrqEdit() {
        currentTrqMode = 'edit';
        setTrqFormDisabled(false);
        document.getElementById('btnTrqEdit')?.classList.add('d-none');
        document.getElementById('btnTrqSubmit')?.classList.add('d-none');
        document.getElementById('btnTrqPrint')?.classList.add('d-none');
        document.getElementById('btnTrqCancel')?.classList.remove('d-none');
        document.getElementById('btnTrqUpdate')?.classList.remove('d-none');
    }

    function cancelTrqEdit() {
        // muat ulang dari server supaya perubahan yang belum disimpan dibuang
        if (ID_TRQ) { klikProses(ID_TRQ); return; }
        currentTrqMode = 'draft';
        setTrqFormDisabled(true);
    }

    // ── Render baris awal ─────────────────────────────────────────
    (function initTrqRows() {
        document.getElementById('trqBody').innerHTML = '';
        if (TECH_ROWS.length > 0) {
            TECH_ROWS.forEach(function (r) { addTechRow(r); });
        } else if (!TRQ_LOCKED) {
            addTechRow();   // mulai dengan 1 baris kosong
        }
        renumberTechRows();

        // Draft: tampil terkunci dulu — tombol Edit yang membukanya.
        if (TRQ_MODE === 'draft') setTrqFormDisabled(true);
    })();
</script>
<?php /**PATH /var/www/lestari_buying/resources/views/Buying/TechnicianRequest/show.blade.php ENDPATH**/ ?>