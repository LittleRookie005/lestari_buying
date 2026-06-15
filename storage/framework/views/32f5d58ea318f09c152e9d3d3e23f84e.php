



<?php if($deliveryData->late_count > 0 || $deliveryData->soon_count > 0 || $deliveryData->transit_count > 0): ?>
<div class="dash-card" style="margin-bottom:1.25rem;">
    <div class="dash-card-header"><div class="dash-card-title"><i class="fa-solid fa-bell"></i> Delivery Alerts</div></div>
    <div style="padding:0;">
        <?php $__currentLoopData = $deliveryData->late; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $po): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="alert-row">
            <div class="alert-indicator alert-ind-red"></div>
            <div class="alert-main">
                <div class="alert-top"><span class="code-chip chip-purple"><?php echo e($po->SW); ?></span><span class="sup-text"><?php echo e($po->Supplier); ?></span></div>
                <div class="alert-bot">Target: <?php echo e(\Carbon\Carbon::parse($po->DeliveryDate)->format('d M')); ?> · <?php echo e(number_format($po->GrandTotal ?? 0, 0, '.', ',')); ?></div>
            </div>
            <div class="alert-badge alert-badge-late"><i class="fa-solid fa-triangle-exclamation fa-xs"></i> <?php echo e(abs($po->days_left)); ?>d terlambat</div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php $__currentLoopData = $deliveryData->soon; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $po): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="alert-row">
            <div class="alert-indicator alert-ind-amber"></div>
            <div class="alert-main">
                <div class="alert-top"><span class="code-chip chip-purple"><?php echo e($po->SW); ?></span><span class="sup-text"><?php echo e($po->Supplier); ?></span></div>
                <div class="alert-bot">Target: <?php echo e(\Carbon\Carbon::parse($po->DeliveryDate)->format('d M')); ?> · <?php echo e(number_format($po->GrandTotal ?? 0, 0, '.', ',')); ?></div>
            </div>
            <div class="alert-badge alert-badge-soon"><i class="fa-solid fa-clock fa-xs"></i> <?php echo e($po->days_left); ?>d lagi</div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <?php $__currentLoopData = $deliveryData->transit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $po): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="alert-row">
            <div class="alert-indicator alert-ind-blue"></div>
            <div class="alert-main">
                <div class="alert-top"><span class="code-chip chip-purple"><?php echo e($po->SW); ?></span><span class="sup-text"><?php echo e($po->Supplier); ?></span></div>
                <div class="alert-bot">SJ: <?php echo e($po->sj_code ?? '-'); ?> · Dikirim <?php echo e(isset($po->sj_date) ? \Carbon\Carbon::parse($po->sj_date)->format('d M') : '-'); ?></div>
            </div>
            <div class="alert-badge alert-badge-transit"><i class="fa-solid fa-truck fa-xs"></i> Dalam kirim</div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php endif; ?><?php /**PATH /var/www/lestari_buying/resources/views/components/_delivery_alerts.blade.php ENDPATH**/ ?>