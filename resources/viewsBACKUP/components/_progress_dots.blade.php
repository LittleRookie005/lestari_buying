{{-- components/_progress_dots.blade.php --}}
@php
    $allSteps = ['PI','SO','PIF','RFQ','QTN','PO','INV','SJ','DONE'];
    $stepLabels = ['PI'=>'P','SO'=>'S','PIF'=>'F','RFQ'=>'R','QTN'=>'Q','PO'=>'O','INV'=>'I','SJ'=>'S','DONE'=>'✓'];
    $stepNames = ['PI'=>__('labels.purchase_info'),'SO'=>__('labels.purchase_info_supplier'),'PIF'=>__('labels.rpi_final'),'RFQ'=>__('labels.rfq'),'QTN'=>__('labels.quotation'),'PO'=>__('labels.po'),'INV'=>__('labels.invoice'),'SJ'=>__('labels.delivery_note'),'DONE'=>__('labels.done')];
    $module = $module ?? 'PI';
    $lastStep = $lastStep ?? $module;
    $startIdx = array_search($module, $allSteps) ?: 0;
    $currentIdx = array_search($lastStep, $allSteps);
    if ($currentIdx === false) $currentIdx = $startIdx;
    $visibleSteps = array_slice($allSteps, $startIdx);
    $progressLabel = $stepNames[$lastStep] ?? '';
@endphp
<div class="prog-dots" title="{{ $progressLabel }}">
    @foreach($visibleSteps as $i => $step)
        @php
            $stepIdx = array_search($step, $allSteps);
            $dotClass = $stepIdx < $currentIdx ? 'prog-dot-done' : ($stepIdx == $currentIdx ? 'prog-dot-current' : 'prog-dot-wait');
            $lineClass = $stepIdx < $currentIdx ? 'prog-line-done' : '';
        @endphp
        <span class="prog-dot {{ $dotClass }}" title="{{ $stepNames[$step] ?? '' }}">{{ $stepLabels[$step] ?? '' }}</span>
        @if(!$loop->last)<span class="prog-line {{ $lineClass }}"></span>@endif
    @endforeach
    <span class="prog-text {{ $lastStep === 'DONE' ? 'prog-text-done' : '' }}">{{ $progressLabel }}</span>
</div>