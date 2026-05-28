<?php $title = 'Asset Management'; ?>
@extends('layouts.app')
@section('title', $title)

@section('Dashboard')
    <h2 class="m-0">{{ $title }}</h2>
    <ol class="breadcrumb sm-2">
        <li class="breadcrumb-item"><a href="/">Home</a></li>
        <li class="breadcrumb-item">Asset</li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('css')
<style>
    :root {
        --pi-purple: #7367f0; --pi-purple-l: #ebe9fd; --pi-purple-d: #5e50ee;
        --pi-success: #28c76f; --pi-warning: #ff9f43;
        --pi-danger: #ea5455; --pi-info: #00cfe8;
        --pi-border: #e4e6ea; --pi-text: #2c2738; --pi-muted: #a8aaae;
        --pi-bg: #f8f7fa; --pi-radius: 10px;
        --pi-shadow: 0 2px 12px rgba(115,103,240,.08);
    }

    /* ── Page ── */
    .pi-index-wrap { padding: 1.25rem; }

    /* ── Stat cards ── */
    .pi-stat-row {
        display: grid; grid-template-columns: repeat(4, 1fr);
        gap: .875rem; margin-bottom: 1.25rem;
    }
    .pi-stat-card {
        background: #fff; border: 1px solid var(--pi-border);
        border-radius: var(--pi-radius); padding: 1rem 1.125rem;
        display: flex; align-items: center; gap: .875rem;
        box-shadow: var(--pi-shadow);
    }
    .pi-stat-icon {
        width: 44px; height: 44px; border-radius: 10px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center; font-size: 1.2rem;
    }
    .pi-stat-icon.purple { background: var(--pi-purple-l); color: var(--pi-purple); }
    .pi-stat-icon.green  { background: #e7faf0; color: var(--pi-success); }
    .pi-stat-icon.orange { background: #fff5ea; color: var(--pi-warning); }
    .pi-stat-icon.red    { background: #fff0f0; color: var(--pi-danger);  }
    .pi-stat-label { font-size: .7rem; color: var(--pi-muted); text-transform: uppercase; letter-spacing: .4px; }
    .pi-stat-value { font-size: 1.35rem; font-weight: 700; color: var(--pi-text); line-height: 1.2; }

    /* ── Toolbar ── */
    .pi-toolbar {
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: .75rem; margin-bottom: 1.125rem;
    }
    .pi-toolbar-left  { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }
    .pi-toolbar-right { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }

    /* ── Search ── */
    .pi-search-box { position: relative; display: inline-flex; align-items: center; }
    .pi-search-icon { position: absolute; left: 10px; font-size: .75rem; color: var(--pi-muted); pointer-events: none; }
    .pi-search {
        padding: .45rem .75rem .45rem 2rem;
        border: 1px solid var(--pi-border); border-radius: var(--pi-radius);
        font-size: .8rem; color: var(--pi-text); width: 260px;
        background: #fff; transition: border-color .2s, box-shadow .2s;
    }
    .pi-search:focus { outline: none; border-color: var(--pi-purple); box-shadow: 0 0 0 3px rgba(115,103,240,.12); }

    /* ── Filter tabs ── */
    .filter-tabs { display: flex; gap: 6px; margin-bottom: 1.125rem; flex-wrap: wrap; }
    .filter-tab {
        display: flex; flex-direction: column; align-items: center;
        padding: .35rem 1rem; border-radius: 20px; cursor: pointer;
        border: 1px solid var(--pi-border); background: #fff;
        transition: all .2s; user-select: none; line-height: 1.2;
    }
    .filter-tab .ft-en { font-size: .78rem; font-weight: 600; color: var(--pi-text); }
    .filter-tab .ft-sub { font-size: .6rem; color: var(--pi-muted); font-weight: 400; margin-top: 1px; }
    .filter-tab.active { background: var(--pi-purple); border-color: var(--pi-purple); box-shadow: 0 2px 8px rgba(115,103,240,.3); }
    .filter-tab.active .ft-en,
    .filter-tab.active .ft-sub { color: #fff; }
    .filter-tab:hover:not(.active) { border-color: var(--pi-purple); transform: translateY(-1px); }
    .filter-tab:hover:not(.active) .ft-en { color: var(--pi-purple); }

    /* ── Table card ── */
    .pi-table-card {
        background: #fff; border: 1px solid var(--pi-border);
        border-radius: var(--pi-radius); overflow: hidden;
        box-shadow: var(--pi-shadow);
    }
    .pi-table-card table { width: 100%; border-collapse: collapse; font-size: .8125rem; }
    .pi-table-card thead tr {
        background: linear-gradient(135deg, #f8f7fa 0%, #f0eef9 100%);
        border-bottom: 2px solid var(--pi-border);
    }
    .pi-table-card thead th { padding: .625rem .875rem; white-space: nowrap; }
    .pi-table-card thead th .th-en {
        display: block; font-size: .7rem; font-weight: 700;
        color: var(--pi-text); text-transform: uppercase; letter-spacing: .5px;
    }
    .pi-table-card thead th .th-sub { display: block; font-size: .58rem; font-weight: 400; color: var(--pi-muted); margin-top: 1px; }
    .pi-table-card tbody tr { border-bottom: 1px solid var(--pi-border); transition: background .15s; }
    .pi-table-card tbody tr:last-child { border-bottom: none; }
    .pi-table-card tbody tr:hover { background: #f5f3ff; }
    .pi-table-card tbody td { padding: .625rem .875rem; vertical-align: middle; color: var(--pi-text); }
    .td-num { color: var(--pi-muted); font-size: .75rem; font-weight: 500; }

    /* ── Badges ── */
    .badge-pi {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 3px 10px; border-radius: 20px;
        font-size: .7rem; font-weight: 600; white-space: nowrap;
    }
    .badge-pi-aktif      { background: #d1fae5; color: #065f46; }
    .badge-pi-maintenance{ background: #fff5ea; color: #854f0b; }
    .badge-pi-nonaktif   { background: var(--pi-purple-l); color: var(--pi-purple-d); }
    .badge-pi-disposal   { background: #fff0f0; color: #991b1b; }

    /* ── Asset thumbnail ── */
    .asset-thumb-wrap { display: flex; align-items: center; gap: .625rem; }
    .asset-thumb {
        width: 36px; height: 36px; border-radius: 8px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.05rem; border: 1px solid var(--pi-border);
    }
    .thumb-it        { background: var(--pi-purple-l); color: var(--pi-purple); }
    .thumb-furniture { background: #f5f3e8; color: #b59a45; }
    .thumb-kendaraan { background: #e0f7ff; color: var(--pi-info); }
    .thumb-mesin     { background: #fff0f0; color: var(--pi-danger); }
    .thumb-other     { background: #f0f0f0; color: #777; }
    .asset-name { font-weight: 600; font-size: .82rem; color: var(--pi-text); }
    .asset-code { font-size: .7rem; color: var(--pi-muted); margin-top: 1px; }

    .kondisi-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; margin-right: 5px; }
    .kond-baik   { background: var(--pi-success); }
    .kond-cukup  { background: var(--pi-warning); }
    .kond-rusak  { background: var(--pi-danger);  }

    .nilai-buku  { font-weight: 700; font-size: .82rem; }
    .nilai-beli  { font-size: .68rem; color: var(--pi-muted); }

    /* ── Buttons ── */
    .btn-pi {
        display: inline-flex; align-items: center; gap: .375rem;
        padding: .45rem 1rem; border-radius: 8px; font-size: .8125rem;
        font-weight: 600; cursor: pointer; border: none; white-space: nowrap;
        transition: all .2s;
    }
    .btn-pi-primary {
        background: linear-gradient(135deg, var(--pi-purple), var(--pi-purple-d));
        color: #fff; box-shadow: 0 2px 8px rgba(115,103,240,.25);
    }
    .btn-pi-primary:hover { background: linear-gradient(135deg, var(--pi-purple-d), #4a3de8); box-shadow: 0 4px 16px rgba(115,103,240,.4); transform: translateY(-1px); }
    .btn-pi-ghost { background: #fff; color: var(--pi-text); border: 1px solid var(--pi-border); }
    .btn-pi-ghost:hover { border-color: var(--pi-purple); color: var(--pi-purple); }

    .btn-pi-action {
        width: 30px; height: 30px; border-radius: 6px;
        display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: .78rem; border: none; transition: all .15s;
    }
    .act-view   { background: var(--pi-purple-l); color: var(--pi-purple); }
    .act-edit   { background: #e7faf0; color: var(--pi-success); }
    .act-delete { background: #fff0f0; color: var(--pi-danger); }
    .btn-pi-action:hover { opacity: .8; transform: scale(1.08); }

    /* ── Pagination ── */
    .pi-pagination {
        display: flex; align-items: center; justify-content: space-between;
        padding: .875rem 1.125rem; border-top: 1px solid var(--pi-border);
        flex-wrap: wrap; gap: .5rem;
    }
    .pi-page-info { font-size: .78rem; color: var(--pi-muted); }
    .pi-page-btns { display: flex; gap: 4px; }
    .pi-page-btn {
        width: 30px; height: 30px; border-radius: 6px; display: flex;
        align-items: center; justify-content: center; font-size: .78rem;
        cursor: pointer; border: 1px solid var(--pi-border); background: #fff;
        color: var(--pi-text); font-weight: 500;
    }
    .pi-page-btn.active { background: var(--pi-purple); color: #fff; border-color: var(--pi-purple); }
    .pi-page-btn:hover:not(.active) { border-color: var(--pi-purple); color: var(--pi-purple); }

    /* ── Empty ── */
    .empty-state { text-align: center; padding: 3.5rem 1rem; color: var(--pi-muted); }
    .empty-icon {
        width: 64px; height: 64px; border-radius: 50%;
        background: var(--pi-purple-l); color: var(--pi-purple);
        display: inline-flex; align-items: center; justify-content: center;
        margin-bottom: 1rem;
    }
    .empty-icon i { font-size: 1.5rem; }
    .empty-title { font-size: 1rem; font-weight: 700; color: var(--pi-text); margin-bottom: .25rem; }
    .empty-sub { font-size: .8rem; }

    @media (max-width: 992px) {
        .pi-stat-row { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 768px) {
        .pi-stat-row { grid-template-columns: repeat(2, 1fr); gap: .625rem; }
        .pi-index-wrap { padding: .75rem; }
        .pi-toolbar { flex-direction: column; align-items: stretch; }
        .pi-toolbar-left, .pi-toolbar-right { width: 100%; }
        .pi-search-box { width: 100%; }
        .pi-search { width: 100%; }
        .btn-pi-primary { width: 100%; justify-content: center; }
        .filter-tabs { flex-wrap: nowrap; overflow-x: auto; scrollbar-width: none; }
        .filter-tabs::-webkit-scrollbar { display: none; }
        .filter-tab { flex-shrink: 0; }
        .filter-tab .ft-sub { display: none; }
    }
    @media (max-width: 480px) {
        .pi-stat-row { grid-template-columns: 1fr 1fr; }
        .pi-stat-value { font-size: 1.1rem; }
    }
</style>
@endsection

@section('container')
<div id="tampil"></div>

<div class="pi-index-wrap" id="pi-index-wrap">

    {{-- Stat Cards --}}
    <div class="pi-stat-row">
        <div class="pi-stat-card">
            <div class="pi-stat-icon purple"><i class="fas fa-boxes"></i></div>
            <div>
                <div class="pi-stat-label">Total Asset</div>
                <div class="pi-stat-value">{{ $total ?? 0 }}</div>
            </div>
        </div>
        <div class="pi-stat-card">
            <div class="pi-stat-icon green"><i class="fas fa-check-circle"></i></div>
            <div>
                <div class="pi-stat-label">Aktif</div>
                <div class="pi-stat-value">{{ $total_aktif ?? 0 }}</div>
            </div>
        </div>
        <div class="pi-stat-card">
            <div class="pi-stat-icon orange"><i class="fas fa-tools"></i></div>
            <div>
                <div class="pi-stat-label">Maintenance</div>
                <div class="pi-stat-value">{{ $total_maintenance ?? 0 }}</div>
            </div>
        </div>
        <div class="pi-stat-card">
            <div class="pi-stat-icon red"><i class="fas fa-archive"></i></div>
            <div>
                <div class="pi-stat-label">Tidak Aktif</div>
                <div class="pi-stat-value">{{ $total_nonaktif ?? 0 }}</div>
            </div>
        </div>
    </div>

    {{-- Toolbar --}}
    <div class="pi-toolbar">
        <div class="pi-toolbar-left">
            <div class="pi-search-box">
                <span class="pi-search-icon"><i class="fas fa-search"></i></span>
                <input type="text" id="searchInput" class="pi-search"
                    placeholder="Cari kode, nama, SN..."
                    oninput="filterTable()" />
            </div>
            <select class="pi-search" style="width:auto;padding-left:.75rem;" id="filterKategori" onchange="filterTable()">
                <option value="">Semua Kategori</option>
                <option value="IT Equipment">IT Equipment</option>
                <option value="Furniture">Furniture</option>
                <option value="Kendaraan">Kendaraan</option>
                <option value="Mesin">Mesin</option>
            </select>
        </div>
        <div class="pi-toolbar-right">
            <button class="btn-pi btn-pi-ghost" onclick="exportAsset()">
                <i class="fas fa-download"></i> Export
            </button>
            <button class="btn-pi btn-pi-primary" onclick="klikFromSJ()">
                <i class="fas fa-plus"></i> Tambah dari Surat Jalan
            </button>
        </div>
    </div>

    {{-- Filter Tabs --}}
    <div class="filter-tabs">
        <div class="filter-tab active" onclick="setFilter('all', this)">
            <span class="ft-en">Semua</span>
            <span class="ft-sub">{{ $total ?? 0 }} asset</span>
        </div>
        <div class="filter-tab" onclick="setFilter('aktif', this)">
            <span class="ft-en">Aktif</span>
            <span class="ft-sub">In Use</span>
        </div>
        <div class="filter-tab" onclick="setFilter('maintenance', this)">
            <span class="ft-en">Maintenance</span>
            <span class="ft-sub">Perbaikan</span>
        </div>
        <div class="filter-tab" onclick="setFilter('nonaktif', this)">
            <span class="ft-en">Tidak Aktif</span>
            <span class="ft-sub">Non-aktif</span>
        </div>
        <div class="filter-tab" onclick="setFilter('disposal', this)">
            <span class="ft-en">Disposal</span>
            <span class="ft-sub">Dibuang</span>
        </div>
    </div>

    {{-- Table --}}
    <div class="pi-table-card">
        <div class="table-responsive">
            <table id="assetTable">
                <thead>
                    <tr>
                        <th style="width:40px;"><input type="checkbox" id="checkAll" onchange="toggleCheckAll(this)"></th>
                        <th><span class="th-en">#</span></th>
                        <th><span class="th-en">Asset</span><span class="th-sub">Nama & Kode</span></th>
                        <th><span class="th-en">Kategori</span></th>
                        <th><span class="th-en">Serial Number</span><span class="th-sub">No. Inventaris</span></th>
                        <th><span class="th-en">Sumber SJ</span><span class="th-sub">Asal Surat Jalan</span></th>
                        <th><span class="th-en">Lokasi</span></th>
                        <th><span class="th-en">Nilai Buku</span><span class="th-sub">Harga Beli</span></th>
                        <th><span class="th-en">Kondisi</span></th>
                        <th><span class="th-en">Status</span></th>
                        <th><span class="th-en">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assets ?? [] as $i => $a)
                    <tr data-id="{{ $a->id }}"
                        data-status="{{ strtolower($a->status) }}"
                        data-kategori="{{ $a->kategori }}"
                        data-search="{{ strtolower($a->kode_asset.' '.$a->nama_asset.' '.$a->serial_number.' '.$a->no_sj) }}">
                        <td><input type="checkbox" class="row-check" value="{{ $a->id }}"></td>
                        <td class="td-num">{{ $i + 1 }}</td>
                        <td data-label="Asset">
                            <div class="asset-thumb-wrap">
                                <div class="asset-thumb {{ \App\Helpers\AssetHelper::thumbClass($a->kategori) }}">
                                    <i class="{{ \App\Helpers\AssetHelper::thumbIcon($a->kategori) }}"></i>
                                </div>
                                <div>
                                    <div class="asset-name">{{ $a->nama_asset }}</div>
                                    <div class="asset-code">{{ $a->kode_asset }}</div>
                                </div>
                            </div>
                        </td>
                        <td data-label="Kategori">
                            <span class="badge-pi badge-pi-aktif" style="background:#f0eeff;color:#5e50ee;">{{ $a->kategori }}</span>
                        </td>
                        <td data-label="Serial Number">
                            <div style="font-size:.78rem;font-weight:600;">{{ $a->serial_number ?? '-' }}</div>
                            <div style="font-size:.68rem;color:var(--pi-muted);">{{ $a->no_inventaris ?? '-' }}</div>
                        </td>
                        <td data-label="Sumber SJ">
                            @if($a->no_sj)
                                <span class="sj-chip">{{ $a->no_sj }}</span>
                            @else
                                <span style="color:var(--pi-muted);font-size:.75rem;">Manual</span>
                            @endif
                        </td>
                        <td data-label="Lokasi" style="font-size:.78rem;">{{ $a->lokasi ?? '-' }}</td>
                        <td data-label="Nilai Buku">
                            <div class="nilai-buku">Rp {{ number_format($a->nilai_buku ?? 0, 0, ',', '.') }}</div>
                            <div class="nilai-beli">Beli: Rp {{ number_format($a->harga_perolehan ?? 0, 0, ',', '.') }}</div>
                        </td>
                        <td data-label="Kondisi">
                            <span class="kondisi-dot kond-{{ strtolower($a->kondisi) == 'baik' ? 'baik' : (strtolower($a->kondisi) == 'cukup' ? 'cukup' : 'rusak') }}"></span>
                            {{ $a->kondisi ?? '-' }}
                        </td>
                        <td data-label="Status">
                            <span class="badge-pi badge-pi-{{ strtolower(str_replace(' ', '', $a->status)) }}">
                                {{ $a->status }}
                            </span>
                        </td>
                        <td data-label="Aksi">
                            <div style="display:flex;gap:5px;">
                                <button class="btn-pi-action act-view" title="Lihat" onclick="klikDetail({{ $a->id }})">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn-pi-action act-edit" title="Edit" onclick="klikEdit({{ $a->id }})">
                                    <i class="fas fa-pen"></i>
                                </button>
                                <button class="btn-pi-action act-delete" title="Hapus" onclick="klikHapus({{ $a->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11">
                            <div class="empty-state">
                                <div class="empty-icon"><i class="fas fa-box-open"></i></div>
                                <div class="empty-title">Belum ada data asset</div>
                                <div class="empty-sub">Tambah asset melalui Surat Jalan untuk memulai.</div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(isset($assets) && $assets->count())
        <div class="pi-pagination">
            <div class="pi-page-info">
                Menampilkan {{ $assets->firstItem() }}–{{ $assets->lastItem() }} dari {{ $assets->total() }} asset
            </div>
            <div class="pi-page-btns">
                @if($assets->onFirstPage())
                    <span class="pi-page-btn" style="opacity:.4;cursor:not-allowed;"><i class="fas fa-chevron-left" style="font-size:.65rem;"></i></span>
                @else
                    <a href="{{ $assets->previousPageUrl() }}" class="pi-page-btn"><i class="fas fa-chevron-left" style="font-size:.65rem;"></i></a>
                @endif
                @foreach($assets->getUrlRange(1, $assets->lastPage()) as $page => $url)
                    <a href="{{ $url }}" class="pi-page-btn {{ $page == $assets->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                @endforeach
                @if($assets->hasMorePages())
                    <a href="{{ $assets->nextPageUrl() }}" class="pi-page-btn"><i class="fas fa-chevron-right" style="font-size:.65rem;"></i></a>
                @else
                    <span class="pi-page-btn" style="opacity:.4;cursor:not-allowed;"><i class="fas fa-chevron-right" style="font-size:.65rem;"></i></span>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@section('script')
<script>
var activeFilter  = 'all';
var activeKategori = '';

function setFilter(filter, el) {
    activeFilter = filter;
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
    filterTable();
}

function filterTable() {
    const q  = (document.getElementById('searchInput').value || '').toLowerCase();
    const kat = (document.getElementById('filterKategori').value || '').toLowerCase();
    document.querySelectorAll('#assetTable tbody tr[data-id]').forEach(tr => {
        const matchSearch   = !q   || tr.dataset.search.includes(q);
        const matchFilter   = activeFilter === 'all' || tr.dataset.status === activeFilter;
        const matchKategori = !kat || tr.dataset.kategori.toLowerCase() === kat;
        tr.style.display = (matchSearch && matchFilter && matchKategori) ? '' : 'none';
    });
}

function toggleCheckAll(el) {
    document.querySelectorAll('.row-check').forEach(cb => cb.checked = el.checked);
}

/* ── Navigasi ke form Surat Jalan (trigger tambah asset) ── */
function klikFromSJ() {
    $.ajax({
        type: 'GET', url: '/Inventory/Asset/SuratJalan',
        dataType: 'JSON',
        beforeSend: () => showBlockUI(),
        complete  : () => hideBlockUI(),
        success(res) {
            if (res.success) {
                $('#tampil').html(res.data.html);
                $('#pi-index-wrap').addClass('d-none');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: res.message });
            }
        },
        error(xhr) {
            Swal.fire({ icon: 'error', title: 'Error', text: xhr?.responseJSON?.message ?? 'Server Error' });
        }
    });
}

/* ── Detail asset ── */
function klikDetail(id) {
    $.ajax({
        type: 'GET', url: '/Inventory/Asset/Detail',
        data: { id: id },
        dataType: 'JSON',
        beforeSend: () => showBlockUI(),
        complete  : () => hideBlockUI(),
        success(res) {
            if (res.success) {
                $('#tampil').html(res.data.html);
                $('#pi-index-wrap').addClass('d-none');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: res.message });
            }
        }
    });
}

/* ── Edit asset ── */
function klikEdit(id) {
    $.ajax({
        type: 'GET', url: '/Inventory/Asset/Edit',
        data: { id: id },
        dataType: 'JSON',
        beforeSend: () => showBlockUI(),
        complete  : () => hideBlockUI(),
        success(res) {
            if (res.success) {
                $('#tampil').html(res.data.html);
                $('#pi-index-wrap').addClass('d-none');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }
    });
}

/* ── Hapus asset ── */
function klikHapus(id) {
    Swal.fire({
        title: 'Hapus Asset?',
        text : 'Data asset tidak dapat dikembalikan.',
        icon : 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ea5455',
        cancelButtonColor : '#a8aaae',
        confirmButtonText : 'Ya, Hapus!',
        cancelButtonText  : 'Batal'
    }).then(result => {
        if (!result.isConfirmed) return;
        $.ajax({
            type: 'POST', url: '/Inventory/Asset/Hapus',
            data: { id: id, _token: '{{ csrf_token() }}' },
            dataType: 'JSON',
            beforeSend: () => showBlockUI(),
            complete  : () => hideBlockUI(),
            success(res) {
                if (res.success) {
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1500, showConfirmButton: false });
                    setTimeout(() => location.reload(), 1600);
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: res.message });
                }
            }
        });
    });
}

function exportAsset() {
    window.location.href = '/Inventory/Asset/Export?filter=' + activeFilter;
}

/* ── Kembali ke list dari form ── */
function klikBack() {
    document.getElementById('tampil').innerHTML = '';
    $('#pi-index-wrap').removeClass('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>
@endsection