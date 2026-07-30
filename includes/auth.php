<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']),
    ]);
    session_start();
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function generate_csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return (string) $_SESSION['csrf_token'];
}

function validate_csrf_token(string $token): bool
{
    $stored = (string) ($_SESSION['csrf_token'] ?? '');
    if ($stored === '' || $token === '') {
        return false;
    }

    return hash_equals($stored, $token);
}


function rotate_csrf_token(): string
{
    unset($_SESSION['csrf_token']);

    return generate_csrf_token();
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . h(generate_csrf_token()) . '">';
}

function require_csrf_token(): void
{
    if (!validate_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
        http_response_code(403);
        die('Invalid security token');
    }
}

function require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        die('This action requires a POST request');
    }
}

function require_login(): void
{
    if (!isset($_SESSION['user'])) {
        header('Location: login.php');
        exit;
    }
}

function require_user_role(string $role): void
{
    require_login();
    if (($_SESSION['user']['role'] ?? '') !== $role) {
        http_response_code(403);
        die('Access denied');
    }
}

/**
 *
 * @param mysqli      $conn
 * @param int|null    $userId
 * @param string      $action
 * @param string|null $details
 */
function log_event(mysqli $conn, ?int $userId, string $action, ?string $details = null): void
{
    $stmt = $conn->prepare(
        'INSERT INTO events (user_id, action, details, created_at) VALUES (?, ?, ?, NOW())'
    );
    $stmt->bind_param('iss', $userId, $action, $details);
    $stmt->execute();
    $stmt->close();
}

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
