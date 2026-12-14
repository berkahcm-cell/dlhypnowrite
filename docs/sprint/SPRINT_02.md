# Sprint 02 — Authentication & Authorization

**Status:** Selesai

## Tujuan

Autentikasi dosen/mahasiswa/administrator, profil, kontrol akses, dan proteksi akun.

## Implementasi

- `AuthController` untuk login/logout.
- Rate limit 5 percobaan per email+IP.
- Middleware `active` dan `role`.
- `UserRole` enum: dosen, mahasiswa, administrator.
- Panel Filament hanya untuk dosen/admin aktif.
- Halaman profil dan pembaruan biodata.
- Foto profil: unggah/ganti/hapus, validasi gambar, komponen avatar, dan URL avatar Filament.
- Pemeriksaan akses kelas berbasis enrollment dan dosen pengampu.
- Halaman login Bootstrap dengan akun demo.

## Bukti

- `AuthenticationTest` (5 test).
- Mahasiswa mendapat `403` pada `/admin`.
- Mahasiswa non-enrollment mendapat `403` pada kelas.
- Akun nonaktif gagal login.
- `ProfilePhotoTest` (5 test) untuk unggah, ganti, validasi, hapus, dan penyajian avatar.

## Catatan

Reset kata sandi mandiri belum diaktifkan; pengguna menghubungi administrator.
