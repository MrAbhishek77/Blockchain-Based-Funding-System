<?php
/**
 * Astitva Perfumes - Dedicated Shopping Bag Page
 */
$pageTitle = 'Your Shopping Bag';
require_once __DIR__ . '/includes/header.php';

$cart = getCart();
$totals = getCartTotals();
?>

<div class="section-padding">
    <div class="container">
        <div class="section-header" style="text-align:left; margin-bottom:32px;">
            <span class="section-subtitle">✦ Review Flacons ✦</span>
            <h1 class="section-title">Your Curated Fragrance Bag</h1>
        </div>

        <?php if (empty($cart)): ?>
            <div style="background:var(--bg-card); border:1px solid var(--border-subtle); padding:80px 20px; text-align:center; border-radius:var(--radius-md);">
                <div style="font-size:3rem; margin-bottom:16px; color:var(--gold-primary);">🪞</div>
                <h3 style="font-family:var(--font-serif); font-size:1.8rem; margin-bottom:12px;">Your Bag is Currently Empty</h3>
                <p style="color:var(--text-secondary); max-width:480px; margin:0 auto 28px;">
                    Explore our private archive of Cambodian ouds, Damask rose elixirs, and nocturnal essences to begin.
                </p>
                <a href="shop.php" class="btn-gold">Explore The Collection</a>
            </div>
        <?php else: ?>
            <div class="checkout-grid">
                <!-- Cart Items Table -->
                <div>
                    <div style="background:var(--bg-card); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:24px; margin-bottom:24px;">
                        <!-- Free shipping notice -->
                        <div class="free-shipping-bar" style="margin-bottom:24px;">
                            <?php if ($totals['subtotal'] - $totals['discount'] >= FREE_SHIPPING_THRESHOLD): ?>
                                <span>✦ You have qualified for <strong>Complimentary Royal Express Delivery</strong>!</span>
                            <?php else: ?>
                                <span>Add <strong><?= formatPrice($totals['free_shipping_needed']) ?></strong> more to unlock <strong>Complimentary Royal Express Delivery</strong></span>
                            <?php endif; ?>
                            <div class="shipping-progress">
                                <?php 
                                    $progress = min(100, (($totals['subtotal'] - $totals['discount']) / FREE_SHIPPING_THRESHOLD) * 100);
                                ?>
                                <div class="shipping-progress-fill" style="width: <?= $progress ?>%;"></div>
                            </div>
                        </div>

                        <!-- Items List -->
                        <?php foreach ($cart as $key => $item): ?>
                            <div class="cart-item" style="padding:20px 0;">
                                <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="cart-item-img" style="width:90px; height:90px;">
                                <div class="cart-item-details">
                                    <h3 class="cart-item-title"><?= htmlspecialchars($item['name']) ?></h3>
                                    <div class="cart-item-size"><?= htmlspecialchars($item['size']) ?> • <?= htmlspecialchars($item['concentration']) ?></div>
                                    <div class="cart-item-price"><?= formatPrice((float)$item['price']) ?></div>
                                    
                                    <div class="cart-item-qty" style="margin-top:12px;">
                                        <button class="qty-btn" onclick="updateBagItem('<?= $key ?>', <?= $item['quantity'] - 1 ?>)">−</button>
                                        <span class="qty-input"><?= $item['quantity'] ?></span>
                                        <button class="qty-btn" onclick="updateBagItem('<?= $key ?>', <?= $item['quantity'] + 1 ?>)">+</button>
                                    </div>
                                </div>
                                <div style="text-align:right;">
                                    <div style="font-weight:700; color:var(--gold-light); font-size:1.1rem; margin-bottom:12px;">
                                        <?= formatPrice($item['price'] * $item['quantity']) ?>
                                    </div>
                                    <button type="button" class="btn-outline-gold btn-sm" style="padding:4px 8px; font-size:0.7rem;" onclick="removeBagItem('<?= $key ?>')">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <a href="shop.php" class="btn-outline-gold btn-sm">← Continue Exploring Fragrances</a>
                        <button type="button" class="btn-outline-gold btn-sm" onclick="clearFullBag()" style="color:#ff6b6b; border-color:rgba(255,107,107,0.3);">
                            Empty Shopping Bag
                        </button>
                    </div>
                </div>

                <!-- Summary & Coupon Side Box -->
                <div>
                    <!-- Promo Coupon Box -->
                    <div style="background:var(--bg-card); border:1px solid var(--border-subtle); border-radius:var(--radius-md); padding:24px; margin-bottom:24px;">
                        <h4 style="font-family:var(--font-serif); font-size:1.25rem; margin-bottom:8px;">Privilege Voucher</h4>
                        <p style="font-size:0.78rem; color:var(--text-muted); margin-bottom:16px;">
                            Enter code <code style="color:var(--gold-light);">ASTITVA10</code> (10% off) or <code style="color:var(--gold-light);">ROYAL20</code> (20% off above ₹4,000).
                        </p>

                        <?php if (isset($totals['coupon'])): ?>
                            <div style="background:rgba(212,175,55,0.1); border:1px solid var(--border-gold); padding:12px; border-radius:var(--radius-sm); display:flex; justify-content:space-between; align-items:center;">
                                <span style="font-size:0.85rem; color:var(--gold-light);">
                                    Code <strong><?= htmlspecialchars($totals['coupon']['code']) ?></strong> Applied
                                </span>
                                <button type="button" onclick="removeCoupon()" style="background:none; border:none; color:#ff6b6b; cursor:pointer; font-size:0.8rem; text-decoration:underline;">
                                    Remove
                                </button>
                            </div>
                        <?php else: ?>
                            <form id="coupon-form" style="display:flex; gap:8px;">
                                <input type="text" id="coupon_code" class="form-control" placeholder="Voucher Code" style="text-transform:uppercase;">
                                <button type="submit" class="btn-gold btn-sm" style="flex-shrink:0;">Apply</button>
                            </form>
                        <?php endif; ?>
                    </div>

                    <!-- Grand Totals Box -->
                    <div style="background:var(--bg-card); border:1px solid var(--border-gold); border-radius:var(--radius-md); padding:28px;">
                        <h4 style="font-family:var(--font-serif); font-size:1.35rem; margin-bottom:20px; border-bottom:1px solid var(--border-subtle); padding-bottom:12px;">
                            Order Valuation
                        </h4>

                        <div class="cart-total-row">
                            <span>Subtotal</span>
                            <span><?= formatPrice($totals['subtotal']) ?></span>
                        </div>

                        <?php if ($totals['discount'] > 0): ?>
                            <div class="cart-total-row" style="color:var(--gold-light);">
                                <span>Privilege Discount</span>
                                <span>- <?= formatPrice($totals['discount']) ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="cart-total-row">
                            <span>Express Shipping</span>
                            <span><?= $totals['shipping'] === 0.0 ? 'COMPLIMENTARY' : formatPrice($totals['shipping']) ?></span>
                        </div>

                        <div class="cart-total-row">
                            <span>Luxury GST (18%)</span>
                            <span><?= formatPrice($totals['tax']) ?></span>
                        </div>

                        <div class="cart-total-row grand">
                            <span>Grand Total</span>
                            <span><?= formatPrice($totals['grand_total']) ?></span>
                        </div>

                        <a href="checkout.php" class="btn-gold" style="width:100%; text-align:center; padding:16px;">
                            Proceed to Luxury Checkout →
                        </a>

                        <div style="text-align:center; margin-top:16px; font-size:0.75rem; color:var(--text-muted);">
                            🔒 256-Bit SSL Encrypted • Razorpay • Stripe 3DS • UPI • COD
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
async function removeCoupon() {
    try {
        const res = await fetch('api/cart.php', {
            method: 'POST',
            headers: {'Content-Type':'application/json'},
            body: JSON.stringify({action: 'remove_coupon'})
        });
        const data = await res.json();
        if (data.status === 'success') {
            showToast(data.message);
            setTimeout(() => location.reload(), 600);
        }
    } catch(e) {
        showToast('Error removing voucher', 'error');
    }
}

async function clearFullBag() {
    if (confirm('Are you sure you wish to remove all artisanal flacons from your bag?')) {
        try {
            const res = await fetch('api/cart.php', {
                method: 'POST',
                headers: {'Content-Type':'application/json'},
                body: JSON.stringify({action: 'clear'})
            });
            const data = await res.json();
            if (data.status === 'success') {
                location.reload();
            }
        } catch(e) {
            showToast('Error clearing bag', 'error');
        }
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
