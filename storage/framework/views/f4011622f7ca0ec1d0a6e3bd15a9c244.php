<?php $__env->startSection('title', 'Peta GIS Desa Yeh Kuning'); ?>
<?php $__env->startSection('page-title', 'Peta GIS & Pemetaan Fasilitas Desa'); ?>

<?php $__env->startPush('styles'); ?>
<?php if (isset($component)) { $__componentOriginalc923e040caf63c853815e0c60c44c0d0 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc923e040caf63c853815e0c60c44c0d0 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.map-assets','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('map-assets'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc923e040caf63c853815e0c60c44c0d0)): ?>
<?php $attributes = $__attributesOriginalc923e040caf63c853815e0c60c44c0d0; ?>
<?php unset($__attributesOriginalc923e040caf63c853815e0c60c44c0d0); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc923e040caf63c853815e0c60c44c0d0)): ?>
<?php $component = $__componentOriginalc923e040caf63c853815e0c60c44c0d0; ?>
<?php unset($__componentOriginalc923e040caf63c853815e0c60c44c0d0); ?>
<?php endif; ?>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="grid lg:grid-cols-12 gap-6">
    <div class="desa-panel <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|perangkat_desa')): ?> lg:col-span-8 <?php else: ?> lg:col-span-12 <?php endif; ?> bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-heading font-bold text-base text-slate-900">Peta Interaktif Desa Yeh Kuning</h2>
                <p class="text-xs text-slate-500">Klik pada peta untuk mengambil koordinat Latitude & Longitude secara otomatis.</p>
            </div>
            <span class="text-xs font-semibold bg-brand-50 text-brand-700 px-3 py-1 rounded-full"><?php echo e($lokasis->count()); ?> Titik Lokasi</span>
        </div>
        <div id="fullGisMap" class="h-[480px] rounded-2xl border border-slate-200 z-10"></div>
    </div>

    <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|perangkat_desa')): ?>
    <div class="desa-panel lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm space-y-4">
        <h3 class="font-heading font-bold text-base text-slate-900">Tambah Titik Lokasi GIS</h3>
        <form method="POST" action="<?php echo e(route('gis.store')); ?>" class="space-y-3.5">
            <?php echo csrf_field(); ?>
            <div>
                <label for="gis-index-nama_lokasi" class="block text-xs font-semibold text-slate-700 mb-1">Nama Lokasi *</label>
                <input id="gis-index-nama_lokasi" type="text" name="nama_lokasi" required placeholder="Contoh: Balai Banjar Taman" class="block w-full rounded-xl border-slate-200 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label for="gis-index-kategori" class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                    <select id="gis-index-kategori" name="kategori" class="block w-full rounded-xl border-slate-200 text-xs">
                        <?php $__currentLoopData = config('simanda.kategori_gis'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($k); ?>"><?php echo e($v['label']); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label for="gis-index-banjar" class="block text-xs font-semibold text-slate-700 mb-1">Banjar</label>
                    <select id="gis-index-banjar" name="banjar" class="block w-full rounded-xl border-slate-200 text-xs">
                        <?php $__currentLoopData = config('simanda.banjar_list'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($b); ?>"><?php echo e($b); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Latitude *</label>
                    <input type="text" id="gisLat" name="latitude" required value="-8.3947220" class="block w-full rounded-xl border-slate-200 text-xs tabular-nums">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Longitude *</label>
                    <input type="text" id="gisLng" name="longitude" required value="114.6575000" class="block w-full rounded-xl border-slate-200 text-xs tabular-nums">
                </div>
            </div>
            <div>
                <label for="gis-index-deskripsi" class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi</label>
                <textarea id="gis-index-deskripsi" name="deskripsi" rows="2" class="block w-full rounded-xl border-slate-200 text-xs"></textarea>
            </div>
            <button type="submit" class="w-full rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-xs font-semibold py-2.5">Simpan Titik GIS</button>
        </form>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const map = L.map('fullGisMap').setView([-8.394722, 114.657500], 15);
    addDesaMapLayer(map, <?php echo json_encode($lokasis, 15, 512) ?>);
    map.on('click', (e) => {
        const latInput = document.getElementById('gisLat');
        const lngInput = document.getElementById('gisLng');
        if (latInput && lngInput) {
            latInput.value = e.latlng.lat.toFixed(7);
            lngInput.value = e.latlng.lng.toFixed(7);
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\gis\index.blade.php ENDPATH**/ ?>