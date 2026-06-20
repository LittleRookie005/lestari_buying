



<?php $__env->startSection('css'); ?>
<style>
    /* Progress Dots */
    .prog-dots{display:inline-flex;align-items:center;gap:2px;flex-wrap:nowrap}
    .prog-dot{width:16px;height:16px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:7px;font-weight:700;color:#fff;flex-shrink:0;line-height:1}
    .prog-dot-done{background:#28c76f}
    .prog-dot-current{background:#1e40af;box-shadow:0 0 0 3px rgba(30,64,175,.2)}
    .prog-dot-wait{background:#e4e6ea;color:#a8aaae}
    .prog-line{width:8px;height:2px;background:#e4e6ea;flex-shrink:0}
    .prog-line-done{background:#7ee2a8}
    .prog-text{font-size:.62rem;font-weight:600;color:#6b7280;margin-left:4px;white-space:nowrap}
    .prog-text-done{color:#28c76f}
    
    /* Timeline Button */
    .btn-timeline{width:28px;height:28px;border-radius:6px;border:1px solid #e4e6ea;background:#fff;color:#7367f0;font-size:12px;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;transition:all .15s}
    .btn-timeline:hover{background:#ebe9fd;border-color:#7367f0;transform:scale(1.08)}
    
    /* Delivery Alerts */
    .del-summary{display:grid;grid-template-columns:repeat(4,1fr);gap:.75rem;margin-bottom:1rem}
    .del-card{background:#fff;border:1px solid #e4e6ea;border-radius:10px;padding:.75rem .875rem;display:flex;align-items:center;gap:.625rem;box-shadow:0 2px 12px rgba(0,0,0,.06)}
    .del-icon{width:38px;height:38px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0}
    .del-icon-late{background:#fef2f2;color:#ef4444}.del-icon-soon{background:#fffbeb;color:#f59e0b}
    .del-icon-transit{background:#eff6ff;color:#3b82f6}.del-icon-done{background:#f0fdf4;color:#22c55e}
    .del-num{font-size:1.25rem;font-weight:800;line-height:1}
    .del-num-late{color:#ef4444}.del-num-soon{color:#f59e0b}.del-num-transit{color:#3b82f6}.del-num-done{color:#22c55e}
    .del-label{font-size:.58rem;font-weight:600;color:#a8aaae;text-transform:uppercase;letter-spacing:.2px;margin-top:1px}
    .alert-row{display:flex;align-items:center;gap:.625rem;padding:.6rem .875rem;border-bottom:1px solid #f5f5f5}
    .alert-row:last-child{border-bottom:none}.alert-row:hover{background:#faf9ff}
    .alert-indicator{width:3px;height:30px;border-radius:2px;flex-shrink:0}
    .alert-ind-red{background:#ef4444}.alert-ind-amber{background:#f59e0b}.alert-ind-blue{background:#3b82f6}
    .alert-main{flex:1;min-width:0}
    .alert-top{display:flex;align-items:center;gap:5px;flex-wrap:wrap}
    .alert-bot{font-size:.6rem;color:#aaa;margin-top:2px}
    .alert-badge{font-size:.58rem;font-weight:700;padding:3px 8px;border-radius:7px;white-space:nowrap;flex-shrink:0;display:flex;align-items:center;gap:3px}
    .alert-badge-late{background:#fef2f2;color:#dc2626;border:1px solid #fecaca}
    .alert-badge-soon{background:#fffbeb;color:#b45309;border:1px solid #fde68a}
    .alert-badge-transit{background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe}
    
    /* Timeline Modal */
    .tl-track{position:relative;padding-left:28px}
    .tl-item{position:relative;padding-bottom:20px}.tl-item:last-child{padding-bottom:0}
    .tl-item::before{content:'';position:absolute;left:-24px;top:3px;width:12px;height:12px;border-radius:50%;background:#e4e6ea;border:2px solid #fff;box-shadow:0 0 0 2px #e4e6ea;z-index:2}
    .tl-item::after{content:'';position:absolute;left:-19px;top:16px;width:2px;height:calc(100% - 8px);background:#e4e6ea;z-index:1}
    .tl-item:last-child::after{display:none}
    .tl-item.tl-done::before{background:#28c76f;box-shadow:0 0 0 2px #28c76f}.tl-item.tl-done::after{background:#7ee2a8}
    .tl-item.tl-current::before{background:#1e40af;box-shadow:0 0 0 3px rgba(30,64,175,.3)}
    .tl-head{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
    .tl-module-label{font-size:.78rem;font-weight:700;color:#2c2738}
    .tl-module-label.tl-label-wait{color:#a8aaae}
    .tl-code{font-family:'Courier New',monospace;font-size:.68rem;font-weight:700;padding:2px 8px;border-radius:4px}
    .tl-code-pi{background:#fef3c7;color:#92400e}.tl-code-so{background:#fff7ed;color:#c2410c}
    .tl-code-pif{background:#ccfbf1;color:#0f766e}.tl-code-rfq{background:#dbeafe;color:#1e40af}
    .tl-code-qtn{background:#e0e7ff;color:#3730a3}.tl-code-po{background:#ebe9fd;color:#7367f0}
    .tl-code-inv{background:#fce7f3;color:#be185d}.tl-code-sj{background:#d1fae5;color:#065f46}
    .tl-status-badge{font-size:.58rem;font-weight:600;padding:2px 8px;border-radius:12px}
    .tl-badge-done{background:#d1fae5;color:#065f46}.tl-badge-active{background:#dbeafe;color:#1e40af}
    .tl-badge-draft{background:#fff0e0;color:#854f0b}.tl-badge-wait{background:#f3f4f6;color:#9ca3af}
    .tl-meta{font-size:.7rem;color:#888;margin-top:3px;display:flex;gap:12px;flex-wrap:wrap}
    .tl-meta i{font-size:.6rem;margin-right:3px}
    .tl-not-exist{font-size:.72rem;color:#a8aaae;font-style:italic;margin-top:2px}
    .tl-separator{border:none;border-top:1px dashed #e4e6ea;margin:8px 0 8px -28px;width:calc(100% + 28px)}
    .tl-separator-label{font-size:.58rem;font-weight:700;color:#a8aaae;text-transform:uppercase;letter-spacing:.5px;margin:4px 0 8px -28px}

    #timelineModal .modal-content {
        overflow: visible;
    }
    #timelineModal .btn-close-white {
        /* position: absolute; */
        right: 26px;
        top: 35px;
        /* z-index: 10; */
    }    
    
    @media(max-width:768px){.del-summary{grid-template-columns:repeat(2,1fr)}}
    @media(max-width:640px){.prog-text{display:none}.prog-dot{width:14px;height:14px;font-size:6px}.prog-line{width:4px}}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('container'); ?>
<div class="row">
    <div class="col-md-12">
        <div class="row" id="infopurchaseinformation">
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>


<div class="modal fade" id="timelineModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border:none;border-radius:12px;overflow:hidden;">
            <div class="modal-header" style="background:linear-gradient(135deg,#2c2738,#3d3552);border:none;padding:.875rem 1.25rem;">
                <div>
                    <h5 class="modal-title" style="color:#fff;font-size:.9rem;font-weight:700;">
                        <i class="fa-solid fa-route" style="margin-right:6px;"></i>
                        <span id="tl-modal-title"><?php echo e(__('labels.document_timeline')); ?></span>
                    </h5>
                    <div id="tl-modal-subtitle" style="color:rgba(255,255,255,.6);font-size:.7rem;margin-top:2px;"></div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding:1.25rem;max-height:70vh;overflow-y:auto;">
                <div id="tl-loading" style="text-align:center;padding:2rem;display:none;">
                    <div class="spinner-border text-primary" role="status" style="width:2rem;height:2rem;"></div>
                    <div style="margin-top:.5rem;font-size:.8rem;color:#888;"><?php echo e(__('labels.loading_data')); ?></div>
                </div>
                <div id="tl-content"></div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startSection('script'); ?>
<script>
    let cardColor, shadeColor, labelColor, headingColor, barBgColor, borderColor;

    if (isDarkStyle) {
        cardColor = config.colors_dark.cardColor;
        labelColor = config.colors_dark.textMuted;
        headingColor = config.colors_dark.headingColor;
        shadeColor = 'dark';
        barBgColor = '#8692d014';
        borderColor = config.colors_dark.borderColor;
    } else {
        cardColor = config.colors.cardColor;
        labelColor = config.colors.textMuted;
        headingColor = config.colors.headingColor;
        shadeColor = '';
        barBgColor = '#4b465c14';
        borderColor = config.colors.borderColor;
    }

    $(document).ready(function() {
        infopurchaseinformation();
    });

    function closePOModal(event) {
        // Kalau dipanggil dari overlay onclick, cek target
        // Kalau dipanggil dari tombol ✕ (tanpa event), langsung tutup
        if (event && event.target !== event.currentTarget) return;
        document.getElementById('poModalOverlay').classList.remove('show');
        document.body.style.overflow = '';
        currentPOModalId = null;
    }

    function infopurchaseinformation(){
        $.ajax({
            type: 'GET',
            url: "/infopurchaseinformation",
            dataType: 'JSON',
            beforeSend: function() {
                showBlockUI();
            },
            complete: function() {
                hideBlockUI();
            },
            success: function(data) {     
                $('#infopurchaseinformation').html(data.html);
            },
            error: function(xhr) {
                let message = xhr?.responseJSON?.message == undefined ? "Server Error" : xhr?.responseJSON?.message
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: message,
                })
                return;
            }
        });
    }

    function klikDetailInfo(SW){
        data = {
            SW: SW
        };

        $.ajax({
            type: 'GET',
            url: "/infodetailPI",
            data: data,
            dataType: 'JSON',
            beforeSend: function() {
                showBlockUI();
            },
            complete: function() {
                hideBlockUI();
            },
            success: function(data) {     
                $("#modal1").html(data.html);
                $('#modalinfo').modal('show');
            },
            error: function(xhr) {
                let message = xhr?.responseJSON?.message == undefined ? "Server Error" : xhr?.responseJSON?.message
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: message,
                })
                return;
            }
        });        
    }

    function klikCetakInfo(id_purchaseinquiry){

        let printURL = `/printPI?id_purchaseinquiry=${id_purchaseinquiry}`;
        window.open(printURL, '_blank');
        return   
    }  

</script>
<script>
    function openTimeline(module, id) {
        var modal = new bootstrap.Modal(document.getElementById('timelineModal'));
        var $content = $('#tl-content'), $loading = $('#tl-loading');
        var $title = $('#tl-modal-title'), $subtitle = $('#tl-modal-subtitle');
    
        $content.html(''); $loading.show();
        $title.text('<?php echo e(__('labels.document_timeline')); ?>'); $subtitle.text('<?php echo e(__('labels.loading_data')); ?>');
        modal.show();
    
        $.ajax({
            url: '/api/timeline/' + module + '/' + id,
            type: 'GET', dataType: 'json',
            success: function(res) {
                $loading.hide();
                if (!res.success || !res.timeline || res.timeline.length === 0) {
                    $content.html('<div style="text-align:center;padding:1rem;color:#888;"><?php echo e(__('labels.no_timeline_data')); ?></div>');
                    return;
                }
                $title.text(res.title || '<?php echo e(__('labels.document_timeline')); ?>');
                $subtitle.text(res.subtitle || '');
    
                var html = '<div class="tl-track">', prevZone = '1to1';
                var doneList = ['Closed','Received','Completed','Fully Ordered','Fully Invoiced','Fully Delivered','Approved','Replied'];
    
                res.timeline.forEach(function(item) {
                    var zone = ['PO','INV','SJ'].indexOf(item.module) >= 0 ? 'many' : '1to1';
                    if (zone === 'many' && prevZone === '1to1' && item.module === 'PO') {
                        html += '<hr class="tl-separator"><div class="tl-separator-label"><i class="fa-solid fa-code-branch" style="margin-right:4px"></i> <?php echo e(__('labels.purchase_and_delivery')); ?></div>';
                    }
                    prevZone = zone;
    
                    var state = 'tl-waiting';
                    if (item.exists && item.status) state = doneList.indexOf(item.status) >= 0 ? 'tl-done' : 'tl-current';
                    var bc = state==='tl-done'?'tl-badge-done':state==='tl-current'?'tl-badge-active':'tl-badge-wait';
                    var cc = 'tl-code-' + item.module.toLowerCase();
    
                    html += '<div class="tl-item ' + state + '"><div class="tl-head">';
                    html += '<span class="tl-module-label ' + (item.exists?'':'tl-label-wait') + '">' + item.label + '</span>';
                    if (item.exists && item.code) {
                        html += '<span class="tl-code ' + cc + '">' + item.code + '</span>';
                        html += '<span class="tl-status-badge ' + bc + '">' + (item.status_label||item.status||'-') + '</span>';
                    }
                    html += '</div>';
                    if (item.exists) {
                        html += '<div class="tl-meta">';
                        if (item.date) html += '<span><i class="fa-regular fa-calendar"></i> ' + fmtD(item.date) + '</span>';
                        if (item.amount && parseFloat(item.amount) > 0) html += '<span><i class="fa-solid fa-coins"></i> ' + fmtN(item.amount) + '</span>';
                        html += '</div>';
                    } else {
                        html += '<div class="tl-not-exist"><?php echo e(__('labels.not_yet_created')); ?></div>';
                    }
                    html += '</div>';
                });
                html += '</div>';
                $content.html(html);
            },
            error: function() {
                $loading.hide();
                $content.html('<div style="text-align:center;padding:1rem;color:#ea5455;"><?php echo e(__('labels.failed_load_timeline')); ?></div>');
            }
        });
    }
    
    function fmtD(d) {
        if (!d) return '-';
        var dt = new Date(d), m = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        return dt.getDate() + ' ' + m[dt.getMonth()] + ' ' + dt.getFullYear();
    }
    function fmtN(n) { return parseFloat(n).toLocaleString('id-ID'); }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/lestari_buying/resources/views/layouts/main.blade.php ENDPATH**/ ?>