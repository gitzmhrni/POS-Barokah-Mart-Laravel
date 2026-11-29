# Jawaban dan hasil praktik Pertemuan 01–14

## 01 · Instalasi dan MVC

Model seperti `Product` mewakili data dan relasi. View Blade seperti `products.blade.php` menampilkan daftar dan status stok. Controller menerima permintaan, memilih data, dan mengirimkannya ke view. Contohnya, `ProductController@index` menerapkan filter dan pagination.

Pemisahan starter kit membuat proyek dasar bisa digunakan untuk berbagai stack frontend. Karena POS ini memakai Blade dan login manual, pengembang dapat memilih Tailwind dan merancang autentikasi tanpa membawa scaffolding React, Vue, atau Livewire. Halaman welcome Laravel tersedia di `/laravel`. Bukti dari Chromium lokal ada di [halaman-laravel.png](halaman-laravel.png).

## 02 · Struktur folder dan routing

`/about` memakai Closure yang menampilkan profil singkat toko. GET mengambil data, misalnya GET `/products` untuk membuka daftar produk. POST mengirim data untuk aksi yang mengubah keadaan, misalnya POST `/pos` untuk membuat transaksi. Form POST dilindungi CSRF.

| Metode | Rute | Nama | Fungsi |
|---|---|---|---|
| GET | /suppliers | suppliers.index | Daftar supplier |
| GET | /suppliers/create | suppliers.create | Form supplier |
| POST | /suppliers | suppliers.store | Simpan supplier |
| GET | /suppliers/{supplier}/edit | suppliers.edit | Form ubah |
| PUT/PATCH | /suppliers/{supplier} | suppliers.update | Perbarui supplier |
| DELETE | /suppliers/{supplier} | suppliers.destroy | Hapus supplier |

## 03 · Environment, migration, dan ERD

Migration terpisah menambah `image` yang dapat kosong pada `products`. `migrate:rollback` membalikkan batch migration terakhir dengan memanggil `down()` dari urutan terbalik. Jika semua migration dijalankan dalam satu batch, seluruh batch itu dibatalkan, termasuk penghapusan tabel dan data yang diatur oleh migration.

```mermaid
erDiagram
    USERS ||--o{ TRANSACTIONS : mencatat
    CATEGORIES ||--o{ PRODUCTS : mengelompokkan
    TRANSACTIONS ||--o{ TRANSACTION_DETAILS : memiliki
    PRODUCTS ||--o{ TRANSACTION_DETAILS : dijual
    USERS {
        bigint id PK
        string email UK
        string role
    }
    CATEGORIES {
        bigint id PK
        string name UK
    }
    PRODUCTS {
        bigint id PK
        bigint category_id FK
        string code UK
        bigint price
        int stock
        string image
        datetime deleted_at
    }
    TRANSACTIONS {
        bigint id PK
        bigint user_id FK
        string invoice_number UK
        bigint total
        bigint pay
        bigint change
    }
    TRANSACTION_DETAILS {
        bigint id PK
        bigint transaction_id FK
        bigint product_id FK
        int qty
        bigint price
        bigint subtotal
    }
```

Tugas akhir menambah relasi supplier dan pencatat ke `purchase_orders`. Setiap purchase order memiliki baris `purchase_order_details` yang menunjuk produk.

## 04 · Login dan otorisasi

Admin dapat mengelola akun kasir di `/users`. Saat kasir yang sudah login membuka `/categories` langsung, server mengirim HTTP 403 dengan halaman Blade kustom. Bukti tersedia di [akses-kasir-403.png](akses-kasir-403.png).

## 05 · Blade dashboard

Komponen `x-badge` menampilkan Aman, Menipis, dan Habis dengan warna berbeda. Menu kasir mengarah ke `pos.history`. Logout menggunakan POST agar perubahan status sesi memerlukan permintaan eksplisit yang dilindungi token CSRF. Tautan GET dapat dibuka melalui navigasi biasa, pramuat, atau perayap.

## 06 · Model dan relasi

Accessor `formatted_price` menghasilkan nilai seperti `Rp18.000`. `$fillable` membatasi atribut yang boleh ditulis melalui mass assignment. Jika atribut `role` dibuka untuk mass assignment dan controller meneruskan input mentah, role akun bisa berubah lewat field yang dikirim dari luar form. Aplikasi memakai whitelist field tervalidasi serta menetapkan role kasir di server.

