{{-- show.blade.php --}}
<form id="form1" autocomplete="off" enctype="multipart/form-data">
    <div class="table-responsive text-nowrap">
        <table class="table table-sm" id="tabel1" disabled>
            <thead class="table-secondary">
                <tr style="text-align: center">
                    <th width="3%">{{ __('labels.no') }}</th>
                    <th>{{ __('labels.photo') }}</th>
                    <th>{{ __('labels.photo_chinese') }}</th>
                    <th>{{ __('labels.product_name') }}</th>
                    <th>{{ __('labels.product_chinese_name') }}</th>
                    <th>{{ __('labels.qty') }}</th>
                    <th>{{ __('labels.uom') }}</th>
                    <th>{{ __('labels.currency') }}</th>
                    <th>{{ __('labels.price') }}</th>
                    @if (session('LevelUser') == "Superuser")
                        <th>{{ __('labels.supplier') }}</th>
                    @endif
                    <th>{{ __('labels.remarks') }}</th>
                    <th>{{ __('labels.attachment') }}</th>
                    <th>{{ __('labels.attachment_supplier') }}</th>
                    <th>{{ __('labels.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    @php 
                        $details = $item->Detail ?? [];
                        $detailCount = count($details) > 0 ? count($details) : 1; 
                    @endphp

                    @php
                        $maxProduct = 0;
                        $maxProdChinese = 0;
                        $maxNote = 0;
                        foreach ($items as $it) {
                            $maxProduct     = max($maxProduct, mb_strlen($it->Product ?? ''));
                            $maxProdChinese = max($maxProdChinese, mb_strlen($it->ProdChinese ?? ''));
                            $maxNote        = max($maxNote, mb_strlen($it->NotePI ?? ''));
                        }
                        $productSize     = max(18, $maxProduct + 2);
                        $prodChineseSize = max(12, (int) ceil($maxProdChinese * 1.8) + 2);
                        $noteSize        = max(12, (int) ceil($maxNote * 1.8) + 2);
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
                            <td class="m-0 p-0 photo-cell text-center align-middle" rowspan="{{ $detailCount }}">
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
                            @endif

                            {{-- Photo Chinese - per detail, bisa banyak foto --}}
                            <td class="m-0 p-0 align-middle text-center">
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
                            <td class="m-0 p-0 text-center align-middle" rowspan="{{ $detailCount }}">
                                {{-- <input type="text" class="form-control form-control-sm fs-6 w-100 text-center product_name" name="product_name[]" value="{{ $item->Product }}" readonly> --}}
                                <input type="text"
                                    class="form-control form-control-sm fs-6 text-start product_name"
                                    name="product_name[]"
                                    value="{{ $item->Product }}"
                                    title="{{ $item->Product }}"
                                    size="{{ $productSize }}"
                                    style="width:auto; display:inline-block;"
                                    readonly>
                            </td>

                            {{-- Product Chinese Name - rowspan --}}
                            <td class="m-0 p-0 text-center align-middle" rowspan="{{ $detailCount }}">
                                {{-- <input type="text" class="form-control form-control-sm fs-6 w-100 text-center prodchinesename" name="prodchinesename[]" value="{{ $item->ProdChinese }}" readonly> --}}
                                <input type="text"
                                    class="form-control form-control-sm fs-6 text-start prodchinesename"
                                    name="prodchinesename[]"
                                    value="{{ $item->ProdChinese }}"
                                    title="{{ $item->ProdChinese }}"
                                    size="{{ $prodChineseSize }}"
                                    style="width:auto; display:inline-block;"
                                    readonly>
                            </td>

                            {{-- Qty - rowspan --}}
                            <td class="m-0 p-0 text-center align-middle" rowspan="{{ $detailCount }}">
                                <input type="text" inputmode="decimal" class="form-control form-control-sm fs-6 w-100 text-center qty js-num" name="qty[]" value="{{ $item->Qty }}" readonly>
                            </td>

                            {{-- UOM - rowspan --}}
                            <td class="m-0 p-0 text-center align-middle" rowspan="{{ $detailCount }}">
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
                                <input type="text" inputmode="decimal" class="form-control form-control-sm fs-6 w-100 text-center price js-num" name="price[]" value="{{ $detail->Price }}" disabled>
                            </td>

                            @if (session('LevelUser') == "Superuser")
                            {{-- Supplier - per detail --}}
                                <td class="m-0 p-0 text-center align-middle">
                                    <input type="text" class="form-control form-control-sm fs-6 w-100 text-center supplier" name="supplier[]" value="{{ $detail->Supplier }}" disabled>
                                </td>
                            @endif

                            {{-- Note - per detail --}}
                            <td class="m-0 p-0 align-middle">
                                {{-- <input type="text" class="form-control form-control-sm fs-6 w-100 text-center note" name="note[]" value="{{ $item->NotePI }}"> --}}
                                <input type="text"
                                    class="form-control form-control-sm fs-6 text-start note"
                                    name="note[]"
                                    value="{{ $item->NotePI }}"
                                    title="{{ $item->NotePI }}"
                                    size="{{ $noteSize }}"
                                    style="width:auto; display:inline-block;">
                            </td>

                            {{-- Attachment PI - rowspan --}}
                            @if($di === 0)
                            <td class="m-0 p-0 align-middle data-cell" rowspan="{{ $detailCount }}">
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
                                        {{ __('labels.no_data_yet') }}
                                    @endif
                                </div>
                                <input type="hidden" name="existing_data_json[]" value='{{ $item->Data ?? '' }}'>
                            </td>
                            @endif

                            {{-- Attachment Supplier - per detail, bisa banyak file --}}
                            <td class="m-0 p-0 align-middle">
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
                            <td class="m-0 p-0 text-center">
                                <button type="button" class="btn btn-danger btn-sm delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach

                    @else
                    {{-- tidak ada detail --}}
                    <tr class="baris">
                        <td class="m-0 p-0 text-center align-middle">
                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center no" name="no[]" readonly value="{{ $loop->iteration }}">
                        </td>
                        <td class="m-0 p-0 photo-cell text-center align-middle">
                            @if($item->Photo)
                                <a href="{{ asset('/upload/PurchaseInquiry/Photo/' . $item->Photo) }}" data-lightbox="image-{{ $loop->iteration }}">
                                    <img src="{{ asset('/upload/PurchaseInquiry/Photo/' . $item->Photo) }}" style="max-width:100px;max-height:100px;"
                                        onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                                </a>
                            @else
                                {{-- <img src="{{ asset('assets/images/no-photos.jpg') }}" style="max-width:100px;max-height:100px;"> --}}
                                <img src="{{ asset('assets/images/no-photos.jpg') }}" style="width:60px;height:60px;object-fit:cover;border-radius:4px;">
                            @endif
                            <input type="hidden" name="existing_photo[]" value='{{ $item->Photo ?? '' }}'>
                        </td>
                        <td class="m-0 p-0 align-middle  text-center">
                            <div class="d-flex flex-wrap gap-1 p-1 justify-content-center">
                                {{-- <img src="{{ asset('assets/images/no-photos.jpg') }}" style="max-width:80px;max-height:80px;"> --}}
                                <img src="{{ asset('assets/images/no-photos.jpg') }}" style="width:60px;height:60px;object-fit:cover;border-radius:4px;">
                            </div>
                        </td>
                        <td class="m-0 p-0 text-center align-middle">
                            {{-- <input type="text" class="form-control form-control-sm fs-6 w-100 text-center product_name" name="product_name[]" value="{{ $item->Product }}" readonly> --}}
                            <input type="text"
                                class="form-control form-control-sm fs-6 text-start product_name"
                                name="product_name[]"
                                value="{{ $item->Product }}"
                                title="{{ $item->Product }}"
                                size="{{ $productSize }}"
                                style="width:auto; display:inline-block;"
                                readonly>
                        </td>
                        <td class="m-0 p-0 text-center align-middle">
                            {{-- <input type="text" class="form-control form-control-sm fs-6 w-100 text-center prodchinesename" name="prodchinesename[]" value="{{ $item->ProdChinese }}" readonly> --}}
                            <input type="text"
                                class="form-control form-control-sm fs-6 text-start prodchinesename"
                                name="prodchinesename[]"
                                value="{{ $item->ProdChinese }}"
                                title="{{ $item->ProdChinese }}"
                                size="{{ $prodChineseSize }}"
                                style="width:auto; display:inline-block;"
                                readonly>
                        </td>
                        <td class="m-0 p-0 text-center align-middle">
                            <input type="text" inputmode="decimal" class="form-control form-control-sm fs-6 w-100 text-center qty js-num" name="qty[]" value="{{ $item->Qty }}" readonly>
                        </td>
                        <td class="m-0 p-0 text-center align-middle">
                            <select class="selectpicker w-100 unit" name="unit[]" data-container="body" data-style="btn-default" disabled>
                                <option value=""></option>
                                @foreach ($listuom as $uom)
                                    <option {{ $item->Unit == $uom->ID ? 'selected' : '' }} value="{{ $uom->ID }}">{{ $uom->SW }}</option>
                                @endforeach
                            </select>
                        </td>
                        {{-- Currency - per detail --}}
                        <td class="m-0 p-0 text-center align-middle">
                            <select class="selectpicker w-100 currency" name="currency[]" data-container="body" data-style="btn-default" disabled>
                                <option value=""></option>
                            </select>
                        </td>

                        {{-- Price - per detail --}}
                        <td class="m-0 p-0 text-center align-middle">
                            <input type="text" inputmode="decimal" class="form-control form-control-sm fs-6 w-100 text-center price js-num" name="price[]" value="" disabled>
                        </td>
                        
                        @if (session('LevelUser') == "Superuser")
                        {{-- Supplier - per detail --}}
                        <td class="m-0 p-0 text-center align-middle">
                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center supplier" name="supplier[]" value="" disabled>
                        </td>
                        @endif

                        {{-- Note - per detail --}}
                        <td class="m-0 p-0 align-middle">
                            {{-- <input type="text" class="form-control form-control-sm fs-6 w-100 text-center note" name="note[]" value="{{ $item->NotePI }}"> --}}
                            <input type="text"
                                class="form-control form-control-sm fs-6 text-start note"
                                name="note[]"
                                value="{{ $item->NotePI }}"
                                title="{{ $item->NotePI }}"
                                size="{{ $noteSize }}"
                                style="width:auto; display:inline-block;">
                        </td>

                        {{-- Attachment PI - rowspan --}}
                        <td class="m-0 p-0 align-middle data-cell">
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
                                    {{ __('labels.no_data_yet') }}
                                @endif
                            </div>
                            <input type="hidden" name="existing_data_json[]" value='{{ $item->Data ?? '' }}'>
                        </td>

                        {{-- Attachment Supplier - per detail, bisa banyak file --}}
                        <td class="m-0 p-0 align-middle" style="min-width:120px; text-align:center;">
                            {{ __('labels.no_supplier_data_yet') }}
                        </td>
                        <td class="m-0 p-0 text-center">
                            <button type="button" class="btn btn-danger btn-sm delete">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @endif

                @endforeach
            </tbody>                
        </table>
        <div id="addRowContainer" class="text-left mt-2">
            <button type="button" class="btn btn-light btn-sm border" onclick="newRow()" disabled id="newrow">
                <i class="fas fa-plus"></i> {{ __('labels.add_row') }}
            </button>
        </div>
    </div>
</form>