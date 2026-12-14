# UI/UX Guideline

## 1. Identitas

- Nama: **dlhypnowrite**
- Brand owner: Dr Mimin Sahmini
- Tagline: **Learn • Focus • Create • Research • Innovate**
- Konsep: modern academic, minimalis, profesional, human-centered, responsive, PWA-ready.

## 2. Palet

| Token | Nilai | Penggunaan |
|---|---|---|
| `--brand-700` | `#5b21b6` | Teks aksen, gradien |
| `--brand-600` | `#6d28d9` | Tombol utama, brand |
| `--brand-500` | `#7c3aed` | Gradien |
| `--brand-100` | `#ede9fe` | Latar lembut |
| `--gold` | `#c9a227` | Aksen, badge penting |
| `--ink` | `#1e293b` | Teks utama |
| `--muted` | `#64748b` | Teks sekunder |
| `--canvas` | `#f8f7fc` | Latar halaman |

## 3. Tipografi

- Font sistem: Segoe UI / system-ui.
- Heading: 700–800, letter-spacing negatif tipis.
- Body: 400–600, line-height 1.6–1.85.
- Label form: 700, 0.84rem.

## 4. Komponen

- Sidebar 272 px pada desktop; offcanvas pada mobile.
- Kartu statistik dengan ikon bertone.
- Tabel data dengan header uppercase kecil.
- Form control radius 0.7rem.
- Tombol utama gradien ungu; tombol sekunder lavender.
- Badge status konsisten dengan enum.
- Audio player native dengan riwayat.
- PWA install prompt dan offline bar.
- Modal untuk aksi singkat (tambah referensi, nilai tugas, portofolio).

## 5. Aksesibilitas

- Kontras teks utama memadai pada latar putih.
- Label form eksplisit.
- Tombol ikon memiliki `aria-label`/`title`.
- Status tidak hanya disampaikan melalui warna; teks status disertakan.
- Fokus keyboard mengikuti gaya Bootstrap.
- Hindari animasi berlebihan.

## 6. Responsif

- Breakpoint utama: 992 px (sidebar), 576 px (kartu dan daftar).
- Tidak boleh ada horizontal scroll pada 390 px.
- Aksi tabel/daftar turun ke baris baru pada layar sempit.

## 7. Nada Bahasa

- Bahasa Indonesia yang hangat, jelas, dan tidak menghakimi.
- Hindari klaim medis/terapi pada hypno-literacy.
- Gunakan “draft”, “umpan balik”, “refleksi”, “karya”, “penelitian”.
- Pesan error menjelaskan langkah berikutnya, bukan menyalahkan pengguna.
