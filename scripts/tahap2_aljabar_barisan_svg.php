<?php
require "/www/wwwroot/mathdosman.my.id/config/db.php";
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// 1. Clean raw **...** in questions (7 rows)
$qRows = $pdo->query("SELECT id, pertanyaan, penyelesaian FROM questions WHERE pertanyaan LIKE '%**%' OR penyelesaian LIKE '%**%'")->fetchAll(PDO::FETCH_ASSOC);
$stmtFixQ = $pdo->prepare("UPDATE questions SET pertanyaan = ?, penyelesaian = ? WHERE id = ?");
$cleanedQ = 0;
foreach ($qRows as $qr) {
    $p = preg_replace('/\*\*([^*\n]+?)\*\*/', '<strong>$1</strong>', (string)$qr['pertanyaan']);
    $s = preg_replace('/\*\*([^*\n]+?)\*\*/', '<strong>$1</strong>', (string)$qr['penyelesaian']);
    if ($p !== $qr['pertanyaan'] || $s !== $qr['penyelesaian']) {
        $stmtFixQ->execute([$p, $s, $qr['id']]);
        $cleanedQ++;
    }
}
echo "Cleaned markdown in {$cleanedQ} questions.\n";

// Helper to inject figure into content_html idempotently
function injectVisual(PDO $pdo, int $contentId, string $tag, string $figureHtml): void {
    $stmt = $pdo->prepare("SELECT content_html FROM contents WHERE id = ?");
    $stmt->execute([$contentId]);
    $html = (string)$stmt->fetchColumn();
    if (!$html) {
        echo "Content #$contentId not found.\n";
        return;
    }
    if (strpos($html, "data-visual=\"$tag\"") !== false) {
        echo "Skip content #$contentId (already has $tag)\n";
        return;
    }
    // Insert after first </p> or </h2> or prepend
    if (preg_match('/<\/(h2|h3|p)>/', $html, $m, PREG_OFFSET_CAPTURE)) {
        $pos = $m[0][1] + strlen($m[0][0]);
        $newHtml = substr($html, 0, $pos) . "\n" . $figureHtml . "\n" . substr($html, $pos);
    } else {
        $newHtml = $figureHtml . "\n" . $html;
    }
    $pdo->prepare("UPDATE contents SET content_html = ? WHERE id = ?")->execute([$newHtml, $contentId]);
    echo "Injected data-visual=\"$tag\" into content_id=$contentId\n";
}

// Helper to add a visual question to a package idempotently
function addVisualQuestion(PDO $pdo, int $pkgId, string $tag, string $materi, string $submateri, string $pertanyaan, array $pilihan, string $jawaban, string $penyelesaian): void {
    $chk = $pdo->prepare("SELECT q.id FROM questions q JOIN package_questions pq ON pq.question_id = q.id WHERE pq.package_id = ? AND q.pertanyaan LIKE ?");
    $chk->execute([$pkgId, "%data-visual=\"$tag\"%"]);
    if ($chk->fetchColumn()) {
        echo "Skip PKG#$pkgId (already has $tag)\n";
        return;
    }
    $stmt = $pdo->prepare("INSERT INTO questions (subject_id, pertanyaan, tipe_soal, pilihan_1, pilihan_2, pilihan_3, pilihan_4, pilihan_5, jawaban_benar, penyelesaian, status_soal, materi, submateri) VALUES (1, ?, 'pg', ?, ?, ?, ?, ?, ?, ?, 'published', ?, ?)");
    $stmt->execute([$pertanyaan, $pilihan[0], $pilihan[1], $pilihan[2], $pilihan[3], $pilihan[4], $jawaban, $penyelesaian, $materi, $submateri]);
    $qid = (int)$pdo->lastInsertId();
    $maxOrd = (int)$pdo->query("SELECT COALESCE(MAX(question_number), 0) FROM package_questions WHERE package_id = $pkgId")->fetchColumn();
    $pdo->prepare("INSERT INTO package_questions (package_id, question_id, question_number) VALUES (?, ?, ?)")->execute([$pkgId, $qid, $maxOrd + 1]);
    echo "Added visual Q=$qid to PKG=$pkgId ($tag)\n";
}

