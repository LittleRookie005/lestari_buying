{{-- ============================================================
     Asset/SuratJalan/index.blade.php
     Halaman input Surat Jalan sebagai trigger Tambah Asset
     ============================================================ --}}
<div class="sj-wrap" id="sj-wrap">

    {{-- ── Back bar ── --}}
    <div class="sj-topbar">
        <div class="sj-topbar-left">
            <button class="btn-pi btn-pi-ghost btn-sm" onclick="klikBack()">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
            <div class="sj-breadcrumb">
                <span onclick="klikBack()" style="cursor:pointer;color:var(--pi-purple);">Daftar Asset</span>
                <i class="fas fa-chevron-right" style="font-size:.6rem;color:var(--pi-muted);"></i>
                <span>Input Surat Jalan</span>
            </div>
        </div>
        <div class="sj-topbar-right">
            <span class="sj-step-badge">
                <i class="fas fa-file-alt"></i> Step 1 / 2 — Surat Jalan
            </span>
        </div>
    </div>

    {{-- ── Two-column layout ── --}}
    <div class="sj-layout">

        {{-- ════════════════════════════
             KOLOM KIRI — Input SJ
        ════════════════════════════ --}}
        <div class="sj-col-left">

            {{-- Card: Nomor SJ ── scan atau ketik manual ── --}}
            <div class="sj-card" id="card-scan">
                <div class="sj-card-header">
                    <div class="sj-card-title">
                        <i class="fas fa-qrcode" style="color:var(--pi-purple);"></i>
                        Nomor Surat Jalan
                    </div>
                    {{-- Toggle: Scan / Manual --}}
                    <div class="toggle-mode">
                        <button class="toggle-btn active" id="btnModeScan" onclick="setMode('scan')">
                            <i class="fas fa-barcode"></i> Scan
                        </button>
                        <button class="toggle-btn" id="btnModeManual" onclick="setMode('manual')">
                            <i class="fas fa-keyboard"></i> Manual
                        </button>
                    </div>
                </div>
                <div class="sj-card-body">

                    {{-- ── MODE: SCAN ── --}}
                    <div id="panelScan">
                        <div class="scan-area" id="scanArea" onclick="triggerScan()">
                            <div class="scan-frame">
                                <span class="scan-corner tl"></span>
                                <span class="scan-corner tr"></span>
                                <span class="scan-corner bl"></span>
                                <span class="scan-corner br"></span>
                                <div class="scan-line" id="scanLine"></div>
                                <div class="scan-idle-icon" id="scanIdle">
                                    <i class="fas fa-barcode"></i>
                                    <p>Klik untuk aktifkan kamera</p>
                                    <p style="font-size:.68rem;margin-top:2px;color:var(--pi-muted);">atau arahkan barcode/QR ke kamera</p>
                                </div>
                                <video id="scanVideo" style="display:none;width:100%;height:100%;object-fit:cover;border-radius:8px;" autoplay playsinline></video>
                            </div>
                        </div>
                        <div style="text-align:center;margin-top:.5rem;">
                            <button class="btn-pi btn-pi-ghost btn-sm" onclick="stopScan()" id="btnStopScan" style="display:none;">
                                <i class="fas fa-stop"></i> Stop Kamera
                            </button>
                        </div>
                        <p class="scan-hint"><i class="fas fa-lightbulb"></i> Atau ketik langsung di bawah jika tidak ada scanner</p>
                    </div>

                    {{-- ── MODE: MANUAL ── --}}
                    <div id="panelManual" style="display:none;">
                        <div class="form-group-pi">
                            <label class="pi-label">Nomor Surat Jalan <span class="req">*</span></label>
                            <div style="position:relative;">
                                <input type="text" id="inputNoSJ" class="pi-input"
                                    placeholder="Contoh: SJ-2025-00142"
                                    oninput="onNoSJInput(this.value)"
                                    onkeydown="if(event.key==='Enter') cariSJ()" />
                                <button class="input-suffix-btn" onclick="cariSJ()" title="Cari">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            <div class="pi-hint">Tekan Enter atau klik ikon cari</div>
                        </div>
                    </div>

                    {{-- ── Hasil scan/input ── --}}
                    <div id="sjResultArea" style="display:none;margin-top:.875rem;">
                        <div class="sj-found-banner" id="sjFoundBanner">
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <div style="font-weight:700;font-size:.85rem;">Surat Jalan Ditemukan</div>
                                <div id="sjFoundNo" style="font-size:.75rem;color:#065f46;"></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Card: Info Header SJ --}}
            <div class="sj-card" id="card-info" style="display:none;">
                <div class="sj-card-header">
                    <div class="sj-card-title"><i class="fas fa-info-circle" style="color:var(--pi-info);"></i> Informasi Surat Jalan</div>
                </div>
                <div class="sj-card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">No. Surat Jalan</div>
                            <div class="info-value" id="infoNoSJ">—</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Tanggal SJ</div>
                            <div class="info-value" id="infoTglSJ">—</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Vendor / Supplier</div>
                            <div class="info-value" id="infoVendor">—</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">No. PO Referensi</div>
                            <div class="info-value" id="infoPO">—</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Diterima Oleh</div>
                            <div class="info-value" id="infoPenerima">—</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Total Item</div>
                            <div class="info-value" id="infoTotalItem">—</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- ════════════════════════════
             KOLOM KANAN — Item SJ & Form Asset
        ════════════════════════════ --}}
        <div class="sj-col-right">

            {{-- Placeholder saat belum ada SJ --}}
            <div class="sj-placeholder" id="sjPlaceholder">
                <div class="placeholder-icon"><i class="fas fa-file-import"></i></div>
                <div class="placeholder-title">Scan atau masukkan nomor Surat Jalan</div>
                <div class="placeholder-sub">Daftar item barang akan muncul di sini setelah SJ ditemukan</div>
            </div>

            {{-- Daftar item SJ & pilih yang akan dijadikan asset ── tampil setelah SJ ditemukan --}}
            <div id="sjItemsArea" style="display:none;">

                <div class="sj-card">
                    <div class="sj-card-header">
                        <div class="sj-card-title">
                            <i class="fas fa-list" style="color:var(--pi-success);"></i>
                            Item Barang dalam SJ
                        </div>
                        <span class="item-count-badge" id="itemCountBadge">0 item</span>
                    </div>
                    <div class="sj-card-body" style="padding:0;">
                        <table class="sj-item-table" id="sjItemTable">
                            <thead>
                                <tr>
                                    <th style="width:36px;"></th>
                                    <th><span class="th-en">Nama Barang</span></th>
                                    <th><span class="th-en">Spesifikasi</span></th>
                                    <th><span class="th-en">Qty</span></th>
                                    <th><span class="th-en">Satuan</span></th>
                                    <th><span class="th-en">Jadikan Asset</span></th>
                                </tr>
                            </thead>
                            <tbody id="sjItemTbody">
                                {{-- diisi via JS --}}
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Form data asset — muncul setelah pilih item --}}
                <div id="formAssetArea" style="display:none;">
                    <div class="sj-card" style="margin-top:.875rem;">
                        <div class="sj-card-header">
                            <div class="sj-card-title">
                                <i class="fas fa-edit" style="color:var(--pi-warning);"></i>
                                Lengkapi Data Asset
                            </div>
                            <span class="sj-step-badge" style="background:var(--pi-warning);color:#fff;">
                                Step 2 / 2
                            </span>
                        </div>
                        <div class="sj-card-body">
                            <form id="formAsset" onsubmit="return false;">
                                @csrf

                                {{-- Hidden fields dari SJ --}}
                                <input type="hidden" id="fld_no_sj" name="no_sj">
                                <input type="hidden" id="fld_id_sj_item" name="id_sj_item">

                                {{-- ── Seksi: Informasi Dasar ── --}}
                                <div class="form-section-label">
                                    <i class="fas fa-tag"></i> Informasi Dasar
                                </div>
                                <div class="form-row-pi">
                                    <div class="form-group-pi">
                                        <label class="pi-label">Nama Asset <span class="req">*</span></label>
                                        <input type="text" class="pi-input" id="fld_nama" name="nama_asset" placeholder="Nama asset" required />
                                    </div>
                                    <div class="form-group-pi">
                                        <label class="pi-label">Kode Asset <span style="font-size:.65rem;color:var(--pi-muted);">(auto)</span></label>
                                        <input type="text" class="pi-input" id="fld_kode" name="kode_asset"
                                            placeholder="AST-2025-XXXX" readonly
                                            style="background:var(--pi-bg);color:var(--pi-muted);" />
                                    </div>
                                </div>

                                <div class="form-row-pi cols-3">
                                    <div class="form-group-pi">
                                        <label class="pi-label">Kategori <span class="req">*</span></label>
                                        <select class="pi-input" name="kategori" id="fld_kategori" required>
                                            <option value="">— Pilih —</option>
                                            <option>IT Equipment</option>
                                            <option>Furniture</option>
                                            <option>Kendaraan</option>
                                            <option>Mesin & Peralatan</option>
                                            <option>Bangunan</option>
                                            <option>Lainnya</option>
                                        </select>
                                    </div>
                                    <div class="form-group-pi">
                                        <label class="pi-label">Status <span class="req">*</span></label>
                                        <select class="pi-input" name="status" required>
                                            <option value="Aktif" selected>Aktif</option>
                                            <option value="Tidak Aktif">Tidak Aktif</option>
                                            <option value="Maintenance">Maintenance</option>
                                        </select>
                                    </div>
                                    <div class="form-group-pi">
                                        <label class="pi-label">Kondisi <span class="req">*</span></label>
                                        <select class="pi-input" name="kondisi" required>
                                            <option value="Baik" selected>Baik</option>
                                            <option value="Cukup">Cukup</option>
                                            <option value="Perlu Perbaikan">Perlu Perbaikan</option>
                                            <option value="Rusak">Rusak</option>
                                        </select>
                                    </div>
                                </div>

                                {{-- ── Seksi: Spesifikasi Teknis ── --}}
                                <div class="form-section-label" style="margin-top:1rem;">
                                    <i class="fas fa-microchip"></i> Spesifikasi Teknis
                                </div>
                                <div class="form-row-pi">
                                    <div class="form-group-pi">
                                        <label class="pi-label">Merek / Brand</label>
                                        <input type="text" class="pi-input" id="fld_merek" name="merek" placeholder="Dell, HP, Canon…" />
                                    </div>
                                    <div class="form-group-pi">
                                        <label class="pi-label">Model / Tipe</label>
                                        <input type="text" class="pi-input" name="model" placeholder="Latitude 5530, DL380…" />
                                    </div>
                                </div>
                                <div class="form-row-pi">
                                    <div class="form-group-pi">
                                        <label class="pi-label">Serial Number (SN)</label>
                                        <input type="text" class="pi-input" id="fld_sn" name="serial_number" placeholder="SN: …" />
                                    </div>
                                    <div class="form-group-pi">
                                        <label class="pi-label">No. Inventaris</label>
                                        <input type="text" class="pi-input" name="no_inventaris" placeholder="INV-XXXXXX" />
                                    </div>
                                </div>
                                <div class="form-group-pi">
                                    <label class="pi-label">Spesifikasi Detail</label>
                                    <textarea class="pi-input" name="spesifikasi" rows="2"
                                        placeholder="CPU, RAM, Storage, dll. (pisahkan dengan titik koma)"></textarea>
                                </div>

                                {{-- ── Seksi: Penempatan ── --}}
                                <div class="form-section-label" style="margin-top:1rem;">
                                    <i class="fas fa-map-marker-alt"></i> Penempatan
                                </div>
                                <div class="form-row-pi">
                                    <div class="form-group-pi">
                                        <label class="pi-label">Lokasi / Gedung <span class="req">*</span></label>
                                        <select class="pi-input" name="lokasi" required>
                                            <option value="">— Pilih Lokasi —</option>
                                            <option>Kantor Pusat</option>
                                            <option>Kantor Cabang – Malang</option>
                                            <option>Kantor Cabang – Surabaya</option>
                                            <option>Data Center</option>
                                            <option>Gudang</option>
                                        </select>
                                    </div>
                                    <div class="form-group-pi">
                                        <label class="pi-label">Lantai / Ruangan</label>
                                        <input type="text" class="pi-input" name="ruangan" placeholder="Lt.3 / Ruang IT" />
                                    </div>
                                </div>
                                <div class="form-row-pi">
                                    <div class="form-group-pi">
                                        <label class="pi-label">Departemen <span class="req">*</span></label>
                                        <select class="pi-input" name="departemen" required>
                                            <option value="">— Pilih Dept. —</option>
                                            <option>IT Department</option>
                                            <option>Finance & Accounting</option>
                                            <option>Human Resources</option>
                                            <option>Marketing</option>
                                            <option>Operasional</option>
                                            <option>Direksi</option>
                                        </select>
                                    </div>
                                    <div class="form-group-pi">
                                        <label class="pi-label">Penanggung Jawab <span class="req">*</span></label>
                                        <input type="text" class="pi-input" name="penanggung_jawab" placeholder="Nama lengkap / NIK" required />
                                    </div>
                                </div>

                                {{-- ── Seksi: Keuangan ── --}}
                                <div class="form-section-label" style="margin-top:1rem;">
                                    <i class="fas fa-money-bill-wave"></i> Data Keuangan
                                </div>
                                <div class="form-row-pi cols-3">
                                    <div class="form-group-pi">
                                        <label class="pi-label">Tanggal Perolehan <span class="req">*</span></label>
                                        <input type="date" class="pi-input" id="fld_tgl" name="tgl_perolehan" required />
                                    </div>
                                    <div class="form-group-pi">
                                        <label class="pi-label">Harga Perolehan (Rp)</label>
                                        <input type="text" class="pi-input" id="fld_harga" name="harga_perolehan"
                                            placeholder="0" oninput="formatRupiah(this)" />
                                    </div>
                                    <div class="form-group-pi">
                                        <label class="pi-label">Umur Ekonomis (thn)</label>
                                        <input type="number" class="pi-input" name="umur_ekonomis" placeholder="5" min="1" />
                                    </div>
                                </div>
                                <div class="form-row-pi">
                                    <div class="form-group-pi">
                                        <label class="pi-label">Metode Depresiasi</label>
                                        <select class="pi-input" name="metode_depresiasi">
                                            <option>Garis Lurus (Straight-Line)</option>
                                            <option>Saldo Menurun</option>
                                            <option>Tidak Didepresiasi</option>
                                        </select>
                                    </div>
                                    <div class="form-group-pi">
                                        <label class="pi-label">Nilai Residu (Rp)</label>
                                        <input type="text" class="pi-input" name="nilai_residu" placeholder="0" oninput="formatRupiah(this)" />
                                    </div>
                                </div>

                                {{-- ── Catatan ── --}}
                                <div class="form-group-pi" style="margin-top:.5rem;">
                                    <label class="pi-label">Catatan Tambahan</label>
                                    <textarea class="pi-input" name="catatan" rows="2" placeholder="Informasi tambahan…"></textarea>
                                </div>

                                {{-- ── Action buttons ── --}}
                                <div class="form-action-row">
                                    <button type="button" class="btn-pi btn-pi-ghost" onclick="resetForm()">
                                        <i class="fas fa-undo"></i> Reset
                                    </button>
                                    <button type="button" class="btn-pi btn-pi-primary" onclick="simpanAsset()">
                                        <i class="fas fa-save"></i> Simpan Asset
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                {{-- /formAssetArea --}}

            </div>
            {{-- /sjItemsArea --}}

        </div>
        {{-- /sj-col-right --}}

    </div>
    {{-- /sj-layout --}}

