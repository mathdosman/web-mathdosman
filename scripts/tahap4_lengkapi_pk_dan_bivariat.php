<?php
require "/www/wwwroot/mathdosman.my.id/config/db.php";
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

function upsertContent(PDO $pdo, int $catId, string $materi, string $submateri, int $order, string $slug, string $title, string $excerpt, string $html): int {
    $chk = $pdo->prepare("SELECT id FROM contents WHERE slug = ?");
    $chk->execute([$slug]);
    $existing = $chk->fetchColumn();
    if ($existing) {
        $pdo->prepare("UPDATE contents SET category_id=?, materi=?, submateri=?, `order`=?, title=?, excerpt=?, content_html=?, status='published' WHERE id=?")
            ->execute([$catId, $materi, $submateri, $order, $title, $excerpt, $html, $existing]);
        echo "Updated content #$existing ($slug)\n";
        return (int)$existing;
    }
    $stmt = $pdo->prepare("INSERT INTO contents (type, title, slug, materi, submateri, category_id, `order`, reading_time, excerpt, content_html, status, published_at) VALUES ('materi', ?, ?, ?, ?, ?, ?, 8, ?, ?, 'published', NOW())");
    $stmt->execute([$title, $slug, $materi, $submateri, $catId, $order, $excerpt, $html]);
    $id = (int)$pdo->lastInsertId();
    echo "Inserted content #$id ($slug)\n";
    return $id;
}

function addVisualQuestion(PDO $pdo, int $pkgId, string $tag, string $materi, string $submateri, string $pertanyaan, array $pilihan, string $jawaban, string $penyelesaian): void {
    $chk = $pdo->prepare("SELECT q.id FROM questions q JOIN package_questions pq ON pq.question_id = q.id WHERE pq.package_id = ? AND q.pertanyaan LIKE ?");
    $chk->execute([$pkgId, "%data-visual=\"$tag\"%"]);
    if ($chk->fetchColumn()) { echo "Skip PKG#$pkgId ($tag)\n"; return; }
    $stmt = $pdo->prepare("INSERT INTO questions (subject_id, pertanyaan, tipe_soal, pilihan_1, pilihan_2, pilihan_3, pilihan_4, pilihan_5, jawaban_benar, penyelesaian, status_soal, materi, submateri) VALUES (1, ?, 'pg', ?, ?, ?, ?, ?, ?, ?, 'published', ?, ?)");
    $stmt->execute([$pertanyaan, $pilihan[0], $pilihan[1], $pilihan[2], $pilihan[3], $pilihan[4], $jawaban, $penyelesaian, $materi, $submateri]);
    $qid = (int)$pdo->lastInsertId();
    $maxOrd = (int)$pdo->query("SELECT COALESCE(MAX(question_number), 0) FROM package_questions WHERE package_id = $pkgId")->fetchColumn();
    $pdo->prepare("INSERT INTO package_questions (package_id, question_id, question_number) VALUES (?, ?, ?)")->execute([$pkgId, $qid, $maxOrd + 1]);
    echo "Added visual Q=$qid to PKG=$pkgId ($tag)\n";
}

