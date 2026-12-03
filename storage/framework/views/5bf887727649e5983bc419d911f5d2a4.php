<?php
    $toastType = session('success') ? 'success' : (session('error') ? 'error' : (session('warning') ? 'warning' : (session('info') ? 'info' : null)));
    $toastMessage = session('success') ?? session('error') ?? session('warning') ?? session('info');
    $styles = [
        'success' => 'bg-emerald-50 border-emerald-200 text-emerald-900',
        'error' => 'bg-rose-50 border-rose-200 text-rose-900',
        'warning' => 'bg-amber-50 border-amber-200 text-amber-900',
        'info' => 'bg-teal-50 border-teal-200 text-teal-900',
    ];
    $icons = [
        'success' => 'check-circle-2',
        'error' => 'alert-octagon',
        'warning' => 'alert-triangle',
        'info' => 'info',
    ];
?>

<?php if($toastType): ?>
    <div x-data="{ show: true }"
         role="status" x-show="show"
         x-init="setTimeout(() => show = false, 5500)"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed top-5 right-5 z-[100] max-w-md w-[calc(100%-2.5rem)] rounded-2xl border p-4 shadow-lg flex items-start gap-3 <?php echo e($styles[$toastType]); ?>">
        <i data-lucide="<?php echo e($icons[$toastType]); ?>" class="w-5 h-5 shrink-0 mt-0.5"></i>
        <p class="text-sm font-medium flex-1 leading-relaxed"><?php echo e($toastMessage); ?></p>
        <button aria-label="Tutup pemberitahuan" @click="show = false" class="p-1 rounded-lg opacity-60 hover:opacity-100">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>
<?php endif; ?>
<?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\components\toast.blade.php ENDPATH**/ ?>