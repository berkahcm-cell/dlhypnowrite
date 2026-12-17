# Panduan Hosting dlhypnowrite

Panduan ini membahas dua cara hosting yang umum:

1. **Shared hosting / cPanel** — paling mudah dan murah, tetapi bergantung pada fitur yang disediakan paket hosting.
2. **VPS dengan Docker** — direkomendasikan untuk produksi karena MySQL, Redis, queue, scheduler, dan Nginx sudah terisolasi.

Untuk detail Docker produksi, backup, dan reverse proxy TLS, lihat juga [DEPLOYMENT.md](DEPLOYMENT.md).

## 1. Rekomendasi Cepat

| Kebutuhan | Pilihan |
|---|---|
| Demo, kampus kecil, anggaran terbatas | Shared hosting cPanel dengan PHP 8.2+, MySQL 8, SSH/Terminal, dan cron |
| Produksi dengan lalu lintas lebih tinggi | VPS Ubuntu + Docker Compose |
| Hosting tidak menyediakan SSH/Terminal atau cron | **Jangan gunakan shared hosting**; gunakan VPS |
| Hosting tidak mengizinkan document root ke folder `public` | Gunakan VPS atau hosting yang mendukung Laravel |

## 2. Kebutuhan Server

- PHP **8.2 atau lebih baru** (disarankan 8.3).
- Ekstensi PHP: `pdo_mysql`, `mbstring`, `intl`, `gd`, `zip`, `fileinfo`, `openssl`, `curl`, `xml`, `dom`, `tokenizer`, `bcmath`.
- MySQL **8.0+** dengan charset `utf8mb4`.
- Composer 2 atau akses untuk mengunggah folder `vendor` hasil build lokal.
- SSH/Terminal untuk menjalankan Artisan, atau akses setara dari penyedia hosting.
- Cron job untuk scheduler.
- HTTPS/SSL.
- Kapasitas storage yang cukup untuk file materi, portofolio, dataset, avatar, poster, dan backup.
- Batas upload minimal: `upload_max_filesize=25M`, `post_max_size=30M`, `memory_limit=256M`.

Node.js **tidak wajib ada di server**. Aset frontend dapat dibangun di komputer lokal lalu folder `public/build` diunggah.

## 3. Persiapan Sebelum Upload

Di komputer lokal:

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
```

Pastikan:

- folder `public/build` berisi aset hasil build;
- folder `public/sw.js`, `public/manifest.webmanifest`, ikon, dan audio ikut terunggah;
- `vendor/` sudah berisi dependensi produksi tanpa paket development;
- file `.env` **tidak** ikut diunggah ke folder yang dapat diakses publik;
- `node_modules/` tidak diunggah.

Jika hosting menyediakan SSH, Composer, dan Node, langkah build dapat dilakukan langsung di server.

## 4. Shared Hosting / cPanel

### 4.1 Buat database MySQL

1. Masuk ke cPanel → **MySQL Databases**.
2. Buat database, misalnya `dlhypnowrite`.
3. Catat nama lengkap database dan user, biasanya berawalan akun hosting:
   - database: `username_dlhypnowrite`
   - user: `username_dlhw`
4. Buat password kuat dan berikan user tersebut semua hak akses pada database.

### 4.2 Unggah aplikasi di luar `public_html`

1. Buat folder, misalnya `/home/USERNAME/dlhypnowrite`.
2. Unggah proyek ke folder tersebut melalui Git, File Manager, atau ZIP.
3. Jangan menaruh `.env`, `vendor`, `storage`, atau kode aplikasi di dalam `public_html`.

Jika memakai Git:

```bash
cd ~/dlhypnowrite
git clone <url-repositori> .
```

Jika hosting tidak menyediakan Composer, unggah folder `vendor` dari hasil `composer install --no-dev` di lokal.

### 4.3 Arahkan document root ke `public`

Document root domain/subdomain harus mengarah ke:

```text
/home/USERNAME/dlhypnowrite/public
```

Di cPanel, atur melalui **Domains** atau **Addon Domains/Subdomains** → Document Root. Jika opsi ini tidak tersedia, minta support hosting mengarahkan document root, atau gunakan VPS. Jangan mengarahkan document root ke root proyek karena `.env` dan kode dapat terekspos.

### 4.4 Konfigurasi `.env`

Salin `.env.example` menjadi `.env`, lalu isi nilai produksi. Contoh:

```dotenv
APP_NAME=dlhypnowrite
APP_ENV=production
APP_DEBUG=false
APP_URL=https://dlhypnowrite.example.ac.id
APP_KEY=base64:...
APP_VERSION=2.1.0

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=username_dlhypnowrite
DB_USERNAME=username_dlhw
DB_PASSWORD=<password-kuat>

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=database

