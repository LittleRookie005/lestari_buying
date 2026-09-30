<!-- Core JS -->
<!-- build:js assets/vendor/js/core.js -->

<script src="<?php echo e(asset('assets/vendor/libs/jquery/jquery.js')); ?>"></script>
<script src="<?php echo e(asset('assets/vendor/libs/popper/popper.js')); ?>"></script>
<script src="<?php echo e(asset('assets/vendor/js/bootstrap.js')); ?>"></script>
<script src="<?php echo e(asset('assets/vendor/libs/node-waves/node-waves.js')); ?>"></script>
<script src="<?php echo e(asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')); ?>"></script>
<script src="<?php echo e(asset('assets/vendor/libs/hammer/hammer.js')); ?>"></script>
<script src="<?php echo e(asset('assets/vendor/libs/i18n/i18n.js')); ?>"></script>
<script src="<?php echo e(asset('assets/vendor/libs/typeahead-js/typeahead.js')); ?>"></script>
<script src="<?php echo e(asset('assets/vendor/js/menu.js')); ?>"></script>

<!-- endbuild -->

<!-- Vendors JS -->
<script src="<?php echo e(asset('assets/vendor/libs/apex-charts/apexcharts.js')); ?>"></script>
<script src="<?php echo e(asset('assets/vendor/libs/swiper/swiper.js')); ?>"></script>

<script src="<?php echo e(asset('assets/vendor/libs/sweetalert2/sweetalert2.js')); ?>"></script>
<script src="<?php echo e(asset('assets/vendor/libs/bootstrap-select/bootstrap-select.js')); ?>"></script>
<script src="<?php echo asset('assets/css/lightbox/lightbox.js'); ?>"></script>
<script src="<?php echo e(asset('assets/vendor/libs/dropzone/dropzone.js')); ?>"></script>

<!-- Main JS -->
<script src="<?php echo e(asset('assets/js/main.js')); ?>"></script>

