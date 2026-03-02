<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/security.php';
require_auth(['admin']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? '')) { http_response_code(403); exit('Invalid request'); }
if (empty($_FILES['csv']['tmp_name'])) { exit('Upload CSV file'); }
$fh = fopen($_FILES['csv']['tmp_name'], 'r');
$pdo = db();
$insert = $pdo->prepare('INSERT INTO products (category_id, name, sku, barcode, purchase_price, selling_price, stock, threshold, image_path, created_at) VALUES (:category_id,:name,:sku,:barcode,:pp,:sp,:stock,:threshold,NULL,NOW())');
while (($row = fgetcsv($fh)) !== false) {
    if ($row[0] === 'name') { continue; }
    $insert->execute([
        'category_id' => (int)$row[1],
        'name' => sanitize_input($row[0]),
        'sku' => 'SKU-' . strtoupper(substr(md5($row[0] . microtime()), 0, 8)),
        'barcode' => sanitize_input($row[2]),
        'pp' => (float)$row[3],
        'sp' => (float)$row[4],
        'stock' => (int)$row[5],
        'threshold' => (int)$row[6],
    ]);
}
fclose($fh);
header('Location: /admin/products.php');
