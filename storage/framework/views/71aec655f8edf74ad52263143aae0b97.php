<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['src', 'fallback']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['src', 'fallback']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>
<?php
    $bundled = 'https://thumb.wikimedia.org/wikipedia/commons/thumb/8/83/Lambang_Kab_Jembrana.png/1280px-Lambang_Kab_Jembrana.png';
?>
<img src="<?php echo e($src === $bundled ? asset('images/lambang-jembrana.webp') : $src); ?>"
     onerror="this.onerror=null;this.src='<?php echo e($fallback); ?>';" <?php echo e($attributes); ?>>
<?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\components\desa-logo.blade.php ENDPATH**/ ?>