<!-- Page JS -->
<script src="<?php echo e(asset('assets/js/dashboards-analytics.js')); ?>"></script>
<script src="<?php echo e(asset('assets/vendor/libs/block-ui/block-ui.js ')); ?>"></script>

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
        back:           "<?php echo e(__('labels.back')); ?>",
        save:           "<?php echo e(__('labels.save')); ?>",
        save_draft:     "<?php echo e(__('labels.save_draft')); ?>",
        cancel:         "<?php echo e(__('labels.cancel')); ?>",
        delete:         "<?php echo e(__('labels.delete')); ?>",
        edit:           "<?php echo e(__('labels.edit')); ?>",
        update:         "<?php echo e(__('labels.update')); ?>",
        submit:         "<?php echo e(__('labels.submit')); ?>",
        print:          "<?php echo e(__('labels.print')); ?>",
        close:          "<?php echo e(__('labels.close')); ?>",
        confirm:        "<?php echo e(__('labels.confirm')); ?>",
        finalize:       "<?php echo e(__('labels.finalize')); ?>",
        refresh:        "<?php echo e(__('labels.refresh')); ?>",
        reset:          "<?php echo e(__('labels.reset')); ?>",
        search:         "<?php echo e(__('labels.search')); ?>",
        select:         "<?php echo e(__('labels.select')); ?>",
        add_row:        "<?php echo e(__('labels.add_row')); ?>",
        get_items:      "<?php echo e(__('labels.get_items')); ?>",
        ok:             "<?php echo e(__('labels.ok')); ?>",
        yes_remove:     "<?php echo e(__('labels.yes_remove')); ?>",
        purchase_order:     "<?php echo e(__('labels.purchase_order')); ?>",
        purchase_invoice:     "<?php echo e(__('labels.purchase_invoice')); ?>",
        ph_optional:     "<?php echo e(__('labels.ph_optional')); ?>",

        // ── Messages / Swal ──────────────────────────────────
        success:            "<?php echo e(__('messages.title_success')); ?>",
        saved:              "<?php echo e(__('messages.title_saved')); ?>",
        updated:            "<?php echo e(__('messages.title_updated')); ?>",
        added:              "<?php echo e(__('messages.title_added')); ?>",
        sent:               "<?php echo e(__('messages.title_sent')); ?>",
        failed:             "<?php echo e(__('messages.title_failed')); ?>",
        error:              "<?php echo e(__('messages.title_error')); ?>",
        oops:               "<?php echo e(__('messages.title_oops')); ?>",
        server_error:       "<?php echo e(__('messages.server_error')); ?>",
        data_not_found:     "<?php echo e(__('messages.data_not_found')); ?>",
        email_cannot_be_null:     "<?php echo e(__('messages.email_cannot_be_null')); ?>",

        // ── Confirm Dialogs ──────────────────────────────────
        confirm_save:           "<?php echo e(__('messages.confirm_save')); ?>",
        confirm_save_po_draft:  "<?php echo e(__('messages.confirm_save_po_draft')); ?>",
        confirm_save_quo_draft: "<?php echo e(__('messages.confirm_save_quo_draft')); ?>",
        confirm_save_rpi_draft: "<?php echo e(__('messages.confirm_save_rpi_draft')); ?>",
        confirm_save_dn_draft:  "<?php echo e(__('messages.confirm_save_dn_draft')); ?>",
        confirm_save_inv_draft: "<?php echo e(__('messages.confirm_save_inv_draft')); ?>",
        confirm_save_new_asset: "<?php echo e(__('messages.confirm_save_new_asset')); ?>",
        confirm_update_po:      "<?php echo e(__('messages.confirm_update_po')); ?>",
        confirm_update_quo:     "<?php echo e(__('messages.confirm_update_quo')); ?>",
        confirm_update_rpi:     "<?php echo e(__('messages.confirm_update_rpi')); ?>",
        confirm_update_dn:      "<?php echo e(__('messages.confirm_update_dn')); ?>",
        confirm_update_inv:     "<?php echo e(__('messages.confirm_update_inv')); ?>",
        confirm_update_asset:   "<?php echo e(__('messages.confirm_update_asset')); ?>",
        confirm_submit_send:    "<?php echo e(__('messages.confirm_submit_send')); ?>",
        confirm_submit_send_po: "<?php echo e(__('messages.confirm_submit_send_po')); ?>",
        confirm_submit_send_inv:"<?php echo e(__('messages.confirm_submit_send_inv')); ?>",
        confirm_submit_dn:      "<?php echo e(__('messages.confirm_submit_dn')); ?>",
        confirm_submit_pi:      "<?php echo e(__('messages.confirm_submit_pi')); ?>",
        confirm_submit_inquiry: "<?php echo e(__('messages.confirm_submit_inquiry')); ?>",
        confirm_finalize_rpi:   "<?php echo e(__('messages.confirm_finalize_rpi')); ?>",
        confirm_goods_receipt:  "<?php echo e(__('messages.confirm_goods_receipt')); ?>",
        selection_save_draft:  "<?php echo e(__('messages.selection_save_draft')); ?>",
        data_will_update:  "<?php echo e(__('messages.data_will_update')); ?>",
        data_will_submit:  "<?php echo e(__('messages.data_will_submit')); ?>",
        final_selection_msg:  "<?php echo e(__('messages.final_selection_msg')); ?>",
        multiple_email_msg:  "<?php echo e(__('messages.multiple_email_msg')); ?>",
        email_notif_msg:  "<?php echo e(__('messages.email_notif_msg')); ?>",
        confirm_sj_be_received:  "<?php echo e(__('messages.confirm_sj_be_received')); ?>",
        submit_send_email:  "<?php echo e(__('labels.submit_send_email')); ?>",

        // ── Result Titles ────────────────────────────────────
        po_sent:                "<?php echo e(__('messages.title_po_sent')); ?>",
        invoice_sent:           "<?php echo e(__('messages.title_invoice_sent')); ?>",
        dn_submitted:           "<?php echo e(__('messages.title_dn_submitted')); ?>",
        goods_received:         "<?php echo e(__('messages.title_goods_received')); ?>",
        rfq_sent:               "<?php echo e(__('messages.title_rfq_sent')); ?>",
        quotation_sent:               "<?php echo e(__('labels.quotation_sent')); ?>",

        // ── Validation ───────────────────────────────────────
        date_cannot_be_empty:   "<?php echo e(__('messages.date_cannot_be_empty')); ?>",
        trans_date_empty:       "<?php echo e(__('messages.trans_date_empty')); ?>",
        id_cannot_be_null:      "<?php echo e(__('messages.id_cannot_be_null')); ?>",
        add_at_least_1_item:    "<?php echo e(__('messages.add_at_least_1_item')); ?>",
        select_at_least_1_item: "<?php echo e(__('messages.select_at_least_1_item')); ?>",
        items_incomplete:       "<?php echo e(__('messages.items_incomplete')); ?>",
        no_items:               "<?php echo e(__('messages.no_items')); ?>",
        no_items_found:         "<?php echo e(__('messages.no_items_found')); ?>",
        incomplete_data:        "<?php echo e(__('messages.incomplete_data')); ?>",
        required_field:         "<?php echo e(__('messages.required_field')); ?>",
        receiver_name_required: "<?php echo e(__('messages.receiver_name_required')); ?>",
        at_least_one_remain:    "<?php echo e(__('messages.at_least_one_remain')); ?>",
        at_least_one_offer:     "<?php echo e(__('messages.at_least_one_offer')); ?>",
        all_offers_for_item:     "<?php echo e(__('messages.all_offers_for_item')); ?>",
        will_be_removed:     "<?php echo e(__('messages.will_be_removed')); ?>",
        cannot_remove:          "<?php echo e(__('messages.cannot_remove')); ?>",
        cannot_be_mixed:        "<?php echo e(__('messages.cannot_be_mixed')); ?>",
        remove_this_item:       "<?php echo e(__('messages.remove_this_item')); ?>",
        asset_name_required:    "<?php echo e(__('messages.asset_name_required')); ?>",
        search_cannot_empty:    "<?php echo e(__('messages.search_cannot_empty')); ?>",
        max_3_pi_per_product:    "<?php echo e(__('messages.max_3_pi_per_product')); ?>",
        chinese_name_req:    "<?php echo e(__('messages.chinese_name_req')); ?>",
        currency_req:    "<?php echo e(__('messages.currency_req')); ?>",
        price_req:    "<?php echo e(__('messages.price_req')); ?>",
        supplier_req:    "<?php echo e(__('messages.supplier_req')); ?>",
        please_select_item:    "<?php echo e(__('messages.please_select_item')); ?>",


        // ─── Batch 2 (auto-added) ───
        final:                   "<?php echo e(__('labels.final')); ?>",
        supplier_offer:          "<?php echo e(__('labels.supplier_offer')); ?>",
        entry_date:              "<?php echo e(__('labels.entry_date')); ?>",
        delivery:                "<?php echo e(__('labels.delivery')); ?>",
        shipping:                "<?php echo e(__('labels.shipping')); ?>",
        ship_to:                 "<?php echo e(__('labels.ship_to')); ?>",
        original:                "<?php echo e(__('labels.original')); ?>",
        supplier_copy:           "<?php echo e(__('labels.supplier_copy')); ?>",
        warehouse_copy:          "<?php echo e(__('labels.warehouse_copy')); ?>",
        no_photo:                "<?php echo e(__('labels.no_photo')); ?>",
        no_file:                 "<?php echo e(__('labels.no_file')); ?>",
        no_data_yet:             "<?php echo e(__('labels.no_data_yet')); ?>",
        warehouse:               "<?php echo e(__('labels.warehouse')); ?>",
        received:                "<?php echo e(__('labels.received')); ?>",
        in_transit:              "<?php echo e(__('labels.in_transit')); ?>",
        transit:                 "<?php echo e(__('labels.transit')); ?>",
        replied:                 "<?php echo e(__('labels.replied')); ?>",
        pending:                 "<?php echo e(__('labels.pending')); ?>",
        confirmed:               "<?php echo e(__('labels.confirmed')); ?>",
        paid:                    "<?php echo e(__('labels.paid')); ?>",
        unpaid:                  "<?php echo e(__('labels.unpaid')); ?>",
        partial:                 "<?php echo e(__('labels.partial')); ?>",
        payment:                 "<?php echo e(__('labels.payment')); ?>",
        net_total:               "<?php echo e(__('labels.net_total')); ?>",
        item_discount:           "<?php echo e(__('labels.item_discount')); ?>",
        addtl_discount:          "<?php echo e(__('labels.addtl_discount')); ?>",
        total_items:             "<?php echo e(__('labels.total_items')); ?>",
        total:             "<?php echo e(__('labels.total')); ?>",
        received_by:             "<?php echo e(__('labels.received_by')); ?>",
        manual:                  "<?php echo e(__('labels.manual')); ?>",
        lost:                    "<?php echo e(__('labels.lost')); ?>",
        in_use:                  "<?php echo e(__('labels.in_use')); ?>",
        maintenance:             "<?php echo e(__('labels.maintenance')); ?>",
        disposed:                "<?php echo e(__('labels.disposed')); ?>",
        will_be_replaced:        "<?php echo e(__('labels.will_be_replaced')); ?>",
        po:                      "<?php echo e(__('labels.po')); ?>",
        pi:                      "<?php echo e(__('labels.pi')); ?>",
        add_purchase_order:      "<?php echo e(__('labels.add_purchase_order')); ?>",
        add_purchase_inquiry:    "<?php echo e(__('labels.add_purchase_inquiry')); ?>",
        add_delivery_note:       "<?php echo e(__('labels.add_delivery_note')); ?>",
        add_to_po:               "<?php echo e(__('labels.add_to_po')); ?>",
        add_to_delivery_note:    "<?php echo e(__('labels.add_to_delivery_note')); ?>",
        add_to_invoice:          "<?php echo e(__('labels.add_to_invoice')); ?>",
        add_charges:             "<?php echo e(__('labels.add_charges')); ?>",
        add_new:                 "<?php echo e(__('labels.add_new')); ?>",
        add_role_access:         "<?php echo e(__('labels.add_role_access')); ?>",
        get_items_from_quotation: "<?php echo e(__('labels.get_items_from_quotation')); ?>",
        get_items_from_po:       "<?php echo e(__('labels.get_items_from_po')); ?>",
        create_rfq:              "<?php echo e(__('labels.create_rfq')); ?>",
        save_create_rfq:         "<?php echo e(__('labels.save_create_rfq')); ?>",
        print_rpi_final:         "<?php echo e(__('labels.print_rpi_final')); ?>",
        create_first_delivery_note: "<?php echo e(__('labels.create_first_delivery_note')); ?>",
        create_first_invoice:    "<?php echo e(__('labels.create_first_invoice')); ?>",
        add_first_asset:         "<?php echo e(__('labels.add_first_asset')); ?>",
        new_invoice:             "<?php echo e(__('labels.new_invoice')); ?>",
        create_invoice:          "<?php echo e(__('labels.create_invoice')); ?>",
        new_asset:               "<?php echo e(__('labels.new_asset')); ?>",
        export_csv:              "<?php echo e(__('labels.export_csv')); ?>",
        save_changes:            "<?php echo e(__('labels.save_changes')); ?>",
        reset_password:          "<?php echo e(__('labels.reset_password')); ?>",
        register_new_user:       "<?php echo e(__('labels.register_new_user')); ?>",
        start_scanning:          "<?php echo e(__('labels.start_scanning')); ?>",
        stop:                    "<?php echo e(__('labels.stop')); ?>",
        scan_again:              "<?php echo e(__('labels.scan_again')); ?>",
        scan:                    "<?php echo e(__('labels.scan')); ?>",
        confirm_receipt:         "<?php echo e(__('labels.confirm_receipt')); ?>",
        submit_send:             "<?php echo e(__('labels.submit_send')); ?>",
        save_asset:              "<?php echo e(__('labels.save_asset')); ?>",
        save_new_asset:          "<?php echo e(__('labels.save_new_asset')); ?>",
        quotation_no:            "<?php echo e(__('labels.quotation_no')); ?>",
        ref_rfq:                 "<?php echo e(__('labels.ref_rfq')); ?>",
        ref_rpi:                 "<?php echo e(__('labels.ref_rpi')); ?>",
        ref_sj:                  "<?php echo e(__('labels.ref_sj')); ?>",
        id_offer:                "<?php echo e(__('labels.id_offer')); ?>",
        asset_id:                "<?php echo e(__('labels.asset_id')); ?>",
        asset_name:              "<?php echo e(__('labels.asset_name')); ?>",
        asset_code:              "<?php echo e(__('labels.asset_code')); ?>",
        supplier_photos:         "<?php echo e(__('labels.supplier_photos')); ?>",
        supplier_attachment:     "<?php echo e(__('labels.supplier_attachment')); ?>",
        attachment_pi:           "<?php echo e(__('labels.attachment_pi')); ?>",
        items_from_rpi_read_only: "<?php echo e(__('labels.items_from_rpi_read_only')); ?>",
        po_has_been_sent:        "<?php echo e(__('labels.po_has_been_sent')); ?>",
        quotation_has_been_sent: "<?php echo e(__('labels.quotation_has_been_sent')); ?>",
        invoice_has_been_sent:   "<?php echo e(__('labels.invoice_has_been_sent')); ?>",
        delivery_note:           "<?php echo e(__('labels.delivery_note')); ?>",
        packing_list:            "<?php echo e(__('labels.packing_list')); ?>",
        document_timeline:       "<?php echo e(__('labels.document_timeline')); ?>",
        assets_to_generate:      "<?php echo e(__('labels.assets_to_generate')); ?>",
        remaining:               "<?php echo e(__('labels.remaining')); ?>",
        to_generate:             "<?php echo e(__('labels.to_generate')); ?>",
        preview_delivery_note:   "<?php echo e(__('labels.preview_delivery_note')); ?>",
        ph_find_product_quotation: "<?php echo e(__('labels.ph_find_product_quotation')); ?>",
        account:                 "<?php echo e(__('labels.account')); ?>",
        dashboard:               "<?php echo e(__('labels.dashboard')); ?>",
        setting:                 "<?php echo e(__('labels.setting')); ?>",
        settings:                "<?php echo e(__('labels.settings')); ?>",
        list_menu:               "<?php echo e(__('labels.list_menu')); ?>",
        quick_access:            "<?php echo e(__('labels.quick_access')); ?>",
        log_out:                 "<?php echo e(__('labels.log_out')); ?>",
        view_all_notifications:  "<?php echo e(__('labels.view_all_notifications')); ?>",
        calendar:                "<?php echo e(__('labels.calendar')); ?>",
        invoice_app:             "<?php echo e(__('labels.invoice_app')); ?>",
        user_app:                "<?php echo e(__('labels.user_app')); ?>",
        role_management:         "<?php echo e(__('labels.role_management')); ?>",
        buying_dashboard:        "<?php echo e(__('labels.buying_dashboard')); ?>",
        supplier_dashboard:      "<?php echo e(__('labels.supplier_dashboard')); ?>",
        full_overview_dashboard: "<?php echo e(__('labels.full_overview_dashboard')); ?>",
        light:                   "<?php echo e(__('labels.light')); ?>",
        dark:                    "<?php echo e(__('labels.dark')); ?>",
        system:                  "<?php echo e(__('labels.system')); ?>",
        loading_po_details:      "<?php echo e(__('labels.loading_po_details')); ?>",
        failed_to_load:          "<?php echo e(__('labels.failed_to_load')); ?>",
        error_loading_data:      "<?php echo e(__('labels.error_loading_data')); ?>",
        loading_data:      "<?php echo e(__('labels.loading_data')); ?>",
        not_yet:                 "<?php echo e(__('labels.not_yet')); ?>",
        done:                    "<?php echo e(__('labels.done')); ?>",
        items_from:                    "<?php echo e(__('labels.items_from')); ?>",
        cannot_be_added:                    "<?php echo e(__('labels.cannot_be_added')); ?>",
        items_added:                    "<?php echo e(__('labels.items_added')); ?>",
        items_incomplete_full:   "<?php echo e(__('messages.items_incomplete_full')); ?>",
        nothing_selected:        "<?php echo e(__('messages.nothing_selected')); ?>",
        name_required:           "<?php echo e(__('messages.name_required')); ?>",
        select_items_to_generate: "<?php echo e(__('messages.select_items_to_generate')); ?>",
        sj_must_be_received:     "<?php echo e(__('messages.sj_must_be_received')); ?>",
        po_already_sent:         "<?php echo e(__('messages.po_already_sent')); ?>",
        po_sent_cannot_modify:   "<?php echo e(__('messages.po_sent_cannot_modify')); ?>",
        asset_already_disposed:  "<?php echo e(__('messages.asset_already_disposed')); ?>",
        all_items_generated:     "<?php echo e(__('messages.all_items_generated')); ?>",
        confirm_submit_send_email: "<?php echo e(__('messages.confirm_submit_send_email')); ?>",
        po_cannot_combine_inv_sj: "<?php echo e(__('messages.po_cannot_combine_inv_sj')); ?>",
        inv_cannot_combine_po_sj: "<?php echo e(__('messages.inv_cannot_combine_po_sj')); ?>",
        sj_already_contain_items: "<?php echo e(__('messages.sj_already_contain_items')); ?>",
        no_items_available: "<?php echo e(__('messages.no_items_available')); ?>",
    };
</script>

<script>
// (function () {
//     const logo = document.getElementById('app-logo');
//     if (!logo) return;

//     const lightLogo = "<?php echo e(asset('/assets/img/admin-ajax.png')); ?>";
//     const darkLogo  = "<?php echo e(asset('/assets/img/logo-dark.png')); ?>";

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
</script><?php /**PATH /var/www/lestari_buying/resources/views/layouts/javascript.blade.php ENDPATH**/ ?>