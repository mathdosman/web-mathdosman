<?php
$meetings[2] = [
    'code' => 'turunan-trigo-p2-aturan-rantai',
    'name' => 'Turunan Trigonometri (Pertemuan 2) - Perkalian, Pembagian & Aturan Rantai',
    'slug' => 'turunan-trigo-p2-aturan-rantai',
    'title' => 'Pertemuan 2: Aturan Perkalian, Pembagian & Aturan Rantai Trigonometri',
    'reading_time' => 10,
    'excerpt' => 'Menurunkan fungsi trigonometri majemuk menggunakan aturan perkalian u*v, pembagian u/v, sudut (ax+b), serta pangkat fungsi trigonometri sin^n(u).',
    'new_questions' => [
        [
            'pertanyaan' => 'Turunan pertama dari \(f(x) = \sin(3x - 5)\) adalah . . .',
            'pilihan_1' => '\(\cos(3x - 5)\)',
            'pilihan_2' => '\(3\cos(3x - 5)\)',
            'pilihan_3' => '\(-3\cos(3x - 5)\)',
            'pilihan_4' => '\(3\sin(3x - 5)\)',
            'pilihan_5' => '\(-3\sin(3x - 5)\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 2.1]</strong> Kalikan turunan \(\sin\) dengan turunan sudut \((3x - 5)\):</p>\[ \begin{aligned} f\'(x) &= \cos(3x - 5) \cdot 3 \\\\ &= 3\cos(3x - 5) \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Turunan pertama dari \(f(x) = \cos(2x^2 + 1)\) adalah . . .',
            'pilihan_1' => '\(-4x\sin(2x^2 + 1)\)',
            'pilihan_2' => '\(4x\sin(2x^2 + 1)\)',
            'pilihan_3' => '\(-\sin(4x)\)',
            'pilihan_4' => '\(-2x\sin(2x^2 + 1)\)',
            'pilihan_5' => '\(4x\cos(2x^2 + 1)\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 2.1]</strong> Gunakan aturan rantai pada sudut \(u = 2x^2 + 1\):</p>\[ \begin{aligned} f\'(x) &= -\sin(2x^2 + 1) \cdot (4x) \\\\ &= -4x\sin(2x^2 + 1) \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Turunan pertama dari \(f(x) = \sin^3(2x)\) adalah . . .',
            'pilihan_1' => '\(3\sin^2(2x)\cos(2x)\)',
            'pilihan_2' => '\(6\sin^2(2x)\cos(2x)\)',
            'pilihan_3' => '\(6\sin^2(2x)\)',
            'pilihan_4' => '\(2\sin^2(2x)\cos(2x)\)',
            'pilihan_5' => '\(-6\sin^2(2x)\cos(2x)\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 2.2]</strong> Turunkan berurutan: pangkat \(\to\) \(\sin\) \(\to\) sudut \(2x\):</p>\[ \begin{aligned} f\'(x) &= 3\sin^2(2x) \cdot \cos(2x) \cdot 2 \\\\ &= 6\sin^2(2x)\cos(2x) \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Turunan pertama dari \(f(x) = \cos^4(3x - \pi)\) adalah . . .',
            'pilihan_1' => '\(12\cos^3(3x - \pi)\sin(3x - \pi)\)',
            'pilihan_2' => '\(-12\cos^3(3x - \pi)\sin(3x - \pi)\)',
            'pilihan_3' => '\(-4\cos^3(3x - \pi)\sin(3x - \pi)\)',
            'pilihan_4' => '\(-12\sin^3(3x - \pi)\)',
            'pilihan_5' => '\(4\cos^3(3x - \pi)\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 2.2]</strong> Turunkan pangkat, \(\cos\), lalu sudut:</p>\[ \begin{aligned} f\'(x) &= 4\cos^3(3x - \pi) \cdot (-\sin(3x - \pi)) \cdot 3 \\\\ &= -12\cos^3(3x - \pi)\sin(3x - \pi) \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Turunan pertama dari \(f(x) = x^2 \sin x\) adalah . . .',
            'pilihan_1' => '\(2x\cos x\)',
            'pilihan_2' => '\(2x\sin x + x^2\cos x\)',
            'pilihan_3' => '\(2x\sin x - x^2\cos x\)',
            'pilihan_4' => '\(x^2\sin x + 2x\cos x\)',
            'pilihan_5' => '\(2x\cos x - x^2\sin x\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 2.3]</strong> Gunakan aturan perkalian \(u\'v + uv\'\):</p>\[ \begin{aligned} f\'(x) &= 2x\sin x + x^2\cos x \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Jika \(f(x) = \sin x \cos x\), maka \(f\'(x)\) dapat disederhanakan menjadi . . .',
            'pilihan_1' => '\(\sin 2x\)',
            'pilihan_2' => '\(\cos 2x\)',
            'pilihan_3' => '\(-\cos 2x\)',
            'pilihan_4' => '\(\dfrac{1}{2}\cos 2x\)',
            'pilihan_5' => '\(2\cos 2x\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 2.3]</strong> Gunakan \(u\'v + uv\'\):</p>\[ \begin{aligned} f\'(x) &= \cos x \cdot \cos x + \sin x \cdot (-\sin x) \\\\ &= \cos^2 x - \sin^2 x \\\\ &= \cos 2x \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Turunan pertama dari \(f(x) = \tan(4x + 1)\) adalah . . .',
            'pilihan_1' => '\(\sec^2(4x + 1)\)',
            'pilihan_2' => '\(4\sec^2(4x + 1)\)',
            'pilihan_3' => '\(-4\sec^2(4x + 1)\)',
            'pilihan_4' => '\(4\csc^2(4x + 1)\)',
            'pilihan_5' => '\(4\sec(4x + 1)\tan(4x + 1)\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 2.1]</strong> Turunkan \(\tan u\) menjadi \(\sec^2 u \cdot u\'\):</p>\[ \begin{aligned} f\'(x) &= 4\sec^2(4x + 1) \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Diketahui \(f(x) = \dfrac{\sin x}{x}\) untuk \(x \neq 0\). Nilai \(f\'(\pi)\) adalah . . .',
            'pilihan_1' => '\(-\dfrac{1}{\pi}\)',
            'pilihan_2' => '\(\dfrac{1}{\pi}\)',
            'pilihan_3' => '\(-\dfrac{1}{\pi^2}\)',
            'pilihan_4' => '\(0\)',
            'pilihan_5' => '\(1\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 2.3]</strong> Gunakan aturan pembagian \(\frac{u\'v - uv\'}{v^2}\):</p>\[ \begin{aligned} f\'(x) &= \frac{x\cos x - \sin x}{x^2} \\\\ f\'(\pi) &= \frac{\pi(-1) - 0}{\pi^2} \\\\ &= -\frac{1}{\pi} \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Jika \(f(x) = \sin^2(2x - \pi)\), maka \(f\'(x)\) ekuivalen dengan . . .',
            'pilihan_1' => '\(\sin(4x - 2\pi)\)',
            'pilihan_2' => '\(2\sin(4x - 2\pi)\)',
            'pilihan_3' => '\(4\sin(2x - \pi)\)',
            'pilihan_4' => '\(2\cos(4x - 2\pi)\)',
            'pilihan_5' => '\(-2\sin(4x - 2\pi)\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 2.2]</strong> Gunakan aturan rantai lalu identitas sudut rangkap \(2\sin A\cos A = \sin 2A\):</p>\[ \begin{aligned} f\'(x) &= 2\sin(2x - \pi)\cos(2x - \pi) \cdot 2 \\\\ &= 2\big(2\sin(2x - \pi)\cos(2x - \pi)\big) \\\\ &= 2\sin(4x - 2\pi) \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Turunan pertama dari \(f(x) = \sqrt{\sin x}\) untuk \(\sin x > 0\) adalah . . .',
            'pilihan_1' => '\(\dfrac{\cos x}{2\sqrt{\sin x}}\)',
            'pilihan_2' => '\(\dfrac{1}{2\sqrt{\sin x}}\)',
            'pilihan_3' => '\(\dfrac{-\cos x}{2\sqrt{\sin x}}\)',
            'pilihan_4' => '\(\dfrac{2\cos x}{\sqrt{\sin x}}\)',
            'pilihan_5' => '\(\dfrac{\sin x}{2\sqrt{\cos x}}\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 2.2]</strong> Tulis \(f(x) = (\sin x)^{\frac{1}{2}}\):</p>\[ \begin{aligned} f\'(x) &= \frac{1}{2}(\sin x)^{-\frac{1}{2}} \cdot \cos x \\\\ &= \frac{\cos x}{2\sqrt{\sin x}} \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Diketahui \(f(x) = \dfrac{1 - \cos x}{1 + \cos x}\). Turunan pertamanya di \(x = \dfrac{\pi}{2}\) adalah . . .',
            'pilihan_1' => '\(1\)',
            'pilihan_2' => '\(2\)',
            'pilihan_3' => '\(-2\)',
            'pilihan_4' => '\(\dfrac{1}{2}\)',
            'pilihan_5' => '\(0\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 2.3]</strong> Gunakan aturan pembagian:</p>\[ \begin{aligned} f\'(x) &= \frac{\sin x(1 + \cos x) - (1 - \cos x)(-\sin x)}{(1 + \cos x)^2} \\\\ &= \frac{2\sin x}{(1 + \cos x)^2} \\\\ f\'\left(\frac{\pi}{2}\right) &= \frac{2(1)}{(1 + 0)^2} = 2 \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Jika \(f(x) = 3\cos(2x) + 4\sin(3x)\), nilai \(f\'(0)\) adalah . . .',
            'pilihan_1' => '\(6\)',
            'pilihan_2' => '\(12\)',
            'pilihan_3' => '\(18\)',
            'pilihan_4' => '\(-6\)',
            'pilihan_5' => '\(0\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 2.1]</strong> Hitung \(f\'(0)\):</p>\[ \begin{aligned} f\'(x) &= -6\sin(2x) + 12\cos(3x) \\\\ f\'(0) &= -6(0) + 12(1) = 12 \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Turunan pertama dari \(f(x) = \sec(5x)\) adalah . . .',
            'pilihan_1' => '\(5\sec(5x)\tan(5x)\)',
            'pilihan_2' => '\(\sec(5x)\tan(5x)\)',
            'pilihan_3' => '\(-5\sec(5x)\tan(5x)\)',
            'pilihan_4' => '\(5\sec^2(5x)\)',
            'pilihan_5' => '\(5\csc(5x)\cot(5x)\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 2.1]</strong> Kalikan turunan \(\sec(5x)\) dengan turunan sudut \(5\):</p>\[ \begin{aligned} f\'(x) &= 5\sec(5x)\tan(5x) \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Diketahui \(f(x) = x\cos(2x)\). Nilai \(f\'\left(\dfrac{\pi}{4}\right)\) adalah . . .',
            'pilihan_1' => '\(-\dfrac{\pi}{2}\)',
            'pilihan_2' => '\(\dfrac{\pi}{2}\)',
            'pilihan_3' => '\(-\dfrac{\pi}{4}\)',
            'pilihan_4' => '\(1 - \dfrac{\pi}{2}\)',
            'pilihan_5' => '\(0\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 2.3]</strong> Gunakan aturan perkalian:</p>\[ \begin{aligned} f\'(x) &= \cos(2x) - 2x\sin(2x) \\\\ f\'\left(\frac{\pi}{4}\right) &= \cos\frac{\pi}{2} - 2\left(\frac{\pi}{4}\right)\sin\frac{\pi}{2} \\\\ &= 0 - \frac{\pi}{2}(1) = -\frac{\pi}{2} \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Turunan pertama dari \(f(x) = \tan^2(3x)\) adalah . . .',
            'pilihan_1' => '\(6\tan(3x)\sec^2(3x)\)',
            'pilihan_2' => '\(2\tan(3x)\sec^2(3x)\)',
            'pilihan_3' => '\(3\tan(3x)\sec^2(3x)\)',
            'pilihan_4' => '\(6\sec^2(3x)\)',
            'pilihan_5' => '\(6\tan^2(3x)\sec(3x)\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 2.2]</strong> Turunkan pangkat, \(\tan\), lalu sudut \(3x\):</p>\[ \begin{aligned} f\'(x) &= 2\tan(3x) \cdot \sec^2(3x) \cdot 3 \\\\ &= 6\tan(3x)\sec^2(3x) \end{aligned} \]',
        ],
    ],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Kalkulus</span>
    <span class="badge bg-info text-dark me-1">Kelas XII SMA</span>
    <span class="badge bg-success">Pertemuan 2 dari 4</span>
  </div>
  <h2 class="fw-bold mb-2">Aturan Perkalian, Pembagian &amp; Aturan Rantai Trigonometri</h2>
  <p class="mb-0 text-secondary">Menguasai penurunan fungsi trigonometri yang memiliki sudut majemuk \(ax+b\), pangkat fungsi \(\sin^n(u)\), serta hasil kali dan hasil bagi dua fungsi.</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 2
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 2.1]</strong> Menentukan turunan fungsi trigonometri dengan sudut berbentuk fungsi \(u(x)\) menggunakan aturan rantai.</li>
    <li class="mb-1"><strong>[TP 2.2]</strong> Menurunkan fungsi trigonometri berpangkat \((\sin^n u, \cos^n u, \tan^n u)\) secara berurutan (pangkat &rarr; fungsi &rarr; sudut).</li>
    <li class="mb-0"><strong>[TP 2.3]</strong> Menerapkan aturan perkalian \(u'v + uv'\) dan pembagian \(\dfrac{u'v - uv'}{v^2}\) pada fungsi trigonometri.</li>
  </ol>
