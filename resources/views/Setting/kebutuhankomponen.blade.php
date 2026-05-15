<div class="col-lg-12 p-2 order-0">
    <div class="card" style="height: 630px;">
        <div class="card-body">
            <h5>Informasi Posisi Stok Komponen Area Campur Bahan</h5>
            <div class="row mb-2">
                <div class="col-11 pe-0">
                    <ul class="nav nav-pills" role="tablist" id="infocb">
                        <li class="nav-item">
                            <button type="button" class="nav-link active" role="tab" id="SumBelumDipesan" onclick="getInfoKebutuhanKomponenAkumulasi()">Akumulasi</button>
                        </li>
                        {{-- <li class="nav-item">
                            <button type="button" class="nav-link" role="tab" id="AlokasiStock" onclick="getAllocated()">Alokasi Stok</button>
                        </li> --}}
                        {{-- <li class="nav-item">
                            <button type="button" class="nav-link" role="tab" id="SudahDipesan" onclick="getInfoKebutuhanKomponen('SudahDipesan')">Sudah Dipesan</button>
                        </li> --}}
                    </ul>
                </div>
            </div>
            <div id="filterTgl" style="display:none;">
                <div class="row">
                    <div class="col-md-3">
                        <input type="date" class="form-control" id="tanggal1">
                    </div>
                    <div class="col-md-3">
                        <input type="date" class="form-control" id="tanggal2">
                    </div>
                    <div class="col-md-3">
                        <button type="button" class="btn btn-primary" id="btn-tampilkan" onclick="getInfoKebutuhanKomponen2('SummaryBelumDipesan')">Tampilkan</button>
                    </div>
                </div>
            </div>
            <div id="infoCB">
                <div class="table-responsive text-nowrap">
                    <div id="TableDevExtremeKebutuhanKomponen">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>