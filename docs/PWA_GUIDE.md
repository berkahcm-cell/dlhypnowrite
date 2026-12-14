# Panduan PWA

## 1. Apa yang Sudah Berjalan

- `public/manifest.webmanifest` mendefinisikan nama, ikon, warna, mode standalone, dan shortcut.
- `public/sw.js` melakukan precache halaman offline, cache static assets, dan network-first untuk halaman publik.
- Halaman privat tidak di-cache.
- Tombol instalasi tampil saat browser mengirim `beforeinstallprompt`; panduan manual tersedia di `/panduan-pwa`.
- Pengguna dapat mendaftarkan perangkat dari `/pwa`.
- Riwayat pemutaran audio dicatat ke server.
- Draft tugas disimpan di `localStorage` dan dipulihkan saat editor dibuka kembali.

## 2. Cara Memasang

### Android/Chrome

1. Buka situs.
2. Menu tiga titik → **Instal aplikasi**.
3. Konfirmasi.

### iOS/Safari

1. Buka situs di Safari.
2. Tombol **Bagikan** → **Add to Home Screen**.
3. Ketuk **Tambah**.

### Windows/macOS

1. Klik ikon instal di address bar atau menu browser.
2. Pilih **Install dlhypnowrite**.

## 3. Strategi Cache

| Jenis | Strategi |
|---|---|
| Static assets (`/build`, `/icons`, manifest) | Cache-first |
| Halaman publik | Network-first, fallback cache |
| Halaman privat | Network-only |
| Offline fallback | Precached `/offline` |
| Audio | Dimuat browser; dapat diunduh pengguna |

Versi cache: `dlhw-v1.0.0`. Saat mengubah service worker, naikkan `CACHE_VERSION` agar cache lama dihapus pada aktivasi.

## 4. Alur Draft Offline

1. Pengguna menulis di editor tugas.
2. Setiap jeda 700 ms, isi disimpan ke `localStorage` dengan kunci `dlhw:draft:submission-<assignment>-<user>`.
3. Saat halaman dibuka kembali dan editor kosong, draft lokal dipulihkan.
4. Saat form dikirim, draft lokal dihapus setelah submit.
5. Server tetap menjadi sumber kebenaran; pengumpulan resmi membutuhkan koneksi.

**Batasan:** ini belum sinkronisasi dua arah/IndexedDB. Konflik belum ditangani secara otomatis. Jangan mengklaim pengumpulan berhasil sebelum server merespons.

## 5. Registrasi Perangkat

Endpoint `POST /pwa/devices` menyimpan:

- `device_id` unik,
- nama, browser, platform,
- subscription (opsional),
- status aktif dan waktu terakhir terlihat.

Perangkat dapat dicabut melalui `DELETE /pwa/devices/{device}`. Satu akun boleh memiliki banyak perangkat.

## 6. Push Notification

Fondasi service worker `push` dan `notificationclick` sudah ada. Untuk produksi:

1. Buat pasangan VAPID.
2. Simpan public key untuk klien, private key di environment.
3. Minta izin pengguna secara eksplisit.
4. Buat subscription melalui `PushManager.subscribe`.
5. Simpan subscription pada `pwa_devices.push_subscription`.
6. Kirim notifikasi melalui Laravel Notification + queue.
7. Catat hasil ke `pwa_notification_logs`.

Jangan meminta izin otomatis saat halaman dimuat. Sediakan preferensi per jenis notifikasi.

## 7. Keamanan Offline

- Cache hanya berisi halaman publik dan aset.
- Logout menghapus kunci draft dan meminta service worker menghapus cache pengguna.
- Data nilai dan tugas tidak disimpan ke cache HTTP.
- Data offline tidak dianggap sebagai salinan server yang sah.

## 8. Pengujian

```text
1. Buka home → pastikan service worker aktif.
2. Reload → pastikan halaman dikontrol.
3. Matikan jaringan → reload home → halaman cache tampil.
4. Buka /dashboard saat offline → halaman /offline tampil.
5. Nyalakan jaringan → buka tugas → draft lokal tersedia.
```

Hasil pengujian Chrome headless terakhir: service worker aktif, home tersedia offline, dashboard jatuh ke halaman offline.
