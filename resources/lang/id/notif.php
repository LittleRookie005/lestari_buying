<?php

return [
    // ── UI ──
    'notifications'    => 'Notifikasi',
    'mark_all_read'    => 'Tandai semua dibaca',
    'mark_read'        => 'Tandai dibaca',
    'mark_unread'      => 'Tandai belum dibaca',
    'open_new_tab'     => 'Buka di tab baru',
    'no_notifications' => 'Belum ada notifikasi',
    'view_all'         => 'Lihat semua notifikasi',

    // ── Judul per modul / event ──
    'title' => [
        'PI'          => 'Purchase Information baru',
        'SO'          => 'Supplier Offer dikirim',
        'PIF'         => 'RPI Final difinalkan',
        'RFQ'         => 'Request for Quotation baru',
        'QTN'         => 'Quotation dikirim',
        'PO'          => 'Purchase Order baru',
        'PO_approval' => 'Purchase Order perlu persetujuan',
        'INV'         => 'Invoice dikirim',
        'SJ'          => 'Surat Jalan dikirim',
        'SJ_received' => 'Barang diterima',
        'PO_technician'=> 'Permintaan teknisi',
        'TRQ'         => 'Data teknisi diterima',
    ],

    // ── Pesan per modul / event (:code = kode dokumen) ──
    'message' => [
        'PI'          => 'Purchase Information :code sudah siap — silakan buat Supplier Offer.',
        'SO'          => 'Supplier Offer untuk :code telah dikirim.',
        'PIF'         => 'RPI Final :code telah difinalkan — Anda dapat membuat RFQ.',
        'RFQ'         => 'Request for Quotation :code sudah siap — silakan kirim Quotation Anda.',
        'QTN'         => 'Quotation :code telah dikirim — Anda dapat membuat Purchase Order.',
        'PO'          => 'Purchase Order :code telah dikirim — silakan siapkan pengiriman & invoice.',
        'PO_approval' => 'Purchase Order :code menunggu persetujuan Anda — silakan review atau revisi.',
        'INV'         => 'Invoice :code telah dikirim.',
        'SJ'          => 'Surat Jalan :code telah dikirim — silakan konfirmasi penerimaan.',
        'SJ_received' => 'Surat Jalan :code telah diterima oleh pembeli.',
        'PO_technician'=> 'Purchase Order :code juga meminta teknisi — silakan kirim data teknisinya.',
        'TRQ'         => 'Request Teknisi :code telah dikirim oleh supplier.',
    ],
];
