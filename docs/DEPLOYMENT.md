# Deployment

Untuk panduan shared hosting/cPanel dan ringkasan VPS tanpa Docker, lihat [HOSTING.md](HOSTING.md).

## 1. Prasyarat

- VPS Linux dengan Docker Engine dan Docker Compose.
- Domain dan sertifikat TLS (Let's Encrypt).
- MySQL 8.0 (container `mysql:8.0` disediakan di Docker Compose; disarankan backup rutin).
- Akses SSH dan penyimpanan persisten untuk `storage`.

## 2. Environment Produksi

Salin `.env.docker.example` menjadi `.env`, lalu sesuaikan:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://dlhypnowrite.example.ac.id
APP_KEY=base64:...
APP_VERSION=2.1.0
TRUSTED_PROXIES=*
WEB_BIND=127.0.0.1
WEB_PORT=8080

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=dlhypnowrite
DB_USERNAME=dlhypnowrite
DB_PASSWORD=<kata-sandi-kuat>
DB_ROOT_PASSWORD=<kata-sandi-root-kuat>

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=redis
QUEUE_CONNECTION=redis
REDIS_CLIENT=predis
REDIS_HOST=redis
REDIS_PORT=6379

LOG_CHANNEL=stderr
LOG_LEVEL=info

MAIL_MAILER=smtp
MAIL_HOST=<smtp-host>
MAIL_PORT=587
MAIL_USERNAME=<user>
MAIL_PASSWORD=<password>
MAIL_FROM_ADDRESS=noreply@example.ac.id
```

Jangan menyalin `APP_KEY` dari lingkungan pengembangan. Buat kunci baru di server, misalnya:

```bash
echo "APP_KEY=base64:$(openssl rand -base64 32)"
```

Salin baris tersebut ke `.env`. Untuk uji Docker lokal lewat HTTP tanpa reverse proxy TLS, gunakan `APP_URL=http://127.0.0.1:8080` dan `SESSION_SECURE_COOKIE=false`; untuk produksi tetap gunakan HTTPS dan `SESSION_SECURE_COOKIE=true`.

## 3. Build dan Jalankan

Image Docker memiliki stage `assets` (build Vite), `vendor` (Composer), `web` (Nginx + aset publik), dan `app` (PHP-FPM). Aset frontend dibangun di dalam image, sehingga tidak perlu menjalankan `npm run build` di host.

```bash
docker compose build
docker compose up -d
docker compose exec app php artisan migrate --force
docker compose exec app php artisan dlhw:create-admin admin@example.ac.id --name="Administrator"
docker compose exec app php artisan optimize
docker compose ps
docker compose exec web wget -qO- http://127.0.0.1/up
```

`db:seed` hanya untuk lingkungan demo karena membuat akun dengan kata sandi demo. Jangan jalankan di produksi.

Port web default hanya terikat ke `127.0.0.1:8080` di host dan diakses melalui reverse proxy TLS. Ubah `WEB_BIND`/`WEB_PORT` di `.env` bila perlu.

Panel admin: `https://domain.example/admin`.

## 4. HTTPS

Letakkan reverse proxy (Nginx/Caddy/Traefik) di depan container `web`, atau gunakan Certbot pada host. Contoh konfigurasi host tersedia di `docker/nginx/reverse-proxy.example.conf`. Pastikan:

- HTTP dialihkan ke HTTPS.
- Header `X-Forwarded-Proto` diteruskan.
- `APP_URL` menggunakan `https://`.
- `SESSION_SECURE_COOKIE=true`.
- `TRUSTED_PROXIES` diisi dengan IP proxy, atau `*` hanya bila port aplikasi tidak dapat diakses langsung.

## 5. Queue dan Scheduler

Compose menyediakan service `queue` dan `scheduler`. Queue memakai Redis melalui `predis/predis` (tanpa ekstensi PHP tambahan):

```bash
docker compose logs -f queue
```

Pastikan hanya satu scheduler berjalan.

Scheduler menjalankan pengingat tenggat harian:

```bash
docker compose exec scheduler php artisan notifications:send-deadline-reminders
docker compose exec scheduler php artisan schedule:list
```

Notifikasi in-app dan email dikirim secara sinkron. Untuk volume besar, pindahkan pengiriman ke queue dan jalankan worker.

## 6. Backup

Backup aplikasi (database + storage, manifest, checksum SHA-256):

```bash
docker compose exec app php artisan dlhw:backup
docker compose exec app php artisan dlhw:restore storage/app/backups/dlhw-backup-YYYYmmdd-HHmmss.zip --check
docker compose exec app php artisan dlhw:restore storage/app/backups/dlhw-backup-YYYYmmdd-HHmmss.zip --force
```

Backup harian berjalan melalui scheduler pukul 02.00 WIB dan disimpan di volume `storage` pada `storage/app/backups`. Atur retensi/pembersihan dan salin arsip ke penyimpanan offsite, misalnya dengan `docker compose cp app:/var/www/html/storage/app/backups/<arsip>.zip ./backups/`. Restore produksi harus dilakukan saat maintenance.

Backup manual database dan storage:

```bash
mkdir -p backups
docker compose exec -T app sh -c 'mysqldump -h db -u "$DB_USERNAME" -p"$DB_PASSWORD" --single-transaction --routines --triggers --no-tablespaces "$DB_DATABASE"' | gzip > backups/db-$(date +%F).sql.gz
docker compose exec -T app tar czf - storage/app > backups/storage-$(date +%F).tar.gz
```

Simpan backup di lokasi terpisah dari server. Uji restore database manual:

```bash
gunzip -c backups/db-2026-12-14.sql.gz | docker compose exec -T app sh -c 'mysql -h db -u "$DB_USERNAME" -p"$DB_PASSWORD" "$DB_DATABASE"'
```

## 7. Health Check dan Monitoring

- `GET /up` — health endpoint Laravel.
- Log aplikasi: `storage/logs/laravel.log`.
- Log container: `docker compose logs -f app web queue scheduler`.
- Healthcheck web memanggil `GET /up` melalui Nginx dan PHP-FPM.
- Pantau disk, memori, latency, error rate, dan ukuran storage.

## 8. Update

```bash
git pull
docker compose build
docker compose up -d
docker compose exec app php artisan migrate --force
docker compose exec app php artisan optimize
```

Rollback kode harus disertai rencana rollback migration. Jangan menjalankan `migrate:fresh` di produksi.

## 9. Catatan

Konfigurasi Docker telah diperbarui (stage `assets`/`vendor`/`web`/`app`, Nginx mandiri, Ekstensi GD, Predis, PHP limits, healthcheck, trusted proxies) dan YAML Compose sudah divalidasi secara statis. Build image dan runtime belum dapat dijalankan di mesin pengembangan ini karena Docker/WSL tidak tersedia. Uji build image, migrasi, HTTPS, dan restore di staging sebelum produksi.
