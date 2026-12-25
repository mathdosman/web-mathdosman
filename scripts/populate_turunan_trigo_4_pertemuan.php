<?php
/**
 * populate_turunan_trigo_4_pertemuan.php
 * Mengisi Bab Turunan Trigonometri (category_id = 42) menjadi 4 Pertemuan terstruktur.
 */
require_once __DIR__ . '/../config/db.php';

$meetings = [];
for ($i = 1; $i <= 4; $i++) {
    require __DIR__ . "/turunan_trigo_data/pertemuan_{$i}.php";
}

$pdo->beginTransaction();
try {
    $checkStmt = $pdo->prepare("SELECT id FROM questions WHERE pertanyaan = ? LIMIT 1");
    $insQStmt = $pdo->prepare("
        INSERT INTO questions
            (subject_id, pertanyaan, tipe_soal, pilihan_1, pilihan_2, pilihan_3, pilihan_4, pilihan_5, jawaban_benar, penyelesaian, status_soal, materi, submateri, created_at)
        VALUES
            (1, ?, 'pg', ?, ?, ?, ?, ?, ?, ?, 'published', 'Kalkulus', ?, NOW())
    ");
    $updQStmt = $pdo->prepare("UPDATE questions SET pilihan_1=?, pilihan_2=?, pilihan_3=?, pilihan_4=?, pilihan_5=?, jawaban_benar=?, penyelesaian=? WHERE id=?");

    $updContent = $pdo->prepare("
        UPDATE contents
        SET type = 'materi', title = ?, slug = ?, materi = 'Kalkulus', submateri = ?, category_id = 42,
            `order` = ?, reading_time = ?, excerpt = ?, content_html = ?, status = 'published', updated_at = NOW()
        WHERE id = ?
    ");
    $insContent = $pdo->prepare("
        INSERT INTO contents
            (type, title, slug, materi, submateri, category_id, `order`, reading_time, excerpt, content_html, status, published_at, created_at, updated_at)
        VALUES
            ('materi', ?, ?, 'Kalkulus', ?, 42, ?, ?, ?, ?, 'published', NOW(), NOW(), NOW())
    ");
    $updPkg = $pdo->prepare("
        UPDATE packages
        SET code = ?, name = ?, materi = 'Kalkulus', submateri = ?, category_id = 42, `order` = ?,
            intro_content_id = ?, description = ?, show_answers_public = 1, status = 'published', is_exam = 0
        WHERE id = ?
    ");
    $insPkg = $pdo->prepare("
        INSERT INTO packages
            (code, name, subject_id, materi, submateri, category_id, `order`, intro_content_id, description, show_answers_public, status, published_at, created_at, is_exam)
        VALUES
            (?, ?, 1, 'Kalkulus', ?, 42, ?, ?, ?, 1, 'published', NOW(), NOW(), 0)
    ");

    $delPQ = $pdo->prepare("DELETE FROM package_questions WHERE package_id = ?");
    $insPQ = $pdo->prepare("INSERT INTO package_questions (package_id, question_id, question_number) VALUES (?, ?, ?)");

    foreach ($meetings as $num => $m) {
        $qIds = [];
        $subLabel = ($num === 4) ? 'Bedah Soal UTBK Turunan Trigonometri' : "Turunan Trigonometri Pertemuan {$num}";
        foreach ($m['new_questions'] as $nq) {
            $checkStmt->execute([$nq['pertanyaan']]);
            $foundId = $checkStmt->fetchColumn();
            if ($foundId) {
                $updQStmt->execute([
                    $nq['pilihan_1'], $nq['pilihan_2'], $nq['pilihan_3'], $nq['pilihan_4'], $nq['pilihan_5'],
                    (int)$nq['jawaban_benar'], $nq['penyelesaian'], (int)$foundId
                ]);
                $qIds[] = (int)$foundId;
            } else {
                $insQStmt->execute([
                    $nq['pertanyaan'], $nq['pilihan_1'], $nq['pilihan_2'], $nq['pilihan_3'],
                    $nq['pilihan_4'], $nq['pilihan_5'], (int)$nq['jawaban_benar'], $nq['penyelesaian'], $subLabel
                ]);
                $qIds[] = (int)$pdo->lastInsertId();
            }
        }

        $submateri = "Pertemuan {$num}";
        $chkSlug = $pdo->prepare("SELECT id FROM contents WHERE slug = ? LIMIT 1");
        $chkSlug->execute([$m['slug']]);
        $cid = (int)$chkSlug->fetchColumn();
        if ($cid > 0) {
            $updContent->execute([$m['title'], $m['slug'], $submateri, $num, $m['reading_time'], $m['excerpt'], $m['content_html'], $cid]);
        } else {
            $insContent->execute([$m['title'], $m['slug'], $submateri, $num, $m['reading_time'], $m['excerpt'], $m['content_html']]);
            $cid = (int)$pdo->lastInsertId();
        }

        $chkCode = $pdo->prepare("SELECT id FROM packages WHERE code = ? LIMIT 1");
        $chkCode->execute([$m['code']]);
        $pid = (int)$chkCode->fetchColumn();
        if ($pid > 0) {
            $updPkg->execute([$m['code'], $m['name'], $submateri, $num, $cid, $m['excerpt'], $pid]);
        } else {
            $insPkg->execute([$m['code'], $m['name'], $submateri, $num, $cid, $m['excerpt']]);
            $pid = (int)$pdo->lastInsertId();
        }

        $delPQ->execute([$pid]);
        $qNum = 1;
        foreach ($qIds as $qid) {
            $insPQ->execute([$pid, $qid, $qNum++]);
        }

        echo "OK Turunan Trigo Pertemuan {$num}: content_id={$cid} | pkg_id={$pid} | soal=" . count($qIds) . " | {$m['title']}\n";
    }

    $pdo->commit();
    echo "\nTURUNAN_TRIGO_4_PERTEMUAN_DONE\n";
} catch (Throwable $e) {
    $pdo->rollBack();
    fwrite(STDERR, "ERROR: " . $e->getMessage() . "\n");
    exit(1);
}
