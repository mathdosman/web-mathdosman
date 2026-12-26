<?php
if (!isset($page_title)) {
    $page_title = 'MATHDOSMAN';
}
require_once __DIR__ . '/../config/bootstrap.php';

// Fallback if $base_url not set
if (!isset($base_url) || !is_string($base_url) || trim($base_url) === '') {
    $base_url = 'http://localhost/web-mathdosman';
}

require_once __DIR__ . '/session.php';
require_once __DIR__ . '/ads.php';
require_once __DIR__ . '/author.php';

if (!function_exists('asset_url')) {
    function asset_url(string $relativePath, string $base_url): string
    {
        $relativePath = '/' . ltrim($relativePath, '/');
        $fsPath = __DIR__ . '/..' . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
        $v = '';
        try {
            if (is_file($fsPath)) {
                $mtime = @filemtime($fsPath);
                $size = @filesize($fsPath);
                // Use both mtime and size so version changes even when edits happen
                // within the same second (common on Windows).
                if ($mtime !== false && $size !== false) {
                    $v = (string)((int)$mtime) . '-' . (string)((int)$size);
                } elseif ($mtime !== false) {
                    $v = (string)((int)$mtime);
                }
            }
        } catch (Throwable $e) {
            $v = '';
        }

        $url = rtrim((string)$base_url, '/') . $relativePath;
        if ($v !== '') {
            $url .= (str_contains($url, '?') ? '&' : '?') . 'v=' . rawurlencode($v);
        }
        return $url;
    }
}

app_session_start();

// Ensure minimal permissions policy headers to allow geolocation and camera
// for same-origin pages. This helps when web server does not set these
// headers and avoids accidental blocking in some embed contexts.
try {
    if (!headers_sent()) {
        header('Permissions-Policy: geolocation=(self), camera=(self)');
        header("Feature-Policy: geolocation 'self'; camera 'self'");
    }
} catch (Throwable $_) {
    // ignore; best-effort only
}

$isAdmin = !empty($_SESSION['user']) && (($_SESSION['user']['role'] ?? '') === 'admin');
$isStudent = !empty($_SESSION['student']) && is_array($_SESSION['student']) && !empty($_SESSION['student']['id']);

$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$currentPage = basename($scriptName);
$isAdminArea = (strpos($scriptName, '/admin/') !== false)
    || (strpos($scriptName, '/siswa/admin/') !== false)
    || (basename($scriptName) === 'dashboard.php');
$useAdminSidebar = $isAdmin && $isAdminArea;

$isStudentArea = (strpos($scriptName, '/siswa/') !== false) && (strpos($scriptName, '/siswa/admin/') === false);
$isSiswaAdminArea = (strpos($scriptName, '/siswa/admin/') !== false);
$disable_student_sidebar = !empty($disable_student_sidebar);
$useStudentSidebar = $isStudent && $isStudentArea && !$disable_student_sidebar;

$studentAreaBodyClass = $isStudentArea ? ' student-area' : '';
$studentLayoutBodyClass = $useStudentSidebar ? ' student-layout' : '';
$siswaAdminBodyClass = $isSiswaAdminArea ? ' siswa-admin' : '';

$useSidebar = $useAdminSidebar || $useStudentSidebar;

$disable_navbar = !empty($disable_navbar);

// Student profile photo (for top navbar and modal)
$studentHasPhoto = false;
$studentPhotoUrl = '';
$studentModalPhotoUrl = '';
if ($isStudent && $isStudentArea && !empty($_SESSION['student']) && is_array($_SESSION['student'])) {
    $rawFoto = trim((string)($_SESSION['student']['foto'] ?? ''));
    if ($rawFoto !== '') {
        $studentHasPhoto = true;
        $studentPhotoUrl = rtrim((string)$base_url, '/') . '/' . ltrim($rawFoto, '/');
    }

    // Modal selalu punya foto (fallback ke placeholder jika belum upload)
    try {
        $studentModalPhotoUrl = $studentHasPhoto
            ? $studentPhotoUrl
            : asset_url('assets/img/no-photo.png', (string)$base_url);
    } catch (Throwable $e) {
        $studentModalPhotoUrl = $studentPhotoUrl;
    }
}

// Navbar burger (top-right) only needed when there is something inside the collapse
// (public menu or admin account dropdown). This prevents a useless second burger
// on student pages that already use the left sidebar toggle.
$has_navbar_menu = (!$useSidebar) || !empty($_SESSION['user']);

$use_print_soal_css = !empty($use_print_soal_css);
$body_class = isset($body_class) && is_string($body_class) ? trim($body_class) : '';

// Penanda halaman ujian / fokus siswa (Adsense dimatikan di sini).
$isStudentExamPage = $isStudentArea && in_array($currentPage, ['assignment_view.php', 'game_math.php'], true);

// Ads:
// - Aktif di halaman publik dan area siswa (dashboard, hasil, dsb.)
// - Nonaktif di area admin dan halaman ujian siswa.
// - Bisa dimatikan per-halaman dengan set $disable_adsense = true sebelum include header.php.
$disable_adsense = !empty($disable_adsense) || $isAdminArea || $isSiswaAdminArea || $isStudentExamPage;

// MathJax / KaTeX (LaTeX rendering)
// Default: nonaktif secara global (homepage tidak memuat), hanya aktif kondisional di halaman baca artikel (posts/show)
if (isset($use_mathjax)) {
    $use_mathjax = !empty($use_mathjax);
} else {
    $use_mathjax = false;
}

$isFrontArea = false;
if ($body_class !== '') {
    $haystack = ' ' . $body_class . ' ';
    $isFrontArea = (strpos($haystack, ' front-page ') !== false) || (strpos($haystack, ' paket-preview ') !== false);
}

if (!function_exists('format_id_date')) {
    function format_id_date(?string $value): string
    {
        $value = trim((string)$value);
        if ($value === '') {
            return '';
        }

        try {
            $dt = new DateTime($value);
        } catch (Throwable $e) {
            // If parsing fails, return raw value.
            return $value;
        }

        $months = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        $day = (int)$dt->format('j');
        $monthNum = (int)$dt->format('n');
        $year = (int)$dt->format('Y');
        $mon = $months[$monthNum] ?? $dt->format('M');

        return sprintf('%d %s %04d', $day, $mon, $year);
    }
}

if (!function_exists('format_id_datetime_short')) {
    function format_id_datetime_short(?string $value): string
    {
        $value = trim((string)$value);
        if ($value === '') {
            return '';
        }

        try {
            $dt = new DateTime($value);
        } catch (Throwable $e) {
            return $value;
        }

        if (function_exists('format_id_date')) {
            $datePart = format_id_date($dt->format('Y-m-d'));
        } else {
            $datePart = $dt->format('Y-m-d');
        }

        $timePart = $dt->format('H:i');
        return trim($datePart . ' ' . $timePart);
    }
}

if (!function_exists('format_id_time_short')) {
    function format_id_time_short(?string $value): string
    {
        $value = trim((string)$value);
        if ($value === '') {
            return '';
        }

        try {
            $dt = new DateTime($value);
        } catch (Throwable $e) {
            return $value;
        }

        return $dt->format('H:i');
    }
}

