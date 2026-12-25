<?php
/**
 * populate_integral_7_pertemuan.php
 * Membangun Bab Integral (category_id = 21) menjadi 7 Pertemuan terstruktur
 * tanpa membuang soal lama dan tanpa draft sisa.
 */
require_once __DIR__ . '/../config/db.php';

$meetings = [];
for ($i = 1; $i <= 7; $i++) {
    require __DIR__ . "/integral_data/pertemuan_{$i}.php";
}

$existingPkgIds = [1 => 16, 2 => 17, 3 => 18];

$pdo->beginTransaction();
try {
    // Perbaiki LaTeX Q=275 yang kehilangan backslash
    $pdo->exec("UPDATE questions SET pertanyaan = 'Jika \\\\(\\\\displaystyle \\\\int f(x)\\,dx = 6x^2 + C\\\\), hasil dari \\\\(\\\\displaystyle \\\\int f(2x+3)\\,dx\\\\) adalah . . .' WHERE id = 275");

    $checkStmt = $pdo->prepare("SELECT id FROM questions WHERE pertanyaan = ? LIMIT 1");
    $insQStmt = $pdo->prepare("
        INSERT INTO questions
            (subject_id, pertanyaan, tipe_soal, pilihan_1, pilihan_2, pilihan_3, pilihan_4, pilihan_5, jawaban_benar, penyelesaian, status_soal, materi, submateri, created_at)
        VALUES
            (1, ?, 'pg', ?, ?, ?, ?, ?, ?, ?, 'published', 'Kalkulus', ?, NOW())
    ");
    $updQStmt = $pdo->prepare("UPDATE questions SET pilihan_1=?, pilihan_2=?, pilihan_3=?, pilihan_4=?, pilihan_5=?, jawaban_benar=?, penyelesaian=? WHERE id=?");

    foreach ($meetings as $num => &$mRef) {
        if (!empty($mRef['new_questions'])) {
            $newQIds = [];
            $subLabel = ($num === 7) ? 'Bedah Soal UTBK Integral' : "Integral Pertemuan {$num}";
            foreach ($mRef['new_questions'] as $nq) {
                $checkStmt->execute([$nq['pertanyaan']]);
                $foundId = $checkStmt->fetchColumn();
                if ($foundId) {
                    $updQStmt->execute([
                        $nq['pilihan_1'], $nq['pilihan_2'], $nq['pilihan_3'], $nq['pilihan_4'], $nq['pilihan_5'],
                        (int)$nq['jawaban_benar'], $nq['penyelesaian'], (int)$foundId
                    ]);
                    $newQIds[] = (int)$foundId;
                } else {
                    $insQStmt->execute([
                        $nq['pertanyaan'], $nq['pilihan_1'], $nq['pilihan_2'], $nq['pilihan_3'],
                        $nq['pilihan_4'], $nq['pilihan_5'], (int)$nq['jawaban_benar'], $nq['penyelesaian'], $subLabel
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
        SET type = 'materi', title = ?, slug = ?, materi = 'Kalkulus', submateri = ?, category_id = 21,
            `order` = ?, reading_time = ?, excerpt = ?, content_html = ?, status = 'published', updated_at = NOW()
        WHERE id = ?
    ");
    $insContent = $pdo->prepare("
        INSERT INTO contents
            (type, title, slug, materi, submateri, category_id, `order`, reading_time, excerpt, content_html, status, published_at, created_at, updated_at)
        VALUES
            ('materi', ?, ?, 'Kalkulus', ?, 21, ?, ?, ?, ?, 'published', NOW(), NOW(), NOW())
    ");
    $updPkg = $pdo->prepare("
        UPDATE packages
        SET code = ?, name = ?, materi = 'Kalkulus', submateri = ?, category_id = 21, `order` = ?,
            intro_content_id = ?, description = ?, show_answers_public = 1, status = 'published', is_exam = 0
        WHERE id = ?
    ");
    $insPkg = $pdo->prepare("
        INSERT INTO packages
            (code, name, subject_id, materi, submateri, category_id, `order`, intro_content_id, description, show_answers_public, status, published_at, created_at, is_exam)
        VALUES
            (?, ?, 1, 'Kalkulus', ?, 21, ?, ?, ?, 1, 'published', NOW(), NOW(), 0)
    ");

    $delPQ = $pdo->prepare("DELETE FROM package_questions WHERE package_id = ?");
    $insPQ = $pdo->prepare("INSERT INTO package_questions (package_id, question_id, question_number) VALUES (?, ?, ?)");

    foreach ($meetings as $num => $m) {
        $submateri = "Integral Pertemuan {$num}";
        $chkSlug = $pdo->prepare("SELECT id FROM contents WHERE slug = ? LIMIT 1");
        $chkSlug->execute([$m['slug']]);
        $cid = (int)$chkSlug->fetchColumn();
        if ($cid > 0) {
            $updContent->execute([$m['title'], $m['slug'], $submateri, $num, $m['reading_time'], $m['excerpt'], $m['content_html'], $cid]);
        } else {
            $insContent->execute([$m['title'], $m['slug'], $submateri, $num, $m['reading_time'], $m['excerpt'], $m['content_html']]);
            $cid = (int)$pdo->lastInsertId();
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
            $insPQ->execute([$pid, (int)$qid, $qNum++]);
        }

        echo "OK Integral Pertemuan {$num}: content_id={$cid} | pkg_id={$pid} | soal=" . count($m['question_ids']) . " | {$m['title']}\n";
    }

    $pdo->commit();
    echo "\nINTEGRAL_7_PERTEMUAN_DONE\n";
} catch (Throwable $e) {
    $pdo->rollBack();
    fwrite(STDERR, "ERROR: " . $e->getMessage() . "\n");
    exit(1);
}
