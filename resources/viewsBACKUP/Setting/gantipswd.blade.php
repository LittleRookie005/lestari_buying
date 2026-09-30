<!DOCTYPE html>
<html lang="en" class="light-style layout-wide customizer-hide" dir="ltr" data-theme="theme-default" data-assets-path="../../assets/" data-template="vertical-menu-template">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <title>Ganti Password</title>
        <meta name="description" content="" />

        @include('layouts.stylesheet')
        <!-- Vendor -->
        <link rel="stylesheet" href="../../assets/vendor/libs/@form-validation/umd/styles/index.min.css" />
        <!-- Page CSS -->
        <!-- Page -->
        <link rel="stylesheet" href="../../assets/vendor/css/pages/page-auth.css" />
        <style>
            .authentication-wrapper {
                background: url('{{ asset('assets/images/background.png') }}') no-repeat center 75%;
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
        <div class="bs-toast toast bg-dark toast-placement-ex top-20 end-0 m-3" id="myToast">
            <div class="toast-header">
                <strong class="me-auto"><i class="bi-gift-fill"></i> Perhatian!</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                Password baru tidak boleh sama dengan password lama dan user name</a>
            </div>
        </div>        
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
                                    <img src="{{ asset('assets/images/favicon.png') }}" width="32" height="22" alt="logo">
                                </span>
                                <span class="app-brand-text demo text-body fw-bold ms-1">PT. Lestari Mulia Sentosa</span>
                            </a>
                        </div>
                        <!-- /Logo -->
                        <form id="formAuthentication" class="mb-3" action="/" method="POST">
                            <div class="mb-4 text-center fs-4 fw-bold"> Ganti Password </div>
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" disabled value="{{ Auth::user()->name }}"/>
                                <input type="hidden" name="name" id="name" value="{{ Auth::user()->name }}"/>
                                <input type="hidden" name="id" id="id" value="{{ Auth::user()->id }}" />
                            </div>
                            <div class="mb-3 form-password-toggle">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label" for="password">Password Lama</label>
                                </div>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="password" class="form-control" name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password"/>
                                    <span class="input-group-text cursor-pointer">
                                        <i class="ti ti-eye-off"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="mb-3 form-password-toggle">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label" for="password">Password Baru</label>
                                </div>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="passwordbaru" class="form-control" name="passwordbaru" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password"/>
                                    <span class="input-group-text cursor-pointer">
                                        <i class="ti ti-eye-off"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="mb-3 form-password-toggle">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label" for="password">Konfirmasi Password</label>
                                </div>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="passwordbaru2" class="form-control" name="passwordbaru2" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password"/>
                                    <span class="input-group-text cursor-pointer">
                                        <i class="ti ti-eye-off"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="mb-2 d-flex gap-2">
                                <button class="btn btn-primary d-grid w-100" type="submit">Save Changes</button>
                                <button type="reset" class="btn btn-outline-secondary" onclick="window.location.reload()">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- /Register -->
            </div>
        </div>
        <!-- / Content -->

        <!-- Core JS -->
        @include('layouts.javascript')
        <!-- endbuild -->

        <!-- Vendors JS -->
        {{-- <script src="../../assets/vendor/libs/@form-validation/umd/bundle/popular.min.js"></script>
        <script src="../../assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js"></script>
        <script src="../../assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js"></script> --}}

        <!-- Page JS -->
        {{-- <script src="../../assets/js/pages-auth.js"></script> --}}
        <script>
            $(document).ready(function() {

                $("#myToast").toast({
                    delay: 2500
                });
                $("#myToast").toast("show");

            });          

            $('#formAuthentication').on('submit', function (e) {
                e.preventDefault();
                proses();
            });

            function proses() {
                var name = $("#username").val();
                var password = $("#password").val();

                var passwordbaru = $("#passwordbaru").val();
                var passwordbaru2 = $("#passwordbaru2").val();

                // var token = $('meta[name="csrf-token"]').attr('content');

                if (password == passwordbaru) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Oops...',
                        text: 'password lama dan baru tidak boleh sama !',
                        confirmButtonColor: "#913030"
                    });
                } else if (password.length == "" || passwordbaru.length == "") {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Oops...',
                        text: 'kolom password tidak boleh kosong !',
                        confirmButtonColor: "#913030"
                    });
                } else if (passwordbaru != passwordbaru2) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Oops...',
                        text: 'Confirmation Password Baru Salah !',
                        confirmButtonColor: "#913030"
                    });
                } else if (name.toLowerCase() == passwordbaru.toLowerCase()) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Oops...',
                        text: 'password tidsak boleh sama dengan nama !',
                        confirmButtonColor: "#913030"
                    });
                } else {

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    var id = $("#id").val();
                    var formData = $('#formAuthentication').serialize();                    

                    var ajaxurl = '/gantipswd/' + id;
                    $.ajax({
                        url: ajaxurl,
                        type: "PUT",
                        dataType: "JSON",
                        cache: false,
                        data: formData,

                        success:function(response){
                            if (response.success) {

                                if (response.message == 'pswsalah') {
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Input Gagal!',
                                        text: 'Password lama salah!',
                                        confirmButtonColor: "#913030"
                                    });
                                    $("#password").val();
                                } else {
                                    Swal.fire({
                                            icon: 'success',
                                            title: 'Success',
                                            text: 'Ganti Password Berhasil!',
                                            confirmButtonColor: "#913030"
                                        })
                                        .then(function() {
                                            window.location.href = "/logout";
                                        });
                                }
                            } else {
                                Swal.fire({
                                        icon: 'error',
                                        title: 'Error!',
                                        text: 'silahkan coba lagi!',
                                        confirmButtonColor: "#913030"
                                    })
                                    .then(function() {
                                        window.location.href = "/gantipswd";
                                    });
                            }
                            console.log(response);
                        },
                    });
                }
            }
        </script>
    </body>
</html>