<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/richtext.php';
require_once __DIR__ . '/includes/seo.php';
require_once __DIR__ . '/includes/concept_briefs.php';

// Ensure $base_url is available
global $base_url;
if (!isset($base_url) || !is_string($base_url) || trim($base_url) === '') {
    $base_url = 'http://localhost/web-mathdosman';
}

require_once __DIR__ . '/includes/session.php';
app_session_start();

$isAdmin = !empty($_SESSION['user']) && (($_SESSION['user']['role'] ?? '') === 'admin');

$isPreview = $isAdmin && ((string)($_GET['preview'] ?? '')) === '1';

// Admin boleh memaksa tampil jawaban via URL (?show_answers=1)
// Publik tidak bisa memaksa (ditentukan dari izin paket di DB).
$requestedShowAnswers = ((string)($_GET['show_answers'] ?? '')) === '1';

// Support both code (query string) and slug (clean URL from .htaccess)
$code = trim((string)($_GET['code'] ?? ''));
$slug = trim((string)($_GET['slug'] ?? ''));

// If slug is provided, lookup code from slug
if ($slug !== '' && $code === '') {
    try {
        // Try to find package by matching slugified code
        $stmt = $pdo->prepare('SELECT code FROM packages WHERE status = "published" LIMIT 1000');
        $stmt->execute();
        $allCodes = $stmt->fetchAll(PDO::FETCH_COLUMN);

        foreach ($allCodes as $candidateCode) {
            $candidateSlug = seo_slugify((string)$candidateCode);
            if ($candidateSlug === $slug) {
                $code = (string)$candidateCode;
                break;
            }
        }
    } catch (Throwable $e) {
        // Fallback: ignore
    }
}

if ($code === '') {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/includes/analytics.php';

// Track weekly visit
$dbPreflightOk = isset($pdo) && $pdo instanceof PDO;
if ($dbPreflightOk) {
    app_track_weekly_visit($pdo);
}

$package = null;
try {
    $sqlBase = 'SELECT p.id, p.code, p.name, p.description, p.status, p.created_at, p.subject_id, p.materi, p.submateri,
        p.published_at,
        p.show_answers_public,
        s.name AS subject_name
        FROM packages p
        LEFT JOIN subjects s ON s.id = p.subject_id
        WHERE p.code = :c';

    $sqlWithIntro = 'SELECT p.id, p.code, p.name, p.description, p.status, p.created_at, p.subject_id, p.materi, p.submateri,
        p.published_at,
        p.show_answers_public,
        p.intro_content_id,
        s.name AS subject_name
        FROM packages p
        LEFT JOIN subjects s ON s.id = p.subject_id
        WHERE p.code = :c';

    if ($isPreview) {
        // Admin preview: izinkan draft & exam.
        $sql = $sqlWithIntro . ' LIMIT 1';
    } else {
        $sql = $sqlWithIntro;
        // Halaman publik: selalu tampilkan yang published saja.
        $sql .= ' AND p.status = "published"';
        $sql .= ' LIMIT 1';
    }

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':c' => $code]);
        $package = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        // Backward compatible: older DB may not have intro_content_id.
        if ($isPreview) {
            $sql = $sqlBase . ' LIMIT 1';
        } else {
            $sql = $sqlBase;
            // Halaman publik: selalu tampilkan yang published saja.
            $sql .= ' AND p.status = "published"';
            $sql .= ' LIMIT 1';
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':c' => $code]);
        $package = $stmt->fetch(PDO::FETCH_ASSOC);
    }
} catch (Throwable $e) {
    $package = null;
}

if (!$package) {
    http_response_code(404);
    $page_title = 'Paket tidak ditemukan';
    $use_print_soal_css = true;
    $body_class = 'front-page paket-preview';
    include __DIR__ . '/includes/header.php';
?>
    <div class="row">
        <div class="col-12 col-lg-10 mx-auto">
            <div class="alert alert-warning">Paket soal tidak ditemukan atau belum dipublikasikan.</div>
            <a href="index.php" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>
    </div>
    <?php
    include __DIR__ . '/includes/footer.php';
    exit;
}

// If this package is used as an exam (ujian), do not show it on public pages.
if (!$isAdmin && !$isPreview) {
    try {
        // Explicit exam package flag.
        try {
            $stmtC = $pdo->prepare('SHOW COLUMNS FROM packages LIKE :c');
            $stmtC->execute([':c' => 'is_exam']);
            $hasIsExamColumn = (bool)$stmtC->fetch();
            if ($hasIsExamColumn) {
                $stmtF = $pdo->prepare('SELECT COALESCE(is_exam, 0) FROM packages WHERE id = :pid LIMIT 1');
                $stmtF->execute([':pid' => (int)($package['id'] ?? 0)]);
                $isExamFlag = ((int)$stmtF->fetchColumn()) === 1;
                if ($isExamFlag) {
                    http_response_code(404);
                    $page_title = 'Paket tidak ditemukan';
                    $use_print_soal_css = true;
                    $body_class = 'front-page paket-preview';
                    include __DIR__ . '/includes/header.php';
    ?>
                    <div class="row">
                        <div class="col-12 col-lg-10 mx-auto">
                            <div class="alert alert-warning">Paket soal ini tidak tersedia di halaman publik.</div>
                            <a href="index.php" class="btn btn-outline-secondary btn-sm">Kembali</a>
                        </div>
                    </div>
            <?php
                    include __DIR__ . '/includes/footer.php';
                    exit;
                }
            }
        } catch (Throwable $eCol) {
            // ignore
        }

        $stmtX = $pdo->prepare('SELECT 1 FROM student_assignments WHERE package_id = :pid AND jenis = "ujian" LIMIT 1');
        $stmtX->execute([':pid' => (int)($package['id'] ?? 0)]);
        $isExamPackage = (bool)$stmtX->fetchColumn();
        if ($isExamPackage) {
            http_response_code(404);
            $page_title = 'Paket tidak ditemukan';
            $use_print_soal_css = true;
            $body_class = 'front-page paket-preview';
            include __DIR__ . '/includes/header.php';
            ?>
            <div class="row">
                <div class="col-12 col-lg-10 mx-auto">
                    <div class="alert alert-warning">Paket soal ini tidak tersedia di halaman publik.</div>
                    <a href="index.php" class="btn btn-outline-secondary btn-sm">Kembali</a>
                </div>
            </div>
    <?php
            include __DIR__ . '/includes/footer.php';
            exit;
        }
    } catch (Throwable $e) {
        // If the table doesn't exist yet, ignore.
    }
}

// Track page view for published packages (even when admin is logged in, this is a public page)
if ((string)($package['status'] ?? '') === 'published') {
    app_track_page_view($pdo, 'package', (int)($package['id'] ?? 0));
}

$showAnswersPublic = ((int)($package['show_answers_public'] ?? 0)) === 1;
$showAnswers = $showAnswersPublic;
if ($isAdmin && $requestedShowAnswers) {
    $showAnswers = true;
}

$items = [];
try {
    $sql = 'SELECT q.id, q.pertanyaan, q.tipe_soal, q.status_soal,
        q.penyelesaian,
        q.pilihan_1, q.pilihan_2, q.pilihan_3, q.pilihan_4, q.pilihan_5,
        q.jawaban_benar,
        q.materi, q.submateri,
        pq.question_number, pq.added_at
        FROM package_questions pq
        JOIN questions q ON q.id = pq.question_id
        WHERE pq.package_id = :pid
    ';
    // Halaman publik: selalu tampilkan soal published saja.
    $sql .= ' AND q.status_soal = "published"';
    $sql .= ' ORDER BY (pq.question_number IS NULL) ASC, pq.question_number ASC, pq.added_at DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':pid' => (int)$package['id']]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $items = [];
}

