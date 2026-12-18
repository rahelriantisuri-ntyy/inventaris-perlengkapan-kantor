# Hasil Pengujian

## 1. Ringkasan

| Jenis pengujian | Perintah | Hasil |
|---|---|---|
| Seluruh test PHP | `php artisan test` | **34 tests, 257 assertions, lulus** |
| Unit test | `php artisan test --testsuite=Unit` | **5 tests, 14 assertions, lulus** |
| Feature test | `php artisan test --testsuite=Feature` | **29 tests, 243 assertions, lulus** |
| Postman via Newman | `npx newman run postman/Inventaris-Kantor.postman_collection.json -e postman/Inventaris-Kantor-Lokal.postman_environment.json` | **41 request, 78 assertions, 0 gagal** |
| Pemeriksaan sintaks JS | `node --check public/js/items-api.js` | valid |
| Migrasi MariaDB | `php artisan migrate` | tabel `personal_access_tokens` dibuat |

Environment test memakai SQLite in-memory sesuai `phpunit.xml`; aplikasi manual diuji pada MariaDB 11.8.

## 2. Unit test aturan bisnis

| File | Test | Yang diverifikasi |
|---|---|---|
| `tests/Unit/StockServiceTest.php` | `test_stock_in_records_ledger_and_updates_stock` | Mutasi masuk mencatat stok sebelum/sesudah dan menambah stok barang. |
| `tests/Unit/StockServiceTest.php` | `test_stock_out_rejects_quantity_above_available_stock` | Mutasi keluar melebihi stok ditolak, stok dan jumlah mutasi tidak berubah. |
| `tests/Unit/InventoryModelTest.php` | `test_item_is_low_stock_when_stock_reaches_minimum` | Batas stok menipis `stock <= min_stock`. |
| `tests/Unit/InventoryModelTest.php` | `test_only_pending_item_request_can_be_processed` | Hanya status `pending` yang dapat diproses. |
| `tests/Unit/ExampleTest.php` | `test_that_true_is_true` | Sanity check PHPUnit. |

## 3. Feature test API

`tests/Feature/ApiInventoryTest.php` mencakup 21 test untuk:

- login token admin/petugas, validasi login gagal, akses tanpa token 401, profil `/api/me`, logout dan token tidak berlaku lagi;
- CRUD kategori, lokasi, pemasok, barang beserta validasi 422, 404, 409, dan pembatasan role petugas 403;
- filter daftar barang, stok menipis, dan relasi;
- mutasi stok masuk/keluar, stok tidak cukup, jenis mutasi tidak valid;
- permintaan barang, persetujuan, penolakan, proses ulang ditolak, dan otorisasi admin.

`tests/Feature/StatefulApiTest.php` memverifikasi request API dari sesi web stateful memakai Sanctum.

## 4. Feature test web

`tests/Feature/WebAccessTest.php` mencakup 6 test:

- tamu diarahkan ke login;
- petugas ditolak 403 pada halaman tambah barang;
- admin dapat membuka halaman tambah barang;
- admin dapat membuat kategori dan input kosong ditolak validasi;
- admin dapat menyetujui permintaan dari web dan stok berkurang sesuai rincian;
- dasbor menjalankan tepat satu query agregat statistik barang.

`tests/Feature/ExampleTest.php` memeriksa halaman awal dapat diakses.

## 5. Optimasi query dasbor

**Masalah:** `DashboardController` sebelumnya menjalankan tiga query terpisah untuk jumlah barang, jumlah stok menipis, dan nilai inventaris.

**Perubahan:** ketiga agregat digabung menjadi satu query `SELECT COUNT(*), SUM(CASE WHEN stock <= min_stock ...), SUM(stock * price)`.

| Indikator | Sebelum | Sesudah |
|---|---|---|
| Query statistik barang | 3 | 1 |
| Total query dasbor | 4 | 2 |
| Jumlah test regresi | 0 | 1 (`test_dashboard_uses_single_item_statistics_aggregate`) |

Test regresi mengaktifkan query log, meminta halaman dasbor, lalu memastikan query agregat `SUM(CASE WHEN stock <= min_stock` hanya muncul satu kali. Nilai tampilan dasbor tidak berubah.

## 6. Postman Collection

Koleksi `postman/Inventaris-Kantor.postman_collection.json` berisi 7 folder dan 41 request:

1. Autentikasi Token (5 request)
2. Kategori (8 request)
3. Lokasi (4 request)
4. Pemasok (3 request)
5. Barang (7 request)
6. Mutasi Stok (5 request)
7. Permintaan Barang (9 request)

Skenario yang dicakup: sukses 200/201/204 serta gagal 401, 403, 404, 409, 422. Login admin dan login petugas menyimpan token ke variabel terpisah. Newman run terakhir: **41 request, 78 assertions, 0 failures**.

## 7. Catatan data uji

Newman run mengubah data pada database lokal (menambah/menghapus data uji serta memproses permintaan). Sebelum rilis/demo, database lokal dikembalikan ke baseline seeder dengan:

```bash
php artisan migrate:fresh --seed
```
