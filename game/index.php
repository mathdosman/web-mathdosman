<?php
$games = [
  ['ikon'=>'⚡','warna'=>'linear-gradient(135deg,#f59e0b,#ef4444)','nama'=>'Mini Game Hitung Cepat','materi'=>'Aritmetika dasar: penjumlahan dan pengurangan','desc'=>'Latih kecepatan berhitung tambah dan kurang melawan waktu. Game bawaan MathDosman untuk pemanasan sebelum belajar.','url'=>'/game_math_public.php','artikel'=>null,'sumber'=>null],
  ['ikon'=>'🔢','warna'=>'linear-gradient(135deg,#2563eb,#7c3aed)','nama'=>'Game 2048 Matematika','materi'=>'Eksponen pangkat dua dan barisan geometri','desc'=>'Gabungkan ubin 2, 4, 8, 16, ... sampai mencapai 2048 = 2 pangkat 11. Latih pemahaman pangkat dua sambil menyusun strategi.','url'=>'/game/2048/','artikel'=>'/post.php?slug=game-2048-matematika-pangkat-dua','sumber'=>'https://github.com/gabrielecirulli/2048'],
  ['ikon'=>'🧠','warna'=>'linear-gradient(135deg,#059669,#0ea5e9)','nama'=>'Mental Math','materi'=>'Aritmetika cepat: tambah, kurang, kali, bagi','desc'=>'Kerjakan sebanyak mungkin soal empat operasi dalam 60 detik. Latih kecepatan dan ketepatan berhitung, bekal TIU CPNS dan TKA.','url'=>'/game/mental-math/','artikel'=>'/post.php?slug=game-mental-math-aritmetika-cepat','sumber'=>'https://github.com/jpbida/math-game'],
  ['ikon'=>'🧩','warna'=>'linear-gradient(135deg,#db2777,#f59e0b)','nama'=>'Sudoku','materi'=>'Logika, eliminasi, dan penalaran','desc'=>'Isi angka 1-9 di papan 9x9 tanpa berulang di baris, kolom, dan kotak 3x3. Latih logika dan ketelitian.','url'=>'/game/sudoku/','artikel'=>'/post.php?slug=game-sudoku-logika-penalaran','sumber'=>'https://github.com/vincenzo-afk/sudokuflow'],
  ['ikon'=>'✖️','warna'=>'linear-gradient(135deg,#0891b2,#22c55e)','nama'=>'Kelancaran Berhitung','materi'=>'Fakta perkalian 1-10','desc'=>'Pilih jawaban perkalian yang benar, 20 soal, kejar skor tertinggi dan waktu tercepat. Fondasi semua materi aljabar.','url'=>'/game/kelancaran-berhitung/','artikel'=>'/post.php?slug=game-kelancaran-berhitung-perkalian','sumber'=>'https://github.com/CarnegieLearning/MathFluency'],
];
$segera = [['Puzzle Blok dan Grafik','Geometri dan fungsi']];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml"><link rel="apple-touch-icon" href="/assets/img/favicon.svg"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Game Matematika — Bermain Sambil Belajar | MATHDOSMAN</title>
<meta name="description" content="Kumpulan game matematika MathDosman: Mini Game Hitung Cepat, Game 2048 pangkat dua, dan game lain yang akan datang. Setiap game dilengkapi penjelasan materi yang dilatih.">
<link rel="canonical" href="https://mathdosman.my.id/game/">
<meta property="og:title" content="Game Matematika — Bermain Sambil Belajar | MATHDOSMAN">
<meta property="og:description" content="Kumpulan game matematika MathDosman lengkap dengan penjelasan materi yang dilatih setiap game.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://mathdosman.my.id/game/">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#ffffff;min-height:100vh;color:#0f172a}
.hero{color:#0f172a;text-align:center;padding:2.5rem 1rem 1rem}
.hero h1{font-size:2.6rem}
.hero p{color:#475569}
.game-card{border:none;border-radius:1.25rem;overflow:hidden;transition:transform .18s,box-shadow .18s;box-shadow:0 8px 24px rgba(15,23,42,.12)}
.game-card:hover{transform:translateY(-6px) scale(1.01);box-shadow:0 16px 36px rgba(15,23,42,.18)}
.game-head{color:#fff;padding:1.4rem 1.4rem 1rem;display:flex;align-items:center;gap:1rem}
.game-ikon{font-size:2.6rem;background:rgba(255,255,255,.22);border-radius:1rem;width:72px;height:72px;display:flex;align-items:center;justify-content:center;flex:none}
.game-head h2{margin:0;color:#fff}
.game-head .materi{color:#e0f2fe;font-weight:600;font-size:.9rem}
.btn-main{background:#facc15;border:none;font-weight:800;color:#111827}
.btn-main:hover{background:#fde047;color:#111827}
.segera{background:#f8fafc;border:1px dashed #cbd5e1;border-radius:1rem;color:#334155;padding:1rem 1.25rem}
a.back{color:#2563eb}
</style>
</head>
<body>
<div class="container py-5" style="max-width:900px">
  <a href="/" class="back text-decoration-none">&larr; Kembali ke Beranda MathDosman</a>
  <div class="hero">
    <div style="font-size:3rem">🎮</div>
    <h1 class="fw-bold">Game Matematika</h1>
    <p class="lead">Bermain sambil belajar. Setiap game melatih materi tertentu dan dilengkapi penjelasan materinya.</p>
  </div>
  <div class="row g-4 mt-2">
  <?php foreach ($games as $g): ?>
    <div class="col-md-6">
      <div class="card game-card h-100">
        <div class="game-head" style="background:<?= htmlspecialchars($g['warna']) ?>">
          <div class="game-ikon"><?= $g['ikon'] ?></div>
          <div><h2 class="h4 fw-bold"><?= htmlspecialchars($g['nama']) ?></h2>
          <div class="materi"><?= htmlspecialchars($g['materi']) ?></div></div>
        </div>
        <div class="card-body d-flex flex-column">
        <p class="flex-grow-1"><?= htmlspecialchars($g['desc']) ?></p>
        <div class="d-flex flex-wrap gap-2">
          <a class="btn btn-main rounded-pill px-4" href="<?= htmlspecialchars($g['url']) ?>">Main Sekarang</a>
          <?php if ($g['artikel']): ?><a class="btn btn-outline-primary rounded-pill" href="<?= htmlspecialchars($g['artikel']) ?>">Penjelasan Materi</a><?php endif; ?>
        </div>
        <?php if ($g['sumber']): ?><p class="small text-muted mt-3 mb-0">Open source: <a href="<?= htmlspecialchars($g['sumber']) ?>" target="_blank" rel="noopener"><?= htmlspecialchars($g['sumber']) ?></a></p><?php endif; ?>
      </div></div>
    </div>
  <?php endforeach; ?>
  </div>
  <div class="segera mt-5">
  <h2 class="h5 fw-bold">🚀 Segera Hadir</h2>
  <ul class="mb-0">
  <?php foreach ($segera as $s): ?><li><strong><?= htmlspecialchars($s[0]) ?></strong> — <?= htmlspecialchars($s[1]) ?></li><?php endforeach; ?>
  </ul></div>
  <p class="small mt-4" style="color:#64748b">Game open source dipasang dengan atribusi dan tautan ke repositori GitHub aslinya sesuai lisensinya.</p>
</div>
</body>
</html>
