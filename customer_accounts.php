<?php

declare(strict_types=1);

require_once __DIR__ . '/customer_notifications.php';

final class CustomerDeliveryException extends RuntimeException
{
}

function customerRememberCookieName(int $shopId): string
{
    return 'xisaabiye_customer_remember_' . $shopId;
}

function customerSetRememberCookie(int $shopId, string $token, int $expiresAt): void
{
    setcookie(customerRememberCookieName($shopId), $token, [
        'expires' => $expiresAt,
        'path' => '/',
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
}

function customerClearRememberCookie(int $shopId): void
{
    customerSetRememberCookie($shopId, '', time() - 3600);
}

function customerAccountRow(PDO $pdo, int $shopId, int $customerId): ?array
{
    $query = $pdo->prepare(
        'SELECT ca.id AS account_id, ca.shop_id, ca.customer_id, ca.phone_login, ca.email, ca.account_status, ca.session_version, ' .
        'ca.email_verified_at, ca.phone_verified_at, ca.last_login_at, c.name, c.phone ' .
        'FROM customer_accounts ca INNER JOIN customers c ON c.id = ca.customer_id AND c.shop_id = ca.shop_id ' .
        'WHERE ca.shop_id = :shop_id AND ca.customer_id = :customer_id LIMIT 1'
    );
    $query->execute([':shop_id' => $shopId, ':customer_id' => $customerId]);
    $account = $query->fetch();
    return $account ?: null;
}

function customerPublicProfile(array $account): array
{
    return [
        'id' => (int)$account['customer_id'],
        'name' => (string)$account['name'],
        'phone' => (string)($account['phone'] ?? ''),
        'email' => (string)($account['email'] ?? ''),
        'account_status' => (string)$account['account_status'],
        'email_verified' => $account['email_verified_at'] !== null,
        'phone_verified' => $account['phone_verified_at'] !== null,
    ];
}

function customerSetSession(int $shopId, int $customerId, int $sessionVersion): void
{
    session_regenerate_id(true);
    if (!isset($_SESSION['store_customer_accounts']) || !is_array($_SESSION['store_customer_accounts'])) {
        $_SESSION['store_customer_accounts'] = [];
    }
    $_SESSION['store_customer_accounts'][(string)$shopId] = [
        'customer_id' => $customerId,
        'session_version' => $sessionVersion,
        'last_activity' => time(),
    ];
}

function customerCurrentAccount(PDO $pdo, int $shopId, bool $required = true): ?array
{
    $key = (string)$shopId;
    $sessionAccount = $_SESSION['store_customer_accounts'][$key] ?? null;
    if (is_array($sessionAccount)) {
        if (time() - (int)($sessionAccount['last_activity'] ?? 0) > 1800) {
            unset($_SESSION['store_customer_accounts'][$key]);
        } else {
            $account = customerAccountRow($pdo, $shopId, (int)($sessionAccount['customer_id'] ?? 0));
            if (
                $account
                && $account['account_status'] === 'active'
                && (int)($sessionAccount['session_version'] ?? 0) === (int)$account['session_version']
            ) {
                $_SESSION['store_customer_accounts'][$key]['last_activity'] = time();
                return $account;
            }
            unset($_SESSION['store_customer_accounts'][$key]);
            customerClearRememberCookie($shopId);
        }
    }

    $cookieName = customerRememberCookieName($shopId);
    $rememberToken = (string)($_COOKIE[$cookieName] ?? '');
    if (preg_match('/^[a-f0-9]{64}$/D', $rememberToken)) {
        $tokenHash = hash('sha256', $rememberToken);
        $rememberQuery = $pdo->prepare(
            'SELECT rt.id, rt.customer_id FROM customer_remember_tokens rt ' .
            'INNER JOIN customer_accounts ca ON ca.customer_id = rt.customer_id AND ca.shop_id = rt.shop_id ' .
            'WHERE rt.shop_id = :shop_id AND rt.token_hash = :token_hash AND rt.expires_at > CURRENT_TIMESTAMP ' .
            'AND ca.account_status = "active" LIMIT 1'
        );
        $rememberQuery->execute([':shop_id' => $shopId, ':token_hash' => $tokenHash]);
        $remember = $rememberQuery->fetch();
        if ($remember) {
            $pdo->prepare('DELETE FROM customer_remember_tokens WHERE id = :id')->execute([':id' => (int)$remember['id']]);
            $account = customerAccountRow($pdo, $shopId, (int)$remember['customer_id']);
            if ($account) {
                customerSetSession($shopId, (int)$account['customer_id'], (int)$account['session_version']);
                $newToken = bin2hex(random_bytes(32));
                $expiresAt = time() + 2592000;
                $pdo->prepare(
                    'INSERT INTO customer_remember_tokens (shop_id, customer_id, token_hash, expires_at) ' .
                    'VALUES (:shop_id, :customer_id, :token_hash, DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 30 DAY))'
                )->execute([
                    ':shop_id' => $shopId,
                    ':customer_id' => (int)$account['customer_id'],
                    ':token_hash' => hash('sha256', $newToken),
                ]);
                customerSetRememberCookie($shopId, $newToken, $expiresAt);
                return $account;
            }
        } else {
            $pdo->prepare('DELETE FROM customer_remember_tokens WHERE token_hash = :token_hash')->execute([':token_hash' => $tokenHash]);
        }
        customerClearRememberCookie($shopId);
    }

    if ($required) {
        storeApiError('Please sign in to your customer account.', 401);
    }
    return null;
}

function customerThrottleHashes(int $shopId, string $action, string $identifier): array
{
    $ip = (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    return [
        'shop_id' => $shopId,
        'action_type' => $action,
        'identifier_hash' => hash('sha256', strtolower(trim($identifier))),
        'ip_hash' => hash('sha256', $ip),
    ];
}

function customerCheckThrottle(PDO $pdo, int $shopId, string $action, string $identifier): void
{
    $hashes = customerThrottleHashes($shopId, $action, $identifier);
    $query = $pdo->prepare(
        'SELECT COUNT(*) FROM customer_auth_attempts WHERE shop_id = :shop_id AND action_type = :action_type ' .
        'AND identifier_hash = :identifier_hash AND ip_hash = :ip_hash AND created_at >= DATE_SUB(CURRENT_TIMESTAMP, INTERVAL 15 MINUTE)'
    );
    $query->execute($hashes);
    $identifierAttempts = (int)$query->fetchColumn();
    $ipQuery = $pdo->prepare(
        'SELECT COUNT(*) FROM customer_auth_attempts WHERE shop_id = :shop_id AND action_type = :action_type ' .
        'AND ip_hash = :ip_hash AND created_at >= DATE_SUB(CURRENT_TIMESTAMP, INTERVAL 15 MINUTE)'
    );
    $ipQuery->execute([
        ':shop_id' => $hashes['shop_id'],
        ':action_type' => $hashes['action_type'],
        ':ip_hash' => $hashes['ip_hash'],
    ]);
    if ($identifierAttempts >= 5 || (int)$ipQuery->fetchColumn() >= 30) {
        storeApiError('Too many attempts. Please wait 15 minutes and try again.', 429);
    }
    $pdo->prepare(
        'INSERT INTO customer_auth_attempts (shop_id, action_type, identifier_hash, ip_hash) ' .
        'VALUES (:shop_id, :action_type, :identifier_hash, :ip_hash)'
    )->execute($hashes);
}

function customerClearThrottle(PDO $pdo, int $shopId, string $action, string $identifier): void
{
    $hashes = customerThrottleHashes($shopId, $action, $identifier);
    $pdo->prepare(
        'DELETE FROM customer_auth_attempts WHERE shop_id = :shop_id AND action_type = :action_type ' .
        'AND identifier_hash = :identifier_hash AND ip_hash = :ip_hash'
    )->execute($hashes);
}

function customerGenerateSecurityToken(
    PDO $pdo,
    int $shopId,
    ?int $customerId,
    ?int $orderId,
    string $type,
    ?string $target,
    int $expiresInSeconds
): string {
    if ($customerId !== null) {
        $pdo->prepare(
            'DELETE FROM customer_security_tokens WHERE shop_id = :shop_id AND customer_id = :customer_id ' .
            'AND token_type = :token_type AND consumed_at IS NULL'
        )->execute([':shop_id' => $shopId, ':customer_id' => $customerId, ':token_type' => $type]);
    }
    $token = in_array($type, ['phone_verify', 'phone_change', 'guest_order_claim'], true)
        || ($type === 'password_reset' && $target === 'phone')
        ? (string)random_int(100000, 999999)
        : bin2hex(random_bytes(32));
    $pdo->prepare(
        'INSERT INTO customer_security_tokens ' .
        '(shop_id, customer_id, order_id, token_type, target_value, token_hash, expires_at) ' .
        'VALUES (:shop_id, :customer_id, :order_id, :token_type, :target_value, :token_hash, ' .
        'DATE_ADD(CURRENT_TIMESTAMP, INTERVAL ' . (int)$expiresInSeconds . ' SECOND))'
    )->execute([
        ':shop_id' => $shopId,
        ':customer_id' => $customerId,
        ':order_id' => $orderId,
        ':token_type' => $type,
        ':target_value' => $target,
        ':token_hash' => hash('sha256', $token),
    ]);
    return $token;
}

function customerDeliverToken(string $targetType, string $destination, string $token, string $purpose, int $shopId): void
{
    if ($targetType === 'email') {
        $baseUrl = customerNotificationSetting('XISAABIYE_CUSTOMER_BASE_URL');
        if ($baseUrl === '') {
            $scheme = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
            $host = (string)($_SERVER['HTTP_HOST'] ?? '');
            if ($host === '') {
                throw new CustomerDeliveryException('Customer account delivery is not configured.');
            }
            $baseUrl = $scheme . '://' . $host;
        }
        $resetUrl = rtrim($baseUrl, '/') . '/customer.php?shop=' . $shopId . '&view=reset&token=' . rawurlencode($token);
        try {
            sendCustomerEmail($destination, 'Reset your Xisaabiye store password', "Use this link within 60 minutes to reset your password:\n\n" . $resetUrl . "\n\nIf you did not request this, you can ignore this message.");
        } catch (Throwable $exception) {
            throw new CustomerDeliveryException($exception->getMessage(), 0, $exception);
        }
        return;
    }

    try {
        sendCustomerSms($destination, 'Your Xisaabiye verification code is ' . $token . '. It expires in 10 minutes.');
    } catch (Throwable $exception) {
        throw new CustomerDeliveryException($exception->getMessage(), 0, $exception);
    }
}

function customerValidName(string $name): bool
{
    return preg_match('/^.{1,150}$/us', trim($name)) === 1;
}

function customerValidPhone(string $phone): bool
{
    $normalized = normalizeStorePhone($phone);
    return strlen($normalized) >= 5 && strlen($normalized) <= 20;
}

function customerValidPassword(string $password): bool
{
    return strlen($password) >= 10 && strlen($password) <= 200;
}

function customerFindLoginAccount(PDO $pdo, int $shopId, string $identifier): ?array
{
    $email = strtolower(trim($identifier));
    $phone = normalizeStorePhone($identifier);
    $query = $pdo->prepare(
        'SELECT ca.id AS account_id, ca.shop_id, ca.customer_id, ca.phone_login, ca.email, ca.password_hash, ca.session_version, ' .
        'ca.account_status, ca.email_verified_at, ca.phone_verified_at, ca.last_login_at, c.name, c.phone ' .
        'FROM customer_accounts ca INNER JOIN customers c ON c.id = ca.customer_id AND c.shop_id = ca.shop_id ' .
        'WHERE ca.shop_id = :shop_id AND (ca.phone_login = :phone OR ca.email = :email) LIMIT 1'
    );
    $query->execute([':shop_id' => $shopId, ':phone' => $phone, ':email' => $email]);
    $account = $query->fetch();
    return $account ?: null;
}

function customerPasswordResetLookup(PDO $pdo, int $shopId, string $identifier): ?array
{
    return customerFindLoginAccount($pdo, $shopId, $identifier);
}

function customerOrderPayload(PDO $pdo, int $shopId, int $customerId, int $orderId): array
{
    $query = $pdo->prepare(
        'SELECT id, order_code, fulfillment_method, delivery_address, payment_method, status, subtotal, tax_total, ' .
        'discount_amount, coupon_code, total, created_at FROM online_orders ' .
        'WHERE id = :order_id AND shop_id = :shop_id AND customer_id = :customer_id LIMIT 1'
    );
    $query->execute([':order_id' => $orderId, ':shop_id' => $shopId, ':customer_id' => $customerId]);
    $order = $query->fetch();
    if (!$order) {
        storeApiError('Order was not found for this customer account.', 404);
    }
    $items = $pdo->prepare(
        'SELECT product_id, product_name, quantity, unit_price, variant_options, line_total, tax_rate, tax_amount ' .
        'FROM online_order_items WHERE order_id = :order_id ORDER BY id ASC'
    );
    $items->execute([':order_id' => $orderId]);
    $order['items'] = $items->fetchAll();
    foreach (['subtotal', 'tax_total', 'discount_amount', 'total'] as $amount) {
        $order[$amount] = (float)$order[$amount];
    }
    return $order;
}

function handleCustomerAccountAction(PDO $pdo, string $action, int $shopId): bool
{
    $actions = [
        'account_bootstrap', 'customer_session', 'customer_register', 'customer_login', 'customer_logout',
        'customer_forgot_password', 'customer_reset_password', 'customer_phone_verify_request',
        'customer_phone_verify', 'customer_phone_change_request', 'customer_phone_change',
        'customer_guest_order_claim_request', 'customer_guest_order_claim_verify',
        'customer_profile', 'customer_profile_save', 'customer_password_change', 'customer_addresses',
        'customer_address_save', 'customer_address_delete', 'customer_orders', 'customer_order_details',
        'customer_reorder',
    ];
    if (!in_array($action, $actions, true)) {
        return false;
    }

    $shop = activeStore($pdo, $shopId);
    if ($action === 'account_bootstrap' || $action === 'customer_session') {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
            storeApiError('Method not allowed.', 405);
        }
        if (empty($_SESSION['store_csrf_token'])) {
            $_SESSION['store_csrf_token'] = bin2hex(random_bytes(32));
        }
        $account = customerCurrentAccount($pdo, $shopId, false);
        storeApiResponse([
            'shop' => ['id' => $shopId, 'name' => (string)$shop['name']],
            'csrf_token' => $_SESSION['store_csrf_token'],
            'customer' => $account ? customerPublicProfile($account) : null,
        ]);
    }

    if (in_array($action, ['customer_profile', 'customer_orders', 'customer_addresses', 'customer_order_details'], true)) {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
            storeApiError('Method not allowed.', 405);
        }
        $account = customerCurrentAccount($pdo, $shopId);
        if ($action === 'customer_profile') {
            storeApiResponse(['customer' => customerPublicProfile($account)]);
        }
        if ($action === 'customer_addresses') {
            $query = $pdo->prepare(
                'SELECT id, label, recipient_name, phone, address, is_default FROM customer_addresses ' .
                'WHERE shop_id = :shop_id AND customer_id = :customer_id ORDER BY is_default DESC, id DESC'
            );
            $query->execute([':shop_id' => $shopId, ':customer_id' => (int)$account['customer_id']]);
            storeApiResponse(['addresses' => $query->fetchAll()]);
        }
        if ($action === 'customer_order_details') {
            $orderId = filter_var($_GET['order_id'] ?? null, FILTER_VALIDATE_INT);
            if (!$orderId || $orderId < 1) {
                storeApiError('Choose a valid order.', 400);
            }
            storeApiResponse(['order' => customerOrderPayload($pdo, $shopId, (int)$account['customer_id'], (int)$orderId)]);
        }
        $orders = $pdo->prepare(
            'SELECT id, order_code, fulfillment_method, status, subtotal, tax_total, discount_amount, total, created_at ' .
            'FROM online_orders WHERE shop_id = :shop_id AND customer_id = :customer_id ORDER BY created_at DESC, id DESC LIMIT 200'
        );
        $orders->execute([':shop_id' => $shopId, ':customer_id' => (int)$account['customer_id']]);
        $rows = $orders->fetchAll();
        foreach ($rows as &$order) {
            foreach (['subtotal', 'tax_total', 'discount_amount', 'total'] as $amount) {
                $order[$amount] = (float)$order[$amount];
            }
        }
        unset($order);
        storeApiResponse(['orders' => $rows]);
    }

    $data = verifyStoreRequest();
    if (empty($_SESSION['store_csrf_token'])) {
        $_SESSION['store_csrf_token'] = bin2hex(random_bytes(32));
    }

    if ($action === 'customer_register') {
        $name = trim((string)($data['name'] ?? ''));
        $phone = trim((string)($data['phone'] ?? ''));
        $phoneLogin = normalizeStorePhone($phone);
        $email = strtolower(trim((string)($data['email'] ?? '')));
        $password = (string)($data['password'] ?? '');
        $confirmation = (string)($data['password_confirmation'] ?? '');
        if (!customerValidName($name) || !customerValidPhone($phone) || ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))) {
            storeApiError('Enter a valid full name, phone number, and optional email address.', 400);
        }
        if (!customerValidPassword($password) || !hash_equals($password, $confirmation)) {
            storeApiError('Use a password of at least 10 characters and make sure both password fields match.', 400);
        }
        try {
            $pdo->beginTransaction();
            $existing = $pdo->prepare(
                'SELECT customer_id FROM customer_accounts WHERE shop_id = :shop_id AND ' .
                '(phone_login = :phone OR (:email_check <> "" AND email = :email)) LIMIT 1 FOR UPDATE'
            );
            $existing->execute([':shop_id' => $shopId, ':phone' => $phoneLogin, ':email_check' => $email, ':email' => $email]);
            if ($existing->fetch()) {
                $pdo->rollBack();
                storeApiError('An account already uses that phone number or email at this shop. Sign in or reset your password.', 409);
            }
            $customerInsert = $pdo->prepare('INSERT INTO customers (shop_id, name, phone, debt) VALUES (:shop_id, :name, :phone, 0)');
            $customerInsert->execute([':shop_id' => $shopId, ':name' => $name, ':phone' => $phone]);
            $customerId = (int)$pdo->lastInsertId();
            $accountInsert = $pdo->prepare(
                'INSERT INTO customer_accounts (shop_id, customer_id, phone_login, email, password_hash) ' .
                'VALUES (:shop_id, :customer_id, :phone_login, :email, :password_hash)'
            );
            $accountInsert->execute([
                ':shop_id' => $shopId,
                ':customer_id' => $customerId,
                ':phone_login' => $phoneLogin,
                ':email' => $email !== '' ? $email : null,
                ':password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            $pdo->commit();
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ((string)$exception->getCode() === '23000') {
                storeApiError('An account already uses that phone number or email at this shop.', 409);
            }
            throw $exception;
        }
        customerSetSession($shopId, $customerId, 1);
        if (!empty($data['remember_me'])) {
            $token = bin2hex(random_bytes(32));
            $expiresAt = time() + 2592000;
            $pdo->prepare(
                'INSERT INTO customer_remember_tokens (shop_id, customer_id, token_hash, expires_at) ' .
                'VALUES (:shop_id, :customer_id, :token_hash, DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 30 DAY))'
            )->execute([
                ':shop_id' => $shopId,
                ':customer_id' => $customerId,
                ':token_hash' => hash('sha256', $token),
            ]);
            customerSetRememberCookie($shopId, $token, $expiresAt);
        }
        $account = customerAccountRow($pdo, $shopId, $customerId);
        storeApiResponse(['customer' => customerPublicProfile($account ?: []), 'message' => 'Your customer account is ready.'], 201);
    }

    if ($action === 'customer_login') {
        $identifier = trim((string)($data['identifier'] ?? ''));
        $password = (string)($data['password'] ?? '');
        if ($identifier === '' || strlen($identifier) > 190 || $password === '') {
            storeApiError('Enter your phone or email and password.', 400);
        }
        customerCheckThrottle($pdo, $shopId, 'login', $identifier);
        $account = customerFindLoginAccount($pdo, $shopId, $identifier);
        if (!$account || $account['account_status'] !== 'active' || !password_verify($password, (string)$account['password_hash'])) {
            storeApiError('The phone/email or password is incorrect.', 401);
        }
        customerClearThrottle($pdo, $shopId, 'login', $identifier);
        $pdo->prepare('UPDATE customer_accounts SET last_login_at = CURRENT_TIMESTAMP WHERE shop_id = :shop_id AND customer_id = :customer_id')
            ->execute([':shop_id' => $shopId, ':customer_id' => (int)$account['customer_id']]);
        customerSetSession($shopId, (int)$account['customer_id'], (int)$account['session_version']);
        if (!empty($data['remember_me'])) {
            $token = bin2hex(random_bytes(32));
            $expiresAt = time() + 2592000;
            $pdo->prepare(
                'INSERT INTO customer_remember_tokens (shop_id, customer_id, token_hash, expires_at) ' .
                'VALUES (:shop_id, :customer_id, :token_hash, DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 30 DAY))'
            )->execute([
                ':shop_id' => $shopId,
                ':customer_id' => (int)$account['customer_id'],
                ':token_hash' => hash('sha256', $token),
            ]);
            customerSetRememberCookie($shopId, $token, $expiresAt);
        }
        storeApiResponse(['customer' => customerPublicProfile($account)]);
    }

    if ($action === 'customer_logout') {
        $cookieName = customerRememberCookieName($shopId);
        $rememberToken = (string)($_COOKIE[$cookieName] ?? '');
        if (preg_match('/^[a-f0-9]{64}$/D', $rememberToken)) {
            $pdo->prepare('DELETE FROM customer_remember_tokens WHERE shop_id = :shop_id AND token_hash = :token_hash')
                ->execute([':shop_id' => $shopId, ':token_hash' => hash('sha256', $rememberToken)]);
        }
        unset($_SESSION['store_customer_accounts'][(string)$shopId]);
        customerClearRememberCookie($shopId);
        session_regenerate_id(true);
        storeApiResponse(['message' => 'You have been signed out.']);
    }

    if ($action === 'customer_forgot_password') {
        $identifier = trim((string)($data['identifier'] ?? ''));
        if ($identifier === '' || strlen($identifier) > 190) {
            storeApiError('Enter the phone number or email on your customer account.', 400);
        }
        customerCheckThrottle($pdo, $shopId, 'password_reset', $identifier);
        $account = customerPasswordResetLookup($pdo, $shopId, $identifier);
        if ($account && $account['account_status'] === 'active') {
            $targetType = filter_var($account['email'] ?? '', FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
            $destination = $targetType === 'email' ? (string)$account['email'] : (string)$account['phone'];
            if ($destination === '') {
                storeApiError('No verified email or phone is available for password recovery. Contact the shop.', 409);
            }
            $token = customerGenerateSecurityToken($pdo, $shopId, (int)$account['customer_id'], null, 'password_reset', $targetType, 3600);
            try {
                customerDeliverToken($targetType, $destination, $token, 'password reset', $shopId);
            } catch (CustomerDeliveryException $exception) {
                $pdo->prepare('DELETE FROM customer_security_tokens WHERE token_hash = :token_hash')->execute([':token_hash' => hash('sha256', $token)]);
                throw $exception;
            }
        }
        storeApiResponse(['message' => 'If an active account matches those details, recovery instructions have been sent.']);
    }

    if ($action === 'customer_reset_password') {
        $token = trim((string)($data['token'] ?? ''));
        $password = (string)($data['password'] ?? '');
        $confirmation = (string)($data['password_confirmation'] ?? '');
        if (!customerValidPassword($password) || !hash_equals($password, $confirmation)) {
            storeApiError('Use a password of at least 10 characters and make sure both password fields match.', 400);
        }
        if ($token === '' || strlen($token) > 64) {
            storeApiError('This recovery code is invalid or expired.', 400);
        }
        customerCheckThrottle($pdo, $shopId, 'otp', 'password-reset');
        $query = $pdo->prepare(
            'SELECT id, customer_id, target_value FROM customer_security_tokens WHERE shop_id = :shop_id ' .
            'AND token_type = "password_reset" AND token_hash = :token_hash AND consumed_at IS NULL ' .
            'AND expires_at > CURRENT_TIMESTAMP AND attempts < 5 LIMIT 1'
        );
        $query->execute([':shop_id' => $shopId, ':token_hash' => hash('sha256', $token)]);
        $reset = $query->fetch();
        if (!$reset || !$reset['customer_id']) {
            storeApiError('This recovery code is invalid or expired.', 400);
        }
        $pdo->beginTransaction();
        try {
            $pdo->prepare(
                'UPDATE customer_accounts SET password_hash = :password_hash, session_version = session_version + 1, ' .
                'email_verified_at = IF(:email_target = "email", COALESCE(email_verified_at, CURRENT_TIMESTAMP), email_verified_at), ' .
                'phone_verified_at = IF(:phone_target = "phone", COALESCE(phone_verified_at, CURRENT_TIMESTAMP), phone_verified_at) ' .
                'WHERE shop_id = :shop_id AND customer_id = :customer_id'
            )->execute([
                ':password_hash' => password_hash($password, PASSWORD_DEFAULT),
                ':email_target' => (string)$reset['target_value'],
                ':phone_target' => (string)$reset['target_value'],
                ':shop_id' => $shopId,
                ':customer_id' => (int)$reset['customer_id'],
            ]);
            $pdo->prepare('UPDATE customer_security_tokens SET consumed_at = CURRENT_TIMESTAMP WHERE id = :id')
                ->execute([':id' => (int)$reset['id']]);
            $pdo->prepare('DELETE FROM customer_remember_tokens WHERE shop_id = :shop_id AND customer_id = :customer_id')
                ->execute([':shop_id' => $shopId, ':customer_id' => (int)$reset['customer_id']]);
            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
        unset($_SESSION['store_customer_accounts'][(string)$shopId]);
        customerClearRememberCookie($shopId);
        storeApiResponse(['message' => 'Password updated. Sign in with your new password.']);
    }

    if ($action === 'customer_phone_verify_request') {
        $account = customerCurrentAccount($pdo, $shopId);
        $identifier = (string)$account['phone_login'];
        customerCheckThrottle($pdo, $shopId, 'otp', $identifier);
        $token = customerGenerateSecurityToken($pdo, $shopId, (int)$account['customer_id'], null, 'phone_verify', null, 600);
        try {
            customerDeliverToken('phone', (string)$account['phone'], $token, 'phone verification', $shopId);
        } catch (CustomerDeliveryException $exception) {
            $pdo->prepare('DELETE FROM customer_security_tokens WHERE token_hash = :token_hash')->execute([':token_hash' => hash('sha256', $token)]);
            throw $exception;
        }
        storeApiResponse(['message' => 'A verification code has been sent to your phone.']);
    }

    if ($action === 'customer_phone_verify') {
        $account = customerCurrentAccount($pdo, $shopId);
        $code = trim((string)($data['code'] ?? ''));
        customerCheckThrottle($pdo, $shopId, 'otp', (string)$account['phone_login']);
        $query = $pdo->prepare(
            'SELECT id FROM customer_security_tokens WHERE shop_id = :shop_id AND customer_id = :customer_id ' .
            'AND token_type = "phone_verify" AND token_hash = :token_hash AND consumed_at IS NULL ' .
            'AND expires_at > CURRENT_TIMESTAMP AND attempts < 5 LIMIT 1'
        );
        $query->execute([
            ':shop_id' => $shopId,
            ':customer_id' => (int)$account['customer_id'],
            ':token_hash' => hash('sha256', $code),
        ]);
        $tokenRow = $query->fetch();
        if (!$tokenRow || !preg_match('/^\d{6}$/D', $code)) {
            storeApiError('This verification code is invalid or expired.', 400);
        }
        $pdo->prepare('UPDATE customer_accounts SET phone_verified_at = CURRENT_TIMESTAMP WHERE shop_id = :shop_id AND customer_id = :customer_id')
            ->execute([':shop_id' => $shopId, ':customer_id' => (int)$account['customer_id']]);
        $pdo->prepare('UPDATE customer_security_tokens SET consumed_at = CURRENT_TIMESTAMP WHERE id = :id')
            ->execute([':id' => (int)$tokenRow['id']]);
        storeApiResponse(['message' => 'Your phone number is verified.']);
    }

    if ($action === 'customer_phone_change_request') {
        $account = customerCurrentAccount($pdo, $shopId);
        $phone = trim((string)($data['phone'] ?? ''));
        $phoneLogin = normalizeStorePhone($phone);
        if (!customerValidPhone($phone)) {
            storeApiError('Enter a valid phone number.', 400);
        }
        $duplicate = $pdo->prepare('SELECT customer_id FROM customer_accounts WHERE shop_id = :shop_id AND phone_login = :phone AND customer_id <> :customer_id LIMIT 1');
        $duplicate->execute([':shop_id' => $shopId, ':phone' => $phoneLogin, ':customer_id' => (int)$account['customer_id']]);
        if ($duplicate->fetch()) {
            storeApiError('That phone number is already used by another account at this shop.', 409);
        }
        customerCheckThrottle($pdo, $shopId, 'otp', $phoneLogin);
        $token = customerGenerateSecurityToken($pdo, $shopId, (int)$account['customer_id'], null, 'phone_change', $phone, 600);
        try {
            customerDeliverToken('phone', $phone, $token, 'phone number change', $shopId);
        } catch (CustomerDeliveryException $exception) {
            $pdo->prepare('DELETE FROM customer_security_tokens WHERE token_hash = :token_hash')->execute([':token_hash' => hash('sha256', $token)]);
            throw $exception;
        }
        storeApiResponse(['message' => 'A verification code has been sent to the new phone number.']);
    }

    if ($action === 'customer_phone_change') {
        $account = customerCurrentAccount($pdo, $shopId);
        $code = trim((string)($data['code'] ?? ''));
        customerCheckThrottle($pdo, $shopId, 'otp', (string)$account['phone_login']);
        $query = $pdo->prepare(
            'SELECT id, target_value FROM customer_security_tokens WHERE shop_id = :shop_id AND customer_id = :customer_id ' .
            'AND token_type = "phone_change" AND token_hash = :token_hash AND consumed_at IS NULL ' .
            'AND expires_at > CURRENT_TIMESTAMP AND attempts < 5 LIMIT 1 FOR UPDATE'
        );
        $query->execute([
            ':shop_id' => $shopId,
            ':customer_id' => (int)$account['customer_id'],
            ':token_hash' => hash('sha256', $code),
        ]);
        $tokenRow = $query->fetch();
        if (!$tokenRow || !preg_match('/^\d{6}$/D', $code) || !customerValidPhone((string)$tokenRow['target_value'])) {
            storeApiError('This verification code is invalid or expired.', 400);
        }
        $newPhone = (string)$tokenRow['target_value'];
        $newPhoneLogin = normalizeStorePhone($newPhone);
        $pdo->beginTransaction();
        try {
            $pdo->prepare('UPDATE customers SET phone = :phone WHERE id = :customer_id AND shop_id = :shop_id')
                ->execute([':phone' => $newPhone, ':customer_id' => (int)$account['customer_id'], ':shop_id' => $shopId]);
            $pdo->prepare(
                'UPDATE customer_accounts SET phone_login = :phone_login, phone_verified_at = CURRENT_TIMESTAMP ' .
                'WHERE customer_id = :customer_id AND shop_id = :shop_id'
            )->execute([
                ':phone_login' => $newPhoneLogin,
                ':customer_id' => (int)$account['customer_id'],
                ':shop_id' => $shopId,
            ]);
            $pdo->prepare('UPDATE customer_security_tokens SET consumed_at = CURRENT_TIMESTAMP WHERE id = :id')
                ->execute([':id' => (int)$tokenRow['id']]);
            $pdo->commit();
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ((string)$exception->getCode() === '23000') {
                storeApiError('That phone number is already used by another account at this shop.', 409);
            }
            throw $exception;
        }
        storeApiResponse(['message' => 'Your phone number has been updated.']);
    }

    if ($action === 'customer_guest_order_claim_request') {
        $account = customerCurrentAccount($pdo, $shopId);
        $orderCode = strtoupper(trim((string)($data['order_code'] ?? '')));
        if (!preg_match('/^WEB-[A-F0-9]{24}$/D', $orderCode)) {
            storeApiError('Enter a valid online order code.', 400);
        }
        $orderQuery = $pdo->prepare(
            'SELECT id, customer_phone FROM online_orders WHERE shop_id = :shop_id AND order_code = :order_code ' .
            'AND customer_id IS NULL LIMIT 1'
        );
        $orderQuery->execute([':shop_id' => $shopId, ':order_code' => $orderCode]);
        $order = $orderQuery->fetch();
        if ($order) {
            customerCheckThrottle($pdo, $shopId, 'otp', (string)$order['customer_phone']);
            $token = customerGenerateSecurityToken(
                $pdo,
                $shopId,
                (int)$account['customer_id'],
                (int)$order['id'],
                'guest_order_claim',
                normalizeStorePhone((string)$order['customer_phone']),
                600
            );
            try {
                customerDeliverToken('phone', (string)$order['customer_phone'], $token, 'guest order verification', $shopId);
            } catch (CustomerDeliveryException $exception) {
                $pdo->prepare('DELETE FROM customer_security_tokens WHERE token_hash = :token_hash')->execute([':token_hash' => hash('sha256', $token)]);
                throw $exception;
            }
        }
        storeApiResponse(['message' => 'If this guest order can be verified, a code has been sent to the phone used at checkout.']);
    }

    if ($action === 'customer_guest_order_claim_verify') {
        $account = customerCurrentAccount($pdo, $shopId);
        $code = trim((string)($data['code'] ?? ''));
        customerCheckThrottle($pdo, $shopId, 'otp', (string)$account['phone_login']);
        $tokenQuery = $pdo->prepare(
            'SELECT id, order_id FROM customer_security_tokens WHERE shop_id = :shop_id AND customer_id = :customer_id ' .
            'AND token_type = "guest_order_claim" AND token_hash = :token_hash AND consumed_at IS NULL ' .
            'AND expires_at > CURRENT_TIMESTAMP AND attempts < 5 LIMIT 1'
        );
        $tokenQuery->execute([
            ':shop_id' => $shopId,
            ':customer_id' => (int)$account['customer_id'],
            ':token_hash' => hash('sha256', $code),
        ]);
        $tokenRow = $tokenQuery->fetch();
        if (!$tokenRow || !preg_match('/^\d{6}$/D', $code)) {
            storeApiError('This verification code is invalid or expired.', 400);
        }
        $pdo->beginTransaction();
        try {
            $claimUpdate = $pdo->prepare(
                'UPDATE online_orders SET customer_id = :customer_id WHERE id = :order_id AND shop_id = :shop_id AND customer_id IS NULL'
            );
            $claimUpdate->execute([
                ':customer_id' => (int)$account['customer_id'],
                ':order_id' => (int)$tokenRow['order_id'],
                ':shop_id' => $shopId,
            ]);
            if ($claimUpdate->rowCount() !== 1) {
                $pdo->rollBack();
                storeApiError('This guest order has already been claimed or is no longer available.', 409);
            }
            $pdo->prepare('UPDATE customer_security_tokens SET consumed_at = CURRENT_TIMESTAMP WHERE id = :id')
                ->execute([':id' => (int)$tokenRow['id']]);
            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
        storeApiResponse(['message' => 'The order was added to your order history.']);
    }

    if ($action === 'customer_profile_save') {
        $account = customerCurrentAccount($pdo, $shopId);
        $name = trim((string)($data['name'] ?? ''));
        $email = strtolower(trim((string)($data['email'] ?? '')));
        if (!customerValidName($name) || ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL))) {
            storeApiError('Enter a valid name and email address.', 400);
        }
        if ($email !== '') {
            $duplicate = $pdo->prepare('SELECT customer_id FROM customer_accounts WHERE shop_id = :shop_id AND email = :email AND customer_id <> :customer_id LIMIT 1');
            $duplicate->execute([':shop_id' => $shopId, ':email' => $email, ':customer_id' => (int)$account['customer_id']]);
            if ($duplicate->fetch()) {
                storeApiError('That email address is already used by another account at this shop.', 409);
            }
        }
        $pdo->beginTransaction();
        try {
            $pdo->prepare('UPDATE customers SET name = :name WHERE id = :customer_id AND shop_id = :shop_id')
                ->execute([':name' => $name, ':customer_id' => (int)$account['customer_id'], ':shop_id' => $shopId]);
            $pdo->prepare(
                'UPDATE customer_accounts SET email_verified_at = IF(email <=> :new_email, email_verified_at, NULL), email = :email ' .
                'WHERE customer_id = :customer_id AND shop_id = :shop_id'
            )->execute([
                ':email' => $email !== '' ? $email : null,
                ':new_email' => $email !== '' ? $email : null,
                ':customer_id' => (int)$account['customer_id'],
                ':shop_id' => $shopId,
            ]);
            $pdo->commit();
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ((string)$exception->getCode() === '23000') {
                storeApiError('That email address is already used by another account at this shop.', 409);
            }
            throw $exception;
        }
        storeApiResponse(['customer' => customerPublicProfile(customerAccountRow($pdo, $shopId, (int)$account['customer_id']) ?: [])]);
    }

    if ($action === 'customer_password_change') {
        $account = customerCurrentAccount($pdo, $shopId);
        $currentPassword = (string)($data['current_password'] ?? '');
        $newPassword = (string)($data['password'] ?? '');
        $confirmation = (string)($data['password_confirmation'] ?? '');
        $credentials = $pdo->prepare('SELECT password_hash FROM customer_accounts WHERE shop_id = :shop_id AND customer_id = :customer_id');
        $credentials->execute([':shop_id' => $shopId, ':customer_id' => (int)$account['customer_id']]);
        $passwordHash = $credentials->fetchColumn();
        if (!is_string($passwordHash) || !password_verify($currentPassword, $passwordHash)) {
            storeApiError('Your current password is incorrect.', 400);
        }
        if (!customerValidPassword($newPassword) || !hash_equals($newPassword, $confirmation)) {
            storeApiError('Use a password of at least 10 characters and make sure both password fields match.', 400);
        }
        $pdo->beginTransaction();
        try {
            $pdo->prepare('UPDATE customer_accounts SET password_hash = :password_hash, session_version = session_version + 1 WHERE shop_id = :shop_id AND customer_id = :customer_id')
                ->execute([
                    ':password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
                    ':shop_id' => $shopId,
                    ':customer_id' => (int)$account['customer_id'],
                ]);
            $pdo->prepare('DELETE FROM customer_remember_tokens WHERE shop_id = :shop_id AND customer_id = :customer_id')
                ->execute([':shop_id' => $shopId, ':customer_id' => (int)$account['customer_id']]);
            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
        $_SESSION['store_customer_accounts'][(string)$shopId]['session_version'] = (int)$account['session_version'] + 1;
        customerClearRememberCookie($shopId);
        storeApiResponse(['message' => 'Password changed. Sign in again on other devices.']);
    }

    if ($action === 'customer_address_save') {
        $account = customerCurrentAccount($pdo, $shopId);
        $addressId = (int)($data['id'] ?? 0);
        $label = trim((string)($data['label'] ?? 'Home'));
        $recipient = trim((string)($data['recipient_name'] ?? ''));
        $phone = trim((string)($data['phone'] ?? ''));
        $address = trim((string)($data['address'] ?? ''));
        if (
            !customerValidName($recipient)
            || !customerValidPhone($phone)
            || $label === ''
            || strlen($label) > 60
            || $address === ''
            || strlen($address) > 1000
        ) {
            storeApiError('Enter a label, recipient, valid phone number, and delivery address.', 400);
        }
        $makeDefault = !empty($data['is_default']);
        $pdo->beginTransaction();
        try {
            if ($makeDefault) {
                $pdo->prepare('UPDATE customer_addresses SET is_default = 0 WHERE shop_id = :shop_id AND customer_id = :customer_id')
                    ->execute([':shop_id' => $shopId, ':customer_id' => (int)$account['customer_id']]);
            }
            if ($addressId > 0) {
                $update = $pdo->prepare(
                    'UPDATE customer_addresses SET label = :label, recipient_name = :recipient_name, phone = :phone, ' .
                    'address = :address, is_default = :is_default WHERE id = :id AND shop_id = :shop_id AND customer_id = :customer_id'
                );
                $update->execute([
                    ':label' => $label,
                    ':recipient_name' => $recipient,
                    ':phone' => $phone,
                    ':address' => $address,
                    ':is_default' => $makeDefault ? 1 : 0,
                    ':id' => $addressId,
                    ':shop_id' => $shopId,
                    ':customer_id' => (int)$account['customer_id'],
                ]);
                if ($update->rowCount() === 0) {
                    $exists = $pdo->prepare('SELECT 1 FROM customer_addresses WHERE id = :id AND shop_id = :shop_id AND customer_id = :customer_id');
                    $exists->execute([':id' => $addressId, ':shop_id' => $shopId, ':customer_id' => (int)$account['customer_id']]);
                    if (!$exists->fetchColumn()) {
                        $pdo->rollBack();
                        storeApiError('Saved address was not found.', 404);
                    }
                }
                $savedId = $addressId;
            } else {
                $insert = $pdo->prepare(
                    'INSERT INTO customer_addresses (shop_id, customer_id, label, recipient_name, phone, address, is_default) ' .
                    'VALUES (:shop_id, :customer_id, :label, :recipient_name, :phone, :address, :is_default)'
                );
                $insert->execute([
                    ':shop_id' => $shopId,
                    ':customer_id' => (int)$account['customer_id'],
                    ':label' => $label,
                    ':recipient_name' => $recipient,
                    ':phone' => $phone,
                    ':address' => $address,
                    ':is_default' => $makeDefault ? 1 : 0,
                ]);
                $savedId = (int)$pdo->lastInsertId();
            }
            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
        storeApiResponse(['id' => $savedId]);
    }

    if ($action === 'customer_address_delete') {
        $account = customerCurrentAccount($pdo, $shopId);
        $addressId = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$addressId || $addressId < 1) {
            storeApiError('Choose a valid saved address.', 400);
        }
        $delete = $pdo->prepare('DELETE FROM customer_addresses WHERE id = :id AND shop_id = :shop_id AND customer_id = :customer_id');
        $delete->execute([':id' => $addressId, ':shop_id' => $shopId, ':customer_id' => (int)$account['customer_id']]);
        if ($delete->rowCount() !== 1) {
            storeApiError('Saved address was not found.', 404);
        }
        storeApiResponse(['message' => 'Saved address deleted.']);
    }

    if ($action === 'customer_order_details') {
        $account = customerCurrentAccount($pdo, $shopId);
        $orderId = filter_var($data['order_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$orderId || $orderId < 1) {
            storeApiError('Choose a valid order.', 400);
        }
        storeApiResponse(['order' => customerOrderPayload($pdo, $shopId, (int)$account['customer_id'], (int)$orderId)]);
    }

    if ($action === 'customer_reorder') {
        $account = customerCurrentAccount($pdo, $shopId);
        $orderId = filter_var($data['order_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$orderId || $orderId < 1) {
            storeApiError('Choose a valid order.', 400);
        }
        $ownership = $pdo->prepare('SELECT id FROM online_orders WHERE id = :order_id AND shop_id = :shop_id AND customer_id = :customer_id');
        $ownership->execute([':order_id' => $orderId, ':shop_id' => $shopId, ':customer_id' => (int)$account['customer_id']]);
        if (!$ownership->fetch()) {
            storeApiError('Order was not found for this customer account.', 404);
        }
        $itemsQuery = $pdo->prepare(
            'SELECT oi.product_id, oi.quantity, oi.variant_options, p.qty AS available_qty ' .
            'FROM online_order_items oi INNER JOIN products p ON p.id = oi.product_id AND p.shop_id = :shop_id ' .
            'AND p.store_visible = 1 AND p.qty > 0 WHERE oi.order_id = :order_id ORDER BY oi.id ASC'
        );
        $itemsQuery->execute([':shop_id' => $shopId, ':order_id' => $orderId]);
        $items = [];
        foreach ($itemsQuery->fetchAll() as $item) {
            $size = '';
            $color = '';
            if (preg_match('/(?:^| · )Size: ([^·]+)/u', (string)$item['variant_options'], $match)) {
                $size = trim($match[1]);
            }
            if (preg_match('/(?:^| · )Color: ([^·]+)/u', (string)$item['variant_options'], $match)) {
                $color = trim($match[1]);
            }
            $items[] = [
                'product_id' => (int)$item['product_id'],
                'quantity' => min((int)$item['quantity'], (int)$item['available_qty']),
                'size' => $size,
                'color' => $color,
            ];
        }
        storeApiResponse(['items' => array_values(array_filter($items, static fn(array $item): bool => $item['quantity'] > 0))]);
    }

    return true;
}
