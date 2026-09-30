{{-- _item_row.blade.php — satu baris item PO (dipakai tabel Internal & Eksternal).
     Var yang diharapkan: $item, $i (nomor urut), $poType ('Y'/'N').
     Var dari parent scope: $listuom, $listcurrency, $mode. --}}
@php
    $chinesePhotos = json_decode($item->PhotoSupplier ?? '[]', true);
    if (!is_array($chinesePhotos)) $chinesePhotos = $item->PhotoSupplier ? [$item->PhotoSupplier] : [];
@endphp
<tr data-ordinal="{{ $i }}"
    data-link-id="{{ $item->LinkID }}"
    data-link-ord="{{ $item->LinkOrd }}"
    data-type="{{ $poType }}">

    <td><span class="item-no-badge">{{ $i }}</span></td>
    <td><span class="quo-tag">QUO #{{ $item->LinkID }}-{{ $item->LinkOrd }}</span></td>

    <td>
        @if($item->PhotoPI)
            <img class="photo-thumb"
                 src="{{ asset('upload/PurchaseInquiry/Photo/' . $item->PhotoPI) }}"
                 onclick="openLb(this.src)"
                 onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
        @else
            <div class="no-photo">{{ __('labels.no_photo') }}</div>
        @endif
    </td>
    <td>
        @forelse($chinesePhotos as $photo)
            <img class="photo-thumb"
                 src="{{ asset('upload/SupplierOffer/Photo/' . $photo) }}"
                 onclick="openLb(this.src)"
                 onerror="this.src='{{ asset('assets/images/no-photos.jpg') }}'">
        @empty
            <div class="no-photo">{{ __('labels.no_photo') }}</div>
        @endforelse
    </td>

    <td class="td-l"><input class="tbl-inp item-product" readonly value="{{ $item->Product }}"></td>
    <td class="td-l"><input class="tbl-inp item-chinese" readonly value="{{ $item->ProductChinese }}"></td>
    <td>
        <input type="text" inputmode="decimal" style="text-align:center" class="tbl-inp item-qty js-num"
               value="{{ $item->Qty }}" oninput="recalcTotal(this)" readonly>
    </td>
    <td>
        <select class="tbl-sel item-uom" disabled>
            @foreach($listuom as $uom)
            <option value="{{ $uom->SW }}" {{ $uom->SW === $item->UnitSW ? 'selected' : '' }}>{{ $uom->SW }}</option>
            @endforeach
        </select>
    </td>
    <td>
        <select class="tbl-sel item-currency" disabled>
            @foreach($listcurrency as $cur)
            <option value="{{ $cur->SW }}" {{ $cur->SW === $item->CurrencySW ? 'selected' : '' }}>{{ $cur->SW }}</option>
            @endforeach
        </select>
    </td>
    <td>
        <input type="text" inputmode="decimal" style="text-align:right" class="tbl-inp item-price js-num"
               value="{{ $item->Price }}" oninput="recalcTotal(this)" readonly>
    </td>
    <td>
        <input type="text" style="text-align:right" class="tbl-inp item-total total-cell js-num"
               readonly value="{{ number_format($item->Total, 2, '.', '') }}">
    </td>
    @if (in_array(session('LevelUser'), ['Superuser', 'Supplier']))
        <td class="td-l">
            <input class="tbl-inp item-supplier" value="{{ $item->Supplier }}" readonly>
        </td>
    @endif
    <td class="td-l">
        <input class="tbl-inp item-note" value="{{ $item->Note ?? '' }}"
               {{ $mode === 'sent' ? 'readonly' : '' }} placeholder="{{ __('labels.ph_optional') }}">
    </td>
    <td>
        @if($mode !== 'sent')
        <button type="button" class="btn-del-row" onclick="removeItemRow(this)">
            <i class="fa-solid fa-trash"></i>
        </button>
        @endif
    </td>
</tr>
