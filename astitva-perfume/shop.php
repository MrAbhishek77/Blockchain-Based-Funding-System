<?php
/**
 * Astitva Perfumes - Full Collection Catalog
 */
$pageTitle = 'The Olfactory Collection';
require_once __DIR__ . '/includes/header.php';

$db = Database::getConnection();

// Fetch Categories
$categories = $db->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();

$currentCat = $_GET['category'] ?? '';
$search = trim($_GET['search'] ?? '');
$sort = $_GET['sort'] ?? 'popular';
$gender = $_GET['gender'] ?? '';

// Build Query
$where = ['1=1'];
$params = [];

if (!empty($currentCat)) {
    $where[] = "c.slug = :cat";
    $params[':cat'] = $currentCat;
}

if (!empty($search)) {
    $where[] = "(p.name LIKE :search OR p.description LIKE :search OR p.top_notes LIKE :search OR p.heart_notes LIKE :search)";
    $params[':search'] = "%{$search}%";
}

if (!empty($gender)) {
    $where[] = "(p.gender = :gender OR p.gender = 'Unisex')";
    $params[':gender'] = $gender;
}

$orderBy = "p.is_bestseller DESC, p.rating DESC";
if ($sort === 'price_asc') $orderBy = "p.price ASC";
if ($sort === 'price_desc') $orderBy = "p.price DESC";
if ($sort === 'rating') $orderBy = "p.rating DESC";
if ($sort === 'newest') $orderBy = "p.id DESC";

$stmt = $db->prepare("
    SELECT p.*, c.name as category_name, c.slug as category_slug 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    WHERE " . implode(' AND ', $where) . " 
    ORDER BY {$orderBy}
");
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<!-- Shop Header Banner -->
<div style="background: radial-gradient(circle at 50% 50%, rgba(212, 175, 55, 0.1) 0%, #090a0c 100%); padding: 60px 0 40px; border-bottom: 1px solid var(--border-subtle); text-align: center;">
    <div class="container">
        <span class="section-subtitle">✦ Haute Parfumerie Flacons ✦</span>
        <h1 class="section-title">The Complete Archive</h1>
        <p class="section-desc" style="max-width: 600px; margin: 0 auto;">
            Explore our artisanal formulations, concentrated up to 35% in pure essential perfume oils.
        </p>
    </div>
</div>

<div class="section-padding">
    <div class="container">
        <!-- Filter and Search Controls -->
        <form method="GET" action="shop.php" style="margin-bottom: 40px;">
            <div style="display:flex; flex-wrap:wrap; gap:16px; align-items:center; justify-content:space-between; background:var(--bg-card); padding:20px; border-radius:var(--radius-md); border:1px solid var(--border-subtle);">
                <!-- Search Input -->
                <div style="flex: 1; min-width: 240px;">
                    <input type="text" name="search" class="form-control" placeholder="Search by note (e.g. Saffron, Oud, Rose, Amber)..." value="<?= htmlspecialchars($search) ?>">
                </div>

                <!-- Category Dropdown -->
                <div style="min-width: 180px;">
                    <select name="category" class="form-control" onchange="this.form.submit()">
                        <option value="">All Fragrance Families</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat['slug']) ?>" <?= $currentCat === $cat['slug'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Sort Dropdown -->
                <div style="min-width: 170px;">
                    <select name="sort" class="form-control" onchange="this.form.submit()">
                        <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>>Sort: Bestsellers</option>
                        <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                        <option value="rating" <?= $sort === 'rating' ? 'selected' : '' ?>>Highest Rated</option>
                    </select>
                </div>

                <button type="submit" class="btn-gold btn-sm">Filter</button>
            </div>
        </form>

        <!-- Product Grid -->
        <?php if (empty($products)): ?>
            <div style="text-align:center; padding:80px 20px;">
                <div style="font-size:3rem; margin-bottom:16px; color:var(--gold-primary);">✦</div>
                <h3 style="font-family:var(--font-serif); font-size:1.8rem; margin-bottom:12px;">No Fragrances Found</h3>
                <p style="color:var(--text-secondary); margin-bottom:24px;">No flacons matched your specific note criteria.</p>
                <a href="shop.php" class="btn-outline-gold">View Entire Archive</a>
            </div>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <div class="product-thumb-wrap">
                            <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-thumb">
                            <?php if ($product['is_bestseller']): ?>
                                <span class="card-badge bestseller">Bestseller</span>
                            <?php else: ?>
                                <span class="card-badge"><?= htmlspecialchars($product['concentration']) ?></span>
                            <?php endif; ?>

                            <div class="card-quick-actions">
                                <button type="button" class="btn-gold btn-sm" style="flex:1;" onclick="addToBag(<?= $product['id'] ?>, '100ml Flacon', 1)">
                                    + Add to Bag
                                </button>
                                <a href="product.php?id=<?= $product['id'] ?>" class="btn-outline-gold btn-sm" style="background:#000;">
                                    View
                                </a>
                            </div>
                        </div>

                        <div class="product-card-body">
                            <span class="product-category-tag"><?= htmlspecialchars($product['category_name']) ?></span>
                            <h3 class="product-card-title">
                                <a href="product.php?id=<?= $product['id'] ?>"><?= htmlspecialchars($product['name']) ?></a>
                            </h3>
                            <p class="product-notes-preview">
                                <strong>Notes:</strong> <?= htmlspecialchars($product['top_notes']) ?>
                            </p>

                            <div class="product-rating">
                                <span>★ ★ ★ ★ ★</span>
                                <span class="count">(<?= $product['rating'] ?> / 5)</span>
                            </div>

                            <div class="product-card-footer">
                                <div class="product-price-box">
                                    <span class="product-current-price"><?= formatPrice((float)$product['price']) ?></span>
                                    <?php if ($product['compare_price']): ?>
                                        <span class="product-old-price"><?= formatPrice((float)$product['compare_price']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <span style="font-size:0.75rem; color:var(--text-muted);"><?= htmlspecialchars($product['gender']) ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
