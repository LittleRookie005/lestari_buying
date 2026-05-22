<?php $title = 'Purchase Order'; ?>
@extends('layouts.app')
@section('title', $title)

@section('Dashboard')
    <h2 class="m-0">{{ $title }}</h2>
    <ol class="breadcrumb sm-2">
        <li class="breadcrumb-item"><a href="/">Home</a></li>
        <li class="breadcrumb-item">Buying</li>
        <li class="breadcrumb-item active">{{ $title }}</li>
    </ol>
@endsection

@section('css')
<style>
    #tabel1 th, #tabel1 td {
        white-space: nowrap;
        color: black;
    }
</style>
@endsection

@section('container')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            @include('Buying.PurchaseOrder.data')
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
function klikProses(id_purchaseinquiry) {
    $.ajax({
        type: 'GET', url: '/Buying/PurchaseOrder/show',
        data: { id_purchaseinquiry },
        dataType: 'JSON',
        beforeSend: () => showBlockUI(),
        complete:   () => hideBlockUI(),
        success(data) { $('#tampil').html(data.data.html); },
        error(xhr) {
            Swal.fire({ icon:'error', title:'Oops...', text: xhr?.responseJSON?.message ?? 'Server Error' });
        }
    });
}
function klikBack() { location.reload(); }
</script>
@endsection