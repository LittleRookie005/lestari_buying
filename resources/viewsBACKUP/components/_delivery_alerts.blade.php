{{-- components/_delivery_alerts.blade.php — CSS sudah di main layout --}}

{{-- <div class="del-summary">
    <div class="del-card"><div class="del-icon del-icon-late"><i class="fa-solid fa-circle-exclamation"></i></div><div><div class="del-num del-num-late">{{ $deliveryData->late_count }}</div><div class="del-label">Terlambat</div></div></div>
    <div class="del-card"><div class="del-icon del-icon-soon"><i class="fa-solid fa-clock"></i></div><div><div class="del-num del-num-soon">{{ $deliveryData->soon_count }}</div><div class="del-label">Segera (≤3 hari)</div></div></div>
    <div class="del-card"><div class="del-icon del-icon-transit"><i class="fa-solid fa-truck"></i></div><div><div class="del-num del-num-transit">{{ $deliveryData->transit_count }}</div><div class="del-label">Dalam Kirim</div></div></div>
    <div class="del-card"><div class="del-icon del-icon-done"><i class="fa-solid fa-circle-check"></i></div><div><div class="del-num del-num-done">{{ $deliveryData->received_count }}</div><div class="del-label">Diterima</div></div></div>
</div> --}}

@if($deliveryData->late_count > 0 || $deliveryData->soon_count > 0 || $deliveryData->transit_count > 0)
<div class="dash-card" style="margin-bottom:1.25rem;">
    <div class="dash-card-header"><div class="dash-card-title"><i class="fa-solid fa-bell"></i> {{ __('labels.delivery_alerts') }}</div></div>
    <div style="padding:0;">
        @foreach($deliveryData->late as $po)
        <div class="alert-row">
            <div class="alert-indicator alert-ind-red"></div>
            <div class="alert-main">
                <div class="alert-top"><span class="code-chip chip-purple">{{ $po->SW }}</span><span class="sup-text">{{ $po->Supplier }}</span></div>
                <div class="alert-bot">{{ __('labels.target') }}: {{ \Carbon\Carbon::parse($po->DeliveryDate)->format('d M') }} · {{ number_format($po->GrandTotal ?? 0, 0, '.', ',') }}</div>
            </div>
            <div class="alert-badge alert-badge-late"><i class="fa-solid fa-triangle-exclamation fa-xs"></i> {{ abs($po->days_left) }}{{ __('labels.day_short') }} {{ __('labels.overdue') }}</div>
        </div>
        @endforeach

        @foreach($deliveryData->soon as $po)
        <div class="alert-row">
            <div class="alert-indicator alert-ind-amber"></div>
            <div class="alert-main">
                <div class="alert-top"><span class="code-chip chip-purple">{{ $po->SW }}</span><span class="sup-text">{{ $po->Supplier }}</span></div>
                <div class="alert-bot">{{ __('labels.target') }}: {{ \Carbon\Carbon::parse($po->DeliveryDate)->format('d M') }} · {{ number_format($po->GrandTotal ?? 0, 0, '.', ',') }}</div>
            </div>
            <div class="alert-badge alert-badge-soon"><i class="fa-solid fa-clock fa-xs"></i> {{ $po->days_left }}{{ __('labels.day_short') }} {{ __('labels.days_left_more') }}</div>
        </div>
        @endforeach

        @foreach($deliveryData->transit as $po)
        <div class="alert-row">
            <div class="alert-indicator alert-ind-blue"></div>
            <div class="alert-main">
                <div class="alert-top"><span class="code-chip chip-purple">{{ $po->SW }}</span><span class="sup-text">{{ $po->Supplier }}</span></div>
                <div class="alert-bot">SJ: {{ $po->sj_code ?? '-' }} · {{ __('labels.badge_sent') }} {{ isset($po->sj_date) ? \Carbon\Carbon::parse($po->sj_date)->format('d M') : '-' }}</div>
            </div>
            <div class="alert-badge alert-badge-transit"><i class="fa-solid fa-truck fa-xs"></i> {{ __('labels.in_transit') }}</div>
        </div>
        @endforeach
    </div>
</div>
@endif