<?php
/**
 * Astitva Perfumes - Order Success & Tax Invoice
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

$orderNumber = trim($_GET['order'] ?? '');
if (empty($orderNumber)) {
    header('Location: index.php');
    exit;
}

$db = Database::getConnection();
$stmt = $db->prepare("SELECT * FROM orders WHERE order_number = :num");
$stmt->execute([':num' => $orderNumber]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: index.php');
    exit;
}

// Fetch items
$itemStmt = $db->prepare("SELECT * FROM order_items WHERE order_id = :oid");
$itemStmt->execute([':oid' => $order['id']]);
$items = $itemStmt->fetchAll();

$pageTitle = 'Order Confirmed — #' . $order['order_number'];
require_once __DIR__ . '/includes/header.php';
?>

<div class="section-padding">
    <div class="container" style="max-width: 900px;">
        <!-- Success Banner -->
        <div style="text-align:center; margin-bottom: 40px;">
            <div style="width:70px; height:70px; border-radius:50%; background:rgba(212,175,55,0.15); border:1px solid var(--border-gold); color:var(--gold-primary); font-size:2rem; display:flex; align-items:center; justify-content:center; margin:0 auto 16px;">
                ✓
            </div>
            <span class="section-subtitle">✦ Acquisition Authenticated ✦</span>
            <h1 class="section-title" style="margin-bottom:8px;">Thank You, <?= htmlspecialchars($order['customer_name']) ?></h1>
            <p style="color:var(--text-secondary); font-size:1rem;">
                Your order <strong style="color:var(--gold-light);">#<?= htmlspecialchars($order['order_number']) ?></strong> has been received and authenticated.
            </p>
        </div>

        <!-- Order Tracking Timeline -->
        <div style="background:var(--bg-card); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:32px; margin-bottom:32px;">
            <h3 style="font-family:var(--font-serif); font-size:1.35rem; margin-bottom:24px; color:#fff;">
                Flacon Preparation & Dispatch Tracker
            </h3>

            <div style="display:grid; grid-template-columns:repeat(4, 1fr); gap:12px; position:relative; text-align:center;">
                <!-- Step 1 -->
                <div>
                    <div style="width:36px; height:36px; border-radius:50%; background:var(--gold-primary); color:#000; font-weight:700; display:flex; align-items:center; justify-content:center; margin:0 auto 8px;">✓</div>
                    <div style="font-size:0.75rem; font-weight:600; color:var(--gold-light);">Payment Verified</div>
                    <div style="font-size:0.65rem; color:var(--text-muted);"><?= date('h:i A') ?></div>
                </div>
                <!-- Step 2 -->
                <div>
                    <div style="width:36px; height:36px; border-radius:50%; background:rgba(212,175,55,0.2); border:1px solid var(--border-gold); color:var(--gold-primary); font-weight:700; display:flex; align-items:center; justify-content:center; margin:0 auto 8px; animation: pulse 2s infinite;">✦</div>
                    <div style="font-size:0.75rem; font-weight:600; color:#fff;">Batch Polishing</div>
                    <div style="font-size:0.65rem; color:var(--text-muted);">In Progress</div>
                </div>
                <!-- Step 3 -->
                <div>
                    <div style="width:36px; height:36px; border-radius:50%; background:#1c1d24; border:1px solid var(--border-subtle); color:var(--text-muted); font-weight:700; display:flex; align-items:center; justify-content:center; margin:0 auto 8px;">3</div>
                    <div style="font-size:0.75rem; color:var(--text-muted);">Wax-Sealing</div>
                    <div style="font-size:0.65rem; color:var(--text-muted);">Upcoming</div>
                </div>
                <!-- Step 4 -->
                <div>
                    <div style="width:36px; height:36px; border-radius:50%; background:#1c1d24; border:1px solid var(--border-subtle); color:var(--text-muted); font-weight:700; display:flex; align-items:center; justify-content:center; margin:0 auto 8px;">4</div>
                    <div style="font-size:0.75rem; color:var(--text-muted);">Express Courier</div>
                    <div style="font-size:0.65rem; color:var(--text-muted);">Delivery in 2-3 Days</div>
                </div>
            </div>
        </div>

        <!-- Printable Luxury Tax Invoice Card -->
        <div id="invoice-printable" style="background:#fff; color:#1a1a1a; padding:40px; border-radius:var(--radius-md); box-shadow:0 15px 35px rgba(0,0,0,0.5); margin-bottom:32px;">
            <!-- Invoice Header -->
            <div style="display:flex; justify-content:space-between; align-items:flex-start; border-bottom:2px solid #d4af37; padding-bottom:20px; margin-bottom:24px;">
                <div>
                    <h2 style="font-family:'Cormorant Garamond', Georgia, serif; font-size:2rem; letter-spacing:0.2em; text-transform:uppercase; color:#0d0d10; margin-bottom:4px;">
                        ASTITVA PERFUMES
                    </h2>
                    <div style="font-size:0.75rem; letter-spacing:0.2em; text-transform:uppercase; color:#777; margin-bottom:8px;">
                        Haute Parfumerie Flagship Salon
                    </div>
                    <div style="font-size:0.8rem; color:#555; line-height:1.4;">
                        <?= STORE_ADDRESS ?><br>
                        GSTIN: 27AAAAA0000A1Z5 • Email: <?= STORE_EMAIL ?>
                    </div>
                </div>
                <div style="text-align:right;">
                    <div style="font-size:0.8rem; font-weight:bold; color:#d4af37; text-transform:uppercase; letter-spacing:0.1em; margin-bottom:4px;">
                        OFFICIAL TAX INVOICE
                    </div>
                    <div style="font-size:1.1rem; font-weight:700; color:#111;">#<?= htmlspecialchars($order['order_number']) ?></div>
                    <div style="font-size:0.8rem; color:#666; margin-top:4px;">Date: <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></div>
                    <div style="font-size:0.8rem; color:#666;">Payment: <strong style="text-transform:uppercase;"><?= htmlspecialchars($order['payment_method']) ?></strong></div>
                    <div style="font-size:0.75rem; color:#888;">Auth ID: <?= htmlspecialchars($order['payment_id'] ?: 'PENDING') ?></div>
                </div>
            </div>

            <!-- Client & Delivery Details -->
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:24px; margin-bottom:28px; font-size:0.85rem; line-height:1.6;">
                <div>
                    <strong style="text-transform:uppercase; color:#888; font-size:0.75rem; letter-spacing:0.1em; display:block; margin-bottom:4px;">Billed & Shipped To:</strong>
                    <div style="font-weight:700; color:#111;"><?= htmlspecialchars($order['customer_name']) ?></div>
                    <div><?= htmlspecialchars($order['shipping_address']) ?></div>
                    <div><?= htmlspecialchars($order['city']) ?>, <?= htmlspecialchars($order['state']) ?> - <?= htmlspecialchars($order['pincode']) ?></div>
                    <div>Phone: <?= htmlspecialchars($order['customer_phone']) ?></div>
                    <div>Email: <?= htmlspecialchars($order['customer_email']) ?></div>
                </div>
                <div style="text-align:right;">
                    <strong style="text-transform:uppercase; color:#888; font-size:0.75rem; letter-spacing:0.1em; display:block; margin-bottom:4px;">Shipping Method:</strong>
                    <div>Express White-Glove Luxury Courier</div>
                    <div>Packaging: Wax-Sealed Flacon Case with Velvet Lining</div>
                    <?php if (!empty($order['delivery_note'])): ?>
                        <div style="margin-top:6px; color:#555;"><em>Note: <?= htmlspecialchars($order['delivery_note']) ?></em></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Itemized Table -->
            <table style="width:100%; border-collapse:collapse; margin-bottom:24px; font-size:0.85rem;">
                <thead>
                    <tr style="background:#f9f8f5; border-bottom:1px solid #ddd; text-align:left;">
                        <th style="padding:10px 12px;">Flacon Description</th>
                        <th style="padding:10px 12px;">Presentation</th>
                        <th style="padding:10px 12px; text-align:center;">Qty</th>
                        <th style="padding:10px 12px; text-align:right;">Unit Price</th>
                        <th style="padding:10px 12px; text-align:right;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr style="border-bottom:1px solid #eee;">
                            <td style="padding:12px; font-weight:600;"><?= htmlspecialchars($item['product_name']) ?></td>
                            <td style="padding:12px; color:#666;"><?= htmlspecialchars($item['size']) ?></td>
                            <td style="padding:12px; text-align:center;"><?= $item['quantity'] ?></td>
                            <td style="padding:12px; text-align:right;"><?= formatPrice((float)$item['price']) ?></td>
                            <td style="padding:12px; text-align:right; font-weight:600;"><?= formatPrice((float)$item['total']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Invoice Totals -->
            <div style="margin-left:auto; max-width:320px; font-size:0.85rem;">
                <div style="display:flex; justify-content:space-between; padding:4px 0;">
                    <span>Subtotal:</span>
                    <span><?= formatPrice((float)$order['subtotal']) ?></span>
                </div>
                <?php if ($order['discount'] > 0): ?>
                    <div style="display:flex; justify-content:space-between; padding:4px 0; color:#b8860b;">
                        <span>Privilege Discount:</span>
                        <span>- <?= formatPrice((float)$order['discount']) ?></span>
                    </div>
                <?php endif; ?>
                <div style="display:flex; justify-content:space-between; padding:4px 0;">
                    <span>Express Shipping:</span>
                    <span><?= $order['shipping_fee'] == 0 ? 'Complimentary' : formatPrice((float)$order['shipping_fee']) ?></span>
                </div>
                <div style="display:flex; justify-content:space-between; padding:4px 0;">
                    <span>GST (18% Luxury Fragrance Tax):</span>
                    <span><?= formatPrice((float)$order['tax']) ?></span>
                </div>
                <div style="display:flex; justify-content:space-between; padding:10px 0; border-top:2px solid #111; margin-top:8px; font-size:1.15rem; font-weight:bold; color:#111;">
                    <span>Total Amount Paid:</span>
                    <span style="color:#aa820a;"><?= formatPrice((float)$order['total']) ?></span>
                </div>
            </div>

            <div style="text-align:center; margin-top:30px; padding-top:16px; border-top:1px dashed #ccc; font-size:0.75rem; color:#888;">
                This is a computer-generated tax invoice and authenticity certificate for Astitva Perfumes.
            </div>
        </div>

        <!-- Action Buttons -->
        <div style="display:flex; justify-content:center; gap:16px; flex-wrap:wrap;">
            <button type="button" class="btn-gold" onclick="window.print()">
                🖨 Print Official Invoice
            </button>
            <a href="shop.php" class="btn-outline-gold">
                Continue Shopping
            </a>
            <a href="account.php" class="btn-outline-gold">
                View in Account Dashboard
            </a>
        </div>
    </div>
</div>

<style>
@media print {
    body * { visibility: hidden; }
    #invoice-printable, #invoice-printable * { visibility: visible; }
    #invoice-printable {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        box-shadow: none !important;
        margin: 0 !important;
        padding: 20px !important;
    }
}
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.08); }
    100% { transform: scale(1); }
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
