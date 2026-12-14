<?php
/**
 * Astitva Perfumes - Universal Footer Component
 * Includes Boutique Location with Google Maps, Slide-out Cart, and scripts
 */
require_once __DIR__ . '/../config/config.php';
?>

    <!-- Slide-Out Shopping Bag Drawer -->
    <div class="cart-drawer-overlay">
        <div class="cart-drawer">
            <div class="cart-drawer-header">
                <h3>Shopping Bag</h3>
                <button type="button" class="icon-btn cart-drawer-close" style="font-size:1.4rem;">✕</button>
            </div>
            
            <div class="cart-drawer-body">
                <!-- Free Shipping Progress -->
                <div class="free-shipping-bar">
                    <span class="free-shipping-bar-text">Complimentary Shipping calculation...</span>
                    <div class="shipping-progress">
                        <div class="shipping-progress-fill" style="width: 0%;"></div>
                    </div>
                </div>

                <div class="cart-drawer-body-items">
                    <!-- Injected via JavaScript -->
                </div>
            </div>

            <div class="cart-drawer-footer">
                <div class="cart-total-row">
                    <span>Subtotal</span>
                    <span class="cart-drawer-subtotal">₹0.00</span>
                </div>
                <div class="cart-total-row">
                    <span>Express White-Glove Delivery</span>
                    <span class="cart-drawer-shipping">Calculated at checkout</span>
                </div>
                <div class="cart-total-row grand">
                    <span>Estimated Total</span>
                    <span class="cart-drawer-grandtotal">₹0.00</span>
                </div>

                <div style="display:flex; flex-direction:column; gap:10px;">
                    <a href="checkout.php" class="btn-gold" style="width:100%; text-align:center;">
                        Proceed to Luxury Checkout
                    </a>
                    <a href="cart.php" class="btn-outline-gold" style="width:100%; text-align:center;">
                        Review Full Bag & Vouchers
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification Container -->
    <div class="toast-container"></div>

    <!-- Main Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <!-- Col 1: Brand Philosophy -->
                <div class="footer-col">
                    <div class="brand-logo" style="align-items:flex-start; margin-bottom:16px;">
                        <span class="logo-title" style="font-size:1.6rem;">ASTITVA</span>
                        <span class="logo-tagline">Haute Parfumerie</span>
                    </div>
                    <p style="font-size:0.85rem; line-height:1.7; color:var(--text-secondary); margin-bottom:20px;">
                        "Astitva" — the timeless resonance of identity and existence. We distill rare wild botanicals, pure Cambodian agarwood, and precious resinous balsams into liquid poetry.
                    </p>
                    <div style="display:flex; gap:12px; font-size:1.1rem; color:var(--gold-primary);">
                        <span>✦ 100% Artisanal Extractions</span>
                    </div>
                </div>

                <!-- Col 2: The Collections -->
                <div class="footer-col">
                    <h4>Collections</h4>
                    <ul class="footer-links">
                        <li><a href="shop.php?category=royal-ouds">Royal Ouds & Woods</a></li>
                        <li><a href="shop.php?category=floral-elixirs">Floral Elixirs</a></li>
                        <li><a href="shop.php?category=noir-collection">Haute Noir Collection</a></li>
                        <li><a href="shop.php?category=masterpiece-flacons">Masterpiece Flacons</a></li>
                        <li><a href="quiz.php">Fragrance Identity Quiz</a></li>
                    </ul>
                </div>

                <!-- Col 3: Concierge & Policies -->
                <div class="footer-col">
                    <h4>Concierge</h4>
                    <ul class="footer-links">
                        <li><a href="contact.php">Bespoke Consultations</a></li>
                        <li><a href="account.php">Track Flacon Dispatch</a></li>
                        <li><a href="about.php">Olfactory Care Guide</a></li>
                        <li><a href="contact.php#boutique">Boutique Appointments</a></li>
                        <li><a href="login.php">Privilege Member Portal</a></li>
                    </ul>
                </div>

                <!-- Col 4: Flagship Boutique & Google Maps Info -->
                <div class="footer-col">
                    <h4>Flagship Boutique</h4>
                    <div style="font-size:0.85rem; line-height:1.6; color:var(--text-secondary); margin-bottom:12px;">
                        <strong style="color:#fff;"><?= STORE_ADDRESS ?></strong>
                    </div>
                    <div style="font-size:0.8rem; color:var(--gold-light); margin-bottom:8px;">
                        <span>📞 <?= STORE_PHONE ?></span>
                    </div>
                    <div style="font-size:0.8rem; color:var(--text-muted); margin-bottom:14px;">
                        <span>🕐 <?= STORE_HOURS ?></span>
                    </div>
                    <a href="<?= htmlspecialchars(STORE_MAP_URL) ?>" target="_blank" rel="noopener noreferrer" class="btn-outline-gold btn-sm" style="display:inline-flex;">
                        Open in Google Maps ↗
                    </a>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div>
                    &copy; <?= date('Y') ?> <?= APP_NAME ?>. All Rights Reserved. Master Blended in Mumbai & Grasse.
                </div>
                <div class="payment-trust-icons">
                    <span>Razorpay Verified</span> • 
                    <span>Stripe 3DS</span> • 
                    <span>UPI Instant</span> • 
                    <span>PayPal</span> • 
                    <span>Wax-Sealed COD</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Client Scripts -->
    <script src="assets/js/main.js"></script>
</body>
</html>
