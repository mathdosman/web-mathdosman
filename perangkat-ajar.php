<?php
require_once __DIR__ . '/config/bootstrap.php';
require_once __DIR__ . '/includes/session.php';
app_session_start();
require_once __DIR__ . '/perangkat-ajar/data/registry.php';

$tracks = pa_get_tracks();
$docTypes = pa_get_doc_types();
$allDocs = array_values(pa_load_all_docs());
$defaultProfile = pa_default_profile();

$filterKelas = trim((string)($_GET['kelas'] ?? ''));
$filterJalur = trim((string)($_GET['jalur'] ?? ''));
$filterType  = trim((string)($_GET['jenis'] ?? ''));

$filtered = array_values(array_filter($allDocs, static function (array $d) use ($filterKelas, $filterJalur, $filterType): bool {
    if ($filterKelas !== '' && (string)$d['kelas'] !== $filterKelas) return false;
    if ($filterJalur !== '' && strtolower((string)$d['jalur']) !== strtolower($filterJalur)) return false;
    if ($filterType !== '' && (string)$d['type'] !== $filterType) return false;
    return true;
}));

$page_title = 'Perangkat Ajar Matematika SMA (Kurikulum Merdeka, Deep Learning & STEM)';
$meta_description = 'Unduh gratis Perangkat Ajar Matematika SMA Kelas X, XI, XII (Wajib & Tingkat Lanjut): CP, TP, ATP, Prota, Promes, KKTP, RPP/Modul Ajar Deep Learning & STEM, LKPD, serta Asesmen + Kisi-Kisi & Kunci. Kop & identitas sekolah bisa diedit sendiri, ekspor PDF A4 & Word (.doc).';
$body_class = 'front-page';
require_once __DIR__ . '/includes/header.php';
?>
<style>
.pa-hero{
  background:linear-gradient(135deg,#0b1d3a 0%,#163263 60%,#1e40af 100%);
  color:#ffffff;border-radius:1.15rem;padding:2rem 1.85rem;
  border:1px solid rgba(255,255,255,.14);
  box-shadow:0 12px 30px rgba(15,23,42,.16);
}
.pa-hero h1,.pa-hero p,.pa-hero .pa-hero-note{color:#ffffff !important}
.pa-hero h1{font-size:clamp(1.35rem,1.05rem + 1.4vw,1.95rem);line-height:1.25;text-wrap:balance}
.pa-hero .pa-hero-lead{color:rgba(255,255,255,.92) !important;line-height:1.6}
.pa-hero-badge{
  display:inline-block;max-width:100%;white-space:normal !important;text-align:left;
  line-height:1.35;font-size:clamp(.72rem,.68rem + .2vw,.82rem);
}
.pa-card{
  border:1px solid var(--tblr-border-color,var(--bs-border-color));
  border-radius:1.15rem;
  background:var(--tblr-bg-surface,var(--bs-body-bg));
  transition:transform .16s ease,box-shadow .16s ease;
}
.pa-card:hover{transform:translateY(-3px);box-shadow:0 14px 28px rgba(15,23,42,.12)}
.pa-pill{border-radius:999px;font-weight:700;padding:.34rem .85rem;font-size:.82rem;line-height:1.25}
.pa-logo-prev{width:44px;height:44px;object-fit:contain;border:1px dashed var(--tblr-border-color,var(--bs-border-color));border-radius:.5rem;background:#fff;padding:2px}
@media (max-width:576px){
  .pa-hero{padding:1.35rem 1.15rem;border-radius:1rem}
  .pa-pill{padding:.3rem .72rem;font-size:.78rem}
}
</style>

<div class="container py-4 py-md-5" style="max-width:1120px">
  <!-- HERO -->
  <div class="pa-hero mb-4">
    <div class="row align-items-center g-3">
      <div class="col-lg-8">
        <span class="badge bg-white text-primary rounded-pill px-3 py-2 fw-bold mb-2 pa-hero-badge">Kurikulum Merdeka &middot; Pembelajaran Mendalam &middot; STEM</span>
        <h1 class="h2 fw-bold text-white mb-2">Perangkat Ajar Matematika SMA Siap Pakai</h1>
        <p class="mb-0 pa-hero-lead">Lengkap untuk guru <strong>Kelas X, XI, dan XII</strong> (Matematika Wajib &amp; Tingkat Lanjut): <strong>CP &rarr; TP &rarr; ATP</strong>, <strong>Prota</strong>, <strong>Promes</strong>, <strong>KKTP</strong>, <strong>RPP/Modul Ajar STEM</strong>, <strong>LKPD</strong>, hingga <strong>Asesmen + Kisi-Kisi &amp; Kunci</strong>. Kop &amp; identitas sekolah dapat disesuaikan sendiri (hanya tersimpan di perangkat Anda), lalu langsung unduh <strong>PDF A4</strong> atau <strong>Word (.doc)</strong>.</p>
      </div>
      <div class="col-lg-4 text-lg-end">
        <button class="btn btn-accent fw-bold rounded-pill px-4 py-2 shadow-sm d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="collapse" data-bs-target="#schoolProfileCollapse" aria-expanded="false" aria-controls="schoolProfileCollapse">
          <i class="ti ti-building-bank"></i> Atur Kop &amp; Identitas Sekolah
        </button>
        <div class="small mt-2 pa-hero-note opacity-75" id="profileStatusHero">Sekali isi di perangkat Anda, otomatis diterapkan di semua dokumen.</div>
      </div>
    </div>
  </div>

  <!-- RINGKASAN ISI PAKET & CARA PAKAI (ETALASE GURU) -->
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="card border shadow-sm rounded-4 h-100">
        <div class="card-body p-3 d-flex align-items-start gap-3">
          <span class="badge bg-primary-subtle text-primary rounded-3 p-2 fs-5"><i class="ti ti-files"></i></span>
          <div>
            <div class="fw-bold small"><?= count($allDocs) ?> Dokumen Lengkap (Gratis)</div>
            <div class="small text-secondary">Kelas X, XI, XII (Wajib &amp; Tingkat Lanjut): CP, TP, ATP, Prota, Promes, KKTP, RPP STEM, LKPD, &amp; Asesmen.</div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border shadow-sm rounded-4 h-100">
        <div class="card-body p-3 d-flex align-items-start gap-3">
          <span class="badge bg-warning-subtle text-warning-emphasis rounded-3 p-2 fs-5"><i class="ti ti-building-bank"></i></span>
          <div>
            <div class="fw-bold small">Kop &amp; Identitas Bisa Diedit</div>
            <div class="small text-secondary">Ganti nama sekolah, logo kiri-kanan, guru, dan kepala sekolah sekali saja (tersimpan privat di browser Anda).</div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card border shadow-sm rounded-4 h-100">
        <div class="card-body p-3 d-flex align-items-start gap-3">
          <span class="badge bg-success-subtle text-success rounded-3 p-2 fs-5"><i class="ti ti-file-download"></i></span>
          <div>
            <div class="fw-bold small">Ekspor 1-Klik PDF A4 &amp; Word</div>
            <div class="small text-secondary">RPP multi-halaman rapi siap cetak A4 dengan proteksi tanda tangan, plus format Microsoft Word (<code>.doc</code>).</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- EDITOR IDENTITAS SEKOLAH & GURU (COLLAPSIBLE, SIMPAN DI LOCALSTORAGE) -->
  <div class="collapse mb-4" id="schoolProfileCollapse">
    <div class="card border shadow-sm rounded-4">
      <div class="card-header bg-body-tertiary py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
          <h2 class="h6 fw-bold mb-0 d-flex align-items-center gap-2"><i class="ti ti-building-bank text-primary"></i> Identitas Sekolah &amp; Guru (Otomatis Mengisi Kop Surat &amp; Tanda Tangan)</h2>
          <div class="small text-secondary">Data tersimpan aman di browser Anda sendiri (tidak perlu login).</div>
        </div>
        <button type="button" id="btnResetProfile" class="btn btn-sm btn-outline-danger rounded-pill px-3">Reset Default</button>
      </div>
      <div class="card-body p-4">
        <form id="schoolProfileForm" class="row g-3">
          <div class="col-md-6">
            <label for="pf_instansi" class="form-label small fw-semibold mb-1">Dinas Pendidikan / Yayasan (Baris 1 Kop)</label>
            <input type="text" id="pf_instansi" class="form-control" placeholder="PEMERINTAH PROVINSI ... / YAYASAN ...">
          </div>
          <div class="col-md-6">
            <label for="pf_nama_sekolah" class="form-label small fw-semibold mb-1">Nama Sekolah (Baris 2 Kop)</label>
            <input type="text" id="pf_nama_sekolah" class="form-control" placeholder="SMA NEGERI 1 ...">
          </div>
          <div class="col-md-8">
            <label for="pf_alamat_sekolah" class="form-label small fw-semibold mb-1">Alamat, Telepon, Email / Website Sekolah (Baris 3 Kop)</label>
            <input type="text" id="pf_alamat_sekolah" class="form-control" placeholder="Jl. Pendidikan No. 1 ... Telp. ...">
          </div>
          <div class="col-md-2">
            <label for="pf_tahun_ajaran" class="form-label small fw-semibold mb-1">Tahun Ajaran</label>
            <input type="text" id="pf_tahun_ajaran" class="form-control" placeholder="2026/2027">
          </div>
          <div class="col-md-2">
            <label for="pf_semester" class="form-label small fw-semibold mb-1">Semester</label>
            <input type="text" id="pf_semester" class="form-control" placeholder="Ganjil">
          </div>

          <div class="col-md-3">
            <label for="pf_nama_guru" class="form-label small fw-semibold mb-1">Nama Guru Mapel</label>
            <input type="text" id="pf_nama_guru" class="form-control" placeholder="Nama Guru, S.Pd.">
          </div>
          <div class="col-md-3">
            <label for="pf_nip_guru" class="form-label small fw-semibold mb-1">NIP / NUPTK Guru</label>
            <input type="text" id="pf_nip_guru" class="form-control" placeholder="1985...">
          </div>
          <div class="col-md-3">
            <label for="pf_nama_kepsek" class="form-label small fw-semibold mb-1">Nama Kepala Sekolah</label>
            <input type="text" id="pf_nama_kepsek" class="form-control" placeholder="Nama Kepsek, M.Pd.">
          </div>
          <div class="col-md-3">
            <label for="pf_nip_kepsek" class="form-label small fw-semibold mb-1">NIP Kepala Sekolah</label>
            <input type="text" id="pf_nip_kepsek" class="form-control" placeholder="1970...">
          </div>

          <div class="col-md-3">
            <label for="pf_kota" class="form-label small fw-semibold mb-1">Kota / Kabupaten (TTD)</label>
            <input type="text" id="pf_kota" class="form-control" placeholder="Gianyar">
          </div>
          <div class="col-md-3">
            <label for="pf_tanggal" class="form-label small fw-semibold mb-1">Tanggal Pengesahan</label>
            <input type="text" id="pf_tanggal" class="form-control" placeholder="Juli 2026">
          </div>
          <div class="col-md-3">
            <label for="pf_logo_kiri_file" class="form-label small fw-semibold mb-1">Logo Kiri (Pemda/Yayasan)</label>
            <div class="d-flex align-items-center gap-2">
              <img id="prev_logo_kiri" class="pa-logo-prev" alt="Logo Kiri" style="display:none">
              <input type="file" id="pf_logo_kiri_file" class="form-control form-control-sm" accept="image/png,image/jpeg,image/webp">
            </div>
          </div>
          <div class="col-md-3">
            <label for="pf_logo_kanan_file" class="form-label small fw-semibold mb-1">Logo Kanan (Sekolah)</label>
            <div class="d-flex align-items-center gap-2">
              <img id="prev_logo_kanan" class="pa-logo-prev" alt="Logo Kanan" style="display:none">
              <input type="file" id="pf_logo_kanan_file" class="form-control form-control-sm" accept="image/png,image/jpeg,image/webp">
            </div>
          </div>

          <div class="col-12 d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top">
            <span id="profileSavedMsg" class="small fw-semibold text-success"></span>
            <button type="submit" class="btn btn-accent rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-1"><i class="ti ti-device-floppy"></i> Simpan Identitas Sekolah</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- FILTER BAR -->
  <div class="card border shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
      <div class="row g-2 align-items-center mb-2">
        <div class="col-lg-8 d-flex flex-wrap align-items-center gap-2">
          <span class="small fw-bold text-secondary me-1">Kelas:</span>
          <?php
            $qJalur = $filterJalur !== '' ? ['jalur' => $filterJalur] : [];
            $qJenis = $filterType !== '' ? ['jenis' => $filterType] : [];
          ?>
          <a href="perangkat-ajar.php<?= ($qJalur || $qJenis) ? '?' . htmlspecialchars(http_build_query($qJalur + $qJenis)) : '' ?>" class="btn btn-sm pa-pill <?= $filterKelas === '' ? 'btn-primary' : 'btn-outline-secondary' ?>">Semua Kelas</a>
          <a href="perangkat-ajar.php?<?= htmlspecialchars(http_build_query(['kelas' => '10'] + $qJalur + $qJenis)) ?>" class="btn btn-sm pa-pill <?= $filterKelas === '10' ? 'btn-primary' : 'btn-outline-secondary' ?>">Kelas X (Fase E)</a>
          <a href="perangkat-ajar.php?<?= htmlspecialchars(http_build_query(['kelas' => '11'] + $qJalur + $qJenis)) ?>" class="btn btn-sm pa-pill <?= $filterKelas === '11' ? 'btn-primary' : 'btn-outline-secondary' ?>">Kelas XI (Fase F)</a>
          <a href="perangkat-ajar.php?<?= htmlspecialchars(http_build_query(['kelas' => '12'] + $qJalur + $qJenis)) ?>" class="btn btn-sm pa-pill <?= $filterKelas === '12' ? 'btn-primary' : 'btn-outline-secondary' ?>">Kelas XII (Fase F)</a>
        </div>
        <div class="col-lg-4">
          <input type="search" id="paLiveSearch" class="form-control form-control-sm rounded-pill px-3" placeholder="Cari topik (Eksponen, Matriks, Integral, Prota...)" aria-label="Cari perangkat ajar">
        </div>
      </div>

      <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
        <span class="small fw-bold text-secondary me-1">Jalur:</span>
        <?php $qKelas = $filterKelas !== '' ? ['kelas' => $filterKelas] : []; ?>
        <a href="perangkat-ajar.php<?= ($qKelas || $qJenis) ? '?' . htmlspecialchars(http_build_query($qKelas + $qJenis)) : '' ?>" class="btn btn-sm pa-pill <?= $filterJalur === '' ? 'btn-success' : 'btn-outline-secondary' ?>">Semua Jalur</a>
        <a href="perangkat-ajar.php?<?= htmlspecialchars(http_build_query($qKelas + ['jalur' => 'Wajib'] + $qJenis)) ?>" class="btn btn-sm pa-pill <?= strtolower($filterJalur) === 'wajib' ? 'btn-success' : 'btn-outline-secondary' ?>">Matematika Wajib</a>
        <a href="perangkat-ajar.php?<?= htmlspecialchars(http_build_query($qKelas + ['jalur' => 'Tingkat Lanjut'] + $qJenis)) ?>" class="btn btn-sm pa-pill <?= strtolower($filterJalur) === 'tingkat lanjut' ? 'btn-success' : 'btn-outline-secondary' ?>">Matematika Tingkat Lanjut</a>
      </div>

      <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="small fw-bold text-secondary me-1">Jenis:</span>
        <a href="perangkat-ajar.php<?= ($qKelas || $qJalur) ? '?' . htmlspecialchars(http_build_query($qKelas + $qJalur)) : '' ?>" class="btn btn-sm pa-pill <?= $filterType === '' ? 'btn-dark' : 'btn-outline-secondary' ?>">Semua Jenis</a>
        <?php foreach ($docTypes as $tKey => $tInfo): ?>
          <?php $qs = array_filter(['kelas' => $filterKelas, 'jalur' => $filterJalur, 'jenis' => $tKey]); ?>
          <a href="perangkat-ajar.php?<?= htmlspecialchars(http_build_query($qs)) ?>" class="btn btn-sm pa-pill d-inline-flex align-items-center gap-1 <?= $filterType === $tKey ? 'btn-dark' : 'btn-outline-secondary' ?>">
            <i class="<?= htmlspecialchars((string)($tInfo['ti_icon'] ?? 'ti ti-file-text')) ?>"></i> <?= htmlspecialchars($tInfo['label']) ?>
          </a>
        <?php endforeach; ?>
      </div>
      <div class="small text-secondary mt-2">Menampilkan <strong id="paCountNum"><?= count($filtered) ?></strong> dari <strong><?= count($allDocs) ?></strong> dokumen perangkat ajar siap unduh.</div>
    </div>
  </div>

  <!-- GRID DOKUMEN -->
  <?php if (empty($filtered)): ?>
    <div class="alert alert-info rounded-4 p-4 text-center">
      <div class="fs-2 mb-1 text-primary"><i class="ti ti-info-circle"></i></div>
      <?php if ($filterKelas === '10' && strtolower($filterJalur) === 'tingkat lanjut'): ?>
        <strong>Kelas X (Fase E) hanya memiliki jalur Matematika Wajib.</strong>
        <div class="small text-secondary mt-1">Sesuai Kurikulum Merdeka, mata pelajaran <strong>Matematika Tingkat Lanjut</strong> baru dimulai di <strong>Kelas XI &amp; XII (Fase F+)</strong>.</div>
        <div class="d-flex flex-wrap justify-content-center gap-2 mt-3">
          <a href="perangkat-ajar.php?kelas=10&amp;jalur=Wajib" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">Lihat Kelas X Wajib</a>
          <a href="perangkat-ajar.php?jalur=Tingkat+Lanjut" class="btn btn-outline-primary btn-sm rounded-pill px-4 fw-bold">Lihat Kelas XI &amp; XII Tingkat Lanjut</a>
        </div>
      <?php else: ?>
        <strong>Belum ada dokumen yang cocok dengan kombinasi filter ini.</strong>
        <div class="small text-secondary mt-1">Silakan reset filter atau pilih kelas/jalur lainnya untuk melihat seluruh <?= count($allDocs) ?> dokumen perangkat ajar yang tersedia.</div>
        <a href="perangkat-ajar.php" class="btn btn-primary btn-sm rounded-pill px-4 mt-3 fw-bold">Lihat Semua Perangkat Tersedia</a>
      <?php endif; ?>
    </div>
  <?php else: ?>
    <div class="row g-3 g-md-4" id="paDocsGrid">
      <?php foreach ($filtered as $doc): ?>
        <?php
          $tInfo = $docTypes[$doc['type']] ?? ['label' => 'Perangkat Ajar', 'icon' => '📄'];
          $relBank = pa_get_related_bank_soal($doc);
          $searchText = strtolower($doc['title'] . ' ' . $doc['summary'] . ' ' . $doc['jalur'] . ' kelas ' . $doc['kelas']);
        ?>
        <div class="col-md-6 pa-doc-col" data-search="<?= htmlspecialchars($searchText) ?>">
          <div class="card pa-card h-100">
            <div class="card-body p-4 d-flex flex-column">
              <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-bold">Kelas <?= htmlspecialchars((string)$doc['kelas']) ?> · <?= htmlspecialchars((string)$doc['jalur']) ?></span>
                <span class="badge bg-body-secondary text-body rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1"><i class="<?= htmlspecialchars((string)($tInfo['ti_icon'] ?? 'ti ti-file-text')) ?>"></i> <?= htmlspecialchars($tInfo['label']) ?></span>
                <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2 py-1"><?= htmlspecialchars((string)$doc['jp']) ?></span>
              </div>
              <h2 class="h5 fw-bold mb-1"><?= htmlspecialchars((string)$doc['title']) ?></h2>
              <p class="small text-secondary flex-grow-1 mb-3"><?= htmlspecialchars((string)$doc['summary']) ?></p>
              <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                <a class="btn btn-accent btn-sm rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1" href="perangkat-ajar-view.php?slug=<?= urlencode((string)$doc['slug']) ?>">
                  <i class="ti ti-edit"></i> Edit Kop &amp; Unduh (PDF / Word)
                </a>
                <?php if ($relBank): ?>
                <a class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold d-inline-flex align-items-center gap-1" href="<?= htmlspecialchars($relBank['url']) ?>">
                  <i class="ti ti-books"></i> <?= htmlspecialchars($relBank['label']) ?>
                </a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php if (function_exists('mathdosman_render_author_box')): ?>
    <div class="mt-4">
      <?php echo mathdosman_render_author_box(); ?>
    </div>
  <?php endif; ?>
</div>

<script>
const PA_KEY = 'mathdosman_school_profile_v1';
const PA_DEFAULT = <?= json_encode($defaultProfile, JSON_UNESCAPED_UNICODE) ?>;
const fields = ['instansi','nama_sekolah','alamat_sekolah','tahun_ajaran','semester','nama_guru','nip_guru','nama_kepsek','nip_kepsek','kota','tanggal'];

function loadProfile() {
  try {
    return Object.assign({}, PA_DEFAULT, JSON.parse(localStorage.getItem(PA_KEY) || '{}'));
  } catch (e) {
    return Object.assign({}, PA_DEFAULT);
  }
}

function renderProfileForm() {
  const p = loadProfile();
  fields.forEach(f => {
    const el = document.getElementById('pf_' + f);
    if (el) el.value = p[f] || '';
  });
  ['logo_kiri', 'logo_kanan'].forEach(k => {
    const img = document.getElementById('prev_' + k);
    if (img) {
      if (p[k]) { img.src = p[k]; img.style.display = 'inline-block'; }
      else { img.style.display = 'none'; }
    }
  });
  if (p.nama_sekolah && !p.nama_sekolah.includes('....')) {
    document.getElementById('profileStatusHero').textContent = 'Aktif: ' + p.nama_sekolah;
  }
}

function resizeLogoFile(file, cb) {
  const reader = new FileReader();
  reader.onload = ev => {
    const img = new Image();
    img.onload = () => {
      const maxDim = 110;
      const scale = Math.min(1, maxDim / Math.max(img.width, img.height));
      const canvas = document.createElement('canvas');
      canvas.width = Math.max(1, Math.round(img.width * scale));
      canvas.height = Math.max(1, Math.round(img.height * scale));
      canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
      cb(canvas.toDataURL('image/png'));
    };
    img.src = ev.target.result;
  };
  reader.readAsDataURL(file);
}

['logo_kiri', 'logo_kanan'].forEach(k => {
  const inp = document.getElementById('pf_' + k + '_file');
  if (inp) {
    inp.addEventListener('change', () => {
      const f = inp.files && inp.files[0];
      if (!f) return;
      resizeLogoFile(f, dataUrl => {
        const p = loadProfile();
        p[k] = dataUrl;
        localStorage.setItem(PA_KEY, JSON.stringify(p));
        renderProfileForm();
      });
    });
  }
});

document.getElementById('schoolProfileForm').addEventListener('submit', e => {
  e.preventDefault();
  const p = loadProfile();
  fields.forEach(f => {
    const el = document.getElementById('pf_' + f);
    if (el) p[f] = el.value.trim();
  });
  localStorage.setItem(PA_KEY, JSON.stringify(p));
  document.getElementById('profileSavedMsg').textContent = 'Identitas sekolah tersimpan! Otomatis diterapkan di semua dokumen.';
  renderProfileForm();
});

document.getElementById('btnResetProfile').addEventListener('click', () => {
  localStorage.removeItem(PA_KEY);
  document.getElementById('profileSavedMsg').textContent = 'Identitas dikembalikan ke default.';
  renderProfileForm();
});

renderProfileForm();

const searchInp = document.getElementById('paLiveSearch');
if (searchInp) {
  searchInp.addEventListener('input', () => {
    const q = searchInp.value.trim().toLowerCase();
    let vis = 0;
    document.querySelectorAll('.pa-doc-col').forEach(col => {
      const ok = !q || (col.dataset.search || '').includes(q);
      col.style.display = ok ? '' : 'none';
      if (ok) vis++;
    });
    const cnt = document.getElementById('paCountNum');
    if (cnt) cnt.textContent = String(vis);
  });
}
</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