// === A. PERSAMAAN KUADRAT (cat=4) ===
$pk3Html = <<<'HTML'
<h2>1. Pengertian Diskriminan ($D$)</h2>
<p>Pada persamaan kuadrat $ax^2 + bx + c = 0$ ($a \neq 0$), nilai <strong>diskriminan</strong> didefinisikan sebagai:</p>
<p>$$D = b^2 - 4ac$$</p>
<p>Nilai $D$ menentukan banyaknya titik potong grafik fungsi kuadrat $f(x) = ax^2 + bx + c$ terhadap sumbu-$X$ sekaligus jenis akar-akarnya.</p>
<figure class="my-3 text-center" data-visual="pk-diskriminan">
<svg viewBox="0 0 430 165" width="430" height="165" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Pengaruh Diskriminan terhadap Grafik Parabola">
  <!-- D > 0 -->
  <line x1="20" y1="105" x2="130" y2="105" stroke="currentColor" stroke-width="1.4" opacity="0.6"/>
  <path d="M 35 30 Q 75 165 115 30" fill="none" stroke="#198754" stroke-width="2.5"/>
  <circle cx="52" cy="105" r="3.5" fill="#dc3545"/>
  <circle cx="98" cy="105" r="3.5" fill="#dc3545"/>
  <text x="75" y="148" text-anchor="middle" font-size="11" font-weight="bold" fill="#198754">D &gt; 0 (2 Akar Real)</text>
  <!-- D = 0 -->
  <line x1="160" y1="105" x2="270" y2="105" stroke="currentColor" stroke-width="1.4" opacity="0.6"/>
  <path d="M 175 25 Q 215 185 255 25" fill="none" stroke="#0d6efd" stroke-width="2.5"/>
  <circle cx="215" cy="105" r="4" fill="#dc3545"/>
  <text x="215" y="148" text-anchor="middle" font-size="11" font-weight="bold" fill="#0d6efd">D = 0 (1 Akar Kembar)</text>
  <!-- D < 0 -->
  <line x1="300" y1="105" x2="410" y2="105" stroke="currentColor" stroke-width="1.4" opacity="0.6"/>
  <path d="M 315 20 Q 355 125 395 20" fill="none" stroke="#fd7e14" stroke-width="2.5"/>
  <text x="355" y="148" text-anchor="middle" font-size="11" font-weight="bold" fill="#fd7e14">D &lt; 0 (Akar Imajiner)</text>
</svg>
<figcaption class="small text-muted mt-1">Tiga kemungkinan posisi parabola $y = ax^2 + bx + c$ ($a &gt; 0$) terhadap sumbu-$X$ berdasarkan nilai diskriminan $D$.</figcaption>
</figure>
<ul>
  <li><strong>$D &gt; 0$</strong>: Memiliki dua akar real berbeda ($x_1 \neq x_2$).</li>
  <li><strong>$D = 0$</strong>: Memiliki dua akar real sama/kembar ($x_1 = x_2$).</li>
  <li><strong>$D &lt; 0$</strong>: Tidak memiliki akar real (akar imajiner/kompleks).</li>
</ul>
<h3>Contoh Soal</h3>
<p>Tentukan nilai $k$ agar persamaan $x^2 - 6x + (k + 2) = 0$ memiliki akar kembar!</p>
<p><strong>Penyelesaian:</strong> Syarat akar kembar adalah $D = 0$.<br>
$b^2 - 4ac = (-6)^2 - 4(1)(k + 2) = 0 \implies 36 - 4k - 8 = 0 \implies 4k = 28 \implies k = 7$.</p>
HTML;
upsertContent($pdo, 4, 'Aljabar & Fungsi', 'Persamaan Kuadrat', 3, 'pertemuan-3-diskriminan-jenis-akar-persamaan-kuadrat', 'Pertemuan 3: Diskriminan, Jenis-Jenis Akar & Grafik Parabola', 'Memahami nilai diskriminan D = b^2 - 4ac untuk menentukan jenis akar dan posisi grafik parabola.', $pk3Html);

$pk4Html = <<<'HTML'
<h2>1. Menyusun Persamaan Kuadrat Baru</h2>
<p>Jika diketahui akar-akar suatu persamaan kuadrat adalah $\alpha$ dan $\beta$, maka persamaan kuadratnya dapat disusun dengan dua cara:</p>
<ul>
  <li><strong>Bentuk Faktor:</strong> $(x - \alpha)(x - \beta) = 0$</li>
  <li><strong>Bentuk Jumlah &amp; Hasil Kali:</strong> $x^2 - (\alpha + \beta)x + (\alpha \cdot \beta) = 0$</li>
</ul>
<h2>2. Bentuk Simetris Akar-Akar</h2>
<p>Untuk persamaan kuadrat baru yang akar-akarnya merupakan transformasi dari akar persamaan $ax^2 + bx + c = 0$ ($x_1 + x_2 = -\frac{b}{a}$ dan $x_1 x_2 = \frac{c}{a}$):</p>
<ul>
  <li>$x_1^2 + x_2^2 = (x_1 + x_2)^2 - 2x_1 x_2$</li>
  <li>$\dfrac{1}{x_1} + \dfrac{1}{x_2} = \dfrac{x_1 + x_2}{x_1 x_2}$</li>
  <li>$(x_1 - x_2)^2 = (x_1 + x_2)^2 - 4x_1 x_2$</li>
