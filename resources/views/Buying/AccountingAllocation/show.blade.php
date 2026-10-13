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
@php
    $locked = $mode === 'view';          // view: benar-benar terkunci
    $roInit = ($mode !== 'create');      // draft & view: readonly saat load (draft dibuka via Edit)
@endphp

{{-- ── Header ── --}}
<div class="al-ph js-sticky-toolbar">
    <div class="al-ph-left">
        <button class="btn-vx-out" onclick="klikBack()">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            <span class="d-none d-sm-inline">{{ __('labels.back') }}</span>
        </button>
    </div>
    <div class="al-ph-left">
        @if($mode !== 'create')
            <a href="/Buying/AccountingAllocation/print?id_quotation={{ $Header->idQuotation }}"
               target="_blank" class="btn-vx-out" id="btnAllocPrint" style="text-decoration:none;">
                <i class="fa-solid fa-print fa-sm"></i>
                <span class="d-none d-sm-inline">{{ __('labels.print') }}</span>
            </a>
        @endif
        @if($mode === 'view')
            <span class="badge-full"><i class="fa-solid fa-lock fa-xs"></i> {{ __('labels.badge_submitted') }}</span>
        @elseif($mode === 'create')
            {{-- Tahap 1: baru, langsung editable, hanya Save Draft. --}}
            <button class="btn-vx btn-vx-save" id="btnAllocSave" onclick="doAllocSave()">
                <i class="fa-solid fa-floppy-disk fa-sm"></i> {{ __('labels.save_draft') }}
            </button>
        @else
            {{-- Tahap 2 (draft): readonly. Edit -> editable + Update; Submit bila sudah habis. --}}
            <button class="btn-vx-out" id="btnAllocEdit" onclick="enterAllocEdit()">
                <i class="fa-solid fa-pen fa-sm"></i> {{ __('labels.edit') }}
            </button>
            <button class="btn-vx btn-vx-submit" id="btnAllocSubmit" onclick="doAllocSubmit()">
                <i class="fa-solid fa-paper-plane fa-sm"></i> {{ __('labels.submit') }}
            </button>
            <button class="btn-vx-out d-none" id="btnAllocCancel" onclick="klikProses(ALLOC_QUO_ID)">
                <i class="fa-solid fa-xmark fa-sm"></i> {{ __('labels.cancel') }}
            </button>
            <button class="btn-vx btn-vx-update d-none" id="btnAllocUpdate" onclick="doAllocSave()">
                <i class="fa-solid fa-floppy-disk fa-sm"></i> {{ __('labels.update') }}
            </button>
        @endif
    </div>
</div>

{{-- ── Info Quotation ── --}}
<div class="al-doc">
    <div class="al-field-grid">
        <div class="al-fld"><label>{{ __('labels.ref_quo') }}</label><input readonly value="{{ $Header->Code }}"></div>
        <div class="al-fld"><label>{{ __('labels.transdate_quot') }}</label><input readonly value="{{ $Header->TransDate }}"></div>
        <div class="al-fld"><label>{{ __('labels.remarks') }}</label><input readonly value="{{ $Header->Remarks }}"></div>
    </div>
</div>

{{-- ── Tabel Alokasi ── --}}
<div class="al-section-title">
    <span>{{ __('labels.items') }} · {{ count($items) }} {{ __('labels.rows') }}</span>
    <span class="al-summary" id="allocSummary"></span>
</div>
<div class="al-tbl-outer">
    <div class="al-tbl-scroll">
        <table class="al-tbl">
            <thead>
                <tr>
                    <th style="width:36px">{{ __('labels.no') }}</th>
                    <th class="th-l" style="min-width:140px">{{ __('labels.product') }}</th>
                    <th class="th-l" style="min-width:120px">{{ __('labels.chinese') }}</th>
                    <th style="width:80px">{{ __('labels.qty') }}</th>
                    <th style="width:60px">{{ __('labels.uom') }}</th>
                    <th style="width:60px">{{ __('labels.price') }}</th>
                    <th style="width:150px">{{ __('labels.internal') }}</th>
                    <th style="width:150px">{{ __('labels.external') }}</th>
                    <th style="width:120px">{{ __('labels.remaining') }}</th>
                </tr>
            </thead>
            <tbody id="allocBody">
                @foreach($items as $item)
                <tr data-ordinal="{{ $item->Ordinal }}" data-qty="{{ $item->Qty }}">
                    <td><span class="item-no-badge">{{ $loop->iteration }}</span></td>
                    <td class="td-l">{{ $item->Product }}</td>
                    <td class="td-l">{{ $item->ProductChinese }}</td>
                    <td><span class="al-qty">{{ $item->Qty }}</span></td>
                    <td>{{ $item->UnitSW }}</td>
                    <td>{{ $item->Price }}</td>
                    <td>
                        <input type="number" min="0" max="{{ $item->Qty }}" class="al-inp internal alloc-int"
                               value="{{ (int) $item->QtyInternal }}" oninput="onAllocInput(this,'int')" {{ $roInit ? 'readonly' : '' }}>
                        @if(!$locked)<button type="button" class="al-take" onclick="takeRemaining(this,'int')" style="{{ $roInit ? 'display:none;' : '' }}" title="{{ __('labels.take_remaining') }}">{{ __('labels.rest') }}</button>@endif
                    </td>
                    <td>
                        <input type="number" min="0" max="{{ $item->Qty }}" class="al-inp external alloc-ext"
                               value="{{ (int) $item->QtyExternal }}" oninput="onAllocInput(this,'ext')" {{ $roInit ? 'readonly' : '' }}>
                        @if(!$locked)<button type="button" class="al-take" onclick="takeRemaining(this,'ext')" style="{{ $roInit ? 'display:none;' : '' }}" title="{{ __('labels.take_remaining') }}">{{ __('labels.rest') }}</button>@endif
                    </td>
                    <td class="alloc-remcell"></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="al-info-bar">
    <i class="fa-solid fa-circle-info fa-xs" style="color:#7367f0;"></i>
    {{ __('labels.alloc_hint') }}
</div>

</div>

<script>
    var ALLOC_QUO_ID = {{ $Header->idQuotation }};
    var ALLOC_LOCKED = {{ $locked ? 'true' : 'false' }};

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
            cell.innerHTML = `<span class="badge-full"><i class="fa-solid fa-check fa-xs"></i> {{ __('labels.full') }}</span>`;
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
                ? `<span class="ok"><i class="fa-solid fa-circle-check"></i> ${full}/${total} {{ __('labels.full') }}</span>`
                : `<span class="warn"><i class="fa-solid fa-hourglass-half"></i> ${full}/${total} {{ __('labels.full') }}</span>`;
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
            text:@json(__('messages.confirm_submit_allocation')),
            showCancelButton:true, confirmButtonText:lang.yes ?? 'Yes', cancelButtonText:lang.cancel ?? 'Cancel'
        }).then(r => { if (r.isConfirmed) postAlloc('/Buying/AccountingAllocation/submit', lang.submitted ?? 'Submitted'); });
    }

    // init
    renderSummary();
</script>
