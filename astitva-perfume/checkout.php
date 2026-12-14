<?php
/**
 * Astitva Perfumes - Multi-Gateway Luxury Checkout Page
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

$cart = getCart();
$totals = getCartTotals();

if (empty($cart)) {
    header('Location: cart.php');
    exit;
}

$pageTitle = 'Secure Luxury Checkout';
require_once __DIR__ . '/includes/header.php';

// Prefill user info if logged in
$user = currentUser();
$userProfile = [];
if ($user) {
    $db = Database::getConnection();
    $stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
    $stmt->execute([':id' => $user['id']]);
    $userProfile = $stmt->fetch() ?: [];
}
?>

<div class="section-padding">
    <div class="container">
        <div class="section-header" style="text-align:left; margin-bottom:36px;">
            <span class="section-subtitle">✦ Encrypted Acquisition ✦</span>
            <h1 class="section-title">Bespoke Checkout</h1>
            <p class="section-desc">Handcrafted packaging, numbered authenticity certificate, and express courier.</p>
        </div>

        <form id="checkout-form">
            <div class="checkout-grid">
                <!-- Left Column: Checkout Steps -->
                <div>
                    <!-- Step 1: Client & Delivery Address -->
                    <div class="checkout-box">
                        <h3><span class="step-num">1</span> Client & Delivery Credentials</h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="cust_name">Full Name *</label>
                                <input type="text" id="cust_name" class="form-control" required 
                                       value="<?= htmlspecialchars($userProfile['name'] ?? '') ?>" placeholder="e.g. Maharana Vikram Singh">
                            </div>
                            <div class="form-group">
                                <label for="cust_phone">Mobile / WhatsApp Number *</label>
                                <input type="tel" id="cust_phone" class="form-control" required 
                                       value="<?= htmlspecialchars($userProfile['phone'] ?? '') ?>" placeholder="+91 98200 12345">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="cust_email">Email Address for Tracking & Certificate *</label>
                            <input type="email" id="cust_email" class="form-control" required 
                                   value="<?= htmlspecialchars($userProfile['email'] ?? '') ?>" placeholder="concierge@example.com">
                        </div>

                        <div class="form-group">
                            <label for="cust_address">Street Address & Residence / Villa *</label>
                            <input type="text" id="cust_address" class="form-control" required 
                                   value="<?= htmlspecialchars($userProfile['address'] ?? '') ?>" placeholder="Flat/House No., Building, Street">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="cust_city">City *</label>
                                <input type="text" id="cust_city" class="form-control" required 
                                       value="<?= htmlspecialchars($userProfile['city'] ?? 'Mumbai') ?>" placeholder="e.g. Mumbai">
                            </div>
                            <div class="form-group">
                                <label for="cust_state">State *</label>
                                <input type="text" id="cust_state" class="form-control" required 
                                       value="<?= htmlspecialchars($userProfile['state'] ?? 'Maharashtra') ?>" placeholder="e.g. Maharashtra">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="cust_pincode">Postal / PIN Code *</label>
                                <input type="text" id="cust_pincode" class="form-control" required 
                                       value="<?= htmlspecialchars($userProfile['pincode'] ?? '400001') ?>" placeholder="400001">
                            </div>
                            <div class="form-group">
                                <label for="delivery_note">Special Delivery Instructions / Engraving</label>
                                <input type="text" id="delivery_note" class="form-control" placeholder="e.g. Gift wrap with black ribbon">
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Payment Gateway Selection -->
                    <div class="checkout-box">
                        <h3><span class="step-num">2</span> Payment Authentication & Gateway</h3>
                        <p style="font-size:0.82rem; color:var(--text-muted); margin-bottom:18px;">
                            Choose your preferred secure payment gateway. All transactions feature 256-bit cryptographic verification.
                        </p>

                        <div class="payment-methods-grid">
                            <!-- 1. Razorpay -->
                            <label class="payment-method-card active">
                                <input type="radio" name="payment_method" value="razorpay" checked>
                                <div class="method-info">
                                    <h5>Razorpay Luxury Gateway</h5>
                                    <p>Cards, UPI, NetBanking, Wallets</p>
                                </div>
                            </label>

                            <!-- 2. Stripe -->
                            <label class="payment-method-card">
                                <input type="radio" name="payment_method" value="stripe">
                                <div class="method-info">
                                    <h5>Stripe 3DS Secured</h5>
                                    <p>Visa, MasterCard, Amex</p>
                                </div>
                            </label>

                            <!-- 3. UPI QR Code -->
                            <label class="payment-method-card">
                                <input type="radio" name="payment_method" value="upi">
                                <div class="method-info">
                                    <h5>Instant UPI / QR Code</h5>
                                    <p>GPay, PhonePe, Paytm, CRED</p>
                                </div>
                            </label>

                            <!-- 4. PayPal -->
                            <label class="payment-method-card">
                                <input type="radio" name="payment_method" value="paypal">
                                <div class="method-info">
                                    <h5>PayPal Express</h5>
                                    <p>International Balances</p>
                                </div>
                            </label>

                            <!-- 5. Cash on Delivery -->
                            <label class="payment-method-card" style="grid-column: span 2;">
                                <input type="radio" name="payment_method" value="cod">
                                <div class="method-info">
                                    <h5>White Glove Cash on Delivery (COD)</h5>
                                    <p>Delivered with tamper-proof gold wax seal. Pay upon flacon inspection.</p>
                                </div>
                            </label>
                        </div>

                        <!-- Specific Gateway Sub-Panels -->
                        <!-- Stripe Card Panel -->
                        <div id="panel-stripe" class="payment-gateway-panel" style="display:none; background:#0c0d12; border:1px solid var(--border-gold); padding:20px; border-radius:var(--radius-sm); margin-top:14px;">
                            <h5 style="font-size:0.85rem; color:var(--gold-light); margin-bottom:12px; text-transform:uppercase; letter-spacing:0.1em;">
                                💳 Enter Card Credentials (Stripe 3D Secure)
                            </h5>
                            <div class="form-group">
                                <label>Card Number</label>
                                <input type="text" id="stripe_card_number" class="form-control" placeholder="4242 •••• •••• 4242" value="4242 4242 4242 4242">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Expires (MM/YY)</label>
                                    <input type="text" id="stripe_card_exp" class="form-control" placeholder="12/28" value="12/28">
                                </div>
                                <div class="form-group">
                                    <label>CVV / CVC</label>
                                    <input type="password" id="stripe_card_cvc" class="form-control" placeholder="•••" value="999">
                                </div>
                            </div>
                        </div>

                        <!-- Razorpay Info Panel -->
                        <div id="panel-razorpay" class="payment-gateway-panel" style="background:#0c0d12; border:1px solid var(--border-subtle); padding:16px; border-radius:var(--radius-sm); margin-top:14px;">
                            <div style="font-size:0.82rem; color:var(--text-secondary);">
                                ✦ Clicking <strong>"Place Order"</strong> will launch the Razorpay secure authentication modal with live signature verification.
                            </div>
                        </div>

                        <!-- UPI Info Panel -->
                        <div id="panel-upi" class="payment-gateway-panel" style="display:none; background:#0c0d12; border:1px solid var(--border-subtle); padding:16px; border-radius:var(--radius-sm); margin-top:14px;">
                            <div style="font-size:0.82rem; color:var(--text-secondary);">
                                ✦ An interactive Dynamic UPI QR Code with UTR verification will open immediately upon order confirmation.
                            </div>
                        </div>

                        <!-- PayPal Info Panel -->
                        <div id="panel-paypal" class="payment-gateway-panel" style="display:none; background:#0c0d12; border:1px solid var(--border-subtle); padding:16px; border-radius:var(--radius-sm); margin-top:14px;">
                            <div style="font-size:0.82rem; color:var(--text-secondary);">
                                ✦ You will be authenticated through PayPal's sandbox gateway protocol.
                            </div>
                        </div>

                        <!-- COD Info Panel -->
                        <div id="panel-cod" class="payment-gateway-panel" style="display:none; background:#0c0d12; border:1px solid var(--border-subtle); padding:16px; border-radius:var(--radius-sm); margin-top:14px;">
                            <div style="font-size:0.82rem; color:var(--text-secondary);">
                                ✦ Cash on Delivery includes white-glove courier handling and a tamper-evident gold wax seal.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Order Summary -->
                <div>
                    <div style="background:var(--bg-card); border:1px solid var(--border-gold); border-radius:var(--radius-md); padding:28px; position:sticky; top:100px;">
                        <h4 style="font-family:var(--font-serif); font-size:1.4rem; margin-bottom:20px; border-bottom:1px solid var(--border-subtle); padding-bottom:12px;">
                            Order Flacons (<?= count($cart) ?>)
                        </h4>

                        <!-- Items list -->
                        <div style="max-height: 260px; overflow-y:auto; margin-bottom:20px; padding-right:8px;">
                            <?php foreach ($cart as $item): ?>
                                <div style="display:flex; gap:12px; margin-bottom:14px; align-items:center;">
                                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" style="width:50px; height:50px; object-fit:cover; border-radius:4px; border:1px solid var(--border-subtle);">
                                    <div style="flex-grow:1;">
                                        <div style="font-size:0.88rem; font-weight:600;"><?= htmlspecialchars($item['name']) ?></div>
                                        <div style="font-size:0.72rem; color:var(--text-muted);"><?= htmlspecialchars($item['size']) ?> × <?= $item['quantity'] ?></div>
                                    </div>
                                    <div style="font-size:0.9rem; font-weight:600; color:var(--gold-light);">
                                        <?= formatPrice($item['price'] * $item['quantity']) ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Price Breakdown -->
                        <div class="cart-total-row">
                            <span>Subtotal</span>
                            <span><?= formatPrice($totals['subtotal']) ?></span>
                        </div>

                        <?php if ($totals['discount'] > 0): ?>
                            <div class="cart-total-row" style="color:var(--gold-light);">
                                <span>Privilege Voucher Discount</span>
                                <span>- <?= formatPrice($totals['discount']) ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="cart-total-row">
                            <span>Express White-Glove Courier</span>
                            <span><?= $totals['shipping'] === 0.0 ? 'COMPLIMENTARY' : formatPrice($totals['shipping']) ?></span>
                        </div>

                        <div class="cart-total-row">
                            <span>GST (18% Luxury Tax)</span>
                            <span><?= formatPrice($totals['tax']) ?></span>
                        </div>

                        <div class="cart-total-row grand">
                            <span>Total Payable</span>
                            <span><?= formatPrice($totals['grand_total']) ?></span>
                        </div>

                        <button type="submit" id="place-order-btn" class="btn-gold" style="width:100%; padding:16px; font-size:0.9rem;">
                            ✦ Complete Purchase & Authenticate ✦
                        </button>

                        <div style="margin-top:18px; text-align:center; font-size:0.75rem; color:var(--text-muted); line-height:1.5;">
                            By completing this order you confirm delivery to the address specified above. Handcrafted batch certificate enclosed.
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="assets/js/checkout.js"></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
