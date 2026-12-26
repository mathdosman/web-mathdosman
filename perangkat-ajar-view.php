<?php
/**
 * perangkat-ajar-view.php
 * Pratinjau A4 Formal, Editor Kop & Identitas Sekolah Langsung,
 * serta Ekspor 1-Klik ke PDF A4 (via Chrome Headless) & Microsoft Word (.doc).
 */

require_once __DIR__ . '/perangkat-ajar/data/registry.php';

$slug = preg_replace('/[^a-zA-Z0-9\-_]/', '', (string)($_GET['slug'] ?? ''));
$doc = pa_find_doc($slug);
if (!$doc) {
    http_response_code(404);
    exit('Dokumen perangkat ajar tidak ditemukan.');
}

$profile = pa_default_profile();
$isRenderMode = false;

// Jika dipanggil oleh Chrome Headless dengan token profil sementara dari perangkat-ajar-pdf.php
$token = preg_replace('/[^a-zA-Z0-9]/', '', (string)($_GET['ptoken'] ?? ''));
if ($token !== '') {
    $profFile = '/tmp/pa-prof-' . $token . '.json';
    if (is_file($profFile)) {
        $raw = @file_get_contents($profFile);
        $decoded = $raw ? json_decode($raw, true) : null;
        if (is_array($decoded)) {
            foreach ($profile as $k => $v) {
                if (isset($decoded[$k]) && is_string($decoded[$k])) {
                    $profile[$k] = $decoded[$k];
                }
            }
        }
        $isRenderMode = true;
    }
}

