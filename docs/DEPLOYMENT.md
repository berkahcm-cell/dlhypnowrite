# Deployment

## 1. Prasyarat

- VPS Linux dengan Docker Engine dan Docker Compose.
- Domain dan sertifikat TLS (Let's Encrypt).
- PostgreSQL 16 (disarankan layanan terkelola atau container dengan backup).
- Akses SSH dan penyimpanan persisten untuk `storage`.

## 2. Environment Produksi

Salin `.env.example` menjadi `.env`, lalu sesuaikan:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://dlhypnowrite.example.ac.id
APP_KEY=base64:...

DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=dlhypnowrite
DB_USERNAME=dlhypnowrite
DB_PASSWORD=<kata-sandi-kuat>

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=redis
QUEUE_CONNECTION=redis
REDIS_HOST=redis

MAIL_MAILER=smtp
MAIL_HOST=<smtp-host>
MAIL_PORT=587
MAIL_USERNAME=<user>
MAIL_PASSWORD=<password>
MAIL_FROM_ADDRESS=noreply@example.ac.id
```

Gunakan `php artisan key:generate` pada server baru. Jangan menyalin `APP_KEY` dari lingkungan pengembangan.

## 3. Build dan Jalankan

```bash
npm ci
npm run build
docker compose build
docker compose up -d
docker compose exec app php artisan migrate --force
docker compose exec app php artisan db:seed --force   # hanya untuk data demo pertama kali
docker compose exec app php artisan storage:link
docker compose exec app php artisan optimize
```

Panel admin: `https://domain.example/admin`.

## 4. HTTPS

Letakkan reverse proxy (Nginx/Caddy/Traefik) di depan container `web`, atau gunakan Certbot pada host. Pastikan:

- HTTP dialihkan ke HTTPS.
- Header `X-Forwarded-Proto` diteruskan.
- `APP_URL` menggunakan `https://`.
- `SESSION_SECURE_COOKIE=true`.

## 5. Queue dan Scheduler

Compose menyediakan service `queue` dan `scheduler`. Untuk notifikasi/ekspor, gunakan queue Redis:

```bash
docker compose exec queue php artisan queue:work --tries=3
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
php artisan dlhw:backup
php artisan dlhw:restore storage/app/backups/dlhw-backup-YYYYmmdd-HHmmss.zip --check
php artisan dlhw:restore storage/app/backups/dlhw-backup-YYYYmmdd-HHmmss.zip --force
```

Backup harian berjalan melalui scheduler pukul 02.00 WIB dan disimpan di `storage/app/backups`. Atur retensi/pembersihan dan salin arsip ke penyimpanan offsite. Restore produksi harus dilakukan saat maintenance.

Backup manual database dan storage:

```bash
mkdir -p backups
docker compose exec -T db pg_dump -U dlhypnowrite dlhypnowrite | gzip > backups/db-$(date +%F).sql.gz
docker compose exec -T app tar czf - storage/app > backups/storage-$(date +%F).tar.gz
```

Simpan backup di lokasi terpisah dari server. Uji restore database manual:

```bash
gunzip -c backups/db-2026-12-14.sql.gz | docker compose exec -T db psql -U dlhypnowrite dlhypnowrite
```

## 7. Health Check dan Monitoring

- `GET /up` — health endpoint Laravel.
- Log aplikasi: `storage/logs/laravel.log`.
- Log container: `docker compose logs -f app queue nginx`.
- Pantau disk, memori, latency, error rate, dan ukuran storage.

## 8. Update

```bash
git pull
composer install --no-dev --optimize-autoloader
npm ci && npm run build
docker compose build
docker compose up -d
docker compose exec app php artisan migrate --force
docker compose exec app php artisan optimize
```

Rollback kode harus disertai rencana rollback migration. Jangan menjalankan `migrate:fresh` di produksi.

## 9. Catatan

Konfigurasi Docker disediakan sebagai baseline dan belum dijalankan pada lingkungan ini karena Docker tidak terpasang. Uji build image dan restore di staging sebelum produksi.
