<?php

return [

    // ─── Generic CRUD ────────────────────────────────────────
    'success'           => 'Success',
    'save_success'      => 'Data saved successfully.',
    'insert_success'    => 'Insert Success',
    'insert_failed'     => 'Insert Failed',
    'update_success'    => 'Update Success',
    'update_failed'     => 'Update Failed',
    'submit_success'    => 'Submit Success',
    'submit_failed'     => 'Submit Failed',
    'delete_success'    => 'Data deleted successfully.',
    'delete_failed'     => 'Delete failed.',
    'data_not_found'    => 'Data not found.',
    'document_not_found'=> 'Document not found.',
    'document_not_submitted' => 'Document has not been submitted.',
    'an_error_occurred' => 'An error occurred.',
    'server_error'      => 'Server Error',
    'updated_successfully'      => 'Updated successfully.',
    'select_one_for_each_item' => 'Select one for each item, then save or complete.',
    'selection_save_draft' => 'The following selections will be saved as draft:',
    'data_will_update' => 'The data will be updated:',
    'final_selection_msg' => 'The following selections will be finalized. This action cannot be undone:',
    'multiple_email_msg' => 'Separate multiple email addresses with commas. Leave blank to skip sending emails.',
    'email_notif_msg' => 'Send Email Notification (Optional)',

    // ─── Validation ──────────────────────────────────────────
    'at_least_one_item'     => 'At least one item must be selected.',
    'please_select_item'    => 'Please select at least one item.',
    'qrcode_required'       => 'QRCode is required.',
    'date_cannot_be_empty'  => 'Date cannot be empty.',
    'trans_date_empty'      => 'Trans Date cannot be empty.',
    'id_cannot_be_null'     => 'ID cannot be null.',
    'add_at_least_1_item'   => 'Please add at least one item.',
    'select_at_least_1_item'=> 'Please select at least one item.',
    'items_incomplete'      => 'Some items are incomplete or quantity cannot be zero.',
    'no_items'              => 'No Items',
    'no_items_found'        => 'No items found.',
    'incomplete_data'       => 'Incomplete Data',
    'required_field'        => 'Required Field',
    'receiver_name_required'=> 'Receiver name is required.',
    'max_3_pi_per_product'  => 'Maximum 3 Purchase Informations per product.',
    'cannot_remove'         => 'Cannot remove.',
    'cannot_be_mixed'       => 'Cannot be mixed.',
    'at_least_one_remain'   => 'At least one item must remain.',
    'at_least_one_offer'    => 'At least one offer is required.',
    'search_cannot_empty'   => 'Search cannot be empty.',
    'data_already_exists'   => 'Data already exists.',
    'all_offers_for_item'   => 'All offers for item no.',
    'will_be_removed'   => 'will be removed.',
    'email_cannot_be_null'  => 'Email cannot be null',

    // ─── Purchase Order ──────────────────────────────────────
    'po_not_found'          => 'PO not found.',
    'po_already_submitted'  => 'PO has already been submitted.',
    'po_cannot_modify'      => 'PO has already been submitted and cannot be modified.',
    'po_processed'          => 'Purchase Order processed successfully.',

    // ─── Invoice ─────────────────────────────────────────────
    'invoice_not_found'     => 'Invoice not found.',
    'id_invoice_not_found'  => 'ID Invoice not found.',
    'invoice_already_submitted' => 'Invoice has already been submitted.',
    'invoice_cannot_modify' => 'Invoice has already been submitted and cannot be modified.',
    'invoice_processed'     => 'Invoice processed successfully.',

    // ─── Quotation ───────────────────────────────────────────
    'quotation_not_found'   => 'Quotation not found.',
    'quotation_already_submitted' => 'Quotation has already been submitted.',
    'quotation_cannot_modify'=> 'Quotation has already been submitted and cannot be modified.',
    'quotation_submitted'   => 'Quotation submitted successfully.',

    // ─── RFQ ─────────────────────────────────────────────────
    'rfq_not_found'         => 'RFQ not found.',
    'rfq_already_submitted' => 'RFQ has already been submitted.',
    'rfq_submitted'         => 'RFQ submitted successfully.',

    // ─── RPI Final ───────────────────────────────────────────
    'rpi_final_not_found'   => 'RPI Final not found.',
    'rpi_final_already_finalized' => 'RPI Final has already been finalized.',
    'rpi_final_finalized'   => 'RPI Final has been finalized successfully.',
    'rpi_final_not_finalized'=> 'RPI Final not found or not yet finalized.',

    // ─── Delivery Note ───────────────────────────────────────
    'sj_not_found'          => 'Delivery Note not found.',
    'goods_receipt_confirmed'=> 'Goods receipt confirmed successfully.',
    'already_confirmed'     => 'The document has already been confirmed.',
    'not_submitted_cannot_confirm' => 'The document has not been submitted and cannot be confirmed.',

    // ─── Asset ───────────────────────────────────────────────
    'asset_not_found'       => 'Asset not found.',
    'asset_name_required'   => 'Asset name cannot be empty.',
    'assets_generated'      => 'Assets generated!',
    'no_items_to_generate'  => 'No items available to generate.',
    'generate_failed'       => 'Generate failed.',

    // ─── Confirm Dialog Titles ───────────────────────────────
    'confirm_save'              => 'Save',
    'confirm_save_po_draft'     => 'Save PO Draft',
    'confirm_save_quo_draft'    => 'Save Quotation Draft',
    'confirm_save_rpi_draft'    => 'Save RPI Final Draft',
    'confirm_save_dn_draft'     => 'Save Delivery Note Draft',
    'confirm_save_inv_draft'    => 'Save Invoice Draft',
    'confirm_save_new_asset'    => 'Save New Asset',
    'confirm_update_po'         => 'Update PO',
    'confirm_update_quo'        => 'Update Quotation',
    'confirm_update_rpi'        => 'Update RPI Final',
    'confirm_update_dn'         => 'Update Delivery Note',
    'confirm_update_inv'        => 'Update Invoice',
    'confirm_update_asset'      => 'Update Asset',
    'confirm_submit_send'       => 'Submit & Send',
    'confirm_submit_send_po'    => 'Submit & Send PO',
    'confirm_submit_send_inv'   => 'Submit & Send Invoice',
    'confirm_submit_dn'         => 'Submit Delivery Note',
    'confirm_submit_pi'         => 'Submit Purchase Information',
    'confirm_submit_inquiry'    => 'Submit Purchase Inquiry',
    'confirm_finalize_rpi'      => 'Finalize RPI',
    'confirm_goods_receipt'     => 'Confirm Goods Receipt',

    // ─── Success Titles ──────────────────────────────────────
    'title_success'         => 'Success!',
    'title_saved'           => 'Saved!',
    'title_updated'         => 'Updated!',
    'title_added'           => 'Added',
    'title_sent'            => 'Sent!',
    'title_po_sent'         => 'PO Sent!',
    'title_invoice_sent'    => 'Invoice Sent!',
    'title_dn_submitted'    => 'Delivery Note Submitted!',
    'title_goods_received'  => 'Goods Received!',
    'title_rfq_sent'        => 'RFQ Sent!',

    // ─── Error Titles ────────────────────────────────────────
    'title_failed'          => 'Failed',
    'title_error'           => 'Error',
    'title_oops'            => 'Oops...',

    // ─── Dynamic ─────────────────────────────────────────────
    'submit_success_email'  => 'Submit Success, Email sent to',
    'email_sent_to'         => 'The email has been sent',
    'remove_this_item'      => 'Remove this item?',
    'confirmation'      => 'Confirmation',

    // ─── Login / Setting ─────────────────────────────────────
    'login_failed'          => 'Login Failed!',
    'register_success'      => 'Register Success!',
    'password_required'     => 'Password is required!',
    'password_changed'      => 'Password Changed Successfully!',
    'old_password_wrong'    => 'Old password is wrong!',
    'password_same_as_name' => 'Password cannot be same as username!',
    'old_new_same'          => 'Old and new password cannot be the same!',
    'confirm_password_wrong'=> 'Confirmation password is wrong!',
    'user_inactive'         => 'User is inactive!',
    'edit_success'          => 'Edit Success!',
    'input_failed'          => 'Input Failed!',
    'please_try_again'      => 'Please try again!',

];
