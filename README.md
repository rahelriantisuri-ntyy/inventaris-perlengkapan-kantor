# Sistem Inventaris Perlengkapan Kantor Fakultas/Kampus

Proyek UTS (Milestone 1) Pengembangan Web — back-end Laravel untuk mengelola barang inventaris, kategori, lokasi, pemasok, mutasi stok, dan permintaan barang. Antarmuka web memakai session + CSRF; REST API memakai HTTP Basic Auth dan pembatasan hak akses berbasis role di sisi server.

## Status

- Milestone: UTS / Back-End fungsional dan teruji
- Tag rilis: `uts-v1.0`
- Repository: <https://github.com/rahelriantisuri-ntyy/inventaris-perlengkapan-kantor>
- Teknologi: Laravel 13, PHP 8.5, MariaDB/MySQL, Blade, Postman

## Fitur utama

- Migrasi, seeder, model, dan relasi Eloquent untuk 7 tabel bisnis.
- CRUD lengkap untuk kategori, lokasi, pemasok, dan barang.
- Pencatatan mutasi stok masuk/keluar dengan riwayat `stock_before` dan `stock_after`.
- Pengajuan permintaan barang dengan rincian banyak barang, lalu persetujuan/penolakan oleh admin.
- Validasi Form Request dengan pesan bahasa Indonesia.
- Login/logout, dua role (`admin`, `petugas`), dan middleware `role` di sisi server.
- REST API JSON dengan 28 route, resource JSON, dan status code 200/201/204/401/403/404/409/422.
- Postman Collection beserta environment lokal dan feature test API.

## Dokumen

- [Analisis kebutuhan dan ERD](docs/requirements-and-erd.md)
- [Diagram ERD (PNG)](docs/erd.png)
- [Dokumentasi REST API](docs/api.md)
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

Sesuaikan koneksi database di `.env`:

```dotenv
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

## Skenario demonstrasi UTS

1. Jalankan `php artisan migrate:fresh --seed` pada database uji.
2. Buka `/login`, masuk sebagai `admin@inventaris.test`, lalu coba akses `/items/create`.
3. Keluar, masuk sebagai `petugas@inventaris.test`, lalu coba akses `/items/create`; server menolak dengan 403.
4. Sebagai petugas, buat mutasi stok masuk dan ajukan permintaan barang.
5. Masuk kembali sebagai admin, lalu setujui permintaan tersebut; stok berkurang dan mutasi keluar otomatis tercatat.
6. Impor Postman Collection dan Environment, lalu jalankan endpoint sukses dan gagal (401, 403, 404, 409, 422).
7. Jalankan `php artisan test` untuk feature test API.

## Pengujian

```bash
php artisan test
```

Hasil terakhir: 22 tests, 214 assertions, lulus. Environment pengujian memakai SQLite in-memory sesuai `phpunit.xml`, sedangkan aplikasi memakai MariaDB.

## Ringkasan struktur

| Path | Isi |
|---|---|
| `database/migrations` | Skema tabel aplikasi dan kolom role pengguna |
| `database/seeders` | Data uji: 2 pengguna, 4 kategori, 4 lokasi, 3 pemasok, 12 barang, 17 mutasi, 3 permintaan |
| `app/Models` | Model beserta relasi Eloquent |
| `app/Services/StockService.php` | Aturan bisnis mutasi stok dan persetujuan permintaan |
| `app/Http/Requests` | Form Request validasi |
| `app/Http/Middleware` | Middleware `role` |
| `app/Http/Controllers` | Controller web dan `Controllers/Api` |
| `app/Http/Resources` | Resource JSON API |
| `routes/web.php`, `routes/api.php` | Definisi route web dan REST API |
| `postman` | Koleksi dan environment pengujian API |
| `docs` | Analisis, ERD, dokumentasi API, logbook |

## Catatan rilis

Milestone 1 sengaja memakai HTTP Basic Auth untuk API sesuai mekanisme autentikasi yang telah dipelajari. Token-based authentication (misalnya Sanctum), deployment, dan automated testing menyeluruh menjadi fokus Milestone 2 (UAS).
