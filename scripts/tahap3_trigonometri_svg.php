<?php
require "/www/wwwroot/mathdosman.my.id/config/db.php";
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

function injectVisual(PDO $pdo, int $contentId, string $tag, string $figureHtml): void {
    $stmt = $pdo->prepare("SELECT content_html FROM contents WHERE id = ?");
    $stmt->execute([$contentId]);
    $html = (string)$stmt->fetchColumn();
    if (!$html) { echo "Content #$contentId not found.\n"; return; }
    if (strpos($html, "data-visual=\"$tag\"") !== false) { echo "Skip content #$contentId\n"; return; }
    if (preg_match('/<\/(h2|h3|p)>/', $html, $m, PREG_OFFSET_CAPTURE)) {
        $pos = $m[0][1] + strlen($m[0][0]);
        $newHtml = substr($html, 0, $pos) . "\n" . $figureHtml . "\n" . substr($html, $pos);
    } else {
        $newHtml = $figureHtml . "\n" . $html;
    }
    $pdo->prepare("UPDATE contents SET content_html = ? WHERE id = ?")->execute([$newHtml, $contentId]);
    echo "Injected data-visual=\"$tag\" into content_id=$contentId\n";
}

function addVisualQuestion(PDO $pdo, int $pkgId, string $tag, string $materi, string $submateri, string $pertanyaan, array $pilihan, string $jawaban, string $penyelesaian): void {
    $chk = $pdo->prepare("SELECT q.id FROM questions q JOIN package_questions pq ON pq.question_id = q.id WHERE pq.package_id = ? AND q.pertanyaan LIKE ?");
    $chk->execute([$pkgId, "%data-visual=\"$tag\"%"]);
    if ($chk->fetchColumn()) { echo "Skip PKG#$pkgId\n"; return; }
    $stmt = $pdo->prepare("INSERT INTO questions (subject_id, pertanyaan, tipe_soal, pilihan_1, pilihan_2, pilihan_3, pilihan_4, pilihan_5, jawaban_benar, penyelesaian, status_soal, materi, submateri) VALUES (1, ?, 'pg', ?, ?, ?, ?, ?, ?, ?, 'published', ?, ?)");
    $stmt->execute([$pertanyaan, $pilihan[0], $pilihan[1], $pilihan[2], $pilihan[3], $pilihan[4], $jawaban, $penyelesaian, $materi, $submateri]);
    $qid = (int)$pdo->lastInsertId();
    $maxOrd = (int)$pdo->query("SELECT COALESCE(MAX(question_number), 0) FROM package_questions WHERE package_id = $pkgId")->fetchColumn();
    $pdo->prepare("INSERT INTO package_questions (package_id, question_id, question_number) VALUES (?, ?, ?)")->execute([$pkgId, $qid, $maxOrd + 1]);
    echo "Added visual Q=$qid to PKG=$pkgId ($tag)\n";
}

// 1. Limit Trigonometri: sin(x)/x (content_id=109)
$svgSinc = <<<'HTML'
<figure class="my-3 text-center" data-visual="limtrig-sinc">
<svg viewBox="0 0 420 200" width="420" height="200" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Grafik Limit sin(x)/x mendekati 0">
  <line x1="25" y1="150" x2="395" y2="150" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <line x1="210" y1="20" x2="210" y2="180" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <text x="385" y="166" font-size="11" fill="currentColor">x</text>
  <text x="216" y="30" font-size="11" fill="currentColor">y</text>
  <!-- sinc curve -->
  <path d="M 35 162 Q 70 175 110 150 Q 160 55 210 55 Q 260 55 310 150 Q 350 175 385 162" fill="none" stroke="#0d6efd" stroke-width="2.5"/>
  <circle cx="210" cy="55" r="5" fill="#fff" stroke="#dc3545" stroke-width="2.5"/>
  <text x="220" y="50" font-size="11" font-weight="bold" fill="#dc3545">(0, 1)</text>
  <text x="103" y="167" font-size="10" fill="currentColor">-π</text>
  <text x="307" y="167" font-size="10" fill="currentColor">π</text>
  <text x="265" y="42" font-size="11" font-weight="bold" fill="#0d6efd">y = sin(x)/x</text>