$brandLogoPath = null;
$faviconPath = null;
try {
    $iconFile = __DIR__ . '/../assets/img/icon.svg';
    $faviconFile = __DIR__ . '/../assets/img/favicon.svg';
    $placeholderLogoFile = __DIR__ . '/../assets/img/brand-mathdosman-placeholder.svg';

    if (is_file($iconFile)) {
        $brandLogoPath = function_exists('asset_url')
            ? asset_url('assets/img/icon.svg', (string)$base_url)
            : ($base_url . '/assets/img/icon.svg?v=' . @filemtime($iconFile));
        $faviconPath = is_file($faviconFile)
            ? (function_exists('asset_url') ? asset_url('assets/img/favicon.svg', (string)$base_url) : ($base_url . '/assets/img/favicon.svg?v=' . @filemtime($faviconFile)))
            : $brandLogoPath;
    } elseif (is_file($placeholderLogoFile)) {
        $brandLogoPath = $base_url . '/assets/img/brand-mathdosman-placeholder.svg';
        $faviconPath = $base_url . '/assets/img/brand-mathdosman-placeholder.svg';
    }
} catch (Throwable $e) {
    $brandLogoPath = null;
    $faviconPath = null;
}

// Load SEO helper functions
require_once __DIR__ . '/seo.php';

// SEO defaults (override per page by setting variables before include header.php)
$meta_description = isset($meta_description) && is_string($meta_description) ? trim($meta_description) : '';
$meta_og_title = isset($meta_og_title) && is_string($meta_og_title) ? trim($meta_og_title) : '';
$meta_og_description = isset($meta_og_description) && is_string($meta_og_description) ? trim($meta_og_description) : '';
$meta_og_image = isset($meta_og_image) && is_string($meta_og_image) ? trim($meta_og_image) : '';
$meta_og_type = isset($meta_og_type) && is_string($meta_og_type) ? trim($meta_og_type) : '';
$meta_keywords = isset($meta_keywords) && is_string($meta_keywords) ? trim($meta_keywords) : '';
$meta_author = isset($meta_author) && is_string($meta_author) ? trim($meta_author) : 'MATHDOSMAN';
$meta_robots = isset($meta_robots) && is_string($meta_robots) ? trim($meta_robots) : 'index, follow';
$schema_markup = isset($schema_markup) && is_string($schema_markup) ? trim($schema_markup) : '';
$breadcrumb_items = isset($breadcrumb_items) && is_array($breadcrumb_items) ? $breadcrumb_items : [];

$baseForMeta = rtrim((string)$base_url, '/');
$meta_default_description = 'Portal Materi & Bank Soal MATHDOSMAN — belajar ringkas, latihan terarah, dan siap cetak.';
if ($meta_description === '') {
    $meta_description = $meta_default_description;
}
if ($meta_og_title === '') {
    $meta_og_title = (string)$page_title;
}
if ($meta_og_description === '') {
    $meta_og_description = $meta_description;
}
if ($meta_og_type === '') {
    $meta_og_type = 'website';
}
if ($meta_og_image === '') {
    $meta_og_image = $baseForMeta . '/assets/img/logo_mathdosman_1024.png';
}

$meta_keywords_str = '';
if (isset($meta_keywords)) {
    if (is_array($meta_keywords)) {
        $meta_keywords_str = implode(', ', array_filter(array_map('trim', $meta_keywords)));
    } elseif (is_string($meta_keywords)) {
        $meta_keywords_str = trim($meta_keywords);
    }
}

