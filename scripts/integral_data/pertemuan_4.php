<?php
$meetings[4] = [
    'code' => 'integral-p4-integral-tentu',
    'name' => 'Integral (Pertemuan 4) - Integral Tentu & Teorema Dasar Kalkulus',
    'slug' => 'integral-p4-integral-tentu',
    'title' => 'Pertemuan 4: Integral Tentu & Sifat-Sifat Teorema Dasar Kalkulus',
    'reading_time' => 10,
    'excerpt' => 'Menghitung nilai integral tentu dengan batas bawah dan batas atas, menerapkan sifat-sifat batas integral tentu, serta teknik substitusi dengan mengubah batas.',
    'question_ids' => [261, 262, 263, 264, 273, 274],
    'new_questions' => [
        [
            'pertanyaan' => 'Nilai dari \(\displaystyle \int_1^2 (4x^3 - 3x^2 + 2)\,dx\) adalah . . .',
            'pilihan_1' => '\(8\)',
            'pilihan_2' => '\(9\)',
            'pilihan_3' => '\(10\)',
            'pilihan_4' => '\(11\)',
            'pilihan_5' => '\(12\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 4.1]</strong> Integralkan lalu substitusi batas \(2\) dan \(1\):</p>\[ \begin{aligned} \Big[x^4 - x^3 + 2x\Big]_1^2 &= (16 - 8 + 4) - (1 - 1 + 2) \\\\ &= 12 - 2 \\\\ &= 10 \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Diketahui \(\displaystyle \int_1^4 f(x)\,dx = 7\) dan \(\displaystyle \int_4^6 f(x)\,dx = 5\). Nilai dari \(\displaystyle \int_1^6 2f(x)\,dx\) adalah . . .',
            'pilihan_1' => '\(12\)',
            'pilihan_2' => '\(18\)',
            'pilihan_3' => '\(24\)',
            'pilihan_4' => '\(28\)',
            'pilihan_5' => '\(35\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 4.2]</strong> Gunakan sifat penjumlahan interval:</p>\[ \begin{aligned} \int_1^6 2f(x)\,dx &= 2\left(\int_1^4 f(x)\,dx + \int_4^6 f(x)\,dx\right) \\\\ &= 2(7 + 5) \\\\ &= 24 \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Diketahui \(\displaystyle \int_2^5 f(x)\,dx = 9\). Nilai dari \(\displaystyle \int_5^2 \big(f(x) + 3\big)\,dx\) adalah . . .',
            'pilihan_1' => '\(-18\)',
            'pilihan_2' => '\(-9\)',
            'pilihan_3' => '\(0\)',
            'pilihan_4' => '\(9\)',
            'pilihan_5' => '\(18\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 4.2]</strong> Balik batas menjadi \(\int_2^5\) dengan tanda minus:</p>\[ \begin{aligned} \int_5^2 \big(f(x) + 3\big)\,dx &= -\int_2^5 f(x)\,dx - \int_2^5 3\,dx \\\\ &= -9 - 3(5 - 2) \\\\ &= -9 - 9 = -18 \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Nilai dari \(\displaystyle \int_0^1 (2x + 1)^3\,dx\) adalah . . .',
            'pilihan_1' => '\(8\)',
            'pilihan_2' => '\(10\)',
            'pilihan_3' => '\(12\)',
            'pilihan_4' => '\(15\)',
            'pilihan_5' => '\(20\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 4.3]</strong> Gunakan substitusi linear:</p>\[ \begin{aligned} \left[\frac{1}{2 \cdot 4}(2x + 1)^4\right]_0^1 &= \frac{1}{8}(3^4 - 1^4) \\\\ &= \frac{81 - 1}{8} = 10 \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Jika \(\displaystyle \int_0^a (2x - 1)\,dx = 6\) dengan \(a > 0\), maka nilai \(a\) adalah . . .',
            'pilihan_1' => '\(2\)',
            'pilihan_2' => '\(3\)',
            'pilihan_3' => '\(4\)',
            'pilihan_4' => '\(5\)',
            'pilihan_5' => '\(6\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 4.1]</strong> Hitung integral tentu dalam \(a\):</p>\[ \begin{aligned} \Big[x^2 - x\Big]_0^a &= 6 \\\\ a^2 - a - 6 &= 0 \\\\ (a - 3)(a + 2) &= 0 \end{aligned} \]<p>Karena \(a > 0\), maka \(a = 3\).</p>',
        ],
        [
            'pertanyaan' => 'Nilai dari \(\displaystyle \int_{-1}^2 |x|\,dx\) adalah . . .',
            'pilihan_1' => '\(\dfrac{3}{2}\)',
            'pilihan_2' => '\(2\)',
            'pilihan_3' => '\(\dfrac{5}{2}\)',
            'pilihan_4' => '\(3\)',
            'pilihan_5' => '\(\dfrac{7}{2}\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 4.2]</strong> Pecah interval di \(x = 0\):</p>\[ \begin{aligned} \int_{-1}^0 (-x)\,dx + \int_0^2 x\,dx &= \left[-\frac{1}{2}x^2\right]_{-1}^0 + \left[\frac{1}{2}x^2\right]_0^2 \\\\ &= \frac{1}{2} + 2 = \frac{5}{2} \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Nilai dari \(\displaystyle \int_0^4 \left(3\sqrt{x} - 2\right) dx\) adalah . . .',
            'pilihan_1' => '\(4\)',
            'pilihan_2' => '\(6\)',
            'pilihan_3' => '\(8\)',
            'pilihan_4' => '\(10\)',
            'pilihan_5' => '\(12\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 4.1]</strong> Integralkan \(3x^{\frac{1}{2}} - 2\):</p>\[ \begin{aligned} \Big[2x^{\frac{3}{2}} - 2x\Big]_0^4 &= \big(2(8) - 8\big) - 0 \\\\ &= 16 - 8 = 8 \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Nilai dari \(\displaystyle \int_1^3 \frac{2x}{\sqrt{x^2 + 7}} \, dx\) adalah . . .',
            'pilihan_1' => '\(2\sqrt{2}\)',
            'pilihan_2' => '\(8 - 4\sqrt{2}\)',
            'pilihan_3' => '\(4 - 2\sqrt{2}\)',
            'pilihan_4' => '\(8 - 2\sqrt{2}\)',
            'pilihan_5' => '\(4\sqrt{2}\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 4.3]</strong> Misalkan \(u = x^2 + 7 \implies du = 2x\,dx\). Untuk \(x=1 \to u=8\), \(x=3 \to u=16\):</p>\[ \begin{aligned} \int_8^{16} u^{-\frac{1}{2}}\,du &= \Big[2\sqrt{u}\Big]_8^{16} \\\\ &= 2(4) - 2(2\sqrt{2}) \\\\ &= 8 - 4\sqrt{2} \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Nilai dari \(\displaystyle \int_{-3}^3 (x^5 - 4x^3 + 2x)\,dx\) adalah . . .',
            'pilihan_1' => '\(-18\)',
            'pilihan_2' => '\(-6\)',
            'pilihan_3' => '\(0\)',
            'pilihan_4' => '\(6\)',
            'pilihan_5' => '\(18\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 4.2]</strong> Karena \(f(x) = x^5 - 4x^3 + 2x\) adalah <strong>fungsi ganjil</strong> dan batasnya simetris \([-3, 3]\), maka integralnya pasti bernilai \(0\).</p>',
        ],
    ],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Kalkulus</span>
    <span class="badge bg-info text-dark me-1">Kelas XI / XII SMA</span>
    <span class="badge bg-success">Pertemuan 4 dari 7</span>
  </div>
  <h2 class="fw-bold mb-2">Integral Tentu &amp; Sifat-Sifat Teorema Dasar Kalkulus</h2>
  <p class="mb-0 text-secondary">Menghitung nilai pasti integral pada selang tertutup \([a, b]\), memahami sifat pembalikan dan pemecahan batas, serta trik fungsi ganjil/genap.</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 4
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 4.1]</strong> Menghitung nilai integral tentu menggunakan Teorema Dasar Kalkulus \(\int_a^b f(x)\,dx = F(b) - F(a)\).</li>
    <li class="mb-1"><strong>[TP 4.2]</strong> Menerapkan sifat batas nol, pembalikan batas, pemecahan interval, dan fungsi ganjil/genap pada batas simetris \([-a, a]\).</li>
    <li class="mb-0"><strong>[TP 4.3]</strong> Menyelesaikan integral tentu dengan metode substitusi sekaligus mengubah batas integrasinya.</li>
  </ol>
