<?php
/**
 * perangkat-ajar/data/kelas_xi_lanjut.php
 * Fase 3: Perangkat Ajar Lengkap Kelas XI (Fase F+ — Matematika Tingkat Lanjut, 180 JP/Tahun)
 * CP-TP, ATP, Prota, Promes, KKTP, 4 RPP Deep Learning & STEM (5+ hal. A4), dan Asesmen + Kisi-Kisi & Kunci.
 */

declare(strict_types=1);

return [
    [
        'slug' => 'cp-tp-matematika-kelas-11-lanjut',
        'track' => 'xi-lanjut', 'kelas' => '11', 'fase' => 'Fase F+', 'jalur' => 'Tingkat Lanjut',
        'type' => 'cp-tp', 'semester' => 'Ganjil & Genap', 'jp' => '180 JP / Tahun',
        'title' => 'CP Resmi Fase F+ & Penjabaran TP — Matematika Tingkat Lanjut Kelas XI',
        'subtitle' => 'Bilangan Kompleks, Polinomial, Matriks, Transformasi Geometri, & Fungsi Pemodelannya (ML.11.1–ML.11.5)',
        'summary' => 'Dokumen fondasi kurikulum Kelas XI Matematika Tingkat Lanjut yang menjabarkan CP resmi Fase F+ menjadi 5 Tujuan Pembelajaran utama.',
        'updated_at' => '2026-12-26', 'order' => 30, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">CP Resmi Fase F+ &amp; Penjabaran Tujuan Pembelajaran (Kelas XI Tingkat Lanjut)</h2>
<p class="pa-intro-note">Matematika Tingkat Lanjut Kelas XI (5 JP/minggu = 180 JP/tahun) membekali peserta didik peminatan STEM dengan struktur aljabar lanjut, matriks, dan pemodelan geometri.</p>
<table class="pa-table">
  <thead><tr><th style="width:14%">Elemen</th><th style="width:34%">Capaian Pembelajaran (CP) Fase F+</th><th style="width:9%">Kode TP</th><th style="width:29%">Rumusan Tujuan Pembelajaran (TP)</th><th style="width:14%">Materi</th></tr></thead>
  <tbody>
    <tr><td><strong>Bilangan</strong></td><td>Peserta didik dapat melakukan operasi aritmetika pada bilangan kompleks dalam bentuk kartesius, polar, dan eksponen serta menerapkannya.</td><td class="text-center"><strong>ML.11.1</strong></td><td>Menyatakan bilangan kompleks \(z=a+bi\) dalam bentuk kartesius &amp; polar, menghitung modulus, konjugat, dan operasinya pada analisis arus AC.</td><td>Bilangan Kompleks</td></tr>
    <tr><td rowspan="2"><strong>Aljabar dan Fungsi</strong></td><td rowspan="2">Peserta didik dapat melakukan operasi polinomial, teorema sisa &amp; faktor; serta melakukan operasi matriks, determinan, dan invers matriks untuk menyelesaikan SPL.</td><td class="text-center"><strong>ML.11.2</strong></td><td>Melakukan pembagian polinomial (Horner/bersusun), menerapkan Teorema Sisa &amp; Faktor untuk pemodelan volume/kurva teknik.</td><td>Polinomial</td></tr>
    <tr><td class="text-center"><strong>ML.11.3</strong></td><td>Menentukan operasi matriks, determinan, invers matriks \(2\times 2\) &amp; \(3\times 3\), serta menerapkannya pada SPL, kriptografi, &amp; citra digital.</td><td>Matriks</td></tr>
    <tr><td><strong>Geometri</strong></td><td>Peserta didik dapat melakukan operasi transformasi geometri (translasi, refleksi, rotasi, dilatasi) dan komposisinya menggunakan matriks.</td><td class="text-center"><strong>ML.11.4</strong></td><td>Menentukan bayangan titik dan kurva oleh transformasi tunggal maupun komposisi transformasi menggunakan matriks transformasi \(2\times 2\).</td><td>Transformasi Geometri</td></tr>
    <tr><td><strong>Aljabar &amp; Fungsi</strong></td><td>Peserta didik dapat memodelkan fenomena periodik, logaritmik, dan rasional menggunakan fungsi trigonometri dan fungsi khusus lainnya.</td><td class="text-center"><strong>ML.11.5</strong></td><td>Menganalisis grafik fungsi trigonometri (amplitudo, periode, pergeseran fase), fungsi rasional, dan fungsi tangga dalam fenomena gelombang/sinyal.</td><td>Fungsi &amp; Pemodelannya</td></tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'atp-matematika-kelas-11-lanjut',
        'track' => 'xi-lanjut', 'kelas' => '11', 'fase' => 'Fase F+', 'jalur' => 'Tingkat Lanjut',
        'type' => 'atp', 'semester' => 'Ganjil & Genap', 'jp' => '180 JP / Tahun',
        'title' => 'Alur Tujuan Pembelajaran (ATP) Matematika Tingkat Lanjut Kelas XI (180 JP)',
        'subtitle' => 'Urutan TP Semester 1 & 2, Alokasi JP, 8 Dimensi Profil Lulusan, dan Integrasi STEM',
        'summary' => 'ATP resmi 180 JP (5 JP/minggu × 36 minggu) untuk Kelas XI Matematika Tingkat Lanjut lengkap konteks STEM.',
        'updated_at' => '2026-12-26', 'order' => 31, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">Alur Tujuan Pembelajaran (ATP) — Kelas XI Matematika Tingkat Lanjut (180 JP)</h2>
<table class="pa-table">
  <thead><tr><th style="width:8%">Sem</th><th style="width:9%">Kode</th><th style="width:33%">Tujuan Pembelajaran (TP)</th><th style="width:7%">JP</th><th style="width:19%">Profil Lulusan</th><th style="width:24%">Integrasi STEM</th></tr></thead>
  <tbody>
    <tr><td class="text-center" rowspan="4"><strong>1<br>(Ganjil)</strong><br>90 JP</td><td class="text-center"><strong>ML.11.1</strong></td><td>Operasi bilangan kompleks (kartesius, konjugat, modulus, polar).</td><td class="text-center">25</td><td>Penalaran Kritis, Kemandirian</td><td><em>Eng:</em> impedansi rangkaian listrik AC (\(Z = R + jX\)).</td></tr>
    <tr><td class="text-center"><strong>ML.11.2</strong></td><td>Operasi polinomial, skema Horner, Teorema Sisa &amp; Faktor.</td><td class="text-center">35</td><td>Penalaran Kritis, Kreativitas</td><td><em>Eng:</em> optimasi volume kotak kemasan &amp; kurva spline.</td></tr>
    <tr><td class="text-center"><strong>ML.11.3a</strong></td><td>Konsep, jenis, dan operasi aljabar matriks.</td><td class="text-center">20</td><td>Kolaborasi, Kemandirian</td><td><em>Tech:</em> representasi piksel citra grayscale sebagai matriks.</td></tr>
    <tr><td class="text-center"><strong>STS/SAS</strong></td><td>Sumatif Tengah &amp; Akhir Semester Ganjil.</td><td class="text-center">10</td><td>Jujur, Kemandirian</td><td>Evaluasi HOTS STEM.</td></tr>
    <tr><td class="text-center" rowspan="4"><strong>2<br>(Genap)</strong><br>90 JP</td><td class="text-center"><strong>ML.11.3b</strong></td><td>Determinan, invers matriks, dan penyelesaian SPL dengan matriks.</td><td class="text-center">25</td><td>Penalaran Kritis, Kreativitas</td><td><em>Tech:</em> enkripsi–dekripsi pesan (Hill Cipher) &amp; sistem persamaan.</td></tr>
    <tr><td class="text-center"><strong>ML.11.4</strong></td><td>Transformasi geometri (translasi, refleksi, rotasi, dilatasi) &amp; komposisi matriks.</td><td class="text-center">30</td><td>Kreativitas, Kolaborasi</td><td><em>Tech/Art:</em> grafika komputer 2D &amp; pola simetri batik.</td></tr>
    <tr><td class="text-center"><strong>ML.11.5</strong></td><td>Fungsi trigonometri (gelombang), fungsi rasional, dan pemodelannya.</td><td class="text-center">25</td><td>Penalaran Kritis, Komunikasi</td><td><em>Science:</em> pemodelan gelombang suara &amp; pasang surut air laut.</td></tr>
    <tr><td class="text-center"><strong>STS/SAT</strong></td><td>Sumatif Tengah &amp; Akhir Tahun.</td><td class="text-center">10</td><td>Jujur, Kemandirian</td><td>Evaluasi komprehensif Fase F+.</td></tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'prota-promes-kktp-kelas-11-lanjut',
        'track' => 'xi-lanjut', 'kelas' => '11', 'fase' => 'Fase F+', 'jalur' => 'Tingkat Lanjut',
        'type' => 'prota', 'semester' => 'Ganjil & Genap', 'jp' => '180 JP / Tahun',
        'title' => 'Program Tahunan (Prota) Matematika Tingkat Lanjut Kelas XI (180 JP)',
        'subtitle' => 'Alokasi Waktu Tahunan 36 Minggu Efektif (5 JP/Minggu) Semester Ganjil & Genap',
        'summary' => 'Program Tahunan (Prota) siap cetak A4 untuk Matematika Tingkat Lanjut Kelas XI (180 JP) lengkap dengan rincian per bab, STS/SAS/SAT, dan blok tanda tangan.',
        'updated_at' => '2026-12-26', 'order' => 32, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">Program Tahunan (Prota) — 180 JP (36 Minggu × 5 JP)</h2>
<table class="pa-table">
  <thead><tr><th style="width:12%">Semester</th><th style="width:11%">Kode</th><th style="width:51%">Unit Pembelajaran</th><th style="width:12%">Alokasi</th><th style="width:14%">Minggu</th></tr></thead>
  <tbody>
    <tr><td class="text-center" rowspan="4"><strong>Ganjil</strong></td><td class="text-center">ML.11.1</td><td>Bab 1: Bilangan Kompleks</td><td class="text-center">25 JP</td><td>5 Minggu</td></tr>
    <tr><td class="text-center">ML.11.2</td><td>Bab 2: Polinomial (Horner, Teorema Sisa &amp; Faktor)</td><td class="text-center">35 JP</td><td>7 Minggu</td></tr>
    <tr><td class="text-center">ML.11.3a</td><td>Bab 3A: Matriks &amp; Operasi Aljabar Matriks</td><td class="text-center">20 JP</td><td>4 Minggu</td></tr>
    <tr><td class="text-center">STS/SAS</td><td>Sumatif Tengah &amp; Akhir Semester Ganjil</td><td class="text-center">10 JP</td><td>2 Minggu</td></tr>
    <tr class="pa-row-total"><td colspan="3" class="text-end"><strong>Subtotal Semester Ganjil</strong></td><td class="text-center"><strong>90 JP</strong></td><td><strong>18 Minggu</strong></td></tr>
    <tr><td class="text-center" rowspan="4"><strong>Genap</strong></td><td class="text-center">ML.11.3b</td><td>Bab 3B: Determinan, Invers Matriks &amp; Aplikasi SPL</td><td class="text-center">25 JP</td><td>5 Minggu</td></tr>
    <tr><td class="text-center">ML.11.4</td><td>Bab 4: Transformasi Geometri Berbasis Matriks</td><td class="text-center">30 JP</td><td>6 Minggu</td></tr>
    <tr><td class="text-center">ML.11.5</td><td>Bab 5: Fungsi Trigonometri &amp; Pemodelan Gelombang</td><td class="text-center">25 JP</td><td>5 Minggu</td></tr>
    <tr><td class="text-center">STS/SAT</td><td>Sumatif Tengah &amp; Akhir Tahun</td><td class="text-center">10 JP</td><td>2 Minggu</td></tr>
    <tr class="pa-row-total"><td colspan="3" class="text-end"><strong>Subtotal Semester Genap</strong></td><td class="text-center"><strong>90 JP</strong></td><td><strong>18 Minggu</strong></td></tr>
    <tr class="pa-row-grand"><td colspan="3" class="text-end"><strong>TOTAL 1 TAHUN PELAJARAN</strong></td><td class="text-center"><strong>180 JP</strong></td><td><strong>36 Minggu</strong></td></tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'promes-matematika-kelas-11-lanjut',
        'track' => 'xi-lanjut', 'kelas' => '11', 'fase' => 'Fase F+', 'jalur' => 'Tingkat Lanjut',
        'type' => 'promes', 'semester' => 'Ganjil & Genap', 'jp' => '90 JP + 90 JP',
        'title' => 'Program Semester (Promes) Ganjil & Genap Matematika Tingkat Lanjut Kelas XI',
        'subtitle' => 'Matriks Distribusi Minggu Efektif (5 JP/Minggu) Juli–Desember & Januari–Juni',
        'summary' => 'Program Semester (Promes) Matematika Tingkat Lanjut Kelas XI berbentuk matriks mingguan siap pakai untuk administrasi guru dan supervisi.',
        'updated_at' => '2026-12-26', 'order' => 32.2, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">A. Program Semester Ganjil (90 JP — 18 Minggu × 5 JP)</h2>
<table class="pa-table pa-table-compact">
  <thead>
    <tr><th rowspan="2" style="width:10%">Kode</th><th rowspan="2" style="width:38%">Pokok Bahasan</th><th rowspan="2" style="width:7%">JP</th><th colspan="3">Jul</th><th colspan="4">Agu</th><th colspan="4">Sep</th><th colspan="4">Okt</th><th colspan="4">Nov</th><th colspan="2">Des</th></tr>
    <tr><th>3</th><th>4</th><th>5</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th></tr>
  </thead>
  <tbody class="text-center">
    <tr><td><strong>ML.11.1</strong></td><td class="text-start">Bilangan Kompleks (Kartesius &amp; Polar)</td><td>25</td><td>5</td><td>5</td><td>5</td><td>5</td><td>5</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>ML.11.2</strong></td><td class="text-start">Polinomial (Horner, Sisa &amp; Faktor)</td><td>35</td><td></td><td></td><td></td><td></td><td></td><td>5</td><td>5</td><td>5</td><td></td><td>5</td><td>5</td><td>5</td><td>5</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>STS</strong></td><td class="text-start">Sumatif Tengah Semester Ganjil</td><td>5</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>5</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>ML.11.3a</strong></td><td class="text-start">Matriks &amp; Operasi Aljabar Matriks</td><td>20</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>5</td><td>5</td><td>5</td><td>5</td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>SAS</strong></td><td class="text-start">Sumatif Akhir Semester Ganjil</td><td>5</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>5</td><td>C</td></tr>
  </tbody>
</table>
<h2 class="pa-sec">B. Program Semester Genap (90 JP — 18 Minggu × 5 JP)</h2>
<table class="pa-table pa-table-compact">
  <thead>
    <tr><th rowspan="2" style="width:10%">Kode</th><th rowspan="2" style="width:38%">Pokok Bahasan</th><th rowspan="2" style="width:7%">JP</th><th colspan="4">Jan</th><th colspan="4">Feb</th><th colspan="3">Mar</th><th colspan="3">Apr</th><th colspan="4">Mei</th><th colspan="2">Jun</th></tr>
    <tr><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th></tr>
  </thead>
  <tbody class="text-center">
    <tr><td><strong>ML.11.3b</strong></td><td class="text-start">Determinan, Invers Matriks &amp; SPL</td><td>25</td><td>5</td><td>5</td><td>5</td><td>5</td><td>5</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>ML.11.4</strong></td><td class="text-start">Transformasi Geometri Berbasis Matriks</td><td>30</td><td></td><td></td><td></td><td></td><td></td><td>5</td><td>5</td><td></td><td>5</td><td>5</td><td>5</td><td>5</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>STS</strong></td><td class="text-start">Sumatif Tengah Semester Genap</td><td>5</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>5</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>ML.11.5</strong></td><td class="text-start">Fungsi Trigonometri &amp; Gelombang</td><td>25</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>5</td><td>5</td><td>5</td><td>5</td><td>5</td><td></td><td></td><td></td></tr>
    <tr><td><strong>SAT</strong></td><td class="text-start">Sumatif Akhir Tahun</td><td>5</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>5</td><td>C</td></tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'kktp-matematika-kelas-11-lanjut',
        'track' => 'xi-lanjut', 'kelas' => '11', 'fase' => 'Fase F+', 'jalur' => 'Tingkat Lanjut',
        'type' => 'kktp', 'semester' => 'Ganjil & Genap', 'jp' => '5 TP Utama Fase F+',
        'title' => 'KKTP (Kriteria Ketercapaian Tujuan Pembelajaran) Matematika Tingkat Lanjut Kelas XI',
        'subtitle' => 'Rubrik 4 Interval Nilai per Tujuan Pembelajaran (Tuntas ≥ 75)',
        'summary' => 'Dokumen KKTP Matematika Tingkat Lanjut Kelas XI lengkap dengan deskripsi rubrik ketercapaian untuk Bilangan Kompleks, Polinomial, Matriks, Transformasi, dan Fungsi Trigonometri.',
        'updated_at' => '2026-12-26', 'order' => 32.5, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">Rubrik KKTP Matematika Tingkat Lanjut Kelas XI (Tuntas ≥ 75)</h2>
<p class="pa-intro-note">Batas ketuntasan minimal ditetapkan pada kategori <strong>Baik (75–87)</strong>; peserta didik dengan capaian &lt; 75 mengikuti program remedial terarah.</p>
<table class="pa-table">
  <thead><tr><th style="width:10%">Kode</th><th style="width:22%">Perlu Bimbingan (0–55)</th><th style="width:23%">Cukup (56–74)</th><th style="width:23%">Baik / Tuntas (75–87)</th><th style="width:22%">Sangat Baik (88–100)</th></tr></thead>
  <tbody>
    <tr><td class="text-center"><strong>ML.11.1</strong></td><td>Belum memahami unit imajiner \(i^2=-1\).</td><td>Mampu menjumlah/mengali, keliru pada pembagian/bentuk polar.</td><td>Mampu seluruh operasi kartesius, konjugat, modulus, &amp; polar.</td><td>Mampu memodelkan impedansi AC &amp; argumen bidang Argand.</td></tr>
    <tr><td class="text-center"><strong>ML.11.2</strong></td><td>Belum menguasai operasi suku banyak dasar.</td><td>Mampu skema Horner dasar, belum tepat pada Teorema Sisa/Faktor.</td><td>Mampu menentukan sisa, faktor, dan akar rasional polinomial.</td><td>Mampu memodelkan desain kemasan/kurva polinomial STEM.</td></tr>
    <tr><td class="text-center"><strong>ML.11.3</strong></td><td>Belum memahami ordo dan penjumlahan matriks.</td><td>Mampu perkalian matriks, keliru pada determinan/invers.</td><td>Mampu menentukan determinan, invers, dan solusi SPL matriks.</td><td>Mampu menerapkan matriks pada enkripsi Hill Cipher / citra.</td></tr>
    <tr><td class="text-center"><strong>ML.11.4</strong></td><td>Belum memahami koordinat bayangan transformasi.</td><td>Mampu transformasi tunggal, belum tepat pada komposisi matriks.</td><td>Mampu menentukan bayangan titik &amp; kurva dengan komposisi matriks.</td><td>Mampu merancang animasi geometri 2D &amp; pola simetri digital.</td></tr>
    <tr><td class="text-center"><strong>ML.11.5</strong></td><td>Belum memahami amplitudo dan periode fungsi sinus.</td><td>Mampu menggambar grafik dasar, keliru pada pergeseran fase.</td><td>Mampu menentukan persamaan &amp; grafik fungsi trigonometri/rasional.</td><td>Mampu memodelkan gelombang suara/pasang surut secara mandiri.</td></tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'rpp-stem-matematika-kelas-11-bilangan-kompleks',
        'track' => 'xi-lanjut', 'kelas' => '11', 'fase' => 'Fase F+', 'jalur' => 'Tingkat Lanjut',
        'type' => 'rpp-stem', 'semester' => 'Ganjil', 'jp' => '25 JP (5 Minggu)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 1: Bilangan Kompleks (Kelas XI Tingkat Lanjut)',
        'subtitle' => '5+ Halaman A4 Lengkap: Identitas, STEM Teknik Elektro AC, Skenario Deep Learning, Materi, LKPD, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5+ halaman A4 standar supervisi Bab 1 Bilangan Kompleks berbasis PBL–STEM aplikasi impedansi rangkaian listrik arus bolak-balik (AC).',
        'updated_at' => '2026-12-26', 'order' => 33, 'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Tingkat Lanjut', 'fase' => 'Fase F+', 'kelas' => 'XI', 'semester' => 'Ganjil',
            'bab' => 'Bab 1: Bilangan Kompleks', 'jp' => '25 JP (5 Minggu × 5 JP)',
            'kompetensi_awal' => 'Sistem bilangan real, vektor bidang, dan trigonometri dasar.',
            'kode_tp' => 'ML.11.1',
            'cp' => 'Peserta didik dapat melakukan operasi aritmetika pada bilangan kompleks dalam bentuk kartesius, polar, dan eksponen.',
            'tp' => 'Peserta didik mampu memahami konsep unit imajiner \(i=\sqrt{-1}\), melakukan operasi penjumlahan, perkalian, pembagian (konjugat), menghitung modulus & argumen, serta memodelkan impedansi rangkaian listrik AC.',
            'iktp' => [
                'Menentukan bagian real \(\text{Re}(z)\), bagian imajiner \(\text{Im}(z)\), konjugat \(\bar{z}\), dan modulus \(|z|\).',
                'Melakukan operasi \(+, -, \times, \div\) pada bilangan kompleks dengan tepat.',
                'Mengubah bentuk kartesius \(a+bi\) ke bentuk polar \(r(\cos\theta + i\sin\theta)\) dan sebaliknya.',
            ],
            'pemahaman_bermakna' => 'Bilangan kompleks bukan sekadar "imajiner"—ia adalah tulang punggung teknik elektro (arus bolak-balik), pemrosesan sinyal audio, dan mekanika kuantum.',
            'pertanyaan_pemantik' => [
                'Persamaan \(x^2 + 1 = 0\) tidak punya solusi di bilangan real—bagaimana matematikawan memperluas sistem bilangan agar persamaan ini terselesaikan?',
                'Mengapa insinyur listrik menuliskan hambatan total rangkaian AC sebagai bilangan kompleks \(Z = R + jX\)?',
            ],
            'stem' => [
                'S' => 'Fenomena beda fase arus dan tegangan pada resistor (\(R\)) dan induktor (\(X_L\)) di rangkaian AC.',
                'T' => 'Plot bidang Argand (bidang kompleks) dan vektor fasor menggunakan <strong>GeoGebra</strong>.',
                'E' => 'Menghitung impedansi total \(Z_{\text{tot}} = Z_1 + Z_2\) dan besar impedansi \(|Z|\) pada rangkaian seri.',
                'M' => '\(i^2=-1\), \(z=a+bi\), \(\bar{z}=a-bi\), \(|z|=\sqrt{a^2+b^2}\), \(\dfrac{z_1}{z_2}=\dfrac{z_1\bar{z}_2}{|z_2|^2}\), dan bentuk polar.',
            ],
            'pendahuluan' => 'Guru memantik kelas dengan persamaan \(x^2+1=0\) dan gambar osiloskop gelombang AC, menyampaikan tujuan belajar, serta mengulas vektor 2D.',
            'memahami' => 'Siswa mengeksplorasi pola pangkat \(i^1, i^2, i^3, i^4\) dan merepresentasikan \(z=a+bi\) sebagai titik/vektor pada bidang Argand.',
            'mengaplikasi' => 'Kelompok mengerjakan <strong>LKPD STEM Impedansi Rangkaian AC</strong>: menjumlahkan impedansi seri, menghitung besar impedansi \(|Z|\), dan menentukan sudut fasenya \(\theta\).',
            'merefleksi' => 'Kelompok mempresentasikan diagram fasor dan memverifikasi bahwa \(z\cdot\bar{z} = |z|^2\) selalu bernilai real.',
            'penutup' => 'Siswa merangkum operasi bilangan kompleks, mengerjakan <em>Exit Ticket</em>, dan refleksi.',
            'materi_html' => '<div class="pa-box"><strong>Ringkasan Bilangan Kompleks (\(i^2 = -1\)):</strong><br>&bull; Bentuk kartesius: \(z = a + bi\), konjugat \(\bar{z} = a - bi\), modulus \(|z| = \sqrt{a^2+b^2}\).<br>&bull; Pembagian: \(\dfrac{z_1}{z_2} = \dfrac{z_1 \cdot \bar{z}_2}{a_2^2 + b_2^2}\) &nbsp;|&nbsp; Bentuk polar: \(z = r(\cos\theta + i\sin\theta)\) dengan \(\tan\theta = \dfrac{b}{a}\).</div>',
            'contoh_html' => '<strong>Contoh STEM:</strong> Dua komponen AC seri memiliki \(Z_1 = 3 + 2i\ \Omega\) dan \(Z_2 = 1 + i\ \Omega\). Maka \(Z_{\text{tot}} = 4 + 3i\ \Omega\) dengan besar impedansi \(|Z_{\text{tot}}| = \sqrt{4^2+3^2} = 5\ \Omega\).',
            'lkpd_judul' => 'Analisis Impedansi Rangkaian Listrik Arus Bolak-Balik (AC)',
            'lkpd_tujuan' => 'Menerapkan penjumlahan, pembagian, modulus, dan bentuk polar bilangan kompleks pada rangkaian AC.',
            'lkpd_konteks' => 'Sebuah rangkaian seri terdiri dari beban \(Z_1 = 4 + 5i\ \Omega\) dan \(Z_2 = 2 + 3i\ \Omega\) yang dihubungkan ke sumber tegangan \(V = 20\text{ V}\).',
            'lkpd_tugas' => [
                'Tentukan impedansi total \(Z_{\text{tot}} = Z_1 + Z_2\) dan besarnya \(|Z_{\text{tot}}|\).',
                'Hitung arus kompleks \(I = \dfrac{V}{Z_{\text{tot}}}\) dengan mengalikan sekawan (konjugat)!',
                'Gambarkan \(Z_1, Z_2\), dan \(Z_{\text{tot}}\) pada bidang Argand dan hitung sudut fase \(\theta\)!',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Hitung \((2+3i)(1-i)\). <em>(Kunci: \(5+i\))</em></li><li>Tentukan modulus dari \(z = 6 - 8i\). <em>(Kunci: \(10\))</em></li></ol>',
            'glosarium' => [
                'Bilangan Imajiner (\(i\))' => 'Satuan imajiner yang didefinisikan oleh \(i^2 = -1\).',
                'Konjugat (\(\bar{z}\))' => 'Sekawan dari \(z=a+bi\) yaitu \(a-bi\).',
            ],
        ]),
    ],

    [
        'slug' => 'rpp-stem-matematika-kelas-11-polinomial',
        'track' => 'xi-lanjut', 'kelas' => '11', 'fase' => 'Fase F+', 'jalur' => 'Tingkat Lanjut',
        'type' => 'rpp-stem', 'semester' => 'Ganjil', 'jp' => '35 JP (7 Minggu)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 2: Polinomial (Kelas XI Tingkat Lanjut)',
        'subtitle' => '5+ Halaman A4 Lengkap: Identitas, STEM Desain Kemasan, Skenario Deep Learning, Materi, LKPD, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5+ halaman A4 standar supervisi Bab 2 Polinomial (Horner, Teorema Sisa & Faktor) berbasis PjBL–STEM desain volume kemasan karton.',
        'updated_at' => '2026-12-26', 'order' => 34, 'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Tingkat Lanjut', 'fase' => 'Fase F+', 'kelas' => 'XI', 'semester' => 'Ganjil',
            'bab' => 'Bab 2: Polinomial (Suku Banyak)', 'jp' => '35 JP (7 Minggu × 5 JP)',
            'model' => '<em>Project Based Learning</em> (PjBL) Terintegrasi <strong>STEM</strong>',
            'kompetensi_awal' => 'Operasi aljabar kuadrat dan pemfaktoran persamaan kuadrat.',
            'kode_tp' => 'ML.11.2',
            'cp' => 'Peserta didik dapat melakukan operasi aritmetika pada polinomial, pembagian, Teorema Sisa, dan Teorema Faktor.',
            'tp' => 'Peserta didik mampu melakukan pembagian polinomial (bersusun & Horner), menerapkan Teorema Sisa dan Teorema Faktor untuk menentukan akar rasional, serta memodelkan volume kemasan berbentuk kubik.',
            'iktp' => [
                'Menentukan derajat, koefisien utama, dan hasil operasi penjumlahan/perkalian polinomial.',
                'Menentukan hasil bagi \(H(x)\) dan sisa \(S(x)\) dengan metode bersusun maupun skema Horner.',
                'Menggunakan Teorema Sisa & Faktor untuk memfaktorkan polinomial berderajat 3 dan 4.',
            ],
            'pemahaman_bermakna' => 'Polinomial digunakan di bidang teknik untuk memodelkan volume struktur 3D, kurva aerodinamika bodi kendaraan, hingga interpolasi data digital.',
            'pertanyaan_pemantik' => [
                'Jika selembar karton \(20\times 16\text{ cm}\) dipotong sudutnya sebesar \(x\times x\text{ cm}\) lalu dilipat menjadi kotak terbuka, bagaimana rumus volumenya dalam \(x\)?',
                'Mengapa skema Horner jauh lebih cepat dibanding pembagian bersusun untuk mengevaluasi \(P(k)\)?',
            ],
            'stem' => [
                'S' => 'Hubungan dimensi geometris wadah terhadap kapasitas volume fluida/kemasan.',
                'T' => 'Memplot grafik kubik \(V(x) = x(20-2x)(16-2x)\) di <strong>Desmos</strong> untuk menemukan titik puncaknya.',
                'E' => 'Merancang prototipe kotak kemasan dari karton A4 yang mencapai volume target secara presisi.',
                'M' => '\(P(x) = (x-k)H(x) + S\), Teorema Sisa \(S = P(k)\), Teorema Faktor: \((x-k)\) faktor \(\iff P(k)=0\).',
            ],
            'pendahuluan' => 'Guru membawa selembar karton dan menunjukkan lipatan kotak terbuka, menanyakan ukuran potongan sudut \(x\) agar kotak memuat volume tertentu, lalu menyampaikan tujuan belajar.',
            'memahami' => 'Siswa membandingkan pembagian bersusun vs skema Horner, lalu menemukan sendiri mengapa sisa pembagian oleh \((x-k)\) selalu sama dengan \(P(k)\).',
            'mengaplikasi' => 'Kelompok mengerjakan <strong>LKPD STEM Desain Kotak Kemasan</strong>: menyusun fungsi kubik \(V(x)\), mencari akar persamaan \(V(x) = V_{\text{target}}\) memakai Teorema Faktor & Horner, dan memvalidasi di Desmos.',
            'merefleksi' => 'Kelompok mempresentasikan rancangan dimensi kotak dan mendiskusikan domain fisis \(0 < x < 8\) agar kotak valid secara teknik.',
            'penutup' => 'Siswa merangkum Teorema Sisa & Faktor, mengerjakan <em>Exit Ticket</em>, dan refleksi.',
            'materi_html' => '<div class="pa-box"><strong>Teorema Inti Polinomial:</strong><br>&bull; Algoritma Pembagian: \(P(x) = Q(x)\cdot H(x) + S(x)\) dengan \(\deg S < \deg Q\).<br>&bull; Teorema Sisa: Sisa pembagian \(P(x)\) oleh \((x-k)\) adalah \(P(k)\); oleh \((ax-b)\) adalah \(P\left(\frac{b}{a}\right)\).<br>&bull; Teorema Faktor: \((x-k)\) faktor dari \(P(x) \iff P(k) = 0\).</div>',
            'contoh_html' => '<strong>Contoh:</strong> Tentukan sisa pembagian \(P(x) = x^3 - 2x^2 + 4x - 5\) oleh \((x - 2)\).<br><strong>Penyelesaian:</strong> Menurut Teorema Sisa, \(S = P(2) = 8 - 8 + 8 - 5 = 3\).',
            'lkpd_judul' => 'Desain Rekayasa Volume Kotak Kemasan Berbasis Polinomial',
            'lkpd_tujuan' => 'Menyusun fungsi polinomial volume kotak dan menemukan ukuran potongan \(x\) menggunakan Teorema Faktor & Horner.',
            'lkpd_konteks' => 'Selembar karton berukuran \(16\text{ cm} \times 12\text{ cm}\) dipotong keempat sudutnya berbentuk persegi berukuran \(x \times x\text{ cm}\) lalu dilipat menjadi kotak tanpa tutup.',
            'lkpd_tugas' => [
                'Nyatakan fungsi volume kotak \(V(x) = x(16-2x)(12-2x)\) dalam bentuk polinomial baku!',
                'Tentukan domain fisis nilai \(x\) agar kotak dapat dibentuk.',
                'Jika diinginkan volume tepat \(V(x) = 192\text{ cm}^3\), gunakan skema Horner untuk menguji apakah \(x = 2\text{ cm}\) merupakan solusi, lalu cari solusi lain yang memenuhi domain!',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Tentukan sisa pembagian \(2x^3 - x^2 + 3x - 1\) oleh \((x-1)\). <em>(Kunci: \(3\))</em></li></ol>',
            'glosarium' => [
                'Skema Horner' => 'Metode sintetik efisien untuk membagi polinomial oleh faktor linear dan menghitung nilai \(P(k)\).',
                'Teorema Faktor' => 'Pernyataan bahwa \((x-k)\) adalah faktor dari \(P(x)\) jika dan hanya jika \(P(k)=0\).',
            ],
        ]),
    ],

    [
        'slug' => 'rpp-stem-matematika-kelas-11-matriks',
        'track' => 'xi-lanjut', 'kelas' => '11', 'fase' => 'Fase F+', 'jalur' => 'Tingkat Lanjut',
        'type' => 'rpp-stem', 'semester' => 'Ganjil & Genap', 'jp' => '45 JP (Bab 3A & 3B)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 3: Matriks, Determinan & Invers (Kelas XI Tingkat Lanjut)',
        'subtitle' => '5+ Halaman A4 Lengkap: Identitas, STEM Kriptografi & Citra Digital, Skenario Deep Learning, Materi, LKPD, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5+ halaman A4 standar supervisi Bab 3 Matriks (Operasi, Determinan, Invers, & Aplikasi SPL/Kriptografi Hill Cipher).',
        'updated_at' => '2026-12-26', 'order' => 35, 'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Tingkat Lanjut', 'fase' => 'Fase F+', 'kelas' => 'XI', 'semester' => 'Ganjil & Genap',
            'bab' => 'Bab 3: Matriks, Determinan, dan Invers Matriks', 'jp' => '45 JP (9 Minggu × 5 JP)',
            'kompetensi_awal' => 'Sistem persamaan linear dua dan tiga variabel (Fase E).',
            'kode_tp' => 'ML.11.3',
            'cp' => 'Peserta didik dapat melakukan operasi matriks, menentukan determinan dan invers matriks, serta menggunakannya untuk menyelesaikan sistem persamaan linear.',
            'tp' => 'Peserta didik mampu melakukan operasi aljabar matriks, menghitung determinan & invers matriks \(2\times 2\) dan \(3\times 3\), serta menerapkannya pada SPL dan enkripsi pesan sederhana.',
            'iktp' => [
                'Melakukan penjumlahan, pengurangan, transpose, dan perkalian matriks sesuai syarat ordonya.',
                'Menghitung determinan (Sarrus/kofaktor) dan invers matriks non-singular (\(\det A \neq 0\)).',
                'Menyelesaikan persamaan matriks \(AX=B\) dan menyandi/membaca pesan dengan matriks kunci \(2\times 2\).',
            ],
            'pemahaman_bermakna' => 'Matriks adalah bahasa utama komputasi modern—dari piksel foto digital, keamanan siber (kriptografi), hingga jaringan saraf tiruan (AI).',
            'pertanyaan_pemantik' => [
                'Bagaimana komputer menyimpan sebuah foto hitam-putih dalam bentuk kumpulan angka dan mencerahkannya sekaligus?',
                'Mengapa matriks kunci untuk enkripsi pesan wajib memiliki determinan tidak sama dengan nol?',
            ],
            'stem' => [
                'S' => 'Representasi data eksperimen multivariabel dan jaringan aliran arus/massa.',
                'T' => 'Operasi matriks &amp; invers menggunakan <strong>Spreadsheet (<code>MMULT</code>, <code>MINVERSE</code>)</strong> atau Python.',
                'E' => 'Merancang kode sandi sederhana (<em>Hill Cipher</em> \(2\times 2\)) untuk keamanan pesan digital.',
                'M' => '\(A = \begin{pmatrix}a&b\\c&d\end{pmatrix} \Rightarrow \det A = ad-bc\), \(A^{-1} = \dfrac{1}{ad-bc}\begin{pmatrix}d&-b\\-c&a\end{pmatrix}\), \(X = A^{-1}B\).',
            ],
            'pendahuluan' => 'Guru menampilkan tabel intensitas piksel gambar 4×4 dan contoh pesan tersandi, menjelaskan peran matriks dalam teknologi, lalu menyampaikan tujuan belajar.',
            'memahami' => 'Siswa mengeksplorasi aturan perkalian baris-kolom (dan mengapa \(AB \neq BA\)), lalu menurunkan rumus invers \(2\times 2\) dari syarat \(A\cdot A^{-1} = I\).',
            'mengaplikasi' => 'Kelompok mengerjakan <strong>LKPD STEM Kriptografi Matriks</strong>: mengenkripsi kata 4 huruf memakai matriks kunci \(K\) dan mendekripsinya kembali dengan \(K^{-1}\).',
            'merefleksi' => 'Kelompok bertukar pesan sandi dengan kelompok lain untuk menguji ketepatan invers; guru menekankan syarat matriks singular vs non-singular.',
            'penutup' => 'Siswa menyimpulkan sifat determinan & invers, mengerjakan <em>Exit Ticket</em>, dan refleksi.',
            'materi_html' => '<div class="pa-box"><strong>Inti Matriks \(2\times 2\):</strong> Untuk \(A=\begin{pmatrix}a&b\\c&d\end{pmatrix}\), \(\det(A)=ad-bc\). Jika \(\det(A)\neq 0\), maka \(A^{-1}=\dfrac{1}{ad-bc}\begin{pmatrix}d&-b\\-c&a\end{pmatrix}\). Penyelesaian SPL \(AX=B\) adalah \(X=A^{-1}B\).</div>',
            'contoh_html' => '<strong>Contoh:</strong> Jika \(A=\begin{pmatrix}3&2\\4&3\end{pmatrix}\), maka \(\det(A)=9-8=1\), sehingga \(A^{-1}=\begin{pmatrix}3&-2\\-4&3\end{pmatrix}\).',
            'lkpd_judul' => 'Enkripsi & Dekripsi Pesan Digital dengan Invers Matriks 2×2',
            'lkpd_tujuan' => 'Menggunakan perkalian matriks dan invers matriks \(2\times 2\) untuk menyandikan dan membaca kembali pesan.',
            'lkpd_konteks' => 'Gunakan kode huruf \(A=1, B=2, \dots, Z=26\) dan matriks kunci \(K = \begin{pmatrix}2&1\\3&2\end{pmatrix}\).',
            'lkpd_tugas' => [
                'Ubah kata <strong>"MATH"</strong> menjadi matriks pesan \(P\) berordo \(2\times 2\) (kolom 1: M, A; kolom 2: T, H).',
                'Hitung matriks sandi \(C = K \cdot P\).',
                'Tentukan determinan dan invers \(K^{-1}\), lalu buktikan bahwa \(K^{-1} \cdot C\) mengembalikan kata asli "MATH"!',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Tentukan invers dari \(\begin{pmatrix}5&2\\2&1\end{pmatrix}\). <em>(Kunci: \(\begin{pmatrix}1&-2\\-2&5\end{pmatrix}\))</em></li></ol>',
            'glosarium' => [
                'Matriks Non-Singular' => 'Matriks persegi yang determinannya tidak nol sehingga memiliki invers.',
                'Matriks Identitas (\(I\))' => 'Matriks persegi dengan elemen diagonal utama 1 dan lainnya 0.',
            ],
        ]),
    ],

    [
        'slug' => 'rpp-stem-matematika-kelas-11-transformasi-geometri',
        'track' => 'xi-lanjut', 'kelas' => '11', 'fase' => 'Fase F+', 'jalur' => 'Tingkat Lanjut',
        'type' => 'rpp-stem', 'semester' => 'Genap', 'jp' => '30 JP (6 Minggu)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 4: Transformasi Geometri Matriks (Kelas XI Tingkat Lanjut)',
        'subtitle' => '5+ Halaman A4 Lengkap: Identitas, STEM Grafika Komputer 2D & Batik, Skenario Deep Learning, Materi, LKPD, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5+ halaman A4 standar supervisi Bab 4 Transformasi Geometri dan Komposisinya berbasis Matriks dengan proyek STEM desain grafika 2D & motif batik.',
        'updated_at' => '2026-12-26', 'order' => 36, 'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Tingkat Lanjut', 'fase' => 'Fase F+', 'kelas' => 'XI', 'semester' => 'Genap',
            'bab' => 'Bab 4: Transformasi Geometri dan Komposisinya', 'jp' => '30 JP (6 Minggu × 5 JP)',
            'model' => '<em>Project Based Learning</em> (PjBL) Terintegrasi <strong>STEM</strong>',
            'kompetensi_awal' => 'Perkalian matriks \(2\times 2\) dan koordinat Kartesius.',
            'kode_tp' => 'ML.11.4',
            'cp' => 'Peserta didik dapat melakukan operasi transformasi geometri dan komposisinya menggunakan matriks.',
            'tp' => 'Peserta didik mampu menyatakan translasi, refleksi, rotasi, dan dilatasi dalam bentuk matriks, menentukan bayangan titik/kurva dari komposisi transformasi, dan menerapkannya pada desain grafika 2D.',
            'iktp' => [
                'Menentukan bayangan titik \((x,y)\) oleh translasi, refleksi, rotasi sudut \(\theta\), dan dilatasi faktor \(k\).',
                'Menentukan matriks komposisi \(T_2 \circ T_1 = M_2 \cdot M_1\) (urutan perkalian dari kanan ke kiri).',
                'Menghitung luas bangun hasil transformasi menggunakan \(L\' = |\det M| \cdot L\).',
            ],
            'pemahaman_bermakna' => 'Setiap animasi game, rotasi objek di aplikasi desain grafis, dan pola simetri motif batik Nusantara digerakkan oleh perkalian matriks transformasi geometri.',
            'pertanyaan_pemantik' => [
                'Bagaimana komputer memutar karakter game sebesar \(90^\circ\) lalu memperbesarnya 2 kali dalam seperseribu detik?',
                'Apakah merotasi objek dulu lalu mencerminkannya menghasilkan posisi akhir yang sama jika urutannya dibalik?',
            ],
            'stem' => [
                'S' => 'Simetri struktur kristal dan pola cermin/rotasi di alam.',
                'T' => 'Menerapkan transformasi matriks interaktif pada poligon 2D di <strong>GeoGebra</strong>.',
                'E' => 'Merancang pola motif batik/logo simetris menggunakan komposisi refleksi &amp; rotasi.',
                'M' => 'Rotasi \(R_\theta=\begin{pmatrix}\cos\theta&-\sin\theta\\\sin\theta&\cos\theta\end{pmatrix}\), Dilatasi \(kI\), Komposisi \(M_2 M_1\), Luas \(|\det M|\cdot L\).',
            ],
            'pendahuluan' => 'Guru menampilkan motif batik geometris dan animasi rotasi objek 2D, mengaitkannya dengan perkalian matriks yang baru dipelajari, dan menyampaikan tujuan proyek.',
            'memahami' => 'Siswa menemukan matriks refleksi (terhadap sumbu-\(X\), sumbu-\(Y\), garis \(y=x\)) dan rotasi \(90^\circ, 180^\circ\) dengan mengamati bayangan vektor basis \((1,0)\) dan \((0,1)\).',
            'mengaplikasi' => 'Kelompok mengerjakan <strong>LKPD STEM Desain Grafika 2D</strong>: mentransformasikan segitiga motif dengan rotasi \(90^\circ\) dilanjutkan dilatasi \(k=2\) serta menghitung luas bayangannya.',
            'merefleksi' => 'Kelompok mempresentasikan visualisasi GeoGebra dan menyimpulkan efek urutan komposisi \(M_2 M_1\) vs \(M_1 M_2\).',
            'penutup' => 'Siswa merangkum tabel matriks transformasi, mengerjakan <em>Exit Ticket</em>, dan refleksi.',
            'materi_html' => '<div class="pa-box"><strong>Matriks Transformasi Utama:</strong><br>&bull; Refleksi sumbu-\(X\): \(\begin{pmatrix}1&0\\0&-1\end{pmatrix}\) &nbsp;|&nbsp; sumbu-\(Y\): \(\begin{pmatrix}-1&0\\0&1\end{pmatrix}\) &nbsp;|&nbsp; \(y=x\): \(\begin{pmatrix}0&1\\1&0\end{pmatrix}\)<br>&bull; Rotasi \(+90^\circ\): \(\begin{pmatrix}0&-1\\1&0\end{pmatrix}\) &nbsp;|&nbsp; Dilatasi \(k\): \(\begin{pmatrix}k&0\\0&k\end{pmatrix}\) &nbsp;|&nbsp; Luas bayangan: \(L\' = |\det M| \cdot L\).</div>',
            'contoh_html' => '<strong>Contoh:</strong> Titik \(P(3, 2)\) dirotasi \(+90^\circ\) pusat \(O(0,0)\): \(\begin{pmatrix}0&-1\\1&0\end{pmatrix}\begin{pmatrix}3\\2\end{pmatrix} = \begin{pmatrix}-2\\3\end{pmatrix}\).',
            'lkpd_judul' => 'Transformasi Grafika Komputer 2D & Motif Simetri',
            'lkpd_tujuan' => 'Menghitung koordinat dan luas bayangan bangun datar akibat komposisi transformasi matriks.',
            'lkpd_konteks' => 'Sebuah segitiga motif memiliki titik sudut \(A(1,1)\), \(B(4,1)\), dan \(C(1,3)\). Desainer menerapkan rotasi \(+90^\circ\) pusat \(O\), dilanjutkan dilatasi faktor \(k=2\).',
            'lkpd_tugas' => [
                'Tentukan matriks komposisi tunggal \(M = M_{\text{dilatasi}} \cdot M_{\text{rotasi}}\).',
                'Hitung koordinat bayangan \(A\', B\', C\'\) dan gambar keduanya pada bidang Kartesius/GeoGebra.',
                'Buktikan bahwa luas \(\triangle A\'B\'C\' = |\det M| \times \text{Luas } \triangle ABC\)!',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Tentukan bayangan titik \((4,-1)\) oleh refleksi terhadap garis \(y=x\). <em>(Kunci: \((-1,4)\))</em></li></ol>',
            'glosarium' => [
                'Komposisi Transformasi' => 'Penerapan dua atau lebih transformasi secara berurutan; matriksnya dikalikan dari kanan ke kiri (\(M_2 M_1\)).',
                'Dilatasi' => 'Transformasi penskalaan yang memperbesar atau memperkecil bangun dengan faktor skala \(k\).',
            ],
        ]),
    ],

    [
        'slug' => 'asesmen-sumatif-kelas-11-lanjut',
        'track' => 'xi-lanjut', 'kelas' => '11', 'fase' => 'Fase F+', 'jalur' => 'Tingkat Lanjut',
        'type' => 'asesmen', 'semester' => 'Ganjil & Genap', 'jp' => 'Sumatif + Kisi-Kisi & Kunci',
        'title' => 'Paket Asesmen Sumatif + Kisi-Kisi, Kunci & Rubrik — Matematika Tingkat Lanjut Kelas XI',
        'subtitle' => 'Bilangan Kompleks, Polinomial, Matriks, & Transformasi Geometri (4 PG + 3 Uraian STEM)',
        'summary' => 'Naskah ulangan komprehensif Kelas XI Matematika Tingkat Lanjut lengkap Kisi-Kisi C1–C6, Kunci Jawaban terverifikasi, dan Pedoman Penskoran.',
        'updated_at' => '2026-12-26', 'order' => 37, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">A. Naskah Asesmen Sumatif (Matematika Tingkat Lanjut Kelas XI / Fase F+)</h2>
<p><strong>Nama:</strong> .................................................... &nbsp; <strong>Kelas:</strong> XI-..... &nbsp; <strong>Waktu:</strong> 90 Menit &nbsp; <strong>Nilai:</strong> [ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ]</p>
<ol class="pa-q-list">
  <li><strong>(Bilangan Kompleks)</strong> Hasil dari \((3 + 2i)(2 - i)\) adalah ....<br>
    A. \(4 + i\) &nbsp;&nbsp; B. \(6 - 2i\) &nbsp;&nbsp; C. \(8 + i\) &nbsp;&nbsp; D. \(8 - i\) &nbsp;&nbsp; E. \(4 - 7i\)</li>
  <li><strong>(Polinomial)</strong> Sisa pembagian \(P(x) = x^3 - 3x^2 + 5x - 2\) oleh \((x - 2)\) adalah ....<br>
    A. \(2\) &nbsp;&nbsp; B. \(4\) &nbsp;&nbsp; C. \(6\) &nbsp;&nbsp; D. \(8\) &nbsp;&nbsp; E. \(10\)</li>
  <li><strong>(Matriks)</strong> Determinan matriks \(A = \begin{pmatrix}4 & 3 \\ 2 & 5\end{pmatrix}\) adalah ....<br>
    A. \(10\) &nbsp;&nbsp; B. \(14\) &nbsp;&nbsp; C. \(18\) &nbsp;&nbsp; D. \(20\) &nbsp;&nbsp; E. \(26\)</li>
  <li><strong>(Transformasi)</strong> Bayangan titik \(P(2, -5)\) oleh rotasi \(+90^\circ\) berpusat di \(O(0,0)\) adalah ....<br>
    A. \((-5, 2)\) &nbsp;&nbsp; B. \((5, 2)\) &nbsp;&nbsp; C. \((-5, -2)\) &nbsp;&nbsp; D. \((5, -2)\) &nbsp;&nbsp; E. \((-2, 5)\)</li>
  <li><strong>(Uraian STEM — Skor 20)</strong> Impedansi dua beban seri adalah \(Z_1 = 5 + 4i\ \Omega\) dan \(Z_2 = 7 + i\ \Omega\). Tentukan impedansi total \(Z_{\text{tot}}\) dan besar impedansinya \(|Z_{\text{tot}}|\)!</li>
  <li><strong>(Uraian — Skor 20)</strong> Tentukan nilai \(k\) agar \((x - 1)\) merupakan faktor dari \(P(x) = 2x^3 + kx^2 - 5x + 1\), kemudian tentukan hasil baginya!</li>
  <li><strong>(Uraian — Skor 20)</strong> Sebuah persegi luasnya \(6\text{ cm}^2\) ditransformasikan oleh matriks \(M = \begin{pmatrix}3 & 1 \\ 1 & 2\end{pmatrix}\). Tentukan luas bayangannya!</li>
</ol>
<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN KHUSUS GURU: KISI-KISI &amp; KUNCI JAWABAN</h2>
<p><strong>Kunci PG (Skor 10/soal):</strong> <strong>1. C</strong> (\(6-3i+4i+2=8+i\)) &nbsp;|&nbsp; <strong>2. B</strong> (\(8-12+10-2=4\)) &nbsp;|&nbsp; <strong>3. B</strong> (\(20-6=14\)) &nbsp;|&nbsp; <strong>4. B</strong> (\((-y,x)=(5,2)\)).</p>
<p><strong>Pedoman Uraian:</strong></p>
<ul>
  <li><strong>No. 5 (20 poin):</strong> \(Z_{\text{tot}} = 12 + 5i\ \Omega\) [10]; \(|Z_{\text{tot}}| = \sqrt{12^2 + 5^2} = 13\ \Omega\) [10].</li>
  <li><strong>No. 6 (20 poin):</strong> \(P(1)=0 \Rightarrow 2+k-5+1=0 \Rightarrow k=2\) [10]; hasil bagi \(2x^2 + 4x - 1\) [10].</li>
  <li><strong>No. 7 (20 poin):</strong> \(\det(M) = 6 - 1 = 5\) [10]; Luas bayangan \(= |5| \times 6 = 30\text{ cm}^2\) [10].</li>
</ul>
HTML
    ],
];
