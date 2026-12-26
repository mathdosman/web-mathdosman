<?php
/**
 * perangkat-ajar/data/kelas_xi_wajib.php
 * Fase 3: Perangkat Ajar Lengkap Kelas XI (Fase F — Matematika Wajib, 108 JP/Tahun)
 * CP-TP, ATP, Prota, Promes, KKTP, 3 RPP Deep Learning & STEM (5+ hal. A4), dan Asesmen + Kisi-Kisi & Kunci.
 */

declare(strict_types=1);

return [
    [
        'slug' => 'cp-tp-matematika-kelas-11-wajib',
        'track' => 'xi-wajib', 'kelas' => '11', 'fase' => 'Fase F', 'jalur' => 'Wajib',
        'type' => 'cp-tp', 'semester' => 'Ganjil & Genap', 'jp' => '108 JP / Tahun',
        'title' => 'CP Resmi Fase F & Penjabaran Tujuan Pembelajaran (TP) Matematika Wajib Kelas XI',
        'subtitle' => 'Pemetaan Elemen Aljabar & Fungsi, Geometri, serta Analisis Data (BSKAP 2024) — Kode TP M.11.1–M.11.3',
        'summary' => 'Dokumen fondasi kurikulum Kelas XI Wajib yang menjabarkan CP resmi Fase F menjadi Tujuan Pembelajaran operasional untuk Komposisi & Invers, Lingkaran, dan Statistika Bivariat.',
        'updated_at' => '2026-12-26', 'order' => 21, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">A. Rasional Matematika Wajib Kelas XI (Fase F)</h2>
<p class="pa-intro-note">Pembelajaran Matematika Wajib Kelas XI memperdalam pemodelan fungsi, penalaran geometri lingkaran, serta analisis hubungan dua variabel (statistika bivariat) secara kontekstual berbasis STEM dan Pembelajaran Mendalam.</p>
<h2 class="pa-sec">B. Capaian Pembelajaran (CP) Fase F &amp; Penjabaran Tujuan Pembelajaran (TP)</h2>
<table class="pa-table">
  <thead>
    <tr><th style="width:14%">Elemen</th><th style="width:34%">Capaian Pembelajaran (CP) Fase F</th><th style="width:9%">Kode TP</th><th style="width:29%">Rumusan Tujuan Pembelajaran (TP)</th><th style="width:14%">Lingkup Materi</th></tr>
  </thead>
  <tbody>
    <tr>
      <td><strong>Aljabar dan Fungsi</strong></td>
      <td>Peserta didik dapat menyatakan data dalam bentuk fungsi, menentukan komposisi fungsi dan fungsi invers, serta menerapkannya untuk memodelkan masalah kontekstual.</td>
      <td class="text-center"><strong>M.11.1</strong></td>
      <td>Menjelaskan syarat fungsi komposisi dan fungsi invers, menentukan rumus \((f\circ g)(x)\) serta \(f^{-1}(x)\), dan menerapkannya pada proses bertahap STEM (konversi suhu, produksi berjenjang).</td>
      <td>Komposisi Fungsi &amp; Fungsi Invers</td>
    </tr>
    <tr>
      <td><strong>Geometri</strong></td>
      <td>Peserta didik dapat menerapkan teorema tentang lingkaran, dan menentukan panjang busur dan luas juring lingkaran serta sifat garis singgung untuk menyelesaikan masalah.</td>
      <td class="text-center"><strong>M.11.2</strong></td>
      <td>Membuktikan dan menerapkan sifat sudut pusat, sudut keliling, segi empat tali busur, serta garis singgung lingkaran (termasuk persekutuan luar &amp; dalam) pada desain mekanik roda/katrol.</td>
      <td>Lingkaran, Tali Busur, &amp; Garis Singgung</td>
    </tr>
    <tr>
      <td><strong>Analisis Data dan Peluang</strong></td>
      <td>Peserta didik dapat melakukan proses penyelidikan statistika untuk data bivariat, menggambar diagram pencar, menentukan persamaan garis regresi linear, dan menginterpretasi korelasinya.</td>
      <td class="text-center"><strong>M.11.3</strong></td>
      <td>Menyajikan diagram pencar (<em>scatter plot</em>), menentukan garis regresi linear metode kuadrat terkecil, menghitung koefisien korelasi Pearson \(r\) &amp; determinasi \(r^2\), serta memprediksi data ilmiah.</td>
      <td>Statistika Bivariat (Regresi &amp; Korelasi)</td>
    </tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'atp-matematika-kelas-11-wajib',
        'track' => 'xi-wajib', 'kelas' => '11', 'fase' => 'Fase F', 'jalur' => 'Wajib',
        'type' => 'atp', 'semester' => 'Ganjil & Genap', 'jp' => '108 JP / Tahun',
        'title' => 'Alur Tujuan Pembelajaran (ATP) Matematika Wajib Kelas XI (Fase F) Berbasis STEM',
        'subtitle' => 'Distribusi 108 JP (Semester 1 & 2), 8 Dimensi Profil Lulusan, dan Konteks Integrasi STEM',
        'summary' => 'Alur Tujuan Pembelajaran (ATP) lengkap 1 tahun pelajaran (108 JP) untuk Matematika Wajib Kelas XI dengan pemetaan proyek STEM.',
        'updated_at' => '2026-12-26', 'order' => 22, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">Alur Tujuan Pembelajaran (ATP) — Matematika Wajib Kelas XI (108 JP)</h2>
<table class="pa-table">
  <thead><tr><th style="width:8%">Sem</th><th style="width:9%">Kode</th><th style="width:33%">Tujuan Pembelajaran (TP)</th><th style="width:7%">JP</th><th style="width:19%">Profil Lulusan</th><th style="width:24%">Konteks Integrasi STEM</th></tr></thead>
  <tbody>
    <tr><td class="text-center" rowspan="3"><strong>1<br>(Ganjil)</strong><br>54 JP</td><td class="text-center"><strong>M.11.1</strong></td><td>Menentukan domain/range, fungsi komposisi \((f\circ g)(x)\), dan fungsi invers \(f^{-1}(x)\) serta pemodelan berjenjang.</td><td class="text-center">24</td><td>Penalaran Kritis, Kemandirian</td><td><em>Tech/Eng:</em> kalibrasi sensor suhu (°C &rarr; °F &rarr; K) &amp; proses produksi dua tahap pabrik kertas.</td></tr>
    <tr><td class="text-center"><strong>M.11.2a</strong></td><td>Menerapkan sifat sudut pusat, sudut keliling, dan segi empat tali busur pada lingkaran.</td><td class="text-center">24</td><td>Penalaran Kritis, Kreativitas</td><td><em>Eng:</em> desain panggung/stadion (sudut pandang optimal) &amp; visualisasi GeoGebra.</td></tr>
    <tr><td class="text-center"><strong>STS/SAS</strong></td><td>Asesmen Sumatif Tengah &amp; Akhir Semester Ganjil serta Pengayaan/Remedial.</td><td class="text-center">6</td><td>Kemandirian, Jujur</td><td>Evaluasi literasi numerasi &amp; STEM.</td></tr>
    <tr><td class="text-center" rowspan="3"><strong>2<br>(Genap)</strong><br>54 JP</td><td class="text-center"><strong>M.11.2b</strong></td><td>Menentukan panjang garis singgung persekutuan luar/dalam dan panjang sabuk lilitan dua roda/katrol.</td><td class="text-center">21</td><td>Kolaborasi, Kreativitas</td><td><em>Engineering:</em> perhitungan panjang rantai sepeda &amp; sabuk mesin (<em>belt pulley</em>).</td></tr>
    <tr><td class="text-center"><strong>M.11.3</strong></td><td>Menganalisis data bivariat melalui diagram pencar, garis regresi linear, korelasi Pearson \(r\), dan \(r^2\).</td><td class="text-center">27</td><td>Penalaran Kritis, Komunikasi</td><td><em>Science/Tech:</em> prediksi konsumsi listrik / hubungan jam belajar vs nilai via Spreadsheet/Desmos.</td></tr>
    <tr><td class="text-center"><strong>STS/SAT</strong></td><td>Asesmen Sumatif Tengah &amp; Akhir Tahun serta Refleksi Capaian.</td><td class="text-center">6</td><td>Kemandirian, Jujur</td><td>Evaluasi komprehensif Kelas XI.</td></tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'prota-matematika-kelas-11-wajib',
        'track' => 'xi-wajib', 'kelas' => '11', 'fase' => 'Fase F', 'jalur' => 'Wajib',
        'type' => 'prota', 'semester' => 'Ganjil & Genap', 'jp' => '108 JP / Tahun',
        'title' => 'Program Tahunan (Prota) Matematika Wajib Kelas XI (Fase F)',
        'subtitle' => 'Alokasi Waktu Resmi 108 JP (36 Minggu Efektif × 3 JP/Minggu)',
        'summary' => 'Program Tahunan (Prota) Matematika Wajib Kelas XI siap cetak A4 dengan rincian JP per bab dan blok pengesahan.',
        'updated_at' => '2026-12-26', 'order' => 23, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">Program Tahunan (Prota) — Matematika Wajib Kelas XI</h2>
<table class="pa-table">
  <thead><tr><th style="width:12%">Semester</th><th style="width:11%">Kode TP</th><th style="width:51%">Unit Pembelajaran</th><th style="width:12%">Alokasi JP</th><th style="width:14%">Keterangan</th></tr></thead>
  <tbody>
    <tr><td class="text-center" rowspan="4"><strong>Ganjil</strong></td><td class="text-center">M.11.1</td><td>Bab 1: Komposisi Fungsi dan Fungsi Invers</td><td class="text-center">24 JP</td><td>8 Minggu</td></tr>
    <tr><td class="text-center">STS</td><td>Sumatif Tengah Semester Ganjil</td><td class="text-center">3 JP</td><td>Pekan ke-9</td></tr>
    <tr><td class="text-center">M.11.2a</td><td>Bab 2A: Lingkaran (Sudut Pusat, Keliling, Tali Busur)</td><td class="text-center">24 JP</td><td>8 Minggu</td></tr>
    <tr><td class="text-center">SAS</td><td>Sumatif Akhir Semester Ganjil</td><td class="text-center">3 JP</td><td>Pekan ke-18</td></tr>
    <tr class="pa-row-total"><td colspan="3" class="text-end"><strong>Subtotal Semester Ganjil</strong></td><td class="text-center"><strong>54 JP</strong></td><td><strong>18 Minggu</strong></td></tr>
    <tr><td class="text-center" rowspan="4"><strong>Genap</strong></td><td class="text-center">M.11.2b</td><td>Bab 2B: Garis Singgung Lingkaran &amp; Sabuk Lilitan</td><td class="text-center">21 JP</td><td>7 Minggu</td></tr>
    <tr><td class="text-center">STS</td><td>Sumatif Tengah Semester Genap</td><td class="text-center">3 JP</td><td>Pekan ke-8</td></tr>
    <tr><td class="text-center">M.11.3</td><td>Bab 3: Statistika Bivariat (Diagram Pencar, Regresi &amp; Korelasi)</td><td class="text-center">27 JP</td><td>9 Minggu</td></tr>
    <tr><td class="text-center">SAT</td><td>Sumatif Akhir Tahun</td><td class="text-center">3 JP</td><td>Pekan ke-18</td></tr>
    <tr class="pa-row-total"><td colspan="3" class="text-end"><strong>Subtotal Semester Genap</strong></td><td class="text-center"><strong>54 JP</strong></td><td><strong>18 Minggu</strong></td></tr>
    <tr class="pa-row-grand"><td colspan="3" class="text-end"><strong>TOTAL ALOKASI 1 TAHUN PELAJARAN</strong></td><td class="text-center"><strong>108 JP</strong></td><td><strong>36 Minggu</strong></td></tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'promes-matematika-kelas-11-wajib',
        'track' => 'xi-wajib', 'kelas' => '11', 'fase' => 'Fase F', 'jalur' => 'Wajib',
        'type' => 'promes', 'semester' => 'Ganjil & Genap', 'jp' => '54 JP + 54 JP',
        'title' => 'Program Semester (Promes) Ganjil & Genap Matematika Wajib Kelas XI',
        'subtitle' => 'Matriks Distribusi Minggu Efektif Juli–Desember & Januari–Juni',
        'summary' => 'Program Semester (Promes) Matematika Wajib Kelas XI berbentuk matriks mingguan siap pakai untuk administrasi guru.',
        'updated_at' => '2026-12-26', 'order' => 24, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">A. Program Semester Ganjil (54 JP)</h2>
<table class="pa-table pa-table-compact">
  <thead>
    <tr><th rowspan="2" style="width:10%">Kode</th><th rowspan="2" style="width:38%">Pokok Bahasan</th><th rowspan="2" style="width:7%">JP</th><th colspan="3">Jul</th><th colspan="4">Agu</th><th colspan="4">Sep</th><th colspan="4">Okt</th><th colspan="4">Nov</th><th colspan="2">Des</th></tr>
    <tr><th>3</th><th>4</th><th>5</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th></tr>
  </thead>
  <tbody class="text-center">
    <tr><td><strong>M.11.1</strong></td><td class="text-start">Komposisi Fungsi &amp; Fungsi Invers</td><td>24</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>STS</strong></td><td class="text-start">Sumatif Tengah Semester Ganjil</td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>M.11.2a</strong></td><td class="text-start">Lingkaran, Sudut &amp; Tali Busur</td><td>24</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>SAS</strong></td><td class="text-start">Sumatif Akhir Semester Ganjil</td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>3</td><td>C</td></tr>
  </tbody>
</table>
<h2 class="pa-sec">B. Program Semester Genap (54 JP)</h2>
<table class="pa-table pa-table-compact">
  <thead>
    <tr><th rowspan="2" style="width:10%">Kode</th><th rowspan="2" style="width:38%">Pokok Bahasan</th><th rowspan="2" style="width:7%">JP</th><th colspan="4">Jan</th><th colspan="4">Feb</th><th colspan="3">Mar</th><th colspan="3">Apr</th><th colspan="4">Mei</th><th colspan="2">Jun</th></tr>
    <tr><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th></tr>
  </thead>
  <tbody class="text-center">
    <tr><td><strong>M.11.2b</strong></td><td class="text-start">Garis Singgung Lingkaran &amp; Sabuk Roda</td><td>21</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>STS</strong></td><td class="text-start">Sumatif Tengah Semester Genap</td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>M.11.3</strong></td><td class="text-start">Statistika Bivariat (Regresi &amp; Korelasi)</td><td>27</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td></td><td></td><td></td></tr>
    <tr><td><strong>SAT</strong></td><td class="text-start">Sumatif Akhir Tahun</td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>3</td><td>C</td></tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'kktp-matematika-kelas-11-wajib',
        'track' => 'xi-wajib', 'kelas' => '11', 'fase' => 'Fase F', 'jalur' => 'Wajib',
        'type' => 'kktp', 'semester' => 'Ganjil & Genap', 'jp' => '3 TP Utama Fase F',
        'title' => 'KKTP (Kriteria Ketercapaian Tujuan Pembelajaran) Matematika Wajib Kelas XI',
        'subtitle' => 'Rubrik 4 Interval Nilai per Tujuan Pembelajaran (Tuntas ≥ 75)',
        'summary' => 'Dokumen KKTP Matematika Wajib Kelas XI lengkap dengan deskripsi rubrik ketercapaian untuk Komposisi & Invers, Lingkaran, dan Statistika Bivariat.',
        'updated_at' => '2026-12-26', 'order' => 25, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">Rubrik KKTP Matematika Wajib Kelas XI (Tuntas ≥ 75)</h2>
<table class="pa-table">
  <thead><tr><th style="width:10%">Kode</th><th style="width:22%">Perlu Bimbingan (0–55)</th><th style="width:23%">Cukup (56–74)</th><th style="width:23%">Baik / Tuntas (75–87)</th><th style="width:22%">Sangat Baik (88–100)</th></tr></thead>
  <tbody>
    <tr><td class="text-center"><strong>M.11.1</strong></td><td>Belum memahami relasi fungsi dan substitusi aljabar sederhana.</td><td>Mampu menghitung \((f\circ g)(x)\) linear, belum tepat pada fungsi invers pecahan.</td><td>Mampu menentukan komposisi, invers, dan sifat \((f\circ g)^{-1}=g^{-1}\circ f^{-1}\).</td><td>Mampu memodelkan proses bertahap STEM &amp; menganalisis syarat eksistensi invers.</td></tr>
    <tr><td class="text-center"><strong>M.11.2</strong></td><td>Belum mengenali unsur jari-jari, tali busur, dan sudut pusat.</td><td>Mampu menerapkan teorema sudut dasar, belum tepat pada garis singgung persekutuan.</td><td>Mampu menghitung sudut keliling, tali busur, serta garis singgung luar &amp; dalam.</td><td>Mampu merancang perhitungan panjang sabuk katrol/roda dalam rekayasa mekanik.</td></tr>
    <tr><td class="text-center"><strong>M.11.3</strong></td><td>Belum mampu memplot titik pada diagram pencar.</td><td>Mampu menggambar diagram pencar namun keliru menghitung gradien regresi/\(r\).</td><td>Mampu menentukan persamaan garis regresi linear, \(r\), \(r^2\), dan prediksinya.</td><td>Mampu menginterpretasi data ilmiah bivariat secara kritis termasuk korelasi vs kausalitas.</td></tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'rpp-stem-matematika-kelas-11-komposisi-invers',
        'track' => 'xi-wajib', 'kelas' => '11', 'fase' => 'Fase F', 'jalur' => 'Wajib',
        'type' => 'rpp-stem', 'semester' => 'Ganjil', 'jp' => '24 JP (8 Pertemuan)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 1: Komposisi & Fungsi Invers (Kelas XI Wajib)',
        'subtitle' => '5+ Halaman A4 Lengkap: Identitas, STEM Kalibrasi Sensor & Produksi, Skenario Deep Learning, Materi, LKPD, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5+ halaman A4 standar supervisi Bab 1 Komposisi Fungsi & Fungsi Invers berbasis PBL–STEM kalibrasi sensor suhu dan alur produksi berjenjang.',
        'updated_at' => '2026-12-26', 'order' => 26, 'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Wajib', 'fase' => 'Fase F', 'kelas' => 'XI', 'semester' => 'Ganjil',
            'bab' => 'Bab 1: Komposisi Fungsi dan Fungsi Invers', 'jp' => '24 JP (8 Pertemuan × 3 JP)',
            'kompetensi_awal' => 'Konsep fungsi, domain, kodomain, range, dan manipulasi persamaan aljabar (Fase E).',
            'kode_tp' => 'M.11.1',
            'cp' => 'Peserta didik dapat menyatakan data dalam bentuk fungsi, menentukan komposisi fungsi dan fungsi invers, serta menerapkannya untuk memodelkan masalah kontekstual.',
            'tp' => 'Peserta didik mampu menentukan syarat & rumus fungsi komposisi \((f\circ g)(x)\), menemukan fungsi invers \(f^{-1}(x)\), membuktikan sifat \((f\circ g)^{-1}=g^{-1}\circ f^{-1}\), serta memodelkan proses berjenjang STEM.',
            'iktp' => [
                'Menentukan domain dan range dari fungsi linear, kuadrat, rasional, dan akar.',
                'Menentukan \((f\circ g)(x)\) dan \((g\circ f)(x)\) serta menunjukkan bahwa komposisi tidak komutatif.',
                'Menentukan invers fungsi linear & rasional \(f(x)=\frac{ax+b}{cx+d}\) dan menggunakannya pada kalibrasi sensor.',
            ],
            'pemahaman_bermakna' => 'Komposisi fungsi memodelkan rangkaian proses berantai (seperti mesin produksi bertahap atau konversi satuan), sedangkan fungsi invers membalikkan proses tersebut untuk menemukan input awal dari output yang terukur.',
            'pertanyaan_pemantik' => [
                'Jika sebuah sensor suhu digital mengeluarkan tegangan listrik \(V\) dari suhu Celsius \(C\), lalu layar menampilkan Fahrenheit \(F\), bagaimana menuliskan rumus langsung dari \(C\) ke \(F\) dan membaliknya?',
                'Mengapa urutan memakai kaus kaki lalu sepatu tidak sama hasilnya dengan memakai sepatu lalu kaus kaki? Apa kaitannya dengan sifat \((f\circ g)^{-1} = g^{-1}\circ f^{-1}\)?',
            ],
            'stem' => [
                'S' => 'Konversi skala suhu termodinamika (°C &rarr; °F &rarr; Kelvin) dan reaksi pengolahan bahan baku dua tahap.',
                'T' => 'Memvisualisasikan simetri grafik \(f(x)\) dan \(f^{-1}(x)\) terhadap garis \(y = x\) di <strong>Desmos / GeoGebra</strong>.',
                'E' => 'Kalibrasi terbalik (<em>inverse calibration</em>) pada sensor elektronik untuk memperoleh besaran fisis asli dari pembacaan layar.',
                'M' => '\((f\circ g)(x) = f(g(x))\), \(f(x)=\dfrac{ax+b}{cx+d} \Rightarrow f^{-1}(x)=\dfrac{-dx+b}{cx-a}\), dan \((f\circ g)^{-1} = g^{-1}\circ f^{-1}\).',
            ],
            'pendahuluan' => 'Guru memantik kelas dengan analogi mesin produksi pabrik kertas (kayu &rarr; pulp &rarr; kertas) dan konversi suhu, menyampaikan tujuan belajar, serta mengecek pemahaman fungsi dasar.',
            'memahami' => 'Siswa mengeksplorasi diagram panah dua tahap untuk menemukan syarat komposisi (\(R_g \cap D_f \neq \emptyset\)) serta memplot \(f(x)\) dan \(f^{-1}(x)\) di Desmos untuk melihat pencerminan terhadap \(y=x\).',
            'mengaplikasi' => 'Kelompok mengerjakan <strong>LKPD STEM Kalibrasi Sensor & Produksi Kertas</strong>: menyusun fungsi komposisi dua tahap dan menentukan fungsi invers untuk mencari bahan baku awal yang dibutuhkan.',
            'merefleksi' => 'Kelompok mempresentasikan verifikasi \((f\circ f^{-1})(x) = x\); guru menegaskan alasan mengapa hanya fungsi bijektif yang memiliki fungsi invers.',
            'penutup' => 'Siswa merangkum rumus komposisi & invers, mengerjakan <em>Exit Ticket</em>, dan refleksi.',
            'materi_html' => '<div class="pa-box"><strong>Inti Komposisi &amp; Invers:</strong><br>&bull; \((f\circ g)(x) = f(g(x))\) (umumnya tidak komutatif: \(f\circ g \neq g\circ f\)).<br>&bull; Invers fungsi rasional: \(f(x)=\dfrac{ax+b}{cx+d} \implies f^{-1}(x)=\dfrac{-dx+b}{cx-a}\) (\(x \neq \frac{a}{c}\)).<br>&bull; Sifat penting: \((f\circ f^{-1})(x) = x\) dan \((f\circ g)^{-1}(x) = (g^{-1}\circ f^{-1})(x)\).</div>',
            'contoh_html' => '<strong>Contoh STEM:</strong> Mesin I mengubah \(x\) ton kayu menjadi \(m = f(x) = 0{,}8x - 1\) ton pulp; Mesin II mengubah pulp menjadi \(g(m) = 2m + 3\) ton kertas. Berapa kertas dari \(10\) ton kayu?<br><strong>Penyelesaian:</strong> \((g\circ f)(x) = 2(0{,}8x - 1) + 3 = 1{,}6x + 1\). Untuk \(x=10\), dihasilkan \(1{,}6(10)+1 = 17\) ton kertas.',
            'lkpd_judul' => 'Pemodelan Proses Produksi Berjenjang & Kalibrasi Terbalik',
            'lkpd_tujuan' => 'Menyusun fungsi komposisi dua tahap dan menggunakan fungsi invers untuk menentukan input awal dari target output.',
            'lkpd_konteks' => 'Sebuah sensor suhu membaca suhu Celsius \(C\) dan mengubahnya ke Fahrenheit melalui \(F(C) = \frac{9}{5}C + 32\), lalu sistem mengirim sinyal \(S(F) = 2F - 10\).',
            'lkpd_tugas' => [
                'Tentukan rumus fungsi komposisi \((S\circ F)(C)\) yang menyatakan sinyal langsung dari suhu Celsius!',
                'Tentukan fungsi invers \((S\circ F)^{-1}(S)\) untuk menghitung kembali suhu Celsius jika layar menampilkan sinyal \(S = 144\).',
                'Plot \(F(C)\) dan \(F^{-1}(F)\) di Desmos, lalu jelaskan sifat geometris kedua grafik tersebut terhadap garis \(y = x\)!',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Diketahui \(f(x)=2x+3\) dan \(g(x)=x^2-1\). Tentukan \((f\circ g)(2)\). <em>(Kunci: \(9\))</em></li><li>Tentukan invers dari \(f(x)=\dfrac{3x-1}{x+2}\). <em>(Kunci: \(f^{-1}(x)=\dfrac{-2x-1}{x-3}\))</em></li></ol>',
            'glosarium' => [
                'Komposisi Fungsi' => 'Penggabungan dua fungsi secara berurutan di mana keluaran fungsi pertama menjadi masukan fungsi kedua.',
                'Fungsi Bijektif' => 'Fungsi yang bersifat satu-satu (injektif) sekaligus pada (surjektif) sehingga memiliki invers berupa fungsi.',
            ],
        ]),
    ],

    [
        'slug' => 'rpp-stem-matematika-kelas-11-lingkaran',
        'track' => 'xi-wajib', 'kelas' => '11', 'fase' => 'Fase F', 'jalur' => 'Wajib',
        'type' => 'rpp-stem', 'semester' => 'Ganjil & Genap', 'jp' => '45 JP (Bab 2A & 2B)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 2: Lingkaran & Garis Singgung (Kelas XI Wajib)',
        'subtitle' => '5+ Halaman A4 Lengkap: Identitas, STEM Roda & Sabuk Katrol, Skenario Deep Learning, Materi, LKPD, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5+ halaman A4 standar supervisi Bab 2 Lingkaran, Sudut Pusat/Keliling, dan Garis Singgung Persekutuan dengan aplikasi rekayasa mekanik sabuk katrol.',
        'updated_at' => '2026-12-26', 'order' => 27, 'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Wajib', 'fase' => 'Fase F', 'kelas' => 'XI', 'semester' => 'Ganjil & Genap',
            'bab' => 'Bab 2: Lingkaran, Tali Busur, dan Garis Singgung', 'jp' => '45 JP (15 Pertemuan × 3 JP)',
            'model' => '<em>Project Based Learning</em> (PjBL) Terintegrasi <strong>STEM</strong>',
            'kompetensi_awal' => 'Teorema Pythagoras, kesebangunan segitiga, dan keliling/luas lingkaran.',
            'kode_tp' => 'M.11.2',
            'cp' => 'Peserta didik dapat menerapkan teorema tentang lingkaran, menentukan panjang busur dan luas juring serta sifat garis singgung untuk menyelesaikan masalah.',
            'tp' => 'Peserta didik mampu membuktikan hubungan sudut pusat & sudut keliling, segi empat tali busur, serta menghitung panjang garis singgung persekutuan luar/dalam dan sabuk lilitan katrol.',
            'iktp' => [
                'Menerapkan sifat sudut pusat \(= 2 \times\) sudut keliling dan sudut keliling menghadap diameter \(= 90^\circ\).',
                'Menggunakan sifat jumlah sudut berhadapan segi empat tali busur \(= 180^\circ\).',
                'Menghitung panjang garis singgung persekutuan luar \(l = \sqrt{p^2-(R-r)^2}\) dan dalam \(d = \sqrt{p^2-(R+r)^2}\).',
            ],
            'pemahaman_bermakna' => 'Geometri lingkaran dan garis singgung menjadi fondasi perancangan sistem transmisi gerak (rantai sepeda, sabuk mesin industri, hingga lintasan satelit).',
            'pertanyaan_pemantik' => [
                'Mengapa garis singgung lingkaran selalu tegak lurus terhadap jari-jari di titik singgungnya?',
                'Bagaimana teknisi menghitung panjang rantai sepeda atau sabuk penghubung dua katrol berbeda ukuran sebelum memotong bahannya?',
            ],
            'stem' => [
                'S' => 'Arah kecepatan tangensial benda yang bergerak melingkar (selalu menyinggung lintasan lingkaran).',
                'T' => 'Eksplorasi dinamis teorema lingkaran & garis singgung menggunakan <strong>GeoGebra Geometry</strong>.',
                'E' => 'Menghitung panjang sabuk mesin (<em>belt pulley</em>) dan desain jarak aman dua roda gigi/katrol.',
                'M' => '\(\angle\text{pusat}=2\angle\text{keliling}\), \(l=\sqrt{p^2-(R-r)^2}\), \(d=\sqrt{p^2-(R+r)^2}\), dan panjang busur \(\frac{\theta}{360^\circ}\cdot 2\pi r\).',
            ],
            'pendahuluan' => 'Guru menunjukkan gambar sistem katrol mesin dan rantai sepeda, mengajukan pertanyaan pemantik tentang panjang sabuk, dan menyampaikan tujuan pembelajaran.',
            'memahami' => 'Siswa mengeksplorasi applet GeoGebra untuk menemukan sendiri hubungan sudut pusat-keliling, segi empat tali busur, dan tegak lurusnya jari-jari terhadap garis singgung.',
            'mengaplikasi' => 'Kelompok mengerjakan <strong>LKPD STEM Desain Sabuk Katrol</strong>: menghitung jarak pusat, panjang garis singgung persekutuan luar, dan total panjang sabuk penghubung dua katrol.',
            'merefleksi' => 'Kelompok mempresentasikan rancangan sketsa katrol dan hasil perhitungannya; guru menguatkan hubungan segitiga siku-siku bantu pada garis singgung.',
            'penutup' => 'Siswa menyimpulkan teorema inti lingkaran, mengerjakan <em>Exit Ticket</em>, dan refleksi.',
            'materi_html' => '<div class="pa-box"><strong>Teorema Utama Lingkaran:</strong><br>&bull; Sudut pusat \(= 2 \times\) sudut keliling pada busur sama; sudut keliling menghadap diameter \(= 90^\circ\).<br>&bull; Garis singgung persekutuan luar: \(l = \sqrt{p^2 - (R - r)^2}\)<br>&bull; Garis singgung persekutuan dalam: \(d = \sqrt{p^2 - (R + r)^2}\)</div>',
            'contoh_html' => '<strong>Contoh STEM:</strong> Dua katrol berjari-jari \(R = 11\text{ cm}\) dan \(r = 3\text{ cm}\) memiliki jarak pusat \(p = 17\text{ cm}\). Hitung panjang garis singgung persekutuan luarnya!<br><strong>Penyelesaian:</strong> \(l = \sqrt{17^2 - (11-3)^2} = \sqrt{289 - 64} = \sqrt{225} = 15\text{ cm}\).',
            'lkpd_judul' => 'Perhitungan Panjang Garis Singgung & Sabuk Penggerak Dua Katrol',
            'lkpd_tujuan' => 'Menerapkan rumus garis singgung persekutuan luar dan dalam pada desain sistem transmisi dua katrol.',
            'lkpd_konteks' => 'Bengkel teknik membutuhkan sabuk karet yang menghubungkan katrol motor berjari-jari \(R = 13\text{ cm}\) dengan katrol kipas berjari-jari \(r = 5\text{ cm}\) yang berjarak pusat \(p = 17\text{ cm}\).',
            'lkpd_tugas' => [
                'Gambar sketsa kedua katrol lengkap dengan jari-jari, garis pusat \(p\), dan dua garis singgung persekutuan luarnya.',
                'Hitung panjang satu segmen garis singgung persekutuan luar \(l\).',
                'Jika konfigurasi diubah menjadi sabuk silang (garis singgung dalam) dengan jarak pusat \(p = 30\text{ cm}\), hitung panjang garis singgung dalamnya!',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Jika sudut pusat \(\angle AOB = 84^\circ\), berapa sudut keliling \(\angle ACB\) pada busur yang sama? <em>(Kunci: \(42^\circ\))</em></li><li>Hitung GSPL jika \(p=25\text{ cm}, R=10\text{ cm}, r=3\text{ cm}\). <em>(Kunci: \(24\text{ cm}\))</em></li></ol>',
            'glosarium' => [
                'Garis Singgung' => 'Garis yang memotong lingkaran tepat di satu titik dan tegak lurus terhadap jari-jari di titik tersebut.',
                'Tali Busur' => 'Ruas garis yang menghubungkan dua titik pada keliling lingkaran.',
            ],
        ]),
    ],

    [
        'slug' => 'rpp-stem-matematika-kelas-11-statistika-bivariat',
        'track' => 'xi-wajib', 'kelas' => '11', 'fase' => 'Fase F', 'jalur' => 'Wajib',
        'type' => 'rpp-stem', 'semester' => 'Genap', 'jp' => '27 JP (9 Pertemuan)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 3: Statistika Bivariat, Regresi & Korelasi (Kelas XI Wajib)',
        'subtitle' => '5+ Halaman A4 Lengkap: Identitas, STEM Data Science & Regresi, Skenario Deep Learning, Materi, LKPD, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5+ halaman A4 standar supervisi Bab 3 Statistika Bivariat (Diagram Pencar, Regresi Linear, Korelasi Pearson & Determinasi) berbasis Data Science STEM.',
        'updated_at' => '2026-12-26', 'order' => 28, 'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Wajib', 'fase' => 'Fase F', 'kelas' => 'XI', 'semester' => 'Genap',
            'bab' => 'Bab 3: Statistika Bivariat (Diagram Pencar, Regresi Linear & Korelasi)', 'jp' => '27 JP (9 Pertemuan × 3 JP)',
            'model' => '<em>Inquiry / Data-Driven PBL</em> Terintegrasi <strong>STEM</strong>',
            'kompetensi_awal' => 'Persamaan garis lurus, rata-rata, dan simpangan baku (Fase E).',
            'kode_tp' => 'M.11.3',
            'cp' => 'Peserta didik dapat melakukan penyelidikan statistika untuk data bivariat, menggambar diagram pencar, menentukan persamaan garis regresi linear, dan menginterpretasi korelasinya.',
            'tp' => 'Peserta didik mampu menyajikan diagram pencar, menentukan persamaan garis regresi linear \(\hat{y}=a+bx\), menghitung koefisien korelasi \(r\) dan determinasi \(r^2\), serta melakukan prediksi berbasis data.',
            'iktp' => [
                'Mengidentifikasi variabel independen (\(x\)) & dependen (\(y\)) dan membaca tren arah diagram pencar.',
                'Menentukan gradien \(b\) dan intersep \(a\) garis regresi linear metode kuadrat terkecil.',
                'Menghitung dan menafsirkan kekuatan korelasi Pearson \(r\) serta koefisien determinasi \(r^2\).',
            ],
            'pemahaman_bermakna' => 'Regresi linear dan korelasi adalah pintu gerbang <em>Data Science</em> dan <em>Machine Learning</em> modern untuk memprediksi tren ilmiah, ekonomi, dan lingkungan secara terukur.',
            'pertanyaan_pemantik' => [
                'Apakah semakin tinggi suhu udara selalu menyebabkan penjualan es meningkat? Bagaimana membuktikan kekuatan hubungan tersebut secara matematis?',
                'Mengapa korelasi yang kuat antara dua variabel belum tentu berarti yang satu menyebabkan yang lain (<em>correlation ≠ causation</em>)?',
            ],
            'stem' => [
                'S' => 'Hubungan suhu lingkungan terhadap laju penguapan / konsumsi listrik harian sekolah.',
                'T' => 'Membuat <em>scatter plot</em>, <em>trendline</em> regresi, dan nilai \(R^2\) otomatis di <strong>Google Sheets / Desmos</strong>.',
                'E' => 'Membuat model prediksi kebutuhan daya/energi berdasarkan data historis untuk efisiensi.',
                'M' => '\(\hat{y}=a+bx\), \(b=\dfrac{SS_{xy}}{SS_{xx}}\), \(a=\bar{y}-b\bar{x}\), \(r=\dfrac{SS_{xy}}{\sqrt{SS_{xx}\cdot SS_{yy}}}\), dan \(r^2\).',
            ],
            'pendahuluan' => 'Guru menampilkan grafik suhu vs konsumsi es krim & data jam belajar vs nilai, memantik diskusi arah korelasi positif/negatif, dan menyampaikan tujuan belajar.',
            'memahami' => 'Siswa mengeksplorasi diagram pencar untuk membedakan tren linear positif, negatif, dan tidak berkorelasi, serta memahami konsep residu pada garis <em>best fit</em>.',
            'mengaplikasi' => 'Kelompok mengolah dataset nyata pada <strong>LKPD STEM Data Science</strong> secara manual (5–6 titik data) dan memvalidasi garis regresi + \(R^2\) menggunakan Spreadsheet/Desmos.',
            'merefleksi' => 'Kelompok mempresentasikan model prediksi dan batas kewajaran ekstrapolasi; guru menguatkan perbedaan korelasi dan sebab-akibat.',
            'penutup' => 'Siswa merangkum langkah regresi & korelasi, mengerjakan <em>Exit Ticket</em>, dan refleksi.',
            'materi_html' => '<div class="pa-box"><strong>Rumus Regresi Linear &amp; Korelasi Pearson:</strong><br>\(SS_{xx} = \sum(x-\bar{x})^2\), \(SS_{yy} = \sum(y-\bar{y})^2\), \(SS_{xy} = \sum(x-\bar{x})(y-\bar{y})\)<br>&bull; Persamaan regresi: \(\hat{y} = a + bx\) dengan \(b = \dfrac{SS_{xy}}{SS_{xx}}\) dan \(a = \bar{y} - b\bar{x}\)<br>&bull; Korelasi: \(r = \dfrac{SS_{xy}}{\sqrt{SS_{xx}\cdot SS_{yy}}}\) (\(-1 \le r \le 1\)) &nbsp;|&nbsp; Determinasi: \(r^2 \times 100\%\)</div>',
            'contoh_html' => '<strong>Contoh:</strong> Jika garis regresi konsumsi listrik adalah \(\hat{y} = 10 + 2{,}5x\) (\(x\)=suhu °C, \(\hat{y}\)=kWh) dengan \(r = 0{,}9\), maka pada \(x=30^\circ\text{C}\) diprediksi \(\hat{y} = 85\text{ kWh}\) dan \(r^2 = 81\%\) variasi listrik dijelaskan oleh suhu.',
            'lkpd_judul' => 'Mini Proyek Data Science — Prediksi Tren dengan Regresi Linear',
            'lkpd_tujuan' => 'Menyusun diagram pencar, menghitung persamaan garis regresi linear, dan menafsirkan nilai \(r\) serta \(r^2\).',
            'lkpd_konteks' => 'Data pengamatan waktu belajar \(x\) (jam/hari) vs skor kuis \(y\): \((1, 60), (2, 65), (3, 75), (4, 80), (5, 90)\).',
            'lkpd_tugas' => [
                'Gambar diagram pencar dari 5 pasangan data tersebut dan jelaskan arah trennya.',
                'Hitung \(\bar{x}, \bar{y}, SS_{xx}, SS_{xy}\), lalu tentukan persamaan garis regresi \(\hat{y} = a + bx\).',
                'Prediksi skor kuis jika siswa belajar \(3{,}5\) jam/hari, dan cek koefisien determinasi \(r^2\) menggunakan Spreadsheet/Desmos!',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Jika \(r = -0{,}85\), apa arti tanda negatif dan berapa koefisien determinasinya? <em>(Kunci: hubungan negatif kuat; \(r^2 = 72{,}25\%\))</em></li></ol>',
            'glosarium' => [
                'Diagram Pencar' => 'Grafik titik-titik \((x,y)\) untuk melihat pola hubungan dua variabel kuantitatif.',
                'Koefisien Determinasi (\(r^2\))' => 'Persentase variasi variabel \(y\) yang dapat dijelaskan oleh variabel \(x\) melalui garis regresi.',
            ],
        ]),
    ],

    [
        'slug' => 'asesmen-sumatif-kelas-11-wajib',
        'track' => 'xi-wajib', 'kelas' => '11', 'fase' => 'Fase F', 'jalur' => 'Wajib',
        'type' => 'asesmen', 'semester' => 'Ganjil & Genap', 'jp' => 'Sumatif + Kisi-Kisi & Kunci',
        'title' => 'Paket Asesmen Sumatif + Kisi-Kisi, Kunci & Rubrik — Matematika Wajib Kelas XI',
        'subtitle' => 'Cakupan Komposisi & Invers, Lingkaran & Garis Singgung, dan Statistika Bivariat (5 PG + 3 Uraian STEM)',
        'summary' => 'Naskah ulangan komprehensif Kelas XI Wajib lengkap dengan Kisi-Kisi C1–C6, Kunci Jawaban terverifikasi, dan Pedoman Penskoran.',
        'updated_at' => '2026-12-26', 'order' => 29, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">A. Naskah Asesmen Sumatif (Matematika Wajib Kelas XI / Fase F)</h2>
<p><strong>Nama:</strong> .................................................... &nbsp; <strong>Kelas:</strong> XI-..... &nbsp; <strong>Waktu:</strong> 90 Menit &nbsp; <strong>Nilai:</strong> [ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ]</p>
<ol class="pa-q-list">
  <li>Diketahui \(f(x) = 3x - 2\) dan \(g(x) = x + 4\). Rumus fungsi komposisi \((f\circ g)(x)\) adalah ....<br>
    A. \(3x + 2\) &nbsp;&nbsp; B. \(3x + 6\) &nbsp;&nbsp; C. \(3x + 10\) &nbsp;&nbsp; D. \(3x + 12\) &nbsp;&nbsp; E. \(3x - 10\)</li>
  <li>Fungsi invers dari \(f(x) = \dfrac{2x + 1}{x - 3}\) untuk \(x \neq 3\) adalah ....<br>
    A. \(\dfrac{3x+1}{x-2}\) &nbsp;&nbsp; B. \(\dfrac{3x-1}{x-2}\) &nbsp;&nbsp; C. \(\dfrac{-3x+1}{x-2}\) &nbsp;&nbsp; D. \(\dfrac{3x+1}{x+2}\) &nbsp;&nbsp; E. \(\dfrac{2x-1}{x+3}\)</li>
  <li>Pada lingkaran berpusat di \(O\), sudut pusat \(\angle AOB = 110^\circ\). Besar sudut keliling \(\angle ACB\) yang menghadap busur \(AB\) yang sama adalah ....<br>
    A. \(45^\circ\) &nbsp;&nbsp; B. \(55^\circ\) &nbsp;&nbsp; C. \(65^\circ\) &nbsp;&nbsp; D. \(70^\circ\) &nbsp;&nbsp; E. \(220^\circ\)</li>
  <li>Dua lingkaran berjari-jari \(10\text{ cm}\) dan \(4\text{ cm}\) memiliki jarak pusat \(10\text{ cm}\). Panjang garis singgung persekutuan luarnya adalah ....<br>
    A. \(6\text{ cm}\) &nbsp;&nbsp; B. \(7\text{ cm}\) &nbsp;&nbsp; C. \(8\text{ cm}\) &nbsp;&nbsp; D. \(9\text{ cm}\) &nbsp;&nbsp; E. \(12\text{ cm}\)</li>
  <li>Jika koefisien korelasi Pearson \(r = 0{,}8\), maka persentase variasi \(y\) yang dijelaskan oleh \(x\) (koefisien determinasi \(r^2\)) adalah ....<br>
    A. \(16\%\) &nbsp;&nbsp; B. \(40\%\) &nbsp;&nbsp; C. \(64\%\) &nbsp;&nbsp; D. \(80\%\) &nbsp;&nbsp; E. \(84\%\)</li>
  <li><strong>(Uraian — Skor 15)</strong> Diketahui \(f(x) = 2x - 5\) dan \((g\circ f)(x) = 6x - 11\). Tentukan rumus \(g(x)\) dan nilai \(g^{-1}(13)\)!</li>
  <li><strong>(Uraian STEM — Skor 15)</strong> Dua katrol berjari-jari \(R = 9\text{ cm}\) dan \(r = 3\text{ cm}\) dipasang dengan jarak pusat \(p = 15\text{ cm}\). Hitung panjang garis singgung persekutuan dalamnya!</li>
  <li><strong>(Uraian STEM — Skor 20)</strong> Diberikan data \((1, 4), (2, 6), (3, 8), (4, 10), (5, 12)\). Tentukan persamaan garis regresi linear \(\hat{y} = a + bx\) dan prediksi nilai \(\hat{y}\) saat \(x = 7\)!</li>
</ol>
<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN KHUSUS GURU: KISI-KISI, KUNCI &amp; RUBRIK PENSKORAN</h2>
<p><strong>Kunci PG (Skor 10/soal):</strong> <strong>1. C</strong> (\(3(x+4)-2=3x+10\)) &nbsp;|&nbsp; <strong>2. A</strong> (\(\frac{3x+1}{x-2}\)) &nbsp;|&nbsp; <strong>3. B</strong> (\(55^\circ\)) &nbsp;|&nbsp; <strong>4. C</strong> (\(\sqrt{10^2-6^2}=8\text{ cm}\)) &nbsp;|&nbsp; <strong>5. C</strong> (\(0{,}8^2=64\%\)).</p>
<p><strong>Pedoman Uraian:</strong></p>
<ul>
  <li><strong>No. 6 (15 poin):</strong> \(g(2x-5) = 3(2x-5)+4 \Rightarrow g(x) = 3x+4\) [8]; \(g^{-1}(x)=\frac{x-4}{3} \Rightarrow g^{-1}(13) = 3\) [7].</li>
  <li><strong>No. 7 (15 poin):</strong> \(d = \sqrt{p^2 - (R+r)^2} = \sqrt{15^2 - 12^2} = \sqrt{225 - 144} = \sqrt{81} = 9\text{ cm}\).</li>
  <li><strong>No. 8 (20 poin):</strong> \(\bar{x}=3, \bar{y}=8\), \(SS_{xx}=10\), \(SS_{xy}=20 \Rightarrow b=2, a=8-6=2 \Rightarrow \hat{y}=2+2x\) [14]; saat \(x=7 \Rightarrow \hat{y}=16\) [6].</li>
</ul>
HTML
    ],
];
