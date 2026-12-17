# Pengujian

## 1. Perintah

```bash
php artisan test
php artisan test --filter=SubmissionWorkflowTest
npm run build
```

Buat database uji MySQL sekali:

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS dlhypnowrite_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
```

Pengujian memakai MySQL database `dlhypnowrite_test` yang dikonfigurasi di `phpunit.xml`. Setiap feature test menjalankan `RefreshDatabase` dan `seed()` untuk memakai data demo nyata.

## 2. Cakupan Saat Ini

**86 test lulus, 406 assertion.**

| Berkas | Yang diuji |
|---|---|
| `AuthenticationTest` | Redirect guest, login mahasiswa, akun nonaktif, akses panel admin |
| `CourseAccessTest` | Mahasiswa terdaftar, non-enrollment, materi draft privat |
| `SubmissionWorkflowTest` | Pengumpulan + versioning, penilaian dosen, mahasiswa tidak dapat menilai |
| `ResearchIdeaTest` | Pembuatan ide, privasi ide, review dosen |
| `PwaTest` | Manifest/service worker, registrasi perangkat, halaman PWA |
| `LearningExperienceTest` | Audio hypno + riwayat, topik diskusi, balasan lintas topik, privasi refleksi |
| `ResearchProposalTest` | Pembuatan proposal 13 bagian, simpan/ajukan, isolasi akses, review dosen, ekspor PDF/DOCX |
| `QuizTest` | Mulai, timer habis, batas percobaan, isolasi attempt, penilaian otomatis, rekap dan ekspor hasil |
| `ReportTest` | Akses laporan per peran, filter kelas, ekspor PDF/Excel/CSV untuk tiga jenis laporan |
| `NotificationTest` | Observer penerbitan, penilaian, preferensi, isolasi notifikasi, pengingat tenggat, halaman notifikasi |
| `SecurityTest` | Header keamanan/CSP, redirect guest, akses peran, audit login/logout/gagal, rate limit, download privat, audit log admin |
| `BackupTest` | Backup ZIP, manifest/checksum, restore check, restore aman tanpa force, restore paksa database SQLite (branch SQLite diuji terisolasi) |
| `ProfilePhotoTest` | Unggah/ganti/hapus foto, validasi file, layanan URL avatar, URL avatar Filament |
| `AdminCommandTest` | Pembuatan administrator produksi, validasi email, dan kata sandi minimum |
| `DeploymentConfigTest` | Stage Docker, MySQL 8, healthcheck, batas upload PHP, Predis, trusted proxy, `.dockerignore`, reverse proxy TLS |
| `EventTest` | Agenda publik, pendaftaran, tiket, notifikasi, kuota, deadline, pembatalan, pratinjau draft, akses admin, poster |
| `EnrollmentTest` | Halaman enrollment kelas, tambah mahasiswa via NIM/email, impor CSV, hapus, akses admin |
| `RubricTest` | Konfigurasi bobot rubrik, batas 100%, penilaian berbobot, rincian nilai mahasiswa, fallback skor tunggal |
| `ResearchDatasetTest` | Unggah dataset, audit, unduhan privat/publik/terbatas, penghapusan oleh pemilik/admin |
| `InnovationOpportunityTest` | CRUD inovasi, isolasi kepemilikan, pembuatan peluang oleh dosen, verifikasi, hapus |

## 3. Matriks QA Manual

### Desktop

- [x] Home, Tentang, Program, Galeri, Panduan PWA, Kontak.
- [x] Login dosen dan mahasiswa.
- [x] Dashboard dosen dan mahasiswa.
- [x] Mata kuliah, materi, tugas, diskusi, refleksi, portofolio.
- [x] Ide penelitian, proyek, referensi, publikasi.
- [x] Hypno-Literacy: daftar audio, player, disclaimer.
- [x] Quiz: mulai, timer, submit, penilaian otomatis, pembahasan, rekap dosen.
- [x] Laporan akademik/riset/PWA dan unduhan PDF/Excel/CSV.
- [x] Notifikasi: lencana topbar, pusat notifikasi, preferensi kategori/email, tandai dibaca.
- [x] Pengingat tenggat diuji melalui command dan scheduler harian.
- [x] Backup dan restore diuji dengan database SQLite sementara serta verifikasi checksum.
- [x] Backup MySQL lokal dibuat dan diverifikasi checksum-nya; uji restore penuh dilakukan di staging.
- [x] CSP report-only lokal diperiksa melalui browser tanpa pelanggaran; header admin tidak dipasangi CSP frontend.
- [x] Login/logout/gagal login tercatat di audit log admin.
- [x] Foto profil: unggah, ganti, validasi, hapus, tampilan di profil/dashboard/Filament.
- [x] Agenda: daftar publik, detail, poster, pendaftaran, kode tiket, Agenda Saya, panel admin, dan meeting link hanya untuk peserta.
- [x] Enrollment: tambah mahasiswa, impor CSV, hapus, akses dosen/mahasiswa.
- [x] Rubrik: atur bobot, nilai per kriteria, nilai akhir otomatis, rincian nilai mahasiswa.
- [x] Proposal: ekspor PDF dan DOCX.
- [x] Dataset: unggah, akses privat/publik/terbatas, unduh, audit.
- [x] Innovation Center dan peluang riset: tambah/edit/hapus, verifikasi peluang.
- [x] Panel admin: dashboard, daftar, form create/edit.

### Mobile 390×844

- [x] Login, dashboard, course, assignment.
- [x] Tidak ada horizontal overflow pada halaman yang diuji.
- [x] Sidebar berubah menjadi offcanvas.

### PWA

- [x] Service worker terdaftar dan mengontrol halaman.
- [x] Home dapat dibuka saat offline setelah dikunjungi.
- [x] Dashboard (privat) menampilkan halaman fallback offline.
- [x] Manifest dan ikon valid.
- [ ] Uji push notification penuh (belum diimplementasikan).
- [ ] Uji IndexedDB sync dua arah (belum diimplementasikan).

## 4. Regression Checklist

Setiap perubahan menyentuh area berikut harus menjalankan ulang:

1. `php artisan test`.
2. Login dosen/mahasiswa.
3. Akses kelas oleh mahasiswa non-enrollment (`403`).
4. Submit tugas dan cek versi.
5. Penilaian dosen.
6. Akses `/admin` oleh mahasiswa (`403`).
7. Pemuatan manifest/service worker.
8. `npm run build` tanpa error.

## 5. Keterbatasan

- Belum ada browser automation permanen di repositori; tangkapan layar QA disimpan di `docs/screenshots`.
- Belum ada pengujian beban dan keamanan otomatis.
- Pengujian PWA dilakukan manual dengan Chrome headless pada satu lingkungan.