</ul>
<h3>Contoh Soal UTBK</h3>
<p>Jika $x_1$ dan $x_2$ adalah akar-akar $x^2 - 5x + 3 = 0$, susunlah persamaan kuadrat baru yang akar-akarnya $2x_1$ dan $2x_2$!</p>
<p><strong>Penyelesaian:</strong><br>
$x_1 + x_2 = 5$ dan $x_1 x_2 = 3$.<br>
Jumlah akar baru $= 2x_1 + 2x_2 = 2(5) = 10$.<br>
Kali akar baru $= (2x_1)(2x_2) = 4(3) = 12$.<br>
Jadi, persamaan kuadrat barunya adalah $x^2 - 10x + 12 = 0$.</p>
HTML;
upsertContent($pdo, 4, 'Aljabar & Fungsi', 'Persamaan Kuadrat', 4, 'pertemuan-4-menyusun-persamaan-kuadrat-baru', 'Pertemuan 4: Menyusun Persamaan Kuadrat Baru & Soal HOTS', 'Strategi menyusun persamaan kuadrat baru menggunakan bentuk faktor dan identitas simetris akar.', $pk4Html);

// Visual question for PKG#29 (Persamaan Kuadrat)
$qPkSvg = <<<'HTML'
<p>Perhatikan sketsa grafik fungsi kuadrat $f(x) = x^2 - 4x + c$ yang menyinggung sumbu-$X$ di titik $(2, 0)$ berikut:</p>
<figure class="my-2 text-center" data-visual="pk-q-graph">
<svg viewBox="0 0 340 165" width="340" height="165" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Grafik Parabola Menyinggung Sumbu X">
  <line x1="25" y1="130" x2="315" y2="130" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <line x1="90" y1="15" x2="90" y2="150" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <path d="M 90 45 Q 170 215 250 45" fill="none" stroke="#0d6efd" stroke-width="2.5"/>
  <circle cx="170" cy="130" r="4.5" fill="#dc3545"/>
  <text x="155" y="148" font-size="11" font-weight="bold" fill="#dc3545">(2, 0)</text>
</svg>
</figure>
<p>Nilai konstanta $c$ yang memenuhi grafik tersebut adalah ....</p>
HTML;
addVisualQuestion($pdo, 29, 'pk-q-graph', 'Aljabar & Fungsi', 'Persamaan Kuadrat', $qPkSvg, [
    '$1$',
    '$2$',
    '$3$',
    '$4$',
    '$8$'
], 'D', '<p>Grafik menyinggung sumbu-$X \implies D = 0$.<br>$b^2 - 4ac = (-4)^2 - 4(1)(c) = 0 \implies 16 - 4c = 0 \implies c = 4$.</p>');

// === B. BIVARIAT (cat=28) ===
// 1. Update #91 title, order, and inject scatter SVG
$pdo->prepare("UPDATE contents SET title = ?, `order` = ? WHERE id = 91")
    ->execute(['Pertemuan 1: Pengantar Statistika Bivariat & Diagram Pencar', 1]);
