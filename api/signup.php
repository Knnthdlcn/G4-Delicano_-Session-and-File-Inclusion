<?php
require __DIR__ . '/db.php';
require_once __DIR__ . '/../includes/Database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'Method not allowed'], 405);
}

$data = read_json_body();

$first = trim((string)($data['firstName'] ?? ''));
$last = trim((string)($data['lastName'] ?? ''));
$address = trim((string)($data['address'] ?? ''));
$email = trim((string)($data['email'] ?? ''));
$contact = trim((string)($data['contact'] ?? ''));
$password = (string)($data['password'] ?? '');

// No username field in schema; email is the unique identifier

if ($first === '' || $last === '' || $email === '' || $password === '') {
    json_response(['error' => 'Missing required fields'], 422);
}

$db = new Database();

// Enforce unique email
$exists = $db->fetchOne('SELECT 1 FROM users WHERE email = ? LIMIT 1', [$email]);
if ($exists) {
    json_response(['error' => 'Email already exists'], 409);
}

$sql = 'INSERT INTO users (email, password_hash, first_name, last_name, contact, address, role) VALUES (?, ?, ?, ?, ?, ?, ?)';
$db->query($sql, [$email, password_hash($password, PASSWORD_DEFAULT), $first, $last, $contact, $address, 'customer']);

$userId = (int)$db->lastInsertId();

json_response(['id' => $userId, 'email' => $email]);


