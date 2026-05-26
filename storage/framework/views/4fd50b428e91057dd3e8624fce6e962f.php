<?php
    if (session('LevelUser') == "Supplier") {
        $judul = $title;
    }else{
        $judul = "LMS | " . $title;
    }
?>
<!DOCTYPE html>

<html lang="en" class="light-style layout-menu-fixed layout-wide" dir="ltr"
  data-theme="theme-default"
  data-assets-path="<?php echo e(asset('assets')); ?>/"
  data-template="horizontal-menu-template">
<head>
    <meta charset="utf-8" />
    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    
    <title><?php echo e($judul); ?> </title>
    <meta name="description" content="LMS">
    <meta name="keywords" content="LMS ">

    <?php echo $__env->make('layouts.stylesheet', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <style>
        /* Brand wrapper */
        .app-brand-custom {
            min-height: 72px;
            height: 72px;
            display: flex;
            align-items: center;
            padding-left: 12px; /* 🔥 geser ke kanan */
        }

        /* Link brand */
        .app-brand-link {
            display: flex;
            align-items: center;
        }

        /* Logo wrapper */
        .app-brand-logo {
            display: flex;
            align-items: center;
            overflow: visible !important;
        }

        /* Logo image */
        .app-logo {
            height: 45px;
            width: auto;
            max-height: none;
        }

    </style>
    <?php echo $__env->yieldContent('css'); ?>
</head>
<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
        <div class="layout-container">
            <!-- Navbar -->
            <?php echo $__env->make('layouts.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <!-- / Navbar -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Menu -->
                        <?php echo $__env->make('layouts.menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <!-- / Menu -->

                    <!-- Content -->
                    
                    <div class="container-fluid flex-grow-1 container-p-y" style="padding-top: 65px !important;">
                        <?php echo $__env->yieldContent('Dashboard'); ?>
                        <?php echo $__env->yieldContent('container'); ?>
                    </div>
                    <!--/ Content -->

                    <!-- Footer -->
                    <?php echo $__env->make('layouts.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!--/ Content wrapper -->
            </div>
        <!--/ Layout container -->
        </div>
    </div>

    <!-- Overlay -->
    <div class="layout-overlay layout-menu-toggle"></div>

    <!-- Drag Target Area To SlideIn Menu On Small Screens -->
    <div class="drag-target"></div>

    <!--/ Layout wrapper -->

    <?php echo $__env->make('layouts.javascript', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->yieldContent('script'); ?>
</body>
</html><?php /**PATH /var/www/lestari_buying/resources/views/layouts/app.blade.php ENDPATH**/ ?>