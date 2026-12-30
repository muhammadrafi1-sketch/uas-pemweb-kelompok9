---
title: "Laporan Proyek iCell - Kelompok 9"
subtitle: "Marketplace iPhone Bekas | UAS Pemrograman Web Kelompok 9"
---

**Teknologi:** Laravel 13, MySQL, Blade, Tailwind CSS, Alpine.js, dan Vite.

## Ringkasan Aplikasi

iCell adalah marketplace untuk jual beli iPhone bekas. Pembeli bisa lihat katalog, cari produk, pesan unit, upload bukti pembayaran, dan memberi ulasan. Pengelola mengatur produk, memproses pesanan, memverifikasi pembayaran, dan memoderasi ulasan sesuai role masing-masing.

## Fitur yang Dikerjakan

- Autentikasi dan 4 role pengguna (`routes/auth.php`, model `User`, gate di `AppServiceProvider`).
- Katalog produk dengan pencarian, filter, dan pagination (`HomeController`, `ProductController`).
- Pencarian global untuk produk dan pesanan (`SearchController`).
- CRUD pengguna, kategori, produk, pembayaran, dan ulasan.
- Alur pesanan dan riwayat status (`OrderController`, `OrderStatusHistory`).
- Upload bukti bayar dan verifikasi oleh admin (`PaymentController`).
- Filter riwayat transaksi berdasarkan tanggal dan status.
- Dokumentasi database di `docs/database/`.
- Feature test di `tests/Feature/`.

## Role dan Hak Akses

- Superadmin: kelola pengguna dan kategori, hapus permanen produk/ulasan/pembayaran yang ditolak, ditambah semua akses admin.
- Admin: kelola produk, proses pesanan, verifikasi pembayaran, moderasi ulasan.
- Moderator: moderasi ulasan dan lihat data pesanan, tanpa bisa ubah status.
- Pembeli: lihat katalog, buat pesanan, upload bukti pembayaran, beri ulasan.

## Fitur Tambahan

1. QR Code di halaman detail pesanan, pakai package `simplesoftwareio/simple-qrcode`.
2. Dark Mode pakai class `dark:` Tailwind CSS, preferensi tema disimpan di `localStorage`.
3. Upload file (foto profil, gambar produk, bukti pembayaran) pakai `Storage::disk('public')->putFile(...)`.
4. Validasi form dipisah ke class Form Request untuk registrasi, login, produk, pesanan, pembayaran, ulasan, dan profil.

## Database

Database MySQL `iphonestore_kelompok9` punya 7 tabel utama: `users`, `categories`, `products`, `orders`, `payments`, `order_status_histories`, dan `reviews`. Semua tabel utama memakai primary key dan relasi foreign key.

Relasinya:

- `categories` ke `products`
- `users` ke `products`, `orders`, dan `reviews`
- `products` ke `orders` dan `reviews`
- `orders` ke `payments`, `order_status_histories`, dan `reviews`

Data awal dibuat lewat `DatabaseSeeder`: 8 kategori, 47 produk, 20 pesanan, 19 pembayaran, dan 15 ulasan. Seeder juga membuat akun superadmin, admin, moderator, pembeli, dan 14 pembeli tambahan.

Akun demo (password `password`):

- Superadmin: `superadmin` / `superadmin@icell.com`
- Admin: `admin` / `admin@icell.com`
- Moderator: `moderator` / `moderator@icell.com`
- Pembeli: `buyer` / `buyer@icell.com`

## Pengujian

Pengujian dijalankan dengan `php artisan test`. Feature test mencakup alur registrasi/login, katalog, produk, pesanan, pembayaran, ulasan, dan pembatasan akses tiap role.
