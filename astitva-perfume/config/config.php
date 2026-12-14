<?php
/**
 * Astitva Perfumes - Core Configuration
 * Brand: Astitva Perfumes (Haute Parfumerie & Artisanal Attars)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Application Information
define('APP_NAME', 'Astitva Perfumes');
define('APP_TAGLINE', 'Haute Parfumerie & Artisanal Attars');
define('APP_URL', 'http://localhost:8000');
define('APP_VERSION', '1.0.0');

// Currency Settings
define('CURRENCY_SYMBOL', '₹');
define('CURRENCY_CODE', 'INR');
define('TAX_RATE', 0.18); // 18% GST on Luxury Fragrances
define('FREE_SHIPPING_THRESHOLD', 3000); // Free shipping above ₹3,000
define('STANDARD_SHIPPING_FEE', 150);

// Boutique & Google Map Information
define('STORE_PHONE', '+91 98200 12345');
define('STORE_EMAIL', 'concierge@astitvaperfumes.com');
define('STORE_ADDRESS', 'Astitva Perfume & Attar Collection, Sinnar, Maharashtra, India');
define('STORE_HOURS', 'Mon - Sat: 10:30 AM - 9:00 PM | Sun: 11:00 AM - 7:00 PM');
define('STORE_MAP_LAT', '19.8459883');
define('STORE_MAP_LNG', '73.9914901');
define('STORE_MAP_URL', 'https://maps.app.goo.gl/GMX9a33mA1f6cAzU6');
define('STORE_MAP_EMBED_URL', 'https://maps.google.com/maps?q=19.8459883%2C73.9914901&z=17&output=embed');

// Payment Gateway Credentials (Sandbox / Test Mode)
define('RAZORPAY_KEY_ID', 'rzp_test_astitva_lux2026');
define('RAZORPAY_KEY_SECRET', 'astitva_secret_9988776655');

define('STRIPE_PUBLISHABLE_KEY', 'pk_test_51AstitvaPerfumeLuxuryKey2026xyz');
define('STRIPE_SECRET_KEY', 'sk_test_51AstitvaPerfumeSecretKey2026xyz');
define('STRIPE_WEBHOOK_SECRET', 'whsec_astitva_test_2026');

define('PAYPAL_CLIENT_ID', 'sb-astitva-luxury-client-2026');
define('PAYPAL_MODE', 'sandbox');

define('UPI_VPA', 'astitvaperfume@icici');
define('UPI_MERCHANT_NAME', 'Astitva Perfumes Flagship');

// CSRF Security Token helper
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function getCsrfToken(): string {
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(?string $token): bool {
    if (!$token || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

// Utility Helpers
function formatPrice(float $amount): string {
    return CURRENCY_SYMBOL . number_format($amount, 2);
}

function sanitizeInput(string $data): string {
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES, 'UTF-8');
}
