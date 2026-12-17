# Arsitektur dlhypnowrite

## 1. Gaya Arsitektur

dlhypnowrite menggunakan **Modular Monolith**: satu aplikasi Laravel, satu deployment, tetapi batas tanggung jawab dijaga berdasarkan domain. Pada tahap ini domain diorganisasi melalui:

- `app/Models` — entitas dan relasi Eloquent.
- `app/Http/Controllers` — orkestrasi request web.
- `app/Filament` — panel administrasi.
- `app/Enums` — status dan peran yang bertipe.
- `app/Http/Middleware` — kontrol akses dan header keamanan.
- `database/migrations` dan `database/seeders` — skema dan data awal.

Pemecahan menjadi `app/Modules/*` dapat dilakukan saat domain bertambah besar tanpa mengubah kontrak HTTP atau skema database. Untuk saat ini, struktur Laravel standar lebih mudah dipelihara dan diuji.

## 2. Alur Request

```text
Browser / PWA
   │
   ├── Public routes ──► HomeController / PublicPortfolioController
   │
   ├── Auth routes ────► AuthController (session + rate limiter)
   │
   └── App routes ─────► SecurityHeaders
                         EnsureUserIsActive
                         Controller
                           ├── cek relasi kelas/proyek
                           ├── Eloquent query
                           └── Blade view (Bootstrap 5)

Admin browser
   └── /admin ─────────► Filament panel
                         └── canAccessPanel(): admin / dosen aktif
```

Setiap halaman privat menggunakan middleware `auth` dan `active`. Otorisasi kelas tidak hanya berdasarkan peran, tetapi juga relasi:

- Dosen pengampu kelas.
- Mahasiswa yang memiliki enrollment aktif.
- Administrator teknis.
- Anggota/ketua proyek penelitian.

## 3. Model Domain

### Akademik

`AcademicYear` → `Course` → `ClassRoom` → `Enrollment` ← `User`

### Pembelajaran

`LearningMaterial` terhubung ke `ClassRoom` dan `MaterialCategory`; `MaterialProgress` menyimpan progres per mahasiswa. `HypnoContent` dan `AudioHistory` menangani modul fokus.

### Tugas dan Penilaian

`Assignment` → `Submission` → `SubmissionVersion`. Nilai dan feedback berada pada `Submission` dan hanya dapat diubah dosen pengampu. `ActivityLog` mencatat aksi penting.

### Quiz dan Pelaporan

`Quiz` → `QuizQuestion` → `QuizAttempt` → `QuizAnswer`. Penilaian otomatis dilakukan `QuizGradingService`; timer dan batas percobaan ditegakkan di controller. `ReportService` menyusun laporan akademik, riset, PWA, dan hasil quiz sebagai kumpulan section; `ReportExporter` mengubahnya menjadi PDF (dompdf), Excel (PhpSpreadsheet), atau CSV.

### Notifikasi

`AssignmentObserver`, `LearningMaterialObserver`, `QuizObserver`, `SubmissionObserver`, `ResearchIdeaObserver`, dan `ResearchProposalObserver` mengirim notifikasi saat peristiwa akademik terjadi. Balasan diskusi mengirim notifikasi dari `DiscussionController`. Semua notifikasi mewarisi `BaseNotification` dengan channel `database` dan opsional `mail`, mengikuti `notification_preferences` pengguna. Command `notifications:send-deadline-reminders` dijadwalkan harian untuk mengingatkan tugas yang belum dikumpulkan.

### Keamanan dan Backup

`SecurityHeaders` menambahkan header keamanan dan CSP untuk halaman frontend. `AuthController` mencatat login/logout/gagal login ke `activity_logs`; panel admin menyediakan resource read-only. `BackupService` membuat arsip ZIP database + storage, memverifikasi checksum SHA-256, dan memulihkan dengan konfirmasi `--force`. Perintah dijadwalkan melalui `routes/console.php`.

### Diskusi dan Refleksi

`DiscussionTopic` → `DiscussionPost` (self-referencing parent) → `DiscussionLike`. `Reflection` menyimpan catatan privat per mahasiswa dengan skor konsentrasi opsional.

