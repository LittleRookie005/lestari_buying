{{-- show.blade.php — RPI Final (FULL) --}}

<style>
    :root {
        --vx-primary:       #7367f0;
        --vx-primary-l:     #ebe9fd;
        --vx-primary-d:     #5e50ee;
        --vx-success:       #28c76f;
        --vx-success-l:     #d4f4e2;
        --vx-warning:       #ff9f43;
        --vx-warning-l:     #fff0e0;
        --vx-danger:        #ea5455;
        --vx-danger-l:      #fce4e4;
        --vx-info:          #00cfe8;
        --vx-info-l:        #d9f8fc;
        --vx-body-bg:       #f8f7fa;
        --vx-card:          #ffffff;
        --vx-border:        #dbdade;
        --vx-text:          #444050;
        --vx-muted:         black;
        --vx-heading:       #2c2738;
        --vx-shadow-sm:     0 2px 8px rgba(34,41,47,.08);
        --vx-radius:        6px;
        --vx-radius-lg:     10px;
    }
    * { box-sizing: border-box; }

    /* ── Top Bar ── */
    .rpif-ph { display:flex;align-items:center;justify-content:space-between;padding:.625rem 1.25rem;background:var(--vx-card);border-bottom:1px solid var(--vx-border);flex-wrap:wrap;gap:.5rem; }
    .rpif-ph-left { display:flex;align-items:center;gap:.5rem;flex-wrap:wrap; }
    .rpif-ph .btn-vx { display:inline-flex;align-items:center;gap:.375rem;padding:.4rem .875rem;border-radius:6px;font-size:.8125rem;font-weight:600;cursor:pointer;border:none;white-space:nowrap;transition:background .15s; }
    .rpif-ph .btn-vx-out { background:transparent;color:var(--vx-muted);border:1px solid var(--vx-border);border-radius:6px;padding:.4rem .875rem;font-size:.8125rem;font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;white-space:nowrap;transition:all .15s; }
    .rpif-ph .btn-vx-out:hover { border-color:var(--vx-primary);color:var(--vx-primary); }
    .rpif-ph .btn-vx-save { background:var(--vx-success);color:#fff; }
    .rpif-ph .btn-vx-save:hover { background:#22a85f; }
    .rpif-ph .btn-vx-save:disabled { background:#a8e6c3;cursor:not-allowed; }
    .rpif-ph .btn-vx-update { background:var(--vx-warning);color:#fff; }
    .rpif-ph .btn-vx-update:hover { background:#e68a2e; }
    .rpif-ph .btn-vx-update:disabled { background:#ffd6a0;cursor:not-allowed; }
    .rpif-ph .btn-vx-submit { background:var(--vx-primary);color:#fff; }
    .rpif-ph .btn-vx-submit:hover { background:var(--vx-primary-d);box-shadow:0 4px 12px rgba(115,103,240,.35); }
    .rpif-ph .badge-final-ph { background:var(--vx-success-l);color:#1a6b3c;padding:4px 12px;border-radius:20px;font-size:.75rem;font-weight:600; }

    /* ── Doc Info ── */
    .doc-info { background:var(--vx-card);border-bottom:1px solid var(--vx-border);padding:.875rem 1.25rem; }
    .doc-field label { font-size:.675rem;font-weight:700;color:var(--vx-muted);text-transform:uppercase;letter-spacing:.6px;margin-bottom:2px;display:block; }
    .doc-val { font-size:.875rem;font-weight:600;color:var(--vx-heading); }

    .rpif-remarks-input {
        width:100%; padding:.4rem .7rem; font-size:.825rem;
        border:1px solid var(--vx-border); border-radius:6px;
        color:var(--vx-heading); background:#fff;
        resize:vertical; min-height:44px; max-height:120px;
        transition:border-color .15s, box-shadow .15s;
    }
    .rpif-remarks-input:focus { outline:none; border-color:var(--vx-primary); box-shadow:0 0 0 2px rgba(115,103,240,.12); }
    .rpif-remarks-input:disabled { background:#f8f7fa; color:var(--vx-muted); cursor:not-allowed; }
    .badge-status { display:inline-block;padding:2px 10px;border-radius:20px;font-size:.72rem;font-weight:600; }
    .bs-offer { background:var(--vx-primary-l);color:var(--vx-primary-d); }
    .bs-final { background:var(--vx-success-l);color:var(--vx-success); }
    .bs-draft { background:var(--vx-warning-l);color:var(--vx-warning); }

    /* ── Summary Bar ── */
    .summary-bar { margin:.875rem 1.25rem 0;background:var(--vx-primary-l);border:1px solid #d0cbfb;border-radius:var(--vx-radius);padding:.5rem .875rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.4rem;font-size:.8rem;color:var(--vx-primary-d); }
    .summary-bar .sum-hint { font-size:.72rem;color:var(--vx-primary);font-style:italic; }

    /* ── Items ── */
    .items-wrap { margin:.875rem 1.25rem 1.25rem;display:flex;flex-direction:column;gap:1rem; }

    /* ── Item Group ── */
    .item-group-header { background:linear-gradient(90deg,#f3f1ff,#faf9ff);border-bottom:1px solid #e5e1fd;padding:.625rem 1rem;display:flex;align-items:center;gap:.75rem; }
    .item-no { width:28px;height:28px;background:var(--vx-primary);color:#fff;border-radius:50%;font-size:12px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0; }
    .item-title { font-size:.875rem;font-weight:700;color:var(--vx-heading); }
    .item-subtitle { font-size:.72rem;color:var(--vx-muted); }
    .item-qty { margin-left:auto;font-size:.75rem;color:var(--vx-muted);white-space:nowrap; }
    .item-qty strong { color:var(--vx-primary); }

    /* ── Desktop Table ── */
    .offer-table-wrap { overflow-x:auto; }
    .offer-table { width:100%;border-collapse:collapse;font-size:.8125rem;min-width:640px; }
    .offer-table thead tr { background:#fafafa;border-bottom:1px solid var(--vx-border); }
    .offer-table thead th { padding:.45rem .75rem;font-size:.675rem;font-weight:700;color:var(--vx-muted);text-transform:uppercase;letter-spacing:.5px;white-space:nowrap;text-align:center; }
    .offer-table thead th.th-l { text-align:left; }
    .offer-table tbody tr { border-bottom:1px solid var(--vx-border);transition:background .12s;cursor:pointer; }
    .offer-table tbody tr:last-child { border-bottom:none; }
    .offer-table tbody tr:hover { background:#faf9ff; }
    .offer-table tbody tr.sel-row { background:var(--vx-primary-l);border-left:3px solid var(--vx-primary); }
    .offer-table tbody td { padding:.55rem .75rem;vertical-align:middle;text-align:center;color:var(--vx-text); }
    .offer-table tbody td.td-l { text-align:left; }
    .offer-table tbody tr.row-locked { cursor:default !important; }
    .offer-table tbody tr.row-locked:hover { background:inherit !important; }

    /* ── Mobile Cards ── */
    .offer-cards { display:none;padding:.75rem;gap:.625rem;flex-direction:column; }
    .offer-card { border:1.5px solid var(--vx-border);border-radius:var(--vx-radius);overflow:hidden;transition:border-color .15s,background .15s;cursor:pointer; }
    .offer-card.sel-card { border-color:var(--vx-primary);background:var(--vx-primary-l); }
    .offer-card.card-locked { cursor:default !important;pointer-events:none; }
    .offer-card-top { display:flex;align-items:center;gap:.75rem;padding:.625rem .875rem;border-bottom:1px solid var(--vx-border); }
    .offer-card.sel-card .offer-card-top { border-bottom-color:#d0cbfb; }
    .offer-card-body { padding:.5rem .875rem .625rem;display:grid;grid-template-columns:1fr 1fr;gap:.375rem .75rem; }
    .oc-field label { font-size:.65rem;font-weight:700;color:var(--vx-muted);text-transform:uppercase;letter-spacing:.4px;display:block;margin-bottom:1px; }
    .oc-field .oc-val { font-size:.8rem;color:var(--vx-heading);font-weight:500; }
    .oc-field.full { grid-column:span 2; }
    .offer-card-photos { display:flex;gap:4px;align-items:center; }

    /* ── Photo ── */
    .photo-thumb { width:48px;height:48px;object-fit:cover;border-radius:4px;border:1px solid var(--vx-border);cursor:pointer;transition:transform .15s,box-shadow .15s;flex-shrink:0; }
    .photo-thumb:hover { transform:scale(1.08);box-shadow:0 4px 12px rgba(0,0,0,0.15); }
    .photo-thumb.lg { width:56px;height:56px; }
    .no-photo { width:48px;height:48px;background:#f0f0f0;border-radius:4px;border:1px dashed var(--vx-border);display:flex;align-items:center;justify-content:center;font-size:9px;color:var(--vx-muted);flex-shrink:0;text-align:center;line-height:1.3; }
    .no-photo.lg { width:56px;height:56px; }
    .multi-photo { display:flex;gap:3px;justify-content:center;flex-wrap:wrap; }

    /* ── Badges ── */
    .badge-cur { display:inline-block;background:var(--vx-primary-l);color:var(--vx-primary-d);border-radius:4px;padding:2px 8px;font-size:.72rem;font-weight:700; }
    .badge-cur.rmb { background:#fff0f0;color:#c62828; }
    .badge-cur.usd { background:#e8f5e9;color:#2e7d32; }
    .badge-cur.sgd { background:#e3f2fd;color:#1565c0; }

    /* ── Price ── */
    .price-val { font-weight:700;font-size:.9375rem;color:var(--vx-heading); }
    .price-val.cheap { color:var(--vx-success); }
    .tag-cheap { display:inline-block;background:var(--vx-success-l);color:var(--vx-success);border-radius:10px;padding:1px 6px;font-size:.63rem;font-weight:700;margin-left:3px;vertical-align:middle; }
    .supplier-pill { font-size:.78rem;font-weight:600;color:var(--vx-heading); }

    /* ── Radio ── */
    .radio-offer { width:18px;height:18px;accent-color:var(--vx-primary);cursor:pointer;flex-shrink:0; }
    .radio-offer:disabled { pointer-events:none; }

    /* ── Editable Input ── */
    .input-edit { width:100%;border:1px solid var(--vx-border);border-radius:var(--vx-radius);padding:3px 6px;font-size:.8rem;color:var(--vx-heading);font-weight:600;text-align:center;background:#fff;transition:border-color .15s,box-shadow .15s;min-width:60px; }
    .input-edit:focus { outline:none;border-color:var(--vx-primary);box-shadow:0 0 0 2px rgba(115,103,240,.15); }
    .input-edit:disabled { background:#f5f5f5;color:var(--vx-muted);cursor:not-allowed; }

    /* ── Lightbox ── */
    .lb-overlay { display:none;position:fixed;inset:0;background:rgba(0,0,0,.88);z-index:9999;align-items:center;justify-content:center; }
    .lb-overlay.show { display:flex; }
    .lb-overlay img { max-width:92vw;max-height:88vh;border-radius:8px;object-fit:contain; }
    .lb-close { position:absolute;top:16px;right:20px;color:#fff;font-size:30px;cursor:pointer;opacity:.8;line-height:1; }
    .lb-close:hover { opacity:1; }

    /* ── Confirm Modal ── */
    .rpif-table th { background:#fafafa;font-size:.72rem;color:var(--vx-muted);text-transform:uppercase;letter-spacing:.5px;font-weight:700; }
    .rpif-table td { font-size:.8125rem;vertical-align:middle; }

    .item-group-mobile { display:none;background:var(--vx-card);border:1px solid var(--vx-border);border-radius:var(--vx-radius-lg);overflow:hidden;box-shadow:var(--vx-shadow-sm); }

    /* ── Responsive ── */
    @media (max-width:767px) {
        .offer-table-wrap { display:none !important; }
        .item-group-mobile { display:block !important; }
        .offer-cards { display:flex !important; }
        .summary-bar { flex-direction:column;align-items:flex-start;gap:2px; }
        .sum-hint { display:none; }
        .doc-info-grid { grid-template-columns:1fr 1fr !important; }
    }
    @media (min-width:768px) {
        .item-group-mobile { display:none !important; }
        .offer-table-wrap { display:block; }
    }
    @media (max-width:420px) {
        .items-wrap { margin:.75rem .75rem 1rem; }
        .summary-bar { margin:.75rem .75rem 0; }
        .doc-info { padding:.75rem .875rem; }
        .rpif-ph { padding-left:.875rem;padding-right:.875rem; }
        .offer-card-body { grid-template-columns:1fr; }
        .oc-field.full { grid-column:span 1; }
    }
</style>

{{-- ══════════════════════════════════════════════════════
     TOP BAR
══════════════════════════════════════════════════════ --}}
<div class="rpif-ph js-sticky-toolbar">
    <div class="rpif-ph-left">
        <button class="btn-vx-out" onclick="{{ ($viewOnly ?? false) ? "window.location='/'" : 'klikBack()' }}">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            {{-- <span class="d-none d-sm-inline">Back</span> --}}
            <span class="d-none d-sm-inline">{{ __('labels.back') }}</span>
        </button>

        @if($mode === 'view' || $mode === 'submitted')
            <button class="btn-vx-out" id="btnPrint" onclick="doPrint()">
                <i class="fa-solid fa-print fa-sm"></i>
                {{-- <span class="d-none d-sm-inline">Print</span> --}}
                <span class="d-none d-sm-inline">{{ __('labels.print') }}</span>
            </button>
        @endif

        @if (!($viewOnly ?? false))
            {{-- ── Assign To (gaya ERPNext) — HANYA saat sudah Submitted (Active 'P'); Draft belum boleh assign/kirim email ── --}}
            @if($mode === 'submitted')
                <div class="assign-bar" id="assignSection">
                    <i class="fa-solid fa-user-group assign-inline-icon" title="{{ __('labels.assigned_to') }}"></i>
                    <div class="assign-avatars" id="assignAvatars" onclick="openAssignModal()"></div>
                    <button type="button" class="assign-add-btn" id="assignAddBtn" onclick="openAssignModal()" title="{{ __('labels.assign_a_user') }}">
                        <i class="fa-solid fa-plus"></i>
                    </button>
                </div>
            @endif
        @endif

        @if(!($viewOnly ?? false))
        @if($mode === 'create')
            <button class="btn-vx-out" onclick="doReset()">
                <i class="fa-solid fa-rotate-left fa-sm"></i>
                {{-- <span class="d-none d-sm-inline">Reset</span> --}}
                <span class="d-none d-sm-inline">{{ __('labels.reset') }}</span>
            </button>
            <button class="btn-vx btn-vx-save" id="btnSave" disabled onclick="openConfirmModal('save')">
                {{-- <i class="fa-solid fa-floppy-disk fa-sm"></i> Save Draft --}}
                <i class="fa-solid fa-floppy-disk fa-sm"></i> {{ __('labels.save_draft') }}
            </button>
        @endif

        @if($mode === 'view')
            <button class="btn-vx-out" id="btnEdit" onclick="enterEditMode()">
                {{-- <i class="fa-solid fa-pen fa-sm"></i> Edit --}}
                <i class="fa-solid fa-pen fa-sm"></i> {{ __('labels.edit') }}
            </button>
        @endif

        {{-- Edit mode buttons (JS controlled) --}}
        <button class="btn-vx-out d-none" id="btnResetEdit" onclick="doReset()">
            <i class="fa-solid fa-rotate-left fa-sm"></i>
            {{-- <span class="d-none d-sm-inline">Reset</span> --}}
            <span class="d-none d-sm-inline">{{ __('labels.reset') }}</span>
        </button>
        <button class="btn-vx-out d-none" id="btnCancelEdit" onclick="cancelEditMode()">
            {{-- <i class="fa-solid fa-xmark fa-sm"></i> Cancel --}}
            <i class="fa-solid fa-xmark fa-sm"></i> {{ __('labels.cancel') }}
        </button>
        <button class="btn-vx btn-vx-update d-none" id="btnUpdate" disabled onclick="openConfirmModal('update')">
            {{-- <i class="fa-solid fa-floppy-disk fa-sm"></i> Update --}}
            <i class="fa-solid fa-floppy-disk fa-sm"></i> {{ __('labels.update') }}
        </button>
        @endif
    </div>

    <div>
        @if($mode === 'view' && !($viewOnly ?? false))
            <button class="btn-vx btn-vx-submit" id="btnSubmit" onclick="openConfirmModal('finalize')">
                <i class="fa-solid fa-check-double fa-sm"></i>
                {{-- <span class="d-none d-sm-inline">Finalize</span> --}}
                <span class="d-none d-sm-inline">{{ __('labels.finalize') }}</span>
                {{-- <span class="d-sm-none">Final</span> --}}
                <span class="d-sm-none">{{ __('labels.finalize') }}</span>
            </button>
        @elseif($mode === 'submitted')
            <span class="badge-final-ph">
                {{-- <i class="fa-solid fa-circle-check fa-xs"></i> Finalized --}}
                <i class="fa-solid fa-circle-check fa-xs"></i> {{ __('labels.finalize') }}
            </span>
        @endif
    </div>
</div>

{{-- ── DOC INFO ── --}}
<div class="doc-info">
    <div class="row g-2 doc-info-grid" style="grid-template-columns:repeat(4,1fr);">
        <div class="col-6 col-md doc-field">
            {{-- <label>TransDate</label> --}}
            <label>{{ __('labels.transdate') }}</label>
            <div class="doc-val">{{ $Header->TransDate }}</div>
        </div>
        <div class="col-6 col-md doc-field">
            {{-- <label>Ref. No</label> --}}
            <label>{{ __('labels.doc_no') }}</label>
            <div class="doc-val" style="color:var(--vx-primary);">{{ $Header->Code }}</div>
        </div>
        <div class="col-6 col-md doc-field">
            {{-- <label>Status</label> --}}
            <label>{{ __('labels.status') }}</label>
            {{-- <div class="doc-val">
                @if($Header->Status === 'Submitted')
                    <span class="badge-status bs-final">Submitted</span>
                @elseif($Header->Status === 'Draft')
                    <span class="badge-status bs-draft">Draft</span>
                @else
                    <span class="badge-status bs-offer">New</span>
                @endif
            </div> --}}

            <div class="doc-val">
                @if(empty($Header->Status))
                    {{-- <span class="badge-status bs-offer">New</span> --}}
                    <span class="badge-status bs-offer">{{ __('labels.badge_new') }}</span>
                @elseif($Header->Status === 'Draft')
                    <span class="badge-status bs-draft">{{ __('labels.badge_draft') }}</span>
                @elseif($Header->Status === 'Submitted')
                    <span class="badge-status bs-final">{{ __('labels.badge_submitted') }}</span>
                @elseif($Header->Status === 'Closed')
                    <span class="badge-status bs-final">{{ __('labels.badge_closed') }}</span>
                @else
                    <span class="badge-status bs-final">{{$Header->Status}}</span>
                @endif
            </div>            
        </div>
        <div class="col-6 col-md doc-field">
            {{-- <label>Entry</label> --}}
            <label>{{ __('labels.entry_by') }}</label>
            <div class="doc-val" style="font-size:.78rem;color:var(--vx-muted);font-weight:400;">{{ session('UserEntry') }}</div>
        </div>
    </div>
    <div style="margin-top:.625rem;">
        <div class="doc-field">
            {{-- <label>Remarks</label> --}}
            <label>{{ __('labels.remarks') }}</label>
            <textarea id="rpifRemarks" class="rpif-remarks-input"
                {{ ($mode === 'submitted') ? 'disabled' : '' }}>{{ $Header->Remarks ?? '' }}</textarea>
        </div>
    </div>
</div>

{{-- ── SUMMARY BAR ── --}}
<div class="summary-bar">
    <div class="d-flex gap-3 flex-wrap">
        <span>{{ __('labels.total_item') }}: <strong>{{ $countItems }}</strong></span>
        <span>{{ __('labels.selected') }}: <strong id="selCount">0</strong> / <strong>{{ $countItems }}</strong></span>
        {{-- <span>Received Quotations: <strong style="color:var(--vx-primary);">{{ $countDetails }}</strong></span> --}}
    </div>
    {{-- <div class="sum-hint"><i class="fa-solid fa-circle-info fa-xs"></i> Select one quotation for each item, then save or finalize.</div> --}}
    <div class="sum-hint"><i class="fa-solid fa-circle-info fa-xs"></i> {{ __('messages.select_one_for_each_item') }}</div>
</div>
{{-- <div class="summary-bar">
    <div class="d-flex gap-3 flex-wrap">
        <span>Total Item: <strong>{{ $countItems }}</strong></span>
        <span>Selected: <strong id="selCount">0</strong> / <strong>{{ $countItems }}</strong></span>
        <span>Received Quotations: <strong style="color:var(--vx-primary);">{{ $countDetails }}</strong></span>
    </div>
    <div class="sum-hint"><i class="fa-solid fa-circle-info fa-xs"></i> Select one quotation for each item, then save or finalize.</div>
</div> --}}

{{-- ── ITEMS ── --}}
<div class="items-wrap" id="itemsWrap">

    {{-- ══ DESKTOP TABLE ══ --}}
    <div class="offer-table-wrap" style="border:1px solid var(--vx-border);border-radius:var(--vx-radius-lg);overflow:hidden;">
        <table class="offer-table" style="min-width:700px;">
            <thead>
                <tr>
                    <th style="width:36px;">{{ __('labels.select') }}</th>
                    <th style="width:36px;">{{ __('labels.no') }}</th>
                    <th style="width:60px;">{{ __('labels.photo_rpi') }}</th>
                    <th style="width:80px;">{{ __('labels.photo_supplier') }}</th>
                    <th class="th-l" style="min-width:100px;">{{ __('labels.product') }}</th>
                    <th class="th-l" style="min-width:90px;">{{ __('labels.product_chinese_name') }}</th>
                    <th style="width:50px;">{{ __('labels.qty') }}</th>
                    <th style="width:50px;">{{ __('labels.uom') }}</th>
                    <th style="width:60px;">{{ __('labels.cur') }}</th>
                    <th style="width:90px;">{{ __('labels.price') }}</th>
                    <th class="th-l" style="min-width:100px;">{{ __('labels.supplier') }}</th>
                    <th class="th-l" style="min-width:80px;">{{ __('labels.note') }}</th>
                    <th style="width:40px;"></th>
                </tr>
                {{-- <tr>
                    <th style="width:36px;">Select</th>
                    <th style="width:36px;">No</th>
                    <th style="width:60px;">Photo RPI</th>
                    <th style="width:80px;">Photo Supplier</th>
                    <th class="th-l" style="min-width:100px;">Product</th>
                    <th class="th-l" style="min-width:90px;">Chinese</th>
                    <th style="width:50px;">Qty</th>
                    <th style="width:50px;">UOM</th>
                    <th style="width:60px;">Cur.</th>
                    <th style="width:90px;">Price</th>
                    <th class="th-l" style="min-width:100px;">Supplier</th>
                    <th class="th-l" style="min-width:80px;">Note</th>
                    <th style="width:40px;"></th>
                </tr> --}}
            </thead>
            <tbody>
                @foreach ($items as $item)
                <tr style="background:linear-gradient(90deg,#f3f1ff,#faf9ff);border-top:2px solid #e5e1fd;">
                    <td colspan="12" style="padding:.5rem 1rem;">
                        <div style="display:flex;align-items:center;gap:.625rem;">
                            <div class="item-no">{{ $item->Ordinal }}</div>
                            <div>
                                <div class="item-title">{{ $item->Product }}</div>
                                {{-- <div class="item-subtitle">{{ $item->ProdChinese }} · {{ $item->CountOffers }} offers</div> --}}
                                <div class="item-subtitle">{{ $item->ProdChinese }} · {{ $item->CountOffers }} {{ __('labels.offers') }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="padding:.5rem .75rem;text-align:center;vertical-align:middle;">
                        <button class="btn-del-group" data-item="{{ $item->Ordinal }}"
                            onclick="deleteItemGroup({{ $item->Ordinal }})"
                            style="display:none;width:28px;height:28px;border:none;border-radius:50%;
                                background:#fee2e2;color:#dc2626;cursor:pointer;font-size:12px;
                                align-items:center;justify-content:center;">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                    {{-- <td colspan="12" style="padding:.5rem 1rem;">
                        <div style="display:flex;align-items:center;gap:.625rem;">
                            <div class="item-no">{{ $item->Ordinal }}</div>
                            <div>
                                <div class="item-title">{{ $item->Product }}</div>
                                <div class="item-subtitle">{{ $item->ProdChinese }} · {{ $item->CountOffers }} offers</div>
                            </div>
                        </div>
                    </td> --}}
                </tr>
                @foreach ($item->Detail as $detail)
                    @php
                        $chinesePhotos = json_decode($detail->PhotoChinese ?? '[]', true);
                        if (!is_array($chinesePhotos)) $chinesePhotos = $detail->PhotoChinese ? [$detail->PhotoChinese] : [];
                        $kursCls = match(strtolower($detail->Kurs)) { 'usd'=>'usd', 'rmb','cny'=>'rmb', 'sgd'=>'sgd', default=>'' };
                    @endphp
                    <tr data-row="{{ $item->Ordinal }}-{{ $detail->Ordinal }}"
                        onclick="selectRow('item_{{ $item->Ordinal }}','{{ $item->Ordinal }}-{{ $detail->Ordinal }}',this)">
                        <td><input type="radio" class="radio-offer" name="item_{{ $item->Ordinal }}" value="{{ $item->Ordinal }}-{{ $detail->Ordinal }}"></td>
                        <td class="text-muted" style="font-size:.75rem;">{{ $item->Ordinal }}.{{ $detail->Ordinal }}</td>
                        <td>
                            @if($item->Photo)
                                <img class="photo-thumb" src="{{ asset('upload/PurchaseInquiry/Photo/' . $item->Photo) }}" onclick="event.stopPropagation();openLb(this.src)" onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                            @else
                                <div class="no-photo">No<br>Photo</div>
                            @endif
                        </td>
                        <td>
                            <div class="multi-photo">
                                @forelse($chinesePhotos as $photo)
                                    <img class="photo-thumb" src="{{ asset('upload/SupplierOffer/Photo/' . $photo) }}" onclick="event.stopPropagation();openLb(this.src)" onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                                @empty
                                    <div class="no-photo">No<br>Photo</div>
                                @endforelse
                            </div>
                        </td>
                        <td class="td-l">{{ $item->Product }}</td>
                        <td class="td-l">{{ $item->ProdChinese }}</td>
                        <td><input type="text" inputmode="decimal" class="input-edit qty-input js-num" data-row="{{ $item->Ordinal }}-{{ $detail->Ordinal }}" value="{{ $item->Qty }}" min="0.01" step="0.01" onclick="event.stopPropagation()" oninput="updateSel('{{ $item->Ordinal }}-{{ $detail->Ordinal }}','qty',this.value)"></td>
                        <td>{{ $item->UOM }}</td>
                        <td><span class="badge-cur {{ $kursCls }}">{{ $detail->Kurs }}</span></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:4px;justify-content:center;">
                                <input type="text" inputmode="decimal" class="input-edit price-input js-num" data-row="{{ $item->Ordinal }}-{{ $detail->Ordinal }}" value="{{ $detail->Price }}" min="0" step="0.01" style="width:80px;flex-shrink:0;" onclick="event.stopPropagation()" oninput="updateSel('{{ $item->Ordinal }}-{{ $detail->Ordinal }}','price',this.value)">
                                {{-- <span style="width:52px;flex-shrink:0;">@if($detail->IsCheapest)<span class="tag-cheap">Cheapest</span>@endif</span> --}}
                                <span style="width:52px;flex-shrink:0;">@if($detail->IsCheapest)<span class="tag-cheap">{{ __('labels.cheapest') }}</span>@endif</span>
                            </div>
                        </td>
                        <td class="td-l">{{ $detail->Supplier }}</td>
                        <td class="td-l text-muted" style="font-size:.75rem;">{{ $detail->Note ?? '-' }}</td>
                        <td></td>
                    </tr>
                @endforeach
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- ══ MOBILE CARDS ══ --}}
    @foreach ($items as $item)
    <div class="item-group-mobile" data-item="{{ $item->Ordinal }}" style="margin-bottom:1rem;">
        <div class="item-group-header">
            <div class="item-no">{{ $item->Ordinal }}</div>
            <div>
                <div class="item-title">{{ $item->Product }}</div>
                {{-- <div class="item-subtitle">{{ $item->ProdChinese }} · {{ $item->CountOffers }} Offer</div> --}}
                <div class="item-subtitle">{{ $item->ProdChinese }} · {{ $item->CountOffers }} {{ __('labels.offers') }}</div>
            </div>
            {{-- <div class="item-qty">Qty: <strong>{{ $item->Qty }}</strong> {{ $item->UOM }}</div> --}}
        </div>
        <div class="offer-cards" style="display:flex;">
            @foreach($item->Detail as $detail)
            @php
                $kursCls = match(strtolower($detail->Kurs)) { 'usd'=>'usd', 'rmb','cny'=>'rmb', 'sgd'=>'sgd', default=>'' };
                $chinesePhotos = json_decode($detail->PhotoChinese ?? '[]', true);
                if (!is_array($chinesePhotos)) $chinesePhotos = $detail->PhotoChinese ? [$detail->PhotoChinese] : [];
            @endphp
            <div class="offer-card" data-row="{{ $item->Ordinal }}-{{ $detail->Ordinal }}" onclick="selectCard('item_{{ $item->Ordinal }}','{{ $item->Ordinal }}-{{ $detail->Ordinal }}',this)">
                <div class="offer-card-top">
                    <input type="radio" class="radio-offer" name="mob_item_{{ $item->Ordinal }}" value="{{ $item->Ordinal }}-{{ $detail->Ordinal }}" onclick="event.stopPropagation()">
                    <div class="offer-card-photos">
                        @if($item->Photo)<img class="photo-thumb lg" src="{{ asset('upload/PurchaseInquiry/Photo/' . $item->Photo) }}" onclick="event.stopPropagation();openLb(this.src)" onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">@else<div class="no-photo lg">No<br>Photo</div>@endif
                        @forelse($chinesePhotos as $photo)<img class="photo-thumb lg" src="{{ asset('upload/SupplierOffer/Photo/' . $photo) }}" onclick="event.stopPropagation();openLb(this.src)" onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">@empty<div class="no-photo lg">No<br>Photo</div>@endforelse
                    </div>
                    <div style="flex:1;min-width:0;"><div class="supplier-pill">{{ $detail->Supplier }}</div><div style="margin-top:3px;"><span class="badge-cur {{ $kursCls }}">{{ $detail->Kurs }}</span></div></div>
                    <div style="text-align:right;"><div class="price-val {{ $detail->IsCheapest ? 'cheap' : '' }}">{{ \App\Helpers\NumberParser::fmt($detail->Price) }}</div>@if($detail->IsCheapest)<div><span class="tag-cheap">{{ __('labels.cheapest') }}</span></div>@endif</div>
                </div>
                <div class="offer-card-body">
                    <div class="oc-field"><label>{{ __('labels.no') }}</label><div class="oc-val text-muted">{{ $item->Ordinal }}.{{ $detail->Ordinal }}</div></div>
                    <div class="oc-field"><label>{{ __('labels.product') }}</label><div class="oc-val">{{ $item->ProdChinese }}</div></div>
                    <div class="oc-field"><label>{{ __('labels.qty') }}</label><input type="text" inputmode="decimal" class="input-edit qty-input js-num" data-row="{{ $item->Ordinal }}-{{ $detail->Ordinal }}" value="{{ $item->Qty }}" min="0.01" step="0.01" onclick="event.stopPropagation()" oninput="updateSel('{{ $item->Ordinal }}-{{ $detail->Ordinal }}','qty',this.value)"></div>
                    <div class="oc-field"><label>{{ __('labels.price') }} ({{ $detail->Kurs }})</label><input type="text" inputmode="decimal" class="input-edit price-input js-num" data-row="{{ $item->Ordinal }}-{{ $detail->Ordinal }}" value="{{ $detail->Price }}" min="0" step="0.01" onclick="event.stopPropagation()" oninput="updateSel('{{ $item->Ordinal }}-{{ $detail->Ordinal }}','price',this.value)"></div>
                    @if($detail->Note)<div class="oc-field full"><label>{{ __('labels.note') }}</label><div class="oc-val text-muted">{{ $detail->Note }}</div></div>@endif
                </div>
                {{-- <div class="offer-card-body">
                    <div class="oc-field"><label>No</label><div class="oc-val text-muted">{{ $item->Ordinal }}.{{ $detail->Ordinal }}</div></div>
                    <div class="oc-field"><label>Product</label><div class="oc-val">{{ $item->ProdChinese }}</div></div>
                    <div class="oc-field"><label>Qty</label><input type="text" inputmode="decimal" class="input-edit qty-input js-num" data-row="{{ $item->Ordinal }}-{{ $detail->Ordinal }}" value="{{ $item->Qty }}" min="0.01" step="0.01" onclick="event.stopPropagation()" oninput="updateSel('{{ $item->Ordinal }}-{{ $detail->Ordinal }}','qty',this.value)"></div>
                    <div class="oc-field"><label>Price ({{ $detail->Kurs }})</label><input type="text" inputmode="decimal" class="input-edit price-input js-num" data-row="{{ $item->Ordinal }}-{{ $detail->Ordinal }}" value="{{ $detail->Price }}" min="0" step="0.01" onclick="event.stopPropagation()" oninput="updateSel('{{ $item->Ordinal }}-{{ $detail->Ordinal }}','price',this.value)"></div>
                    @if($detail->Note)<div class="oc-field full"><label>Note</label><div class="oc-val text-muted">{{ $detail->Note }}</div></div>@endif
                </div> --}}
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
</div>

{{-- ── LIGHTBOX ── --}}
<div class="lb-overlay" id="lbOverlay" onclick="closeLb()">
    <span class="lb-close">&times;</span>
    <img id="lbImg" src="" alt="Preview">
</div>

{{-- ── CONFIRM MODAL ── --}}
<div class="modal fade" id="rpifModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:10px;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-6" id="rpifModalTitle">{{ __('messages.confirmation') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3" style="font-size:.8rem;" id="rpifModalDesc"></p>
                <div class="table-responsive">
                    <table class="table table-bordered rpif-table">
                        <thead><tr><th>{{ __('labels.no') }}</th><th>{{ __('labels.product') }}</th><th>{{ __('labels.supplier') }}</th><th>{{ __('labels.currency') }}</th><th>{{ __('labels.qty') }}</th><th>{{ __('labels.price') }}</th></tr></thead>
                        <tbody id="rpifBody"></tbody>
                    </table>
                </div>
                <div id="emailSection" style="display:none;"></div>
            </div>
            <div class="modal-footer">
                <button class="btn-vx-out" data-bs-dismiss="modal" style="background:transparent;color:var(--vx-muted);border:1px solid var(--vx-border);border-radius:6px;padding:.4rem .875rem;font-size:.8125rem;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;">
                    {{-- <i class="fa-solid fa-xmark fa-sm"></i> Cancel --}}
                    <i class="fa-solid fa-xmark fa-sm"></i> {{ __('labels.cancel') }}
                </button>
                <button class="btn-vx" id="rpifModalAction" style="background:var(--vx-primary);color:#fff;border:none;border-radius:6px;padding:.4rem .875rem;font-size:.8125rem;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;">{{ __('labels.confirm') }}</button>
                {{-- <button class="btn-vx" id="rpifModalAction" style="background:var(--vx-primary);color:#fff;border:none;border-radius:6px;padding:.4rem .875rem;font-size:.8125rem;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;">Confirm</button> --}}
            </div>
        </div>
    </div>
</div>

{{-- ── Modal Assignments (gaya ERPNext) — tanpa remove/reopen & tanpa assign-by ── --}}
<div class="assign-modal-overlay d-none" id="assignModal" onclick="if(event.target===this) closeAssignModal()">
    <div class="assign-modal">
        <div class="assign-modal-head">
            <span>{{ __('labels.assignments') }}</span>
            <button type="button" class="assign-modal-close" onclick="closeAssignModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="assign-modal-body">
            <label class="assign-modal-label">{{ __('labels.assign_a_user') }}</label>
            <div class="assign-input-row">
                <input type="email" id="assignEmailInput" class="assign-input" placeholder="email1@example.com, email2@example.com" onkeydown="if(event.key==='Enter'){event.preventDefault();submitAssign();}">
                <button type="button" class="assign-input-add" id="assignSubmitBtn" onclick="submitAssign()">{{ __('labels.add') }}</button>
            </div>
            <div class="assign-modal-note">
                <i class="fa-solid fa-circle-info"></i> {{ __('labels.email_auto_sent_note') }}
            </div>
            <div class="assign-list" id="assignList"></div>
        </div>
    </div>
</div>

<script>
(function () {
'use strict';

var TOTAL     = {{ $countItems }};
var ID_RPIF   = {{ $Header->idRPIF ?? 'null' }};
var ID_PI     = '{{ $Header->SW }}';
var ID_SO     = {{ $Header->idSO }};   // partial offer: form dibuka per Supplier Offer
var INIT_MODE = '{{ $mode }}';

var sel  = {};
var data = @json($jsData);
var saved = @json($savedSelections ?? []);
var currentMode = INIT_MODE;

// ── INIT ──
(function init() {
    if (currentMode === 'view' || currentMode === 'submitted') {
        restoreSaved();
        setAllDisabled(true);
    }
    refreshDeleteButtons();
    updateUI();
})();

// Tampilkan tombol delete hanya saat mode create/edit
function refreshDeleteButtons() {
    var canDel = (currentMode === 'create' || currentMode === 'edit');
    document.querySelectorAll('.btn-del-group').forEach(function(btn) {
        btn.style.display = canDel ? 'inline-flex' : 'none';
    });
}

function deleteItemGroup(itemOrdinal) {
    var remainingItems = document.querySelectorAll('.btn-del-group').length;
    if (remainingItems <= 1) {
        Swal.fire({
            icon: 'warning',
            title: lang.cannot_remove,
            text: lang.at_least_one_remain,
            timer: 1500,
            showConfirmButton: false
        });
        // Swal.fire({
        //     icon: 'warning',
        //     title: 'Cannot remove',
        //     text: 'At least one item must remain.',
        //     timer: 1500,
        //     showConfirmButton: false
        // });
        return;
    }

    Swal.fire({
        icon: 'warning',
        title: lang.remove_this_item,
        text: lang.all_offers_for_item+ ' ' + itemOrdinal + ' '+ lang.will_be_removed,
        showCancelButton: true,
        confirmButtonText: lang.yes_remove,
        cancelButtonText: lang.cancel,
        confirmButtonColor: '#dc2626',
        buttonsStyling: false,
        // icon: 'warning',
        // title: 'Remove this item?',
        // text: 'All offers for item no. ' + itemOrdinal + ' will be removed.',
        // showCancelButton: true,
        // confirmButtonText: 'Yes, remove',
        // cancelButtonText: 'Cancel',
        // confirmButtonColor: '#dc2626',
        // buttonsStyling: false,

        customClass: {
            confirmButton: 'btn btn-success',
            cancelButton: 'btn btn-outline-secondary me-2'
        },
    }).then(function(result) {
        if (!result.isConfirmed) return;

        // Hapus dari sel object
        delete sel[itemOrdinal];

        // Hapus dari data object semua key yang item-nya sama
        Object.keys(data).forEach(function(rowKey) {
            if (data[rowKey].item == itemOrdinal) {
                delete data[rowKey];
            }
        });

        // Hapus rows dari DOM — group header + semua detail rows
        document.querySelectorAll('tr[data-row]').forEach(function(tr) {
            var parts = tr.dataset.row.split('-');
            if (parseInt(parts[0]) === itemOrdinal) tr.remove();
        });
        // Hapus group header row (yang tidak punya data-row)
        document.querySelectorAll('.btn-del-group[data-item="' + itemOrdinal + '"]').forEach(function(btn) {
            btn.closest('tr').remove();
        });

        // Hapus mobile card group
        var mobileGroup = document.querySelector('.item-group-mobile[data-item="' + itemOrdinal + '"]');
        if (mobileGroup) mobileGroup.remove();

        // Update TOTAL dan summary
        TOTAL = TOTAL - 1;
        updateUI();

        // Update nomor selCount di summary bar
        var totalEl = document.querySelector('.summary-bar strong:first-child');
        if (totalEl) totalEl.textContent = TOTAL;
    });
}

// Expose ke global
window.deleteItemGroup = deleteItemGroup;

function restoreSaved() {
    Object.keys(saved).forEach(function(rowKey) {
        var s = saved[rowKey];
        if (!data[rowKey]) return;
        var d = data[rowKey];
        document.querySelectorAll('.qty-input[data-row="'+rowKey+'"]').forEach(function(el) { el.value = NumFmt.format(s.Qty); el.dataset.numfmt = '1'; });
        document.querySelectorAll('.price-input[data-row="'+rowKey+'"]').forEach(function(el) { el.value = NumFmt.format(s.Price); el.dataset.numfmt = '1'; });
        data[rowKey].qty = NumFmt.parse(s.Qty);
        data[rowKey].price_raw = NumFmt.parse(s.Price);
        sel[d.item] = Object.assign({}, data[rowKey], { key: rowKey });
        highlightRow(rowKey, true);
    });
}

function highlightRow(rowKey, checked) {
    var tr = document.querySelector('tr[data-row="'+rowKey+'"]');
    if (tr) { tr.classList.toggle('sel-row', checked); var r = tr.querySelector('input[type=radio]'); if (r) r.checked = checked; }
    var card = document.querySelector('.offer-card[data-row="'+rowKey+'"]');
    if (card) { card.classList.toggle('sel-card', checked); var r2 = card.querySelector('input[type=radio]'); if (r2) r2.checked = checked; }
}

function setAllDisabled(disabled) {
    document.querySelectorAll('.radio-offer').forEach(function(el) { el.disabled = disabled; el.style.cursor = disabled ? 'not-allowed' : 'pointer'; el.style.opacity = disabled ? '0.4' : '1'; });
    document.querySelectorAll('.qty-input, .price-input').forEach(function(el) { el.disabled = disabled; });
    document.querySelectorAll('tr[data-row]').forEach(function(r) { r.classList.toggle('row-locked', disabled); });
    document.querySelectorAll('.offer-card').forEach(function(c) { c.classList.toggle('card-locked', disabled); c.style.pointerEvents = disabled ? 'none' : ''; c.style.cursor = disabled ? 'default' : 'pointer'; });
    var remarks = document.getElementById('rpifRemarks');
    if (remarks) remarks.disabled = disabled;
}

function canSelect() { return currentMode === 'create' || currentMode === 'edit'; }

function selectRow(name, val, tr) {
    if (!canSelect()) return;
    var d = data[val]; sel[d.item] = Object.assign({}, d, { key: val });
    document.querySelectorAll('tr[data-row]').forEach(function(r) { if (data[r.dataset.row] && data[r.dataset.row].item === d.item) r.classList.remove('sel-row'); });
    tr.classList.add('sel-row'); tr.querySelector('input[type=radio]').checked = true; updateUI();
}

function selectCard(name, val, card) {
    if (!canSelect()) return;
    var d = data[val]; sel[d.item] = Object.assign({}, d, { key: val });
    card.closest('.offer-cards').querySelectorAll('.offer-card').forEach(function(c) { c.classList.remove('sel-card'); });
    card.classList.add('sel-card'); card.querySelector('input[type=radio]').checked = true; updateUI();
}

function enterEditMode() {
    currentMode = 'edit';
    setAllDisabled(false);
    refreshDeleteButtons();
    hide('btnEdit'); hide('btnSubmit'); hide('btnPrint');
    show('btnResetEdit'); show('btnCancelEdit'); show('btnUpdate');
    updateUI();
}

function cancelEditMode() {
    currentMode = 'view';
    hardReset(); restoreSaved(); setAllDisabled(true);
    refreshDeleteButtons();
    show('btnEdit'); show('btnSubmit'); show('btnPrint');
    hide('btnResetEdit'); hide('btnCancelEdit'); hide('btnUpdate');
}

function hide(id) { var el = document.getElementById(id); if (el) el.classList.add('d-none'); }
function show(id) { var el = document.getElementById(id); if (el) el.classList.remove('d-none'); }

function doReset() {
    if (!canSelect()) return;
    hardReset(); updateUI();
}

function hardReset() {
    document.querySelectorAll('.radio-offer').forEach(function(r) { r.checked = false; });
    document.querySelectorAll('tr[data-row]').forEach(function(r) { r.classList.remove('sel-row'); });
    document.querySelectorAll('.offer-card').forEach(function(c) { c.classList.remove('sel-card'); });
    Object.keys(data).forEach(function(rowKey) {
        var d = data[rowKey];
        document.querySelectorAll('.qty-input[data-row="'+rowKey+'"]').forEach(function(el) { el.value = NumFmt.format(d.qty_original); el.dataset.numfmt = '1'; });
        document.querySelectorAll('.price-input[data-row="'+rowKey+'"]').forEach(function(el) { el.value = NumFmt.format(d.price_original); el.dataset.numfmt = '1'; });
        data[rowKey].qty = d.qty_original; data[rowKey].price_raw = d.price_original;
    });
    for (var k in sel) delete sel[k];
}

function updateUI() {
    var cnt = Object.keys(sel).length;
    var elCount = document.getElementById('selCount');
    if (elCount) elCount.textContent = cnt;
    var allSelected = cnt === TOTAL;
    var btnSave = document.getElementById('btnSave');
    var btnUpdate = document.getElementById('btnUpdate');
    if (btnSave) btnSave.disabled = !allSelected;
    if (btnUpdate) btnUpdate.disabled = !allSelected;
}

function updateSel(rowKey, field, value) {
    var d = data[rowKey]; if (!d) return;
    if (field === 'qty') data[rowKey].qty = NumFmt.parse(value) || 0;
    if (field === 'price') data[rowKey].price_raw = NumFmt.parse(value) || 0;
    if (sel[d.item] && sel[d.item].key === rowKey) {
        if (field === 'qty') sel[d.item].qty = NumFmt.parse(value) || 0;
        if (field === 'price') sel[d.item].price_raw = NumFmt.parse(value) || 0;
    }
}

function buildPayload() {
    return {
        id_purchaseinquiry: ID_PI,
        id_supplier_offer: ID_SO,
        remarks: (document.getElementById('rpifRemarks') || {}).value || '',
        selections: Object.keys(sel).sort(function(a,b){return a-b;}).map(function(itemNo) {
            var d = sel[itemNo];
            var qtyEl = document.querySelector('.qty-input[data-row="'+d.key+'"]');
            var prEl  = document.querySelector('.price-input[data-row="'+d.key+'"]');
            return { item_ordinal:d.item, link_id:d.linkID, link_ord:d.linkOrd, detail_ordinal:d.detailOrd, supplier:d.supplier, currency:d.cur, qty:qtyEl?NumFmt.parse(qtyEl.value):d.qty, price:prEl?NumFmt.parse(prEl.value):d.price_raw, product:d.product_name, product_chinese:d.chinese_name, uom:d.uom };
        })
    };
}

function openConfirmModal(mode) {
    var cfg = {
        save:     { title:lang.save_draft, desc:lang.selection_save_draft, btn:lang.save_draft,  icon:'fa-floppy-disk', fn:doSave },
        update:   { title:lang.update,     desc:lang.data_will_update,            btn:lang.update,       icon:'fa-floppy-disk', fn:doSave },
        finalize: { title:lang.finalize,         desc:lang.final_selection_msg, btn:lang.finalize, icon:'fa-check-double', fn:doFinalize }
    };
    // var cfg = {
    //     save:     { title:'Save RPI Final Draft', desc:'The following selections will be saved as draft:', btn:'Save Draft',  icon:'fa-floppy-disk', fn:doSave },
    //     update:   { title:'Update RPI Final',     desc:'The RPI Final data will be updated:',            btn:'Update',       icon:'fa-floppy-disk', fn:doSave },
    //     finalize: { title:'Finalize RPI',         desc:'The following selections will be finalized. This action cannot be undone:', btn:'Finalize', icon:'fa-check-double', fn:doFinalize }
    // };
    var c = cfg[mode];
    document.getElementById('rpifModalTitle').textContent = c.title;
    document.getElementById('rpifModalDesc').textContent = c.desc;
    var btn = document.getElementById('rpifModalAction');
    btn.innerHTML = '<i class="fa-solid '+c.icon+' fa-sm"></i> '+c.btn;
    btn.onclick = c.fn;

    // Set button color
    if (mode === 'finalize') {
        btn.style.background = 'var(--vx-success)';
    } else {
        btn.style.background = 'var(--vx-primary)';
    }

    var tbody = document.getElementById('rpifBody'); tbody.innerHTML = '';
    var rows = (mode === 'finalize' && currentMode === 'view') ? Object.values(saved) : Object.keys(sel).sort(function(a,b){return a-b;}).map(function(k){return sel[k];});

    rows.forEach(function(d, i) {
        var rowKey = d.key || null;
        var produk = d.product_name || d.Product || '';
        var chinese = d.chinese_name || d.ProductChinese || '';
        var sup = d.supplier || d.Supplier || '';
        var cur = d.cur || d.Currency || '';
        var uom = d.uom || d.UOM || '';
        var qty = rowKey ? NumFmt.parse((document.querySelector('.qty-input[data-row="'+rowKey+'"]')||{}).value || d.qty || d.Qty || 0) : NumFmt.parse(d.Qty || d.qty || 0);
        var price = rowKey ? NumFmt.parse((document.querySelector('.price-input[data-row="'+rowKey+'"]')||{}).value || d.price_raw || d.Price || 0) : NumFmt.parse(d.Price || d.price_raw || 0);
        tbody.innerHTML += '<tr><td>'+(i+1)+'</td><td><div style="font-weight:500;">'+produk+'</div><div style="font-size:.75rem;color:var(--vx-muted);">'+chinese+'</div></td><td>'+sup+'</td><td><span class="badge-cur '+cur.toLowerCase()+'">'+cur+'</span></td><td style="text-align:right;">'+NumFmt.format(qty)+' '+uom+'</td><td style="text-align:right;font-weight:700;">'+NumFmt.format(price)+'</td></tr>';
    });

    var emailSection = document.getElementById('emailSection');
    if (mode === 'finalize') {
        emailSection.style.display = 'block';
        emailSection.innerHTML = `<div style="margin-top:1rem;padding-top:1rem;border-top:1px solid #dbdade;"><label style="font-size:.72rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px;"><i class="fa-solid fa-envelope fa-xs" style="color:#28c76f;margin-right:4px;"></i> ${lang.email_notif_msg}</label><input type="text" id="rpifEmailTo" class="form-control form-control-sm" placeholder="email1@example.com, email2@example.com" style="font-size:.8125rem;"><div style="font-size:.72rem;color:black;margin-top:4px;"><i class="fa-solid fa-circle-info fa-xs"></i>${lang.multiple_email_msg}</div></div>`;
        // emailSection.innerHTML = '<div style="margin-top:1rem;padding-top:1rem;border-top:1px solid #dbdade;"><label style="font-size:.72rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px;"><i class="fa-solid fa-envelope fa-xs" style="color:#28c76f;margin-right:4px;"></i> Send Email Notification (Optional)</label><input type="text" id="rpifEmailTo" class="form-control form-control-sm" placeholder="email1@example.com, email2@example.com" style="font-size:.8125rem;"><div style="font-size:.72rem;color:black;margin-top:4px;"><i class="fa-solid fa-circle-info fa-xs"></i> Separate multiple email addresses with commas. Leave blank to skip sending emails.</div></div>';
    } else { emailSection.style.display = 'none'; emailSection.innerHTML = ''; }

    new bootstrap.Modal(document.getElementById('rpifModal')).show();
}

function doSave() {
    
    $.ajax({ 
        type: 'POST', 
        url: '/Buying/RPIFinal/save', 
        contentType: 'application/json', 
        data: JSON.stringify(buildPayload()), 
        headers:{
            'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
        }, 
        beforeSend: function(){
            showBlockUI();
        },
        success: function(res){ 
            hideBlockUI(); 
            bootstrap.Modal.getInstance(document.getElementById('rpifModal'))?.hide(); 
            Swal.fire({
                icon:res.success?'success':'error',
                // title:res.success?'Success!':'Failed',
                title:res.success?lang.success:lang.failed,
                text:res.message
            }).then(
                function(){if(res.success) klikProses(ID_SO);
            });
        },
        // error:function(xhr){ hideBlockUI(); Swal.fire({icon:'error',title:'Error',text:xhr?.responseJSON?.message??'Server error'}); }
        error:function(xhr){ hideBlockUI(); Swal.fire({icon:'error',title:lang.error,text:xhr?.responseJSON?.message??lang.server_error}); }
    });
}

function doFinalize() {
    var emailRaw = (document.getElementById('rpifEmailTo')||{}).value||'';
    $.ajax({ 
        type:'POST', 
        url:'/Buying/RPIFinal/submit', 
        contentType:'application/json', 
        data:JSON.stringify({id_rpif:ID_RPIF,emails:emailRaw.trim()}), 
        headers:{'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')}, 
        beforeSend:function(){
            showBlockUI();
        },
        success:function(res){ 
            hideBlockUI(); 
            bootstrap.Modal.getInstance(document.getElementById('rpifModal'))?.hide(); 
            Swal.fire({
                icon:res.success?'success':'error',
                // title:res.success?'RPI Finalized!':'Failed',
                title:res.success?lang.finalize:lang.failed,
                text:res.message}).then(function(){
                    if(res.success) klikProses(ID_SO);
                });
            },
        error:function(xhr){ hideBlockUI(); Swal.fire({icon:'error',title:lang.error,text:xhr?.responseJSON?.message??lang.server_error}); }
    });
}

function doPrint() { 
    window.open('/Buying/RPIFinal/print?id_rpif='+ID_RPIF, '_blank'); 
}

function openLb(src) { document.getElementById('lbImg').src=src; document.getElementById('lbOverlay').classList.add('show'); }
function closeLb() { document.getElementById('lbOverlay').classList.remove('show'); }
document.addEventListener('keydown', function(e) { if(e.key==='Escape') closeLb(); });

// Expose to global
window.selectRow = selectRow;
window.selectCard = selectCard;
window.updateSel = updateSel;
window.openLb = openLb;
window.closeLb = closeLb;
window.doReset = doReset;
window.enterEditMode = enterEditMode;
window.cancelEditMode = cancelEditMode;
window.openConfirmModal = openConfirmModal;
window.doPrint = doPrint;

/* ══════════════════════════════════════════
   Assign To (gaya ERPNext) — TANPA remove/reopen & TANPA assign-by
══════════════════════════════════════════ */
let _assignList = [];
let _emailLogs  = [];
const _ASSIGN_COLORS = ['#f59e0b','#10b981','#6366f1','#ef4444','#0ea5e9','#8b5cf6','#ec4899','#14b8a6'];
function _assignColor(s){ let h=0; for(let i=0;i<(s||'').length;i++) h=(h*31+s.charCodeAt(i))>>>0; return _ASSIGN_COLORS[h % _ASSIGN_COLORS.length]; }
function _assignInitials(email){ let name=(email||'').split('@')[0].replace(/[._\-]+/g,' ').trim(); let p=name.split(' ').filter(Boolean); return (p.length>=2?(p[0][0]+p[1][0]):(name.substring(0,2)||'?')); }
function _emailStatusFor(email){ let lc=(email||'').toLowerCase(); let log=_emailLogs.find(e=>(e.Recipient||'').toLowerCase()===lc); return log?log.Status:null; }

function loadAssignments(id){
    if(!id) return;
    $.ajax({ type:'GET', url:'/Buying/RPIFinal/activity', data:{ id_rpif:id }, dataType:'JSON',
        success(res){ _assignList=(res.data&&res.data.assignments)||[]; _emailLogs=(res.data&&res.data.emails)||[]; renderAssignWidget(); if(!$('#assignModal').hasClass('d-none')) renderAssignList(); }
    });
}
function renderAssignWidget(){
    let open=_assignList.filter(a=>a.Status!=='Closed');
    let $box=$('#assignAvatars').empty().attr('data-empty', @json(__('labels.no_assignee')));
    let tip=[];
    open.forEach(a=>{ tip.push(a.AssignedEmail); $box.append($('<div class="assign-avatar"></div>').css('background',_assignColor(a.AssignedEmail)).text(_assignInitials(a.AssignedEmail)).attr('title',a.AssignedEmail)); });
    $box.attr('title', tip.join('\n'));
}
function openAssignModal(){ renderAssignList(); $('#assignEmailInput').val(''); $('#assignModal').removeClass('d-none'); setTimeout(()=>$('#assignEmailInput').trigger('focus'),50); }
function closeAssignModal(){ $('#assignModal').addClass('d-none'); }
function renderAssignList(){
    let $list=$('#assignList').empty();
    let open=_assignList.filter(a=>a.Status!=='Closed');
    if(!open.length){ $list.html('<div class="assign-empty">'+@json(__('labels.no_assignee'))+'</div>'); return; }
    let esc=s=>$('<div>').text(s==null?'':s).html();
    open.forEach(a=>{
        let $row=$('<div class="assign-row"></div>');
        $row.append($('<div class="assign-avatar"></div>').css('background',_assignColor(a.AssignedEmail)).text(_assignInitials(a.AssignedEmail)));
        $row.append('<div class="assign-row-info"><div class="assign-row-email">'+esc(a.AssignedEmail)+'</div></div>');
        let st=_emailStatusFor(a.AssignedEmail);
        let badge = st==='Sent' ? '<span class="assign-mail-badge sent" title="'+@json(__('labels.email_sent_label'))+'"><i class="fa-solid fa-circle-check"></i></span>'
                  : (st==='Failed' ? '<span class="assign-mail-badge failed" title="'+@json(__('labels.email_failed_label'))+'"><i class="fa-solid fa-circle-xmark"></i></span>'
                  : '<span class="assign-mail-badge none" title="'+@json(__('labels.email_not_sent_label'))+'"><i class="fa-regular fa-circle"></i></span>');
        $row.append(badge);
        $list.append($row);
    });
}
function submitAssign(){
    let id = ID_RPIF;
    let emails=($('#assignEmailInput').val()||'').trim();
    if(!emails) return $('#assignEmailInput').trigger('focus');
    let openSet=_assignList.filter(a=>a.Status!=='Closed').map(a=>(a.AssignedEmail||'').toLowerCase());
    let fresh=emails.split(',').map(s=>s.trim()).filter(Boolean).filter(e=>!openSet.includes(e.toLowerCase()));
    if(fresh.length===0){ return Swal.fire({icon:'warning', title:@json(__('messages.title_warning')), text:@json(__('messages.email_already_assigned'))}); }
    emails=fresh.join(', ');
    let $btn=$('#assignSubmitBtn').prop('disabled',true);
    $('#assignModal .assign-modal').block({ baseZ:25000, message:'<div class="spinner-border text-primary" role="status"></div>', css:{backgroundColor:'transparent',border:'0'}, overlayCSS:{backgroundColor:'#fff',opacity:.6} });
    $.ajax({ type:'POST', url:'/Buying/RPIFinal/assignment-add',
        data:{ id_rpif:id, emails, _token:$('meta[name="csrf-token"]').attr('content') },
        success(res){
            let d=res.data||{};
            _assignList=d.assignments||_assignList; _emailLogs=d.emails||_emailLogs;
            $('#assignEmailInput').val(''); renderAssignWidget(); renderAssignList();
            let esc=s=>$('<div>').text(s==null?'':s).html();
            let failed=d.failed||[];
            if(failed.length){ Swal.fire({icon:'warning', title:@json(__('messages.title_warning')), html: esc(res.message)+((d.errors&&d.errors.length)?'<hr class="my-2"><small class="text-danger" style="white-space:pre-line;text-align:left;display:block">'+esc(d.errors.join('\n'))+'</small>':'')}); }
            else { Swal.fire({icon:'success', title:@json(__('messages.title_success')), text:res.message}); }
        },
        error(xhr){ Swal.fire({icon:'error', title:@json(__('messages.title_oops')), text:xhr.responseJSON?.message ?? @json(__('messages.server_error'))}); },
        complete(){ $btn.prop('disabled',false); $('#assignModal .assign-modal').unblock(); }
    });
}
window.openAssignModal  = openAssignModal;
window.closeAssignModal = closeAssignModal;
window.submitAssign     = submitAssign;

// Muat assignment HANYA saat dokumen sudah Submitted (Draft belum boleh assign)
if (INIT_MODE === 'submitted') { loadAssignments(ID_RPIF); }

})();
</script>