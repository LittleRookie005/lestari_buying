{{--
    Timeline Modal — Blade partial
    Taruh di: resources/views/components/_timeline_modal.blade.php

    Cara pakai: @include('components._timeline_modal')
    
    Panggil via JS: openTimeline('PI', 123)  → fetch AJAX → render modal
    Endpoint:       GET /api/timeline/{module}/{id}
--}}

{{-- ═══ MODAL ═══ --}}
<div class="modal fade" id="timelineModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border:none; border-radius:12px; overflow:hidden;">

            {{-- Header --}}
            <div class="modal-header" style="background:linear-gradient(135deg,#2c2738,#3d3552); border:none; padding:.875rem 1.25rem;">
                <div>
                    <h5 class="modal-title" style="color:#fff; font-size:.9rem; font-weight:700;">
                        <i class="fa-solid fa-route" style="margin-right:6px;"></i>
                        <span id="tl-modal-title">{{ __('labels.document_timeline') }}</span>
                    </h5>
                    <div id="tl-modal-subtitle" style="color:rgba(255,255,255,.6); font-size:.7rem; margin-top:2px;"></div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- Body --}}
            <div class="modal-body" style="padding:1.25rem; max-height:70vh; overflow-y:auto;">
                <div id="tl-loading" style="text-align:center; padding:2rem; display:none;">
                    <div class="spinner-border text-primary" role="status" style="width:2rem;height:2rem;"></div>
                    <div style="margin-top:.5rem; font-size:.8rem; color:#888;">{{ __('labels.loading_timeline') }}</div>
                </div>
                <div id="tl-content"></div>
            </div>

        </div>
    </div>
</div>

