# Panduan Pengguna

## 1. Masuk

Buka `/login`, gunakan email dan kata sandi. Akun demo tersedia di README. Jika akun dinonaktifkan, hubungi administrator.

### Foto Profil

1. Buka **Profil saya**.
2. Pada kartu profil, pilih file JPG, PNG, atau WebP (maksimal 2 MB), lalu klik **Unggah foto**.
3. Foto langsung tampil di kartu profil, topbar, sidebar, dashboard, diskusi, portofolio, dan panel admin.
4. Klik **Hapus foto** untuk kembali menggunakan avatar inisial.

## 2. Dosen

### Menyiapkan Kelas

1. Masuk ke panel admin `/admin`.
2. Buat **Mata Kuliah** (kode, nama, SKS, semester, dosen).
3. Buat **Kelas** dan kode enrollment.
4. Daftarkan mahasiswa melalui panel admin atau gunakan kode kelas.
5. Terbitkan materi dan tugas.

### Menilai Tugas

1. Buka mata kuliah → tugas.
2. Lihat daftar pengumpulan.
3. Klik **Nilai**, masukkan skor dan umpan balik.
4. Centang **Minta revisi** bila karya perlu diperbaiki.
5. Simpan. Mahasiswa melihat nilai/feedback di dashboard dan halaman tugas.

### Meninjau Ide Penelitian

1. Buka **Ide penelitian**.
2. Pilih ide dari mahasiswa.
3. Isi status review dan catatan.
4. Simpan. Riwayat aktivitas tercatat.

### Mengelola Mahasiswa Kelas

1. Buka mata kuliah, lalu klik **Kelola mahasiswa** pada kelas.
2. Tambah satu mahasiswa menggunakan email atau NIM.
3. Impor CSV: satu baris satu mahasiswa; cukup berisi email atau NIM. Baris header diabaikan.
4. Gunakan tombol hapus untuk mengeluarkan mahasiswa dari kelas.
5. Admin juga dapat mengelola data melalui panel admin → **Akademik → Enrollment**.

### Menilai dengan Rubrik

1. Buka tugas, lalu klik **Atur rubrik**.
2. Tambahkan kriteria dan bobot hingga total 100%.
3. Saat menilai, isi skor 0–100 untuk setiap kriteria; nilai akhir dihitung otomatis.
4. Mahasiswa melihat rincian skor per kriteria bersama umpan balik.
5. Jika total bobot belum 100%, penilaian tetap memakai skor tunggal.

### Mengelola Workshop & Seminar

1. Buka panel admin → **Agenda & Seminar** → **Workshop & Seminar**.
2. Buat agenda: jenis, mode, narasumber, jadwal, batas pendaftaran, kapasitas, lokasi/tautan meeting, serta poster.
3. Ubah status menjadi **Terbit** agar agenda tampil di `/agenda` dan halaman utama.
4. Pantau peserta melalui menu **Peserta Agenda**; tandai hadir atau batalkan pendaftaran bila perlu.
5. Tautan meeting hanya terlihat oleh peserta aktif dan pengelola.

## 3. Mahasiswa

### Belajar

- **Mata kuliah** menampilkan kelas, materi, tugas, dan diskusi.
- Klik materi untuk membaca; progres ditandai selesai.
- **Hypno-Literacy** menyediakan audio relaksasi/fokus dan riwayat.

### Mengumpulkan Tugas

1. Buka tugas.
2. Tulis di editor. Draft lokal tersimpan otomatis.
3. Lampirkan file bila perlu.
4. Klik **Kumpulkan tugas**. Versi baru tersimpan.
5. Jika diminta revisi, perbarui dan kumpulkan ulang.

### Melihat Rincian Rubrik

- Jika dosen memakai rubrik, kartu **Umpan balik dosen** menampilkan nilai akhir dan rincian skor per kriteria beserta bobotnya.
- Nilai akhir dihitung dari skor kriteria dan bobot yang ditetapkan dosen.

### Refleksi dan Portofolio

- Refleksi bersifat privat secara default.
- Portofolio dapat disimpan privat atau publik. Karya publik tampil di galeri.

