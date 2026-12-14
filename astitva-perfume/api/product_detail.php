<?php
/**
 * Astitva Perfumes - Single Product Detail API
 * Method: GET
 * Parameters: id OR slug
 */

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

try {
    $db = Database::getConnection();

    $id = $_GET['id'] ?? null;
    $slug = $_GET['slug'] ?? null;

    if (!$id && !$slug) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Product ID or slug is required']);
        exit;
    }

    if ($id) {
        $stmt = $db->prepare("
            SELECT p.*, c.name as category_name, c.slug as category_slug 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.id = :id
        ");
        $stmt->execute([':id' => (int)$id]);
    } else {
        $stmt = $db->prepare("
            SELECT p.*, c.name as category_name, c.slug as category_slug 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.slug = :slug
        ");
        $stmt->execute([':slug' => $slug]);
    }

    $product = $stmt->fetch();

    if (!$product) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Product not found']);
        exit;
    }

    // Sizes
    $sizeStmt = $db->prepare("SELECT * FROM product_sizes WHERE product_id = :pid ORDER BY price_modifier ASC");
    $sizeStmt->execute([':pid' => $product['id']]);
    $product['sizes'] = $sizeStmt->fetchAll();

    // Parse olfactory notes into clean lists
    $product['top_notes_list'] = array_map('trim', explode(',', $product['top_notes'] ?? ''));
    $product['heart_notes_list'] = array_map('trim', explode(',', $product['heart_notes'] ?? ''));
    $product['base_notes_list'] = array_map('trim', explode(',', $product['base_notes'] ?? ''));

    // Reviews
    $revStmt = $db->prepare("SELECT * FROM reviews WHERE product_id = :pid ORDER BY id DESC");
    $revStmt->execute([':pid' => $product['id']]);
    $product['reviews'] = $revStmt->fetchAll();

    $product['formatted_price'] = formatPrice((float)$product['price']);
    if ($product['compare_price']) {
        $product['formatted_compare_price'] = formatPrice((float)$product['compare_price']);
    }

    echo json_encode([
        'status' => 'success',
        'data' => $product
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
