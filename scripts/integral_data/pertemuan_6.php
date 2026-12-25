<?php
$meetings[6] = [
    'code' => 'integral-p6-volume-benda-putar',
    'name' => 'Integral (Pertemuan 6) - Aplikasi Volume Benda Putar',
    'slug' => 'integral-p6-volume-benda-putar',
    'title' => 'Pertemuan 6: Aplikasi Integral — Volume Benda Putar',
    'reading_time' => 11,
    'excerpt' => 'Menghitung volume benda putar yang diputar mengelilingi sumbu-X, sumbu-Y, dan volume benda putar antara dua kurva.',
    'question_ids' => [],
    'new_questions' => [
        [
            'pertanyaan' => 'Volume benda putar yang terjadi jika daerah yang dibatasi oleh garis \(y = 2x\), sumbu-\(X\), dan garis \(x = 3\) diputar mengelilingi sumbu-\(X\) sejauh \(360^\circ\) adalah . . . satuan volume.',
            'pilihan_1' => '\(18\pi\)',
            'pilihan_2' => '\(27\pi\)',
            'pilihan_3' => '\(36\pi\)',
            'pilihan_4' => '\(54\pi\)',
            'pilihan_5' => '\(108\pi\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 6.1]</strong> Gunakan \(V = \pi \int_0^3 y^2\,dx\):</p>\[ \begin{aligned} V &= \pi \int_0^3 (2x)^2\,dx \\\\ &= \pi \int_0^3 4x^2\,dx \\\\ &= \pi \left[\frac{4}{3}x^3\right]_0^3 \\\\ &= 36\pi \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Volume benda putar dari daerah yang dibatasi oleh \(y = \sqrt{x}\), sumbu-\(X\), dan \(x = 4\) diputar mengelilingi sumbu-\(X\) sejauh \(360^\circ\) adalah . . . satuan volume.',
            'pilihan_1' => '\(4\pi\)',
            'pilihan_2' => '\(6\pi\)',
            'pilihan_3' => '\(8\pi\)',
            'pilihan_4' => '\(12\pi\)',
            'pilihan_5' => '\(16\pi\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 6.1]</strong> Hitung \(V = \pi \int_0^4 (\sqrt{x})^2\,dx\):</p>\[ \begin{aligned} V &= \pi \int_0^4 x\,dx \\\\ &= \pi \left[\frac{1}{2}x^2\right]_0^4 \\\\ &= 8\pi \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Volume benda putar yang dibentuk oleh kurva \(y = x^2\), sumbu-\(X\), \(x = 0\), dan \(x = 2\) jika diputar mengelilingi sumbu-\(X\) sejauh \(360^\circ\) adalah . . . satuan volume.',
            'pilihan_1' => '\(\dfrac{16}{5}\pi\)',
            'pilihan_2' => '\(\dfrac{32}{5}\pi\)',
            'pilihan_3' => '\(\dfrac{64}{5}\pi\)',
            'pilihan_4' => '\(8\pi\)',
            'pilihan_5' => '\(16\pi\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 6.1]</strong> Hitung \(V = \pi \int_0^2 x^4\,dx\):</p>\[ \begin{aligned} V &= \pi \left[\frac{1}{5}x^5\right]_0^2 \\\\ &= \frac{32}{5}\pi \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Daerah yang dibatasi oleh kurva \(y = x^2\) dan \(y = 4\) di kuadran I diputar mengelilingi sumbu-\(Y\) sejauh \(360^\circ\). Volume benda putar yang terjadi adalah . . . satuan volume.',
            'pilihan_1' => '\(4\pi\)',
            'pilihan_2' => '\(8\pi\)',
            'pilihan_3' => '\(12\pi\)',
            'pilihan_4' => '\(16\pi\)',
            'pilihan_5' => '\(32\pi\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 6.2]</strong> Putar sumbu-\(Y\): nyatakan \(x^2 = y\) dengan batas \(y = 0\) hingga \(y = 4\):</p>\[ \begin{aligned} V &= \pi \int_0^4 x^2\,dy \\\\ &= \pi \int_0^4 y\,dy \\\\ &= \pi \left[\frac{1}{2}y^2\right]_0^4 = 8\pi \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Volume benda putar yang terjadi jika daerah yang dibatasi oleh \(y = x^2\) dan \(y = x\) diputar mengelilingi sumbu-\(X\) sejauh \(360^\circ\) adalah . . . satuan volume.',
            'pilihan_1' => '\(\dfrac{2}{15}\pi\)',
            'pilihan_2' => '\(\dfrac{4}{15}\pi\)',
            'pilihan_3' => '\(\dfrac{1}{3}\pi\)',
            'pilihan_4' => '\(\dfrac{1}{5}\pi\)',
            'pilihan_5' => '\(\dfrac{8}{15}\pi\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 6.3]</strong> Batas \(x = 0\) dan \(x = 1\), dengan \(y_{\text{atas}} = x\) dan \(y_{\text{bawah}} = x^2\):</p>\[ \begin{aligned} V &= \pi \int_0^1 \big(x^2 - (x^2)^2\big)\,dx \\\\ &= \pi \left[\frac{1}{3}x^3 - \frac{1}{5}x^5\right]_0^1 \\\\ &= \pi\left(\frac{1}{3} - \frac{1}{5}\right) = \frac{2}{15}\pi \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Volume benda putar dari daerah yang dibatasi oleh \(y = 3\), sumbu-\(X\), \(x = 0\), dan \(x = 5\) diputar mengelilingi sumbu-\(X\) adalah . . . satuan volume.',
            'pilihan_1' => '\(15\pi\)',
            'pilihan_2' => '\(25\pi\)',
            'pilihan_3' => '\(30\pi\)',
            'pilihan_4' => '\(45\pi\)',
            'pilihan_5' => '\(75\pi\)',
            'jawaban_benar' => 4,
            'penyelesaian' => '<p><strong>[TP 6.1]</strong> Membentuk tabung berjari-jari \(3\) dan tinggi \(5\):</p>\[ \begin{aligned} V &= \pi \int_0^5 3^2\,dx \\\\ &= \pi [9x]_0^5 = 45\pi \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Daerah yang dibatasi oleh kurva \(y = 2x\), sumbu-\(Y\), dan garis \(y = 4\) diputar mengelilingi sumbu-\(Y\) sejauh \(360^\circ\). Volume yang terbentuk adalah . . . satuan volume.',
            'pilihan_1' => '\(\dfrac{8}{3}\pi\)',
            'pilihan_2' => '\(\dfrac{16}{3}\pi\)',
            'pilihan_3' => '\(\dfrac{32}{3}\pi\)',
            'pilihan_4' => '\(8\pi\)',
            'pilihan_5' => '\(16\pi\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 6.2]</strong> \(x = \frac{y}{2}\):</p>\[ \begin{aligned} V &= \pi \int_0^4 \left(\frac{y}{2}\right)^2\,dy \\\\ &= \frac{\pi}{4} \left[\frac{1}{3}y^3\right]_0^4 \\\\ &= \frac{64}{12}\pi = \frac{16}{3}\pi \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Volume benda putar jika daerah yang dibatasi oleh kurva \(y = x + 1\), sumbu-\(X\), \(x = 0\), dan \(x = 2\) diputar mengelilingi sumbu-\(X\) adalah . . . satuan volume.',
            'pilihan_1' => '\(\dfrac{26}{3}\pi\)',
            'pilihan_2' => '\(\dfrac{28}{3}\pi\)',
            'pilihan_3' => '\(9\pi\)',
            'pilihan_4' => '\(10\pi\)',
            'pilihan_5' => '\(12\pi\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 6.1]</strong> Hitung \(\pi \int_0^2 (x + 1)^2\,dx\):</p>\[ \begin{aligned} V &= \pi \left[\frac{1}{3}(x + 1)^3\right]_0^2 \\\\ &= \frac{\pi}{3}(27 - 1) = \frac{26}{3}\pi \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Daerah yang dibatasi oleh \(y = \sqrt{4 - x^2}\) dan sumbu-\(X\) diputar mengelilingi sumbu-\(X\) sejauh \(360^\circ\). Volume benda putar yang terjadi adalah . . . satuan volume.',
            'pilihan_1' => '\(\dfrac{16}{3}\pi\)',
            'pilihan_2' => '\(\dfrac{32}{3}\pi\)',
            'pilihan_3' => '\(\dfrac{64}{3}\pi\)',
            'pilihan_4' => '\(8\pi\)',
            'pilihan_5' => '\(16\pi\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 6.1]</strong> Batas \(x = -2\) hingga \(x = 2\):</p>\[ \begin{aligned} V &= \pi \int_{-2}^2 (4 - x^2)\,dx \\\\ &= 2\pi \left[4x - \frac{1}{3}x^3\right]_0^2 \\\\ &= 2\pi\left(8 - \frac{8}{3}\right) = \frac{32}{3}\pi \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Volume benda putar yang terjadi bila daerah yang dibatasi oleh kurva \(y = 2x\) dan \(y = x^2\) diputar mengelilingi sumbu-\(X\) sejauh \(360^\circ\) adalah . . . satuan volume.',
            'pilihan_1' => '\(\dfrac{32}{15}\pi\)',
            'pilihan_2' => '\(\dfrac{64}{15}\pi\)',
            'pilihan_3' => '\(\dfrac{128}{15}\pi\)',
            'pilihan_4' => '\(\dfrac{16}{3}\pi\)',
            'pilihan_5' => '\(8\pi\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 6.3]</strong> Batas \(x = 0\) hingga \(x = 2\):</p>\[ \begin{aligned} V &= \pi \int_0^2 \big((2x)^2 - (x^2)^2\big)\,dx \\\\ &= \pi \left[\frac{4}{3}x^3 - \frac{1}{5}x^5\right]_0^2 \\\\ &= \pi\left(\frac{32}{3} - \frac{32}{5}\right) = \frac{64}{15}\pi \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Volume benda putar jika daerah yang dibatasi kurva \(y = \sqrt{x}\), sumbu-\(Y\), dan garis \(y = 2\) diputar mengelilingi sumbu-\(Y\) sejauh \(360^\circ\) adalah . . . satuan volume.',
            'pilihan_1' => '\(\dfrac{16}{5}\pi\)',
            'pilihan_2' => '\(\dfrac{32}{5}\pi\)',
            'pilihan_3' => '\(\dfrac{64}{5}\pi\)',
            'pilihan_4' => '\(4\pi\)',
            'pilihan_5' => '\(8\pi\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 6.2]</strong> Karena \(y = \sqrt{x}\), maka \(x = y^2\):</p>\[ \begin{aligned} V &= \pi \int_0^2 (y^2)^2\,dy \\\\ &= \pi \left[\frac{1}{5}y^5\right]_0^2 = \frac{32}{5}\pi \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Volume benda putar daerah yang dibatasi kurva \(y = 4 - x^2\) di kuadran I jika diputar mengelilingi sumbu-\(Y\) sejauh \(360^\circ\) adalah . . . satuan volume.',
            'pilihan_1' => '\(4\pi\)',
            'pilihan_2' => '\(6\pi\)',
            'pilihan_3' => '\(8\pi\)',
            'pilihan_4' => '\(12\pi\)',
            'pilihan_5' => '\(16\pi\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 6.2]</strong> Nyatakan \(x^2 = 4 - y\) dengan batas \(y = 0\) hingga \(y = 4\):</p>\[ \begin{aligned} V &= \pi \int_0^4 (4 - y)\,dy \\\\ &= \pi \left[4y - \frac{1}{2}y^2\right]_0^4 \\\\ &= \pi(16 - 8) = 8\pi \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Volume benda putar dari daerah yang dibatasi oleh \(y = \dfrac{2}{x}\), sumbu-\(X\), \(x = 1\), dan \(x = 4\) diputar mengelilingi sumbu-\(X\) sejauh \(360^\circ\) adalah . . . satuan volume.',
            'pilihan_1' => '\(2\pi\)',
            'pilihan_2' => '\(3\pi\)',
            'pilihan_3' => '\(4\pi\)',
            'pilihan_4' => '\(6\pi\)',
            'pilihan_5' => '\(8\pi\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 6.1]</strong> Hitung \(\pi \int_1^4 \frac{4}{x^2}\,dx\):</p>\[ \begin{aligned} V &= 4\pi \left[-\frac{1}{x}\right]_1^4 \\\\ &= 4\pi\left(-\frac{1}{4} + 1\right) \\\\ &= 3\pi \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Volume benda putar daerah antara garis \(y = 3\) dan \(y = 1\) untuk \(0 \le x \le 4\) yang diputar mengelilingi sumbu-\(X\) adalah . . . satuan volume.',
            'pilihan_1' => '\(16\pi\)',
            'pilihan_2' => '\(24\pi\)',
            'pilihan_3' => '\(32\pi\)',
            'pilihan_4' => '\(36\pi\)',
            'pilihan_5' => '\(40\pi\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 6.3]</strong> Hitung \(V = \pi \int_0^4 (3^2 - 1^2)\,dx\):</p>\[ \begin{aligned} V &= \pi \int_0^4 8\,dx \\\\ &= \pi [8x]_0^4 = 32\pi \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Jika daerah yang dibatasi kurva \(y = kx\), sumbu-\(X\), dan \(x = 3\) diputar mengelilingi sumbu-\(X\) menghasilkan volume \(36\pi\), maka nilai \(k > 0\) adalah . . .',
            'pilihan_1' => '\(1\)',
            'pilihan_2' => '\(2\)',
            'pilihan_3' => '\(3\)',
            'pilihan_4' => '\(4\)',
            'pilihan_5' => '\(6\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 6.1]</strong> Hitung volume dalam \(k\):</p>\[ \begin{aligned} \pi \int_0^3 k^2 x^2\,dx &= 36\pi \\\\ k^2 \left[\frac{1}{3}x^3\right]_0^3 &= 36 \\\\ 9k^2 &= 36 \implies k^2 = 4 \implies k = 2 \end{aligned} \]',
        ],
    ],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Kalkulus</span>
    <span class="badge bg-info text-dark me-1">Kelas XI / XII SMA</span>
    <span class="badge bg-success">Pertemuan 6 dari 7</span>
  </div>
  <h2 class="fw-bold mb-2">Aplikasi Integral: Volume Benda Putar</h2>
  <p class="mb-0 text-secondary">Menghitung volume benda putar tiga dimensi (metode cakram dan cincin) saat daerah bidang datar diputar mengelilingi sumbu-\(X\) atau sumbu-\(Y\).</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 6
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 6.1]</strong> Menghitung volume benda putar yang mengelilingi sumbu-\(X\) sejauh \(360^\circ\).</li>
    <li class="mb-1"><strong>[TP 6.2]</strong> Mengubah fungsi menjadi \(x = g(y)\) untuk menghitung volume benda putar mengelilingi sumbu-\(Y\).</li>
    <li class="mb-0"><strong>[TP 6.3]</strong> Menentukan volume benda putar dari daerah di antara dua kurva.</li>
  </ol>
