<?php
$meetings[6] = [
    'code' => 'eksponen-p6-fungsi-aplikasi-hots',
    'name' => 'Eksponen (Pertemuan 6) - Fungsi, Pertidaksamaan, Aplikasi & HOTS',
    'slug' => 'eksponen-p6-fungsi-aplikasi-hots',
    'title' => 'Pertemuan 6: Fungsi Eksponen, Pertidaksamaan, Aplikasi & Penalaran HOTS',
    'reading_time' => 11,
    'excerpt' => 'Memahami sifat grafik fungsi eksponen, menyelesaikan pertidaksamaan eksponensial, memodelkan pertumbuhan & peluruhan nyata, serta mengerjakan soal penalaran HOTS.',
    'question_ids' => [154, 155, 156, 157, 158, 182, 221, 222, 223, 231, 232, 233, 235],
    'new_questions' => [
        [
            'pertanyaan' => 'Suatu koloni bakteri berkembang biak menjadi dua kali lipat setiap \(20\text{ menit}\). Jika pada pukul \(08.00\) terdapat \(500\text{ bakteri}\), maka banyak bakteri pada pukul \(10.00\) adalah . . .',
            'pilihan_1' => '\(16.000\text{ bakteri}\)',
            'pilihan_2' => '\(24.000\text{ bakteri}\)',
            'pilihan_3' => '\(32.000\text{ bakteri}\)',
            'pilihan_4' => '\(64.000\text{ bakteri}\)',
            'pilihan_5' => '\(128.000\text{ bakteri}\)',
            'jawaban_benar' => 3,
            'penyelesaian' => '<p><strong>[TP 6.3]</strong> Lama waktu pengamatan dari pukul \(08.00\) hingga \(10.00\) adalah \(2\text{ jam} = 120\text{ menit}\).</p>\[ \begin{aligned} n &= \frac{120}{20} = 6\text{ kali pembelahan} \\\\ N(6) &= 500 \cdot 2^6 \\\\ &= 500 \cdot 64 \\\\ &= 32.000\text{ bakteri} \end{aligned} \]<p>Jadi, banyak bakteri pada pukul \(10.00\) adalah <strong>\(32.000\text{ bakteri}\)</strong>.</p>',
        ],
        [
            'pertanyaan' => 'Massa suatu zat radioaktif meluruh menjadi setengahnya setiap \(4\text{ jam}\). Jika massa awal zat adalah \(160\text{ gram}\), maka sisa massa zat setelah \(12\text{ jam}\) adalah . . .',
            'pilihan_1' => '\(10\text{ gram}\)',
            'pilihan_2' => '\(20\text{ gram}\)',
            'pilihan_3' => '\(40\text{ gram}\)',
            'pilihan_4' => '\(60\text{ gram}\)',
            'pilihan_5' => '\(80\text{ gram}\)',
            'jawaban_benar' => 2,
            'penyelesaian' => '<p><strong>[TP 6.3]</strong> Jumlah periode peluruhan selama \(12\text{ jam}\) adalah \(n = \frac{12}{4} = 3\text{ periode}\).</p>\[ \begin{aligned} M(3) &= 160 \cdot \left(\frac{1}{2}\right)^3 \\\\ &= 160 \cdot \frac{1}{8} \\\\ &= 20\text{ gram} \end{aligned} \]<p>Jadi, sisa massa zat radioaktif tersebut adalah <strong>\(20\text{ gram}\)</strong>.</p>',
        ],
    ],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Aljabar &amp; Fungsi</span>
    <span class="badge bg-info text-dark me-1">Kelas X SMA/SMK</span>
    <span class="badge bg-success">Pertemuan 6 dari 7</span>
  </div>
  <h2 class="fw-bold mb-2">Fungsi Eksponen, Pertidaksamaan, Aplikasi &amp; Penalaran HOTS</h2>
  <p class="mb-0 text-secondary">Menutup bab Eksponen dengan memahami karakter grafik fungsi eksponen, aturan tanda pertidaksamaan eksponen, aplikasi pertumbuhan dan peluruhan, serta soal HOTS.</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 6
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 6.1]</strong> Mengidentifikasi sifat grafik fungsi eksponen \(f(x) = k \cdot a^x\) untuk \(a > 1\) (monoton naik) dan \(0 \lt a \lt 1\) (monoton turun).</li>
    <li class="mb-1"><strong>[TP 6.2]</strong> Menyelesaikan pertidaksamaan eksponen \(a^{f(x)} > a^{g(x)}\) dengan memperhatikan arah tanda berdasarkan nilai basis \(a\).</li>
    <li class="mb-1"><strong>[TP 6.3]</strong> Memodelkan dan menyelesaikan masalah kontekstual pertumbuhan dan peluruhan eksponensial.</li>
    <li class="mb-0"><strong>[TP 6.4]</strong> Memecahkan soal penalaran aljabar eksponen tingkat lanjut (tipe UTBK/SNBT).</li>
  </ol>