### Mengerjakan Quiz

1. Buka **Quiz & evaluasi** di sidebar.
2. Pilih quiz, lalu baca aturan, durasi, dan batas percobaan.
3. Klik **Mulai quiz**. Timer berjalan sejak percobaan dimulai.
4. Jawab pilihan ganda, benar/salah, atau jawaban singkat.
5. Klik **Kumpulkan jawaban**. Sistem menilai otomatis dan menampilkan pembahasan.
6. Jika masih ada sisa percobaan, Anda dapat mengerjakan ulang.

### Mengikuti Workshop & Seminar

1. Buka **Agenda** di navigasi atau sidebar.
2. Pilih agenda, lalu klik **Daftar sekarang** (perlu masuk ke akun).
3. Simpan kode tiket yang muncul di halaman agenda dan **Agenda Saya**.
4. Buka **Agenda Saya** untuk melihat jadwal, status, dan kode tiket.
5. Tautan meeting tersedia setelah pendaftaran; pendaftaran dapat dibatalkan sebelum agenda dimulai.

### Melihat Laporan (Dosen/Administrator)

1. Buka **Laporan & analitik**.
2. Pilih laporan Akademik, Penelitian & Inovasi, atau PWA.
3. Gunakan filter kelas pada laporan akademik bila diperlukan.
4. Klik **PDF**, **Excel**, atau **CSV** untuk mengunduh laporan.
5. Rekap hasil quiz dapat diunduh dari halaman **Rekap hasil quiz**.

### Notifikasi

1. Ikon lonceng di topbar menampilkan notifikasi yang belum dibaca.
2. Buka **Notifikasi** untuk melihat seluruh riwayat, membuka tautan, atau menandai semua sudah dibaca.
3. Buka **Preferensi** untuk memilih kategori yang ingin diterima dan mengaktifkan/mematikan email.
4. Notifikasi muncul untuk materi baru, tugas baru, pengingat tenggat, nilai/umpan balik, quiz baru, balasan diskusi, serta review ide dan proposal.
5. Pengingat tenggat dijalankan scheduler harian pukul 07.00 WIB untuk tugas yang belum dikumpulkan.

### Riset

- Buat ide penelitian, lengkapi latar belakang/masalah/tujuan/novelty.
- Ajukan untuk review dosen.
- Lihat proyek penelitian yang melibatkan Anda.
- Simpan referensi dengan sumber dan tanggal akses.
- Catat publikasi sebagai draft.
- Buka **Proposal penelitian** lalu unduh **PDF** atau **DOCX** dari halaman edit proposal.
- **Repositori data**: unggah dataset maksimal 20 MB dengan akses privat, terbatas, atau publik; unduhan tercatat di audit log.
- **Innovation Center**: catat ide, prototipe, inovasi tervalidasi, atau HKI.
- **Peluang riset**: lihat hibah, kompetisi, seminar, workshop, call for papers, dan beasiswa; dosen dapat menambah dan memverifikasi sumber.

## 4. Administrator

- Kelola pengguna di panel admin.
- Pantau data akademik, pembelajaran, dan riset.
- Konfigurasi infrastruktur, backup, dan monitoring.
- Lihat **Audit Log** di panel admin untuk menelusuri login, logout, login gagal, pengumpulan, penilaian, quiz, dan review riset.
- Buat backup dengan `php artisan dlhw:backup`; verifikasi dengan `php artisan dlhw:restore <arsip> --check`; pulihkan hanya saat maintenance dengan `--force`.
- Administrator teknis tidak otomatis berhak membaca refleksi privat atau dataset restricted tanpa dasar kewenangan.

## 5. PWA

- Tombol **Instal aplikasi** muncul bila browser mendukung.
- Di iOS, gunakan **Add to Home Screen**.
- Buka **PWA & perangkat** untuk mendaftarkan perangkat, mencabut perangkat, dan melihat log sinkronisasi.

## 6. Bantuan

Hubungi `mimin@dlhypnowrite.test` untuk masalah akademik. Untuk masalah teknis, sertakan browser, perangkat, halaman, dan waktu kejadian.
