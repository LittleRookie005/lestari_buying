@php
    if (session('LevelUser') == "Supplier") {
        $judul = $title;
    }else{
        $judul = "LMS | " . $title;
    }
@endphp
<!DOCTYPE html>

<html lang="en" class="light-style layout-menu-fixed layout-wide" dir="ltr"
  data-theme="theme-default"
  data-assets-path="{{ asset('assets') }}/"
  data-template="horizontal-menu-template">
<head>
    <meta charset="utf-8" />
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    {{-- <title>LMS | {{ $title }} </title> --}}
    <title>{{ $judul }} </title>
    <meta name="description" content="LMS">
    <meta name="keywords" content="LMS ">

    @include('layouts.stylesheet')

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
    @yield('css')
</head>
<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
        <div class="layout-container">
            <!-- Navbar -->
            @include('layouts.navbar')
            <!-- / Navbar -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Menu -->
                        @include('layouts.menu')
                    <!-- / Menu -->

                    <!-- Content -->
                    {{-- <div class="container-fluid flex-grow-1 container-p-y"> --}}
                    <div class="container-fluid flex-grow-1 container-p-y" style="padding-top: 65px !important;">
                        @yield('Dashboard')
                        @yield('container')
                    </div>
                    <!--/ Content -->

                    <!-- Footer -->
                    @include('layouts.footer')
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

    @include('layouts.javascript')
    @yield('script')
</body>
</html>