<?php
$meetings[1] = [
    'code' => 'logaritma-p1-konsep-dasar',
    'name' => 'Logaritma (Pertemuan 1) - Konsep Dasar, Syarat & Nilai Logaritma',
    'slug' => 'logaritma-p1-konsep-dasar',
    'title' => 'Pertemuan 1: Konsep Dasar Logaritma, Syarat Basis & Numerus',
    'reading_time' => 8,
    'excerpt' => 'Memahami logaritma sebagai invers dari eksponen, syarat mutlak basis dan numerus, serta menghitung nilai logaritma dasar.',
    'question_ids' => [387, 388, 391, 393, 402, 404, 861],
    'new_questions' => [
        [
            'pertanyaan' => 'Bentuk logaritma yang ekuivalen dengan \(5^3 = 125\) adalah . . .',
            'pilihan_1' => '\(^3\log 125 = 5\)',
            'pilihan_2' => '\(^5\log 125 = 3\)',
            'pilihan_3' => '\(^{125}\log 5 = 3\)',
            'pilihan_4' => '\(^5\log 3 = 125\)',
            'pilihan_5' => '\(^3\log 5 = 125\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 1.1]</strong> Berdasarkan definisi \(a^c = b \iff ^a\log b = c\):</p>\[ \begin{aligned} 5^3 = 125 &\iff ^5\log 125 = 3 \end{aligned} \]<p>Jadi jawabannya adalah <strong>\(^5\log 125 = 3\)</strong>.</p>',
        ],
        [
            'pertanyaan' => 'Nilai dari \(^2\log 32 + ^3\log 27 - ^5\log 1\) adalah . . .',
            'pilihan_1' => '\(6\)',
            'pilihan_2' => '\(7\)',
            'pilihan_3' => '\(8\)',
            'pilihan_4' => '\(9\)',
            'pilihan_5' => '\(10\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 1.3]</strong> Hitung masing-masing suku:</p>\[ \begin{aligned} ^2\log 32 &= ^2\log 2^5 = 5 \\\\ ^3\log 27 &= ^3\log 3^3 = 3 \\\\ ^5\log 1 &= 0 \end{aligned} \]<p>Maka \(5 + 3 - 0 = 8\).</p>',
        ],
        [
            'pertanyaan' => 'Nilai dari \(\log 1.000 + \log 0{,}01\) adalah . . .',
            'pilihan_1' => '\(-1\)',
            'pilihan_2' => '\(0\)',
            'pilihan_3' => '\(1\)',
            'pilihan_4' => '\(2\)',
            'pilihan_5' => '\(5\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 1.3]</strong> Ingat bahwa \(\log x\) berarti basis \(10\):</p>\[ \begin{aligned} \log 1.000 + \log 0{,}01 &= \log 10^3 + \log 10^{-2} \\\\ &= 3 + (-2) \\\\ &= 1 \end{aligned} \]<p>Jadi nilainya adalah <strong>\(1\)</strong>.</p>',
        ],
        [
            'pertanyaan' => 'Nilai dari \(^2\log \dfrac{1}{16}\) adalah . . .',
            'pilihan_1' => '\(-4\)',
            'pilihan_2' => '\(-2\)',
            'pilihan_3' => '\(\dfrac{1}{4}\)',
            'pilihan_4' => '\(2\)',
            'pilihan_5' => '\(4\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 1.3]</strong> Ubah \(\frac{1}{16}\) menjadi pangkat basis \(2\):</p>\[ \begin{aligned} ^2\log \frac{1}{16} &= ^2\log 2^{-4} \\\\ &= -4 \end{aligned} \]<p>Jadi nilainya adalah <strong>\(-4\)</strong>.</p>',
        ],
        [
            'pertanyaan' => 'Agar bentuk \(^a\log (x - 4)\) terdefinisi pada bilangan real, syarat yang harus dipenuhi oleh \(x\) adalah . . .',
            'pilihan_1' => '\(x \gt 0\)',
            'pilihan_2' => '\(x \ge 4\)',
            'pilihan_3' => '\(x \gt 4\)',
            'pilihan_4' => '\(x \lt 4\)',
            'pilihan_5' => '\(x \neq 4\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 1.2]</strong> Syarat numerus logaritma harus lebih besar dari nol:</p>\[ \begin{aligned} x - 4 &\gt 0 \\\\ x &\gt 4 \end{aligned} \]<p>Jadi syaratnya adalah <strong>\(x \gt 4\)</strong>.</p>',
        ],
        [
            'pertanyaan' => 'Jika \(^3\log x = 4\), maka nilai \(x\) adalah . . .',
            'pilihan_1' => '\(12\)',
            'pilihan_2' => '\(27\)',
            'pilihan_3' => '\(64\)',
            'pilihan_4' => '\(81\)',
            'pilihan_5' => '\(243\)',
            'jawaban_benar' => 4,
            'penyelesaian' => '<p><strong>[TP 1.4]</strong> Ubah ke bentuk eksponen:</p>\[ \begin{aligned} ^3\log x = 4 &\iff x = 3^4 \\\\ x &= 81 \end{aligned} \]<p>Jadi nilai \(x = 81\).</p>',
        ],
        [
            'pertanyaan' => 'Nilai dari \(^9\log 27\) adalah . . .',
            'pilihan_1' => '\(\dfrac{2}{3}\)',
            'pilihan_2' => '\(\dfrac{3}{2}\)',
            'pilihan_3' => '\(2\)',
            'pilihan_4' => '\(3\)',
            'pilihan_5' => '\(\dfrac{1}{3}\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 1.3]</strong> Ubah basis dan numerus ke bilangan pokok \(3\):</p>\[ \begin{aligned} ^9\log 27 &= ^{3^2}\log 3^3 \\\\ &= \frac{3}{2} \cdot ^3\log 3 \\\\ &= \frac{3}{2} \end{aligned} \]<p>Jadi nilainya adalah <strong>\(\dfrac{3}{2}\)</strong>.</p>',
        ],
        [
            'pertanyaan' => 'Nilai dari \(^{\frac{1}{2}}\log 8\) adalah . . .',
            'pilihan_1' => '\(-3\)',
            'pilihan_2' => '\(-2\)',
            'pilihan_3' => '\(-\dfrac{1}{3}\)',
            'pilihan_4' => '\(2\)',
            'pilihan_5' => '\(3\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 1.3]</strong> Ubah \(\frac{1}{2} = 2^{-1}\) dan \(8 = 2^3\):</p>\[ \begin{aligned} ^{\frac{1}{2}}\log 8 &= ^{2^{-1}}\log 2^3 \\\\ &= \frac{3}{-1} \cdot ^2\log 2 \\\\ &= -3 \end{aligned} \]<p>Jadi nilainya adalah <strong>\(-3\)</strong>.</p>',
        ],
    ],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Aljabar &amp; Fungsi</span>
    <span class="badge bg-info text-dark me-1">Kelas X SMA/SMK</span>
    <span class="badge bg-success">Pertemuan 1 dari 7</span>
  </div>
  <h2 class="fw-bold mb-2">Konsep Dasar Logaritma, Syarat Basis &amp; Numerus</h2>
  <p class="mb-0 text-secondary">Memahami logaritma sebagai kebalikan (invers) dari eksponen, syarat agar logaritma terdefinisi, serta cara cepat menentukan nilai logaritma dasar.</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 1
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 1.1]</strong> Mengubah bentuk eksponen \(a^c = b\) menjadi bentuk logaritma \({}^a\log b = c\) dan sebaliknya.</li>
    <li class="mb-1"><strong>[TP 1.2]</strong> Mengidentifikasi syarat terdefinisinya logaritma pada basis (\(a > 0, a \neq 1\)) dan numerus (\(b > 0\)).</li>
    <li class="mb-1"><strong>[TP 1.3]</strong> Menghitung nilai logaritma dasar termasuk basis \(10\) (\(\log b\)), numerus pecahan, dan pangkat negatif.</li>
    <li class="mb-0"><strong>[TP 1.4]</strong> Menentukan nilai variabel sederhana pada bentuk \({}^a\log x = c\).</li>
  </ol>
