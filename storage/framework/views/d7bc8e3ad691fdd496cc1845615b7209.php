
<?php
    $allSteps = ['PI','SO','PIF','RFQ','QTN','PO','INV','SJ','DONE'];
    $stepLabels = ['PI'=>'P','SO'=>'S','PIF'=>'F','RFQ'=>'R','QTN'=>'Q','PO'=>'O','INV'=>'I','SJ'=>'S','DONE'=>'✓'];
    $stepNames = ['PI'=>__('labels.purchase_info'),'SO'=>__('labels.purchase_info_supplier'),'PIF'=>__('labels.rpi_final'),'RFQ'=>__('labels.rfq'),'QTN'=>__('labels.quotation'),'PO'=>__('labels.po'),'INV'=>__('labels.invoice'),'SJ'=>__('labels.delivery_note'),'DONE'=>__('labels.done')];
    $module = $module ?? 'PI';
    $lastStep = $lastStep ?? $module;
    $startIdx = array_search($module, $allSteps) ?: 0;
    $currentIdx = array_search($lastStep, $allSteps);
    if ($currentIdx === false) $currentIdx = $startIdx;
    $visibleSteps = array_slice($allSteps, $startIdx);
    $progressLabel = $stepNames[$lastStep] ?? '';
?>
<div class="prog-dots" title="<?php echo e($progressLabel); ?>">
    <?php $__currentLoopData = $visibleSteps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $stepIdx = array_search($step, $allSteps);
            $dotClass = $stepIdx < $currentIdx ? 'prog-dot-done' : ($stepIdx == $currentIdx ? 'prog-dot-current' : 'prog-dot-wait');
            $lineClass = $stepIdx < $currentIdx ? 'prog-line-done' : '';
        ?>
        <span class="prog-dot <?php echo e($dotClass); ?>" title="<?php echo e($stepNames[$step] ?? ''); ?>"><?php echo e($stepLabels[$step] ?? ''); ?></span>
        <?php if(!$loop->last): ?><span class="prog-line <?php echo e($lineClass); ?>"></span><?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <span class="prog-text <?php echo e($lastStep === 'DONE' ? 'prog-text-done' : ''); ?>"><?php echo e($progressLabel); ?></span>
</div><?php /**PATH /var/www/lestari_buying/resources/views/components/_progress_dots.blade.php ENDPATH**/ ?>