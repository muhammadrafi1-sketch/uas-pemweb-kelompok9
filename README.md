# iSecond - Marketplace iPhone Bekas

Aplikasi web untuk jual beli iPhone bekas. Dibuat menggunakan Laravel 13, MySQL, Tailwind CSS, Alpine.js, dan Vite sebagai proyek UAS Pemrograman Web Kelompok 9.

## Fitur

- Landing page dengan ringkasan katalog dan navigasi utama
- Katalog produk dengan pencarian, filter kategori/kondisi, dan pagination
- Pencarian global (produk, pesanan, pengguna)
- Manajemen produk, kategori, pengguna, pembayaran, dan ulasan
- Alur transaksi: pengajuan pesanan, upload bukti pembayaran, verifikasi admin, pembatalan, dan riwayat status
- Riwayat transaksi dengan filter tanggal dan status
- Ulasan produk dari pembeli
- QR Code pada halaman detail transaksi
- Dark mode dan tampilan responsif
- Upload foto produk dan foto profil

## Role Pengguna

| Role | Hak akses |
| --- | --- |
| Superadmin | Kelola pengguna, produk, kategori, pembayaran, pesanan, ulasan |
| Admin | Kelola produk, kategori, pembayaran, pesanan, ulasan |
| Pembeli | Lihat katalog, membuat pesanan, upload bukti bayar, beri ulasan |

## Akun Demo

Semua akun menggunakan password `password`.

| Role | Username |
| --- | --- |
| Superadmin | `superadmin` |
| Admin | `admin`, `admin2` |
| Pembeli | `buyer` |

## Dokumentasi Database

Semua dokumen database dikumpulkan di folder [`docs/database/`](docs/database/).

- [ERD (Entity Relationship Diagram)](docs/database/ERD.md)
- [TRD (Tabel Relasi Database dan Kamus Data)](docs/database/TRD.md)
- Gambar ERD: [PNG](docs/database/erd.png) / [SVG](docs/database/erd.svg)
- Gambar TRD: [Tabel Relasi (PNG)](docs/database/trd.png), [Kamus Data 1 (PNG)](docs/database/trd-kamus-data-1.png), [Kamus Data 2 (PNG)](docs/database/trd-kamus-data-2.png)

## Instalasi

Pastikan PHP >= 8.3, Composer, Node.js, dan MySQL sudah terpasang.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Buat database `iphonestore_kelompok9` di MySQL, sesuaikan konfigurasi database pada `.env`, lalu jalankan:

```bash
php artisan migrate:fresh --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Aplikasi dapat dibuka di `http://127.0.0.1:8000`.

## Testing

```bash
php artisan test
```