// Mode Simulasi CAT CPNS Publik (Tanpa Login, State Client-Side)
if (str_starts_with(strtoupper(trim((string)($package['code'] ?? ''))), 'CPNS-')) {
    include __DIR__ . '/includes/cpns_cat_simulasi.php';
    exit;
}

// Sidebar: 3 list konten (gabungan materi + paket), semua published.
$sidebarRelated = [];
$sidebarLatest = [];
$sidebarRandom = [];
try {
    if (!isset($pdo) || !($pdo instanceof PDO)) {
        throw new RuntimeException('db_not_ready');
    }

    $excludeExamPackages = false;
    try {
        $pdo->query('SELECT 1 FROM student_assignments LIMIT 1');
        $excludeExamPackages = true;
    } catch (Throwable $e0) {
        $excludeExamPackages = false;
    }

    $excludeIsExamFlag = false;
    try {
        $stmtC = $pdo->prepare('SHOW COLUMNS FROM packages LIKE :c');
        $stmtC->execute([':c' => 'is_exam']);
        $excludeIsExamFlag = (bool)$stmtC->fetch();
    } catch (Throwable $e0b) {
        $excludeIsExamFlag = false;
    }

    $excludeExamSql = $excludeExamPackages
        ? ' AND NOT EXISTS (SELECT 1 FROM student_assignments sa WHERE sa.package_id = p.id AND sa.jenis = "ujian")'
        : '';

    if ($excludeIsExamFlag) {
        $excludeExamSql .= ' AND COALESCE(p.is_exam, 0) = 0';
    }
    $currIdForSidebar = (int)($package['id'] ?? 0);
    $paramsBase = [':kind' => 'package', ':curr' => $currIdForSidebar];
    $ctxSubmateri = trim((string)($package['submateri'] ?? ''));
    $ctxMateri = trim((string)($package['materi'] ?? ''));

    $feedSqlWithTax = '(
         SELECT "package" COLLATE utf8mb4_unicode_ci AS kind,
             p.id AS id,
             p.code COLLATE utf8mb4_unicode_ci AS code,
             CAST(NULL AS CHAR) COLLATE utf8mb4_unicode_ci AS slug,
             CAST(NULL AS CHAR) COLLATE utf8mb4_unicode_ci AS ctype,
             p.name COLLATE utf8mb4_unicode_ci AS title,
             COALESCE(p.published_at, p.created_at) AS dt,
             p.materi COLLATE utf8mb4_unicode_ci AS materi,
             p.submateri COLLATE utf8mb4_unicode_ci AS submateri,
             COALESCE(qc.question_count, 0) AS question_count,
             COALESCE(pv.views, 0) AS views
         FROM packages p
         LEFT JOIN (
             SELECT package_id, COUNT(*) AS question_count
             FROM package_questions
             GROUP BY package_id
         ) qc ON qc.package_id = p.id
         LEFT JOIN page_views pv ON pv.kind = "package" AND pv.item_id = p.id
         WHERE p.status = "published"' . $excludeExamSql . '
         UNION ALL
         SELECT "content" COLLATE utf8mb4_unicode_ci AS kind,
             c.id AS id,
             CAST(NULL AS CHAR) COLLATE utf8mb4_unicode_ci AS code,
             c.slug COLLATE utf8mb4_unicode_ci AS slug,
             c.type COLLATE utf8mb4_unicode_ci AS ctype,
             c.title COLLATE utf8mb4_unicode_ci AS title,
             COALESCE(c.published_at, c.created_at) AS dt,
             c.materi COLLATE utf8mb4_unicode_ci AS materi,
             c.submateri COLLATE utf8mb4_unicode_ci AS submateri,
             CAST(NULL AS SIGNED) AS question_count,
             COALESCE(pv2.views, 0) AS views
         FROM contents c
         LEFT JOIN page_views pv2 ON pv2.kind = "content" AND pv2.item_id = c.id
         WHERE c.status = "published"
           AND c.id NOT IN (
             SELECT intro_content_id
             FROM packages
             WHERE status = "published" AND intro_content_id IS NOT NULL
           )
        ) feed';

    $feedSqlNoTax = '(
         SELECT "package" COLLATE utf8mb4_unicode_ci AS kind,
             p.id AS id,
             p.code COLLATE utf8mb4_unicode_ci AS code,
             CAST(NULL AS CHAR) COLLATE utf8mb4_unicode_ci AS slug,
             CAST(NULL AS CHAR) COLLATE utf8mb4_unicode_ci AS ctype,
             p.name COLLATE utf8mb4_unicode_ci AS title,
             COALESCE(p.published_at, p.created_at) AS dt,
             p.materi COLLATE utf8mb4_unicode_ci AS materi,
             p.submateri COLLATE utf8mb4_unicode_ci AS submateri,
             COALESCE(qc.question_count, 0) AS question_count,
             COALESCE(pv.views, 0) AS views
         FROM packages p
         LEFT JOIN (
             SELECT package_id, COUNT(*) AS question_count
             FROM package_questions
             GROUP BY package_id
         ) qc ON qc.package_id = p.id
         LEFT JOIN page_views pv ON pv.kind = "package" AND pv.item_id = p.id
         WHERE p.status = "published"' . $excludeExamSql . '
         UNION ALL
         SELECT "content" COLLATE utf8mb4_unicode_ci AS kind,
             c.id AS id,
             CAST(NULL AS CHAR) COLLATE utf8mb4_unicode_ci AS code,
             c.slug COLLATE utf8mb4_unicode_ci AS slug,
             c.type COLLATE utf8mb4_unicode_ci AS ctype,
             c.title COLLATE utf8mb4_unicode_ci AS title,
             COALESCE(c.published_at, c.created_at) AS dt,
             CAST(NULL AS CHAR) COLLATE utf8mb4_unicode_ci AS materi,
             CAST(NULL AS CHAR) COLLATE utf8mb4_unicode_ci AS submateri,
             CAST(NULL AS SIGNED) AS question_count,
             COALESCE(pv2.views, 0) AS views
         FROM contents c
         LEFT JOIN page_views pv2 ON pv2.kind = "content" AND pv2.item_id = c.id
         WHERE c.status = "published"
           AND c.id NOT IN (
             SELECT intro_content_id
             FROM packages
             WHERE status = "published" AND intro_content_id IS NOT NULL
           )
        ) feed';

    $feedSql = $feedSqlWithTax;
    try {
        $pdo->query('SELECT 1 FROM (' . $feedSqlWithTax . ') t LIMIT 1');
    } catch (Throwable $eTax) {
        $feedSql = $feedSqlNoTax;
    }

    // Konten terbaru
    $stmtL = $pdo->prepare('SELECT kind, id, code, slug, ctype, title, dt, materi, submateri, question_count, views
        FROM ' . $feedSql . '
        WHERE NOT (kind = :kind AND id = :curr)
        ORDER BY dt DESC, id DESC
        LIMIT 5');
    $stmtL->execute($paramsBase);
    $sidebarLatest = $stmtL->fetchAll(PDO::FETCH_ASSOC);

    // Konten random
    $stmtX = $pdo->prepare('SELECT kind, id, code, slug, ctype, title, dt, materi, submateri, question_count, views
        FROM ' . $feedSql . '
        WHERE NOT (kind = :kind AND id = :curr)
        ORDER BY RAND()
        LIMIT 5');
    $stmtX->execute($paramsBase);
    $sidebarRandom = $stmtX->fetchAll(PDO::FETCH_ASSOC);

    // Konten terkait:
    // 1) Submateri sama (jika ada) dengan view terbanyak
    // 2) Jika tidak ada yang cocok submateri, fallback ke materi sama (view terbanyak)
    if ($ctxSubmateri !== '') {
        $paramsRel = $paramsBase + [':sm' => $ctxSubmateri];
        $stmtR = $pdo->prepare('SELECT kind, id, code, slug, ctype, title, dt, materi, submateri, question_count, views
            FROM ' . $feedSql . '
            WHERE submateri = :sm
              AND submateri IS NOT NULL AND submateri <> ""
              AND NOT (kind = :kind AND id = :curr)
            ORDER BY views DESC, dt DESC, id DESC
            LIMIT 5');
        $stmtR->execute($paramsRel);
        $sidebarRelated = $stmtR->fetchAll(PDO::FETCH_ASSOC);
    }

    if (!$sidebarRelated && $ctxMateri !== '') {
        $paramsRel = $paramsBase + [':m' => $ctxMateri];
        $stmtR = $pdo->prepare('SELECT kind, id, code, slug, ctype, title, dt, materi, submateri, question_count, views
            FROM ' . $feedSql . '
            WHERE materi = :m
              AND materi IS NOT NULL AND materi <> ""
              AND NOT (kind = :kind AND id = :curr)
            ORDER BY views DESC, dt DESC, id DESC
            LIMIT 5');
        $stmtR->execute($paramsRel);
        $sidebarRelated = $stmtR->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (Throwable $e) {
    $sidebarRelated = [];
    $sidebarLatest = [];
    $sidebarRandom = [];
}

$page_title = (string)($package['name'] ?? 'Preview Paket');
$use_print_soal_css = true;
$body_class = 'front-page paket-preview paket-dock';
$use_mathjax = true;

// SEO/Share
$meta_og_type = 'article';
$meta_og_title = 'Paket Soal - ' . $page_title;
$rawDesc = strip_tags((string)($package['description'] ?? ''));
$rawDesc = preg_replace('/\s+/', ' ', trim((string)$rawDesc));
if ($rawDesc === '') {
    $rawDesc = 'Preview paket soal untuk latihan dan cetak.';
}
$meta_description = (string)mb_substr((string)$rawDesc, 0, 180);
if (mb_strlen((string)$rawDesc) > 180) {
    $meta_description .= '...';
}

// Generate keywords
$materi = trim((string)($package['materi'] ?? ''));
$submateri = trim((string)($package['submateri'] ?? ''));
$subjectName = trim((string)($package['subject_name'] ?? ''));
$meta_keywords = seo_generate_keywords($page_title, $materi, $submateri, $subjectName);

// Generate clean URL
$canonicalUrl = seo_package_url($code, (string)$base_url);

// Count questions
$questionCount = count($items);

// Schema.org Article/Quiz
$publishedDate = (string)($package['published_at'] ?? '');
if ($publishedDate === '') {
    $publishedDate = (string)($package['created_at'] ?? date('Y-m-d'));
}
$schema_markup = seo_render_package_schema(
    $canonicalUrl,
    $meta_og_title,
    $meta_description,
    $publishedDate,
    $questionCount,
    $subjectName !== '' ? $subjectName : null,
    $materi !== '' ? $materi : null
);

// Breadcrumb
$breadcrumb_items = [
    ['name' => 'Beranda', 'url' => rtrim((string)$base_url, '/') . '/'],
    ['name' => $page_title, 'url' => $canonicalUrl]
];

$meta_og_image = rtrim((string)$base_url, '/') . '/assets/img/icon.svg';
include __DIR__ . '/includes/header.php';

$meta = [];
if (!empty($package['subject_name'])) {
    $meta[] = 'Mapel: ' . (string)$package['subject_name'];
}
if (!empty($package['materi'])) {
    $meta[] = 'Materi: ' . (string)$package['materi'];
}
if (!empty($package['submateri'])) {
    $meta[] = 'Submateri: ' . (string)$package['submateri'];
}

$renderHtml = function (?string $html): string {
    $html = (string)$html;
    $clean = sanitize_rich_text($html);
    if ($clean !== '') {
        return $clean;
    }
    $text = trim(strip_tags($html));
    if ($text === '') {
        return '';
    }
    return nl2br(htmlspecialchars($text));
};

// Bottom navigation (prev/home/next) follows the mixed homepage feed order (packages + contents).
$navPrev = null;
$navNext = null;
try {
    if (!isset($pdo) || !($pdo instanceof PDO)) {
        throw new RuntimeException('db_not_ready');
    }

    $currId = (int)($package['id'] ?? 0);
    $currStatus = (string)($package['status'] ?? '');
    if ($currId <= 0 || $currStatus !== 'published') {
        throw new RuntimeException('package_not_in_home_feed');
    }

    $currDate = (string)($package['published_at'] ?? '');
    if (trim($currDate) === '') {
        $currDate = (string)($package['created_at'] ?? '');
    }

    $params = [':d' => $currDate, ':id' => $currId];
    // Collation-safe UNION: packages & contents bisa beda collation.
    $feedSql = '(
                SELECT "package" COLLATE utf8mb4_unicode_ci AS kind,
                             p.id AS id,
                             p.code COLLATE utf8mb4_unicode_ci AS code,
                             CAST(NULL AS CHAR) COLLATE utf8mb4_unicode_ci AS slug,
                             CAST(NULL AS CHAR) COLLATE utf8mb4_unicode_ci AS ctype,
                             p.name COLLATE utf8mb4_unicode_ci AS title,
                             COALESCE(p.published_at, p.created_at) AS dt
                FROM packages p
                WHERE p.status = "published"
                UNION ALL
                SELECT "content" COLLATE utf8mb4_unicode_ci AS kind,
                             c.id AS id,
                             CAST(NULL AS CHAR) COLLATE utf8mb4_unicode_ci AS code,
                             c.slug COLLATE utf8mb4_unicode_ci AS slug,
                             c.type COLLATE utf8mb4_unicode_ci AS ctype,
                             c.title COLLATE utf8mb4_unicode_ci AS title,
                             COALESCE(c.published_at, c.created_at) AS dt
                FROM contents c
                WHERE c.status = "published"
                    AND c.id NOT IN (
                        SELECT intro_content_id
                        FROM packages
                        WHERE status = "published" AND intro_content_id IS NOT NULL
                    )
        ) feed';

    // Prev (lebih baru / muncul sebelum current di beranda)
    $sqlPrev = 'SELECT kind, code, slug, title
        FROM ' . $feedSql . '
        WHERE (dt > :d OR (dt = :d AND id > :id))
        ORDER BY dt ASC, id ASC
        LIMIT 1';
    $stmt = $pdo->prepare($sqlPrev);
    $stmt->execute($params);
    $navPrev = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

    // Next (lebih lama / muncul sesudah current di beranda)
    $sqlNext = 'SELECT kind, code, slug, title
        FROM ' . $feedSql . '
        WHERE (dt < :d OR (dt = :d AND id < :id))
        ORDER BY dt DESC, id DESC
        LIMIT 1';
    $stmt = $pdo->prepare($sqlNext);
    $stmt->execute($params);
    $navNext = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
} catch (Throwable $e) {
    $navPrev = null;
    $navNext = null;
}

$introContent = null;

try {
    $introId = (int)($package['intro_content_id'] ?? 0);
    if ($introId > 0) {
        $sql = 'SELECT id, type, title, slug, excerpt, content_html, status,
            COALESCE(published_at, created_at) AS published_at
            FROM contents
            WHERE id = :id
              AND status = "published"';
        $sql .= ' LIMIT 1';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $introId]);
        $introContent = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
} catch (Throwable $e) {
    $introContent = null;
}

$renderJawaban = function (array $q) use ($renderHtml): string {
    $tipe = (string)($q['tipe_soal'] ?? '');
    $tipeLower = strtolower(trim($tipe));
    if ($tipeLower === 'pg') {
        $tipe = 'Pilihan Ganda';
    }

    $jawabanRaw = trim((string)($q['jawaban_benar'] ?? ''));
    if ($jawabanRaw === '') {
        return '<span class="text-muted">Soal ini belum memiliki kunci jawaban.</span>';
    }

    if ($tipe === 'Pilihan Ganda' || $tipe === 'Pilihan Ganda Kompleks') {
        $map = [
            'pilihan_1' => 'A',
            'pilihan_2' => 'B',
            'pilihan_3' => 'C',
            'pilihan_4' => 'D',
            'pilihan_5' => 'E',
        ];
        $parts = preg_split('/\s*,\s*/', $jawabanRaw) ?: [];
        $labels = [];
        foreach ($parts as $p) {
            $p = trim((string)$p);
            if ($p === '') {
                continue;
            }
            if (isset($map[$p])) {
                $labels[] = $map[$p];
                continue;
            }
            $u = strtoupper($p);
            if (preg_match('/^[A-E]$/', $u)) {
                $labels[] = $u;
            }
        }
        $labels = array_values(array_unique($labels));
        $txt = $labels ? implode(', ', $labels) : $jawabanRaw;
        return '<strong>' . htmlspecialchars($txt) . '</strong>';
    }

    if ($tipe === 'Benar/Salah') {
        $parts = explode('|', $jawabanRaw);
        $chunks = [];
        foreach ($parts as $i => $v) {
            $v = trim((string)$v);
            if ($v === '') {
                continue;
            }
            $chunks[] = (string)($i + 1) . ': ' . $v;
        }
        $txt = $chunks ? implode(' • ', $chunks) : $jawabanRaw;
        return '<strong>' . htmlspecialchars($txt) . '</strong>';
    }

    if ($tipe === 'Menjodohkan') {
        $pairs = explode('|', $jawabanRaw);
        $chunks = [];
        foreach ($pairs as $p) {
            $p = trim((string)$p);
            if ($p === '') {
                continue;
            }
            if (strpos($p, ':') !== false) {
                [$a, $b] = explode(':', $p, 2);
                $a = trim($a);
                $b = trim($b);
                if ($a !== '' && $b !== '') {
                    $chunks[] = $a . ' → ' . $b;
                    continue;
                }
            }
            $chunks[] = $p;
        }
        $txt = $chunks ? implode(' • ', $chunks) : $jawabanRaw;
        return '<strong>' . htmlspecialchars($txt) . '</strong>';
    }

    if ($tipe === 'Uraian') {
        $html = $renderHtml($jawabanRaw);
        if (trim($html) === '') {
            return '<span class="text-muted">Soal ini belum memiliki jawaban yang tersimpan.</span>';
        }
        return '<div class="fw-semibold">' . $html . '</div>';
    }

    return '<strong>' . htmlspecialchars($jawabanRaw) . '</strong>';
};

$renderSidebarKonten = function (string $title, array $list, string $currentCode) use ($base_url): void {
    ?>
    <div class="small text-white-50 mb-2"><?php echo htmlspecialchars($title); ?></div>
    <?php if (!$list): ?>
        <div class="small text-white-50 text-start mb-3">Belum ada data.</div>
    <?php else: ?>
        <nav class="nav flex-column mb-3">
            <?php foreach ($list as $row): ?>
                <?php
                $kind = (string)($row['kind'] ?? '');
                $title2 = (string)($row['title'] ?? '');
                $materi2 = trim((string)($row['materi'] ?? ''));
                $submateri2 = trim((string)($row['submateri'] ?? ''));
                $qCount = (int)($row['question_count'] ?? 0);
                $href = '';
                $badge = '';
                $isActive = false;
                if ($kind === 'package' && !empty($row['code'])) {
                    $pkgCode = (string)$row['code'];
                    $href = seo_package_url($pkgCode, (string)$base_url);
                    $badge = 'Paket';
                    $isActive = ($pkgCode === $currentCode);
                } elseif ($kind === 'content' && !empty($row['slug'])) {
                    $href = seo_post_url((string)$row['slug'], (string)$base_url);
                    $ctype = (string)($row['ctype'] ?? 'materi');
                    $badge = ($ctype === 'berita') ? 'Berita' : 'Materi';
                }
                ?>
                <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo htmlspecialchars($href !== '' ? $href : '#'); ?>" <?php echo $href === '' ? 'aria-disabled="true"' : ''; ?> <?php echo $isActive ? 'aria-current="page"' : ''; ?>>
                    <div class="d-flex align-items-start justify-content-between gap-2 w-100">
                        <div class="fw-semibold" style="line-height:1.25;">
                            <?php echo htmlspecialchars($title2 !== '' ? $title2 : '(tanpa judul)'); ?>
                        </div>
                        <?php if ($badge !== ''): ?>
                            <span class="badge text-bg-light border"><?php echo htmlspecialchars($badge); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="small text-white-50">
                        <?php
                        $metaBits = [];
                        if ($submateri2 !== '') {
                            $metaBits[] = 'Submateri: ' . $submateri2;
                        } elseif ($materi2 !== '') {
                            $metaBits[] = 'Materi: ' . $materi2;
                        }
                        if ($kind === 'package') {
                            $metaBits[] = 'Soal: ' . (string)$qCount;
                        }
                        echo htmlspecialchars($metaBits ? implode(' | ', $metaBits) : '-');
                        ?>
                    </div>
                </a>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>
<?php
};
?>
<div class="row">
    <div class="col-12">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="index.php" class="btn btn-tabler-nav btn-sm fw-semibold">
                    <i class="ti ti-arrow-left" aria-hidden="true"></i>
                    <span>Kembali</span>
                </a>
                <button type="button" class="btn btn-tabler-nav btn-sm fw-semibold d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#paketSidebarOffcanvas" aria-controls="paketSidebarOffcanvas">
                    <i class="ti ti-layout-sidebar" aria-hidden="true"></i>
                    <span>Munculkan Sidebar</span>
                </button>
                <button type="button" class="btn btn-tabler-nav btn-sm fw-semibold d-none d-lg-inline-flex" id="paketDockToggle" aria-controls="paketDockSidebar" aria-expanded="true">
                    <i class="ti ti-layout-sidebar" aria-hidden="true"></i>
                    <span class="dock-toggle-label">Sembunyikan Sidebar</span>
                </button>
            </div>
            <div class="text-muted small">Kode: <strong><?php echo htmlspecialchars((string)$package['code']); ?></strong></div>
        </div>

        <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="paketSidebarOffcanvas" aria-labelledby="paketSidebarOffcanvasLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="paketSidebarOffcanvasLabel">Sidebar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body app-sidebar">
                <?php
                $renderSidebarKonten('Konten Terkait', $sidebarRelated, (string)$code);
                $renderSidebarKonten('Konten Terbaru', $sidebarLatest, (string)$code);
                $renderSidebarKonten('Konten Random', $sidebarRandom, (string)$code);
                ?>
            </div>
        </div>

        <div class="paket-dock-layout">
            <div class="paket-dock-sidebar d-none d-lg-block app-sidebar p-3" id="paketDockSidebar">
                <div class="d-grid gap-2 mb-2">
                    <button type="button" class="btn btn-outline-light btn-sm" id="paketDockClose">Sembunyikan Sidebar</button>
                </div>
                <?php
                $renderSidebarKonten('Konten Terkait', $sidebarRelated, (string)$code);
                $renderSidebarKonten('Konten Terbaru', $sidebarLatest, (string)$code);
                $renderSidebarKonten('Konten Random', $sidebarRandom, (string)$code);
                ?>
            </div>

            <div class="paket-dock-main">
                <div class="paket-sheet">
                    <header class="kop-header" aria-label="Kop MathDosman">
                        <div class="container-kop">
                            <?php if (!empty($brandLogoPath)): ?>
                                <img class="logo-svg" src="<?php echo htmlspecialchars($brandLogoPath); ?>" width="72" height="72" alt="Logo MathDosman" loading="eager" decoding="async">
                            <?php else: ?>
                                <svg class="logo-svg" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                                    <circle cx="50" cy="50" r="48" stroke="#c5a021" stroke-width="2" />
                                    <path d="M30 70V30L50 50L70 30V70" stroke="#1a237e" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M40 50C40 40 60 60 60 50C60 40 40 60 40 50Z" stroke="#c5a021" stroke-width="3" stroke-linecap="round" />
                                    <path d="M25 45Q25 35 30 35" stroke="#1a237e" stroke-width="2" fill="none" />
                                </svg>
                            <?php endif; ?>

                            <div class="text-area">
                                <div class="brand-name"><span class="brand-math">MATH</span><span class="brand-dosman">DOSMAN</span></div>
                                <div class="slogan">Platform Belajar &amp; Bank Soal Matematika</div>
                                <div class="jenjang-pendidikan">
                                    <span class="kop-badge">Bank Soal</span>
                                    <span class="kop-badge">Pembahasan Lengkap</span>
                                    <span class="kop-badge">SMA / SMK &bull; UTBK-SNBT</span>
                                </div>
                            </div>
                        </div>
                    </header>

                    <div class="custom-card mb-3">
                        <div class="custom-card-header">
                            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2">
                                <div>
                                    <div class="small text-muted">Preview Paket Soal</div>
                                    <div class="fw-bold"><?php echo htmlspecialchars((string)$package['name']); ?></div>
                                    <div class="d-flex flex-wrap gap-2 mt-2">
                                        <?php
                                        $introSlug = null;
                                        if (!empty($package['intro_content_id'])) {
                                            try {
                                                $stIntro = $pdo->prepare("SELECT slug FROM contents WHERE id=? AND status='published'");
                                                $stIntro->execute([(int)$package['intro_content_id']]);
                                                $introSlug = $stIntro->fetchColumn() ?: null;
                                            } catch (Throwable $e) { $introSlug = null; }
                                        }
                                        ?>
                                        <a class="btn btn-danger btn-sm fw-bold rounded-pill px-3" href="pdf.php?mode=soal&amp;paket=<?php echo urlencode($package['code']); ?>" target="_blank" rel="noopener">📄 LKPD Soal (PDF)</a>
                                        <?php if ($introSlug): ?>
                                        <a class="btn btn-outline-primary btn-sm fw-bold rounded-pill px-3" href="pdf.php?mode=materi&amp;materi=<?php echo urlencode($introSlug); ?>" target="_blank" rel="noopener">📘 Materi Saja (PDF)</a>
                                        <a class="btn btn-primary btn-sm fw-bold rounded-pill px-3" href="pdf.php?mode=gabungan&amp;paket=<?php echo urlencode($package['code']); ?>&amp;materi=<?php echo urlencode($introSlug); ?>" target="_blank" rel="noopener">📚 Materi + Soal (PDF)</a>
                                        <?php endif; ?>
                                    </div>
                                    <div class="small text-secondary mt-1">Mode <strong>LKPD Soal</strong> berdesain formal siap cetak A4 untuk guru (tanpa kunci; pembahasan lengkap di website).</div>
                                    <?php if ($meta): ?>
                                        <div class="mt-2 d-flex flex-wrap gap-2 package-meta-chips">
                                            <?php foreach ($meta as $m): ?>
                                                <span class="badge rounded-pill text-bg-light border"><?php echo htmlspecialchars($m); ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="small text-muted">Dibuat: <?php echo htmlspecialchars(format_id_date((string)($package['created_at'] ?? ''))); ?></div>
                            </div>
                        </div>
                        <?php if (trim((string)($package['description'] ?? '')) !== ''): ?>
                            <div class="oke">
                                <div class="text-muted richtext-content"><?php echo $renderHtml((string)($package['description'] ?? '')); ?></div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($introContent): ?>
                        <?php
                        $introBadge = ((string)($introContent['type'] ?? '') === 'berita') ? 'Berita' : 'Materi';
                        $introTitle = (string)($introContent['title'] ?? '');
                        $introPublishedAt = (string)($introContent['published_at'] ?? '');
                        $introExcerpt = trim((string)($introContent['excerpt'] ?? ''));
                        $introSafeHtml = $renderHtml((string)($introContent['content_html'] ?? ''));
                        ?>
                        <div class="custom-card mb-3">
                            <div class="custom-card-header">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                    <div>
                                        <div class="small text-muted">Materi</div>
                                        <?php if ($introTitle !== ''): ?>
                                            <div class="fw-bold"><?php echo htmlspecialchars($introTitle); ?></div>
                                        <?php endif; ?>
                                        <div class="mt-2 d-flex flex-wrap gap-2 package-meta-chips">
                                            <span class="badge rounded-pill text-bg-light border"><?php echo htmlspecialchars($introBadge); ?></span>
                                            <?php if ($introPublishedAt !== ''): ?>
                                                <span class="badge rounded-pill text-bg-light border"><?php echo htmlspecialchars(format_id_date($introPublishedAt)); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="oke">
                                <?php if ($introExcerpt !== ''): ?>
                                    <div class="text-muted mb-2"><?php echo htmlspecialchars($introExcerpt); ?></div>
                                <?php endif; ?>
                                <div class="richtext-content"><?php echo $introSafeHtml; ?></div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center my-4" aria-label="Pembatas Materi dan Soal">
                            <hr class="flex-grow-1" />
                            <div class="px-4 py-2 fw-bold fs-4 text-dark bg-body-secondary border rounded-pill">Soal-soal</div>
                            <hr class="flex-grow-1" />
                        </div>
                    <?php else: ?>
                        <?php echo render_smart_concept_spotlight((string)($package['materi'] ?? ''), (string)($package['submateri'] ?? ''), (string)($package['name'] ?? '')); ?>
                    <?php endif; ?>

                    <?php if (!$items): ?>
                        <div class="alert alert-info">Belum ada soal di paket ini.</div>
                    <?php else: ?>
                        <?php $totalItems = count($items); ?>
                        <?php foreach ($items as $idx => $q): ?>
                            <?php
                            $no = $q['question_number'] === null ? ($idx + 1) : (int)$q['question_number'];
                            $tipe = (string)($q['tipe_soal'] ?? '');
                            $tipeLower = strtolower(trim($tipe));
                            if ($tipeLower === 'pg') {
                                $tipe = 'Pilihan Ganda';
                            }
                            ?>
                            <div class="custom-card mb-3" id="q-<?php echo (int)($q['id'] ?? 0); ?>">
                                <div class="custom-card-header">
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <div>
                                            <span class="soal-nomor">No. <?php echo (int)$no; ?></span>
                                            <span class="soal-header ms-2"><?php echo htmlspecialchars($tipe); ?></span>

                                        </div>
                                        <?php
                                        $qMeta = [];
                                        if (!empty($q['materi'])) {
                                            $qMeta[] = 'Materi: ' . (string)$q['materi'];
                                        }
                                        if (!empty($q['submateri'])) {
                                            $qMeta[] = 'Submateri: ' . (string)$q['submateri'];
                                        }
                                        ?>
                                        <?php if ($qMeta): ?>
                                            <div class="d-none d-md-flex flex-wrap gap-2 package-meta-chips">
                                                <?php foreach ($qMeta as $m): ?>
                                                    <span class="badge rounded-pill text-bg-light border"><?php echo htmlspecialchars($m); ?></span>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="oke">
                                    <div class="mb-3 richtext-content"><?php echo $renderHtml((string)($q['pertanyaan'] ?? '')); ?></div>

                                    <?php if ($tipe === 'Pilihan Ganda' || $tipe === 'Pilihan Ganda Kompleks'): ?>
                                        <?php
                                        $correctLabels = [];
                                        if ($showAnswers) {
                                            $jawabanRaw = trim((string)($q['jawaban_benar'] ?? ''));
                                            if ($jawabanRaw !== '') {
                                                $parts = preg_split('/\s*,\s*/', $jawabanRaw) ?: [];
                                                $map = [
                                                    'pilihan_1' => 'A',
                                                    'pilihan_2' => 'B',
                                                    'pilihan_3' => 'C',
                                                    'pilihan_4' => 'D',
                                                    'pilihan_5' => 'E',
                                                ];
                                                foreach ($parts as $p) {
                                                    $p = trim((string)$p);
                                                    if ($p === '') {
                                                        continue;
                                                    }
                                                    if (isset($map[$p])) {
                                                        $correctLabels[] = $map[$p];
                                                        continue;
                                                    }
                                                    $u = strtoupper($p);
                                                    if (preg_match('/^[A-E]$/', $u)) {
                                                        $correctLabels[] = $u;
                                                    }
                                                }
                                                $correctLabels = array_values(array_unique($correctLabels));
                                            }
                                        }

                                        $isComplex = ($tipe === 'Pilihan Ganda Kompleks');
                                        $opts = [
                                            'A' => (string)($q['pilihan_1'] ?? ''),
                                            'B' => (string)($q['pilihan_2'] ?? ''),
                                            'C' => (string)($q['pilihan_3'] ?? ''),
                                            'D' => (string)($q['pilihan_4'] ?? ''),
                                            'E' => (string)($q['pilihan_5'] ?? ''),
                                        ];
                                        ?>
                                        <div class="row g-2">
                                            <?php foreach ($opts as $label => $val): ?>
                                                <?php if (trim(strip_tags($val)) === '' && trim($val) === '') continue; ?>
                                                <?php
                                                $isCorrect = $showAnswers && in_array($label, $correctLabels, true);
                                                $boxClasses = ['border', 'rounded', 'p-2'];
                                                if ($isCorrect && !$isComplex) {
                                                    $boxClasses[] = 'soal-option-correct-soft';
                                                }
                                                $boxClass = implode(' ', $boxClasses);

                                                $badgeLabel = '';
                                                $badgeClass = '';
                                                if ($showAnswers && $isComplex) {
                                                    $badgeLabel = $isCorrect ? 'Benar' : 'Salah';
                                                    $badgeClass = 'soal-pgk-badge-soft ' . ($isCorrect ? 'soal-pgk-benar-soft' : 'soal-pgk-salah-soft');
                                                }
                                                ?>
                                                <div class="col-12">
                                                    <div class="<?php echo $boxClass; ?>">
                                                        <div class="opsi-row">
                                                            <div class="opsi-label fw-semibold"><?php echo htmlspecialchars($label); ?>.</div>
                                                            <div class="opsi-content richtext-content"><?php echo $renderHtml($val); ?></div>
                                                            <?php if ($badgeLabel !== ''): ?>
                                                                <div class="ms-auto <?php echo $badgeClass; ?>" style="white-space:nowrap;">
                                                                    <?php echo htmlspecialchars($badgeLabel); ?>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>

                                    <?php elseif ($tipe === 'Benar/Salah'): ?>
                                        <?php
                                        $statements = [
                                            (string)($q['pilihan_1'] ?? ''),
                                            (string)($q['pilihan_2'] ?? ''),
                                            (string)($q['pilihan_3'] ?? ''),
                                            (string)($q['pilihan_4'] ?? ''),
                                        ];

                                        $tfAnswers = [];
                                        if ($showAnswers) {
                                            $jawabanRaw = trim((string)($q['jawaban_benar'] ?? ''));
                                            if ($jawabanRaw !== '') {
                                                $tfAnswers = array_map('trim', explode('|', $jawabanRaw));
                                            }
                                        }

                                        $normalizeTf = function (string $v): string {
                                            $u = strtoupper(trim($v));
                                            if ($u === 'BENAR' || $u === 'B' || $u === 'TRUE' || $u === '1' || $u === 'YA') {
                                                return 'Benar';
                                            }
                                            if ($u === 'SALAH' || $u === 'S' || $u === 'FALSE' || $u === '0' || $u === 'TIDAK') {
                                                return 'Salah';
                                            }
                                            return '';
                                        };
                                        ?>
                                        <div class="row g-2">
                                            <?php foreach ($statements as $sIdx => $st): ?>
                                                <?php if (trim(strip_tags($st)) === '' && trim($st) === '') continue; ?>
                                                <?php
                                                $answerLabel = '';
                                                if ($showAnswers) {
                                                    $answerLabel = $normalizeTf((string)($tfAnswers[$sIdx] ?? ''));
                                                }

                                                $answerBoxClasses = ['border', 'rounded', 'px-2', 'py-1', 'small', 'fw-semibold', 'text-muted', 'bg-body-tertiary', 'soal-tf-answer-soft'];
                                                if ($answerLabel === 'Benar') {
                                                    $answerBoxClasses[] = 'soal-tf-benar-soft';
                                                } elseif ($answerLabel === 'Salah') {
                                                    $answerBoxClasses[] = 'soal-tf-salah-soft';
                                                }
                                                $answerBoxClass = implode(' ', $answerBoxClasses);
                                                ?>
                                                <div class="col-12">
                                                    <div class="border rounded p-2">
                                                        <div class="d-flex align-items-start justify-content-between gap-2">
                                                            <div class="fw-semibold mb-1">Pernyataan <?php echo (int)($sIdx + 1); ?></div>
                                                            <?php if ($showAnswers): ?>
                                                                <div class="<?php echo $answerBoxClass; ?>" style="white-space:nowrap;">
                                                                    <?php echo htmlspecialchars($answerLabel !== '' ? $answerLabel : '-'); ?>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="richtext-content"><?php echo $renderHtml($st); ?></div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>

                                    <?php elseif ($tipe === 'Menjodohkan'): ?>
                                        <?php
                                        $pairsRaw = trim((string)($q['jawaban_benar'] ?? ''));
                                        $left = [];
                                        $right = [];
                                        if ($pairsRaw !== '') {
                                            $pairs = explode('|', $pairsRaw);
                                            foreach ($pairs as $pair) {
                                                $pair = trim((string)$pair);
                                                if ($pair === '' || strpos($pair, ':') === false) {
                                                    continue;
                                                }
                                                [$a, $b] = explode(':', $pair, 2);
                                                $a = trim($a);
                                                $b = trim($b);
                                                if ($a !== '' && $b !== '') {
                                                    $left[] = $a;
                                                    $right[] = $b;
                                                }
                                            }
                                        }
                                        $right = array_values(array_unique($right));

                                        $hintPairs = [];
                                        if ($showAnswers && $left && $right && $pairsRaw !== '') {
                                            $pairs = explode('|', $pairsRaw);
                                            foreach ($pairs as $pair) {
                                                $pair = trim((string)$pair);
                                                if ($pair === '' || strpos($pair, ':') === false) {
                                                    continue;
                                                }
                                                [$a, $b] = explode(':', $pair, 2);
                                                $a = trim($a);
                                                $b = trim($b);
                                                if ($a === '' || $b === '') {
                                                    continue;
                                                }

                                                $aIndex = array_search($a, $left, true);
                                                $bIndex = array_search($b, $right, true);
                                                if ($aIndex === false || $bIndex === false) {
                                                    continue;
                                                }
                                                $hintPairs[] = (string)($aIndex + 1) . '→' . (string)($bIndex + 1);
                                            }
                                            $hintPairs = array_values(array_unique($hintPairs));
                                        }
                                        ?>
                                        <?php if (!$left || !$right): ?>
                                            <div class="text-muted small">(Data menjodohkan belum lengkap.)</div>
                                        <?php else: ?>
                                            <div class="row g-2">
                                                <div class="col-12 col-lg-6">
                                                    <div class="fw-semibold mb-1">Kolom A</div>
                                                    <ol class="mb-0 ps-3">
                                                        <?php foreach ($left as $v): ?>
                                                            <li class="richtext-content"><?php echo $renderHtml($v); ?></li>
                                                        <?php endforeach; ?>
                                                    </ol>
                                                </div>
                                                <div class="col-12 col-lg-6">
                                                    <div class="fw-semibold mb-1">Kolom B</div>
                                                    <ol class="mb-0 ps-3">
                                                        <?php foreach ($right as $v): ?>
                                                            <li class="richtext-content"><?php echo $renderHtml($v); ?></li>
                                                        <?php endforeach; ?>
                                                    </ol>
                                                </div>
                                            </div>

                                            <?php if ($showAnswers && $hintPairs): ?>
                                                <div class="mt-3">
                                                    <div class="small text-muted">Petunjuk jawaban benar</div>
                                                    <div class="mt-1 border rounded px-2 py-1 bg-body-tertiary small">
                                                        <?php echo htmlspecialchars(implode(' • ', $hintPairs)); ?>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        <?php endif; ?>

                                    <?php elseif ($tipe === 'Uraian'): ?>
                                        <!-- Uraian: cukup tampilkan pertanyaan saja -->
                                    <?php else: ?>
                                        <!-- Tipe lain: tidak perlu label tambahan -->
                                    <?php endif; ?>

                                    <?php if ($showAnswers): ?>
                                        <?php
                                        $jawabanRendered = $renderHtml((string)($q['jawaban_benar'] ?? ''));
                                        $jawabanHasContent = trim(strip_tags($jawabanRendered)) !== '';
                                        ?>
                                        <?php if ($tipe === 'Uraian'): ?>
                                            <div class="mt-3 pt-2 border-top">
                                                <div class="small text-muted">Jawaban</div>
                                                <?php
                                                $uraianClasses = ['mt-1', 'form-control'];
                                                if ($jawabanHasContent) {
                                                    $uraianClasses[] = 'soal-uraian-answered-soft';
                                                } else {
                                                    $uraianClasses[] = 'border-secondary';
                                                    $uraianClasses[] = 'bg-body-tertiary';
                                                }
                                                $uraianClassAttr = implode(' ', $uraianClasses);
                                                ?>
                                                <div class="<?php echo $uraianClassAttr; ?>" style="height:auto;">
                                                    <?php if ($jawabanHasContent): ?>
                                                        <div class="richtext-content"><?php echo $jawabanRendered; ?></div>
                                                    <?php else: ?>
                                                        <div class="small text-muted">
                                                            Soal ini belum memiliki jawaban yang tersimpan. Jika kamu mengetahui jawaban yang benar, silakan informasikan melalui halaman Kontak agar bisa kami lengkapi.
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php elseif ($tipe === 'Benar/Salah' || $tipe === 'Menjodohkan'): ?>
                                            <!-- Jawaban ditampilkan inline sesuai tipe -->
                                        <?php elseif ($tipe === 'Pilihan Ganda' || $tipe === 'Pilihan Ganda Kompleks'): ?>
                                            <!-- Pilihan ganda: jawaban sudah ditandai pada opsi (tanpa label tambahan) -->
                                        <?php else: ?>
                                            <div class="mt-3 pt-2 border-top">
                                                <div class="small text-muted">Jawaban Benar</div>
                                                <div class="mt-1"><?php echo $renderJawaban($q); ?></div>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (!$jawabanHasContent && ($tipe === 'Pilihan Ganda' || $tipe === 'Pilihan Ganda Kompleks' || $tipe === 'Benar/Salah' || $tipe === 'Menjodohkan')): ?>
                                            <div class="mt-3 pt-2 border-top">
                                                <div class="small text-muted">Kunci Jawaban</div>
                                                <div class="mt-1 border rounded px-2 py-2 bg-body-tertiary small text-muted">
                                                    Soal ini belum memiliki kunci jawaban. Jika kamu menemukan kunci yang tepat, silakan laporkan melalui halaman Kontak agar dapat kami perbarui.
                                                </div>
                                            </div>
                                        <?php endif; ?>

                                        <?php
                                        $penyelesaianHtmlRaw = (string)($q['penyelesaian'] ?? '');
                                        $penyelesaianRendered = $renderHtml($penyelesaianHtmlRaw);
                                        $penyelesaianHasContent = trim(strip_tags($penyelesaianRendered)) !== '';
                                        $collapseId = 'collapsePenyelesaian_' . (int)($q['id'] ?? 0);
                                        ?>
                                        <div class="mt-3 pt-2 border-top">
                                            <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
                                                <button
                                                    type="button"
                                                    class="btn btn-outline-primary btn-sm btn-toggle-penyelesaian"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#<?php echo htmlspecialchars($collapseId); ?>"
                                                    aria-controls="<?php echo htmlspecialchars($collapseId); ?>"
                                                    aria-expanded="false">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-chevron-down toggle-arrow me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" style="transition: transform 0.2s ease;"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M6 9l6 6l6 -6" /></svg>
                                                    <span class="btn-penyelesaian-label">Buka Penyelesaian</span>
                                                </button>
                                            </div>
                                            <div id="<?php echo htmlspecialchars($collapseId); ?>" class="collapse mt-2">
                                                <?php if ($penyelesaianHasContent): ?>
                                                    <div class="border rounded-3 p-3 bg-light shadow-sm small text-break border-secondary-subtle">
                                                        <div class="fw-bold text-primary mb-2 d-flex align-items-center gap-1">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-bulb text-warning" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12h1m8 -9v1m8 8h1m-15.4 -6.4l.7 .7m12.1 -.7l-.7 .7" /><path d="M9 16a5 5 0 1 1 6 0a3.5 3.5 0 0 0 -1 3a2 2 0 0 1 -4 0a3.5 3.5 0 0 0 -1 -3" /><path d="M9.7 17l4.6 0" /></svg>
                                                            <span>Langkah Penyelesaian:</span>
                                                        </div>
                                                        <div class="richtext-content"><?php echo $penyelesaianRendered; ?></div>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="border rounded-3 p-3 bg-warning-subtle small text-break">
                                                        <div class="text-muted">
                                                            Belum ada detail penyelesaian untuk soal ini. Jika kamu punya langkah penyelesaian yang benar dan rapi, silakan kirimkan melalui halaman Kontak agar bisa kami tambahkan.
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <?php if ($idx < ($totalItems - 1)): ?>
                                <hr class="soal-divider" />
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <?php if (function_exists('mathdosman_render_author_box')) echo mathdosman_render_author_box(); ?>

                    <?php if (function_exists('mathdosman_render_ad')) echo mathdosman_render_ad('in_content'); ?>

                    <?php
                    require_once __DIR__ . '/includes/disqus.php';
                    $disqusIdentifier = 'paket-' . (string)$code;
                    $disqusUrl = rtrim((string)$base_url, '/') . '/paket.php?code=' . rawurlencode((string)$code);
                    app_render_disqus($disqusIdentifier, $disqusUrl);
                    ?>

                    <nav class="mt-4 d-print-none tabler-page-nav" aria-label="Navigasi paket">
                        <div class="tabler-page-nav-grid">
                            <div class="tabler-page-nav-slot text-start">
                                <?php
                                $prevKind = (string)($navPrev['kind'] ?? '');
                                $prevHref = '';
                                if ($prevKind === 'package' && !empty($navPrev['code'])) {
                                    $prevHref = seo_package_url((string)$navPrev['code'], (string)$base_url);
                                } elseif ($prevKind === 'content' && !empty($navPrev['slug'])) {
                                    $prevHref = seo_post_url((string)$navPrev['slug'], (string)$base_url);
                                }
                                ?>
                                <?php if ($prevHref !== ''): ?>
                                    <a class="btn btn-tabler-nav nav-action-btn" href="<?php echo htmlspecialchars($prevHref); ?>" aria-label="Sebelumnya">
                                        <i class="ti ti-chevron-left" aria-hidden="true"></i>
                                        <span>Sebelumnya</span>
                                    </a>
                                <?php else: ?>
                                    <a class="btn btn-tabler-nav nav-action-btn disabled" href="#" tabindex="-1" aria-disabled="true" aria-label="Sebelumnya">
                                        <i class="ti ti-chevron-left" aria-hidden="true"></i>
                                        <span>Sebelumnya</span>
                                    </a>
                                <?php endif; ?>
                            </div>

                            <div class="tabler-page-nav-slot text-center">
                                <a class="btn btn-primary btn-tabler-home nav-action-btn" href="index.php" aria-label="Kembali ke beranda">
                                    <i class="ti ti-home" aria-hidden="true"></i>
                                    <span>Beranda</span>
                                </a>
                            </div>

                            <div class="tabler-page-nav-slot text-end">
                                <?php
                                $nextKind = (string)($navNext['kind'] ?? '');
                                $nextHref = '';
                                if ($nextKind === 'package' && !empty($navNext['code'])) {
                                    $nextHref = seo_package_url((string)$navNext['code'], (string)$base_url);
                                } elseif ($nextKind === 'content' && !empty($navNext['slug'])) {
                                    $nextHref = seo_post_url((string)$navNext['slug'], (string)$base_url);
                                }
                                ?>
                                <?php if ($nextHref !== ''): ?>
                                    <a class="btn btn-tabler-nav nav-action-btn" href="<?php echo htmlspecialchars($nextHref); ?>" aria-label="Sesudahnya">
                                        <span>Sesudahnya</span>
                                        <i class="ti ti-chevron-right" aria-hidden="true"></i>
                                    </a>
                                <?php else: ?>
                                    <a class="btn btn-tabler-nav nav-action-btn disabled" href="#" tabindex="-1" aria-disabled="true" aria-label="Sesudahnya">
                                        <span>Sesudahnya</span>
                                        <i class="ti ti-chevron-right" aria-hidden="true"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </nav>

                </div>
            </div>
        </div>

        <button
            type="button"
            id="scrollTopBtn"
            class="btn btn-primary rounded-circle position-fixed bottom-0 end-0 m-3 scroll-top-btn"
            aria-label="Ke atas"
            title="Ke atas">
            <i class="ti ti-arrow-up" aria-hidden="true"></i>
        </button>

        <script>
            (() => {
                const body = document.body;
                const btn = document.getElementById('paketDockToggle');
                const closeBtn = document.getElementById('paketDockClose');
                const cls = 'paket-sidebar-collapsed';

                const scrollTopBtn = document.getElementById('scrollTopBtn');
                if (scrollTopBtn) {
                    scrollTopBtn.addEventListener('click', () => {
                        window.scrollTo({
                            top: 0,
                            behavior: 'smooth'
                        });
                    });
                }

                if (!btn) return;

                const sync = () => {
                    const collapsed = body.classList.contains(cls);
                    const lbl = btn.querySelector('.dock-toggle-label');
                    if (lbl) {
                        lbl.textContent = collapsed ? 'Munculkan Sidebar' : 'Sembunyikan Sidebar';
                    } else {
                        btn.textContent = collapsed ? 'Munculkan Sidebar' : 'Sembunyikan Sidebar';
                    }
                    btn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
                };

                btn.addEventListener('click', () => {
                    body.classList.toggle(cls);
                    sync();
                });

                if (closeBtn) {
                    closeBtn.addEventListener('click', () => {
                        body.classList.add(cls);
                        sync();
                    });
                }

                sync();
            })();

            // Toggle highlight kunci jawaban & label tombol hanya saat penyelesaian dibuka/ditutup
            document.addEventListener('DOMContentLoaded', function() {
                const collapses = document.querySelectorAll('[id^="collapsePenyelesaian_"]');
                collapses.forEach(function(el) {
                    const card = el.closest('.custom-card');
                    const btn = document.querySelector('[data-bs-target="#' + el.id + '"]');
                    const label = btn ? btn.querySelector('.btn-penyelesaian-label') : null;
                    const arrow = btn ? btn.querySelector('.toggle-arrow') : null;

                    el.addEventListener('show.bs.collapse', function() {
                        if (card) card.classList.add('show-answers-active');
                        if (label) label.textContent = 'Tutup Penyelesaian';
                        if (arrow) arrow.style.transform = 'rotate(180deg)';
                        if (btn) {
                            btn.classList.remove('btn-outline-primary');
                            btn.classList.add('btn-primary');
                        }
                    });
                    el.addEventListener('shown.bs.collapse', function() {
                        if (window.MathJax && window.MathJax.typesetPromise) {
                            window.MathJax.typesetPromise([el]).catch(function() {});
                        }
                    });
                    el.addEventListener('hide.bs.collapse', function() {
                        if (card) card.classList.remove('show-answers-active');
                        if (label) label.textContent = 'Buka Penyelesaian';
                        if (arrow) arrow.style.transform = 'rotate(0deg)';
                        if (btn) {
                            btn.classList.remove('btn-primary');
                            btn.classList.add('btn-outline-primary');
                        }
                    });
                });
            });
        </script>
    </div>
</div>
<?php if (!empty($package['code'])): ?>
<div class="container pb-4" style="max-width:900px">
  <div class="card shadow-sm border-0" style="border-radius:1rem"><div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="flex-grow-1">
      <strong>🖨️ Cetak / Unduh PDF A4</strong><br>
      <span class="text-secondary small">Pilih <strong>LKPD Soal</strong> (desain formal hemat kertas A4 siap dibagikan ke siswa), <strong>Materi Saja</strong>, atau <strong>Materi + Soal</strong>. Tanpa kunci &amp; pembahasan (pembahasan lengkap di halaman ini).</span>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <a class="btn btn-danger fw-bold rounded-pill px-3" href="pdf.php?mode=soal&amp;paket=<?php echo urlencode($package['code']); ?>" target="_blank" rel="noopener">📄 LKPD Soal</a>
      <?php if (!empty($introSlug)): ?>
      <a class="btn btn-outline-primary fw-bold rounded-pill px-3" href="pdf.php?mode=materi&amp;materi=<?php echo urlencode($introSlug); ?>" target="_blank" rel="noopener">📘 Materi Saja</a>
      <a class="btn btn-primary fw-bold rounded-pill px-3" href="pdf.php?mode=gabungan&amp;paket=<?php echo urlencode($package['code']); ?>&amp;materi=<?php echo urlencode($introSlug); ?>" target="_blank" rel="noopener">📚 Materi + Soal</a>
      <?php endif; ?>
    </div>
  </div></div>
</div>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>