<?php

declare(strict_types=1);

require __DIR__ . '/config.php';

$userId = (int)($_SESSION['user_id'] ?? 0);
if ($userId <= 0) {
    http_response_code(404);
    exit;
}

$user = db()->prepare('SELECT role, is_active FROM users WHERE id = :id LIMIT 1');
$user->execute([':id' => $userId]);
$account = $user->fetch();
if (!$account || !(int)$account['is_active'] || $account['role'] !== 'admin') {
    http_response_code(404);
    exit;
}

$logoPath = __DIR__ . '/assets/xisaabiye-logo.png';
if (!is_file($logoPath) || !is_readable($logoPath)) {
    http_response_code(404);
    exit;
}

header('Content-Type: image/png');
header('Cache-Control: private, max-age=300');
header('X-Content-Type-Options: nosniff');
header('Content-Length: ' . (string)filesize($logoPath));
readfile($logoPath);
