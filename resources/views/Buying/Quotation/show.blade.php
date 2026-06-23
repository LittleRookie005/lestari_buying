{{-- show.blade.php — Quotation (FULL) --}}

<style>
    .quo-wrap { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }

    /* Page header */
    .quo-ph { display:flex;align-items:center;justify-content:space-between;padding:.625rem 1.25rem;background:#fff;border-bottom:1px solid #dbdade;flex-wrap:wrap;gap:.5rem; }
    .quo-ph-left { display:flex;align-items:center;gap:.5rem;flex-wrap:wrap; }

    /* Buttons */
    .btn-vx { display:inline-flex;align-items:center;gap:.375rem;padding:.4rem .875rem;border-radius:6px;font-size:.8125rem;font-weight:600;cursor:pointer;border:none;white-space:nowrap;transition:background .15s; }
    .btn-vx-out { background:transparent;color:black;border:1px solid #dbdade;border-radius:6px;padding:.4rem .875rem;font-size:.8125rem;font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;white-space:nowrap;transition:all .15s; }
    .btn-vx-out:hover { border-color:#7367f0;color:#7367f0; }
    .btn-vx-save   { background:#28c76f;color:#fff; }
    .btn-vx-save:hover { background:#22a85f; }
    .btn-vx-update { background:#ff9f43;color:#fff; }
    .btn-vx-update:hover { background:#e08930; }
    .btn-vx-submit { background:#7367f0;color:#fff; }
    .btn-vx-submit:hover { background:#5e50ee;box-shadow:0 4px 12px rgba(115,103,240,.35); }
    .badge-sent-ph { background:#d4f4e2;color:#1a6b3c;padding:4px 12px;border-radius:20px;font-size:.75rem;font-weight:600; }

    /* Doc info */
    .quo-doc { background:#fff;border-bottom:1px solid #dbdade;padding:.875rem 1.25rem; }
    .quo-field-grid { display:grid;grid-template-columns:repeat(6,1fr);gap:.625rem; }
    .quo-fld label { display:block;font-size:.67rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px; }
    .quo-fld input,.quo-fld select,.quo-fld textarea { width:100%;padding:.3rem .6rem;font-size:.8rem;border:1px solid #dbdade;border-radius:6px;color:#2c2738;background:#fff;transition:border-color .15s; }
    .quo-fld input:focus,.quo-fld select:focus,.quo-fld textarea:focus { outline:none;border-color:#7367f0;box-shadow:0 0 0 2px rgba(115,103,240,.12); }
    .quo-fld input[readonly],.quo-fld textarea[readonly] { background:#f8f7fa;color:black; }
    .quo-fld textarea[disabled] { background:#f8f7fa;color:#9ca3af;cursor:not-allowed; }
    .quo-fld textarea { resize:vertical;min-height:44px;max-height:120px; }

    /* Table */
    .quo-tbl-outer { margin:.875rem 1.25rem;border:1px solid #dbdade;border-radius:10px;overflow:hidden; }
    .quo-tbl-scroll { overflow-x:auto; }
    .quo-tbl { width:100%;border-collapse:collapse;font-size:.8rem;min-width:960px; }
    .quo-tbl thead tr { background:linear-gradient(90deg,#f3f1ff,#faf9ff);border-bottom:2px solid #e5e1fd; }
    .quo-tbl thead th { padding:.5rem .75rem;font-size:.67rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap;text-align:center; }
    .quo-tbl thead th.th-l { text-align:left; }
    .quo-tbl tbody tr { border-bottom:1px solid #dbdade;transition:background .1s; }
    .quo-tbl tbody tr:last-child { border-bottom:none; }
    .quo-tbl tbody tr:hover { background:#faf9ff; }
    .quo-tbl tbody td { padding:.45rem .6rem;vertical-align:middle;text-align:center; }
    .quo-tbl tbody td.td-l { text-align:left; }

    /* Table inputs */
    .tbl-inp { width:100%;padding:.3rem .5rem;font-size:.8rem;border:1px solid #dbdade;border-radius:6px;color:#2c2738;background:#fff; }
    .tbl-inp:focus { outline:none;border-color:#7367f0;box-shadow:0 0 0 2px rgba(115,103,240,.12); }
    .tbl-inp[readonly],.tbl-inp:disabled { background:#f8f7fa;color:black;cursor:not-allowed; }
    .tbl-sel { width:100%;padding:.3rem .4rem;font-size:.8rem;border:1px solid #dbdade;border-radius:6px;color:#2c2738;background:#fff; }
    .tbl-sel:disabled { background:#f8f7fa;color:black;cursor:not-allowed; }

    .item-no-badge { width:24px;height:24px;background:#7367f0;color:#fff;border-radius:50%;font-size:11px;font-weight:700;display:inline-flex;align-items:center;justify-content:center; }
    .photo-thumb { width:44px;height:44px;object-fit:cover;border-radius:6px;border:1px solid #dbdade;cursor:pointer;transition:transform .15s; }
    .photo-thumb:hover { transform:scale(1.08); }
    .no-photo { width:44px;height:44px;background:#f5f5f5;border-radius:6px;border:1px dashed #dbdade;display:flex;align-items:center;justify-content:center;font-size:9px;color:black;text-align:center;line-height:1.3;margin:0 auto; }

    /* Action bar */
    .quo-action-bar { margin:.5rem 1.25rem 1.25rem;padding:.75rem 1.25rem;background:#fff;border:1px solid #dbdade;border-radius:10px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem; }
    .badge-draft { background:#fff0e0;color:#854F0B;padding:2px 10px;border-radius:20px;font-size:.72rem;font-weight:600; }
    .badge-sent  { background:#d4f4e2;color:#1a6b3c;padding:2px 10px;border-radius:20px;font-size:.72rem;font-weight:600; }

    @media (max-width:640px) {
        .quo-field-grid { grid-template-columns:1fr 1fr; }
        .quo-tbl-outer { margin:.75rem .875rem; }
        .quo-action-bar { margin:.5rem .875rem .875rem; }
        .quo-ph,.quo-doc { padding-left:.875rem;padding-right:.875rem; }
    }

    input::-webkit-outer-spin-button, input::-webkit-inner-spin-button { display:none; }
</style>

<div class="quo-wrap">

{{-- ── Page Header ── --}}
<div class="quo-ph">
    <div class="quo-ph-left">
        <button class="btn-vx-out" onclick="{{ ($viewOnly ?? false) ? "window.location='/'" : 'klikBack()' }}">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            <span class="d-none d-sm-inline">{{ __('labels.back') }}</span>
        </button>

        @if($Header->idQuotation)
        <a href="/Buying/Quotation/print?id_quotation={{ $Header->idQuotation }}"
           target="_blank" class="btn-vx-out" id="btnPrint" style="text-decoration:none;">
            <i class="fa-solid fa-print fa-sm"></i>
            <span class="d-none d-sm-inline">{{ __('labels.print') }}</span>
        </a>
        @endif

        @if(!($viewOnly ?? false))
        @if($mode === 'create')
            <button class="btn-vx btn-vx-save" id="btnSave" onclick="openConfirmModal('save')">
                <i class="fa-solid fa-floppy-disk fa-sm"></i> {{ __('labels.save_draft') }}
            </button>
        @endif

        @if($mode === 'view')
            <button class="btn-vx-out" id="btnEdit" onclick="enterEditMode()">
                <i class="fa-solid fa-pen fa-sm"></i> {{ __('labels.edit') }}
            </button>
        @endif

        <button class="btn-vx-out d-none" id="btnCancelEdit" onclick="cancelEditMode()">
            <i class="fa-solid fa-xmark fa-sm"></i> {{ __('labels.cancel') }}
        </button>
        <button class="btn-vx btn-vx-update d-none" id="btnUpdate" onclick="openConfirmModal('update')">
            <i class="fa-solid fa-floppy-disk fa-sm"></i> {{ __('labels.update') }}
        </button>
        @endif
    </div>

    <div>
        @if($mode === 'view' && !($viewOnly ?? false))
            <button class="btn-vx btn-vx-submit" id="btnSubmit" onclick="openConfirmModal('submit')">
                <i class="fa-solid fa-paper-plane fa-sm"></i>
                <span class="d-none d-sm-inline">{{ __('labels.submit') }} &amp; {{ __('labels.send') }}</span>
                <span class="d-sm-none">{{ __('labels.submit') }}</span>
            </button>
        @elseif($mode === 'submitted')
            <span class="badge-sent-ph">
                <i class="fa-solid fa-circle-check fa-xs"></i> {{ __('labels.quotation_sent') }}
            </span>
        @endif
    </div>
</div>

{{-- ── Doc Info ── --}}
<div class="quo-doc">
    <div class="quo-field-grid">
        <div class="quo-fld">
            <label>{{ __('labels.id') }}</label>
            <input readonly value="{{ $Header->idQuotation ?? '' }}">
        </div>
        <div class="quo-fld">
            <label>{{ __('labels.transdate') }}</label>
            <input type="date" id="transDate" value="{{ $Header->TransDate }}"
                   {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}>
        </div>
        <div class="quo-fld">
            {{-- <label>Ref. no (Quo)</label>  DIGANTI Doc No --}} 
            <label>{{ __('labels.doc_no') }}</label>
            <input readonly value="{{ $Header->CodeQuo }}">
        </div>
        <div class="quo-fld">
            <label>{{ __('labels.ref_no') }}</label>
            <input readonly value="{{ $Header->CodeRFQ }}">
        </div>
        <div class="quo-fld">
            <label>{{ __('labels.status') }}</label>
            <input readonly value="{{ $Header->StatusQuotation ?? 'New' }}">
        </div>
        <div class="quo-fld">
            <label>{{ __('labels.entry_by') }}</label>
            <input readonly value="{{ $Header->UserName ?? session('UserEntry') }}">
        </div>
    </div>
    <div style="margin-top:.625rem">
        <div class="quo-fld">
            <label>{{ __('labels.remarks') }}</label>
            <textarea id="remarksInput"
                      {{ $mode === 'submitted' ? 'disabled' : ($mode !== 'create' && $mode !== 'edit' ? 'readonly' : '') }}
                      placeholder="{{ __('labels.ph_remarks') }}">{{ $Header->Remarks }}</textarea>
        </div>
    </div>
</div>

{{-- ── Items Table ── --}}
<div class="quo-tbl-outer">
    <div class="quo-tbl-scroll">
        <table class="quo-tbl">
            <thead>
                <tr>
                    <th style="width:36px">{{ __('labels.no') }}</th>
                    <th style="width:54px">{{ __('labels.photo_rpi') }}</th>
                    <th style="width:64px">{{ __('labels.photo_supplier') }}</th>
                    <th class="th-l" style="min-width:120px">{{ __('labels.product') }}</th>
                    <th class="th-l" style="min-width:120px">{{ __('labels.product_chinese_name') }}</th>
                    <th style="min-width:68px">{{ __('labels.qty') }}</th>
                    <th style="min-width:68px">{{ __('labels.uom') }}</th>
                    <th style="min-width:78px">{{ __('labels.currency') }}</th>
                    <th style="min-width:90px">{{ __('labels.price') }}</th>
                    <th class="th-l" style="min-width:130px">{{ __('labels.supplier') }}</th>
                    <th class="th-l" style="min-width:110px">{{ __('labels.note') }}</th>
                </tr>
                {{-- <tr>
                    <th style="width:36px">No.</th>
                    <th style="width:54px">Photo RPI<br><span style="font-size:9px;opacity:.7">购买图片</span></th>
                    <th style="width:64px">Photo supplier<br><span style="font-size:9px;opacity:.7">供应商图片</span></th>
                    <th class="th-l" style="min-width:120px">Product name<br><span style="font-size:9px;opacity:.7">英文名称</span></th>
                    <th class="th-l" style="min-width:120px">Chinese name<br><span style="font-size:9px;opacity:.7">中文名称</span></th>
                    <th style="min-width:68px">Qty<br><span style="font-size:9px;opacity:.7">数量</span></th>
                    <th style="min-width:68px">UOM<br><span style="font-size:9px;opacity:.7">单位</span></th>
                    <th style="min-width:78px">Currency<br><span style="font-size:9px;opacity:.7">货币</span></th>
                    <th style="min-width:90px">Price<br><span style="font-size:9px;opacity:.7">单价</span></th>
                    <th class="th-l" style="min-width:130px">Supplier<br><span style="font-size:9px;opacity:.7">供应商</span></th>
                    <th class="th-l" style="min-width:110px">Note<br><span style="font-size:9px;opacity:.7">备注</span></th>
                </tr> --}}
            </thead>
            <tbody>
                @foreach($items as $item)
                @php
                    $chinesePhotos = json_decode($item->PhotoSupplier ?? '[]', true);
                    if (!is_array($chinesePhotos)) $chinesePhotos = $item->PhotoSupplier ? [$item->PhotoSupplier] : [];
                @endphp
                <tr data-ordinal="{{ $loop->iteration }}"
                    data-link-id="{{ $item->idRFQ }}"
                    data-link-ord="{{ $item->OrdRFQ }}">

                    <td><span class="item-no-badge">{{ $loop->iteration }}</span></td>

                    <td>
                        @if($item->PhotoPI)
                            <img class="photo-thumb" src="{{ asset('upload/PurchaseInquiry/Photo/' . $item->PhotoPI) }}" onclick="openLb(this.src)" onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                        @else
                            <div class="no-photo">No<br>Photo</div>
                        @endif
                    </td>
                    <td>
                        @forelse($chinesePhotos as $photo)
                            <img class="photo-thumb" src="{{ asset('upload/SupplierOffer/Photo/' . $photo) }}" onclick="openLb(this.src)" onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                        @empty
                            <div class="no-photo">No<br>Photo</div>
                        @endforelse
                    </td>

                    <td class="td-l"><input class="tbl-inp item-product" readonly value="{{ $item->Product }}"></td>
                    <td class="td-l"><input class="tbl-inp item-chinese" readonly value="{{ $item->ProductChinese }}"></td>
                    <td><input type="number" style="text-align:center" class="tbl-inp item-qty" data-ord="{{ $loop->iteration }}" value="{{ $item->Qty }}" readonly></td>
                    <td><select class="tbl-sel item-uom" data-ord="{{ $loop->iteration }}" disabled>
                        @foreach($listuom as $uom)
                        <option value="{{ $uom->SW }}" {{ $uom->SW === $item->UnitSW ? 'selected' : '' }}>{{ $uom->SW }}</option>
                        @endforeach
                    </select></td>
                    <td><select class="tbl-sel item-currency" data-ord="{{ $loop->iteration }}" disabled>
                        @foreach($listcurrency as $cur)
                        <option value="{{ $cur->SW }}" {{ $cur->SW === $item->CurrencySW ? 'selected' : '' }}>{{ $cur->SW }}</option>
                        @endforeach
                    </select></td>
                    <td><input type="number" style="text-align:right" class="tbl-inp item-price" data-ord="{{ $loop->iteration }}" value="{{ $item->Price }}" readonly></td>
                    <td class="td-l"><input class="tbl-inp item-supplier" data-ord="{{ $loop->iteration }}" value="{{ $item->Supplier }}" readonly></td>
                    <td class="td-l"><input class="tbl-inp item-note" data-ord="{{ $loop->iteration }}" value="{{ $item->Note ?? '' }}" placeholder="{{ __('labels.ph_optional') }}"></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- ── Action Bar ── --}}
<div class="quo-action-bar">
    <div style="font-size:.8rem;color:black;">
        @if($mode === 'submitted')
            <span style="color:#28c76f;"><i class="fa-solid fa-circle-check fa-sm"></i>{{ __('labels.quotation_has_been_sent') }}</span>
        @elseif($mode === 'view')
            <span class="badge-draft">{{ __('labels.badge_draft') }}</span> &nbsp; {{ __('labels.press') }} <strong>{{ __('labels.edit') }}</strong> {{ __('labels.to_modify_the_data') }}
        @else
            <span style="color:#7367f0;"><i class="fa-solid fa-circle-info fa-xs"></i> {{ $countItems }} {{ __('labels.items') }} · {{ __('messages.fill_data_save') }}</span>
        @endif
    </div>
    <div style="font-size:.75rem;color:black;">
        {{ __('labels.ref_no') }}: <strong style="color:#2c2738;">{{ $Header->CodeRFQ }}</strong> · {{ $countItems }} {{ __('labels.items') }}
    </div>
</div>
{{-- <div class="quo-action-bar">
    <div style="font-size:.8rem;color:black;">
        @if($mode === 'submitted')
            <span style="color:#28c76f;"><i class="fa-solid fa-circle-check fa-sm"></i> Quotation has been sent</span>
        @elseif($mode === 'view')
            <span class="badge-draft">Draft</span> &nbsp; Press <strong>Edit</strong> to modify the data
        @else
            <span style="color:#7367f0;"><i class="fa-solid fa-circle-info fa-xs"></i> {{ $countItems }} items · fill in the data and save</span>
        @endif
    </div>
    <div style="font-size:.75rem;color:black;">
        Ref RFQ: <strong style="color:#2c2738;">{{ $Header->CodeRFQ }}</strong> · {{ $countItems }} items
    </div>
</div> --}}

</div>

{{-- Lightbox --}}
<div id="lbOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.88);z-index:9999;align-items:center;justify-content:center;" onclick="closeLb()">
    <span style="position:absolute;top:16px;right:20px;color:#fff;font-size:30px;cursor:pointer;">&times;</span>
    <img id="lbImg" src="" style="max-width:92vw;max-height:88vh;border-radius:8px;object-fit:contain;">
</div>

{{-- Modal konfirmasi --}}
<div class="modal fade" id="quoModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:10px;">
            <div class="modal-header">
                {{-- <h5 class="modal-title fw-bold fs-6" id="quoModalTitle">Confirmation</h5> --}}
                <h5 class="modal-title fw-bold fs-6" id="quoModalTitle">{{ __('messages.confirmation') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-2" style="font-size:.8rem;" id="quoModalDesc"></p>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                            {{-- <tr><th>No</th><th>Product</th><th>Supplier</th><th>Cur</th><th class="text-end">Qty</th><th class="text-end">Price</th></tr> --}}
                            <tr><th>{{ __('labels.no') }}</th><th>{{ __('labels.product') }}</th><th>{{ __('labels.supplier') }}</th><th>{{ __('labels.cur') }}</th><th class="text-end">{{ __('labels.qty') }}</th><th class="text-end">{{ __('labels.price') }}</th></tr>
                        </thead>
                        <tbody id="quoModalBody"></tbody>
                    </table>
                </div>
                <div id="emailSection" style="display:none;"></div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark fa-sm"></i>&nbsp; {{ __('labels.cancel') }}
                </button>
                <button class="btn btn-primary btn-sm" id="quoModalAction">&nbsp; {{ __('labels.confirm') }}</button>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
'use strict';

var ID_RFQ       = {{ $Header->idRFQ }};
var ID_QUOTATION = {{ $Header->idQuotation ?? 'null' }};
var ID_PI        = '{{ $Header->PISW ?? '' }}';
var INIT_MODE    = '{{ $mode }}';
var currentMode  = INIT_MODE;

// ── Collect items dari DOM ──
function collectItems() {
    var rows = [];
    document.querySelectorAll('tbody tr[data-ordinal]').forEach(function(tr) {
        rows.push({
            ordinal         : parseInt(tr.dataset.ordinal),
            product         : (tr.querySelector('.item-product') || {}).value || '',
            product_chinese : (tr.querySelector('.item-chinese') || {}).value || '',
            qty             : parseFloat((tr.querySelector('.item-qty') || {}).value || 0),
            uom             : (tr.querySelector('.item-uom') || {}).value || '',
            currency        : (tr.querySelector('.item-currency') || {}).value || '',
            price           : parseFloat((tr.querySelector('.item-price') || {}).value || 0),
            supplier        : (tr.querySelector('.item-supplier') || {}).value || '',
            note            : (tr.querySelector('.item-note') || {}).value || '',
            link_id         : parseInt(tr.dataset.linkId || 0),
            link_ord        : parseInt(tr.dataset.linkOrd || 0),
        });
    });
    return rows;
}

function buildPayload() {
    return {
        id_rfq    : ID_RFQ,
        trans_date: (document.getElementById('transDate') || {}).value || '',
        remarks   : (document.getElementById('remarksInput') || {}).value || '',
        items     : collectItems(),
    };
}

// ── Mode management ──
function setFormDisabled(disabled) {
    document.querySelectorAll('.item-price, .item-supplier').forEach(function(el) {
        el.disabled = disabled; el.readOnly = disabled;
    });
    var td = document.getElementById('transDate');
    var rm = document.getElementById('remarksInput');
    if (td) td.readOnly = disabled;
    if (rm) { rm.readOnly = disabled; rm.disabled = disabled; }
}

function setNoteEditable(editable) {
    document.querySelectorAll('.item-note').forEach(function(el) {
        el.disabled = !editable;
        el.readOnly = !editable;
    });

    var td = document.getElementById('transDate');
    
    if (td) td.readOnly = !editable;
}

function hide(id) { var el = document.getElementById(id); if (el) el.classList.add('d-none'); }
function show(id) { var el = document.getElementById(id); if (el) el.classList.remove('d-none'); }

function enterEditMode() {
    currentMode = 'edit';
    // setFormDisabled(false);
    setNoteEditable(true);
    hide('btnEdit'); hide('btnSubmit'); hide('btnPrint');
    show('btnCancelEdit'); show('btnUpdate');
}

function cancelEditMode() {
    // Reload data dari server untuk buang perubahan
    if (ID_PI) { klikProses(ID_PI); return; }
    currentMode = 'view';
    setFormDisabled(true);
    setNoteEditable(false);
    show('btnEdit'); show('btnSubmit'); show('btnPrint');
    hide('btnCancelEdit'); hide('btnUpdate');
}

// Init
if (currentMode === 'view' || currentMode === 'submitted') {
    setFormDisabled(true);
    setNoteEditable(false);
}else{
    setNoteEditable(true); 
}

// ── Modal konfirmasi ──
function openConfirmModal(mode) {
    var cfg = {
        save:     { title:lang.save_draft, desc:lang.selection_save_draft, btn:lang.save_draft,  icon:'fa-floppy-disk', fn:doSave },
        update:   { title:lang.update,     desc:lang.data_will_update,            btn:lang.update,       icon:'fa-floppy-disk', fn:doSave },
        submit: { title:lang.submit_send,         desc:lang.data_will_submit, btn:lang.submit, icon:'fa-paper-plane', fn:doSubmit }
    };    
    // var cfg = {
    //     save  : { title:'Save Quotation Draft', desc:'The following data will be saved:',   btn:'Save Draft', icon:'fa-floppy-disk', fn:doSave },
    //     update: { title:'Update Quotation',       desc:'The data will be updated:',          btn:'Update',       icon:'fa-floppy-disk', fn:doSave },
    //     submit: { title:'Submit & Send',          desc:'The quotation will be sent to the buyer:',   btn:'Send',        icon:'fa-paper-plane', fn:doSubmit },
    // };
    var c = cfg[mode];
    document.getElementById('quoModalTitle').textContent = c.title;
    document.getElementById('quoModalDesc').textContent = c.desc;
    var btn = document.getElementById('quoModalAction');
    btn.innerHTML = '<i class="fa-solid ' + c.icon + ' fa-sm"></i>&nbsp; ' + c.btn;
    btn.onclick = c.fn;

    var tbody = document.getElementById('quoModalBody');
    tbody.innerHTML = '';
    collectItems().forEach(function(item, i) {
        tbody.innerHTML += '<tr><td>' + (i+1) + '</td><td><div style="font-weight:500;">' + item.product + '</div><div style="font-size:.75rem;color:#aaa;">' + item.product_chinese + '</div></td><td>' + item.supplier + '</td><td>' + item.currency + '</td><td class="text-end">' + parseFloat(item.qty).toLocaleString('id-ID',{minimumFractionDigits:2}) + '<br>' + item.uom + '</td><td class="text-end fw-bold">' + parseFloat(item.price).toLocaleString('en-US',{minimumFractionDigits:2}) + '</td></tr>';
    });

    var emailSec = document.getElementById('emailSection');
    if (mode === 'submit') {
        emailSec.style.display = 'block';
        emailSec.innerHTML = `<div style="margin-top:1rem;padding-top:1rem;border-top:1px solid #dbdade;"><label style="font-size:.72rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px;"><i class="fa-solid fa-envelope fa-xs" style="color:#7367f0;margin-right:4px;"></i>${lang.email_notif_msg}</label><input type="text" id="quoEmailTo" class="form-control form-control-sm" placeholder="email1@buyer.com, email2@buyer.com" style="font-size:.8125rem;"><div style="font-size:.72rem;color:black;margin-top:4px;"><i class="fa-solid fa-circle-info fa-xs"></i> ${lang.multiple_email_msg}</div></div>`;
    } else {
        emailSec.style.display = 'none';
        emailSec.innerHTML = '';
    }

    new bootstrap.Modal(document.getElementById('quoModal')).show();
}

// ── AJAX: Save / Update ──
function doSave() {
    $.ajax({
        type:'POST', url:'/Buying/Quotation/save',
        contentType:'application/json',
        data:JSON.stringify(buildPayload()),
        headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')},
        beforeSend:function(){ showBlockUI(); },
        success:function(res) {
            hideBlockUI();
            bootstrap.Modal.getInstance(document.getElementById('quoModal'))?.hide();
            Swal.fire({ icon:res.success?'success':'error', title:res.success?lang.success:lang.failed, text:res.message })
                .then(function(){ if (res.success) klikProses(ID_PI); });
        },
        error:function(xhr) {
            hideBlockUI();
            Swal.fire({ icon:'error', title:lang.error, text:xhr?.responseJSON?.message ?? lang.server_error });
        }
    });
}

// ── AJAX: Submit ──
function doSubmit() {
    var emailRaw = (document.getElementById('quoEmailTo') || {}).value || '';
    $.ajax({
        type:'POST', url:'/Buying/Quotation/submit',
        contentType:'application/json',
        data:JSON.stringify({ id_quotation:ID_QUOTATION, emails:emailRaw.trim() }),
        headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')},
        beforeSend:function(){ showBlockUI(); },
        success:function(res) {
            hideBlockUI();
            bootstrap.Modal.getInstance(document.getElementById('quoModal'))?.hide();
            Swal.fire({ icon:res.success?'success':'error', title:res.success?lang.quotation_sent:lang.failed, text:res.message })
                .then(function(){ if (res.success) klikProses(ID_PI); });
        },
        error:function(xhr) {
            hideBlockUI();
            Swal.fire({ icon:'error', title:lang.error, text:xhr?.responseJSON?.message ?? lang.server_error });
        }
    });
}

// ── Lightbox ──
function openLb(src) { document.getElementById('lbImg').src=src; document.getElementById('lbOverlay').style.display='flex'; }
function closeLb() { document.getElementById('lbOverlay').style.display='none'; }
document.addEventListener('keydown', function(e) { if(e.key==='Escape') closeLb(); });

// Expose
window.openLb = openLb;
window.closeLb = closeLb;
window.enterEditMode = enterEditMode;
window.cancelEditMode = cancelEditMode;
window.openConfirmModal = openConfirmModal;

})();
</script>