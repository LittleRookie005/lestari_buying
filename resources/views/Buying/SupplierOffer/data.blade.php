{{-- data.blade.php — Supplier Offer --}}

{{-- ── Header bar ── --}}
<div class="po-ph js-sticky-toolbar">
    <div class="po-ph-left">
        <button class="btn-vx-out" id="btnBack" onclick="klikBack()">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            {{-- <span class="d-none d-sm-inline">Back</span> --}}
            <span class="d-none d-sm-inline">{{ __('labels.back') }}</span>
        </button>

        <button class="btn-vx-out d-none" id="btnCetak" onclick="klikCetak()">
            {{-- <i class="fa-solid fa-print fa-sm"></i> Print --}}
            <i class="fa-solid fa-print fa-sm"></i> {{ __('labels.print') }}
        </button>

        {{-- ── Assign To (gaya ERPNext) — sebelah tombol Print, sama persis dengan Purchase Inquiry ── --}}
        <div class="assign-bar d-none" id="assignSection">
            <i class="fa-solid fa-user-group assign-inline-icon" title="{{ __('labels.assigned_to') }}"></i>
            <div class="assign-avatars" id="assignAvatars" onclick="openAssignModal()"></div>
            <button type="button" class="assign-add-btn" id="assignAddBtn" onclick="openAssignModal()" title="{{ __('labels.assign_a_user') }}">
                <i class="fa-solid fa-plus"></i>
            </button>
        </div>

        <button class="btn-vx btn-vx-save d-none" id="btnSimpan" onclick="klikSimpan()">
            {{-- <i class="fa-solid fa-floppy-disk fa-sm"></i> Save --}}
            <i class="fa-solid fa-floppy-disk fa-sm"></i> {{ __('labels.save') }}
        </button>

        <button class="btn-vx-out d-none" id="btnUbah" onclick="klikUbah()">
            {{-- <i class="fa-solid fa-pen fa-sm"></i> Edit --}}
            <i class="fa-solid fa-pen fa-sm"></i>  {{ __('labels.edit') }}
        </button>

        <input type="hidden" id="action" value="">
        <input type="hidden" id="id_purchaseinquiry" value="">
        {{-- <input type="hidden" id="id_supplier_offer" value=""> --}}
    </div>

    <div>
        <button class="btn-vx btn-vx-submit d-none" id="btnPosting" onclick="klikPosting()">
            <i class="fa-solid fa-paper-plane fa-sm"></i>
            <span class="d-none d-sm-inline">{{ __('labels.submit') }} &amp; {{ __('labels.send') }}</span>
            <span class="d-sm-none">{{ __('labels.submit') }}</span>
            {{-- <span class="d-none d-sm-inline">Submit &amp; Send</span>
            <span class="d-sm-none">Submit</span> --}}
        </button>
    </div>
</div>

{{-- ── Header fields ── --}}
<div class="form-fields-wrap">
    <div class="field-group">
        <div>
            <span class="field-label">{{ __('labels.doc_no') }}</span>
            <input class="field-input" type="text" id="refno" readonly placeholder="-">
        </div>
        <div>
            <span class="field-label">{{ __('labels.trans_date') }}</span>
            <input class="field-input" type="date" id="tanggal" value="{{ $tanggal }}">
        </div>
        <div>
            <span class="field-label">{{ __('labels.status') }}</span>
            <input class="field-input" type="text" id="status" disabled placeholder="-">
        </div>
        <div>
            <span class="field-label">{{ __('labels.id') }}</span>
            <input class="field-input" type="text" id="id_supplier_offer" disabled>
        </div>
    </div>
    <div>
        <span class="field-label">{{ __('labels.remarks') }}</span>
        <textarea class="field-input field-textarea" id="catatan" rows="2"></textarea>
    </div>
    {{-- <div class="field-group">
        <div>
            <span class="field-label">Ref. No</span>
            <input class="field-input" type="text" id="refno" readonly placeholder="-">
        </div>
        <div>
            <span class="field-label">Trans Date</span>
            <input class="field-input" type="date" id="tanggal" value="{{ $tanggal }}">
        </div>
        <div>
            <span class="field-label">Status</span>
            <input class="field-input" type="text" id="status" disabled placeholder="-">
        </div>
        <div>
            <span class="field-label">ID Offer</span>
            <input class="field-input" type="text" id="id_supplier_offer" disabled>
        </div>
    </div>
    <div>
        <span class="field-label">Remarks</span>
        <textarea class="field-input field-textarea" id="catatan" rows="2"></textarea>
    </div> --}}
</div>

{{-- ── Items area ── --}}
<div class="table-section">
    <div class="table-section-header">
        {{-- <span class="table-section-title"><i class="fa-solid fa-list fa-xs" style="color:#92400e;margin-right:.4rem;"></i>Items</span> --}}
        <span class="table-section-title"><i class="fa-solid fa-list fa-xs" style="color:#92400e;margin-right:.4rem;"></i>{{ __('labels.items') }}</span>
    </div>
    <div id="tampil">
        {{-- Will be populated by klikProses() via AJAX --}}
        <div class="empty-state">
            <div class="empty-icon"><i class="fa-solid fa-hand-pointer"></i></div>
            <p>Please select a Purchase Information record from the list.</p>
        </div>
    </div>
</div>

{{-- ── Modal Assignments (gaya ERPNext) — sama persis dengan Purchase Inquiry ── --}}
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