</div>

<h2>1. Aturan Rantai Tiga Lapis</h2>
<div class="math-formula-spotlight text-start">
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">1. Sudut Berfungsi \(u(x)\)</div>
    \[ \big(\sin u\big)' = u' \cos u \qquad \text{dan} \qquad \big(\cos u\big)' = -u' \sin u \]
  </div>
  <div>
    <div class="fw-bold text-primary mb-1">2. Pangkat Fungsi Trigonometri</div>
    \[ \big(\sin^n u\big)' = n \sin^{n-1} u \cdot \cos u \cdot u' \]
  </div>
</div>

<h2>2. Contoh Soal Terbimbing</h2>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 1 &mdash; Aturan Rantai &amp; Sudut Rangkap [TP 2.2]</div>
  <p class="mb-2">Tentukan turunan pertama dari \(f(x) = \sin^2(2x - \pi)\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong> Turunkan pangkat \(2\), lalu \(\sin\), lalu sudut \((2x - \pi)\):</p>
  \[
  \begin{aligned}
  f'(x) &= 2\sin(2x - \pi) \cdot \cos(2x - \pi) \cdot 2 \\
  &= 2 \cdot \big(2\sin(2x - \pi)\cos(2x - \pi)\big) \\
  &= 2\sin(4x - 2\pi)
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, \(f'(x) = 2\sin(4x - 2\pi)\).</div>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Kerjakan <strong>15 Soal Latihan Pertemuan 2</strong> di bawah ini!
</div>
HTML
];
