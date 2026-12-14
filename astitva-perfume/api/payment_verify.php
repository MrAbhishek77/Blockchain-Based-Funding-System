<?php
/**
 * Astitva Perfumes - Payment Authentication & Verification API
 * Verifies cryptographic signatures from Razorpay, Stripe, PayPal, and UPI
 * Method: POST
 */

header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../services/PaymentGateway.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit;
}

try {
    $db = Database::getConnection();
    $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

    $orderNumber = trim($input['order_number'] ?? '');
    $gateway = strtolower(trim($input['gateway'] ?? ''));

    if (empty($orderNumber) || empty($gateway)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Order number and payment gateway are required']);
        exit;
    }

    // Fetch order record
    $stmt = $db->prepare("SELECT * FROM orders WHERE order_number = :order_number");
    $stmt->execute([':order_number' => $orderNumber]);
    $order = $stmt->fetch();

    if (!$order) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Order not found']);
        exit;
    }

    // Verify payment using unified gateway
    $verification = PaymentGateway::verifyPayment($gateway, $input);

    if (!$verification['success']) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'message' => 'Payment authentication failed: ' . ($verification['message'] ?? 'Invalid signature')
        ]);
        exit;
    }

    $paymentId = $verification['payment_id'] ?? 'AUTH-' . bin2hex(random_bytes(6));
    $paymentStatus = ($gateway === 'cod') ? 'cod_verified' : 'paid';

    // Update order status in database
    $updateStmt = $db->prepare("
        UPDATE orders SET 
            payment_status = :p_status,
            order_status = 'confirmed',
            payment_id = :p_id 
        WHERE id = :id
    ");

    $updateStmt->execute([
        ':p_status' => $paymentStatus,
        ':p_id' => $paymentId,
        ':id' => $order['id']
    ]);

    // Clear cart & applied vouchers upon successful payment
    $_SESSION['cart'] = [];
    unset($_SESSION['applied_coupon']);

    echo json_encode([
        'status' => 'success',
        'message' => 'Payment successfully authenticated and order confirmed!',
        'order_number' => $orderNumber,
        'payment_id' => $paymentId,
        'redirect_url' => 'order-success.php?order=' . urlencode($orderNumber)
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Payment verification exception: ' . $e->getMessage()
    ]);
}
