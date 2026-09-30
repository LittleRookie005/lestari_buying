{{-- show.blade.php --}}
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
    .po-tag { font-size:.66rem;font-weight:700;color:#854f0b;background:#fff0e0;padding:1px 6px;border-radius:4px;white-space:nowrap; }
    .quo-tag { font-size:.66rem;font-weight:700;color:#1e40af;background:#dbeafe;padding:1px 6px;border-radius:4px;white-space:nowrap; }
    .src-badge { font-size:.58rem;font-weight:700;padding:1px 5px;border-radius:3px;display:inline-block;margin-bottom:2px; }
    .src-badge-pi { background:#d1fae5;color:#065f46; }
    .src-badge-po { background:#fff0e0;color:#854f0b; }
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

    /* Get Items Dropdown */
    .gi-dropdown { position:relative;display:inline-block; }
    .gi-dropdown-btn {
        display:inline-flex;align-items:center;gap:.375rem;padding:.4rem .875rem;
        border-radius:6px;font-size:.8125rem;font-weight:600;cursor:pointer;
        border:none;white-space:nowrap;transition:all .15s;
        background:#7367f0;color:#fff;
    }
    .gi-dropdown-btn:hover { background:#5e50ee; }
    .gi-dropdown-btn .caret { font-size:.6rem;margin-left:2px;transition:transform .2s; }
    .gi-dropdown.open .caret { transform:rotate(180deg); }
    .gi-dropdown-menu {
        display:none;position:absolute;right:0;top:calc(100% + 4px);
        background:#fff;border:1px solid #dbdade;border-radius:8px;
        box-shadow:0 8px 24px rgba(0,0,0,.12);z-index:50;min-width:220px;
        overflow:hidden;
    }
    .gi-dropdown.open .gi-dropdown-menu { display:block; }
    .gi-dropdown-item {
        display:flex;align-items:center;gap:.625rem;padding:.625rem .875rem;
        cursor:pointer;transition:background .1s;border:none;background:none;
        width:100%;text-align:left;font-size:.8rem;color:#2c2738;
    }
    .gi-dropdown-item:hover { background:#f5f3ff; }
    .gi-dropdown-item:first-child { border-bottom:1px solid #f0f0f3; }
    .gi-dropdown-item i.gi-icon {
        width:28px;height:28px;border-radius:6px;display:flex;
        align-items:center;justify-content:center;font-size:.7rem;flex-shrink:0;
    }
    .gi-icon-pi { background:#d1fae5;color:#065f46; }
    .gi-icon-po { background:#fff0e0;color:#854f0b; }
    .gi-dropdown-item .gi-label { font-weight:600;line-height:1.2; }
    .gi-dropdown-item .gi-sub { font-size:.68rem;color:#a8aaae;line-height:1.2; }
    .gi-dropdown-item.disabled {
        opacity:.45;cursor:not-allowed;pointer-events:none;
    }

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

    /* Get Items PO Modal header color */
    .gi-tbl-po thead th { background:#fff8ee;color:#b45309;border-bottom:2px solid #fde68a; }
    .gi-chk-po { accent-color:#ff9f43; }

    @media (max-width:640px) {
        .po-field-grid { grid-template-columns:1fr 1fr; }
        .po-field-grid-4 { grid-template-columns:1fr; }
        .po-tbl-outer,.po-action-bar,.po-summary { margin-left:.875rem;margin-right:.875rem; }
        .po-ph,.po-doc { padding-left:.875rem;padding-right:.875rem; }
        .gi-dropdown-menu { min-width:200px; }
    }

    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button { display: none; }
</style>

<div class="po-wrap">

{{-- ── Page Header ── --}}
<div class="po-ph js-sticky-toolbar">
    <div class="po-ph-left">
        <button class="btn-vx-out" onclick="{{ ($viewOnly ?? false) ? "window.location='/'" : 'klikBack()' }}">
            <i class="fa-solid fa-arrow-left fa-sm"></i>
            <span class="d-none d-sm-inline">{{ __('labels.back') }}</span>
        </button>

        @if($Header->Active == "P")
        <a href="/Buying/DeliveryNote/print?id_sj={{ $Header->ID }}"
           target="_blank" class="btn-vx-out" id="btnPrint" style="text-decoration:none;">
            <i class="fa-solid fa-print fa-sm"></i>
            <span class="d-none d-sm-inline">{{ __('labels.print') }}</span>
        </a>
        <a href="/Buying/DeliveryNote/packing?id_sj={{ $Header->ID }}"
           target="_blank" class="btn-vx-out" id="btnPacking" style="text-decoration:none;">
            <i class="fa-solid fa-print fa-sm"></i>
            <span class="d-none d-sm-inline">{{ __('labels.packing_list') }}</span>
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
                <span class="d-none d-sm-inline">{{ __('labels.submit_delivery_note') }}</span>
                <span class="d-sm-none">{{ __('labels.submit') }}</span>
            </button>
        @elseif($mode === 'received')
            <span class="badge-received">
                <i class="fa-solid fa-circle-check fa-xs"></i> {{ __('labels.received') }}
            </span>
        @endif
    </div>
</div>

{{-- ── Doc Info ── --}}
<div class="po-doc">
    <div class="po-field-grid">
        <div class="po-fld">
            <label>{{ __('labels.delivery_note_id') }}</label>
            <input readonly value="{{ $Header->ID ?? '' }}">
        </div>
        <div class="po-fld">
            <label>{{ __('labels.delivery_note_code') }}</label>
            <input readonly value="{{ $Header->SW ?? '' }}">
        </div>
        <div class="po-fld">
            <label>{{ __('labels.delivery_note_date') }}</label>
            <input type="date" id="transDate" value="{{ $Header->TransDate }}"
                   {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}>
        </div>
        <div class="po-fld">
            <label>{{ __('labels.status') }}</label>
            <input readonly value="{{ $Header->Status ? \App\Helpers\StatusTracker::statusLabel($Header->Status) : __('labels.badge_new') }}">
        </div>
        <div class="po-fld">
            <label>{{ __('labels.entry_by') }}</label>
            <input readonly value="{{ $Header->UserName ?? session('UserEntry') }}">
        </div>
        <div class="po-fld">
            <label>{{ __('labels.received_date') }}</label>
            <input type="date" id="receivedDate" value="{{ $Header->ReceivedDate ?? '' }}" readonly>
        </div>
        {{-- <div class="po-fld">
            <label>Delivery Note ID</label>
            <input readonly value="{{ $Header->ID ?? '' }}">
        </div>
        <div class="po-fld">
            <label>Delivery Note Code</label>
            <input readonly value="{{ $Header->SW ?? '' }}">
        </div>
        <div class="po-fld">
            <label>Delivery Note Date 发货日期</label>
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
            <label>Received Date 收货日期</label>
            <input type="date" id="receivedDate" value="{{ $Header->ReceivedDate ?? '' }}" readonly>
        </div> --}}
    </div>

    <div class="po-field-grid-4" style="margin-top:.625rem">
        <div class="po-fld">
            {{-- <label>Supplier 供应商</label> --}}
            <label>{{ __('labels.supplier') }}</label>
            <input type="text" id="supplier" value="{{ $Header->Supplier }}"
                   {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}
                   placeholder="{{ __('labels.ph_supplier_name') }}">
        </div>
        <div class="po-fld">
            {{-- <label>Delivery Address 送货地址</label> --}}
            <label>{{ __('labels.delivery_address') }}</label>
            <input type="text" id="deliveryAddress" value="{{ $Header->DeliveryAddress ?? '' }}"
                   {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}
                   placeholder="{{ __('labels.ph_delivery_address') }}">
        </div>
        <div class="po-fld">
            {{-- <label>Received By 签收人</label> --}}
            <label>{{ __('labels.received_by') }}</label>
            <input type="text" id="receivedBy" value="{{ $Header->ReceivedBy ?? '' }}" readonly>
        </div>
    </div>
    <div class="po-field" style="margin-top:.625rem">
        <div class="po-fld">
            {{-- <label>Remarks 备注</label> --}}
            <label>{{ __('labels.remarks') }}</label>
            <textarea id="remarksInput" {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }} placeholder="{{ __('labels.ph_additional_notes') }}">{{ $Header->Remarks }}</textarea>
        </div>
    </div>
</div>

{{-- ── Items Table ── --}}
<div class="po-section-title">
    {{-- <span>Items · <span id="itemCountLabel">{{ $countItems }}</span> rows</span> --}}
    <span>{{ __('labels.items') }} · <span id="itemCountLabel">{{ $countItems }}</span> {{ __('labels.rows') }}</span>

    {{-- Dropdown Get Items --}}
    <div class="gi-dropdown" id="giDropdown">
        <button class="gi-dropdown-btn" id="btnGetItems" type="button" onclick="toggleGiDropdown()">
            <i class="fa-solid fa-list-check fa-sm"></i>
            {{-- <span>Get Items</span> --}}
            <span>{{ __('labels.get_items') }}</span>
            <i class="fa-solid fa-chevron-down caret"></i>
        </button>
        <div class="gi-dropdown-menu" id="giDropdownMenu">
            <button class="gi-dropdown-item" id="giOptPO" onclick="openGetItemsPOModal()">
                <i class="fa-solid fa-cart-shopping gi-icon gi-icon-po"></i>
                <div>
                    <div class="gi-label">{{ __('labels.from_purchase_order') }}</div>
                    {{-- <div class="gi-label">From Purchase Order</div>
                    <div class="gi-sub">采购订单</div> --}}
                </div>
            </button>
            <button class="gi-dropdown-item" id="giOptPI" onclick="openGetItemsModal()">
                <i class="fa-solid fa-file-invoice gi-icon gi-icon-pi"></i>
                <div>
                    <div class="gi-label">{{ __('labels.from_purchase_invoice') }}</div>
                    {{-- <div class="gi-label">From Invoice (PI)</div>
                    <div class="gi-sub">采购发票</div> --}}
                </div>
            </button>
        </div>
    </div>
</div>

<div class="po-tbl-outer">
    <div class="po-tbl-scroll">
        <table class="po-tbl">
            <thead>
                <tr>
                    <th style="width:36px">{{ __('labels.no') }}</th>
                    {{-- <th style="width:60px">{{ __('labels.source') }}</th> --}}
                    <th style="width:70px">{{ __('labels.source') }}</th>
                    <th style="width:100px">{{ __('labels.ref') }}</th>
                    <th class="th-l" style="min-width:180px">{{ __('labels.product') }}</th>
                    <th class="th-l" style="min-width:150px">{{ __('labels.product_chinese_name') }}</th>
                    <th style="min-width:80px">{{ __('labels.qty') }}</th>
                    <th style="min-width:70px">{{ __('labels.uom') }}</th>
                    <th class="th-l" style="min-width:120px">{{ __('labels.note') }}</th>
                    <th style="width:44px"></th>
                </tr>
                {{-- <tr>
                    <th style="width:36px">No.</th>
                    <th style="width:60px">Source</th>
                    <th style="width:100px">Ref</th>
                    <th class="th-l" style="min-width:180px">Product</th>
                    <th class="th-l" style="min-width:150px">Chinese 中文</th>
                    <th style="min-width:80px">Qty</th>
                    <th style="min-width:70px">UOM</th>
                    <th class="th-l" style="min-width:120px">Note 备注</th>
                    <th style="width:44px"></th>
                </tr> --}}
            </thead>
            <tbody id="sjItemsBody">
                @foreach($items as $item)
                @php $srcType = $item->SourceType ?? 'PI'; @endphp
                <tr data-ordinal="{{ $loop->iteration }}"
                    data-source-type="{{ $srcType }}"
                    data-link-id="{{ $item->LinkID }}"
                    data-link-ord="{{ $item->LinkOrd }}"
                    data-refpo-id="{{ $item->RefPO_ID ?? '' }}"
                    data-refpo-ord="{{ $item->RefPO_Ord ?? '' }}">

                    <td><span class="item-no-badge">{{ $loop->iteration }}</span></td>

                    <td>
                        @if($srcType === 'PO')
                            <span class="src-badge src-badge-po">{{ __('labels.po') }}</span>
                            {{-- <span class="src-badge src-badge-po">PO</span> --}}
                        @else
                            <span class="src-badge src-badge-pi">{{ __('labels.pi') }}</span>
                            {{-- <span class="src-badge src-badge-pi">PI</span> --}}
                        @endif
                    </td>

                    <td>
                        @if($srcType === 'PO')
                            <span class="po-tag">PO #{{ $item->LinkID }}-{{ $item->LinkOrd }}</span>
                        @else
                            <span class="pi-tag">PI #{{ $item->LinkID }}-{{ $item->LinkOrd }}</span>
                            @if($item->RefPO_ID)
                                <br><span class="quo-tag" style="font-size:.6rem;">PO #{{ $item->RefPO_ID }}-{{ $item->RefPO_Ord }}</span>
                            @endif
                        @endif
                    </td>

                    <td class="td-l"><input class="tbl-inp item-product" readonly value="{{ $item->Product }}"></td>
                    <td class="td-l"><input class="tbl-inp item-chinese" readonly value="{{ $item->ProductChinese }}"></td>
                    <td>
                        <input type="text" inputmode="decimal" style="text-align:center" class="tbl-inp item-qty js-num"
                               value="{{ $item->Qty }}" readonly>
                    </td>
                    <td>
                        <input class="tbl-inp item-uom" readonly value="{{ $item->UnitSW ?? '' }}">
                    </td>
                    <td class="td-l">
                        <input class="tbl-inp item-note" value="{{ $item->Note ?? '' }}"
                               {{ $mode === 'submitted' || $mode === 'received' ? 'readonly' : '' }}
                               placeholder="{{ __('labels.ph_optional') }}.">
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
        {{-- 没有项目。请点击 <strong>Get Items</strong> 添加项目。 --}}
        <strong>{{ __('labels.get_items') }}</strong>
    </div>
</div>

{{-- ── Summary ── --}}
<div class="po-summary">
    <div class="po-summary-grid">
        <div class="po-summary-item">
            <label>{{ __('labels.total_item') }}</label>
            <div class="val grand" id="summaryTotalItems">{{ $countItems }}</div>
        </div>
        <div class="po-summary-item">
            <label>{{ __('labels.total_qty') }}</label>
            <div class="val grand" id="summaryTotalQty">0</div>
        </div>
    </div>
</div>

{{-- ── Action Bar ── --}}
<div class="po-action-bar">
    <div style="font-size:.8rem;color:black;">
        @if($mode === 'received')
            <span style="color:#28c76f;"><i class="fa-solid fa-circle-check fa-sm"></i> {{ __('messages.goods_have_been_received') }}
            @if($Header->ReceivedBy)
                {{ __('labels.received_by') }} <strong>{{ $Header->ReceivedBy }}</strong>
            @endif
            </span>
        @elseif($mode === 'submitted')
            <span class="badge-submitted"><i class="fa-solid fa-truck fa-xs"></i> {{ __('labels.in_transit') }}</span>
            &nbsp; {{ __('labels.received_by') }} <strong> {{ __('labels.confirm_receipt') }}</strong> {{ __('messages.once_the_goods_have_arrived') }}
        @elseif($mode === 'view')
            <span class="badge-draft">{{ __('labels.badge_draft') }}</span>
            &nbsp; {{ __('labels.press') }} <strong>{{ __('labels.edit') }}</strong> {{ __('labels.to_modify_the_data') }}
        @else
            <span style="color:#7367f0;"><i class="fa-solid fa-circle-info fa-xs"></i>
            {{ __('messages.delivery_items_from') }}</span>
        @endif
    </div>
    <div style="font-size:.75rem;color:black;">
        {{ __('labels.total_item') }}: <strong id="itemCountFooter" style="color:#2c2738;">{{ $countItems }}</strong>
    </div>    
    {{-- <div style="font-size:.8rem;color:black;">
        @if($mode === 'received')
            <span style="color:#28c76f;"><i class="fa-solid fa-circle-check fa-sm"></i> Goods have been received
            @if($Header->ReceivedBy)
                by <strong>{{ $Header->ReceivedBy }}</strong>
            @endif
            </span>
        @elseif($mode === 'submitted')
            <span class="badge-submitted"><i class="fa-solid fa-truck fa-xs"></i> In Transit</span>
            &nbsp; Click <strong>Confirm Receipt</strong> once the goods have arrived
        @elseif($mode === 'view')
            <span class="badge-draft">Draft</span>
            &nbsp; Click <strong>Edit</strong> to modify the data
        @else
            <span style="color:#7367f0;"><i class="fa-solid fa-circle-info fa-xs"></i>
            Select items from a Purchase Invoice or Purchase Order, fill in the details, then save</span>
        @endif
    </div>
    <div style="font-size:.75rem;color:black;">
        Total item: <strong id="itemCountFooter" style="color:#2c2738;">{{ $countItems }}</strong>
    </div> --}}
</div>

</div>

{{-- ══════════════════════════════════════════════════════════════════
     Modal: Get Items dari Purchase Invoice
     ══════════════════════════════════════════════════════════════════ --}}
<div class="modal fade" id="getItemsModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:10px;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-6">
                    <i class="fa-solid fa-file-invoice me-2" style="color:#7367f0;"></i>
                    {{-- Select Purchase Invoice Items / 选择采购发票项目 --}}
                    {{ __('messages.select_purchase_invoice_items') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p style="font-size:.78rem;color:#a8aaae;margin-bottom:.625rem;">
                    {{ __('messages.modal_sj_from_inv') }}
                    {{-- Select PI items to include in this Surat Jalan.
                    Only items not yet assigned to a Surat Jalan are shown. <br>
                    选择要加入送货单的采购发票项目。仅显示尚未分配到送货单的项目。 --}}
                </p>
                <div class="gi-toolbar">
                    <input type="text" class="gi-search" id="giSearch"
                           placeholder="{{ __('labels.ph_find_modal') }}"
                           oninput="renderGiList()">
                    <button class="btn-vx-out" type="button" onclick="loadGiItems()">
                        <i class="fa-solid fa-rotate fa-sm"></i> {{ __('labels.refresh') }}
                    </button>
                </div>
                <div class="gi-scroll">
                    <table class="gi-tbl">
                        <thead>
                            <tr>
                                <th style="width:34px;text-align:center;">
                                    <input type="checkbox" class="gi-chk" id="giCheckAll"
                                           onchange="giToggleAll(this, 'pi')">
                                </th>
                                <th style="width:96px;">{{ __('labels.ref_no_inv') }}</th>
                                <th style="width:80px;">{{ __('labels.ref_no_po') }}</th>
                                <th>{{ __('labels.product') }}</th>
                                <th>{{ __('labels.product_chinese_name') }}</th>
                                <th style="width:70px;text-align:right;">{{ __('labels.qty') }}</th>
                                <th style="width:50px;">{{ __('labels.uom') }}</th>
                                <th>{{ __('labels.supplier') }}</th>
                            </tr>
                            {{-- <tr>
                                <th style="width:34px;text-align:center;">
                                    <input type="checkbox" class="gi-chk" id="giCheckAll"
                                           onchange="giToggleAll(this, 'pi')">
                                </th>
                                <th style="width:96px;">Ref PI</th>
                                <th style="width:80px;">Ref PO</th>
                                <th>Product</th>
                                <th>Chinese</th>
                                <th style="width:70px;text-align:right;">Qty</th>
                                <th style="width:50px;">UOM</th>
                                <th>Supplier</th>
                            </tr> --}}
                        </thead>
                        <tbody id="giBody">
                            <tr><td colspan="8" style="text-align:center;padding:1.5rem;color:#a8aaae;">
                                {{ __('labels.loading_data') }}
                            </td></tr>
                        </tbody>
                    </table>
                </div>
                <div style="font-size:.75rem;color:#7367f0;margin-top:.5rem;">
                    <i class="fa-solid fa-circle-check fa-xs"></i>
                    <span id="giSelCount">0</span> {{ __('labels.items_selected') }}
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">{{ __('labels.cancel') }}</button>
                <button class="btn btn-primary btn-sm" id="btnGiConfirm" onclick="confirmGetItems()">
                    <i class="fa-solid fa-plus fa-sm me-1"></i> {{ __('labels.add_to_delivery_note') }}
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════════
     Modal: Get Items dari Purchase Order
     ══════════════════════════════════════════════════════════════════ --}}
<div class="modal fade" id="getItemsPOModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border-radius:10px;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-6">
                    <i class="fa-solid fa-cart-shopping me-2" style="color:#ff9f43;"></i>
                    {{ __('messages.select_po_items') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p style="font-size:.78rem;color:#a8aaae;margin-bottom:.625rem;">
                    {{ __('messages.modal_sj_from_po') }}
                </p>
                <div class="gi-toolbar">
                    <input type="text" class="gi-search" id="giSearchPO"
                           placeholder="{{ __('labels.ph_find_modal') }}"
                           oninput="renderGiListPO()">
                    <button class="btn-vx-out" type="button" onclick="loadGiItemsPO()">
                        <i class="fa-solid fa-rotate fa-sm"></i> {{ __('labels.refresh') }}
                    </button>
                </div>
                <div class="gi-scroll">
                    <table class="gi-tbl gi-tbl-po">
                        <thead>
                            <tr>
                                <th style="width:34px;text-align:center;">
                                    <input type="checkbox" class="gi-chk gi-chk-po" id="giCheckAllPO"
                                           onchange="giToggleAll(this, 'po')">
                                </th>
                                <th style="width:96px;">{{ __('labels.ref_no_po') }}</th>
                                <th>{{ __('labels.product') }}</th>
                                <th>{{ __('labels.product_chinese_name') }}</th>
                                <th style="width:70px;text-align:right;">{{ __('labels.qty') }}</th>
                                <th style="width:50px;">{{ __('labels.uom') }}</th>
                                <th>{{ __('labels.supplier') }}</th>
                            </tr>
                            {{-- <tr>
                                <th style="width:34px;text-align:center;">
                                    <input type="checkbox" class="gi-chk gi-chk-po" id="giCheckAllPO"
                                           onchange="giToggleAll(this, 'po')">
                                </th>
                                <th style="width:96px;">Ref PO</th>
                                <th>Product</th>
                                <th>Chinese</th>
                                <th style="width:70px;text-align:right;">Qty</th>
                                <th style="width:50px;">UOM</th>
                                <th>Supplier</th>
                            </tr> --}}
                        </thead>
                        <tbody id="giBodyPO">
                            <tr><td colspan="7" style="text-align:center;padding:1.5rem;color:#a8aaae;">
                                {{ __('labels.loading_data') }}
                            </td></tr>
                        </tbody>
                    </table>
                </div>
                <div style="font-size:.75rem;color:#ff9f43;margin-top:.5rem;">
                    <i class="fa-solid fa-circle-check fa-xs"></i>
                    <span id="giSelCountPO">0</span> {{ __('labels.items_selected') }}
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">{{ __('labels.cancel') }}</button>
                <button class="btn btn-sm" style="background:#ff9f43;color:#fff;border-color:#ff9f43;"
                        onclick="confirmGetItemsPO()">
                    <i class="fa-solid fa-plus fa-sm me-1"></i> {{ __('labels.add_to_delivery_note') }}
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
                <h5 class="modal-title fw-bold fs-6" id="sjModalTitle">{{ __('messages.confirmation') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-2" style="font-size:.8rem;" id="sjModalDesc"></p>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>{{ __('labels.no') }}</th>
                                <th>{{ __('labels.source') }}</th>
                                <th>{{ __('labels.product') }}</th>
                                <th>{{ __('labels.ref') }}</th>
                                <th class="text-end">{{ __('labels.qty') }}</th>
                                <th>{{ __('labels.uom') }}</th>
                                <th>{{ __('labels.note') }}</th>
                            </tr>
                            {{-- <tr>
                                <th>No</th>
                                <th>Source</th>
                                <th>Product</th>
                                <th>Ref</th>
                                <th class="text-end">Qty</th>
                                <th>UOM</th>
                                <th>Note</th>
                            </tr> --}}
                        </thead>
                        <tbody id="sjModalBody"></tbody>
                        <tfoot id="sjModalFoot"></tfoot>
                    </table>
                </div>
                <div id="receiveSection" style="display:none;"></div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark fa-sm"></i>&nbsp; {{ __('labels.cancel') }}
                </button>
                <button class="btn btn-primary btn-sm" id="sjModalAction">&nbsp; {{ __('labels.confirm') }}</button>
            </div>
        </div>
    </div>
</div>

<script>
    var ID_SJ     = {{ $Header->ID ?? 'null' }};
    var INIT_MODE = '{{ $mode }}';
    var currentMode = INIT_MODE;

    var giItems   = [];
    var giItemsPO = [];

    // ══════════════════════════════════════════════════════════════
    //  Dropdown Get Items
    // ══════════════════════════════════════════════════════════════

    function toggleGiDropdown() {
        var dd = document.getElementById('giDropdown');
        dd.classList.toggle('open');
        if (dd.classList.contains('open')) refreshDropdownState();
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        var dd = document.getElementById('giDropdown');
        if (dd && !dd.contains(e.target)) dd.classList.remove('open');
    });

    function getExistingSourceType() {
        var rows = document.querySelectorAll('#sjItemsBody tr');
        if (rows.length === 0) return null;
        return rows[0].dataset.sourceType || 'PI';
    }

    function refreshDropdownState() {
        var src = getExistingSourceType();
        var optPI = document.getElementById('giOptPI');
        var optPO = document.getElementById('giOptPO');

        optPI.classList.remove('disabled');
        optPO.classList.remove('disabled');

        if (src === 'PO') {
            optPI.classList.add('disabled');
            // optPI.title = 'PO items already exist and cannot be combined with Invoice items.';
            optPI.title = lang.po_cannot_combine_inv_sj;
        } else if (src === 'PI') {
            optPO.classList.add('disabled');
            optPO.title = lang.inv_cannot_combine_po_sj;
        } else {
            optPI.title = '';
            optPO.title = '';
        }
    }

    // ── Helpers ──────────────────────────────────────────────────

    function recalcSummary() {
        var totalQty = 0;
        var rows = document.querySelectorAll('#sjItemsBody tr');
        rows.forEach(function(tr) {
            totalQty += NumFmt.parse(tr.querySelector('.item-qty')?.value ||  0);
        });
        document.getElementById('summaryTotalItems').textContent = rows.length;
        document.getElementById('summaryTotalQty').textContent   = NumFmt.format(totalQty);
    }

    function renumberRows() {
        var rows = document.querySelectorAll('#sjItemsBody tr');
        rows.forEach(function(tr, i) {
            tr.dataset.ordinal = i + 1;
            var badge = tr.querySelector('.item-no-badge');
            if (badge) badge.textContent = i + 1;
        });
        var cnt = rows.length;
        document.getElementById('itemCountLabel').textContent  = cnt;
        document.getElementById('itemCountFooter').textContent = cnt;
        document.getElementById('sjEmptyItems').style.display  = cnt > 0 ? 'none' : '';
        recalcSummary();
    }

    function removeItemRow(btn) {
        btn.closest('tr')?.remove();
        renumberRows();
    }

    function linkKey(srcType, id, ord) {
        var a = (id  === null || id  === undefined || id  === '') ? '' : String(id).trim();
        var b = (ord === null || ord === undefined || ord === '') ? '' : String(ord).trim();
        return (srcType || 'PI') + '-' + a + '-' + b;
    }

    function existingLinkKeys() {
        var keys = new Set();
        document.querySelectorAll('#sjItemsBody tr').forEach(function(tr) {
            keys.add(linkKey(tr.dataset.sourceType, tr.dataset.linkId, tr.dataset.linkOrd));
        });
        return keys;
    }

    function escAttr(s) {
        return String(s ?? '').replace(/"/g, '&quot;').replace(/</g, '&lt;');
    }

    // ── Source guard ────────────────────────────────────────────

    function canUseSource(wantedSrc) {
        var existing = getExistingSourceType();
        if (existing === null) return true;
        if (existing === wantedSrc) return true;

        var fromLabel = wantedSrc === 'PO' ? lang.purchase_order : lang.purchase_invoice;
        var hasLabel  = existing  === 'PO' ? lang.purchase_order : lang.purchase_invoice;
        Swal.fire({
            icon: 'warning',
            title: lang.cannot_be_mixed,
            html: lang.sj_already_contain_items + '<strong>' + hasLabel + '</strong>.<br>' +
                  lang.items_from + '<strong>' + fromLabel + '</strong>'+ lang.cannot_be_added + '<br><br>',
            // icon: 'warning',
            // title: 'Cannot Be Mixed',
            // html: 'This Delivery Note already contains items from <strong>' + hasLabel + '</strong>.<br>' +
            //       'Items from <strong>' + fromLabel + '</strong> cannot be added.<br><br>' +
            //       '<span style="font-size:.8rem;color:#a8aaae;">送货单不能混合来源。请清除现有项目后再切换来源。</span>',
        });
        return false;
    }

    // ── Append row (PI source) ──────────────────────────────────

    function appendItemRowPI(it) {
        var piId  = it.IDPI  ?? it.LinkID  ?? '';
        var piOrd = it.OrdPI ?? it.LinkOrd ?? '';
        var poId  = it.RefPO_ID  ?? it.LinkPO_ID  ?? '';
        var poOrd = it.RefPO_Ord ?? it.LinkPO_Ord ?? '';

        var tr = document.createElement('tr');
        tr.dataset.sourceType = 'PI';
        tr.dataset.linkId     = piId;
        tr.dataset.linkOrd    = piOrd;
        tr.dataset.refpoId    = poId;
        tr.dataset.refpoOrd   = poOrd;

        var poRef = poId
            ? '<br><span class="quo-tag" style="font-size:.6rem;">PO #' + poId + '-' + poOrd + '</span>'
            : '';

        tr.innerHTML =
            '<td><span class="item-no-badge">0</span></td>' +
            `<td><span class="src-badge src-badge-pi">${lang.pi}</span></td>` +
            '<td><span class="pi-tag">PI #' + piId + '-' + piOrd + '</span>' + poRef + '</td>' +
            '<td class="td-l"><input class="tbl-inp item-product" readonly value="' + escAttr(it.Product) + '"></td>' +
            '<td class="td-l"><input class="tbl-inp item-chinese" readonly value="' + escAttr(it.ProductChinese) + '"></td>' +
            '<td><input type="text" inputmode="decimal" style="text-align:center" class="tbl-inp item-qty js-num" value="' + (it.Qty ?? 0) + '" readonly></td>' +
            '<td><input class="tbl-inp item-uom" readonly value="' + escAttr(it.UnitSW ?? it.Unit ?? '') + '"></td>' +
            `<td class="td-l"><input class="tbl-inp item-note" value="" placeholder="${lang.ph_optional}"></td>` +
            '<td><button type="button" class="btn-del-row" onclick="removeItemRow(this)"><i class="fa-solid fa-trash"></i></button></td>';

        document.getElementById('sjItemsBody').appendChild(tr);
    }

    // ── Append row (PO source) ──────────────────────────────────

    function appendItemRowPO(it) {
        var poId  = it.IDPO  ?? '';
        var poOrd = it.OrdPO ?? '';

        var tr = document.createElement('tr');
        tr.dataset.sourceType = 'PO';
        tr.dataset.linkId     = poId;
        tr.dataset.linkOrd    = poOrd;
        tr.dataset.refpoId    = poId;
        tr.dataset.refpoOrd   = poOrd;

        tr.innerHTML =
            '<td><span class="item-no-badge">0</span></td>' +
            `<td><span class="src-badge src-badge-po">${lang.po}</span></td>` +
            '<td><span class="po-tag">PO #' + poId + '-' + poOrd + '</span></td>' +
            '<td class="td-l"><input class="tbl-inp item-product" readonly value="' + escAttr(it.Product) + '"></td>' +
            '<td class="td-l"><input class="tbl-inp item-chinese" readonly value="' + escAttr(it.ProductChinese) + '"></td>' +
            '<td><input type="text" inputmode="decimal" style="text-align:center" class="tbl-inp item-qty js-num" value="' + (it.Qty ?? 0) + '" readonly></td>' +
            '<td><input class="tbl-inp item-uom" readonly value="' + escAttr(it.UnitSW ?? '') + '"></td>' +
            `<td class="td-l"><input class="tbl-inp item-note" value="" placeholder="${lang.ph_optional}"></td>` +
            '<td><button type="button" class="btn-del-row" onclick="removeItemRow(this)"><i class="fa-solid fa-trash"></i></button></td>';

        document.getElementById('sjItemsBody').appendChild(tr);
    }

    // ══════════════════════════════════════════════════════════════
    //  GET ITEMS dari Purchase Invoice
    // ══════════════════════════════════════════════════════════════

    function openGetItemsModal() {
        document.getElementById('giDropdown').classList.remove('open');
        if (!canUseSource('PI')) return;
        new bootstrap.Modal(document.getElementById('getItemsModal')).show();
        loadGiItems();
    }

    function loadGiItems() {
        document.getElementById('giBody').innerHTML =
            `<tr><td colspan="8" style="text-align:center;padding:1.5rem;color:#a8aaae;">${lang.loading_data}</td></tr>`;
        $.ajax({
            type: 'GET', url: '/Buying/DeliveryNote/availableItems',
            data: { current_sj: ID_SJ ?? '' },
            dataType: 'JSON',
            success: function(res) {
                giItems = res.success ? (res.data.items || []) : [];
                renderGiList();
            },
            error: function() {
                document.getElementById('giBody').innerHTML =
                    '<tr><td colspan="8" style="text-align:center;padding:1.5rem;color:#dc2626;"Failed to load data.</td></tr>';
            }
        });
    }

    function renderGiList() {
        var q       = document.getElementById('giSearch').value.toLowerCase();
        var already = existingLinkKeys();
        var body    = document.getElementById('giBody');
        body.innerHTML = '';

        var filtered = giItems.filter(function(it) {
            if (already.has(linkKey('PI', it.IDPI, it.OrdPI))) return false;
            if (!q) return true;
            var hay = (it.Product + ' ' + it.ProductChinese + ' ' +
                       it.Supplier + ' ' + it.CodePI).toLowerCase();
            return hay.includes(q);
        });

        if (filtered.length === 0) {
            body.innerHTML =
                `<tr><td colspan="8" style="text-align:center;padding:1.5rem;color:#a8aaae;">${lang.no_items_available}</td></tr>`;
            updateGiCount('pi');
            return;
        }

        filtered.forEach(function(it) {
            var key = linkKey('PI', it.IDPI, it.OrdPI);
            var poRef = it.LinkPO_ID
                ? '<span class="quo-tag">PO #' + it.LinkPO_ID + '-' + it.LinkPO_Ord + '</span>'
                : '-';
            var tr = document.createElement('tr');

            tr.setAttribute('style', 'cursor:pointer;');
            tr.addEventListener('click', function(e) {
                // Kalau yang diklik memang checkbox-nya sendiri, biarkan default
                if (e.target.type === 'checkbox') return;
                
                const chk = this.querySelector('.gi-row-chk-pi');
                if (chk) {
                    chk.checked = !chk.checked;
                    updateGiCount('pi');
                }
            });

            tr.innerHTML =
                '<td style="text-align:center;">' +
                    '<input type="checkbox" class="gi-chk gi-row-chk-pi" value="' + key + '" onchange="updateGiCount(\'pi\')">' +
                '</td>' +
                '<td><span class="pi-tag">' + (it.CodePI ?? ('PI #' + it.IDPI)) + '</span><br>' +
                    '<span style="font-size:.66rem;color:#a8aaae;">item ' + it.OrdPI + '</span></td>' +
                '<td>' + poRef + '</td>' +
                '<td>' + escAttr(it.Product) + '</td>' +
                '<td>' + escAttr(it.ProductChinese) + '</td>' +
                '<td style="text-align:right;">' + NumFmt.format(it.Qty) + '</td>' +
                '<td>' + escAttr(it.UnitSW) + '</td>' +
                '<td>' + escAttr(it.Supplier) + '</td>';
            body.appendChild(tr);
        });

        document.getElementById('giCheckAll').checked = false;
        updateGiCount('pi');
    }

    function confirmGetItems() {
        var picked = [];
        document.querySelectorAll('.gi-row-chk-pi:checked').forEach(function(cb) { picked.push(cb.value); });
        if (picked.length === 0) {
            Swal.fire({ icon:'info', title:lang.no_items, text:lang.please_select_item });
            return;
        }
        var already = existingLinkKeys();
        var added = 0;
        picked.forEach(function(key) {
            if (already.has(key)) return;
            var it = giItems.find(function(x) { return linkKey('PI', x.IDPI, x.OrdPI) === key; });
            if (it) { appendItemRowPI(it); added++; }
        });
        renumberRows();

        if ((currentMode === 'create' || currentMode === 'edit') && added > 0) {
            var first = giItems.find(function(x) { return linkKey('PI', x.IDPI, x.OrdPI) === picked[0]; });
            if (first) autofillHeader(first);
        }

        bootstrap.Modal.getInstance(document.getElementById('getItemsModal'))?.hide();
        if (added > 0) {
            Swal.fire({ icon:'success', title:lang.success,
                // text: added + ' items added from Invoice.\n已从发票添加 ' + added + ' 个项目。',
                text: added + lang.items_added,
                timer:1400, showConfirmButton:false });
        }
    }

    // ══════════════════════════════════════════════════════════════
    //  GET ITEMS dari Purchase Order
    // ══════════════════════════════════════════════════════════════

    function openGetItemsPOModal() {
        document.getElementById('giDropdown').classList.remove('open');
        if (!canUseSource('PO')) return;
        new bootstrap.Modal(document.getElementById('getItemsPOModal')).show();
        loadGiItemsPO();
    }

    function loadGiItemsPO() {
        document.getElementById('giBodyPO').innerHTML =
            `<tr><td colspan="7" style="text-align:center;padding:1.5rem;color:#a8aaae;">${lang.loading_data}</td></tr>`;
        $.ajax({
            type: 'GET', url: '/Buying/DeliveryNote/availableItemsPO',
            dataType: 'JSON',
            success: function(res) {
                giItemsPO = res.success ? (res.data.items || []) : [];
                renderGiListPO();
            },
            error: function() {
                document.getElementById('giBodyPO').innerHTML =
                    `<tr><td colspan="7" style="text-align:center;padding:1.5rem;color:#dc2626;">${lang.failed_to_load}</td></tr>`;
            }
        });
    }

    function renderGiListPO() {
        var q       = document.getElementById('giSearchPO').value.toLowerCase();
        var already = existingLinkKeys();
        var body    = document.getElementById('giBodyPO');
        body.innerHTML = '';

        var filtered = giItemsPO.filter(function(it) {
            if (already.has(linkKey('PO', it.IDPO, it.OrdPO))) return false;
            if (!q) return true;
            var hay = (it.Product + ' ' + it.ProductChinese + ' ' +
                       it.Supplier + ' ' + it.CodePO).toLowerCase();
            return hay.includes(q);
        });

        if (filtered.length === 0) {
            body.innerHTML =
                `<tr><td colspan="7" style="text-align:center;padding:1.5rem;color:#a8aaae;">${lang.no_items_available}</td></tr>`;
            updateGiCount('po');
            return;
        }

        filtered.forEach(function(it) {
            var key = linkKey('PO', it.IDPO, it.OrdPO);
            var tr = document.createElement('tr');

            tr.setAttribute('style', 'cursor:pointer;');
            tr.addEventListener('click', function(e) {
                // Kalau yang diklik memang checkbox-nya sendiri, biarkan default
                if (e.target.type === 'checkbox') return;
                
                const chk = this.querySelector('.gi-row-chk-po');
                if (chk) {
                    chk.checked = !chk.checked;
                    updateGiCount('po');
                }
            });

            tr.innerHTML =
                '<td style="text-align:center;">' +
                    '<input type="checkbox" class="gi-chk gi-chk-po gi-row-chk-po" value="' + key + '" onchange="updateGiCount(\'po\')">' +
                '</td>' +
                '<td><span class="po-tag">' + (it.CodePO ?? ('PO #' + it.IDPO)) + '</span><br>' +
                    '<span style="font-size:.66rem;color:#a8aaae;">item ' + it.OrdPO + '</span></td>' +
                '<td>' + escAttr(it.Product) + '</td>' +
                '<td>' + escAttr(it.ProductChinese) + '</td>' +
                '<td style="text-align:right;">' + NumFmt.format(it.Qty) + '</td>' +
                '<td>' + escAttr(it.UnitSW) + '</td>' +
                '<td>' + escAttr(it.Supplier) + '</td>';
            body.appendChild(tr);
        });

        document.getElementById('giCheckAllPO').checked = false;
        updateGiCount('po');
    }

    function confirmGetItemsPO() {
        var picked = [];
        document.querySelectorAll('.gi-row-chk-po:checked').forEach(function(cb) { picked.push(cb.value); });
        if (picked.length === 0) {
            Swal.fire({ icon:'info', title:lang.no_items, text:lang.please_select_item });
            return;
        }
        var already = existingLinkKeys();
        var added = 0;
        picked.forEach(function(key) {
            if (already.has(key)) return;
            var it = giItemsPO.find(function(x) { return linkKey('PO', x.IDPO, x.OrdPO) === key; });
            if (it) { appendItemRowPO(it); added++; }
        });
        renumberRows();

        if ((currentMode === 'create' || currentMode === 'edit') && added > 0) {
            var first = giItemsPO.find(function(x) { return linkKey('PO', x.IDPO, x.OrdPO) === picked[0]; });
            if (first) autofillHeader(first);
        }

        bootstrap.Modal.getInstance(document.getElementById('getItemsPOModal'))?.hide();
        if (added > 0) {
            Swal.fire({ icon:'success', title:lang.success,
                // text: added + ' items added from PO.\n已从订单添加 ' + added + ' 个项目。',
                text: added + lang.items_added,
                timer:1400, showConfirmButton:false });
        }
    }

    // ══════════════════════════════════════════════════════════════
    //  Shared functions
    // ══════════════════════════════════════════════════════════════

    function giToggleAll(master, type) {
        var selector = type === 'po' ? '.gi-row-chk-po' : '.gi-row-chk-pi';
        document.querySelectorAll(selector).forEach(function(cb) { cb.checked = master.checked; });
        updateGiCount(type);
    }

    function updateGiCount(type) {
        if (type === 'po') {
            var n = document.querySelectorAll('.gi-row-chk-po:checked').length;
            document.getElementById('giSelCountPO').textContent = n;
        } else {
            var n = document.querySelectorAll('.gi-row-chk-pi:checked').length;
            document.getElementById('giSelCount').textContent = n;
        }
    }

    function autofillHeader(it) {
        var sup = document.getElementById('supplier');
        if (sup && !sup.value.trim()) sup.value = it.Supplier ?? '';
    }

    function collectItems() {
        var rows = [];
        document.querySelectorAll('#sjItemsBody tr').forEach(function(tr) {
            var srcType = tr.dataset.sourceType || 'PI';
            rows.push({
                ordinal         : parseInt(tr.dataset.ordinal),
                source_type     : srcType,
                product         : tr.querySelector('.item-product')?.value  ?? '',
                product_chinese : tr.querySelector('.item-chinese')?.value  ?? '',
                qty             : NumFmt.parse(tr.querySelector('.item-qty')?.value ??  0),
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
            .forEach(function(id) {
                var el = document.getElementById(id);
                if (!el) return;
                el.readOnly = disabled;
            });
        document.querySelectorAll('.item-note')
            .forEach(function(el) { el.readOnly = disabled; });
        document.querySelectorAll('.btn-del-row')
            .forEach(function(el) { el.style.display = disabled ? 'none' : ''; });
    }

    function enterEditMode() {
        currentMode = 'edit';
        setFormDisabled(false);
        document.getElementById('btnEdit')?.classList.add('d-none');
        document.getElementById('btnSubmit')?.classList.add('d-none');
        document.getElementById('btnCancelEdit')?.classList.remove('d-none');
        document.getElementById('btnUpdate')?.classList.remove('d-none');
        document.getElementById('btnPrint')?.classList.add('d-none');
        document.getElementById('btnPacking')?.classList.add('d-none');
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

    // ══════════════════════════════════════════════════════════════
    //  Confirm Modal (save / update / submit / receive)
    // ══════════════════════════════════════════════════════════════

    function openConfirmModal(mode) {
        var items = collectItems();
        if ((mode === 'save' || mode === 'update') && items.length === 0) {
            Swal.fire({ icon:'warning', title:lang.no_items, text:lang.add_at_least_1_item });
            return;
        }
        var cfg = {
            save   : { title:lang.confirm_save_dn_draft,       desc:lang.selection_save_draft,                 btn:lang.save_draft,        icon:'fa-floppy-disk',  fn: doSave,    color:'#28c76f' },
            update : { title:lang.confirm_update_dn,             desc:lang.data_will_update,           btn:lang.update,              icon:'fa-floppy-disk',  fn: doSave,    color:'#ff9f43' },
            submit : { title:lang.confirm_submit_dn,             desc:lang.data_will_submit,                  btn:lang.submit,              icon:'fa-paper-plane',  fn: doSubmit,  color:'#7367f0' },
            receive: { title:lang.confirm_goods_receipt,   desc:lang.confirm_sj_be_received,  btn:lang.confirm_receipt, icon:'fa-box-open',     fn: doReceive, color:'#00cfe8' },
        };        
        // var cfg = {
        //     save   : { title:'Save Delivery Note Draft',       desc:'The following data will be saved:',                 btn:'Save Draft',        icon:'fa-floppy-disk',  fn: doSave,    color:'#28c76f' },
        //     update : { title:'Update Delivery Note',             desc:'The Delivery Note data will be updated:',           btn:'Update',              icon:'fa-floppy-disk',  fn: doSave,    color:'#ff9f43' },
        //     submit : { title:'Submit Delivery Note',             desc:'The Delivery Note will be submitted:',                  btn:'Submit',              icon:'fa-paper-plane',  fn: doSubmit,  color:'#7367f0' },
        //     receive: { title:'Confirm Goods Receipt',   desc:'The following goods will be confirmed as received:',  btn:'Confirm Receipt', icon:'fa-box-open',     fn: doReceive, color:'#00cfe8' },
        // };
        var c = cfg[mode];
        document.getElementById('sjModalTitle').textContent = c.title;
        document.getElementById('sjModalDesc').textContent  = c.desc;
        var btn = document.getElementById('sjModalAction');
        btn.innerHTML = '<i class="fa-solid ' + c.icon + ' fa-sm"></i>&nbsp; ' + c.btn;
        btn.onclick   = c.fn;
        btn.style.background = c.color;
        btn.style.borderColor = c.color;

        var tbody = document.getElementById('sjModalBody');
        tbody.innerHTML = '';
        var sumQty = 0;

        items.forEach(function(item, i) {
            sumQty += item.qty;
            var srcLabel = item.source_type === 'PO'
                ? `<span class="src-badge src-badge-po">${lang.po}</span>`
                : `<span class="src-badge src-badge-pi">${lang.pi}</span>`;
            var refLabel = item.source_type === 'PO'
                ? '<span class="po-tag">PO #' + item.link_id + '-' + item.link_ord + '</span>'
                : '<span class="pi-tag">PI #' + item.link_id + '-' + item.link_ord + '</span>';

            tbody.innerHTML += '<tr>' +
                '<td>' + (i+1) + '</td>' +
                '<td>' + srcLabel + '</td>' +
                '<td><div style="font-weight:500;">' + item.product + '</div>' +
                    '<div style="font-size:.75rem;color:#aaa;">' + item.product_chinese + '</div></td>' +
                '<td>' + refLabel + '</td>' +
                '<td class="text-end">' + NumFmt.format(item.qty) + '</td>' +
                '<td>' + item.uom + '</td>' +
                '<td>' + (item.note || '-') + '</td>' +
            '</tr>';
        });

        document.getElementById('sjModalFoot').innerHTML =
            '<tr class="table-light">' +
                `<td colspan="4" class="text-end fw-bold" style="font-size:.75rem;">${lang.total}</td>` +
                '<td class="text-end fw-bold" style="color:#7367f0;">' + NumFmt.format(sumQty) + '</td>' +
                '<td colspan="2"></td>' +
            '</tr>';

        var recSec = document.getElementById('receiveSection');
        if (mode === 'receive') {
            recSec.style.display = 'block';
            recSec.innerHTML =
                '<div style="margin-top:1rem;padding-top:1rem;border-top:1px solid #dbdade;">' +
                    '<label style="font-size:.72rem;font-weight:700;color:black;text-transform:uppercase;' +
                        'letter-spacing:.5px;display:block;margin-bottom:6px;">' +
                        '<i class="fa-solid fa-user-check fa-xs" style="color:#00cfe8;margin-right:4px;"></i>' +
                        lang.received_by +
                    '</label>' +
                    `<input type="text" id="sjReceivedBy" class="form-control form-control-sm"' +
                        ' placeholder="${lang.ph_recipient_name}">` +
                '</div>';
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
            beforeSend: function() { showBlockUI(); },
            success: function(res) {
                hideBlockUI();
                bootstrap.Modal.getInstance(document.getElementById('sjModal'))?.hide();
                if (res.success) {
                    Swal.fire({ icon:'success', title:lang.success, text: res.message })
                        .then(function() { klikProses(res.data.idSJ); });
                } else {
                    Swal.fire({ icon:'error', title:lang.failed, text: res.message });
                }
            },
            error: function(xhr) {
                hideBlockUI();
                Swal.fire({ icon:'error', title:lang.error, text: xhr?.responseJSON?.message ?? lang.server_error });
            }
        });
    }

    function doSubmit() {
        $.ajax({
            type: 'POST', url: '/Buying/DeliveryNote/submit',
            contentType: 'application/json',
            data: JSON.stringify({ id_sj: ID_SJ }),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            beforeSend: function() { showBlockUI(); },
            success: function(res) {
                hideBlockUI();
                bootstrap.Modal.getInstance(document.getElementById('sjModal'))?.hide();
                if (res.success) {
                    Swal.fire({ icon:'success', title:lang.title_dn_submitted, text: res.message })
                        .then(function() { klikProses(ID_SJ); });
                } else {
                    Swal.fire({ icon:'error', title:lang.failed, text: res.message });
                }
            },
            error: function(xhr) {
                hideBlockUI();
                Swal.fire({ icon:'error', title:lang.error, text: xhr?.responseJSON?.message ?? lang.server_error });
            }
        });
    }

    function doReceive() {
        var receivedBy = document.getElementById('sjReceivedBy')?.value?.trim() ?? '';
        if (!receivedBy) {
            Swal.fire({ icon:'warning', title:lang.required_field, text:lang.receiver_name_required });
            return;
        }
        $.ajax({
            type: 'POST', url: '/Buying/DeliveryNote/receive',
            contentType: 'application/json',
            data: JSON.stringify({ id_sj: ID_SJ, received_by: receivedBy }),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            beforeSend: function() { showBlockUI(); },
            success: function(res) {
                hideBlockUI();
                bootstrap.Modal.getInstance(document.getElementById('sjModal'))?.hide();
                if (res.success) {
                    Swal.fire({ icon:'success', title:lang.goods_received, text: res.message })
                        .then(function() { klikProses(ID_SJ); });
                } else {
                    Swal.fire({ icon:'error', title:lang.failed, text: res.message });
                }
            },
            error: function(xhr) {
                hideBlockUI();
                Swal.fire({ icon:'error', title:lang.error, text: xhr?.responseJSON?.message ?? lang.server_error });
            }
        });
    }
</script>