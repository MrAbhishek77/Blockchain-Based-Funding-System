<?php
/**
 * Astitva Perfumes - Universal Header Component
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$cartCount = getCartCount();
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | ' . APP_NAME : APP_NAME . ' — Haute Parfumerie & Artisanal Attars' ?></title>
    <meta name="description" content="Astitva Perfumes - Discover rare artisanal flacons, 35% pure oil extractions, Cambodian wild agarwood, and high-luxury olfactory masterpieces.">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Luxury Announcement Bar -->
    <div class="announcement-bar">
        <span>✦ COMPLIMENTARY EXPRESS DELIVERY ABOVE <?= formatPrice(FREE_SHIPPING_THRESHOLD) ?> • 2 BESPOKE ATOMIZER SAMPLES WITH EVERY FLACON ✦</span>
    </div>

    <!-- Main Navigation Header -->
    <header class="site-header">
        <div class="header-container">
            <!-- Brand Crest & Logo -->
            <a href="index.php" class="brand-logo">
                <span class="logo-crest">✦</span>
                <span class="logo-title">ASTITVA</span>
                <span class="logo-tagline">Haute Parfumerie</span>
            </a>

            <!-- Navigation Links -->
            <nav>
                <ul class="nav-menu">
                    <li><a href="index.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">Home</a></li>
                    <li><a href="shop.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'shop.php' ? 'active' : '' ?>">The Collection</a></li>
                    <li><a href="quiz.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'quiz.php' ? 'active' : '' ?>">Scent Matcher</a></li>
                    <li><a href="index.php#boutique-map" class="nav-link">Flagship Boutique</a></li>
                    <li><a href="about.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : '' ?>">Heritage</a></li>
                    <li><a href="contact.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : '' ?>">Concierge</a></li>
                </ul>
            </nav>

            <!-- Actions (Account, Cart, Mobile Toggle) -->
            <div class="header-actions">
                <!-- Search Button -->
                <a href="shop.php" class="icon-btn" title="Search Fragrances">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </a>

                <!-- User Account Dropdown / Link -->
                <?php if ($user): ?>
                    <a href="account.php" class="icon-btn" title="Account: <?= htmlspecialchars($user['name']) ?>">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </a>
                    <?php if (isAdmin()): ?>
                        <a href="admin/index.php" class="btn-outline-gold btn-sm" style="padding:6px 12px; font-size:0.7rem;">Admin</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="login.php" class="icon-btn" title="Sign In / Register">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </a>
                <?php endif; ?>

                <!-- Shopping Bag Trigger -->
                <button type="button" class="icon-btn cart-drawer-trigger" title="View Shopping Bag">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                    <span class="badge-count cart-badge-count" style="<?= $cartCount > 0 ? 'display:flex;' : 'display:none;' ?>"><?= $cartCount ?></span>
                </button>

                <!-- Mobile Toggle -->
                <button type="button" class="mobile-nav-toggle" aria-label="Toggle Navigation">☰</button>
            </div>
        </div>
    </header>
