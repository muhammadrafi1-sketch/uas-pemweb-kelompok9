---
title: "Laporan Proyek iCell - Kelompok 9"
subtitle: "Marketplace iPhone Bekas | UAS Pemrograman Web Kelompok 9"
---

**Teknologi:** Laravel 13, MySQL, Blade, Tailwind CSS, Alpine.js, dan Vite.

## Ringkasan Aplikasi

iCell adalah aplikasi marketplace untuk jual beli iPhone bekas. Pembeli dapat melihat katalog, mencari produk, memesan unit, mengunggah bukti pembayaran, dan memberikan ulasan. Pengelola dapat mengatur produk, memproses pesanan, memverifikasi pembayaran, serta memoderasi ulasan sesuai role masing-masing.

## Fitur yang Dikerjakan

| Fitur | Implementasi |
| --- | --- |
| Autentikasi dan 4 role pengguna | `routes/auth.php`, `User`, gate di `AppServiceProvider` |
| Katalog: pencarian, filter, pagination | `HomeController`, `ProductController` |
| Pencarian global produk dan pesanan | `SearchController` |
| CRUD pengguna, kategori, produk, pembayaran, dan ulasan | `UserController`, `CategoryController`, `ProductController`, `PaymentController`, `ReviewController` |
| Alur pesanan dan riwayat status | `OrderController`, `OrderStatusHistory` |
| Upload bukti bayar dan verifikasi admin | `PaymentController` |
| Filter riwayat transaksi berdasarkan tanggal dan status | `OrderController`, `PaymentController` |
| Dokumentasi database | `docs/database/` |
| Pengujian fitur | `tests/Feature/` |

## Role dan Hak Akses

| Role | Hak akses |
| --- | --- |
| Superadmin | Mengelola pengguna dan kategori, menghapus permanen produk/ulasan/pembayaran ditolak, serta seluruh akses admin |
| Admin | Mengelola produk, memproses pesanan, memverifikasi pembayaran, dan memoderasi ulasan |
| Moderator | Memoderasi ulasan dan melihat data pesanan tanpa mengubah status |
| Pembeli | Melihat katalog, membuat pesanan, mengunggah bukti pembayaran, dan memberi ulasan |

## Fitur Tambahan

1. **QR Code:** halaman detail pesanan menampilkan QR transaksi menggunakan package `simplesoftwareio/simple-qrcode`.
2. **Dark Mode:** memakai class `dark:` Tailwind CSS dan menyimpan preferensi tema di `localStorage`.
3. **File Upload dengan Storage Facade:** foto profil, gambar produk, dan bukti pembayaran disimpan dengan `Storage::disk('public')->putFile(...)`.
4. **Form Request Validation:** validasi form registrasi, login, produk, pesanan, pembayaran, ulasan, dan profil dipisahkan ke class Form Request.

## Database

Database MySQL `iphonestore_kelompok9` memiliki 7 tabel utama: `users`, `categories`, `products`, `orders`, `payments`, `order_status_histories`, dan `reviews`. Setiap tabel memakai primary key dan memiliki relasi foreign key sesuai fungsi masing-masing.

Relasi utama:

- `categories` ke `products`
- `users` ke `products`, `orders`, dan `reviews`
- `products` ke `orders` dan `reviews`
- `orders` ke `payments`, `order_status_histories`, dan `reviews`

Data awal dibuat melalui `DatabaseSeeder`: 8 kategori, 47 produk, 20 pesanan, 19 pembayaran, dan 15 ulasan. Seeder juga membuat akun superadmin, admin, moderator, pembeli, dan 14 akun pembeli tambahan.

**Akun demo** (password `password`):

| Role | Username | Email |
| --- | --- | --- |
| Superadmin | `superadmin` | `superadmin@icell.com` |
| Admin | `admin` | `admin@icell.com` |
| Moderator | `moderator` | `moderator@icell.com` |
| Pembeli | `buyer` | `buyer@icell.com` |

## Pengujian

Pengujian dijalankan dengan `php artisan test`. Feature test mencakup alur registrasi/login, katalog, produk, pesanan, pembayaran, ulasan, dan pembatasan akses setiap role.
