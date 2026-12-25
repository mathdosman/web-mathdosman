<?php
/**
 * add_kalkulus_svg_visuals.php
 * Menambahkan grafik/ilustrasi SVG responsif (mendukung Light & Dark theme)
 * ke materi dan soal pada Bab Limit, Turunan, dan Integral.
 */
require_once __DIR__ . '/../config/db.php';

// 1. SVG Limit P1: Grafik fungsi berlubang f(x) = (x^2-1)/(x-1) di (1, 2)
$svgLimitHole = <<<'SVG'
<div class="my-3 text-center" data-visual="limit-hole">
  <svg viewBox="0 0 440 240" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" style="max-width: 440px;" role="img" aria-label="Grafik limit fungsi berlubang di x=1">
    <defs>
      <marker id="arrBlue" markerWidth="8" markerHeight="8" refX="6" refY="3" orient="auto">
        <path d="M0,0 L6,3 L0,6 Z" fill="#2563eb"/>
      </marker>
      <marker id="arrAmber" markerWidth="8" markerHeight="8" refX="6" refY="3" orient="auto">
        <path d="M0,0 L6,3 L0,6 Z" fill="#d97706"/>
      </marker>
    </defs>
    <!-- Grid & Sumbu -->
    <line x1="50" y1="190" x2="400" y2="190" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
    <line x1="110" y1="20" x2="110" y2="215" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
    <text x="405" y="194" font-size="12" fill="currentColor" font-weight="bold">x</text>
    <text x="104" y="16" font-size="12" fill="currentColor" font-weight="bold">y</text>
    <!-- Garis bantu x=1, y=2 -->
    <line x1="210" y1="190" x2="210" y2="100" stroke="#94a3b8" stroke-dasharray="5,4" stroke-width="1.5"/>
    <line x1="110" y1="100" x2="210" y2="100" stroke="#94a3b8" stroke-dasharray="5,4" stroke-width="1.5"/>
    <!-- Garis kurva y = x + 1 (terputus di (210,100)) -->
    <line x1="70" y1="205" x2="204" y2="105" stroke="#2563eb" stroke-width="3"/>
    <line x1="216" y1="95" x2="360" y2="25" stroke="#2563eb" stroke-width="3"/>
    <!-- Lubang (Hole) di (1, 2) -->
    <circle cx="210" cy="100" r="6" fill="#ffffff" stroke="#ef4444" stroke-width="2.5"/>
    <!-- Panah pendekatan kiri & kanan -->
    <line x1="130" y1="180" x2="195" y2="180" stroke="#2563eb" stroke-width="2" marker-end="url(#arrBlue)"/>
    <line x1="290" y1="180" x2="225" y2="180" stroke="#d97706" stroke-width="2" marker-end="url(#arrAmber)"/>
    <!-- Label -->
    <text x="206" y="206" font-size="12" fill="currentColor" font-weight="bold">1</text>
    <text x="93" y="104" font-size="12" fill="currentColor" font-weight="bold">2</text>
    <text x="95" y="205" font-size="11" fill="currentColor">0</text>
    <text x="132" y="172" font-size="11" fill="#2563eb" font-weight="bold">x &#8594; 1&#8315;</text>
    <text x="242" y="172" font-size="11" fill="#d97706" font-weight="bold">x &#8594; 1&#8314;</text>
    <text x="225" y="88" font-size="11" fill="#ef4444" font-weight="bold">Lubang (1, 2) tidak terdefinisi</text>
  </svg>
  <div class="small text-muted mt-1"><em>Gambar: Saat \(x \to 1\) dari kiri maupun kanan, nilai \(f(x)\) mendekati \(2\) meskipun titik \((1, 2)\) berlubang.</em></div>
</div>
SVG;

