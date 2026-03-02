<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

function log_activity(int $userId, string $action, string $details): void
{
    $stmt = db()->prepare('INSERT INTO activity_logs (user_id, action, details, created_at) VALUES (:user_id, :action, :details, NOW())');
    $stmt->execute([
        'user_id' => $userId,
        'action' => $action,
        'details' => $details,
    ]);
}