$stmt91 = $pdo->query("SELECT content_html FROM contents WHERE id = 91")->fetchColumn();
if (strpos((string)$stmt91, 'data-visual="bivariat-scatter"') === false) {
    $svgScatter = <<<'HTML'
<figure class="my-3 text-center" data-visual="bivariat-scatter">
<svg viewBox="0 0 430 160" width="430" height="160" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Pola Diagram Pencar Positif, Negatif, dan Tidak Berkorelasi">
  <!-- Positif -->
  <line x1="25" y1="120" x2="125" y2="120" stroke="currentColor" stroke-width="1.3" opacity="0.6"/>
  <line x1="25" y1="25" x2="25" y2="120" stroke="currentColor" stroke-width="1.3" opacity="0.6"/>
  <circle cx="38" cy="108" r="3" fill="#198754"/><circle cx="52" cy="95" r="3" fill="#198754"/>
  <circle cx="68" cy="80" r="3" fill="#198754"/><circle cx="84" cy="64" r="3" fill="#198754"/>
  <circle cx="102" cy="48" r="3" fill="#198754"/><circle cx="115" cy="36" r="3" fill="#198754"/>
  <text x="75" y="142" text-anchor="middle" font-size="11" font-weight="bold" fill="#198754">Korelasi Positif</text>
  <!-- Negatif -->
  <line x1="165" y1="120" x2="265" y2="120" stroke="currentColor" stroke-width="1.3" opacity="0.6"/>
  <line x1="165" y1="25" x2="165" y2="120" stroke="currentColor" stroke-width="1.3" opacity="0.6"/>
  <circle cx="178" cy="36" r="3" fill="#dc3545"/><circle cx="195" cy="52" r="3" fill="#dc3545"/>
  <circle cx="212" cy="70" r="3" fill="#dc3545"/><circle cx="228" cy="86" r="3" fill="#dc3545"/>
  <circle cx="244" cy="100" r="3" fill="#dc3545"/><circle cx="256" cy="110" r="3" fill="#dc3545"/>
  <text x="215" y="142" text-anchor="middle" font-size="11" font-weight="bold" fill="#dc3545">Korelasi Negatif</text>
  <!-- Acak -->
  <line x1="305" y1="120" x2="405" y2="120" stroke="currentColor" stroke-width="1.3" opacity="0.6"/>
  <line x1="305" y1="25" x2="305" y2="120" stroke="currentColor" stroke-width="1.3" opacity="0.6"/>
  <circle cx="320" cy="42" r="3" fill="#6c757d"/><circle cx="335" cy="105" r="3" fill="#6c757d"/>
  <circle cx="352" cy="55" r="3" fill="#6c757d"/><circle cx="370" cy="96" r="3" fill="#6c757d"/>
  <circle cx="385" cy="38" r="3" fill="#6c757d"/><circle cx="395" cy="78" r="3" fill="#6c757d"/>
  <text x="355" y="142" text-anchor="middle" font-size="11" font-weight="bold" fill="#6c757d">Tidak Berkorelasi</text>
</svg>
<figcaption class="small text-muted mt-1">Arah sebaran titik pada diagram pencar menunjukkan arah hubungan antara variabel bebas $X$ dan variabel terikat $Y$.</figcaption>
</figure>
HTML;
    $new91 = $stmt91 . "\n" . $svgScatter;
    $pdo->prepare("UPDATE contents SET content_html = ? WHERE id = 91")->execute([$new91]);
    echo "Injected bivariat-scatter into content #91\n";
}

// 2. Bivariat Pertemuan 2: Regresi Linear
$biv2Html = <<<'HTML'
<h2>1. Persamaan Garis Regresi Linear ($\hat{y} = a + bx$)</h2>
<p><strong>Regresi linear sederhana</strong> digunakan untuk memodelkan hubungan linear antara variabel independen ($x$) dan variabel dependen ($y$) serta melakukan prediksi nilai $y$ berdasarkan $x$.</p>
<figure class="my-3 text-center" data-visual="bivariat-regresi">
<svg viewBox="0 0 400 200" width="400" height="200" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Garis Regresi Linear dan Residu">
  <line x1="40" y1="165" x2="370" y2="165" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <line x1="40" y1="20" x2="40" y2="165" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <text x="362" y="180" font-size="11" fill="currentColor">x</text>
  <text x="26" y="30" font-size="11" fill="currentColor">y</text>
  <!-- Regression line -->
  <line x1="55" y1="145" x2="345" y2="38" stroke="#0d6efd" stroke-width="2.5"/>
  <text x="235" y="45" font-size="11" font-weight="bold" fill="#0d6efd">ŷ = a + bx</text>
  <!-- Scatter points + residuals -->
  <line x1="90" y1="115" x2="90" y2="132" stroke="#dc3545" stroke-width="1.3" stroke-dasharray="3,2"/>
  <circle cx="90" cy="115" r="4" fill="#198754"/>
  <line x1="150" y1="128" x2="150" y2="110" stroke="#dc3545" stroke-width="1.3" stroke-dasharray="3,2"/>
  <circle cx="150" cy="128" r="4" fill="#198754"/>
  <line x1="215" y1="70" x2="215" y2="86" stroke="#dc3545" stroke-width="1.3" stroke-dasharray="3,2"/>
  <circle cx="215" cy="70" r="4" fill="#198754"/>
  <line x1="285" y1="78" x2="285" y2="60" stroke="#dc3545" stroke-width="1.3" stroke-dasharray="3,2"/>
  <circle cx="285" cy="78" r="4" fill="#198754"/>
  <text x="222" y="82" font-size="10" fill="#dc3545">residu (e)</text>
