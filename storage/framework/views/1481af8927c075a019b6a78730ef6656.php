<?php
    $logoUrl = $profilDesa?->logo_path ?: config('simanda.logo_url');
    $logoFallback = asset(config('simanda.logo_fallback'));
    $alamatKantor = $profilDesa?->alamat_kantor ?: 'Jl. Raya Yeh Kuning, Kec. Jembrana, Kab. Jembrana, Bali 82118';
    $teleponDesa = $profilDesa?->telepon ?: config('simanda.developer_phone', '+6281995032165');
    $emailDesa = $profilDesa?->email ?: 'pemdes@yehkuning-jembrana.desa.id';
    $kodePos = $profilDesa?->kode_pos ?: config('simanda.kode_pos', '82118');
    $kodeDesa = $profilDesa?->kode_desa ?: config('simanda.kode_kemendagri', '51.01.05.2008');
    $lat = $profilDesa?->latitude ?: -8.394722;
    $lng = $profilDesa?->longitude ?: 114.657500;
    $waClean = preg_replace('/[^0-9]/', '', $teleponDesa);
?>

<footer class="relative mt-20 text-slate-300 overflow-hidden bg-gradient-to-br from-[#062627] via-[#0B3B3C] to-[#0F172A]">
    
    <div class="w-full overflow-hidden leading-none text-[#FCFBF8] -mt-px pointer-events-none select-none" aria-hidden="true">
        <svg class="relative block w-full h-10 sm:h-14" viewBox="0 0 1440 74" preserveAspectRatio="none">
            <path d="M0,0 L1440,0 L1440,26 C1220,76 960,72 720,38 C480,4 220,16 0,58 Z" fill="currentColor"></path>
        </svg>
    </div>

    
    <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-teal-400/15 blur-3xl animate-pulse-soft" aria-hidden="true"></div>
    <div class="pointer-events-none absolute bottom-10 -right-20 w-96 h-96 rounded-full bg-amber-400/10 blur-3xl animate-pulse-soft" aria-hidden="true"></div>
    <div class="pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 w-[28rem] h-40 rounded-full bg-cyan-500/10 blur-3xl" aria-hidden="true"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-12">
        
        <div data-aos="fade-up" class="mb-14 rounded-3xl p-6 sm:p-8 border border-white/15 bg-gradient-to-r from-teal-800/70 via-emerald-800/60 to-cyan-800/65 backdrop-blur-xl shadow-2xl flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
            <div class="max-w-2xl space-y-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-400/15 text-amber-200 border border-amber-300/30 px-3 py-1 text-[11px] font-bold tracking-wide">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5" aria-hidden="true"></i> Layanan Publik Digital 24/7
                </span>
                <h2 class="font-heading text-xl sm:text-2xl font-extrabold text-white leading-snug">
                    Ada Keluhan Lingkungan atau Aspirasi Pembangunan Desa?
                </h2>
                <p class="text-xs sm:text-sm text-teal-100/85 leading-relaxed">
                    Warga Desa Yeh Kuning dapat menyampaikan laporan langsung ke Perangkat Desa cukup dengan 16 digit NIK tanpa kata sandi dan memantau progresnya secara transparan.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="btn-accent btn-shine px-6 py-3.5 rounded-2xl text-sm">
                        <i data-lucide="layout-dashboard" class="w-4 h-4" aria-hidden="true"></i> Buka Dashboard
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('login.warga')); ?>" class="btn-accent btn-shine px-6 py-3.5 rounded-2xl text-sm">
                        <i data-lucide="id-card" class="w-4 h-4" aria-hidden="true"></i> Lapor Aduan (NIK)
                    </a>
                    <a href="<?php echo e(route('login')); ?>" class="inline-flex items-center gap-2 rounded-2xl bg-white/10 hover:bg-white/20 text-white border border-white/20 px-5 py-3.5 text-sm font-semibold transition-all duration-200">
                        <i data-lucide="shield-check" class="w-4 h-4 text-teal-200" aria-hidden="true"></i> Login Staf
                    </a>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-white/10">
            
            <div class="lg:col-span-4 space-y-4">
                <a href="<?php echo e(route('landing')); ?>" class="inline-flex items-center gap-3.5 group">
                    <div class="desa-panel w-12 h-12 rounded-2xl bg-white/95 p-1.5 shadow-lg ring-2 ring-teal-400/30 group-hover:scale-105 transition-transform">
                        <?php if (isset($component)) { $__componentOriginala750f240ea9c715d75fc02fc150689ed = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala750f240ea9c715d75fc02fc150689ed = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.desa-logo','data' => ['src' => $logoUrl,'fallback' => $logoFallback,'alt' => 'Logo Kabupaten Jembrana','class' => 'w-full h-full object-contain']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('desa-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['src' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($logoUrl),'fallback' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($logoFallback),'alt' => 'Logo Kabupaten Jembrana','class' => 'w-full h-full object-contain']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala750f240ea9c715d75fc02fc150689ed)): ?>
