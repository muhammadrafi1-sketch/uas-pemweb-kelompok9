---
title: "Ringkasan Asistensi Minggu 3 — iSecond"
subtitle: "Marketplace iPhone Bekas | UAS Pemrograman Web Kelompok 9 | Tanggal: ...................."
---

**Stack:** Laravel 13 · MySQL · Blade · Tailwind CSS · Alpine.js · Vite — branch `frontend-dev`
**Anggota & tugas:** 1. ....................  2. ....................  3. ....................

## Status Pengerjaan

| Fitur | Status | Bukti |
| --- | --- | --- |
| Autentikasi + 3 role (superadmin/admin/buyer) | Selesai | `routes/auth.php`, middleware role |
| Katalog: pencarian, filter, pagination | Selesai | `HomeController`, `ProductController` |
| CRUD produk & kategori + upload foto | Selesai | `ProductController`, `CategoryController` |
| Alur pesanan + riwayat status | Selesai | `OrderController` |
| Upload bukti bayar + verifikasi admin | Selesai | `PaymentController` |
| Ulasan pembeli + manajemen pengguna | Selesai | `ReviewController`, `UserController` |
| Pencarian global (produk/pesanan/pengguna) | Selesai | `SearchController` |
| Dokumentasi database (ERD, TRD, kamus data) | Selesai | `docs/database/` |
| Pengujian otomatis | 72 test lulus | `tests/Feature/` |

## Database

7 tabel bisnis: `users`, `categories`, `products`, `orders`, `payments`, `order_status_histories`, `reviews` (+ tabel bawaan Laravel).

Relasi: `categories`→`products` (1:N) · `products`→`orders` (1:N) · `orders`→`payments` (1:N) · `orders`→`order_status_histories` (1:N) · `orders`→`reviews` (1:1) · `users`→`products`/`orders`/`reviews` (1:N).

**Akun demo** (password `password`): `superadmin` · `admin`, `admin2` · `buyer`.
**Data awal:** 8 kategori, 35 produk, 20 pesanan, 19 pembayaran, 15 ulasan.
**Pengujian:** `php artisan test` → 72 lulus, 228 assertion (8,33 detik).

## Hal yang Dimintakan Arahan

1. Apakah 7 tabel + relasi di atas sudah memenuhi syarat minimal UAS?
2. Kolom `seller_id` di `products`/`orders`/`reviews` merujuk ke akun admin pengelola, bukan penjual terpisah — penamaan ini dapat diterima atau perlu diganti?
3. `reviews.order_id` UNIQUE (1 pesanan = 1 ulasan) — sesuai kebutuhan?
4. `storage`, `color`, `condition_grade` masih varchar, bukan tabel master — perlu dinormalisasi?
5. Role sederhana (3 role) atau diharapkan memakai sistem permission (mis. Spatie)?
6. Dokumentasi ERD + TRD + kamus data sudah cukup, atau perlu use case / DFD?
7. Bobot penilaian lebih ke fitur, kualitas kode, UI, atau pengujian?

## Rencana Berikutnya

- ..........................................
- ..........................................

## Catatan Arahan Dosen

> ....................................................................................
>
> ....................................................................................
>
> ....................................................................................
