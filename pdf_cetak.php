<?php
// Tampilan cetak bersih dengan KaTeX untuk dibuat PDF (tanpa penyelesaian).
$src = file_get_contents(__DIR__ . "/config/config.php");
$cfg = [];
foreach (["HOST","PORT","NAME","USER","PASS"] as $k) {
    if (preg_match("/define\(\s*'DB_".$k."'\s*,\s*(?:\(int\))?\s*\(?\s*getenv\('[^']+'\)\s*\?:\s*(?:'([^']*)'|(\d+))/", $src, $m)) $cfg[$k] = ($m[1] !== "") ? $m[1] : $m[2];
}
$host = (($cfg["HOST"]??"") === "localhost" || empty($cfg["HOST"])) ? "127.0.0.1" : $cfg["HOST"];
$pdo = new PDO("mysql:host=$host;port=".($cfg["PORT"]??3306).";dbname=".$cfg["NAME"].";charset=utf8mb4", $cfg["USER"], $cfg["PASS"]);
$judul=''; $isi='';
if (!empty($_GET['paket'])) {
    $st=$pdo->prepare("SELECT * FROM packages WHERE code=? AND status='published'"); $st->execute([$_GET['paket']]);
    $p=$st->fetch(PDO::FETCH_ASSOC); if(!$p){http_response_code(404);exit;}
    $judul=$p['name'];
    $st=$pdo->prepare("SELECT q.* FROM questions q JOIN package_questions pq ON pq.question_id=q.id WHERE pq.package_id=? ORDER BY pq.question_number");
    $st->execute([$p['id']]);
    $isi='<p class="identitas">Nama: ............................ &nbsp; Kelas: ............ &nbsp; Tanggal: ................</p>';
    foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $i=>$q) {
        $isi.='<div class="soal"><p class="tanya">'.($i+1).'. '.$q['pertanyaan'].'</p>';
        for($o=1;$o<=5;$o++) if(trim($q['pilihan_'.$o]??'')!=='') $isi.='<p class="pilihan">'.chr(64+$o).'. '.$q['pilihan_'.$o].'</p>';
        $isi.='</div>';
    }
} elseif (!empty($_GET['materi'])) {
    $st=$pdo->prepare("SELECT * FROM contents WHERE slug=? AND status='published'"); $st->execute([$_GET['materi']]);
    $a=$st->fetch(PDO::FETCH_ASSOC); if(!$a){http_response_code(404);exit;}
    $judul=$a['title']; $isi=$a['content_html'];
} else { http_response_code(400); exit; }
?><!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">
<title><?= htmlspecialchars($judul) ?> | MATHDOSMAN</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/katex.min.css">
<script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/katex.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/contrib/auto-render.min.js"
 onload="renderMathInElement(document.body,{delimiters:[{left:'\\\\(',right:'\\\\)',display:false},{left:'$$',right:'$$',display:true},{left:'\\\\[',right:'\\\\]',display:true}]});document.title+=' [siap]';"></script>
<style>
@page{size:A4;margin:18mm 16mm}
body{font-family:Georgia,'Times New Roman',serif;color:#111827;line-height:1.65;font-size:11.5pt;margin:0}
.kop{background:#2563eb;color:#fff;padding:14px 20px;border-radius:8px;margin-bottom:22px}
.kop .nama{font-family:Arial,sans-serif;font-weight:800;font-size:18pt;letter-spacing:.5px}
.kop .tag{font-family:Arial,sans-serif;font-size:9.5pt;opacity:.92}
h1{font-family:Arial,sans-serif;font-size:19pt;line-height:1.3;margin:0 0 14px}
h2{font-family:Arial,sans-serif;color:#2563eb;font-size:14pt;border-left:5px solid #2563eb;padding-left:10px;margin:26px 0 10px;page-break-after:avoid}
h3{font-family:Arial,sans-serif;font-size:12pt;margin:20px 0 8px;page-break-after:avoid}
img{max-width:100%;height:auto}
.identitas{font-family:Arial,sans-serif;margin-bottom:20px}
.soal{border-bottom:1px solid #e5e7eb;padding:12px 0;page-break-inside:avoid}
.tanya{font-weight:700;margin:0 0 6px}
.pilihan{margin:2px 0 2px 22px}
.kaki{margin-top:28px;border-top:2px solid #2563eb;padding-top:10px;font-family:Arial,sans-serif;font-size:9.5pt;color:#374151}
</style></head><body>
<div class="kop"><div class="nama">MATHDOSMAN</div><div class="tag">Portal Edukasi Matematika · mathdosman.my.id</div></div>
<h1><?= htmlspecialchars($judul) ?></h1>
<?= $isi ?>
<div class="kaki">PDF ini tanpa kunci dan penyelesaian. Pembahasan lengkap hanya tersedia di <strong>mathdosman.my.id</strong>.</div>
</body></html>
