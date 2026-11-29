# Deployment VPS dengan Nginx, PHP-FPM, dan MySQL

Panduan ini menggunakan contoh direktori `/var/www/pos-toko` dan domain `pos.example.com`. Deployment publik memerlukan VPS, akses konfigurasi MySQL, serta domain atau alamat server. Tidak ada hosting publik yang digunakan untuk pengerjaan ini.

1. Siapkan PHP 8.4 FPM beserta ekstensi PDO MySQL, GD, ZIP, Mbstring, XML, dan Intl, serta Composer dan Node.js yang memenuhi syarat di README. Siapkan Nginx dan MySQL. Buat database dan pengguna database khusus POS.
2. Salin folder proyek hasil ekstraksi ke server. Dari folder proyek, buat `.env` dari `.env.example`, lalu atur:

   ```dotenv
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://pos.example.com
   SESSION_SECURE_COOKIE=true
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pos_toko
   DB_USERNAME=pos_user
   DB_PASSWORD="ganti-dengan-kata-sandi-server"
   ```

3. Pastikan pengguna PHP-FPM dapat menulis ke `storage` dan `bootstrap/cache`. Jalankan perintah berikut dari folder proyek:

   ```sh
   composer install --no-dev --optimize-autoloader
   php artisan key:generate --force
   npm ci
   npm run build
   php artisan migrate --force
   php artisan db:seed --class=CategorySeeder --force
   php artisan pos:admin admin@example.com
   php artisan optimize
   ```

   Jalankan `key:generate` hanya pada pemasangan pertama. Simpan cadangan basis data sebelum migrasi pada pembaruan.
4. Pakai folder `/var/www/pos-toko/public` sebagai root Nginx. Bagian inti konfigurasi virtual host, dengan sertifikat HTTPS dipasang untuk domain tersebut:

   ```nginx
   root /var/www/pos-toko/public;
   index index.php;

   location / {
       try_files $uri $uri/ /index.php?$query_string;
   }

   location = /index.php {
       include fastcgi_params;
       fastcgi_param SCRIPT_FILENAME $document_root/index.php;
       fastcgi_pass unix:/run/php/php8.4-fpm.sock;
   }

   location ~ /\.(?!well-known).* {
       deny all;
   }
   ```

   Sesuaikan socket bila berbeda. Jalankan `nginx -t` sebelum memuat ulang konfigurasi. Gunakan pengalihan HTTP ke HTTPS.
5. Periksa `/up`, login, CSS/JS, penjualan dan pengurangan stok, akses kasir, serta unduhan Excel. Catat URL publik, konfigurasi yang relevan, waktu deploy, dan hasil uji untuk pengumpulan. Jangan menyertakan kredensial maupun `.env` dalam dokumentasi.
6. Saat memperbarui aplikasi, jalankan `php artisan optimize:clear` sebelum cache dibangun kembali. Jalankan migrasi dan build aset saat ada perubahan yang sesuai, lalu jalankan `php artisan optimize`.

## Validasi dan kendala yang ditemui

- Lingkungan pengerjaan belum memiliki PHP atau Composer. Runtime PHP 8.4 dan Composer dipasang di direktori kerja. Migrasi dan enam pengujian aplikasi lulus pada SQLite serta MariaDB 11.4 melalui koneksi MySQL. Konfigurasi MySQL tersedia di README.
- Laravel Excel 4 mengharuskan penanda `Export` pada ekspor multisheet dan tipe hasil pada `FromQuery`. Ekspor diperbaiki lalu file XLSX hasil uji dibaca kembali untuk memeriksa kedua sheet.
- Build produksi aset dan cache Laravel diuji secara lokal. Deploy publik dan cetak printer fisik belum dilakukan.