// SVG 1: Eksponen Pertumbuhan & Peluruhan (content_id=126)
$svgExpGrowth = <<<'HTML'
<figure class="my-3 text-center" data-visual="exp-growth-decay">
<svg viewBox="0 0 420 230" width="420" height="230" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Grafik Fungsi Eksponen Pertumbuhan dan Peluruhan">
  <line x1="40" y1="185" x2="395" y2="185" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <line x1="210" y1="20" x2="210" y2="210" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <text x="385" y="200" font-size="12" fill="currentColor">x</text>
  <text x="216" y="30" font-size="12" fill="currentColor">y</text>
  <line x1="40" y1="185" x2="395" y2="185" stroke="#dc3545" stroke-width="1.5" stroke-dasharray="5,4"/>
  <text x="45" y="178" font-size="10" fill="#dc3545">Asimtot datar y = 0</text>
  <!-- y = 2^x (growth) -->
  <path d="M 90 181 Q 150 175 210 145 T 330 25" fill="none" stroke="#0d6efd" stroke-width="2.5"/>
  <text x="305" y="42" font-size="12" font-weight="bold" fill="#0d6efd">f(x) = 2ˣ (Naik)</text>
  <!-- y = (1/2)^x (decay) -->
  <path d="M 90 25 Q 150 95 210 145 T 330 181" fill="none" stroke="#198754" stroke-width="2.5"/>
  <text x="45" y="42" font-size="12" font-weight="bold" fill="#198754">g(x) = (1/2)ˣ (Turun)</text>
  <!-- (0,1) -->
  <circle cx="210" cy="145" r="4.5" fill="#fd7e14"/>
  <text x="218" y="143" font-size="11" font-weight="bold" fill="#fd7e14">(0, 1)</text>
</svg>
<figcaption class="small text-muted mt-1">Kurva pertumbuhan ($a &gt; 1$) dan peluruhan ($0 &lt; a &lt; 1$) selalu melalui $(0, 1)$ dengan asimtot $y = 0$.</figcaption>
</figure>
HTML;
injectVisual($pdo, 126, 'exp-growth-decay', $svgExpGrowth);

// SVG 2: Eksponen Perpotongan Persamaan (content_id=124)
$svgExpIntersect = <<<'HTML'
<figure class="my-3 text-center" data-visual="exp-intersect">
<svg viewBox="0 0 400 210" width="400" height="210" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Ilustrasi Solusi Persamaan Eksponen">
  <line x1="40" y1="175" x2="375" y2="175" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <line x1="120" y1="15" x2="120" y2="195" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <text x="368" y="190" font-size="12" fill="currentColor">x</text>
  <text x="126" y="25" font-size="12" fill="currentColor">y</text>
  <path d="M 55 170 Q 120 162 175 130 T 300 22" fill="none" stroke="#0d6efd" stroke-width="2.5"/>
  <line x1="45" y1="65" x2="360" y2="65" stroke="#6f42c1" stroke-width="2" stroke-dasharray="6,4"/>
  <text x="50" y="58" font-size="11" fill="#6f42c1" font-weight="bold">y = 8</text>
  <line x1="258" y1="65" x2="258" y2="175" stroke="#dc3545" stroke-width="1.5" stroke-dasharray="4,3"/>
  <circle cx="258" cy="65" r="4.5" fill="#dc3545"/>
  <text x="266" y="60" font-size="11" font-weight="bold" fill="#dc3545">(3, 8)</text>
  <text x="248" y="190" font-size="11" font-weight="bold" fill="#dc3545">x = 3</text>
  <text x="292" y="38" font-size="11" font-weight="bold" fill="#0d6efd">y = 2ˣ</text>
</svg>
<figcaption class="small text-muted mt-1">Solusi persamaan $2^x = 8$ adalah absis titik potong kurva $y = 2^x$ dan garis $y = 8$, yaitu $x = 3$.</figcaption>
</figure>
HTML;
injectVisual($pdo, 124, 'exp-intersect', $svgExpIntersect);