$docTypes = pa_get_doc_types();
$typeInfo = $docTypes[$doc['type']] ?? ['label' => 'Perangkat Ajar', 'icon' => '📄'];
$relatedBank = pa_get_related_bank_soal($doc);
$safeFileBase = preg_replace('/[^a-zA-Z0-9\-]+/', '-', (string)$doc['slug']);
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<title><?= htmlspecialchars((string)$doc['title']) ?> | Perangkat Ajar MathDosman</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/katex.min.css">
<script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/katex.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/contrib/auto-render.min.js"></script>
<style>
@page{
  size: A4 portrait;
  margin: 14mm 14mm 15mm 14mm;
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
*{box-sizing:border-box}
body{
  margin:0;
  background:#e2e8f0;
  color:#111827;
  font-family:"Times New Roman", Times, Georgia, serif;
  -webkit-print-color-adjust:exact;
  print-color-adjust:exact;
}

/* TOOLBAR LAYAR */
.pa-toolbar{
  position:sticky;top:0;z-index:100;
  background:#0f172a;color:#fff;
  padding:10px 16px;
  display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:8px;
  font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;font-size:13px;
  box-shadow:0 4px 16px rgba(15,23,42,.28);
}
.pa-tb-group{display:flex;flex-wrap:wrap;align-items:center;gap:6px}
.pa-btn{
  display:inline-flex;align-items:center;gap:5px;padding:7px 14px;border-radius:999px;
  font-weight:700;font-size:12.5px;border:1px solid rgba(255,255,255,.22);
  color:#e2e8f0;background:transparent;text-decoration:none;cursor:pointer;
}
.pa-btn:hover{background:rgba(255,255,255,.12);color:#fff}
.pa-btn-pdf{background:#dc2626;border-color:#dc2626;color:#fff}
.pa-btn-pdf:hover{background:#b91c1c}
.pa-btn-word{background:#2563eb;border-color:#2563eb;color:#fff}
.pa-btn-word:hover{background:#1d4ed8}
.pa-btn-edit{background:#facc15;border-color:#eab308;color:#111827}
.pa-btn-edit:hover{background:#fde047;color:#111827}

/* DRAWER EDITOR IDENTITAS */
.pa-editor-panel{
  max-width:210mm;margin:14px auto 0;background:#fff;border:1px solid #cbd5e1;
  border-radius:12px;padding:16px 18px;
  font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;font-size:13px;
  box-shadow:0 8px 24px rgba(15,23,42,.1);
}
.pa-editor-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:10px}
.pa-editor-panel label{display:block;font-weight:700;font-size:11.5px;color:#334155;margin-bottom:3px}
.pa-editor-panel input[type="text"],.pa-editor-panel input[type="file"]{
  width:100%;padding:7px 9px;border:1px solid #cbd5e1;border-radius:8px;font-size:12.5px;
}

/* KERTAS A4 FORMAL */
.pa-sheet{
  width:210mm;min-height:297mm;margin:16px auto 34px;background:#fff;
  padding:14mm 14mm 15mm 14mm;
  box-shadow:0 12px 36px rgba(15,23,42,.18);border-radius:4px;
  font-size:10.5pt;line-height:1.45;
}
@media screen and (max-width:860px){
  .pa-toolbar{padding:8px 10px;gap:6px}
  .pa-btn{padding:6px 11px;font-size:12px}
  .pa-editor-panel{margin:10px 10px 0;padding:12px 14px}
  .pa-sheet{width:auto;min-height:auto;margin:10px;padding:14px;overflow-x:auto}
}
@media print{
  body{background:#fff}
  .pa-toolbar,.pa-editor-panel{display:none !important}
  .pa-sheet{width:auto;min-height:auto;margin:0;padding:0;box-shadow:none;border-radius:0}
}

/* KOP SURAT FORMAL 2 GARIS GANDA */
.pa-kop{
  display:flex;align-items:center;justify-content:space-between;gap:10px;
  border-bottom:3px double #111827;padding-bottom:8px;margin-bottom:12px;
}
.pa-kop-logo{width:58px;height:58px;object-fit:contain;flex:none}
.pa-kop-logo.hidden{display:none}
.pa-kop-center{flex:1;text-align:center}
.pa-kop-instansi{font-family:Arial,Helvetica,sans-serif;font-size:10pt;font-weight:700;text-transform:uppercase;margin:0;letter-spacing:.3px}
.pa-kop-sekolah{font-family:Arial,Helvetica,sans-serif;font-size:13pt;font-weight:800;text-transform:uppercase;margin:2px 0;letter-spacing:.4px}
.pa-kop-alamat{font-family:Arial,Helvetica,sans-serif;font-size:8.2pt;color:#374151;margin:0}

.pa-doc-header{text-align:center;margin-bottom:10px}
.pa-doc-title{font-family:Arial,Helvetica,sans-serif;font-size:12pt;font-weight:800;text-transform:uppercase;margin:0 0 2px}
.pa-doc-sub{font-family:Arial,Helvetica,sans-serif;font-size:9.5pt;color:#374151;margin:0}

.pa-meta-strip{
  width:100%;border-collapse:collapse;margin-bottom:10px;
  font-family:Arial,Helvetica,sans-serif;font-size:9pt;
}
.pa-meta-strip td{border:1px solid #64748b;padding:4px 7px}
.pa-meta-strip td.lbl{background:#f8fafc;font-weight:700;width:16%}

/* KONTEN DOKUMEN */
.pa-sec{
  font-family:Arial,Helvetica,sans-serif;font-size:10.5pt;font-weight:800;
  color:#0f172a;background:#f1f5f9;border-left:4px solid #1e3a8a;
  padding:4px 8px;margin:12px 0 6px;
  break-after:avoid;page-break-after:avoid;
}
.pa-table{width:100%;border-collapse:collapse;margin:6px 0 10px;font-size:9.3pt}
.pa-table thead{display:table-header-group}
.pa-table th,.pa-table td{border:1px solid #475569;padding:4.5px 6px;vertical-align:top}
.pa-table th{background:#e2e8f0;font-family:Arial,Helvetica,sans-serif;font-weight:700;text-align:center}
.pa-table-compact{font-size:8.2pt}
.pa-table-compact th,.pa-table-compact td{padding:3px 3px}
.pa-row-total td{background:#f8fafc}
.pa-row-grand td{background:#e0f2fe}
.pa-box{
  background:#f8fafc;border:1px solid #94a3b8;border-left:3.5px solid #1e3a8a;
  padding:7px 10px;border-radius:4px;margin:7px 0;
  break-inside:avoid;page-break-inside:avoid;
}
.pa-q-list{margin:4px 0 8px 18px;padding:0}
.pa-q-list li{margin-bottom:6px;break-inside:avoid;page-break-inside:avoid}
.pa-intro-note{
  font-family:Arial,Helvetica,sans-serif;font-size:8.6pt;font-style:italic;
  color:#475569;margin:0 0 6px;line-height:1.4;
}
.pa-page-break{
  page-break-before:always;break-before:page;
  margin:18px 0 12px;
  border-top:1.5px dashed #94a3b8;
  position:relative;
  height:14px;
}
.pa-page-break::after{
  content:"Halaman Baru (A4)";
  position:absolute;top:-9px;left:50%;transform:translateX(-50%);
  background:#fff;padding:0 10px;
  font-family:Arial,Helvetica,sans-serif;font-size:7.8pt;font-weight:700;color:#64748b;
  letter-spacing:.4px;text-transform:uppercase;
}
@media print{
  .pa-page-break{margin:0;border:none;height:0}
  .pa-page-break::after{display:none !important;content:none}
}
.text-center{text-align:center}
.text-start{text-align:left}
.text-end{text-align:right}
.small{font-size:8.5pt}

/* BLOK TANDA TANGAN RESMI + ANTI-ORPHAN BUNDLE */
.pa-signature-bundle{
  break-inside:avoid;page-break-inside:avoid;
}
.pa-ttd{
  width:100%;border-collapse:collapse;margin-top:12px;
  font-family:"Times New Roman", Times, serif;font-size:10.2pt;
  break-inside:avoid;page-break-inside:avoid;
}
.pa-ttd td{width:50%;vertical-align:top;padding:3px 12px}
.pa-ttd-space{height:46px}

.pa-footer-small{
  margin-top:12px;padding-top:4px;border-top:0.75px solid #cbd5e1;
  display:flex;justify-content:space-between;
  font-family:Arial,Helvetica,sans-serif;font-size:7.5pt;color:#6b7280;
}
</style>
</head>
<body>

<?php if (!$isRenderMode): ?>
<div class="pa-toolbar" role="region" aria-label="Kontrol Perangkat Ajar">
  <div class="pa-tb-group">
    <a class="pa-btn" href="perangkat-ajar.php">&larr; Semua Perangkat Ajar</a>
    <button type="button" id="btnToggleEditor" class="pa-btn pa-btn-edit">🏫 Ganti Kop &amp; Identitas Sekolah</button>
    <?php if ($relatedBank): ?>
      <a class="pa-btn" href="<?= htmlspecialchars($relatedBank['url']) ?>" target="_blank" rel="noopener">📚 <?= htmlspecialchars($relatedBank['label']) ?></a>
    <?php endif; ?>
  </div>
  <div class="pa-tb-group">
    <button type="button" id="btnDownloadPdf" class="pa-btn pa-btn-pdf">⬇️ Unduh PDF A4</button>
    <button type="button" id="btnDownloadWord" class="pa-btn pa-btn-word">📝 Unduh Word (.doc)</button>
  </div>
</div>

<!-- FORM EDIT KOP LANGSUNG (TERSEMBUNYI SAAT PRINT / RENDER PDF) -->
<div class="pa-editor-panel" id="editorPanel" style="display:none">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
    <strong>🏫 Edit Kop Surat &amp; Identitas Sekolah (Langsung Berubah &amp; Tersimpan Otomatis)</strong>
    <button type="button" id="btnCloseEditor" style="border:1px solid #cbd5e1;background:#f8fafc;border-radius:999px;padding:3px 10px;cursor:pointer;font-weight:700">Tutup ✕</button>
  </div>
  <div class="pa-editor-grid">
    <div><label for="ed_instansi">Dinas / Yayasan</label><input type="text" id="ed_instansi"></div>
    <div><label for="ed_nama_sekolah">Nama Sekolah</label><input type="text" id="ed_nama_sekolah"></div>
    <div><label for="ed_alamat_sekolah">Alamat &amp; Kontak Sekolah</label><input type="text" id="ed_alamat_sekolah"></div>
    <div><label for="ed_tahun_ajaran">Tahun Ajaran</label><input type="text" id="ed_tahun_ajaran"></div>
    <div><label for="ed_semester">Semester</label><input type="text" id="ed_semester"></div>
    <div><label for="ed_nama_guru">Nama Guru Mapel</label><input type="text" id="ed_nama_guru"></div>
    <div><label for="ed_nip_guru">NIP / NUPTK Guru</label><input type="text" id="ed_nip_guru"></div>
    <div><label for="ed_nama_kepsek">Nama Kepala Sekolah</label><input type="text" id="ed_nama_kepsek"></div>
    <div><label for="ed_nip_kepsek">NIP Kepala Sekolah</label><input type="text" id="ed_nip_kepsek"></div>
    <div><label for="ed_kota">Kota / Kabupaten</label><input type="text" id="ed_kota"></div>
    <div><label for="ed_tanggal">Tanggal TTD</label><input type="text" id="ed_tanggal"></div>
    <div><label for="ed_logo_kiri">Upload Logo Kiri</label><input type="file" id="ed_logo_kiri" accept="image/png,image/jpeg,image/webp"></div>
    <div><label for="ed_logo_kanan">Upload Logo Kanan</label><input type="file" id="ed_logo_kanan" accept="image/png,image/jpeg,image/webp"></div>
  </div>
</div>

<!-- FORM HIDDEN UNTUK POST DIRECT DOWNLOAD PDF -->
<form id="pdfPostForm" method="post" action="perangkat-ajar-pdf.php" style="display:none">
  <input type="hidden" name="slug" value="<?= htmlspecialchars((string)$doc['slug']) ?>">
  <input type="hidden" name="profile_json" id="pdfProfileJson" value="">
</form>
<?php endif; ?>

<main class="pa-sheet" id="printableDoc">
  <!-- KOP SURAT FORMAL -->
  <header class="pa-kop">
    <img id="doc_logo_kiri" class="pa-kop-logo <?= empty($profile['logo_kiri']) ? 'hidden' : '' ?>" src="<?= htmlspecialchars($profile['logo_kiri']) ?>" alt="Logo Instansi">
    <div class="pa-kop-center">
      <p class="pa-kop-instansi" id="doc_instansi"><?= htmlspecialchars($profile['instansi']) ?></p>
      <p class="pa-kop-sekolah" id="doc_nama_sekolah"><?= htmlspecialchars($profile['nama_sekolah']) ?></p>
      <p class="pa-kop-alamat" id="doc_alamat_sekolah"><?= htmlspecialchars($profile['alamat_sekolah']) ?></p>
    </div>
    <img id="doc_logo_kanan" class="pa-kop-logo <?= empty($profile['logo_kanan']) ? 'hidden' : '' ?>" src="<?= htmlspecialchars($profile['logo_kanan']) ?>" alt="Logo Sekolah">
  </header>

  <div class="pa-doc-header">
    <h1 class="pa-doc-title"><?= htmlspecialchars((string)$doc['title']) ?></h1>
    <p class="pa-doc-sub"><?= htmlspecialchars((string)$doc['subtitle']) ?></p>
  </div>

  <table class="pa-meta-strip">
    <tr>
      <td class="lbl">Mata Pelajaran</td>
      <td>Matematika (<?= htmlspecialchars((string)$doc['jalur']) ?>)</td>
      <td class="lbl">Tahun Ajaran</td>
      <td id="doc_tahun_ajaran"><?= htmlspecialchars($profile['tahun_ajaran']) ?></td>
    </tr>
    <tr>
      <td class="lbl">Kelas / Fase</td>
      <td>Kelas <?= htmlspecialchars((string)$doc['kelas']) ?> / <?= htmlspecialchars((string)$doc['fase']) ?></td>
      <td class="lbl">Semester / JP</td>
      <td><span id="doc_semester"><?= htmlspecialchars($profile['semester'] ?: (string)$doc['semester']) ?></span> &middot; <?= htmlspecialchars((string)$doc['jp']) ?></td>
    </tr>
  </table>

  <div id="docBodyContent">
    <?= $doc['body_html'] ?>
  </div>

  <?php if (!empty($doc['show_signature'])): ?>
  <div id="signatureBundle" class="pa-signature-bundle">
    <div id="signatureLeadSlot"></div>
    <table class="pa-ttd">
      <tr>
        <td>
          Mengetahui,<br>
          Kepala Sekolah<br>
          <div class="pa-ttd-space"></div>
          <strong><u id="doc_nama_kepsek"><?= htmlspecialchars($profile['nama_kepsek']) ?></u></strong><br>
          NIP. <span id="doc_nip_kepsek"><?= htmlspecialchars($profile['nip_kepsek']) ?></span>
        </td>
        <td>
          <span id="doc_kota"><?= htmlspecialchars($profile['kota']) ?></span>, <span id="doc_tanggal"><?= htmlspecialchars($profile['tanggal']) ?></span><br>
          Guru Mata Pelajaran<br>
          <div class="pa-ttd-space"></div>
          <strong><u id="doc_nama_guru"><?= htmlspecialchars($profile['nama_guru']) ?></u></strong><br>
          NIP. <span id="doc_nip_guru"><?= htmlspecialchars($profile['nip_guru']) ?></span>
        </td>
      </tr>
    </table>
    <footer class="pa-footer-small">
      <span>Perangkat Ajar Kurikulum Merdeka &amp; STEM</span>
      <span>Sumber: mathdosman.my.id</span>
    </footer>
  </div>
  <?php else: ?>
  <footer class="pa-footer-small">
    <span>Perangkat Ajar Kurikulum Merdeka &amp; STEM</span>
    <span>Sumber: mathdosman.my.id</span>
  </footer>
  <?php endif; ?>
</main>

<script>
const IS_RENDER = <?= $isRenderMode ? 'true' : 'false' ?>;
const PA_KEY = 'mathdosman_school_profile_v1';
const PA_DEFAULT = <?= json_encode($profile, JSON_UNESCAPED_UNICODE) ?>;
const FILE_BASE = <?= json_encode($safeFileBase) ?>;
const TEXT_FIELDS = ['instansi','nama_sekolah','alamat_sekolah','tahun_ajaran','semester','nama_guru','nip_guru','nama_kepsek','nip_kepsek','kota','tanggal'];

function getProfile() {
  if (IS_RENDER) return Object.assign({}, PA_DEFAULT);
  try {
    return Object.assign({}, PA_DEFAULT, JSON.parse(localStorage.getItem(PA_KEY) || '{}'));
  } catch (e) {
    return Object.assign({}, PA_DEFAULT);
  }
}

function applyProfileToDoc(p) {
  TEXT_FIELDS.forEach(k => {
    const el = document.getElementById('doc_' + k);
    if (el) el.textContent = p[k] || PA_DEFAULT[k] || '';
    const ed = document.getElementById('ed_' + k);
    if (ed && document.activeElement !== ed) ed.value = p[k] || '';
  });
  ['logo_kiri', 'logo_kanan'].forEach(k => {
    const img = document.getElementById('doc_' + k);
    if (!img) return;
    if (p[k]) {
      img.src = p[k];
      img.classList.remove('hidden');
    } else {
      img.classList.add('hidden');
    }
  });
}

if (!IS_RENDER) {
  const cur = getProfile();
  applyProfileToDoc(cur);

  const panel = document.getElementById('editorPanel');
  document.getElementById('btnToggleEditor').addEventListener('click', () => {
    panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
  });
  document.getElementById('btnCloseEditor').addEventListener('click', () => {
    panel.style.display = 'none';
  });

  TEXT_FIELDS.forEach(k => {
    const ed = document.getElementById('ed_' + k);
    if (!ed) return;
    ed.addEventListener('input', () => {
      const p = getProfile();
      p[k] = ed.value;
      localStorage.setItem(PA_KEY, JSON.stringify(p));
      applyProfileToDoc(p);
    });
  });

  function bindLogoUpload(inputId, key) {
    const inp = document.getElementById(inputId);
    if (!inp) return;
    inp.addEventListener('change', () => {
      const f = inp.files && inp.files[0];
      if (!f) return;
      const reader = new FileReader();
      reader.onload = ev => {
        const img = new Image();
        img.onload = () => {
          const maxDim = 110;
          const scale = Math.min(1, maxDim / Math.max(img.width, img.height));
          const c = document.createElement('canvas');
          c.width = Math.max(1, Math.round(img.width * scale));
          c.height = Math.max(1, Math.round(img.height * scale));
          c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
          const p = getProfile();
          p[key] = c.toDataURL('image/png');
          localStorage.setItem(PA_KEY, JSON.stringify(p));
          applyProfileToDoc(p);
        };
        img.src = ev.target.result;
      };
      reader.readAsDataURL(f);
    });
  }
  bindLogoUpload('ed_logo_kiri', 'logo_kiri');
  bindLogoUpload('ed_logo_kanan', 'logo_kanan');

  // 1. DIRECT DOWNLOAD PDF A4 VIA CHROME HEADLESS SERVER
  document.getElementById('btnDownloadPdf').addEventListener('click', () => {
    const btn = document.getElementById('btnDownloadPdf');
    const orig = btn.textContent;
    btn.textContent = '⏳ Menyiapkan PDF...';
    btn.disabled = true;
    document.getElementById('pdfProfileJson').value = JSON.stringify(getProfile());
    document.getElementById('pdfPostForm').submit();
    setTimeout(() => { btn.textContent = orig; btn.disabled = false; }, 3500);
  });

  // 2. DIRECT DOWNLOAD MICROSOFT WORD (.doc) SIAP EDIT
  document.getElementById('btnDownloadWord').addEventListener('click', () => {
    const clone = document.getElementById('printableDoc').cloneNode(true);
    // Ubah KaTeX menjadi teks matematika bersih agar rapi saat dibuka di MS Word
    clone.querySelectorAll('.katex').forEach(k => {
      const ann = k.querySelector('annotation[encoding="application/x-tex"]');
      let tex = ann ? ann.textContent : k.textContent;
      tex = tex
        .replace(/\\dfrac\{([^}]*)\}\{([^}]*)\}/g, '($1)/($2)')
        .replace(/\\frac\{([^}]*)\}\{([^}]*)\}/g, '($1)/($2)')
        .replace(/\\sqrt\[([^\]]*)\]\{([^}]*)\}/g, '$1√($2)')
        .replace(/\\sqrt\{([^}]*)\}/g, '√($1)')
        .replace(/\\text\{([^}]*)\}/g, '$1')
        .replace(/\\cdot/g, '·').replace(/\\times/g, '×').replace(/\\neq/g, '≠')
        .replace(/\\ge/g, '≥').replace(/\\le/g, '≤').replace(/\\iff/g, '⇔')
        .replace(/\\Rightarrow/g, '⇒').replace(/\\left|\\right/g, '')
        .replace(/\\log/g, 'log').replace(/\\sin/g, 'sin').replace(/\\cos/g, 'cos').replace(/\\tan/g, 'tan')
        .replace(/[{}]/g, '');
      const span = document.createElement('span');
      span.style.fontFamily = '"Cambria Math","Times New Roman",serif';
      span.textContent = tex;
      k.replaceWith(span);
    });
    clone.querySelectorAll('.hidden').forEach(el => el.remove());

    const wordHtml = `<!DOCTYPE html>
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">
<head><meta charset="utf-8"><title>${FILE_BASE}</title>
<style>
@page Section1{size:21.0cm 29.7cm;margin:1.5cm 1.5cm 1.5cm 1.5cm;mso-header-margin:1.0cm;mso-footer-margin:1.0cm;}
div.Section1{page:Section1;}
body{font-family:"Times New Roman",serif;font-size:11pt;line-height:1.4;color:#111827;}
table{border-collapse:collapse;width:100%;}
.pa-table th,.pa-table td,.pa-meta-strip td{border:1px solid #334155;padding:4pt 6pt;vertical-align:top;}
.pa-table th{background:#e2e8f0;font-weight:bold;text-align:center;}
.pa-ttd td{border:none;width:50%;padding:6pt;}
.pa-kop{border-bottom:3pt double #111827;padding-bottom:6pt;margin-bottom:10pt;text-align:center;}
.pa-sec{font-family:Arial,sans-serif;font-size:11pt;font-weight:bold;background:#f1f5f9;border-left:4pt solid #1e3a8a;padding:4pt 8pt;margin:10pt 0 6pt;}
.pa-box{background:#f8fafc;border:1px solid #94a3b8;padding:6pt 8pt;margin:6pt 0;}
.pa-page-break{page-break-before:always;}
.pa-footer-small{margin-top:10pt;border-top:1px solid #cbd5e1;font-size:8pt;color:#6b7280;}
</style></head><body><div class="Section1">${clone.innerHTML}</div></body></html>`;

    const blob = new Blob(['\ufeff', wordHtml], { type: 'application/msword;charset=utf-8' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = FILE_BASE + '.doc';
    document.body.appendChild(a);
    a.click();
    setTimeout(() => { URL.revokeObjectURL(a.href); a.remove(); }, 1000);
  });
}

function keepContextWithSignature() {
  const body = document.getElementById('docBodyContent');
  const slot = document.getElementById('signatureLeadSlot');
  if (!body || !slot) return;

  // Ambil blok konteks terakhir dari dokumen agar blok TTD tidak pernah berdiri sendiri di halaman kosong
  const children = Array.from(body.children).filter(el => !el.classList.contains('pa-page-break'));
  if (!children.length) return;

  const last = children[children.length - 1];
  // Jangan pindahkan tabel super panjang (> 8 baris) agar tidak bikin halaman kosong sebelum tabel
  if (last.tagName === 'TABLE' && last.querySelectorAll('tr').length > 8) {
    return;
  }

  const toMove = [last];
  if (children.length >= 2) {
    const prev = children[children.length - 2];
    if (/^H[2-4]$/.test(prev.tagName)) {
      toMove.unshift(prev);
    }
  }
  toMove.forEach(el => slot.appendChild(el));
}

window.addEventListener('load', () => {
  keepContextWithSignature();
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
});
</script>
</body>
</html>
