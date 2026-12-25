<?php
$meetings[4] = [
    'code' => 'logaritma-p4-persamaan-dasar',
    'name' => 'Logaritma (Pertemuan 4) - Persamaan Logaritma Dasar & Uji Numerus',
    'slug' => 'logaritma-p4-persamaan-dasar',
    'title' => 'Pertemuan 4: Persamaan Logaritma Dasar & Uji Syarat Numerus',
    'reading_time' => 10,
    'excerpt' => 'Menyelesaikan persamaan logaritma dasar, menyamakan basis logaritma, serta menguji syarat numerus agar tidak terjebak akar asing.',
    'question_ids' => [403, 405, 406, 407, 408, 983],
    'new_questions' => [
        [
            'pertanyaan' => 'Nilai \(x\) yang memenuhi persamaan \(^2\log (2x - 5) = 3\) adalah . . .',
            'pilihan_1' => '\(\dfrac{11}{2}\)',
            'pilihan_2' => '\(6\)',
            'pilihan_3' => '\(\dfrac{13}{2}\)',
            'pilihan_4' => '\(7\)',
            'pilihan_5' => '\(8\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 4.1]</strong> Ubah ke bentuk eksponen dan uji syarat numerus:</p>\[ \begin{aligned} 2x - 5 &= 2^3 \\\\ 2x - 5 &= 8 \\\\ 2x &= 13 \\\\ x &= \frac{13}{2} \end{aligned} \]<p>Cek syarat numerus: \(2\left(\frac{13}{2}\right) - 5 = 8 > 0\) (memenuhi).</p>',
        ],
        [
            'pertanyaan' => 'Himpunan penyelesaian dari \(\log (x^2 - 6x) = \log 16\) adalah . . .',
            'pilihan_1' => '\(\{-2, 8\}\)',
            'pilihan_2' => '\(\{2, -8\}\)',
            'pilihan_3' => '\(\{8\}\)',
            'pilihan_4' => '\(\{-2\}\)',
            'pilihan_5' => '\(\{2, 8\}\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 4.2]</strong> Samakan numerus kedua ruas:</p>\[ \begin{aligned} x^2 - 6x &= 16 \\\\ x^2 - 6x - 16 &= 0 \\\\ (x - 8)(x + 2) &= 0 \\\\ x = 8 \quad &\text{atau} \quad x = -2 \end{aligned} \]<p>Cek numerus: untuk \(x = 8\) dan \(x = -2\), nilai \(x^2 - 6x = 16 > 0\), sehingga keduanya memenuhi.</p>',
        ],
        [
            'pertanyaan' => 'Nilai \(x\) yang memenuhi persamaan \(^2\log (x - 2) + ^2\log (x - 3) = 1\) adalah . . .',
            'pilihan_1' => '\(1\)',
            'pilihan_2' => '\(2\)',
            'pilihan_3' => '\(3\)',
            'pilihan_4' => '\(4\)',
            'pilihan_5' => '\(5\)',
            'jawaban_benar' => 4,
            'penyelesaian' => '<p><strong>[TP 4.3]</strong> Gabungkan penjumlahan logaritma lalu uji syarat \(x - 3 > 0\):</p>\[ \begin{aligned} ^2\log ((x - 2)(x - 3)) &= ^2\log 2 \\\\ x^2 - 5x + 6 &= 2 \\\\ x^2 - 5x + 4 &= 0 \\\\ (x - 4)(x - 1) &= 0 \end{aligned} \]<p>Uji syarat numerus (\(x > 3\)): \(x = 1\) ditolak karena \(1 - 3 = -2 \lt 0\), sedangkan \(x = 4\) memenuhi.</p>',
        ],
        [
            'pertanyaan' => 'Nilai \(x\) yang memenuhi persamaan \(^5\log (3x - 1) = ^5\log (x + 7)\) adalah . . .',
            'pilihan_1' => '\(2\)',
            'pilihan_2' => '\(3\)',
            'pilihan_3' => '\(4\)',
            'pilihan_4' => '\(5\)',
            'pilihan_5' => '\(6\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 4.2]</strong> Samakan numerus:</p>\[ \begin{aligned} 3x - 1 &= x + 7 \\\\ 2x &= 8 \\\\ x &= 4 \end{aligned} \]<p>Uji numerus: \(3(4) - 1 = 11 > 0\) dan \(4 + 7 = 11 > 0\) (memenuhi).</p>',
        ],
        [
            'pertanyaan' => 'Penyelesaian persamaan \(^3\log (x + 4) - ^3\log (x - 2) = 1\) adalah . . .',
            'pilihan_1' => '\(3\)',
            'pilihan_2' => '\(4\)',
            'pilihan_3' => '\(5\)',
            'pilihan_4' => '\(6\)',
            'pilihan_5' => '\(8\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 4.3]</strong> Ubah pengurangan menjadi pembagian numerus:</p>\[ \begin{aligned} ^3\log \left(\frac{x + 4}{x - 2}\right) &= ^3\log 3 \\\\ \frac{x + 4}{x - 2} &= 3 \\\\ x + 4 &= 3x - 6 \\\\ 2x &= 10 \\\\ x &= 5 \end{aligned} \]<p>Uji numerus: \(5 + 4 > 0\) dan \(5 - 2 > 0\) (memenuhi).</p>',
        ],
        [
            'pertanyaan' => 'Nilai \(x\) yang memenuhi persamaan \(^4\log (x + 5) = ^2\log 3\) adalah . . .',
            'pilihan_1' => '\(2\)',
            'pilihan_2' => '\(4\)',
            'pilihan_3' => '\(5\)',
            'pilihan_4' => '\(6\)',
            'pilihan_5' => '\(9\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 4.2]</strong> Samakan basis menjadi \(4\):</p>\[ \begin{aligned} ^4\log (x + 5) &= ^{2^2}\log 3^2 \\\\ ^4\log (x + 5) &= ^4\log 9 \\\\ x + 5 &= 9 \\\\ x &= 4 \end{aligned} \]<p>Uji numerus: \(4 + 5 = 9 > 0\) (memenuhi).</p>',
        ],
        [
            'pertanyaan' => 'Jika \(^2\log (x^2 - 2x) = 3\), maka jumlah semua nilai \(x\) yang memenuhi adalah . . .',
            'pilihan_1' => '\(-2\)',
            'pilihan_2' => '\(0\)',
            'pilihan_3' => '\(2\)',
            'pilihan_4' => '\(4\)',
            'pilihan_5' => '\(6\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 4.1]</strong> Ubah ke bentuk eksponen:</p>\[ \begin{aligned} x^2 - 2x &= 2^3 \\\\ x^2 - 2x - 8 &= 0 \\\\ (x - 4)(x + 2) &= 0 \end{aligned} \]<p>Diperoleh \(x = 4\) dan \(x = -2\) (keduanya membuat \(x^2 - 2x = 8 > 0\)). Jumlahnya \(4 + (-2) = 2\).</p>',
        ],
        [
            'pertanyaan' => 'Nilai \(x\) yang memenuhi \(\log (2x + 10) = 2\) adalah . . .',
            'pilihan_1' => '\(35\)',
            'pilihan_2' => '\(40\)',
            'pilihan_3' => '\(45\)',
            'pilihan_4' => '\(50\)',
            'pilihan_5' => '\(55\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 4.1]</strong> Ingat bahwa \(\log\) berarti basis \(10\):</p>\[ \begin{aligned} 2x + 10 &= 10^2 \\\\ 2x + 10 &= 100 \\\\ 2x &= 90 \\\\ x &= 45 \end{aligned} \]<p>Uji numerus: \(2(45) + 10 = 100 > 0\) (memenuhi).</p>',
        ],
        [
            'pertanyaan' => 'Jika \(^3\log (^2\log (x + 1)) = 1\), maka nilai \(x\) adalah . . .',
            'pilihan_1' => '\(5\)',
            'pilihan_2' => '\(7\)',
            'pilihan_3' => '\(8\)',
            'pilihan_4' => '\(9\)',
            'pilihan_5' => '\(26\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 4.1]</strong> Buka logaritma dari luar ke dalam:</p>\[ \begin{aligned} ^2\log (x + 1) &= 3^1 = 3 \\\\ x + 1 &= 2^3 = 8 \\\\ x &= 7 \end{aligned} \]<p>Jadi nilai \(x = 7\).</p>',
        ],
    ],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Aljabar &amp; Fungsi</span>
    <span class="badge bg-info text-dark me-1">Kelas X SMA/SMK</span>
    <span class="badge bg-success">Pertemuan 4 dari 7</span>
  </div>
  <h2 class="fw-bold mb-2">Persamaan Logaritma Dasar &amp; Uji Syarat Numerus</h2>
  <p class="mb-0 text-secondary">Menyelesaikan persamaan logaritma dengan menyamakan basis serta membiasakan uji syarat numerus agar terhindar dari jawaban jebakan (akar asing).</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 4
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 4.1]</strong> Menyelesaikan persamaan bentuk \({}^a\log f(x) = c\) dengan mengubah ke bentuk eksponen \(f(x) = a^c\).</li>
    <li class="mb-1"><strong>[TP 4.2]</strong> Menyelesaikan persamaan bentuk \({}^a\log f(x) = {}^a\log g(x)\) dengan menyamakan numerus.</li>
    <li class="mb-0"><strong>[TP 4.3]</strong> Menguji syarat numerus (\(f(x) > 0\) dan \(g(x) > 0\)) untuk menyaring penyelesaian yang sah.</li>
  </ol>