</svg>
<figcaption class="small text-muted mt-1">Saat $x \to 0$ dari kiri maupun kanan, nilai $\dfrac{\sin x}{x}$ mendekati $1$.</figcaption>
</figure>
HTML;
injectVisual($pdo, 109, 'limtrig-sinc', $svgSinc);

// 2. Limit Trigonometri: Squeeze Theorem (content_id=112)
$svgSqueeze = <<<'HTML'
<figure class="my-3 text-center" data-visual="limtrig-squeeze">
<svg viewBox="0 0 420 200" width="420" height="200" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Grafik Teorema Apit di Tak Hingga">
  <line x1="35" y1="105" x2="395" y2="105" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <line x1="45" y1="15" x2="45" y2="185" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <!-- upper 1/x -->
  <path d="M 65 25 Q 140 72 385 95" fill="none" stroke="#dc3545" stroke-width="1.8" stroke-dasharray="5,4"/>
  <text x="295" y="80" font-size="11" font-weight="bold" fill="#dc3545">y = 1/x</text>
  <!-- lower -1/x -->
  <path d="M 65 185 Q 140 138 385 115" fill="none" stroke="#dc3545" stroke-width="1.8" stroke-dasharray="5,4"/>
  <text x="295" y="140" font-size="11" font-weight="bold" fill="#dc3545">y = -1/x</text>
  <!-- oscillating sin(x)/x -->
  <path d="M 65 40 Q 95 160 125 65 Q 155 140 185 80 Q 215 128 245 89 Q 275 120 305 95 Q 335 113 385 104" fill="none" stroke="#0d6efd" stroke-width="2.3"/>
  <text x="150" y="38" font-size="11" font-weight="bold" fill="#0d6efd">y = sin(x)/x → 0</text>
</svg>
<figcaption class="small text-muted mt-1">Karena $-\dfrac{1}{x} \le \dfrac{\sin x}{x} \le \dfrac{1}{x}$ dan $\lim_{x \to \infty} \pm \dfrac{1}{x} = 0$, maka $\lim_{x \to \infty} \dfrac{\sin x}{x} = 0$.</figcaption>
</figure>
HTML;
injectVisual($pdo, 112, 'limtrig-squeeze', $svgSqueeze);

// Question for PKG#121 (Limit Trigonometri P1)
$qLimTrig = <<<'HTML'
<p>Perhatikan grafik fungsi $f(x) = \dfrac{\sin 2x}{x}$ di sekitar $x = 0$ berikut:</p>
<figure class="my-2 text-center" data-visual="limtrig-q-graph">
<svg viewBox="0 0 380 185" width="380" height="185" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Grafik Limit sin(2x)/x">
  <line x1="25" y1="145" x2="355" y2="145" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <line x1="190" y1="15" x2="190" y2="170" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <path d="M 40 156 Q 75 166 110 145 Q 150 40 190 40 Q 230 40 270 145 Q 305 166 340 156" fill="none" stroke="#0d6efd" stroke-width="2.5"/>
  <circle cx="190" cy="40" r="5" fill="#fff" stroke="#dc3545" stroke-width="2.5"/>
  <text x="199" y="37" font-size="11" font-weight="bold" fill="#dc3545">(0, L)</text>
  <text x="100" y="162" font-size="10" fill="currentColor">-π/2</text>
  <text x="262" y="162" font-size="10" fill="currentColor">π/2</text>
</svg>
</figure>
<p>Berdasarkan grafik dan teorema limit trigonometri, nilai $L = \lim_{x \to 0} \dfrac{\sin 2x}{x}$ adalah ....</p>
HTML;
addVisualQuestion($pdo, 121, 'limtrig-q-graph', 'Kalkulus', 'Limit Trigonometri', $qLimTrig, [
    '$0$',
    '$\frac{1}{2}$',
    '$1$',
    '$2$',
    '$4$'
], 'D', '<p>Berdasarkan teorema dasar limit trigonometri: $\lim_{x \to 0} \dfrac{\sin ax}{bx} = \dfrac{a}{b}$.<br>Maka $\lim_{x \to 0} \dfrac{\sin 2x}{x} = \dfrac{2}{1} = 2$.</p>');

