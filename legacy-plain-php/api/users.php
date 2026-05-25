<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    jsonResponse(['success' => false, 'message' => 'Unauthorized.'], 401);
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    $db = getDB();

    if ($method === 'GET' && $action === 'list') {
        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = max(5, min(20, (int) ($_GET['per_page'] ?? 10)));
        $offset = ($page - 1) * $perPage;

        $where = '';
        $params = [];
        if ($search !== '') {
            $where = ' WHERE fullname LIKE :s OR username LIKE :s2 ';
            $params['s'] = '%' . $search . '%';
            $params['s2'] = '%' . $search . '%';
        }

        $countStmt = $db->prepare("SELECT COUNT(*) FROM users $where");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT id, fullname, username, role, created_at FROM users $where ORDER BY id ASC LIMIT :limit OFFSET :offset";
        $stmt = $db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $users = $stmt->fetchAll();

        jsonResponse([
            'success' => true,
            'data'    => $users,
            'meta'    => [
                'page'       => $page,
                'per_page'   => $perPage,
                'total'      => $total,
                'total_pages'=> (int) ceil($total / $perPage),
            ],
        ]);
    }

    if (!isAdmin()) {
        jsonResponse(['success' => false, 'message' => 'Admin access required.'], 403);
    }

    if (!verifyCsrf($_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) {
        jsonResponse(['success' => false, 'message' => 'Invalid CSRF token.'], 403);
    }

    if ($method === 'POST' && $action === 'create') {
        $fullname = trim($_POST['fullname'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'user';

        foreach ([validateFullname($fullname), validateUsername($username), validatePassword($password), validateRole($role)] as $err) {
            if ($err) {
                jsonResponse(['success' => false, 'message' => $err], 422);
            }
        }

        $check = $db->prepare('SELECT id FROM users WHERE username = :username');
        $check->execute(['username' => $username]);
        if ($check->fetch()) {
            jsonResponse(['success' => false, 'message' => 'Username already exists.'], 422);
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare(
            'INSERT INTO users (fullname, username, password, role) VALUES (:fullname, :username, :password, :role)'
        );
        $stmt->execute([
            'fullname' => $fullname,
            'username' => $username,
            'password' => $hash,
            'role'     => $role,
        ]);

        logActivity($db, (int) $_SESSION['user_id'], $_SESSION['username'], "Add User $fullname");
        jsonResponse(['success' => true, 'message' => 'User created successfully.']);
    }

    if ($method === 'POST' && $action === 'update') {
        $id = (int) ($_POST['id'] ?? 0);
        $fullname = trim($_POST['fullname'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'user';

        if ($id <= 0) {
            jsonResponse(['success' => false, 'message' => 'Invalid user ID.'], 422);
        }

        foreach ([validateFullname($fullname), validateUsername($username), validateRole($role)] as $err) {
            if ($err) {
                jsonResponse(['success' => false, 'message' => $err], 422);
            }
        }

        if ($password !== '') {
            $pwErr = validatePassword($password);
            if ($pwErr) {
                jsonResponse(['success' => false, 'message' => $pwErr], 422);
            }
        }

        $check = $db->prepare('SELECT id FROM users WHERE username = :username AND id != :id');
        $check->execute(['username' => $username, 'id' => $id]);
        if ($check->fetch()) {
            jsonResponse(['success' => false, 'message' => 'Username already exists.'], 422);
        }

        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare(
                'UPDATE users SET fullname = :fullname, username = :username, password = :password, role = :role WHERE id = :id'
            );
            $stmt->execute([
                'fullname' => $fullname,
                'username' => $username,
                'password' => $hash,
                'role'     => $role,
                'id'       => $id,
            ]);
        } else {
            $stmt = $db->prepare(
                'UPDATE users SET fullname = :fullname, username = :username, role = :role WHERE id = :id'
            );
            $stmt->execute([
                'fullname' => $fullname,
                'username' => $username,
                'role'     => $role,
                'id'       => $id,
            ]);
        }

        logActivity($db, (int) $_SESSION['user_id'], $_SESSION['username'], "Edit User $fullname");
        jsonResponse(['success' => true, 'message' => 'User updated successfully.']);
    }

    if ($method === 'POST' && $action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            jsonResponse(['success' => false, 'message' => 'Invalid user ID.'], 422);
        }
        if ($id === (int) $_SESSION['user_id']) {
            jsonResponse(['success' => false, 'message' => 'You cannot delete your own account.'], 422);
        }

        $stmt = $db->prepare('SELECT fullname FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        if (!$user) {
            jsonResponse(['success' => false, 'message' => 'User not found.'], 404);
        }

        $del = $db->prepare('DELETE FROM users WHERE id = :id');
        $del->execute(['id' => $id]);

        logActivity($db, (int) $_SESSION['user_id'], $_SESSION['username'], 'Delete User ' . $user['fullname']);
        jsonResponse(['success' => true, 'message' => 'User deleted successfully.']);
    }

    if ($method === 'GET' && $action === 'get') {
        $id = (int) ($_GET['id'] ?? 0);
        $stmt = $db->prepare('SELECT id, fullname, username, role FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        if (!$user) {
            jsonResponse(['success' => false, 'message' => 'User not found.'], 404);
        }
        jsonResponse(['success' => true, 'data' => $user]);
    }

    jsonResponse(['success' => false, 'message' => 'Invalid action.'], 400);
} catch (PDOException) {
    jsonResponse(['success' => false, 'message' => 'Database error.'], 500);
}
