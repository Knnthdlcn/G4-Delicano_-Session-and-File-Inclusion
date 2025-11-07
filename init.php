<?php
// Central session initializer and helpers for the project
// Include this at the top of pages and API endpoints that rely on sessions.

if (session_status() === PHP_SESSION_NONE) {
    // Configure secure cookie params when possible
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);
    // Use explicit path '/' so the session cookie is valid across the whole site.
    // Use array form where available (PHP 7.3+ supports samesite via options)
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Determine a project base path (top-level folder under webroot) to build root-relative URLs.
// e.g. if SCRIPT_NAME is '/E-commerce-main/index.php' this yields '/E-commerce-main'
if (!defined('BASE_PATH')) {
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    $parts = array_values(array_filter(explode('/', $script), fn($p) => $p !== ''));
    $base = isset($parts[0]) ? '/' . $parts[0] : '';
    define('BASE_PATH', $base);
}

// ensure a CSRF token exists for forms (harmless if not used)
if (empty($_SESSION['csrf_token'])) {
    try {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
    } catch (Throwable $e) {
        // fallback
        $_SESSION['csrf_token'] = bin2hex(openssl_random_pseudo_bytes(16));
    }
}

/**
 * Require an authenticated session. If $opts['redirect'] is provided, the user
 * will be redirected to that location on failure (useful for pages). Otherwise
 * respond with a 401 JSON error (useful for API endpoints).
 */
function require_auth(array $opts = []) {
    if (empty($_SESSION['authenticated']) || empty($_SESSION['user'])) {
        // placeholder to satisfy static analyzers
    }
    $redirect = $opts['redirect'] ?? null;
    if (empty($_SESSION['authenticated']) || empty($_SESSION['user'])) {
        if ($redirect) {
            header('Location: ' . $redirect);
            exit;
        }
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Authentication required']);
        exit;
    }
}

/**
 * Log user into session and regenerate session id.
 */
function login_user(array $user): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    session_regenerate_id(true);
    unset($user['password_hash']);
    // store both simplified identifiers and full user data
    $_SESSION['user'] = $user;
    $_SESSION['authenticated'] = true;
    $_SESSION['user_id'] = $user['id'] ?? null;
    $_SESSION['user_name'] = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?: ($user['email'] ?? '');
}

/**
 * Destroy session and optionally redirect.
 */
function logout_user(?string $redirect = null): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    @session_destroy();
    if ($redirect) {
        header('Location: ' . $redirect);
        exit;
    }
}

// small helper to check current user quickly
function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

?>
