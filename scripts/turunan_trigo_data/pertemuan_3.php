<?php
$meetings[3] = [
    'code' => 'turunan-trigo-p3-aplikasi',
    'name' => 'Turunan Trigonometri (Pertemuan 3) - Garis Singgung, Naik/Turun & Optimasi',
    'slug' => 'turunan-trigo-p3-aplikasi',
    'title' => 'Pertemuan 3: Aplikasi Turunan Trigonometri (Garis Singgung, Stasioner & Optimasi)',
    'reading_time' => 11,
    'excerpt' => 'Menentukan gradien dan persamaan garis singgung kurva trigonometri, interval fungsi naik/turun, nilai maksimum/minimum, serta masalah optimasi.',
    'new_questions' => [
        [
            'pertanyaan' => 'Gradien garis singgung kurva \(y = 2\sin x + \cos x\) di titik berabsis \(x = \dfrac{\pi}{2}\) adalah . . .',
            'pilihan_1' => '\(-2\)',
            'pilihan_2' => '\(-1\)',
            'pilihan_3' => '\(0\)',
            'pilihan_4' => '\(1\)',
            'pilihan_5' => '\(2\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 3.1]</strong> Gradien \(m = y\'\left(\frac{\pi}{2}\right)\):</p>\[ \begin{aligned} y\' &= 2\cos x - \sin x \\\\ m &= 2\cos\frac{\pi}{2} - \sin\frac{\pi}{2} \\\\ &= 0 - 1 = -1 \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Persamaan garis singgung kurva \(y = \sin 2x\) di titik berabsis \(x = \dfrac{\pi}{4}\) adalah . . .',
            'pilihan_1' => '\(y = 1\)',
            'pilihan_2' => '\(y = 2x\)',
            'pilihan_3' => '\(x = \dfrac{\pi}{4}\)',
            'pilihan_4' => '\(y = x - \dfrac{\pi}{4} + 1\)',
            'pilihan_5' => '\(y = 0\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 3.1]</strong> Titik singgung: \(y\left(\frac{\pi}{4}\right) = \sin\frac{\pi}{2} = 1\). Gradien \(m = 2\cos\frac{\pi}{2} = 0\). Garis bergradien \(0\) melalui \(\left(\frac{\pi}{4}, 1\right)\) adalah \(y = 1\).</p>',
        ],
        [
            'pertanyaan' => 'Persamaan garis singgung kurva \(y = 2\cos x\) di titik \(\left(\dfrac{\pi}{3}, 1\right)\) adalah . . .',
            'pilihan_1' => '\(y - 1 = -\sqrt{3}\left(x - \dfrac{\pi}{3}\right)\)',
            'pilihan_2' => '\(y - 1 = \sqrt{3}\left(x - \dfrac{\pi}{3}\right)\)',
            'pilihan_3' => '\(y - 1 = -\left(x - \dfrac{\pi}{3}\right)\)',
            'pilihan_4' => '\(y + 1 = -\sqrt{3}\left(x - \dfrac{\pi}{3}\right)\)',
            'pilihan_5' => '\(y - 1 = -2\left(x - \dfrac{\pi}{3}\right)\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 3.1]</strong> Hitung gradien \(m = y\'\left(\frac{\pi}{3}\right)\):</p>\[ \begin{aligned} y\' &= -2\sin x \\\\ m &= -2\sin\frac{\pi}{3} = -\sqrt{3} \end{aligned} \]<p>Persamaan garis singgung: \(y - 1 = -\sqrt{3}\left(x - \frac{\pi}{3}\right)\).</p>',
        ],
        [
            'pertanyaan' => 'Untuk \(0 \le x \le 2\pi\), fungsi \(f(x) = \sin x\) naik pada interval . . .',
            'pilihan_1' => '\(0 \lt x \lt \pi\)',
            'pilihan_2' => '\(\dfrac{\pi}{2} \lt x \lt \dfrac{3\pi}{2}\)',
            'pilihan_3' => '\(0 \lt x \lt \dfrac{\pi}{2} \text{ atau } \dfrac{3\pi}{2} \lt x \lt 2\pi\)',
            'pilihan_4' => '\(\pi \lt x \lt 2\pi\)',
            'pilihan_5' => '\(0 \lt x \lt \dfrac{\pi}{2}\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 3.2]</strong> Syarat fungsi naik adalah \(f\'(x) = \cos x > 0\), yaitu di kuadran I dan IV: \(0 \lt x \lt \frac{\pi}{2}\) atau \(\frac{3\pi}{2} \lt x \lt 2\pi\).</p>',
        ],
        [
            'pertanyaan' => 'Pada interval \(0 \le x \le \pi\), fungsi \(f(x) = \cos 2x\) turun pada interval . . .',
            'pilihan_1' => '\(0 \lt x \lt \dfrac{\pi}{4}\)',
            'pilihan_2' => '\(0 \lt x \lt \dfrac{\pi}{2}\)',
            'pilihan_3' => '\(\dfrac{\pi}{2} \lt x \lt \pi\)',
            'pilihan_4' => '\(\dfrac{\pi}{4} \lt x \lt \dfrac{3\pi}{4}\)',
            'pilihan_5' => '\(0 \lt x \lt \pi\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 3.2]</strong> Syarat turun: \(f\'(x) = -2\sin 2x \lt 0 \implies \sin 2x > 0\), sehingga \(0 \lt 2x \lt \pi \implies 0 \lt x \lt \frac{\pi}{2}\).</p>',
        ],
        [
            'pertanyaan' => 'Titik stasioner fungsi \(f(x) = \sin x + \cos x\) pada interval \(0 \le x \le \pi\) terjadi di \(x = \dots\)',
            'pilihan_1' => '\(\dfrac{\pi}{6}\)',
            'pilihan_2' => '\(\dfrac{\pi}{4}\)',
            'pilihan_3' => '\(\dfrac{\pi}{3}\)',
            'pilihan_4' => '\(\dfrac{\pi}{2}\)',
            'pilihan_5' => '\(\dfrac{3\pi}{4}\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 3.3]</strong> Syarat stasioner \(f\'(x) = 0\):</p>\[ \begin{aligned} \cos x - \sin x &= 0 \\\\ \tan x &= 1 \\\\ x &= \frac{\pi}{4} \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Nilai maksimum dari fungsi \(f(x) = 3\sin x + 4\cos x\) adalah . . .',
            'pilihan_1' => '\(3\)',
            'pilihan_2' => '\(4\)',
            'pilihan_3' => '\(5\)',
            'pilihan_4' => '\(7\)',
            'pilihan_5' => '\(25\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 3.3]</strong> Stasioner saat \(3\cos x - 4\sin x = 0 \implies \tan x = \frac{3}{4}\). Nilai maksimumnya \(\sqrt{3^2 + 4^2} = 5\).</p>',
        ],
        [
            'pertanyaan' => 'Nilai minimum dari fungsi \(f(x) = \sin 2x + 3\) adalah . . .',
            'pilihan_1' => '\(1\)',
            'pilihan_2' => '\(2\)',
            'pilihan_3' => '\(3\)',
            'pilihan_4' => '\(4\)',
            'pilihan_5' => '\(-1\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 3.3]</strong> Nilai minimum \(\sin 2x\) adalah \(-1\), sehingga nilai minimum \(f(x) = -1 + 3 = 2\).</p>',
        ],
        [
            'pertanyaan' => 'Pada interval \(0 \le x \le 2\pi\), fungsi \(f(x) = 2\sin x - x\) mencapai titik stasioner saat \(x = \dots\)',
            'pilihan_1' => '\(\dfrac{\pi}{6}\text{ dan }\dfrac{5\pi}{6}\)',
            'pilihan_2' => '\(\dfrac{\pi}{3}\text{ dan }\dfrac{5\pi}{3}\)',
            'pilihan_3' => '\(\dfrac{\pi}{4}\text{ dan }\dfrac{7\pi}{4}\)',
            'pilihan_4' => '\(\dfrac{\pi}{3}\text{ dan }\dfrac{2\pi}{3}\)',
            'pilihan_5' => '\(\dfrac{\pi}{2}\text{ dan }\dfrac{3\pi}{2}\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 3.3]</strong> Syarat stasioner \(f\'(x) = 0\):</p>\[ \begin{aligned} 2\cos x - 1 &= 0 \\\\ \cos x &= \frac{1}{2} \\\\ x = \frac{\pi}{3} \quad &\text{atau} \quad x = \frac{5\pi}{3} \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Nilai maksimum dari \(f(x) = \cos^2 x + \sin x\) adalah . . .',
            'pilihan_1' => '\(1\)',
            'pilihan_2' => '\(\dfrac{5}{4}\)',
            'pilihan_3' => '\(\dfrac{3}{2}\)',
            'pilihan_4' => '\(2\)',
            'pilihan_5' => '\(\dfrac{9}{4}\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 3.3]</strong> Ubah \(\cos^2 x = 1 - \sin^2 x\), sehingga \(f(x) = -\sin^2 x + \sin x + 1\):</p>\[ \begin{aligned} f\'(x) &= -2\sin x\cos x + \cos x = 0 \\\\ \cos x(1 - 2\sin x) &= 0 \end{aligned} \]<p>Saat \(\sin x = \frac{1}{2}\): \(f_{\max} = -\frac{1}{4} + \frac{1}{2} + 1 = \frac{5}{4}\).</p>',
        ],
        [
            'pertanyaan' => 'Tinggi gelombang air laut pada suatu pelabuhan dimodelkan dengan \(h(t) = 3 + 1{,}5\sin\left(\dfrac{\pi}{6}t\right)\) meter. Kecepatan naik permukaan air saat \(t = 0\) adalah . . .',
            'pilihan_1' => '\(\dfrac{\pi}{4}\text{ m/jam}\)',
            'pilihan_2' => '\(\dfrac{\pi}{2}\text{ m/jam}\)',
            'pilihan_3' => '\(\dfrac{\pi}{6}\text{ m/jam}\)',
            'pilihan_4' => '\(\dfrac{3\pi}{4}\text{ m/jam}\)',
            'pilihan_5' => '\(1{,}5\text{ m/jam}\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 3.4]</strong> Laju perubahan adalah \(h\'(t)\):</p>\[ \begin{aligned} h\'(t) &= 1{,}5 \cdot \frac{\pi}{6}\cos\left(\frac{\pi}{6}t\right) \\\\ h\'(0) &= \frac{\pi}{4}\cos 0 = \frac{\pi}{4}\text{ m/jam} \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Kurva \(y = \tan x - 2x\) mempunyai garis singgung mendatar (\(m = 0\)) pada interval \(0 \le x \lt \dfrac{\pi}{2}\) di titik berabsis . . .',
            'pilihan_1' => '\(\dfrac{\pi}{6}\)',
            'pilihan_2' => '\(\dfrac{\pi}{4}\)',
            'pilihan_3' => '\(\dfrac{\pi}{3}\)',
            'pilihan_4' => '\(0\)',
            'pilihan_5' => '\(\dfrac{\pi}{12}\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 3.1]</strong> Syarat garis singgung mendatar \(y\' = 0\):</p>\[ \begin{aligned} \sec^2 x - 2 &= 0 \\\\ \cos^2 x &= \frac{1}{2} \implies \cos x = \frac{1}{2}\sqrt{2} \\\\ x &= \frac{\pi}{4} \end{aligned} \]',
        ],
        [
            'pertanyaan' => 'Nilai minimum lokal dari fungsi \(f(x) = x + \cos 2x\) pada interval \(0 \lt x \lt \pi\) terjadi saat \(x = \dots\)',
            'pilihan_1' => '\(\dfrac{\pi}{12}\)',
            'pilihan_2' => '\(\dfrac{\pi}{6}\)',
            'pilihan_3' => '\(\dfrac{\pi}{4}\)',
            'pilihan_4' => '\(\dfrac{5\pi}{12}\)',
            'pilihan_5' => '\(\dfrac{\pi}{2}\)',
            'jawaban_benar' => 4,
            'penyelesaian' => '<p><strong>[TP 3.3]</strong> \(f\'(x) = 1 - 2\sin 2x = 0 \implies \sin 2x = \frac{1}{2}\), sehingga \(2x = \frac{\pi}{6}\) atau \(\frac{5\pi}{6}\). Uji turunan kedua \(f\'\'(x) = -4\cos 2x\): untuk \(x = \frac{5\pi}{12}\), \(f\'\' > 0\) (minimum lokal).</p>',
        ],
        [
            'pertanyaan' => 'Sebuah talang air berpenampang trapesium memiliki luas penampang \(L(\theta) = 16\sin\theta(1 + \cos\theta)\) untuk \(0 \lt \theta \lt \dfrac{\pi}{2}\). Sudut \(\theta\) agar luas penampang maksimum adalah . . .',
            'pilihan_1' => '\(30^\circ\)',
            'pilihan_2' => '\(45^\circ\)',
            'pilihan_3' => '\(60^\circ\)',
            'pilihan_4' => '\(75^\circ\)',
            'pilihan_5' => '\(90^\circ\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 3.4]</strong> Turunkan \(L(\theta)\) terhadap \(\theta\):</p>\[ \begin{aligned} L\'(\theta) &= 16\big(\cos\theta(1+\cos\theta) - \sin^2\theta\big) = 0 \\\\ 2\cos^2\theta + \cos\theta - 1 &= 0 \\\\ (2\cos\theta - 1)(\cos\theta + 1) &= 0 \end{aligned} \]<p>Diperoleh \(\cos\theta = \frac{1}{2} \implies \theta = 60^\circ\).</p>',
        ],
        [
            'pertanyaan' => 'Jika garis singgung kurva \(y = a\sin x + \cos x\) di \(x = 0\) sejajar dengan garis \(y = 3x + 5\), maka nilai \(a\) adalah . . .',
            'pilihan_1' => '\(1\)',
            'pilihan_2' => '\(2\)',
            'pilihan_3' => '\(3\)',
            'pilihan_4' => '\(4\)',
            'pilihan_5' => '\(5\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 3.1]</strong> Sejajar berarti gradien \(m = 3\):</p>\[ \begin{aligned} y\'(0) &= a\cos 0 - \sin 0 = 3 \\\\ a &= 3 \end{aligned} \]',
        ],
    ],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Kalkulus</span>
    <span class="badge bg-info text-dark me-1">Kelas XII SMA</span>
    <span class="badge bg-success">Pertemuan 3 dari 4</span>
  </div>
  <h2 class="fw-bold mb-2">Aplikasi Turunan Trigonometri: Garis Singgung, Stasioner &amp; Optimasi</h2>
  <p class="mb-0 text-secondary">Penerapan turunan pertama dan kedua fungsi trigonometri untuk menentukan persamaan garis singgung, selang kemonotonan, nilai optimum, dan masalah terapan.</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 3
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 3.1]</strong> Menentukan gradien dan persamaan garis singgung kurva trigonometri di suatu titik.</li>
    <li class="mb-1"><strong>[TP 3.2]</strong> Menentukan interval fungsi naik (\(f'(x) > 0\)) dan fungsi turun (\(f'(x) \lt 0\)) pada selang sudut tertentu.</li>
    <li class="mb-1"><strong>[TP 3.3]</strong> Menentukan titik stasioner, nilai maksimum, dan nilai minimum fungsi trigonometri.</li>
    <li class="mb-0"><strong>[TP 3.4]</strong> Memecahkan masalah optimasi dan laju perubahan fungsi trigonometri.</li>
  </ol>
