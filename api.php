<?php

declare(strict_types=1);

require __DIR__ . '/config.php';
require_once __DIR__ . '/accounting.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? $_POST['action'] ?? 'dashboard';
$input = $_GET;

function parseShopDateTime(mixed $value): ?string
{
    $value = trim((string)$value);
    if ($value === '') {
        return null;
    }

    $dateTime = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $value);
    $errors = DateTimeImmutable::getLastErrors();
    if (
        !$dateTime
        || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
        || $dateTime->format('Y-m-d\TH:i') !== $value
    ) {
        return null;
    }

    return $dateTime->format('Y-m-d H:i:s');
}

function parseClientLogo(mixed $file): ?array
{
    if ($file === null || !is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $message = ($file['error'] ?? 0) === UPLOAD_ERR_INI_SIZE || ($file['error'] ?? 0) === UPLOAD_ERR_FORM_SIZE
            ? 'Client logo must be smaller than 2 MB'
            : 'Client logo upload failed. Please choose the image again.';
        jsonResponse(['success' => false, 'error' => $message], 400);
    }

    $temporaryPath = $file['tmp_name'] ?? '';
    $size = (int)($file['size'] ?? 0);
    if (!is_string($temporaryPath) || !is_uploaded_file($temporaryPath) || $size <= 0 || $size > 2097152) {
        jsonResponse(['success' => false, 'error' => 'Client logo must be a valid image smaller than 2 MB'], 400);
    }

    $image = getimagesize($temporaryPath);
    $mime = $image['mime'] ?? '';
    $extensions = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'];
    if (
        !isset($extensions[$mime])
        || (int)($image[0] ?? 0) <= 0
        || (int)($image[1] ?? 0) <= 0
        || (int)$image[0] * (int)$image[1] > 20000000
    ) {
        jsonResponse(['success' => false, 'error' => 'Client logo must be a valid PNG, JPEG or WebP image smaller than 2 MB'], 400);
    }

    return ['mime' => $mime, 'extension' => $extensions[$mime], 'temporary_path' => $temporaryPath];
}

function storeClientLogo(array $logo): string
{
    $directory = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'client-logos';
    if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
        throw new RuntimeException('Client logo storage could not be created. Check the application folder permissions.');
    }
    if (!is_writable($directory)) {
        throw new RuntimeException('Client logo storage is not writable. Check the application folder permissions.');
    }

    $filename = bin2hex(random_bytes(24)) . '.' . $logo['extension'];
    $path = $directory . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($logo['temporary_path'], $path)) {
        throw new RuntimeException('Client logo could not be saved. Check the application folder permissions.');
    }
    @chmod($path, 0600);

    return 'uploads/client-logos/' . $filename;
}

function deleteClientLogo(mixed $relativePath): void
{
    if (!is_string($relativePath) || !preg_match('#^uploads/client-logos/[a-f0-9]{48}\.(?:png|jpg|webp)$#D', $relativePath)) {
        return;
    }
    $path = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
    if (is_file($path) && !unlink($path)) {
        error_log('Unable to remove replaced client logo: ' . $path);
    }
}

function parsePurchaseAttachment(mixed $file): ?array
{
    if ($file === null || !is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $message = in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
            ? 'Purchase attachment must be smaller than 10 MB'
            : 'Purchase attachment upload failed. Choose the file again.';
        jsonResponse(['success' => false, 'error' => $message], 400);
    }

    $temporaryPath = $file['tmp_name'] ?? '';
    $size = (int)($file['size'] ?? 0);
    if (!is_string($temporaryPath) || !is_uploaded_file($temporaryPath) || $size <= 0 || $size > 10485760) {
        jsonResponse(['success' => false, 'error' => 'Purchase attachment must be a valid PDF or image smaller than 10 MB'], 400);
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($temporaryPath);
    $extensions = ['application/pdf' => 'pdf', 'image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'];
    if (!is_string($mime) || !isset($extensions[$mime])) {
        jsonResponse(['success' => false, 'error' => 'Purchase attachment must be a PDF, PNG, JPEG or WebP file'], 400);
    }

    return ['mime' => $mime, 'extension' => $extensions[$mime], 'temporary_path' => $temporaryPath];
}

function storePurchaseAttachment(array $attachment): string
{
    $directory = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'purchase-attachments';
    if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
        throw new RuntimeException('Purchase attachment storage could not be created. Check the application folder permissions.');
    }
    if (!is_writable($directory)) {
        throw new RuntimeException('Purchase attachment storage is not writable. Check the application folder permissions.');
    }

    $filename = bin2hex(random_bytes(24)) . '.' . $attachment['extension'];
    $path = $directory . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($attachment['temporary_path'], $path)) {
        throw new RuntimeException('Purchase attachment could not be saved. Check the application folder permissions.');
    }
    @chmod($path, 0600);

    return 'purchase-attachments/' . $filename;
}

function deletePurchaseAttachment(mixed $relativePath): void
{
    if (!is_string($relativePath) || !preg_match('#^purchase-attachments/[a-f0-9]{48}\.(?:pdf|png|jpg|webp)$#D', $relativePath)) {
        return;
    }
    $path = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
    if (is_file($path) && !unlink($path)) {
        error_log('Unable to remove deleted purchase attachment: ' . $path);
    }
}

function parseStoreProductImage(mixed $file): ?array
{
    if ($file === null || !is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        jsonResponse(['success' => false, 'error' => 'Product image upload failed. Choose the image again.'], 400);
    }
    $temporaryPath = $file['tmp_name'] ?? '';
    $size = (int)($file['size'] ?? 0);
    if (!is_string($temporaryPath) || !is_uploaded_file($temporaryPath) || $size <= 0 || $size > 4194304) {
        jsonResponse(['success' => false, 'error' => 'Product images must be valid images smaller than 4 MB'], 400);
    }
    $image = getimagesize($temporaryPath);
    $mime = $image['mime'] ?? '';
    $extensions = ['image/png' => 'png', 'image/jpeg' => 'jpg', 'image/webp' => 'webp'];
    if (!isset($extensions[$mime]) || (int)($image[0] ?? 0) <= 0 || (int)($image[1] ?? 0) <= 0 || (int)$image[0] * (int)$image[1] > 20000000) {
        jsonResponse(['success' => false, 'error' => 'Product images must be PNG, JPEG or WebP, smaller than 4 MB, and no larger than 20 megapixels'], 400);
    }
    return ['extension' => $extensions[$mime], 'temporary_path' => $temporaryPath];
}

function storeStoreProductImage(array $image): string
{
    $directory = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'store-product-images';
    if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
        throw new RuntimeException('Product image storage could not be created. Check folder permissions.');
    }
    if (!is_writable($directory)) {
        throw new RuntimeException('Product image storage is not writable. Check folder permissions.');
    }
    $filename = bin2hex(random_bytes(24)) . '.' . $image['extension'];
    $path = $directory . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($image['temporary_path'], $path)) {
        throw new RuntimeException('Product image could not be saved. Check folder permissions.');
    }
    @chmod($path, 0600);
    return 'store-product-images/' . $filename;
}

function deleteStoreProductImage(mixed $relativePath): void
{
    if (!is_string($relativePath) || !preg_match('#^store-product-images/[a-f0-9]{48}\.(?:png|jpg|webp)$#D', $relativePath)) {
        return;
    }
    $path = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
    if (is_file($path) && !unlink($path)) {
        error_log('Unable to remove replaced storefront product image: ' . $path);
    }
}

function parseStoreProductImageFiles(mixed $files): array
{
    if (!is_array($files) || !isset($files['name']) || !is_array($files['name'])) {
        jsonResponse(['success' => false, 'error' => 'Choose one or more product images to upload'], 400);
    }
    if (count($files['name']) > 8) {
        jsonResponse(['success' => false, 'error' => 'Upload no more than 8 product images at a time'], 400);
    }
    $images = [];
    foreach ($files['name'] as $index => $name) {
        $image = parseStoreProductImage([
            'name' => $name,
            'type' => $files['type'][$index] ?? '',
            'tmp_name' => $files['tmp_name'][$index] ?? '',
            'error' => $files['error'][$index] ?? UPLOAD_ERR_NO_FILE,
            'size' => $files['size'][$index] ?? 0,
        ]);
        if ($image) {
            $images[] = $image;
        }
    }
    if ($images === []) {
        jsonResponse(['success' => false, 'error' => 'Choose at least one valid product image to upload'], 400);
    }
    return $images;
}

function serveStoreProductImage(mixed $relativePath, mixed $requestedVersion = null): never
{
    if (!is_string($relativePath) || !preg_match('#^store-product-images/[a-f0-9]{48}\.(?:png|jpg|webp)$#D', $relativePath)) {
        jsonResponse(['success' => false, 'error' => 'Product image was not found'], 404);
    }
    $imageVersion = substr(hash('sha256', $relativePath), 0, 12);
    if ($requestedVersion !== null && $requestedVersion !== '' && !hash_equals($imageVersion, (string)$requestedVersion)) {
        jsonResponse(['success' => false, 'error' => 'Product image was not found'], 404);
    }
    $imagePath = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
    if (!is_file($imagePath)) {
        jsonResponse(['success' => false, 'error' => 'Product image file was not found'], 404);
    }
    $extension = pathinfo($relativePath, PATHINFO_EXTENSION);
    header('Content-Type: ' . ['png' => 'image/png', 'jpg' => 'image/jpeg', 'webp' => 'image/webp'][$extension]);
    header('Cache-Control: ' . ($requestedVersion !== null && $requestedVersion !== ''
        ? 'private, max-age=31536000, immutable'
        : 'private, max-age=3600'));
    header('X-Content-Type-Options: nosniff');
    header('Content-Length: ' . (string)filesize($imagePath));
    readfile($imagePath);
    exit;
}

if ($method === 'POST') {
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (str_starts_with(strtolower($contentType), 'multipart/form-data')) {
        if (empty($_POST) && empty($_FILES) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            jsonResponse(['success' => false, 'error' => 'The uploaded request exceeds the server limit. Choose a smaller attachment.'], 413);
        }
        $input = array_merge($input, $_POST);
    } else {
        $rawBody = file_get_contents('php://input');
        if (is_string($rawBody) && trim($rawBody) !== '') {
            $decoded = json_decode($rawBody, true);
            if (is_array($decoded)) {
                $input = $decoded;
            } else {
                parse_str($rawBody, $input);
            }
        } elseif (!empty($_POST)) {
            $input = array_merge($input, $_POST);
        }
    }
}

