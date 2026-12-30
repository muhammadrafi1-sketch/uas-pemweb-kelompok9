# ERD (Entity Relationship Diagram) - iCell

![ERD iCell](erd.png)

Gambar di atas tersedia dalam [PNG](erd.png) untuk laporan dan [SVG](erd.svg) kalau butuh versi vektor.

## Tabel dan fungsinya

- `users`: akun pengguna dengan role `superadmin`, `admin`, `moderator`, atau `buyer`.
- `categories`: kategori produk iPhone bekas.
- `products`: data produk yang dikelola admin/superadmin.
- `orders`: data pemesanan produk oleh pembeli.
- `payments`: bukti pembayaran dan hasil verifikasinya.
- `order_status_histories`: riwayat perubahan status pesanan.
- `reviews`: ulasan pembeli untuk pesanan/produk yang sudah selesai.

Catatan: nama kolom `seller_id` di `products`, `orders`, dan `reviews` tetap dipakai, walaupun isinya merujuk ke `users.id`, yaitu akun admin/superadmin yang mengelola produk atau transaksi.

## Relasi antar tabel

- `categories` ke `products`: 1 : N lewat `products.category_id`.
- `users` ke `products`: 1 : N lewat `products.seller_id`.
- `users` ke `orders` (pembeli): 1 : N lewat `orders.buyer_id`.
- `users` ke `orders` (admin pengelola): 1 : N lewat `orders.seller_id`.
- `products` ke `orders`: 1 : N lewat `orders.product_id`.
- `orders` ke `payments`: 1 : N lewat `payments.order_id`.
- `users` ke `payments`: 1 : N opsional lewat `payments.verified_by`.
- `orders` ke `order_status_histories`: 1 : N lewat `order_status_histories.order_id`.
- `users` ke `order_status_histories`: 1 : N opsional lewat `order_status_histories.changed_by`.
- `orders` ke `reviews`: 1 : 1 lewat `reviews.order_id` (UNIQUE).
- `users` ke `reviews` (penulis ulasan): 1 : N lewat `reviews.reviewer_id`.
- `users` ke `reviews` (admin pengelola): 1 : N lewat `reviews.seller_id`.
- `products` ke `reviews`: 1 : N lewat `reviews.product_id`.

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

Selain 7 tabel utama di atas, database juga punya tabel bawaan Laravel untuk autentikasi, session, cache, dan queue: `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`. Tabel-tabel ini tidak termasuk relasi bisnis aplikasi.
