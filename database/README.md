# Struktur Database iCell

Semua tabel dibuat lewat file di folder [migrations](migrations/). Tabel utama memakai `id` sebagai primary key dan punya kolom `created_at` serta `updated_at`.

## Tabel utama

- `users`: data akun, yaitu `name`, `username`, `email`, `password`, `role`, `phone`, `address`, `photo_path`, dan `is_active`. `username` dan `email` masing-masing unik dengan panjang 191 karakter. Role yang dipakai ada empat: `buyer`, `moderator`, `admin`, dan `superadmin`.
- `categories`: nama, slug (unik), deskripsi, ikon, dan status aktif. Satu kategori bisa dipakai banyak produk.
- `products`: data produk dengan `category_id` (FK ke `categories.id`) dan `seller_id` (FK ke `users.id`). `slug` unik, sedangkan `name` dan `slug` bertipe varchar(255). Status produk: `available`, `reserved`, `sold`, atau `archived`.
- `orders`: nomor pesanan (unik), pembeli (`buyer_id`), admin pengelola (`seller_id`), produk (`product_id`), alamat kirim, ongkir, total harga, status, catatan, dan `ordered_at`.
- `payments`: pembayaran per pesanan. Menyimpan metode, nominal, path bukti, status, waktu bayar, admin yang memverifikasi (`verified_by`, boleh kosong), waktu verifikasi, dan alasan penolakan. Satu pesanan bisa punya beberapa pembayaran kalau pembeli upload ulang.
- `order_status_histories`: mencatat status pesanan, catatan perubahan, dan siapa yang mengubah (`changed_by`, boleh kosong). Satu pesanan bisa punya banyak riwayat status.
- `reviews`: rating, komentar (opsional), dan `is_visible`. Satu pesanan hanya boleh punya satu ulasan (`order_id` unik). Rating yang diterima aplikasi bilangan bulat 1 sampai 5.

Harga, ongkir, total pesanan, dan nominal pembayaran memakai `decimal(12,2)`. Alamat pengiriman disimpan di pesanan saat checkout.

## Alur status transaksi

- Pesanan baru statusnya `pending_payment`, lalu produk berubah dari `available` ke `reserved`.
- Setelah pembeli upload bukti bayar, catatan pembayaran berstatus `pending` dan pesanan masuk `waiting_verification`.
- Kalau admin verifikasi, pembayaran jadi `verified`, pesanan jadi `paid`, dan produk jadi `sold`. Setelah itu admin bisa lanjut ke `processing`, `shipped`, lalu `completed`.
- Kalau pembayaran ditolak, statusnya jadi `rejected` dan pesanan kembali ke `pending_payment` supaya pembeli bisa upload ulang.
- Pembatalan membuat pesanan berstatus `cancelled`, produk kembali `available`, dan pembayaran yang masih `pending` ikut ditolak.
- Produk juga bisa diarsipkan (`archived`). Ulasan hanya bisa dibuat untuk pesanan `completed` dan hanya sekali per pesanan.

## Aturan hapus data

- Kategori yang masih dipakai produk, atau produk yang sudah punya riwayat pesanan, tidak bisa dihapus karena foreign key `RESTRICT`. Akun yang masih direferensikan sebagai pembeli, penjual, atau penulis ulasan juga tidak bisa dihapus.
- Kalau pesanan dihapus, pembayaran, riwayat status, dan ulasannya ikut terhapus (cascade).
- Kalau akun verifikator atau pengubah status dihapus, kolom `verified_by` dan `changed_by` diisi `NULL` (selama akun itu tidak masih dipakai relasi lain).
- Pembayaran berstatus `rejected` bisa dihapus permanen oleh superadmin, termasuk file bukti pembayarannya.

Selain 7 tabel utama, ada satu tabel sistem Laravel yaitu `migrations` untuk mencatat migrasi yang sudah dijalankan. Session, cache, dan queue tidak memakai tabel database karena driver-nya sudah diatur ke `file`, `file`, dan `sync`.
