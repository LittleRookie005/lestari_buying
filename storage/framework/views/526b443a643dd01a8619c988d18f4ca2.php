<!-- Favicon -->

<?php if(session('LevelUser') == 'Supplier'): ?>
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo asset('assets/images/favicon_supplier.png'); ?>">
<?php else: ?>
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo asset('assets/images/favicon.png'); ?>">
<?php endif; ?>

<!-- Fonts -->
<link href="<?php echo e(asset('assets/css/font.css')); ?>" rel="stylesheet"/>

<!-- Icons -->
<link rel="stylesheet" href="<?php echo e(asset('assets/vendor/fonts/fontawesome.css')); ?>" />
<link rel="stylesheet" href="<?php echo e(asset('assets/vendor/fonts/tabler-icons.css')); ?>" />
<link rel="stylesheet" href="<?php echo e(asset('assets/vendor/fonts/flag-icons.css')); ?>" />

<!-- Core CSS -->
<link rel="stylesheet" href="<?php echo e(asset('assets/vendor/css/rtl/core.css')); ?>" class="template-customizer-core-css" />
<link rel="stylesheet" href="<?php echo e(asset('assets/vendor/css/rtl/theme-default.css')); ?>" class="template-customizer-theme-css" />
<link rel="stylesheet" href="<?php echo e(asset('assets/css/demo.css')); ?>" />

<!-- Vendors CSS -->
<link rel="stylesheet" href="<?php echo e(asset('assets/vendor/libs/node-waves/node-waves.css')); ?>" />
<link rel="stylesheet" href="<?php echo e(asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')); ?>" />
<link rel="stylesheet" href="<?php echo e(asset('assets/vendor/libs/typeahead-js/typeahead.css')); ?>" />
<link rel="stylesheet" href="<?php echo e(asset('assets/vendor/libs/apex-charts/apex-charts.css')); ?>" />
<link rel="stylesheet" href="<?php echo e(asset('assets/vendor/libs/swiper/swiper.css')); ?>" />
<link rel="stylesheet" href="<?php echo e(asset('assets/vendor/libs/sweetalert2/sweetalert2.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('assets/vendor/libs/bootstrap-select/bootstrap-select.css')); ?>" />
<link rel="stylesheet" href="<?php echo e(asset('assets/vendor/libs/dropzone/dropzone.css')); ?>" />

<link rel="stylesheet" href="<?php echo asset('assets/css/lightbox/lightbox.css'); ?>">

<!-- Page CSS -->
<link rel="stylesheet" href="<?php echo e(asset('assets/vendor/css/pages/cards-advance.css')); ?>" />

<!-- Helpers -->
<script src="<?php echo e(asset('assets/vendor/js/helpers.js')); ?>"></script>

<!-- Template customizer -->
<script src="<?php echo e(asset('assets/vendor/js/template-customizer.js')); ?>"></script>

<!-- Theme config -->
<script src="<?php echo e(asset('assets/js/config.js')); ?>"></script>

<?php /**PATH /var/www/lestari_buying/resources/views/layouts/stylesheet.blade.php ENDPATH**/ ?>