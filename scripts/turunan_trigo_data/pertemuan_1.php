<?php
$meetings[1] = [
    'code' => 'turunan-trigo-p1-dasar',
    'name' => 'Turunan Trigonometri (Pertemuan 1) - Turunan Dasar 6 Fungsi',
    'slug' => 'turunan-trigo-p1-dasar',
    'title' => 'Pertemuan 1: Turunan Dasar 6 Fungsi Trigonometri & Aturan Kelinieran',
    'reading_time' => 9,
    'excerpt' => 'Menguasai rumus turunan dasar sinus, kosinus, tangen, kotangen, sekan, dan kosekan beserta aturan penjumlahan dan kelipatan konstanta.',
    'new_questions' => [
        [
            'pertanyaan' => 'Turunan pertama dari fungsi \(f(x) = 3\sin x - 2\cos x\) adalah . . .',
            'pilihan_1' => '\(3\cos x - 2\sin x\)',
            'pilihan_2' => '\(3\cos x + 2\sin x\)',
            'pilihan_3' => '\(-3\cos x + 2\sin x\)',
            'pilihan_4' => '\(-3\cos x - 2\sin x\)',
            'pilihan_5' => '\(3\sin x + 2\cos x\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 1.1]</strong> Gunakan \((\sin x)\' = \cos x\) dan \((\cos x)\' = -\sin x\):</p>\[ \begin{aligned} f\'(x) &= 3\cos x - 2(-\sin x) \\\\ &= 3\cos x + 2\sin x \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Jika \(f(x) = 4\cos x + 5\tan x\), maka \(f\'(x)\) adalah . . .',
            'pilihan_1' => '\(-4\sin x + 5\sec^2 x\)',
            'pilihan_2' => '\(4\sin x + 5\sec^2 x\)',
            'pilihan_3' => '\(-4\sin x - 5\sec^2 x\)',
            'pilihan_4' => '\(-4\sin x + 5\csc^2 x\)',
            'pilihan_5' => '\(4\sin x + 5\cot x\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 1.1]</strong> Turunan \(\cos x\) adalah \(-\sin x\) dan turunan \(\tan x\) adalah \(\sec^2 x\):</p>\[ \begin{aligned} f\'(x) &= -4\sin x + 5\sec^2 x \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Diketahui \(f(x) = 2\sin x + \cos x\). Nilai dari \(f\'\left(\dfrac{\pi}{3}\right)\) adalah . . .',
            'pilihan_1' => '\(1 - \dfrac{1}{2}\sqrt{3}\)',
            'pilihan_2' => '\(1 + \dfrac{1}{2}\sqrt{3}\)',
            'pilihan_3' => '\(\sqrt{3} - \dfrac{1}{2}\)',
            'pilihan_4' => '\(\dfrac{1}{2} - \sqrt{3}\)',
            'pilihan_5' => '\(\dfrac{3}{2}\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 1.3]</strong> Cari \(f\'(x)\) lalu substitusi \(x = \frac{\pi}{3}\):</p>\[ \begin{aligned} f\'(x) &= 2\cos x - \sin x \\\\ f\'\left(\frac{\pi}{3}\right) &= 2\cos\frac{\pi}{3} - \sin\frac{\pi}{3} \\\\ &= 2\left(\frac{1}{2}\right) - \frac{1}{2}\sqrt{3} \\\\ &= 1 - \frac{1}{2}\sqrt{3} \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Turunan pertama dari \(f(x) = 3\cot x - 4\sec x\) adalah . . .',
            'pilihan_1' => '\(3\csc^2 x - 4\sec x \tan x\)',
            'pilihan_2' => '\(-3\csc^2 x - 4\sec x \tan x\)',
            'pilihan_3' => '\(-3\csc^2 x + 4\sec x \tan x\)',
            'pilihan_4' => '\(-3\sec^2 x - 4\csc x \cot x\)',
            'pilihan_5' => '\(3\csc x \cot x - 4\sec^2 x\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 1.2]</strong> Gunakan \((\cot x)\' = -\csc^2 x\) dan \((\sec x)\' = \sec x \tan x\):</p>\[ \begin{aligned} f\'(x) &= -3\csc^2 x - 4\sec x \tan x \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Jika \(y = 5\csc x + 2x^3\), maka \(\dfrac{dy}{dx}\) adalah . . .',
            'pilihan_1' => '\(-5\csc x \cot x + 6x^2\)',
            'pilihan_2' => '\(5\csc x \cot x + 6x^2\)',
            'pilihan_3' => '\(-5\csc^2 x + 6x^2\)',
            'pilihan_4' => '\(-5\sec x \tan x + 6x^2\)',
            'pilihan_5' => '\(5\sec x \tan x + 6x^2\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 1.2]</strong> Turunan \(\csc x\) adalah \(-\csc x \cot x\):</p>\[ \begin{aligned} \frac{dy}{dx} &= -5\csc x \cot x + 6x^2 \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Diketahui \(f(x) = \tan x - \sin x\). Nilai \(f\'(0)\) adalah . . .',
            'pilihan_1' => '\(-1\)',
            'pilihan_2' => '\(0\)',
            'pilihan_3' => '\(1\)',
            'pilihan_4' => '\(2\)',
            'pilihan_5' => '\(-2\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 1.3]</strong> Hitung \(f\'(0)\):</p>\[ \begin{aligned} f\'(x) &= \sec^2 x - \cos x \\\\ f\'(0) &= \sec^2 0 - \cos 0 \\\\ &= 1 - 1 = 0 \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Jika \(f(x) = \sin x + \cos x\), maka nilai \(f\'\left(\dfrac{\pi}{2}\right)\) adalah . . .',
            'pilihan_1' => '\(-2\)',
            'pilihan_2' => '\(-1\)',
            'pilihan_3' => '\(0\)',
            'pilihan_4' => '\(1\)',
            'pilihan_5' => '\(2\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 1.3]</strong> Hitung \(f\'\left(\frac{\pi}{2}\right)\):</p>\[ \begin{aligned} f\'(x) &= \cos x - \sin x \\\\ f\'\left(\frac{\pi}{2}\right) &= \cos\frac{\pi}{2} - \sin\frac{\pi}{2} \\\\ &= 0 - 1 = -1 \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Turunan pertama dari \(f(x) = 3x^2 - 4\sin x + \cos x\) adalah . . .',
            'pilihan_1' => '\(6x - 4\cos x - \sin x\)',
            'pilihan_2' => '\(6x + 4\cos x - \sin x\)',
            'pilihan_3' => '\(6x - 4\cos x + \sin x\)',
            'pilihan_4' => '\(3x - 4\cos x - \sin x\)',
            'pilihan_5' => '\(6x + 4\cos x + \sin x\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 1.1]</strong> Turunkan suku demi suku:</p>\[ \begin{aligned} f\'(x) &= 6x - 4\cos x - \sin x \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Diketahui \(f(x) = 2\sec x - \tan x\). Nilai dari \(f\'\left(\dfrac{\pi}{4}\right)\) adalah . . .',
            'pilihan_1' => '\(2\sqrt{2} - 2\)',
            'pilihan_2' => '\(2\sqrt{2} - 1\)',
            'pilihan_3' => '\(\sqrt{2} - 2\)',
            'pilihan_4' => '\(2 - 2\sqrt{2}\)',
            'pilihan_5' => '\(2\sqrt{2} + 2\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 1.3]</strong> Substitusikan \(x = \frac{\pi}{4}\) (\(\sec\frac{\pi}{4} = \sqrt{2}\), \(\tan\frac{\pi}{4} = 1\)):</p>\[ \begin{aligned} f\'(x) &= 2\sec x \tan x - \sec^2 x \\\\ f\'\left(\frac{\pi}{4}\right) &= 2(\sqrt{2})(1) - (\sqrt{2})^2 \\\\ &= 2\sqrt{2} - 2 \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Jika \(f(x) = \dfrac{\sin x + \cos x}{\cos x}\) untuk \(\cos x \neq 0\), maka \(f\'(x)\) adalah . . .',
            'pilihan_1' => '\(\sec^2 x\)',
            'pilihan_2' => '\(-\csc^2 x\)',
            'pilihan_3' => '\(\sec x \tan x\)',
            'pilihan_4' => '\(\cos^2 x\)',
            'pilihan_5' => '\(1 + \sec^2 x\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 1.1]</strong> Sederhanakan fungsi terlebih dahulu sebelum diturunkan:</p>\[ \begin{aligned} f(x) &= \frac{\sin x}{\cos x} + \frac{\cos x}{\cos x} = \tan x + 1 \\\\ f\'(x) &= \sec^2 x \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Jika \(f(x) = a\sin x + b\cos x\) dengan \(f\'(0) = 3\) dan \(f\'\left(\dfrac{\pi}{2}\right) = -2\), maka nilai \(a + b\) adalah . . .',
            'pilihan_1' => '\(1\)',
            'pilihan_2' => '\(3\)',
            'pilihan_3' => '\(5\)',
            'pilihan_4' => '\(-1\)',
            'pilihan_5' => '\(-5\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 1.3]</strong> \(f\'(x) = a\cos x - b\sin x\):</p>\[ \begin{aligned} f\'(0) &= a(1) - b(0) = a = 3 \\\\ f\'\left(\frac{\pi}{2}\right) &= a(0) - b(1) = -b = -2 \implies b = 2 \end{aligned} \]<p>Jadi \(a + b = 3 + 2 = 5\).</p>',
        ],
        [
            'pertanyaan' => 'Turunan pertama dari \(f(x) = \dfrac{1}{\sin x} + \dfrac{1}{\cos x}\) adalah . . .',
            'pilihan_1' => '\(-\csc x \cot x + \sec x \tan x\)',
            'pilihan_2' => '\(\csc x \cot x + \sec x \tan x\)',
            'pilihan_3' => '\(-\csc^2 x + \sec^2 x\)',
            'pilihan_4' => '\(-\csc x \cot x - \sec x \tan x\)',
            'pilihan_5' => '\(\sec x \tan x - \csc^2 x\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 1.2]</strong> Ubah ke \(\csc x + \sec x\):</p>\[ \begin{aligned} f(x) &= \csc x + \sec x \\\\ f\'(x) &= -\csc x \cot x + \sec x \tan x \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Diketahui \(f(x) = 4\sin x - 2\sqrt{3}\cos x\). Nilai \(f\'\left(\dfrac{\pi}{6}\right)\) adalah . . .',
            'pilihan_1' => '\(\sqrt{3}\)',
            'pilihan_2' => '\(2\sqrt{3}\)',
            'pilihan_3' => '\(3\sqrt{3}\)',
            'pilihan_4' => '\(4\sqrt{3}\)',
            'pilihan_5' => '\(0\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 1.3]</strong> Hitung \(f\'\left(\frac{\pi}{6}\right)\):</p>\[ \begin{aligned} f\'(x) &= 4\cos x + 2\sqrt{3}\sin x \\\\ f\'\left(\frac{\pi}{6}\right) &= 4\left(\frac{1}{2}\sqrt{3}\right) + 2\sqrt{3}\left(\frac{1}{2}\right) \\\\ &= 2\sqrt{3} + \sqrt{3} = 3\sqrt{3} \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Jika \(f(x) = \sin x + 2\cos x\), maka nilai \(f(x) + f\'\'(x)\) adalah . . .',
            'pilihan_1' => '\(0\)',
            'pilihan_2' => '\(2\sin x\)',
            'pilihan_3' => '\(4\cos x\)',
            'pilihan_4' => '\(-2\cos x\)',
            'pilihan_5' => '\(2(\sin x + 2\cos x)\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 1.1]</strong> Hitung turunan kedua:</p>\[ \begin{aligned} f\'(x) &= \cos x - 2\sin x \\\\ f\'\'(x) &= -\sin x - 2\cos x = -f(x) \end{aligned} \]<p>Maka \(f(x) + f\'\'(x) = 0\).</p>',
        ],
        [
            'pertanyaan' => 'Turunan pertama dari \(f(x) = \dfrac{\sin^2 x + \cos^2 x}{1} + 2\cot x\) adalah . . .',
            'pilihan_1' => '\(-2\csc^2 x\)',
            'pilihan_2' => '\(2\csc^2 x\)',
            'pilihan_3' => '\(1 - 2\csc^2 x\)',
            'pilihan_4' => '\(-2\sec^2 x\)',
            'pilihan_5' => '\(2\sin x \cos x - 2\csc^2 x\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 1.2]</strong> Karena \(\sin^2 x + \cos^2 x = 1\), maka \(f(x) = 1 + 2\cot x\):</p>\[ \begin{aligned} f\'(x) &= 0 + 2(-\csc^2 x) \\\\ &= -2\csc^2 x \end{aligned} \]',
        ],
    ],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Kalkulus</span>
    <span class="badge bg-info text-dark me-1">Kelas XII SMA</span>
    <span class="badge bg-success">Pertemuan 1 dari 4</span>
  </div>
  <h2 class="fw-bold mb-2">Turunan Dasar 6 Fungsi Trigonometri &amp; Aturan Kelinieran</h2>
  <p class="mb-0 text-secondary">Mengenal enam rumus baku turunan fungsi trigonometri (\(\sin, \cos, \tan, \cot, \sec, \csc\)) dan cara menghitung nilainya pada sudut istimewa.</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 1
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 1.1]</strong> Menentukan turunan pertama fungsi \(\sin x\), \(\cos x\), dan \(\tan x\) beserta kombinasi linearnya.</li>
    <li class="mb-1"><strong>[TP 1.2]</strong> Menentukan turunan pertama fungsi \(\cot x\), \(\sec x\), dan \(\csc x\).</li>
    <li class="mb-0"><strong>[TP 1.3]</strong> Menghitung nilai \(f'(c)\) pada sudut-sudut istimewa trigonometri.</li>
  </ol>
</div>

<h2>1. Enam Rumus Baku Turunan Trigonometri</h2>
<div class="math-formula-spotlight text-start">
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">1. Turunan Sinus &amp; Kosinus</div>
    \[ (\sin x)' = \cos x \qquad \text{dan} \qquad (\cos x)' = -\sin x \]
  </div>
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">2. Turunan Tangen &amp; Kotangen</div>
    \[ (\tan x)' = \sec^2 x \qquad \text{dan} \qquad (\cot x)' = -\csc^2 x \]
  </div>
  <div>
    <div class="fw-bold text-primary mb-1">3. Turunan Sekan &amp; Kosekan</div>
    \[ (\sec x)' = \sec x \tan x \qquad \text{dan} \qquad (\csc x)' = -\csc x \cot x \]
  </div>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2"><i class="ti ti-bulb me-1"></i>Trik Hafalan Cepat Tanda Minus:</div>
  <p class="mb-0">Semua fungsi yang berawalan huruf <strong>"co"</strong> (\(\cos x\), \(\cot x\), \(\csc x\)) hasil turunannya selalu bertanda <strong>negatif (\(-\))</strong>.</p>
</div>

<h2>2. Contoh Soal Terbimbing</h2>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 1 &mdash; Menentukan Nilai Turunan di Sudut Istimewa [TP 1.3]</div>
  <p class="mb-2">Diketahui \(f(x) = 2\sin x + \cos x\). Tentukan nilai \(f'\left(\dfrac{\pi}{3}\right)\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong></p>
  \[
  \begin{aligned}
  f'(x) &= 2\cos x - \sin x \\
  f'\left(\frac{\pi}{3}\right) &= 2\cos\frac{\pi}{3} - \sin\frac{\pi}{3} \\
  &= 2\left(\frac{1}{2}\right) - \frac{1}{2}\sqrt{3} \\
  &= 1 - \frac{1}{2}\sqrt{3}
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, nilai \(f'\left(\dfrac{\pi}{3}\right) = 1 - \dfrac{1}{2}\sqrt{3}\).</div>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Uji pemahamanmu pada <strong>15 Soal Latihan Pertemuan 1</strong> di bawah ini!
</div>
HTML
];
