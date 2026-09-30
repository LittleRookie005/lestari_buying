<?php

return [
    // ── UI ──
    'notifications'    => 'Notifications',
    'mark_all_read'    => 'Mark all as read',
    'mark_read'        => 'Mark as read',
    'mark_unread'      => 'Mark as unread',
    'open_new_tab'     => 'Open in new tab',
    'no_notifications' => 'No notifications yet',
    'view_all'         => 'View all notifications',

    // ── Title per module / event ──
    'title' => [
        'PI'          => 'New Purchase Information',
        'SO'          => 'Supplier Offer submitted',
        'PIF'         => 'RPI Final finalized',
        'RFQ'         => 'New Request for Quotation',
        'QTN'         => 'Quotation submitted',
        'PO'          => 'New Purchase Order',
        'PO_approval' => 'Purchase Order needs approval',
        'INV'         => 'Invoice submitted',
        'SJ'          => 'Delivery Note submitted',
        'SJ_received' => 'Goods received',
        'PO_technician'=> 'Technician requested',
        'TRQ'         => 'Technician data received',
    ],

    // ── Message per module / event (:code = document code) ──
    'message' => [
        'PI'          => 'Purchase Information :code is ready — please prepare a Supplier Offer.',
        'SO'          => 'Supplier Offer for :code has been submitted.',
        'PIF'         => 'RPI Final :code has been finalized — you can create an RFQ.',
        'RFQ'         => 'Request for Quotation :code is ready — please submit your Quotation.',
        'QTN'         => 'Quotation :code has been submitted — you can create a Purchase Order.',
        'PO'          => 'Purchase Order :code has been sent — please prepare delivery & invoice.',
        'PO_approval' => 'Purchase Order :code is awaiting your approval — please review or revise.',
        'INV'         => 'Invoice :code has been submitted.',
        'SJ'          => 'Delivery Note :code has been submitted — please confirm receipt.',
        'SJ_received' => 'Delivery Note :code has been received by the buyer.',
        'PO_technician'=> 'Purchase Order :code also requests a technician — please submit the technician data.',
        'TRQ'         => 'Technician Request :code has been submitted by the supplier.',
    ],
];