// Question for PKG#14 (Eksponen Pertemuan 6)
$qExpSvg = <<<'HTML'
<p>Perhatikan grafik fungsi eksponen $f(x) = k \cdot a^x$ di bawah ini:</p>
<figure class="my-2 text-center" data-visual="exp-q-graph">
<svg viewBox="0 0 380 210" width="380" height="210" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Grafik Fungsi Eksponen">
  <line x1="35" y1="175" x2="355" y2="175" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <line x1="120" y1="15" x2="120" y2="195" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <text x="348" y="190" font-size="12" fill="currentColor">x</text>
  <text x="126" y="25" font-size="12" fill="currentColor">y</text>
  <path d="M 55 172 Q 120 165 170 135 T 285 28" fill="none" stroke="#0d6efd" stroke-width="2.5"/>
  <circle cx="120" cy="158" r="4" fill="#dc3545"/>
  <text x="128" y="156" font-size="11" font-weight="bold" fill="#dc3545">(0, 2)</text>
  <line x1="245" y1="55" x2="245" y2="175" stroke="currentColor" stroke-width="1" stroke-dasharray="4,3" opacity="0.5"/>
  <line x1="120" y1="55" x2="245" y2="55" stroke="currentColor" stroke-width="1" stroke-dasharray="4,3" opacity="0.5"/>
  <circle cx="245" cy="55" r="4" fill="#dc3545"/>
  <text x="252" y="55" font-size="11" font-weight="bold" fill="#dc3545">(2, 18)</text>
  <text x="241" y="190" font-size="11" fill="currentColor">2</text>
  <text x="95" y="59" font-size="11" fill="currentColor">18</text>
</svg>
</figure>
<p>Persamaan fungsi eksponen yang sesuai dengan grafik tersebut adalah ....</p>
HTML;
addVisualQuestion($pdo, 14, 'exp-q-graph', 'Aljabar & Fungsi', 'Eksponen', $qExpSvg, [
    '$f(x) = 2 \cdot 3^x$',
    '$f(x) = 3 \cdot 2^x$',
    '$f(x) = 2 \cdot 9^x$',
    '$f(x) = 3^x + 1$',
    '$f(x) = 2^{x+1}$'
], 'A', '<p>Grafik melalui $(0, 2) \implies f(0) = k \cdot a^0 = k = 2$.<br>Melalui $(2, 18) \implies 2 \cdot a^2 = 18 \implies a^2 = 9 \implies a = 3$ (karena basis $a &gt; 0$).<br>Jadi, $f(x) = 2 \cdot 3^x$.</p>');

// SVG 3: Logaritma Invers Eksponen (content_id=130)
$svgLogInverse = <<<'HTML'
<figure class="my-3 text-center" data-visual="log-inverse">
<svg viewBox="0 0 380 240" width="380" height="240" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Grafik Fungsi Logaritma sebagai Invers Eksponen">
  <line x1="30" y1="160" x2="350" y2="160" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <line x1="120" y1="20" x2="120" y2="225" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <text x="342" y="175" font-size="12" fill="currentColor">x</text>
  <text x="126" y="30" font-size="12" fill="currentColor">y</text>
  <!-- y = x mirror line -->
  <line x1="65" y1="215" x2="265" y2="15" stroke="currentColor" stroke-width="1.3" stroke-dasharray="5,4" opacity="0.5"/>
  <text x="255" y="30" font-size="11" fill="currentColor" opacity="0.8">y = x</text>
  <!-- y = 2^x -->
  <path d="M 45 156 Q 110 150 155 125 T 230 22" fill="none" stroke="#0d6efd" stroke-width="2.2"/>
  <text x="165" y="35" font-size="11" font-weight="bold" fill="#0d6efd">y = 2ˣ</text>
  <!-- y = 2log x -->
  <path d="M 124 220 Q 130 175 155 160 T 320 95" fill="none" stroke="#198754" stroke-width="2.5"/>
  <text x="260" y="95" font-size="11" font-weight="bold" fill="#198754">y = ²log x</text>
  <circle cx="120" cy="125" r="4" fill="#0d6efd"/>
  <text x="80" y="124" font-size="10" fill="#0d6efd">(0, 1)</text>
  <circle cx="155" cy="160" r="4" fill="#198754"/>
  <text x="158" y="174" font-size="10" fill="#198754">(1, 0)</text>
  <text x="126" y="218" font-size="10" fill="#dc3545">Asimtot x = 0</text>
</svg>
<figcaption class="small text-muted mt-1">Grafik $y = {}^2\log x$ merupakan pencerminan grafik $y = 2^x$ terhadap garis $y = x$, dengan asimtot tegak $x = 0$ dan melalui $(1, 0)$.</figcaption>
</figure>
HTML;
injectVisual($pdo, 130, 'log-inverse', $svgLogInverse);

