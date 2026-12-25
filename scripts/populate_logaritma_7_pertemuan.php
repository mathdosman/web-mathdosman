<?php
/**
 * populate_logaritma_7_pertemuan.php
 * Menata ulang Bab Logaritma (category_id = 3) menjadi 7 Pertemuan terstruktur:
 * Pertemuan 1-6 (masing-masing 15 soal) + Pertemuan 7 (20 soal UTBK/SBMPTN/SNBT).
 */
require_once __DIR__ . '/../config/db.php';

$meetings = [];
for ($i = 1; $i <= 7; $i++) {
    require __DIR__ . "/logaritma_data/pertemuan_{$i}.php";
}

$existingContentIds = [1 => 25, 2 => 26, 3 => 29];
$existingPkgIds = [1 => 22, 2 => 23];

$pdo->beginTransaction();
try {
    $checkStmt = $pdo->prepare("SELECT id FROM questions WHERE pertanyaan = ? LIMIT 1");
    $insQStmt = $pdo->prepare("
        INSERT INTO questions
            (subject_id, pertanyaan, tipe_soal, pilihan_1, pilihan_2, pilihan_3, pilihan_4, pilihan_5, jawaban_benar, penyelesaian, status_soal, materi, submateri, created_at)
        VALUES
            (1, ?, 'pg', ?, ?, ?, ?, ?, ?, ?, 'published', 'Logaritma', ?, NOW())
    ");
    $updQSolStmt = $pdo->prepare("UPDATE questions SET jawaban_benar = ?, penyelesaian = ? WHERE id = ?");

    foreach ($meetings as $num => &$mRef) {
        if (!empty($mRef['new_questions'])) {
            $newQIds = [];
            $subLabel = ($num === 7) ? 'Bedah Soal UTBK Logaritma' : "Pertemuan {$num}";
            foreach ($mRef['new_questions'] as $nq) {
                $checkStmt->execute([$nq['pertanyaan']]);
                $foundId = $checkStmt->fetchColumn();
                if ($foundId) {
                    $updQSolStmt->execute([(int)$nq['jawaban_benar'], $nq['penyelesaian'], (int)$foundId]);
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
            materi = 'Logaritma',
            submateri = ?,
            category_id = 3,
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
            ('materi', ?, ?, 'Logaritma', ?, 3, ?, ?, ?, ?, 'published', NOW(), NOW(), NOW())
    ");

    $updPkg = $pdo->prepare("
        UPDATE packages
        SET code = ?,
            name = ?,
            materi = 'Logaritma',
            submateri = ?,
            category_id = 3,
            `order` = ?,
            intro_content_id = ?,
            description = ?,
            show_answers_public = 1,
            status = 'published',
            is_exam = 0
        WHERE id = ?
    ");

    $insPkg = $pdo->prepare("
        INSERT INTO packages
            (code, name, subject_id, materi, submateri, category_id, `order`, intro_content_id, description, show_answers_public, status, published_at, created_at, is_exam)
        VALUES
            (?, ?, 1, 'Logaritma', ?, 3, ?, ?, ?, 1, 'published', NOW(), NOW(), 0)
    ");

    $delPQ = $pdo->prepare("DELETE FROM package_questions WHERE package_id = ?");
    $insPQ = $pdo->prepare("INSERT INTO package_questions (package_id, question_id, question_number) VALUES (?, ?, ?)");

    foreach ($meetings as $num => $m) {
        $submateri = "Pertemuan {$num}";
        if (isset($existingContentIds[$num])) {
            $cid = $existingContentIds[$num];
            $updContent->execute([
                $m['title'], $m['slug'], $submateri, $num, $m['reading_time'], $m['excerpt'], $m['content_html'], $cid
            ]);
        } else {
            $chkSlug = $pdo->prepare("SELECT id FROM contents WHERE slug = ? LIMIT 1");
            $chkSlug->execute([$m['slug']]);
            $cid = (int)$chkSlug->fetchColumn();
            if ($cid > 0) {
                $updContent->execute([
                    $m['title'], $m['slug'], $submateri, $num, $m['reading_time'], $m['excerpt'], $m['content_html'], $cid
                ]);
            } else {
                $insContent->execute([
                    $m['title'], $m['slug'], $submateri, $num, $m['reading_time'], $m['excerpt'], $m['content_html']
                ]);
                $cid = (int)$pdo->lastInsertId();
            }
        }

        if (isset($existingPkgIds[$num])) {
            $pid = $existingPkgIds[$num];
            $updPkg->execute([$m['code'], $m['name'], $submateri, $num, $cid, $m['excerpt'], $pid]);
        } else {
            $chkCode = $pdo->prepare("SELECT id FROM packages WHERE code = ? LIMIT 1");
            $chkCode->execute([$m['code']]);
            $pid = (int)$chkCode->fetchColumn();
            if ($pid > 0) {
                $updPkg->execute([$m['code'], $m['name'], $submateri, $num, $cid, $m['excerpt'], $pid]);
            } else {
                $insPkg->execute([$m['code'], $m['name'], $submateri, $num, $cid, $m['excerpt']]);
                $pid = (int)$pdo->lastInsertId();
            }
        }

        $delPQ->execute([$pid]);
        $qNum = 1;
        foreach ($m['question_ids'] as $qid) {
            $insPQ->execute([$pid, (int)$qid, $qNum]);
            $qNum++;
        }

        echo "OK Pertemuan {$num}: content_id={$cid} | pkg_id={$pid} | soal=" . count($m['question_ids']) . " | {$m['title']}\n";
    }

    $pdo->commit();
    echo "\nLOGARITMA_7_PERTEMUAN_DONE\n";
} catch (Throwable $e) {
    $pdo->rollBack();
    fwrite(STDERR, "ERROR: " . $e->getMessage() . "\n");
    exit(1);
}
