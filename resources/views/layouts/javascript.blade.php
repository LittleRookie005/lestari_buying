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