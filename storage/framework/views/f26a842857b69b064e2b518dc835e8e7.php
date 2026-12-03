<?php $__env->startSection('title', 'Manajemen Akun & Generator Akun Warga'); ?>
<?php $__env->startSection('page-title', 'Manajemen Akun & Generator Akun Warga'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6" x-data="{ tab: 'warga' }">
    
    <?php if(session('generated_credential')): ?>
        <?php $cred = session('generated_credential'); ?>
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-5 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2 text-emerald-800 font-heading font-bold text-sm">
                        <i data-lucide="key-round" class="w-4 h-4"></i> Kredensial Akun Siap Diserahkan ke Warga
                    </div>
                    <p class="text-xs text-emerald-700">Catat atau kirimkan kredensial ini kepada warga. Saat login pertama kali, warga wajib mengganti password.</p>
                    <div class="mt-2 flex flex-wrap gap-3 text-xs font-mono bg-white/90 px-4 py-2.5 rounded-xl border border-emerald-200">
                        <span><strong>Nama:</strong> <?php echo e($cred['nama']); ?></span>
                        <span><strong>NIK/Login:</strong> <?php echo e($cred['nik']); ?></span>
                        <span class="text-emerald-800"><strong>Password Awal:</strong> <?php echo e($cred['password']); ?></span>
                    </div>
                </div>
                <?php if(!empty($cred['no_hp'])): ?>
                    <?php
                        $waNum = preg_replace('/^0/', '62', preg_replace('/\D/', '', $cred['no_hp']));
                        $waText = urlencode("Om Swastyastu {$cred['nama']}, akun SiMANDA Desa Batuagung Anda telah aktif.\n\nLogin: ".route('login')."\nNIK: {$cred['nik']}\nPassword Awal: {$cred['password']}\n\nSilakan ganti password saat login pertama.");
                    ?>
                    <a href="https://wa.me/<?php echo e($waNum); ?>?text=<?php echo e($waText); ?>" target="_blank"
                       class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-4 py-2.5 shrink-0 transition-all">
                        <i data-lucide="send" class="w-4 h-4"></i> Kirim via WhatsApp
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    
    <div class="grid lg:grid-cols-12 gap-6">
        <div class="desa-panel lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
            <div class="flex items-center gap-2 mb-4 border-b border-slate-100 pb-3">
                <button @click="tab = 'warga'" :class="tab === 'warga' ? 'bg-brand-700 text-white' : 'bg-slate-100 text-slate-600'" class="px-3.5 py-2 rounded-xl text-xs font-semibold transition-all">
                    Generate Akun Warga
                </button>
                <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin')): ?>
                <button @click="tab = 'staff'" :class="tab === 'staff' ? 'bg-brand-700 text-white' : 'bg-slate-100 text-slate-600'" class="px-3.5 py-2 rounded-xl text-xs font-semibold transition-all">
                    Tambah Perangkat / Kades
                </button>
                <?php endif; ?>
            </div>

            
            <form x-show="tab === 'warga'" method="POST" action="<?php echo e(route('admin.users.store-warga')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>
                <p class="text-xs text-slate-500">Pilih warga dari Master Data Kependudukan yang belum memiliki akun. Password awal akan digenerate otomatis bila dikosongkan.</p>
                <div>
                    <label for="users-index-penduduk_id" class="block text-xs font-semibold text-slate-700 mb-1">Pilih Data Penduduk (NIK)</label>
                    <select id="users-index-penduduk_id" name="penduduk_id" required class="block w-full rounded-xl border-slate-200 text-sm focus:border-brand-600 focus:ring-brand-500/20">
                        <option value="">-- Pilih Penduduk --</option>
                        <?php $__currentLoopData = $pendudukBelumPunyaAkun; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($p->id); ?>"><?php echo e($p->nik); ?> — <?php echo e($p->nama_lengkap); ?> (<?php echo e($p->banjar); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label for="users-index-4391-email" class="block text-xs font-semibold text-slate-700 mb-1">Email Warga (Opsional)</label>
                    <input id="users-index-4391-email" type="email" name="email" placeholder="warga@email.com (boleh kosong)" class="block w-full rounded-xl border-slate-200 text-sm focus:border-brand-600">
                </div>
                <div>
                    <label for="users-index-initial_password" class="block text-xs font-semibold text-slate-700 mb-1">Password Awal Kustom (Opsional)</label>
                    <input id="users-index-initial_password" type="text" name="initial_password" placeholder="Kosongkan untuk auto-generate aman" class="block w-full rounded-xl border-slate-200 text-sm focus:border-brand-600">
                </div>
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold py-2.5 px-4 transition-all">
                    <i data-lucide="user-plus" class="w-4 h-4"></i> Buat Akun Warga
                </button>
            </form>

            
            <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin')): ?>
            <form x-show="tab === 'staff'" x-cloak method="POST" action="<?php echo e(route('admin.users.store-staff')); ?>" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label for="users-index-name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                    <input id="users-index-name" type="text" name="name" required class="block w-full rounded-xl border-slate-200 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="users-index-5988-email" class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                        <input id="users-index-5988-email" type="email" name="email" required class="block w-full rounded-xl border-slate-200 text-sm">
                    </div>
                    <div>
                        <label for="users-index-6266-role" class="block text-xs font-semibold text-slate-700 mb-1">Role</label>
                        <select id="users-index-6266-role" name="role" required class="block w-full rounded-xl border-slate-200 text-sm">
                            <option value="perangkat_desa">Perangkat Desa</option>
                            <option value="kepala_desa">Kepala Desa</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="users-index-jabatan" class="block text-xs font-semibold text-slate-700 mb-1">Jabatan</label>
                        <input id="users-index-jabatan" type="text" name="jabatan" required placeholder="Kaur Keuangan / Kasi" class="block w-full rounded-xl border-slate-200 text-sm">
                    </div>
                    <div>
                        <label for="users-index-password" class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                        <input id="users-index-password" type="password" name="password" required class="block w-full rounded-xl border-slate-200 text-sm">
                    </div>
                </div>
                <button type="submit" class="w-full rounded-xl bg-accent-600 hover:bg-accent-700 text-white text-sm font-semibold py-2.5 px-4 transition-all">
                    Simpan Akun Perangkat
                </button>
            </form>
            <?php endif; ?>
        </div>

        
        <div class="desa-panel lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row gap-3 justify-between">
                <h2 class="font-heading font-bold text-base text-slate-900">Daftar Pengguna Aktif</h2>
                <form method="GET" class="flex gap-2">
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari nama / NIK..." class="rounded-xl border-slate-200 text-xs py-2 px-3">
                    <select name="role" onchange="this.form.submit()" class="rounded-xl border-slate-200 text-xs py-2">
                        <option value="">Semua Role</option>
                        <option value="admin" <?php if(request('role') === 'admin'): echo 'selected'; endif; ?>>Admin</option>
                        <option value="perangkat_desa" <?php if(request('role') === 'perangkat_desa'): echo 'selected'; endif; ?>>Perangkat</option>
                        <option value="kepala_desa" <?php if(request('role') === 'kepala_desa'): echo 'selected'; endif; ?>>Kepala Desa</option>
                        <option value="warga" <?php if(request('role') === 'warga'): echo 'selected'; endif; ?>>Warga</option>
                    </select>
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200/80">
                        <tr>
                            <th class="px-5 py-3">Pengguna</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-slate-900"><?php echo e($u->name); ?></p>
                                    <p class="text-xs text-slate-500 tabular-nums"><?php echo e($u->nik ?? $u->email); ?></p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="rounded-full bg-brand-50 text-brand-800 px-2.5 py-0.5 text-xs font-semibold"><?php echo e($u->role_label); ?></span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <?php if($u->is_active): ?>
                                        <span class="text-xs font-semibold text-emerald-700">Aktif</span>
                                    <?php else: ?>
                                        <span class="text-xs font-semibold text-rose-600">Nonaktif</span>
                                    <?php endif; ?>
                                    <?php if($u->must_change_password): ?>
                                        <span class="block text-[10px] text-amber-600 font-medium">Wajib ganti password</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3.5 text-right space-x-1 whitespace-nowrap">
                                    <form method="POST" action="<?php echo e(route('admin.users.reset-password', $u)); ?>" class="inline">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="text-xs font-semibold text-amber-700 hover:bg-amber-50 px-2.5 py-1.5 rounded-lg" title="Reset Password">Reset</button>
                                    </form>
                                    <form method="POST" action="<?php echo e(route('admin.users.toggle', $u)); ?>" class="inline">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="text-xs font-semibold text-slate-600 hover:bg-slate-100 px-2.5 py-1.5 rounded-lg">
                                            <?php echo e($u->is_active ? 'Nonaktifkan' : 'Aktifkan'); ?>

                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100"><?php echo e($users->links()); ?></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\admin\users\index.blade.php ENDPATH**/ ?>