</div>

{{-- ══════════════════════════════════════════
     INLINE CSS untuk halaman SJ
══════════════════════════════════════════ --}}
<style>
    .sj-wrap { padding: 1.25rem; }

    /* ── Topbar ── */
    .sj-topbar {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 1.125rem; flex-wrap: wrap; gap: .5rem;
    }
    .sj-topbar-left { display: flex; align-items: center; gap: .625rem; }
    .sj-breadcrumb { display: flex; align-items: center; gap: 6px; font-size: .78rem; color: var(--pi-muted); }
    .sj-step-badge {
        display: inline-flex; align-items: center; gap: 5px;
        background: var(--pi-purple-l); color: var(--pi-purple);
        padding: 4px 12px; border-radius: 20px; font-size: .72rem; font-weight: 700;
    }

    /* ── Two-column layout ── */
    .sj-layout { display: grid; grid-template-columns: 380px 1fr; gap: 1rem; align-items: start; }

    /* ── Card ── */
    .sj-card {
        background: #fff; border: 1px solid var(--pi-border);
        border-radius: var(--pi-radius); box-shadow: var(--pi-shadow); overflow: hidden;
        margin-bottom: .875rem;
    }
    .sj-card:last-child { margin-bottom: 0; }
    .sj-card-header {
        display: flex; align-items: center; justify-content: space-between;
        padding: .75rem 1rem; border-bottom: 1px solid var(--pi-border);
        background: linear-gradient(135deg, #f8f7fa, #f0eef9);
    }
    .sj-card-title { display: flex; align-items: center; gap: .5rem; font-size: .85rem; font-weight: 700; color: var(--pi-text); }
    .sj-card-body { padding: 1rem; }

    /* ── Toggle Scan/Manual ── */
    .toggle-mode { display: flex; background: var(--pi-bg); border-radius: 8px; padding: 3px; border: 1px solid var(--pi-border); }
    .toggle-btn {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 5px 12px; border-radius: 6px; font-size: .75rem; font-weight: 600;
        cursor: pointer; border: none; background: transparent; color: var(--pi-muted);
        transition: all .2s;
    }
    .toggle-btn.active { background: #fff; color: var(--pi-purple); box-shadow: 0 1px 4px rgba(0,0,0,.1); }

    /* ── Scan area ── */
    .scan-area {
        background: #0d0d1a; border-radius: 10px; overflow: hidden;
        height: 200px; cursor: pointer; position: relative; display: flex;
        align-items: center; justify-content: center;
    }
    .scan-frame { position: relative; width: 100%; height: 100%; }
    .scan-corner {
        position: absolute; width: 22px; height: 22px; border-color: var(--pi-purple);
        border-style: solid;
    }
    .scan-corner.tl { top: 12px; left: 12px; border-width: 3px 0 0 3px; border-radius: 4px 0 0 0; }
    .scan-corner.tr { top: 12px; right: 12px; border-width: 3px 3px 0 0; border-radius: 0 4px 0 0; }
    .scan-corner.bl { bottom: 12px; left: 12px; border-width: 0 0 3px 3px; border-radius: 0 0 0 4px; }
    .scan-corner.br { bottom: 12px; right: 12px; border-width: 0 3px 3px 0; border-radius: 0 0 4px 0; }
    .scan-line {
        position: absolute; left: 12px; right: 12px; height: 2px;
        background: linear-gradient(90deg, transparent, var(--pi-purple), transparent);
        animation: scanMove 2s ease-in-out infinite; display: none;
    }
    @keyframes scanMove { 0%,100% { top: 12px; } 50% { top: calc(100% - 14px); } }
    .scan-idle-icon {
        position: absolute; inset: 0; display: flex; flex-direction: column;
        align-items: center; justify-content: center; gap: 4px;
        color: rgba(255,255,255,.5);
    }
    .scan-idle-icon i { font-size: 2.5rem; }
    .scan-idle-icon p { font-size: .72rem; margin: 0; }
    .scan-hint { font-size: .72rem; color: var(--pi-muted); margin-top: .625rem; text-align: center; }
    .scan-hint i { color: var(--pi-warning); }

    /* ── Input with suffix ── */
    .input-suffix-btn {
        position: absolute; right: 0; top: 0; bottom: 0; width: 38px;
        border: none; background: var(--pi-purple); color: #fff;
        border-radius: 0 var(--pi-radius) var(--pi-radius) 0; cursor: pointer;
        font-size: .8rem; transition: background .2s;
    }
    .input-suffix-btn:hover { background: var(--pi-purple-d); }

    /* ── Found banner ── */
    .sj-found-banner {
        display: flex; align-items: center; gap: .625rem;
        background: #d1fae5; border: 1px solid #6ee7b7;
        border-radius: 8px; padding: .625rem .875rem; color: #065f46;
    }
    .sj-found-banner i { font-size: 1.1rem; }

    /* ── Info grid ── */
    .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: .625rem; }
    .info-item { }
    .info-label { font-size: .68rem; color: var(--pi-muted); text-transform: uppercase; letter-spacing: .4px; }
    .info-value { font-size: .82rem; font-weight: 600; color: var(--pi-text); margin-top: 2px; }

    /* ── Placeholder ── */
    .sj-placeholder {
        text-align: center; padding: 4rem 1.5rem;
        background: #fff; border: 2px dashed var(--pi-border); border-radius: var(--pi-radius);
    }
    .placeholder-icon {
        width: 64px; height: 64px; border-radius: 50%; background: var(--pi-purple-l);
        color: var(--pi-purple); display: inline-flex; align-items: center; justify-content: center;
        font-size: 1.5rem; margin-bottom: .875rem;
    }
    .placeholder-title { font-size: .95rem; font-weight: 700; color: var(--pi-text); margin-bottom: .25rem; }
    .placeholder-sub { font-size: .78rem; color: var(--pi-muted); }

    /* ── Item table ── */
    .sj-item-table { width: 100%; border-collapse: collapse; font-size: .8rem; }
    .sj-item-table thead tr { background: linear-gradient(135deg, #f8f7fa, #f0eef9); border-bottom: 2px solid var(--pi-border); }
    .sj-item-table thead th { padding: .5rem .75rem; }
    .sj-item-table thead th .th-en { font-size: .68rem; font-weight: 700; color: var(--pi-text); text-transform: uppercase; letter-spacing: .4px; }
    .sj-item-table tbody tr { border-bottom: 1px solid var(--pi-border); transition: background .15s; }
    .sj-item-table tbody tr:last-child { border-bottom: none; }
    .sj-item-table tbody tr:hover { background: #f5f3ff; }
    .sj-item-table tbody td { padding: .5rem .75rem; vertical-align: middle; }
    .item-count-badge {
        background: var(--pi-purple-l); color: var(--pi-purple-d);
        padding: 2px 10px; border-radius: 20px; font-size: .72rem; font-weight: 700;
    }
    .btn-jadikan {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 4px 10px; border-radius: 6px; font-size: .72rem; font-weight: 600;
        cursor: pointer; border: none; transition: all .2s;
        background: var(--pi-purple-l); color: var(--pi-purple);
    }
    .btn-jadikan:hover { background: var(--pi-purple); color: #fff; }
    .btn-jadikan.selected { background: var(--pi-success); color: #fff; }

    /* ── Form styles ── */
    .form-section-label {
        font-size: .72rem; font-weight: 700; text-transform: uppercase;
        letter-spacing: .6px; color: var(--pi-purple); margin-bottom: .625rem;
        display: flex; align-items: center; gap: 6px;
        padding-bottom: .375rem; border-bottom: 1px solid var(--pi-purple-l);
    }
    .form-row-pi { display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; margin-bottom: .75rem; }
    .form-row-pi.cols-3 { grid-template-columns: 1fr 1fr 1fr; }
    .form-group-pi { display: flex; flex-direction: column; gap: 4px; }
    .pi-label { font-size: .75rem; font-weight: 600; color: var(--pi-text); }
    .req { color: var(--pi-danger); margin-left: 2px; }
    .pi-input {
        border: 1px solid var(--pi-border); border-radius: var(--pi-radius);
        padding: .425rem .75rem; font-size: .8rem; color: var(--pi-text);
        background: #fff; outline: none; transition: border .2s, box-shadow .2s;
        width: 100%;
    }
    .pi-input:focus { border-color: var(--pi-purple); box-shadow: 0 0 0 3px rgba(115,103,240,.12); }
    .pi-input::placeholder { color: var(--pi-muted); }
    .pi-hint { font-size: .68rem; color: var(--pi-muted); margin-top: 2px; }
    textarea.pi-input { resize: vertical; }
    select.pi-input { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24'%3E%3Cpath fill='%23a8aaae' d='m7 10 5 5 5-5z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 8px center; padding-right: 28px; }

    .form-action-row {
        display: flex; justify-content: flex-end; gap: .5rem; margin-top: 1rem;
        padding-top: 1rem; border-top: 1px solid var(--pi-border);
    }
    .btn-sm { padding: .35rem .75rem; font-size: .75rem; }

    /* ── Sj chip ── */
    .sj-chip {
        font-size: .72rem; color: #065f46; background: #d1fae5;
        padding: 3px 10px; border-radius: 6px; font-weight: 700;
        font-family: 'Courier New', Courier, monospace;
    }

    @media (max-width: 1024px) {
        .sj-layout { grid-template-columns: 1fr; }
    }
    @media (max-width: 768px) {
        .sj-wrap { padding: .75rem; }
        .form-row-pi, .form-row-pi.cols-3 { grid-template-columns: 1fr; }
        .info-grid { grid-template-columns: 1fr; }
    }
</style>

{{-- ══════════════════════════════════════════
     INLINE JS untuk halaman SJ
══════════════════════════════════════════ --}}
<script>
/* ── Mode toggle: Scan / Manual ── */
var currentMode = 'scan';
var scanStream  = null;

function setMode(mode) {
    currentMode = mode;
    document.getElementById('panelScan').style.display   = mode === 'scan'   ? '' : 'none';
    document.getElementById('panelManual').style.display = mode === 'manual' ? '' : 'none';
    document.getElementById('btnModeScan').classList.toggle('active', mode === 'scan');
    document.getElementById('btnModeManual').classList.toggle('active', mode === 'manual');
    if (mode === 'manual') stopScan();
}

/* ── Scan kamera ── */
function triggerScan() {
    if (scanStream) return;
    document.getElementById('scanIdle').style.display = 'none';
    document.getElementById('scanLine').style.display = '';
    var video = document.getElementById('scanVideo');
    video.style.display = '';
    document.getElementById('btnStopScan').style.display = '';

    navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } })
        .then(function(stream) {
            scanStream = stream;
            video.srcObject = stream;
        })
        .catch(function() {
            stopScan();
            Swal.fire({ icon: 'warning', title: 'Kamera tidak tersedia', text: 'Gunakan mode manual untuk input Nomor SJ.' });
            setMode('manual');
        });
}

function stopScan() {
    if (scanStream) { scanStream.getTracks().forEach(t => t.stop()); scanStream = null; }
    document.getElementById('scanLine').style.display  = 'none';
    document.getElementById('scanVideo').style.display = 'none';
    document.getElementById('scanIdle').style.display  = '';
    document.getElementById('btnStopScan').style.display = 'none';
}

/* ── Ketik nomor SJ ── */
function onNoSJInput(val) {
    if (val.length >= 6) cariSJ();
}

function cariSJ() {
    var no = (document.getElementById('inputNoSJ')?.value || '').trim();
    if (!no) return;
    loadSJData(no);
}

/* ── Load data SJ via AJAX ── */
function loadSJData(noSJ) {
    $.ajax({
        type: 'GET', url: '/Inventory/Asset/GetSJ',
        data: { no_sj: noSJ },
        dataType: 'JSON',
        beforeSend: () => showBlockUI(),
        complete  : () => hideBlockUI(),
        success(res) {
            if (res.success) {
                renderSJData(res.data);
            } else {
                Swal.fire({ icon: 'warning', title: 'SJ Tidak Ditemukan', text: 'Nomor SJ tidak ditemukan dalam sistem.' });
            }
        },
        error(xhr) {
            Swal.fire({ icon: 'error', title: 'Error', text: xhr?.responseJSON?.message ?? 'Server Error' });
        }
    });
}

/* ── Render data SJ ── */
function renderSJData(data) {
    /* Tampilkan found banner */
    document.getElementById('sjResultArea').style.display = '';
    document.getElementById('sjFoundNo').textContent      = data.no_sj;
    document.getElementById('card-info').style.display    = '';

    /* Isi info header */
    document.getElementById('infoNoSJ').textContent     = data.no_sj;
    document.getElementById('infoTglSJ').textContent    = data.tgl_sj;
    document.getElementById('infoVendor').textContent   = data.vendor;
    document.getElementById('infoPO').textContent       = data.no_po ?? '—';
    document.getElementById('infoPenerima').textContent = data.penerima ?? '—';
    document.getElementById('infoTotalItem').textContent = (data.items?.length ?? 0) + ' item';

    /* Sembunyikan placeholder, tampilkan area item */
    document.getElementById('sjPlaceholder').style.display = 'none';
    document.getElementById('sjItemsArea').style.display   = '';
    document.getElementById('itemCountBadge').textContent  = (data.items?.length ?? 0) + ' item';

    /* Render baris item */
    var tbody = document.getElementById('sjItemTbody');
    tbody.innerHTML = '';
    (data.items || []).forEach(function(item, idx) {
        tbody.innerHTML += `
        <tr id="row-item-${item.id}">
            <td style="text-align:center;color:var(--pi-muted);font-size:.75rem;">${idx+1}</td>
            <td>
                <div style="font-weight:600;font-size:.8rem;">${item.nama_barang}</div>
                <div style="font-size:.68rem;color:var(--pi-muted);">${item.kode_barang ?? ''}</div>
            </td>
            <td style="font-size:.75rem;color:#555;max-width:160px;">${item.spesifikasi ?? '—'}</td>
            <td style="font-weight:700;font-size:.82rem;font-family:monospace;">${item.qty}</td>
            <td style="font-size:.75rem;">${item.satuan}</td>
            <td>
                <button class="btn-jadikan" id="btn-jadikan-${item.id}"
                    onclick="pilihItem(${item.id}, '${escHtml(item.nama_barang)}', '${escHtml(item.spesifikasi ?? '')}', '${data.no_sj}', '${data.tgl_sj}', '${item.harga ?? 0}')">
                    <i class="fas fa-plus"></i> Jadikan Asset
                </button>
            </td>
        </tr>`;
    });
}

/* ── Pilih item SJ → isi form asset ── */
function pilihItem(id, nama, spek, noSJ, tglSJ, harga) {
    /* Reset semua tombol */
    document.querySelectorAll('.btn-jadikan').forEach(b => b.classList.remove('selected'));
    var btn = document.getElementById('btn-jadikan-' + id);
    if (btn) { btn.classList.add('selected'); btn.innerHTML = '<i class="fas fa-check"></i> Dipilih'; }

    /* Isi hidden fields */
    document.getElementById('fld_no_sj').value      = noSJ;
    document.getElementById('fld_id_sj_item').value = id;

    /* Pre-fill form */
    document.getElementById('fld_nama').value  = nama;
    document.getElementById('fld_tgl').value   = tglSJ;

    /* Harga */
    var hargaInput = document.getElementById('fld_harga');
    hargaInput.value = formatNum(harga);

    /* Tampilkan form */
    document.getElementById('formAssetArea').style.display = '';
    setTimeout(() => {
        document.getElementById('formAssetArea').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }, 100);
}

/* ── Simpan asset ── */
function simpanAsset() {
    var form = document.getElementById('formAsset');
    var data = {};
    new FormData(form).forEach(function(v, k) { data[k] = v; });

    /* Validasi minimal */
    if (!data.nama_asset || !data.kategori || !data.lokasi || !data.departemen || !data.penanggung_jawab) {
        Swal.fire({ icon: 'warning', title: 'Lengkapi Data', text: 'Harap isi semua field yang wajib (*).' });
        return;
    }

    $.ajax({
        type: 'POST', url: '/Asset/Store',
        data: { ...data, _token: $('meta[name="csrf-token"]').attr('content') },
        dataType: 'JSON',
        beforeSend: () => showBlockUI(),
        complete  : () => hideBlockUI(),
        success(res) {
            if (res.success) {
                Swal.fire({
                    icon: 'success', title: 'Asset Tersimpan!',
                    text: 'Kode asset: ' + res.data.kode_asset,
                    confirmButtonText: 'Lihat Daftar Asset'
                }).then(() => klikBack());
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: res.message });
            }
        },
        error(xhr) {
            Swal.fire({ icon: 'error', title: 'Error', text: xhr?.responseJSON?.message ?? 'Server Error' });
        }
    });
}

function resetForm() {
    document.getElementById('formAsset').reset();
    document.getElementById('formAssetArea').style.display = 'none';
    document.querySelectorAll('.btn-jadikan').forEach(b => {
        b.classList.remove('selected');
        b.innerHTML = '<i class="fas fa-plus"></i> Jadikan Asset';
    });
}

/* ── Helpers ── */
function escHtml(str) { return (str||'').replace(/'/g, "\\'"); }
function formatNum(n) { return parseInt(n||0).toLocaleString('id-ID'); }
function formatRupiah(el) {
    var v = el.value.replace(/\D/g, '');
    el.value = parseInt(v||0).toLocaleString('id-ID');
}
</script>