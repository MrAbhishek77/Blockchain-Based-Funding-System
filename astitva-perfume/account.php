<?php
/**
 * Astitva Perfumes - Customer Account & Order History Portal
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin('login.php');

$db = Database::getConnection();
$user = currentUser();

// Fetch fresh user profile
$stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([':id' => $user['id']]);
$profile = $stmt->fetch();

// Fetch orders
$orderStmt = $db->prepare("SELECT * FROM orders WHERE user_id = :uid ORDER BY id DESC");
$orderStmt->execute([':uid' => $user['id']]);
$orders = $orderStmt->fetchAll();

$pageTitle = 'My Privilege Account & Orders';
require_once __DIR__ . '/includes/header.php';
?>

<div class="section-padding">
    <div class="container">
        <!-- Dashboard Header -->
        <div style="display:flex; justify-content:space-between; align-items:flex-end; border-bottom:1px solid var(--border-subtle); padding-bottom:24px; margin-bottom:40px; flex-wrap:wrap; gap:16px;">
            <div>
                <span class="section-subtitle">✦ Privilege Patron ✦</span>
                <h1 class="section-title" style="margin-bottom:4px;"><?= htmlspecialchars($profile['name']) ?></h1>
                <p style="color:var(--text-muted); font-size:0.85rem;"><?= htmlspecialchars($profile['email']) ?> • Member Since <?= date('F Y', strtotime($profile['created_at'])) ?></p>
            </div>
            <div style="display:flex; gap:12px;">
                <?php if (isAdmin()): ?>
                    <a href="admin/index.php" class="btn-outline-gold btn-sm">Admin Control Center</a>
                <?php endif; ?>
                <button type="button" class="btn-outline-gold btn-sm" onclick="handleLogout()" style="color:#ff6b6b; border-color:rgba(255,107,107,0.3);">
                    Sign Out
                </button>
            </div>
        </div>

        <div style="display:grid; grid-template-columns: 1fr 2fr; gap:40px;">
            <!-- Left: Profile & Address Manager -->
            <div>
                <div style="background:var(--bg-card); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:28px; margin-bottom:24px;">
                    <h3 style="font-family:var(--font-serif); font-size:1.35rem; margin-bottom:18px;">Delivery Credentials</h3>
                    
                    <form id="profile-update-form" onsubmit="handleProfileUpdate(event)">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" id="prof_name" class="form-control" value="<?= htmlspecialchars($profile['name'] ?? '') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Phone / WhatsApp</label>
                            <input type="tel" id="prof_phone" class="form-control" value="<?= htmlspecialchars($profile['phone'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Primary Residence Address</label>
                            <input type="text" id="prof_address" class="form-control" value="<?= htmlspecialchars($profile['address'] ?? '') ?>" placeholder="Villa / Flat / Street">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>City</label>
                                <input type="text" id="prof_city" class="form-control" value="<?= htmlspecialchars($profile['city'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label>PIN Code</label>
                                <input type="text" id="prof_pincode" class="form-control" value="<?= htmlspecialchars($profile['pincode'] ?? '') ?>">
                            </div>
                        </div>
                        <button type="submit" class="btn-gold btn-sm" style="width:100%;">Save Address Updates</button>
                    </form>
                </div>
            </div>

            <!-- Right: Order History List -->
            <div>
                <div style="background:var(--bg-card); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:32px;">
                    <h3 style="font-family:var(--font-serif); font-size:1.5rem; margin-bottom:24px;">Flacon Acquisitions & Dispatches</h3>

                    <?php if (empty($orders)): ?>
                        <div style="text-align:center; padding:48px 20px; color:var(--text-muted);">
                            <div style="font-size:2.5rem; color:var(--gold-primary); margin-bottom:12px;">🪞</div>
                            <h4 style="font-family:var(--font-serif); font-size:1.3rem; color:#fff; margin-bottom:8px;">No Order History Recorded</h4>
                            <p style="font-size:0.85rem; margin-bottom:20px;">You have not acquired any artisanal flacons under this membership yet.</p>
                            <a href="shop.php" class="btn-gold btn-sm">Explore Fragrances</a>
                        </div>
                    <?php else: ?>
                        <div style="display:flex; flex-direction:column; gap:20px;">
                            <?php foreach ($orders as $ord): 
                                $itemQuery = $db->prepare("SELECT * FROM order_items WHERE order_id = :oid");
                                $itemQuery->execute([':oid' => $ord['id']]);
                                $orderItems = $itemQuery->fetchAll();
                            ?>
                                <div style="border:1px solid var(--border-subtle); border-radius:var(--radius-sm); padding:20px; background:#0e0f14;">
                                    <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--border-subtle); padding-bottom:14px; margin-bottom:16px; flex-wrap:wrap; gap:8px;">
                                        <div>
                                            <span style="font-family:var(--font-serif); font-size:1.2rem; font-weight:700; color:#fff;">
                                                #<?= htmlspecialchars($ord['order_number']) ?>
                                            </span>
                                            <div style="font-size:0.75rem; color:var(--text-muted);">
                                                Ordered on <?= date('d M Y, h:i A', strtotime($ord['created_at'])) ?>
                                            </div>
                                        </div>
                                        <div style="display:flex; align-items:center; gap:10px;">
                                            <span style="font-size:0.72rem; letter-spacing:0.1em; text-transform:uppercase; padding:4px 10px; border-radius:99px; background:rgba(212,175,55,0.15); color:var(--gold-light); border:1px solid var(--border-gold);">
                                                <?= strtoupper($ord['order_status']) ?>
                                            </span>
                                            <a href="order-success.php?order=<?= urlencode($ord['order_number']) ?>" class="btn-outline-gold btn-sm" style="padding:4px 10px; font-size:0.72rem;">
                                                View Invoice
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Items in this order -->
                                    <div style="display:flex; flex-direction:column; gap:10px; margin-bottom:14px;">
                                        <?php foreach ($orderItems as $it): ?>
                                            <div style="display:flex; justify-content:space-between; font-size:0.85rem;">
                                                <span>
                                                    <strong style="color:#fff;"><?= htmlspecialchars($it['product_name']) ?></strong> 
                                                    <span style="color:var(--text-muted);">(<?= htmlspecialchars($it['size']) ?> × <?= $it['quantity'] ?>)</span>
                                                </span>
                                                <span style="color:var(--gold-light); font-weight:600;"><?= formatPrice((float)$it['total']) ?></span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>

                                    <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid var(--border-subtle); padding-top:12px; font-size:0.85rem;">
                                        <span style="color:var(--text-muted);">
                                            Payment: <strong><?= strtoupper($ord['payment_method']) ?></strong> (<?= htmlspecialchars($ord['payment_status']) ?>)
                                        </span>
                                        <span style="font-weight:700; color:var(--gold-light); font-size:1.05rem;">
                                            Total: <?= formatPrice((float)$ord['total']) ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
async function handleProfileUpdate(e) {
    e.preventDefault();
    const payload = {
        action: 'update_profile',
        name: document.getElementById('prof_name').value.trim(),
        phone: document.getElementById('prof_phone').value.trim(),
        address: document.getElementById('prof_address').value.trim(),
        city: document.getElementById('prof_city').value.trim(),
        pincode: document.getElementById('prof_pincode').value.trim()
    };

    try {
        const res = await fetch('api/auth.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.status === 'success') {
            showToast(data.message);
        } else {
            showToast(data.message, 'error');
        }
    } catch(err) {
        showToast('Error updating profile credentials', 'error');
    }
}

async function handleLogout() {
    try {
        await fetch('api/auth.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({action: 'logout'})
        });
        window.location.href = 'index.php';
    } catch(e) {
        window.location.href = 'index.php';
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
