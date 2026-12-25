<?php
/**
 * rapikan_limit.php
 * Melengkapi Pertemuan 1-6 Limit menjadi 15 soal/pertemuan dan Paket 7 UTBK menjadi 20 soal,
 * serta menonaktifkan paket lama PKG 20 & 21 agar kategori Limit bersih 7 modul.
 */
require_once __DIR__ . '/../config/db.php';

$p4New = [
    [
        'pertanyaan' => 'Nilai dari \(\lim_{x \to \infty} \dfrac{4x^3 - 2x + 7}{8x^3 + 5x^2 - 1}\) adalah . . .',
        'pilihan_1' => '\(0\)',
        'pilihan_2' => '\(\dfrac{1}{2}\)',
        'pilihan_3' => '\(2\)',
        'pilihan_4' => '\(4\)',
        'pilihan_5' => '\(\infty\)',
        'jawaban_benar' => 2,
        'penyelesaian' => '<p>Derajat pembilang dan penyebut sama (\(x^3\)), bagi koefisien pangkat tertinggi:</p>\[ \begin{aligned} \lim_{x \to \infty} \frac{4x^3 - 2x + 7}{8x^3 + 5x^2 - 1} &= \frac{4}{8} \\\\ &= \frac{1}{2} \end{aligned} \]',
    ],
    [
        'pertanyaan' => 'Nilai dari \(\lim_{x \to \infty} \dfrac{3x^2 + 7x - 2}{x^3 - 4x + 5}\) adalah . . .',
        'pilihan_1' => '\(0\)',
        'pilihan_2' => '\(1\)',
        'pilihan_3' => '\(3\)',
        'pilihan_4' => '\(-3\)',
        'pilihan_5' => '\(\infty\)',
        'jawaban_benar' => 1,
        'penyelesaian' => '<p>Derajat pembilang (\(2\)) lebih kecil dari derajat penyebut (\(3\)), maka nilai limitnya adalah \(0\).</p>',
    ],
    [
        'pertanyaan' => 'Nilai dari \(\lim_{x \to \infty} \dfrac{(2x - 3)(3x + 1)}{2x^2 - 5x + 4}\) adalah . . .',
        'pilihan_1' => '\(1\)',
        'pilihan_2' => '\(2\)',
        'pilihan_3' => '\(3\)',
        'pilihan_4' => '\(4\)',
        'pilihan_5' => '\(6\)',
        'jawaban_benar' => 3,
        'penyelesaian' => '<p>Perhatikan suku pangkat tertinggi di pembilang \((2x)(3x) = 6x^2\) dan penyebut \(2x^2\):</p>\[ \begin{aligned} L &= \frac{6}{2} = 3 \end{aligned} \]',
    ],
    [
        'pertanyaan' => 'Nilai dari \(\lim_{x \to \infty} \dfrac{\sqrt{16x^2 + 5x - 3}}{2x + 7}\) adalah . . .',
        'pilihan_1' => '\(1\)',
        'pilihan_2' => '\(2\)',
        'pilihan_3' => '\(4\)',
        'pilihan_4' => '\(8\)',
        'pilihan_5' => '\(\dfrac{1}{2}\)',
        'jawaban_benar' => 2,
        'penyelesaian' => '<p>Bagi pembilang dan penyebut dengan \(x = \sqrt{x^2}\):</p>\[ \begin{aligned} \lim_{x \to \infty} \frac{\sqrt{16x^2 + 5x - 3}}{2x + 7} &= \frac{\sqrt{16}}{2} \\\\ &= \frac{4}{2} = 2 \end{aligned} \]',
    ],
    [
        'pertanyaan' => 'Nilai dari \(\lim_{x \to \infty} \dfrac{4x - 1}{\sqrt{9x^2 + 2x} + \sqrt{x^2 - 5}}\) adalah . . .',
        'pilihan_1' => '\(\dfrac{1}{2}\)',
        'pilihan_2' => '\(1\)',
        'pilihan_3' => '\(\dfrac{4}{3}\)',
        'pilihan_4' => '\(2\)',
        'pilihan_5' => '\(4\)',
        'jawaban_benar' => 2,
        'penyelesaian' => '<p>Ambil koefisien pangkat tertinggi \(x\):</p>\[ \begin{aligned} L &= \frac{4}{\sqrt{9} + \sqrt{1}} \\\\ &= \frac{4}{3 + 1} = 1 \end{aligned} \]',
    ],
    [
        'pertanyaan' => 'Jika \(\lim_{x \to \infty} \dfrac{(2a - 1)x^2 + 5x - 2}{3x^2 + 4x + 1} = 3\), maka nilai \(a\) adalah . . .',
        'pilihan_1' => '\(3\)',
        'pilihan_2' => '\(4\)',
        'pilihan_3' => '\(5\)',
        'pilihan_4' => '\(6\)',
        'pilihan_5' => '\(9\)',
        'jawaban_benar' => 3,
        'penyelesaian' => '<p>Bandingkan koefisien \(x^2\):</p>\[ \begin{aligned} \frac{2a - 1}{3} &= 3 \\\\ 2a - 1 &= 9 \\\\ 2a &= 10 \\\\ a &= 5 \end{aligned} \]',
    ],
    [
        'pertanyaan' => 'Nilai dari \(\lim_{x \to \infty} \dfrac{(x + 2)^4}{(2x - 1)^2 (x^2 + 3)}\) adalah . . .',
        'pilihan_1' => '\(\dfrac{1}{8}\)',
        'pilihan_2' => '\(\dfrac{1}{4}\)',
        'pilihan_3' => '\(\dfrac{1}{2}\)',
        'pilihan_4' => '\(1\)',
        'pilihan_5' => '\(4\)',
        'jawaban_benar' => 2,
        'penyelesaian' => '<p>Suku pangkat tertinggi pembilang adalah \(x^4\), sedangkan penyebut \((2x)^2 \cdot x^2 = 4x^4\):</p>\[ \begin{aligned} L &= \frac{1}{4} \end{aligned} \]',
    ],
];

