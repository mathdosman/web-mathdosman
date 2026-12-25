<?php
$meetings[3] = [
    'code' => 'eksponen-p3-bentuk-akar',
    'name' => 'Eksponen (Pertemuan 3) - Bentuk Akar & Merasionalkan Penyebut',
    'slug' => 'eksponen-p3-bentuk-akar-rasionalisasi',
    'title' => 'Pertemuan 3: Bentuk Akar, Operasi Aljabar & Merasionalkan Penyebut',
    'reading_time' => 10,
    'excerpt' => 'Menyederhanakan bentuk akar, melakukan operasi penjumlahan dan perkalian bentuk akar, merasionalkan penyebut dengan akar sekawan, serta menyederhanakan akar bersarang.',
    'question_ids' => [143, 146, 160, 161, 162, 163, 169, 170, 171, 173, 212, 215, 218, 219, 220],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Aljabar &amp; Fungsi</span>
    <span class="badge bg-info text-dark me-1">Kelas X SMA/SMK</span>
    <span class="badge bg-success">Pertemuan 3 dari 7</span>
  </div>
  <h2 class="fw-bold mb-2">Bentuk Akar, Operasi Aljabar &amp; Merasionalkan Penyebut</h2>
  <p class="mb-0 text-secondary">Menguasai penyederhanaan bilangan irasional bentuk akar, operasi hitung aljabar, teknik merasionalkan penyebut dengan sekawan, hingga trik cepat akar bersarang.</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 3
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 3.1]</strong> Menyederhanakan bentuk akar \(\sqrt{a \cdot b}\) dengan memfaktorkan faktor kuadrat sempurna.</li>
    <li class="mb-1"><strong>[TP 3.2]</strong> Melakukan operasi penjumlahan, pengurangan, dan perkalian pada bentuk akar sejenis maupun majemuk.</li>
    <li class="mb-1"><strong>[TP 3.3]</strong> Merasionalkan penyebut pecahan bentuk akar menggunakan pasangan akar sekawan.</li>
    <li class="mb-0"><strong>[TP 3.4]</strong> Menyederhanakan bentuk akar bersarang \(\sqrt{(a+b) \pm 2\sqrt{ab}}\) menjadi \(\sqrt{a} \pm \sqrt{b}\).</li>
  </ol>
</div>

<h2>1. Menyederhanakan &amp; Operasi Bentuk Akar</h2>
<p>Sebuah bentuk akar \(\sqrt{n}\) dapat disederhanakan dengan memecah \(n\) menjadi perkalian <strong>bilangan kuadrat sempurna</strong> (seperti \(4, 9, 16, 25, 36, 49, \dots\)) dan faktor sisanya:</p>

<div class="math-formula-spotlight text-start">
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">1. Perkalian / Pemecahan Akar</div>
    \[ \sqrt{a \cdot b} = \sqrt{a} \cdot \sqrt{b} \]
  </div>
  <div>
    <div class="fw-bold text-primary mb-1">2. Penjumlahan &amp; Pengurangan Akar Sejenis</div>
    \[ p\sqrt{c} \pm q\sqrt{c} = (p \pm q)\sqrt{c} \]
  </div>
</div>

<p><strong>Syarat Penjumlahan/Pengurangan:</strong> Hanya suku dengan <strong>akar yang sama persis</strong> yang dapat dijumlahkan atau dikurangkan koefisiennya.</p>

<h2>2. Merasionalkan Penyebut Pecahan Bentuk Akar</h2>
<p>Dalam penulisan matematika baku, penyebut pecahan tidak boleh memuat bentuk akar. Kalikan pembilang dan penyebut dengan <strong>bentuk sekawan</strong> penyebutnya:</p>
<ul>
  <li>\(\dfrac{c}{\sqrt{a}} \times \dfrac{\sqrt{a}}{\sqrt{a}} = \dfrac{c\sqrt{a}}{a}\)</li>
  <li>Sekawan dari \((p + \sqrt{q})\) adalah \((p - \sqrt{q})\), memanfaatkan identitas \((A+B)(A-B) = A^2 - B^2\).</li>
  <li>Sekawan dari \((\sqrt{a} + \sqrt{b})\) adalah \((\sqrt{a} - \sqrt{b})\), sehingga hasil kali penyebutnya menjadi \(a - b\).</li>
</ul>

<h2>3. Bentuk Akar Bersarang (Akar di Dalam Akar)</h2>
<p>Untuk \(a > b > 0\), berlaku rumus cepat akar bersarang (pastikan angka di depan akar dalam bernilai <strong>2</strong> terlebih dahulu):</p>
<div class="math-formula-spotlight">
  \[ \sqrt{(a+b) \pm 2\sqrt{ab}} = \sqrt{a} \pm \sqrt{b} \quad (a > b) \]
</div>

<h2>4. Contoh Soal Terbimbing</h2>

<div class="math-example-card mb-3">
  <div class="fw-bold text-primary mb-2">Contoh 1 — Merasionalkan Penyebut Bentuk Sekawan [TP 3.3]</div>
  <p class="mb-2">Sederhanakan \(\displaystyle \frac{\sqrt{5} + \sqrt{3}}{\sqrt{5} - \sqrt{3}}\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong></p>
  \[
  \begin{aligned}
  \frac{\sqrt{5} + \sqrt{3}}{\sqrt{5} - \sqrt{3}} &= \frac{\sqrt{5} + \sqrt{3}}{\sqrt{5} - \sqrt{3}} \times \frac{\sqrt{5} + \sqrt{3}}{\sqrt{5} + \sqrt{3}} \\
  &= \frac{(\sqrt{5})^2 + 2\sqrt{15} + (\sqrt{3})^2}{(\sqrt{5})^2 - (\sqrt{3})^2} \\
  &= \frac{5 + 2\sqrt{15} + 3}{5 - 3} \\
  &= \frac{8 + 2\sqrt{15}}{2} \\
  &= 4 + \sqrt{15}
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, bentuk sederhananya adalah \(4 + \sqrt{15}\).</div>
</div>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 2 — Menyederhanakan Akar Bersarang [TP 3.4]</div>
  <p class="mb-2">Sederhanakan bentuk \(\sqrt{9 - 4\sqrt{5}}\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong> Ubah \(4\sqrt{5}\) menjadi \(2 \cdot 2\sqrt{5} = 2\sqrt{20}\) agar muncul angka \(2\) di depan akar dalam.</p>
  \[
  \begin{aligned}
  \sqrt{9 - 4\sqrt{5}} &= \sqrt{9 - 2\sqrt{20}} \\
  &= \sqrt{(5 + 4) - 2\sqrt{5 \cdot 4}} \\
  &= \sqrt{5} - \sqrt{4} \\
  &= \sqrt{5} - 2
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, bentuk sederhananya adalah \(\sqrt{5} - 2\).</div>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Kerjakan <strong>15 Soal Latihan Pertemuan 3</strong> di bawah ini untuk memantapkan penguasaan bentuk akar!
</div>
HTML
];
