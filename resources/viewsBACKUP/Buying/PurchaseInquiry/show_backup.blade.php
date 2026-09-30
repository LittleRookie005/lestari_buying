<form id="form1" autocomplete="off" enctype="multipart/form-data">
    <div class="table-responsive text-nowrap">
        <table class="table table-sm" id="tabel1" disabled>
            <thead class="table-secondary">
                <tr style="text-align: center">
                    <th width="5%">NO.</th>
                    <th>Photo</th>
                    <th>Photo Chinese</th>
                    <th>Product Name</th>
                    <th>Product Chinese Name</th>
                    <th>Qty</th>
                    <th>UOM</th>
                    <th>Remarks</th>
                    <th>Attachment</th>
                    <th>Attachment Chinese</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody class="text-center">
                @foreach ($items as $item)
                <tr class="baris" id="baris_{{$loop->iteration}}">
                    <td class="m-0 p-0">
                        <input type="text" class="form-control form-control-sm fs-6 w-100 text-center no" style="color: black;" data-style="border" name="no[]" readonly="" value="{{$loop->iteration}}">
                    </td>
                    <td class="m-0 p-0 photo-cell">
                        @if($item->Photo)
                            <a href="{{ asset('/upload/PurchaseInquiry/Photo/' . $item->Photo) }}" data-lightbox="image-1" data-title="{{ $item->Photo }}">
                                <img src="{{ asset('/upload/PurchaseInquiry/Photo/' . $item->Photo) }}" 
                                     style="max-width: 150px; max-height: 150px;"
                                    onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'; this.parentElement.href='{{ asset('assets/images/no-photos.jpg') }}';">
                            </a>
                        @else
                            <img src="{{ asset('assets/images/no-photos.jpg') }}" style="max-width: 500px; max-height: 200px;">
                        @endif
                        <input type="hidden" name="existing_photo[]" value="{{ $item->Photo ?? '' }}">
                    </td>    
                    <td class="m-0 p-0">
                        @if($item->Photo)
                            <a href="{{ asset('/upload/SupplierOffer/Photo/' . $item->PhotoChinese) }}" data-lightbox="image-1" data-title="{{ $item->PhotoChinese }}">
                                <img src="{{ asset('/upload/SupplierOffer/Photo/' . $item->PhotoChinese) }}" 
                                    style="max-width: 500px; max-height: 200px;"
                                    onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'; this.parentElement.href='{{ asset('assets/images/no-photos.jpg') }}';">
                            </a>
                        @else
                            <img src="{{ asset('assets/images/no-photos.jpg') }}" style="max-width: 500px; max-height: 200px;">
                        @endif
                        <input type="hidden" name="existing_photo[]" value="{{ $item->Photo ?? '' }}">
                    </td>    
                    <td class="m-0 p-0 text-center">
                        <input type="text" class="form-control form-control-sm fs-6 w-100 text-center product_name" style="color: black;" data-style="border" name="product_name[]" id="product_name_{{$loop->iteration}}" value="{{$item->Product}}">
                    </td>
                    <td class="m-0 p-0 text-center">
                        <input type="text" class="form-control form-control-sm fs-6 w-100 text-center product_chinese_name" style="color: black;" data-style="border" name="product_chinese_name[]" id="product_chinese_name_{{$loop->iteration}}" value="{{$item->ProdChinese}}">
                    </td>
                    <td class="m-0 p-0">
                        <input type="number" class="form-control form-control-sm fs-6 w-100 text-center qty" style="color: black;" data-style="border" name="qty[]" value="{{$item->Qty}}" id="qty_{{$loop->iteration}}">
                    </td>
                    <td class="m-0 p-0">
                        <select id="unit_{{$loop->iteration}}" class="selectpicker w-100 unit" name="unit[]" data-container="body" data-style="btn-default" data-live-search="true">
                            <option value=""></option>
                            @foreach ($listuom as $key => $datas)
                                <option {{ $item->Unit == $datas->ID? 'selected' : '' }} value="{{$datas->ID}}">{{ $datas->SW }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td class="m-0 p-0">
                        <input type="text" class="form-control form-control-sm fs-6 w-100 text-center note" style="color: black;" data-style="border" name="note[]" value="{{$item->Note}}" id="note_{{$loop->iteration}}">
                    <td class="m-0 p-0 data-cell" style="min-width: 150px; padding: 4px !important;">
                        @if($item->Data)
                            @php $files = json_decode($item->Data, true) ?? []; @endphp
                            @if(count($files) > 0)
                                <div class="d-flex flex-wrap gap-1 p-1 justify-content-center align-items-center">
                                    @foreach($files as $file)
                                        @php 
                                            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                            $isImage = in_array($ext, ['jpg','jpeg','png','gif','webp','bmp','svg']);
                                            $icon = match($ext) {
                                                'pdf'  => 'fa-file-pdf',
                                                'doc', 'docx' => 'fa-file-word',
                                                'xls', 'xlsx' => 'fa-file-excel',
                                                'zip', 'rar'  => 'fa-file-zipper',
                                                default => 'fa-file'
                                            };
                                            $iconColor = match($ext) {
                                                'pdf'  => '#dc3545',
                                                'doc', 'docx' => '#0d6efd',
                                                'xls', 'xlsx' => '#198754',
                                                'zip', 'rar'  => '#fd7e14',
                                                default => '#6c757d'
                                            };
                                        @endphp

                                        @if($isImage)
                                            <a href="{{ asset('upload/PurchaseInquiry/Data/' . $file) }}" 
                                            data-lightbox="att_{{$loop->parent->iteration}}"
                                            title="{{ $file }}">
                                                <img src="{{ asset('upload/PurchaseInquiry/Data/' . $file) }}"
                                                    style="width:60px; height:60px; object-fit:cover; border-radius:6px; border:1px solid #dee2e6;"
                                                    onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                                            </a>
                                        @else
                                            <a href="{{ asset('upload/PurchaseInquiry/Data/' . $file) }}" 
                                            target="_blank" download
                                            title="{{ $file }}"
                                            style="text-decoration:none;">
                                                <div style="width:60px; height:60px; border:1px solid #dee2e6; border-radius:6px; background:#f8f9fa; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:4px; cursor:pointer;">
                                                    <i class="fa-solid {{ $icon }}" style="font-size:22px; color:{{ $iconColor }};"></i>
                                                    <span style="font-size:9px; color:#6c757d; text-align:center; word-break:break-all; padding:0 2px; line-height:1.2;">{{ strtoupper($ext) }}</span>
                                                </div>
                                            </a>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <input class="form-control form-control-sm fs-6 w-100 data" name="data[]" type="file" id="data_{{$loop->iteration}}" multiple disabled>
                            @endif
                        @else
                            <input class="form-control form-control-sm fs-6 w-100 data" name="data[]" type="file" id="data_{{$loop->iteration}}" multiple disabled>
                        @endif
                    </td>                    
                    <td class="m-0 p-0" style="min-width: 150px; padding: 4px !important;">
                        @if($item->DataChinese)
                            @php $files = json_decode($item->DataChinese, true) ?? []; @endphp
                            @if(count($files) > 0)
                                <div class="d-flex flex-wrap gap-1 p-1 justify-content-center align-items-center">
                                    @foreach($files as $file)
                                        @php 
                                            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                            $isImage = in_array($ext, ['jpg','jpeg','png','gif','webp','bmp','svg']);
                                            $icon = match($ext) {
                                                'pdf'  => 'fa-file-pdf',
                                                'doc', 'docx' => 'fa-file-word',
                                                'xls', 'xlsx' => 'fa-file-excel',
                                                'zip', 'rar'  => 'fa-file-zipper',
                                                default => 'fa-file'
                                            };
                                            $iconColor = match($ext) {
                                                'pdf'  => '#dc3545',
                                                'doc', 'docx' => '#0d6efd',
                                                'xls', 'xlsx' => '#198754',
                                                'zip', 'rar'  => '#fd7e14',
                                                default => '#6c757d'
                                            };
                                        @endphp

                                        @if($isImage)
                                            <a href="{{ asset('upload/SupplierOffer/Data/' . $file) }}" 
                                            data-lightbox="att_{{$loop->parent->iteration}}"
                                            title="{{ $file }}">
                                                <img src="{{ asset('upload/SupplierOffer/Data/' . $file) }}"
                                                    style="width:60px; height:60px; object-fit:cover; border-radius:6px; border:1px solid #dee2e6;"
                                                    onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                                            </a>
                                        @else
                                            <a href="{{ asset('upload/SupplierOffer/Data/' . $file) }}" 
                                            target="_blank" download
                                            title="{{ $file }}"
                                            style="text-decoration:none;">
                                                <div style="width:60px; height:60px; border:1px solid #dee2e6; border-radius:6px; background:#f8f9fa; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:4px; cursor:pointer;">
                                                    <i class="fa-solid {{ $icon }}" style="font-size:22px; color:{{ $iconColor }};"></i>
                                                    <span style="font-size:9px; color:#6c757d; text-align:center; word-break:break-all; padding:0 2px; line-height:1.2;">{{ strtoupper($ext) }}</span>
                                                </div>
                                            </a>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <input class="form-control form-control-sm fs-6 w-100 data_chinese" name="data_chinese[]" type="file" id="data_chinese_{{$loop->iteration}}" multiple disabled>
                            @endif
                        @else
                            <input class="form-control form-control-sm fs-6 w-100 data_chinese" name="data_chinese[]" type="file" id="data_chinese_{{$loop->iteration}}" multiple disabled>
                        @endif
                    </td>                    
                    <td class="m-0 p-0">
                        <button type="button" class="btn btn-danger btn-sm delete">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div id="addRowContainer" class="text-left mt-2">
            <button type="button" class="btn btn-light btn-sm border" onclick="newRow()" disabled id="newrow">
                <i class="fas fa-plus"></i> Add Row
            </button>
        </div>
    </div>
</form>