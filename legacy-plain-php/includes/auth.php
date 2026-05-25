<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_strict_mode', '1');
    session_start();
}

const MAX_LOGIN_ATTEMPTS = 5;
const LOCKOUT_MINUTES = 15;

function isLoggedIn(): bool
{
    return !empty($_SESSION['user_id']) && !empty($_SESSION['username']);
}

function isAdmin(): bool
{
    return isLoggedIn() && ($_SESSION['role'] ?? '') === 'admin';
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        redirect(asset('index.php'));
    }
}

function requireAdmin(): void
{
    requireLogin();
    if (!isAdmin()) {
        $_SESSION['flash_error'] = 'Access denied. Admin privileges required.';
        redirect(asset('admin/dashboard.php'));
    }
}

function getLoginAttemptsKey(string $username): string
{
    return 'login_attempts_' . md5(strtolower(trim($username)));
}

function isAccountLocked(string $username): bool
{
    $key = getLoginAttemptsKey($username);
    if (empty($_SESSION[$key])) {
        return false;
    }
    $data = $_SESSION[$key];
    if (($data['count'] ?? 0) >= MAX_LOGIN_ATTEMPTS) {
        $lockedUntil = $data['locked_until'] ?? 0;
        if (time() < $lockedUntil) {
            return true;
        }
        unset($_SESSION[$key]);
    }
    return false;
}

function recordFailedLogin(string $username): void
{
    $key = getLoginAttemptsKey($username);
    $data = $_SESSION[$key] ?? ['count' => 0, 'locked_until' => 0];
    $data['count']++;
    if ($data['count'] >= MAX_LOGIN_ATTEMPTS) {
        $data['locked_until'] = time() + (LOCKOUT_MINUTES * 60);
    }
    $_SESSION[$key] = $data;
}

function clearLoginAttempts(string $username): void
{
    unset($_SESSION[getLoginAttemptsKey($username)]);
}

function attemptLogin(string $username, string $password, bool $remember = false): array
{
    $username = trim($username);

    if ($username === '' || $password === '') {
        return ['success' => false, 'message' => 'Please enter username and password.'];
    }

    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        return ['success' => false, 'message' => 'Invalid credentials.'];
    }

    if (isAccountLocked($username)) {
        return [
            'success' => false,
            'message' => 'Too many failed attempts. Try again in ' . LOCKOUT_MINUTES . ' minutes.',
        ];
    }

    try {
        $db = getDB();
        $stmt = $db->prepare(
            'SELECT id, fullname, username, password, role FROM users WHERE username = :username LIMIT 1'
        );
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            recordFailedLogin($username);
            logActivity($db, null, $username, 'Failed login attempt');
            return ['success' => false, 'message' => 'Invalid username or password.'];
        }

        clearLoginAttempts($username);
        session_regenerate_id(true);

        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($remember) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                session_id(),
                [
                    'expires'  => time() + 86400 * 7,
                    'path'     => $params['path'],
                    'domain'   => $params['domain'],
                    'secure'   => $params['secure'],
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]
            );
        }

        logActivity($db, (int) $user['id'], $user['username'], 'Login');

        return ['success' => true, 'message' => 'Login successful.', 'role' => $user['role']];
    } catch (PDOException) {
        return ['success' => false, 'message' => 'System unavailable. Please try again later.'];
    }
}

function logoutUser(): void
{
    if (isLoggedIn()) {
        try {
            $db = getDB();
            logActivity(
                $db,
                (int) $_SESSION['user_id'],
                (string) $_SESSION['username'],
                'Logout'
            );
        } catch (PDOException) {
            // Continue logout even if logging fails
        }
    }

    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            [
                'expires'  => time() - 42000,
                'path'     => $params['path'],
                'domain'   => $params['domain'],
                'secure'   => $params['secure'],
                'httponly' => true,
                'samesite' => 'Lax',
            ]
        );
    }
    session_destroy();
}
