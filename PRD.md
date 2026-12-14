# PRODUCT REQUIREMENTS DOCUMENT

## DLHYPNOWRITE — DR MIMIN SAHMINI

**Digital Learning, Hypno-Literacy, Creative Writing, Research, Innovation & Progressive Web App Platform**

| Informasi | Keterangan |
|---|---|
| Nama Produk | dlhypnowrite Dr Mimin Sahmini |
| Nama Dokumen | Product Requirements Document |
| Versi | 2.1 Final |
| Status | Approved Development Baseline |
| Tanggal | 14 Desember 2026 |
| Platform | Web Application + PWA |
| Backend | Laravel 12 |
| Admin Panel | Filament |
| Frontend | Bootstrap 5 |
| Database | PostgreSQL (produksi), SQLite (pengembangan lokal) |
| Architecture | Modular Monolith |
| Deployment | Docker + VPS |
| Roadmap | 29 Sprint |

> Dokumen ini adalah ringkasan baseline yang disimpan bersama repositori. Rincian implementasi, status, dan backlog dijelaskan di `docs/IMPLEMENTATION_STATUS.md`.

## 1. Latar Belakang

dlhypnowrite dikembangkan sebagai platform digital terintegrasi yang menggabungkan pembelajaran digital, hypno-literacy, menulis kreatif, penelitian, inovasi, dan Progressive Web App. Platform memungkinkan dosen mengelola kelas, materi, tugas, diskusi, penilaian, refleksi, dan portofolio mahasiswa. Platform juga menyediakan ekosistem penelitian yang mendukung ide, proposal, referensi, proyek, data, publikasi, dan inovasi.

Modul BRIN Research & Innovation Center terinspirasi sumber publik BRIN. Aplikasi **bukan** sistem resmi BRIN dan tidak melakukan scraping tanpa izin.

## 2. Visi dan Misi

**Visi:** menjadi platform pembelajaran digital yang mengintegrasikan literasi, kreativitas, penelitian, inovasi, dan teknologi untuk menghasilkan pembelajar yang produktif, kritis, kreatif, dan berorientasi pada pengembangan ilmu pengetahuan.

**Misi:**

1. Menyediakan lingkungan pembelajaran digital interaktif.
2. Meningkatkan kemampuan literasi dan kreativitas menulis.
3. Mendukung kesiapan belajar melalui hypno-literacy.
4. Mengembangkan keterampilan penelitian mahasiswa.
5. Memfasilitasi karya ilmiah dan publikasi.
6. Mendorong pengembangan produk dan inovasi.
7. Menghubungkan pembelajaran dengan sumber informasi penelitian.
8. Mengembangkan pembelajaran yang dapat diakses melalui PWA.
9. Mendorong pembelajaran yang fleksibel dan berkelanjutan.

## 3. Pilar Utama

### 3.1 Digital Learning

Mata kuliah, kelas, materi, diskusi, tugas, penilaian, refleksi, quiz, dan portofolio.

### 3.2 Hypno-Literacy

Audio relaksasi, instrumental, fokus, persiapan menulis, positive suggestions, playlist, riwayat, dan evaluasi pengalaman. Bersifat edukatif dan sukarela, bukan terapi atau layanan pengobatan.

### 3.3 Creative Writing

Esai, cerpen, puisi, artikel, opini, narasi, refleksi, dan karya ilmiah dengan editor, autosave, draft, revisi, version history, feedback, dan portofolio.

### 3.4 Research

Research Idea Bank, Proposal Builder, Reference Hub, Project Management, Data Repository, dan Scientific Publication Center.

### 3.5 Innovation

Ide inovasi, identifikasi masalah, solusi, prototipe, dokumentasi produk, HKI, pendanaan, dan kolaborasi.

### 3.6 Progressive Web App

Dapat dipasang, standalone mode, halaman offline, materi tersimpan, draft lokal, sinkronisasi, notifikasi, dan pengelolaan perangkat.

