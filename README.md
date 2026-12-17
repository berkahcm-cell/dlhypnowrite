# dlhypnowrite — Dr Mimin Sahmini

Platform pembelajaran digital, hypno-literacy, menulis kreatif, penelitian, inovasi, dan Progressive Web App.

**Learn • Focus • Create • Research • Innovate**

## Ringkasan

Repositori ini berisi implementasi awal **dlhypnowrite v2.1** dengan Laravel 12, Filament 4, Bootstrap 5, dan **MySQL 8** untuk pengembangan lokal maupun produksi. Fokus implementasi saat ini adalah fondasi aplikasi dan vertical slice yang dapat digunakan end-to-end:

- Autentikasi dosen, mahasiswa, dan administrator teknis.
- Dashboard berbeda per peran.
- Mata kuliah, kelas, enrollment, materi, dan progres membaca.
- Tugas menulis, pengumpulan, version history, penilaian, dan umpan balik.
- Quiz & Evaluation: pilihan ganda, benar/salah, jawaban singkat, timer, batas percobaan, penilaian otomatis, pembahasan, dan rekap hasil.
- Laporan Akademik, Penelitian & Inovasi, dan PWA dengan ekspor PDF, Excel, dan CSV.
- Notifikasi in-app dan email untuk materi, tugas, tenggat, nilai, quiz, diskusi, dan review riset, dengan preferensi per pengguna.
- Keamanan: CSP (produksi), security headers, audit login/logout, rate limit, private file download, audit log admin.
- Backup terverifikasi: arsip ZIP database + storage, checksum SHA-256, verifikasi arsip, dan restore dengan konfirmasi eksplisit.
- Foto profil: unggah/ganti/hapus foto JPG/PNG/WebP, tampil di topbar, sidebar, dashboard, diskusi, portofolio, dan panel admin.
- Workshop & Seminar: agenda publik, detail acara, poster, pendaftaran peserta, kode tiket, batas kuota/deadline, mode online/offline/hybrid, dan halaman Agenda Saya.
- Enrollment kelas: kelola mahasiswa per kelas, tambah berdasarkan email/NIM, impor CSV, dan pencabutan keanggotaan.
- Rubrik penilaian berbobot: kriteria dan bobot 100%, skor per kriteria, nilai akhir otomatis, serta rincian nilai untuk mahasiswa.
- Proposal Builder dengan ekspor PDF dan DOCX.
- Repositori dataset: unggah file dengan kontrol akses privat/terbatas/publik dan audit unggah/unduh.
- Innovation Center dan peluang riset: CRUD inovasi, informasi hibah/kompetisi/seminar, verifikasi sumber, dan tenggat.
- Diskusi kelas, refleksi privat, dan portofolio.
- Hypno-Literacy dengan empat audio demo dan riwayat pemutaran.
- Research Idea Bank, proyek penelitian, referensi ilmiah, dan publikasi.
- Research Proposal Builder 13 bagian dengan review dosen, pengajuan, dan ekspor PDF/DOCX.
- Panel admin Filament untuk pengguna, akademik, pembelajaran, dan riset.
- PWA: manifest, service worker, halaman offline, instalasi, registrasi perangkat, dan log sinkronisasi.
- Halaman publik: home, profil, program, galeri karya, panduan PWA, dan kontak.

Status rinci per modul ada di [docs/IMPLEMENTATION_STATUS.md](docs/IMPLEMENTATION_STATUS.md). Dokumen kebutuhan baseline ada di [PRD.md](PRD.md).

## Tangkapan Layar

![Halaman utama](docs/screenshots/01-home.png)

![Dashboard mahasiswa](docs/screenshots/03-student-dashboard.png)

![Pengerjaan quiz](docs/screenshots/21-quiz-take.png)

![Laporan akademik](docs/screenshots/24-report-academic.png)

![Notifikasi](docs/screenshots/30-notifications.png)

![Audit log](docs/screenshots/32-admin-activity-logs.png)

![Profile photo](docs/screenshots/33-profile-photo.png)

![Agenda workshop & seminar](docs/screenshots/37-agenda-public.png)

![Enrollment kelas](docs/screenshots/43-enrollment.png)

![Innovation Center](docs/screenshots/46-innovations.png)

## Persyaratan Lokal

- PHP 8.2+ dengan ekstensi `pdo_mysql`, `mbstring`, `intl`, `fileinfo`, `gd`, `zip`
- Composer 2
- Node.js 20+ dan npm
- MySQL 8.0+ (Laragon menyediakan MySQL 8) untuk pengembangan lokal dan produksi

> Catatan lingkungan Windows di repositori ini: PHP berjalan di Laragon/XAMPP pada `C:\laragon\www\drmimin`. Gunakan `php artisan` dan `composer` dari terminal biasa. Jika sandbox agen memblokir pemeriksaan izin Windows, jalankan perintah build dengan akses penuh.

## Instalasi Lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
mysql -u root -e "CREATE DATABASE dlhypnowrite CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql -u root -e "CREATE DATABASE dlhypnowrite_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
```

Untuk pengembangan lokal, ubah `.env`:

```dotenv
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dlhypnowrite
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migrasi, data demo, dan aset:

