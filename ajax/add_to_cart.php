<?php
// AJAX endpoint: add a product to the authenticated user's server-side cart
require_once __DIR__ . '/../includes/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	http_response_code(405);
	echo json_encode(['error' => 'method_not_allowed']);
	exit;
}

$productId = isset($_POST['product_id']) ? trim((string)$_POST['product_id']) : '';
$qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;
$csrf = isset($_POST['csrf']) ? (string)$_POST['csrf'] : null;

if (!validate_csrf($csrf)) {
	http_response_code(400);
	echo json_encode(['error' => 'invalid_csrf']);
	exit;
}

if (!is_authenticated()) {
	http_response_code(403);
	echo json_encode(['error' => 'login_required']);
	exit;
}

if ($productId === '') {
	http_response_code(400);
	echo json_encode(['error' => 'missing_product_id']);
	exit;
}

try {
	$cart = server_cart_add($productId, max(1, $qty));
	// return total item count
	$count = 0; foreach ($cart as $v) $count += (int)$v;
	echo json_encode(['success' => true, 'cart_count' => $count]);
	exit;
} catch (Throwable $e) {
	http_response_code(500);
	echo json_encode(['error' => 'server_error']);
	exit;
}

?>
