<?php

return [
    // ── 界面 ──
    'notifications'    => '通知',
    'mark_all_read'    => '全部标为已读',
    'mark_read'        => '标为已读',
    'mark_unread'      => '标为未读',
    'open_new_tab'     => '在新标签页打开',
    'no_notifications' => '暂无通知',
    'view_all'         => '查看全部通知',

    // ── 各模块/事件标题 ──
    'title' => [
        'PI'          => '新的采购信息',
        'SO'          => '供应商报价已提交',
        'PIF'         => '最终采购信息已确定',
        'RFQ'         => '新的询价请求',
        'QTN'         => '报价单已提交',
        'PO'          => '新的采购订单',
        'PO_approval' => '采购订单待审批',
        'INV'         => '发票已提交',
        'SJ'          => '送货单已提交',
        'SJ_received' => '货物已签收',
        'PO_technician'=> '技术员申请',
        'TRQ'         => '已收到技术员资料',
    ],

    // ── 各模块/事件消息（:code = 单据编号）──
    'message' => [
        'PI'          => '采购信息 :code 已就绪 — 请准备供应商报价。',
        'SO'          => ':code 的供应商报价已提交。',
        'PIF'         => '最终采购信息 :code 已确定 — 您可以创建询价。',
        'RFQ'         => '询价请求 :code 已就绪 — 请提交您的报价单。',
        'QTN'         => '报价单 :code 已提交 — 您可以创建采购订单。',
        'PO'          => '采购订单 :code 已发送 — 请准备送货与发票。',
        'PO_approval' => '采购订单 :code 正在等待您的审批 — 请审核或修改。',
        'INV'         => '发票 :code 已提交。',
        'SJ'          => '送货单 :code 已提交 — 请确认收货。',
        'SJ_received' => '送货单 :code 已被买方签收。',
        'PO_technician'=> '采购订单 :code 同时申请技术员 — 请提交技术员资料。',
        'TRQ'         => '技术员申请 :code 已由供应商提交。',
    ],
];
