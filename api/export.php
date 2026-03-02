<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_auth(['admin']);
$type = $_GET['type'] ?? 'daily';
header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=' . $type . '_report.csv');
$out = fopen('php://output', 'w');
if ($type === 'payments') {
    fputcsv($out, ['Payment Mode', 'Total']);
    $rows = db()->query('SELECT payment_mode, SUM(amount_paid) total FROM payments GROUP BY payment_mode')->fetchAll();
    foreach ($rows as $row) { fputcsv($out, $row); }
} else {
    fputcsv($out, ['Date', 'Total']);
    $rows = db()->query('SELECT DATE(created_at) date, SUM(grand_total) total FROM orders GROUP BY DATE(created_at)')->fetchAll();
    foreach ($rows as $row) { fputcsv($out, $row); }
}
fclose($out);
