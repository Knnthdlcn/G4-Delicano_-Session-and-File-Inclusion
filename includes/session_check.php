<?php
// Simple include to protect pages that require authentication
require_once __DIR__ . '/bootstrap.php';

// If user_id is not present, redirect to login-required page (use BASE_PATH when available)
if (empty($_SESSION['user_id'])) {
    $base = defined('BASE_PATH') ? rtrim(BASE_PATH, '/') : '';
    $current = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
    $target = $base . '/login.php?return=' . rawurlencode($current);
    header('Location: ' . $target);
    exit;
}

?>
