<?php
$meetings[5] = [
    'code' => 'eksponen-p5-persamaan-lanjut',
    'name' => 'Eksponen (Pertemuan 5) - Persamaan Eksponen Lanjut & Kasus Khusus',
    'slug' => 'eksponen-p5-persamaan-eksponen-lanjut',
    'title' => 'Pertemuan 5: Persamaan Eksponen Lanjut (Basis Berbeda & Basis Fungsi)',
    'reading_time' => 11,
    'excerpt' => 'Menguasai persamaan eksponen dengan basis berbeda, persamaan berpangkat dan berbasis fungsi beserta 4 syarat ujinya, serta penyamaan pangkat fungsi.',
    'question_ids' => [191, 201, 202, 203, 204, 205, 206, 207, 208, 209, 210, 226, 228, 229, 230],
    'content_html' => <<<'HTML'
<div class="materi-header mb-4">
  <div class="mb-2">
    <span class="badge bg-primary me-1">Aljabar &amp; Fungsi</span>
    <span class="badge bg-info text-dark me-1">Kelas X SMA/SMK</span>
    <span class="badge bg-success">Pertemuan 5 dari 7</span>
  </div>
  <h2 class="fw-bold mb-2">Persamaan Eksponen Lanjut (Basis Berbeda &amp; Basis Fungsi)</h2>
  <p class="mb-0 text-secondary">Menyelesaikan persamaan eksponen yang basisnya tidak dapat disamakan, serta menguji seluruh syarat khusus saat basis maupun pangkat sama-sama berupa fungsi aljabar.</p>
</div>

<div class="math-concept-card mb-4">
  <div class="fw-bold text-primary mb-2 d-flex align-items-center">
    <i class="ti ti-target-arrow me-2 fs-5"></i>Tujuan Pembelajaran (TP) Pertemuan 5
  </div>
  <ol class="mb-0 ps-3">
    <li class="mb-1"><strong>[TP 5.1]</strong> Menyelesaikan persamaan bentuk \(a^{f(x)} = b^{f(x)}\) dengan \(a \neq b\) menggunakan syarat pangkat \(f(x) = 0\).</li>
    <li class="mb-1"><strong>[TP 5.2]</strong> Menentukan himpunan penyelesaian persamaan \(f(x)^{g(x)} = f(x)^{h(x)}\) dengan menguji empat kemungkinan kondisi secara teliti.</li>
    <li class="mb-1"><strong>[TP 5.3]</strong> Menyelesaikan persamaan bentuk \(f(x)^{h(x)} = g(x)^{h(x)}\) menggunakan dua kemungkinan kondisi (\(f(x)=g(x)\) dan \(h(x)=0\)).</li>
    <li class="mb-0"><strong>[TP 5.4]</strong> Menggunakan sifat logaritma atau manipulasi aljabar saat basis dan pangkat berbeda tidak dapat disamakan langsung.</li>
  </ol>
</div>

<h2>1. Persamaan Basis Berbeda, Pangkat Sama: \(a^{f(x)} = b^{f(x)}\)</h2>
<p>Jika \(a, b > 0\), \(a, b \neq 1\), dan \(a \neq b\), satu-satunya cara agar \(a^{f(x)} = b^{f(x)}\) bernilai sama adalah ketika pangkatnya bernilai nol (karena \(a^0 = b^0 = 1\)):</p>
<div class="math-formula-spotlight">
  \[ a^{f(x)} = b^{f(x)} \implies f(x) = 0 \]
</div>

<h2>2. Persamaan Basis Fungsi: \(f(x)^{g(x)} = f(x)^{h(x)}\)</h2>
<p>Ini adalah bentuk yang paling sering menjebak siswa karena ada <strong>4 kemungkinan</strong> yang wajib diperiksa:</p>
<ol>
  <li><strong>Pangkat sama:</strong> \(g(x) = h(x)\)</li>
  <li><strong>Basis bernilai 1:</strong> \(f(x) = 1\) (selalu memenuhi karena \(1^{g(x)} = 1^{h(x)} = 1\))</li>
  <li><strong>Basis bernilai 0:</strong> \(f(x) = 0\), <strong>dengan syarat</strong> kedua pangkat bernilai positif (\(g(x) > 0\) dan \(h(x) > 0\))</li>
  <li><strong>Basis bernilai \(-1\):</strong> \(f(x) = -1\), <strong>dengan syarat</strong> \(g(x)\) dan \(h(x)\) keduanya sama-sama genap atau sama-sama ganjil.</li>
</ol>

<h2>3. Persamaan Pangkat Fungsi Sama: \(f(x)^{h(x)} = g(x)^{h(x)}\)</h2>
<p>Periksa <strong>2 kemungkinan</strong> berikut:</p>
<ol>
  <li><strong>Basis sama:</strong> \(f(x) = g(x)\)</li>
  <li><strong>Pangkat bernilai 0:</strong> \(h(x) = 0\), <strong>dengan syarat</strong> \(f(x) \neq 0\) dan \(g(x) \neq 0\) (menghindari bentuk \(0^0\)).</li>
</ol>

<h2>4. Contoh Soal Terbimbing</h2>

<div class="math-example-card mb-3">
  <div class="fw-bold text-primary mb-2">Contoh 1 — Basis Berbeda, Pangkat Sama [TP 5.1]</div>
  <p class="mb-2">Tentukan himpunan penyelesaian dari \(3^{x^2 - 2x - 15} = 5^{x^2 - 2x - 15}\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong> Karena basis \(3 \neq 5\) dan pangkatnya sama, maka pangkat harus bernilai \(0\).</p>
  \[
  \begin{aligned}
  x^2 - 2x - 15 &= 0 \\
  (x - 5)(x + 3) &= 0 \\
  x = 5 \quad &\text{atau} \quad x = -3
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, himpunan penyelesaiannya adalah \(\{-3, 5\}\).</div>
</div>

<div class="math-example-card mb-4">
  <div class="fw-bold text-primary mb-2">Contoh 2 — Uji 4 Kondisi Basis Fungsi [TP 5.2]</div>
  <p class="mb-2">Tentukan nilai \(x\) yang memenuhi \((x - 2)^{2x+3} = (x - 2)^{x+1}\).</p>
  <p class="mb-1"><strong>Penyelesaian:</strong> Misalkan \(f(x) = x - 2\), \(g(x) = 2x + 3\), dan \(h(x) = x + 1\).</p>
  \[
  \begin{aligned}
  \text{1) } g(x) = h(x): &\quad 2x + 3 = x + 1 \implies x = -2 \\
  \text{2) } f(x) = 1: &\quad x - 2 = 1 \implies x = 3 \\
  \text{3) } f(x) = 0: &\quad x - 2 = 0 \implies x = 2 \text{ (cek: } g(2)=7 > 0,\; h(2)=3 > 0 \rightarrow \text{memenuhi)} \\
  \text{4) } f(x) = -1: &\quad x - 2 = -1 \implies x = 1 \text{ (cek: } g(1)=5 \text{ ganjil},\; h(1)=2 \text{ genap} \rightarrow \text{tidak memenuhi)}
  \end{aligned}
  \]
  <div class="math-final-answer">Jadi, nilai \(x\) yang memenuhi adalah \(\{-2, 2, 3\}\).</div>
</div>

<div class="math-practice-banner">
  <i class="ti ti-pencil me-2"></i>Uji ketelitianmu dengan mengerjakan <strong>15 Soal Latihan Pertemuan 5</strong> di bawah ini!
</div>
HTML
];
