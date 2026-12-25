<?php
$tools = [
 'pecahan'=>['ikon'=>'➗','warna'=>'linear-gradient(135deg,#2563eb,#0ea5e9)','nama'=>'Kalkulator Pecahan','desc'=>'Tambah, kurang, kali, bagi pecahan dengan input bertingkat & langkah penyederhanaan asli.'],
 'fpb-kpk'=>['ikon'=>'🔢','warna'=>'linear-gradient(135deg,#059669,#10b981)','nama'=>'Kalkulator FPB dan KPK','desc'=>'Faktor persekutuan terbesar dan kelipatan persekutuan terkecil dua atau tiga bilangan.'],
 'persamaan-kuadrat'=>['ikon'=>'📐','warna'=>'linear-gradient(135deg,#7c3aed,#a855f7)','nama'=>'Kalkulator Persamaan Kuadrat','desc'=>'Akar-akar ax² + bx + c = 0 lengkap dengan diskriminan dan jenis akarnya.'],
 'bunga-majemuk'=>['ikon'=>'💰','warna'=>'linear-gradient(135deg,#d97706,#f59e0b)','nama'=>'Kalkulator Bunga Majemuk','desc'=>'Nilai akhir tabungan atau investasi dengan pertumbuhan bunga majemuk.'],
 'statistik'=>['ikon'=>'📊','warna'=>'linear-gradient(135deg,#db2777,#f43f5e)','nama'=>'Kalkulator Statistik','desc'=>'Rata-rata, median, modus, dan simpangan baku dari daftar data.'],
 'konversi-satuan'=>['ikon'=>'📏','warna'=>'linear-gradient(135deg,#0891b2,#06b6d4)','nama'=>'Kalkulator Konversi Satuan','desc'=>'Konversi cepat satuan panjang, massa, dan suhu antar satuan umum.'],
];
$slug = $_GET['alat'] ?? '';
$active = ($slug && isset($tools[$slug])) ? $tools[$slug] : null;
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<title><?= $active ? htmlspecialchars($active['nama']) : 'Kalkulator Matematika Online' ?> | MATHDOSMAN</title>
<meta name="description" content="<?= $active ? htmlspecialchars($active['desc']) : 'Kumpulan kalkulator matematika online MathDosman: pecahan, FPB KPK, persamaan kuadrat, bunga majemuk, statistik, konversi satuan, lengkap dengan penjelasan rumus.' ?>">
<link rel="canonical" href="https://mathdosman.my.id/kalkulator.php<?= $active ? '?alat='.htmlspecialchars($slug) : '' ?>">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{
  --md-bg:#f8fafc;
  --md-surface:#ffffff;
  --md-ink:#0f172a;
  --md-muted:#475569;
  --md-border:#cbd5e1;
  --md-primary:#2563eb;
  --md-accent:#facc15;
}
body{background:var(--md-bg);color:var(--md-ink);min-height:100vh;font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif}
.hero-banner{background:linear-gradient(135deg,#0f172a 0%,#1e3a8a 55%,#0284c7 100%);color:#fff;border-radius:1.5rem;padding:2rem 1.75rem;box-shadow:0 14px 36px rgba(15,23,42,.16)}
.tool-card{border:1px solid #e2e8f0;border-radius:1.25rem;overflow:hidden;background:var(--md-surface);transition:transform .18s ease,box-shadow .18s ease;box-shadow:0 6px 20px rgba(15,23,42,.06)}
.tool-card:hover{transform:translateY(-4px);box-shadow:0 16px 32px rgba(15,23,42,.12)}
.tool-head{padding:1.1rem 1.25rem;color:#fff;display:flex;align-items:center;gap:.85rem}
.tool-icon{width:52px;height:52px;border-radius:.9rem;background:rgba(255,255,255,.22);display:flex;align-items:center;justify-content:center;font-size:1.65rem;flex:none}
.calc-panel{background:var(--md-surface);border:1px solid #e2e8f0;border-radius:1.35rem;box-shadow:0 10px 30px rgba(15,23,42,.08);padding:1.5rem}
.visually-hidden-custom{position:absolute;clip-path:inset(50%);overflow:hidden;width:1px;height:1px;margin:-1px;padding:0;border:0;white-space:nowrap}

/* Stacked Fraction Input UI */
.frac-stage{display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:1.25rem;padding:1.25rem 1rem;background:#f8fafc;border:1px solid #e2e8f0;border-radius:1.1rem}
.frac-input-group{display:inline-flex;flex-direction:column;align-items:center;gap:.35rem}
.frac-input-group input{
  width:96px;min-height:48px;text-align:center;font-size:1.35rem;font-weight:700;
  border:2px solid #94a3b8;border-radius:.75rem;background:#fff;color:var(--md-ink);
  transition:border-color .15s,box-shadow .15s;
}
.frac-input-group input:focus-visible{outline:none;border-color:var(--md-primary);box-shadow:0 0 0 4px rgba(37,99,235,.18)}
.frac-bar-input{width:108px;height:4px;background:#0f172a;border-radius:999px}
.frac-caption{font-size:.75rem;font-weight:600;color:var(--md-muted);letter-spacing:.02em}

/* Operator Radio Selector */
.op-fieldset{border:0;margin:0;padding:0;display:flex;flex-direction:column;align-items:center;gap:.4rem}
.op-grid{display:grid;grid-template-columns:repeat(2,48px);gap:.45rem}
.op-radio{position:absolute;clip-path:inset(50%);width:1px;height:1px;overflow:hidden}
.op-label{
  width:48px;height:48px;border-radius:.85rem;border:2px solid #cbd5e1;background:#fff;
  display:inline-flex;align-items:center;justify-content:center;font-size:1.35rem;font-weight:800;
  color:#334155;cursor:pointer;transition:all .15s ease;user-select:none;margin:0;
}
.op-label:hover{border-color:#2563eb;color:#2563eb;background:#eff6ff}
.op-radio:checked + .op-label{background:#2563eb;border-color:#1d4ed8;color:#fff;box-shadow:0 6px 14px rgba(37,99,235,.28);transform:scale(1.04)}
.op-radio:focus-visible + .op-label{outline:3px solid #0b57d0;outline-offset:2px}

/* Real Math Fraction Rendering */
.math-result-box{background:#f0f9ff;border:1px solid #bae6fd;border-radius:1.1rem;padding:1.25rem 1.35rem}
.math-expr{display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:.65rem;font-size:1.35rem;font-weight:600;color:#0f172a}
.mfrac{display:inline-flex;flex-direction:column;align-items:center;vertical-align:middle;line-height:1.15;margin:0 .15rem}
.mfrac .num{padding:.1rem .45rem .2rem;border-bottom:2.5px solid #0f172a;min-width:1.8rem;text-align:center}
.mfrac .den{padding:.2rem .45rem .1rem;min-width:1.8rem;text-align:center}
.mfrac.mfrac-lg{font-size:1.75rem;font-weight:800;color:#1d4ed8}
.mfrac.mfrac-lg .num{border-bottom:3px solid #1d4ed8}
.mixed-wrap{display:inline-flex;align-items:center;gap:.2rem}
.mixed-whole{font-size:1.75rem;font-weight:800;color:#1d4ed8}
.mop{font-weight:800;color:#2563eb;padding:0 .15rem}
.meq{font-weight:800;color:#475569;padding:0 .2rem}
.step-pill{display:inline-block;font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:#0369a1;background:#e0f2fe;padding:.2rem .65rem;border-radius:999px;margin-bottom:.6rem}
.btn-hitung{background:var(--md-accent);color:#111827;border:none;font-weight:800;min-height:48px;padding:.65rem 1.8rem;border-radius:999px;box-shadow:0 6px 16px rgba(250,204,21,.35)}
.btn-hitung:hover{background:#fde047;color:#111827}
.btn-hitung:focus-visible,a:focus-visible,button:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible{outline:3px solid #0b57d0;outline-offset:2px}
</style>
</head>
<body>
<div class="container py-4 py-md-5" style="max-width:880px">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <a href="<?= $active ? 'kalkulator.php' : '/' ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
      &larr; <?= $active ? 'Semua Kalkulator' : 'Beranda MathDosman' ?>
    </a>
    <a href="/game/" class="btn btn-sm btn-outline-primary rounded-pill px-3">🎮 Kumpulan Game</a>
  </div>

<?php if (!$active): ?>
  <div class="hero-banner mb-4">
    <span class="badge bg-white text-primary rounded-pill px-3 py-2 fw-bold mb-2">🧮 Alat Bantu Belajar</span>
    <h1 class="fw-bold mb-2">Kalkulator Matematika Interaktif</h1>
    <p class="mb-0 opacity-90">Alat hitung online gratis lengkap dengan tampilan rumus asli dan langkah pengerjaan, supaya kamu paham caranya—bukan cuma hasilnya.</p>
  </div>
  <div class="row g-3">
  <?php foreach ($tools as $k=>$t): ?>
    <div class="col-md-6">
      <div class="tool-card h-100 d-flex flex-column">
        <div class="tool-head" style="background:<?= htmlspecialchars($t['warna']) ?>">
          <div class="tool-icon" aria-hidden="true"><?= $t['ikon'] ?></div>
          <h2 class="h5 fw-bold mb-0"><?= htmlspecialchars($t['nama']) ?></h2>
        </div>
        <div class="p-3 d-flex flex-column flex-grow-1">
          <p class="text-secondary small flex-grow-1 mb-3"><?= htmlspecialchars($t['desc']) ?></p>
          <a class="btn btn-hitung btn-sm align-self-start" href="kalkulator.php?alat=<?= htmlspecialchars($k) ?>">Buka Kalkulator</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
  </div>
<?php else: ?>
  <div class="hero-banner mb-4" style="background:<?= htmlspecialchars($active['warna']) ?>">
    <div class="d-flex align-items-center gap-3">
      <div class="tool-icon" style="width:60px;height:60px;font-size:2rem" aria-hidden="true"><?= $active['ikon'] ?></div>
      <div>
        <h1 class="h3 fw-bold mb-1"><?= htmlspecialchars($active['nama']) ?></h1>
        <p class="mb-0 opacity-90 small"><?= htmlspecialchars($active['desc']) ?></p>
      </div>
    </div>
  </div>

  <div class="calc-panel" id="area"></div>
  <div class="calc-panel mt-4" id="penjelasan"></div>

<script>
const alat = <?= json_encode($slug) ?>;
const A = document.getElementById('area');
const P = document.getElementById('penjelasan');

function fpb(a, b) {
  a = Math.abs(Math.round(a));
  b = Math.abs(Math.round(b));
  while (b) { [a, b] = [b, a % b]; }
  return a || 1;
}
function kpk(a, b) {
  a = Math.abs(Math.round(a));
  b = Math.abs(Math.round(b));
  return (a && b) ? (a / fpb(a, b)) * b : 0;
}
function mfrac(n, d, lg = false) {
  if (d === 1) return `<span class="${lg ? 'mixed-whole' : ''}">${n}</span>`;
  return `<span class="mfrac${lg ? ' mfrac-lg' : ''}"><span class="num">${n}</span><span class="den">${d}</span></span>`;
}
function formatMixed(n, d) {
  if (d === 1 || Math.abs(n) < d) return '';
  const sign = n < 0 ? '−' : '';
  const absN = Math.abs(n);
  const whole = Math.floor(absN / d);
  const rem = absN % d;
  if (rem === 0) return '';
  return `<span class="mixed-wrap"><span class="mixed-whole">${sign}${whole}</span>${mfrac(rem, d, true)}</span>`;
}
function inp(id, label, val = '') {
  return `<div class="mb-3"><label for="${id}" class="form-label fw-semibold">${label}</label><input id="${id}" name="${id}" type="number" step="any" inputmode="decimal" class="form-control form-control-lg" value="${val}"></div>`;
}
function hasil(html) {
  const el = document.getElementById('hasil');
  if (el) el.innerHTML = html;
}
const v = id => parseFloat(document.getElementById(id).value);

if (alat === 'pecahan') {
  A.innerHTML = `
    <form id="calc-form" novalidate>
      <div class="frac-stage">
        <div class="frac-input-group">
          <label for="a" class="frac-caption">Pembilang 1</label>
          <input id="a" name="a" type="number" step="1" inputmode="numeric" value="1" aria-label="Pembilang pecahan pertama" required>
          <div class="frac-bar-input" aria-hidden="true"></div>
          <input id="b" name="b" type="number" step="1" inputmode="numeric" value="2" aria-label="Penyebut pecahan pertama" required>
          <label for="b" class="frac-caption">Penyebut 1</label>
        </div>

        <fieldset class="op-fieldset">
          <legend class="frac-caption text-center mb-1">Pilih Operasi</legend>
          <div class="op-grid">
            <div><input class="op-radio" type="radio" name="op" id="op-add" value="+" checked><label class="op-label" for="op-add" title="Penjumlahan">+</label></div>
            <div><input class="op-radio" type="radio" name="op" id="op-sub" value="-"><label class="op-label" for="op-sub" title="Pengurangan">&minus;</label></div>
            <div><input class="op-radio" type="radio" name="op" id="op-mul" value="*"><label class="op-label" for="op-mul" title="Perkalian">&times;</label></div>
            <div><input class="op-radio" type="radio" name="op" id="op-div" value="/"><label class="op-label" for="op-div" title="Pembagian">&divide;</label></div>
          </div>
        </fieldset>

        <div class="frac-input-group">
          <label for="c" class="frac-caption">Pembilang 2</label>
          <input id="c" name="c" type="number" step="1" inputmode="numeric" value="1" aria-label="Pembilang pecahan kedua" required>
          <div class="frac-bar-input" aria-hidden="true"></div>
          <input id="d" name="d" type="number" step="1" inputmode="numeric" value="3" aria-label="Penyebut pecahan kedua" required>
          <label for="d" class="frac-caption">Penyebut 2</label>
        </div>
      </div>

      <div class="d-flex flex-wrap justify-content-center gap-2 mt-3">
        <button type="submit" class="btn btn-hitung">Hitung Pecahan</button>
        <a href="/game/pecahan/" class="btn btn-outline-primary rounded-pill px-4 d-inline-flex align-items-center fw-semibold">🎯 Latihan Game Pecahan</a>
      </div>
    </form>
    <div id="hasil" class="mt-4" role="status" aria-live="polite"></div>
  `;

  P.innerHTML = `
    <h2 class="h5 fw-bold mb-2">Cara Menghitung Pecahan</h2>
    <ul class="mb-0 text-secondary small lh-lg">
      <li><strong>Penjumlahan &amp; Pengurangan:</strong> samakan penyebut menggunakan KPK, lalu jumlahkan/kurangkan pembilangnya.</li>
      <li><strong>Perkalian:</strong> kalikan pembilang dengan pembilang, dan penyebut dengan penyebut.</li>
      <li><strong>Pembagian:</strong> balik pecahan kedua, lalu kalikan dengan pecahan pertama.</li>
      <li><strong>Penyederhanaan:</strong> bagi pembilang dan penyebut dengan FPB-nya agar menjadi pecahan paling sederhana.</li>
    </ul>
  `;

  function hitungPecahan() {
    const a = Math.round(v('a')), b = Math.round(v('b')), c = Math.round(v('c')), d = Math.round(v('d'));
    const op = document.querySelector('input[name="op"]:checked')?.value || '+';
    if ([a, b, c, d].some(Number.isNaN)) {
      return hasil('<div class="alert alert-warning mb-0">Isi semua angka pembilang dan penyebut terlebih dahulu.</div>');
    }
    if (b === 0 || d === 0) {
      return hasil('<div class="alert alert-danger mb-0">Penyebut tidak boleh bernilai <strong>0</strong>.</div>');
    }
    if (op === '/' && c === 0) {
      return hasil('<div class="alert alert-danger mb-0">Tidak dapat membagi dengan pecahan bernilai <strong>0</strong>.</div>');
    }

    const opSym = { '+': '+', '-': '−', '*': '×', '/': '÷' }[op];
    let n, m, stepHtml = '';

    if (op === '+' || op === '-') {
      const nb1 = b < 0 ? -b : b, na1 = b < 0 ? -a : a;
      const nb2 = d < 0 ? -d : d, na2 = d < 0 ? -c : c;
      const pen = kpk(nb1, nb2);
      const p1 = na1 * (pen / nb1);
      const p2 = na2 * (pen / nb2);
      n = op === '+' ? p1 + p2 : p1 - p2;
      m = pen;
      stepHtml = `${mfrac(a, b)} <span class="mop">${opSym}</span> ${mfrac(c, d)} <span class="meq">=</span> ${mfrac(p1, pen)} <span class="mop">${opSym}</span> ${mfrac(p2, pen)} <span class="meq">=</span> ${mfrac(n, m)}`;
    } else if (op === '*') {
      n = a * c; m = b * d;
      stepHtml = `${mfrac(a, b)} <span class="mop">&times;</span> ${mfrac(c, d)} <span class="meq">=</span> ${mfrac(`${a} &times; ${c}`, `${b} &times; ${d}`)} <span class="meq">=</span> ${mfrac(n, m)}`;
    } else {
      n = a * d; m = b * c;
      stepHtml = `${mfrac(a, b)} <span class="mop">&divide;</span> ${mfrac(c, d)} <span class="meq">=</span> ${mfrac(a, b)} <span class="mop">&times;</span> ${mfrac(d, c)} <span class="meq">=</span> ${mfrac(n, m)}`;
    }

    if (m < 0) { n = -n; m = -m; }
    const g = fpb(n, m);
    const sn = n / g, sm = m / g;
    const simplifiedStep = (g > 1 || sm === 1) ? ` <span class="meq">=</span> ${mfrac(sn, sm, true)}` : '';
    const mixed = formatMixed(sn, sm);
    const dec = Number((sn / sm).toFixed(4)).toString().replace('.', ',');

    hasil(`
      <div class="math-result-box text-center">
        <div class="step-pill">Bentuk Pecahan Asli &amp; Langkah Penyelesaian</div>
        <div class="math-expr my-2">
          ${stepHtml}${simplifiedStep}
        </div>
        <hr class="my-3 opacity-25">
        <div class="d-flex flex-wrap justify-content-center align-items-center gap-4">
          <div>
            <div class="small text-secondary fw-semibold mb-1">Hasil Paling Sederhana</div>
            <div class="math-expr">${mfrac(sn, sm, true)}</div>
          </div>
          ${mixed ? `<div><div class="small text-secondary fw-semibold mb-1">Pecahan Campuran</div><div class="math-expr">${mixed}</div></div>` : ''}
          <div>
            <div class="small text-secondary fw-semibold mb-1">Bentuk Desimal</div>
            <div class="fs-4 fw-bold text-dark">${dec}</div>
          </div>
        </div>
      </div>
    `);
  }

  document.getElementById('calc-form').addEventListener('submit', e => { e.preventDefault(); hitungPecahan(); });
  document.querySelectorAll('input[name="op"]').forEach(r => r.addEventListener('change', hitungPecahan));
  hitungPecahan();
} else {
  const submitBtn = '<button type="submit" class="btn btn-hitung mt-2">Hitung</button><div id="hasil" class="mt-4" role="status" aria-live="polite"></div>';

  if (alat === 'fpb-kpk') {
    A.innerHTML = `<form id="calc-form">${inp('a','Bilangan 1',24)}${inp('b','Bilangan 2',36)}${inp('c','Bilangan 3 (opsional)')}${submitBtn}</form>`;
    P.innerHTML = '<h2 class="h5 fw-bold">FPB dan KPK</h2><p class="text-secondary small mb-0">FPB adalah faktor bersama terbesar, sedangkan KPK adalah kelipatan bersama terkecil. Untuk dua bilangan berlaku FPB &times; KPK = hasil kali kedua bilangan.</p>';
    document.getElementById('calc-form').addEventListener('submit', e => {
      e.preventDefault();
      const ns = [v('a'), v('b'), v('c')].filter(x => x > 0).map(Math.round);
      if (ns.length < 2) return hasil('<div class="alert alert-warning mb-0">Isi minimal dua bilangan bulat positif.</div>');
      const f = ns.reduce(fpb), k = ns.reduce(kpk);
      hasil(`<div class="math-result-box"><div class="fs-5">FPB = <strong class="text-primary">${f}</strong> &nbsp;|&nbsp; KPK = <strong class="text-primary">${k}</strong></div></div>`);
    });
  }
  if (alat === 'persamaan-kuadrat') {
    A.innerHTML = `<form id="calc-form">${inp('a','Koefisien a',1)}${inp('b','Koefisien b',-5)}${inp('c','Konstanta c',6)}${submitBtn}</form>`;
    P.innerHTML = '<h2 class="h5 fw-bold">Rumus Kuadrat</h2><p class="text-secondary small mb-0">Untuk ax&sup2; + bx + c = 0, diskriminan D = b&sup2; &minus; 4ac menentukan jenis akar: D &gt; 0 dua akar real berbeda, D = 0 akar kembar, D &lt; 0 tidak ada akar real.</p>';
    document.getElementById('calc-form').addEventListener('submit', e => {
      e.preventDefault();
      const a = v('a'), b = v('b'), c = v('c');
      if (!a) return hasil('<div class="alert alert-danger mb-0">Nilai a tidak boleh 0.</div>');
      const D = b * b - 4 * a * c;
      if (D < 0) return hasil(`<div class="math-result-box">D = <strong>${D}</strong> &lt; 0 (tidak memiliki akar real).</div>`);
      const x1 = (-b + Math.sqrt(D)) / (2 * a), x2 = (-b - Math.sqrt(D)) / (2 * a);
      hasil(`<div class="math-result-box"><div class="fs-5">D = <strong>${D}</strong><br>x&#8321; = <strong class="text-primary">${x1}</strong> &nbsp;|&nbsp; x&#8322; = <strong class="text-primary">${x2}</strong></div></div>`);
    });
  }
  if (alat === 'bunga-majemuk') {
    A.innerHTML = `<form id="calc-form">${inp('p','Modal awal (Rp)',1000000)}${inp('r','Bunga per tahun (%)',6)}${inp('t','Lama (tahun)',5)}${submitBtn}</form>`;
    P.innerHTML = '<h2 class="h5 fw-bold">Rumus Bunga Majemuk</h2><p class="text-secondary small mb-0">Nilai akhir = modal &times; (1 + bunga)<sup>lama</sup>. Pertumbuhan bersifat eksponensial seperti barisan geometri.</p>';
    document.getElementById('calc-form').addEventListener('submit', e => {
      e.preventDefault();
      const p = v('p'), r = v('r') / 100, t = v('t'), akhir = p * Math.pow(1 + r, t);
      hasil(`<div class="math-result-box"><div class="fs-5">Nilai akhir: <strong class="text-primary">Rp${Math.round(akhir).toLocaleString('id-ID')}</strong><br><span class="small text-secondary">Total bunga: Rp${Math.round(akhir - p).toLocaleString('id-ID')}</span></div></div>`);
    });
  }
  if (alat === 'statistik') {
    A.innerHTML = `<form id="calc-form"><div class="mb-3"><label for="data" class="form-label fw-semibold">Data (pisahkan dengan koma atau spasi)</label><textarea id="data" name="data" class="form-control" rows="3">70, 80, 75, 90, 85, 80, 95</textarea></div>${submitBtn}</form>`;
    P.innerHTML = '<h2 class="h5 fw-bold">Ukuran Pemusatan &amp; Penyebaran</h2><p class="text-secondary small mb-0">Rata-rata = jumlah data dibagi banyak data. Median = nilai tengah setelah diurutkan. Modus = nilai paling sering muncul. Simpangan baku mengukur penyebaran data.</p>';
    document.getElementById('calc-form').addEventListener('submit', e => {
      e.preventDefault();
      const d = document.getElementById('data').value.split(/[\s,;]+/).map(Number).filter(x => !Number.isNaN(x)).sort((a, b) => a - b);
      if (!d.length) return hasil('<div class="alert alert-warning mb-0">Data masih kosong.</div>');
      const n = d.length, mean = d.reduce((a, b) => a + b, 0) / n;
      const med = n % 2 ? d[(n - 1) / 2] : (d[n / 2 - 1] + d[n / 2]) / 2;
      const freq = {}; d.forEach(x => freq[x] = (freq[x] || 0) + 1);
      const maks = Math.max(...Object.values(freq));
      const modus = Object.keys(freq).filter(k => freq[k] === maks).join(', ');
      const sd = Math.sqrt(d.reduce((a, b) => a + (b - mean) ** 2, 0) / n);
      hasil(`<div class="math-result-box"><div class="row g-2 text-center"><div class="col-6 col-md-3"><small class="text-secondary d-block">Rata-rata</small><strong class="fs-5 text-primary">${mean.toFixed(2).replace('.',',')}</strong></div><div class="col-6 col-md-3"><small class="text-secondary d-block">Median</small><strong class="fs-5 text-primary">${med}</strong></div><div class="col-6 col-md-3"><small class="text-secondary d-block">Modus</small><strong class="fs-5 text-primary">${modus}</strong></div><div class="col-6 col-md-3"><small class="text-secondary d-block">Simp. Baku</small><strong class="fs-5 text-primary">${sd.toFixed(2).replace('.',',')}</strong></div></div></div>`);
    });
  }
  if (alat === 'konversi-satuan') {
    A.innerHTML = `<form id="calc-form">${inp('x','Nilai',1)}<div class="mb-3"><label for="jenis" class="form-label fw-semibold">Pilih Konversi</label><select id="jenis" name="jenis" class="form-select form-select-lg"><option value="km-m">km &rarr; m</option><option value="m-km">m &rarr; km</option><option value="m-cm">m &rarr; cm</option><option value="cm-m">cm &rarr; m</option><option value="kg-g">kg &rarr; gram</option><option value="g-kg">gram &rarr; kg</option><option value="c-f">&deg;C &rarr; &deg;F</option><option value="f-c">&deg;F &rarr; &deg;C</option></select></div>${submitBtn}</form>`;
    P.innerHTML = '<h2 class="h5 fw-bold">Tangga Satuan</h2><p class="text-secondary small mb-0">Satuan panjang dan massa berubah faktor 10 setiap tingkat tangga. Suhu Celsius ke Fahrenheit: &deg;F = &deg;C &times; 9/5 + 32.</p>';
    document.getElementById('calc-form').addEventListener('submit', e => {
      e.preventDefault();
      const x = v('x'), j = document.getElementById('jenis').value;
      const f = {'km-m':x*1000,'m-km':x/1000,'m-cm':x*100,'cm-m':x/100,'kg-g':x*1000,'g-kg':x/1000,'c-f':x*9/5+32,'f-c':(x-32)*5/9};
      hasil(`<div class="math-result-box fs-4">Hasil: <strong class="text-primary">${Number(f[j].toFixed(4)).toString().replace('.',',')}</strong></div>`);
    });
  }
}
</script>
<?php endif; ?>
</div>
</body>
</html>
