<?php
$meetings[5] = [
    'code' => 'integral-p5-luas-daerah',
    'name' => 'Integral (Pertemuan 5) - Aplikasi Luas Daerah Bidang Datar',
    'slug' => 'integral-p5-luas-daerah',
    'title' => 'Pertemuan 5: Aplikasi Integral — Luas Daerah Bidang Datar',
    'reading_time' => 11,
    'excerpt' => 'Menghitung luas daerah di atas atau di bawah sumbu-X serta luas daerah yang dibatasi dua kurva menggunakan integral tentu dan rumus diskriminan.',
    'question_ids' => [],
    'new_questions' => [
        [
            'pertanyaan' => 'Luas daerah yang dibatasi oleh kurva \(y = 3x^2\), sumbu-\(X\), garis \(x = 1\), dan garis \(x = 3\) adalah . . . satuan luas.',
            'pilihan_1' => '\(24\)',
            'pilihan_2' => '\(25\)',
            'pilihan_3' => '\(26\)',
            'pilihan_4' => '\(27\)',
            'pilihan_5' => '\(28\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 5.1]</strong> Kurva berada di atas sumbu-\(X\):</p>\[ \begin{aligned} L &= \int_1^3 3x^2 \, dx \\\\ &= \Big[x^3\Big]_1^3 \\\\ &= 27 - 1 = 26 \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Luas daerah yang dibatasi oleh kurva \(y = x^2 - 4\) dan sumbu-\(X\) adalah . . . satuan luas.',
            'pilihan_1' => '\(\dfrac{16}{3}\)',
            'pilihan_2' => '\(\dfrac{32}{3}\)',
            'pilihan_3' => '\(\dfrac{64}{3}\)',
            'pilihan_4' => '\(8\)',
            'pilihan_5' => '\(16\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 5.1]</strong> Titik potong sumbu-\(X\): \(x = -2\) dan \(x = 2\). Karena kurva di bawah sumbu-\(X\):</p>\[ \begin{aligned} L &= -\int_{-2}^2 (x^2 - 4)\,dx \\\\ &= \left[4x - \frac{1}{3}x^3\right]_{-2}^2 \\\\ &= \left(8 - \frac{8}{3}\right) - \left(-8 + \frac{8}{3}\right) \\\\ &= \frac{32}{3} \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Luas daerah yang dibatasi oleh kurva \(y = x^2\) dan garis \(y = 2x\) adalah . . . satuan luas.',
            'pilihan_1' => '\(\dfrac{2}{3}\)',
            'pilihan_2' => '\(\dfrac{4}{3}\)',
            'pilihan_3' => '\(\dfrac{8}{3}\)',
            'pilihan_4' => '\(2\)',
            'pilihan_5' => '\(4\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 5.2]</strong> Titik potong: \(x^2 = 2x \implies x = 0\) dan \(x = 2\):</p>\[ \begin{aligned} L &= \int_0^2 (2x - x^2)\,dx \\\\ &= \left[x^2 - \frac{1}{3}x^3\right]_0^2 \\\\ &= 4 - \frac{8}{3} = \frac{4}{3} \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Luas daerah yang dibatasi oleh parabola \(y = x^2 - 2x\) dan garis \(y = 3\) adalah . . . satuan luas.',
            'pilihan_1' => '\(\dfrac{16}{3}\)',
            'pilihan_2' => '\(\dfrac{32}{3}\)',
            'pilihan_3' => '\(\dfrac{64}{3}\)',
            'pilihan_4' => '\(10\)',
            'pilihan_5' => '\(12\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 5.3]</strong> Gunakan \(x^2 - 2x - 3 = 0 \implies D = (-2)^2 - 4(1)(-3) = 16\):</p>\[ \begin{aligned} L &= \frac{D\sqrt{D}}{6a^2} \\\\ &= \frac{16\sqrt{16}}{6(1)^2} \\\\ &= \frac{64}{6} = \frac{32}{3} \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Luas daerah yang dibatasi oleh kurva \(y = 6x - x^2\) dan sumbu-\(X\) adalah . . . satuan luas.',
            'pilihan_1' => '\(18\)',
            'pilihan_2' => '\(24\)',
            'pilihan_3' => '\(32\)',
            'pilihan_4' => '\(36\)',
            'pilihan_5' => '\(72\)',
            'jawaban_benar' => 4,
            'penyelesaian' => '<p><strong>[TP 5.1]</strong> Titik potong \(x = 0\) dan \(x = 6\):</p>\[ \begin{aligned} L &= \int_0^6 (6x - x^2)\,dx \\\\ &= \left[3x^2 - \frac{1}{3}x^3\right]_0^6 \\\\ &= 108 - 72 = 36 \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Luas daerah yang dibatasi oleh kurva \(y = x^2 + 1\) dan garis \(y = x + 3\) adalah . . . satuan luas.',
            'pilihan_1' => '\(\dfrac{7}{2}\)',
            'pilihan_2' => '\(\dfrac{9}{2}\)',
            'pilihan_3' => '\(\dfrac{11}{2}\)',
            'pilihan_4' => '\(5\)',
            'pilihan_5' => '\(9\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 5.3]</strong> \(x^2 - x - 2 = 0 \implies D = 1 - 4(1)(-2) = 9\):</p>\[ \begin{aligned} L &= \frac{9\sqrt{9}}{6(1)^2} \\\\ &= \frac{27}{6} = \frac{9}{2} \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Luas daerah yang dibatasi oleh dua parabola \(y = x^2\) dan \(y = 8 - x^2\) adalah . . . satuan luas.',
            'pilihan_1' => '\(\dfrac{32}{3}\)',
            'pilihan_2' => '\(\dfrac{64}{3}\)',
            'pilihan_3' => '\(\dfrac{128}{3}\)',
            'pilihan_4' => '\(16\)',
            'pilihan_5' => '\(32\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 5.2]</strong> Titik potong \(x^2 = 8 - x^2 \implies x = \pm 2\):</p>\[ \begin{aligned} L &= \int_{-2}^2 (8 - 2x^2)\,dx \\\\ &= \left[8x - \frac{2}{3}x^3\right]_{-2}^2 \\\\ &= 2\left(16 - \frac{16}{3}\right) = \frac{64}{3} \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Luas daerah yang dibatasi oleh garis \(y = 2x + 4\), sumbu-\(X\), garis \(x = 0\), dan garis \(x = 3\) adalah . . . satuan luas.',
            'pilihan_1' => '\(18\)',
            'pilihan_2' => '\(20\)',
            'pilihan_3' => '\(21\)',
            'pilihan_4' => '\(24\)',
            'pilihan_5' => '\(27\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 5.1]</strong> Hitung integral tentu:</p>\[ \begin{aligned} L &= \int_0^3 (2x + 4)\,dx \\\\ &= \Big[x^2 + 4x\Big]_0^3 \\\\ &= 9 + 12 = 21 \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Luas daerah yang dibatasi oleh kurva \(y = x^3\), sumbu-\(X\), garis \(x = -1\), dan garis \(x = 1\) adalah . . . satuan luas.',
            'pilihan_1' => '\(0\)',
            'pilihan_2' => '\(\dfrac{1}{4}\)',
            'pilihan_3' => '\(\dfrac{1}{2}\)',
            'pilihan_4' => '\(1\)',
            'pilihan_5' => '\(2\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 5.1]</strong> Pecah di \(x = 0\) karena pada \([-1, 0]\) kurva di bawah sumbu-\(X\):</p>\[ \begin{aligned} L &= -\int_{-1}^0 x^3\,dx + \int_0^1 x^3\,dx \\\\ &= \frac{1}{4} + \frac{1}{4} = \frac{1}{2} \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Luas daerah yang dibatasi oleh kurva \(y = x^2 - 4x + 3\) dan sumbu-\(X\) adalah . . . satuan luas.',
            'pilihan_1' => '\(\dfrac{2}{3}\)',
            'pilihan_2' => '\(\dfrac{4}{3}\)',
            'pilihan_3' => '\(\dfrac{8}{3}\)',
            'pilihan_4' => '\(2\)',
            'pilihan_5' => '\(4\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 5.3]</strong> \(D = (-4)^2 - 4(1)(3) = 4\):</p>\[ \begin{aligned} L &= \frac{4\sqrt{4}}{6(1)^2} \\\\ &= \frac{8}{6} = \frac{4}{3} \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Luas daerah yang dibatasi oleh kurva \(x = y^2\) dan garis \(x = 4\) adalah . . . satuan luas.',
            'pilihan_1' => '\(\dfrac{16}{3}\)',
            'pilihan_2' => '\(\dfrac{32}{3}\)',
            'pilihan_3' => '\(\dfrac{64}{3}\)',
            'pilihan_4' => '\(8\)',
            'pilihan_5' => '\(16\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 5.2]</strong> Integralkan terhadap \(y\) dari \(y = -2\) sampai \(y = 2\):</p>\[ \begin{aligned} L &= \int_{-2}^2 (4 - y^2)\,dy \\\\ &= 2\left[4y - \frac{1}{3}y^3\right]_0^2 \\\\ &= 2\left(8 - \frac{8}{3}\right) = \frac{32}{3} \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Luas daerah pada kuadran I yang dibatasi oleh kurva \(y = \sqrt{x}\), sumbu-\(X\), dan garis \(x = 9\) adalah . . . satuan luas.',
            'pilihan_1' => '\(9\)',
            'pilihan_2' => '\(12\)',
            'pilihan_3' => '\(15\)',
            'pilihan_4' => '\(18\)',
            'pilihan_5' => '\(27\)',
            'jawaban_benar' => 4,
            'penyelesaian' => '<p><strong>[TP 5.1]</strong> Hitung \(\int_0^9 x^{\frac{1}{2}}\,dx\):</p>\[ \begin{aligned} L &= \left[\frac{2}{3}x^{\frac{3}{2}}\right]_0^9 \\\\ &= \frac{2}{3}(27) = 18 \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Diketahui luas daerah yang dibatasi oleh kurva \(y = x^2\) dan garis \(y = kx\) (\(k > 0\)) adalah \(\dfrac{4}{3}\) satuan luas. Nilai \(k\) adalah . . .',
            'pilihan_1' => '\(1\)',
            'pilihan_2' => '\(2\)',
            'pilihan_3' => '\(3\)',
            'pilihan_4' => '\(4\)',
            'pilihan_5' => '\(6\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 5.3]</strong> \(x^2 - kx = 0 \implies D = k^2\):</p>\[ \begin{aligned} \frac{k^2\sqrt{k^2}}{6} &= \frac{4}{3} \\\\ k^3 &= 8 \implies k = 2 \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Luas daerah yang dibatasi oleh kurva \(y = 4x - x^2\) dan garis \(y = x\) adalah . . . satuan luas.',
            'pilihan_1' => '\(\dfrac{7}{2}\)',
            'pilihan_2' => '\(\dfrac{9}{2}\)',
            'pilihan_3' => '\(\dfrac{11}{2}\)',
            'pilihan_4' => '\(6\)',
            'pilihan_5' => '\(9\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 5.2]</strong> Titik potong \(4x - x^2 = x \implies x = 0\) dan \(x = 3\):</p>\[ \begin{aligned} L &= \int_0^3 (3x - x^2)\,dx \\\\ &= \left[\frac{3}{2}x^2 - \frac{1}{3}x^3\right]_0^3 \\\\ &= \frac{27}{2} - 9 = \frac{9}{2} \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Luas daerah di kuadran I yang dibatasi oleh \(y = 4 - x^2\), sumbu-\(X\), dan sumbu-\(Y\) adalah . . . satuan luas.',
            'pilihan_1' => '\(\dfrac{8}{3}\)',
            'pilihan_2' => '\(\dfrac{16}{3}\)',
            'pilihan_3' => '\(\dfrac{32}{3}\)',
            'pilihan_4' => '\(4\)',
            'pilihan_5' => '\(8\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 5.1]</strong> Di kuadran I batasnya \(x = 0\) sampai \(x = 2\):</p>\[ \begin{aligned} L &= \int_0^2 (4 - x^2)\,dx \\\\ &= \left[4x - \frac{1}{3}x^3\right]_0^2 \\\\ &= 8 - \frac{8}{3} = \frac{16}{3} \end{aligned} \]',
        ],
    ],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Kalkulus</span>
    <span class="badge bg-info text-dark me-1">Kelas XI / XII SMA</span>
    <span class="badge bg-success">Pertemuan 5 dari 7</span>
  </div>
  <h2 class="fw-bold mb-2">Aplikasi Integral: Menghitung Luas Daerah Bidang Datar</h2>
  <p class="mb-0 text-secondary">Menghitung luas daerah di atas/bawah sumbu-\(X\), luas daerah di antara dua kurva, serta penggunaan rumus cepat diskriminan \(\dfrac{D\sqrt{D}}{6a^2}\).</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 5
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 5.1]</strong> Menghitung luas daerah yang dibatasi satu kurva dan sumbu-\(X\) (memperhatikan tanda positif/negatif di atas atau di bawah sumbu-\(X\)).</li>
    <li class="mb-1"><strong>[TP 5.2]</strong> Menentukan luas daerah yang dibatasi dua kurva \(L = \int_a^b (y_{\text{atas}} - y_{\text{bawah}})\,dx\).</li>
    <li class="mb-0"><strong>[TP 5.3]</strong> Menerapkan rumus diskriminan \(L = \dfrac{D\sqrt{D}}{6a^2}\) untuk daerah yang dibentuk kurva kuadrat dan garis.</li>
  </ol>
