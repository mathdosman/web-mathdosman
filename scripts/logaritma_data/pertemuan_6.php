<?php
$meetings[6] = [
    'code' => 'logaritma-p6-pertidaksamaan-aplikasi',
    'name' => 'Logaritma (Pertemuan 6) - Pertidaksamaan, Grafik & Aplikasi',
    'slug' => 'logaritma-p6-pertidaksamaan-aplikasi',
    'title' => 'Pertemuan 6: Pertidaksamaan Logaritma, Grafik Fungsi & Aplikasi Nyata',
    'reading_time' => 11,
    'excerpt' => 'Menyelesaikan pertidaksamaan logaritma dengan irisan syarat numerus, memahami sifat grafik fungsi logaritma, serta aplikasi pH kimia dan skala intensitas.',
    'question_ids' => [],
    'new_questions' => [
        [
            'pertanyaan' => 'Himpunan penyelesaian pertidaksamaan \(^2\log (x - 3) \lt 3\) adalah . . .',
            'pilihan_1' => '\(\{x \mid x \lt 11\}\)',
            'pilihan_2' => '\(\{x \mid 3 \lt x \lt 11\}\)',
            'pilihan_3' => '\(\{x \mid x \gt 3\}\)',
            'pilihan_4' => '\(\{x \mid 0 \lt x \lt 11\}\)',
            'pilihan_5' => '\(\{x \mid 3 \lt x \lt 8\}\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 6.2]</strong> Basis \(2 > 1\) (tanda tetap) dan syarat numerus \(x - 3 > 0\):</p>\[ \begin{aligned} x - 3 &\lt 2^3 \\\\ x &\lt 11 \\\\ \text{Syarat numerus: } x - 3 &\gt 0 \implies x \gt 3 \end{aligned} \]<p>Irisan keduanya adalah \(3 \lt x \lt 11\).</p>',
        ],
        [
            'pertanyaan' => 'Himpunan penyelesaian pertidaksamaan \(^{\frac{1}{2}}\log (x + 1) \ge -2\) adalah . . .',
            'pilihan_1' => '\(\{x \mid x \ge 3\}\)',
            'pilihan_2' => '\(\{x \mid -1 \lt x \le 3\}\)',
            'pilihan_3' => '\(\{x \mid x \le 3\}\)',
            'pilihan_4' => '\(\{x \mid -1 \lt x \le 4\}\)',
            'pilihan_5' => '\(\{x \mid x \gt -1\}\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 6.3]</strong> Karena basis \(\frac{1}{2}\) berada di antara \(0\) dan \(1\), tanda pertidaksamaan <strong>berbalik</strong>:</p>\[ \begin{aligned} x + 1 &\le \left(\frac{1}{2}\right)^{-2} \\\\ x + 1 &\le 4 \\\\ x &\le 3 \\\\ \text{Syarat numerus: } x + 1 &\gt 0 \implies x \gt -1 \end{aligned} \]<p>Irisannya adalah \(-1 \lt x \le 3\).</p>',
        ],
        [
            'pertanyaan' => 'Nilai \(x\) yang memenuhi pertidaksamaan \(^3\log (2x - 4) \gt ^3\log (x + 1)\) adalah . . .',
            'pilihan_1' => '\(x \gt 2\)',
            'pilihan_2' => '\(x \gt 3\)',
            'pilihan_3' => '\(x \gt 5\)',
            'pilihan_4' => '\(2 \lt x \lt 5\)',
            'pilihan_5' => '\(x \lt 5\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 6.2]</strong> Basis \(3 > 1\) (tanda tetap):</p>\[ \begin{aligned} 2x - 4 &\gt x + 1 \\\\ x &\gt 5 \end{aligned} \]<p>Syarat numerus: \(x > 2\) dan \(x > -1\). Irisan semua syarat adalah \(x > 5\).</p>',
        ],
        [
            'pertanyaan' => 'Nilai \(x\) yang memenuhi \(^{\frac{1}{3}}\log (3x - 6) \lt ^{\frac{1}{3}}\log (x + 2)\) adalah . . .',
            'pilihan_1' => '\(x \gt 4\)',
            'pilihan_2' => '\(2 \lt x \lt 4\)',
            'pilihan_3' => '\(x \lt 4\)',
            'pilihan_4' => '\(-2 \lt x \lt 4\)',
            'pilihan_5' => '\(x \gt 2\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 6.3]</strong> Basis \(\frac{1}{3} \in (0, 1)\), tanda berbalik menjadi \(\gt\):</p>\[ \begin{aligned} 3x - 6 &\gt x + 2 \\\\ 2x &\gt 8 \\\\ x &\gt 4 \end{aligned} \]<p>Syarat numerus: \(3x - 6 > 0 \implies x > 2\). Irisannya adalah \(x > 4\).</p>',
        ],
        [
            'pertanyaan' => 'Titik potong grafik fungsi \(f(x) = ^2\log (x + 3) - 1\) dengan sumbu-\(X\) adalah . . .',
            'pilihan_1' => '\((-1, 0)\)',
            'pilihan_2' => '\((0, 0)\)',
            'pilihan_3' => '\((1, 0)\)',
            'pilihan_4' => '\((2, 0)\)',
            'pilihan_5' => '\((5, 0)\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 6.1]</strong> Titik potong sumbu-\(X\) terjadi saat \(f(x) = 0\):</p>\[ \begin{aligned} ^2\log (x + 3) - 1 &= 0 \\\\ ^2\log (x + 3) &= 1 \\\\ x + 3 &= 2^1 \\\\ x &= -1 \end{aligned} \]<p>Jadi titik potongnya adalah \((-1, 0)\).</p>',
        ],
        [
            'pertanyaan' => 'Asimtot tegak dari grafik fungsi \(f(x) = ^3\log (2x - 8)\) adalah garis . . .',
            'pilihan_1' => '\(x = 0\)',
            'pilihan_2' => '\(x = 2\)',
            'pilihan_3' => '\(x = 4\)',
            'pilihan_4' => '\(x = 8\)',
            'pilihan_5' => '\(y = 4\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 6.1]</strong> Asimtot tegak terjadi saat numerus bernilai \(0\):</p>\[ \begin{aligned} 2x - 8 &= 0 \\\\ x &= 4 \end{aligned} \]<p>Jadi asimtot tegaknya adalah garis \(x = 4\).</p>',
        ],
        [
            'pertanyaan' => 'Daerah asal (domain) alami dari fungsi \(f(x) = \log (x^2 - 9)\) adalah . . .',
            'pilihan_1' => '\(\{x \mid x \gt 3\}\)',
            'pilihan_2' => '\(\{x \mid -3 \lt x \lt 3\}\)',
            'pilihan_3' => '\(\{x \mid x \lt -3 \text{ atau } x \gt 3\}\)',
            'pilihan_4' => '\(\{x \mid x \ge 3\}\)',
            'pilihan_5' => '\(\{x \mid x \neq \pm 3\}\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 6.1]</strong> Syarat numerus positif:</p>\[ \begin{aligned} x^2 - 9 &\gt 0 \\\\ (x - 3)(x + 3) &\gt 0 \end{aligned} \]<p>Dengan garis bilangan diperoleh \(x \lt -3\) atau \(x \gt 3\).</p>',
        ],
        [
            'pertanyaan' => 'Nilai \(x\) yang memenuhi pertidaksamaan \(\log (x^2 - 3x) \le \log 10\) adalah . . .',
            'pilihan_1' => '\(-2 \le x \le 5\)',
            'pilihan_2' => '\(-2 \le x \lt 0 \text{ atau } 3 \lt x \le 5\)',
            'pilihan_3' => '\(0 \lt x \lt 3\)',
            'pilihan_4' => '\(3 \lt x \le 5\)',
            'pilihan_5' => '\(-2 \le x \lt 0\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 6.2]</strong> Basis \(10 > 1\) (tanda tetap):</p>\[ \begin{aligned} x^2 - 3x &\le 10 \\\\ x^2 - 3x - 10 &\le 0 \\\\ (x - 5)(x + 2) &\le 0 \implies -2 \le x \le 5 \end{aligned} \]<p>Syarat numerus: \(x(x - 3) > 0 \implies x \lt 0\) atau \(x > 3\). Irisannya: \(-2 \le x \lt 0\) atau \(3 \lt x \le 5\).</p>',
        ],
        [
            'pertanyaan' => 'Dalam kimia, tingkat keasaman dinyatakan oleh \(\text{pH} = -\log [\text{H}^+]\). Jika suatu larutan memiliki \([\text{H}^+] = 10^{-4}\text{ M}\), maka pH larutan tersebut adalah . . .',
            'pilihan_1' => '\(2\)',
            'pilihan_2' => '\(3\)',
            'pilihan_3' => '\(4\)',
            'pilihan_4' => '\(10\)',
            'pilihan_5' => '\(14\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 6.4]</strong> Substitusikan \([\text{H}^+] = 10^{-4}\):</p>\[ \begin{aligned} \text{pH} &= -\log (10^{-4}) \\\\ &= -(-4) \cdot \log 10 \\\\ &= 4 \end{aligned} \]<p>Jadi pH larutan adalah \(4\).</p>',
        ],
        [
            'pertanyaan' => 'Taraf intensitas bunyi dirumuskan \(TI = 10 \log \left(\dfrac{I}{I_0}\right)\) dalam desibel (dB). Jika \(I = 10^6 I_0\), maka taraf intensitas bunyi tersebut adalah . . .',
            'pilihan_1' => '\(6\text{ dB}\)',
            'pilihan_2' => '\(16\text{ dB}\)',
            'pilihan_3' => '\(60\text{ dB}\)',
            'pilihan_4' => '\(100\text{ dB}\)',
            'pilihan_5' => '\(600\text{ dB}\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 6.4]</strong> Substitusi \(I = 10^6 I_0\):</p>\[ \begin{aligned} TI &= 10 \log \left(\frac{10^6 I_0}{I_0}\right) \\\\ &= 10 \log (10^6) \\\\ &= 10 \cdot 6 \\\\ &= 60\text{ dB} \end{aligned} \]<p>Jadi taraf intensitasnya adalah \(60\text{ dB}\).</p>',
        ],
        [
            'pertanyaan' => 'Pertidaksamaan \(^2\log (x - 1) + ^2\log (x - 2) \le 1\) dipenuhi oleh . . .',
            'pilihan_1' => '\(0 \le x \le 3\)',
            'pilihan_2' => '\(2 \lt x \le 3\)',
            'pilihan_3' => '\(1 \lt x \le 3\)',
            'pilihan_4' => '\(x \le 3\)',
            'pilihan_5' => '\(x \gt 2\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 6.2]</strong> Gabungkan logaritma di ruas kiri:</p>\[ \begin{aligned} ^2\log ((x - 1)(x - 2)) &\le ^2\log 2 \\\\ x^2 - 3x + 2 &\le 2 \\\\ x(x - 3) &\le 0 \implies 0 \le x \le 3 \end{aligned} \]<p>Syarat numerus: \(x - 1 > 0\) dan \(x - 2 > 0 \implies x > 2\). Irisannya adalah \(2 \lt x \le 3\).</p>',
        ],
        [
            'pertanyaan' => 'Grafik fungsi \(f(x) = ^{\frac{1}{3}}\log x\) memiliki sifat berikut, <strong>kecuali</strong> . . .',
            'pilihan_1' => 'Memotong sumbu-\(X\) di titik \((1, 0)\)',
            'pilihan_2' => 'Selalu monoton turun untuk \(x > 0\)',
            'pilihan_3' => 'Memiliki asimtot tegak sumbu-\(Y\) (\(x = 0\))',
            'pilihan_4' => 'Terdefinisi untuk semua bilangan real \(x \gt 0\)',
            'pilihan_5' => 'Memotong sumbu-\(Y\) di titik \((0, 1)\)',
            'jawaban_benar' => 5,
            'penyelesaian' => '<p><strong>[TP 6.1]</strong> Fungsi logaritma memiliki domain \(x > 0\), sehingga <strong>tidak pernah memotong sumbu-\(Y\)</strong> (\(x = 0\) adalah asimtot tegaknya). Pernyataan yang salah adalah opsi E.</p>',
        ],
        [
            'pertanyaan' => 'Jika modal sebesar \(M_0\) ditabung dengan bunga majemuk \(10\%\) per tahun, dalam berapa tahun modal menjadi \(2\) kali lipat? (Diketahui \(\log 2 \approx 0{,}301\) dan \(\log 1{,}1 \approx 0{,}041\))',
            'pilihan_1' => 'Sekitar \(5{,}3\) tahun',
            'pilihan_2' => 'Sekitar \(6{,}5\) tahun',
            'pilihan_3' => 'Sekitar \(7{,}3\) tahun',
            'pilihan_4' => 'Sekitar \(8{,}2\) tahun',
            'pilihan_5' => 'Sekitar \(10\) tahun',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 6.4]</strong> Gunakan persamaan \(2M_0 = M_0 (1{,}1)^t\):</p>\[ \begin{aligned} (1{,}1)^t &= 2 \\\\ t \log 1{,}1 &= \log 2 \\\\ t &= \frac{0{,}301}{0{,}041} \\\\ t &\approx 7{,}34\text{ tahun} \end{aligned} \]<p>Jadi modal berlipat ganda dalam sekitar \(7{,}3\) tahun.</p>',
        ],
        [
            'pertanyaan' => 'Himpunan penyelesaian dari \(^2\log^2 x - 3 \cdot ^2\log x + 2 \lt 0\) adalah . . .',
            'pilihan_1' => '\(1 \lt x \lt 2\)',
            'pilihan_2' => '\(2 \lt x \lt 4\)',
            'pilihan_3' => '\(4 \lt x \lt 8\)',
            'pilihan_4' => '\(x \lt 2 \text{ atau } x \gt 4\)',
            'pilihan_5' => '\(0 \lt x \lt 4\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 6.2]</strong> Misalkan \(y = ^2\log x\):</p>\[ \begin{aligned} y^2 - 3y + 2 &\lt 0 \\\\ (y - 1)(y - 2) &\lt 0 \\\\ 1 \lt ^2\log x &\lt 2 \\\\ 2^1 \lt x &\lt 2^2 \\\\ 2 \lt x &\lt 4 \end{aligned} \]<p>Jadi himpunan penyelesaiannya \(2 \lt x \lt 4\).</p>',
        ],
        [
            'pertanyaan' => 'Jika \(f(x) = ^5\log (2x + 1)\), nilai \(x\) agar \(f(x) \ge 2\) adalah . . .',
            'pilihan_1' => '\(x \ge 10\)',
            'pilihan_2' => '\(x \ge 12\)',
            'pilihan_3' => '\(x \ge 24\)',
            'pilihan_4' => '\(x \ge \dfrac{9}{2}\)',
            'pilihan_5' => '\(-\dfrac{1}{2} \lt x \le 12\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 6.2]</strong> Basis \(5 > 1\) (tanda tetap):</p>\[ \begin{aligned} ^5\log (2x + 1) &\ge 2 \\\\ 2x + 1 &\ge 5^2 \\\\ 2x &\ge 24 \\\\ x &\ge 12 \end{aligned} \]<p>Syarat numerus \(x \gt -\frac{1}{2}\) otomatis terpenuhi untuk \(x \ge 12\).</p>',
        ],
    ],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Aljabar &amp; Fungsi</span>
    <span class="badge bg-info text-dark me-1">Kelas X SMA/SMK</span>
    <span class="badge bg-success">Pertemuan 6 dari 7</span>
  </div>
  <h2 class="fw-bold mb-2">Pertidaksamaan Logaritma, Grafik Fungsi &amp; Aplikasi Nyata</h2>
  <p class="mb-0 text-secondary">Menguasai sifat grafik fungsi logaritma, aturan arah tanda pertidaksamaan logaritma beserta irisan syarat numerus, serta penerapan di kimia dan fisika.</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 6
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 6.1]</strong> Menentukan domain, asimtot tegak, titik potong sumbu-\(X\), dan kemonotonan grafik fungsi logaritma.</li>
    <li class="mb-1"><strong>[TP 6.2]</strong> Menyelesaikan pertidaksamaan logaritma untuk basis \(a > 1\) dengan mengiriskan syarat numerus.</li>
    <li class="mb-1"><strong>[TP 6.3]</strong> Menyelesaikan pertidaksamaan logaritma untuk basis \(0 \lt a \lt 1\) (membalik tanda pertidaksamaan).</li>
    <li class="mb-0"><strong>[TP 6.4]</strong> Memodelkan masalah nyata (pH larutan, taraf intensitas bunyi, dan waktu bunga majemuk) menggunakan logaritma.</li>
  </ol>
