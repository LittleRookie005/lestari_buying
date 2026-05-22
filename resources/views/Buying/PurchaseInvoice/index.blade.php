<?php $title = 'Purchase Invoice 采购发票'; ?>
@extends('layouts.app')
@section('title', $title)

@section('Dashboard')
    <h2 class="m-0">{{ $title }}</h2>
    <ol class="breadcrumb sm-2">
        <li class="breadcrumb-item"><a href="/">Home</a></li>
        <li class="breadcrumb-item">Buying 采购</li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('css')
<style>
    /* ── Variables ── */
    :root {
        --pi-purple: #7367f0; --pi-purple-l: #ebe9fd; --pi-purple-d: #5e50ee;
        --pi-success: #28c76f; --pi-warning: #ff9f43;
        --pi-border: #dbdade; --pi-text: #2c2738; --pi-muted: #a8aaae;
        --pi-bg: #f8f7fa; --pi-radius: 8px;
    }

    /* ── Page ── */
    .pi-index-wrap { padding: 1.25rem; }

    /* ── Toolbar ── */
    .pi-toolbar {
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: .75rem; margin-bottom: 1rem;
    }
    .pi-toolbar-left  { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }
    .pi-toolbar-right { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; }

    /* ── Filter tabs ── */
    .filter-tabs { display: flex; gap: 4px; margin-bottom: 1rem; flex-wrap: wrap; }
    .filter-tab {
        padding: .3rem .875rem; border-radius: 20px; font-size: .78rem;
        font-weight: 500; cursor: pointer; border: 1px solid var(--pi-border);
        background: #fff; color: var(--pi-muted); transition: all .15s;
    }
    .filter-tab.active { background: var(--pi-purple); color: #fff; border-color: var(--pi-purple); }
    .filter-tab:hover:not(.active) { border-color: var(--pi-purple); color: var(--pi-purple); }

    /* ── Table card ── */
    .pi-table-card {
        background: #fff; border: 1px solid var(--pi-border);
        border-radius: 10px; overflow: hidden;
    }
    .pi-table-card table { width: 100%; border-collapse: collapse; font-size: .8125rem; }
    .pi-table-card thead tr { background: var(--pi-bg); border-bottom: 2px solid var(--pi-border); }
    .pi-table-card thead th {
        padding: .5rem .875rem; font-size: .675rem; font-weight: 700;
        color: var(--pi-muted); text-transform: uppercase; letter-spacing: .5px;
        white-space: nowrap;
    }
    .pi-table-card tbody tr { border-bottom: 1px solid var(--pi-border); transition: background .1s; }
    .pi-table-card tbody tr:last-child { border-bottom: none; }
    .pi-table-card tbody tr:hover { background: #faf9ff; }
    .pi-table-card tbody td { padding: .625rem .875rem; vertical-align: middle; color: var(--pi-text); }

    /* ── Badges ── */
    .badge-pi-draft   { background: #fff0e0; color: #854f0b; padding: 2px 10px; border-radius: 20px; font-size: .72rem; font-weight: 600; }
    .badge-pi-sent    { background: #dbeafe; color: #1e40af; padding: 2px 10px; border-radius: 20px; font-size: .72rem; font-weight: 600; }
    .badge-pi-paid    { background: #d1fae5; color: #065f46; padding: 2px 10px; border-radius: 20px; font-size: .72rem; font-weight: 600; }
    .badge-pi-partial { background: #fef3c7; color: #92400e; padding: 2px 10px; border-radius: 20px; font-size: .72rem; font-weight: 600; }
    .badge-pi-unpaid  { background: #fee2e2; color: #991b1b; padding: 2px 10px; border-radius: 20px; font-size: .72rem; font-weight: 600; }

    /* ── Pills ── */
    .sup-pill { font-size: .8rem; font-weight: 600; color: var(--pi-text); }
    .item-count { background: var(--pi-purple-l); color: var(--pi-purple-d); padding: 2px 8px; border-radius: 20px; font-size: .72rem; font-weight: 600; }
    .pi-chip { font-size: .72rem; color: #1e40af; background: #dbeafe; padding: 2px 8px; border-radius: 4px; font-weight: 600; }
    .total-val { font-weight: 700; color: var(--pi-purple-d); font-size: .82rem; }

    /* ── Payment badge ── */
    .pay-badge { padding: 2px 10px; border-radius: 20px; font-size: .72rem; font-weight: 600; }

    /* ── Buttons ── */
    .btn-pi {
        display: inline-flex; align-items: center; gap: .375rem;
        padding: .4rem .875rem; border-radius: 6px; font-size: .8125rem;
        font-weight: 600; cursor: pointer; border: none; white-space: nowrap;
        transition: background .15s, box-shadow .15s;
    }
    .btn-pi-primary { background: var(--pi-purple); color: #fff; }
    .btn-pi-primary:hover { background: var(--pi-purple-d); box-shadow: 0 4px 12px rgba(115,103,240,.35); }
    .btn-pi-out {
        background: transparent; color: var(--pi-muted); border: 1px solid var(--pi-border);
        border-radius: 6px; padding: .4rem .875rem; font-size: .8125rem; font-weight: 500;
        cursor: pointer; display: inline-flex; align-items: center; gap: .375rem;
    }
    .btn-pi-out:hover { border-color: var(--pi-purple); color: var(--pi-purple); }

    /* ── Search ── */
    .pi-search {
        padding: .3rem .75rem; border: 1px solid var(--pi-border); border-radius: 6px;
        font-size: .8rem; color: var(--pi-text); width: 220px;
    }
    .pi-search:focus { outline: none; border-color: var(--pi-purple); }

    /* ── Empty state ── */
    .empty-state { text-align: center; padding: 3rem 1rem; color: var(--pi-muted); }
    .empty-state i { font-size: 2.5rem; display: block; margin-bottom: .75rem; }

    @media (max-width: 640px) {
        .pi-index-wrap { padding: .875rem; }
        .pi-search { width: 140px; }
        .pi-toolbar { flex-direction: column; align-items: flex-start; }
    }
</style>
@endsection

@section('container')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            @include('Buying.PurchaseInvoice.data')
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
// ── State ────────────────────────────────────────────────────
let currentFilter = 'all';

// ── Filter tabs ───────────────────────────────────────────────
function setFilter(f, tab) {
    currentFilter = f;
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    filterTable();
}

// ── Search + filter ───────────────────────────────────────────
function filterTable() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('#piTable tbody tr[data-id]').forEach(row => {
        const matchSearch = !q || row.dataset.search.includes(q);
        const status      = row.dataset.status;
        const payment     = row.dataset.payment;
        const matchFilter = currentFilter === 'all'
            || (currentFilter === 'draft'   && status  === 'draft')
            || (currentFilter === 'sent'    && status  === 'sent')
            || (currentFilter === 'paid'    && payment === 'paid')
            || (currentFilter === 'unpaid'  && payment === 'unpaid')
            || (currentFilter === 'partial' && payment === 'partial');
        row.style.display = matchSearch && matchFilter ? '' : 'none';
    });
}

// ── Add: open empty PI form 新建采购发票 ──────────────────────
function klikAddPI() {
    $.ajax({
        type: 'GET', url: '/Buying/PurchaseInvoice/create',
        dataType: 'JSON',
        beforeSend: () => showBlockUI(),
        complete  : () => hideBlockUI(),
        success(res) {
            if (res.success) {
                $('#tampil').html(res.data.html);
                $('.pi-index-wrap').addClass('d-none');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                Swal.fire({ icon:'error', title:'Error 错误', text: res.message });
            }
        },
        error(xhr) {
            Swal.fire({ icon:'error', title:'Error 错误', text: xhr?.responseJSON?.message ?? 'Server Error 服务器错误' });
        }
    });
}

// ── Process: open existing PI form 处理发票 ───────────────────
function klikProses(id_inv) {
    $.ajax({
        type: 'GET', url: '/Buying/PurchaseInvoice/show',
        data: { id_inv: id_inv },
        dataType: 'JSON',
        beforeSend: () => showBlockUI(),
        complete  : () => hideBlockUI(),
        success(res) {
            if (res.success) {
                $('#tampil').html(res.data.html);
                $('.pi-index-wrap').addClass('d-none');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                Swal.fire({ icon:'error', title:'Error 错误', text: res.message });
            }
        },
        error(xhr) {
            Swal.fire({ icon:'error', title:'Error 错误', text: xhr?.responseJSON?.message ?? 'Server Error 服务器错误' });
        }
    });
}

function klikBack() {
    document.getElementById('tampil').innerHTML = '';
    $('.pi-index-wrap').removeClass('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>
@endsection