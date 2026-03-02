<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_auth(['admin', 'cashier']);

$todaySales = db()->query("SELECT IFNULL(SUM(grand_total),0) val FROM orders WHERE DATE(created_at)=CURDATE() AND payment_status='PAID'")->fetch()['val'];
$monthlyRevenue = db()->query("SELECT IFNULL(SUM(grand_total),0) val FROM orders WHERE MONTH(created_at)=MONTH(CURDATE()) AND YEAR(created_at)=YEAR(CURDATE()) AND payment_status='PAID'")->fetch()['val'];
$totalOrders = db()->query('SELECT COUNT(*) val FROM orders')->fetch()['val'];
$customers = db()->query('SELECT COUNT(*) val FROM customers')->fetch()['val'];
$lowStock = db()->query('SELECT COUNT(*) val FROM products WHERE stock <= threshold')->fetch()['val'];
$topProducts = db()->query('SELECT p.name, SUM(oi.quantity) qty FROM order_items oi JOIN products p ON p.id=oi.product_id GROUP BY oi.product_id ORDER BY qty DESC LIMIT 5')->fetchAll();
$cashVsUpi = db()->query("SELECT payment_mode, IFNULL(SUM(amount_paid),0) total FROM payments GROUP BY payment_mode")->fetchAll();
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>
<main class="content"><h1>Dashboard Analytics</h1>
<div class="cards">
<div class="card"><h4>Today Sales</h4><p><?= $todaySales ?></p></div>
<div class="card"><h4>Monthly Revenue</h4><p><?= $monthlyRevenue ?></p></div>
<div class="card"><h4>Total Orders</h4><p><?= $totalOrders ?></p></div>
<div class="card"><h4>Customers</h4><p><?= $customers ?></p></div>
<div class="card"><h4>Low Stock Alerts</h4><p><?= $lowStock ?></p></div>
</div>
<section class="panel"><h3>Top Products</h3><?php foreach($topProducts as $p): ?><div><?= htmlspecialchars($p['name']) ?> (<?= $p['qty'] ?>)</div><?php endforeach; ?></section>
<section class="panel"><h3>Cash vs UPI</h3><?php foreach($cashVsUpi as $r): ?><div><?= htmlspecialchars($r['payment_mode']) ?>: <?= $r['total'] ?></div><?php endforeach; ?></section>
<canvas id="revenueChart"></canvas>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
