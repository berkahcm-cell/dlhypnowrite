# Sprint 18 - Deployment & Documentation

**Status:** Sebagian

## Tujuan

Docker, VPS, Nginx, HTTPS, backup, dokumentasi.

## Implementasi saat ini

Image multi-stage assets/vendor/web/app, Nginx mandiri untuk web, PHP limits/upload 25 MB, ekstensi GD, `mariadb-client`, MySQL 8, Predis, trusted proxies, healthcheck web, port web loopback, command `dlhw:create-admin`, contoh reverse proxy TLS, dokumentasi deployment/backup/HTTPS.

## Backlog / kekurangan

Build dan runtime Docker di VPS, sertifikat TLS nyata, uji restore MySQL staging, dan retensi/offsite backup otomatis.

## Bukti dan referensi

- docs/IMPLEMENTATION_STATUS.md
- docs/TESTING.md
- CHANGELOG.md
