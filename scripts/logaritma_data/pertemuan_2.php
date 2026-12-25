<?php
$meetings[2] = [
    'code' => 'logaritma-p2-sifat-operasi',
    'name' => 'Logaritma (Pertemuan 2) - Sifat Operasi, Pangkat & Rantai',
    'slug' => 'logaritma-p2-sifat-operasi',
    'title' => 'Pertemuan 2: Sifat-Sifat Operasi Logaritma & Perkalian Berantai',
    'reading_time' => 10,
    'excerpt' => 'Menguasai 6 sifat utama operasi logaritma: penjumlahan, pengurangan, pangkat basis/numerus, sifat perkalian berantai, serta penyederhanaan aljabar.',
    'question_ids' => [176, 177, 178, 179, 184, 389, 390, 392, 398, 841, 987],
    'new_questions' => [
        [
            'pertanyaan' => 'Nilai dari \(^2\log 24 + ^2\log 6 - ^2\log 9\) adalah . . .',
            'pilihan_1' => '\(2\)',
            'pilihan_2' => '\(3\)',
            'pilihan_3' => '\(4\)',
            'pilihan_4' => '\(5\)',
            'pilihan_5' => '\(6\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 2.1]</strong> Gabungkan operasi dengan sifat penjumlahan dan pengurangan logaritma:</p>\[ \begin{aligned} ^2\log 24 + ^2\log 6 - ^2\log 9 &= ^2\log \left(\frac{24 \cdot 6}{9}\right) \\\\ &= ^2\log 16 \\\\ &= ^2\log 2^4 \\\\ &= 4 \end{aligned} \]<p>Jadi nilainya adalah <strong>\(4\)</strong>.</p>',
        ],
        [
            'pertanyaan' => 'Nilai dari \(^3\log 5 \cdot ^5\log 7 \cdot ^7\log 81\) adalah . . .',
            'pilihan_1' => '\(2\)',
            'pilihan_2' => '\(3\)',
            'pilihan_3' => '\(4\)',
            'pilihan_4' => '\(5\)',
            'pilihan_5' => '\(9\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 2.3]</strong> Gunakan sifat perkalian berantai \(^a\log b \cdot ^b\log c = ^a\log c\):</p>\[ \begin{aligned} ^3\log 5 \cdot ^5\log 7 \cdot ^7\log 81 &= ^3\log 81 \\\\ &= ^3\log 3^4 \\\\ &= 4 \end{aligned} \]<p>Jadi nilainya adalah <strong>\(4\)</strong>.</p>',
        ],
        [
            'pertanyaan' => 'Nilai dari \(2^{^2\log 7} + 3^{^9\log 16}\) adalah . . .',
            'pilihan_1' => '\(9\)',
            'pilihan_2' => '\(11\)',
            'pilihan_3' => '\(13\)',
            'pilihan_4' => '\(15\)',
            'pilihan_5' => '\(23\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 2.4]</strong> Gunakan sifat \(a^{^a\log b} = b\):</p>\[ \begin{aligned} 2^{^2\log 7} &= 7 \\\\ 3^{^9\log 16} &= 3^{^{3^2}\log 4^2} = 3^{^3\log 4} = 4 \end{aligned} \]<p>Sehingga \(7 + 4 = 11\).</p>',
        ],
        [
            'pertanyaan' => 'Nilai dari \(^{8}\log 25 \cdot ^{5}\log 16\) adalah . . .',
            'pilihan_1' => '\(\dfrac{4}{3}\)',
            'pilihan_2' => '\(\dfrac{8}{3}\)',
            'pilihan_3' => '\(\dfrac{3}{4}\)',
            'pilihan_4' => '\(3\)',
            'pilihan_5' => '\(4\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 2.2]</strong> Ubah ke pangkat basis prima terlebih dahulu:</p>\[ \begin{aligned} ^8\log 25 \cdot ^5\log 16 &= ^{2^3}\log 5^2 \cdot ^5\log 2^4 \\\\ &= \frac{2}{3} \cdot ^2\log 5 \cdot 4 \cdot ^5\log 2 \\\\ &= \frac{8}{3} \cdot (^2\log 5 \cdot ^5\log 2) \\\\ &= \frac{8}{3} \cdot 1 \\\\ &= \frac{8}{3} \end{aligned} \]<p>Jadi nilainya adalah <strong>\(\dfrac{8}{3}\)</strong>.</p>',
        ],
    ],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Aljabar &amp; Fungsi</span>
    <span class="badge bg-info text-dark me-1">Kelas X SMA/SMK</span>
    <span class="badge bg-success">Pertemuan 2 dari 7</span>
  </div>
  <h2 class="fw-bold mb-2">Sifat-Sifat Operasi Logaritma &amp; Perkalian Berantai</h2>
  <p class="mb-0 text-secondary">Menguasai sifat penjumlahan, pengurangan, pangkat pada basis dan numerus, serta perkalian logaritma berantai untuk menyederhanakan perhitungan kompleks.</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 2
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 2.1]</strong> Menggabungkan dan menguraikan operasi penjumlahan serta pengurangan logaritma berbasis sama.</li>
    <li class="mb-1"><strong>[TP 2.2]</strong> Menerapkan sifat pangkat pada basis dan numerus \({}^{a^m}\log b^n = \dfrac{n}{m}\cdot {}^a\log b\).</li>
    <li class="mb-1"><strong>[TP 2.3]</strong> Menyelesaikan perkalian logaritma berantai menggunakan sifat \({}^a\log b \cdot {}^b\log c = {}^a\log c\).</li>
    <li class="mb-0"><strong>[TP 2.4]</strong> Menggunakan identitas eksponen-logaritma \(a^{{}^a\log b} = b\).</li>
  </ol>
