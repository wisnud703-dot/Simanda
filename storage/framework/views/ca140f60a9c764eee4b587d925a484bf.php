<div class="grid sm:grid-cols-2 gap-4">
    <div>
        <label for="penduduk-_form-nik" class="block text-xs font-semibold text-slate-700 mb-1">NIK (16 Digit) *</label>
        <input id="penduduk-_form-nik" type="text" name="nik" maxlength="16" value="<?php echo e(old('nik', $penduduk->nik ?? '')); ?>" required class="block w-full rounded-xl border-slate-200 text-sm tabular-nums">
    </div>
    <div>
        <label for="penduduk-_form-no_kk" class="block text-xs font-semibold text-slate-700 mb-1">No. Kartu Keluarga (16 Digit) *</label>
        <input id="penduduk-_form-no_kk" type="text" name="no_kk" maxlength="16" value="<?php echo e(old('no_kk', $penduduk->no_kk ?? '')); ?>" required class="block w-full rounded-xl border-slate-200 text-sm tabular-nums">
    </div>
    <div class="sm:col-span-2">
        <label for="penduduk-_form-nama_lengkap" class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
        <input id="penduduk-_form-nama_lengkap" type="text" name="nama_lengkap" value="<?php echo e(old('nama_lengkap', $penduduk->nama_lengkap ?? '')); ?>" required class="block w-full rounded-xl border-slate-200 text-sm">
    </div>
    <div>
        <label for="penduduk-_form-tempat_lahir" class="block text-xs font-semibold text-slate-700 mb-1">Tempat Lahir *</label>
        <input id="penduduk-_form-tempat_lahir" type="text" name="tempat_lahir" value="<?php echo e(old('tempat_lahir', $penduduk->tempat_lahir ?? 'Jembrana')); ?>" required class="block w-full rounded-xl border-slate-200 text-sm">
    </div>
    <div>
        <label for="penduduk-_form-tanggal_lahir" class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Lahir *</label>
        <input id="penduduk-_form-tanggal_lahir" type="date" name="tanggal_lahir" value="<?php echo e(old('tanggal_lahir', optional($penduduk->tanggal_lahir ?? null)->format('Y-m-d'))); ?>" required class="block w-full rounded-xl border-slate-200 text-sm">
    </div>
    <div>
        <label for="penduduk-_form-jenis_kelamin" class="block text-xs font-semibold text-slate-700 mb-1">Jenis Kelamin *</label>
        <select id="penduduk-_form-jenis_kelamin" name="jenis_kelamin" required class="block w-full rounded-xl border-slate-200 text-sm">
            <option value="L" <?php if(old('jenis_kelamin', $penduduk->jenis_kelamin ?? '') === 'L'): echo 'selected'; endif; ?>>Laki-laki</option>
            <option value="P" <?php if(old('jenis_kelamin', $penduduk->jenis_kelamin ?? '') === 'P'): echo 'selected'; endif; ?>>Perempuan</option>
        </select>
    </div>
    <div>
        <label for="penduduk-_form-banjar" class="block text-xs font-semibold text-slate-700 mb-1">Banjar Dinas *</label>
        <select id="penduduk-_form-banjar" name="banjar" required class="block w-full rounded-xl border-slate-200 text-sm">
            <?php $__currentLoopData = config('simanda.banjar_list'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($b); ?>" <?php if(old('banjar', $penduduk->banjar ?? '') === $b): echo 'selected'; endif; ?>><?php echo e($b); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="sm:col-span-2">
        <label for="penduduk-_form-alamat" class="block text-xs font-semibold text-slate-700 mb-1">Alamat Lengkap *</label>
        <input id="penduduk-_form-alamat" type="text" name="alamat" value="<?php echo e(old('alamat', $penduduk->alamat ?? '')); ?>" required class="block w-full rounded-xl border-slate-200 text-sm">
    </div>
    <div>
        <label for="penduduk-_form-agama" class="block text-xs font-semibold text-slate-700 mb-1">Agama</label>
        <select id="penduduk-_form-agama" name="agama" class="block w-full rounded-xl border-slate-200 text-sm">
            <?php $__currentLoopData = config('simanda.agama_list'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($ag); ?>" <?php if(old('agama', $penduduk->agama ?? 'Hindu') === $ag): echo 'selected'; endif; ?>><?php echo e($ag); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div>
        <label for="penduduk-_form-pendidikan" class="block text-xs font-semibold text-slate-700 mb-1">Pendidikan Terakhir</label>
        <select id="penduduk-_form-pendidikan" name="pendidikan" class="block w-full rounded-xl border-slate-200 text-sm">
            <?php $__currentLoopData = config('simanda.pendidikan_list'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($pd); ?>" <?php if(old('pendidikan', $penduduk->pendidikan ?? '') === $pd): echo 'selected'; endif; ?>><?php echo e($pd); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div>
        <label for="penduduk-_form-pekerjaan" class="block text-xs font-semibold text-slate-700 mb-1">Pekerjaan</label>
        <input id="penduduk-_form-pekerjaan" type="text" name="pekerjaan" value="<?php echo e(old('pekerjaan', $penduduk->pekerjaan ?? '')); ?>" class="block w-full rounded-xl border-slate-200 text-sm">
    </div>
    <div>
        <label for="penduduk-_form-status_perkawinan" class="block text-xs font-semibold text-slate-700 mb-1">Status Perkawinan</label>
        <select id="penduduk-_form-status_perkawinan" name="status_perkawinan" class="block w-full rounded-xl border-slate-200 text-sm">
            <?php $__currentLoopData = config('simanda.status_perkawinan_list'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($sp); ?>" <?php if(old('status_perkawinan', $penduduk->status_perkawinan ?? 'Belum Kawin') === $sp): echo 'selected'; endif; ?>><?php echo e($sp); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div>
        <label for="penduduk-_form-status_penduduk" class="block text-xs font-semibold text-slate-700 mb-1">Status Penduduk</label>
        <select id="penduduk-_form-status_penduduk" name="status_penduduk" class="block w-full rounded-xl border-slate-200 text-sm">
            <?php $__currentLoopData = ['tetap', 'pendatang', 'pindah', 'meninggal']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($st); ?>" <?php if(old('status_penduduk', $penduduk->status_penduduk ?? 'tetap') === $st): echo 'selected'; endif; ?>><?php echo e(ucfirst($st)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div>
        <label for="penduduk-_form-no_hp" class="block text-xs font-semibold text-slate-700 mb-1">No. HP / WhatsApp</label>
        <input id="penduduk-_form-no_hp" type="text" name="no_hp" value="<?php echo e(old('no_hp', $penduduk->no_hp ?? '')); ?>" placeholder="08..." class="block w-full rounded-xl border-slate-200 text-sm">
    </div>
</div>
<?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\penduduk\_form.blade.php ENDPATH**/ ?>