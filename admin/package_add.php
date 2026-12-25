<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/security.php';
require_role('admin');

function generate_unique_package_code(PDO $pdo): string
{
    for ($attempt = 0; $attempt < 10; $attempt++) {
        try {
            $rand = bin2hex(random_bytes(3));
        } catch (Throwable $e) {
            $rand = dechex(random_int(0, 0xffffff));
        }

        $code = 'pkg-' . date('Ymd') . '-' . str_pad($rand, 6, '0', STR_PAD_LEFT);
        $code = substr($code, 0, 80);

        try {
            $stmt = $pdo->prepare('SELECT 1 FROM packages WHERE code = :c LIMIT 1');
            $stmt->execute([':c' => $code]);
            if (!$stmt->fetchColumn()) {
                return $code;
            }
        } catch (Throwable $e) {
            return $code;
        }
    }

    return 'pkg-' . time();
}

$errors = [];

if (app_runtime_migrations_enabled()) {
    // Ensure table/columns exist for older installs (opt-in).
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS packages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            code VARCHAR(80) NOT NULL UNIQUE,
            name VARCHAR(200) NOT NULL,
            subject_id INT NULL,
            materi VARCHAR(150) NULL,
            submateri VARCHAR(150) NULL,
            description TEXT NULL,
            status ENUM('draft','published') NOT NULL DEFAULT 'draft',
            published_at TIMESTAMP NULL DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    } catch (Throwable $e) {
    }

    function ensure_package_column(PDO $pdo, string $column, string $definition): void {
        try {
            $stmt = $pdo->prepare('SHOW COLUMNS FROM packages LIKE :col');
            $stmt->execute([':col' => $column]);
            $exists = (bool)$stmt->fetch();
            if (!$exists) {
                $pdo->exec('ALTER TABLE packages ADD COLUMN ' . $definition);
            }
        } catch (Throwable $e) {
        }
    }

    ensure_package_column($pdo, 'subject_id', 'subject_id INT NULL');
    ensure_package_column($pdo, 'materi', 'materi VARCHAR(150) NULL');
    ensure_package_column($pdo, 'submateri', 'submateri VARCHAR(150) NULL');
    ensure_package_column($pdo, 'published_at', 'published_at TIMESTAMP NULL DEFAULT NULL');
    ensure_package_column($pdo, 'intro_content_id', 'intro_content_id INT NULL');
}

$subjects = [];
try {
    $subjects = $pdo->query('SELECT id, name FROM subjects ORDER BY name ASC')->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
}

// Default subject: Matematika jika ada
$subjectId = 0;
try {
    $subjectId = (int)$pdo->query("SELECT id FROM subjects WHERE name LIKE '%Matematika%' ORDER BY id ASC LIMIT 1")->fetchColumn();
    if ($subjectId <= 0 && !empty($subjects)) {
        $subjectId = (int)$subjects[0]['id'];
    }
} catch (Throwable $e) {
    $subjectId = 0;
}
$materi = '';
$submateri = '';
$categoryOptions = [];
$categoryId = 0;
try {
    $catsRaw = $pdo->query('SELECT c.id, c.parent_id, c.name, p.name AS parent_name FROM categories c LEFT JOIN categories p ON p.id = c.parent_id WHERE c.is_active = 1 ORDER BY COALESCE(c.parent_id, c.id), c.parent_id IS NOT NULL, c.`order`, c.id')->fetchAll(PDO::FETCH_ASSOC);
    foreach ($catsRaw as $cr) {
        $lbl = !empty($cr['parent_name']) ? ($cr['parent_name'] . ' > ' . $cr['name']) : $cr['name'];
        $categoryOptions[] = ['id' => (int)$cr['id'], 'label' => $lbl];
    }
} catch (Throwable $e) {
    $categoryOptions = [];
}
$categoryId = (int)($_POST['category_id'] ?? 0);
$introContentId = 0;
$publishedAtInput = '';

