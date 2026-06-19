<?php

return [

    // ─── Generic CRUD ────────────────────────────────────────
    'success'           => '成功',
    'save_success'      => '数据保存成功。',
    'insert_success'    => '新增成功',
    'insert_failed'     => '新增失败',
    'update_success'    => '更新成功',
    'update_failed'     => '更新失败',
    'submit_success'    => '提交成功',
    'submit_failed'     => '提交失败',
    'delete_success'    => '数据删除成功。',
    'delete_failed'     => '删除失败。',
    'data_not_found'    => '未找到数据。',
    'document_not_found'=> '未找到文件。',
    'document_not_submitted' => '文件尚未提交。',
    'an_error_occurred' => '发生错误。',
    'server_error'      => '服务器错误',
    'updated_successfully'      => '更新成功',
    'select_one_for_each_item' => '请为每个项目选择一个，然后保存或完成。',
    'selection_save_draft' => '以下选择将保存为草稿：',
    'data_will_update' => '数据将会更新：',
    'final_selection_msg' => '以下选择将最终确定。此操作无法撤销：',
    'multiple_email_msg' => '多个电子邮件地址之间用逗号分隔。留空则不发送电子邮件。',
    'email_notif_msg' => '发送电子邮件通知（可选）',

    // ─── Validation ──────────────────────────────────────────
    'at_least_one_item'     => '至少选择一个项目。',
    'please_select_item'    => '请至少选择一个项目。',
    'qrcode_required'       => '需要二维码。',
    'date_cannot_be_empty'  => '日期不能为空。',
    'trans_date_empty'      => '交易日期不能为空。',
    'id_cannot_be_null'     => 'ID 不能为空。',
    'add_at_least_1_item'   => '请至少添加一个项目。',
    'select_at_least_1_item'=> '请至少选择一个项目。',
    'items_incomplete'      => '部分项目不完整或数量不能为零。',
    'no_items'              => '没有项目',
    'no_items_found'        => '未找到项目。',
    'incomplete_data'       => '数据不完整',
    'required_field'        => '必填字段',
    'receiver_name_required'=> '收件人名称为必填项。',
    'max_3_pi_per_product'  => '每个产品最多 3 条采购信息。',
    'cannot_remove'         => '无法删除。',
    'cannot_be_mixed'       => '不能混合。',
    'at_least_one_remain'   => '至少保留一个项目。',
    'at_least_one_offer'    => '至少需要一个报价。',
    'search_cannot_empty'   => '搜索不能为空。',
    'data_already_exists'   => '数据已存在。',
    'all_offers_for_item'   => '项目序号的所有报价',
    'will_be_removed'   => '将被删除。',
    'email_cannot_be_null'  => '电子邮件不能为空',

    // ─── Purchase Order ──────────────────────────────────────
    'po_not_found'          => 'PO 未找到。',
    'po_already_submitted'  => 'PO 已提交。',
    'po_cannot_modify'      => 'PO 已提交，无法修改。',
    'po_processed'          => '采购订单处理成功。',

    // ─── Invoice ─────────────────────────────────────────────
    'invoice_not_found'     => '发票未找到。',
    'id_invoice_not_found'  => '发票 ID 未找到。',
    'invoice_already_submitted' => '发票已提交。',
    'invoice_cannot_modify' => '发票已提交，无法修改。',
    'invoice_processed'     => '发票处理成功。',

    // ─── Quotation ───────────────────────────────────────────
    'quotation_not_found'   => '报价未找到。',
    'quotation_already_submitted' => '报价已提交。',
    'quotation_cannot_modify'=> '报价已提交，无法修改。',
    'quotation_submitted'   => '报价提交成功。',

    // ─── RFQ ─────────────────────────────────────────────────
    'rfq_not_found'         => 'RFQ 未找到。',
    'rfq_already_submitted' => 'RFQ 已提交。',
    'rfq_submitted'         => 'RFQ 提交成功。',

    // ─── RPI Final ───────────────────────────────────────────
    'rpi_final_not_found'   => 'RPI Final 未找到。',
    'rpi_final_already_finalized' => 'RPI Final 已定稿。',
    'rpi_final_finalized'   => 'RPI Final 定稿成功。',
    'rpi_final_not_finalized'=> 'RPI Final 未找到或尚未定稿。',

    // ─── Delivery Note ───────────────────────────────────────
    'sj_not_found'          => '送货单未找到。',
    'goods_receipt_confirmed'=> '收货确认成功。',
    'already_confirmed'     => '文件已确认。',
    'not_submitted_cannot_confirm' => '文件尚未提交，无法确认。',

    // ─── Asset ───────────────────────────────────────────────
    'asset_not_found'       => '资产未找到。',
    'asset_name_required'   => '资产名称不能为空。',
    'assets_generated'      => '资产已生成！',
    'no_items_to_generate'  => '没有可生成的项目。',
    'generate_failed'       => '生成失败。',

    // ─── Confirm Dialog Titles ───────────────────────────────
    'confirm_save'              => '保存',
    'confirm_save_po_draft'     => '保存 PO 草稿',
    'confirm_save_quo_draft'    => '保存报价草稿',
    'confirm_save_rpi_draft'    => '保存 RPI Final 草稿',
    'confirm_save_dn_draft'     => '保存送货单草稿',
    'confirm_save_inv_draft'    => '保存发票草稿',
    'confirm_save_new_asset'    => '保存新资产',
    'confirm_update_po'         => '更新 PO',
    'confirm_update_quo'        => '更新报价',
    'confirm_update_rpi'        => '更新 RPI Final',
    'confirm_update_dn'         => '更新送货单',
    'confirm_update_inv'        => '更新发票',
    'confirm_update_asset'      => '更新资产',
    'confirm_submit_send'       => '提交并发送',
    'confirm_submit_send_po'    => '提交并发送 PO',
    'confirm_submit_send_inv'   => '提交并发送发票',
    'confirm_submit_dn'         => '提交送货单',
    'confirm_submit_pi'         => '提交采购信息',
    'confirm_submit_inquiry'    => '提交采购询价',
    'confirm_finalize_rpi'      => '定稿 RPI',
    'confirm_goods_receipt'     => '确认收货',

    // ─── Success Titles ──────────────────────────────────────
    'title_success'         => '成功！',
    'title_saved'           => '已保存！',
    'title_updated'         => '已更新！',
    'title_added'           => '已添加',
    'title_sent'            => '已发送！',
    'title_po_sent'         => 'PO 已发送！',
    'title_invoice_sent'    => '发票已发送！',
    'title_dn_submitted'    => '送货单已提交！',
    'title_goods_received'  => '已收货！',
    'title_rfq_sent'        => 'RFQ 已发送！',
    'confirmation'        => '确认',

    // ─── Error Titles ────────────────────────────────────────
    'title_failed'          => '失败',
    'title_error'           => '错误',
    'title_oops'            => '出错了...',

    // ─── Dynamic ─────────────────────────────────────────────
    'submit_success_email'  => '提交成功，邮件已发送至',
    'email_sent_to'         => '邮件已发送至',
    'remove_this_item'      => '删除此项目？',

    // ─── Login / Setting ─────────────────────────────────────
    'login_failed'          => '登录失败！',
    'register_success'      => '注册成功！',
    'password_required'     => '密码为必填项！',
    'password_changed'      => '密码修改成功！',
    'old_password_wrong'    => '旧密码错误！',
    'password_same_as_name' => '密码不能与用户名相同！',
    'old_new_same'          => '新旧密码不能相同！',
    'confirm_password_wrong'=> '确认密码不正确！',
    'user_inactive'         => '用户已停用！',
    'edit_success'          => '编辑成功！',
    'input_failed'          => '录入失败！',
    'please_try_again'      => '请重试！',

];
