# Changelog

Semua perubahan penting pada dlhypnowrite dicatat di sini.

## [0.9.2] — 2026-12-17

### Added

- Panduan hosting lengkap: shared hosting/cPanel dan VPS/Docker (`docs/HOSTING.md`), berisi kebutuhan server, DNS, SSL, cron, queue, upload, backup, keamanan, checklist go-live, dan troubleshooting.
- Tautan panduan hosting ditambahkan ke README dan dokumentasi deployment.

## [0.9.1] — 2026-12-17

### Changed

- Ikon sidebar panel admin disesuaikan per modul: akademik, enrollment, pembelajaran, tugas, pengumpulan, quiz, bank soal, agenda, peserta agenda, inovasi, proyek, publikasi, pengguna, dan audit log.
- Ikon grup navigasi tidak dipakai karena Filament menyembunyikan ikon item ketika grup juga memiliki ikon.
- Ditambahkan tangkapan layar sidebar admin dengan ikon modul: `docs/screenshots/48-admin-sidebar-icons.png`.

## [0.9.0] — 2026-12-17

### Changed

- Database aplikasi dipindahkan dari SQLite ke **MySQL 8** untuk lokal dan produksi.
- `.env.example` memakai `DB_CONNECTION=mysql`; `.env.docker.example` memakai service `mysql:8.0` dengan `DB_ROOT_PASSWORD`.
- Docker Compose mengganti PostgreSQL dengan MySQL 8 (`dbdata`, healthcheck `mysqladmin`), image PHP memakai `pdo_mysql` dan `mariadb-client`.
- Backup/restore aplikasi mendukung MySQL melalui `mysqldump`/`mysql` dengan salinan pengaman `.sql` sebelum restore.
- Seluruh test suite berjalan di database uji MySQL `dlhypnowrite_test`.
- Dokumentasi database, deployment, keamanan, pengujian, dan sprint diperbarui ke MySQL.

### Notes

- Database lokal dibuat bersih dengan `migrate:fresh --seed`; data SQLite lama tidak disalin sesuai keputusan pengguna.
- Docker tetap belum dapat dijalankan di mesin ini; verifikasi runtime tetap diperlukan di staging.
- Total pengujian: 86 test (406 assertion).

## [0.8.0] — 2026-12-17

### Added

- Ekspor proposal penelitian ke **PDF** (DomPDF) dan **DOCX** (PhpWord), termasuk metadata dan status review.
- Halaman kelola mahasiswa per kelas: tambah via email/NIM, impor CSV, hapus keanggotaan; resource Filament **Enrollment**.
- Rubrik penilaian berbobot 100%: kriteria, bobot, skor per kriteria, nilai akhir otomatis, rincian nilai mahasiswa, serta fallback skor tunggal.
- Repositori dataset: unggah file, metadata, lisensi, akses privat/terbatas/publik, unduhan terotorisasi, hapus, dan audit unggah/unduh/hapus.
- **Innovation Center**: CRUD inovasi dengan tahap ide/prototipe/tervalidasi/HKI dan nomor HKI.
- **Peluang riset**: daftar hibah/kompetisi/seminar/workshop/CFP/beasiswa, tambah/edit, verifikasi sumber, tenggat, dan tautan sumber.
- Pengujian baru: ekspor proposal, enrollment, rubrik, dataset, innovation/opportunity.

### Changed

- Total pengujian menjadi 86 test (406 assertion).

### Known Limitations

- Proposal builder belum memiliki lampiran file dan riwayat versi.
- Rekap nilai dan ekspor nilai belum tersedia.
- Web Push VAPID penuh, IndexedDB dua arah, 2FA, dan audit log immutable masih backlog.

## [0.7.0] — 2026-12-15

### Added

- Modul **Workshop & Seminar**: agenda publik `/agenda`, detail acara `/agenda/{slug}`, dan halaman **Agenda Saya** `/agenda/saya`.
- Pengelolaan agenda di panel Filament: judul, slug, jenis (workshop/seminar), mode (offline/online/hybrid), narasumber, deskripsi, jadwal, batas pendaftaran, kapasitas, lokasi, tautan meeting, poster, dan status.
- Resource **Peserta Agenda** dengan kode tiket, status, catatan, aksi tandai hadir, dan pembatalan pendaftaran.
- Pendaftaran peserta berbasis akun, satu pendaftaran aktif per agenda, pembatalan dan pendaftaran ulang, batas kuota, serta batas waktu pendaftaran.
- Kode tiket unik otomatis, notifikasi pendaftaran (`EventRegisteredNotification`) dengan kategori preferensi baru **Workshop & seminar**.
- Tautan meeting hanya terlihat oleh peserta aktif dan pengelola.
- Poster agenda dengan validasi gambar dan rute penyajian khusus.
- Seksi agenda terdekat di halaman utama, tautan navigasi publik, dan tautan sidebar.
- Data demo workshop hybrid dan seminar online yang telah selesai.
- Pengujian fitur agenda (8 test) termasuk kuota, deadline, pendaftaran ganda, pembatalan, pratinjau draft, akses admin, poster, dan notifikasi.

