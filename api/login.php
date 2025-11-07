<?php
require __DIR__ . '/db.php';
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'Method not allowed'], 405);
}

$data = read_json_body();
$email = isset($data['email']) ? strtolower(trim($data['email'])) : '';
$password = isset($data['password']) ? (string)$data['password'] : '';
if ($email === '' && isset($_POST['email'])) {
    $email = strtolower(trim((string)$_POST['email']));
}
if ($password === '' && isset($_POST['password'])) {
    $password = (string)$_POST['password'];
}

if ($email === '' || $password === '') {
    json_response(['error' => 'Missing credentials'], 422);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['error' => 'Invalid email format'], 422);
}

$db = new Database();
$user = $db->fetchOne('SELECT id, email, password_hash, first_name, last_name, role FROM users WHERE email = ? LIMIT 1', [$email]);

if (!$user || !password_verify($password, $user['password_hash'])) {
    json_response(['error' => 'Invalid email or password'], 401);
}

// Update last_login_at using Database wrapper
$db->query('UPDATE users SET last_login_at = NOW() WHERE id = ?', [$user['id']]);

// Establish session state for the authenticated user
// regenerate session id to prevent fixation
if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
session_regenerate_id(true);
// set minimal session values
$_SESSION['user_id'] = $user['id'];
$_SESSION['user'] = $user;
$_SESSION['authenticated'] = true;

// call login_user helper if present (keeps additional app logic centralized)
if (function_exists('login_user')) {
    login_user($user);
}

json_response(['user' => $user, 'token' => base64_encode(random_bytes(24))]);