LOG_CHANNEL=daily
LOG_LEVEL=warning

MAIL_MAILER=smtp
MAIL_HOST=<smtp-host>
MAIL_PORT=587
MAIL_USERNAME=<user>
MAIL_PASSWORD=<password>
MAIL_FROM_ADDRESS=noreply@example.ac.id
MAIL_FROM_NAME="dlhypnowrite Dr Mimin Sahmini"

# Isi hanya jika aplikasi berada di belakang reverse proxy/CDN yang tepercaya.
# TRUSTED_PROXIES=*
```

Catatan:

- `DB_HOST` di shared hosting kadang `localhost`, bukan `127.0.0.1`. Ikuti petunjuk hosting.
- Jangan pernah memakai `APP_DEBUG=true` di produksi.
- `SESSION_SECURE_COOKIE=true` hanya berlaku jika situs sudah HTTPS.
- Untuk shared hosting yang tidak menyediakan Redis, gunakan `SESSION_DRIVER=database`, `CACHE_STORE=database`, dan `QUEUE_CONNECTION=database`.

Jika Terminal tersedia:

```bash
cd ~/dlhypnowrite
cp .env.example .env
php artisan key:generate
```

Jika tidak ada Terminal, buat `APP_KEY` di lokal dengan `php artisan key:generate --show`, lalu tempel hasilnya ke `.env`.

### 4.5 Izin folder

```bash
mkdir -p storage/app/backups storage/app/private storage/app/public \
  storage/framework/cache storage/framework/sessions storage/framework/views \
  storage/logs bootstrap/cache
chmod -R 775 storage bootstrap/cache
chmod 640 .env
```

Jika hosting memakai PHP-FPM dengan user berbeda, pastikan user PHP dapat menulis ke `storage` dan `bootstrap/cache`. Jangan memakai `777` untuk seluruh folder.

### 4.6 Migrasi dan optimasi

```bash
cd ~/dlhypnowrite
php artisan storage:link
php artisan migrate --force
php artisan optimize
```

Jangan menjalankan `db:seed` berisi akun demo di produksi. Setelah migrasi, buat administrator produksi:

```bash
php artisan dlhw:create-admin admin@example.ac.id \
  --name="Administrator" \
  --password="<password-kuat>"
```

Jika tidak memiliki Terminal, paket hosting ini kurang cocok untuk Laravel produksi; gunakan VPS atau minta support hosting menjalankan perintah Artisan.

### 4.7 Cron scheduler

Tanpa scheduler, pengingat tenggat (07.00 WIB) dan backup otomatis (02.00 WIB) tidak berjalan.

Di cPanel → **Cron Jobs**, tambahkan:

```cron
* * * * * /usr/local/bin/php /home/USERNAME/dlhypnowrite/artisan schedule:run >> /dev/null 2>&1
```

Path PHP harus sesuai versi PHP yang dipilih. Cek dengan:

```bash
which php
```

atau gunakan path seperti `/usr/local/bin/ea-php83`.

### 4.8 Queue worker (opsional)

Jika `QUEUE_CONNECTION=database` dan fitur antrean dipakai, tambahkan cron:

```cron
* * * * * /usr/local/bin/php /home/USERNAME/dlhypnowrite/artisan queue:work --stop-when-empty --max-time=50 >> /dev/null 2>&1
```

Untuk VPS, jalankan queue worker sebagai service Supervisor agar lebih andal.

### 4.9 SSL dan HTTPS

1. Aktifkan AutoSSL atau Let's Encrypt di cPanel.
2. Pastikan `APP_URL` memakai `https://`.
3. Aktifkan redirect HTTP → HTTPS.
4. Set `SESSION_SECURE_COOKIE=true`.
5. Uji login, upload, dan Livewire setelah HTTPS aktif.

