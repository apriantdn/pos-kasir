# Toko Berkah POS — Aplikasi Kasir (POS) Toko/Kafe

Projek Akhir Pemrograman Web 2 (22TIF0433) — S1 Teknik Informatika, Universitas Pamulang.
Nama: Aprian Tri Dwinanta · NIM 231011400909 · Kelas 06TPLP022

Repositori: https://github.com/apriantdn/pos-kasir

## Deskripsi
Aplikasi web kasir (Point of Sale) berbasis **Laravel + MySQL** untuk toko/kafe: kelola produk & stok,
transaksi penjualan interaktif, cetak struk, dan laporan penjualan harian (PDF/Excel).
Tampilan: Bootstrap 5 + JavaScript (fetch/AJAX, Chart.js, SweetAlert2), responsif dan mendukung mode gelap.


## Akun Contoh
| Admin | admin@pos.test | password |
| Kasir | kasir@pos.test | password |

## Instalasi dari GitHub
Syarat: PHP 8.2+, Composer, MySQL/MariaDB (XAMPP), Git.

```bash
# 1. Clone repositori
git clone https://github.com/apriantdn/pos-kasir.git
cd pos-kasir

# 2. Install dependency (folder vendor tidak disertakan di repositori)
composer install

# 3. Konfigurasi environment
copy .env.example .env        # Linux/Mac: cp .env.example .env
php artisan key:generate

# 4. Buat database kosong "pos_kasir" di phpMyAdmin, lalu sesuaikan DB_PORT/DB_PASSWORD di .env
#    (default .env.example memakai port MySQL 3307, ubah ke 3306 bila perlu)

# 5. Migrasi + data contoh
php artisan migrate --seed

# 6. Jalankan
php artisan serve
```
Buka http://localhost:8000


### Alur Kerja Git
```bash
git status                      # cek perubahan
git add .                       # tandai semua perubahan
git commit -m "pesan commit"    # simpan perubahan
git push                        # kirim ke GitHub
git pull                        # ambil perubahan terbaru
```

Format pesan commit yang dipakai:

| Awalan | Dipakai untuk | Contoh |
|---|---|---|
| `feat:` | Fitur baru | `feat: tambah laporan penjualan PDF` |
| `fix:` | Perbaikan bug | `fix: stok minus saat checkout` |
| `docs:` | Dokumentasi | `docs: tambah dokumentasi github` |
| `refactor:` | Perapian kode | `refactor: pisahkan query laporan` |


## Instalasi dari Nol (tanpa clone)
Bila hanya memiliki berkas zip (bukan repositori):
```bash
composer create-project laravel/laravel pos-kasir
cd pos-kasir
composer require barryvdh/laravel-dompdf
# Salin SELURUH isi folder project (routes, app, config, database, resources, public, .env.example, README.md)
# ke folder pos-kasir, pilih "timpa/replace" bila diminta.
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Struktur Database
`users` (role, is_active) · `categories` · `products` · `stock_movements` · `sales` · `sale_items`
Relasi: categories 1—N products · sales 1—N sale_items · products 1—N stock_movements · users 1—N sales.

## Catatan
- Aset front-end (Bootstrap, Chart.js, SweetAlert2) dimuat lewat CDN, jadi **tidak perlu** `npm install`/`npm run build`; butuh koneksi internet.
- Zona waktu diatur lewat `APP_TIMEZONE=Asia/Jakarta` (Laravel 11+). Untuk Laravel 10 ubah `timezone` di `config/app.php`.
- Penggunaan AI dalam pembuatan project ini wajib dicantumkan di laporan.