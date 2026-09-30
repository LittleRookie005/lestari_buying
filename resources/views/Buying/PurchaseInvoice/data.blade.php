<div class="pi-index-wrap" @if($viewOnly ?? false) style="display:none;" @endif>

    {{-- ── Toolbar 工具栏 ── --}}
    <div class="pi-toolbar">
        <div class="pi-toolbar-left">
            <div class="pi-search-box">
                <i class="fa-solid fa-magnifying-glass pi-search-icon"></i>
                <input type="text" class="pi-search" id="searchInput"
                       placeholder="{{ __('labels.ph_search_invoice') }}"
                       oninput="filterTable()">
            </div>
        </div>
        <div class="pi-toolbar-right">
            <button class="btn-pi btn-pi-primary" onclick="klikAddPI()" title="{{ __('labels.new_invoice') }}">
                <i class="fa-solid fa-plus fa-sm"></i>
                <span>{{ __('labels.new_invoice') }}</span>
            </button>
        </div>
    </div>

    {{-- ── Filter tabs 筛选 ── --}}
    <div class="filter-tabs">
        <div class="filter-tab active" onclick="setFilter('all', this)">
            <span class="ft-en">{{ __('labels.all') }}</span>
        </div>
        <div class="filter-tab" onclick="setFilter('draft', this)">
            <span class="ft-en">{{ __('labels.badge_draft') }}</span>
        </div>
        <div class="filter-tab" onclick="setFilter('sent', this)">
            <span class="ft-en">{{ __('labels.badge_sent') }}</span>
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
                            <span class="th-en">{{ __('labels.invoice') }}</span>
                        </th>
                        <th>
                            <span class="th-en">{{ __('labels.date') }}</span>
                        </th>
                        <th>
                            <span class="th-en">{{ __('labels.due_date') }}</span>
                        </th>
                        <th>
                            <span class="th-en">{{ __('labels.supplier') }}</span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en">{{ __('labels.items') }}</span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en">{{ __('labels.currency') }}</span>
                        </th>
                        <th style="text-align:right;">
                            <span class="th-en">{{ __('labels.total') }}</span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en">{{ __('labels.status') }}</span>
                        </th>
                        {{-- <th style="text-align:center;">
                            <span class="th-en">{{ __('labels.payment') }}</span>
                        </th> --}}
                        <th style="text-align:center;">
                            <span class="th-en">{{ __('labels.action') }}</span>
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

                        <td class="td-num" data-label="{{ __('labels.no') }}">{{ $loop->iteration }}</td>

                        <td style="text-align:center;" data-label="{{ __('labels.invoice') }}">
                            <span class="pi-chip">{{ $q->CodePI ?? '-' }}</span>
                            @if(!empty($q->Type))
                                <span class="badge {{ $q->Type === 'Y' ? 'bg-label-success' : 'bg-label-primary' }}" style="font-size:.62rem;">
                                    {{ $q->Type === 'Y' ? __('labels.internal') : __('labels.external') }}
                                </span>
                            @endif
                        </td>

                        <td class="td-date" data-label="{{ __('labels.date') }}">
                            {{ $q->TransDate ? \Carbon\Carbon::parse($q->TransDate)->format('d M Y') : '-' }}
                        </td>

                        <td class="td-date" data-label="{{ __('labels.due_date') }}">
                            {{ $q->DueDate ? \Carbon\Carbon::parse($q->DueDate)->format('d M Y') : '-' }}
                        </td>

                        <td data-label="{{ __('labels.supplier') }}">
                            <div class="sup-pill">{{ $q->Supplier ?: '-' }}</div>
                        </td>

                        <td style="text-align:center;" data-label="{{ __('labels.items') }}">
                            <span class="item-count">{{ $q->TotalItem ?? 0 }}</span>
                        </td>

                        <td style="text-align:center;" class="td-currency" data-label="{{ __('labels.currency') }}">
                            {{ $q->Currency ?? '-' }}
                        </td>

                        <td style="text-align:right;" data-label="{{ __('labels.total') }}">
                            <span class="total-val">{{ \App\Helpers\NumberParser::fmt($q->GrandTotal ?? 0) }}</span>
                        </td>

                        <td style="text-align:center;" data-label="{{ __('labels.status') }}">
                            @php
                                // Mapping status -> tampilan lintas bahasa (value DB tidak diubah).
                                // Teks status di-resolve via StatusTracker::statusLabel() agar status apa pun
                                // (Fully Delivered/Partial Delivery/Closed/dll) ikut terjemah.
                                $piSts   = strtolower($q->StatusPI ?? '');
                                $piIsNew = ($piSts === '' || $piSts === 'draft');
                                if ($piSts === 'sent')      { $piClass = 'badge-pi-sent';  $piIcon = 'fa-solid fa-paper-plane'; }
                                elseif ($piIsNew)           { $piClass = 'badge-pi-draft'; $piIcon = 'fa-regular fa-file'; }
                                else                        { $piClass = 'badge-pi-sent';  $piIcon = 'fa-solid fa-circle-check'; }
                                $piText = $piIsNew ? __('labels.badge_draft') : \App\Helpers\StatusTracker::statusLabel($q->StatusPI);
                            @endphp
                            <span class="badge-pi {{ $piClass }}" title="{{ $piText }}">
                                <i class="{{ $piIcon }} fa-2xs"></i> {{ $piText }}
                            </span>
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
                                    title="{{ __('labels.process') }}">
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
                                <div class="empty-title">{{ __('labels.no_invoices_yet') }}</div>
                                <button class="btn-pi btn-pi-primary" onclick="klikAddPI()" style="margin-top:1rem;">
                                    <i class="fa-solid fa-plus fa-sm"></i>
                                    <span>{{ __('labels.create_first_invoice') }}</span>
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