<?php
// Returns the checkout items for the current session (single or cart)
require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../api/db.php';

header('Content-Type: application/json; charset=utf-8');

// Build items with product metadata when possible
$db = new Database();

// If there's a pending single in session (per-user via helper), return it
if ($s = server_checkout_get()) {
    $pid = $s['product_id'];
    $qty = isset($s['qty']) ? (int)$s['qty'] : 1;
    $product = $db->fetchOne('SELECT product_id AS id, product_name AS title, price, image_path AS image, description FROM products WHERE product_id = ? LIMIT 1', [$pid]);
    if ($product) {
        $product['qty'] = $qty;
        echo json_encode(['mode' => 'single', 'items' => [$product]]);
        exit;
    } else {
        // product not found -> clear pending
        unset($_SESSION['checkout_single']);
        echo json_encode(['mode' => 'single', 'items' => []]);
        exit;
    }
}

// Otherwise, check session cart (product_id => qty)
$serverCart = server_cart_items();
if (!empty($serverCart)) {
    $items = [];
    $placeholders = implode(',', array_fill(0, count($serverCart), '?'));
    $ids = array_keys($serverCart);
    // If we have numeric ids, fetch using IN
    try {
        $rows = [];
        if ($placeholders) {
            $sql = 'SELECT product_id AS id, product_name AS title, price, image_path AS image, description FROM products WHERE product_id IN (' . $placeholders . ')';
            $rows = $db->fetchAll($sql, $ids);
        }
        // map rows by id
        $map = [];
        foreach ($rows as $r) $map[(string)$r['id']] = $r;
        foreach ($serverCart as $pid => $qty) {
            if (isset($map[(string)$pid])) {
                $row = $map[(string)$pid];
                $row['qty'] = (int)$qty;
                $items[] = $row;
            } else {
                // product missing, skip
            }
        }
        echo json_encode(['mode' => 'cart', 'items' => $items]);
        exit;
    } catch (Throwable $e) {
        echo json_encode(['mode' => 'cart', 'items' => []]);
        exit;
    }
}

// No server data -> empty
echo json_encode(['mode' => 'cart', 'items' => []]);
exit;
