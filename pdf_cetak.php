<?php
/**
 * pdf_cetak.php
 * Mesin tampilan cetak & ekspor PDF A4 ber-KaTeX untuk MathDosman.
 * Mendukung 3 mode resmi:
 *   1. mode=soal     -> LKPD Formal Siap Pakai Guru (hemat kertas A4, branding kecil di footer)
 *   2. mode=materi   -> Modul / Handout Materi Belajar (tipografi nyaman dibaca)
 *   3. mode=gabungan -> Modul Lengkap (Bagian I Materi + page break + Bagian II LKPD Soal)
 *
 * Aturan baku: PDF TIDAK pernah memuat kunci jawaban atau pembahasan.
 * Pembahasan lengkap tetap eksklusif di https://mathdosman.my.id.
 */

$src = file_get_contents(__DIR__ . "/config/config.php");
$cfg = [];
foreach (["HOST", "PORT", "NAME", "USER", "PASS"] as $k) {
    if (preg_match("/define\(\s*'DB_" . $k . "'\s*,\s*(?:\(int\))?\s*\(?\s*getenv\('[^']+'\)\s*\?:\s*(?:'([^']*)'|(\d+))/", $src, $m)) {
        $cfg[$k] = ($m[1] !== "") ? $m[1] : $m[2];
    }
}
$host = (($cfg["HOST"] ?? "") === "localhost" || empty($cfg["HOST"])) ? "127.0.0.1" : $cfg["HOST"];
$pdo = new PDO(
    "mysql:host=$host;port=" . ($cfg["PORT"] ?? 3306) . ";dbname=" . $cfg["NAME"] . ";charset=utf8mb4",
    $cfg["USER"],
    $cfg["PASS"],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$paketCode = trim((string)($_GET['paket'] ?? ''));
$materiSlug = trim((string)($_GET['materi'] ?? ''));
$mode = strtolower(trim((string)($_GET['mode'] ?? '')));
$autoprint = !empty($_GET['autoprint']);

if (!in_array($mode, ['soal', 'materi', 'gabungan'], true)) {
    if ($paketCode !== '' && $materiSlug !== '') {
        $mode = 'gabungan';
    } elseif ($paketCode !== '') {
        $mode = 'soal';
    } elseif ($materiSlug !== '') {
        $mode = 'materi';
    } else {
        http_response_code(400);
        exit('Parameter tidak lengkap. Gunakan ?mode=soal&paket=KODE, ?mode=materi&materi=SLUG, atau ?mode=gabungan&paket=KODE&materi=SLUG.');
    }
}

$paket = null;
$soal = [];
$materi = null;

if ($paketCode !== '') {
    $st = $pdo->prepare("SELECT * FROM packages WHERE code = ? AND status = 'published' LIMIT 1");
    $st->execute([$paketCode]);
    $paket = $st->fetch(PDO::FETCH_ASSOC) ?: null;
}

if ($materiSlug !== '') {
    $st = $pdo->prepare("SELECT * FROM contents WHERE slug = ? AND status = 'published' LIMIT 1");
    $st->execute([$materiSlug]);
    $materi = $st->fetch(PDO::FETCH_ASSOC) ?: null;
}

// Auto-resolve pasangan jika mode=gabungan atau untuk tombol pindah mode
if ($paket && !$materi && !empty($paket['intro_content_id'])) {
    $st = $pdo->prepare("SELECT * FROM contents WHERE id = ? AND status = 'published' LIMIT 1");
    $st->execute([(int)$paket['intro_content_id']]);
    $materi = $st->fetch(PDO::FETCH_ASSOC) ?: null;
}
if ($materi && !$paket) {
    $st = $pdo->prepare("SELECT * FROM packages WHERE intro_content_id = ? AND status = 'published' LIMIT 1");
    $st->execute([(int)$materi['id']]);
    $paket = $st->fetch(PDO::FETCH_ASSOC) ?: null;
}

if (($mode === 'soal' || $mode === 'gabungan') && $paket) {
    $st = $pdo->prepare("SELECT q.* FROM questions q JOIN package_questions pq ON pq.question_id = q.id WHERE pq.package_id = ? ORDER BY pq.question_number ASC");
    $st->execute([(int)$paket['id']]);
    $soal = $st->fetchAll(PDO::FETCH_ASSOC);
}

if ($mode === 'soal' && !$paket) {
    http_response_code(404);
    exit('Paket soal tidak ditemukan.');
}
if ($mode === 'materi' && !$materi) {
    http_response_code(404);
    exit('Materi tidak ditemukan.');
}
if ($mode === 'gabungan' && !$paket && !$materi) {
    http_response_code(404);
    exit('Konten tidak ditemukan.');
}

// Helper: cek apakah opsi PG cukup pendek untuk layout 2 kolom hemat kertas A4
function md_is_short_options(array $opts): bool {
    foreach ($opts as $opt) {
        if (preg_match('/<(svg|img|table|div|pre)/i', $opt)) {
            return false;
        }
        $plain = trim(strip_tags($opt));
        if (mb_strlen($plain) > 42) {
            return false;
        }
    }
    return count($opts) >= 4;
}

$judulDokumen = '';
$subLabel = '';
$backUrl = '/';
if ($mode === 'soal') {
    $judulDokumen = (string)$paket['name'];
    $subLabel = trim(((string)($paket['materi'] ?? '')) . (!empty($paket['submateri']) ? ' — ' . $paket['submateri'] : ''));
    $backUrl = 'paket.php?code=' . urlencode((string)$paket['code']);
} elseif ($mode === 'materi') {
    $judulDokumen = (string)$materi['title'];
    $subLabel = trim((string)($materi['materi'] ?? 'Materi Pembelajaran Matematika'));
    $backUrl = 'post.php?slug=' . urlencode((string)$materi['slug']);
} else {
    $judulDokumen = $materi ? (string)$materi['title'] : (string)$paket['name'];
    $subLabel = trim(((string)($paket['materi'] ?? ($materi['materi'] ?? ''))) . (!empty($paket['submateri']) ? ' — ' . $paket['submateri'] : ''));
    $backUrl = $paket ? 'paket.php?code=' . urlencode((string)$paket['code']) : 'post.php?slug=' . urlencode((string)$materi['slug']);
}

$namaFileSaran = ($mode === 'soal' ? 'LKPD-' : ($mode === 'materi' ? 'Materi-' : 'Modul-Lengkap-'))
    . preg_replace('/[^a-zA-Z0-9\-]+/', '-', strtolower($paket ? (string)$paket['code'] : (string)$materi['slug']));
$namaFileSaran = trim($namaFileSaran, '-');

$jumlahPg = 0;
$jumlahUraian = 0;
foreach ($soal as $q) {
    $hasOpt = false;
    for ($o = 1; $o <= 5; $o++) {
        if (trim((string)($q['pilihan_' . $o] ?? '')) !== '') {
            $hasOpt = true;
            break;
        }
    }
    if ($hasOpt) $jumlahPg++; else $jumlahUraian++;
}

$hasPaket = (bool)$paket;
$hasMateri = (bool)$materi;
$pCodeUrl = $paket ? urlencode((string)$paket['code']) : '';
$mSlugUrl = $materi ? urlencode((string)$materi['slug']) : '';
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<title><?= htmlspecialchars($namaFileSaran) ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/katex.min.css">
<script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/katex.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/contrib/auto-render.min.js" id="katex-auto"></script>
<style>
:root{
  --ink:#111827;
  --muted:#4b5563;
  --line:#cbd5e1;
  --primary:#1e3a8a;
  --accent:#2563eb;
  --soft:#f8fafc;
}

/* ===== PAGE & PRINT GEOMETRY (A4) ===== */
<?php if ($mode === 'soal'): ?>
@page{
  size: A4 portrait;
  margin: 12mm 13mm 14mm 13mm;
  @bottom-left{
    content: "mathdosman.my.id";
    font-family: Arial, Helvetica, sans-serif;
    font-size: 7.5pt;
    color: #6b7280;
  }
  @bottom-right{
    content: "Halaman " counter(page) " dari " counter(pages);
    font-family: Arial, Helvetica, sans-serif;
    font-size: 7.5pt;
    color: #6b7280;
  }
}
<?php else: ?>
@page{
  size: A4 portrait;
  margin: 15mm 15mm 16mm 15mm;
  @bottom-left{
    content: "MATHDOSMAN — mathdosman.my.id";
    font-family: Arial, Helvetica, sans-serif;
    font-size: 8pt;
    color: #64748b;
  }
  @bottom-right{
    content: "Halaman " counter(page) " / " counter(pages);
    font-family: Arial, Helvetica, sans-serif;
    font-size: 8pt;
    color: #64748b;
  }
}
<?php endif; ?>

*{box-sizing:border-box}
body{
  margin:0;
  background:#e2e8f0;
  color:var(--ink);
  font-family:"Times New Roman", Times, Georgia, serif;
  -webkit-print-color-adjust:exact;
  print-color-adjust:exact;
}

/* ===== FLOATING SCREEN TOOLBAR (HIDDEN ON PRINT) ===== */
.screen-toolbar{
  position:sticky;top:0;z-index:50;
  background:#0f172a;color:#fff;
  padding:10px 16px;
  display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;
  font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;
  font-size:13px;
  box-shadow:0 4px 16px rgba(15,23,42,.25);
}
.tb-group{display:flex;flex-wrap:wrap;align-items:center;gap:6px}
.tb-btn{
  display:inline-flex;align-items:center;gap:5px;
  padding:7px 13px;border-radius:999px;text-decoration:none;
  font-weight:700;font-size:12.5px;border:1px solid rgba(255,255,255,.22);
  color:#e2e8f0;background:transparent;cursor:pointer;
}
.tb-btn:hover{background:rgba(255,255,255,.12);color:#fff}
.tb-btn.active{background:#2563eb;border-color:#3b82f6;color:#fff}
.tb-btn.primary{background:#facc15;border-color:#eab308;color:#111827}
.tb-btn.primary:hover{background:#fde047}
.tb-input{
  background:#1e293b;border:1px solid #334155;color:#fff;
  border-radius:8px;padding:6px 10px;font-size:12px;width:190px;
}
.tb-input::placeholder{color:#94a3b8}

/* ===== A4 PAPER PREVIEW CONTAINER ===== */
.sheet{
  width:210mm;
  min-height:297mm;
  margin:18px auto 32px;
  background:#fff;
  padding:<?= $mode === 'soal' ? '12mm 13mm 14mm 13mm' : '15mm 15mm 16mm 15mm' ?>;
  box-shadow:0 12px 36px rgba(15,23,42,.18);
  border-radius:4px;
}

@media screen and (max-width:860px){
  .sheet{width:auto;min-height:auto;margin:10px;padding:16px}
}
@media print{
  body{background:#fff}
  .screen-toolbar{display:none !important}
  .sheet{width:auto;min-height:auto;margin:0;padding:0;box-shadow:none;border-radius:0}
}

/* =====================================================================
   MODE 1: LKPD FORMAL SIAP PAKAI GURU (HEMAT KERTAS A4)
   ===================================================================== */
.lkpd-doc{
  font-family:"Times New Roman", Times, Georgia, serif;
  font-size:10.5pt;
  line-height:1.42;
  color:#111827;
}
.lkpd-kop{
  border-bottom:2.5px double #111827;
  padding-bottom:6px;
  margin-bottom:8px;
  text-align:center;
}
.lkpd-school{
  font-family:Arial, Helvetica, sans-serif;
  font-size:10.5pt;
  font-weight:700;
  text-transform:uppercase;
  letter-spacing:.4px;
  color:#111827;
  margin:0 0 2px;
}
.lkpd-school.empty-line{color:#6b7280;font-weight:600;letter-spacing:0;text-transform:none}
.lkpd-title{
  font-family:Arial, Helvetica, sans-serif;
  font-size:12.5pt;
  font-weight:800;
  letter-spacing:.5px;
  text-transform:uppercase;
  margin:0;
}
.lkpd-topic{
  font-family:Arial, Helvetica, sans-serif;
  font-size:10.5pt;
  font-weight:700;
  color:#1f2937;
  margin:2px 0 0;
}

.lkpd-id-table{
  width:100%;
  border-collapse:collapse;
  margin-bottom:8px;
  font-family:Arial, Helvetica, sans-serif;
  font-size:9.2pt;
}
.lkpd-id-table td{
  border:1px solid #475569;
  padding:4px 7px;
  vertical-align:middle;
}
.lkpd-id-label{font-weight:700;width:13%;background:#f8fafc;white-space:nowrap}
.lkpd-id-val{width:37%}
.lkpd-nilai-box{width:14%;text-align:center;font-weight:700;background:#f8fafc;vertical-align:top !important}

.lkpd-instruksi{
  font-family:Arial, Helvetica, sans-serif;
  font-size:8.8pt;
  background:#f8fafc;
  border:1px solid #cbd5e1;
  border-left:3px solid #111827;
  padding:5px 8px;
  margin-bottom:9px;
  color:#1f2937;
}
.lkpd-instruksi strong{color:#111827}

.lkpd-item{
  padding:5.5px 0 6.5px;
  border-bottom:0.75px solid #e2e8f0;
  break-inside:avoid;
  page-break-inside:avoid;
}
.lkpd-item:last-child{border-bottom:none}
.lkpd-q-row{
  display:flex;
  align-items:flex-start;
  gap:6px;
}
.lkpd-num{
  font-weight:700;
  min-width:20px;
  flex-shrink:0;
}
.lkpd-body{flex:1;min-width:0}
.lkpd-body p{margin:0 0 4px}
.lkpd-body p:last-child{margin-bottom:0}
.lkpd-body figure{margin:5px 0 !important}
.lkpd-body svg,.lkpd-body img{width:auto;height:auto;max-width:72%;max-height:175px;object-fit:contain;display:block;margin:4px auto}

/* Pilihan Ganda: 2 kolom otomatis untuk opsi pendek agar hemat kertas A4 */
.lkpd-opts{
  margin:4px 0 0 26px;
  display:grid;
  grid-template-columns:1fr;
  gap:2px 14px;
}
.lkpd-opts.cols-2{
  grid-template-columns:repeat(2, minmax(0, 1fr));
}
.lkpd-opt{
  display:flex;
  align-items:baseline;
  gap:5px;
}
.lkpd-opt-key{font-weight:700;flex-shrink:0}
.lkpd-opt-val p{margin:0;display:inline}

/* Ruang kerja ringkas untuk soal Uraian */
.lkpd-answer-lines{
  margin:6px 0 2px 26px;
}
.lkpd-answer-line{
  height:18px;
  border-bottom:0.75px dotted #94a3b8;
}

.lkpd-footer-note{
  margin-top:10px;
  padding-top:5px;
  border-top:0.75px solid #cbd5e1;
  display:flex;
  justify-content:space-between;
  align-items:center;
  font-family:Arial, Helvetica, sans-serif;
  font-size:7.5pt;
  color:#6b7280;
}

/* =====================================================================
   MODE 2 & 3: MODUL MATERI & GABUNGAN (ELEGAN & MUDAH DIPELAJARI)
   ===================================================================== */
.modul-doc{
  font-family:Georgia, "Times New Roman", serif;
  font-size:10.8pt;
  line-height:1.58;
  color:#0f172a;
}
.modul-banner{
  background:linear-gradient(135deg,#0f172a 0%,#1e3a8a 60%,#2563eb 100%);
  color:#fff;
  padding:14px 18px;
  border-radius:10px;
  margin-bottom:16px;
}
.modul-badge{
  display:inline-block;
  font-family:Arial, Helvetica, sans-serif;
  font-size:8pt;
  font-weight:700;
  text-transform:uppercase;
  letter-spacing:.6px;
  background:rgba(255,255,255,.18);
  padding:3px 9px;
  border-radius:999px;
  margin-bottom:6px;
}
.modul-banner h1{
  font-family:Arial, Helvetica, sans-serif;
  font-size:16.5pt;
  line-height:1.25;
  margin:0 0 4px;
  font-weight:800;
}
.modul-banner .sub{
  font-family:Arial, Helvetica, sans-serif;
  font-size:9pt;
  opacity:.9;
  margin:0;
}
.modul-content h2{
  font-family:Arial, Helvetica, sans-serif;
  font-size:12.5pt;
  color:#1e3a8a;
  border-left:4px solid #2563eb;
  background:#eff6ff;
  padding:5px 10px;
  border-radius:0 6px 6px 0;
  margin:18px 0 8px;
  break-after:avoid;
  page-break-after:avoid;
}
.modul-content h3{
  font-family:Arial, Helvetica, sans-serif;
  font-size:11pt;
  color:#0f172a;
  margin:14px 0 6px;
  break-after:avoid;
  page-break-after:avoid;
}
.modul-content p{margin:0 0 8px;text-align:justify}
.modul-content ul,.modul-content ol{margin:4px 0 10px;padding-left:20px}
.modul-content li{margin-bottom:3px}
.modul-content blockquote,.modul-content .alert,.modul-content .card{
  background:#f8fafc;
  border:1px solid #cbd5e1;
  border-left:4px solid #2563eb;
  border-radius:6px;
  padding:9px 12px;
  margin:10px 0;
  break-inside:avoid;
  page-break-inside:avoid;
}
.modul-content table{
  width:100%;
  border-collapse:collapse;
  margin:10px 0;
  font-size:9.8pt;
  break-inside:avoid;
}
.modul-content th,.modul-content td{
  border:1px solid #cbd5e1;
  padding:6px 8px;
}
.modul-content th{background:#eff6ff;color:#1e3a8a;font-family:Arial,sans-serif;text-align:left}
.modul-content svg,.modul-content img{width:auto;height:auto;max-width:85%;max-height:260px;object-fit:contain;display:block;margin:8px auto}

.section-divider{
  display:block;
  page-break-before:always;
  break-before:page;
  padding-top:0;
}
.sheet.sheet-lkpd{
  padding:12mm 13mm 14mm 13mm;
  page-break-before:always;
  break-before:page;
}
@media print{
  .sheet.sheet-lkpd{
    padding:0;
    margin:0;
    page-break-before:always !important;
    break-before:page !important;
  }
}

.modul-footer{
  margin-top:18px;
  padding-top:8px;
  border-top:1.5px solid #2563eb;
  display:flex;
  justify-content:space-between;
  font-family:Arial, Helvetica, sans-serif;
  font-size:8.2pt;
  color:#475569;
}

/* KaTeX print polish */
.katex{font-size:1.02em}
.katex-display{margin:6px 0 !important;overflow-x:visible !important}
</style>
</head>
<body>

<!-- TOOLBAR LAYAR (OTOMATIS HILANG SAAT DICETAK / SIMPAN PDF) -->
<div class="screen-toolbar" role="region" aria-label="Kontrol cetak PDF">
  <div class="tb-group">
    <a class="tb-btn" href="<?= htmlspecialchars($backUrl) ?>">&larr; Kembali</a>
    <?php if ($hasPaket): ?>
      <a class="tb-btn <?= $mode === 'soal' ? 'active' : '' ?>" href="pdf_cetak.php?mode=soal&amp;paket=<?= $pCodeUrl ?>">📄 LKPD Soal</a>
    <?php endif; ?>
    <?php if ($hasMateri): ?>
      <a class="tb-btn <?= $mode === 'materi' ? 'active' : '' ?>" href="pdf_cetak.php?mode=materi&amp;materi=<?= $mSlugUrl ?>">📘 Materi Saja</a>
    <?php endif; ?>
    <?php if ($hasPaket && $hasMateri): ?>
      <a class="tb-btn <?= $mode === 'gabungan' ? 'active' : '' ?>" href="pdf_cetak.php?mode=gabungan&amp;paket=<?= $pCodeUrl ?>&amp;materi=<?= $mSlugUrl ?>">📚 Materi + Soal</a>
    <?php endif; ?>
  </div>
  <div class="tb-group">
    <?php if ($mode === 'soal' || $mode === 'gabungan'): ?>
      <input type="text" id="input-sekolah" class="tb-input" placeholder="Nama Sekolah (opsional untuk LKPD)" aria-label="Nama Sekolah untuk kop LKPD">
    <?php endif; ?>
    <button type="button" id="btn-print" class="tb-btn primary">🖨️ Simpan PDF / Cetak A4</button>
  </div>
</div>

<main>
<?php if ($mode === 'materi' || $mode === 'gabungan'): ?>
<div class="sheet">
  <article class="modul-doc">
    <header class="modul-banner">
      <div class="modul-badge"><?= $mode === 'gabungan' ? 'Bagian I · Modul Materi Pembelajaran' : 'Modul Materi Pembelajaran' ?></div>
      <h1><?= htmlspecialchars($judulDokumen) ?></h1>
      <p class="sub"><?= htmlspecialchars($subLabel ?: 'Matematika Terstruktur — MathDosman') ?></p>
    </header>

    <section class="modul-content">
      <?= $materi ? $materi['content_html'] : '' ?>
    </section>

    <footer class="modul-footer">
      <span><strong>MATHDOSMAN</strong> — Portal Edukasi Matematika</span>
      <span>Materi &amp; latihan interaktif lengkap di <strong>mathdosman.my.id</strong></span>
    </footer>
  </article>
</div>
<?php endif; ?>

<?php if ($mode === 'soal' || $mode === 'gabungan'): ?>
<div class="sheet <?= $mode === 'gabungan' ? 'sheet-lkpd' : '' ?>">
  <section class="lkpd-doc">
    <header class="lkpd-kop">
      <p class="lkpd-school empty-line" id="kop-sekolah">Satuan Pendidikan: ........................................................................</p>
      <h1 class="lkpd-title">LEMBAR KERJA PESERTA DIDIK (LKPD)</h1>
      <p class="lkpd-topic"><?= htmlspecialchars((string)$paket['name']) ?></p>
    </header>

    <table class="lkpd-id-table" aria-label="Identitas peserta didik">
      <tr>
        <td class="lkpd-id-label">Nama</td>
        <td class="lkpd-id-val">: ..............................................................</td>
        <td class="lkpd-id-label">Kelas / No</td>
        <td style="width:23%">: ................ / ........</td>
        <td class="lkpd-nilai-box" rowspan="2">Nilai<br><br></td>
      </tr>
      <tr>
        <td class="lkpd-id-label">Mata Pelajaran</td>
        <td class="lkpd-id-val">: Matematika<?= $subLabel ? ' (' . htmlspecialchars($subLabel) . ')' : '' ?></td>
        <td class="lkpd-id-label">Tanggal</td>
        <td>: ............................</td>
      </tr>
    </table>

    <div class="lkpd-instruksi">
      <strong>Petunjuk:</strong>
      <?php if ($jumlahPg > 0 && $jumlahUraian === 0): ?>
        Bacalah setiap soal dengan teliti, kemudian berilah tanda silang (<strong>&times;</strong>) pada satu pilihan jawaban (A, B, C, D, atau E) yang paling tepat. (Total: <?= count($soal) ?> soal).
      <?php elseif ($jumlahUraian > 0 && $jumlahPg === 0): ?>
        Kerjakan setiap soal uraian berikut dengan langkah penyelesaian yang jelas, sistematis, dan rapi pada ruang yang tersedia atau lembar jawaban terpisah. (Total: <?= count($soal) ?> soal).
      <?php else: ?>
        Kerjakan seluruh soal berikut dengan teliti sesuai petunjuk pada masing-masing tipe soal (<?= $jumlahPg ?> Pilihan Ganda, <?= $jumlahUraian ?> Uraian).
      <?php endif; ?>
    </div>

    <div class="lkpd-questions">
      <?php foreach ($soal as $i => $q): ?>
        <?php
          $opts = [];
          for ($o = 1; $o <= 5; $o++) {
              $val = trim((string)($q['pilihan_' . $o] ?? ''));
              if ($val !== '') {
                  $opts[$o] = $val;
              }
          }
          $isShort = !empty($opts) && md_is_short_options($opts);
        ?>
        <div class="lkpd-item">
          <div class="lkpd-q-row">
            <span class="lkpd-num"><?= $i + 1 ?>.</span>
            <div class="lkpd-body"><?= $q['pertanyaan'] ?></div>
          </div>

          <?php if (!empty($opts)): ?>
            <div class="lkpd-opts <?= $isShort ? 'cols-2' : '' ?>">
              <?php foreach ($opts as $idx => $optHtml): ?>
                <div class="lkpd-opt">
                  <span class="lkpd-opt-key"><?= chr(64 + $idx) ?>.</span>
                  <div class="lkpd-opt-val"><?= $optHtml ?></div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div class="lkpd-answer-lines" aria-label="Ruang jawaban uraian">
              <div class="lkpd-answer-line"></div>
              <div class="lkpd-answer-line"></div>
              <div class="lkpd-answer-line"></div>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>

    <footer class="lkpd-footer-note">
      <span>Sumber soal: mathdosman.my.id</span>
      <span>Pembahasan &amp; kunci jawaban tersedia online di mathdosman.my.id</span>
    </footer>
  </section>
</div>
<?php endif; ?>
</main>

<script>
// Simpan & terapkan nama sekolah opsional untuk guru (localStorage)
const schoolInput = document.getElementById('input-sekolah');
const schoolKop = document.getElementById('kop-sekolah');
if (schoolInput && schoolKop) {
  const saved = localStorage.getItem('mathdosman_lkpd_school') || '';
  if (saved) {
    schoolInput.value = saved;
    schoolKop.textContent = saved;
    schoolKop.classList.remove('empty-line');
  }
  schoolInput.addEventListener('input', () => {
    const val = schoolInput.value.trim();
    localStorage.setItem('mathdosman_lkpd_school', val);
    if (val) {
      schoolKop.textContent = val;
      schoolKop.classList.remove('empty-line');
    } else {
      schoolKop.textContent = 'Satuan Pendidikan: ........................................................................';
      schoolKop.classList.add('empty-line');
    }
  });
}

document.getElementById('btn-print').addEventListener('click', () => window.print());

function fixSvgAspectRatios() {
  document.querySelectorAll('.sheet svg').forEach(svg => {
    svg.setAttribute('preserveAspectRatio', 'xMidYMid meet');
    const vb = svg.viewBox && svg.viewBox.baseVal;
    const vbW = (vb && vb.width > 0) ? vb.width : parseFloat(svg.getAttribute('width') || '0');
    const vbH = (vb && vb.height > 0) ? vb.height : parseFloat(svg.getAttribute('height') || '0');
    if (vbW > 0 && vbH > 0) {
      const inLkpd = !!svg.closest('.lkpd-doc');
      const maxH = inLkpd ? 175 : 260;
      const maxW = inLkpd ? 360 : 480;
      const scale = Math.min(1, maxH / vbH, maxW / vbW);
      svg.style.width = Math.round(vbW * scale) + 'px';
      svg.style.height = Math.round(vbH * scale) + 'px';
      svg.style.maxWidth = '100%';
      svg.style.maxHeight = 'none';
    }
  });
}

function renderAllMath() {
  fixSvgAspectRatios();
  if (typeof renderMathInElement === 'function') {
    renderMathInElement(document.body, {
      delimiters: [
        { left: '$$', right: '$$', display: true },
        { left: '\\[', right: '\\]', display: true },
        { left: '\\(', right: '\\)', display: false },
        { left: '$', right: '$', display: false }
      ],
      throwOnError: false
    });
  }
  document.title = <?= json_encode($namaFileSaran) ?>;
  <?php if ($autoprint): ?>
  setTimeout(() => window.print(), 450);
  <?php endif; ?>
}

window.addEventListener('load', renderAllMath);
</script>
</body>
</html>
