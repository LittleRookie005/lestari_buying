<div class="col-lg-12 p-2 order-0">
    <div class="card" style="height: 630px;">
        <div class="card-body">
            <h5>Informasi Estimasi Kebutuhan Batu</h5>

            <div class="card mb-1">
                <ul class="nav nav-pills btn-group" role="group">

                    <li class="nav-item col-1 mx-auto py-1">
                        <button type="button" class="nav-link py-2 active" role="tab" data-bs-toggle="tab"
                            data-bs-target="#getInfoKebutuhanBatu" aria-controls="getInfoKebutuhanBatu" aria-selected="true"
                            onclick="getInfoKebutuhanBatu()"><b>Semua Transaksi</b>
                        </button>
                    </li>

                    <li class="nav-item col-1 mx-auto py-1">
                        <button type="button" class="nav-link py-2" role="tab" data-bs-toggle="tab"
                            data-bs-target="#getInfoKebutuhanBatuHarian" aria-controls="getInfoKebutuhanBatuHarian" aria-selected="false"
                            onclick="getInfoKebutuhanBatuHarian()"><b>Harian</b>
                        </button>
                    </li>

                    <li class="nav-item col-1 mx-auto py-1">
                        <button type="button" class="nav-link py-2" role="tab" data-bs-toggle="tab"
                            data-bs-target="#getInfoKebutuhanBatuBulanan" aria-controls="getInfoKebutuhanBatuBulanan" aria-selected="false"
                            onclick="getInfoKebutuhanBatuBulanan()"><b>Bulanan</b>
                        </button>
                    </li>

                    <li class="nav-item col-1 mx-auto py-1">
                        <button type="button" class="nav-link py-2" role="tab" data-bs-toggle="tab"
                            data-bs-target="#getInfoKebutuhanBatuTahunan" aria-controls="getInfoKebutuhanBatuTahunan" aria-selected="false"
                            onclick="getInfoKebutuhanBatuTahunan()"><b>Tahunan</b>
                        </button>
                    </li>

                    <li class="nav-item col-1 mx-auto py-1">
                        <button type="button" class="nav-link py-2 klik3" role="tab" data-bs-toggle="tab" data-bs-target="#Filter"
                            aria-controls="Filter" aria-selected="false"><b>Filter</b></button>
                    </li>

                    <div class="dropdown-menu dropdown-menu-end animate" id="menuklik" style="display:none">
                        <a class="dropdown-item" id="set_tanggal" onclick="set_tanggal()"><span class="bx bxs-calendar"></span>&nbsp;TANGGAL</a>
                        <a class="dropdown-item" id="set_bulan" onclick="set_bulan()"><span class="bx bxs-calendar-week"></span>&nbsp;BULAN</a>
                        <a class="dropdown-item" id="set_tahun" onclick="set_tahun()"><span class="bx bxs-calendar-event"></span>&nbsp;TAHUN</a>
                    </div>

                    <div class="col-1" style="padding-right: 10px;" id="date1" hidden>
                        <input type="date" value="<?php echo date('Y-m-d'); ?>" class="form-control" id="tanggal1" name="tanggal1">
                    </div>

                    <div class="col-1" style="padding-right: 10px;" id="date2" hidden>
                        <input type="date" value="<?php echo date('Y-m-d'); ?>" class="form-control" id="tanggal2" name="tanggal2">
                    </div>

                    <div class="col-1" style="padding-right: 10px;" id="month" hidden>
                        <input type="month" class="form-control" id="monthPicker" name="monthPicker">
                    </div>

                    <div class="col-1" style="padding-right: 10px;" id="year" hidden>
                        <select class="form-control" id="yearSelect" name="yearSelect">
                            <option value="" disabled>Pilih</option>
                        </select>
                    </div>

                    <div class="col-1" id="btn-tampil" hidden>
                        <button type="button" class="btn btn-primary" id="btn-tampilkan" onclick="getInfoKebutuhanBatuFiltered()">Tampilkan</button>
                    </div>
                </ul>
            </div>

            <div class="tab-content">

                <div class="tab-pane fade active show" id="getInfoKebutuhanBatu" role="tabpanel">
                    <div class="table-responsive text-nowrap">
                        <div id="TableDevExtremeKebutuhanBatu">
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="getInfoKebutuhanBatuHarian" role="tabpanel">
                    <div class="table-responsive text-nowrap">
                        <div id="TableDevExtremeKebutuhanBatuHarian">
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="getInfoKebutuhanBatuBulanan" role="tabpanel">
                    <div class="table-responsive text-nowrap">
                        <div id="TableDevExtremeKebutuhanBatuBulanan">
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="getInfoKebutuhanBatuTahunan" role="tabpanel">
                    <div class="table-responsive text-nowrap">
                        <div id="TableDevExtremeKebutuhanBatuTahunan">
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="Filter" role="tabpanel">
                    <div class="table-responsive text-nowrap">
                        <div id="TableDevExtremeKebutuhanBatuFiltered">
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

<script>
// -------------------- Data Tabel klik menu --------------------
$(".klik3").on('click', function(e) {
    if ($("#menuklik").css('display') == 'block') {
        $(" #menuklik ").hide();
    } else {
        var top = e.pageY - 600;
        var left = e.pageX + 50;

        $("#menuklik").css({
            display: "block",
            top: top,
            left: left
        });
    }
    return false;
});

// --------------------------------------------------------------
const currentYear = new Date().getFullYear();
// Populate the select element with years from 2020 to the current year
const yearSelect = document.getElementById("yearSelect");
for (let year = currentYear; year >= 2020; year--) {
    const option = document.createElement("option");
    option.value = year;
    option.textContent = year;
    yearSelect.appendChild(option);
}
</script>