</div>

<h2>1. Aturan Persamaan Logaritma Dasar</h2>
<div class="math-formula-spotlight text-start">
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">1. Bentuk \({}^a\log f(x) = c\)</div>
    \[ {}^a\log f(x) = c \implies f(x) = a^c \quad (\text{syarat } f(x) > 0) \]
  </div>
  <div>
    <div class="fw-bold text-primary mb-1">2. Bentuk \({}^a\log f(x) = {}^a\log g(x)\)</div>
    \[ {}^a\log f(x) = {}^a\log g(x) \implies f(x) = g(x) \quad (\text{syarat } f(x) > 0, \; g(x) > 0) \]
  </div>
</div>

<h2>2. Contoh Soal Terbimbing (Wajib Uji Numerus)</h2>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 1 &mdash; Menghindari Akar Asing [TP 4.3]</div>
  <p class="mb-2">Tentukan himpunan penyelesaian dari \({}^2\log (x - 2) + {}^2\log (x - 3) = 1\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong></p>
  \[
  \begin{aligned}
  {}^2\log \big((x - 2)(x - 3)\big) &= {}^2\log 2 \\
  x^2 - 5x + 6 &= 2 \\
  x^2 - 5x + 4 &= 0 \\
  (x - 4)(x - 1) &= 0 \\
  x = 4 \quad &\text{atau} \quad x = 1
  \end{aligned}
  \]
  <p class="mb-1"><strong>Uji syarat numerus (\(x - 2 > 0\) dan \(x - 3 > 0\)):</strong></p>
  <ul>
    <li>Untuk \(x = 1\): \(1 - 3 = -2 \lt 0\) &rarr; <strong>ditolak</strong>.</li>
    <li>Untuk \(x = 4\): \(4 - 2 = 2 > 0\) dan \(4 - 3 = 1 > 0\) &rarr; <strong>memenuhi</strong>.</li>
  </ul>
  <div class="math-final-answer">Jadi, himpunan penyelesaiannya adalah \(\{4\}\).</div>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Uji ketelitianmu dalam memeriksa syarat numerus pada <strong>15 Soal Latihan Pertemuan 4</strong> di bawah ini!
</div>
HTML
];
