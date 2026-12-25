<?php
$meetings[5] = [
    'code' => 'logaritma-p5-persamaan-kuadrat-basis',
    'name' => 'Logaritma (Pertemuan 5) - Persamaan Kuadrat & Basis Variabel',
    'slug' => 'logaritma-p5-persamaan-kuadrat-basis',
    'title' => 'Pertemuan 5: Persamaan Kuadrat Logaritma & Basis Berbentuk Fungsi',
    'reading_time' => 11,
    'excerpt' => 'Menyelesaikan persamaan logaritma berbentuk kuadrat dengan pemisalan serta persamaan dengan basis variabel h(x) lengkap dengan syarat basis > 0 dan != 1.',
    'question_ids' => [399, 409, 410, 411],
    'new_questions' => [
        [
            'pertanyaan' => 'Himpunan penyelesaian persamaan \(^2\log^2 x - 5 \cdot ^2\log x + 6 = 0\) adalah . . .',
            'pilihan_1' => '\(\{2, 3\}\)',
            'pilihan_2' => '\(\{4, 8\}\)',
            'pilihan_3' => '\(\{4, 6\}\)',
            'pilihan_4' => '\(\{8, 16\}\)',
            'pilihan_5' => '\(\{2, 8\}\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 5.1]</strong> Misalkan \(y = ^2\log x\):</p>\[ \begin{aligned} y^2 - 5y + 6 &= 0 \\\\ (y - 2)(y - 3) &= 0 \\\\ y = 2 \quad &\text{atau} \quad y = 3 \end{aligned} \]<p>Kembalikan ke \(x = 2^y\): \(x = 2^2 = 4\) atau \(x = 2^3 = 8\).</p>',
        ],
        [
            'pertanyaan' => 'Jika \(x_1\) dan \(x_2\) adalah akar-akar persamaan \(\log^2 x - 3\log x + 2 = 0\), maka nilai \(x_1 \cdot x_2\) adalah . . .',
            'pilihan_1' => '\(10\)',
            'pilihan_2' => '\(100\)',
            'pilihan_3' => '\(1.000\)',
            'pilihan_4' => '\(2\)',
            'pilihan_5' => '\(3\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 5.2]</strong> Misalkan \(y = \log x\), maka \(y_1 + y_2 = 3\):</p>\[ \begin{aligned} \log x_1 + \log x_2 &= 3 \\\\ \log (x_1 \cdot x_2) &= 3 \\\\ x_1 \cdot x_2 &= 10^3 = 1.000 \end{aligned} \]<p>Jadi nilai \(x_1 \cdot x_2 = 1.000\).</p>',
        ],
        [
            'pertanyaan' => 'Nilai \(x\) yang memenuhi persamaan \(^x\log (2x + 3) = 2\) adalah . . .',
            'pilihan_1' => '\(-1\)',
            'pilihan_2' => '\(2\)',
            'pilihan_3' => '\(3\)',
            'pilihan_4' => '\(4\)',
            'pilihan_5' => '\(\{-1, 3\}\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 5.3]</strong> Ubah ke bentuk pangkat dengan syarat basis \(x > 0, x \neq 1\):</p>\[ \begin{aligned} x^2 &= 2x + 3 \\\\ x^2 - 2x - 3 &= 0 \\\\ (x - 3)(x + 1) &= 0 \end{aligned} \]<p>Karena syarat basis \(x > 0\), maka \(x = -1\) ditolak dan yang memenuhi adalah \(x = 3\).</p>',
        ],
        [
            'pertanyaan' => 'Penyelesaian persamaan \(^3\log^2 x + ^3\log x - 2 = 0\) adalah . . .',
            'pilihan_1' => '\(\left\{\dfrac{1}{9}, 3\right\}\)',
            'pilihan_2' => '\(\left\{\dfrac{1}{3}, 9\right\}\)',
            'pilihan_3' => '\(\{-2, 1\}\)',
            'pilihan_4' => '\(\left\{\dfrac{1}{9}, 9\right\}\)',
            'pilihan_5' => '\(\{1, 3\}\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 5.1]</strong> Misalkan \(y = ^3\log x\):</p>\[ \begin{aligned} y^2 + y - 2 &= 0 \\\\ (y + 2)(y - 1) &= 0 \\\\ y = -2 \quad &\text{atau} \quad y = 1 \end{aligned} \]<p>Kembalikan: \(x = 3^{-2} = \frac{1}{9}\) dan \(x = 3^1 = 3\).</p>',
        ],
        [
            'pertanyaan' => 'Nilai \(x\) yang memenuhi persamaan \(^{(x-1)}\log (x + 5) = 2\) adalah . . .',
            'pilihan_1' => '\(-1\)',
            'pilihan_2' => '\(2\)',
            'pilihan_3' => '\(3\)',
            'pilihan_4' => '\(4\)',
            'pilihan_5' => '\(5\)',
            'jawaban_benar' => 4,
            'penyelesaian' => '<p><strong>[TP 5.3]</strong> Ubah ke bentuk eksponen:</p>\[ \begin{aligned} (x - 1)^2 &= x + 5 \\\\ x^2 - 2x + 1 &= x + 5 \\\\ x^2 - 3x - 4 &= 0 \\\\ (x - 4)(x + 1) &= 0 \end{aligned} \]<p>Syarat basis: \(x - 1 > 0 \implies x > 1\) dan \(x - 1 \neq 1 \implies x \neq 2\). Jadi hanya \(x = 4\) yang memenuhi.</p>',
        ],
        [
            'pertanyaan' => 'Jika \(x_1\) dan \(x_2\) akar-akar persamaan \(^2\log^2 x - 4 \cdot ^2\log x + 3 = 0\), maka nilai \(x_1 + x_2\) adalah . . .',
            'pilihan_1' => '\(4\)',
            'pilihan_2' => '\(6\)',
            'pilihan_3' => '\(8\)',
            'pilihan_4' => '\(10\)',
            'pilihan_5' => '\(12\)',
            'jawaban_benar' => 4,
            'penyelesaian' => '<p><strong>[TP 5.1]</strong> Misalkan \(y = ^2\log x\):</p>\[ \begin{aligned} y^2 - 4y + 3 &= 0 \\\\ (y - 1)(y - 3) &= 0 \\\\ y = 1 \implies x_1 &= 2^1 = 2 \\\\ y = 3 \implies x_2 &= 2^3 = 8 \end{aligned} \]<p>Maka \(x_1 + x_2 = 2 + 8 = 10\).</p>',
        ],
        [
            'pertanyaan' => 'Nilai \(x\) yang memenuhi persamaan \(^2\log x + 2 \cdot ^x\log 2 = 3\) adalah . . .',
            'pilihan_1' => '\(1\) dan \(2\)',
            'pilihan_2' => '\(2\) dan \(4\)',
            'pilihan_3' => '\(2\) dan \(8\)',
            'pilihan_4' => '\(4\) dan \(8\)',
            'pilihan_5' => '\(1\) dan \(4\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 5.1]</strong> Misalkan \(y = ^2\log x\), maka \(^x\log 2 = \frac{1}{y}\):</p>\[ \begin{aligned} y + \frac{2}{y} &= 3 \\\\ y^2 - 3y + 2 &= 0 \\\\ (y - 1)(y - 2) &= 0 \end{aligned} \]<p>Diperoleh \(y = 1 \implies x = 2\) dan \(y = 2 \implies x = 4\) (keduanya memenuhi syarat basis \(x > 0, x \neq 1\)).</p>',
        ],
        [
            'pertanyaan' => 'Himpunan penyelesaian dari \(^{(2x-1)}\log (x + 2) = ^{(2x-1)}\log (3x - 4)\) adalah . . .',
            'pilihan_1' => '\(\{2\}\)',
            'pilihan_2' => '\(\{3\}\)',
            'pilihan_3' => '\(\{1, 3\}\)',
            'pilihan_4' => '\(\{2, 3\}\)',
            'pilihan_5' => '\(\emptyset\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 5.3]</strong> Samakan numerus:</p>\[ \begin{aligned} x + 2 &= 3x - 4 \\\\ 2x &= 6 \\\\ x &= 3 \end{aligned} \]<p>Uji syarat basis: \(2(3) - 1 = 5 > 0\) dan \(\neq 1\). Uji numerus: \(3 + 2 = 5 > 0\). Jadi \(x = 3\) memenuhi.</p>',
        ],
        [
            'pertanyaan' => 'Jika \(^5\log^2 x - ^5\log x^2 - 3 = 0\), maka hasil kali akar-akarnya adalah . . .',
            'pilihan_1' => '\(5\)',
            'pilihan_2' => '\(10\)',
            'pilihan_3' => '\(25\)',
            'pilihan_4' => '\(125\)',
            'pilihan_5' => '\(\dfrac{1}{25}\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 5.2]</strong> Ubah \(^5\log x^2 = 2 \cdot ^5\log x\), misalkan \(y = ^5\log x\):</p>\[ \begin{aligned} y^2 - 2y - 3 &= 0 \\\\ y_1 + y_2 &= 2 \\\\ ^5\log x_1 + ^5\log x_2 &= 2 \\\\ ^5\log (x_1 \cdot x_2) &= 2 \\\\ x_1 \cdot x_2 &= 5^2 = 25 \end{aligned} \]<p>Jadi hasil kalinya adalah \(25\).</p>',
        ],
        [
            'pertanyaan' => 'Nilai \(x\) yang memenuhi \(^3\log x - 4 \cdot ^x\log 3 + 3 = 0\) untuk \(x > 1\) adalah . . .',
            'pilihan_1' => '\(3\)',
            'pilihan_2' => '\(9\)',
            'pilihan_3' => '\(27\)',
            'pilihan_4' => '\(81\)',
            'pilihan_5' => '\(\dfrac{1}{81}\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 5.1]</strong> Misalkan \(y = ^3\log x\):</p>\[ \begin{aligned} y - \frac{4}{y} + 3 &= 0 \\\\ y^2 + 3y - 4 &= 0 \\\\ (y + 4)(y - 1) &= 0 \end{aligned} \]<p>Untuk \(y = -4 \implies x = \frac{1}{81}\) (ditolak karena syarat \(x > 1\)). Untuk \(y = 1 \implies x = 3^1 = 3\).</p>',
        ],
        [
            'pertanyaan' => 'Diketahui \(^2\log x + ^4\log x = 6\). Nilai \(x\) yang memenuhi adalah . . .',
            'pilihan_1' => '\(4\)',
            'pilihan_2' => '\(8\)',
            'pilihan_3' => '\(16\)',
            'pilihan_4' => '\(32\)',
            'pilihan_5' => '\(64\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 5.1]</strong> Ubah \(^4\log x = \frac{1}{2} \cdot ^2\log x\):</p>\[ \begin{aligned} ^2\log x + \frac{1}{2} \cdot ^2\log x &= 6 \\\\ \frac{3}{2} \cdot ^2\log x &= 6 \\\\ ^2\log x &= 4 \\\\ x &= 2^4 = 16 \end{aligned} \]<p>Jadi nilai \(x = 16\).</p>',
        ],
    ],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Aljabar &amp; Fungsi</span>
    <span class="badge bg-info text-dark me-1">Kelas X SMA/SMK</span>
    <span class="badge bg-success">Pertemuan 5 dari 7</span>
  </div>
  <h2 class="fw-bold mb-2">Persamaan Kuadrat Logaritma &amp; Basis Berbentuk Fungsi</h2>
  <p class="mb-0 text-secondary">Teknik pemisalan untuk persamaan kuadrat logaritma, trik cepat hasil kali akar \(x_1 \cdot x_2\), serta syarat wajib saat basis memuat variabel \(x\).</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 5
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 5.1]</strong> Menyelesaikan persamaan kuadrat logaritma menggunakan pemisalan \(y = {}^a\log x\).</li>
    <li class="mb-1"><strong>[TP 5.2]</strong> Menentukan hasil kali akar-akar persamaan kuadrat logaritma menggunakan rumus Vieta \(y_1 + y_2 = -\dfrac{b}{a}\).</li>
    <li class="mb-0"><strong>[TP 5.3]</strong> Menyelesaikan persamaan logaritma berbasis fungsi \({}^{h(x)}\log f(x) = {}^{h(x)}\log g(x)\) dengan menguji syarat \(h(x) > 0\) dan \(h(x) \neq 1\).</li>
  </ol>
