<?php
/**
 * Astitva Perfumes - Admin Dashboard
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin('login.php');

$db = Database::getConnection();

// Handle Order Status Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_order_status') {
    $orderId = (int)$_POST['order_id'];
    $newStatus = trim($_POST['order_status']);
    $stmt = $db->prepare("UPDATE orders SET order_status = :status WHERE id = :id");
    $stmt->execute([':status' => $newStatus, ':id' => $orderId]);
    header('Location: index.php?msg=Order+status+updated');
    exit;
}

// Compute Metrics
$revenueRes = $db->query("SELECT SUM(total) as revenue FROM orders WHERE payment_status IN ('paid', 'cod_verified')")->fetch();
$totalRevenue = (float)($revenueRes['revenue'] ?? 0);

$orderCountRes = $db->query("SELECT COUNT(id) as cnt FROM orders")->fetch();
$totalOrders = (int)$orderCountRes['cnt'];

$prodCountRes = $db->query("SELECT COUNT(id) as cnt FROM products")->fetch();
$totalProducts = (int)$prodCountRes['cnt'];

$custCountRes = $db->query("SELECT COUNT(id) as cnt FROM users WHERE role = 'customer'")->fetch();
$totalCustomers = (int)$custCountRes['cnt'];

// Recent Orders
$orders = $db->query("SELECT * FROM orders ORDER BY id DESC LIMIT 10")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Astitva Perfumes</title>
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
        .metric-tile {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-md);
            padding: 24px;
        }
        .metric-tile:hover {
            border-color: var(--border-gold);
        }
        .metric-tile .num {
            font-size: 2rem;
            font-weight: 700;
            color: var(--gold-light);
            margin: 6px 0;
            font-family: var(--font-serif);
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

    <!-- Top Admin Bar -->
    <header class="admin-nav">
        <div style="display:flex; align-items:center; gap:20px;">
            <a href="index.php" style="font-family:var(--font-serif); font-size:1.4rem; color:var(--gold-light); font-weight:700;">
                ASTITVA ADMIN
            </a>
            <nav style="display:flex;">
                <a href="index.php" class="active">Overview</a>
                <a href="products.php">Flacon Catalog</a>
                <a href="orders.php">All Orders</a>
                <a href="customers.php">Patron Directory</a>
            </nav>
        </div>

        <div style="display:flex; align-items:center; gap:16px;">
            <a href="../index.php" target="_blank" class="btn-outline-gold btn-sm">Preview Boutique ↗</a>
            <a href="../account.php" style="font-size:0.8rem; color:#ff6b6b;">Exit Admin</a>
        </div>
    </header>

    <div class="container" style="padding: 40px 24px;">
        <!-- Header -->
        <div style="margin-bottom: 32px;">
            <span class="section-subtitle">✦ Salon Control Room ✦</span>
            <h1 style="font-family:var(--font-serif); font-size:2.2rem; color:#fff;">Executive Fragrance Metrics</h1>
        </div>

        <!-- Metric Tiles -->
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:20px; margin-bottom:40px;">
            <div class="metric-tile">
                <div style="font-size:0.75rem; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.1em;">Settled Revenue</div>
                <div class="num"><?= formatPrice($totalRevenue) ?></div>
                <div style="font-size:0.75rem; color:var(--gold-light);">Razorpay, Stripe & Confirmed COD</div>
            </div>

            <div class="metric-tile">
                <div style="font-size:0.75rem; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.1em;">Acquisitions Placed</div>
                <div class="num"><?= $totalOrders ?></div>
                <div style="font-size:0.75rem; color:var(--text-secondary);">Across All Gateway Channels</div>
            </div>

            <div class="metric-tile">
                <div style="font-size:0.75rem; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.1em;">Flacon Formulations</div>
                <div class="num"><?= $totalProducts ?></div>
                <div style="font-size:0.75rem; color:var(--text-secondary);">Active In Store Catalog</div>
            </div>

            <div class="metric-tile">
                <div style="font-size:0.75rem; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.1em;">Privilege Patrons</div>
                <div class="num"><?= $totalCustomers ?></div>
                <div style="font-size:0.75rem; color:var(--text-secondary);">Registered Profiles</div>
            </div>
        </div>

        <!-- Recent Orders Table -->
        <div style="background:var(--bg-card); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:24px; overflow-x:auto;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                <h3 style="font-family:var(--font-serif); font-size:1.4rem;">Recent Client Orders</h3>
                <a href="orders.php" class="btn-outline-gold btn-sm">Inspect All Orders</a>
            </div>

            <?php if (empty($orders)): ?>
                <div style="text-align:center; padding:30px; color:var(--text-muted);">No orders recorded yet. Make a test order on the storefront!</div>
            <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order No</th>
                            <th>Patron</th>
                            <th>Date</th>
                            <th>Valuation</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Update Status</th>
                            <th>Invoice</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $ord): ?>
                            <tr>
                                <td><strong style="color:var(--gold-light);">#<?= htmlspecialchars($ord['order_number']) ?></strong></td>
                                <td>
                                    <div><?= htmlspecialchars($ord['customer_name']) ?></div>
                                    <small style="color:var(--text-muted);"><?= htmlspecialchars($ord['customer_phone']) ?></small>
                                </td>
                                <td><?= date('d M Y, h:i A', strtotime($ord['created_at'])) ?></td>
                                <td style="font-weight:700; color:#fff;"><?= formatPrice((float)$ord['total']) ?></td>
                                <td>
                                    <span style="font-size:0.75rem; text-transform:uppercase; padding:3px 8px; border-radius:3px; background:#181920; border:1px solid var(--border-subtle);">
                                        <?= htmlspecialchars($ord['payment_method']) ?> (<?= htmlspecialchars($ord['payment_status']) ?>)
                                    </span>
                                </td>
                                <td>
                                    <span style="font-size:0.75rem; text-transform:uppercase; padding:3px 8px; border-radius:3px; background:rgba(212,175,55,0.15); color:var(--gold-light); border:1px solid var(--border-gold);">
                                        <?= htmlspecialchars($ord['order_status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" style="display:flex; gap:6px;">
                                        <input type="hidden" name="action" value="update_order_status">
                                        <input type="hidden" name="order_id" value="<?= $ord['id'] ?>">
                                        <select name="order_status" class="form-control" style="padding:4px 8px; font-size:0.75rem; width:auto;">
                                            <option value="placed" <?= $ord['order_status'] === 'placed' ? 'selected' : '' ?>>Placed</option>
                                            <option value="confirmed" <?= $ord['order_status'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                            <option value="blending" <?= $ord['order_status'] === 'blending' ? 'selected' : '' ?>>Blending & Bottling</option>
                                            <option value="dispatched" <?= $ord['order_status'] === 'dispatched' ? 'selected' : '' ?>>Dispatched</option>
                                            <option value="delivered" <?= $ord['order_status'] === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                            <option value="cancelled" <?= $ord['order_status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                        </select>
                                        <button type="submit" class="btn-gold btn-sm" style="padding:4px 8px; font-size:0.7rem;">Update</button>
                                    </form>
                                </td>
                                <td>
                                    <a href="../order-success.php?order=<?= urlencode($ord['order_number']) ?>" target="_blank" class="btn-outline-gold btn-sm" style="padding:4px 8px; font-size:0.7rem;">
                                        Invoice ↗
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
