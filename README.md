# SiMANDA — Sistem Informasi Manajemen Desa Yeh Kuning

Aplikasi web portal dan manajemen pemerintahan **Desa Yeh Kuning, Kecamatan Jembrana, Kabupaten Jembrana, Provinsi Bali (Kode Pos 82118)** berbasis **Laravel 11 (PHP 8.3)** & **MySQL/MariaDB**, dikembangkan bersama **Karanita Tech**.

## Fitur Utama (Versi Revisi Desa Yeh Kuning)
1. **Portal Publik Kaya Konten Desa Yeh Kuning**: Hero modern dengan logo Kabupaten Jembrana, statistik animasi, **Berita Desa**, **Galeri Foto Interaktif (Filter Kategori + Lightbox)**, Pengumuman, Agenda, dan Peta GIS Desa Yeh Kuning.
2. **CMS Berita & Galeri di Dashboard Admin**: Admin & Perangkat Desa dapat menambah, mengunggah gambar, dan menghapus Berita serta Galeri Foto langsung dari dashboard.
3. **Login Terpisah — Warga Cukup Pakai NIK (Tanpa Kata Sandi)**:
   - **Portal Warga (`/login-warga`)**: Warga cukup memasukkan **16 digit NIK** yang terdaftar di data kependudukan Desa Yeh Kuning (tanpa sandi) untuk langsung mengakses layanan **Aduan Warga** (tidak ada fitur surat untuk warga).
   - **Portal Staf & Admin (`/login`)**: Khusus Admin, Perangkat Desa, dan Kepala Desa menggunakan Email/NIK + Password.
4. **Sistem Aduan Warga (E-Complaint)**: Upload foto bukti, pelacakan status timeline (`Menunggu` -> `Diproses` -> `Selesai`), dan tanggapan perangkat desa.
5. **Administrasi Kependudukan, E-Office Internal (PDF + QR), GIS & Backup Database cPanel**.

## Instalasi Cepat
```bash
cp .env.example .env
composer install
php artisan key:generate
# Sesuaikan DB_DATABASE=simanda_yehkuning di .env
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

## Akses Demo (Hasil `db:seed`)
- **Portal Aduan Warga (`/login-warga` — Tanpa Password):** masukkan NIK `5101051204900001` atau `5101052002850003`
- **Admin (`/login`):** `admin@simanda.desa.id` / `Admin@12345`
- **Perangkat Desa (`/login`):** `perangkat@simanda.desa.id` / `Perangkat@123`
- **Kepala Desa (`/login`):** `perbekel@simanda.desa.id` / `Perbekel@123`