// 2. SVG Limit P6: Grafik fungsi sepotong (jump discontinuity di x=2)
$svgLimitJump = <<<'SVG'
<div class="my-3 text-center" data-visual="limit-jump">
  <svg viewBox="0 0 440 230" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" style="max-width: 440px;" role="img" aria-label="Grafik diskontinuitas loncat di x=2">
    <line x1="50" y1="190" x2="400" y2="190" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
    <line x1="100" y1="20" x2="100" y2="210" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
    <text x="405" y="194" font-size="12" fill="currentColor" font-weight="bold">x</text>
    <text x="94" y="16" font-size="12" fill="currentColor" font-weight="bold">y</text>
    <!-- Garis putus x=2 -->
    <line x1="220" y1="190" x2="220" y2="55" stroke="#94a3b8" stroke-dasharray="5,4" stroke-width="1.5"/>
    <!-- Cabang kiri berakhir di (2, 2) -->
    <path d="M 70 165 Q 150 140 215 125" fill="none" stroke="#2563eb" stroke-width="3"/>
    <circle cx="220" cy="124" r="5.5" fill="#2563eb"/>
    <!-- Cabang kanan mulai dari (2, 4) -->
    <path d="M 225 65 Q 300 48 375 35" fill="none" stroke="#10b981" stroke-width="3"/>
    <circle cx="220" cy="66" r="5.5" fill="#ffffff" stroke="#10b981" stroke-width="2.5"/>
    <!-- Label -->
    <text x="216" y="206" font-size="12" fill="currentColor" font-weight="bold">2</text>
    <text x="84" y="128" font-size="12" fill="#2563eb" font-weight="bold">2</text>
    <text x="84" y="70" font-size="12" fill="#10b981" font-weight="bold">4</text>
    <text x="235" y="128" font-size="11" fill="#2563eb">Limit kiri = 2</text>
    <text x="235" y="60" font-size="11" fill="#10b981">Limit kanan = 4</text>
  </svg>
  <div class="small text-muted mt-1"><em>Gambar: Diskontinuitas loncat di \(x = 2\) karena limit kiri (\(2\)) \(\neq\) limit kanan (\(4\)).</em></div>
</div>
SVG;

