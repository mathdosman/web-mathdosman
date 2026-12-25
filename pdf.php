<?php
// Unduh PDF konten MathDosman TANPA penyelesaian.
// Penyelesaian/kunci hanya tersedia di website.
$src = file_get_contents(__DIR__ . "/config/config.php");
$cfg = [];
foreach (["HOST","PORT","NAME","USER","PASS"] as $k) {
    if (preg_match("/define\(\s*'DB_".$k."'\s*,\s*(?:\(int\))?\s*\(?\s*getenv\('[^']+'\)\s*\?:\s*(?:'([^']*)'|(\d+))/", $src, $m)) $cfg[$k] = ($m[1] !== "") ? $m[1] : $m[2];
}
$host = (($cfg["HOST"]??"") === "localhost" || empty($cfg["HOST"])) ? "127.0.0.1" : $cfg["HOST"];
$pdo = new PDO("mysql:host=$host;port=".($cfg["PORT"]??3306).";dbname=".$cfg["NAME"].";charset=utf8mb4", $cfg["USER"], $cfg["PASS"]);

function bersih($s) {
    $s = preg_replace('/<img[^>]*>/i', ' [gambar: lihat versi online] ', $s);
    $s = preg_replace('/<br\s*\/?>/i', "\n", $s);
    $s = preg_replace('/<\/(p|h[1-6]|li|tr)>/i', "\n", $s);
    $s = strip_tags($s);
    $s = html_entity_decode($s, ENT_QUOTES, 'UTF-8');
    $s = str_replace(['\\(','\\)','\\[','\\]','$$','$'], '', $s);
    $s = preg_replace('/\\\\frac\{([^}]*)\}\{([^}]*)\}/', '$1/$2', $s);
    $s = preg_replace('/\\\\sqrt\{([^}]*)\}/', 'akar($1)', $s);
    $simbol = ['\\pi'=>'π','\\sqrt'=>'√','\\times'=>'×','\\div'=>'÷','\\leq'=>'≤','\\geq'=>'≥','\\neq'=>'≠','\\approx'=>'≈','\\infty'=>'∞','\\alpha'=>'α','\\beta'=>'β','\\theta'=>'θ','\\Delta'=>'Δ','\\sum'=>'Σ','\\int'=>'∫','\\pm'=>'±','\\cdot'=>'·','\\rightarrow'=>'→','\\in'=>'∈','\\cup'=>'∪','\\cap'=>'∩','\\emptyset'=>'∅','\\log'=>'log','\\ln'=>'ln','\\sin'=>'sin','\\cos'=>'cos','\\tan'=>'tan','\\lim'=>'lim','\\to'=>'→','\\infty'=>'∞'];
    $s = strtr($s, $simbol);
    $s = preg_replace_callback('/\^\{?([0-9])\}?/', function($m){ $sup=['⁰','¹','²','³','⁴','⁵','⁶','⁷','⁸','⁹']; return $sup[(int)$m[1]]; }, $s);
    $s = preg_replace_callback('/_\{?([0-9])\}?/', function($m){ $sub=['₀','₁','₂','₃','₄','₅','₆','₇','₈','₉']; return $sub[(int)$m[1]]; }, $s);
    $s = preg_replace('/\\\\[a-zA-Z]+/', ' ', $s);
    $s = str_replace(['{','}'], '', $s);
    return trim(preg_replace('/[ \t]+/', ' ', $s));
}
function buat_pdf($judul, $baris, $nama_file) {
    // PDF sederhana satu font Helvetica, teks mengalir antar halaman.
    $halaman = []; $isi = []; $y = 758;
    $tulis = function($teks, $ukuran, $tebal=false) use (&$halaman,&$isi,&$y) {
        $maks = (int)(520 / ($ukuran * 0.52));
        foreach (explode("\n", $teks) as $par) {
            $par = trim($par); if ($par === '') { $y -= $ukuran; continue; }
            foreach (explode("\n", wordwrap($par, max(20,$maks), "\n", true)) as $ln) {
                if ($y < 60) { $halaman[] = $isi; $isi = []; $y = 758; }
                $ln = str_replace(['\\','(',')'], ['\\\\','\\(','\\)'], $ln);
                $ln = iconv('UTF-8','ISO-8859-1//TRANSLIT//IGNORE',$ln);
                $isi[] = "0.07 0.09 0.15 rg BT /" . ($tebal?'F2':'F1') . " $ukuran Tf 45 $y Td ($ln) Tj ET";
                $y -= $ukuran * 1.45;
            }
        }
    };
    $tulis($judul, 16, true); $y -= 6;
    $y -= 4;
    foreach ($baris as $b) {
        if (($b[1] ?? 11) >= 14) {
            if ($y < 110) { $halaman[] = $isi; $isi = []; $y = 758; }
            $y -= 10;
            $isi[] = '0.145 0.388 0.922 rg 45 ' . ($y - 3) . ' 4 16 re f';
            $isi[] = '0.145 0.388 0.922 rg BT /F2 14 Tf 56 ' . $y . ' Td (' . str_replace(['\\','(',')'],['\\\\','\\(','\\)'], iconv('UTF-8','ISO-8859-1//TRANSLIT//IGNORE',$b[0])) . ') Tj ET';
            $y -= 26; continue;
        }
        if (($b[0] ?? '') === '---') { $isi[] = '0.85 0.88 0.92 RG 1 w 45 ' . $y . ' m 550 ' . $y . ' l S'; $y -= 14; continue; }
        $tulis($b[0], $b[1] ?? 11, $b[2] ?? false); if (!empty($b[3])) $y -= 8;
    }
    $y -= 14;
    $tulis('Catatan: PDF ini tanpa kunci dan penyelesaian. Pembahasan lengkap hanya tersedia di website MathDosman.', 10, true);
    $halaman[] = $isi;
    foreach ($halaman as $i => $h) {
        array_unshift($h, '0.145 0.388 0.922 rg 0 792 595 50 re f');
        $h[] = 'BT /F2 13 Tf 1 1 1 rg 45 812 Td (MATHDOSMAN) Tj ET';
        $h[] = 'BT /F1 9 Tf 1 1 1 rg 45 798 Td (Portal Edukasi Matematika - mathdosman.my.id) Tj ET';
        $h[] = '0.145 0.388 0.922 rg 0 0 595 28 re f';
        $h[] = 'BT /F1 9 Tf 1 1 1 rg 45 11 Td (Pembahasan lengkap hanya di mathdosman.my.id) Tj ET';
        $h[] = 'BT /F1 9 Tf 1 1 1 rg 520 11 Td (Hal. ' . ($i+1) . ') Tj ET';
        $halaman[$i] = $h;
    }
    $objek = []; $n = 0;
    $tambah = function($isi_objek) use (&$objek,&$n) { $n++; $objek[$n] = $isi_objek; return $n; };
    $font1 = $tambah('<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>');
    $font2 = $tambah('<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>');
    $hal_ids = [];
    foreach ($halaman as $h) {
        $stream = implode("\n", $h);
        $cid = $tambah("<< /Length " . strlen($stream) . " >>\nstream\n$stream\nendstream");
        $hal_ids[] = [$cid, null];
    }
    $pages_id = $n + count($hal_ids) + 1;
    foreach ($hal_ids as $i => $h) {
        $pid = $tambah("<< /Type /Page /Parent $pages_id 0 R /MediaBox [0 0 595 842] /Contents {$h[0]} 0 R /Resources << /Font << /F1 $font1 0 R /F2 $font2 0 R >> >> >>");
        $hal_ids[$i][1] = $pid;
    }
    $kids = implode(' ', array_map(fn($h) => $h[1] . ' 0 R', $hal_ids));
    $pages = $tambah("<< /Type /Pages /Kids [$kids] /Count " . count($hal_ids) . " >>");
    $catalog = $tambah("<< /Type /Catalog /Pages $pages 0 R >>");
    $pdf = "%PDF-1.4\n"; $offset = [];
    ksort($objek);
    foreach ($objek as $id => $isi_objek) {
        $offset[$id] = strlen($pdf);
        $pdf .= "$id 0 obj\n$isi_objek\nendobj\n";
    }
    $xref = strlen($pdf); $total = $n + 1;
    $pdf .= "xref\n0 $total\n0000000000 65535 f \n";
    for ($i = 1; $i < $total; $i++) $pdf .= sprintf("%010d 00000 n \n", $offset[$i]);
    $pdf .= "trailer\n<< /Size $total /Root $catalog 0 R >>\nstartxref\n$xref\n%%EOF";
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $nama_file . '"');
    header('Content-Length: ' . strlen($pdf));
    echo $pdf;
}

