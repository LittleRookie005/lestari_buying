{{-- data.blade.php --}}

<div class="as-index-wrap">

    {{-- ── Stats Cards ── --}}
    <div class="as-stats">
        <div class="as-stat-card" onclick="setFilter('all', document.querySelectorAll('.filter-tab')[0])">
            <div class="as-stat-icon primary"><i class="fa-solid fa-cubes-stacked"></i></div>
            <div>
                <div class="as-stat-val">{{ number_format($stats['total']) }}</div>
                <div class="as-stat-lbl">Total · 总计</div>
            </div>
        </div>
        <div class="as-stat-card" onclick="setFilter('active', document.querySelectorAll('.filter-tab')[1])">
            <div class="as-stat-icon success"><i class="fa-solid fa-circle-check"></i></div>
            <div>
                <div class="as-stat-val">{{ number_format($stats['active']) }}</div>
                <div class="as-stat-lbl">Active · 启用</div>
            </div>
        </div>
        <div class="as-stat-card" onclick="setFilter('inuse', document.querySelectorAll('.filter-tab')[2])">
            <div class="as-stat-icon info"><i class="fa-solid fa-user-check"></i></div>
            <div>
                <div class="as-stat-val">{{ number_format($stats['in_use']) }}</div>
                <div class="as-stat-lbl">In Use · 使用中</div>
            </div>
        </div>
        <div class="as-stat-card" onclick="setFilter('maintenance', document.querySelectorAll('.filter-tab')[3])">
            <div class="as-stat-icon warning"><i class="fa-solid fa-screwdriver-wrench"></i></div>
            <div>
                <div class="as-stat-val">{{ number_format($stats['maintenance']) }}</div>
                <div class="as-stat-lbl">Maintenance · 维护</div>
            </div>
        </div>
        <div class="as-stat-card" onclick="setFilter('disposed', document.querySelectorAll('.filter-tab')[4])">
            <div class="as-stat-icon danger"><i class="fa-solid fa-trash-can"></i></div>
            <div>
                <div class="as-stat-val">{{ number_format($stats['disposed']) }}</div>
                <div class="as-stat-lbl">Disposed · 已处置</div>
            </div>
        </div>
    </div>

    {{-- ── Pending SJ ── --}}
    @if(count($dataPending) > 0)
    <div class="pending-box">
        <div class="pending-icon"><i class="fa-solid fa-bell"></i></div>
        <div class="pending-text">
            <div class="pending-title">{{ count($dataPending) }} Surat Jalan menunggu Generate Assets</div>
            <div class="pending-sub">{{ count($dataPending) }} 送货单等待生成资产 — Klik untuk preview:</div>
            <div class="pending-list">
                @foreach(array_slice($dataPending, 0, 5) as $p)
                {{-- // SJ yang sudah Received tapi belum semua qty di-generate jadi asset --}}
                <span class="pending-chip" onclick="klikShowSJ({{ $p->ID }})">
                    <i class="fa-solid fa-arrow-up-right-from-square fa-2xs"></i>
                    {{ $p->CodeSJ }} (sisa {{ $p->Remaining }} qty)
                </span>


                {{-- // HANYA MENAMPILKAN SJ YANG BELUM DI BUATKAN SAMA SEKALI ASSET NYA --}}
                {{-- <span class="pending-chip" onclick="klikShowSJ({{ $p->ID }})">
                    <i class="fa-solid fa-arrow-up-right-from-square fa-2xs"></i>
                    {{ $p->CodeSJ }} ({{ $p->TotalQty ?? 0 }} qty)
                </span>                 --}}
                @endforeach
                @if(count($dataPending) > 5)
                <span style="font-size:.7rem;color:#b45309;align-self:center;">+{{ count($dataPending) - 5 }} more</span>
                @endif
            </div>
        </div>
    </div>
    @endif

    {{-- ── Toolbar ── --}}
    <div class="as-toolbar">
        <div class="as-toolbar-left">
            <div class="as-search-box">
                <i class="fa-solid fa-magnifying-glass as-search-icon"></i>
                <input type="text" class="as-search" id="searchInput"
                       placeholder="Search asset / serial / SJ..."
                       oninput="filterTable()">
            </div>
        </div>
        <div class="as-toolbar-right">
            <button class="btn-as-out d-none" onclick="klikExportCSV()">
                <i class="fa-solid fa-download fa-sm"></i>
                <span>Export CSV</span>
            </button>
            <button class="btn-as btn-as-primary" onclick="klikAddAsset()" title="添加资产">
                <i class="fa-solid fa-plus fa-sm"></i>
                <span>New Asset</span>
            </button>
        </div>
    </div>

    {{-- ── Filter tabs ── --}}
    <div class="filter-tabs">
        <div class="filter-tab active" onclick="setFilter('all', this)">
            <span class="ft-en">All</span><span class="ft-cn">全部</span>
        </div>
        <div class="filter-tab" onclick="setFilter('active', this)">
            <span class="ft-en">Active</span><span class="ft-cn">启用</span>
        </div>
        <div class="filter-tab" onclick="setFilter('inuse', this)">
            <span class="ft-en">In Use</span><span class="ft-cn">使用中</span>
        </div>
        <div class="filter-tab" onclick="setFilter('maintenance', this)">
            <span class="ft-en">Maintenance</span><span class="ft-cn">维护</span>
        </div>
        <div class="filter-tab" onclick="setFilter('disposed', this)">
            <span class="ft-en">Disposed</span><span class="ft-cn">已处置</span>
        </div>
    </div>

    {{-- ── Table ── --}}
    <div class="as-table-card">
        <div class="table-responsive">
            <table id="assetTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th style="text-align:center;">
                            <span class="th-en">Asset Code</span>
                            <span class="th-cn">资产编号</span>
                        </th>
                        <th>
                            <span class="th-en">Asset Name</span>
                            <span class="th-cn">资产名称</span>
                        </th>
                        <th>
                            <span class="th-en">Category</span>
                            <span class="th-cn">类别</span>
                        </th>
                        <th>
                            <span class="th-en">Ref SJ</span>
                            <span class="th-cn">来源</span>
                        </th>
                        <th>
                            <span class="th-en">Location</span>
                            <span class="th-cn">位置</span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en">Condition</span>
                            <span class="th-cn">状况</span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en">Status</span>
                            <span class="th-cn">状态</span>
                        </th>
                        <th style="text-align:center;">
                            <span class="th-en">Action</span>
                            <span class="th-cn">操作</span>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataAsset as $q)
                    <tr data-id="{{ $q->ID }}"
                        data-status="{{ strtolower($q->Status ?? 'active') }}"
                        data-search="{{ strtolower(($q->AssetName ?? '') . ' ' . ($q->SW ?? '') . ' ' . ($q->SerialNumber ?? '') . ' ' . ($q->LinkSJ_SW ?? '')) }}">

                        <td class="td-num" data-label="No.">{{ $loop->iteration }}</td>

                        <td style="text-align:center;" data-label="Asset Code">
                            <span class="as-chip">{{ $q->SW ?? '-' }}</span>
                        </td>

                        <td data-label="Asset Name">
                            <div style="font-weight:600;font-size:.8rem;">{{ $q->AssetName }}</div>
                            @if($q->ProductChinese)
                            <div style="font-size:.7rem;color:#a8aaae;">{{ $q->ProductChinese }}</div>
                            @endif
                            @if($q->SerialNumber)
                            <div style="font-size:.68rem;color:#a8aaae;font-family:monospace;">S/N: {{ $q->SerialNumber }}</div>
                            @endif
                        </td>

                        <td data-label="Category">
                            <div style="font-size:.78rem;">{{ $q->Category ?: '-' }}</div>
                        </td>

                        <td data-label="Ref SJ">
                            @if($q->LinkSJ_SW)
                                <span class="sj-chip-sm">{{ $q->LinkSJ_SW }}</span>
                            @else
                                <span style="color:#a8aaae;font-size:.72rem;">Manual</span>
                            @endif
                        </td>

                        <td data-label="Location">
                            <div style="font-size:.78rem;">{{ $q->Location ?: '-' }}</div>
                            @if($q->Department)
                            <div style="font-size:.7rem;color:#a8aaae;">{{ $q->Department }}</div>
                            @endif
                        </td>

                        <td style="text-align:center;" data-label="Condition">
                            <span class="cond-{{ strtolower($q->Condition ?? 'new') }}">{{ $q->Condition }}</span>
                        </td>

                        <td style="text-align:center;" data-label="Status">
                            @php $sts = strtolower($q->Status ?? 'active'); @endphp
                            @if($sts === 'active')
                                <span class="badge-as badge-as-active"><i class="fa-solid fa-circle-check fa-2xs"></i> Active</span>
                            @elseif($sts === 'inuse')
                                <span class="badge-as badge-as-inuse"><i class="fa-solid fa-user fa-2xs"></i> In Use</span>
                            @elseif($sts === 'maintenance')
                                <span class="badge-as badge-as-maintenance"><i class="fa-solid fa-screwdriver-wrench fa-2xs"></i> Maintenance</span>
                            @elseif($sts === 'disposed')
                                <span class="badge-as badge-as-disposed"><i class="fa-solid fa-trash-can fa-2xs"></i> Disposed</span>
                            @else
                                <span class="badge-as badge-as-lost"><i class="fa-solid fa-question fa-2xs"></i> Lost</span>
                            @endif
                        </td>

                        <td style="text-align:center;" data-label="">
                            <button class="btn-as-action" onclick="klikProses({{ $q->ID }})" title="处理 Process">
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9">
                            <div class="empty-state">
                                <div class="empty-icon"><i class="fa-solid fa-cubes-stacked"></i></div>
                                <div class="empty-title">No assets yet</div>
                                <div class="empty-sub">还没有资产 — Generate dari SJ yang sudah diterima atau tambah manual</div>
                                <button class="btn-as btn-as-primary" onclick="klikAddAsset()" style="margin-top:1rem;">
                                    <i class="fa-solid fa-plus fa-sm"></i>
                                    <span>Add First Asset</span>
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
