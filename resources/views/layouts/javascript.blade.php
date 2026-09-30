<!-- Core JS -->
<!-- build:js assets/vendor/js/core.js -->

<script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
<script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/node-waves/node-waves.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/hammer/hammer.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/i18n/i18n.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/typeahead-js/typeahead.js') }}"></script>
<script src="{{ asset('assets/vendor/js/menu.js') }}"></script>

<!-- endbuild -->

<!-- Vendors JS -->
<script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/swiper/swiper.js') }}"></script>
{{-- <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script> --}}
<script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/bootstrap-select/bootstrap-select.js') }}"></script>
<script src="{!! asset('assets/css/lightbox/lightbox.js') !!}"></script>
<script src="{{ asset('assets/vendor/libs/dropzone/dropzone.js') }}"></script>

<!-- Main JS -->
<script src="{{ asset('assets/js/main.js') }}"></script>

<!-- Page JS -->
<script src="{{ asset('assets/js/dashboards-analytics.js') }}"></script>
<script src="{{ asset('assets/vendor/libs/block-ui/block-ui.js ') }}"></script>

<script>
/* ── Sticky toolbar form (semua modul) — pasangan CSS `.js-sticky-toolbar` di layouts/app.blade.php.
   Toolbar biasanya dimuat via AJAX ke #tampil, jadi tidak di-bind per elemen: offset ditaruh di
   CSS variable --sticky-top, dan status "menempel" dicek untuk semua toolbar saat scroll. */
(function () {
    function fixedOffset() {
        var off = 0;
        ['#layout-navbar', '#layout-menu'].forEach(function (sel) {
            var el = document.querySelector(sel);
            if (!el) return;
            var pos = getComputedStyle(el).position;
            if (pos === 'fixed' || pos === 'sticky') off = Math.max(off, el.getBoundingClientRect().bottom);
        });
        return Math.max(0, Math.round(off));
    }
    function applyOffset() {
        document.documentElement.style.setProperty('--sticky-top', fixedOffset() + 'px');
    }
    function onScroll() {
        var top = parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--sticky-top')) || 0;
        document.querySelectorAll('.js-sticky-toolbar').forEach(function (bar) {
            bar.classList.toggle('is-stuck', window.scrollY > 0 && bar.getBoundingClientRect().top <= top + 1);
        });
    }
    applyOffset();
    window.addEventListener('resize', applyOffset);
    window.addEventListener('scroll', onScroll, { passive: true });
    document.addEventListener('DOMContentLoaded', applyOffset);
})();
</script>

