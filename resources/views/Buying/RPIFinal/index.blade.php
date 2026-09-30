{{-- index.blade.php — RPI Final --}}
<?php 
    // $title = 'Purchase Information Final'; 
    $title = __('labels.purchase_information_final');
?>
@extends('layouts.app')
@section('title', $title)

@section('Dashboard')
    <h2 class="m-0">{{ $title }}</h2>
    <ol class="breadcrumb sm-2">
        <li class="breadcrumb-item"><a href="/">{{ __('labels.home') }}</a></li>
        <li class="breadcrumb-item">{{ __('labels.buying') }}</li>
        {{-- <li class="breadcrumb-item"><a href="/">Home</a></li>
        <li class="breadcrumb-item">Buying</li> --}}
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('css')
<style>
    .bootstrap-select .dropdown-menu { z-index: 2055 !important; min-width: 0 !important; }
    .bootstrap-select.show .dropdown-menu { width: 100% !important; max-width: 100% !important; }
    .bootstrap-select .dropdown-toggle {
        height: calc(1.5em + 0.5rem + 2px) !important;
        padding: 0.25rem 0.5rem !important;
        font-size: 0.875rem !important;
        line-height: 1.5 !important;
        border-radius: 0.2rem !important;
    }
    .bootstrap-select .bs-searchbox input { pointer-events: auto !important; }
    .table-responsive { overflow-x: auto !important; }

    #tabel1 th, #tabel1 td { white-space: nowrap; color: #2c2738; }

    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button { display: none; }

    :root {
        --p: #6366f1;
        --p-d: #4f46e5;
        --p-l: #eff6ff;
        --p-xl: #dbeafe;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --border: #e5e7eb;
        --text: #111827;
        --muted: #9ca3af;
        --bg: #f9fafb;
        --card: #ffffff;
        --radius: 12px;
        --shadow: 0 1px 3px rgba(0,0,0,.08), 0 1px 2px rgba(0,0,0,.04);
    }

    #cardIndex { border: none; border-radius: var(--radius); box-shadow: var(--shadow); }
    .so-wrap { padding: 1.5rem; }

    .so-toolbar {
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: .75rem; margin-bottom: 1rem;
    }
    .so-left, .so-right { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }

    .so-search-wrap {
        display: flex; align-items: center; gap: .5rem;
        background: var(--card); border: 1px solid var(--border);
        border-radius: 8px; padding: .3rem .75rem; box-shadow: var(--shadow);
    }
    .so-search-wrap i { color: var(--muted); font-size: .85rem; }
    .so-search {
        border: none; outline: none; font-size: .8125rem;
        color: var(--text); background: transparent; width: 220px;
    }

    .filter-tabs { display: flex; gap: 4px; margin-bottom: 1.25rem; }
    .filter-tab {
        padding: .28rem .875rem; border-radius: 20px; font-size: .75rem;
        font-weight: 600; cursor: pointer; border: 1.5px solid var(--border);
        background: var(--card); color: var(--muted); transition: all .15s;
    }
    .filter-tab.active { background: var(--p); color: #fff; border-color: var(--p); }
    .filter-tab:hover:not(.active) { border-color: var(--p); color: var(--p); }

    .so-table-wrap {
        background: var(--card); border: 1px solid var(--border);
        border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow);
    }
    .so-table-wrap table { width: 100%; border-collapse: collapse; font-size: .8125rem; }
    .so-table-wrap thead tr { background: var(--bg); border-bottom: 1px solid var(--border); }
    .so-table-wrap thead th {
        padding: .625rem 1rem; font-size: .65rem; font-weight: 700;
        color: var(--muted); text-transform: uppercase; letter-spacing: .6px; white-space: nowrap;
    }
    .so-table-wrap tbody tr {
        border-bottom: 1px solid var(--border); transition: background .1s; cursor: pointer;
    }
    .so-table-wrap tbody tr:last-child { border-bottom: none; }
    .so-table-wrap tbody tr:hover { background: var(--p-l); }
    .so-table-wrap tbody td { padding: .75rem 1rem; vertical-align: middle; color: var(--text); }

    .badge-null     { background: #f3f4f6; color: #6b7280; padding: 3px 10px; border-radius: 20px; font-size: .7rem; font-weight: 700; }
    .badge-draft    { background: #fef3c7; color: #92400e; padding: 3px 10px; border-radius: 20px; font-size: .7rem; font-weight: 700; }
    .badge-final    { background: #d1fae5; color: #065f46; padding: 3px 10px; border-radius: 20px; font-size: .7rem; font-weight: 700; }

    .so-code { font-size: .72rem; color: var(--p-d); background: var(--p-xl); padding: 2px 9px; border-radius: 5px; font-weight: 700; }
    .so-remarks-text { font-size: .78rem; color: var(--muted); max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .so-date { font-size: .78rem; color: var(--muted); }

    .btn-proses {
        display: inline-flex; align-items: center; gap: .3rem;
        background: #6366f1; border: 1.5px solid var(--border);
        border-radius: 7px; padding: .25rem .65rem;
        font-size: .73rem; font-weight: 600; color: white;
        cursor: pointer; transition: all .15s;
    }
    .btn-proses:hover { border-color: var(--p); color: var(--p); background: var(--p-l); }

    .empty-state { text-align: center; padding: 4rem 1rem; color: var(--muted); }
    .empty-state .empty-icon { font-size: 3rem; margin-bottom: 1rem; opacity: .4; }
    .empty-state p { font-size: .875rem; }

    #cardForm { border: none; border-radius: var(--radius); box-shadow: var(--shadow); }

    .po-ph { display:flex;align-items:center;justify-content:space-between;padding:.625rem 1.25rem;background:#fff;border-bottom:1px solid #dbdade;flex-wrap:wrap;gap:.5rem; }
    .po-ph-left { display:flex;align-items:center;gap:.5rem;flex-wrap:wrap; }

    @media (max-width:640px) {
        .so-wrap { padding: 1rem; }
    }

    /* ── Assign To (gaya ERPNext) — sama dengan PI/SO (tanpa remove/reopen & tanpa assign-by) ── */
    .assign-bar { display: flex; align-items: center; gap: .4rem; padding: 0 .25rem; }
    .assign-inline-icon { color: #9ca3af; font-size: .85rem; }
    .assign-avatars { display: inline-flex; align-items: center; cursor: pointer; }
    .assign-avatars:empty::after { content: attr(data-empty); font-size: .78rem; color: #9ca3af; font-style: italic; }
    .assign-avatar {
        width: 30px; height: 30px; border-radius: 50%; margin-left: -8px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: .7rem; font-weight: 700; color: #fff; text-transform: uppercase;
        border: 2px solid #fff; box-shadow: 0 0 0 1px rgba(0,0,0,.06);
    }
    .assign-avatar:first-child { margin-left: 0; }
    .assign-add-btn {
        width: 30px; height: 30px; border-radius: 50%;
        border: 1.5px dashed #e5e7eb; background: #fff; color: #9ca3af;
        display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: .75rem; transition: all .15s;
    }
    .assign-add-btn:hover { border-color: #6366f1; color: #6366f1; background: #eef2ff; }

    .assign-modal-overlay { position: fixed; inset: 0; z-index: 20000; background: rgba(17,24,39,.55); display: flex; align-items: center; justify-content: center; padding: 1rem; }
    .swal2-container { z-index: 30000 !important; }
    .assign-modal { background: #fff; width: 100%; max-width: 420px; border-radius: 12px; box-shadow: 0 20px 50px rgba(0,0,0,.3); overflow: hidden; animation: assignPop .15s ease; }
    @keyframes assignPop { from { transform: scale(.96); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    .assign-modal-head { display: flex; align-items: center; justify-content: space-between; padding: .85rem 1.1rem; border-bottom: 1px solid #e5e7eb; font-size: .95rem; font-weight: 700; color: #111827; }
    .assign-modal-close { border: none; background: transparent; color: #9ca3af; cursor: pointer; font-size: 1rem; }
    .assign-modal-close:hover { color: #111827; }
    .assign-modal-body { padding: 1.1rem; }
    .assign-modal-label { font-size: .72rem; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: .5px; margin-bottom: .35rem; display: block; }
    .assign-input-row { display: flex; gap: .5rem; }
    .assign-input { flex: 1; padding: .5rem .75rem; border: 1.5px solid #e5e7eb; border-radius: 8px; font-size: .85rem; color: #111827; }
    .assign-input:focus { outline: none; border-color: #6366f1; }
    .assign-input-add { padding: .5rem 1rem; border: none; border-radius: 8px; background: #6366f1; color: #fff; font-weight: 600; font-size: .82rem; cursor: pointer; }
    .assign-input-add:hover { background: #4f46e5; }
    .assign-input-add:disabled { opacity: .6; cursor: progress; }
    .assign-modal-note { display: flex; align-items: center; gap: .4rem; font-size: .73rem; color: #9ca3af; margin: .55rem 0 .25rem; }
    .assign-modal-note i { color: #6366f1; }
    .assign-list { margin-top: .5rem; max-height: 260px; overflow-y: auto; }
    .assign-row { display: flex; align-items: center; gap: .6rem; padding: .55rem .25rem; border-top: 1px solid #e5e7eb; }
    .assign-row:first-child { border-top: none; }
    .assign-row .assign-avatar { margin-left: 0; width: 32px; height: 32px; }
    .assign-row-info { flex: 1; min-width: 0; }
    .assign-row-email { font-size: .82rem; font-weight: 600; color: #111827; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .assign-empty { text-align: center; color: #9ca3af; font-size: .8rem; padding: 1rem 0; font-style: italic; }
    .assign-mail-badge { font-size: .85rem; }
    .assign-mail-badge.sent   { color: #10b981; }
    .assign-mail-badge.failed { color: #ef4444; }
    .assign-mail-badge.none   { color: #9ca3af; }
</style>
@endsection

@section('container')
<div class="row">
    <div class="col-md-12">

        {{-- LAYER 1 : Index --}}
        <div class="card" id="cardIndex">
            <div class="so-wrap">
                <div class="so-toolbar">
                    <div class="so-left">
                        <div class="so-search-wrap">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            {{-- <input type="text" class="so-search" id="searchInput" placeholder="Find ref no, remarks..." oninput="filterTable()"> --}}
                            <input type="text" class="so-search" id="searchInput" placeholder="{{ __('labels.ph_find_ref') }}" oninput="filterTable()">
                        </div>
                    </div>
                </div>

                <div class="filter-tabs">
                    <div class="filter-tab active" onclick="setFilter('all',this)">{{ __('labels.all') }}</div>
                    <div class="filter-tab" onclick="setFilter('new',this)">{{ __('labels.badge_not_created') }}</div>
                    <div class="filter-tab" onclick="setFilter('draft',this)">{{ __('labels.badge_draft') }}</div>
                    <div class="filter-tab" onclick="setFilter('submitted',this)">{{ __('labels.badge_submitted') }}</div>
                </div>
                {{-- <div class="filter-tabs">
                    <div class="filter-tab active" onclick="setFilter('all',this)">All</div>
                    <div class="filter-tab" onclick="setFilter('new',this)">Not Created</div>
                    <div class="filter-tab" onclick="setFilter('draft',this)">Draft</div>
                    <div class="filter-tab" onclick="setFilter('submitted',this)">Submitted</div>
                </div> --}}

                <div class="so-table-wrap">
                    <div class="table-responsive">
                        <table id="soTable">
                            <thead>
                                <tr>
                                    <th>{{ __('labels.no') }}</th>
                                    <th>{{ __('labels.ref_no') }}</th>
                                    <th>{{ __('labels.transdate_rpi') }}</th>
                                    <th>{{ __('labels.transdate_rpi_final') }}</th>
                                    <th>{{ __('labels.remarks') }}</th>
                                    <th style="text-align:center;">{{ __('labels.status') }}</th>
                                    <th style="text-align:center;">{{ __('labels.action') }}</th>
                                </tr>
                                {{-- <tr>
                                    <th>No.</th>
                                    <th>Ref. No</th>
                                    <th>TransDate RPI</th>
                                    <th>TransDate RPI Final</th>
                                    <th>Remarks</th>
                                    <th style="text-align:center;">Status</th>
                                    <th style="text-align:center;">Action</th>
                                </tr> --}}
                            </thead>
                            <tbody>
                                @forelse($dataRFI as $item)
                                @php $sts = strtolower($item->Status ?? 'new'); @endphp
                                <tr data-sw="{{ $item->SW }}"
                                    data-status="{{ $sts === '' || $sts === 'null' ? 'new' : $sts }}"
                                    data-search="{{ strtolower($item->Code.' '.($item->Remarks??'').' '.($item->SW??'')) }}" onclick="klikProses('{{ $item->idSO }}')">
                                    <td style="color:var(--muted);font-size:.75rem;font-weight:600;">{{ $loop->iteration }}</td>
                                    <td><span class="so-code">{{ $item->Code }}</span></td>
                                    <td><span class="so-date">{{ $item->TransDate ? date('d M Y', strtotime($item->TransDate)) : '-' }}</span></td>
                                    <td><span class="so-date">{{ $item->TransDateFinal ? date('d M Y', strtotime($item->TransDateFinal)) : '-' }}</span></td>
                                    <td><div class="so-remarks-text" title="{{ $item->Remarks }}">{{ $item->Remarks ?: '-' }}</div></td>
                                    <td style="text-align:center;">
                                        @if($sts === 'submitted')<span class="badge-final">{{ __('labels.badge_submitted') }}</span>
                                        @elseif($sts === 'draft')<span class="badge-draft">{{ __('labels.badge_draft') }}</span>
                                        @elseif($sts === 'new')<span class="badge-null">{{ __('labels.badge_not_created') }}</span>
                                        @elseif($sts === 'closed')<span class="badge-final">{{ __('labels.badge_closed') }}</span>
                                        @elseif($sts === 'on rfq')<span class="badge-final">{{ __('labels.on_rfq') }}</span>
                                        @else<span class="badge-draft">{{ $item->Status }}</span>
                                        @endif
                                        {{-- @if($sts === 'submitted')<span class="badge-final">Submitted</span>
                                        @elseif($sts === 'draft')<span class="badge-draft">Draft</span>
                                        @elseif($sts === 'new')<span class="badge-null">Not Created</span>
                                        @else<span class="badge-draft">{{ $item->Status }}</span>
                                        @endif --}}
                                    </td>
                                    <td style="text-align:center;">
                                        <button class="btn-proses" onclick="klikProses('{{ $item->idSO }}')">
                                            {{-- <i class="fa-solid fa-arrow-right fa-xs"></i> Detail --}}
                                            <i class="fa-solid fa-arrow-right fa-xs"></i> {{ __('labels.detail') }}
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="7">
                                    <div class="empty-state">
                                        <div class="empty-icon"><i class="fa-solid fa-clipboard-check"></i></div>
                                        <p>No Purchase Request Information is available for RPI Final.</p>
                                    </div>
                                </td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- LAYER 2 : Form --}}
        <div class="card d-none" id="cardForm">
            @include('Buying.RPIFinal.data')
        </div>

    </div>
</div>
@endsection

@section('script')
<script>

let currentFilter = 'all';

function setFilter(f, tab) {
    currentFilter = f;
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    filterTable();
}

function filterTable() {
    const q = (document.getElementById('searchInput')?.value ?? '').toLowerCase();
    document.querySelectorAll('#soTable tbody tr[data-sw]').forEach(row => {
        // const matchSearch = !q || row.dataset.search.includes(q);
        // const status = row.dataset.status;

        // let matchFilter = false;
        // if (currentFilter === 'all') {
        //     matchFilter = true;
        // } else if (currentFilter === 'new') {
        //     matchFilter = (status === 'new' || status === '' || status === 'null');
        // } else if (currentFilter === 'draft') {
        //     matchFilter = (status === 'draft');
        // } else if (currentFilter === 'submitted') {
        //     matchFilter = (status === 'submitted');
        // }

        // row.style.display = (matchSearch && matchFilter) ? '' : 'none';

        const matchSearch = !q || row.dataset.search.includes(q);
        // const matchFilter = currentFilter === 'all' || row.dataset.status === currentFilter;
        const status = row.dataset.status;
 
        let matchFilter = false;
        if (currentFilter === 'all') {
            matchFilter = true;
        } else if (currentFilter === 'new') {
            matchFilter = (status === 'new' || status === '' || status === 'null');
        } else if (currentFilter === 'draft') {
            matchFilter = (status === 'draft');
        } else if (currentFilter === 'rejected') {
            matchFilter = (status === 'rejected');
        } else if (currentFilter === 'submitted') {
            // Sent = everything except new, draft, rejected
            matchFilter = (status !== 'new' && status !== '' && status !== 'null' && status !== 'draft' && status !== 'rejected');
        }

        row.style.display = (matchSearch && matchFilter) ? '' : 'none';        
    });
}

function showForm() {
    $('#cardIndex').addClass('d-none');
    $('#cardForm').removeClass('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function showIndex() {
    $('#cardForm').addClass('d-none');
    $('#cardIndex').removeClass('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function klikBack() {
    ['btnSimpan','btnUbah','btnPosting','btnCetak'].forEach(id => {
        document.getElementById(id)?.classList.add('d-none');
    });
    $('#refno').val('');
    $('#tanggal').val('');
    $('#catatan').val('');
    $('#status').val('');
    $('#id_purchaseinquiry').val('');
    $('#tampil').html('');
    $('#action').val('');
    showIndex();
}

// Partial offer: 1 RPI Final per Supplier Offer → dibuka berdasarkan ID SO
function klikProses(id_supplier_offer) {
    showForm();

    ['btnSimpan','btnUbah','btnPosting','btnCetak'].forEach(id => {
        document.getElementById(id)?.classList.add('d-none');
    });

    $.ajax({
        type: 'GET',
        url: "/Buying/RPIFinal/show",
        data: { id_supplier_offer },
        dataType: 'JSON',
        beforeSend: () => showBlockUI(),
        complete: () => hideBlockUI(),
        success: function(data) {
            $('#tampil').html(data.data.html);
            $('#refno').val(data.data.header.Code ?? '');
            $('#id_purchaseinquiry').val(data.data.header.SW ?? '');

            let status = data.data.header.Status;

            if (status === null || status === '' || status === undefined) {
                $('#action').val('simpan');
                let today = new Date();
                $('#tanggal').val(`${today.getFullYear()}-${String(today.getMonth()+1).padStart(2,'0')}-${String(today.getDate()).padStart(2,'0')}`);
                $('#tanggal').prop('disabled', false);
                $('#catatan').prop('disabled', false);
                $('#catatan').val('');
                $('#status').val('');

                document.getElementById('btnPosting')?.classList.remove('d-none');
            } else {
                $('#status').val(status);
                $('#catatan').val(data.data.header.Remarks ?? '');
                $('#tanggal').val(data.data.header.TransDate ?? '');
                $('#tanggal').prop('disabled', true);
                $('#catatan').prop('disabled', true);

                document.getElementById('btnCetak')?.classList.remove('d-none');
            }

            $('.unit, .currency').each(function() {
                $(this).closest('.bootstrap-select').find('.dropdown-toggle').css({
                    'color': 'black', 'opacity': '1', 'background-color': 'white', '-webkit-text-fill-color': 'black'
                });
            });
        },
        error: function(xhr) {
            // Swal.fire({ icon: 'error', title: 'Oops...', text: xhr?.responseJSON?.message ?? 'Server Error' });
            Swal.fire({ icon: 'error', title: lang.oops, text: xhr?.responseJSON?.message ?? lang.server_error });
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    // ?open_id=<SO ID> atau ?open=<PI SW> (legacy) — server sudah me-resolve ke ID SO
    var openId = @json($openId ?? null);
    if (openId) klikProses(openId);
});

</script>
@endsection