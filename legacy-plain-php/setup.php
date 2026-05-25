<?php

declare(strict_types=1);

/**
 * One-time setup: creates database tables and sets secure default passwords.
 * Run once: http://localhost/Luna/setup.php
 * Delete this file after setup for production.
 */

require_once __DIR__ . '/config/database.php';

$messages = [];
$errors = [];

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';charset=' . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $pdo->exec(file_get_contents(__DIR__ . '/database.sql'));
    $messages[] = 'Database and tables created.';

    $pdo = getDB();
    $defaultPassword = password_hash('Admin@123', PASSWORD_DEFAULT);

    $stmt = $pdo->prepare('UPDATE users SET password = :password');
    $stmt->execute(['password' => $defaultPassword]);
    $messages[] = 'All demo users updated. Default password: Admin@123';
    $messages[] = 'Admin login: admin / Admin@123';
} catch (Throwable $e) {
    $errors[] = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Luna Coffee Setup</title>
  <style>
    body { font-family: system-ui, sans-serif; max-width: 600px; margin: 2rem auto; padding: 1rem; }
    .ok { color: #166534; } .err { color: #991b1b; }
  </style>
</head>
<body>
  <h1>Luna Coffee Setup</h1>
  <?php foreach ($messages as $m): ?><p class="ok"><?= htmlspecialchars($m) ?></p><?php endforeach; ?>
  <?php foreach ($errors as $e): ?><p class="err"><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
  <?php if (!$errors): ?>
    <p><a href="index.php">Go to Login</a></p>
    <p><strong>Security:</strong> Delete setup.php after running.</p>
  <?php endif; ?>
</body>
</html>
