<?php
/**
 * pdf.php
 * Unduh langsung file PDF A4 ber-KaTeX & SVG tajam untuk MathDosman.
 * Mendukung 3 mode resmi:
 *   - mode=soal     -> LKPD-<kode>.pdf (LKPD Formal Siap Pakai Guru, hemat kertas A4)
 *   - mode=materi   -> Materi-<slug>.pdf (Modul Materi Pembelajaran)
 *   - mode=gabungan -> Modul-Lengkap-<kode>.pdf (Bagian I Materi + page break + Bagian II LKPD Soal)
 *
 * Mekanisme:
 *   1. Cek cache PDF di pdf-cache/v2/ (instan < 0.1 detik jika sudah tersedia).
 *   2. Jika belum ada, render otomatis via Google Chrome Headless dari pdf_cetak.php
 *      (KaTeX LaTeX & SVG 100% tajam), simpan ke cache, lalu langsung kirim sebagai file download .pdf.
 *   3. Fallback aman: jika Chrome Headless tidak tersedia di lingkungan lokal, arahkan ke pdf_cetak.php.
 */

$paket  = preg_replace('/[^a-zA-Z0-9\-_]/', '', (string)($_GET['paket'] ?? ''));
$materi = preg_replace('/[^a-zA-Z0-9\-_]/', '', (string)($_GET['materi'] ?? ''));
$mode   = strtolower(trim((string)($_GET['mode'] ?? '')));
$forceRefresh = !empty($_GET['refresh']);

if (!in_array($mode, ['soal', 'materi', 'gabungan'], true)) {
    if ($paket !== '' && $materi !== '') {
        $mode = 'gabungan';
    } elseif ($paket !== '') {
        $mode = 'soal';
    } elseif ($materi !== '') {
        $mode = 'materi';
    } else {
        http_response_code(400);
        exit('Gunakan pdf.php?mode=soal&paket=KODE, pdf.php?mode=materi&materi=SLUG, atau pdf.php?mode=gabungan&paket=KODE&materi=SLUG');
    }
}

$cacheKey = '';
$downloadName = '';
if ($mode === 'soal' && $paket !== '') {
    $cacheKey = 'lkpd-' . $paket;
    $downloadName = 'LKPD-' . $paket . '.pdf';
} elseif ($mode === 'materi' && $materi !== '') {
    $cacheKey = 'materi-' . $materi;
    $downloadName = 'Materi-' . $materi . '.pdf';
} elseif ($mode === 'gabungan' && ($paket !== '' || $materi !== '')) {
    $cacheKey = 'gabungan-' . ($paket ?: $materi);
    $downloadName = 'Modul-Lengkap-' . ($paket ?: $materi) . '.pdf';
} else {
    http_response_code(400);
    exit('Parameter tidak sesuai dengan mode yang dipilih.');
}

$cacheDir = __DIR__ . '/pdf-cache/v2';
$cachedFile = $cacheDir . '/' . $cacheKey . '.pdf';

// 1. Sajikan langsung dari cache v2 bila tersedia dan valid
if (!$forceRefresh && is_file($cachedFile) && filesize($cachedFile) > 4096) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $downloadName . '"');
    header('Content-Length: ' . filesize($cachedFile));
    header('X-MathDosman-PDF-Cache: HIT');
    readfile($cachedFile);
    exit;
}

// 2. Render on-demand via layanan lokal Headless Chrome (127.0.0.1:8787)
$qs = ['mode' => $mode];
if ($paket !== '')  $qs['paket'] = $paket;
if ($materi !== '') $qs['materi'] = $materi;

$renderEndpoint = 'http://127.0.0.1:8787/render?' . http_build_query($qs);
$ctx = stream_context_create([
    'http' => [
        'method' => 'GET',
        'timeout' => 38,
        'ignore_errors' => true,
    ],
]);
@set_time_limit(45);
$resp = @file_get_contents($renderEndpoint, false, $ctx);

if ($resp === 'OK' && is_file($cachedFile) && filesize($cachedFile) > 4096) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $downloadName . '"');
    header('Content-Length: ' . filesize($cachedFile));
    header('X-MathDosman-PDF-Cache: MISS-GENERATED');
    readfile($cachedFile);
    exit;
}

// 3. Fallback jika layanan render lokal tidak tersedia (mis. di laptop lokal)
$qs['autoprint'] = '1';
header('Location: pdf_cetak.php?' . http_build_query($qs));
exit;
