<?php
/**
 * Astitva Perfumes - Authentication & Session Helper
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function isAdmin(): bool {
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function currentUser(): ?array {
    if (!isLoggedIn()) {
        return null;
    }
    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'] ?? 'Customer',
        'email' => $_SESSION['user_email'] ?? '',
        'role' => $_SESSION['user_role'] ?? 'customer'
    ];
}

function requireLogin(string $redirectTo = 'login.php'): void {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header("Location: {$redirectTo}");
        exit;
    }
}

function requireAdmin(string $redirectTo = 'login.php'): void {
    if (!isAdmin()) {
        header("Location: {$redirectTo}");
        exit;
    }
}

function loginUser(array $user): void {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
}

function logoutUser(): void {
    unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email'], $_SESSION['user_role']);
    // keep cart session intact or optionally reset
}

function getCart(): array {
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    return $_SESSION['cart'];
}

function getCartCount(): int {
    $cart = getCart();
    $count = 0;
    foreach ($cart as $item) {
        $count += (int)($item['quantity'] ?? 1);
    }
    return $count;
}

function getCartTotals(): array {
    $cart = getCart();
    $subtotal = 0.0;

    foreach ($cart as $item) {
        $subtotal += ($item['price'] * $item['quantity']);
    }

    $discount = 0.0;
    if (isset($_SESSION['applied_coupon'])) {
        $coupon = $_SESSION['applied_coupon'];
        if ($subtotal >= ($coupon['min_spend'] ?? 0)) {
            if (!empty($coupon['discount_percent'])) {
                $discount = ($subtotal * $coupon['discount_percent']) / 100;
            } elseif (!empty($coupon['discount_amount'])) {
                $discount = (float)$coupon['discount_amount'];
            }
        } else {
            unset($_SESSION['applied_coupon']);
        }
    }

    $discountedSubtotal = max(0, $subtotal - $discount);
    $shipping = ($discountedSubtotal >= FREE_SHIPPING_THRESHOLD || $subtotal == 0) ? 0.0 : STANDARD_SHIPPING_FEE;
    $tax = round($discountedSubtotal * TAX_RATE, 2);
    $grandTotal = $discountedSubtotal + $shipping + $tax;

    return [
        'subtotal' => $subtotal,
        'discount' => $discount,
        'coupon' => $_SESSION['applied_coupon'] ?? null,
        'shipping' => $shipping,
        'tax' => $tax,
        'grand_total' => $grandTotal,
        'items_count' => getCartCount(),
        'free_shipping_needed' => max(0, FREE_SHIPPING_THRESHOLD - $discountedSubtotal)
    ];
}