<script>
    var lang = {
        // ── Labels ───────────────────────────────────────────
        back:           "{{ __('labels.back') }}",
        save:           "{{ __('labels.save') }}",
        save_draft:     "{{ __('labels.save_draft') }}",
        cancel:         "{{ __('labels.cancel') }}",
        delete:         "{{ __('labels.delete') }}",
        edit:           "{{ __('labels.edit') }}",
        update:         "{{ __('labels.update') }}",
        submit:         "{{ __('labels.submit') }}",
        print:          "{{ __('labels.print') }}",
        close:          "{{ __('labels.close') }}",
        confirm:        "{{ __('labels.confirm') }}",
        finalize:       "{{ __('labels.finalize') }}",
        refresh:        "{{ __('labels.refresh') }}",
        reset:          "{{ __('labels.reset') }}",
        search:         "{{ __('labels.search') }}",
        select:         "{{ __('labels.select') }}",
        add_row:        "{{ __('labels.add_row') }}",
        get_items:      "{{ __('labels.get_items') }}",
        ok:             "{{ __('labels.ok') }}",
        yes_remove:     "{{ __('labels.yes_remove') }}",
        purchase_order:     "{{ __('labels.purchase_order') }}",
        purchase_invoice:     "{{ __('labels.purchase_invoice') }}",
        ph_optional:     "{{ __('labels.ph_optional') }}",

        // ── Messages / Swal ──────────────────────────────────
        success:            "{{ __('messages.title_success') }}",
        saved:              "{{ __('messages.title_saved') }}",
        updated:            "{{ __('messages.title_updated') }}",
        added:              "{{ __('messages.title_added') }}",
        sent:               "{{ __('messages.title_sent') }}",
        failed:             "{{ __('messages.title_failed') }}",
        error:              "{{ __('messages.title_error') }}",
        oops:               "{{ __('messages.title_oops') }}",
        server_error:       "{{ __('messages.server_error') }}",
        data_not_found:     "{{ __('messages.data_not_found') }}",
        email_cannot_be_null:     "{{ __('messages.email_cannot_be_null') }}",

        // ── Confirm Dialogs ──────────────────────────────────
        confirm_save:           "{{ __('messages.confirm_save') }}",
        confirm_save_po_draft:  "{{ __('messages.confirm_save_po_draft') }}",
        confirm_save_quo_draft: "{{ __('messages.confirm_save_quo_draft') }}",
        confirm_save_rpi_draft: "{{ __('messages.confirm_save_rpi_draft') }}",
        confirm_save_dn_draft:  "{{ __('messages.confirm_save_dn_draft') }}",
        confirm_save_inv_draft: "{{ __('messages.confirm_save_inv_draft') }}",
        confirm_save_new_asset: "{{ __('messages.confirm_save_new_asset') }}",
        confirm_update_po:      "{{ __('messages.confirm_update_po') }}",
        confirm_update_quo:     "{{ __('messages.confirm_update_quo') }}",
        confirm_update_rpi:     "{{ __('messages.confirm_update_rpi') }}",
        confirm_update_dn:      "{{ __('messages.confirm_update_dn') }}",
        confirm_update_inv:     "{{ __('messages.confirm_update_inv') }}",
        confirm_update_asset:   "{{ __('messages.confirm_update_asset') }}",
        confirm_submit_send:    "{{ __('messages.confirm_submit_send') }}",
        confirm_submit_send_po: "{{ __('messages.confirm_submit_send_po') }}",
        confirm_submit_send_inv:"{{ __('messages.confirm_submit_send_inv') }}",
        confirm_submit_dn:      "{{ __('messages.confirm_submit_dn') }}",
        confirm_submit_pi:      "{{ __('messages.confirm_submit_pi') }}",
        confirm_submit_inquiry: "{{ __('messages.confirm_submit_inquiry') }}",
        confirm_finalize_rpi:   "{{ __('messages.confirm_finalize_rpi') }}",
        confirm_goods_receipt:  "{{ __('messages.confirm_goods_receipt') }}",
        selection_save_draft:  "{{ __('messages.selection_save_draft') }}",
        data_will_update:  "{{ __('messages.data_will_update') }}",
        data_will_submit:  "{{ __('messages.data_will_submit') }}",
        final_selection_msg:  "{{ __('messages.final_selection_msg') }}",
        multiple_email_msg:  "{{ __('messages.multiple_email_msg') }}",
        email_notif_msg:  "{{ __('messages.email_notif_msg') }}",
        confirm_sj_be_received:  "{{ __('messages.confirm_sj_be_received') }}",
        submit_send_email:  "{{ __('labels.submit_send_email') }}",

        // ── Result Titles ────────────────────────────────────
        po_sent:                "{{ __('messages.title_po_sent') }}",
        invoice_sent:           "{{ __('messages.title_invoice_sent') }}",
        dn_submitted:           "{{ __('messages.title_dn_submitted') }}",
        goods_received:         "{{ __('messages.title_goods_received') }}",
        rfq_sent:               "{{ __('messages.title_rfq_sent') }}",
        quotation_sent:               "{{ __('labels.quotation_sent') }}",

        // ── Validation ───────────────────────────────────────
        date_cannot_be_empty:   "{{ __('messages.date_cannot_be_empty') }}",
        trans_date_empty:       "{{ __('messages.trans_date_empty') }}",
        id_cannot_be_null:      "{{ __('messages.id_cannot_be_null') }}",
        add_at_least_1_item:    "{{ __('messages.add_at_least_1_item') }}",
        select_at_least_1_item: "{{ __('messages.select_at_least_1_item') }}",
        items_incomplete:       "{{ __('messages.items_incomplete') }}",
        no_items:               "{{ __('messages.no_items') }}",
        no_items_found:         "{{ __('messages.no_items_found') }}",
        incomplete_data:        "{{ __('messages.incomplete_data') }}",
        required_field:         "{{ __('messages.required_field') }}",
        receiver_name_required: "{{ __('messages.receiver_name_required') }}",
        at_least_one_remain:    "{{ __('messages.at_least_one_remain') }}",
        at_least_one_offer:     "{{ __('messages.at_least_one_offer') }}",
        all_offers_for_item:     "{{ __('messages.all_offers_for_item') }}",
        will_be_removed:     "{{ __('messages.will_be_removed') }}",
        cannot_remove:          "{{ __('messages.cannot_remove') }}",
        cannot_be_mixed:        "{{ __('messages.cannot_be_mixed') }}",
        remove_this_item:       "{{ __('messages.remove_this_item') }}",
        asset_name_required:    "{{ __('messages.asset_name_required') }}",
        search_cannot_empty:    "{{ __('messages.search_cannot_empty') }}",
        max_3_pi_per_product:    "{{ __('messages.max_3_pi_per_product') }}",
        chinese_name_req:    "{{ __('messages.chinese_name_req') }}",
        currency_req:    "{{ __('messages.currency_req') }}",
        price_req:    "{{ __('messages.price_req') }}",
        supplier_req:    "{{ __('messages.supplier_req') }}",
        please_select_item:    "{{ __('messages.please_select_item') }}",


        // ─── Batch 2 (auto-added) ───
        final:                   "{{ __('labels.final') }}",
        supplier_offer:          "{{ __('labels.supplier_offer') }}",
        entry_date:              "{{ __('labels.entry_date') }}",
        delivery:                "{{ __('labels.delivery') }}",
        shipping:                "{{ __('labels.shipping') }}",
        ship_to:                 "{{ __('labels.ship_to') }}",
        original:                "{{ __('labels.original') }}",
        supplier_copy:           "{{ __('labels.supplier_copy') }}",
        warehouse_copy:          "{{ __('labels.warehouse_copy') }}",
        no_photo:                "{{ __('labels.no_photo') }}",
        no_file:                 "{{ __('labels.no_file') }}",
        no_data_yet:             "{{ __('labels.no_data_yet') }}",
        warehouse:               "{{ __('labels.warehouse') }}",
        received:                "{{ __('labels.received') }}",
        in_transit:              "{{ __('labels.in_transit') }}",
        transit:                 "{{ __('labels.transit') }}",
        replied:                 "{{ __('labels.replied') }}",
        pending:                 "{{ __('labels.pending') }}",
        confirmed:               "{{ __('labels.confirmed') }}",
        paid:                    "{{ __('labels.paid') }}",
        unpaid:                  "{{ __('labels.unpaid') }}",
        partial:                 "{{ __('labels.partial') }}",
        payment:                 "{{ __('labels.payment') }}",
        net_total:               "{{ __('labels.net_total') }}",
        item_discount:           "{{ __('labels.item_discount') }}",
        addtl_discount:          "{{ __('labels.addtl_discount') }}",
        total_items:             "{{ __('labels.total_items') }}",
        total:             "{{ __('labels.total') }}",
        received_by:             "{{ __('labels.received_by') }}",
        manual:                  "{{ __('labels.manual') }}",
        lost:                    "{{ __('labels.lost') }}",
        in_use:                  "{{ __('labels.in_use') }}",
        maintenance:             "{{ __('labels.maintenance') }}",
        disposed:                "{{ __('labels.disposed') }}",
        will_be_replaced:        "{{ __('labels.will_be_replaced') }}",
        po:                      "{{ __('labels.po') }}",
        pi:                      "{{ __('labels.pi') }}",
        add_purchase_order:      "{{ __('labels.add_purchase_order') }}",
        add_purchase_inquiry:    "{{ __('labels.add_purchase_inquiry') }}",
        add_delivery_note:       "{{ __('labels.add_delivery_note') }}",
        add_to_po:               "{{ __('labels.add_to_po') }}",
        add_to_delivery_note:    "{{ __('labels.add_to_delivery_note') }}",
        add_to_invoice:          "{{ __('labels.add_to_invoice') }}",
        add_charges:             "{{ __('labels.add_charges') }}",
        add_new:                 "{{ __('labels.add_new') }}",
        add_role_access:         "{{ __('labels.add_role_access') }}",
        get_items_from_quotation: "{{ __('labels.get_items_from_quotation') }}",
        get_items_from_po:       "{{ __('labels.get_items_from_po') }}",
        create_rfq:              "{{ __('labels.create_rfq') }}",
        save_create_rfq:         "{{ __('labels.save_create_rfq') }}",
        print_rpi_final:         "{{ __('labels.print_rpi_final') }}",
        create_first_delivery_note: "{{ __('labels.create_first_delivery_note') }}",
        create_first_invoice:    "{{ __('labels.create_first_invoice') }}",
        add_first_asset:         "{{ __('labels.add_first_asset') }}",
        new_invoice:             "{{ __('labels.new_invoice') }}",
        create_invoice:          "{{ __('labels.create_invoice') }}",
        new_asset:               "{{ __('labels.new_asset') }}",
        export_csv:              "{{ __('labels.export_csv') }}",
        save_changes:            "{{ __('labels.save_changes') }}",
        reset_password:          "{{ __('labels.reset_password') }}",
        register_new_user:       "{{ __('labels.register_new_user') }}",
        start_scanning:          "{{ __('labels.start_scanning') }}",
        stop:                    "{{ __('labels.stop') }}",
        scan_again:              "{{ __('labels.scan_again') }}",
        scan:                    "{{ __('labels.scan') }}",
        confirm_receipt:         "{{ __('labels.confirm_receipt') }}",
        submit_send:             "{{ __('labels.submit_send') }}",
        save_asset:              "{{ __('labels.save_asset') }}",
        save_new_asset:          "{{ __('labels.save_new_asset') }}",
        quotation_no:            "{{ __('labels.quotation_no') }}",
        ref_rfq:                 "{{ __('labels.ref_rfq') }}",
        ref_rpi:                 "{{ __('labels.ref_rpi') }}",
        ref_sj:                  "{{ __('labels.ref_sj') }}",
        id_offer:                "{{ __('labels.id_offer') }}",
        asset_id:                "{{ __('labels.asset_id') }}",
        asset_name:              "{{ __('labels.asset_name') }}",
        asset_code:              "{{ __('labels.asset_code') }}",
        supplier_photos:         "{{ __('labels.supplier_photos') }}",
        supplier_attachment:     "{{ __('labels.supplier_attachment') }}",
        attachment_pi:           "{{ __('labels.attachment_pi') }}",
        items_from_rpi_read_only: "{{ __('labels.items_from_rpi_read_only') }}",
        po_has_been_sent:        "{{ __('labels.po_has_been_sent') }}",
        quotation_has_been_sent: "{{ __('labels.quotation_has_been_sent') }}",
        invoice_has_been_sent:   "{{ __('labels.invoice_has_been_sent') }}",
        delivery_note:           "{{ __('labels.delivery_note') }}",
        packing_list:            "{{ __('labels.packing_list') }}",
        document_timeline:       "{{ __('labels.document_timeline') }}",
        assets_to_generate:      "{{ __('labels.assets_to_generate') }}",
        remaining:               "{{ __('labels.remaining') }}",
        to_generate:             "{{ __('labels.to_generate') }}",
        preview_delivery_note:   "{{ __('labels.preview_delivery_note') }}",
        ph_find_product_quotation: "{{ __('labels.ph_find_product_quotation') }}",
        account:                 "{{ __('labels.account') }}",
        dashboard:               "{{ __('labels.dashboard') }}",
        setting:                 "{{ __('labels.setting') }}",
        settings:                "{{ __('labels.settings') }}",
        list_menu:               "{{ __('labels.list_menu') }}",
        quick_access:            "{{ __('labels.quick_access') }}",
        log_out:                 "{{ __('labels.log_out') }}",
        view_all_notifications:  "{{ __('labels.view_all_notifications') }}",
        calendar:                "{{ __('labels.calendar') }}",
        invoice_app:             "{{ __('labels.invoice_app') }}",
        user_app:                "{{ __('labels.user_app') }}",
        role_management:         "{{ __('labels.role_management') }}",
        buying_dashboard:        "{{ __('labels.buying_dashboard') }}",
        supplier_dashboard:      "{{ __('labels.supplier_dashboard') }}",
        full_overview_dashboard: "{{ __('labels.full_overview_dashboard') }}",
        light:                   "{{ __('labels.light') }}",
        dark:                    "{{ __('labels.dark') }}",
        system:                  "{{ __('labels.system') }}",
        loading_po_details:      "{{ __('labels.loading_po_details') }}",
        failed_to_load:          "{{ __('labels.failed_to_load') }}",
        error_loading_data:      "{{ __('labels.error_loading_data') }}",
        loading_data:      "{{ __('labels.loading_data') }}",
        not_yet:                 "{{ __('labels.not_yet') }}",
        done:                    "{{ __('labels.done') }}",
        items_from:                    "{{ __('labels.items_from') }}",
        cannot_be_added:                    "{{ __('labels.cannot_be_added') }}",
        items_added:                    "{{ __('labels.items_added') }}",
        items_incomplete_full:   "{{ __('messages.items_incomplete_full') }}",
        nothing_selected:        "{{ __('messages.nothing_selected') }}",
        name_required:           "{{ __('messages.name_required') }}",
        select_items_to_generate: "{{ __('messages.select_items_to_generate') }}",
        sj_must_be_received:     "{{ __('messages.sj_must_be_received') }}",
        po_already_sent:         "{{ __('messages.po_already_sent') }}",
        po_sent_cannot_modify:   "{{ __('messages.po_sent_cannot_modify') }}",
        asset_already_disposed:  "{{ __('messages.asset_already_disposed') }}",
        all_items_generated:     "{{ __('messages.all_items_generated') }}",
        confirm_submit_send_email: "{{ __('messages.confirm_submit_send_email') }}",
        po_cannot_combine_inv_sj: "{{ __('messages.po_cannot_combine_inv_sj') }}",
        inv_cannot_combine_po_sj: "{{ __('messages.inv_cannot_combine_po_sj') }}",
        sj_already_contain_items: "{{ __('messages.sj_already_contain_items') }}",
        no_items_available: "{{ __('messages.no_items_available') }}",
    };