### Changed

- Menu admin mendapat grup **Agenda & Seminar**.
- Total pengujian menjadi 69 test (309 assertion).

### Known Limitations

- Pendaftaran memerlukan akun pengguna; pendaftaran tamu tanpa akun belum tersedia.
- Belum ada pembayaran, waiting list, QR check-in, atau sertifikat kehadiran otomatis.
- Pengingat agenda otomatis belum dijadwalkan secara terpisah dari notifikasi pendaftaran.

## [0.6.0] — 2026-12-15

### Added

- Docker multi-stage dengan stage terpisah `assets`, `vendor`, `web`, dan `app`.
- Service `web` berbasis image Nginx sendiri yang membawa aset publik hasil build; tidak lagi bergantung pada mount direktori `public` dari host.
- Konfigurasi PHP produksi: `upload_max_filesize=25M`, `post_max_size=30M`, `memory_limit=256M`, timezone Asia/Jakarta, dan opcache.
- Ekstensi GD (PNG/JPEG/WebP/freetype) pada image PHP agar memenuhi kebutuhan platform produksi.
- `predis/predis` dan `REDIS_CLIENT=predis` untuk cache/queue Redis tanpa ekstensi phpredis.
- Dukungan `TRUSTED_PROXIES`, `WEB_BIND`, dan `WEB_PORT` untuk deployment di belakang reverse proxy TLS.
- Healthcheck service web ke `/up`, contoh konfigurasi reverse proxy Nginx TLS, dan command `dlhw:create-admin` untuk membuat administrator produksi tanpa menjalankan seeder demo.
- Pengujian command administrator, konfigurasi deployment, dan validasi YAML Docker Compose.

### Changed

- Dokumentasi deployment diperbarui untuk build image, pembuatan APP_KEY, HTTPS, backup, dan update.
- Total pengujian menjadi 61 test (258 assertion).

### Known Limitations

- Docker belum dapat dibangun/dijalankan di mesin pengembangan ini karena Docker dan WSL tidak tersedia; verifikasi runtime tetap diperlukan di VPS/staging.
- Sertifikat TLS dan domain nyata belum dikonfigurasi.

## [0.5.0] — 2026-12-15

### Added

- Foto profil untuk seluruh pengguna: unggah, ganti, dan hapus melalui halaman Profil.
- Validasi gambar JPG/PNG/WebP, maksimal 2 MB, dimensi maksimal 3000 × 3000 piksel.
- `AvatarController` dan rute publik `/avatars/{user}` untuk menyajikan foto profil dengan aman.
- Komponen Blade `x-user-avatar` yang menampilkan foto atau inisial secara otomatis.
- Avatar foto di topbar, sidebar, dashboard, tugas, diskusi, portofolio publik, proyek penelitian, dan panel admin Filament (`HasAvatar`).
- Pengujian unggah/ganti/hapus foto, validasi file, URL avatar, dan URL avatar Filament.

### Changed

- Halaman Profil menampilkan pratinjau foto dan formulir unggah/hapus terpisah dari formulir biodata.
- Total pengujian menjadi 58 test (234 assertion).

## [0.4.0] — 2026-12-15

### Added

- Security headers dengan Content-Security-Policy untuk halaman frontend (enforced di produksi, report-only di lokal; panel admin Filament dikecualikan).
- Audit log untuk login berhasil, logout, dan login gagal tanpa menyimpan kata sandi.
- Resource Filament **Audit Log** read-only dengan filter peristiwa dan pengguna.
- `dlhw:backup` untuk membuat arsip ZIP database + storage dengan manifest dan checksum SHA-256.
- `dlhw:restore --check` untuk verifikasi integritas dan `dlhw:restore --force` untuk pemulihan dengan salinan pengaman database.
- Backup harian otomatis pukul 02.00 WIB melalui scheduler.
- Dukungan `pg_dump`/`psql` pada image Docker melalui `postgresql-client`.
- Pengujian keamanan akses, rate limit, audit login, download privat, header CSP, backup, dan restore.

### Changed

- Sprint 17 — Security & QA dinyatakan selesai.
- Total pengujian menjadi 53 test (215 assertion).
- Dokumentasi keamanan, deployment, pengujian, dan status diperbarui.

### Known Limitations

- 2FA belum tersedia; tetap menjadi backlog keamanan.
- Backup belum memiliki retensi otomatis/offsite; atur pembersihan dan penyalinan eksternal di VPS.
- Uji penetrasi independen belum dilakukan.

## [0.3.0] — 2026-12-15

### Added

