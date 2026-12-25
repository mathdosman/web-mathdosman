<?php
$meetings[3] = [
    'code' => 'integral-p3-metode-substitusi',
    'name' => 'Integral (Pertemuan 3) - Metode Substitusi (u-Substitution)',
    'slug' => 'integral-p3-metode-substitusi',
    'title' => 'Pertemuan 3: Integral Metode Substitusi (Aljabar & Bentuk Akar)',
    'reading_time' => 10,
    'excerpt' => 'Menyelesaikan integral fungsi berpangkat tinggi dan bentuk akar menggunakan metode substitusi u = g(x) dengan cepat dan sistematis.',
    'question_ids' => [265, 266, 267, 268, 269, 270, 271, 272, 275],
    'new_questions' => [
        [
            'pertanyaan' => 'Hasil dari \(\int (2x + 5)^4 \, dx\) adalah . . .',
            'pilihan_1' => '\(\dfrac{1}{5}(2x + 5)^5 + C\)',
            'pilihan_2' => '\(\dfrac{1}{10}(2x + 5)^5 + C\)',
            'pilihan_3' => '\(\dfrac{2}{5}(2x + 5)^5 + C\)',
            'pilihan_4' => '\(8(2x + 5)^3 + C\)',
            'pilihan_5' => '\(\dfrac{1}{2}(2x + 5)^5 + C\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 3.1]</strong> Gunakan aturan substitusi linear \(\int (ax + b)^n\,dx = \frac{1}{a(n+1)}(ax + b)^{n+1} + C\):</p>\[ \begin{aligned} \int (2x + 5)^4\,dx &= \frac{1}{2 \cdot 5}(2x + 5)^5 + C \\\\ &= \frac{1}{10}(2x + 5)^5 + C \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Hasil dari \(\int 6x(x^2 + 4)^5 \, dx\) adalah . . .',
            'pilihan_1' => '\(\dfrac{1}{2}(x^2 + 4)^6 + C\)',
            'pilihan_2' => '\((x^2 + 4)^6 + C\)',
            'pilihan_3' => '\(3(x^2 + 4)^6 + C\)',
            'pilihan_4' => '\(6(x^2 + 4)^6 + C\)',
            'pilihan_5' => '\(\dfrac{1}{6}(x^2 + 4)^6 + C\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 3.2]</strong> Misalkan \(u = x^2 + 4 \implies du = 2x\,dx \implies 6x\,dx = 3\,du\):</p>\[ \begin{aligned} \int 3 u^5 \, du &= \frac{3}{6} u^6 + C \\\\ &= \frac{1}{2}(x^2 + 4)^6 + C \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Hasil dari \(\int \dfrac{4x}{\sqrt{x^2 + 9}} \, dx\) adalah . . .',
            'pilihan_1' => '\(2\sqrt{x^2 + 9} + C\)',
            'pilihan_2' => '\(4\sqrt{x^2 + 9} + C\)',
            'pilihan_3' => '\(8\sqrt{x^2 + 9} + C\)',
            'pilihan_4' => '\(\sqrt{x^2 + 9} + C\)',
            'pilihan_5' => '\(\dfrac{4}{3}(x^2 + 9)^{\frac{3}{2}} + C\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 3.3]</strong> Misalkan \(u = x^2 + 9 \implies du = 2x\,dx \implies 4x\,dx = 2\,du\):</p>\[ \begin{aligned} \int 2 u^{-\frac{1}{2}} \, du &= 2 \cdot 2 u^{\frac{1}{2}} + C \\\\ &= 4\sqrt{x^2 + 9} + C \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Hasil dari \(\int (3x^2 - 2)\sqrt{x^3 - 2x + 7} \, dx\) adalah . . .',
            'pilihan_1' => '\(\dfrac{2}{3}(x^3 - 2x + 7)\sqrt{x^3 - 2x + 7} + C\)',
            'pilihan_2' => '\(\dfrac{1}{3}(x^3 - 2x + 7)\sqrt{x^3 - 2x + 7} + C\)',
            'pilihan_3' => '\(\dfrac{3}{2}(x^3 - 2x + 7)^{\frac{3}{2}} + C\)',
            'pilihan_4' => '\(2\sqrt{x^3 - 2x + 7} + C\)',
            'pilihan_5' => '\(\dfrac{2}{3}\sqrt{x^3 - 2x + 7} + C\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 3.3]</strong> Misalkan \(u = x^3 - 2x + 7 \implies du = (3x^2 - 2)\,dx\):</p>\[ \begin{aligned} \int u^{\frac{1}{2}}\,du &= \frac{2}{3} u^{\frac{3}{2}} + C \\\\ &= \frac{2}{3}(x^3 - 2x + 7)\sqrt{x^3 - 2x + 7} + C \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Hasil dari \(\int \dfrac{10x + 5}{(x^2 + x - 3)^3} \, dx\) adalah . . .',
            'pilihan_1' => '\(-\dfrac{5}{2(x^2 + x - 3)^2} + C\)',
            'pilihan_2' => '\(\dfrac{5}{2(x^2 + x - 3)^2} + C\)',
            'pilihan_3' => '\(-\dfrac{5}{(x^2 + x - 3)^2} + C\)',
            'pilihan_4' => '\(-\dfrac{1}{2(x^2 + x - 3)^2} + C\)',
            'pilihan_5' => '\(-\dfrac{5}{4(x^2 + x - 3)^4} + C\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 3.2]</strong> Misalkan \(u = x^2 + x - 3 \implies du = (2x + 1)\,dx\), sehingga \((10x + 5)\,dx = 5\,du\):</p>\[ \begin{aligned} \int 5 u^{-3}\,du &= -\frac{5}{2} u^{-2} + C \\\\ &= -\frac{5}{2(x^2 + x - 3)^2} + C \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Hasil dari \(\int \dfrac{12}{\sqrt{3x + 4}} \, dx\) adalah . . .',
            'pilihan_1' => '\(4\sqrt{3x + 4} + C\)',
            'pilihan_2' => '\(6\sqrt{3x + 4} + C\)',
            'pilihan_3' => '\(8\sqrt{3x + 4} + C\)',
            'pilihan_4' => '\(12\sqrt{3x + 4} + C\)',
            'pilihan_5' => '\(24\sqrt{3x + 4} + C\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 3.1]</strong> Misalkan \(u = 3x + 4 \implies dx = \frac{1}{3}\,du\):</p>\[ \begin{aligned} \int 12 u^{-\frac{1}{2}} \cdot \frac{1}{3}\,du &= \int 4 u^{-\frac{1}{2}}\,du \\\\ &= 8\sqrt{3x + 4} + C \end{aligned} \]',
        ],
    ],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Kalkulus</span>
    <span class="badge bg-info text-dark me-1">Kelas XI / XII SMA</span>
    <span class="badge bg-success">Pertemuan 3 dari 7</span>
  </div>
  <h2 class="fw-bold mb-2">Integral Metode Substitusi (\(u\)-Substitution)</h2>
  <p class="mb-0 text-secondary">Teknik substitusi untuk menyelesaikan integral dari fungsi berpangkat tinggi atau bentuk akar yang bagian dalamnya memiliki turunan di luar kurung.</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 3
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 3.1]</strong> Menggunakan rumus cepat substitusi linear \(\int (ax+b)^n\,dx\).</li>
    <li class="mb-1"><strong>[TP 3.2]</strong> Mengidentifikasi fungsi dalam \(u = g(x)\) beserta turunannya \(du = g'(x)\,dx\) untuk menyederhanakan integral.</li>
    <li class="mb-0"><strong>[TP 3.3]</strong> Menyelesaikan integral substitusi yang memuat bentuk akar dan pecahan berpangkat negatif.</li>
  </ol>
</div>

<h2>1. Rumus &amp; Pola Dasar Substitusi</h2>
<div class="math-formula-spotlight text-start">
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">1. Substitusi Bentuk Linear</div>
    \[ \int (ax + b)^n \, dx = \frac{1}{a(n + 1)} (ax + b)^{n + 1} + C \quad (n \neq -1) \]
  </div>
  <div>
    <div class="fw-bold text-primary mb-1">2. Substitusi Umum (\(u = g(x)\))</div>
    \[ \int f\big(g(x)\big) \cdot g'(x)\,dx = \int f(u)\,du \]
  </div>
</div>

<h2>2. Contoh Soal Terbimbing</h2>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 1 &mdash; Substitusi Bentuk Akar [TP 3.3]</div>
  <p class="mb-2">Tentukan hasil dari \(\int (x^2 - 1)\sqrt{x^3 - 3x + 1} \, dx\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong> Misalkan \(u = x^3 - 3x + 1\), sehingga \(du = (3x^2 - 3)\,dx = 3(x^2 - 1)\,dx \implies (x^2 - 1)\,dx = \dfrac{1}{3}\,du\).</p>
  \[
  \begin{aligned}
  \int (x^2 - 1)\sqrt{x^3 - 3x + 1} \, dx &= \int \frac{1}{3} u^{\frac{1}{2}} \, du \\
  &= \frac{1}{3} \cdot \frac{2}{3} u^{\frac{3}{2}} + C \\
  &= \frac{2}{9}(x^3 - 3x + 1)\sqrt{x^3 - 3x + 1} + C
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, hasilnya adalah \(\dfrac{2}{9}(x^3 - 3x + 1)\sqrt{x^3 - 3x + 1} + C\).</div>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Uji keterampilan substitusi pada <strong>15 Soal Latihan Pertemuan 3</strong> di bawah ini!
</div>
HTML
];
