@php
    // if (session('LevelUser') == "Supplier") {
    //     $logo = "favicon_supplier.png";
    //     $company_name = "Cinyie Jewellry Equipment Indonesia PT";
    // }else{
    //     $logo = "favicon.png";
    //     $company_name = "Lestari Mulia Sentosa";
    // }
@endphp
<nav class="layout-navbar navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar">
    <div class="container-fluid">
    <div class="navbar-brand app-brand demo d-none d-xl-flex py-0 me-4 app-brand-custom">
        <a href="/" class="app-brand-link gap-2">
            <span class="app-brand-logo demo">
                <img 
                    src="{!! asset('assets/images/' . session('Logo')) !!}"
                    alt="Logo"
                    width="25"
                    height="25"
                    class="app-logo"
                    id="app-logo"
                />
            </span>
            <span class="app-brand-text demo menu-text fw-bold">{{ session('Company') }}</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-xl-none">
        <i class="ti ti-x ti-sm align-middle"></i>
        </a>
    </div>

    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
        <i class="ti ti-menu-2 ti-sm"></i>
        </a>
    </div>

    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
        <ul class="navbar-nav flex-row align-items-center ms-auto">
        <!-- Language -->
        <li class="nav-item dropdown-language dropdown me-2 me-xl-0">
            <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                <i class="ti ti-language rounded-circle ti-md"></i>
                <span class="align-middle ms-1">{{ ['en' => 'EN', 'zh' => '中文', 'id' => 'ID'][App::getLocale()] ?? 'EN' }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item {{ App::getLocale() == 'id' ? 'active' : '' }}"
                    href="{{ route('lang.switch', 'id') }}">
                        <span class="fi fi-id fis me-2" style="font-size:1.1rem;"></span>
                        Indonesia
                    </a>
                </li>                
                <li>
                    <a class="dropdown-item {{ App::getLocale() == 'en' ? 'active' : '' }}"
                    href="{{ route('lang.switch', 'en') }}">
                        <span class="fi fi-us fis me-2" style="font-size:1.1rem;"></span>
                        English
                    </a>
                </li>
                <li>
                    <a class="dropdown-item {{ App::getLocale() == 'zh' ? 'active' : '' }}"
                    href="{{ route('lang.switch', 'zh') }}">
                        <span class="fi fi-cn fis me-2" style="font-size:1.1rem;"></span>
                        中文
                    </a>
                </li>
            </ul>
        </li>
        <!--/ Language -->            

        <!-- Style Switcher -->
        {{-- <li class="nav-item dropdown-style-switcher dropdown me-2 me-xl-0">
            <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
            <i class="ti ti-md"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end dropdown-styles">
            <li>
                <a class="dropdown-item" href="javascript:void(0);" data-theme="light">
                <span class="align-middle"><i class="ti ti-sun me-2"></i>Light</span>
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="javascript:void(0);" data-theme="dark">
                <span class="align-middle"><i class="ti ti-moon me-2"></i>Dark</span>
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="javascript:void(0);" data-theme="system">
                <span class="align-middle"><i class="ti ti-device-desktop me-2"></i>System</span>
                </a>
            </li>
            </ul>
        </li> --}}
        <!-- / Style Switcher-->

        <!-- Quick links  -->
        {{-- <li class="nav-item dropdown-shortcuts navbar-dropdown dropdown me-2 me-xl-0">
            <a
            class="nav-link dropdown-toggle hide-arrow"
            href="javascript:void(0);"
            data-bs-toggle="dropdown"
            data-bs-auto-close="outside"
            aria-expanded="false">
            <i class="ti ti-layout-grid-add ti-md"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-end py-0">
            <div class="dropdown-menu-header border-bottom">
                <div class="dropdown-header d-flex align-items-center py-3">
                <h5 class="text-body mb-0 me-auto">Shortcuts</h5>
                <a
                    href="javascript:void(0)"
                    class="dropdown-shortcuts-add text-body"
                    data-bs-toggle="tooltip"
                    data-bs-placement="top"
                    title="Add shortcuts"
                    ><i class="ti ti-sm ti-apps"></i
                ></a>
                </div>
            </div>
            <div class="dropdown-shortcuts-list scrollable-container">
                <div class="row row-bordered overflow-visible g-0">
                <div class="dropdown-shortcuts-item col">
                    <span class="dropdown-shortcuts-icon rounded-circle mb-2">
                    <i class="ti ti-calendar fs-4"></i>
                    </span>
                    <a href="app-calendar.html" class="stretched-link">Calendar</a>
                    <small class="text-muted mb-0">Appointments</small>
                </div>
                <div class="dropdown-shortcuts-item col">
                    <span class="dropdown-shortcuts-icon rounded-circle mb-2">
                    <i class="ti ti-file-invoice fs-4"></i>
                    </span>
                    <a href="app-invoice-list.html" class="stretched-link">Invoice App</a>
                    <small class="text-muted mb-0">Manage Accounts</small>
                </div>
                </div>
                <div class="row row-bordered overflow-visible g-0">
                <div class="dropdown-shortcuts-item col">
                    <span class="dropdown-shortcuts-icon rounded-circle mb-2">
                    <i class="ti ti-users fs-4"></i>
                    </span>
                    <a href="app-user-list.html" class="stretched-link">User App</a>
                    <small class="text-muted mb-0">Manage Users</small>
                </div>
                <div class="dropdown-shortcuts-item col">
                    <span class="dropdown-shortcuts-icon rounded-circle mb-2">
                    <i class="ti ti-lock fs-4"></i>
                    </span>
                    <a href="app-access-roles.html" class="stretched-link">Role Management</a>
                    <small class="text-muted mb-0">Permission</small>
                </div>
                </div>
                <div class="row row-bordered overflow-visible g-0">
                <div class="dropdown-shortcuts-item col">
                    <span class="dropdown-shortcuts-icon rounded-circle mb-2">
                    <i class="ti ti-chart-bar fs-4"></i>
                    </span>
                    <a href="index.html" class="stretched-link">Dashboard</a>
                    <small class="text-muted mb-0">User Profile</small>
                </div>
                <div class="dropdown-shortcuts-item col">
                    <span class="dropdown-shortcuts-icon rounded-circle mb-2">
                    <i class="ti ti-settings fs-4"></i>
                    </span>
                    <a href="pages-account-settings-account.html" class="stretched-link">Setting</a>
                    <small class="text-muted mb-0">Account Settings</small>
                </div>
                </div>
                <div class="row row-bordered overflow-visible g-0">
                <div class="dropdown-shortcuts-item col">
                    <span class="dropdown-shortcuts-icon rounded-circle mb-2">
                    <i class="ti ti-help fs-4"></i>
                    </span>
                    <a href="pages-faq.html" class="stretched-link">FAQs</a>
                    <small class="text-muted mb-0">FAQs & Articles</small>
                </div>
                <div class="dropdown-shortcuts-item col">
                    <span class="dropdown-shortcuts-icon rounded-circle mb-2">
                    <i class="ti ti-square fs-4"></i>
                    </span>
                    <a href="modal-examples.html" class="stretched-link">Modals</a>
                    <small class="text-muted mb-0">Useful Popups</small>
                </div>
                </div>
            </div>
            </div>
        </li> --}}
        <!-- Quick links -->

        <!-- Notification -->
        <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1" id="notifDropdown">
            <a
            class="nav-link dropdown-toggle hide-arrow"
            href="javascript:void(0);"
            data-bs-toggle="dropdown"
            data-bs-auto-close="outside"
            aria-expanded="false">
            <i class="ti ti-bell ti-md"></i>
            <span class="badge bg-danger rounded-pill badge-notifications d-none" id="notifBadge">0</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end py-0">
            <li class="dropdown-menu-header border-bottom">
                <div class="dropdown-header d-flex align-items-center py-3">
                <h5 class="text-body mb-0 me-auto">{{ __('notif.notifications') }}</h5>
                <a
                    href="javascript:void(0)"
                    class="dropdown-notifications-all text-body"
                    id="notifMarkAll"
                    data-bs-toggle="tooltip"
                    data-bs-placement="top"
                    title="{{ __('notif.mark_all_read') }}"
                    ><i class="ti ti-mail-opened fs-4"></i
                ></a>
                </div>
            </li>
            <li class="dropdown-notifications-list scrollable-container">
                <ul class="list-group list-group-flush" id="notifList">
                    <li class="list-group-item text-center text-muted py-4" id="notifEmpty">
                        <i class="ti ti-bell-off fs-2 d-block mb-2 opacity-50"></i>
                        {{ __('notif.no_notifications') }}
                    </li>
                </ul>
            </li>
            </ul>
        </li>
        <!--/ Notification -->

        <!-- User -->
        <li class="nav-item navbar-dropdown dropdown-user dropdown">
            <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
            <div class="avatar avatar-online">
                <img src="{{ asset('assets/img/avatars/1.png') }} " alt class="h-auto rounded-circle" />
            </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <a class="dropdown-item" href="/">
                <div class="d-flex">
                    <div class="flex-shrink-0 me-3">
                        <div class="avatar avatar-online">
                            <img src="{{ asset('assets/img/avatars/1.png') }}" alt class="h-auto rounded-circle" />
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <span class="fw-medium d-block">{{ Auth::user()->name }}</span>
                        <small class="text-muted">{{ Session::get('LevelUser') }} - {{ Session::get('iduser') }}</small>
                    </div>
                </div>
                </a>
            </li>
            <li>
                <div class="dropdown-divider"></div>
            </li>
            <li>
                <a class="dropdown-item" href="/Setting">
                <i class="ti ti-settings me-2 ti-sm"></i>
                <span class="align-middle">Settings</span>
                </a>
            </li>
            <li>
                <div class="dropdown-divider"></div>
            </li>
            <li>
                {{-- <a class="dropdown-item" href="auth-login-cover.html" target="_blank"> --}}
                <a class="dropdown-item" href="{{ asset('logout') }}">
                <i class="ti ti-logout me-2 ti-sm"></i>
                <span class="align-middle">Log Out</span>
                </a>
            </li>
            </ul>
        </li>
        <!--/ User -->
        </ul>
    </div>

    <!-- Search Small Screens -->
    <div class="navbar-search-wrapper search-input-wrapper container-fluid d-none">
        <input
        type="text"
        class="form-control search-input border-0"
        placeholder="Search..."
        aria-label="Search..." />
        <i class="ti ti-x ti-sm search-toggler cursor-pointer"></i>
    </div>
    </div>
</nav>

{{-- ── Context menu klik-kanan notifikasi ── --}}
<div id="notifCtxMenu" class="d-none">
    <a href="javascript:void(0)" class="notif-ctx-item" data-act="open-tab">
        <i class="ti ti-external-link"></i> <span>{{ __('notif.open_new_tab') }}</span>
    </a>
    <a href="javascript:void(0)" class="notif-ctx-item" data-act="toggle">
        <i class="ti ti-mail-opened"></i> <span id="notifCtxToggleLabel">{{ __('notif.mark_read') }}</span>
    </a>
</div>

{{-- ── Realtime Notifications (polling) ── --}}
<style>
    /* Seluruh kotak notifikasi bisa diklik untuk membuka */
    #notifList .notif-item { cursor: pointer; }

    /* Penanda warna read/unread pada kotaknya */
    #notifList .dropdown-notifications-item { border-left: 3px solid transparent; transition: background .12s; }
    #notifList .dropdown-notifications-item:not(.marked-as-read) {
        border-left-color: #7367f0;             /* belum dibaca: aksen ungu + latar samar */
        background: rgba(115,103,240,.06);
    }
    #notifList .dropdown-notifications-item.marked-as-read { background: #fff; }

    /* Titik mark hanya diklik tepat di titiknya (tanpa zone). Pada item yang sudah
       dibaca titik tetap terlihat samar agar bisa di-"mark unread". */
    #notifList .dropdown-notifications-item.marked-as-read .dropdown-notifications-read { visibility: visible; }
    #notifList .dropdown-notifications-item.marked-as-read .dropdown-notifications-read span { background-color: #d9dee3; }

    /* ── Context menu (klik kanan notifikasi) ── */
    #notifCtxMenu {
        position: fixed; z-index: 30050; min-width: 200px;
        background: #fff; border: 1px solid #e7e7eb; border-radius: 8px;
        box-shadow: 0 8px 28px rgba(0,0,0,.18); padding: .3rem;
    }
    #notifCtxMenu.d-none { display: none; }
    #notifCtxMenu .notif-ctx-item {
        display: flex; align-items: center; gap: .6rem;
        padding: .5rem .7rem; font-size: .82rem; color: #384551;
        border-radius: 6px; cursor: pointer; text-decoration: none; white-space: nowrap;
    }
    #notifCtxMenu .notif-ctx-item:hover { background: #f4f5f7; color: #7367f0; }
    #notifCtxMenu .notif-ctx-item i { font-size: 1.05rem; }
    #notifCtxMenu .notif-ctx-item.disabled { opacity: .45; pointer-events: none; }
