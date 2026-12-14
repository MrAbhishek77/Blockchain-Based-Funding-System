<?php
/**
 * Astitva Perfumes - Products API
 * Method: GET
 * Parameters:
 *   category (slug or id)
 *   search (keyword)
 *   scent_family (string)
 *   gender (Unisex, Pour Homme, Pour Femme)
 *   min_price, max_price
 *   sort (newest, price_asc, price_desc, rating, popular)
 *   featured (1 or 0)
 */

header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

try {
    $db = Database::getConnection();

    $category = $_GET['category'] ?? '';
    $search = trim($_GET['search'] ?? '');
    $scentFamily = trim($_GET['scent_family'] ?? '');
    $gender = trim($_GET['gender'] ?? '');
    $minPrice = isset($_GET['min_price']) && is_numeric($_GET['min_price']) ? (float)$_GET['min_price'] : 0;
    $maxPrice = isset($_GET['max_price']) && is_numeric($_GET['max_price']) ? (float)$_GET['max_price'] : 0;
    $sort = $_GET['sort'] ?? 'popular';
    $featuredOnly = isset($_GET['featured']) && $_GET['featured'] == '1';

    $where = ['1=1'];
    $params = [];

    if (!empty($category)) {
        if (is_numeric($category)) {
            $where[] = "p.category_id = :cat_id";
            $params[':cat_id'] = (int)$category;
        } else {
            $where[] = "c.slug = :cat_slug";
            $params[':cat_slug'] = $category;
        }
    }

    if (!empty($search)) {
        $where[] = "(p.name LIKE :search OR p.description LIKE :search OR p.top_notes LIKE :search OR p.heart_notes LIKE :search OR p.base_notes LIKE :search)";
        $params[':search'] = '%' . $search . '%';
    }

    if (!empty($scentFamily)) {
        $where[] = "p.scent_family LIKE :scent_family";
        $params[':scent_family'] = '%' . $scentFamily . '%';
    }

    if (!empty($gender)) {
        $where[] = "(p.gender = :gender OR p.gender = 'Unisex')";
        $params[':gender'] = $gender;
    }

    if ($minPrice > 0) {
        $where[] = "p.price >= :min_price";
        $params[':min_price'] = $minPrice;
    }

    if ($maxPrice > 0) {
        $where[] = "p.price <= :max_price";
        $params[':max_price'] = $maxPrice;
    }

    if ($featuredOnly) {
        $where[] = "p.is_featured = 1";
    }

    $orderBy = "p.is_bestseller DESC, p.rating DESC";
    if ($sort === 'price_asc') {
        $orderBy = "p.price ASC";
    } elseif ($sort === 'price_desc') {
        $orderBy = "p.price DESC";
    } elseif ($sort === 'rating') {
        $orderBy = "p.rating DESC";
    } elseif ($sort === 'newest') {
        $orderBy = "p.id DESC";
    }

    $sql = "
        SELECT 
            p.*, 
            c.name as category_name, 
            c.slug as category_slug 
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE " . implode(' AND ', $where) . "
        ORDER BY {$orderBy}
    ";

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();

    // Attach available sizes
    $sizeStmt = $db->prepare("SELECT * FROM product_sizes WHERE product_id = :pid");
    foreach ($products as &$product) {
        $sizeStmt->execute([':pid' => $product['id']]);
        $product['sizes'] = $sizeStmt->fetchAll();
        $product['formatted_price'] = formatPrice((float)$product['price']);
        if ($product['compare_price']) {
            $product['formatted_compare_price'] = formatPrice((float)$product['compare_price']);
            $product['discount_percent'] = round((($product['compare_price'] - $product['price']) / $product['compare_price']) * 100);
        }
    }

    echo json_encode([
        'status' => 'success',
        'count' => count($products),
        'data' => $products
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Failed to fetch products: ' . $e->getMessage()
    ]);
}
