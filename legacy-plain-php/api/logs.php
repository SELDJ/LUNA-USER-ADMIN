<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    jsonResponse(['success' => false, 'message' => 'Unauthorized.'], 401);
}

$action = $_GET['action'] ?? 'list';

try {
    $db = getDB();

    if ($action === 'list') {
        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = max(5, min(20, (int) ($_GET['per_page'] ?? 10)));
        $offset = ($page - 1) * $perPage;

        $where = '';
        $params = [];
        if ($search !== '') {
            $where = ' WHERE username LIKE :s OR activity LIKE :s2 ';
            $params['s'] = '%' . $search . '%';
            $params['s2'] = '%' . $search . '%';
        }

        $countStmt = $db->prepare("SELECT COUNT(*) FROM logs $where");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT id, user_id, username, activity, created_at FROM logs $where ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
        $stmt = $db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue('limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $logs = $stmt->fetchAll();

        foreach ($logs as &$log) {
            $log['formatted_time'] = formatTimestamp($log['created_at']);
        }

        jsonResponse([
            'success' => true,
            'data'    => $logs,
            'meta'    => [
                'page'        => $page,
                'per_page'    => $perPage,
                'total'       => $total,
                'total_pages' => (int) ceil($total / $perPage),
            ],
        ]);
    }

    if ($action === 'get') {
        $id = (int) ($_GET['id'] ?? 0);
        $stmt = $db->prepare('SELECT * FROM logs WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $log = $stmt->fetch();
        if (!$log) {
            jsonResponse(['success' => false, 'message' => 'Log not found.'], 404);
        }
        $log['formatted_time'] = formatTimestamp($log['created_at']);
        jsonResponse(['success' => true, 'data' => $log]);
    }

    jsonResponse(['success' => false, 'message' => 'Invalid action.'], 400);
} catch (PDOException) {
    jsonResponse(['success' => false, 'message' => 'Database error.'], 500);
}
