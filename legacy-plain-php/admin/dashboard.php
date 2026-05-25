<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$isAdmin = isAdmin();
$flashError = $_SESSION['flash_error'] ?? null;
$flashSuccess = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_error'], $_SESSION['flash_success']);

$pageTitle = 'Dashboard';
$activeNav = 'users';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> - Luna Coffee</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
</head>
<body class="dashboard-page" data-is-admin="<?= $isAdmin ? '1' : '0' ?>">
  <div class="app-layout">
    <div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>

    <aside class="sidebar" id="sidebar">
      <div class="sidebar-logo">
        <div class="logo-circle logo-circle-sm">
          <span class="logo-moon"></span>
          <span class="logo-title">LUNA</span>
          <span class="logo-sub">COFFEE</span>
          <span class="logo-mountains"></span>
          <span class="logo-est">EST 2000</span>
        </div>
      </div>

      <nav class="sidebar-nav">
        <a href="<?= e(asset('admin/dashboard.php')) ?>" class="nav-item active">
          <i class="fa-solid fa-house"></i> Dashboard
        </a>
        <a href="#users-section" class="nav-item" data-scroll="users-section">
          <i class="fa-solid fa-users"></i> Users
        </a>
        <a href="#logs-section" class="nav-item" data-scroll="logs-section">
          <i class="fa-solid fa-circle-play"></i> Activity Logs
        </a>
        <a href="<?= e(asset('logout.php')) ?>" class="nav-item nav-logout">
          <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
      </nav>

      <div class="sidebar-footer">
        <div class="logged-as">
          <i class="fa-solid fa-user-circle"></i>
          <span>Logged in as: <strong><?= e($_SESSION['username']) ?></strong></span>
        </div>
        <a href="<?= e(asset('logout.php')) ?>" class="nav-item nav-logout-sm">
          <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
      </div>
    </aside>

    <main class="main-content">
      <header class="top-bar">
        <button type="button" class="btn-icon menu-toggle" id="menuToggle" aria-label="Open menu">
          <i class="fa-solid fa-bars"></i>
        </button>
        <div class="top-bar-title">
          <h1>Welcome, <?= e($_SESSION['username']) ?>!</h1>
          <p class="subtitle">SECURE USER MANAGEMENT &amp; LOGIN SYSTEM</p>
        </div>
      </header>

      <?php if ($flashError): ?>
        <div class="alert alert-error" role="alert"><?= e($flashError) ?></div>
      <?php endif; ?>
      <?php if ($flashSuccess): ?>
        <div class="alert alert-success" role="alert"><?= e($flashSuccess) ?></div>
      <?php endif; ?>

      <div class="info-banner">
        <i class="fa-solid fa-circle-info"></i>
        <p>Secure login and user management for Luna Coffee. Only admins can manage users. Logs of all user activities are recorded.</p>
        <i class="fa-solid fa-chevron-right banner-arrow"></i>
      </div>

      <section class="panel" id="users-section">
        <div class="panel-header">
          <h2>User Management Module</h2>
          <?php if ($isAdmin): ?>
            <button type="button" class="btn btn-gradient btn-sm" id="btnAddUser">
              <i class="fa-solid fa-plus"></i> Add User
            </button>
          <?php endif; ?>
        </div>

        <div class="search-wrap">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="search" id="userSearch" placeholder="Search user..." aria-label="Search users">
        </div>

        <div class="table-responsive">
          <table class="data-table" id="usersTable">
            <thead>
              <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Username</th>
                <th>Role</th>
                <?php if ($isAdmin): ?><th colspan="2">Actions</th><?php else: ?><th>Status</th><?php endif; ?>
              </tr>
            </thead>
            <tbody id="usersTableBody">
              <tr><td colspan="6" class="loading-cell">Loading users...</td></tr>
            </tbody>
          </table>
        </div>
        <div class="pagination" id="usersPagination"></div>
      </section>

      <section class="panel" id="logs-section">
        <div class="panel-header">
          <h2>Logs Table</h2>
        </div>

        <div class="search-wrap">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="search" id="logSearch" placeholder="Search entries..." aria-label="Search logs">
        </div>

        <div class="table-responsive">
          <table class="data-table" id="logsTable">
            <thead>
              <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Activity</th>
                <th>Timestamp</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="logsTableBody">
              <tr><td colspan="5" class="loading-cell">Loading logs...</td></tr>
            </tbody>
          </table>
        </div>
        <div class="table-footer">
          <span id="logsShowing">Showing 0 entries</span>
          <div class="pagination" id="logsPagination"></div>
        </div>
      </section>
    </main>
  </div>

  <?php if ($isAdmin): ?>
  <div class="modal" id="userModal" aria-hidden="true" role="dialog" aria-labelledby="modalTitle">
    <div class="modal-backdrop" data-close-modal></div>
    <div class="modal-content">
      <div class="modal-header">
        <h3 id="modalTitle">Add User</h3>
        <button type="button" class="btn-icon modal-close" data-close-modal aria-label="Close">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <form id="userForm">
        <input type="hidden" name="id" id="userId">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

        <div class="form-group">
          <label for="fullname">Full Name</label>
          <input type="text" id="fullname" name="fullname" required maxlength="100">
        </div>
        <div class="form-group">
          <label for="formUsername">Username</label>
          <input type="text" id="formUsername" name="username" required maxlength="50" pattern="[a-zA-Z0-9_]+">
        </div>
        <div class="form-group">
          <label for="formPassword">Password <span id="pwHint" class="hint">(leave blank to keep current)</span></label>
          <input type="password" id="formPassword" name="password" minlength="8">
        </div>
        <div class="form-group">
          <label for="formRole">Role</label>
          <select id="formRole" name="role" required>
            <option value="user">User</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <div class="modal-actions">
          <button type="button" class="btn btn-outline" data-close-modal>Cancel</button>
          <button type="submit" class="btn btn-gradient">Save User</button>
        </div>
      </form>
    </div>
  </div>

  <div class="modal" id="deleteModal" aria-hidden="true" role="dialog">
    <div class="modal-backdrop" data-close-modal></div>
    <div class="modal-content modal-sm">
      <div class="modal-header">
        <h3>Delete User</h3>
        <button type="button" class="btn-icon modal-close" data-close-modal aria-label="Close">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <p>Are you sure you want to delete <strong id="deleteUserName"></strong>?</p>
      <input type="hidden" id="deleteUserId">
      <div class="modal-actions">
        <button type="button" class="btn btn-outline" data-close-modal>Cancel</button>
        <button type="button" class="btn btn-gradient btn-danger" id="confirmDelete">Delete</button>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <div class="modal" id="logDetailModal" aria-hidden="true" role="dialog">
    <div class="modal-backdrop" data-close-modal></div>
    <div class="modal-content modal-sm">
      <div class="modal-header">
        <h3>Activity Details</h3>
        <button type="button" class="btn-icon modal-close" data-close-modal aria-label="Close">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <div id="logDetailBody" class="log-detail"></div>
      <div class="modal-actions">
        <button type="button" class="btn btn-gradient" data-close-modal>Close</button>
      </div>
    </div>
  </div>

  <div class="toast-container" id="toastContainer"></div>

  <script>
    window.LUNA_CONFIG = {
      baseUrl: <?= json_encode(rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/\\')) ?>,
      csrfToken: <?= json_encode(csrfToken()) ?>,
      isAdmin: <?= $isAdmin ? 'true' : 'false' ?>,
      currentUser: <?= json_encode($_SESSION['username']) ?>
    };
  </script>
  <script src="<?= e(asset('assets/js/app.js')) ?>"></script>
</body>
</html>