Latihan Tinker dijalankan pada database lokal. Hasilnya tiga produk terhubung ke kategori Perlengkapan Latihan. Perintah untuk mengulang latihan:

```php
$kategori = App\Models\Category::firstOrCreate(['name' => 'Perlengkapan Latihan']);
$kategori->products()->firstOrCreate(['code' => 'TK-001'], ['name' => 'Sabun Latihan', 'price' => 5000, 'stock' => 12]);
$kategori->products()->firstOrCreate(['code' => 'TK-002'], ['name' => 'Tisu Latihan', 'price' => 6000, 'stock' => 9]);
$kategori->products()->firstOrCreate(['code' => 'TK-003'], ['name' => 'Spons Latihan', 'price' => 4000, 'stock' => 4]);
$kategori->products()->count(); // 3
```

## 07 · Form dan validasi

`StoreCategoryRequest` mengatur validasi nama kategori. Harga produk minimal Rp1. `authorize()` mendefinisikan izin langsung di Form Request. Pemeriksaan itu tetap ikut ketika Form Request dipakai kembali lewat rute lain, dan bisa memuat aturan yang lebih spesifik daripada middleware role.

## 08 · Tabel stok

Nilai stok dihitung dari harga dikali jumlah unit. Daftar kategori memakai `withCount('products')`. Ambang stok menipis diatur lewat `POS_LOW_STOCK` di `.env` dan dibaca melalui `config/pos.php`. Stok 0 selalu berstatus Habis.

## 09 · Ubah dan hapus

Kategori bisa diubah dan bisa dihapus jika tidak memiliki produk aktif maupun arsip. Produk diarsipkan lewat `SoftDeletes` agar struk dan laporan lama masih bisa dibuka. Uji otomatis memeriksa `deleted_at` setelah penghapusan. Pada MySQL, hasil serupa bisa diperiksa di tab SQL phpMyAdmin dengan `SELECT id, code, deleted_at FROM products WHERE code = 'GL-001';` setelah mengarsipkan produk tersebut.

## 10 · Pencarian dan pagination

Filter stok menggunakan `stock_status` dan ukuran halaman menggunakan `per_page` dengan pilihan 10/25/50. Saat `withQueryString()` digunakan, tautan halaman berikutnya membawa `q`, `category_id`, `stock_status`, dan `per_page`. Jika pemanggilan itu dihilangkan, tautan pagination bawaan hanya membawa parameter `page`, sehingga hasil pada halaman berikutnya kembali ke filter dan ukuran bawaan. Uji otomatis memeriksa parameter pada tautan yang dihasilkan.

## 11 · Detail dan riwayat

Detail kategori memuat produk aktif dan jumlah stoknya. Detail produk memuat transaksi yang terkait serta lima tanggal dengan penjualan unit tertinggi. `with()` mendeklarasikan eager loading sebelum query model dijalankan. `load()` mengambil relasi untuk model yang sudah tersedia.

## 12 · Transaksi

Struk menyediakan tombol cetak dan CSS yang menyembunyikan navigasi. Kasir dapat melihat riwayat miliknya. Pada uji checkout, Gula 1 kg dengan stok 1 ditolak saat jumlah dikirim sebagai 5. Stok tetap 1, tidak ada baris penjualan, dan muncul pesan “Stok Gula 1 kg tidak mencukupi.” Bukti tampilan ada di [stok-tidak-cukup.png](stok-tidak-cukup.png).

## 13 · Laporan dan Excel

Filter tanggal dan kasir dipakai di tampilan dan dua sheet Excel. Permintaan unduhan adalah HTTP request baru, sehingga controller memvalidasi tanggal dan menghitung batas awal/akhir kembali. Helper yang sama dipakai oleh kedua aksi agar hasilnya konsisten.

## 14 · Dashboard dan tugas akhir

Dashboard menampilkan omzet hari ini dan kemarin, jumlah transaksi hari ini, grafik tujuh hari, dan produk terlaris. Admin juga melihat stok rendah. Supplier, penerimaan purchase order, perubahan stok, dan cetak thermal 58 mm telah dibuat. Langkah hosting dan hasil pemeriksaan lokal dicatat di [deployment.md](deployment.md).
