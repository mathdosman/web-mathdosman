<?php
/**
 * perangkat-ajar/data/kelas_x_sem1_rpp_asesmen.php
 * Fase 2: RPP/Modul Ajar Deep Learning & STEM + Paket Asesmen (Kisi-Kisi, Kunci & Rubrik)
 * Kelas X (Fase E — Matematika Wajib) Semester Ganjil: Bab 2 (Barisan & Deret), Bab 3 (Vektor), Bab 4 (Trigonometri).
 */

declare(strict_types=1);

return [
    // ==================== BAB 2: BARISAN & DERET ====================
    [
        'slug' => 'rpp-stem-matematika-kelas-10-barisan-deret',
        'track' => 'x-wajib',
        'kelas' => '10',
        'fase' => 'Fase E',
        'jalur' => 'Wajib',
        'type' => 'rpp-stem',
        'semester' => 'Ganjil',
        'jp' => '12 JP (4 Pertemuan)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 2: Barisan, Deret & Bunga Majemuk (Kelas X)',
        'subtitle' => '8 Dimensi Profil Lulusan, Pilar STEM Finansial & Teknik, Pengalaman Belajar Mendalam, Materi, & LKPD STEM',
        'summary' => 'Modul Ajar / RPP Plus Kelas X Bab Barisan & Deret Aritmetika/Geometri serta Bunga Majemuk dengan proyek STEM simulasi pertumbuhan tabungan & depresiasi alat.',
        'updated_at' => '2026-12-26',
        'order' => 8,
        'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">1. Informasi Umum &amp; Identitas Modul Ajar</h2>
<table class="pa-table">
  <tbody>
    <tr><td style="width:26%"><strong>Mata Pelajaran / Fase</strong></td><td style="width:24%">Matematika Wajib / Fase E</td><td style="width:24%"><strong>Kelas / Semester</strong></td><td style="width:26%">X / Ganjil</td></tr>
    <tr><td><strong>Topik / Bab</strong></td><td>Barisan, Deret &amp; Bunga Majemuk</td><td><strong>Alokasi Waktu</strong></td><td>12 JP (4 Pertemuan &times; 3 JP)</td></tr>
    <tr><td><strong>Model Pembelajaran</strong></td><td><em>Project Based Learning</em> (PjBL) Terintegrasi <strong>STEM</strong></td><td><strong>Pendekatan</strong></td><td><strong>Pembelajaran Mendalam (Deep Learning)</strong></td></tr>
    <tr><td><strong>8 Dimensi Profil Lulusan</strong></td><td colspan="3"><strong>Penalaran Kritis</strong>, <strong>Kemandirian</strong>, <strong>Kreativitas</strong>, <strong>Kolaborasi</strong>, dan <strong>Kewargaan</strong> (literasi finansial).</td></tr>
  </tbody>
</table>

<h2 class="pa-sec">2. Komponen Inti &amp; Integrasi STEM</h2>
<p><strong>Tujuan Pembelajaran (TP M.10.2):</strong> Peserta didik mampu menentukan pola, suku ke-\(n\), dan jumlah \(n\) suku pertama barisan serta deret aritmetika dan geometri (termasuk deret tak hingga), serta memodelkan masalah bunga tunggal, bunga majemuk, dan penyusutan nilai secara kritis.</p>
<p><strong>Pertanyaan Pemantik:</strong> <em>"Jika kamu menabung Rp1.000.000 dengan bunga tunggal 10%/tahun dibanding bunga majemuk 10%/tahun, mengapa setelah 10 tahun selisihnya sangat besar? Bagaimana bola pantul bisa berhenti meski memantul tak hingga kali?"</em></p>

<table class="pa-table">
  <thead>
    <tr><th style="width:25%">S — Science</th><th style="width:25%">T — Technology</th><th style="width:25%">E — Engineering</th><th style="width:25%">M — Mathematics</th></tr>
  </thead>
  <tbody>
    <tr>
      <td>Pantulan bola elastis (koefisien restitusi \(r < 1\)) dan peluruhan suhu/kecepatan secara geometris.</td>
      <td>Membuat tabel simulasi bunga majemuk &amp; grafik perbandingan pertumbuhan di <strong>Spreadsheet (Excel / Google Sheets)</strong>.</td>
      <td>Merancang rencana anggaran pengadaan alat lab sekolah dengan memperhitungkan depresiasi nilai aset tahunan.</td>
      <td>\(U_n = a+(n-1)b\), \(S_n = \dfrac{n}{2}(2a+(n-1)b)\), \(U_n = ar^{n-1}\), \(S_\infty = \dfrac{a}{1-r}\), dan \(M_n = M_0(1+i)^n\).</td>
    </tr>
  </tbody>
</table>

<h2 class="pa-sec">3. Langkah Pembelajaran Mendalam (Memahami – Mengaplikasi – Merefleksi)</h2>
<table class="pa-table">
  <thead>
    <tr><th style="width:18%">Tahap</th><th style="width:22%">Pengalaman Belajar</th><th style="width:60%">Aktivitas Guru &amp; Peserta Didik</th></tr>
  </thead>
  <tbody>
    <tr><td><strong>Pendahuluan</strong><br>(15 menit)</td><td><em>Berkesadaran &amp; Bermakna</em></td><td>Apersepsi pola susunan kursi aula &amp; simulasi pantulan bola pingpong; menyampaikan tujuan belajar &amp; asesmen diagnostik cepat.</td></tr>
    <tr><td><strong>Kegiatan Inti</strong><br>(100 menit)</td><td><strong>Memahami</strong> &rarr; <strong>Mengaplikasi</strong> &rarr; <strong>Merefleksi</strong></td><td>
      1. <strong>Memahami:</strong> Siswa mengeksplorasi perbedaan beda tetap (\(b\)) dan rasio tetap (\(r\)) melalui LKPD STEM.<br>
      2. <strong>Mengaplikasi:</strong> Secara berkelompok, siswa membuat simulasi perbandingan bunga tunggal vs majemuk 5–10 tahun serta menghitung total lintasan bola pantul.<br>
      3. <strong>Diferensiasi:</strong> Kelompok <em>Perlu Bimbingan</em> menggunakan tabel bantu bertahap; kelompok <em>Mahir</em> menganalisis skema anuitas &amp; deret tak hingga.<br>
      4. <strong>Merefleksi:</strong> Presentasi hasil simulasi, tanya jawab kritis, dan penguatan rumus formal oleh guru.
    </td></tr>
    <tr><td><strong>Penutup</strong><br>(20 menit)</td><td><em>Refleksi &amp; Umpan Balik</em></td><td>Menyimpulkan rumus kunci, mengerjakan 2 soal formatif singkat, dan menulis refleksi manfaat literasi finansial.</td></tr>
  </tbody>
</table>

<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN: LKPD STEM — SIMULASI BOLA PANTUL &amp; BUNGA MAJEMUK</h2>
<p><strong>Nama Kelompok / Siswa:</strong> ...................................................... &nbsp;&nbsp; <strong>Kelas:</strong> X-....... &nbsp;&nbsp; <strong>Tanggal:</strong> .........................</p>
<div class="pa-box">
  <strong>Aktivitas 1 (Science &amp; Math — Deret Geometri Tak Hingga):</strong> Sebuah bola dijatuhkan dari ketinggian \(4\text{ m}\) dan setiap kali memantul mencapai \(\dfrac{3}{4}\) dari tinggi sebelumnya.
  <ol style="margin:4px 0 6px 18px">
    <li>Tuliskan tinggi pantulan ke-1, ke-2, dan ke-3.</li>
    <li>Hitung panjang total lintasan bola (turun + naik) sampai bola berhenti menggunakan \(S_\infty = \dfrac{a}{1-r}\).</li>
  </ol>
  <strong>Aktivitas 2 (Tech &amp; Engineering — Literasi Finansial):</strong> Sebuah koperasi siswa menginvestasikan modal awal \(M_0 = \text{Rp5.000.000}\) dengan bunga majemuk \(6\%\) per tahun. Hitung saldo akhir pada tahun ke-3 dan bandingkan dengan bunga tunggal \(6\%\) per tahun!
</div>
HTML
    ],
    [
        'slug' => 'asesmen-kisi-kisi-kunci-kelas-10-barisan-deret',
        'track' => 'x-wajib',
        'kelas' => '10',
        'fase' => 'Fase E',
        'jalur' => 'Wajib',
        'type' => 'asesmen',
        'semester' => 'Ganjil',
        'jp' => 'Diagnostik, Formatif, Sumatif',
        'title' => 'Paket Asesmen + Kisi-Kisi, Kunci & Rubrik — Bab 2: Barisan & Deret (Kelas X)',
        'subtitle' => 'Asesmen Diagnostik, Sumatif (5 PG + 3 Uraian STEM), Kisi-Kisi C1–C6, Kunci Jawaban & Pedoman Penskoran',
        'summary' => 'Naskah ulangan harian Bab 2 Barisan, Deret, dan Bunga Majemuk lengkap dengan Kisi-Kisi, Kunci Jawaban terverifikasi, dan Rubrik Penskoran.',
        'updated_at' => '2026-12-26',
        'order' => 9,
        'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">A. Naskah Asesmen Sumatif (Bab 2: Barisan, Deret &amp; Bunga Majemuk)</h2>
<p><strong>Nama:</strong> .................................................... &nbsp; <strong>Kelas:</strong> X-..... &nbsp; <strong>Waktu:</strong> 60 Menit &nbsp; <strong>Nilai:</strong> [ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ]</p>
<p><strong>I. Pilihan Ganda (Skor 10 per soal)</strong></p>
<ol class="pa-q-list">
  <li>Diketahui barisan aritmetika \(5, 9, 13, 17, \dots\). Suku ke-15 barisan tersebut adalah ....<br>
    A. \(57\) &nbsp;&nbsp;&nbsp; B. \(61\) &nbsp;&nbsp;&nbsp; C. \(65\) &nbsp;&nbsp;&nbsp; D. \(69\) &nbsp;&nbsp;&nbsp; E. \(73\)</li>
  <li>Jumlah 10 suku pertama dari deret aritmetika \(3 + 7 + 11 + \dots\) adalah ....<br>
    A. \(190\) &nbsp;&nbsp;&nbsp; B. \(200\) &nbsp;&nbsp;&nbsp; C. \(210\) &nbsp;&nbsp;&nbsp; D. \(220\) &nbsp;&nbsp;&nbsp; E. \(230\)</li>
  <li>Suku ke-6 dari barisan geometri \(2, 6, 18, \dots\) adalah ....<br>
    A. \(162\) &nbsp;&nbsp;&nbsp; B. \(324\) &nbsp;&nbsp;&nbsp; C. \(486\) &nbsp;&nbsp;&nbsp; D. \(729\) &nbsp;&nbsp;&nbsp; E. \(1.458\)</li>
  <li>Jumlah tak hingga dari deret geometri \(12 + 4 + \dfrac{4}{3} + \dots\) adalah ....<br>
    A. \(15\) &nbsp;&nbsp;&nbsp; B. \(16\) &nbsp;&nbsp;&nbsp; C. \(18\) &nbsp;&nbsp;&nbsp; D. \(20\) &nbsp;&nbsp;&nbsp; E. \(24\)</li>
  <li>Modal Rp2.000.000 ditabung dengan bunga majemuk \(10\%\) per tahun. Besar tabungan setelah 2 tahun adalah ....<br>
    A. Rp2.200.000 &nbsp;&nbsp; B. Rp2.400.000 &nbsp;&nbsp; C. Rp2.420.000 &nbsp;&nbsp; D. Rp2.440.000 &nbsp;&nbsp; E. Rp2.662.000</li>
</ol>
<p><strong>II. Uraian HOTS Berbasis STEM (Total Skor 50)</strong></p>
<ol class="pa-q-list" start="6">
  <li><strong>(Skor 15)</strong> Suatu barisan aritmetika memiliki \(U_3 = 14\) dan \(U_7 = 30\). Tentukan suku pertama \(a\), beda \(b\), dan jumlah 12 suku pertamanya (\(S_{12}\)).</li>
  <li><strong>(Skor 15 — Konteks Engineering):</strong> Dalam sebuah auditorium, baris pertama memiliki 20 kursi, baris kedua 24 kursi, dan seterusnya bertambah 4 kursi tiap baris. Jika terdapat 15 baris kursi, hitung total kapasitas auditorium tersebut.</li>
  <li><strong>(Skor 20 — Konteks Science):</strong> Sebuah bola dijatuhkan dari ketinggian \(6\text{ m}\) dan memantul kembali setinggi \(\dfrac{2}{3}\) dari ketinggian sebelumnya. Hitung panjang lintasan total bola sampai berhenti!</li>
</ol>

<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN KHUSUS GURU: KISI-KISI, KUNCI JAWABAN &amp; RUBRIK PENSKORAN</h2>
<table class="pa-table">
  <thead><tr><th>No</th><th>TP</th><th>Indikator Soal</th><th>Level</th><th>Bentuk</th><th>Skor</th></tr></thead>
  <tbody>
    <tr><td class="text-center">1</td><td class="text-center">M.10.2</td><td>Menentukan suku ke-\(n\) barisan aritmetika.</td><td class="text-center">C3</td><td class="text-center">PG</td><td class="text-center">10</td></tr>
    <tr><td class="text-center">2</td><td class="text-center">M.10.2</td><td>Menghitung jumlah \(n\) suku pertama deret aritmetika.</td><td class="text-center">C3</td><td class="text-center">PG</td><td class="text-center">10</td></tr>
    <tr><td class="text-center">3</td><td class="text-center">M.10.2</td><td>Menentukan suku ke-\(n\) barisan geometri.</td><td class="text-center">C3</td><td class="text-center">PG</td><td class="text-center">10</td></tr>
    <tr><td class="text-center">4</td><td class="text-center">M.10.2</td><td>Menghitung jumlah deret geometri tak hingga konvergen.</td><td class="text-center">C3</td><td class="text-center">PG</td><td class="text-center">10</td></tr>
    <tr><td class="text-center">5</td><td class="text-center">M.10.2</td><td>Menghitung nilai akhir tabungan bunga majemuk.</td><td class="text-center">C4</td><td class="text-center">PG</td><td class="text-center">10</td></tr>
    <tr><td class="text-center">6–8</td><td class="text-center">M.10.2</td><td>Menyelesaikan masalah kontekstual barisan, deret, &amp; pantulan bola STEM.</td><td class="text-center">C4–C5</td><td class="text-center">Uraian</td><td class="text-center">50</td></tr>
  </tbody>
</table>
<p><strong>Kunci PG:</strong> <strong>1. B</strong> (\(5+14\cdot 4=61\)) &nbsp;|&nbsp; <strong>2. C</strong> (\(5(6+36)=210\)) &nbsp;|&nbsp; <strong>3. C</strong> (\(2\cdot 3^5=486\)) &nbsp;|&nbsp; <strong>4. C</strong> (\(\frac{12}{1-1/3}=18\)) &nbsp;|&nbsp; <strong>5. C</strong> (\(2.000.000\cdot 1{,}1^2=2.420.000\)).</p>
<p><strong>Pedoman Uraian:</strong></p>
<ul>
  <li><strong>No. 6 (15 poin):</strong> \(4b = 16 \Rightarrow b = 4\) [5], \(a = 14 - 8 = 6\) [5], \(S_{12} = 6(12 + 44) = 336\) [5].</li>
  <li><strong>No. 7 (15 poin):</strong> \(a=20, b=4, n=15\) [5], \(S_{15} = \dfrac{15}{2}(40 + 56) = 15 \times 48 = 720\) kursi [10].</li>
  <li><strong>No. 8 (20 poin):</strong> Lintasan turun \(= \dfrac{6}{1-\frac{2}{3}} = 18\text{ m}\) [8]; lintasan naik \(= \dfrac{4}{1-\frac{2}{3}} = 12\text{ m}\) [8]; total \(= 18+12 = 30\text{ m}\) [4].</li>
</ul>
HTML
    ],

    // ==================== BAB 3: VEKTOR ====================
    [
        'slug' => 'rpp-stem-matematika-kelas-10-vektor',
        'track' => 'x-wajib',
        'kelas' => '10',
        'fase' => 'Fase E',
        'jalur' => 'Wajib',
        'type' => 'rpp-stem',
        'semester' => 'Ganjil',
        'jp' => '9 JP (3 Pertemuan)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 3: Vektor & Operasinya (Kelas X)',
        'subtitle' => 'Integrasi STEM Fisika Gaya & Navigasi Perahu/Drone, 8 Dimensi Profil Lulusan, & LKPD STEM',
        'summary' => 'Modul Ajar / RPP Plus Kelas X Bab Vektor pada Bidang berbasis Pembelajaran Mendalam & STEM dengan studi kasus resultan gaya dan navigasi arus sungai.',
        'updated_at' => '2026-12-26',
        'order' => 10,
        'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">1. Informasi Umum &amp; Identitas Modul Ajar</h2>
<table class="pa-table">
  <tbody>
    <tr><td style="width:26%"><strong>Mata Pelajaran / Fase</strong></td><td style="width:24%">Matematika Wajib / Fase E</td><td style="width:24%"><strong>Kelas / Semester</strong></td><td style="width:26%">X / Ganjil</td></tr>
    <tr><td><strong>Topik / Bab</strong></td><td>Vektor dan Operasinya pada Bidang</td><td><strong>Alokasi Waktu</strong></td><td>9 JP (3 Pertemuan &times; 3 JP)</td></tr>
    <tr><td><strong>Model &amp; Pendekatan</strong></td><td colspan="3"><em>Inquiry / PBL</em> Terintegrasi <strong>STEM</strong> &amp; <strong>Pembelajaran Mendalam (Deep Learning)</strong></td></tr>
    <tr><td><strong>8 Dimensi Profil Lulusan</strong></td><td colspan="3"><strong>Penalaran Kritis</strong>, <strong>Kolaborasi</strong>, <strong>Kreativitas</strong>, dan <strong>Komunikasi</strong>.</td></tr>
  </tbody>
</table>

<h2 class="pa-sec">2. Komponen Inti &amp; Integrasi STEM (TP M.10.6)</h2>
<p><strong>Tujuan Pembelajaran:</strong> Peserta didik mampu membedakan besaran skalar dan vektor, menyatakan vektor dalam komponen \((x, y)\), menghitung panjang vektor, melakukan penjumlahan/pengurangan serta perkalian skalar vektor, dan menerapkannya pada masalah navigasi dan gaya.</p>
<table class="pa-table">
  <thead><tr><th style="width:25%">S — Science</th><th style="width:25%">T — Technology</th><th style="width:25%">E — Engineering</th><th style="width:25%">M — Mathematics</th></tr></thead>
  <tbody>
    <tr>
      <td>Resultan gaya tarik dua tali dan pengaruh kecepatan angin/arus sungai terhadap arah gerak benda.</td>
      <td>Simulasi vektor <em>PhET Vector Addition</em> / GeoGebra untuk memvisualisasikan resultan secara interaktif.</td>
      <td>Menentukan sudut haluan perahu/drone agar tiba tepat di seberang sungai meski terdorong arus.</td>
      <td>\(\vec{u} + \vec{v} = (u_1+v_1, u_2+v_2)\), \(|\vec{v}| = \sqrt{v_1^2+v_2^2}\), vektor satuan \(\hat{u} = \dfrac{\vec{u}}{|\vec{u}|}\).</td>
    </tr>
  </tbody>
</table>

<h2 class="pa-sec">3. Langkah Pembelajaran Mendalam &amp; LKPD STEM</h2>
<p><strong>Alur:</strong> <em>Memahami</em> (membedakan jarak vs perpindahan pada peta sekolah) &rarr; <em>Mengaplikasi</em> (simulasi PhET &amp; perhitungan resultan vektor navigasi di LKPD STEM) &rarr; <em>Merefleksi</em> (presentasi strategi arah haluan optimal).</p>
<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN: LKPD STEM — NAVIGASI PERAHU &amp; RESULTAN GAYA</h2>
<p><strong>Nama Kelompok / Siswa:</strong> ...................................................... &nbsp;&nbsp; <strong>Kelas:</strong> X-....... &nbsp;&nbsp; <strong>Tanggal:</strong> .........................</p>
<div class="pa-box">
  <strong>Kasus STEM Navigasi:</strong> Sebuah perahu menyeberangi sungai ke arah utara dengan vektor kecepatan \(\vec{v}_p = (0, 8)\text{ km/jam}\), sedangkan arus sungai mengalir ke timur dengan vektor \(\vec{v}_a = (6, 0)\text{ km/jam}\).
  <ol style="margin:4px 0 6px 18px">
    <li>Gambarkan kedua vektor dan resultannya \(\vec{v}_R = \vec{v}_p + \vec{v}_a\) pada bidang Kartesius!</li>
    <li>Hitung besar kecepatan resultan perahu \(|\vec{v}_R|\).</li>
    <li>Jika perahu ingin bergerak lurus tepat ke utara, ke arah mana haluan perahu harus diarahkan? Jelaskan menggunakan konsep komponen vektor!</li>
  </ol>
</div>
HTML
    ],
    [
        'slug' => 'asesmen-kisi-kisi-kunci-kelas-10-vektor',
        'track' => 'x-wajib',
        'kelas' => '10',
        'fase' => 'Fase E',
        'jalur' => 'Wajib',
        'type' => 'asesmen',
        'semester' => 'Ganjil',
        'jp' => 'Sumatif + Kisi-Kisi & Kunci',
        'title' => 'Paket Asesmen + Kisi-Kisi, Kunci & Rubrik — Bab 3: Vektor (Kelas X)',
        'subtitle' => 'Naskah Ulangan Harian Vektor (4 PG + 2 Uraian STEM) + Kisi-Kisi & Kunci Jawaban',
        'summary' => 'Naskah ulangan harian Bab 3 Vektor pada Bidang lengkap dengan Kisi-Kisi, Kunci Jawaban terverifikasi, dan Rubrik Penskoran.',
        'updated_at' => '2026-12-26',
        'order' => 11,
        'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">A. Naskah Asesmen Sumatif (Bab 3: Vektor pada Bidang)</h2>
<p><strong>Nama:</strong> .................................................... &nbsp; <strong>Kelas:</strong> X-..... &nbsp; <strong>Nilai:</strong> [ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ]</p>
<ol class="pa-q-list">
  <li>Diketahui titik \(A(2, -1)\) dan \(B(5, 3)\). Vektor posisi \(\overrightarrow{AB}\) dan panjangnya adalah ....<br>
    A. \((3, 4)\) dan \(5\) &nbsp;&nbsp; B. \((3, 2)\) dan \(\sqrt{13}\) &nbsp;&nbsp; C. \((-3, -4)\) dan \(5\) &nbsp;&nbsp; D. \((7, 2)\) dan \(\sqrt{53}\) &nbsp;&nbsp; E. \((3, 4)\) dan \(7\)</li>
  <li>Jika \(\vec{a} = (3, -2)\) dan \(\vec{b} = (-1, 5)\), maka hasil \(2\vec{a} + \vec{b}\) adalah ....<br>
    A. \((5, 1)\) &nbsp;&nbsp; B. \((5, -1)\) &nbsp;&nbsp; C. \((7, 1)\) &nbsp;&nbsp; D. \((4, 3)\) &nbsp;&nbsp; E. \((5, 9)\)</li>
  <li>Vektor satuan dari \(\vec{u} = (6, -8)\) adalah ....<br>
    A. \((0{,}6;\ 0{,}8)\) &nbsp;&nbsp; B. \((0{,}6;\ -0{,}8)\) &nbsp;&nbsp; C. \((0{,}8;\ -0{,}6)\) &nbsp;&nbsp; D. \((-0{,}6;\ 0{,}8)\) &nbsp;&nbsp; E. \((3;\ -4)\)</li>
  <li><strong>(STEM)</strong> Drone terbang dengan vektor kecepatan \((12, 0)\text{ m/s}\) dan mendapat dorongan angin \((0, 5)\text{ m/s}\). Besar kecepatan resultan drone adalah ....<br>
    A. \(7\text{ m/s}\) &nbsp;&nbsp; B. \(13\text{ m/s}\) &nbsp;&nbsp; C. \(15\text{ m/s}\) &nbsp;&nbsp; D. \(17\text{ m/s}\) &nbsp;&nbsp; E. \(19\text{ m/s}\)</li>
  <li><strong>(Uraian — Skor 30)</strong> Diketahui \(\vec{p} = (4, -3)\) dan \(\vec{q} = (-2, 5)\). Tentukan vektor \(\vec{r} = 3\vec{p} - 2\vec{q}\) dan panjang \(|\vec{r}|\).</li>
  <li><strong>(Uraian STEM — Skor 30)</strong> Dua orang menarik peti dengan gaya \(\vec{F}_1 = (30, 40)\text{ N}\) dan \(\vec{F}_2 = (10, -10)\text{ N}\). Tentukan vektor gaya resultan \(\vec{F}_R\) dan besar gaya total yang bekerja pada peti!</li>
</ol>
<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN KHUSUS GURU: KISI-KISI &amp; KUNCI JAWABAN</h2>
<p><strong>Kunci PG (Skor 10/soal):</strong> <strong>1. A</strong> (\((3,4), \sqrt{9+16}=5\)) &nbsp;|&nbsp; <strong>2. A</strong> (\((6-1,-4+5)=(5,1)\)) &nbsp;|&nbsp; <strong>3. B</strong> (\((6/10,-8/10)=(0{,}6,-0{,}8)\)) &nbsp;|&nbsp; <strong>4. B</strong> (\(\sqrt{12^2+5^2}=13\text{ m/s}\)).</p>
<p><strong>Kunci Uraian:</strong> <strong>No. 5:</strong> \(\vec{r}=(12+4,-9-10)=(16,-19)\), \(|\vec{r}|=\sqrt{256+361}=\sqrt{617}\). <strong>No. 6:</strong> \(\vec{F}_R=(40,30)\text{ N}\), \(|\vec{F}_R|=\sqrt{40^2+30^2}=50\text{ N}\).</p>
HTML
    ],

    // ==================== BAB 4: TRIGONOMETRI ====================
    [
        'slug' => 'rpp-stem-matematika-kelas-10-trigonometri',
        'track' => 'x-wajib',
        'kelas' => '10',
        'fase' => 'Fase E',
        'jalur' => 'Wajib',
        'type' => 'rpp-stem',
        'semester' => 'Ganjil',
        'jp' => '12 JP (4 Pertemuan)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 4: Perbandingan Trigonometri & Proyek Klinometer (Kelas X)',
        'subtitle' => 'Proyek Rekayasa Klinometer Mengukur Tinggi Gedung Sekolah, 8 Dimensi Profil Lulusan, & LKPD STEM',
        'summary' => 'Modul Ajar / RPP Plus Kelas X Bab Trigonometri Segitiga Siku-Siku berbasis PjBL–STEM merakit klinometer sederhana untuk mengukur tinggi tiang bendera/gedung.',
        'updated_at' => '2026-12-26',
        'order' => 12,
        'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">1. Informasi Umum &amp; Integrasi STEM (TP M.10.7)</h2>
<table class="pa-table">
  <tbody>
    <tr><td style="width:26%"><strong>Mata Pelajaran / Kelas</strong></td><td style="width:24%">Matematika Wajib / X (Fase E)</td><td style="width:24%"><strong>Alokasi Waktu</strong></td><td style="width:26%">12 JP (4 Pertemuan)</td></tr>
    <tr><td><strong>Model &amp; Pendekatan</strong></td><td colspan="3"><em>Project Based Learning</em> (PjBL) Terintegrasi <strong>STEM</strong> &amp; <strong>Pembelajaran Mendalam</strong></td></tr>
    <tr><td><strong>8 Dimensi Profil Lulusan</strong></td><td colspan="3"><strong>Kolaborasi</strong>, <strong>Kreativitas</strong>, <strong>Penalaran Kritis</strong>, dan <strong>Komunikasi</strong>.</td></tr>
  </tbody>
</table>
<table class="pa-table">
  <thead><tr><th style="width:25%">S — Science</th><th style="width:25%">T — Technology</th><th style="width:25%">E — Engineering</th><th style="width:25%">M — Mathematics</th></tr></thead>
  <tbody>
    <tr>
      <td>Prinsip garis pandang lurus optik dan gaya gravitasi pada bandul tegak lurus bumi.</td>
      <td>Validasi sudut elevasi memakai aplikasi <em>Clinometer</em> / sensor giroskop HP.</td>
      <td>Merancang &amp; merakit <strong>klinometer sederhana</strong> (busur derajat, sedotan, benang, pemberat).</td>
      <td>\(\sin\theta=\dfrac{\text{depan}}{\text{miring}}\), \(\cos\theta=\dfrac{\text{samping}}{\text{miring}}\), \(\tan\theta=\dfrac{\text{depan}}{\text{samping}}\), \(h = d\tan\theta + h_{\text{mata}}\).</td>
    </tr>
  </tbody>
</table>
<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN: LKPD PROYEK STEM — MENGUKUR TINGGI OBJEK DENGAN KLINOMETER</h2>
<p><strong>Nama Kelompok:</strong> ...................................................... &nbsp;&nbsp; <strong>Kelas:</strong> X-....... &nbsp;&nbsp; <strong>Tanggal:</strong> .........................</p>
<div class="pa-box">
  <strong>Langkah Proyek Lapangan:</strong>
  <ol style="margin:4px 0 6px 18px">
    <li>Rakit klinometer sederhana (busur \(180^\circ\), sedotan bidik, benang, dan beban kecil).</li>
    <li>Pilih 1 objek tinggi di sekolah (tiang bendera / gedung). Ukur jarak mendatar \(d\) dari pengamat ke dasar objek dan tinggi mata pengamat \(h_{\text{mata}}\).</li>
    <li>Bidik puncak objek, catat sudut elevasi \(\theta\) (lakukan 3 kali pengukuran untuk rata-rata).</li>
    <li>Hitung tinggi objek: \(H = d \cdot \tan\theta + h_{\text{mata}}\), lalu analisis kemungkinan sumber galat pengukuran!</li>
  </ol>
</div>
HTML
    ],
    [
        'slug' => 'asesmen-kisi-kisi-kunci-kelas-10-trigonometri',
        'track' => 'x-wajib',
        'kelas' => '10',
        'fase' => 'Fase E',
        'jalur' => 'Wajib',
        'type' => 'asesmen',
        'semester' => 'Ganjil',
        'jp' => 'Sumatif + Kisi-Kisi & Kunci',
        'title' => 'Paket Asesmen + Kisi-Kisi, Kunci & Rubrik — Bab 4: Trigonometri Dasar (Kelas X)',
        'subtitle' => 'Naskah Ulangan Harian Trigonometri (4 PG + 2 Uraian STEM) + Kisi-Kisi & Kunci Jawaban',
        'summary' => 'Naskah ulangan harian Bab 4 Perbandingan Trigonometri Segitiga Siku-Siku lengkap dengan Kisi-Kisi, Kunci Jawaban terverifikasi, dan Rubrik Penskoran.',
        'updated_at' => '2026-12-26',
        'order' => 13,
        'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">A. Naskah Asesmen Sumatif (Bab 4: Perbandingan Trigonometri)</h2>
<p><strong>Nama:</strong> .................................................... &nbsp; <strong>Kelas:</strong> X-..... &nbsp; <strong>Nilai:</strong> [ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ]</p>
<ol class="pa-q-list">
  <li>Pada segitiga siku-siku \(ABC\) (siku-siku di \(B\)), panjang \(AB = 8\text{ cm}\) dan \(BC = 6\text{ cm}\). Nilai \(\sin A\) adalah ....<br>
    A. \(\dfrac{3}{5}\) &nbsp;&nbsp; B. \(\dfrac{4}{5}\) &nbsp;&nbsp; C. \(\dfrac{3}{4}\) &nbsp;&nbsp; D. \(\dfrac{4}{3}\) &nbsp;&nbsp; E. \(\dfrac{5}{3}\)</li>
  <li>Nilai dari \(\sin 30^\circ + \cos 60^\circ - \tan 45^\circ\) adalah ....<br>
    A. \(-1\) &nbsp;&nbsp; B. \(0\) &nbsp;&nbsp; C. \(\dfrac{1}{2}\) &nbsp;&nbsp; D. \(1\) &nbsp;&nbsp; E. \(2\)</li>
  <li>Sebuah tangga sepanjang \(10\text{ m}\) disandarkan pada dinding membentuk sudut \(60^\circ\) dengan lantai. Tinggi dinding yang dicapai ujung tangga adalah ....<br>
    A. \(5\text{ m}\) &nbsp;&nbsp; B. \(5\sqrt{2}\text{ m}\) &nbsp;&nbsp; C. \(5\sqrt{3}\text{ m}\) &nbsp;&nbsp; D. \(10\sqrt{3}\text{ m}\) &nbsp;&nbsp; E. \(20\text{ m}\)</li>
  <li>Seorang pengamat berdiri \(12\text{ m}\) dari dasar tiang dan melihat puncak tiang dengan sudut elevasi \(45^\circ\). Jika tinggi mata pengamat \(1{,}6\text{ m}\), tinggi tiang adalah ....<br>
    A. \(10{,}4\text{ m}\) &nbsp;&nbsp; B. \(12{,}0\text{ m}\) &nbsp;&nbsp; C. \(13{,}6\text{ m}\) &nbsp;&nbsp; D. \(14{,}6\text{ m}\) &nbsp;&nbsp; E. \(25{,}6\text{ m}\)</li>
  <li><strong>(Uraian — Skor 30)</strong> Diketahui \(\cos\alpha = \dfrac{5}{13}\) untuk sudut lancip \(\alpha\). Tentukan nilai \(\sin\alpha\) dan \(\tan\alpha\).</li>
  <li><strong>(Uraian STEM — Skor 30)</strong> Dari jarak \(20\text{ m}\) di depan gedung, siswa dengan tinggi mata \(1{,}5\text{ m}\) mengukur sudut elevasi puncak gedung sebesar \(30^\circ\). Hitung tinggi gedung tersebut (gunakan \(\sqrt{3} \approx 1{,}73\))!</li>
</ol>
<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN KHUSUS GURU: KISI-KISI &amp; KUNCI JAWABAN</h2>
<p><strong>Kunci PG (Skor 10/soal):</strong> <strong>1. A</strong> (\(AC=10, \sin A = 6/10 = 3/5\)) &nbsp;|&nbsp; <strong>2. B</strong> (\(\frac{1}{2}+\frac{1}{2}-1=0\)) &nbsp;|&nbsp; <strong>3. C</strong> (\(10\sin 60^\circ=5\sqrt{3}\)) &nbsp;|&nbsp; <strong>4. C</strong> (\(12\tan 45^\circ + 1{,}6 = 13{,}6\text{ m}\)).</p>
<p><strong>Kunci Uraian:</strong> <strong>No. 5:</strong> Sisi depan \(= \sqrt{13^2-5^2}=12\), sehingga \(\sin\alpha = \dfrac{12}{13}\) dan \(\tan\alpha = \dfrac{12}{5}\). <strong>No. 6:</strong> \(H = 20 \cdot \tan 30^\circ + 1{,}5 = \dfrac{20\sqrt{3}}{3} + 1{,}5 \approx 11{,}53 + 1{,}5 = 13{,}03\text{ m}\).</p>
HTML
    ],
];
