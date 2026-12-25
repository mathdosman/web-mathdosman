<?php
/**
 * rapikan_turunan.php
 * Melengkapi Pertemuan 1-4 Turunan menjadi 15 soal/pertemuan dan Paket 5 UTBK menjadi 20 soal,
 * serta menonaktifkan konten/paket lama (C_ID=1, PKG=2,39,40,41) agar kategori Turunan bersih 5 modul.
 */
require_once __DIR__ . '/../config/db.php';

$p1New = [
    [
        'pertanyaan' => 'Dengan menggunakan definisi limit, nilai turunan pertama dari \(f(x) = 3x^2 - 2x\) adalah . . .',
        'pilihan_1' => '\(3x - 2\)',
        'pilihan_2' => '\(6x - 2\)',
        'pilihan_3' => '\(6x + 2\)',
        'pilihan_4' => '\(6x\)',
        'pilihan_5' => '\(3x^2 - 2\)',
        'jawaban_benar' => 2,
        'penyelesaian' => '<p>Gunakan definisi turunan \(f\'(x) = \lim_{h \to 0} \frac{f(x+h) - f(x)}{h}\):</p>\[ \begin{aligned} f\'(x) &= \lim_{h \to 0} \frac{3(x+h)^2 - 2(x+h) - (3x^2 - 2x)}{h} \\\\ &= \lim_{h \to 0} \frac{6xh + 3h^2 - 2h}{h} \\\\ &= \lim_{h \to 0} (6x + 3h - 2) \\\\ &= 6x - 2 \end{aligned} \]',
    ],
    [
        'pertanyaan' => 'Nilai dari \(\lim_{h \to 0} \dfrac{(x + h)^2 + 4(x + h) - (x^2 + 4x)}{h}\) adalah . . .',
        'pilihan_1' => '\(2x\)',
        'pilihan_2' => '\(2x + 4\)',
        'pilihan_3' => '\(x + 4\)',
        'pilihan_4' => '\(2x - 4\)',
        'pilihan_5' => '\(4\)',
        'jawaban_benar' => 2,
        'penyelesaian' => '<p>Bentuk limit tersebut merupakan definisi turunan pertama dari \(f(x) = x^2 + 4x\):</p>\[ \begin{aligned} f\'(x) &= 2x + 4 \end{aligned} \]',
    ],
    [
        'pertanyaan' => 'Laju perubahan rata-rata fungsi \(f(x) = x^2 + 2x\) pada interval \(x = 1\) hingga \(x = 4\) adalah . . .',
        'pilihan_1' => '\(5\)',
        'pilihan_2' => '\(6\)',
        'pilihan_3' => '\(7\)',
        'pilihan_4' => '\(8\)',
        'pilihan_5' => '\(9\)',
        'jawaban_benar' => 3,
        'penyelesaian' => '<p>Hitung \(\frac{f(4) - f(1)}{4 - 1}\):</p>\[ \begin{aligned} \frac{(16 + 8) - (1 + 2)}{3} &= \frac{24 - 3}{3} \\\\ &= \frac{21}{3} = 7 \end{aligned} \]',
    ],
    [
        'pertanyaan' => 'Diketahui fungsi \(f\) terdiferensialkan dengan \(f\'(3) = 5\). Nilai dari \(\lim_{h \to 0} \dfrac{f(3 + 2h) - f(3)}{h}\) adalah . . .',
        'pilihan_1' => '\(\dfrac{5}{2}\)',
        'pilihan_2' => '\(5\)',
        'pilihan_3' => '\(10\)',
        'pilihan_4' => '\(15\)',
        'pilihan_5' => '\(20\)',
        'jawaban_benar' => 3,
        'penyelesaian' => '<p>Kalikan pembilang dan penyebut dengan \(2\):</p>\[ \begin{aligned} \lim_{h \to 0} \frac{f(3 + 2h) - f(3)}{2h} \cdot 2 &= 2 \cdot f\'(3) \\\\ &= 2 \cdot 5 = 10 \end{aligned} \]',
    ],
];

$pdo->beginTransaction();
try {
    $chk = $pdo->prepare("SELECT id FROM questions WHERE pertanyaan = ? LIMIT 1");
    $insQ = $pdo->prepare("
        INSERT INTO questions (subject_id, pertanyaan, tipe_soal, pilihan_1, pilihan_2, pilihan_3, pilihan_4, pilihan_5, jawaban_benar, penyelesaian, status_soal, materi, submateri, created_at)
        VALUES (1, ?, 'pg', ?, ?, ?, ?, ?, ?, ?, 'published', 'Kalkulus', 'Turunan', NOW())
    ");

    $p1Extra = [];
    foreach ($p1New as $it) {
        $chk->execute([$it['pertanyaan']]);
        $id = $chk->fetchColumn();
        if (!$id) {
            $insQ->execute([
                $it['pertanyaan'], $it['pilihan_1'], $it['pilihan_2'], $it['pilihan_3'],
                $it['pilihan_4'], $it['pilihan_5'], $it['jawaban_benar'], $it['penyelesaian']
            ]);
            $id = $pdo->lastInsertId();
        }
        $p1Extra[] = (int)$id;
    }

    $addMap = [
        108 => array_merge([694, 708, 709], $p1Extra),
        109 => [688, 689, 690, 710, 711, 712, 713],
        110 => [691, 692, 693, 695, 697, 700, 703],
        111 => [677, 682, 684, 714, 721, 724, 726],
        112 => [696, 698, 701, 704, 707, 720, 722, 725],
    ];

    $insPQ = $pdo->prepare("INSERT INTO package_questions (package_id, question_id, question_number) VALUES (?, ?, ?)");
    foreach ($addMap as $pkgId => $extraIds) {
        $existing = $pdo->query("SELECT question_id FROM package_questions WHERE package_id = $pkgId ORDER BY question_number ASC")->fetchAll(PDO::FETCH_COLUMN);
        $existing = array_map('intval', $existing);
        $merged = array_values(array_unique(array_merge($existing, $extraIds)));
        $pdo->exec("DELETE FROM package_questions WHERE package_id = $pkgId");
        $n = 1;
        foreach ($merged as $qid) {
            $insPQ->execute([$pkgId, $qid, $n++]);
        }
        echo "Turunan PKG=$pkgId -> " . count($merged) . " soal\n";
    }

    // Nonaktifkan konten & paket lama yang duplikat/yatim
    $pdo->exec("UPDATE contents SET status = 'draft', `order` = 99 WHERE id = 1");
    $pdo->exec("UPDATE packages SET status = 'draft', `order` = 99 WHERE id IN (2, 39, 40, 41)");
    $pdo->commit();
    echo "TURUNAN_RAPI_DONE\n";
} catch (Throwable $e) {
    $pdo->rollBack();
    fwrite(STDERR, "ERROR: " . $e->getMessage() . "\n");
    exit(1);
}
