<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_auth(['admin', 'cashier']);
$products = db()->query('SELECT id,name,barcode,selling_price,stock FROM products WHERE stock>0 ORDER BY name')->fetchAll();
$customers = db()->query('SELECT id,name FROM customers ORDER BY name')->fetchAll();
$settings = get_settings();
include __DIR__ . '/../includes/header.php'; include __DIR__ . '/../includes/sidebar.php';
?>
<main class="content"><h1>Advanced Cart & Payment Gateway</h1>
<input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
<div id="posApp" data-tax="<?= (float)$settings['tax_percentage'] ?>" data-tax-enabled="<?= (int)$settings['tax_enabled'] ?>" data-upi-id="<?= htmlspecialchars((string)$settings['upi_id']) ?>">
<div class="pos-layout"><section><h3>Products</h3><?php foreach($products as $p): ?><button class="product-btn" data-id="<?= $p['id'] ?>" data-name="<?= htmlspecialchars($p['name']) ?>" data-price="<?= $p['selling_price'] ?>" data-stock="<?= $p['stock'] ?>"><?= htmlspecialchars($p['name']) ?> - ₹<?= $p['selling_price'] ?></button><?php endforeach; ?></section>
<section><h3>Cart</h3><div id="cartItems"></div><label>Customer</label><select id="customerId"><option value="">Walk-in</option><?php foreach($customers as $c): ?><option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option><?php endforeach; ?></select>
<input id="discountValue" type="number" step="0.01" placeholder="Discount"><select id="discountType"><option value="fixed">Fixed</option><option value="percent">%</option></select>
<select id="paymentMode"><option>Cash</option><option>UPI</option><option>Partial</option><option>Credit</option></select>
<input id="amountPaid" type="number" step="0.01" placeholder="Amount Paid">
<button id="payNowBtn">Confirm Payment</button><button id="suspendBtn">Suspend Order</button><button id="resumeBtn">Resume Order</button>
<div id="paymentSummary"></div><div id="upiQrArea"></div></section></div></div></main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
