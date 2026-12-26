<?php
require __DIR__ . '/config/bootstrap.php';
require __DIR__ . '/includes/session.php';
app_session_start();
require __DIR__ . '/includes/security.php';
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/comments.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo 'Method Not Allowed';
    exit;
}

$pageIdentifier = trim((string)($_POST['comment_page_identifier'] ?? ''));
$action = trim((string)($_POST['comment_action'] ?? ''));
$returnUri = (string)($_POST['comment_return_uri'] ?? '');
$parentId = isset($_POST['comment_parent_id']) ? (int)$_POST['comment_parent_id'] : 0;

// Validasi return URI (hanya path relatif) untuk mencegah open redirect.
$returnUri = trim($returnUri);
if ($returnUri === '' || $returnUri[0] !== '/' || str_starts_with($returnUri, '//') || str_contains($returnUri, "\r") || str_contains($returnUri, "\n")) {
    $returnUri = '/index.php';
}

$redirectUrl = $returnUri;
// Browser tidak mengirim fragment (#...), jadi aman selalu tambahkan.
if (!str_contains($redirectUrl, '#comments')) {
    $redirectUrl .= '#comments';
}

$flash = [
    'type' => 'error',
    'msg' => 'Gagal mengirim komentar.',
    'values' => [
        'name' => '',
        'email' => '',
        'body' => '',
        'parent_id' => 0,
    ],
];

