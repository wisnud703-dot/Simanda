# Panduan Deploy SiMANDA di cPanel (Shared Hosting)

1. **Siapkan PHP 8.3 & Database MySQL**
   - Masuk ke cPanel -> **Select PHP Version**, pilih **PHP 8.3** dan aktifkan ekstensi: `pdo_mysql`, `mbstring`, `xml`, `gd`, `zip`, `fileinfo`, `bcmath`, `intl`.
   - Buat database & user MySQL baru melalui **MySQL Database Wizard**.

2. **Upload Project & Vendor**
   - Jalankan `composer install --optimize-autoloader --no-dev` dan `npm run build` di komputer lokal terlebih dahulu (atau jalankan langsung via Terminal cPanel jika SSH tersedia).
   - Kompres folder project dan ekstrak ke direktori domain/subdomain Anda (file `.htaccess` di root sudah otomatis mengarahkan request ke `/public`).
   - Pastikan folder `storage/` dan `bootstrap/cache/` memiliki izin `775`.

3. **Konfigurasi `.env` & Migrasi**
   - Salin `.env.example` menjadi `.env`, isi kredensial database, `APP_URL`, dan `APP_ENV=production`, `APP_DEBUG=false`.
   - Jalankan melalui Terminal cPanel:
     ```bash
     php artisan key:generate
     php artisan migrate --seed --force
     php artisan storage:link
     php artisan optimize
     ```

4. **Cron Job Backup Otomatis Harian**
   - Buka menu **Cron Jobs** di cPanel, pilih jadwal **Once Per Minute (`* * * * *`)**, lalu masukkan:
     ```bash
     /usr/local/bin/php /home/USERNAME_CPANEL/public_html/artisan schedule:run >> /dev/null 2>&1
     ```