$materials = [];
$submaterials = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subjectId = (int)($_POST['subject_id'] ?? $subjectId);
    $materi = trim((string)($_POST['materi'] ?? ''));
    $submateri = trim((string)($_POST['submateri'] ?? ''));
    $introContentId = (int)($_POST['intro_content_id'] ?? 0);
    $publishedAtInput = trim((string)($_POST['published_at'] ?? ''));

    if ($introContentId < 0) {
        $introContentId = 0;
    }

    if ($materi === '') {
        $submateri = '';
    }
}

$contentOptions = [];
try {
    $stmt = $pdo->query('SELECT id, type, title, slug, status, published_at, created_at
        FROM contents
        ORDER BY COALESCE(published_at, created_at) DESC, id DESC
        LIMIT 200');
    $contentOptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $contentOptions = [];
}

if ($subjectId > 0) {
    try {
        $stmt = $pdo->prepare('SELECT name FROM materials WHERE subject_id = :sid ORDER BY name ASC');
        $stmt->execute([':sid' => $subjectId]);
        $materials = $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (Throwable $e) {
    }
}

if ($subjectId > 0 && $materi !== '') {
    try {
        $stmt = $pdo->prepare('SELECT sm.name
            FROM submaterials sm
            JOIN materials m ON m.id = sm.material_id
            WHERE m.subject_id = :sid AND m.name = :materi
            ORDER BY sm.name ASC');
        $stmt->execute([':sid' => $subjectId, ':materi' => $materi]);
        $submaterials = $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (Throwable $e) {
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf_valid();
    $formAction = $_POST['form_action'] ?? 'save';

    if (!in_array($formAction, ['save', 'change_mapel', 'change_materi'], true)) {
        $formAction = 'save';
    }

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = $_POST['status'] ?? 'draft';
    $publishedAtInput = trim((string)($_POST['published_at'] ?? $publishedAtInput));

    // Materi (konten)
    $introContentId = (int)($_POST['intro_content_id'] ?? $introContentId);
    if ($introContentId < 0) {
        $introContentId = 0;
    }

    if ($formAction === 'change_mapel') {
        $materi = '';
        $submateri = '';
    } elseif ($formAction === 'change_materi') {
        $submateri = '';
    }

    if ($formAction !== 'save') {
        // Just re-render form with updated dependent dropdowns.
    } else {
        if ($subjectId <= 0) {
            $errors[] = 'Mata pelajaran wajib dipilih.';
        }

        if ($name === '') {
            $errors[] = 'Nama paket soal wajib diisi.';
        }

        if (!in_array($status, ['draft', 'published'], true)) {
            $status = 'draft';
        }

        $publishedAtSql = null;
        if ($publishedAtInput !== '') {
            // datetime-local yields: YYYY-MM-DDTHH:MM
            $normalized = str_replace('T', ' ', $publishedAtInput);
            if (!preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/', $normalized)) {
                $errors[] = 'Format tanggal publish tidak valid.';
            } else {
                $publishedAtSql = $normalized . ':00';
            }
        }

        if ($subjectId > 0 && $materi !== '') {
            try {
                $stmt = $pdo->prepare('SELECT 1 FROM materials WHERE subject_id = :sid AND name = :n LIMIT 1');
                $stmt->execute([':sid' => $subjectId, ':n' => $materi]);
                $ok = (bool)$stmt->fetchColumn();
                if (!$ok) {
                    $errors[] = 'Materi tidak sesuai dengan mata pelajaran yang dipilih.';
                    $materi = '';
                    $submateri = '';
                }
            } catch (Throwable $e) {
                // If master table not available, keep simple.
            }
        }

        if ($subjectId > 0 && $materi !== '' && $submateri !== '') {
            try {
                $stmt = $pdo->prepare('SELECT 1
                    FROM submaterials sm
                    JOIN materials m ON m.id = sm.material_id
                    WHERE m.subject_id = :sid AND m.name = :materi AND sm.name = :sub
                    LIMIT 1');
                $stmt->execute([':sid' => $subjectId, ':materi' => $materi, ':sub' => $submateri]);
                $ok = (bool)$stmt->fetchColumn();
                if (!$ok) {
                    $errors[] = 'Submateri tidak sesuai dengan materi yang dipilih.';
                    $submateri = '';
                }
            } catch (Throwable $e) {
            }
        }

        if (!$errors) {
            try {
                $code = generate_unique_package_code($pdo);
                // Jika status terbit dan tanggal publish kosong, default sekarang.
                $publishedAt = $publishedAtSql;
                if ($status === 'published' && ($publishedAt === null || $publishedAt === '')) {
                    $publishedAt = date('Y-m-d H:i:s');
                }

                if ($introContentId > 0) {
                    $stmt = $pdo->prepare('SELECT 1 FROM contents WHERE id = :id LIMIT 1');
                    $stmt->execute([':id' => $introContentId]);
                    if (!$stmt->fetchColumn()) {
                        $errors[] = 'Konten materi tidak ditemukan.';
                    }
                }

                if ($errors) {
                    throw new RuntimeException('Validation failed');
                }

                try {
                    $stmt = $pdo->prepare('INSERT INTO packages (code, name, subject_id, category_id, materi, submateri, description, status, published_at, intro_content_id)
                        VALUES (:c, :n, :sid, :catid, :m, :sm, :d, :s, :pa, :cid)');
                    $stmt->execute([
                        ':c' => $code,
                        ':n' => $name,
                        ':sid' => $subjectId,
                        ':catid' => ($categoryId > 0 ? $categoryId : null),
                        ':m' => ($materi === '' ? null : $materi),
                        ':sm' => ($submateri === '' ? null : $submateri),
                        ':d' => ($description === '' ? null : $description),
                        ':s' => $status,
                        ':pa' => $publishedAt,
                        ':cid' => ($introContentId > 0 ? $introContentId : null),
                    ]);
                } catch (PDOException $e) {
                    // Backward compatible if intro_content_id doesn't exist.
                    $stmt = $pdo->prepare('INSERT INTO packages (code, name, subject_id, materi, submateri, description, status, published_at)
                        VALUES (:c, :n, :sid, :m, :sm, :d, :s, :pa)');
                    $stmt->execute([
                        ':c' => $code,
                        ':n' => $name,
                        ':sid' => $subjectId,
                        ':catid' => ($categoryId > 0 ? $categoryId : null),
                        ':m' => ($materi === '' ? null : $materi),
                        ':sm' => ($submateri === '' ? null : $submateri),
                        ':d' => ($description === '' ? null : $description),
                        ':s' => $status,
                        ':pa' => $publishedAt,
                    ]);
                }

                header('Location: packages.php');
                exit;
            } catch (PDOException $e) {
                $errors[] = 'Gagal menyimpan paket.';
            } catch (RuntimeException $e) {
                // validation error already populated
            }
        }
    }
}

$page_title = 'Tambah Paket Soal';
include __DIR__ . '/../includes/header.php';
?>
<div class="admin-page">
    <div class="admin-page-header">
        <div>
            <h4 class="admin-page-title">Tambah Paket Soal</h4>
            <p class="admin-page-subtitle">Buat paket soal baru, lalu tambahkan butir soal melalui menu Aksi.</p>
        </div>
        <div class="admin-page-actions">
            <a href="packages.php" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-9 col-xl-8">
            <div class="card">
                <div class="card-body">

                <?php if ($errors): ?>
                    <div class="alert alert-danger py-2 small">
                        <ul class="mb-0">
                            <?php foreach ($errors as $e): ?>
                                <li><?php echo htmlspecialchars($e); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string)($_SESSION['csrf_token'] ?? '')); ?>">
                    <input type="hidden" name="form_action" id="form_action" value="save">
                    <div class="mb-3">
                        <label class="form-label small">Nama Paket Soal</label>
                        <input type="text" name="name" class="form-control form-control-sm" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                    </div>

                    <div class="row g-2">
                        <div class="col-12 col-md-4">
                            <label class="form-label small">Mata Pelajaran</label>
                            <select name="subject_id" class="form-select form-select-sm" onchange="document.getElementById('form_action').value='change_mapel'; this.form.submit();">
                                <option value="0">-- Pilih Mapel --</option>
                                <?php foreach ($subjects as $s): ?>
                                    <option value="<?php echo (int)$s['id']; ?>" <?php echo ($subjectId === (int)$s['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($s['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small">Materi</label>
                            <select name="materi" class="form-select form-select-sm" <?php echo ($subjectId <= 0) ? 'disabled' : ''; ?> onchange="document.getElementById('form_action').value='change_materi'; this.form.submit();">
                                <option value="">-- Pilih Materi --</option>
                                <?php foreach ($materials as $m): ?>
                                    <option value="<?php echo htmlspecialchars($m); ?>" <?php echo ($materi === $m) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($m); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label small">Submateri</label>
                            <select name="submateri" class="form-select form-select-sm" <?php echo ($subjectId <= 0 || $materi === '') ? 'disabled' : ''; ?>>
                                <option value="">-- Pilih Submateri --</option>
                                <?php foreach ($submaterials as $sm): ?>
                                    <option value="<?php echo htmlspecialchars($sm); ?>" <?php echo ($submateri === $sm) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($sm); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if ($subjectId > 0 && $materi === ''): ?>
                                <div class="form-text small">Pilih materi dulu untuk menampilkan submateri.</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mb-3 mt-2">
                        <label class="form-label small">Kategori Portal (Tampilan Publik)</label>
                        <select name="category_id" class="form-select form-select-sm">
                            <option value="0">-- Pilih Kategori Portal --</option>
                            <?php foreach ($categoryOptions as $co): ?>
                                <option value="<?php echo (int)$co['id']; ?>" <?php echo ($categoryId === (int)$co['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($co['label']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text small">Menentukan di kategori mana paket soal ini tampil pada halaman depan / portal.</div>
                    </div>
                    <div class="mb-3 mt-2">
                        <label class="form-label small">Materi (Konten)</label>
                        <select name="intro_content_id" class="form-select form-select-sm" <?php echo !$contentOptions ? 'disabled' : ''; ?>>
                            <option value="0">-- Tanpa materi --</option>
                            <?php foreach ($contentOptions as $c): ?>
                                <?php
                                    $cid = (int)($c['id'] ?? 0);
                                    $ct = (string)($c['title'] ?? '');
                                    $cs = (string)($c['status'] ?? '');
                                    $ctype = (string)($c['type'] ?? '');
                                    $cslug = (string)($c['slug'] ?? '');
                                    $label = '[' . $ctype . '] ' . $ct;
                                    if ($cs !== '') {
                                        $label .= ' (' . $cs . ')';
                                    }
                                    if ($cslug !== '') {
                                        $label .= ' — ' . $cslug;
                                    }
                                    $selected = ($introContentId === $cid) ? 'selected' : '';
                                ?>
                                <option value="<?php echo (int)$cid; ?>" <?php echo $selected; ?>><?php echo htmlspecialchars($label); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text small">Yang tampil ke publik hanya konten berstatus <strong>published</strong>. Admin tetap bisa memilih draft untuk persiapan.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small">Deskripsi</label>
                        <textarea name="description" class="form-control form-control-sm" rows="6"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3" style="max-width: 240px;">
                        <label class="form-label small">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="draft" <?php echo (($_POST['status'] ?? 'draft') === 'draft') ? 'selected' : ''; ?>>Draft</option>
                            <option value="published" <?php echo (($_POST['status'] ?? 'draft') === 'published') ? 'selected' : ''; ?>>Terbit</option>
                        </select>
                    </div>

                    <div class="mb-3" style="max-width: 260px;">
                        <label class="form-label small">Tanggal Publish (opsional)</label>
                        <input type="datetime-local" name="published_at" class="form-control form-control-sm" value="<?php echo htmlspecialchars($publishedAtInput); ?>">
                        <div class="form-text small">Jika status <strong>Terbit</strong> dan kolom ini kosong, sistem akan memakai waktu sekarang.</div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                        <a href="packages.php" class="btn btn-link btn-sm">Batal</a>
                    </div>
                </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
