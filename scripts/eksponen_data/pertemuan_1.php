<?php
$meetings[1] = [
    'code' => 'eksponen-p1-konsep-sifat',
    'name' => 'Eksponen (Pertemuan 1) - Konsep Pangkat & Sifat Dasar',
    'slug' => 'eksponen-p1-konsep-sifat-dasar',
    'title' => 'Pertemuan 1: Konsep Bilangan Berpangkat & Sifat-Sifat Dasar Eksponen',
    'reading_time' => 8,
    'excerpt' => 'Memahami definisi bilangan berpangkat, arti basis dan eksponen, serta menguasai 5 sifat dasar perkalian, pembagian, pangkat bertingkat, dan pangkat nol.',
    'question_ids' => [116, 117, 118, 120, 125, 126, 128, 129, 131, 132, 134, 135, 140, 141, 145],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Aljabar &amp; Fungsi</span>
    <span class="badge bg-info text-dark me-1">Kelas X SMA/SMK</span>
    <span class="badge bg-success">Pertemuan 1 dari 7</span>
  </div>
  <h2 class="fw-bold mb-2">Konsep Bilangan Berpangkat &amp; Sifat-Sifat Dasar Eksponen</h2>
  <p class="mb-0 text-secondary">Pondasi utama eksponen: mengenal arti perpangkatan, menyederhanakan perkalian dan pembagian berulang, serta menguasai sifat dasar pangkat bulat positif dan pangkat nol.</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 1
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 1.1]</strong> Menjelaskan pengertian bilangan berpangkat \(a^n\) sebagai perkalian berulang sebanyak \(n\) faktor.</li>
    <li class="mb-1"><strong>[TP 1.2]</strong> Mengidentifikasi bilangan pokok (basis) dan pangkat (eksponen) pada suatu bentuk eksponen.</li>
    <li class="mb-1"><strong>[TP 1.3]</strong> Menerapkan sifat perkalian, pembagian, dan pemangkatan bilangan berpangkat untuk menyederhanakan ekspresi aljabar.</li>
    <li class="mb-0"><strong>[TP 1.4]</strong> Menentukan nilai bilangan berpangkat nol (\(a^0 = 1, a \neq 0\)) dan menyelesaikan persamaan pangkat dasar.</li>
  </ol>
</div>

<h2>1. Pengertian Bilangan Berpangkat (Eksponen)</h2>
<p>Dalam matematika maupun sains, kita sering menjumpai perkalian bilangan yang sama secara berulang, misalnya \(2 \times 2 \times 2 \times 2 \times 2\). Penulisan berulang tersebut dapat diringkas menggunakan notasi <strong>eksponen</strong> (perpangkatan).</p>

<div class="math-formula-spotlight">
  <div class="small fw-semibold text-muted text-uppercase mb-1">Definisi Pangkat Bulat Positif</div>
  \[ a^n = \underbrace{a \times a \times a \times \dots \times a}_{n \text{ faktor}} \]
</div>

<p>Pada bentuk \(a^n\):</p>
<ul>
  <li><strong>\(a\)</strong> disebut <strong>basis</strong> (bilangan pokok).</li>
  <li><strong>\(n\)</strong> disebut <strong>eksponen</strong> (pangkat), dengan \(n\) bilangan bulat positif.</li>
</ul>

<h2>2. Sifat-Sifat Dasar Eksponen Bulat Positif &amp; Pangkat Nol</h2>
<p>Untuk \(a, b \neq 0\) serta \(m, n\) bilangan bulat, berlaku enam sifat fundamental berikut:</p>

<div class="math-formula-spotlight text-start">
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">1. Perkalian Basis Sama</div>
    \[ a^m \cdot a^n = a^{m+n} \]
  </div>
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">2. Pembagian Basis Sama</div>
    \[ \frac{a^m}{a^n} = a^{m-n} \]
  </div>
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">3. Pangkat dari Pangkat</div>
    \[ (a^m)^n = a^{m \cdot n} \]
  </div>
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">4. Pangkat dari Perkalian</div>
    \[ (ab)^n = a^n b^n \]
  </div>
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">5. Pangkat dari Pembagian</div>
    \[ \left(\frac{a}{b}\right)^n = \frac{a^n}{b^n} \]
  </div>
  <div>
    <div class="fw-bold text-primary mb-1">6. Pangkat Nol</div>
    \[ a^0 = 1 \quad (a \neq 0) \]
  </div>
</div>

<div class="math-concept-card mb-4">
  <i class="ti ti-alert-circle me-1"></i><strong>Catatan Penting:</strong> Sifat penjumlahan atau pengurangan pangkat (\(a^{m+n}\) atau \(a^{m-n}\)) <strong>hanya berlaku jika basisnya sama</strong> dan operasinya berupa perkalian/pembagian. Bentuk \(2^3 + 2^2\) tidak sama dengan \(2^5\), melainkan \(8 + 4 = 12\).
</div>

<h2>3. Contoh Soal Terbimbing</h2>

<div class="math-example-card mb-3">
  <div class="fw-bold text-primary mb-2">Contoh 1 — Menyederhanakan Bentuk Pangkat Campuran [TP 1.3]</div>
  <p class="mb-2">Tentukan nilai dari \(\displaystyle \left(\frac{2^6 \cdot 2^3}{(2^2)^3}\right)^2\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong></p>
  \[
  \begin{aligned}
  \left(\frac{2^6 \cdot 2^3}{(2^2)^3}\right)^2 &= \left(\frac{2^{6+3}}{2^{2 \cdot 3}}\right)^2 \\
  &= \left(\frac{2^9}{2^6}\right)^2 \\
  &= \left(2^{9-6}\right)^2 \\
  &= (2^3)^2 \\
  &= 2^6 \\
  &= 64
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, nilai bentuk tersebut adalah \(64\).</div>
</div>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 2 — Menyamakan Basis pada Persamaan Pangkat Dasar [TP 1.4]</div>
  <p class="mb-2">Jika \(8^x = 2^{12}\), tentukan nilai \(x\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong></p>
  \[
  \begin{aligned}
  8^x &= 2^{12} \\
  (2^3)^x &= 2^{12} \\
  2^{3x} &= 2^{12} \\
  3x &= 12 \\
  x &= 4
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, nilai \(x = 4\).</div>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Sekarang uji pemahamanmu dengan mengerjakan <strong>15 Soal Latihan Pertemuan 1</strong> di bawah ini!
</div>
HTML
];
