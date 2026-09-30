
<form id="form1" autocomplete="off" enctype="multipart/form-data">
    <div class="table-responsive text-nowrap">
        <table class="table table-sm" id="tabel1" disabled>
            <thead class="table-secondary">
                <tr style="text-align: center">
                    <th width="3%"><?php echo e(__('labels.no')); ?></th>
                    <th><?php echo e(__('labels.photo')); ?></th>
                    <th><?php echo e(__('labels.photo_chinese')); ?></th>
                    <th><?php echo e(__('labels.product_name')); ?></th>
                    <th><?php echo e(__('labels.product_chinese_name')); ?></th>
                    <th><?php echo e(__('labels.qty')); ?></th>
                    <th><?php echo e(__('labels.uom')); ?></th>
                    <th><?php echo e(__('labels.currency')); ?></th>
                    <th><?php echo e(__('labels.price')); ?></th>
                    <?php if(session('LevelUser') == "Superuser"): ?>
                        <th><?php echo e(__('labels.supplier')); ?></th>
                    <?php endif; ?>
                    <th><?php echo e(__('labels.remarks')); ?></th>
                    <th><?php echo e(__('labels.attachment')); ?></th>
                    <th><?php echo e(__('labels.attachment_supplier')); ?></th>
                    <th><?php echo e(__('labels.action')); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php 
                        $details = $item->Detail ?? [];
                        $detailCount = count($details) > 0 ? count($details) : 1; 
                    ?>

                    <?php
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
                    ?>                    
                    
                    <?php if(count($details) > 0): ?>
                        <?php $__currentLoopData = $details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $di => $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="baris">
                            
                            <?php if($di === 0): ?>
                            <td class="m-0 p-0 text-center align-middle" rowspan="<?php echo e($detailCount); ?>">
                                <input type="text" class="form-control form-control-sm fs-6 w-100 text-center no" name="no[]" readonly value="<?php echo e($loop->parent->iteration); ?>">
                            </td>

                            
                            <td class="m-0 p-0 photo-cell text-center align-middle" rowspan="<?php echo e($detailCount); ?>">
                                <?php if($item->Photo): ?>
                                    <a href="<?php echo e(asset('/upload/PurchaseInquiry/Photo/' . $item->Photo)); ?>" data-lightbox="image-<?php echo e($loop->parent->iteration); ?>">
                                        <img src="<?php echo e(asset('/upload/PurchaseInquiry/Photo/' . $item->Photo)); ?>" 
                                            style="max-width:100px; max-height:100px;"
                                            onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                                    </a>
                                <?php else: ?>
                                    <img src="<?php echo e(asset('assets/images/no-photos.jpg')); ?>" style="max-width:100px; max-height:100px;">
                                <?php endif; ?>
                                <input type="hidden" name="existing_photo[]" value="<?php echo e($item->Photo ?? ''); ?>">
                            </td>
                            <?php endif; ?>

                            
                            <td class="m-0 p-0 align-middle text-center">
                                <?php 
                                    $chinesePhotos = json_decode($detail->PhotoChinese ?? '[]', true);
                                    if (!is_array($chinesePhotos)) {
                                        $chinesePhotos = $detail->PhotoChinese ? [$detail->PhotoChinese] : [];
                                    }
                                ?>
                                <div class="d-flex flex-wrap gap-1 p-1 justify-content-center">
                                    <?php $__empty_1 = true; $__currentLoopData = $chinesePhotos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <a href="<?php echo e(asset('/upload/SupplierOffer/Photo/' . $photo)); ?>" 
                                        data-lightbox="chinese-<?php echo e($loop->parent->parent->iteration); ?>-<?php echo e($di); ?>">
                                            <img src="<?php echo e(asset('/upload/SupplierOffer/Photo/' . $photo)); ?>" 
                                                style="width:60px;height:60px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;"
                                                onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                                        </a>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <img src="<?php echo e(asset('assets/images/no-photos.jpg')); ?>" style="width:60px;height:60px;object-fit:cover;border-radius:4px;">
                                    <?php endif; ?>
                                </div>
                            </td>

                            
                            <?php if($di === 0): ?>
                            <td class="m-0 p-0 text-center align-middle" rowspan="<?php echo e($detailCount); ?>">
                                
                                <input type="text"
                                    class="form-control form-control-sm fs-6 text-start product_name"
                                    name="product_name[]"
                                    value="<?php echo e($item->Product); ?>"
                                    title="<?php echo e($item->Product); ?>"
                                    size="<?php echo e($productSize); ?>"
                                    style="width:auto; display:inline-block;"
                                    readonly>
                            </td>

                            
                            <td class="m-0 p-0 text-center align-middle" rowspan="<?php echo e($detailCount); ?>">
                                
                                <input type="text"
                                    class="form-control form-control-sm fs-6 text-start prodchinesename"
                                    name="prodchinesename[]"
                                    value="<?php echo e($item->ProdChinese); ?>"
                                    title="<?php echo e($item->ProdChinese); ?>"
                                    size="<?php echo e($prodChineseSize); ?>"
                                    style="width:auto; display:inline-block;"
                                    readonly>
                            </td>

                            
                            <td class="m-0 p-0 text-center align-middle" rowspan="<?php echo e($detailCount); ?>">
                                <input type="text" inputmode="decimal" class="form-control form-control-sm fs-6 w-100 text-center qty js-num" name="qty[]" value="<?php echo e($item->Qty); ?>" readonly>
                            </td>

                            
                            <td class="m-0 p-0 text-center align-middle" rowspan="<?php echo e($detailCount); ?>">
                                <select class="selectpicker w-100 unit" name="unit[]" data-container="body" data-style="btn-default" disabled>
                                    <option value=""></option>
                                    <?php $__currentLoopData = $listuom; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option <?php echo e($item->Unit == $uom->ID ? 'selected' : ''); ?> value="<?php echo e($uom->ID); ?>"><?php echo e($uom->SW); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </td>
                            <?php endif; ?>
                            
                            <td class="m-0 p-0 text-center align-middle">
                                <select class="selectpicker w-100 currency" name="currency[]" data-container="body" data-style="btn-default" disabled>
                                    <option value=""></option>
                                    <?php $__currentLoopData = $listcurrency; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option <?php echo e($detail->Currency == $uom->ID ? 'selected' : ''); ?> value="<?php echo e($uom->ID); ?>"><?php echo e($uom->SW); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </td>

                            
                            <td class="m-0 p-0 text-center align-middle">
                                <input type="text" inputmode="decimal" class="form-control form-control-sm fs-6 w-100 text-center price js-num" name="price[]" value="<?php echo e($detail->Price); ?>" disabled>
                            </td>

                            <?php if(session('LevelUser') == "Superuser"): ?>
                            
                                <td class="m-0 p-0 text-center align-middle">
                                    <input type="text" class="form-control form-control-sm fs-6 w-100 text-center supplier" name="supplier[]" value="<?php echo e($detail->Supplier); ?>" disabled>
                                </td>
                            <?php endif; ?>

                            
                            <td class="m-0 p-0 align-middle">
                                
                                <input type="text"
                                    class="form-control form-control-sm fs-6 text-start note"
                                    name="note[]"
                                    value="<?php echo e($item->NotePI); ?>"
                                    title="<?php echo e($item->NotePI); ?>"
                                    size="<?php echo e($noteSize); ?>"
                                    style="width:auto; display:inline-block;">
                            </td>

                            
                            <?php if($di === 0): ?>
                            <td class="m-0 p-0 align-middle data-cell" rowspan="<?php echo e($detailCount); ?>">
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
                                        <?php echo e(__('labels.no_data_yet')); ?>

                                    <?php endif; ?>
                                </div>
                                <input type="hidden" name="existing_data_json[]" value='<?php echo e($item->Data ?? ''); ?>'>
                            </td>
                            <?php endif; ?>

                            
                            <td class="m-0 p-0 align-middle">
                                <?php $files = json_decode($detail->DataChinese ?? '[]', true) ?? []; ?>
                                <div class="d-flex flex-wrap gap-1 p-1 justify-content-center">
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
                                </div>
                            </td>
                            <td class="m-0 p-0 text-center">
                                <button type="button" class="btn btn-danger btn-sm delete">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <?php else: ?>
                    
                    <tr class="baris">
                        <td class="m-0 p-0 text-center align-middle">
                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center no" name="no[]" readonly value="<?php echo e($loop->iteration); ?>">
                        </td>
                        <td class="m-0 p-0 photo-cell text-center align-middle">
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
                        <td class="m-0 p-0 align-middle  text-center">
                            <div class="d-flex flex-wrap gap-1 p-1 justify-content-center">
                                
                                <img src="<?php echo e(asset('assets/images/no-photos.jpg')); ?>" style="width:60px;height:60px;object-fit:cover;border-radius:4px;">
                            </div>
                        </td>
                        <td class="m-0 p-0 text-center align-middle">
                            
                            <input type="text"
                                class="form-control form-control-sm fs-6 text-start product_name"
                                name="product_name[]"
                                value="<?php echo e($item->Product); ?>"
                                title="<?php echo e($item->Product); ?>"
                                size="<?php echo e($productSize); ?>"
                                style="width:auto; display:inline-block;"
                                readonly>
                        </td>
                        <td class="m-0 p-0 text-center align-middle">
                            
                            <input type="text"
                                class="form-control form-control-sm fs-6 text-start prodchinesename"
                                name="prodchinesename[]"
                                value="<?php echo e($item->ProdChinese); ?>"
                                title="<?php echo e($item->ProdChinese); ?>"
                                size="<?php echo e($prodChineseSize); ?>"
                                style="width:auto; display:inline-block;"
                                readonly>
                        </td>
                        <td class="m-0 p-0 text-center align-middle">
                            <input type="text" inputmode="decimal" class="form-control form-control-sm fs-6 w-100 text-center qty js-num" name="qty[]" value="<?php echo e($item->Qty); ?>" readonly>
                        </td>
                        <td class="m-0 p-0 text-center align-middle">
                            <select class="selectpicker w-100 unit" name="unit[]" data-container="body" data-style="btn-default" disabled>
                                <option value=""></option>
                                <?php $__currentLoopData = $listuom; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option <?php echo e($item->Unit == $uom->ID ? 'selected' : ''); ?> value="<?php echo e($uom->ID); ?>"><?php echo e($uom->SW); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </td>
                        
                        <td class="m-0 p-0 text-center align-middle">
                            <select class="selectpicker w-100 currency" name="currency[]" data-container="body" data-style="btn-default" disabled>
                                <option value=""></option>
                            </select>
                        </td>

                        
                        <td class="m-0 p-0 text-center align-middle">
                            <input type="text" inputmode="decimal" class="form-control form-control-sm fs-6 w-100 text-center price js-num" name="price[]" value="" disabled>
                        </td>
                        
                        <?php if(session('LevelUser') == "Superuser"): ?>
                        
                        <td class="m-0 p-0 text-center align-middle">
                            <input type="text" class="form-control form-control-sm fs-6 w-100 text-center supplier" name="supplier[]" value="" disabled>
                        </td>
                        <?php endif; ?>

                        
                        <td class="m-0 p-0 align-middle">
                            
                            <input type="text"
                                class="form-control form-control-sm fs-6 text-start note"
                                name="note[]"
                                value="<?php echo e($item->NotePI); ?>"
                                title="<?php echo e($item->NotePI); ?>"
                                size="<?php echo e($noteSize); ?>"
                                style="width:auto; display:inline-block;">
                        </td>

                        
                        <td class="m-0 p-0 align-middle data-cell">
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
                                    <?php echo e(__('labels.no_data_yet')); ?>

                                <?php endif; ?>
                            </div>
                            <input type="hidden" name="existing_data_json[]" value='<?php echo e($item->Data ?? ''); ?>'>
                        </td>

                        
                        <td class="m-0 p-0 align-middle" style="min-width:120px; text-align:center;">
                            <?php echo e(__('labels.no_supplier_data_yet')); ?>

                        </td>
                        <td class="m-0 p-0 text-center">
                            <button type="button" class="btn btn-danger btn-sm delete">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endif; ?>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>                
        </table>
        <div id="addRowContainer" class="text-left mt-2">
            <button type="button" class="btn btn-light btn-sm border" onclick="newRow()" disabled id="newrow">
                <i class="fas fa-plus"></i> <?php echo e(__('labels.add_row')); ?>

            </button>
        </div>
    </div>
</form><?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseInquiry/show.blade.php ENDPATH**/ ?>