</div>

<h2>1. Pertidaksamaan Logaritma</h2>
<div class="math-formula-spotlight text-start">
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">1. Basis \(a > 1\) (Tanda Pertidaksamaan Tetap)</div>
    \[ {}^a\log f(x) > {}^a\log g(x) \iff f(x) > g(x) \]
  </div>
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">2. Basis \(0 \lt a \lt 1\) (Tanda Pertidaksamaan Berbalik)</div>
    \[ {}^a\log f(x) > {}^a\log g(x) \iff f(x) \lt g(x) \]
  </div>
  <div>
    <div class="fw-bold text-primary mb-1">3. Wajib Diiriskan dengan Syarat Numerus</div>
    \[ f(x) > 0 \quad \text{dan} \quad g(x) > 0 \]
  </div>
</div>

<h2>2. Contoh Soal Terbimbing</h2>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 1 &mdash; Pertidaksamaan Basis Pecahan [TP 6.3]</div>
  <p class="mb-2">Tentukan himpunan penyelesaian dari \({}^{\frac{1}{2}}\log (x + 1) \ge -2\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong> Karena basis \(\frac{1}{2} \in (0, 1)\), tanda \(\ge\) berbalik menjadi \(\le\).</p>
  \[
  \begin{aligned}
  x + 1 &\le \left(\frac{1}{2}\right)^{-2} \\
  x + 1 &\le 4 \\
  x &\le 3
  \end{aligned}
  \]
  <p class="mb-1">Irisan dengan syarat numerus \(x + 1 > 0 \implies x > -1\):</p>
  <div class="math-final-answer">Jadi, himpunan penyelesaiannya adalah \(-1 \lt x \le 3\).</div>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Uji kemampuanmu pada <strong>15 Soal Latihan Pertemuan 6</strong> di bawah ini!
</div>
HTML
];