## 4. Pengguna dan Hak Akses

| Peran | Hak utama |
|---|---|
| Dosen | Mengelola mata kuliah, kelas, mahasiswa, materi, diskusi, tugas, nilai, feedback, penelitian, referensi, publikasi, inovasi, peluang, dan aktivitas. |
| Mahasiswa | Mengakses kelas yang diikuti, materi, hypno-literacy, diskusi, tugas, nilai, refleksi, portofolio, ide penelitian, proposal, proyek sesuai izin, data sesuai akses, artikel, inovasi, dan PWA. |
| Administrator teknis | Konfigurasi aplikasi, akun teknis, infrastruktur, monitoring, backup, dan keamanan. Tidak otomatis berhak membaca konten privat. |
| Pengunjung | Halaman publik, profil dosen, program, karya yang dipublikasikan, dan kontak. |

Model pengelolaan adalah **single lecturer**: satu dosen sebagai pemilik dan pengelola utama. Versi awal bukan multi-tenant.

## 5. Modul Digital Learning

### 5.1 Dashboard

**Dosen:** total mata kuliah, kelas, mahasiswa, materi terbit, tugas belum dinilai, diskusi terbaru, refleksi, aktivitas penelitian, proposal, proyek, publikasi, dan luaran inovasi.

**Mahasiswa:** mata kuliah, materi terbaru, tugas dan deadline, progres belajar, diskusi, hypno-literacy, nilai dan feedback, ide penelitian, proyek, publikasi, dan portofolio.

### 5.2 Academic Management

Tahun akademik, mata kuliah, kelas, mahasiswa, registrasi, enrollment, pengelompokan, impor data, dan jadwal.

### 5.3 Learning Materials

CRUD materi, kategori, tag, unggah dokumen/video/audio, thumbnail, jadwal publikasi, draft/published, progres membaca, dan riwayat akses. Format: PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, MP3, MP4, JPG, PNG, dan URL eksternal.

### 5.4 Hypno-Literacy

Manajemen audio, kategori, playlist, audio player, riwayat, evaluasi, latihan fokus, dan persiapan menulis.

### 5.5 Discussion Forum

Topik, thread, komentar, balasan, like, lampiran, moderasi dosen, diskusi per kelas, dan penilaian partisipasi.

### 5.6 Writing Assignment

Instruksi, jenis tugas, deadline, lampiran, editor, autosave, draft, submit, revisi, dan version history.

**Status:** Draft → Submitted → Reviewed → Revision Requested → Resubmitted → Graded.

### 5.7 Assessment & Feedback

Rubrik, penilaian, skor kriteria, komentar, feedback, permintaan revisi, rekap nilai, ekspor PDF/Excel. Contoh bobot: orisinalitas 20%, kreativitas 20%, struktur 20%, bahasa 20%, kedalaman isi 20%. Bobot dapat dikonfigurasi dosen.

### 5.8 Learning Reflection

Refleksi harian/per pertemuan, pertanyaan, catatan, kesulitan, evaluasi konsentrasi, komentar dosen, dan riwayat. Privat secara default.

### 5.9 Student Portfolio

Kategori, judul, deskripsi, cover, file, tanggal publikasi, status privat/publik, karya unggulan, dan moderasi. Publikasi membutuhkan persetujuan mahasiswa.

### 5.10 Quiz & Evaluation

Pilihan ganda, benar/salah, jawaban singkat, pre-test, post-test, timer, batas percobaan, penilaian otomatis, dan rekap.

## 6. BRIN Research & Innovation Center

### 6.1 Research Idea Bank

Judul, latar belakang, masalah, rumusan, tujuan, manfaat, novelty, kata kunci, bidang, review dosen, dan status.

**Status:** Draft → Submitted → Reviewed → Approved → Developed → Archived.

### 6.2 Research Proposal Builder