</div>

<h2>1. Syarat Kemonotonan &amp; Stasioner</h2>
<div class="math-formula-spotlight text-start">
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">1. Gradien Garis Singgung</div>
    \[ m = f'(x_1) \implies y - y_1 = m(x - x_1) \]
  </div>
  <div>
    <div class="fw-bold text-primary mb-1">2. Fungsi Naik, Turun &amp; Stasioner</div>
    \[ \text{Naik: } f'(x) > 0, \quad \text{Turun: } f'(x) \lt 0, \quad \text{Stasioner: } f'(x) = 0 \]
  </div>
</div>

<h2>2. Contoh Soal Terbimbing</h2>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 1 &mdash; Titik Stasioner Fungsi Trigonometri [TP 3.3]</div>
  <p class="mb-2">Tentukan titik stasioner \(f(x) = \sin x + \cos x\) pada interval \(0 \le x \le \pi\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong></p>
  \[
  \begin{aligned}
  f'(x) &= 0 \\
  \cos x - \sin x &= 0 \\
  \sin x &= \cos x \\
  \tan x &= 1 \\
  x &= \frac{\pi}{4}
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, titik stasionernya terjadi di \(x = \dfrac{\pi}{4}\).</div>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Uji pemahamanmu pada <strong>15 Soal Latihan Pertemuan 3</strong> di bawah ini!
</div>
HTML
];
