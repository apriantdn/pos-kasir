# Toko Berkah POS — Aplikasi Kasir (POS) Toko/Kafe

Projek Akhir Pemrograman Web 2 (22TIF0433) — S1 Teknik Informatika, Universitas Pamulang.
Nama: Aprian Tri Dwinanta · NIM 231011400909 · Kelas 06TPLP022

## Deskripsi
Aplikasi web kasir (Point of Sale) berbasis **Laravel + MySQL** untuk toko/kafe: kelola produk & stok,
transaksi penjualan interaktif, cetak struk, dan laporan penjualan harian (PDF/Excel).
Tampilan: Bootstrap 5 + JavaScript (fetch/AJAX, Chart.js, SweetAlert2), responsif dan mendukung mode gelap.

## Fitur
| Modul | Keterangan | Role |
|---|---|---|
| Login & role | Admin / Kasir, akun bisa dinonaktifkan | Semua |
| Dashboard | Omzet, transaksi, item terjual, stok menipis, grafik 7 hari | Semua |
| Kasir (POS) | Grid produk, cari/scan kode (Enter), filter kategori, keranjang, diskon, metode Tunai/QRIS/Transfer, kembalian, pintasan `/` dan `F9` | Admin, Kasir |
| Cetak struk | Struk thermal 80mm, cetak via browser | Admin, Kasir |
| Riwayat transaksi | Filter tanggal & invoice, detail, cetak ulang (kasir hanya melihat miliknya) | Admin, Kasir |
| Data produk | CRUD, kategori, harga, stok minimum, status aktif | Admin |
| Kategori | CRUD | Admin |
| Stok | Stok masuk/keluar/opname + riwayat pergerakan (otomatis berkurang saat penjualan) | Admin |
| Laporan penjualan | Filter periode (harian), rekap per hari, produk terlaris, metode bayar, **PDF** & **Excel (CSV)** | Admin |
| Pengguna | CRUD admin/kasir | Admin |

Keamanan: validasi server-side, proteksi CSRF, hash password, middleware role, transaksi database dengan
`lockForUpdate` (mencegah stok minus/oversell), harga dihitung ulang di server.

## Akun Contoh
| Role | Email | Password |
|---|---|---|
| Admin | admin@pos.test | password |
| Kasir | kasir@pos.test | password |

## Instalasi
Syarat: PHP 8.2+, Composer, MySQL/MariaDB (XAMPP), Git.

```bash
# 1. Buat project Laravel baru
composer create-project laravel/laravel pos-kasir
cd pos-kasir

# 2. Package PDF
composer require barryvdh/laravel-dompdf

# 3. Salin SELURUH isi folder project ini (routes, app, config, database, resources, public, .env.example, README.md)
#    ke folder pos-kasir, pilih "timpa/replace" bila diminta.

# 4. Konfigurasi
copy .env.example .env        # Linux/Mac: cp .env.example .env
php artisan key:generate
# Buat database kosong "pos_kasir" di phpMyAdmin, lalu sesuaikan DB_PORT/DB_PASSWORD di .env
# (default .env.example memakai port MySQL 3307, ubah ke 3306 bila perlu)

# 5. Migrasi + data contoh
php artisan migrate --seed

# 6. Jalankan
php artisan serve
```
Buka http://localhost:8000

## Struktur Database
`users` (role, is_active) · `categories` · `products` · `stock_movements` · `sales` · `sale_items`
Relasi: categories 1—N products · sales 1—N sale_items · products 1—N stock_movements · users 1—N sales.

## Catatan
- Aset front-end (Bootstrap, Chart.js, SweetAlert2) dimuat lewat CDN, jadi **tidak perlu** `npm install`/`npm run build`; butuh koneksi internet.
- Zona waktu diatur lewat `APP_TIMEZONE=Asia/Jakarta` (Laravel 11+). Untuk Laravel 10 ubah `timezone` di `config/app.php`.
- Penggunaan AI dalam pembuatan project ini wajib dicantumkan di laporan.
