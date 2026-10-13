
<?php
    $isLandscape = $isLandscape ?? (request('orientation', $default ?? 'portrait') === 'landscape');
?>

<div class="orientation-toggle no-print">
    <span class="ot-label">Layout · 版式:</span>
    <a href="<?php echo e(request()->fullUrlWithQuery(['orientation' => 'portrait'])); ?>"
       class="<?php echo e(!$isLandscape ? 'active' : ''); ?>">Portrait · 竖版</a>
    <a href="<?php echo e(request()->fullUrlWithQuery(['orientation' => 'landscape'])); ?>"
       class="<?php echo e($isLandscape ? 'active' : ''); ?>">Landscape · 横版</a>
</div>

<style>
    .orientation-toggle {
        display: flex; align-items: center; justify-content: center; gap: 8px;
        padding: 10px 16px; font-size: 12px; color: #555;
        font-family: 'Segoe UI', Tahoma, sans-serif;
    }
    .orientation-toggle .ot-label { font-weight: 600; }
    .orientation-toggle a {
        text-decoration: none; padding: 4px 14px;
        border: 1px solid #ccc; border-radius: 5px;
        color: #333; background: #f7f7f7; transition: .15s;
    }
    .orientation-toggle a:hover { background: #eee; }
    .orientation-toggle a.active { background: #222; color: #fff; border-color: #222; }

    @page { size: A4 <?php echo e($isLandscape ? 'landscape' : 'portrait'); ?>; }

    <?php if($isLandscape): ?>
    /* Lebar kertas landscape untuk layout yang mengunci .page/.paper di 210mm */
    .page, .paper { width: auto !important; max-width: 297mm !important; min-height: 0 !important; }
    @media print { .page, .paper { width: 100% !important; max-width: none !important; } }
    <?php endif; ?>

    @media print { .orientation-toggle { display: none !important; } }
</style>
<script>window.PRINT_ORIENTATION = '<?php echo e($isLandscape ? 'landscape' : 'portrait'); ?>';</script>
<?php /**PATH /var/www/lestari_buying/resources/views/components/_print_orientation.blade.php ENDPATH**/ ?>