{{-- show.blade.php — Request Quotation (Items from RPI Final, read-only) --}}

<style>
    :root {
        --vx-primary:    #7367f0; --vx-primary-l: #ebe9fd; --vx-primary-d: #5e50ee;
        --vx-success:    #28c76f; --vx-success-l: #d4f4e2;
        --vx-warning:    #ff9f43; --vx-warning-l: #fff0e0;
        --vx-danger:     #ea5455; --vx-danger-l:  #fce4e4;
        --vx-info:       #00cfe8; --vx-info-l:    #d9f8fc;
        --vx-card:       #ffffff; --vx-border: #dbdade;
        --vx-text:       #444050; --vx-muted:  black; --vx-heading: #2c2738;
        --vx-shadow-sm:  0 2px 8px rgba(34,41,47,.08);
        --vx-radius: 6px; --vx-radius-lg: 10px;
    }
    * { box-sizing: border-box; }

    .rfq-ph { display:flex;align-items:center;justify-content:space-between;padding:.625rem 1.25rem;background:var(--vx-card);border-bottom:1px solid var(--vx-border);flex-wrap:wrap;gap:.5rem; }
    .rfq-ph-left { display:flex;align-items:center;gap:.5rem;flex-wrap:wrap; }
    .rfq-ph .btn-vx { display:inline-flex;align-items:center;gap:.375rem;padding:.4rem .875rem;border-radius:6px;font-size:.8125rem;font-weight:600;cursor:pointer;border:none;white-space:nowrap;transition:background .15s; }
    .rfq-ph .btn-vx-out { background:transparent;color:var(--vx-muted);border:1px solid var(--vx-border);border-radius:6px;padding:.4rem .875rem;font-size:.8125rem;font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;white-space:nowrap;transition:all .15s; }
    .rfq-ph .btn-vx-out:hover { border-color:var(--vx-primary);color:var(--vx-primary); }
    .rfq-ph .btn-vx-save { background:var(--vx-success);color:#fff; }
    .rfq-ph .btn-vx-save:hover { background:#22a85f; }
    .rfq-ph .btn-vx-update { background:var(--vx-warning);color:#fff; }
    .rfq-ph .btn-vx-update:hover { background:#e68a2e; }
    .rfq-ph .btn-vx-submit { background:var(--vx-primary);color:#fff; }
    .rfq-ph .btn-vx-submit:hover { background:var(--vx-primary-d);box-shadow:0 4px 12px rgba(115,103,240,.35); }
    .rfq-ph .badge-sent-ph { background:var(--vx-info-l);color:#0e7490;padding:4px 12px;border-radius:20px;font-size:.75rem;font-weight:600; }

    .doc-info { background:var(--vx-card);border-bottom:1px solid var(--vx-border);padding:.875rem 1.25rem; }
    .doc-field label { font-size:.675rem;font-weight:700;color:var(--vx-muted);text-transform:uppercase;letter-spacing:.6px;margin-bottom:2px;display:block; }
    .doc-val { font-size:.875rem;font-weight:600;color:var(--vx-heading); }

    .rfq-remarks-input { width:100%;padding:.4rem .7rem;font-size:.825rem;border:1px solid var(--vx-border);border-radius:6px;color:var(--vx-heading);background:#fff;resize:vertical;min-height:44px;max-height:120px;transition:border-color .15s,box-shadow .15s; }
    .rfq-remarks-input:focus { outline:none;border-color:var(--vx-primary);box-shadow:0 0 0 2px rgba(115,103,240,.12); }
    .rfq-remarks-input:disabled { background:#f8f7fa;color:var(--vx-muted);cursor:not-allowed; }

    .badge-status { display:inline-block;padding:2px 10px;border-radius:20px;font-size:.72rem;font-weight:600; }
    .bs-new { background:var(--vx-primary-l);color:var(--vx-primary-d); }
    .bs-draft { background:var(--vx-warning-l);color:var(--vx-warning); }
    .bs-sent { background:var(--vx-info-l);color:var(--vx-info); }

    .summary-bar { margin:.875rem 1.25rem 0;background:var(--vx-primary-l);border:1px solid #d0cbfb;border-radius:var(--vx-radius);padding:.5rem .875rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.4rem;font-size:.8rem;color:var(--vx-primary-d); }

    .items-wrap { margin:.875rem 1.25rem 1.25rem; }

    .rfq-table-wrap { border:1px solid var(--vx-border);border-radius:var(--vx-radius-lg);overflow:hidden; }
    .rfq-table { width:100%;border-collapse:collapse;font-size:.8125rem;min-width:640px; }
    .rfq-table thead tr { background:#fafafa;border-bottom:1px solid var(--vx-border); }
    .rfq-table thead th { padding:.55rem .75rem;font-size:.675rem;font-weight:700;color:var(--vx-muted);text-transform:uppercase;letter-spacing:.5px;white-space:nowrap;text-align:center; }
    .rfq-table thead th.th-l { text-align:left; }
    .rfq-table tbody tr { border-bottom:1px solid var(--vx-border); }
    .rfq-table tbody tr:last-child { border-bottom:none; }
    .rfq-table tbody tr:hover { background:#faf9ff; }
    .rfq-table tbody td { padding:.6rem .75rem;vertical-align:middle;text-align:center;color:var(--vx-text); }
    .rfq-table tbody td.td-l { text-align:left; }

    .badge-cur { display:inline-block;background:var(--vx-primary-l);color:var(--vx-primary-d);border-radius:4px;padding:2px 8px;font-size:.72rem;font-weight:700; }
    .badge-cur.rmb { background:#fff0f0;color:#c62828; }
    .badge-cur.usd { background:#e8f5e9;color:#2e7d32; }
    .badge-cur.sgd { background:#e3f2fd;color:#1565c0; }

    .photo-thumb { width:44px;height:44px;object-fit:cover;border-radius:4px;border:1px solid var(--vx-border);cursor:pointer;transition:transform .15s; }
    .photo-thumb:hover { transform:scale(1.08);box-shadow:0 4px 12px rgba(0,0,0,.15); }
    .no-photo { width:44px;height:44px;background:#f0f0f0;border-radius:4px;border:1px dashed var(--vx-border);display:flex;align-items:center;justify-content:center;font-size:8px;color:var(--vx-muted);text-align:center;line-height:1.3; }
    .multi-photo { display:flex;gap:3px;justify-content:center;flex-wrap:wrap; }

    .item-no-badge { width:24px;height:24px;background:var(--vx-primary);color:#fff;border-radius:50%;font-size:11px;font-weight:700;display:inline-flex;align-items:center;justify-content:center; }
    .price-val { font-weight:700;color:var(--vx-heading); }

    /* Mobile Cards */
    .rfq-cards { display:none;padding:.75rem 1.25rem;gap:.625rem;flex-direction:column; }
    .rfq-card { border:1.5px solid var(--vx-border);border-radius:var(--vx-radius);overflow:hidden;background:var(--vx-card); }
    .rfq-card-top { display:flex;align-items:center;gap:.75rem;padding:.625rem .875rem;border-bottom:1px solid var(--vx-border); }
    .rfq-card-body { padding:.5rem .875rem .625rem;display:grid;grid-template-columns:1fr 1fr;gap:.375rem .75rem; }
    .oc-field label { font-size:.65rem;font-weight:700;color:var(--vx-muted);text-transform:uppercase;letter-spacing:.4px;display:block;margin-bottom:1px; }
    .oc-field .oc-val { font-size:.8rem;color:var(--vx-heading);font-weight:500; }

    .lb-overlay { display:none;position:fixed;inset:0;background:rgba(0,0,0,.88);z-index:9999;align-items:center;justify-content:center; }
    .lb-overlay.show { display:flex; }
    .lb-overlay img { max-width:92vw;max-height:88vh;border-radius:8px;object-fit:contain; }
    .lb-close { position:absolute;top:16px;right:20px;color:#fff;font-size:30px;cursor:pointer;opacity:.8;line-height:1; }
    .lb-close:hover { opacity:1; }

    .confirm-table th { background:#fafafa;font-size:.72rem;color:var(--vx-muted);text-transform:uppercase;letter-spacing:.5px;font-weight:700; }
    .confirm-table td { font-size:.8125rem;vertical-align:middle; }

    @media (max-width:767px) {
        .rfq-table-wrap { display:none !important; }
        .rfq-cards { display:flex !important; }
        .summary-bar { flex-direction:column;align-items:flex-start;gap:2px; }
    }
    @media (max-width:420px) {
        .items-wrap { margin:.75rem .75rem 1rem; }
        .summary-bar { margin:.75rem .75rem 0; }
        .doc-info { padding:.75rem .875rem; }
        .rfq-ph { padding-left:.875rem;padding-right:.875rem; }
        .rfq-card-body { grid-template-columns:1fr; }
    }
</style>

{{-- ══════════════════════════════════════════════════════
     TOP BAR — button visibility per mode
══════════════════════════════════════════════════════ --}}
<div class="rfq-ph">
    <div class="rfq-ph-left">
        {{-- Back — always visible --}}
        <button class="btn-vx-out" onclick="klikBack()">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            <span class="d-none d-sm-inline">Back</span>
        </button>

        {{-- Print — only when RFQ exists (Draft or Sent) --}}
        @if($mode === 'view' || $mode === 'submitted')
            <button class="btn-vx-out" id="btnPrint" onclick="doPrint()">
                <i class="fa-solid fa-print fa-sm"></i>
                <span class="d-none d-sm-inline">Print</span>
            </button>
        @endif

        {{-- Save Draft — only on create (no RFQ yet) --}}
        @if($mode === 'create')
            <button class="btn-vx btn-vx-save" onclick="doSave()">
                <i class="fa-solid fa-floppy-disk fa-sm"></i> Save Draft
            </button>
        @endif

        {{-- Edit — only when Draft exists (view mode) --}}
        @if($mode === 'view')
            <button class="btn-vx-out" id="btnEdit" onclick="enterEditMode()">
                <i class="fa-solid fa-pen fa-sm"></i> Edit
            </button>
        @endif

        {{-- Cancel + Update — hidden, shown via JS when editing --}}
        <button class="btn-vx-out d-none" id="btnCancelEdit" onclick="cancelEditMode()">
            <i class="fa-solid fa-xmark fa-sm"></i> Cancel
        </button>
        <button class="btn-vx btn-vx-update d-none" id="btnUpdate" onclick="doUpdate()">
            <i class="fa-solid fa-floppy-disk fa-sm"></i> Update
        </button>
    </div>

    <div>
        {{-- Submit — only when Draft exists (view mode, not editing) --}}
        @if($mode === 'view')
            <button class="btn-vx btn-vx-submit" id="btnSubmit" onclick="openSubmitModal()">
                <i class="fa-solid fa-paper-plane fa-sm"></i>
                <span class="d-none d-sm-inline">Submit &amp; Send Email</span>
                <span class="d-sm-none">Submit</span>
            </button>

        {{-- Badge — when already sent --}}
        @elseif($mode === 'submitted')
            <span class="badge-sent-ph">
                <i class="fa-solid fa-circle-check fa-xs"></i> {{ $Header->Status }}
            </span>
        @endif
    </div>
</div>

{{-- ── DOC INFO ── --}}
<div class="doc-info">
    <div class="row g-2">
        <div class="col-6 col-md doc-field">
            <label>Date</label>
            <div class="doc-val">{{ $Header->TransDate }}</div>
        </div>
        <div class="col-6 col-md doc-field">
            <label>Ref. No</label>
            <div class="doc-val" style="color:var(--vx-primary);">{{ $Header->Code }}</div>
        </div>
        <div class="col-6 col-md doc-field">
            <label>Status</label>
            {{-- <div class="doc-val">
                @if($Header->Status === 'Submitted')
                    <span class="badge-status bs-sent">Submitted</span>
                @elseif($Header->Status === 'Draft')
                    <span class="badge-status bs-draft">Draft</span>
                @else
                    <span class="badge-status bs-new">New</span>
                @endif
            </div> --}}
            <div class="doc-val">
                @if(empty($Header->Status))
                    <span class="badge-status bs-offer">New</span>
                @elseif($Header->Status === 'Draft')
                    <span class="badge-status bs-draft">Draft</span>
                @else
                    <span class="badge-status bs-final">{{$Header->Status}}</span>
                @endif
            </div>               
        </div>
        <div class="col-6 col-md doc-field">
            <label>Entry</label>
            <div class="doc-val" style="font-size:.78rem;color:var(--vx-muted);font-weight:400;">{{ session('UserEntry') }}</div>
        </div>
    </div>
    <div style="margin-top:.625rem;">
        <div class="doc-field">
            <label>Remarks</label>
            <textarea id="rfqRemarks" class="rfq-remarks-input"
                {{ ($mode === 'submitted' || $mode === 'view') ? 'disabled' : '' }}>{{ $Header->Remarks ?? '' }}</textarea>
        </div>
    </div>
</div>

{{-- ── SUMMARY ── --}}
<div class="summary-bar">
    <div class="d-flex gap-3 flex-wrap">
        <span>Total Items: <strong>{{ $countItems }}</strong></span>
        <span style="font-size:.72rem;color:var(--vx-primary);"><i class="fa-solid fa-lock fa-xs"></i> Items from RPI Final (read-only)</span>
    </div>
</div>

{{-- ── ITEMS TABLE (Desktop) ── --}}
<div class="items-wrap">
    <div class="rfq-table-wrap" style="overflow-x:auto;">
        <table class="rfq-table">
            <thead>
                <tr>
                    <th style="width:36px;">No</th>
                    <th style="width:56px;">Photo PI</th>
                    <th style="width:72px;">Photo Supplier</th>
                    <th class="th-l" style="min-width:120px;">Product</th>
                    <th class="th-l" style="min-width:100px;">Chinese</th>
                    <th style="width:70px;">Qty</th>
                    <th style="width:50px;">UOM</th>
                    <th style="width:60px;">Cur.</th>
                    <th style="width:90px;">Price</th>
                    @if (in_array(session('LevelUser'), ['Superuser', 'Supplier']))
                        <th class="th-l" style="min-width:100px;">Supplier</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                @php
                    $chinesePhotos = json_decode($item->PhotoChinese ?? '[]', true);
                    if (!is_array($chinesePhotos)) $chinesePhotos = $item->PhotoChinese ? [$item->PhotoChinese] : [];
                    $kursCls = match(strtolower($item->CurrencySW ?? '')) { 'usd'=>'usd', 'rmb','cny'=>'rmb', 'sgd'=>'sgd', default=>'' };
                @endphp
                <tr>
                    <td><span class="item-no-badge">{{ $item->Ordinal }}</span></td>
                    <td>
                        @if(!empty($item->PhotoPI))
                            <img class="photo-thumb" src="{{ asset('upload/PurchaseInquiry/Photo/' . $item->PhotoPI) }}" onclick="openLb(this.src)" onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                        @else
                            <div class="no-photo">No<br>Photo</div>
                        @endif
                    </td>
                    <td>
                        <div class="multi-photo">
                            @forelse($chinesePhotos as $photo)
                                <img class="photo-thumb" src="{{ asset('upload/SupplierOffer/Photo/' . $photo) }}" onclick="openLb(this.src)" onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                            @empty
                                <div class="no-photo">No<br>Photo</div>
                            @endforelse
                        </div>
                    </td>
                    <td class="td-l" style="font-weight:600;">{{ $item->Product }}</td>
                    <td class="td-l" style="color:#888;">{{ $item->ProductChinese }}</td>
                    <td>{{ number_format($item->Qty, 2) }}</td>
                    <td>{{ $item->UnitSW }}</td>
                    <td><span class="badge-cur {{ $kursCls }}">{{ $item->CurrencySW }}</span></td>
                    <td><span class="price-val">{{ number_format($item->Price, 2) }}</span></td>
                    @if (in_array(session('LevelUser'), ['Superuser', 'Supplier']))
                        <td class="td-l">{{ $item->Supplier }}</td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- ── MOBILE CARDS ── --}}
    <div class="rfq-cards">
        @foreach($items as $item)
        @php
            $chinesePhotos = json_decode($item->PhotoChinese ?? '[]', true);
            if (!is_array($chinesePhotos)) $chinesePhotos = $item->PhotoChinese ? [$item->PhotoChinese] : [];
            $kursCls = match(strtolower($item->CurrencySW ?? '')) { 'usd'=>'usd', 'rmb','cny'=>'rmb', 'sgd'=>'sgd', default=>'' };
        @endphp
        <div class="rfq-card">
            <div class="rfq-card-top">
                <span class="item-no-badge">{{ $item->Ordinal }}</span>
                @if(!empty($item->PhotoPI))
                    <img class="photo-thumb" src="{{ asset('upload/PurchaseInquiry/Photo/' . $item->PhotoPI) }}" onclick="openLb(this.src)" onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                @endif
                <div style="flex:1;min-width:0;">
                    <div style="font-weight:600;font-size:.8rem;color:var(--vx-heading);">{{ $item->Product }}</div>
                    <div style="font-size:.72rem;color:#999;">{{ $item->ProductChinese }}</div>
                </div>
                <div style="text-align:right;">
                    <div class="price-val" style="font-size:.9rem;">{{ number_format($item->Price, 2) }}</div>
                    <span class="badge-cur {{ $kursCls }}">{{ $item->CurrencySW }}</span>
                </div>
            </div>
            <div class="rfq-card-body">
                <div class="oc-field"><label>Qty</label><div class="oc-val">{{ number_format($item->Qty, 2) }} {{ $item->UnitSW }}</div></div>
                @if (in_array(session('LevelUser'), ['Superuser', 'Supplier']))
                <div class="oc-field">
                    <label>Supplier</label>
                    <div class="oc-val">{{ $item->Supplier }}</div>
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- ── LIGHTBOX ── --}}
<div class="lb-overlay" id="lbOverlay" onclick="closeLb()">
    <span class="lb-close">&times;</span>
    <img id="lbImg" src="" alt="Preview">
</div>

{{-- ── SUBMIT MODAL ── --}}
<div class="modal fade" id="rfqModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:10px;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-6">Submit &amp; Send RFQ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3" style="font-size:.8rem;">The following items will be sent as an official Request for Quotation:</p>
                <div class="table-responsive">
                    <table class="table table-bordered confirm-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Product</th>
                                @if (in_array(session('LevelUser'), ['Superuser', 'Supplier']))
                                    <th>Supplier</th>
                                @endif                                    
                                <th>Currency</th>
                                <th>Qty</th>
                                <th>Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                            @php $kursCls = match(strtolower($item->CurrencySW ?? '')) { 'usd'=>'usd', 'rmb','cny'=>'rmb', 'sgd'=>'sgd', default=>'' }; @endphp
                            <tr>
                                <td>{{ $item->Ordinal }}</td>
                                <td><div style="font-weight:500;">{{ $item->Product }}</div><div style="font-size:.75rem;color:#999;">{{ $item->ProductChinese }}</div></td>
                                @if (in_array(session('LevelUser'), ['Superuser', 'Supplier']))
                                    <td>{{ $item->Supplier }}</td>
                                @endif
                                <td><span class="badge-cur {{ $kursCls }}">{{ $item->CurrencySW }}</span></td>
                                <td style="text-align:right;">{{ number_format($item->Qty, 2) }} {{ $item->UnitSW }}</td>
                                <td style="text-align:right;font-weight:700;">{{ number_format($item->Price, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid #dbdade;">
                    <label style="font-size:.72rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px;">
                        <i class="fa-solid fa-envelope fa-xs" style="color:#7367f0;margin-right:4px;"></i> Send Email to
                    </label>
                    <input type="text" id="rfqEmailTo" class="form-control form-control-sm" placeholder="email1@supplier.com, email2@supplier.com" style="font-size:.8125rem;">
                    <div style="font-size:.72rem;color:black;margin-top:4px;">
                        <i class="fa-solid fa-circle-info fa-xs"></i> Separate multiple email addresses with commas.
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-vx-out" data-bs-dismiss="modal" style="background:transparent;color:var(--vx-muted);border:1px solid var(--vx-border);border-radius:6px;padding:.4rem .875rem;font-size:.8125rem;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;">
                    <i class="fa-solid fa-xmark fa-sm"></i> Cancel
                </button>
                <button onclick="doSubmit()" style="background:var(--vx-primary);color:#fff;border:none;border-radius:6px;padding:.4rem .875rem;font-size:.8125rem;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;">
                    <i class="fa-solid fa-paper-plane fa-sm"></i> Submit &amp; Send
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
'use strict';

var ID_RFQ = {{ $Header->idRFQ ?? 'null' }};
var ID_PI  = '{{ $Header->SW }}';
var MODE   = '{{ $mode }}';
var savedRemarks = (document.getElementById('rfqRemarks')||{}).value||'';

function hide(id) { var el = document.getElementById(id); if (el) el.classList.add('d-none'); }
function show(id) { var el = document.getElementById(id); if (el) el.classList.remove('d-none'); }

function openLb(src) { document.getElementById('lbImg').src=src; document.getElementById('lbOverlay').classList.add('show'); }
function closeLb() { document.getElementById('lbOverlay').classList.remove('show'); }
document.addEventListener('keydown', function(e) { if(e.key==='Escape') closeLb(); });

// ── Edit Mode ──
function enterEditMode() {
    savedRemarks = (document.getElementById('rfqRemarks')||{}).value||'';
    document.getElementById('rfqRemarks').disabled = false;
    hide('btnEdit'); hide('btnSubmit'); hide('btnPrint');
    show('btnCancelEdit'); show('btnUpdate');
}

function cancelEditMode() {
    var el = document.getElementById('rfqRemarks');
    if (el) { el.value = savedRemarks; el.disabled = true; }
    show('btnEdit'); show('btnSubmit'); show('btnPrint');
    hide('btnCancelEdit'); hide('btnUpdate');
}

// Save Draft — hanya di mode create
function doSave() {
    $.ajax({
        type:'POST', url:'/Buying/RequestQuotation/save',
        contentType:'application/json',
        data:JSON.stringify({
            id_purchaseinquiry: ID_PI,
            remarks: (document.getElementById('rfqRemarks')||{}).value||''
        }),
        headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')},
        beforeSend:function(){ showBlockUI(); },
        success:function(res){
            hideBlockUI();
            Swal.fire({icon:res.success?'success':'error', title:res.success?'Saved!':'Failed', text:res.message})
                .then(function(){ if(res.success) klikProses(ID_PI); });
        },
        error:function(xhr){ hideBlockUI(); Swal.fire({icon:'error',title:'Error',text:xhr?.responseJSON?.message??'Server error'}); }
    });
}

// Update — simpan perubahan remarks
function doUpdate() {
    $.ajax({
        type:'POST', url:'/Buying/RequestQuotation/save',
        contentType:'application/json',
        data:JSON.stringify({
            id_purchaseinquiry: ID_PI,
            remarks: (document.getElementById('rfqRemarks')||{}).value||''
        }),
        headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')},
        beforeSend:function(){ showBlockUI(); },
        success:function(res){
            hideBlockUI();
            Swal.fire({icon:res.success?'success':'error', title:res.success?'Updated!':'Failed', text:res.message})
                .then(function(){ if(res.success) klikProses(ID_PI); });
        },
        error:function(xhr){ hideBlockUI(); Swal.fire({icon:'error',title:'Error',text:xhr?.responseJSON?.message??'Server error'}); }
    });
}

// Open submit modal
function openSubmitModal() {
    new bootstrap.Modal(document.getElementById('rfqModal')).show();
}

// Submit & Send Email
function doSubmit() {
    var emailRaw = (document.getElementById('rfqEmailTo')||{}).value||'';
    $.ajax({
        type:'POST', url:'/Buying/RequestQuotation/submit',
        contentType:'application/json',
        data:JSON.stringify({ id_rfq: ID_RFQ, emails: emailRaw.trim() }),
        headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')},
        beforeSend:function(){ showBlockUI(); },
        success:function(res){
            hideBlockUI();
            bootstrap.Modal.getInstance(document.getElementById('rfqModal'))?.hide();
            Swal.fire({icon:res.success?'success':'error', title:res.success?'RFQ Sent!':'Failed', text:res.message})
                .then(function(){ if(res.success) klikProses(ID_PI); });
        },
        error:function(xhr){ hideBlockUI(); Swal.fire({icon:'error',title:'Error',text:xhr?.responseJSON?.message??'Server error'}); }
    });
}

function doPrint() {
    window.open('/Buying/RequestQuotation/print?id_rfq='+ID_RFQ, '_blank');
}

// Expose
window.openLb = openLb;
window.closeLb = closeLb;
window.doSave = doSave;
window.doUpdate = doUpdate;
window.enterEditMode = enterEditMode;
window.cancelEditMode = cancelEditMode;
window.openSubmitModal = openSubmitModal;
window.doSubmit = doSubmit;
window.doPrint = doPrint;

})();
</script>