</div>

<h2>1. Fungsi Eksponen &amp; Sifat Grafiknya</h2>
<p>Fungsi eksponen dasar berbentuk \(f(x) = a^x\) (dengan \(a > 0, a \neq 1\)) selalu memotong sumbu-\(Y\) di titik \((0, 1)\), memiliki asimtot datar sumbu-\(X\) (\(y = 0\)), dan nilainya selalu positif (\(a^x > 0\)):</p>
<ul>
  <li>Jika <strong>\(a > 1\)</strong>, grafik <strong>monoton naik</strong> dari kiri ke kanan.</li>
  <li>Jika <strong>\(0 \lt a \lt 1\)</strong>, grafik <strong>monoton turun</strong> dari kiri ke kanan.</li>
</ul>

<h2>2. Pertidaksamaan Eksponen</h2>
<div class="math-formula-spotlight text-start">
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">1. Basis \(a > 1\) (Tanda Pertidaksamaan Tetap)</div>
    \[ a^{f(x)} > a^{g(x)} \iff f(x) > g(x) \]
  </div>
  <div>
    <div class="fw-bold text-primary mb-1">2. Basis \(0 \lt a \lt 1\) (Tanda Pertidaksamaan Berbalik)</div>
    \[ a^{f(x)} > a^{g(x)} \iff f(x) \lt g(x) \]
  </div>
</div>

<h2>3. Model Pertumbuhan &amp; Peluruhan Eksponensial</h2>
<p>Jika besaran awal \(P_0\) mengalami perubahan dengan laju \(r\) per periode selama \(n\) periode:</p>
<ul>
  <li><strong>Pertumbuhan:</strong> \(P_n = P_0 (1 + r)^n\) (atau \(P_0 \cdot k^n\) untuk kelipatan \(k\) per periode).</li>
  <li><strong>Peluruhan:</strong> \(P_n = P_0 (1 - r)^n\) (untuk waktu paruh, \(M_n = M_0 \left(\frac{1}{2}\right)^n\)).</li>
</ul>

<h2>4. Contoh Soal Terbimbing</h2>

<div class="math-example-card mb-3">
  <div class="fw-bold text-primary mb-2">Contoh 1 — Penalaran Aljabar Eksponen (Tipe UTBK) [TP 6.4]</div>
  <p class="mb-2">Jika \(2^x = 5\), \(5^y = 4\), dan \(4^z = 3\), tentukan nilai \(2^{xyz + 1}\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong> Substitusikan berantai dari bawah ke atas.</p>
  \[
  \begin{aligned}
  2^{xyz} &= ((2^x)^y)^z \\
  &= (5^y)^z \\
  &= 4^z \\
  &= 3
  \end{aligned}
  \]
  <p class="mb-1">Maka nilai \(2^{xyz + 1}\) adalah:</p>
  \[
  \begin{aligned}
  2^{xyz + 1} &= 2^{xyz} \cdot 2^1 \\
  &= 3 \cdot 2 \\
  &= 6
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, nilai \(2^{xyz + 1} = 6\).</div>
</div>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 2 — Pertumbuhan Bakteri [TP 6.3]</div>
  <p class="mb-2">Sebuah kultur memiliki \(1.000\) bakteri dan membelah diri menjadi \(2\) kali lipat setiap \(30\text{ menit}\). Berapa jumlah bakteri setelah \(2\text{ jam}\)?</p>
  <p class="mb-1"><strong>Penyelesaian:</strong></p>
  \[
  \begin{aligned}
  n &= \frac{120\text{ menit}}{30\text{ menit}} = 4\text{ periode} \\
  P_4 &= 1.000 \cdot 2^4 \\
  &= 1.000 \cdot 16 \\
  &= 16.000\text{ bakteri}
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, jumlah bakteri setelah \(2\text{ jam}\) adalah \(16.000\text{ bakteri}\).</div>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Tuntaskan bab Eksponen dengan mengerjakan <strong>15 Soal Latihan Pertemuan 6</strong> di bawah ini!
</div>
HTML
];