</div>

<h2>1. Rumus Volume Benda Putar (\(360^\circ\))</h2>
<div class="math-formula-spotlight text-start">
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">1. Diputar Mengelilingi Sumbu-\(X\)</div>
    \[ V = \pi \int_a^b y^2 \, dx \]
  </div>
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">2. Diputar Mengelilingi Sumbu-\(Y\)</div>
    \[ V = \pi \int_c^d x^2 \, dy \]
  </div>
  <div>
    <div class="fw-bold text-primary mb-1">3. Antara Dua Kurva (Sumbu-\(X\), \(y_1 \ge y_2 \ge 0\))</div>
    \[ V = \pi \int_a^b \big(y_{\text{luar}}^2 - y_{\text{dalam}}^2\big) \, dx \]
  </div>
</div>

<h2>2. Contoh Soal Terbimbing</h2>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 1 &mdash; Volume Antara Dua Kurva [TP 6.3]</div>
  <p class="mb-2">Tentukan volume benda putar jika daerah yang dibatasi kurva \(y = x\) dan \(y = x^2\) diputar mengelilingi sumbu-\(X\) sejauh \(360^\circ\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong> Titik potong \(x^2 = x \implies x = 0\) dan \(x = 1\). Pada \([0, 1]\), \(y = x\) berada di atas \(y = x^2\).</p>
  \[
  \begin{aligned}
  V &= \pi \int_0^1 \big(x^2 - (x^2)^2\big)\,dx \\
  &= \pi \left[\frac{1}{3}x^3 - \frac{1}{5}x^5\right]_0^1 \\
  &= \pi\left(\frac{1}{3} - \frac{1}{5}\right) \\
  &= \frac{2}{15}\pi
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, volumenya adalah \(\dfrac{2}{15}\pi\) satuan volume.</div>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Uji pemahamanmu pada <strong>15 Soal Latihan Pertemuan 6</strong> di bawah ini!
</div>
HTML
];
