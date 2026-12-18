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
| Jumlah route | 30 route |

Autentikasi UAS memakai token Sanctum. Endpoint login/logout ada di `/api/login` dan `/api/logout`. Token disimpan dalam bentuk hash oleh Sanctum dan dikirim sebagai Bearer token.

### Login admin

```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@inventaris.test","password":"password","device_name":"postman"}'
```

Respons `200 OK`:

```json
{
  "message": "Login API berhasil.",
  "token": "1|contoh-token-rahasia",
  "token_type": "Bearer",
  "user": {
    "id": 1,
    "name": "Admin Fakultas",
    "email": "admin@inventaris.test",
    "role": "admin"
  }
}
```

### Login petugas

```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"petugas@inventaris.test","password":"password","device_name":"postman"}'
```

### Menggunakan token

```bash
curl http://127.0.0.1:8000/api/items \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token>"
```

### Logout

```bash
curl -X POST http://127.0.0.1:8000/api/logout \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token>"
```

Logout menghapus token yang sedang dipakai. Respons `200 OK` berisi `{"message":"Logout API berhasil."}`.

Untuk fetch dari halaman web yang sudah login, aplikasi memakai `statefulApi()` Sanctum sehingga request same-origin dapat memakai sesi + CSRF. Klien API eksternal tetap memakai Bearer token.

## 2. Matriks hak akses

| Operasi | Admin | Petugas |
|---|---|---|
| Login/logout | Ya | Ya |
| Lihat kategori, lokasi, pemasok, barang, mutasi, permintaan | Ya | Ya |
| Tambah/ubah/hapus kategori, lokasi, pemasok, barang | Ya | Tidak (403) |
| Mencatat mutasi stok | Ya | Ya |
| Mengajukan permintaan barang | Ya | Ya |
| Menyetujui/menolak permintaan | Ya | Tidak (403) |
| Melihat profil `/api/me` | Ya | Ya |

## 3. Daftar endpoint

| Method | Endpoint | Hak | Sukses | Kegagalan umum |
|---|---|---|---|---|
| `POST` | `/login` | Publik | 200 | 422 |
| `POST` | `/logout` | Admin, Petugas | 200 | 401 |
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

Daftar di atas mencakup lebih dari 10 kombinasi method dan endpoint yang diuji. Nama route API memakai prefix `api.` agar tidak bentrok dengan nama route web.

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
curl -X POST http://127.0.0.1:8000/api/categories \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token-admin>" \
  -H "Content-Type: application/json" \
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
curl -X POST http://127.0.0.1:8000/api/items \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token-admin>" \
  -H "Content-Type: application/json" \
  -d '{"category_id":1,"location_id":1,"code":"API-001","name":"Barang API","unit":"Pcs","min_stock":2,"price":15000,"is_active":true}'
```

Respons `201 Created` mengembalikan `stock: 0`. Kolom `stock` sengaja tidak bisa dikirim saat create/update.

### 5.4 Mutasi stok masuk

```bash
curl -X POST http://127.0.0.1:8000/api/stock-movements \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token-petugas>" \
  -H "Content-Type: application/json" \
  -d '{"item_id":1,"type":"in","quantity":10,"note":"Pengadaan API"}'
```

Respons `201 Created` berisi `stock_before`, `stock_after`, relasi `item`, `user`, dan `supplier`. Stok barang ikut diperbarui oleh `StockService`.

### 5.5 Ajukan permintaan barang

```bash
curl -X POST http://127.0.0.1:8000/api/item-requests \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token-petugas>" \
  -H "Content-Type: application/json" \
  -d '{"location_id":2,"note":"Permintaan API","items":[{"item_id":2,"quantity":3}]}'
```

Respons `201 Created` berisi `status: "pending"` dan `details` berisi rincian barang beserta relasi `item`.

### 5.6 Setujui permintaan

```bash
curl -X POST http://127.0.0.1:8000/api/item-requests/1/approve \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token-admin>" \
  -H "Content-Type: application/json" \
  -d '{}'
```

Respons `200 OK` berisi `status: "approved"`, `approved_by`, `approved_at`, dan pesan. Proses ini berjalan dalam satu transaksi: stok divalidasi, dikurangi, dan mutasi keluar dibuat otomatis. Mengulang endpoint yang sama menghasilkan `422`.

### 5.7 Tolak permintaan

```bash
curl -X POST http://127.0.0.1:8000/api/item-requests/1/reject \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token-admin>" \
  -H "Content-Type: application/json" \
  -d '{"rejection_reason":"Stok tidak tersedia"}'
```

## 6. Contoh respons gagal

| Kode | Penyebab | Contoh respons |
|---|---|---|
| 401 | Token tidak ada/tidak valid | `{"message":"Autentikasi diperlukan. Kirim token Bearer yang valid."}` |
| 403 | Role tidak sesuai | `{"message":"Anda tidak memiliki akses untuk tindakan ini."}` |
| 404 | ID tidak ditemukan | `{"message":"Data tidak ditemukan."}` |
| 409 | Data masih direferensikan | `{"message":"Kategori masih digunakan oleh barang."}` |
| 422 | Validasi/login gagal | `{"message":"Kredensial yang diberikan tidak valid.","errors":{"email":["Kredensial yang diberikan tidak valid."]}}` |
| 422 | Validasi Form Request gagal | `{"message":"Validasi gagal.","errors":{"code":["Kode kategori wajib diisi."]}}` |
| 422 | Stok keluar melebihi stok | `{"message":"Stok tidak mencukupi. Stok tersedia 10 Pcs.","errors":{"quantity":["Stok tidak mencukupi. Stok tersedia 10 Pcs."]}}` |

Hapus data yang berhasil mengembalikan `204 No Content` tanpa body.

## 7. Postman

1. Buka Postman, pilih **Import**.
2. Tambahkan `postman/Inventaris-Kantor.postman_collection.json` dan `postman/Inventaris-Kantor-Lokal.postman_environment.json`.
3. Pilih environment **Inventaris Kantor - Lokal**.
4. Jalankan folder **Autentikasi Token** terlebih dahulu. Request **Login admin** dan **Login petugas** otomatis menyimpan `admin_token` dan `petugas_token` ke collection/environment variable.
5. Jalankan folder berikutnya secara berurutan. Koleksi otomatis menyimpan `category_id`, `item_id`, `pending_request_id`, dan `created_request_id`.
6. Koleksi berisi 41 request dalam 7 folder: Autentikasi Token, Kategori, Lokasi, Pemasok, Barang, Mutasi Stok, dan Permintaan Barang.

Setiap request memiliki test script untuk memeriksa status code dan isi respons. Koleksi mencakup skenario sukses serta kegagalan 401, 403, 404, 409, dan 422. Request petugas memakai `petugas_token`; request admin mewarisi `admin_token` dari auth koleksi.

Hasil uji Newman terhadap server lokal: **41 request, 78 assertion, 0 gagal**.

## 8. Pengujian otomatis

```bash
php artisan test
```

Hasil terakhir: **34 tests, 257 assertions, lulus**:

- Unit test: `tests/Unit/StockServiceTest.php` (2 test), `tests/Unit/InventoryModelTest.php` (2 test), dan `tests/Unit/ExampleTest.php`.
- Feature test API: `tests/Feature/ApiInventoryTest.php` (21 test), `tests/Feature/StatefulApiTest.php` (1 test).
- Feature test web: `tests/Feature/WebAccessTest.php` (6 test), `tests/Feature/ExampleTest.php`.

Detail hasil pengujian ada di [test-results.md](test-results.md).