// SVG 4: Logaritma Konsep & Syarat (content_id=25)
$svgLogDomain = <<<'HTML'
<figure class="my-3 text-center" data-visual="log-domain">
<svg viewBox="0 0 420 130" width="420" height="130" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Diagram Konsep Basis dan Numerus Logaritma">
  <rect x="15" y="22" width="160" height="82" rx="10" fill="none" stroke="#0d6efd" stroke-width="2"/>
  <text x="95" y="48" text-anchor="middle" font-size="13" font-weight="bold" fill="#0d6efd">Bentuk Eksponen</text>
  <text x="95" y="76" text-anchor="middle" font-size="18" font-weight="bold" fill="currentColor">aᶜ = b</text>
  <line x1="185" y1="63" x2="235" y2="63" stroke="#fd7e14" stroke-width="2.5"/>
  <polygon points="235,58 245,63 235,68" fill="#fd7e14"/>
  <polygon points="185,58 175,63 185,68" fill="#fd7e14"/>
  <rect x="245" y="22" width="160" height="82" rx="10" fill="none" stroke="#198754" stroke-width="2"/>
  <text x="325" y="48" text-anchor="middle" font-size="13" font-weight="bold" fill="#198754">Bentuk Logaritma</text>
  <text x="325" y="76" text-anchor="middle" font-size="18" font-weight="bold" fill="currentColor">ᵃlog b = c</text>
  <text x="210" y="120" text-anchor="middle" font-size="11" fill="#dc3545" font-weight="bold">Syarat Mutlak: Basis a &gt; 0, a ≠ 1 dan Numerus b &gt; 0</text>
</svg>
</figure>
HTML;
injectVisual($pdo, 25, 'log-domain', $svgLogDomain);

// Question for PKG#139 (Logaritma Pertemuan 6)
$qLogSvg = <<<'HTML'
<p>Perhatikan grafik fungsi logaritma $f(x) = {}^a\log(x - b)$ dengan asimtot tegak $x = 1$ berikut:</p>
<figure class="my-2 text-center" data-visual="log-q-graph">
<svg viewBox="0 0 380 200" width="380" height="200" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Grafik Fungsi Logaritma">
  <line x1="30" y1="145" x2="355" y2="145" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <line x1="70" y1="15" x2="70" y2="185" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <line x1="115" y1="15" x2="115" y2="185" stroke="#dc3545" stroke-width="1.5" stroke-dasharray="5,4"/>
  <text x="120" y="28" font-size="10" fill="#dc3545" font-weight="bold">x = 1</text>
  <path d="M 122 180 Q 130 150 160 145 T 315 65" fill="none" stroke="#198754" stroke-width="2.5"/>
  <circle cx="160" cy="145" r="4" fill="#0d6efd"/>
  <text x="155" y="162" font-size="11" font-weight="bold" fill="#0d6efd">(2, 0)</text>
  <line x1="295" y1="76" x2="295" y2="145" stroke="currentColor" stroke-width="1" stroke-dasharray="4,3" opacity="0.5"/>
  <line x1="70" y1="76" x2="295" y2="76" stroke="currentColor" stroke-width="1" stroke-dasharray="4,3" opacity="0.5"/>
  <circle cx="295" cy="76" r="4" fill="#0d6efd"/>
  <text x="298" y="70" font-size="11" font-weight="bold" fill="#0d6efd">(5, 2)</text>
  <text x="52" y="80" font-size="11" fill="currentColor">2</text>
  <text x="291" y="160" font-size="11" fill="currentColor">5</text>
</svg>
</figure>
<p>Persamaan fungsi logaritma pada grafik tersebut adalah ....</p>
HTML;
addVisualQuestion($pdo, 139, 'log-q-graph', 'Aljabar & Fungsi', 'Logaritma', $qLogSvg, [
    '$f(x) = {}^2\log(x - 1)$',
    '$f(x) = {}^2\log(x + 1)$',
    '$f(x) = {}^4\log(x - 1)$',
    '$f(x) = {}^2\log(x - 2)$',
    '$f(x) = {}^3\log(x - 1)$'
], 'A', '<p>Asimtot tegak $x = 1 \implies x - b = 0 \implies b = 1$, sehingga $f(x) = {}^a\log(x - 1)$.<br>Grafik melalui $(5, 2) \implies {}^a\log(5 - 1) = 2 \implies a^2 = 4 \implies a = 2$.<br>Jadi, $f(x) = {}^2\log(x - 1)$.</p>');

