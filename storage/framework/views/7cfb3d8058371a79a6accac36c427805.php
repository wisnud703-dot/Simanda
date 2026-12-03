<?php $__env->startSection('title', 'SiMANDA — Portal Resmi Desa Yeh Kuning, Jembrana - Bali'); ?>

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
<?php
    $logoUrl = $profilDesa?->logo_path ?: config('simanda.logo_url');
    $logoFallback = asset(config('simanda.logo_fallback'));
?>


<header data-public-nav x-data="{ mobileOpen: false, scrolled: false }"
        @scroll.window="scrolled = window.scrollY > 24"
        :class="scrolled ? 'bg-white/90 shadow-md shadow-teal-950/5 border-teal-900/10' : 'bg-white/75 border-white/60'"
        class="sticky top-0 z-40 backdrop-blur-xl border-b transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-[72px] flex items-center justify-between gap-4">
        <a href="<?php echo e(route('landing')); ?>" class="flex items-center gap-3 group">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-50 to-coastal-50 p-1 ring-1 ring-brand-200/70 shadow-sm group-hover:scale-105 transition-transform">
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
                <div class="font-heading font-extrabold text-base text-slate-900 leading-tight tracking-tight">Desa Yeh Kuning</div>
                <div class="text-[11px] font-semibold text-gradient-brand">Kec. Jembrana • Kab. Jembrana, Bali</div>
            </div>
        </a>

        <nav class="hidden lg:flex items-center gap-1.5 text-sm font-medium text-slate-600">
            <?php $__currentLoopData = [
                ['href' => '#alur-layanan', 'label' => 'Layanan'],
                ['href' => '#berita', 'label' => 'Berita'],
                ['href' => '#galeri', 'label' => 'Galeri'],
                ['href' => '#pengumuman', 'label' => 'Pengumuman'],
                ['href' => '#agenda', 'label' => 'Agenda'],
                ['href' => '#peta', 'label' => 'Peta GIS'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nav): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e($nav['href']); ?>" class="px-3.5 py-2 rounded-xl hover:bg-gradient-to-r hover:from-brand-50 hover:to-coastal-50 hover:text-brand-800 transition-all duration-200">
                    <?php echo e($nav['label']); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>

        <div class="flex items-center gap-2">
            <?php if (isset($component)) { $__componentOriginal4c9b1e33e47ca4e88aa729e1c009542a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4c9b1e33e47ca4e88aa729e1c009542a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.theme-switch','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('theme-switch'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4c9b1e33e47ca4e88aa729e1c009542a)): ?>
<?php $attributes = $__attributesOriginal4c9b1e33e47ca4e88aa729e1c009542a; ?>
<?php unset($__attributesOriginal4c9b1e33e47ca4e88aa729e1c009542a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4c9b1e33e47ca4e88aa729e1c009542a)): ?>
<?php $component = $__componentOriginal4c9b1e33e47ca4e88aa729e1c009542a; ?>
<?php unset($__componentOriginal4c9b1e33e47ca4e88aa729e1c009542a); ?>
<?php endif; ?>
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(route('dashboard')); ?>" class="btn-primary btn-shine text-xs sm:text-sm px-4 py-2.5">
                    <i data-lucide="layout-dashboard" class="w-4 h-4" aria-hidden="true"></i> Dashboard
                </a>
            <?php else: ?>
                <a href="<?php echo e(route('login.warga')); ?>" class="btn-accent btn-shine text-xs sm:text-sm px-3.5 sm:px-4 py-2.5">
                    <i data-lucide="message-square-warning" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Aduan Warga</span>
                </a>
                <a href="<?php echo e(route('login')); ?>" class="hidden sm:inline-flex items-center gap-1.5 rounded-xl border border-teal-900/10 bg-white/90 hover:bg-gradient-to-r hover:from-brand-50 hover:to-coastal-50 hover:border-brand-300 text-slate-700 hover:text-brand-900 text-xs sm:text-sm font-semibold px-3.5 py-2.5 transition-all">
                    <i data-lucide="shield" class="w-4 h-4 text-brand-700" aria-hidden="true"></i> Login Staf
                </a>
            <?php endif; ?>

            <button type="button"
                    @click="mobileOpen = !mobileOpen"
                    aria-label="Buka menu navigasi"
                    class="lg:hidden w-10 h-10 rounded-xl border border-slate-200/80 bg-white/80 text-slate-700 flex items-center justify-center hover:bg-brand-50 hover:text-brand-800 transition-colors">
                <i data-lucide="menu" class="w-5 h-5" x-show="!mobileOpen" aria-hidden="true"></i>
                <i data-lucide="x" class="w-5 h-5" x-show="mobileOpen" x-cloak aria-hidden="true"></i>
            </button>
        </div>
    </div>

    
    <div x-show="mobileOpen" x-collapse x-cloak class="lg:hidden border-t border-slate-200/70 bg-white/95 backdrop-blur-xl px-4 py-4 space-y-1.5 shadow-lg">
        <?php $__currentLoopData = [
            ['href' => '#alur-layanan', 'icon' => 'sparkles', 'label' => 'Alur Layanan Aduan'],
            ['href' => '#berita', 'icon' => 'newspaper', 'label' => 'Berita Desa'],
            ['href' => '#galeri', 'icon' => 'images', 'label' => 'Galeri Potensi'],
            ['href' => '#pengumuman', 'icon' => 'megaphone', 'label' => 'Pengumuman Resmi'],
            ['href' => '#agenda', 'icon' => 'calendar-days', 'label' => 'Agenda Kegiatan'],
            ['href' => '#peta', 'icon' => 'map-pin', 'label' => 'Peta GIS Wilayah'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e($m['href']); ?>" @click="mobileOpen = false" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 hover:bg-gradient-to-r hover:from-brand-50 hover:to-coastal-50 hover:text-brand-800">
                <i data-lucide="<?php echo e($m['icon']); ?>" class="w-4 h-4 text-brand-600" aria-hidden="true"></i>
                <span><?php echo e($m['label']); ?></span>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php if(auth()->guard()->guest()): ?>
            <div class="pt-3 mt-2 border-t border-slate-100 grid grid-cols-2 gap-2">
                <a href="<?php echo e(route('login.warga')); ?>" class="btn-accent text-xs py-2.5">Aduan (NIK)</a>
                <a href="<?php echo e(route('login')); ?>" class="btn-secondary text-xs py-2.5">Login Staf</a>
            </div>
        <?php endif; ?>
    </div>
</header>


<section class="relative overflow-hidden bg-[#062627] text-white">
    
    <img src="<?php echo e(asset('images/banner-desa-yeh-kuning.jpg')); ?>"
         alt="Banner Resmi Desa Yeh Kuning, Kecamatan Jembrana, Kabupaten Jembrana, Bali"
         class="absolute inset-0 w-full h-full object-cover object-center scale-[1.04] blur-[1.5px] opacity-80 select-none pointer-events-none">

    
    <div class="absolute inset-0 pointer-events-none"
         style="background: linear-gradient(125deg, rgba(6, 38, 39, 0.94) 0%, rgba(6, 78, 59, 0.84) 44%, rgba(4, 92, 74, 0.72) 76%, rgba(245, 158, 11, 0.28) 100%);"></div>
    <div class="absolute inset-0 pointer-events-none"
         style="background: radial-gradient(circle at 18% 20%, rgba(45, 212, 191, 0.24), transparent 45%), radial-gradient(circle at 88% 78%, rgba(251, 191, 36, 0.24), transparent 45%);"></div>

    
    <div class="pointer-events-none absolute -top-20 -left-16 w-72 h-72 rounded-full bg-teal-400/20 blur-3xl animate-float" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-24 right-10 w-80 h-80 rounded-full bg-amber-400/20 blur-3xl animate-float-delayed" aria-hidden="true"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-20 lg:pt-20 lg:pb-24 relative z-10 grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
        
        <div class="lg:col-span-7 space-y-6">
            <div data-gsap="hero-item" class="inline-flex items-center gap-2 rounded-full bg-white/10 backdrop-blur-md px-4 py-1.5 text-xs font-semibold text-amber-200 ring-1 ring-white/25 shadow-lg">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                <span>Portal Digital Resmi SiMANDA • Kode Pos <?php echo e($profilDesa?->kode_pos ?? '82118'); ?></span>
            </div>

            <h1 data-gsap="hero-item" class="font-heading text-4xl sm:text-5xl lg:text-[3.35rem] font-extrabold leading-[1.12] tracking-tight drop-shadow-sm">
                Selamat Datang di Portal Digital
                <span class="block mt-1 text-gradient-sunrise">Desa Yeh Kuning</span>
            </h1>

            <p data-gsap="hero-item" class="text-sm sm:text-base lg:text-lg text-teal-50/90 max-w-2xl leading-relaxed">
                <?php echo e($profilDesa?->visi ?? 'Mewujudkan Desa Yeh Kuning yang Maju, Mandiri, Transparan, dan Berkelanjutan Berlandaskan Tri Hita Karana.'); ?>

            </p>

            <div data-gsap="hero-item" class="flex flex-wrap items-center gap-3.5 pt-2">
                <a href="<?php echo e(route('login.warga')); ?>" class="btn-accent btn-shine rounded-2xl text-sm px-6 py-3.5">
                    <i data-lucide="id-card" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Lapor Aduan Cukup Pakai NIK</span>
                </a>
                <a href="#berita" class="inline-flex items-center gap-2 rounded-2xl bg-white/12 hover:bg-white/22 backdrop-blur-md text-white font-semibold text-sm px-5 py-3.5 ring-1 ring-white/30 transition-all duration-300 hover:-translate-y-0.5">
                    <i data-lucide="compass" class="w-4 h-4 text-amber-200" aria-hidden="true"></i>
                    <span>Jelajahi Portal Desa</span>
                </a>
            </div>

            
            <div data-gsap="hero-item" class="pt-2 flex flex-wrap items-center gap-x-6 gap-y-2 text-xs text-teal-100/85">
                <span class="inline-flex items-center gap-1.5"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-300" aria-hidden="true"></i> Tanpa Kata Sandi untuk Warga</span>
                <span class="inline-flex items-center gap-1.5"><i data-lucide="shield-check" class="w-4 h-4 text-cyan-300" aria-hidden="true"></i> Terintegrasi Data Banjar</span>
                <span class="inline-flex items-center gap-1.5"><i data-lucide="clock" class="w-4 h-4 text-amber-300" aria-hidden="true"></i> Transparan & Real-Time</span>
            </div>
        </div>

        
        <div data-gsap="hero-visual" class="lg:col-span-5 space-y-4">
            <div class="relative group rounded-[2rem] p-2 bg-gradient-to-br from-white/30 via-teal-300/20 to-amber-300/25 backdrop-blur-md shadow-2xl">
                <div class="rounded-[1.6rem] overflow-hidden relative bg-brand-950">
                    <img src="<?php echo e(asset('images/hero-yeh-kuning.png')); ?>"
                         alt="Panorama Pesisir & Alam Desa Yeh Kuning Jembrana Bali"
                         class="w-full h-56 sm:h-64 object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#062627]/90 via-transparent to-transparent"></div>
                    <div class="absolute bottom-4 left-4 right-4 flex items-end justify-between gap-3">
                        <div>
                            <span class="inline-flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider text-amber-300">
                                <i data-lucide="map-pin" class="w-3 h-3" aria-hidden="true"></i> Pesisir & Alam Jembrana
                            </span>
                            <p class="font-heading font-bold text-sm text-white">Harmoni Tradisi & Layanan Digital</p>
                        </div>
                        <a href="#peta" class="shrink-0 w-9 h-9 rounded-xl bg-white/20 hover:bg-amber-500 backdrop-blur-md text-white flex items-center justify-center transition-colors" aria-label="Lihat Peta Desa">
                            <i data-lucide="arrow-up-right" class="w-4 h-4" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>

            
            <div class="grid grid-cols-3 gap-3">
                <?php $__currentLoopData = [
                    ['label' => 'Penduduk', 'val' => $stats['total_penduduk'], 'icon' => 'users', 'accent' => 'from-emerald-400/25 to-teal-400/10'],
                    ['label' => 'Kepala Keluarga', 'val' => $stats['total_kk'], 'icon' => 'home', 'accent' => 'from-cyan-400/25 to-teal-400/10'],
                    ['label' => 'Banjar Dinas', 'val' => $stats['total_banjar'], 'icon' => 'map', 'accent' => 'from-amber-400/25 to-orange-400/10'],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="rounded-2xl bg-gradient-to-br <?php echo e($st['accent']); ?> backdrop-blur-xl p-3.5 ring-1 ring-white/25 shadow-lg text-center hover:-translate-y-1 transition-transform duration-300"
                         x-data="{ count: 0, target: <?php echo e((int) $st['val']); ?>, started: false, start() { if (this.started) return; this.started = true; let step = Math.max(1, Math.ceil(this.target / 24)); let t = setInterval(() => { this.count = Math.min(this.target, this.count + step); if (this.count >= this.target) clearInterval(t); }, 28); } }"
                         x-init="start()"
                         x-intersect.once="start()">
                        <div class="font-heading text-2xl sm:text-3xl font-extrabold tabular-nums text-gradient-sunrise" x-text="count.toLocaleString('id-ID')"><?php echo e($st['val']); ?></div>
                        <div class="text-[11px] text-teal-50/95 font-medium mt-0.5"><?php echo e($st['label']); ?></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>

    
    <div class="relative z-10 w-full overflow-hidden leading-none text-[#FCFBF8] -mb-px pointer-events-none select-none" aria-hidden="true">
        <svg class="relative block w-full h-8 sm:h-12" viewBox="0 0 1440 54" preserveAspectRatio="none">
            <path d="M0,12 C320,62 680,4 1040,34 C1240,50 1360,36 1440,22 L1440,54 L0,54 Z" fill="currentColor"></path>
        </svg>
    </div>
</section>


<section id="alur-layanan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-6">
    <div data-aos="fade-up" class="rounded-[2rem] p-6 sm:p-8 lg:p-10 bg-gradient-to-br from-white/95 via-brand-50/50 to-coastal-50/60 border border-teal-900/10 shadow-card">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-8">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-brand-100 to-coastal-100 text-brand-900 text-[11px] font-bold uppercase tracking-wider px-3.5 py-1">
                    <i data-lucide="zap" class="w-3.5 h-3.5 text-brand-700" aria-hidden="true"></i> Layanan Cepat Warga
                </span>
                <h2 class="font-heading text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
                    3 Langkah Mudah Sampaikan <span class="text-gradient-brand">Aduan Desa</span>
                </h2>
            </div>
            <a href="<?php echo e(route('login.warga')); ?>" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-brand-700 hover:text-coastal-600 transition-colors">
                Mulai Lapor Sekarang <i data-lucide="arrow-right" class="w-4 h-4" aria-hidden="true"></i>
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-5">
            <?php $__currentLoopData = [
                ['no' => '01', 'title' => 'Masuk Cukup Pakai NIK', 'desc' => 'Masukkan 16 digit NIK terdaftar Desa Yeh Kuning tanpa perlu mendaftar akun atau mengingat kata sandi.', 'icon' => 'id-card', 'grad' => 'from-teal-600 to-emerald-500'],
                ['no' => '02', 'title' => 'Kirim Laporan & Foto', 'desc' => 'Pilih kategori aduan (jalan, drainase, kebersihan pesisir, dsb.), isi kronologi singkat, dan lampirkan foto lokasi.', 'icon' => 'camera', 'grad' => 'from-cyan-600 to-teal-500'],
                ['no' => '03', 'title' => 'Pantau Tindak Lanjut', 'desc' => 'Dapatkan kode tiket otomatis dan pantau status penanganan dari Perangkat Desa secara transparan hingga selesai.', 'icon' => 'check-circle-2', 'grad' => 'from-amber-500 to-orange-500'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div data-aos="fade-up" data-aos-delay="<?php echo e($i * 100); ?>"
                     class="desa-panel group relative rounded-2xl bg-white/90 border border-slate-200/70 p-6 shadow-sm hover:-translate-y-1.5 hover:shadow-card-hover hover:border-brand-300/70 transition-all duration-300">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br <?php echo e($step['grad']); ?> text-white flex items-center justify-center shadow-md group-hover:scale-110 transition-transform duration-300">
                            <i data-lucide="<?php echo e($step['icon']); ?>" class="w-5 h-5" aria-hidden="true"></i>
                        </div>
                        <span class="font-heading text-3xl font-extrabold text-slate-200 group-hover:text-brand-200 transition-colors tabular-nums"><?php echo e($step['no']); ?></span>
                    </div>
                    <h3 class="font-heading font-bold text-base text-slate-900"><?php echo e($step['title']); ?></h3>
                    <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed"><?php echo e($step['desc']); ?></p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>


<section id="berita" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-16">
    <div data-aos="fade-up" class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-9">
        <div>
            <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-700">
                <span class="w-6 h-0.5 rounded-full bg-gradient-to-r from-brand-600 to-coastal-500"></span> Kabar Desa Terkini
            </span>
            <h2 class="font-heading text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5">Berita Desa Yeh Kuning</h2>
        </div>
        <p class="text-xs sm:text-sm text-slate-500 max-w-md">Dikelola langsung oleh Pemerintah Desa Yeh Kuning melalui Dashboard SiMANDA.</p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php $__empty_1 = true; $__currentLoopData = $beritas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article data-aos="fade-up" data-aos-delay="<?php echo e(($idx % 3) * 90); ?>"
                     class="desa-panel group bg-white/90 backdrop-blur-sm rounded-3xl border border-teal-900/10 overflow-hidden shadow-card hover:shadow-card-hover hover:-translate-y-1.5 hover:border-brand-300/80 transition-all duration-300 flex flex-col">
                <a href="<?php echo e(route('public.berita.show', $b->slug)); ?>" class="block relative h-52 overflow-hidden bg-slate-100">
                    <img src="<?php echo e($b->gambar_url); ?>" alt="<?php echo e($b->judul); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/45 via-transparent to-transparent opacity-60 group-hover:opacity-80 transition-opacity"></div>
                    <span class="absolute top-3.5 left-3.5 rounded-full bg-gradient-to-r from-brand-700 to-coastal-600 text-white text-[11px] font-bold px-3.5 py-1 shadow-md">
                        <?php echo e($b->kategori); ?>

                    </span>
                </a>
                <div class="p-6 flex-1 flex flex-col">
                    <div class="text-xs text-slate-400 flex items-center gap-2 mb-2.5">
                        <i data-lucide="calendar" class="w-3.5 h-3.5 text-brand-600" aria-hidden="true"></i>
                        <span><?php echo e(optional($b->published_at)->translatedFormat('d M Y')); ?></span>
                        <span>•</span>
                        <span class="tabular-nums"><?php echo e($b->views_count); ?>x dibaca</span>
                    </div>
                    <h3 class="font-heading font-bold text-base sm:text-lg text-slate-900 leading-snug">
                        <a href="<?php echo e(route('public.berita.show', $b->slug)); ?>" class="group-hover:text-brand-700 transition-colors"><?php echo e($b->judul); ?></a>
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-600 mt-2.5 leading-relaxed line-clamp-3 flex-1"><?php echo e($b->ringkasan); ?></p>
                    <a href="<?php echo e(route('public.berita.show', $b->slug)); ?>" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-700 hover:text-coastal-600 mt-5 pt-3.5 border-t border-slate-100 group/link">
                        <span>Baca Berita Selengkapnya</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 group-hover/link:translate-x-1 transition-transform" aria-hidden="true"></i>
                    </a>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="md:col-span-3 glass-card border-dashed border-slate-300 p-10 text-center text-sm text-slate-500">
                Belum ada berita dipublikasikan. Admin dapat menambahkannya melalui Dashboard &rarr; Berita Desa.
            </div>
        <?php endif; ?>
    </div>
</section>


<section id="galeri" class="relative py-16 lg:py-20 bg-gradient-to-b from-brand-50/60 via-white/90 to-coastal-50/50 border-y border-teal-900/10" x-data="{ activeCat: 'Semua', lightbox: null }" @keydown.escape.window="lightbox = null">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div data-aos="fade-up" class="flex flex-col md:flex-row md:items-end justify-between gap-5 mb-9">
            <div>
                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-accent-600">
                    <span class="w-6 h-0.5 rounded-full bg-gradient-to-r from-amber-500 to-orange-500"></span> Dokumentasi & Potensi
                </span>
                <h2 class="font-heading text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5">Galeri Desa Yeh Kuning</h2>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" @click="activeCat = 'Semua'"
                        :class="activeCat === 'Semua' ? 'bg-gradient-to-r from-brand-700 to-coastal-600 text-white shadow-glow-brand' : 'bg-white/90 text-slate-600 border border-slate-200/80 hover:border-brand-300 hover:text-brand-800'"
                        class="px-4 py-2 rounded-full text-xs font-semibold transition-all duration-200">
                    Semua
                </button>
                <?php $__currentLoopData = config('simanda.kategori_galeri', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button type="button" @click="activeCat = '<?php echo e($kg); ?>'"
                            :class="activeCat === '<?php echo e($kg); ?>' ? 'bg-gradient-to-r from-brand-700 to-coastal-600 text-white shadow-glow-brand' : 'bg-white/90 text-slate-600 border border-slate-200/80 hover:border-brand-300 hover:text-brand-800'"
                            class="px-4 py-2 rounded-full text-xs font-semibold transition-all duration-200">
                        <?php echo e($kg); ?>

                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php $__empty_1 = true; $__currentLoopData = $galeris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div data-aos="zoom-in" data-aos-delay="<?php echo e(($idx % 4) * 70); ?>"
                     x-show="activeCat === 'Semua' || activeCat === '<?php echo e($g->kategori); ?>'"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     @click="lightbox = { src: '<?php echo e($g->gambar_url); ?>', judul: <?php echo \Illuminate\Support\Js::from($g->judul)->toHtml() ?>, kat: <?php echo \Illuminate\Support\Js::from($g->kategori)->toHtml() ?>, ket: <?php echo \Illuminate\Support\Js::from($g->keterangan ?? '')->toHtml() ?> }"
                     class="group relative rounded-3xl overflow-hidden border border-white/80 bg-slate-100 cursor-pointer aspect-[4/3] shadow-card hover:shadow-card-hover hover:-translate-y-1 transition-all duration-300">
                    <img src="<?php echo e($g->gambar_url); ?>" alt="<?php echo e($g->judul); ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#062627]/90 via-slate-900/20 to-transparent p-4 flex flex-col justify-end">
                        <span class="inline-block w-fit rounded-full bg-amber-400/20 backdrop-blur-sm border border-amber-300/35 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-amber-200">
                            <?php echo e($g->kategori); ?>

                        </span>
                        <h3 class="font-heading font-bold text-sm text-white leading-snug mt-1.5"><?php echo e($g->judul); ?></h3>
                    </div>
                    <div class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/20 backdrop-blur-md text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <i data-lucide="zoom-in" class="w-4 h-4" aria-hidden="true"></i>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="sm:col-span-2 lg:col-span-4 glass-card border-dashed border-slate-300 p-10 text-center text-sm text-slate-500">
                    Belum ada foto galeri. Admin dapat mengunggah foto melalui Dashboard &rarr; Galeri Foto.
                </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div x-show="lightbox"
         x-transition:enter="transition ease-out duration-250"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         x-cloak
         @click.self="lightbox = null"
         class="fixed inset-0 z-50 bg-[#062627]/85 backdrop-blur-md flex items-center justify-center p-4">
        <div class="desa-panel max-w-3xl w-full bg-white rounded-3xl overflow-hidden shadow-2xl ring-1 ring-white/20"
             x-show="lightbox"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0">
            <div class="relative bg-slate-900">
                <img :src="lightbox?.src" :alt="lightbox?.judul" class="w-full max-h-[65vh] object-cover">
                <button type="button" @click="lightbox = null" aria-label="Tutup pratinjau" class="absolute top-3.5 right-3.5 w-10 h-10 rounded-full bg-slate-950/75 text-white flex items-center justify-center hover:bg-rose-600 transition-colors">
                    <i data-lucide="x" class="w-5 h-5" aria-hidden="true"></i>
                </button>
            </div>
            <div class="p-6 bg-gradient-to-r from-white to-brand-50/40">
                <span class="inline-block rounded-full bg-brand-100 text-brand-800 px-3 py-0.5 text-xs font-bold" x-text="lightbox?.kat"></span>
                <h3 class="font-heading font-extrabold text-lg text-slate-900 mt-2" x-text="lightbox?.judul"></h3>
                <p class="text-sm text-slate-600 mt-1.5 leading-relaxed" x-text="lightbox?.ket"></p>
            </div>
        </div>
    </div>
</section>


<section id="pengumuman" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7 space-y-5">
            <div data-aos="fade-up">
                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-700">
                    <span class="w-6 h-0.5 rounded-full bg-gradient-to-r from-brand-600 to-coastal-500"></span> Informasi Resmi
                </span>
                <h2 class="font-heading text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5">Pengumuman Desa</h2>
            </div>
            <div class="space-y-4">
                <?php $__empty_1 = true; $__currentLoopData = $pengumumans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <article data-aos="fade-up" data-aos-delay="<?php echo e($idx * 80); ?>"
                             class="desa-panel group relative bg-white/90 backdrop-blur-sm rounded-3xl border border-teal-900/10 p-6 shadow-card hover:shadow-card-hover hover:-translate-y-1 hover:border-brand-300 transition-all duration-300 overflow-hidden">
                        <div class="absolute inset-y-0 left-0 w-1.5 bg-gradient-to-b from-brand-600 via-emerald-500 to-coastal-500"></div>
                        <div class="flex flex-wrap items-center gap-2.5 text-xs mb-2.5 pl-2">
                            <span class="rounded-full bg-gradient-to-r from-brand-50 to-coastal-50 text-brand-800 font-bold px-3 py-0.5 ring-1 ring-brand-200/80"><?php echo e($p->kategori); ?></span>
                            <span class="text-slate-400 flex items-center gap-1">
                                <i data-lucide="clock" class="w-3.5 h-3.5" aria-hidden="true"></i>
                                <?php echo e(optional($p->published_at)->translatedFormat('d M Y')); ?>

                            </span>
                        </div>
                        <h3 class="font-heading text-lg font-bold text-slate-900 pl-2">
                            <a href="<?php echo e(route('public.pengumuman.show', $p->slug)); ?>" class="group-hover:text-brand-700 transition-colors"><?php echo e($p->judul); ?></a>
                        </h3>
                        <p class="text-sm text-slate-600 mt-2 pl-2 leading-relaxed"><?php echo e($p->ringkasan); ?></p>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="glass-card p-8 text-center text-sm text-slate-500">Belum ada pengumuman terbaru.</div>
                <?php endif; ?>
            </div>
        </div>

        <div id="agenda" class="lg:col-span-5 space-y-5">
            <div data-aos="fade-up">
                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-accent-600">
                    <span class="w-6 h-0.5 rounded-full bg-gradient-to-r from-amber-500 to-orange-500"></span> Jadwal Kegiatan
                </span>
                <h2 class="font-heading text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5">Agenda Mendatang</h2>
            </div>
            <div data-aos="fade-up" data-aos-delay="100" class="desa-panel bg-white/90 backdrop-blur-sm rounded-3xl border border-teal-900/10 divide-y divide-slate-100 shadow-card overflow-hidden">
                <?php $__empty_1 = true; $__currentLoopData = $agendas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="p-5 flex gap-4 items-start hover:bg-gradient-to-r hover:from-brand-50/40 hover:to-transparent transition-colors">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-700 via-brand-600 to-coastal-600 text-white flex flex-col items-center justify-center shrink-0 shadow-md">
                            <span class="text-[10px] font-bold uppercase tracking-wide text-teal-100"><?php echo e($ag->tanggal_mulai->translatedFormat('M')); ?></span>
                            <span class="font-heading text-xl font-extrabold leading-none tabular-nums mt-0.5"><?php echo e($ag->tanggal_mulai->format('d')); ?></span>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-heading font-bold text-sm text-slate-900 leading-snug"><?php echo e($ag->judul); ?></h3>
                            <p class="text-xs text-slate-500 mt-1.5 flex items-center gap-1.5">
                                <i data-lucide="clock" class="w-3.5 h-3.5 text-accent-600 shrink-0" aria-hidden="true"></i>
                                <span><?php echo e($ag->waktu_mulai); ?> WITA • <?php echo e($ag->lokasi); ?></span>
                            </p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="p-8 text-center text-sm text-slate-500">Belum ada agenda mendatang.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>


<section id="peta" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-6">
    <div data-aos="fade-up" class="rounded-[2rem] p-6 sm:p-8 bg-white/90 backdrop-blur-md border border-teal-900/10 shadow-card">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-brand-700">
                    <span class="w-6 h-0.5 rounded-full bg-gradient-to-r from-brand-600 to-coastal-500"></span> Pemetaan Wilayah
                </span>
                <h2 class="font-heading text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1.5">Peta GIS Desa Yeh Kuning</h2>
            </div>
            <div class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-brand-50 to-coastal-50 border border-brand-200/70 px-4 py-2 text-xs text-brand-900 font-medium">
                <i data-lucide="map-pin" class="w-4 h-4 text-brand-700 shrink-0" aria-hidden="true"></i>
                <span><?php echo e($profilDesa?->alamat_kantor ?? 'Desa Yeh Kuning, Kec. Jembrana, Kab. Jembrana, Bali 82118'); ?></span>
            </div>
        </div>
        <div class="rounded-3xl overflow-hidden border-2 border-brand-100 shadow-inner">
            <div id="publicGisMap" class="h-80 sm:h-[26rem] w-full z-10"></div>
        </div>
    </div>
</section>


<?php echo $__env->make('components.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const map = L.map('publicGisMap', { scrollWheelZoom: false }).setView([-8.394722, 114.657500], 15);
    addDesaMapLayer(map, <?php echo json_encode($lokasiGis, 15, 512) ?>);
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views/public/landing.blade.php ENDPATH**/ ?>