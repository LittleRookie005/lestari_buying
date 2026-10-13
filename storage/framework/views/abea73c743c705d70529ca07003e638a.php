<?php $title = __('labels.scan_delivery_note'); ?>

<?php $__env->startSection('title', $title); ?>



<?php $__env->startSection('css'); ?>
<style>
    /* ── Variables (sama dengan index) ── */
    :root {
        --pi-purple: #7367f0; --pi-purple-l: #ebe9fd; --pi-purple-d: #5e50ee;
        --pi-success: #28c76f; --pi-success-l: #d1fae5;
        --pi-warning: #ff9f43; --pi-warning-l: #fff0e0;
        --pi-danger:  #ea5455; --pi-danger-l:  #fde8e8;
        --pi-info:    #00cfe8; --pi-info-l:    #d0f6fb;
        --pi-border:  #e4e6ea; --pi-text: #2c2738; --pi-muted: #a8aaae;
        --pi-bg:      #f8f7fa; --pi-radius: 10px;
        --pi-shadow:  0 2px 12px rgba(115,103,240,.08);
    }

    .scan-wrap { padding: 1.25rem; }

    /* ── Page title row ── */
    .scan-page-title {
        display: flex; align-items: center; gap: .75rem; margin-bottom: 1.25rem;
    }
    .scan-page-icon {
        width: 44px; height: 44px; border-radius: 10px;
        background: var(--pi-purple-l); color: var(--pi-purple);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.25rem; flex-shrink: 0;
    }
    .scan-page-title h4 { margin: 0; font-size: 1rem; font-weight: 700; color: var(--pi-text); }
    .scan-page-title small { font-size: .75rem; color: var(--pi-muted); }

    /* ── Two-column layout ── */
    .scan-layout {
        display: grid;
        grid-template-columns: 380px 1fr;
        gap: 1rem;
        align-items: start;
    }

    /* ── Card shared ── */
    .scan-card {
        background: #fff;
        border: 1px solid var(--pi-border);
        border-radius: var(--pi-radius);
        box-shadow: var(--pi-shadow);
        overflow: hidden;
    }
    .scan-card-header {
        padding: .75rem 1rem;
        border-bottom: 1px solid var(--pi-border);
        display: flex; align-items: center; justify-content: space-between;
        background: linear-gradient(135deg, #f8f7fa 0%, #f0eef9 100%);
    }
    .scan-card-header h5 {
        margin: 0; font-size: .875rem; font-weight: 700;
        color: var(--pi-text); display: flex; align-items: center; gap: .5rem;
    }
    .scan-card-header h5 i { color: var(--pi-purple); }
    .scan-card-body { padding: 1rem; }

    /* ── Mode toggle ── */
    .mode-toggle {
        display: flex; gap: 6px; margin-bottom: 1rem;
    }
    .mode-tab {
        flex: 1; padding: .4rem; border-radius: 8px; cursor: pointer;
        border: 1px solid var(--pi-border); background: #fff;
        font-size: .78rem; font-weight: 600; color: var(--pi-muted);
        text-align: center; transition: all .2s; display: flex;
        align-items: center; justify-content: center; gap: .35rem;
    }
    .mode-tab.active {
        background: var(--pi-purple); border-color: var(--pi-purple);
        color: #fff; box-shadow: 0 2px 8px rgba(115,103,240,.3);
    }
    .mode-tab:hover:not(.active) { border-color: var(--pi-purple); color: var(--pi-purple); }

    /* ── Viewfinder ── */
    .viewfinder-wrap {
        position: relative; background: #0a0a0f;
        border-radius: 10px; overflow: hidden;
        aspect-ratio: 1/1; margin-bottom: .875rem;
    }
    #reader { width: 100%; height: 100%; }
    #reader video { border-radius: 0 !important; object-fit: cover; }
    #reader__scan_region { border: none !important; }
    #reader__scan_region img { display: none !important; }
    #reader__dashboard { display: none !important; }

    /* corners */
    .vf-corner {
        position: absolute; width: 24px; height: 24px;
        border-color: var(--pi-purple); border-style: solid; z-index: 10;
    }
    .vf-corner.tl { top:10px;  left:10px;  border-width:3px 0 0 3px; border-radius:5px 0 0 0; }
    .vf-corner.tr { top:10px;  right:10px; border-width:3px 3px 0 0; border-radius:0 5px 0 0; }
    .vf-corner.bl { bottom:10px; left:10px;  border-width:0 0 3px 3px; border-radius:0 0 0 5px; }
    .vf-corner.br { bottom:10px; right:10px; border-width:0 3px 3px 0; border-radius:0 0 5px 0; }

    /* scan line */
    .vf-line {
        position: absolute; left: 12px; right: 12px; height: 2px;
        background: linear-gradient(90deg, transparent, var(--pi-purple), transparent);
        box-shadow: 0 0 8px var(--pi-purple);
        animation: vfScan 2s ease-in-out infinite;
        display: none; z-index: 10;
    }
    @keyframes vfScan {
        0%   { top: 12px; }
        50%  { top: calc(100% - 12px); }
        100% { top: 12px; }
    }

    /* idle overlay */
    .vf-idle {
        position: absolute; inset: 0;
        background: rgba(10,10,15,.75);
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        color: #fff; border-radius: 10px; z-index: 5;
    }
    .vf-idle i { font-size: 2.5rem; opacity: .5; }
    .vf-idle small { font-size: .72rem; opacity: .45; margin-top: .5rem; }

    /* ── Camera controls ── */
    .cam-controls {
        display: flex; gap: .5rem; justify-content: center; margin-bottom: .625rem;
    }
    .btn-pi {
        display: inline-flex; align-items: center; gap: .35rem;
        padding: .4rem .875rem; border-radius: 8px; font-size: .8rem;
        font-weight: 600; cursor: pointer; border: none; white-space: nowrap;
        transition: all .2s;
    }
    .btn-pi-primary {
        background: linear-gradient(135deg, var(--pi-purple), var(--pi-purple-d));
        color: #fff; box-shadow: 0 2px 8px rgba(115,103,240,.25);
    }
    .btn-pi-primary:hover {
        box-shadow: 0 4px 14px rgba(115,103,240,.4); transform: translateY(-1px);
    }
    .btn-pi-outline {
        background: #fff; color: var(--pi-text);
        border: 1px solid var(--pi-border);
    }
    .btn-pi-outline:hover { border-color: var(--pi-purple); color: var(--pi-purple); }
    .btn-pi-icon {
        width: 34px; height: 34px; padding: 0; border-radius: 8px;
        justify-content: center;
    }

    /* cam status */
    .cam-status-row { text-align: center; }
    .badge-pi {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 3px 10px; border-radius: 20px;
        font-size: .7rem; font-weight: 600; white-space: nowrap;
    }
    .badge-draft     { background: var(--pi-warning-l); color: #854f0b; }
    .badge-submitted { background: var(--pi-info-l);    color: #0a6374; }
    .badge-received  { background: var(--pi-success-l); color: #065f46; }
    .badge-secondary { background: #f0f0f3; color: var(--pi-muted); }
    .badge-success   { background: var(--pi-success-l); color: #065f46; }
    .badge-danger    { background: var(--pi-danger-l);  color: #7f1d1d; }
    .badge-loading   { background: var(--pi-warning-l); color: #854f0b; }

    /* ── Manual input ── */
    .manual-group {
        display: flex; gap: .5rem; margin-bottom: .5rem;
    }
    .manual-input-wrap { position: relative; flex: 1; }
    .manual-input-icon {
        position: absolute; left: 10px; top: 50%; transform: translateY(-50%);
        font-size: .75rem; color: var(--pi-muted); pointer-events: none;
    }
    .manual-input {
        width: 100%; padding: .45rem .75rem .45rem 2rem;
        border: 1px solid var(--pi-border); border-radius: 8px;
        font-size: .8rem; color: var(--pi-text);
        transition: border-color .2s, box-shadow .2s;
    }
    .manual-input:focus {
        outline: none; border-color: var(--pi-purple);
        box-shadow: 0 0 0 3px rgba(115,103,240,.12);
    }
    .form-hint { font-size: .72rem; color: var(--pi-muted); }

    /* ── Result: empty / loading / error ── */
    .result-state {
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
        padding: 3rem 1rem; text-align: center; color: var(--pi-muted);
    }
    .state-icon {
        width: 60px; height: 60px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 1rem; font-size: 1.5rem;
    }
    .state-icon-idle    { background: var(--pi-purple-l); color: var(--pi-purple); }
    .state-icon-error   { background: var(--pi-danger-l); color: var(--pi-danger); }
    .state-title { font-size: .9rem; font-weight: 700; color: var(--pi-text); margin-bottom: .25rem; }
    .state-sub   { font-size: .78rem; }

    /* ── Status alert ── */
    .status-alert {
        display: flex; align-items: center; gap: .75rem;
        padding: .75rem 1rem; border-radius: 8px; margin-bottom: 1rem;
        border: 1px solid transparent;
    }
    .status-alert.received  {
        background: var(--pi-success-l); border-color: #a7f3d0; color: #065f46;
    }
    .status-alert.pending   {
        background: var(--pi-warning-l); border-color: #fcd38a; color: #854f0b;
    }
    .status-alert.submitted {
        background: var(--pi-info-l);    border-color: #a5f0f8; color: #0a6374;
    }
    .status-alert i   { font-size: 1.25rem; flex-shrink: 0; }
    .status-alert-title { font-weight: 700; font-size: .85rem; }
    .status-alert-sub   { font-size: .75rem; opacity: .8; }

    /* ── Info grid ── */
    .info-grid {
        display: grid; grid-template-columns: 1fr 1fr;
        gap: .5rem; margin-bottom: .875rem;
    }
    .info-grid.full { grid-template-columns: 1fr; }
    .info-cell {
        background: var(--pi-bg); border-radius: 8px;
        padding: .5rem .75rem;
    }
    .info-cell-label {
        font-size: .68rem; font-weight: 600; color: var(--pi-muted);
        text-transform: uppercase; letter-spacing: .4px; margin-bottom: 2px;
    }
    .info-cell-val {
        font-size: .82rem; font-weight: 600; color: var(--pi-text);
        word-break: break-word;
    }
    .info-cell-val.mono {
        font-family: 'Courier New', Courier, monospace;
        color: var(--pi-purple); font-size: .85rem;
    }

    /* ── Chips ── */
    .chip-row { display: flex; flex-wrap: wrap; gap: .375rem; margin-bottom: .875rem; }
    .chip {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 3px 10px; border-radius: 20px; font-size: .72rem;
        font-weight: 600; background: var(--pi-purple-l);
        color: var(--pi-purple-d); border: 1px solid #d9d5fb;
    }
    .chip i { font-size: .8rem; }

    /* ── Items table ── */
    .items-table-wrap {
        border: 1px solid var(--pi-border); border-radius: 8px;
        overflow: hidden; margin-bottom: .875rem;
        max-height: 240px; overflow-y: auto;
    }
    .items-table { width: 100%; border-collapse: collapse; font-size: .78rem; }
    .items-table thead tr {
        background: linear-gradient(135deg, #f8f7fa, #f0eef9);
        position: sticky; top: 0; z-index: 2;
    }
    .items-table thead th {
        padding: .5rem .625rem; font-size: .68rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: .4px; color: var(--pi-text);
        white-space: nowrap; border-bottom: 1px solid var(--pi-border);
    }
    .items-table tbody tr { border-bottom: 1px solid #f0f0f3; }
    .items-table tbody tr:last-child { border-bottom: none; }
    .items-table tbody tr:hover { background: #f5f3ff; }
    .items-table tbody td { padding: .5rem .625rem; vertical-align: top; }
    .item-product { font-weight: 600; color: var(--pi-text); }
    .item-cn      { font-size: .7rem; color: var(--pi-muted); margin-top: 1px; }

    /* ── Remarks ── */
    .remarks-box {
        background: var(--pi-bg); border: 1px solid var(--pi-border);
        border-radius: 8px; padding: .625rem .75rem;
        font-size: .78rem; color: var(--pi-text); margin-bottom: .875rem;
    }
    .remarks-label {
        font-size: .68rem; font-weight: 700; text-transform: uppercase;
        letter-spacing: .4px; color: var(--pi-muted); margin-bottom: .25rem;
    }

    /* ── Action buttons ── */
    .action-row { display: flex; gap: .5rem; flex-wrap: wrap; }
    .btn-pi-success {
        background: linear-gradient(135deg, #28c76f, #20a55a);
        color: #fff; box-shadow: 0 2px 8px rgba(40,199,111,.25);
    }
    .btn-pi-success:hover {
        box-shadow: 0 4px 14px rgba(40,199,111,.4); transform: translateY(-1px);
    }

    /* ── History ── */
    .history-card { margin-top: 1rem; }
    .history-list { list-style: none; margin: 0; padding: 0; }
    .history-item {
        display: flex; align-items: center; gap: .75rem;
        padding: .625rem 1rem; cursor: pointer;
        border-bottom: 1px solid var(--pi-border);
        transition: background .15s;
    }
    .history-item:last-child { border-bottom: none; }
    .history-item:hover { background: #f5f3ff; }
    .history-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
    .history-code { font-size: .82rem; font-weight: 700; color: var(--pi-text); }
    .history-meta { font-size: .7rem; color: var(--pi-muted); }
    .history-empty { text-align: center; padding: 1.5rem; font-size: .78rem; color: var(--pi-muted); }

    /* ── Responsive ── */
    @media (max-width: 900px) {
        .scan-layout { grid-template-columns: 1fr; }
    }
    @media (max-width: 576px) {
        .scan-wrap { padding: .75rem; }
        .info-grid { grid-template-columns: 1fr; }
        .action-row .btn-pi { width: 100%; justify-content: center; }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('container'); ?>
<div class="scan-wrap">

    
    <div class="scan-page-title">
        <div class="scan-page-icon">
            <i class="fa-solid fa-qrcode"></i>
        </div>
        <div>
            <h4><?php echo e(__('labels.scan_delivery_note')); ?></h4>
            <small><?php echo e(__('labels.scan_qr_hint')); ?></small>
        </div>
    </div>

    <div class="scan-layout">

        
        <div class="scan-card">
            <div class="scan-card-header">
                <h5><i class="fa-solid fa-camera"></i> <?php echo e(__('labels.scanner')); ?></h5>
                <span id="camStatusBadge" class="badge-pi badge-secondary"><?php echo e(__('labels.badge_standby')); ?></span>
            </div>
            <div class="scan-card-body">

                
                <div class="mode-toggle">
                    <div class="mode-tab active" id="tabCamera" onclick="setMode('camera')">
                        <i class="fa-solid fa-camera"></i> <?php echo e(__('labels.camera')); ?>

                    </div>
                    <div class="mode-tab" id="tabManual" onclick="setMode('manual')">
                        <i class="fa-solid fa-keyboard"></i> <?php echo e(__('labels.manual')); ?>

                    </div>
                </div>

                
                <div id="cameraSec">
                    <div class="viewfinder-wrap">
                        <div id="reader"></div>
                        <div class="vf-corner tl"></div>
                        <div class="vf-corner tr"></div>
                        <div class="vf-corner bl"></div>
                        <div class="vf-corner br"></div>
                        <div class="vf-line" id="vfLine"></div>
                        <div class="vf-idle" id="vfIdle">
                            <i class="fa-solid fa-qrcode"></i>
                            <small><?php echo e(__('labels.camera_not_active')); ?></small>
                        </div>
                    </div>
                    <div class="cam-controls">
                        <button class="btn-pi btn-pi-primary" id="btnStart" onclick="startCamera()">
                            <i class="fa-solid fa-play"></i> <?php echo e(__('labels.start_scanning')); ?>

                        </button>
                        <button class="btn-pi btn-pi-outline d-none" id="btnStop" onclick="stopCamera()">
                            <i class="fa-solid fa-stop"></i> <?php echo e(__('labels.stop')); ?>

                        </button>
                        <button class="btn-pi btn-pi-outline btn-pi-icon d-none" id="btnFlip" onclick="flipCamera()" title="<?php echo e(__('labels.flip_camera')); ?>">
                            <i class="fa-solid fa-rotate"></i>
                        </button>
                    </div>
                    <div class="cam-status-row">
                        <small class="form-hint" id="camHint"><?php echo e(__('labels.point_camera_hint')); ?></small>
                    </div>
                </div>

                
                <div id="manualSec" style="display:none;">
                    <label style="font-size:.78rem;font-weight:600;color:var(--pi-text);margin-bottom:.375rem;display:block;">
                        <?php echo e(__('labels.doc_no')); ?>

                    </label>
                    <div class="manual-group">
                        <div class="manual-input-wrap">
                            <i class="fa-solid fa-barcode manual-input-icon"></i>
                            <input type="text" id="manualInput" class="manual-input"
                                placeholder="<?php echo e(__('labels.ph_doc_no_example')); ?>"
                                onkeydown="if(event.key==='Enter') doSearch(this.value)">
                        </div>
                        <button class="btn-pi btn-pi-primary" onclick="doSearch(document.getElementById('manualInput').value)">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                    <div class="form-hint"><?php echo e(__('labels.manual_search_hint')); ?></div>
                </div>

            </div>
        </div>

        
        <div class="scan-card" id="resultCard">
            <div class="scan-card-header">
                <h5><i class="fa-solid fa-file-lines"></i> <?php echo e(__('labels.scan_result')); ?></h5>
                <span id="docTypeBadge" style="display:none;" class="badge-pi badge-submitted"></span>
            </div>
            <div class="scan-card-body" id="resultBody">

                
                <div class="result-state" id="stateIdle">
                    <div class="state-icon state-icon-idle">
                        <i class="fa-solid fa-qrcode"></i>
                    </div>
                    <div class="state-title"><?php echo e(__('labels.no_scan_yet')); ?></div>
                    <div class="state-sub"><?php echo e(__('labels.scan_idle_hint')); ?></div>
                </div>

                
                <div class="result-state d-none" id="stateLoading">
                    <div class="state-icon state-icon-idle">
                        <i class="fa-solid fa-circle-notch fa-spin"></i>
                    </div>
                    <div class="state-title"><?php echo e(__('labels.searching_document')); ?></div>
                    <div class="state-sub"><?php echo e(__('labels.please_wait')); ?></div>
                </div>

                
                <div class="result-state d-none" id="stateError">
                    <div class="state-icon state-icon-error">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                    <div class="state-title" id="errTitle"><?php echo e(__('messages.document_not_found')); ?></div>
                    <div class="state-sub" id="errSub"></div>
                    <button class="btn-pi btn-pi-outline" style="margin-top:1rem;" onclick="resetResult()">
                        <i class="fa-solid fa-rotate-left"></i> <?php echo e(__('labels.scan_again')); ?>

                    </button>
                </div>

                
                <div class="d-none" id="stateResult">

                    
                    <div class="status-alert" id="statusAlert">
                        <i id="statusIcon" class="fa-solid fa-clock"></i>
                        <div>
                            <div class="status-alert-title" id="statusTitle"></div>
                            <div class="status-alert-sub"  id="statusDesc"></div>
                        </div>
                    </div>

                    
                    <div class="info-grid" id="infoGrid">
                        <div class="info-cell">
                            <div class="info-cell-label"><?php echo e(__('labels.doc_no')); ?></div>
                            <div class="info-cell-val mono" id="rDocNo">-</div>
                        </div>
                        <div class="info-cell">
                            <div class="info-cell-label"><?php echo e(__('labels.transdate')); ?></div>
                            <div class="info-cell-val" id="rDate">-</div>
                        </div>
                        <div class="info-cell" style="grid-column:1/-1;">
                            <div class="info-cell-label"><?php echo e(__('labels.supplier')); ?></div>
                            <div class="info-cell-val" id="rSupplier">-</div>
                        </div>
                        <div class="info-cell" style="grid-column:1/-1;">
                            <div class="info-cell-label"><?php echo e(__('labels.delivery_address')); ?></div>
                            <div class="info-cell-val" id="rAddress">-</div>
                        </div>
                    </div>

                    
                    <div class="chip-row" id="chipRow"></div>

                    
                    <div class="items-table-wrap">
                        <table class="items-table">
                            <thead>
                                <tr>
                                    <th style="width:28px;">#</th>
                                    <th><?php echo e(__('labels.product')); ?></th>
                                    <th style="text-align:right;width:60px;"><?php echo e(__('labels.qty')); ?></th>
                                    <th style="text-align:center;width:44px;"><?php echo e(__('labels.uom')); ?></th>
                                    <th style="width:90px;"><?php echo e(__('labels.note')); ?></th>
                                </tr>
                            </thead>
                            <tbody id="itemsTbody"></tbody>
                        </table>
                    </div>

                    
                    <div id="remarksWrap" style="display:none;">
                        <div class="remarks-box">
                            <div class="remarks-label"><?php echo e(__('labels.note')); ?></div>
                            <div id="rRemarks"></div>
                        </div>
                    </div>

                    
                    <div class="action-row">
                        <button id="btnConfirm" class="btn-pi btn-pi-success d-none" onclick="konfirmasiTerima()">
                            <i class="fa-solid fa-circle-check"></i> <?php echo e(__('labels.confirm_receipt')); ?>

                        </button>
                        <?php if(session('LevelUser') == "Superuser"): ?>
                            <button class="btn-pi btn-pi-outline" onclick="cetakDoc()">
                                <i class="fa-solid fa-print"></i> <?php echo e(__('labels.print')); ?>

                            </button>
                        <?php endif; ?>
                        <button class="btn-pi btn-pi-outline" onclick="resetResult()">
                            <i class="fa-solid fa-rotate-left"></i> <?php echo e(__('labels.scan_again')); ?>

                        </button>
                    </div>

                </div>

            </div>
        </div>

    </div>

    
    <div class="scan-card history-card d-none">
        <div class="scan-card-header">
            <h5><i class="fa-solid fa-clock-rotate-left"></i> <?php echo e(__('labels.scan_history')); ?></h5>
            <button class="btn-pi btn-pi-outline" style="padding:.3rem .75rem;font-size:.75rem;" onclick="clearHistory()">
                <i class="fa-solid fa-trash-can"></i> <?php echo e(__('labels.delete')); ?>

            </button>
        </div>
        <div>
            <div class="history-empty" id="historyEmpty"><?php echo e(__('labels.no_scan_history')); ?></div>
            <ul class="history-list" id="historyList"></ul>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script src="<?php echo e(asset('assets/vendor/libs/qrcode/html5-qrcode.min.js')); ?>"></script>
<script>
// ─────────────────────────────────────────
// State
// ─────────────────────────────────────────
let html5QrCode = null;
let scanning    = false;
let facingMode  = 'environment';
let currentId   = null;
let currentSW   = null;
let scanHistory = [];

// ─────────────────────────────────────────
// Mode toggle
// ─────────────────────────────────────────
function setMode(mode) {
    document.getElementById('tabCamera').classList.toggle('active', mode === 'camera');
    document.getElementById('tabManual').classList.toggle('active', mode === 'manual');
    document.getElementById('cameraSec').style.display = mode === 'camera' ? '' : 'none';
    document.getElementById('manualSec').style.display = mode === 'manual' ? '' : 'none';
    if (mode !== 'camera' && scanning) stopCamera();
}

// ─────────────────────────────────────────
// Camera
// ─────────────────────────────────────────
function startCamera() {
    document.getElementById('vfIdle').style.display = 'none';
    document.getElementById('vfLine').style.display = 'block';
    document.getElementById('btnStart').classList.add('d-none');
    document.getElementById('btnStop').classList.remove('d-none');
    document.getElementById('btnFlip').classList.remove('d-none');
    setCamStatus(<?php echo json_encode(__('labels.scanning_status'), 15, 512) ?>, 'badge-success');
    document.getElementById('camHint').textContent = <?php echo json_encode(__('labels.scanning_status'), 15, 512) ?>;
    scanning = true;

    html5QrCode = new Html5Qrcode("reader");
    html5QrCode.start(
        { facingMode },
        { fps: 10, qrbox: { width: 220, height: 220 } },
        (decoded) => { stopCamera(); doSearch(decoded); },
        () => {}
    ).catch(err => {
        setCamStatus(<?php echo json_encode(__('labels.access_denied'), 15, 512) ?>, 'badge-danger');
        document.getElementById('camHint').textContent = <?php echo json_encode(__('labels.camera_denied_hint'), 15, 512) ?>;
        resetCamButtons();
        scanning = false;
    });
}

function stopCamera() {
    if (html5QrCode && scanning) {
        html5QrCode.stop().catch(() => {}).finally(() => {
            scanning = false;
            document.getElementById('vfIdle').style.display = 'flex';
            document.getElementById('vfLine').style.display = 'none';
            document.getElementById('camHint').textContent = <?php echo json_encode(__('labels.point_camera_hint'), 15, 512) ?>;
            setCamStatus(<?php echo json_encode(__('labels.badge_standby'), 15, 512) ?>, 'badge-secondary');
            resetCamButtons();
        });
    }
}

function flipCamera() {
    facingMode = facingMode === 'environment' ? 'user' : 'environment';
    stopCamera();
    setTimeout(startCamera, 500);
}

function resetCamButtons() {
    document.getElementById('btnStart').classList.remove('d-none');
    document.getElementById('btnStop').classList.add('d-none');
    document.getElementById('btnFlip').classList.add('d-none');
}

function setCamStatus(text, cls) {
    const el = document.getElementById('camStatusBadge');
    el.textContent = text;
    el.className = 'badge-pi ' + cls;
}

// ─────────────────────────────────────────
// Search
// ─────────────────────────────────────────
function doSearch(code) {
    code = (code || '').trim();

    // QR bisa berisi URL. Ekstrak kode dokumennya:
    //  - format baru : /scan?code=SJ-XXX
    //  - format lama  : /scan/find/SJ-XXX
    try {
        if (/^https?:\/\//i.test(code) || code.indexOf('/scan') !== -1) {
            const u = new URL(code, window.location.origin);
            const q = u.searchParams.get('code');
            if (q) {
                code = q;
            } else {
                const m = u.pathname.match(/\/scan\/find\/([^\/\?\#]+)/i);
                if (m) code = decodeURIComponent(m[1]);
            }
        }
    } catch (e) {
        // Fallback regex jika bukan URL valid
        const m = code.match(/\/scan\/find\/([^\/\?\#]+)/i);
        if (m) code = m[1];
    }

    code = code.trim();
    if (!code) return;

    showState('stateLoading');
    document.getElementById('docTypeBadge').style.display = 'none';
    addHistory(code, 'loading', null);

    $.ajax({
        type: 'GET',
        url: '/scan/find',
        data: { code },
        dataType: 'JSON',
        success(res) {
            if (res.success) {
                renderResult(res.data);
                updateHistory(code, 'success', res.data.status);
            } else {
                showError(res.message || <?php echo json_encode(__('messages.document_not_found'), 15, 512) ?>, 'Code: ' + code);
                updateHistory(code, 'error', null);
            }
        },
        error(xhr) {
            const msg = xhr?.responseJSON?.message || <?php echo json_encode(__('messages.document_not_found'), 15, 512) ?>;
            showError(msg, 'Code: ' + code);
            updateHistory(code, 'error', null);
        }
    });
}

// ─────────────────────────────────────────
// Render result
// ─────────────────────────────────────────
function renderResult(data) {
    currentId = data.id;
    currentSW = data.sw;

    // Doc type badge
    const badge = document.getElementById('docTypeBadge');
    badge.textContent = 'Delivery Note';
    badge.className   = 'badge-pi badge-submitted';
    badge.style.display = '';

    const status = (data.status || '').toLowerCase();

    // Status alert
    const alert = document.getElementById('statusAlert');
    const icon  = document.getElementById('statusIcon');
    const title = document.getElementById('statusTitle');
    const desc  = document.getElementById('statusDesc');

    if (status === 'received') {
        alert.className = 'status-alert received';
        icon.className  = 'fa-solid fa-circle-check';
        title.textContent = <?php echo json_encode(__('labels.received'), 15, 512) ?>;
        desc.textContent  = `${<?php echo json_encode(__('labels.received_by'), 15, 512) ?>}: ${data.received_by || '-'} · ${data.received_date || '-'}`;
    } else if (status === 'submitted') {
        alert.className = 'status-alert submitted';
        icon.className  = 'fa-solid fa-truck';
        title.textContent = <?php echo json_encode(__('labels.in_transit'), 15, 512) ?>;
        desc.textContent  = <?php echo json_encode(__('labels.goods_shipped_awaiting'), 15, 512) ?>;
    } else {
        alert.className = 'status-alert pending';
        icon.className  = 'fa-solid fa-clock';
        title.textContent = <?php echo json_encode(__('labels.badge_draft'), 15, 512) ?>;
        desc.textContent  = <?php echo json_encode(__('labels.doc_not_submitted_yet'), 15, 512) ?>;
    }

    // Info cells
    document.getElementById('rDocNo').textContent    = data.sw;
    document.getElementById('rDate').textContent     = data.trans_date;
    document.getElementById('rSupplier').textContent = data.supplier;
    document.getElementById('rAddress').textContent  = data.delivery_address;

    // Chips
    const chipRow = document.getElementById('chipRow');
    chipRow.innerHTML  = '';
    chipRow.innerHTML += `<span class="chip"><i class="fa-solid fa-cube"></i>${data.total_items} <?php echo e(__('labels.item')); ?></span>`;
    chipRow.innerHTML += `<span class="chip"><i class="fa-solid fa-layer-group"></i>${NumFmt.format(data.total_qty)} <?php echo e(__('labels.qty')); ?></span>`;
    chipRow.innerHTML += `<span class="chip"><i class="fa-solid fa-tag"></i>${data.status}</span>`;

    // Items table
    const tbody = document.getElementById('itemsTbody');
    tbody.innerHTML = '';
    (data.items || []).forEach(item => {
        tbody.innerHTML += `
            <tr>
                <td style="color:var(--pi-muted);font-size:.72rem;">${item.no}</td>
                <td>
                    <div class="item-product">${item.product}</div>
                    ${item.product_chinese ? `<div class="item-cn">${item.product_chinese}</div>` : ''}
                </td>
                <td style="text-align:right;font-weight:700;font-family:'Courier New',monospace;">
                    ${NumFmt.format(item.qty)}
                </td>
                <td style="text-align:center;color:var(--pi-muted);font-size:.72rem;">${item.uom}</td>
                <td style="font-size:.72rem;color:var(--pi-muted);">${item.note || '-'}</td>
            </tr>`;
    });

    // Remarks
    const rmk = data.remarks;
    document.getElementById('remarksWrap').style.display = rmk ? '' : 'none';
    if (rmk) document.getElementById('rRemarks').textContent = rmk;

    // Confirm button — hanya tampil jika status Submitted
    const btnConfirm = document.getElementById('btnConfirm');
    btnConfirm.classList.toggle('d-none', status !== 'submitted');

    showState('stateResult');
}

// ─────────────────────────────────────────
// Konfirmasi
// ─────────────────────────────────────────
function konfirmasiTerima() {
    Swal.fire({
        title: <?php echo json_encode(__('labels.confirm_receipt'), 15, 512) ?>,
        html: <?php echo json_encode(__('labels.mark_as_received_confirm'), 15, 512) ?>.replace(':code', `<strong>${currentSW}</strong>`),
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '<i class="fa-solid fa-circle-check me-1"></i>' + <?php echo json_encode(__('labels.yes_confirm'), 15, 512) ?>,
        cancelButtonText:  '<i class="fa-solid fa-xmark fa-sm me-1"></i>' + <?php echo json_encode(__('labels.cancel'), 15, 512) ?>,
        confirmButtonColor: '#28c76f',
        cancelButtonColor: '#ea5455',
        reverseButtons: true,
        buttonsStyling: false,

        customClass: {
            confirmButton: 'btn btn-success',
            cancelButton: 'btn btn-outline-secondary me-2'
        }
    }).then(result => {
        if (!result.isConfirmed) return;

        showBlockUI();

        $.ajax({
            type: 'POST',
            url:  '/scan/receive',
            data: {
                id:          currentId,
                received_by: '<?php echo e(session("UserEntry")); ?>',
                _token:      '<?php echo e(csrf_token()); ?>'
            },
            dataType: 'JSON',
            complete: () => hideBlockUI(),
            success(res) {
                if (res.success) {
                    // Sembunyikan tombol konfirmasi
                    document.getElementById('btnConfirm').classList.add('d-none');

                    // Update alert → received
                    document.getElementById('statusAlert').className = 'status-alert received';
                    document.getElementById('statusIcon').className  = 'fa-solid fa-circle-check';
                    document.getElementById('statusTitle').textContent = <?php echo json_encode(__('labels.received'), 15, 512) ?>;
                    document.getElementById('statusDesc').textContent  =
                        `${<?php echo json_encode(__('labels.received_by'), 15, 512) ?>}: ${res.data.received_by} · ${res.data.received_date}`;

                    // Update chip status
                    const chipRow = document.getElementById('chipRow');
                    const chipStatus = chipRow.querySelector('.chip:last-child');
                    if (chipStatus) chipStatus.innerHTML = '<i class="fa-solid fa-tag"></i>' + <?php echo json_encode(__('labels.received'), 15, 512) ?>;

                    updateHistoryStatus(currentSW, 'confirmed');

                    Swal.fire({
                        icon: 'success',
                        title: <?php echo json_encode(__('messages.title_success'), 15, 512) ?>,
                        text: res.message,
                        timer: 2000,
                        showConfirmButton: false,
                    });
                } else {
                    Swal.fire({ icon: 'error', title: <?php echo json_encode(__('messages.title_failed'), 15, 512) ?>, text: res.message });
                }
            },
            error(xhr) {
                Swal.fire({ icon: 'error', title: <?php echo json_encode(__('messages.title_error'), 15, 512) ?>, text: xhr?.responseJSON?.message || <?php echo json_encode(__('messages.an_error_occurred'), 15, 512) ?> });
            }
        });
    });
}

// ─────────────────────────────────────────
// Print
// ─────────────────────────────────────────
function cetakDoc() {
    if (!currentId) return;
    window.open(`/Buying/DeliveryNote/print?id_sj=${currentId}`, '_blank');
}

// ─────────────────────────────────────────
// UI helpers
// ─────────────────────────────────────────
function showState(id) {
    ['stateIdle','stateLoading','stateError','stateResult'].forEach(s => {
        document.getElementById(s).classList.toggle('d-none', s !== id);
        document.getElementById(s).style.display = '';
    });
    // special: idle/loading/error are flex
    if (['stateIdle','stateLoading','stateError'].includes(id)) {
        document.getElementById(id).style.display = 'flex';
        document.getElementById(id).style.flexDirection = 'column';
    }
}

function showError(msg, sub) {
    document.getElementById('errTitle').textContent = msg;
    document.getElementById('errSub').textContent   = sub || '';
    showState('stateError');
}

function resetResult() {
    showState('stateIdle');
    currentId = null; currentSW = null;
    document.getElementById('docTypeBadge').style.display = 'none';
    document.getElementById('manualInput').value = '';
}

// ─────────────────────────────────────────
// History
// ─────────────────────────────────────────
function addHistory(code, status, docStatus) {
    scanHistory.unshift({
        code, status, docStatus,
        time: new Date().toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit'})
    });
    renderHistory();
}

function updateHistory(code, status, docStatus) {
    const h = scanHistory.find(h => h.code === code && h.status === 'loading');
    if (h) { h.status = status; h.docStatus = docStatus; }
    renderHistory();
}

function updateHistoryStatus(code, status) {
    const h = scanHistory.find(h => h.code === code);
    if (h) h.status = status;
    renderHistory();
}

function renderHistory() {
    const list  = document.getElementById('historyList');
    const empty = document.getElementById('historyEmpty');
    if (!scanHistory.length) {
        list.innerHTML = '';
        empty.style.display = '';
        return;
    }
    empty.style.display = 'none';

    const dotColor = {
        success:   '#28c76f',
        error:     '#ea5455',
        loading:   '#ff9f43',
        confirmed: '#7367f0',
    };
    const badgeClass = {
        success:   'badge-success',
        error:     'badge-danger',
        loading:   'badge-loading',
        confirmed: 'badge-submitted',
    };
    const badgeLabel = {
        success:   <?php echo json_encode(__('labels.found'), 15, 512) ?>,
        error:     <?php echo json_encode(__('labels.not_found'), 15, 512) ?>,
        loading:   '...',
        confirmed: <?php echo json_encode(__('labels.confirmed'), 15, 512) ?>,
    };

    list.innerHTML = scanHistory.slice(0, 10).map(h => `
        <li class="history-item" onclick="doSearch('${h.code}')">
            <div class="history-dot" style="background:${dotColor[h.status] || '#ccc'}"></div>
            <div style="flex:1;">
                <div class="history-code">${h.code}</div>
                <div class="history-meta">${h.docStatus || ''} ${h.docStatus ? '·' : ''} ${h.time}</div>
            </div>
            <span class="badge-pi ${badgeClass[h.status] || 'badge-secondary'}" style="font-size:.68rem;">
                ${badgeLabel[h.status] || h.status}
            </span>
        </li>`).join('');
}

function clearHistory() {
    scanHistory = [];
    renderHistory();
}

// Init
showState('stateIdle');

// Auto-cari jika halaman dibuka via QR/scanner eksternal: /scan?code=SJ-XXX
(function () {
    const params = new URLSearchParams(window.location.search);
    const code = params.get('code');
    if (code) {
        doSearch(code);
    }
})();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/lestari_buying/resources/views/Buying/DeliveryNote/scan.blade.php ENDPATH**/ ?>