// 3. Turunan Trigonometri: sin(x) & cos(x) (content_id=139)
$svgSinCos = <<<'HTML'
<figure class="my-3 text-center" data-visual="turtrig-sincos">
<svg viewBox="0 0 420 200" width="420" height="200" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Grafik sin(x) dan turunannya cos(x)">
  <line x1="30" y1="105" x2="395" y2="105" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <line x1="50" y1="20" x2="50" y2="185" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <!-- sin(x) from 0 to 2pi (x: 50 to 370, amp 65) -->
  <path d="M 50 105 C 95 40, 115 40, 130 40 C 145 40, 165 40, 210 105 C 255 170, 275 170, 290 170 C 305 170, 325 170, 370 105" fill="none" stroke="#0d6efd" stroke-width="2.5"/>
  <text x="112" y="28" font-size="11" font-weight="bold" fill="#0d6efd">f(x) = sin x</text>
  <!-- cos(x) -->
  <path d="M 50 40 C 95 40, 115 105, 130 105 C 145 105, 165 170, 210 170 C 255 170, 275 105, 290 105 C 305 105, 325 40, 370 40" fill="none" stroke="#198754" stroke-width="2.2" stroke-dasharray="6,4"/>
  <text x="290" y="34" font-size="11" font-weight="bold" fill="#198754">f'(x) = cos x</text>
  <line x1="130" y1="40" x2="130" y2="105" stroke="#dc3545" stroke-width="1.2" stroke-dasharray="3,3"/>
  <circle cx="130" cy="40" r="4" fill="#dc3545"/>
  <circle cx="130" cy="105" r="4" fill="#dc3545"/>
  <text x="122" y="122" font-size="10" fill="currentColor">π/2</text>
  <text x="206" y="122" font-size="10" fill="currentColor">π</text>
  <text x="362" y="122" font-size="10" fill="currentColor">2π</text>
</svg>
<figcaption class="small text-muted mt-1">Saat $f(x) = \sin x$ mencapai puncak di $x = \frac{\pi}{2}$, nilai turunannya $f'\left(\frac{\pi}{2}\right) = \cos\left(\frac{\pi}{2}\right) = 0$.</figcaption>
</figure>
HTML;
injectVisual($pdo, 139, 'turtrig-sincos', $svgSinCos);

// Question for PKG#145 (Turunan Trigonometri P1)
$qTurTrig1 = <<<'HTML'
<p>Perhatikan grafik fungsi $y = \sin x$ dan garis singgungnya di titik $P\left(\frac{\pi}{3}, \frac{\sqrt{3}}{2}\right)$:</p>
<figure class="my-2 text-center" data-visual="turtrig-q1-graph">
<svg viewBox="0 0 380 180" width="380" height="180" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Garis Singgung Kurva sin x">
  <line x1="25" y1="125" x2="355" y2="125" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <line x1="50" y1="15" x2="50" y2="165" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <path d="M 50 125 C 100 45, 130 45, 155 45 C 180 45, 210 45, 260 125 C 295 160, 320 160, 345 145" fill="none" stroke="#0d6efd" stroke-width="2.5"/>
  <!-- tangent at pi/3 (x≈120, y≈56) -->
  <line x1="65" y1="88" x2="185" y2="20" stroke="#dc3545" stroke-width="2"/>
  <circle cx="120" cy="56" r="4.5" fill="#dc3545"/>
  <text x="128" y="66" font-size="11" font-weight="bold" fill="#dc3545">P(π/3, √3/2)</text>
</svg>
</figure>
<p>Gradien garis singgung kurva di titik $P$ adalah ....</p>
HTML;
addVisualQuestion($pdo, 145, 'turtrig-q1-graph', 'Kalkulus', 'Turunan Trigonometri', $qTurTrig1, [
    '$0$',
    '$\frac{1}{2}$',
    '$\frac{1}{2}\sqrt{2}$',
    '$\frac{1}{2}\sqrt{3}$',
    '$1$'
], 'B', '<p>Gradien garis singgung kurva $y = \sin x$ adalah $m = y\' = \cos x$.<br>Pada $x = \frac{\pi}{3}$ ($60^\circ$), $m = \cos\left(\frac{\pi}{3}\right) = \frac{1}{2}$.</p>');

