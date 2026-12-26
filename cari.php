<?php
require_once __DIR__ . '/config/bootstrap.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/session.php';
app_session_start();

$q = trim((string)($_GET['q'] ?? ''));
$jalur = strtolower(trim((string)($_GET['jalur'] ?? '')));

$jalurConfigs = [
    'smp' => [
        'title' => 'Jalur Belajar Matematika SMP',
        'badge' => 'SMP (Kelas 7–9)',
        'icon'  => 'ti ti-backpack',
        'color' => '#0284c7',
        'desc'  => 'Kumpulan materi fondasi dan latihan soal yang relevan untuk siswa SMP. Saat ini fokus utama MathDosman adalah jenjang SMA, namun bab-bab dasar berikut sudah tersedia lengkap dan terus kami tambah.',
        'cat_ids' => [12, 2, 4, 7, 29, 30],
        'pa_kelas' => '',
    ],
    'sma-10' => [
        'title' => 'Jalur Belajar Matematika SMA Kelas 10 (Fase E)',
        'badge' => 'SMA Kelas 10 · Fase E',
        'icon'  => 'ti ti-number-10',
        'color' => '#2563eb',
        'desc'  => 'Alur belajar runtut Kurikulum Merdeka Kelas X: Eksponen, Logaritma, Barisan & Deret, Vektor, Trigonometri Dasar, SPLTV, Fungsi Kuadrat, Statistika, Peluang, serta persiapan PAS/PAT.',
        'cat_ids' => [2, 3, 26, 24, 14, 7, 40, 41, 29, 30, 36],
        'pa_kelas' => '10',
    ],
    'sma-11' => [
        'title' => 'Jalur Belajar Matematika SMA Kelas 11 (Fase F)',
        'badge' => 'SMA Kelas 11 · Fase F',
        'icon'  => 'ti ti-number-11',
        'color' => '#7c3aed',
        'desc'  => 'Materi Matematika Wajib & Tingkat Lanjut Kelas XI: Fungsi Komposisi & Invers, Lingkaran, Statistika Bivariat, Polinomial, Matriks, Transformasi Geometri, Trigonometri Lanjut, Program Linear, serta PAS/PAT.',
        'cat_ids' => [6, 9, 28, 5, 23, 10, 15, 16, 32, 37],
        'pa_kelas' => '11',
    ],
    'sma-12' => [
        'title' => 'Jalur Belajar Matematika SMA Kelas 12 (Fase F+)',
        'badge' => 'SMA Kelas 12 · Fase F+',
        'icon'  => 'ti ti-number-12',
        'color' => '#059669',
        'desc'  => 'Materi Matematika Wajib & Tingkat Lanjut Kelas XII serta persiapan ujian akhir: Dimensi Tiga, Peluang, Limit, Turunan, Integral, Analisis Kompleks, dan Paket Ujian Sekolah.',
        'cat_ids' => [11, 30, 18, 19, 20, 42, 21, 53, 38],
        'pa_kelas' => '12',
    ],
];

$activeJalur = $jalurConfigs[$jalur] ?? null;

$matchedCats = [];
$matchedContents = [];
$matchedPackages = [];
$matchedPerangkat = [];

