# Status Implementasi

Terakhir diperbarui: 15 Desember 2026.

## Ringkasan

Fondasi aplikasi dan vertical slice utama sudah berjalan. Ini **bukan** implementasi penuh 29 sprint.

| Modul | Status | Catatan |
|---|---|---|
| Laravel 12 + Vite + Bootstrap 5 | Selesai | Build produksi berhasil |
| SQLite lokal / PostgreSQL produksi | Selesai | PostgreSQL belum diuji runtime di mesin ini |
| Autentikasi + role + akun nonaktif | Selesai | 3 peran, rate limit login |
| Profil pengguna + foto | Selesai | Biodata, unggah/ganti/hapus foto JPG/PNG/WebP maks 2 MB, avatar topbar/sidebar/admin |
| Filament admin | Selesai | 14 resource inti termasuk quiz, bank soal, agenda, peserta agenda, dan audit log; dashboard widget |
| Dashboard dosen/mahasiswa/admin | Selesai | Statistik, tenggat, aktivitas |
| Akademik: tahun, mata kuliah, kelas, enrollment | Sebagian | Admin CRUD; enrollment belum punya UI mandiri |
| Materi + kategori + progres baca | Sebagian | Konten teks + lampiran; editor Filament rich text |
| Hypno-Literacy | Sebagian | 4 audio demo, player, riwayat; playlist belum |
| Diskusi | Sebagian | Topik, balasan, like; lampiran belum |
| Tugas + submit + versi + nilai + feedback | Selesai | Autosave lokal; rubrik belum |
| Refleksi | Selesai | Privat default, skor konsentrasi |
| Portofolio | Sebagian | CRUD dasar, moderasi/upload file belum |
| Workshop & Seminar | Selesai | Agenda publik, poster, pendaftaran pengguna, kode tiket, kapasitas, deadline, mode online/offline/hybrid, notifikasi, Agenda Saya, panel admin |
| Quiz & Evaluation | Selesai | Pilihan ganda, benar/salah, jawaban singkat, timer, batas percobaan, penilaian otomatis, pembahasan, rekap dan ekspor hasil |
| Research Idea Bank | Selesai | Create, review, status |
| Proposal Builder | Sebagian | Form 13 bagian (judul terpisah), autosave lokal, pengajuan, review dosen; ekspor DOCX/PDF belum |
| Reference Hub | Sebagian | Metadata, pencarian, DOI, URL |
| Project Management | Sebagian | Daftar/detail, anggota, tugas, milestone; edit UI belum |
| Data Repository | Sebagian | Model + tampilan dalam proyek; upload belum |
| Publication Center | Sebagian | Daftar + tambah draft |
| Innovation Center | Belum | Model + seed, UI belum |
| Research Opportunity | Belum | Model + seed, UI belum |
| Activity Log | Sebagian | Dicatat untuk tugas/ide, belum lengkap |
| Laporan & Analitik | Selesai | Laporan akademik, penelitian/inovasi, PWA; filter kelas; ekspor PDF, Excel, CSV; rekap hasil quiz |
| Notifikasi in-app & email | Selesai | Pusat notifikasi, lencana topbar, preferensi kategori/email, tandai dibaca, observer materi/tugas/quiz/nilai/riset/diskusi, pengingat tenggat |
| Backup & restore | Selesai | `dlhw:backup`, `dlhw:restore --check/--force`, checksum SHA-256, salinan pengaman sebelum restore, backup harian 02.00 |
| Audit log | Selesai | Login/logout/gagal login, aksi tugas/quiz/ide/proposal, halaman filamen read-only |
| PWA manifest + service worker | Selesai | Install prompt, offline fallback |
| Offline writing | Sebagian | localStorage, belum IndexedDB/dua arah |
| Push notification | Fondasi | Service worker push; VAPID/subscription penuh belum |
| Device management | Selesai | Registrasi dan pencabutan |
| Public website | Selesai | Home, profil, program, galeri, PWA guide, kontak |
| Keamanan | Selesai | Security headers, CSP produksi, CSRF, rate limit, otorisasi relasi, audit log, backup/restore; 2FA opsional belum |
| Docker | Siap (belum diuji runtime) | Stage assets/vendor/web/app, Nginx mandiri, PHP limits, GD, Predis, healthcheck, trusted proxies; build belum dijalankan karena Docker tidak tersedia di mesin ini |

## Rute Utama

| Rute | Keterangan |
|---|---|
| `/` | Halaman publik |
| `/login` | Masuk |
| `/profile` | Profil dan foto pengguna |
| `/dashboard` | Dashboard per peran |
| `/courses` | Mata kuliah |
| `/hypno-literacy` | Audio dan riwayat |
| `/reflections` | Refleksi |
| `/portfolio` | Portofolio |
| `/agenda` | Agenda workshop & seminar |
| `/agenda/saya` | Agenda yang diikuti pengguna |
| `/research/ideas` | Idea Bank |
| `/research/proposals` | Proposal penelitian |
| `/research/projects` | Proyek penelitian |
| `/research/references` | Referensi |
| `/research/publications` | Publikasi |
| `/quizzes` | Quiz mahasiswa dan rekap dosen |
| `/reports` | Laporan & analitik |
| `/notifications` | Pusat notifikasi |
| `/notifications/preferences` | Preferensi notifikasi |
| `/pwa` | Perangkat dan status PWA |
| `/admin` | Panel Filament |

## Backlog Prioritas Berikutnya

1. Proposal builder: ekspor DOCX/PDF dan lampiran.
2. Enrollment UI dan impor mahasiswa.
3. Rubrik penilaian berbobot + rekap nilai.
4. Upload dataset dengan kontrol akses dan audit.
5. Innovation & opportunity center.
6. Web Push VAPID penuh dan pengiriman push ke perangkat.
7. IndexedDB, background sync, dan resolusi konflik.
8. 2FA admin, CSP, dan audit log immutable.
