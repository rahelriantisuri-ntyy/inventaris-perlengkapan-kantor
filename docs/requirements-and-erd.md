# Analisis Kebutuhan dan ERD

## 1. Konteks dan masalah

Fakultas/kampus memerlukan catatan terpusat untuk perlengkapan kantor: barang apa yang dimiliki, di mana lokasinya, dari pemasok mana, siapa yang mengubah stok, dan bagaimana permintaan barang diproses. Tanpa pencatatan yang konsisten, stok mudah berubah tanpa jejak dan permintaan bisa disetujui melebihi stok yang tersedia.

Aplikasi UTS ini menyediakan back-end Laravel untuk:
- mengelola data master inventaris;
- mencatat setiap perubahan stok sebagai mutasi;
- mengelola siklus permintaan barang sampai keputusan admin;
- menyajikan data yang sama melalui antarmuka web dan REST API.

## 2. Aktor

| Aktor | Tanggung jawab |
|---|---|
| Admin | Mengelola seluruh data master, melihat seluruh data, menyetujui atau menolak permintaan barang. |
| Petugas | Melihat data, mencatat mutasi stok, mengajukan permintaan barang, melihat status permintaan. |

Tabel `users` menyimpan akun kedua aktor tersebut dengan kolom `role` (`admin`/`petugas`). Kata sandi disimpan dalam bentuk hash oleh Laravel.

## 3. Kebutuhan fungsional

| Kode | Kebutuhan | Aktor |
|---|---|---|
| FR-01 | Login dan logout menggunakan akun yang sudah terdaftar. | Admin, Petugas |
| FR-02 | Melihat dasbor ringkasan jumlah barang, nilai stok, dan barang stok menipis. | Admin, Petugas |
| FR-03 | Melakukan CRUD kategori, lokasi, pemasok, dan barang. | Admin |
| FR-04 | Melihat daftar dan detail kategori, lokasi, pemasok, barang, mutasi, dan permintaan. | Admin, Petugas |
| FR-05 | Mencatat mutasi stok masuk/keluar beserta catatan, pemasok, dan waktu mutasi. | Admin, Petugas |
| FR-06 | Mengajukan permintaan barang dengan satu atau lebih rincian barang. | Petugas |
| FR-07 | Menyetujui permintaan dengan pengurangan stok otomatis dan mutasi keluar otomatis. | Admin |
| FR-08 | Menolak permintaan beserta alasan penolakan. | Admin |
| FR-09 | Mengonsumsi data melalui endpoint REST API JSON dengan autentikasi dan otorisasi role. | Admin, Petugas |
| FR-10 | Menolak input tidak valid dengan pesan kesalahan yang informatif. | Sistem |

## 4. Aturan bisnis

| Kode | Aturan | Implementasi |
|---|---|---|
| BR-01 | Stok barang hanya berubah melalui `stock_movements`, bukan lewat edit barang. | `ItemController` tidak menerima `stock`; `StockService::record()` memperbarui stok. |
| BR-02 | Mutasi keluar tidak boleh melebihi stok tersedia. | `StockService::record()` melempar `ValidationException` 422. |
| BR-03 | Persetujuan permintaan hanya untuk status `pending`, stok mencukupi, dan diproses atomik. | `StockService::approve()` memakai transaksi + `lockForUpdate()`. |
| BR-04 | Permintaan yang sudah disetujui/ditolak tidak bisa diproses ulang. | Pemeriksaan `isPending()` di `StockService`. |
| BR-05 | Data master yang masih direferensikan tidak bisa dihapus. | Controller web/API mengembalikan 409; foreign key memakai `restrictOnDelete()`. |
| BR-06 | Barang baru selalu berstok 0 sampai ada mutasi masuk. | `ItemController` menetapkan `stock = 0` saat create. |

## 5. ERD

Diagram berikut menggambarkan tujuh tabel bisnis dan tabel akun `users`. Tabel bawaan Laravel untuk cache, session, queue, dan password reset tidak dihitung sebagai tabel bisnis dan sengaja tidak digambar.

