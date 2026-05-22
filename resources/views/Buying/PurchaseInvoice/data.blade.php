<div class="pi-index-wrap">

    {{-- ── Toolbar 工具栏 ── --}}
    <div class="pi-toolbar">
        <div class="pi-toolbar-left">
            <input type="text" class="pi-search" id="searchInput"
                   placeholder="Search invoice / supplier 搜索发票/供应商..."
                   oninput="filterTable()">
        </div>
        <div class="pi-toolbar-right">
            <button class="btn-pi btn-pi-primary" onclick="klikAddPI()">
                <i class="fa-solid fa-plus fa-sm"></i>
                Add Purchase Invoice 新建采购发票
            </button>
        </div>
    </div>

    {{-- ── Filter tabs 筛选 ── --}}
    <div class="filter-tabs">
        <div class="filter-tab active" onclick="setFilter('all', this)">All 全部</div>
        <div class="filter-tab" onclick="setFilter('draft', this)">Draft 草稿</div>
        <div class="filter-tab" onclick="setFilter('sent', this)">Sent 已发送</div>
        <div class="filter-tab" onclick="setFilter('paid', this)">Paid 已付</div>
        <div class="filter-tab" onclick="setFilter('unpaid', this)">Unpaid 未付</div>
        <div class="filter-tab" onclick="setFilter('partial', this)">Partial 部分付</div>
    </div>

    {{-- ── Table 表格 ── --}}
    <div class="pi-table-card">
        <div class="table-responsive">
            <table id="piTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th style="text-align:center;">Invoice Code 发票编号</th>
                        <th>Date 日期</th>
                        <th>Due Date 到期日</th>
                        <th>Supplier 供应商</th>
                        <th style="text-align:center;">Items 项目</th>
                        <th style="text-align:center;">Currency 币种</th>
                        <th style="text-align:right;">Total 总计</th>
                        <th style="text-align:center;">Status 状态</th>
                        <th style="text-align:center;">Payment 付款</th>
                        <th style="text-align:center;">Action 操作</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataINV as $q)
                    <tr data-id="{{ $q->ID }}"
                        data-status="{{ strtolower($q->Status ?? 'draft') }}"
                        data-payment="{{ strtolower($q->PaymentStatus ?? 'unpaid') }}"
                        data-search="{{ strtolower(($q->Supplier ?? '') . ' ' . ($q->CodeINV ?? '')) }}"
                        id="row-{{ $q->ID }}">

                        <td style="color:var(--pi-muted);font-size:.78rem;">{{ $loop->iteration }}</td>

                        <td style="text-align:center;">
                            <span class="pi-chip">{{ $q->CodeINV ?? '-' }}</span>
                        </td>

                        <td style="font-size:.78rem;">
                            {{ $q->TransDate ? \Carbon\Carbon::parse($q->TransDate)->format('d M Y') : '-' }}
                        </td>

                        <td style="font-size:.78rem;">
                            {{ $q->DueDate ? \Carbon\Carbon::parse($q->DueDate)->format('d M Y') : '-' }}
                        </td>

                        <td>
                            <div class="sup-pill">{{ $q->Supplier ?: '-' }}</div>
                        </td>

                        <td style="text-align:center;">
                            <span class="item-count">{{ $q->TotalItem ?? 0 }} item</span>
                        </td>

                        <td style="text-align:center; font-size:.78rem;">
                            {{ $q->Currency ?? '-' }}
                        </td>

                        <td style="text-align:right;">
                            <span class="total-val">{{ number_format($q->GrandTotal ?? 0, 2, '.', ',') }}</span>
                        </td>

                        <td style="text-align:center;">
                            @if(strtolower($q->Status ?? '') === 'sent')
                                <span class="badge-pi-sent">Sent 已发送</span>
                            @else
                                <span class="badge-pi-draft">Draft 草稿</span>
                            @endif
                        </td>

                        <td style="text-align:center;">
                            @php $pay = strtolower($q->PaymentStatus ?? 'unpaid'); @endphp
                            @if($pay === 'paid')
                                <span class="badge-pi-paid">Paid 已付</span>
                            @elseif($pay === 'partial')
                                <span class="badge-pi-partial">Partial 部分付</span>
                            @else
                                <span class="badge-pi-unpaid">Unpaid 未付</span>
                            @endif
                        </td>

                        <td style="text-align:center;">
                            <button class="btn-pi btn-pi-out"
                                    style="padding:.25rem .625rem;font-size:.75rem;"
                                    onclick="klikProses({{ $q->ID }})">
                                <i class="fa-solid fa-arrow-right fa-xs"></i>
                                Process 处理
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11">
                            <div class="empty-state">
                                <i class="fa-solid fa-file-invoice"></i>
                                No purchase invoice created yet.<br>还没有创建采购发票。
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