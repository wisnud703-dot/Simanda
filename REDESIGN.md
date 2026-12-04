# SIMANDA Desa Yeh Kuning · Emerald Glass

## Memasang pada aplikasi yang sudah berjalan

Salin file frontend pada daftar perubahan ke salinan proyek Anda. Sertakan direktori `public/build`, `public/fonts`, `public/ui`, dan gambar lambang Jembrana. Gunakan konfigurasi, APP_KEY, database, `vendor`, folder unggahan, dan `composer.lock` dari instalasi Anda. Redesain ini dapat digunakan tanpa migrasi atau seeding pada database aktif.

Jalankan perintah berikut dari folder yang berisi `artisan`.

```sh
php artisan view:clear
php artisan view:cache
php artisan serve
```

Buka http://127.0.0.1:8000. Untuk pengembangan frontend jalankan `npm ci` dan `npm run dev` pada terminal kedua. Untuk membangun ulang aset produksi gunakan perintah berikut.

```sh
npm ci
npm run build
```

ZIP menyertakan hasil build produksi. Tema, font, ikon, pustaka grafik, dan pustaka peta tersedia sebagai aset lokal. Ubin peta dasar memerlukan koneksi ke OpenStreetMap. Nama dan gambar desa yang dikonfigurasi melalui profil desa tetap digunakan. Lambang Jembrana standar berasal dari berkas Wikimedia Commons yang dirujuk proyek awal.

## Instalasi baru

Gunakan PHP 8.3 atau lebih baru yang kompatibel, Composer, serta ekstensi PHP yang diminta Composer. Untuk salinan lokal baru, salin `.env.example` ke `.env`, isi koneksi database milik Anda dan APP_URL. Jika tersedia, gunakan `composer.lock` yang sudah disetujui dari instalasi SIMANDA Anda. Jalankan `composer install`, kemudian `php artisan key:generate` khusus instalasi baru. Siapkan database kosong dengan `php artisan migrate`. Seeder bawaan melalui `php artisan db:seed` ditujukan untuk instalasi uji yang memang memerlukan contoh data dan akun. Jalankan `php artisan storage:link` untuk unggahan pada disk publik.

Arsip sumber tidak menyertakan composer.lock. Saat diuji, Composer memblokir resolusi dependensi baru Laravel 11 karena advisori keamanan. Uji fungsi redesign dilakukan menggunakan dependensi Laravel 11 di lingkungan lokal sementara dengan pemblokiran advisori dinonaktifkan khusus pengujian. Kebijakan Composer proyek tetap seperti semula. Untuk instalasi produksi baru, tinjau dependensi backend dan advisori sebelum deployment.

## Hasil pemeriksaan

- Build produksi Vite dan kompilasi seluruh Blade berhasil. Laravel mendaftarkan 62 route aplikasi.
- Chromium menguji login staf dan warga, preferensi tema setelah muat ulang, sidebar desktop dan drawer seluler, empat grafik, filter pencarian, modal impor, validasi server, serta simpan dan hapus agenda pada database SQLite uji.
- Halaman daftar/detail/form penduduk, persuratan, aduan, agenda, berita, galeri, profil, GIS, manajemen akun, dan halaman backup yang dikunjungi merespons HTTP 200. Pemeriksaan halaman utama dilakukan pada lebar 320, 390, 768, 1024, dan 1366 piksel.
- Selama alur tersebut tidak terdeteksi exception JavaScript, kegagalan aset lokal, atau luapan horizontal yang diperiksa. Impor/ekspor Excel, isi PDF/QR, pemulihan backup, dan deployment cPanel belum diuji menyeluruh.
- Skrip pemeriksaan membandingkan file sumber dengan arsip awal, termasuk action form, nama input, token CSRF, direktif method dan peran, serta seluruh file backend. Database uji, .env lokal, cache Laravel, log, dan paket vendor pengujian tidak disertakan.

## File yang dimodifikasi

- `resources/js/app.js`
- `resources/views/admin/backup/index.blade.php`
- `resources/views/admin/profil-desa.blade.php`
- `resources/views/admin/users/index.blade.php`
- `resources/views/aduan/create.blade.php`
- `resources/views/aduan/index.blade.php`
- `resources/views/aduan/show.blade.php`
- `resources/views/agenda/index.blade.php`
- `resources/views/auth/force-change-password.blade.php`
- `resources/views/auth/login-warga.blade.php`
- `resources/views/auth/login.blade.php`
- `resources/views/berita/index.blade.php`
- `resources/views/components/footer.blade.php`
- `resources/views/components/toast.blade.php`
- `resources/views/dashboard/index.blade.php`
- `resources/views/dashboard/warga.blade.php`
- `resources/views/galeri/index.blade.php`
- `resources/views/gis/index.blade.php`
- `resources/views/layouts/app.blade.php`
- `resources/views/layouts/guest.blade.php`
- `resources/views/penduduk/_form.blade.php`
- `resources/views/penduduk/create.blade.php`
- `resources/views/penduduk/edit.blade.php`
- `resources/views/penduduk/index.blade.php`
- `resources/views/penduduk/show.blade.php`
- `resources/views/pengumuman/index.blade.php`
- `resources/views/profile/edit.blade.php`
- `resources/views/public/berita-show.blade.php`
- `resources/views/public/landing.blade.php`
- `resources/views/public/pengumuman-show.blade.php`
- `resources/views/surat/create.blade.php`
- `resources/views/surat/index.blade.php`
- `resources/views/surat/show.blade.php`
- `resources/views/surat/verifikasi-publik.blade.php`
- `vite.config.js`

## File baru

- `REDESIGN.md`
- `package-lock.json`
- `public/build/assets/_commonjsHelpers-Cpj98o6Y.js`
- `public/build/assets/app-BpdtQPIu.js`
- `public/build/assets/app-DTIKdyUi.css`
- `public/build/assets/charts-B14IMOOV.js`
- `public/build/assets/layers-2x-Bpkbi35X.png`
- `public/build/assets/layers-BWBAp2CZ.png`
- `public/build/assets/map-CG6DamIu.css`
- `public/build/assets/map-mxAM5Sot.js`
- `public/build/assets/marker-icon-2x-_ZA0WGCc.png`
- `public/build/assets/marker-icon-hN30_KVU.png`
- `public/build/assets/marker-shadow-f7SaPCxT.png`
- `public/build/manifest.json`
- `public/fonts/inter-LICENSE.txt`
- `public/fonts/inter.woff2`
- `public/fonts/plus-jakarta-sans-LICENSE.txt`
- `public/fonts/plus-jakarta-sans.woff2`
- `public/images/lambang-jembrana.webp`
- `public/ui/emerald.css`
- `public/ui/map-layer.js`
- `public/ui/relief.svg`
- `public/ui/theme.js`
- `resources/js/charts.js`
- `resources/js/icons.js`
- `resources/js/map.js`
- `resources/views/components/chart-values.blade.php`
- `resources/views/components/desa-logo.blade.php`
- `resources/views/components/map-assets.blade.php`
- `resources/views/components/theme-switch.blade.php`
- `resources/views/components/validation-errors.blade.php`
