<?php
/**
 * perangkat-ajar-pdf.php
 * Endpoint unduh langsung PDF A4 Perangkat Ajar dengan Kop & Identitas Sekolah kustom guru.
 * Menerima POST (slug + profile_json), menyimpan token sementara di /tmp,
 * memanggil layanan Headless Chrome lokal (127.0.0.1:8787/render-pa), lalu mengirim file .pdf asli.
 */

require_once __DIR__ . '/perangkat-ajar/data/registry.php';

$slug = preg_replace('/[^a-zA-Z0-9\-_]/', '', (string)($_POST['slug'] ?? ($_GET['slug'] ?? '')));
$doc = pa_find_doc($slug);
if (!$doc) {
    http_response_code(404);
    exit('Dokumen perangkat ajar tidak ditemukan.');
}

$profile = pa_default_profile();
$rawJson = (string)($_POST['profile_json'] ?? '');
if ($rawJson !== '' && strlen($rawJson) <= 350000) {
    $decoded = json_decode($rawJson, true);
    if (is_array($decoded)) {
        foreach ($profile as $k => $v) {
            if (!isset($decoded[$k]) || !is_string($decoded[$k])) {
                continue;
            }
            if ($k === 'logo_kiri' || $k === 'logo_kanan') {
                if ($decoded[$k] === '' || preg_match('#^data:image/(png|jpeg|webp);base64,[A-Za-z0-9+/=]+$#', $decoded[$k])) {
                    $profile[$k] = $decoded[$k];
                }
            } else {
                $profile[$k] = mb_substr(trim($decoded[$k]), 0, 180);
            }
        }
    }
}

$token = bin2hex(random_bytes(12));
$profFile = '/tmp/pa-prof-' . $token . '.json';
$outPdf   = '/tmp/pa-out-' . $token . '.pdf';

@file_put_contents($profFile, json_encode($profile, JSON_UNESCAPED_UNICODE));
@chmod($profFile, 0644);

$endpoint = 'http://127.0.0.1:8787/render-pa?' . http_build_query([
    'slug' => $slug,
    'token' => $token,
]);

$ctx = stream_context_create([
    'http' => [
        'method' => 'GET',
        'timeout' => 40,
        'ignore_errors' => true,
    ],
]);
@set_time_limit(45);
$resp = @file_get_contents($endpoint, false, $ctx);
@unlink($profFile);

if ($resp === 'OK' && is_file($outPdf) && filesize($outPdf) > 4096) {
    $downloadName = preg_replace('/[^a-zA-Z0-9\-]+/', '-', $slug) . '.pdf';
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $downloadName . '"');
    header('Content-Length: ' . filesize($outPdf));
    readfile($outPdf);
    @unlink($outPdf);
    exit;
}

@unlink($outPdf);
// Fallback jika layanan lokal tidak aktif (mis. di laptop lokal)
header('Location: perangkat-ajar-view.php?slug=' . urlencode($slug));
exit;
