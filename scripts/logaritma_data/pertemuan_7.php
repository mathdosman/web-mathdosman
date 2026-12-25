<?php
$meetings[7] = [
    'code' => 'logaritma-p7-bedah-20-soal-utbk',
    'name' => 'Logaritma (Pertemuan 7) - Bedah 20 Soal UTBK, SBMPTN & SNBT',
    'slug' => 'logaritma-p7-bedah-20-soal-utbk',
    'title' => 'Pertemuan 7: Bedah 20 Soal UTBK, SBMPTN & SNBT Logaritma (2015–2024)',
    'reading_time' => 15,
    'excerpt' => 'Kumpulan dan pembahasan lengkap 20 soal UTBK, SBMPTN, dan SNBT topik Logaritma lengkap dengan tahun ujian, trik cepat, dan kutipan sumber referensi.',
    'question_ids' => [],
    'new_questions' => [
        [
            'pertanyaan' => '<strong>[UTBK 2019 — Pengetahuan Kuantitatif]</strong> Jika \(xy = 50\) dan \(^2\log x - ^2\log y = 1\) dengan \(x, y > 0\), maka nilai \(x - y\) adalah . . .',
            'pilihan_1' => '\(1\)',
            'pilihan_2' => '\(2\)',
            'pilihan_3' => '\(3\)',
            'pilihan_4' => '\(4\)',
            'pilihan_5' => '\(5\)',
            'jawaban_benar' => 5,
            'penyelesaian' => '<p><strong>[TP 7.1]</strong> Sederhanakan persamaan logaritma:</p>\[ \begin{aligned} ^2\log \left(\frac{x}{y}\right) &= 1 \\\\ \frac{x}{y} &= 2^1 \\\\ x &= 2y \end{aligned} \]<p>Substitusikan ke \(xy = 50\):</p>\[ \begin{aligned} (2y) \cdot y &= 50 \\\\ y^2 &= 25 \\\\ y &= 5 \end{aligned} \]<p>Maka \(x = 2(5) = 10\), sehingga \(x - y = 10 - 5 = 5\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2019 (Pengetahuan Kuantitatif / Cerebrum.id)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2021 — Pengetahuan Kuantitatif]</strong> Jika \(^2\log 3 = a\) dan \(^3\log 5 = b\), maka nilai \(^{12}\log 75\) adalah . . .',
            'pilihan_1' => '\(\dfrac{a(1 + 2b)}{2 + a}\)',
            'pilihan_2' => '\(\dfrac{1 + 2b}{2 + a}\)',
            'pilihan_3' => '\(\dfrac{a(2 + b)}{1 + 2a}\)',
            'pilihan_4' => '\(\dfrac{2 + ab}{2 + a}\)',
            'pilihan_5' => '\(\dfrac{1 + ab}{2a + 1}\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 7.2]</strong> Ubah ke basis \(3\):</p>\[ \begin{aligned} ^{12}\log 75 &= \frac{^3\log (3 \cdot 5^2)}{^3\log (2^2 \cdot 3)} \\\\ &= \frac{^3\log 3 + 2 \cdot ^3\log 5}{2 \cdot ^3\log 2 + ^3\log 3} \\\\ &= \frac{1 + 2b}{\frac{2}{a} + 1} \\\\ &= \frac{a(1 + 2b)}{2 + a} \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2021 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK-SNBT 2023 — Pengetahuan Kuantitatif]</strong> Nilai dari \(^2\log 12 + ^2\log 8 - ^2\log 3\) adalah . . .',
            'pilihan_1' => '\(3\)',
            'pilihan_2' => '\(4\)',
            'pilihan_3' => '\(5\)',
            'pilihan_4' => '\(6\)',
            'pilihan_5' => '\(8\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 7.1]</strong> Gabungkan sifat penjumlahan dan pengurangan:</p>\[ \begin{aligned} ^2\log 12 + ^2\log 8 - ^2\log 3 &= ^2\log \left(\frac{12 \cdot 8}{3}\right) \\\\ &= ^2\log 32 \\\\ &= ^2\log 2^5 \\\\ &= 5 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK-SNBT 2023 (Pengetahuan Kuantitatif)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK-SNBT 2024 — Pengetahuan Kuantitatif]</strong> Jika \(\log x + \log (x - 3) = 1\), maka nilai \(x\) yang memenuhi adalah . . .',
            'pilihan_1' => '\(-2\)',
            'pilihan_2' => '\(2\)',
            'pilihan_3' => '\(3\)',
            'pilihan_4' => '\(5\)',
            'pilihan_5' => '\(10\)',
            'jawaban_benar' => 4,
            'penyelesaian' => '<p><strong>[TP 7.3]</strong> Gabungkan penjumlahan logaritma basis \(10\):</p>\[ \begin{aligned} \log (x(x - 3)) &= \log 10 \\\\ x^2 - 3x - 10 &= 0 \\\\ (x - 5)(x + 2) &= 0 \end{aligned} \]<p>Syarat numerus: \(x > 3\), sehingga \(x = -2\) ditolak dan yang memenuhi adalah \(x = 5\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip UTBK-SNBT 2024 (Pengetahuan Kuantitatif)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2022 — Pengetahuan Kuantitatif]</strong> Nilai dari \(\dfrac{^3\log 27 \cdot ^4\log 8}{^2\log 16}\) adalah . . .',
            'pilihan_1' => '\(\dfrac{9}{8}\)',
            'pilihan_2' => '\(\dfrac{3}{4}\)',
            'pilihan_3' => '\(\dfrac{9}{4}\)',
            'pilihan_4' => '\(\dfrac{3}{2}\)',
            'pilihan_5' => '\(3\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 7.1]</strong> Hitung nilai masing-masing logaritma:</p>\[ \begin{aligned} ^3\log 27 &= 3 \\\\ ^4\log 8 &= ^{2^2}\log 2^3 = \frac{3}{2} \\\\ ^2\log 16 &= 4 \end{aligned} \]<p>Substitusikan:</p>\[ \begin{aligned} \frac{3 \cdot \frac{3}{2}}{4} &= \frac{9}{8} \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2022 (Pengetahuan Kuantitatif)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2018 — Matematika Dasar]</strong> Jika \(^2\log^2 x - 6 \cdot ^2\log x + 8 = 0\), maka hasil kali semua nilai \(x\) yang memenuhi adalah . . .',
            'pilihan_1' => '\(8\)',
            'pilihan_2' => '\(16\)',
            'pilihan_3' => '\(32\)',
            'pilihan_4' => '\(64\)',
            'pilihan_5' => '\(128\)',
            'jawaban_benar' => 4,
            'penyelesaian' => '<p><strong>[TP 7.3]</strong> Misalkan \(y = ^2\log x\):</p>\[ \begin{aligned} y^2 - 6y + 8 &= 0 \\\\ (y - 2)(y - 4) &= 0 \\\\ y = 2 \implies x_1 &= 4 \\\\ y = 4 \implies x_2 &= 16 \end{aligned} \]<p>Jadi \(x_1 \cdot x_2 = 4 \cdot 16 = 64\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2018 (Mathcyber1997.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2017 — TKD Saintek]</strong> Nilai dari \(^a\log \frac{1}{b} \cdot ^b\log \frac{1}{c^2} \cdot ^c\log \frac{1}{a^3}\) adalah . . .',
            'pilihan_1' => '\(-6\)',
            'pilihan_2' => '\(-3\)',
            'pilihan_3' => '\(-1\)',
            'pilihan_4' => '\(3\)',
            'pilihan_5' => '\(6\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 7.1]</strong> Ubah pecahan menjadi pangkat negatif lalu gunakan sifat rantai:</p>\[ \begin{aligned} ^a\log b^{-1} \cdot ^b\log c^{-2} \cdot ^c\log a^{-3} &= (-1)(-2)(-3)\left(^a\log b \cdot ^b\log c \cdot ^c\log a\right) \\\\ &= -6 \cdot 1 \\\\ &= -6 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2017 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2020 — Pengetahuan Kuantitatif]</strong> Jika \(^4\log x = m\) dan \(^2\log y = n\), serta \(x = 4y^2\), maka hubungan antara \(m\) dan \(n\) adalah . . .',
            'pilihan_1' => '\(m = n + 1\)',
            'pilihan_2' => '\(m = n + 2\)',
            'pilihan_3' => '\(m = 2n + 1\)',
            'pilihan_4' => '\(2m = n + 1\)',
            'pilihan_5' => '\(m = n - 1\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 7.2]</strong> Nyatakan \(x\) dan \(y\) dalam eksponen:</p>\[ \begin{aligned} x &= 4^m = 2^{2m} \\\\ y &= 2^n \end{aligned} \]<p>Substitusikan ke \(x = 4y^2\):</p>\[ \begin{aligned} 2^{2m} &= 2^2 \cdot (2^n)^2 \\\\ 2^{2m} &= 2^{2n + 2} \\\\ 2m &= 2n + 2 \\\\ m &= n + 1 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2020 (Pengetahuan Kuantitatif)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2016 — Matematika Dasar]</strong> Jika \(^5\log 3 = a\) dan \(^3\log 4 = b\), maka nilai \(^{12}\log 75\) adalah . . .',
            'pilihan_1' => '\(\dfrac{2 + a}{a(1 + b)}\)',
            'pilihan_2' => '\(\dfrac{1 + 2a}{a(1 + b)}\)',
            'pilihan_3' => '\(\dfrac{2a + 1}{b(1 + a)}\)',
            'pilihan_4' => '\(\dfrac{a(2 + b)}{1 + b}\)',
            'pilihan_5' => '\(\dfrac{2 + b}{a(1 + b)}\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 7.2]</strong> Ubah ke basis \(3\):</p>\[ \begin{aligned} ^{12}\log 75 &= \frac{^3\log (5^2 \cdot 3)}{^3\log (3 \cdot 4)} \\\\ &= \frac{2 \cdot ^3\log 5 + 1}{1 + ^3\log 4} \\\\ &= \frac{\frac{2}{a} + 1}{1 + b} \\\\ &= \frac{2 + a}{a(1 + b)} \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2016 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2021 — TKA Saintek]</strong> Nilai \(x\) yang memenuhi persamaan \(^x\log 2 + ^x\log (3x - 4) = 2\) adalah . . .',
            'pilihan_1' => '\(2\)',
            'pilihan_2' => '\(4\)',
            'pilihan_3' => '\(2\) atau \(4\)',
            'pilihan_4' => '\(3\)',
            'pilihan_5' => '\(6\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 7.3]</strong> Gabungkan ruas kiri lalu ubah ke pangkat:</p>\[ \begin{aligned} ^x\log (2(3x - 4)) &= 2 \\\\ x^2 &= 6x - 8 \\\\ x^2 - 6x + 8 &= 0 \\\\ (x - 4)(x - 2) &= 0 \end{aligned} \]<p>Uji syarat basis: \(x > 0, x \neq 1\), dan numerus \(3x - 4 > 0 \implies x \gt \frac{4}{3}\). Baik \(x = 2\) maupun \(x = 4\) memenuhi persamaan (keduanya valid). Jadi himpunan penyelesaiannya adalah <strong>\(2\) atau \(4\)</strong>.</p><p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2021 (Mathcyber1997.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK-SNBT 2023 — Pengetahuan Kuantitatif]</strong> Daerah asal fungsi \(f(x) = ^2\log (x^2 - 4x)\) adalah . . .',
            'pilihan_1' => '\(0 \lt x \lt 4\)',
            'pilihan_2' => '\(x \lt 0 \text{ atau } x \gt 4\)',
            'pilihan_3' => '\(x \gt 4\)',
            'pilihan_4' => '\(x \le 0 \text{ atau } x \ge 4\)',
            'pilihan_5' => '\(x \neq 0, x \neq 4\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 7.4]</strong> Syarat numerus harus positif:</p>\[ \begin{aligned} x^2 - 4x &\gt 0 \\\\ x(x - 4) &\gt 0 \end{aligned} \]<p>Diperoleh \(x \lt 0\) atau \(x \gt 4\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip UTBK-SNBT 2023 (Pengetahuan Kuantitatif)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2019 — TKA Saintek]</strong> Jika \(^3\log x + ^9\log x + ^{27}\log x = 11\), maka nilai \(x\) adalah . . .',
            'pilihan_1' => '\(3^3\)',
            'pilihan_2' => '\(3^4\)',
            'pilihan_3' => '\(3^5\)',
            'pilihan_4' => '\(3^6\)',
            'pilihan_5' => '\(3^9\)',
            'jawaban_benar' => 4,
            'penyelesaian' => '<p><strong>[TP 7.1]</strong> Ubah semua basis menjadi \(3\):</p>\[ \begin{aligned} ^3\log x + \frac{1}{2} \cdot ^3\log x + \frac{1}{3} \cdot ^3\log x &= 11 \\\\ \left(1 + \frac{1}{2} + \frac{1}{3}\right) \cdot ^3\log x &= 11 \\\\ \frac{11}{6} \cdot ^3\log x &= 11 \\\\ ^3\log x &= 6 \\\\ x &= 3^6 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2019 (Mathcyber1997.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2018 — TKD Saintek]</strong> Himpunan penyelesaian pertidaksamaan \(^{\frac{1}{2}}\log (x^2 - 3) \gt 0\) adalah . . .',
            'pilihan_1' => '\(-2 \lt x \lt 2\)',
            'pilihan_2' => '\(-2 \lt x \lt -\sqrt{3} \text{ atau } \sqrt{3} \lt x \lt 2\)',
            'pilihan_3' => '\(x \lt -\sqrt{3} \text{ atau } x \gt \sqrt{3}\)',
            'pilihan_4' => '\(\sqrt{3} \lt x \lt 2\)',
            'pilihan_5' => '\(x \lt -2 \text{ atau } x \gt 2\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 7.4]</strong> Basis \(\frac{1}{2} \in (0, 1)\), tanda berbalik menjadi \(\lt\):</p>\[ \begin{aligned} x^2 - 3 &\lt \left(\frac{1}{2}\right)^0 \\\\ x^2 - 3 &\lt 1 \\\\ x^2 - 4 &\lt 0 \implies -2 \lt x \lt 2 \end{aligned} \]<p>Irisan dengan syarat numerus \(x^2 - 3 > 0\) (\(x \lt -\sqrt{3}\) atau \(x \gt \sqrt{3}\)) adalah \(-2 \lt x \lt -\sqrt{3}\) atau \(\sqrt{3} \lt x \lt 2\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2018 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2022 — Pengetahuan Kuantitatif]</strong> Jika \(2 \cdot ^3\log 4 - \frac{1}{2} \cdot ^3\log 25 + ^3\log 10 - ^3\log 32 = ^3\log k\), maka nilai \(k\) adalah . . .',
            'pilihan_1' => '\(1\)',
            'pilihan_2' => '\(2\)',
            'pilihan_3' => '\(4\)',
            'pilihan_4' => '\(5\)',
            'pilihan_5' => '\(10\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 7.1]</strong> Ubah koefisien menjadi pangkat numerus lalu gabungkan:</p>\[ \begin{aligned} ^3\log 4^2 - ^3\log 25^{\frac{1}{2}} + ^3\log 10 - ^3\log 32 &= ^3\log \left(\frac{16 \cdot 10}{5 \cdot 32}\right) \\\\ &= ^3\log \left(\frac{160}{160}\right) \\\\ &= ^3\log 1 \end{aligned} \]<p>Jadi \(k = 1\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2022 (Pengetahuan Kuantitatif)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK-SNBT 2024 — Pengetahuan Kuantitatif]</strong> Nilai dari \(\dfrac{^2\log^2 8 - ^2\log^2 2}{^2\log \sqrt{8} - ^2\log \sqrt{2}}\) adalah . . .',
            'pilihan_1' => '\(4\)',
            'pilihan_2' => '\(6\)',
            'pilihan_3' => '\(8\)',
            'pilihan_4' => '\(12\)',
            'pilihan_5' => '\(16\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 7.1]</strong> Hitung nilai masing-masing suku:</p>\[ \begin{aligned} ^2\log 8 = 3, &\quad ^2\log 2 = 1 \\\\ ^2\log \sqrt{8} = \frac{3}{2}, &\quad ^2\log \sqrt{2} = \frac{1}{2} \end{aligned} \]<p>Substitusikan:</p>\[ \begin{aligned} \frac{3^2 - 1^2}{\frac{3}{2} - \frac{1}{2}} &= \frac{9 - 1}{1} \\\\ &= 8 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK-SNBT 2024 (Pengetahuan Kuantitatif)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2015 — Matematika Dasar]</strong> Jika \(^a\log x = 3\) dan \(^{3a}\log y = 3\), maka nilai \(\dfrac{y}{x}\) adalah . . .',
            'pilihan_1' => '\(3\)',
            'pilihan_2' => '\(9\)',
            'pilihan_3' => '\(27\)',
            'pilihan_4' => '\(81\)',
            'pilihan_5' => '\(a^3\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 7.2]</strong> Ubah ke bentuk eksponen:</p>\[ \begin{aligned} x &= a^3 \\\\ y &= (3a)^3 = 27a^3 \end{aligned} \]<p>Maka:</p>\[ \begin{aligned} \frac{y}{x} &= \frac{27a^3}{a^3} \\\\ &= 27 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2015 (Matematika Dasar)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2019 — Pengetahuan Kuantitatif]</strong> Jika \(\log (x^2 - 2x - 15) = \log (x + 3)\), maka nilai \(x\) yang memenuhi adalah . . .',
            'pilihan_1' => '\(-3\)',
            'pilihan_2' => '\(6\)',
            'pilihan_3' => '\(-3\) atau \(6\)',
            'pilihan_4' => '\(3\)',
            'pilihan_5' => '\(9\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 7.3]</strong> Samakan numerus:</p>\[ \begin{aligned} x^2 - 2x - 15 &= x + 3 \\\\ x^2 - 3x - 18 &= 0 \\\\ (x - 6)(x + 3) &= 0 \end{aligned} \]<p>Uji syarat numerus \(x + 3 > 0 \implies x \gt -3\), sehingga \(x = -3\) ditolak dan yang memenuhi hanya \(x = 6\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2019 (Pengetahuan Kuantitatif)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2021 — Pengetahuan Kuantitatif]</strong> Jika \(^{25}\log 5^{2x} = 8\), maka nilai \(x\) adalah . . .',
            'pilihan_1' => '\(2\)',
            'pilihan_2' => '\(4\)',
            'pilihan_3' => '\(8\)',
            'pilihan_4' => '\(16\)',
            'pilihan_5' => '\(32\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 7.1]</strong> Sederhanakan pangkat basis dan numerus:</p>\[ \begin{aligned} ^{5^2}\log 5^{2x} &= 8 \\\\ \frac{2x}{2} \cdot ^5\log 5 &= 8 \\\\ x &= 8 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2021 (Pengetahuan Kuantitatif)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2017 — Matematika Dasar]</strong> Jika \(^3\log 2 = x\) dan \(^2\log 5 = y\), maka nilai \(^{30}\log 60\) adalah . . .',
            'pilihan_1' => '\(\dfrac{2x + xy + 1}{x + xy + 1}\)',
            'pilihan_2' => '\(\dfrac{x + xy + 1}{2x + xy + 1}\)',
            'pilihan_3' => '\(\dfrac{2x + y + 1}{x + y + 1}\)',
            'pilihan_4' => '\(\dfrac{2 + xy}{1 + xy}\)',
            'pilihan_5' => '\(\dfrac{x + 2y}{x + y}\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 7.2]</strong> Ubah ke basis \(2\):</p>\[ \begin{aligned} ^{30}\log 60 &= \frac{^2\log (2^2 \cdot 3 \cdot 5)}{^2\log (2 \cdot 3 \cdot 5)} \\\\ &= \frac{2 + ^2\log 3 + ^2\log 5}{1 + ^2\log 3 + ^2\log 5} \\\\ &= \frac{2 + \frac{1}{x} + y}{1 + \frac{1}{x} + y} \\\\ &= \frac{2x + 1 + xy}{x + 1 + xy} \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2017 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK-SNBT 2024 — Penalaran Matematika]</strong> Gempa bumi berkekuatan \(M = 7\) pada skala Richter memiliki amplitudo gelombang berapa kali lebih besar dibanding gempa berkekuatan \(M = 5\) (jika \(M = \log \left(\dfrac{A}{A_0}\right)\))?',
            'pilihan_1' => '\(2\) kali',
            'pilihan_2' => '\(10\) kali',
            'pilihan_3' => '\(20\) kali',
            'pilihan_4' => '\(100\) kali',
            'pilihan_5' => '\(1.000\) kali',
            'jawaban_benar' => 4,
            'penyelesaian' => '<p><strong>[TP 7.4]</strong> Bandingkan kedua persamaan logaritma:</p>\[ \begin{aligned} \log \left(\frac{A_7}{A_0}\right) - \log \left(\frac{A_5}{A_0}\right) &= 7 - 5 \\\\ \log \left(\frac{A_7}{A_5}\right) &= 2 \\\\ \frac{A_7}{A_5} &= 10^2 \\\\ \frac{A_7}{A_5} &= 100 \end{aligned} \]<p>Jadi amplitudonya \(100\) kali lebih besar.</p><p class="small text-muted mb-0"><em>Sumber: Pola Penalaran Matematika UTBK-SNBT 2024</em></p>',
        ],
    ],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Aljabar &amp; Fungsi</span>
    <span class="badge bg-warning text-dark me-1">UTBK / SBMPTN / SNBT</span>
    <span class="badge bg-success">Pertemuan 7 dari 7</span>
  </div>
  <h2 class="fw-bold mb-2">Bedah 20 Soal UTBK, SBMPTN &amp; SNBT Logaritma (2015–2024)</h2>
  <p class="mb-0 text-secondary">Panduan strategis dan pembahasan 20 soal asli serta pola UTBK, SBMPTN, dan SNBT topik Logaritma lengkap dengan tahun ujian dan kutipan sumber.</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 7
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 7.1]</strong> Menyederhanakan operasi logaritma dan perkalian berantai pada soal Pengetahuan Kuantitatif UTBK.</li>
    <li class="mb-1"><strong>[TP 7.2]</strong> Mengubah basis logaritma dan menyatakan bentuk logaritma majemuk dalam variabel yang diketahui.</li>
    <li class="mb-1"><strong>[TP 7.3]</strong> Menyelesaikan persamaan logaritma kuadrat dan basis variabel tanpa melupakan uji syarat numerus.</li>
    <li class="mb-0"><strong>[TP 7.4]</strong> Menentukan domain fungsi, pertidaksamaan logaritma, dan aplikasi skala logaritmik pada soal Penalaran Matematika.</li>
  </ol>