// 3. SVG Turunan P1: Garis Sekan mendekati Garis Singgung pada kurva y = x^2
$svgDerivSecant = <<<'SVG'
<div class="my-3 text-center" data-visual="deriv-secant">
  <svg viewBox="0 0 440 245" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" style="max-width: 440px;" role="img" aria-label="Ilustrasi garis sekan mendekati garis singgung">
    <line x1="45" y1="205" x2="405" y2="205" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
    <line x1="80" y1="20" x2="80" y2="225" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
    <text x="410" y="209" font-size="12" fill="currentColor" font-weight="bold">x</text>
    <text x="74" y="16" font-size="12" fill="currentColor" font-weight="bold">y</text>
    <!-- Kurva parabola -->
    <path d="M 80 205 Q 220 195 360 35" fill="none" stroke="#2563eb" stroke-width="3"/>
    <!-- Garis Sekan (P ke Q) -->
    <line x1="125" y1="215" x2="355" y2="42" stroke="#f59e0b" stroke-width="2" stroke-dasharray="6,4"/>
    <!-- Garis Singgung di P -->
    <line x1="100" y1="215" x2="310" y2="115" stroke="#10b981" stroke-width="2.5"/>
    <!-- Proyeksi -->
    <line x1="175" y1="205" x2="175" y2="178" stroke="#94a3b8" stroke-dasharray="4,4"/>
    <line x1="305" y1="205" x2="305" y2="80" stroke="#94a3b8" stroke-dasharray="4,4"/>
    <!-- Titik P dan Q -->
    <circle cx="175" cy="178" r="5" fill="#10b981"/>
    <circle cx="305" cy="80" r="5" fill="#f59e0b"/>
    <text x="170" y="222" font-size="12" fill="currentColor" font-weight="bold">x</text>
    <text x="292" y="222" font-size="12" fill="currentColor" font-weight="bold">x + h</text>
    <text x="152" y="166" font-size="11" fill="#10b981" font-weight="bold">P(x, f(x))</text>
    <text x="245" y="70" font-size="11" fill="#d97706" font-weight="bold">Q(x+h, f(x+h))</text>
    <text x="215" y="152" font-size="11" fill="#10b981" font-weight="bold">Garis Singgung (h &#8594; 0)</text>
  </svg>
  <div class="small text-muted mt-1"><em>Gambar: Saat \(h \to 0\), titik \(Q\) mendekati \(P\) sehingga garis sekan (oranye) menjadi garis singgung (hijau).</em></div>
</div>
SVG;

// 4. SVG Turunan P4: Kurva kubik Naik, Stasioner Maks, Turun, Stasioner Min
$svgDerivStationary = <<<'SVG'
<div class="my-3 text-center" data-visual="deriv-stationary">
  <svg viewBox="0 0 440 235" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" style="max-width: 440px;" role="img" aria-label="Grafik fungsi naik, turun, dan titik stasioner">
    <line x1="35" y1="130" x2="405" y2="130" stroke="currentColor" stroke-opacity="0.3" stroke-width="1.5"/>
    <line x1="65" y1="20" x2="65" y2="215" stroke="currentColor" stroke-opacity="0.3" stroke-width="1.5"/>
    <!-- Kurva kubik -->
    <path d="M 75 200 C 125 35, 175 35, 225 120 C 275 205, 325 205, 375 40" fill="none" stroke="#2563eb" stroke-width="3"/>
    <!-- Garis singgung mendatar -->
    <line x1="115" y1="68" x2="195" y2="68" stroke="#10b981" stroke-width="2" stroke-dasharray="5,3"/>
    <line x1="255" y1="176" x2="335" y2="176" stroke="#ef4444" stroke-width="2" stroke-dasharray="5,3"/>
    <!-- Titik Maks & Min -->
    <circle cx="155" cy="68" r="5" fill="#10b981"/>
    <circle cx="295" cy="176" r="5" fill="#ef4444"/>
    <text x="115" y="54" font-size="11" fill="#10b981" font-weight="bold">Maks Lokal (f'(x)=0)</text>
    <text x="242" y="198" font-size="11" fill="#ef4444" font-weight="bold">Min Lokal (f'(x)=0)</text>
    <text x="78" y="102" font-size="11" fill="#2563eb" font-weight="bold">Naik (+)</text>
    <text x="200" y="105" font-size="11" fill="#d97706" font-weight="bold">Turun (-)</text>
    <text x="345" y="102" font-size="11" fill="#2563eb" font-weight="bold">Naik (+)</text>
  </svg>
  <div class="small text-muted mt-1"><em>Gambar: Hubungan tanda turunan \(f'(x)\) dengan interval naik (\(+\)), turun (\(-\)), dan titik stasioner (\(0\)).</em></div>
</div>
SVG;

// 5. SVG Integral P5: Luas Daerah antara y=2x dan y=x^2 pada [0, 2]
$svgIntArea = <<<'SVG'
<div class="my-3 text-center" data-visual="int-area">
  <svg viewBox="0 0 440 245" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" style="max-width: 440px;" role="img" aria-label="Grafik luas daerah antara y=2x dan y=x^2">
    <line x1="50" y1="205" x2="400" y2="205" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
    <line x1="90" y1="20" x2="90" y2="225" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
    <text x="405" y="209" font-size="12" fill="currentColor" font-weight="bold">x</text>
    <text x="84" y="16" font-size="12" fill="currentColor" font-weight="bold">y</text>
    <!-- Daerah arsir antara y=2x dan y=x^2 dari (90,205) sampai (290,55) -->
    <path d="M 90 205 L 290 55 Q 190 190 90 205 Z" fill="#2563eb" fill-opacity="0.22" stroke="none"/>
    <!-- Garis y = 2x -->
    <line x1="70" y1="220" x2="335" y2="21" stroke="#10b981" stroke-width="2.5"/>
    <!-- Kurva y = x^2 -->
    <path d="M 90 205 Q 190 200 315 20" fill="none" stroke="#2563eb" stroke-width="3"/>
    <!-- Garis batas x=2 -->
    <line x1="290" y1="205" x2="290" y2="55" stroke="#94a3b8" stroke-dasharray="5,4"/>
    <circle cx="90" cy="205" r="4" fill="#ef4444"/>
    <circle cx="290" cy="55" r="4" fill="#ef4444"/>
    <text x="286" y="222" font-size="12" fill="currentColor" font-weight="bold">2</text>
    <text x="76" y="220" font-size="11" fill="currentColor">0</text>
    <text x="172" y="102" font-size="11" fill="#10b981" font-weight="bold">y = 2x</text>
    <text x="235" y="152" font-size="11" fill="#2563eb" font-weight="bold">y = x&#178;</text>
    <text x="165" y="150" font-size="11" fill="#1d4ed8" font-weight="bold">Luas L</text>
  </svg>
  <div class="small text-muted mt-1"><em>Gambar: Daerah terarsir dibatasi di atas oleh \(y = 2x\) dan di bawah oleh \(y = x^2\) pada selang \([0, 2]\).</em></div>
</div>
SVG;

// 6. SVG Integral P6: Ilustrasi Volume Benda Putar (Cakram/Cincin mengelilingi sumbu-X)
$svgIntVol = <<<'SVG'
<div class="my-3 text-center" data-visual="int-volume">
  <svg viewBox="0 0 440 230" class="img-fluid rounded-3 border bg-body p-2 d-block mx-auto" style="max-width: 440px;" role="img" aria-label="Ilustrasi volume benda putar mengelilingi sumbu-X">
    <line x1="40" y1="115" x2="405" y2="115" stroke="currentColor" stroke-opacity="0.4" stroke-width="1.5"/>
    <line x1="80" y1="15" x2="80" y2="215" stroke="currentColor" stroke-opacity="0.4" stroke-width="1.5"/>
    <text x="410" y="119" font-size="12" fill="currentColor" font-weight="bold">x</text>
    <text x="74" y="14" font-size="12" fill="currentColor" font-weight="bold">y</text>
    <!-- Bayangan Benda Putar -->
    <path d="M 80 115 Q 190 105 320 35 L 320 195 Q 190 125 80 115 Z" fill="#8b5cf6" fill-opacity="0.16"/>
    <!-- Kurva atas & pantulan bawah -->
    <path d="M 80 115 Q 190 105 320 35" fill="none" stroke="#2563eb" stroke-width="3"/>
    <path d="M 80 115 Q 190 125 320 195" fill="none" stroke="#2563eb" stroke-width="2" stroke-dasharray="5,4"/>
    <!-- Penampang elips cakram ujung -->
    <ellipse cx="320" cy="115" rx="18" ry="80" fill="#8b5cf6" fill-opacity="0.18" stroke="#7c3aed" stroke-width="2"/>
    <!-- Cakram irisan dx di tengah -->
    <ellipse cx="225" cy="115" rx="10" ry="36" fill="#10b981" fill-opacity="0.28" stroke="#059669" stroke-width="2"/>
    <text x="316" y="213" font-size="12" fill="currentColor" font-weight="bold">b</text>
    <text x="210" y="68" font-size="11" fill="#059669" font-weight="bold">Cakram (r = y)</text>
    <text x="255" y="42" font-size="11" fill="#2563eb" font-weight="bold">y = f(x)</text>
  </svg>
  <div class="small text-muted mt-1"><em>Gambar: Benda putar terbentuk saat kurva \(y = f(x)\) diputar \(360^\circ\) mengelilingi sumbu-\(X\).</em></div>
</div>
SVG;

$pdo->beginTransaction();
try {
    // Sisipkan SVG ke materi (idempotent via marker data-visual)
    $injectSvg = function(int $contentId, string $marker, string $svg, string $anchor) use ($pdo) {
        $html = (string)$pdo->query("SELECT content_html FROM contents WHERE id = $contentId")->fetchColumn();
        if ($html === '' || strpos($html, $marker) !== false) return;
        if (strpos($html, $anchor) !== false) {
            $newHtml = str_replace($anchor, $anchor . "\n" . $svg, $html);
        } else {
            $newHtml = $svg . "\n" . $html;
        }
        $stmt = $pdo->prepare("UPDATE contents SET content_html = ? WHERE id = ?");
        $stmt->execute([$newHtml, $contentId]);
        echo "Injected $marker into content_id=$contentId\n";
    };

    $injectSvg(101, 'data-visual="limit-hole"', $svgLimitHole, '<h2>2. Definisi Intuitif');
    $injectSvg(106, 'data-visual="limit-jump"', $svgLimitJump, 'Kekontinuan');
    $injectSvg(96,  'data-visual="deriv-secant"', $svgDerivSecant, 'Garis Singgung');
    $injectSvg(99,  'data-visual="deriv-stationary"', $svgDerivStationary, 'Stasioner');
    $injectSvg(136, 'data-visual="int-area"', $svgIntArea, '<h2>2. Contoh Soal Terbimbing</h2>');
    $injectSvg(137, 'data-visual="int-volume"', $svgIntVol, '<h2>2. Contoh Soal Terbimbing</h2>');

    // Tambahkan 6 soal bergambar SVG ke paket Limit, Turunan, Integral
    $visualQuestions = [
        [
            'pkg_id' => 113,
            'materi' => 'Kalkulus',
            'submateri' => 'Limit',
            'pertanyaan' => '<p>Perhatikan grafik fungsi \(f(x)\) berikut ini:</p>' . $svgLimitHole . '<p>Berdasarkan grafik tersebut, nilai dari \(\lim_{x \to 1} f(x)\) adalah . . .</p>',
            'p1' => '\(0\)', 'p2' => '\(1\)', 'p3' => '\(2\)', 'p4' => '\(3\)', 'p5' => 'Tidak ada',
            'ans' => 3,
            'sol' => '<p>Saat \(x \to 1\) dari kiri (\(x \to 1^-\)) maupun dari kanan (\(x \to 1^+\)), kurva sama-sama mendekati nilai \(y = 2\). Meskipun titik \((1, 2)\) berlubang, nilai limitnya tetap ada dan bernilai <strong>\(2\)</strong>.</p>',
        ],
        [
            'pkg_id' => 118,
            'materi' => 'Kalkulus',
            'submateri' => 'Limit',
            'pertanyaan' => '<p>Perhatikan grafik fungsi \(f(x)\) berikut ini:</p>' . $svgLimitJump . '<p>Berdasarkan grafik tersebut, pernyataan yang benar mengenai limit di \(x = 2\) adalah . . .</p>',
            'p1' => '\(\lim_{x \to 2} f(x) = 2\)',
            'p2' => '\(\lim_{x \to 2} f(x) = 4\)',
            'p3' => '\(\lim_{x \to 2^-} f(x) = 4\)',
            'p4' => '\(\lim_{x \to 2^+} f(x) = 2\)',
            'p5' => '\(\lim_{x \to 2} f(x)\) tidak ada',
            'ans' => 5,
            'sol' => '<p>Dari grafik terlihat limit kiri \(\lim_{x \to 2^-} f(x) = 2\), sedangkan limit kanan \(\lim_{x \to 2^+} f(x) = 4\). Karena limit kiri \(\neq\) limit kanan, maka \(\lim_{x \to 2} f(x)\) <strong>tidak ada</strong>.</p>',
        ],
        [
            'pkg_id' => 108,
            'materi' => 'Kalkulus',
            'submateri' => 'Turunan',
            'pertanyaan' => '<p>Perhatikan ilustrasi garis sekan dan garis singgung kurva \(y = f(x)\) berikut:</p>' . $svgDerivSecant . '<p>Jika jarak \(h\) diperkecil mendekati \(0\) (\(h \to 0\)), maka kemiringan garis sekan \(PQ\) akan mendekati . . .</p>',
            'p1' => 'Gradien garis normal di titik \(Q\)',
            'p2' => 'Gradien garis singgung di titik \(P\)',
            'p3' => 'Nilai fungsi \(f(x + h)\)',
            'p4' => 'Luas daerah di bawah kurva \(PQ\)',
            'p5' => 'Nol',
            'ans' => 2,
            'sol' => '<p>Secara geometris, turunan pertama \(f\'(x) = \lim_{h \to 0} \frac{f(x+h)-f(x)}{h}\) adalah limit dari gradien tali busur (garis sekan) \(PQ\) saat \(h \to 0\), yaitu <strong>gradien garis singgung di titik \(P\)</strong>.</p>',
        ],
        [
            'pkg_id' => 111,
            'materi' => 'Kalkulus',
            'submateri' => 'Turunan',
            'pertanyaan' => '<p>Perhatikan sketsa grafik fungsi \(y = f(x)\) berikut:</p>' . $svgDerivStationary . '<p>Pada grafik tersebut, pernyataan yang benar tentang tanda turunan pertama \(f\'(x)\) adalah . . .</p>',
            'p1' => 'Di titik maksimum lokal, \(f\'(x) \gt 0\)',
            'p2' => 'Pada bagian kurva turun, \(f\'(x) \gt 0\)',
            'p3' => 'Di titik maksimum lokal dan minimum lokal, \(f\'(x) = 0\)',
            'p4' => 'Pada bagian kurva naik, \(f\'(x) \lt 0\)',
            'p5' => 'Di titik minimum lokal, \(f\'(x) \lt 0\)',
            'ans' => 3,
            'sol' => '<p>Pada grafik terlihat garis singgung di puncak maksimum lokal maupun lembah minimum lokal berbentuk mendatar (gradien nol), sehingga <strong>\(f\'(x) = 0\)</strong>.</p>',
        ],
        [
            'pkg_id' => 142,
            'materi' => 'Kalkulus',
            'submateri' => 'Integral',
            'pertanyaan' => '<p>Perhatikan grafik daerah terarsir berikut ini:</p>' . $svgIntArea . '<p>Bentuk integral tentu yang menyatakan luas daerah terarsir \(L\) adalah . . .</p>',
            'p1' => '\(\displaystyle \int_0^2 (x^2 - 2x)\,dx\)',
            'p2' => '\(\displaystyle \int_0^2 (2x - x^2)\,dx\)',
            'p3' => '\(\displaystyle \int_0^2 (2x + x^2)\,dx\)',
            'p4' => '\(\displaystyle \pi \int_0^2 (2x - x^2)\,dx\)',
            'p5' => '\(\displaystyle \int_0^4 (2x - x^2)\,dx\)',
            'ans' => 2,
            'sol' => '<p>Pada selang \([0, 2]\), kurva atas adalah garis \(y = 2x\) dan kurva bawah adalah parabola \(y = x^2\), sehingga luasnya adalah \(\int_0^2 (2x - x^2)\,dx\).</p>',
        ],
        [
            'pkg_id' => 143,
            'materi' => 'Kalkulus',
            'submateri' => 'Integral',
            'pertanyaan' => '<p>Perhatikan ilustrasi benda putar dari kurva \(y = f(x)\) pada selang \([0, b]\) berikut:</p>' . $svgIntVol . '<p>Jika benda putar tersebut dihasilkan dari perputaran \(360^\circ\) mengelilingi sumbu-\(X\), maka rumus volumenya adalah . . .</p>',
            'p1' => '\(\displaystyle \int_0^b f(x)\,dx\)',
            'p2' => '\(\displaystyle \pi \int_0^b f(x)\,dx\)',
            'p3' => '\(\displaystyle \pi \int_0^b \big[f(x)\big]^2\,dx\)',
            'p4' => '\(\displaystyle 2\pi \int_0^b \big[f(x)\big]^2\,dx\)',
            'p5' => '\(\displaystyle \pi \int_0^b x^2\,dy\)',
            'ans' => 3,
            'sol' => '<p>Setiap irisan cakram berjari-jari \(r = y = f(x)\) memiliki luas penampang \(\pi r^2 = \pi [f(x)]^2\), sehingga volume benda putar mengelilingi sumbu-\(X\) adalah \(\pi \int_0^b [f(x)]^2\,dx\).</p>',
        ],
    ];

    $chkQ = $pdo->prepare("SELECT id FROM questions WHERE pertanyaan = ? LIMIT 1");
    $insQ = $pdo->prepare("
        INSERT INTO questions (subject_id, pertanyaan, tipe_soal, pilihan_1, pilihan_2, pilihan_3, pilihan_4, pilihan_5, jawaban_benar, penyelesaian, status_soal, materi, submateri, created_at)
        VALUES (1, ?, 'pg', ?, ?, ?, ?, ?, ?, ?, 'published', ?, ?, NOW())
    ");
    $chkPQ = $pdo->prepare("SELECT 1 FROM package_questions WHERE package_id = ? AND question_id = ? LIMIT 1");
    $insPQ = $pdo->prepare("INSERT INTO package_questions (package_id, question_id, question_number) VALUES (?, ?, ?)");

    foreach ($visualQuestions as $vq) {
        $chkQ->execute([$vq['pertanyaan']]);
        $qid = (int)$chkQ->fetchColumn();
        if ($qid === 0) {
            $insQ->execute([
                $vq['pertanyaan'], $vq['p1'], $vq['p2'], $vq['p3'], $vq['p4'], $vq['p5'],
                $vq['ans'], $vq['sol'], $vq['materi'], $vq['submateri']
            ]);
            $qid = (int)$pdo->lastInsertId();
        }
        $chkPQ->execute([$vq['pkg_id'], $qid]);
        if (!$chkPQ->fetchColumn()) {
            $maxNum = (int)$pdo->query("SELECT COALESCE(MAX(question_number), 0) FROM package_questions WHERE package_id = {$vq['pkg_id']}")->fetchColumn();
            $insPQ->execute([$vq['pkg_id'], $qid, $maxNum + 1]);
            echo "Added visual Q=$qid to PKG={$vq['pkg_id']}\n";
        }
    }

    $pdo->commit();
    echo "KALKULUS_SVG_VISUALS_DONE\n";
} catch (Throwable $e) {
    $pdo->rollBack();
    fwrite(STDERR, "ERROR: " . $e->getMessage() . "\n");
    exit(1);
}
