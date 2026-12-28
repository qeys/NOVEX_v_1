<?php

declare(strict_types=1);

require __DIR__ . '/config.php';

$userId = (int)($_SESSION['user_id'] ?? 0);
$shopId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$shopId || $shopId < 1) {
    http_response_code(404);
    exit;
}

$publicStoreLogo = ($_GET['public'] ?? '') === '1';
if ($publicStoreLogo) {
    $storeQuery = db()->prepare(
        'SELECT id FROM shops WHERE id = :id AND is_active = 1 ' .
        'AND (starts_at IS NULL OR starts_at <= CURRENT_TIMESTAMP) ' .
        'AND (ends_at IS NULL OR ends_at > CURRENT_TIMESTAMP) LIMIT 1'
    );
    $storeQuery->execute([':id' => $shopId]);
    if (!$storeQuery->fetchColumn()) {
        http_response_code(404);
        exit;
    }
} else {
    if ($userId <= 0) {
        http_response_code(404);
        exit;
    }
    $userQuery = db()->prepare('SELECT role, shop_id, is_active FROM users WHERE id = :id LIMIT 1');
    $userQuery->execute([':id' => $userId]);
    $user = $userQuery->fetch();
    if (!$user || !(int)$user['is_active'] || ($user['role'] !== 'admin' && (int)$user['shop_id'] !== $shopId)) {
        http_response_code(404);
        exit;
    }
}

$logoQuery = db()->prepare('SELECT logo_mime, logo_path FROM shops WHERE id = :id LIMIT 1');
$logoQuery->execute([':id' => $shopId]);
$logo = $logoQuery->fetch();
if (!$logo || !in_array($logo['logo_mime'], ['image/png', 'image/jpeg', 'image/webp'], true)) {
    http_response_code(404);
    exit;
}

$imageData = null;
if (
    is_string($logo['logo_path'])
    && preg_match('#^uploads/client-logos/[a-f0-9]{48}\.(?:png|jpg|webp)$#D', $logo['logo_path'])
) {
    $logoPath = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $logo['logo_path']);
    if (is_file($logoPath) && is_readable($logoPath)) {
        $imageData = file_get_contents($logoPath);
    }
}

if (!is_string($imageData) || $imageData === '') {
    http_response_code(404);
    exit;
}

header('Content-Type: ' . $logo['logo_mime']);
header('Cache-Control: ' . ($publicStoreLogo ? 'public' : 'private') . ', max-age=300');
header('X-Content-Type-Options: nosniff');
header('Content-Length: ' . (string)strlen($imageData));
echo $imageData;
