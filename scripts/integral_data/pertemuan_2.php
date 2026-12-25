<?php
$meetings[2] = [
    'code' => 'integral-p2-konstanta-c-aplikasi-gerak',
    'name' => 'Integral (Pertemuan 2) - Konstanta C, Gradien Kurva & Gerak',
    'slug' => 'integral-p2-konstanta-c-aplikasi-gerak',
    'title' => 'Pertemuan 2: Menentukan Konstanta C, Persamaan Kurva & Aplikasi Gerak',
    'reading_time' => 10,
    'excerpt' => 'Menentukan fungsi asal f(x) dari turunan pertama atau kedua dengan syarat awal, mencari persamaan kurva dari gradien garis singgung, dan menghitung posisi/kecepatan benda.',
    'question_ids' => [246, 247, 248, 249, 250, 251, 252, 253, 254, 255],
    'new_questions' => [
        [
            'pertanyaan' => 'Diketahui \(f\'(x) = 3x^2 - 4x + 5\) dan \(f(1) = 6\). Rumus fungsi \(f(x)\) adalah . . .',
            'pilihan_1' => '\(x^3 - 2x^2 + 5x + 2\)',
            'pilihan_2' => '\(x^3 - 2x^2 + 5x - 2\)',
            'pilihan_3' => '\(x^3 - 2x^2 + 5x + 6\)',
            'pilihan_4' => '\(x^3 - 4x^2 + 5x + 4\)',
            'pilihan_5' => '\(3x^3 - 2x^2 + 5x\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 2.1]</strong> Integralkan \(f\'(x)\) lalu substitusi \(f(1) = 6\):</p>\[ \begin{aligned} f(x) &= \int (3x^2 - 4x + 5)\,dx \\\\ &= x^3 - 2x^2 + 5x + C \\\\ f(1) &= 1 - 2 + 5 + C = 6 \\\\ 4 + C &= 6 \implies C = 2 \end{aligned} \]<p>Jadi \(f(x) = x^3 - 2x^2 + 5x + 2\).</p>',
        ],
        [
            'pertanyaan' => 'Gradien garis singgung suatu kurva di titik \((x, y)\) adalah \(\dfrac{dy}{dx} = 4x - 3\). Jika kurva melalui titik \((2, 5)\), persamaan kurva tersebut adalah . . .',
            'pilihan_1' => '\(y = 2x^2 - 3x + 3\)',
            'pilihan_2' => '\(y = 2x^2 - 3x - 3\)',
            'pilihan_3' => '\(y = 2x^2 - 3x + 5\)',
            'pilihan_4' => '\(y = 4x^2 - 3x - 5\)',
            'pilihan_5' => '\(y = 2x^2 + 3x - 9\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 2.2]</strong> Integralkan gradien kurva:</p>\[ \begin{aligned} y &= \int (4x - 3)\,dx \\\\ &= 2x^2 - 3x + C \\\\ 5 &= 2(2)^2 - 3(2) + C \\\\ 5 &= 8 - 6 + C \implies C = 3 \end{aligned} \]<p>Persamaan kurva: \(y = 2x^2 - 3x + 3\).</p>',
        ],
        [
            'pertanyaan' => 'Kecepatan suatu benda pada saat \(t\) detik adalah \(v(t) = 6t^2 - 4t + 2\text{ m/s}\). Jika posisi benda pada \(t = 1\text{ detik}\) adalah \(10\text{ m}\), posisi benda pada \(t = 2\text{ detik}\) adalah . . .',
            'pilihan_1' => '\(18\text{ m}\)',
            'pilihan_2' => '\(20\text{ m}\)',
            'pilihan_3' => '\(22\text{ m}\)',
            'pilihan_4' => '\(24\text{ m}\)',
            'pilihan_5' => '\(26\text{ m}\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 2.3]</strong> Posisi adalah integral dari kecepatan \(s(t) = \int v(t)\,dt\):</p>\[ \begin{aligned} s(t) &= 2t^3 - 2t^2 + 2t + C \\\\ s(1) &= 2 - 2 + 2 + C = 10 \implies C = 8 \\\\ s(2) &= 2(8) - 2(4) + 2(2) + 8 \\\\ &= 16 - 8 + 4 + 8 = 20 \end{aligned} \]<p>Jadi posisi benda pada \(t = 2\text{ detik}\) adalah <strong>\(20\text{ m}\)</strong>.</p>',
        ],
        [
            'pertanyaan' => 'Diketahui \(f\'\'(x) = 6x - 4\), \(f\'(1) = 3\), dan \(f(0) = 5\). Nilai \(f(2)\) adalah . . .',
            'pilihan_1' => '\(9\)',
            'pilihan_2' => '\(11\)',
            'pilihan_3' => '\(13\)',
            'pilihan_4' => '\(15\)',
            'pilihan_5' => '\(17\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 2.1]</strong> Integralkan dua kali bertahap:</p>\[ \begin{aligned} f\'(x) &= 3x^2 - 4x + C_1 \\\\ f\'(1) &= 3 - 4 + C_1 = 3 \implies C_1 = 4 \\\\ f(x) &= x^3 - 2x^2 + 4x + C_2 \\\\ f(0) &= 5 \implies C_2 = 5 \\\\ f(2) &= 8 - 8 + 8 + 5 = 13 \end{aligned} \]<p>Jadi \(f(2) = 13\).</p>',
        ],
        [
            'pertanyaan' => 'Biaya marjinal produksi suatu barang adalah \(MC(x) = 6x + 20\) (dalam ribuan rupiah). Jika biaya tetapnya adalah \(500\) ribu rupiah (\(C(0) = 500\)), maka biaya total memproduksi \(10\) unit barang adalah . . .',
            'pilihan_1' => '\(800\text{ ribu}\)',
            'pilihan_2' => '\(900\text{ ribu}\)',
            'pilihan_3' => '\(1.000\text{ ribu}\)',
            'pilihan_4' => '\(1.100\text{ ribu}\)',
            'pilihan_5' => '\(1.200\text{ ribu}\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 2.3]</strong> Fungsi biaya total \(C(x) = \int MC(x)\,dx\):</p>\[ \begin{aligned} C(x) &= 3x^2 + 20x + C_0 \\\\ C(0) &= 500 \implies C_0 = 500 \\\\ C(10) &= 3(100) + 20(10) + 500 \\\\ &= 300 + 200 + 500 = 1.000\text{ ribu} \end{aligned} \]<p>Jadi biaya totalnya \(1.000\) ribu rupiah.</p>',
        ],
    ],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Kalkulus</span>
    <span class="badge bg-info text-dark me-1">Kelas XI / XII SMA</span>
    <span class="badge bg-success">Pertemuan 2 dari 7</span>
  </div>
  <h2 class="fw-bold mb-2">Menentukan Konstanta \(C\), Persamaan Kurva &amp; Aplikasi Gerak</h2>
  <p class="mb-0 text-secondary">Menggunakan nilai awal atau titik yang dilalui kurva untuk menemukan nilai konstanta integrasi \(C\), gradien garis singgung, serta hubungan percepatan, kecepatan, dan posisi.</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 2
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 2.1]</strong> Menentukan rumus fungsi \(f(x)\) secara utuh dari \(f'(x)\) atau \(f''(x)\) jika diketahui syarat nilai fungsi.</li>
    <li class="mb-1"><strong>[TP 2.2]</strong> Menyusun persamaan kurva \(y = f(x)\) dari gradien garis singgung \(\dfrac{dy}{dx}\) dan titik yang dilalui.</li>
    <li class="mb-0"><strong>[TP 2.3]</strong> Menyelesaikan aplikasi kinematika (percepatan \(a(t) \to\) kecepatan \(v(t) \to\) posisi \(s(t)\)) dan fungsi biaya marjinal.</li>
  </ol>
</div>

<h2>1. Hubungan Kinematika &amp; Gradien Kurva</h2>
<div class="math-formula-spotlight text-start">
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">1. Persamaan Kurva dari Gradien</div>
    \[ y = \int \frac{dy}{dx} \, dx + C \]
  </div>
  <div>
    <div class="fw-bold text-primary mb-1">2. Aplikasi Gerak Lurus</div>
    \[ v(t) = \int a(t) \, dt \qquad \text{dan} \qquad s(t) = \int v(t) \, dt \]
  </div>
</div>

<h2>2. Contoh Soal Terbimbing</h2>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 1 &mdash; Menentukan Persamaan Kurva [TP 2.2]</div>
  <p class="mb-2">Gradien garis singgung kurva di titik \((x, y)\) adalah \(\dfrac{dy}{dx} = 6x^2 + 2x - 3\). Jika kurva melalui titik \((1, 4)\), tentukan persamaannya.</p>
  <p class="mb-1"><strong>Penyelesaian:</strong></p>
  \[
  \begin{aligned}
  y &= \int (6x^2 + 2x - 3)\,dx \\
  y &= 2x^3 + x^2 - 3x + C
  \end{aligned}
  \]
  <p class="mb-1">Substitusikan titik \((1, 4)\) untuk mencari \(C\):</p>
  \[
  \begin{aligned}
  4 &= 2(1)^3 + (1)^2 - 3(1) + C \\
  4 &= 2 + 1 - 3 + C \\
  C &= 4
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, persamaan kurvanya adalah \(y = 2x^3 + x^2 - 3x + 4\).</div>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Uji pemahamanmu pada <strong>15 Soal Latihan Pertemuan 2</strong> di bawah ini!
</div>
HTML
];
