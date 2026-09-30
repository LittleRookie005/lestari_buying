{{-- generate.blade.php --}}
<style>
    .gen-wrap { font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif; }
    .gen-ph { display:flex;align-items:center;justify-content:space-between;padding:.625rem 1.25rem;background:#fff;border-bottom:1px solid #dbdade;flex-wrap:wrap;gap:.5rem; }
    .gen-ph-left { display:flex;align-items:center;gap:.5rem;flex-wrap:wrap; }
    .btn-vx-out { background:transparent;color:black;border:1px solid #dbdade;border-radius:6px;padding:.4rem .875rem;font-size:.8125rem;font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;white-space:nowrap;transition:all .15s; }
    .btn-vx-out:hover { border-color:#7367f0;color:#7367f0; }
    .btn-vx-generate { display:inline-flex;align-items:center;gap:.375rem;padding:.4rem .875rem;border-radius:6px;font-size:.8125rem;font-weight:600;cursor:pointer;border:none;white-space:nowrap;background:#ff9f43;color:#fff;transition:all .2s; }
    .btn-vx-generate:hover { background:#ee8a2a;box-shadow:0 4px 12px rgba(255,159,67,.35); }
    .btn-vx-generate:disabled { background:#ccc;cursor:not-allowed;box-shadow:none; }
    .gen-doc { background:#fff;border-bottom:1px solid #dbdade;padding:.875rem 1.25rem; }
    .gen-field-grid { display:grid;grid-template-columns:repeat(4,1fr);gap:.625rem; }
    .gen-fld label { display:block;font-size:.67rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px; }
    .gen-fld input { width:100%;padding:.3rem .6rem;font-size:.8rem;border:1px solid #dbdade;border-radius:6px;color:#2c2738;background:#f8f7fa;cursor:not-allowed; }
    .gen-section-title { font-size:.7rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;padding:.875rem 1.25rem .375rem;border-top:1px solid #dbdade; }
    .gen-section-title i { color:#7367f0; }
    .gen-tbl-outer { margin:.875rem 1.25rem;border:1px solid #dbdade;border-radius:10px;overflow:hidden; }
    .gen-tbl-scroll { overflow-x:auto; }
    .gen-tbl { width:100%;border-collapse:collapse;font-size:.8rem;min-width:600px; }
    .gen-tbl thead tr { background:linear-gradient(90deg,#f3f1ff,#faf9ff);border-bottom:2px solid #e5e1fd; }
    .gen-tbl thead th { padding:.5rem .75rem;font-size:.67rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap;text-align:center; }
    .gen-tbl thead th.th-l { text-align:left; }
    .gen-tbl tbody tr { border-bottom:1px solid #dbdade;transition:background .1s; }
    .gen-tbl tbody tr:last-child { border-bottom:none; }
    .gen-tbl tbody tr:hover { background:#faf9ff; }
    .gen-tbl tbody td { padding:.45rem .6rem;vertical-align:middle;text-align:center; }
    .gen-tbl tbody td.td-l { text-align:left; }
    .item-no-badge { width:24px;height:24px;background:#7367f0;color:#fff;border-radius:50%;font-size:11px;font-weight:700;display:inline-flex;align-items:center;justify-content:center; }

    .gen-summary { margin:.875rem 1.25rem;padding:1.25rem;background:linear-gradient(135deg,#fff7ed 0%,#fef3c7 100%);border:1px solid #fed7aa;border-radius:10px; }
    .gen-summary-grid { display:flex;gap:2rem;flex-wrap:wrap; }
    .gen-summary-item label { font-size:.67rem;font-weight:700;color:#92400e;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:2px; }
    .gen-summary-item .val { font-size:1.15rem;font-weight:700;color:#b45309; }

    .gen-action-bar { margin:.5rem 1.25rem 1.25rem;padding:.75rem 1.25rem;background:#fff;border:1px solid #dbdade;border-radius:10px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem; }

    .asset-badge-done { background:#d4f4e2;color:#1a6b3c;padding:2px 8px;border-radius:4px;font-size:.68rem;font-weight:600; }
    .asset-badge-pending { background:#fff0e0;color:#854f0b;padding:2px 8px;border-radius:4px;font-size:.68rem;font-weight:600; }

    /* Checkbox styling */
    .gen-chk { width:16px;height:16px;accent-color:#7367f0;cursor:pointer; }
    .row-selected { background:#f5f3ff !important; }

    @media (max-width:640px) {
        .gen-field-grid { grid-template-columns:1fr 1fr; }
        .gen-tbl-outer,.gen-summary,.gen-action-bar { margin-left:.875rem;margin-right:.875rem; }
        .gen-ph,.gen-doc { padding-left:.875rem;padding-right:.875rem; }
    }
</style>

<div class="gen-wrap">

    {{-- ── Page Header ── --}}
    <div class="gen-ph js-sticky-toolbar">
        <div class="gen-ph-left">
            <button class="btn-vx-out" onclick="klikBack()">
                <i class="fa-solid fa-arrow-left fa-sm"></i>
                <span class="d-none d-sm-inline">Back</span>
            </button>
            <button class="btn-vx-generate" id="btnGenerate" onclick="openGenConfirm()" disabled>
                <i class="fa-solid fa-wand-magic-sparkles fa-sm"></i>
                <span class="d-none d-sm-inline">Generate Assets (<span id="btnCount">0</span>)</span>
                <span class="d-sm-none">Generate (<span id="btnCountM">0</span>)</span>
            </button>
        </div>
        <div>
            <span style="font-size:.78rem;color:#a8aaae;">
                <i class="fa-solid fa-truck fa-sm" style="color:#065f46;"></i>
                Preview Surat Jalan
            </span>
        </div>
    </div>

    {{-- ── SJ Info ── --}}
    <div class="gen-doc">
        <div class="gen-field-grid">
            <div class="gen-fld">
                <label>Kode SJ 送货单号</label>
                <input readonly value="{{ $SJ->SW ?? '' }}">
            </div>
            <div class="gen-fld">
                <label>Tanggal SJ 发货日期</label>
                <input readonly value="{{ $SJ->TransDate ? \Carbon\Carbon::parse($SJ->TransDate)->format('d M Y') : '-' }}">
            </div>
            <div class="gen-fld">
                <label>Supplier 供应商</label>
                <input readonly value="{{ $SJ->Supplier ?? '-' }}">
            </div>
            <div class="gen-fld">
                <label>Diterima Oleh 签收人</label>
                <input readonly value="{{ $SJ->ReceivedBy ?? '-' }}">
            </div>
        </div>
    </div>

    {{-- ── Items ── --}}
    <div class="gen-section-title">
        <i class="fa-solid fa-list-check fa-sm"></i>
        Items Surat Jalan · {{ $countItems }} baris —
        <span style="font-weight:400;color:#a8aaae;">Centang item yang ingin di-generate</span>
    </div>
    <div class="gen-tbl-outer">
        <div class="gen-tbl-scroll">
            <table class="gen-tbl">
                <thead>
                    <tr>
                        <th style="width:36px">
                            <input type="checkbox" class="gen-chk" id="chkAll" onclick="toggleAll(this)">
                        </th>
                        <th style="width:36px">No.</th>
                        <th class="th-l" style="min-width:200px">Product</th>
                        <th class="th-l" style="min-width:150px">Chinese 中文</th>
                        <th style="width:80px">Qty</th>
                        <th style="width:70px">UOM</th>
                        <th style="width:100px">Asset Status</th>
                        <th style="width:80px">Sisa</th>
                    </tr>
                </thead>
                <tbody id="itemsBody">
                    @php $totalQty = 0; $totalPending = 0; @endphp
                    @foreach($items as $item)
                    @php
                        $qty = (int) $item->Qty;
                        $done = (int) $item->AssetCount;
                        $remaining = $qty - $done;
                        $totalQty += $qty;
                        $totalPending += max(0, $remaining);
                        $canSelect = $remaining > 0;
                    @endphp
                    <tr class="{{ $canSelect ? 'selectable-row' : '' }}">
                        <td>
                            @if($canSelect)
                                <input type="checkbox" class="gen-chk chk-item"
                                       data-id="{{ $item->Ordinal }}"
                                       data-remaining="{{ $remaining }}"
                                       onclick="updateSelection(this)">
                            @else
                                <i class="fa-solid fa-check fa-xs" style="color:#28c76f;"></i>
                            @endif
                        </td>
                        <td><span class="item-no-badge">{{ $loop->iteration }}</span></td>
                        <td class="td-l" style="font-weight:500;">{{ $item->Product }}</td>
                        <td class="td-l" style="color:#555;">{{ $item->ProductChinese ?? '' }}</td>
                        <td style="font-weight:700;font-family:'Courier New',monospace;">{{ $qty }}</td>
                        <td>{{ $item->UnitSW ?? '-' }}</td>
                        <td>
                            @if($remaining <= 0)
                                <span class="asset-badge-done"><i class="fa-solid fa-check fa-2xs"></i> {{ $done }}/{{ $qty }}</span>
                            @elseif($done > 0)
                                <span class="asset-badge-pending"><i class="fa-solid fa-clock fa-2xs"></i> {{ $done }}/{{ $qty }}</span>
                            @else
                                <span class="asset-badge-pending"><i class="fa-solid fa-clock fa-2xs"></i> Belum</span>
                            @endif
                        </td>
                        <td style="font-weight:700;color:{{ $remaining > 0 ? '#b45309' : '#1a6b3c' }};font-family:'Courier New',monospace;">
                            {{ max(0, $remaining) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- ── Summary ── --}}
    <div class="gen-summary">
        <div class="gen-summary-grid">
            <div class="gen-summary-item">
                <label>Total Qty Barang 总数量</label>
                <div class="val">{{ $totalQty }}</div>
            </div>
            <div class="gen-summary-item">
                <label>Sisa Belum Generate 待生成</label>
                <div class="val">{{ $totalPending }}</div>
            </div>
            <div class="gen-summary-item">
                <label>Dipilih 已选择</label>
                <div class="val" style="color:#7367f0;" id="selectedCount">0</div>
            </div>
            <div class="gen-summary-item">
                <label>Asset Akan Dibuat 将生成资产数</label>
                <div class="val" id="selectedAssetCount">0</div>
            </div>
        </div>
        @if($totalPending > 0)
        <div style="margin-top:.75rem;padding-top:.625rem;border-top:1px solid #fed7aa;">
            <span style="font-size:.75rem;color:#ea5455;">
                <i class="fa-solid fa-triangle-exclamation fa-xs"></i>
                Setiap qty sisa = 1 asset dengan kode unik (AST-00001, AST-00002, dst).
                Proses ini <strong>tidak bisa di-undo</strong>.
            </span>
        </div>
        @endif
    </div>

    {{-- ── Action Bar ── --}}
    <div class="gen-action-bar">
        <div style="font-size:.8rem;color:black;" id="actionMsg">
            @if($totalPending > 0)
                <span style="color:#7367f0;"><i class="fa-solid fa-hand-pointer fa-sm"></i>
                Pilih item yang ingin di-generate, lalu klik <strong>Generate Assets</strong></span>
            @else
                <span style="color:#28c76f;"><i class="fa-solid fa-circle-check fa-sm"></i>
                Semua item sudah di-generate jadi asset</span>
            @endif
        </div>
    </div>
</div>

{{-- ── Modal Konfirmasi Generate ── --}}
<div class="modal fade" id="genModal" tabindex="-1">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content" style="border-radius:10px;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-6">
                    <i class="fa-solid fa-wand-magic-sparkles" style="color:#ff9f43;"></i>
                    Generate Asset dari {{ $SJ->SW }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p style="font-size:.8rem;color:#555;">
                    Sistem akan membuat <strong><span id="modalAssetCount">0</span></strong> asset baru
                    dari <strong><span id="modalItemCount">0</span></strong> item yang dipilih.
                </p>
                <div id="modalItemList" style="max-height:200px;overflow-y:auto;margin:.5rem 0;"></div>
                <p style="font-size:.75rem;color:#ea5455;">
                    <i class="fa-solid fa-triangle-exclamation fa-xs"></i>
                    Proses ini tidak bisa di-undo. Asset yang di-generate akan langsung aktif.
                </p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark fa-sm"></i>&nbsp; Batal
                </button>
                <button class="btn btn-sm" style="background:#ff9f43;color:#fff;border:none;" onclick="doGenerate()">
                    <i class="fa-solid fa-wand-magic-sparkles fa-sm"></i>&nbsp; Ya, Generate <span id="modalBtnCount">0</span> Asset
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    var ID_SJ = {{ $SJ->ID }};

    // ── Selection logic ──
    function getChecked() {
        return document.querySelectorAll('.chk-item:checked');
    }

    function updateSelection(el) {
        // Highlight row
        var row = el.closest('tr');
        if (el.checked) {
            row.classList.add('row-selected');
        } else {
            row.classList.remove('row-selected');
        }
        recalcSummary();
    }

    function toggleAll(master) {
        document.querySelectorAll('.chk-item').forEach(function(chk) {
            chk.checked = master.checked;
            var row = chk.closest('tr');
            if (master.checked) {
                row.classList.add('row-selected');
            } else {
                row.classList.remove('row-selected');
            }
        });
        recalcSummary();
    }

    function recalcSummary() {
        var checked = getChecked();
        var itemCount = checked.length;
        var assetCount = 0;

        checked.forEach(function(chk) {
            assetCount += parseInt(chk.dataset.remaining) || 0;
        });

        // Update summary
        document.getElementById('selectedCount').textContent = itemCount;
        document.getElementById('selectedAssetCount').textContent = assetCount;

        // Update button
        var btn = document.getElementById('btnGenerate');
        btn.disabled = (itemCount === 0);
        document.getElementById('btnCount').textContent = assetCount;
        document.getElementById('btnCountM').textContent = assetCount;

        // Update select-all checkbox state
        var allItems = document.querySelectorAll('.chk-item');
        var chkAll = document.getElementById('chkAll');
        if (allItems.length === 0) {
            chkAll.checked = false;
            chkAll.indeterminate = false;
        } else if (itemCount === allItems.length) {
            chkAll.checked = true;
            chkAll.indeterminate = false;
        } else if (itemCount > 0) {
            chkAll.checked = false;
            chkAll.indeterminate = true;
        } else {
            chkAll.checked = false;
            chkAll.indeterminate = false;
        }
    }

    // ── Generate ──
    function openGenConfirm() {
        var checked = getChecked();
        if (checked.length === 0) {
            Swal.fire({ icon:'info', title:'Belum Ada yang Dipilih 未选择',
                text:'Silakan centang item yang ingin di-generate terlebih dahulu.' });
            return;
        }

        var assetCount = 0;
        var listHtml = '<table style="width:100%;font-size:.78rem;border-collapse:collapse;">';
        listHtml += '<tr style="border-bottom:1px solid #eee;"><th style="text-align:left;padding:4px 6px;">Item</th><th style="text-align:right;padding:4px 6px;">Akan dibuat</th></tr>';

        checked.forEach(function(chk) {
            var row = chk.closest('tr');
            var product = row.querySelectorAll('td')[2].textContent.trim();
            var remaining = parseInt(chk.dataset.remaining) || 0;
            assetCount += remaining;
            listHtml += '<tr style="border-bottom:1px solid #f5f5f5;">';
            listHtml += '<td style="padding:4px 6px;">' + product + '</td>';
            listHtml += '<td style="padding:4px 6px;text-align:right;font-weight:700;color:#b45309;">' + remaining + ' asset</td>';
            listHtml += '</tr>';
        });
        listHtml += '</table>';

        document.getElementById('modalItemCount').textContent = checked.length;
        document.getElementById('modalAssetCount').textContent = assetCount;
        document.getElementById('modalBtnCount').textContent = assetCount;
        document.getElementById('modalItemList').innerHTML = listHtml;

        new bootstrap.Modal(document.getElementById('genModal')).show();
    }

    function doGenerate() {
        var checked = getChecked();
        var selectedItems = [];
        checked.forEach(function(chk) {
            selectedItems.push(parseInt(chk.dataset.id));
        });

        if (selectedItems.length === 0) return;

        $.ajax({
            type: 'POST',
            url: '/GeneralAffair/AssetManagement/generateFromSJ',
            contentType: 'application/json',
            data: JSON.stringify({
                id_sj: ID_SJ,
                item_ids: selectedItems   // <-- kirim array ID item yang dipilih
            }),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            beforeSend: function() { showBlockUI(); },
            success: function(res) {
                hideBlockUI();
                bootstrap.Modal.getInstance(document.getElementById('genModal'))?.hide();
                if (res.success) {
                    Swal.fire({ icon:'success', title:'Assets Generated! 资产已生成', text: res.message })
                        .then(function() { location.reload(); });
                } else {
                    Swal.fire({ icon:'error', title:'Gagal 失败', text: res.message });
                }
            },
            error: function(xhr) {
                hideBlockUI();
                Swal.fire({ icon:'error', title:'Error 错误', text: xhr?.responseJSON?.message ?? 'Server error' });
            }
        });
    }

    // Hide generate button & select-all if nothing to generate
    @if($totalPending <= 0)
        document.getElementById('btnGenerate')?.classList.add('d-none');
        document.getElementById('chkAll')?.closest('th') && (document.getElementById('chkAll').style.display = 'none');
    @endif
</script>