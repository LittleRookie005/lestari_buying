{{-- TOOLBAR --}}
<div class="d-flex align-items-center justify-content-between px-1 py-2 mb-2">
    <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-outline-dark waves-effect btn-sm" onclick="klikBack()">
            <span class="fa-solid fa-arrow-left"></span>&nbsp; Back
        </button>
        <button class="btn btn-primary btn-sm" id="btnUbah" disabled onclick="klikUbah()">
            <span class="fas fa-edit"></span>&nbsp; Edit
        </button>
        <button class="btn btn-warning btn-sm" id="btnSimpan" onclick="klikSimpan()" disabled>
            <span class="fas fa-save"></span>&nbsp; Save
        </button>
    </div>
    <div>
        <button class="btn btn-dark btn-sm" id="btnPosting" onclick="klikPosting()" disabled>
            <span class="fa-regular fa-paper-plane"></span>&nbsp;Submit
        </button>
    </div>
    <input type="hidden" name="action" id="action" value="">
</div>
<div class="row g-2 mb-2">
    <div class="col-12 col-md-3">
        <label class="form-label fw-bold">ID</label>
        <input class="form-control form-control-sm" type="text" id="id_supplier_offer" disabled>
    </div>
    <div class="col-12 col-md-3">
        <label class="form-label fw-bold">TransDate 译文</label>
        <input class="form-control form-control-sm" type="date" id="tanggal" value="">
    </div>
    <div class="col-12 col-md-3">
        <label class="form-label fw-bold">Ref. No 参考号</label>
        <input class="form-control form-control-sm" type="text" id="refno" disabled>
        <input class="form-control form-control-sm" type="hidden" id="id_purchaseinquiry" value="">
    </div>
    <div class="col-12 col-md-3">
        <label class="form-label fw-bold">Status 地位</label>
        <input class="form-control form-control-sm" type="text" id="status" disabled>
    </div>
</div>
<div class="mb-2">
    <label class="form-label fw-bold">Remarks 评论</label>
    <textarea class="form-control form-control-sm" id="catatan" rows="1"></textarea>
</div>    

<hr class="my-2 mx-2" style="height:1px;">

