<?php
require __DIR__ . '/../config/db.php';
$rows = $pdo->query('SELECT id, code, name, submateri, published_at FROM packages WHERE materi="Geometri" ORDER BY id ASC')->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) {
    echo $r['id'] . " | " . $r['code'] . " | " . $r['submateri'] . " | " . $r['name'] . " | " . $r['published_at'] . "\n";
}
