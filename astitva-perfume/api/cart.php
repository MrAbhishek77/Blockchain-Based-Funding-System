<?php
/**
 * Astitva Perfumes - Cart API
 * Methods: GET, POST
 */

header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$method = $_SERVER['REQUEST_METHOD'];
$db = Database::getConnection();

if ($method === 'GET') {
    $cart = getCart();
    $totals = getCartTotals();

    echo json_encode([
        'status' => 'success',
        'items' => array_values($cart),
        'totals' => $totals
    ]);
    exit;
}

if ($method === 'POST') {
    // Read raw JSON or POST form body
    $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
    $action = $input['action'] ?? '';

    switch ($action) {
        case 'add':
            $productId = (int)($input['product_id'] ?? 0);
            $size = trim($input['size'] ?? '100ml Flacon');
            $quantity = max(1, (int)($input['quantity'] ?? 1));

            if (!$productId) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Invalid product identifier']);
                exit;
            }

            // Fetch product from DB
            $stmt = $db->prepare("SELECT id, name, price, stock, image, concentration FROM products WHERE id = :id");
            $stmt->execute([':id' => $productId]);
            $product = $stmt->fetch();

            if (!$product) {
                http_response_code(404);
                echo json_encode(['status' => 'error', 'message' => 'Fragrance flacon not found']);
                exit;
            }

            // Check size modifier
            $unitPrice = (float)$product['price'];
            $sizeStmt = $db->prepare("SELECT price_modifier FROM product_sizes WHERE product_id = :pid AND size_label = :size");
            $sizeStmt->execute([':pid' => $productId, ':size' => $size]);
            $sizeRow = $sizeStmt->fetch();
            if ($sizeRow) {
                $unitPrice += (float)$sizeRow['price_modifier'];
            }

            $itemKey = $productId . '_' . md5($size);

            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            if (isset($_SESSION['cart'][$itemKey])) {
                $_SESSION['cart'][$itemKey]['quantity'] += $quantity;
            } else {
                $_SESSION['cart'][$itemKey] = [
                    'item_key' => $itemKey,
                    'product_id' => $product['id'],
                    'name' => $product['name'],
                    'concentration' => $product['concentration'],
                    'size' => $size,
                    'price' => $unitPrice,
                    'formatted_price' => formatPrice($unitPrice),
                    'quantity' => $quantity,
                    'image' => $product['image']
                ];
            }

            echo json_encode([
                'status' => 'success',
                'message' => 'Fragrance added to your shopping bag',
                'cart_count' => getCartCount(),
                'totals' => getCartTotals()
            ]);
            exit;

        case 'update':
            $itemKey = trim($input['item_key'] ?? '');
            $quantity = (int)($input['quantity'] ?? 1);

            if (isset($_SESSION['cart'][$itemKey])) {
                if ($quantity <= 0) {
                    unset($_SESSION['cart'][$itemKey]);
                } else {
                    $_SESSION['cart'][$itemKey]['quantity'] = min(20, $quantity);
                }
            }

            echo json_encode([
                'status' => 'success',
                'message' => 'Shopping bag updated',
                'cart_count' => getCartCount(),
                'totals' => getCartTotals()
            ]);
            exit;

        case 'remove':
            $itemKey = trim($input['item_key'] ?? '');
            if (isset($_SESSION['cart'][$itemKey])) {
                unset($_SESSION['cart'][$itemKey]);
            }

            echo json_encode([
                'status' => 'success',
                'message' => 'Fragrance removed from shopping bag',
                'cart_count' => getCartCount(),
                'totals' => getCartTotals()
            ]);
            exit;

        case 'clear':
            $_SESSION['cart'] = [];
            unset($_SESSION['applied_coupon']);

            echo json_encode([
                'status' => 'success',
                'message' => 'Shopping bag cleared',
                'cart_count' => 0,
                'totals' => getCartTotals()
            ]);
            exit;

        case 'apply_coupon':
            $code = strtoupper(trim($input['code'] ?? ''));
            if (empty($code)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Please provide a coupon code']);
                exit;
            }

            $stmt = $db->prepare("SELECT * FROM coupons WHERE code = :code AND is_active = 1");
            $stmt->execute([':code' => $code]);
            $coupon = $stmt->fetch();

            if (!$coupon) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Invalid or expired promotional code']);
                exit;
            }

            $totals = getCartTotals();
            if ($totals['subtotal'] < (float)$coupon['min_spend']) {
                http_response_code(400);
                echo json_encode([
                    'status' => 'error', 
                    'message' => 'Coupon ' . $code . ' requires minimum bag value of ' . formatPrice((float)$coupon['min_spend'])
                ]);
                exit;
            }

            $_SESSION['applied_coupon'] = $coupon;

            echo json_encode([
                'status' => 'success',
                'message' => "Privilege code {$code} applied successfully!",
                'totals' => getCartTotals()
            ]);
            exit;

        case 'remove_coupon':
            unset($_SESSION['applied_coupon']);
            echo json_encode([
                'status' => 'success',
                'message' => 'Promotional code removed',
                'totals' => getCartTotals()
            ]);
            exit;

        default:
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Unknown cart action']);
            exit;
    }
}
