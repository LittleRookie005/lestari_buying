
<?php
    $chinesePhotos = json_decode($item->PhotoSupplier ?? '[]', true);
    if (!is_array($chinesePhotos)) $chinesePhotos = $item->PhotoSupplier ? [$item->PhotoSupplier] : [];
?>
<tr data-ordinal="<?php echo e($i); ?>"
    data-link-id="<?php echo e($item->LinkID); ?>"
    data-link-ord="<?php echo e($item->LinkOrd); ?>"
    data-type="<?php echo e($poType); ?>">

    <td><span class="item-no-badge"><?php echo e($i); ?></span></td>
    <td><span class="quo-tag">QUO #<?php echo e($item->LinkID); ?>-<?php echo e($item->LinkOrd); ?></span></td>

    <td>
        <?php if($item->PhotoPI): ?>
            <img class="photo-thumb"
                 src="<?php echo e(asset('upload/PurchaseInquiry/Photo/' . $item->PhotoPI)); ?>"
                 onclick="openLb(this.src)"
                 onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
        <?php else: ?>
            <div class="no-photo"><?php echo e(__('labels.no_photo')); ?></div>
        <?php endif; ?>
    </td>
    <td>
        <?php $__empty_1 = true; $__currentLoopData = $chinesePhotos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <img class="photo-thumb"
                 src="<?php echo e(asset('upload/SupplierOffer/Photo/' . $photo)); ?>"
                 onclick="openLb(this.src)"
                 onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="no-photo"><?php echo e(__('labels.no_photo')); ?></div>
        <?php endif; ?>
    </td>

    <td class="td-l"><input class="tbl-inp item-product" readonly value="<?php echo e($item->Product); ?>"></td>
    <td class="td-l"><input class="tbl-inp item-chinese" readonly value="<?php echo e($item->ProductChinese); ?>"></td>
    <td>
        <input type="text" inputmode="decimal" style="text-align:center" class="tbl-inp item-qty js-num"
               value="<?php echo e($item->Qty); ?>" oninput="recalcTotal(this)" readonly>
    </td>
    <td>
        <select class="tbl-sel item-uom" disabled>
            <?php $__currentLoopData = $listuom; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($uom->SW); ?>" <?php echo e($uom->SW === $item->UnitSW ? 'selected' : ''); ?>><?php echo e($uom->SW); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </td>
    <td>
        <select class="tbl-sel item-currency" disabled>
            <?php $__currentLoopData = $listcurrency; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cur): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($cur->SW); ?>" <?php echo e($cur->SW === $item->CurrencySW ? 'selected' : ''); ?>><?php echo e($cur->SW); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </td>
    <td>
        <input type="text" inputmode="decimal" style="text-align:right" class="tbl-inp item-price js-num"
               value="<?php echo e($item->Price); ?>" oninput="recalcTotal(this)" readonly>
    </td>
    <td>
        <input type="text" style="text-align:right" class="tbl-inp item-total total-cell js-num"
               readonly value="<?php echo e(number_format($item->Total, 2, '.', '')); ?>">
    </td>
    <?php if(in_array(session('LevelUser'), ['Superuser', 'Supplier'])): ?>
        <td class="td-l">
            <input class="tbl-inp item-supplier" value="<?php echo e($item->Supplier); ?>" readonly>
        </td>
    <?php endif; ?>
    <td class="td-l">
        <input class="tbl-inp item-note" value="<?php echo e($item->Note ?? ''); ?>"
               <?php echo e($mode === 'sent' ? 'readonly' : ''); ?> placeholder="<?php echo e(__('labels.ph_optional')); ?>">
    </td>
    <td>
        <?php if($mode !== 'sent'): ?>
        <button type="button" class="btn-del-row" onclick="removeItemRow(this)">
            <i class="fa-solid fa-trash"></i>
        </button>
        <?php endif; ?>
    </td>
</tr>
<?php /**PATH /var/www/lestari_buying/resources/views/Buying/PurchaseOrder/_item_row.blade.php ENDPATH**/ ?>