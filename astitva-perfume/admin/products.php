<?php
/**
 * Astitva Perfumes - Admin Product & Flacon Catalog Management
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin('login.php');

$db = Database::getConnection();
$msg = '';

// Handle Adding New Product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_product') {
    $name = trim($_POST['name']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
    $catId = (int)$_POST['category_id'];
    $sub = trim($_POST['subtitle']);
    $desc = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $comparePrice = !empty($_POST['compare_price']) ? (float)$_POST['compare_price'] : null;
    $stock = (int)$_POST['stock'];
    $conc = trim($_POST['concentration'] ?? 'Extrait de Parfum');
    $fam = trim($_POST['scent_family'] ?? 'Woody Oriental');
    $gender = trim($_POST['gender'] ?? 'Unisex');
    $long = trim($_POST['longevity'] ?? '12+ Hours');
    $sil = trim($_POST['sillage'] ?? 'Heavy & Enveloping');
    $top = trim($_POST['top_notes']);
    $heart = trim($_POST['heart_notes']);
    $base = trim($_POST['base_notes']);
    $img = trim($_POST['image'] ?: 'assets/images/hero_perfume.jpg');

    $stmt = $db->prepare("
        INSERT INTO products (
            category_id, name, slug, subtitle, description, price, compare_price, stock,
            concentration, scent_family, gender, longevity, sillage, top_notes, heart_notes,
            base_notes, image, is_featured, is_bestseller
        ) VALUES (
            :cat, :name, :slug, :sub, :desc, :price, :compare, :stock,
            :conc, :fam, :gen, :long, :sil, :top, :heart,
            :base, :img, 1, 0
        )
    ");
    $stmt->execute([
        ':cat' => $catId,
        ':name' => $name,
        ':slug' => $slug,
        ':sub' => $sub,
        ':desc' => $desc,
        ':price' => $price,
        ':compare' => $comparePrice,
        ':stock' => $stock,
        ':conc' => $conc,
        ':fam' => $fam,
        ':gen' => $gender,
        ':long' => $long,
        ':sil' => $sil,
        ':top' => $top,
        ':heart' => $heart,
        ':base' => $base,
        ':img' => $img
    ]);

    $newPid = $db->lastInsertId();
    // Default sizes
    $db->exec("
        INSERT INTO product_sizes (product_id, size_label, price_modifier, stock) VALUES
        ({$newPid}, '50ml Flacon', -800, 30),
        ({$newPid}, '100ml Flacon', 0, 50),
        ({$newPid}, '10ml Discovery Atomizer', -2500, 100);
    ");

    $msg = 'New artisanal flacon formulation added to archive!';
}

// Handle Delete
if (isset($_GET['delete'])) {
    $delId = (int)$_GET['delete'];
    $delStmt = $db->prepare("DELETE FROM products WHERE id = :id");
    $delStmt->execute([':id' => $delId]);
    header('Location: products.php?msg=Product+archived');
    exit;
}

// Fetch all products
$products = $db->query("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    ORDER BY p.id DESC
")->fetchAll();

$categories = $db->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flacon Catalog Archive — Astitva Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-nav {
            background: #090a0d;
            border-bottom: 1px solid var(--border-gold);
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .admin-nav a {
            color: var(--text-secondary);
            font-size: 0.85rem;
            margin-right: 20px;
        }
        .admin-nav a:hover, .admin-nav a.active {
            color: var(--gold-primary);
        }
        table.admin-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
        }
        table.admin-table th {
            text-align: left;
            padding: 12px;
            background: #0b0c10;
            border-bottom: 1px solid var(--border-gold);
            color: var(--gold-light);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }
        table.admin-table td {
            padding: 14px 12px;
            border-bottom: 1px solid var(--border-subtle);
        }
    </style>
</head>
<body style="background:#090a0c;">

    <header class="admin-nav">
        <div style="display:flex; align-items:center; gap:20px;">
            <a href="index.php" style="font-family:var(--font-serif); font-size:1.4rem; color:var(--gold-light); font-weight:700;">
                ASTITVA ADMIN
            </a>
            <nav style="display:flex;">
                <a href="index.php">Overview</a>
                <a href="products.php" class="active">Flacon Catalog</a>
                <a href="orders.php">All Orders</a>
                <a href="customers.php">Patron Directory</a>
            </nav>
        </div>

        <div style="display:flex; align-items:center; gap:16px;">
            <a href="../shop.php" target="_blank" class="btn-outline-gold btn-sm">Preview Shop ↗</a>
        </div>
    </header>

    <div class="container" style="padding: 40px 24px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:32px;">
            <div>
                <span class="section-subtitle">✦ Olfactory Catalog ✦</span>
                <h1 style="font-family:var(--font-serif); font-size:2.2rem; color:#fff;">Artisanal Formulations (<?= count($products) ?>)</h1>
            </div>
            <button type="button" class="btn-gold btn-sm" onclick="document.getElementById('add-product-modal').style.display='block'">
                + Create New Formulation
            </button>
        </div>

        <?php if ($msg || isset($_GET['msg'])): ?>
            <div style="background:rgba(212,175,55,0.15); border:1px solid var(--border-gold); color:var(--gold-light); padding:12px; border-radius:4px; margin-bottom:20px; font-size:0.85rem;">
                <?= htmlspecialchars($msg ?: $_GET['msg']) ?>
            </div>
        <?php endif; ?>

        <!-- Products Table -->
        <div style="background:var(--bg-card); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:24px; overflow-x:auto;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Flacon Title</th>
                        <th>Category</th>
                        <th>Concentration</th>
                        <th>Valuation</th>
                        <th>Reserve Stock</th>
                        <th>Rating</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td>
                                <img src="../<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" style="width:45px; height:45px; object-fit:cover; border-radius:4px; border:1px solid var(--border-gold);">
                            </td>
                            <td>
                                <strong style="color:#fff;"><?= htmlspecialchars($p['name']) ?></strong>
                                <div style="font-size:0.75rem; color:var(--text-muted);"><?= htmlspecialchars($p['subtitle']) ?></div>
                            </td>
                            <td><?= htmlspecialchars($p['category_name']) ?></td>
                            <td><span style="font-size:0.75rem; color:var(--gold-light);"><?= htmlspecialchars($p['concentration']) ?></span></td>
                            <td style="font-weight:700; color:var(--gold-light);"><?= formatPrice((float)$p['price']) ?></td>
                            <td>
                                <span style="font-weight:600; color:<?= $p['stock'] < 10 ? '#ff6b6b' : '#fff' ?>;">
                                    <?= $p['stock'] ?> units
                                </span>
                            </td>
                            <td>★ <?= $p['rating'] ?> (<?= $p['reviews_count'] ?>)</td>
                            <td>
                                <a href="../product.php?id=<?= $p['id'] ?>" target="_blank" class="btn-outline-gold btn-sm" style="padding:4px 8px; font-size:0.7rem;">View ↗</a>
                                <a href="products.php?delete=<?= $p['id'] ?>" onclick="return confirm('Archive this formulation?')" class="btn-outline-gold btn-sm" style="padding:4px 8px; font-size:0.7rem; color:#ff6b6b; border-color:rgba(255,107,107,0.3);">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Product Modal -->
    <div id="add-product-modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.85); backdrop-filter:blur(8px); z-index:3000; overflow-y:auto; padding:40px 20px;">
        <div style="background:#121319; border:1px solid var(--border-gold); max-width:680px; margin:0 auto; padding:32px; border-radius:var(--radius-md); box-shadow:var(--shadow-luxury);">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; border-bottom:1px solid var(--border-subtle); padding-bottom:12px;">
                <h3 style="font-family:var(--font-serif); font-size:1.6rem; color:#fff;">Add Artisanal Flacon</h3>
                <button type="button" onclick="document.getElementById('add-product-modal').style.display='none'" style="background:none; border:none; color:#fff; font-size:1.5rem; cursor:pointer;">✕</button>
            </div>

            <form method="POST">
                <input type="hidden" name="action" value="add_product">
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Fragrance Name *</label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Astitva Amber Mystique">
                    </div>
                    <div class="form-group">
                        <label>Category Family</label>
                        <select name="category_id" class="form-control">
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Subtitle / Olfactory Tagline</label>
                    <input type="text" name="subtitle" class="form-control" placeholder="e.g. Extrait de Parfum — 30% Pure Oil">
                </div>

                <div class="form-group">
                    <label>Full Fragrance Story & Narrative</label>
                    <textarea name="description" rows="3" class="form-control" required placeholder="Describe the soul, atmosphere, and inspiration of this creation..."></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Base Price (100ml) (₹) *</label>
                        <input type="number" step="0.01" name="price" class="form-control" required placeholder="4999">
                    </div>
                    <div class="form-group">
                        <label>Initial Reserve Units *</label>
                        <input type="number" name="stock" class="form-control" required value="40">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Head Notes (Top)</label>
                        <input type="text" name="top_notes" class="form-control" required placeholder="e.g. Calabrian Bergamot, Cardamom">
                    </div>
                    <div class="form-group">
                        <label>Heart Notes (Middle)</label>
                        <input type="text" name="heart_notes" class="form-control" required placeholder="e.g. Damask Rose, Agarwood">
                    </div>
                </div>

                <div class="form-group">
                    <label>Base Resonance (Base Notes)</label>
                    <input type="text" name="base_notes" class="form-control" required placeholder="e.g. Grey Ambergris, Sandalwood, Bourbon Vanilla">
                </div>

                <div class="form-group">
                    <label>Flacon Image Path</label>
                    <input type="text" name="image" class="form-control" value="assets/images/perfume_noir.jpg">
                </div>

                <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:24px;">
                    <button type="button" class="btn-outline-gold btn-sm" onclick="document.getElementById('add-product-modal').style.display='none'">Cancel</button>
                    <button type="submit" class="btn-gold btn-sm">✦ Inscribe Formulation into Catalog</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
