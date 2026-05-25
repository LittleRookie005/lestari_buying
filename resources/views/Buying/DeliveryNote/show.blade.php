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
    .btn-vx-getitems { background:#7367f0;color:#fff; }
    .btn-vx-getitems:hover { background:#5e50ee; }
    .btn-vx-receive { background:#00cfe8;color:#fff; }
    .btn-vx-receive:hover { background:#00b8d4; }
    .po-doc { background:#fff;border-bottom:1px solid #dbdade;padding:.875rem 1.25rem; }
    .po-field-grid { display:grid;grid-template-columns:repeat(6,1fr);gap:.625rem; }
    .po-field-grid-4 { display:grid;grid-template-columns:repeat(4,1fr);gap:.625rem; }
    .po-fld label { display:block;font-size:.67rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px; }
    .po-fld input,.po-fld select,.po-fld textarea { width:100%;padding:.3rem .6rem;font-size:.8rem;border:1px solid #dbdade;border-radius:6px;color:#2c2738;background:#fff;transition:border-color .15s; }
    .po-fld select:disabled { background:#f8f7fa;color:black;cursor:not-allowed; }
    .po-fld textarea[readonly] { background:#f8f7fa;color:black;cursor:not-allowed; }
    .po-fld input:focus,.po-fld select:focus,.po-fld textarea:focus { outline:none;border-color:#7367f0;box-shadow:0 0 0 2px rgba(115,103,240,.12); }
    .po-fld input[readonly] { background:#f8f7fa;color:black; }
    .po-fld textarea { resize:vertical;min-height:52px; }
    .po-section-title { font-size:.7rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;padding:.75rem 1.25rem .375rem;border-top:1px solid #dbdade;display:flex;align-items:center;justify-content:space-between;gap:.5rem;flex-wrap:wrap; }
    .po-tbl-outer { margin:.875rem 1.25rem;border:1px solid #dbdade;border-radius:10px;overflow:hidden; }
    .po-tbl-scroll { overflow-x:auto; }
    .po-tbl { width:100%;border-collapse:collapse;font-size:.8rem;min-width:700px; }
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
    .item-no-badge { width:24px;height:24px;background:#7367f0;color:#fff;border-radius:50%;font-size:11px;font-weight:700;display:inline-flex;align-items:center;justify-content:center; }
    .btn-del-row { background:#fef2f2;color:#dc2626;border:1px solid #fecaca;border-radius:6px;width:28px;height:28px;cursor:pointer;font-size:12px;display:inline-flex;align-items:center;justify-content:center; }
    .btn-del-row:hover { background:#dc2626;color:#fff; }
    .pi-tag { font-size:.66rem;font-weight:700;color:#065f46;background:#d1fae5;padding:1px 6px;border-radius:4px;white-space:nowrap; }
    .quo-tag { font-size:.66rem;font-weight:700;color:#1e40af;background:#dbeafe;padding:1px 6px;border-radius:4px;white-space:nowrap; }
    .po-action-bar { margin:.5rem 1.25rem 1.25rem;padding:.75rem 1.25rem;background:#fff;border:1px solid #dbdade;border-radius:10px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem; }
    .badge-draft { background:#fff0e0;color:#854F0B;padding:2px 10px;border-radius:20px;font-size:.72rem;font-weight:600; }
    .badge-submitted { background:#dbeafe;color:#1e40af;padding:2px 10px;border-radius:20px;font-size:.72rem;font-weight:600; }
    .badge-received { background:#d4f4e2;color:#1a6b3c;padding:2px 10px;border-radius:20px;font-size:.72rem;font-weight:600; }
    .po-empty-items { text-align:center;padding:2.25rem 1rem;color:#a8aaae;font-size:.82rem; }
    .po-empty-items i { font-size:2rem;display:block;margin-bottom:.5rem; }

    /* Summary box */
    .po-summary { margin:.875rem 1.25rem;border:1px solid #dbdade;border-radius:10px;padding:1rem 1.25rem;background:#faf9ff; }
    .po-summary-grid { display:flex;justify-content:flex-end;gap:1.5rem;flex-wrap:wrap; }
    .po-summary-item { text-align:right; }
    .po-summary-item label { font-size:.67rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:2px; }
    .po-summary-item .val { font-size:1rem;font-weight:700;color:#2c2738; }
    .po-summary-item .val.grand { color:#7367f0;font-size:1.15rem; }

    /* Get Items Modal */
    .gi-toolbar { display:flex;gap:.5rem;align-items:center;margin-bottom:.75rem;flex-wrap:wrap; }
    .gi-search { flex:1;min-width:160px;padding:.35rem .7rem;font-size:.8rem;border:1px solid #dbdade;border-radius:6px; }
    .gi-search:focus { outline:none;border-color:#7367f0; }
    .gi-tbl { width:100%;border-collapse:collapse;font-size:.78rem; }
    .gi-tbl thead th { position:sticky;top:0;background:#f3f1ff;padding:.4rem .55rem;font-size:.66rem;font-weight:700;text-transform:uppercase;color:#5e50ee;text-align:left;border-bottom:2px solid #e5e1fd;z-index:1; }
    .gi-tbl tbody td { padding:.4rem .55rem;border-bottom:1px solid #ededed;vertical-align:middle; }
    .gi-tbl tbody tr:hover { background:#faf9ff; }
    .gi-scroll { max-height:46vh;overflow:auto;border:1px solid #dbdade;border-radius:8px; }
    .gi-chk { width:15px;height:15px;accent-color:#7367f0;cursor:pointer; }

    @media (max-width:640px) {
        .po-field-grid { grid-template-columns:1fr 1fr; }
        .po-field-grid-4 { grid-template-columns:1fr; }
        .po-tbl-outer,.po-action-bar,.po-summary { margin-left:.875rem;margin-right:.875rem; }
        .po-ph,.po-doc { padding-left:.875rem;padding-right:.875rem; }
    }

    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button { display: none; }
</style>

<div class="po-wrap">

{{-- ── Page Header ── --}}
<div class="po-ph">
    <div class="po-ph-left">
        <button class="btn-vx-out" onclick="klikBack()">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            <span class="d-none d-sm-inline">Back</span>
        </button>

        @if($Header->Active == "P")
        <a href="/Buying/DeliveryNote/print?id_sj={{ $Header->ID }}"
           target="_blank" class="btn-vx-out" id="btnPrint" style="text-decoration:none;">
            <i class="fa-solid fa-print fa-sm"></i>
            <span class="d-none d-sm-inline">Print</span>
        </a>
        <a href="/Buying/DeliveryNote/packing?id_sj={{ $Header->ID }}"
           target="_blank" class="btn-vx-out" id="btnPrint" style="text-decoration:none;">
            <i class="fa-solid fa-print fa-sm"></i>
            <span class="d-none d-sm-inline">Packing List</span>
        </a>
        @endif

        {{-- @if($Header->ID)
        <a href="/Buying/DeliveryNote/print?id_sj={{ $Header->ID }}"
           target="_blank" class="btn-vx-out" id="btnPrint" style="text-decoration:none;">
            <i class="fa-solid fa-print fa-sm"></i>
            <span class="d-none d-sm-inline">Print</span>
        </a>
        <a href="/Buying/DeliveryNote/packing?id_sj={{ $Header->ID }}"
           target="_blank" class="btn-vx-out" id="btnPrint" style="text-decoration:none;">
            <i class="fa-solid fa-print fa-sm"></i>
            <span class="d-none d-sm-inline">Packing List</span>
        </a>
        @endif --}}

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
                <span class="d-none d-sm-inline">Submit Surat Jalan</span>
                <span class="d-sm-none">Submit</span>
            </button>
        {{-- @elseif($mode === 'submitted')
            <button class="btn-vx btn-vx-receive" id="btnReceive" onclick="openConfirmModal('receive')">
                <i class="fa-solid fa-box-open fa-sm"></i>
                <span class="d-none d-sm-inline">Konfirmasi Diterima</span>
                <span class="d-sm-none">Terima</span>
            </button> --}}
        @elseif($mode === 'received')
            <span class="badge-received">
                <i class="fa-solid fa-circle-check fa-xs"></i> Barang Diterima
            </span>
        @endif
    </div>
</div>

{{-- ── Doc Info ── --}}
<div class="po-doc">
    <div class="po-field-grid">
        <div class="po-fld">
            <label>SJ ID</label>
            <input readonly value="{{ $Header->ID ?? '' }}">
        </div>
        <div class="po-fld">
            <label>Kode Surat Jalan</label>
            <input readonly value="{{ $Header->SW ?? '' }}">
        </div>
        <div class="po-fld">
            <label>Tanggal SJ 发货日期</label>
            <input type="date" id="transDate" value="{{ $Header->TransDate }}"
                   {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}>
        </div>
        <div class="po-fld">
            <label>Status</label>
            <input readonly value="{{ $Header->Status ?? 'New' }}">
        </div>
        <div class="po-fld">
            <label>Entry by</label>
            <input readonly value="{{ $Header->UserName ?? session('UserEntry') }}">
        </div>
        <div class="po-fld">
            <label>Tanggal Diterima 收货日期</label>
            <input type="date" id="receivedDate" value="{{ $Header->ReceivedDate ?? '' }}" readonly>
        </div>
    </div>

    <div class="po-field-grid-4" style="margin-top:.625rem">
        <div class="po-fld">
            <label>Supplier 供应商</label>
            <input type="text" id="supplier" value="{{ $Header->Supplier }}"
                   {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}
                   placeholder="Supplier Name...">
        </div>
        <div class="po-fld">
            <label>Alamat Pengiriman 送货地址</label>
            <input type="text" id="deliveryAddress" value="{{ $Header->DeliveryAddress ?? '' }}"
                   {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}
                   placeholder="Alamat tujuan pengiriman...">
        </div>
        <div class="po-fld">
            <label>Diterima Oleh 签收人</label>
            <input type="text" id="receivedBy" value="{{ $Header->ReceivedBy ?? '' }}" readonly>
        </div>
    </div>
    <div class="po-field" style="margin-top:.625rem">
        <div class="po-fld">
            <label>Remarks 备注</label>
            <textarea id="remarksInput" {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }} placeholder="Catatan tambahan...">{{ $Header->Remarks }}</textarea>
        </div>
    </div>
</div>

{{-- ── Items Table ── --}}
<div class="po-section-title">
    <span>Items Surat Jalan · <span id="itemCountLabel">{{ $countItems }}</span> baris</span>
    <button class="btn-vx btn-vx-getitems" id="btnGetItems" type="button"
            onclick="openGetItemsModal()">
        <i class="fa-solid fa-list-check fa-sm"></i> Get Items dari Purchase Invoice
    </button>
</div>
<div class="po-tbl-outer">
    <div class="po-tbl-scroll">
        <table class="po-tbl">
            <thead>
                <tr>
                    <th style="width:36px">No.</th>
                    <th style="width:100px">Ref PI</th>
                    <th style="width:88px">Ref PO</th>
                    <th class="th-l" style="min-width:180px">Product</th>
                    <th class="th-l" style="min-width:150px">Chinese 中文</th>
                    <th style="min-width:80px">Qty</th>
                    <th style="min-width:70px">UOM</th>
                    <th class="th-l" style="min-width:120px">Note 备注</th>
                    <th style="width:44px"></th>
                </tr>
            </thead>
            <tbody id="sjItemsBody">
                @foreach($items as $item)
                <tr data-ordinal="{{ $loop->iteration }}"
                    data-link-id="{{ $item->LinkID }}"
                    data-link-ord="{{ $item->LinkOrd }}"
                    data-refpo-id="{{ $item->RefPO_ID ?? '' }}"
                    data-refpo-ord="{{ $item->RefPO_Ord ?? '' }}">

                    <td><span class="item-no-badge">{{ $loop->iteration }}</span></td>
                    <td><span class="pi-tag">PI #{{ $item->LinkID }}-{{ $item->LinkOrd }}</span></td>
                    <td>
                        @if($item->RefPO_ID)
                        <span class="quo-tag">PO #{{ $item->RefPO_ID }}-{{ $item->RefPO_Ord }}</span>
                        @else
                        <span style="color:#ccc;font-size:.72rem;">-</span>
                        @endif
                    </td>

                    <td class="td-l"><input class="tbl-inp item-product" readonly value="{{ $item->Product }}"></td>
                    <td class="td-l"><input class="tbl-inp item-chinese" readonly value="{{ $item->ProductChinese }}"></td>
                    <td>
                        <input type="number" style="text-align:center" class="tbl-inp item-qty"
                               value="{{ $item->Qty }}" readonly>
                    </td>
                    <td>
                        <input class="tbl-inp item-uom" readonly value="{{ $item->UnitSW ?? '' }}">
                    </td>
                    <td class="td-l">
                        <input class="tbl-inp item-note" value="{{ $item->Note ?? '' }}"
                               {{ $mode === 'submitted' || $mode === 'received' ? 'readonly' : '' }}
                               placeholder="Optional...">
                    </td>
                    <td>
                        @if($mode !== 'submitted' && $mode !== 'received')
                        <button type="button" class="btn-del-row" onclick="removeItemRow(this)">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="po-empty-items" id="sjEmptyItems" style="{{ $countItems > 0 ? 'display:none;' : '' }}">
        <i class="fa-solid fa-truck-ramp-box"></i>
        没有项目。请点击 <strong>Get Items dari Purchase Invoice</strong> 添加项目。
    </div>
</div>

{{-- ── Summary ── --}}
<div class="po-summary">
    <div class="po-summary-grid">
        <div class="po-summary-item">
            <label>Total Item 总项目</label>
            <div class="val grand" id="summaryTotalItems">{{ $countItems }}</div>
        </div>
        <div class="po-summary-item">
            <label>Total Qty 总数量</label>
            <div class="val grand" id="summaryTotalQty">0</div>
        </div>
    </div>
</div>

{{-- ── Action Bar ── --}}
<div class="po-action-bar">
    <div style="font-size:.8rem;color:black;">
        @if($mode === 'received')
            <span style="color:#28c76f;"><i class="fa-solid fa-circle-check fa-sm"></i> Barang sudah diterima
            @if($Header->ReceivedBy)
                oleh <strong>{{ $Header->ReceivedBy }}</strong>
            @endif
            </span>
        @elseif($mode === 'submitted')
            <span class="badge-submitted"><i class="fa-solid fa-truck fa-xs"></i> Dalam Pengiriman</span>
            &nbsp; Pencet <strong>Konfirmasi Diterima</strong> jika barang sudah sampai
        @elseif($mode === 'view')
            <span class="badge-draft">Draft</span>
            &nbsp; Pencet <strong>Edit</strong> untuk mengubah data
        @else
            <span style="color:#7367f0;"><i class="fa-solid fa-circle-info fa-xs"></i>
            Pilih item dari Purchase Invoice, isi data, lalu simpan</span>
        @endif
    </div>
    <div style="font-size:.75rem;color:black;">
        Total item: <strong id="itemCountFooter" style="color:#2c2738;">{{ $countItems }}</strong>
    </div>
</div>

</div>

{{-- ── Modal: Get Items dari Purchase Invoice ── --}}
<div class="modal fade" id="getItemsModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:10px;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-6">
                    <i class="fa-solid fa-file-invoice me-2" style="color:#7367f0;"></i>
                    Select Purchase Invoice Items / 选择采购发票项目
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p style="font-size:.78rem;color:#a8aaae;margin-bottom:.625rem;">
                    Select PI items to include in this Surat Jalan.
                    Only items not yet assigned to a Surat Jalan are shown. <br>
                    选择要加入送货单的采购发票项目。仅显示尚未分配到送货单的项目。
                </p>
                <div class="gi-toolbar">
                    <input type="text" class="gi-search" id="giSearch"
                           placeholder="搜索产品 / 供应商 / PI..."
                           oninput="renderGiList()">
                    <button class="btn-vx-out" type="button" onclick="loadGiItems()">
                        <i class="fa-solid fa-rotate fa-sm"></i> Refresh
                    </button>
                </div>
                <div class="gi-scroll">
                    <table class="gi-tbl">
                        <thead>
                            <tr>
                                <th style="width:34px;text-align:center;">
                                    <input type="checkbox" class="gi-chk" id="giCheckAll"
                                           onchange="giToggleAll(this)">
                                </th>
                                <th style="width:96px;">Ref PI</th>
                                <th style="width:80px;">Ref PO</th>
                                <th>Product</th>
                                <th>Chinese</th>
                                <th style="width:70px;text-align:right;">Qty</th>
                                <th style="width:50px;">UOM</th>
                                <th>Supplier</th>
                            </tr>
                        </thead>
                        <tbody id="giBody">
                            <tr><td colspan="8" style="text-align:center;padding:1.5rem;color:#a8aaae;">
                                Loading data... / 正在加载数据...
                            </td></tr>
                        </tbody>
                    </table>
                </div>
                <div style="font-size:.75rem;color:#7367f0;margin-top:.5rem;">
                    <i class="fa-solid fa-circle-check fa-xs"></i>
                    <span id="giSelCount">0</span> items selected / 已选择项目
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary btn-sm" id="btnGiConfirm" onclick="confirmGetItems()">
                    <i class="fa-solid fa-plus fa-sm me-1"></i> Add to Surat Jalan
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal konfirmasi ── --}}
<div class="modal fade" id="sjModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:10px;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-6" id="sjModalTitle">Konfirmasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-2" style="font-size:.8rem;" id="sjModalDesc"></p>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Product</th>
                                <th>Ref PI</th>
                                <th class="text-end">Qty</th>
                                <th>UOM</th>
                                <th>Note</th>
                            </tr>
                        </thead>
                        <tbody id="sjModalBody"></tbody>
                        <tfoot id="sjModalFoot"></tfoot>
                    </table>
                </div>
                <div id="receiveSection" style="display:none;"></div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark fa-sm"></i>&nbsp; Batal
                </button>
                <button class="btn btn-primary btn-sm" id="sjModalAction">&nbsp; Konfirmasi</button>
            </div>
        </div>
    </div>
</div>

<script>
    var ID_SJ     = {{ $Header->ID ?? 'null' }};
    var INIT_MODE = '{{ $mode }}';
    var currentMode = INIT_MODE;

    var giItems = [];

    function recalcSummary() {
        let totalQty = 0;
        const rows = document.querySelectorAll('#sjItemsBody tr');
        rows.forEach(tr => {
            totalQty += parseFloat(tr.querySelector('.item-qty')?.value || 0);
        });
        document.getElementById('summaryTotalItems').textContent = rows.length;
        document.getElementById('summaryTotalQty').textContent   = totalQty.toLocaleString('id-ID');
    }

    function renumberRows() {
        const rows = document.querySelectorAll('#sjItemsBody tr');
        rows.forEach((tr, i) => {
            tr.dataset.ordinal = i + 1;
            const badge = tr.querySelector('.item-no-badge');
            if (badge) badge.textContent = i + 1;
        });
        const cnt = rows.length;
        document.getElementById('itemCountLabel').textContent  = cnt;
        document.getElementById('itemCountFooter').textContent = cnt;
        document.getElementById('sjEmptyItems').style.display  = cnt > 0 ? 'none' : '';
        recalcSummary();
    }

    function removeItemRow(btn) {
        btn.closest('tr')?.remove();
        renumberRows();
    }

    function linkKey(id, ord) {
        const a = (id  === null || id  === undefined || id  === '') ? '' : String(id).trim();
        const b = (ord === null || ord === undefined || ord === '') ? '' : String(ord).trim();
        return a + '-' + b;
    }
    function existingLinkKeys() {
        const keys = new Set();
        document.querySelectorAll('#sjItemsBody tr').forEach(tr => {
            keys.add(linkKey(tr.dataset.linkId, tr.dataset.linkOrd));
        });
        return keys;
    }

    function escAttr(s) {
        return String(s ?? '').replace(/"/g, '&quot;').replace(/</g, '&lt;');
    }

    function appendItemRow(it) {
        const piId  = it.IDPI  ?? it.LinkID  ?? '';
        const piOrd = it.OrdPI ?? it.LinkOrd ?? '';
        const poId  = it.RefPO_ID  ?? it.LinkPO_ID  ?? '';
        const poOrd = it.RefPO_Ord ?? it.LinkPO_Ord ?? '';

        const tr = document.createElement('tr');
        tr.dataset.linkId   = piId;
        tr.dataset.linkOrd  = piOrd;
        tr.dataset.refpoId  = poId;
        tr.dataset.refpoOrd = poOrd;

        const poRef = poId
            ? `<span class="quo-tag">PO #${poId}-${poOrd}</span>`
            : `<span style="color:#ccc;font-size:.72rem;">-</span>`;

        tr.innerHTML = `
            <td><span class="item-no-badge">0</span></td>
            <td><span class="pi-tag">PI #${piId}-${piOrd}</span></td>
            <td>${poRef}</td>
            <td class="td-l"><input class="tbl-inp item-product" readonly value="${escAttr(it.Product)}"></td>
            <td class="td-l"><input class="tbl-inp item-chinese" readonly value="${escAttr(it.ProductChinese)}"></td>
            <td><input type="number" style="text-align:center" class="tbl-inp item-qty"
                       value="${it.Qty ?? 0}" readonly></td>
            <td><input class="tbl-inp item-uom" readonly value="${escAttr(it.UnitSW ?? it.Unit ?? '')}"></td>
            <td class="td-l"><input class="tbl-inp item-note" value="" placeholder="Optional..."></td>
            <td><button type="button" class="btn-del-row" onclick="removeItemRow(this)">
                    <i class="fa-solid fa-trash"></i></button></td>
        `;
        document.getElementById('sjItemsBody').appendChild(tr);
    }

    function openGetItemsModal() {
        new bootstrap.Modal(document.getElementById('getItemsModal')).show();
        loadGiItems();
    }

    function loadGiItems() {
        document.getElementById('giBody').innerHTML =
            `<tr><td colspan="8" style="text-align:center;padding:1.5rem;color:#a8aaae;">Memuat data...</td></tr>`;
        $.ajax({
            type: 'GET', url: '/Buying/DeliveryNote/availableItems',
            data: { current_sj: ID_SJ ?? '' },
            dataType: 'JSON',
            success(res) {
                giItems = res.success ? (res.data.items || []) : [];
                renderGiList();
            },
            error() {
                document.getElementById('giBody').innerHTML =
                    `<tr><td colspan="8" style="text-align:center;padding:1.5rem;color:#dc2626;">Gagal memuat data.</td></tr>`;
            }
        });
    }

    function renderGiList() {
        const q       = document.getElementById('giSearch').value.toLowerCase();
        const already = existingLinkKeys();
        const body    = document.getElementById('giBody');
        body.innerHTML = '';

        const filtered = giItems.filter(it => {
            if (already.has(linkKey(it.IDPI, it.OrdPI))) return false;
            if (!q) return true;
            const hay = (it.Product + ' ' + it.ProductChinese + ' ' +
                         it.Supplier + ' ' + it.CodePI + ' ' + it.CodePO).toLowerCase();
            return hay.includes(q);
        });

        if (filtered.length === 0) {
            body.innerHTML =
                `<tr><td colspan="8" style="text-align:center;padding:1.5rem;color:#a8aaae;">No items available. / 没有可用项目。</td></tr>`;
            updateGiCount();
            return;
        }

        filtered.forEach(it => {
            const key = linkKey(it.IDPI, it.OrdPI);
            const poRef = it.LinkPO_ID
                ? `<span class="quo-tag">PO #${it.LinkPO_ID}-${it.LinkPO_Ord}</span>`
                : '-';
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td style="text-align:center;">
                    <input type="checkbox" class="gi-chk gi-row-chk"
                           value="${key}" onchange="updateGiCount()">
                </td>
                <td><span class="pi-tag">${it.CodePI ?? ('PI #' + it.IDPI)}</span><br>
                    <span style="font-size:.66rem;color:#a8aaae;">item ${it.OrdPI}</span></td>
                <td>${poRef}</td>
                <td>${escAttr(it.Product)}</td>
                <td>${escAttr(it.ProductChinese)}</td>
                <td style="text-align:right;">${Number(it.Qty).toLocaleString('id-ID')}</td>
                <td>${escAttr(it.UnitSW)}</td>
                <td>${escAttr(it.Supplier)}</td>
            `;
            body.appendChild(tr);
        });
        document.getElementById('giCheckAll').checked = false;
        updateGiCount();
    }

    function giToggleAll(master) {
        document.querySelectorAll('.gi-row-chk').forEach(cb => { cb.checked = master.checked; });
        updateGiCount();
    }

    function updateGiCount() {
        const n = document.querySelectorAll('.gi-row-chk:checked').length;
        document.getElementById('giSelCount').textContent = n;
    }

    function confirmGetItems() {
        const picked = [...document.querySelectorAll('.gi-row-chk:checked')].map(cb => cb.value);
        if (picked.length === 0) {
            Swal.fire({ icon:'info', title:'No Items 没有项目', text:'Select at least 1 item.\n请至少选择 1 个项目。' });
            return;
        }
        const already = existingLinkKeys();
        let added = 0;
        picked.forEach(key => {
            if (already.has(key)) return;
            const it = giItems.find(x => linkKey(x.IDPI, x.OrdPI) === key);
            if (it) { appendItemRow(it); added++; }
        });
        renumberRows();

        if ((currentMode === 'create' || currentMode === 'edit') && added > 0) {
            const first = giItems.find(x => linkKey(x.IDPI, x.OrdPI) === picked[0]);
            if (first) autofillHeader(first);
        }

        bootstrap.Modal.getInstance(document.getElementById('getItemsModal'))?.hide();
        if (added > 0) {
            Swal.fire({ icon:'success', title:'Success 成功',
                text:`${added} items added to Surat Jalan.\n已添加 ${added} 个项目到送货单。`,
                timer:1400, showConfirmButton:false });
        }
    }

    function autofillHeader(it) {
        const sup = document.getElementById('supplier');
        if (sup && !sup.value.trim()) sup.value = it.Supplier ?? '';
    }

    function collectItems() {
        const rows = [];
        document.querySelectorAll('#sjItemsBody tr').forEach(tr => {
            rows.push({
                ordinal         : parseInt(tr.dataset.ordinal),
                product         : tr.querySelector('.item-product')?.value  ?? '',
                product_chinese : tr.querySelector('.item-chinese')?.value  ?? '',
                qty             : parseFloat(tr.querySelector('.item-qty')?.value ?? 0),
                uom             : tr.querySelector('.item-uom')?.value      ?? '',
                note            : tr.querySelector('.item-note')?.value     ?? '',
                link_id         : parseInt(tr.dataset.linkId   ?? 0),
                link_ord        : parseInt(tr.dataset.linkOrd  ?? 0),
                refpo_id        : parseInt(tr.dataset.refpoId  ?? 0) || null,
                refpo_ord       : parseInt(tr.dataset.refpoOrd ?? 0) || null,
            });
        });
        return rows;
    }

    function buildPayload() {
        return {
            id_sj              : ID_SJ,
            trans_date         : document.getElementById('transDate')?.value         ?? '',
            supplier           : document.getElementById('supplier')?.value          ?? '',
            delivery_address   : document.getElementById('deliveryAddress')?.value    ?? '',
            remarks            : document.getElementById('remarksInput')?.value       ?? '',
            items              : collectItems(),
        };
    }

    function setFormDisabled(disabled) {
        ['supplier','deliveryAddress','remarksInput','transDate']
            .forEach(id => {
                const el = document.getElementById(id);
                if (!el) return;
                el.readOnly = disabled;
            });
        document.querySelectorAll('.item-note')
            .forEach(el => { el.readOnly = disabled; });
        document.querySelectorAll('.btn-del-row')
            .forEach(el => el.style.display = disabled ? 'none' : '');
    }

    function enterEditMode() {
        currentMode = 'edit';
        setFormDisabled(false);
        document.getElementById('btnEdit')?.classList.add('d-none');
        document.getElementById('btnSubmit')?.classList.add('d-none');
        document.getElementById('btnCancelEdit')?.classList.remove('d-none');
        document.getElementById('btnUpdate')?.classList.remove('d-none');
        document.getElementById('btnPrint')?.classList.add('d-none');
        document.getElementById('btnGetItems')?.classList.remove('d-none');
    }

    function cancelEditMode() {
        if (ID_SJ) { klikProses(ID_SJ); return; }
        currentMode = 'view';
        setFormDisabled(true);
    }

    if (currentMode === 'view' || currentMode === 'submitted' || currentMode === 'received') {
        setFormDisabled(true);
        document.getElementById('btnGetItems')?.classList.add('d-none');
    }

    recalcSummary();

    function openConfirmModal(mode) {
        const items = collectItems();
        if ((mode === 'save' || mode === 'update') && items.length === 0) {
            Swal.fire({ icon:'warning', title:'No Items 没有项目', text:'Add at least 1 item.\n请至少添加 1 个项目。' });
            return;
        }
        const cfg = {
            save   : { title:'Simpan Draft Surat Jalan',       desc:'Data berikut akan disimpan:',                 btn:'Simpan Draft',        icon:'fa-floppy-disk',  fn: doSave,    color:'#28c76f' },
            update : { title:'Update Surat Jalan',             desc:'Data Surat Jalan akan diperbarui:',           btn:'Update',              icon:'fa-floppy-disk',  fn: doSave,    color:'#ff9f43' },
            submit : { title:'Submit Surat Jalan',             desc:'Surat Jalan akan disubmit:',                  btn:'Submit',              icon:'fa-paper-plane',  fn: doSubmit,  color:'#7367f0' },
            receive: { title:'Konfirmasi Penerimaan Barang',   desc:'Barang berikut akan dikonfirmasi diterima:',  btn:'Konfirmasi Diterima', icon:'fa-box-open',     fn: doReceive, color:'#00cfe8' },
        };
        const c = cfg[mode];
        document.getElementById('sjModalTitle').textContent = c.title;
        document.getElementById('sjModalDesc').textContent  = c.desc;
        const btn = document.getElementById('sjModalAction');
        btn.innerHTML = `<i class="fa-solid ${c.icon} fa-sm"></i>&nbsp; ${c.btn}`;
        btn.onclick   = c.fn;
        btn.style.background = c.color;
        btn.style.borderColor = c.color;

        const tbody = document.getElementById('sjModalBody');
        tbody.innerHTML = '';
        let sumQty = 0;

        items.forEach((item, i) => {
            sumQty += item.qty;
            tbody.innerHTML += `<tr>
                <td>${i+1}</td>
                <td><div style="font-weight:500;">${item.product}</div>
                    <div style="font-size:.75rem;color:#aaa;">${item.product_chinese}</div></td>
                <td><span class="pi-tag">PI #${item.link_id}-${item.link_ord}</span></td>
                <td class="text-end">${parseFloat(item.qty).toLocaleString('id-ID')}</td>
                <td>${item.uom}</td>
                <td>${item.note || '-'}</td>
            </tr>`;
        });

        document.getElementById('sjModalFoot').innerHTML = `
            <tr class="table-light">
                <td colspan="3" class="text-end fw-bold" style="font-size:.75rem;">Total</td>
                <td class="text-end fw-bold" style="color:#7367f0;">${sumQty.toLocaleString('id-ID')}</td>
                <td colspan="2"></td>
            </tr>`;

        const recSec = document.getElementById('receiveSection');
        if (mode === 'receive') {
            recSec.style.display = 'block';
            recSec.innerHTML = `
                <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid #dbdade;">
                    <label style="font-size:.72rem;font-weight:700;color:black;text-transform:uppercase;
                        letter-spacing:.5px;display:block;margin-bottom:6px;">
                        <i class="fa-solid fa-user-check fa-xs" style="color:#00cfe8;margin-right:4px;"></i>
                        Diterima Oleh / 签收人
                    </label>
                    <input type="text" id="sjReceivedBy" class="form-control form-control-sm"
                        placeholder="Nama penerima barang...">
                </div>`;
        } else {
            recSec.style.display = 'none';
            recSec.innerHTML = '';
        }

        new bootstrap.Modal(document.getElementById('sjModal')).show();
    }

    function doSave() {
        $.ajax({
            type: 'POST', url: '/Buying/DeliveryNote/save',
            contentType: 'application/json',
            data: JSON.stringify(buildPayload()),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            beforeSend: () => showBlockUI(),
            success(res) {
                hideBlockUI();
                bootstrap.Modal.getInstance(document.getElementById('sjModal'))?.hide();
                if (res.success) {
                    Swal.fire({ icon:'success', title:'Berhasil!', text: res.message })
                        .then(() => { klikProses(res.data.idSJ); });
                } else {
                    Swal.fire({ icon:'error', title:'Gagal', text: res.message });
                }
            },
            error(xhr) {
                hideBlockUI();
                Swal.fire({ icon:'error', title:'Error', text: xhr?.responseJSON?.message ?? 'Server error' });
            }
        });
    }

    function doSubmit() {
        $.ajax({
            type: 'POST', url: '/Buying/DeliveryNote/submit',
            contentType: 'application/json',
            data: JSON.stringify({ id_sj: ID_SJ }),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            beforeSend: () => showBlockUI(),
            success(res) {
                hideBlockUI();
                bootstrap.Modal.getInstance(document.getElementById('sjModal'))?.hide();
                if (res.success) {
                    Swal.fire({ icon:'success', title:'Surat Jalan Disubmit!', text: res.message })
                        .then(() => { klikProses(ID_SJ); });
                } else {
                    Swal.fire({ icon:'error', title:'Gagal', text: res.message });
                }
            },
            error(xhr) {
                hideBlockUI();
                Swal.fire({ icon:'error', title:'Error', text: xhr?.responseJSON?.message ?? 'Server error' });
            }
        });
    }

    function doReceive() {
        const receivedBy = document.getElementById('sjReceivedBy')?.value?.trim() ?? '';
        if (!receivedBy) {
            Swal.fire({ icon:'warning', title:'Wajib Diisi', text:'Nama penerima barang harus diisi.' });
            return;
        }
        $.ajax({
            type: 'POST', url: '/Buying/DeliveryNote/receive',
            contentType: 'application/json',
            data: JSON.stringify({ id_sj: ID_SJ, received_by: receivedBy }),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            beforeSend: () => showBlockUI(),
            success(res) {
                hideBlockUI();
                bootstrap.Modal.getInstance(document.getElementById('sjModal'))?.hide();
                if (res.success) {
                    Swal.fire({ icon:'success', title:'Barang Diterima!', text: res.message })
                        .then(() => { klikProses(ID_SJ); });
                } else {
                    Swal.fire({ icon:'error', title:'Gagal', text: res.message });
                }
            },
            error(xhr) {
                hideBlockUI();
                Swal.fire({ icon:'error', title:'Error', text: xhr?.responseJSON?.message ?? 'Server error' });
            }
        });
    }
</script>