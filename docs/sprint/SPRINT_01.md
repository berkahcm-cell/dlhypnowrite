# Sprint 01 — Project Foundation

**Status:** Selesai

## Tujuan

Menyiapkan fondasi aplikasi Laravel 12, database, panel admin, frontend Bootstrap, aset PWA, dan struktur dokumentasi.

## Implementasi

- Laravel 12 dengan autoload standar.
- Konfigurasi `.env` lokal: MySQL 8, locale `id`, URL `127.0.0.1:8000`.
- Filament 4 panel `/admin` dengan brand dlhypnowrite, warna ungu, grup navigasi.
- Bootstrap 5 + Bootstrap Icons melalui Vite, bukan CDN.
- Design system di `resources/css/app.css`.
- JavaScript aplikasi: service worker, instalasi PWA, autosave, status koneksi, audio history.
- Dockerfile, docker-compose, Nginx config baseline.
- `PRD.md`, `README.md`, `CHANGELOG.md`, dan folder `docs/`.

## Bukti

- `npm run build` berhasil.
- `php artisan route:list` menampilkan lebih dari 70 rute aplikasi.
- Halaman publik dan panel admin merespons `200`.
- Tangkapan layar: `docs/screenshots/01-home.png`, `08-admin.png`.

## Catatan

Lingkungan pengembangan dan produksi memakai MySQL 8. Laragon menyediakan MySQL lokal; Docker Compose menyediakan service `mysql:8.0` untuk produksi.
