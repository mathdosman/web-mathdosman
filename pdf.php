<?php
/**
 * pdf.php
 * Router unduh PDF MathDosman mendukung 3 mode:
 *   - mode=soal     (LKPD Formal Siap Pakai Guru, hemat kertas A4)
 *   - mode=materi   (Modul Materi Pembelajaran)
 *   - mode=gabungan (Modul Materi + LKPD Soal)
 *
 * Jika PDF ber-KaTeX versi terbaru sudah tersedia di pdf-cache/v2/,
 * file langsung diunduh sebagai application/pdf.
 * Jika belum ada di cache v2, pengguna diarahkan ke pdf_cetak.php
 * (tampilan A4 ber-KaTeX & SVG 100% tajam + dialog Simpan PDF otomatis).
 */

$paket  = preg_replace('/[^a-zA-Z0-9\-_]/', '', (string)($_GET['paket'] ?? ''));
$materi = preg_replace('/[^a-zA-Z0-9\-_]/', '', (string)($_GET['materi'] ?? ''));
$mode   = strtolower(trim((string)($_GET['mode'] ?? '')));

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

// 1. Cek cache PDF v2 ber-KaTeX & desain LKPD/Modul terbaru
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
}

if ($cacheKey !== '') {
    $cachedFile = __DIR__ . '/pdf-cache/v2/' . $cacheKey . '.pdf';
    if (is_file($cachedFile) && filesize($cachedFile) > 2048) {
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $downloadName . '"');
        header('Content-Length: ' . filesize($cachedFile));
        readfile($cachedFile);
        exit;
    }
}

// 2. Arahkan ke halaman cetak A4 ber-KaTeX & SVG (100% tajam tanpa merusak LaTeX)
$qs = ['mode' => $mode];
if ($paket !== '')  $qs['paket'] = $paket;
if ($materi !== '') $qs['materi'] = $materi;
if (!isset($_GET['preview'])) {
    $qs['autoprint'] = '1';
}

header('Location: pdf_cetak.php?' . http_build_query($qs));
exit;
