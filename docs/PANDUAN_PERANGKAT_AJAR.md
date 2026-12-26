# Panduan Standar Penyusunan Perangkat Ajar Matematika SMA (MathDosman)

> Acuan baku untuk penambahan data perangkat ajar pada `perangkat-ajar/data/` (Fase 2–4: Kelas X Wajib, Kelas XI Wajib & Tingkat Lanjut, Kelas XII Wajib & Tingkat Lanjut).

---

## 1. Alur Dokumen yang Wajib Sinkron (Per Jalur Kelas)
1. **CP Resmi (BSKAP 2024) & Penjabaran TP** (`type = 'cp-tp'`) — Kode TP seragam (`M.10.x`, `M.11.x`, `ML.11.x`, `M.12.x`, `ML.12.x`).
2. **ATP (Alur Tujuan Pembelajaran)** (`type = 'atp'`) — Urutan Semester 1 & 2, alokasi JP, 8 Dimensi Profil Lulusan, dan konteks proyek STEM.
3. **Prota** (`type = 'prota'`) & **Promes Ganjil–Genap** (`type = 'promes'`) — Total JP harus persis sama dengan ATP.
4. **KKTP** (`type = 'kktp'`) — Rubrik 4 interval (*Perlu Bimbingan 0–55, Cukup 56–74, Baik 75–87, Sangat Baik 88–100*).
5. **RPP / Modul Ajar Plus Deep Learning & STEM** (`type = 'rpp-stem'`) — Wajib memuat:
   - 8 Dimensi Profil Lulusan (*Keimanan & Ketakwaan, Kewargaan, Penalaran Kritis, Kreativitas, Kolaborasi, Kemandirian, Kesehatan, Komunikasi*).
   - Tabel integrasi 4 pilar **STEM** (*Science, Technology, Engineering, Mathematics*) yang konkret.
   - Prinsip Pembelajaran Mendalam (*Berkesadaran, Bermakna, Menggembirakan*) & Pengalaman Belajar (*Memahami, Mengaplikasi, Merefleksi*).
   - Diferensiasi, Ringkasan Materi, dan **Lampiran LKPD STEM** (dimulai di halaman baru dengan `<div class="pa-page-break"></div>`).
6. **Paket Asesmen + Kisi-Kisi & Kunci** (`type = 'asesmen'`) — Diagnostik, Formatif, Sumatif (PG + Uraian HOTS STEM), diikuti `<div class="pa-page-break"></div>` menuju **Lampiran Khusus Guru: Kisi-Kisi C1–C6, Kunci Jawaban, dan Rubrik Penskoran**.

---

## 2. Standar Cetak A4, Kustomisasi Kop, & Dual Ekspor
- **Kop Sekolah Kustom:** Seluruh dokumen otomatis menggunakan kop surat formal 2 garis ganda + blok tanda tangan Kepala Sekolah & Guru yang dapat diedit bebas oleh pengunjung di `perangkat-ajar.php` atau `perangkat-ajar-view.php` (tersimpan di `localStorage`).
- **Branding Sopan:** `mathdosman.my.id` hanya tampil kecil di footer bawah (`7.5pt`).
- **Anti-Orphan Tanda Tangan:** Blok tanda tangan Kepala Sekolah & Guru wajib selalu diikat bersama blok konteks terakhir dokumen (`.pa-signature-bundle` dengan `break-inside: avoid`) sehingga **tidak pernah berdiri sendiri** di halaman terakhir yang kosong.
- **Dual Ekspor:** Setiap dokumen mendukung **Unduh PDF A4** (direct download via `perangkat-ajar-pdf.php` + Chrome Headless lokal) dan **Unduh Word (`.doc`)** agar guru dapat mengedit teks lanjutan di Microsoft Word.
