# Sistem Inventaris Perlengkapan Kantor Fakultas/Kampus

Proyek Milestone 2 (UAS) Pengembangan Web — aplikasi Laravel untuk mengelola barang inventaris, kategori, lokasi, pemasok, mutasi stok, dan permintaan barang. Aplikasi web memakai session + CSRF, REST API memakai token Sanctum, dan daftar barang dapat memuat data secara async via Fetch API.

## Status

- Milestone: UAS / Final Product
- Tag rilis: `uas-v1.0` (rilis UTS sebelumnya: `uts-v1.0`)
- Repository: <https://github.com/rahelriantisuri-ntyy/inventaris-perlengkapan-kantor>
- Teknologi: Laravel 13, PHP 8.5, MariaDB/MySQL, Sanctum, Blade, vanilla JavaScript (Fetch API), Postman

## Fitur utama

- Migrasi, seeder, model, dan relasi Eloquent untuk 7 tabel bisnis.
- CRUD lengkap untuk kategori, lokasi, pemasok, dan barang.
- Mutasi stok masuk/keluar dengan riwayat `stock_before` dan `stock_after`.
- Permintaan barang dengan banyak rincian, persetujuan/penolakan admin, dan pengurangan stok otomatis.
- Validasi Form Request dengan pesan bahasa Indonesia.
- Login/logout web, dua role (`admin`, `petugas`), dan middleware `role` di sisi server.
- REST API JSON dengan 30 route dan token Sanctum (`Bearer`), status code 200/201/204/401/403/404/409/422.
- Integrasi Fetch API pada daftar barang: filter, loading, empty state, sukses, dan gagal.
- Tampilan responsif untuk desktop dan layar kecil.
- 4 unit test aturan bisnis + feature test API/web; total 34 test lulus.
- Postman Collection 41 request (7 folder) dengan skenario sukses dan gagal.

## Dokumen

- [Panduan pengguna](docs/user-guide.md)
- [Analisis kebutuhan dan ERD](docs/requirements-and-erd.md)
- [Diagram ERD (PNG)](docs/erd.png)
- [Dokumentasi REST API](docs/api.md)
- [Hasil pengujian](docs/test-results.md)
- [Panduan deployment](docs/deployment.md)
- [Catatan rilis](docs/release-notes.md)
- [Logbook, kontribusi, dan penggunaan AI](docs/logbook.md)
- [Postman Collection](postman/Inventaris-Kantor.postman_collection.json)
- [Postman Environment](postman/Inventaris-Kantor-Lokal.postman_environment.json)

## Instalasi

Prasyarat: PHP 8.5 dengan ekstensi yang dibutuhkan Laravel, Composer, dan MariaDB/MySQL.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database dan domain stateful Sanctum di `.env`:

```dotenv
APP_URL=http://localhost:8000
SANCTUM_STATEFUL_DOMAINS=localhost,localhost:8000,127.0.0.1,127.0.0.1:8000

DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventaris_kantor
DB_USERNAME=root
DB_PASSWORD=
```

Buat database lalu jalankan migrasi dan seeder:

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS inventaris_kantor;"
php artisan migrate:fresh --seed
php artisan serve
```

Aplikasi tersedia di <http://127.0.0.1:8000>. Tidak ada build npm/front-end; aset statis berada di `public/css` dan `public/js`.

## Akun uji

| Email | Kata sandi | Role | Hak utama |
|---|---|---|---|
| `admin@inventaris.test` | `password` | `admin` | CRUD master data, setujui/tolak permintaan |
| `petugas@inventaris.test` | `password` | `petugas` | Lihat data, mutasi stok, ajukan permintaan |

Akun di atas adalah data dummy dari seeder. `.env.example` tidak berisi rahasia; `.env` tidak disimpan di Git.

## Skenario demonstrasi UAS

1. Jalankan `php artisan migrate:fresh --seed` pada database uji.
2. Buka `/login`, masuk sebagai `admin@inventaris.test`, lalu coba akses `/items/create`.
3. Keluar, masuk sebagai `petugas@inventaris.test`, lalu coba akses `/items/create`; server menolak dengan 403.
4. Sebagai petugas, buat mutasi stok masuk dan ajukan permintaan barang.
5. Sebagai admin, setujui permintaan; stok berkurang dan mutasi keluar otomatis tercatat.
6. Buka `/items`, gunakan filter, lalu klik **Muat via API**; tabel dimuat ulang lewat Fetch API `/api/items` dengan status loading/sukses/kosong/gagal.
7. Uji responsif di lebar layar kecil: navigasi dapat digeser, filter menumpuk, tabel dapat di-scroll.
8. Impor Postman Collection dan Environment, jalankan Login admin dan Login petugas, lalu jalankan folder endpoint; koleksi berisi 41 request dan 78 assertion.
9. Jalankan `php artisan test` untuk unit test dan feature test.

## Pengujian

```bash
php artisan test
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature
```

Hasil terakhir: **34 tests, 257 assertions, lulus** (5 unit test, 29 feature test). Environment pengujian memakai SQLite in-memory sesuai `phpunit.xml`, sedangkan aplikasi berjalan di MariaDB.

Uji Postman via Newman terhadap server lokal: **41 request, 78 assertions, 0 gagal**.

## Deployment

Panduan konfigurasi produksi tersedia di [docs/deployment.md](docs/deployment.md). Aplikasi belum dipublikasikan ke URL publik karena membutuhkan akses hosting/VPS milik kelompok; langkah deployment dan checklist produksi sudah disiapkan.

## Ringkasan struktur

| Path | Isi |
|---|---|
| `database/migrations` | Skema tabel aplikasi, role pengguna, dan token Sanctum |
| `database/seeders` | Data uji: 2 pengguna, 4 kategori, 4 lokasi, 3 pemasok, 12 barang, 17 mutasi, 3 permintaan |
| `app/Models` | Model beserta relasi Eloquent; `User` memakai `HasApiTokens` |
| `app/Services/StockService.php` | Aturan bisnis mutasi stok dan persetujuan permintaan |
| `app/Http/Requests` | Form Request validasi |
| `app/Http/Middleware` | Middleware `role` |
| `app/Http/Controllers` | Controller web dan `Controllers/Api` |
| `app/Http/Resources` | Resource JSON API |
| `routes/web.php`, `routes/api.php` | Route web dan REST API berprefix nama `api.*` |
| `public/js/items-api.js` | Integrasi Fetch API daftar barang |
| `public/css/app.css` | Gaya responsif |
| `postman` | Koleksi 41 request dan environment lokal |
| `tests/Unit`, `tests/Feature` | Unit test aturan bisnis dan feature test API/web |
| `docs` | Panduan pengguna, analisis/ERD, API, pengujian, deployment, rilis, logbook |

## Catatan rilis

Rilis `uas-v1.0` membawa perubahan dari UTS: autentikasi API pindah dari Basic Auth ke Sanctum Bearer token, integrasi Fetch API, perbaikan responsif, optimasi query dasbor, penambahan unit/feature test, perbaikan prefix nama route API, dan dokumentasi akhir. Detail ada di [docs/release-notes.md](docs/release-notes.md).
