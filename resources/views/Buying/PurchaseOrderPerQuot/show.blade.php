<style>
    .po-wrap { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }
    .po-ph { display:flex;align-items:center;justify-content:space-between;padding:.625rem 1.25rem;background:#fff;border-bottom:1px solid #dbdade;flex-wrap:wrap;gap:.5rem; }
    .po-ph-left { display:flex;align-items:center;gap:.5rem;flex-wrap:wrap; }
    .btn-vx { display:inline-flex;align-items:center;gap:.375rem;padding:.4rem .875rem;border-radius:6px;font-size:.8125rem;font-weight:600;cursor:pointer;border:none;white-space:nowrap;transition:background .15s; }
    .btn-vx-out { background:transparent;color:black;border:1px solid #dbdade;border-radius:6px;padding:.4rem .875rem;font-size:.8125rem;font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;white-space:nowrap;transition:all .15s; }
    .btn-vx-out:hover { border-color:#7367f0;color:#7367f0; }
    .btn-vx-save   { background:#28c76f;color:#fff; }
    .btn-vx-save:hover   { background:#22a85f; }
    .btn-vx-update { background:#ff9f43;color:#fff; }
    .btn-vx-submit { background:#7367f0;color:#fff; }
    .btn-vx-submit:hover { background:#5e50ee;box-shadow:0 4px 12px rgba(115,103,240,.35); }
    .po-doc { background:#fff;border-bottom:1px solid #dbdade;padding:.875rem 1.25rem; }
    .po-field-grid { display:grid;grid-template-columns:repeat(6,1fr);gap:.625rem; }
    .po-field-grid-3 { display:grid;grid-template-columns:repeat(3,1fr);gap:.625rem; }
    .po-field-grid-2 { display:grid;grid-template-columns:repeat(2,1fr);gap:.625rem; }
    .po-field-grid-4 { display:grid;grid-template-columns:repeat(4,1fr);gap:.625rem; }
    .po-fld label { display:block;font-size:.67rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px; }
    .po-fld input,.po-fld select,.po-fld textarea { width:100%;padding:.3rem .6rem;font-size:.8rem;border:1px solid #dbdade;border-radius:6px;color:#2c2738;background:#fff;transition:border-color .15s; }
    .po-fld select:disabled { background:#f8f7fa;color:black;cursor:not-allowed; }
    .po-fld textarea[readonly] { background:#f8f7fa;color:black;cursor:not-allowed; }
    .po-fld input:focus,.po-fld select:focus,.po-fld textarea:focus { outline:none;border-color:#7367f0;box-shadow:0 0 0 2px rgba(115,103,240,.12); }
    .po-fld input[readonly] { background:#f8f7fa;color:black; }
    .po-fld textarea { resize:vertical;min-height:52px; }
    .po-section-title { font-size:.7rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;padding:.75rem 1.25rem .375rem;border-top:1px solid #dbdade; }
    .po-tbl-outer { margin:.875rem 1.25rem;border:1px solid #dbdade;border-radius:10px;overflow:hidden; }
    .po-tbl-scroll { overflow-x:auto; }
    .po-tbl { width:100%;border-collapse:collapse;font-size:.8rem;min-width:1100px; }
    .po-tbl thead tr { background:linear-gradient(90deg,#f3f1ff,#faf9ff);border-bottom:2px solid #e5e1fd; }
    .po-tbl thead th { padding:.5rem .75rem;font-size:.67rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap;text-align:center; }
    .po-tbl thead th.th-l { text-align:left; }
    .po-tbl tbody tr { border-bottom:1px solid #dbdade;transition:background .1s; }
    .po-tbl tbody tr:last-child { border-bottom:none; }
    .po-tbl tbody tr:hover { background:#faf9ff; }
    .po-tbl tbody td { padding:.45rem .6rem;vertical-align:middle;text-align:center; }
    .po-tbl tbody td.td-l { text-align:left; }
    .tbl-inp { width:100%;padding:.3rem .5rem;font-size:.8rem;border:1px solid #dbdade;border-radius:6px;color:#2c2738;background:#fff; }
    .tbl-inp:focus { outline:none;border-color:#7367f0;box-shadow:0 0 0 2px rgba(115,103,240,.12); }
    .tbl-inp[readonly],.tbl-inp:disabled { background:#f8f7fa;color:black;cursor:not-allowed; }
    .tbl-sel { width:100%;padding:.3rem .4rem;font-size:.8rem;border:1px solid #dbdade;border-radius:6px;color:#2c2738;background:#fff; }
    .tbl-sel:disabled { background:#f8f7fa;color:black;cursor:not-allowed; }
    .item-no-badge { width:24px;height:24px;background:#7367f0;color:#fff;border-radius:50%;font-size:11px;font-weight:700;display:inline-flex;align-items:center;justify-content:center; }
    .photo-thumb { width:44px;height:44px;object-fit:cover;border-radius:6px;border:1px solid #dbdade;cursor:pointer;transition:transform .15s; }
    .photo-thumb:hover { transform:scale(1.08); }
    .no-photo { width:44px;height:44px;background:#f5f5f5;border-radius:6px;border:1px dashed #dbdade;display:flex;align-items:center;justify-content:center;font-size:9px;color:black;text-align:center;line-height:1.3;margin:0 auto; }
    .total-cell { font-weight:700;color:#7367f0; }
    .po-summary { display:flex;gap:.75rem;padding:.875rem 1.25rem;flex-wrap:wrap; }
    .po-sum-card { flex:1;min-width:120px;background:#f8f7fa;border-radius:6px;padding:.625rem .875rem; }
    .po-sum-label { font-size:.67rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;margin-bottom:2px; }
    .po-sum-val { font-size:.9rem;font-weight:700;color:#2c2738; }
    .po-action-bar { margin:.5rem 1.25rem 1.25rem;padding:.75rem 1.25rem;background:#fff;border:1px solid #dbdade;border-radius:10px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem; }
    .badge-draft { background:#fff0e0;color:#854F0B;padding:2px 10px;border-radius:20px;font-size:.72rem;font-weight:600; }
    .badge-sent  { background:#d4f4e2;color:#1a6b3c;padding:2px 10px;border-radius:20px;font-size:.72rem;font-weight:600; }
    @media (max-width:640px) {
        .po-field-grid { grid-template-columns:1fr 1fr; }
        .po-field-grid-3 { grid-template-columns:1fr; }
        .po-field-grid-2 { grid-template-columns:1fr; }
        .po-tbl-outer,.po-action-bar { margin-left:.875rem;margin-right:.875rem; }
        .po-ph,.po-doc { padding-left:.875rem;padding-right:.875rem; }
    }

    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        display: none;
    }    
</style>

<div class="po-wrap">

{{-- ── Page Header ── --}}
<div class="po-ph">
    <div class="po-ph-left">
        <button class="btn-vx-out" onclick="klikBack()">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            <span class="d-none d-sm-inline">Back</span>
        </button>

        @if($Header->idPO)
        <a href="/Buying/PurchaseOrder/print?id_po={{ $Header->idPO }}"
           target="_blank" class="btn-vx-out" id="btnPrint" style="text-decoration:none;">
            <i class="fa-solid fa-print fa-sm"></i>
            <span class="d-none d-sm-inline">Print</span>
        </a>
        @endif

        @if($mode === 'create')
            <button class="btn-vx btn-vx-save" id="btnSave" onclick="openConfirmModal('save')">
                <i class="fa-solid fa-floppy-disk fa-sm"></i> Simpan Draft
            </button>
        @endif

        @if($mode === 'view')
            <button class="btn-vx-out" id="btnEdit" onclick="enterEditMode()">
                <i class="fa-solid fa-pen fa-sm"></i> Edit
            </button>
        @endif

        <button class="btn-vx-out d-none" id="btnCancelEdit" onclick="cancelEditMode()">
            <i class="fa-solid fa-xmark fa-sm"></i> Batal
        </button>
        <button class="btn-vx btn-vx-update d-none" id="btnUpdate" onclick="openConfirmModal('update')">
            <i class="fa-solid fa-floppy-disk fa-sm"></i> Update
        </button>
    </div>

    <div>
        @if($mode === 'view')
            <button class="btn-vx btn-vx-submit" id="btnSubmit" onclick="openConfirmModal('submit')">
                <i class="fa-solid fa-paper-plane fa-sm"></i>
                <span class="d-none d-sm-inline">Submit &amp; Kirim</span>
                <span class="d-sm-none">Submit</span>
            </button>
        @elseif($mode === 'sent')
            <span class="badge-sent">
                <i class="fa-solid fa-circle-check fa-xs"></i> PO Sent
            </span>
        @endif
    </div>
</div>

{{-- ── Doc Info ── --}}
<div class="po-doc">
    {{-- Baris 1: ID, Date, Ref, Delivery, Status, Entry --}}
    <div class="po-field-grid">
        <div class="po-fld">
            <label>PO ID</label>
            <input readonly value="{{ $Header->idPO ?? '' }}" placeholder="Auto">
        </div>
        <div class="po-fld">
            <label>PO Date 日期</label>
            <input type="date" id="transDate" value="{{ $Header->TransDate }}"
                   {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}>
        </div>
        <div class="po-fld">
            <label>Ref. Quotation</label>
            <input readonly value="{{ $Header->CodeQuo }}">
        </div>
        <div class="po-fld">
            <label>Delivery date 交货日期</label>
            <input type="date" id="deliveryDate" value="{{ $Header->DeliveryDate }}"
                   {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}>
        </div>
        <div class="po-fld">
            <label>Status</label>
            <input readonly value="{{ $Header->StatusPO ?? 'New' }}">
        </div>
        <div class="po-fld">
            <label>Entry by</label>
            <input readonly value="{{ $Header->UserName ?? session('UserEntry') }}">
        </div>
    </div>

    {{-- Baris 2: Supplier, Payment terms, Shipping method --}}
    <div class="po-field-grid-4" style="margin-top:.625rem">
        <div class="po-fld">
            <label>Supplier 供应商</label>
            <input type="text" id="supplier" value="{{ $Header->Supplier }}"
                   {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}
                   placeholder="Nama supplier...">
        </div>
        <div class="po-fld">
            <label>Currency 货币</label>
            <select id="currency" {{ $mode !== 'create' && $mode !== 'edit' ? 'disabled' : '' }}>
                @foreach( $listcurrency as $cu)
                    <option value="{{ $cu->ID }}" {{ $Header->Currency == $cu->ID ? 'selected' : '' }}>{{ $cu->SW }}</option>
                @endforeach
            </select>
        </div>
        <div class="po-fld">
            <label>Exchange Rate 汇率</label>
            <input type="number" id="exchangerate" value="{{ $Header->ExchangeRate }}"
                   {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}
                   placeholder="Exchange Rate ....">
        </div>
        <div class="po-fld">
            <label>Payment terms 付款方式</label>
            <select id="paymentTerms" {{ $mode !== 'create' && $mode !== 'edit' ? 'disabled' : '' }}>
                @foreach( $listpaymentterm as $pt)
                    <option value="{{ $pt->ID }}" {{ $Header->PaymentTerm == $pt->ID ? 'selected' : '' }}>{{ $pt->DescriptionEN }}</option>
                @endforeach
            </select>
        </div>
        {{-- <div class="po-fld">
            <label>Shipping method 运输方式</label>
            <select id="shippingMethod" {{ $mode !== 'create' && $mode !== 'edit' ? 'disabled' : '' }}>
                @foreach(['Sea freight','Air freight','Express','Land transport'] as $sm)
                <option value="{{ $sm }}" {{ $Header->ShippingMethod === $sm ? 'selected' : '' }}>{{ $sm }}</option>
                @endforeach
            </select>
        </div> --}}
    </div>

    {{-- Baris 3: Shipping address, Remarks --}}
    <div class="po-field" style="margin-top:.625rem">
        {{-- <div class="po-fld">
            <label>Shipping address 收货地址</label>
            <textarea id="shippingAddress"
                      {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}
                      placeholder="Alamat pengiriman...">{{ $Header->ShippingAddress }}</textarea>
        </div> --}}
        <div class="po-fld">
            <label>Remarks 备注</label>
            <textarea id="remarksInput"
                      {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}
                      placeholder="Optional remarks...">{{ $Header->Remarks }}</textarea>
        </div>
    </div>
</div>

{{-- ── Items Table ── --}}
<div class="po-section-title">
    Items · {{ $countItems }} baris dari Quotation {{ $Header->CodeQuo }}
</div>
<div class="po-tbl-outer">
    <div class="po-tbl-scroll">
        <table class="po-tbl">
            <thead>
                <tr>
                    <th style="width:36px">No.</th>
                    <th style="width:54px">Photo PI<br><span style="font-size:9px;opacity:.7">购买图片</span></th>
                    <th style="width:64px">Photo sup.<br><span style="font-size:9px;opacity:.7">供应商图片</span></th>
                    <th class="th-l" style="min-width:120px">Product<br><span style="font-size:9px;opacity:.7">英文名称</span></th>
                    <th class="th-l" style="min-width:110px">Chinese<br><span style="font-size:9px;opacity:.7">中文名称</span></th>
                    <th style="min-width:65px">Qty<br><span style="font-size:9px;opacity:.7">数量</span></th>
                    <th style="min-width:65px">UOM<br><span style="font-size:9px;opacity:.7">单位</span></th>
                    <th style="min-width:72px">Currency<br><span style="font-size:9px;opacity:.7">货币</span></th>
                    <th style="min-width:85px">Price<br><span style="font-size:9px;opacity:.7">单价</span></th>
                    <th style="min-width:85px">Total<br><span style="font-size:9px;opacity:.7">小计</span></th>
                    {{-- <th style="min-width:110px">Delivery date<br><span style="font-size:9px;opacity:.7">交货日期</span></th> --}}
                    <th class="th-l" style="min-width:300px">Supplier<br><span style="font-size:9px;opacity:.7">供应商</span></th>
                    <th class="th-l" style="min-width:100px">Note<br><span style="font-size:9px;opacity:.7">备注</span></th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                @php
                    $chinesePhotos = json_decode($item->PhotoSupplier ?? '[]', true);
                    if (!is_array($chinesePhotos)) $chinesePhotos = $item->PhotoSupplier ? [$item->PhotoSupplier] : [];
                @endphp
                <tr data-ordinal="{{ $loop->iteration }}"
                    {{-- data-link-quo-item="{{ $item->idPOItem }}" --}}
                    data-link-id="{{ $item->IDQuot }}"
                    data-link-ord="{{ $item->OrdQuot }}"
                    {{-- data-link-detail="{{ $item->LinkDetail }}" --}}
                >

                    <td><span class="item-no-badge">{{ $loop->iteration }}</span></td>

                    <td>
                        @if($item->PhotoPI)
                            <img class="photo-thumb"
                                 src="{{ asset('upload/PurchaseInquiry/Photo/' . $item->PhotoPI) }}"
                                 onclick="openLb(this.src)"
                                 onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                        @else
                            <div class="no-photo">No<br>Photo</div>
                        @endif
                    </td>
                    <td>
                        @forelse($chinesePhotos as $photo)
                            <img class="photo-thumb"
                                 src="{{ asset('upload/SupplierOffer/Photo/' . $photo) }}"
                                 onclick="openLb(this.src)"
                                 onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                        @empty
                            <div class="no-photo">No<br>Photo</div>
                        @endforelse
                    </td>

                    <td class="td-l"><input class="tbl-inp item-product" readonly value="{{ $item->Product }}"></td>
                    <td class="td-l"><input class="tbl-inp item-chinese" readonly value="{{ $item->ProductChinese }}"></td>
                    <td>
                        <input type="number" style="text-align:center" class="tbl-inp item-qty"
                               value="{{ $item->Qty }}"
                               oninput="recalcTotal(this)"
                               {{ $mode === 'sent' ? 'readonly' : '' }}>
                    </td>
                    <td>
                        <select class="tbl-sel item-uom" {{ $mode === 'sent' ? 'disabled' : '' }}>
                            @foreach($listuom as $uom)
                            <option value="{{ $uom->SW }}" {{ $uom->SW === $item->UnitSW ? 'selected' : '' }}>
                                {{ $uom->SW }}
                            </option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <select class="tbl-sel item-currency" {{ $mode === 'sent' ? 'disabled' : '' }}>
                            @foreach($listcurrency as $cur)
                            <option value="{{ $cur->SW }}" {{ $cur->SW === $item->CurrencySW ? 'selected' : '' }}>
                                {{ $cur->SW }}
                            </option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <input type="number" style="text-align:right" class="tbl-inp item-price"
                               value="{{ $item->Price }}"
                               oninput="recalcTotal(this)"
                               {{ $mode === 'sent' ? 'readonly' : '' }}>
                    </td>
                    <td>
                        <input type="number" style="text-align:right" class="tbl-inp item-total total-cell"
                               readonly value="{{ number_format($item->Total, 2, '.', '') }}">
                    </td>
                    {{-- <td>
                        <input type="date" class="tbl-inp item-delivery"
                               value="{{ $item->DeliveryDate ?? $Header->DeliveryDate }}"
                               {{ $mode === 'sent' ? 'readonly' : '' }}>
                    </td> --}}
                    <td class="td-l">
                        <input class="tbl-inp item-supplier" value="{{ $item->Supplier }}"
                               {{ $mode === 'sent' ? 'readonly' : '' }}>
                    </td>
                    <td class="td-l">
                        <input class="tbl-inp item-note" value="{{ $item->Note ?? '' }}"
                               {{ $mode === 'sent' ? 'readonly' : '' }}
                               placeholder="Optional...">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- ── Action Bar ── --}}
<div class="po-action-bar">
    <div style="font-size:.8rem;color:black;">
        @if($mode === 'sent')
            <span style="color:#28c76f;"><i class="fa-solid fa-circle-check fa-sm"></i> PO sudah dikirim</span>
        @elseif($mode === 'view')
            <span class="badge-draft">Draft</span>
            &nbsp; Pencet <strong>Edit</strong> untuk mengubah data
        @else
            <span style="color:#7367f0;"><i class="fa-solid fa-circle-info fa-xs"></i>
            {{ $countItems }} item · isi data lalu simpan</span>
        @endif
    </div>
    <div style="font-size:.75rem;color:black;">
        Ref Quo: <strong style="color:#2c2738;">{{ $Header->CodeQuo }}</strong>
        &nbsp;·&nbsp; {{ $countItems }} items
    </div>
</div>

</div>

{{-- Lightbox --}}
<div id="lbOverlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.88);z-index:9999;align-items:center;justify-content:center;" onclick="closeLb()">
    <span style="position:absolute;top:16px;right:20px;color:#fff;font-size:30px;cursor:pointer;">&times;</span>
    <img id="lbImg" src="" style="max-width:92vw;max-height:88vh;border-radius:8px;object-fit:contain;">
</div>

{{-- Modal --}}
<div class="modal fade" id="poModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:10px;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-6" id="poModalTitle">Konfirmasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-2" style="font-size:.8rem;" id="poModalDesc"></p>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                            <tr><th>No</th><th>Product</th><th>Supplier</th><th>Cur</th>
                                <th class="text-end">Qty</th><th class="text-end">Price</th>
                                <th class="text-end">Total</th></tr>
                        </thead>
                        <tbody id="poModalBody"></tbody>
                    </table>
                </div>
                <div id="emailSection" style="display:none;"></div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark fa-sm"></i>&nbsp; Batal
                </button>
                <button class="btn btn-primary btn-sm" id="poModalAction">&nbsp; Konfirmasi</button>
            </div>
        </div>
    </div>
</div>

<script>
const ID_QUO  = {{ $Header->idQuotation }};
const ID_PO   = {{ $Header->idPO ?? 'null' }};
const INIT_MODE = '{{ $mode }}';
let currentMode = INIT_MODE;

// ── Hitung ulang total saat qty/price berubah ─────────────────
function recalcTotal(el) {
    const tr    = el.closest('tr');
    const qty   = parseFloat(tr.querySelector('.item-qty')?.value   || 0);
    const price = parseFloat(tr.querySelector('.item-price')?.value || 0);
    const tot   = tr.querySelector('.item-total');
    if (tot) tot.value = (qty * price).toFixed(2);
}

// ── Kumpulkan items dari DOM ──────────────────────────────────
function collectItems() {
    const rows = [];
    document.querySelectorAll('tbody tr[data-ordinal]').forEach(tr => {
        rows.push({
            ordinal          : parseInt(tr.dataset.ordinal),
            product          : tr.querySelector('.item-product')?.value  ?? '',
            product_chinese  : tr.querySelector('.item-chinese')?.value  ?? '',
            qty              : parseFloat(tr.querySelector('.item-qty')?.value    ?? 0),
            uom              : tr.querySelector('.item-uom')?.value       ?? '',
            currency         : tr.querySelector('.item-currency')?.value  ?? '',
            price            : parseFloat(tr.querySelector('.item-price')?.value  ?? 0),
            // delivery_date    : tr.querySelector('.item-delivery')?.value  ?? '',
            supplier         : tr.querySelector('.item-supplier')?.value  ?? '',
            note             : tr.querySelector('.item-note')?.value      ?? '',
            // link_quo_item    : parseInt(tr.dataset.linkQuoItem  ?? 0),
            link_id          : parseInt(tr.dataset.linkId       ?? 0),
            link_ord         : parseInt(tr.dataset.linkOrd      ?? 0),
            // link_detail      : parseInt(tr.dataset.linkDetail   ?? 0),
        });
    });
    return rows;
}

$('#currency').on('change', function () {
    let currency = $(this).find('option:selected').text();  
    
    document.querySelectorAll('tbody tr[data-ordinal]').forEach(tr => {
        const currencyItem   = tr.querySelector('.item-currency');
        $(currencyItem).val(currency).trigger('change');
        // if (currencyItem) currencyItem.value = currency;
    });
});

// ── Build payload ─────────────────────────────────────────────
function buildPayload() {
    return {
        id_quotation    : ID_QUO,
        trans_date      : document.getElementById('transDate')?.value       ?? '',
        delivery_date   : document.getElementById('deliveryDate')?.value    ?? '',
        supplier        : document.getElementById('supplier')?.value        ?? '',
        currency        : document.getElementById('currency')?.value        ?? '',
        exchangerate        : document.getElementById('exchangerate')?.value        ?? '',
        payment_terms   : document.getElementById('paymentTerms')?.value    ?? '',
        remarks         : document.getElementById('remarksInput')?.value    ?? '',
        items           : collectItems(),
    };
}

// ── Disable/enable form ───────────────────────────────────────
function setFormDisabled(disabled) {
    ['supplier','paymentTerms','currency','exchangerate','remarksInput','transDate','deliveryDate']
        .forEach(id => {
            const el = document.getElementById(id);
            if (!el) return;
            if (el.tagName === 'SELECT') el.disabled = disabled;
            else el.readOnly = disabled;
        });
    document.querySelectorAll('.item-qty,.item-price,.item-supplier,.item-note,.item-delivery')
        .forEach(el => { el.disabled = disabled; el.readOnly = disabled; });
    document.querySelectorAll('.item-uom,.item-currency')
        .forEach(el => el.disabled = disabled);
}

function enterEditMode() {
    currentMode = 'edit';
    setFormDisabled(false);
    document.getElementById('btnEdit')?.classList.add('d-none');
    document.getElementById('btnSubmit')?.classList.add('d-none');
    document.getElementById('btnCancelEdit')?.classList.remove('d-none');
    document.getElementById('btnUpdate')?.classList.remove('d-none');
    document.getElementById('btnPrint')?.classList.add('d-none');
}

function cancelEditMode() {
    currentMode = 'view';
    setFormDisabled(true);
    document.getElementById('btnEdit')?.classList.remove('d-none');
    document.getElementById('btnSubmit')?.classList.remove('d-none');
    document.getElementById('btnCancelEdit')?.classList.add('d-none');
    document.getElementById('btnUpdate')?.classList.add('d-none');
    document.getElementById('btnPrint')?.classList.remove('d-none');
}

if (currentMode === 'view' || currentMode === 'sent') setFormDisabled(true);

// ── Modal konfirmasi ──────────────────────────────────────────
function openConfirmModal(mode) {
    const cfg = {
        save  : { title:'Simpan Draft PO', desc:'Data berikut akan disimpan:', btn:'Simpan Draft', icon:'fa-floppy-disk', fn: doSave },
        update: { title:'Update PO',       desc:'Data PO akan diperbarui:',    btn:'Update',       icon:'fa-floppy-disk', fn: doSave },
        submit: { title:'Submit & Kirim PO',desc:'PO dikirim ke supplier:',    btn:'Kirim PO',     icon:'fa-paper-plane', fn: doSubmit },
    };
    const c = cfg[mode];
    document.getElementById('poModalTitle').textContent = c.title;
    document.getElementById('poModalDesc').textContent  = c.desc;
    const btn = document.getElementById('poModalAction');
    btn.innerHTML = `<i class="fa-solid ${c.icon} fa-sm"></i>&nbsp; ${c.btn}`;
    btn.onclick   = c.fn;

    const tbody = document.getElementById('poModalBody');
    tbody.innerHTML = '';
    collectItems().forEach((item, i) => {
        const total = (item.qty * item.price).toFixed(2);
        tbody.innerHTML += `<tr>
            <td>${i+1}</td>
            <td><div style="font-weight:500;">${item.product}</div>
                <div style="font-size:.75rem;color:#aaa;">${item.product_chinese}</div></td>
            <td>${item.supplier}</td>
            <td>${item.currency}</td>
            <td class="text-end">${parseFloat(item.qty).toLocaleString('id-ID',{minimumFractionDigits:2})} ${item.uom}</td>
            <td class="text-end">${parseFloat(item.price).toLocaleString('en-US',{minimumFractionDigits:2})}</td>
            <td class="text-end fw-bold" style="color:#7367f0">${parseFloat(total).toLocaleString('en-US',{minimumFractionDigits:2})}</td>
        </tr>`;
    });

    const emailSec = document.getElementById('emailSection');
    if (mode === 'submit') {
        emailSec.style.display = 'block';
        emailSec.innerHTML = `
            <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid #dbdade;">
                <label style="font-size:.72rem;font-weight:700;color:black;text-transform:uppercase;
                       letter-spacing:.5px;display:block;margin-bottom:6px;">
                    <i class="fa-solid fa-envelope fa-xs" style="color:#7367f0;margin-right:4px;"></i>
                    Kirim email ke supplier
                </label>
                <input type="text" id="poEmailTo" class="form-control form-control-sm"
                    placeholder="email1@supplier.com, email2@supplier.com">
                <div style="font-size:.72rem;color:black;margin-top:4px;">
                    <i class="fa-solid fa-circle-info fa-xs"></i>
                    Pisah koma untuk beberapa email.
                </div>
            </div>`;
    } else {
        emailSec.style.display = 'none';
        emailSec.innerHTML = '';
    }

    new bootstrap.Modal(document.getElementById('poModal')).show();
}

// ── AJAX: Save ────────────────────────────────────────────────
function doSave() {
    $.ajax({
        type: 'POST', url: '/Buying/PurchaseOrder/save',
        contentType: 'application/json',
        data: JSON.stringify(buildPayload()),
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        beforeSend: () => showBlockUI(),
        success(res) {
            hideBlockUI();
            bootstrap.Modal.getInstance(document.getElementById('poModal'))?.hide();
            Swal.fire({ icon: res.success ? 'success' : 'error',
                        title: res.success ? 'Berhasil!' : 'Gagal', text: res.message })
                .then(() => { if (res.success) location.reload(); });
        },
        error(xhr) {
            hideBlockUI();
            Swal.fire({ icon:'error', title:'Error', text: xhr?.responseJSON?.message ?? 'Server error' });
        }
    });
}

// ── AJAX: Submit ──────────────────────────────────────────────
function doSubmit() {
    const emailRaw = document.getElementById('poEmailTo')?.value?.trim() ?? '';
    $.ajax({
        type: 'POST', url: '/Buying/PurchaseOrder/submit',
        contentType: 'application/json',
        data: JSON.stringify({ id_po: ID_PO, emails: emailRaw }),
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        beforeSend: () => showBlockUI(),
        success(res) {
            hideBlockUI();
            bootstrap.Modal.getInstance(document.getElementById('poModal'))?.hide();
            Swal.fire({ icon: res.success ? 'success' : 'error',
                        title: res.success ? 'PO Dikirim!' : 'Gagal', text: res.message })
                .then(() => { if (res.success) location.reload(); });
        },
        error(xhr) {
            hideBlockUI();
            Swal.fire({ icon:'error', title:'Error', text: xhr?.responseJSON?.message ?? 'Server error' });
        }
    });
}

function openLb(src) { document.getElementById('lbImg').src=src; document.getElementById('lbOverlay').style.display='flex'; }
function closeLb() { document.getElementById('lbOverlay').style.display='none'; }
document.addEventListener('keydown', e => { if(e.key==='Escape') closeLb(); });
</script>