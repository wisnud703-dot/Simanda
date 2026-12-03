<?php if($errors->any()): ?>
    <section role="alert" class="validation-errors">
        <h2>Periksa kembali isian Anda</h2>
        <ul>
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($message); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </section>
<?php endif; ?>
<?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\components\validation-errors.blade.php ENDPATH**/ ?>