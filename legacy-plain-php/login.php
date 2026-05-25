<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    redirect(asset('admin/dashboard.php'));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(asset('index.php'));
}

if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
    $_SESSION['flash_error'] = 'Invalid request. Please try again.';
    redirect(asset('index.php'));
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$remember = !empty($_POST['remember']);

$result = attemptLogin($username, $password, $remember);

if ($result['success']) {
    $_SESSION['flash_success'] = 'Welcome back!';
    redirect(asset('admin/dashboard.php'));
}

$_SESSION['flash_error'] = $result['message'];
redirect(asset('index.php'));
