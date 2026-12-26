<?php
require_once __DIR__ . '/config/bootstrap.php';
require_once __DIR__ . '/includes/session.php';
app_session_start();
require_once __DIR__ . '/config/db.php';

$code = $_GET['paket'] ?? '';
$paket = null; $soal = [];
if ($code && isset($pdo) && $pdo instanceof PDO) {
    $st = $pdo->prepare("SELECT * FROM packages WHERE code=? AND status='published'");
    $st->execute([$code]); $paket = $st->fetch(PDO::FETCH_ASSOC);
    if ($paket) {
        $st = $pdo->prepare("SELECT q.* FROM questions q JOIN package_questions pq ON pq.question_id=q.id WHERE pq.package_id=? ORDER BY pq.question_number");
        $st->execute([$paket['id']]); $soal = $st->fetchAll(PDO::FETCH_ASSOC);
    }
}
$daftar = [];
if (isset($pdo) && $pdo instanceof PDO) {
    $daftar = $pdo->query("SELECT code,name FROM packages WHERE status='published' AND (category_id IN (43,44,45,46,47,48,49,50,51,52) OR name LIKE '%TKA%' OR name LIKE '%UTBK%' OR name LIKE '%CPNS%') ORDER BY name LIMIT 60")->fetchAll(PDO::FETCH_ASSOC);
}

$page_title = $paket ? ('Simulasi: ' . (string)$paket['name']) : 'Simulasi CAT Berwaktu — TKA, UTBK, CPNS';
$meta_description = 'Simulasi ujian berwaktu MathDosman untuk TKA, UTBK-SNBT, dan SKD CPNS: kerjakan paket soal dengan timer dan skor akhir seperti tes asli.';
$use_mathjax = true;
require_once __DIR__ . '/includes/header.php';
?>
<div class="container py-4 py-md-5" style="max-width:880px">
  <h1 class="fw-bold mb-2">⏱️ Simulasi CAT Berwaktu</h1>
  <?php if (!$paket): ?>
    <p class="lead text-secondary">Pilih paket, kerjakan dengan timer seperti tes asli, dan lihat skor akhirmu. Waktu: 2 menit per soal.</p>
    <div class="list-group shadow-sm rounded-4 overflow-hidden">
      <?php foreach ($daftar as $d): ?>
        <a class="list-group-item list-group-item-action py-3 fw-semibold" href="simulasi.php?paket=<?= urlencode($d['code']) ?>"><?= htmlspecialchars($d['name']) ?></a>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="mb-3"><a href="simulasi.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3">&larr; Semua Paket Simulasi</a></div>
    <div class="card shadow-sm border rounded-4 mb-3">
      <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
          <h2 class="h4 fw-bold mb-1"><?= htmlspecialchars($paket['name']) ?></h2>
          <p class="mb-0 text-secondary small"><?= count($soal) ?> soal &middot; waktu <?= count($soal)*2 ?> menit &middot; <strong>Sisa waktu: <span id="timer" class="text-danger">--:--</span></strong></p>
        </div>
        <button id="mulai" class="btn btn-warning fw-bold rounded-pill px-4">Mulai Simulasi</button>
      </div>
    </div>

    <form id="form" class="mt-3" style="display:none">
      <?php foreach ($soal as $i=>$q): ?>
        <div class="card shadow-sm border rounded-4 mb-3">
          <div class="card-body">
            <div class="fw-semibold mb-2"><?= $i+1 ?>. <?= $q['pertanyaan'] ?></div>
            <?php for ($o=1;$o<=5;$o++): if (trim((string)($q['pilihan_'.$o]??''))==='') continue; ?>
              <div class="form-check mb-1">
                <input class="form-check-input" type="radio" name="q<?= $q['id'] ?>" value="pilihan_<?= $o ?>" id="q<?= $q['id'] ?>_<?= $o ?>">
                <label class="form-check-label" for="q<?= $q['id'] ?>_<?= $o ?>"><?= chr(64+$o) ?>. <?= $q['pilihan_'.$o] ?></label>
              </div>
            <?php endfor; ?>
            <div class="pembahasan mt-3 p-3 rounded-3 bg-body-tertiary border" style="display:none"></div>
          </div>
        </div>
      <?php endforeach; ?>
      <button type="button" id="selesai" class="btn btn-success fw-bold rounded-pill px-4">Selesai &amp; Lihat Skor</button>
    </form>
    <div id="skor" class="mt-4 fs-4 fw-bold"></div>
    <script>
    const kunci=<?= json_encode(array_column($soal,'jawaban_benar','id')) ?>;
    const bahas=<?= json_encode(array_column($soal,'penyelesaian','id')) ?>;
    let sisa=<?= count($soal)*120 ?>,timer=null;
    function tampil(){const m=String(Math.floor(sisa/60)).padStart(2,'0'),s=String(sisa%60).padStart(2,'0');document.getElementById('timer').textContent=m+':'+s}
    document.getElementById('mulai').onclick=function(){this.style.display='none';document.getElementById('form').style.display='block';tampil();
     timer=setInterval(()=>{sisa--;tampil();if(sisa<=0)selesai()},1000)};
    function selesai(){clearInterval(timer);let benar=0,total=Object.keys(kunci).length;
     document.querySelectorAll('#form .card').forEach(card=>{
       const input=card.querySelector('input[type=radio]');if(!input)return;
       const id=input.name.slice(1);const dipilih=card.querySelector('input:checked');
       const ok=dipilih&&dipilih.value===kunci[id];if(ok)benar++;
       const div=card.querySelector('.pembahasan');div.style.display='block';
       div.innerHTML=(ok?'<span class="text-success fw-bold">Benar.</span> ':'<span class="text-danger fw-bold">Belum tepat.</span> ')+bahas[id];
     });
     document.getElementById('skor').textContent='Skor: '+benar+' dari '+total+' ('+Math.round(benar/total*100)+')';
     if(window.MathJax)MathJax.typesetPromise();
     window.scrollTo(0,0);}
    document.getElementById('selesai').onclick=selesai;
    </script>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
