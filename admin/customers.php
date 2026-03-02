<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/security.php';
require_auth(['admin', 'cashier']);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $stmt = db()->prepare('INSERT INTO customers (name, phone, email, loyalty_points, outstanding_balance, created_at) VALUES (:name,:phone,:email,0,0,NOW())');
    $stmt->execute([
        'name' => sanitize_input($_POST['name']),
        'phone' => sanitize_input($_POST['phone']),
        'email' => sanitize_input($_POST['email'])
    ]);
}
$q = sanitize_input($_GET['q'] ?? '');
if ($q) {
    $stmt = db()->prepare('SELECT * FROM customers WHERE name LIKE :q OR phone LIKE :q OR email LIKE :q');
    $stmt->execute(['q' => "%$q%"]); $customers = $stmt->fetchAll();
} else { $customers = db()->query('SELECT * FROM customers ORDER BY id DESC')->fetchAll(); }
include __DIR__ . '/../includes/header.php'; include __DIR__ . '/../includes/sidebar.php';
?>
<main class="content"><h1>Customer Management</h1>
<form method="get"><input name="q" placeholder="Search"><button>Search</button></form>
<form method="post" class="grid-form"><input type="hidden" name="csrf_token" value="<?= csrf_token() ?>"><input required name="name" placeholder="Name"><input name="phone" placeholder="Phone"><input name="email" type="email" placeholder="Email"><button>Add Customer</button></form>
<table><tr><th>Name</th><th>Phone</th><th>Loyalty</th><th>Outstanding</th></tr><?php foreach($customers as $c): ?><tr><td><?= htmlspecialchars($c['name']) ?></td><td><?= htmlspecialchars((string)$c['phone']) ?></td><td><?= $c['loyalty_points'] ?></td><td><?= $c['outstanding_balance'] ?></td></tr><?php endforeach; ?></table>
</main><?php include __DIR__ . '/../includes/footer.php'; ?>
