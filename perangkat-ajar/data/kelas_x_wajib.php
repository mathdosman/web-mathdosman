<?php
/**
 * perangkat-ajar/data/kelas_x_wajib.php
 * Perangkat Ajar Lengkap Kelas X (Fase E — Matematika Wajib)
 * Kurikulum Merdeka (CP BSKAP 2024) + Pembelajaran Mendalam (Deep Learning) & STEM.
 */

declare(strict_types=1);

return [
    [
        'slug' => 'cp-tp-matematika-kelas-10-fase-e',
        'track' => 'x-wajib',
        'kelas' => '10',
        'fase' => 'Fase E',
        'jalur' => 'Wajib',
        'type' => 'cp-tp',
        'semester' => 'Ganjil & Genap',
        'jp' => '108 JP / Tahun',
        'title' => 'CP Resmi Fase E & Penjabaran Tujuan Pembelajaran (TP) Matematika Kelas X',
        'subtitle' => 'Pemetaan Elemen, Capaian Pembelajaran (BSKAP 2024), Kompetensi, Lingkup Materi, dan Kode TP M.10.1–M.10.10',
        'summary' => 'Dokumen fondasi kurikulum Kelas X yang menjabarkan CP resmi Fase E pada seluruh elemen (Bilangan, Aljabar & Fungsi, Geometri, Analisis Data & Peluang) menjadi 10 Tujuan Pembelajaran operasional siap pakai.',
        'updated_at' => '2026-12-26',
        'order' => 1,
        'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">A. Rasional &amp; Karakteristik Mata Pelajaran Matematika Fase E</h2>
<p>Matematika Fase E (Kelas X SMA/MA) membekali peserta didik dengan kemampuan bernalar kritis, pemodelan matematis, serta pemecahan masalah nyata lintas disiplin <strong>STEM (Science, Technology, Engineering, Mathematics)</strong>. Pembelajaran diarahkan pada <strong>Pembelajaran Mendalam (Deep Learning)</strong> yang berkesadaran (<em>mindful</em>), bermakna (<em>meaningful</em>), dan menggembirakan (<em>joyful</em>) untuk menumbuhkan 8 Dimensi Profil Lulusan.</p>

<h2 class="pa-sec">B. Capaian Pembelajaran (CP) Resmi Fase E &amp; Penjabaran Tujuan Pembelajaran (TP)</h2>
<table class="pa-table">
  <thead>
    <tr>
      <th style="width:13%">Elemen</th>
      <th style="width:34%">Capaian Pembelajaran (CP) Fase E</th>
      <th style="width:9%">Kode TP</th>
      <th style="width:30%">Rumusan Tujuan Pembelajaran (TP)</th>
      <th style="width:14%">Lingkup Materi</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td rowspan="2"><strong>Bilangan</strong></td>
      <td rowspan="2">Peserta didik dapat menggeneralisasi sifat-sifat bilangan berpangkat (termasuk bilangan pangkat pecahan), menerapkan barisan dan deret aritmetika dan geometri, termasuk masalah yang terkait bunga tunggal dan bunga majemuk.</td>
      <td class="text-center"><strong>M.10.1</strong></td>
      <td>Menggeneralisasi sifat-sifat eksponen (termasuk pangkat pecahan/bentuk akar) serta logaritma, dan menggunakannya untuk memodelkan fenomena pertumbuhan/peluruhan STEM.</td>
      <td>Eksponen, Bentuk Akar, &amp; Logaritma</td>
    </tr>
    <tr>
      <td class="text-center"><strong>M.10.2</strong></td>
      <td>Menentukan pola, suku ke-\(n\), dan jumlah \(n\) suku pertama barisan dan deret aritmetika maupun geometri, serta menyelesaikan masalah bunga tunggal, bunga majemuk, dan anuitas.</td>
      <td>Barisan &amp; Deret (Aritmetika &amp; Geometri)</td>
    </tr>
    <tr>
      <td rowspan="3"><strong>Aljabar dan Fungsi</strong></td>
      <td rowspan="3">Peserta didik dapat menyelesaikan masalah yang berkaitan dengan sistem persamaan linear tiga variabel dan sistem pertidaksamaan linear dua variabel; menyelesaikan masalah yang berkaitan dengan persamaan dan fungsi kuadrat, serta persamaan eksponensial dan fungsi eksponensial.</td>
      <td class="text-center"><strong>M.10.3</strong></td>
      <td>Menyusun model matematika dan menyelesaikan masalah kontekstual yang berkaitan dengan Sistem Persamaan Linear Tiga Variabel (SPLTV).</td>
      <td>SPLTV</td>
    </tr>
    <tr>
      <td class="text-center"><strong>M.10.4</strong></td>
      <td>Menentukan daerah himpunan penyelesaian Sistem Pertidaksamaan Linear Dua Variabel (SPtLDV) dan menggunakannya pada optimasi sederhana.</td>
      <td>SPtLDV &amp; Optimasi</td>
    </tr>
    <tr>
      <td class="text-center"><strong>M.10.5</strong></td>
      <td>Menganalisis karakteristik persamaan dan fungsi kuadrat (titik puncak, sumbu simetri, diskriminan) serta fungsi eksponensial untuk pemodelan lintasan/pertumbuhan.</td>
      <td>Persamaan &amp; Fungsi Kuadrat, Fungsi Eksponensial</td>
    </tr>
    <tr>
      <td rowspan="2"><strong>Geometri</strong></td>
      <td rowspan="2">Peserta didik dapat menyelesaikan permasalahan segitiga siku-siku yang melibatkan perbandingan trigonometri dan aplikasinya, serta operasi vektor pada bidang.</td>
      <td class="text-center"><strong>M.10.6</strong></td>
      <td>Menyatakan besaran fisis sebagai vektor pada bidang, melakukan operasi aljabar dan geometris vektor, serta menerapkannya pada masalah gaya dan navigasi.</td>
      <td>Vektor &amp; Operasinya</td>
    </tr>
    <tr>
      <td class="text-center"><strong>M.10.7</strong></td>
      <td>Menentukan nilai perbandingan trigonometri (\(\sin, \cos, \tan\)) pada segitiga siku-siku dan sudut istimewa, serta menerapkannya untuk mengukur tinggi/jarak (klinometer).</td>
      <td>Perbandingan Trigonometri Dasar</td>
    </tr>
    <tr>
      <td rowspan="3"><strong>Analisis Data dan Peluang</strong></td>
      <td rowspan="3">Peserta didik dapat merepresentasikan dan menginterpretasi data dengan cara menentukan jangkauan kuartil dan interkuartil, membuat dan menginterpretasi diagram kotak-garis (<em>box plot</em>) dan histogram, serta menjelaskan peluang dan frekuensi harapan dari kejadian majemuk (saling bebas dan saling lepas).</td>
      <td class="text-center"><strong>M.10.8</strong></td>
      <td>Menyajikan data berkelompok dalam histogram dan <em>box plot</em>, serta menghitung ukuran pemusatan (mean, median, modus) untuk menafsirkan data ilmiah.</td>
      <td>Statistika: Penyajian &amp; Pemusatan Data</td>
    </tr>
    <tr>
      <td class="text-center"><strong>M.10.9</strong></td>
      <td>Menghitung dan membandingkan ukuran letak (kuartil, persentil) serta ukuran penyebaran (jangkauan, jangkauan interkuartil, simpangan baku) dari dua kelompok data.</td>
      <td>Statistika: Letak &amp; Penyebaran Data</td>
    </tr>
    <tr>
      <td class="text-center"><strong>M.10.10</strong></td>
      <td>Menentukan ruang sampel, peluang kejadian majemuk (saling lepas dan tidak saling lepas), serta frekuensi harapan dalam pengambilan keputusan berbasis data.</td>
      <td>Peluang Kejadian Majemuk</td>
    </tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'atp-matematika-kelas-10-fase-e',
        'track' => 'x-wajib',
        'kelas' => '10',
        'fase' => 'Fase E',
        'jalur' => 'Wajib',
        'type' => 'atp',
        'semester' => 'Ganjil & Genap',
        'jp' => '108 JP / Tahun',
        'title' => 'Alur Tujuan Pembelajaran (ATP) Matematika Kelas X (Fase E) Berbasis STEM',
        'subtitle' => 'Urutan Logis TP Semester 1 & 2, Alokasi JP, 8 Dimensi Profil Lulusan, dan Konteks Proyek STEM',
        'summary' => 'Alur Tujuan Pembelajaran (ATP) lengkap 1 tahun pelajaran (108 JP) yang langsung diturunkan dari CP–TP Fase E dan menjadi dasar penyusunan Prota, Promes, serta RPP STEM.',
        'updated_at' => '2026-12-26',
        'order' => 2,
        'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">Alur Tujuan Pembelajaran (ATP) — Matematika Wajib Kelas X (Fase E)</h2>
<p><strong>Total Alokasi Waktu:</strong> 108 JP per tahun (3 JP/minggu &times; 36 minggu efektif). Setiap TP dilengkapi konteks integrasi <strong>STEM</strong> dan <strong>8 Dimensi Profil Lulusan</strong>.</p>
<table class="pa-table">
  <thead>
    <tr>
      <th style="width:6%">Sem</th>
      <th style="width:8%">Kode</th>
      <th style="width:31%">Tujuan Pembelajaran (TP)</th>
      <th style="width:7%">JP</th>
      <th style="width:22%">Dimensi Profil Lulusan</th>
      <th style="width:26%">Konteks Integrasi STEM</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td class="text-center" rowspan="5"><strong>1<br>(Ganjil)</strong><br>54 JP</td>
      <td class="text-center"><strong>M.10.1</strong></td>
      <td>Menggeneralisasi sifat eksponen, bentuk akar, dan logaritma serta memodelkan pertumbuhan/peluruhan.</td>
      <td class="text-center">15</td>
      <td>Penalaran Kritis, Kreativitas, Kemandirian</td>
      <td><em>Science:</em> pertumbuhan koloni bakteri &amp; skala Richter; <em>Tech:</em> kurva eksponensial GeoGebra/Desmos.</td>
    </tr>
    <tr>
      <td class="text-center"><strong>M.10.2</strong></td>
      <td>Menerapkan barisan &amp; deret aritmetika/geometri termasuk bunga tunggal &amp; majemuk.</td>
      <td class="text-center">12</td>
      <td>Penalaran Kritis, Kemandirian, Kewargaan</td>
      <td><em>Tech/Math:</em> simulasi tabungan bunga majemuk &amp; depresiasi nilai alat menggunakan Spreadsheet.</td>
    </tr>
    <tr>
      <td class="text-center"><strong>M.10.6</strong></td>
      <td>Menyatakan vektor bidang, melakukan operasi vektor, dan menerapkannya pada gaya/navigasi.</td>
      <td class="text-center">9</td>
      <td>Penalaran Kritis, Kolaborasi</td>
      <td><em>Science/Eng:</em> resultan gaya jembatan rangka &amp; arah lintasan perahu terhadap arus sungai.</td>
    </tr>
    <tr>
      <td class="text-center"><strong>M.10.7</strong></td>
      <td>Menggunakan perbandingan trigonometri segitiga siku-siku untuk pengukuran tak langsung.</td>
      <td class="text-center">12</td>
      <td>Kolaborasi, Kreativitas, Komunikasi</td>
      <td><em>Engineering:</em> merancang klinometer sederhana untuk mengukur tinggi tiang bendera/gedung sekolah.</td>
    </tr>
    <tr>
      <td class="text-center"><strong>STS/SAS</strong></td>
      <td>Asesmen Sumatif Tengah Semester (STS), Sumatif Akhir Semester (SAS), &amp; Remidi/Pengayaan.</td>
      <td class="text-center">6</td>
      <td>Kemandirian, Keimanan &amp; Ketakwaan (Jujur)</td>
      <td>Evaluasi berbasis soal kontekstual literasi numerasi &amp; STEM.</td>
    </tr>
    <tr>
      <td class="text-center" rowspan="6"><strong>2<br>(Genap)</strong><br>54 JP</td>
      <td class="text-center"><strong>M.10.3</strong></td>
      <td>Memodelkan dan menyelesaikan masalah kontekstual SPLTV.</td>
      <td class="text-center">9</td>
      <td>Penalaran Kritis, Kolaborasi</td>
      <td><em>Science/Eng:</em> komposisi campuran nutrisi hidroponik / bahan bangunan 3 komponen.</td>
    </tr>
    <tr>
      <td class="text-center"><strong>M.10.4</strong></td>
      <td>Menentukan daerah penyelesaian SPtLDV &amp; optimasi sederhana.</td>
      <td class="text-center">9</td>
      <td>Penalaran Kritis, Kreativitas</td>
      <td><em>Engineering:</em> optimasi kapasitas muat &amp; biaya produksi UMKM dengan grafik digital.</td>
    </tr>
    <tr>
      <td class="text-center"><strong>M.10.5</strong></td>
      <td>Menganalisis persamaan &amp; fungsi kuadrat serta fungsi eksponensial.</td>
      <td class="text-center">12</td>
      <td>Penalaran Kritis, Kreativitas, Komunikasi</td>
      <td><em>Science/Eng:</em> lintasan gerak parabola roket air / lengkungan jembatan busur.</td>
    </tr>
    <tr>
      <td class="text-center"><strong>M.10.8</strong></td>
      <td>Menyajikan histogram, <em>box plot</em>, dan ukuran pemusatan data berkelompok.</td>
      <td class="text-center">9</td>
      <td>Penalaran Kritis, Komunikasi</td>
      <td><em>Tech:</em> pengolahan data tinggi badan / suhu harian sekolah via Spreadsheet/Desmos.</td>
    </tr>
    <tr>
      <td class="text-center"><strong>M.10.9 &amp; M.10.10</strong></td>
      <td>Menganalisis ukuran penyebaran data &amp; menentukan peluang kejadian majemuk.</td>
      <td class="text-center">9</td>
      <td>Penalaran Kritis, Kewargaan, Kolaborasi</td>
      <td><em>Science/Math:</em> uji reliabilitas data eksperimen &amp; simulasi peluang berbasis data.</td>
    </tr>
    <tr>
      <td class="text-center"><strong>STS/SAS</strong></td>
      <td>Asesmen Sumatif Tengah Semester (STS), Sumatif Akhir Tahun (SAT), &amp; Remidi/Pengayaan.</td>
      <td class="text-center">6</td>
      <td>Kemandirian, Jujur</td>
      <td>Evaluasi komprehensif capaian Fase E.</td>
    </tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'prota-matematika-kelas-10-wajib',
        'track' => 'x-wajib',
        'kelas' => '10',
        'fase' => 'Fase E',
        'jalur' => 'Wajib',
        'type' => 'prota',
        'semester' => 'Ganjil & Genap',
        'jp' => '108 JP / Tahun',
        'title' => 'Program Tahunan (Prota) Matematika Wajib Kelas X (Fase E)',
        'subtitle' => 'Alokasi Waktu Resmi 108 JP (36 Minggu Efektif) Semester Ganjil & Genap',
        'summary' => 'Program Tahunan (Prota) siap cetak A4 dengan rincian alokasi JP per TP/bab, subtotal per semester, dan blok pengesahan Kepala Sekolah & Guru.',
        'updated_at' => '2026-12-26',
        'order' => 3,
        'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">Program Tahunan (Prota) — Matematika Kelas X (Fase E)</h2>
<p><strong>Alokasi Kurikulum Merdeka:</strong> 3 JP per minggu &times; 36 minggu efektif = <strong>108 JP / Tahun Pelajaran</strong> (Intrakurikuler).</p>
<table class="pa-table">
  <thead>
    <tr>
      <th style="width:10%">Semester</th>
      <th style="width:10%">Kode TP</th>
      <th style="width:52%">Unit Pembelajaran / Pokok Bahasan</th>
      <th style="width:12%">Alokasi JP</th>
      <th style="width:16%">Keterangan</th>
    </tr>
  </thead>
  <tbody>
    <tr><td class="text-center" rowspan="6"><strong>Ganjil<br>(Sem 1)</strong></td><td class="text-center">M.10.1</td><td>Bab 1: Eksponen, Bentuk Akar, dan Logaritma</td><td class="text-center">15 JP</td><td>Termasuk Sumatif 1</td></tr>
    <tr><td class="text-center">M.10.2</td><td>Bab 2: Barisan dan Deret (Aritmetika, Geometri, Bunga Majemuk)</td><td class="text-center">12 JP</td><td>Termasuk Sumatif 2</td></tr>
    <tr><td class="text-center">STS</td><td>Asesmen Sumatif Tengah Semester Ganjil &amp; Refleksi</td><td class="text-center">3 JP</td><td>Pekan ke-10</td></tr>
    <tr><td class="text-center">M.10.6</td><td>Bab 3: Vektor dan Operasinya pada Bidang</td><td class="text-center">9 JP</td><td>Termasuk Sumatif 3</td></tr>
    <tr><td class="text-center">M.10.7</td><td>Bab 4: Perbandingan Trigonometri Dasar &amp; Aplikasi Klinometer</td><td class="text-center">12 JP</td><td>Termasuk Proyek STEM</td></tr>
    <tr><td class="text-center">SAS</td><td>Asesmen Sumatif Akhir Semester Ganjil &amp; Remidi/Pengayaan</td><td class="text-center">3 JP</td><td>Pekan ke-18</td></tr>
    <tr class="pa-row-total"><td colspan="3" class="text-end"><strong>Jumlah Jam Pelajaran Semester Ganjil</strong></td><td class="text-center"><strong>54 JP</strong></td><td><strong>18 Minggu Efektif</strong></td></tr>

    <tr><td class="text-center" rowspan="7"><strong>Genap<br>(Sem 2)</strong></td><td class="text-center">M.10.3</td><td>Bab 5: Sistem Persamaan Linear Tiga Variabel (SPLTV)</td><td class="text-center">9 JP</td><td>Termasuk Sumatif 5</td></tr>
    <tr><td class="text-center">M.10.4</td><td>Bab 6: Sistem Pertidaksamaan Linear Dua Variabel (SPtLDV)</td><td class="text-center">9 JP</td><td>Termasuk Sumatif 6</td></tr>
    <tr><td class="text-center">STS</td><td>Asesmen Sumatif Tengah Semester Genap &amp; Refleksi</td><td class="text-center">3 JP</td><td>Pekan ke-9</td></tr>
    <tr><td class="text-center">M.10.5</td><td>Bab 7: Persamaan &amp; Fungsi Kuadrat serta Fungsi Eksponensial</td><td class="text-center">12 JP</td><td>Termasuk Proyek STEM</td></tr>
    <tr><td class="text-center">M.10.8–9</td><td>Bab 8: Statistika (Histogram, Box Plot, Pemusatan &amp; Penyebaran)</td><td class="text-center">12 JP</td><td>Termasuk Sumatif 8</td></tr>
    <tr><td class="text-center">M.10.10</td><td>Bab 9: Peluang Kejadian Majemuk &amp; Frekuensi Harapan</td><td class="text-center">6 JP</td><td>Termasuk Sumatif 9</td></tr>
    <tr><td class="text-center">SAT</td><td>Asesmen Sumatif Akhir Tahun (SAT) &amp; Remidi/Pengayaan</td><td class="text-center">3 JP</td><td>Pekan ke-18</td></tr>
    <tr class="pa-row-total"><td colspan="3" class="text-end"><strong>Jumlah Jam Pelajaran Semester Genap</strong></td><td class="text-center"><strong>54 JP</strong></td><td><strong>18 Minggu Efektif</strong></td></tr>
    <tr class="pa-row-grand"><td colspan="3" class="text-end"><strong>TOTAL ALOKASI WAKTU 1 TAHUN PELAJARAN</strong></td><td class="text-center"><strong>108 JP</strong></td><td><strong>36 Minggu Efektif</strong></td></tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'promes-matematika-kelas-10-wajib',
        'track' => 'x-wajib',
        'kelas' => '10',
        'fase' => 'Fase E',
        'jalur' => 'Wajib',
        'type' => 'promes',
        'semester' => 'Ganjil & Genap',
        'jp' => '54 JP + 54 JP',
        'title' => 'Program Semester (Promes) Ganjil & Genap Matematika Kelas X',
        'subtitle' => 'Matriks Distribusi Mingguan Juli–Desember & Januari–Juni (3 JP/Minggu)',
        'summary' => 'Program Semester (Promes) Ganjil dan Genap berbentuk matriks mingguan siap pakai untuk administrasi mengajar dan supervisi akademik.',
        'updated_at' => '2026-12-26',
        'order' => 4,
        'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">A. Program Semester Ganjil (Juli – Desember · 54 JP)</h2>
<table class="pa-table pa-table-compact">
  <thead>
    <tr>
      <th rowspan="2" style="width:9%">Kode</th>
      <th rowspan="2" style="width:35%">Pokok Bahasan / Kegiatan</th>
      <th rowspan="2" style="width:7%">JP</th>
      <th colspan="3">Jul</th>
      <th colspan="4">Agu</th>
      <th colspan="4">Sep</th>
      <th colspan="4">Okt</th>
      <th colspan="4">Nov</th>
      <th colspan="2">Des</th>
    </tr>
    <tr>
      <th>3</th><th>4</th><th>5</th>
      <th>1</th><th>2</th><th>3</th><th>4</th>
      <th>1</th><th>2</th><th>3</th><th>4</th>
      <th>1</th><th>2</th><th>3</th><th>4</th>
      <th>1</th><th>2</th><th>3</th><th>4</th>
      <th>1</th><th>2</th>
    </tr>
  </thead>
  <tbody class="text-center">
    <tr><td><strong>M.10.1</strong></td><td class="text-start">Eksponen, Bentuk Akar &amp; Logaritma</td><td>15</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>M.10.2</strong></td><td class="text-start">Barisan, Deret &amp; Bunga Majemuk</td><td>12</td><td></td><td></td><td></td><td></td><td></td><td>3</td><td>3</td><td>3</td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>STS</strong></td><td class="text-start">Sumatif Tengah Semester Ganjil</td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>M.10.6</strong></td><td class="text-start">Vektor &amp; Operasinya pada Bidang</td><td>9</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>3</td><td>3</td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>M.10.7</strong></td><td class="text-start">Trigonometri Dasar &amp; Proyek Klinometer</td><td>12</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>3</td><td>3</td><td>3</td><td>3</td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>SAS</strong></td><td class="text-start">Sumatif Akhir Semester &amp; Remidi</td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>3</td><td>C</td></tr>
  </tbody>
</table>

<h2 class="pa-sec">B. Program Semester Genap (Januari – Juni · 54 JP)</h2>
<table class="pa-table pa-table-compact">
  <thead>
    <tr>
      <th rowspan="2" style="width:9%">Kode</th>
      <th rowspan="2" style="width:35%">Pokok Bahasan / Kegiatan</th>
      <th rowspan="2" style="width:7%">JP</th>
      <th colspan="4">Jan</th>
      <th colspan="4">Feb</th>
      <th colspan="3">Mar</th>
      <th colspan="3">Apr</th>
      <th colspan="4">Mei</th>
      <th colspan="2">Jun</th>
    </tr>
    <tr>
      <th>1</th><th>2</th><th>3</th><th>4</th>
      <th>1</th><th>2</th><th>3</th><th>4</th>
      <th>1</th><th>2</th><th>3</th>
      <th>2</th><th>3</th><th>4</th>
      <th>1</th><th>2</th><th>3</th><th>4</th>
      <th>1</th><th>2</th>
    </tr>
  </thead>
  <tbody class="text-center">
    <tr><td><strong>M.10.3</strong></td><td class="text-start">Sistem Persamaan Linear Tiga Variabel</td><td>9</td><td>3</td><td>3</td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>M.10.4</strong></td><td class="text-start">SPtLDV &amp; Optimasi Sederhana</td><td>9</td><td></td><td></td><td></td><td>3</td><td>3</td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>STS</strong></td><td class="text-start">Sumatif Tengah Semester Genap</td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>M.10.5</strong></td><td class="text-start">Fungsi Kuadrat &amp; Fungsi Eksponensial</td><td>12</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>3</td><td>3</td><td>3</td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>M.10.8–9</strong></td><td class="text-start">Statistika (Histogram, Box Plot, Sebaran)</td><td>12</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>3</td><td>3</td><td>3</td><td>3</td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>M.10.10</strong></td><td class="text-start">Peluang Kejadian Majemuk</td><td>6</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>3</td><td>3</td><td></td><td></td><td></td></tr>
    <tr><td><strong>SAT</strong></td><td class="text-start">Sumatif Akhir Tahun &amp; Pengayaan</td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>3</td><td>C</td></tr>
  </tbody>
</table>
<p class="small"><em>Keterangan: Angka 3 = 3 JP per minggu efektif; C = Minggu Cadangan / Pengolahan Rapor.</em></p>
HTML
    ],

    [
        'slug' => 'kktp-matematika-kelas-10-fase-e',
        'track' => 'x-wajib',
        'kelas' => '10',
        'fase' => 'Fase E',
        'jalur' => 'Wajib',
        'type' => 'kktp',
        'semester' => 'Ganjil & Genap',
        'jp' => '10 TP Fase E',
        'title' => 'KKTP (Kriteria Ketercapaian Tujuan Pembelajaran) Matematika Kelas X',
        'subtitle' => 'Rubrik Interval Nilai & Deskripsi Ketercapaian per Tujuan Pembelajaran (Pengganti KKM)',
        'summary' => 'Dokumen KKTP Kurikulum Merdeka lengkap dengan 4 interval kriteria ketercapaian (Perlu Bimbingan, Cukup, Baik, Sangat Baik) dan tindak lanjut remedial/pengayaan.',
        'updated_at' => '2026-12-26',
        'order' => 5,
        'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">A. Skala Interval Nilai KKTP Kurikulum Merdeka</h2>
<table class="pa-table">
  <thead>
    <tr>
      <th style="width:16%">Interval Nilai</th>
      <th style="width:20%">Kategori</th>
      <th style="width:64%">Tindak Lanjut Pedagogis</th>
    </tr>
  </thead>
  <tbody>
    <tr><td class="text-center"><strong>0 – 55</strong></td><td>Perlu Bimbingan</td><td>Belum mencapai ketuntasan; wajib remedial di seluruh bagian TP dengan bimbingan terstruktur.</td></tr>
    <tr><td class="text-center"><strong>56 – 74</strong></td><td>Cukup</td><td>Belum mencapai ketuntasan penuh; remedial pada indikator spesifik yang belum dikuasai.</td></tr>
    <tr><td class="text-center"><strong>75 – 87</strong></td><td><strong>Baik (Tuntas)</strong></td><td>Sudah mencapai ketuntasan Tujuan Pembelajaran; tidak perlu remedial.</td></tr>
    <tr><td class="text-center"><strong>88 – 100</strong></td><td><strong>Sangat Baik (Tuntas)</strong></td><td>Melampaui ketuntasan; diberikan tantangan pengayaan HOTS / proyek STEM lanjutan.</td></tr>
  </tbody>
</table>

<h2 class="pa-sec">B. Rubrik Ketercapaian per Tujuan Pembelajaran (Kelas X / Fase E)</h2>
<table class="pa-table">
  <thead>
    <tr>
      <th style="width:9%">Kode</th>
      <th style="width:23%">Perlu Bimbingan (0–55)</th>
      <th style="width:23%">Cukup (56–74)</th>
      <th style="width:23%">Baik / Tuntas (75–87)</th>
      <th style="width:22%">Sangat Baik (88–100)</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td class="text-center"><strong>M.10.1</strong><br><small>Eksponen &amp; Logaritma</small></td>
      <td>Belum mampu mengenali sifat dasar bilangan berpangkat dan akar.</td>
      <td>Mampu menyederhanakan eksponen bulat, namun belum tepat pada pangkat pecahan/logaritma.</td>
      <td>Mampu menerapkan seluruh sifat eksponen &amp; logaritma untuk menyelesaikan soal rutin &amp; kontekstual.</td>
      <td>Mampu memodelkan dan menganalisis masalah pertumbuhan/peluruhan STEM secara mandiri &amp; akurat.</td>
    </tr>
    <tr>
      <td class="text-center"><strong>M.10.2</strong><br><small>Barisan &amp; Deret</small></td>
      <td>Belum dapat membedakan pola aritmetika dan geometri.</td>
      <td>Mampu menentukan suku ke-\(n\) sederhana, namun kesulitan pada deret/bunga majemuk.</td>
      <td>Mampu menghitung \(U_n\), \(S_n\), serta menyelesaikan masalah bunga tunggal &amp; majemuk.</td>
      <td>Mampu membandingkan skema finansial/pertumbuhan dengan penalaran matematis mendalam.</td>
    </tr>
    <tr>
      <td class="text-center"><strong>M.10.3–4</strong><br><small>SPLTV &amp; SPtLDV</small></td>
      <td>Kesulitan mengubah soal cerita menjadi model persamaan/pertidaksamaan.</td>
      <td>Mampu menyusun model matematika namun masih keliru pada eliminasi atau arsiran grafik.</td>
      <td>Mampu menyelesaikan SPLTV dan menentukan daerah penyelesaian SPtLDV secara benar.</td>
      <td>Mampu menyelesaikan optimasi kontekstual dan menginterpretasikan solusi secara logis.</td>
    </tr>
    <tr>
      <td class="text-center"><strong>M.10.5</strong><br><small>Fungsi Kuadrat</small></td>
      <td>Belum dapat menentukan akar atau titik potong sumbu dari persamaan kuadrat.</td>
      <td>Mampu mencari akar dengan satu metode, belum mampu menggambar sketsa grafik.</td>
      <td>Mampu menganalisis diskriminan, titik puncak, grafik, dan menyusun fungsi kuadrat.</td>
      <td>Mampu memodelkan lintasan parabola/optimasi luas dalam masalah teknik secara tepat.</td>
    </tr>
    <tr>
      <td class="text-center"><strong>M.10.6–7</strong><br><small>Vektor &amp; Trigonometri</small></td>
      <td>Belum memahami konsep arah vektor atau sisi depan-samping-miring segitiga siku-siku.</td>
      <td>Mampu menghitung nilai rasio dasar, namun kesulitan menerapkannya pada soal sudut elevasi.</td>
      <td>Mampu melakukan operasi vektor dan menyelesaikan masalah pengukuran trigonometri.</td>
      <td>Mampu merancang pengukuran nyata (klinometer/resultan gaya) dan mengevaluasi galatnya.</td>
    </tr>
    <tr>
      <td class="text-center"><strong>M.10.8–10</strong><br><small>Statistika &amp; Peluang</small></td>
      <td>Belum mampu membaca tabel distribusi frekuensi atau ruang sampel sederhana.</td>
      <td>Mampu menghitung rata-rata/peluang tunggal, namun keliru pada kuartil/kejadian majemuk.</td>
      <td>Mampu menyajikan histogram/<em>box plot</em>, menghitung ukuran sebaran, dan peluang majemuk.</td>
      <td>Mampu menginterpretasi data ilmiah dan menarik kesimpulan berbasis bukti statistik.</td>
    </tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'rpp-stem-matematika-kelas-10-eksponen-logaritma',
        'track' => 'x-wajib',
        'kelas' => '10',
        'fase' => 'Fase E',
        'jalur' => 'Wajib',
        'type' => 'rpp-stem',
        'semester' => 'Ganjil',
        'jp' => '15 JP (5 Pertemuan)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 1: Eksponen & Logaritma (Kelas X)',
        'subtitle' => 'Lengkap 8 Dimensi Profil Lulusan, Pilar STEM, Pengalaman Belajar Mendalam, Materi, & LKPD STEM Siap Cetak',
        'summary' => 'Modul Ajar / RPP Plus Kelas X Bab Eksponen & Logaritma berstandar Pembelajaran Mendalam (Deep Learning) & STEM lengkap dengan LKPD proyek pertumbuhan bakteri dan skala gempa Richter.',
        'updated_at' => '2026-12-26',
        'order' => 6,
        'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">1. Informasi Umum &amp; Identitas Modul Ajar</h2>
<table class="pa-table">
  <tbody>
    <tr><td style="width:26%"><strong>Mata Pelajaran / Fase</strong></td><td style="width:24%">Matematika Wajib / Fase E</td><td style="width:24%"><strong>Kelas / Semester</strong></td><td style="width:26%">X / Ganjil</td></tr>
    <tr><td><strong>Topik / Bab</strong></td><td>Eksponen, Bentuk Akar, &amp; Logaritma</td><td><strong>Alokasi Waktu</strong></td><td>15 JP (5 Pertemuan &times; 3 JP)</td></tr>
    <tr><td><strong>Model Pembelajaran</strong></td><td><em>Problem Based Learning</em> (PBL) Terintegrasi <strong>STEM</strong></td><td><strong>Pendekatan</strong></td><td><strong>Pembelajaran Mendalam (Deep Learning)</strong></td></tr>
    <tr><td><strong>Kompetensi Awal</strong></td><td colspan="3">Operasi hitung bilangan bulat, pecahan, dan konsep perkalian berulang (Fase D).</td></tr>
    <tr><td><strong>8 Dimensi Profil Lulusan</strong></td><td colspan="3"><strong>Penalaran Kritis</strong>, <strong>Kreativitas</strong>, <strong>Kolaborasi</strong>, <strong>Kemandirian</strong>, dan <strong>Komunikasi</strong>.</td></tr>
    <tr><td><strong>Sarana &amp; Prasarana</strong></td><td colspan="3">Papan tulis, LKPD STEM cetak, HP/laptop siswa (Desmos / GeoGebra / Spreadsheet), proyektor.</td></tr>
  </tbody>
</table>

<h2 class="pa-sec">2. Komponen Inti &amp; Integrasi STEM</h2>
<p><strong>Tujuan Pembelajaran (TP M.10.1):</strong> Peserta didik mampu menggeneralisasi sifat-sifat eksponen (termasuk pangkat pecahan/bentuk akar) dan logaritma, serta menggunakannya untuk memodelkan fenomena pertumbuhan bakteri, peluruhan obat/radioaktif, dan skala intensitas gempa (Richter) secara kritis dan kolaboratif.</p>
<p><strong>Pemahaman Bermakna:</strong> Banyak fenomena alam dan teknologi berubah secara berlipat ganda (eksponensial), bukan bertambah tetap; logaritma hadir sebagai inversnya untuk menyederhanakan rentang skala yang sangat besar agar mudah dianalisis manusia.</p>
<p><strong>Pertanyaan Pemantik:</strong> <em>"Jika 1 sel bakteri membelah menjadi 2 setiap 20 menit, mengapa dalam 6 jam jumlahnya bisa mencapai ratusan ribu? Bagaimana ilmuwan menuliskan skala gempa yang energinya 1.000 kali lebih besar tanpa menulis deretan angka nol yang panjang?"</em></p>

<table class="pa-table">
  <thead>
    <tr>
      <th style="width:25%">S — Science (Sains)</th>
      <th style="width:25%">T — Technology (Teknologi)</th>
      <th style="width:25%">E — Engineering (Rekayasa)</th>
      <th style="width:25%">M — Mathematics (Matematika)</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>Pembelahan biner bakteri (\(N_t = N_0 \cdot 2^t\)), waktu paruh peluruhan, dan skala magnitudo gempa bumi (Richter).</td>
      <td>Memplot kurva fungsi eksponensial &amp; logaritma secara interaktif menggunakan <strong>Desmos / GeoGebra</strong> dan Spreadsheet.</td>
      <td>Merancang model prediksi kapasitas ruang inkubasi / ambang batas dosis aman peluruhan zat secara terukur.</td>
      <td>Generalisasi sifat \(a^m \cdot a^n = a^{m+n}\), pangkat pecahan \(a^{m/n} = \sqrt[n]{a^m}\), dan hukum logaritma \({}^a\log(bc) = {}^a\log b + {}^a\log c\).</td>
    </tr>
  </tbody>
</table>

<h2 class="pa-sec">3. Desain Pengalaman Belajar Mendalam (Deep Learning)</h2>
<p><strong>Prinsip Pembelajaran:</strong> <em>Berkesadaran (Mindful)</em> melalui refleksi proses berpikir; <em>Bermakna (Meaningful)</em> melalui data sains nyata; <em>Menggembirakan (Joyful)</em> melalui eksplorasi grafik digital &amp; diskusi kelompok aktif.</p>
<table class="pa-table">
  <thead>
    <tr>
      <th style="width:18%">Tahap &amp; Waktu</th>
      <th style="width:22%">Pengalaman Belajar</th>
      <th style="width:60%">Aktivitas Guru &amp; Peserta Didik (Sintaks PBL–STEM)</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><strong>Pendahuluan</strong><br>(15 menit)</td>
      <td><em>Berkesadaran &amp; Menggembirakan</em></td>
      <td>Salam, doa, presensi, apersepsi video singkat pembelahan bakteri, menyampaikan tujuan pembelajaran, serta memberikan pertanyaan pemantik &amp; asesmen diagnostik cepat (3 soal singkat).</td>
    </tr>
    <tr>
      <td><strong>Kegiatan Inti</strong><br>(100 menit)</td>
      <td><strong>1. Memahami</strong><br>(Orientasi &amp; Eksplorasi)<br><br><strong>2. Mengaplikasi</strong><br>(Penyelidikan STEM &amp; Karya)<br><br><strong>3. Merefleksi</strong><br>(Presentasi &amp; Evaluasi)</td>
      <td>
        <strong>Fase 1 (Orientasi Masalah):</strong> Siswa mengamati tabel data pertumbuhan bakteri &amp; perbandingan gempa Magnitudo 5 vs 7.<br>
        <strong>Fase 2 (Organisasi Kelompok):</strong> Kelompok heterogen (4 siswa) menerima <strong>LKPD STEM</strong>.<br>
        <strong>Fase 3 (Penyelidikan &amp; Pemodelan):</strong> Siswa menemukan pola sifat eksponen &amp; logaritma, memplot kurva \(y = 2^x\) di Desmos/GeoGebra, lalu menghitung prediksi waktu saat bakteri mencapai ambang kritis.<br>
        <strong>Fase 4 (Diferensiasi):</strong> Kelompok <em>Perlu Bimbingan</em> diberi kartu sifat eksponen terbimbing; kelompok <em>Mahir</em> menyelesaikan kasus peluruhan dosis obat \(D(t) = D_0 \cdot (\tfrac{1}{2})^{t/4}\).<br>
        <strong>Fase 5 (Presentasi &amp; Refleksi):</strong> Perwakilan kelompok memaparkan temuan; kelompok lain memberi umpan balik kritis; guru menguatkan konsep formal.
      </td>
    </tr>
    <tr>
      <td><strong>Penutup</strong><br>(20 menit)</td>
      <td><em>Merefleksi &amp; Tindak Lanjut</em></td>
      <td>Menyimpulkan sifat inti eksponen &amp; logaritma, mengerjakan kuis formatif (2 soal), mengisi refleksi diri, dan menerima info pertemuan berikutnya.</td>
    </tr>
  </tbody>
</table>

<h2 class="pa-sec">4. Ringkasan Materi Esensial &amp; Lampiran LKPD STEM</h2>
<div class="pa-box">
  <strong>Sifat Utama Eksponen &amp; Logaritma (\(a > 0, a \neq 1, b > 0, c > 0\)):</strong><br>
  1. \(a^m \cdot a^n = a^{m+n}\) &nbsp;|&nbsp; 2. \(\dfrac{a^m}{a^n} = a^{m-n}\) &nbsp;|&nbsp; 3. \((a^m)^n = a^{mn}\) &nbsp;|&nbsp; 4. \(a^{-n} = \dfrac{1}{a^n}\) &nbsp;|&nbsp; 5. \(a^{\frac{m}{n}} = \sqrt[n]{a^m}\)<br>
  6. \({}^a\log b = c \iff a^c = b\) &nbsp;|&nbsp; 7. \({}^a\log(bc) = {}^a\log b + {}^a\log c\) &nbsp;|&nbsp; 8. \({}^a\log\left(\dfrac{b}{c}\right) = {}^a\log b - {}^a\log c\) &nbsp;|&nbsp; 9. \({}^a\log b^n = n \cdot {}^a\log b\)
</div>

<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN: LKPD BERBASIS STEM (SIAP CETAK SISWA)</h2>
<p><strong>Nama Kelompok / Siswa:</strong> ...................................................... &nbsp;&nbsp; <strong>Kelas:</strong> X-....... &nbsp;&nbsp; <strong>Tanggal:</strong> .........................</p>
<div class="pa-box">
  <strong>Studi Kasus STEM — Pemodelan Pertumbuhan Bakteri &amp; Skala Gempa</strong><br>
  <strong>Tugas 1 (Science &amp; Math):</strong> Sebuah kultur laboratorium dimulai dengan \(N_0 = 50\) sel bakteri <em>E. coli</em> yang membelah menjadi 2 setiap 30 menit.
  <ol style="margin:4px 0 6px 18px">
    <li>Lengkapi tabel jumlah bakteri untuk \(t = 0, 1, 2, 3, 4\) (satuan periode 30 menit) dan tuliskan rumus fungsi \(N(t)\).</li>
    <li>Hitung jumlah bakteri setelah 4 jam (8 periode).</li>
    <li>Gunakan logaritma untuk memperkirakan berapa jam agar jumlah bakteri melampaui \(12.800\) sel!</li>
  </ol>
  <strong>Tugas 2 (Technology &amp; Engineering):</strong> Plot fungsi \(N(t) = 50 \cdot 2^t\) pada Desmos/GeoGebra (atau kertas berpetak), lalu jelaskan mengapa laju kenaikan pada jam ke-3 jauh lebih curam dibanding jam ke-1. Berikan rekomendasi kapan kultur harus dipindahkan ke wadah lebih besar!
</div>
HTML
    ],

    [
        'slug' => 'asesmen-kisi-kisi-kunci-kelas-10-eksponen-logaritma',
        'track' => 'x-wajib',
        'kelas' => '10',
        'fase' => 'Fase E',
        'jalur' => 'Wajib',
        'type' => 'asesmen',
        'semester' => 'Ganjil',
        'jp' => 'Diagnostik, Formatif, Sumatif',
        'title' => 'Paket Asesmen Lengkap + Kisi-Kisi, Kunci & Rubrik — Bab 1: Eksponen & Logaritma (Kelas X)',
        'subtitle' => 'Asesmen Diagnostik, Formatif, Sumatif (Ulangan Harian), Kisi-Kisi C1–C6, Kunci Jawaban & Pedoman Penskoran',
        'summary' => 'Perangkat penilaian lengkap khusus guru: Naskah Asesmen Diagnostik, Formatif, Sumatif (5 PG + 3 Uraian HOTS STEM), serta halaman terpisah berisi Kisi-Kisi, Kunci Jawaban, dan Rubrik Penskoran.',
        'updated_at' => '2026-12-26',
        'order' => 7,
        'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">A. Asesmen Diagnostik Awal (Non-Kognitif &amp; Kognitif Prasyarat)</h2>
<ol>
  <li><strong>Prasyarat 1:</strong> Hitung nilai dari \(2^3 \times 2^2\) dan \(\dfrac{3^5}{3^2}\).</li>
  <li><strong>Prasyarat 2:</strong> Sederhanakan bentuk akar \(\sqrt{48} + \sqrt{27}\).</li>
  <li><strong>Kesiapan Belajar:</strong> Pernahkah kamu menggunakan aplikasi grafik (Desmos/GeoGebra/Spreadsheet)? Topik mana yang menurutmu paling menantang: pangkat, akar, atau soal cerita?</li>
</ol>

<h2 class="pa-sec">B. Naskah Asesmen Sumatif / Ulangan Harian (Bab 1: Eksponen &amp; Logaritma)</h2>
<p><strong>Nama:</strong> .................................................... &nbsp; <strong>Kelas:</strong> X-..... &nbsp; <strong>Waktu:</strong> 60 Menit &nbsp; <strong>Nilai:</strong> [ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ]</p>
<p><strong>I. Pilihan Ganda (Skor 10 per soal)</strong></p>
<ol class="pa-q-list">
  <li>Bentuk sederhana dari \(\dfrac{(2a^3 b^{-2})^2}{4a^2 b^{-5}}\) adalah ....<br>
    A. \(a^4 b\) &nbsp;&nbsp;&nbsp; B. \(a^4 b^{-1}\) &nbsp;&nbsp;&nbsp; C. \(2a^4 b\) &nbsp;&nbsp;&nbsp; D. \(a^2 b\) &nbsp;&nbsp;&nbsp; E. \(2a^2 b^{-1}\)</li>
  <li>Nilai dari \(27^{\frac{2}{3}} + 16^{\frac{3}{4}} - 8^{\frac{2}{3}}\) adalah ....<br>
    A. \(11\) &nbsp;&nbsp;&nbsp; B. \(13\) &nbsp;&nbsp;&nbsp; C. \(15\) &nbsp;&nbsp;&nbsp; D. \(17\) &nbsp;&nbsp;&nbsp; E. \(21\)</li>
  <li>Bentuk rasional dari \(\dfrac{6}{\sqrt{5} - \sqrt{2}}\) adalah ....<br>
    A. \(\sqrt{5}+\sqrt{2}\) &nbsp;&nbsp;&nbsp; B. \(2(\sqrt{5}+\sqrt{2})\) &nbsp;&nbsp;&nbsp; C. \(3(\sqrt{5}+\sqrt{2})\) &nbsp;&nbsp;&nbsp; D. \(2(\sqrt{5}-\sqrt{2})\) &nbsp;&nbsp;&nbsp; E. \(6(\sqrt{5}+\sqrt{2})\)</li>
  <li>Nilai dari \({}^2\log 24 + {}^2\log 6 - {}^2\log 9\) adalah ....<br>
    A. \(2\) &nbsp;&nbsp;&nbsp; B. \(3\) &nbsp;&nbsp;&nbsp; C. \(4\) &nbsp;&nbsp;&nbsp; D. \(5\) &nbsp;&nbsp;&nbsp; E. \(6\)</li>
  <li>Suatu koloni bakteri berjumlah \(100\) sel dan membelah menjadi dua setiap \(1\) jam. Jumlah bakteri setelah \(5\) jam adalah ....<br>
    A. \(1.600\) &nbsp;&nbsp;&nbsp; B. \(2.400\) &nbsp;&nbsp;&nbsp; C. \(3.200\) &nbsp;&nbsp;&nbsp; D. \(4.800\) &nbsp;&nbsp;&nbsp; E. \(6.400\)</li>
</ol>

<p><strong>II. Uraian HOTS Berbasis STEM (Total Skor 50)</strong></p>
<ol class="pa-q-list" start="6">
  <li><strong>(Skor 15)</strong> Tentukan nilai \(x\) yang memenuhi persamaan eksponensial \(9^{x-1} = 27^{x-3}\).</li>
  <li><strong>(Skor 15)</strong> Diketahui \({}^2\log 3 = p\) dan \({}^3\log 5 = q\). Nyatakan \({}^6\log 15\) dalam \(p\) dan \(q\).</li>
  <li><strong>(Skor 20 — Konteks STEM Peluruhan):</strong> Dosis awal suatu obat di dalam darah pasien adalah \(400\text{ mg}\). Setiap \(4\) jam, kadar obat meluruh menjadi setengahnya mengikuti model \(D(t) = 400 \cdot \left(\dfrac{1}{2}\right)^{\frac{t}{4}}\).<br>
  a) Berapa sisa obat dalam darah setelah \(12\) jam?<br>
  b) Setelah berapa jam sisa obat mencapai \(25\text{ mg}\)?</li>
