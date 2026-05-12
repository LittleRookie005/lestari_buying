@extends('layouts.app')

@section('css')
@endsection

@section('container')
{{-- <div class="row">
<!-- Website Analytics -->
    <!-- Berita dan Artikel -->
    <div class="col-lg-3 col-sm-6 mb-4">
        <a href="/Admin/Manajemen-Konten/Berita-Update" class="text-decoration-none" target="_blank">
            <div class="card card-border-shadow-primary h-100">
                <div class="card-body">
                <div class="d-flex align-items-center mb-2 pb-1">
                    <div class="avatar me-2">
                    <span class="avatar-initial rounded bg-label-primary">
                        <i class="ti ti-news ti-md"></i>
                    </span>
                    </div>
                    <h4 class="ms-1 mb-0"></h4>
                </div>
                <p class="mb-1">Berita dan Artikel</p>
                <p class="mb-0">
                    <small class="text-muted">Total data berita dan artikel</small>
                </p>
                </div>
            </div>
        </a>
    </div>

    <!-- Layanan -->
    <div class="col-lg-3 col-sm-6 mb-4">
        <a href="/Admin/Profile-Layanan/Layanan" class="text-decoration-none" target="_blank">
            <div class="card card-border-shadow-success h-100">
                <div class="card-body">
                <div class="d-flex align-items-center mb-2 pb-1">
                    <div class="avatar me-2">
                    <span class="avatar-initial rounded bg-label-success">
                        <i class="ti ti-briefcase ti-md"></i>
                    </span>
                    </div>
                    <h4 class="ms-1 mb-0"></h4>
                </div>
                <p class="mb-1">Layanan</p>
                <p class="mb-0">
                    <small class="text-muted">Total layanan dipublikasikan</small>
                </p>
                </div>
            </div>
        </a>
    </div>

    <!-- File & Dokumen -->
    <div class="col-lg-3 col-sm-6 mb-4">
        <a href="javascript:void(0)" class="text-decoration-none">
            <div class="card card-border-shadow-info h-100">
                <div class="card-body">
                <div class="d-flex align-items-center mb-2 pb-1">
                    <div class="avatar me-2">
                    <span class="avatar-initial rounded bg-label-info">
                        <i class="ti ti-file-text ti-md"></i>
                    </span>
                    </div>
                    <h4 class="ms-1 mb-0"></h4>
                </div>
                <p class="mb-1">File & Dokumen</p>
                <p class="mb-0">
                    <small class="text-muted">Total file dan dokumen</small>
                </p>
                </div>
            </div>
        </a>
    </div>

    <!-- Galeri -->
    <div class="col-lg-3 col-sm-6 mb-4">
        <a href="/Admin/Manajemen-Konten/Galeri" class="text-decoration-none" target="_blank">
            <div class="card card-border-shadow-warning h-100">
                <div class="card-body">
                <div class="d-flex align-items-center mb-2 pb-1">
                    <div class="avatar me-2">
                    <span class="avatar-initial rounded bg-label-warning">
                        <i class="ti ti-photo ti-md"></i>
                    </span>
                    </div>
                    <h4 class="ms-1 mb-0"></h4>
                </div>
                <p class="mb-1">Galeri</p>
                <p class="mb-0">
                    <small class="text-muted">Total gambar galeri</small>
                </p>
                </div>
            </div>
        </a>
    </div>

    <!-- Rekening -->
    <div class="col-lg-3 col-sm-6 mb-4">
        <a href="javascript:void(0)" class="text-decoration-none">
            <div class="card card-border-shadow-danger h-100">
                <div class="card-body">
                <div class="d-flex align-items-center mb-2 pb-1">
                    <div class="avatar me-2">
                    <span class="avatar-initial rounded bg-label-danger">
                        <i class="ti ti-credit-card ti-md"></i>
                    </span>
                    </div>
                    <h4 class="ms-1 mb-0"></h4>
                </div>
                <p class="mb-1">Rekening</p>
                <p class="mb-0">
                    <small class="text-muted">Total rekening terdaftar</small>
                </p>
                </div>
            </div>
        </a>
    </div>

    <!-- Staff & Team -->
    <div class="col-lg-3 col-sm-6 mb-4">
        <a href="javascript:void(0)" class="text-decoration-none">
            <div class="card card-border-shadow-secondary h-100">
                <div class="card-body">
                <div class="d-flex align-items-center mb-2 pb-1">
                    <div class="avatar me-2">
                    <span class="avatar-initial rounded bg-label-secondary">
                        <i class="ti ti-users ti-md"></i>
                    </span>
                    </div>
                    <h4 class="ms-1 mb-0"></h4>
                </div>
                <p class="mb-1">Staff & Team</p>
                <p class="mb-0">
                    <small class="text-muted">Total staf dan tim</small>
                </p>
                </div>
            </div>
        </a>
    </div>

    <!-- Video Youtube -->
    <div class="col-lg-3 col-sm-6 mb-4">
        <a href="/Admin/Manajemen-Konten/Video" class="text-decoration-none" target="_blank">
            <div class="card card-border-shadow-dark h-100">
                <div class="card-body">
                <div class="d-flex align-items-center mb-2 pb-1">
                    <div class="avatar me-2">
                    <span class="avatar-initial rounded bg-label-dark">
                        <i class="ti ti-brand-youtube ti-md"></i>
                    </span>
                    </div>
                    <h4 class="ms-1 mb-0"></h4>
                </div>
                <p class="mb-1">Video Youtube</p>
                <p class="mb-0">
                    <small class="text-muted">Total video tersedia</small>
                </p>
                </div>
            </div>
        </a>
    </div>

    <!-- Agenda -->
    <div class="col-lg-3 col-sm-6 mb-4">
        <a href="/Admin/Manajemen-Konten/Event-Agenda" class="text-decoration-none" target="_blank">
            <div class="card card-border-shadow-primary h-100">
                <div class="card-body">
                <div class="d-flex align-items-center mb-2 pb-1">
                    <div class="avatar me-2">
                    <span class="avatar-initial rounded bg-label-primary">
                        <i class="ti ti-calendar-event ti-md"></i>
                    </span>
                    </div>
                    <h4 class="ms-1 mb-0"></h4>
                </div>
                <p class="mb-1">Agenda Kegiatan</p>
                <p class="mb-0">
                    <small class="text-muted">Total agenda kegiatan</small>
                </p>
                </div>
            </div>
        </a>
    </div>
</div> --}}
<!--/ Website Analytics -->
@endsection

@section('script')
<script>
    let cardColor, shadeColor, labelColor, headingColor, barBgColor, borderColor;

    if (isDarkStyle) {
        cardColor = config.colors_dark.cardColor;
        labelColor = config.colors_dark.textMuted;
        headingColor = config.colors_dark.headingColor;
        shadeColor = 'dark';
        barBgColor = '#8692d014';
        borderColor = config.colors_dark.borderColor;
    } else {
        cardColor = config.colors.cardColor;
        labelColor = config.colors.textMuted;
        headingColor = config.colors.headingColor;
        shadeColor = '';
        barBgColor = '#4b465c14';
        borderColor = config.colors.borderColor;
    }

</script>
@endsection