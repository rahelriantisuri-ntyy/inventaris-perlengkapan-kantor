# Dokumentasi REST API

## 1. Informasi umum

| Item | Nilai |
|---|---|
| Base URL | `http://127.0.0.1:8000/api` |
| Format | JSON (`Accept: application/json`) |
| Autentikasi | Laravel Sanctum token (`Authorization: Bearer <token>`) |
| Otorisasi | Middleware `role:admin` pada operasi tertentu |
| Kredensial admin | `admin@inventaris.test` / `password` |
| Kredensial petugas | `petugas@inventaris.test` / `password` |

Login untuk mendapat token:

```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token>" \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@inventaris.test","password":"password","device_name":"postman"}'
```

Gunakan token pada request berikutnya:

```bash
curl http://127.0.0.1:8000/api/items \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token>" \
  -H "Authorization: Bearer <token>"
```

Autentikasi UAS memakai token Sanctum. Endpoint login/logout ada di `/api/login` dan `/api/logout`.

## 2. Matriks hak akses

| Operasi | Admin | Petugas |
|---|---|---|
| Lihat kategori, lokasi, pemasok, barang, mutasi, permintaan | Ya | Ya |
| Tambah/ubah/hapus kategori, lokasi, pemasok, barang | Ya | Tidak (403) |
| Mencatat mutasi stok | Ya | Ya |
| Mengajukan permintaan barang | Ya | Ya |
| Menyetujui/menolak permintaan | Ya | Tidak (403) |
| Melihat profil `/api/me` | Ya | Ya |

## 3. Daftar endpoint

| Method | Endpoint | Hak | Sukses | Kegagalan umum |
|---|---|---|---|---|
| `GET` | `/me` | Admin, Petugas | 200 | 401 |
| `GET` | `/categories` | Admin, Petugas | 200 | 401 |
| `GET` | `/categories/{id}` | Admin, Petugas | 200 | 401, 404 |
| `POST` | `/categories` | Admin | 201 | 401, 403, 422 |
| `PUT`/`PATCH` | `/categories/{id}` | Admin | 200 | 401, 403, 404, 422 |
| `DELETE` | `/categories/{id}` | Admin | 204 | 401, 403, 404, 409 |
| `GET` | `/locations` | Admin, Petugas | 200 | 401 |
| `GET` | `/locations/{id}` | Admin, Petugas | 200 | 401, 404 |
| `POST` | `/locations` | Admin | 201 | 401, 403, 422 |
| `PUT`/`PATCH` | `/locations/{id}` | Admin | 200 | 401, 403, 404, 422 |
| `DELETE` | `/locations/{id}` | Admin | 204 | 401, 403, 404, 409 |
| `GET` | `/suppliers` | Admin, Petugas | 200 | 401 |
| `GET` | `/suppliers/{id}` | Admin, Petugas | 200 | 401, 404 |
| `POST` | `/suppliers` | Admin | 201 | 401, 403, 422 |
| `PUT`/`PATCH` | `/suppliers/{id}` | Admin | 200 | 401, 403, 404, 422 |
| `DELETE` | `/suppliers/{id}` | Admin | 204 | 401, 403, 404, 409 |
| `GET` | `/items` | Admin, Petugas | 200 | 401 |
| `GET` | `/items/{id}` | Admin, Petugas | 200 | 401, 404 |
| `POST` | `/items` | Admin | 201 | 401, 403, 422 |
| `PUT`/`PATCH` | `/items/{id}` | Admin | 200 | 401, 403, 404, 422 |
| `DELETE` | `/items/{id}` | Admin | 204 | 401, 403, 404, 409 |
| `GET` | `/stock-movements` | Admin, Petugas | 200 | 401 |
| `POST` | `/stock-movements` | Admin, Petugas | 201 | 401, 404, 422 |
| `GET` | `/item-requests` | Admin, Petugas | 200 | 401 |
| `GET` | `/item-requests/{id}` | Admin, Petugas | 200 | 401, 404 |
| `POST` | `/item-requests` | Admin, Petugas | 201 | 401, 422 |
| `POST` | `/item-requests/{id}/approve` | Admin | 200 | 401, 403, 404, 422 |
| `POST` | `/item-requests/{id}/reject` | Admin | 200 | 401, 403, 404, 422 |

Terdapat 28 route API. Daftar di atas mencakup lebih dari 10 kombinasi method dan endpoint yang diuji.

## 4. Filter pada endpoint daftar

| Endpoint | Query parameter | Contoh |
|---|---|---|
| `/categories` | `q` | `/categories?q=ATK` |
| `/locations` | `q` | `/locations?q=Gudang` |
| `/suppliers` | `q` | `/suppliers?q=Sinar` |
| `/items` | `q`, `category_id`, `location_id`, `low_stock` | `/items?low_stock=true` |
| `/stock-movements` | `item_id`, `type` | `/stock-movements?type=out` |
| `/item-requests` | `status` | `/item-requests?status=pending` |

Semua daftar memakai pagination 15 data per halaman. Respons memiliki `data`, `links`, dan `meta`.

## 5. Contoh permintaan dan respons

### 5.1 Profil pengguna

