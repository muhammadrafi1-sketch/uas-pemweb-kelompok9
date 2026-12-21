# ISecond

ISecond adalah aplikasi jual beli iPhone bekas untuk UAS Pemrograman Web Kelompok 9. Aplikasi ini dibuat dengan Laravel, Blade, Tailwind CSS, dan Alpine.js.

## Alur penggunaan

| Peran | Yang bisa dilakukan |
| --- | --- |
| Pengunjung | Melihat katalog, mencari produk, dan membuka detail produk beserta ulasan yang ditampilkan. |
| Pembeli | Membuat pesanan, mengirim pembayaran, memantau status, dan memberi satu ulasan setelah pesanan selesai. Pesanan bisa dibatalkan saat menunggu pembayaran atau verifikasi. |
| Penjual | Mengelola produk sendiri dan melihat pesanan yang terkait dengan penjualannya. |
| Admin | Mengelola produk dan kategori, memverifikasi pembayaran, memperbarui status pesanan, dan memoderasi ulasan. |
| Superadmin | Memiliki akses admin dan bisa mengatur peran serta status aktif pengguna. |

Pembayaran dicatat dengan metode transfer bank, e-wallet, atau bayar di tempat (COD). Pembeli mengunggah bukti untuk transfer bank dan e-wallet. Admin memeriksa pembayaran secara manual.

## Persyaratan

- PHP 8.5 dan Composer 2.
- Ekstensi PHP `pdo_mysql` untuk database lokal, `pdo_sqlite` untuk tes, dan `gd` untuk pengolahan gambar. Aktifkan juga ekstensi standar yang diminta Composer, seperti `mbstring`, `fileinfo`, dan `openssl`.
- Node.js 22.12 atau lebih baru dan npm.
- MySQL atau MariaDB yang berjalan secara lokal.

## Instalasi

Jalankan perintah berikut dari direktori repository.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Di PowerShell, gunakan `Copy-Item .env.example .env` untuk menyalin file konfigurasi.

Buat database lokal kosong. Ubah `DB_DATABASE` di `.env` sesuai nama database tersebut, lalu sesuaikan `DB_HOST`, `DB_PORT`, `DB_USERNAME`, dan `DB_PASSWORD` dengan pengaturan lokal. Gunakan `APP_URL` yang sesuai dengan alamat aplikasi, misalnya `http://localhost:8000`.

```bash
php artisan migrate
php artisan storage:link
npm ci
npm run build
php artisan serve
```

Buka [http://localhost:8000](http://localhost:8000). Perintah `storage:link` diperlukan agar file unggahan seperti foto produk bisa ditampilkan.

Untuk mengisi database lokal yang masih kosong dengan akun dan transaksi demo, jalankan `php artisan db:seed`. Untuk mengerjakan tampilan, jalankan `npm run dev` di terminal kedua agar Vite memuat perubahan aset selama aplikasi berjalan.

## Menjalankan tes

```bash
composer test
```

Skrip ini membersihkan cache konfigurasi sebelum menjalankan PHPUnit. `phpunit.xml` mengatur database tes ke SQLite di memori. Jalankan dari terminal tanpa pengaturan `DB_CONNECTION`, `DB_DATABASE`, atau `DB_URL` yang mengarah ke database lain. Feature tests membuat datanya sendiri lewat factory, sehingga seeder demo tidak diperlukan.

Untuk menjalankan satu file setelah cache konfigurasi dibersihkan, gunakan:

```bash
php artisan test --compact tests/Feature/OrderFlowTest.php
```

## Database

Lihat [struktur database](database/README.md) untuk tabel, relasi, dan status transaksi.