</script>

<script>
// (function () {
//     const logo = document.getElementById('app-logo');
//     if (!logo) return;

//     const lightLogo = "{{ asset('/assets/img/admin-ajax.png') }}";
//     const darkLogo  = "{{ asset('/assets/img/logo-dark.png') }}";

//     function updateLogo() {
//         const html = document.documentElement;

//         if (html.classList.contains('dark-style')) {
//             logo.src = darkLogo;
//         } else {
//             logo.src = lightLogo;
//         }
//     }

//     // Saat halaman pertama load
//     updateLogo();

//     // Pantau perubahan class di <html>
//     const observer = new MutationObserver(updateLogo);
//     observer.observe(document.documentElement, {
//         attributes: true,
//         attributeFilter: ['class']
//     });
// })();

const _Swal = Swal.mixin({
    customClass: {
        confirmButton: 'btn btn-primary'
    },
    buttonsStyling: false
});

// override global
window.Swal = _Swal;

function showBlockUI() {
    $.blockUI({
        message: '<div class="spinner-border text-primary" role="status"></div>',
        css: {
            backgroundColor: 'transparent',
            border: '0'
        },
        overlayCSS: {
            backgroundColor: '#fff',
            opacity: 0.8
        }
    });
}

function hideBlockUI() {
    $.unblockUI();
}
</script>