### Riset

`ResearchIdea` → `ResearchProposal` → `ResearchProposalSection`. `ResearchProject` memiliki anggota, tugas, milestone, dan dataset. Publikasi, inovasi, referensi, dan peluang riset berdiri sebagai entitas domain.

### PWA

`PwaDevice` menyimpan identitas perangkat dan status langganan. `PwaSyncLog` mencatat aktivitas sinkronisasi. `PwaOfflineDownload` mencatat materi yang ditandai untuk akses offline.

## 4. Lapisan Frontend

- Bootstrap 5 dan Bootstrap Icons dibundel melalui Vite.
- Design token warna, radius, dan shadow berada di `resources/css/app.css`.
- JavaScript menangani autosave lokal, status koneksi, instalasi PWA, registrasi perangkat, dan pencatatan riwayat audio.
- Filament menggunakan Tailwind internal panel; Bootstrap dan Tailwind tidak dicampur dalam satu halaman.

### Profil dan Avatar

`ProfileController` menangani unggah/ganti/hapus foto ke disk `public` (`avatars/`). `AvatarController` menyajikan file melalui `/avatars/{user}` dengan validasi keberadaan dan prefiks path. Komponen `x-user-avatar` memakai foto atau inisial; `User::getFilamentAvatarUrl()` menghubungkan foto yang sama ke panel Filament.

### Workshop & Seminar

`Event` dan `EventRegistration` membentuk modul agenda. Halaman publik `/agenda` menampilkan agenda mendatang dan arsip; `/agenda/saya` menampilkan pendaftaran pengguna. Pendaftaran memakai transaksi database dan `lockForUpdate` untuk mencegah kuota terlampaui, menghasilkan kode tiket, serta mengirim `EventRegisteredNotification`. Tautan meeting hanya ditampilkan kepada peserta aktif dan pengelola. Panel Filament menyediakan resource **Workshop & Seminar** dan **Peserta Agenda**.

## 5. PWA

```text
Service Worker
├── precache: /offline, manifest, ikon
├── public navigation: network-first + cache publik
├── static assets: cache-first (build, ikon, manifest)
├── private navigation: network-only
├── offline fallback: /offline
└── push event: tampilkan notifikasi (fondasi)
```

Halaman privat seperti dashboard, tugas, dan nilai **tidak** dimasukkan ke cache publik. Ini mencegah kebocoran data antar akun pada perangkat bersama. Draft tulisan disimpan di `localStorage` dengan kunci yang mengandung ID pengguna dan tugas; saat logout, kunci draft dibersihkan.

## 6. Keputusan Teknis

| Keputusan | Alasan | Konsekuensi |
|---|---|---|
| MySQL 8 untuk lokal dan produksi | Satu engine untuk pengembangan, pengujian, dan deployment; didukung Laragon dan container | Perlu layanan database aktif dan database uji terpisah |
| Filament 4 | Panel admin cepat dibangun dan konsisten | Menambah dependensi Livewire/Tailwind |
| Bootstrap untuk frontend | Ringan, stabil, mudah dipahami dosen/mahasiswa | Tidak berbagi komponen visual dengan Filament |
| Role sederhana + relasi | Cukup untuk single-lecturer | Belum ada permission granular per record |
| localStorage untuk draft MVP | Implementasi cepat dan andal di browser | Belum dua arah; IndexedDB adalah backlog |
| Service worker tanpa cache halaman privat | Melindungi data pribadi | Halaman privat memerlukan koneksi |

## 7. Ekstensi yang Disarankan

1. Ekstrak domain ke `app/Modules` saat jumlah controller/domain bertambah.
2. Tambahkan kebijakan (`Policy`) per record untuk riset dan dataset.
3. Tambahkan queue worker untuk notifikasi dan ekspor.
4. Tambahkan IndexedDB + background sync sebelum mengklaim dukungan offline writing penuh.
5. Tambahkan observability (Sentry/OpenTelemetry) dan backup otomatis.
6. Tambahkan audit trail immutable untuk perubahan nilai dan data penelitian.
