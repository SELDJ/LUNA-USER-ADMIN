<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    redirect(asset('admin/dashboard.php'));
}

$flashError = $_SESSION['flash_error'] ?? null;
$flashSuccess = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_error'], $_SESSION['flash_success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Luna Coffee</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
</head>
<body class="login-page">
  <div class="login-wrapper">
    <div class="login-card">
      <div class="login-logo" aria-hidden="true">
        <div class="logo-circle">
          <span class="logo-moon"></span>
          <span class="logo-title">LUNA</span>
          <span class="logo-sub">COFFEE</span>
          <span class="logo-mountains"></span>
          <span class="logo-est">EST 2000</span>
        </div>
      </div>

      <h1 class="login-heading">Welcome to Luna Coffee!</h1>
      <p class="login-subheading">Please login to your account securely</p>

      <?php if ($flashError): ?>
        <div class="alert alert-error" role="alert"><?= e($flashError) ?></div>
      <?php endif; ?>
      <?php if ($flashSuccess): ?>
        <div class="alert alert-success" role="alert"><?= e($flashSuccess) ?></div>
      <?php endif; ?>

      <form class="login-form" action="<?= e(asset('login.php')) ?>" method="POST" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

        <div class="form-group">
          <label for="username">
            <i class="fa-regular fa-user"></i> Username
          </label>
          <div class="input-wrap">
            <i class="fa-regular fa-user input-icon"></i>
            <input
              type="text"
              id="username"
              name="username"
              placeholder="Enter your username"
              autocomplete="username"
              required
              maxlength="50"
              pattern="[a-zA-Z0-9_]+"
            >
          </div>
        </div>

        <div class="form-group">
          <label for="password">
            <i class="fa-solid fa-lock"></i> Password
          </label>
          <div class="input-wrap">
            <i class="fa-solid fa-lock input-icon"></i>
            <input
              type="password"
              id="password"
              name="password"
              placeholder="Enter your password"
              autocomplete="current-password"
              required
              minlength="8"
            >
            <button type="button" class="toggle-password" aria-label="Show password">
              <i class="fa-regular fa-eye"></i>
            </button>
          </div>
        </div>

        <div class="form-row remember-row">
          <label class="checkbox-label">
            <input type="checkbox" name="remember" value="1">
            <span class="checkmark"></span>
            Remember me
          </label>
        </div>

        <button type="submit" class="btn btn-gradient btn-login">
          Login <i class="fa-solid fa-chevron-right"></i>
        </button>
      </form>

      <p class="login-footer">
        <a href="#" class="text-link" onclick="alert('Contact your administrator to reset your password.'); return false;">Forgot password?</a>
      </p>
    </div>
  </div>
  <script src="<?= e(asset('assets/js/app.js')) ?>"></script>
</body>
</html>
