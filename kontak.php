<?php
$page_title = 'Kontak';
$use_print_soal_css = true;
$body_class = 'front-page';

include __DIR__ . '/includes/header.php';
?>
<div class="row">
    <div class="col-12 col-lg-10 mx-auto">
        <div class="home-hero mb-3">
            <div class="text-uppercase small text-muted mb-1">Kontak</div>
            <h1 class="h4 mb-2">Hubungi Pengajar &amp; Pengelola</h1>
            <p class="text-muted mb-0">Untuk masukan materi, koreksi soal, kerja sama pendidikan, atau pertanyaan seputar perangkat ajar Matematika SMA.</p>
        </div>

        <?php if (function_exists('mathdosman_render_author_box')) echo mathdosman_render_author_box(); ?>

        <div class="card post-detail">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <div class="border rounded p-3 h-100">
                            <div class="fw-semibold mb-1"><i class="ti ti-mail me-1 text-primary"></i>Email Resmi</div>
                            <div class="text-muted small">Untuk kerja sama, saran materi, dan masukan umum.</div>
                            <a class="d-inline-block mt-2 fw-semibold" href="mailto:mathdosman@gmail.com">mathdosman@gmail.com</a>
                            <div class="text-muted small mt-2">Sertakan link halaman/ID soal bila terkait perbaikan materi.</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="border rounded p-3 h-100">
                            <div class="fw-semibold mb-1"><i class="ti ti-brand-instagram me-1 text-danger"></i>Instagram Penulis</div>
                            <div class="text-muted small">Terhubung langsung dengan penulis Mathdosman.</div>
                            <a class="d-inline-block mt-2 fw-semibold text-danger text-decoration-none" href="https://www.instagram.com/iptdarmaputra/" target="_blank" rel="noopener noreferrer">
                                <i class="ti ti-arrow-up-right"></i> @iptdarmaputra
                            </a>
                            <div class="text-muted small mt-2">Update seputar dunia edukasi &amp; matematika.</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="border rounded p-3 h-100">
                            <div class="fw-semibold mb-1"><i class="ti ti-clock me-1 text-info"></i>Jam Layanan</div>
                            <div class="text-muted">Senin–Jumat, 08:00–16:00 WITA</div>
                            <div class="text-muted small mt-2">Respon pesan akan disesuaikan dengan antrean.</div>
                        </div>
                    </div>
                </div>

                <hr>

                <h2 class="h6">Saran agar cepat ditangani</h2>
                <ul class="text-muted small mb-0">
                    <li>Tulis judul yang jelas (contoh: “Soal #1234 salah kunci jawaban”).</li>
                    <li>Sertakan link halaman yang bermasalah atau ID paket/soal.</li>
                    <li>Sertakan tangkapan layar jika diperlukan.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
