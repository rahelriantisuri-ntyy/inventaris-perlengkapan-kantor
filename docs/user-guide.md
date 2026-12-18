# Panduan Pengguna

Panduan ini menjelaskan cara memakai aplikasi web Sistem Inventaris Perlengkapan Kantor untuk dua role: **admin** dan **petugas**.

## 1. Masuk dan keluar

1. Buka aplikasi di `http://127.0.0.1:8000` (atau URL deployment yang diberikan).
2. Isi email dan kata sandi, lalu klik **Masuk**.
3. Setelah berhasil, pengguna diarahkan ke dasbor.
4. Klik **Keluar** di kanan atas untuk mengakhiri sesi.

Akun demo:

| Role | Email | Kata sandi |
|---|---|---|
| Admin | `admin@inventaris.test` | `password` |
| Petugas | `petugas@inventaris.test` | `password` |

## 2. Dasbor

Dasbor menampilkan ringkasan jumlah barang, jumlah barang dengan stok menipis, jumlah permintaan yang menunggu keputusan, dan nilai inventaris. Di bawahnya tampil daftar barang stok menipis, mutasi terbaru, serta permintaan yang menunggu.

## 3. Admin: mengelola data master

Menu yang tersedia untuk admin:

- **Kategori**: tambah, ubah, hapus, cari kategori.
- **Lokasi**: tambah, ubah, hapus, cari lokasi.
- **Pemasok**: tambah, ubah, hapus, cari pemasok.
- **Barang**: tambah, ubah, hapus, filter berdasarkan kategori, lokasi, kata kunci, dan stok menipis.

Catatan penting:

- Stok barang baru selalu `0`. Stok hanya berubah melalui mutasi stok.
- Data yang masih dipakai barang atau mutasi tidak dapat dihapus; aplikasi menampilkan pesan konflik.
- Kolom bertanda wajib harus diisi; kesalahan input ditampilkan dalam bahasa Indonesia.

## 4. Mutasi stok

Admin dan petugas dapat mencatat mutasi melalui menu **Mutasi Stok**:

1. Pilih barang.
2. Pilih jenis **Masuk** atau **Keluar**.
3. Isi jumlah, pemasok (opsional untuk masuk), catatan, dan waktu mutasi.
4. Simpan. Stok barang langsung diperbarui dan riwayat mencatat stok sebelum/sesudah.

Mutasi keluar yang melebihi stok tersedia akan ditolak.

## 5. Permintaan barang

Petugas (dan admin) dapat mengajukan permintaan melalui menu **Permintaan Barang**:

1. Klik **Ajukan Permintaan**.
2. Pilih lokasi tujuan dan isi catatan.
3. Tambahkan satu atau lebih barang beserta jumlahnya.
4. Simpan; status permintaan menjadi **Menunggu**.

Admin lalu membuka detail permintaan dan memilih:

- **Setujui**: stok barang dikurangi otomatis dan mutasi keluar dibuat. Jika stok tidak mencukupi, persetujuan ditolak.
- **Tolak**: isi alasan penolakan. Status menjadi **Ditolak**.

Permintaan yang sudah diproses tidak dapat disetujui atau ditolak ulang.

## 6. Integrasi API pada daftar barang

Di halaman **Barang**, setelah memilih filter, klik **Muat via API**. Aplikasi mengambil data dari endpoint `/api/items` melalui Fetch API memakai sesi login dan CSRF, lalu memperbarui tabel tanpa memuat ulang halaman.

Status yang ditampilkan:

- **Memuat...** saat permintaan berjalan.
- Jumlah data yang berhasil dimuat.
- Pesan kosong bila filter tidak menemukan barang.
- Pesan kesalahan berwarna merah bila permintaan gagal.

Pengguna dengan sesi web tidak perlu menempelkan token Bearer manual. Klien API eksternal (Postman/curl) tetap memakai token dari `/api/login`.

## 7. Tampilan pada layar kecil

Aplikasi dapat dipakai di ponsel/tablet:

- Navigasi atas dapat digeser horizontal.
- Filter dan tombol menumpuk satu kolom.
- Tabel dapat di-scroll horizontal.
- Form dan aksi detail menyesuaikan lebar layar.

## 8. Batasan role

Petugas tidak melihat tombol tambah/ubah/hapus untuk data master dan tidak dapat membuka URL admin secara langsung; server menolak dengan halaman **403**. Jika sesi habis, pengguna diarahkan kembali ke halaman login.
