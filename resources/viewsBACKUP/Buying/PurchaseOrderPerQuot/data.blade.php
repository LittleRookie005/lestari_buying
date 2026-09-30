<div class="card-body pt-3">
    <div id="tampil">
        <div class="table-responsive text-nowrap">
            <table class="table table-sm" width="100%" id="tabel1">
                <thead class="table-secondary">
                    <tr class="text-center">
                        <th width="5%">No.</th>
                        <th>Ref. No (PI)</th>
                        <th>Ref. Quotation</th>
                        <th>Date</th>
                        <th>Supplier</th>
                        <th>Status Quotation</th>
                        <th>Status PO</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dataQuo as $item)
                    <tr class="text-center">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->CodePI }}</td>
                        <td>{{ $item->CodeQuo }}</td>
                        <td>{{ $item->TransDate }}</td>
                        <td>{{ $item->Remarks ?? '-' }}</td>
                        <td>
                            <span class="badge bg-success">{{ $item->StatusQuotation }}</span>
                        </td>
                        <td>
                            @if($item->StatusPO)
                                <span class="badge {{ $item->StatusPO === 'Sent' ? 'bg-primary' : 'bg-warning text-dark' }}">
                                    {{ $item->StatusPO }}
                                </span>
                            @else
                                <span class="badge bg-secondary">Belum dibuat</span>
                            @endif
                        </td>
                        <td>
                            <button type="button" class="btn btn-success btn-sm"
                                onclick="klikProses('{{ $item->SW }}')">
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