<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/security.php';
require_auth(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $sku = 'SKU-' . strtoupper(substr(md5((string) microtime()), 0, 8));
    $stmt = db()->prepare('INSERT INTO products (category_id, name, sku, barcode, purchase_price, selling_price, stock, threshold, image_path, created_at) VALUES (:category_id,:name,:sku,:barcode,:pp,:sp,:stock,:threshold,:img,NOW())');
    $stmt->execute([
        'category_id' => (int) $_POST['category_id'],
        'name' => sanitize_input($_POST['name']),
        'sku' => $sku,
        'barcode' => sanitize_input($_POST['barcode']),
        'pp' => (float) $_POST['purchase_price'],
        'sp' => (float) $_POST['selling_price'],
        'stock' => (int) $_POST['stock'],
        'threshold' => (int) $_POST['threshold'],
        'img' => null,
    ]);
}
$products = db()->query('SELECT p.*, c.name category FROM products p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.id DESC')->fetchAll();
$categories = db()->query('SELECT id,name FROM categories ORDER BY name')->fetchAll();
include __DIR__ . '/../includes/header.php'; include __DIR__ . '/../includes/sidebar.php';
?>
<main class="content"><h1>Product Management</h1>
<form method="post" class="grid-form" enctype="multipart/form-data">
<input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
<input name="name" required placeholder="Product Name">
<select name="category_id"><?php foreach($categories as $cat): ?><option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option><?php endforeach; ?></select>
<input name="barcode" placeholder="Barcode">
<input name="purchase_price" type="number" step="0.01" placeholder="Purchase Price">
<input name="selling_price" type="number" step="0.01" placeholder="Selling Price">
<input name="stock" type="number" placeholder="Stock">
<input name="threshold" type="number" placeholder="Threshold">
<input name="image" type="file" accept="image/*">
<button>Add Product</button>
</form>
<table><tr><th>SKU</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th></tr>
<?php foreach($products as $p): ?><tr><td><?= htmlspecialchars($p['sku']) ?></td><td><?= htmlspecialchars($p['name']) ?></td><td><?= htmlspecialchars((string)$p['category']) ?></td><td><?= $p['selling_price'] ?></td><td><?= $p['stock'] ?></td></tr><?php endforeach; ?>
</table>
</main><?php include __DIR__ . '/../includes/footer.php'; ?>