$meta_url = '';
if (isset($canonicalUrl) && is_string($canonicalUrl) && trim($canonicalUrl) !== '') {
    $meta_url = trim($canonicalUrl);
} elseif (isset($canonical_url) && is_string($canonical_url) && trim($canonical_url) !== '') {
    $meta_url = trim($canonical_url);
} else {
    try {
        $req = (string)($_SERVER['REQUEST_URI'] ?? '');
        if ($req !== '') {
            $pathOnly = (string)strtok($req, '?');
            $qs = (string)parse_url($req, PHP_URL_QUERY);
            $keep = [];
            if ($qs !== '') {
                parse_str($qs, $parsed);
                foreach (['slug', 'code'] as $k) {
                    if (isset($parsed[$k]) && is_string($parsed[$k]) && trim($parsed[$k]) !== '') {
                        $keep[$k] = trim($parsed[$k]);
                    }
                }
            }
            $meta_url = $baseForMeta . $pathOnly . ($keep ? ('?' . http_build_query($keep)) : '');
        }
    } catch (Throwable $e) {
        $meta_url = '';
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="manifest" href="<?php echo htmlspecialchars(rtrim($base_url, '/') . '/manifest.json'); ?>">
    <meta name="theme-color" content="#0d6efd">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="MATHDOSMAN">
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('<?php echo htmlspecialchars(rtrim($base_url, '/') . '/sw.js'); ?>')
                    .catch(() => {});
            });
        }
    </script>
    <meta name="csrf-token" content="<?php echo htmlspecialchars((string)($_SESSION['csrf_token'] ?? '')); ?>">
    <script>
        // Bootstrap 5.3 color modes: set theme early to avoid flash.
        (() => {
            const key = 'md_theme';
            let stored = '';
            try {
                stored = String(window.localStorage.getItem(key) || '');
            } catch (e) {
                stored = '';
            }

            const preferred = (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ?
                'dark' :
                'light';
            let theme;
            if (stored === 'dark' || stored === 'light') {
                theme = stored;
            } else if (stored === 'system') {
                theme = preferred;
            } else {
                theme = 'light';
            }
            document.documentElement.setAttribute('data-bs-theme', theme);
            window.__syncThemeLogo = function(isDark) {
                document.querySelectorAll('img[src*="icon.svg"], img[src*="icon-dark.svg"]').forEach(function(img) {
                    if (img.hasAttribute('data-static-logo')) return;
                    var src = img.getAttribute('src') || '';
                    var next = isDark ? src.replace('icon.svg', 'icon-dark.svg') : src.replace('icon-dark.svg', 'icon.svg');
                    if (next !== src) img.setAttribute('src', next);
                });
            };
            if (theme === 'dark') {
                document.addEventListener('DOMContentLoaded', function() { window.__syncThemeLogo(true); });
            }
        })();
    </script>
    <?php if (!empty($faviconPath)): ?>
        <link rel="icon" href="<?php echo htmlspecialchars($faviconPath); ?>" type="image/svg+xml">
        <link rel="shortcut icon" href="<?php echo htmlspecialchars($faviconPath); ?>">
    <?php endif; ?>
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($meta_description); ?>">
    <?php if ($meta_keywords !== ''): ?>
        <meta name="keywords" content="<?php echo htmlspecialchars($meta_keywords); ?>">
    <?php endif; ?>
    <meta name="author" content="<?php echo htmlspecialchars($meta_author); ?>">
    <meta name="robots" content="<?php echo htmlspecialchars($meta_robots); ?>">
    <?php if ($meta_keywords_str !== ''): ?>
        <meta name="keywords" content="<?php echo htmlspecialchars($meta_keywords_str); ?>">
    <?php endif; ?>
    <meta name="language" content="Indonesian">
    <meta name="revisit-after" content="7 days">

    <!-- Open Graph / Facebook -->
    <meta property="og:site_name" content="MATHDOSMAN">
    <meta property="og:title" content="<?php echo htmlspecialchars($meta_og_title); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($meta_og_description); ?>">
    <meta property="og:type" content="<?php echo htmlspecialchars($meta_og_type); ?>">
    <meta property="og:locale" content="id_ID">
    <?php if ($meta_url !== ''): ?>
        <meta property="og:url" content="<?php echo htmlspecialchars($meta_url); ?>">
        <link rel="canonical" href="<?php echo htmlspecialchars($meta_url); ?>">
    <?php endif; ?>
    <?php if ($meta_og_image !== ''): ?>
        <meta property="og:image" content="<?php echo htmlspecialchars($meta_og_image); ?>">
        <meta property="og:image:width" content="1024">
        <meta property="og:image:height" content="1024">
        <meta property="og:image:alt" content="<?php echo htmlspecialchars($meta_og_title); ?>">
    <?php endif; ?>

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($meta_og_title); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($meta_og_description); ?>">
    <?php if ($meta_og_image !== ''): ?>
        <meta name="twitter:image" content="<?php echo htmlspecialchars($meta_og_image); ?>">
    <?php endif; ?>

    <!-- Schema.org JSON-LD -->
    <?php if ($schema_markup !== ''): ?>
        <?php echo $schema_markup; ?>
    <?php endif; ?>
    <?php if (!empty($breadcrumb_items)): ?>
        <?php echo seo_render_breadcrumb_schema($breadcrumb_items, (string)$base_url); ?>
    <?php endif; ?>

    <?php if (!$disable_adsense): ?>
        <meta name="google-adsense-account" content="ca-pub-4649430696681971">
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4649430696681971" crossorigin="anonymous"></script>
    <?php endif; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" rel="stylesheet">
    <link href="<?php echo htmlspecialchars(asset_url('assets/css/style.css', (string)$base_url)); ?>" rel="stylesheet">
    <link href="<?php echo htmlspecialchars(asset_url('assets/css/theme-pro.css', (string)$base_url)); ?>" rel="stylesheet">
    <link href="<?php echo htmlspecialchars(asset_url('assets/css/tabler-custom.css', (string)$base_url)); ?>" rel="stylesheet">
    <?php if ($isFrontArea): ?>
        <link href="<?php echo htmlspecialchars(asset_url('assets/css/front.css', (string)$base_url)); ?>" rel="stylesheet">
    <?php endif; ?>
    <?php if ($use_print_soal_css): ?>
        <link href="<?php echo htmlspecialchars(asset_url('assets/css/print-soal.css', (string)$base_url)); ?>" rel="stylesheet">
    <?php endif; ?>

    <?php
    // Optional per-page stylesheets.
    // Usage before include header.php:
    //   $extra_stylesheets = ['assets/css/some-page.css'];
    $extra_stylesheets = $extra_stylesheets ?? [];
    if (is_string($extra_stylesheets) && trim($extra_stylesheets) !== '') {
        $extra_stylesheets = [trim($extra_stylesheets)];
    }
    if (is_array($extra_stylesheets)) {
        foreach ($extra_stylesheets as $cssPath) {
            if (!is_string($cssPath)) {
                continue;
            }
            $cssPath = trim($cssPath);
            if ($cssPath === '') {
                continue;
            }
            echo '<link href="' . htmlspecialchars(asset_url($cssPath, (string)$base_url)) . '" rel="stylesheet">';
        }
    }

    // Tema Tabler untuk seluruh area siswa (dimuat terakhir agar menimpa style lama).
    if (!empty($isStudentArea)) {
        echo '<link href="' . htmlspecialchars(asset_url('assets/css/student-tabler.css', (string)$base_url)) . '" rel="stylesheet">';
    }
    ?>

    <?php
    // Optional per-page external stylesheet links (absolute URLs).
    // Usage before include header.php:
    //   $extra_head_links = ['https://.../lib.css'];
    $extra_head_links = $extra_head_links ?? [];
    if (is_string($extra_head_links) && trim($extra_head_links) !== '') {
        $extra_head_links = [trim($extra_head_links)];
    }
    if (is_array($extra_head_links)) {
        foreach ($extra_head_links as $href) {
            if (!is_string($href)) {
                continue;
            }
            $href = trim($href);
            if ($href === '') {
                continue;
            }
            // Allow only http(s) to avoid accidental local paths.
            if (!preg_match('~^https?://~i', $href)) {
                continue;
            }
            echo '<link href="' . htmlspecialchars($href) . '" rel="stylesheet">';
        }
    }
    ?>

    <?php if ($use_mathjax): ?>
        <!-- KaTeX: Ultra-Fast High-Performance LaTeX Rendering -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/katex.min.css" crossorigin="anonymous">
        <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/katex.min.js" crossorigin="anonymous"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.11/dist/contrib/auto-render.min.js" crossorigin="anonymous" onload="window.__runKaTeX && window.__runKaTeX();"></script>
        <script>
            window.__katexDelimiters = [
                {left: '$$', right: '$$', display: true},
                {left: '\\[', right: '\\]', display: true},
                {left: '$', right: '$', display: false},
                {left: '\\(', right: '\\)', display: false}
            ];

            window.__normalizeLegacyMath = function(rootEl) {
                if (!rootEl || !document.createTreeWalker) return;
                var skipTags = { SCRIPT: 1, NOSCRIPT: 1, STYLE: 1, TEXTAREA: 1, PRE: 1, CODE: 1 };
                var walker = document.createTreeWalker(rootEl, NodeFilter.SHOW_TEXT, {
                    acceptNode: function(node) {
                        var p = node.parentElement;
                        while (p && p !== rootEl) {
                            if (skipTags[p.tagName] || p.classList.contains('katex') || p.classList.contains('no-katex') || p.classList.contains('no-mathjax')) {
                                return NodeFilter.FILTER_REJECT;
                            }
                            p = p.parentElement;
                        }
                        return NodeFilter.FILTER_ACCEPT;
                    }
                });
                var nodes = [];
                var cur;
                while ((cur = walker.nextNode())) {
                    if (cur.nodeValue && (cur.nodeValue.indexOf('\\begin{align') !== -1 || cur.nodeValue.indexOf('\\frac') !== -1 || cur.nodeValue.indexOf('\\log') !== -1 || cur.nodeValue.indexOf('\\[') !== -1 || cur.nodeValue.indexOf('$$') !== -1 || cur.nodeValue.indexOf('=') !== -1)) {
                        nodes.push(cur);
                    }
                }
                nodes.forEach(function(n) {
                    var txt = n.nodeValue;
                    if (txt.indexOf('\\begin{align') !== -1) {
                        txt = txt.replace(/\\begin\{align\*?\}/g, '\\begin{aligned}');
                        txt = txt.replace(/\\end\{align\*?\}/g, '\\end{aligned}');
                        txt = txt.replace(/\\\(\s*(?:\\displaystyle\s*)?\\begin\{aligned\}([\s\S]*?)\\end\{aligned\}\s*\\\)/g, '\\[\\begin{aligned}$1\\end{aligned}\\]');
                        txt = txt.replace(/(^|[^$])\$\s*(?:\\displaystyle\s*)?\\begin\{aligned\}([\s\S]*?)\\end\{aligned\}\s*\$(?!\$)/g, '$1\\[\\begin{aligned}$2\\end{aligned}\\]');
                        txt = txt.replace(/(\\\[[\s\S]*?\\\]|\$\$[\s\S]*?\$\$)|\\begin\{aligned\}([\s\S]*?)\\end\{aligned\}/g, function(m, delimited, inner) {
                            if (delimited) return delimited;
                            return '\\[\\begin{aligned}' + inner + '\\end{aligned}\\]';
                        });
                    }
                    // Ubah \frac inline (yang bukan di dalam pangkat/subskrip ^ atau _) menjadi \dfrac agar ukurannya sama besar dengan teks biasa
                    if (txt.indexOf('\\frac') !== -1) {
                        txt = txt.replace(/\\\(([\s\S]*?)\\\)/g, function(m, inner) {
                            var updated = inner.replace(/(^|[^\^_{])\\frac\b/g, '$1\\dfrac');
                            return '\\(' + updated + '\\)';
                        });
                        txt = txt.replace(/(^|[^$])\$([^$\n]+?)\$(?!\$)/g, function(m, pre, inner) {
                            var updated = inner.replace(/(^|[^\^_{])\\frac\b/g, '$1\\dfrac');
                            return pre + '$' + updated + '$';
                        });
                    }
                    // Perbaiki penulisan logaritma gaya MathJax (^a \log b) menjadi KaTeX ({}^a \log b)
                    if (txt.indexOf('\\log') !== -1) {
                        txt = txt.replace(/(^|[\s=+\-(,;:{$&|]|\\;|\\,|\\:|\\quad|\\qquad)\^([0-9a-zA-Z]|\{(?:[^{}]|\{[^}]*\})+\})\s*\\log\b/g, '$1{}^$2\\log');
                    }
                    // Pecah otomatis equation panjang (>= 2 tanda '=' di level terluar) menjadi \begin{aligned} bertingkat
                    if (txt.indexOf('=') !== -1) {
                        var splitTopLevelEq = function(expr, minLen, disallowComma) {
                            if (!expr || expr.length <= minLen || expr.indexOf('\\begin{') !== -1) return null;
                            if (disallowComma && (expr.indexOf('\\implies') !== -1 || expr.indexOf('\\iff') !== -1 || expr.indexOf('\\Rightarrow') !== -1)) return null;
                            var depth = 0, parts = [], start = 0;
                            for (var i = 0; i < expr.length; i++) {
                                var ch = expr[i];
                                if (ch === '\\' && i + 1 < expr.length) { i++; continue; }
                                if (ch === '{') depth++;
                                else if (ch === '}' && depth > 0) depth--;
                                else if (disallowComma && depth === 0 && (ch === ',' || ch === ';')) return null;
                                else if (ch === '=' && depth === 0) {
                                    var prev = i > 0 ? expr[i - 1] : '';
                                    if (prev !== '<' && prev !== '>' && prev !== '!' && prev !== ':' && prev !== '&') {
                                        parts.push(expr.slice(start, i).trim());
                                        start = i + 1;
                                    }
                                }
                            }
                            parts.push(expr.slice(start).trim());
                            if (parts.length < 3) return null;
                            var out = parts[0] + ' &= ' + parts[1];
                            for (var j = 2; j < parts.length; j++) {
                                if (parts[j] !== '') out += ' \\\\ &= ' + parts[j];
                            }
                            return '\\begin{aligned} ' + out + ' \\end{aligned}';
                        };
                        txt = txt.replace(/\\\[([\s\S]*?)\\\]/g, function(m, inner) {
                            var aligned = splitTopLevelEq(inner.trim(), 42, false);
                            return aligned ? '\\[' + aligned + '\\]' : m;
                        });
                        txt = txt.replace(/\$\$([\s\S]*?)\$\$/g, function(m, inner) {
                            var aligned = splitTopLevelEq(inner.trim(), 42, false);
                            return aligned ? '\\[' + aligned + '\\]' : m;
                        });
                        txt = txt.replace(/\\\(([\s\S]*?)\\\)/g, function(m, inner) {
                            var aligned = splitTopLevelEq(inner.trim(), 34, true);
                            return aligned ? '\\[' + aligned + '\\]' : m;
                        });
                        txt = txt.replace(/(^|[^$])\$([^$\r\n]+?)\$(?!\$)/g, function(m, pre, inner) {
                            var aligned = splitTopLevelEq(inner.trim(), 34, true);
                            return aligned ? pre + '\\[' + aligned + '\\]' : m;
                        });
                    }
                    n.nodeValue = txt;
                });
            };

            window.__fitKatexToWidth = function(rootEl) {
                var scope = rootEl || document;
                var runFit = function() {
                    var displays = scope.querySelectorAll('.katex-display');
                    displays.forEach(function(kd) {
                        var k = kd.querySelector('.katex');
                        if (!k) return;
                        k.style.removeProperty('font-size');
                        var avail = kd.clientWidth - 6;
                        var kh = k.querySelector('.katex-html');
                        var contentW = Math.max(kd.scrollWidth, k.scrollWidth, kh ? kh.scrollWidth : 0);
                        if (avail > 0 && contentW > avail) {
                            var ratio = avail / contentW;
                            if (ratio < 0.42) ratio = 0.42;
                            var computed = parseFloat(window.getComputedStyle(k).fontSize) || 16;
                            k.style.setProperty('font-size', (computed * ratio).toFixed(2) + 'px', 'important');
                        }
                    });
                };
                runFit();
                if (window.requestAnimationFrame) {
                    window.requestAnimationFrame(runFit);
                }
                if (document.fonts && document.fonts.ready) {
                    document.fonts.ready.then(runFit).catch(function(){});
                }
            };

            document.addEventListener('shown.bs.collapse', function(ev) {
                if (window.__fitKatexToWidth && ev && ev.target) {
                    window.__fitKatexToWidth(ev.target);
                }
            });

            window.renderMath = function(targetElement) {
                var el = targetElement || document.getElementById('article-content') || document.querySelector('.richtext-content');
                if (window.renderMathInElement && el) {
                    try {
                        window.__normalizeLegacyMath(el);
                        window.renderMathInElement(el, {
                            delimiters: window.__katexDelimiters,
                            ignoredTags: ['script', 'noscript', 'style', 'textarea', 'pre', 'code'],
                            ignoredClasses: ['no-mathjax', 'no-katex'],
                            throwOnError: false,
                            errorColor: '#cc0000',
                            strict: false
                        });
                        if (window.__fitKatexToWidth) {
                            window.__fitKatexToWidth(el);
                        }
                    } catch (e) {
                        console.warn('KaTeX render error:', e);
                    }
                }
            };

            window.__runKaTeX = function() {
                var run = function() {
                    var article = document.getElementById('article-content');
                    var quiz = document.getElementById('latihan-soal-content');
                    if (article || quiz) {
                        if (article) window.renderMath(article);
                        if (quiz) window.renderMath(quiz);
                    } else if (document.querySelector('.paket-sheet') || document.querySelector('.richtext-content') || document.body.classList.contains('assignment-view')) {
                        window.renderMath(document.body);
                    }
                };
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', run);
                } else {
                    run();
                }
            };

            // Polyfill window.MathJax.typesetPromise for backward compatibility with AJAX calls
            window.MathJax = {
                typesetPromise: function(elements) {
                    return new Promise(function(resolve) {
                        try {
                            if (Array.isArray(elements)) {
                                elements.forEach(function(el) { if (el) window.renderMath(el); });
                            } else if (elements) {
                                window.renderMath(elements);
                            } else {
                                window.renderMath(document.body);
                            }
                        } catch (err) {
                            console.warn('MathJax polyfill error:', err);
                        }
                        resolve();
                    });
                }
            };

            if (window.renderMathInElement) {
                window.__runKaTeX();
            }
        </script>
    <?php endif; ?>
    <?php
    $use_recaptcha = !empty($use_recaptcha);
    $recaptcha_site_key = defined('RECAPTCHA_SITE_KEY') ? (string)RECAPTCHA_SITE_KEY : '';
    if ($use_recaptcha && $recaptcha_site_key !== ''):
    ?>
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <?php endif; ?>
</head>
<?php
// Body layout classes:
// - Admin pages with sidebar: admin-layout + sidebar-collapsed (start collapsed, toggleable).
// - Student pages with sidebar: admin-layout only (sidebar always visible on desktop).
$body_layout_class = '';
if ($useAdminSidebar) {
    $body_layout_class = ' admin-layout sidebar-collapsed';
} elseif ($useStudentSidebar) {
    $body_layout_class = ' admin-layout';
}
?>

<body class="bg-body-tertiary<?php echo $body_layout_class; ?><?php echo $studentAreaBodyClass; ?><?php echo $studentLayoutBodyClass; ?><?php echo $siswaAdminBodyClass; ?><?php echo $body_class !== '' ? (' ' . htmlspecialchars($body_class)) : ''; ?>">
    <?php if (!empty($disable_navbar)): ?>
            <div class="theme-toggle-floating" aria-label="Ganti tema">
            <button
                type="button"
                class="btn btn-outline-secondary btn-sm shadow md-theme-toggle"
                id="themeToggle"
                aria-label="Ganti tema"
                title="Dark/Light">
                <i class="bi bi-moon-stars-fill" aria-hidden="true"></i>
            </button>
            <span class="theme-indicator small text-muted ms-2 d-none d-sm-inline">-</span>
        </div>
    <?php endif; ?>
    <?php if (!$disable_navbar): ?>
        <nav class="navbar navbar-expand-lg bg-body-tertiary mb-2 mb-md-3 app-navbar border-bottom sticky-top">
            <div class="<?php echo $useSidebar ? 'container-fluid' : 'container'; ?>">
                <?php if ($useSidebar && !$useStudentSidebar): ?>
                    <button class="btn btn-outline-secondary me-2" type="button" id="sidebarToggle" aria-controls="adminSidebar" aria-label="Toggle sidebar">
                        <i class="ti ti-menu-2"></i>
                    </button>
                <?php endif; ?>
                <a class="navbar-brand d-inline-flex align-items-center gap-2" href="<?php echo $base_url; ?>/index.php" aria-label="MATHDOSMAN">
                    <span class="brand-mark" aria-hidden="true">
                        <?php if (!empty($brandLogoPath)): ?>
                            <img class="brand-logo" src="<?php echo htmlspecialchars($brandLogoPath); ?>" width="32" height="32" alt="Logo MATHDOSMAN" loading="eager" decoding="async">
                        <?php else: ?>
                            <i class="ti ti-math-symbols" style="font-size: 1.6rem;"></i>
                        <?php endif; ?>
                    </span>
                    <span class="brand-name"><span class="brand-math">MATH</span><span class="brand-dosman">DOSMAN</span></span>
                </a>
                <div class="d-flex align-items-center gap-2 ms-auto">
                    <?php if ($useSidebar): ?>
                        <button
                            type="button"
                            class="btn btn-outline-secondary btn-sm md-theme-toggle"
                            id="themeToggle"
                            aria-label="Ganti tema"
                            title="Dark/Light">
                            <i class="ti ti-moon" aria-hidden="true"></i>
                        </button>
                    <?php endif; ?>

                    <?php if ($isStudentArea && $isStudent && $studentHasPhoto && $studentPhotoUrl !== ''): ?>
                        <button
                            type="button"
                            class="btn btn-link p-0 student-top-avatar-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#studentProfileModal"
                            aria-label="Profil & Logout">
                            <span class="student-top-avatar-inner">
                                <img
                                    src="<?php echo htmlspecialchars($studentPhotoUrl); ?>"
                                    alt="Foto siswa"
                                    class="student-top-avatar-img"
                                    width="36"
                                    height="36"
                                    loading="lazy">
                            </span>
                        </button>
                    <?php elseif ($isStudentArea && $isStudent): ?>
                        <a
                            href="<?php echo $base_url; ?>/siswa/logout.php"
                            class="btn btn-outline-secondary btn-sm student-top-logout-btn"
                            aria-label="Logout"
                            title="Logout">
                            <i class="ti ti-logout" aria-hidden="true"></i>
                        </a>
                    <?php endif; ?>

                    <?php if ($has_navbar_menu): ?>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                    <?php endif; ?>
                </div>
                <div class="<?php echo $has_navbar_menu ? 'collapse navbar-collapse' : 'navbar-collapse'; ?>" id="navbarNav">
                    <?php if (!$useSidebar): ?>
                        <ul class="navbar-nav me-auto ms-lg-3 gap-lg-1">
                            <li class="nav-item">
                                <?php $isActive = ($currentPage === '' || $currentPage === 'index.php'); ?>
                                <a class="nav-link px-lg-2.5 rounded-3<?php echo $isActive ? ' active fw-semibold' : ''; ?>" href="<?php echo $base_url; ?>/index.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                                    <i class="ti ti-home me-1"></i> Beranda
                                </a>
                            </li>
                            <li class="nav-item">
                                <?php $isActive = ($currentPage === 'daftar-isi.php'); ?>
                                <a class="nav-link px-lg-2.5 rounded-3<?php echo $isActive ? ' active fw-semibold' : ''; ?>" href="<?php echo $base_url; ?>/daftar-isi.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                                    <i class="ti ti-list me-1"></i> Daftar Isi
                                </a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link px-lg-2.5 rounded-3 dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="ti ti-sparkles me-1"></i> Fitur
                                </a>
                                <ul class="dropdown-menu shadow-sm border-0 rounded-3">
                                    <li><a class="dropdown-item fw-semibold d-flex align-items-center gap-2" href="<?php echo $base_url; ?>/perangkat-ajar.php"><i class="ti ti-file-certificate text-primary"></i> Perangkat Ajar (RPP STEM)</a></li>
                                    <li><hr class="dropdown-divider my-1"></li>
                                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="<?php echo $base_url; ?>/game/"><i class="ti ti-device-gamepad-2 text-warning"></i> Game Matematika</a></li>
                                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="<?php echo $base_url; ?>/kalkulator.php"><i class="ti ti-calculator text-info"></i> Kalkulator</a></li>
                                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="<?php echo $base_url; ?>/simulasi.php"><i class="ti ti-clock-play text-success"></i> Simulasi CAT</a></li>
                                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="<?php echo $base_url; ?>/glosarium.php"><i class="ti ti-book-2 text-primary"></i> Glosarium Rumus</a></li>
                                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="<?php echo $base_url; ?>/lembar-kerja.php"><i class="ti ti-printer text-secondary"></i> Lembar Kerja PDF</a></li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <?php $isActive = ($currentPage === 'tentang.php'); ?>
                                <a class="nav-link px-lg-2.5 rounded-3<?php echo $isActive ? ' active fw-semibold' : ''; ?>" href="<?php echo $base_url; ?>/tentang.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                                    <i class="ti ti-info-circle me-1"></i> Tentang
                                </a>
                            </li>
                            <li class="nav-item">
                                <?php $isActive = ($currentPage === 'kontak.php'); ?>
                                <a class="nav-link px-lg-2.5 rounded-3<?php echo $isActive ? ' active fw-semibold' : ''; ?>" href="<?php echo $base_url; ?>/kontak.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                                    <i class="ti ti-mail me-1"></i> Kontak
                                </a>
                            </li>
                        </ul>
                    <?php endif; ?>
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                        <?php if (!$useSidebar): ?>
                            <li class="nav-item d-flex align-items-center">
                                <button
                                    type="button"
                                    class="btn btn-outline-secondary btn-sm rounded-circle d-inline-flex align-items-center justify-content-center md-theme-toggle"
                                    id="themeToggle"
                                    style="width: 34px; height: 34px; padding: 0;"
                                    aria-label="Ganti tema"
                                    title="Ganti Tema (Gelap / Terang)">
                                    <i class="bi bi-moon-stars-fill" aria-hidden="true"></i>
                                </button>
                            </li>
                            <?php if ($isStudent): ?>
                                <li class="nav-item dropdown">
                                    <button class="btn btn-outline-secondary btn-sm rounded-pill px-3 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="ti ti-user me-1"></i>Siswa
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <span class="dropdown-item-text">
                                                <?php echo htmlspecialchars((string)($_SESSION['student']['nama_siswa'] ?? 'Siswa')); ?>
                                                <small class="d-block opacity-75">
                                                    <?php echo htmlspecialchars((string)($_SESSION['student']['kelas'] ?? '')); ?>
                                                    <?php echo htmlspecialchars((string)($_SESSION['student']['rombel'] ?? '')); ?>
                                                </small>
                                            </span>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item" href="<?php echo $base_url; ?>/siswa/dashboard.php">Dashboard Siswa</a></li>
                                        <li><a class="dropdown-item" href="<?php echo $base_url; ?>/siswa/logout.php">Logout</a></li>
                                    </ul>
                                </li>
                            <?php else: ?>
                                <li class="nav-item">
                                    <a class="btn btn-outline-primary btn-sm px-3 py-1.5 rounded-pill fw-semibold d-inline-flex align-items-center gap-1" href="<?php echo $base_url; ?>/siswa/login.php">
                                        <i class="ti ti-login"></i>
                                        <span>Login Siswa</span>
                                    </a>
                                </li>
                            <?php endif; ?>
                        <?php endif; ?>
                        <?php if (!empty($_SESSION['user'])): ?>
                            <?php if (!$useSidebar): ?>
                                <li class="nav-item me-2">
                                    <a class="btn btn-outline-secondary" href="<?php echo $base_url; ?>/dashboard.php">Admin</a>
                                </li>
                            <?php endif; ?>
                            <li class="nav-item dropdown">
                                <button class="btn btn-outline-secondary btn-sm dropdown-toggle d-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="ti ti-user"></i>
                                    <span><?php echo htmlspecialchars($_SESSION['user']['name'] ?? 'Akun'); ?></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                    <li>
                                        <span class="dropdown-item-text">
                                            <div class="fw-bold"><?php echo htmlspecialchars($_SESSION['user']['name']); ?></div>
                                            <small class="text-muted text-uppercase"><?php echo htmlspecialchars($_SESSION['user']['role']); ?></small>
                                        </span>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2" href="<?php echo $base_url; ?>/admin/change_password.php">
                                            <i class="ti ti-key"></i> Ganti Password
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2 text-danger" href="<?php echo $base_url; ?>/logout.php">
                                            <i class="ti ti-logout"></i> Logout
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            </div>
            </div>
        </nav>
    <?php endif; ?>
    <?php if ($isStudentArea && $isStudent): ?>
        <div class="modal fade" id="studentProfileModal" tabindex="-1" aria-labelledby="studentProfileModalLabel" aria-hidden="true" data-no-swal="1">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content">
                    <div class="modal-body p-3">
                        <div class="d-flex flex-column align-items-center text-center">
                            <?php if ($studentModalPhotoUrl !== ''): ?>
                                <div class="student-profile-modal-photo mb-3">
                                    <img src="<?php echo htmlspecialchars($studentModalPhotoUrl); ?>" alt="Foto siswa" class="img-fluid rounded-circle">
                                </div>
                            <?php endif; ?>
                            <h6 class="mb-1">
                                <?php echo htmlspecialchars((string)($_SESSION['student']['nama_siswa'] ?? '')); ?>
                            </h6>
                            <div class="text-muted small mb-3">
                                Kelas <?php
                                        $kelasLabel = trim((string)($_SESSION['student']['kelas'] ?? ''));
                                        $rombelLabel = trim((string)($_SESSION['student']['rombel'] ?? ''));
                                        $kelasRombel = trim($kelasLabel . ' ' . $rombelLabel);
                                        echo htmlspecialchars($kelasRombel);
                                        ?>
                            </div>
                            <dl class="row small text-start w-100 mb-0 student-profile-modal-details">
                                <dt class="col-4">Username</dt>
                                <dd class="col-8 mb-1">
                                    <?php echo htmlspecialchars((string)($_SESSION['student']['username'] ?? '')); ?>
                                </dd>
                                <dt class="col-4">No HP</dt>
                                <dd class="col-8 mb-1">
                                    <?php echo htmlspecialchars((string)($_SESSION['student']['no_hp'] ?? '')); ?>
                                </dd>
                            </dl>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between py-2 px-3">
                        <div class="d-flex align-items-center gap-2 w-100 justify-content-between">
                            <a href="<?php echo $base_url; ?>/siswa/profile_edit.php" class="btn btn-outline-primary btn-sm">
                                <i class="ti ti-user-edit"></i>
                                <span>Kelola Profil</span>
                            </a>
                            <div class="d-flex align-items-center gap-2">
                                <a href="<?php echo $base_url; ?>/siswa/logout.php" class="btn btn-outline-danger btn-sm" aria-label="Logout">
                                    <i class="ti ti-logout" aria-hidden="true"></i>
                                    <span>Logout</span>
                                </a>
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <?php if ($useAdminSidebar): ?>
        <aside class="app-sidebar" id="adminSidebar" aria-label="Sidebar Admin">
            <div class="app-sidebar-inner">
                <div class="small text-white-50 mb-2">Menu Admin</div>
                <nav class="nav flex-column">
                    <?php $isActive = ($currentPage === 'dashboard.php'); ?>
                    <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/dashboard.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                        <i class="ti ti-dashboard"></i>
                        <span>Dashboard</span>
                    </a>

                    <hr class="my-2 opacity-25">
                    <?php
                    $webSectionPages = [
                        'packages.php',
                        'package_add.php',
                        'package_edit.php',
                        'package_items.php',
                        'package_question_add.php',
                        'butir_soal.php',
                        'question_edit.php',
                        'question_view.php',
                        'question_duplicate.php',
                        'questions.php',
                        'questions_import.php',
                        'questions_export.php',
                        'contents.php',
                        'content_add.php',
                        'content_edit.php',
                        'content_view.php',
                        'posts.php',
                        'post_add.php',
                        'home_carousel.php',
                        'visits.php',
                        'comments.php',
                        'mapel.php',
                    ];
                    $webSectionActive = in_array($currentPage, $webSectionPages, true);
                    // Default collapsed, auto-expand when a child is active.
                    $webSectionExpanded = $webSectionActive;
                    ?>
                    <a class="nav-link sidebar-link<?php echo $webSectionExpanded ? '' : ' collapsed'; ?>" data-bs-toggle="collapse" href="#adminSidebarWeb" role="button" aria-expanded="<?php echo $webSectionExpanded ? 'true' : 'false'; ?>" aria-controls="adminSidebarWeb">
                        <i class="ti ti-world"></i>
                        <span class="sidebar-section-emphasis">Web</span>
                    </a>

                    <div class="collapse<?php echo $webSectionExpanded ? ' show' : ''; ?>" id="adminSidebarWeb">

                        <?php
                        $isPublishedPackagesList = ($currentPage === 'packages.php') && ((string)($_GET['status'] ?? '') === 'published');
                        $isActive = in_array($currentPage, ['packages.php', 'package_add.php', 'package_edit.php', 'package_items.php', 'package_question_add.php'], true) && !$isPublishedPackagesList;
                        ?>
                        <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/admin/packages.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                            <i class="ti ti-packages"></i>
                            <span>Paket Soal</span>
                        </a>

                        <?php
                        $isActive = in_array($currentPage, ['butir_soal.php', 'question_edit.php', 'question_view.php', 'question_duplicate.php'], true);
                        ?>
                        <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/admin/butir_soal.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                            <i class="ti ti-list-check"></i>
                            <span>Butir Soal</span>
                        </a>

                        <?php
                        $isActive = in_array($currentPage, ['questions.php', 'questions_import.php', 'questions_import_txt.php', 'questions_export.php'], true);
                        ?>
                        <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/admin/questions.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                            <i class="ti ti-cloud-upload"></i>
                            <span>Upload</span>
                        </a>

                        <?php
                        $isActive = in_array($currentPage, ['contents.php', 'content_add.php', 'content_edit.php', 'content_view.php'], true);
                        ?>
                        <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/admin/contents.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                            <i class="ti ti-article"></i>
                            <span>Konten</span>
                        </a>

                        <?php
                        $isActive = $isPublishedPackagesList;
                        ?>
                        <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/admin/packages.php?status=published" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                            <i class="ti ti-notes"></i>
                            <span>Postingan</span>
                        </a>

                        <?php $isActive = ($currentPage === 'visits.php'); ?>
                        <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/admin/visits.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                            <i class="ti ti-chart-line"></i>
                            <span>Kunjungan</span>
                        </a>

                        <?php $isActive = ($currentPage === 'comments.php'); ?>
                        <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/admin/comments.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                            <i class="ti ti-messages"></i>
                            <span>Komentar</span>
                        </a>

                        <?php $isActive = ($currentPage === 'home_carousel.php'); ?>
                        <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/admin/home_carousel.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="2" />
                                <path d="M8 13l2.5-3 3.5 4.5 2.5-3 3.5 4" />
                            </svg>
                            <span>Carousel Beranda</span>
                        </a>

                        <?php $isActive = ($currentPage === 'mapel.php'); ?>
                        <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/admin/mapel.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 19a2 2 0 0 0 2 2h14" />
                                <path d="M4 5a2 2 0 0 1 2-2h14v18H6a2 2 0 0 1-2-2z" />
                                <path d="M8 7h8" />
                            </svg>
                            <span>Kategori</span>
                        </a>

                    </div>

                    <hr class="my-2 opacity-25">
                    <?php
                    $ujianSectionPages = [
                        'exam_packages.php',
                        'assignments.php',
                        'assignment_add.php',
                        'assignment_edit.php',
                        'assignment_students.php',
                        'assignment_batch_edit.php',
                        'results.php',
                        'results_student.php',
                        'result_view.php',
                        'monitoring_ujian.php',
                        'students.php',
                        'student_add.php',
                        'student_edit.php',
                        'student_view.php',
                        'students_import.php',
                        'rombels.php',
                    ];
                    $ujianSectionActive = ((strpos($scriptName, '/siswa/admin/') !== false) && in_array($currentPage, $ujianSectionPages, true)) || ($currentPage === 'rekap_nilai.php');
                    // Default collapsed, auto-expand when a child is active.
                    $ujianSectionExpanded = $ujianSectionActive;
                    ?>
                    <a class="nav-link sidebar-link<?php echo $ujianSectionExpanded ? '' : ' collapsed'; ?>" data-bs-toggle="collapse" href="#adminSidebarUjian" role="button" aria-expanded="<?php echo $ujianSectionExpanded ? 'true' : 'false'; ?>" aria-controls="adminSidebarUjian">
                        <i class="ti ti-school"></i>
                        <span class="sidebar-section-emphasis">Ujian</span>
                    </a>

                    <div class="collapse<?php echo $ujianSectionExpanded ? ' show' : ''; ?>" id="adminSidebarUjian">

                        <?php
                        $isActive = ($currentPage === 'exam_packages.php');
                        ?>
                        <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/siswa/admin/exam_packages.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                            <i class="ti ti-certificate"></i>
                            <span>Paket Ujian</span>
                        </a>

                        <?php
                        $isActive = in_array($currentPage, ['assignments.php', 'assignment_add.php', 'assignment_edit.php', 'assignment_students.php', 'assignment_batch_edit.php'], true);
                        ?>
                        <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/siswa/admin/assignments.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                            <i class="ti ti-clipboard-check"></i>
                            <span>Penugasan Siswa</span>
                        </a>

                        <?php
                        $isActive = in_array($currentPage, ['results.php', 'results_student.php', 'result_view.php'], true);
                        ?>
                        <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/siswa/admin/results.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                            <i class="ti ti-trophy"></i>
                            <span>Hasil</span>
                        </a>

                        <?php
                        $isActive = ($currentPage === 'rekap_nilai.php');
                        ?>
                        <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/admin/rekap_nilai.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                            <i class="ti ti-chart-bar"></i>
                            <span>Rekap Nilai</span>
                        </a>

                        <?php
                        $isActive = ($currentPage === 'monitoring_ujian.php');
                        ?>
                        <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/siswa/admin/monitoring_ujian.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                            <i class="ti ti-device-desktop-analytics"></i>
                            <span>Monitoring Ujian</span>
                        </a>

                        <?php
                        $isActive = in_array($currentPage, ['students.php', 'student_add.php', 'student_edit.php', 'student_view.php', 'students_import.php'], true);
                        ?>
                        <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/siswa/admin/students.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                            <i class="ti ti-users"></i>
                            <span>Data Siswa</span>
                        </a>

                        <?php
                        $isActive = ($currentPage === 'rombels.php');
                        ?>
                        <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/siswa/admin/rombels.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                            <i class="ti ti-layout-grid"></i>
                            <span>Rombel</span>
                        </a>

                    </div>

                    <hr class="my-2 opacity-25">

                    <?php
                    $absenSectionPages = [
                        'attendance_settings.php',
                        'attendance_windows.php',
                        'attendance_window_view.php',
                        'attendance_report.php',
                        'attendance_report_detail.php',
                        'attendance_reports.php',
                        'attendance_requests.php',
                    ];
                    $absenSectionActive = (strpos($scriptName, '/siswa/admin/') !== false) && in_array($currentPage, $absenSectionPages, true);
                    $absenSectionExpanded = $absenSectionActive;
                    ?>
                    <a class="nav-link sidebar-link<?php echo $absenSectionExpanded ? '' : ' collapsed'; ?>" data-bs-toggle="collapse" href="#adminSidebarAbsen" role="button" aria-expanded="<?php echo $absenSectionExpanded ? 'true' : 'false'; ?>" aria-controls="adminSidebarAbsen">
                        <span class="sidebar-section-emphasis">Absen</span>
                    </a>

                    <div class="collapse<?php echo $absenSectionExpanded ? ' show' : ''; ?>" id="adminSidebarAbsen">

                        <?php
                        $isActive = ($currentPage === 'attendance_settings.php') && (strpos($scriptName, '/siswa/admin/') !== false);
                        ?>
                        <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/siswa/admin/attendance_settings.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                            <i class="ti ti-map-pin"></i>
                            <span>Pengaturan Titik</span>
                        </a>

                        <?php
                        $isActive = in_array($currentPage, ['attendance_windows.php', 'attendance_window_view.php'], true) && (strpos($scriptName, '/siswa/admin/') !== false);
                        ?>
                        <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/siswa/admin/attendance_windows.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                            <i class="ti ti-calendar-time"></i>
                            <span>Jadwal Absen</span>
                        </a>

                        <?php
                        $isActive = ($currentPage === 'attendance_reports.php') && (strpos($scriptName, '/siswa/admin/') !== false);
                        ?>
                        <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/siswa/admin/attendance_reports.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                            <i class="ti ti-file-analytics"></i>
                            <span>Laporan Absen</span>
                        </a>

                        <?php
                        $isActive = in_array($currentPage, ['attendance_report.php', 'attendance_report_detail.php'], true) && (strpos($scriptName, '/siswa/admin/') !== false);
                        ?>
                        <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/siswa/admin/attendance_report.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                            <i class="ti ti-printer"></i>
                            <span>Cetak Rekap Absen</span>
                        </a>

                        <?php
                        $isActive = ($currentPage === 'attendance_requests.php') && (strpos($scriptName, '/siswa/admin/') !== false);
                        ?>
                        <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/siswa/admin/attendance_requests.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                            <i class="ti ti-clock-check"></i>
                            <span>Ajuan Status Absen</span>
                        </a>

                    </div>

                    <hr class="my-2">
                    <?php $isActive = ($currentPage === 'change_password.php'); ?>
                    <a class="nav-link sidebar-link<?php echo $isActive ? ' active' : ''; ?>" href="<?php echo $base_url; ?>/admin/change_password.php" <?php echo $isActive ? ' aria-current="page"' : ''; ?>>
                        <i class="ti ti-key"></i>
                        <span>Ganti Password</span>
                    </a>
                    <a class="nav-link sidebar-link" href="<?php echo $base_url; ?>/logout.php">
                        <i class="ti ti-logout"></i>
                        <span>Logout</span>
                    </a>
                </nav>
            </div>
        </aside>
        <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>
    <?php endif; ?>

    <?php if ($useStudentSidebar): ?>
        <?php
        $stuName = trim((string)($_SESSION['student']['nama_siswa'] ?? 'Siswa'));
        $stuKelasRombel = trim(trim((string)($_SESSION['student']['kelas'] ?? '')) . ' ' . trim((string)($_SESSION['student']['rombel'] ?? '')));
        $stuAvatarUrl = $studentHasPhoto ? $studentPhotoUrl : asset_url('assets/img/no-photo.png', (string)$base_url);
        $inStudentPages = (strpos($scriptName, '/siswa/') !== false) && (strpos($scriptName, '/siswa/admin/') === false);
        $stuNavItem = function (string $href, string $icon, string $label, bool $active) {
            echo '<a class="nav-link sidebar-link' . ($active ? ' active' : '') . '" href="' . htmlspecialchars($href) . '"' . ($active ? ' aria-current="page"' : '') . '>'
                . '<i class="ti ' . htmlspecialchars($icon) . '" aria-hidden="true"></i>'
                . '<span>' . htmlspecialchars($label) . '</span></a>';
        };
        $miniGamePages = ['game_math.php', 'game_math_scores.php'];
        $miniGameActive = in_array($currentPage, $miniGamePages, true) && $inStudentPages;
        $miniGameExpanded = $miniGameActive;
        $requestUri = (string)($_SERVER['REQUEST_URI'] ?? '');
        $isMulDivMode = (strpos($requestUri, 'mode=muldiv') !== false);
        ?>
        <aside class="app-sidebar" id="studentSidebar" aria-label="Sidebar Siswa">
            <div class="app-sidebar-inner">
                <div class="student-sidebar-user">
                    <span class="avatar avatar-md" style="background-image: url('<?php echo htmlspecialchars($stuAvatarUrl); ?>');" role="img" aria-label="Foto siswa"></span>
                    <div class="student-sidebar-user-text">
                        <div class="student-sidebar-user-name"><?php echo htmlspecialchars($stuName !== '' ? $stuName : 'Siswa'); ?></div>
                        <div class="student-sidebar-user-meta"><?php echo $stuKelasRombel !== '' ? 'Kelas ' . htmlspecialchars($stuKelasRombel) : 'Siswa'; ?></div>
                    </div>
                </div>

                <div class="student-sidebar-title">Menu Siswa</div>
                <nav class="nav flex-column">
                    <?php
                    $stuNavItem($base_url . '/siswa/dashboard.php', 'ti-layout-dashboard', 'Dashboard', in_array($currentPage, ['dashboard.php', 'assignment_view.php'], true) && $inStudentPages);
                    $stuNavItem($base_url . '/siswa/results.php', 'ti-chart-line', 'Hasil', ($currentPage === 'results.php') && $inStudentPages);
                    $stuNavItem($base_url . '/siswa/profile_edit.php', 'ti-user-circle', 'Edit Profil', ($currentPage === 'profile_edit.php') && $inStudentPages);
                    ?>

                    <a class="nav-link sidebar-link sidebar-group-toggle<?php echo $miniGameExpanded ? '' : ' collapsed'; ?>" data-bs-toggle="collapse" href="#studentSidebarMiniGame" role="button" aria-expanded="<?php echo $miniGameExpanded ? 'true' : 'false'; ?>" aria-controls="studentSidebarMiniGame">
                        <i class="ti ti-device-gamepad-2" aria-hidden="true"></i>
                        <span>Mini Game</span>
                        <i class="ti ti-chevron-down sidebar-chevron" aria-hidden="true"></i>
                    </a>

                    <div class="collapse sidebar-submenu<?php echo $miniGameExpanded ? ' show' : ''; ?>" id="studentSidebarMiniGame">
                        <?php
                        $stuNavItem($base_url . '/siswa/game_math.php', 'ti-plus-minus', 'Tambah / Kurang', ($currentPage === 'game_math.php') && !$isMulDivMode && $inStudentPages);
                        $stuNavItem($base_url . '/siswa/game_math.php?mode=muldiv', 'ti-x', 'Kali / Bagi', ($currentPage === 'game_math.php') && $isMulDivMode && $inStudentPages);
                        $stuNavItem($base_url . '/siswa/game_math_scores.php', 'ti-trophy', 'Highscore', ($currentPage === 'game_math_scores.php') && $inStudentPages);
                        ?>
                    </div>

                    <hr class="my-2">
                    <a class="nav-link sidebar-link" href="<?php echo $base_url; ?>/siswa/logout.php">
                        <i class="ti ti-logout" aria-hidden="true"></i>
                        <span>Logout</span>
                    </a>
                </nav>
            </div>
        </aside>
        <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>
    <?php endif; ?>

    <div class="container mb-5 app-container<?php echo $disable_navbar ? ' mt-4' : ''; ?>">
        <div class="content-card">
            <?php if ($useSidebar): ?>
                <div class="row">
                    <div class="col-12">
                    <?php endif; ?>