</div>

<h2>1. Rumus Luas Daerah dengan Integral</h2>
<div class="math-formula-spotlight text-start">
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">1. Luas Antara Dua Kurva (\(y_1 \ge y_2\))</div>
    \[ L = \int_a^b \big(y_{\text{atas}} - y_{\text{bawah}}\big)\,dx \]
  </div>
  <div>
    <div class="fw-bold text-primary mb-1">2. Rumus Cepat Kurva Kuadrat (\(ax^2+bx+c=0\))</div>
    \[ L = \frac{D\sqrt{D}}{6a^2} \quad \text{dengan } D = b^2 - 4ac \]
  </div>
</div>

<h2>2. Contoh Soal Terbimbing</h2>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 1 &mdash; Luas Daerah Antara Kurva dan Garis [TP 5.2]</div>
  <p class="mb-2">Tentukan luas daerah yang dibatasi oleh parabola \(y = x^2\) dan garis \(y = 2x\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong> Cari batas titik potong: \(x^2 = 2x \implies x(x - 2) = 0 \implies x = 0\) dan \(x = 2\). Pada selang \([0, 2]\), garis \(y = 2x\) berada di atas \(y = x^2\).</p>
  \[
  \begin{aligned}
  L &= \int_0^2 (2x - x^2)\,dx \\
  &= \left[x^2 - \frac{1}{3}x^3\right]_0^2 \\
  &= \left(4 - \frac{8}{3}\right) - 0 \\
  &= \frac{4}{3}
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, luas daerahnya adalah \(\dfrac{4}{3}\) satuan luas.</div>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Kerjakan <strong>15 Soal Latihan Pertemuan 5</strong> di bawah ini!
</div>
HTML
];
