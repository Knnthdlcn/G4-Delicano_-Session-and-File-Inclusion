<?php

require_once __DIR__ . '/../init.php';

// Ensure a CSRF token exists
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}

function csrf_token(): string {
    return $_SESSION['csrf_token'];
}

function validate_csrf(?string $token): bool {
    if (empty($token) || empty($_SESSION['csrf_token'])) return false;
    return hash_equals($_SESSION['csrf_token'], (string)$token);
}

// Simple server-side cart stored in session for authenticated users
// Server-side cart helpers: store carts per authenticated user in $_SESSION['carts'][userId]
// For guests, keep legacy $_SESSION['cart'] to preserve existing behaviour.
function &server_cart_ref(): array {
    if (is_authenticated()) {
        $uid = (string)$_SESSION['user_id'];
        if (!isset($_SESSION['carts']) || !is_array($_SESSION['carts'])) $_SESSION['carts'] = [];
        if (!isset($_SESSION['carts'][$uid]) || !is_array($_SESSION['carts'][$uid])) $_SESSION['carts'][$uid] = [];
        return $_SESSION['carts'][$uid];
    }
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) $_SESSION['cart'] = [];
    return $_SESSION['cart'];
}

function server_cart_add(string $productId, int $qty = 1): array {
    $cart =& server_cart_ref();
    if (isset($cart[$productId])) {
        $cart[$productId] += $qty;
    } else {
        $cart[$productId] = $qty;
    }
    return $cart;
}

function server_cart_set(string $productId, int $qty = 1): array {
    $cart =& server_cart_ref();
    if ($qty <= 0) {
        unset($cart[$productId]);
    } else {
        $cart[$productId] = $qty;
    }
    return $cart;
}

function server_cart_items(): array {
    $cart = server_cart_ref();
    return is_array($cart) ? $cart : [];
}

// Checkout-single helpers: per-user pending single-item checkout
function server_checkout_set(string $productId, int $qty = 1): void {
    if (is_authenticated()) {
        $uid = (string)$_SESSION['user_id'];
        if (!isset($_SESSION['checkout_single']) || !is_array($_SESSION['checkout_single'])) $_SESSION['checkout_single'] = [];
        $_SESSION['checkout_single'][$uid] = ['product_id' => $productId, 'qty' => $qty];
    } else {
        // fallback for guests (legacy behaviour)
        $_SESSION['checkout_single'] = ['product_id' => $productId, 'qty' => $qty];
    }
}

function server_checkout_get(): ?array {
    if (is_authenticated()) {
        $uid = (string)$_SESSION['user_id'];
        if (!empty($_SESSION['checkout_single']) && is_array($_SESSION['checkout_single']) && isset($_SESSION['checkout_single'][$uid])) {
            return $_SESSION['checkout_single'][$uid];
        }
        return null;
    }
    return !empty($_SESSION['checkout_single']) && is_array($_SESSION['checkout_single']) ? $_SESSION['checkout_single'] : null;
}

// small helper to check auth
function is_authenticated(): bool {
    return !empty($_SESSION['authenticated']) && !empty($_SESSION['user_id']);
}

// expose a minimal public API if needed
// don't output anything from this file

?>