try {
    if ($action !== 'add' || $pageIdentifier === '') {
        $flash['msg'] = 'Permintaan tidak valid.';
        $_SESSION['comment_flash'] = $flash;
        header('Location: ' . $redirectUrl);
        exit;
    }

    require_csrf_valid();

    $honeypot = trim((string)($_POST['comment_website'] ?? ''));
    if ($honeypot !== '') {
        $flash['msg'] = 'Pengiriman terdeteksi tidak valid.';
        $_SESSION['comment_flash'] = $flash;
        header('Location: ' . $redirectUrl);
        exit;
    }

    if (app_comments_rate_limited()) {
        $flash['msg'] = 'Terlalu banyak komentar dalam waktu singkat. Coba lagi beberapa menit.';
        $_SESSION['comment_flash'] = $flash;
        header('Location: ' . $redirectUrl);
        exit;
    }

    $isAdmin = !empty($_SESSION['user']) && is_array($_SESSION['user']) && (($_SESSION['user']['role'] ?? '') === 'admin');
    $isStudent = !empty($_SESSION['student']) && is_array($_SESSION['student']) && !empty($_SESSION['student']['id']);
    $studentId = 0;
    $studentName = '';
    $studentEmail = '';
    if ($isStudent) {
        $studentId = (int)($_SESSION['student']['id'] ?? 0);
        $studentName = trim((string)($_SESSION['student']['nama_siswa'] ?? ''));
        $studentEmail = trim((string)($_SESSION['student']['email'] ?? ''));
    }

    $name = '';
    $email = '';
    if ($isAdmin) {
        $name = 'admin@mathdosman';
        $email = '';
    } elseif ($isStudent) {
        $name = $studentName;
        $email = $studentEmail;
    } else {
        $name = app_comments_normalize_name((string)($_POST['comment_name'] ?? ''));
        $email = trim((string)($_POST['comment_email'] ?? ''));
    }
    $body = trim((string)($_POST['comment_body'] ?? ''));

    $flash['values']['name'] = $name;
    $flash['values']['email'] = $email;
    $flash['values']['body'] = $body;
    $flash['values']['parent_id'] = $parentId;

    $errors = [];

    if ($name === '' || !app_comments_is_valid_name($name)) {
        $errors[] = 'Nama tidak valid. Gunakan 2-60 karakter.';
    }

    if (!$isStudent && $email !== '' && !app_comments_is_valid_email($email)) {
        $errors[] = 'Email tidak valid.';
    }

    if ($body === '') {
        $errors[] = 'Komentar tidak boleh kosong.';
    } elseif (mb_strlen($body) > 2000) {
        $errors[] = 'Komentar maksimal 2000 karakter.';
    }

    if ($errors) {
        $flash['msg'] = implode(' ', $errors);
        $_SESSION['comment_flash'] = $flash;
        header('Location: ' . $redirectUrl);
        exit;
    }

    // Filter anti-spam untuk pengunjung umum (admin & siswa login dilewati agar tidak mengganggu)
    if (!$isAdmin && !$isStudent) {
        $postedTs = (int)($_POST['comment_ts'] ?? 0);
        $nowTs = time();
        if ($postedTs <= 0 || ($nowTs - $postedTs) < 3 || ($nowTs - $postedTs) > 86400) {
            $flash['msg'] = 'Pengiriman terlalu cepat atau sesi formulir kadaluarsa. Silakan muat ulang halaman dan coba lagi.';
            $_SESSION['comment_flash'] = $flash;
            header('Location: ' . $redirectUrl);
            exit;
        }

        if (function_exists('app_comments_detect_spam')) {
            $spamReason = app_comments_detect_spam($name, $body);
            if ($spamReason !== null) {
                $flash['msg'] = $spamReason;
                $_SESSION['comment_flash'] = $flash;
                header('Location: ' . $redirectUrl);
                exit;
            }
        }
    }

    $ipBin = null;
    try {
        $ip = trim((string)($_SERVER['REMOTE_ADDR'] ?? ''));
        if ($ip !== '') {
            $packed = @inet_pton($ip);
            if ($packed !== false) {
                $ipBin = $packed;
            }
        }
    } catch (Throwable $e) {
        $ipBin = null;
    }

    $ua = '';
    try {
        $ua = trim((string)($_SERVER['HTTP_USER_AGENT'] ?? ''));
    } catch (Throwable $e) {
        $ua = '';
    }

    if (!isset($pdo) || !($pdo instanceof PDO)) {
        throw new RuntimeException('Koneksi DB tidak tersedia.');
    }

    // Rate-limit berbasis IP di database (mencegah bot yang mengabaikan cookie sesi)
    if (!$isAdmin && $ipBin !== null && !(defined('APP_IS_LOCAL') && APP_IS_LOCAL)) {
        try {
            $stIp = $pdo->prepare('SELECT COUNT(*) FROM site_comments WHERE ip_address = :ip AND created_at >= (NOW() - INTERVAL 10 MINUTE)');
            $stIp->execute([':ip' => $ipBin]);
            if ((int)$stIp->fetchColumn() >= 3) {
                $flash['msg'] = 'Terlalu banyak komentar dari jaringan ini dalam 10 menit terakhir. Coba lagi nanti.';
                $_SESSION['comment_flash'] = $flash;
                header('Location: ' . $redirectUrl);
                exit;
            }
        } catch (Throwable $e) {
            // abaikan jika kolom ip_address belum ada
        }
    }

    // Validasi parent_id: harus komentar approved pada halaman yang sama.
    // 1-level reply: jika parent adalah reply, balas diarahkan ke top-level parent.
    $parentIdToSave = null;
    if ($parentId > 0) {
        try {
            $stmtP = $pdo->prepare('SELECT id, parent_id FROM site_comments WHERE id = :id AND page_identifier = :pid AND status = "approved" LIMIT 1');
            $stmtP->execute([':id' => $parentId, ':pid' => $pageIdentifier]);
            $prow = $stmtP->fetch(PDO::FETCH_ASSOC);
            if (is_array($prow) && !empty($prow['id'])) {
                $pParent = isset($prow['parent_id']) ? (int)$prow['parent_id'] : 0;
                if ($pParent > 0) {
                    $parentIdToSave = $pParent;
                } else {
                    $parentIdToSave = (int)$prow['id'];
                }
            }
        } catch (Throwable $e) {
            $parentIdToSave = null;
        }
    }

    // page_url disimpan sebagai URL halaman (tanpa fragment)
    $base = '';
    try {
        $base = rtrim((string)($base_url ?? ''), '/');
    } catch (Throwable $e) {
        $base = '';
    }
    $pageUrl = $base !== '' ? ($base . $returnUri) : $returnUri;

    $stmt = $pdo->prepare('INSERT INTO site_comments
        (page_identifier, page_url, page_title, parent_id, author_name, author_email, author_student_id, body, status, user_agent, ip_address, created_at)
        VALUES
        (:pid, :purl, :ptitle, :parent_id, :name, :email, :sid, :body, "approved", :ua, :ip, NOW())');

    $stmt->execute([
        ':pid' => $pageIdentifier,
        ':purl' => $pageUrl,
        ':ptitle' => null,
        ':parent_id' => $parentIdToSave,
        ':name' => $name,
        ':email' => ($email !== '') ? $email : null,
        ':sid' => $studentId > 0 ? $studentId : null,
        ':body' => $body,
        ':ua' => $ua !== '' ? mb_substr($ua, 0, 255) : null,
        ':ip' => $ipBin,
    ]);

    app_comments_mark_posted();

    $_SESSION['comment_flash'] = [
        'type' => 'success',
        'msg' => 'Komentar terkirim.',
        'values' => [
            'name' => '',
            'email' => '',
            'body' => '',
        ],
    ];

    header('Location: ' . $redirectUrl);
    exit;
} catch (Throwable $e) {
    // Jika tabel belum dimigrasi, jangan bikin halaman fatal.
    $flash['type'] = 'error';
    $flash['msg'] = 'Komentar belum siap. Silakan jalankan migrasi database.';
    $_SESSION['comment_flash'] = $flash;
    header('Location: ' . $redirectUrl);
    exit;
}
