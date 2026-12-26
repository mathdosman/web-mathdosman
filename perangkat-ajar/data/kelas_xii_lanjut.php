<?php
/**
 * perangkat-ajar/data/kelas_xii_lanjut.php
 * Fase 4: Perangkat Ajar Lengkap Kelas XII (Fase F+ — Matematika Tingkat Lanjut, 160 JP/Tahun)
 * CP-TP, ATP, Prota/Promes/KKTP, 5 RPP Deep Learning & STEM (5+ hal. A4), dan Asesmen + Kisi-Kisi & Kunci.
 */

declare(strict_types=1);

return [
    [
        'slug' => 'cp-tp-matematika-kelas-12-lanjut',
        'track' => 'xii-lanjut', 'kelas' => '12', 'fase' => 'Fase F+', 'jalur' => 'Tingkat Lanjut',
        'type' => 'cp-tp', 'semester' => 'Ganjil & Genap', 'jp' => '160 JP / Tahun',
        'title' => 'CP Resmi Fase F+ & Penjabaran TP — Matematika Tingkat Lanjut Kelas XII',
        'subtitle' => 'Geometri Analitik (Irisan Kerucut), Limit, Turunan, Integral, & Distribusi Peluang (ML.12.1–ML.12.5)',
        'summary' => 'Dokumen fondasi kurikulum Kelas XII Matematika Tingkat Lanjut yang menjabarkan CP resmi Fase F+ menjadi 5 Tujuan Pembelajaran siap pakai untuk jalur STEM.',
        'updated_at' => '2026-12-26', 'order' => 45, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">CP Resmi Fase F+ &amp; Penjabaran Tujuan Pembelajaran (Kelas XII Tingkat Lanjut)</h2>
<p class="pa-intro-note">Matematika Tingkat Lanjut Kelas XII (5 JP/minggu × 32 minggu efektif = 160 JP/tahun) membekali siswa menuju perguruan tinggi sains, teknik, dan kedokteran melalui Geometri Analitik, Kalkulus (Limit, Turunan, Integral), serta Distribusi Peluang.</p>
<table class="pa-table">
  <thead><tr><th style="width:14%">Elemen</th><th style="width:34%">Capaian Pembelajaran (CP) Fase F+</th><th style="width:9%">Kode TP</th><th style="width:29%">Rumusan Tujuan Pembelajaran (TP)</th><th style="width:14%">Materi</th></tr></thead>
  <tbody>
    <tr><td><strong>Geometri</strong></td><td>Peserta didik dapat menyatakan lingkaran dan irisan kerucut (parabola, elips, hiperbola) dalam persamaan analitik serta menentukan garis singgungnya.</td><td class="text-center"><strong>ML.12.1</strong></td><td>Menentukan persamaan lingkaran, parabola, elips, dan hiperbola beserta unsur fokus/direktriks dan menerapkannya pada antena parabola &amp; orbit planet.</td><td>Geometri Analitik (Irisan Kerucut)</td></tr>
    <tr><td rowspan="3"><strong>Kalkulus</strong></td><td rowspan="3">Peserta didik dapat memahami konsep limit fungsi, turunan fungsi (serta penerapannya pada gradien dan optimasi), dan integral tak tentu/tentu (serta luas daerah).</td><td class="text-center"><strong>ML.12.2</strong></td><td>Menentukan nilai limit fungsi aljabar, tak hingga, dan trigonometri serta menafsirkan kekontinuan dan kecepatan sesaat.</td><td>Limit Fungsi</td></tr>
    <tr><td class="text-center"><strong>ML.12.3</strong></td><td>Menentukan turunan fungsi aljabar &amp; trigonometri (termasuk aturan rantai) dan menerapkannya pada gradien garis singgung, fungsi naik/turun, dan optimasi STEM.</td><td>Turunan Fungsi &amp; Optimasi</td></tr>
    <tr><td class="text-center"><strong>ML.12.4</strong></td><td>Menghitung integral tak tentu dan integral tentu (substitusi), serta menggunakannya untuk menentukan luas daerah di bawah kurva dan jarak tempuh.</td><td>Integral Tak Tentu &amp; Tentu</td></tr>
    <tr><td><strong>Analisis Data &amp; Peluang</strong></td><td>Peserta didik dapat memodelkan variabel acak diskrit (distribusi binomial) dan kontinu (distribusi normal) untuk pengambilan keputusan berbasis data.</td><td class="text-center"><strong>ML.12.5</strong></td><td>Menghitung peluang distribusi binomial dan distribusi normal baku (\(Z\)-score) untuk kontrol kualitas industri &amp; data pengukuran ilmiah.</td><td>Distribusi Binomial &amp; Normal</td></tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'atp-prota-kktp-kelas-12-lanjut',
        'track' => 'xii-lanjut', 'kelas' => '12', 'fase' => 'Fase F+', 'jalur' => 'Tingkat Lanjut',
        'type' => 'atp', 'semester' => 'Ganjil & Genap', 'jp' => '160 JP / Tahun',
        'title' => 'ATP, Prota & KKTP Lengkap — Matematika Tingkat Lanjut Kelas XII (160 JP)',
        'subtitle' => 'Alur Tujuan Pembelajaran (Semester 1 & 2), Alokasi 160 JP, dan Rubrik KKTP Kelas XII Tingkat Lanjut',
        'summary' => 'Dokumen lengkap ATP (160 JP / 32 minggu × 5 JP), Program Tahunan, dan Rubrik KKTP untuk Kelas XII Matematika Tingkat Lanjut.',
        'updated_at' => '2026-12-26', 'order' => 46, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">A. Alur Tujuan Pembelajaran (ATP) &amp; Prota — 160 JP (32 Minggu × 5 JP)</h2>
<table class="pa-table">
  <thead><tr><th style="width:9%">Sem</th><th style="width:10%">Kode</th><th style="width:37%">Unit Pembelajaran</th><th style="width:9%">JP</th><th style="width:35%">Konteks Integrasi STEM</th></tr></thead>
  <tbody>
    <tr><td class="text-center" rowspan="4"><strong>Ganjil</strong><br>90 JP</td><td class="text-center"><strong>ML.12.1</strong></td><td>Bab 1: Geometri Analitik (Lingkaran &amp; Irisan Kerucut)</td><td class="text-center">30 JP</td><td><em>Eng/Sci:</em> reflektor antena parabola &amp; orbit elips planet Kepler.</td></tr>
    <tr><td class="text-center"><strong>ML.12.2</strong></td><td>Bab 2: Limit Fungsi Aljabar, Tak Hingga &amp; Trigonometri</td><td class="text-center">25 JP</td><td><em>Sci:</em> kecepatan sesaat &amp; laju perubahan pada interval sangat kecil.</td></tr>
    <tr><td class="text-center"><strong>ML.12.3</strong></td><td>Bab 3: Turunan Fungsi Aljabar/Trigonometri &amp; Optimasi</td><td class="text-center">25 JP</td><td><em>Eng:</em> optimasi volume wadah &amp; biaya produksi minimum.</td></tr>
    <tr><td class="text-center"><strong>STS/SAS</strong></td><td>Sumatif Tengah &amp; Akhir Semester Ganjil</td><td class="text-center">10 JP</td><td>Evaluasi HOTS STEM.</td></tr>
    <tr><td class="text-center" rowspan="3"><strong>Genap</strong><br>70 JP</td><td class="text-center"><strong>ML.12.4</strong></td><td>Bab 4: Integral Tak Tentu, Tentu, &amp; Luas Daerah</td><td class="text-center">30 JP</td><td><em>Sci/Eng:</em> menghitung jarak dari grafik kecepatan &amp; luas penampang lengkung.</td></tr>
    <tr><td class="text-center"><strong>ML.12.5</strong></td><td>Bab 5: Distribusi Peluang Binomial &amp; Normal</td><td class="text-center">25 JP</td><td><em>Eng/Sci:</em> <em>Quality Control</em> produk pabrik &amp; distribusi tinggi/nilai (kurva lonceng).</td></tr>
    <tr><td class="text-center"><strong>US/TKA</strong></td><td>Sumatif Akhir Jenjang &amp; Penguatan UTBK-SNBT/Mandiri</td><td class="text-center">15 JP</td><td>Simulasi komprehensif Fase F+.</td></tr>
    <tr class="pa-row-grand"><td colspan="3" class="text-end"><strong>TOTAL ALOKASI 1 TAHUN PELAJARAN</strong></td><td class="text-center"><strong>160 JP</strong></td><td><strong>32 Minggu Efektif</strong></td></tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'prota-matematika-kelas-12-lanjut',
        'track' => 'xii-lanjut', 'kelas' => '12', 'fase' => 'Fase F+', 'jalur' => 'Tingkat Lanjut',
        'type' => 'prota', 'semester' => 'Ganjil & Genap', 'jp' => '160 JP / Tahun',
        'title' => 'Program Tahunan (Prota) Matematika Tingkat Lanjut Kelas XII (160 JP)',
        'subtitle' => 'Alokasi Waktu Tahunan 32 Minggu Efektif (5 JP/Minggu) Semester Ganjil & Genap',
        'summary' => 'Program Tahunan (Prota) siap cetak A4 untuk Matematika Tingkat Lanjut Kelas XII (160 JP): Geometri Analitik, Limit, Turunan, Integral, dan Distribusi Peluang.',
        'updated_at' => '2026-12-26', 'order' => 46.2, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">Program Tahunan (Prota) — 160 JP (32 Minggu Efektif × 5 JP)</h2>
<table class="pa-table">
  <thead><tr><th style="width:12%">Semester</th><th style="width:11%">Kode</th><th style="width:51%">Unit Pembelajaran</th><th style="width:12%">Alokasi</th><th style="width:14%">Minggu</th></tr></thead>
  <tbody>
    <tr><td class="text-center" rowspan="4"><strong>Ganjil</strong></td><td class="text-center">ML.12.1</td><td>Bab 1: Geometri Analitik (Lingkaran &amp; Irisan Kerucut)</td><td class="text-center">30 JP</td><td>6 Minggu</td></tr>
    <tr><td class="text-center">ML.12.2</td><td>Bab 2: Limit Fungsi Aljabar, Tak Hingga &amp; Trigonometri</td><td class="text-center">25 JP</td><td>5 Minggu</td></tr>
    <tr><td class="text-center">ML.12.3</td><td>Bab 3: Turunan Fungsi Aljabar/Trigonometri &amp; Optimasi</td><td class="text-center">25 JP</td><td>5 Minggu</td></tr>
    <tr><td class="text-center">STS/SAS</td><td>Sumatif Tengah &amp; Akhir Semester Ganjil</td><td class="text-center">10 JP</td><td>2 Minggu</td></tr>
    <tr class="pa-row-total"><td colspan="3" class="text-end"><strong>Subtotal Semester Ganjil</strong></td><td class="text-center"><strong>90 JP</strong></td><td><strong>18 Minggu</strong></td></tr>
    <tr><td class="text-center" rowspan="3"><strong>Genap</strong></td><td class="text-center">ML.12.4</td><td>Bab 4: Integral Tak Tentu, Tentu, &amp; Luas Daerah</td><td class="text-center">30 JP</td><td>6 Minggu</td></tr>
    <tr><td class="text-center">ML.12.5</td><td>Bab 5: Distribusi Peluang Binomial &amp; Normal</td><td class="text-center">25 JP</td><td>5 Minggu</td></tr>
    <tr><td class="text-center">US/TKA</td><td>Sumatif Akhir Jenjang &amp; Penguatan UTBK-SNBT/Mandiri</td><td class="text-center">15 JP</td><td>3 Minggu</td></tr>
    <tr class="pa-row-total"><td colspan="3" class="text-end"><strong>Subtotal Semester Genap</strong></td><td class="text-center"><strong>70 JP</strong></td><td><strong>14 Minggu</strong></td></tr>
    <tr class="pa-row-grand"><td colspan="3" class="text-end"><strong>TOTAL 1 TAHUN PELAJARAN</strong></td><td class="text-center"><strong>160 JP</strong></td><td><strong>32 Minggu</strong></td></tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'promes-matematika-kelas-12-lanjut',
        'track' => 'xii-lanjut', 'kelas' => '12', 'fase' => 'Fase F+', 'jalur' => 'Tingkat Lanjut',
        'type' => 'promes', 'semester' => 'Ganjil & Genap', 'jp' => '90 JP + 70 JP',
        'title' => 'Program Semester (Promes) Ganjil & Genap Matematika Tingkat Lanjut Kelas XII',
        'subtitle' => 'Matriks Distribusi Minggu Efektif (5 JP/Minggu) Juli–Desember & Januari–April',
        'summary' => 'Program Semester (Promes) Matematika Tingkat Lanjut Kelas XII berbentuk matriks mingguan siap pakai untuk administrasi guru dan supervisi.',
        'updated_at' => '2026-12-26', 'order' => 46.4, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">A. Program Semester Ganjil (90 JP — 18 Minggu × 5 JP)</h2>
<table class="pa-table pa-table-compact">
  <thead>
    <tr><th rowspan="2" style="width:10%">Kode</th><th rowspan="2" style="width:38%">Pokok Bahasan</th><th rowspan="2" style="width:7%">JP</th><th colspan="3">Jul</th><th colspan="4">Agu</th><th colspan="4">Sep</th><th colspan="4">Okt</th><th colspan="4">Nov</th><th colspan="2">Des</th></tr>
    <tr><th>3</th><th>4</th><th>5</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th></tr>
  </thead>
  <tbody class="text-center">
    <tr><td><strong>ML.12.1</strong></td><td class="text-start">Geometri Analitik (Lingkaran &amp; Irisan Kerucut)</td><td>30</td><td>5</td><td>5</td><td>5</td><td>5</td><td>5</td><td>5</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>ML.12.2</strong></td><td class="text-start">Limit Aljabar, Tak Hingga &amp; Trigonometri</td><td>25</td><td></td><td></td><td></td><td></td><td></td><td></td><td>5</td><td>5</td><td></td><td>5</td><td>5</td><td>5</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>STS</strong></td><td class="text-start">Sumatif Tengah Semester Ganjil</td><td>5</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>5</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>ML.12.3</strong></td><td class="text-start">Turunan Fungsi &amp; Optimasi STEM</td><td>25</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>5</td><td>5</td><td>5</td><td>5</td><td>5</td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>SAS</strong></td><td class="text-start">Sumatif Akhir Semester Ganjil</td><td>5</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>5</td><td>C</td></tr>
  </tbody>
</table>
<h2 class="pa-sec">B. Program Semester Genap (70 JP — 14 Minggu Efektif × 5 JP)</h2>
<table class="pa-table pa-table-compact">
  <thead>
    <tr><th rowspan="2" style="width:10%">Kode</th><th rowspan="2" style="width:42%">Pokok Bahasan</th><th rowspan="2" style="width:7%">JP</th><th colspan="4">Jan</th><th colspan="4">Feb</th><th colspan="4">Mar</th><th colspan="2">Apr</th></tr>
    <tr><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th></tr>
  </thead>
  <tbody class="text-center">
    <tr><td><strong>ML.12.4</strong></td><td class="text-start">Integral Tak Tentu, Tentu &amp; Luas Daerah</td><td>30</td><td>5</td><td>5</td><td>5</td><td>5</td><td>5</td><td>5</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>ML.12.5</strong></td><td class="text-start">Distribusi Peluang Binomial &amp; Normal</td><td>25</td><td></td><td></td><td></td><td></td><td></td><td></td><td>5</td><td>5</td><td>5</td><td>5</td><td>5</td><td></td><td></td><td></td></tr>
    <tr><td><strong>US/TKA</strong></td><td class="text-start">Sumatif Akhir Jenjang &amp; Penguatan UTBK</td><td>15</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>5</td><td>5</td><td>5</td></tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'kktp-matematika-kelas-12-lanjut',
        'track' => 'xii-lanjut', 'kelas' => '12', 'fase' => 'Fase F+', 'jalur' => 'Tingkat Lanjut',
        'type' => 'kktp', 'semester' => 'Ganjil & Genap', 'jp' => '5 TP Utama Fase F+',
        'title' => 'KKTP (Kriteria Ketercapaian Tujuan Pembelajaran) Matematika Tingkat Lanjut Kelas XII',
        'subtitle' => 'Rubrik 4 Interval Nilai per Tujuan Pembelajaran (Tuntas ≥ 75)',
        'summary' => 'Dokumen KKTP Matematika Tingkat Lanjut Kelas XII lengkap dengan deskripsi rubrik ketercapaian untuk Geometri Analitik, Limit, Turunan, Integral, dan Distribusi Peluang.',
        'updated_at' => '2026-12-26', 'order' => 46.6, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">Rubrik KKTP Matematika Tingkat Lanjut Kelas XII (Tuntas ≥ 75)</h2>
<p class="pa-intro-note">Batas ketuntasan minimal ditetapkan pada kategori <strong>Baik (75–87)</strong>; peserta didik dengan capaian &lt; 75 mengikuti program remedial terarah.</p>
<table class="pa-table">
  <thead><tr><th style="width:10%">Kode</th><th style="width:22%">Perlu Bimbingan (0–55)</th><th style="width:23%">Cukup (56–74)</th><th style="width:23%">Baik / Tuntas (75–87)</th><th style="width:22%">Sangat Baik (88–100)</th></tr></thead>
  <tbody>
    <tr><td class="text-center"><strong>ML.12.1</strong></td><td>Belum memahami persamaan lingkaran pusat \((a,b)\).</td><td>Mampu lingkaran dasar, belum tepat pada parabola/elips.</td><td>Mampu menentukan unsur &amp; persamaan irisan kerucut.</td><td>Mampu memodelkan fokus antena parabola/orbit elips.</td></tr>
    <tr><td class="text-center"><strong>ML.12.2</strong></td><td>Belum menguasai pemfaktoran bentuk tak tentu \(0/0\).</td><td>Mampu limit aljabar rutin, keliru pada limit trigonometri/tak hingga.</td><td>Mampu menentukan limit aljabar, tak hingga, &amp; trigonometri.</td><td>Mampu menganalisis kekontinuan dan kecepatan sesaat STEM.</td></tr>
    <tr><td class="text-center"><strong>ML.12.3</strong></td><td>Belum memahami aturan pangkat turunan dasar.</td><td>Mampu turunan dasar, keliru pada aturan rantai/optimasi.</td><td>Mampu menentukan turunan, gradien, &amp; nilai stasioner/optimasi.</td><td>Mampu menyelesaikan optimasi teknik/biaya secara mandiri.</td></tr>
    <tr><td class="text-center"><strong>ML.12.4</strong></td><td>Belum memahami integral sebagai anti-turunan.</td><td>Mampu integral polinomial dasar, keliru pada substitusi/batas luas.</td><td>Mampu menghitung integral tak tentu, tentu, &amp; luas daerah.</td><td>Mampu memodelkan jarak tempuh &amp; luas lengkung STEM.</td></tr>
    <tr><td class="text-center"><strong>ML.12.5</strong></td><td>Belum memahami variabel acak diskrit/kontinu.</td><td>Mampu peluang binomial sederhana, keliru pada konversi skor-\(Z\).</td><td>Mampu menghitung peluang binomial &amp; normal memakai tabel \(Z\).</td><td>Mampu menerapkan distribusi normal pada analisis <em>Quality Control</em>.</td></tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'rpp-stem-matematika-kelas-12-geometri-analitik',
        'track' => 'xii-lanjut', 'kelas' => '12', 'fase' => 'Fase F+', 'jalur' => 'Tingkat Lanjut',
        'type' => 'rpp-stem', 'semester' => 'Ganjil', 'jp' => '30 JP (6 Minggu)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 1: Geometri Analitik & Irisan Kerucut (Kelas XII TL)',
        'subtitle' => '5+ Halaman A4 Lengkap: Identitas, STEM Antena Parabola & Orbit Planet, Skenario Deep Learning, Materi, LKPD, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5+ halaman A4 standar supervisi Bab 1 Geometri Analitik (Lingkaran, Parabola, Elips, Hiperbola) dengan konteks STEM antena parabola & astronomi.',
        'updated_at' => '2026-12-26', 'order' => 47, 'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Tingkat Lanjut', 'fase' => 'Fase F+', 'kelas' => 'XII', 'semester' => 'Ganjil',
            'bab' => 'Bab 1: Geometri Analitik (Lingkaran & Irisan Kerucut)', 'jp' => '30 JP (6 Minggu × 5 JP)',
            'kompetensi_awal' => 'Jarak dua titik, melengkapkan kuadrat sempurna, dan fungsi kuadrat.',
            'kode_tp' => 'ML.12.1',
            'cp' => 'Peserta didik dapat menyatakan lingkaran dan irisan kerucut (parabola, elips, hiperbola) dalam persamaan analitik serta menentukan garis singgungnya.',
            'tp' => 'Peserta didik mampu menentukan persamaan & unsur lingkaran, parabola, elips, dan hiperbola, serta menerapkan sifat titik fokus parabola pada perancangan reflektor antena/kompor surya.',
            'iktp' => [
                'Menentukan pusat, jari-jari, dan persamaan garis singgung lingkaran.',
                'Menentukan puncak, fokus, dan direktriks parabola \(y^2=4px\) atau \(x^2=4py\).',
                'Menentukan pusat, fokus, dan sumbu mayor/minor elips \(\frac{x^2}{a^2}+\frac{y^2}{b^2}=1\) serta hiperbola.',
            ],
            'pemahaman_bermakna' => 'Sifat refleksi titik fokus irisan kerucut dimanfaatkan manusia untuk menangkap sinyal satelit (antena parabola), memusatkan panas matahari (kompor surya), hingga memahami orbit planet.',
            'pertanyaan_pemantik' => [
                'Mengapa penerima (LNB) pada antena parabola satelit harus dipasang tepat di satu titik tertentu di depan piringan?',
                'Mengapa lintasan planet mengelilingi Matahari berbentuk elips dengan Matahari di salah satu fokusnya?',
            ],
            'stem' => [
                'S' => 'Hukum pemantulan cahaya/gelombang radio ke titik fokus parabola &amp; Hukum I Kepler (orbit elips).',
                'T' => 'Visualisasi dinamis irisan kerucut &amp; garis singgung menggunakan <strong>GeoGebra 3D / Desmos</strong>.',
                'E' => 'Menghitung posisi tepat titik fokus \(p\) untuk pemasangan LNB antena parabola atau kompor surya.',
                'M' => '\((x-a)^2+(y-b)^2=r^2\), \(x^2=4py\), \(\dfrac{x^2}{a^2}+\dfrac{y^2}{b^2}=1\) (\(c^2=a^2-b^2\)), \(\dfrac{x^2}{a^2}-\dfrac{y^2}{b^2}=1\).',
            ],
            'pendahuluan' => 'Guru menunjukkan gambar antena parabola dan kompor surya, menanyakan letak titik panas/fokusnya, lalu menyampaikan tujuan pembelajaran.',
            'memahami' => 'Siswa mengeksplorasi persamaan baku lingkaran, parabola, elips, dan hiperbola serta relasi parameter \(a, b, c, p\) melalui GeoGebra.',
            'mengaplikasi' => 'Kelompok mengerjakan <strong>LKPD STEM Desain Reflektor Kompor Surya Parabola</strong>: menentukan persamaan parabola dari diameter & kedalaman piringan, lalu menghitung jarak titik fokus \(p\).',
            'merefleksi' => 'Kelompok mempresentasikan rancangan titik fokus dan membandingkan pengaruh kedalaman piringan terhadap letak fokus.',
            'penutup' => 'Siswa merangkum perbedaan ciri persamaan 4 irisan kerucut, mengerjakan <em>Exit Ticket</em>, dan refleksi.',
            'materi_html' => '<div class="pa-box"><strong>Ringkasan Irisan Kerucut (Pusat/Puncak di \((0,0)\)):</strong><br>&bull; Lingkaran: \(x^2+y^2=r^2\) &nbsp;|&nbsp; Parabola: \(x^2=4py\) (Fokus \((0,p)\)) atau \(y^2=4px\) (Fokus \((p,0)\))<br>&bull; Elips: \(\dfrac{x^2}{a^2}+\dfrac{y^2}{b^2}=1\) (\(c=\sqrt{a^2-b^2}\)) &nbsp;|&nbsp; Hiperbola: \(\dfrac{x^2}{a^2}-\dfrac{y^2}{b^2}=1\) (\(c=\sqrt{a^2+b^2}\))</div>',
            'contoh_html' => '<strong>Contoh STEM:</strong> Piringan parabola berdiameter \(80\text{ cm}\) (\(x=40\)) dan kedalaman \(20\text{ cm}\) (\(y=20\)). Dari \(x^2=4py \Rightarrow 40^2 = 4p(20) \Rightarrow p = 20\text{ cm}\) di atas puncak.',
            'lkpd_judul' => 'Desain Titik Fokus Antena Parabola & Kompor Surya',
            'lkpd_tujuan' => 'Menentukan persamaan parabola dan posisi titik fokus dari dimensi piringan reflektor.',
            'lkpd_konteks' => 'Tim STEM sekolah merancang kompor surya berbentuk parabola dengan diameter mulut \(120\text{ cm}\) dan kedalaman \(30\text{ cm}\).',
            'lkpd_tugas' => [
                'Letakkan puncak parabola di titik asal \((0,0)\) membuka ke atas, lalu tentukan koordinat titik tepi piringan!',
                'Substitusikan ke \(x^2 = 4py\) untuk menemukan nilai \(p\) dan koordinat titik fokus tempat panci diletakkan!',
                'Sketsa penampang parabola lengkap dengan titik fokusnya pada bidang Kartesius/Desmos.',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Tentukan fokus parabola \(y^2 = 12x\). <em>(Kunci: \((3,0)\))</em></li><li>Tentukan jarak fokus \(c\) dari elips \(\frac{x^2}{25}+\frac{y^2}{9}=1\). <em>(Kunci: \(c=4\))</em></li></ol>',
            'glosarium' => [
                'Titik Fokus' => 'Titik tetap tempat seluruh sinar sejajar sumbu simetri parabola dipantulkan berkumpul.',
                'Irisan Kerucut' => 'Kurva yang terbentuk dari perpotongan bidang datar dengan kerucut (lingkaran, parabola, elips, hiperbola).',
            ],
        ]),
    ],

    [
        'slug' => 'rpp-stem-matematika-kelas-12-limit',
        'track' => 'xii-lanjut', 'kelas' => '12', 'fase' => 'Fase F+', 'jalur' => 'Tingkat Lanjut',
        'type' => 'rpp-stem', 'semester' => 'Ganjil', 'jp' => '25 JP (5 Minggu)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 2: Limit Fungsi Aljabar & Trigonometri (Kelas XII TL)',
        'subtitle' => '5+ Halaman A4 Lengkap: Identitas, STEM Kecepatan Sesaat & Asimtot, Skenario Deep Learning, Materi, LKPD, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5+ halaman A4 standar supervisi Bab 2 Limit Fungsi Aljabar, Tak Hingga, dan Trigonometri sebagai fondasi Kalkulus STEM.',
        'updated_at' => '2026-12-26', 'order' => 48, 'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Tingkat Lanjut', 'fase' => 'Fase F+', 'kelas' => 'XII', 'semester' => 'Ganjil',
            'bab' => 'Bab 2: Limit Fungsi Aljabar, Tak Hingga, & Trigonometri', 'jp' => '25 JP (5 Minggu × 5 JP)',
            'kompetensi_awal' => 'Pemfaktoran polinomial, rasionalisasi akar, dan identitas trigonometri.',
            'kode_tp' => 'ML.12.2',
            'cp' => 'Peserta didik dapat memahami konsep limit fungsi aljabar dan trigonometri serta menggunakannya untuk menganalisis perilaku fungsi.',
            'tp' => 'Peserta didik mampu menjelaskan makna intuitif limit kiri/kanan, menyelesaikan limit bentuk tak tentu \(\frac{0}{0}\) & \(\frac{\infty}{\infty}\) (aljabar & trigonometri), serta memodelkan kecepatan sesaat.',
            'iktp' => [
                'Menentukan nilai limit melalui pendekatan numerik/grafik serta substitusi langsung.',
                'Menyelesaikan limit bentuk tak tentu \(\frac{0}{0}\) dengan pemfaktoran, perkalian sekawan, dan identitas trigonometri.',
                'Menentukan limit di ketakhinggaan untuk menaksir perilaku jangka panjang sistem STEM.',
            ],
            'pemahaman_bermakna' => 'Limit adalah jembatan menuju kalkulus: ia memungkinkan kita mendefinisikan kecepatan tepat pada satu detik tertentu serta perilaku jangka panjang (<em>steady state</em>) suatu sistem fisis.',
            'pertanyaan_pemantik' => [
                'Speedometer mobil menunjukkan 60 km/jam pada satu titik waktu (\(\Delta t \to 0\)); bagaimana menghitung kecepatan saat jarak dan waktu keduanya mendekati 0?',
                'Mengapa \(\lim_{x\to 0} \frac{\sin x}{x} = 1\) padahal substitusi langsung menghasilkan \(\frac{0}{0}\)?',
            ],
            'stem' => [
                'S' => 'Kecepatan sesaat benda jatuh bebas \(v = \lim_{\Delta t\to 0}\frac{\Delta s}{\Delta t}\) dan batas konsentrasi obat jangka panjang.',
                'T' => 'Membuat tabel pendekatan numerik \(x \to c\) dan melihat grafik lubang (<em>hole</em>) di <strong>Desmos / Spreadsheet</strong>.',
                'E' => 'Menganalisis perilaku asimtotik (stabilitas) rangkaian atau suhu pendinginan saat \(t \to \infty\).',
                'M' => '\(\lim_{x\to 0}\dfrac{\sin ax}{bx} = \dfrac{a}{b}\), \(\lim_{x\to 0}\dfrac{\tan ax}{bx} = \dfrac{a}{b}\), dan teknik faktorisasi/sekawan.',
            ],
            'pendahuluan' => 'Guru memantik kelas dengan foto speedometer dan pertanyaan "bagaimana mengukur kecepatan pada selang waktu 0 detik?", lalu menyampaikan tujuan belajar.',
            'memahami' => 'Siswa mengisi tabel numerik untuk \(f(x)=\frac{\sin x}{x}\) saat \(x=0{,}1; 0{,}01; 0{,}001\) (radian) untuk menemukan secara empiris bahwa nilainya mendekati 1.',
            'mengaplikasi' => 'Kelompok mengerjakan <strong>LKPD STEM Kecepatan Sesaat & Limit Tak Hingga</strong>: menghitung laju sesaat benda dan batas jangka panjang konsentrasi polutan.',
            'merefleksi' => 'Kelompok mempresentasikan perbandingan hasil tabel numerik vs metode aljabar; guru menegaskan perbedaan nilai fungsi \(f(c)\) dan nilai limit \(\lim_{x\to c} f(x)\).',
            'penutup' => 'Siswa merangkum strategi penyelesaian limit, mengerjakan <em>Exit Ticket</em>, dan refleksi.',
            'materi_html' => '<div class="pa-box"><strong>Identitas Limit Penting:</strong><br>&bull; Aljabar \(0/0\): faktorkan atau kalikan sekawan.<br>&bull; Trigonometri: \(\lim_{x\to 0}\dfrac{\sin ax}{bx} = \lim_{x\to 0}\dfrac{\tan ax}{bx} = \dfrac{a}{b}\), dan \(1-\cos ax = 2\sin^2\left(\frac{ax}{2}\right)\).</div>',
            'contoh_html' => '<strong>Contoh:</strong> \(\lim_{x\to 0} \dfrac{\sin 6x}{\tan 2x} = \dfrac{6}{2} = 3\).',
            'lkpd_judul' => 'Eksplorasi Kecepatan Sesaat & Stabilitas Jangka Panjang',
            'lkpd_tujuan' => 'Menghitung limit aljabar, tak hingga, dan trigonometri serta menafsirkan maknanya dalam sains.',
            'lkpd_konteks' => 'Posisi benda jatuh dinyatakan \(s(t) = 5t^2\) meter, sedangkan konsentrasi zat dalam tangki mengikuti \(C(t) = \dfrac{40t + 10}{2t + 5}\) mg/L.',
            'lkpd_tugas' => [
                'Hitung kecepatan sesaat pada \(t = 3\) detik menggunakan \(v(3) = \lim_{h\to 0} \dfrac{s(3+h) - s(3)}{h}\).',
                'Hitung konsentrasi jangka panjang zat saat \(t \to \infty\): \(\lim_{t\to\infty} C(t)\) dan jelaskan maknanya!',
                'Tentukan nilai \(\lim_{x\to 0} \dfrac{1 - \cos 4x}{2x^2}\) menggunakan identitas sudut rangkap!',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Hitung \(\lim_{x\to 2}\dfrac{x^2-4}{x-2}\). <em>(Kunci: \(4\))</em></li><li>Hitung \(\lim_{x\to 0}\dfrac{\sin 5x}{3x}\). <em>(Kunci: \(\frac{5}{3}\))</em></li></ol>',
            'glosarium' => [
                'Bentuk Tak Tentu' => 'Ekspresi seperti \(\frac{0}{0}\) atau \(\frac{\infty}{\infty}\) yang nilainya belum bisa ditentukan sebelum disederhanakan.',
                'Asimtot Horizontal' => 'Garis mendatar \(y=L\) yang didekati grafik fungsi saat \(x \to \pm\infty\).',
            ],
        ]),
    ],

    [
        'slug' => 'rpp-stem-matematika-kelas-12-turunan',
        'track' => 'xii-lanjut', 'kelas' => '12', 'fase' => 'Fase F+', 'jalur' => 'Tingkat Lanjut',
        'type' => 'rpp-stem', 'semester' => 'Ganjil', 'jp' => '25 JP (5 Minggu)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 3: Turunan Fungsi & Optimasi (Kelas XII TL)',
        'subtitle' => '5+ Halaman A4 Lengkap: Identitas, STEM Optimasi Kemasan & Biaya, Skenario Deep Learning, Materi, LKPD, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5+ halaman A4 standar supervisi Bab 3 Turunan Fungsi Aljabar/Trigonometri dan Aplikasi Optimasi berbasis PjBL–STEM.',
        'updated_at' => '2026-12-26', 'order' => 49, 'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Tingkat Lanjut', 'fase' => 'Fase F+', 'kelas' => 'XII', 'semester' => 'Ganjil',
            'bab' => 'Bab 3: Turunan Fungsi dan Aplikasi Optimasi', 'jp' => '25 JP (5 Minggu × 5 JP)',
            'model' => '<em>Project Based Learning</em> (PjBL) Terintegrasi <strong>STEM</strong>',
            'kompetensi_awal' => 'Limit fungsi, gradien garis lurus, dan operasi aljabar/trigonometri.',
            'kode_tp' => 'ML.12.3',
            'cp' => 'Peserta didik dapat menentukan turunan fungsi aljabar dan trigonometri serta menerapkannya untuk gradien garis singgung, fungsi naik/turun, dan optimasi.',
            'tp' => 'Peserta didik mampu menggunakan aturan pangkat, hasil kali, hasil bagi, dan aturan rantai untuk menurunkan fungsi, serta menyelesaikan masalah optimasi maksimum/minimum teknik dan ekonomi.',
            'iktp' => [
                'Menentukan \(f\'(x)\) fungsi aljabar & trigonometri menggunakan aturan rantai, perkalian, dan pembagian.',
                'Menentukan persamaan garis singgung kurva serta interval fungsi naik (\(f\'(x)>0\)) dan turun (\(f\'(x)<0\)).',
                'Menyelesaikan masalah optimasi (volume maksimum, luas maksimum, biaya minimum) menggunakan syarat stasioner \(f\'(x)=0\).',
            ],
            'pemahaman_bermakna' => 'Turunan adalah alat optimasi paling ampuh dalam sains dan teknik—mulai dari merancang kaleng minuman paling hemat aluminium hingga memaksimalkan efisiensi mesin.',
            'pertanyaan_pemantik' => [
                'Mengapa kaleng minuman atau kotak kemasan diproduksi dengan perbandingan tinggi dan diameter tertentu?',
                'Apa arti geometris dari kondisi \(f\'(x) = 0\) di puncak bukit atau dasar lembah sebuah grafik?',
            ],
            'stem' => [
                'S' => 'Hubungan posisi \(s(t)\), kecepatan \(v(t)=s\'(t)\), dan percepatan \(a(t)=v\'(t)\) pada kinematika.',
                'T' => 'Memplot \(f(x)\) dan turunannya \(f\'(x)\) secara bersamaan di <strong>Desmos</strong> untuk memverifikasi titik stasioner.',
                'E' => 'Merancang dimensi kotak/tangki terbuka agar volume maksimum dengan luas bahan tetap.',
                'M' => '\((x^n)\'=nx^{n-1}\), \((uv)\'=u\'v+uv\'\), \((\sin u)\'=u\'\cos u\), stasioner \(f\'(x)=0\), uji turunan kedua \(f\'\'(x)\).',
            ],
            'pendahuluan' => 'Guru menunjukkan dua kotak dari luas karton sama namun volumenya berbeda, menanyakan ukuran paling optimal, dan menyampaikan tujuan belajar.',
            'memahami' => 'Siswa mengaitkan limit gradien tali busur dengan garis singgung serta melatih aturan rantai pada fungsi aljabar & trigonometri.',
            'mengaplikasi' => 'Kelompok mengerjakan <strong>LKPD STEM Optimasi Kotak Karton</strong>: menyusun fungsi volume \(V(x)\), mencari \(V\'(x)=0\), dan memverifikasi nilai maksimumnya di Desmos.',
            'merefleksi' => 'Kelompok mempresentasikan bukti uji turunan kedua (\(V\'\'(x) < 0\)) untuk memastikan titik kritis benar-benar maksimum.',
            'penutup' => 'Siswa merangkum algoritma optimasi kalkulus, mengerjakan <em>Exit Ticket</em>, dan refleksi.',
            'materi_html' => '<div class="pa-box"><strong>Aturan Turunan &amp; Optimasi:</strong><br>&bull; \((u\cdot v)\' = u\'v + uv\'\) &nbsp;|&nbsp; \(\left(\dfrac{u}{v}\right)\' = \dfrac{u\'v - uv\'}{v^2}\) &nbsp;|&nbsp; Aturan rantai: \(\dfrac{dy}{dx} = \dfrac{dy}{du}\cdot\dfrac{du}{dx}\)<br>&bull; Trigonometri: \((\sin x)\'=\cos x\), \((\cos x)\'=-\sin x\), \((\tan x)\'=\sec^2 x\)<br>&bull; Stasioner: \(f\'(x)=0\) (maksimum jika \(f\'\'(x)<0\), minimum jika \(f\'\'(x)>0\)).</div>',
            'contoh_html' => '<strong>Contoh STEM:</strong> Luas lahan persegi panjang berpagar keliling \(40\text{ m}\): \(p+l=20 \Rightarrow L(x)=x(20-x)=20x-x^2\). Stasioner \(L\'(x)=20-2x=0 \Rightarrow x=10\text{ m}\), luas maks \(= 100\text{ m}^2\).',
            'lkpd_judul' => 'Rekayasa Optimasi Volume Kotak Kemasan Hemat Bahan',
            'lkpd_tujuan' => 'Menerapkan syarat stasioner turunan pertama dan uji turunan kedua untuk memaksimalkan volume wadah.',
            'lkpd_konteks' => 'Selembar plat aluminium persegi berukuran \(24\text{ cm} \times 24\text{ cm}\) dipotong sudutnya sebesar \(x \times x\text{ cm}\) lalu dilipat menjadi kotak tanpa tutup.',
            'lkpd_tugas' => [
                'Susun fungsi volume \(V(x) = x(24-2x)^2\) dan jabarkan ke bentuk polinomial.',
                'Tentukan turunan pertama \(V\'(x)\) dan cari nilai \(x\) pembuat stasioner \(V\'(x) = 0\) pada domain \(0 < x < 12\).',
                'Gunakan uji turunan kedua \(V\'\'(x)\) untuk membuktikan volume maksimum dan hitung volume maksimumnya!',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Tentukan turunan \(f(x)=\sin(3x^2+1)\). <em>(Kunci: \(6x\cos(3x^2+1)\))</em></li></ol>',
            'glosarium' => [
                'Titik Stasioner' => 'Titik di mana laju perubahan sesaat nol (\(f\'(x)=0\)), kandidat nilai maksimum/minimum.',
                'Aturan Rantai' => 'Aturan menurunkan fungsi komposisi dengan mengalikan turunan luar dan turunan dalam.',
            ],
        ]),
    ],

    [
        'slug' => 'rpp-stem-matematika-kelas-12-integral',
        'track' => 'xii-lanjut', 'kelas' => '12', 'fase' => 'Fase F+', 'jalur' => 'Tingkat Lanjut',
        'type' => 'rpp-stem', 'semester' => 'Genap', 'jp' => '30 JP (6 Minggu)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 4: Integral Tak Tentu, Tentu & Luas Daerah (Kelas XII TL)',
        'subtitle' => '5+ Halaman A4 Lengkap: Identitas, STEM Jarak Tempuh & Luas Lengkung, Skenario Deep Learning, Materi, LKPD, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5+ halaman A4 standar supervisi Bab 4 Integral Tak Tentu, Integral Tentu, Metode Substitusi, dan Luas Daerah berbasis STEM.',
        'updated_at' => '2026-12-26', 'order' => 50, 'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Tingkat Lanjut', 'fase' => 'Fase F+', 'kelas' => 'XII', 'semester' => 'Genap',
            'bab' => 'Bab 4: Integral Tak Tentu, Integral Tentu, & Luas Daerah', 'jp' => '30 JP (6 Minggu × 5 JP)',
            'kompetensi_awal' => 'Turunan fungsi aljabar dan menggambar sketsa kurva parabola/garis.',
            'kode_tp' => 'ML.12.4',
            'cp' => 'Peserta didik dapat memahami konsep integral tak tentu dan integral tentu serta menggunakannya untuk menghitung luas daerah.',
            'tp' => 'Peserta didik mampu menghitung integral tak tentu & tentu (aturan pangkat & substitusi), serta menerapkannya untuk menghitung luas daerah antara kurva dan jarak tempuh benda.',
            'iktp' => [
                'Menentukan anti-turunan (integral tak tentu) fungsi aljabar dan metode substitusi sederhana.',
                'Menghitung integral tentu \(\int_a^b f(x)\,dx = F(b) - F(a)\) berdasarkan Teorema Dasar Kalkulus.',
                'Menghitung luas daerah di bawah kurva dan antara dua kurva serta jarak tempuh dari grafik kecepatan \(v(t)\).',
            ],
            'pemahaman_bermakna' => 'Integral adalah kebalikan turunan sekaligus alat penjumlahan kontinu untuk menghitung luas bidang lengkung, volume tangki, hingga total energi/jarak yang ditempuh.',
            'pertanyaan_pemantik' => [
                'Bagaimana cara menghitung luas sebidang tanah yang salah satu sisinya dibatasi aliran sungai melengkung?',
                'Jika kita hanya tahu grafik kecepatan mobil \(v(t)\) dari detik 0 sampai 10, bagaimana menghitung total jarak tempuhnya?',
            ],
            'stem' => [
                'S' => 'Perpindahan/jarak sebagai luas di bawah kurva kecepatan \(s = \int_{t_1}^{t_2} v(t)\,dt\) dan usaha mekanik \(W = \int F\,dx\).',
                'T' => 'Visualisasi jumlah Riemann dan arsiran integral tentu menggunakan <strong>Desmos / GeoGebra</strong>.',
                'E' => 'Menghitung luas penampang lengkung jembatan atau volume air yang mengalir dari fungsi debit \(Q(t)\).',
                'M' => '\(\int x^n\,dx = \dfrac{x^{n+1}}{n+1}+C\) (\(n\neq -1\)), \(\int_a^b f(x)\,dx = F(b)-F(a)\), \(L = \int_a^b (y_{\text{atas}}-y_{\text{bawah}})\,dx\).',
            ],
            'pendahuluan' => 'Guru menampilkan gambar peta lahan bertepi lengkung dan grafik \(v(t)\), memantik ide menjumlahkan persegi panjang tipis (Riemann), lalu menyampaikan tujuan belajar.',
            'memahami' => 'Siswa mengeksplorasi jumlah Riemann di GeoGebra saat jumlah partisi \(n \to \infty\) dan menghubungkannya dengan Teorema Dasar Kalkulus.',
            'mengaplikasi' => 'Kelompok mengerjakan <strong>LKPD STEM Debit Air & Luas Penampang</strong>: menghitung total volume air dari fungsi debit \(Q(t)\) dan luas daerah antara parabola dan garis.',
            'merefleksi' => 'Kelompok mempresentasikan sketsa daerah arsiran dan batas integrasi \([a,b]\); guru menegaskan pentingnya sketsa agar luas tidak bernilai negatif.',
            'penutup' => 'Siswa merangkum teknik integrasi & luas daerah, mengerjakan <em>Exit Ticket</em>, dan refleksi.',
            'materi_html' => '<div class="pa-box"><strong>Rumus Dasar Integral:</strong><br>&bull; \(\int ax^n\,dx = \dfrac{a}{n+1}x^{n+1} + C\) (\(n \neq -1\)) &nbsp;|&nbsp; Teorema Dasar: \(\int_a^b f(x)\,dx = F(b) - F(a)\)<br>&bull; Luas antara dua kurva: \(L = \int_a^b \big(f(x) - g(x)\big)\,dx\) dengan \(f(x) \ge g(x)\) pada \([a,b]\).</div>',
            'contoh_html' => '<strong>Contoh STEM:</strong> Kecepatan mobil \(v(t) = 3t^2 + 2t\) m/s. Jarak tempuh pada \(t=0\) sampai \(t=2\) detik adalah \(s = \int_0^2 (3t^2+2t)\,dt = [t^3+t^2]_0^2 = 8 + 4 = 12\text{ m}\).',
            'lkpd_judul' => 'Menghitung Total Volume Aliran & Luas Penampang Lengkung',
            'lkpd_tujuan' => 'Menerapkan integral tentu untuk menghitung akumulasi debit air dan luas daerah antara dua kurva.',
            'lkpd_konteks' => 'Sebuah pompa mengalirkan air dengan debit \(Q(t) = 6t^2 + 4t\) liter/menit selama 3 menit pertama (\(0 \le t \le 3\)). Sementara itu, desain jendela lengkung dibatasi \(y = 4 - x^2\) dan sumbu-\(X\).',
            'lkpd_tugas' => [
                'Hitung total volume air yang tertampung selama 3 menit pertama menggunakan \(V = \int_0^3 Q(t)\,dt\).',
                'Tentukan titik potong kurva \(y = 4 - x^2\) dengan sumbu-\(X\) dan sketsa daerah jendelanya.',
                'Hitung luas kaca yang dibutuhkan untuk jendela lengkung tersebut dengan integral tentu!',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Hitung \(\int_1^3 (3x^2 - 2x)\,dx\). <em>(Kunci: \([x^3-x^2]_1^3 = 18 - 0 = 18\))</em></li></ol>',
            'glosarium' => [
                'Anti-Turunan' => 'Fungsi \(F(x)\) yang turunannya sama dengan \(f(x)\), ditulis \(\int f(x)\,dx\).',
                'Jumlah Riemann' => 'Aproksimasi luas di bawah kurva dengan menjumlahkan luas persegi panjang tipis.',
            ],
        ]),
    ],

    [
        'slug' => 'rpp-stem-matematika-kelas-12-distribusi-peluang',
        'track' => 'xii-lanjut', 'kelas' => '12', 'fase' => 'Fase F+', 'jalur' => 'Tingkat Lanjut',
        'type' => 'rpp-stem', 'semester' => 'Genap', 'jp' => '25 JP (5 Minggu)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 5: Distribusi Binomial & Normal (Kelas XII TL)',
        'subtitle' => '5+ Halaman A4 Lengkap: Identitas, STEM Quality Control Pabrik & Kurva Lonceng, Skenario Deep Learning, Materi, LKPD, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5+ halaman A4 standar supervisi Bab 5 Distribusi Peluang Binomial dan Distribusi Normal Baku (Z-Score) berbasis STEM kontrol kualitas.',
        'updated_at' => '2026-12-26', 'order' => 51, 'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Tingkat Lanjut', 'fase' => 'Fase F+', 'kelas' => 'XII', 'semester' => 'Genap',
            'bab' => 'Bab 5: Distribusi Peluang Binomial dan Distribusi Normal', 'jp' => '25 JP (5 Minggu × 5 JP)',
            'kompetensi_awal' => 'Kombinasi \(C(n,r)\), peluang kejadian saling bebas, mean, dan simpangan baku.',
            'kode_tp' => 'ML.12.5',
            'cp' => 'Peserta didik dapat memodelkan variabel acak diskrit (distribusi binomial) dan kontinu (distribusi normal) untuk pengambilan keputusan.',
            'tp' => 'Peserta didik mampu menghitung peluang distribusi binomial \(P(X=k)\) serta mengonversi data kontinu ke skor baku \(Z\) pada distribusi normal untuk kontrol kualitas industri.',
            'iktp' => [
                'Mengidentifikasi 4 syarat percobaan binomial dan menghitung \(P(X=k) = C(n,k)p^k(1-p)^{n-k}\).',
                'Mengubah variabel acak normal \(X \sim N(\mu, \sigma^2)\) ke skor baku \(Z = \frac{X-\mu}{\sigma}\).',
                'Membaca tabel distribusi normal baku \(Z\) untuk menentukan proporsi produk layak jual.',
            ],
            'pemahaman_bermakna' => 'Distribusi binomial dan kurva lonceng (normal) adalah standar emas kontrol mutu industri (<em>Six Sigma</em>), riset medis, hingga penilaian ujian berskala nasional.',
            'pertanyaan_pemantik' => [
                'Jika pabrik lampu memiliki tingkat keberhasilan 90%, berapa peluang tepat 4 dari 5 lampu sampel menyala normal?',
                'Mengapa tinggi badan manusia, nilai ujian nasional, dan berat bersih kemasan pabrik hampir selalu membentuk kurva lonceng simetris?',
            ],
            'stem' => [
                'S' => 'Sebaran sifat biologis (tinggi badan, tekanan darah) yang mengikuti kurva normal.',
                'T' => 'Menghitung <code>BINOM.DIST</code> dan <code>NORM.DIST</code> otomatis di <strong>Spreadsheet</strong>.',
                'E' => '<em>Quality Control</em> pabrik: menaksir persentase produk yang lolos standar berat \(\mu \pm 2\sigma\).',
                'M' => '\(P(X=k)=C(n,k)p^k q^{n-k}\), \(Z=\dfrac{X-\mu}{\sigma}\), dan aturan empiris \(68\%\text{–}95\%\text{–}99{,}7\%\).',
            ],
            'pendahuluan' => 'Guru menampilkan kurva lonceng distribusi nilai & kasus uji sampel produk pabrik, lalu menyampaikan tujuan pembelajaran.',
            'memahami' => 'Siswa membedakan variabel acak diskrit (binomial: cacah sukses/gagal) vs kontinu (normal: hasil pengukuran) dan melatih pembacaan tabel \(Z\).',
            'mengaplikasi' => 'Kelompok mengerjakan <strong>LKPD STEM Quality Control Industri</strong>: menghitung peluang cacat sampel (binomial) dan persentase produk lolos standar (normal \(Z\)).',
            'merefleksi' => 'Kelompok mempresentasikan keputusan apakah mesin pabrik perlu dikalibrasi ulang berdasarkan bukti peluang.',
            'penutup' => 'Siswa merangkum rumus binomial & skor \(Z\), mengerjakan <em>Exit Ticket</em>, dan refleksi.',
            'materi_html' => '<div class="pa-box"><strong>Ringkasan Binomial &amp; Normal:</strong><br>&bull; Binomial: \(P(X=k) = C(n,k)\, p^k (1-p)^{n-k}\) dengan \(\mu = np\) dan \(\sigma = \sqrt{np(1-p)}\).<br>&bull; Normal Baku: \(Z = \dfrac{X - \mu}{\sigma}\); aturan empiris: \(\pm 1\sigma \approx 68\%\), \(\pm 2\sigma \approx 95\%\), \(\pm 3\sigma \approx 99{,}7\%\).</div>',
            'contoh_html' => '<strong>Contoh STEM:</strong> Peluang lampu baik \(p=0{,}8\). Dari \(n=3\) lampu, peluang tepat \(2\) lampu baik adalah \(C(3,2)(0{,}8)^2(0{,}2)^1 = 3(0{,}64)(0{,}2) = 0{,}384\).',
            'lkpd_judul' => 'Simulasi Quality Control Pabrik (Binomial & Distribusi Normal)',
            'lkpd_tujuan' => 'Menghitung peluang binomial sampel uji dan persentase kelayakan produk dengan distribusi normal baku.',
            'lkpd_konteks' => 'Mesin pengisi minuman kemasan disetel rata-rata \(\mu = 500\text{ mL}\) dengan simpangan baku \(\sigma = 5\text{ mL}\). Kemasan dianggap lolos mutu jika isinya antara \(490\text{ mL}\) dan \(510\text{ mL}\).',
            'lkpd_tugas' => [
                'Hitung skor baku \(Z_1\) untuk \(490\text{ mL}\) dan \(Z_2\) untuk \(510\text{ mL}\).',
                'Gunakan tabel normal baku / aturan empiris untuk menentukan persentase kemasan yang lolos mutu!',
                'Jika peluang 1 kemasan cacat adalah \(p = 0{,}1\), hitung peluang paling banyak 1 kemasan cacat dari 4 sampel acak (binomial)!',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Diketahui \(\mu = 75, \sigma = 5\). Berapa skor \(Z\) untuk nilai \(X = 85\)? <em>(Kunci: \(Z = 2\))</em></li></ol>',
            'glosarium' => [
                'Distribusi Binomial' => 'Distribusi peluang diskrit untuk \(n\) percobaan independen dengan dua hasil (sukses/gagal).',
                'Skor Baku (\(Z\))' => 'Ukuran berapa simpangan baku suatu nilai \(X\) berada di atas/bawah rata-rata \(\mu\).',
            ],
        ]),
    ],

    [
        'slug' => 'asesmen-sumatif-kelas-12-lanjut',
        'track' => 'xii-lanjut', 'kelas' => '12', 'fase' => 'Fase F+', 'jalur' => 'Tingkat Lanjut',
        'type' => 'asesmen', 'semester' => 'Ganjil & Genap', 'jp' => 'Sumatif + Kisi-Kisi & Kunci',
        'title' => 'Paket Asesmen Sumatif + Kisi-Kisi, Kunci & Rubrik — Matematika Tingkat Lanjut Kelas XII',
        'subtitle' => 'Irisan Kerucut, Limit, Turunan, Integral, & Distribusi Peluang (5 PG + 3 Uraian STEM)',
        'summary' => 'Naskah evaluasi komprehensif Kelas XII Matematika Tingkat Lanjut lengkap Kisi-Kisi C1–C6, Kunci Jawaban terverifikasi, dan Rubrik Penskoran.',
        'updated_at' => '2026-12-26', 'order' => 52, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">A. Naskah Asesmen Sumatif (Matematika Tingkat Lanjut Kelas XII / Fase F+)</h2>
<p><strong>Nama:</strong> .................................................... &nbsp; <strong>Kelas:</strong> XII-..... &nbsp; <strong>Waktu:</strong> 90 Menit &nbsp; <strong>Nilai:</strong> [ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ]</p>
<ol class="pa-q-list">
  <li><strong>(Irisan Kerucut)</strong> Koordinat titik fokus parabola \(x^2 = 16y\) adalah ....<br>
    A. \((4, 0)\) &nbsp;&nbsp; B. \((0, 4)\) &nbsp;&nbsp; C. \((0, 8)\) &nbsp;&nbsp; D. \((0, 16)\) &nbsp;&nbsp; E. \((8, 0)\)</li>
  <li><strong>(Limit)</strong> Nilai dari \(\lim_{x\to 0} \dfrac{\sin 8x}{\tan 2x}\) adalah ....<br>
    A. \(2\) &nbsp;&nbsp; B. \(4\) &nbsp;&nbsp; C. \(6\) &nbsp;&nbsp; D. \(8\) &nbsp;&nbsp; E. \(16\)</li>
  <li><strong>(Turunan)</strong> Turunan pertama dari \(f(x) = 2x^3 - 5x^2 + 4x - 7\) adalah ....<br>
    A. \(6x^2 - 10x + 4\) &nbsp;&nbsp; B. \(6x^2 - 5x + 4\) &nbsp;&nbsp; C. \(3x^2 - 10x + 4\) &nbsp;&nbsp; D. \(6x^2 - 10x - 7\) &nbsp;&nbsp; E. \(6x - 10\)</li>
  <li><strong>(Integral)</strong> Nilai dari \(\int_0^2 (3x^2 + 2x)\,dx\) adalah ....<br>
    A. \(8\) &nbsp;&nbsp; B. \(10\) &nbsp;&nbsp; C. \(12\) &nbsp;&nbsp; D. \(14\) &nbsp;&nbsp; E. \(16\)</li>
  <li><strong>(Distribusi Normal)</strong> Nilai ujian berdistribusi normal dengan \(\mu = 80\) dan \(\sigma = 4\). Skor baku \(Z\) untuk nilai \(86\) adalah ....<br>
    A. \(1{,}0\) &nbsp;&nbsp; B. \(1{,}25\) &nbsp;&nbsp; C. \(1{,}5\) &nbsp;&nbsp; D. \(2{,}0\) &nbsp;&nbsp; E. \(2{,}5\)</li>
  <li><strong>(Uraian STEM — Skor 15)</strong> Posisi partikel adalah \(s(t) = t^3 - 6t^2 + 9t\) meter. Tentukan kecepatan \(v(t)\) dan waktu saat partikel berhenti sesaat (\(v(t)=0\))!</li>
  <li><strong>(Uraian — Skor 15)</strong> Hitung luas daerah yang dibatasi kurva \(y = 9 - x^2\) dan sumbu-\(X\) pada interval \([-3, 3]\)!</li>
  <li><strong>(Uraian STEM — Skor 20)</strong> Sebuah koin seimbang dilempar 4 kali. Gunakan distribusi binomial untuk menghitung peluang muncul tepat 3 kali sisi Angka!</li>
</ol>
<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN KHUSUS GURU: KISI-KISI &amp; KUNCI JAWABAN</h2>
<p><strong>Kunci PG (Skor 10/soal):</strong> <strong>1. B</strong> (\(4p=16\Rightarrow p=4 \Rightarrow (0,4)\)) &nbsp;|&nbsp; <strong>2. B</strong> (\(8/2=4\)) &nbsp;|&nbsp; <strong>3. A</strong> &nbsp;|&nbsp; <strong>4. C</strong> (\([x^3+x^2]_0^2=8+4=12\)) &nbsp;|&nbsp; <strong>5. C</strong> (\(\frac{86-80}{4}=1{,}5\)).</p>
<p><strong>Pedoman Uraian:</strong></p>
<ul>
  <li><strong>No. 6 (15 poin):</strong> \(v(t) = 3t^2 - 12t + 9 = 3(t-1)(t-3)\) [8]; berhenti sesaat pada \(t = 1\text{ dtk}\) dan \(t = 3\text{ dtk}\) [7].</li>
  <li><strong>No. 7 (15 poin):</strong> \(L = \int_{-3}^{3} (9 - x^2)\,dx = \left[9x - \dfrac{x^3}{3}\right]_{-3}^{3} = (27 - 9) - (-27 + 9) = 36\) satuan luas.</li>
  <li><strong>No. 8 (20 poin):</strong> \(n=4, k=3, p=\frac{1}{2} \Rightarrow P(X=3) = C(4,3)\left(\frac{1}{2}\right)^3\left(\frac{1}{2}\right)^1 = 4 \cdot \frac{1}{16} = \dfrac{1}{4} = 0{,}25\).</li>
</ul>
HTML
    ],
];
