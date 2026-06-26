<?php
    // if (session('LevelUser') == "Supplier") {
    //     $logo = "favicon_supplier.png";
    //     $company_name = "Cinyie Jewellry Equipment Indonesia PT";
    // }else{
    //     $logo = "favicon.png";
    //     $company_name = "Lestari Mulia Sentosa";
    // }
?>
<nav class="layout-navbar navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar">
    <div class="container-fluid">
    <div class="navbar-brand app-brand demo d-none d-xl-flex py-0 me-4 app-brand-custom">
        <a href="/" class="app-brand-link gap-2">
            <span class="app-brand-logo demo">
                <img 
                    src="<?php echo asset('assets/images/' . session('Logo')); ?>"
                    alt="Logo"
                    width="25"
                    height="25"
                    class="app-logo"
                    id="app-logo"
                />
            </span>
            <span class="app-brand-text demo menu-text fw-bold"><?php echo e(session('Company')); ?></span>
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
                <span class="align-middle ms-1"><?php echo e(['en' => 'EN', 'zh' => '中文', 'id' => 'ID'][App::getLocale()] ?? 'EN'); ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item <?php echo e(App::getLocale() == 'id' ? 'active' : ''); ?>"
                    href="<?php echo e(route('lang.switch', 'id')); ?>">
                        <span class="fi fi-id fis me-2" style="font-size:1.1rem;"></span>
                        Indonesia
                    </a>
                </li>                
                <li>
                    <a class="dropdown-item <?php echo e(App::getLocale() == 'en' ? 'active' : ''); ?>"
                    href="<?php echo e(route('lang.switch', 'en')); ?>">
                        <span class="fi fi-us fis me-2" style="font-size:1.1rem;"></span>
                        English
                    </a>
                </li>
                <li>
                    <a class="dropdown-item <?php echo e(App::getLocale() == 'zh' ? 'active' : ''); ?>"
                    href="<?php echo e(route('lang.switch', 'zh')); ?>">
                        <span class="fi fi-cn fis me-2" style="font-size:1.1rem;"></span>
                        中文
                    </a>
                </li>
            </ul>
        </li>
        <!--/ Language -->            

        <!-- Style Switcher -->
        
        <!-- / Style Switcher-->

        <!-- Quick links  -->
        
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
                <h5 class="text-body mb-0 me-auto"><?php echo e(__('notif.notifications')); ?></h5>
                <a
                    href="javascript:void(0)"
                    class="dropdown-notifications-all text-body"
                    id="notifMarkAll"
                    data-bs-toggle="tooltip"
                    data-bs-placement="top"
                    title="<?php echo e(__('notif.mark_all_read')); ?>"
                    ><i class="ti ti-mail-opened fs-4"></i
                ></a>
                </div>
            </li>
            <li class="dropdown-notifications-list scrollable-container">
                <ul class="list-group list-group-flush" id="notifList">
                    <li class="list-group-item text-center text-muted py-4" id="notifEmpty">
                        <i class="ti ti-bell-off fs-2 d-block mb-2 opacity-50"></i>
                        <?php echo e(__('notif.no_notifications')); ?>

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
                <img src="<?php echo e(asset('assets/img/avatars/1.png')); ?> " alt class="h-auto rounded-circle" />
            </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <a class="dropdown-item" href="/">
                <div class="d-flex">
                    <div class="flex-shrink-0 me-3">
                        <div class="avatar avatar-online">
                            <img src="<?php echo e(asset('assets/img/avatars/1.png')); ?>" alt class="h-auto rounded-circle" />
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <span class="fw-medium d-block"><?php echo e(Auth::user()->name); ?></span>
                        <small class="text-muted"><?php echo e(Session::get('LevelUser')); ?> - <?php echo e(Session::get('iduser')); ?></small>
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
                
                <a class="dropdown-item" href="<?php echo e(asset('logout')); ?>">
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


<div id="notifCtxMenu" class="d-none">
    <a href="javascript:void(0)" class="notif-ctx-item" data-act="open-tab">
        <i class="ti ti-external-link"></i> <span><?php echo e(__('notif.open_new_tab')); ?></span>
    </a>
    <a href="javascript:void(0)" class="notif-ctx-item" data-act="toggle">
        <i class="ti ti-mail-opened"></i> <span id="notifCtxToggleLabel"><?php echo e(__('notif.mark_read')); ?></span>
    </a>
</div>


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
    var URL_LIST = '<?php echo e(route('notifications.index')); ?>';
    var T = {
        empty:      <?php echo json_encode(__('notif.no_notifications'), 15, 512) ?>,
        markRead:   <?php echo json_encode(__('notif.mark_read'), 15, 512) ?>,
        markUnread: <?php echo json_encode(__('notif.mark_unread'), 15, 512) ?>,
        openNewTab: <?php echo json_encode(__('notif.open_new_tab'), 15, 512) ?>,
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
            postRead('<?php echo e(route('notifications.readAll')); ?>').then(fetchNotifs);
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
</script><?php /**PATH /var/www/lestari_buying/resources/views/layouts/navbar.blade.php ENDPATH**/ ?>