try {
    $pdo = db();
    $publicActions = ['health', 'auth_state', 'setup_admin', 'login', 'logout', 'me'];
    $authUser = null;

    if (!in_array($action, $publicActions, true)) {
        $userId = (int)($_SESSION['user_id'] ?? 0);
        if ($userId <= 0) {
            jsonResponse(['success' => false, 'error' => 'Authentication required'], 401);
        }

        $userQuery = $pdo->prepare('SELECT id, shop_id, manager_id, name, email, password_hash, role, permissions_json, is_active FROM users WHERE id = :id LIMIT 1');
        $userQuery->execute([':id' => $userId]);
        $authUser = $userQuery->fetch();
        if (!$authUser || !(int)$authUser['is_active']) {
            $_SESSION = [];
            session_destroy();
            jsonResponse(['success' => false, 'error' => 'Account is disabled or no longer exists'], 401);
        }

        if ($authUser['role'] !== 'admin') {
            $shopStatus = $pdo->prepare(
                'SELECT CASE WHEN is_active = 1 ' .
                'AND (starts_at IS NULL OR starts_at <= CURRENT_TIMESTAMP) ' .
                'AND (ends_at IS NULL OR ends_at > CURRENT_TIMESTAMP) THEN 1 ELSE 0 END ' .
                'FROM shops WHERE id = :shop_id LIMIT 1'
            );
            $shopStatus->execute([':shop_id' => (int)$authUser['shop_id']]);
            $authUser['shop_is_active'] = (int)$shopStatus->fetchColumn();
            if (!$authUser['shop_is_active'] && !in_array($action, ['dashboard', 'shops'], true)) {
                jsonResponse(['success' => false, 'error' => 'This client account is inactive. Contact the administrator.'], 403);
            }
        }

        if ($authUser['role'] === 'employee') {
            $managerQuery = $pdo->prepare('SELECT id, shop_id, role, permissions_json, is_active FROM users WHERE id = :id LIMIT 1');
            $managerQuery->execute([':id' => (int)$authUser['manager_id']]);
            $manager = $managerQuery->fetch();
            if (!$manager || !(int)$manager['is_active'] || (int)$manager['shop_id'] !== (int)$authUser['shop_id'] || !in_array($manager['role'], ['admin', 'shopkeeper'], true)) {
                $_SESSION = [];
                session_destroy();
                jsonResponse(['success' => false, 'error' => 'The employee account manager is disabled or no longer exists'], 401);
            }
            $authUser['permissions_json'] = json_encode(array_values(array_intersect(
                userPermissions($authUser),
                userPermissions($manager)
            )), JSON_THROW_ON_ERROR);
        }

        if ($authUser['role'] !== 'admin' && !$authUser['shop_is_active'] && $action === 'dashboard') {
            jsonResponse(['success' => true, 'data' => ['shop_is_active' => false]]);
        }

        $requiredModules = modulesForAction((string)$action, $input);
        $adminOnlyActions = ['users', 'user_save', 'shop', 'shop_update', 'shop_status', 'shop_active'];
        if ($authUser['role'] !== 'admin' && (in_array($action, $adminOnlyActions, true) || ($action !== 'shops' && ($requiredModules === [] || array_intersect($requiredModules, userPermissions($authUser)) === [])))) {
            jsonResponse(['success' => false, 'error' => 'You are not authorized to use this module'], 403);
        }

        if ($authUser['role'] !== 'admin') {
            $input['shop_id'] = (int)$authUser['shop_id'];
        } elseif ($action !== 'user_save') {
            $input['shop_id'] = (int)($input['shop_id'] ?? $authUser['shop_id']);
        }
    }

    switch ($action) {
        case 'auth_state':
            $userCount = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
            jsonResponse(['success' => true, 'data' => ['setup_required' => $userCount === 0]]);

        case 'setup_admin':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            if ((int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() !== 0) {
                jsonResponse(['success' => false, 'error' => 'Administrator setup is already complete'], 409);
            }

            $name = trim((string)($input['name'] ?? ''));
            $email = strtolower(trim((string)($input['email'] ?? '')));
            $password = (string)($input['password'] ?? '');
            $shopId = (int)($input['shop_id'] ?? 1);
            if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
                jsonResponse(['success' => false, 'error' => 'Enter a name, valid email and password with at least 12 characters'], 400);
            }

            $shopCheck = $pdo->prepare('SELECT id FROM shops WHERE id = :id');
            $shopCheck->execute([':id' => $shopId]);
            if (!$shopCheck->fetchColumn()) {
                jsonResponse(['success' => false, 'error' => 'Choose an existing shop for the administrator account'], 400);
            }

            $stmt = $pdo->prepare('INSERT INTO users (shop_id, name, email, password_hash, role, permissions_json, is_active) VALUES (:shop_id, :name, :email, :password_hash, "admin", :permissions, 1)');
            $stmt->execute([
                ':shop_id' => $shopId,
                ':name' => $name,
                ':email' => $email,
                ':password_hash' => password_hash($password, PASSWORD_DEFAULT),
                ':permissions' => json_encode(appModules()),
            ]);
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$pdo->lastInsertId();
            jsonResponse(['success' => true, 'data' => ['id' => $_SESSION['user_id']]]);

        case 'login':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $email = strtolower(trim((string)($input['email'] ?? '')));
            $password = (string)($input['password'] ?? '');
            $stmt = $pdo->prepare('SELECT u.id, u.shop_id, u.manager_id, u.role, u.is_active, u.password_hash, s.is_active AS shop_is_active FROM users u JOIN shops s ON s.id = u.shop_id WHERE u.email = :email LIMIT 1');
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();
            if (!$user || !(int)$user['is_active'] || !password_verify($password, $user['password_hash'])) {
                jsonResponse(['success' => false, 'error' => 'Email or password is incorrect'], 401);
            }
            if ($user['role'] === 'employee') {
                $managerQuery = $pdo->prepare('SELECT id, shop_id, role, is_active FROM users WHERE id = :id LIMIT 1');
                $managerQuery->execute([':id' => (int)$user['manager_id']]);
                $manager = $managerQuery->fetch();
                if (!$manager || !(int)$manager['is_active'] || (int)$manager['shop_id'] !== (int)$user['shop_id'] || !in_array($manager['role'], ['admin', 'shopkeeper'], true)) {
                    jsonResponse(['success' => false, 'error' => 'The employee account manager is disabled or no longer exists'], 401);
                }
            }
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            jsonResponse(['success' => true, 'data' => ['id' => (int)$user['id']]]);

        case 'logout':
            $_SESSION = [];
            if (ini_get('session.use_cookies')) {
                $cookie = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000, $cookie['path'], $cookie['domain'], $cookie['secure'], $cookie['httponly']);
            }
            session_destroy();
            jsonResponse(['success' => true, 'data' => ['logged_out' => true]]);

        case 'me':
            $userId = (int)($_SESSION['user_id'] ?? 0);
            if ($userId <= 0) {
                jsonResponse(['success' => true, 'data' => ['authenticated' => false]]);
            }
            $stmt = $pdo->prepare(
                'SELECT u.id, u.shop_id, u.manager_id, u.name, u.email, u.role, u.permissions_json, u.is_active, ' .
                's.name AS shop_name, CASE WHEN s.is_active = 1 ' .
                'AND (s.starts_at IS NULL OR s.starts_at <= CURRENT_TIMESTAMP) ' .
                'AND (s.ends_at IS NULL OR s.ends_at > CURRENT_TIMESTAMP) THEN 1 ELSE 0 END AS shop_is_active ' .
                'FROM users u JOIN shops s ON s.id = u.shop_id WHERE u.id = :id LIMIT 1'
            );
            $stmt->execute([':id' => $userId]);
            $user = $stmt->fetch();
            if (!$user || !(int)$user['is_active']) {
                $_SESSION = [];
                session_destroy();
                jsonResponse(['success' => true, 'data' => ['authenticated' => false]]);
            }
            $user['shop_is_active'] = (bool)$user['shop_is_active'];
            if ($user['role'] === 'employee') {
                $managerQuery = $pdo->prepare('SELECT id, shop_id, role, permissions_json, is_active FROM users WHERE id = :id LIMIT 1');
                $managerQuery->execute([':id' => (int)$user['manager_id']]);
                $manager = $managerQuery->fetch();
                if (!$manager || !(int)$manager['is_active'] || (int)$manager['shop_id'] !== (int)$user['shop_id'] || !in_array($manager['role'], ['admin', 'shopkeeper'], true)) {
                    $_SESSION = [];
                    session_destroy();
                    jsonResponse(['success' => true, 'data' => ['authenticated' => false]]);
                }
                $user['permissions_json'] = json_encode(array_values(array_intersect(
                    userPermissions($user),
                    userPermissions($manager)
                )), JSON_THROW_ON_ERROR);
            }
            $user['permissions'] = userPermissions($user);
            if ($user['role'] === 'admin') {
                $user['shop_name'] = 'ADMIN';
            }
            unset($user['manager_id'], $user['permissions_json'], $user['is_active']);
            jsonResponse(['success' => true, 'data' => ['authenticated' => true, 'user' => $user]]);

        case 'health':
            jsonResponse([
                'success' => true,
                'data' => [
                    'status' => 'ok',
                    'database' => dbConfig()['name'],
                    'php' => PHP_VERSION,
                ],
            ]);

        case 'ai_query_log':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $shopId = filter_var($input['shop_id'] ?? null, FILTER_VALIDATE_INT);
            $modelRaw = $input['model'] ?? '';
            $prompt = $input['prompt'] ?? null;
            $output = $input['output'] ?? '';
            $statusRaw = $input['status'] ?? '';
            $latencyRaw = $input['latency_ms'] ?? null;
            $promptTokensRaw = $input['prompt_tokens'] ?? 0;
            $completionTokensRaw = $input['completion_tokens'] ?? 0;
            $costRaw = $input['cost_usd'] ?? 0;
            $flaggedRaw = $input['flagged'] ?? false;
            $errorRaw = $input['error_message'] ?? '';
            $model = is_string($modelRaw) ? trim($modelRaw) : '';
            $status = is_string($statusRaw) ? strtolower(trim($statusRaw)) : '';
            $errorMessage = is_string($errorRaw) ? trim($errorRaw) : '';
            $latency = filter_var($latencyRaw, FILTER_VALIDATE_INT);
            $promptTokens = filter_var($promptTokensRaw, FILTER_VALIDATE_INT);
            $completionTokens = filter_var($completionTokensRaw, FILTER_VALIDATE_INT);
            $cost = is_numeric($costRaw) ? (float)$costRaw : NAN;
            $flagged = in_array($flaggedRaw, [true, 1, '1'], true) ? 1 : (in_array($flaggedRaw, [false, 0, '0'], true) ? 0 : -1);

            if (
                $shopId === false || $shopId <= 0 || $model === '' || strlen($model) > 120 || !is_string($prompt) || strlen($prompt) > 65535
                || !is_string($output) || strlen($output) > 262144 || !in_array($status, ['success', 'failed'], true)
                || $latency === false || $latency < 0 || $latency > 600000
                || $promptTokens === false || $promptTokens < 0 || $completionTokens === false || $completionTokens < 0
                || !is_string($errorRaw) || !is_finite($cost) || $cost < 0 || $cost > 10000000
                || $flagged < 0 || strlen($errorMessage) > 2000
            ) {
                jsonResponse(['success' => false, 'error' => 'Enter valid model, prompt, status, latency, token and cost values'], 400);
            }
            if ($status === 'failed' && $errorMessage === '') {
                $errorMessage = 'The model request failed';
            }

            $insert = $pdo->prepare(
                'INSERT INTO ai_query_logs (shop_id, user_id, model, prompt_text, output_text, status, latency_ms, prompt_tokens, completion_tokens, cost_usd, flagged, error_message) ' .
                'VALUES (:shop_id, :user_id, :model, :prompt_text, :output_text, :status, :latency_ms, :prompt_tokens, :completion_tokens, :cost_usd, :flagged, :error_message)'
            );
            $insert->execute([
                ':shop_id' => $shopId,
                ':user_id' => (int)$authUser['id'],
                ':model' => $model,
                ':prompt_text' => $prompt,
                ':output_text' => $output,
                ':status' => $status,
                ':latency_ms' => $latency,
                ':prompt_tokens' => $promptTokens,
                ':completion_tokens' => $completionTokens,
                ':cost_usd' => $cost,
                ':flagged' => $flagged,
                ':error_message' => $errorMessage !== '' ? $errorMessage : null,
            ]);
            jsonResponse(['success' => true, 'data' => ['id' => (int)$pdo->lastInsertId()] ], 201);

        case 'ai_analytics':
            if ($method !== 'GET') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $shopId = (int)($input['shop_id'] ?? 0);
            $status = trim((string)($input['status'] ?? ''));
            $flaggedFilter = trim((string)($input['flagged'] ?? ''));
            $search = trim((string)($input['search'] ?? ''));
            $page = filter_var($input['page'] ?? 1, FILTER_VALIDATE_INT);
            $perPage = filter_var($input['per_page'] ?? 25, FILTER_VALIDATE_INT);
            if (
                $shopId <= 0 || ($status !== '' && !in_array($status, ['success', 'failed'], true))
                || ($flaggedFilter !== '' && !in_array($flaggedFilter, ['0', '1'], true))
                || strlen($search) > 100 || $page === false || $page < 1
                || $perPage === false || $perPage < 1 || $perPage > 100
            ) {
                jsonResponse(['success' => false, 'error' => 'Invalid analytics filters'], 400);
            }

            $summaryQuery = $pdo->prepare(
                'SELECT COUNT(*) AS total_queries, ' .
                'COALESCE(SUM(status = "success"), 0) AS successful_queries, ' .
                'COALESCE(SUM(status = "failed"), 0) AS failed_queries, ' .
                'COALESCE(SUM(flagged = 1), 0) AS flagged_queries, ' .
                'COALESCE(AVG(latency_ms), 0) AS average_latency_ms, ' .
                'COALESCE(SUM(prompt_tokens + completion_tokens), 0) AS total_tokens, ' .
                'COALESCE(SUM(cost_usd), 0) AS total_cost_usd ' .
                'FROM ai_query_logs WHERE shop_id = :shop_id'
            );
            $summaryQuery->execute([':shop_id' => $shopId]);
            $summary = $summaryQuery->fetch();
            $summary['total_queries'] = (int)$summary['total_queries'];
            $summary['successful_queries'] = (int)$summary['successful_queries'];
            $summary['failed_queries'] = (int)$summary['failed_queries'];
            $summary['flagged_queries'] = (int)$summary['flagged_queries'];
            $summary['average_latency_ms'] = (int)round((float)$summary['average_latency_ms']);
            $summary['total_tokens'] = (int)$summary['total_tokens'];
            $summary['total_cost_usd'] = (float)$summary['total_cost_usd'];

            $dailyQuery = $pdo->prepare(
                'SELECT DATE(created_at) AS query_date, COUNT(*) AS total_queries, ' .
                'COALESCE(SUM(status = "success"), 0) AS successful_queries, ' .
                'COALESCE(SUM(prompt_tokens + completion_tokens), 0) AS total_tokens ' .
                'FROM ai_query_logs WHERE shop_id = :shop_id AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) ' .
                'GROUP BY DATE(created_at) ORDER BY query_date ASC'
            );
            $dailyQuery->execute([':shop_id' => $shopId]);
            $dailyByDate = [];
            foreach ($dailyQuery->fetchAll() as $dailyRow) {
                $dailyByDate[$dailyRow['query_date']] = $dailyRow;
            }
            $daily = [];
            for ($daysAgo = 6; $daysAgo >= 0; $daysAgo--) {
                $queryDate = date('Y-m-d', strtotime('-' . $daysAgo . ' days'));
                $daily[] = $dailyByDate[$queryDate] ?? [
                    'query_date' => $queryDate,
                    'total_queries' => 0,
                    'successful_queries' => 0,
                    'total_tokens' => 0,
                ];
            }

            $conditions = ['shop_id = :shop_id'];
            $parameters = [':shop_id' => $shopId];
            if ($status !== '') {
                $conditions[] = 'status = :status';
                $parameters[':status'] = $status;
            }
            if ($flaggedFilter !== '') {
                $conditions[] = 'flagged = :flagged';
                $parameters[':flagged'] = (int)$flaggedFilter;
            }
            if ($search !== '') {
                $conditions[] = '(model LIKE :search_model OR prompt_text LIKE :search_prompt OR error_message LIKE :search_error)';
                $parameters[':search_model'] = '%' . $search . '%';
                $parameters[':search_prompt'] = '%' . $search . '%';
                $parameters[':search_error'] = '%' . $search . '%';
            }
            $where = implode(' AND ', $conditions);
            $countQuery = $pdo->prepare('SELECT COUNT(*) FROM ai_query_logs WHERE ' . $where);
            $countQuery->execute($parameters);
            $totalRows = (int)$countQuery->fetchColumn();
            $pageCount = max(1, (int)ceil($totalRows / $perPage));
            $page = min($page, $pageCount);
            $offset = ($page - 1) * $perPage;
            $logsQuery = $pdo->prepare(
                'SELECT id, model, prompt_text, output_text, status, latency_ms, prompt_tokens, completion_tokens, cost_usd, flagged, error_message, created_at ' .
                'FROM ai_query_logs WHERE ' . $where . ' ORDER BY created_at DESC, id DESC LIMIT :limit OFFSET :offset'
            );
            foreach ($parameters as $key => $value) {
                $logsQuery->bindValue($key, $value);
            }
            $logsQuery->bindValue(':limit', $perPage, PDO::PARAM_INT);
            $logsQuery->bindValue(':offset', $offset, PDO::PARAM_INT);
            $logsQuery->execute();

            jsonResponse(['success' => true, 'data' => [
                'summary' => $summary,
                'daily' => $daily,
                'logs' => $logsQuery->fetchAll(),
                'pagination' => ['page' => $page, 'per_page' => $perPage, 'total' => $totalRows, 'pages' => $pageCount],
            ]]);

        case 'dashboard':
            $shopId = (int)($input['shop_id'] ?? 1);
            $today = date('Y-m-d');
            $monthStart = date('Y-m-01');
            $trendStart = date('Y-m-d', strtotime('-13 days'));
            $expenseTrendStart = date('Y-m-d', strtotime('-6 days'));
            $permissions = userPermissions($authUser);
            $canSeeInventory = in_array('inventory', $permissions, true);
            $canSeeOnlineOrders = in_array('ecommerce', $permissions, true);
            $canSeeReceivables = in_array('receivables', $permissions, true) || in_array('customers', $permissions, true);
            $canSeePayables = in_array('payables', $permissions, true) || in_array('suppliers', $permissions, true);
            $canSeeExpenseDetails = in_array('expenses', $permissions, true)
                || in_array('accounting', $permissions, true)
                || in_array('reports', $permissions, true);
            $canSeeSalesDetails = in_array('pos', $permissions, true) || in_array('reports', $permissions, true);

            $salesSummary = $pdo->prepare(
                'SELECT COALESCE(SUM(s.total), 0) AS revenue, ' .
                'COALESCE(SUM(COALESCE((SELECT SUM(si.line_total - (si.qty * si.unit_cost)) FROM sale_items si WHERE si.sale_id = s.id), 0)), 0) AS gross_profit ' .
                'FROM sales s WHERE s.shop_id = :shop_id AND DATE(COALESCE(s.sale_date, s.created_at)) = :report_date'
            );
            $salesSummary->execute([':shop_id' => $shopId, ':report_date' => $today]);
            $todaySales = $salesSummary->fetch();
            $monthSalesQuery = $pdo->prepare(
                'SELECT COALESCE(SUM(s.total), 0) AS revenue, ' .
                'COALESCE(SUM(COALESCE((SELECT SUM(si.line_total - (si.qty * si.unit_cost)) FROM sale_items si WHERE si.sale_id = s.id), 0)), 0) AS gross_profit ' .
                'FROM sales s WHERE s.shop_id = :shop_id AND DATE(COALESCE(s.sale_date, s.created_at)) >= :month_start ' .
                'AND DATE(COALESCE(s.sale_date, s.created_at)) <= :report_date'
            );
            $monthSalesQuery->execute([':shop_id' => $shopId, ':month_start' => $monthStart, ':report_date' => $today]);
            $monthSales = $monthSalesQuery->fetch();
            $expenseSummary = $pdo->prepare(
                'SELECT COALESCE(SUM(amount), 0) AS total_expenses, ' .
                'COALESCE(SUM(CASE WHEN DATE(created_at) = :today THEN amount ELSE 0 END), 0) AS today_expenses, ' .
                'COALESCE(SUM(CASE WHEN DATE(created_at) >= :month_start AND DATE(created_at) <= :expense_today THEN amount ELSE 0 END), 0) AS month_expenses ' .
                'FROM expenses WHERE shop_id = :shop_id'
            );
            $expenseSummary->execute([
                ':today' => $today,
                ':month_start' => $monthStart,
                ':expense_today' => $today,
                ':shop_id' => $shopId,
            ]);
            $expenseTotals = $expenseSummary->fetch();
            $allTimeSalesQuery = $pdo->prepare('SELECT COALESCE(SUM(total), 0) FROM sales WHERE shop_id = :shop_id');
            $allTimeSalesQuery->execute([':shop_id' => $shopId]);
            $allTimeSales = (float)$allTimeSalesQuery->fetchColumn();
            $productCountQuery = $pdo->prepare('SELECT COUNT(*) FROM products WHERE shop_id = :shop_id');
            $productCountQuery->execute([':shop_id' => $shopId]);
            $productCount = (int)$productCountQuery->fetchColumn();
            $lowStockQuery = $pdo->prepare('SELECT COUNT(*) FROM products WHERE shop_id = :shop_id AND qty <= min_stock');
            $lowStockQuery->execute([':shop_id' => $shopId]);
            $lowStock = (int)$lowStockQuery->fetchColumn();
            $recentSalesQuery = $pdo->prepare('SELECT * FROM sales WHERE shop_id = :shop_id ORDER BY created_at DESC, id DESC LIMIT 5');
            $recentSalesQuery->execute([':shop_id' => $shopId]);
            $recentSales = $recentSalesQuery->fetchAll();

            $trendQuery = $pdo->prepare(
                'SELECT DATE(COALESCE(s.sale_date, s.created_at)) AS report_date, SUM(s.total) AS sales, ' .
                'SUM(COALESCE((SELECT SUM(si.line_total - (si.qty * si.unit_cost)) FROM sale_items si WHERE si.sale_id = s.id), 0)) AS gross_profit ' .
                'FROM sales s WHERE s.shop_id = :shop_id AND DATE(COALESCE(s.sale_date, s.created_at)) >= :start_date ' .
                'AND DATE(COALESCE(s.sale_date, s.created_at)) <= :end_date GROUP BY DATE(COALESCE(s.sale_date, s.created_at)) ORDER BY report_date ASC'
            );
            $salesTrend = [];
            if ($canSeeSalesDetails) {
                $trendQuery->execute([':shop_id' => $shopId, ':start_date' => $trendStart, ':end_date' => $today]);
                $salesTrend = $trendQuery->fetchAll();
            }
            $expenseTrendQuery = $pdo->prepare(
                'SELECT DATE(created_at) AS report_date, SUM(amount) AS expenses FROM expenses ' .
                'WHERE shop_id = :shop_id AND DATE(created_at) >= :start_date AND DATE(created_at) <= :end_date ' .
                'GROUP BY DATE(created_at) ORDER BY report_date ASC'
            );
            $expenseTrend = [];
            if ($canSeeExpenseDetails) {
                $expenseTrendQuery->execute([':shop_id' => $shopId, ':start_date' => $expenseTrendStart, ':end_date' => $today]);
                $expenseTrend = $expenseTrendQuery->fetchAll();
            }

            $topProducts = [];
            if ($canSeeSalesDetails) {
                $topProductsQuery = $pdo->prepare(
                    'SELECT p.id, p.name, SUM(si.qty) AS units_sold, SUM(si.line_total) AS sales_total ' .
                    'FROM sale_items si INNER JOIN sales s ON s.id = si.sale_id INNER JOIN products p ON p.id = si.product_id ' .
                    'WHERE s.shop_id = :shop_id AND p.shop_id = :product_shop_id ' .
                    'GROUP BY p.id, p.name ORDER BY units_sold DESC, p.name ASC LIMIT 5'
                );
                $topProductsQuery->execute([':shop_id' => $shopId, ':product_shop_id' => $shopId]);
                $topProducts = $topProductsQuery->fetchAll();
            }

            $lowStockProducts = [];
            $inventoryValue = null;
            if ($canSeeInventory) {
                $lowStockProductsQuery = $pdo->prepare(
                    'SELECT id, name, qty, min_stock FROM products WHERE shop_id = :shop_id AND qty <= min_stock ' .
                    'ORDER BY qty ASC, name ASC LIMIT 6'
                );
                $lowStockProductsQuery->execute([':shop_id' => $shopId]);
                $lowStockProducts = $lowStockProductsQuery->fetchAll();
                $inventoryValueQuery = $pdo->prepare('SELECT COALESCE(SUM(qty * cost), 0) FROM products WHERE shop_id = :shop_id');
                $inventoryValueQuery->execute([':shop_id' => $shopId]);
                $inventoryValue = (float)$inventoryValueQuery->fetchColumn();
            }

            $pendingOnlineOrders = null;
            if ($canSeeOnlineOrders) {
                $pendingOrdersQuery = $pdo->prepare('SELECT COUNT(*) FROM online_orders WHERE shop_id = :shop_id AND status = "pending"');
                $pendingOrdersQuery->execute([':shop_id' => $shopId]);
                $pendingOnlineOrders = (int)$pendingOrdersQuery->fetchColumn();
            }

            $customerReceivables = null;
            if ($canSeeReceivables) {
                $receivablesQuery = $pdo->prepare('SELECT COALESCE(SUM(debt), 0) FROM customers WHERE shop_id = :shop_id');
                $receivablesQuery->execute([':shop_id' => $shopId]);
                $customerReceivables = (float)$receivablesQuery->fetchColumn();
            }

            $supplierPayables = null;
            if ($canSeePayables) {
                $payablesQuery = $pdo->prepare('SELECT COALESCE(SUM(balance), 0) FROM suppliers WHERE shop_id = :shop_id');
                $payablesQuery->execute([':shop_id' => $shopId]);
                $supplierPayables = (float)$payablesQuery->fetchColumn();
            }

            $transactionQueries = [
                'SELECT "sale" AS type, s.id, COALESCE(s.invoice_no, CONCAT("SALE-", s.id)) AS reference, ' .
                '"Sales" AS description, s.total AS amount, COALESCE(s.sale_date, s.created_at) AS occurred_at ' .
                'FROM sales s WHERE s.shop_id = :sales_shop_id',
            ];
            $transactionParameters = [':sales_shop_id' => $shopId];
            if ($canSeeExpenseDetails) {
                $transactionQueries[] =
                    'SELECT "expense" AS type, e.id, e.category AS reference, e.description, e.amount, e.created_at AS occurred_at ' .
                    'FROM expenses e WHERE e.shop_id = :expenses_shop_id';
                $transactionParameters[':expenses_shop_id'] = $shopId;
            }
            if ($canSeePayables) {
                $transactionQueries[] =
                    'SELECT "purchase" AS type, MAX(p.id) AS id, ' .
                    'COALESCE(NULLIF(MAX(p.order_no), ""), CONCAT("PUR-", MAX(p.id))) AS reference, ' .
                    'COALESCE(NULLIF(MAX(p.invoice_no), ""), "Purchase") AS description, SUM(p.total) AS amount, MAX(p.purchased_at) AS occurred_at ' .
                    'FROM purchases p WHERE p.shop_id = :purchases_shop_id ' .
                    'GROUP BY COALESCE(NULLIF(p.order_no, ""), CONCAT("PUR-", p.id))';
                $transactionParameters[':purchases_shop_id'] = $shopId;
            }
            $transactionsQuery = $pdo->prepare(
                'SELECT * FROM (' . implode(' UNION ALL ', $transactionQueries) . ') recent_transactions ' .
                'ORDER BY occurred_at DESC, id DESC LIMIT 8'
            );
            $transactionsQuery->execute($transactionParameters);
            $recentTransactions = $transactionsQuery->fetchAll();

            jsonResponse([
                'success' => true,
                'data' => [
                    'shop_id' => $shopId,
                    'shop_is_active' => true,
                    'today_date' => $today,
                    'sales_revenue' => $allTimeSales,
                    'today_sales' => (float)$todaySales['revenue'],
                    'today_profit' => (float)$todaySales['gross_profit'] - (float)$expenseTotals['today_expenses'],
                    'month_sales' => (float)$monthSales['revenue'],
                    'month_profit' => (float)$monthSales['gross_profit'] - (float)$expenseTotals['month_expenses'],
                    'expenses' => (float)$expenseTotals['total_expenses'],
                    'products' => $productCount,
                    'low_stock' => $lowStock,
                    'recent_sales' => $recentSales,
                    'recent_transactions' => $recentTransactions,
                    'sales_trend' => $salesTrend,
                    'expense_trend' => $expenseTrend,
                    'top_products' => $topProducts,
                    'low_stock_products' => $lowStockProducts,
                    'inventory_value' => $inventoryValue,
                    'pending_online_orders' => $pendingOnlineOrders,
                    'customer_receivables' => $customerReceivables,
                    'supplier_payables' => $supplierPayables,
                    'permissions' => [
                        'inventory' => $canSeeInventory,
                        'online_orders' => $canSeeOnlineOrders,
                        'receivables' => $canSeeReceivables,
                        'payables' => $canSeePayables,
                        'expense_details' => $canSeeExpenseDetails,
                        'sales_details' => $canSeeSalesDetails,
                    ],
                ],
            ]);

        case 'shops':
            $shopColumns = 'id, name, owner_name, phone, status, starts_at, ends_at, created_at, ' .
                '(logo_path IS NOT NULL OR (logo_mime IS NOT NULL AND logo_data IS NOT NULL)) AS has_logo, ' .
                'is_active AS manual_is_active, ' .
                'CASE WHEN is_active = 1 AND (starts_at IS NULL OR starts_at <= CURRENT_TIMESTAMP) ' .
                'AND (ends_at IS NULL OR ends_at > CURRENT_TIMESTAMP) THEN 1 ELSE 0 END AS is_active, ' .
                'CASE WHEN starts_at > CURRENT_TIMESTAMP THEN 1 ELSE 0 END AS is_scheduled, ' .
                'CASE WHEN ends_at IS NOT NULL AND ends_at <= CURRENT_TIMESTAMP THEN 1 ELSE 0 END AS is_expired';
            if ($authUser['role'] === 'admin') {
                $rows = $pdo->query("SELECT {$shopColumns} FROM shops ORDER BY id ASC")->fetchAll();
            } else {
                $stmt = $pdo->prepare("SELECT {$shopColumns} FROM shops WHERE id = :shop_id");
                $stmt->execute([':shop_id' => (int)$authUser['shop_id']]);
                $rows = $stmt->fetchAll();
            }
            jsonResponse(['success' => true, 'data' => $rows]);

        case 'users':
            if ($authUser['role'] !== 'admin') {
                jsonResponse(['success' => false, 'error' => 'Administrator access required'], 403);
            }
            $rows = $pdo->query(
                'SELECT u.id, u.shop_id, u.name, u.email, u.role, u.permissions_json, u.is_active, u.created_at, s.name AS shop_name ' .
                'FROM users u JOIN shops s ON s.id = u.shop_id WHERE u.role NOT IN ("admin", "employee") ORDER BY u.name ASC'
            )->fetchAll();
            foreach ($rows as &$row) {
                $row['permissions'] = userPermissions($row);
                unset($row['permissions_json']);
            }
            unset($row);
            jsonResponse(['success' => true, 'data' => $rows]);

        case 'user_save':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            if ($authUser['role'] !== 'admin') {
                jsonResponse(['success' => false, 'error' => 'Administrator access required'], 403);
            }

            $userId = (int)($input['user_id'] ?? 0);
            $shopId = (int)($input['shop_id'] ?? 0);
            $name = trim((string)($input['name'] ?? ''));
            $email = strtolower(trim((string)($input['email'] ?? '')));
            $password = (string)($input['password'] ?? '');
            $isActive = (int)($input['is_active'] ?? 1) === 1 ? 1 : 0;
            $requestedPermissions = $input['permissions'] ?? [];
            if (is_string($requestedPermissions)) {
                $requestedPermissions = [$requestedPermissions];
            }
            $permissions = is_array($requestedPermissions)
                ? array_values(array_intersect(array_unique($requestedPermissions), array_diff(appModules(), ['admin', 'users'])))
                : [];

            if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $shopId <= 0 || count($permissions) === 0) {
                jsonResponse(['success' => false, 'error' => 'Enter a name, valid email, shop and at least one authority'], 400);
            }
            if ($userId === 0 && strlen($password) < 12) {
                jsonResponse(['success' => false, 'error' => 'Password must be at least 12 characters'], 400);
            }
            if ($userId > 0 && $password !== '' && strlen($password) < 12) {
                jsonResponse(['success' => false, 'error' => 'A new password must be at least 12 characters'], 400);
            }
            if ($userId === (int)$authUser['id'] || ($userId > 0 && $isActive === 0 && $userId === (int)$authUser['id'])) {
                jsonResponse(['success' => false, 'error' => 'You cannot modify or disable your own administrator account'], 400);
            }

            $shopCheck = $pdo->prepare('SELECT id FROM shops WHERE id = :id');
            $shopCheck->execute([':id' => $shopId]);
            if (!$shopCheck->fetchColumn()) {
                jsonResponse(['success' => false, 'error' => 'Shop not found'], 404);
            }

            $permissionsJson = json_encode($permissions, JSON_THROW_ON_ERROR);
            if ($userId === 0) {
                $stmt = $pdo->prepare('INSERT INTO users (shop_id, name, email, password_hash, role, permissions_json, is_active) VALUES (:shop_id, :name, :email, :password_hash, "shopkeeper", :permissions, :is_active)');
                $stmt->execute([
                    ':shop_id' => $shopId,
                    ':name' => $name,
                    ':email' => $email,
                    ':password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    ':permissions' => $permissionsJson,
                    ':is_active' => $isActive,
                ]);
                jsonResponse(['success' => true, 'data' => ['id' => (int)$pdo->lastInsertId()]]);
            }

            $existing = $pdo->prepare('SELECT id FROM users WHERE id = :id AND role <> "admin"');
            $existing->execute([':id' => $userId]);
            if (!$existing->fetchColumn()) {
                jsonResponse(['success' => false, 'error' => 'Shopkeeper account not found'], 404);
            }

            $sql = 'UPDATE users SET shop_id = :shop_id, name = :name, email = :email, permissions_json = :permissions, is_active = :is_active';
            $params = [':shop_id' => $shopId, ':name' => $name, ':email' => $email, ':permissions' => $permissionsJson, ':is_active' => $isActive, ':id' => $userId];
            if ($password !== '') {
                $sql .= ', password_hash = :password_hash';
                $params[':password_hash'] = password_hash($password, PASSWORD_DEFAULT);
            }
            $sql .= ' WHERE id = :id AND role <> "admin"';
            $pdo->prepare($sql)->execute($params);
            jsonResponse(['success' => true, 'data' => ['id' => $userId]]);

        case 'products':
            $shopId = (int)($input['shop_id'] ?? 1);
            $rows = $pdo->prepare(
                'SELECT p.*, t.name AS tax_name, t.rate AS tax_rate ' .
                'FROM products p LEFT JOIN taxes t ON t.id = p.tax_id AND t.shop_id = p.shop_id ' .
                'WHERE p.shop_id = :shop_id ORDER BY p.id ASC'
            );
            $rows->execute([':shop_id' => $shopId]);
            jsonResponse(['success' => true, 'data' => $rows->fetchAll()]);

        case 'categories':
            $shopId = (int)($input['shop_id'] ?? 1);
            $rows = $pdo->prepare(
                'SELECT c.id, c.name, COUNT(p.id) AS product_count ' .
                'FROM categories c LEFT JOIN products p ON p.shop_id = c.shop_id AND p.category = c.name ' .
                'WHERE c.shop_id = :shop_id GROUP BY c.id, c.name ORDER BY c.name ASC'
            );
            $rows->execute([':shop_id' => $shopId]);
            jsonResponse(['success' => true, 'data' => $rows->fetchAll()]);

        case 'suppliers':
            $shopId = (int)($input['shop_id'] ?? 1);
            $rows = $pdo->prepare('SELECT * FROM suppliers WHERE shop_id = :shop_id ORDER BY id ASC');
            $rows->execute([':shop_id' => $shopId]);
            jsonResponse(['success' => true, 'data' => $rows->fetchAll()]);

        case 'customers':
            $shopId = (int)($input['shop_id'] ?? 1);
            $rows = $pdo->prepare(
                'SELECT c.id, c.shop_id, c.name, c.phone, c.debt, c.created_at, ca.email, ' .
                'COALESCE(ca.account_status, "guest") AS account_status, ca.phone_verified_at, ca.last_login_at, ' .
                '(SELECT COUNT(*) FROM online_orders o WHERE o.shop_id = c.shop_id AND o.customer_id = c.id) AS online_order_count ' .
                'FROM customers c LEFT JOIN customer_accounts ca ON ca.customer_id = c.id AND ca.shop_id = c.shop_id ' .
                'WHERE c.shop_id = :shop_id ORDER BY c.name ASC, c.id ASC'
            );
            $rows->execute([':shop_id' => $shopId]);
            jsonResponse(['success' => true, 'data' => $rows->fetchAll()]);

        case 'customer_order_history':
            if ($method !== 'GET') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $shopId = (int)($input['shop_id'] ?? 1);
            $customerId = filter_var($input['customer_id'] ?? null, FILTER_VALIDATE_INT);
            if (!$customerId || $customerId < 1) {
                jsonResponse(['success' => false, 'error' => 'Choose a valid customer'], 400);
            }
            $customerExists = $pdo->prepare('SELECT id FROM customers WHERE id = :id AND shop_id = :shop_id LIMIT 1');
            $customerExists->execute([':id' => $customerId, ':shop_id' => $shopId]);
            if (!$customerExists->fetch()) {
                jsonResponse(['success' => false, 'error' => 'Customer was not found for this shop'], 404);
            }
            $ordersQuery = $pdo->prepare(
                'SELECT id, order_code, status, fulfillment_method, subtotal, tax_total, discount_amount, total, created_at ' .
                'FROM online_orders WHERE shop_id = :shop_id AND customer_id = :customer_id ' .
                'ORDER BY created_at DESC, id DESC LIMIT 100'
            );
            $ordersQuery->execute([':shop_id' => $shopId, ':customer_id' => $customerId]);
            $orders = $ordersQuery->fetchAll();
            $itemQuery = $pdo->prepare(
                'SELECT product_name, quantity, unit_price, line_total FROM online_order_items WHERE order_id = :order_id ORDER BY id ASC'
            );
            foreach ($orders as &$order) {
                $itemQuery->execute([':order_id' => (int)$order['id']]);
                $order['items'] = $itemQuery->fetchAll();
                foreach (['subtotal', 'tax_total', 'discount_amount', 'total'] as $amount) {
                    $order[$amount] = (float)$order[$amount];
                }
            }
            unset($order);
            jsonResponse(['success' => true, 'data' => $orders]);

        case 'customer_account_status':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            if (!in_array($authUser['role'], ['admin', 'shopkeeper'], true)) {
                jsonResponse(['success' => false, 'error' => 'Only administrators and shopkeepers can manage customer account access'], 403);
            }
            $shopId = (int)($input['shop_id'] ?? 1);
            $customerId = filter_var($input['customer_id'] ?? null, FILTER_VALIDATE_INT);
            $status = trim((string)($input['account_status'] ?? ''));
            if (!$customerId || $customerId < 1 || !in_array($status, ['active', 'disabled'], true)) {
                jsonResponse(['success' => false, 'error' => 'Choose a valid customer and account status'], 400);
            }
            $accountUpdate = $pdo->prepare(
                'UPDATE customer_accounts SET account_status = :account_status WHERE shop_id = :shop_id AND customer_id = :customer_id'
            );
            $accountUpdate->execute([
                ':account_status' => $status,
                ':shop_id' => $shopId,
                ':customer_id' => $customerId,
            ]);
            if ($accountUpdate->rowCount() === 0) {
                $accountExists = $pdo->prepare('SELECT 1 FROM customer_accounts WHERE shop_id = :shop_id AND customer_id = :customer_id');
                $accountExists->execute([':shop_id' => $shopId, ':customer_id' => $customerId]);
                if (!$accountExists->fetchColumn()) {
                    jsonResponse(['success' => false, 'error' => 'Registered customer account was not found'], 404);
                }
            }
            if ($status === 'disabled') {
                $pdo->prepare('DELETE FROM customer_remember_tokens WHERE shop_id = :shop_id AND customer_id = :customer_id')
                    ->execute([':shop_id' => $shopId, ':customer_id' => $customerId]);
            }
            jsonResponse(['success' => true, 'data' => ['customer_id' => $customerId, 'account_status' => $status]]);

        case 'receivables':
        case 'payables':
            $shopId = (int)($input['shop_id'] ?? 1);
            $partyType = $action === 'receivables' ? 'customer' : 'supplier';
            $table = $partyType === 'customer' ? 'customers' : 'suppliers';
            $balanceColumn = $partyType === 'customer' ? 'debt' : 'balance';
            $rows = $pdo->prepare(
                "SELECT p.id AS party_id, p.name, p.phone, p.{$balanceColumn} AS balance, " .
                "(SELECT COUNT(*) FROM party_account_entries e WHERE e.shop_id = p.shop_id AND e.party_type = :party_type AND e.party_id = p.id) AS entry_count " .
                "FROM {$table} p WHERE p.shop_id = :shop_id ORDER BY p.name ASC"
            );
            $rows->execute([':party_type' => $partyType, ':shop_id' => $shopId]);
            $parties = $rows->fetchAll();
            $entries = $pdo->prepare(
                'SELECT e.*, p.name AS party_name FROM party_account_entries e ' .
                "JOIN {$table} p ON p.id = e.party_id AND p.shop_id = e.shop_id " .
                'WHERE e.shop_id = :shop_id AND e.party_type = :party_type ORDER BY e.created_at DESC, e.id DESC LIMIT 100'
            );
            $entries->execute([':shop_id' => $shopId, ':party_type' => $partyType]);
            jsonResponse(['success' => true, 'data' => ['parties' => $parties, 'entries' => $entries->fetchAll()]]);

        case 'party_transaction':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }

            $shopId = (int)($input['shop_id'] ?? 1);
            $partyType = strtolower(trim((string)($input['party_type'] ?? '')));
            $partyId = (int)($input['party_id'] ?? 0);
            $entryType = strtolower(trim((string)($input['entry_type'] ?? '')));
            $amount = round((float)($input['amount'] ?? 0), 2);
            $description = trim((string)($input['description'] ?? ''));

            if (!in_array($partyType, ['customer', 'supplier'], true) || !in_array($entryType, ['charge', 'payment'], true) || $partyId <= 0 || $amount <= 0 || $description === '') {
                jsonResponse(['success' => false, 'error' => 'A valid party, transaction type, amount and description are required'], 400);
            }

            $table = $partyType === 'customer' ? 'customers' : 'suppliers';
            $balanceColumn = $partyType === 'customer' ? 'debt' : 'balance';
            $pdo->beginTransaction();
            try {
                $party = $pdo->prepare("SELECT {$balanceColumn} FROM {$table} WHERE id = :id AND shop_id = :shop_id FOR UPDATE");
                $party->execute([':id' => $partyId, ':shop_id' => $shopId]);
                $balance = $party->fetchColumn();
                if ($balance === false) {
                    $pdo->rollBack();
                    jsonResponse(['success' => false, 'error' => 'Account was not found for this shop'], 404);
                }

                if ($entryType === 'payment' && $amount > (float)$balance) {
                    $pdo->rollBack();
                    jsonResponse(['success' => false, 'error' => 'Payment cannot exceed the outstanding balance'], 400);
                }

                $delta = $entryType === 'charge' ? $amount : -$amount;
                $update = $pdo->prepare("UPDATE {$table} SET {$balanceColumn} = {$balanceColumn} + :delta WHERE id = :id AND shop_id = :shop_id");
                $update->execute([':delta' => $delta, ':id' => $partyId, ':shop_id' => $shopId]);
                $insert = $pdo->prepare('INSERT INTO party_account_entries (shop_id, party_type, party_id, entry_type, amount, description, reference_type, reference_id) VALUES (:shop_id, :party_type, :party_id, :entry_type, :amount, :description, :reference_type, :reference_id)');
                $insert->execute([
                    ':shop_id' => $shopId,
                    ':party_type' => $partyType,
                    ':party_id' => $partyId,
                    ':entry_type' => $entryType,
                    ':amount' => $amount,
                    ':description' => $description,
                    ':reference_type' => trim((string)($input['reference_type'] ?? '')) ?: null,
                    ':reference_id' => !empty($input['reference_id']) ? (int)$input['reference_id'] : null,
                ]);
                $entryId = (int)$pdo->lastInsertId();
                if ($partyType === 'customer') {
                    $lines = $entryType === 'charge'
                        ? [
                            ['account_key' => 'receivable', 'partner_type' => 'customer', 'partner_id' => $partyId, 'debit' => $amount, 'label' => $description],
                            ['account_key' => 'other_income', 'credit' => $amount, 'label' => $description],
                        ]
                        : [
                            ['account_key' => paymentAccountKey((string)($input['payment_method'] ?? 'Cash')), 'debit' => $amount, 'label' => $description],
                            ['account_key' => 'receivable', 'partner_type' => 'customer', 'partner_id' => $partyId, 'credit' => $amount, 'label' => $description],
                        ];
                } else {
                    $lines = $entryType === 'charge'
                        ? [
                            ['account_key' => 'operating_expense', 'debit' => $amount, 'label' => $description],
                            ['account_key' => 'payable', 'partner_type' => 'supplier', 'partner_id' => $partyId, 'credit' => $amount, 'label' => $description],
                        ]
                        : [
                            ['account_key' => 'payable', 'partner_type' => 'supplier', 'partner_id' => $partyId, 'debit' => $amount, 'label' => $description],
                            ['account_key' => paymentAccountKey((string)($input['payment_method'] ?? 'Cash')), 'credit' => $amount, 'label' => $description],
                        ];
                }
                $accountIds = ensureAccountingDefaults($pdo, $shopId);
                foreach ($lines as &$line) {
                    if (isset($line['account_key'])) {
                        $line['account_id'] = $accountIds[$line['account_key']];
                        unset($line['account_key']);
                    }
                }
                unset($line);
                postJournalEntry($pdo, $shopId, date('Y-m-d'), strtoupper($partyType), $description, $lines, 'party', $entryId, strtoupper($partyType) . '-' . $entryId);
                $pdo->commit();
                jsonResponse(['success' => true, 'data' => ['id' => $pdo->lastInsertId(), 'balance' => (float)$balance + $delta]]);
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $exception;
            }

        case 'employees':
            $shopId = (int)($input['shop_id'] ?? 1);
            $managerFilter = $authUser['role'] === 'admin' ? '' : ' AND (u.manager_id = :manager_id OR u.id IS NULL)';
            $rows = $pdo->prepare(
                'SELECT e.*, u.id AS account_id, u.email, u.is_active, u.permissions_json ' .
                'FROM employees e LEFT JOIN users u ON u.employee_id = e.id AND u.role = "employee" ' .
                'WHERE e.shop_id = :shop_id' . $managerFilter . ' ORDER BY e.id ASC'
            );
            $parameters = [':shop_id' => $shopId];
            if ($authUser['role'] !== 'admin') {
                $parameters[':manager_id'] = (int)$authUser['id'];
            }
            $rows->execute($parameters);
            $employees = $rows->fetchAll();
            foreach ($employees as &$employee) {
                $employee['permissions'] = $employee['account_id'] ? userPermissions([
                    'role' => 'employee',
                    'permissions_json' => $employee['permissions_json'],
                ]) : [];
                if ($authUser['role'] !== 'admin') {
                    $employee['permissions'] = array_values(array_intersect(
                        $employee['permissions'],
                        userPermissions($authUser)
                    ));
                }
                unset($employee['permissions_json']);
            }
            unset($employee);
            jsonResponse(['success' => true, 'data' => $employees]);

        case 'sales':
            $shopId = (int)($input['shop_id'] ?? 1);
            $rows = $pdo->prepare(
                'SELECT s.*, COALESCE(c.name, "Walk-in") AS customer_name ' .
                'FROM sales s LEFT JOIN customers c ON c.id = s.customer_id AND c.shop_id = s.shop_id ' .
                'WHERE s.shop_id = :shop_id ORDER BY s.created_at DESC, s.id DESC'
            );
            $rows->execute([':shop_id' => $shopId]);
            jsonResponse(['success' => true, 'data' => $rows->fetchAll()]);

        case 'online_orders':
            if ($method !== 'GET') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $shopId = (int)($input['shop_id'] ?? 1);
            $orderStatusFilter = trim((string)($input['status'] ?? ''));
            $orderSearchFilter = trim((string)($input['search'] ?? ''));
            $startRaw = trim((string)($input['start_date'] ?? ''));
            $endRaw = trim((string)($input['end_date'] ?? ''));
            $validOrderStatuses = ['pending', 'confirmed', 'preparing', 'ready', 'out_for_delivery', 'completed', 'cancelled'];
            $parseOrderDate = static function (string $value): ?DateTimeImmutable {
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)) {
                    return null;
                }
                $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
                $errors = DateTimeImmutable::getLastErrors();
                if (
                    !$date
                    || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
                    || $date->format('Y-m-d') !== $value
                ) {
                    return null;
                }
                return $date;
            };
            $startDate = $startRaw !== '' ? $parseOrderDate($startRaw) : null;
            $endDate = $endRaw !== '' ? $parseOrderDate($endRaw) : null;
            if (
                $shopId <= 0
                || ($orderStatusFilter !== '' && !in_array($orderStatusFilter, $validOrderStatuses, true))
                || mb_strlen($orderSearchFilter) > 100
                || (($startRaw !== '' || $endRaw !== '') && (!$startDate || !$endDate || $endDate < $startDate || $startDate->diff($endDate)->days > 365))
            ) {
                jsonResponse(['success' => false, 'error' => 'Choose valid online order filters and a date range of up to 366 days'], 400);
            }
            $orderConditions = ['shop_id = :shop_id'];
            $orderParameters = [':shop_id' => $shopId];
            if ($orderStatusFilter !== '') {
                $orderConditions[] = 'status = :status';
                $orderParameters[':status'] = $orderStatusFilter;
            }
            if ($orderSearchFilter !== '') {
                $orderConditions[] = '(order_code LIKE :search_code OR customer_name LIKE :search_name OR customer_phone LIKE :search_phone)';
                $searchPattern = '%' . $orderSearchFilter . '%';
                $orderParameters[':search_code'] = $searchPattern;
                $orderParameters[':search_name'] = $searchPattern;
                $orderParameters[':search_phone'] = $searchPattern;
            }
            if ($startDate && $endDate) {
                $orderConditions[] = 'created_at >= :start_at AND created_at < :end_at';
                $orderParameters[':start_at'] = $startDate->format('Y-m-d') . ' 00:00:00';
                $orderParameters[':end_at'] = $endDate->modify('+1 day')->format('Y-m-d') . ' 00:00:00';
            }
            $ordersQuery = $pdo->prepare(
                'SELECT id, order_code, customer_name, customer_phone, customer_email, fulfillment_method, ' .
                'delivery_address, payment_method, payment_number, customer_note, status, subtotal, tax_total, discount_amount, coupon_id, coupon_code, total, created_at ' .
                'FROM online_orders WHERE ' . implode(' AND ', $orderConditions) . ' ORDER BY created_at DESC, id DESC LIMIT 200'
            );
            $ordersQuery->execute($orderParameters);
            $orders = $ordersQuery->fetchAll();
            if ($orders !== []) {
                $orderIds = array_map(static fn(array $order): int => (int)$order['id'], $orders);
                $placeholders = [];
                $parameters = [];
                foreach ($orderIds as $index => $orderId) {
                    $placeholder = ':order_' . $index;
                    $placeholders[] = $placeholder;
                    $parameters[$placeholder] = $orderId;
                }
                $itemsQuery = $pdo->prepare(
                    'SELECT order_id, product_name, quantity, unit_price, variant_options, line_total, tax_amount ' .
                    'FROM online_order_items WHERE order_id IN (' . implode(', ', $placeholders) . ') ORDER BY id ASC'
                );
                $itemsQuery->execute($parameters);
                $itemsByOrder = [];
                foreach ($itemsQuery->fetchAll() as $item) {
                    $itemsByOrder[(int)$item['order_id']][] = $item;
                }
                foreach ($orders as &$order) {
                    $orderId = (int)$order['id'];
                    $order['items'] = $itemsByOrder[$orderId] ?? [];
                    $order['subtotal'] = (float)$order['subtotal'];
                    $order['tax_total'] = (float)$order['tax_total'];
                    $order['discount_amount'] = (float)$order['discount_amount'];
                    $order['total'] = (float)$order['total'];
                }
                unset($order);
            }
            jsonResponse(['success' => true, 'data' => $orders]);

        case 'ecommerce_dashboard':
            if ($method !== 'GET') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $shopId = (int)($input['shop_id'] ?? 1);
            $today = new DateTimeImmutable('today');
            $startRaw = trim((string)($input['start_date'] ?? $today->modify('-29 days')->format('Y-m-d')));
            $endRaw = trim((string)($input['end_date'] ?? $today->format('Y-m-d')));
            $parseDashboardDate = static function (string $value): ?DateTimeImmutable {
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)) {
                    return null;
                }
                $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
                $errors = DateTimeImmutable::getLastErrors();
                if (
                    !$date
                    || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
                    || $date->format('Y-m-d') !== $value
                ) {
                    return null;
                }
                return $date;
            };
            $startDate = $parseDashboardDate($startRaw);
            $endDate = $parseDashboardDate($endRaw);
            if (
                $shopId <= 0 || !$startDate || !$endDate || $endDate < $startDate
                || $startDate->diff($endDate)->days > 365
            ) {
                jsonResponse(['success' => false, 'error' => 'Choose a valid date range of up to 366 days'], 400);
            }
            $startAt = $startDate->format('Y-m-d') . ' 00:00:00';
            $endAt = $endDate->modify('+1 day')->format('Y-m-d') . ' 00:00:00';
            $rangeParameters = [
                ':shop_id' => $shopId,
                ':start_at' => $startAt,
                ':end_at' => $endAt,
            ];

            $summaryQuery = $pdo->prepare(
                'SELECT COUNT(*) AS total_orders, ' .
                'COALESCE(SUM(status = "pending"), 0) AS pending_orders, ' .
                'COALESCE(SUM(status = "confirmed"), 0) AS confirmed_orders, ' .
                'COALESCE(SUM(status = "completed"), 0) AS completed_orders, ' .
                'COALESCE(SUM(status = "cancelled"), 0) AS cancelled_orders, ' .
                'COALESCE(SUM(CASE WHEN status = "completed" THEN total ELSE 0 END), 0) AS completed_order_value ' .
                'FROM online_orders WHERE shop_id = :shop_id AND created_at >= :start_at AND created_at < :end_at'
            );
            $summaryQuery->execute($rangeParameters);
            $summary = $summaryQuery->fetch();
            foreach (['total_orders', 'pending_orders', 'confirmed_orders', 'completed_orders', 'cancelled_orders'] as $countKey) {
                $summary[$countKey] = (int)$summary[$countKey];
            }
            $summary['completed_order_value'] = (float)$summary['completed_order_value'];
            $summary['average_completed_order_value'] = $summary['completed_orders'] > 0
                ? round($summary['completed_order_value'] / $summary['completed_orders'], 2)
                : 0.0;

            $dailyQuery = $pdo->prepare(
                'SELECT DATE(created_at) AS order_date, COUNT(*) AS total_orders, ' .
                'COALESCE(SUM(status = "completed"), 0) AS completed_orders, ' .
                'COALESCE(SUM(CASE WHEN status = "completed" THEN total ELSE 0 END), 0) AS completed_order_value ' .
                'FROM online_orders WHERE shop_id = :shop_id AND created_at >= :start_at AND created_at < :end_at ' .
                'GROUP BY DATE(created_at) ORDER BY order_date ASC'
            );
            $dailyQuery->execute($rangeParameters);
            $dailyByDate = [];
            foreach ($dailyQuery->fetchAll() as $dailyRow) {
                $dailyByDate[(string)$dailyRow['order_date']] = $dailyRow;
            }
            $daily = [];
            for ($date = $startDate; $date <= $endDate; $date = $date->modify('+1 day')) {
                $dateKey = $date->format('Y-m-d');
                $day = $dailyByDate[$dateKey] ?? [
                    'order_date' => $dateKey,
                    'total_orders' => 0,
                    'completed_orders' => 0,
                    'completed_order_value' => 0,
                ];
                $day['total_orders'] = (int)$day['total_orders'];
                $day['completed_orders'] = (int)$day['completed_orders'];
                $day['completed_order_value'] = (float)$day['completed_order_value'];
                $daily[] = $day;
            }

            $bestSellersQuery = $pdo->prepare(
                'SELECT oi.product_id, oi.product_name, SUM(oi.quantity) AS units_sold, ' .
                'SUM(oi.line_total) AS order_value, COUNT(DISTINCT o.id) AS order_count ' .
                'FROM online_orders o JOIN online_order_items oi ON oi.order_id = o.id ' .
                'WHERE o.shop_id = :shop_id AND o.status = "completed" ' .
                'AND o.created_at >= :start_at AND o.created_at < :end_at ' .
                'GROUP BY oi.product_id, oi.product_name ORDER BY units_sold DESC, order_value DESC, oi.product_name ASC LIMIT 8'
            );
            $bestSellersQuery->execute($rangeParameters);
            $bestSellers = $bestSellersQuery->fetchAll();
            foreach ($bestSellers as &$bestSeller) {
                $bestSeller['product_id'] = $bestSeller['product_id'] !== null ? (int)$bestSeller['product_id'] : null;
                $bestSeller['units_sold'] = (int)$bestSeller['units_sold'];
                $bestSeller['order_value'] = (float)$bestSeller['order_value'];
                $bestSeller['order_count'] = (int)$bestSeller['order_count'];
            }
            unset($bestSeller);

            $recentOrdersQuery = $pdo->prepare(
                'SELECT id, order_code, customer_name, customer_phone, fulfillment_method, payment_method, status, total, created_at ' .
                'FROM online_orders WHERE shop_id = :shop_id AND created_at >= :start_at AND created_at < :end_at ' .
                'ORDER BY created_at DESC, id DESC LIMIT 10'
            );
            $recentOrdersQuery->execute($rangeParameters);
            $recentOrders = $recentOrdersQuery->fetchAll();
            foreach ($recentOrders as &$recentOrder) {
                $recentOrder['id'] = (int)$recentOrder['id'];
                $recentOrder['total'] = (float)$recentOrder['total'];
            }
            unset($recentOrder);

            jsonResponse(['success' => true, 'data' => [
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate->format('Y-m-d'),
                'summary' => $summary,
                'daily' => $daily,
                'best_sellers' => $bestSellers,
                'recent_orders' => $recentOrders,
            ]]);

        case 'online_order_update':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $shopId = (int)($input['shop_id'] ?? 1);
            $orderId = (int)($input['order_id'] ?? 0);
            $newStatus = trim((string)($input['status'] ?? ''));
            $allowedTransitions = [
                'pending' => ['confirmed', 'cancelled'],
                'confirmed' => ['preparing', 'cancelled'],
                'preparing' => ['ready', 'cancelled'],
                'ready' => ['out_for_delivery', 'completed', 'cancelled'],
                'out_for_delivery' => ['completed', 'cancelled'],
                'completed' => [],
                'cancelled' => [],
            ];
            if ($orderId <= 0 || !in_array($newStatus, ['confirmed', 'preparing', 'ready', 'out_for_delivery', 'completed', 'cancelled'], true)) {
                jsonResponse(['success' => false, 'error' => 'Choose a valid order status'], 400);
            }
            $pdo->beginTransaction();
            try {
                $statusQuery = $pdo->prepare('SELECT status, fulfillment_method FROM online_orders WHERE id = :id AND shop_id = :shop_id FOR UPDATE');
                $statusQuery->execute([':id' => $orderId, ':shop_id' => $shopId]);
                $currentOrder = $statusQuery->fetch();
                if (!$currentOrder) {
                    $pdo->rollBack();
                    jsonResponse(['success' => false, 'error' => 'Online order not found'], 404);
                }
                $currentStatus = (string)$currentOrder['status'];
                if ($newStatus === 'out_for_delivery' && $currentOrder['fulfillment_method'] !== 'delivery') {
                    $pdo->rollBack();
                    jsonResponse(['success' => false, 'error' => 'Only delivery orders can be marked out for delivery'], 400);
                }
                if (!in_array($newStatus, $allowedTransitions[$currentStatus] ?? [], true)) {
                    $pdo->rollBack();
                    jsonResponse(['success' => false, 'error' => 'This order cannot move from ' . str_replace('_', ' ', $currentStatus) . ' to ' . str_replace('_', ' ', $newStatus)], 400);
                }
                $updateOrder = $pdo->prepare('UPDATE online_orders SET status = :status WHERE id = :id AND shop_id = :shop_id');
                $updateOrder->execute([':status' => $newStatus, ':id' => $orderId, ':shop_id' => $shopId]);
                $pdo->commit();
                jsonResponse(['success' => true, 'data' => ['id' => $orderId, 'status' => $newStatus]]);
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $exception;
            }

        case 'sale_details':
            $shopId = (int)($input['shop_id'] ?? 1);
            $saleId = (int)($input['sale_id'] ?? 0);
            if ($saleId <= 0) {
                jsonResponse(['success' => false, 'error' => 'A valid sale ID is required'], 400);
            }

            $saleQuery = $pdo->prepare(
                'SELECT s.*, COALESCE(c.name, "Walk-in") AS customer_name, sh.name AS shop_name, ' .
                'sh.phone AS shop_phone ' .
                'FROM sales s LEFT JOIN customers c ON c.id = s.customer_id AND c.shop_id = s.shop_id ' .
                'JOIN shops sh ON sh.id = s.shop_id ' .
                'WHERE s.id = :sale_id AND s.shop_id = :shop_id LIMIT 1'
            );
            $saleQuery->execute([':sale_id' => $saleId, ':shop_id' => $shopId]);
            $sale = $saleQuery->fetch();
            if (!$sale) {
                jsonResponse(['success' => false, 'error' => 'Sale not found'], 404);
            }

            $itemsQuery = $pdo->prepare(
                'SELECT si.id, si.product_id, p.name AS product_name, si.qty, si.unit_type, si.unit_price, si.line_total ' .
                'FROM sale_items si JOIN products p ON p.id = si.product_id ' .
                'WHERE si.sale_id = :sale_id ORDER BY si.id ASC'
            );
            $itemsQuery->execute([':sale_id' => $saleId]);
            jsonResponse(['success' => true, 'data' => ['sale' => $sale, 'items' => $itemsQuery->fetchAll()]]);

        case 'sale_customer_update':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }

            $shopId = (int)($input['shop_id'] ?? 1);
            $saleId = (int)($input['sale_id'] ?? 0);
            $customerValue = $input['customer_id'] ?? null;
            $customerId = $customerValue === null || $customerValue === '' ? null : (int)$customerValue;
            if ($saleId <= 0 || ($customerId !== null && $customerId <= 0)) {
                jsonResponse(['success' => false, 'error' => 'Choose a valid customer'], 400);
            }

            $pdo->beginTransaction();
            try {
                $saleQuery = $pdo->prepare(
                    'SELECT customer_id, payment_method, total FROM sales ' .
                    'WHERE id = :sale_id AND shop_id = :shop_id FOR UPDATE'
                );
                $saleQuery->execute([':sale_id' => $saleId, ':shop_id' => $shopId]);
                $sale = $saleQuery->fetch();
                if (!$sale) {
                    $pdo->rollBack();
                    jsonResponse(['success' => false, 'error' => 'Sale not found'], 404);
                }

                $oldCustomerId = $sale['customer_id'] === null ? null : (int)$sale['customer_id'];
                $isCreditSale = strcasecmp((string)$sale['payment_method'], 'Credit') === 0;
                $total = (float)$sale['total'];
                if ($isCreditSale && $customerId === null) {
                    $pdo->rollBack();
                    jsonResponse(['success' => false, 'error' => 'A credit sale must remain assigned to a customer'], 400);
                }
                if ($oldCustomerId === $customerId) {
                    $pdo->commit();
                    jsonResponse(['success' => true, 'data' => ['sale_id' => $saleId, 'customer_id' => $customerId]]);
                }

                $customerDebts = [];
                $customerIdsToLock = array_values(array_unique(array_filter([$oldCustomerId, $customerId], static fn(?int $id): bool => $id !== null)));
                sort($customerIdsToLock, SORT_NUMERIC);
                $lockCustomer = $pdo->prepare('SELECT id, debt FROM customers WHERE id = :customer_id AND shop_id = :shop_id FOR UPDATE');
                foreach ($customerIdsToLock as $lockedCustomerId) {
                    $lockCustomer->execute([':customer_id' => $lockedCustomerId, ':shop_id' => $shopId]);
                    $lockedCustomer = $lockCustomer->fetch();
                    if (!$lockedCustomer) {
                        $pdo->rollBack();
                        jsonResponse(['success' => false, 'error' => 'Customer was not found for this shop'], 404);
                    }
                    $customerDebts[(int)$lockedCustomer['id']] = (float)$lockedCustomer['debt'];
                }

                if ($isCreditSale && $oldCustomerId !== null && $customerDebts[$oldCustomerId] < $total) {
                    $pdo->rollBack();
                    jsonResponse(['success' => false, 'error' => 'This credit sale has payments or credits applied. Reconcile the customer balance before changing the invoice customer.'], 400);
                }

                if ($isCreditSale && $total > 0) {
                    $reconciledQuery = $pdo->prepare(
                        'SELECT COUNT(*) FROM journal_reconciliations r ' .
                        'JOIN journal_lines l ON l.id IN (r.debit_line_id, r.credit_line_id) ' .
                        'JOIN journal_entries j ON j.id = l.journal_entry_id ' .
                        'WHERE j.shop_id = :shop_id AND j.source_type = "sale" AND j.source_id = :sale_id'
                    );
                    $reconciledQuery->execute([':shop_id' => $shopId, ':sale_id' => $saleId]);
                    if ((int)$reconciledQuery->fetchColumn() > 0) {
                        $pdo->rollBack();
                        jsonResponse(['success' => false, 'error' => 'This credit sale has reconciled accounting entries and its customer cannot be changed.'], 409);
                    }

                    $chargeQuery = $pdo->prepare(
                        'SELECT id, party_id, amount FROM party_account_entries WHERE shop_id = :shop_id ' .
                        'AND party_type = "customer" AND entry_type = "charge" AND reference_type = "sale" AND reference_id = :sale_id'
                    );
                    $chargeQuery->execute([':shop_id' => $shopId, ':sale_id' => $saleId]);
                    $charges = $chargeQuery->fetchAll();
                    if (count($charges) !== 1 || (int)$charges[0]['party_id'] !== $oldCustomerId || abs((float)$charges[0]['amount'] - $total) >= 0.01) {
                        throw new RuntimeException('The credit sale does not have exactly one matching customer-account charge; customer was not changed.');
                    }

                    if ($oldCustomerId !== null) {
                        $pdo->prepare('UPDATE customers SET debt = debt - :amount WHERE id = :customer_id AND shop_id = :shop_id')
                            ->execute([':amount' => $total, ':customer_id' => $oldCustomerId, ':shop_id' => $shopId]);
                    }
                    if ($customerId !== null) {
                        $pdo->prepare('UPDATE customers SET debt = debt + :amount WHERE id = :customer_id AND shop_id = :shop_id')
                            ->execute([':amount' => $total, ':customer_id' => $customerId, ':shop_id' => $shopId]);
                    }
                    $pdo->prepare('UPDATE party_account_entries SET party_id = :customer_id WHERE id = :entry_id AND shop_id = :shop_id')
                        ->execute([
                            ':customer_id' => $customerId,
                            ':entry_id' => (int)$charges[0]['id'],
                            ':shop_id' => $shopId,
                        ]);
                    $journalLineUpdate = $pdo->prepare(
                        'UPDATE journal_lines jl JOIN journal_entries je ON je.id = jl.journal_entry_id ' .
                        'SET jl.partner_id = :customer_id ' .
                        'WHERE je.shop_id = :entry_shop_id AND je.source_type = "sale" AND je.source_id = :sale_id ' .
                        'AND jl.shop_id = :line_shop_id AND jl.partner_type = "customer"'
                    );
                    $journalLineUpdate->execute([
                        ':customer_id' => $customerId,
                        ':entry_shop_id' => $shopId,
                        ':sale_id' => $saleId,
                        ':line_shop_id' => $shopId,
                    ]);
                    if ($journalLineUpdate->rowCount() !== 1) {
                        throw new RuntimeException('The credit sale does not have exactly one matching receivable-account line; customer was not changed.');
                    }
                }

                $updateSale = $pdo->prepare('UPDATE sales SET customer_id = :customer_id WHERE id = :sale_id AND shop_id = :shop_id');
                $updateSale->execute([
                    ':customer_id' => $customerId,
                    ':sale_id' => $saleId,
                    ':shop_id' => $shopId,
                ]);
                if ($isCreditSale && $total > 0) {
                    if ($oldCustomerId !== null) {
                        reconcilePartnerJournalLines($pdo, $shopId, 'customer', $oldCustomerId);
                    }
                    if ($customerId !== null) {
                        reconcilePartnerJournalLines($pdo, $shopId, 'customer', $customerId);
                    }
                }
                $pdo->commit();
                jsonResponse(['success' => true, 'data' => ['sale_id' => $saleId, 'customer_id' => $customerId]]);
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $exception;
            }

        case 'sale_item_quantity_update':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }

            $shopId = (int)($input['shop_id'] ?? 1);
            $saleId = (int)($input['sale_id'] ?? 0);
            $submittedItems = $input['items'] ?? null;
            $legacySingleItem = $submittedItems === null;
            if ($legacySingleItem) {
                $submittedItems = [[
                    'item_id' => $input['item_id'] ?? null,
                    'qty' => $input['qty'] ?? null,
                    'unit_type' => $input['unit_type'] ?? null,
                ]];
            }
            if (!is_array($submittedItems) || !$submittedItems || count($submittedItems) > 500) {
                jsonResponse(['success' => false, 'error' => 'Submit one or more invoice items to update'], 400);
            }
            $requestedItems = [];
            foreach ($submittedItems as $submittedItem) {
                if (!is_array($submittedItem)) {
                    jsonResponse(['success' => false, 'error' => 'Each invoice item must include a valid quantity and unit'], 400);
                }
                $itemId = filter_var($submittedItem['item_id'] ?? null, FILTER_VALIDATE_INT);
                $quantityValue = is_int($submittedItem['qty'] ?? null) || is_string($submittedItem['qty'] ?? null)
                    ? trim((string)$submittedItem['qty'])
                    : '';
                $unitValue = $submittedItem['unit_type'] ?? null;
                if ($unitValue !== null && !is_string($unitValue)) {
                    jsonResponse(['success' => false, 'error' => 'Choose PCS, DOZ, or CTN as the unit'], 400);
                }
                $requestedUnitType = is_string($unitValue) ? strtoupper(trim($unitValue)) : null;
                if (
                    !$itemId || $itemId <= 0 || !preg_match('/^\d{1,9}$/D', $quantityValue)
                    || (int)$quantityValue <= 0
                    || ($requestedUnitType === null && !$legacySingleItem)
                    || ($requestedUnitType !== null && !in_array($requestedUnitType, ['PCS', 'DOZ', 'CTN'], true))
                    || isset($requestedItems[$itemId])
                ) {
                    jsonResponse(['success' => false, 'error' => 'Enter a valid quantity and choose PCS, DOZ, or CTN for each item'], 400);
                }
                $requestedItems[$itemId] = ['qty' => (int)$quantityValue, 'unit_type' => $requestedUnitType];
            }
            if ($saleId <= 0) {
                jsonResponse(['success' => false, 'error' => 'A valid sale ID is required'], 400);
            }

            $pdo->beginTransaction();
            try {
                $saleQuery = $pdo->prepare(
                    'SELECT customer_id, payment_method, total FROM sales ' .
                    'WHERE id = :sale_id AND shop_id = :shop_id FOR UPDATE'
                );
                $saleQuery->execute([':sale_id' => $saleId, ':shop_id' => $shopId]);
                $sale = $saleQuery->fetch();
                if (!$sale) {
                    $pdo->rollBack();
                    jsonResponse(['success' => false, 'error' => 'Sale not found'], 404);
                }

                $itemQuery = $pdo->prepare(
                    'SELECT id, product_id, qty, unit_type, unit_price, unit_cost, line_total, tax_id, tax_amount ' .
                    'FROM sale_items WHERE sale_id = :sale_id ORDER BY id ASC FOR UPDATE'
                );
                $itemQuery->execute([':sale_id' => $saleId]);
                $saleItems = [];
                foreach ($itemQuery->fetchAll() as $saleItem) {
                    $saleItems[(int)$saleItem['id']] = $saleItem;
                }
                if (array_diff_key($requestedItems, $saleItems)) {
                    $pdo->rollBack();
                    jsonResponse(['success' => false, 'error' => 'One or more invoice items were not found'], 404);
                }
                $changedItems = [];
                $hasQuantityChange = false;
                foreach ($requestedItems as $itemId => $requestedItem) {
                    $item = $saleItems[$itemId];
                    $oldQuantity = (int)$item['qty'];
                    $newQuantity = $requestedItem['qty'];
                    $oldUnitType = strtoupper((string)$item['unit_type']);
                    $newUnitType = $requestedItem['unit_type'] ?? $oldUnitType;
                    if ($newQuantity === $oldQuantity && $newUnitType === $oldUnitType) {
                        continue;
                    }
                    $changedItems[$itemId] = [
                        'item' => $item,
                        'qty' => $newQuantity,
                        'unit_type' => $newUnitType,
                    ];
                    $hasQuantityChange = $hasQuantityChange || $newQuantity !== $oldQuantity;
                }
                if (!$changedItems) {
                    $pdo->commit();
                    jsonResponse(['success' => true, 'data' => ['sale_id' => $saleId, 'updated_items' => 0, 'total' => (float)$sale['total']]]);
                }

                if ($hasQuantityChange) {
                    $reconciledQuery = $pdo->prepare(
                    'SELECT COUNT(*) FROM journal_reconciliations r ' .
                    'JOIN journal_lines l ON l.id IN (r.debit_line_id, r.credit_line_id) ' .
                    'JOIN journal_entries j ON j.id = l.journal_entry_id ' .
                    'WHERE j.shop_id = :shop_id AND j.source_type = "sale" AND j.source_id = :sale_id'
                    );
                    $reconciledQuery->execute([':shop_id' => $shopId, ':sale_id' => $saleId]);
                    if ((int)$reconciledQuery->fetchColumn() > 0) {
                        $pdo->rollBack();
                        jsonResponse(['success' => false, 'error' => 'This sale has reconciled accounting entries and its quantity cannot be changed.'], 409);
                    }
                }

                foreach ($changedItems as $itemId => $change) {
                    $item = $change['item'];
                    $newQuantity = $change['qty'];
                    $newUnitType = $change['unit_type'];
                    $oldQuantity = (int)$item['qty'];
                    $quantityChange = $newQuantity - $oldQuantity;
                    if ($quantityChange === 0) {
                        $pdo->prepare('UPDATE sale_items SET unit_type = :unit_type WHERE id = :item_id AND sale_id = :sale_id')
                            ->execute([
                                ':unit_type' => $newUnitType,
                                ':item_id' => $itemId,
                                ':sale_id' => $saleId,
                            ]);
                        continue;
                    }
                    $newLineTotal = round($newQuantity * (float)$item['unit_price'], 2);
                    $newTaxAmount = (float)$item['line_total'] > 0
                        ? round((float)$item['tax_amount'] * $newLineTotal / (float)$item['line_total'], 2)
                        : 0.0;
                    $pdo->prepare(
                        'UPDATE sale_items SET qty = :qty, unit_type = :unit_type, line_total = :line_total, tax_amount = :tax_amount ' .
                        'WHERE id = :item_id AND sale_id = :sale_id'
                    )->execute([
                        ':qty' => $newQuantity,
                        ':unit_type' => $newUnitType,
                        ':line_total' => $newLineTotal,
                        ':tax_amount' => $newTaxAmount,
                        ':item_id' => $itemId,
                        ':sale_id' => $saleId,
                    ]);
                    $productQuery = $pdo->prepare(
                        'SELECT qty FROM products WHERE id = :product_id AND shop_id = :shop_id FOR UPDATE'
                    );
                    $productQuery->execute([':product_id' => (int)$item['product_id'], ':shop_id' => $shopId]);
                    if (!$productQuery->fetch()) {
                        $pdo->rollBack();
                        jsonResponse(['success' => false, 'error' => 'Product was not found for this shop'], 404);
                    }
                    $pdo->prepare('UPDATE products SET qty = qty - :quantity_change WHERE id = :product_id AND shop_id = :shop_id')
                        ->execute([
                            ':quantity_change' => $quantityChange,
                            ':product_id' => (int)$item['product_id'],
                            ':shop_id' => $shopId,
                        ]);
                    $pdo->prepare(
                        'INSERT INTO stock_movements (shop_id, product_id, movement_type, qty, note) ' .
                        'VALUES (:shop_id, :product_id, "Sale Qty Adjustment", :qty, :note)'
                    )->execute([
                        ':shop_id' => $shopId,
                        ':product_id' => (int)$item['product_id'],
                        ':qty' => -$quantityChange,
                        ':note' => 'Invoice quantity adjustment #' . $saleId,
                    ]);
                }

                if (!$hasQuantityChange) {
                    $pdo->commit();
                    jsonResponse(['success' => true, 'data' => ['sale_id' => $saleId, 'updated_items' => count($changedItems), 'total' => (float)$sale['total']]]);
                }
                $totalsQuery = $pdo->prepare(
                    'SELECT COALESCE(SUM(line_total), 0) AS subtotal, COALESCE(SUM(tax_amount), 0) AS tax_total, ' .
                    'COALESCE(SUM(qty * unit_cost), 0) AS cost_total FROM sale_items WHERE sale_id = :sale_id'
                );
                $totalsQuery->execute([':sale_id' => $saleId]);
                $totals = $totalsQuery->fetch();
                $newTotal = round((float)$totals['subtotal'] + (float)$totals['tax_total'], 2);
                $oldTotal = (float)$sale['total'];
                $isCreditSale = strcasecmp((string)$sale['payment_method'], 'Credit') === 0;

                if ($isCreditSale) {
                    $customerId = (int)($sale['customer_id'] ?? 0);
                    $customerQuery = $pdo->prepare('SELECT debt FROM customers WHERE id = :customer_id AND shop_id = :shop_id FOR UPDATE');
                    $customerQuery->execute([':customer_id' => $customerId, ':shop_id' => $shopId]);
                    $customerDebt = $customerQuery->fetchColumn();
                    if ($customerDebt === false) {
                        $pdo->rollBack();
                        jsonResponse(['success' => false, 'error' => 'Invoice customer was not found for this shop'], 404);
                    }
                    $debtChange = round($newTotal - $oldTotal, 2);
                    if ($debtChange < 0 && (float)$customerDebt < abs($debtChange)) {
                        $pdo->rollBack();
                        jsonResponse(['success' => false, 'error' => 'The customer balance is too low to reduce this credit invoice by that amount'], 409);
                    }
                    $chargeQuery = $pdo->prepare(
                        'SELECT id, amount, party_id FROM party_account_entries WHERE shop_id = :shop_id AND party_type = "customer" ' .
                        'AND entry_type = "charge" AND reference_type = "sale" AND reference_id = :sale_id'
                    );
                    $chargeQuery->execute([':shop_id' => $shopId, ':sale_id' => $saleId]);
                    $charges = $chargeQuery->fetchAll();
                    if (count($charges) !== 1 || (int)$charges[0]['party_id'] !== $customerId || abs((float)$charges[0]['amount'] - $oldTotal) >= 0.01) {
                        throw new RuntimeException('The credit sale does not have exactly one customer-account charge; quantity was not changed.');
                    }
                    $pdo->prepare('UPDATE customers SET debt = debt + :debt_change WHERE id = :customer_id AND shop_id = :shop_id')
                        ->execute([':debt_change' => $debtChange, ':customer_id' => $customerId, ':shop_id' => $shopId]);
                    $pdo->prepare('UPDATE party_account_entries SET amount = :amount WHERE id = :entry_id AND shop_id = :shop_id')
                        ->execute([':amount' => $newTotal, ':entry_id' => (int)$charges[0]['id'], ':shop_id' => $shopId]);
                }

                $journalQuery = $pdo->prepare(
                    'SELECT id FROM journal_entries WHERE shop_id = :shop_id AND source_type = "sale" AND source_id = :sale_id FOR UPDATE'
                );
                $journalQuery->execute([':shop_id' => $shopId, ':sale_id' => $saleId]);
                $journalId = $journalQuery->fetchColumn();
                if ($journalId === false) {
                    throw new RuntimeException('The sale has no accounting entry; its quantity was not changed.');
                }
                $journalLinesQuery = $pdo->prepare(
                    'SELECT id, account_id, label, debit, credit, tax_id FROM journal_lines ' .
                    'WHERE journal_entry_id = :journal_id AND shop_id = :shop_id FOR UPDATE'
                );
                $journalLinesQuery->execute([':journal_id' => (int)$journalId, ':shop_id' => $shopId]);
                $journalLines = $journalLinesQuery->fetchAll();
                $settlementLine = null;
                $revenueLine = null;
                $cogsLine = null;
                $inventoryLine = null;
                $taxLines = [];
                foreach ($journalLines as $journalLine) {
                    $label = (string)$journalLine['label'];
                    if (in_array($label, ['Credit sale', 'Migrated sale'], true) || preg_match('/^(Cash|Mobile Money|EVC Plus) sale$/D', $label)) {
                        $settlementLine = $journalLine;
                    } elseif ($label === 'Sales revenue') {
                        $revenueLine = $journalLine;
                    } elseif ($label === 'Cost of goods sold') {
                        $cogsLine = $journalLine;
                    } elseif ($label === 'Inventory relieved') {
                        $inventoryLine = $journalLine;
                    } elseif ($journalLine['tax_id'] !== null) {
                        $taxId = (int)$journalLine['tax_id'];
                        if (isset($taxLines[$taxId])) {
                            throw new RuntimeException('The sale has duplicate tax-account lines; quantity was not changed.');
                        }
                        $taxLines[$taxId] = $journalLine;
                    }
                }
                if (!$settlementLine) {
                    throw new RuntimeException('The sale accounting entry is incomplete; its quantity was not changed.');
                }
                if ((float)$totals['subtotal'] > 0 && !$revenueLine) {
                    throw new RuntimeException('The sale revenue entry is incomplete; its quantity was not changed.');
                }
                if ((float)$totals['cost_total'] > 0 && (!$cogsLine || !$inventoryLine)) {
                    throw new RuntimeException('The sale inventory accounting entry is incomplete; its quantity was not changed.');
                }
                if ($settlementLine) {
                    $pdo->prepare('UPDATE journal_lines SET debit = :amount WHERE id = :line_id AND shop_id = :shop_id')
                        ->execute([':amount' => $newTotal, ':line_id' => (int)$settlementLine['id'], ':shop_id' => $shopId]);
                }
                if ($revenueLine) {
                    $pdo->prepare('UPDATE journal_lines SET credit = :amount WHERE id = :line_id AND shop_id = :shop_id')
                        ->execute([':amount' => (float)$totals['subtotal'], ':line_id' => (int)$revenueLine['id'], ':shop_id' => $shopId]);
                }
                $taxTotalsQuery = $pdo->prepare(
                    'SELECT si.tax_id, SUM(si.tax_amount) AS tax_total, t.name AS tax_name, t.sales_account_id ' .
                    'FROM sale_items si LEFT JOIN taxes t ON t.id = si.tax_id AND t.shop_id = :shop_id ' .
                    'WHERE si.sale_id = :sale_id AND si.tax_id IS NOT NULL GROUP BY si.tax_id, t.name, t.sales_account_id'
                );
                $taxTotalsQuery->execute([':shop_id' => $shopId, ':sale_id' => $saleId]);
                $updatedTaxIds = [];
                foreach ($taxTotalsQuery->fetchAll() as $taxTotal) {
                    $taxId = (int)$taxTotal['tax_id'];
                    $taxAmount = round((float)$taxTotal['tax_total'], 2);
                    $taxLine = $taxLines[$taxId] ?? null;
                    if ($taxAmount <= 0) {
                        if ($taxLine) {
                            $pdo->prepare('DELETE FROM journal_lines WHERE id = :line_id AND shop_id = :shop_id')
                                ->execute([':line_id' => (int)$taxLine['id'], ':shop_id' => $shopId]);
                        }
                        $updatedTaxIds[$taxId] = true;
                        continue;
                    }
                    if ($taxLine) {
                        $pdo->prepare('UPDATE journal_lines SET credit = :amount WHERE id = :line_id AND shop_id = :shop_id')
                            ->execute([':amount' => $taxAmount, ':line_id' => (int)$taxLine['id'], ':shop_id' => $shopId]);
                    } else {
                        $taxAccountId = (int)($taxTotal['sales_account_id'] ?? 0);
                        $taxAccountCheck = $pdo->prepare('SELECT id FROM accounts WHERE id = :account_id AND shop_id = :shop_id');
                        $taxAccountCheck->execute([':account_id' => $taxAccountId, ':shop_id' => $shopId]);
                        if ($taxAccountId <= 0 || !$taxAccountCheck->fetchColumn() || !$taxTotal['tax_name']) {
                            throw new RuntimeException('A tax account is missing for this invoice; quantity was not changed.');
                        }
                        $pdo->prepare(
                            'INSERT INTO journal_lines (journal_entry_id, shop_id, account_id, partner_type, partner_id, label, debit, credit, tax_id) ' .
                            'VALUES (:journal_id, :shop_id, :account_id, NULL, NULL, :label, 0, :amount, :tax_id)'
                        )->execute([
                            ':journal_id' => (int)$journalId,
                            ':shop_id' => $shopId,
                            ':account_id' => $taxAccountId,
                            ':label' => (string)$taxTotal['tax_name'],
                            ':amount' => $taxAmount,
                            ':tax_id' => $taxId,
                        ]);
                    }
                    $updatedTaxIds[$taxId] = true;
                }
                foreach ($taxLines as $taxId => $taxLine) {
                    if (!isset($updatedTaxIds[$taxId])) {
                        $pdo->prepare('DELETE FROM journal_lines WHERE id = :line_id AND shop_id = :shop_id')
                            ->execute([':line_id' => (int)$taxLine['id'], ':shop_id' => $shopId]);
                    }
                }
                if ($cogsLine && $inventoryLine) {
                    $costTotal = round((float)$totals['cost_total'], 2);
                    $pdo->prepare('UPDATE journal_lines SET debit = :amount WHERE id = :line_id AND shop_id = :shop_id')
                        ->execute([':amount' => $costTotal, ':line_id' => (int)$cogsLine['id'], ':shop_id' => $shopId]);
                    $pdo->prepare('UPDATE journal_lines SET credit = :amount WHERE id = :line_id AND shop_id = :shop_id')
                        ->execute([':amount' => $costTotal, ':line_id' => (int)$inventoryLine['id'], ':shop_id' => $shopId]);
                }
                $journalBalanceQuery = $pdo->prepare(
                    'SELECT COALESCE(SUM(debit), 0) AS debits, COALESCE(SUM(credit), 0) AS credits ' .
                    'FROM journal_lines WHERE journal_entry_id = :journal_id AND shop_id = :shop_id'
                );
                $journalBalanceQuery->execute([':journal_id' => (int)$journalId, ':shop_id' => $shopId]);
                $journalBalance = $journalBalanceQuery->fetch();
                if (abs(round((float)$journalBalance['debits'] - (float)$journalBalance['credits'], 2)) >= 0.01) {
                    throw new RuntimeException('The updated sale accounting entry would not balance; quantity was not changed.');
                }
                $pdo->prepare('UPDATE sales SET total = :total WHERE id = :sale_id AND shop_id = :shop_id')
                    ->execute([':total' => $newTotal, ':sale_id' => $saleId, ':shop_id' => $shopId]);
                if ($isCreditSale) {
                    reconcilePartnerJournalLines($pdo, $shopId, 'customer', (int)$sale['customer_id']);
                }

                $pdo->commit();
                jsonResponse(['success' => true, 'data' => ['sale_id' => $saleId, 'updated_items' => count($changedItems), 'total' => $newTotal]]);
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $exception;
            }

        case 'purchases':
            $shopId = (int)($input['shop_id'] ?? 1);
            $rows = $pdo->prepare(
                'SELECT p.*, pr.name AS product_name, pr.category AS category, s.name AS supplier_name ' .
                'FROM purchases p ' .
                'JOIN products pr ON pr.id = p.product_id AND pr.shop_id = p.shop_id ' .
                'LEFT JOIN suppliers s ON s.id = p.supplier_id AND s.shop_id = p.shop_id ' .
                'WHERE p.shop_id = :shop_id ORDER BY p.purchase_date DESC, p.purchased_at DESC, p.id DESC'
            );
            $rows->execute([':shop_id' => $shopId]);
            jsonResponse(['success' => true, 'data' => $rows->fetchAll()]);

        case 'purchase_returns':
            if ($method !== 'GET') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $shopId = (int)($input['shop_id'] ?? 1);
            $rows = $pdo->prepare(
                'SELECT r.id, r.supplier_id, r.return_no, r.source_order_no, r.return_date, r.reason, r.remarks, r.total, r.created_at, ' .
                's.name AS supplier_name, COALESCE(i.item_count, 0) AS item_count ' .
                'FROM purchase_returns r JOIN suppliers s ON s.id = r.supplier_id AND s.shop_id = r.shop_id ' .
                'LEFT JOIN (SELECT return_id, COUNT(*) AS item_count FROM purchase_return_items GROUP BY return_id) i ON i.return_id = r.id ' .
                'WHERE r.shop_id = :shop_id ORDER BY r.return_date DESC, r.id DESC'
            );
            $rows->execute([':shop_id' => $shopId]);
            jsonResponse(['success' => true, 'data' => $rows->fetchAll()]);

        case 'purchase_return_sources':
            if ($method !== 'GET') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $shopId = (int)($input['shop_id'] ?? 1);
            $rows = $pdo->prepare(
                'SELECT p.id AS purchase_id, p.order_no, p.invoice_no, p.purchase_date, p.supplier_id, s.name AS supplier_name, ' .
                'p.product_id, pr.name AS product_name, pr.barcode, pr.qty AS stock_qty, p.qty AS purchased_qty, ' .
                'p.unit_cost, COALESCE(p.inventory_cost, p.unit_cost) AS inventory_cost, p.tax_id, p.tax_amount, p.total, ' .
                'COALESCE(r.returned_qty, 0) AS returned_qty, p.qty - COALESCE(r.returned_qty, 0) AS remaining_qty ' .
                'FROM purchases p JOIN products pr ON pr.id = p.product_id AND pr.shop_id = p.shop_id ' .
                'JOIN suppliers s ON s.id = p.supplier_id AND s.shop_id = p.shop_id ' .
                'LEFT JOIN (SELECT purchase_id, SUM(qty) AS returned_qty FROM purchase_return_items WHERE purchase_id IS NOT NULL GROUP BY purchase_id) r ON r.purchase_id = p.id ' .
                'WHERE p.shop_id = :shop_id AND p.order_no IS NOT NULL AND p.qty > COALESCE(r.returned_qty, 0) ' .
                'ORDER BY p.purchase_date DESC, p.order_no DESC, p.id ASC'
            );
            $rows->execute([':shop_id' => $shopId]);
            jsonResponse(['success' => true, 'data' => $rows->fetchAll()]);

        case 'purchase_return_details':
            if ($method !== 'GET') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $shopId = (int)($input['shop_id'] ?? 1);
            $returnId = (int)($input['id'] ?? 0);
            $header = $pdo->prepare(
                'SELECT r.*, s.name AS supplier_name FROM purchase_returns r ' .
                'JOIN suppliers s ON s.id = r.supplier_id AND s.shop_id = r.shop_id ' .
                'WHERE r.id = :id AND r.shop_id = :shop_id LIMIT 1'
            );
            $header->execute([':id' => $returnId, ':shop_id' => $shopId]);
            $return = $header->fetch();
            if (!$return) {
                jsonResponse(['success' => false, 'error' => 'Purchase return was not found'], 404);
            }
            $items = $pdo->prepare(
                'SELECT i.*, p.name AS product_name, p.barcode FROM purchase_return_items i ' .
                'JOIN purchase_returns r ON r.id = i.return_id AND r.shop_id = :shop_id ' .
                'JOIN products p ON p.id = i.product_id AND p.shop_id = r.shop_id ' .
                'WHERE i.return_id = :return_id ORDER BY i.id ASC'
            );
            $items->execute([':shop_id' => $shopId, ':return_id' => $returnId]);
            $return['items'] = $items->fetchAll();
            jsonResponse(['success' => true, 'data' => $return]);

        case 'purchase_return':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $shopId = (int)($input['shop_id'] ?? 1);
            $supplierId = (int)($input['supplier_id'] ?? 0);
            $mode = trim((string)($input['return_mode'] ?? ''));
            $orderNo = trim((string)($input['source_order_no'] ?? ''));
            $returnDate = trim((string)($input['return_date'] ?? ''));
            $reason = trim((string)($input['reason'] ?? ''));
            $remarks = trim((string)($input['remarks'] ?? ''));
            $items = $input['items'] ?? [];
            if (is_string($items)) {
                $decodedItems = json_decode($items, true);
                $items = is_array($decodedItems) ? $decodedItems : [];
            }
            $dateParts = preg_match('/^\d{4}-\d{2}-\d{2}$/', $returnDate) ? explode('-', $returnDate) : [];
            $validReturnDate = count($dateParts) === 3 && checkdate((int)$dateParts[1], (int)$dateParts[2], (int)$dateParts[0]);
            $validReasons = ['Damaged', 'Expired', 'Incorrect item', 'Quality issue', 'Other'];
            if (
                $supplierId <= 0 || !in_array($mode, ['order', 'direct'], true)
                || ($mode === 'order' && $orderNo === '') || ($mode === 'direct' && $orderNo !== '')
                || !$validReturnDate || !in_array($reason, $validReasons, true) || strlen($remarks) > 500
                || !is_array($items) || $items === [] || count($items) > 100
            ) {
                jsonResponse(['success' => false, 'error' => 'Enter a supplier, return date, reason and at least one valid return item'], 400);
            }

            $validatedItems = [];
            $seenItemIds = [];
            foreach ($items as $index => $item) {
                if (!is_array($item)) {
                    jsonResponse(['success' => false, 'error' => 'Return line ' . ($index + 1) . ' is invalid'], 400);
                }
                $itemId = filter_var($mode === 'order' ? ($item['purchase_id'] ?? null) : ($item['product_id'] ?? null), FILTER_VALIDATE_INT);
                $quantity = filter_var($item['qty'] ?? null, FILTER_VALIDATE_INT);
                if ($itemId === false || $itemId <= 0 || $quantity === false || $quantity <= 0 || isset($seenItemIds[$itemId])) {
                    jsonResponse(['success' => false, 'error' => 'Each return line needs a unique item and a whole-number quantity greater than zero'], 400);
                }
                $seenItemIds[$itemId] = true;
                $validatedItems[] = [
                    'item_id' => $itemId,
                    'qty' => $quantity,
                ];
            }

            $pdo->beginTransaction();
            try {
                $supplierQuery = $pdo->prepare('SELECT id FROM suppliers WHERE id = :id AND shop_id = :shop_id FOR UPDATE');
                $supplierQuery->execute([':id' => $supplierId, ':shop_id' => $shopId]);
                if (!$supplierQuery->fetchColumn()) {
                    throw new InvalidArgumentException('Supplier was not found for this shop');
                }

                $sourceItems = [];
                if ($mode === 'order') {
                    $purchaseIds = array_column($validatedItems, 'item_id');
                    sort($purchaseIds, SORT_NUMERIC);
                    $placeholders = [];
                    $parameters = [':shop_id' => $shopId];
                    foreach ($purchaseIds as $index => $purchaseId) {
                        $key = ':purchase_' . $index;
                        $placeholders[] = $key;
                        $parameters[$key] = $purchaseId;
                    }
                    $sourceQuery = $pdo->prepare(
                        'SELECT id, shop_id, supplier_id, order_no, product_id, qty, unit_cost, inventory_cost, tax_id, tax_amount, total ' .
                        'FROM purchases WHERE shop_id = :shop_id AND id IN (' . implode(', ', $placeholders) . ') ORDER BY id ASC FOR UPDATE'
                    );
                    $sourceQuery->execute($parameters);
                    foreach ($sourceQuery->fetchAll() as $source) {
                        $sourceItems[(int)$source['id']] = $source;
                    }
                    if (count($sourceItems) !== count($validatedItems)) {
                        throw new DomainException('One or more order items are no longer available for return');
                    }
                    foreach ($sourceItems as $source) {
                        if ((int)$source['supplier_id'] !== $supplierId || (string)$source['order_no'] !== $orderNo) {
                            throw new DomainException('The selected items do not belong to this supplier and order');
                        }
                    }
                }

                $productIds = [];
                foreach ($validatedItems as $item) {
                    $productIds[] = $mode === 'order'
                        ? (int)$sourceItems[$item['item_id']]['product_id']
                        : $item['item_id'];
                }
                $productIds = array_values(array_unique($productIds));
                sort($productIds, SORT_NUMERIC);
                $lockedProducts = [];
                $productQuery = $pdo->prepare('SELECT id, name, qty, cost FROM products WHERE id = :id AND shop_id = :shop_id FOR UPDATE');
                foreach ($productIds as $productId) {
                    $productQuery->execute([':id' => $productId, ':shop_id' => $shopId]);
                    $product = $productQuery->fetch();
                    if (!$product) {
                        throw new DomainException('A return product is no longer available in this shop');
                    }
                    $lockedProducts[$productId] = $product;
                }

                $previousReturns = [];
                if ($mode === 'order') {
                    $previousQuery = $pdo->prepare(
                        'SELECT purchase_id, SUM(qty) AS returned_qty, SUM(inventory_amount) AS inventory_amount, ' .
                        'SUM(tax_amount) AS tax_amount, SUM(total) AS total ' .
                        'FROM purchase_return_items WHERE purchase_id IN (' . implode(', ', array_fill(0, count($purchaseIds), '?')) . ') ' .
                        'GROUP BY purchase_id'
                    );
                    $previousQuery->execute($purchaseIds);
                    foreach ($previousQuery->fetchAll() as $previous) {
                        $previousReturns[(int)$previous['purchase_id']] = $previous;
                    }
                }

                $requestedByProduct = [];
                foreach ($validatedItems as $item) {
                    $productId = $mode === 'order'
                        ? (int)$sourceItems[$item['item_id']]['product_id']
                        : $item['item_id'];
                    $requestedByProduct[$productId] = ($requestedByProduct[$productId] ?? 0) + $item['qty'];
                    if ($mode === 'direct' && (float)$lockedProducts[$productId]['cost'] <= 0) {
                        throw new InvalidArgumentException('Direct returns require a product with a recorded unit cost');
                    }
                    if ($mode === 'order') {
                        $source = $sourceItems[$item['item_id']];
                        $previous = $previousReturns[$item['item_id']] ?? [
                            'returned_qty' => 0,
                            'inventory_amount' => 0,
                            'tax_amount' => 0,
                            'total' => 0,
                        ];
                        $remainingQty = (int)$source['qty'] - (int)$previous['returned_qty'];
                        if ($item['qty'] > $remainingQty) {
                            throw new DomainException('Return quantity exceeds the remaining quantity on the selected order line');
                        }
                    }
                }
                foreach ($requestedByProduct as $productId => $quantity) {
                    if ((int)$lockedProducts[$productId]['qty'] < $quantity) {
                        throw new DomainException('Return quantity exceeds current stock for ' . $lockedProducts[$productId]['name']);
                    }
                }

                $sequenceInsert = $pdo->prepare('INSERT IGNORE INTO purchase_return_sequences (shop_id, next_number) VALUES (:shop_id, 1)');
                $sequenceInsert->execute([':shop_id' => $shopId]);
                $sequenceQuery = $pdo->prepare('SELECT next_number FROM purchase_return_sequences WHERE shop_id = :shop_id FOR UPDATE');
                $sequenceQuery->execute([':shop_id' => $shopId]);
                $returnNumber = (int)$sequenceQuery->fetchColumn();
                if ($returnNumber < 1) {
                    throw new RuntimeException('Unable to allocate a purchase return number');
                }
                $returnNo = 'PR-' . str_pad((string)$returnNumber, 8, '0', STR_PAD_LEFT);
                $pdo->prepare('UPDATE purchase_return_sequences SET next_number = :next_number WHERE shop_id = :shop_id')
                    ->execute([':next_number' => $returnNumber + 1, ':shop_id' => $shopId]);

                $returnInsert = $pdo->prepare(
                    'INSERT INTO purchase_returns (shop_id, supplier_id, return_no, source_order_no, return_date, reason, remarks, total) ' .
                    'VALUES (:shop_id, :supplier_id, :return_no, :source_order_no, :return_date, :reason, :remarks, 0)'
                );
                $returnInsert->execute([
                    ':shop_id' => $shopId,
                    ':supplier_id' => $supplierId,
                    ':return_no' => $returnNo,
                    ':source_order_no' => $mode === 'order' ? $orderNo : null,
                    ':return_date' => $returnDate,
                    ':reason' => $reason,
                    ':remarks' => $remarks !== '' ? $remarks : null,
                ]);
                $returnId = (int)$pdo->lastInsertId();
                $lineInsert = $pdo->prepare(
                    'INSERT INTO purchase_return_items (return_id, purchase_id, product_id, qty, unit_cost, inventory_amount, tax_id, tax_account_id, tax_amount, total) ' .
                    'VALUES (:return_id, :purchase_id, :product_id, :qty, :unit_cost, :inventory_amount, :tax_id, :tax_account_id, :tax_amount, :total)'
                );
                $stockUpdate = $pdo->prepare('UPDATE products SET qty = qty - :qty WHERE id = :product_id AND shop_id = :shop_id');
                $movementInsert = $pdo->prepare(
                    'INSERT INTO stock_movements (shop_id, product_id, movement_type, qty, note) ' .
                    'VALUES (:shop_id, :product_id, "Purchase Return", :qty, :note)'
                );
                $accounts = ensureAccountingDefaults($pdo, $shopId);
                $returnTotal = 0.0;
                $inventoryTotal = 0.0;
                $taxCredits = [];
                foreach ($validatedItems as $item) {
                    $productId = $mode === 'order'
                        ? (int)$sourceItems[$item['item_id']]['product_id']
                        : $item['item_id'];
                    $product = $lockedProducts[$productId];
                    $source = $mode === 'order' ? $sourceItems[$item['item_id']] : null;
                    $purchaseId = $source ? (int)$source['id'] : null;
                    $unitCost = $source
                        ? (float)$source['unit_cost']
                        : (float)$product['cost'];
                    $inventoryCost = $source
                        ? (float)($source['inventory_cost'] ?? $source['unit_cost'])
                        : (float)$product['cost'];
                    $taxId = $source && $source['tax_id'] !== null ? (int)$source['tax_id'] : null;
                    $taxAccountId = null;
                    $taxAmount = 0.0;
                    if ($source) {
                        $previous = $previousReturns[$purchaseId] ?? [
                            'returned_qty' => 0,
                            'inventory_amount' => 0,
                            'tax_amount' => 0,
                            'total' => 0,
                        ];
                        $remainingQty = (int)$source['qty'] - (int)$previous['returned_qty'];
                        $remainingInventory = round((float)($source['inventory_cost'] ?? $source['unit_cost']) * (int)$source['qty'] - (float)$previous['inventory_amount'], 2);
                        $remainingTax = round((float)$source['tax_amount'] - (float)$previous['tax_amount'], 2);
                        $remainingTotal = round((float)$source['total'] - (float)$previous['total'], 2);
                        $inventoryAmount = $item['qty'] === $remainingQty
                            ? $remainingInventory
                            : round($inventoryCost * $item['qty'], 2);
                        $taxAmount = $item['qty'] === $remainingQty
                            ? $remainingTax
                            : round((float)$source['tax_amount'] * $item['qty'] / (int)$source['qty'], 2);
                        $lineTotal = $item['qty'] === $remainingQty
                            ? $remainingTotal
                            : round($inventoryAmount + $taxAmount, 2);
                        if ($taxId !== null && $taxAmount > 0) {
                            $taxAccountQuery = $pdo->prepare('SELECT purchases_account_id FROM taxes WHERE id = :tax_id AND shop_id = :shop_id LIMIT 1');
                            $taxAccountQuery->execute([':tax_id' => $taxId, ':shop_id' => $shopId]);
                            $taxAccountId = (int)$taxAccountQuery->fetchColumn();
                            if ($taxAccountId <= 0) {
                                $taxAccountId = $accounts['input_tax'];
                            }
                            $taxCredits[$taxAccountId] = ($taxCredits[$taxAccountId] ?? 0) + $taxAmount;
                        }
                    } else {
                        $inventoryAmount = round($inventoryCost * $item['qty'], 2);
                        $lineTotal = $inventoryAmount;
                    }
                    if ($inventoryAmount <= 0 || $lineTotal <= 0) {
                        throw new InvalidArgumentException('Every return line must have a positive inventory value');
                    }
                    $lineInsert->execute([
                        ':return_id' => $returnId,
                        ':purchase_id' => $purchaseId,
                        ':product_id' => $productId,
                        ':qty' => $item['qty'],
                        ':unit_cost' => $unitCost,
                        ':inventory_amount' => $inventoryAmount,
                        ':tax_id' => $taxId,
                        ':tax_account_id' => $taxAccountId,
                        ':tax_amount' => $taxAmount,
                        ':total' => $lineTotal,
                    ]);
                    $stockUpdate->execute([':qty' => $item['qty'], ':product_id' => $productId, ':shop_id' => $shopId]);
                    $movementInsert->execute([
                        ':shop_id' => $shopId,
                        ':product_id' => $productId,
                        ':qty' => -$item['qty'],
                        ':note' => 'Supplier return ' . $returnNo,
                    ]);
                    $returnTotal += $lineTotal;
                    $inventoryTotal += $inventoryAmount;
                }
                $returnTotal = round($returnTotal, 2);
                $inventoryTotal = round($inventoryTotal, 2);
                $pdo->prepare('UPDATE purchase_returns SET total = :total WHERE id = :id AND shop_id = :shop_id')
                    ->execute([':total' => $returnTotal, ':id' => $returnId, ':shop_id' => $shopId]);
                $pdo->prepare('UPDATE suppliers SET balance = balance - :amount WHERE id = :supplier_id AND shop_id = :shop_id')
                    ->execute([':amount' => $returnTotal, ':supplier_id' => $supplierId, ':shop_id' => $shopId]);
                $pdo->prepare(
                    'INSERT INTO party_account_entries (shop_id, party_type, party_id, entry_type, amount, description, reference_type, reference_id) ' .
                    'VALUES (:shop_id, "supplier", :party_id, "payment", :amount, :description, "purchase_return", :reference_id)'
                )->execute([
                    ':shop_id' => $shopId,
                    ':party_id' => $supplierId,
                    ':amount' => $returnTotal,
                    ':description' => 'Purchase return ' . $returnNo,
                    ':reference_id' => $returnId,
                ]);
                $journalLines = [
                    ['account_id' => $accounts['payable'], 'partner_type' => 'supplier', 'partner_id' => $supplierId, 'debit' => $returnTotal, 'label' => 'Supplier return credit'],
                    ['account_id' => $accounts['inventory'], 'credit' => $inventoryTotal, 'label' => 'Returned inventory'],
                ];
                foreach ($taxCredits as $taxAccountId => $amount) {
                    $journalLines[] = ['account_id' => $taxAccountId, 'credit' => round($amount, 2), 'label' => 'Reversed purchase tax'];
                }
                postJournalEntry(
                    $pdo,
                    $shopId,
                    $returnDate,
                    'PURCHASE_RETURN',
                    'Purchase return ' . $returnNo,
                    $journalLines,
                    'purchase_return',
                    $returnId,
                    $returnNo
                );
                $pdo->commit();
                jsonResponse(['success' => true, 'data' => ['id' => $returnId, 'return_no' => $returnNo, 'total' => $returnTotal]]);
            } catch (DomainException $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                jsonResponse(['success' => false, 'error' => $exception->getMessage()], 409);
            } catch (InvalidArgumentException $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                jsonResponse(['success' => false, 'error' => $exception->getMessage()], 400);
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $exception;
            }

        case 'purchase_attachment':
            if ($method !== 'GET') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $purchaseId = (int)($input['id'] ?? 0);
            $attachmentQuery = $pdo->prepare('SELECT attachment_path FROM purchases WHERE id = :id AND shop_id = :shop_id LIMIT 1');
            $attachmentQuery->execute([':id' => $purchaseId, ':shop_id' => (int)($input['shop_id'] ?? 1)]);
            $relativePath = $attachmentQuery->fetchColumn();
            if (!is_string($relativePath) || !preg_match('#^purchase-attachments/[a-f0-9]{48}\.(pdf|png|jpg|webp)$#D', $relativePath, $pathParts)) {
                jsonResponse(['success' => false, 'error' => 'Purchase attachment was not found'], 404);
            }
            $attachmentPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
            $mimeTypes = ['pdf' => 'application/pdf', 'png' => 'image/png', 'jpg' => 'image/jpeg', 'webp' => 'image/webp'];
            if (!is_file($attachmentPath) || !is_readable($attachmentPath)) {
                jsonResponse(['success' => false, 'error' => 'Purchase attachment file is unavailable'], 404);
            }
            header('Content-Type: ' . $mimeTypes[$pathParts[1]]);
            header('Content-Length: ' . (string)filesize($attachmentPath));
            header('Content-Disposition: attachment; filename="purchase-attachment.' . $pathParts[1] . '"');
            header('Cache-Control: private, no-store');
            header('X-Content-Type-Options: nosniff');
            readfile($attachmentPath);
            exit;

        case 'expenses':
            $shopId = (int)($input['shop_id'] ?? 1);
            $rows = $pdo->prepare('SELECT * FROM expenses WHERE shop_id = :shop_id ORDER BY created_at DESC');
            $rows->execute([':shop_id' => $shopId]);
            jsonResponse(['success' => true, 'data' => $rows->fetchAll()]);

        case 'financial_statements':
            $shopId = (int)($input['shop_id'] ?? 1);
            $fromDate = trim((string)($input['from_date'] ?? date('Y-m-01')));
            $toDate = trim((string)($input['to_date'] ?? date('Y-m-d')));
            $validDate = static function (string $value): bool {
                if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $value, $parts)) {
                    return false;
                }
                return checkdate((int)$parts[2], (int)$parts[3], (int)$parts[1]);
            };

            if (!$validDate($fromDate) || !$validDate($toDate) || $fromDate > $toDate) {
                jsonResponse(['success' => false, 'error' => 'Choose a valid date range'], 400);
            }

            ensureAccountingDefaults($pdo, $shopId);
            $incomeReport = accountingReport($pdo, $shopId, 'profit_loss', $fromDate, $toDate, $toDate);
            $accountTypesQuery = $pdo->prepare('SELECT code, account_type FROM accounts WHERE shop_id = :shop_id');
            $accountTypesQuery->execute([':shop_id' => $shopId]);
            $accountTypes = [];
            foreach ($accountTypesQuery->fetchAll() as $accountType) {
                $accountTypes[(string)$accountType['code']] = (string)$accountType['account_type'];
            }

            $revenue = (float)($incomeReport['totals']['Income'] ?? 0);
            $costOfGoodsSold = 0.0;
            $expenseCategories = [];
            foreach ($incomeReport['rows'] as $row) {
                if (($row[2] ?? '') !== 'expense') {
                    continue;
                }
                $accountType = $accountTypes[(string)$row[0]] ?? '';
                if ($accountType === 'cost_of_sales') {
                    $costOfGoodsSold += (float)$row[3];
                } else {
                    $expenseCategories[] = ['category' => (string)$row[1], 'total' => (float)$row[3]];
                }
            }
            $operatingExpenses = array_sum(array_map(static fn(array $expense): float => (float)$expense['total'], $expenseCategories));

            $missingCostQuery = $pdo->prepare(
                'SELECT COUNT(*) FROM sale_items si JOIN sales s ON s.id = si.sale_id ' .
                'WHERE s.shop_id = :shop_id AND COALESCE(s.sale_date, DATE(s.created_at)) BETWEEN :from_date AND :to_date AND si.unit_cost <= 0'
            );
            $missingCostQuery->execute([
                ':shop_id' => $shopId,
                ':from_date' => $fromDate,
                ':to_date' => $toDate,
            ]);
            $itemsWithoutCost = (int)$missingCostQuery->fetchColumn();

            $asOfDate = date('Y-m-d');
            $accountsQuery = $pdo->prepare(
                'SELECT a.id, a.account_category, a.account_type, a.system_key, ' .
                'a.opening_balance + COALESCE((SELECT SUM(jl.debit - jl.credit) FROM journal_lines jl ' .
                'JOIN journal_entries je ON je.id = jl.journal_entry_id WHERE jl.account_id = a.id AND jl.shop_id = a.shop_id AND je.entry_date <= :as_of_date), 0) + ' .
                'COALESCE((SELECT SUM(CASE WHEN ae.entry_type = "debit" THEN ae.amount ELSE -ae.amount END) FROM account_entries ae ' .
                'WHERE ae.account_id = a.id AND ae.shop_id = a.shop_id AND ae.migrated_journal_id IS NULL AND DATE(ae.created_at) <= :legacy_as_of_date), 0) AS balance ' .
                'FROM accounts a WHERE a.shop_id = :shop_id'
            );
            $accountsQuery->execute([':as_of_date' => $asOfDate, ':legacy_as_of_date' => $asOfDate, ':shop_id' => $shopId]);
            $accountBalances = ['cash' => 0.0, 'receivables' => 0.0, 'inventory' => 0.0, 'other_assets' => 0.0, 'payables' => 0.0, 'other_liabilities' => 0.0];
            foreach ($accountsQuery->fetchAll() as $account) {
                $balance = (float)$account['balance'];
                if ($account['account_category'] === 'asset') {
                    if (in_array($account['account_type'], ['cash', 'bank'], true)) {
                        $accountBalances['cash'] += $balance;
                    } elseif ($account['account_type'] === 'receivable') {
                        $accountBalances['receivables'] += $balance;
                    } elseif ($account['account_type'] === 'inventory') {
                        $accountBalances['inventory'] += $balance;
                    } else {
                        $accountBalances['other_assets'] += $balance;
                    }
                } elseif ($account['account_category'] === 'liability') {
                    if ($account['account_type'] === 'payable') {
                        $accountBalances['payables'] -= $balance;
                    } else {
                        $accountBalances['other_liabilities'] -= $balance;
                    }
                }
            }
            $negativeStockQuery = $pdo->prepare('SELECT COUNT(*) FROM products WHERE shop_id = :shop_id AND qty < 0');
            $negativeStockQuery->execute([':shop_id' => $shopId]);
            $negativeStockProducts = (int)$negativeStockQuery->fetchColumn();

            $grossProfit = $revenue - $costOfGoodsSold;
            $netProfit = $grossProfit - $operatingExpenses;
            $totalAssets = $accountBalances['cash'] + $accountBalances['receivables'] + $accountBalances['inventory'] + $accountBalances['other_assets'];
            $totalLiabilities = $accountBalances['payables'] + $accountBalances['other_liabilities'];

            jsonResponse([
                'success' => true,
                'data' => [
                    'period' => ['from' => $fromDate, 'to' => $toDate],
                    'income_statement' => [
                        'revenue' => $revenue,
                        'cost_of_goods_sold' => $costOfGoodsSold,
                        'gross_profit' => $grossProfit,
                        'expenses' => $expenseCategories,
                        'total_expenses' => $operatingExpenses,
                        'net_profit_before_tax' => $netProfit,
                        'items_without_cost' => $itemsWithoutCost,
                    ],
                    'balance_sheet' => [
                        'as_of' => $asOfDate,
                        'cash_and_bank' => $accountBalances['cash'],
                        'accounts_receivable' => $accountBalances['receivables'],
                        'inventory' => $accountBalances['inventory'],
                        'other_assets' => $accountBalances['other_assets'],
                        'total_assets' => $totalAssets,
                        'accounts_payable' => $accountBalances['payables'],
                        'other_liabilities' => $accountBalances['other_liabilities'],
                        'total_liabilities' => $totalLiabilities,
                        'owner_equity_balancing' => $totalAssets - $totalLiabilities,
                        'negative_stock_products' => $negativeStockProducts,
                    ],
                ],
            ]);

        case 'accounting_report':
            $shopId = (int)($input['shop_id'] ?? 1);
            $report = trim((string)($input['report'] ?? ''));
            $fromDate = trim((string)($input['from_date'] ?? date('Y-m-01')));
            $toDate = trim((string)($input['to_date'] ?? date('Y-m-d')));
            $asOfDate = trim((string)($input['as_of_date'] ?? $toDate));
            $validDate = static function (string $value): bool {
                if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $value, $parts)) {
                    return false;
                }
                return checkdate((int)$parts[2], (int)$parts[3], (int)$parts[1]);
            };
            if (!$validDate($fromDate) || !$validDate($toDate) || !$validDate($asOfDate) || $fromDate > $toDate) {
                jsonResponse(['success' => false, 'error' => 'Choose a valid accounting report date range'], 400);
            }
            ensureAccountingDefaults($pdo, $shopId);
            $reportData = accountingReport(
                $pdo,
                $shopId,
                $report,
                $fromDate,
                $toDate,
                $asOfDate,
                (int)($input['account_id'] ?? 0)
            );
            jsonResponse(['success' => true, 'data' => $reportData]);

        case 'accounts':
            $shopId = (int)($input['shop_id'] ?? 1);
            ensureAccountingDefaults($pdo, $shopId);
            $rows = $pdo->prepare(
                'SELECT a.*, ' .
                '(a.opening_balance + ' .
                'COALESCE((SELECT SUM(jl.debit - jl.credit) FROM journal_lines jl WHERE jl.account_id = a.id AND jl.shop_id = a.shop_id), 0) + ' .
                'COALESCE((SELECT SUM(CASE WHEN ae.entry_type = "debit" THEN ae.amount ELSE -ae.amount END) FROM account_entries ae WHERE ae.account_id = a.id AND ae.shop_id = a.shop_id AND ae.migrated_journal_id IS NULL), 0)) AS balance ' .
                'FROM accounts a ' .
                'WHERE a.shop_id = :shop_id ' .
                'ORDER BY a.code ASC'
            );
            $rows->execute([':shop_id' => $shopId]);
            jsonResponse(['success' => true, 'data' => $rows->fetchAll()]);

        case 'account_entries':
            $shopId = (int)($input['shop_id'] ?? 1);
            $rows = $pdo->prepare(
                'SELECT jl.id, jl.shop_id, jl.account_id, jl.label AS description, jl.debit, jl.credit, ' .
                'je.entry_date AS created_at, je.reference AS reference_type, je.id AS reference_id, ' .
                'a.code AS account_code, a.name AS account_name, je.journal_type ' .
                'FROM journal_lines jl JOIN journal_entries je ON je.id = jl.journal_entry_id ' .
                'JOIN accounts a ON a.id = jl.account_id AND a.shop_id = jl.shop_id ' .
                'WHERE jl.shop_id = :shop_id ORDER BY je.entry_date DESC, jl.id DESC'
            );
            $rows->execute([':shop_id' => $shopId]);
            jsonResponse(['success' => true, 'data' => $rows->fetchAll()]);

        case 'taxes':
            $shopId = (int)($input['shop_id'] ?? 1);
            $rows = $pdo->prepare(
                'SELECT t.*, sa.name AS sales_account_name, pa.name AS purchase_account_name ' .
                'FROM taxes t LEFT JOIN accounts sa ON sa.id = t.sales_account_id ' .
                'LEFT JOIN accounts pa ON pa.id = t.purchases_account_id ' .
                'WHERE t.shop_id = :shop_id ORDER BY t.name ASC'
            );
            $rows->execute([':shop_id' => $shopId]);
            jsonResponse(['success' => true, 'data' => $rows->fetchAll()]);

        case 'account':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }

            $shopId = (int)($input['shop_id'] ?? 1);
            $category = strtolower(trim((string)($input['account_category'] ?? 'asset')));
            $code = trim((string)($input['code'] ?? ''));
            $name = trim((string)($input['name'] ?? ''));
            $type = trim((string)($input['account_type'] ?? 'current_asset'));
            $openingBalance = (float)($input['opening_balance'] ?? 0);

            if ($code === '' || strlen($code) > 40 || $name === '' || strlen($name) > 150 || $type === '' || strlen($type) > 60 || !is_finite($openingBalance) || !in_array($category, ['asset', 'liability', 'equity', 'income', 'expense'], true)) {
                jsonResponse(['success' => false, 'error' => 'Code, name, account type and a valid account class are required'], 400);
            }

            $pdo->beginTransaction();
            try {
                $defaults = ensureAccountingDefaults($pdo, $shopId);
                $stmt = $pdo->prepare('INSERT INTO accounts (shop_id, code, name, type, account_category, account_type, opening_balance) VALUES (:shop_id, :code, :name, :type, :category, :account_type, 0)');
                $stmt->execute([
                    ':shop_id' => $shopId,
                    ':code' => $code,
                    ':name' => $name,
                    ':type' => ucfirst($category),
                    ':category' => $category,
                    ':account_type' => $type,
                ]);
                $accountId = (int)$pdo->lastInsertId();
                if ($openingBalance !== 0.0) {
                    $debitNormal = in_array($category, ['asset', 'expense'], true);
                    $accountDebit = (($openingBalance > 0) === $debitNormal) ? abs($openingBalance) : 0.0;
                    $accountCredit = $accountDebit > 0 ? 0.0 : abs($openingBalance);
                    postJournalEntry($pdo, $shopId, date('Y-m-d'), 'OPENING', 'Opening balance - ' . $name, [
                        ['account_id' => $accountId, 'debit' => $accountDebit, 'credit' => $accountCredit, 'label' => 'Opening balance'],
                        ['account_id' => $defaults['retained_earnings'], 'debit' => $accountCredit, 'credit' => $accountDebit, 'label' => 'Opening balance offset'],
                    ], 'account_opening', $accountId, 'OPEN-' . $code);
                }
                if ($openingBalance !== 0.0) {
                    $debitNormal = in_array($category, ['asset', 'expense'], true);
                    $accountDebit = ($openingBalance > 0) === $debitNormal ? abs($openingBalance) : 0;
                    $accountCredit = $accountDebit > 0 ? 0 : abs($openingBalance);
                    $equityDebit = $accountCredit;
                    $equityCredit = $accountDebit;
                    postJournalEntry($pdo, $shopId, date('Y-m-d'), 'OPENING', 'Opening balance - ' . $name, [
                        ['account_id' => $accountId, 'debit' => $accountDebit, 'credit' => $accountCredit, 'label' => 'Opening balance'],
                        ['account_id' => $defaults['retained_earnings'], 'debit' => $equityDebit, 'credit' => $equityCredit, 'label' => 'Opening balance offset'],
                    ], 'account_opening', $accountId, 'OPEN-' . $code);
                }
                $pdo->commit();
                jsonResponse(['success' => true, 'data' => ['id' => $accountId]]);
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $exception;
            }

        case 'account_entry':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }

            $shopId = (int)($input['shop_id'] ?? 1);
            $lines = $input['lines'] ?? [];
            $entryType = strtolower(trim((string)($input['entry_type'] ?? '')));
            $amount = (float)($input['amount'] ?? 0);
            $description = trim((string)($input['description'] ?? ''));

            if (!is_array($lines) || count($lines) < 2 || $description === '') {
                jsonResponse(['success' => false, 'error' => 'A description and at least two journal lines are required'], 400);
            }
            $pdo->beginTransaction();
            try {
                $journalId = postJournalEntry(
                    $pdo,
                    $shopId,
                    trim((string)($input['entry_date'] ?? date('Y-m-d'))),
                    'GENERAL',
                    $description,
                    $lines,
                    null,
                    null,
                    trim((string)($input['reference'] ?? '')) ?: null
                );
                $pdo->commit();
                jsonResponse(['success' => true, 'data' => ['id' => $journalId]]);
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $exception;
            }

        case 'tax':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $shopId = (int)($input['shop_id'] ?? 1);
            $name = trim((string)($input['name'] ?? ''));
            $rate = (float)($input['rate'] ?? -1);
            $usageType = strtolower(trim((string)($input['usage_type'] ?? 'both')));
            if ($name === '' || strlen($name) > 100 || $rate < 0 || $rate > 100 || !in_array($usageType, ['sales', 'purchases', 'both'], true)) {
                jsonResponse(['success' => false, 'error' => 'Enter a tax name, a rate between 0 and 100, and a valid usage type'], 400);
            }
            $defaults = ensureAccountingDefaults($pdo, $shopId);
            $stmt = $pdo->prepare(
                'INSERT INTO taxes (shop_id, name, rate, usage_type, sales_account_id, purchases_account_id) ' .
                'VALUES (:shop_id, :name, :rate, :usage_type, :sales_account_id, :purchases_account_id)'
            );
            $stmt->execute([
                ':shop_id' => $shopId,
                ':name' => $name,
                ':rate' => $rate,
                ':usage_type' => $usageType,
                ':sales_account_id' => in_array($usageType, ['sales', 'both'], true) ? $defaults['output_tax'] : null,
                ':purchases_account_id' => in_array($usageType, ['purchases', 'both'], true) ? $defaults['input_tax'] : null,
            ]);
            jsonResponse(['success' => true, 'data' => ['id' => (int)$pdo->lastInsertId()]]);

        case 'stock_movements':
            $shopId = (int)($input['shop_id'] ?? 1);
            $rows = $pdo->prepare(
                'SELECT sm.*, p.name AS product_name, p.cost AS unit_cost ' .
                'FROM stock_movements sm JOIN products p ON p.id = sm.product_id AND p.shop_id = sm.shop_id ' .
                'WHERE sm.shop_id = :shop_id ORDER BY sm.created_at DESC, sm.id DESC'
            );
            $rows->execute([':shop_id' => $shopId]);
            jsonResponse(['success' => true, 'data' => $rows->fetchAll()]);

        case 'shop':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $name = trim((string)($input['name'] ?? ''));
            $ownerName = trim((string)($input['owner_name'] ?? ''));
            $startsAt = parseShopDateTime($input['starts_at'] ?? null);
            $endsAt = parseShopDateTime($input['ends_at'] ?? null);
            if ($name === '' || $ownerName === '' || $startsAt === null || $endsAt === null || $endsAt <= $startsAt) {
                jsonResponse(['success' => false, 'error' => 'Enter a client name, owner, valid start and end time, and ensure the end is after the start'], 400);
            }
            $logo = parseClientLogo($_FILES['logo'] ?? null);
            $logoPath = $logo ? storeClientLogo($logo) : null;
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO shops (name, owner_name, phone, status, starts_at, ends_at, logo_mime, logo_path) ' .
                    'VALUES (:name, :owner_name, :phone, :status, :starts_at, :ends_at, :logo_mime, :logo_path)'
                );
                $stmt->execute([
                    ':name' => $name,
                    ':owner_name' => $ownerName,
                    ':phone' => trim((string)($input['phone'] ?? '')),
                    ':status' => $input['status'] ?? 'Pending',
                    ':starts_at' => $startsAt,
                    ':ends_at' => $endsAt,
                    ':logo_mime' => $logo['mime'] ?? null,
                    ':logo_path' => $logoPath,
                ]);
            } catch (Throwable $exception) {
                deleteClientLogo($logoPath);
                throw $exception;
            }
            jsonResponse(['success' => true, 'data' => ['id' => $pdo->lastInsertId()]]);

        case 'shop_update':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $id = (int)($input['id'] ?? 0);
            $name = trim((string)($input['name'] ?? ''));
            $ownerName = trim((string)($input['owner_name'] ?? ''));
            $startsAt = parseShopDateTime($input['starts_at'] ?? null);
            $endsAt = parseShopDateTime($input['ends_at'] ?? null);
            if ($id <= 0 || $name === '' || $ownerName === '' || $startsAt === null || $endsAt === null || $endsAt <= $startsAt) {
                jsonResponse(['success' => false, 'error' => 'Enter a valid client ID, name, owner, start and end time, and ensure the end is after the start'], 400);
            }
            $logo = parseClientLogo($_FILES['logo'] ?? null);
            $existingLogoQuery = $pdo->prepare('SELECT logo_path FROM shops WHERE id = :id');
            $existingLogoQuery->execute([':id' => $id]);
            $existingLogoPath = $existingLogoQuery->fetchColumn();
            if ($existingLogoPath === false) {
                jsonResponse(['success' => false, 'error' => 'Client not found'], 404);
            }
            $newLogoPath = $logo ? storeClientLogo($logo) : null;
            $parameters = [
                ':id' => $id,
                ':name' => $name,
                ':owner_name' => $ownerName,
                ':phone' => trim((string)($input['phone'] ?? '')),
                ':starts_at' => $startsAt,
                ':ends_at' => $endsAt,
            ];
            if ($logo) {
                $parameters[':logo_mime'] = $logo['mime'];
                $parameters[':logo_path'] = $newLogoPath;
            }
            $logoUpdate = $logo ? ', logo_mime = :logo_mime, logo_path = :logo_path, logo_data = NULL' : '';
            try {
                $stmt = $pdo->prepare(
                    'UPDATE shops SET name = :name, owner_name = :owner_name, phone = :phone, ' .
                    'starts_at = :starts_at, ends_at = :ends_at' . $logoUpdate . ' WHERE id = :id'
                );
                $stmt->execute($parameters);
                if ($newLogoPath !== null) {
                    deleteClientLogo($existingLogoPath);
                }
            } catch (Throwable $exception) {
                deleteClientLogo($newLogoPath);
                throw $exception;
            }
            jsonResponse(['success' => true, 'data' => ['id' => $id]]);

        case 'shop_status':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }

            $id = (int)($input['id'] ?? 0);
            $status = trim((string)($input['status'] ?? 'Pending'));
            $stmt = $pdo->prepare('UPDATE shops SET status = :status WHERE id = :id');
            $stmt->execute([':status' => $status, ':id' => $id]);
            jsonResponse(['success' => true, 'data' => ['id' => $id, 'status' => $status]]);

        case 'shop_active':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $id = (int)($input['id'] ?? 0);
            $isActive = filter_var($input['is_active'] ?? null, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($id <= 0 || $isActive === null) {
                jsonResponse(['success' => false, 'error' => 'A valid client ID and active state are required'], 400);
            }
            $stmt = $pdo->prepare('UPDATE shops SET is_active = :is_active WHERE id = :id');
            $stmt->execute([':is_active' => (int)$isActive, ':id' => $id]);
            if ($stmt->rowCount() === 0) {
                $exists = $pdo->prepare('SELECT id FROM shops WHERE id = :id');
                $exists->execute([':id' => $id]);
                if (!$exists->fetchColumn()) {
                    jsonResponse(['success' => false, 'error' => 'Client not found'], 404);
                }
            }
            jsonResponse(['success' => true, 'data' => ['id' => $id, 'is_active' => (int)$isActive]]);

        case 'category':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $shopId = (int)($input['shop_id'] ?? 0);
            $id = (int)($input['id'] ?? 0);
            $name = trim((string)($input['name'] ?? ''));
            if ($shopId <= 0 || preg_match('/^.{1,80}$/us', $name) !== 1) {
                jsonResponse(['success' => false, 'error' => 'Enter a category name up to 80 characters'], 400);
            }

            $duplicate = $pdo->prepare('SELECT id FROM categories WHERE shop_id = :shop_id AND name = :name AND id <> :id LIMIT 1');
            $duplicate->execute([':shop_id' => $shopId, ':name' => $name, ':id' => $id]);
            if ($duplicate->fetchColumn()) {
                jsonResponse(['success' => false, 'error' => 'A category with this name already exists'], 409);
            }

            if ($id > 0) {
                $current = $pdo->prepare('SELECT name FROM categories WHERE id = :id AND shop_id = :shop_id');
                $current->execute([':id' => $id, ':shop_id' => $shopId]);
                $oldName = $current->fetchColumn();
                if ($oldName === false) {
                    jsonResponse(['success' => false, 'error' => 'Category not found'], 404);
                }

                $pdo->beginTransaction();
                try {
                    $pdo->prepare('UPDATE categories SET name = :name WHERE id = :id AND shop_id = :shop_id')->execute([
                        ':name' => $name,
                        ':id' => $id,
                        ':shop_id' => $shopId,
                    ]);
                    $pdo->prepare('UPDATE products SET category = :new_name WHERE shop_id = :shop_id AND category = :old_name')->execute([
                        ':new_name' => $name,
                        ':shop_id' => $shopId,
                        ':old_name' => $oldName,
                    ]);
                    $pdo->commit();
                } catch (Throwable $exception) {
                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }
                    throw $exception;
                }
                jsonResponse(['success' => true, 'data' => ['id' => $id, 'name' => $name]]);
            }

            $insert = $pdo->prepare('INSERT INTO categories (shop_id, name) VALUES (:shop_id, :name)');
            $insert->execute([':shop_id' => $shopId, ':name' => $name]);
            jsonResponse(['success' => true, 'data' => ['id' => (int)$pdo->lastInsertId(), 'name' => $name]]);

        case 'category_delete':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $shopId = (int)($input['shop_id'] ?? 0);
            $id = (int)($input['id'] ?? 0);
            if ($shopId <= 0 || $id <= 0) {
                jsonResponse(['success' => false, 'error' => 'A valid category is required'], 400);
            }
            $category = $pdo->prepare('SELECT name FROM categories WHERE id = :id AND shop_id = :shop_id');
            $category->execute([':id' => $id, ':shop_id' => $shopId]);
            $name = $category->fetchColumn();
            if ($name === false) {
                jsonResponse(['success' => false, 'error' => 'Category not found'], 404);
            }
            $products = $pdo->prepare('SELECT COUNT(*) FROM products WHERE shop_id = :shop_id AND category = :name');
            $products->execute([':shop_id' => $shopId, ':name' => $name]);
            if ((int)$products->fetchColumn() > 0) {
                jsonResponse(['success' => false, 'error' => 'This category is used by products. Move those products to another category before deleting it.'], 409);
            }
            $pdo->prepare('DELETE FROM categories WHERE id = :id AND shop_id = :shop_id')->execute([
                ':id' => $id,
                ':shop_id' => $shopId,
            ]);
            jsonResponse(['success' => true, 'data' => ['id' => $id]]);

        case 'product':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }

            $shopId = (int)($input['shop_id'] ?? 1);
            $barcode = trim((string)($input['barcode'] ?? ''));
            $sku = trim((string)($input['sku'] ?? $barcode));
            $sku = $sku !== '' ? $sku : $barcode;
            $name = trim((string)($input['name'] ?? ''));
            $minStock = filter_var($input['min_stock'] ?? 0, FILTER_VALIDATE_INT);
            $price = trim((string)($input['price'] ?? ''));
            $salePrice = trim((string)($input['sale_price'] ?? ''));
            $description = trim((string)($input['description'] ?? ''));
            $sizeOptions = trim((string)($input['size_options'] ?? ''));
            $colorOptions = trim((string)($input['color_options'] ?? ''));
            if (!preg_match('/^\d{1,10}(?:\.\d{1,6})?$/D', $price)) {
                jsonResponse(['success' => false, 'error' => 'Enter a product price with no more than six decimal places'], 400);
            }
            if (
                $barcode === ''
                || strlen($barcode) > 80
                || $sku === ''
                || strlen($sku) > 80
                || preg_match('/^.{1,150}$/us', $name) !== 1
                || $minStock === false
                || $minStock < 0
                || ($salePrice !== '' && (!preg_match('/^\d{1,10}(?:\.\d{1,6})?$/D', $salePrice) || (float)$salePrice >= (float)$price))
                || mb_strlen($description) > 5000
                || mb_strlen($sizeOptions) > 500
                || mb_strlen($colorOptions) > 500
            ) {
                jsonResponse(['success' => false, 'error' => 'Enter valid storefront details. Sale price must be lower than the regular price.'], 400);
            }
            $category = trim((string)($input['category'] ?? ''));
            $categoryCheck = $pdo->prepare('SELECT id FROM categories WHERE shop_id = :shop_id AND name = :name');
            $categoryCheck->execute([':shop_id' => $shopId, ':name' => $category]);
            if ($category === '' || !$categoryCheck->fetchColumn()) {
                jsonResponse(['success' => false, 'error' => 'Choose an existing category. Add categories in the Categories module first.'], 400);
            }
            $skuCheck = $pdo->prepare('SELECT id FROM products WHERE shop_id = :shop_id AND sku = :sku LIMIT 1');
            $skuCheck->execute([':shop_id' => $shopId, ':sku' => $sku]);
            if ($skuCheck->fetchColumn()) {
                jsonResponse(['success' => false, 'error' => 'This SKU is already used by another product in this shop'], 409);
            }
            $tax = getTaxForTransaction($pdo, $shopId, (int)($input['tax_id'] ?? 0), 'sales');
            $stmt = $pdo->prepare('INSERT INTO products (shop_id, barcode, sku, name, category, cost, price, tax_id, qty, min_stock, description, sale_price, size_options, color_options, is_featured, store_visible) VALUES (:shop_id, :barcode, :sku, :name, :category, 0, :price, :tax_id, 0, :min_stock, :description, :sale_price, :size_options, :color_options, :is_featured, :store_visible)');
            $stmt->execute([
                ':shop_id' => $shopId,
                ':barcode' => $barcode,
                ':sku' => $sku,
                ':name' => $name,
                ':category' => $category,
                ':price' => $price,
                ':tax_id' => $tax['id'] ?? null,
                ':min_stock' => $minStock,
                ':description' => $description !== '' ? $description : null,
                ':sale_price' => $salePrice !== '' ? $salePrice : null,
                ':size_options' => $sizeOptions !== '' ? $sizeOptions : null,
                ':color_options' => $colorOptions !== '' ? $colorOptions : null,
                ':is_featured' => !empty($input['is_featured']) ? 1 : 0,
                ':store_visible' => array_key_exists('store_visible', $input) ? (!empty($input['store_visible']) ? 1 : 0) : 1,
            ]);
            jsonResponse(['success' => true, 'data' => ['id' => $pdo->lastInsertId()]]);

        case 'product_update':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }

            $shopId = (int)($input['shop_id'] ?? 1);
            $productId = (int)($input['id'] ?? 0);
            $barcode = trim((string)($input['barcode'] ?? ''));
            $sku = trim((string)($input['sku'] ?? $barcode));
            $sku = $sku !== '' ? $sku : $barcode;
            $name = trim((string)($input['name'] ?? ''));
            $category = trim((string)($input['category'] ?? ''));
            $price = trim((string)($input['price'] ?? ''));
            $salePrice = trim((string)($input['sale_price'] ?? ''));
            $description = trim((string)($input['description'] ?? ''));
            $sizeOptions = trim((string)($input['size_options'] ?? ''));
            $colorOptions = trim((string)($input['color_options'] ?? ''));
            if (
                $productId <= 0
                || $barcode === ''
                || strlen($barcode) > 80
                || $sku === ''
                || strlen($sku) > 80
                || preg_match('/^.{1,150}$/us', $name) !== 1
                || $category === ''
                || !preg_match('/^\d{1,10}(?:\.\d{1,6})?$/D', $price)
                || ($salePrice !== '' && !preg_match('/^\d{1,10}(?:\.\d{1,6})?$/D', $salePrice))
                || ($salePrice !== '' && (float)$salePrice >= (float)$price)
                || mb_strlen($description) > 5000
                || mb_strlen($sizeOptions) > 500
                || mb_strlen($colorOptions) > 500
            ) {
                jsonResponse(['success' => false, 'error' => 'Enter valid product details. Sale price must be lower than the regular price; description and options have length limits.'], 400);
            }

            $productCheck = $pdo->prepare('SELECT id FROM products WHERE id = :id AND shop_id = :shop_id');
            $productCheck->execute([':id' => $productId, ':shop_id' => $shopId]);
            if (!$productCheck->fetchColumn()) {
                jsonResponse(['success' => false, 'error' => 'Product was not found for this shop'], 404);
            }

            $categoryCheck = $pdo->prepare('SELECT id FROM categories WHERE shop_id = :shop_id AND name = :name LIMIT 1');
            $categoryCheck->execute([':shop_id' => $shopId, ':name' => $category]);
            if (!$categoryCheck->fetchColumn()) {
                jsonResponse(['success' => false, 'error' => 'Choose an existing category for this shop'], 400);
            }

            $barcodeCheck = $pdo->prepare('SELECT id FROM products WHERE shop_id = :shop_id AND barcode = :barcode AND id <> :id LIMIT 1');
            $barcodeCheck->execute([':shop_id' => $shopId, ':barcode' => $barcode, ':id' => $productId]);
            if ($barcodeCheck->fetchColumn()) {
                jsonResponse(['success' => false, 'error' => 'This barcode is already used by another product in this shop'], 409);
            }

            $skuCheck = $pdo->prepare('SELECT id FROM products WHERE shop_id = :shop_id AND sku = :sku AND id <> :id LIMIT 1');
            $skuCheck->execute([':shop_id' => $shopId, ':sku' => $sku, ':id' => $productId]);
            if ($skuCheck->fetchColumn()) {
                jsonResponse(['success' => false, 'error' => 'This SKU is already used by another product in this shop'], 409);
            }

            $update = $pdo->prepare('UPDATE products SET barcode = :barcode, sku = :sku, name = :name, category = :category, price = :price, description = :description, sale_price = :sale_price, size_options = :size_options, color_options = :color_options, is_featured = :is_featured, store_visible = :store_visible WHERE id = :id AND shop_id = :shop_id');
            $update->execute([
                ':barcode' => $barcode,
                ':sku' => $sku,
                ':name' => $name,
                ':category' => $category,
                ':price' => $price,
                ':description' => $description !== '' ? $description : null,
                ':sale_price' => $salePrice !== '' ? $salePrice : null,
                ':size_options' => $sizeOptions !== '' ? $sizeOptions : null,
                ':color_options' => $colorOptions !== '' ? $colorOptions : null,
                ':is_featured' => !empty($input['is_featured']) ? 1 : 0,
                ':store_visible' => !empty($input['store_visible']) ? 1 : 0,
                ':id' => $productId,
                ':shop_id' => $shopId,
            ]);
            jsonResponse(['success' => true, 'data' => ['id' => $productId]]);

        case 'product_images':
            if ($method !== 'GET') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $shopId = (int)($input['shop_id'] ?? 0);
            $productId = (int)($input['product_id'] ?? 0);
            if ($productId <= 0) {
                jsonResponse(['success' => false, 'error' => 'Choose a valid product'], 400);
            }
            $mainImageQuery = $pdo->prepare('SELECT image_path FROM products WHERE id = :id AND shop_id = :shop_id');
            $mainImageQuery->execute([':id' => $productId, ':shop_id' => $shopId]);
            $mainImage = $mainImageQuery->fetchColumn();
            if ($mainImage === false) {
                jsonResponse(['success' => false, 'error' => 'Product was not found for this shop'], 404);
            }
            $imageRows = $pdo->prepare(
                'SELECT id, image_path FROM product_images WHERE product_id = :product_id AND shop_id = :shop_id ' .
                'ORDER BY (image_path = :main_image) DESC, id ASC'
            );
            $imageRows->execute([
                ':product_id' => $productId,
                ':shop_id' => $shopId,
                ':main_image' => (string)$mainImage,
            ]);
            $images = array_map(static function (array $image) use ($shopId, $mainImage): array {
                return [
                    'id' => (int)$image['id'],
                    'image_url' => 'api.php?action=product_image_file&shop_id=' . (int)$shopId . '&image_id=' . (int)$image['id'] . '&v=' . substr(hash('sha256', (string)$image['image_path']), 0, 12),
                    'is_main' => $image['image_path'] === $mainImage,
                ];
            }, $imageRows->fetchAll());
            jsonResponse(['success' => true, 'data' => ['images' => $images]]);

        case 'product_image_file':
            if ($method !== 'GET') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $imageId = filter_var($input['image_id'] ?? null, FILTER_VALIDATE_INT);
            if (!$imageId || $imageId < 1) {
                jsonResponse(['success' => false, 'error' => 'Choose a valid product image'], 400);
            }
            $imageQuery = $pdo->prepare(
                'SELECT pi.image_path FROM product_images pi ' .
                'INNER JOIN products p ON p.id = pi.product_id AND p.shop_id = pi.shop_id ' .
                'WHERE pi.id = :id AND pi.shop_id = :shop_id LIMIT 1'
            );
            $imageQuery->execute([':id' => $imageId, ':shop_id' => (int)($input['shop_id'] ?? 0)]);
            serveStoreProductImage($imageQuery->fetchColumn(), $input['v'] ?? null);

        case 'product_image_update':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $shopId = (int)($input['shop_id'] ?? 1);
            $productId = (int)($input['product_id'] ?? 0);
            if ($productId <= 0) {
                jsonResponse(['success' => false, 'error' => 'Choose a valid product'], 400);
            }
            $operation = trim((string)($input['operation'] ?? ''));
            if ($operation === '') {
                $operation = !empty($input['remove_image']) ? 'delete_all'
                    : (isset($_FILES['images']) ? 'upload' : 'replace_main');
            }
            $imageId = filter_var($input['image_id'] ?? null, FILTER_VALIDATE_INT);
            $imagesToUpload = [];
            if ($operation === 'upload') {
                $imagesToUpload = parseStoreProductImageFiles($_FILES['images'] ?? null);
            } elseif (in_array($operation, ['replace', 'replace_main'], true)) {
                $image = parseStoreProductImage($_FILES['image'] ?? null);
                if (!$image) {
                    jsonResponse(['success' => false, 'error' => 'Choose a product image to upload'], 400);
                }
                $imagesToUpload[] = $image;
            } elseif (!in_array($operation, ['set_main', 'delete', 'delete_all'], true)) {
                jsonResponse(['success' => false, 'error' => 'Choose a valid product image action'], 400);
            }
            if (in_array($operation, ['replace', 'set_main', 'delete'], true) && (!$imageId || $imageId < 1)) {
                jsonResponse(['success' => false, 'error' => 'Choose a valid product image'], 400);
            }

            $createdPaths = [];
            $removedPaths = [];
            $pdo->beginTransaction();
            try {
                $productQuery = $pdo->prepare('SELECT image_path FROM products WHERE id = :id AND shop_id = :shop_id FOR UPDATE');
                $productQuery->execute([':id' => $productId, ':shop_id' => $shopId]);
                $mainImage = $productQuery->fetchColumn();
                if ($mainImage === false) {
                    $pdo->rollBack();
                    jsonResponse(['success' => false, 'error' => 'Product was not found for this shop'], 404);
                }
                $imageRows = $pdo->prepare('SELECT id, image_path FROM product_images WHERE product_id = :product_id AND shop_id = :shop_id FOR UPDATE');
                $imageRows->execute([':product_id' => $productId, ':shop_id' => $shopId]);
                $currentImages = $imageRows->fetchAll();
                $imageById = [];
                foreach ($currentImages as $currentImage) {
                    $imageById[(int)$currentImage['id']] = $currentImage;
                }
                $insertImage = $pdo->prepare('INSERT INTO product_images (shop_id, product_id, image_path) VALUES (:shop_id, :product_id, :image_path)');
                $updateMain = $pdo->prepare('UPDATE products SET image_path = :image_path WHERE id = :id AND shop_id = :shop_id');
                $newMainImage = is_string($mainImage) ? $mainImage : null;

                if ($operation === 'upload') {
                    if (count($currentImages) + count($imagesToUpload) > 8) {
                        $pdo->rollBack();
                        jsonResponse(['success' => false, 'error' => 'A product can have up to 8 images. Remove an image before adding more.'], 400);
                    }
                    foreach ($imagesToUpload as $image) {
                        $imagePath = storeStoreProductImage($image);
                        $createdPaths[] = $imagePath;
                        $insertImage->execute([':shop_id' => $shopId, ':product_id' => $productId, ':image_path' => $imagePath]);
                        if ($newMainImage === null) {
                            $newMainImage = $imagePath;
                        }
                    }
                } elseif ($operation === 'replace_main') {
                    $imagePath = storeStoreProductImage($imagesToUpload[0]);
                    $createdPaths[] = $imagePath;
                    $mainRowId = null;
                    foreach ($currentImages as $currentImage) {
                        if ($currentImage['image_path'] === $mainImage) {
                            $mainRowId = (int)$currentImage['id'];
                            break;
                        }
                    }
                    if ($mainRowId !== null) {
                        $pdo->prepare('UPDATE product_images SET image_path = :image_path WHERE id = :id')->execute([
                            ':image_path' => $imagePath,
                            ':id' => $mainRowId,
                        ]);
                    } else {
                        $insertImage->execute([':shop_id' => $shopId, ':product_id' => $productId, ':image_path' => $imagePath]);
                    }
                    if (is_string($mainImage) && $mainImage !== '') {
                        $removedPaths[] = $mainImage;
                    }
                    $newMainImage = $imagePath;
                } elseif ($operation === 'replace') {
                    $targetImage = $imageById[(int)$imageId] ?? null;
                    if ($targetImage === null) {
                        $pdo->rollBack();
                        jsonResponse(['success' => false, 'error' => 'Product image was not found'], 404);
                    }
                    $imagePath = storeStoreProductImage($imagesToUpload[0]);
                    $createdPaths[] = $imagePath;
                    $pdo->prepare('UPDATE product_images SET image_path = :image_path WHERE id = :id AND product_id = :product_id AND shop_id = :shop_id')->execute([
                        ':image_path' => $imagePath,
                        ':id' => $imageId,
                        ':product_id' => $productId,
                        ':shop_id' => $shopId,
                    ]);
                    $removedPaths[] = $targetImage['image_path'];
                    if ($targetImage['image_path'] === $mainImage) {
                        $newMainImage = $imagePath;
                    }
                } elseif ($operation === 'set_main') {
                    $targetImage = $imageById[(int)$imageId] ?? null;
                    if ($targetImage === null) {
                        $pdo->rollBack();
                        jsonResponse(['success' => false, 'error' => 'Product image was not found'], 404);
                    }
                    $newMainImage = $targetImage['image_path'];
                } elseif ($operation === 'delete') {
                    $targetImage = $imageById[(int)$imageId] ?? null;
                    if ($targetImage === null) {
                        $pdo->rollBack();
                        jsonResponse(['success' => false, 'error' => 'Product image was not found'], 404);
                    }
                    $pdo->prepare('DELETE FROM product_images WHERE id = :id AND product_id = :product_id AND shop_id = :shop_id')->execute([
                        ':id' => $imageId,
                        ':product_id' => $productId,
                        ':shop_id' => $shopId,
                    ]);
                    $removedPaths[] = $targetImage['image_path'];
                    if ($targetImage['image_path'] === $mainImage) {
                        $remainingImage = $pdo->prepare('SELECT image_path FROM product_images WHERE product_id = :product_id AND shop_id = :shop_id ORDER BY id ASC LIMIT 1');
                        $remainingImage->execute([':product_id' => $productId, ':shop_id' => $shopId]);
                        $replacement = $remainingImage->fetchColumn();
                        $newMainImage = is_string($replacement) ? $replacement : null;
                    }
                } elseif ($operation === 'delete_all') {
                    foreach ($currentImages as $currentImage) {
                        $removedPaths[] = $currentImage['image_path'];
                    }
                    if (is_string($mainImage) && $mainImage !== '') {
                        $removedPaths[] = $mainImage;
                    }
                    $pdo->prepare('DELETE FROM product_images WHERE product_id = :product_id AND shop_id = :shop_id')->execute([
                        ':product_id' => $productId,
                        ':shop_id' => $shopId,
                    ]);
                    $newMainImage = null;
                }

                if ($newMainImage !== $mainImage) {
                    $updateMain->execute([
                        ':image_path' => $newMainImage,
                        ':id' => $productId,
                        ':shop_id' => $shopId,
                    ]);
                }
                $pdo->commit();
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                foreach ($createdPaths as $createdPath) {
                    deleteStoreProductImage($createdPath);
                }
                throw $exception;
            }
            foreach (array_unique($removedPaths) as $removedPath) {
                if (!in_array($removedPath, $createdPaths, true)) {
                    deleteStoreProductImage($removedPath);
                }
            }
            jsonResponse(['success' => true, 'data' => ['id' => $productId, 'operation' => $operation]]);

        case 'storefront_settings':
            $shopId = (int)($input['shop_id'] ?? 1);
            if ($method === 'GET') {
                $settingsQuery = $pdo->prepare('SELECT hero_title, hero_description, accent_color, delivery_enabled, pickup_enabled FROM storefront_settings WHERE shop_id = :shop_id');
                $settingsQuery->execute([':shop_id' => $shopId]);
                $settings = $settingsQuery->fetch() ?: [
                    'hero_title' => 'Find something you’ll love.',
                    'hero_description' => 'Browse our products, order in a few simple steps, and follow your order from confirmation to delivery.',
                    'accent_color' => '#126c68',
                    'delivery_enabled' => 1,
                    'pickup_enabled' => 1,
                ];
                jsonResponse(['success' => true, 'data' => $settings]);
            }
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $heroTitle = trim((string)($input['hero_title'] ?? ''));
            $heroDescription = trim((string)($input['hero_description'] ?? ''));
            $accentColor = trim((string)($input['accent_color'] ?? ''));
            $deliveryEnabled = !empty($input['delivery_enabled']) ? 1 : 0;
            $pickupEnabled = !empty($input['pickup_enabled']) ? 1 : 0;
            if ($heroTitle === '' || mb_strlen($heroTitle) > 120 || mb_strlen($heroDescription) > 500 || !preg_match('/^#[0-9a-fA-F]{6}$/D', $accentColor) || (!$deliveryEnabled && !$pickupEnabled)) {
                jsonResponse(['success' => false, 'error' => 'Enter valid storefront text, a hex brand color, and enable at least one fulfillment option'], 400);
            }
            $pdo->prepare(
                'INSERT INTO storefront_settings (shop_id, hero_title, hero_description, accent_color, delivery_enabled, pickup_enabled) ' .
                'VALUES (:shop_id, :hero_title, :hero_description, :accent_color, :delivery_enabled, :pickup_enabled) ' .
                'ON DUPLICATE KEY UPDATE hero_title = VALUES(hero_title), hero_description = VALUES(hero_description), accent_color = VALUES(accent_color), delivery_enabled = VALUES(delivery_enabled), pickup_enabled = VALUES(pickup_enabled)'
            )->execute([
                ':shop_id' => $shopId,
                ':hero_title' => $heroTitle,
                ':hero_description' => $heroDescription,
                ':accent_color' => $accentColor,
                ':delivery_enabled' => $deliveryEnabled,
                ':pickup_enabled' => $pickupEnabled,
            ]);
            jsonResponse(['success' => true, 'data' => ['shop_id' => $shopId]]);

        case 'store_coupons':
            if ($method !== 'GET') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $couponQuery = $pdo->prepare('SELECT id, code, discount_type, discount_value, starts_at, ends_at, max_redemptions, redemption_count, is_active FROM store_coupons WHERE shop_id = :shop_id ORDER BY created_at DESC, id DESC');
            $couponQuery->execute([':shop_id' => (int)($input['shop_id'] ?? 1)]);
            jsonResponse(['success' => true, 'data' => $couponQuery->fetchAll()]);

        case 'store_coupon_save':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $shopId = (int)($input['shop_id'] ?? 1);
            $couponId = (int)($input['id'] ?? 0);
            $code = strtoupper(trim((string)($input['code'] ?? '')));
            $discountType = (string)($input['discount_type'] ?? '');
            $discountValue = trim((string)($input['discount_value'] ?? ''));
            $startsAt = parseShopDateTime($input['starts_at'] ?? '');
            $endsAt = parseShopDateTime($input['ends_at'] ?? '');
            $maxRedemptionsRaw = trim((string)($input['max_redemptions'] ?? ''));
            $maxRedemptions = $maxRedemptionsRaw === '' ? null : filter_var($maxRedemptionsRaw, FILTER_VALIDATE_INT);
            if (
                !preg_match('/^[A-Z0-9_-]{3,40}$/D', $code)
                || !in_array($discountType, ['percent', 'fixed'], true)
                || !preg_match('/^\d{1,10}(?:\.\d{1,2})?$/D', $discountValue)
                || (float)$discountValue <= 0
                || ($discountType === 'percent' && (float)$discountValue > 100)
                || ($maxRedemptionsRaw !== '' && ($maxRedemptions === false || $maxRedemptions < 1))
                || (trim((string)($input['starts_at'] ?? '')) !== '' && $startsAt === null)
                || (trim((string)($input['ends_at'] ?? '')) !== '' && $endsAt === null)
                || ($startsAt !== null && $endsAt !== null && $endsAt <= $startsAt)
            ) {
                jsonResponse(['success' => false, 'error' => 'Enter a valid coupon code, discount, optional dates and redemption limit'], 400);
            }
            try {
                if ($couponId > 0) {
                    $existingCoupon = $pdo->prepare('SELECT id FROM store_coupons WHERE id = :id AND shop_id = :shop_id');
                    $existingCoupon->execute([':id' => $couponId, ':shop_id' => $shopId]);
                    if (!$existingCoupon->fetchColumn()) {
                        jsonResponse(['success' => false, 'error' => 'Coupon not found'], 404);
                    }
                    $sql = 'UPDATE store_coupons SET code = :code, discount_type = :discount_type, discount_value = :discount_value, starts_at = :starts_at, ends_at = :ends_at, max_redemptions = :max_redemptions, is_active = :is_active WHERE id = :id AND shop_id = :shop_id';
                    $params = [':id' => $couponId, ':shop_id' => $shopId];
                } else {
                    $sql = 'INSERT INTO store_coupons (shop_id, code, discount_type, discount_value, starts_at, ends_at, max_redemptions, is_active) VALUES (:shop_id, :code, :discount_type, :discount_value, :starts_at, :ends_at, :max_redemptions, :is_active)';
                    $params = [':shop_id' => $shopId];
                }
                $params += [
                    ':code' => $code,
                    ':discount_type' => $discountType,
                    ':discount_value' => $discountValue,
                    ':starts_at' => $startsAt,
                    ':ends_at' => $endsAt,
                    ':max_redemptions' => $maxRedemptions,
                    ':is_active' => !empty($input['is_active']) ? 1 : 0,
                ];
                $pdo->prepare($sql)->execute($params);
            } catch (PDOException $exception) {
                if ((string)$exception->getCode() === '23000') {
                    jsonResponse(['success' => false, 'error' => 'That coupon code is already in use for this shop'], 409);
                }
                throw $exception;
            }
            jsonResponse(['success' => true, 'data' => ['id' => $couponId ?: (int)$pdo->lastInsertId()]]);

        case 'store_coupon_delete':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $couponId = (int)($input['id'] ?? 0);
            if ($couponId <= 0) {
                jsonResponse(['success' => false, 'error' => 'Choose a valid coupon'], 400);
            }
            $pdo->prepare('DELETE FROM store_coupons WHERE id = :id AND shop_id = :shop_id')->execute([
                ':id' => $couponId,
                ':shop_id' => (int)($input['shop_id'] ?? 1),
            ]);
            jsonResponse(['success' => true, 'data' => ['id' => $couponId]]);

        case 'supplier':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $shopId = (int)($input['shop_id'] ?? 1);
            $stmt = $pdo->prepare('INSERT INTO suppliers (shop_id, name, phone, balance) VALUES (:shop_id, :name, :phone, :balance)');
            $stmt->execute([
                ':shop_id' => $shopId,
                ':name' => trim((string)($input['name'] ?? '')),
                ':phone' => trim((string)($input['phone'] ?? '')),
                ':balance' => (float)($input['balance'] ?? 0),
            ]);
            jsonResponse(['success' => true, 'data' => ['id' => $pdo->lastInsertId()]]);

        case 'customer':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $shopId = (int)($input['shop_id'] ?? 1);
            $stmt = $pdo->prepare('INSERT INTO customers (shop_id, name, phone, debt) VALUES (:shop_id, :name, :phone, :debt)');
            $stmt->execute([
                ':shop_id' => $shopId,
                ':name' => trim((string)($input['name'] ?? '')),
                ':phone' => trim((string)($input['phone'] ?? '')),
                ':debt' => (float)($input['debt'] ?? 0),
            ]);
            jsonResponse(['success' => true, 'data' => ['id' => $pdo->lastInsertId()]]);

        case 'employee':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            if ($authUser['role'] !== 'admin' && $authUser['role'] !== 'shopkeeper') {
                jsonResponse(['success' => false, 'error' => 'Only administrators and shopkeepers can manage employee accounts'], 403);
            }

            $shopId = (int)($input['shop_id'] ?? 1);
            $employeeId = (int)($input['id'] ?? 0);
            $name = trim((string)($input['name'] ?? ''));
            $role = trim((string)($input['role'] ?? ''));
            $salaryInput = $input['salary'] ?? null;
            $email = strtolower(trim((string)($input['email'] ?? '')));
            $password = (string)($input['password'] ?? '');
            $requestedPermissions = $input['permissions'] ?? [];
            if (is_string($requestedPermissions)) {
                $requestedPermissions = [$requestedPermissions];
            }
            $availableModules = array_diff(appModules(), ['admin', 'users', 'employees']);
            $authorizedModules = $authUser['role'] === 'admin'
                ? $availableModules
                : array_intersect($availableModules, userPermissions($authUser));
            $permissions = is_array($requestedPermissions)
                ? array_values(array_intersect(array_unique($requestedPermissions), $authorizedModules))
                : [];

            if ($shopId <= 0 || preg_match('/^.{1,150}$/us', $name) !== 1 || preg_match('/^.{1,80}$/us', $role) !== 1 || !is_numeric($salaryInput) || (float)$salaryInput < 0) {
                jsonResponse(['success' => false, 'error' => 'Enter a valid name, role and non-negative salary'], 400);
            }

            if ($employeeId > 0) {
                $managerFilter = $authUser['role'] === 'admin' ? '' : ' AND (u.manager_id = :manager_id OR u.id IS NULL)';
                $exists = $pdo->prepare(
                    'SELECT e.id, u.id AS account_id FROM employees e ' .
                    'LEFT JOIN users u ON u.employee_id = e.id AND u.role = "employee" ' .
                    'WHERE e.id = :id AND e.shop_id = :shop_id' . $managerFilter
                );
                $parameters = [':id' => $employeeId, ':shop_id' => $shopId];
                if ($authUser['role'] !== 'admin') {
                    $parameters[':manager_id'] = (int)$authUser['id'];
                }
                $exists->execute($parameters);
                $employee = $exists->fetch();
                if (!$employee) {
                    jsonResponse(['success' => false, 'error' => 'Employee was not found for this shop'], 404);
                }

                if ($email !== '' || $password !== '' || $employee['account_id']) {
                    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || count($permissions) === 0) {
                        jsonResponse(['success' => false, 'error' => 'Enter a valid employee email and select at least one authority'], 400);
                    }
                    if (!$employee['account_id'] && strlen($password) < 12) {
                        jsonResponse(['success' => false, 'error' => 'Employee password must be at least 12 characters'], 400);
                    }
                    if ($employee['account_id'] && $password !== '' && strlen($password) < 12) {
                        jsonResponse(['success' => false, 'error' => 'A new employee password must be at least 12 characters'], 400);
                    }
                }

                $pdo->beginTransaction();
                try {
                    $stmt = $pdo->prepare('UPDATE employees SET name = :name, role = :role, salary = :salary WHERE id = :id AND shop_id = :shop_id');
                    $stmt->execute([
                        ':name' => $name,
                        ':role' => $role,
                        ':salary' => (float)$salaryInput,
                        ':id' => $employeeId,
                        ':shop_id' => $shopId,
                    ]);

                    if ($email !== '' || $employee['account_id']) {
                        $permissionsJson = json_encode($permissions, JSON_THROW_ON_ERROR);
                        if ($employee['account_id']) {
                            $sql = 'UPDATE users SET name = :name, email = :email, permissions_json = :permissions';
                            $params = [
                                ':name' => $name,
                                ':email' => $email,
                                ':permissions' => $permissionsJson,
                                ':id' => $employee['account_id'],
                            ];
                            if ($password !== '') {
                                $sql .= ', password_hash = :password_hash';
                                $params[':password_hash'] = password_hash($password, PASSWORD_DEFAULT);
                            }
                            $pdo->prepare($sql . ' WHERE id = :id AND employee_id = :employee_id')->execute($params + [':employee_id' => $employeeId]);
                        } else {
                            $pdo->prepare(
                                'INSERT INTO users (shop_id, employee_id, manager_id, name, email, password_hash, role, permissions_json, is_active) ' .
                                'VALUES (:shop_id, :employee_id, :manager_id, :name, :email, :password_hash, "employee", :permissions, 1)'
                            )->execute([
                                ':shop_id' => $shopId,
                                ':employee_id' => $employeeId,
                                ':manager_id' => (int)$authUser['id'],
                                ':name' => $name,
                                ':email' => $email,
                                ':password_hash' => password_hash($password, PASSWORD_DEFAULT),
                                ':permissions' => $permissionsJson,
                            ]);
                        }
                    }
                    $pdo->commit();
                } catch (Throwable $exception) {
                    if ($pdo->inTransaction()) {
                        $pdo->rollBack();
                    }
                    throw $exception;
                }
                jsonResponse(['success' => true, 'data' => ['id' => $employeeId]]);
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12 || count($permissions) === 0) {
                jsonResponse(['success' => false, 'error' => 'Enter a valid employee email, password with at least 12 characters and at least one authority'], 400);
            }

            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare('INSERT INTO employees (shop_id, name, role, salary) VALUES (:shop_id, :name, :role, :salary)');
                $stmt->execute([
                    ':shop_id' => $shopId,
                    ':name' => $name,
                    ':role' => $role,
                    ':salary' => (float)$salaryInput,
                ]);
                $employeeId = (int)$pdo->lastInsertId();
                $pdo->prepare(
                    'INSERT INTO users (shop_id, employee_id, manager_id, name, email, password_hash, role, permissions_json, is_active) ' .
                    'VALUES (:shop_id, :employee_id, :manager_id, :name, :email, :password_hash, "employee", :permissions, 1)'
                )->execute([
                    ':shop_id' => $shopId,
                    ':employee_id' => $employeeId,
                    ':manager_id' => (int)$authUser['id'],
                    ':name' => $name,
                    ':email' => $email,
                    ':password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    ':permissions' => json_encode($permissions, JSON_THROW_ON_ERROR),
                ]);
                $pdo->commit();
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $exception;
            }
            jsonResponse(['success' => true, 'data' => ['id' => $employeeId]]);

        case 'employee_delete':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            if ($authUser['role'] !== 'admin' && $authUser['role'] !== 'shopkeeper') {
                jsonResponse(['success' => false, 'error' => 'Only administrators and shopkeepers can manage employee accounts'], 403);
            }

            $shopId = (int)($input['shop_id'] ?? 1);
            $employeeId = (int)($input['id'] ?? 0);
            if ($shopId <= 0 || $employeeId <= 0) {
                jsonResponse(['success' => false, 'error' => 'A valid employee is required'], 400);
            }

            $stmt = $pdo->prepare('DELETE FROM employees WHERE id = :id AND shop_id = :shop_id');
            $stmt->execute([':id' => $employeeId, ':shop_id' => $shopId]);
            if ($stmt->rowCount() === 0) {
                jsonResponse(['success' => false, 'error' => 'Employee was not found for this shop'], 404);
            }
            jsonResponse(['success' => true, 'data' => ['id' => $employeeId]]);

        case 'expense':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $shopId = (int)($input['shop_id'] ?? 1);
            $description = trim((string)($input['description'] ?? ''));
            $category = trim((string)($input['category'] ?? 'Other'));
            $amount = round((float)($input['amount'] ?? 0), 2);
            if ($description === '' || $amount <= 0) {
                jsonResponse(['success' => false, 'error' => 'Enter an expense description and a positive amount'], 400);
            }
            $taxId = (int)($input['tax_id'] ?? 0);
            $tax = getTaxForTransaction($pdo, $shopId, $taxId, 'purchases');
            $taxAmount = $tax ? round($amount * $tax['rate'] / 100, 2) : 0.0;
            $grossAmount = $amount + $taxAmount;
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare('INSERT INTO expenses (shop_id, description, category, amount, tax_id, tax_amount) VALUES (:shop_id, :description, :category, :amount, :tax_id, :tax_amount)');
                $stmt->execute([
                    ':shop_id' => $shopId,
                    ':description' => $description,
                    ':category' => $category,
                    ':amount' => $amount,
                    ':tax_id' => $tax['id'] ?? null,
                    ':tax_amount' => $taxAmount,
                ]);
                $expenseId = (int)$pdo->lastInsertId();
                $accounts = ensureAccountingDefaults($pdo, $shopId);
                $lines = [
                    ['account_id' => $accounts['operating_expense'], 'debit' => $amount, 'label' => $description],
                    ['account_id' => $accounts['cash'], 'credit' => $grossAmount, 'label' => $description],
                ];
                if ($taxAmount > 0 && $tax) {
                    $lines[] = ['account_id' => $tax['account_id'], 'debit' => $taxAmount, 'tax_id' => $tax['id'], 'label' => $tax['name']];
                }
                postJournalEntry($pdo, $shopId, date('Y-m-d'), 'EXPENSES', $description, $lines, 'expense', $expenseId, 'EXP-' . $expenseId);
                $pdo->commit();
                jsonResponse(['success' => true, 'data' => ['id' => $expenseId, 'total' => $grossAmount, 'tax' => $taxAmount]]);
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $exception;
            }

        case 'sale':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }

            $saleDate = date('Y-m-d');
            $shopId = (int)($input['shop_id'] ?? 1);
            $customerId = !empty($input['customer_id']) ? (int)$input['customer_id'] : null;
            $paymentMethod = trim((string)($input['payment_method'] ?? 'Cash'));
            if ($paymentMethod === 'Client No') {
                $paymentMethod = 'EVC Plus';
            }
            $isCredit = strcasecmp($paymentMethod, 'Credit') === 0;
            $paymentNumber = trim((string)($input['payment_number'] ?? ''));
            if (!in_array($paymentMethod, ['Cash', 'Mobile Money', 'Credit', 'EVC Plus'], true)) {
                jsonResponse(['success' => false, 'error' => 'Choose a valid payment method'], 400);
            }
            if (
                $paymentMethod === 'EVC Plus'
                && (
                    !preg_match('/^[0-9+()\-\s]{5,40}$/D', $paymentNumber)
                    || preg_match_all('/[0-9]/', $paymentNumber) < 5
                )
            ) {
                jsonResponse(['success' => false, 'error' => 'Enter the EVC Plus receiving number'], 400);
            }
            if ($paymentMethod !== 'EVC Plus') {
                $paymentNumber = '';
            }
            if ($isCredit && $customerId === null) {
                jsonResponse(['success' => false, 'error' => 'Select a customer for a credit sale'], 400);
            }
            $items = $input['items'] ?? [];
            if (!is_array($items) || $items === []) {
                jsonResponse(['success' => false, 'error' => 'Add at least one product to the sale'], 400);
            }

            $pdo->beginTransaction();
            try {
                if ($customerId !== null) {
                    $customerCheck = $pdo->prepare('SELECT id FROM customers WHERE id = :id AND shop_id = :shop_id');
                    $customerCheck->execute([':id' => $customerId, ':shop_id' => $shopId]);
                    if (!$customerCheck->fetchColumn()) {
                        throw new InvalidArgumentException('Customer was not found for this shop');
                    }
                }

                $accounts = ensureAccountingDefaults($pdo, $shopId);
                $sequenceInsert = $pdo->prepare(
                    'INSERT IGNORE INTO sale_invoice_sequences (shop_id, next_number) VALUES (:shop_id, 23412)'
                );
                $sequenceInsert->execute([':shop_id' => $shopId]);
                $sequenceQuery = $pdo->prepare(
                    'SELECT next_number FROM sale_invoice_sequences WHERE shop_id = :shop_id FOR UPDATE'
                );
                $sequenceQuery->execute([':shop_id' => $shopId]);
                $invoiceNumber = (int)$sequenceQuery->fetchColumn();
                if ($invoiceNumber < 1) {
                    throw new RuntimeException('Unable to allocate a sales invoice number');
                }
                $sequenceUpdate = $pdo->prepare(
                    'UPDATE sale_invoice_sequences SET next_number = :next_number WHERE shop_id = :shop_id'
                );
                $sequenceUpdate->execute([':next_number' => $invoiceNumber + 1, ':shop_id' => $shopId]);
                $invoiceNo = 'INV-' . $invoiceNumber;

                $productQuery = $pdo->prepare('SELECT id, name, cost, price, qty, tax_id FROM products WHERE id = :product_id AND shop_id = :shop_id FOR UPDATE');
                $itemsToPost = [];
                $subtotal = 0.0;
                $taxTotal = 0.0;
                $costTotal = 0.0;
                $taxLines = [];
                foreach ($items as $item) {
                    $qty = (int)($item['qty'] ?? 0);
                    $productId = (int)($item['product_id'] ?? 0);
                    if ($qty <= 0 || $productId <= 0) {
                        throw new InvalidArgumentException('Sale items must have a valid product and quantity');
                    }
                    $productQuery->execute([':product_id' => $productId, ':shop_id' => $shopId]);
                    $product = $productQuery->fetch();
                    if (!$product) {
                        throw new InvalidArgumentException('Product was not found for this shop');
                    }
                    $unitPriceRaw = $item['unit_price'] ?? null;
                    if ($unitPriceRaw !== null && !preg_match('/^\d{1,10}(?:\.\d{1,6})?$/D', trim((string)$unitPriceRaw))) {
                        throw new InvalidArgumentException('Sale item price must have no more than six decimal places');
                    }
                    $price = round(
                        $unitPriceRaw === null ? (float)$product['price'] : (float)$unitPriceRaw,
                        6
                    );
                    $lineTotal = round($qty * $price, 2);
                    $unitCost = round((float)$product['cost'], 6);
                    $tax = getTaxForTransaction($pdo, $shopId, (int)($product['tax_id'] ?? 0), 'sales');
                    $lineTax = $tax ? round($lineTotal * $tax['rate'] / 100, 2) : 0.0;
                    $subtotal += $lineTotal;
                    $taxTotal += $lineTax;
                    $costTotal += round($qty * $unitCost, 2);
                    if ($tax && $lineTax > 0) {
                        $taxLines[$tax['id']]['account_id'] = $tax['account_id'];
                        $taxLines[$tax['id']]['tax_id'] = $tax['id'];
                        $taxLines[$tax['id']]['label'] = $tax['name'];
                        $taxLines[$tax['id']]['amount'] = ($taxLines[$tax['id']]['amount'] ?? 0) + $lineTax;
                    }
                    $itemsToPost[] = [
                        'product_id' => $productId,
                        'qty' => $qty,
                        'price' => $price,
                        'cost' => $unitCost,
                        'line_total' => $lineTotal,
                        'tax' => $tax,
                        'tax_amount' => $lineTax,
                    ];
                }

                $total = round($subtotal + $taxTotal, 2);
                $saleStmt = $pdo->prepare('INSERT INTO sales (shop_id, customer_id, invoice_no, sale_date, payment_method, payment_number, total) VALUES (:shop_id, :customer_id, :invoice_no, :sale_date, :payment_method, :payment_number, :total)');
                $saleStmt->execute([
                    ':shop_id' => $shopId,
                    ':customer_id' => $customerId,
                    ':invoice_no' => $invoiceNo,
                    ':sale_date' => $saleDate,
                    ':payment_method' => $paymentMethod,
                    ':payment_number' => $paymentNumber !== '' ? $paymentNumber : null,
                    ':total' => $total,
                ]);
                $saleId = (int)$pdo->lastInsertId();

                $lines = [[
                    'account_id' => $isCredit ? $accounts['receivable'] : $accounts[paymentAccountKey($paymentMethod)],
                    'partner_type' => $isCredit ? 'customer' : null,
                    'partner_id' => $isCredit ? $customerId : null,
                    'debit' => $total,
                    'label' => $isCredit ? 'Credit sale' : $paymentMethod . ' sale',
                ]];
                if ($subtotal > 0) {
                    $lines[] = ['account_id' => $accounts['sales'], 'credit' => $subtotal, 'label' => 'Sales revenue'];
                }
                foreach ($taxLines as $taxLine) {
                    $lines[] = [
                        'account_id' => $taxLine['account_id'],
                        'credit' => round($taxLine['amount'], 2),
                        'tax_id' => $taxLine['tax_id'],
                        'label' => $taxLine['label'],
                    ];
                }
                if ($costTotal > 0) {
                    $lines[] = ['account_id' => $accounts['cogs'], 'debit' => $costTotal, 'label' => 'Cost of goods sold'];
                    $lines[] = ['account_id' => $accounts['inventory'], 'credit' => $costTotal, 'label' => 'Inventory relieved'];
                }

                $saleItemInsert = $pdo->prepare(
                    'INSERT INTO sale_items (sale_id, product_id, qty, unit_price, unit_cost, line_total, tax_id, tax_amount) ' .
                    'VALUES (:sale_id, :product_id, :qty, :unit_price, :unit_cost, :line_total, :tax_id, :tax_amount)'
                );
                foreach ($itemsToPost as $saleItem) {
                    $saleItemInsert->execute([
                        ':sale_id' => $saleId,
                        ':product_id' => $saleItem['product_id'],
                        ':qty' => $saleItem['qty'],
                        ':unit_price' => $saleItem['price'],
                        ':unit_cost' => $saleItem['cost'],
                        ':line_total' => $saleItem['line_total'],
                        ':tax_id' => $saleItem['tax']['id'] ?? null,
                        ':tax_amount' => $saleItem['tax_amount'],
                    ]);
                    $pdo->prepare('UPDATE products SET qty = qty - :qty WHERE id = :product_id AND shop_id = :shop_id')->execute([
                        ':qty' => $saleItem['qty'],
                        ':product_id' => $saleItem['product_id'],
                        ':shop_id' => $shopId,
                    ]);
                    $pdo->prepare('INSERT INTO stock_movements (shop_id, product_id, movement_type, qty, note) VALUES (:shop_id, :product_id, "Sale", :qty, :note)')->execute([
                        ':shop_id' => $shopId,
                        ':product_id' => $saleItem['product_id'],
                        ':qty' => -$saleItem['qty'],
                        ':note' => 'POS sale #' . $saleId,
                    ]);
                }

                if ($isCredit && $total > 0) {
                    $customer = $pdo->prepare('UPDATE customers SET debt = debt + :total WHERE id = :customer_id AND shop_id = :shop_id');
                    $customer->execute([':total' => $total, ':customer_id' => $customerId, ':shop_id' => $shopId]);
                    if ($customer->rowCount() !== 1) {
                        throw new RuntimeException('Customer was not found for this shop');
                    }
                    $pdo->prepare(
                        'INSERT INTO party_account_entries (shop_id, party_type, party_id, entry_type, amount, description, reference_type, reference_id) ' .
                        'VALUES (:shop_id, "customer", :party_id, "charge", :amount, :description, "sale", :reference_id)'
                    )->execute([
                        ':shop_id' => $shopId,
                        ':party_id' => $customerId,
                        ':amount' => $total,
                        ':description' => 'Credit sale #' . $saleId,
                        ':reference_id' => $saleId,
                    ]);
                }

                postJournalEntry($pdo, $shopId, $saleDate, 'SALES', 'Point of sale ' . $invoiceNo, $lines, 'sale', $saleId, $invoiceNo);
                $pdo->commit();
                jsonResponse(['success' => true, 'data' => ['sale_id' => $saleId, 'invoice_no' => $invoiceNo, 'sale_date' => $saleDate, 'total' => $total, 'subtotal' => $subtotal, 'tax' => $taxTotal]]);
            } catch (InvalidArgumentException $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                jsonResponse(['success' => false, 'error' => $exception->getMessage()], 400);
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $exception;
            }

        case 'purchase':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }

            $shopId = (int)($input['shop_id'] ?? 1);
            $supplierId = (int)($input['supplier_id'] ?? 0);
            $invoiceNo = trim((string)($input['invoice_no'] ?? ''));
            $purchaseDate = trim((string)($input['purchase_date'] ?? ''));
            $purchaseType = ucfirst(strtolower(trim((string)($input['purchase_type'] ?? 'Local'))));
            $destination = trim((string)($input['destination'] ?? 'Store'));
            $remarks = trim((string)($input['remarks'] ?? ''));
            $paymentTerms = trim((string)($input['payment_terms'] ?? ''));
            $dueDate = trim((string)($input['due_date'] ?? ''));
            $discountRaw = trim((string)($input['discount_amount'] ?? ''));
            $shippingRaw = trim((string)($input['shipping_cost'] ?? ''));
            $discountAmount = $discountRaw === '' ? 0.0 : (is_numeric($discountRaw) ? round((float)$discountRaw, 2) : NAN);
            $shippingCost = $shippingRaw === '' ? 0.0 : (is_numeric($shippingRaw) ? round((float)$shippingRaw, 2) : NAN);
            $paymentMethod = ucfirst(strtolower(trim((string)($input['payment_method'] ?? 'Cash'))));
            $items = $input['items'] ?? [[
                'product_id' => $input['product_id'] ?? 0,
                'qty' => $input['qty'] ?? 0,
                'unit_cost' => $input['unit_cost'] ?? 0,
                'tax_id' => $input['tax_id'] ?? 0,
            ]];
            if (is_string($items)) {
                $decodedItems = json_decode($items, true);
                $items = is_array($decodedItems) ? $decodedItems : [];
            }
            $dateParts = preg_match('/^\d{4}-\d{2}-\d{2}$/', $purchaseDate) ? explode('-', $purchaseDate) : [];
            $validPurchaseDate = count($dateParts) === 3 && checkdate((int)$dateParts[1], (int)$dateParts[2], (int)$dateParts[0]);
            $dueDateParts = preg_match('/^\d{4}-\d{2}-\d{2}$/', $dueDate) ? explode('-', $dueDate) : [];
            $validDueDate = $dueDate === '' || (count($dueDateParts) === 3 && checkdate((int)$dueDateParts[1], (int)$dueDateParts[2], (int)$dueDateParts[0]) && $dueDate >= $purchaseDate);

            if (
                $supplierId <= 0 || $invoiceNo === '' || strlen($invoiceNo) > 100 || !$validPurchaseDate
                || !in_array($purchaseType, ['Local', 'International'], true) || $destination === '' || strlen($destination) > 100
                || strlen($remarks) > 500
                || !in_array($paymentMethod, ['Cash', 'Credit'], true) || !is_array($items) || $items === []
                || strlen($paymentTerms) > 100 || !$validDueDate || !is_finite($discountAmount) || $discountAmount < 0
                || !is_finite($shippingCost) || $shippingCost < 0
            ) {
                jsonResponse(['success' => false, 'error' => 'Enter valid supplier, invoice, date, optional terms and non-negative adjustment values, and add at least one product line'], 400);
            }

            $validatedItems = [];
            $productCheck = $pdo->prepare('SELECT id FROM products WHERE id = :id AND shop_id = :shop_id');
            foreach ($items as $index => $item) {
                if (!is_array($item)) {
                    jsonResponse(['success' => false, 'error' => 'Purchase line ' . ($index + 1) . ' is invalid'], 400);
                }
                $productId = (int)($item['product_id'] ?? 0);
                $qty = (int)($item['qty'] ?? 0);
                $unitCostRaw = trim((string)($item['unit_cost'] ?? ''));
                if (!preg_match('/^\d{1,10}(?:\.\d{1,6})?$/D', $unitCostRaw)) {
                    jsonResponse(['success' => false, 'error' => 'Purchase line ' . ($index + 1) . ' unit cost must have no more than six decimal places'], 400);
                }
                $unitCost = round((float)$unitCostRaw, 6);
                if ($productId <= 0 || $qty <= 0 || $unitCost <= 0) {
                    jsonResponse(['success' => false, 'error' => 'Every purchase line requires a product, received quantity and unit cost'], 400);
                }
                $productCheck->execute([':id' => $productId, ':shop_id' => $shopId]);
                if (!$productCheck->fetchColumn()) {
                    jsonResponse(['success' => false, 'error' => 'A purchase product was not found for this shop'], 404);
                }
                $tax = getTaxForTransaction($pdo, $shopId, (int)($item['tax_id'] ?? 0), 'purchases');
                $subtotal = round($qty * $unitCost, 2);
                $validatedItems[] = [
                    'product_id' => $productId,
                    'qty' => $qty,
                    'unit_cost' => $unitCost,
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                ];
            }

            $invoiceSubtotalBeforeAdjustments = array_sum(array_column($validatedItems, 'subtotal'));
            if ($discountAmount > $invoiceSubtotalBeforeAdjustments) {
                jsonResponse(['success' => false, 'error' => 'Invoice discount cannot exceed the product subtotal'], 400);
            }
            $discountCents = (int)round($discountAmount * 100);
            $shippingCents = (int)round($shippingCost * 100);
            $allocatedDiscountCents = 0;
            $allocatedShippingCents = 0;
            $lastItemIndex = count($validatedItems) - 1;
            foreach ($validatedItems as $index => &$item) {
                $remainingDiscountCents = $discountCents - $allocatedDiscountCents;
                $remainingShippingCents = $shippingCents - $allocatedShippingCents;
                $lineDiscountCents = $index === $lastItemIndex
                    ? $remainingDiscountCents
                    : min($remainingDiscountCents, (int)round($discountCents * $item['subtotal'] / $invoiceSubtotalBeforeAdjustments));
                $lineShippingCents = $index === $lastItemIndex
                    ? $remainingShippingCents
                    : min($remainingShippingCents, (int)round($shippingCents * $item['subtotal'] / $invoiceSubtotalBeforeAdjustments));
                $allocatedDiscountCents += $lineDiscountCents;
                $allocatedShippingCents += $lineShippingCents;
                $lineDiscount = $lineDiscountCents / 100;
                $lineShipping = $lineShippingCents / 100;
                $item['inventory_subtotal'] = round($item['subtotal'] - $lineDiscount + $lineShipping, 2);
                $item['inventory_cost'] = round($item['unit_cost'] + (($lineShipping - $lineDiscount) / $item['qty']), 6);
                $item['tax_amount'] = $item['tax'] ? round($item['inventory_subtotal'] * $item['tax']['rate'] / 100, 2) : 0.0;
                $item['total'] = round($item['inventory_subtotal'] + $item['tax_amount'], 2);
            }
            unset($item);

            $supplierCheck = $pdo->prepare('SELECT id FROM suppliers WHERE id = :id AND shop_id = :shop_id');
            $supplierCheck->execute([':id' => $supplierId, ':shop_id' => $shopId]);
            if (!$supplierCheck->fetchColumn()) {
                jsonResponse(['success' => false, 'error' => 'Supplier was not found for this shop'], 404);
            }
            $duplicateInvoice = $pdo->prepare('SELECT id FROM purchases WHERE shop_id = :shop_id AND supplier_id = :supplier_id AND invoice_no = :invoice_no LIMIT 1');
            $duplicateInvoice->execute([':shop_id' => $shopId, ':supplier_id' => $supplierId, ':invoice_no' => $invoiceNo]);
            if ($duplicateInvoice->fetchColumn()) {
                jsonResponse(['success' => false, 'error' => 'This supplier already has a purchase with that invoice number'], 409);
            }
            $attachment = parsePurchaseAttachment($_FILES['attachment'] ?? null);

            $pdo->beginTransaction();
            $attachmentPath = null;
            try {
                if ($attachment) {
                    $attachmentPath = storePurchaseAttachment($attachment);
                }
                $sequenceInsert = $pdo->prepare(
                    'INSERT IGNORE INTO purchase_order_sequences (shop_id, next_number) VALUES (:shop_id, 1)'
                );
                $sequenceInsert->execute([':shop_id' => $shopId]);
                $sequenceQuery = $pdo->prepare(
                    'SELECT next_number FROM purchase_order_sequences WHERE shop_id = :shop_id FOR UPDATE'
                );
                $sequenceQuery->execute([':shop_id' => $shopId]);
                $orderNumber = (int)$sequenceQuery->fetchColumn();
                if ($orderNumber < 1) {
                    throw new RuntimeException('Unable to allocate a purchase order number');
                }
                $sequenceUpdate = $pdo->prepare(
                    'UPDATE purchase_order_sequences SET next_number = :next_number WHERE shop_id = :shop_id'
                );
                $sequenceUpdate->execute([':next_number' => $orderNumber + 1, ':shop_id' => $shopId]);
                $orderNo = 'PO-' . str_pad((string)$orderNumber, 8, '0', STR_PAD_LEFT);
                $purchaseStmt = $pdo->prepare(
                    'INSERT INTO purchases (shop_id, supplier_id, order_no, invoice_no, purchase_date, purchase_type, destination, remarks, payment_terms, due_date, discount_amount, shipping_cost, attachment_path, product_id, qty, unit_cost, inventory_cost, previous_cost, total, payment_method, tax_id, tax_amount) ' .
                    'VALUES (:shop_id, :supplier_id, :order_no, :invoice_no, :purchase_date, :purchase_type, :destination, :remarks, :payment_terms, :due_date, :discount_amount, :shipping_cost, :attachment_path, :product_id, :qty, :unit_cost, :inventory_cost, :previous_cost, :total, :payment_method, :tax_id, :tax_amount)'
                );
                $productCostQuery = $pdo->prepare('SELECT cost FROM products WHERE id = :product_id AND shop_id = :shop_id FOR UPDATE');
                $accounts = ensureAccountingDefaults($pdo, $shopId);
                $purchaseIds = [];
                $invoiceSubtotal = 0.0;
                $invoiceTax = 0.0;
                $invoiceTotal = 0.0;
                foreach ($validatedItems as $item) {
                    $productCostQuery->execute([':product_id' => $item['product_id'], ':shop_id' => $shopId]);
                    $previousCost = $productCostQuery->fetchColumn();
                    if ($previousCost === false) {
                        throw new RuntimeException('A purchase product is no longer available in this shop');
                    }
                    $purchaseStmt->execute([
                        ':shop_id' => $shopId,
                        ':supplier_id' => $supplierId,
                        ':order_no' => $orderNo,
                        ':invoice_no' => $invoiceNo,
                        ':purchase_date' => $purchaseDate,
                        ':purchase_type' => $purchaseType,
                        ':destination' => $destination,
                        ':remarks' => $remarks !== '' ? $remarks : null,
                        ':payment_terms' => $paymentTerms !== '' ? $paymentTerms : null,
                        ':due_date' => $dueDate !== '' ? $dueDate : null,
                        ':discount_amount' => $discountAmount,
                        ':shipping_cost' => $shippingCost,
                        ':attachment_path' => $attachmentPath,
                        ':product_id' => $item['product_id'],
                        ':qty' => $item['qty'],
                        ':unit_cost' => $item['unit_cost'],
                        ':inventory_cost' => $item['inventory_cost'],
                        ':previous_cost' => $previousCost,
                        ':total' => $item['total'],
                        ':payment_method' => $paymentMethod,
                        ':tax_id' => $item['tax']['id'] ?? null,
                        ':tax_amount' => $item['tax_amount'],
                    ]);
                    $purchaseId = (int)$pdo->lastInsertId();
                    $purchaseIds[] = $purchaseId;
                    $invoiceSubtotal += $item['subtotal'];
                    $invoiceTax += $item['tax_amount'];
                    $invoiceTotal += $item['total'];

                    $pdo->prepare('UPDATE products SET qty = qty + :qty, cost = :unit_cost WHERE id = :product_id AND shop_id = :shop_id')->execute([
                        ':qty' => $item['qty'],
                        ':unit_cost' => $item['inventory_cost'],
                        ':product_id' => $item['product_id'],
                        ':shop_id' => $shopId,
                    ]);
                    $pdo->prepare('INSERT INTO stock_movements (shop_id, product_id, movement_type, qty, note) VALUES (:shop_id, :product_id, :movement_type, :qty, :note)')->execute([
                        ':shop_id' => $shopId,
                        ':product_id' => $item['product_id'],
                        ':movement_type' => 'Purchase',
                        ':qty' => $item['qty'],
                        ':note' => 'Invoice ' . $invoiceNo,
                    ]);

                    if ($paymentMethod === 'Credit') {
                        $supplier = $pdo->prepare('UPDATE suppliers SET balance = balance + :total WHERE id = :supplier_id AND shop_id = :shop_id');
                        $supplier->execute([':total' => $item['total'], ':supplier_id' => $supplierId, ':shop_id' => $shopId]);
                        if ($supplier->rowCount() !== 1) {
                            throw new RuntimeException('Supplier was not found for this shop');
                        }
                        $entry = $pdo->prepare('INSERT INTO party_account_entries (shop_id, party_type, party_id, entry_type, amount, description, reference_type, reference_id) VALUES (:shop_id, "supplier", :party_id, "charge", :amount, :description, "purchase", :reference_id)');
                        $entry->execute([':shop_id' => $shopId, ':party_id' => $supplierId, ':amount' => $item['total'], ':description' => 'Credit purchase invoice ' . $invoiceNo, ':reference_id' => $purchaseId]);
                    }

                    $lines = [
                        ['account_id' => $accounts['inventory'], 'debit' => $item['inventory_subtotal'], 'label' => 'Inventory purchase'],
                        [
                            'account_id' => $paymentMethod === 'Credit' ? $accounts['payable'] : $accounts['cash'],
                            'partner_type' => $paymentMethod === 'Credit' ? 'supplier' : null,
                            'partner_id' => $paymentMethod === 'Credit' ? $supplierId : null,
                            'credit' => $item['total'],
                            'label' => $paymentMethod === 'Credit' ? 'Supplier payable' : 'Cash purchase',
                        ],
                    ];
                    if ($item['tax_amount'] > 0 && $item['tax']) {
                        $lines[] = ['account_id' => $item['tax']['account_id'], 'debit' => $item['tax_amount'], 'tax_id' => $item['tax']['id'], 'label' => $item['tax']['name']];
                    }
                    postJournalEntry($pdo, $shopId, $purchaseDate, 'PURCHASES', 'Purchase invoice ' . $invoiceNo, $lines, 'purchase', $purchaseId, 'PUR-' . $purchaseId);
                }
                $pdo->commit();
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                deletePurchaseAttachment($attachmentPath);
                throw $exception;
            }

            jsonResponse(['success' => true, 'data' => [
                'order_no' => $orderNo,
                'purchase_ids' => $purchaseIds,
                'invoice_no' => $invoiceNo,
                'total' => round($invoiceTotal, 2),
                'subtotal' => round($invoiceSubtotal, 2),
                'discount' => $discountAmount,
                'shipping' => $shippingCost,
                'tax' => round($invoiceTax, 2),
            ]]);

        case 'purchase_update':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $shopId = (int)($input['shop_id'] ?? 1);
            $supplierId = (int)($input['supplier_id'] ?? 0);
            $oldInvoiceNo = trim((string)($input['old_invoice_no'] ?? ''));
            $invoiceNo = trim((string)($input['invoice_no'] ?? ''));
            $purchaseDate = trim((string)($input['purchase_date'] ?? ''));
            $dateParts = preg_match('/^\d{4}-\d{2}-\d{2}$/', $purchaseDate) ? explode('-', $purchaseDate) : [];
            $validDate = count($dateParts) === 3 && checkdate((int)$dateParts[1], (int)$dateParts[2], (int)$dateParts[0]);
            if ($supplierId <= 0 || $oldInvoiceNo === '' || $invoiceNo === '' || strlen($invoiceNo) > 100 || !$validDate) {
                jsonResponse(['success' => false, 'error' => 'Enter a valid supplier, invoice number and purchase date'], 400);
            }
            $existing = $pdo->prepare('SELECT id FROM purchases WHERE shop_id = :shop_id AND supplier_id = :supplier_id AND invoice_no = :invoice_no');
            $existing->execute([':shop_id' => $shopId, ':supplier_id' => $supplierId, ':invoice_no' => $oldInvoiceNo]);
            $purchaseIds = array_map('intval', $existing->fetchAll(PDO::FETCH_COLUMN));
            if ($purchaseIds === []) {
                jsonResponse(['success' => false, 'error' => 'Purchase invoice was not found'], 404);
            }
            if ($invoiceNo !== $oldInvoiceNo) {
                $duplicate = $pdo->prepare('SELECT id FROM purchases WHERE shop_id = :shop_id AND supplier_id = :supplier_id AND invoice_no = :invoice_no LIMIT 1');
                $duplicate->execute([':shop_id' => $shopId, ':supplier_id' => $supplierId, ':invoice_no' => $invoiceNo]);
                if ($duplicate->fetchColumn()) {
                    jsonResponse(['success' => false, 'error' => 'This supplier already has a purchase with that invoice number'], 409);
                }
            }
            $pdo->beginTransaction();
            try {
                $lineMarks = implode(',', array_fill(0, count($purchaseIds), '?'));
                $reconciled = $pdo->prepare(
                    'SELECT COUNT(*) FROM journal_reconciliations r ' .
                    'JOIN journal_lines l ON l.id IN (r.debit_line_id, r.credit_line_id) ' .
                    'JOIN journal_entries j ON j.id = l.journal_entry_id ' .
                    'WHERE j.shop_id = ? AND j.source_type = "purchase" AND j.source_id IN (' . $lineMarks . ')'
                );
                $reconciled->execute(array_merge([$shopId], $purchaseIds));
                if ((int)$reconciled->fetchColumn() > 0) {
                    $pdo->rollBack();
                    jsonResponse(['success' => false, 'error' => 'This invoice has reconciled accounting entries and cannot be edited'], 409);
                }
                $update = $pdo->prepare('UPDATE purchases SET invoice_no = :invoice_no, purchase_date = :purchase_date WHERE shop_id = :shop_id AND supplier_id = :supplier_id AND invoice_no = :old_invoice_no');
                $update->execute([
                    ':invoice_no' => $invoiceNo,
                    ':purchase_date' => $purchaseDate,
                    ':shop_id' => $shopId,
                    ':supplier_id' => $supplierId,
                    ':old_invoice_no' => $oldInvoiceNo,
                ]);
                $journal = $pdo->prepare('UPDATE journal_entries SET entry_date = :purchase_date, description = :description WHERE shop_id = :shop_id AND source_type = "purchase" AND source_id = :source_id');
                $partyEntry = $pdo->prepare('UPDATE party_account_entries SET description = :description WHERE shop_id = :shop_id AND reference_type = "purchase" AND reference_id = :source_id');
                foreach ($purchaseIds as $purchaseId) {
                    $description = 'Purchase invoice ' . $invoiceNo;
                    $journal->execute([':purchase_date' => $purchaseDate, ':description' => $description, ':shop_id' => $shopId, ':source_id' => $purchaseId]);
                    $partyEntry->execute([':description' => 'Credit purchase invoice ' . $invoiceNo, ':shop_id' => $shopId, ':source_id' => $purchaseId]);
                }
                $pdo->commit();
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $exception;
            }
            jsonResponse(['success' => true, 'data' => ['invoice_no' => $invoiceNo]]);

        case 'purchase_delete':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }
            $shopId = (int)($input['shop_id'] ?? 1);
            $supplierId = (int)($input['supplier_id'] ?? 0);
            $invoiceNo = trim((string)($input['invoice_no'] ?? ''));
            if ($supplierId <= 0 || $invoiceNo === '') {
                jsonResponse(['success' => false, 'error' => 'A valid supplier and invoice number are required'], 400);
            }
            $pdo->beginTransaction();
            try {
                $invoiceQuery = $pdo->prepare('SELECT * FROM purchases WHERE shop_id = :shop_id AND supplier_id = :supplier_id AND invoice_no = :invoice_no ORDER BY id ASC FOR UPDATE');
                $invoiceQuery->execute([':shop_id' => $shopId, ':supplier_id' => $supplierId, ':invoice_no' => $invoiceNo]);
                $invoiceLines = $invoiceQuery->fetchAll();
                if ($invoiceLines === []) {
                    $pdo->rollBack();
                    jsonResponse(['success' => false, 'error' => 'Purchase invoice was not found'], 404);
                }
                $purchaseIds = array_map(static fn(array $line): int => (int)$line['id'], $invoiceLines);
                $returnPurchaseParams = [':shop_id' => $shopId];
                $returnPurchasePlaceholders = [];
                foreach ($purchaseIds as $index => $purchaseId) {
                    $placeholder = ':return_purchase_' . $index;
                    $returnPurchasePlaceholders[] = $placeholder;
                    $returnPurchaseParams[$placeholder] = $purchaseId;
                }
                $returnedLines = $pdo->prepare(
                    'SELECT COUNT(*) FROM purchase_return_items i ' .
                    'JOIN purchase_returns r ON r.id = i.return_id ' .
                    'WHERE r.shop_id = :shop_id AND i.purchase_id IN (' . implode(', ', $returnPurchasePlaceholders) . ')'
                );
                $returnedLines->execute($returnPurchaseParams);
                if ((int)$returnedLines->fetchColumn() > 0) {
                    $pdo->rollBack();
                    jsonResponse(['success' => false, 'error' => 'This invoice has supplier returns and cannot be deleted'], 409);
                }
                $attachmentPaths = array_unique(array_filter(array_column($invoiceLines, 'attachment_path')));
                $lineMarks = implode(',', array_fill(0, count($purchaseIds), '?'));
                $reconciled = $pdo->prepare(
                    'SELECT COUNT(*) FROM journal_reconciliations r ' .
                    'JOIN journal_lines l ON l.id IN (r.debit_line_id, r.credit_line_id) ' .
                    'JOIN journal_entries j ON j.id = l.journal_entry_id ' .
                    'WHERE j.shop_id = ? AND j.source_type = "purchase" AND j.source_id IN (' . $lineMarks . ')'
                );
                $reconciled->execute(array_merge([$shopId], $purchaseIds));
                if ((int)$reconciled->fetchColumn() > 0) {
                    $pdo->rollBack();
                    jsonResponse(['success' => false, 'error' => 'This invoice has reconciled accounting entries and cannot be deleted'], 409);
                }
                $qtyByProduct = [];
                $creditTotal = 0.0;
                $previousCostByProduct = [];
                $lastPurchaseIdByProduct = [];
                foreach ($invoiceLines as $line) {
                    $productId = (int)$line['product_id'];
                    $qtyByProduct[$productId] = ($qtyByProduct[$productId] ?? 0) + (int)$line['qty'];
                    if (!array_key_exists($productId, $previousCostByProduct)) {
                        $previousCostByProduct[$productId] = $line['previous_cost'] === null
                            ? null
                            : (float)$line['previous_cost'];
                    }
                    $lastPurchaseIdByProduct[$productId] = (int)$line['id'];
                    if ($line['payment_method'] === 'Credit') {
                        $creditTotal += (float)$line['total'];
                    }
                }
                $productQuery = $pdo->prepare('SELECT qty FROM products WHERE id = :id AND shop_id = :shop_id FOR UPDATE');
                $nextPurchase = $pdo->prepare('SELECT id FROM purchases WHERE shop_id = :shop_id AND product_id = :product_id AND id > :after_id ORDER BY id ASC LIMIT 1');
                $nextPurchaseIdByProduct = [];
                foreach ($qtyByProduct as $productId => $qty) {
                    $productQuery->execute([':id' => $productId, ':shop_id' => $shopId]);
                    $product = $productQuery->fetch();
                    if (!$product || (int)$product['qty'] < $qty) {
                        $pdo->rollBack();
                        jsonResponse(['success' => false, 'error' => 'Cannot delete this invoice because some received stock has already been sold or adjusted'], 409);
                    }
                    $nextPurchase->execute([
                        ':shop_id' => $shopId,
                        ':product_id' => $productId,
                        ':after_id' => $lastPurchaseIdByProduct[$productId],
                    ]);
                    $nextPurchaseId = $nextPurchase->fetchColumn();
                    $nextPurchaseIdByProduct[$productId] = $nextPurchaseId === false ? null : (int)$nextPurchaseId;
                    if ($previousCostByProduct[$productId] === null && $nextPurchaseId === false) {
                        $pdo->rollBack();
                        jsonResponse(['success' => false, 'error' => 'Cannot delete this invoice because its original product cost is unknown. Keep this invoice or set a verified product cost first.'], 409);
                    }
                }
                if ($creditTotal > 0) {
                    $supplierBalance = $pdo->prepare('SELECT balance FROM suppliers WHERE id = :supplier_id AND shop_id = :shop_id FOR UPDATE');
                    $supplierBalance->execute([':supplier_id' => $supplierId, ':shop_id' => $shopId]);
                    if ((float)$supplierBalance->fetchColumn() < $creditTotal) {
                        $pdo->rollBack();
                        jsonResponse(['success' => false, 'error' => 'Cannot delete this credit invoice after its payable has been paid or partially paid'], 409);
                    }
                    $pdo->prepare('UPDATE suppliers SET balance = balance - :amount WHERE id = :supplier_id AND shop_id = :shop_id')->execute([
                        ':amount' => $creditTotal,
                        ':supplier_id' => $supplierId,
                        ':shop_id' => $shopId,
                    ]);
                }
                $deleteJournal = $pdo->prepare('DELETE FROM journal_entries WHERE shop_id = :shop_id AND source_type = "purchase" AND source_id = :source_id');
                $deleteParty = $pdo->prepare('DELETE FROM party_account_entries WHERE shop_id = :shop_id AND reference_type = "purchase" AND reference_id = :reference_id');
                $adjustStock = $pdo->prepare('UPDATE products SET qty = qty - :qty WHERE id = :product_id AND shop_id = :shop_id');
                $reverseMovement = $pdo->prepare('INSERT INTO stock_movements (shop_id, product_id, movement_type, qty, note) VALUES (:shop_id, :product_id, "Purchase Reversal", :qty, :note)');
                $latestCost = $pdo->prepare('SELECT COALESCE(inventory_cost, unit_cost) FROM purchases WHERE shop_id = :shop_id AND product_id = :product_id ORDER BY id DESC LIMIT 1');
                $updateNextPreviousCost = $pdo->prepare('UPDATE purchases SET previous_cost = :previous_cost WHERE id = :id AND shop_id = :shop_id');
                $setProductCost = $pdo->prepare('UPDATE products SET cost = :cost WHERE id = :product_id AND shop_id = :shop_id');
                foreach ($invoiceLines as $line) {
                    $purchaseId = (int)$line['id'];
                    $deleteJournal->execute([':shop_id' => $shopId, ':source_id' => $purchaseId]);
                    $deleteParty->execute([':shop_id' => $shopId, ':reference_id' => $purchaseId]);
                }
                foreach ($qtyByProduct as $productId => $qty) {
                    $adjustStock->execute([':qty' => $qty, ':product_id' => $productId, ':shop_id' => $shopId]);
                    $reverseMovement->execute([':shop_id' => $shopId, ':product_id' => $productId, ':qty' => -$qty, ':note' => 'Deleted purchase invoice ' . $invoiceNo]);
                }
                $pdo->prepare('DELETE FROM purchases WHERE shop_id = :shop_id AND supplier_id = :supplier_id AND invoice_no = :invoice_no')->execute([
                    ':shop_id' => $shopId,
                    ':supplier_id' => $supplierId,
                    ':invoice_no' => $invoiceNo,
                ]);
                foreach (array_keys($qtyByProduct) as $productId) {
                    if ($nextPurchaseIdByProduct[$productId] !== null) {
                        $updateNextPreviousCost->execute([
                            ':previous_cost' => $previousCostByProduct[$productId],
                            ':id' => $nextPurchaseIdByProduct[$productId],
                            ':shop_id' => $shopId,
                        ]);
                    }
                    $latestCost->execute([':shop_id' => $shopId, ':product_id' => $productId]);
                    $cost = $latestCost->fetchColumn();
                    if ($cost === false && $previousCostByProduct[$productId] === null) {
                        throw new RuntimeException('Unable to restore the product cost after deleting this purchase');
                    }
                    $restoredCost = $cost !== false ? $cost : $previousCostByProduct[$productId];
                    $setProductCost->execute([':cost' => $restoredCost, ':product_id' => $productId, ':shop_id' => $shopId]);
                }
                $pdo->commit();
                foreach ($attachmentPaths as $attachmentPath) {
                    deletePurchaseAttachment($attachmentPath);
                }
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $exception;
            }
            jsonResponse(['success' => true, 'data' => ['invoice_no' => $invoiceNo]]);

        case 'stock_adjustment':
            if ($method !== 'POST') {
                jsonResponse(['success' => false, 'error' => 'Method not allowed'], 405);
            }

            $shopId = (int)($input['shop_id'] ?? 1);
            $productId = (int)($input['product_id'] ?? 0);
            $newQty = (int)($input['qty'] ?? 0);
            if ($productId <= 0 || $newQty < 0) {
                jsonResponse(['success' => false, 'error' => 'Choose a product and enter a non-negative stock quantity'], 400);
            }

            $pdo->beginTransaction();
            try {
                $productQuery = $pdo->prepare('SELECT id, name, qty, cost FROM products WHERE id = :product_id AND shop_id = :shop_id FOR UPDATE');
                $productQuery->execute([':product_id' => $productId, ':shop_id' => $shopId]);
                $product = $productQuery->fetch();
                if (!$product) {
                    throw new InvalidArgumentException('Product was not found for this shop');
                }
                $quantityChange = $newQty - (int)$product['qty'];
                if ($quantityChange === 0) {
                    throw new InvalidArgumentException('The new stock quantity must differ from the current quantity');
                }

                $pdo->prepare('UPDATE products SET qty = :new_qty WHERE id = :product_id AND shop_id = :shop_id')->execute([
                    ':new_qty' => $newQty,
                    ':product_id' => $productId,
                    ':shop_id' => $shopId,
                ]);
                $movement = $pdo->prepare(
                    'INSERT INTO stock_movements (shop_id, product_id, movement_type, qty, note) ' .
                    'VALUES (:shop_id, :product_id, "Adjustment", :qty, :note)'
                );
                $movement->execute([
                    ':shop_id' => $shopId,
                    ':product_id' => $productId,
                    ':qty' => $quantityChange,
                    ':note' => 'Stock adjusted from ' . (int)$product['qty'] . ' to ' . $newQty,
                ]);
                $movementId = (int)$pdo->lastInsertId();
                $valueChange = round($quantityChange * (float)$product['cost'], 2);
                if ($valueChange > 0) {
                    $accounts = ensureAccountingDefaults($pdo, $shopId);
                    postJournalEntry($pdo, $shopId, date('Y-m-d'), 'STOCK', 'Stock increase - ' . $product['name'], [
                        ['account_id' => $accounts['inventory'], 'debit' => $valueChange, 'label' => 'Inventory adjustment'],
                        ['account_id' => $accounts['inventory_gain'], 'credit' => $valueChange, 'label' => 'Inventory adjustment gain'],
                    ], 'stock_adjustment', $movementId, 'STK-' . $movementId);
                } elseif ($valueChange < 0) {
                    $accounts = ensureAccountingDefaults($pdo, $shopId);
                    postJournalEntry($pdo, $shopId, date('Y-m-d'), 'STOCK', 'Stock decrease - ' . $product['name'], [
                        ['account_id' => $accounts['inventory_loss'], 'debit' => abs($valueChange), 'label' => 'Inventory adjustment loss'],
                        ['account_id' => $accounts['inventory'], 'credit' => abs($valueChange), 'label' => 'Inventory adjustment'],
                    ], 'stock_adjustment', $movementId, 'STK-' . $movementId);
                }
                $pdo->commit();
                jsonResponse(['success' => true, 'data' => ['product_id' => $productId, 'qty' => $newQty, 'quantity_change' => $quantityChange, 'value_change' => $valueChange]]);
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $exception;
            }

        default:
            jsonResponse(['success' => false, 'error' => 'Unknown action'], 400);
    }
} catch (Throwable $exception) {
    jsonResponse([
        'success' => false,
        'error' => 'Request failed',
        'message' => $exception->getMessage(),
    ], 500);
}
