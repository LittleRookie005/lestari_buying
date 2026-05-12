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
                                <th width="8%">Photo <br>请购图片</th>
                                <th width="8%">Photo Chinese <br>供应商图片 </th>
                                <th width="18%">Product Name <br>英文名称</th>
                                <th width="18%">Product Chinese Name <br>中文名称</th>
                                <th width="5%">Qty <br>数量</th>
                                <th width="5%">UOM <br>单位</th>
                                <th width="5%">Currency <br>货币</th>
                                <th width="7%">Price <br>单价</th>
                                <th width="7%">Supplier <br>供应商</th>
                                <th width="10%">Note <br>说明</th>
                                <th width="10%">Attachment <br>附件文件</th>
                                <th width="10%">Attachment Supplier <br>供应商附件文件</th>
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
                                    <tr class="baris">
                                        {{-- NO - rowspan --}}
                                        @if($di === 0)
                                        <td class="m-0 p-0 text-center align-middle" rowspan="{{ $detailCount }}">
                                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center no" name="no[]" readonly value="{{ $loop->parent->iteration }}">
                                        </td>

                                        {{-- Photo PI - rowspan --}}
                                        <td class="m-0 p-0 photo-cell align-middle" rowspan="{{ $detailCount }}">
                                            @if($item->Photo)
                                                <a href="{{ asset('/upload/PurchaseInquiry/Photo/' . $item->Photo) }}" data-lightbox="image-{{ $loop->parent->iteration }}">
                                                    <img src="{{ asset('/upload/PurchaseInquiry/Photo/' . $item->Photo) }}" 
                                                        style="max-width:100px; max-height:100px;"
                                                        onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                                                </a>
                                            @else
                                                <img src="{{ asset('assets/images/no-photos.jpg') }}" style="max-width:100px; max-height:100px;">
                                            @endif
                                        </td>
                                        @endif

                                        {{-- Photo Chinese - per detail, bisa banyak foto --}}
                                        <td class="m-0 p-0 photo-cell align-middle">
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
                                        </td>

                                        {{-- Product Name - rowspan --}}
                                        @if($di === 0)
                                        <td class="m-0 p-0 text-center align-middle" rowspan="{{ $detailCount }}" style="min-width:180px;">
                                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center product_name" name="product_name[]" value="{{ $item->Product }}" readonly>
                                        </td>

                                        {{-- Product Chinese Name - rowspan --}}
                                        <td class="m-0 p-0 text-center align-middle" rowspan="{{ $detailCount }}" style="min-width:180px;">
                                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center prodchinesename" name="prodchinesename[]" value="{{ $item->ProdChinese }}">
                                        </td>

                                        {{-- Qty - rowspan --}}
                                        <td class="m-0 p-0 text-center align-middle" rowspan="{{ $detailCount }}" style="width:80px;">
                                            <input type="number" class="form-control form-control-sm fs-6 w-100 text-center qty" name="qty[]" value="{{ $item->Qty }}" readonly>
                                        </td>

                                        {{-- UOM - rowspan --}}
                                        <td class="m-0 p-0 text-center align-middle" rowspan="{{ $detailCount }}" style="width:80px;">
                                            <select class="selectpicker w-100 unit" name="unit[]" data-container="body" data-style="btn-default" disabled>
                                                <option value=""></option>
                                                @foreach ($listuom as $uom)
                                                    <option {{ $item->Unit == $uom->ID ? 'selected' : '' }} value="{{ $uom->ID }}">{{ $uom->SW }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        @endif
                                        {{-- Currency - per detail --}}
                                        <td class="m-0 p-0 text-center align-middle" style="width:80px;">
                                            <select class="selectpicker w-100 currency" name="currency[]" data-container="body" data-style="btn-default" disabled>
                                                <option value=""></option>
                                                @foreach ($listcurrency as $uom)
                                                    <option {{ $detail->Currency == $uom->ID ? 'selected' : '' }} value="{{ $uom->ID }}">{{ $uom->SW }}</option>
                                                @endforeach
                                            </select>
                                        </td>

                                        {{-- Price - per detail --}}
                                        <td class="m-0 p-0 text-center align-middle" style="width:100px;">
                                            <input type="number" class="form-control form-control-sm fs-6 w-100 text-center price" name="price[]" value="{{ $detail->Price }}">
                                        </td>

                                        {{-- Supplier - per detail --}}
                                        <td class="m-0 p-0 text-center align-middle">
                                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center supplier" name="supplier[]" value="{{ $detail->Supplier }}">
                                        </td>

                                        {{-- Note - per detail --}}
                                        <td class="m-0 p-0 align-middle">
                                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center note" name="note[]" value="{{ $detail->Note }}">
                                        </td>

                                        {{-- Attachment PI - rowspan --}}
                                        @if($di === 0)
                                        <td class="m-0 p-0 align-middle" rowspan="{{ $detailCount }}" style="min-width:120px;">
                                            {{-- isi sesuai kebutuhan --}}
                                        </td>
                                        @endif

                                        {{-- Attachment Supplier - per detail, bisa banyak file --}}
                                        <td class="m-0 p-0 align-middle" style="min-width:120px;">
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
                                        </td>
                                    </tr>
                                    @endforeach

                                @else
                                {{-- tidak ada detail --}}
                                <tr class="baris">
                                    <td class="m-0 p-0 text-center align-middle">
                                        <input type="text" class="form-control form-control-sm fs-6 w-100 text-center no" name="no[]" readonly value="{{ $loop->iteration }}">
                                    </td>
                                    <td class="m-0 p-0 photo-cell align-middle">
                                        @if($item->Photo)
                                            <a href="{{ asset('/upload/PurchaseInquiry/Photo/' . $item->Photo) }}" data-lightbox="image-{{ $loop->iteration }}">
                                                <img src="{{ asset('/upload/PurchaseInquiry/Photo/' . $item->Photo) }}" style="max-width:100px;max-height:100px;"
                                                    onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                                            </a>
                                        @else
                                            <img src="{{ asset('assets/images/no-photos.jpg') }}" style="max-width:100px;max-height:100px;">
                                        @endif
                                    </td>
                                    <td class="m-0 p-0 align-middle">
                                        <img src="{{ asset('assets/images/no-photos.jpg') }}" style="max-width:80px;max-height:80px;">
                                    </td>
                                    <td class="m-0 p-0 text-center align-middle" style="min-width:180px;">
                                        <input type="text" class="form-control form-control-sm fs-6 w-100 text-center product_name" name="product_name[]" value="{{ $item->Product }}" readonly>
                                    </td>
                                    <td class="m-0 p-0 text-center align-middle" style="min-width:180px;">
                                        <input type="text" class="form-control form-control-sm fs-6 w-100 text-center prodchinesename" name="prodchinesename[]" value="{{ $item->ProdChinese }}">
                                    </td>
                                    <td class="m-0 p-0 text-center align-middle" style="width:80px;">
                                        <input type="number" class="form-control form-control-sm fs-6 w-100 text-center qty" name="qty[]" value="{{ $item->Qty }}" readonly>
                                    </td>
                                    <td class="m-0 p-0 text-center align-middle" style="width:80px;">
                                        <select class="selectpicker w-100 unit" name="unit[]" data-container="body" data-style="btn-default" disabled>
                                            <option value=""></option>
                                            @foreach ($listuom as $uom)
                                                <option {{ $item->Unit == $uom->ID ? 'selected' : '' }} value="{{ $uom->ID }}">{{ $uom->SW }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td colspan="5" class="text-center align-middle" style="color:#adb5bd;font-size:12px;">
                                        No supplier data yet
                                    </td>
                                </tr>
                                @endif

                            @endforeach
                        </tbody>                   
                        {{-- <tbody class="text-center">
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
                                <td class="m-0 p-0 photo-cell-chinese">
                                    @if($item->PhotoChinese)
                                        <a href="{{ asset('/upload/SupplierOffer/Photo/' . $item->PhotoChinese) }}" data-lightbox="image-1" data-title="{{ $item->PhotoChinese }}">
                                            <img src="{{ asset('/upload/SupplierOffer/Photo/' . $item->PhotoChinese) }}" 
                                                style="max-width: 150px; max-height: 150px;"
                                                onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'; this.parentElement.href='{{ asset('assets/images/no-photos.jpg') }}';">
                                        </a>
                                    @else
                                        <input class="form-control form-control-sm fs-6 w-100 gambarchinese" name="gambarchinese[]" type="file" id="gambarchinese_{{$loop->iteration}}" accept="image/*">
                                    @endif                                    
                                    <input type="hidden" name="existing_photo_chinese[]" value="{{ $item->PhotoChinese ?? '' }}">
                                </td>                           
                                <td class="m-0 p-0 text-center" style="min-width: 180px;">
                                    <input type="text" class="form-control form-control-sm fs-6 w-100 text-center product_name" style="color: black;" data-style="border" name="product_name[]" id="product_name_{{$loop->iteration}}" value="{{$item->Product}}">
                                </td>
                                <td class="m-0 p-0 text-center" style="min-width: 180px;">
                                    <input type="text" class="form-control form-control-sm fs-6 w-100 text-center prodchinesename" style="color: black;" data-style="border" name="prodchinesename[]" id="prodchinesename_{{$loop->iteration}}" value="">
                                </td>    
                                <td class="m-0 p-0" style="width: 80px;">
                                    <input type="number" class="form-control form-control-sm fs-6 w-100 text-center qty" style="color: black;" data-style="border" name="qty[]" value="{{$item->Qty}}" id="qty_{{$loop->iteration}}">
                                </td>       
                                <td class="m-0 p-0 text-center" style="width: 80px;">
                                    <select id="unit_{{$loop->iteration}}" class="selectpicker w-100 unit" name="unit[]" data-container="body" data-style="btn-default" data-live-search="true" style="color: black; text-align: center !important;">
                                        <option value=""></option>
                                        @foreach ($listuom as $key => $datas)
                                            <option {{ $item->Unit == $datas->ID? 'selected' : '' }} value="{{$datas->ID}}">{{ $datas->SW }}</option>
                                        @endforeach
                                    </select>
                                </td>                                                                                      
                                <td class="m-0 p-0 text-center" style="width: 100px;">
                                    <input type="number" class="form-control form-control-sm fs-6 w-100 text-center price" style="color: black;" data-style="border" name="price[]" id="price_{{$loop->iteration}}" value="">
                                </td>
                                
                                <td class="m-0 p-0">
                                    <input type="text" class="form-control form-control-sm fs-6 w-100 text-center note" style="color: black;" data-style="border" name="note[]" value="" id="note_{{$loop->iteration}}">
                                </td>                                
                                <td class="m-0 p-0 d-none">
                                    <input type="text" class="form-control form-control-sm fs-6 w-100 text-center linkid" style="color: black;" data-style="border" name="linkid[]" value="{{$item->IDM}}-{{$item->Ordinal}}" id="linkid_{{$loop->iteration}}">
                                </td>                                
                            </tr>                          
                            @endforeach
                        </tbody> --}}
                    </table>
                </div>
            </form>
        </div>
    </div>
</div> 