$p5New = [
    [
        'pertanyaan' => 'Nilai dari \(\lim_{x \to \infty} \left(\sqrt{x^2 + 8x - 3} - \sqrt{x^2 + 2x + 5}\right)\) adalah . . .',
        'pilihan_1' => '\(2\)',
        'pilihan_2' => '\(3\)',
        'pilihan_3' => '\(4\)',
        'pilihan_4' => '\(6\)',
        'pilihan_5' => '\(8\)',
        'jawaban_benar' => 2,
        'penyelesaian' => '<p>Karena \(a = p = 1\), gunakan \(\frac{b - q}{2\sqrt{a}}\):</p>\[ \begin{aligned} L &= \frac{8 - 2}{2\sqrt{1}} \\\\ &= \frac{6}{2} = 3 \end{aligned} \]',
    ],
    [
        'pertanyaan' => 'Nilai dari \(\lim_{x \to \infty} \left(\sqrt{4x^2 - 6x + 1} - \sqrt{4x^2 + 10x - 3}\right)\) adalah . . .',
        'pilihan_1' => '\(-4\)',
        'pilihan_2' => '\(-2\)',
        'pilihan_3' => '\(2\)',
        'pilihan_4' => '\(4\)',
        'pilihan_5' => '\(8\)',
        'jawaban_benar' => 1,
        'penyelesaian' => '<p>Karena \(a = p = 4\):</p>\[ \begin{aligned} L &= \frac{-6 - 10}{2\sqrt{4}} \\\\ &= \frac{-16}{4} = -4 \end{aligned} \]',
    ],
    [
        'pertanyaan' => 'Nilai dari \(\lim_{x \to \infty} \left(\sqrt{9x^2 + 6x - 2} - (3x - 4)\right)\) adalah . . .',
        'pilihan_1' => '\(-3\)',
        'pilihan_2' => '\(1\)',
        'pilihan_3' => '\(3\)',
        'pilihan_4' => '\(5\)',
        'pilihan_5' => '\(7\)',
        'jawaban_benar' => 4,
        'penyelesaian' => '<p>Ubah \((3x - 4) = \sqrt{(3x - 4)^2} = \sqrt{9x^2 - 24x + 16}\):</p>\[ \begin{aligned} L &= \frac{6 - (-24)}{2\sqrt{9}} \\\\ &= \frac{30}{6} = 5 \end{aligned} \]',
    ],
    [
        'pertanyaan' => 'Nilai dari \(\lim_{x \to \infty} \left(\sqrt{16x^2 + 8x + 1} - 4x + 2\right)\) adalah . . .',
        'pilihan_1' => '\(1\)',
        'pilihan_2' => '\(2\)',
        'pilihan_3' => '\(3\)',
        'pilihan_4' => '\(4\)',
        'pilihan_5' => '\(5\)',
        'jawaban_benar' => 3,
        'penyelesaian' => '<p>Tulis sebagai \(\sqrt{16x^2 + 8x + 1} - 4x + 2\):</p>\[ \begin{aligned} L &= \frac{8 - 0}{2\sqrt{16}} + 2 \\\\ &= \frac{8}{8} + 2 \\\\ &= 3 \end{aligned} \]',
    ],
    [
        'pertanyaan' => 'Nilai dari \(\lim_{x \to \infty} \left(2x + 3 - \sqrt{4x^2 - 8x + 5}\right)\) adalah . . .',
        'pilihan_1' => '\(1\)',
        'pilihan_2' => '\(3\)',
        'pilihan_3' => '\(5\)',
        'pilihan_4' => '\(7\)',
        'pilihan_5' => '\(11\)',
        'jawaban_benar' => 3,
        'penyelesaian' => '<p>Ubah \(2x + 3 = \sqrt{4x^2 + 12x + 9}\):</p>\[ \begin{aligned} L &= \frac{12 - (-8)}{2\sqrt{4}} \\\\ &= \frac{20}{4} = 5 \end{aligned} \]',
    ],
    [
        'pertanyaan' => 'Nilai dari \(\lim_{x \to \infty} \left(\sqrt{2x^2 + 5x} - \sqrt{x^2 - 3x}\right)\) adalah . . .',
        'pilihan_1' => '\(0\)',
        'pilihan_2' => '\(1\)',
        'pilihan_3' => '\(4\)',
        'pilihan_4' => '\(-\infty\)',
        'pilihan_5' => '\(\infty\)',
        'jawaban_benar' => 5,
        'penyelesaian' => '<p>Karena \(a = 2 \gt p = 1\), maka nilai limit tak hingganya adalah \(\infty\).</p>',
    ],
    [
        'pertanyaan' => 'Jika \(\lim_{x \to \infty} \left(\sqrt{x^2 + px + 3} - \sqrt{x^2 - 2x + 1}\right) = 4\), maka nilai \(p\) adalah . . .',
        'pilihan_1' => '\(4\)',
        'pilihan_2' => '\(6\)',
        'pilihan_3' => '\(8\)',
        'pilihan_4' => '\(10\)',
        'pilihan_5' => '\(12\)',
        'jawaban_benar' => 2,
        'penyelesaian' => '<p>Gunakan rumus \(\frac{b - q}{2\sqrt{a}} = 4\):</p>\[ \begin{aligned} \frac{p - (-2)}{2\sqrt{1}} &= 4 \\\\ p + 2 &= 8 \\\\ p &= 6 \end{aligned} \]',
    ],
];

