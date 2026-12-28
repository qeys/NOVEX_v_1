<?php

declare(strict_types=1);

require __DIR__ . '/config.php';
require_once __DIR__ . '/customer_accounts.php';

header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function storeApiResponse(array $data, int $status = 200): void
{
    jsonResponse(['success' => $status >= 200 && $status < 300, 'data' => $data], $status);
}

function storeApiError(string $message, int $status): void
{
    jsonResponse(['success' => false, 'error' => $message], $status);
}

function activeStore(PDO $pdo, int $shopId): array
{
    if ($shopId <= 0) {
        storeApiError('Choose a valid shop to visit.', 404);
    }

    $query = $pdo->prepare(
        'SELECT id, name, phone, (logo_mime IS NOT NULL AND logo_path IS NOT NULL) AS has_logo ' .
        'FROM shops WHERE id = :id AND is_active = 1 ' .
        'AND (starts_at IS NULL OR starts_at <= CURRENT_TIMESTAMP) ' .
        'AND (ends_at IS NULL OR ends_at > CURRENT_TIMESTAMP) LIMIT 1'
    );
    $query->execute([':id' => $shopId]);
    $shop = $query->fetch();
    if (!$shop) {
        storeApiError('This online store is not available right now.', 404);
    }
    return $shop;
}

function storefrontSettings(PDO $pdo, int $shopId): array
{
    $query = $pdo->prepare('SELECT hero_title, hero_description, accent_color, delivery_enabled, pickup_enabled FROM storefront_settings WHERE shop_id = :shop_id');
    $query->execute([':shop_id' => $shopId]);
    return $query->fetch() ?: [
        'hero_title' => 'Find something you’ll love.',
        'hero_description' => 'Browse our products, order in a few simple steps, and follow your order from confirmation to delivery.',
        'accent_color' => '#126c68',
        'delivery_enabled' => 1,
        'pickup_enabled' => 1,
    ];
}

function activeStoreCoupon(PDO $pdo, int $shopId, string $code, bool $lock = false): ?array
{
    if (!preg_match('/^[A-Z0-9_-]{3,40}$/D', $code)) {
        return null;
    }
    $query = $pdo->prepare(
        'SELECT id, code, discount_type, discount_value, max_redemptions, redemption_count ' .
        'FROM store_coupons WHERE shop_id = :shop_id AND code = :code AND is_active = 1 ' .
        'AND (starts_at IS NULL OR starts_at <= CURRENT_TIMESTAMP) ' .
        'AND (ends_at IS NULL OR ends_at > CURRENT_TIMESTAMP) ' .
        'AND (max_redemptions IS NULL OR redemption_count < max_redemptions) LIMIT 1' .
        ($lock ? ' FOR UPDATE' : '')
    );
    $query->execute([':shop_id' => $shopId, ':code' => $code]);
    $coupon = $query->fetch();
    return $coupon ?: null;
}

function storeCouponDiscount(array $coupon, float $subtotal): float
{
    $discount = $coupon['discount_type'] === 'percent'
        ? round($subtotal * (float)$coupon['discount_value'] / 100, 2)
        : (float)$coupon['discount_value'];
    return min($subtotal, round($discount, 2));
}

function normalizeStorePhone(string $phone): string
{
    return preg_replace('/\D+/', '', $phone) ?? '';
}

