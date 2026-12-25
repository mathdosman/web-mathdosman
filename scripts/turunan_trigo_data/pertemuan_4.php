<?php
$meetings[4] = [
    'code' => 'turunan-trigo-p4-bedah-20-soal-utbk',
    'name' => 'Turunan Trigonometri (Pertemuan 4) - Bedah 20 Soal UTBK & SBMPTN',
    'slug' => 'turunan-trigo-p4-bedah-20-soal-utbk',
    'title' => 'Pertemuan 4: Bedah 20 Soal UTBK, SBMPTN & SNBT Turunan Trigonometri',
    'reading_time' => 15,
    'excerpt' => 'Kumpulan dan pembahasan lengkap 20 soal UTBK, SBMPTN, dan SNBT topik Turunan Fungsi Trigonometri lengkap dengan tahun ujian dan kutipan sumber.',
    'new_questions' => [
        [
            'pertanyaan' => '<strong>[SBMPTN 2018 — Matematika Saintek]</strong> Jika \(f(x) = \sin^2(3x)\), maka turunan pertama \(f\'(x)\) adalah . . .',
            'pilihan_1' => '\(3\sin(6x)\)',
            'pilihan_2' => '\(6\sin(6x)\)',
            'pilihan_3' => '\(3\sin(3x)\)',
            'pilihan_4' => '\(6\cos(6x)\)',
            'pilihan_5' => '\(2\sin(3x)\cos(3x)\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 4.1]</strong> Gunakan aturan rantai dan identitas \(2\sin A\cos A = \sin 2A\):</p>\[ \begin{aligned} f\'(x) &= 2\sin(3x)\cos(3x) \cdot 3 \\\\ &= 3 \cdot \big(2\sin(3x)\cos(3x)\big) \\\\ &= 3\sin(6x) \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2018 (Mathcyber1997.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2019 — TKA Saintek]</strong> Diketahui \(f(x) = \cos(2x - \pi) + \sin(2x)\). Nilai \(f\'\left(\dfrac{\pi}{4}\right)\) adalah . . .',
            'pilihan_1' => '\(-2\)',
            'pilihan_2' => '\(0\)',
            'pilihan_3' => '\(2\)',
            'pilihan_4' => '\(4\)',
            'pilihan_5' => '\(-4\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 4.1]</strong> Turunkan lalu substitusi \(x = \frac{\pi}{4}\):</p>\[ \begin{aligned} f\'(x) &= -2\sin(2x - \pi) + 2\cos(2x) \\\\ f\'\left(\frac{\pi}{4}\right) &= -2\sin\left(-\frac{\pi}{2}\right) + 2\cos\left(\frac{\pi}{2}\right) \\\\ &= -2(-1) + 0 = 2 \end{aligned} \]<p>Jadi nilainya adalah <strong>\(2\)</strong>.</p><p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2019 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2017 — TKD Saintek]</strong> Turunan pertama dari \(f(x) = \dfrac{\sin x}{1 + \cos x}\) adalah . . .',
            'pilihan_1' => '\(\dfrac{1}{1 + \cos x}\)',
            'pilihan_2' => '\(\dfrac{-1}{1 + \cos x}\)',
            'pilihan_3' => '\(\dfrac{1}{1 - \cos x}\)',
            'pilihan_4' => '\(\dfrac{\cos x}{1 + \cos x}\)',
            'pilihan_5' => '\(\dfrac{2}{1 + \cos x}\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 4.1]</strong> Gunakan aturan pembagian dan \(\sin^2 x + \cos^2 x = 1\):</p>\[ \begin{aligned} f\'(x) &= \frac{\cos x(1 + \cos x) - \sin x(-\sin x)}{(1 + \cos x)^2} \\\\ &= \frac{\cos x + \cos^2 x + \sin^2 x}{(1 + \cos x)^2} \\\\ &= \frac{1 + \cos x}{(1 + \cos x)^2} \\\\ &= \frac{1}{1 + \cos x} \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2017 (Mathcyber1997.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2021 — TKA Saintek]</strong> Jika \(f(x) = x^2 \cos(3x)\), maka nilai \(f\'(0)\) adalah . . .',
            'pilihan_1' => '\(-3\)',
            'pilihan_2' => '\(0\)',
            'pilihan_3' => '\(1\)',
            'pilihan_4' => '\(2\)',
            'pilihan_5' => '\(3\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 4.1]</strong> Gunakan aturan perkalian:</p>\[ \begin{aligned} f\'(x) &= 2x\cos(3x) - 3x^2\sin(3x) \\\\ f\'(0) &= 0 - 0 = 0 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2021 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2022 — TKA Saintek]</strong> Persamaan garis singgung kurva \(y = \tan x\) di titik berabsis \(x = \dfrac{\pi}{4}\) adalah . . .',
            'pilihan_1' => '\(y - 1 = 2\left(x - \dfrac{\pi}{4}\right)\)',
            'pilihan_2' => '\(y - 1 = \sqrt{2}\left(x - \dfrac{\pi}{4}\right)\)',
            'pilihan_3' => '\(y + 1 = 2\left(x - \dfrac{\pi}{4}\right)\)',
            'pilihan_4' => '\(y - 1 = \left(x - \dfrac{\pi}{4}\right)\)',
            'pilihan_5' => '\(y - 2 = 2\left(x - \dfrac{\pi}{4}\right)\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 4.2]</strong> Titik singgung \(\left(\frac{\pi}{4}, 1\right)\) dan gradien \(m = \sec^2\frac{\pi}{4} = 2\):</p>\[ \begin{aligned} y - 1 &= 2\left(x - \frac{\pi}{4}\right) \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2022 (TKA Saintek)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2016 — TKD Saintek]</strong> Nilai maksimum dari fungsi \(f(x) = 2\sin x + \cos 2x\) pada interval \(0 \le x \le \pi\) adalah . . .',
            'pilihan_1' => '\(1\)',
            'pilihan_2' => '\(\dfrac{3}{2}\)',
            'pilihan_3' => '\(2\)',
            'pilihan_4' => '\(\dfrac{5}{2}\)',
            'pilihan_5' => '\(3\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 4.3]</strong> Ubah \(\cos 2x = 1 - 2\sin^2 x\), sehingga \(f(x) = -2\sin^2 x + 2\sin x + 1\):</p>\[ \begin{aligned} f\'(x) &= -4\sin x\cos x + 2\cos x = 0 \\\\ 2\cos x(1 - 2\sin x) &= 0 \end{aligned} \]<p>Saat \(\sin x = \frac{1}{2}\): \(f = -2\left(\frac{1}{4}\right) + 2\left(\frac{1}{2}\right) + 1 = \frac{3}{2}\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2016 (Mathcyber1997.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2019 — TKA Saintek]</strong> Pada interval \(0 \lt x \lt \pi\), fungsi \(f(x) = \sin 2x\) turun pada interval . . .',
            'pilihan_1' => '\(0 \lt x \lt \dfrac{\pi}{4}\)',
            'pilihan_2' => '\(\dfrac{\pi}{4} \lt x \lt \dfrac{3\pi}{4}\)',
            'pilihan_3' => '\(\dfrac{\pi}{2} \lt x \lt \pi\)',
            'pilihan_4' => '\(\dfrac{3\pi}{4} \lt x \lt \pi\)',
            'pilihan_5' => '\(0 \lt x \lt \dfrac{\pi}{2}\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 4.2]</strong> Syarat turun \(f\'(x) = 2\cos 2x \lt 0\):</p>\[ \begin{aligned} \frac{\pi}{2} \lt 2x &\lt \frac{3\pi}{2} \\\\ \frac{\pi}{4} \lt x &\lt \frac{3\pi}{4} \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2019 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2015 — TKD Saintek]</strong> Jika \(f(x) = \sin^3 x + \cos^3 x\), nilai \(f\'\left(\dfrac{\pi}{2}\right)\) adalah . . .',
            'pilihan_1' => '\(-3\)',
            'pilihan_2' => '\(-1\)',
            'pilihan_3' => '\(0\)',
            'pilihan_4' => '\(1\)',
            'pilihan_5' => '\(3\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 4.1]</strong> Turunkan kedua suku:</p>\[ \begin{aligned} f\'(x) &= 3\sin^2 x\cos x - 3\cos^2 x\sin x \\\\ f\'\left(\frac{\pi}{2}\right) &= 3(1)^2(0) - 3(0)^2(1) = 0 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2015 (TKD Saintek)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2021 — TKA Saintek]</strong> Nilai dari \(\lim_{h \to 0} \dfrac{\sin(x + h) - \sin x}{h}\) di \(x = \dfrac{\pi}{3}\) adalah . . .',
            'pilihan_1' => '\(\dfrac{1}{2}\)',
            'pilihan_2' => '\(\dfrac{1}{2}\sqrt{2}\)',
            'pilihan_3' => '\(\dfrac{1}{2}\sqrt{3}\)',
            'pilihan_4' => '\(1\)',
            'pilihan_5' => '\(0\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 4.4]</strong> Limit tersebut adalah definisi \((\sin x)\' = \cos x\):</p>\[ \begin{aligned} \cos\frac{\pi}{3} &= \frac{1}{2} \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2021 (Mathcyber1997.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2018 — TKD Saintek]</strong> Jika \(f(x) = \cos^2 x - \sin^2 x\), maka \(f\'\left(\dfrac{\pi}{4}\right)\) adalah . . .',
            'pilihan_1' => '\(-2\)',
            'pilihan_2' => '\(-1\)',
            'pilihan_3' => '\(0\)',
            'pilihan_4' => '\(1\)',
            'pilihan_5' => '\(2\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 4.1]</strong> Sederhanakan \(f(x) = \cos 2x\):</p>\[ \begin{aligned} f\'(x) &= -2\sin 2x \\\\ f\'\left(\frac{\pi}{4}\right) &= -2\sin\frac{\pi}{2} = -2 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2018 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2022 — TKA Saintek]</strong> Nilai minimum dari \(f(x) = \sqrt{3}\sin x - \cos x\) adalah . . .',
            'pilihan_1' => '\(-2\)',
            'pilihan_2' => '\(-\sqrt{3}\)',
            'pilihan_3' => '\(-1\)',
            'pilihan_4' => '\(1\)',
            'pilihan_5' => '\(2\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 4.3]</strong> Nilai minimum \(a\sin x + b\cos x\) adalah \(-\sqrt{a^2 + b^2}\):</p>\[ \begin{aligned} f_{\min} &= -\sqrt{(\sqrt{3})^2 + (-1)^2} \\\\ &= -\sqrt{3 + 1} = -2 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2022 (TKA Saintek)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2020 — TKA Saintek]</strong> Turunan kedua dari \(f(x) = \sin(3x)\) adalah . . .',
            'pilihan_1' => '\(9\sin(3x)\)',
            'pilihan_2' => '\(-9\sin(3x)\)',
            'pilihan_3' => '\(-3\sin(3x)\)',
            'pilihan_4' => '\(9\cos(3x)\)',
            'pilihan_5' => '\(-9\cos(3x)\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 4.1]</strong> Turunkan dua kali berturut-turut:</p>\[ \begin{aligned} f\'(x) &= 3\cos(3x) \\\\ f\'\'(x) &= -9\sin(3x) \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2020 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2017 — TKD Saintek]</strong> Jika \(y = \sec^2 x - \tan^2 x\), maka nilai \(\dfrac{dy}{dx}\) adalah . . .',
            'pilihan_1' => '\(0\)',
            'pilihan_2' => '\(1\)',
            'pilihan_3' => '\(2\sec^2 x \tan x\)',
            'pilihan_4' => '\(-2\sec^2 x \tan x\)',
            'pilihan_5' => '\(\sec x \tan x\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 4.1]</strong> Gunakan identitas \(\sec^2 x - \tan^2 x = 1\), sehingga \(y = 1\) (konstanta) dan turunannya \(0\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2017 (Mathcyber1997.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2019 — TKA Saintek]</strong> Gradien garis singgung kurva \(y = \dfrac{\cos x}{1 + \sin x}\) di \(x = 0\) adalah . . .',
            'pilihan_1' => '\(-2\)',
            'pilihan_2' => '\(-1\)',
            'pilihan_3' => '\(0\)',
            'pilihan_4' => '\(1\)',
            'pilihan_5' => '\(2\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 4.2]</strong> Gunakan aturan pembagian:</p>\[ \begin{aligned} y\' &= \frac{-\sin x(1 + \sin x) - \cos x(\cos x)}{(1 + \sin x)^2} \\\\ &= \frac{-\sin x - 1}{(1 + \sin x)^2} \\\\ &= -\frac{1}{1 + \sin x} \\\\ y\'(0) &= -\frac{1}{1 + 0} = -1 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2019 (TKA Saintek)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2016 — TKD Saintek]</strong> Fungsi \(f(x) = x - 2\sin x\) pada interval \(0 \lt x \lt \pi\) mencapai nilai minimum di \(x = \dots\)',
            'pilihan_1' => '\(\dfrac{\pi}{6}\)',
            'pilihan_2' => '\(\dfrac{\pi}{4}\)',
            'pilihan_3' => '\(\dfrac{\pi}{3}\)',
            'pilihan_4' => '\(\dfrac{\pi}{2}\)',
            'pilihan_5' => '\(\dfrac{2\pi}{3}\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 4.3]</strong> \(f\'(x) = 1 - 2\cos x = 0 \implies \cos x = \frac{1}{2} \implies x = \frac{\pi}{3}\). Uji turunan kedua: \(f\'\'(x) = 2\sin x > 0\) (minimum).</p><p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2016 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2021 — TKA Saintek]</strong> Jika \(f(x) = \tan(2x)\), maka nilai \(f\'\left(\dfrac{\pi}{8}\right)\) adalah . . .',
            'pilihan_1' => '\(2\)',
            'pilihan_2' => '\(4\)',
            'pilihan_3' => '\(6\)',
            'pilihan_4' => '\(8\)',
            'pilihan_5' => '\(1\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 4.1]</strong> Turunkan \(\tan(2x)\) lalu substitusi \(x = \frac{\pi}{8}\):</p>\[ \begin{aligned} f\'(x) &= 2\sec^2(2x) \\\\ f\'\left(\frac{\pi}{8}\right) &= 2\sec^2\left(\frac{\pi}{4}\right) \\\\ &= 2(\sqrt{2})^2 = 4 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2021 (Mathcyber1997.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK-SNBT 2023 — Pengetahuan Kuantitatif]</strong> Nilai dari \(\lim_{x \to 0} \dfrac{\sin 4x + \tan 2x}{3x}\) (dengan aturan L\'Hopital / turunan) adalah . . .',
            'pilihan_1' => '\(1\)',
            'pilihan_2' => '\(\dfrac{4}{3}\)',
            'pilihan_3' => '\(2\)',
            'pilihan_4' => '\(3\)',
            'pilihan_5' => '\(6\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 4.4]</strong> Turunkan pembilang dan penyebut terhadap \(x\) (L\'Hopital):</p>\[ \begin{aligned} \lim_{x \to 0} \frac{4\cos 4x + 2\sec^2 2x}{3} &= \frac{4(1) + 2(1)}{3} \\\\ &= \frac{6}{3} = 2 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Pola Pengetahuan Kuantitatif UTBK-SNBT 2023</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2018 — TKD Saintek]</strong> Jika \(f(x) = \sin(\cos x)\), maka \(f\'(x)\) adalah . . .',
            'pilihan_1' => '\(\cos(\cos x)\)',
            'pilihan_2' => '\(-\sin x \cdot \cos(\cos x)\)',
            'pilihan_3' => '\(\sin x \cdot \cos(\cos x)\)',
            'pilihan_4' => '\(-\cos(\sin x)\)',
            'pilihan_5' => '\(\cos(\sin x)\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 4.1]</strong> Gunakan aturan rantai komposisi:</p>\[ \begin{aligned} f\'(x) &= \cos(\cos x) \cdot (-\sin x) \\\\ &= -\sin x \cdot \cos(\cos x) \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2018 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2022 — TKA Saintek]</strong> Garis normal kurva \(y = 2\sin x\) di titik berabsis \(x = \dfrac{\pi}{3}\) memiliki gradien . . .',
            'pilihan_1' => '\(-1\)',
            'pilihan_2' => '\(-\dfrac{1}{2}\)',
            'pilihan_3' => '\(1\)',
            'pilihan_4' => '\(2\)',
            'pilihan_5' => '\(-\sqrt{3}\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 4.2]</strong> Gradien garis singgung \(m_s = 2\cos\frac{\pi}{3} = 1\), maka gradien garis normal \(m_n = -\frac{1}{m_s} = -1\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2022 (TKA Saintek)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK-SNBT 2024 — Penalaran Matematika]</strong> Suatu bandul berayun dengan simpangan \(y(t) = 10\cos(2t)\text{ cm}\). Kecepatan maksimum bandul tersebut adalah . . .',
            'pilihan_1' => '\(5\text{ cm/s}\)',
            'pilihan_2' => '\(10\text{ cm/s}\)',
            'pilihan_3' => '\(15\text{ cm/s}\)',
            'pilihan_4' => '\(20\text{ cm/s}\)',
            'pilihan_5' => '\(40\text{ cm/s}\)',
            'jawaban_benar' => 4,
            'penyelesaian' => '<p><strong>[TP 4.4]</strong> Kecepatan \(v(t) = y\'(t) = -20\sin(2t)\). Nilai maksimum lajunya adalah \(|-20| = 20\text{ cm/s}\).</p><p class="small text-muted mb-0"><em>Sumber: Pola Penalaran Matematika UTBK-SNBT 2024</em></p>',
        ],
    ],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Kalkulus</span>
    <span class="badge bg-warning text-dark me-1">UTBK / SBMPTN / SNBT</span>
    <span class="badge bg-success">Pertemuan 4 dari 4</span>
  </div>
  <h2 class="fw-bold mb-2">Bedah 20 Soal UTBK, SBMPTN &amp; SNBT Turunan Trigonometri</h2>
  <p class="mb-0 text-secondary">Pembahasan strategis 20 soal asli dan pola UTBK, SBMPTN, serta SNBT topik Turunan Fungsi Trigonometri lengkap dengan tahun ujian dan kutipan sumber.</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 4
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 4.1]</strong> Menyelesaikan soal aturan rantai, perkalian, pembagian, dan identitas trigonometri pada turunan tingkat UTBK.</li>
    <li class="mb-1"><strong>[TP 4.2]</strong> Menentukan garis singgung, garis normal, dan interval naik/turun fungsi trigonometri.</li>
    <li class="mb-1"><strong>[TP 4.3]</strong> Menentukan nilai maksimum/minimum fungsi trigonometri majemuk.</li>
    <li class="mb-0"><strong>[TP 4.4]</strong> Menerapkan turunan trigonometri pada aturan L'Hopital dan model gerak harmonik sederhana.</li>
  </ol>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-book me-2 fs-5"></i>Kutipan &amp; Referensi Sumber Soal
  </div>
  <ul class="mb-0 ps-3 small">
    <li>Arsip Soal Asli SBMPTN (2015–2018), UTBK-SBMPTN (2019–2022), dan UTBK-SNBT (2023–2024) Subtes TKA Saintek &amp; Pengetahuan Kuantitatif.</li>
    <li><strong>Mathcyber1997.com</strong> — <em>Soal dan Pembahasan Turunan Fungsi Trigonometri</em> (<a href="https://mathcyber1997.com" target="_blank" rel="noopener noreferrer">mathcyber1997.com</a>).</li>
    <li><strong>Defantri.com</strong> — <em>Soal Turunan Fungsi Trigonometri Matematika SMA dan Pembahasan</em> (<a href="https://www.defantri.com" target="_blank" rel="noopener noreferrer">defantri.com</a>).</li>
  </ul>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Uji kemampuanmu dengan mengerjakan <strong>20 Soal UTBK-SBMPTN-SNBT Turunan Trigonometri</strong> di bawah ini!
</div>
HTML
];
