{{-- data.blade.php — Supplier Offer --}}

{{-- ── Header bar ── --}}
<div class="po-ph">
    <div class="po-ph-left">
        <button class="btn-vx-out" id="btnBack" onclick="klikBack()">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            <span class="d-none d-sm-inline">Back</span>
        </button>

        <button class="btn-vx-out d-none" id="btnCetak" onclick="klikCetak()">
            <i class="fa-solid fa-print fa-sm"></i> Cetak
        </button>

        <button class="btn-vx btn-vx-save d-none" id="btnSimpan" onclick="klikSimpan()">
            <i class="fa-solid fa-floppy-disk fa-sm"></i> Save
        </button>

        <button class="btn-vx-out d-none" id="btnUbah" onclick="klikUbah()">
            <i class="fa-solid fa-pen fa-sm"></i> Edit
        </button>

        <input type="hidden" id="action" value="">
        <input type="hidden" id="id_purchaseinquiry" value="">
        <input type="hidden" id="id_supplier_offer" value="">
    </div>

    <div>
        <button class="btn-vx btn-vx-submit d-none" id="btnPosting" onclick="klikPosting()">
            <i class="fa-solid fa-paper-plane fa-sm"></i>
            <span class="d-none d-sm-inline">Submit &amp; Kirim</span>
            <span class="d-sm-none">Submit</span>
        </button>
    </div>
</div>

{{-- ── Header fields ── --}}
<div class="form-fields-wrap">
    <div class="field-group">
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
            <input class="field-input" type="text" id="id_supplier_offer_display" disabled placeholder="Auto">
        </div>
    </div>
    <div>
        <span class="field-label">Remarks</span>
        <textarea class="field-input field-textarea" id="catatan" rows="2" placeholder="Catatan / keterangan..."></textarea>
    </div>
</div>

{{-- ── Items area ── --}}
<div class="table-section">
    <div class="table-section-header">
        <span class="table-section-title"><i class="fa-solid fa-list fa-xs" style="color:#92400e;margin-right:.4rem;"></i>Items</span>
    </div>
    <div id="tampil">
        {{-- Will be populated by klikProses() via AJAX --}}
        <div class="empty-state">
            <div class="empty-icon"><i class="fa-solid fa-hand-pointer"></i></div>
            <p>Pilih Purchase Information dari daftar untuk mulai.</p>
        </div>
    </div>
</div>