<script>
/* ── NumFmt: input angka dengan pemisah ribuan (semua modul) ─────────────────
   Format tampilan standar internasional: 1,000,000.25 (koma = ribuan, titik = desimal).
   Bulat tanpa desimal (60), ada desimal minimal 2 digit (60.50), maksimal 4 (0.125).
   Pasangan PHP-nya: App\Helpers\NumberParser::fmt() untuk print/email.
   Pakai: <input type="text" inputmode="decimal" class="js-num" ...>
     - Saat mengetik otomatis diberi koma ribuan (event didelegasikan ke document,
       jadi baris yang ditambah dinamis ikut terformat).
     - NumFmt.apply(scope)   : format nilai mentah dari server ("1000.5") -> "1,000.50"
     - NumFmt.unformat(scope): kembalikan ke angka polos ("1,000.50" -> "1000.5")
                               panggil sebelum new FormData / serialize, lalu apply() lagi.
     - NumFmt.parse(str)     : string tampilan/mentah -> Number
     - NumFmt.format(num)    : Number -> string tampilan */
window.NumFmt = (function () {
    const TH = ',', DEC = '.', MAX_DEC = 4, MIN_DEC = 2;

    function format(v) {
        if (v === '' || v === null || v === undefined) return '';
        const n = typeof v === 'number' ? v : parse(v);
        if (isNaN(n)) return '';
        let [i, d] = n.toFixed(MAX_DEC).split('.');
        d = (d || '').replace(/0+$/, '');
        if (d) d = d.padEnd(MIN_DEC, '0');          // 60.5 -> 60.50 ; 60 -> 60
        const neg = i.startsWith('-');
        if (neg) i = i.slice(1);
        i = i.replace(/\B(?=(\d{3})+(?!\d))/g, TH);
        return (neg ? '-' : '') + i + (d ? DEC + d : '');
    }

    // Menerima tampilan ("1,000.50"), mentah server ("1000.5"), dan sisa gaya lama ("1.000,50").
    function parse(v) {
        if (v === null || v === undefined) return 0;
        if (typeof v === 'number') return v;
        let s = String(v).replace(/\s/g, '');
        if (!s) return 0;
        const hasDot = s.includes('.'), hasComma = s.includes(',');
        if (hasDot && hasComma) {
            // pemisah yang muncul terakhir = desimal
            s = s.lastIndexOf('.') > s.lastIndexOf(',')
                ? s.replace(/,/g, '')                          // 1,000.50 -> 1000.50
                : s.replace(/\./g, '').replace(',', '.');      // 1.000,50 -> 1000.50
        } else if (hasComma) {
            s = /^-?\d{1,3}(,\d{3})+$/.test(s)
                ? s.replace(/,/g, '')                          // 1,000 / 1,000,000 -> ribuan
                : s.replace(',', '.');                         // 1000,5 -> desimal (gaya lama)
        }
        const n = parseFloat(s.replace(/[^0-9.\-]/g, ''));
        return isNaN(n) ? 0 : n;
    }

    // Format sambil mengetik: sisakan digit & satu titik desimal, beri koma ribuan, jaga posisi kursor.
    function formatTyping(el) {
        const caret = el.selectionStart ?? el.value.length;
        const digitsBefore = el.value.slice(0, caret).replace(/[^0-9.]/g, '').length;

        let s = el.value.replace(/[^0-9.]/g, '');
        const parts = s.split('.');
        let i = parts[0].replace(/^0+(?=\d)/, '');
        const d = parts.length > 1 ? parts.slice(1).join('').slice(0, MAX_DEC) : null;
        i = i.replace(/\B(?=(\d{3})+(?!\d))/g, TH);
        el.value = i + (d !== null ? DEC + d : '');

        let pos = 0, count = 0;
        while (pos < el.value.length && count < digitsBefore) {
            if (/[0-9.]/.test(el.value[pos])) count++;
            pos++;
        }
        try { el.setSelectionRange(pos, pos); } catch (e) {}
    }

    function apply(scope) {
        $(scope || document).find('input.js-num').addBack('input.js-num').each(function () {
            if (this.dataset.numfmt === '1') return;      // sudah terformat
            this.value = format(this.value);              // parse() menangani mentah maupun berformat
            this.dataset.numfmt = '1';
        });
    }

    function unformat(scope) {
        $(scope || document).find('input.js-num').addBack('input.js-num').each(function () {
            if (this.value === '') { this.dataset.numfmt = '0'; return; }
            this.value = String(parse(this.value));   // "1,000.50" -> "1000.5"
            this.dataset.numfmt = '0';
        });
    }

    $(document)
        .on('input', 'input.js-num', function () { formatTyping(this); this.dataset.numfmt = '1'; })
        .on('blur',  'input.js-num', function () {
            if (this.value !== '') this.value = format(parse(this.value));
            this.dataset.numfmt = '1';
        });

    // Auto-format input .js-num yang baru dimasukkan ke DOM (form dimuat via AJAX / baris ditambah),
    // jadi modul tidak wajib memanggil NumFmt.apply() sendiri.
    $(function () { apply(document); });
    if (window.MutationObserver) {
        new MutationObserver(function (muts) {
            for (const m of muts) {
                for (const n of m.addedNodes) {
                    if (n.nodeType !== 1) continue;
                    if (n.matches('input.js-num') || n.querySelector('input.js-num')) apply(n);
                }
            }
        }).observe(document.documentElement, { childList: true, subtree: true });
    }

    return { format, parse, apply, unformat };
})();
</script>

