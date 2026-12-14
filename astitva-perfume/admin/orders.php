<?php
/**
 * Astitva Perfumes - Admin All Orders Management
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin('login.php');

$db = Database::getConnection();

// Handle Status Change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_order_status') {
    $orderId = (int)$_POST['order_id'];
    $newStatus = trim($_POST['order_status']);
    $stmt = $db->prepare("UPDATE orders SET order_status = :status WHERE id = :id");
    $stmt->execute([':status' => $newStatus, ':id' => $orderId]);
    header('Location: orders.php?msg=Status+updated');
    exit;
}

$statusFilter = $_GET['status'] ?? '';
$where = '1=1';
$params = [];
if (!empty($statusFilter)) {
    $where = 'order_status = :st';
    $params[':st'] = $statusFilter;
}

$stmt = $db->prepare("SELECT * FROM orders WHERE {$where} ORDER BY id DESC");
$stmt->execute($params);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Patron Orders — Astitva Admin</title>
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
                <a href="products.php">Flacon Catalog</a>
                <a href="orders.php" class="active">All Orders</a>
                <a href="customers.php">Patron Directory</a>
            </nav>
        </div>

        <div style="display:flex; align-items:center; gap:16px;">
            <a href="../shop.php" target="_blank" class="btn-outline-gold btn-sm">Preview Boutique ↗</a>
        </div>
    </header>

    <div class="container" style="padding: 40px 24px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:28px; flex-wrap:wrap; gap:16px;">
            <div>
                <span class="section-subtitle">✦ Order Registry ✦</span>
                <h1 style="font-family:var(--font-serif); font-size:2.2rem; color:#fff;">All Client Acquisitions (<?= count($orders) ?>)</h1>
            </div>

            <!-- Filter Pills -->
            <div style="display:flex; gap:8px;">
                <a href="orders.php" class="btn-outline-gold btn-sm <?= empty($statusFilter) ? 'active' : '' ?>">All</a>
                <a href="orders.php?status=placed" class="btn-outline-gold btn-sm <?= $statusFilter === 'placed' ? 'active' : '' ?>">Placed</a>
                <a href="orders.php?status=confirmed" class="btn-outline-gold btn-sm <?= $statusFilter === 'confirmed' ? 'active' : '' ?>">Confirmed</a>
                <a href="orders.php?status=blending" class="btn-outline-gold btn-sm <?= $statusFilter === 'blending' ? 'active' : '' ?>">Blending</a>
                <a href="orders.php?status=dispatched" class="btn-outline-gold btn-sm <?= $statusFilter === 'dispatched' ? 'active' : '' ?>">Dispatched</a>
                <a href="orders.php?status=delivered" class="btn-outline-gold btn-sm <?= $statusFilter === 'delivered' ? 'active' : '' ?>">Delivered</a>
            </div>
        </div>

        <div style="background:var(--bg-card); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:24px; overflow-x:auto;">
            <?php if (empty($orders)): ?>
                <div style="text-align:center; padding:40px; color:var(--text-muted);">No orders found matching this filter.</div>
            <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order No</th>
                            <th>Patron & Contact</th>
                            <th>Shipping Residence</th>
                            <th>Valuation</th>
                            <th>Payment Auth</th>
                            <th>Dispatch Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $ord): ?>
                            <tr>
                                <td>
                                    <strong style="color:var(--gold-light);">#<?= htmlspecialchars($ord['order_number']) ?></strong>
                                    <div style="font-size:0.7rem; color:var(--text-muted);"><?= date('d M Y, h:i A', strtotime($ord['created_at'])) ?></div>
                                </td>
                                <td>
                                    <div style="font-weight:600; color:#fff;"><?= htmlspecialchars($ord['customer_name']) ?></div>
                                    <div style="font-size:0.75rem; color:var(--text-secondary);"><?= htmlspecialchars($ord['customer_email']) ?></div>
                                    <div style="font-size:0.75rem; color:var(--text-muted);"><?= htmlspecialchars($ord['customer_phone']) ?></div>
                                </td>
                                <td style="max-width:240px; font-size:0.78rem; color:var(--text-secondary);">
                                    <?= htmlspecialchars($ord['shipping_address']) ?>, <?= htmlspecialchars($ord['city']) ?> - <?= htmlspecialchars($ord['pincode']) ?>
                                    <?php if (!empty($ord['delivery_note'])): ?>
                                        <div style="color:var(--gold-light); margin-top:4px;"><em>"<?= htmlspecialchars($ord['delivery_note']) ?>"</em></div>
                                    <?php endif; ?>
                                </td>
                                <td style="font-weight:700; color:var(--gold-light);"><?= formatPrice((float)$ord['total']) ?></td>
                                <td>
                                    <div style="font-size:0.75rem; text-transform:uppercase; font-weight:600; color:#fff;"><?= htmlspecialchars($ord['payment_method']) ?></div>
                                    <small style="color:var(--text-muted); font-size:0.7rem;"><?= htmlspecialchars($ord['payment_id'] ?: 'Pending') ?></small>
                                </td>
                                <td>
                                    <form method="POST" style="display:flex; gap:6px;">
                                        <input type="hidden" name="action" value="update_order_status">
                                        <input type="hidden" name="order_id" value="<?= $ord['id'] ?>">
                                        <select name="order_status" class="form-control" style="padding:4px 6px; font-size:0.75rem; width:auto;">
                                            <option value="placed" <?= $ord['order_status'] === 'placed' ? 'selected' : '' ?>>Placed</option>
                                            <option value="confirmed" <?= $ord['order_status'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                            <option value="blending" <?= $ord['order_status'] === 'blending' ? 'selected' : '' ?>>Blending</option>
                                            <option value="dispatched" <?= $ord['order_status'] === 'dispatched' ? 'selected' : '' ?>>Dispatched</option>
                                            <option value="delivered" <?= $ord['order_status'] === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                            <option value="cancelled" <?= $ord['order_status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                        </select>
                                        <button type="submit" class="btn-gold btn-sm" style="padding:4px 8px; font-size:0.7rem;">Save</button>
                                    </form>
                                </td>
                                <td>
                                    <a href="../order-success.php?order=<?= urlencode($ord['order_number']) ?>" target="_blank" class="btn-outline-gold btn-sm" style="padding:4px 8px; font-size:0.7rem;">
                                        Tax Invoice ↗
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
