<?php
/**
 * populate_eksponen_6_pertemuan.php (diperluas menjadi 7 Pertemuan)
 * Menata ulang Bab Eksponen (category_id = 2) menjadi 7 Pertemuan terstruktur:
 * Pertemuan 1-6 (masing-masing 15 soal) + Pertemuan 7 (20 soal UTBK/SBMPTN/SNBT).
 */
require_once __DIR__ . '/../config/db.php';

$meetings = [];
for ($i = 1; $i <= 7; $i++) {
    require __DIR__ . "/eksponen_data/pertemuan_{$i}.php";
}

$pkgIds = [1 => 9, 2 => 10, 3 => 11, 4 => 12, 5 => 13, 6 => 14, 7 => 15];
$existingContentIds = [1 => 12, 2 => 13, 3 => 14];

$pdo->beginTransaction();
try {
    $checkStmt = $pdo->prepare("SELECT id FROM questions WHERE pertanyaan = ? LIMIT 1");
    $insQStmt = $pdo->prepare("
        INSERT INTO questions
            (subject_id, pertanyaan, tipe_soal, pilihan_1, pilihan_2, pilihan_3, pilihan_4, pilihan_5, jawaban_benar, penyelesaian, status_soal, materi, submateri, created_at)
        VALUES
            (1, ?, 'pg', ?, ?, ?, ?, ?, ?, ?, 'published', 'Eksponen', ?, NOW())
    ");

    $updQSolStmt = $pdo->prepare("UPDATE questions SET penyelesaian = ? WHERE id = ?");

    foreach ($meetings as $num => &$mRef) {
        if (!empty($mRef['new_questions'])) {
            $newQIds = [];
            $subLabel = ($num === 7) ? 'Bedah Soal UTBK Eksponen' : 'Aplikasi & Fungsi Eksponen';
            foreach ($mRef['new_questions'] as $nq) {
                $checkStmt->execute([$nq['pertanyaan']]);
                $foundId = $checkStmt->fetchColumn();
                if ($foundId) {
                    $updQSolStmt->execute([$nq['penyelesaian'], (int)$foundId]);
                    $newQIds[] = (int)$foundId;
                } else {
                    $insQStmt->execute([
                        $nq['pertanyaan'],
                        $nq['pilihan_1'],
                        $nq['pilihan_2'],
                        $nq['pilihan_3'],
                        $nq['pilihan_4'],
                        $nq['pilihan_5'],
                        (int)$nq['jawaban_benar'],
                        $nq['penyelesaian'],
                        $subLabel,
                    ]);
                    $newQIds[] = (int)$pdo->lastInsertId();
                }
            }
            $mRef['question_ids'] = array_merge($mRef['question_ids'] ?? [], $newQIds);
        }
    }
    unset($mRef);

    $updContent = $pdo->prepare("
        UPDATE contents
        SET type = 'materi',
            title = ?,
            slug = ?,
            materi = 'Eksponen',
            submateri = ?,
            category_id = 2,
            `order` = ?,
            reading_time = ?,
            excerpt = ?,
            content_html = ?,
            status = 'published',
            updated_at = NOW()
        WHERE id = ?
    ");

    $insContent = $pdo->prepare("
        INSERT INTO contents
            (type, title, slug, materi, submateri, category_id, `order`, reading_time, excerpt, content_html, status, published_at, created_at, updated_at)
        VALUES
            ('materi', ?, ?, 'Eksponen', ?, 2, ?, ?, ?, ?, 'published', NOW(), NOW(), NOW())
    ");

    $updPkg = $pdo->prepare("
        UPDATE packages
        SET code = ?,
            name = ?,
            materi = 'Eksponen',
            submateri = ?,
            category_id = 2,
            `order` = ?,
            intro_content_id = ?,
            description = ?,
            show_answers_public = 1,
            status = 'published',
            is_exam = 0
        WHERE id = ?
    ");

    $delPQ = $pdo->prepare("DELETE FROM package_questions WHERE package_id = ?");
    $insPQ = $pdo->prepare("INSERT INTO package_questions (package_id, question_id, question_number) VALUES (?, ?, ?)");

    foreach ($meetings as $num => $m) {
        $submateri = "Pertemuan {$num}";
        if (isset($existingContentIds[$num])) {
            $cid = $existingContentIds[$num];
            $updContent->execute([
                $m['title'],
                $m['slug'],
                $submateri,
                $num,
                $m['reading_time'],
                $m['excerpt'],
                $m['content_html'],
                $cid,
            ]);
        } else {
            $chkSlug = $pdo->prepare("SELECT id FROM contents WHERE slug = ? LIMIT 1");
            $chkSlug->execute([$m['slug']]);
            $cid = (int)$chkSlug->fetchColumn();
            if ($cid > 0) {
                $updContent->execute([
                    $m['title'],
                    $m['slug'],
                    $submateri,
                    $num,
                    $m['reading_time'],
                    $m['excerpt'],
                    $m['content_html'],
                    $cid,
                ]);
            } else {
                $insContent->execute([
                    $m['title'],
                    $m['slug'],
                    $submateri,
                    $num,
                    $m['reading_time'],
                    $m['excerpt'],
                    $m['content_html'],
                ]);
                $cid = (int)$pdo->lastInsertId();
            }
        }

        $pid = $pkgIds[$num];
        $updPkg->execute([
            $m['code'],
            $m['name'],
            $submateri,
            $num,
            $cid,
            $m['excerpt'],
            $pid,
        ]);

        $delPQ->execute([$pid]);
        $qNum = 1;
        foreach ($m['question_ids'] as $qid) {
            $insPQ->execute([$pid, (int)$qid, $qNum]);
            $qNum++;
        }

        echo "OK Pertemuan {$num}: content_id={$cid} | pkg_id={$pid} | soal=" . count($m['question_ids']) . " | {$m['title']}\n";
    }

    $pdo->commit();
    echo "\nEKSPONEN_7_PERTEMUAN_DONE\n";
} catch (Throwable $e) {
    $pdo->rollBack();
    fwrite(STDERR, "ERROR: " . $e->getMessage() . "\n");
    exit(1);
}
