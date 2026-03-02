<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/logger.php';

function login_user(string $email, string $password): bool
{
    $stmt = db()->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role']
    ];

    log_activity((int) $user['id'], 'LOGIN', 'User logged in');
    return true;
}

function require_auth(array $roles = []): void
{
    start_secure_session();

    if (empty($_SESSION['user'])) {
        header('Location: /admin/login.php');
        exit;
    }

    if ($roles && !in_array($_SESSION['user']['role'], $roles, true)) {
        http_response_code(403);
        echo 'Access denied';
        exit;
    }
}

function logout_user(): void
{
    if (!empty($_SESSION['user']['id'])) {
        log_activity((int) $_SESSION['user']['id'], 'LOGOUT', 'User logged out');
    }
    session_unset();
    session_destroy();
}
