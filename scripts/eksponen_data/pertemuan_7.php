<?php
$meetings[7] = [
    'code' => 'eksponen-p7-bedah-20-soal-utbk',
    'name' => 'Eksponen (Pertemuan 7) - Bedah 20 Soal Asli & Pola UTBK-SNBT',
    'slug' => 'eksponen-p7-bedah-20-soal-utbk',
    'title' => 'Pertemuan 7: Bedah 20 Soal UTBK, SBMPTN & SNBT Eksponen (2015–2024)',
    'reading_time' => 15,
    'excerpt' => 'Kumpulan dan pembahasan lengkap 20 soal UTBK, SBMPTN, dan SNBT topik Eksponen dan Bentuk Akar lengkap dengan tahun ujian, trik cepat, dan kutipan sumber.',
    'question_ids' => [],
    'new_questions' => [
        [
            'pertanyaan' => '<strong>[UTBK 2019 — Matematika Saintek]</strong> Jika \(2^{x+2y} = 16\) dan \(3^{2x-y} = 27\), maka nilai dari \(3x + 2y\) adalah . . .',
            'pilihan_1' => '\(6\)',
            'pilihan_2' => '\(7\)',
            'pilihan_3' => '\(8\)',
            'pilihan_4' => '\(9\)',
            'pilihan_5' => '\(10\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 7.1]</strong> Samakan basis kedua persamaan terlebih dahulu:</p>\[ \begin{aligned} 2^{x+2y} &= 2^4 \\\\ x + 2y &= 4 \quad \text{(Pers. 1)} \\\\ 3^{2x-y} &= 3^3 \\\\ 2x - y &= 3 \quad \text{(Pers. 2)} \end{aligned} \]<p>Kalikan Pers. 2 dengan \(2\) lalu jumlahkan dengan Pers. 1:</p>\[ \begin{aligned} (x + 2y) + (4x - 2y) &= 4 + 6 \\\\ 5x &= 10 \\\\ x &= 2 \end{aligned} \]<p>Substitusi \(x = 2\) ke Pers. 1: \(2 + 2y = 4 \implies y = 1\). Maka:</p>\[ \begin{aligned} 3x + 2y &= 3(2) + 2(1) \\\\ &= 8 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2019 (Matematika Saintek)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2021 — Pengetahuan Kuantitatif]</strong> Jika \(4^x + 4^{-x} = 23\), maka nilai dari \(2^x + 2^{-x}\) adalah . . .',
            'pilihan_1' => '\(3\)',
            'pilihan_2' => '\(4\)',
            'pilihan_3' => '\(5\)',
            'pilihan_4' => '\(6\)',
            'pilihan_5' => '\(7\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 7.2]</strong> Kuadratkan bentuk yang ditanyakan \((2^x + 2^{-x})\):</p>\[ \begin{aligned} (2^x + 2^{-x})^2 &= (2^x)^2 + 2(2^x)(2^{-x}) + (2^{-x})^2 \\\\ &= 4^x + 2 + 4^{-x} \\\\ &= (4^x + 4^{-x}) + 2 \\\\ &= 23 + 2 \\\\ &= 25 \end{aligned} \]<p>Karena \(2^x + 2^{-x} > 0\), maka \(2^x + 2^{-x} = \sqrt{25} = 5\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2021 (Pengetahuan Kuantitatif)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2022 — Pengetahuan Kuantitatif]</strong> Bentuk sederhana dari \(\left(\dfrac{a^{-1}b^2}{a^3 b^{-4}}\right)^{-\frac{1}{2}}\) adalah . . .',
            'pilihan_1' => '\(\dfrac{a^2}{b^3}\)',
            'pilihan_2' => '\(\dfrac{b^3}{a^2}\)',
            'pilihan_3' => '\(a^2 b^3\)',
            'pilihan_4' => '\(\dfrac{a}{b^3}\)',
            'pilihan_5' => '\(\dfrac{a^4}{b^6}\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 7.1]</strong> Sederhanakan bagian dalam kurung terlebih dahulu:</p>\[ \begin{aligned} \left(\frac{a^{-1}b^2}{a^3 b^{-4}}\right)^{-\frac{1}{2}} &= \left(a^{-1-3} b^{2-(-4)}\right)^{-\frac{1}{2}} \\\\ &= \left(a^{-4} b^6\right)^{-\frac{1}{2}} \\\\ &= a^{(-4)(-\frac{1}{2})} b^{(6)(-\frac{1}{2})} \\\\ &= a^2 b^{-3} \\\\ &= \frac{a^2}{b^3} \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2022 (Pengetahuan Kuantitatif)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK-SNBT 2023 — Pengetahuan Kuantitatif]</strong> Nilai dari \(\dfrac{2^{14} - 2^{12}}{2^{11} + 2^{10}}\) adalah . . .',
            'pilihan_1' => '\(2\)',
            'pilihan_2' => '\(3\)',
            'pilihan_3' => '\(4\)',
            'pilihan_4' => '\(6\)',
            'pilihan_5' => '\(8\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 7.2]</strong> Keluarkan faktor berpangkat terkecil di pembilang dan penyebut:</p>\[ \begin{aligned} \frac{2^{14} - 2^{12}}{2^{11} + 2^{10}} &= \frac{2^{12}(2^2 - 1)}{2^{10}(2^1 + 1)} \\\\ &= \frac{2^{12} \cdot 3}{2^{10} \cdot 3} \\\\ &= 2^{12 - 10} \\\\ &= 2^2 \\\\ &= 4 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK-SNBT 2023 (Pengetahuan Kuantitatif)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK-SNBT 2024 — Pengetahuan Kuantitatif]</strong> Jika \(9^x + 9^{-x} = 7\), maka nilai dari \(3^x + 3^{-x}\) adalah . . .',
            'pilihan_1' => '\(2\)',
            'pilihan_2' => '\(3\)',
            'pilihan_3' => '\(4\)',
            'pilihan_4' => '\(5\)',
            'pilihan_5' => '\(9\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 7.2]</strong> Gunakan kuadrat jumlah \((3^x + 3^{-x})^2\):</p>\[ \begin{aligned} (3^x + 3^{-x})^2 &= (3^x)^2 + 2(3^x)(3^{-x}) + (3^{-x})^2 \\\\ &= (9^x + 9^{-x}) + 2 \\\\ &= 7 + 2 \\\\ &= 9 \end{aligned} \]<p>Karena \(3^x + 3^{-x} > 0\), diperoleh \(3^x + 3^{-x} = \sqrt{9} = 3\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip UTBK-SNBT 2024 (Pengetahuan Kuantitatif)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK-SNBT 2024 — Pengetahuan Kuantitatif]</strong> Jika \(8^x \cdot 4^{2x-1} = 32\), maka nilai \(x\) adalah . . .',
            'pilihan_1' => '\(\dfrac{1}{2}\)',
            'pilihan_2' => '\(1\)',
            'pilihan_3' => '\(\dfrac{3}{2}\)',
            'pilihan_4' => '\(2\)',
            'pilihan_5' => '\(3\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 7.1]</strong> Ubah seluruh bilangan pokok ke basis \(2\):</p>\[ \begin{aligned} (2^3)^x \cdot (2^2)^{2x-1} &= 2^5 \\\\ 2^{3x} \cdot 2^{4x-2} &= 2^5 \\\\ 2^{7x-2} &= 2^5 \\\\ 7x - 2 &= 5 \\\\ 7x &= 7 \\\\ x &= 1 \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK-SNBT 2024 (Pengetahuan Kuantitatif)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK-SNBT 2023 — Pengetahuan Kuantitatif]</strong> Jika \(3^{2x+1} + 9^x = 108\), maka nilai \(x\) yang memenuhi adalah . . .',
            'pilihan_1' => '\(\dfrac{1}{2}\)',
            'pilihan_2' => '\(1\)',
            'pilihan_3' => '\(\dfrac{3}{2}\)',
            'pilihan_4' => '\(2\)',
            'pilihan_5' => '\(3\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 7.3]</strong> Ubah ke bentuk \(3^{2x}\):</p>\[ \begin{aligned} 3 \cdot 3^{2x} + 3^{2x} &= 108 \\\\ 4 \cdot 3^{2x} &= 108 \\\\ 3^{2x} &= 27 \\\\ 3^{2x} &= 3^3 \\\\ 2x &= 3 \\\\ x &= \frac{3}{2} \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK-SNBT 2023 (Pengetahuan Kuantitatif)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[Pola UTBK-SNBT 2024]</strong> Jika \(4^{x+1} + 2^{2x+1} = 48\), maka nilai dari \(2x - 3\) adalah . . .',
            'pilihan_1' => '\(-1\)',
            'pilihan_2' => '\(0\)',
            'pilihan_3' => '\(1\)',
            'pilihan_4' => '\(2\)',
            'pilihan_5' => '\(3\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 7.3]</strong> Nyatakan dalam \(2^{2x}\):</p>\[ \begin{aligned} (2^2)^{x+1} + 2^{2x+1} &= 48 \\\\ 4 \cdot 2^{2x} + 2 \cdot 2^{2x} &= 48 \\\\ 6 \cdot 2^{2x} &= 48 \\\\ 2^{2x} &= 8 \\\\ 2^{2x} &= 2^3 \\\\ 2x &= 3 \end{aligned} \]<p>Maka \(2x - 3 = 3 - 3 = 0\).</p><p class="small text-muted mb-0"><em>Sumber: Bank Soal Pola UTBK-SNBT (Pintarly.id)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2018 — Matematika Dasar]</strong> Jika \(2^x = 5\), \(5^y = 4\), dan \(4^z = 3\), maka nilai \(2^{xyz+1}\) adalah . . .',
            'pilihan_1' => '\(3\)',
            'pilihan_2' => '\(4\)',
            'pilihan_3' => '\(5\)',
            'pilihan_4' => '\(6\)',
            'pilihan_5' => '\(12\)',
            'jawaban_benar' => 4,
            'penyelesaian' => '<p><strong>[TP 7.3]</strong> Substitusi berantai dari bawah ke atas:</p>\[ \begin{aligned} 2^{xyz} &= ((2^x)^y)^z \\\\ &= (5^y)^z \\\\ &= 4^z \\\\ &= 3 \end{aligned} \]<p>Sehingga \(2^{xyz+1} = 2^{xyz} \cdot 2^1 = 3 \cdot 2 = 6\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2018 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2017 — Matematika Dasar]</strong> Jika \(4^x - 4^{x-1} = 6\), maka nilai \((2x)^x\) adalah . . .',
            'pilihan_1' => '\(\sqrt{3}\)',
            'pilihan_2' => '\(3\)',
            'pilihan_3' => '\(3\sqrt{3}\)',
            'pilihan_4' => '\(9\)',
            'pilihan_5' => '\(9\sqrt{3}\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 7.2]</strong> Faktorkan \(4^{x-1}\):</p>\[ \begin{aligned} 4^{x-1}(4 - 1) &= 6 \\\\ 3 \cdot 4^{x-1} &= 6 \\\\ 4^{x-1} &= 2 \\\\ 2^{2x-2} &= 2^1 \\\\ 2x - 2 &= 1 \\\\ x &= \frac{3}{2} \end{aligned} \]<p>Maka \((2x)^x = \left(2 \cdot \frac{3}{2}\right)^{\frac{3}{2}} = 3^{\frac{3}{2}} = 3\sqrt{3}\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2017 (Mathcyber1997.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2016 — Matematika Dasar]</strong> Akar-akar persamaan \(2^x + 2^{3-x} = 9\) adalah \(\alpha\) dan \(\beta\). Nilai \(\alpha + \beta\) adalah . . .',
            'pilihan_1' => '\(1\)',
            'pilihan_2' => '\(2\)',
            'pilihan_3' => '\(3\)',
            'pilihan_4' => '\(4\)',
            'pilihan_5' => '\(9\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 7.3]</strong> Misalkan \(y = 2^x > 0\):</p>\[ \begin{aligned} y + \frac{8}{y} &= 9 \\\\ y^2 - 9y + 8 &= 0 \\\\ (y - 1)(y - 8) &= 0 \end{aligned} \]<p>Diperoleh \(2^x = 1 \implies x = 0\) atau \(2^x = 8 \implies x = 3\). Jadi \(\alpha + \beta = 0 + 3 = 3\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2016 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2020 — Pengetahuan Kuantitatif]</strong> Nilai dari \(\dfrac{5^{-1}}{3^3 \cdot 4^{-1}}\) adalah . . .',
            'pilihan_1' => '\(\dfrac{4}{135}\)',
            'pilihan_2' => '\(\dfrac{4}{27}\)',
            'pilihan_3' => '\(\dfrac{5}{108}\)',
            'pilihan_4' => '\(\dfrac{20}{27}\)',
            'pilihan_5' => '\(\dfrac{108}{5}\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 7.1]</strong> Ubah pangkat negatif ke pangkat positif:</p>\[ \begin{aligned} \frac{5^{-1}}{3^3 \cdot 4^{-1}} &= \frac{\frac{1}{5}}{27 \cdot \frac{1}{4}} \\\\ &= \frac{1}{5} \cdot \frac{4}{27} \\\\ &= \frac{4}{135} \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2020 (Pengetahuan Kuantitatif)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2019 — Pengetahuan Kuantitatif]</strong> Bentuk sederhana dari \(\dfrac{6}{3 - \sqrt{3}}\) adalah . . .',
            'pilihan_1' => '\(2 + \sqrt{3}\)',
            'pilihan_2' => '\(3 - \sqrt{3}\)',
            'pilihan_3' => '\(3 + \sqrt{3}\)',
            'pilihan_4' => '\(6 + \sqrt{3}\)',
            'pilihan_5' => '\(6 + 2\sqrt{3}\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 7.4]</strong> Kalikan dengan bentuk sekawan penyebut \((3 + \sqrt{3})\):</p>\[ \begin{aligned} \frac{6}{3 - \sqrt{3}} \times \frac{3 + \sqrt{3}}{3 + \sqrt{3}} &= \frac{6(3 + \sqrt{3})}{9 - 3} \\\\ &= \frac{6(3 + \sqrt{3})}{6} \\\\ &= 3 + \sqrt{3} \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2019 (Pengetahuan Kuantitatif)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2017 — TKD Saintek]</strong> Jika \(a = 5 + \sqrt{50}\), \(b = 2 + \sqrt{18}\), dan \(c = 7 - \sqrt{32}\), maka nilai \(a + b - c\) adalah . . .',
            'pilihan_1' => '\(4\sqrt{2}\)',
            'pilihan_2' => '\(8\sqrt{2}\)',
            'pilihan_3' => '\(10\sqrt{2}\)',
            'pilihan_4' => '\(12\sqrt{2}\)',
            'pilihan_5' => '\(14\sqrt{2}\)',
            'jawaban_benar' => 4,
            'penyelesaian' => '<p><strong>[TP 7.4]</strong> Sederhanakan setiap bentuk akar terlebih dahulu:</p>\[ \begin{aligned} a &= 5 + 5\sqrt{2} \\\\ b &= 2 + 3\sqrt{2} \\\\ c &= 7 - 4\sqrt{2} \end{aligned} \]<p>Hitung \(a + b - c\):</p>\[ \begin{aligned} a + b - c &= (5 + 5\sqrt{2}) + (2 + 3\sqrt{2}) - (7 - 4\sqrt{2}) \\\\ &= (5 + 2 - 7) + (5 + 3 + 4)\sqrt{2} \\\\ &= 12\sqrt{2} \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2017 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2021 — TKA Saintek]</strong> Jika \(3^{2x+1} + 9 = 28 \cdot 3^x\), maka jumlah semua nilai \(x\) yang memenuhi adalah . . .',
            'pilihan_1' => '\(-1\)',
            'pilihan_2' => '\(0\)',
            'pilihan_3' => '\(1\)',
            'pilihan_4' => '\(2\)',
            'pilihan_5' => '\(3\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 7.3]</strong> Misalkan \(y = 3^x > 0\):</p>\[ \begin{aligned} 3y^2 - 28y + 9 &= 0 \\\\ (3y - 1)(y - 9) &= 0 \end{aligned} \]<p>Didapat \(3^x = \frac{1}{3} \implies x_1 = -1\) dan \(3^x = 9 \implies x_2 = 2\). Jumlahnya: \(-1 + 2 = 1\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2021 (Mathcyber1997.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2018 — TKD Saintek]</strong> Himpunan penyelesaian persamaan \((x - 2)^{2x+3} = (x - 2)^{x+1}\) adalah . . .',
            'pilihan_1' => '\(\{-2, 3\}\)',
            'pilihan_2' => '\(\{-2, 2, 3\}\)',
            'pilihan_3' => '\(\{-2, 1, 2, 3\}\)',
            'pilihan_4' => '\(\{1, 2, 3\}\)',
            'pilihan_5' => '\(\{2, 3\}\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 7.3]</strong> Uji keempat kondisi basis fungsi:</p>\[ \begin{aligned} 1)\; 2x + 3 = x + 1 &\implies x = -2 \\\\ 2)\; x - 2 = 1 &\implies x = 3 \\\\ 3)\; x - 2 = 0 &\implies x = 2 \text{ (pangkat } 7 > 0,\; 3 > 0 \rightarrow \text{memenuhi)} \\\\ 4)\; x - 2 = -1 &\implies x = 1 \text{ (pangkat } 5 \text{ ganjil},\; 2 \text{ genap} \rightarrow \text{ditolak)} \end{aligned} \]<p>Jadi himpunan penyelesaiannya \(\{-2, 2, 3\}\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2018 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK 2022 — TKA Saintek]</strong> Jika \(\sqrt{7 + \sqrt{48}} = p + \sqrt{q}\) dengan \(p, q\) bilangan bulat positif, maka nilai \(p + q\) adalah . . .',
            'pilihan_1' => '\(4\)',
            'pilihan_2' => '\(5\)',
            'pilihan_3' => '\(6\)',
            'pilihan_4' => '\(7\)',
            'pilihan_5' => '\(8\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 7.4]</strong> Ubah bentuk akar bersarang dengan memunculkan angka \(2\) di depan akar dalam:</p>\[ \begin{aligned} \sqrt{7 + \sqrt{48}} &= \sqrt{7 + 2\sqrt{12}} \\\\ &= \sqrt{(4 + 3) + 2\sqrt{4 \cdot 3}} \\\\ &= \sqrt{4} + \sqrt{3} \\\\ &= 2 + \sqrt{3} \end{aligned} \]<p>Diperoleh \(p = 2\) dan \(q = 3\), sehingga \(p + q = 5\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip UTBK 2022 (Defantri.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK-SNBT 2023 — Pengetahuan Kuantitatif]</strong> Jika \(A^{2x} = 2\), maka nilai dari \(\dfrac{A^{5x} - A^{-5x}}{A^{3x} + A^{-3x}}\) adalah . . .',
            'pilihan_1' => '\(\dfrac{31}{18}\)',
            'pilihan_2' => '\(\dfrac{31}{9}\)',
            'pilihan_3' => '\(\dfrac{15}{9}\)',
            'pilihan_4' => '\(\dfrac{17}{18}\)',
            'pilihan_5' => '\(\dfrac{33}{18}\)',
            'jawaban_benar' => 1,
            'penyelesaian' => '<p><strong>[TP 7.2]</strong> Kalikan pembilang dan penyebut dengan \(A^{3x}\) agar seluruh pangkat menjadi kelipatan \(2x\):</p>\[ \begin{aligned} \frac{A^{5x} - A^{-5x}}{A^{3x} + A^{-3x}} \cdot \frac{A^{3x}}{A^{3x}} &= \frac{A^{8x} - A^{-2x}}{A^{6x} + 1} \\\\ &= \frac{(A^{2x})^4 - (A^{2x})^{-1}}{(A^{2x})^3 + 1} \\\\ &= \frac{2^4 - 2^{-1}}{2^3 + 1} \\\\ &= \frac{16 - \frac{1}{2}}{8 + 1} \\\\ &= \frac{\frac{31}{2}}{9} \\\\ &= \frac{31}{18} \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Arsip Soal UTBK-SNBT (Mathcyber1997.com)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[SBMPTN 2015 — Matematika Dasar]</strong> Jika \(2^{n+2} - 2^n = 48\), maka nilai dari \(n^2 + 1\) adalah . . .',
            'pilihan_1' => '\(10\)',
            'pilihan_2' => '\(17\)',
            'pilihan_3' => '\(26\)',
            'pilihan_4' => '\(37\)',
            'pilihan_5' => '\(50\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 7.2]</strong> Faktorkan \(2^n\) pada ruas kiri:</p>\[ \begin{aligned} 2^n(2^2 - 1) &= 48 \\\\ 3 \cdot 2^n &= 48 \\\\ 2^n &= 16 \\\\ 2^n &= 2^4 \\\\ n &= 4 \end{aligned} \]<p>Maka \(n^2 + 1 = 4^2 + 1 = 17\).</p><p class="small text-muted mb-0"><em>Sumber: Arsip SBMPTN 2015 (Matematika Dasar)</em></p>',
        ],
        [
            'pertanyaan' => '<strong>[UTBK-SNBT 2024 — Penalaran Matematika]</strong> Suatu zat radioaktif memiliki waktu paruh \(5\text{ tahun}\). Jika mula-mula massanya \(80\text{ gram}\), maka sisa massa zat setelah \(15\text{ tahun}\) adalah . . .',
            'pilihan_1' => '\(5\text{ gram}\)',
            'pilihan_2' => '\(10\text{ gram}\)',
            'pilihan_3' => '\(15\text{ gram}\)',
            'pilihan_4' => '\(20\text{ gram}\)',
            'pilihan_5' => '\(40\text{ gram}\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 7.4]</strong> Hitung banyak periode waktu paruh selama \(15\text{ tahun}\):</p>\[ \begin{aligned} n &= \frac{15}{5} = 3\text{ periode} \\\\ M_3 &= 80 \cdot \left(\frac{1}{2}\right)^3 \\\\ &= 80 \cdot \frac{1}{8} \\\\ &= 10\text{ gram} \end{aligned} \]<p class="small text-muted mb-0"><em>Sumber: Pola Penalaran Matematika UTBK-SNBT 2024</em></p>',
        ],
    ],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Aljabar &amp; Fungsi</span>
    <span class="badge bg-warning text-dark me-1">UTBK / SBMPTN / SNBT</span>
    <span class="badge bg-success">Pertemuan 7 dari 7</span>
  </div>
  <h2 class="fw-bold mb-2">Bedah 20 Soal UTBK, SBMPTN &amp; SNBT Eksponen (2015–2024)</h2>
  <p class="mb-0 text-secondary">Panduan strategis menaklukkan soal asli UTBK, SBMPTN, dan SNBT Pengetahuan Kuantitatif topik Eksponen &amp; Bentuk Akar lengkap dengan trik pemfaktoran cepat dan kutipan sumber.</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 7
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 7.1]</strong> Menyederhanakan operasi eksponen dan menyamakan basis prima pada soal UTBK dalam waktu singkat.</li>
    <li class="mb-1"><strong>[TP 7.2]</strong> Menerapkan trik pemfaktoran pangkat terkecil dan kuadrat simetri \((a^x + a^{-x})^2\) pada soal Pengetahuan Kuantitatif.</li>
    <li class="mb-1"><strong>[TP 7.3]</strong> Menyelesaikan persamaan eksponen berbentuk kuadrat, substitusi berantai, dan syarat basis fungsi.</li>
    <li class="mb-0"><strong>[TP 7.4]</strong> Menyederhanakan bentuk akar sekawan, akar bersarang, serta model peluruhan pada soal Penalaran Matematika.</li>
  </ol>
