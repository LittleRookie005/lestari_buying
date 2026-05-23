
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');

.pi-wrap { font-family: 'Plus Jakarta Sans', sans-serif; color: #1a1a2e; padding: 4px 0; }

.pi-meta { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 20px; }
.pi-meta-card { background: #f7f8ff; border: 1px solid #e4e7f5; border-radius: 10px; padding: 10px 14px; }
.pi-meta-card.span-full { grid-column: 1 / -1; }
.pi-meta-label { font-size: 9px; font-weight: 700; color: #8c97d4; text-transform: uppercase; letter-spacing: 1.1px; margin-bottom: 4px; display: flex; align-items: center; gap: 4px; }
.pi-meta-val { font-size: 13px; font-weight: 600; color: #1a1a2e; }
.pi-meta-val.muted { font-weight: 400; font-size: 12px; color: #555; }

.pi-pill { display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
.pi-pill-sent  { background: #e6f4ea; color: #1e6b3c; border: 1px solid #a8d5b5; }
.pi-pill-draft { background: #fff3e0; color: #8a4f00; border: 1px solid #ffcc80; }
.pi-pill-other { background: #ede9fe; color: #4c33a3; border: 1px solid #c4b5fd; }

.pi-section { font-size: 10px; font-weight: 700; color: #8c97d4; text-transform: uppercase; letter-spacing: 1.3px; margin-bottom: 12px; display: flex; align-items: center; gap: 10px; }
.pi-section::after { content: ''; flex: 1; height: 1px; background: #e4e7f5; }

.pi-table-scroll { overflow-x: auto; margin-bottom: 20px; border-radius: 12px; border: 1px solid #e4e7f5; }
.pi-table { width: 100%; border-collapse: collapse; font-size: 12px; min-width: 700px; }
.pi-table thead tr { background: #1e2a7a; }
.pi-table thead th { padding: 10px; text-align: center; font-weight: 600; font-size: 10.5px; color: #fff; border-right: 1px solid rgba(255,255,255,.08); white-space: nowrap; vertical-align: middle; }
.pi-table thead th:first-child { border-radius: 11px 0 0 0; }
.pi-table thead th:last-child  { border-radius: 0 11px 0 0; border-right: none; }
.pi-table thead th .cn { display: block; font-size: 9px; font-weight: 400; color: rgba(255,255,255,.4); margin-top: 2px; }
.pi-table tbody tr { transition: background .15s; }
.pi-table tbody tr:hover { background: #f0f3ff; }
.pi-table tbody tr.grp { border-top: 2px solid #c5cae9; }
.pi-table tbody tr:nth-child(even) { background: #fafbff; }
.pi-table tbody td { padding: 8px 10px; text-align: center; vertical-align: middle; border-right: 1px solid #eef0f9; border-bottom: 1px solid #eef0f9; color: #374151; font-size: 12px; }
.pi-table tbody td:last-child { border-right: none; }
.pi-table tbody td.left { text-align: left; }
.pi-table tbody td.no-col { font-weight: 700; color: #1e2a7a; font-size: 13px; width: 36px; }

.thumbs { display: flex; flex-wrap: wrap; gap: 3px; justify-content: center; }
.thumbs img { width: 48px; height: 48px; object-fit: cover; border-radius: 6px; border: 1px solid #dde3f5; cursor: zoom-in; transition: transform .18s, box-shadow .18s; }
.thumbs img:hover { transform: scale(1.1); box-shadow: 0 3px 10px rgba(26,35,126,.2); }
.no-img { width: 48px; height: 48px; background: #f3f4f8; border-radius: 6px; border: 1px dashed #d0d4e8; display: flex; align-items: center; justify-content: center; font-size: 7.5px; color: #b0b8d4; text-align: center; line-height: 1.3; margin: 0 auto; }

.cur { display: inline-block; background: #eef0fb; color: #283593; border-radius: 5px; padding: 2px 8px; font-size: 10px; font-weight: 700; border: 1px solid #d0d6f5; }
.prc { font-weight: 700; color: #1e2a7a; }

.att-grid { display: flex; flex-wrap: wrap; gap: 4px; justify-content: center; }
.att-none { color: #c8cedd; font-size: 11px; }

.pi-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 10px; padding-top: 12px; border-top: 1px solid #e4e7f5; font-size: 10px; color: #aab0c8; flex-wrap: wrap; gap: 6px; }

@media (max-width: 600px) {
    .pi-meta { grid-template-columns: repeat(2, 1fr); }
    .pi-meta-card.span-full { grid-column: 1 / -1; }
    .pi-footer { flex-direction: column; align-items: flex-start; }
}
@media (max-width: 400px) { .pi-meta { grid-template-columns: 1fr; } }
</style>

<?php
    $imageExts = ['jpg','jpeg','png','gif','webp','bmp','svg'];
    // $status    = $Header->StatusOffer ?? $Header->Status ?? '-';
    // $statusCls = match(strtolower($status)) { 'sent' => 'pi-pill-sent', 'draft' => 'pi-pill-draft', default => 'pi-pill-other' };
    // $statusDot = match(strtolower($status)) { 'sent' => '#1e6b3c', 'draft' => '#8a4f00', default => '#4c33a3' };
    $status = trim($Header->Status ?? '-');
    $isDraft = str_contains($status, 'draft');

    $statusCls = $isDraft ? 'pi-pill-draft' : 'pi-pill-sent';
    $statusDot = $isDraft ? '#c62828' : '#1e6b3c';
?>

<div class="pi-wrap">

    
    <div class="pi-meta">
        <div class="pi-meta-card">
            <div class="pi-meta-label"><i class="ti ti-file-text" style="font-size:11px" aria-hidden="true"></i> Doc No &middot; 单据号</div>
            <div class="pi-meta-val"><?php echo e($Header->SW ?? '-'); ?></div>
        </div>
        <div class="pi-meta-card">
            <div class="pi-meta-label"><i class="ti ti-calendar" style="font-size:11px" aria-hidden="true"></i> Date &middot; 日期</div>
            <div class="pi-meta-val"><?php echo e(isset($Header->TransDate) ? \Carbon\Carbon::parse($Header->TransDate)->format('d M Y') : '-'); ?></div>
        </div>
        <div class="pi-meta-card">
            <div class="pi-meta-label"><i class="ti ti-hash" style="font-size:11px" aria-hidden="true"></i> Ref No (PI) &middot; 参考号</div>
            <div class="pi-meta-val"><?php echo e($Header->Code ?? '-'); ?></div>
        </div>
        <div class="pi-meta-card">
            <div class="pi-meta-label"><i class="ti ti-circle-dot" style="font-size:11px" aria-hidden="true"></i> Status &middot; 状态</div>
            <div class="pi-meta-val">
                <span class="pi-pill <?php echo e($statusCls); ?>">
                    <svg width="6" height="6" viewBox="0 0 6 6" aria-hidden="true"><circle cx="3" cy="3" r="3" fill="<?php echo e($statusDot); ?>"/></svg>
                    <?php echo e($status); ?>

                </span>
            </div>
        </div>
        <?php if(!empty($Header->Remarks)): ?>
        <div class="pi-meta-card span-full">
            <div class="pi-meta-label"><i class="ti ti-notes" style="font-size:11px" aria-hidden="true"></i> Remarks &middot; 备注</div>
            <div class="pi-meta-val muted"><?php echo e($Header->Remarks); ?></div>
        </div>
        <?php endif; ?>
    </div>

    
    <div class="pi-section">
        <i class="ti ti-list-details" style="font-size:12px" aria-hidden="true"></i>
        Items &middot; 报价明细
    </div>

    <div class="pi-table-scroll">
        <table class="pi-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Photo PI<span class="cn">请购图片</span></th>
                    <th>Photo Supplier<span class="cn">供应商图片</span></th>
                    <th style="min-width:100px">Product<span class="cn">英文名称</span></th>
                    <th style="min-width:90px">Chinese Name<span class="cn">中文名称</span></th>
                    <th>Qty<span class="cn">数量</span></th>
                    <th>UOM<span class="cn">单位</span></th>
                    <th>Cur.<span class="cn">货币</span></th>
                    <th>Price<span class="cn">单价</span></th>
                    <th style="min-width:80px">Supplier<span class="cn">供应商</span></th>
                    <th style="min-width:70px">Note<span class="cn">说明</span></th>
                    <th style="min-width:70px">Attach PI<span class="cn">买方附件</span></th>
                    <th style="min-width:70px">Attach Sup.<span class="cn">供应商附件</span></th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 0; ?>

                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $details     = $item->Detail ?? [];
                        $detailCount = max(count($details), 1);
                        $no++;
                        $piSrc      = $item->Photo ? asset('upload/PurchaseInquiry/Photo/' . $item->Photo) : null;
                        $piSrcsJson = json_encode($piSrc ? [$piSrc] : []);
                        $lbPiGroup  = 'pi-att-' . $no;
                    ?>

                    <?php if(count($details) > 0): ?>
                        <?php $__currentLoopData = $details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $di => $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $supRaw = json_decode($detail->PhotoChinese ?? '[]', true);
                                if (!is_array($supRaw)) $supRaw = $detail->PhotoChinese ? [$detail->PhotoChinese] : [];
                                $supSrcs     = array_map(fn($p) => asset('upload/SupplierOffer/Photo/' . $p), $supRaw);
                                $supSrcsJson = json_encode(array_values($supSrcs));
                                $lbSupGroup  = 'sup-att-' . $no . '-' . $di;
                            ?>

                            <tr class="<?php echo e($di === 0 ? 'grp' : ''); ?>">

                                <?php if($di === 0): ?>
                                <td class="no-col" rowspan="<?php echo e($detailCount); ?>"><?php echo e($no); ?></td>
                                <td rowspan="<?php echo e($detailCount); ?>">
                                    <?php if($piSrc): ?>
                                        <div class="thumbs">
                                            <img src="<?php echo e($piSrc); ?>" onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'" onclick="piLbOpen(<?php echo e($piSrcsJson); ?>, 0, 'PI Photo')" alt="PI">
                                        </div>
                                    <?php else: ?>
                                        <div class="no-img">No<br>Photo</div>
                                    <?php endif; ?>
                                </td>
                                <?php endif; ?>

                                <td>
                                    <?php if(count($supSrcs) > 0): ?>
                                        <div class="thumbs">
                                            <?php $__currentLoopData = $supSrcs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $si => $src): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <img src="<?php echo e($src); ?>" onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'" onclick="piLbOpen(<?php echo e($supSrcsJson); ?>, <?php echo e($si); ?>, 'Supplier Photo')" alt="Sup">
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="no-img">No<br>Photo</div>
                                    <?php endif; ?>
                                </td>

                                <?php if($di === 0): ?>
                                <td class="left" rowspan="<?php echo e($detailCount); ?>"><?php echo e($item->Product ?? '-'); ?></td>
                                <td class="left" rowspan="<?php echo e($detailCount); ?>"><?php echo e($item->ProdChinese ?? '-'); ?></td>
                                <td rowspan="<?php echo e($detailCount); ?>"><?php echo e($item->Qty ?? '-'); ?></td>
                                <td rowspan="<?php echo e($detailCount); ?>"><?php echo e($item->UOM ?? '-'); ?></td>
                                <?php endif; ?>

                                <td><span class="cur"><?php echo e($detail->Kurs ?? '-'); ?></span></td>
                                <td><span class="prc"><?php echo e(isset($detail->Price) ? number_format($detail->Price, 2) : '-'); ?></span></td>
                                <td class="left"><?php echo e($detail->Supplier ?? '-'); ?></td>
                                <td class="left" style="font-size:11px;color:#6b7280;"><?php echo e($detail->Note ?? '-'); ?></td>

                                
                                <?php if($di === 0): ?>
                                <td rowspan="<?php echo e($detailCount); ?>">
                                    <?php if(!empty($item->PIFiles)): ?>
                                        <div class="att-grid">
                                            <?php $__currentLoopData = $item->PIFiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $file = $f['filename']; $url = $f['url'];
                                                    $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                                ?>
                                                <?php if(in_array($ext, ['jpg','jpeg','png','gif','webp'])): ?>
                                                    <a href="<?php echo e($url); ?>" data-lightbox="<?php echo e($lbPiGroup); ?>" data-title="<?php echo e($file); ?>">
                                                        <img src="<?php echo e($url); ?>" style="width:50px;height:50px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;" onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                                                    </a>
                                                <?php else: ?>
                                                    <?php
                                                        $icon  = match($ext) { 'pdf' => 'fa-file-pdf', 'doc','docx' => 'fa-file-word', 'xls','xlsx' => 'fa-file-excel', 'zip','rar' => 'fa-file-zipper', default => 'fa-file' };
                                                        $color = match($ext) { 'pdf' => '#dc3545', 'doc','docx' => '#0d6efd', 'xls','xlsx' => '#198754', default => '#6c757d' };
                                                    ?>
                                                    <a href="<?php echo e($url); ?>" target="_blank" download style="text-decoration:none;" title="<?php echo e($file); ?>">
                                                        <div style="width:50px;height:50px;border:1px solid #dee2e6;border-radius:4px;background:#f8f9fa;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;">
                                                            <i class="fa-solid <?php echo e($icon); ?>" style="font-size:18px;color:<?php echo e($color); ?>;"></i>
                                                            <span style="font-size:8px;color:#6c757d;"><?php echo e(strtoupper($ext)); ?></span>
                                                        </div>
                                                    </a>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="att-none">—</span>
                                    <?php endif; ?>
                                </td>
                                <?php endif; ?>

                                
                                <td>
                                    <?php if(!empty($detail->SupFiles)): ?>
                                        <div class="att-grid">
                                            <?php $__currentLoopData = $detail->SupFiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $file = $f['filename']; $url = $f['url'];
                                                    $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                                ?>
                                                <?php if(in_array($ext, ['jpg','jpeg','png','gif','webp'])): ?>
                                                    <a href="<?php echo e($url); ?>" data-lightbox="<?php echo e($lbSupGroup); ?>" data-title="<?php echo e($file); ?>">
                                                        <img src="<?php echo e($url); ?>" style="width:50px;height:50px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;" onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                                                    </a>
                                                <?php else: ?>
                                                    <?php
                                                        $icon  = match($ext) { 'pdf' => 'fa-file-pdf', 'doc','docx' => 'fa-file-word', 'xls','xlsx' => 'fa-file-excel', 'zip','rar' => 'fa-file-zipper', default => 'fa-file' };
                                                        $color = match($ext) { 'pdf' => '#dc3545', 'doc','docx' => '#0d6efd', 'xls','xlsx' => '#198754', default => '#6c757d' };
                                                    ?>
                                                    <a href="<?php echo e($url); ?>" target="_blank" download style="text-decoration:none;" title="<?php echo e($file); ?>">
                                                        <div style="width:50px;height:50px;border:1px solid #dee2e6;border-radius:4px;background:#f8f9fa;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;">
                                                            <i class="fa-solid <?php echo e($icon); ?>" style="font-size:18px;color:<?php echo e($color); ?>;"></i>
                                                            <span style="font-size:8px;color:#6c757d;"><?php echo e(strtoupper($ext)); ?></span>
                                                        </div>
                                                    </a>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="att-none">—</span>
                                    <?php endif; ?>
                                </td>

                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <?php else: ?>
                        <tr class="grp">
                            <td class="no-col"><?php echo e($no); ?></td>
                            <td>
                                <?php if($piSrc): ?>
                                    <div class="thumbs">
                                        <img src="<?php echo e($piSrc); ?>" onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'" onclick="piLbOpen(<?php echo e($piSrcsJson); ?>, 0, 'PI Photo')" alt="PI">
                                    </div>
                                <?php else: ?>
                                    <div class="no-img">No<br>Photo</div>
                                <?php endif; ?>
                            </td>
                            <td><div class="no-img">No<br>Photo</div></td>
                            <td class="left"><?php echo e($item->Product ?? '-'); ?></td>
                            <td class="left"><?php echo e($item->ProdChinese ?? '-'); ?></td>
                            <td><?php echo e($item->Qty ?? '-'); ?></td>
                            <td><?php echo e($item->UOM ?? '-'); ?></td>
                            <td>—</td><td>—</td><td>—</td><td>—</td>
                            <td>
                                <?php if(!empty($item->PIFiles)): ?>
                                    <div class="att-grid">
                                        <?php $__currentLoopData = $item->PIFiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $file = $f['filename']; $url = $f['url'];
                                                $ext  = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                            ?>
                                            <?php if(in_array($ext, ['jpg','jpeg','png','gif','webp'])): ?>
                                                <a href="<?php echo e($url); ?>" data-lightbox="<?php echo e($lbPiGroup); ?>" data-title="<?php echo e($file); ?>">
                                                    <img src="<?php echo e($url); ?>" style="width:50px;height:50px;object-fit:cover;border-radius:4px;border:1px solid #dee2e6;" onerror="this.src='<?php echo e(asset('assets/images/no-photos.jpg')); ?>'">
                                                </a>
                                            <?php else: ?>
                                                <?php
                                                    $icon  = match($ext) { 'pdf' => 'fa-file-pdf', 'doc','docx' => 'fa-file-word', 'xls','xlsx' => 'fa-file-excel', 'zip','rar' => 'fa-file-zipper', default => 'fa-file' };
                                                    $color = match($ext) { 'pdf' => '#dc3545', 'doc','docx' => '#0d6efd', 'xls','xlsx' => '#198754', default => '#6c757d' };
                                                ?>
                                                <a href="<?php echo e($url); ?>" target="_blank" download style="text-decoration:none;" title="<?php echo e($file); ?>">
                                                    <div style="width:50px;height:50px;border:1px solid #dee2e6;border-radius:4px;background:#f8f9fa;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;">
                                                        <i class="fa-solid <?php echo e($icon); ?>" style="font-size:18px;color:<?php echo e($color); ?>;"></i>
                                                        <span style="font-size:8px;color:#6c757d;"><?php echo e(strtoupper($ext)); ?></span>
                                                    </div>
                                                </a>
                                            <?php endif; ?>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                <?php else: ?>
                                    <span class="att-none">—</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="att-none">—</span></td>
                        </tr>
                    <?php endif; ?>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    
    <div class="pi-footer">
        <span>
            <i class="ti ti-building" style="font-size:11px;vertical-align:-1px" aria-hidden="true"></i>
            PT. Lestari Mulia Sentosa
        </span>
        <span>
            <i class="ti ti-clock" style="font-size:11px;vertical-align:-1px" aria-hidden="true"></i>
            <?php echo e(now()->format('d M Y, H:i')); ?> WIB &nbsp;&middot;&nbsp; <?php echo e($Header->SW ?? ''); ?>

        </span>
    </div>

</div>


<?php if (! $__env->hasRenderedOnce('af138cba-20e2-4249-8fb1-f7bbeffa8963')): $__env->markAsRenderedOnce('af138cba-20e2-4249-8fb1-f7bbeffa8963'); ?>
<div id="piLightbox" style="display:none;position:fixed;inset:0;background:rgba(8,8,24,.92);z-index:999999;flex-direction:column;align-items:center;justify-content:center;gap:14px;padding:24px;backdrop-filter:blur(8px);">
    <button onclick="piLbClose()" style="position:absolute;top:18px;right:22px;background:rgba(255,255,255,.12);border:none;color:#fff;width:38px;height:38px;border-radius:50%;font-size:17px;cursor:pointer;display:flex;align-items:center;justify-content:center;">&#x2715;</button>
    <button onclick="piLbNav(-1)" style="position:absolute;top:50%;transform:translateY(-50%);left:18px;background:rgba(255,255,255,.1);border:none;color:#fff;width:42px;height:68px;border-radius:8px;font-size:22px;cursor:pointer;display:flex;align-items:center;justify-content:center;">&#8249;</button>
    <img id="piLbImg" src="" alt="" style="max-width:90vw;max-height:80vh;border-radius:10px;object-fit:contain;">
    <span id="piLbCap" style="color:rgba(255,255,255,.5);font-size:11px;"></span>
    <button onclick="piLbNav(1)"  style="position:absolute;top:50%;transform:translateY(-50%);right:18px;background:rgba(255,255,255,.1);border:none;color:#fff;width:42px;height:68px;border-radius:8px;font-size:22px;cursor:pointer;display:flex;align-items:center;justify-content:center;">&#8250;</button>
</div>
<script>
(function(){
    var imgs=[], idx=0;
    window.piLbOpen=function(a,i,c){
        imgs=a; idx=i;
        document.getElementById('piLbImg').src=a[i];
        document.getElementById('piLbCap').textContent=c||'';
        var lb=document.getElementById('piLightbox');
        lb.style.display='flex';
        document.body.style.overflow='hidden';
    };
    window.piLbClose=function(){
        document.getElementById('piLightbox').style.display='none';
        document.body.style.overflow='';
    };
    window.piLbNav=function(d){
        idx=(idx+d+imgs.length)%imgs.length;
        document.getElementById('piLbImg').src=imgs[idx];
    };
    document.addEventListener('keydown',function(e){
        if(document.getElementById('piLightbox').style.display==='none') return;
        if(e.key==='Escape') piLbClose();
        if(e.key==='ArrowLeft') piLbNav(-1);
        if(e.key==='ArrowRight') piLbNav(1);
    });
    document.getElementById('piLightbox').addEventListener('click',function(e){
        if(e.target===this) piLbClose();
    });
})();
</script>
<?php endif; ?><?php /**PATH /var/www/lestari_buying/resources/views/layouts/InformasiPurchaseInformation/layoutinfopi.blade.php ENDPATH**/ ?>