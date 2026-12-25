<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<title>Glosarium Rumus dan Tabel Matematika | MATHDOSMAN</title>
<meta name="description" content="Referensi cepat MathDosman: tabel trigonometri sudut istimewa, kuadrat dan akar 1-100, bilangan prima, dan rumus-rumus penting matematika SMA.">
<link rel="canonical" href="https://mathdosman.my.id/glosarium.php">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body style="background:#fff"><div class="container py-5" style="max-width:900px">
<a href="/" class="text-decoration-none">&larr; Beranda MathDosman</a>
<h1 class="fw-bold mt-3">📚 Glosarium Rumus dan Tabel</h1>
<p class="lead">Referensi cepat yang paling sering dicari siswa. Simpan halaman ini untuk belajar dan ujian.</p>

<h2 class="h4 fw-bold mt-5">Tabel Trigonometri Sudut Istimewa</h2>
<div class="table-responsive"><table class="table table-bordered text-center">
<tr><th>Sudut</th><th>0°</th><th>30°</th><th>45°</th><th>60°</th><th>90°</th></tr>
<tr><th>sin</th><td>0</td><td>1/2</td><td>½√2</td><td>½√3</td><td>1</td></tr>
<tr><th>cos</th><td>1</td><td>½√3</td><td>½√2</td><td>1/2</td><td>0</td></tr>
<tr><th>tan</th><td>0</td><td>⅓√3</td><td>1</td><td>√3</td><td>—</td></tr>
</table></div>

<h2 class="h4 fw-bold mt-5">Kuadrat dan Akar 1–30</h2>
<div class="table-responsive"><table class="table table-bordered text-center">
<tr><th>n</th><?php for($i=1;$i<=15;$i++) echo "<td>$i</td>"; ?></tr>
<tr><th>n²</th><?php for($i=1;$i<=15;$i++) echo "<td>".($i*$i)."</td>"; ?></tr>
<tr><th>n</th><?php for($i=16;$i<=30;$i++) echo "<td>$i</td>"; ?></tr>
<tr><th>n²</th><?php for($i=16;$i<=30;$i++) echo "<td>".($i*$i)."</td>"; ?></tr>
</table></div>

<h2 class="h4 fw-bold mt-5">Bilangan Prima sampai 100</h2>
<p class="fs-5">2, 3, 5, 7, 11, 13, 17, 19, 23, 29, 31, 37, 41, 43, 47, 53, 59, 61, 67, 71, 73, 79, 83, 89, 97</p>

<h2 class="h4 fw-bold mt-5">Rumus Penting</h2>
<div class="row g-3">
<?php
$rumus=[
 ['Barisan Aritmetika','U<sub>n</sub> = a + (n−1)b &nbsp;·&nbsp; S<sub>n</sub> = n/2 · (2a + (n−1)b)'],
 ['Barisan Geometri','U<sub>n</sub> = a·r<sup>n−1</sup> &nbsp;·&nbsp; S<sub>n</sub> = a(r<sup>n</sup>−1)/(r−1)'],
 ['Persamaan Kuadrat','x = (−b ± √(b²−4ac)) / 2a &nbsp;·&nbsp; D = b²−4ac'],
 ['Turunan','(x<sup>n</sup>)′ = n·x<sup>n−1</sup> &nbsp;·&nbsp; (sin x)′ = cos x &nbsp;·&nbsp; (cos x)′ = −sin x'],
 ['Integral','∫x<sup>n</sup> dx = x<sup>n+1</sup>/(n+1) + C'],
 ['Peluang','P(A) = n(A)/n(S) &nbsp;·&nbsp; <sub>n</sub>C<sub>r</sub> = n!/(r!(n−r)!)'],
 ['Statistika','Rata-rata = Σx/n &nbsp;·&nbsp; garis regresi ŷ = a + bx'],
 ['Logaritma','<sup>a</sup>log b = c ⇔ a<sup>c</sup> = b &nbsp;·&nbsp; <sup>a</sup>log(xy) = <sup>a</sup>log x + <sup>a</sup>log y'],
 ['Trigonometri','sin²x + cos²x = 1 &nbsp;·&nbsp; aturan sinus a/sin A = b/sin B = c/sin C'],
 ['Lingkaran','(x−a)² + (y−b)² = r² &nbsp;·&nbsp; luas = πr², keliling = 2πr'],
];
foreach($rumus as $r) echo '<div class="col-md-6"><div class="card shadow-sm h-100" style="border-radius:1rem"><div class="card-body"><h3 class="h6 fw-bold">'.htmlspecialchars($r[0]).'</h3><p class="mb-0">'.$r[1].'</p></div></div></div>';
?>
</div>
<p class="mt-4">Butuh pembahasan lengkapnya? Jelajahi <a href="daftar-isi.php">daftar isi materi</a> atau kerjakan <a href="game/">game matematika</a>.</p>
</div></body></html>