</div>

<h2>1. Peta Pola Soal Eksponen yang Sering Muncul di UTBK-SNBT</h2>
<p>Dalam subtes <strong>Pengetahuan Kuantitatif (PK)</strong> maupun <strong>TKA Saintek</strong>, soal eksponen hampir tidak pernah meminta perhitungan manual angka besar. Empat pola berikut paling sering diujikan:</p>
<ul>
  <li><strong>Pola Pemfaktoran Pangkat Terkecil:</strong> Seperti \(\dfrac{2^{14} - 2^{12}}{2^{11} + 2^{10}}\) (SNBT 2023) — keluarkan \(2^{12}\) dan \(2^{10}\).</li>
  <li><strong>Pola Kuadrat Simetri:</strong> Diketahui \(9^x + 9^{-x}\), ditanya \(3^x + 3^{-x}\) (UTBK 2021 &amp; SNBT 2024) — kuadratkan bentuk yang ditanyakan!</li>
  <li><strong>Pola Penyamaan Basis Prima:</strong> Ubah \(4, 8, 9, 16, 27, 32, 81\) menjadi basis \(2\) atau \(3\).</li>
  <li><strong>Pola Bentuk Akar &amp; Sekawan:</strong> Merasionalkan penyebut dan menarik akar bersarang \(\sqrt{(a+b) \pm 2\sqrt{ab}}\).</li>