</ol>

<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN KHUSUS GURU: KISI-KISI, KUNCI JAWABAN &amp; RUBRIK PENSKORAN</h2>
<table class="pa-table">
  <thead>
    <tr>
      <th style="width:7%">No</th>
      <th style="width:10%">Kode TP</th>
      <th style="width:45%">Indikator Pencapaian</th>
      <th style="width:10%">Level</th>
      <th style="width:14%">Bentuk</th>
      <th style="width:14%">Skor Maks</th>
    </tr>
  </thead>
  <tbody>
    <tr><td class="text-center">1</td><td class="text-center">M.10.1</td><td>Menyederhanakan operasi bilangan berpangkat bulat positif &amp; negatif.</td><td class="text-center">C3</td><td class="text-center">PG</td><td class="text-center">10</td></tr>
    <tr><td class="text-center">2</td><td class="text-center">M.10.1</td><td>Menghitung operasi bilangan berpangkat pecahan.</td><td class="text-center">C3</td><td class="text-center">PG</td><td class="text-center">10</td></tr>
    <tr><td class="text-center">3</td><td class="text-center">M.10.1</td><td>Merasionalkan penyebut pecahan bentuk akar sekawan.</td><td class="text-center">C3</td><td class="text-center">PG</td><td class="text-center">10</td></tr>
    <tr><td class="text-center">4</td><td class="text-center">M.10.1</td><td>Menerapkan sifat penjumlahan &amp; pengurangan logaritma.</td><td class="text-center">C3</td><td class="text-center">PG</td><td class="text-center">10</td></tr>
    <tr><td class="text-center">5</td><td class="text-center">M.10.1</td><td>Memodelkan pertumbuhan eksponensial bakteri.</td><td class="text-center">C4</td><td class="text-center">PG</td><td class="text-center">10</td></tr>
    <tr><td class="text-center">6</td><td class="text-center">M.10.1</td><td>Menyelesaikan persamaan eksponensial berbasis sama.</td><td class="text-center">C3</td><td class="text-center">Uraian</td><td class="text-center">15</td></tr>
    <tr><td class="text-center">7</td><td class="text-center">M.10.1</td><td>Mengubah basis logaritma dan menyatakan dalam variabel \(p, q\).</td><td class="text-center">C4</td><td class="text-center">Uraian</td><td class="text-center">15</td></tr>
    <tr><td class="text-center">8</td><td class="text-center">M.10.1</td><td>Menganalisis peluruhan eksponensial dosis obat &amp; menentukan waktu paruh.</td><td class="text-center">C4–C5</td><td class="text-center">Uraian</td><td class="text-center">20</td></tr>
  </tbody>