<?php $attributes = $__attributesOriginala750f240ea9c715d75fc02fc150689ed; ?>
<?php unset($__attributesOriginala750f240ea9c715d75fc02fc150689ed); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala750f240ea9c715d75fc02fc150689ed)): ?>
<?php $component = $__componentOriginala750f240ea9c715d75fc02fc150689ed; ?>
<?php unset($__componentOriginala750f240ea9c715d75fc02fc150689ed); ?>
<?php endif; ?>
                    </div>
                    <div>
                        <div class="font-heading font-extrabold text-lg text-white tracking-tight leading-tight">Pemerintah Desa Yeh Kuning</div>
                        <div class="text-xs font-medium text-teal-300">Kec. Jembrana • Kab. Jembrana, Bali</div>
                    </div>
                </a>
                <p class="text-xs sm:text-sm text-slate-300/90 leading-relaxed">
                    <?php echo e(\Illuminate\Support\Str::limit($profilDesa?->visi ?? 'Mewujudkan Desa Yeh Kuning yang Maju, Mandiri, Transparan, dan Berkelanjutan Berlandaskan Tri Hita Karana.', 155)); ?>

                </p>
                <div class="flex flex-wrap gap-2 pt-1">
                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-white/5 border border-white/10 px-3 py-1.5 text-[11px] text-teal-100">
                        <i data-lucide="hash" class="w-3.5 h-3.5 text-amber-300" aria-hidden="true"></i> Kode Desa: <?php echo e($kodeDesa); ?>

                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-xl bg-white/5 border border-white/10 px-3 py-1.5 text-[11px] text-teal-100">
                        <i data-lucide="mail-open" class="w-3.5 h-3.5 text-cyan-300" aria-hidden="true"></i> Kode Pos: <?php echo e($kodePos); ?>

                    </span>
                </div>
            </div>

            
            <div class="lg:col-span-2 space-y-4">
                <h3 class="font-heading text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-gradient-to-r from-emerald-400 to-cyan-400"></span>
                    Portal Desa
                </h3>
                <ul class="space-y-2.5 text-sm">
                    <?php $__currentLoopData = [
                        ['href' => route('landing').'#berita', 'label' => 'Berita Terkini'],
                        ['href' => route('landing').'#alur-layanan', 'label' => 'Alur Aduan Warga'],
                        ['href' => route('landing').'#galeri', 'label' => 'Galeri Potensi'],
                        ['href' => route('landing').'#pengumuman', 'label' => 'Pengumuman Resmi'],
                        ['href' => route('landing').'#agenda', 'label' => 'Agenda Kegiatan'],
                        ['href' => route('landing').'#peta', 'label' => 'Peta GIS Wilayah'],
                    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li>
                            <a href="<?php echo e($link['href']); ?>" class="group inline-flex items-center gap-2 text-slate-300 hover:text-amber-300 transition-colors">
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-teal-400 group-hover:translate-x-0.5 transition-transform" aria-hidden="true"></i>
                                <span><?php echo e($link['label']); ?></span>
                            </a>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>

            
            <div class="lg:col-span-3 space-y-4">
                <h3 class="font-heading text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-gradient-to-r from-amber-400 to-orange-500"></span>
                    Layanan & Jam Kerja
                </h3>
                <ul class="space-y-2.5 text-sm">
                    <li>
                        <a href="<?php echo e(route('login.warga')); ?>" class="inline-flex items-center gap-2 text-slate-300 hover:text-amber-300 transition-colors">
                            <i data-lucide="message-square-warning" class="w-4 h-4 text-amber-400" aria-hidden="true"></i> Portal Aduan Warga (NIK)
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('login')); ?>" class="inline-flex items-center gap-2 text-slate-300 hover:text-amber-300 transition-colors">
                            <i data-lucide="shield" class="w-4 h-4 text-cyan-400" aria-hidden="true"></i> Panel Admin & Perangkat Desa
                        </a>
                    </li>
                </ul>

                <div class="rounded-2xl bg-white/5 border border-white/10 p-4 space-y-2 text-xs">
                    <div class="flex items-center gap-2 font-semibold text-white">
                        <i data-lucide="clock" class="w-4 h-4 text-emerald-400" aria-hidden="true"></i> Jam Pelayanan Kantor Perbekel
                    </div>
                    <div class="flex justify-between text-slate-300">
                        <span>Senin – Kamis</span>
                        <span class="font-semibold text-teal-200 tabular-nums">08.00 – 15.00 WITA</span>
                    </div>
                    <div class="flex justify-between text-slate-300">
                        <span>Jumat</span>
                        <span class="font-semibold text-teal-200 tabular-nums">08.00 – 12.00 WITA</span>
                    </div>
                    <div class="pt-1.5 border-t border-white/10 flex items-center gap-1.5 text-[11px] text-emerald-300">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                        <span>Portal SiMANDA Online 24 Jam</span>
                    </div>
                </div>
            </div>

            
            <div class="lg:col-span-3 space-y-4">
                <h3 class="font-heading text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-gradient-to-r from-cyan-400 to-teal-300"></span>
                    Kontak Kantor Desa
                </h3>
                <div class="space-y-3 text-xs sm:text-sm text-slate-300">
                    <div class="flex items-start gap-2.5">
                        <i data-lucide="map-pin" class="w-4 h-4 text-amber-400 shrink-0 mt-0.5" aria-hidden="true"></i>
                        <span class="leading-relaxed"><?php echo e($alamatKantor); ?></span>
                    </div>
                    <a href="https://wa.me/<?php echo e($waClean); ?>" target="_blank" rel="noopener" class="flex items-center gap-2.5 hover:text-emerald-300 transition-colors">
                        <i data-lucide="phone-call" class="w-4 h-4 text-emerald-400 shrink-0" aria-hidden="true"></i>
                        <span class="tabular-nums"><?php echo e($teleponDesa); ?></span>
                    </a>
                    <a href="mailto:<?php echo e($emailDesa); ?>" class="flex items-center gap-2.5 hover:text-cyan-300 transition-colors break-all">
                        <i data-lucide="mail" class="w-4 h-4 text-cyan-400 shrink-0" aria-hidden="true"></i>
                        <span><?php echo e($emailDesa); ?></span>
                    </a>
                </div>
                <a href="https://www.google.com/maps?q=<?php echo e($lat); ?>,<?php echo e($lng); ?>" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 rounded-xl bg-white/10 hover:bg-gradient-to-r hover:from-teal-600 hover:to-cyan-600 border border-white/15 px-4 py-2.5 text-xs font-semibold text-white transition-all duration-300">
                    <i data-lucide="navigation" class="w-3.5 h-3.5" aria-hidden="true"></i> Petunjuk Arah Google Maps
                </a>
            </div>
        </div>

        
        <div class="pt-7 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
            <p class="text-center sm:text-left">
                &copy; <?php echo e(date('Y')); ?> <strong class="text-white font-semibold">Pemerintah Desa Yeh Kuning</strong>, Kec. Jembrana, Kab. Jembrana, Bali. Hak cipta dilindungi.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <span>
                    SiMANDA powered by <strong class="text-gradient-sunrise font-bold"><?php echo e(config('simanda.developer', 'Karanita Tech')); ?></strong>
                </span>
                <span class="text-slate-600">•</span>
                <a href="https://wa.me/<?php echo e(preg_replace('/[^0-9]/', '', config('simanda.developer_phone', '+6281995032165'))); ?>" target="_blank" rel="noopener" class="hover:text-amber-300 transition-colors tabular-nums">
                    WA Support: <?php echo e(config('simanda.developer_phone', '+6281995032165')); ?>

                </a>
            </div>
        </div>
    </div>
</footer>
<?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views/components/footer.blade.php ENDPATH**/ ?>