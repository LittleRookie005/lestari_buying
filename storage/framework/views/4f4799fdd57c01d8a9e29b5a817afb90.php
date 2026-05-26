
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
        <button class="btn btn-info btn-sm" id="btnCetak" onclick="klikCetak()" disabled>
            <span class="fa-solid fa-print"></span>&nbsp; Print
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
                            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php 
                                    $details = $item->Detail ?? [];
                                    $detailCount = count($details) > 0 ? count($details) : 1; 
                                ?>
                                
                                <?php if(count($details) > 0): ?>
                                    <?php $__currentLoopData = $details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $di => $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr class="baris" data-group="<?php echo e($item->IDM); ?>-<?php echo e($item->Ordinal); ?>">

                                        
                                        <?php if($di === 0): ?>
                                        <td class="m-0 p-0 text-center align-middle" rowspan="<?php echo e($detailCount); ?>" data-col="no">
                                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center no" name="no[]" disabled value="<?php echo e($loop->parent->iteration); ?>">
                                        </td>
                                        <td class="m-0 p-0 photo-cell text-center align-middle" rowspan="<?php echo e($detailCount); ?>" data-col="photo">
                                            <?php if($item->Photo): ?>
                                                <a href="<?php echo e(asset('/upload/PurchaseInquiry/Photo/' . $item->Photo)); ?>" data-lightbox="image-<?php echo e($loop->parent->iteration); ?>">
                                                    <img src="<?php echo e(asset('/upload/PurchaseInquiry/Photo/' . $item->Photo)); ?>" style="max-width:100px;max-height:100px;"
                                                        onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                                                </a>
                                            <?php else: ?>
                                                <img src="<?php echo e(asset('assets/images/no-photos.jpg')); ?>" style="max-width:100px;max-height:100px;">
                                            <?php endif; ?>
                                            <input type="hidden" name="existing_photo[]" value="<?php echo e($item->Photo ?? ''); ?>">
                                        </td>
                                        <?php endif; ?>

                                        
                                        <td class="m-0 p-0 align-middle photo-cell-chinese text-center" data-col="photo-chinese">
                                            <?php
                                                $chinesePhotos = json_decode($detail->PhotoChinese ?? '[]', true);
                                                if (!is_array($chinesePhotos)) {
                                                    $chinesePhotos = $detail->PhotoChinese ? [$detail->PhotoChinese] : [];
                                                }
                                            ?>
                                            <div class="d-flex flex-wrap gap-1 p-1 justify-content-center">
                                                <?php $__empty_1 = true; $__currentLoopData = $chinesePhotos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                    <a href="<?php echo e(asset('/upload/SupplierOffer/Photo/' . $photo)); ?>"
                                                    data-lightbox="chinese-<?php echo e($loop->parent->iteration); ?>-<?php echo e($di); ?>">
                                                        <img src="<?php echo e(asset('/upload/SupplierOffer/Photo/' . $photo)); ?>"
                                                            style="width:60px;height:60px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;"
                                                            onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                                                    </a>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                    <img src="<?php echo e(asset('assets/images/no-photos.jpg')); ?>" style="width:60px;height:60px;object-fit:cover;border-radius:4px;">
                                                <?php endif; ?>
                                            </div>
                                            <input type="hidden" name="existing_photo_chinese[]" value='<?php echo e($detail->PhotoChinese ?? ''); ?>'>
                                        </td>

                                        
                                        <?php if($di === 0): ?>
                                        <td class="m-0 p-0 text-center align-middle" rowspan="<?php echo e($detailCount); ?>" data-col="product-name">
                                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center product_name" name="product_name[]" value="<?php echo e($item->Product); ?>" disabled>
                                        </td>
                                        <td class="m-0 p-0 text-center align-middle" rowspan="<?php echo e($detailCount); ?>" data-col="product-chinese-name">
                                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center prodchinesename" name="prodchinesename[]" value="<?php echo e($item->ProdChinese); ?>" disabled>
                                        </td>
                                        <td class="m-0 p-0 text-center align-middle" rowspan="<?php echo e($detailCount); ?>" data-col="qty">
                                            <input type="number" class="form-control form-control-sm fs-6 w-100 text-center qty" name="qty[]" value="<?php echo e($item->Qty); ?>" disabled>
                                        </td>
                                        <td class="m-0 p-0 text-center align-middle" rowspan="<?php echo e($detailCount); ?>" data-col="uom">
                                            <select class="selectpicker w-100 unit" name="unit[]" data-container="body" data-style="btn-default" disabled>
                                                <option value=""></option>
                                                <?php $__currentLoopData = $listuom; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option <?php echo e($item->Unit == $uom->ID ? 'selected' : ''); ?> value="<?php echo e($uom->ID); ?>"><?php echo e($uom->SW); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </td>
                                        <?php endif; ?>

                                        
                                        <td class="m-0 p-0 text-center align-middle">
                                            <select class="selectpicker w-100 currency" name="currency[]" data-container="body" data-style="btn-default">
                                                <option value=""></option>
                                                <?php $__currentLoopData = $listcurrency; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option <?php echo e($detail->Currency == $c->ID ? 'selected' : ''); ?> value="<?php echo e($c->ID); ?>"><?php echo e($c->SW); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </td>
                                        <td class="m-0 p-0 text-center align-middle">
                                            <input type="number" class="form-control form-control-sm fs-6 w-100 text-center price" name="price[]" value="<?php echo e($detail->Price); ?>" disabled>
                                        </td>
                                        <td class="m-0 p-0 text-center align-middle">
                                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center supplier" name="supplier[]" value="<?php echo e($detail->Supplier); ?>" disabled>
                                        </td>
                                        <td class="m-0 p-0 align-middle">
                                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center note" name="note[]" value="<?php echo e($detail->Note); ?>">
                                        </td>

                                        
                                        <?php if($di === 0): ?>
                                        <td class="m-0 p-0 align-middle data-cell" rowspan="<?php echo e($detailCount); ?>" data-col="attachment">
                                            <?php $files = json_decode($item->Data ?? '[]', true) ?? []; ?>
                                            <div class="d-flex flex-wrap gap-1 p-1 justify-content-center">
                                                <?php if(count($files) > 0): ?>
                                                    <?php $__currentLoopData = $files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); ?>
                                                        <?php if(in_array($ext, ['jpg','jpeg','png','gif','webp'])): ?>
                                                            <a href="<?php echo e(asset('upload/PurchaseInquiry/Data/' . $file)); ?>" 
                                                            data-lightbox="att-<?php echo e($loop->parent->parent->iteration); ?>">
                                                                <img src="<?php echo e(asset('upload/PurchaseInquiry/Data/' . $file)); ?>" 
                                                                    style="width:50px;height:50px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;"
                                                                    onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                                                            </a>
                                                        <?php else: ?>
                                                            <a href="<?php echo e(asset('upload/PurchaseInquiry/Data/' . $file)); ?>" target="_blank" download style="text-decoration:none;">
                                                                <div style="width:50px;height:50px;border:1px solid #dee2e6;border-radius:4px;background:#f8f9fa;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;">
                                                                    <?php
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
                                                                    ?>
                                                                    <i class="fa-solid <?php echo e($icon); ?>" style="font-size:18px;color:<?php echo e($color); ?>;"></i>
                                                                    <span style="font-size:8px;color:#6c757d;"><?php echo e(strtoupper($ext)); ?></span>
                                                                </div>
                                                            </a>
                                                        <?php endif; ?>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                                        
                                                <?php else: ?>
                                                    <input type="text" name="" class="form-control fs-6 w-100 form-control-sm text-center" id="" value="No Data yet" disabled>
                                                <?php endif; ?>
                                            </div>
                                            <input type="hidden" name="existing_data_json[]" value='<?php echo e($item->Data ?? ''); ?>'>
                                        </td>
                                        <?php endif; ?>

                                        
                                        <td class="m-0 p-0 align-middle data-cell-chinese">
                                            <?php $files = json_decode($detail->DataChinese ?? '[]', true) ?? []; ?>
                                            <div class="d-flex flex-wrap gap-1 p-1 justify-content-center">
                                                <?php if(count($files) > 0): ?>
                                                    <?php $__currentLoopData = $files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); ?>
                                                        <?php if(in_array($ext, ['jpg','jpeg','png','gif','webp'])): ?>
                                                            <a href="<?php echo e(asset('upload/SupplierOffer/Data/' . $file)); ?>" 
                                                            data-lightbox="att-<?php echo e($loop->parent->parent->iteration); ?>-<?php echo e($di); ?>">
                                                                <img src="<?php echo e(asset('upload/SupplierOffer/Data/' . $file)); ?>" 
                                                                    style="width:50px;height:50px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;"
                                                                    onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                                                            </a>
                                                        <?php else: ?>
                                                            <a href="<?php echo e(asset('upload/SupplierOffer/Data/' . $file)); ?>" target="_blank" download style="text-decoration:none;">
                                                                <div style="width:50px;height:50px;border:1px solid #dee2e6;border-radius:4px;background:#f8f9fa;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;">
                                                                    <?php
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
                                                                    ?>
                                                                    <i class="fa-solid <?php echo e($icon); ?>" style="font-size:18px;color:<?php echo e($color); ?>;"></i>
                                                                    <span style="font-size:8px;color:#6c757d;"><?php echo e(strtoupper($ext)); ?></span>
                                                                </div>
                                                            </a>
                                                        <?php endif; ?>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                                                    
                                                <?php else: ?>
                                                    <input type="text" name="" class="form-control fs-6 w-100 form-control-sm text-center" id="" value="No Data yet" disabled>
                                                <?php endif; ?>
                                            </div>
                                            <input type="hidden" name="existing_data_chinese_json[]" value='<?php echo e($detail->DataChinese ?? ''); ?>'>
                                        </td>

                                        
                                        <td class="m-0 p-0 text-center align-middle">
                                            <input type="hidden" name="linkid[]" value="<?php echo e($item->IDM); ?>-<?php echo e($item->Ordinal); ?>">
                                            <div class="d-flex gap-1 justify-content-center">
                                                <button type="button" class="btn btn-sm btn-danger btn-delrow"
                                                    onclick="deleteDetailRow(this)" title="Remove"
                                                    <?php echo e($detailCount <= 1 ? 'disabled' : ''); ?>>
                                                    <i class="fa-solid fa-minus"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-success btn-addrow"
                                                    onclick="addDetailRow(this)"
                                                    data-linkid="<?php echo e($item->IDM); ?>-<?php echo e($item->Ordinal); ?>"
                                                    data-product="<?php echo e($item->Product); ?>"
                                                    data-prodchinese="<?php echo e($item->ProdChinese); ?>"
                                                    data-qty="<?php echo e($item->Qty); ?>"
                                                    data-unit="<?php echo e($item->Unit); ?>"
                                                    <?php echo e($detailCount >= 3 ? 'disabled' : ''); ?>>
                                                    <i class="fa-solid fa-plus"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>                                

                                <?php else: ?>
                                
                                <tr class="baris" data-group="<?php echo e($item->IDM); ?>-<?php echo e($item->Ordinal); ?>">
                                    <td class="m-0 p-0 text-center align-middle" data-col="no">
                                        <input type="text" class="form-control form-control-sm fs-6 w-100 text-center no" name="no[]" disabled value="<?php echo e($loop->iteration); ?>">
                                    </td>
                                    <td class="m-0 p-0 photo-cell text-center align-middle" data-col="photo">
                                        <?php if($item->Photo): ?>
                                            <a href="<?php echo e(asset('/upload/PurchaseInquiry/Photo/' . $item->Photo)); ?>" data-lightbox="image-<?php echo e($loop->iteration); ?>">
                                                <img src="<?php echo e(asset('/upload/PurchaseInquiry/Photo/' . $item->Photo)); ?>" style="max-width:100px;max-height:100px;"
                                                    onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                                            </a>
                                        <?php else: ?>
                                            <img src="<?php echo e(asset('assets/images/no-photos.jpg')); ?>" style="width:60px;height:60px;object-fit:cover;border-radius:4px;">
                                        <?php endif; ?>
                                        <input type="hidden" name="existing_photo[]" value='<?php echo e($item->Photo ?? ''); ?>'>
                                    </td>
                                    <td class="m-0 p-0 align-middle photo-cell-chinese text-center" data-col="photo-chinese">
                                        <input class="form-control form-control-sm fs-6 w-100 gambarchinese" name="gambarchinese[]" type="file" id="gambarchinese_<?php echo e($item->Ordinal); ?>_<?php echo e($loop->iteration); ?>" accept="image/*" multiple>
                                        <div class="preview-container d-flex flex-wrap gap-2 mt-2 justify-content-center"
                                            id="preview_gambarchinese_<?php echo e($item->Ordinal); ?>_<?php echo e($loop->iteration); ?>">
                                        </div>
                                        
                                        <input type="hidden" name="existing_photo_chinese[]" value=''>
                                    </td>
                                    <td class="m-0 p-0 text-center align-middle" data-col="product-name">
                                        <input type="text" class="form-control form-control-sm fs-6 w-100 text-center product_name" name="product_name[]" value="<?php echo e($item->Product); ?>" disabled>
                                    </td>
                                    <td class="m-0 p-0 text-center align-middle" data-col="product-chinese-name">
                                        <input type="text" class="form-control form-control-sm fs-6 w-100 text-center prodchinesename" name="prodchinesename[]" value="<?php echo e($item->ProdChinese); ?>">
                                    </td>
                                    <td class="m-0 p-0 text-center align-middle" data-col="qty">
                                        <input type="number" class="form-control form-control-sm fs-6 w-100 text-center qty" name="qty[]" value="<?php echo e($item->Qty); ?>" disabled>
                                    </td>
                                    <td class="m-0 p-0 text-center align-middle" data-col="uom">
                                        <select class="selectpicker w-100 unit" name="unit[]" data-container="body" data-style="btn-default" disabled>
                                            <option value=""></option>
                                            <?php $__currentLoopData = $listuom; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option <?php echo e($item->Unit == $uom->ID ? 'selected' : ''); ?> value="<?php echo e($uom->ID); ?>"><?php echo e($uom->SW); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </td>
                                    
                                    <td class="m-0 p-0 text-center align-middle">
                                        <select class="selectpicker w-100 currency" name="currency[]" data-container="body" data-style="btn-default">
                                            <option value=""></option>
                                            <?php $__currentLoopData = $listcurrency; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($uom->ID); ?>"><?php echo e($uom->SW); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </td>

                                    
                                    <td class="m-0 p-0 text-center align-middle">
                                        <input type="number" class="form-control form-control-sm fs-6 w-100 text-center price" name="price[]" value="">
                                    </td>

                                    
                                    <td class="m-0 p-0 text-center align-middle">
                                        <input type="text" class="form-control form-control-sm fs-6 w-100 text-center supplier" name="supplier[]" value="">
                                    </td>

                                    
                                    <td class="m-0 p-0 align-middle">
                                        <input type="text" class="form-control form-control-sm fs-6 w-100 text-center note" name="note[]" value="">
                                    </td>

                                    
                                    <td class="m-0 p-0 align-middle data-cell" data-col="attachment">
                                        <?php $files = json_decode($item->Data ?? '[]', true) ?? []; ?>
                                        <div class="d-flex flex-wrap gap-1 p-1 justify-content-center">
                                            <?php if(count($files) > 0): ?>
                                                <?php $__currentLoopData = $files; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION)); ?>
                                                    <?php if(in_array($ext, ['jpg','jpeg','png','gif','webp'])): ?>
                                                        <a href="<?php echo e(asset('upload/PurchaseInquiry/Data/' . $file)); ?>" 
                                                        data-lightbox="att-<?php echo e($loop->parent->parent->iteration); ?>">
                                                            <img src="<?php echo e(asset('upload/PurchaseInquiry/Data/' . $file)); ?>" 
                                                                style="width:50px;height:50px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;"
                                                                onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="<?php echo e(asset('upload/PurchaseInquiry/Data/' . $file)); ?>" target="_blank" download style="text-decoration:none;">
                                                            <div style="width:50px;height:50px;border:1px solid #dee2e6;border-radius:4px;background:#f8f9fa;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;">
                                                                <?php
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
                                                                ?>
                                                                <i class="fa-solid <?php echo e($icon); ?>" style="font-size:18px;color:<?php echo e($color); ?>;"></i>
                                                                <span style="font-size:8px;color:#6c757d;"><?php echo e(strtoupper($ext)); ?></span>
                                                            </div>
                                                        </a>
                                                    <?php endif; ?>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                
                                            <?php else: ?>
                                                <input type="text" name="" class="form-control form-control-sm fs-6 w-100 text-center" id="" value="No Data yet" disabled>
                                            <?php endif; ?>
                                        </div>
                                        <input type="hidden" name="existing_data_json[]" value='<?php echo e($item->Data ?? ''); ?>'>
                                    </td>

                                    
                                    <td class="m-0 p-0 align-middle data-cell-chinese" style="min-width:120px; text-align:center;">
                                        <input class="form-control form-control-sm fs-6 w-100 data_chinese" name="data_chinese[]" type="file" id="data_chinese_<?php echo e($item->Ordinal); ?>_<?php echo e($loop->iteration); ?>" multiple>
                                        <div id="preview_data_chinese_<?php echo e($item->Ordinal); ?>_<?php echo e($loop->iteration); ?>" class="d-flex flex-wrap gap-1 p-1 justify-content-center">
                                        </div>
                                    </td>
                                    <td class="m-0 p-0 text-center align-middle">
                                        <input type="hidden" class="form-control form-control-sm fs-6 w-100 text-center linkid" style="color: black;" data-style="border" name="linkid[]" value="<?php echo e($item->IDM); ?>-<?php echo e($item->Ordinal); ?>" id="linkid_<?php echo e($loop->iteration); ?>">
                                        <div class="d-flex gap-1 justify-content-center">
                                            <button type="button"
                                                class="btn btn-sm btn-danger btn-delrow"
                                                onclick="deleteDetailRow(this)" title="Remove"
                                                <?php echo e($detailCount <= 1 ? 'disabled' : ''); ?>>
                                                <i class="fa-solid fa-minus"></i>
                                            </button>
                                            <button type="button"
                                                class="btn btn-sm btn-success btn-addrow"
                                                onclick="addDetailRow(this)"
                                                data-linkid="<?php echo e($item->IDM); ?>-<?php echo e($item->Ordinal); ?>"
                                                data-product="<?php echo e($item->Product); ?>"
                                                data-prodchinese="<?php echo e($item->ProdChinese); ?>"
                                                data-qty="<?php echo e($item->Qty); ?>"
                                                data-unit="<?php echo e($item->Unit); ?>"
                                                title="Add supplier offer"
                                                <?php echo e($detailCount >= 3 ? 'disabled' : ''); ?>>
                                                <i class="fa-solid fa-plus"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>                   
                    </table>
                </div>
            </form>
        </div>
    </div>
</div> <?php /**PATH /var/www/lestari_buying/resources/views/Buying/SupplierOffer/show.blade.php ENDPATH**/ ?>