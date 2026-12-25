<?php
$meetings[7] = [
    'code' => 'integral-p7-bedah-20-soal-utbk',
    'name' => 'Integral (Pertemuan 7) - Bedah 20 Soal UTBK, SBMPTN & SNBT',
    'slug' => 'integral-p7-bedah-20-soal-utbk',
    'title' => 'Pertemuan 7: Bedah 20 Soal UTBK, SBMPTN & SNBT Integral (2015–2024)',
    'reading_time' => 15,
    'excerpt' => 'Kumpulan dan pembahasan lengkap 20 soal UTBK, SBMPTN, dan SNBT topik Integral lengkap dengan tahun ujian, trik sifat integral tentu, dan kutipan sumber.',
    'question_ids' => [],
    'new_questions' => [
        [
            'pertanyaan' => '<strong>[SBMPTN 2018 — Matematika Dasar]</strong> Jika \(\displaystyle \int_{-1}^3 f(x)\,dx = 6\) dan \(\displaystyle \int_3^5 f(x)\,dx = 4\), maka nilai \(\displaystyle \int_{-1}^5 \big(2f(x) + 1\big)\,dx\) adalah . . .',
            'pilihan_1' => '\(20\)',
            'pilihan_2' => '\(22\)',
            'pilihan_3' => '\(24\)',
            'pilihan_4' => '\(26\)',
            'pilihan_5' => '\(28\)',
            'jawaban_benar' => 4,
            'penyelesaian' => '<p><strong>[TP 7.1]</strong> Gunakan sifat penjumlahan interval:</p>\[ \begin{aligned} \int_{-1}^5 f(x)\,dx &= 6 + 4 = 10 \\\\ \int_{-1}^5 \big(2f(x) + 1\big)\,dx &= 2(10) + \Big[x\Big]_{-1}^5 \\\\ &= 20 + (5 - (-1)) \\\\ &= 26 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2018 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2019 — TKA Saintek]</strong> Diketahui \(\displaystyle \int_0^2 \big(3x^2 - 2x + a\big)\,dx = 10\). Nilai \(a\) yang memenuhi adalah . . .',
            'pilihan_1' => '\(1\)',
            'pilihan_2' => '\(2\)',
            'pilihan_3' => '\(3\)',
            'pilihan_4' => '\(4\)',
            'pilihan_5' => '\(5\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 7.1]</strong> Hitung integral tentu:</p>\[ \begin{aligned} \Big[x^3 - x^2 + ax\Big]_0^2 &= 10 \\\\ (8 - 4 + 2a) - 0 &= 10 \\\\ 4 + 2a &= 10 \\\\ 2a &= 6 \implies a = 3 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2019 (Mathcyber1997.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2017 — TKD Saintek]</strong> Nilai dari \(\displaystyle \int_{-2}^2 \left(x^3\sqrt{x^2 + 1} + 3x^2\right) dx\) adalah . . .',
            'pilihan_1' => '\(8\)',
            'pilihan_2' => '\(12\)',
            'pilihan_3' => '\(16\)',
            'pilihan_4' => '\(24\)',
            'pilihan_5' => '\(32\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 7.2]</strong> Suku \(x^3\sqrt{x^2+1}\) adalah fungsi ganjil pada batas simetris \([-2, 2]\) sehingga integralnya \(0\):</p>\[ \begin{aligned} \int_{-2}^2 3x^2\,dx &= \Big[x^3\Big]_{-2}^2 \\\\ &= 8 - (-8) = 16 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2017 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2021 — TKA Saintek]</strong> Diketahui \(f(x)\) adalah fungsi genap dan \(\displaystyle \int_0^3 f(x)\,dx = 5\). Nilai dari \(\displaystyle \int_{-3}^3 \big(f(x) + 2x\big)\,dx\) adalah . . .',
            'pilihan_1' => '\(5\)',
            'pilihan_2' => '\(10\)',
            'pilihan_3' => '\(15\)',
            'pilihan_4' => '\(20\)',
            'pilihan_5' => '\(25\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 7.2]</strong> Untuk fungsi genap \(\int_{-3}^3 f(x)\,dx = 2\int_0^3 f(x)\,dx = 10\), sedangkan \(\int_{-3}^3 2x\,dx = 0\) (fungsi ganjil). Jadi hasilnya \(10\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2021 (Mathcyber1997.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2016 — Matematika Dasar]</strong> Nilai dari \(\displaystyle \int_0^1 12x(x^2 + 1)^2\,dx\) adalah . . .',
            'pilihan_1' => '\(12\)',
            'pilihan_2' => '\(14\)',
            'pilihan_3' => '\(16\)',
            'pilihan_4' => '\(18\)',
            'pilihan_5' => '\(24\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 7.1]</strong> Misalkan \(u = x^2 + 1 \implies du = 2x\,dx \implies 12x\,dx = 6\,du\). Batas \(x=0 \to u=1\), \(x=1 \to u=2\):</p>\[ \begin{aligned} \int_1^2 6u^2\,du &= \Big[2u^3\Big]_1^2 \\\\ &= 16 - 2 = 14 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2016 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2022 — Pengetahuan Kuantitatif]</strong> Jika \(\displaystyle \int_1^4 f(x)\,dx = 8\), maka nilai \(\displaystyle \int_1^2 2x \cdot f(x^2)\,dx\) adalah . . .',
            'pilihan_1' => '\(4\)',
            'pilihan_2' => '\(8\)',
            'pilihan_3' => '\(12\)',
            'pilihan_4' => '\(16\)',
            'pilihan_5' => '\(32\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 7.3]</strong> Misalkan \(u = x^2 \implies du = 2x\,dx\). Batas \(x=1 \to u=1\), \(x=2 \to u=4\):</p>\[ \begin{aligned} \int_1^2 2x \cdot f(x^2)\,dx &= \int_1^4 f(u)\,du = 8 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2022 (Mathcyber1997.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2019 — Pengetahuan Kuantitatif]</strong> Luas daerah yang dibatasi oleh kurva \(y = x^2 - 4x + 4\) dan garis \(y = 4 - x\) adalah . . . satuan luas.',
            'pilihan_1' => '\(\dfrac{7}{2}\)',
            'pilihan_2' => '\(\dfrac{9}{2}\)',
            'pilihan_3' => '\(\dfrac{11}{2}\)',
            'pilihan_4' => '\(5\)',
            'pilihan_5' => '\(9\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 7.4]</strong> \(x^2 - 4x + 4 = 4 - x \implies x^2 - 3x = 0\), sehingga \(D = (-3)^2 - 0 = 9\):</p>\[ \begin{aligned} L &= \frac{D\sqrt{D}}{6a^2} \\\\ &= \frac{9\sqrt{9}}{6} = \frac{9}{2} \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2019 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2015 — Matematika Dasar]</strong> Gradien garis singgung kurva \(y = f(x)\) di titik \((x, y)\) adalah \(2x - 5\). Jika kurva melalui titik \((3, 1)\), maka nilai \(f(5)\) adalah . . .',
            'pilihan_1' => '\(3\)',
            'pilihan_2' => '\(5\)',
            'pilihan_3' => '\(7\)',
            'pilihan_4' => '\(9\)',
            'pilihan_5' => '\(11\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 7.3]</strong> Gunakan integral tentu dari \(3\) ke \(5\):</p>\[ \begin{aligned} f(5) - f(3) &= \int_3^5 (2x - 5)\,dx \\\\ f(5) - 1 &= \Big[x^2 - 5x\Big]_3^5 \\\\ f(5) - 1 &= 0 - (9 - 15) = 6 \\\\ f(5) &= 7 \end{aligned} \]<p>Jadi nilai \(f(5) = 7\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2015 (Matematika Dasar)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2020 — TPS Kuantitatif]</strong> Jika \(\displaystyle \int_0^2 \big(3x^2 + b\big)\,dx = 14\), maka nilai \(b\) adalah . . .',
            'pilihan_1' => '\(2\)',
            'pilihan_2' => '\(3\)',
            'pilihan_3' => '\(4\)',
            'pilihan_4' => '\(5\)',
            'pilihan_5' => '\(6\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 7.1]</strong> Hitung integral tentu:</p>\[ \begin{aligned} \Big[x^3 + bx\Big]_0^2 &= 14 \\\\ 8 + 2b &= 14 \\\\ 2b &= 6 \implies b = 3 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2020 (Pengetahuan Kuantitatif)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2021 — TKA Saintek]</strong> Nilai dari \(\displaystyle \int_1^9 \frac{x - 1}{\sqrt{x}} \, dx\) adalah . . .',
            'pilihan_1' => '\(\dfrac{32}{3}\)',
            'pilihan_2' => '\(\dfrac{40}{3}\)',
            'pilihan_3' => '\(\dfrac{44}{3}\)',
            'pilihan_4' => '\(14\)',
            'pilihan_5' => '\(16\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 7.1]</strong> Pecah menjadi \(x^{\frac{1}{2}} - x^{-\frac{1}{2}}\):</p>\[ \begin{aligned} \left[\frac{2}{3}x^{\frac{3}{2}} - 2x^{\frac{1}{2}}\right]_1^9 &= \left(\frac{2}{3}(27) - 6\right) - \left(\frac{2}{3} - 2\right) \\\\ &= 12 - \left(-\frac{4}{3}\right) = \frac{40}{3} \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2021 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2018 — TKD Saintek]</strong> Volume benda putar yang dibatasi oleh \(y = \sqrt{x}\), \(y = x\) jika diputar mengelilingi sumbu-\(X\) sejauh \(360^\circ\) adalah . . . satuan volume.',
            'pilihan_1' => '\(\dfrac{\pi}{6}\)',
            'pilihan_2' => '\(\dfrac{\pi}{3}\)',
            'pilihan_3' => '\(\dfrac{\pi}{2}\)',
            'pilihan_4' => '\(\dfrac{2\pi}{3}\)',
            'pilihan_5' => '\(\pi\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 7.4]</strong> Batas \(x = 0\) hingga \(x = 1\):</p>\[ \begin{aligned} V &= \pi \int_0^1 (x - x^2)\,dx \\\\ &= \pi \left[\frac{1}{2}x^2 - \frac{1}{3}x^3\right]_0^1 = \frac{\pi}{6} \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2018 (Mathcyber1997.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2022 — TKA Saintek]</strong> Diketahui \(\displaystyle \int_0^a (2x - 4)\,dx = 0\) dengan \(a > 0\). Nilai \(a\) adalah . . .',
            'pilihan_1' => '\(2\)',
            'pilihan_2' => '\(3\)',
            'pilihan_3' => '\(4\)',
            'pilihan_4' => '\(6\)',
            'pilihan_5' => '\(8\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 7.1]</strong> Hitung integral tentu:</p>\[ \begin{aligned} \Big[x^2 - 4x\Big]_0^a &= 0 \\\\ a^2 - 4a &= 0 \\\\ a(a - 4) &= 0 \implies a = 4 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2022 (TKA Saintek)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2017 — Matematika Dasar]</strong> Jika \(\displaystyle \int_1^2 f(2x - 1)\,dx = 5\), maka nilai \(\displaystyle \int_1^3 f(u)\,du\) adalah . . .',
            'pilihan_1' => '\(\dfrac{5}{2}\)',
            'pilihan_2' => '\(5\)',
            'pilihan_3' => '\(10\)',
            'pilihan_4' => '\(15\)',
            'pilihan_5' => '\(20\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 7.3]</strong> Misalkan \(u = 2x - 1 \implies du = 2\,dx \implies dx = \frac{1}{2}\,du\):</p>\[ \begin{aligned} \int_1^3 f(u) \cdot \frac{1}{2}\,du &= 5 \\\\ \int_1^3 f(u)\,du &= 10 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2017 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK-SNBT 2023 — Pengetahuan Kuantitatif]</strong> Jika \(F(x) = \displaystyle \int (6x^2 - 4x + 1)\,dx\) dan \(F(1) = 4\), maka nilai \(F(2)\) adalah . . .',
            'pilihan_1' => '\(10\)',
            'pilihan_2' => '\(13\)',
            'pilihan_3' => '\(14\)',
            'pilihan_4' => '\(16\)',
            'pilihan_5' => '\(18\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 7.1]</strong> Hitung \(F(2) - F(1) = \int_1^2 (6x^2 - 4x + 1)\,dx\):</p>\[ \begin{aligned} F(2) - 4 &= \Big[2x^3 - 2x^2 + x\Big]_1^2 \\\\ F(2) - 4 &= (16 - 8 + 2) - (2 - 2 + 1) \\\\ F(2) - 4 &= 10 - 1 = 9 \implies F(2) = 13 \end{aligned} \]<p>Jadi nilai \(F(2) = 13\).</p><p class="small text-muted mb-0"><em>Sumber: Pola Pengetahuan Kuantitatif UTBK-SNBT 2023</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2016 — TKD Saintek]</strong> Nilai dari \(\displaystyle \int_0^4 \frac{2x + 1}{\sqrt{x^2 + x + 4}} \, dx\) adalah . . .',
            'pilihan_1' => '\(2\)',
            'pilihan_2' => '\(4\)',
            'pilihan_3' => '\(2\sqrt{6} - 4\)',
            'pilihan_4' => '\(4\sqrt{6} - 4\)',
            'pilihan_5' => '\(4\sqrt{6} - 2\)',
            'jawaban_benar' => 4,
            'penyelesaian' => '<p><strong>[TP 7.3]</strong> Misalkan \(u = x^2 + x + 4 \implies du = (2x + 1)\,dx\). Batas \(x=0 \to u=4\), \(x=4 \to u=24\):</p>\[ \begin{aligned} \int_4^{24} u^{-\frac{1}{2}}\,du &= \Big[2\sqrt{u}\Big]_4^{24} \\\\ &= 2\sqrt{24} - 2\sqrt{4} \\\\ &= 4\sqrt{6} - 4 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2016 (Mathcyber1997.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2019 — Matematika Saintek]</strong> Diketahui luas daerah yang dibatasi oleh kurva \(y = ax^2\) (\(a > 0\)) dan garis \(y = 4\) adalah \(\dfrac{32}{3}\). Nilai \(a\) adalah . . .',
            'pilihan_1' => '\(\dfrac{1}{2}\)',
            'pilihan_2' => '\(1\)',
            'pilihan_3' => '\(2\)',
            'pilihan_4' => '\(3\)',
            'pilihan_5' => '\(4\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 7.4]</strong> \(ax^2 - 4 = 0 \implies D = 0 - 4(a)(-4) = 16a\):</p>\[ \begin{aligned} \frac{16a\sqrt{16a}}{6a^2} &= \frac{32}{3} \\\\ \frac{64 a^{\frac{3}{2}}}{6a^2} &= \frac{32}{3} \\\\ \frac{32}{3\sqrt{a}} &= \frac{32}{3} \implies \sqrt{a} = 1 \implies a = 1 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2019 (Matematika Saintek)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2021 — Pengetahuan Kuantitatif]</strong> Nilai dari \(\displaystyle \int_0^1 (x + 1)(x - 1)^2\,dx\) adalah . . .',
            'pilihan_1' => '\(\dfrac{1}{12}\)',
            'pilihan_2' => '\(\dfrac{5}{12}\)',
            'pilihan_3' => '\(\dfrac{7}{12}\)',
            'pilihan_4' => '\(\dfrac{11}{12}\)',
            'pilihan_5' => '\(\dfrac{13}{12}\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 7.1]</strong> Jabarkan terlebih dahulu: \((x + 1)(x^2 - 2x + 1) = x^3 - x^2 - x + 1\):</p>\[ \begin{aligned} \left[\frac{1}{4}x^4 - \frac{1}{3}x^3 - \frac{1}{2}x^2 + x\right]_0^1 &= \frac{1}{4} - \frac{1}{3} - \frac{1}{2} + 1 \\\\ &= \frac{3 - 4 - 6 + 12}{12} = \frac{5}{12} \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2021 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2015 — TKD Saintek]</strong> Nilai dari \(\displaystyle \int_2^3 \frac{x^3 - 8}{x - 2} \, dx\) adalah . . .',
            'pilihan_1' => '\(\dfrac{37}{6}\)',
            'pilihan_2' => '\(\dfrac{49}{6}\)',
            'pilihan_3' => '\(\dfrac{46}{3}\)',
            'pilihan_4' => '\(\dfrac{61}{6}\)',
            'pilihan_5' => '\(\dfrac{67}{6}\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 7.1]</strong> Faktorkan pembilang: \(\frac{x^3 - 8}{x - 2} = x^2 + 2x + 4\):</p>\[ \begin{aligned} \int_2^3 (x^2 + 2x + 4)\,dx &= \left[\frac{1}{3}x^3 + x^2 + 4x\right]_2^3 \\\\ &= (9 + 9 + 12) - \left(\frac{8}{3} + 4 + 8\right) \\\\ &= 30 - \frac{44}{3} = \frac{46}{3} \end{aligned} \]<p>Jadi nilainya adalah \(\dfrac{46}{3}\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2015 (Mathcyber1997.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2022 — TKA Saintek]</strong> Diketahui \(\displaystyle \int_1^2 f(x)\,dx = 3\). Nilai dari \(\displaystyle \int_1^4 \frac{f(\sqrt{x})}{\sqrt{x}}\,dx\) adalah . . .',
            'pilihan_1' => '\(3\)',
            'pilihan_2' => '\(6\)',
            'pilihan_3' => '\(9\)',
            'pilihan_4' => '\(12\)',
            'pilihan_5' => '\(15\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 7.3]</strong> Misalkan \(u = \sqrt{x} \implies du = \frac{1}{2\sqrt{x}}\,dx \implies \frac{dx}{\sqrt{x}} = 2\,du\). Batas \(x=1 \to u=1\), \(x=4 \to u=2\):</p>\[ \begin{aligned} \int_1^2 2 f(u)\,du &= 2(3) = 6 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2022 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK-SNBT 2024 — Penalaran Matematika]</strong> Laju pengisian air ke dalam tangki dinyatakan dengan \(v(t) = 6t + 4\text{ liter/menit}\). Volume air yang masuk ke tangki dari menit \(t = 1\) hingga \(t = 4\) adalah . . .',
            'pilihan_1' => '\(45\text{ liter}\)',
            'pilihan_2' => '\(51\text{ liter}\)',
            'pilihan_3' => '\(57\text{ liter}\)',
            'pilihan_4' => '\(60\text{ liter}\)',
            'pilihan_5' => '\(64\text{ liter}\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 7.4]</strong> Volume total adalah integral tentu laju dari \(1\) ke \(4\):</p>\[ \begin{aligned} V &= \int_1^4 (6t + 4)\,dt \\\\ &= \Big[3t^2 + 4t\Big]_1^4 \\\\ &= (48 + 16) - (3 + 4) \\\\ &= 64 - 7 = 57\text{ liter} \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Pola Penalaran Matematika UTBK-SNBT 2024</em></p>',
        ],
    ],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Kalkulus</span>
    <span class="badge bg-warning text-dark me-1">UTBK / SBMPTN / SNBT</span>
    <span class="badge bg-success">Pertemuan 7 dari 7</span>
  </div>
  <h2 class="fw-bold mb-2">Bedah 20 Soal UTBK, SBMPTN &amp; SNBT Integral (2015–2024)</h2>
  <p class="mb-0 text-secondary">Pembahasan strategis 20 soal asli dan pola UTBK, SBMPTN, serta SNBT topik Integral lengkap dengan tahun ujian, trik cepat sifat batas, dan kutipan sumber referensi.</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 7
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 7.1]</strong> Menghitung integral tentu polinomial, aljabar pecahan, dan pemfaktoran pada soal UTBK.</li>
    <li class="mb-1"><strong>[TP 7.2]</strong> Memanfaatkan sifat fungsi genap/ganjil pada batas simetris \([-a, a]\) untuk menghemat waktu pengerjaan.</li>
    <li class="mb-1"><strong>[TP 7.3]</strong> Menyelesaikan integral substitusi fungsi abstrak \(\int f(g(x))g'(x)\,dx\) dengan mengubah batas.</li>
    <li class="mb-0"><strong>[TP 7.4]</strong> Menyelesaikan aplikasi luas daerah, volume benda putar, dan laju akumulasi pada soal Penalaran Matematika.</li>
  </ol>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-book me-2 fs-5"></i>Kutipan &amp; Referensi Sumber Soal
  </div>
  <ul class="mb-0 ps-3 small">
    <li>Arsip Soal Asli SBMPTN (2015–2018), UTBK-SBMPTN (2019–2022), dan UTBK-SNBT (2023–2024) Subtes Pengetahuan Kuantitatif &amp; TKA Saintek.</li>
    <li><strong>Defantri.com</strong> — <em>Bank Soal Integral Tentu, Substitusi &amp; Luas Daerah</em> (<a href="https://www.defantri.com" target="_blank" rel="noopener noreferrer">defantri.com</a>).</li>
    <li><strong>Mathcyber1997.com</strong> — <em>Integral Tentu, Fungsi Genap/Ganjil &amp; Aplikasi</em> (<a href="https://mathcyber1997.com" target="_blank" rel="noopener noreferrer">mathcyber1997.com</a>).</li>
  </ul>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Uji kemampuanmu dengan mengerjakan <strong>20 Soal UTBK-SBMPTN-SNBT Integral</strong> di bawah ini!
</div>
HTML
];