<script>
/* ── AutoWidth: lebar input tabel ikut isian terpanjang, SERAGAM per kolom (semua modul) ──
   Tujuan: field yang isinya panjang tidak terpotong, DAN semua baris pada kolom yang sama
   dibuat selebar isian terpanjang di kolom itu (baris pendek ikut yang terpanjang).
   Berlaku saat mengisi maupun saat menampilkan data yang sudah disimpan (input disabled
   tetap ikut diukur), termasuk baris yang ditambah dinamis.

   Lebar diukur dari teks NYATA lewat span pengukur (bukan dari jumlah karakter) — huruf China
   lebarnya ~2x latin, jadi hitungan per karakter selalu salah untuk teks campuran.

   Pakai: tidak perlu apa-apa. Kolom dikenali dari class input yang sudah dipakai modul
   (lihat GROUPS). Kalau perlu memaksa hitung ulang: AutoWidth.apply(scope).
   Menandai input dengan class .no-autowidth untuk mengecualikannya. */
window.AutoWidth = (function () {
    // Satu entri = satu kolom. Input dalam satu tabel + satu kolom = satu grup lebar seragam.
    const GROUPS = {
        product: { sel: 'input.product_name, input.item-product',                       min: 140 },
        chinese: { sel: 'input.prodchinesename, input.product_chinese_name, input.item-chinese', min: 120 },
        note:    { sel: 'input.note, input.item-note, input.ch-note, input.tech-note',  min: 120 },
        qty:     { sel: 'input.qty, input.item-qty, input.qty-input',                   min: 80  },
        price:   { sel: 'input.price, input.item-price, input.price-input',             min: 90  },
    };
    const ALL_SEL = Object.values(GROUPS).map(g => g.sel).join(', ');
    const PAD     = 12;   // ruang untuk kursor supaya teks tidak menempel di tepi

    let span = null;
    function measurer() {
        if (!document.body) return null;
        if (!span || !span.isConnected) {
            span = document.createElement('span');
            span.style.cssText = 'visibility:hidden;position:absolute;left:-9999px;top:0;white-space:pre;';
            document.body.appendChild(span);
        }
        return span;
    }

    function isCandidate(el) {
        return el && el.matches && el.matches(ALL_SEL)
            && el.type !== 'hidden' && !el.classList.contains('no-autowidth');
    }

    // Kolom dibatasi per tabel: dua tabel/form berbeda dihitung terpisah.
    function containerOf(el) {
        return el.closest('table') || el.closest('form') || document.body;
    }

    function groupOf(el) {
        for (const key in GROUPS) if (el.matches(GROUPS[key].sel)) return key;
        return null;
    }

    // Hitung ulang satu kolom (satu grup) di dalam satu container.
    function syncGroup(container, key) {
        const g   = GROUPS[key];
        const els = Array.from(container.querySelectorAll(g.sel)).filter(isCandidate);
        if (!els.length) return;

        const m = measurer();
        if (!m) return;

        const cs  = getComputedStyle(els[0]);
        const box = (parseFloat(cs.paddingLeft) || 0) + (parseFloat(cs.paddingRight) || 0)
                  + (parseFloat(cs.borderLeftWidth) || 0) + (parseFloat(cs.borderRightWidth) || 0);

        m.style.fontSize      = cs.fontSize;
        m.style.fontFamily    = cs.fontFamily;
        m.style.fontWeight    = cs.fontWeight;
        m.style.letterSpacing = cs.letterSpacing;

        let max = 0;
        els.forEach(el => {
            m.textContent = el.value || '';
            max = Math.max(max, m.offsetWidth);
        });

        const w = Math.max(Math.ceil(max + box) + PAD, g.min) + 'px';
        els.forEach(el => {
            // 'important' wajib: banyak input memakai class .w-100 (Bootstrap = width:100%!important).
            el.style.setProperty('width', w, 'important');
            el.style.setProperty('min-width', w, 'important');
            el.style.setProperty('display', 'inline-block');
            if (el.value) el.title = el.value;      // isian panjang tetap bisa dilihat penuh
        });
    }

    // Hitung ulang semua kolom yang ada di dalam scope.
    function apply(scope) {
        const root  = !scope ? document : (scope.jquery ? scope[0] : (typeof scope === 'string' ? document.querySelector(scope) : scope));
        if (!root) return;

        const els = Array.from(root.querySelectorAll ? root.querySelectorAll(ALL_SEL) : []).filter(isCandidate);
        if (isCandidate(root)) els.push(root);

        const done = new Set();
        els.forEach(el => {
            const key = groupOf(el);
            if (!key) return;
            const container = containerOf(el);
            const tag = key + '|' + (container.dataset.awId || (container.dataset.awId = 'aw' + (++apply._seq)));
            if (done.has(tag)) return;             // satu grup cukup dihitung sekali
            done.add(tag);
            syncGroup(container, key);
        });
    }
    apply._seq = 0;

    // Saat mengetik: cukup hitung ulang kolom milik input itu.
    // 'blur' ikut dipantau karena NumFmt merapikan angka saat blur (60 -> 60.50), jadi lebarnya berubah.
    $(document).on('input blur change', ALL_SEL, function () {
        if (!isCandidate(this)) return;
        const key = groupOf(this);
        if (key) syncGroup(containerOf(this), key);
    });

    // Form dimuat via AJAX / baris ditambah dinamis: hitung otomatis, modul tidak perlu memanggil.
    // rAF supaya menunggu NumFmt selesai memformat angka & selectpicker selesai render.
    let pending = null;
    function schedule() {
        if (pending) cancelAnimationFrame(pending);
        pending = requestAnimationFrame(() => { pending = null; apply(document); });
    }

    $(function () { schedule(); });
    if (window.MutationObserver) {
        new MutationObserver(function (muts) {
            for (const m of muts) {
                for (const n of m.addedNodes) {
                    if (n.nodeType !== 1) continue;
                    if (isCandidate(n) || (n.querySelector && n.querySelector(ALL_SEL))) { schedule(); return; }
                }
            }
        }).observe(document.documentElement, { childList: true, subtree: true });
    }

    // Font web selesai dimuat -> hasil pengukuran berubah, hitung ulang.
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(() => schedule());

    return { apply, syncGroup, GROUPS };
})();
</script>