</style>
<script>
(function () {
    'use strict';
    var CSRF     = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    var POLL_MS  = 30000;
    var URL_LIST = '{{ route('notifications.index') }}';
    var T = {
        empty:      @json(__('notif.no_notifications')),
        markRead:   @json(__('notif.mark_read')),
        markUnread: @json(__('notif.mark_unread')),
        openNewTab: @json(__('notif.open_new_tab')),
    };

    function esc(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c];
        });
    }

    function render(data) {
        var list  = document.getElementById('notifList');
        var badge = document.getElementById('notifBadge');
        if (!list) return;

        var unread = data.unread || 0;
        if (badge) {
            badge.textContent = unread > 99 ? '99+' : unread;
            badge.classList.toggle('d-none', unread === 0);
        }

        var items = data.items || [];
        if (items.length === 0) {
            list.innerHTML = '<li class="list-group-item text-center text-muted py-4">' +
                '<i class="ti ti-bell-off fs-2 d-block mb-2 opacity-50"></i>' + esc(T.empty) + '</li>';
            return;
        }

        list.innerHTML = items.map(function (n) {
            var readCls = n.is_read ? ' marked-as-read' : '';
            var url = n.url ? esc(n.url) : '';

            if (n.module == "SJ") {
                url = "/scan";
            }else{
                url = url;
            }

            // Seluruh <li> bisa diklik untuk membuka (data-url). Kolom titik (kanan)
            // di-handle terpisah untuk toggle read/unread.
            return '' +
            '<li class="list-group-item list-group-item-action dropdown-notifications-item notif-item' + readCls + '" ' +
                'role="button" data-id="' + esc(n.id) + '" data-url="' + url + '">' +
                '<div class="d-flex align-items-center">' +
                    '<div class="flex-shrink-0 me-3">' +
                        '<div class="avatar">' +
                            '<span class="avatar-initial rounded-circle bg-label-' + esc(n.color) + '">' +
                                '<i class="' + esc(n.icon) + '"></i></span>' +
                        '</div>' +
                    '</div>' +
                    '<div class="flex-grow-1">' +
                        '<h6 class="mb-1">' + esc(n.title) + '</h6>' +
                        '<p class="mb-0">' + esc(n.message) + '</p>' +
                        '<small class="text-muted">' + esc(n.time_ago) + (n.actor ? ' · ' + esc(n.actor) : '') + '</small>' +
                    '</div>' +
                    '<div class="flex-shrink-0 dropdown-notifications-actions">' +
                        '<a href="javascript:void(0)" class="dropdown-notifications-read" data-id="' + esc(n.id) + '" ' +
                           'title="' + esc(n.is_read ? T.markUnread : T.markRead) + '">' +
                            '<span class="badge badge-dot"></span></a>' +
                    '</div>' +
                '</div>' +
            '</li>';
        }).join('');
    }

    function fetchNotifs() {
        fetch(URL_LIST, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (d) { if (d && d.success) render(d); })
            .catch(function () {});
    }

    function postRead(url) {
        return fetch(url, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
            keepalive: true
        });
    }

    document.addEventListener('click', function (e) {
        var item = e.target.closest('.notif-item');
        if (!item) return;
        var id = item.getAttribute('data-id');

        // Klik TEPAT di titiknya → toggle dibaca <-> belum dibaca, TANPA pindah halaman.
        if (e.target.closest('.dropdown-notifications-read')) {
            e.preventDefault(); e.stopPropagation();
            if (!id) return;
            item.classList.toggle('marked-as-read');               // optimistic
            postRead('/notifications/' + id + '/toggle').then(fetchNotifs);
            return;
        }

        // Klik di mana saja dalam kotak (ikon/judul/teks) → tandai dibaca lalu buka modul.
        var url = item.getAttribute('data-url');
        if (id) postRead('/notifications/' + id + '/read');
        if (url) window.location = url;
    });

    // ── Context menu (klik kanan) ──
    var ctx     = document.getElementById('notifCtxMenu');
    var ctxData = { id: null, url: '', read: false };

    function hideCtx() { if (ctx) ctx.classList.add('d-none'); }

    document.addEventListener('contextmenu', function (e) {
        var item = e.target.closest('.notif-item');
        if (!item || !ctx) { hideCtx(); return; }
        e.preventDefault();

        ctxData.id   = item.getAttribute('data-id');
        ctxData.url  = item.getAttribute('data-url') || '';
        ctxData.read = item.classList.contains('marked-as-read');

        // label toggle menyesuaikan status
        var lbl = document.getElementById('notifCtxToggleLabel');
        if (lbl) lbl.textContent = ctxData.read ? T.markUnread : T.markRead;
        // opsi "open new tab" dinonaktifkan bila tak ada url
        var openItem = ctx.querySelector('[data-act="open-tab"]');
        if (openItem) openItem.classList.toggle('disabled', !ctxData.url);

        // tampilkan lalu posisikan (clamp ke viewport)
        ctx.classList.remove('d-none');
        var w = ctx.offsetWidth, h = ctx.offsetHeight;
        var x = Math.min(e.clientX, window.innerWidth  - w - 6);
        var y = Math.min(e.clientY, window.innerHeight - h - 6);
        ctx.style.left = Math.max(6, x) + 'px';
        ctx.style.top  = Math.max(6, y) + 'px';
    });

    if (ctx) {
        ctx.addEventListener('click', function (e) {
            var opt = e.target.closest('.notif-ctx-item');
            if (!opt || !ctxData.id) return;
            var act = opt.getAttribute('data-act');

            if (act === 'open-tab') {
                if (ctxData.url) {
                    window.open(ctxData.url, '_blank');
                    postRead('/notifications/' + ctxData.id + '/read').then(fetchNotifs);
                }
            } else if (act === 'toggle') {
                postRead('/notifications/' + ctxData.id + '/toggle').then(fetchNotifs);
            }
            hideCtx();
        });
    }

    // Tutup context menu pada interaksi lain
    document.addEventListener('click', hideCtx);
    document.addEventListener('scroll', hideCtx, true);
    window.addEventListener('resize', hideCtx);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') hideCtx(); });

    var markAll = document.getElementById('notifMarkAll');
    if (markAll) {
        markAll.addEventListener('click', function (e) {
            e.preventDefault(); e.stopPropagation();
            postRead('{{ route('notifications.readAll') }}').then(fetchNotifs);
        });
    }

    function init() {
        fetchNotifs();
        setInterval(fetchNotifs, POLL_MS);
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
</script>