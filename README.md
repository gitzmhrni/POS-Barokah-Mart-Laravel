# POS Barokah Mart

Proyek Laravel 13 untuk praktik Pertemuan 01–14. Aplikasi memakai Blade, Tailwind CSS 4, Alpine.js, Chart.js, dan Laravel Excel.

## Jalankan di VS Code

Ekstrak ZIP lalu buka folder `pos-toko` di VS Code. Siapkan PHP **8.3 atau 8.4** 64-bit, Composer 2, dan Node.js **22.12 atau lebih baru** (Node.js 24 LTS direkomendasikan). Aktifkan ekstensi PHP `pdo_sqlite` untuk SQLite atau `pdo_mysql` untuk MySQL. Ekspor Excel memerlukan `gd`, `zip`, `mbstring`, `fileinfo`, dan ekstensi XML PHP.

Dari terminal VS Code:

```sh
composer install
php -r "file_exists('.env') || copy('.env.example', '.env');"
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
npm ci
npm run build
php artisan serve
```

Buka <http://127.0.0.1:8000>. Jalankan `npm run dev` di terminal kedua saat mengedit aset frontend dan ingin melihat perubahan langsung.

| Peran | Email | Kata sandi lokal |
|---|---|---|
| Admin | `admin@barokahmart.test` | `password` |
| Kasir | `kasir@barokahmart.test` | `password` |

Seeder lokal menyediakan empat kategori dan tiga produk, termasuk **Gula 1 kg** dengan stok awal 1 untuk latihan Pertemuan 12. Admin juga bisa bertransaksi lewat menu Kasir. Data master, akun kasir, pembelian, dan laporan hanya bisa diakses admin.

### MySQL sesuai modul

Buat database kosong `pos_toko` di MySQL atau phpMyAdmin, lalu ubah pengaturan `.env` sebelum migrasi. Isi nama pengguna dan kata sandi sesuai server Anda.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos_toko
DB_USERNAME=pos_user
DB_PASSWORD=
```

Lalu jalankan `php artisan config:clear` dan `php artisan migrate --seed`. Mengganti koneksi ini memakai database yang baru dipilih. Data pada SQLite tetap tersimpan di file SQLite.

## Cara mencoba alur utama

1. Masuk sebagai admin. Di **Supplier**, buat pemasok. Di **Pembelian**, pilih pemasok dan produk, lalu simpan jumlah yang diterima. Stok produk bertambah. Ubah atau hapus pembelian untuk menyesuaikan stok. Jika pembatalan membuat stok negatif, aplikasi menolak operasi dan menyimpan keadaan sebelumnya.
2. Masuk sebagai kasir. Pilih produk, ubah jumlah, isi nominal bayar, dan simpan transaksi. Halaman struk menampilkan total dan kembalian. Pilih lebar 58 mm dan skala 100% di dialog cetak thermal. **Riwayat transaksi saya** menampilkan transaksi dari akun tersebut.
3. Masuk kembali sebagai admin. Filter **Laporan** menurut rentang tanggal dan akun kasir. Tombol **Unduh Excel** menghasilkan dua sheet, **Penjualan** dan **Produk Terlaris**, dengan filter yang sama.
4. Jalankan `php artisan route:list --except-vendor` untuk memeriksa rute dan `php artisan test` untuk menjalankan pengujian.

Jawaban latihan, ERD, dan bukti pengujian tersedia di [docs/latihan-modul.md](docs/latihan-modul.md). Langkah deployment tersedia di [docs/deployment.md](docs/deployment.md).
