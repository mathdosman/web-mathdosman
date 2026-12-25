<?php
$meetings[2] = [
    'code' => 'eksponen-p2-negatif-pecahan',
    'name' => 'Eksponen (Pertemuan 2) - Pangkat Negatif, Pecahan & Aljabar',
    'slug' => 'eksponen-p2-pangkat-negatif-pecahan',
    'title' => 'Pertemuan 2: Pangkat Bulat Negatif, Pangkat Pecahan & Penyederhanaan Aljabar',
    'reading_time' => 9,
    'excerpt' => 'Mengubah pangkat negatif menjadi pangkat positif, memahami hubungan pangkat rasional (pecahan) dengan bentuk akar, dan menyederhanakan pecahan aljabar kompleks.',
    'question_ids' => [119, 121, 122, 123, 124, 127, 130, 133, 136, 138, 139, 151, 152, 153, 166],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Aljabar &amp; Fungsi</span>
    <span class="badge bg-info text-dark me-1">Kelas X SMA/SMK</span>
    <span class="badge bg-success">Pertemuan 2 dari 7</span>
  </div>
  <h2 class="fw-bold mb-2">Pangkat Bulat Negatif, Pangkat Pecahan &amp; Penyederhanaan Aljabar</h2>
  <p class="mb-0 text-secondary">Memperluas konsep eksponen ke bilangan pangkat negatif dan pangkat pecahan (rasional), serta strategi cepat menyederhanakan pecahan aljabar berpangkat.</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 2
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 2.1]</strong> Mengubah bilangan berpangkat bulat negatif ke dalam bentuk pangkat positif dan sebaliknya.</li>
    <li class="mb-1"><strong>[TP 2.2]</strong> Menghitung nilai bilangan desimal atau pecahan yang dipangkatkan bilangan negatif.</li>
    <li class="mb-1"><strong>[TP 2.3]</strong> Mengonversi bentuk pangkat pecahan (rasional) \(a^{\frac{m}{n}}\) menjadi bentuk akar \(\sqrt[n]{a^m}\) untuk menghitung nilainya.</li>
    <li class="mb-0"><strong>[TP 2.4]</strong> Menyederhanakan bentuk pecahan aljabar yang memuat pangkat negatif dan pangkat pecahan dengan tepat.</li>
  </ol>
</div>

<h2>1. Pangkat Bulat Negatif</h2>
<p>Pangkat negatif bukanlah bilangan bernilai negatif, melainkan menyatakan <strong>kebalikan (resiprokal)</strong> dari bilangan berpangkat positif. Untuk \(a \neq 0\) dan \(b \neq 0\):</p>

<div class="math-formula-spotlight text-start">
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">1. Pangkat Negatif Bilangan</div>
    \[ a^{-n} = \frac{1}{a^n} \]
  </div>
  <div>
    <div class="fw-bold text-primary mb-1">2. Pangkat Negatif Pecahan</div>
    \[ \left(\frac{a}{b}\right)^{-n} = \left(\frac{b}{a}\right)^n \]
  </div>
</div>

<p><strong>Trik Cepat Pecahan Aljabar:</strong> Faktor berpangkat negatif di pembilang dapat dipindahkan ke penyebut menjadi pangkat positif, begitu pula sebaliknya:</p>
\[
\frac{x^{-3}}{y^{-2}} = \frac{y^2}{x^3}
\]

<h2>2. Pangkat Pecahan (Eksponen Rasional)</h2>
<p>Jika suatu bilangan dipangkatkan dengan pecahan \(\frac{m}{n}\) (dengan \(n \ge 2\)), penyebut pangkat berperan sebagai <strong>indeks akar</strong> dan pembilang sebagai <strong>pangkat dalam akar</strong>:</p>

<div class="math-formula-spotlight">
  \[ a^{\frac{m}{n}} = \sqrt[n]{a^m} = \left(\sqrt[n]{a}\right)^m \]
</div>

<p>Untuk menghitung nilai angka seperti \(16^{\frac{3}{4}}\), ubah basisnya menjadi bilangan berpangkat \(16 = 2^4\) terlebih dahulu agar pangkat pecahannya saling mencoret: \(16^{\frac{3}{4}} = (2^4)^{\frac{3}{4}} = 2^3 = 8\).</p>

<h2>3. Contoh Soal Terbimbing</h2>

<div class="math-example-card mb-3">
  <div class="fw-bold text-primary mb-2">Contoh 1 — Menghitung Pangkat Negatif pada Pecahan &amp; Desimal [TP 2.2]</div>
  <p class="mb-2">Tentukan nilai dari \(\left(\dfrac{1}{3}\right)^{-2} + (0{,}1)^{-2}\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong></p>
  \[
  \begin{aligned}
  \left(\frac{1}{3}\right)^{-2} + (0{,}1)^{-2} &= 3^2 + \left(\frac{1}{10}\right)^{-2} \\
  &= 9 + 10^2 \\
  &= 9 + 100 \\
  &= 109
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, nilainya adalah \(109\).</div>
</div>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 2 — Menyederhanakan Pecahan Aljabar Berpangkat Negatif [TP 2.4]</div>
  <p class="mb-2">Sederhanakan bentuk \(\displaystyle \left(\frac{2x^5 y^{-4}}{5x^8 y^{-6}}\right)^{-3}\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong> Sederhanakan bagian dalam kurung terlebih dahulu sebelum memangkatkan dengan \(-3\).</p>
  \[
  \begin{aligned}
  \left(\frac{2x^5 y^{-4}}{5x^8 y^{-6}}\right)^{-3} &= \left(\frac{2}{5} x^{5-8} y^{-4 - (-6)}\right)^{-3} \\
  &= \left(\frac{2}{5} x^{-3} y^2\right)^{-3} \\
  &= \left(\frac{2y^2}{5x^3}\right)^{-3} \\
  &= \left(\frac{5x^3}{2y^2}\right)^3 \\
  &= \frac{125x^9}{8y^6}
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, bentuk sederhananya adalah \(\dfrac{125x^9}{8y^6}\).</div>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Uji kemampuanmu pada <strong>15 Soal Latihan Pertemuan 2</strong> di bawah ini!
</div>
HTML
];
