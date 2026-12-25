<?php
$games = [
  ['ikon'=>'➗','warna'=>'linear-gradient(135deg,#1d4ed8,#0ea5e9)','nama'=>'Game Operasi Pecahan','materi'=>'Pecahan: tambah, kurang, kali, bagi','desc'=>'Input pembilang & penyebut langsung di posisi pecahan, pilih operasi sesukamu, dan lihat langkah pecahan aslinya di bawah!','url'=>'/game/pecahan/','artikel'=>'/kalkulator.php?alat=pecahan','artikel_label'=>'Kalkulator Pecahan','sumber'=>null,'badge'=>'Baru'],
  ['ikon'=>'⚡','warna'=>'linear-gradient(135deg,#f59e0b,#ef4444)','nama'=>'Mini Game Hitung Cepat','materi'=>'Aritmetika dasar: penjumlahan dan pengurangan','desc'=>'Latih kecepatan berhitung tambah dan kurang melawan waktu. Game bawaan MathDosman untuk pemanasan sebelum belajar.','url'=>'/game_math_public.php','artikel'=>null,'artikel_label'=>null,'sumber'=>null,'badge'=>null],
  ['ikon'=>'🧠','warna'=>'linear-gradient(135deg,#059669,#0ea5e9)','nama'=>'Mental Math','materi'=>'Aritmetika cepat: tambah, kurang, kali, bagi','desc'=>'Kerjakan sebanyak mungkin soal empat operasi dalam 60 detik. Bisa pilih operasi khusus atau campuran, bekal TIU CPNS dan TKA.','url'=>'/game/mental-math/','artikel'=>'/post.php?slug=game-mental-math-aritmetika-cepat','artikel_label'=>'Penjelasan Materi','sumber'=>'https://github.com/jpbida/math-game','badge'=>null],
  ['ikon'=>'✖️','warna'=>'linear-gradient(135deg,#0891b2,#22c55e)','nama'=>'Kelancaran Berhitung','materi'=>'Fakta perkalian 1–12 & cepat tepat','desc'=>'Pilih jawaban perkalian yang benar dalam 20 soal, kejar streak, skor tertinggi, dan waktu tercepat. Fondasi semua materi aljabar.','url'=>'/game/kelancaran-berhitung/','artikel'=>'/post.php?slug=game-kelancaran-berhitung-perkalian','artikel_label'=>'Penjelasan Materi','sumber'=>'https://github.com/CarnegieLearning/MathFluency','badge'=>null],
  ['ikon'=>'🧩','warna'=>'linear-gradient(135deg,#db2777,#f59e0b)','nama'=>'Sudoku','materi'=>'Logika, eliminasi, dan penalaran','desc'=>'Isi angka 1–9 di papan 9×9 dengan pilihan tingkat kesulitan (Mudah, Sedang, Sulit), tombol angka cepat, dan timer.','url'=>'/game/sudoku/','artikel'=>'/post.php?slug=game-sudoku-logika-penalaran','artikel_label'=>'Penjelasan Materi','sumber'=>'https://github.com/vincenzo-afk/sudokuflow','badge'=>null],
  ['ikon'=>'🔢','warna'=>'linear-gradient(135deg,#2563eb,#7c3aed)','nama'=>'Game 2048 Matematika','materi'=>'Eksponen pangkat dua dan barisan geometri','desc'=>'Gabungkan ubin 2, 4, 8, 16, ... sampai mencapai 2048 = 2¹¹. Latih pemahaman pangkat dua sambil menyusun strategi.','url'=>'/game/2048/','artikel'=>'/post.php?slug=game-2048-matematika-pangkat-dua','artikel_label'=>'Penjelasan Materi','sumber'=>'https://github.com/gabrielecirulli/2048','badge'=>null],
];
$segera = [['Puzzle Blok dan Grafik','Geometri dan fungsi']];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/assets/img/favicon.svg">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Game Matematika — Bermain Sambil Belajar | MATHDOSMAN</title>
<meta name="description" content="Kumpulan game matematika interaktif MathDosman: Game Operasi Pecahan, Mental Math, Kelancaran Berhitung, Sudoku, 2048, dan Hitung Cepat.">
<link rel="canonical" href="https://mathdosman.my.id/game/">
<meta property="og:title" content="Game Matematika — Bermain Sambil Belajar | MATHDOSMAN">
<meta property="og:description" content="Kumpulan game matematika MathDosman lengkap dengan tampilan modern dan penjelasan materi yang dilatih setiap game.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://mathdosman.my.id/game/">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f8fafc;min-height:100vh;color:#0f172a;font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif}
.hero-box{
  background:linear-gradient(135deg,#0f172a 0%,#1e3a8a 55%,#0284c7 100%);
  color:#fff;border-radius:1.5rem;padding:2.25rem 1.75rem;text-align:center;
  box-shadow:0 16px 40px rgba(15,23,42,.18);position:relative;overflow:hidden;
}
.hero-box h1{font-size:clamp(1.85rem,4vw,2.6rem);letter-spacing:-.02em}
.game-card{
  border:1px solid #e2e8f0;border-radius:1.35rem;overflow:hidden;background:#fff;
  transition:transform .18s ease,box-shadow .18s ease;box-shadow:0 8px 24px rgba(15,23,42,.08);
}
.game-card:hover{transform:translateY(-5px);box-shadow:0 18px 38px rgba(15,23,42,.15)}
.game-head{color:#fff;padding:1.3rem 1.35rem 1.1rem;display:flex;align-items:center;gap:1rem;position:relative}
.game-ikon{
  font-size:2.3rem;background:rgba(255,255,255,.22);border-radius:1rem;
  width:64px;height:64px;display:flex;align-items:center;justify-content:center;flex:none;
}
.game-head h2{margin:0;color:#fff;font-size:1.2rem}
.game-head .materi{color:rgba(255,255,255,.9);font-weight:600;font-size:.84rem;margin-top:.15rem}
.badge-new{position:absolute;top:.85rem;right:.85rem;background:#facc15;color:#111827;font-weight:800;font-size:.72rem;padding:.25rem .65rem;border-radius:999px}
.btn-main{background:#facc15;border:none;font-weight:800;color:#111827;min-height:44px;display:inline-flex;align-items:center;padding:.5rem 1.25rem}
.btn-main:hover{background:#fde047;color:#111827}
.btn-outline-primary{min-height:44px;display:inline-flex;align-items:center}
.segera{background:#fff;border:1.5px dashed #cbd5e1;border-radius:1.2rem;color:#334155;padding:1.15rem 1.35rem}
a:focus-visible,button:focus-visible{outline:3px solid #0b57d0;outline-offset:2px}
</style>
</head>
<body>
<div class="container py-4 py-md-5" style="max-width:960px">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <a href="/" class="btn btn-sm btn-outline-secondary rounded-pill px-3">&larr; Kembali ke Beranda MathDosman</a>
    <a href="/kalkulator.php" class="btn btn-sm btn-outline-primary rounded-pill px-3">🧮 Kalkulator Matematika</a>
  </div>

  <div class="hero-box mb-4">
    <span class="badge bg-white text-primary rounded-pill px-3 py-2 fw-bold mb-2">🎮 Arena Belajar Interaktif</span>
    <h1 class="fw-bold mb-2">Game Matematika MathDosman</h1>
    <p class="mb-0 opacity-90 mx-auto" style="max-width:600px">Bermain sambil mengasah kecepatan berhitung, pecahan, logika, dan penalaran. Pilih game favoritmu di bawah ini!</p>
  </div>

  <div class="row g-4">
  <?php foreach ($games as $g): ?>
    <div class="col-md-6">
      <div class="card game-card h-100">
        <div class="game-head" style="background:<?= htmlspecialchars($g['warna']) ?>">
          <div class="game-ikon" aria-hidden="true"><?= $g['ikon'] ?></div>
          <div>
            <h2 class="fw-bold"><?= htmlspecialchars($g['nama']) ?></h2>
            <div class="materi"><?= htmlspecialchars($g['materi']) ?></div>
          </div>
          <?php if (!empty($g['badge'])): ?>
            <span class="badge-new"><?= htmlspecialchars($g['badge']) ?></span>
          <?php endif; ?>
        </div>
        <div class="card-body d-flex flex-column p-3 p-md-4">
          <p class="text-secondary flex-grow-1 mb-3"><?= htmlspecialchars($g['desc']) ?></p>
          <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-main rounded-pill" href="<?= htmlspecialchars($g['url']) ?>">Main Sekarang &rarr;</a>
            <?php if ($g['artikel']): ?>
              <a class="btn btn-outline-primary rounded-pill px-3" href="<?= htmlspecialchars($g['artikel']) ?>"><?= htmlspecialchars($g['artikel_label'] ?? 'Penjelasan Materi') ?></a>
            <?php endif; ?>
          </div>
          <?php if ($g['sumber']): ?>
            <p class="small text-muted mt-3 mb-0">Open source: <a href="<?= htmlspecialchars($g['sumber']) ?>" target="_blank" rel="noopener"><?= htmlspecialchars($g['sumber']) ?></a></p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
  </div>

  <div class="segera mt-4">
    <h2 class="h6 fw-bold mb-2">🚀 Segera Hadir</h2>
    <ul class="mb-0 small">
      <?php foreach ($segera as $s): ?><li><strong><?= htmlspecialchars($s[0]) ?></strong> — <?= htmlspecialchars($s[1]) ?></li><?php endforeach; ?>
    </ul>
  </div>
  <p class="small mt-4 text-center text-secondary">Game open source dipasang dengan atribusi dan tautan ke repositori GitHub aslinya sesuai lisensinya.</p>
</div>
</body>
</html>
