{{-- data.blade.php --}}

<div class="pi-index-wrap" @if($viewOnly ?? false) style="display:none;" @endif>

    {{-- ── Toolbar 工具栏 ── --}}
    <div class="pi-toolbar">
        <div class="pi-toolbar-left">
            <div class="pi-search-box">
                <i class="fa-solid fa-magnifying-glass pi-search-icon"></i>
                <input type="text" class="pi-search" id="searchInput"
                       {{-- placeholder="Find delivery note / supplier..." --}}
                       placeholder="{{ __('labels.ph_find_dn') }}"
                       oninput="filterTable()">
            </div>
        </div>
        <div class="pi-toolbar-right">
            <button class="btn-pi btn-pi-primary" onclick="klikAddSJ()" 
            {{-- title="新建送货单" --}}
            title="{{ __('labels.add_delivery_note') }}"
            >
                <i class="fa-solid fa-plus fa-sm"></i>
                {{-- <span>Add Delivery Note</span> --}}
                <span>{{ __('labels.add_delivery_note') }}</span>
            </button>
        </div>
    </div>

    {{-- ── Filter tabs 筛选 ── --}}
    <div class="filter-tabs">
        <div class="filter-tab active" onclick="setFilter('all', this)">
            <span class="ft-en">{{ __('labels.all') }}</span>
            {{-- <span class="ft-cn">全部</span> --}}
        </div>
        <div class="filter-tab" onclick="setFilter('draft', this)">
            <span class="ft-en">{{ __('labels.badge_draft') }}</span>
            {{-- <span class="ft-cn">草稿</span> --}}
        </div>
        <div class="filter-tab" onclick="setFilter('submitted', this)">
            <span class="ft-en">{{ __('labels.badge_submitted') }}</span>
            {{-- <span class="ft-cn">已提交</span> --}}
        </div>
        <div class="filter-tab" onclick="setFilter('received', this)">
            <span class="ft-en">{{ __('labels.received') }}</span>
            {{-- <span class="ft-cn">已收货</span> --}}
        </div>
        {{-- <div class="filter-tab active" onclick="setFilter('all', this)">
            <span class="ft-en">All</span>
            <span class="ft-cn">全部</span>
        </div>
        <div class="filter-tab" onclick="setFilter('draft', this)">
            <span class="ft-en">Draft</span>
            <span class="ft-cn">草稿</span>
        </div>
        <div class="filter-tab" onclick="setFilter('submitted', this)">
            <span class="ft-en">Submitted</span>
            <span class="ft-cn">已提交</span>
        </div>
        <div class="filter-tab" onclick="setFilter('received', this)">
            <span class="ft-en">Received</span>
            <span class="ft-cn">已收货</span>
        </div> --}}
    </div>

    {{-- ── Table 表格 ── --}}
    <div class="pi-table-card">
        <div class="table-responsive">
            <table id="sjTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th style="text-align:center;">
                            <span class="th-en">{{ __('labels.delivery_note') }}</span>
                        </th>
                        <th>
                            <span class="th-en">{{ __('labels.transdate') }}</span>
                        </th>
                        <th>
                            <span class="th-en">{{ __('labels.supplier') }}</span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en">{{ __('labels.items') }}</span>
                        </th>
                        <th style="text-align:right;">
                            <span class="th-en">{{ __('labels.total_qty') }}</span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en">{{ __('labels.status') }}</span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en">{{ __('labels.action') }}</span>
                        </th>
                        {{-- <th>#</th>
                        <th style="text-align:center;">
                            <span class="th-en">Delivery Note</span>
                            <span class="th-cn">送货单号</span>
                        </th>
                        <th>
                            <span class="th-en">Date</span>
                            <span class="th-cn">日期</span>
                        </th>
                        <th>
                            <span class="th-en">Supplier</span>
                            <span class="th-cn">供应商</span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en">Items</span>
                            <span class="th-cn">项目</span>
                        </th>
                        <th style="text-align:right;">
                            <span class="th-en">Total Qty</span>
                            <span class="th-cn">总数量</span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en">Status</span>
                            <span class="th-cn">状态</span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en">Action</span>
                            <span class="th-cn">操作</span>
                        </th> --}}
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataSJ as $q)
                    <tr data-id="{{ $q->ID }}"
                        data-status="{{ strtolower($q->StatusSJ ?? 'draft') }}"
                        data-search="{{ strtolower(($q->Supplier ?? '') . ' ' . ($q->CodeSJ ?? '')) }}"
                        id="row-{{ $q->ID }}" onclick="klikProses({{ $q->ID }})">

                        <td class="td-num" data-label="No.">{{ $loop->iteration }}</td>

                        <td style="text-align:center;" data-label="Delivery Note">
                            <span class="sj-chip">{{ $q->CodeSJ ?? '-' }}</span>
                        </td>

                        <td class="td-date" data-label="Date">
                            {{ $q->TransDate ? \Carbon\Carbon::parse($q->TransDate)->format('d M Y') : '-' }}
                        </td>

                        <td data-label="Supplier">
                            <div class="sup-pill">{{ $q->Supplier ?: '-' }}</div>
                        </td>

                        <td style="text-align:center;" data-label="Items">
                            <span class="item-count">{{ $q->TotalItem ?? 0 }}</span>
                        </td>

                        <td style="text-align:right;" data-label="Total Qty">
                            <span class="qty-val">{{ \App\Helpers\NumberParser::fmt($q->TotalQty ?? 0) }}</span>
                        </td>

                        <td style="text-align:center;" data-label="Status">
                            @php
                                // Mapping status -> tampilan lintas bahasa (value DB tidak diubah).
                                // Teks status di-resolve via StatusTracker::statusLabel() agar status apa pun
                                // (Received/Submitted/Transit/Closed/dll) ikut terjemah.
                                $sts   = strtolower($q->StatusSJ ?? 'draft');
                                $isNew = ($sts === '' || $sts === 'draft');
                                if ($sts === 'received')      { $dnClass = 'badge-pi-received';  $dnIcon = 'fa-solid fa-circle-check'; }
                                elseif ($sts === 'submitted') { $dnClass = 'badge-pi-submitted'; $dnIcon = 'fa-solid fa-truck'; }
                                elseif ($isNew)               { $dnClass = 'badge-pi-draft';     $dnIcon = 'fa-regular fa-file'; }
                                else                          { $dnClass = 'badge-pi-submitted'; $dnIcon = 'fa-solid fa-circle-info'; }
                                $dnText = $isNew ? __('labels.badge_draft') : \App\Helpers\StatusTracker::statusLabel($q->StatusSJ);
                            @endphp
                            <span class="badge-pi {{ $dnClass }}" title="{{ $dnText }}">
                                <i class="{{ $dnIcon }} fa-2xs"></i> {{ $dnText }}
                            </span>
                            {{-- @if($sts === 'received')
                                <span class="badge-pi badge-pi-received" title="已收货">
                                    <i class="fa-solid fa-circle-check fa-2xs"></i> Received
                                </span>
                            @elseif($sts === 'submitted')
                                <span class="badge-pi badge-pi-submitted" title="已提交">
                                    <i class="fa-solid fa-truck fa-2xs"></i> Submitted
                                </span>
                            @else
                                <span class="badge-pi badge-pi-draft" title="草稿">
                                    <i class="fa-regular fa-file fa-2xs"></i> Draft
                                </span>
                            @endif --}}                          
                        </td>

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
                        <td colspan="9">
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <i class="fa-solid fa-truck-ramp-box"></i>
                                </div>
                                {{-- <div class="empty-title">No delivery notes yet</div> --}}
                                <div class="empty-title">{{ __('labels.no_delivery_notes_yet') }}</div>
                                {{-- <div class="empty-sub">还没有创建送货单</div> --}}
                                <button class="btn-pi btn-pi-primary" onclick="klikAddSJ()" style="margin-top:1rem;">
                                    <i class="fa-solid fa-plus fa-sm"></i>
                                    <span>{{ __('labels.create_first_delivery_note') }}</span>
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