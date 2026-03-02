<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/auth.php';
start_secure_session();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request token.';
    } elseif (!login_user(sanitize_input($_POST['email'] ?? ''), $_POST['password'] ?? '')) {
        $error = 'Invalid credentials';
    } else {
        header('Location: /admin/dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html><html><head><title>Login</title><link rel="stylesheet" href="/assets/css/style.css"></head><body>
<div class="login-box"><h1>FINCROP TECHNOLOGY</h1><h3>Smart Business OS</h3>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
<input required type="email" name="email" placeholder="Email">
<input required type="password" name="password" placeholder="Password">
<button type="submit">Login</button>
<?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
</form></div></body></html>