### 4.10 Email

Gunakan SMTP resmi kampus/penyedia email. Hindari fungsi `mail()` server shared hosting karena sering masuk spam atau diblokir. Setelah konfigurasi:

```bash
php artisan config:clear
php artisan optimize
```

Uji dengan mendaftar agenda atau memicu notifikasi dari aplikasi.

### 4.11 Backup

Scheduler sudah menjalankan `dlhw:backup` setiap hari pukul 02.00 WIB. Arsip tersimpan di:

```text
storage/app/backups/
```

Pastikan:

- `mysqldump` tersedia di PATH server. Jika tidak, atur `DB_DUMP_BINARY` dan `DB_RESTORE_BINARY` di `.env`.
- arsip disalin ke penyimpanan offsite (Google Drive, S3, atau server lain);
- retensi arsip diatur agar disk tidak penuh;
- restore diuji di staging, bukan langsung di produksi.

Perintah manual:

```bash
php artisan dlhw:backup
php artisan dlhw:restore storage/app/backups/<arsip>.zip --check
php artisan dlhw:restore storage/app/backups/<arsip>.zip --force
```

### 4.12 Keamanan

- Hapus akun demo dan jangan jalankan seeder produksi.
- Ganti semua password default.
- Batasi akses `/admin` melalui VPN/IP allowlist bila memungkinkan.
- Jangan menaruh `.env` di dalam document root.
- Aktifkan HTTPS dan HSTS.
- Perbarui PHP, Laravel, Filament, dan dependensi secara berkala.
- Jangan mengekspos folder `storage/app/backups` melalui web.
- Pantau `storage/logs/laravel.log` dan log hosting.

## 5. VPS dengan Docker (Direkomendasikan)

Ikuti langkah rinci di [DEPLOYMENT.md](DEPLOYMENT.md). Ringkasnya:

```bash
# Di VPS
sudo apt update && sudo apt install -y git docker.io docker-compose-plugin
git clone <url-repositori> /opt/dlhypnowrite
cd /opt/dlhypnowrite
cp .env.docker.example .env
# isi APP_KEY, APP_URL, DB_PASSWORD, DB_ROOT_PASSWORD, SMTP, dsb.
docker compose build
docker compose up -d
docker compose exec app php artisan migrate --force
docker compose exec app php artisan dlhw:create-admin admin@example.ac.id --name="Administrator"
docker compose exec app php artisan optimize
```

Konfigurasi penting:

- Service `db` memakai `mysql:8.0`.
- Service `web` berjalan di `127.0.0.1:8080`; reverse proxy TLS di host meneruskan domain ke port tersebut.
- `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain`.
- Reverse proxy host: contoh di [docker/nginx/reverse-proxy.example.conf](../docker/nginx/reverse-proxy.example.conf).
- Sertifikat dengan Certbot/Let's Encrypt.
- Buka firewall hanya port 80/443 (dan SSH); MySQL tidak diekspos ke publik.
- Service `queue` dan `scheduler` sudah tersedia di Docker Compose.

## 6. VPS Tanpa Docker (Ringkas)

Jika tidak memakai Docker:

1. Install Nginx, PHP-FPM 8.2/8.3 beserta ekstensi, MySQL 8, Composer, dan Node.
2. Buat database dan user MySQL.
3. Clone aplikasi ke `/var/www/dlhypnowrite`.
4. Jalankan `composer install --no-dev --optimize-autoloader` dan `npm ci && npm run build`.
5. Buat `.env` produksi seperti pada bagian shared hosting.
6. Arahkan Nginx `root` ke `/var/www/dlhypnowrite/public`.
7. Atur `try_files $uri $uri/ /index.php?$query_string;` dan blokir akses ke dotfile.
8. Set permission `storage` dan `bootstrap/cache` untuk user PHP-FPM.
9. Jalankan `php artisan migrate --force`, `php artisan optimize`, dan buat admin.
10. Tambahkan cron `schedule:run` dan Supervisor untuk `queue:work`.
11. Pasang SSL Certbot dan aktifkan HTTPS.

