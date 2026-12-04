# Memasang revisi lengkap pada GitHub dan Railway

ZIP ini dapat dibuka sebagai aplikasi sendiri. Untuk memperbarui repositori yang sudah dipakai Railway, salin 20 file fitur dari folder yang diekstrak. Cara ini menjaga konfigurasi deployment, .env lokal, vendor, dan unggahan yang sudah Anda gunakan. Dasar pengujian GitHub adalah wisnud703-dot/Simanda, main pada be33fb6.

## 1. Persiapan
Ekstrak ZIP ke folder terpisah dari checkout Git. Di PowerShell, ganti nilai $source dengan lokasi folder hasil ekstraksi yang berisi artisan. Sesuaikan juga lokasi checkout Anda.

```powershell
$source = "C:\Users\setya\Downloads\simanda-desa-yehkuning"
cd "C:\laragon\www\simanda-desa-yehkuning"
git remote -v
git status --short
Test-Path (Join-Path $source "FILE-REVISI-1.txt")
```

Lanjutkan dari checkout bersih, dengan hasil Test-Path True. Jika ada perubahan lokal, simpan terlebih dahulu di branch terpisah. Pastikan origin menunjuk ke repositori yang benar.

## 2. Salin perubahan
```powershell
git switch main
git pull --ff-only origin main
git switch -c revisi-1-layanan-desa
$files = Get-Content (Join-Path $source "FILE-REVISI-1.txt")
foreach ($file in $files) {
    $target = Join-Path (Get-Location) $file
    New-Item -ItemType Directory -Path (Split-Path $target) -Force | Out-Null
    Copy-Item -LiteralPath (Join-Path $source $file) -Destination $target -ErrorAction Stop
}
git add -- $files
git diff --cached --stat
git diff --cached --check
```

Tinjau git diff --cached, terutama jika main sudah berubah setelah be33fb6. Untuk perubahan yang tumpang tindih pada file yang sama, gabungkan perubahan yang lebih baru sebelum commit. Jika folder lokal sudah berisi sebagian revisi, jumlah file yang berbeda bisa lebih sedikit.

## 3. Uji di Laragon dan kirim ke GitHub
```powershell
php artisan config:clear
php artisan route:clear
php artisan view:cache
php artisan route:list --path=pengaduan
php artisan route:list --path=gis
git diff --cached --name-only
git commit -m "Revisi dusun, aduan tanpa login, surat dan GIS"
git push -u origin revisi-1-layanan-desa
```

Gunakan pull request dari revisi-1-layanan-desa ke main. Cek Files changed, pilih Merge pull request, lalu Confirm merge. Jika nama branch itu sudah ada dari pekerjaan sebelumnya, gunakan nama baru yang konsisten pada perintah switch dan push. Hindari git add . karena checkout lama juga melacak sebagian cache atau log.

## 4. Periksa Railway
Pada service web buka Deployments. Jika sumbernya GitHub main dan auto-deploy aktif, tunggu deployment commit merge berstatus Active. Jika manual, deploy commit terbaru dari branch yang terhubung. Jaga APP_KEY, database, dan volume tetap sama. Set APP_URL ke alamat HTTPS publik SIMANDA untuk link QR. Unduh ulang PDF yang lama untuk memperoleh versi berlogo dengan QR yang bisa diklik.

Di website, coba pengaduan dengan NIK uji, buat surat dengan nomor/tanggal manual dan cek QR setelah pengesahan, lalu geser marker GIS dan periksa posisinya sesudah reload. Jika route masih lama, buka shell service web dan jalankan php artisan route:clear serta php artisan view:cache.
