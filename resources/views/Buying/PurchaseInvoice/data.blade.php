<div class="pi-index-wrap">

    {{-- ── Toolbar 工具栏 ── --}}
    <div class="pi-toolbar">
        <div class="pi-toolbar-left">
            <div class="pi-search-box">
                <i class="fa-solid fa-magnifying-glass pi-search-icon"></i>
                <input type="text" class="pi-search" id="searchInput"
                       placeholder="Search invoice / supplier..."
                       oninput="filterTable()">
            </div>
        </div>
        <div class="pi-toolbar-right">
            <button class="btn-pi btn-pi-primary" onclick="klikAddPI()" title="新建采购发票">
                <i class="fa-solid fa-plus fa-sm"></i>
                <span>New Invoice</span>
            </button>
        </div>
    </div>

    {{-- ── Filter tabs 筛选 ── --}}
    <div class="filter-tabs">
        <div class="filter-tab active" onclick="setFilter('all', this)">
            <span class="ft-en">All</span>
            <span class="ft-cn">全部</span>
        </div>
        <div class="filter-tab" onclick="setFilter('draft', this)">
            <span class="ft-en">Draft</span>
            <span class="ft-cn">草稿</span>
        </div>
        <div class="filter-tab" onclick="setFilter('sent', this)">
            <span class="ft-en">Sent</span>
            <span class="ft-cn">已发送</span>
        </div>
        {{-- <div class="filter-tab" onclick="setFilter('paid', this)">
            <span class="ft-en">Paid</span>
            <span class="ft-cn">已付</span>
        </div>
        <div class="filter-tab" onclick="setFilter('unpaid', this)">
            <span class="ft-en">Unpaid</span>
            <span class="ft-cn">未付</span>
        </div>
        <div class="filter-tab" onclick="setFilter('partial', this)">
            <span class="ft-en">Partial</span>
            <span class="ft-cn">部分付</span>
        </div> --}}
    </div>

    {{-- ── Table 表格 ── --}}
    <div class="pi-table-card">
        <div class="table-responsive">
            <table id="piTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th style="text-align:center;">
                            <span class="th-en">Invoice</span>
                            <span class="th-cn">发票编号</span>
                        </th>
                        <th>
                            <span class="th-en">Date</span>
                            <span class="th-cn">日期</span>
                        </th>
                        <th>
                            <span class="th-en">Due Date</span>
                            <span class="th-cn">到期日</span>
                        </th>
                        <th>
                            <span class="th-en">Supplier</span>
                            <span class="th-cn">供应商</span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en">Items</span>
                            <span class="th-cn">项目</span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en">Currency</span>
                            <span class="th-cn">币种</span>
                        </th>
                        <th style="text-align:right;">
                            <span class="th-en">Total</span>
                            <span class="th-cn">总计</span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en">Status</span>
                            <span class="th-cn">状态</span>
                        </th>
                        {{-- <th style="text-align:center;">
                            <span class="th-en">Payment</span>
                            <span class="th-cn">付款</span>
                        </th> --}}
                        <th style="text-align:center;">
                            <span class="th-en">Action</span>
                            <span class="th-cn">操作</span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataINV as $q)
                    <tr data-id="{{ $q->ID }}"
                        data-status="{{ strtolower($q->StatusPI ?? 'draft') }}"
                        data-payment="{{ strtolower($q->PaymentStatus ?? 'unpaid') }}"
                        data-search="{{ strtolower(($q->Supplier ?? '') . ' ' . ($q->CodePI ?? '')) }}"
                        id="row-{{ $q->ID }}" onclick="klikProses({{ $q->ID }})">

                        <td class="td-num" data-label="No.">{{ $loop->iteration }}</td>

                        <td style="text-align:center;" data-label="Invoice">
                            <span class="pi-chip">{{ $q->CodePI ?? '-' }}</span>
                        </td>

                        <td class="td-date" data-label="Date">
                            {{ $q->TransDate ? \Carbon\Carbon::parse($q->TransDate)->format('d M Y') : '-' }}
                        </td>

                        <td class="td-date" data-label="Due Date">
                            {{ $q->DueDate ? \Carbon\Carbon::parse($q->DueDate)->format('d M Y') : '-' }}
                        </td>

                        <td data-label="Supplier">
                            <div class="sup-pill">{{ $q->Supplier ?: '-' }}</div>
                        </td>

                        <td style="text-align:center;" data-label="Items">
                            <span class="item-count">{{ $q->TotalItem ?? 0 }}</span>
                        </td>

                        <td style="text-align:center;" class="td-currency" data-label="Currency">
                            {{ $q->Currency ?? '-' }}
                        </td>

                        <td style="text-align:right;" data-label="Total">
                            <span class="total-val">{{ number_format($q->GrandTotal ?? 0, 2, '.', ',') }}</span>
                        </td>

                        <td style="text-align:center;" data-label="Status">
                            @if(strtolower($q->StatusPI ?? '') === 'sent')
                                <span class="badge-pi badge-pi-sent" title="已发送">
                                    <i class="fa-solid fa-paper-plane fa-2xs"></i> Sent
                                </span>
                            @else
                                <span class="badge-pi badge-pi-draft" title="草稿">
                                    <i class="fa-regular fa-file fa-2xs"></i> Draft
                                </span>
                            @endif
                        </td>

                        {{-- <td style="text-align:center;" data-label="Payment">
                            @php $pay = strtolower($q->PaymentStatus ?? 'unpaid'); @endphp
                            @if($pay === 'paid')
                                <span class="badge-pi badge-pi-paid" title="已付">
                                    <i class="fa-solid fa-circle-check fa-2xs"></i> Paid
                                </span>
                            @elseif($pay === 'partial')
                                <span class="badge-pi badge-pi-partial" title="部分付">
                                    <i class="fa-solid fa-clock fa-2xs"></i> Partial
                                </span>
                            @else
                                <span class="badge-pi badge-pi-unpaid" title="未付">
                                    <i class="fa-solid fa-circle-xmark fa-2xs"></i> Unpaid
                                </span>
                            @endif
                        </td> --}}

                        <td style="text-align:center;" data-label="">
                            <button class="btn-pi-action"
                                    onclick="klikProses({{ $q->ID }})"
                                    title="处理 Process">
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11">
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <i class="fa-solid fa-file-invoice"></i>
                                </div>
                                <div class="empty-title">No invoices yet</div>
                                <div class="empty-sub">还没有创建采购发票</div>
                                <button class="btn-pi btn-pi-primary" onclick="klikAddPI()" style="margin-top:1rem;">
                                    <i class="fa-solid fa-plus fa-sm"></i>
                                    <span>Create First Invoice</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<div id="tampil"></div>