function verifyStoreRequest(): array
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        storeApiError('Method not allowed.', 405);
    }
    $origin = (string)($_SERVER['HTTP_ORIGIN'] ?? '');
    if ($origin !== '') {
        $originHost = parse_url($origin, PHP_URL_HOST);
        $requestHost = (string)($_SERVER['HTTP_HOST'] ?? '');
        if (!is_string($originHost) || strcasecmp($originHost, preg_replace('/:\d+$/', '', $requestHost) ?? '') !== 0) {
            storeApiError('Invalid request origin.', 403);
        }
    }
    $contentLength = (int)($_SERVER['CONTENT_LENGTH'] ?? 0);
    if ($contentLength > 65536) {
        storeApiError('Order request is too large.', 413);
    }
    $body = file_get_contents('php://input');
    $input = is_string($body) ? json_decode($body, true) : null;
    if (!is_array($input)) {
        storeApiError('Invalid order request.', 400);
    }
    $csrfToken = (string)($input['csrf_token'] ?? '');
    if ($csrfToken === '' || !hash_equals((string)($_SESSION['store_csrf_token'] ?? ''), $csrfToken)) {
        storeApiError('Your checkout session expired. Refresh the store and try again.', 403);
    }
    if (trim((string)($input['website'] ?? '')) !== '') {
        storeApiError('Unable to submit this order.', 400);
    }
    return $input;
}

$pdo = db();
$action = trim((string)($_GET['action'] ?? 'store'));
$shopId = filter_var($_GET['shop'] ?? $_POST['shop'] ?? 0, FILTER_VALIDATE_INT);
$shopId = is_int($shopId) ? $shopId : 0;

