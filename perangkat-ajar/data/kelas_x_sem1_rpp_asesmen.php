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
        'subtitle' => '5 Halaman A4 Lengkap: Identitas, STEM, Skenario Deep Learning, Materi, LKPD STEM, & Rubrik Penilaian',
        'summary' => 'Modul Ajar / RPP Plus 5 halaman A4 standar supervisi Bab 2 Barisan & Deret serta Bunga Majemuk dengan proyek STEM simulasi tabungan & bola pantul.',
        'updated_at' => '2026-12-26',
        'order' => 8,
        'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Wajib', 'fase' => 'Fase E', 'kelas' => 'X', 'semester' => 'Ganjil',
            'bab' => 'Bab 2: Barisan, Deret & Bunga Majemuk', 'jp' => '12 JP (4 Pertemuan × 3 JP)',
            'model' => '<em>Project Based Learning</em> (PjBL) Terintegrasi <strong>STEM</strong>',
            'kompetensi_awal' => 'Pola bilangan sederhana, operasi pecahan/persentase, dan sifat eksponen dasar.',
            'profil_lulusan' => '<strong>Penalaran Kritis</strong>, <strong>Kemandirian</strong>, <strong>Kreativitas</strong>, <strong>Kolaborasi</strong>, dan <strong>Kewargaan</strong> (literasi finansial).',
            'kode_tp' => 'M.10.2',
            'cp' => 'Peserta didik dapat menerapkan barisan dan deret aritmetika dan geometri, termasuk masalah yang terkait bunga tunggal dan bunga majemuk.',
            'tp' => 'Peserta didik mampu menemukan rumus suku ke-\(n\) dan jumlah \(n\) suku pertama barisan/deret aritmetika dan geometri (termasuk deret tak hingga), serta memodelkan bunga tunggal, bunga majemuk, dan lintasan bola pantul.',
            'iktp' => [
                'Membedakan karakteristik barisan aritmetika (beda tetap) dan geometri (rasio tetap).',
                'Menghitung \(U_n\), \(S_n\), dan jumlah deret geometri tak hingga konvergen (\(|r|<1\)).',
                'Membandingkan hasil akhir tabungan bunga tunggal dan bunga majemuk secara analitis & digital.',
            ],
            'pemahaman_bermakna' => 'Memahami pola pertumbuhan linear (aritmetika) dan berlipat (geometri) membantu peserta didik mengambil keputusan finansial yang bijak serta memodelkan fenomena fisika berulang.',
            'pertanyaan_pemantik' => [
                'Mengapa tabungan berbunga majemuk 10%/tahun tumbuh jauh lebih cepat daripada bunga tunggal 10%/tahun setelah 10 tahun?',
                'Bagaimana mungkin bola yang memantul tak hingga kali memiliki panjang lintasan total yang berhingga?',
                'Bagaimana cara menentukan kapasitas kursi auditorium yang tiap barisnya selalu bertambah tetap tanpa menghitung satu per satu?',
            ],
            'stem' => [
                'S' => 'Pantulan bola elastis (koefisien restitusi \(r < 1\)) dan peluruhan amplitudo/suhu secara geometris.',
                'T' => 'Membuat tabel simulasi bunga majemuk & grafik pertumbuhan di <strong>Spreadsheet (Excel / Google Sheets)</strong>.',
                'E' => 'Merancang rencana anggaran pengadaan alat lab sekolah dengan memperhitungkan depresiasi nilai aset tahunan.',
                'M' => '\(U_n = a+(n-1)b\), \(S_n = \dfrac{n}{2}(2a+(n-1)b)\), \(U_n = ar^{n-1}\), \(S_\infty = \dfrac{a}{1-r}\), dan \(M_n = M_0(1+i)^n\).',
            ],
            'pendahuluan' => 'Guru menyapa siswa, berdoa, dan memantik rasa ingin tahu dengan menjatuhkan bola pingpong di depan kelas serta menanyakan panjang total lintasannya. Guru menyampaikan tujuan belajar dan melakukan kuis diagnostik 3 menit tentang pola bilangan.',
            'memahami' => 'Siswa mengamati dua kasus berbeda (susunan kursi teater vs pembelahan sel/bunga tabungan) untuk merumuskan sendiri definisi beda (\(b\)) dan rasio (\(r\)) serta menurunkan rumus \(U_n\) dan \(S_n\).',
            'mengaplikasi' => 'Kelompok mengerjakan <strong>LKPD STEM</strong>: menghitung lintasan total bola pantul dan menyusun simulasi perbandingan bunga tunggal vs bunga majemuk 5 tahun di Spreadsheet.',
            'merefleksi' => 'Perwakilan kelompok mempresentasikan tabel/grafik simulasi finansial dan perhitungan deret tak hingga; kelompok lain menguji ketepatan langkah; guru merangkum miskonsepsi umum (seperti lupa mengalikan lintasan naik pada bola pantul).',
            'penutup' => 'Siswa menyimpulkan perbedaan aritmetika vs geometri, mengerjakan <em>Exit Ticket</em> (2 soal), dan menulis refleksi manfaat literasi keuangan.',
            'materi_html' => '<div class="pa-box"><strong>Rumus Inti Barisan, Deret &amp; Finansial:</strong><br>&bull; Aritmetika: \(U_n = a+(n-1)b\), \(S_n = \dfrac{n}{2}(a+U_n) = \dfrac{n}{2}(2a+(n-1)b)\)<br>&bull; Geometri: \(U_n = ar^{n-1}\), \(S_n = \dfrac{a(r^n-1)}{r-1}\), dan untuk \(|r|<1\): \(S_\infty = \dfrac{a}{1-r}\)<br>&bull; Bunga Tunggal: \(M_n = M_0(1 + n \cdot i)\) &nbsp;|&nbsp; Bunga Majemuk: \(M_n = M_0(1 + i)^n\)</div>',
            'contoh_html' => '<strong>Contoh STEM:</strong> Bola dijatuhkan dari ketinggian \(4\text{ m}\) dan memantul \(\dfrac{3}{4}\) tinggi sebelumnya. Tentukan lintasan totalnya.<br><strong>Penyelesaian:</strong> Lintasan turun \(= \dfrac{4}{1-\frac{3}{4}} = 16\text{ m}\). Pantulan naik pertama \(a_2 = 3\text{ m}\), lintasan naik \(= \dfrac{3}{1-\frac{3}{4}} = 12\text{ m}\). Total lintasan \(= 16 + 12 = 28\text{ m}\).',
            'lkpd_judul' => 'Simulasi Bola Pantul & Perbandingan Bunga Majemuk Koperasi',
            'lkpd_tujuan' => 'Menghitung panjang lintasan total deret geometri tak hingga dan membandingkan skema bunga tunggal vs majemuk.',
            'lkpd_konteks' => 'Koperasi siswa menginvestasikan modal awal \(M_0 = \text{Rp5.000.000}\) dengan pilihan skema bunga tunggal \(6\%\)/tahun atau bunga majemuk \(6\%\)/tahun selama 3 tahun. Di sisi lain, tim fisika menguji bola elastis yang dijatuhkan dari \(6\text{ m}\) dengan rasio pantulan \(r = \dfrac{2}{3}\).',
            'lkpd_tugas' => [
                'Hitung saldo akhir koperasi setelah 3 tahun untuk skema bunga tunggal dan bunga majemuk, lalu tentukan selisih keuntungannya.',
                'Buat grafik perbandingan saldo tahun ke-0 sampai ke-5 di Spreadsheet/kertas berpetak.',
                'Hitung tinggi pantulan ke-1, ke-2, ke-3, dan total lintasan bola elastis hingga berhenti.',
                'Tuliskan kesimpulan kelompok: mengapa bunga majemuk disebut pertumbuhan eksponensial/geometris?',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Tentukan \(U_{10}\) dari barisan aritmetika \(4, 7, 10, \dots\). <em>(Kunci: \(31\))</em></li><li>Hitung jumlah tak hingga deret \(12 + 4 + \frac{4}{3} + \dots\). <em>(Kunci: \(18\))</em></li></ol>',
            'glosarium' => [
                'Beda (\(b\))' => 'Selisih tetap antara dua suku berurutan pada barisan aritmetika.',
                'Rasio (\(r\))' => 'Perbandingan tetap antara dua suku berurutan pada barisan geometri.',
                'Bunga Majemuk' => 'Bunga yang dihitung dari modal awal ditambah bunga periode sebelumnya.',
            ],
        ]),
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
        'subtitle' => '5 Halaman A4 Lengkap: Identitas, STEM Navigasi & Gaya, Skenario Deep Learning, Materi, LKPD STEM, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5 halaman A4 standar supervisi Bab 3 Vektor pada Bidang berbasis Pembelajaran Mendalam & STEM dengan studi kasus resultan gaya dan navigasi arus sungai.',
        'updated_at' => '2026-12-26',
        'order' => 10,
        'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Wajib', 'fase' => 'Fase E', 'kelas' => 'X', 'semester' => 'Ganjil',
            'bab' => 'Bab 3: Vektor dan Operasinya pada Bidang', 'jp' => '9 JP (3 Pertemuan × 3 JP)',
            'model' => '<em>Inquiry / PBL</em> Terintegrasi <strong>STEM</strong>',
            'kompetensi_awal' => 'Sistem koordinat Kartesius dan Teorema Pythagoras (Fase D).',
            'kode_tp' => 'M.10.6',
            'cp' => 'Peserta didik dapat menyatakan besaran sebagai vektor pada bidang dan melakukan operasi vektor serta menggunakannya dalam menyelesaikan masalah.',
            'tp' => 'Peserta didik mampu membedakan skalar dan vektor, menyatakan vektor dalam komponen \((x,y)\), menghitung panjang dan vektor satuan, serta menyelesaikan masalah resultan gaya dan navigasi.',
            'iktp' => [
                'Menyatakan vektor posisi \(\overrightarrow{AB} = B - A\) dan menggambarkan vektor pada bidang Kartesius.',
                'Menghitung panjang vektor \(|\vec{v}|\), penjumlahan, pengurangan, perkalian skalar, dan vektor satuan.',
                'Menerapkan resultan vektor pada masalah navigasi perahu/drone dan gaya tarik.',
            ],
            'pemahaman_bermakna' => 'Dalam fisika, teknik, dan navigasi, besar saja tidak cukup—arah menentukan hasil akhir; vektor menyatukan besar dan arah ke dalam satu bahasa matematika yang presisi.',
            'pertanyaan_pemantik' => [
                'Mengapa pilot pesawat dan nakhoda kapal harus memperhitungkan arah angin/arus, tidak cukup hanya mengarahkan kendaraan lurus ke tujuan?',
                'Jika dua orang menarik peti dengan gaya 30 N dan 40 N tegak lurus, mengapa gaya totalnya 50 N dan bukan 70 N?',
            ],
            'stem' => [
                'S' => 'Resultan gaya tarik dua tali dan pengaruh kecepatan angin/arus sungai terhadap arah gerak benda.',
                'T' => 'Simulasi vektor <em>PhET Vector Addition</em> / GeoGebra untuk memvisualisasikan resultan secara interaktif.',
                'E' => 'Menentukan sudut haluan perahu/drone agar tiba tepat di seberang sungai meski terdorong arus.',
                'M' => '\(\vec{u} + \vec{v} = (u_1+v_1, u_2+v_2)\), \(|\vec{v}| = \sqrt{v_1^2+v_2^2}\), vektor satuan \(\hat{u} = \dfrac{\vec{u}}{|\vec{u}|}\).',
            ],
            'pendahuluan' => 'Guru mengajak siswa membandingkan jarak tempuh dan perpindahan di peta sekolah, menyampaikan tujuan belajar, dan mengaitkannya dengan navigasi GPS/drone.',
            'memahami' => 'Siswa mengeksplorasi simulasi PhET/GeoGebra untuk memahami aturan segitiga, jajargenjang, serta penjumlahan komponen vektor secara aljabar.',
            'mengaplikasi' => 'Kelompok menyelesaikan <strong>LKPD STEM Navigasi Perahu & Resultan Gaya</strong>, menggambar vektor pada bidang Kartesius, dan menghitung besar resultannya.',
            'merefleksi' => 'Kelompok mempresentasikan sketsa dan strategi arah haluan; guru menguatkan hubungan antara Teorema Pythagoras dan panjang vektor.',
            'penutup' => 'Menyimpulkan sifat operasi vektor, mengerjakan 2 soal <em>Exit Ticket</em>, dan refleksi singkat.',
            'materi_html' => '<div class="pa-box"><strong>Ringkasan Vektor Bidang:</strong><br>&bull; \(\overrightarrow{AB} = (x_B - x_A,\ y_B - y_A)\) &nbsp;|&nbsp; Panjang: \(|\vec{v}| = \sqrt{v_1^2 + v_2^2}\)<br>&bull; Operasi: \(k\vec{u} \pm \vec{v} = (ku_1 \pm v_1,\ ku_2 \pm v_2)\) &nbsp;|&nbsp; Vektor satuan: \(\hat{u} = \dfrac{\vec{u}}{|\vec{u}|}\)</div>',
            'contoh_html' => '<strong>Contoh STEM:</strong> Drone bergerak dengan vektor kecepatan \(\vec{v}_d = (12, 0)\text{ m/s}\) dan mendapat hembusan angin \(\vec{v}_a = (0, 5)\text{ m/s}\).<br><strong>Penyelesaian:</strong> \(\vec{v}_R = (12, 5)\text{ m/s}\), besar kecepatan resultan \(|\vec{v}_R| = \sqrt{12^2 + 5^2} = \sqrt{169} = 13\text{ m/s}\).',
            'lkpd_judul' => 'Navigasi Perahu Menyeberangi Sungai Berarus',
            'lkpd_tujuan' => 'Menentukan vektor kecepatan resultan, besarnya, dan strategi arah haluan menggunakan operasi vektor.',
            'lkpd_konteks' => 'Sebuah perahu menyeberangi sungai ke arah utara dengan kecepatan \(\vec{v}_p = (0, 8)\text{ km/jam}\), sementara arus sungai mengalir ke timur dengan kecepatan \(\vec{v}_a = (6, 0)\text{ km/jam}\).',
            'lkpd_tugas' => [
                'Gambarkan \(\vec{v}_p\), \(\vec{v}_a\), dan resultannya \(\vec{v}_R = \vec{v}_p + \vec{v}_a\) pada bidang Kartesius!',
                'Hitung besar kecepatan resultan perahu \(|\vec{v}_R|\) dan vektor satuannya.',
                'Jika nakhoda ingin perahu bergerak lurus tepat ke utara, ke arah mana haluan harus diarahkan? Jelaskan!',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Diketahui \(A(1,2)\) dan \(B(4,6)\). Tentukan \(\overrightarrow{AB}\) dan \(|\overrightarrow{AB}|\). <em>(Kunci: \((3,4)\) dan \(5\))</em></li><li>Tentukan \(2(3,-1) + (-2,5)\). <em>(Kunci: \((4,3)\))</em></li></ol>',
            'glosarium' => [
                'Vektor' => 'Besaran yang memiliki nilai (besar) sekaligus arah.',
                'Resultan' => 'Vektor tunggal hasil penjumlahan dua vektor atau lebih.',
                'Vektor Satuan' => 'Vektor searah yang panjangnya tepat 1 satuan.',
            ],
        ]),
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
        'subtitle' => '5 Halaman A4 Lengkap: Identitas, Proyek Rekayasa Klinometer STEM, Skenario Deep Learning, Materi, LKPD, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5 halaman A4 standar supervisi Bab 4 Trigonometri Segitiga Siku-Siku berbasis PjBL–STEM merakit klinometer untuk mengukur tinggi gedung.',
        'updated_at' => '2026-12-26',
        'order' => 12,
        'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Wajib', 'fase' => 'Fase E', 'kelas' => 'X', 'semester' => 'Ganjil',
            'bab' => 'Bab 4: Perbandingan Trigonometri Segitiga Siku-Siku', 'jp' => '12 JP (4 Pertemuan × 3 JP)',
            'model' => '<em>Project Based Learning</em> (PjBL) Terintegrasi <strong>STEM</strong>',
            'kompetensi_awal' => 'Kesebangunan segitiga, sudut, dan Teorema Pythagoras.',
            'kode_tp' => 'M.10.7',
            'cp' => 'Peserta didik dapat menyelesaikan permasalahan segitiga siku-siku yang melibatkan perbandingan trigonometri dan aplikasinya.',
            'tp' => 'Peserta didik mampu menentukan nilai perbandingan trigonometri (\(\sin, \cos, \tan\)) pada segitiga siku-siku dan sudut istimewa, serta merancang klinometer sederhana untuk mengukur tinggi objek tak langsung.',
            'iktp' => [
                'Mengidentifikasi sisi depan, samping, dan miring terhadap suatu sudut lancip pada segitiga siku-siku.',
                'Menentukan nilai \(\sin, \cos, \tan\) sudut istimewa (\(0^\circ, 30^\circ, 45^\circ, 60^\circ, 90^\circ\)).',
                'Mengukur tinggi tiang bendera/gedung menggunakan klinometer sederhana dan menganalisis ketelitiannya.',
            ],
            'pemahaman_bermakna' => 'Trigonometri memungkinkan manusia mengukur tinggi gunung, gedung, dan jarak bintang secara presisi tanpa harus memanjatnya secara langsung.',
            'pertanyaan_pemantik' => [
                'Bagaimana surveyor dapat mengetahui tinggi menara atau pohon raksasa tanpa meteran yang mencapai puncaknya?',
                'Mengapa nilai \(\sin 30^\circ\) selalu \(\frac{1}{2}\) tidak peduli seberapa besar atau kecil segitiga siku-sikunya?',
            ],
            'stem' => [
                'S' => 'Prinsip garis pandang lurus optik dan gaya gravitasi pada bandul tegak lurus bumi.',
                'T' => 'Validasi sudut elevasi memakai aplikasi <em>Clinometer</em> / sensor giroskop HP.',
                'E' => 'Merancang &amp; merakit <strong>klinometer sederhana</strong> (busur derajat, sedotan, benang, pemberat).',
                'M' => '\(\sin\theta=\dfrac{\text{depan}}{\text{miring}}\), \(\cos\theta=\dfrac{\text{samping}}{\text{miring}}\), \(\tan\theta=\dfrac{\text{depan}}{\text{samping}}\), \(H = d\tan\theta + h_{\text{mata}}\).',
            ],
            'pendahuluan' => 'Guru mengajak siswa menaksir tinggi tiang bendera sekolah, memperkenalkan alat klinometer, menyampaikan tujuan proyek STEM, dan mengulas kesebangunan segitiga siku-siku.',
            'memahami' => 'Siswa mengeksplorasi tiga segitiga siku-siku sebangun untuk menemukan kekonstanan rasio \(\sin, \cos, \tan\) serta melengkapi tabel sudut istimewa.',
            'mengaplikasi' => 'Kelompok merakit klinometer sederhana lalu turun ke halaman sekolah untuk mengukur jarak mendatar \(d\), tinggi mata \(h_{\text{mata}}\), dan sudut elevasi \(\theta\) (3 kali ulangan) pada <strong>LKPD Proyek STEM</strong>.',
            'merefleksi' => 'Kelompok membandingkan hasil pengukuran antar kelompok untuk objek yang sama, mengevaluasi sumber galat (angin, kelurusan mata), dan mempresentasikan laporan proyek.',
            'penutup' => 'Guru menguatkan konsep sudut elevasi/depresi, siswa mengerjakan <em>Exit Ticket</em> dan mengisi refleksi proyek.',
            'materi_html' => '<div class="pa-box"><strong>Perbandingan Trigonometri &amp; Sudut Istimewa:</strong><br>\(\sin\theta = \dfrac{\text{depan}}{\text{miring}}\), \(\cos\theta = \dfrac{\text{samping}}{\text{miring}}\), \(\tan\theta = \dfrac{\text{depan}}{\text{samping}}\).<br>Sudut istimewa: \(\sin 30^\circ=\frac{1}{2}\), \(\sin 45^\circ=\frac{1}{2}\sqrt{2}\), \(\sin 60^\circ=\frac{1}{2}\sqrt{3}\); \(\tan 30^\circ=\frac{1}{3}\sqrt{3}\), \(\tan 45^\circ=1\), \(\tan 60^\circ=\sqrt{3}\).</div>',
            'contoh_html' => '<strong>Contoh STEM:</strong> Pengamat dengan tinggi mata \(1{,}6\text{ m}\) berdiri \(12\text{ m}\) dari dasar tiang dan membidik puncak dengan sudut elevasi \(45^\circ\).<br><strong>Penyelesaian:</strong> \(H = d \tan 45^\circ + h_{\text{mata}} = 12(1) + 1{,}6 = 13{,}6\text{ m}\).',
            'lkpd_judul' => 'Proyek Rekayasa Klinometer — Mengukur Tinggi Gedung Sekolah',
            'lkpd_tujuan' => 'Merakit klinometer sederhana, mengukur sudut elevasi di lapangan, dan menghitung tinggi objek secara matematis.',
            'lkpd_alat' => 'Busur derajat \(180^\circ\), sedotan plastik, benang kasur, pemberat kecil (mur/penghapus), selotip, meteran gulung, dan kalkulator.',
            'lkpd_konteks' => 'Sekolah ingin memasang penangkal petir pada puncak gedung/tiang bendera, namun perlu mengetahui tingginya secara aman dari permukaan tanah.',
            'lkpd_tugas' => [
                'Rakit klinometer sederhana dengan menempelkan sedotan pada garis lurus busur dan menggantungkan benang berbeban tepat di titik pusat busur.',
                'Ukur jarak mendatar \(d\) dari titik berdiri ke dasar objek serta tinggi mata pengamat \(h_{\text{mata}}\).',
                'Bidik puncak objek sebanyak 3 kali, catat sudut elevasi \(\theta_1, \theta_2, \theta_3\), lalu hitung rata-rata \(\bar{\theta}\).',
                'Hitung tinggi objek \(H = d \cdot \tan\bar{\theta} + h_{\text{mata}}\) dan diskusikan faktor penyebab perbedaan hasil antar kelompok!',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Pada \(\triangle ABC\) siku-siku di \(B\), \(AB=8, BC=6\). Tentukan \(\sin A\) dan \(\tan A\). <em>(Kunci: \(\frac{3}{5}\) dan \(\frac{3}{4}\))</em></li><li>Hitung \(\sin 30^\circ + \cos 60^\circ\). <em>(Kunci: \(1\))</em></li></ol>',
            'glosarium' => [
                'Klinometer' => 'Alat pengukur sudut elevasi atau sudut depresi terhadap garis horizontal.',
                'Sudut Elevasi' => 'Sudut yang dibentuk garis pandang ke atas dengan garis mendatar mata.',
                'Hipotenusa' => 'Sisi miring (terpanjang) yang berada di depan sudut siku-siku.',
            ],
        ]),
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
