# SIMANDA Desa Yeh Kuning · Aplikasi lengkap, revisi 1

Ekstrak seluruh ZIP. Folder yang berisi artisan adalah root aplikasi. Source Laravel, aset build, font, logo, composer.lock dan vendor tersedia. Versi ini menggunakan ZIP Emerald Glass yang Anda kirim sebagai dasar, lima revisi layanan, dan konfigurasi trusted proxy Railway dari repositori SIMANDA. REDESIGN.md merupakan catatan rilis terdahulu.

## Membuka di Laragon
1. Gunakan PHP 64-bit 8.3 atau 8.4 dengan ekstensi Laravel/MySQL, GD, ZIP, XML, dan mbstring. Untuk percobaan baru, ekstrak ke folder terpisah, misalnya C:\laragon\www\simanda-revisi-1. Mulai MySQL di Laragon.
2. Buka terminal Laragon di folder artisan. Untuk aplikasi baru, salin .env.example menjadi .env. Isi APP_URL serta DB_DATABASE, DB_USERNAME dan DB_PASSWORD untuk database lokal yang sesuai. Buat database kosong dengan nama tersebut dahulu. Untuk menguji salinan instalasi lama, gunakan salinan database dan APP_KEY lama.
3. Untuk instalasi baru saja, jalankan php artisan key:generate dan php artisan migrate. Untuk demo lokal dengan database baru, php artisan db:seed mengisi data contoh. Untuk update sistem yang telah berjalan, pertahankan APP_KEY, database dan unggahan. Kelima revisi ini tidak membutuhkan migrasi, seeder, atau impor SQL ulang.
4. Jalankan php artisan storage:link jika tautan unggahan belum tersedia. Jalankan php artisan serve, lalu buka URL yang ditampilkan di terminal. Halaman pengaduan langsung tersedia di /pengaduan. Aset frontend siap pakai di public/build.
5. Jika mengubah frontend, jalankan npm ci lalu npm run build. Untuk memasang ulang dependensi PHP sesuai lock, jalankan composer install. Untuk produksi, tinjau advisori dependensi Laravel 11 sebelum peluncuran.

## Fitur yang diperbarui
- Pilih Dusun Yeh Kuning, Dusun Tengah, Dusun Tegalcantel, atau Dusun Beratan. Data lama tidak dipindah otomatis ke dusun baru.
- Warga aktif (tetap atau pendatang) bisa mengirim aduan dan menerima tiket memakai NIK dari master penduduk dalam satu formulir, tanpa login. Pemeriksaan riwayat tetap melalui portal akun.
- Pada Buat Surat Keterangan, petugas bisa mengisi nomor dan tanggal. Nomor kosong diisi otomatis saat disetujui. Tanggal surat terpisah dari waktu pengesahan.
- PDF surat resmi mencantumkan logo Kabupaten Jembrana dan identitas Desa Yeh Kuning. Klik QR untuk membuka verifikasi. Set APP_URL ke domain HTTPS resmi pada Railway.
- Admin dan perangkat desa dapat menambah, mengedit, menggeser marker, menyimpan, dan menghapus titik GIS.

Baca CARA-UPDATE-GITHUB.md untuk memasang revisi pada repositori dan Railway yang sudah berjalan.