```bash
curl http://127.0.0.1:8000/api/me \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token>" \
  -H "Authorization: Bearer <token>"
```

```json
{
  "data": {
    "id": 2,
    "name": "Petugas Gudang",
    "email": "petugas@inventaris.test",
    "role": "petugas"
  }
}
```

### 5.2 Tambah kategori

```bash
curl \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token>" \
  -H "Content-Type: application/json" \
  -X POST http://127.0.0.1:8000/api/categories \
  -d '{"code":"ATK-LAIN","name":"Alat Tulis Lainnya","description":"Kategori uji"}'
```

Respons `201 Created`:

```json
{
  "data": {
    "id": 5,
    "code": "ATK-LAIN",
    "name": "Alat Tulis Lainnya",
    "description": "Kategori uji",
    "items_count": null,
    "created_at": "2026-11-30T10:15:00+08:00",
    "updated_at": "2026-11-30T10:15:00+08:00"
  }
}
```

### 5.3 Tambah barang

```bash
curl \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token>" \
  -H "Content-Type: application/json" \
  -X POST http://127.0.0.1:8000/api/items \
  -d '{"category_id":1,"location_id":1,"code":"API-001","name":"Barang API","unit":"Pcs","min_stock":2,"price":15000,"is_active":true}'
```

Respons `201 Created` mengembalikan `stock: 0`. Kolom `stock` sengaja tidak bisa dikirim saat create/update.

### 5.4 Mutasi stok masuk

```bash
curl \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token>" \
  -H "Content-Type: application/json" \
  -X POST http://127.0.0.1:8000/api/stock-movements \
  -d '{"item_id":1,"type":"in","quantity":10,"note":"Pengadaan API"}'
```

Respons `201 Created` berisi `stock_before`, `stock_after`, relasi `item`, `user`, dan `supplier`. Stok barang ikut diperbarui oleh `StockService`.

### 5.5 Ajukan permintaan barang

```bash
curl \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -X POST http://127.0.0.1:8000/api/item-requests \
  -d '{"location_id":2,"note":"Permintaan API","items":[{"item_id":2,"quantity":3}]}'
```

Respons `201 Created` berisi `status: "pending"` dan `details` berisi rincian barang beserta relasi `item`.

### 5.6 Setujui permintaan

```bash
curl \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -X POST http://127.0.0.1:8000/api/item-requests/1/approve \
  -d '{}'
```

Respons `200 OK` berisi `status: "approved"`, `approved_by`, `approved_at`, dan pesan. Proses ini berjalan dalam satu transaksi: stok divalidasi, dikurangi, dan mutasi keluar dibuat otomatis. Mengulang endpoint yang sama menghasilkan `422`.

### 5.7 Tolak permintaan

```bash
curl \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -X POST http://127.0.0.1:8000/api/item-requests/1/reject \
  -d '{"rejection_reason":"Stok tidak tersedia"}'
```

## 6. Contoh respons gagal

| Kode | Penyebab | Contoh respons |
|---|---|---|
| 401 | Kredensial Basic Auth tidak ada/salah | `{"message":"Autentikasi API gagal. Gunakan kredensial Basic Auth yang valid."}` |
| 403 | Role tidak sesuai | `{"message":"Anda tidak memiliki akses untuk tindakan ini."}` |
| 404 | ID tidak ditemukan | `{"message":"Data tidak ditemukan."}` |
| 409 | Data masih direferensikan | `{"message":"Kategori masih digunakan oleh barang."}` |
| 422 | Validasi Form Request gagal | `{"message":"Validasi gagal.","errors":{"code":["Kode kategori wajib diisi."]}}` |
| 422 | Stok keluar melebihi stok | `{"message":"Stok tidak mencukupi. Stok tersedia 10 Pcs.","errors":{"quantity":["Stok tidak mencukupi. Stok tersedia 10 Pcs."]}}` |

Hapus data yang berhasil mengembalikan `204 No Content` tanpa body.

## 7. Postman

1. Buka Postman, pilih **Import**.
2. Tambahkan `postman/Inventaris-Kantor.postman_collection.json` dan `postman/Inventaris-Kantor-Lokal.postman_environment.json`.
3. Pilih environment **Inventaris Kantor - Lokal**.
4. Jalankan folder secara berurutan. Koleksi otomatis menyimpan `category_id`, `item_id`, `pending_request_id`, dan `created_request_id` ke collection variable.
5. Koleksi berisi 39 request dalam 7 folder: Autentikasi dan Error, Kategori, Lokasi, Pemasok, Barang, Mutasi Stok, dan Permintaan Barang.

Setiap request memiliki test script untuk memeriksa status code dan isi respons. Koleksi mencakup skenario sukses serta kegagalan 401, 403, 404, 409, dan 422.

## 8. Pengujian otomatis

```bash
php artisan test
```

Feature test berada di `tests/Feature/ApiInventoryTest.php` dan mencakup autentikasi, RBAC, CRUD, validasi, konflik referensi, mutasi stok, pengajuan, persetujuan, dan penolakan permintaan. Hasil terakhir: 22 tests dan 214 assertions lulus.
