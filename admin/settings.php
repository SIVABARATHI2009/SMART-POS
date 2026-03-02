<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/helpers.php';
require_auth(['admin']);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $stmt = db()->prepare('INSERT INTO settings (business_name, upi_id, gst_number, address, tax_percentage, tax_enabled, currency, invoice_footer, logo_path, created_at) VALUES (:business_name,:upi,:gst,:address,:tax,:enabled,:currency,:footer,:logo,NOW())');
    $stmt->execute([
        'business_name' => sanitize_input($_POST['business_name']),
        'upi' => sanitize_input($_POST['upi_id']),
        'gst' => sanitize_input($_POST['gst_number']),
        'address' => sanitize_input($_POST['address']),
        'tax' => (float)$_POST['tax_percentage'],
        'enabled' => isset($_POST['tax_enabled']) ? 1 : 0,
        'currency' => sanitize_input($_POST['currency']),
        'footer' => sanitize_input($_POST['invoice_footer']),
        'logo' => null,
    ]);
}
$s = get_settings();
include __DIR__ . '/../includes/header.php'; include __DIR__ . '/../includes/sidebar.php';
?>
<main class="content"><h1>Settings Panel</h1>
<form method="post" class="grid-form" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
<input name="business_name" value="<?= htmlspecialchars((string)$s['business_name']) ?>" placeholder="Business Name"><input name="upi_id" value="<?= htmlspecialchars((string)$s['upi_id']) ?>" placeholder="UPI ID">
<input name="gst_number" value="<?= htmlspecialchars((string)$s['gst_number'] ?? '') ?>" placeholder="GST Number"><input name="address" value="<?= htmlspecialchars((string)$s['address'] ?? '') ?>" placeholder="Address">
<input name="tax_percentage" type="number" step="0.01" value="<?= (float)$s['tax_percentage'] ?>" placeholder="Tax %"><label><input type="checkbox" name="tax_enabled" <?= !empty($s['tax_enabled'])?'checked':'' ?>>Enable Tax</label>
<input name="currency" value="<?= htmlspecialchars((string)$s['currency']) ?>" placeholder="Currency"><input name="invoice_footer" value="<?= htmlspecialchars((string)$s['invoice_footer']) ?>" placeholder="Invoice Footer"><input type="file" name="logo" accept="image/*"><button>Save</button></form>
</main><?php include __DIR__ . '/../includes/footer.php'; ?>