Template, editor, bab/subbab, autosave, lampiran, referensi, review, revisi, ekspor DOCX/PDF. Struktur: judul, abstrak, latar belakang, identifikasi masalah, rumusan, tujuan, manfaat, tinjauan pustaka, kerangka pemikiran, metodologi, jadwal, anggaran, daftar pustaka, lampiran.

### 6.3 Research Reference Hub

Direktori referensi, pencarian, metadata, kategori, daftar pustaka, DOI, penulis, tahun, jurnal, URL, dan catatan. Sumber: `brin.go.id`, `rin.brin.go.id`, `karya.brin.go.id`, `data.brin.go.id`. Integrasi tahap pertama berupa tautan dan input metadata; API digunakan hanya jika tersedia dan diizinkan.

### 6.4 Research Project Management

Kode proyek, ketua, anggota, deskripsi, bidang, pendanaan, tanggal, pembagian tugas, timeline, milestone, monitoring, dan laporan.

**Status:** Planning → Proposed → Approved → In Progress → Review → Completed → Archived.

### 6.5 Research Data Repository

Dataset, dokumen, metadata, kategori, sumber, tahun, metode, lisensi, hak akses, riwayat perubahan, dokumentasi. Klasifikasi: Private, Restricted, Public. Data pribadi/sensitif tidak dipublikasikan tanpa dasar dan persetujuan.

### 6.6 Scientific Publication Center

Artikel jurnal, prosiding, buku, book chapter, laporan, manuskrip, penulis, afiliasi, abstrak, kata kunci, referensi, DOI, jurnal, status, dan file.

**Status:** Draft → Writing → Internal Review → Submitted → Revision → Accepted → Published.

### 6.7 Innovation & Invention Center

Ide inovasi, masalah, solusi, tujuan, target pengguna, desain, prototipe, foto/video, potensi implementasi/komersialisasi, dokumentasi HKI, dan status.

**Status:** Idea → Concept → Prototype → Testing → Validation → Implemented.

### 6.8 Research Opportunity & Collaboration

Pendanaan, hibah, kompetisi, seminar, workshop, call for papers, kolaborasi, persyaratan, deadline, URL sumber, dan pengingat. Informasi wajib mencantumkan sumber, tanggal pembaruan, dan diverifikasi sebelum dipublikasikan.

### 6.9 Research Activity Log

Aktivitas proyek, perubahan proposal, unggah dataset, revisi, penilaian, publikasi, pengguna, dan waktu.

## 7. Progressive Web App

- Web App Manifest, nama, short name, ikon, splash, theme color, background, standalone, install prompt, panduan, dan update notification.
- Service worker: cache static assets, halaman publik, halaman pembelajaran yang aman, offline fallback, update cache, versioning, dan invalidation.
- Strategi: static assets cache-first; halaman publik network-first dengan fallback; materi unduhan dikontrol akses; data privat network-only atau cache terisolasi.
- Offline learning: materi teks/PDF tersimpan, catatan lokal, draft, progres sementara, informasi kelas, dan status offline.
- Offline writing: editor offline, autosave lokal, IndexedDB, draft queue, status sinkronisasi, penanganan konflik, dan pemulihan draft.
- Push notification: Web Push API, service worker, VAPID, Laravel Notification, dan Queue. Memerlukan izin pengguna.
- Background sync: draft, catatan, progres, retry queue, conflict resolution, sync logs; hanya pada browser yang mendukung.
- Device management: registrasi, device identifier, browser, waktu, subscription, status, hapus perangkat, cabut izin.
- Keamanan: cache privat tidak lintas akun; logout membersihkan/mengunci cache sensitif; file offline memiliki kontrol akses; data privat tidak masuk cache publik; perubahan offline diverifikasi server.

## 8. AI Writing Assistant — Future Development

