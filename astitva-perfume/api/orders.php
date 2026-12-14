<?php
/**
 * Astitva Perfumes - Orders API
 * Fetch customer orders or track specific order
 * Methods: GET
 */

header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$db = Database::getConnection();

// Single Order Lookup (Tracking or Success page)
if (isset($_GET['order_number'])) {
    $orderNumber = trim($_GET['order_number']);
    $stmt = $db->prepare("SELECT * FROM orders WHERE order_number = :num");
    $stmt->execute([':num' => $orderNumber]);
    $order = $stmt->fetch();

    if (!$order) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Order not found']);
        exit;
    }

    $itemStmt = $db->prepare("SELECT * FROM order_items WHERE order_id = :oid");
    $itemStmt->execute([':oid' => $order['id']]);
    $order['items'] = $itemStmt->fetchAll();

    $order['formatted_subtotal'] = formatPrice((float)$order['subtotal']);
    $order['formatted_discount'] = formatPrice((float)$order['discount']);
    $order['formatted_shipping'] = formatPrice((float)$order['shipping_fee']);
    $order['formatted_tax'] = formatPrice((float)$order['tax']);
    $order['formatted_total'] = formatPrice((float)$order['total']);

    echo json_encode([
        'status' => 'success',
        'order' => $order
    ]);
    exit;
}

// User's Order History
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Please sign in to view order history']);
    exit;
}

$userId = $_SESSION['user_id'];
$stmt = $db->prepare("SELECT * FROM orders WHERE user_id = :uid ORDER BY id DESC");
$stmt->execute([':uid' => $userId]);
$orders = $stmt->fetchAll();

$itemStmt = $db->prepare("SELECT * FROM order_items WHERE order_id = :oid");
foreach ($orders as &$order) {
    $itemStmt->execute([':oid' => $order['id']]);
    $order['items'] = $itemStmt->fetchAll();
    $order['formatted_total'] = formatPrice((float)$order['total']);
}

echo json_encode([
    'status' => 'success',
    'count' => count($orders),
    'orders' => $orders
]);
