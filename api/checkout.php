<?php
// Minimal server-side checkout endpoint: accepts JSON and returns an orderId.
// Keeps session intact; stores orders in session for demo (no DB writes).

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'method_not_allowed']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) $data = [];

$order = [
    'id' => uniqid('ord_', true),
    'createdAt' => date('c'),
    'items' => isset($data['items']) && is_array($data['items']) ? $data['items'] : [],
    'subtotal' => $data['subtotal'] ?? 0,
    'shippingFee' => $data['shippingFee'] ?? 0,
    'shippingOption' => $data['shippingOption'] ?? null,
    'shippingAddress' => $data['shippingAddress'] ?? null,
    'paymentMethod' => $data['paymentMethod'] ?? null,
    'notes' => $data['notes'] ?? null,
    'total' => $data['total'] ?? 0,
];

// Persist to session for demo purposes
if (!isset($_SESSION['orders']) || !is_array($_SESSION['orders'])) $_SESSION['orders'] = [];
$_SESSION['orders'][] = $order;

header('Content-Type: application/json');
echo json_encode(['success' => true, 'orderId' => $order['id']]);
exit;