AI tidak masuk MVP. Rencana: generator ide, kerangka, perbaikan paragraf, grammar, creative coach, proposal assistant, reference assistant, methodology assistant, academic coach, dan research analysis. Prinsip: AI hanya alat bantu, mahasiswa bertanggung jawab, referensi/DOI diverifikasi, penggunaan transparan, data privat tidak dikirim tanpa dasar pemrosesan, dan output wajib diperiksa.

## 9. Arsitektur Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 12 |
| Admin Panel | Filament |
| Frontend | Bootstrap 5 |
| Database | PostgreSQL (produksi), SQLite (lokal) |
| Authentication | Laravel Authentication |
| Authorization | Role middleware + relasi kelas/proyek |
| Rich Text Editor | Tiptap/TinyMCE direncanakan; textarea + autosave pada MVP |
| File Storage | Laravel Filesystem (private local) |
| Queue | Laravel Queue |
| Cache | Redis (opsional) |
| PWA | Web App Manifest + Service Worker |
| Local Storage | localStorage (MVP), IndexedDB (backlog) |
| Notification | Web Push API + VAPID (backlog) |
| Container | Docker + Nginx + PHP-FPM |
| Deployment | VPS |

Arsitektur menggunakan **Modular Monolith**. Semua modul berada dalam satu aplikasi Laravel dengan pemisahan tanggung jawab berdasarkan domain.

## 10. Business Rules Utama

1. Mahasiswa hanya mengakses kelas yang diikuti; enrollment tidak boleh duplikat.
2. Mahasiswa tidak dapat mengubah nilai.
3. Materi privat membutuhkan otorisasi.
4. Tugas memiliki deadline; keterlambatan mengikuti konfigurasi dosen.
5. Revisi menyimpan riwayat; feedback tidak dapat diubah mahasiswa.
6. Hypno-literacy mengikuti hak akses, sukarela, dapat dihentikan, dan riwayat hanya untuk pembelajaran.
7. Refleksi privat secara default; publikasi portofolio membutuhkan persetujuan.
8. Data penelitian tidak otomatis publik; akses berdasarkan izin.
9. PWA memerlukan HTTPS di produksi; data offline tidak otomatis dianggap terkirim.
10. Konflik sinkronisasi tidak boleh menimpa draft tanpa persetujuan.
11. Cache privat tidak lintas akun; logout membersihkan data sensitif lokal.
12. Push notification memerlukan izin; perangkat dapat dicabut.
13. Aplikasi tetap dapat digunakan online tanpa mengaktifkan PWA.

## 11. Non-Functional Requirements

- **Performance:** halaman utama < 3 detik pada kondisi normal; pagination; validasi upload; queue untuk proses berat; cache PWA.
- **Security:** authentication, authorization, CSRF, XSS protection, SQL injection prevention, rate limiting, password hashing, private file storage, audit log, HTTPS, backup, kontrol akses per kelas/proyek, perlindungan data pribadi, isolasi cache.
- **Usability:** responsive desktop/tablet/mobile; navigasi konsisten; editor nyaman; dashboard informatif; PWA mudah dipasang; status offline dan sinkronisasi jelas.
- **Reliability:** target ketersediaan 99% per bulan; backup terjadwal; restore; error logging; monitoring; sinkronisasi idempotent.
- **Maintainability:** modular, dokumentasi, standar penamaan, migration terkontrol, unit/feature/regression testing.

## 12. Roadmap 29 Sprint

**Fase 1 — Foundation:** Sprint 01 Project Foundation; 02 Authentication & Authorization; 03 Dashboard.

**Fase 2 — Digital Learning:** 04 Academic Management; 05 Learning Materials; 06 Hypno-Literacy; 07 Discussion Forum; 08 Assignment Management; 09 Writing Editor; 10 Submission & Revision; 11 Assessment & Feedback; 12 Learning Reflection; 13 Student Portfolio; 14 Quiz & Evaluation; 15 Notification & Reporting; 16 Public Website & UI Polish.

