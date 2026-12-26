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
        'subtitle' => '5 Halaman A4 Lengkap: Identitas, STEM Hidroponik, Skenario Deep Learning, Materi, LKPD STEM, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5 halaman A4 standar supervisi Bab 5 SPLTV berbasis PBL–STEM dengan kasus formulasi 3 komponen nutrisi hidroponik.',
        'updated_at' => '2026-12-26',
        'order' => 14,
        'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Wajib', 'fase' => 'Fase E', 'kelas' => 'X', 'semester' => 'Genap',
            'bab' => 'Bab 5: Sistem Persamaan Linear Tiga Variabel (SPLTV)', 'jp' => '9 JP (3 Pertemuan × 3 JP)',
            'kompetensi_awal' => 'Penyelesaian Sistem Persamaan Linear Dua Variabel (SPLDV) dengan eliminasi & substitusi.',
            'kode_tp' => 'M.10.3',
            'cp' => 'Peserta didik dapat menyelesaikan masalah yang berkaitan dengan sistem persamaan linear tiga variabel.',
            'tp' => 'Peserta didik mampu memodelkan masalah kontekstual ke dalam SPLTV dan menentukan himpunan penyelesaiannya dengan metode eliminasi–substitusi secara sistematis.',
            'iktp' => [
                'Mengidentifikasi tiga variabel bebas dan menyusun 3 persamaan linear dari masalah nyata.',
                'Mengeliminasi satu variabel secara konsisten untuk mereduksi SPLTV menjadi SPLDV.',
                'Memverifikasi solusi \((x,y,z)\) ke seluruh persamaan awal dan menafsirkannya pada konteks STEM.',
            ],
            'pemahaman_bermakna' => 'Banyak masalah pencampuran zat kimia, nutrisi tanaman, dan anggaran produksi melibatkan tiga peubah sekaligus yang hanya bisa dipecahkan serentak dengan SPLTV.',
            'pertanyaan_pemantik' => [
                'Jika kita ingin menentukan harga 3 jenis paket nutrisi hidroponik yang dijual dalam paket gabungan, minimal berapa informasi transaksi yang dibutuhkan?',
                'Mengapa eliminasi pada langkah pertama dan kedua harus menghilangkan variabel yang sama?',
            ],
            'stem' => [
                'S' => 'Kebutuhan unsur hara Nitrogen (N), Fosfor (P), dan Kalium (K) pada tanaman hidroponik.',
                'T' => 'Verifikasi solusi sistem 3 persamaan menggunakan kalkulator matriks / GeoGebra CAS.',
                'E' => 'Menentukan takaran optimal 3 botol pupuk cair agar memenuhi target kadar nutrisi tanpa boros.',
                'M' => 'Penyusunan model \(a_i x + b_i y + c_i z = d_i\) &amp; penyelesaian eliminasi–substitusi bertahap.',
            ],
            'pendahuluan' => 'Guru menampilkan foto kebun hidroponik sekolah dan paket pupuk AB-Mix + booster, mengaitkannya dengan SPLDV yang pernah dipelajari, lalu menyampaikan tujuan belajar.',
            'memahami' => 'Siswa menganalisis strategi reduksi 3 variabel &rarr; 2 variabel &rarr; 1 variabel secara terbimbing dan membandingkan pemilihan variabel termudah untuk dieliminasi.',
            'mengaplikasi' => 'Kelompok mengerjakan <strong>LKPD STEM Formulasi Nutrisi Hidroponik</strong>, menyusun 3 persamaan linear, menghitung solusi, dan mengeceknya dengan GeoGebra CAS.',
            'merefleksi' => 'Perwakilan kelompok memaparkan alur eliminasi paling efisien; kelas mendiskusikan langkah verifikasi agar tidak terjadi kesalahan tanda.',
            'penutup' => 'Siswa menyimpulkan strategi penyelesaian SPLTV, mengerjakan <em>Exit Ticket</em>, dan menulis refleksi.',
            'materi_html' => '<div class="pa-box"><strong>Langkah Sistematis SPLTV:</strong> (1) Definisikan variabel \(x, y, z\); (2) Eliminasi satu variabel dari pasangan pers. (1)-(2) dan (1)-(3) hingga terbentuk SPLDV; (3) Selesaikan SPLDV untuk mendapat dua variabel; (4) Substitusi balik untuk variabel ketiga &amp; uji kebenaran.</div>',
            'contoh_html' => '<strong>Contoh:</strong> Jika \(x+y=5\), \(y+z=7\), \(x+z=6\), jumlahkan ketiganya \(\Rightarrow 2(x+y+z)=18 \Rightarrow x+y+z=9\). Maka \(z=4, x=2, y=3\).',
            'lkpd_judul' => 'Formulasi Paket Nutrisi Hidroponik Sekolah',
            'lkpd_tujuan' => 'Menyusun model SPLTV dari data transaksi nutrisi dan menentukan harga satuan tiap komponen.',
            'lkpd_konteks' => 'Tim hidroponik sekolah membeli 3 paket nutrisi (A, B, C): 2A+B+C = Rp85.000; A+2B+C = Rp90.000; A+B+2C = Rp95.000.',
            'lkpd_tugas' => [
                'Misalkan harga satuan paket A, B, C sebagai \(x, y, z\) dan tuliskan sistem 3 persamaannya.',
                'Jumlahkan ketiga persamaan untuk menemukan nilai \(x+y+z\) secara efisien!',
                'Tentukan harga satuan masing-masing paket nutrisi A, B, dan C, lalu verifikasi ke seluruh persamaan awal.',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Diketahui \(x+y+z=12\), \(x+y=7\), \(y+z=9\). Tentukan \(x, y, z\). <em>(Kunci: \(x=3, y=4, z=5\))</em></li></ol>',
            'glosarium' => [
                'SPLTV' => 'Sistem yang terdiri atas tiga persamaan linear dengan tiga variabel.',
                'Eliminasi' => 'Menghilangkan salah satu variabel dengan menjumlahkan atau mengurangkan dua persamaan.',
            ],
        ]),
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
        'subtitle' => '5 Halaman A4 Lengkap: Identitas, STEM Optimasi, Skenario Deep Learning, Materi, LKPD STEM, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5 halaman A4 standar supervisi Bab 6 SPtLDV berbasis PBL–STEM dengan visualisasi daerah penyelesaian di Desmos.',
        'updated_at' => '2026-12-26',
        'order' => 16,
        'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Wajib', 'fase' => 'Fase E', 'kelas' => 'X', 'semester' => 'Genap',
            'bab' => 'Bab 6: Sistem Pertidaksamaan Linear Dua Variabel (SPtLDV)', 'jp' => '9 JP (3 Pertemuan × 3 JP)',
            'kompetensi_awal' => 'Menggambar grafik persamaan garis lurus dan menyelesaikan SPLDV.',
            'kode_tp' => 'M.10.4',
            'cp' => 'Peserta didik dapat menyelesaikan masalah yang berkaitan dengan sistem pertidaksamaan linear dua variabel.',
            'tp' => 'Peserta didik mampu menggambar daerah himpunan penyelesaian SPtLDV, menentukan titik pojoknya, dan memanfaatkannya untuk optimasi produksi sederhana.',
            'iktp' => [
                'Menggambar garis batas \(ax+by=c\) (garis penuh vs putus-putus) dan menentukan daerah arsiran lewat uji titik.',
                'Menentukan irisan daerah penyelesaian dari minimal 3 pertidaksamaan linear.',
                'Menghitung nilai maksimum/minimum fungsi objektif pada titik pojok daerah penyelesaian.',
            ],
            'pemahaman_bermakna' => 'Sumber daya di dunia nyata (waktu, modal, bahan baku) selalu terbatas; SPtLDV membantu kita memetakan semua pilihan yang layak dan menemukan keputusan paling optimal.',
            'pertanyaan_pemantik' => [
                'Bagaimana kantin sekolah menentukan jumlah paket makanan A dan B agar tidak melebihi stok bahan sekaligus menghasilkan keuntungan terbesar?',
                'Mengapa titik uji \((0,0)\) tidak dapat digunakan jika garis batas melewati titik asal?',
            ],
            'stem' => [
                'S' => 'Kebutuhan kalori &amp; protein harian minimal pada penyusunan menu pangan sehat.',
                'T' => 'Memvisualisasikan irisan daerah penyelesaian pertidaksamaan di <strong>Desmos Graphing Calculator</strong>.',
                'E' => 'Mengoptimalkan kombinasi produksi atau daya angkut kendaraan agar efisien bahan bakar &amp; biaya.',
                'M' => 'Menggambar garis batas \(ax+by=c\), uji titik \((0,0)\), dan uji titik pojok fungsi objektif.',
            ],
            'pendahuluan' => 'Guru menyajikan dilema batas kapasitas dan stok kantin sehat sekolah, menghubungkannya dengan pertidaksamaan linear, serta menyampaikan tujuan pembelajaran.',
            'memahami' => 'Siswa mempraktikkan penggambaran garis batas, membedakan tanda \(\le, \ge\) vs \(<, >\), dan menguji kebenaran arsiran secara manual maupun di Desmos.',
            'mengaplikasi' => 'Kelompok menyelesaikan <strong>LKPD STEM Optimasi Kantin Sehat</strong>, mencari koordinat titik potong kendala, lalu membandingkan nilai keuntungan di setiap titik pojok.',
            'merefleksi' => 'Kelompok mempresentasikan grafik Desmos dan keputusan kombinasi paket terbaik; guru menguatkan hubungan antara kendala dan titik optimum.',
            'penutup' => 'Siswa merangkum langkah menentukan DHP, mengerjakan <em>Exit Ticket</em>, dan mengisi refleksi.',
            'materi_html' => '<div class="pa-box"><strong>Langkah Menentukan DHP SPtLDV:</strong> (1) Gambar garis \(ax+by=c\) lewat titik potong sumbu; (2) Uji titik \((0,0)\) jika tidak pada garis; (3) Tentukan irisan seluruh pertidaksamaan; (4) Cari titik pojok untuk uji fungsi tujuan \(f(x,y)=px+qy\).</div>',
            'contoh_html' => '<strong>Contoh:</strong> Untuk \(x+y\le 50\), \(2x+y\le 80\), \(x\ge 0, y\ge 0\), titik pojoknya \((0,0), (40,0), (30,20), (0,50)\). Nilai maksimum \(f(x,y)=15x+10y\) tercapai di \((30,20)\) sebesar \(650\).',
            'lkpd_judul' => 'Optimasi Menu Paket Kantin Sehat Sekolah',
            'lkpd_tujuan' => 'Menyusun model SPtLDV, menggambar daerah penyelesaiannya, dan menentukan kombinasi pendapatan maksimum.',
            'lkpd_konteks' => 'Kantin sehat membuat \(x\) paket A dan \(y\) paket B dengan kapasitas maksimal \(x+y \le 50\) kotak dan batas bahan \(2x+y \le 80\) unit, dengan harga jual Rp15.000 (A) dan Rp10.000 (B).',
            'lkpd_tugas' => [
                'Tuliskan seluruh pertidaksamaan kendala (termasuk \(x \ge 0, y \ge 0\)).',
                'Gambar daerah penyelesaiannya pada bidang Kartesius dan verifikasi dengan Desmos.',
                'Tentukan semua koordinat titik pojok dan hitung kombinasi \((x,y)\) yang memaksimalkan pendapatan!',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Apakah titik \((2,1)\) berada pada daerah \(3x+2y \le 10\)? <em>(Kunci: Ya, \(8 \le 10\))</em></li></ol>',
            'glosarium' => [
                'DHP' => 'Daerah Himpunan Penyelesaian yang memenuhi seluruh pertidaksamaan kendala.',
                'Titik Pojok' => 'Titik sudut pembatas daerah penyelesaian tempat nilai optimum biasanya tercapai.',
            ],
        ]),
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
        'subtitle' => '5 Halaman A4 Lengkap: Identitas, Proyek STEM Lintasan Parabola, Skenario Deep Learning, Materi, LKPD, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5 halaman A4 standar supervisi Bab 7 Persamaan & Fungsi Kuadrat berbasis PjBL–STEM pemodelan gerak parabola dan optimasi luas.',
        'updated_at' => '2026-12-26',
        'order' => 17,
        'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Wajib', 'fase' => 'Fase E', 'kelas' => 'X', 'semester' => 'Genap',
            'bab' => 'Bab 7: Persamaan dan Fungsi Kuadrat', 'jp' => '12 JP (4 Pertemuan × 3 JP)',
            'model' => '<em>Project Based Learning</em> (PjBL) Terintegrasi <strong>STEM</strong>',
            'kompetensi_awal' => 'Pemfaktoran aljabar, substitusi fungsi, dan koordinat Kartesius.',
            'kode_tp' => 'M.10.5',
            'cp' => 'Peserta didik dapat menyelesaikan masalah yang berkaitan dengan persamaan dan fungsi kuadrat.',
            'tp' => 'Peserta didik mampu menentukan akar persamaan kuadrat, menganalisis diskriminan & karakteristik grafik parabola (titik puncak, sumbu simetri), serta memodelkan lintasan gerak parabola dan optimasi luas.',
            'iktp' => [
                'Menentukan jenis akar persamaan kuadrat berdasarkan nilai diskriminan \(D = b^2 - 4ac\).',
                'Menentukan sumbu simetri, titik puncak, titik potong sumbu, dan sketsa grafik \(f(x)=ax^2+bx+c\).',
                'Memodelkan tinggi maksimum gerak roket air / bola serta luas maksimum lahan.',
            ],
            'pemahaman_bermakna' => 'Kurva parabola muncul secara alami pada gerak benda di bawah gravitasi dan struktur lengkung jembatan karena sifat simetri dan titik ekstremnya.',
            'pertanyaan_pemantik' => [
                'Mengapa lintasan bola basket atau semburan air mancur selalu berbentuk melengkung simetris (parabola)?',
                'Bagaimana tanda koefisien \(a\) dan nilai diskriminan \(D\) menentukan apakah kurva memotong sumbu-\(X\)?',
            ],
            'stem' => [
                'S' => 'Gerak peluru / lintasan bola di bawah pengaruh gravitasi bumi \(h(t) = v_0 t - \frac{1}{2}gt^2\).',
                'T' => 'Menganalisis foto lintasan parabola menggunakan <em>overlay</em> kurva kuadrat di <strong>GeoGebra / Desmos</strong>.',
                'E' => 'Merancang lengkungan jembatan busur &amp; memaksimalkan luas lahan dengan keliling pagar terbatas.',
                'M' => '\(f(x)=ax^2+bx+c\), diskriminan \(D=b^2-4ac\), titik puncak \(\left(-\dfrac{b}{2a}, -\dfrac{D}{4a}\right)\).',
            ],
            'pendahuluan' => 'Guru menampilkan foto jembatan lengkung dan lintasan bola basket, memancing pertanyaan tentang titik tertinggi lintasan, dan menyampaikan tujuan pembelajaran.',
            'memahami' => 'Siswa mengeksplorasi slider parameter \(a, b, c\) pada Desmos untuk menemukan pengaruh \(a\) (terbuka ke atas/bawah) dan \(D\) terhadap banyak titik potong sumbu-\(X\).',
            'mengaplikasi' => 'Kelompok mengerjakan <strong>LKPD STEM Lintasan Roket Air</strong>, menghitung waktu & tinggi maksimum, titik jatuh, dan menggambar sketsa parabolanya.',
            'merefleksi' => 'Kelompok mempresentasikan makna fisis setiap fitur grafik parabola; guru menguatkan hubungan titik puncak dengan nilai ekstrem.',
            'penutup' => 'Siswa menyimpulkan sifat grafik kuadrat, mengerjakan <em>Exit Ticket</em>, dan menulis refleksi.',
            'materi_html' => '<div class="pa-box"><strong>Karakteristik \(f(x)=ax^2+bx+c\):</strong><br>&bull; \(a>0\) terbuka ke atas (nilai minimum); \(a<0\) terbuka ke bawah (nilai maksimum).<br>&bull; Sumbu simetri \(x_p = -\dfrac{b}{2a}\), nilai ekstrem \(y_p = f(x_p) = -\dfrac{b^2-4ac}{4a}\).<br>&bull; Diskriminan \(D=b^2-4ac\): \(D>0\) (2 akar real), \(D=0\) (akar kembar), \(D<0\) (tidak memotong sumbu-\(X\)).</div>',
            'contoh_html' => '<strong>Contoh STEM:</strong> Tinggi roket \(h(t) = 20t - 5t^2\). Kapan mencapai puncak?<br><strong>Penyelesaian:</strong> \(t_p = -\dfrac{20}{2(-5)} = 2\text{ detik}\), sehingga \(h_{\max} = 20(2) - 5(4) = 20\text{ m}\).',
            'lkpd_judul' => 'Pemodelan Lintasan Parabola Roket Air & Optimasi Luas',
            'lkpd_tujuan' => 'Menentukan titik puncak, pembuat nol, dan sketsa grafik parabola pada konteks gerak vertikal & optimasi.',
            'lkpd_konteks' => 'Sebuah roket air diluncurkan dengan persamaan tinggi \(h(t) = 24t - 4t^2\) (meter, \(t\) detik).',
            'lkpd_tugas' => [
                'Tentukan waktu \(t_p\) saat roket mencapai ketinggian maksimum dan hitung \(h_{\max}\).',
                'Tentukan pada detik ke berapa roket kembali menyentuh tanah (\(h(t)=0\)).',
                'Sketsa grafik \(h(t)\) pada interval \(0 \le t \le 6\) dan jelaskan makna fisis setiap titik pentingnya!',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Tentukan titik puncak \(f(x)=x^2-6x+5\). <em>(Kunci: \((3,-4)\))</em></li></ol>',
            'glosarium' => [
                'Diskriminan (\(D\))' => 'Nilai \(b^2-4ac\) yang menentukan jenis akar persamaan kuadrat.',
                'Titik Puncak' => 'Titik balik maksimum atau minimum pada grafik parabola.',
            ],
        ]),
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
        'subtitle' => '5 Halaman A4 Lengkap: Identitas, STEM Eksperimen Data, Skenario Deep Learning, Materi, LKPD, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5 halaman A4 standar supervisi Bab 8 Statistika dengan proyek STEM pengolahan data nyata memakai histogram, box plot, kuartil, dan simpangan baku.',
        'updated_at' => '2026-12-26',
        'order' => 18,
        'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Wajib', 'fase' => 'Fase E', 'kelas' => 'X', 'semester' => 'Genap',
            'bab' => 'Bab 8: Statistika (Penyajian, Pemusatan & Penyebaran Data)', 'jp' => '12 JP (4 Pertemuan × 3 JP)',
            'model' => '<em>Inquiry / Discovery Learning</em> Terintegrasi <strong>STEM</strong>',
            'kompetensi_awal' => 'Mean, median, modus data tunggal dan pembacaan diagram batang (Fase D).',
            'kode_tp' => 'M.10.8–9',
            'cp' => 'Peserta didik dapat merepresentasikan dan menginterpretasi data dengan menentukan jangkauan kuartil dan interkuartil, membuat dan menginterpretasi box plot dan histogram.',
            'tp' => 'Peserta didik mampu menyusun tabel distribusi frekuensi, menyajikan histogram & box plot, serta menghitung dan membandingkan ukuran pemusatan, letak, dan penyebaran data.',
            'iktp' => [
                'Menyajikan data berkelompok dalam bentuk histogram dan diagram kotak-garis (<em>box plot</em>).',
                'Menghitung mean, median, modus, kuartil (\(Q_1, Q_2, Q_3\)), IQR, dan simpangan baku.',
                'Membandingkan konsistensi dua kelompok data ilmiah berdasarkan ukuran penyebarannya.',
            ],
            'pemahaman_bermakna' => 'Rata-rata saja sering menipu; ukuran penyebaran (kuartil, IQR, simpangan baku) mengungkap seberapa merata atau konsisten suatu data di dunia nyata.',
            'pertanyaan_pemantik' => [
                'Dua kelas memiliki rata-rata nilai matematika sama-sama 80, tetapi mengapa satu kelas disebut lebih merata daripada kelas lainnya?',
                'Kapan median lebih tepat digunakan daripada rata-rata untuk mewakili suatu data?',
            ],
            'stem' => [
                'S' => 'Pengukuran variasi data biologis (tinggi badan, detak jantung istirahat, atau durasi tidur harian).',
                'T' => 'Olah data &amp; visualisasi histogram/<em>box plot</em> otomatis menggunakan <strong>Spreadsheet</strong>.',
                'E' => 'Evaluasi konsistensi mutu produk (kontrol kualitas berbasis jangkauan interkuartil &amp; simpangan baku).',
                'M' => 'Mean \(\bar{x}=\dfrac{\sum f_i x_i}{\sum f_i}\), Median, Modus, Kuartil \(Q_1, Q_2, Q_3\), \(\text{IQR}=Q_3-Q_1\), dan Simpangan Baku.',
            ],
            'pendahuluan' => 'Guru menunjukkan dua kelas dengan rata-rata sama namun sebaran nilai berbeda jauh, lalu memantik diskusi tentang pentingnya melihat sebaran data.',
            'memahami' => 'Siswa mempelajari penyusunan kelas interval, tepi bawah/atas, histogram, dan 5-serangkai data (Min, \(Q_1, Q_2, Q_3\), Maks) untuk menggambar <em>box plot</em>.',
            'mengaplikasi' => 'Kelompok mengumpulkan data durasi tidur 20 siswa kelas X pada <strong>LKPD STEM</strong>, mengolahnya di Spreadsheet, serta menghitung mean, median, dan IQR.',
            'merefleksi' => 'Kelompok mempresentasikan visualisasi histogram/<em>box plot</em> dan memberi rekomendasi pola tidur sehat berbasis bukti statistik.',
            'penutup' => 'Siswa merangkum perbedaan ukuran pemusatan vs penyebaran dan mengerjakan <em>Exit Ticket</em>.',
            'materi_html' => '<div class="pa-box"><strong>Ringkasan Statistika:</strong><br>&bull; Mean data berkelompok: \(\bar{x} = \dfrac{\sum f_i x_i}{\sum f_i}\) &nbsp;|&nbsp; Median: \(Me = L + \left(\dfrac{\frac{1}{2}n - F_k}{f_{Me}}\right) p\)<br>&bull; Jangkauan Interkuartil: \(\text{IQR} = Q_3 - Q_1\) &nbsp;|&nbsp; Simpangan Baku: \(s = \sqrt{\dfrac{\sum (x_i - \bar{x})^2}{n}}\)</div>',
            'contoh_html' => '<strong>Contoh:</strong> Data terurut \(5, 6, 7, 8, 9, 10, 12\) memiliki \(Q_1=6\), \(Q_2=8\), \(Q_3=10\), sehingga \(\text{IQR} = 10 - 6 = 4\).',
            'lkpd_judul' => 'Analisis Data Kesehatan (Durasi Tidur) & Konsistensi Kelas',
            'lkpd_tujuan' => 'Mengumpulkan data nyata, menyajikan histogram & box plot, dan menarik kesimpulan berbasis ukuran pemusatan serta penyebaran.',
            'lkpd_konteks' => 'Rekomendasi kesehatan remaja SMA adalah tidur 8 jam per malam. Kelompokmu ditugaskan meneliti apakah pola tidur siswa di kelas sudah sesuai dan merata.',
            'lkpd_tugas' => [
                'Catat data durasi tidur harian (jam) dari 20 teman sekelas.',
                'Urutkan data, tentukan Min, \(Q_1, Q_2, Q_3\), Maks, lalu gambar <em>box plot</em>-nya.',
                'Hitung rata-rata dan IQR, lalu simpulkan apakah pola tidur kelas sudah sehat dan konsisten!',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Hitung mean dan median dari data \(6, 8, 8, 10, 13\). <em>(Kunci: Mean = \(9\), Median = \(8\))</em></li></ol>',
            'glosarium' => [
                'Histogram' => 'Diagram batang berimpit yang menyajikan distribusi frekuensi data berkelompok.',
                'IQR' => 'Jangkauan interkuartil (\(Q_3 - Q_1\)), ukuran sebaran 50% data bagian tengah.',
            ],
        ]),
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
        'subtitle' => '5 Halaman A4 Lengkap: Identitas, Simulasi STEM Peluang, Skenario Deep Learning, Materi, LKPD, & Rubrik',
        'summary' => 'Modul Ajar / RPP Plus 5 halaman A4 standar supervisi Bab 9 Peluang Kejadian Majemuk dan Frekuensi Harapan dengan simulasi digital STEM.',
        'updated_at' => '2026-12-26',
        'order' => 19,
        'show_signature' => true,
        'body_html' => pa_build_rpp_stem_html([
            'mapel' => 'Matematika Wajib', 'fase' => 'Fase E', 'kelas' => 'X', 'semester' => 'Genap',
            'bab' => 'Bab 9: Peluang Kejadian Majemuk & Frekuensi Harapan', 'jp' => '6 JP (2 Pertemuan × 3 JP)',
            'model' => '<em>Discovery Learning</em> Terintegrasi <strong>STEM</strong>',
            'kompetensi_awal' => 'Ruang sampel dan peluang kejadian tunggal (Fase D).',
            'kode_tp' => 'M.10.10',
            'cp' => 'Peserta didik dapat menjelaskan peluang dan frekuensi harapan dari kejadian majemuk (saling bebas dan saling lepas).',
            'tp' => 'Peserta didik mampu membedakan kejadian saling lepas dan tidak saling lepas, menghitung peluang gabungan \(P(A\cup B)\) serta frekuensi harapan, dan memvalidasinya lewat simulasi eksperimen.',
            'iktp' => [
                'Menentukan ruang sampel percobaan dua dadu atau kartu remi secara sistematis.',
                'Menghitung \(P(A\cup B) = P(A)+P(B)-P(A\cap B)\) untuk kejadian saling lepas maupun tidak saling lepas.',
                'Membandingkan peluang empiris hasil simulasi dengan peluang teoretis dan frekuensi harapan.',
            ],
            'pemahaman_bermakna' => 'Teori peluang membantu manusia mengukur ketidakpastian secara rasional—mulai dari prakiraan cuaca, genetika, hingga keandalan sistem rekayasa.',
            'pertanyaan_pemantik' => [
                'Mengapa saat melempar dua dadu, jumlah mata dadu 7 jauh lebih sering muncul dibandingkan jumlah 2 atau 12?',
                'Apa perbedaan peluang terambil kartu As atau King dibanding kartu As atau kartu berwarna Merah?',
            ],
            'stem' => [
                'S' => 'Peluang pewarisan sifat genetik (persilangan Mendel) &amp; prakiraan cuaca berbasis probabilitas.',
                'T' => 'Simulasi 1.000 lemparan dadu menggunakan fungsi <code>RANDBETWEEN</code> di Spreadsheet.',
                'E' => 'Menaksir tingkat keandalan (<em>reliability</em>) sistem rangkaian komponen paralel/seri.',
                'M' => '\(P(A\cup B)=P(A)+P(B)-P(A\cap B)\), saling lepas \(P(A\cap B)=0\), \(F_h = n \cdot P(A)\).',
            ],
            'pendahuluan' => 'Guru memantik kelas dengan permainan tebak jumlah dua dadu, mengajak siswa melihat mengapa angka 7 paling sering menang, lalu menyampaikan tujuan belajar.',
            'memahami' => 'Siswa menyusun tabel ruang sampel \(6\times 6\) dua dadu dan membedakan kejadian saling lepas (tanpa irisan) vs tidak saling lepas (memiliki irisan).',
            'mengaplikasi' => 'Kelompok melakukan simulasi 36 kali lempar dua dadu (manual/Spreadsheet) pada <strong>LKPD STEM</strong> dan membandingkannya dengan peluang teoretis.',
            'merefleksi' => 'Kelompok mendiskusikan mengapa semakin banyak percobaan, frekuensi relatif semakin mendekati peluang teoretis (Hukum Bilangan Besar).',
            'penutup' => 'Siswa menyimpulkan rumus peluang kejadian majemuk, mengerjakan <em>Exit Ticket</em>, dan refleksi.',
            'materi_html' => '<div class="pa-box"><strong>Rumus Peluang Kejadian Majemuk:</strong><br>&bull; Tidak saling lepas: \(P(A\cup B) = P(A) + P(B) - P(A\cap B)\)<br>&bull; Saling lepas (\(A\cap B = \emptyset\)): \(P(A\cup B) = P(A) + P(B)\)<br>&bull; Frekuensi Harapan: \(F_h(A) = n \times P(A)\)</div>',
            'contoh_html' => '<strong>Contoh:</strong> Pada pelemparan dua dadu, \(P(\text{jumlah }7) = \frac{6}{36}\), \(P(\text{jumlah }11) = \frac{2}{36}\) (saling lepas), maka \(P(7\text{ atau }11) = \frac{8}{36} = \frac{2}{9}\).',
            'lkpd_judul' => 'Simulasi Peluang Dua Dadu & Frekuensi Harapan',
            'lkpd_tujuan' => 'Membandingkan hasil eksperimen lempar dadu dengan perhitungan peluang teoretis kejadian majemuk.',
            'lkpd_konteks' => 'Sebuah permainan papan memberi bonus poin jika jumlah dua dadu yang dilempar adalah 7 atau 11.',
            'lkpd_tugas' => [
                'Lakukan simulasi 36 lemparan dua dadu (langsung atau Spreadsheet) dan catat berapa kali jumlah 7 atau 11 muncul.',
                'Hitung peluang teoretis \(P(\text{jumlah }7 \text{ atau } 11)\) dan frekuensi harapannya untuk 36 lemparan.',
                'Bandingkan hasil eksperimen dengan teori, lalu jelaskan kesimpulan kelompokmu!',
            ],
            'formatif_html' => '<ol style="margin:4px 0 0 18px"><li>Dari 52 kartu remi, hitung peluang terambil kartu As atau King! <em>(Kunci: \(\frac{8}{52} = \frac{2}{13}\))</em></li></ol>',
            'glosarium' => [
                'Saling Lepas' => 'Dua kejadian yang tidak mungkin terjadi bersamaan (\(A\cap B = \emptyset\)).',
                'Frekuensi Harapan' => 'Banyaknya kemunculan yang diharapkan dari suatu kejadian dalam \(n\) percobaan.',
            ],
        ]),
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