// Sajikan PDF ber-LaTeX dari cache bila tersedia
foreach (['paket','materi'] as $jenis) {
    if (!empty($_GET[$jenis])) {
        $berkas = __DIR__ . '/pdf-cache/' . $jenis . '-' . preg_replace('/[^a-zA-Z0-9\-]/','', $_GET[$jenis]) . '.pdf';
        if (is_file($berkas)) {
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="mathdosman-' . basename($berkas) . '"');
            header('Content-Length: ' . filesize($berkas));
            readfile($berkas); exit;
        }
    }
}
if (!empty($_GET['paket'])) {
    $st = $pdo->prepare("SELECT * FROM packages WHERE code=? AND status='published'");
    $st->execute([$_GET['paket']]); $p = $st->fetch(PDO::FETCH_ASSOC);
    if (!$p) { http_response_code(404); exit('Paket tidak ditemukan'); }
    $st = $pdo->prepare("SELECT q.* FROM questions q JOIN package_questions pq ON pq.question_id=q.id WHERE pq.package_id=? ORDER BY pq.question_number");
    $st->execute([$p['id']]); $soal = $st->fetchAll(PDO::FETCH_ASSOC);
    $baris = [['Nama: ............................   Kelas: ............   Tanggal: ................', 11, false, true]];
    foreach ($soal as $i => $q) {
        $baris[] = [($i+1) . '. ' . bersih($q['pertanyaan']), 11, true];
        for ($o = 1; $o <= 5; $o++) {
            if (trim($q['pilihan_'.$o] ?? '') !== '') $baris[] = ['   ' . chr(64+$o) . '. ' . bersih($q['pilihan_'.$o]), 11];
        }
        $baris[] = ['---', 11];
    }
    buat_pdf($p['name'], $baris, 'mathdosman-' . preg_replace('/[^a-z0-9\-]/i','-', $p['code']) . '.pdf');
} elseif (!empty($_GET['materi'])) {
    $st = $pdo->prepare("SELECT * FROM contents WHERE slug=? AND status='published'");
    $st->execute([$_GET['materi']]); $a = $st->fetch(PDO::FETCH_ASSOC);
    if (!$a) { http_response_code(404); exit('Materi tidak ditemukan'); }
    $baris = [];
    $html = preg_replace('/<h[23][^>]*>(.*?)<\/h[23]>/is', "\n@@H@@$1\n", $a['content_html']);
    foreach (explode("\n", bersih($html)) as $par) {
        $par = trim($par); if ($par === '') continue;
        if (str_starts_with($par, '@@H@@')) $baris[] = [trim(substr($par,5)), 14, true];
        else $baris[] = [$par, 11, false, true];
    }
    buat_pdf($a['title'], $baris, 'mathdosman-' . preg_replace('/[^a-z0-9\-]/i','-', $a['slug']) . '.pdf');
} else {
    http_response_code(400); echo 'Gunakan pdf.php?paket=KODE atau pdf.php?materi=SLUG';
}