**Fase 3 — Security & Quality:** 17 Security & QA; 18 Deployment & Documentation.

**Fase 4 — BRIN Research & Innovation:** 19 Research Idea Bank; 20 Research Proposal Builder; 21 Reference Hub; 22 Project Management; 23 Data Repository; 24 Scientific Publication Center; 25 Innovation & Opportunity Center; 26 BRIN Integration & Testing.

**Fase 5 — PWA:** 27 PWA Foundation; 28 Offline Learning & Sync; 29 Push Notification & PWA QA.

**Fase 6 — Future Development:** AI Writing Assistant, AI Research Assistant, AI Idea Generator, AI Proposal Assistant, AI Academic Writing Coach, integrasi layanan AI.

## 13. Acceptance Criteria Ringkas

### Digital Learning
Dosen login; membuat mata kuliah/kelas; mahasiswa terdaftar; akses kelas terbatas; materi diunggah/dibaca; audio diputar; diskusi berjalan; tugas dibuat/dikumpulkan; draft tersimpan; revisi; dosen menilai; feedback terlihat; refleksi; portofolio; quiz.

### Research & Innovation
Ide dibuat; proposal disusun/direvisi; referensi disimpan; sumber resmi diakses; proyek/anggota/milestone/dataset dikelola; hak akses dataset berjalan; artikel didokumentasikan; inovasi terdaftar; peluang dikelola; laporan dihasilkan.

### PWA
Dapat diinstal; ikon benar; standalone; halaman cache dibuka offline; materi tersimpan dibaca offline; draft tidak hilang; sinkronisasi kembali; konflik aman; push notification; izin diatur; cache privat tidak bocor; HTTPS produksi.

### Security & Quality
Hak akses sesuai role; file privat tidak terbuka langsung; validasi upload; data sensitif terlindungi; backup/restore diuji; responsive; tidak ada bug kritis; dokumentasi lengkap.

## 14. Definition of Done

Setiap sprint selesai apabila fitur diimplementasikan; migration berhasil; model/relasi tersedia; business logic berjalan; authorization diterapkan; validasi tersedia; Filament terintegrasi; frontend Bootstrap terintegrasi bila diperlukan; unit/feature test lulus; regression testing; tidak ada bug kritis; dokumentasi diperbarui; aplikasi berjalan di Docker; acceptance criteria terpenuhi. Untuk sprint PWA, pengujian mencakup perangkat/browser, online, offline, koneksi terputus, dan konflik sinkronisasi.

## 15. Risiko dan Mitigasi

| Risiko | Mitigasi |
|---|---|
| Ruang lingkup besar | Pengembangan bertahap per sprint |
| Integrasi BRIN terbatas | Mulai dari tautan dan metadata |
| Kebocoran data penelitian | Private storage + policy |
| Kehilangan tulisan | Versioning + backup + draft lokal |
| Konflik sinkronisasi | Conflict resolution manual |
| Browser tidak mendukung fitur | Progressive enhancement |
| Notifikasi tidak diterima | Izin pengguna + fallback in-app |
| Cache bocor | Isolasi cache + pembersihan logout |
| Ketergantungan AI | AI fase lanjutan |
| Beban penyimpanan | Batas ukuran + monitoring |

## 16. Status Baseline

Implementasi repositori ini mencakup fondasi Sprint 01–03 dan vertical slice dari beberapa modul Fase 2, 4, dan 5. Ini bukan penyelesaian seluruh 29 sprint. Daftar fitur yang tersedia dan backlog ada di `docs/IMPLEMENTATION_STATUS.md`.

Setiap perubahan kebutuhan berikutnya dicatat dalam `CHANGELOG.md` dan tidak boleh mengubah ruang lingkup inti tanpa persetujuan pemilik produk.

---

**dlhypnowrite — Dr Mimin Sahmini**

*Learn • Focus • Create • Research • Innovate*