<div class="row">
    <div class="col-md-12">
        <div id="tampil">
            <form id="form1" autocomplete="off" enctype="multipart/form-data">
                <div class="table-responsive text-nowrap">
                    <table class="table table-sm" id="tabel1" disabled>
                        <thead class="table-secondary">
                            <tr style="text-align: center">
                                <th width="3%">NO.</th>
                                <th>Photo <br>请购图片</th>
                                <th>Photo Chinese <br>供应商图片 </th>
                                <th>Product Name <br>英文名称</th>
                                <th>Product Chinese Name <br>中文名称</th>
                                <th>Qty <br>数量</th>
                                <th>UOM <br>单位</th>
                                <th>Currency <br>货币</th>
                                <th>Price <br>单价</th>
                                <th>Supplier <br>供应商</th>
                                <th>Note <br>说明</th>
                                <th>Attachment <br>附件文件</th>
                                <th>Attachment Supplier <br>供应商附件文件</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                @php 
                                    $details = $item->Detail ?? [];
                                    $detailCount = count($details) > 0 ? count($details) : 1; 
                                @endphp
                                
                                @if(count($details) > 0)
                                    @foreach ($details as $di => $detail)
                                    <tr class="baris" data-group="{{ $item->IDM }}-{{ $item->Ordinal }}">
                                        {{-- NO - rowspan --}}
                                        @if($di === 0)
                                        <td class="m-0 p-0 text-center align-middle" rowspan="{{ $detailCount }}" data-col="no">
                                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center no" name="no[]" readonly value="{{ $loop->parent->iteration }}">
                                        </td>

                                        {{-- Photo PI - rowspan --}}
                                        <td class="m-0 p-0 photo-cell text-center align-middle" rowspan="{{ $detailCount }}" data-col="photo">
                                            @if($item->Photo)
                                                <a href="{{ asset('/upload/PurchaseInquiry/Photo/' . $item->Photo) }}" data-lightbox="image-{{ $loop->parent->iteration }}">
                                                    <img src="{{ asset('/upload/PurchaseInquiry/Photo/' . $item->Photo) }}" 
                                                        style="max-width:100px; max-height:100px;"
                                                        onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                                                </a>
                                            @else
                                                <img src="{{ asset('assets/images/no-photos.jpg') }}" style="max-width:100px; max-height:100px;">
                                            @endif
                                            <input type="hidden" name="existing_photo[]" value="{{ $item->Photo ?? '' }}">
                                        </td>
                                        {{-- Photo Chinese - SEKARANG JUGA ROWSPAN --}}
                                        <td class="m-0 p-0 align-middle photo-cell-chinese text-center" rowspan="{{ $detailCount }}"data-col="photo-chinese">
                                            @php 
                                                $chinesePhotos = json_decode($detail->PhotoChinese ?? '[]', true);
                                                if (!is_array($chinesePhotos)) {
                                                    $chinesePhotos = $detail->PhotoChinese ? [$detail->PhotoChinese] : [];
                                                }
                                            @endphp
                                            <div class="d-flex flex-wrap gap-1 p-1 justify-content-center">
                                                @forelse($chinesePhotos as $photo)
                                                    <a href="{{ asset('/upload/SupplierOffer/Photo/' . $photo) }}" 
                                                    data-lightbox="chinese-{{ $loop->parent->iteration }}">
                                                        <img src="{{ asset('/upload/SupplierOffer/Photo/' . $photo) }}" 
                                                            style="width:60px;height:60px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;"
                                                            onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                                                    </a>
                                                @empty
                                                    <img src="{{ asset('assets/images/no-photos.jpg') }}" style="width:60px;height:60px;object-fit:cover;border-radius:4px;">
                                                @endforelse
                                            </div>
                                            <input type="hidden" name="existing_photo_chinese[]" value='{{ $detail->PhotoChinese ?? '' }}'>
                                        </td>                                        
                                        @endif

                                        {{-- Photo Chinese - per detail, bisa banyak foto --}}
                                        {{-- <td class="m-0 p-0 align-middle data-cell-chinese text-center">
                                            @php 
                                                $chinesePhotos = json_decode($detail->PhotoChinese ?? '[]', true);
                                                if (!is_array($chinesePhotos)) {
                                                    $chinesePhotos = $detail->PhotoChinese ? [$detail->PhotoChinese] : [];
                                                }
                                            @endphp
                                            <div class="d-flex flex-wrap gap-1 p-1 justify-content-center">
                                                @forelse($chinesePhotos as $photo)
                                                    <a href="{{ asset('/upload/SupplierOffer/Photo/' . $photo) }}" 
                                                    data-lightbox="chinese-{{ $loop->parent->parent->iteration }}-{{ $di }}">
                                                        <img src="{{ asset('/upload/SupplierOffer/Photo/' . $photo) }}" 
                                                            style="width:60px;height:60px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;"
                                                            onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                                                    </a>
                                                @empty
                                                    <img src="{{ asset('assets/images/no-photos.jpg') }}" style="width:60px;height:60px;object-fit:cover;border-radius:4px;">
                                                @endforelse
                                            </div>
                                            <input type="hidden" name="existing_data_chinese_json[]" value='{{ $detail->PhotoChinese ?? '' }}'>
                                        </td> --}}

                                        {{-- Product Name - rowspan --}}
                                        @if($di === 0)
                                        <td class="m-0 p-0 text-center align-middle" rowspan="{{ $detailCount }}" data-col="product-name">
                                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center product_name" name="product_name[]" value="{{ $item->Product }}" readonly>
                                        </td>

                                        {{-- Product Chinese Name - rowspan --}}
                                        <td class="m-0 p-0 text-center align-middle" rowspan="{{ $detailCount }}" data-col="product-chinese-name">
                                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center prodchinesename" name="prodchinesename[]" value="{{ $item->ProdChinese }}" readonly>
                                        </td>

                                        {{-- Qty - rowspan --}}
                                        <td class="m-0 p-0 text-center align-middle" rowspan="{{ $detailCount }}" data-col="qty">
                                            <input type="number" class="form-control form-control-sm fs-6 w-100 text-center qty" name="qty[]" value="{{ $item->Qty }}" readonly>
                                        </td>

                                        {{-- UOM - rowspan --}}
                                        <td class="m-0 p-0 text-center align-middle" rowspan="{{ $detailCount }}" data-col="uom">
                                            <select class="selectpicker w-100 unit" name="unit[]" data-container="body" data-style="btn-default" disabled>
                                                <option value=""></option>
                                                @foreach ($listuom as $uom)
                                                    <option {{ $item->Unit == $uom->ID ? 'selected' : '' }} value="{{ $uom->ID }}">{{ $uom->SW }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        @endif
                                        {{-- Currency - per detail --}}
                                        <td class="m-0 p-0 text-center align-middle">
                                            <select class="selectpicker w-100 currency" name="currency[]" data-container="body" data-style="btn-default" disabled>
                                                <option value=""></option>
                                                @foreach ($listcurrency as $uom)
                                                    <option {{ $detail->Currency == $uom->ID ? 'selected' : '' }} value="{{ $uom->ID }}">{{ $uom->SW }}</option>
                                                @endforeach
                                            </select>
                                        </td>

                                        {{-- Price - per detail --}}
                                        <td class="m-0 p-0 text-center align-middle">
                                            <input type="number" class="form-control form-control-sm fs-6 w-100 text-center price" name="price[]" value="{{ $detail->Price }}" readonly>
                                        </td>

                                        {{-- Supplier - per detail --}}
                                        <td class="m-0 p-0 text-center align-middle">
                                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center supplier" name="supplier[]" value="{{ $detail->Supplier }}" readonly>
                                        </td>

                                        {{-- Note - per detail --}}
                                        <td class="m-0 p-0 align-middle">
                                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center note" name="note[]" value="{{ $detail->Note }}">
                                        </td>

                                        {{-- Attachment PI - rowspan --}}
                                        @if($di === 0)
                                        <td class="m-0 p-0 align-middle data-cell" rowspan="{{ $detailCount }}" data-col="attachment">
                                            @php $files = json_decode($item->Data ?? '[]', true) ?? []; @endphp
                                            <div class="d-flex flex-wrap gap-1 p-1 justify-content-center">
                                                @if (count($files) > 0)
                                                    @foreach($files as $file)
                                                        @php $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); @endphp
                                                        @if(in_array($ext, ['jpg','jpeg','png','gif','webp']))
                                                            <a href="{{ asset('upload/PurchaseInquiry/Data/' . $file) }}" 
                                                            data-lightbox="att-{{ $loop->parent->parent->iteration }}">
                                                                <img src="{{ asset('upload/PurchaseInquiry/Data/' . $file) }}" 
                                                                    style="width:50px;height:50px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;"
                                                                    onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                                                            </a>
                                                        @else
                                                            <a href="{{ asset('upload/PurchaseInquiry/Data/' . $file) }}" target="_blank" download style="text-decoration:none;">
                                                                <div style="width:50px;height:50px;border:1px solid #dee2e6;border-radius:4px;background:#f8f9fa;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;">
                                                                    @php
                                                                        $icon = match($ext) {
                                                                            'pdf' => 'fa-file-pdf',
                                                                            'doc','docx' => 'fa-file-word',
                                                                            'xls','xlsx' => 'fa-file-excel',
                                                                            'zip','rar' => 'fa-file-zipper',
                                                                            default => 'fa-file'
                                                                        };
                                                                        $color = match($ext) {
                                                                            'pdf' => '#dc3545',
                                                                            'doc','docx' => '#0d6efd',
                                                                            'xls','xlsx' => '#198754',
                                                                            default => '#6c757d'
                                                                        };
                                                                    @endphp
                                                                    <i class="fa-solid {{ $icon }}" style="font-size:18px;color:{{ $color }};"></i>
                                                                    <span style="font-size:8px;color:#6c757d;">{{ strtoupper($ext) }}</span>
                                                                </div>
                                                            </a>
                                                        @endif
                                                    @endforeach                                        
                                                @else
                                                    <input type="text" name="" class="form-control fs-6 w-100 form-control-sm text-center" id="" value="No Data yet" disabled>
                                                @endif
                                            </div>
                                            <input type="hidden" name="existing_data_json[]" value='{{ $item->Data ?? '' }}'>
                                        </td>
                                        @endif

                                        {{-- Attachment Supplier - per detail, bisa banyak file --}}
                                        <td class="m-0 p-0 align-middle data-cell-chinese">
                                            @php $files = json_decode($detail->DataChinese ?? '[]', true) ?? []; @endphp
                                            <div class="d-flex flex-wrap gap-1 p-1 justify-content-center">
                                                @foreach($files as $file)
                                                    @php $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); @endphp
                                                    @if(in_array($ext, ['jpg','jpeg','png','gif','webp']))
                                                        <a href="{{ asset('upload/SupplierOffer/Data/' . $file) }}" 
                                                        data-lightbox="att-{{ $loop->parent->parent->iteration }}-{{ $di }}">
                                                            <img src="{{ asset('upload/SupplierOffer/Data/' . $file) }}" 
                                                                style="width:50px;height:50px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;"
                                                                onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                                                        </a>
                                                    @else
                                                        <a href="{{ asset('upload/SupplierOffer/Data/' . $file) }}" target="_blank" download style="text-decoration:none;">
                                                            <div style="width:50px;height:50px;border:1px solid #dee2e6;border-radius:4px;background:#f8f9fa;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;">
                                                                @php
                                                                    $icon = match($ext) {
                                                                        'pdf' => 'fa-file-pdf',
                                                                        'doc','docx' => 'fa-file-word',
                                                                        'xls','xlsx' => 'fa-file-excel',
                                                                        'zip','rar' => 'fa-file-zipper',
                                                                        default => 'fa-file'
                                                                    };
                                                                    $color = match($ext) {
                                                                        'pdf' => '#dc3545',
                                                                        'doc','docx' => '#0d6efd',
                                                                        'xls','xlsx' => '#198754',
                                                                        default => '#6c757d'
                                                                    };
                                                                @endphp
                                                                <i class="fa-solid {{ $icon }}" style="font-size:18px;color:{{ $color }};"></i>
                                                                <span style="font-size:8px;color:#6c757d;">{{ strtoupper($ext) }}</span>
                                                            </div>
                                                        </a>
                                                    @endif
                                                @endforeach
                                            </div>
                                            <input type="hidden" name="existing_data_chinese_json[]" value='{{ $detail->DataChinese ?? '' }}'>
                                        </td>
                                        <td class="m-0 p-0 d-none">
                                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center linkid" style="color: black;" data-style="border" name="linkid[]" value="{{$item->IDM}}-{{$item->Ordinal}}" id="linkid_{{$loop->iteration}}">
                                        </td> 
                                        <td class="m-0 p-0 text-center align-middle">
                                            <div class="d-flex gap-1 justify-content-center">
                                                <button type="button"
                                                    class="btn btn-sm btn-danger btn-delrow"
                                                    onclick="deleteDetailRow(this)" title="Remove"
                                                    {{ $detailCount <= 1 ? 'disabled' : '' }}>
                                                    <i class="fa-solid fa-minus"></i>
                                                </button>
                                                <button type="button"
                                                    class="btn btn-sm btn-success btn-addrow"
                                                    onclick="addDetailRow(this)"
                                                    data-linkid="{{ $item->IDM }}-{{ $item->Ordinal }}"
                                                    data-product="{{ $item->Product }}"
                                                    data-prodchinese="{{ $item->ProdChinese }}"
                                                    data-qty="{{ $item->Qty }}"
                                                    data-unit="{{ $item->Unit }}"
                                                    title="Add supplier offer"
                                                    {{ $detailCount >= 3 ? 'disabled' : '' }}>
                                                    <i class="fa-solid fa-plus"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach

                                @else
                                {{-- tidak ada detail --}}
                                <tr class="baris" data-group="{{ $item->IDM }}-{{ $item->Ordinal }}">
                                    <td class="m-0 p-0 text-center align-middle" data-col="no">
                                        <input type="text" class="form-control form-control-sm fs-6 w-100 text-center no" name="no[]" readonly value="{{ $loop->iteration }}">
                                    </td>
                                    <td class="m-0 p-0 photo-cell text-center align-middle" data-col="photo">
                                        @if($item->Photo)
                                            <a href="{{ asset('/upload/PurchaseInquiry/Photo/' . $item->Photo) }}" data-lightbox="image-{{ $loop->iteration }}">
                                                <img src="{{ asset('/upload/PurchaseInquiry/Photo/' . $item->Photo) }}" style="max-width:100px;max-height:100px;"
                                                    onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                                            </a>
                                        @else
                                            <img src="{{ asset('assets/images/no-photos.jpg') }}" style="width:60px;height:60px;object-fit:cover;border-radius:4px;">
                                        @endif
                                        <input type="hidden" name="existing_photo[]" value='{{ $item->Photo ?? '' }}'>
                                    </td>
                                    <td class="m-0 p-0 align-middle photo-cell-chinese text-center" data-col="photo-chinese">
                                        <input class="form-control form-control-sm fs-6 w-100 gambarchinese" name="gambarchinese[]" type="file" id="gambarchinese_{{ $loop->iteration }}" accept="image/*" multiple>
                                        {{-- <div class="d-flex flex-wrap gap-1 p-1 justify-content-center">
                                            <img src="{{ asset('assets/images/no-photos.jpg') }}" style="width:60px;height:60px;object-fit:cover;border-radius:4px;">
                                        </div> --}}
                                        <input type="hidden" name="existing_photo_chinese[]" value=''>
                                    </td>
                                    <td class="m-0 p-0 text-center align-middle" data-col="product-name">
                                        <input type="text" class="form-control form-control-sm fs-6 w-100 text-center product_name" name="product_name[]" value="{{ $item->Product }}" readonly>
                                    </td>
                                    <td class="m-0 p-0 text-center align-middle" data-col="product-chinese-name">
                                        <input type="text" class="form-control form-control-sm fs-6 w-100 text-center prodchinesename" name="prodchinesename[]" value="{{ $item->ProdChinese }}">
                                    </td>
                                    <td class="m-0 p-0 text-center align-middle" data-col="qty">
                                        <input type="number" class="form-control form-control-sm fs-6 w-100 text-center qty" name="qty[]" value="{{ $item->Qty }}" readonly>
                                    </td>
                                    <td class="m-0 p-0 text-center align-middle" data-col="uom">
                                        <select class="selectpicker w-100 unit" name="unit[]" data-container="body" data-style="btn-default" disabled>
                                            <option value=""></option>
                                            @foreach ($listuom as $uom)
                                                <option {{ $item->Unit == $uom->ID ? 'selected' : '' }} value="{{ $uom->ID }}">{{ $uom->SW }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    {{-- Currency - per detail --}}
                                    <td class="m-0 p-0 text-center align-middle">
                                        <select class="selectpicker w-100 currency" name="currency[]" data-container="body" data-style="btn-default">
                                            <option value=""></option>
                                            @foreach ($listcurrency as $uom)
                                                <option value="{{ $uom->ID }}">{{ $uom->SW }}</option>
                                            @endforeach
                                        </select>
                                    </td>

                                    {{-- Price - per detail --}}
                                    <td class="m-0 p-0 text-center align-middle">
                                        <input type="number" class="form-control form-control-sm fs-6 w-100 text-center price" name="price[]" value="">
                                    </td>

                                    {{-- Supplier - per detail --}}
                                    <td class="m-0 p-0 text-center align-middle">
                                        <input type="text" class="form-control form-control-sm fs-6 w-100 text-center supplier" name="supplier[]" value="">
                                    </td>

                                    {{-- Note - per detail --}}
                                    <td class="m-0 p-0 align-middle">
                                        <input type="text" class="form-control form-control-sm fs-6 w-100 text-center note" name="note[]" value="">
                                    </td>

                                    {{-- Attachment PI - rowspan --}}
                                    <td class="m-0 p-0 align-middle data-cell" data-col="attachment">
                                        @php $files = json_decode($item->Data ?? '[]', true) ?? []; @endphp
                                        <div class="d-flex flex-wrap gap-1 p-1 justify-content-center">
                                            @if (count($files) > 0)
                                                @foreach($files as $file)
                                                    @php $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); @endphp
                                                    @if(in_array($ext, ['jpg','jpeg','png','gif','webp']))
                                                        <a href="{{ asset('upload/PurchaseInquiry/Data/' . $file) }}" 
                                                        data-lightbox="att-{{ $loop->parent->parent->iteration }}">
                                                            <img src="{{ asset('upload/PurchaseInquiry/Data/' . $file) }}" 
                                                                style="width:50px;height:50px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;"
                                                                onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                                                        </a>
                                                    @else
                                                        <a href="{{ asset('upload/PurchaseInquiry/Data/' . $file) }}" target="_blank" download style="text-decoration:none;">
                                                            <div style="width:50px;height:50px;border:1px solid #dee2e6;border-radius:4px;background:#f8f9fa;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;">
                                                                @php
                                                                    $icon = match($ext) {
                                                                        'pdf' => 'fa-file-pdf',
                                                                        'doc','docx' => 'fa-file-word',
                                                                        'xls','xlsx' => 'fa-file-excel',
                                                                        'zip','rar' => 'fa-file-zipper',
                                                                        default => 'fa-file'
                                                                    };
                                                                    $color = match($ext) {
                                                                        'pdf' => '#dc3545',
                                                                        'doc','docx' => '#0d6efd',
                                                                        'xls','xlsx' => '#198754',
                                                                        default => '#6c757d'
                                                                    };
                                                                @endphp
                                                                <i class="fa-solid {{ $icon }}" style="font-size:18px;color:{{ $color }};"></i>
                                                                <span style="font-size:8px;color:#6c757d;">{{ strtoupper($ext) }}</span>
                                                            </div>
                                                        </a>
                                                    @endif
                                                @endforeach
                                                
                                            @else
                                                <input type="text" name="" class="form-control form-control-sm fs-6 w-100 text-center" id="" value="No Data yet" disabled>
                                            @endif
                                        </div>
                                        <input type="hidden" name="existing_data_json[]" value='{{ $item->Data ?? '' }}'>
                                    </td>

                                    {{-- Attachment Supplier - per detail, bisa banyak file --}}
                                    <td class="m-0 p-0 align-middle data-cell-chinese" style="min-width:120px; text-align:center;">
                                        <input class="form-control form-control-sm fs-6 w-100 data_chinese" name="data_chinese[]" type="file" id="data_chinese" multiple>
                                    </td>
                                    <td class="m-0 p-0 d-none">
                                        <input type="text" class="form-control form-control-sm fs-6 w-100 text-center linkid" style="color: black;" data-style="border" name="linkid[]" value="{{$item->IDM}}-{{$item->Ordinal}}" id="linkid_{{$loop->iteration}}">
                                    </td>
                                    <td class="m-0 p-0 text-center align-middle">
                                        <div class="d-flex gap-1 justify-content-center">
                                            <button type="button"
                                                class="btn btn-sm btn-danger btn-delrow"
                                                onclick="deleteDetailRow(this)" title="Remove"
                                                {{ $detailCount <= 1 ? 'disabled' : '' }}>
                                                <i class="fa-solid fa-minus"></i>
                                            </button>
                                            <button type="button"
                                                class="btn btn-sm btn-success btn-addrow"
                                                onclick="addDetailRow(this)"
                                                data-linkid="{{ $item->IDM }}-{{ $item->Ordinal }}"
                                                data-product="{{ $item->Product }}"
                                                data-prodchinese="{{ $item->ProdChinese }}"
                                                data-qty="{{ $item->Qty }}"
                                                data-unit="{{ $item->Unit }}"
                                                title="Add supplier offer"
                                                {{ $detailCount >= 3 ? 'disabled' : '' }}>
                                                <i class="fa-solid fa-plus"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endif

                            @endforeach
                        </tbody>                   
                    </table>
                </div>
            </form>
        </div>
    </div>
</div> 