</div>

<h2>1. Persamaan Logaritma Berbentuk Kuadrat</h2>
<p>Berbeda dengan eksponen yang nilai pemisalannya wajib positif, pada pemisalan logaritma \(y = {}^a\log x\), nilai \(y\) <strong>boleh negatif maupun nol</strong> (karena \(x = a^y\) tetap selalu positif).</p>

<div class="math-formula-spotlight text-start">
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">1. Pemisalan Kuadrat</div>
    \[ A({}^a\log x)^2 + B({}^a\log x) + C = 0 \implies Ay^2 + By + C = 0 \]
  </div>
  <div>
    <div class="fw-bold text-primary mb-1">2. Trik Cepat Hasil Kali Akar</div>
    \[ y_1 + y_2 = -\frac{B}{A} \implies {}^a\log (x_1 \cdot x_2) = -\frac{B}{A} \implies x_1 \cdot x_2 = a^{-\frac{B}{A}} \]
  </div>
</div>

<h2>2. Contoh Soal Terbimbing</h2>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 1 &mdash; Persamaan Basis Variabel [TP 5.3]</div>
  <p class="mb-2">Tentukan nilai \(x\) yang memenuhi \({}^x\log (2x + 3) = 2\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong></p>
  \[
  \begin{aligned}
  x^2 &= 2x + 3 \\
  x^2 - 2x - 3 &= 0 \\
  (x - 3)(x + 1) &= 0 \\
  x = 3 \quad &\text{atau} \quad x = -1
  \end{aligned}
  \]
  <p class="mb-1">Uji syarat basis (\(x > 0, x \neq 1\)): \(x = -1\) ditolak karena negatif, sedangkan \(x = 3\) memenuhi.</p>
  <div class="math-final-answer">Jadi, nilai \(x = 3\).</div>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Uji pemahamanmu pada <strong>15 Soal Latihan Pertemuan 5</strong> di bawah ini!
</div>
HTML
];