</ul>

<h2>2. Contoh Bedah Soal UTBK Terpilih</h2>

<div class="math-example-card mb-3">
  <div class="fw-bold text-primary mb-2">Contoh 1 — Pola Kuadrat Simetri (UTBK 2021) [TP 7.2]</div>
  <p class="mb-2">Jika \(4^x + 4^{-x} = 23\), tentukan nilai dari \(2^x + 2^{-x}\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong></p>
  \[
  \begin{aligned}
  (2^x + 2^{-x})^2 &= (2^x)^2 + 2(2^x)(2^{-x}) + (2^{-x})^2 \\
  &= (4^x + 4^{-x}) + 2 \\
  &= 23 + 2 \\
  &= 25
  \end{aligned}
  \]
  <div class="math-final-answer">Karena \(2^x + 2^{-x} > 0\), maka nilainya adalah \(5\).</div>
</div>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 2 — Pemfaktoran Pangkat Terkecil (UTBK-SNBT 2023) [TP 7.2]</div>
  <p class="mb-2">Tentukan nilai dari \(\dfrac{2^{14} - 2^{12}}{2^{11} + 2^{10}}\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong></p>
  \[
  \begin{aligned}
  \frac{2^{14} - 2^{12}}{2^{11} + 2^{10}} &= \frac{2^{12}(2^2 - 1)}{2^{10}(2^1 + 1)} \\
  &= \frac{2^{12} \cdot 3}{2^{10} \cdot 3} \\
  &= 2^{12 - 10} \\
  &= 4
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, nilainya adalah \(4\).</div>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-book me-2 fs-5"></i>Kutipan &amp; Referensi Sumber Soal
  </div>
  <ul class="mb-0 ps-3 small">
    <li>Arsip Soal Asli SBMPTN (2015–2018), UTBK-SBMPTN (2019–2022), dan UTBK-SNBT (2023–2024) Subtes Pengetahuan Kuantitatif &amp; Matematika Saintek.</li>
    <li><strong>Defantri.com</strong> — <em>Bank Soal Eksponen &amp; Bentuk Akar Matematika SMA dan Pembahasan</em> (<a href="https://www.defantri.com" target="_blank" rel="noopener noreferrer">defantri.com</a>).</li>
    <li><strong>Mathcyber1997.com</strong> — <em>Pangkat, Akar, dan Persamaan Eksponen Standar &amp; HOTS</em> (<a href="https://mathcyber1997.com" target="_blank" rel="noopener noreferrer">mathcyber1997.com</a>).</li>
    <li><strong>Pintarly.id</strong> — <em>Pembahasan Pola Eksponen Pengetahuan Kuantitatif SNBT</em> (<a href="https://pintarly.id" target="_blank" rel="noopener noreferrer">pintarly.id</a>).</li>
  </ul>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Uji kecepatan dan ketepatanmu dengan mengerjakan <strong>20 Soal UTBK-SBMPTN-SNBT</strong> di bawah ini!
</div>
HTML
];
