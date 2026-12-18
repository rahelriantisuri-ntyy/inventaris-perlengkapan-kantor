# Panduan Deployment

Dokumen ini menyiapkan aplikasi untuk berjalan di server produksi. Aplikasi tidak membutuhkan build npm; seluruh aset berada di `public/`.

## 1. Kebutuhan server

- PHP 8.5 dengan ekstensi Laravel (pdo_mysql, mbstring, openssl, tokenizer, xml, ctype, fileinfo, bcmath).
- Composer.
- MariaDB 10.6+ atau MySQL 8+.
- Web server (Nginx/Apache) dengan document root diarahkan ke folder `public/`.
- HTTPS aktif.

## 2. Konfigurasi environment produksi

Salin `.env.example` menjadi `.env`, lalu sesuaikan minimal:

```dotenv
APP_NAME="Inventaris Kantor"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://inventaris.example.ac.id
APP_KEY=base64:...
SANCTUM_STATEFUL_DOMAINS=inventaris.example.ac.id

DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventaris_kantor
DB_USERNAME=inventaris_app
DB_PASSWORD=ganti-dengan-rahasia-kuat

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=database
LOG_LEVEL=warning
```

Ketentuan keamanan:

- `APP_DEBUG=false` wajib agar stack trace dan isi `.env` tidak tampil.
- Gunakan user database khusus aplikasi dengan hak pada database tersebut saja, bukan `root`.
- Jangan commit `.env`, `APP_KEY`, token Sanctum, atau password ke Git.
- `SANCTUM_STATEFUL_DOMAINS` harus berisi domain aplikasi agar Fetch API dari sesi web berjalan.
- Token API disimpan ter-hash oleh Sanctum dan dikirim lewat header `Authorization: Bearer`.

## 3. Langkah deploy

```bash
git clone https://github.com/rahelriantisuri-ntyy/inventaris-perlengkapan-kantor.git
cd inventaris-perlengkapan-kantor
git checkout uas-v1.0
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

Buat database dan user, lalu:

```bash
php artisan migrate --force
php artisan db:seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link
```

Atur permission tulis:

```bash
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache
```

Contoh blok Nginx:

```nginx
server {
    listen 443 ssl http2;
    server_name inventaris.example.ac.id;
    root /var/www/inventaris-perlengkapan-kantor/public;

    index index.php;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        fastcgi_pass unix:/run/php/php8.5-fpm.sock;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    client_max_body_size 10m;
}
```

## 4. Verifikasi setelah deploy

1. Buka `https://<domain>/login`; pastikan halaman muncul dan redirect HTTP ke HTTPS aktif.
2. Login admin, buka dasbor dan `/items`.
3. Klik **Muat via API** di `/items`; pastikan data termuat via Fetch API tanpa error CSRF.
4. Uji API:

```bash
curl -X POST https://<domain>/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@inventaris.test","password":"password","device_name":"server-check"}'

curl https://<domain>/api/items \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <token>"
```

5. Pastikan respons error produksi tidak menampilkan stack trace (`APP_DEBUG=false`).
6. Ganti kata sandi akun demo seeder sebelum dipakai publik, atau hapus akun demo.

## 5. Pembaruan aplikasi

```bash
git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 6. URL demo dan status hosting

Aplikasi berjalan dan diuji lokal pada `http://127.0.0.1:8000` dengan MariaDB 11.8. Publikasi ke URL publik membutuhkan server/VPS/akun hosting milik kelompok (domain, kredensial SSH, dan database produksi) yang belum tersedia saat pengerjaan, sehingga URL demo publik belum dapat dibuat. Langkah di atas adalah checklist deploy siap pakai; setelah server tersedia, ganti placeholder domain pada `APP_URL` dan `SANCTUM_STATEFUL_DOMAINS`, lalu isi URL demo di README dan laporan.