// 4. Turunan Trigonometri: Aplikasi Garis Singgung & Stasioner (content_id=141)
$svgTurTrigTang = <<<'HTML'
<figure class="my-3 text-center" data-visual="turtrig-tangent">
<svg viewBox="0 0 400 190" width="400" height="190" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Titik Stasioner Kurva Kosinus">
  <line x1="30" y1="100" x2="375" y2="100" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <line x1="60" y1="20" x2="60" y2="175" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <!-- cos(x) from 0 to 2pi -->
  <path d="M 60 40 C 100 40, 120 100, 135 100 C 150 100, 170 160, 210 160 C 250 160, 270 100, 285 100 C 300 100, 320 40, 360 40" fill="none" stroke="#0d6efd" stroke-width="2.5"/>
  <!-- horizontal tangents at x=0 and x=pi -->
  <line x1="35" y1="40" x2="100" y2="40" stroke="#198754" stroke-width="2"/>
  <circle cx="60" cy="40" r="4.5" fill="#198754"/>
  <text x="68" y="32" font-size="10" font-weight="bold" fill="#198754">Maks lokal (m=0)</text>
  <line x1="165" y1="160" x2="255" y2="160" stroke="#dc3545" stroke-width="2"/>
  <circle cx="210" cy="160" r="4.5" fill="#dc3545"/>
  <text x="172" y="177" font-size="10" font-weight="bold" fill="#dc3545">Min lokal di x=π (m=0)</text>
</svg>
<figcaption class="small text-muted mt-1">Titik stasioner terjadi ketika garis singgung mendatar ($f'(x) = 0$).</figcaption>
</figure>
HTML;
injectVisual($pdo, 141, 'turtrig-tangent', $svgTurTrigTang);

// Question for PKG#147 (Turunan Trigonometri P3)
$qTurTrig3 = <<<'HTML'
<p>Perhatikan grafik fungsi $f(x) = \sin x + \cos x$ pada interval $[0, \pi]$ di bawah ini:</p>
<figure class="my-2 text-center" data-visual="turtrig-q3-graph">
<svg viewBox="0 0 360 175" width="360" height="175" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" role="img" aria-label="Titik Maksimum Fungsi Trigonometri">
  <line x1="25" y1="115" x2="335" y2="115" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <line x1="55" y1="15" x2="55" y2="160" stroke="currentColor" stroke-width="1.5" opacity="0.6"/>
  <!-- f(x) = sin x + cos x: f(0)=1, f(pi/4)=sqrt(2), f(3pi/4)=0, f(pi)=-1 -->
  <path d="M 55 65 Q 85 40 108 40 Q 155 40 215 115 Q 245 145 270 158" fill="none" stroke="#0d6efd" stroke-width="2.5"/>
  <line x1="70" y1="40" x2="146" y2="40" stroke="#dc3545" stroke-width="1.8" stroke-dasharray="4,3"/>
  <circle cx="108" cy="40" r="4.5" fill="#dc3545"/>
  <text x="115" y="33" font-size="11" font-weight="bold" fill="#dc3545">Titik Maksimum</text>
  <text x="265" y="130" font-size="10" fill="currentColor">π</text>
</svg>
</figure>
<p>Absis ($x$) titik maksimum lokal pada grafik tersebut adalah ....</p>
HTML;
addVisualQuestion($pdo, 147, 'turtrig-q3-graph', 'Kalkulus', 'Turunan Trigonometri', $qTurTrig3, [
    '$\frac{\pi}{6}$',
    '$\frac{\pi}{4}$',
    '$\frac{\pi}{3}$',
    '$\frac{\pi}{2}$',
    '$\frac{3\pi}{4}$'
], 'B', '<p>Syarat stasioner: $f\'(x) = 0 \implies \cos x - \sin x = 0 \implies \sin x = \cos x \implies \tan x = 1$.<br>Pada interval $[0, \pi]$, nilai $x$ yang memenuhi adalah $x = \frac{\pi}{4}$.</p>');

echo "TAHAP_3_DONE\n";