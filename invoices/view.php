<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_auth(['admin', 'cashier']);
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT i.*, o.customer_id, o.payment_status, c.name customer_name, p.payment_mode FROM invoices i JOIN orders o ON o.id=i.order_id LEFT JOIN customers c ON c.id=o.customer_id LEFT JOIN payments p ON p.order_id=o.id WHERE i.id=:id');
$stmt->execute(['id' => $id]);
$invoice = $stmt->fetch();
if (!$invoice || $invoice['payment_status'] !== 'PAID') { http_response_code(403); exit('Invoice blocked until payment complete.'); }
$itemsStmt = db()->prepare('SELECT oi.*, pr.name FROM order_items oi JOIN products pr ON pr.id=oi.product_id WHERE oi.order_id=:oid');
$itemsStmt->execute(['oid' => $invoice['order_id']]);
$items = $itemsStmt->fetchAll();
$settings = get_settings();
?>
<!DOCTYPE html><html><head><title>Invoice <?= htmlspecialchars($invoice['invoice_number']) ?></title><link rel="stylesheet" href="/assets/css/style.css"></head><body>
<div class="invoice"><h1><?= htmlspecialchars($settings['business_name']) ?></h1><p><?= htmlspecialchars((string)$settings['address']) ?> | GST: <?= htmlspecialchars((string)$settings['gst_number']) ?></p><hr>
<p>Invoice #: <?= htmlspecialchars($invoice['invoice_number']) ?> | IST: <?= ist_datetime() ?></p><p>Customer: <?= htmlspecialchars((string)$invoice['customer_name']) ?></p>
<table><tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th></tr><?php foreach($items as $it): ?><tr><td><?= htmlspecialchars($it['name']) ?></td><td><?= $it['quantity'] ?></td><td><?= $it['unit_price'] ?></td><td><?= $it['line_total'] ?></td></tr><?php endforeach; ?></table>
<p>Tax: <?= $invoice['tax_amount'] ?> | Discount: <?= $invoice['discount_amount'] ?> | Grand Total: <?= $invoice['grand_total'] ?></p>
<p>Payment: <?= htmlspecialchars((string)$invoice['payment_mode']) ?></p><p>Signature: _____________________</p>
<button onclick="window.print()">Print</button></div></body></html>
