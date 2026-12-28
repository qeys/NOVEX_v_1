<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('xisaabiye_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

function appModules(): array
{
    return [
        'dashboard', 'pos', 'ecommerce', 'purchases', 'inventory', 'categories', 'suppliers', 'customers', 'ai_analytics',
        'receivables', 'payables', 'expenses', 'accounting', 'statements',
        'ledgers', 'reports', 'employees', 'stock', 'users', 'admin',
    ];
}

function userPermissions(array $user): array
{
    if (($user['role'] ?? '') === 'admin') {
        return appModules();
    }

    $permissions = json_decode((string)($user['permissions_json'] ?? '[]'), true);
    if (!is_array($permissions)) {
        return [];
    }

    $excludedModules = ['admin', 'users'];
    if (($user['role'] ?? '') === 'employee') {
        $excludedModules[] = 'employees';
    }

    return array_values(array_intersect(array_unique($permissions), array_diff(appModules(), $excludedModules)));
}

function modulesForAction(string $action, array $input = []): array
{
    $map = [
        'dashboard' => ['dashboard'],
        'shops' => [],
        'products' => ['inventory', 'pos', 'purchases', 'reports', 'ledgers', 'statements', 'stock'],
        'categories' => ['categories', 'inventory'],
        'category' => ['categories'],
        'category_delete' => ['categories'],
        'suppliers' => ['suppliers', 'purchases', 'payables', 'ledgers', 'statements'],
        'customers' => ['customers', 'pos', 'receivables', 'ledgers', 'statements'],
        'customer_account_status' => ['customers'],
        'customer_order_history' => ['customers'],
        'receivables' => ['receivables'],
        'payables' => ['payables'],
        'employees' => ['employees'],
        'sales' => ['reports', 'ledgers', 'statements'],
        'ai_analytics' => ['ai_analytics'],
        'ai_query_log' => ['ai_analytics'],
        'sale_details' => ['dashboard', 'pos', 'reports', 'ledgers', 'statements'],
        'sale_customer_update' => ['pos'],
        'sale_item_quantity_update' => ['pos'],
        'purchases' => ['purchases', 'ledgers'],
        'purchase_returns' => ['purchases'],
        'purchase_return_sources' => ['purchases'],
        'purchase_return_details' => ['purchases'],
        'purchase_return' => ['purchases'],
        'purchase_attachment' => ['purchases'],
        'expenses' => ['expenses', 'ledgers', 'statements', 'reports'],
        'financial_statements' => ['statements'],
        'accounts' => ['accounting', 'statements', 'ledgers'],
        'account_entries' => ['accounting', 'ledgers'],
        'accounting_report' => ['reports', 'accounting', 'statements', 'ledgers'],
        'taxes' => ['accounting', 'expenses', 'purchases', 'pos', 'inventory'],
        'tax' => ['accounting'],
        'stock_movements' => ['stock', 'ledgers'],
        'product' => ['inventory'],
        'product_update' => ['inventory'],
        'product_images' => ['inventory'],
        'product_image_file' => ['inventory'],
        'product_image_update' => ['inventory'],
        'supplier' => ['suppliers'],
        'customer' => ['customers'],
        'employee' => ['employees'],
        'employee_delete' => ['employees'],
        'employee_delete' => ['employees'],
        'expense' => ['expenses'],
        'sale' => ['pos'],
        'ecommerce_dashboard' => ['ecommerce'],
        'online_orders' => ['ecommerce'],
        'online_order_update' => ['ecommerce'],
        'storefront_settings' => ['ecommerce'],
        'store_coupons' => ['ecommerce'],
        'store_coupon_save' => ['ecommerce'],
        'store_coupon_delete' => ['ecommerce'],
        'purchase' => ['purchases'],
        'purchase_update' => ['purchases'],
        'purchase_delete' => ['purchases'],
        'account' => ['accounting'],
        'account_entry' => ['accounting'],
        'stock_adjustment' => ['stock'],
        'users' => ['users'],
        'user_save' => ['users'],
        'shop' => ['admin'],
        'shop_update' => ['admin'],
        'shop_status' => ['admin'],
        'shop_active' => ['admin'],
    ];

    if ($action === 'party_transaction') {
        return ($input['party_type'] ?? '') === 'customer' ? ['receivables'] : ['payables'];
    }

    return $map[$action] ?? [];
}

function dbConfig(): array
{
    $host = trim((string)(getenv('XISAABIYE_DB_HOST') ?: ''));
    $name = trim((string)(getenv('XISAABIYE_DB_NAME') ?: 'xisaabiye'));
    $user = trim((string)(getenv('XISAABIYE_DB_USER') ?: 'root'));
    $pass = getenv('XISAABIYE_DB_PASS');

    return [
        'host' => $host !== '' ? $host : 'localhost',
        'name' => $name !== '' ? $name : 'xisaabiye',
        'user' => $user !== '' ? $user : 'root',
        'pass' => $pass === false || trim((string)$pass) === '' ? null : (string)$pass,
        'charset' => 'utf8mb4',
    ];
}

function mysqlDriverAvailable(): bool
{
    return in_array('mysql', PDO::getAvailableDrivers(), true) || in_array('pdo_mysql', PDO::getAvailableDrivers(), true);
}

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $config = dbConfig();
    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=%s',
        $config['host'],
        $config['name'],
        $config['charset']
    );

    if (!mysqlDriverAvailable()) {
        http_response_code(503);
        echo json_encode([
            'success' => false,
            'error' => 'Database driver unavailable',
            'message' => 'The PHP PDO MySQL driver is not installed. Enable the MySQL/MariaDB PDO extension before running Xisaabiye.',
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        exit;
    }

    try {
        $pdo = new PDO($dsn, $config['user'], $config['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $exception) {
        http_response_code(503);
        echo json_encode([
            'success' => false,
            'error' => 'Database connection failed',
            'message' => $exception->getMessage(),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        exit;
    }

    return $pdo;
}

function jsonResponse(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    exit;
}

function money(float $amount): string
{
    return '$' . number_format($amount, 2, '.', ',');
}
