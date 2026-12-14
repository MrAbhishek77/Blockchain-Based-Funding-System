<?php
/**
 * Astitva Perfumes - Admin Patron Directory
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin('login.php');

$db = Database::getConnection();

$customers = $db->query("
    SELECT u.*, 
           COUNT(o.id) as order_count, 
           COALESCE(SUM(o.total), 0) as total_spent 
    FROM users u 
    LEFT JOIN orders o ON u.id = o.user_id 
    WHERE u.role = 'customer' 
    GROUP BY u.id 
    ORDER BY total_spent DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patron Directory — Astitva Admin</title>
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
                <a href="orders.php">All Orders</a>
                <a href="customers.php" class="active">Patron Directory</a>
            </nav>
        </div>

        <div style="display:flex; align-items:center; gap:16px;">
            <a href="../shop.php" target="_blank" class="btn-outline-gold btn-sm">Preview Boutique ↗</a>
        </div>
    </header>

    <div class="container" style="padding: 40px 24px;">
        <div style="margin-bottom:32px;">
            <span class="section-subtitle">✦ Client Relations ✦</span>
            <h1 style="font-family:var(--font-serif); font-size:2.2rem; color:#fff;">Privilege Patron Registry (<?= count($customers) ?>)</h1>
        </div>

        <div style="background:var(--bg-card); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:24px; overflow-x:auto;">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Patron Name</th>
                        <th>Email Address</th>
                        <th>Phone</th>
                        <th>Residence Location</th>
                        <th>Orders Placed</th>
                        <th>Lifetime Valuation</th>
                        <th>Member Since</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($customers as $c): ?>
                        <tr>
                            <td>
                                <strong style="color:#fff;"><?= htmlspecialchars($c['name']) ?></strong>
                            </td>
                            <td><?= htmlspecialchars($c['email']) ?></td>
                            <td><?= htmlspecialchars($c['phone'] ?: '—') ?></td>
                            <td><?= htmlspecialchars($c['city'] ?: '—') ?>, <?= htmlspecialchars($c['state'] ?: '') ?></td>
                            <td>
                                <span style="padding:2px 8px; border-radius:4px; background:#181922; font-weight:600; color:var(--gold-light);">
                                    <?= $c['order_count'] ?> flacons
                                </span>
                            </td>
                            <td style="font-weight:700; color:var(--gold-light);"><?= formatPrice((float)$c['total_spent']) ?></td>
                            <td style="font-size:0.75rem; color:var(--text-muted);"><?= date('d M Y', strtotime($c['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