```mermaid
erDiagram
    users ||--o{ stock_movements : "mencatat"
    users ||--o{ item_requests : "mengajukan"
    users |o--o{ item_requests : "menyetujui"
    suppliers |o--o{ stock_movements : "memasok"
    categories ||--o{ items : "mengelompokkan"
    locations ||--o{ items : "menyimpan"
    locations ||--o{ item_requests : "menjadi tujuan"
    items ||--o{ stock_movements : "memiliki mutasi"
    items ||--o{ item_request_details : "dirinci"
    item_requests ||--o{ item_request_details : "berisi"

    users {
        bigint id PK
        string name
        string email UK
        string password
        enum role
        boolean is_active
    }
    categories {
        bigint id PK
        string code UK
        string name
        text description
    }
    locations {
        bigint id PK
        string code UK
        string name
        string building
        string floor
    }
    suppliers {
        bigint id PK
        string name
        string contact_person
        string phone
        string email
    }
    items {
        bigint id PK
        bigint category_id FK
        bigint location_id FK
        string code UK
        string name
        string unit
        unsigned_integer stock
        unsigned_integer min_stock
        decimal price
        boolean is_active
    }
    stock_movements {
        bigint id PK
        bigint item_id FK
        bigint user_id FK
        bigint supplier_id FK
        enum type
        unsigned_integer quantity
        unsigned_integer stock_before
        unsigned_integer stock_after
        timestamp moved_at
    }
    item_requests {
        bigint id PK
        bigint requester_id FK
        bigint location_id FK
        enum status
        bigint approved_by FK
        timestamp approved_at
        text rejection_reason
    }
    item_request_details {
        bigint id PK
        bigint item_request_id FK
        bigint item_id FK
        unsigned_integer quantity
    }
```

Versi gambar dari diagram yang sama:

![ERD sistem inventaris](erd.png)

## 6. Ringkasan tabel

| Tabel | Peran | Kardinalitas penting |
|---|---|---|
| `users` | Akun admin/petugas; `role` dipakai middleware RBAC. | Satu user memiliki banyak mutasi dan permintaan. |
| `categories` | Pengelompokan barang. | Satu kategori memiliki banyak barang (`1:N`). |
| `locations` | Lokasi penyimpanan barang dan tujuan permintaan. | Satu lokasi memiliki banyak barang dan permintaan (`1:N`). |
| `suppliers` | Pemasok barang saat mutasi masuk. | Satu pemasok memiliki banyak mutasi (`1:N`, opsional pada mutasi). |
| `items` | Data barang, stok saat ini, stok minimum, dan harga. | Dimiliki satu kategori dan satu lokasi; memiliki banyak mutasi dan rincian permintaan. |
| `stock_movements` | Riwayat mutasi stok masuk/keluar beserta stok sebelum/sesudah. | Dimiliki satu barang dan satu user; pemasok opsional. |
| `item_requests` | Permintaan barang beserta status dan keputusan admin. | Dimiliki satu peminta dan satu lokasi; memiliki banyak rincian. |
| `item_request_details` | Rincian barang dan jumlah pada sebuah permintaan. | Dimiliki satu permintaan dan satu barang; kombinasi keduanya unik. |

Hubungan `items` ke `item_requests` juga dapat dibaca sebagai many-to-many melalui `item_request_details`, dengan `quantity` sebagai atribut pivot. Relasi Eloquent tersedia sebagai `Item::requests()` dan `ItemRequest::items()`.

## 7. Konsistensi dengan implementasi

- Setiap foreign key dibuat di migration dengan `constrained()`.
- `item_request_details` memakai `cascadeOnDelete()` karena rincian tidak bermakna tanpa permintaan induknya.
- Relasi yang masih dipakai barang, kategori, lokasi, atau pemasok memakai `restrictOnDelete()`/`nullOnDelete()` sesuai aturan BR-05.
- `approved_by` boleh null sampai admin mengambil keputusan; `approved_at` dan `rejection_reason` mengikuti status akhir permintaan.
