{{-- DATA BLADE QUOTATION --}}

{{-- <div class="card-body pt-3">
    <div class="row">
        <div class="col-md-12">
            <div id="tampil">
                <div class="table-responsive text-nowrap">
                    <table class="table table-sm" id="tabel2" width="100%">
                        <thead class="table-secondary">
                            <tr style="text-align: center">
                                <th width="5%">NO.</th>
                                <th>Ref. No</th>
                                <th>Date Purchase Information</th>
                                <th>Remarks Purchase Information</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dataRFI as $item)
                            <tr class="text-center baris" id="baris_{{$loop->iteration}}">
                                <td class="m-0 p-0">
                                    <input type="text" class="form-control form-control-sm fs-6 w-100 text-center no" style="color: black;" data-style="border" name="no[]" readonly="" value="{{$loop->iteration}}">
                                </td>
                                <td class="m-0 p-0 text-center">
                                    <input type="text" class="form-control form-control-sm fs-6 w-100 refno" style="color: black;" data-style="border" name="refno[]" id="refno_{{$loop->iteration}}" value="{{$item->Code}}" readonly>
                                    <input type="hidden" name="id_purcahseinquiry[]" id="id_purcahseinquiry_{{$loop->iteration}}" value="{{ $item->SW }}">
                                </td>
                                <td class="m-0 p-0">
                                    <input type="text" class="form-control form-control-sm fs-6 w-100 text-center tanggal" style="color: black;" data-style="border" name="tanggal[]" value="{{$item->TransDate}}" id="tanggal_{{$loop->iteration}}" readonly>
                                </td>                  
                                <td class="m-0 p-0">
                                    <input type="text" class="form-control form-control-sm fs-6 w-100 text-center remarks" style="color: black;" data-style="border" name="remarks[]" value="{{$item->Remarks}}" id="remarks_{{$loop->iteration}}" readonly>
                                </td>                  
                                <td class="m-0 p-0">
                                    <input type="text" class="form-control form-control-sm fs-6 w-100 text-center status" style="color: black;" data-style="border" name="status[]" value="{{$item->Status}}" id="status_{{$loop->iteration}}" readonly>
                                </td>                  
                                <td class="m-0 p-0">
                                    <button type="button" class="btn btn-success btn-sm proses" onclick="klikProses({{ $item->SW }})">
                                        <i class="fa-solid fa-right-long"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach                                
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div> 
</div>
<head>
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
          display: none;
        }
    </style>
</head> --}}

<div class="card-body pt-3">
    <div class="row">
        <div class="col-md-12">
            <div id="tampil">
            </div>
        </div>
    </div> 
</div>
<head>
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
          display: none;
        }
    </style>
</head>