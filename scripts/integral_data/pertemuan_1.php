<?php
$meetings[1] = [
    'code' => 'integral-p1-antiturunan-dasar',
    'name' => 'Integral (Pertemuan 1) - Konsep Antiturunan & Aturan Dasar',
    'slug' => 'integral-p1-antiturunan-dasar',
    'title' => 'Pertemuan 1: Konsep Antiturunan & Aturan Dasar Integral Tak Tentu',
    'reading_time' => 9,
    'excerpt' => 'Memahami integral sebagai kebalikan dari turunan (antiturunan), menguasai rumus dasar integral pangkat, dan menyederhanakan bentuk akar atau pecahan sebelum mengintegralkan.',
    'question_ids' => [236, 237, 238, 239, 240, 241, 242, 243, 244, 245, 256, 257, 258, 259, 260, 288, 294, 300, 306, 312, 318],
    'new_questions' => [],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Kalkulus</span>
    <span class="badge bg-info text-dark me-1">Kelas XI / XII SMA</span>
    <span class="badge bg-success">Pertemuan 1 dari 7</span>
  </div>
  <h2 class="fw-bold mb-2">Konsep Antiturunan &amp; Aturan Dasar Integral Tak Tentu</h2>
  <p class="mb-0 text-secondary">Pondasi kalkulus integral: mengenal integral sebagai kebalikan dari diferensiasi (turunan) dan menguasai teknik mengintegralkan fungsi polinomial, pecahan, serta bentuk akar.</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 1
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 1.1]</strong> Menjelaskan pengertian integral tak tentu sebagai antiturunan dari suatu fungsi.</li>
    <li class="mb-1"><strong>[TP 1.2]</strong> Menerapkan rumus dasar integral \(\int x^n \, dx = \dfrac{1}{n+1}x^{n+1} + C\) untuk \(n \neq -1\).</li>
    <li class="mb-0"><strong>[TP 1.3]</strong> Menyederhanakan bentuk perkalian, pembagian, dan bentuk akar menjadi pangkat \(x^n\) sebelum diintegralkan.</li>
  </ol>
</div>

<h2>1. Pengertian &amp; Rumus Dasar Integral Tak Tentu</h2>
<p>Jika \(F'(x) = f(x)\), maka \(F(x)\) disebut <strong>antiturunan</strong> dari \(f(x)\). Karena turunan dari konstanta adalah \(0\), hasil integral tak tentu selalu memuat konstanta integrasi \(+ C\).</p>

<div class="math-formula-spotlight text-start">
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">1. Integral Konstanta</div>
    \[ \int k \, dx = kx + C \]
  </div>
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">2. Aturan Pangkat Dasar (\(n \neq -1\))</div>
    \[ \int a x^n \, dx = \frac{a}{n + 1} x^{n + 1} + C \]
  </div>
  <div>
    <div class="fw-bold text-primary mb-1">3. Sifat Kelinieran</div>
    \[ \int \big(f(x) \pm g(x)\big) \, dx = \int f(x) \, dx \pm \int g(x) \, dx \]
  </div>
</div>

<h2>2. Contoh Soal Terbimbing</h2>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 1 &mdash; Mengintegralkan Bentuk Pecahan &amp; Akar [TP 1.3]</div>
  <p class="mb-2">Tentukan hasil dari \(\int \left(\sqrt{x} + \dfrac{1}{\sqrt{x}}\right) dx\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong> Ubah terlebih dahulu ke bentuk pangkat eksponen \(x^n\).</p>
  \[
  \begin{aligned}
  \int \left(x^{\frac{1}{2}} + x^{-\frac{1}{2}}\right) dx &= \frac{1}{\frac{1}{2} + 1} x^{\frac{3}{2}} + \frac{1}{-\frac{1}{2} + 1} x^{\frac{1}{2}} + C \\
  &= \frac{2}{3} x^{\frac{3}{2}} + 2 x^{\frac{1}{2}} + C \\
  &= \frac{2}{3} x\sqrt{x} + 2\sqrt{x} + C
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, hasilnya adalah \(\dfrac{2}{3}x\sqrt{x} + 2\sqrt{x} + C\).</div>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Kerjakan <strong>21 Soal Latihan Pertemuan 1</strong> di bawah ini untuk memantapkan konsep dasar integral!
</div>
HTML
];