</div>

<h2>1. Enam Sifat Utama Operasi Logaritma</h2>
<p>Dengan syarat \(a, b, c > 0\) dan basis \(\neq 1\), berlaku sifat-sifat berikut:</p>

<div class="math-formula-spotlight text-start">
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">1. Penjumlahan (Basis Sama)</div>
    \[ {}^a\log x + {}^a\log y = {}^a\log (x \cdot y) \]
  </div>
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">2. Pengurangan (Basis Sama)</div>
    \[ {}^a\log x - {}^a\log y = {}^a\log \left(\frac{x}{y}\right) \]
  </div>
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">3. Pangkat Numerus</div>
    \[ {}^a\log b^n = n \cdot {}^a\log b \]
  </div>
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">4. Pangkat Basis &amp; Numerus</div>
    \[ {}^{a^m}\log b^n = \frac{n}{m} \cdot {}^a\log b \]
  </div>
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">5. Perkalian Berantai</div>
    \[ {}^a\log b \cdot {}^b\log c = {}^a\log c \]
  </div>
  <div>
    <div class="fw-bold text-primary mb-1">6. Identitas Pangkat Logaritma</div>
    \[ a^{{}^a\log b} = b \]
  </div>
</div>

<h2>2. Contoh Soal Terbimbing</h2>

<div class="math-example-card mb-3">
  <div class="fw-bold text-primary mb-2">Contoh 1 &mdash; Gabungan Penjumlahan &amp; Pengurangan [TP 2.1]</div>
  <p class="mb-2">Tentukan nilai dari \({}^2\log 12 + {}^2\log 8 - {}^2\log 6\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong></p>
  \[
  \begin{aligned}
  {}^2\log 12 + {}^2\log 8 - {}^2\log 6 &= {}^2\log \left(\frac{12 \cdot 8}{6}\right) \\
  &= {}^2\log 16 \\
  &= {}^2\log 2^4 \\
  &= 4
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, nilainya adalah \(4\).</div>
</div>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 2 &mdash; Pangkat Basis &amp; Perkalian Berantai [TP 2.2 &amp; 2.3]</div>
  <p class="mb-2">Hitunglah nilai dari \({}^8\log 25 \cdot {}^5\log 16\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong></p>
  \[
  \begin{aligned}
  {}^8\log 25 \cdot {}^5\log 16 &= {}^{2^3}\log 5^2 \cdot {}^5\log 2^4 \\
  &= \frac{2}{3} \cdot {}^2\log 5 \cdot 4 \cdot {}^5\log 2 \\
  &= \frac{8}{3} \cdot \left({}^2\log 5 \cdot {}^5\log 2\right) \\
  &= \frac{8}{3} \cdot 1 \\
  &= \frac{8}{3}
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, nilainya adalah \(\dfrac{8}{3}\).</div>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Kerjakan <strong>15 Soal Latihan Pertemuan 2</strong> di bawah ini untuk memantapkan sifat-sifat logaritma!
</div>
HTML
];