try {
    if ($action === 'product_image') {
        $shop = activeStore($pdo, $shopId);
        $productId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$productId || $productId < 1) {
            http_response_code(404);
            exit;
        }
        $imageId = filter_var($_GET['image_id'] ?? null, FILTER_VALIDATE_INT);
        $imageQuery = $pdo->prepare($imageId
            ? 'SELECT pi.image_path FROM product_images pi INNER JOIN products p ON p.id = pi.product_id AND p.shop_id = pi.shop_id WHERE pi.id = :image_id AND p.id = :id AND p.shop_id = :shop_id AND p.store_visible = 1 LIMIT 1'
            : 'SELECT image_path FROM products WHERE id = :id AND shop_id = :shop_id AND store_visible = 1 LIMIT 1');
        if ($imageId) {
            $imageQuery->bindValue(':image_id', $imageId, PDO::PARAM_INT);
        }
        $imageQuery->bindValue(':id', $productId, PDO::PARAM_INT);
        $imageQuery->bindValue(':shop_id', (int)$shop['id'], PDO::PARAM_INT);
        $imageQuery->execute();
        $relativePath = $imageQuery->fetchColumn();
        if (!is_string($relativePath) || !preg_match('#^store-product-images/[a-f0-9]{48}\.(png|jpg|webp)$#D', $relativePath)) {
            http_response_code(404);
            exit;
        }
        $imageVersion = substr(hash('sha256', $relativePath), 0, 12);
        $requestedVersion = (string)($_GET['v'] ?? '');
        if ($requestedVersion !== '' && !hash_equals($imageVersion, $requestedVersion)) {
            http_response_code(404);
            exit;
        }
        $imagePath = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
        if (!is_file($imagePath)) {
            http_response_code(404);
            exit;
        }
        $extension = pathinfo($relativePath, PATHINFO_EXTENSION);
        header('Content-Type: ' . ['png' => 'image/png', 'jpg' => 'image/jpeg', 'webp' => 'image/webp'][$extension]);
        header('Cache-Control: ' . ($requestedVersion !== ''
            ? 'public, max-age=31536000, immutable'
            : 'public, max-age=86400'));
        header('Content-Length: ' . (string)filesize($imagePath));
        readfile($imagePath);
        exit;
    }

    if (handleCustomerAccountAction($pdo, $action, $shopId)) {
        exit;
    }

    if ($action === 'store') {
        $shop = activeStore($pdo, $shopId);
        $settings = storefrontSettings($pdo, $shopId);
        if (empty($_SESSION['store_csrf_token'])) {
            $_SESSION['store_csrf_token'] = bin2hex(random_bytes(32));
        }
        $productQuery = $pdo->prepare(
            'SELECT p.id, p.name, p.category, p.barcode, p.sku, p.price, p.sale_price, p.qty, p.description, p.image_path, p.created_at, ' .
            'p.size_options, p.color_options, p.is_featured, ' .
            'COALESCE(t.rate, 0) AS tax_rate ' .
            'FROM products p LEFT JOIN taxes t ON t.id = p.tax_id AND t.shop_id = p.shop_id ' .
            'AND t.is_active = 1 AND t.usage_type IN ("sales", "both") ' .
            'WHERE p.shop_id = :shop_id AND p.qty > 0 AND p.store_visible = 1 ORDER BY p.is_featured DESC, p.name ASC'
        );
        $productQuery->execute([':shop_id' => $shopId]);
        $salesQuery = $pdo->prepare(
            'SELECT si.product_id, SUM(si.qty) AS sold_count ' .
            'FROM sale_items si INNER JOIN sales s ON s.id = si.sale_id ' .
            'WHERE s.shop_id = :shop_id GROUP BY si.product_id ORDER BY sold_count DESC, si.product_id ASC'
        );
        $salesQuery->execute([':shop_id' => $shopId]);
        $bestSellerRanks = [];
        $rank = 0;
        foreach ($salesQuery->fetchAll() as $sale) {
            $bestSellerRanks[(int)$sale['product_id']] = ++$rank;
        }
        $products = array_map(static function (array $product) use ($bestSellerRanks, $shopId): array {
            return [
                'id' => (int)$product['id'],
                'name' => (string)$product['name'],
                'category' => (string)$product['category'],
                'barcode' => (string)$product['barcode'],
                'sku' => (string)($product['sku'] ?? $product['barcode']),
                'price' => (float)$product['price'],
                'sale_price' => $product['sale_price'] !== null ? (float)$product['sale_price'] : null,
                'qty' => (int)$product['qty'],
                'description' => (string)($product['description'] ?? ''),
                'image_url' => $product['image_path'] !== null
                    ? 'store_api.php?action=product_image&shop=' . (int)$shopId . '&id=' . (int)$product['id'] . '&v=' . substr(hash('sha256', (string)$product['image_path']), 0, 12)
                    : null,
                'sizes' => array_values(array_filter(array_map('trim', explode(',', (string)($product['size_options'] ?? ''))))),
                'colors' => array_values(array_filter(array_map('trim', explode(',', (string)($product['color_options'] ?? ''))))),
                'featured' => (bool)$product['is_featured'],
                'created_at' => (string)$product['created_at'],
                'best_seller_rank' => $bestSellerRanks[(int)$product['id']] ?? null,
                'tax_rate' => (float)$product['tax_rate'],
            ];
        }, $productQuery->fetchAll());
        $galleryQuery = $pdo->prepare(
            'SELECT pi.id, pi.product_id, pi.image_path, p.image_path AS main_image_path ' .
            'FROM product_images pi INNER JOIN products p ON p.id = pi.product_id AND p.shop_id = pi.shop_id ' .
            'WHERE pi.shop_id = :shop_id AND p.store_visible = 1 ' .
            'ORDER BY pi.product_id ASC, (pi.image_path = p.image_path) DESC, pi.id ASC'
        );
        $galleryQuery->execute([':shop_id' => $shopId]);
        $productImages = [];
        foreach ($galleryQuery->fetchAll() as $image) {
            $productId = (int)$image['product_id'];
            $imageUrl = 'store_api.php?action=product_image&shop=' . (int)$shopId . '&id=' . $productId . '&image_id=' . (int)$image['id'] . '&v=' . substr(hash('sha256', (string)$image['image_path']), 0, 12);
            $productImages[$productId][] = [
                'image_url' => $imageUrl,
                'is_main' => $image['image_path'] === $image['main_image_path'],
            ];
        }
        foreach ($products as &$product) {
            $product['images'] = $productImages[$product['id']] ?? [];
            if ($product['images'] !== []) {
                $mainImage = array_values(array_filter($product['images'], static fn(array $image): bool => $image['is_main']));
                $product['image_url'] = $mainImage[0]['image_url'] ?? $product['images'][0]['image_url'];
            } elseif ($product['image_url'] !== null) {
                $product['images'] = [['image_url' => $product['image_url'], 'is_main' => true]];
            }
        }
        unset($product);
        $storePhone = trim((string)($shop['phone'] ?? ''));
        storeApiResponse([
            'shop' => [
                'id' => (int)$shop['id'],
                'name' => (string)$shop['name'],
                'phone' => $storePhone,
                'logo_url' => (int)$shop['has_logo'] ? 'shop_logo.php?id=' . (int)$shop['id'] . '&public=1' : null,
                'hero_title' => (string)$settings['hero_title'],
                'hero_description' => (string)$settings['hero_description'],
                'accent_color' => (string)$settings['accent_color'],
                'delivery_enabled' => (bool)$settings['delivery_enabled'],
                'pickup_enabled' => (bool)$settings['pickup_enabled'],
            ],
            'products' => $products,
            'csrf_token' => $_SESSION['store_csrf_token'],
        ]);
    }

    if ($action === 'place_order') {
        $input = verifyStoreRequest();
        $shop = activeStore($pdo, $shopId);
        $settings = storefrontSettings($pdo, $shopId);
        $isGuestCheckout = array_key_exists('guest_checkout', $input)
            ? filter_var($input['guest_checkout'], FILTER_VALIDATE_BOOLEAN)
            : true;
        $customerAccount = $isGuestCheckout ? null : customerCurrentAccount($pdo, $shopId, false);
        if (!$isGuestCheckout && !$customerAccount) {
            storeApiError('Sign in to your customer account or choose guest checkout.', 401);
        }
        $customerId = $customerAccount ? (int)$customerAccount['customer_id'] : null;
        $name = $customerAccount ? (string)$customerAccount['name'] : trim((string)($input['name'] ?? ''));
        $phone = $customerAccount ? (string)$customerAccount['phone'] : trim((string)($input['phone'] ?? ''));
        $email = $customerAccount ? (string)($customerAccount['email'] ?? '') : trim((string)($input['email'] ?? ''));
        $fulfillment = (string)($input['fulfillment_method'] ?? 'delivery');
        $address = trim((string)($input['delivery_address'] ?? ''));
        $payment = (string)($input['payment_method'] ?? 'Cash');
        $note = trim((string)($input['customer_note'] ?? ''));
        $items = $input['items'] ?? null;
        $couponCode = strtoupper(trim((string)($input['coupon_code'] ?? '')));

        if ($name === '' || mb_strlen($name) > 150) {
            storeApiError('Enter your name (up to 150 characters).', 400);
        }
        if (mb_strlen($phone) > 40 || strlen(normalizeStorePhone($phone)) < 5) {
            storeApiError('Enter a valid phone number.', 400);
        }
        if ($email !== '' && (mb_strlen($email) > 190 || filter_var($email, FILTER_VALIDATE_EMAIL) === false)) {
            storeApiError('Enter a valid email address.', 400);
        }
        if (!in_array($fulfillment, ['delivery', 'pickup'], true)) {
            storeApiError('Choose delivery or store pickup.', 400);
        }
        if (($fulfillment === 'delivery' && empty($settings['delivery_enabled'])) || ($fulfillment === 'pickup' && empty($settings['pickup_enabled']))) {
            storeApiError('This fulfillment option is not currently available.', 400);
        }
        if ($fulfillment === 'delivery' && ($address === '' || mb_strlen($address) > 1000)) {
            storeApiError('Enter a delivery address (up to 1,000 characters).', 400);
        }
        if ($note !== '' && mb_strlen($note) > 500) {
            storeApiError('Order notes must be 500 characters or fewer.', 400);
        }
        if (!in_array($payment, ['Cash', 'EVC Plus'], true)) {
            storeApiError('Choose cash or EVC Plus payment.', 400);
        }
        if ($payment === 'EVC Plus' && trim((string)($shop['phone'] ?? '')) === '') {
            storeApiError('EVC Plus is unavailable for this store. Choose cash instead.', 400);
        }
        if (!is_array($items) || $items === [] || count($items) > 100) {
            storeApiError('Add products to your cart before placing an order.', 400);
        }

        $quantities = [];
        $cartItems = [];
        foreach ($items as $item) {
            if (!is_array($item)) {
                storeApiError('Your cart contains an invalid product.', 400);
            }
            $productId = filter_var($item['product_id'] ?? null, FILTER_VALIDATE_INT);
            $quantity = filter_var($item['quantity'] ?? null, FILTER_VALIDATE_INT);
            if (!$productId || !$quantity || $quantity < 1 || $quantity > 999) {
                storeApiError('Your cart contains an invalid product quantity.', 400);
            }
            $size = trim((string)($item['size'] ?? ''));
            $color = trim((string)($item['color'] ?? ''));
            if (mb_strlen($size) > 40 || mb_strlen($color) > 40) {
                storeApiError('A selected product option is invalid.', 400);
            }
            $quantities[$productId] = ($quantities[$productId] ?? 0) + $quantity;
            if ($quantities[$productId] > 999) {
                storeApiError('Maximum quantity per product is 999.', 400);
            }
            $cartItems[] = ['product_id' => (int)$productId, 'quantity' => (int)$quantity, 'size' => $size, 'color' => $color];
        }

        $pdo->beginTransaction();
        $productQuery = $pdo->prepare(
            'SELECT p.id, p.name, p.price, p.sale_price, p.qty, p.size_options, p.color_options, COALESCE(t.rate, 0) AS tax_rate ' .
            'FROM products p LEFT JOIN taxes t ON t.id = p.tax_id AND t.shop_id = p.shop_id ' .
            'AND t.is_active = 1 AND t.usage_type IN ("sales", "both") ' .
            'WHERE p.shop_id = :shop_id AND p.id = :product_id AND p.store_visible = 1 FOR UPDATE'
        );
        $orderItems = [];
        $subtotal = 0.0;
        $taxTotal = 0.0;
        foreach ($quantities as $productId => $quantity) {
            $productQuery->execute([':shop_id' => $shopId, ':product_id' => $productId]);
            $product = $productQuery->fetch();
            if (!$product) {
                throw new InvalidArgumentException('A product in your cart is no longer available.');
            }
            if ((int)$product['qty'] < $quantity) {
                throw new InvalidArgumentException($product['name'] . ' does not have enough stock for that quantity.');
            }
            $regularPrice = (float)$product['price'];
            $salePrice = $product['sale_price'] !== null ? (float)$product['sale_price'] : null;
            $taxRate = (float)$product['tax_rate'];
            if ($regularPrice < 0 || ($salePrice !== null && ($salePrice < 0 || $salePrice >= $regularPrice)) || $taxRate < 0 || $taxRate > 100) {
                throw new InvalidArgumentException('A product in your cart has invalid pricing or tax settings.');
            }
            $unitPrice = round($salePrice ?? $regularPrice, 6);
            $availableSizes = array_values(array_filter(array_map('trim', explode(',', (string)($product['size_options'] ?? '')))));
            $availableColors = array_values(array_filter(array_map('trim', explode(',', (string)($product['color_options'] ?? '')))));
            $selectedItems = array_filter($cartItems, static fn(array $item): bool => $item['product_id'] === (int)$productId);
            foreach ($selectedItems as $selected) {
                if (($availableSizes && !in_array($selected['size'], $availableSizes, true)) || (!$availableSizes && $selected['size'] !== '')) {
                    throw new InvalidArgumentException('A selected size is not available for ' . $product['name'] . '.');
                }
                if (($availableColors && !in_array($selected['color'], $availableColors, true)) || (!$availableColors && $selected['color'] !== '')) {
                    throw new InvalidArgumentException('A selected color is not available for ' . $product['name'] . '.');
                }
                $lineTotal = round($unitPrice * $selected['quantity'], 2);
                $subtotal += $lineTotal;
                $orderItems[] = [
                    'product_id' => (int)$product['id'],
                    'product_name' => (string)$product['name'],
                    'quantity' => $selected['quantity'],
                    'unit_price' => $unitPrice,
                    'variant_options' => implode(' · ', array_filter([
                        $selected['size'] !== '' ? 'Size: ' . $selected['size'] : '',
                        $selected['color'] !== '' ? 'Color: ' . $selected['color'] : '',
                    ])) ?: null,
                    'line_total' => $lineTotal,
                    'tax_rate' => (float)$product['tax_rate'],
                    'tax_amount' => 0.0,
                ];
            }
        }
        $subtotal = round($subtotal, 2);
        $coupon = $couponCode !== '' ? activeStoreCoupon($pdo, $shopId, $couponCode, true) : null;
        if ($couponCode !== '' && !$coupon) {
            throw new InvalidArgumentException('This coupon is invalid, expired or has reached its redemption limit.');
        }
        $discount = $coupon ? storeCouponDiscount($coupon, $subtotal) : 0.0;
        $discountCents = (int)round($discount * 100);
        $allocatedDiscountCents = 0;
        foreach ($orderItems as $index => &$orderItem) {
            $lineCents = (int)round($orderItem['line_total'] * 100);
            $lineDiscountCents = $index === count($orderItems) - 1
                ? $discountCents - $allocatedDiscountCents
                : min($discountCents - $allocatedDiscountCents, (int)round($discountCents * $lineCents / max(1, (int)round($subtotal * 100))));
            $allocatedDiscountCents += $lineDiscountCents;
            $taxableCents = $lineCents - $lineDiscountCents;
            $orderItem['tax_amount'] = round(round($taxableCents * $orderItem['tax_rate'] / 100) / 100, 2);
            $taxTotal += $orderItem['tax_amount'];
        }
        unset($orderItem);
        $taxTotal = round($taxTotal, 2);
        $total = round($subtotal + $taxTotal - $discount, 2);
        if ($total > 9999999999.99) {
            throw new InvalidArgumentException('The order total is too large to process.');
        }
        $orderCode = 'WEB-' . strtoupper(bin2hex(random_bytes(12)));
        $orderInsert = $pdo->prepare(
            'INSERT INTO online_orders ' .
            '(shop_id, customer_id, order_code, customer_name, customer_phone, customer_email, ' .
            'fulfillment_method, delivery_address, payment_method, payment_number, customer_note, subtotal, tax_total, discount_amount, coupon_id, coupon_code, total) ' .
            'VALUES (:shop_id, :customer_id, :order_code, :customer_name, :customer_phone, :customer_email, ' .
            ':fulfillment_method, :delivery_address, :payment_method, :payment_number, :customer_note, :subtotal, :tax_total, :discount_amount, :coupon_id, :coupon_code, :total)'
        );
        $orderInsert->execute([
            ':shop_id' => $shopId,
            ':customer_id' => $customerId,
            ':order_code' => $orderCode,
            ':customer_name' => $name,
            ':customer_phone' => $phone,
            ':customer_email' => $email !== '' ? $email : null,
            ':fulfillment_method' => $fulfillment,
            ':delivery_address' => $fulfillment === 'delivery' ? $address : null,
            ':payment_method' => $payment,
            ':payment_number' => $payment === 'EVC Plus' ? trim((string)$shop['phone']) : null,
            ':customer_note' => $note !== '' ? $note : null,
            ':subtotal' => $subtotal,
            ':tax_total' => $taxTotal,
            ':discount_amount' => $discount,
            ':coupon_id' => $coupon ? (int)$coupon['id'] : null,
            ':coupon_code' => $coupon ? (string)$coupon['code'] : null,
            ':total' => $total,
        ]);
        $orderId = (int)$pdo->lastInsertId();
        $itemInsert = $pdo->prepare(
            'INSERT INTO online_order_items ' .
            '(order_id, product_id, product_name, quantity, unit_price, variant_options, line_total, tax_rate, tax_amount) ' .
            'VALUES (:order_id, :product_id, :product_name, :quantity, :unit_price, :variant_options, :line_total, :tax_rate, :tax_amount)'
        );
        foreach ($orderItems as $item) {
            $itemInsert->execute([':order_id' => $orderId] + $item);
        }
        if ($coupon) {
            $pdo->prepare('UPDATE store_coupons SET redemption_count = redemption_count + 1 WHERE id = :id AND shop_id = :shop_id')->execute([
                ':id' => (int)$coupon['id'],
                ':shop_id' => $shopId,
            ]);
        }
        $pdo->commit();
        storeApiResponse([
            'order_code' => $orderCode,
            'total' => $total,
            'discount_amount' => $discount,
            'coupon_code' => $coupon ? (string)$coupon['code'] : null,
            'payment_method' => $payment,
            'payment_number' => $payment === 'EVC Plus' ? (string)$shop['phone'] : null,
        ], 201);
    }

    if ($action === 'validate_coupon') {
        $input = verifyStoreRequest();
        activeStore($pdo, $shopId);
        $couponCode = strtoupper(trim((string)($input['coupon_code'] ?? '')));
        $subtotal = filter_var($input['subtotal'] ?? null, FILTER_VALIDATE_FLOAT);
        if ($couponCode === '' || $subtotal === false || $subtotal <= 0) {
            storeApiError('Enter a coupon code and add items to your cart first.', 400);
        }
        $coupon = activeStoreCoupon($pdo, $shopId, $couponCode);
        if (!$coupon) {
            storeApiError('This coupon is invalid, expired or has reached its redemption limit.', 404);
        }
        storeApiResponse([
            'code' => (string)$coupon['code'],
            'discount_type' => (string)$coupon['discount_type'],
            'discount_value' => (float)$coupon['discount_value'],
            'discount_amount' => storeCouponDiscount($coupon, round((float)$subtotal, 2)),
        ]);
    }

    if ($action === 'track') {
        $input = verifyStoreRequest();
        $shop = activeStore($pdo, $shopId);
        $orderCode = strtoupper(trim((string)($input['order_code'] ?? '')));
        $phone = trim((string)($input['phone'] ?? ''));
        if (!preg_match('/^WEB-[A-F0-9]{24}$/D', $orderCode) || strlen(normalizeStorePhone($phone)) < 5) {
            storeApiError('Enter a valid order code and the phone number used at checkout.', 400);
        }
        $orderQuery = $pdo->prepare(
            'SELECT o.order_code, o.customer_name, o.customer_phone, o.fulfillment_method, o.payment_method, ' .
            'o.payment_number, o.status, o.subtotal, o.tax_total, o.discount_amount, o.coupon_code, o.total, o.created_at, o.id ' .
            'FROM online_orders o WHERE o.shop_id = :shop_id AND o.order_code = :order_code LIMIT 1'
        );
        $orderQuery->execute([':shop_id' => (int)$shop['id'], ':order_code' => $orderCode]);
        $order = $orderQuery->fetch();
        if (!$order || !hash_equals(normalizeStorePhone((string)$order['customer_phone']), normalizeStorePhone($phone))) {
            storeApiError('We could not find an order matching those details.', 404);
        }
        $itemQuery = $pdo->prepare(
            'SELECT product_name, quantity, unit_price, variant_options, line_total, tax_amount ' .
            'FROM online_order_items WHERE order_id = :order_id ORDER BY id ASC'
        );
        $itemQuery->execute([':order_id' => (int)$order['id']]);
        unset($order['id']);
        $order['items'] = $itemQuery->fetchAll();
        $order['total'] = (float)$order['total'];
        storeApiResponse($order);
    }

    storeApiError('Unknown store action.', 404);
} catch (InvalidArgumentException $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    storeApiError($exception->getMessage(), 400);
} catch (CustomerDeliveryException $exception) {
    error_log('Customer account delivery failed: ' . $exception->getMessage());
    storeApiError('Account recovery or verification delivery is unavailable. Please try again later or contact the shop.', 503);
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Online store request failed: ' . $exception->getMessage());
    storeApiError('The online store could not complete this request. Please try again.', 500);
}
