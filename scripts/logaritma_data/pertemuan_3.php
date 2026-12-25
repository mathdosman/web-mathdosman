<?php
$meetings[3] = [
    'code' => 'logaritma-p3-ubah-basis-variabel',
    'name' => 'Logaritma (Pertemuan 3) - Mengubah Basis & Substitusi Variabel',
    'slug' => 'logaritma-p3-ubah-basis-variabel',
    'title' => 'Pertemuan 3: Mengubah Basis Logaritma & Menyatakan dalam Variabel',
    'reading_time' => 10,
    'excerpt' => 'Menguasai rumus perubahan basis logaritma dan strategi memilih basis perantara untuk menyatakan nilai logaritma dalam variabel p atau q.',
    'question_ids' => [180, 181, 185, 394, 395, 396, 397, 400, 401, 842, 986],
    'new_questions' => [
        [
            'pertanyaan' => 'Jika \(^2\log 3 = p\), maka nilai \(^3\log 8\) adalah . . .',
            'pilihan_1' => '\(3p\)',
            'pilihan_2' => '\(\dfrac{3}{p}\)',
            'pilihan_3' => '\(\dfrac{p}{3}\)',
            'pilihan_4' => '\(\dfrac{2}{p}\)',
            'pilihan_5' => '\(\dfrac{1}{3p}\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 3.1]</strong> Gunakan sifat kebalikan basis \(^a\log b = \frac{1}{^b\log a}\):</p>\[ \begin{aligned} ^3\log 8 &= ^3\log 2^3 \\\\ &= 3 \cdot ^3\log 2 \\\\ &= \frac{3}{^2\log 3} \\\\ &= \frac{3}{p} \end{aligned} \]<p>Jadi nilainya adalah <strong>\(\dfrac{3}{p}\)</strong>.</p>',
        ],
        [
            'pertanyaan' => 'Diketahui \(\log 2 = a\) dan \(\log 3 = b\). Nilai dari \(\log 18\) adalah . . .',
            'pilihan_1' => '\(a + 2b\)',
            'pilihan_2' => '\(2a + b\)',
            'pilihan_3' => '\(ab^2\)',
            'pilihan_4' => '\(a + b^2\)',
            'pilihan_5' => '\(2a + 2b\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 3.2]</strong> Faktorkan \(18 = 2 \cdot 3^2\):</p>\[ \begin{aligned} \log 18 &= \log (2 \cdot 3^2) \\\\ &= \log 2 + 2\log 3 \\\\ &= a + 2b \end{aligned} \]<p>Jadi nilainya adalah <strong>\(a + 2b\)</strong>.</p>',
        ],
        [
            'pertanyaan' => 'Jika \(^2\log 3 = a\) dan \(^3\log 5 = b\), maka nilai \(^{15}\log 20\) adalah . . .',
            'pilihan_1' => '\(\dfrac{2 + ab}{a(1 + b)}\)',
            'pilihan_2' => '\(\dfrac{2 + a}{a + b}\)',
            'pilihan_3' => '\(\dfrac{1 + ab}{2 + b}\)',
            'pilihan_4' => '\(\dfrac{2 + b}{a(1 + b)}\)',
            'pilihan_5' => '\(\dfrac{a + 2}{1 + ab}\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 3.3]</strong> Ubah ke basis \(3\) (yang paling sering muncul pada soal):</p>\[ \begin{aligned} ^{15}\log 20 &= \frac{^3\log 20}{^3\log 15} \\\\ &= \frac{^3\log (2^2 \cdot 5)}{^3\log (3 \cdot 5)} \\\\ &= \frac{2 \cdot ^3\log 2 + ^3\log 5}{^3\log 3 + ^3\log 5} \\\\ &= \frac{2\left(\frac{1}{a}\right) + b}{1 + b} \\\\ &= \frac{2 + ab}{a(1 + b)} \end{aligned} \]<p>Jadi jawabannya adalah <strong>\(\dfrac{2 + ab}{a(1 + b)}\)</strong>.</p>',
        ],
        [
            'pertanyaan' => 'Diketahui \(\log 2 = 0{,}3010\) dan \(\log 3 = 0{,}4771\). Nilai dari \(\log 12\) adalah . . .',
            'pilihan_1' => '\(0{,}7781\)',
            'pilihan_2' => '\(0{,}9542\)',
            'pilihan_3' => '\(1{,}0791\)',
            'pilihan_4' => '\(1{,}2552\)',
            'pilihan_5' => '\(1{,}3802\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 3.2]</strong> Uraikan \(12 = 2^2 \cdot 3\):</p>\[ \begin{aligned} \log 12 &= 2\log 2 + \log 3 \\\\ &= 2(0{,}3010) + 0{,}4771 \\\\ &= 0{,}6020 + 0{,}4771 \\\\ &= 1{,}0791 \end{aligned} \]<p>Jadi nilainya adalah <strong>\(1{,}0791\)</strong>.</p>',
        ],
    ],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Aljabar &amp; Fungsi</span>
    <span class="badge bg-info text-dark me-1">Kelas X SMA/SMK</span>
    <span class="badge bg-success">Pertemuan 3 dari 7</span>
  </div>
  <h2 class="fw-bold mb-2">Mengubah Basis Logaritma &amp; Substitusi Variabel</h2>
  <p class="mb-0 text-secondary">Strategi jitu mengubah basis logaritma dengan basis perantara dan menyatakan bentuk logaritma kompleks ke dalam variabel \(p\) dan \(q\).</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 3
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 3.1]</strong> Menggunakan sifat kebalikan basis \({}^a\log b = \dfrac{1}{{}^b\log a}\).</li>
    <li class="mb-1"><strong>[TP 3.2]</strong> Memfaktorkan numerus menjadi bilangan prima untuk menghitung atau menyatakan logaritma dalam variabel.</li>
    <li class="mb-0"><strong>[TP 3.3]</strong> Memilih basis perantara \(c\) yang tepat pada rumus perubahan basis \({}^a\log b = \dfrac{{}^c\log b}{{}^c\log a}\).</li>
  </ol>
