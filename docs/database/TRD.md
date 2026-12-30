# TRD (Tabel Relasi Database) - iCell

Dokumen ini berisi daftar relasi antar tabel dan kamus data database `iphonestore_kelompok9` (MySQL) yang digunakan aplikasi iCell.

## Versi Gambar (PNG)

TRD tersedia dalam bentuk gambar agar mudah dimasukkan ke laporan:

- [Halaman 1 - Tabel Relasi Database, Primary Key, Unique, dan Index](trd.png) ([SVG](trd.svg))
- [Halaman 2 - Kamus Data: users, categories, products, orders](trd-kamus-data-1.png) ([SVG](trd-kamus-data-1.svg))
- [Halaman 3 - Kamus Data: payments, order_status_histories, reviews](trd-kamus-data-2.png) ([SVG](trd-kamus-data-2.svg))

## 1. Ringkasan Database

- DBMS: MySQL / MariaDB
- Nama database: `iphonestore_kelompok9`
- Tabel utama: 7 tabel (`users`, `categories`, `products`, `orders`, `payments`, `order_status_histories`, `reviews`)
- Tabel sistem Laravel: 7 tabel (`password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`)

## 2. Tabel Relasi Database

| No | Tabel Induk (PK) | Tabel Anak (FK) | Nama Foreign Key | Kardinalitas | ON DELETE | Keterangan |
| --- | --- | --- | --- | --- | --- | --- |
| 1 | `categories.id` | `products.category_id` | `category_id` | 1 : N | RESTRICT | Satu kategori memiliki banyak produk. |
| 2 | `users.id` | `products.seller_id` | `seller_id` | 1 : N | RESTRICT | Satu admin/superadmin mengelola banyak produk. |
| 3 | `users.id` | `orders.buyer_id` | `buyer_id` | 1 : N | RESTRICT | Satu pembeli dapat membuat banyak pesanan. |
| 4 | `users.id` | `orders.seller_id` | `seller_id` | 1 : N | RESTRICT | Satu admin pengelola dapat menerima banyak pesanan. |
| 5 | `products.id` | `orders.product_id` | `product_id` | 1 : N | RESTRICT | Satu produk dapat memiliki riwayat pesanan. |
| 6 | `orders.id` | `payments.order_id` | `order_id` | 1 : N | CASCADE | Satu pesanan dapat memiliki beberapa data pembayaran (upload ulang). |
| 7 | `users.id` | `payments.verified_by` | `verified_by` | 1 : N (opsional) | SET NULL | Admin yang memverifikasi pembayaran; boleh kosong. |
| 8 | `orders.id` | `order_status_histories.order_id` | `order_id` | 1 : N | CASCADE | Satu pesanan memiliki banyak riwayat status. |
| 9 | `users.id` | `order_status_histories.changed_by` | `changed_by` | 1 : N (opsional) | SET NULL | Pengguna yang mengubah status; boleh kosong. |
| 10 | `orders.id` | `reviews.order_id` | `order_id` | 1 : 1 | CASCADE | Satu pesanan hanya boleh memiliki satu ulasan (UNIQUE). |
| 11 | `users.id` | `reviews.reviewer_id` | `reviewer_id` | 1 : N | RESTRICT | Satu pembeli dapat menulis banyak ulasan. |
| 12 | `users.id` | `reviews.seller_id` | `seller_id` | 1 : N | RESTRICT | Satu admin pengelola dapat menerima banyak ulasan. |
| 13 | `products.id` | `reviews.product_id` | `product_id` | 1 : N | CASCADE | Satu produk dapat memiliki banyak ulasan. |

## 3. Primary Key, Unique, dan Index

| Tabel | Primary Key | Unique | Index |
| --- | --- | --- | --- |
| `users` | `id` | `username`, `email` | - |
| `categories` | `id` | `slug` | - |
| `products` | `id` | `slug` | `(status, created_at)` |
| `orders` | `id` | `order_number` | `(status, created_at)` |
| `payments` | `id` | - | `(status, created_at)` |
| `order_status_histories` | `id` | - | `(order_id, created_at)` |
| `reviews` | `id` | `order_id` | `(product_id, is_visible)` |

## 4. Kamus Data

### 4.1 Tabel `users`