if (isset($pdo) && ($pdo instanceof PDO)) {
    try {
        if ($q !== '') {
            $like = '%' . $q . '%';

            $stCat = $pdo->prepare('
                SELECT c.id, c.name, c.slug, c.subtitle, c.description, p.name AS parent_name,
                       (SELECT COUNT(*) FROM contents ct WHERE ct.category_id = c.id AND ct.status = "published") AS total_materi,
                       (SELECT COUNT(*) FROM packages pk WHERE pk.category_id = c.id AND pk.status = "published" AND COALESCE(pk.is_exam,0)=0) AS total_paket
                FROM categories c
                LEFT JOIN categories p ON p.id = c.parent_id
                WHERE c.is_active = 1 AND (c.name LIKE :q1 OR c.subtitle LIKE :q2 OR c.description LIKE :q3)
                ORDER BY (c.parent_id IS NULL) ASC, c.name ASC
                LIMIT 12
            ');
            $stCat->execute([':q1' => $like, ':q2' => $like, ':q3' => $like]);
            $matchedCats = $stCat->fetchAll(PDO::FETCH_ASSOC);

            $stCt = $pdo->prepare('
                SELECT ct.id, ct.title, ct.slug, ct.excerpt, ct.reading_time,
                       COALESCE(ct.updated_at, ct.published_at, ct.created_at) AS display_date,
                       c.name AS cat_name
                FROM contents ct
                LEFT JOIN categories c ON c.id = ct.category_id
                WHERE ct.status = "published"
                  AND (ct.title LIKE :q1 OR ct.excerpt LIKE :q2 OR ct.materi LIKE :q3 OR ct.submateri LIKE :q4 OR c.name LIKE :q5)
                ORDER BY CASE WHEN ct.title LIKE :q6 THEN 0 ELSE 1 END, COALESCE(ct.updated_at, ct.published_at) DESC
                LIMIT 24
            ');
            $stCt->execute([
                ':q1' => $like, ':q2' => $like, ':q3' => $like,
                ':q4' => $like, ':q5' => $like, ':q6' => $like,
            ]);
            $matchedContents = $stCt->fetchAll(PDO::FETCH_ASSOC);

            $stPk = $pdo->prepare('
                SELECT pk.id, pk.code, pk.name, pk.description, c.name AS cat_name,
                       (SELECT COUNT(*) FROM package_questions pq WHERE pq.package_id = pk.id) AS total_soal
                FROM packages pk
                LEFT JOIN categories c ON c.id = pk.category_id
                WHERE pk.status = "published" AND COALESCE(pk.is_exam, 0) = 0
                  AND (pk.name LIKE :q1 OR pk.description LIKE :q2 OR pk.materi LIKE :q3 OR c.name LIKE :q4)
                ORDER BY CASE WHEN pk.name LIKE :q5 THEN 0 ELSE 1 END, pk.id DESC
                LIMIT 16
            ');
            $stPk->execute([':q1' => $like, ':q2' => $like, ':q3' => $like, ':q4' => $like, ':q5' => $like]);
            $matchedPackages = $stPk->fetchAll(PDO::FETCH_ASSOC);
        } elseif ($activeJalur !== null && !empty($activeJalur['cat_ids'])) {
            $ids = array_map('intval', $activeJalur['cat_ids']);
            $ph = implode(',', array_fill(0, count($ids), '?'));
            $orderCase = 'CASE c.id ';
            foreach ($ids as $pos => $cid) {
                $orderCase .= 'WHEN ' . $cid . ' THEN ' . $pos . ' ';
            }
            $orderCase .= 'ELSE 999 END';

            $stCat = $pdo->prepare("
                SELECT c.id, c.name, c.slug, c.subtitle, c.description, p.name AS parent_name,
                       (SELECT COUNT(*) FROM contents ct WHERE ct.category_id = c.id AND ct.status = 'published') AS total_materi,
                       (SELECT COUNT(*) FROM packages pk WHERE pk.category_id = c.id AND pk.status = 'published' AND COALESCE(pk.is_exam,0)=0) AS total_paket
                FROM categories c
                LEFT JOIN categories p ON p.id = c.parent_id
                WHERE c.is_active = 1 AND c.id IN ({$ph})
                ORDER BY {$orderCase}
            ");
            $stCat->execute($ids);
            $matchedCats = $stCat->fetchAll(PDO::FETCH_ASSOC);

            $stCt = $pdo->prepare("
                SELECT ct.id, ct.title, ct.slug, ct.excerpt, ct.reading_time,
                       COALESCE(ct.updated_at, ct.published_at, ct.created_at) AS display_date,
                       c.name AS cat_name
                FROM contents ct
                LEFT JOIN categories c ON c.id = ct.category_id
                WHERE ct.status = 'published' AND ct.category_id IN ({$ph}) AND COALESCE(ct.`order`, 0) < 90
                ORDER BY COALESCE(ct.updated_at, ct.published_at) DESC
                LIMIT 12
            ");
            $stCt->execute($ids);
            $matchedContents = $stCt->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch (Throwable $e) {
        // Fallback aman
    }
}

if ($q !== '' && is_file(__DIR__ . '/perangkat-ajar/data/registry.php')) {
    require_once __DIR__ . '/perangkat-ajar/data/registry.php';
    $qLower = strtolower($q);
    foreach (pa_load_all_docs() as $doc) {
        $hay = strtolower(($doc['title'] ?? '') . ' ' . ($doc['summary'] ?? '') . ' ' . ($doc['jalur'] ?? '') . ' kelas ' . ($doc['kelas'] ?? ''));
        if (strpos($hay, $qLower) !== false) {
            $matchedPerangkat[] = $doc;
            if (count($matchedPerangkat) >= 8) break;
        }
    }
}

if ($q !== '') {
    $page_title = 'Hasil Pencarian: ' . $q;
} elseif ($activeJalur !== null) {
    $page_title = $activeJalur['title'];
} else {
    $page_title = 'Cari Materi, Soal, & Perangkat Ajar';
}

include __DIR__ . '/includes/header.php';
$totalFound = count($matchedCats) + count($matchedContents) + count($matchedPackages) + count($matchedPerangkat);
?>

<div class="container py-4" style="max-width: 1080px;">
    <!-- Header Pencarian / Jalur -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden"
         style="background: linear-gradient(135deg, #0b1d3a 0%, #163263 65%, #1e40af 100%); color: #fff;">
        <div class="card-body p-3 p-sm-4">
            <?php if ($activeJalur !== null && $q === ''): ?>
                <span class="badge bg-white text-primary rounded-pill px-3 py-1 fw-bold mb-2 d-inline-flex align-items-center gap-1">
                    <i class="<?php echo htmlspecialchars($activeJalur['icon']); ?>"></i>
                    <?php echo htmlspecialchars($activeJalur['badge']); ?>
                </span>
                <h1 class="h3 fw-bold text-white mb-2"><?php echo htmlspecialchars($activeJalur['title']); ?></h1>
                <p class="text-white opacity-90 small mb-3" style="max-width: 760px; line-height: 1.55;">
                    <?php echo htmlspecialchars($activeJalur['desc']); ?>
                </p>
                <?php if ($activeJalur['pa_kelas'] !== ''): ?>
                    <a href="perangkat-ajar.php?kelas=<?php echo urlencode($activeJalur['pa_kelas']); ?>"
                       class="btn btn-accent btn-sm rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1 mb-3">
                        <i class="ti ti-file-certificate"></i> Perangkat Ajar Guru Kelas <?php echo htmlspecialchars($activeJalur['pa_kelas']); ?> (PDF &amp; Word)
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <h1 class="h3 fw-bold text-white mb-2">
                    <?php echo $q !== '' ? 'Hasil Pencarian: "' . htmlspecialchars($q) . '"' : 'Cari Materi, Soal, & Perangkat Ajar'; ?>
                </h1>
                <p class="text-white opacity-90 small mb-3">
                    Ketik nama topik seperti <strong>eksponen</strong>, <strong>trigonometri</strong>, <strong>peluang</strong>, <strong>matriks</strong>, atau <strong>integral</strong>.
                </p>
            <?php endif; ?>

            <form action="cari.php" method="get" class="d-flex align-items-center bg-white rounded-pill p-1 shadow-sm" style="max-width: 620px;">
                <i class="ti ti-search text-secondary fs-5 ms-3 me-2 flex-shrink-0"></i>
                <input type="search"
                       name="q"
                       value="<?php echo htmlspecialchars($q); ?>"
                       class="form-control border-0 shadow-none bg-transparent text-dark px-1"
                       placeholder="Cari materi atau soal, contoh: eksponen, trigonometri, peluang..."
                       aria-label="Cari materi atau soal">
                <button type="submit" class="btn btn-accent btn-sm rounded-pill px-3 py-2 fw-bold flex-shrink-0">
                    Cari
                </button>
            </form>

            <!-- Pintasan Jalur Audiens -->
            <div class="d-flex flex-wrap gap-2 mt-3">
                <a href="cari.php?jalur=smp" class="btn btn-sm rounded-pill <?php echo $jalur === 'smp' ? 'btn-light text-primary fw-bold' : 'btn-outline-light'; ?>">SMP</a>
                <a href="cari.php?jalur=sma-10" class="btn btn-sm rounded-pill <?php echo $jalur === 'sma-10' ? 'btn-light text-primary fw-bold' : 'btn-outline-light'; ?>">SMA Kelas 10</a>
                <a href="cari.php?jalur=sma-11" class="btn btn-sm rounded-pill <?php echo $jalur === 'sma-11' ? 'btn-light text-primary fw-bold' : 'btn-outline-light'; ?>">SMA Kelas 11</a>
                <a href="cari.php?jalur=sma-12" class="btn btn-sm rounded-pill <?php echo $jalur === 'sma-12' ? 'btn-light text-primary fw-bold' : 'btn-outline-light'; ?>">SMA Kelas 12</a>
                <a href="kategori.php?slug=bank-soal-ptn-tka" class="btn btn-sm btn-outline-light rounded-pill">UTBK / TKA</a>
                <a href="kategori.php?slug=prediksi-skd-cpns" class="btn btn-sm btn-outline-light rounded-pill">CPNS SKD</a>
                <a href="perangkat-ajar.php" class="btn btn-sm btn-outline-warning rounded-pill fw-semibold">Guru (Perangkat Ajar)</a>
            </div>
        </div>
    </div>

    <?php if ($q === '' && $activeJalur === null): ?>
        <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
            <i class="ti ti-compass fs-1 text-primary mb-2 d-block"></i>
            <h2 class="h5 fw-bold mb-1">Pilih Jalur Belajar atau Ketik Topik di Atas</h2>
            <p class="text-secondary small mb-0">Anda bisa mencari judul materi, bab kurikulum, paket soal latihan, maupun perangkat ajar guru secara langsung.</p>
        </div>
    <?php elseif ($totalFound === 0): ?>
        <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
            <i class="ti ti-search-off fs-1 text-secondary mb-2 d-block"></i>
            <h2 class="h5 fw-bold mb-1">Belum ditemukan hasil untuk "<?php echo htmlspecialchars($q); ?>"</h2>
            <p class="text-secondary small mb-3">Coba kata kunci yang lebih singkat seperti <strong>eksponen</strong>, <strong>logaritma</strong>, <strong>lingkaran</strong>, <strong>matriks</strong>, atau <strong>peluang</strong>.</p>
            <div>
                <a href="index.php" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">Kembali ke Beranda</a>
            </div>
        </div>
    <?php else: ?>
        <?php if (!empty($matchedCats)): ?>
            <section class="mb-4">
                <h2 class="h5 fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class="ti ti-folders text-primary"></i>
                    <span><?php echo $activeJalur !== null && $q === '' ? 'Daftar Bab Kurikulum' : 'Bab & Kategori Terkait'; ?></span>
                    <span class="badge bg-primary-subtle text-primary rounded-pill"><?php echo count($matchedCats); ?></span>
                </h2>
                <div class="row g-3">
                    <?php foreach ($matchedCats as $c): ?>
                        <div class="col-12 col-md-6 col-lg-4">
                            <a href="kategori.php?slug=<?php echo urlencode((string)$c['slug']); ?>"
                               class="card h-100 border rounded-4 shadow-sm text-decoration-none card-link card-link-pop">
                                <div class="card-body p-3 d-flex flex-column">
                                    <?php if (!empty($c['parent_name'])): ?>
                                        <div class="small text-secondary mb-1"><?php echo htmlspecialchars((string)$c['parent_name']); ?></div>
                                    <?php endif; ?>
                                    <div class="fw-bold text-body mb-1"><?php echo htmlspecialchars((string)$c['name']); ?></div>
                                    <div class="mt-auto pt-2 border-top d-flex align-items-center justify-content-between small text-secondary">
                                        <span><?php echo (int)$c['total_materi']; ?> Materi &middot; <?php echo (int)$c['total_paket']; ?> Paket</span>
                                        <span class="text-primary fw-semibold">Buka <i class="ti ti-chevron-right"></i></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if (!empty($matchedContents)): ?>
            <section class="mb-4">
                <h2 class="h5 fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class="ti ti-book text-success"></i>
                    <span><?php echo $activeJalur !== null && $q === '' ? 'Materi Pilihan di Jalur Ini' : 'Materi & Pembahasan'; ?></span>
                    <span class="badge bg-success-subtle text-success rounded-pill"><?php echo count($matchedContents); ?></span>
                </h2>
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="list-group list-group-flush">
                        <?php foreach ($matchedContents as $ct): ?>
                            <a href="post.php?slug=<?php echo urlencode((string)$ct['slug']); ?>"
                               class="list-group-item list-group-item-action p-3 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
                                <div class="min-w-0">
                                    <div class="small text-secondary mb-1">
                                        <?php echo htmlspecialchars((string)($ct['cat_name'] ?? 'Materi')); ?>
                                        <?php if (!empty($ct['reading_time'])): ?>
                                            &middot; <?php echo (int)$ct['reading_time']; ?> mnt baca
                                        <?php endif; ?>
                                    </div>
                                    <div class="fw-bold text-body"><?php echo htmlspecialchars((string)$ct['title']); ?></div>
                                    <?php if (!empty($ct['excerpt'])): ?>
                                        <div class="small text-secondary text-truncate" style="max-width: 720px;"><?php echo htmlspecialchars((string)$ct['excerpt']); ?></div>
                                    <?php endif; ?>
                                </div>
                                <span class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold flex-shrink-0">
                                    Baca <i class="ti ti-chevron-right ms-1"></i>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <?php if (!empty($matchedPackages)): ?>
            <section class="mb-4">
                <h2 class="h5 fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class="ti ti-clipboard-list text-warning"></i>
                    <span>Paket Latihan Soal</span>
                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill"><?php echo count($matchedPackages); ?></span>
                </h2>
                <div class="row g-3">
                    <?php foreach ($matchedPackages as $pk): ?>
                        <div class="col-12 col-md-6">
                            <a href="paket.php?code=<?php echo urlencode((string)$pk['code']); ?>"
                               class="card h-100 border rounded-4 shadow-sm text-decoration-none card-link card-link-pop">
                                <div class="card-body p-3 d-flex flex-column">
                                    <div class="small text-secondary mb-1"><?php echo htmlspecialchars((string)($pk['cat_name'] ?? 'Bank Soal')); ?></div>
                                    <div class="fw-bold text-body mb-1"><?php echo htmlspecialchars((string)$pk['name']); ?></div>
                                    <div class="mt-auto pt-2 border-top d-flex align-items-center justify-content-between small text-secondary">
                                        <span><?php echo (int)$pk['total_soal']; ?> Butir Soal</span>
                                        <span class="text-primary fw-semibold">Kerjakan <i class="ti ti-chevron-right"></i></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if (!empty($matchedPerangkat)): ?>
            <section class="mb-4">
                <h2 class="h5 fw-bold mb-3 d-flex align-items-center gap-2">
                    <i class="ti ti-file-certificate text-info"></i>
                    <span>Perangkat Ajar Guru</span>
                    <span class="badge bg-info-subtle text-info-emphasis rounded-pill"><?php echo count($matchedPerangkat); ?></span>
                </h2>
                <div class="row g-3">
                    <?php foreach ($matchedPerangkat as $doc): ?>
                        <div class="col-12 col-md-6">
                            <a href="perangkat-ajar-view.php?slug=<?php echo urlencode((string)$doc['slug']); ?>"
                               class="card h-100 border rounded-4 shadow-sm text-decoration-none card-link card-link-pop">
                                <div class="card-body p-3 d-flex flex-column">
                                    <div class="small text-secondary mb-1">Kelas <?php echo htmlspecialchars((string)$doc['kelas']); ?> &middot; <?php echo htmlspecialchars((string)$doc['jalur']); ?></div>
                                    <div class="fw-bold text-body mb-1"><?php echo htmlspecialchars((string)$doc['title']); ?></div>
                                    <div class="mt-auto pt-2 border-top small text-primary fw-semibold">
                                        Edit Kop &amp; Unduh (PDF / Word) <i class="ti ti-chevron-right"></i>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
