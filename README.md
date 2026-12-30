# iCell - Marketplace iPhone Bekas

iCell adalah aplikasi web untuk jual beli iPhone bekas. Dibuat untuk memenuhi tugas UAS Pemrograman Web Kelompok 9 dengan Laravel 13, MySQL, Blade, Tailwind CSS, Alpine.js, dan Vite.

## Fitur

Pembeli bisa registrasi dan login, melihat katalog produk, mencari produk, memfilter berdasarkan kategori dan kondisi, lalu membuat pesanan. Setelah pesanan dibuat, pembeli upload bukti pembayaran dan bisa memantau status pesanan sampai selesai. Kalau pesanan sudah `completed`, pembeli bisa memberi ulasan.

Untuk pengelola, ada fitur CRUD produk, kategori, pengguna, pembayaran, dan ulasan. Admin bisa memproses pesanan dan memverifikasi pembayaran, sedangkan moderator hanya memoderasi ulasan dan melihat data pesanan. Superadmin punya akses penuh, termasuk hapus permanen produk, ulasan, dan pembayaran yang ditolak.

Fitur lainnya:

- pencarian global untuk produk dan pesanan;
- riwayat transaksi dengan filter tanggal dan status;
- QR code di halaman detail pesanan;
- dark mode;
- modal konfirmasi untuk aksi penting;
- tampilan responsif.

## Role Pengguna

- **Superadmin**: semua akses admin, kelola pengguna dan kategori, serta hapus permanen produk, ulasan, dan pembayaran yang ditolak.
- **Admin**: kelola produk, proses pesanan, verifikasi pembayaran, dan moderasi ulasan.
- **Moderator**: moderasi ulasan dan lihat data pesanan, tapi tidak bisa mengubah status.
- **Pembeli**: lihat katalog, buat pesanan, upload bukti pembayaran, dan beri ulasan.

## Fitur Tambahan

- QR Code: halaman detail pesanan menampilkan QR yang mengarah ke halaman pesanan tersebut. Dibuat dengan package `simplesoftwareio/simple-qrcode` (`resources/views/orders/show.blade.php`).
- Dark Mode: pakai class `dark:` dari Tailwind CSS, pilihan tema disimpan di `localStorage` (`resources/views/components/theme-toggle.blade.php`, `resources/views/layouts/app.blade.php`).
- Upload file: foto profil, gambar produk, dan bukti pembayaran disimpan lewat `Storage::disk('public')->putFile(...)` (`ProfileController`, `ProductController`, `PaymentController`).
- Validasi form: request validasi dipisah ke class Form Request di `app/Http/Requests/`.

## Akun Demo

Semua akun memakai password `password`.

- Superadmin: username `superadmin`, email `superadmin@icell.com`
- Admin: username `admin`, email `admin@icell.com`
- Moderator: username `moderator`, email `moderator@icell.com`
- Pembeli: username `buyer`, email `buyer@icell.com`

## Dokumentasi Database

Penjelasan tabel dan relasi ada di [database/README.md](database/README.md). Diagram dan kamus data:

- [ERD (Entity Relationship Diagram)](docs/database/ERD.md)
- [TRD (Tabel Relasi Database dan Kamus Data)](docs/database/TRD.md)
- Gambar ERD: [PNG](docs/database/erd.png) / [SVG](docs/database/erd.svg)
- Gambar TRD: [Tabel Relasi (PNG)](docs/database/trd.png), [Kamus Data 1 (PNG)](docs/database/trd-kamus-data-1.png), [Kamus Data 2 (PNG)](docs/database/trd-kamus-data-2.png)

## Cara Menjalankan

Kebutuhan: PHP >= 8.3 dengan ekstensi `pdo_mysql`, `pdo_sqlite`, `gd`, `mbstring`, `fileinfo`, `openssl`, lalu Composer, Node.js, dan MySQL.

1. Install dependency PHP dan siapkan file environment.

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

   Kalau pakai PowerShell, ganti `cp .env.example .env` dengan `Copy-Item .env.example .env`.

2. Buat database `iphonestore_kelompok9` di MySQL. Sesuaikan konfigurasi database di `.env` kalau username atau password MySQL berbeda.

3. Jalankan migrasi, seeder, dan setup frontend.

   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   npm install
   npm run build
   php artisan serve
   ```

4. Buka `http://127.0.0.1:8000` di browser. Perintah `storage:link` perlu dijalankan supaya file upload seperti foto produk, foto profil, dan bukti pembayaran bisa ditampilkan.

## Testing

Jalankan `php artisan test`. File `phpunit.xml` sudah mengatur database test ke SQLite in-memory, dan data test dibuat lewat factory, jadi tidak perlu menjalankan seeder demo dulu.
