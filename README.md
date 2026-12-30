# iCell - Marketplace iPhone Bekas

iCell adalah aplikasi web jual beli iPhone bekas untuk tugas UAS Pemrograman Web Kelompok 9. Aplikasi dibangun dengan Laravel 13, MySQL, Blade, Tailwind CSS, Alpine.js, dan Vite.

## Fitur

- Login dan registrasi pengguna dengan validasi username dan email unik.
- Landing page yang menampilkan ringkasan katalog dan navigasi utama.
- Katalog produk dengan pencarian, filter kategori/kondisi, dan pagination.
- Pencarian global untuk produk dan pesanan.
- CRUD pengguna, kategori, produk, pembayaran, dan ulasan.
- Alur transaksi: pengajuan pesanan, upload bukti pembayaran, verifikasi admin, pembatalan, dan riwayat status.
- Riwayat transaksi dengan filter tanggal dan status.
- Ulasan pembeli untuk pesanan yang sudah selesai.
- Modal konfirmasi untuk aksi penting.
- Tampilan responsif dan dark mode.

## Role Pengguna

| Role | Hak akses |
| --- | --- |
| Superadmin | Semua akses admin, kelola pengguna dan kategori, serta hapus permanen produk, ulasan, dan pembayaran yang ditolak |
| Admin | Kelola produk, proses pesanan, verifikasi pembayaran, dan moderasi ulasan |
| Moderator | Moderasi ulasan dan melihat data pesanan tanpa mengubah status |
| Pembeli | Lihat katalog, membuat pesanan, upload bukti pembayaran, dan memberi ulasan |

## Fitur Tambahan

1. **QR Code** - halaman detail pesanan menampilkan QR transaksi menggunakan package `simplesoftwareio/simple-qrcode` (`resources/views/orders/show.blade.php`).
2. **Dark Mode** - menggunakan class `dark:` Tailwind CSS dan menyimpan pilihan tema di `localStorage` (`resources/views/components/theme-toggle.blade.php`, `resources/views/layouts/app.blade.php`).
3. **File Upload dengan Storage Facade** - foto profil, gambar produk, dan bukti pembayaran disimpan melalui `Storage::disk('public')->putFile(...)` (`ProfileController`, `ProductController`, `PaymentController`).
4. **Form Request Validation** - validasi registrasi, login, produk, pesanan, pembayaran, ulasan, dan profil dipisahkan ke class Form Request di `app/Http/Requests/`.

## Akun Demo

Semua akun menggunakan password `password`.

| Role | Username | Email |
| --- | --- | --- |
| Superadmin | `superadmin` | `superadmin@icell.com` |
| Admin | `admin` | `admin@icell.com` |
| Moderator | `moderator` | `moderator@icell.com` |
| Pembeli | `buyer` | `buyer@icell.com` |

## Dokumentasi Database

Dokumen database tersedia di folder [`docs/database/`](docs/database/), sedangkan ringkasan tabel dan relasi ada di [struktur database](database/README.md).

- [ERD (Entity Relationship Diagram)](docs/database/ERD.md)
- [TRD (Tabel Relasi Database dan Kamus Data)](docs/database/TRD.md)
- Gambar ERD: [PNG](docs/database/erd.png) / [SVG](docs/database/erd.svg)
- Gambar TRD: [Tabel Relasi (PNG)](docs/database/trd.png), [Kamus Data 1 (PNG)](docs/database/trd-kamus-data-1.png), [Kamus Data 2 (PNG)](docs/database/trd-kamus-data-2.png)

## Instalasi

Pastikan PHP >= 8.3 (dengan ekstensi `pdo_mysql`, `pdo_sqlite`, `gd`, `mbstring`, `fileinfo`, `openssl`), Composer, Node.js, dan MySQL sudah terpasang.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Di PowerShell, gunakan `Copy-Item .env.example .env` untuk menyalin file konfigurasi.

Buat database `iphonestore_kelompok9` di MySQL, sesuaikan konfigurasi database pada `.env`, lalu jalankan:

```bash
php artisan migrate:fresh --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Aplikasi dapat dibuka di `http://127.0.0.1:8000` (atau `http://localhost:8000` sesuai `APP_URL`). Perintah `storage:link` diperlukan agar file unggahan seperti foto produk bisa ditampilkan.

## Testing

```bash
php artisan test
```

`phpunit.xml` mengatur database tes ke SQLite di memori (`:memory:`). Feature test membuat datanya sendiri melalui factory, sehingga seeder demo tidak diperlukan.