</svg>
<figcaption class="small text-muted mt-1">Metode kuadrat terkecil meminimalkan jumlah kuadrat jarak vertikal (residu $e = y - \hat{y}$) antara titik data dan garis regresi.</figcaption>
</figure>
<h2>2. Rumus Koefisien Regresi ($b$ dan $a$)</h2>
<p>Dengan metode kuadrat terkecil (<em>Least Squares</em>), nilai gradien $b$ dan intersep $a$ dihitung sebagai:</p>
<p>$$b = \dfrac{n\sum xy - (\sum x)(\sum y)}{n\sum x^2 - (\sum x)^2} \quad \text{dan} \quad a = \bar{y} - b\bar{x}$$</p>
<ul>
  <li><strong>$b$ (gradien):</strong> Perubahan rata-rata nilai $y$ setiap $x$ bertambah $1$ satuan.</li>
  <li><strong>$a$ (konstanta):</strong> Nilai prediksi $\hat{y}$ saat $x = 0$.</li>
</ul>
HTML;
upsertContent($pdo, 28, 'Statistika & Peluang', 'Bivariat', 2, 'pertemuan-2-garis-regresi-linear-kuadrat-terkecil', 'Pertemuan 2: Garis Regresi Linear & Metode Kuadrat Terkecil', 'Menentukan persamaan garis regresi linear y = a + bx menggunakan metode kuadrat terkecil dan melakukan prediksi.', $biv2Html);

// 3. Bivariat Pertemuan 3: Korelasi Pearson & Determinasi
$biv3Html = <<<'HTML'
<h2>1. Koefisien Korelasi Pearson ($r$)</h2>
<p><strong>Koefisien korelasi Pearson ($r$)</strong> mengukur arah sekaligus kekuatan hubungan linear antara dua variabel kuantitatif $x$ dan $y$. Nilai $r$ selalu berada pada interval $-1 \le r \le 1$:</p>
<p>$$r = \dfrac{n\sum xy - (\sum x)(\sum y)}{\sqrt{\left[n\sum x^2 - (\sum x)^2\right]\left[n\sum y^2 - (\sum y)^2\right]}}$$</p>
<ul>
  <li><strong>$r = +1$:</strong> Korelasi positif sempurna (semua titik tepat pada garis naik).</li>
  <li><strong>$r = -1$:</strong> Korelasi negatif sempurna (semua titik tepat pada garis turun).</li>
  <li><strong>$r = 0$:</strong> Tidak ada korelasi linear antara $x$ dan $y$.</li>
</ul>
<h2>2. Koefisien Determinasi ($r^2$)</h2>
<p>Nilai $r^2$ (sering ditulis dalam persen) menyatakan persentase variasi variabel $y$ yang dapat dijelaskan oleh variasi variabel $x$ melalui model regresi linear. Sisanya ($1 - r^2$) dipengaruhi oleh faktor lain di luar model.</p>
<div class="alert alert-info"><strong>Catatan Penting:</strong> Korelasi yang tinggi tidak otomatis berarti hubungan sebab-akibat (<em>correlation does not imply causation</em>).</div>
HTML;
upsertContent($pdo, 28, 'Statistika & Peluang', 'Bivariat', 3, 'pertemuan-3-korelasi-pearson-dan-koefisien-determinasi', 'Pertemuan 3: Korelasi Pearson (r), Koefisien Determinasi & Interpretasi', 'Mengukur kekuatan hubungan linear dengan korelasi Pearson dan menafsirkan koefisien determinasi r^2.', $biv3Html);

