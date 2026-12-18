# Catatan Rilis

## uas-v1.0 — Milestone 2 (UAS)

Rilis akhir proyek Sistem Inventaris Perlengkapan Kantor. Baseline rilis sebelumnya: `uts-v1.0`.

### Perubahan utama

- **Autentikasi API Sanctum**: Basic Auth diganti token Bearer Sanctum; route `POST /api/login`, `POST /api/logout`, `GET /api/me`; seluruh endpoint dilindungi `auth:sanctum`; respons 401 JSON. (#6)
- **Integrasi front-end**: tombol **Muat via API** pada daftar barang memakai Fetch API dengan filter, status loading, empty state, sukses, dan gagal; `statefulApi()` Sanctum dipakai untuk request same-origin dengan sesi + CSRF. (#8)
- **UI responsif**: navigasi dapat digeser, filter/tombol menumpuk di layar kecil, tabel dapat di-scroll horizontal, dan form mobile diperbaiki. (#8)
- **Optimasi query**: tiga agregat statistik dasbor digabung menjadi satu query; total query dasbor turun dari 4 menjadi 2. (#7)
- **Pengujian**: ditambah unit test aturan bisnis (`StockServiceTest`, `InventoryModelTest`) dan feature test web (`WebAccessTest`, `StatefulApiTest`); total **34 tests, 257 assertions** lulus. (#8, #9)
- **Perbaikan route**: nama route API diberi prefix `api.` agar tidak menimpa nama route web (`categories.index`, `items.index`, dst.). (#9)
- **Postman**: koleksi difinalkan untuk Bearer token dengan login admin/petugas dan variabel token terpisah; 41 request, 78 assertion lulus via Newman. (#9)
- **Dokumentasi akhir**: README, analisis kebutuhan/ERD, dokumentasi API, panduan pengguna, hasil pengujian, panduan deployment, catatan rilis, dan logbook/kontribusi diperbarui. (PR dokumentasi UAS)

### Kontribusi UAS

| Anggota | Branch | PR | Kontribusi |
|---|---|---|---|
| `gabriela469` | `feat/uas-sanctum-auth` | #6 | Migrasi autentikasi API ke Sanctum token, login/logout/me, test API. |
| `rahelriantisuri-ntyy` | `feat/uas-optimasi` | #7 | Optimasi query agregat dasbor. |
| `Novita2511` | `feat/uas-ui-integrasi` | #8 | Integrasi Fetch API, stateful Sanctum, perbaikan UI responsif. |
| `astria-io` | `feat/uas-testing-postman` | #9 | Unit test, feature test web, finalisasi Postman, perbaikan nama route API. |
| `keysa-123` | `docs/uas-final` | PR dokumentasi UAS | Review/merge PR UAS, README, seluruh dokumen akhir, tag `uas-v1.0`. |

### Known limitations

- URL demo publik belum tersedia karena membutuhkan hosting/VPS kelompok; panduan deploy dan checklist produksi sudah disiapkan di `docs/deployment.md`.
- Akun demo seeder memakai kata sandi `password`; wajib diganti/dihapus sebelum dipakai publik.
- Optimasi yang diukur fokus pada query dasbor; query relasi lain sudah memakai eager loading (`with`).
