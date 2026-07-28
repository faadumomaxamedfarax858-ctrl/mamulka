<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../middleware/auth.php';

header('Content-Type: application/json');
$pdo = getDatabaseConnection();
if (!$pdo) {
    responseJson(500, ['success' => false, 'message' => 'Database connection failed']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $stmt = $pdo->query('SELECT * FROM categories ORDER BY id ASC');
        responseJson(200, ['success' => true, 'data' => $stmt->fetchAll()]);
        break;
    case 'POST':
        requireAuth();
        requireRole(['Super Admin', 'Admin', 'Editor']);
        $input = getJsonInput();
        $stmt = $pdo->prepare('INSERT INTO categories (name, slug, description, is_active) VALUES (?, ?, ?, ?)');
        $stmt->execute([$input['name'] ?? '', $input['slug'] ?? generateSlug($input['name'] ?? ''), $input['description'] ?? '', $input['is_active'] ?? 1]);
        responseJson(201, ['success' => true, 'message' => 'Category created']);
        break;
    case 'PUT':
        requireAuth();
        requireRole(['Super Admin', 'Admin', 'Editor']);
        $input = getJsonInput();
        $stmt = $pdo->prepare('UPDATE categories SET name = ?, description = ?, is_active = ? WHERE id = ?');
        $stmt->execute([$input['name'] ?? '', $input['description'] ?? '', $input['is_active'] ?? 1, $input['id'] ?? 0]);
        responseJson(200, ['success' => true, 'message' => 'Category updated']);
        break;
    case 'DELETE':
        requireAuth();
        requireRole(['Super Admin', 'Admin', 'Editor']);
        $id = $_GET['id'] ?? null;
        if (!$id) { responseJson(422, ['success' => false, 'message' => 'Category id is required']); exit; }
        $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
        $stmt->execute([$id]);
        responseJson(200, ['success' => true, 'message' => 'Category deleted']);
        break;
    default:
        responseJson(405, ['success' => false, 'message' => 'Method not allowed']);
}
