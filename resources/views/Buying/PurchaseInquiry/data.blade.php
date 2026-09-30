{{-- data.blade.php --}}

{{-- ── Header bar ── --}}
<div class="po-ph js-sticky-toolbar">
    <div class="po-ph-left">
        <button class="btn-vx-out" id="btnBatal" onclick="klikBatal()">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            <span class="d-none d-sm-inline">{{ __('labels.back') }}</span>
        </button>

        <button class="btn-vx-out d-none" id="btnCetak" onclick="klikCetak()">
            <i class="fa-solid fa-print fa-sm"></i> {{ __('labels.print') }}
        </button>

        <button class="btn-vx-out d-none" id="btnCetakFinal" onclick="klikPrintFinal()">
            <i class="fa-solid fa-print fa-sm"></i> {{ __('labels.print_rpi_final') }}
        </button>

        {{-- ── Assign To (gaya ERPNext) — diletakkan sebelah tombol Print. POSISI INI dipakai sama di semua modul. ── --}}
        <div class="assign-bar d-none" id="assignSection">
            <i class="fa-solid fa-user-group assign-inline-icon" title="{{ __('labels.assigned_to') }}"></i>
            <div class="assign-avatars" id="assignAvatars" onclick="openAssignModal()"></div>
            <button type="button" class="assign-add-btn" id="assignAddBtn" onclick="openAssignModal()" title="{{ __('labels.assign_a_user') }}">
                <i class="fa-solid fa-plus"></i>
            </button>
        </div>

        <button class="btn-vx btn-vx-save d-none" id="btnSimpan" onclick="klikSimpan()">
            <i class="fa-solid fa-floppy-disk fa-sm"></i> {{ __('labels.save') }}
        </button>

        <button class="btn-vx-out d-none" id="btnUbah" onclick="klikUbah()">
            <i class="fa-solid fa-pen fa-sm"></i> {{ __('labels.edit') }}
        </button>

        <input type="hidden" id="action" value="">
        <input type="hidden" id="idcari" value="">
    </div>

    <div>
        <button class="btn-vx btn-vx-submit d-none" id="btnPosting" onclick="klikPosting()">
            <i class="fa-solid fa-paper-plane fa-sm"></i>
            {{-- <span class="d-none d-sm-inline">Submit &amp; Send</span> --}}
            <span class="d-none d-sm-inline">{{ __('labels.submit') }}</span>
            <span class="d-sm-none">{{ __('labels.submit') }}</span>
        </button>
    </div>
</div>

{{-- ── Header fields ── --}}
<div class="form-fields-wrap">
    <div class="field-group">
        <div>
            <span class="field-label">{{ __('labels.id') }}</span>
            <input class="field-input" type="text" id="id_purchaseinquiry" readonly>
        </div>
        <div>
            <span class="field-label">{{ __('labels.trans_date') }}</span>
            <input class="field-input" type="date" id="tanggal" value="{{ $tanggal }}" disabled>
        </div>
        <div>
            <span class="field-label">{{ __('labels.status') }}</span>
            <input class="field-input" type="text" id="status" disabled placeholder="-">
        </div>
    </div>

    <div>
        <span class="field-label">{{ __('labels.remarks') }}</span>
        {{-- <textarea class="field-input field-textarea" id="catatan" rows="2" disabled placeholder="Catatan / keterangan..."></textarea> --}}
        <textarea class="field-input field-textarea" id="catatan" rows="2" disabled></textarea>
    </div>
</div>

{{-- ── Tabel INPUT (untuk mode baru / edit) ── --}}
<div class="table-section" id="tableInputSection">
    <div class="table-section-header">
        <span class="table-section-title"><i class="fa-solid fa-list fa-xs" style="color:var(--p);margin-right:.4rem;"></i>{{ __('labels.items') }}</span>
    </div>

    <form id="form1" autocomplete="off" enctype="multipart/form-data">
        <div class="table-responsive">
            <table class="table table-sm table-bordered" id="tabel1" style="margin-bottom:.5rem;">
                <thead>
                    <tr style="text-align:center;">
                        <th>{{ __('labels.no') }}</th>
                        <th>{{ __('labels.photo') }}</th>
                        <th>{{ __('labels.photo_chinese') }}</th>
                        <th>{{ __('labels.product_name') }}</th>
                        <th>{{ __('labels.product_chinese_name') }}</th>
                        <th>{{ __('labels.qty') }}</th>
                        <th>{{ __('labels.uom') }}</th>
                        <th>{{ __('labels.currency') }}</th>
                        <th>{{ __('labels.price') }}</th>
                        @if (session('LevelUser') == "Superuser")
                            <th>{{ __('labels.supplier') }}</th>
                        @endif
                        <th>{{ __('labels.remarks') }}</th>
                        <th>{{ __('labels.attachment') }}</th>
                        <th>{{ __('labels.att_supplier') }}</th>
                        <th>{{ __('labels.action') }}</th>
                    </tr>
                </thead>
                <tbody class="text-center"></tbody>
            </table>
        </div>
        <button type="button" class="btn-add-row d-none" onclick="newRow()" id="btnAddRow">
            <i class="fas fa-plus fa-xs"></i> {{ __('labels.add_row') }}
        </button>
    </form>
</div>

{{-- ── Area show (untuk mode lihat — inject dari show.blade) ── --}}
<div class="table-section d-none" id="tampilSection">
    <div class="table-section-header">
        <span class="table-section-title"><i class="fa-solid fa-list fa-xs" style="color:var(--p);margin-right:.4rem;"></i>{{ __('labels.items') }}</span>
    </div>
    <div id="tampil"></div>
</div>

{{-- ── Modal Assignments (gaya ERPNext) ── --}}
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