// SVG 5: Barisan Aritmetika Tangga (content_id=2)
$svgBarisan = <<<'HTML'
<figure class="my-3 text-center" data-visual="barisan-aritmetika">
<svg viewBox="0 0 400 190" width="400" height="190" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Diagram Tangga Barisan Aritmetika">
  <line x1="35" y1="155" x2="370" y2="155" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <rect x="65" y="125" width="45" height="30" rx="4" fill="#0d6efd" opacity="0.8"/>
  <rect x="145" y="100" width="45" height="55" rx="4" fill="#0d6efd" opacity="0.8"/>
  <rect x="225" y="75" width="45" height="80" rx="4" fill="#0d6efd" opacity="0.8"/>
  <rect x="305" y="50" width="45" height="105" rx="4" fill="#0d6efd" opacity="0.8"/>
  <text x="87" y="172" text-anchor="middle" font-size="11" fill="currentColor">U₁ = 2</text>
  <text x="167" y="172" text-anchor="middle" font-size="11" fill="currentColor">U₂ = 5</text>
  <text x="247" y="172" text-anchor="middle" font-size="11" fill="currentColor">U₃ = 8</text>
  <text x="327" y="172" text-anchor="middle" font-size="11" fill="currentColor">U₄ = 11</text>
  <path d="M 112 115 Q 128 98 143 98" fill="none" stroke="#fd7e14" stroke-width="2"/>
  <text x="125" y="95" font-size="11" font-weight="bold" fill="#fd7e14">+3</text>
  <path d="M 192 90 Q 208 73 223 73" fill="none" stroke="#fd7e14" stroke-width="2"/>
  <text x="205" y="70" font-size="11" font-weight="bold" fill="#fd7e14">+3</text>
  <path d="M 272 65 Q 288 48 303 48" fill="none" stroke="#fd7e14" stroke-width="2"/>
  <text x="285" y="45" font-size="11" font-weight="bold" fill="#fd7e14">+3</text>
</svg>
<figcaption class="small text-muted mt-1">Setiap langkah pada barisan aritmetika selalu bertambah sebesar beda tetap $b = +3$.</figcaption>
</figure>
HTML;
injectVisual($pdo, 2, 'barisan-aritmetika', $svgBarisan);

// Question for PKG#3 (Barisan Aritmetika)
$qBarisanSvg = <<<'HTML'
<p>Perhatikan diagram batang pola barisan aritmetika berikut:</p>
<figure class="my-2 text-center" data-visual="barisan-q-graph">
<svg viewBox="0 0 380 180" width="380" height="180" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Diagram Batang Barisan Aritmetika">
  <line x1="30" y1="150" x2="355" y2="150" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <rect x="55" y="122" width="42" height="28" rx="4" fill="#198754" opacity="0.85"/>
  <rect x="130" y="100" width="42" height="50" rx="4" fill="#198754" opacity="0.85"/>
  <rect x="205" y="78" width="42" height="72" rx="4" fill="#198754" opacity="0.85"/>
  <rect x="280" y="56" width="42" height="94" rx="4" fill="#198754" opacity="0.85"/>
  <text x="76" y="116" text-anchor="middle" font-size="11" font-weight="bold" fill="currentColor">4</text>
  <text x="151" y="94" text-anchor="middle" font-size="11" font-weight="bold" fill="currentColor">7</text>
  <text x="226" y="72" text-anchor="middle" font-size="11" font-weight="bold" fill="currentColor">10</text>
  <text x="301" y="50" text-anchor="middle" font-size="11" font-weight="bold" fill="currentColor">13</text>
  <text x="76" y="167" text-anchor="middle" font-size="11" fill="currentColor">U₁</text>
  <text x="151" y="167" text-anchor="middle" font-size="11" fill="currentColor">U₂</text>
  <text x="226" y="167" text-anchor="middle" font-size="11" fill="currentColor">U₃</text>
  <text x="301" y="167" text-anchor="middle" font-size="11" fill="currentColor">U₄</text>
</svg>
</figure>
<p>Nilai suku ke-$10$ ($U_{10}$) pada pola tersebut adalah ....</p>
HTML;
addVisualQuestion($pdo, 3, 'barisan-q-graph', 'Barisan & Deret', 'Barisan dan Deret', $qBarisanSvg, [
    '$28$',
    '$31$',
    '$34$',
    '$37$',
    '$40$'
], 'B', '<p>Dari diagram diperoleh suku pertama $a = 4$ dan beda $b = 7 - 4 = 3$.<br>$U_{10} = a + 9b = 4 + 9(3) = 4 + 27 = 31$.</p>');

