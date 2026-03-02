<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_auth(['admin']);
$daily = db()->query("SELECT DATE(created_at) d, SUM(grand_total) total FROM orders GROUP BY DATE(created_at) ORDER BY d DESC LIMIT 30")->fetchAll();
$payments = db()->query("SELECT payment_mode, SUM(amount_paid) total FROM payments GROUP BY payment_mode")->fetchAll();
include __DIR__ . '/../includes/header.php'; include __DIR__ . '/../includes/sidebar.php';
?>
<main class="content"><h1>Reports</h1>
<a href="/api/export.php?type=daily" target="_blank">Export Daily CSV</a> | <a href="/api/export.php?type=payments" target="_blank">Export Payment CSV</a>
<section class="panel"><h3>Daily Sales</h3><?php foreach($daily as $d): ?><div><?= $d['d'] ?> - <?= $d['total'] ?></div><?php endforeach; ?></section>
<section class="panel"><h3>Payment Report</h3><?php foreach($payments as $p): ?><div><?= $p['payment_mode'] ?> - <?= $p['total'] ?></div><?php endforeach; ?></section>
<button onclick="window.print()">Print</button>
</main><?php include __DIR__ . '/../includes/footer.php'; ?>
