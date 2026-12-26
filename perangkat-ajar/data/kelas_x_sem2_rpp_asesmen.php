<?php
/**
 * perangkat-ajar/data/kelas_x_sem2_rpp_asesmen.php
 * Fase 2: RPP/Modul Ajar Deep Learning & STEM + Paket Asesmen (Kisi-Kisi, Kunci & Rubrik)
 * Kelas X (Fase E — Matematika Wajib) Semester Genap:
 *   Bab 5 (SPLTV), Bab 6 (SPtLDV), Bab 7 (Fungsi Kuadrat), Bab 8 (Statistika), Bab 9 (Peluang).
 */

declare(strict_types=1);

return [
    // ==================== BAB 5: SPLTV ====================
    [
        'slug' => 'rpp-stem-matematika-kelas-10-spltv',
        'track' => 'x-wajib',
        'kelas' => '10',
        'fase' => 'Fase E',
        'jalur' => 'Wajib',
        'type' => 'rpp-stem',
        'semester' => 'Genap',
        'jp' => '9 JP (3 Pertemuan)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 5: SPLTV (Kelas X)',
        'subtitle' => 'Integrasi STEM Formulasi Nutrisi Hidroponik 3 Komponen, 8 Dimensi Profil Lulusan, & LKPD STEM',
        'summary' => 'Modul Ajar / RPP Plus Kelas X Bab SPLTV berbasis PBL–STEM dengan kasus penentuan takaran 3 jenis nutrisi hidroponik sekolah.',
        'updated_at' => '2026-12-26',
        'order' => 14,
        'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">1. Informasi Umum &amp; Integrasi STEM (TP M.10.3)</h2>
<table class="pa-table">
  <tbody>
    <tr><td style="width:26%"><strong>Mata Pelajaran / Kelas</strong></td><td style="width:24%">Matematika Wajib / X (Fase E)</td><td style="width:24%"><strong>Semester / JP</strong></td><td style="width:26%">Genap / 9 JP (3 Pertemuan)</td></tr>
    <tr><td><strong>Model &amp; Pendekatan</strong></td><td colspan="3"><em>Problem Based Learning</em> (PBL) Terintegrasi <strong>STEM</strong> &amp; <strong>Pembelajaran Mendalam</strong></td></tr>
    <tr><td><strong>8 Dimensi Profil Lulusan</strong></td><td colspan="3"><strong>Penalaran Kritis</strong>, <strong>Kolaborasi</strong>, <strong>Kemandirian</strong>, dan <strong>Komunikasi</strong>.</td></tr>
  </tbody>
</table>
<table class="pa-table">
  <thead><tr><th style="width:25%">S — Science</th><th style="width:25%">T — Technology</th><th style="width:25%">E — Engineering</th><th style="width:25%">M — Mathematics</th></tr></thead>
  <tbody>
    <tr>
      <td>Kebutuhan unsur hara Nitrogen (N), Fosfor (P), dan Kalium (K) pada tanaman hidroponik.</td>
      <td>Verifikasi solusi sistem 3 persamaan menggunakan kalkulator matriks / GeoGebra CAS.</td>
      <td>Menentukan takaran optimal 3 botol pupuk cair agar memenuhi target kadar nutrisi tanpa boros.</td>
      <td>Penyusunan model &amp; penyelesaian SPLTV (eliminasi–substitusi bertahap).</td>
    </tr>
  </tbody>
</table>
<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN: LKPD STEM — FORMULASI NUTRISI HIDROPONIK</h2>
<p><strong>Nama Kelompok:</strong> ...................................................... &nbsp;&nbsp; <strong>Kelas:</strong> X-....... &nbsp;&nbsp; <strong>Tanggal:</strong> .........................</p>
<div class="pa-box">
  <strong>Kasus STEM:</strong> Tim hidroponik sekolah membeli 3 paket nutrisi (A, B, C). Harga 2 paket A + 1 paket B + 1 paket C = Rp85.000; 1 paket A + 2 paket B + 1 paket C = Rp90.000; dan 1 paket A + 1 paket B + 2 paket C = Rp95.000.
  <ol style="margin:4px 0 6px 18px">
    <li>Susun model SPLTV dengan memisalkan harga masing-masing paket \(x, y, z\).</li>
    <li>Tentukan harga satuan paket A, B, dan C menggunakan metode eliminasi–substitusi!</li>
  </ol>
</div>
HTML
    ],
    [
        'slug' => 'asesmen-kisi-kisi-kunci-kelas-10-spltv',
        'track' => 'x-wajib',
        'kelas' => '10',
        'fase' => 'Fase E',
        'jalur' => 'Wajib',
        'type' => 'asesmen',
        'semester' => 'Genap',
        'jp' => 'Sumatif + Kisi-Kisi & Kunci',
        'title' => 'Paket Asesmen + Kisi-Kisi, Kunci & Rubrik — Bab 5: SPLTV (Kelas X)',
        'subtitle' => 'Naskah Ulangan Harian SPLTV (3 PG + 2 Uraian STEM) + Kisi-Kisi & Kunci Jawaban',
        'summary' => 'Naskah ulangan harian Bab 5 SPLTV lengkap dengan Kisi-Kisi, Kunci Jawaban terverifikasi, dan Rubrik Penskoran.',
        'updated_at' => '2026-12-26',
        'order' => 15,
        'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">A. Naskah Asesmen Sumatif (Bab 5: SPLTV)</h2>
<p><strong>Nama:</strong> .................................................... &nbsp; <strong>Kelas:</strong> X-..... &nbsp; <strong>Nilai:</strong> [ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ]</p>
<ol class="pa-q-list">
  <li>Diketahui \(x+y+z=12\), \(x+y=7\), dan \(y+z=9\). Nilai \(y\) adalah ....<br>
    A. \(2\) &nbsp;&nbsp; B. \(3\) &nbsp;&nbsp; C. \(4\) &nbsp;&nbsp; D. \(5\) &nbsp;&nbsp; E. \(6\)</li>
  <li>Jika \(2x+y+z=11\), \(x+2y+z=10\), dan \(x+y+2z=11\), maka nilai \(x+y+z\) adalah ....<br>
    A. \(6\) &nbsp;&nbsp; B. \(7\) &nbsp;&nbsp; C. \(8\) &nbsp;&nbsp; D. \(9\) &nbsp;&nbsp; E. \(10\)</li>
  <li>Himpunan penyelesaian dari \(x+y=5\), \(y+z=7\), \(x+z=6\) untuk \((x, y, z)\) adalah ....<br>
    A. \((2, 3, 4)\) &nbsp;&nbsp; B. \((3, 2, 4)\) &nbsp;&nbsp; C. \((2, 4, 3)\) &nbsp;&nbsp; D. \((1, 4, 3)\) &nbsp;&nbsp; E. \((4, 1, 2)\)</li>
  <li><strong>(Uraian — Skor 35)</strong> Tentukan penyelesaian SPLTV: \(x + 2y - z = 1\), \(2x - y + z = 6\), dan \(x + y + z = 6\).</li>
  <li><strong>(Uraian STEM — Skor 35)</strong> Tiga keran air A, B, dan C mengisi tangki. Jika A+B mengalirkan \(15\text{ L/menit}\), B+C mengalirkan \(19\text{ L/menit}\), dan A+C mengalirkan \(16\text{ L/menit}\), tentukan debit masing-masing keran!</li>
</ol>
<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN KHUSUS GURU: KISI-KISI &amp; KUNCI JAWABAN</h2>
<p><strong>Kunci PG (Skor 10/soal):</strong> <strong>1. C</strong> (\(z=5 \Rightarrow y=4\)) &nbsp;|&nbsp; <strong>2. C</strong> (\(4(x+y+z)=32 \Rightarrow 8\)) &nbsp;|&nbsp; <strong>3. A</strong> (\((2,3,4)\)).</p>
<p><strong>Kunci Uraian:</strong> <strong>No. 4 (35 poin):</strong> Jumlahkan pers. (1) &amp; (2) \(\Rightarrow 3x+y=7\); jumlahkan pers. (1) &amp; (3) \(\Rightarrow 2x+3y=7 \Rightarrow x=2, y=1, z=3\). Jadi HP \(= \{(2, 1, 3)\}\). <strong>No. 5 (35 poin):</strong> \(2(A+B+C)=50 \Rightarrow A+B+C=25\text{ L/menit}\), sehingga \(A = 6\text{ L/menit}\), \(B = 9\text{ L/menit}\), dan \(C = 10\text{ L/menit}\).</p>
HTML
    ],

    // ==================== BAB 6: SPtLDV ====================
    [
        'slug' => 'rpp-stem-matematika-kelas-10-sptldv',
        'track' => 'x-wajib',
        'kelas' => '10',
        'fase' => 'Fase E',
        'jalur' => 'Wajib',
        'type' => 'rpp-stem',
        'semester' => 'Genap',
        'jp' => '9 JP (3 Pertemuan)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 6: SPtLDV & Optimasi (Kelas X)',
        'subtitle' => 'Integrasi STEM Optimasi Produksi & Grafik Digital Desmos, 8 Dimensi Profil Lulusan, & LKPD STEM',
        'summary' => 'Modul Ajar / RPP Plus Kelas X Bab Sistem Pertidaksamaan Linear Dua Variabel berbasis PBL–STEM dengan visualisasi daerah penyelesaian di Desmos.',
        'updated_at' => '2026-12-26',
        'order' => 16,
        'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">1. Informasi Umum &amp; Integrasi STEM (TP M.10.4)</h2>
<table class="pa-table">
  <tbody>
    <tr><td style="width:26%"><strong>Mata Pelajaran / Kelas</strong></td><td style="width:24%">Matematika Wajib / X (Fase E)</td><td style="width:24%"><strong>Semester / JP</strong></td><td style="width:26%">Genap / 9 JP (3 Pertemuan)</td></tr>
    <tr><td><strong>Model &amp; Pendekatan</strong></td><td colspan="3"><em>Problem Based Learning</em> (PBL) Terintegrasi <strong>STEM</strong> &amp; <strong>Pembelajaran Mendalam</strong></td></tr>
  </tbody>
</table>
<table class="pa-table">
  <thead><tr><th style="width:25%">S — Science</th><th style="width:25%">T — Technology</th><th style="width:25%">E — Engineering</th><th style="width:25%">M — Mathematics</th></tr></thead>
  <tbody>
    <tr>
      <td>Kebutuhan kalori &amp; protein harian minimal pada penyusunan menu pangan sehat.</td>
      <td>Memvisualisasikan irisan daerah penyelesaian pertidaksamaan di <strong>Desmos Graphing Calculator</strong>.</td>
      <td>Mengoptimalkan kombinasi produksi atau daya angkut kendaraan agar efisien bahan bakar &amp; biaya.</td>
      <td>Menggambar garis batas \(ax+by=c\), uji titik \((0,0)\), dan menentukan daerah himpunan penyelesaian.</td>
    </tr>
  </tbody>
</table>
<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN: LKPD STEM — DAERAH PENYELESAIAN &amp; OPTIMASI KANTIN SEHAT</h2>
<p><strong>Nama Kelompok:</strong> ...................................................... &nbsp;&nbsp; <strong>Kelas:</strong> X-....... &nbsp;&nbsp; <strong>Tanggal:</strong> .........................</p>
<div class="pa-box">
  <strong>Kasus STEM:</strong> Kantin sekolah membuat 2 jenis paket makanan sehat (\(x\) paket A, \(y\) paket B) dengan kendala kapasitas maksimal \(x + y \le 50\), batas bahan baku \(2x + y \le 80\), serta \(x \ge 0, y \ge 0\). Gambar daerah penyelesaiannya, tentukan titik pojoknya, dan cari kombinasi paket agar pendapatan \(f(x,y)=15.000x+10.000y\) maksimum!
</div>
HTML
    ],

    // ==================== BAB 7: FUNGSI KUADRAT ====================
    [
        'slug' => 'rpp-stem-matematika-kelas-10-fungsi-kuadrat',
        'track' => 'x-wajib',
        'kelas' => '10',
        'fase' => 'Fase E',
        'jalur' => 'Wajib',
        'type' => 'rpp-stem',
        'semester' => 'Genap',
        'jp' => '12 JP (4 Pertemuan)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 7: Persamaan & Fungsi Kuadrat (Kelas X)',
        'subtitle' => 'Proyek STEM Lintasan Parabola Roket Air & Jembatan Busur, 8 Dimensi Profil Lulusan, & LKPD STEM',
        'summary' => 'Modul Ajar / RPP Plus Kelas X Bab Persamaan & Fungsi Kuadrat berbasis PjBL–STEM pemodelan gerak parabola dan optimasi luas.',
        'updated_at' => '2026-12-26',
        'order' => 17,
        'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">1. Informasi Umum &amp; Integrasi STEM (TP M.10.5)</h2>
<table class="pa-table">
  <tbody>
    <tr><td style="width:26%"><strong>Mata Pelajaran / Kelas</strong></td><td style="width:24%">Matematika Wajib / X (Fase E)</td><td style="width:24%"><strong>Semester / JP</strong></td><td style="width:26%">Genap / 12 JP (4 Pertemuan)</td></tr>
    <tr><td><strong>Model &amp; Pendekatan</strong></td><td colspan="3"><em>Project Based Learning</em> (PjBL) Terintegrasi <strong>STEM</strong> &amp; <strong>Pembelajaran Mendalam</strong></td></tr>
  </tbody>
</table>
<table class="pa-table">
  <thead><tr><th style="width:25%">S — Science</th><th style="width:25%">T — Technology</th><th style="width:25%">E — Engineering</th><th style="width:25%">M — Mathematics</th></tr></thead>
  <tbody>
    <tr>
      <td>Gerak peluru / lintasan bola di bawah pengaruh gravitasi bumi \(h(t) = v_0 t - \frac{1}{2}gt^2\).</td>
      <td>Menganalisis foto lintasan parabola menggunakan <em>overlay</em> kurva kuadrat di <strong>GeoGebra / Desmos</strong>.</td>
      <td>Merancang lengkungan jembatan busur &amp; memaksimalkan luas lahan dengan keliling pagar terbatas.</td>
      <td>\(f(x)=ax^2+bx+c\), diskriminan \(D=b^2-4ac\), titik puncak \(\left(-\dfrac{b}{2a}, -\dfrac{D}{4a}\right)\).</td>
    </tr>
  </tbody>
</table>
<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN: LKPD STEM — MODEL LINTASAN PARABOLA &amp; OPTIMASI LUAS</h2>
<p><strong>Nama Kelompok:</strong> ...................................................... &nbsp;&nbsp; <strong>Kelas:</strong> X-....... &nbsp;&nbsp; <strong>Tanggal:</strong> .........................</p>
<div class="pa-box">
  <strong>Tugas STEM:</strong> Sebuah roket air diluncurkan vertikal ke atas dengan tinggi \(h(t) = 20t - 5t^2\) (meter, \(t\) dalam detik).
  <ol style="margin:4px 0 6px 18px">
    <li>Kapan roket mencapai tinggi maksimum dan berapa tinggi maksimumnya?</li>
    <li>Pada detik ke berapa roket kembali menyentuh tanah (\(h(t)=0\))?</li>
    <li>Sketsa grafik \(h(t)\) dan jelaskan makna fisis setiap titik pentingnya!</li>
  </ol>
</div>
HTML
    ],

    // ==================== BAB 8: STATISTIKA ====================
    [
        'slug' => 'rpp-stem-matematika-kelas-10-statistika',
        'track' => 'x-wajib',
        'kelas' => '10',
        'fase' => 'Fase E',
        'jalur' => 'Wajib',
        'type' => 'rpp-stem',
        'semester' => 'Genap',
        'jp' => '12 JP (4 Pertemuan)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 8: Statistika Data Berkelompok (Kelas X)',
        'subtitle' => 'Histogram, Box Plot, Pemusatan & Penyebaran Data Berbasis Eksperimen STEM & Spreadsheet',
        'summary' => 'Modul Ajar / RPP Plus Kelas X Bab Statistika lengkap dengan proyek STEM pengolahan data nyata sekolah memakai histogram, box plot, kuartil, dan simpangan baku.',
        'updated_at' => '2026-12-26',
        'order' => 18,
        'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">1. Informasi Umum &amp; Integrasi STEM (TP M.10.8 &amp; M.10.9)</h2>
<table class="pa-table">
  <tbody>
    <tr><td style="width:26%"><strong>Mata Pelajaran / Kelas</strong></td><td style="width:24%">Matematika Wajib / X (Fase E)</td><td style="width:24%"><strong>Semester / JP</strong></td><td style="width:26%">Genap / 12 JP (4 Pertemuan)</td></tr>
    <tr><td><strong>Model &amp; Pendekatan</strong></td><td colspan="3"><em>Inquiry / Discovery Learning</em> Terintegrasi <strong>STEM</strong> &amp; <strong>Pembelajaran Mendalam</strong></td></tr>
  </tbody>
</table>
<table class="pa-table">
  <thead><tr><th style="width:25%">S — Science</th><th style="width:25%">T — Technology</th><th style="width:25%">E — Engineering</th><th style="width:25%">M — Mathematics</th></tr></thead>
  <tbody>
    <tr>
      <td>Pengukuran variasi data biologis (tinggi badan, detak jantung istirahat, atau suhu harian).</td>
      <td>Olah data &amp; visualisasi histogram/<em>box plot</em> otomatis menggunakan <strong>Spreadsheet</strong>.</td>
      <td>Evaluasi konsistensi mutu produk (kontrol kualitas berbasis jangkauan interkuartil &amp; simpangan baku).</td>
      <td>Mean \(\bar{x}=\dfrac{\sum f_i x_i}{\sum f_i}\), Median, Modus, Kuartil \(Q_1, Q_2, Q_3\), IQR, dan Simpangan Baku \(s\).</td>
    </tr>
  </tbody>
</table>
<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN: LKPD STEM — ANALISIS DATA KESEHATAN &amp; KONSISTENSI</h2>
<p><strong>Nama Kelompok:</strong> ...................................................... &nbsp;&nbsp; <strong>Kelas:</strong> X-....... &nbsp;&nbsp; <strong>Tanggal:</strong> .........................</p>
<div class="pa-box">
  <strong>Tugas STEM:</strong> Kumpulkan data durasi tidur harian (jam) dari 20 teman sekelas, susun tabel distribusi frekuensi, gambar histogram &amp; <em>box plot</em>-nya, lalu hitung mean, median, dan jangkauan interkuartil (IQR) untuk menyimpulkan apakah pola tidur kelas sudah sehat dan merata!
</div>
HTML
    ],

    // ==================== BAB 9: PELUANG ====================
    [
        'slug' => 'rpp-stem-matematika-kelas-10-peluang',
        'track' => 'x-wajib',
        'kelas' => '10',
        'fase' => 'Fase E',
        'jalur' => 'Wajib',
        'type' => 'rpp-stem',
        'semester' => 'Genap',
        'jp' => '6 JP (2 Pertemuan)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 9: Peluang Kejadian Majemuk (Kelas X)',
        'subtitle' => 'Simulasi Eksperimen Peluang, Kejadian Saling Lepas & Tidak Saling Lepas, & LKPD STEM',
        'summary' => 'Modul Ajar / RPP Plus Kelas X Bab Peluang Kejadian Majemuk dan Frekuensi Harapan dengan eksperimen simulasi digital STEM.',
        'updated_at' => '2026-12-26',
        'order' => 19,
        'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">1. Informasi Umum &amp; Integrasi STEM (TP M.10.10)</h2>
<table class="pa-table">
  <tbody>
    <tr><td style="width:26%"><strong>Mata Pelajaran / Kelas</strong></td><td style="width:24%">Matematika Wajib / X (Fase E)</td><td style="width:24%"><strong>Semester / JP</strong></td><td style="width:26%">Genap / 6 JP (2 Pertemuan)</td></tr>
    <tr><td><strong>Model &amp; Pendekatan</strong></td><td colspan="3"><em>Discovery Learning</em> Terintegrasi <strong>STEM</strong> &amp; <strong>Pembelajaran Mendalam</strong></td></tr>
  </tbody>
</table>
<table class="pa-table">
  <thead><tr><th style="width:25%">S — Science</th><th style="width:25%">T — Technology</th><th style="width:25%">E — Engineering</th><th style="width:25%">M — Mathematics</th></tr></thead>
  <tbody>
    <tr>
      <td>Peluang pewarisan sifat genetik (persilangan Mendel) &amp; prakiraan cuaca berbasis probabilitas.</td>
      <td>Simulasi 1.000 lemparan dadu menggunakan fungsi <code>RANDBETWEEN</code> di Spreadsheet.</td>
      <td>Menaksir tingkat keandalan (<em>reliability</em>) sistem rangkaian komponen paralel/seri.</td>
      <td>\(P(A\cup B)=P(A)+P(B)-P(A\cap B)\), kejadian saling lepas \(P(A\cap B)=0\), \(F_h = n \cdot P(A)\).</td>
    </tr>
  </tbody>
</table>
<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN: LKPD STEM — SIMULASI PELUANG &amp; FREKUENSI HARAPAN</h2>
<p><strong>Nama Kelompok:</strong> ...................................................... &nbsp;&nbsp; <strong>Kelas:</strong> X-....... &nbsp;&nbsp; <strong>Tanggal:</strong> .........................</p>
<div class="pa-box">
  <strong>Tugas STEM:</strong> Lakukan simulasi pelemparan dua dadu sebanyak 36 kali (secara langsung atau dengan Spreadsheet). Bandingkan frekuensi munculnya jumlah mata dadu 7 atau 11 antara hasil eksperimen dengan peluang teoretis \(P(A\cup B)\)!
</div>
HTML
    ],

    [
        'slug' => 'asesmen-sumatif-semester-genap-kelas-10-wajib',
        'track' => 'x-wajib',
        'kelas' => '10',
        'fase' => 'Fase E',
        'jalur' => 'Wajib',
        'type' => 'asesmen',
        'semester' => 'Genap',
        'jp' => 'SAS / Ulangan Genap + Kunci',
        'title' => 'Asesmen Sumatif Akhir Semester Genap (Bab 5–9) + Kisi-Kisi & Kunci — Kelas X',
        'subtitle' => 'Cakupan SPLTV, SPtLDV, Fungsi Kuadrat, Statistika, & Peluang lengkap Kisi-Kisi C1–C6 & Rubrik',
        'summary' => 'Paket lengkap Asesmen Sumatif Semester Genap Kelas X (5 PG + 3 Uraian STEM) meliputi SPLTV, SPtLDV, Fungsi Kuadrat, Statistika, dan Peluang lengkap Kisi-Kisi & Kunci.',
        'updated_at' => '2026-12-26',
        'order' => 20,
        'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">A. Naskah Asesmen Sumatif Semester Genap (Kelas X / Fase E)</h2>
<p><strong>Nama:</strong> .................................................... &nbsp; <strong>Kelas:</strong> X-..... &nbsp; <strong>Waktu:</strong> 90 Menit &nbsp; <strong>Nilai:</strong> [ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ]</p>
<ol class="pa-q-list">
  <li><strong>(SPLTV)</strong> Diketahui \(x+y=8\), \(y+z=10\), dan \(x+z=6\). Nilai \(x+y+z\) adalah ....<br>
    A. \(10\) &nbsp;&nbsp; B. \(12\) &nbsp;&nbsp; C. \(14\) &nbsp;&nbsp; D. \(16\) &nbsp;&nbsp; E. \(24\)</li>
  <li><strong>(SPtLDV)</strong> Titik uji \((0,0)\) memenuhi pertidaksamaan ....<br>
    A. \(2x+3y \ge 6\) &nbsp;&nbsp; B. \(x+y > 4\) &nbsp;&nbsp; C. \(3x+2y \le 6\) &nbsp;&nbsp; D. \(x-y \ge 2\) &nbsp;&nbsp; E. \(2x+y > 1\)</li>
  <li><strong>(Fungsi Kuadrat)</strong> Koordinat titik puncak grafik \(f(x) = x^2 - 6x + 5\) adalah ....<br>
    A. \((3, -4)\) &nbsp;&nbsp; B. \((3, 4)\) &nbsp;&nbsp; C. \((-3, -4)\) &nbsp;&nbsp; D. \((6, 5)\) &nbsp;&nbsp; E. \((3, -5)\)</li>
  <li><strong>(Statistika)</strong> Median dari data \(4, 6, 7, 8, 9, 10, 12\) adalah ....<br>
    A. \(7\) &nbsp;&nbsp; B. \(7{,}5\) &nbsp;&nbsp; C. \(8\) &nbsp;&nbsp; D. \(8{,}5\) &nbsp;&nbsp; E. \(9\)</li>
  <li><strong>(Peluang)</strong> Dua dadu dilempar bersamaan sekali. Peluang muncul jumlah mata dadu \(7\) atau \(11\) adalah ....<br>
    A. \(\dfrac{1}{6}\) &nbsp;&nbsp; B. \(\dfrac{2}{9}\) &nbsp;&nbsp; C. \(\dfrac{1}{4}\) &nbsp;&nbsp; D. \(\dfrac{5}{18}\) &nbsp;&nbsp; E. \(\dfrac{1}{3}\)</li>
  <li><strong>(Uraian STEM — Skor 15)</strong> Tinggi roket air (meter) setelah \(t\) detik dirumuskan \(h(t) = 24t - 4t^2\). Tentukan tinggi maksimum roket tersebut!</li>
  <li><strong>(Uraian — Skor 15)</strong> Data nilai 5 siswa adalah \(70, 75, 80, 85, 90\). Hitung rata-rata dan simpangan bakunya!</li>
  <li><strong>(Uraian — Skor 20)</strong> Sebuah kartu diambil acak dari 52 kartu remi. Hitung peluang terambil kartu As atau kartu berwarna merah!</li>
</ol>
<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN KHUSUS GURU: KISI-KISI &amp; KUNCI JAWABAN</h2>
<p><strong>Kunci PG (Skor 10/soal):</strong> <strong>1. B</strong> (\(2(x+y+z)=24 \Rightarrow 12\)) &nbsp;|&nbsp; <strong>2. C</strong> (\(0 \le 6\)) &nbsp;|&nbsp; <strong>3. A</strong> (\(x_p=3, y_p=9-18+5=-4\)) &nbsp;|&nbsp; <strong>4. C</strong> (\(8\)) &nbsp;|&nbsp; <strong>5. B</strong> (\(\frac{6+2}{36}=\frac{2}{9}\)).</p>
<p><strong>Kunci Uraian:</strong></p>
<ul>
  <li><strong>No. 6 (15 poin):</strong> \(t_p = -\dfrac{24}{2(-4)} = 3\text{ detik}\), \(h_{\max} = 24(3) - 4(9) = 36\text{ m}\).</li>
  <li><strong>No. 7 (15 poin):</strong> \(\bar{x} = 80\), ragam populasi \(\sigma^2 = \dfrac{100+25+0+25+100}{5} = 50 \Rightarrow \sigma = 5\sqrt{2} \approx 7{,}07\) (ragam sampel \(s^2 = 62{,}5 \Rightarrow s \approx 7{,}91\)).</li>
  <li><strong>No. 8 (20 poin):</strong> \(P(\text{As}) = \dfrac{4}{52}\), \(P(\text{Merah}) = \dfrac{26}{52}\), \(P(\text{As}\cap\text{Merah}) = \dfrac{2}{52} \Rightarrow P = \dfrac{4+26-2}{52} = \dfrac{28}{52} = \dfrac{7}{13}\).</li>
</ul>
HTML
    ],
];