| Kolom | Tipe Data | Null | Key / Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | Tidak | PK, AUTO_INCREMENT | - | ID pengguna |
| `name` | VARCHAR(255) | Tidak | - | - | Nama lengkap |
| `username` | VARCHAR(191) | Tidak | UNIQUE | - | Username untuk login |
| `email` | VARCHAR(191) | Tidak | UNIQUE | - | Email pengguna |
| `email_verified_at` | TIMESTAMP | Ya | - | NULL | Waktu verifikasi email |
| `password` | VARCHAR(255) | Tidak | - | - | Password ter-hash |
| `role` | VARCHAR(255) | Tidak | - | `buyer` | Role: `superadmin`, `admin`, `moderator`, `buyer` |
| `phone` | VARCHAR(20) | Ya | - | NULL | Nomor telepon |
| `address` | TEXT | Ya | - | NULL | Alamat |
| `photo_path` | VARCHAR(255) | Ya | - | NULL | Path foto profil |
| `is_active` | BOOLEAN | Tidak | - | `true` | Status aktif akun |
| `remember_token` | VARCHAR(100) | Ya | - | NULL | Token remember me |
| `created_at` | TIMESTAMP | Ya | - | NULL | Waktu dibuat |
| `updated_at` | TIMESTAMP | Ya | - | NULL | Waktu diperbarui |

### 4.2 Tabel `categories`

| Kolom | Tipe Data | Null | Key / Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | Tidak | PK, AUTO_INCREMENT | - | ID kategori |
| `name` | VARCHAR(255) | Tidak | - | - | Nama kategori |
| `slug` | VARCHAR(255) | Tidak | UNIQUE | - | Slug kategori |
| `description` | TEXT | Ya | - | NULL | Deskripsi kategori |
| `icon` | VARCHAR(255) | Ya | - | NULL | Nama/ikon kategori |
| `is_active` | BOOLEAN | Tidak | - | `true` | Status aktif kategori |
| `created_at` | TIMESTAMP | Ya | - | NULL | Waktu dibuat |
| `updated_at` | TIMESTAMP | Ya | - | NULL | Waktu diperbarui |

### 4.3 Tabel `products`

| Kolom | Tipe Data | Null | Key / Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | Tidak | PK, AUTO_INCREMENT | - | ID produk |
| `category_id` | BIGINT UNSIGNED | Tidak | FK ke `categories.id` (RESTRICT) | - | Kategori produk |
| `seller_id` | BIGINT UNSIGNED | Tidak | FK ke `users.id` (RESTRICT) | - | Admin/superadmin pengelola produk |
| `name` | VARCHAR(255) | Tidak | - | - | Nama produk |
| `slug` | VARCHAR(255) | Tidak | UNIQUE | - | Slug produk |
| `description` | TEXT | Tidak | - | - | Deskripsi produk |
| `price` | DECIMAL(12,2) | Tidak | - | - | Harga produk |
| `condition_grade` | VARCHAR(20) | Tidak | - | - | Kondisi: `like_new`, `good`, `fair` |
| `storage` | VARCHAR(20) | Tidak | - | - | Kapasitas penyimpanan |
| `color` | VARCHAR(50) | Tidak | - | - | Warna produk |
| `battery_health` | TINYINT UNSIGNED | Tidak | - | - | Kesehatan baterai (1-100%) |
| `image_path` | VARCHAR(255) | Ya | - | NULL | Path foto produk |
| `status` | VARCHAR(20) | Tidak | - | `available` | Status: `available`, `reserved`, `sold`, `archived` |
| `created_at` | TIMESTAMP | Ya | - | NULL | Waktu dibuat |
| `updated_at` | TIMESTAMP | Ya | - | NULL | Waktu diperbarui |

### 4.4 Tabel `orders`

| Kolom | Tipe Data | Null | Key / Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | Tidak | PK, AUTO_INCREMENT | - | ID pesanan |
| `order_number` | VARCHAR(255) | Tidak | UNIQUE | - | Nomor pesanan |
| `buyer_id` | BIGINT UNSIGNED | Tidak | FK ke `users.id` (RESTRICT) | - | Pembeli yang memesan |
| `seller_id` | BIGINT UNSIGNED | Tidak | FK ke `users.id` (RESTRICT) | - | Admin pengelola produk |
| `product_id` | BIGINT UNSIGNED | Tidak | FK ke `products.id` (RESTRICT) | - | Produk yang dipesan |
| `shipping_address` | TEXT | Tidak | - | - | Alamat pengiriman |
| `shipping_cost` | DECIMAL(12,2) | Tidak | - | `0.00` | Biaya pengiriman |
| `total_price` | DECIMAL(12,2) | Tidak | - | - | Total harga pesanan |
| `status` | VARCHAR(30) | Tidak | - | `pending_payment` | Status pesanan (lihat daftar domain) |
| `notes` | TEXT | Ya | - | NULL | Catatan untuk admin |
| `ordered_at` | TIMESTAMP | Ya | - | NULL | Waktu pemesanan |
| `created_at` | TIMESTAMP | Ya | - | NULL | Waktu dibuat |
| `updated_at` | TIMESTAMP | Ya | - | NULL | Waktu diperbarui |

### 4.5 Tabel `payments`

