<?php
require_once __DIR__ . '/config/bootstrap.php';
require_once __DIR__ . '/includes/session.php';
app_session_start();

$page_title = 'Glosarium Rumus dan Tabel Matematika';
$meta_description = 'Referensi cepat MathDosman: tabel trigonometri sudut istimewa, kuadrat dan akar 1-30, bilangan prima, dan rumus-rumus penting matematika SMA.';
require_once __DIR__ . '/includes/header.php';
?>
<div class="container py-4 py-md-5" style="max-width:920px">
  <h1 class="fw-bold mb-2">📚 Glosarium Rumus dan Tabel</h1>
  <p class="lead text-secondary">Referensi cepat yang paling sering dicari siswa. Simpan halaman ini untuk belajar dan ujian.</p>

  <h2 class="h4 fw-bold mt-4">Tabel Trigonometri Sudut Istimewa</h2>
  <div class="table-responsive">
    <table class="table table-bordered text-center align-middle bg-body">
      <thead class="table-light"><tr><th>Sudut</th><th>0&deg;</th><th>30&deg;</th><th>45&deg;</th><th>60&deg;</th><th>90&deg;</th></tr></thead>
      <tbody>
        <tr><th>sin</th><td>0</td><td>1/2</td><td>&frac12;&radic;2</td><td>&frac12;&radic;3</td><td>1</td></tr>
        <tr><th>cos</th><td>1</td><td>&frac12;&radic;3</td><td>&frac12;&radic;2</td><td>1/2</td><td>0</td></tr>
        <tr><th>tan</th><td>0</td><td>&#8531;&radic;3</td><td>1</td><td>&radic;3</td><td>&mdash;</td></tr>
      </tbody>
    </table>
  </div>

  <h2 class="h4 fw-bold mt-4">Kuadrat dan Akar 1&ndash;30</h2>
  <div class="table-responsive">
    <table class="table table-bordered text-center align-middle bg-body">
      <tr><th class="table-light">n</th><?php for($i=1;$i<=15;$i++) echo "<td>$i</td>"; ?></tr>
      <tr><th class="table-light">n&sup2;</th><?php for($i=1;$i<=15;$i++) echo "<td>".($i*$i)."</td>"; ?></tr>
      <tr><th class="table-light">n</th><?php for($i=16;$i<=30;$i++) echo "<td>$i</td>"; ?></tr>
      <tr><th class="table-light">n&sup2;</th><?php for($i=16;$i<=30;$i++) echo "<td>".($i*$i)."</td>"; ?></tr>
    </table>
  </div>

  <h2 class="h4 fw-bold mt-4">Bilangan Prima sampai 100</h2>
  <p class="fs-5">2, 3, 5, 7, 11, 13, 17, 19, 23, 29, 31, 37, 41, 43, 47, 53, 59, 61, 67, 71, 73, 79, 83, 89, 97</p>

  <h2 class="h4 fw-bold mt-4">Rumus Penting</h2>
  <div class="row g-3">
  <?php
  $rumus=[
   ['Barisan Aritmetika','U<sub>n</sub> = a + (n&minus;1)b &nbsp;&middot;&nbsp; S<sub>n</sub> = n/2 &middot; (2a + (n&minus;1)b)'],
   ['Barisan Geometri','U<sub>n</sub> = a&middot;r<sup>n&minus;1</sup> &nbsp;&middot;&nbsp; S<sub>n</sub> = a(r<sup>n</sup>&minus;1)/(r&minus;1)'],
   ['Persamaan Kuadrat','x = (&minus;b &plusmn; &radic;(b&sup2;&minus;4ac)) / 2a &nbsp;&middot;&nbsp; D = b&sup2;&minus;4ac'],
   ['Turunan','(x<sup>n</sup>)&prime; = n&middot;x<sup>n&minus;1</sup> &nbsp;&middot;&nbsp; (sin x)&prime; = cos x &nbsp;&middot;&nbsp; (cos x)&prime; = &minus;sin x'],
   ['Integral','&int;x<sup>n</sup> dx = x<sup>n+1</sup>/(n+1) + C'],
   ['Peluang','P(A) = n(A)/n(S) &nbsp;&middot;&nbsp; <sub>n</sub>C<sub>r</sub> = n!/(r!(n&minus;r)!)'],
   ['Statistika','Rata-rata = &Sigma;x/n &nbsp;&middot;&nbsp; garis regresi &ycirc; = a + bx'],
   ['Logaritma','<sup>a</sup>log b = c &hArr; a<sup>c</sup> = b &nbsp;&middot;&nbsp; <sup>a</sup>log(xy) = <sup>a</sup>log x + <sup>a</sup>log y'],
   ['Trigonometri','sin&sup2;x + cos&sup2;x = 1 &nbsp;&middot;&nbsp; aturan sinus a/sin A = b/sin B = c/sin C'],
   ['Lingkaran','(x&minus;a)&sup2; + (y&minus;b)&sup2; = r&sup2; &nbsp;&middot;&nbsp; luas = &pi;r&sup2;, keliling = 2&pi;r'],
  ];
  foreach($rumus as $r) echo '<div class="col-md-6"><div class="card shadow-sm h-100 rounded-4 border"><div class="card-body"><h3 class="h6 fw-bold">'.htmlspecialchars($r[0]).'</h3><p class="mb-0">'.$r[1].'</p></div></div></div>';
  ?>
  </div>
  <p class="mt-4 text-secondary">Butuh pembahasan lengkapnya? Jelajahi <a href="daftar-isi.php">daftar isi materi</a> atau kerjakan <a href="game/">game matematika</a>.</p>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