{{-- ═══ CSS ═══ --}}
@once
@push('styles')
<style>
    .tl-track { position: relative; padding-left: 28px; }

    .tl-item {
        position: relative; padding-bottom: 20px;
    }
    .tl-item:last-child { padding-bottom: 0; }

    /* Dot */
    .tl-item::before {
        content: ''; position: absolute; left: -24px; top: 3px;
        width: 12px; height: 12px; border-radius: 50%;
        background: #e4e6ea; border: 2px solid #fff;
        box-shadow: 0 0 0 2px #e4e6ea; z-index: 2;
    }
    .tl-item.tl-done::before    { background: #28c76f; box-shadow: 0 0 0 2px #28c76f; }
    .tl-item.tl-current::before { background: #1e40af; box-shadow: 0 0 0 3px rgba(30,64,175,.3); }
    .tl-item.tl-waiting::before { background: #e4e6ea; box-shadow: 0 0 0 2px #e4e6ea; }

    /* Line */
    .tl-item::after {
        content: ''; position: absolute; left: -19px; top: 16px;
        width: 2px; height: calc(100% - 8px);
        background: #e4e6ea; z-index: 1;
    }
    .tl-item:last-child::after { display: none; }
    .tl-item.tl-done::after { background: #7ee2a8; }

    /* Content */
    .tl-head {
        display: flex; align-items: center; gap: 8px;
        flex-wrap: wrap;
    }
    .tl-module-label {
        font-size: .78rem; font-weight: 700; color: #2c2738;
    }
    .tl-module-label.tl-label-wait { color: #a8aaae; }

    .tl-code {
        font-family: 'Courier New', monospace; font-size: .68rem; font-weight: 700;
        padding: 2px 8px; border-radius: 4px;
    }
    .tl-code-pi   { background: #fef3c7; color: #92400e; }
    .tl-code-so   { background: #fff7ed; color: #c2410c; }
    .tl-code-pif  { background: #ccfbf1; color: #0f766e; }
    .tl-code-rfq  { background: #dbeafe; color: #1e40af; }
    .tl-code-qtn  { background: #e0e7ff; color: #3730a3; }
    .tl-code-po   { background: #ebe9fd; color: #7367f0; }
    .tl-code-inv  { background: #fce7f3; color: #be185d; }
    .tl-code-sj   { background: #d1fae5; color: #065f46; }

    .tl-status-badge {
        font-size: .58rem; font-weight: 600; padding: 2px 8px;
        border-radius: 12px;
    }
    .tl-badge-done    { background: #d1fae5; color: #065f46; }
    .tl-badge-active  { background: #dbeafe; color: #1e40af; }
    .tl-badge-draft   { background: #fff0e0; color: #854f0b; }
    .tl-badge-wait    { background: #f3f4f6; color: #9ca3af; }

    .tl-meta {
        font-size: .7rem; color: #888; margin-top: 3px;
        display: flex; gap: 12px; flex-wrap: wrap;
    }
    .tl-meta i { font-size: .6rem; margin-right: 3px; }

    .tl-not-exist {
        font-size: .72rem; color: #a8aaae; font-style: italic;
        margin-top: 2px;
    }

    .tl-separator {
        border: none; border-top: 1px dashed #e4e6ea;
        margin: 8px 0 8px -28px; width: calc(100% + 28px);
    }
    .tl-separator-label {
        font-size: .58rem; font-weight: 700; color: #a8aaae;
        text-transform: uppercase; letter-spacing: .5px;
        margin: 4px 0 8px -28px;
    }
</style>
@endpush
@endonce

{{-- ═══ JAVASCRIPT ═══ --}}
@once
@push('scripts')
<script>
/**
 * Buka timeline modal
 * @param {string} module - PI, SO, PIF, RFQ, QTN, PO, INV, SJ
 * @param {number|string} id - ID dokumen
 */
function openTimeline(module, id) {
    var modal = new bootstrap.Modal(document.getElementById('timelineModal'));
    var $content  = $('#tl-content');
    var $loading  = $('#tl-loading');
    var $title    = $('#tl-modal-title');
    var $subtitle = $('#tl-modal-subtitle');

    $content.html('');
    $loading.show();
    $title.text('{{ __('labels.document_timeline') }}');
    $subtitle.text('{{ __('labels.loading_data') }}');
    modal.show();

    $.ajax({
        url: '/api/timeline/' + module + '/' + id,
        type: 'GET',
        dataType: 'json',
        success: function(res) {
            $loading.hide();

            if (!res.success || !res.timeline || res.timeline.length === 0) {
                $content.html('<div style="text-align:center;padding:1rem;color:#888;">{{ __('labels.no_timeline_data') }}</div>');
                return;
            }

            $title.text(res.title || '{{ __('labels.document_timeline') }}');
            $subtitle.text(res.subtitle || '');

            var html = '<div class="tl-track">';
            var prevZone = '1to1'; // track zone transition

            res.timeline.forEach(function(item, idx) {
                // Separator saat masuk zona many-to-many
                var zone = ['PO','INV','SJ'].indexOf(item.module) >= 0 ? 'many' : '1to1';
                if (zone === 'many' && prevZone === '1to1' && item.module === 'PO') {
                    html += '<hr class="tl-separator">';
                    html += '<div class="tl-separator-label"><i class="fa-solid fa-code-branch" style="margin-right:4px;"></i> {{ __('labels.purchase_and_delivery') }}</div>';
                }
                prevZone = zone;

                // State: done, current, waiting
                var state = 'tl-waiting';
                if (item.exists && item.status) {
                    var isDone = ['Closed','Received','Completed','Fully Ordered','Fully Invoiced','Fully Delivered','Approved'].indexOf(item.status) >= 0;
                    if (isDone) {
                        state = 'tl-done';
                    } else {
                        state = 'tl-current';
                    }
                }

                // Badge class
                var badgeClass = 'tl-badge-wait';
                if (state === 'tl-done') badgeClass = 'tl-badge-done';
                else if (state === 'tl-current') badgeClass = 'tl-badge-active';
                else if (item.exists && item.status === 'Draft') badgeClass = 'tl-badge-draft';

                // Code chip class
                var codeClass = 'tl-code-' + item.module.toLowerCase();

                html += '<div class="tl-item ' + state + '">';
                html += '<div class="tl-head">';
                html += '<span class="tl-module-label ' + (item.exists ? '' : 'tl-label-wait') + '">' + item.label + '</span>';

                if (item.exists && item.code) {
                    html += '<span class="tl-code ' + codeClass + '">' + item.code + '</span>';
                    html += '<span class="tl-status-badge ' + badgeClass + '">' + (item.status || '-') + '</span>';
                }
                html += '</div>'; // .tl-head

                if (item.exists) {
                    html += '<div class="tl-meta">';
                    if (item.date) {
                        html += '<span><i class="fa-regular fa-calendar"></i> ' + formatDate(item.date) + '</span>';
                    }
                    if (item.amount && parseFloat(item.amount) > 0) {
                        html += '<span><i class="fa-solid fa-coins"></i> ' + formatNumber(item.amount) + '</span>';
                    }
                    if (item.supplier) {
                        html += '<span><i class="fa-solid fa-industry"></i> ' + item.supplier + '</span>';
                    }
                    html += '</div>';
                } else {
                    html += '<div class="tl-not-exist">{{ __('labels.not_yet_created') }}</div>';
                }

                html += '</div>'; // .tl-item
            });

            html += '</div>'; // .tl-track
            $content.html(html);
        },
        error: function() {
            $loading.hide();
            $content.html('<div style="text-align:center;padding:1rem;color:#ea5455;">{{ __('labels.failed_load_timeline') }}</div>');
        }
    });
}

function formatDate(d) {
    if (!d) return '-';
    var date = new Date(d);
    var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    return date.getDate() + ' ' + months[date.getMonth()] + ' ' + date.getFullYear();
}

function formatNumber(n) {
    return parseFloat(n).toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 2});
}
</script>
@endpush
@endonce