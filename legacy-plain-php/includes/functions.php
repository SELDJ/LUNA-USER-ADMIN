<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function jsonResponse(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(?string $token): bool
{
    return isset($_SESSION['csrf_token'], $token)
        && hash_equals($_SESSION['csrf_token'], (string) $token);
}

function validateUsername(string $username): ?string
{
    $username = trim($username);
    if ($username === '' || strlen($username) < 3 || strlen($username) > 50) {
        return 'Username must be 3–50 characters.';
    }
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        return 'Username may only contain letters, numbers, and underscores.';
    }
    return null;
}

function validateFullname(string $fullname): ?string
{
    $fullname = trim($fullname);
    if ($fullname === '' || strlen($fullname) < 2 || strlen($fullname) > 100) {
        return 'Full name must be 2–100 characters.';
    }
    if (!preg_match("/^[\p{L}\s'.-]+$/u", $fullname)) {
        return 'Full name contains invalid characters.';
    }
    return null;
}

function validatePassword(string $password, bool $required = true): ?string
{
    if ($password === '') {
        return $required ? 'Password is required.' : null;
    }
    if (strlen($password) < 8) {
        return 'Password must be at least 8 characters.';
    }
    if (!preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        return 'Password must include uppercase, lowercase, and a number.';
    }
    return null;
}

function validateRole(string $role): ?string
{
    if (!in_array($role, ['admin', 'user'], true)) {
        return 'Invalid role selected.';
    }
    return null;
}

function logActivity(PDO $db, ?int $userId, string $username, string $activity): void
{
    $stmt = $db->prepare(
        'INSERT INTO logs (user_id, username, activity) VALUES (:user_id, :username, :activity)'
    );
    $stmt->execute([
        'user_id'  => $userId,
        'username' => $username,
        'activity' => $activity,
    ]);
}

function formatTimestamp(string $datetime): string
{
    $ts = strtotime($datetime);
    return $ts ? date('F j, Y, g:i A', $ts) : $datetime;
}

function asset(string $path): string
{
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
    if (str_ends_with($base, '/admin') || str_ends_with($base, '/api')) {
        $base = dirname($base);
    }
    return ($base === '' ? '' : $base) . '/' . ltrim($path, '/');
}
