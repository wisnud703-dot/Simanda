<?php

use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\ProfilDesaController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\AduanController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ForcePasswordChangeController;
use App\Http\Controllers\Auth\WargaAuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\GisController;
use App\Http\Controllers\PendudukController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\VerifikasiSuratController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// 1. PORTAL PUBLIK DESA YEH KUNING (TANPA LOGIN)
// =========================================================================
Route::get('/', [PublicController::class, 'landing'])->name('landing');
Route::get('/berita/{slug}', [PublicController::class, 'beritaShow'])->name('public.berita.show');
Route::get('/pengumuman-desa/{slug}', [PublicController::class, 'pengumumanShow'])->name('public.pengumuman.show');
Route::get('/verifikasi-surat/{kode_unik}', [VerifikasiSuratController::class, 'show'])->name('surat.verifikasi');

// =========================================================================
// 2. AUTENTIKASI TERPISAH: WARGA (HANYA NIK TANPA SANDI) & STAF DESA
// =========================================================================
Route::view('/pengaduan', 'aduan.create', ['publik' => true])->name('pengaduan.create');
Route::post('/pengaduan', [AduanController::class, 'storePublic'])
    ->middleware('throttle:8,1')->name('pengaduan.store');

Route::middleware('guest')->group(function (): void {
    // Portal Masuk Warga: cukup 16 digit NIK terdaftar di Desa Yeh Kuning
    Route::get('/login-warga', [WargaAuthController::class, 'create'])->name('login.warga');
    Route::post('/login-warga', [WargaAuthController::class, 'store'])->name('login.warga.store');

    // Portal Masuk Admin, Perangkat Desa & Kepala Desa (Email/NIK + Password)
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// =========================================================================
// 3. AREA TERAUTENTIKASI
// =========================================================================
Route::middleware(['auth'])->group(function (): void {
    Route::get('/ganti-password-awal', [ForcePasswordChangeController::class, 'edit'])->name('password.force.edit');
    Route::post('/ganti-password-awal', [ForcePasswordChangeController::class, 'update'])->name('password.force.update');
});

Route::middleware(['auth', 'password.changed'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // E-Complaint / Aduan Warga (Fitur Utama Warga + Tindak Lanjut Perangkat Desa)
    Route::get('/aduan', [AduanController::class, 'index'])->name('aduan.index');
    Route::get('/aduan/buat', [AduanController::class, 'create'])->middleware('role:warga')->name('aduan.create');
    Route::post('/aduan', [AduanController::class, 'store'])->middleware('role:warga')->name('aduan.store');
    Route::get('/aduan/{aduan}', [AduanController::class, 'show'])->name('aduan.show');
    Route::post('/aduan/{aduan}/respond', [AduanController::class, 'respond'])->middleware('role:admin|perangkat_desa')->name('aduan.respond');

    // Informasi Publik (Warga read-only, Admin/Perangkat CRUD)
    Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
    Route::post('/pengumuman', [PengumumanController::class, 'store'])->middleware('role:admin|perangkat_desa')->name('pengumuman.store');
    Route::delete('/pengumuman/{pengumuman}', [PengumumanController::class, 'destroy'])->middleware('role:admin|perangkat_desa')->name('pengumuman.destroy');

    Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
    Route::post('/agenda', [AgendaController::class, 'store'])->middleware('role:admin|perangkat_desa')->name('agenda.store');
    Route::delete('/agenda/{agenda}', [AgendaController::class, 'destroy'])->middleware('role:admin|perangkat_desa')->name('agenda.destroy');

    // Berita & Galeri Desa (CRUD di Dashboard Admin / Perangkat Desa)
    Route::middleware('role:admin|perangkat_desa')->group(function (): void {
        Route::get('/kelola-berita', [BeritaController::class, 'index'])->name('berita.index');
        Route::post('/kelola-berita', [BeritaController::class, 'store'])->name('berita.store');
        Route::delete('/kelola-berita/{berita}', [BeritaController::class, 'destroy'])->name('berita.destroy');

        Route::get('/kelola-galeri', [GaleriController::class, 'index'])->name('galeri.index');
        Route::post('/kelola-galeri', [GaleriController::class, 'store'])->name('galeri.store');
        Route::delete('/kelola-galeri/{galeri}', [GaleriController::class, 'destroy'])->name('galeri.destroy');
    });

    // E-Office Persuratan (Khusus Internal Kantor Desa: Admin, Perangkat, Kepala Desa)
    Route::middleware('role:admin|perangkat_desa|kepala_desa')->group(function (): void {
        Route::get('/surat', [SuratController::class, 'index'])->name('surat.index');
        Route::get('/surat/buat', [SuratController::class, 'create'])->middleware('role:admin|perangkat_desa')->name('surat.create');
        Route::post('/surat', [SuratController::class, 'store'])->middleware('role:admin|perangkat_desa')->name('surat.store');
        Route::get('/surat/{surat}', [SuratController::class, 'show'])->name('surat.show');
        Route::post('/surat/{surat}/verify', [SuratController::class, 'verify'])->middleware('role:admin|perangkat_desa')->name('surat.verify');
        Route::post('/surat/{surat}/approve', [SuratController::class, 'approve'])->middleware('role:admin|kepala_desa')->name('surat.approve');
        Route::post('/surat/{surat}/reject', [SuratController::class, 'reject'])->name('surat.reject');
        Route::get('/surat/{surat}/pdf', [SuratController::class, 'downloadPdf'])->name('surat.pdf');
    });

    // Peta GIS & Data Kependudukan (Admin, Perangkat, Kepala Desa)
    Route::middleware('role:admin|perangkat_desa|kepala_desa')->group(function (): void {
        Route::get('/gis', [GisController::class, 'index'])->name('gis.index');
        Route::post('/gis', [GisController::class, 'store'])->middleware('role:admin|perangkat_desa')->name('gis.store');
        Route::put('/gis/{lokasiGis}', [GisController::class, 'update'])->middleware('role:admin|perangkat_desa')->name('gis.update');
        Route::delete('/gis/{lokasiGis}', [GisController::class, 'destroy'])->middleware('role:admin|perangkat_desa')->name('gis.destroy');

        Route::get('/penduduk', [PendudukController::class, 'index'])->name('penduduk.index');
        Route::get('/penduduk/export', [PendudukController::class, 'export'])->name('penduduk.export');
    });

    Route::middleware('role:admin|perangkat_desa')->group(function (): void {
        Route::get('/penduduk/create', [PendudukController::class, 'create'])->name('penduduk.create');
        Route::post('/penduduk', [PendudukController::class, 'store'])->name('penduduk.store');
        Route::post('/penduduk/import', [PendudukController::class, 'import'])->name('penduduk.import');
        Route::get('/penduduk/{penduduk}/edit', [PendudukController::class, 'edit'])->name('penduduk.edit');
        Route::put('/penduduk/{penduduk}', [PendudukController::class, 'update'])->name('penduduk.update');
        Route::delete('/penduduk/{penduduk}', [PendudukController::class, 'destroy'])->name('penduduk.destroy');

        Route::get('/manajemen-akun', [UserManagementController::class, 'index'])->name('admin.users.index');
        Route::post('/manajemen-akun/warga', [UserManagementController::class, 'storeWarga'])->name('admin.users.store-warga');
        Route::post('/manajemen-akun/{user}/toggle', [UserManagementController::class, 'toggleActive'])->name('admin.users.toggle');
        Route::post('/manajemen-akun/{user}/reset-password', [UserManagementController::class, 'resetPassword'])->name('admin.users.reset-password');
    });

    Route::get('/penduduk/{penduduk}', [PendudukController::class, 'show'])
        ->middleware('role:admin|perangkat_desa|kepala_desa')
        ->name('penduduk.show');

    // Khusus Admin Sistem
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function (): void {
        Route::post('/manajemen-akun/staff', [UserManagementController::class, 'storeStaff'])->name('users.store-staff');
        Route::get('/profil-desa', [ProfilDesaController::class, 'edit'])->name('profil-desa.edit');
        Route::put('/profil-desa', [ProfilDesaController::class, 'update'])->name('profil-desa.update');
        Route::get('/backup', [BackupController::class, 'index'])->name('backup.index');
        Route::post('/backup/run', [BackupController::class, 'run'])->name('backup.run');
        Route::get('/backup/download/{file}', [BackupController::class, 'download'])->name('backup.download');
        Route::delete('/backup/{file}', [BackupController::class, 'destroy'])->name('backup.destroy');
    });
});