</div>

<h2>1. Pengertian Logaritma (Invers Eksponen)</h2>
<p>Jika pada eksponen kita mencari hasil perpangkatan (\(2^3 = 8\)), maka pada <strong>logaritma</strong> kita mencari nilai <strong>pangkatnya</strong> (\(2\) pangkat berapa agar hasilnya \(8\)? Jawabnya \(3\)).</p>

<div class="math-formula-spotlight text-start">
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">1. Definisi Logaritma</div>
    \[ a^c = b \iff {}^a\log b = c \]
  </div>
  <div>
    <div class="fw-bold text-primary mb-1">2. Syarat Mutlak Terdefinisi</div>
    \[ a > 0, \quad a \neq 1, \quad \text{dan} \quad b > 0 \]
  </div>
</div>

<ul>
  <li><strong>\(a\)</strong> disebut <strong>basis</strong> (bilangan pokok). Jika basis tidak ditulis (\(\log b\)), artinya basis bernilai <strong>\(10\)</strong>.</li>
  <li><strong>\(b\)</strong> disebut <strong>numerus</strong> (bilangan yang dicari logaritmanya, wajib positif).</li>
  <li><strong>Nilai Khusus:</strong> \({}^a\log 1 = 0\) dan \({}^a\log a = 1\).</li>
</ul>

<h2>2. Contoh Soal Terbimbing</h2>

<div class="math-example-card mb-3">
  <div class="fw-bold text-primary mb-2">Contoh 1 &mdash; Mengonversi Eksponen ke Logaritma [TP 1.1]</div>
  <p class="mb-2">Nyatakan \(3^4 = 81\) dan \(2^{-3} = \dfrac{1}{8}\) ke dalam bentuk logaritma.</p>
  <p class="mb-1"><strong>Penyelesaian:</strong></p>
  \[
  \begin{aligned}
  3^4 = 81 &\iff {}^3\log 81 = 4 \\
  2^{-3} = \frac{1}{8} &\iff {}^2\log \frac{1}{8} = -3
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, bentuk logaritmanya adalah \({}^3\log 81 = 4\) dan \({}^2\log \frac{1}{8} = -3\).</div>
</div>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 2 &mdash; Menentukan Nilai Logaritma Dasar [TP 1.3]</div>
  <p class="mb-2">Hitunglah nilai dari \({}^2\log 16 + \log 100 - {}^5\log 1\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong></p>
  \[
  \begin{aligned}
  {}^2\log 16 + \log 100 - {}^5\log 1 &= {}^2\log 2^4 + {}^{10}\log 10^2 - 0 \\
  &= 4 + 2 - 0 \\
  &= 6
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, nilainya adalah \(6\).</div>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Uji pemahamanmu dengan mengerjakan <strong>15 Soal Latihan Pertemuan 1</strong> di bawah ini!
</div>
HTML
];
