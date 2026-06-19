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
        final_selection_msg:  "{{ __('messages.final_selection_msg') }}",
        multiple_email_msg:  "{{ __('messages.multiple_email_msg') }}",
        email_notif_msg:  "{{ __('messages.email_notif_msg') }}",
        submit_send_email:  "{{ __('labels.submit_send_email') }}",

        // ── Result Titles ────────────────────────────────────
        po_sent:                "{{ __('messages.title_po_sent') }}",
        invoice_sent:           "{{ __('messages.title_invoice_sent') }}",
        dn_submitted:           "{{ __('messages.title_dn_submitted') }}",
        goods_received:         "{{ __('messages.title_goods_received') }}",
        rfq_sent:               "{{ __('messages.title_rfq_sent') }}",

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