# Struktur Database iCell

Skema aplikasi didefinisikan di [database/migrations](migrations/). Tabel utama memakai `id` sebagai primary key serta kolom `created_at` dan `updated_at`.

## Tabel utama

| Tabel | Data yang disimpan | Relasi dan batasan |
| --- | --- | --- |
| `users` | Identitas akun, hash kata sandi, `role`, kontak, foto profil, dan `is_active`. | `username` dan `email` unik dengan panjang kolom 191 karakter. Role yang dipakai aplikasi adalah `buyer`, `moderator`, `admin`, dan `superadmin`. |
| `categories` | Nama, slug, deskripsi, ikon, dan status aktif kategori. | `slug` unik. Satu kategori dapat memiliki banyak produk. |
| `products` | Nama, slug, deskripsi, harga, kondisi, kapasitas, warna, kesehatan baterai, foto, dan status produk. | `category_id` → `categories.id`, `seller_id` → `users.id`. `name` dan `slug` berkapasitas 191 karakter. `slug` unik. |
| `orders` | Nomor pesanan, alamat pengiriman, ongkir, total, status, catatan, dan waktu pemesanan. | `order_number` unik. `buyer_id` dan `seller_id` → `users.id`, `product_id` → `products.id`. |
| `payments` | Metode, nominal, lokasi file bukti, status, waktu pembayaran dan verifikasi, serta alasan penolakan. | `order_id` → `orders.id`, `verified_by` → `users.id` dan boleh kosong. Satu pesanan bisa memiliki beberapa percobaan pembayaran. |
| `order_status_histories` | Status pesanan, catatan perubahan, dan waktu pencatatan. | `order_id` → `orders.id`, `changed_by` → `users.id` dan boleh kosong. Satu pesanan bisa memiliki banyak catatan status. |
| `reviews` | Rating, komentar opsional, dan visibilitas ulasan. | `order_id` → `orders.id` dan unik. `reviewer_id` dan `seller_id` → `users.id`, `product_id` → `products.id`. Aplikasi menerima rating bulat dari 1 sampai 5. |

Harga, ongkir, total pesanan, dan nominal pembayaran memakai `decimal(12,2)`. Alamat pengiriman disimpan di pesanan saat checkout.

## Status transaksi

- Pesanan baru berstatus `pending_payment`. Produk berubah dari `available` ke `reserved`.
- Pengiriman pembayaran membuat catatan berstatus `pending` dan mengubah pesanan ke `waiting_verification`.
- Verifikasi mengubah pembayaran ke `verified`, pesanan ke `paid`, dan produk ke `sold`. Admin dapat melanjutkan pesanan ke `processing`, `shipped`, lalu `completed`.
- Pembayaran yang ditolak berstatus `rejected`. Pesanan kembali ke `pending_payment` agar pembeli bisa mengirim pembayaran lagi.
- Pembatalan mengubah pesanan ke `cancelled`, mengembalikan produk ke `available`, dan menolak pembayaran yang masih `pending`.
- Produk juga bisa berstatus `archived`. Ulasan hanya bisa dibuat untuk pesanan `completed`, satu kali per pesanan.

## Aturan penghapusan

- Kategori yang masih dipakai produk dan produk yang sudah punya riwayat pesanan dilindungi foreign key. Referensi pengguna sebagai pembeli, penjual, atau penulis ulasan juga membatasi penghapusan akun.
- Penghapusan pesanan di database ikut menghapus pembayaran, riwayat status, dan ulasannya. Relasi `reviews.product_id` juga memakai cascade saat produk bisa dihapus.
- Jika akun verifikator pembayaran atau pencatat perubahan pesanan dihapus, kolom `verified_by` atau `changed_by` diisi `NULL` selama penghapusan akun tidak dibatasi oleh relasi lain.
- Pembayaran berstatus `rejected` dapat dihapus permanen oleh superadmin, termasuk file bukti pembayarannya.

Tabel pendukung Laravel mencakup `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, dan `failed_jobs`.
