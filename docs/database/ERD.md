# ERD (Entity Relationship Diagram) - iCell

![ERD iCell](erd.png)

File gambar: [`erd.png`](erd.png) (siap dimasukkan ke laporan) dan [`erd.svg`](erd.svg) (vektor).

## Entitas Utama

| Tabel | Fungsi |
| --- | --- |
| `users` | Menyimpan akun pengguna dengan role `superadmin`, `admin`, `moderator`, dan `buyer` (pembeli). |
| `categories` | Kategori produk iPhone bekas. |
| `products` | Data produk yang dikelola admin/superadmin. |
| `orders` | Transaksi pemesanan produk oleh pembeli. |
| `payments` | Bukti pembayaran dan hasil verifikasi admin. |
| `order_status_histories` | Riwayat perubahan status pesanan. |
| `reviews` | Ulasan pembeli untuk produk/pesanan yang sudah selesai. |

> Catatan: kolom `seller_id` pada `products`, `orders`, dan `reviews` tetap menjadi nama kolom di database dan merujuk ke `users.id`, yaitu akun admin/superadmin yang mengelola produk atau transaksi.

## Relasi

| No | Relasi | Kardinalitas | Foreign Key |
| --- | --- | --- | --- |
| 1 | `categories` ke `products` | 1 : N | `products.category_id` |
| 2 | `users` ke `products` | 1 : N | `products.seller_id` |
| 3 | `users` ke `orders` (pembeli) | 1 : N | `orders.buyer_id` |
| 4 | `users` ke `orders` (admin pengelola) | 1 : N | `orders.seller_id` |
| 5 | `products` ke `orders` | 1 : N | `orders.product_id` |
| 6 | `orders` ke `payments` | 1 : N | `payments.order_id` |
| 7 | `users` ke `payments` | 1 : N (opsional) | `payments.verified_by` |
| 8 | `orders` ke `order_status_histories` | 1 : N | `order_status_histories.order_id` |
| 9 | `users` ke `order_status_histories` | 1 : N (opsional) | `order_status_histories.changed_by` |
| 10 | `orders` ke `reviews` | 1 : 1 | `reviews.order_id` (UNIQUE) |
| 11 | `users` ke `reviews` (penulis ulasan) | 1 : N | `reviews.reviewer_id` |
| 12 | `users` ke `reviews` (admin pengelola) | 1 : N | `reviews.seller_id` |
| 13 | `products` ke `reviews` | 1 : N | `reviews.product_id` |

## Mermaid ERD

```mermaid
erDiagram
    USERS ||--o{ PRODUCTS : "seller_id"
    CATEGORIES ||--o{ PRODUCTS : "category_id"
    USERS ||--o{ ORDERS : "buyer_id"
    USERS ||--o{ ORDERS : "seller_id"
    PRODUCTS ||--o{ ORDERS : "product_id"
    ORDERS ||--o{ PAYMENTS : "order_id"
    USERS |o--o{ PAYMENTS : "verified_by"
    ORDERS ||--o{ ORDER_STATUS_HISTORIES : "order_id"
    USERS |o--o{ ORDER_STATUS_HISTORIES : "changed_by"
    ORDERS ||--o| REVIEWS : "order_id"
    USERS ||--o{ REVIEWS : "reviewer_id"
    USERS ||--o{ REVIEWS : "seller_id"
    PRODUCTS ||--o{ REVIEWS : "product_id"

    USERS {
        bigint id PK
        varchar name
        varchar username
        varchar email
        timestamp email_verified_at
        varchar password
        varchar role
        varchar phone
        text address
        varchar photo_path
        boolean is_active
        varchar remember_token
        timestamp created_at
        timestamp updated_at
    }

    CATEGORIES {
        bigint id PK
        varchar name
        varchar slug
        text description
        varchar icon
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    PRODUCTS {
        bigint id PK
        bigint category_id FK
        bigint seller_id FK
        varchar name
        varchar slug
        text description
        decimal price
        varchar condition_grade
        varchar storage
        varchar color
        tinyint battery_health
        varchar image_path
        varchar status
        timestamp created_at
        timestamp updated_at
    }

    ORDERS {
        bigint id PK
        varchar order_number
        bigint buyer_id FK
        bigint seller_id FK
        bigint product_id FK
        text shipping_address
        decimal shipping_cost
        decimal total_price
        varchar status
        text notes
        timestamp ordered_at
        timestamp created_at
        timestamp updated_at
    }

    PAYMENTS {
        bigint id PK
        bigint order_id FK
        varchar payment_method
        decimal amount
        varchar proof_path
        varchar status
        timestamp paid_at
        bigint verified_by FK
        timestamp verified_at
        text rejection_reason
        timestamp created_at
        timestamp updated_at
    }

    ORDER_STATUS_HISTORIES {
        bigint id PK
        bigint order_id FK
        bigint changed_by FK
        varchar status
        text notes
        timestamp created_at
        timestamp updated_at
    }

    REVIEWS {
        bigint id PK
        bigint order_id FK
        bigint reviewer_id FK
        bigint seller_id FK
        bigint product_id FK
        tinyint rating
        text comment
        boolean is_visible
        timestamp created_at
        timestamp updated_at
    }
```

## Tabel Sistem Laravel

Selain 7 tabel utama di atas, database juga memiliki tabel bawaan Laravel untuk autentikasi, session, cache, dan queue: `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`. Tabel tersebut tidak termasuk relasi bisnis aplikasi.
