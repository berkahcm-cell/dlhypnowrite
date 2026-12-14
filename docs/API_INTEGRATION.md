# Integrasi BRIN dan Sumber Eksternal

## 1. Prinsip

- Aplikasi ini **bukan** sistem resmi BRIN.
- Tidak melakukan scraping tanpa izin.
- Tidak mengasumsikan akses database internal BRIN.
- Mematuhi lisensi dan hak cipta.
- Mencatat sumber dan tanggal pengambilan data.
- Informasi peluang riset wajib diverifikasi sebelum dipublikasikan.

## 2. Sumber Tahap Pertama

| Sumber | URL | Penggunaan |
|---|---|---|
| BRIN | https://brin.go.id/ | Informasi lembaga, program, publikasi |
| RIN | https://rin.brin.go.id/ | Informasi riset dan inovasi |
| Karya BRIN | https://karya.brin.go.id/ | Metadata karya ilmiah |
| Data BRIN | https://data.brin.go.id/ | Referensi dataset publik |

Implementasi saat ini hanya menyimpan tautan dan metadata yang dimasukkan pengguna. Tidak ada koneksi otomatis ke API BRIN.

## 3. Bidang Metadata Referensi

- `title`
- `authors`
- `year`
- `journal`
- `doi`
- `url`
- `source`
- `category`
- `notes`
- `accessed_at`

## 4. Kebijakan API Masa Depan

Sebelum mengaktifkan integrasi API:

1. Pastikan API tersedia dan diizinkan untuk digunakan.
2. Baca syarat layanan dan batas laju.
3. Gunakan kredensial melalui environment, bukan kode.
4. Simpan `source`, `retrieved_at`, dan `license`.
5. Tangani kegagalan, timeout, dan rate limit.
6. Jangan menyimpan data pribadi tanpa dasar pemrosesan.
7. Sediakan mekanisme koreksi metadata.

## 5. Verifikasi

DOI dan referensi harus diverifikasi pengguna. Sistem tidak menjamin kebenaran metadata dari sumber eksternal. Tampilkan peringatan pada data yang belum diverifikasi.