$pdo->beginTransaction();
try {
    $chk = $pdo->prepare("SELECT id FROM questions WHERE pertanyaan = ? LIMIT 1");
    $insQ = $pdo->prepare("
        INSERT INTO questions (subject_id, pertanyaan, tipe_soal, pilihan_1, pilihan_2, pilihan_3, pilihan_4, pilihan_5, jawaban_benar, penyelesaian, status_soal, materi, submateri, created_at)
        VALUES (1, ?, 'pg', ?, ?, ?, ?, ?, ?, ?, 'published', 'Kalkulus', 'Limit', NOW())
    ");

    $insertSet = function(array $items) use ($chk, $insQ, $pdo): array {
        $ids = [];
        foreach ($items as $it) {
            $chk->execute([$it['pertanyaan']]);
            $id = $chk->fetchColumn();
            if (!$id) {
                $insQ->execute([
                    $it['pertanyaan'], $it['pilihan_1'], $it['pilihan_2'], $it['pilihan_3'],
                    $it['pilihan_4'], $it['pilihan_5'], $it['jawaban_benar'], $it['penyelesaian']
                ]);
                $id = $pdo->lastInsertId();
            }
            $ids[] = (int)$id;
        }
        return $ids;
    };

    $p4Ids = $insertSet($p4New);
    $p5Ids = $insertSet($p5New);

    $addMap = [
        113 => [337, 338, 347, 350, 351, 362, 385],
        114 => [340, 342, 344, 346, 352, 357, 366],
        115 => [339, 341, 343, 345, 348, 371, 372],
        116 => $p4Ids,
        117 => $p5Ids,
        118 => [354, 355, 356, 358, 359, 365, 386],
        119 => [349, 360, 361, 363, 364, 369, 374, 375, 378, 380, 382, 383],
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
        echo "Limit PKG=$pkgId -> " . count($merged) . " soal\n";
    }

    // Nonaktifkan paket lama tanpa materi (PKG 20, 21)
    $pdo->exec("UPDATE packages SET status = 'draft', `order` = 99 WHERE id IN (20, 21)");
    $pdo->commit();
    echo "LIMIT_RAPI_DONE\n";
} catch (Throwable $e) {
    $pdo->rollBack();
    fwrite(STDERR, "ERROR: " . $e->getMessage() . "\n");
    exit(1);
}