</div>

<h2>1. Teorema Dasar Kalkulus &amp; Sifat Integral Tentu</h2>
<div class="math-formula-spotlight text-start">
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">1. Teorema Dasar Kalkulus</div>
    \[ \int_a^b f(x)\,dx = \Big[F(x)\Big]_a^b = F(b) - F(a) \]
  </div>
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">2. Pembalikan Batas</div>
    \[ \int_a^b f(x)\,dx = -\int_b^a f(x)\,dx \]
  </div>
  <div>
    <div class="fw-bold text-primary mb-1">3. Penjumlahan Interval</div>
    \[ \int_a^c f(x)\,dx + \int_c^b f(x)\,dx = \int_a^b f(x)\,dx \]
  </div>
</div>

<h2>2. Contoh Soal Terbimbing</h2>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 1 &mdash; Integral Tentu Substitusi [TP 4.3]</div>
  <p class="mb-2">Hitunglah nilai \(\displaystyle \int_0^3 \frac{2x + 5}{\sqrt{x^2 + 5x + 1}} \, dx\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong> Misalkan \(u = x^2 + 5x + 1 \implies du = (2x + 5)\,dx\). Ubah batas: \(x=0 \to u=1\) dan \(x=3 \to u=25\).</p>
  \[
  \begin{aligned}
  \int_1^{25} u^{-\frac{1}{2}} \, du &= \Big[2\sqrt{u}\Big]_1^{25} \\
  &= 2\sqrt{25} - 2\sqrt{1} \\
  &= 10 - 2 \\
  &= 8
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, nilainya adalah \(8\).</div>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Uji pemahamanmu pada <strong>15 Soal Latihan Pertemuan 4</strong> di bawah ini!
</div>
HTML
];
