<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/helpers.php';
require_auth(['admin', 'cashier']);
header('Content-Type: application/json');

$payload = json_decode(file_get_contents('php://input'), true);
if (!$payload || !verify_csrf($payload['csrf_token'] ?? '')) { http_response_code(422); echo json_encode(['error' => 'Invalid payload']); exit; }

$items = $payload['items'] ?? [];
if (!$items) { http_response_code(422); echo json_encode(['error' => 'Empty cart']); exit; }
$paymentMode = strtoupper((string)($payload['payment_mode'] ?? 'CASH'));
$amountPaid = (float)($payload['amount_paid'] ?? 0);

$pdo = db();
$pdo->beginTransaction();
try {
    $subTotal = 0.0;
    foreach ($items as $item) {
        $p = $pdo->prepare('SELECT id, stock, selling_price FROM products WHERE id=:id FOR UPDATE');
        $p->execute(['id' => (int)$item['product_id']]);
        $product = $p->fetch();
        if (!$product || $product['stock'] < (int)$item['quantity']) {
            throw new RuntimeException('Invalid stock for product ' . $item['product_id']);
        }
        $subTotal += $product['selling_price'] * (int)$item['quantity'];
    }

    $settings = get_settings();
    $discount = (float)($payload['discount'] ?? 0);
    $tax = !empty($settings['tax_enabled']) ? (($subTotal - $discount) * ((float)$settings['tax_percentage'] / 100)) : 0;
    $grandTotal = max(0, $subTotal - $discount + $tax);

    $orderStmt = $pdo->prepare('INSERT INTO orders (customer_id, subtotal, discount_amount, tax_amount, grand_total, payment_status, created_at) VALUES (:customer,:subtotal,:discount,:tax,:grand,:status,NOW())');
    $status = ($amountPaid >= $grandTotal || $paymentMode === 'CREDIT') ? 'PAID' : 'PARTIAL';
    $orderStmt->execute([
        'customer' => $payload['customer_id'] ?: null,
        'subtotal' => $subTotal,
        'discount' => $discount,
        'tax' => $tax,
        'grand' => $grandTotal,
        'status' => $status
    ]);
    $orderId = (int)$pdo->lastInsertId();

    $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, unit_price, line_total) VALUES (:order,:product,:qty,:price,:line)');
    $stockUpdate = $pdo->prepare('UPDATE products SET stock = stock - :qty WHERE id = :id');
    $stockLog = $pdo->prepare('INSERT INTO stock_logs (product_id, log_type, quantity, notes, created_at) VALUES (:product,"OUT",:qty,:notes,NOW())');
    foreach ($items as $item) {
        $priceStmt = $pdo->prepare('SELECT selling_price FROM products WHERE id=:id');
        $priceStmt->execute(['id' => (int)$item['product_id']]);
        $price = (float)$priceStmt->fetch()['selling_price'];
        $qty = (int)$item['quantity'];
        $itemStmt->execute(['order' => $orderId, 'product' => (int)$item['product_id'], 'qty' => $qty, 'price' => $price, 'line' => $price * $qty]);
        $stockUpdate->execute(['qty' => $qty, 'id' => (int)$item['product_id']]);
        $stockLog->execute(['product' => (int)$item['product_id'], 'qty' => $qty, 'notes' => 'Auto deduction on sale #' . $orderId]);
    }

    $dupCheck = $pdo->prepare('SELECT id FROM payments WHERE order_id=:order AND status="SUCCESS"');
    $dupCheck->execute(['order' => $orderId]);
    if ($dupCheck->fetch()) {
        throw new RuntimeException('Duplicate payment blocked');
    }


    if (!empty($payload['customer_id'])) {
        $loyalty = (int) floor($grandTotal / 100);
        $custStmt = $pdo->prepare('UPDATE customers SET loyalty_points = loyalty_points + :lp, outstanding_balance = outstanding_balance + :due WHERE id=:id');
        $custStmt->execute(['lp' => $loyalty, 'due' => max(0, $grandTotal - $amountPaid), 'id' => (int)$payload['customer_id']]);
    }

    $payStmt = $pdo->prepare('INSERT INTO payments (order_id, payment_mode, amount_paid, balance_due, status, transaction_ref, created_at) VALUES (:order,:mode,:paid,:due,"SUCCESS",:ref,NOW())');
    $payStmt->execute([
        'order' => $orderId,
        'mode' => $paymentMode,
        'paid' => $amountPaid,
        'due' => max(0, $grandTotal - $amountPaid),
        'ref' => uniqid('TXN')
    ]);

    $invoiceNo = generate_invoice_number();
    $invStmt = $pdo->prepare('INSERT INTO invoices (order_id, invoice_number, subtotal, discount_amount, tax_amount, grand_total, created_at) VALUES (:order,:inv,:subtotal,:discount,:tax,:grand,NOW())');
    $invStmt->execute(['order' => $orderId, 'inv' => $invoiceNo, 'subtotal' => $subTotal, 'discount' => $discount, 'tax' => $tax, 'grand' => $grandTotal]);
    $invoiceId = (int)$pdo->lastInsertId();

    $pdo->commit();
    echo json_encode(['success' => true, 'invoice_id' => $invoiceId, 'invoice_url' => '/invoices/view.php?id=' . $invoiceId]);
} catch (Throwable $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
