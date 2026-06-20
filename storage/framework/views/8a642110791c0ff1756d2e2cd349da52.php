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
</script><?php /**PATH /var/www/lestari_buying/resources/views/layouts/javascript.blade.php ENDPATH**/ ?>