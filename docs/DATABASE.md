# Database

## 1. Ringkasan

Pengembangan lokal dan produksi menggunakan **MySQL 8** dengan charset `utf8mb4` dan collation `utf8mb4_unicode_ci`. Skema dibuat melalui migration Laravel. Lingkungan pengujian memakai database terpisah `dlhypnowrite_test` (lihat `phpunit.xml`).

## 2. Tabel

### Pengguna dan Akademik

- `users` — identitas, peran, NIM/NIDN, program, status aktif, login terakhir.
- `users.notification_preferences` — preferensi kategori notifikasi dan email (JSON).
- `academic_years` — tahun akademik dan status aktif.
- `courses` — mata kuliah, SKS, semester, dosen, status terbit.
- `classes` — kelas fisik dari mata kuliah, jadwal, ruang, kode enrollment.
- `enrollments` — relasi unik mahasiswa–kelas.

### Pembelajaran

- `material_categories`
- `learning_materials`
- `material_progress`
- `hypno_contents`
- `audio_histories`

### Diskusi, Tugas, Penilaian

- `discussion_topics`
- `discussion_posts`
- `discussion_likes`
- `assignments`
- `submissions`
- `submission_versions`
- `rubrics`
- `rubric_criteria`
- `reflections`

### Quiz dan Evaluasi

- `quizzes` — judul, kelas, jenis (quiz/pre-test/post-test/latihan), durasi, batas percobaan, jadwal, status terbit.
- `quiz_questions` — jenis soal, pertanyaan, opsi JSON, jawaban benar, poin, pembahasan, urutan.
- `quiz_attempts` — percobaan per mahasiswa, status, waktu mulai/kedaluwarsa, nilai, nilai maksimal.
- `quiz_answers` — jawaban per soal, status benar, poin yang diperoleh.

### Portofolio

- `portfolio_categories`
- `portfolios`

### Workshop & Seminar

- `events` — jenis agenda, judul, slug, deskripsi, narasumber, mode, lokasi, tautan meeting, poster, jadwal, batas pendaftaran, kapasitas, status, pembuat.
- `event_registrations` — pendaftaran unik per agenda/pengguna, status (terdaftar/hadir/dibatalkan), kode tiket, waktu daftar dan kehadiran.

### Riset dan Inovasi

- `research_ideas`
- `research_proposals`
- `research_proposal_sections`
- `research_projects`
- `research_members`
- `research_tasks`
- `research_milestones`
- `research_references`
- `research_datasets`
- `research_publications`
- `research_innovations`
- `research_opportunities`
- `research_activity_logs`

### PWA dan Sistem

- `pwa_devices`
- `pwa_offline_downloads`
- `pwa_sync_logs`
- `pwa_notification_logs`
- `notifications` — notifikasi database Laravel (UUID, tipe, data JSON, `read_at`).
- `announcements`
- `activity_logs`
- `settings`
- Tabel bawaan Laravel: `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `password_reset_tokens`.

## 3. Relasi Utama

```mermaid
erDiagram
    users ||--o{ courses : mengampu
    courses ||--o{ classes : memiliki
    classes ||--o{ enrollments : menerima
    users ||--o{ enrollments : mengikuti
    classes ||--o{ learning_materials : berisi
    classes ||--o{ assignments : memiliki
    assignments ||--o{ submissions : menerima
    users ||--o{ submissions : mengumpulkan
    submissions ||--o{ submission_versions : menyimpan
    classes ||--o{ discussion_topics : memiliki
    discussion_topics ||--o{ discussion_posts : berisi
    users ||--o{ reflections : menulis
    users ||--o{ research_ideas : mengusulkan
    research_ideas ||--o{ research_proposals : dikembangkan
    research_projects ||--o{ research_members : memiliki
    research_projects ||--o{ research_tasks : memiliki
    research_projects ||--o{ research_milestones : memiliki
    research_projects ||--o{ research_datasets : menyimpan
    users ||--o{ pwa_devices : mendaftarkan
```

## 4. Aturan Integritas

- Foreign key dengan `restrictOnDelete` untuk data akademik penting.
- `cascadeOnDelete` untuk data turunan yang tidak bermakna tanpa induk.
- Unique: `courses.code`, `courses.slug`, `classes.code`, `classes.enrollment_code`, `enrollments(class_id,user_id)`, `submissions(assignment_id,user_id)`, `submission_versions(submission_id,version)`, `pwa_devices.device_id`.
- Index pada status dan kolom pencarian utama.
- Timestamp di semua tabel domain.

## 5. Data Sensitif

- Nilai dan feedback hanya untuk mahasiswa pemilik, dosen pengampu, dan administrator teknis yang berwenang.
- `reflections.is_private` default `true`.
- `research_datasets.access_level` default `private`.
- `research_opportunities.verified_at` menandai informasi yang telah diperiksa.
- File privat disimpan di disk `local` dan diunduh melalui controller dengan pengecekan akses.

## 6. Perintah

```bash
php artisan migrate
php artisan migrate:fresh --seed
php artisan db:seed
php artisan schema:dump --prune   # opsional untuk snapshot produksi
```

## 7. MySQL Produksi

```dotenv
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=dlhypnowrite
DB_USERNAME=dlhypnowrite
DB_PASSWORD=<kata-sandi-kuat>
```

Backup dan restore:

```bash
docker compose exec -T app sh -c 'mysqldump -h db -u "$DB_USERNAME" -p"$DB_PASSWORD" --single-transaction --routines --triggers "$DB_DATABASE"' > backup.sql
docker compose exec -T app sh -c 'mysql -h db -u "$DB_USERNAME" -p"$DB_PASSWORD" "$DB_DATABASE"' < backup.sql
```

Uji restore pada database terpisah sebelum dianggap berhasil.