| Kolom | Tipe Data | Null | Key / Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | Tidak | PK, AUTO_INCREMENT | - | ID pembayaran |
| `order_id` | BIGINT UNSIGNED | Tidak | FK ke `orders.id` (CASCADE) | - | Pesanan yang dibayar |
| `payment_method` | VARCHAR(30) | Tidak | - | - | Metode: `bank_transfer`, `ewallet`, `cod` |
| `amount` | DECIMAL(12,2) | Tidak | - | - | Nominal pembayaran |
| `proof_path` | VARCHAR(255) | Ya | - | NULL | Path bukti pembayaran |
| `status` | VARCHAR(20) | Tidak | - | `pending` | Status: `pending`, `verified`, `rejected` |
| `paid_at` | TIMESTAMP | Ya | - | NULL | Waktu pembayaran |
| `verified_by` | BIGINT UNSIGNED | Ya | FK ke `users.id` (SET NULL) | NULL | Admin yang memverifikasi |
| `verified_at` | TIMESTAMP | Ya | - | NULL | Waktu verifikasi |
| `rejection_reason` | TEXT | Ya | - | NULL | Alasan penolakan |
| `created_at` | TIMESTAMP | Ya | - | NULL | Waktu dibuat |
| `updated_at` | TIMESTAMP | Ya | - | NULL | Waktu diperbarui |

### 4.6 Tabel `order_status_histories`

| Kolom | Tipe Data | Null | Key / Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | Tidak | PK, AUTO_INCREMENT | - | ID riwayat status |
| `order_id` | BIGINT UNSIGNED | Tidak | FK ke `orders.id` (CASCADE) | - | Pesanan terkait |
| `changed_by` | BIGINT UNSIGNED | Ya | FK ke `users.id` (SET NULL) | NULL | Pengguna yang mengubah status |
| `status` | VARCHAR(30) | Tidak | - | - | Status pesanan setelah perubahan |
| `notes` | TEXT | Ya | - | NULL | Catatan perubahan status |
| `created_at` | TIMESTAMP | Ya | - | NULL | Waktu dibuat |
| `updated_at` | TIMESTAMP | Ya | - | NULL | Waktu diperbarui |

### 4.7 Tabel `reviews`

| Kolom | Tipe Data | Null | Key / Constraint | Default | Keterangan |
| --- | --- | --- | --- | --- | --- |
| `id` | BIGINT UNSIGNED | Tidak | PK, AUTO_INCREMENT | - | ID ulasan |
| `order_id` | BIGINT UNSIGNED | Tidak | FK ke `orders.id` (CASCADE), UNIQUE | - | Pesanan yang diulas (1 pesanan = 1 ulasan) |
| `reviewer_id` | BIGINT UNSIGNED | Tidak | FK ke `users.id` (RESTRICT) | - | Pembeli yang menulis ulasan |
| `seller_id` | BIGINT UNSIGNED | Tidak | FK ke `users.id` (RESTRICT) | - | Admin pengelola yang menerima ulasan |
| `product_id` | BIGINT UNSIGNED | Tidak | FK ke `products.id` (CASCADE) | - | Produk yang diulas |
| `rating` | TINYINT UNSIGNED | Tidak | - | - | Rating 1-5 |
| `comment` | TEXT | Ya | - | NULL | Komentar ulasan |
| `is_visible` | BOOLEAN | Tidak | - | `true` | Status tampil di katalog |
| `created_at` | TIMESTAMP | Ya | - | NULL | Waktu dibuat |
| `updated_at` | TIMESTAMP | Ya | - | NULL | Waktu diperbarui |

## 5. Nilai Domain (Enum)

| Tabel | Kolom | Nilai yang Diizinkan |
| --- | --- | --- |
| `users` | `role` | `superadmin`, `admin`, `moderator`, `buyer` |
| `products` | `condition_grade` | `like_new`, `good`, `fair` |
| `products` | `status` | `available`, `reserved`, `sold`, `archived` |
| `orders` | `status` | `pending_payment`, `waiting_verification`, `paid`, `processing`, `shipped`, `completed`, `cancelled` |
| `payments` | `payment_method` | `bank_transfer`, `ewallet`, `cod` |
| `payments` | `status` | `pending`, `verified`, `rejected` |
| `reviews` | `rating` | 1 sampai 5 |

## 6. Tabel Sistem Laravel

| Tabel | Fungsi |
| --- | --- |
| `password_reset_tokens` | Menyimpan token reset password. |
| `sessions` | Menyimpan session pengguna. |
| `cache` | Menyimpan data cache aplikasi. |
| `cache_locks` | Menyimpan lock cache. |
| `jobs` | Antrean job Laravel. |
| `job_batches` | Data batch job. |
| `failed_jobs` | Job yang gagal dijalankan. |