- Tabel `notifications` dan kolom preferensi notifikasi pada `users`.
- Notifikasi in-app dan email untuk materi terbit, tugas baru, nilai/permintaan revisi, quiz baru, balasan diskusi, review ide penelitian, dan review proposal.
- Observer model untuk menerbitkan notifikasi saat status berubah.
- Pengingat tenggat tugas melalui `notifications:send-deadline-reminders` dan scheduler harian 07.00 WIB.
- Pusat notifikasi `/notifications`, lencana belum dibaca di topbar, tandai satu/semua dibaca.
- Halaman preferensi kategori dan email `/notifications/preferences`.
- Notifikasi demo pada seeder.
- Pengujian observer, preferensi, isolasi notifikasi, dan pengingat tenggat.

### Changed

- Sprint 15 — Notification & Reporting dinyatakan selesai.
- Total pengujian menjadi 44 test (153 assertion).
- Sidebar dan menu pengguna menampilkan akses ke notifikasi dan preferensinya.

### Known Limitations

- Web Push VAPID penuh dan pengiriman push ke perangkat masih menjadi bagian Sprint 29.
- Pengiriman email masih sinkron; antrean dan digest untuk volume besar belum tersedia.

## [0.2.0] — 2026-12-15

### Added

- Modul **Quiz & Evaluation**: pilihan ganda, benar/salah, jawaban singkat, timer, batas percobaan, penilaian otomatis, pembahasan jawaban, dan rekap hasil per mahasiswa.
- Halaman pengerjaan quiz untuk mahasiswa dan halaman rekap hasil untuk dosen.
- Resource Filament **Quiz** dan **Bank Soal Quiz**.
- Layanan **ReportService** untuk laporan akademik, penelitian & inovasi, dan PWA.
- Layanan **ReportExporter** untuk PDF (dompdf), Excel (PhpSpreadsheet), dan CSV.
- Halaman laporan dengan filter kelas, tab, ringkasan, dan ekspor.
- Ekspor rekap hasil quiz ke PDF, Excel, dan CSV.
- Tautan "Laporan & Analitik" di sidebar dan panel admin.
- Pengujian quiz, timer, batas percobaan, isolasi attempt, akses laporan, dan ekspor tiga format.

### Changed

- Menambah dependensi `barryvdh/laravel-dompdf` dan `phpoffice/phpspreadsheet`.
- Menambah `APP_VERSION` dan pembacaan versi aplikasi di laporan PWA.
- Sel ekspor disanitasi terhadap formula injection.
- Total pengujian menjadi 36 test (128 assertion).

### Known Limitations

- Notifikasi in-app/email dan Web Push VAPID penuh belum diimplementasikan.
- Ekspor proposal penelitian DOCX/PDF belum tersedia.
- Sinkronisasi offline masih satu arah melalui localStorage.

## [0.1.0] — 2026-12-14

### Added

- Fondasi Laravel 12 + Filament 4 + Bootstrap 5 + Vite.
- Skema akademik, pembelajaran, tugas, refleksi, portofolio, riset, dan PWA.
- Model, relasi, enum status, dan data demo lengkap.
- Autentikasi session, rate limiting login, role dosen/mahasiswa/admin, dan akun nonaktif.
- Dashboard dosen, mahasiswa, dan administrator.
- Mata kuliah, kelas, materi, progres baca, diskusi, refleksi, portofolio.
- Tugas menulis, pengumpulan, version history, penilaian, revisi, dan feedback.
- Hypno-Literacy dengan 4 audio demo dan riwayat pemutaran.
- Research Idea Bank, review dosen, proyek penelitian, referensi, dan publikasi.
- Research Proposal Builder 13 bagian dengan autosave lokal, pengajuan, dan review dosen.
- Panel Filament: pengguna, mata kuliah, kelas, materi, tugas, submission, ide riset, proyek, publikasi.
- PWA: manifest, ikon, service worker, offline fallback, install prompt, registrasi perangkat, sync log.
- Halaman publik: home, profil, program, galeri, panduan PWA, kontak.
- Security headers, private file download, dan isolasi draft lokal saat logout.
- 26 automated tests.
- Dokumentasi arsitektur, database, keamanan, pengujian, deployment, PWA, UI/UX, dan panduan pengguna.
- Dockerfile, docker-compose, dan konfigurasi Nginx baseline.

### Known Limitations

- Quiz, proposal builder, innovation/opportunity center, dan laporan belum tersedia.
- Push notification belum terhubung ke VAPID dan queue.
- Sinkronisasi offline masih satu arah melalui localStorage.
- Docker belum diuji pada lingkungan ini.
- Beberapa resource riset baru tersedia sebagai model/seed, belum memiliki UI penuh.
- `composer audit` masih melaporkan advisory pada `laravel/pint` (dev-only) karena perbaikan mensyaratkan PHP 8.3; produksi tidak memasang dependensi dev.