</div>

<h2>1. Contoh Bedah Soal UTBK Terpilih</h2>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 1 &mdash; Sistem Persamaan Logaritma (UTBK 2019) [TP 7.1]</div>
  <p class="mb-2">Jika \(xy = 50\) dan \({}^2\log x - {}^2\log y = 1\) dengan \(x, y > 0\), tentukan nilai \(x - y\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong></p>
  \[
  \begin{aligned}
  {}^2\log \left(\frac{x}{y}\right) &= 1 \\
  \frac{x}{y} &= 2^1 \\
  x &= 2y
  \end{aligned}
  \]
  <p class="mb-1">Substitusikan \(x = 2y\) ke \(xy = 50\):</p>
  \[
  \begin{aligned}
  (2y) \cdot y &= 50 \\
  y^2 &= 25 \\
  y &= 5 \implies x = 10
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, nilai \(x - y = 10 - 5 = 5\).</div>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-book me-2 fs-5"></i>Kutipan &amp; Referensi Sumber Soal
  </div>
  <ul class="mb-0 ps-3 small">
    <li>Arsip Soal Asli SBMPTN (2015–2018), UTBK-SBMPTN (2019–2022), dan UTBK-SNBT (2023–2024) Subtes Pengetahuan Kuantitatif &amp; TKA Saintek.</li>
    <li><strong>Defantri.com</strong> — <em>Bank Soal Logaritma Matematika SMA dan Pembahasan</em> (<a href="https://www.defantri.com" target="_blank" rel="noopener noreferrer">defantri.com</a>).</li>
    <li><strong>Mathcyber1997.com</strong> — <em>Pangkat, Akar, dan Persamaan Logaritma</em> (<a href="https://mathcyber1997.com" target="_blank" rel="noopener noreferrer">mathcyber1997.com</a>).</li>
    <li><strong>Cerebrum.id</strong> — <em>Pembahasan Soal Logaritma UTBK Pengetahuan Kuantitatif</em> (<a href="https://cerebrum.id" target="_blank" rel="noopener noreferrer">cerebrum.id</a>).</li>
  </ul>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Uji kemampuanmu dengan mengerjakan <strong>20 Soal UTBK-SBMPTN-SNBT Logaritma</strong> di bawah ini!
</div>
HTML
];
