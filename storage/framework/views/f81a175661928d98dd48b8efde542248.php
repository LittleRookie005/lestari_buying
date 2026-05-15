<ul class="menu-sub">
    <?php $__currentLoopData = $childs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <li class="menu-item">
        <a href="<?php echo e(url('/'.$child->Patch)); ?>" class="menu-link py-1 <?php if(count($child->childs)): ?> menu-toggle <?php endif; ?> ">
            
            <?php echo $child->Name; ?>

        </a>
        <?php if(count($child->childs)): ?>
        <?php echo $__env->make('layouts.menuChild',['childs' => $child->childs], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endif; ?>

    </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul><?php /**PATH /var/www/lestari_buying/resources/views/layouts/menuChild.blade.php ENDPATH**/ ?>