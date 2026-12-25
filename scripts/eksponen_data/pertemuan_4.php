<?php
$meetings[4] = [
    'code' => 'eksponen-p4-persamaan-dasar',
    'name' => 'Eksponen (Pertemuan 4) - Persamaan Eksponen Dasar & Kuadrat',
    'slug' => 'eksponen-p4-persamaan-dasar-kuadrat',
    'title' => 'Pertemuan 4: Persamaan Eksponen Dasar & Bentuk Persamaan Kuadrat',
    'reading_time' => 10,
    'excerpt' => 'Menyelesaikan persamaan eksponensial dengan menyamakan bilangan pokok (basis yang sama) serta persamaan eksponen berbentuk persamaan kuadrat.',
    'question_ids' => [186, 187, 188, 189, 190, 192, 193, 194, 196, 197, 198, 199, 200, 227, 234],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Aljabar &amp; Fungsi</span>
    <span class="badge bg-info text-dark me-1">Kelas X SMA/SMK</span>
    <span class="badge bg-success">Pertemuan 4 dari 7</span>
  </div>
  <h2 class="fw-bold mb-2">Persamaan Eksponen Dasar &amp; Bentuk Persamaan Kuadrat</h2>
  <p class="mb-0 text-secondary">Strategi sistematis menyelesaikan persamaan eksponen dengan menyamakan basis serta teknik substitusi pemisalan untuk persamaan eksponen kuadrat.</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 4
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 4.1]</strong> Menyelesaikan persamaan eksponen bentuk \(a^{f(x)} = 1\) menggunakan sifat \(a^0 = 1\).</li>
    <li class="mb-1"><strong>[TP 4.2]</strong> Menyelesaikan persamaan bentuk \(a^{f(x)} = a^p\) dan \(a^{f(x)} = a^{g(x)}\) dengan menyamakan bilangan pokok.</li>
    <li class="mb-1"><strong>[TP 4.3]</strong> Mengubah basis pecahan atau desimal (seperti \(\frac{1}{a^k}\) atau \(0{,}2\)) ke bentuk pangkat negatif agar basis ruas kiri dan kanan sama.</li>
    <li class="mb-0"><strong>[TP 4.4]</strong> Menyelesaikan persamaan eksponen berbentuk kuadrat \(A(a^x)^2 + B(a^x) + C = 0\) menggunakan pemisalan \(y = a^x > 0\).</li>
  </ol>
</div>

<h2>1. Tiga Bentuk Persamaan Eksponen dengan Basis Sama</h2>
<p>Untuk \(a > 0\) dan \(a \neq 1\), karena fungsi eksponen bersifat satu-ke-satu, penyamaan basis memungkinkan kita menyamakan pangkatnya secara langsung:</p>

<div class="math-formula-spotlight text-start">
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">1. Bentuk \(a^{f(x)} = 1\)</div>
    \[ a^{f(x)} = 1 \implies f(x) = 0 \quad (\text{karena } 1 = a^0) \]
  </div>
  <div class="mb-3">
    <div class="fw-bold text-primary mb-1">2. Bentuk \(a^{f(x)} = a^p\)</div>
    \[ a^{f(x)} = a^p \implies f(x) = p \]
  </div>
  <div>
    <div class="fw-bold text-primary mb-1">3. Bentuk \(a^{f(x)} = a^{g(x)}\)</div>
    \[ a^{f(x)} = a^{g(x)} \implies f(x) = g(x) \]
  </div>
</div>

<h2>2. Persamaan Eksponen Berbentuk Persamaan Kuadrat</h2>
<p>Jika persamaan memuat suku seperti \(a^{2x}\) dan \(a^x\), gunakan pemisalan \(y = a^x\):</p>
<div class="math-formula-spotlight">
  \[
  \begin{aligned}
  A(a^x)^2 + B(a^x) + C &= 0 \\
  \text{Misal } y = a^x \; (y > 0) &\implies Ay^2 + By + C = 0
  \end{aligned}
  \]
</div>
<p><strong>Perhatian:</strong> Nilai \(y = a^x\) selalu <strong>positif</strong> (\(y > 0\)). Jika pemfaktoran menghasilkan \(y \le 0\), nilai tersebut harus ditolak (tidak memenuhi).</p>

<h2>3. Contoh Soal Terbimbing</h2>

<div class="math-example-card mb-3">
  <div class="fw-bold text-primary mb-2">Contoh 1 — Menyamakan Basis Pangkat Kuadrat [TP 4.2]</div>
  <p class="mb-2">Tentukan himpunan penyelesaian persamaan \(3^{x^2 - 2x - 15} = 1\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong></p>
  \[
  \begin{aligned}
  3^{x^2 - 2x - 15} &= 1 \\
  3^{x^2 - 2x - 15} &= 3^0 \\
  x^2 - 2x - 15 &= 0 \\
  (x - 5)(x + 3) &= 0 \\
  x = 5 \quad &\text{atau} \quad x = -3
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, himpunan penyelesaiannya adalah \(\{-3, 5\}\).</div>
</div>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 2 — Persamaan Eksponen Berbentuk Kuadrat [TP 4.4]</div>
  <p class="mb-2">Tentukan himpunan penyelesaian dari \(3^{2x+1} + 9 = 28 \cdot 3^x\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong> Ubah \(3^{2x+1} = 3 \cdot (3^x)^2\), lalu misalkan \(y = 3^x > 0\).</p>
  \[
  \begin{aligned}
  3 \cdot (3^x)^2 - 28 \cdot 3^x + 9 &= 0 \\
  3y^2 - 28y + 9 &= 0 \\
  (3y - 1)(y - 9) &= 0
  \end{aligned}
  \]
  <p class="mb-1">Diperoleh dua nilai \(y\) (keduanya positif sehingga memenuhi):</p>
  \[
  \begin{aligned}
  3y - 1 &= 0 \implies y = \frac{1}{3} \implies 3^x = 3^{-1} \implies x = -1 \\
  y - 9 &= 0 \implies y = 9 \implies 3^x = 3^2 \implies x = 2
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, himpunan penyelesaiannya adalah \(\{-1, 2\}\).</div>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Asah keterampilanmu dengan <strong>15 Soal Latihan Pertemuan 4</strong> di bawah ini!
</div>
HTML
];
