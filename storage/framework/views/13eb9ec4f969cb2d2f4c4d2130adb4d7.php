<?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
    <?php echo app('Illuminate\Foundation\Vite')('resources/js/map.js'); ?>
<?php else: ?>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<?php endif; ?>
<script src="<?php echo e(asset('ui/map-layer.js')); ?>"></script>
<?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\components\map-assets.blade.php ENDPATH**/ ?>