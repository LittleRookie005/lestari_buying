{{-- show.blade.php — Supplier Offer (items only, no header) --}}
<form id="form1" autocomplete="off" enctype="multipart/form-data">
    <div class="table-responsive text-nowrap">
        <table class="table table-sm" id="tabel1">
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
                    <th>{{ __('labels.supplier') }}</th>
                    <th>{{ __('labels.note') }}</th>
                    <th>{{ __('labels.attachment') }}</th>
                    <th>{{ __('labels.attachment_supplier') }}</th>
                    <th>{{ __('labels.action') }}</th>
                </tr>
                {{-- <tr style="text-align: center">
                    <th width="3%">NO.</th>
                    <th>Photo <br>请购图片</th>
                    <th>Photo Chinese <br>供应商图片</th>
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
                </tr> --}}
            </thead>
            <tbody>
                @php
                    // Lebar kolom Product Name / Chinese Name / Note SERAGAM untuk semua baris,
                    // mengikuti data terpanjang. mb_strwidth: huruf China dihitung lebar 2 kolom,
                    // dipakai dengan satuan CSS "ch" supaya akurat untuk teks campuran.
                    $maxProduct = 0; $maxProdChinese = 0; $maxNote = 0;
                    foreach ($items as $it) {
                        $maxProduct     = max($maxProduct,     mb_strwidth($it->Product ?? ''));
                        $maxProdChinese = max($maxProdChinese, mb_strwidth($it->ProdChinese ?? ''));
                        foreach ($it->Detail ?? [] as $d) {
                            $maxNote = max($maxNote, mb_strwidth($d->Note ?? ''));
                        }
                    }
                    $productSize     = max(18, $maxProduct + 3);
                    $prodChineseSize = max(14, $maxProdChinese + 3);
                    $noteSize        = max(14, $maxNote + 3);
                    $productStyle    = "width:{$productSize}ch;min-width:{$productSize}ch;display:inline-block;";
                    $chineseStyle    = "width:{$prodChineseSize}ch;min-width:{$prodChineseSize}ch;display:inline-block;";
                    $noteStyle       = "width:{$noteSize}ch;min-width:{$noteSize}ch;display:inline-block;";
                @endphp
                @foreach ($items as $item)
                    @php
                        $details = $item->Detail ?? [];
                        $detailCount = count($details) > 0 ? count($details) : 1;
                    @endphp

                    @if(count($details) > 0)
                        @foreach ($details as $di => $detail)
                        <tr class="baris" data-group="{{ $item->IDM }}-{{ $item->Ordinal }}">

                            @if($di === 0)
                            <td class="m-0 p-0 text-center align-middle" rowspan="{{ $detailCount }}" data-col="no">
                                <input type="text" class="form-control form-control-sm fs-6 w-100 text-center no" name="no[]" disabled value="{{ $loop->parent->iteration }}">
                                <label class="offer-toggle d-none">
                                    <input type="checkbox" class="offer-check" data-linkid="{{ $item->IDM }}-{{ $item->Ordinal }}" checked onchange="toggleOfferItem(this)">
                                    <span class="offer-toggle-track"><span class="offer-toggle-thumb"></span></span>
                                    <span class="offer-toggle-text" data-on="{{ __('labels.include') }}" data-off="{{ __('labels.skip') }}"></span>
                                </label>
                            </td>
                            <td class="m-0 p-0 photo-cell text-center align-middle" rowspan="{{ $detailCount }}" data-col="photo">
                                @if($item->Photo)
                                    <a href="{{ asset('/upload/PurchaseInquiry/Photo/' . $item->Photo) }}" data-lightbox="image-{{ $loop->parent->iteration }}">
                                        <img src="{{ asset('/upload/PurchaseInquiry/Photo/' . $item->Photo) }}" style="max-width:100px;max-height:100px;"
                                            onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                                    </a>
                                @else
                                    <img src="{{ asset('assets/images/no-photos.jpg') }}" style="max-width:100px;max-height:100px;">
                                @endif
                                <input type="hidden" name="existing_photo[]" value="{{ $item->Photo ?? '' }}">
                            </td>
                            @endif

                            <td class="m-0 p-1 align-middle photo-cell-chinese text-center" data-col="photo-chinese">
                                @php
                                    $chinesePhotos = json_decode($detail->PhotoChinese ?? '[]', true);
                                    if (!is_array($chinesePhotos)) {
                                        $chinesePhotos = $detail->PhotoChinese ? [$detail->PhotoChinese] : [];
                                    }
                                @endphp
                                <div class="d-flex flex-wrap gap-1 p-1 justify-content-center">
                                    @forelse($chinesePhotos as $photo)
                                        <a href="{{ asset('/upload/SupplierOffer/Photo/' . $photo) }}"
                                        data-lightbox="chinese-{{ $loop->parent->iteration }}-{{ $di }}">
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

                            @if($di === 0)
                            {{-- <td class="m-0 p-0 text-center align-middle" rowspan="{{ $detailCount }}" data-col="product-name">
                                <input type="text" class="form-control form-control-sm fs-6 w-100 text-center product_name" name="product_name[]" value="{{ $item->Product }}" disabled>
                            </td> --}}
                            <td class="m-0 p-0 text-center align-middle" rowspan="{{ $detailCount }}" data-col="product-name">
                                <input type="text"
                                    class="form-control form-control-sm fs-6 text-start product_name"
                                    name="product_name[]"
                                    value="{{ $item->Product }}"
                                    title="{{ $item->Product }}"
                                    style="{{ $productStyle }}"
                                    disabled>
                            </td>
                            <td class="m-0 p-0 text-center align-middle" rowspan="{{ $detailCount }}" data-col="product-chinese-name">
                                <input type="text"
                                    class="form-control form-control-sm fs-6 text-start prodchinesename"
                                    name="prodchinesename[]"
                                    value="{{ $item->ProdChinese }}"
                                    title="{{ $item->ProdChinese }}"
                                    style="{{ $chineseStyle }}"
                                    disabled>
                            </td>
                            <td class="m-0 p-0 text-center align-middle" rowspan="{{ $detailCount }}" data-col="qty">
                                <input type="text" inputmode="decimal" class="form-control form-control-sm fs-6 w-100 text-center qty js-num" name="qty[]" value="{{ $item->Qty }}" disabled>
                            </td>
                            <td class="m-0 p-0 text-center align-middle" rowspan="{{ $detailCount }}" data-col="uom">
                                <select class="selectpicker w-100 unit" name="unit[]" data-container="body" data-style="btn-default" disabled>
                                    <option value=""></option>
                                    @foreach ($listuom as $uom)
                                        <option {{ $item->Unit == $uom->ID ? 'selected' : '' }} value="{{ $uom->ID }}">{{ $uom->SW }}</option>
                                    @endforeach
                                </select>
                            </td>
                            @endif

                            <td class="m-0 p-0 text-center align-middle">
                                <select class="selectpicker w-100 currency" name="currency[]" data-container="body" data-style="btn-default">
                                    <option value=""></option>
                                    @foreach ($listcurrency as $c)
                                        <option {{ $detail->Currency == $c->ID ? 'selected' : '' }} value="{{ $c->ID }}">{{ $c->SW }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="m-0 p-0 text-center align-middle">
                                <input type="text" inputmode="decimal" class="form-control form-control-sm fs-6 w-100 text-center price js-num" name="price[]" value="{{ $detail->Price }}" disabled>
                            </td>
                            <td class="m-0 p-0 text-center align-middle">
                                <input type="text" class="form-control form-control-sm fs-6 w-100 text-center supplier" name="supplier[]" value="{{ $detail->Supplier }}" disabled>
                            </td>
                            {{-- <td class="m-0 p-0 align-middle">
                                <input type="text" class="form-control form-control-sm fs-6 w-100 text-center note" name="note[]" value="{{ $detail->Note }}">
                            </td> --}}
                            <td class="m-0 p-1 align-middle">
                                <input type="text"
                                    class="form-control form-control-sm fs-6 text-start note"
                                    name="note[]"
                                    value="{{ $detail->Note }}"
                                    title="{{ $detail->Note }}"
                                    style="{{ $noteStyle }}">
                            </td>

                            @if($di === 0)
                            <td class="m-0 p-0 align-middle data-cell" rowspan="{{ $detailCount }}" data-col="attachment">
                                @php $files = json_decode($item->Data ?? '[]', true) ?? []; @endphp
                                <div class="d-flex flex-wrap gap-1 p-1 justify-content-center">
                                    @if (count($files) > 0)
                                        @foreach($files as $file)
                                            @php $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); @endphp
                                            @if(in_array($ext, ['jpg','jpeg','png','gif','webp']))
                                                <a href="{{ asset('upload/PurchaseInquiry/Data/' . $file) }}" data-lightbox="att-{{ $loop->parent->parent->iteration }}">
                                                    <img src="{{ asset('upload/PurchaseInquiry/Data/' . $file) }}" 
                                                        style="width:50px;height:50px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;"
                                                        onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                                                </a>
                                            @else
                                                <a href="{{ asset('upload/PurchaseInquiry/Data/' . $file) }}" target="_blank" download style="text-decoration:none;">
                                                    <div style="width:50px;height:50px;border:1px solid #dee2e6;border-radius:4px;background:#f8f9fa;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;">
                                                        @php
                                                            $icon = match($ext) { 'pdf'=>'fa-file-pdf', 'doc','docx'=>'fa-file-word', 'xls','xlsx'=>'fa-file-excel', 'zip','rar'=>'fa-file-zipper', default=>'fa-file' };
                                                            $color = match($ext) { 'pdf'=>'#dc3545', 'doc','docx'=>'#0d6efd', 'xls','xlsx'=>'#198754', default=>'#6c757d' };
                                                        @endphp
                                                        <i class="fa-solid {{ $icon }}" style="font-size:18px;color:{{ $color }};"></i>
                                                        <span style="font-size:8px;color:#6c757d;">{{ strtoupper($ext) }}</span>
                                                    </div>
                                                </a>
                                            @endif
                                        @endforeach
                                    @else
                                        <span style="font-size:.75rem;color:#9ca3af;">No Data yet</span>
                                    @endif
                                </div>
                                <input type="hidden" name="existing_data_json[]" value='{{ $item->Data ?? '' }}'>
                            </td>
                            @endif

                            <td class="m-0 p-1 align-middle data-cell-chinese">
                                @php $files = json_decode($detail->DataChinese ?? '[]', true) ?? []; @endphp
                                <div class="d-flex flex-wrap gap-1 p-1 justify-content-center">
                                    @if (count($files) > 0)
                                        @foreach($files as $file)
                                            @php $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); @endphp
                                            @if(in_array($ext, ['jpg','jpeg','png','gif','webp']))
                                                <a href="{{ asset('upload/SupplierOffer/Data/' . $file) }}" data-lightbox="att-{{ $loop->parent->parent->iteration }}-{{ $di }}">
                                                    <img src="{{ asset('upload/SupplierOffer/Data/' . $file) }}" 
                                                        style="width:50px;height:50px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;"
                                                        onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                                                </a>
                                            @else
                                                <a href="{{ asset('upload/SupplierOffer/Data/' . $file) }}" target="_blank" download style="text-decoration:none;">
                                                    <div style="width:50px;height:50px;border:1px solid #dee2e6;border-radius:4px;background:#f8f9fa;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;">
                                                        @php
                                                            $icon = match($ext) { 'pdf'=>'fa-file-pdf', 'doc','docx'=>'fa-file-word', 'xls','xlsx'=>'fa-file-excel', 'zip','rar'=>'fa-file-zipper', default=>'fa-file' };
                                                            $color = match($ext) { 'pdf'=>'#dc3545', 'doc','docx'=>'#0d6efd', 'xls','xlsx'=>'#198754', default=>'#6c757d' };
                                                        @endphp
                                                        <i class="fa-solid {{ $icon }}" style="font-size:18px;color:{{ $color }};"></i>
                                                        <span style="font-size:8px;color:#6c757d;">{{ strtoupper($ext) }}</span>
                                                    </div>
                                                </a>
                                            @endif
                                        @endforeach
                                    @else
                                        <span style="font-size:.75rem;color:#9ca3af;">No Data yet</span>
                                    @endif
                                </div>
                                <input type="hidden" name="existing_data_chinese_json[]" value='{{ $detail->DataChinese ?? '' }}'>
                            </td>

                            <td class="m-0 p-0 text-center align-middle">
                                <input type="hidden" name="linkid[]" value="{{ $item->IDM }}-{{ $item->Ordinal }}">
                                <div class="d-flex gap-1 justify-content-center">
                                    <button type="button" class="btn btn-sm btn-danger btn-delrow"
                                        onclick="deleteDetailRow(this)" title="Remove"
                                        {{ $detailCount <= 1 ? 'disabled' : '' }}>
                                        <i class="fa-solid fa-minus"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-success btn-addrow"
                                        onclick="addDetailRow(this)"
                                        data-linkid="{{ $item->IDM }}-{{ $item->Ordinal }}"
                                        data-product="{{ $item->Product }}"
                                        data-prodchinese="{{ $item->ProdChinese }}"
                                        data-qty="{{ $item->Qty }}"
                                        data-unit="{{ $item->Unit }}"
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
                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center no" name="no[]" disabled value="{{ $loop->iteration }}">
                            <label class="offer-toggle d-none">
                                <input type="checkbox" class="offer-check" data-linkid="{{ $item->IDM }}-{{ $item->Ordinal }}" checked onchange="toggleOfferItem(this)">
                                <span class="offer-toggle-track"><span class="offer-toggle-thumb"></span></span>
                                <span class="offer-toggle-text" data-on="{{ __('labels.include') }}" data-off="{{ __('labels.skip') }}"></span>
                            </label>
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
                        <td class="m-0 p-1 align-middle photo-cell-chinese text-center" data-col="photo-chinese">
                            <input class="form-control form-control-sm gambarchinese" name="gambarchinese[]" type="file" id="gambarchinese_{{ $item->Ordinal }}_{{ $loop->iteration }}" accept="image/*" multiple>
                            <div class="preview-container d-flex flex-wrap gap-2 mt-2 justify-content-center"
                                id="preview_gambarchinese_{{ $item->Ordinal }}_{{ $loop->iteration }}"></div>
                            <input type="hidden" name="existing_photo_chinese[]" value=''>
                        </td>
                        <td class="m-0 p-0 text-center align-middle" data-col="product-name">
                            <input type="text"
                                class="form-control form-control-sm fs-6 text-start product_name"
                                name="product_name[]"
                                value="{{ $item->Product }}"
                                title="{{ $item->Product }}"
                                style="{{ $productStyle }}"
                                disabled>
                        </td>
                        <td class="m-0 p-0 text-center align-middle" data-col="product-chinese-name">
                            <input type="text"
                                class="form-control form-control-sm fs-6 text-start prodchinesename"
                                name="prodchinesename[]"
                                value="{{ $item->ProdChinese }}"
                                title="{{ $item->ProdChinese }}"
                                style="{{ $chineseStyle }}">
                        </td>
                        <td class="m-0 p-0 text-center align-middle" data-col="qty">
                            <input type="text" inputmode="decimal" class="form-control form-control-sm fs-6 w-100 text-center qty js-num" name="qty[]" value="{{ $item->Qty }}" disabled>
                        </td>
                        <td class="m-0 p-0 text-center align-middle" data-col="uom">
                            <select class="selectpicker w-100 unit" name="unit[]" data-container="body" data-style="btn-default" disabled>
                                <option value=""></option>
                                @foreach ($listuom as $uom)
                                    <option {{ $item->Unit == $uom->ID ? 'selected' : '' }} value="{{ $uom->ID }}">{{ $uom->SW }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="m-0 p-0 text-center align-middle">
                            <select class="selectpicker w-100 currency" name="currency[]" data-container="body" data-style="btn-default">
                                <option value=""></option>
                                @foreach ($listcurrency as $uom)
                                    <option value="{{ $uom->ID }}">{{ $uom->SW }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="m-0 p-0 text-center align-middle">
                            <input type="text" inputmode="decimal" class="form-control form-control-sm fs-6 w-100 text-center price js-num" name="price[]" value="">
                        </td>
                        <td class="m-0 p-0 text-center align-middle">
                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center supplier" name="supplier[]" value="">
                        </td>
                        <td class="m-0 p-0 align-middle">
                            <input type="text"
                                class="form-control form-control-sm fs-6 text-start note"
                                name="note[]"
                                value=""
                                style="{{ $noteStyle }}">
                        </td>
                        {{-- <td class="m-0 p-0 align-middle">
                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center note" name="note[]" value="">
                        </td> --}}
                        <td class="m-0 p-0 align-middle data-cell" data-col="attachment">
                            @php $files = json_decode($item->Data ?? '[]', true) ?? []; @endphp
                            <div class="d-flex flex-wrap gap-1 p-1 justify-content-center">
                                @if (count($files) > 0)
                                    @foreach($files as $file)
                                        @php $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); @endphp
                                        @if(in_array($ext, ['jpg','jpeg','png','gif','webp']))
                                            <a href="{{ asset('upload/PurchaseInquiry/Data/' . $file) }}" data-lightbox="att-{{ $loop->parent->parent->iteration }}">
                                                <img src="{{ asset('upload/PurchaseInquiry/Data/' . $file) }}" 
                                                    style="width:50px;height:50px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;"
                                                    onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
                                            </a>
                                        @else
                                            <a href="{{ asset('upload/PurchaseInquiry/Data/' . $file) }}" target="_blank" download style="text-decoration:none;">
                                                <div style="width:50px;height:50px;border:1px solid #dee2e6;border-radius:4px;background:#f8f9fa;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;">
                                                    @php
                                                        $icon = match($ext) { 'pdf'=>'fa-file-pdf', 'doc','docx'=>'fa-file-word', 'xls','xlsx'=>'fa-file-excel', 'zip','rar'=>'fa-file-zipper', default=>'fa-file' };
                                                        $color = match($ext) { 'pdf'=>'#dc3545', 'doc','docx'=>'#0d6efd', 'xls','xlsx'=>'#198754', default=>'#6c757d' };
                                                    @endphp
                                                    <i class="fa-solid {{ $icon }}" style="font-size:18px;color:{{ $color }};"></i>
                                                    <span style="font-size:8px;color:#6c757d;">{{ strtoupper($ext) }}</span>
                                                </div>
                                            </a>
                                        @endif
                                    @endforeach
                                @else
                                    <span style="font-size:.75rem;color:#9ca3af;">No Data yet</span>
                                @endif
                            </div>
                            <input type="hidden" name="existing_data_json[]" value='{{ $item->Data ?? '' }}'>
                        </td>
                        <td class="m-0 p-1 align-middle data-cell-chinese" style="min-width:120px;text-align:center;">
                            <input class="form-control form-control-sm data_chinese" name="data_chinese[]" type="file" id="data_chinese_{{ $item->Ordinal }}_{{ $loop->iteration }}" multiple>
                            <div id="preview_data_chinese_{{ $item->Ordinal }}_{{ $loop->iteration }}" class="d-flex flex-wrap gap-1 p-1 justify-content-center"></div>
                            <input type="hidden" name="existing_data_chinese_json[]" value="">
                        </td>
                        <td class="m-0 p-0 text-center align-middle">
                            <input type="hidden" name="linkid[]" value="{{ $item->IDM }}-{{ $item->Ordinal }}">
                            <div class="d-flex gap-1 justify-content-center">
                                <button type="button" class="btn btn-sm btn-danger btn-delrow"
                                    onclick="deleteDetailRow(this)" title="Remove"
                                    {{ $detailCount <= 1 ? 'disabled' : '' }}>
                                    <i class="fa-solid fa-minus"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-success btn-addrow"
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