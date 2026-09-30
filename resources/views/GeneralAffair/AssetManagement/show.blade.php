{{-- show.blade.php --}}
<style>
    .as-wrap { font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif; }
    .as-ph { display:flex;align-items:center;justify-content:space-between;padding:.625rem 1.25rem;background:#fff;border-bottom:1px solid #dbdade;flex-wrap:wrap;gap:.5rem; }
    .as-ph-left { display:flex;align-items:center;gap:.5rem;flex-wrap:wrap; }
    .btn-vx { display:inline-flex;align-items:center;gap:.375rem;padding:.4rem .875rem;border-radius:6px;font-size:.8125rem;font-weight:600;cursor:pointer;border:none;white-space:nowrap;transition:background .15s; }
    .btn-vx-out { background:transparent;color:black;border:1px solid #dbdade;border-radius:6px;padding:.4rem .875rem;font-size:.8125rem;font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:.375rem;white-space:nowrap;transition:all .15s; }
    .btn-vx-out:hover { border-color:#7367f0;color:#7367f0; }
    .btn-vx-save   { background:#28c76f;color:#fff; }
    .btn-vx-save:hover { background:#22a85f; }
    .btn-vx-update { background:#ff9f43;color:#fff; }
    .btn-vx-update:hover { background:#ee8a2a; }
    .as-doc { background:#fff;border-bottom:1px solid #dbdade;padding:.875rem 1.25rem; }
    .as-field-grid   { display:grid;grid-template-columns:repeat(4,1fr);gap:.625rem; }
    .as-field-grid-2 { display:grid;grid-template-columns:repeat(2,1fr);gap:.625rem; }
    .as-fld label { display:block;font-size:.67rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;margin-bottom:3px; }
    .as-fld input,.as-fld select,.as-fld textarea { width:100%;padding:.3rem .6rem;font-size:.8rem;border:1px solid #dbdade;border-radius:6px;color:#2c2738;background:#fff;transition:border-color .15s; }
    .as-fld select:disabled { background:#f8f7fa;color:black;cursor:not-allowed; }
    .as-fld input:focus,.as-fld select:focus,.as-fld textarea:focus { outline:none;border-color:#7367f0;box-shadow:0 0 0 2px rgba(115,103,240,.12); }
    .as-fld input[readonly],.as-fld textarea[readonly] { background:#f8f7fa;color:black;cursor:not-allowed; }
    .as-fld textarea { resize:vertical;min-height:60px; }
    .as-section-title { font-size:.7rem;font-weight:700;color:black;text-transform:uppercase;letter-spacing:.5px;padding:.875rem 1.25rem .375rem;border-top:1px solid #dbdade; }
    .as-section-title i { color:#7367f0; }

    /* Traceability */
    .trace-box { margin:.875rem 1.25rem;padding:1rem 1.25rem;background:linear-gradient(135deg,#f8f7fa 0%,#ebe9fd 100%);border:1px solid #dbdade;border-radius:10px; }
    .trace-val { font-size:.82rem;font-weight:700;color:#2c2738;font-family:'Courier New',monospace; }
    .trace-empty { text-align:center;color:#a8aaae;font-size:.78rem;padding:.75rem; }

    .as-action-bar { margin:.5rem 1.25rem 1.25rem;padding:.75rem 1.25rem;background:#fff;border:1px solid #dbdade;border-radius:10px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem; }
    .badge-asset-status { padding:3px 12px;border-radius:20px;font-size:.72rem;font-weight:600; }
    .badge-asset-status.active      { background:#d4f4e2;color:#1a6b3c; }
    .badge-asset-status.inuse       { background:#cffafe;color:#075985; }
    .badge-asset-status.maintenance { background:#fff0e0;color:#854f0b; }
    .badge-asset-status.disposed    { background:#fee2e2;color:#991b1b; }
    .badge-asset-status.lost        { background:#f3f4f6;color:#4b5563; }

    @media (max-width:768px) {
        .as-field-grid { grid-template-columns:1fr 1fr; }
        .as-field-grid-2 { grid-template-columns:1fr; }
        .trace-box,.as-action-bar { margin-left:.875rem;margin-right:.875rem; }
        .as-ph,.as-doc { padding-left:.875rem;padding-right:.875rem; }
    }
    @media (max-width:480px) {
        .as-field-grid { grid-template-columns:1fr; }
    }
</style>

<div class="as-wrap">

    {{-- ── Page Header ── --}}
    <div class="as-ph js-sticky-toolbar">
        <div class="as-ph-left">
            <button class="btn-vx-out" onclick="klikBack()">
                <i class="fa-solid fa-arrow-left fa-sm"></i>
                <span class="d-none d-sm-inline">Back</span>
            </button>

            @if($mode === 'create')
                <button class="btn-vx btn-vx-save" id="btnSave" onclick="openConfirmModal('save')">
                    <i class="fa-solid fa-floppy-disk fa-sm"></i> Simpan Asset
                </button>
            @endif

            @if($mode === 'view')
                <button class="btn-vx-out" id="btnEdit" onclick="enterEditMode()">
                    <i class="fa-solid fa-pen fa-sm"></i> Edit
                </button>
            @endif

            @if($mode === 'view')
                <button class="btn-vx-out" id="btnEdit" onclick="enterEditMode()">
                    <i class="fa-solid fa-pen fa-sm"></i> Edit
                </button>
                <button class="btn-vx-out" onclick="printLabel({{ $Header->ID }})">
                    <i class="fa-solid fa-qrcode fa-sm"></i> Print Label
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
            @if($Header->ID)
                @php $sts = strtolower($Header->Status ?? 'active'); @endphp
                <span class="badge-asset-status {{ $sts }}">{{ $Header->Status }}</span>
            @endif
        </div>
    </div>

    {{-- ── Header Info ── --}}
    <div class="as-doc">
        <div class="as-field-grid">
            <div class="as-fld">
                <label>Asset ID</label>
                <input readonly value="{{ $Header->ID ?? '' }}">
            </div>
            <div class="as-fld">
                <label>Asset Code 资产编号</label>
                <input readonly value="{{ $Header->SW ?? '(Auto-generated)' }}">
            </div>
            <div class="as-fld">
                <label>Status</label>
                <select id="status" {{ $mode !== 'create' && $mode !== 'edit' ? 'disabled' : '' }}>
                    <option value="Active"      {{ ($Header->Status ?? '') === 'Active'      ? 'selected' : '' }}>Active</option>
                    <option value="InUse"       {{ ($Header->Status ?? '') === 'InUse'       ? 'selected' : '' }}>In Use</option>
                    <option value="Maintenance" {{ ($Header->Status ?? '') === 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                    <option value="Disposed"    {{ ($Header->Status ?? '') === 'Disposed'    ? 'selected' : '' }}>Disposed</option>
                    <option value="Lost"        {{ ($Header->Status ?? '') === 'Lost'        ? 'selected' : '' }}>Lost</option>
                </select>
            </div>
            <div class="as-fld">
                <label>Entry By</label>
                <input readonly value="{{ $Header->UserName ?? session('UserEntry') }}">
            </div>
        </div>
    </div>

    {{-- ── Info Asset ── --}}
    <div class="as-section-title">
        <i class="fa-solid fa-cube fa-sm"></i> Informasi Asset · 资产信息
    </div>
    <div class="as-doc" style="border-top:0;">
        <div class="as-field-grid-2">
            <div class="as-fld">
                <label>Nama Asset 资产名称 <span style="color:#ea5455;">*</span></label>
                <input type="text" id="assetName" value="{{ $Header->AssetName ?? '' }}"
                       {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}
                       placeholder="Contoh: Laptop Dell Latitude 5540">
            </div>
            <div class="as-fld">
                <label>Nama China 中文名称</label>
                <input type="text" id="productChinese" value="{{ $Header->ProductChinese ?? '' }}"
                       {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}>
            </div>
            <div class="as-fld">
                <label>Kategori 类别</label>
                <input type="text" id="category" value="{{ $Header->Category ?? '' }}"
                       {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}
                       list="categoryList" placeholder="IT Equipment, Furniture, Vehicle...">
                <datalist id="categoryList">
                    <option value="IT Equipment"><option value="Furniture"><option value="Vehicle">
                    <option value="Office Equipment"><option value="Machinery"><option value="Tools">
                    <option value="Electronics">
                </datalist>
            </div>
            <div class="as-fld">
                <label>Serial Number 序列号</label>
                <input type="text" id="serialNumber" value="{{ $Header->SerialNumber ?? '' }}"
                       {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}>
            </div>
        </div>
        <div style="margin-top:.625rem">
            <div class="as-fld">
                <label>Deskripsi 描述</label>
                <textarea id="description" {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}
                          placeholder="Spesifikasi atau keterangan tambahan...">{{ $Header->Description ?? '' }}</textarea>
            </div>
        </div>
    </div>

    {{-- ── Perolehan & Lokasi ── --}}
    <div class="as-section-title">
        <i class="fa-solid fa-location-dot fa-sm"></i> Perolehan & Lokasi · 购置与位置
    </div>
    <div class="as-doc" style="border-top:0;">
        <div class="as-field-grid">
            <div class="as-fld">
                <label>Tanggal Perolehan 购置日期</label>
                <input type="date" id="acquisitionDate" value="{{ $Header->AcquisitionDate ?? '' }}"
                       {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}>
            </div>
            <div class="as-fld">
                <label>Harga Perolehan (Rp) 购置价</label>
                <input type="number" id="acquisitionCost" value="{{ $Header->AcquisitionCost ?? 0 }}"
                       min="0" step="0.01"
                       {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}>
            </div>
            <div class="as-fld">
                <label>Kondisi 状况</label>
                <select id="condition" {{ $mode !== 'create' && $mode !== 'edit' ? 'disabled' : '' }}>
                    <option value="New"      {{ ($Header->Condition ?? '') === 'New'      ? 'selected' : '' }}>New</option>
                    <option value="Good"     {{ ($Header->Condition ?? '') === 'Good'     ? 'selected' : '' }}>Good</option>
                    <option value="Fair"     {{ ($Header->Condition ?? '') === 'Fair'     ? 'selected' : '' }}>Fair</option>
                    <option value="Poor"     {{ ($Header->Condition ?? '') === 'Poor'     ? 'selected' : '' }}>Poor</option>
                    <option value="Disposed" {{ ($Header->Condition ?? '') === 'Disposed' ? 'selected' : '' }}>Disposed</option>
                </select>
            </div>
            <div class="as-fld">
                <label>Supplier 供应商</label>
                <input type="text" id="supplier" value="{{ $Header->Supplier ?? '' }}"
                       {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}>
            </div>
            <div class="as-fld">
                <label>Lokasi 位置</label>
                <input type="text" id="location" value="{{ $Header->Location ?? '' }}"
                       {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}
                       placeholder="Gedung A Lantai 3">
            </div>
            <div class="as-fld">
                <label>Department 部门</label>
                <input type="text" id="department" value="{{ $Header->Department ?? '' }}"
                       {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}
                       placeholder="IT, HR, Finance...">
            </div>
            <div class="as-fld">
                <label>Assigned To 分配给</label>
                <input type="text" id="assignedTo" value="{{ $Header->AssignedTo ?? '' }}"
                       {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}
                       placeholder="Nama pemegang asset">
            </div>
            <div class="as-fld">
                <label>Active</label>
                <input readonly value="{{ $Header->Active ?? 'A' }}">
            </div>
        </div>
        <div style="margin-top:.625rem">
            <div class="as-fld">
                <label>Remarks 备注</label>
                <textarea id="remarks" {{ $mode !== 'create' && $mode !== 'edit' ? 'readonly' : '' }}
                          placeholder="Catatan tambahan...">{{ $Header->Remarks ?? '' }}</textarea>
            </div>
        </div>
    </div>

    {{-- ── Traceability ── --}}
    <div class="as-section-title">
        <i class="fa-solid fa-link fa-sm"></i> Traceability · 追溯
    </div>
    <div class="trace-box">
        @if($Header->LinkSJ_SW)
            <div style="display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;">
                <div style="background:#fff;padding:.625rem .875rem;border-radius:8px;border:1px solid #dbdade;">
                    <div style="font-size:.66rem;color:#a8aaae;text-transform:uppercase;font-weight:600;margin-bottom:3px;">
                        <i class="fa-solid fa-truck fa-2xs"></i> Surat Jalan
                    </div>
                    <div class="trace-val">{{ $Header->LinkSJ_SW }}</div>
                </div>
                @if($Header->Supplier)
                <div style="background:#fff;padding:.625rem .875rem;border-radius:8px;border:1px solid #dbdade;">
                    <div style="font-size:.66rem;color:#a8aaae;text-transform:uppercase;font-weight:600;margin-bottom:3px;">
                        <i class="fa-solid fa-building fa-2xs"></i> Supplier
                    </div>
                    <div class="trace-val" style="font-family:inherit;">{{ $Header->Supplier }}</div>
                </div>
                @endif
            </div>
        @else
            <div class="trace-empty">
                <i class="fa-solid fa-pencil fa-lg" style="color:#a8aaae;display:block;margin-bottom:.5rem;"></i>
                Asset manual — tidak terhubung ke Surat Jalan<br>
                <span style="font-size:.7rem;">手动创建，无送货单链接</span>
            </div>
        @endif
    </div>

    {{-- ── Action Bar ── --}}
    <div class="as-action-bar">
        <div style="font-size:.8rem;color:black;">
            @if($mode === 'view')
                Pencet <strong>Edit</strong> untuk mengubah data asset
            @elseif($mode === 'disposed')
                <span style="color:#991b1b;"><i class="fa-solid fa-trash-can fa-sm"></i> Asset sudah di-dispose</span>
            @elseif($mode === 'create')
                <span style="color:#7367f0;"><i class="fa-solid fa-circle-info fa-xs"></i>
                Isi data asset, kode akan di-generate otomatis (AST-00001)</span>
            @endif
        </div>
    </div>
</div>

{{-- ── Modal Konfirmasi ── --}}
<div class="modal fade" id="asModal" tabindex="-1">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content" style="border-radius:10px;">
            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-6" id="asModalTitle">Konfirmasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3" style="font-size:.8rem;" id="asModalDesc"></p>
                <div id="asModalPreview" style="background:#f8f7fa;padding:.75rem;border-radius:8px;"></div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark fa-sm"></i>&nbsp; Batal
                </button>
                <button class="btn btn-primary btn-sm" id="asModalAction">&nbsp; Konfirmasi</button>
            </div>
        </div>
    </div>
</div>

<script>
    var ID_ASSET  = {{ $Header->ID ?? 'null' }};
    var INIT_MODE = '{{ $mode }}';
    var currentMode = INIT_MODE;

    var editableFields = ['assetName','productChinese','category','serialNumber','description',
                          'acquisitionDate','acquisitionCost','supplier','location','department',
                          'assignedTo','remarks'];
    var editableSelects = ['status','condition'];

    function printLabel(id) {
        window.open('/GeneralAffair/AssetManagement/printLabel?ids[]=' + id, '_blank');
    }    

    function setFormDisabled(disabled) {
        editableFields.forEach(id => {
            const el = document.getElementById(id);
            if (el) el.readOnly = disabled;
        });
        editableSelects.forEach(id => {
            const el = document.getElementById(id);
            if (el) el.disabled = disabled;
        });
    }

    if (INIT_MODE === 'view' || INIT_MODE === 'disposed' || INIT_MODE === 'lost') {
        setFormDisabled(true);
    }

    function enterEditMode() {
        currentMode = 'edit';
        setFormDisabled(false);
        document.getElementById('btnEdit')?.classList.add('d-none');
        document.getElementById('btnCancelEdit')?.classList.remove('d-none');
        document.getElementById('btnUpdate')?.classList.remove('d-none');
    }

    function cancelEditMode() {
        if (ID_ASSET) { klikProses(ID_ASSET); return; }
        currentMode = 'view';
        setFormDisabled(true);
    }

    function buildPayload() {
        return {
            id_asset         : ID_ASSET,
            asset_name       : document.getElementById('assetName')?.value ?? '',
            product_chinese  : document.getElementById('productChinese')?.value ?? '',
            category         : document.getElementById('category')?.value ?? '',
            serial_number    : document.getElementById('serialNumber')?.value ?? '',
            description      : document.getElementById('description')?.value ?? '',
            status           : document.getElementById('status')?.value ?? 'Active',
            condition        : document.getElementById('condition')?.value ?? 'New',
            supplier         : document.getElementById('supplier')?.value ?? '',
            acquisition_date : document.getElementById('acquisitionDate')?.value ?? '',
            acquisition_cost : parseFloat(document.getElementById('acquisitionCost')?.value ?? 0),
            location         : document.getElementById('location')?.value ?? '',
            department       : document.getElementById('department')?.value ?? '',
            assigned_to      : document.getElementById('assignedTo')?.value ?? '',
            remarks          : document.getElementById('remarks')?.value ?? '',
        };
    }

    function openConfirmModal(mode) {
        const name = document.getElementById('assetName')?.value?.trim() ?? '';
        if (!name) {
            Swal.fire({ icon:'warning', title:'Nama Wajib Diisi 名称必填', text:'Nama Asset tidak boleh kosong.' });
            return;
        }

        const cfg = {
            save   : { title:'Simpan Asset Baru',  desc:'Asset baru akan disimpan:', btn:'Simpan',  icon:'fa-floppy-disk', color:'#28c76f' },
            update : { title:'Update Asset',        desc:'Data asset akan diperbarui:', btn:'Update', icon:'fa-floppy-disk', color:'#ff9f43' },
        };
        const c = cfg[mode];
        document.getElementById('asModalTitle').textContent = c.title;
        document.getElementById('asModalDesc').textContent  = c.desc;
        const btn = document.getElementById('asModalAction');
        btn.innerHTML = `<i class="fa-solid ${c.icon} fa-sm"></i>&nbsp; ${c.btn}`;
        btn.onclick   = doSave;
        btn.style.background = c.color;
        btn.style.borderColor = c.color;

        const p = buildPayload();
        document.getElementById('asModalPreview').innerHTML = `
            <div style="font-size:.78rem;">
                <div><strong>Nama:</strong> ${p.asset_name}</div>
                ${p.category ? `<div><strong>Kategori:</strong> ${p.category}</div>` : ''}
                ${p.serial_number ? `<div><strong>S/N:</strong> ${p.serial_number}</div>` : ''}
                ${p.location ? `<div><strong>Lokasi:</strong> ${p.location}</div>` : ''}
                <div><strong>Status:</strong> ${p.status} · <strong>Kondisi:</strong> ${p.condition}</div>
            </div>`;

        new bootstrap.Modal(document.getElementById('asModal')).show();
    }

    function doSave() {
        $.ajax({
            type: 'POST', url: '/GeneralAffair/AssetManagement/save',
            contentType: 'application/json',
            data: JSON.stringify(buildPayload()),
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            beforeSend: () => showBlockUI(),
            success(res) {
                hideBlockUI();
                bootstrap.Modal.getInstance(document.getElementById('asModal'))?.hide();
                if (res.success) {
                    Swal.fire({ icon:'success', title:'Berhasil! 成功', text: res.message })
                        .then(() => klikProses(res.data.idAsset));
                } else {
                    Swal.fire({ icon:'error', title:'Gagal 失败', text: res.message });
                }
            },
            error(xhr) {
                hideBlockUI();
                Swal.fire({ icon:'error', title:'Error 错误', text: xhr?.responseJSON?.message ?? 'Server error' });
            }
        });
    }
</script>
