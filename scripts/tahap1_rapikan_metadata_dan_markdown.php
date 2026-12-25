<?php
require "/www/wwwroot/mathdosman.my.id/config/db.php";
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// 1. Standardize materi & submateri based on category_id
$sqlCat = "UPDATE contents ct
           JOIN categories c ON c.id = ct.category_id
           LEFT JOIN categories p ON p.id = c.parent_id
           SET ct.materi = COALESCE(p.name, c.name),
               ct.submateri = c.name
           WHERE ct.status = 'published'";
$updatedMeta = $pdo->exec($sqlCat);
echo "Updated materi/submateri on {$updatedMeta} rows.\n";

// 2. Fix Persamaan Kuadrat titles & order (#39 -> ord 1, #38 -> ord 2)
$pdo->prepare("UPDATE contents SET title = ?, `order` = ? WHERE id = ?")->execute([
    "Pertemuan 1: Konsep & Menyelesaikan Persamaan Kuadrat", 1, 39
]);
$pdo->prepare("UPDATE contents SET title = ?, `order` = ? WHERE id = ?")->execute([
    "Pertemuan 2: Jumlah dan Hasil Kali Akar Persamaan Kuadrat", 2, 38
]);
echo "Updated Persamaan Kuadrat (#39, #38) titles & order.\n";

// 3. Fix Barisan & Deret order (cat=26) and convert raw **bold** to <strong>bold</strong>
$barisanOrder = [2 => 1, 4 => 2, 3 => 3, 5 => 4, 6 => 5, 92 => 6, 94 => 7, 95 => 8];
$stmtOrd = $pdo->prepare("UPDATE contents SET `order` = ? WHERE id = ?");
foreach ($barisanOrder as $id => $ord) {
    $stmtOrd->execute([$ord, $id]);
}
echo "Updated Barisan & Deret order (8 rows).\n";

// 4. Clean raw markdown **...** in contents (especially #92, #94, #95) and legacy Math_Dosman header lines if any
$rows = $pdo->query("SELECT id, content_html FROM contents WHERE status = 'published' AND (content_html LIKE '%**%' OR content_html LIKE '%Math_Dosman%')")->fetchAll(PDO::FETCH_ASSOC);
$fixedMd = 0;
$stmtHtml = $pdo->prepare("UPDATE contents SET content_html = ? WHERE id = ?");
foreach ($rows as $r) {
    $html = $r['content_html'];
    $orig = $html;
    // Replace **text** with <strong>text</strong> (non-greedy, single-line)
    $html = preg_replace('/\*\*([^*\n]+?)\*\*/', '<strong>$1</strong>', $html);
    // Remove standalone legacy Math_Dosman watermark paragraphs/spans if present
    $html = preg_replace('/<p[^>]*>\s*(?:Materi:\s*Aljabar\s*Submateri:\s*Pola Bilangan|Math_Dosman)\s*<\/p>/i', '', $html);
    if ($html !== $orig) {
        $stmtHtml->execute([$html, $r['id']]);
        $fixedMd++;
        echo "Cleaned markdown/legacy tag in content #{$r['id']}\n";
    }
}
echo "TAHAP_1_DONE (fixedHtml={$fixedMd})\n";