```bash
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Menjalankan dengan Docker

Image Docker memiliki stage terpisah untuk aset Vite, dependensi Composer, Nginx (`web`), dan PHP-FPM (`app`). Aset frontend dibangun di dalam image.

```bash
cp .env.docker.example .env
# isi APP_KEY, DB_PASSWORD, DB_ROOT_PASSWORD, APP_URL, dan kredensial SMTP
docker compose build
docker compose up -d
docker compose exec app php artisan migrate --force
docker compose exec app php artisan dlhw:create-admin admin@example.ac.id --name="Administrator"
docker compose exec app php artisan optimize
```

Port web default terikat ke `127.0.0.1:8080` dan diakses melalui reverse proxy TLS. Untuk uji lokal via HTTP, gunakan `APP_URL=http://127.0.0.1:8080` dan `SESSION_SECURE_COOKIE=false`. Panduan lengkap ada di [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md).

## Akun Demo

| Peran | Email | Kata sandi |
|---|---|---|
| Dosen | `mimin@dlhypnowrite.test` | `password` |
| Mahasiswa | `alya@dlhypnowrite.test` | `password` |
| Mahasiswa | `bagas@dlhypnowrite.test` | `password` |
| Administrator | `admin@dlhypnowrite.test` | `password` |

Panel admin: `http://127.0.0.1:8000/admin` (dosen dan administrator).

**Ganti seluruh kredensial demo sebelum deployment produksi.**

## Perintah Penting

```bash
php artisan migrate:fresh --seed   # reset database lokal + data demo
php artisan test                   # 86 automated tests
npm run build                      # aset Bootstrap + JS + PWA
php artisan optimize:clear         # bersihkan cache
php artisan notifications:send-deadline-reminders  # pengingat tenggat manual
php artisan dlhw:backup            # buat arsip backup database + storage
php artisan dlhw:restore <arsip> --check   # verifikasi arsip tanpa mengubah data
php artisan dlhw:restore <arsip> --force   # pulihkan database dan storage
```

## Struktur Proyek

```text
app/
├── Enums/                 # role, status materi/submission/ide riset
├── Filament/              # panel admin (resources, pages, widgets)
├── Http/Controllers/      # controller web
├── Http/Middleware/        # role, status akun, security headers
├── Models/                # model Eloquent + relasi
└── Providers/
database/
├── migrations/            # skema akademik, pembelajaran, riset, PWA
└── seeders/               # data demo lengkap
public/
├── manifest.webmanifest
├── sw.js
├── icons/
└── audio/
resources/
├── css/app.css            # Bootstrap 5 + design system dlhypnowrite
├── js/app.js              # PWA, autosave, audio history
└── views/
    ├── layouts/
    ├── public/
    ├── auth/
    ├── courses/
    ├── materials/
    ├── assignments/
    ├── discussions/
    ├── reflections/
    ├── portfolio/
    ├── research/
    ├── hypno/
    ├── pwa/
    └── profile/
```

## Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 12 |
| Admin | Filament 4 |
| Frontend | Bootstrap 5 + Vite |
| Database lokal | MySQL 8 |
| Database produksi | MySQL 8 |
| Auth | Laravel session authentication |
| Otorisasi | Role middleware + pemeriksaan relasi kelas/proyek |
| PWA | Web App Manifest + Service Worker |
| Offline draft | `localStorage` (satu per pengguna/tugas) |
| Container | Docker + Nginx + PHP-FPM |

## Dokumentasi

- [PRD baseline](PRD.md)
- [Arsitektur](docs/ARCHITECTURE.md)
- [Database](docs/DATABASE.md)
- [Database ERD](docs/DATABASE_ERD.md)
- [Keamanan](docs/SECURITY.md)
- [Pengujian](docs/TESTING.md)
- [Deployment](docs/DEPLOYMENT.md)
- [Panduan hosting](docs/HOSTING.md)
- [Panduan PWA](docs/PWA_GUIDE.md)
- [Panduan pengguna](docs/USER_GUIDE.md)
- [Integrasi BRIN](docs/API_INTEGRATION.md)
- [UI/UX](docs/UI_UX_GUIDELINE.md)
- [Status implementasi](docs/IMPLEMENTATION_STATUS.md)
- [Dokumen sprint 01–29](docs/sprint/README.md)

## Batasan Implementasi Saat Ini

Ini adalah fondasi yang berjalan, bukan penyelesaian seluruh 29 sprint. Modul berikut masih berupa backlog: dataset repository lengkap, pusat inovasi/opportunity, web push VAPID penuh, sinkronisasi IndexedDB dua arah, ekspor proposal DOCX/PDF, dan AI Writing Assistant.

Lihat [docs/IMPLEMENTATION_STATUS.md](docs/IMPLEMENTATION_STATUS.md) untuk daftar yang sudah tersedia dan yang belum.

## Lisensi

Kode aplikasi menggunakan lisensi MIT. Hak cipta materi, audio, karya mahasiswa, dan konten akademik tetap berada pada pemiliknya. Aplikasi ini bukan sistem resmi BRIN.
