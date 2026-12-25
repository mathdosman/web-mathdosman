# Panduan & Standar Resmi Output PDF dan LKPD MathDosman

> Dokumen ini menjadi acuan wajib untuk setiap pengembangan tampilan cetak, ekspor PDF, dan pembuatan konten/soal yang dapat diunduh di `mathdosman.my.id`.

---

## 1. Tiga Mode Unduh PDF yang Dibedakan

Setiap halaman materi (`post.php`) dan paket soal (`paket.php`) membedakan secara jelas **3 mode ekspor PDF A4** melalui `pdf.php` dan `pdf_cetak.php`:

| Mode | URL Endpoint | Nama File Disarankan | Peruntukan Utama |
| :--- | :--- | :--- | :--- |
| **LKPD Soal Saja** | `pdf.php?mode=soal&paket=KODE` | `LKPD-<kode>.pdf` | Lembar Kerja Peserta Didik formal siap fotokopi/bagikan oleh semua guru |
| **Materi Saja** | `pdf.php?mode=materi&materi=SLUG` | `Materi-<slug>.pdf` | Handout / ringkasan belajar siswa untuk dibaca offline |
| **Materi + Soal** | `pdf.php?mode=gabungan&paket=KODE&materi=SLUG` | `Modul-Lengkap-<kode>.pdf` | Modul utuh: Bagian I Ringkasan Materi + *page break* + Bagian II LKPD Soal |

---

## 2. Aturan Khusus Desain LKPD Formal (`mode=soal`)

Tujuan utama mode **LKPD Soal** adalah agar **guru dari sekolah mana pun** dapat langsung mencetak dan menggunakannya di kelas sehingga terus kembali ke MathDosman:

1. **Netral & Siap Pakai Semua Guru (Tanpa Header Promosi Besar)**
   - **TIDAK boleh** memasang banner/kop besar bertuliskan *MATHDOSMAN* di bagian atas LKPD.
   - Kop atas wajib bergaya formal pendidikan:
     - Baris 1: `Satuan Pendidikan: ......` (guru dapat mengetik nama sekolahnya sendiri pada toolbar layar sebelum mencetak; tersimpan otomatis di `localStorage` browser guru).
     - Baris 2: `LEMBAR KERJA PESERTA DIDIK (LKPD)` dengan garis ganda formal (`border-bottom: 2.5px double #111827`).
     - Baris 3: Judul topik / paket soal.
   - Tabel identitas ringkas 2 baris memuat: **Nama**, **Kelas / No**, **Mata Pelajaran**, **Tanggal**, dan **Kotak Nilai**.
2. **Branding MathDosman Hanya Kecil di Footer**
   - Identitas `mathdosman.my.id` hanya diletakkan **kecil di footer bawah** (`7.5pt`, warna abu-abu halus `#6b7280`) bersama nomor halaman dan catatan bahwa pembahasan lengkap tersedia online.
3. **Efisiensi Maksimal Kertas A4 (Hemat Kertas Cetak)**
   - Ukuran kertas: **A4 Portrait** dengan margin rapat yang tetap rapi (`12mm 13mm 14mm 13mm`).
   - Tipografi formal mudah dibaca: `Times New Roman / Georgia` `10.5pt`, `line-height: 1.42`.
   - **Opsi Pilihan Ganda 2 Kolom Otomatis:** Jika seluruh opsi A–E pendek ($\le 42$ karakter dan tanpa gambar/tabel), opsi disusun dalam **grid 2 kolom** agar tidak memboroskan baris vertikal.
   - **Ruang Jawaban Uraian Proporsional:** Soal uraian diberi 3 garis bantu titik-titik ringkas agar siswa bisa langsung menjawab tanpa menghabiskan 1 halaman per soal.
   - **Anti-Terpotong:** Setiap butir soal memakai `break-inside: avoid` sehingga teks soal dan opsinya tidak terbelah di tengah halaman.
   - **Gambar/SVG Terukur:** Grafik/diagram dibatasi tinggi maksimal `175px` (`max-width: 72%`) agar tetap tajam sekaligus hemat ruang vertikal.

---

## 3. Aturan Desain Modul Materi (`mode=materi`) & Gabungan (`mode=gabungan`)

1. **Nyaman Dibaca & Dipelajari:**
   - Margin A4 lega (`15mm 15mm 16mm 15mm`), font isi `10.8pt`, `line-height: 1.58`, perataan rapi.
   - Header modul berupa banner elegan bertema MathDosman (biru navy–indigo) dengan badge jenis modul, judul, dan subtopik.
   - Subjudul `<h2>` memakai aksen garis kiri biru + latar biru sangat muda (`#eff6ff`) serta `break-after: avoid` agar judul tidak tertinggal sendirian di bawah halaman.
   - Kotak rumus/catatan penting (`blockquote`, `.alert`, `.card`) dan tabel memakai `break-inside: avoid`.
2. **Pemisahan Bersih pada Mode Gabungan:**
   - Bagian I berisi **Modul Materi**, lalu dipisahkan dengan `page-break-before: always` menuju Bagian II (**LKPD Soal**) sehingga guru juga bisa mencetak bagian soalnya saja mulai dari halaman baru.

---

## 4. Aturan Rendering LaTeX, SVG, & Kebijakan Kunci Jawaban

1. **100% LaTeX & SVG Tajam (Dilarang Fallback Teks Mentah yang Merusak Rumus):**
   - Seluruh PDF dirender melalui KaTeX (`auto-render`) yang mendukung `\(...\)`, `\[...\]`, `$...$`, dan `$$...$$`, serta mempertahankan grafik SVG vektor.
   - `pdf.php` hanya menyajikan file pre-render dari `pdf-cache/v2/` jika tersedia; jika belum ada di cache v2, otomatis mengarahkan ke `pdf_cetak.php?...&autoprint=1` agar rumus selalu tampil sempurna.
2. **Tanpa Kunci Jawaban & Penyelesaian di PDF:**
   - Baik mode `soal`, `materi`, maupun `gabungan` **TIDAK BOLEH** menyertakan kunci jawaban maupun pembahasan soal.
   - Pembahasan langkah demi langkah tetap eksklusif di halaman website `mathdosman.my.id` untuk menjaga nilai edukatif dan kunjungan balik pengguna.
