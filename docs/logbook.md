# Logbook, Kontribusi, dan Penggunaan AI

## 1. Ringkasan kolaborasi

Repository: <https://github.com/rahelriantisuri-ntyy/inventaris-perlengkapan-kantor>

Setiap anggota memakai akun GitHub sendiri, branch fitur, commit bermakna, pull request, dan review sebelum merge ke `main`. Reviewer untuk PR #1–#4 adalah `keysa-123`; reviewer PR #5 adalah `rahelriantisuri-ntyy`.

| Anggota | Branch | Commit utama | PR / bukti | Kontribusi |
|---|---|---|---|---|
| `rahelriantisuri-ntyy` | `feat/database` | `91869d9`, `ae5e2be`, `59ab6fe` | [#1](https://github.com/rahelriantisuri-ntyy/inventaris-perlengkapan-kantor/pull/1) | Inisialisasi proyek, konfigurasi MariaDB, 8 migration, 8 model, relasi Eloquent, seeder konsisten. |
| `gabriela469` | `feat/validasi-auth` | `196edfc` | [#2](https://github.com/rahelriantisuri-ntyy/inventaris-perlengkapan-kantor/pull/2) | Login/logout, password hash, middleware `role`, Form Request, pesan validasi bahasa Indonesia, halaman error 403/404/419/500. |
| `Novita2511` | `feat/crud-stok` | `7d4ccf4`, `96a1523` | [#3](https://github.com/rahelriantisuri-ntyy/inventaris-perlengkapan-kantor/pull/3) | Routing dan controller CRUD, `StockService`, mutasi stok, persetujuan/penolakan permintaan, seluruh tampilan Blade, dashboard. |
| `astria-io` | `feat/api-pengujian` | `37e238b` | [#4](https://github.com/rahelriantisuri-ntyy/inventaris-perlengkapan-kantor/pull/4) | REST API JSON, Resource, error JSON 401/404, Postman Collection + environment, feature test API. |
| `keysa-123` | `docs` | commit dokumentasi pada branch ini | [#5](https://github.com/rahelriantisuri-ntyy/inventaris-perlengkapan-kantor/pull/5) | Review PR #1–#4, README, analisis kebutuhan, ERD Mermaid + PNG, dokumentasi API, logbook, catatan AI, rilis `uts-v1.0`. |

## 2. Logbook pengerjaan

| Tahap | Aktivitas | Bukti |
|---|---|---|
| Inisiasi | Menetapkan studi kasus inventaris kantor, aktor admin/petugas, daftar tabel, dan pembagian tugas. | `docs/requirements-and-erd.md`, commit `59ab6fe` |
| Fondasi database | Membuat migration untuk `categories`, `locations`, `suppliers`, `items`, `stock_movements`, `item_requests`, `item_request_details`, serta kolom `role` pada `users`. | Commit `91869d9`, PR #1 |
| Data uji | Menambahkan seeder 2 akun, 4 kategori, 4 lokasi, 3 pemasok, 12 barang, 17 mutasi, dan 3 permintaan dengan data yang saling konsisten. | Commit `ae5e2be`, PR #1 |
| Keamanan dan validasi | Menambahkan login/logout, hash password, middleware role server-side, 9 Form Request, dan halaman error. | Commit `196edfc`, PR #2 |
| Bisnis inti | Membangun CRUD empat entitas utama, mutasi stok, pengajuan permintaan, serta persetujuan dengan transaksi dan `lockForUpdate()`. | Commit `7d4ccf4`, `96a1523`, PR #3 |
| Antarmuka web | Menambahkan layout, dashboard, halaman daftar/form/detail, pagination, dan skrip penambahan rincian permintaan. | Commit `96a1523`, PR #3 |
| REST API | Menambahkan 28 route dengan Basic Auth, Resource JSON, RBAC, filter, pagination, dan status code 200/201/204/401/403/404/409/422. | Commit `37e238b`, PR #4 |
| Pengujian API | Membuat 39 request Postman dan 20 feature test API; seluruh suite 22 test lulus. | `postman/`, `tests/Feature/ApiInventoryTest.php`, PR #4 |
| Dokumentasi UTS | Menyusun README, analisis, ERD, dokumentasi API, logbook, dan catatan penggunaan AI. | PR #5 |
| Rilis | Menandai commit akhir UTS dengan tag `uts-v1.0`. | Git tag |

## 3. Verifikasi manual yang dilakukan

| Pengujian | Hasil |
|---|---|
| `php artisan migrate:fresh --seed` | Skema dan data uji berhasil dibuat ulang. |
| Login admin/petugas | Berhasil; sesi web dan CSRF berjalan. |
| Akses `/items/create` sebagai petugas | Ditolak server dengan 403. |
| Validasi kategori kosong | Ditolak dengan pesan bahasa Indonesia. |
| Mutasi keluar melebihi stok | Ditolak 422; stok tidak berubah. |
| Persetujuan permintaan | Stok berkurang dan mutasi keluar dibuat otomatis. |
| Hapus barang/kategori yang masih dipakai | Ditolak 409. |
| Endpoint API via `curl` | Status 200/201/204/401/403/404/409/422 sesuai dokumentasi. |
| `php artisan test` | 22 tests, 214 assertions, lulus. |

## 4. Penggunaan AI

| Alat | Tujuan | Hasil yang dipakai | Verifikasi manual |
|---|---|---|---|
| OpenCode AI assistant (model Big Pickle) | Membantu menyusun dan meninjau kode Laravel, migration, model, controller, Form Request, resource API, Postman Collection, dan feature test sesuai permintaan kelompok. | Kerangka kode dan perbaikan yang sudah disesuaikan dengan konvensi proyek; seluruh file akhir tetap dibaca dan dipahami oleh anggota sebelum commit. | `php artisan test`, `php artisan route:list`, `php -l`, migrasi/seed ulang, serta uji `curl` dan alur web manual. |
| Bantuan AI untuk dokumen | Merapikan README, ERD Mermaid, dokumentasi API, dan logbook agar sesuai format panduan UTS. | Dokumen di `docs/` dan README ini. | Dicocokkan dengan implementasi migration, route, controller, dan hasil pengujian. |

Keputusan teknis tetap diambil mahasiswa: pemilihan HTTP Basic Auth untuk UTS, penundaan Sanctum ke UAS, pembagian role, aturan bisnis stok, struktur branch/PR, dan isi dokumen. AI tidak dipakai pada asesmen individu, live coding, atau tanya jawab teknis.

## 5. Sumber eksternal

- Dokumentasi Laravel: <https://laravel.com/docs>
- Dokumentasi PHP: <https://www.php.net/docs.php>
- Dokumentasi Postman: <https://learning.postman.com/docs/>
- Dokumentasi Git/GitHub: <https://git-scm.com/doc> dan <https://docs.github.com>
- Dependensi pihak ketiga tercantum di `composer.json`/`composer.lock` dengan lisensi masing-masing; tidak ada kode pihak ketiga yang disalin tanpa atribusi.

## 6. Catatan untuk UAS

Hasil UTS ini menjadi baseline Milestone 2. Backlog awal UAS: token authentication (Sanctum), integrasi front-end ke API dengan Fetch/Axios, unit test tambahan untuk aturan bisnis, optimasi query relasi, deployment, dan pembaruan dokumentasi akhir.
