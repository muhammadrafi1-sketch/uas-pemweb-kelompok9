---
title: "Ringkasan Asistensi Minggu 3"
subtitle: "iSecond — Marketplace iPhone Bekas | UAS Pemrograman Web Kelompok 9"
date: "Tanggal asistensi: ...................."
---

# 1. Identitas Proyek

| Item | Keterangan |
| --- | --- |
| Nama aplikasi | iSecond — Marketplace iPhone Bekas |
| Stack | Laravel 13, MySQL, Blade, Tailwind CSS, Alpine.js, Vite |
| Repository | branch `frontend-dev` |
| Anggota | 1. ....................  2. ....................  3. .................... |
| Pembagian tugas | .................... |

# 2. Status Pengerjaan

| No | Fitur | Status | Bukti / Lokasi |
| --- | --- | --- | --- |
| 1 | Autentikasi + 3 role (superadmin, admin, buyer) | Selesai | `app/Http/Middleware`, `routes/auth.php` |
| 2 | Landing page + katalog (cari, filter, pagination) | Selesai | `HomeController`, `ProductController` |
| 3 | CRUD produk & kategori + upload foto | Selesai | `ProductController`, `CategoryController` |
| 4 | Alur pesanan (buat, batal, riwayat status) | Selesai | `OrderController`, `order_status_histories` |
| 5 | Upload bukti bayar + verifikasi admin | Selesai | `PaymentController` |
| 6 | Ulasan pembeli | Selesai | `ReviewController` |
| 7 | Manajemen pengguna (superadmin) | Selesai | `UserController` |
| 8 | Pencarian global (produk/pesanan/pengguna) | Selesai | `SearchController` |
| 9 | Dokumentasi database (ERD, TRD, kamus data) | Selesai | `docs/database/` |
| 10 | Pengujian otomatis | 72 test lulus | `tests/Feature/` |

# 3. Ringkasan Database

7 tabel bisnis + tabel bawaan Laravel (`users`, `sessions`, `cache`, `jobs`, dst).

| Tabel | Fungsi |
| --- | --- |
| `users` | Akun dengan role superadmin / admin / buyer |
| `categories` | Kategori seri iPhone |
| `products` | Data unit iPhone bekas |
| `orders` | Transaksi pemesanan |
| `payments` | Bukti bayar + hasil verifikasi |
| `order_status_histories` | Riwayat perubahan status pesanan |
| `reviews` | Ulasan pembeli (1 order = 1 ulasan) |

Relasi utama: `categories` → `products` (1:N), `products` → `orders` (1:N), `orders` → `payments` (1:N), `orders` → `order_status_histories` (1:N), `orders` → `reviews` (1:1), `users` → `products`/`orders`/`reviews` (1:N).

# 4. Akun Demo (password: `password`)

| Role | Username |
| --- | --- |
| Superadmin | `superadmin` |
| Admin | `admin`, `admin2` |
| Pembeli | `buyer` |

Data awal: 8 kategori, 35 produk, 20 pesanan, 19 pembayaran, 15 ulasan.

# 5. Hasil Pengujian

`php artisan test` → **72 test lulus, 228 assertion** (8,33 detik). Cakupan: alur pesanan, verifikasi pembayaran, CRUD produk, hak akses per role, profil, serta autentikasi.

# 6. Hal yang Dimintakan Arahan Dosen

1. **Desain ERD**: apakah 7 tabel dan relasi saat ini sudah memenuhi syarat minimal UAS?
2. **Kolom `seller_id`** pada `products`, `orders`, dan `reviews` merujuk ke akun admin pengelola (bukan penjual terpisah) — apakah penamaan ini dapat diterima atau sebaiknya diganti?
3. **`reviews.order_id` UNIQUE** (satu pesanan hanya satu ulasan) — sesuai kebutuhan atau perlu multi-ulasan?
4. **Normalisasi**: `storage`, `color`, `condition_grade` masih varchar, bukan tabel master — apakah perlu dinormalisasi?
5. **Role**: cukup 3 role sederhana, atau diharapkan memakai sistem permission (mis. Spatie)?
6. **Dokumentasi**: apakah ERD + TRD + kamus data sudah cukup, atau perlu tambahan use case / DFD?
7. **Penilaian**: bobot penilaian lebih ditekankan pada fitur, kualitas kode, UI, atau pengujian?

# 7. Rencana Minggu Berikutnya

- ....................
- ....................
- ....................

# 8. Catatan Arahan Dosen

> ..........................................................................................
>
> ..........................................................................................
>
> ..........................................................................................
>
> ..........................................................................................
