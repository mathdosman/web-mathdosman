<?php
/**
 * perangkat-ajar/data/kelas_xii_wajib.php
 * Fase 4: Perangkat Ajar Lengkap Kelas XII (Fase F — Matematika Wajib, 96 JP/Tahun)
 * CP-TP, ATP, Prota/Promes/KKTP, 3 RPP Deep Learning & STEM (5+ hal. A4), dan Asesmen + Kisi-Kisi & Kunci.
 */

declare(strict_types=1);

return [
    [
        'slug' => 'cp-tp-matematika-kelas-12-wajib',
        'track' => 'xii-wajib', 'kelas' => '12', 'fase' => 'Fase F', 'jalur' => 'Wajib',
        'type' => 'cp-tp', 'semester' => 'Ganjil & Genap', 'jp' => '96 JP / Tahun',
        'title' => 'CP Resmi Fase F & Penjabaran TP — Matematika Wajib Kelas XII',
        'subtitle' => 'Transformasi Fungsi, Busur & Juring Lingkaran, serta Kombinatorika & Peluang (M.12.1–M.12.3)',
        'summary' => 'Dokumen fondasi kurikulum Kelas XII Wajib yang menjabarkan CP resmi Fase F menjadi Tujuan Pembelajaran operasional untuk Transformasi Fungsi, Busur & Juring, serta Kombinatorika.',
        'updated_at' => '2026-12-26', 'order' => 38, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">CP Resmi Fase F &amp; Penjabaran Tujuan Pembelajaran (Kelas XII Wajib)</h2>
<p class="pa-intro-note">Matematika Wajib Kelas XII (3 JP/minggu × 32 minggu efektif = 96 JP/tahun) menuntaskan capaian Fase F serta memperkuat literasi numerasi untuk UTBK-SNBT dan TKA.</p>
<table class="pa-table">
  <thead><tr><th style="width:14%">Elemen</th><th style="width:34%">Capaian Pembelajaran (CP) Fase F</th><th style="width:9%">Kode TP</th><th style="width:29%">Rumusan Tujuan Pembelajaran (TP)</th><th style="width:14%">Materi</th></tr></thead>
  <tbody>
    <tr><td><strong>Aljabar dan Fungsi</strong></td><td>Peserta didik dapat melakukan transformasi fungsi (translasi, refleksi, dilatasi) secara geometris dan aljabar untuk memodelkan fenomena nyata.</td><td class="text-center"><strong>M.12.1</strong></td><td>Menentukan persamaan dan grafik hasil translasi, refleksi, dilatasi, serta kombinasi transformasi fungsi linear, kuadrat, dan eksponensial.</td><td>Transformasi Fungsi</td></tr>
    <tr><td><strong>Geometri</strong></td><td>Peserta didik dapat menerapkan teorema lingkaran serta menentukan panjang busur, luas juring, dan luas tembereng lingkaran untuk menyelesaikan masalah.</td><td class="text-center"><strong>M.12.2</strong></td><td>Menghitung panjang busur, luas juring, dan luas tembereng lingkaran (dalam derajat maupun radian) serta menerapkannya pada desain arsitektur &amp; irigasi.</td><td>Busur, Juring &amp; Tembereng</td></tr>
    <tr><td><strong>Analisis Data &amp; Peluang</strong></td><td>Peserta didik dapat menggunakan aturan pencacahan (penjumlahan, perkalian, permutasi, kombinasi) untuk menghitung peluang kejadian majemuk dan bersyarat.</td><td class="text-center"><strong>M.12.3</strong></td><td>Menerapkan kaidah pencacahan, permutasi, dan kombinasi untuk menghitung peluang kejadian saling bebas, bersyarat, dan keamanan sandi digital.</td><td>Kombinatorika &amp; Peluang</td></tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'atp-matematika-kelas-12-wajib',
        'track' => 'xii-wajib', 'kelas' => '12', 'fase' => 'Fase F', 'jalur' => 'Wajib',
        'type' => 'atp', 'semester' => 'Ganjil & Genap', 'jp' => '96 JP / Tahun',
        'title' => 'Alur Tujuan Pembelajaran (ATP) Matematika Wajib Kelas XII (96 JP)',
        'subtitle' => 'Urutan TP Semester 1 & 2, Alokasi JP, 8 Dimensi Profil Lulusan, dan Integrasi STEM',
        'summary' => 'ATP lengkap 96 JP untuk Kelas XII Matematika Wajib lengkap dengan pemetaan proyek STEM dan persiapan asesmen akhir.',
        'updated_at' => '2026-12-26', 'order' => 39, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">Alur Tujuan Pembelajaran (ATP) — Matematika Wajib Kelas XII (96 JP)</h2>
<table class="pa-table">
  <thead><tr><th style="width:8%">Sem</th><th style="width:9%">Kode</th><th style="width:33%">Tujuan Pembelajaran (TP)</th><th style="width:7%">JP</th><th style="width:19%">Profil Lulusan</th><th style="width:24%">Integrasi STEM</th></tr></thead>
  <tbody>
    <tr><td class="text-center" rowspan="3"><strong>1<br>(Ganjil)</strong><br>54 JP</td><td class="text-center"><strong>M.12.1</strong></td><td>Menentukan persamaan &amp; sketsa grafik hasil translasi, refleksi, dan dilatasi fungsi.</td><td class="text-center">24</td><td>Penalaran Kritis, Kreativitas</td><td><em>Tech:</em> pemodelan pergeseran sinyal &amp; kurva di Desmos.</td></tr>
    <tr><td class="text-center"><strong>M.12.2</strong></td><td>Menghitung panjang busur, luas juring, dan tembereng pada aplikasi teknik.</td><td class="text-center">24</td><td>Kolaborasi, Kreativitas</td><td><em>Eng:</em> desain jangkauan sprinkler irigasi &amp; wiper kaca mobil.</td></tr>
    <tr><td class="text-center"><strong>STS/SAS</strong></td><td>Asesmen Sumatif Tengah &amp; Akhir Semester Ganjil.</td><td class="text-center">6</td><td>Kemandirian, Jujur</td><td>Evaluasi kontekstual STEM.</td></tr>
    <tr><td class="text-center" rowspan="2"><strong>2<br>(Genap)</strong><br>42 JP</td><td class="text-center"><strong>M.12.3</strong></td><td>Menerapkan kaidah pencacahan, permutasi, kombinasi, &amp; peluang kejadian bersyarat.</td><td class="text-center">33</td><td>Penalaran Kritis, Komunikasi</td><td><em>Tech:</em> analisis kekuatan password/PIN &amp; peluang uji medis.</td></tr>
    <tr><td class="text-center"><strong>US/TKA</strong></td><td>Asesmen Sumatif Akhir Jenjang, Ujian Sekolah &amp; Penguatan UTBK/TKA.</td><td class="text-center">9</td><td>Kemandirian, Jujur</td><td>Simulasi penalaran matematika.</td></tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'prota-promes-kktp-kelas-12-wajib',
        'track' => 'xii-wajib', 'kelas' => '12', 'fase' => 'Fase F', 'jalur' => 'Wajib',
        'type' => 'prota', 'semester' => 'Ganjil & Genap', 'jp' => '96 JP / Tahun',
        'title' => 'Program Tahunan (Prota) Matematika Wajib Kelas XII (96 JP)',
        'subtitle' => 'Alokasi Waktu Tahunan 32 Minggu Efektif (3 JP/Minggu) Semester Ganjil & Genap',
        'summary' => 'Program Tahunan (Prota) siap cetak A4 untuk Matematika Wajib Kelas XII (96 JP) lengkap dengan rincian per bab, STS/SAS/US, dan blok pengesahan.',
        'updated_at' => '2026-12-26', 'order' => 40, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">Program Tahunan (Prota) — 96 JP (32 Minggu Efektif × 3 JP)</h2>
<table class="pa-table">
  <thead><tr><th style="width:12%">Semester</th><th style="width:11%">Kode</th><th style="width:51%">Unit Pembelajaran</th><th style="width:12%">Alokasi</th><th style="width:14%">Minggu</th></tr></thead>
  <tbody>
    <tr><td class="text-center" rowspan="3"><strong>Ganjil</strong></td><td class="text-center">M.12.1</td><td>Bab 1: Transformasi Fungsi (Translasi, Refleksi, Dilatasi)</td><td class="text-center">24 JP</td><td>8 Minggu</td></tr>
    <tr><td class="text-center">M.12.2</td><td>Bab 2: Busur, Juring, dan Tembereng Lingkaran</td><td class="text-center">24 JP</td><td>8 Minggu</td></tr>
    <tr><td class="text-center">STS/SAS</td><td>Sumatif Tengah &amp; Akhir Semester Ganjil</td><td class="text-center">6 JP</td><td>2 Minggu</td></tr>
    <tr class="pa-row-total"><td colspan="3" class="text-end"><strong>Subtotal Semester Ganjil</strong></td><td class="text-center"><strong>54 JP</strong></td><td><strong>18 Minggu</strong></td></tr>
    <tr><td class="text-center" rowspan="2"><strong>Genap</strong></td><td class="text-center">M.12.3</td><td>Bab 3: Kombinatorika (Pencacahan, Permutasi, Kombinasi) &amp; Peluang</td><td class="text-center">33 JP</td><td>11 Minggu</td></tr>
    <tr><td class="text-center">US/TKA</td><td>Asesmen Sumatif Akhir Jenjang &amp; Penguatan UTBK/TKA</td><td class="text-center">9 JP</td><td>3 Minggu</td></tr>
    <tr class="pa-row-total"><td colspan="3" class="text-end"><strong>Subtotal Semester Genap</strong></td><td class="text-center"><strong>42 JP</strong></td><td><strong>14 Minggu</strong></td></tr>
    <tr class="pa-row-grand"><td colspan="3" class="text-end"><strong>TOTAL 1 TAHUN PELAJARAN</strong></td><td class="text-center"><strong>96 JP</strong></td><td><strong>32 Minggu</strong></td></tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'promes-matematika-kelas-12-wajib',
        'track' => 'xii-wajib', 'kelas' => '12', 'fase' => 'Fase F', 'jalur' => 'Wajib',
        'type' => 'promes', 'semester' => 'Ganjil & Genap', 'jp' => '54 JP + 42 JP',
        'title' => 'Program Semester (Promes) Ganjil & Genap Matematika Wajib Kelas XII',
        'subtitle' => 'Matriks Distribusi Minggu Efektif (3 JP/Minggu) Juli–Desember & Januari–April',
        'summary' => 'Program Semester (Promes) Matematika Wajib Kelas XII berbentuk matriks mingguan siap pakai untuk administrasi guru dan supervisi akademik.',
        'updated_at' => '2026-12-26', 'order' => 40.2, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">A. Program Semester Ganjil (54 JP — 18 Minggu × 3 JP)</h2>
<table class="pa-table pa-table-compact">
  <thead>
    <tr><th rowspan="2" style="width:10%">Kode</th><th rowspan="2" style="width:38%">Pokok Bahasan</th><th rowspan="2" style="width:7%">JP</th><th colspan="3">Jul</th><th colspan="4">Agu</th><th colspan="4">Sep</th><th colspan="4">Okt</th><th colspan="4">Nov</th><th colspan="2">Des</th></tr>
    <tr><th>3</th><th>4</th><th>5</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th></tr>
  </thead>
  <tbody class="text-center">
    <tr><td><strong>M.12.1</strong></td><td class="text-start">Transformasi Fungsi (Translasi, Refleksi, Dilatasi)</td><td>24</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>STS</strong></td><td class="text-start">Sumatif Tengah Semester Ganjil</td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>M.12.2</strong></td><td class="text-start">Busur, Juring &amp; Tembereng Lingkaran</td><td>24</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td></td><td></td><td></td><td></td></tr>
    <tr><td><strong>SAS</strong></td><td class="text-start">Sumatif Akhir Semester Ganjil</td><td>3</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>3</td><td>C</td></tr>
  </tbody>
</table>
<h2 class="pa-sec">B. Program Semester Genap (42 JP — 14 Minggu Efektif × 3 JP)</h2>
<table class="pa-table pa-table-compact">
  <thead>
    <tr><th rowspan="2" style="width:10%">Kode</th><th rowspan="2" style="width:42%">Pokok Bahasan</th><th rowspan="2" style="width:7%">JP</th><th colspan="4">Jan</th><th colspan="4">Feb</th><th colspan="4">Mar</th><th colspan="2">Apr</th></tr>
    <tr><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th><th>3</th><th>4</th><th>1</th><th>2</th></tr>
  </thead>
  <tbody class="text-center">
    <tr><td><strong>M.12.3</strong></td><td class="text-start">Kombinatorika &amp; Peluang Kejadian Majemuk</td><td>33</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td></td><td></td><td></td></tr>
    <tr><td><strong>US/TKA</strong></td><td class="text-start">Asesmen Sumatif Akhir Jenjang &amp; Penguatan UTBK</td><td>9</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td>3</td><td>3</td><td>3</td></tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'kktp-matematika-kelas-12-wajib',
        'track' => 'xii-wajib', 'kelas' => '12', 'fase' => 'Fase F', 'jalur' => 'Wajib',
        'type' => 'kktp', 'semester' => 'Ganjil & Genap', 'jp' => '3 TP Utama Fase F',
        'title' => 'KKTP (Kriteria Ketercapaian Tujuan Pembelajaran) Matematika Wajib Kelas XII',
        'subtitle' => 'Rubrik 4 Interval Nilai per Tujuan Pembelajaran (Tuntas ≥ 75)',
        'summary' => 'Dokumen KKTP Matematika Wajib Kelas XII lengkap dengan deskripsi rubrik ketercapaian untuk Transformasi Fungsi, Busur & Juring, serta Kombinatorika & Peluang.',
        'updated_at' => '2026-12-26', 'order' => 40.5, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">Rubrik KKTP Matematika Wajib Kelas XII (Tuntas ≥ 75)</h2>
<p class="pa-intro-note">Batas ketuntasan minimal ditetapkan pada kategori <strong>Baik (75–87)</strong>; peserta didik dengan capaian &lt; 75 mengikuti program remedial terarah.</p>
<table class="pa-table">
  <thead><tr><th style="width:10%">Kode</th><th style="width:22%">Perlu Bimbingan (0–55)</th><th style="width:23%">Cukup (56–74)</th><th style="width:23%">Baik / Tuntas (75–87)</th><th style="width:22%">Sangat Baik (88–100)</th></tr></thead>
  <tbody>
    <tr><td class="text-center"><strong>M.12.1</strong></td><td>Belum dapat menggeser grafik fungsi sederhana.</td><td>Mampu translasi vertikal, keliru pada translasi horizontal/dilatasi.</td><td>Mampu menentukan persamaan &amp; grafik kombinasi transformasi fungsi.</td><td>Mampu memodelkan pergeseran sinyal/kurva STEM secara akurat.</td></tr>
    <tr><td class="text-center"><strong>M.12.2</strong></td><td>Belum menguasai keliling dan luas lingkaran dasar.</td><td>Mampu busur &amp; juring dasar, keliru pada luas tembereng/radian.</td><td>Mampu menghitung busur, juring, dan tembereng secara tepat.</td><td>Mampu menerapkan perhitungan juring pada desain irigasi/arsitektur.</td></tr>
    <tr><td class="text-center"><strong>M.12.3</strong></td><td>Belum bisa membedakan permutasi dan kombinasi.</td><td>Mampu menghitung \(P(n,r)\) &amp; \(C(n,r)\) rutin, keliru pada kasus bersyarat.</td><td>Mampu menyelesaikan soal pencacahan, peluang bebas &amp; bersyarat.</td><td>Mampu menganalisis kekuatan sandi digital &amp; peluang kontekstual HOTS.</td></tr>
  </tbody>
</table>
HTML
    ],

    [
        'slug' => 'rpp-stem-matematika-kelas-12-transformasi-fungsi',
        'track' => 'xii-wajib', 'kelas' => '12', 'fase' => 'Fase F', 'jalur' => 'Wajib',
        'type' => 'rpp-stem', 'semester' => 'Ganjil', 'jp' => '24 JP (8 Minggu)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 1: Transformasi Fungsi (Kelas XII Wajib)',
        'subtitle' => '5+ Halaman A4 Lengkap: Identitas, STEM Pemodelan Sinyal & Kurva, Skenario Deep Learning, Materi, LKPD, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5+ halaman A4 standar supervisi Bab 1 Transformasi Fungsi (Translasi, Refleksi, Dilatasi) berbasis eksplorasi digital STEM.',
        'updated_at' => '2026-12-26', 'order' => 41, 'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Wajib', 'fase' => 'Fase F', 'kelas' => 'XII', 'semester' => 'Ganjil',
            'bab' => 'Bab 1: Transformasi Fungsi (Translasi, Refleksi, Dilatasi)', 'jp' => '24 JP (8 Minggu × 3 JP)',
            'kompetensi_awal' => 'Grafik fungsi linear, kuadrat, eksponensial, dan koordinat Kartesius.',
            'kode_tp' => 'M.12.1',
            'cp' => 'Peserta didik dapat melakukan transformasi fungsi secara geometris dan aljabar untuk memodelkan fenomena nyata.',
            'tp' => 'Peserta didik mampu menentukan persamaan dan grafik hasil translasi, refleksi, dilatasi, serta kombinasi transformasi fungsi untuk memodelkan pergeseran sinyal dan lintasan.',
            'iktp' => [
                'Membedakan efek translasi vertikal \(f(x)+k\) dan horizontal \(f(x-h)\).',
                'Menentukan hasil refleksi terhadap sumbu-\(X\) (\(-f(x)\)) dan sumbu-\(Y\) (\(f(-x)\)).',
                'Menentukan hasil dilatasi vertikal \(a\cdot f(x)\) dan horizontal \(f(bx)\) serta kombinasinya.',
            ],
            'pemahaman_bermakna' => 'Transformasi fungsi memungkinkan ilmuwan menyesuaikan kurva dasar (seperti sinyal audio, lintasan, atau profil suhu) cukup dengan mengubah parameter geser dan skalanya.',
            'pertanyaan_pemantik' => [
                'Mengapa grafik \(y = (x - 3)^2\) bergeser ke KANAN 3 satuan, bukan ke kiri?',
                'Bagaimana penguat suara (<em>amplifier</em>) mengubah grafik gelombang suara secara vertikal?',
            ],
            'stem' => [
                'S' => 'Penguatan amplitudo dan pergeseran fase pada gelombang bunyi/listrik.',
                'T' => 'Eksplorasi parameter dinamis \(y = a\cdot f(x-h)+k\) menggunakan slider di <strong>Desmos</strong>.',
                'E' => 'Menyesuaikan profil lengkungan parabola jembatan agar tepat menghubungkan dua pilar berjarak tertentu.',
                'M' => 'Translasi \(f(x-h)+k\), Refleksi \(-f(x)\) &amp; \(f(-x)\), Dilatasi \(a f(x)\) &amp; \(f(bx)\).',
            ],
            'pendahuluan' => 'Guru menampilkan grafik gelombang audio yang diperbesar amplitudonya dan digeser waktunya, lalu mengaitkannya dengan transformasi fungsi.',
            'memahami' => 'Siswa menggunakan slider Desmos pada \(f(x)=x^2\) untuk menemukan sendiri aturan pergeseran \(h, k\) dan peregangan \(a\).',
            'mengaplikasi' => 'Kelompok menyelesaikan <strong>LKPD STEM Desain Lengkungan Jembatan</strong>: mentransformasikan kurva dasar \(y=-x^2\) agar puncak berada di titik \((4, 6)\).',
            'merefleksi' => 'Kelompok mempresentasikan persamaan fungsi hasil transformasi dan memverifikasi titik-titik kuncinya di Desmos.',
            'penutup' => 'Siswa merangkum tabel aturan transformasi fungsi, mengerjakan <em>Exit Ticket</em>, dan refleksi.',
            'materi_html' => '<div class="pa-box"><strong>Aturan Transformasi Grafik \(y = f(x)\):</strong><br>&bull; Geser kanan \(h\), atas \(k\): \(y = f(x - h) + k\)<br>&bull; Refleksi sumbu-\(X\): \(y = -f(x)\) &nbsp;|&nbsp; Refleksi sumbu-\(Y\): \(y = f(-x)\)<br>&bull; Dilatasi vertikal faktor \(a\): \(y = a\cdot f(x)\) &nbsp;|&nbsp; Dilatasi horizontal faktor \(\frac{1}{b}\): \(y = f(bx)\)</div>',
            'contoh_html' => '<strong>Contoh:</strong> Grafik \(f(x) = x^2\) digeser ke kanan 2 satuan dan ke atas 5 satuan. Persamaan barunya adalah \(g(x) = (x - 2)^2 + 5 = x^2 - 4x + 9\).',
            'lkpd_judul' => 'Rekayasa Profil Kurva Jembatan & Penguatan Sinyal',
            'lkpd_tujuan' => 'Menentukan persamaan fungsi hasil kombinasi translasi, refleksi, dan dilatasi.',
            'lkpd_konteks' => 'Arsitek memulai dari kurva dasar \(f(x) = x^2\) untuk merancang lengkungan gerbang yang terbuka ke bawah, melebar (dilatasi vertikal faktor \(\frac{1}{2}\)), dengan puncak tepat di titik \((4, 8)\).',
            'lkpd_tugas' => [
                'Tuliskan urutan transformasi dari \(f(x)=x^2\) menuju kurva lengkungan gerbang tersebut!',
                'Tentukan persamaan fungsi hasil akhirnya \(g(x)\).',
                'Tentukan lebar bentang gerbang di permukaan tanah (\(g(x)=0\)) dan verifikasi grafiknya di Desmos!',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Tentukan persamaan \(f(x)=2x+1\) setelah digeser ke kiri 3 satuan dan ke bawah 2 satuan! <em>(Kunci: \(y=2(x+3)+1-2 = 2x+5\))</em></li></ol>',
            'glosarium' => [
                'Translasi Fungsi' => 'Pergeseran seluruh titik grafik fungsi tanpa mengubah bentuk dan ukurannya.',
                'Dilatasi Vertikal' => 'Peregangan atau penyusutan grafik searah sumbu-\(Y\) dengan faktor pengali \(a\).',
            ],
        ]),
    ],

    [
        'slug' => 'rpp-stem-matematika-kelas-12-busur-juring',
        'track' => 'xii-wajib', 'kelas' => '12', 'fase' => 'Fase F', 'jalur' => 'Wajib',
        'type' => 'rpp-stem', 'semester' => 'Ganjil', 'jp' => '24 JP (8 Minggu)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 2: Busur, Juring & Tembereng (Kelas XII Wajib)',
        'subtitle' => '5+ Halaman A4 Lengkap: Identitas, STEM Irigasi Sprinkler & Wiper, Skenario Deep Learning, Materi, LKPD, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5+ halaman A4 standar supervisi Bab 2 Panjang Busur, Luas Juring, dan Tembereng berbasis PjBL–STEM desain jangkauan sprinkler taman.',
        'updated_at' => '2026-12-26', 'order' => 42, 'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Wajib', 'fase' => 'Fase F', 'kelas' => 'XII', 'semester' => 'Ganjil',
            'bab' => 'Bab 2: Panjang Busur, Luas Juring, dan Tembereng Lingkaran', 'jp' => '24 JP (8 Minggu × 3 JP)',
            'model' => '<em>Project Based Learning</em> (PjBL) Terintegrasi <strong>STEM</strong>',
            'kompetensi_awal' => 'Keliling & luas lingkaran serta luas segitiga trigonometri (\(\frac{1}{2}r^2\sin\theta\)).',
            'kode_tp' => 'M.12.2',
            'cp' => 'Peserta didik dapat menentukan panjang busur, luas juring, dan tembereng lingkaran untuk menyelesaikan masalah.',
            'tp' => 'Peserta didik mampu menghitung panjang busur, luas juring, dan luas tembereng (satuan derajat maupun radian) serta menerapkannya pada perancangan jangkauan sprinkler irigasi dan wiper.',
            'iktp' => [
                'Mengonversi ukuran sudut antara derajat dan radian (\(\pi\text{ rad} = 180^\circ\)).',
                'Menghitung panjang busur \(s = r\theta\) dan luas juring \(L = \frac{1}{2}r^2\theta\).',
                'Menghitung luas tembereng \(L_{\text{tembereng}} = L_{\text{juring}} - L_{\triangle}\) pada masalah teknik.',
            ],
            'pemahaman_bermakna' => 'Perhitungan busur dan juring digunakan pada sistem penyiraman otomatis pertanian (<em>sprinkler</em>), area sapuan wiper kendaraan, hingga desain lintasan atletik.',
            'pertanyaan_pemantik' => [
                'Jika sebuah sprinkler taman menyemprot air sejauh 10 m dengan sudut putar \(120^\circ\), berapa luas rumput yang tersiram?',
                'Mengapa ukuran radian membuat rumus panjang busur \(s = r\theta\) jauh lebih sederhana dibanding derajat?',
            ],
            'stem' => [
                'S' => 'Distribusi volume air per satuan luas pada sistem irigasi pertanian presisi.',
                'T' => 'Visualisasi juring, busur, dan area sapuan menggunakan <strong>GeoGebra</strong>.',
                'E' => 'Merancang sudut putar optimal <em>sprinkler</em> taman sekolah atau luas kaca bersih sapuan wiper.',
                'M' => '\(s = \dfrac{\theta}{360^\circ}\cdot 2\pi r = r\theta_{\text{rad}}\), \(L_{\text{juring}} = \dfrac{\theta}{360^\circ}\cdot \pi r^2\), \(L_{\text{tembereng}} = L_{\text{juring}} - \dfrac{1}{2}r^2\sin\theta\).',
            ],
            'pendahuluan' => 'Guru menampilkan video penyiram taman otomatis dan sapuan wiper kaca mobil, lalu mengajukan pertanyaan cara menghitung luas area yang tersapu.',
            'memahami' => 'Siswa menemukan perbandingan senilai antara sudut pusat, panjang busur, dan luas juring serta hubungan derajat–radian.',
            'mengaplikasi' => 'Kelompok mengerjakan <strong>LKPD STEM Desain Irigasi & Wiper</strong>: menghitung luas sapuan juring besar dikurangi juring kecil (cincin juring) dan luas tembereng.',
            'merefleksi' => 'Kelompok mempresentasikan rancangan sudut putar paling hemat air; guru menguatkan penggunaan \(\pi \approx \frac{22}{7}\) vs \(3{,}14\).',
            'penutup' => 'Siswa merangkum rumus busur, juring, & tembereng, mengerjakan <em>Exit Ticket</em>, dan refleksi.',
            'materi_html' => '<div class="pa-box"><strong>Rumus Busur, Juring &amp; Tembereng:</strong><br>&bull; Panjang Busur: \(s = \dfrac{\theta}{360^\circ} \cdot 2\pi r\) &nbsp;|&nbsp; Luas Juring: \(L_J = \dfrac{\theta}{360^\circ} \cdot \pi r^2\)<br>&bull; Luas Tembereng: \(L_T = L_J - \dfrac{1}{2}r^2 \sin\theta\)</div>',
            'contoh_html' => '<strong>Contoh STEM:</strong> Jari-jari \(r = 14\text{ cm}\) dan sudut pusat \(\theta = 90^\circ\). Maka \(L_{\text{juring}} = \frac{1}{4}\cdot\frac{22}{7}\cdot 196 = 154\text{ cm}^2\), \(L_{\triangle} = \frac{1}{2}(14)(14) = 98\text{ cm}^2\), sehingga \(L_{\text{tembereng}} = 154 - 98 = 56\text{ cm}^2\).',
            'lkpd_judul' => 'Perhitungan Area Sapuan Wiper Mobil & Sprinkler Taman',
            'lkpd_tujuan' => 'Menghitung luas juring, selisih dua juring, dan luas tembereng pada aplikasi teknik.',
            'lkpd_konteks' => 'Lengan wiper kaca depan memiliki panjang total \(50\text{ cm}\), sedangkan karet penyapunya sepanjang \(35\text{ cm}\) (mulai dari jarak \(15\text{ cm}\) hingga \(50\text{ cm}\) dari poros) dan berayun sebesar \(120^\circ\).',
            'lkpd_tugas' => [
                'Gambarkan sketsa daerah sapuan karet wiper (selisih juring berjari-jari \(50\text{ cm}\) dan \(15\text{ cm}\)).',
                'Hitung panjang lintasan busur ujung terluar wiper dalam satu kali ayunan (\(\pi \approx 3{,}14\)).',
                'Hitung luas total kaca yang dibersihkan oleh karet wiper tersebut!',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Hitung panjang busur dan luas juring untuk \(r=21\text{ cm}, \theta=60^\circ\) (\(\pi=\frac{22}{7}\)). <em>(Kunci: \(22\text{ cm}\) dan \(231\text{ cm}^2\))</em></li></ol>',
            'glosarium' => [
                'Juring' => 'Daerah lingkaran yang dibatasi oleh dua jari-jari dan satu busur.',
                'Tembereng' => 'Daerah lingkaran yang dibatasi oleh satu tali busur dan busurnya.',
            ],
        ]),
    ],

    [
        'slug' => 'rpp-stem-matematika-kelas-12-kombinatorika',
        'track' => 'xii-wajib', 'kelas' => '12', 'fase' => 'Fase F', 'jalur' => 'Wajib',
        'type' => 'rpp-stem', 'semester' => 'Genap', 'jp' => '33 JP (11 Minggu)',
        'title' => 'RPP / Modul Ajar Deep Learning & STEM — Bab 3: Kombinatorika & Peluang Bersyarat (Kelas XII Wajib)',
        'subtitle' => '5+ Halaman A4 Lengkap: Identitas, STEM Keamanan Sandi Digital & Uji Medis, Skenario Deep Learning, Materi, LKPD, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5+ halaman A4 standar supervisi Bab 3 Kaidah Pencacahan, Permutasi, Kombinasi, dan Peluang Bersyarat berbasis STEM keamanan siber.',
        'updated_at' => '2026-12-26', 'order' => 43, 'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Wajib', 'fase' => 'Fase F', 'kelas' => 'XII', 'semester' => 'Genap',
            'bab' => 'Bab 3: Kaidah Pencacahan, Permutasi, Kombinasi & Peluang', 'jp' => '33 JP (11 Minggu × 3 JP)',
            'kompetensi_awal' => 'Peluang kejadian tunggal dan majemuk (Fase E).',
            'kode_tp' => 'M.12.3',
            'cp' => 'Peserta didik dapat menggunakan aturan pencacahan (penjumlahan, perkalian, permutasi, kombinasi) untuk menghitung peluang kejadian majemuk dan bersyarat.',
            'tp' => 'Peserta didik mampu membedakan aturan penjumlahan vs perkalian serta permutasi vs kombinasi, menghitung peluang kejadian saling bebas dan bersyarat, serta menganalisis keamanan sandi digital.',
            'iktp' => [
                'Menerapkan aturan pengisian tempat (<em>filling slots</em>) pada penyusunan bilangan, plat nomor, dan PIN.',
                'Membedakan kasus yang memperhatikan urutan (permutasi) dan tidak memperhatikan urutan (kombinasi).',
                'Menghitung peluang saling bebas \(P(A\cap B)=P(A)\cdot P(B)\) dan peluang bersyarat \(P(A|B)=\frac{P(A\cap B)}{P(B)}\).',
            ],
            'pemahaman_bermakna' => 'Kombinatorika adalah dasar keamanan digital (mengapa password panjang kombinasi huruf-angka jauh lebih sulit diretas) dan pengambilan keputusan risiko berbasis peluang bersyarat.',
            'pertanyaan_pemantik' => [
                'Berapa kali lebih aman PIN 6 digit dibanding PIN 4 digit terhadap serangan tebak acak (<em>brute force</em>)?',
                'Mengapa memilih Ketua-Sekretaris dari 10 siswa berbeda jumlah caranya dengan memilih 2 perwakilan tim lomba?',
            ],
            'stem' => [
                'S' => 'Analisis peluang positif-palsu pada uji diagnostik medis (peluang bersyarat).',
                'T' => 'Menghitung kompleksitas kombinasi sandi digital (<em>password entropy</em>) menggunakan Spreadsheet.',
                'E' => 'Merancang sistem kode identifikasi / nomor seri produk agar tidak pernah duplikat.',
                'M' => '\(P(n,r)=\dfrac{n!}{(n-r)!}\), \(C(n,r)=\dfrac{n!}{r!(n-r)!}\), \(P(A|B)=\dfrac{P(A\cap B)}{P(B)}\).',
            ],
            'pendahuluan' => 'Guru memantik kelas dengan membandingkan kekuatan PIN ATM 4 digit vs 6 digit, menyampaikan tujuan belajar, dan mengulas faktorial.',
            'memahami' => 'Siswa menganalisis dua studi kasus kontras (jabatan pengurus OSIS vs anggota tim panitia) untuk menemukan perbedaan esensial permutasi dan kombinasi.',
            'mengaplikasi' => 'Kelompok menyelesaikan <strong>LKPD STEM Keamanan Sandi Digital</strong>: menghitung banyak variasi kode dengan & tanpa pengulangan serta peluang tebakan pertama benar.',
            'merefleksi' => 'Kelompok mempresentasikan rekomendasi standar panjang sandi yang aman; guru menguatkan perbedaan kejadian saling bebas vs bersyarat.',
            'penutup' => 'Siswa merangkum peta konsep pencacahan & peluang, mengerjakan <em>Exit Ticket</em>, dan refleksi.',
            'materi_html' => '<div class="pa-box"><strong>Inti Kombinatorika &amp; Peluang:</strong><br>&bull; Permutasi (urutan penting): \(P(n,r) = \dfrac{n!}{(n-r)!}\) &nbsp;|&nbsp; Kombinasi (urutan bebas): \(C(n,r) = \dfrac{n!}{r!(n-r)!}\)<br>&bull; Saling bebas: \(P(A\cap B) = P(A)\cdot P(B)\) &nbsp;|&nbsp; Bersyarat: \(P(A|B) = \dfrac{P(A\cap B)}{P(B)}\)</div>',
            'contoh_html' => '<strong>Contoh:</strong> Dari 8 siswa akan dipilih 3 orang sebagai tim olimpiade (tanpa jabatan). Banyak caranya: \(C(8,3) = \dfrac{8\cdot 7\cdot 6}{3\cdot 2\cdot 1} = 56\) cara.',
            'lkpd_judul' => 'Analisis Keamanan Sandi Digital & Peluang Kombinatorika',
            'lkpd_tujuan' => 'Menerapkan aturan perkalian, permutasi, kombinasi, dan peluang pada keamanan PIN & seleksi tim.',
            'lkpd_konteks' => 'Sebuah sistem akses laboratorium menggunakan kode 4 angka dari digit \(0–9\).',
            'lkpd_tugas' => [
                'Hitung banyak kode 4 digit yang mungkin jika angka boleh berulang vs tidak boleh berulang!',
                'Jika kode diperkuat menjadi 2 huruf kapital berbeda diikuti 3 angka berbeda, berapa total kombinasinya?',
                'Dari 6 siswa putra dan 4 siswa putri, akan dipilih 3 perwakilan secara acak. Hitung peluang terpilih 2 putra dan 1 putri!',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Hitung \(P(5,2)\) dan \(C(5,2)\). <em>(Kunci: \(20\) dan \(10\))</em></li></ol>',
            'glosarium' => [
                'Permutasi' => 'Susunan objek yang memperhatikan urutan (AB berbeda dengan BA).',
                'Kombinasi' => 'Pemilihan objek tanpa memperhatikan urutan (AB sama dengan BA).',
            ],
        ]),
    ],

    [
        'slug' => 'asesmen-sumatif-kelas-12-wajib',
        'track' => 'xii-wajib', 'kelas' => '12', 'fase' => 'Fase F', 'jalur' => 'Wajib',
        'type' => 'asesmen', 'semester' => 'Ganjil & Genap', 'jp' => 'Sumatif + Kisi-Kisi & Kunci',
        'title' => 'Paket Asesmen Sumatif + Kisi-Kisi, Kunci & Rubrik — Matematika Wajib Kelas XII',
        'subtitle' => 'Transformasi Fungsi, Busur & Juring, serta Kombinatorika & Peluang (4 PG + 3 Uraian STEM)',
        'summary' => 'Naskah evaluasi lengkap Kelas XII Wajib (siap Ujian Sekolah) lengkap dengan Kisi-Kisi C1–C6, Kunci Jawaban terverifikasi, dan Rubrik Penskoran.',
        'updated_at' => '2026-12-26', 'order' => 44, 'show_signature' => true,
        'body_html' => <<<'HTML'
<h2 class="pa-sec">A. Naskah Asesmen Sumatif (Matematika Wajib Kelas XII / Fase F)</h2>
<p><strong>Nama:</strong> .................................................... &nbsp; <strong>Kelas:</strong> XII-..... &nbsp; <strong>Waktu:</strong> 90 Menit &nbsp; <strong>Nilai:</strong> [ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; ]</p>
<ol class="pa-q-list">
  <li>Grafik \(f(x) = x^2\) digeser ke kanan \(3\) satuan dan ke bawah \(2\) satuan. Persamaan fungsi barunya adalah ....<br>
    A. \((x+3)^2 - 2\) &nbsp;&nbsp; B. \((x-3)^2 - 2\) &nbsp;&nbsp; C. \((x-3)^2 + 2\) &nbsp;&nbsp; D. \((x+3)^2 + 2\) &nbsp;&nbsp; E. \(x^2 - 5\)</li>
  <li>Panjang busur lingkaran berjari-jari \(14\text{ cm}\) dengan sudut pusat \(90^\circ\) (\(\pi = \frac{22}{7}\)) adalah ....<br>
    A. \(11\text{ cm}\) &nbsp;&nbsp; B. \(22\text{ cm}\) &nbsp;&nbsp; C. \(44\text{ cm}\) &nbsp;&nbsp; D. \(77\text{ cm}\) &nbsp;&nbsp; E. \(154\text{ cm}\)</li>
  <li>Banyak susunan berbeda untuk memilih Ketua, Sekretaris, dan Bendahara dari 6 calon adalah ....<br>
    A. \(20\) &nbsp;&nbsp; B. \(60\) &nbsp;&nbsp; C. \(120\) &nbsp;&nbsp; D. \(180\) &nbsp;&nbsp; E. \(216\)</li>
  <li>Banyak cara memilih 3 siswa dari 7 siswa untuk mengikuti lomba debat adalah ....<br>
    A. \(21\) &nbsp;&nbsp; B. \(35\) &nbsp;&nbsp; C. \(42\) &nbsp;&nbsp; D. \(105\) &nbsp;&nbsp; E. \(210\)</li>
  <li><strong>(Uraian — Skor 20)</strong> Tentukan persamaan hasil refleksi grafik \(f(x) = 2x^2 - 4x + 1\) terhadap sumbu-\(X\) dilanjutkan translasi ke atas \(3\) satuan!</li>
  <li><strong>(Uraian STEM — Skor 20)</strong> Sprinkler taman menyemprot air sejauh \(r = 14\text{ m}\) dengan sudut putar \(120^\circ\) (\(\pi = \frac{22}{7}\)). Hitung luas area taman yang tersiram!</li>
  <li><strong>(Uraian — Skor 20)</strong> Dalam kotak terdapat 5 bola merah dan 3 bola putih. Diambil 2 bola sekaligus secara acak. Hitung peluang terambil 1 bola merah dan 1 bola putih!</li>
</ol>
<div class="pa-page-break"></div>
<h2 class="pa-sec">LAMPIRAN KHUSUS GURU: KISI-KISI &amp; KUNCI JAWABAN</h2>
<p><strong>Kunci PG (Skor 10/soal):</strong> <strong>1. B</strong> &nbsp;|&nbsp; <strong>2. B</strong> (\(\frac{1}{4}\cdot 2\cdot\frac{22}{7}\cdot 14=22\text{ cm}\)) &nbsp;|&nbsp; <strong>3. C</strong> (\(6\cdot 5\cdot 4=120\)) &nbsp;|&nbsp; <strong>4. B</strong> (\(\frac{7\cdot 6\cdot 5}{6}=35\)).</p>
<p><strong>Pedoman Uraian:</strong></p>
<ul>
  <li><strong>No. 5 (20 poin):</strong> Refleksi sumbu-\(X\): \(-f(x) = -2x^2 + 4x - 1\) [10]; geser atas 3: \(g(x) = -2x^2 + 4x + 2\) [10].</li>
  <li><strong>No. 6 (20 poin):</strong> \(L = \dfrac{120^\circ}{360^\circ}\cdot\dfrac{22}{7}\cdot 14^2 = \dfrac{1}{3}\cdot 616 = 205{,}33\text{ m}^2\).</li>
  <li><strong>No. 7 (20 poin):</strong> \(n(S) = C(8,2) = 28\) [8]; \(n(A) = C(5,1)\cdot C(3,1) = 15\) [8]; \(P(A) = \dfrac{15}{28}\) [4].</li>
</ul>
HTML
    ],
];