// SVG 6: Deret Geometri Tak Hingga (content_id=6)
$svgTakHingga = <<<'HTML'
<figure class="my-3 text-center" data-visual="deret-tak-hingga">
<svg viewBox="0 0 410 175" width="410" height="175" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Ilustrasi Konvergensi Deret Geometri Tak Hingga">
  <line x1="25" y1="145" x2="390" y2="145" stroke="currentColor" stroke-width="1.8"/>
  <!-- Bounce arcs -->
  <path d="M 55 30 Q 75 30 95 145" fill="none" stroke="#0d6efd" stroke-width="2.2"/>
  <path d="M 95 145 Q 130 60 165 145" fill="none" stroke="#0d6efd" stroke-width="2.2"/>
  <path d="M 165 145 Q 192 92 220 145" fill="none" stroke="#0d6efd" stroke-width="2.2"/>
  <path d="M 220 145 Q 240 112 260 145" fill="none" stroke="#0d6efd" stroke-width="2.2"/>
  <path d="M 260 145 Q 275 126 290 145" fill="none" stroke="#0d6efd" stroke-width="2.2"/>
  <circle cx="55" cy="30" r="6" fill="#fd7e14"/>
  <line x1="55" y1="30" x2="55" y2="145" stroke="#dc3545" stroke-width="1.5" stroke-dasharray="4,3"/>
  <text x="40" y="90" font-size="11" font-weight="bold" fill="#dc3545">h₀</text>
  <text x="130" y="90" font-size="11" font-weight="bold" fill="#0d6efd">h₁ = r·h₀</text>
  <text x="200" y="108" font-size="10" font-weight="bold" fill="#0d6efd">h₂ = r²·h₀</text>
  <text x="320" y="138" font-size="11" fill="currentColor">... → 0</text>
</svg>
<figcaption class="small text-muted mt-1">Lintasan pantulan bola membentuk deret geometri tak hingga konvergen ($|r| &lt; 1$) dengan $S_\infty = \dfrac{a}{1-r}$.</figcaption>
</figure>
HTML;
injectVisual($pdo, 6, 'deret-tak-hingga', $svgTakHingga);

// Question for PKG#7 (Deret Geometri Tak Hingga)
$qTakHinggaSvg = <<<'HTML'
<p>Sebuah bola dijatuhkan dari ketinggian $6\text{ m}$ dan memantul kembali $\frac{2}{3}$ kali ketinggian sebelumnya seperti ilustrasi berikut:</p>
<figure class="my-2 text-center" data-visual="tak-hingga-q-graph">
<svg viewBox="0 0 380 155" width="380" height="155" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Ilustrasi Lintasan Bola Memantul">
  <line x1="25" y1="135" x2="355" y2="135" stroke="currentColor" stroke-width="1.8"/>
  <path d="M 55 25 Q 75 25 95 135" fill="none" stroke="#0d6efd" stroke-width="2.2"/>
  <path d="M 95 135 Q 130 58 165 135" fill="none" stroke="#0d6efd" stroke-width="2.2"/>
  <path d="M 165 135 Q 190 85 215 135" fill="none" stroke="#0d6efd" stroke-width="2.2"/>
  <path d="M 215 135 Q 233 105 250 135" fill="none" stroke="#0d6efd" stroke-width="2.2"/>
  <circle cx="55" cy="25" r="5.5" fill="#dc3545"/>
  <line x1="55" y1="25" x2="55" y2="135" stroke="#dc3545" stroke-width="1.5" stroke-dasharray="4,3"/>
  <text x="62" y="82" font-size="11" font-weight="bold" fill="#dc3545">6 m</text>
  <text x="130" y="88" font-size="11" font-weight="bold" fill="#0d6efd">4 m</text>
</svg>
</figure>
<p>Total panjang lintasan bola sampai berhenti adalah ....</p>
HTML;
addVisualQuestion($pdo, 7, 'tak-hingga-q-graph', 'Barisan & Deret', 'Barisan dan Deret', $qTakHinggaSvg, [
    '$18\text{ m}$',
    '$24\text{ m}$',
    '$30\text{ m}$',
    '$36\text{ m}$',
    '$42\text{ m}$'
], 'C', '<p>Dengan rumus cepat lintasan bola ($h_0 = 6, r = \frac{2}{3}$):<br>$S_{\text{total}} = h_0 \cdot \dfrac{q+p}{q-p} = 6 \cdot \dfrac{3+2}{3-2} = 6 \cdot 5 = 30\text{ m}$.</p>');

echo "TAHAP_2_DONE\n";