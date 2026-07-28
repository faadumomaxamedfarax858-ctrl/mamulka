<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');
$pdo = getDatabaseConnection();
if (!$pdo) {
    responseJson(500, ['success' => false, 'message' => 'Database connection failed']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $articleId = $_GET['article_id'] ?? null;
        if ($articleId) {
            $stmt = $pdo->prepare('SELECT c.*, u.name AS user_name FROM comments c LEFT JOIN users u ON u.id = c.user_id WHERE c.article_id = ? ORDER BY c.created_at DESC');
            $stmt->execute([$articleId]);
            responseJson(200, ['success' => true, 'data' => $stmt->fetchAll()]);
        } else {
            $stmt = $pdo->query('SELECT * FROM comments ORDER BY created_at DESC');
            responseJson(200, ['success' => true, 'data' => $stmt->fetchAll()]);
        }
        break;
    case 'POST':
        $input = getJsonInput();
        $stmt = $pdo->prepare('INSERT INTO comments (article_id, user_id, name, email, comment, status) VALUES (?, ?, ?, ?, ?, "Pending")');
        $stmt->execute([$input['article_id'] ?? 0, $input['user_id'] ?? null, $input['name'] ?? null, $input['email'] ?? null, $input['comment'] ?? '']);
        responseJson(201, ['success' => true, 'message' => 'Comment submitted']);
        break;
    case 'PUT':
        $input = getJsonInput();
        $stmt = $pdo->prepare('UPDATE comments SET status = ? WHERE id = ?');
        $stmt->execute([$input['status'] ?? 'Approved', $input['id'] ?? 0]);
        responseJson(200, ['success' => true, 'message' => 'Comment updated']);
        break;
    case 'DELETE':
        $id = $_GET['id'] ?? null;
        if (!$id) { responseJson(422, ['success' => false, 'message' => 'Comment id is required']); exit; }
        $stmt = $pdo->prepare('DELETE FROM comments WHERE id = ?');
        $stmt->execute([$id]);
        responseJson(200, ['success' => true, 'message' => 'Comment deleted']);
        break;
    default:
        responseJson(405, ['success' => false, 'message' => 'Method not allowed']);
}