</div>

<h2>1. Rumus Perubahan Basis Logaritma</h2>
<div class="math-formula-spotlight text-start">
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">1. Mengubah ke Basis Baru \(c\)</div>
    \[ {}^a\log b = \frac{{}^c\log b}{{}^c\log a} \]
  </div>
  <div>
    <div class="fw-bold text-primary mb-1">2. Sifat Kebalikan Basis &amp; Numerus</div>
    \[ {}^a\log b = \frac{1}{{}^b\log a} \]
  </div>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2"><i class="ti ti-bulb me-1"></i>Trik Memilih Basis Perantara \(c\):</div>
  <p class="mb-0">Lihat angka yang <strong>paling sering muncul</strong> pada informasi yang diketahui di soal (baik sebagai basis maupun numerus). Jadikan angka tersebut sebagai basis \(c\) agar substitusi langsung berjalan cepat tanpa pecahan bertingkat.</p>
</div>

<h2>2. Contoh Soal Terbimbing</h2>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 1 &mdash; Perubahan Basis dengan Variabel [TP 3.3]</div>
  <p class="mb-2">Diketahui \({}^2\log 3 = a\) dan \({}^3\log 5 = b\). Nyatakan \({}^4\log 45\) dalam \(a\) dan \(b\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong> Angka \(3\) muncul di kedua informasi, maka pilih \(c = 3\).</p>
  \[
  \begin{aligned}
  {}^4\log 45 &= \frac{{}^3\log 45}{{}^3\log 4} \\
  &= \frac{{}^3\log (3^2 \cdot 5)}{{}^3\log 2^2} \\
  &= \frac{2 \cdot {}^3\log 3 + {}^3\log 5}{2 \cdot {}^3\log 2} \\
  &= \frac{2 + b}{2 \cdot \frac{1}{a}} \\
  &= \frac{a(2 + b)}{2}
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, \({}^4\log 45 = \dfrac{a(2 + b)}{2}\).</div>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Latih kemampuan mengubah basis dengan mengerjakan <strong>15 Soal Latihan Pertemuan 3</strong> di bawah ini!
</div>
HTML
];
