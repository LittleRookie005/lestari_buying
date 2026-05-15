<!DOCTYPE html>
<html lang="en" class="light-style layout-wide customizer-hide" dir="ltr" data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>" />
        <title>Login Akun</title>
        <meta name="description" content="" />

        <?php echo $__env->make('layouts.stylesheet', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <!-- Vendor -->
        <link rel="stylesheet" href="../../assets/vendor/libs/@form-validation/umd/styles/index.min.css" />
        <!-- Page CSS -->
        <!-- Page -->
        <link rel="stylesheet" href="../../assets/vendor/css/pages/page-auth.css" />
        <style>
            .authentication-wrapper {
                background: url('<?php echo e(asset('assets/images/background.png')); ?>') no-repeat center 75%;
                background-size: cover;
                min-height: 100vh;
            }

            /* Mobile */
            @media (max-width: 768px) {
                .authentication-wrapper {
                    background-position: 20% center; /* geser ke kiri (area perhiasan) */
                }
            }
            
        </style>
    </head>
    <body>
        <!-- Content -->
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner py-4">
                <!-- Login -->
                <div class="card">
                    <div class="card-body">
                        <!-- Logo -->
                        <div class="app-brand justify-content-center mb-4 mt-2">
                            <a href="/" class="app-brand-link gap-2">
                                <span class="app-brand-logo demo">
                                    <img src="<?php echo e(asset('assets/images/favicon.png')); ?>" width="32" height="22" alt="logo">
                                </span>
                                <span id="company-name" class="app-brand-text demo text-body fw-bold ms-1">PT. Lestari Mulia Sentosa</span>
                            </a>
                        </div>
                        <!-- /Logo -->
                        
                        <form id="formAuthentication" class="mb-3" action="/" method="POST">
                            <input type="hidden" id="prev" value="<?php echo e($prev); ?>">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" autofocus />
                            </div>
                            <div class="mb-3 form-password-toggle">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label" for="password">Password</label>
                                    
                                </div>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="password" class="form-control" name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" />
                                    <span class="input-group-text cursor-pointer">
                                        <i class="ti ti-eye-off"></i>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <button class="btn btn-primary d-grid w-100" type="submit">Sign in</button>
                            </div>
                        </form>
                        
                    </div>
                </div>
                <!-- /Register -->
            </div>
        </div>
        <!-- / Content -->

        <!-- Core JS -->
        <?php echo $__env->make('layouts.javascript', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <!-- endbuild -->

        <!-- Vendors JS -->
        

        <!-- Page JS -->
        
        <script>
            // $('#username').on('blur', function () {
            //     let username = $(this).val().trim().toLowerCase();

            //     if (username === 'cinyie') {
            //         $('#company-name').text('Cinyie Jewellry Equipment Indonesia PT');
            //     } else {
            //         $('#company-name').text('PT. Lestari Mulia Sentosa');
            //     }
            // });

            $('#formAuthentication').on('submit', function (e) {
                e.preventDefault();
                proses();
            });

            function proses() {
                var name = $("#username").val();
                var password = $("#password").val();
                var prev = $("#prev").val();
                var connection = $('#connection').val()
                var token = $('meta[name="csrf-token"]').attr('content');

                if(name.length == "") {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Oops...',
                        text: 'Nama Wajib Diisi !',
                        confirmButtonColor: "#913030"
                    });
                } else if(password.length == "") {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Oops...',
                        text: 'Password Wajib Diisi !',
                        confirmButtonColor: "#913030"
                    });
                } else {

                    $.ajax({
                        url: "<?php echo e(route('login.check_login')); ?>",
                        type: "POST",
                        dataType: "JSON",
                        cache: false,
                        data: {
                            "name": name,
                            "password": password,
                            "prev": prev,
                            "_token": token
                        },

                        success:function(response){
                            if (response.success) {

                                if(response.message=='resetpassword'){
                                    window.location.href = "/gantipswd";
                                }
                                else if(response.message=='NonActive'){
                                    Swal.fire({
                                    icon: 'error',
                                    title: 'Errorl!!',
                                    text: 'User Sudah Tidak Aktif!!',
                                    confirmButtonColor: "#913030"
                                    })
                                    .then (function() {
                                        window.location.href = "/logout";
                                    });
                                    
                                }
                                else{
                                    window.location.href = response.message;
                                }                            
                            } 
                            else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Login Gagal!',
                                    text: 'silahkan coba lagi!'
                                })
                                .then (function() {
                                    window.location.href = "/";
                                });
                            }
                            // console.log(response);
                        },
                        // error: function(xhr) {
                        //     let message = xhr?.responseJSON?.message == undefined ? "Server Error" : xhr?.responseJSON?.message
                        //     Swal.fire({
                        //         icon: 'error',
                        //         title: 'Oops...',
                        //         text: message,
                        //     })
                        //     return;
                        // }
                        // ,
                        // error:function(response){
                        //     Swal.fire({
                        //         icon: 'error',
                        //         title: 'Login Gagal!!',
                        //         text: 'silahkan coba lagi!!',
                        //         confirmButtonColor: "#913030"
                        //     })
                        //     .then (function() {
                        //         window.location.href = "/";
                        //     });
                        //     console.log(response);
                        // }
                    });
                }
            }
        </script>
    </body>
</html><?php /**PATH /var/www/lestari_buying/resources/views/login.blade.php ENDPATH**/ ?>