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
        $id = $_GET['id'] ?? null;
        if ($id) {
            $stmt = $pdo->prepare('SELECT a.*, c.name AS category_name, u.name AS author_name FROM articles a LEFT JOIN categories c ON c.id = a.category_id LEFT JOIN users u ON u.id = a.author_id WHERE a.id = ?');
            $stmt->execute([$id]);
            $article = $stmt->fetch();
            if ($article) {
                $stmt = $pdo->prepare('UPDATE articles SET views = views + 1 WHERE id = ?');
                $stmt->execute([$id]);
                responseJson(200, ['success' => true, 'data' => $article]);
            } else {
                responseJson(404, ['success' => false, 'message' => 'Article not found']);
            }
        } else {
            $status = $_GET['status'] ?? 'Published';
            $stmt = $pdo->prepare('SELECT a.*, c.name AS category_name, u.name AS author_name FROM articles a LEFT JOIN categories c ON c.id = a.category_id LEFT JOIN users u ON u.id = a.author_id WHERE a.status = ? ORDER BY a.created_at DESC LIMIT 20');
            $stmt->execute([$status]);
            $articles = $stmt->fetchAll();
            responseJson(200, ['success' => true, 'data' => $articles]);
        }
        break;

    case 'POST':
        requireAuth();
        requireRole(['Super Admin', 'Admin', 'Editor', 'Journalist', 'Reporter']);
        $input = getJsonInput();
        $stmt = $pdo->prepare('INSERT INTO articles (category_id, author_id, title, slug, summary, content, featured_image, status, is_featured, is_breaking, seo_title, seo_description, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $input['category_id'] ?? 1,
            currentUser()['id'],
            $input['title'] ?? 'Untitled',
            $input['slug'] ?? generateSlug($input['title'] ?? 'untitled'),
            $input['summary'] ?? '',
            $input['content'] ?? '',
            $input['featured_image'] ?? null,
            $input['status'] ?? 'Draft',
            $input['is_featured'] ?? 0,
            $input['is_breaking'] ?? 0,
            $input['seo_title'] ?? null,
            $input['seo_description'] ?? null,
            $input['published_at'] ?? null,
        ]);
        responseJson(201, ['success' => true, 'message' => 'Article created successfully']);
        break;

    case 'PUT':
        requireAuth();
        $input = getJsonInput();
        $id = $input['id'] ?? null;
        if (!$id) {
            responseJson(422, ['success' => false, 'message' => 'Article id is required']);
            exit;
        }
        $stmt = $pdo->prepare('UPDATE articles SET title = ?, summary = ?, content = ?, status = ? WHERE id = ?');
        $stmt->execute([$input['title'] ?? '', $input['summary'] ?? '', $input['content'] ?? '', $input['status'] ?? 'Draft', $id]);
        responseJson(200, ['success' => true, 'message' => 'Article updated successfully']);
        break;

    case 'DELETE':
        requireAuth();
        requireRole(['Super Admin', 'Admin', 'Editor']);
        $id = $_GET['id'] ?? null;
        if (!$id) {
            responseJson(422, ['success' => false, 'message' => 'Article id is required']);
            exit;
        }
        $stmt = $pdo->prepare('DELETE FROM articles WHERE id = ?');
        $stmt->execute([$id]);
        responseJson(200, ['success' => true, 'message' => 'Article deleted successfully']);
        break;

    default:
        responseJson(405, ['success' => false, 'message' => 'Method not allowed']);
}
