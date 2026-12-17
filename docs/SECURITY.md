# Keamanan

## 1. Kontrol yang Sudah Diterapkan

### Autentikasi

- Login email/kata sandi dengan Laravel session.
- Rate limit 5 percobaan per email+IP per menit.
- Regenerasi session setelah login.
- Akun nonaktif tidak dapat login dan sesi aktif diputus middleware `active`.
- Logout menginvalidasi session dan token CSRF.

### Otorisasi

- Middleware `role` tersedia untuk pembatasan per peran.
- Pemeriksaan relasi kelas melalui `User::canAccessClass()`.
- Mahasiswa tanpa enrollment mendapat `403`.
- Hanya dosen pengampu yang dapat menilai submission.
- Mahasiswa tidak dapat mengubah nilai atau mengakses draft materi.
- Panel Filament hanya untuk dosen/administrator aktif.

### Input dan Output

- Validasi server-side pada seluruh form utama.
- CSRF token pada semua form web.
- Blade auto-escaping untuk teks; `nl2br(e(...))` untuk konten teks.
- File upload dibatasi tipe dan ukuran (10 MB untuk lampiran tugas).
- Foto profil dibatasi ke JPG/PNG/WebP, maksimal 2 MB dan 3000 × 3000 piksel; SVG ditolak untuk mencegah konten aktif.
- Foto profil disimpan di disk `public` dan hanya disajikan melalui rute yang memeriksa keberadaan file; pengguna dapat menghapus fotonya sendiri.
- Query Eloquent/parameter binding untuk mencegah SQL injection.

### File

- Lampiran materi dan tugas disimpan di disk `local` (private).
- Unduhan melalui controller dengan pengecekan akses kelas.
- Nama file unduhan menggunakan slug materi, bukan path mentah.
- Ekspor CSV/Excel menetralkan sel yang dimulai dengan `=`, `+`, `-`, `@` untuk mencegah formula injection.
- Laporan dan ekspor hanya tersedia untuk dosen/administrator; mahasiswa tidak dapat mengakses rekap nilai kelas.
- Notifikasi hanya dapat dibaca/ditandai oleh pemiliknya; akses notifikasi pengguna lain menghasilkan `404`.
- Preferensi notifikasi disimpan per pengguna dan dapat mematikan kategori atau email kapan saja.
- Tautan meeting hanya diberikan kepada peserta dengan pendaftaran aktif dan pengelola; pengunjung hanya melihat agenda yang dipublikasikan.
- Pendaftaran agenda menggunakan transaksi dan penguncian baris untuk mencegah pendaftaran ganda dan pelanggaran kuota.

### Header

Middleware `SecurityHeaders` menambahkan:

- `X-Content-Type-Options: nosniff`
- `X-Frame-Options: SAMEORIGIN`
- `Referrer-Policy: strict-origin-when-cross-origin`
- `Permissions-Policy: camera=(), microphone=(), geolocation=()`
- `X-Permitted-Cross-Domain-Policies: none`
- `Cache-Control: no-store, private` untuk respons terautentikasi.
- HSTS pada produksi HTTPS.
- `Content-Security-Policy` untuk halaman frontend pada produksi (`script-src 'self'`, `object-src 'none'`, `frame-ancestors 'self'`), dan `Content-Security-Policy-Report-Only` pada lingkungan non-produksi. Panel admin/Livewire dikecualikan karena membutuhkan inline script.

Pengujian browser memastikan tidak ada pelanggaran CSP yang dilaporkan pada halaman publik, dashboard, quiz, notifikasi, dan PWA.

### Audit Log

- Login berhasil, logout, dan login gagal dicatat di `activity_logs`.
- Login gagal tidak pernah menyimpan kata sandi; hanya email, pengguna (jika ada), dan alamat IP.
- Aksi tugas, quiz, ide penelitian, dan review proposal dicatat.
- Halaman **Audit Log** di panel admin bersifat read-only (tanpa create/edit/delete).

### Backup dan Restore

- `php artisan dlhw:backup` membuat arsip ZIP berisi database dan file storage, plus `manifest.json` dan checksum SHA-256.
- `php artisan dlhw:restore <arsip> --check` memverifikasi arsip tanpa mengubah data.
- `php artisan dlhw:restore <arsip> --force` memulihkan database dan storage; untuk MySQL dibuat salinan pengaman `.sql` sebelum penimpaan (SQLite juga didukung untuk pengujian).
- Backup harian dijadwalkan pukul 02.00 WIB.
- Restore produksi harus dilakukan saat maintenance dan setelah backup terkini tersedia.

### PWA

- Halaman privat tidak di-cache oleh service worker.
- Draft lokal dihapus saat logout.
- Perangkat dapat dicabut oleh pemilik akun.
- Service worker hanya menyimpan aset publik, ikon, manifest, dan halaman publik.

## 2. Batasan dan Rekomendasi

| Area | Status | Rekomendasi |
|---|---|---|
| 2FA | Belum | Tambahkan TOTP untuk dosen/admin |
| CSP | Frontend produksi aktif | Panel admin dikecualikan; evaluasi nonce-based CSP untuk Livewire |
| Permission granular | Belum | Tambahkan policy per record + permission table |
| Audit log immutable | Sebagian | Kirim log ke storage append-only |
| Push VAPID | Fondasi UI | Implementasi subscription penuh + queue (Sprint 29) |
| Enkripsi file | Belum | Enkripsi at-rest untuk dataset sensitif |
| Backup restore | Command + uji backup/verify MySQL | Uji restore MySQL penuh di staging dan atur retensi/offsite |
| Rate limit upload | Belum | Tambahkan kuota per pengguna |

### Advisory dependensi pengembangan

Per 14 Desember 2026, `composer audit` melaporkan satu advisory pada `laravel/pint` (alat pengembangan, bukan dependensi runtime). Perbaikannya tersedia pada Pint 1.32.2+ yang mensyaratkan PHP 8.3, sedangkan lingkungan pengembangan ini memakai PHP 8.2. Produksi memasang dependensi dengan `--no-dev` sehingga Pint tidak ikut terpasang. Sebelum menjalankan Pint pada mesin pengembangan, naikkan PHP ke 8.3 lalu perbarui Pint.

## 3. Pelaporan Kerentanan

Jangan membuka issue publik untuk kerentanan keamanan. Hubungi pengelola platform secara privat, sertakan langkah reproduksi, dampak, dan versi yang terdampak. Beri waktu perbaikan sebelum publikasi.

## 4. Checklist Sebelum Produksi

- [ ] Ganti seluruh akun dan kata sandi demo.
- [ ] Set `APP_ENV=production`, `APP_DEBUG=false`.
- [ ] Gunakan HTTPS dan HSTS.
- [ ] Set `SESSION_SECURE_COOKIE=true`.
- [ ] Konfigurasikan MySQL dengan kredensial kuat dan `MYSQL_ROOT_PASSWORD` yang unik.
- [ ] Batasi akses panel admin melalui VPN/IP allowlist bila memungkinkan.
- [ ] Aktifkan backup harian dan uji restore.
- [ ] Konfigurasikan queue worker dan scheduler.
- [ ] Periksa izin storage dan file upload.
- [ ] Jalankan `php artisan test`, audit dependensi, dan uji akses manual.