Contoh konfigurasi Nginx untuk aplikasi ada di [docker/nginx/default.conf](../docker/nginx/default.conf). Untuk produksi, ganti `root` menjadi path aplikasi dan sesuaikan `fastcgi_pass` dengan socket PHP-FPM.

## 7. Domain dan DNS

1. Buat record **A** untuk `@` dan `www` ke IP server.
2. Jika memakai cPanel, gunakan nameserver hosting atau arahkan A record ke IP hosting.
3. Tunggu propagasi DNS, lalu pasang SSL.
4. Arahkan `APP_URL` ke domain final.
5. Setelah domain aktif, jalankan:

```bash
php artisan optimize:clear
php artisan optimize
```

## 8. Checklist Sebelum Go-Live

- [ ] PHP 8.2+ dan seluruh ekstensi tersedia.
- [ ] MySQL 8 terhubung, migrasi berhasil.
- [ ] Document root mengarah ke folder `public`.
- [ ] `.env` produksi tidak berada di document root.
- [ ] `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY` terisi.
- [ ] `APP_URL` sudah HTTPS dan `SESSION_SECURE_COOKIE=true`.
- [ ] `storage` dan `bootstrap/cache` dapat ditulis.
- [ ] Aset `public/build`, manifest PWA, service worker, ikon, dan audio terunggah.
- [ ] Cron `schedule:run` berjalan.
- [ ] Queue worker berjalan bila memakai antrean.
- [ ] SMTP email berfungsi.
- [ ] Backup berhasil dan tersalin offsite.
- [ ] Restore diuji di staging.
- [ ] Akun demo dihapus; administrator produksi dibuat.
- [ ] Login, upload file, produk, ekspor PDF/DOCX, dan panel admin diuji.
- [ ] Log aplikasi dipantau.

## 9. Troubleshooting

| Gejala | Pemeriksaan |
|---|---|
| Halaman 500 | Lihat `storage/logs/laravel.log`; cek permission, `APP_KEY`, versi PHP, ekstensi, dan koneksi database. |
| 403/404 di semua halaman | Pastikan document root ke `public`, `index.php` ada, dan `mod_rewrite`/Nginx `try_files` aktif. |
| 419 Page Expired | Cek `APP_URL`, domain cookie, HTTPS, `SESSION_SECURE_COOKIE`; jalankan `php artisan optimize:clear`. |
| Aset CSS/JS 404 | Pastikan `public/build` terunggah; jalankan `npm run build` ulang lalu upload. |
| Upload gagal | Periksa `upload_max_filesize`, `post_max_size`, `memory_limit`, batas Nginx, dan permission `storage`. |
| Login berhasil tetapi kembali ke login | Cek session driver dan tabel `sessions`; cek cookie/domain/HTTPS. |
| Database connection refused | Cek `DB_HOST` (`localhost` vs `127.0.0.1`), port, nama database berprefix, user, dan hak akses. |
| Cron tidak berjalan | Cek path PHP, permission file, dan log cron. Jalankan `php artisan schedule:run` manual. |
| Email tidak terkirim | Cek konfigurasi SMTP dan log; pastikan `MAIL_FROM_ADDRESS` diizinkan. |
| Backup gagal | Pastikan `mysqldump` tersedia atau atur `DB_DUMP_BINARY`; cek izin tulis `storage/app/backups`. |
| Perubahan `.env` tidak berlaku | Jalankan `php artisan optimize:clear` lalu `php artisan optimize`. |
| Fitur baru 404 setelah deploy | Jalankan `php artisan route:cache`/`optimize` ulang atau `optimize:clear`. |

## 10. Perintah Maintenance

```bash
php artisan down --retry=60   # mode maintenance
php artisan up                # selesai maintenance
php artisan migrate --force   # migrasi produksi
php artisan optimize          # cache config, route, dan view
php artisan optimize:clear    # bersihkan cache
php artisan dlhw:backup
```

Selalu buat backup sebelum migrasi atau update besar.
