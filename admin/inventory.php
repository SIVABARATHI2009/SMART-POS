<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_auth(['admin']);
$logs = db()->query('SELECT sl.*, p.name product_name FROM stock_logs sl JOIN products p ON p.id=sl.product_id ORDER BY sl.id DESC LIMIT 100')->fetchAll();
include __DIR__ . '/../includes/header.php'; include __DIR__ . '/../includes/sidebar.php';
?>
<main class="content"><h1>Inventory Control</h1>
<p>Track stock in/out, suppliers, purchase entries, and low stock alerts.</p>
<table><tr><th>Product</th><th>Type</th><th>Qty</th><th>Note</th><th>Date</th></tr><?php foreach($logs as $l): ?><tr><td><?= htmlspecialchars($l['product_name']) ?></td><td><?= $l['log_type'] ?></td><td><?= $l['quantity'] ?></td><td><?= htmlspecialchars((string)$l['notes']) ?></td><td><?= $l['created_at'] ?></td></tr><?php endforeach; ?></table>
</main><?php include __DIR__ . '/../includes/footer.php'; ?>
