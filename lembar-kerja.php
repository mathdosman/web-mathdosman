<?php
require_once __DIR__ . '/config/bootstrap.php';
require_once __DIR__ . '/includes/session.php';
app_session_start();

$page_title = 'Lembar Kerja Matematika PDF Siap Cetak';
$meta_description = 'Unduh lembar kerja matematika PDF siap cetak MathDosman untuk guru, orang tua, dan siswa, lengkap dengan kunci jawaban.';
require_once __DIR__ . '/includes/header.php';
?>
<div class="container py-4 py-md-5" style="max-width:860px">
  <h1 class="fw-bold mb-2">🖨️ Lembar Kerja PDF Siap Cetak</h1>
  <p class="lead text-secondary">Untuk guru, orang tua, dan siswa: unduh, cetak, kerjakan. Kamu juga bisa mencetak LKPD langsung dari setiap halaman paket soal di <a href="daftar-isi.php">Daftar Isi</a>.</p>
  <div class="row g-3 mt-1">
    <div class="col-md-6">
      <div class="card shadow-sm h-100 rounded-4 border">
        <div class="card-body d-flex flex-column">
          <h2 class="h5 fw-bold">TKA Matematika SMA 2025 &mdash; 25 Soal</h2>
          <p class="text-secondary flex-grow-1">Paket lengkap model setipe TKA Matematika wajib: himpunan, eksponen, fungsi, statistika, peluang, dan lainnya.</p>
          <a class="btn btn-warning fw-bold rounded-pill align-self-start px-4" href="/lembar-kerja/lembar-kerja-tka-matematika-2025.pdf" download>Unduh PDF</a>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card shadow-sm h-100 rounded-4 border">
        <div class="card-body d-flex flex-column">
          <h2 class="h5 fw-bold">TKA Matematika &mdash; 15 Soal Pertama</h2>
          <p class="text-secondary flex-grow-1">Versi lebih pendek untuk latihan satu pertemuan kelas.</p>
          <a class="btn btn-warning fw-bold rounded-pill align-self-start px-4" href="/lembar-kerja/lembar-kerja-tka-15-soal.pdf" download>Unduh PDF</a>
        </div>
      </div>
    </div>
  </div>
  <p class="mt-4 text-secondary">Lembar kerja baru akan ditambahkan berkala dari paket soal terbaru. Kerjakan versi interaktifnya di <a href="simulasi.php">simulasi CAT berwaktu</a>.</p>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
