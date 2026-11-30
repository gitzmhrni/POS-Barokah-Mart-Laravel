# POS Barokah Mart

POS Barokah Mart merupakan aplikasi kasir berbasis web yang dikembangkan untuk tugas besar praktikum Laravel (Pertemuan 1–14). Aplikasi ini dibuat untuk membantu pengelolaan toko, mulai dari pendataan produk, pencatatan transaksi, pembelian stok dari supplier, sampai pembuatan laporan penjualan.

Sistem memiliki dua jenis pengguna, yaitu admin dan kasir, dengan hak akses yang berbeda sesuai kebutuhan masing-masing.

## Website

Aplikasi sudah di-deploy menggunakan Railway dengan database MySQL.

**Link website:** [POS Barokah Mart](https://pos-barokah-mart-laravel-production.up.railway.app)

## Fitur aplikasi

### Admin

- Dashboard penjualan dan informasi stok barang.
- Pengelolaan kategori, produk, gambar produk, dan akun kasir.
- Pencarian, filter, dan pagination pada daftar produk.
- Informasi status stok: Aman, Menipis, dan Habis.
- Pengelolaan supplier dan riwayat pembelian barang.
- Penambahan dan penyesuaian stok secara otomatis melalui pembelian.
- Transaksi penjualan dan cetak struk.
- Laporan penjualan berdasarkan periode dan kasir.
- Export Excel dengan sheet Penjualan dan Produk Terlaris.

### Kasir

- Dashboard penjualan pribadi.
- Pencarian produk dan transaksi melalui keranjang belanja.
- Perhitungan total pembayaran dan kembalian.
- Validasi jumlah barang sesuai stok yang tersedia.
- Riwayat transaksi sendiri dan cetak struk thermal 58 mm.

## Teknologi yang digunakan

- Laravel 13 dan PHP
- MySQL / SQLite
- Blade, Tailwind CSS 4, dan Alpine.js
- Chart.js
- Laravel Excel (Maatwebsite)
- Vite
- GitHub dan Railway

## Cara menjalankan project di localhost

Pastikan PHP 8.3 atau lebih baru, Composer 2, dan Node.js 22.12 atau lebih baru (Node.js 24 direkomendasikan) sudah terpasang. Aktifkan ekstensi PHP yang dibutuhkan, terutama PDO MySQL atau PDO SQLite, GD, ZIP, Mbstring, Fileinfo, dan XML.

Clone repository dan masuk ke folder project:

```bash
git clone https://github.com/gitzmhrni/POS-Barokah-Mart-Laravel.git
cd POS-Barokah-Mart-Laravel
composer install
php -r "file_exists('.env') || copy('.env.example', '.env');"
php artisan key:generate
```

### Menggunakan MySQL (XAMPP)

Aktifkan MySQL pada XAMPP. Buat database kosong bernama `pos_toko`, lalu sesuaikan konfigurasi database pada file `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos_toko
DB_USERNAME=root
DB_PASSWORD=
```

Contoh di atas menggunakan konfigurasi XAMPP lokal. Sesuaikan username dan password dengan konfigurasi MySQL masing-masing.

Jika ingin menggunakan SQLite bawaan project, pertahankan `DB_CONNECTION=sqlite` dan buat file database dengan perintah:

```bash
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
```

Setelah memilih database, jalankan:

```bash
php artisan config:clear
php artisan migrate --seed
php artisan storage:link
npm ci
npm run build
php artisan serve
```

Buka [http://127.0.0.1:8000](http://127.0.0.1:8000) di browser. Untuk mengembangkan tampilan secara langsung, jalankan `npm run dev` di terminal terpisah.

### Akun demo lokal

Akun berikut tersedia setelah seeder dijalankan pada lingkungan lokal:

| Role | Email | Password |
| --- | --- | --- |
| Admin | admin@barokahmart.test | adminbarokahmartgita |
| Kasir | kasir@barokahmart.test | adminbarokahmartgita |

Password tersebut hanya untuk pengujian lokal, bukan untuk website online.

## Pengujian

Pengujian dilakukan untuk memastikan fitur utama berjalan dengan baik, terutama pembatasan hak akses, validasi stok, transaksi penjualan, pembelian barang, filter produk, soft delete, dan export Excel.

Untuk menjalankan automated testing:

```bash
php artisan test
```

Konfigurasi testing bawaan menggunakan SQLite in-memory. Pastikan konfigurasi tersebut tetap digunakan agar pengujian tidak memengaruhi database utama.

## Deployment

Aplikasi di-hosting melalui Railway dan terhubung dengan layanan MySQL. Railway Volume digunakan untuk penyimpanan gambar produk pada direktori `/app/storage/app/public`. Konfigurasi produksi dan kredensial database disimpan melalui environment variables, bukan di repository.

## Tentang project

Project ini dikerjakan sebagai bagian dari tugas besar praktikum Laravel, dengan pengembangan fitur secara bertahap sesuai materi pertemuan 1 sampai 14. Melalui project ini, saya mempelajari bagaimana membangun aplikasi kasir dari perancangan database, pengelolaan data, autentikasi dan hak akses, hingga pengujian dan deployment aplikasi secara online.

**Gita Maharani**  
Program Studi Informatika — Fakultas Ilmu Komputer  
Universitas Singaperbangsa Karawang
