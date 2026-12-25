<?php
$src = file_get_contents(__DIR__ . "/config/config.php");
$cfg = [];
foreach (["HOST","PORT","NAME","USER","PASS"] as $k) {
    if (preg_match("/define\(\s*'DB_".$k."'\s*,\s*(?:\(int\))?\s*\(?\s*getenv\('[^']+'\)\s*\?:\s*(?:'([^']*)'|(\d+))/", $src, $m)) $cfg[$k] = ($m[1] !== "") ? $m[1] : $m[2];
}
$host = (($cfg["HOST"]??"") === "localhost" || empty($cfg["HOST"])) ? "127.0.0.1" : $cfg["HOST"];
$pdo = new PDO("mysql:host=$host;port=".($cfg["PORT"]??3306).";dbname=".$cfg["NAME"].";charset=utf8mb4", $cfg["USER"], $cfg["PASS"]);
$code = $_GET['paket'] ?? '';
$paket = null; $soal = [];
if ($code) {
    $st = $pdo->prepare("SELECT * FROM packages WHERE code=? AND status='published'");
    $st->execute([$code]); $paket = $st->fetch(PDO::FETCH_ASSOC);
    if ($paket) {
        $st = $pdo->prepare("SELECT q.* FROM questions q JOIN package_questions pq ON pq.question_id=q.id WHERE pq.package_id=? ORDER BY pq.question_number");
        $st->execute([$paket['id']]); $soal = $st->fetchAll(PDO::FETCH_ASSOC);
    }
}
$daftar = $pdo->query("SELECT code,name FROM packages WHERE status='published' AND (category_id IN (43,44,45,46,47,48,49,50,51,52) OR name LIKE '%TKA%' OR name LIKE '%UTBK%' OR name LIKE '%CPNS%') ORDER BY name LIMIT 60")->fetchAll(PDO::FETCH_ASSOC);
?><!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<title>Simulasi CAT Berwaktu — TKA, UTBK, CPNS | MATHDOSMAN</title>
<meta name="description" content="Simulasi ujian berwaktu MathDosman untuk TKA, UTBK-SNBT, dan SKD CPNS: kerjakan paket soal dengan timer dan skor akhir seperti tes asli.">
<link rel="canonical" href="https://mathdosman.my.id/simulasi.php">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script>window.MathJax={tex:{inlineMath:[['\\(','\\)']]}};</script>
<script async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script></head>
<body style="background:#fff"><div class="container py-5" style="max-width:860px">
<a href="/" class="text-decoration-none">&larr; Beranda MathDosman</a>
<h1 class="fw-bold mt-3">⏱️ Simulasi CAT Berwaktu</h1>
<?php if (!$paket): ?>
<p class="lead">Pilih paket, kerjakan dengan timer seperti tes asli, dan lihat skor akhirmu. Waktu: 2 menit per soal.</p>
<div class="list-group">
<?php foreach ($daftar as $d): ?>
<a class="list-group-item list-group-item-action" href="simulasi.php?paket=<?= urlencode($d['code']) ?>"><?= htmlspecialchars($d['name']) ?></a>
<?php endforeach; ?>
</div>
<?php else: ?>
<h2 class="h4 fw-bold"><?= htmlspecialchars($paket['name']) ?></h2>
<p><?= count($soal) ?> soal · waktu <?= count($soal)*2 ?> menit · <strong>Sisa waktu: <span id="timer">--:--</span></strong></p>
<button id="mulai" class="btn btn-warning fw-bold rounded-pill">Mulai Simulasi</button>
<form id="form" class="mt-4" style="display:none">
<?php foreach ($soal as $i=>$q): ?>
<div class="card shadow-sm mb-3" style="border-radius:1rem"><div class="card-body">
<p class="fw-semibold"><?= $i+1 ?>. <?= $q['pertanyaan'] ?></p>
<?php for ($o=1;$o<=5;$o++): if (trim($q['pilihan_'.$o]??'')==='') continue; ?>
<div class="form-check"><input class="form-check-input" type="radio" name="q<?= $q['id'] ?>" value="pilihan_<?= $o ?>" id="q<?= $q['id'] ?>_<?= $o ?>">
<label class="form-check-label" for="q<?= $q['id'] ?>_<?= $o ?>"><?= chr(64+$o) ?>. <?= $q['pilihan_'.$o] ?></label></div>
<?php endfor; ?>
<div class="pembahasan mt-2" style="display:none"></div>
</div></div>
<?php endforeach; ?>
<button type="button" id="selesai" class="btn btn-success fw-bold rounded-pill">Selesai &amp; Lihat Skor</button>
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
 document.querySelectorAll('.card').forEach(card=>{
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
</div></body></html>
