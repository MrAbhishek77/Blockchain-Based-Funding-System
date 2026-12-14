<?php
/**
 * Astitva Perfumes - Reviews API
 * Methods: GET, POST
 */

header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$method = $_SERVER['REQUEST_METHOD'];
$db = Database::getConnection();

if ($method === 'GET') {
    $productId = (int)($_GET['product_id'] ?? 0);
    if (!$productId) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Product ID is required']);
        exit;
    }

    $stmt = $db->prepare("SELECT * FROM reviews WHERE product_id = :pid ORDER BY id DESC");
    $stmt->execute([':pid' => $productId]);
    $reviews = $stmt->fetchAll();

    echo json_encode([
        'status' => 'success',
        'count' => count($reviews),
        'reviews' => $reviews
    ]);
    exit;
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;

    $productId = (int)($input['product_id'] ?? 0);
    $userName = trim($input['name'] ?? ($_SESSION['user_name'] ?? 'Connoisseur'));
    $userEmail = trim($input['email'] ?? ($_SESSION['user_email'] ?? ''));
    $rating = max(1, min(5, (int)($input['rating'] ?? 5)));
    $title = trim($input['title'] ?? '');
    $comment = trim($input['comment'] ?? '');

    if (!$productId || empty($comment)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Product ID and review impressions are required']);
        exit;
    }

    $stmt = $db->prepare("
        INSERT INTO reviews (product_id, user_name, user_email, rating, title, comment, verified_buyer)
        VALUES (:pid, :name, :email, :rating, :title, :comment, 1)
    ");
    $stmt->execute([
        ':pid' => $productId,
        ':name' => $userName,
        ':email' => $userEmail,
        ':rating' => $rating,
        ':title' => $title,
        ':comment' => $comment
    ]);

    // Recalculate product rating
    $calcStmt = $db->prepare("SELECT AVG(rating) as avg_rating, COUNT(id) as total_revs FROM reviews WHERE product_id = :pid");
    $calcStmt->execute([':pid' => $productId]);
    $res = $calcStmt->fetch();

    $updateStmt = $db->prepare("UPDATE products SET rating = :avg_r, reviews_count = :cnt WHERE id = :pid");
    $updateStmt->execute([
        ':avg_r' => round((float)$res['avg_rating'], 2),
        ':cnt' => (int)$res['total_revs'],
        ':pid' => $productId
    ]);

    echo json_encode([
        'status' => 'success',
        'message' => 'Thank you for your olfactory impressions! Review published.',
        'new_rating' => round((float)$res['avg_rating'], 2),
        'total_reviews' => (int)$res['total_revs']
    ]);
    exit;
}