</table>

<p><strong>Kunci Jawaban Pilihan Ganda:</strong> &nbsp; <strong>1. A</strong> (\(a^4 b\)) &nbsp;|&nbsp; <strong>2. B</strong> (\(9+8-4=13\)) &nbsp;|&nbsp; <strong>3. B</strong> (\(2(\sqrt{5}+\sqrt{2})\)) &nbsp;|&nbsp; <strong>4. C</strong> (\({}^2\log 16 = 4\)) &nbsp;|&nbsp; <strong>5. C</strong> (\(100\cdot 2^5 = 3.200\)).</p>
<p><strong>Pedoman Penskoran Uraian:</strong></p>
<ul>
  <li><strong>No. 6 (15 poin):</strong> \(3^{2(x-1)} = 3^{3(x-3)}\) [5] \(\Rightarrow 2x-2 = 3x-9\) [5] \(\Rightarrow x = 7\) [5].</li>
  <li><strong>No. 7 (15 poin):</strong> \({}^6\log 15 = \dfrac{{}^3\log 15}{{}^3\log 6}\) [5] \(= \dfrac{{}^3\log 3 + {}^3\log 5}{{}^3\log 3 + {}^3\log 2} = \dfrac{1+q}{1+\frac{1}{p}}\) [5] \(= \dfrac{p(1+q)}{p+1}\) [5].</li>
  <li><strong>No. 8 (20 poin):</strong> a) \(D(12) = 400 \cdot (\tfrac{1}{2})^3 = 400 \cdot \tfrac{1}{8} = 50\text{ mg}\) [10]. b) \(25 = 400 \cdot (\tfrac{1}{2})^{t/4} \Rightarrow \tfrac{1}{16} = (\tfrac{1}{2})^{t/4} \Rightarrow \tfrac{t}{4} = 4 \Rightarrow t = 16\text{ jam}\) [10].</li>
</ul>
<p><strong>Rumus Nilai Akhir:</strong> \(\text{Nilai} = \text{Skor PG} + \text{Skor Uraian}\) (Skor Maksimal = 100; Tuntas KKTP \(\ge 75\)).</p>
HTML
    ],
];
