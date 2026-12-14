<?php
/**
 * Astitva Perfumes - Checkout API
 * Creates order and initiates payment gateway payload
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
    $cart = getCart();

    if (empty($cart)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Your shopping bag is empty']);
        exit;
    }

    $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

    // Validate Customer & Shipping Information
    $customerName = trim($input['name'] ?? '');
    $customerEmail = strtolower(trim($input['email'] ?? ''));
    $customerPhone = trim($input['phone'] ?? '');
    $address = trim($input['address'] ?? '');
    $city = trim($input['city'] ?? '');
    $state = trim($input['state'] ?? '');
    $pincode = trim($input['pincode'] ?? '');
    $paymentMethod = strtolower(trim($input['payment_method'] ?? 'razorpay'));
    $deliveryNote = trim($input['delivery_note'] ?? '');

    if (empty($customerName) || empty($customerEmail) || empty($customerPhone) || empty($address) || empty($city) || empty($pincode)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Please fill in all required shipping and contact details']);
        exit;
    }

    if (!filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Please provide a valid email address for order notifications']);
        exit;
    }

    $totals = getCartTotals();
    $orderNumber = 'AST-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));
    $userId = $_SESSION['user_id'] ?? null;

    // Insert Order within Transaction
    $db->beginTransaction();

    $orderStmt = $db->prepare("
        INSERT INTO orders (
            order_number, user_id, customer_name, customer_email, customer_phone,
            shipping_address, city, state, pincode, country,
            subtotal, discount, shipping_fee, tax, total,
            payment_method, payment_status, order_status, delivery_note
        ) VALUES (
            :order_number, :user_id, :name, :email, :phone,
            :address, :city, :state, :pincode, 'India',
            :subtotal, :discount, :shipping_fee, :tax, :total,
            :payment_method, 'pending', 'placed', :delivery_note
        )
    ");

    $orderStmt->execute([
        ':order_number' => $orderNumber,
        ':user_id' => $userId,
        ':name' => $customerName,
        ':email' => $customerEmail,
        ':phone' => $customerPhone,
        ':address' => $address,
        ':city' => $city,
        ':state' => $state,
        ':pincode' => $pincode,
        ':subtotal' => $totals['subtotal'],
        ':discount' => $totals['discount'],
        ':shipping_fee' => $totals['shipping'],
        ':tax' => $totals['tax'],
        ':total' => $totals['grand_total'],
        ':payment_method' => $paymentMethod,
        ':delivery_note' => $deliveryNote
    ]);

    $orderId = $db->lastInsertId();

    // Insert Order Items
    $itemStmt = $db->prepare("
        INSERT INTO order_items (order_id, product_id, product_name, size, price, quantity, total, image)
        VALUES (:order_id, :product_id, :product_name, :size, :price, :quantity, :total, :image)
    ");

    $stockUpdateStmt = $db->prepare("
        UPDATE products SET stock = MAX(0, stock - :qty) WHERE id = :id
    ");

    foreach ($cart as $item) {
        $itemTotal = $item['price'] * $item['quantity'];
        $itemStmt->execute([
            ':order_id' => $orderId,
            ':product_id' => $item['product_id'],
            ':product_name' => $item['name'],
            ':size' => $item['size'],
            ':price' => $item['price'],
            ':quantity' => $item['quantity'],
            ':total' => $itemTotal,
            ':image' => $item['image']
        ]);

        $stockUpdateStmt->execute([
            ':qty' => $item['quantity'],
            ':id' => $item['product_id']
        ]);
    }

    $db->commit();

    // Prepare order data for payment gateway initiation
    $orderData = [
        'id' => $orderId,
        'order_number' => $orderNumber,
        'total' => $totals['grand_total'],
        'customer_name' => $customerName,
        'customer_email' => $customerEmail,
        'customer_phone' => $customerPhone
    ];

    // Call unified payment service
    $paymentResponse = PaymentGateway::initiatePayment($paymentMethod, $orderData);

    // Save gateway order id if available
    if (!empty($paymentResponse['gateway_order_id'])) {
        $updateGatewayOrder = $db->prepare("UPDATE orders SET gateway_order_id = :gid WHERE id = :id");
        $updateGatewayOrder->execute([':gid' => $paymentResponse['gateway_order_id'], ':id' => $orderId]);
    }

    // Save pending order info in session
    $_SESSION['last_order_number'] = $orderNumber;
    $_SESSION['last_order_id'] = $orderId;

    echo json_encode([
        'status' => 'success',
        'message' => 'Order created. Initializing secure payment...',
        'order_number' => $orderNumber,
        'order_id' => $orderId,
        'amount' => $totals['grand_total'],
        'formatted_amount' => formatPrice($totals['grand_total']),
        'payment_method' => $paymentMethod,
        'payment_data' => $paymentResponse
    ]);

} catch (Exception $e) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Checkout failed: ' . $e->getMessage()
    ]);
}