// Visual question for PKG#93 (Diagram Pencar)
$qBiv1 = <<<'HTML'
<p>Perhatikan diagram pencar hubungan antara jam belajar ($X$) dan nilai ujian ($Y$) berikut:</p>
<figure class="my-2 text-center" data-visual="bivariat-q-scatter">
<svg viewBox="0 0 340 165" width="340" height="165" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Diagram Pencar Jam Belajar vs Nilai">
  <line x1="40" y1="135" x2="310" y2="135" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <line x1="40" y1="20" x2="40" y2="135" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <circle cx="65" cy="118" r="4" fill="#0d6efd"/><circle cx="95" cy="104" r="4" fill="#0d6efd"/>
  <circle cx="130" cy="90" r="4" fill="#0d6efd"/><circle cx="165" cy="76" r="4" fill="#0d6efd"/>
  <circle cx="205" cy="58" r="4" fill="#0d6efd"/><circle cx="245" cy="45" r="4" fill="#0d6efd"/>
  <circle cx="280" cy="34" r="4" fill="#0d6efd"/>
  <text x="175" y="154" text-anchor="middle" font-size="11" fill="currentColor">Jam Belajar (X)</text>
  <text x="16" y="80" font-size="11" fill="currentColor" transform="rotate(-90 16 80)">Nilai (Y)</text>
</svg>
</figure>
<p>Pola hubungan yang ditunjukkan oleh diagram pencar tersebut adalah ....</p>
HTML;
addVisualQuestion($pdo, 93, 'bivariat-q-scatter', 'Statistika & Peluang', 'Bivariat', $qBiv1, [
    'Korelasi positif kuat (semakin lama belajar, nilai cenderung semakin tinggi)',
    'Korelasi negatif kuat (semakin lama belajar, nilai cenderung turun)',
    'Tidak berkorelasi sama sekali',
    'Korelasi kuadratik membuka ke bawah',
    'Hubungan konstan tanpa perubahan nilai $Y$'
], 'A', '<p>Titik-titik data membentuk pola naik yang rapat dari kiri bawah ke kanan atas, menunjukkan korelasi linear positif yang kuat.</p>');

// Visual question for PKG#95 (Regresi Linear)
$qBiv2 = <<<'HTML'
<p>Sebuah diagram pencar memiliki garis regresi linear $\hat{y} = 40 + 5x$ seperti pada grafik berikut:</p>
<figure class="my-2 text-center" data-visual="bivariat-q-regresi">
<svg viewBox="0 0 340 165" width="340" height="165" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Grafik Garis Regresi Linear">
  <line x1="40" y1="135" x2="310" y2="135" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <line x1="40" y1="20" x2="40" y2="135" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <line x1="40" y1="110" x2="290" y2="35" stroke="#0d6efd" stroke-width="2.5"/>
  <circle cx="110" cy="89" r="4" fill="#198754"/><circle cx="180" cy="68" r="4" fill="#198754"/>
  <circle cx="240" cy="50" r="4" fill="#198754"/>
  <text x="155" y="45" font-size="11" font-weight="bold" fill="#0d6efd">ŷ = 40 + 5x</text>
</svg>
</figure>
<p>Jika diketahui nilai $x = 8$, maka nilai prediksi $\hat{y}$ adalah ....</p>
HTML;
addVisualQuestion($pdo, 95, 'bivariat-q-regresi', 'Statistika & Peluang', 'Bivariat', $qBiv2, [
    '$45$',
    '$60$',
    '$75$',
    '$80$',
    '$88$'
], 'D', '<p>Substitusikan $x = 8$ ke persamaan regresi:<br>$\hat{y} = 40 + 5(8) = 40 + 40 = 80$.</p>');

echo "TAHAP_4_DONE\n";