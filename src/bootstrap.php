<?php
declare(strict_types=1);

require_once __DIR__ . '/Db.php';
require_once __DIR__ . '/Validator.php';

function json_response(int $status, array $payload): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function start_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Strict']);
    }
}

function csrf_token(): string
{
    start_session();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function require_csrf(): void
{
    start_session();
    $sent = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $sent)) {
        json_response(403, ['error' => 'Invalid or missing CSRF token.']);
    }
}

function count_duplicates(PDO $pdo, string $first, string $last, string $dob): int
{
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM person WHERE name_key = :k AND date_of_birth = :d');
    $stmt->execute([':k' => Validator::nameKey($first, $last), ':d' => $dob]);
    return (int)$stmt->fetchColumn();
}
